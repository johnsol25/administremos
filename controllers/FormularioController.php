<?php

namespace app\controllers;

use Yii;
use app\models\Formulario;
use app\models\FormularioSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\ElementoMenu;
use app\models\FormularioAtributo;
use app\models\CampoFormulario;
use app\models\Consultas;
use app\models\PerfilElementoMenu;
use app\models\PerfilElementoMenuPermiso;

/**
 * FormularioController implements the CRUD actions for Formulario model.
 */
class FormularioController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function verificarAcceso(){
        if(!isset(Yii::$app->user->identity)){
            return 1;
        }

        $objeto = Yii::$app->user->identity->menu;//echo "<pre>";print_r($objeto);die;
        //Se quita posiciones que no son opciones. Ejemplo logo
        foreach($objeto as $key => $valor) {
            if(!is_array($valor))
                unset($objeto[$key]);
        }      

        $respuesta = (new Users)->verificar_accesos_opciones_user($objeto);
        if(!$respuesta){
            return 2;
        }

        return $respuesta;
    }

    private function consultaPermisos($id_elemento, $id_modulo){
		Yii::$app->params['modulo_seleccionado'] = $id_elemento;
		Yii::$app->params['menu_seleccionado'] = $id_modulo;

        if(!isset(Yii::$app->user->identity->menu[$id_elemento])){
            return false;
        }
        $array = Yii::$app->user->identity->menu[$id_elemento];
        $keys = array();
        foreach ($array['opciones'] as $key => $cur_value) {
           if($key == $id_modulo){
                $permisos = $array['opciones'][$key]['permisos'];
           }
 			$count = count($cur_value['opciones'] ?? []);
            if($count > 0) {
                foreach ($cur_value['opciones'] as $key1 => $value) {
					$count = count($value['opciones'] ?? []);
					if($count > 0){
						foreach ($value['opciones'] as $key2 => $value2) {
							if($key2 == $id_modulo){
								$permisos = $value['opciones'][$key2]['permisos'];
							}
						}
					}else{
						if($key1 == $id_modulo){
							$permisos = $cur_value['opciones'][$key1]['permisos'];
						}
					}
                }
            }
        }

        // echo "<pre>";print_r($permisos);die;
        if(!isset($permisos) || empty($permisos)){
            return false;
        }
        return $permisos;
    }  

    /**
     * Lists all Formulario models.
     * @return mixed
     */
    public function actionIndex()
    {
        $respuesta = $this->verificarAcceso();
        if($respuesta == 1){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }

        if($respuesta == 2){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
            ]);
        }

        //Se consulta id_modulo porque esta en otro controlador
        foreach (Yii::$app->user->identity->menu as $key => $value) {
            if($value['url'] == 'parametros')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

		$id_elemento_padre = ElementoMenu::findOne(['url'=>'tablaspropiasempresa'])->attributes;

		// Se obtiene lista menu
		$menus = ElementoMenu::find()
			->distinct()
			->select('id_elemento, nombre')
			->where("(elemento_padre_id=:elemento_padre_id OR id_elemento=:id_elemento) AND activate=:activate", [':elemento_padre_id' => $id_elemento_padre['id_elemento'], ':id_elemento' => $id_elemento_padre['id_elemento'],':activate' => 1])
			->orderBy('nombre')
		->All();
		$array_modulos_menu = [];
		foreach($menus AS $key => $data){
			$array_modulos_menu[$data->id_elemento] = $data->nombre;
		}

        $searchModel = new FormularioSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado Formulario',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
			'array_modulos_menu' => $array_modulos_menu,
        ]);
    }

    /**
     * Displays a single Formulario model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $respuesta = $this->verificarAcceso();
        if($respuesta == 1){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }

       if($respuesta == 2){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
            ]);
        }

        //Se consulta id_modulo porque esta en otro controlador
        foreach (Yii::$app->user->identity->menu as $key => $value) {
            if($value['url'] == 'parametros')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
            ]);
        }

        return $this->render('view', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle Formulario',
            'model' => $this->findModel($id),
            'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
            'permisos' => $permisos,
        ]);
    }

    /**
     * Creates a new Formulario model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        try {
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if($respuesta == 2){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'parametros')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$id_elemento_padre = ElementoMenu::findOne(['url'=>'tablaspropiasempresa'])->attributes;
			$objetos = new FuncionesController();
            $model = new Formulario();
            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r(Yii::$app->request->post()); // die;

				if(Yii::$app->params['tipo_letra'] == 'none')
					$model->nombre = $objetos->limpiarCaracteresEspeciales($model->nombre);
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$model->nombre = mb_strtoupper($objetos->limpiarCaracteresEspeciales($model->nombre));
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$model->nombre = mb_strtolower($objetos->limpiarCaracteresEspeciales($model->nombre));
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$model->nombre = ucwords(mb_strtolower($objetos->limpiarCaracteresEspeciales($model->nombre)));

				$model->id_elemento = $id_elemento_padre['id_elemento'];

				if ($model->save()) {
					if(Yii::$app->request->post('nuevo_menu')){
						if(Yii::$app->params['tipo_letra'] == 'none')
							$nuevo_menu = Yii::$app->request->post('nuevo_menu');
						if(Yii::$app->params['tipo_letra'] == 'uppercase')
							$nuevo_menu = mb_strtoupper(Yii::$app->request->post('nuevo_menu'));
						if(Yii::$app->params['tipo_letra'] == 'lowercase')
							$nuevo_menu = mb_strtolower(Yii::$app->request->post('nuevo_menu'));
						if(Yii::$app->params['tipo_letra'] == 'capitalize')
							$nuevo_menu = ucwords(mb_strtolower(Yii::$app->request->post('nuevo_menu')));

						$ElementoMenu = new ElementoMenu();
						$ElementoMenu->nombre = $nuevo_menu;
						$ElementoMenu->url = null;
						$ElementoMenu->usuario_id = Yii::$app->user->id;
						$ElementoMenu->menu = 1;
						$ElementoMenu->fecha_creacion = date('Y-m-d H:i:s');
						$ElementoMenu->activate = 1;
						$ElementoMenu->elemento_padre_id = $id_elemento_padre['id_elemento'];
						$ElementoMenu->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
						$ElementoMenu->orden = 1;
						if(!$ElementoMenu->save()){
							Yii::error("No se pudo crear ElementoMenu: " . print_r($ElementoMenu->getErrors(), true), "error", "application.FormularioController");
							$transaction->rollback();
						}

						$PerfilElementoMenu = new PerfilElementoMenu();
						$PerfilElementoMenu->id_elemento = $ElementoMenu->id_elemento;
						$PerfilElementoMenu->id_perfil = 1;
						if(!$PerfilElementoMenu->save()){
							Yii::error("No se pudo crear PerfilElementoMenu: " . print_r($PerfilElementoMenu->getErrors(), true), "error", "application.FormularioController");
							$transaction->rollback();
						}

						$id_elemento_padre = $ElementoMenu->id_elemento;
					}else{
						$id_elemento_padre = $model->elemento_padre_id;
					}

					if(Yii::$app->params['tipo_letra'] == 'none')
						$model_nombre = $model->nombre;
					if(Yii::$app->params['tipo_letra'] == 'uppercase')
						$model_nombre = mb_strtoupper($model->nombre);
					if(Yii::$app->params['tipo_letra'] == 'lowercase')
						$model_nombre = mb_strtolower($model->nombre);
					if(Yii::$app->params['tipo_letra'] == 'capitalize')
						$model_nombre = ucwords(mb_strtolower($model->nombre));

					$ElementoMenu = new ElementoMenu();
					$ElementoMenu->nombre = $model_nombre;
					$ElementoMenu->url = 'tablaspropias';
					$ElementoMenu->usuario_id = Yii::$app->user->id;
					$ElementoMenu->menu = 1;
					$ElementoMenu->fecha_creacion = date('Y-m-d H:i:s');
					$ElementoMenu->activate = 1;
					$ElementoMenu->elemento_padre_id = $id_elemento_padre;
					$ElementoMenu->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
					$ElementoMenu->orden = 1;
					if(!$ElementoMenu->save()){
						Yii::error("No se pudo crear ElementoMenu: " . print_r($ElementoMenu->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

                    ElementoMenu::updateAll(['codigo' => $ElementoMenu->id_elemento], 'id_elemento = '.$model->id_elemento);

					$PerfilElementoMenu = new PerfilElementoMenu();
					$PerfilElementoMenu->id_elemento = $ElementoMenu->id_elemento;
					$PerfilElementoMenu->id_perfil = 1;
					if(!$PerfilElementoMenu->save()){
						Yii::error("No se pudo crear PerfilElementoMenu: " . print_r($PerfilElementoMenu->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $ElementoMenu->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 1;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $ElementoMenu->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 2;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $ElementoMenu->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 3;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $ElementoMenu->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 4;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $ElementoMenu->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 11;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					// Se actualiza el orden de los elementos del menú
					$elementosmenu = ElementoMenu::find()
						->where("elemento_padre_id=:id_elemento", [':id_elemento' => $elemento_padre_id])
						->orderBy('nombre ASC')
					->All();
					foreach($elementosmenu AS $keyelementosmenu => $dataelementos){
						$dataelementos->orden = $keyelementosmenu + 1;
						$dataelementos->save();
					}

					$columnas = explode('<|>', TRIM(Yii::$app->request->post('tipocampo'),'<|>'));
					$lista_campos = '';$ordencampo = 1;
					foreach($columnas  AS $campos){
						// echo "<pre>campos : ";print_r($campos); // die;
						$datacampo = explode('||',$campos);
						$tipocampo = $datacampo[0];
						$count = count($datacampo ?? []);
						if($count > 2){
							if($tipocampo == 'operacion'){
								$id_formulario_atributo = null;	
								$nombre_campo = $datacampo[1];
								// $formula = TRIM(strtolower(str_replace(' ','_',$datacampo[2])));

								// echo "<pre>inicio_atributo : ";print_r(explode('inicio_atributo', $datacampo[2]));
								$array_equivalencias_atributos = [];
								foreach(explode('inicio_atributo', $datacampo[2]) AS $attrformula){
									$mystring = $attrformula;
									$findme   = 'fin_atributo';
									$pos = strpos($mystring, $findme);
									if ($pos !== false) {
										// echo '<br/>attrformula '.$attrformula;
										// echo "<pre>";print_r(explode('fin_atributo', $attrformula)); 
										// echo "<pre>id_atributo : ";print_r('inicio_atributo'.explode('fin_atributo', $attrformula)[0].'fin_atributo'.' = '.explode('fin_atributo', $attrformula)[0]); 

										$FormularioAtributo = FormularioAtributo::findOne(explode('fin_atributo', $attrformula)[0]);
										// Si el campo es de la tabla clase activo, se corrige el nombre del campo
										if($FormularioAtributo->nombre_tabladb){
											$atributo = str_replace('clase parte','clase activo',$FormularioAtributo->nombre_tabladb).'.'.$FormularioAtributo->campo_tabladb;
											$array_equivalencias_atributos['inicio_atributo'.explode('fin_atributo', $attrformula)[0].'fin_atributo'] = $atributo;
										}
									}
								}
								// echo "<pre>array_equivalencias_atributos : ";print_r($array_equivalencias_atributos);//die;

								if($array_equivalencias_atributos){
									// Reemplazar los atributos por sus equivalencias
									foreach($array_equivalencias_atributos AS $keyattr => $valueattr){
										$datacampo[2] = str_replace($keyattr,$valueattr,$datacampo[2]);
									}

									$formula = $datacampo[2];
								}else{
									$formula = TRIM(strtolower(str_replace(' ','_',$datacampo[2])));
								}
							}else{
								$id_formulario_atributo = $datacampo[1];
								$nombre_campo = $datacampo[2];
								$formula = null;

								$FormularioAtributo = FormularioAtributo::findOne($id_formulario_atributo);
								// Si el campo es de la tabla clase activo, se corrige el nombre del campo
								if($FormularioAtributo->nombre_tabladb == 'clase_activo'){
									$nombre_campo = str_replace('clase parte','clase activo',strtolower($nombre_campo));
								}
							}
						}else{
							$id_formulario_atributo = null;	
							$nombre_campo = $datacampo[1];
							$formula = null;
						}

						if(Yii::$app->params['tipo_letra'] == 'none')
							$nombre_campo = $nombre_campo;
						if(Yii::$app->params['tipo_letra'] == 'uppercase')
							$nombre_campo = mb_strtoupper($nombre_campo);
						if(Yii::$app->params['tipo_letra'] == 'lowercase')
							$nombre_campo = mb_strtolower($nombre_campo);
						if(Yii::$app->params['tipo_letra'] == 'capitalize')
							$nombre_campo = ucwords(mb_strtolower($nombre_campo));
						
						$nombre_tabladb = strtolower($objetos->limpiarCaracteresEspeciales(str_replace(' ','_',$nombre_campo)));
						$campoformulario = new CampoFormulario();
						$campoformulario->id_formulario = $model->id_formulario;
						$campoformulario->id_formulario_atributo = $id_formulario_atributo;
						$campoformulario->tipo_campo = $tipocampo;
						$campoformulario->nombre = $nombre_campo;
						$campoformulario->nombre_campo = $nombre_tabladb;
						$campoformulario->formula = $formula;
						$campoformulario->orden = $ordencampo;
						$campoformulario->usuario_id = Yii::$app->user->id;
						$campoformulario->fecha_creacion = date('Y-m-d H:i:s');
						$campoformulario->activate = 1;
						if(!$campoformulario->save()){
							Yii::error("No se pudo crear CampoFormulario: " . print_r($campoformulario->getErrors(), true), "error", "application.FormularioController");
							$transaction->rollback();
						}

						if($tipocampo == 'select'){
							// Se valida que aunque es un atributo (select). Este fue creado como un tipo campo
							if($FormularioAtributo->tipo == 'field'){
								$lista_campos.= "\n$campoformulario->nombre_campo varchar(".Yii::$app->params['cantidad_caracteres_campo_tabla_propia']."), ";

								CampoFormulario::updateAll([
									'tipo_campo' => $FormularioAtributo->tipo,
								], 'id_campo_formulario = '.$campoformulario->id_campo_formulario.' AND id_formulario = '.$campoformulario->id_formulario);
							}else{
								if($FormularioAtributo->tipo == 'datetime'){
									$lista_campos.= "\n$campoformulario->nombre_campo datetime DEFAULT '0000-00-00',";
								}else{
									if($FormularioAtributo->tipo == 'tablabasica' || $FormularioAtributo->tipo == 'tablaempresa'){
										$nombrecampo = "id_$FormularioAtributo->nombre_tabladb";
									}else{
										$nombrecampo = "id_$nombre_tabladb";
									}

									$lista_campos.= "\n$nombrecampo int(11), ";
								}
							}
						}else{
							if($tipocampo == 'field'){
								$lista_campos.= "\n$campoformulario->nombre_campo varchar(".Yii::$app->params['cantidad_caracteres_campo_tabla_propia']."), ";
							}else{
								if($tipocampo == 'operacion')
									$lista_campos.= "\n$campoformulario->nombre_campo text, ";
								else
									$lista_campos.= "\n$campoformulario->nombre_campo decimal(15,0), ";
							}
						}

						$ordencampo++;
					}

                    Formulario::updateAll(['id_elemento' => $ElementoMenu->id_elemento, 'elemento_padre_id' => $id_elemento_padre], 'id_formulario = '.$model->id_formulario);

					if($lista_campos != ''){
						$create_table = "
							CREATE TABLE propia_".str_replace(' ', '_', strtolower($objetos->limpiarCaracteresEspeciales($model->nombre)))."(
							   id_propia_".str_replace(' ', '_', strtolower($objetos->limpiarCaracteresEspeciales($model->nombre)))." int(11) NOT NULL AUTO_INCREMENT,
							   $lista_campos
							   id_empresa int(11) NOT NULL,
							   fecha_creacion timestamp NOT NULL DEFAULT current_timestamp(),
							   usuario_id int(11) NOT NULL,
							   activate tinyint(1) NOT NULL,
							   PRIMARY KEY( id_propia_".str_replace(' ', '_', strtolower($objetos->limpiarCaracteresEspeciales($model->nombre))).")
							);
						";
						// echo "<pre>".$create_table; die;
						// Yii::$app->db->createCommand($create_table)->query();
					}
				}

				$transaction->commit();
				return $this->redirect(['view', 'id' => $model->id_formulario]);
            }

            // Se obtiene lista modelos evaluacion
            $modelos = FormularioAtributo::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [':activate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
                ->orderBy('nombre')
            ->All();
            $array_atributos = [];
            foreach ($modelos as $key => $value) {
                $array_atributos[$value->id_formulario_atributo] = $value->nombre;
            }

			// Se obtiene lista menu
            $menus = ElementoMenu::find()
				->distinct()
				->select('id_elemento, nombre')
                ->where("(elemento_padre_id=:elemento_padre_id OR id_elemento=:id_elemento) AND activate=:activate", [':elemento_padre_id' => $id_elemento_padre['id_elemento'], ':id_elemento' => $id_elemento_padre['id_elemento'],':activate' => 1])
                ->orderBy('nombre')
            ->All();
			$array_modulos_menu = [];
			foreach($menus AS $key => $data){
				$array_modulos_menu[$data->id_elemento] = $data->nombre;
			}

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear Formulario',
                'model' => $model,
                'permisos' => $permisos,
				'array_modulos_menu' => $array_modulos_menu,
				'array_atributos' => $array_atributos,
				'array_columnas' => [],
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Updates an existing Formulario model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        try{
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

            if($respuesta == 2){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['formulario_no_encontrado'],
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'parametros')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$id_elemento_padre = ElementoMenu::findOne(['url'=>'tablaspropiasempresa'])->attributes;
            $model = $this->findModel($id);
			$objetos = new FuncionesController();
			$nombre_actual_formulario = strtolower($objetos->limpiarCaracteresEspeciales($model->nombre));
            if ($model->load(Yii::$app->request->post())) {
				$transaction = Yii::$app->db->beginTransaction();
				// echo "<pre>";print_r(Yii::$app->request->post()); // die;
				if(Yii::$app->params['tipo_letra'] == 'none')
					$model->nombre = $objetos->limpiarCaracteresEspeciales($model->nombre);
				if(Yii::$app->params['tipo_letra'] == 'uppercase')
					$model->nombre = mb_strtoupper($objetos->limpiarCaracteresEspeciales($model->nombre));
				if(Yii::$app->params['tipo_letra'] == 'lowercase')
					$model->nombre = mb_strtolower($objetos->limpiarCaracteresEspeciales($model->nombre));
				if(Yii::$app->params['tipo_letra'] == 'capitalize')
					$model->nombre = ucwords(mb_strtolower($objetos->limpiarCaracteresEspeciales($model->nombre)));

				if ($model->save()) {
					$elemento_padre_id = $model->elemento_padre_id;

					if(Yii::$app->request->post('nuevo_menu')){
						if(Yii::$app->params['tipo_letra'] == 'none')
							$nuevo_menu = Yii::$app->request->post('nuevo_menu');
						if(Yii::$app->params['tipo_letra'] == 'uppercase')
							$nuevo_menu = mb_strtoupper(Yii::$app->request->post('nuevo_menu'));
						if(Yii::$app->params['tipo_letra'] == 'lowercase')
							$nuevo_menu = mb_strtolower(Yii::$app->request->post('nuevo_menu'));
						if(Yii::$app->params['tipo_letra'] == 'capitalize')
							$nuevo_menu = ucwords(mb_strtolower(Yii::$app->request->post('nuevo_menu')));

						// Crear el nuevo padre
						$ElementoMenu = new ElementoMenu();
						$ElementoMenu->nombre = $nuevo_menu;
						$ElementoMenu->url = 'pro_'.str_replace(' ', '_', Yii::$app->request->post('nuevo_menu'));
						$ElementoMenu->usuario_id = Yii::$app->user->id;
						$ElementoMenu->menu = 1;
						$ElementoMenu->fecha_creacion = date('Y-m-d H:i:s');
						$ElementoMenu->activate = $model->activate;
						$ElementoMenu->elemento_padre_id = $id_elemento_padre['id_elemento'];
						$ElementoMenu->id_version_pesv = Yii::$app->user->identity->id_version_pesv;
						$ElementoMenu->orden = 1;
						if(!$ElementoMenu->save()){
							Yii::error("No se pudo crear ElementoMenu: " . print_r($ElementoMenu->getErrors(), true), "error", "application.FormularioController");
							$transaction->rollback();
						}

						// Se agrega permiso ver al padre creado
						$PerfilElementoMenu = new PerfilElementoMenu();
						$PerfilElementoMenu->id_elemento = $ElementoMenu->id_elemento;
						$PerfilElementoMenu->id_perfil = 1;
						if(!$PerfilElementoMenu->save()){
							Yii::error("No se pudo crear PerfilElementoMenu: " . print_r($PerfilElementoMenu->getErrors(), true), "error", "application.FormularioController");
							$transaction->rollback();
						}

						// Actualizar padre el formulario o registro editado
						ElementoMenu::updateAll(['elemento_padre_id' => $ElementoMenu->id_elemento], 'id_elemento = '.$model->id_elemento);
						Formulario::updateAll(['elemento_padre_id' => $ElementoMenu->id_elemento], 'id_formulario = '.$model->id_formulario);

						$elemento_padre_id = $ElementoMenu->id_elemento;
					}

					// Se actualiza el orden de los elementos del menú
					$elementosmenu = ElementoMenu::find()
						->where("elemento_padre_id=:id_elemento", [':id_elemento' => $elemento_padre_id])
						->orderBy('nombre ASC')
					->All();
					foreach($elementosmenu AS $keyelementosmenu => $dataelementos){
						$dataelementos->orden = $keyelementosmenu + 1;
						$dataelementos->save();
					}

					// actualizar estado del menu(formulario) editado
					ElementoMenu::updateAll(['nombre' => $model->nombre,'elemento_padre_id' => $elemento_padre_id, 'activate' => $model->activate], 'id_elemento = '.$model->id_elemento);

					// Asignar permisos por defecto al formulario
					PerfilElementoMenuPermiso::deleteAll('id_elemento=:id_elemento AND id_perfil=:id_perfil', [':id_elemento' => $model->id_elemento, ':id_perfil' => 1]);
					PerfilElementoMenu::deleteAll('id_elemento=:id_elemento AND id_perfil=:id_perfil', [':id_elemento' => $model->id_elemento, ':id_perfil' => 1]);

					$PerfilElementoMenu = new PerfilElementoMenu();
					$PerfilElementoMenu->id_elemento = $model->id_elemento;
					$PerfilElementoMenu->id_perfil = 1;
					if(!$PerfilElementoMenu->save()){
						Yii::error("No se pudo crear PerfilElementoMenu: " . print_r($PerfilElementoMenu->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $model->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 1;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $model->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 2;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $model->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 3;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $model->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 4;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					$PerfilElementoMenuPermiso = new PerfilElementoMenuPermiso();
					$PerfilElementoMenuPermiso->id_elemento = $model->id_elemento;
					$PerfilElementoMenuPermiso->id_permiso = 11;
					$PerfilElementoMenuPermiso->id_perfil = 1;
					if(!$PerfilElementoMenuPermiso->save()){
						Yii::error("No se pudo crear PerfilElementoMenuPermiso: " . print_r($PerfilElementoMenuPermiso->getErrors(), true), "error", "application.FormularioController");
						$transaction->rollback();
					}

					// Si se cambio el formulario se modifica nombre de la tabla
					$nombre_nuevo_formulario = strtolower($objetos->limpiarCaracteresEspeciales($model->nombre));
					// echo $nombre_actual_formulario .'1='. $nombre_nuevo_formulario;die;
					if($nombre_actual_formulario != $nombre_nuevo_formulario){
						$update_name = "
							ALTER TABLE propia_".str_replace(' ', '_', $nombre_actual_formulario)." 
							RENAME propia_".str_replace(' ', '_', $nombre_nuevo_formulario).",
							CHANGE id_propia_".str_replace(' ', '_', $nombre_actual_formulario)." id_propia_".str_replace(' ', '_', $nombre_nuevo_formulario)." int(11) NOT NULL;
						";
						// Yii::$app->db->createCommand($update_name)->query();
					}

					// $cantidad_registros = "SELECT count(*) AS cant_registros from propia_".str_replace(' ', '_', $nombre_nuevo_formulario);
					$cantidad_registros = "SELECT count(*) AS cant_registros FROM information_schema.TABLES WHERE upper(TABLE_NAME) = upper('propia_".str_replace(' ', '_', $model->nombre)."')";

					// echo "<pre>cantidad_registros : ";print_r(Yii::$app->db->createCommand($cantidad_registros)->queryAll()[0]['cant_registros']);die;

					$columnas = explode('<|>', TRIM(Yii::$app->request->post('tipocampo'),'<|>'));

					// Si el formulario creado no tiene registros
					if(Yii::$app->db->createCommand($cantidad_registros)->queryAll()[0]['cant_registros'] == 0){
						// Borrar todos los campos guardados
						CampoFormulario::deleteAll('id_formulario=:id_formulario', [':id_formulario' => $model->id_formulario]);
						$lista_campos = '';$ordencampo = 1;
						foreach($columnas AS $campos){
							$datacampo = explode('||',$campos);
							$campoformulario = new CampoFormulario();
							$campoformulario->id_formulario = $model->id_formulario;

							$tipocampo = $datacampo[0];
							$count = count($datacampo ?? []);
							if($count > 2){
								if($tipocampo == 'operacion'){
									$id_formulario_atributo = null;	
									$nombre_campo = $datacampo[1];

									// $formula = TRIM(strtolower(str_replace(' ','_',$datacampo[2])));

									// echo "<pre>inicio_atributo : ";print_r(explode('inicio_atributo', $datacampo[2]));
									$array_equivalencias_atributos = [];
									foreach(explode('inicio_atributo', $datacampo[2]) AS $attrformula){
										$mystring = $attrformula;
										$findme   = 'fin_atributo';
										$pos = strpos($mystring, $findme);
										if ($pos !== false) {
											// echo '<br/>attrformula '.$attrformula;
											// echo "<pre>";print_r(explode('fin_atributo', $attrformula)); 
											// echo "<pre>id_atributo : ";print_r('inicio_atributo'.explode('fin_atributo', $attrformula)[0].'fin_atributo'.' = '.explode('fin_atributo', $attrformula)[0]); 

											$FormularioAtributo = FormularioAtributo::findOne(explode('fin_atributo', $attrformula)[0]);
											// Si el campo es de la tabla clase activo, se corrige el nombre del campo
											if($FormularioAtributo->nombre_tabladb){
												$atributo = str_replace('clase parte','clase activo',$FormularioAtributo->nombre_tabladb).'.'.$FormularioAtributo->campo_tabladb;
												$array_equivalencias_atributos['inicio_atributo'.explode('fin_atributo', $attrformula)[0].'fin_atributo'] = $atributo;
											}
										}
									}
									// echo "<pre>array_equivalencias_atributos : ";print_r($array_equivalencias_atributos);die;

									if($array_equivalencias_atributos){
										// Reemplazar los atributos por sus equivalencias
										foreach($array_equivalencias_atributos AS $keyattr => $valueattr){
											$datacampo[2] = str_replace($keyattr,$valueattr,$datacampo[2]);
										}

										$formula = $datacampo[2];
									}else{
										$formula = TRIM(strtolower(str_replace(' ','_',$datacampo[2])));
									}
								}else{
									$id_formulario_atributo = $datacampo[1];
									$nombre_campo = $datacampo[2];
									$formula = null;

									$FormularioAtributo = FormularioAtributo::findOne($id_formulario_atributo);
									// Si el campo es de la tabla clase activo, se corrige el nombre del campo
									if($FormularioAtributo->nombre_tabladb == 'clase_activo'){
										$nombre_campo = str_replace('clase parte','clase activo',strtolower($nombre_campo));
									}
								}
							}else{
								$nombre_campo = $datacampo[1];
								$id_formulario_atributo = null;	
							}

							if($tipocampo != 'field' && $tipocampo != 'numeric'){
								$campoformulario->id_formulario_atributo = $id_formulario_atributo;
							}

							if(Yii::$app->params['tipo_letra'] == 'none')
								$nombre_campo = $nombre_campo;
							if(Yii::$app->params['tipo_letra'] == 'uppercase')
								$nombre_campo = mb_strtoupper($nombre_campo);
							if(Yii::$app->params['tipo_letra'] == 'lowercase')
								$nombre_campo = mb_strtolower($nombre_campo);
							if(Yii::$app->params['tipo_letra'] == 'capitalize')
								$nombre_campo = ucwords(mb_strtolower($nombre_campo));

							$nombre_tabladb = strtolower($objetos->limpiarCaracteresEspeciales(str_replace(' ','_',$nombre_campo)));
							$campoformulario->tipo_campo = $tipocampo;
							$campoformulario->nombre = $nombre_campo;
							$campoformulario->nombre_campo = $nombre_tabladb?$nombre_tabladb:null;
							$campoformulario->formula = strtolower($formula);
							$campoformulario->orden = $ordencampo;
							$campoformulario->usuario_id = Yii::$app->user->id;
							$campoformulario->fecha_creacion = date('Y-m-d H:i:s');
							$campoformulario->activate = 1;
							if(!$campoformulario->save()){
								Yii::error("No se pudo crear CampoFormulario: " . print_r($campoformulario->getErrors(), true), "error", "application.FormularioController");
								$transaction->rollback();
							}

							if($tipocampo == 'select'){
								if($FormularioAtributo->tipo == 'datetime'){
									$lista_campos.= "$campoformulario->nombre_campo datetime DEFAULT '0000-00-00',";
								}else{
									if($FormularioAtributo->tipo == 'tablabasica' || $FormularioAtributo->tipo == 'tablaempresa'){
										$nombrecampo = "id_$FormularioAtributo->nombre_tabladb";
									}else{
										// Se valida que aunque es un atributo (select). Este fue creado como un tipo campo
										if($FormularioAtributo->tipo == 'field'){
											$nombrecampo = "$campoformulario->nombre_campo";

											CampoFormulario::updateAll([
												'tipo_campo' => $FormularioAtributo->tipo,
											], 'id_campo_formulario = '.$campoformulario->id_campo_formulario.' AND id_formulario = '.$campoformulario->id_formulario);
										}else{
											$nombrecampo = "id_$nombre_tabladb";
										}
									}

									$lista_campos.= "\n$nombrecampo varchar(".Yii::$app->params['cantidad_caracteres_campo_tabla_propia']."), ";
								}
							}else{
								if($tipocampo == 'field'){
									$lista_campos.= "\n$campoformulario->nombre_campo varchar(".Yii::$app->params['cantidad_caracteres_campo_tabla_propia']."), ";
								}else{
									if($tipocampo == 'operacion')
										$lista_campos.= "\n$campoformulario->nombre_campo text, ";
									else
										$lista_campos.= "\n$campoformulario->nombre_campo decimal(15,0), ";
								}	
							}

							$ordencampo++;
						}

						if($lista_campos != ''){
							$create_table = "
								DROP TABLE IF EXISTS propia_".str_replace(' ', '_', $nombre_nuevo_formulario).";
								CREATE TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)."(
								   id_propia_".str_replace(' ', '_', strtolower($model->nombre))." int(11) NOT NULL AUTO_INCREMENT,
								   $lista_campos
								   id_empresa int(11) NOT NULL,
								   fecha_creacion timestamp NOT NULL DEFAULT current_timestamp(),
								   usuario_id  int(11) NOT NULL,
								   activate tinyint(1) NOT NULL,
								   PRIMARY KEY( id_propia_".str_replace(' ', '_', strtolower($model->nombre)).")
								);
							";
							// echo "<pre>".$create_table;die;
							// Yii::$app->db->createCommand($create_table)->query();
						}
					}else{
						// Si el formulario tiene registros
						$ordencampo = 1;
						foreach($columnas AS $campos){
							$datacampo = explode('||',$campos);
// echo "<pre>datacampo : ";print_r($datacampo);
							$tipocampo = $datacampo[0];
							if($tipocampo == 'select'){
								$nombre_campo = $datacampo[2];
								$id_formulario_atributo = $datacampo[1];
								$formula = null;
							}else{
								$nombre_campo = $datacampo[1];
								$id_formulario_atributo = null;
								$formula = null;

								if($tipocampo == 'operacion'){
									// $formula = TRIM(strtolower(str_replace(' ','_',$datacampo[2])));
	
									// echo "<pre>inicio_atributo : ";print_r(explode('inicio_atributo', $datacampo[2]));
									$array_equivalencias_atributos = [];
									foreach(explode('inicio_atributo', $datacampo[2]) AS $attrformula){
										$mystring = $attrformula;
										$findme   = 'fin_atributo';
										$pos = strpos($mystring, $findme);
										if ($pos !== false) {
											// echo '<br/>attrformula '.$attrformula;
											// echo "<pre>";print_r(explode('fin_atributo', $attrformula)); 
											// echo "<pre>id_atributo : ";print_r('inicio_atributo'.explode('fin_atributo', $attrformula)[0].'fin_atributo'.' = '.explode('fin_atributo', $attrformula)[0]); 

											$FormularioAtributo = FormularioAtributo::findOne(explode('fin_atributo', $attrformula)[0]);
											// Si el campo es de la tabla clase activo, se corrige el nombre del campo
											if($FormularioAtributo->nombre_tabladb){
												$atributo = str_replace('clase parte','clase activo',$FormularioAtributo->nombre_tabladb).'.'.$FormularioAtributo->campo_tabladb;
												$array_equivalencias_atributos['inicio_atributo'.explode('fin_atributo', $attrformula)[0].'fin_atributo'] = $atributo;
											}
										}
									}
									// echo "<pre>array_equivalencias_atributos : ";print_r($array_equivalencias_atributos);//die;

									// Reemplazar los atributos por sus equivalencias
									foreach($array_equivalencias_atributos AS $keyattr => $valueattr){
										$datacampo[2] = str_replace($keyattr,$valueattr,$datacampo[2]);
									}

									$formula = $datacampo[2];
								}
							}

							if($tipocampo == 'select' || $tipocampo == 'operacion'){
								$IDCampoFormulario = $datacampo[3];
							}else{
								$IDCampoFormulario = $datacampo[2];
							}
// echo '<br/>IDCampoFormulario '.$IDCampoFormulario;die;

							if(Yii::$app->params['tipo_letra'] == 'none')
								$nombre_campo = $nombre_campo;
							if(Yii::$app->params['tipo_letra'] == 'uppercase')
								$nombre_campo = mb_strtoupper($nombre_campo);
							if(Yii::$app->params['tipo_letra'] == 'lowercase')
								$nombre_campo = mb_strtolower($nombre_campo);
							if(Yii::$app->params['tipo_letra'] == 'capitalize')
								$nombre_campo = ucwords(mb_strtolower($nombre_campo));

							// Si campo existe
							$CampoFormulario = CampoFormulario::findOne([$IDCampoFormulario]);
							if($IDCampoFormulario){
// echo "<pre>datacampo : ";print_r($datacampo);

								$nombre_actual_campo = strtolower($objetos->limpiarCaracteresEspeciales(str_replace(' ','_',$CampoFormulario->attributes['nombre'])));
								$nombre_nuevo_campo = strtolower($objetos->limpiarCaracteresEspeciales(str_replace(' ','_',$nombre_campo)));
								// echo '<br/>campo : '.$nombre_actual_campo.' '.$nombre_nuevo_campo;

								$tipo_actual_campo = $CampoFormulario->tipo_campo;

								// Si hay cambio entre el tipo de atributo existente y la edicion
								if($tipo_actual_campo != $tipocampo || $nombre_actual_campo != $nombre_nuevo_campo){
// echo '<br/>tipo_campo_actual : '.$tipo_actual_campo.' != '.$tipocampo;
									if($tipocampo == 'select'){
										$FormularioAtributo = FormularioAtributo::findOne($id_formulario_atributo);

										if($FormularioAtributo->tipo == 'datetime'){
											$actualizar_campo = "
												ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)."
												CHANGE $nombre_actual_campo $nombre_nuevo_campo datetime DEFAULT '0000-00-00';
											";
										}else{
											if($FormularioAtributo->tipo == 'tablabasica' || $FormularioAtributo->tipo == 'tablaempresa'){
												$nombre_nuevo_campo = "id_$FormularioAtributo->nombre_tabladb";
											}else{
												$nombre_nuevo_campo = "id_$nombre_nuevo_campo";
											}

											// Se valida que aunque es un atributo (select). Este fue creado como un tipo campo
											if($FormularioAtributo->tipo == 'field'){
												$actualizar_campo = "
													ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)."
													CHANGE $nombre_actual_campo $nombre_nuevo_campo varchar(".Yii::$app->params['cantidad_caracteres_campo_tabla_propia'].");
												";

												$tipocampo = $FormularioAtributo->tipo;
											}else{
												if($FormularioAtributo->tipo == 'operacion'){
													$actualizar_campo = "
														ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)."
														CHANGE $nombre_actual_campo $nombre_nuevo_campo text;
													";
												}else{
													$actualizar_campo = "
														ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)."
														CHANGE $nombre_actual_campo $nombre_nuevo_campo int(11);
													";
												}
											}
										}

										CampoFormulario::updateAll([
											'tipo_campo' => $tipocampo,
											'nombre' => $nombre_nuevo_campo,
											'nombre_campo' => $nombre_nuevo_campo,
											'formula' => $formula,
											'usuario_id' => Yii::$app->user->id,
											'id_formulario_atributo' => $id_formulario_atributo,
											'fecha_creacion' => date('Y-m-d H:i:s')
										], 'id_campo_formulario = '.$IDCampoFormulario.' AND id_formulario = '.$model->id_formulario);											
									}else{
										CampoFormulario::updateAll([
											'tipo_campo' => $tipocampo,
											'nombre' => $nombre_nuevo_campo,
											'nombre_campo' => $nombre_nuevo_campo,
											'formula' => $formula,
											'usuario_id' => Yii::$app->user->id,
											'id_formulario_atributo' => null,
											'fecha_creacion' => date('Y-m-d H:i:s')
										], 'id_campo_formulario = '.$IDCampoFormulario.' AND id_formulario = '.$model->id_formulario);										

										if($tipocampo == 'numeric'){
											$actualizar_campo = "
												ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)."
												CHANGE $nombre_actual_campo $nombre_nuevo_campo decimal(15,0);
											";	
										} else {
											$actualizar_campo = "
												ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)."
												CHANGE $nombre_actual_campo $nombre_nuevo_campo varchar(".Yii::$app->params['cantidad_caracteres_campo_tabla_propia'].");
											";
										}
									}
									// echo "<pre>actualizar_campo : ";print_r($actualizar_campo);//die;
									// Yii::$app->db->createCommand($actualizar_campo)->query();
								}

								CampoFormulario::updateAll([
									'formula' => $formula,
									'orden' => $ordencampo,
								], 'id_campo_formulario = '.$IDCampoFormulario.' AND id_formulario = '.$model->id_formulario);
							}else{
								// Si no campo existe
								$nombre_tabladb = strtolower($objetos->limpiarCaracteresEspeciales(str_replace(' ','_',$nombre_campo)));
								$newcampoformulario = new CampoFormulario();
								$newcampoformulario->id_formulario = $model->id_formulario;
								$newcampoformulario->id_formulario_atributo = $id_formulario_atributo;
								$newcampoformulario->tipo_campo = $tipocampo;
								$newcampoformulario->nombre = $nombre_campo;
								$newcampoformulario->nombre_campo = $nombre_tabladb;
								$newcampoformulario->formula = $formula;
								$newcampoformulario->orden = $ordencampo;
								$newcampoformulario->usuario_id = Yii::$app->user->id;
								$newcampoformulario->fecha_creacion = date('Y-m-d H:i:s');
								$newcampoformulario->activate = 1;
								if(!$newcampoformulario->save()){
									Yii::error("No se pudo crear CampoFormulario: " . print_r($newcampoformulario->getErrors(), true), "error", "application.FormularioController");
									$transaction->rollback();
								}

								if($id_formulario_atributo){
									$FormularioAtributo = FormularioAtributo::findOne($id_formulario_atributo);
								}
// echo "\n<pre>FormularioAtributo : ";
// echo "\ntipocampo : ".$tipocampo;
// echo "\nFormularioAtributo->tipo : ";print_r($FormularioAtributo->tipo);
								if($tipocampo == 'select'){
									if($FormularioAtributo->tipo == 'datetime'){
										$agregar_campo = "
											ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)." 
											ADD COLUMN IF NOT EXISTS $newcampoformulario->nombre_campo datetime DEFAULT '0000-00-00' AFTER id_empresa;
										";
									}else{
										if($FormularioAtributo->tipo == 'tablabasica' || $FormularioAtributo->tipo == 'tablaempresa'){
											$agregar_campo = "
												ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)." 
												ADD COLUMN IF NOT EXISTS id_$FormularioAtributo->nombre_tabladb int(11) AFTER id_empresa;
											";
										}else{
											// Se valida que aunque es un atributo (select). Este fue creado como un tipo campo
											if($FormularioAtributo->tipo == 'field'){
												$agregar_campo = "
													ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)." 
													ADD COLUMN IF NOT EXISTS $newcampoformulario->nombre_campo varchar(".Yii::$app->params['cantidad_caracteres_campo_tabla_propia'].") AFTER id_empresa;
												";
											}else {
												$agregar_campo = "
													ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)." 
													ADD COLUMN IF NOT EXISTS id_$nombre_tabladb int(11) AFTER id_empresa;
												";
											}
										}
									}
								}else{
									if($tipocampo == 'field'){
										$agregar_campo = "
											ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)." 
											ADD COLUMN IF NOT EXISTS $newcampoformulario->nombre_campo varchar(".Yii::$app->params['cantidad_caracteres_campo_tabla_propia'].") AFTER id_empresa;
										";
									}else{
										if($tipocampo == 'operacion'){
											$agregar_campo = "
												ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)." 
												ADD COLUMN IF NOT EXISTS $newcampoformulario->nombre_campo text AFTER id_empresa;
											";
										}else{
											$agregar_campo = "
												ALTER TABLE propia_".str_replace(' ', '_', $nombre_nuevo_formulario)." 
												ADD COLUMN IF NOT EXISTS $newcampoformulario->nombre_campo decimal(15,0) AFTER id_empresa;
											";
										}
									}
								}

								// echo "<pre>agregar_campo : ";print_r($agregar_campo); die;
								// Yii::$app->db->createCommand($agregar_campo)->query();
							}

							$ordencampo++;
// echo '<br>=======================================';
						}
					}
				}

				// die('---');
				$transaction->commit();
                return $this->redirect(['view', 'id' => $model->id_formulario]);
            }

            // Se obtiene lista modelos evaluacion
            $modelos = FormularioAtributo::find()
                ->where("activate=:activate", [':activate' => 1])
                ->orderBy('nombre')
            ->All();
            $array_atributos = [];
            foreach ($modelos as $key => $value) {
                $array_atributos[$value->id_formulario_atributo] = $value->nombre;
            }

			// Se obtiene lista menu
            $menus = ElementoMenu::find()
				->distinct()
				->select('id_elemento, nombre')
                ->where("(elemento_padre_id=:elemento_padre_id OR id_elemento=:id_elemento) AND activate=:activate", [':elemento_padre_id' => $id_elemento_padre['id_elemento'], ':id_elemento' => $id_elemento_padre['id_elemento'],':activate' => 1])
                ->andWhere(['<>','id_elemento', $model->id_elemento])
				->orderBy('nombre')
            ->All();
			$array_modulos_menu = [];
			foreach($menus AS $key => $data){
				$array_modulos_menu[$data->id_elemento] = $data->nombre;
			}

            // Se obtiene lista campos formulario
            $CampoFormulario = CampoFormulario::find()
                ->where("id_formulario=:id_formulario AND activate=:activate", [':id_formulario' => $id,':activate' => 1])
                ->orderBy('orden')
            ->All();
			$array_columnas = [];
            foreach ($CampoFormulario as $key => $value) {
				// echo "<pre>";print_r($value->formularioAtributo);
                $array_columnas[$value->orden] = [
					'nombre' => $value->nombre,
					'id_formulario_atributo' => $value->id_formulario_atributo,
					'id_campo_formulario' => $value->id_campo_formulario,
					'tipo_campo' => $value->tipo_campo,
					'formula' => $value->formula,
				];
            }

			// Consultar si formulario esta en uso
			// $tabla = "SELECT COUNT(fecha_creacion) AS reg FROM propia_".strtolower(str_replace(' ', '_', $model->nombre));	
			$tabla = "SELECT count(*) AS reg FROM information_schema.TABLES WHERE TABLE_NAME = 'propia_".str_replace(' ', '_', $model->nombre)."'";

			$en_uso = 'N';
			if(Yii::$app->db->createCommand($tabla)->queryOne()['reg']>0){
				$en_uso = 'S';
			}

            return $this->render('_form', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar Formulario',
                'model' => $model,
                'permisos' => $permisos,
				'array_modulos_menu' => $array_modulos_menu,
				'array_atributos' => $array_atributos,
				'array_columnas' => $array_columnas,
				'en_uso' => $en_uso,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    /**
     * Deletes an existing Formulario model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Formulario model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Formulario the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Formulario::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionRevisarexistentes(){
		// Creación
		if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
			$model = Formulario::find()
				->where("codigo=:codigo", [":codigo" =>  Yii::$app->request->post('identificacion')])
			->One();
			if($model){
				return 1;
			}
			return 0;
		}

		// Edicion
		if(Yii::$app->request->post('edicion')){
			$model = Formulario::find()
		->where("codigo=:codigo AND id_formulario<>:id_formulario", [":codigo" =>  Yii::$app->request->post('identificacion'), ':id_formulario' => Yii::$app->request->post('edicion')])
			->One();
			if($model){
				return 1;
			}
			return 0;
		}
    }
}
