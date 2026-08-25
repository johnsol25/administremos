<?php

namespace app\controllers;

use Yii;
use app\models\Parte;
use app\models\ParteSearch;
use app\models\ParteAtributo;
use app\models\TipoEmbalaje;
use app\models\DisposicionFinal;
use app\models\RequisitoAlmacenamiento;
use app\models\MaterialFabricacion;
use app\models\CalidadRepuesto;
use app\models\TipoFabricacion;
use app\models\IntervaloPeso;
use app\models\IntervaloVolumen;
use app\models\ParteMarcaMaterialFabricacion;
use app\models\ParteMarcaRequisitoAlmacenamiento;
use app\models\ParteMarcaRelacionTmaestra;
use app\models\ParteParteAtributo;
use app\models\Modelo;
use app\models\ClaseActivo;
use app\models\Documento;
use yii\web\UploadedFile;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Users;
use app\models\Consultas;
use app\models\GrupoInventario;
use app\models\CuentaContable;
use app\models\Marca;
use app\models\ParteMarca;
use app\models\ParteMarcaUbicacion;
use app\models\LugarFabricacionParte;
use app\models\Proveedor;
use app\models\Politica;
use app\models\VariableControl;
use app\models\EstructuraArbol;
use app\models\LugarAlmacenamiento;
use app\models\ClasificacionAbc;

use app\models\DocumentoExterno;
use app\models\DocumentoExternoParte;

/**
 * ParteController implements the CRUD actions for Parte model.
 */
class ParteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        date_default_timezone_set('America/Bogota');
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
        if(!isset(Yii::$app->user->identity->menu[$id_elemento])){
            return false;
        }
        $array = Yii::$app->user->identity->menu[$id_elemento];
        $keys = array();
        foreach ($array['opciones'] as $key => $cur_value) {
           if($key == $id_modulo){
                $permisos = $array['opciones'][$key]['permisos'];
           }
            if(count($cur_value['opciones']) >0 ){
                foreach ($cur_value['opciones'] as $key1 => $value) {
                    if($key1 == $id_modulo){
                        $permisos = $cur_value['opciones'][$key1]['permisos'];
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
     * Lists all Parte models.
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
                'message' => 'Section not allowed',
            ]);
        }

        //Se consulta id_modulo porque esta en otro controlador
        foreach (Yii::$app->user->identity->menu as $key => $value) {
            if($value['url'] == 'gestiontareas')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Error creating user form',
            ]);
        }

        $lugar_almacenamiento = LugarAlmacenamiento::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_lugar_almacenamiento = [];
        	foreach ($lugar_almacenamiento as $key => $value) {
            $array_lugar_almacenamiento[$value['id_lugar_almacenamiento']] = $value['nombre'];
        }

         $clasificacion_abc = ClasificacionAbc::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_abc = [];
            foreach ($clasificacion_abc as $key => $value) {
            $array_clasificacion_abc[$value['id_clasificacion_abc']] = $value['nombre'];
        }


        $searchModel = new ParteSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'id_modulo' => $id_modulo,
            'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Listado partes',
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'permisos' => $permisos,
            'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
            'array_clasificacion_abc'=>$array_clasificacion_abc,
        ]);
    }

    /**
     * Displays a single Parte model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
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
                    'message' => 'Section not allowed',
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'gestiontareas')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

            $model = $this->findModel($id);

            $Marcas = Marca::find()
                    ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                    ->all();
            $array_marcas = [];
            foreach ($Marcas as $key => $value) {
                $array_marcas[$value['attributes']['id_marca']] = $value['attributes']['nombre'];
            }

            $Marcas = Proveedor::find()
                    ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                    ->all();
            $lista_proveedores = [];
            foreach ($Marcas as $key => $value) {
                $lista_proveedores[$value['attributes']['id_proveedor']] = $value['attributes']['descripcion'];
            }

            $lista_atributos_creacion = (new Consultas)->AtributosParte($id, 1);

            $lista_atributos_caracterizacion = (new Consultas)->AtributosParte($id, 2);

            $lista_atributos_clasificacion = (new Consultas)->AtributosParte($id, 3);

            $tipo_embalaje = TipoEmbalaje::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_tipo_embalaje = [];
            foreach ($tipo_embalaje as $key => $value) {
                $lista_tipo_embalaje[$value['attributes']['id_tipo_embalaje']] = $value['attributes']['nombre'];
            }

            $disposicion_final = DisposicionFinal::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_disposicion_final = [];
            foreach ($disposicion_final as $key => $value) {
                $lista_disposicion_final[$value['attributes']['id_disposicion_final']] = $value['attributes']['nombre'];
            }

            $requisito_almac = RequisitoAlmacenamiento::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_requisito_almac = [];
            foreach ($requisito_almac as $key => $value) {
                $lista_requisito_almac[$value['attributes']['id_requisito_almacenamiento']] = $value['attributes']['nombre'];
            }

            $material_fabric = MaterialFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_material_fabric = [];
            foreach ($material_fabric as $key => $value) {
                $lista_material_fabric[$value['attributes']['id_material_fabricacion']] = $value['attributes']['nombre'];
            }

            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            $tipo_fabricacion = TipoFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_tipo_fabricacion = [];
            foreach ($tipo_fabricacion as $key => $value) {
                $lista_tipo_fabricacion[$value['attributes']['id_tipo_fabricacion']] = $value['attributes']['nombre'];
            }

            $intervalo_volumen = IntervaloVolumen::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_intervalo_volumen = [];
            foreach ($intervalo_volumen as $key => $value) {
                $lista_intervalo_volumen[$value['attributes']['id_intervalo_volumen']] = $value['attributes']['nombre'];
            }

            $intervalo_peso = IntervaloPeso::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_intervalo_peso = [];
            foreach ($intervalo_peso as $key => $value) {
                $lista_intervalo_peso[$value['attributes']['id_intervalo_peso']] = $value['attributes']['nombre'];
            }

            $VariableControl = VariableControl::find()
                    ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                    ->all();
            $lista_variable_control = [];
            foreach ($VariableControl as $key => $value) {
                $lista_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
            }

            $Modelo = Modelo::find()
                        ->where("activate=:activate", [":activate" => 1])
                        ->orderBy(['nombre' => SORT_ASC])
                        ->All();
            $array_modelo = [];
            foreach ($Modelo as $key => $value) {
                $array_modelo[$value['attributes']['id_modelo']] = $value['attributes']['nombre'];
            }


            $ClaseActivo = ClaseActivo::find()
                        ->where("activate=:activate", [":activate" => 1])
                        ->orderBy(['nombre' => SORT_ASC])
                        ->All();
            $array_clase_activo = [];
            foreach ($ClaseActivo as $key => $value) {
                $array_clase_activo[$value['attributes']['id_clase_activo']] = $value['attributes']['nombre'];
            }

            $documento = Documento::find()
                        // ->innerJoinWith('activo', 'activo.id_activo = documento.id_activo')
                        ->where("documento.activate=:activate AND documento.id_parte=:id_parte AND tipo IN(50,51,52,53)", [":activate" => 1, ":id_parte" => $id])
                        ->orderBy(['nombre' => SORT_ASC])
                        ->All();
            $array_documento = [];
            foreach ($documento as $key => $value) {
                $array_documento[$value['attributes']['tipo']][] = [
                    "id_documento" => $value['attributes']['id_documento'],
                    "nombre" => $value['attributes']['nombre'],
                    "descripcion" => $value['attributes']['descripcion'],
                ];
            }

            // Obtener nodo padre de la parte
            $EstructuraArbolPadre = EstructuraArbol::find()
                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $model->id_estructura_arbol])
                ->One();


            $EstructuraArbol = EstructuraArbol::find()
                ->where("activate=:activate AND id_arbol=:id_arbol AND id_estructura_arbol<>:id_estructura_arbol", [":activate" => 1, "id_arbol" => 3, 'id_estructura_arbol' => $model->id_estructura_arbol])
                ->all();
            $lista_estructura_arbol = [];
            if(!$EstructuraArbol){
                $lista_estructura_arbol[0] = Yii::$app->user->identity->empresa;
            }
            foreach ($EstructuraArbol as $key => $value) {
                $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = $value['attributes']['nombre'];
            }

            $documento_externos = (new Consultas)->DocumentoExternoParte($id);
            $array_documento_externos = [];
            foreach ($documento_externos as $key => $value) {
                $array_documento_externos[$key] = $value['nombre'];
                if($value['asignado'])
                    $id_documento_asignado = $value['asignado'];
            }
 
 
            $politica = Politica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
                ->All();
            $array_politica = [];
            foreach ($politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
            }

            $lugar_almacenamiento = LugarAlmacenamiento::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_lugar_almacenamiento = [];
        	foreach ($lugar_almacenamiento as $key => $value) {
				$array_lugar_almacenamiento[$value['id_lugar_almacenamiento']] = $value['nombre'];
			}

			$clasificacion_abc = ClasificacionAbc::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_abc = [];
            foreach ($clasificacion_abc as $key => $value) {
				$array_clasificacion_abc[$value['id_clasificacion_abc']] = $value['nombre'];
			}
 
 
            return $this->render('view', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Detalle parte',
                'model' => $model,
                'array_modelo' => $array_modelo,
                'array_clase_activo' => $array_clase_activo,
                'array_tipo_embalaje' => $lista_tipo_embalaje,
                'array_disposicion_final' => $lista_disposicion_final,
                'array_requisito_almac' => $lista_requisito_almac,
                'array_material_fabric' => $lista_material_fabric,
                'array_calidad_repuesto' => $lista_calidad_repuesto,
                'array_tipo_fabricacion' => $lista_tipo_fabricacion,
                'array_intervalo_volumen' => $lista_intervalo_volumen,
                'array_intervalo_peso' => $lista_intervalo_peso,
                'array_variable_control' => $lista_variable_control,
                // 'array_atributos_creacion' => (new Consultas)->AtributosPartes(1),
                // 'array_atributos_caracterizacion' => (new Consultas)->AtributosPartes(2),
                // 'array_atributos_clasificacion' => (new Consultas)->AtributosPartes(3),
                'SistemasMedida' => (new Consultas)->SistemasMedida(1),
				'array_politica_manto' => $array_politica,
                'array_marcas' => $array_marcas,
                'lista_localidades' => (new Consultas)->lista_localidades(),
                'lista_proveedores' => $lista_proveedores,
                'MarcaPartes' => (new Consultas)->MarcaPartes($id, 1),
                'array_documento' => $array_documento,
                'lista_estructura_arbol' => $lista_estructura_arbol,
                'id_nodo_padre' => isset($EstructuraArbolPadre['estructura_arbol_padre_id'])?$EstructuraArbolPadre['estructura_arbol_padre_id']:'',
                'array_atributos_creacion' => $lista_atributos_creacion,
                'array_atributos_caracterizacion' => $lista_atributos_caracterizacion,
                'array_atributos_clasificacion' => $lista_atributos_clasificacion,
                'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'array_documento_externos' => $array_documento_externos,
                'id_documento_asignado' => isset($id_documento_asignado)?$id_documento_asignado:null,
                'permisos' => $permisos,
				'array_clasificacion_abc'=>$array_clasificacion_abc,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo Visualizar la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }

    /**
     * Creates a new Parte model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        try{
            date_default_timezone_set('America/Bogota');
            $respuesta = $this->verificarAcceso();
            if($respuesta == 1){
                Yii::$app->user->logout();
                return $this->redirect(["site/login"]);
            }

           if($respuesta == 2){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Section not allowed',
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'gestiontareas')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

            $model = new Parte();
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();
                // echo "<pre>";print_r(Yii::$app->request->post());
                // echo "<pre>";print_r($_FILES);die;
                if($model->save()){
                    // Si se digita el nombre del padre
                    if(Yii::$app->request->post('nombre_nodo')){
                        // Validar que el nodo empresa no exista
                        $EstructuraArbol = EstructuraArbol::find()
                            ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])
                            ->One();
                        $lista_estructura_arbol = [];
                        if(!$EstructuraArbol){
                            // Se crea nodo que representa la parte
                            $array_data = [
                                'nombre' =>Yii::$app->user->identity->empresa,
                                'orden' => 1,
                                'estructura_arbol_padre_id' => 0,
                                'clase_original_id' => 1,
                                'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                                'id_arbol' => 3
                            ];

                            $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                            EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                        }

                        // Se crea nodo digitado
                        $array_data = [
                            'nombre' => Yii::$app->request->post('nombre_nodo'),
                            'orden' => 1,
                            'estructura_arbol_padre_id' => isset($EstructuraArbol['id_estructura_arbol'])?$EstructuraArbol['id_estructura_arbol']:$id_arbol_creado,
                            'clase_original_id' => 0,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3
                        ];

                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

                        // Se crea nodo que representa la parte
                        $array_data = [
                            'nombre' =>$model->nombre,
                            'orden' => 1,
                            'estructura_arbol_padre_id' => $id_arbol_creado,
                            'clase_original_id' => $model->id_parte,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3,
                            'cant_parte' => Yii::$app->request->post('parte_attr21')?Yii::$app->request->post('parte_attr21'):0,
                        ];

                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_arbol_creado], 'id_parte = '.$model->id_parte);
                        // exit("digitado");
                    }

                    // Se elije un padre de la lista de existentes
                    $id = Yii::$app->request->post('Parte')['id_estructura_arbol'];
                    if($id){
                        // Si el nodo origen que es la empresa
                        if($id == 1){
                            // Validar que el nodo empresa no exista
                            $EstructuraArbol = EstructuraArbol::find()
                                ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])
                                ->One();
                            $lista_estructura_arbol = [];
                            if(!$EstructuraArbol){
                                $array_data = [
                                    'nombre' =>Yii::$app->user->identity->empresa,
                                    'orden' => $id,
                                    'estructura_arbol_padre_id' => 0,
                                    'clase_original_id' => 0,
                                    'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                                    'id_arbol' => 3
                                ];
                                $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                                EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                            }
                            $id_arbol_creado = isset($id_arbol_creado)?$id_arbol_creado:$EstructuraArbol['id_estructura_arbol'];
                        }

                        // Obtener el valor orden del ultimo nodo ordenado del padre elegido
                        $orden = EstructuraArbol::find()
                            ->where("id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", ["id_arbol" => 3, 'estructura_arbol_padre_id' => $model->id_estructura_arbol])
                            ->max('orden');

                        // Se crea nodo que representa la parte
                        $array_data = [
                            'nombre' =>$model->nombre,
                            'orden' => $orden+1,
                            'estructura_arbol_padre_id' => isset($id_arbol_creado)?$id_arbol_creado:$id,
                            'clase_original_id' => $model->id_parte,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3,
                            'cant_parte' => $model->cantidad_en_activo_mayor?$model->cantidad_en_activo_mayor:0,
                        ];
                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_arbol_creado], 'id_parte = '.$model->id_parte);
                    }

                    // Se envia padre en blanco
                    if(!Yii::$app->request->post('nombre_nodo') && !Yii::$app->request->post('Parte')['id_estructura_arbol']){
                        // Validar que el nodo empresa no exista
                        $EstructuraArbol = EstructuraArbol::find()
                            ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])
                            ->One();
                        $lista_estructura_arbol = [];
                        if(!$EstructuraArbol){
                            // Se crea nodo origen que es la empresa
                            $array_data = [
                                'nombre' =>Yii::$app->user->identity->empresa,
                                'orden' => 1,
                                'estructura_arbol_padre_id' => 0,
                                'clase_original_id' => 0,
                                'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                                'id_arbol' => 3
                            ];

                            $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                            EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                        }

                        // Se crea nodo que representa la parte
                        $array_data = [
                            'nombre' =>$model->nombre,
                            'orden' => 1,
                            'estructura_arbol_padre_id' =>  isset($EstructuraArbol['id_estructura_arbol'])?$EstructuraArbol['id_estructura_arbol']:$id_arbol_creado,
                            'clase_original_id' => 1,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3,
                            'cant_parte' => $model->cantidad_en_activo_mayor?$model->cantidad_en_activo_mayor:0,
                        ];

                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);

                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_arbol_creado], 'id_parte = '.$model->id_parte);
                    }

                    DocumentoExternoParte::deleteAll('id_parte=:id_parte', [':id_parte' => $model->id_parte]);
                    if(Yii::$app->request->post('documentos_externos')){
                        $documento_externo = new DocumentoExternoParte();
                        $documento_externo->id_parte = $model->id_parte;
                        $documento_externo->id_documento_externo = Yii::$app->request->post('documentos_externos');
                        $documento_externo->usuario_id = Yii::$app->user->id;
                        $documento_externo->fecha_creacion = date('Y-m-d H:i:s');
                        $documento_externo->activate = 1;
                        if(!$documento_externo->save()){
                            Yii::error("No se pudo crear la documento_externo: " . print_r($documento_externo->getErrors(), true), "error", "application.controller.ParteController");
                            $transaction->rollback();
                        }
                    }

                    $archivo = (isset($_FILES)) ? $_FILES : null;
                    // Se inserta icono de la parte
                    if ($model->icono && $archivo['icono']['tmp_name']) {
                        $nombre_archivo = 'icono_parte_'.$model->id_parte.'.'.pathinfo($archivo['icono']['name'], PATHINFO_EXTENSION);
                        $model->icono = UploadedFile::getInstanceByName('icono');
                        $model->icono->saveAs('img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo);
                        $model->icono = $nombre_archivo;
                        $model->save();
                    }

                    // Se inserta archivo explosion
                    if ($archivo['explosion']['tmp_name']) {
                        $nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_explosion.'.pathinfo($archivo['explosion']['name'], PATHINFO_EXTENSION);
                        $explosion = new Documento();
                        $explosion->nombre = UploadedFile::getInstanceByName('explosion');
                        $explosion->nombre->saveAs('uploads/partes/'.$nombre_archivo);
                        $explosion->nombre = $nombre_archivo;
                        $explosion->descripcion = trim(Yii::$app->request->post('text_explosion'));
                        $explosion->tipo = 50;
                        $explosion->usuario_id = Yii::$app->user->id;
                        $explosion->id_parte = $model->id_parte;
                        if(!$explosion->save()){
                            Yii::error("No se pudo guardar el archivo explosion: " . print_r($explosion->getErrors(), true), "error", "application.controller.ParteController");
                            $transaction->rollback();
                            echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo explosion'));
                            exit;
                        }
                    }

                    // Borrar todos los atributos guardados
                    ParteParteAtributo::deleteAll('id_parte=:id_parte', [':id_parte' => $model->id_parte]);

                    $lista_atributos_creacion = (new Consultas)->AtributosParte($model->id_parte, 1);
                    foreach ($lista_atributos_creacion as $key => $value) {
                        $atributo = 'parte_attr'.$key;
                        // if(Yii::$app->request->post($atributo)){
                            $ParteParteAtributo = new ParteParteAtributo();
                            $ParteParteAtributo->id_parte_atributo = $key;
                            $ParteParteAtributo->id_parte = $model->id_parte;
                            $ParteParteAtributo->id_parte_marca = 0;
                            $ParteParteAtributo->valor = Yii::$app->request->post($atributo);
                            $ParteParteAtributo->creador = 1;
                            $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                            $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                            $ParteParteAtributo->activate = 1;
                            if(!$ParteParteAtributo->save()){
                                Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                            }
                        // }
                    }

                    $lista_atributos_caracterizacion = (new Consultas)->AtributosParte($model->id_parte, 2);

                    $lista_atributos_clasificacion = (new Consultas)->AtributosParte($model->id_parte, 3);
                    foreach ($lista_atributos_clasificacion as $key => $value) {
                        $atributo = 'parte_attr'.$key;
                        // if(Yii::$app->request->post($atributo)){
                            $ParteParteAtributo = new ParteParteAtributo();
                            $ParteParteAtributo->id_parte_atributo = $key;
                            $ParteParteAtributo->id_parte = $model->id_parte;
                            $ParteParteAtributo->id_parte_marca = 0;
                            $ParteParteAtributo->valor = Yii::$app->request->post($atributo);
                            $ParteParteAtributo->creador = 1;
                            $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                            $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                            $ParteParteAtributo->activate = 1;
                            if(!$ParteParteAtributo->save()){
                                Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                            }
                        // }
                    }

                    // Guardar marcas de la parte
                    $ind=1;
                    $marca = 'marca_'.$ind.'_marca';
                    $referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
					$descripcion_extension = 'marca_'.$ind.'_descripcion_extension';
                    $tipo_embalaje = 'marca_'.$ind.'_tipo_embalaje';
                    $dispo_final = 'marca_'.$ind.'_dispo_final';
                    $contaminante = 'marca_'.$ind.'_contaminante';
                    $unidad_medida = 'marca_'.$ind.'_unid_medi';
                    $valor_nuevo = 'marca_'.$ind.'_valor_nuevo';
                    $valor_limite = 'marca_'.$ind.'_valor_limite';
                    $unidad_medida_garantia = 'marca_'.$ind.'_unidad_medi_gar';
                    $valor_garantia = 'marca_'.$ind.'_valor_garantia';

                    $lugar_consecucion = 'marca_'.$ind.'_lugar_consecucion';
                    $tiempo_respuesta = 'marca_'.$ind.'_tiempo_respuesta';
                    $localidad = 'marca_'.$ind.'_id_localidad';
                    $proveedor = 'marca_'.$ind.'_id_proveedor';
                    $requ_alma = 'marca_'.$ind.'_requ_alma';

                    $caducidad = 'marca_'.$ind.'_caducidad';
                    $calidad_repuesto = 'marca_'.$ind.'_calidad_repuesto';
                    $intervalo_peso = 'marca_'.$ind.'_intervalo_peso';
                    $intervalo_volumen = 'marca_'.$ind.'_intervalo_volumen';
                    $clase_activo = 'marca_'.$ind.'_clase_activo';
                    $modelo = 'marca_'.$ind.'_modelo';

                    $tipo_fabricacion = 'marca_'.$ind.'_tipo_fabricacion';

                    $mate_fabr = 'marca_'.$ind.'_mate_fabr';
                    $luga_fabr = 'marca_'.$ind.'_luga_fabr';

                    $file_apariencia = 'marca_'.$ind.'_file_apariencia';
                    $text_apariencia = 'marca_'.$ind.'_text_apariencia';
                    $file_plano = 'marca_'.$ind.'_file_plano';
                    $text_plano = 'marca_'.$ind.'_text_plano';
                    $file_especificaciones = 'marca_'.$ind.'_file_especificaciones';
                    $text_especificaciones = 'marca_'.$ind.'_text_especificaciones';

					if(Yii::$app->request->post($marca)){
						while (Yii::$app->request->post($marca)) {
							// Guardar las marcas por parte
							$ParteMarca = new ParteMarca();
							$ParteMarca->parte_id = $model->id_parte;
							$ParteMarca->marca_id = Yii::$app->request->post($marca);
							$ParteMarca->referencia_alterna = Yii::$app->request->post($referencia_alterna);
							$ParteMarca->descripcion_extension = Yii::$app->request->post($descripcion_extension);
							$ParteMarca->id_tipo_embalaje = Yii::$app->request->post($tipo_embalaje);
							$ParteMarca->id_disposicion_final = Yii::$app->request->post($dispo_final);
							$ParteMarca->contaminante_id = Yii::$app->request->post($contaminante);
							$ParteMarca->unidad_medida_id = Yii::$app->request->post($unidad_medida);
							$ParteMarca->valor_nuevo = Yii::$app->request->post($valor_nuevo);
							$ParteMarca->valor_limite = Yii::$app->request->post($valor_limite);
							$ParteMarca->unidad_medida_garantia = Yii::$app->request->post($unidad_medida_garantia);
							$ParteMarca->valor_garantia = Yii::$app->request->post($valor_garantia);
							$ParteMarca->id_clase_activo = Yii::$app->request->post($clase_activo);
							$ParteMarca->id_modelo = Yii::$app->request->post($modelo);
							$ParteMarca->valor_impuesto = 0;
							$ParteMarca->usuario_id = Yii::$app->user->id;
							$ParteMarca->fecha_creacion = date('Y-m-d H:i:s');
							$ParteMarca->original = ($ind==1)?1:0;
							$ParteMarca->activate = 1;
							if(!$ParteMarca->save()){
								Yii::error("No se pudo crear la ParteMarca: " . print_r($ParteMarca->getErrors(), true), "error", "application.controller.ParteController");
								$transaction->rollback();
							}

							// Guardar los materiales de fabricación
							if(Yii::$app->request->post($mate_fabr)){
								foreach (Yii::$app->request->post($mate_fabr) as $key1 => $vaLMat_fabr) {
									$ParteMarcaMaterialFabricacion = new ParteMarcaMaterialFabricacion();
									$ParteMarcaMaterialFabricacion->id_parte_marca = $ParteMarca->id_parte_marca;
									$ParteMarcaMaterialFabricacion->id_material_fabricacion = $vaLMat_fabr;
									$ParteMarcaMaterialFabricacion->usuario_id = Yii::$app->user->id;
									$ParteMarcaMaterialFabricacion->fecha_creacion = date('Y-m-d H:i:s');
									$ParteMarcaMaterialFabricacion->activate = 1;

									$valor_porcentaje = 0;
									if(Yii::$app->request->post($mate_fabr.'_valor-'.$vaLMat_fabr))
										$valor_porcentaje = Yii::$app->request->post($mate_fabr.'_valor-'.$vaLMat_fabr);

									$ParteMarcaMaterialFabricacion->valor_porcentaje = $valor_porcentaje;

									if(!$ParteMarcaMaterialFabricacion->save()){
										Yii::error("No se pudo crear la ParteMarcaMaterialFabricacion: " . print_r($ParteMarcaMaterialFabricacion->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							// Guardar los lugares de fabricación
							if(Yii::$app->request->post($luga_fabr)){
								foreach (Yii::$app->request->post($luga_fabr) as $key1 => $vaLug_fabr) {
									$ParteMarcLugarFabricacion = new LugarFabricacionParte();
									$ParteMarcLugarFabricacion->id_parte_marca = $ParteMarca->id_parte_marca;
									$ParteMarcLugarFabricacion->id_localidad = $vaLug_fabr;
									$ParteMarcLugarFabricacion->usuario_id = Yii::$app->user->id;
									$ParteMarcLugarFabricacion->fecha_creacion = date('Y-m-d H:i:s');
									$ParteMarcLugarFabricacion->activate = 1;
									if(!$ParteMarcLugarFabricacion->save()){
										Yii::error("No se pudo crear la ParteMarcLugarFabricacion: " . print_r($ParteMarcLugarFabricacion->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							// Guardar ciudades de las marcas de la parte
							if(count(Yii::$app->request->post($localidad)) > count(Yii::$app->request->post($proveedor))){
								if(Yii::$app->request->post($proveedor) && Yii::$app->request->post($localidad)){
									foreach (Yii::$app->request->post($localidad) as $key1 => $vaLocalidad) {
										$id_localidad = $vaLocalidad;
										foreach (Yii::$app->request->post($proveedor) as $key2 => $vaLProveedor) {
											$ParteMarcaUbicacion = new ParteMarcaUbicacion();
											$ParteMarcaUbicacion->lugar_consecucion = Yii::$app->request->post($lugar_consecucion);
											$ParteMarcaUbicacion->tiempo_respuesta = Yii::$app->request->post($tiempo_respuesta);
											$ParteMarcaUbicacion->parte_marca_id = $ParteMarca->id_parte_marca;
											$ParteMarcaUbicacion->localidad_id = $id_localidad;  
											$ParteMarcaUbicacion->id_proveedor = $vaLProveedor;
											$ParteMarcaUbicacion->usuario_id = Yii::$app->user->id;
											$ParteMarcaUbicacion->fecha_creacion = date('Y-m-d H:i:s');
											$ParteMarcaUbicacion->activate = 1;
											if(!$ParteMarcaUbicacion->save()){
												Yii::error("No se pudo crear la ParteMarcaUbicacion-1: " . print_r($ParteMarcaUbicacion->getErrors(), true), "error", "application.controller.ParteController");
												$transaction->rollback();
											}
										}
									}
								}
							}else{
								if(Yii::$app->request->post($proveedor) && Yii::$app->request->post($localidad)){
									foreach (Yii::$app->request->post($proveedor) as $key1 => $vaLProveedor) {
										$id_proveedor = $vaLProveedor;
										foreach (Yii::$app->request->post($localidad) as $key2 => $vaLocalidad) {
											$ParteMarcaUbicacion = new ParteMarcaUbicacion();
											$ParteMarcaUbicacion->lugar_consecucion = Yii::$app->request->post($lugar_consecucion);
											$ParteMarcaUbicacion->tiempo_respuesta = Yii::$app->request->post($tiempo_respuesta);
											$ParteMarcaUbicacion->parte_marca_id = $ParteMarca->id_parte_marca;
											$ParteMarcaUbicacion->localidad_id = $vaLocalidad;  
											$ParteMarcaUbicacion->id_proveedor = $id_proveedor;
											$ParteMarcaUbicacion->usuario_id = Yii::$app->user->id;
											$ParteMarcaUbicacion->fecha_creacion = date('Y-m-d H:i:s');
											$ParteMarcaUbicacion->activate = 1;
											if(!$ParteMarcaUbicacion->save()){
												Yii::error("No se pudo crear la ParteMarcaUbicacion-2: " . print_r($ParteMarcaUbicacion->getErrors(), true), "error", "application.controller.ParteController");
												$transaction->rollback();
											}
										}
									}
								}
							}

							// Guardar los requisitos de almacenamiento
							if(Yii::$app->request->post($requ_alma)){
								foreach (Yii::$app->request->post($requ_alma) as $key1 => $vaLRequ_alma) {
									$RequisitosAlm = new ParteMarcaRequisitoAlmacenamiento();
									$RequisitosAlm->id_requisito_almacenamiento = $vaLRequ_alma;
									$RequisitosAlm->id_parte_marca = $ParteMarca->id_parte_marca;
									$RequisitosAlm->usuario_id = Yii::$app->user->id;
									$RequisitosAlm->fecha_creacion = date('Y-m-d H:i:s');
									$RequisitosAlm->activate = 1;
									if(!$RequisitosAlm->save()){
										Yii::error("No se pudo crear la ParteMarcaRequisitoAlmacenamiento: " . print_r($RequisitosAlm->getErrors(), true), "error", "application.controller.ParteController");
										$transaction->rollback();
									}
								}
							}

							$ParteTmaestra = new ParteMarcaRelacionTmaestra();
							$ParteTmaestra->id_tipo_fabricacion = Yii::$app->request->post($tipo_fabricacion);
							$ParteTmaestra->id_parte_marca = $ParteMarca->id_parte_marca;
							$ParteTmaestra->id_calidad_repuesto = Yii::$app->request->post($calidad_repuesto);
							$ParteTmaestra->id_intervalo_peso = Yii::$app->request->post($intervalo_peso);
							$ParteTmaestra->id_intervalo_volumen = Yii::$app->request->post($intervalo_volumen);
							$ParteTmaestra->caducidad = Yii::$app->request->post($caducidad);
							$ParteTmaestra->usuario_id = Yii::$app->user->id;
							$ParteTmaestra->fecha_creacion = date('Y-m-d H:i:s');
							$ParteTmaestra->activate = 1;
							if(!$ParteTmaestra->save()){
								Yii::error("No se pudo crear la ParteTmaestra: " . print_r($ParteTmaestra->getErrors(), true), "error", "application.controller.ParteController");
								$transaction->rollback();
							}

							foreach ($lista_atributos_caracterizacion as $key0 => $data) {
								foreach ($data as $key => $value) {
									if($ind == 1){
										$atributo = 'parte_attr'.$key;
									}else{
										$atributo = 'marca_'.$ind.'_parte_attr'.$key;
									}

									// if(Yii::$app->request->post($atributo)){
										$ParteParteAtributo = new ParteParteAtributo();
										$ParteParteAtributo->id_parte_atributo = $key;
										$ParteParteAtributo->id_parte = $model->id_parte;
										$ParteParteAtributo->id_parte_marca = $ParteMarca->id_parte_marca;
										$ParteParteAtributo->valor = Yii::$app->request->post($atributo)?Yii::$app->request->post($atributo):null;
										$ParteParteAtributo->creador = 1;
										$ParteParteAtributo->usuario_id = Yii::$app->user->id;
										$ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
										$ParteParteAtributo->activate = 1;
										if(!$ParteParteAtributo->save()){
											Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
											$transaction->rollback();
										}
									// }
								}
							}

							// Se inserta archivo file_apariencia marca
							if ($archivo[$file_apariencia]['tmp_name']) {
								$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_apariencia_'.$ind.'.'.pathinfo($archivo[$file_apariencia]['name'], PATHINFO_EXTENSION);
								$model_file_apariencia = new Documento();
								$model_file_apariencia->nombre = UploadedFile::getInstanceByName($file_apariencia);
								$model_file_apariencia->nombre->saveAs('uploads/partes/'.$nombre_archivo);
								$model_file_apariencia->nombre = $nombre_archivo;
								$model_file_apariencia->descripcion = trim(Yii::$app->request->post($text_apariencia));
								$model_file_apariencia->tipo = 51;
								$model_file_apariencia->usuario_id = Yii::$app->user->id;
								$model_file_apariencia->id_parte = $model->id_parte;
								$model_file_apariencia->id_parte_marca = $ParteMarca->id_parte_marca;
								if(!$model_file_apariencia->save()){
									Yii::error("No se pudo guardar el archivo model_file_apariencia: " . print_r($model_file_apariencia->getErrors(), true), "error", "application.controller.ParteController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_apariencia'));
									exit;
								}
							}

							// Se inserta archivo file_especificaciones marca
							if ($archivo[$file_especificaciones]['tmp_name']) {
								$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_especificaciones_'.$ind.'.'.pathinfo($archivo[$file_especificaciones]['name'], PATHINFO_EXTENSION);
								$model_file_especificaciones = new Documento();
								$model_file_especificaciones->nombre = UploadedFile::getInstanceByName($file_especificaciones);
								$model_file_especificaciones->nombre->saveAs('uploads/partes/'.$nombre_archivo);
								$model_file_especificaciones->nombre = $nombre_archivo;
								$model_file_especificaciones->descripcion = trim(Yii::$app->request->post($text_especificaciones));
								$model_file_especificaciones->tipo = 52;
								$model_file_especificaciones->usuario_id = Yii::$app->user->id;
								$model_file_especificaciones->id_parte = $model->id_parte;
								$model_file_especificaciones->id_parte_marca = $ParteMarca->id_parte_marca;
								if(!$model_file_especificaciones->save()){
									Yii::error("No se pudo guardar el archivo model_file_especificaciones: " . print_r($model_file_especificaciones->getErrors(), true), "error", "application.controller.ParteController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_especificaciones'));
									exit;
								}
							}

							// Se inserta archivo file_plano marca
							if ($archivo[$file_plano]['tmp_name']) {
								$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_plano_'.$ind.'.'.pathinfo($archivo[$file_plano]['name'], PATHINFO_EXTENSION);
								$model_file_plano = new Documento();
								$model_file_plano->nombre = UploadedFile::getInstanceByName($file_plano);
								$model_file_plano->nombre->saveAs('uploads/partes/'.$nombre_archivo);
								$model_file_plano->nombre = $nombre_archivo;
								$model_file_plano->descripcion = trim(Yii::$app->request->post($text_plano));
								$model_file_plano->tipo = 53;
								$model_file_plano->usuario_id = Yii::$app->user->id;
								$model_file_plano->id_parte = $model->id_parte;
								$model_file_plano->id_parte_marca = $ParteMarca->id_parte_marca;
								if(!$model_file_plano->save()){
									Yii::error("No se pudo guardar el archivo model_file_plano: " . print_r($model_file_plano->getErrors(), true), "error", "application.controller.ParteController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_plano'));
									exit;
								}
							}

							$ind++;
							$marca = 'marca_'.$ind.'_marca';
							$referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
							$descripcion_extension = 'marca_'.$ind.'_descripcion_extension';
							$tipo_embalaje = 'marca_'.$ind.'_tipo_embalaje';
							$dispo_final = 'marca_'.$ind.'_dispo_final';
							$contaminante = 'marca_'.$ind.'_contaminante';
							$unidad_medida = 'marca_'.$ind.'_unid_medi';
							$valor_nuevo = 'marca_'.$ind.'_valor_nuevo';
							$valor_limite = 'marca_'.$ind.'_valor_limite';
							$unidad_medida_garantia = 'marca_'.$ind.'_unidad_medi_gar';
							$valor_garantia = 'marca_'.$ind.'_valor_garantia';

							$lugar_consecucion = 'marca_'.$ind.'_lugar_consecucion';
							$tiempo_respuesta = 'marca_'.$ind.'_tiempo_respuesta';
							$localidad = 'marca_'.$ind.'_id_localidad';
							$proveedor = 'marca_'.$ind.'_id_proveedor';
							$requ_alma = 'marca_'.$ind.'_requ_alma';

							$caducidad = 'marca_'.$ind.'_caducidad';
							$calidad_repuesto = 'marca_'.$ind.'_calidad_repuesto';
							$intervalo_peso = 'marca_'.$ind.'_intervalo_peso';
							$intervalo_volumen = 'marca_'.$ind.'_intervalo_volumen';
							$clase_activo = 'marca_'.$ind.'_clase_activo';
							$modelo = 'marca_'.$ind.'_modelo';
							
							$tipo_fabricacion = 'marca_'.$ind.'_tipo_fabricacion';

							$mate_fabr = 'marca_'.$ind.'_mate_fabr';
							$luga_fabr = 'marca_'.$ind.'_luga_fabr';

							$file_apariencia = 'marca_'.$ind.'_file_apariencia';
							$text_apariencia = 'marca_'.$ind.'_text_apariencia';
							$file_plano = 'marca_'.$ind.'_file_plano';
							$text_plano = 'marca_'.$ind.'_text_plano';
							$file_especificaciones = 'marca_'.$ind.'_file_especificaciones';
							$text_especificaciones = 'marca_'.$ind.'_text_especificaciones';
						}
					}
                }else{
                    Yii::error("No se pudo crear la parte: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                    $transaction->rollback();
                }

				$this->cachear();

                $transaction->commit();
                return $this->redirect(['view', 'id' => $model->id_parte]);
            }
  
            $array_grupoinventario = (new Consultas)->GrupoInventario(1);

            $CuentaContable = CuentaContable::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_cuenta_contable = [];
            foreach ($CuentaContable as $key => $value) {
                $array_cuenta_contable[$value['attributes']['id_cuenta_contable']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
            }
			
            $Marcas = Marca::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_marcas = [];
            foreach ($Marcas as $key => $value) {
                $array_marcas[$value['attributes']['id_marca']] = $value['attributes']['nombre'];
            }

            $Marcas = Proveedor::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_proveedores = [];
            foreach ($Marcas as $key => $value) {
                $lista_proveedores[$value['attributes']['id_proveedor']] = $value['attributes']['descripcion'];
            }

            $lista_atributos_creacion = (new Consultas)->AtributosParte(null, 1);

            $lista_atributos_caracterizacion = (new Consultas)->AtributosParte(null, 2);

            $lista_atributos_clasificacion = (new Consultas)->AtributosParte(null, 3);

            $tipo_embalaje = TipoEmbalaje::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_tipo_embalaje = [];
            foreach ($tipo_embalaje as $key => $value) {
                $lista_tipo_embalaje[$value['attributes']['id_tipo_embalaje']] = $value['attributes']['nombre'];
            }

            $disposicion_final = DisposicionFinal::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_disposicion_final = [];
            foreach ($disposicion_final as $key => $value) {
                $lista_disposicion_final[$value['attributes']['id_disposicion_final']] = $value['attributes']['nombre'];
            }

            $requisito_almac = RequisitoAlmacenamiento::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_requisito_almac = [];
            foreach ($requisito_almac as $key => $value) {
                $lista_requisito_almac[$value['attributes']['id_requisito_almacenamiento']] = $value['attributes']['nombre'];
            }

            $material_fabric = MaterialFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_material_fabric = [];
            foreach ($material_fabric as $key => $value) {
                $lista_material_fabric[$value['attributes']['id_material_fabricacion']] = $value['attributes']['nombre'];
            }

            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            $tipo_fabricacion = TipoFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_tipo_fabricacion = [];
            foreach ($tipo_fabricacion as $key => $value) {
                $lista_tipo_fabricacion[$value['attributes']['id_tipo_fabricacion']] = $value['attributes']['nombre'];
            }

            $intervalo_volumen = IntervaloVolumen::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_volumen = [];
            foreach ($intervalo_volumen as $key => $value) {
                $lista_intervalo_volumen[$value['attributes']['id_intervalo_volumen']] = $value['attributes']['nombre'];
            }

            $intervalo_peso = IntervaloPeso::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_peso = [];
            foreach ($intervalo_peso as $key => $value) {
                $lista_intervalo_peso[$value['attributes']['id_intervalo_peso']] = $value['attributes']['nombre'];
            }

            $Modelo = Modelo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_modelo = [];
            foreach ($Modelo as $key => $value) {
                $array_modelo[$value['attributes']['id_modelo']] = $value['attributes']['nombre'];
            }

            $ClaseActivo = ClaseActivo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_clase_activo = [];
            foreach ($ClaseActivo as $key => $value) {
                $array_clase_activo[$value['attributes']['id_clase_activo']] = $value['attributes']['nombre'];
            }

            $VariableControl = VariableControl::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_variable_control = [];
            foreach ($VariableControl as $key => $value) {
                $lista_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
            }

            $EstructuraArbol = EstructuraArbol::find()
				->where("activate=:activate AND id_arbol=:id_arbol", [":activate" => 1, "id_arbol" => 3])
			->all();
            $lista_estructura_arbol = [];
            if(!$EstructuraArbol){
                $lista_estructura_arbol['1'] = Yii::$app->user->identity->empresa;
            }
            foreach ($EstructuraArbol as $key => $value) {
                $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = $value['attributes']['nombre'];
            }

            $documento = DocumentoExterno::find()
                ->leftJoin('documento_externo_parte', 'documento_externo_parte.id_documento_externo = documento_externo.id_documento_externo')
                ->where("documento_externo.activate=:activate AND id_clasificacion = 1", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_documento_externos = [];
            foreach ($documento as $key => $value) {
                $array_documento_externos[$value['attributes']['id_documento_externo']] = $value['attributes']['nombre'];
            }

            $politica = Politica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_politica = [];
            foreach ($politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
            }

            $lugar_almacenamiento = LugarAlmacenamiento::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_lugar_almacenamiento = [];
        	foreach ($lugar_almacenamiento as $key => $value) {
				$array_lugar_almacenamiento[$value['id_lugar_almacenamiento']] = $value['nombre'];
			}


            $clasificacion_abc = ClasificacionAbc::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_abc = [];
            foreach ($clasificacion_abc as $key => $value) {
				$array_clasificacion_abc[$value['id_clasificacion_abc']] = $value['nombre'];
			}

            return $this->render('create', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Crear parte',
                'model' => $model,
                'array_modelo' => $array_modelo,
                'array_clase_activo' => $array_clase_activo,
                'array_tipo_embalaje' => $lista_tipo_embalaje,
                'array_disposicion_final' => $lista_disposicion_final,
                'array_requisito_almac' => $lista_requisito_almac,
                'array_material_fabric' => $lista_material_fabric,
                'array_calidad_repuesto' => $lista_calidad_repuesto,
                'array_tipo_fabricacion' => $lista_tipo_fabricacion,
                'array_intervalo_volumen' => $lista_intervalo_volumen,
                'array_intervalo_peso' => $lista_intervalo_peso,
                'array_variable_control' => $lista_variable_control,
                'array_grupoinventario' => $array_grupoinventario,
				'array_cuenta_contable' => $array_cuenta_contable,
				'array_politica_manto' => $array_politica,
                'array_atributos_creacion' => $lista_atributos_creacion,
                'array_atributos_caracterizacion' => $lista_atributos_caracterizacion,
                'array_atributos_clasificacion' => $lista_atributos_clasificacion,
                'SistemasMedida' => (new Consultas)->SistemasMedida(1),
                'array_marcas' => $array_marcas,
                'lista_localidades' => (new Consultas)->lista_localidades(),
                'lista_proveedores' => $lista_proveedores,
                'lista_estructura_arbol' => $lista_estructura_arbol,
                'usuario_creador' => null,
                'array_documento_externos' => $array_documento_externos,
                'permisos' => $permisos,
                'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
                'array_clasificacion_abc'=>$array_clasificacion_abc,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }   
    }

    /**
     * Updates an existing Parte model.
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
                    'message' => 'Section not allowed',
                ]);
            }

            //Se consulta id_modulo porque esta en otro controlador
            foreach (Yii::$app->user->identity->menu as $key => $value) {
                if($value['url'] == 'gestiontareas')
                    $id_modulo = $key;
            }

            $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => 'Error creating user form',
                ]);
            }

            $model = $this->findModel($id);
            if ($model->load(Yii::$app->request->post())) {
                $transaction = Yii::$app->db->beginTransaction();

                // Se obtiene  id-estructura arbol actual
                $parte = Parte::find()
                ->where("id_parte=:id_parte", [":id_parte" => $model->id_parte])
                ->One();
                // echo "<pre>";print_r($parte);die;
                $id_estructura_arbol_parte = isset($parte['id_estructura_arbol'])?$parte['id_estructura_arbol']:null;

                // echo "<pre>";print_r(Yii::$app->request->post());
                // echo "<pre>";print_r($_FILES);
                // die;

                if($model->save()){
                    // Se actualiza nombre en el arbol de taxonomía
                    EstructuraArbol::updateAll(['nombre' => $model->nombre], 'id_estructura_arbol = '.$id_estructura_arbol_parte);

                    // Si se digita el nombre del padre
                    if(Yii::$app->request->post('nombre_nodo')){
                        // Se crea nodo digitado
                        $array_data = [
                            'nombre' => Yii::$app->request->post('nombre_nodo'),
                            'orden' => 1,
                            'estructura_arbol_padre_id' => 1,
                            'clase_original_id' => 0,
                            'icono' => Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'],
                            'id_arbol' => 3
                        ];

                        $id_arbol_creado = $this->crearNodo($array_data, $transaction);
                        EstructuraArbol::updateAll(['clase_original_id' => $id_arbol_creado], 'id_estructura_arbol = '.$id_arbol_creado);
                        EstructuraArbol::updateAll(['estructura_arbol_padre_id' =>  $id_arbol_creado], 'id_estructura_arbol = '.$id_estructura_arbol_parte);
                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_estructura_arbol_parte], 'id_parte = '.$model->id_parte);
                    }

                    // Se elije un padre de la lista de existentes
                    $id = Yii::$app->request->post('Parte')['id_estructura_arbol'];
                    if($id){
						// die('--'.$id_estructura_arbol_parte);
                        EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $model->id_estructura_arbol, 'activate' => 1, 'cant_parte' => $model->cantidad_en_activo_mayor?$model->cantidad_en_activo_mayor:0], 'id_estructura_arbol = '.$id_estructura_arbol_parte);

						// Actualizar nombre de la parte en el arbol taxonomico
						EstructuraArbol::updateAll(['nombre' => $model->nombre], 'id_estructura_arbol = '.$id_estructura_arbol_parte.' OR id_estructura_arbol_clon = '.$id_estructura_arbol_parte);

						// Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_estructura_arbol_parte], 'id_parte = '.$model->id_parte);
                    }

                    // Se envia padre en blanco
                    if(!Yii::$app->request->post('nombre_nodo') && !Yii::$app->request->post('Parte')['id_estructura_arbol']){
                        $EstructuraArbol = EstructuraArbol::find()
                            ->where("activate=:activate AND id_arbol=:id_arbol AND estructura_arbol_padre_id=:estructura_arbol_padre_id", [":activate" => 1, "id_arbol" => 3, 'estructura_arbol_padre_id' => 0])
                            ->One();
                        EstructuraArbol::updateAll(['estructura_arbol_padre_id' => $EstructuraArbol['id_estructura_arbol'], 'activate' => 1, 'cant_parte' => $model->cantidad_en_activo_mayor?$model->cantidad_en_activo_mayor:0], 'id_estructura_arbol = '.$id_estructura_arbol_parte);
                        // Se actualiza en la tabla parte
                        Parte::updateAll(['id_estructura_arbol' => $id_estructura_arbol_parte], 'id_parte = '.$model->id_parte);
                    }

                    DocumentoExternoParte::deleteAll('id_parte=:id_parte', [':id_parte' => $model->id_parte]);
                    if(Yii::$app->request->post('documentos_externos')){
                        $documento_externo = new DocumentoExternoParte();
                        $documento_externo->id_parte = $model->id_parte;
                        $documento_externo->id_documento_externo = Yii::$app->request->post('documentos_externos');
                        $documento_externo->usuario_id = Yii::$app->user->id;
                        $documento_externo->fecha_creacion = date('Y-m-d H:i:s');
                        $documento_externo->activate = 1;
                            if(!$documento_externo->save()){
                            Yii::error("No se pudo crear la documento_externo: " . print_r($documento_externo->getErrors(), true), "error", "application.controller.ParteController");
                            $transaction->rollback();
                        }
                    }
	
                    $archivo = (isset($_FILES)) ? $_FILES : null;
                    // Se inserta icono de la parte
                    if ($model->icono && !empty($archivo['icono']['tmp_name'])) {
                        $nombre_archivo = 'icono_parte_'.$model->id_parte.'.'.pathinfo($archivo['icono']['name'], PATHINFO_EXTENSION);
                        $model->icono = UploadedFile::getInstanceByName('icono');
                        // $model->icono->saveAs('img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$nombre_archivo);
						$model->icono->saveAs('uploads/partes/iconos/'.$nombre_archivo);
                        $model->icono = $nombre_archivo;
                        $model->save();
					}
				
					if (!$model->icono) {
						$model->icono = null;
						$model->save();
					}

                    // Se usa este campo porque fileinput no funciona cuando se envia con archivo ya cargado
                    if(Yii::$app->request->post('archivo_explosion') == 1 && !empty($archivo['explosion']['tmp_name'])){
                        // Borrar documentos
                        $documento = Documento::find()
                            ->where("documento.activate=:activate AND documento.id_parte=:id_parte AND tipo IN(50)", [":activate" => 1, ":id_parte" => $model->id_parte])
                            ->orderBy(['nombre' => SORT_ASC])
                            ->All();
                        $array_documento = [];
                        foreach ($documento as $key => $value) {
                            $nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
                            if(file_exists ($nombre_fichero ))
                                unlink($nombre_fichero);
                        }
                        Documento::deleteAll('id_parte=:id_parte AND tipo=:tipo', [':id_parte' => $model->id_parte, ':tipo' => '50']);

                        // Se inserta archivo explosion
                        if ($archivo['explosion']['tmp_name']) {
                            $nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_explosion.'.pathinfo($archivo['explosion']['name'], PATHINFO_EXTENSION);
                            $explosion = Documento::updateAll(['activate' => 0], 'tipo = 50 AND id_activo = '.$model->id_parte);
                            $explosion = new Documento();
                            $explosion->nombre = UploadedFile::getInstanceByName('explosion');
                            $explosion->nombre->saveAs('uploads/partes/'.$nombre_archivo);
                            $explosion->nombre = $nombre_archivo;
                            $explosion->descripcion = trim(Yii::$app->request->post('text_explosion'));
                            $explosion->tipo = 50;
                            $explosion->usuario_id = Yii::$app->user->id;
                            $explosion->id_parte = $model->id_parte;
                            if(!$explosion->save()){
                                Yii::error("No se pudo guardar el archivo explosion: " . print_r($explosion->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                                echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo explosion'));
                                exit;
                            }
                        }
                    }

                    if(Yii::$app->request->post('archivo_explosion') == '0'){
                        $documento = Documento::find()
                            ->where("documento.activate=:activate AND documento.id_parte=:id_parte AND tipo IN(50)", [":activate" => 1, ":id_parte" => $model->id_parte])
                            ->orderBy(['nombre' => SORT_ASC])
                            ->All();
                        $array_documento = [];
                        foreach ($documento as $key => $value) {
                            $nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
                            if(file_exists ($nombre_fichero ))
                                unlink($nombre_fichero);
                        }
                        Documento::deleteAll('id_parte=:id_parte AND tipo=:tipo', [':id_parte' => $model->id_parte, ':tipo' => '50']);
                    }

                    // Se actualiza nombre de descripcion del archivo explosion
                    Documento::updateAll(['descripcion' => Yii::$app->request->post('text_explosion')], 'id_parte='.$model->id_parte.' AND tipo = 50');

                    // Borrar todos los atributos guardados
                    ParteParteAtributo::deleteAll('id_parte=:id_parte', [':id_parte' => $model->id_parte]);

                    $lista_atributos_creacion = (new Consultas)->AtributosParte($model->id_parte, 1);
                    foreach ($lista_atributos_creacion as $key => $value) {
                        $atributo = 'parte_attr'.$key;
                        if(Yii::$app->request->post($atributo)){
                            $ParteParteAtributo = new ParteParteAtributo();
                            $ParteParteAtributo->id_parte_atributo = $key;
                            $ParteParteAtributo->id_parte = $model->id_parte;
                            $ParteParteAtributo->id_parte_marca = 0;
                            $ParteParteAtributo->valor = Yii::$app->request->post($atributo);
                            $ParteParteAtributo->creador = 1;
                            $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                            $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                            $ParteParteAtributo->activate = 1;
                            if(!$ParteParteAtributo->save()){
                                Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                            }
                        }
                    }

                    $lista_atributos_caracterizacion = (new Consultas)->AtributosParte($model->id_parte, 2);

                    $lista_atributos_clasificacion = (new Consultas)->AtributosParte($model->id_parte, 3);
                    foreach ($lista_atributos_clasificacion as $key => $value) {
                        $atributo = 'parte_attr'.$key;
                        if(Yii::$app->request->post($atributo)){
                            $ParteParteAtributo = new ParteParteAtributo();
                            $ParteParteAtributo->id_parte_atributo = $key;
                            $ParteParteAtributo->id_parte = $model->id_parte;
                            $ParteParteAtributo->id_parte_marca = 0;
                            $ParteParteAtributo->valor = Yii::$app->request->post($atributo);
                            $ParteParteAtributo->creador = 1;
                            $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                            $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                            $ParteParteAtributo->activate = 1;
                            if(!$ParteParteAtributo->save()){
                                Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                $transaction->rollback();
                            }
                        }
                    }

                    // Guardar marcas de la parte
                    $ind=1;
                    $id_parte_marca = 'marca_'.$ind.'_id_parte_marca';
                    $marca = 'marca_'.$ind.'_marca';
                    $referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
                    $descripcion_extension = 'marca_'.$ind.'_descripcion_extension';
                    $tipo_embalaje = 'marca_'.$ind.'_tipo_embalaje';
                    $dispo_final = 'marca_'.$ind.'_dispo_final';
                    $contaminante = 'marca_'.$ind.'_contaminante';
                    $unidad_medida = 'marca_'.$ind.'_unid_medi';
                    $valor_nuevo = 'marca_'.$ind.'_valor_nuevo';
                    $valor_limite = 'marca_'.$ind.'_valor_limite';
                    $unidad_medida_garantia = 'marca_'.$ind.'_unid_medi_gar';
                    $valor_garantia = 'marca_'.$ind.'_valor_garantia';

                    $lugar_consecucion = 'marca_'.$ind.'_lugar_consecucion';
                    $tiempo_respuesta = 'marca_'.$ind.'_tiempo_respuesta';
                    $localidad = 'marca_'.$ind.'_id_localidad';
                    $proveedor = 'marca_'.$ind.'_id_proveedor';
                    $requ_alma = 'marca_'.$ind.'_requ_alma';

                    $caducidad = 'marca_'.$ind.'_caducidad';
                    $calidad_repuesto = 'marca_'.$ind.'_calidad_repuesto';
                    $intervalo_peso = 'marca_'.$ind.'_intervalo_peso';
                    $intervalo_volumen = 'marca_'.$ind.'_intervalo_volumen';
                    $clase_activo = 'marca_'.$ind.'_clase_activo';
                    $modelo = 'marca_'.$ind.'_modelo';
                    $tipo_fabricacion = 'marca_'.$ind.'_tipo_fabricacion';

                    $mate_fabr = 'marca_'.$ind.'_mate_fabr';
                    $luga_fabr = 'marca_'.$ind.'_luga_fabr';

                    $file_apariencia = 'marca_'.$ind.'_file_apariencia';
                    $text_apariencia = 'marca_'.$ind.'_text_apariencia';
                    $file_plano = 'marca_'.$ind.'_file_plano';
                    $text_plano = 'marca_'.$ind.'_text_plano';
                    $file_especificaciones = 'marca_'.$ind.'_file_especificaciones';
                    $text_especificaciones = 'marca_'.$ind.'_text_especificaciones';

                    $archivo_apariencia = 'archivo_apariencia_'.$ind;
                    $archivo_plano = 'archivo_plano_'.$ind;
                    $archivo_especificaciones = 'archivo_especificaciones_'.$ind;

                    // Borrar asociaciones actuales
                    $ActualParteMarca = ParteMarca::find()
                        ->where("parte_id=:parte_id", ["parte_id" => $model->id_parte])->all();
                    foreach ($ActualParteMarca as $key => $valueActualMarca) {
                        ParteMarcaMaterialFabricacion::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                        LugarFabricacionParte::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                        ParteMarcaUbicacion::deleteAll('parte_marca_id=:parte_marca_id', [':parte_marca_id' => $valueActualMarca->id_parte_marca]);
                        ParteMarcaRequisitoAlmacenamiento::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                        ParteMarcaRelacionTmaestra::deleteAll('id_parte_marca=:id_parte_marca', [':id_parte_marca' => $valueActualMarca->id_parte_marca]);
                    }

                    // Se inactiva todas las parte marca
                    ParteMarca::updateAll(['activate' => 0], 'parte_id='.$model->id_parte);

                    while (Yii::$app->request->post($marca)) {
						$var_id_parte_marca = Yii::$app->request->post($id_parte_marca);

						// Si la id_parte_marca existe
						if($var_id_parte_marca){
                        // Se actualiza parte marca
							ParteMarca::updateAll([
								'marca_id' => Yii::$app->request->post($marca),
								'referencia_alterna' => Yii::$app->request->post($referencia_alterna),
								'descripcion_extension' => Yii::$app->request->post($descripcion_extension),
								'id_tipo_embalaje' => Yii::$app->request->post($tipo_embalaje),
								'id_disposicion_final' => Yii::$app->request->post($dispo_final),
								'contaminante_id' => Yii::$app->request->post($contaminante),
								'unidad_medida_id' => Yii::$app->request->post($unidad_medida),
								'valor_nuevo' => Yii::$app->request->post($valor_nuevo),
								'valor_limite' => Yii::$app->request->post($valor_limite),
								'unidad_medida_garantia' => Yii::$app->request->post($unidad_medida_garantia),
								'valor_garantia' => Yii::$app->request->post($valor_garantia),
								'valor_impuesto' => 0,
								'id_clase_activo' => Yii::$app->request->post($clase_activo),
								'id_modelo' => Yii::$app->request->post($modelo),
								'usuario_id' => Yii::$app->user->id,
								'fecha_creacion' => date('Y-m-d H:i:s'),
								'original' => ($ind==1)?1:0,
								'activate' => 1,
							], 'id_parte_marca='.$var_id_parte_marca
							);
						}else{
							// Guardar nueva id_parte_marca
							$ParteMarca = new ParteMarca();
							$ParteMarca->parte_id = $model->id_parte;
							$ParteMarca->marca_id = Yii::$app->request->post($marca);
							$ParteMarca->referencia_alterna = Yii::$app->request->post($referencia_alterna);
							$ParteMarca->descripcion_extension = Yii::$app->request->post($descripcion_extension);
							$ParteMarca->id_tipo_embalaje = Yii::$app->request->post($tipo_embalaje);
							$ParteMarca->id_disposicion_final = Yii::$app->request->post($dispo_final);
							$ParteMarca->contaminante_id = Yii::$app->request->post($contaminante);
							$ParteMarca->unidad_medida_id = Yii::$app->request->post($unidad_medida);
							$ParteMarca->valor_nuevo = Yii::$app->request->post($valor_nuevo);
							$ParteMarca->valor_limite = Yii::$app->request->post($valor_limite);
							$ParteMarca->unidad_medida_garantia = Yii::$app->request->post($unidad_medida_garantia);
							$ParteMarca->valor_garantia = Yii::$app->request->post($valor_garantia);
							$ParteMarca->valor_impuesto = 0;
							$ParteMarca->id_clase_activo = Yii::$app->request->post($clase_activo);
							$ParteMarca->id_modelo = Yii::$app->request->post($modelo);
							$ParteMarca->usuario_id = Yii::$app->user->id;
							$ParteMarca->fecha_creacion = date('Y-m-d H:i:s');
							$ParteMarca->original = ($ind==1)?1:0;
							$ParteMarca->activate = 1;
							if(!$ParteMarca->save()){
								Yii::error("No se pudo crear la ParteMarca: " . print_r($ParteMarca->getErrors(), true), "error", "application.controller.ParteController");
								$transaction->rollback();
							}
						
							$var_id_parte_marca = $ParteMarca->id_parte_marca;
						}

                        // Guardar los materiales de fabricación
                        if(Yii::$app->request->post($mate_fabr)){
                            foreach (Yii::$app->request->post($mate_fabr) as $key1 => $vaLMat_fabr) {
                                $ParteMarcaMaterialFabricacion = new ParteMarcaMaterialFabricacion();
                                $ParteMarcaMaterialFabricacion->id_parte_marca = $var_id_parte_marca;
                                $ParteMarcaMaterialFabricacion->id_material_fabricacion = $vaLMat_fabr;
                                $ParteMarcaMaterialFabricacion->usuario_id = Yii::$app->user->id;
                                $ParteMarcaMaterialFabricacion->fecha_creacion = date('Y-m-d H:i:s');
                                $ParteMarcaMaterialFabricacion->activate = 1;

                                $valor_porcentaje = 0;
                                if(Yii::$app->request->post($mate_fabr.'_valor-'.$vaLMat_fabr))
                                    $valor_porcentaje = Yii::$app->request->post($mate_fabr.'_valor-'.$vaLMat_fabr);

                                $ParteMarcaMaterialFabricacion->valor_porcentaje = $valor_porcentaje;

                                if(!$ParteMarcaMaterialFabricacion->save()){
                                    Yii::error("No se pudo crear la ParteMarcaMaterialFabricacion: " . print_r($ParteMarcaMaterialFabricacion->getErrors(), true), "error", "application.controller.ParteController");
                                    $transaction->rollback();
                                }
                            }
                        }

                        // Guardar los lugares de fabricación
                        if(Yii::$app->request->post($luga_fabr)){
                            foreach (Yii::$app->request->post($luga_fabr) as $key1 => $vaLug_fabr) {
                                $ParteMarcLugarFabricacion = new LugarFabricacionParte();
                                $ParteMarcLugarFabricacion->id_parte_marca = $var_id_parte_marca;
                                $ParteMarcLugarFabricacion->id_localidad = $vaLug_fabr;
                                $ParteMarcLugarFabricacion->usuario_id = Yii::$app->user->id;
                                $ParteMarcLugarFabricacion->fecha_creacion = date('Y-m-d H:i:s');
                                $ParteMarcLugarFabricacion->activate = 1;
                                if(!$ParteMarcLugarFabricacion->save()){
                                    Yii::error("No se pudo crear la ParteMarcLugarFabricacion: " . print_r($ParteMarcLugarFabricacion->getErrors(), true), "error", "application.controller.ParteController");
                                    $transaction->rollback();
                                }
                            }
                        }

                        // Guardar ciudades de las marcas de la parte
                        if(count(Yii::$app->request->post($localidad)) > count(Yii::$app->request->post($proveedor))){
                            if(Yii::$app->request->post($proveedor) && Yii::$app->request->post($localidad)){
                                foreach (Yii::$app->request->post($localidad) as $key1 => $vaLocalidad) {
                                    $id_localidad = $vaLocalidad;
                                    foreach (Yii::$app->request->post($proveedor) as $key2 => $vaLProveedor) {
                                        $ParteMarcaUbicacion = new ParteMarcaUbicacion();
                                        $ParteMarcaUbicacion->lugar_consecucion = Yii::$app->request->post($lugar_consecucion);
                                        $ParteMarcaUbicacion->tiempo_respuesta = Yii::$app->request->post($tiempo_respuesta);
                                        $ParteMarcaUbicacion->parte_marca_id = $var_id_parte_marca;
                                        $ParteMarcaUbicacion->localidad_id = $id_localidad;  
                                        $ParteMarcaUbicacion->id_proveedor = $vaLProveedor;
                                        $ParteMarcaUbicacion->usuario_id = Yii::$app->user->id;
                                        $ParteMarcaUbicacion->fecha_creacion = date('Y-m-d H:i:s');
                                        $ParteMarcaUbicacion->activate = 1;
                                        if(!$ParteMarcaUbicacion->save()){
                                            Yii::error("No se pudo crear la ParteMarcaUbicacion-1: " . print_r($ParteMarcaUbicacion->getErrors(), true), "error", "application.controller.ParteController");
                                            $transaction->rollback();
                                        }
                                    }
                                }
                            }
                        }else{
                            if(Yii::$app->request->post($proveedor) && Yii::$app->request->post($localidad)){
                                foreach (Yii::$app->request->post($proveedor) as $key1 => $vaLProveedor) {
                                    $id_proveedor = $vaLProveedor;
                                    foreach (Yii::$app->request->post($localidad) as $key2 => $vaLocalidad) {
                                        $ParteMarcaUbicacion = new ParteMarcaUbicacion();
                                        $ParteMarcaUbicacion->lugar_consecucion = Yii::$app->request->post($lugar_consecucion);
                                        $ParteMarcaUbicacion->tiempo_respuesta = Yii::$app->request->post($tiempo_respuesta);
                                        $ParteMarcaUbicacion->parte_marca_id = $var_id_parte_marca;
                                        $ParteMarcaUbicacion->localidad_id = $vaLocalidad;  
                                        $ParteMarcaUbicacion->id_proveedor = $id_proveedor;
                                        $ParteMarcaUbicacion->usuario_id = Yii::$app->user->id;
                                        $ParteMarcaUbicacion->fecha_creacion = date('Y-m-d H:i:s');
                                        $ParteMarcaUbicacion->activate = 1;
                                        if(!$ParteMarcaUbicacion->save()){
                                            Yii::error("No se pudo crear la ParteMarcaUbicacion-2: " . print_r($ParteMarcaUbicacion->getErrors(), true), "error", "application.controller.ParteController");
                                            $transaction->rollback();
                                        }
                                    }
                                }
                            }
                        }

                        // Guardar los requisitos de almacenamiento
                        if(Yii::$app->request->post($requ_alma)){
                            foreach (Yii::$app->request->post($requ_alma) as $key1 => $vaLRequ_alma) {
                                $RequisitosAlm = new ParteMarcaRequisitoAlmacenamiento();
                                $RequisitosAlm->id_requisito_almacenamiento = $vaLRequ_alma;
                                $RequisitosAlm->id_parte_marca = $var_id_parte_marca;
                                $RequisitosAlm->usuario_id = Yii::$app->user->id;
                                $RequisitosAlm->fecha_creacion = date('Y-m-d H:i:s');
                                $RequisitosAlm->activate = 1;
                                if(!$RequisitosAlm->save()){
                                    Yii::error("No se pudo crear la ParteMarcaRequisitoAlmacenamiento: " . print_r($RequisitosAlm->getErrors(), true), "error", "application.controller.ParteController");
                                    $transaction->rollback();
                                }
                            }
                        }

                        $ParteTmaestra = new ParteMarcaRelacionTmaestra();
                        $ParteTmaestra->id_tipo_fabricacion = Yii::$app->request->post($tipo_fabricacion);
                        $ParteTmaestra->id_parte_marca = $var_id_parte_marca;
                        $ParteTmaestra->id_calidad_repuesto = Yii::$app->request->post($calidad_repuesto);
                        $ParteTmaestra->id_intervalo_peso = Yii::$app->request->post($intervalo_peso);
                        $ParteTmaestra->id_intervalo_volumen = Yii::$app->request->post($intervalo_volumen);
                        $ParteTmaestra->caducidad = Yii::$app->request->post($caducidad);
                        $ParteTmaestra->usuario_id = Yii::$app->user->id;
                        $ParteTmaestra->fecha_creacion = date('Y-m-d H:i:s');
                        $ParteTmaestra->activate = 1;
                        if(!$ParteTmaestra->save()){
                            Yii::error("No se pudo crear la ParteTmaestra: " . print_r($ParteTmaestra->getErrors(), true), "error", "application.controller.ParteController");
                            $transaction->rollback();
                        }

                        foreach ($lista_atributos_caracterizacion as $key0 => $data) {
                            foreach ($data as $key => $value) {
                                if($ind == 1){
                                    $atributo = 'parte_attr'.$key;
                                }else{
                                    $atributo = 'marca_'.$ind.'_parte_attr'.$key;
                                }

                                // if(Yii::$app->request->post($atributo)){
                                    $ParteParteAtributo = new ParteParteAtributo();
                                    $ParteParteAtributo->id_parte_atributo = $key;
                                    $ParteParteAtributo->id_parte = $model->id_parte;
                                    $ParteParteAtributo->id_parte_marca = $var_id_parte_marca;
                                    $ParteParteAtributo->valor = Yii::$app->request->post($atributo)?Yii::$app->request->post($atributo):null;
                                    $ParteParteAtributo->creador = 1;
                                    $ParteParteAtributo->usuario_id = Yii::$app->user->id;
                                    $ParteParteAtributo->fecha_creacion = date('Y-m-d H:i:s');
                                    $ParteParteAtributo->activate = 1;
                                    if(!$ParteParteAtributo->save()){
                                        Yii::error("No se pudo crear la ParteParteAtributo: " . print_r($ParteParteAtributo->getErrors(), true), "error", "application.controller.ParteController");
                                        $transaction->rollback();
                                    }
                                // }
                            }
                        }

                        // Se inserta archivo file_apariencia marca
                        if(Yii::$app->request->post($archivo_apariencia) == 1 && !empty($archivo[$file_apariencia]['tmp_name'])){
                            if ($archivo[$file_apariencia]['tmp_name']) {
                                $nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_apariencia_'.$ind.'.'.pathinfo($archivo[$file_apariencia]['name'], PATHINFO_EXTENSION);
                                $model_file_apariencia = Documento::updateAll(['activate' => 0], 'tipo = 51 AND id_parte = '.$model->id_parte.' AND nombre like ("%_file_apariencia_'.$ind.'%")');
                                $model_file_apariencia = new Documento();
                                $model_file_apariencia->nombre = UploadedFile::getInstanceByName($file_apariencia);
                                $model_file_apariencia->nombre->saveAs('uploads/partes/'.$nombre_archivo);
                                $model_file_apariencia->nombre = $nombre_archivo;
                                $model_file_apariencia->descripcion = trim(Yii::$app->request->post($text_apariencia));
                                $model_file_apariencia->tipo = 51;
                                $model_file_apariencia->usuario_id = Yii::$app->user->id;
                                $model_file_apariencia->id_parte = $model->id_parte;
								$model_file_apariencia->id_parte_marca = $var_id_parte_marca;
                                if(!$model_file_apariencia->save()){
                                    Yii::error("No se pudo guardar el archivo model_file_apariencia: " . print_r($model_file_apariencia->getErrors(), true), "error", "application.controller.ParteController");
                                    $transaction->rollback();
                                    echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_apariencia'));
                                    exit;
                                }
                            }
                        }
                        if(Yii::$app->request->post($archivo_apariencia) == '0'){
                            $documento = Documento::find()
                                ->where("documento.activate=:activate AND documento.id_parte=:id_parte AND documento.id_parte_marca=:id_parte_marca AND tipo IN (51)", [":activate" => 1, ":id_parte" => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca])
                                ->orderBy(['nombre' => SORT_ASC])
                            ->All();
                            $array_documento = [];
                            foreach ($documento as $key => $value) {
                                $nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
                                if(file_exists ($nombre_fichero ))
                                    unlink($nombre_fichero);
                            }
                            Documento::deleteAll('id_parte=:id_parte AND id_parte_marca=:id_parte_marca AND tipo=:tipo', [':id_parte' => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca, ':tipo' => '51']);
                        }
						// Se actualiza nombre de descripcion del archivo file_apariencia marca
						Documento::updateAll(['descripcion' => TRIM(Yii::$app->request->post($text_apariencia))], 'id_parte='.$model->id_parte.' AND id_parte_marca='.$var_id_parte_marca.' AND tipo = 51');

                        // Se inserta archivo file_especificaciones marca
                        if(Yii::$app->request->post($archivo_especificaciones) == 1 && !empty($archivo[$file_especificaciones]['tmp_name'])){
							if ($archivo[$file_especificaciones]['tmp_name']) {
								$nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_especificaciones_'.$ind.'.'.pathinfo($archivo[$file_especificaciones]['name'], PATHINFO_EXTENSION);
								$model_file_especificaciones = Documento::updateAll(['activate' => 0], 'tipo = 52 AND id_activo = '.$model->id_parte.' AND nombre like ("%_file_especificaciones_'.$ind.'%")');
								$model_file_especificaciones = new Documento();
								$model_file_especificaciones->nombre = UploadedFile::getInstanceByName($file_especificaciones);
								$model_file_especificaciones->nombre->saveAs('uploads/partes/'.$nombre_archivo);
								$model_file_especificaciones->nombre = $nombre_archivo;
								$model_file_especificaciones->descripcion = trim(Yii::$app->request->post($text_especificaciones));
								$model_file_especificaciones->tipo = 52;
								$model_file_especificaciones->usuario_id = Yii::$app->user->id;
								$model_file_especificaciones->id_parte = $model->id_parte;
								$model_file_especificaciones->id_parte_marca = $var_id_parte_marca;
								if(!$model_file_especificaciones->save()){
									Yii::error("No se pudo guardar el archivo model_file_especificaciones: " . print_r($model_file_especificaciones->getErrors(), true), "error", "application.controller.ParteController");
									$transaction->rollback();
									echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_especificaciones'));
									exit;
								}
							}
                        }
                        if(Yii::$app->request->post($archivo_especificaciones) == '0'){
                            $documento = Documento::find()
                                ->where("documento.activate=:activate AND documento.id_parte=:id_parte AND documento.id_parte_marca=:id_parte_marca AND tipo IN (52)", [":activate" => 1, ":id_parte" => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca])
                                ->orderBy(['nombre' => SORT_ASC])
                            ->All();
                            $array_documento = [];
                            foreach ($documento as $key => $value) {
                                $nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
                                if(file_exists ($nombre_fichero ))
                                    unlink($nombre_fichero);
                            }
                            Documento::deleteAll('id_parte=:id_parte AND id_parte_marca=:id_parte_marca AND tipo=:tipo', [':id_parte' => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca, ':tipo' => '52']);
                        }
						// Se actualiza nombre de descripcion del archivo file_especificaciones marca
						Documento::updateAll(['descripcion' => TRIM(Yii::$app->request->post($text_especificaciones))], 'id_parte='.$model->id_parte.' AND id_parte_marca='.$var_id_parte_marca.' AND tipo = 52');

                        // Se inserta archivo file_plano marca
                        if(Yii::$app->request->post($archivo_plano) == 1 && !empty($archivo[$file_plano]['tmp_name'])){
                            if ($archivo[$file_plano]['tmp_name']) {
                                $nombre_archivo = date('Y-m-d').'_'.$model->id_parte.'_file_plano_'.$ind.'.'.pathinfo($archivo[$file_plano]['name'], PATHINFO_EXTENSION);
                                $model_file_plano = Documento::updateAll(['activate' => 0], 'tipo = 53 AND id_activo = '.$model->id_parte.' AND nombre like ("%_file_plano_'.$ind.'%")');
                                $model_file_plano = new Documento();
                                $model_file_plano->nombre = UploadedFile::getInstanceByName($file_plano);
                                $model_file_plano->nombre->saveAs('uploads/partes/'.$nombre_archivo);
                                $model_file_plano->nombre = $nombre_archivo;
                                $model_file_plano->descripcion = trim(Yii::$app->request->post($text_plano));
                                $model_file_plano->tipo = 53;
                                $model_file_plano->usuario_id = Yii::$app->user->id;
                                $model_file_plano->id_parte = $model->id_parte;
                                $model_file_plano->id_parte_marca = $var_id_parte_marca;
                                if(!$model_file_plano->save()){
                                    Yii::error("No se pudo guardar el archivo model_file_plano: " . print_r($model_file_plano->getErrors(), true), "error", "application.controller.ParteController");
                                    $transaction->rollback();
                                    echo json_encode(array('success' => 0, 'msg' => 'Error al insertar el archivo model_file_plano'));
                                    exit;
                                }
                            }
                        }
                        if(Yii::$app->request->post($archivo_plano) == '0'){
                            $documento = Documento::find()
                                ->where("documento.activate=:activate AND documento.id_parte=:id_parte AND documento.id_parte_marca=:id_parte_marca AND tipo IN (53)", [":activate" => 1, ":id_parte" => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca])
								->orderBy(['nombre' => SORT_ASC])
                            ->All();
                            $array_documento = [];
                            foreach ($documento as $key => $value) {
                                $nombre_fichero ='uploads/partes/'.$value['attributes']['nombre'];
                                if(file_exists ($nombre_fichero ))
                                    unlink($nombre_fichero);
                            }
                            Documento::deleteAll('id_parte=:id_parte AND id_parte_marca=:id_parte_marca AND tipo=:tipo', [':id_parte' => $model->id_parte, ":id_parte_marca" => $var_id_parte_marca, ':tipo' => '53']);
						}
						// Se actualiza nombre de descripcion del archivo file_plano marca
						Documento::updateAll(['descripcion' => TRIM(Yii::$app->request->post($text_plano))], 'id_parte='.$model->id_parte.' AND id_parte_marca='.$var_id_parte_marca.' AND tipo = 53');

                        $ind++;
                        $id_parte_marca = 'marca_'.$ind.'_id_parte_marca';
                        $marca = 'marca_'.$ind.'_marca';
                        $referencia_alterna = 'marca_'.$ind.'_referencia_alterna';
						$descripcion_extension = 'marca_'.$ind.'_descripcion_extension';
                        $tipo_embalaje = 'marca_'.$ind.'_tipo_embalaje';
                        $dispo_final = 'marca_'.$ind.'_dispo_final';
                        $contaminante = 'marca_'.$ind.'_contaminante';
                        $unidad_medida = 'marca_'.$ind.'_unid_medi';
                        $valor_nuevo = 'marca_'.$ind.'_valor_nuevo';
                        $valor_limite = 'marca_'.$ind.'_valor_limite';
                        $unidad_medida_garantia = 'marca_'.$ind.'_unid_medi_gar';
                        $valor_garantia = 'marca_'.$ind.'_valor_garantia';

                        $lugar_consecucion = 'marca_'.$ind.'_lugar_consecucion';
                        $tiempo_respuesta = 'marca_'.$ind.'_tiempo_respuesta';
                        $localidad = 'marca_'.$ind.'_id_localidad';
                        $proveedor = 'marca_'.$ind.'_id_proveedor';
                        $requ_alma = 'marca_'.$ind.'_requ_alma';

                        $caducidad = 'marca_'.$ind.'_caducidad';
                        $calidad_repuesto = 'marca_'.$ind.'_calidad_repuesto';
                        $intervalo_peso = 'marca_'.$ind.'_intervalo_peso';
                        $intervalo_volumen = 'marca_'.$ind.'_intervalo_volumen';
                        $clase_activo = 'marca_'.$ind.'_clase_activo';
                        $modelo = 'marca_'.$ind.'_modelo';
                        $tipo_fabricacion = 'marca_'.$ind.'_tipo_fabricacion';

                        $mate_fabr = 'marca_'.$ind.'_mate_fabr';
                        $luga_fabr = 'marca_'.$ind.'_luga_fabr';

                        $file_apariencia = 'marca_'.$ind.'_file_apariencia';
                        $text_apariencia = 'marca_'.$ind.'_text_apariencia';
                        $file_plano = 'marca_'.$ind.'_file_plano';
                        $text_plano = 'marca_'.$ind.'_text_plano';
                        $file_especificaciones = 'marca_'.$ind.'_file_especificaciones';
                        $text_especificaciones = 'marca_'.$ind.'_text_especificaciones';

                        $archivo_apariencia = 'archivo_apariencia_'.$ind;
                        $archivo_plano = 'archivo_plano_'.$ind;
                        $archivo_especificaciones = 'archivo_especificaciones_'.$ind;
                    }
                }else{
                    Yii::error("No se pudo editar la parte: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                    $transaction->rollback();
                }

				$this->cachear();

                $transaction->commit();
                return $this->redirect(['view', 'id' => $model->id_parte]);
            }

            $array_grupoinventario = (new Consultas)->GrupoInventario(1);

            $CuentaContable = CuentaContable::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $array_cuenta_contable = [];
            foreach ($CuentaContable as $key => $value) {
                $array_cuenta_contable[$value['attributes']['id_cuenta_contable']] = $value['attributes']['codigo'].' - '.$value['attributes']['nombre'];
            }

            $Marcas = Marca::find()
                    ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $array_marcas = [];
            foreach ($Marcas as $key => $value) {
                $array_marcas[$value['attributes']['id_marca']] = $value['attributes']['nombre'];
            }

            $Marcas = Proveedor::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_proveedores = [];
            foreach ($Marcas as $key => $value) {
                $lista_proveedores[$value['attributes']['id_proveedor']] = $value['attributes']['descripcion'];
            }

            $lista_atributos_creacion = (new Consultas)->AtributosParte($id, 1);

            $lista_atributos_caracterizacion = (new Consultas)->AtributosParte($id, 2);

            $lista_atributos_clasificacion = (new Consultas)->AtributosParte($id, 3);

            $tipo_embalaje = TipoEmbalaje::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_tipo_embalaje = [];
            foreach ($tipo_embalaje as $key => $value) {
                $lista_tipo_embalaje[$value['attributes']['id_tipo_embalaje']] = $value['attributes']['nombre'];
            }

            $disposicion_final = DisposicionFinal::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_disposicion_final = [];
            foreach ($disposicion_final as $key => $value) {
                $lista_disposicion_final[$value['attributes']['id_disposicion_final']] = $value['attributes']['nombre'];
            }

            $requisito_almac = RequisitoAlmacenamiento::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
                ->all();
            $lista_requisito_almac = [];
            foreach ($requisito_almac as $key => $value) {
                $lista_requisito_almac[$value['attributes']['id_requisito_almacenamiento']] = $value['attributes']['nombre'];
            }

            $material_fabric = MaterialFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_material_fabric = [];
            foreach ($material_fabric as $key => $value) {
                $lista_material_fabric[$value['attributes']['id_material_fabricacion']] = $value['attributes']['nombre'];
            }

            $calidad_repuesto = CalidadRepuesto::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_calidad_repuesto = [];
            foreach ($calidad_repuesto as $key => $value) {
                $lista_calidad_repuesto[$value['attributes']['id_calidad_repuesto']] = $value['attributes']['nombre'];
            }

            $tipo_fabricacion = TipoFabricacion::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_tipo_fabricacion = [];
            foreach ($tipo_fabricacion as $key => $value) {
                $lista_tipo_fabricacion[$value['attributes']['id_tipo_fabricacion']] = $value['attributes']['nombre'];
            }

            $intervalo_volumen = IntervaloVolumen::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_volumen = [];
            foreach ($intervalo_volumen as $key => $value) {
                $lista_intervalo_volumen[$value['attributes']['id_intervalo_volumen']] = $value['attributes']['nombre'];
            }

            $intervalo_peso = IntervaloPeso::find()
                ->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
            ->all();
            $lista_intervalo_peso = [];
            foreach ($intervalo_peso as $key => $value) {
                $lista_intervalo_peso[$value['attributes']['id_intervalo_peso']] = $value['attributes']['nombre'];
            }

            $Modelo = Modelo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_modelo = [];
            foreach ($Modelo as $key => $value) {
                $array_modelo[$value['attributes']['id_modelo']] = $value['attributes']['nombre'];
            }

            $ClaseActivo = ClaseActivo::find()
				->where("activate=:activate", [":activate" => 1])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_clase_activo = [];
            foreach ($ClaseActivo as $key => $value) {
                $array_clase_activo[$value['attributes']['id_clase_activo']] = $value['attributes']['nombre'];
            }

            $VariableControl = VariableControl::find()
				->where("activate=:activate AND id_empresa=:id_empresa", [":activate" => 1, "id_empresa" => Yii::$app->user->identity->id_empresa])
			->all();
            $lista_variable_control = [];
            foreach ($VariableControl as $key => $value) {
                $lista_variable_control[$value['attributes']['id_variable_control']] = $value['attributes']['nombre'];
            }

            $documento = Documento::find()
				// ->innerJoinWith('activo', 'activo.id_activo = documento.id_activo')
				->where("documento.activate=:activate AND documento.id_parte=:id_parte AND tipo IN(50,51,52,53)", [":activate" => 1, ":id_parte" => $id])
				->orderBy(['nombre' => SORT_ASC])
			->All();
            $array_documento = [];
            foreach ($documento as $key => $value) {
                $array_documento[$value['attributes']['tipo']][] = [
                    "id_documento" => $value['attributes']['id_documento'],
                    "nombre" => $value['attributes']['nombre'],
                    "descripcion" => $value['attributes']['descripcion'],
                ];
            }

            // Obtener nodo padre de la parte
            $EstructuraArbolPadre = EstructuraArbol::find()
                ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => $model->id_estructura_arbol])
            ->One();

            $EstructuraArbol = EstructuraArbol::find()
                ->where("activate=:activate AND id_arbol=:id_arbol AND id_estructura_arbol<>:id_estructura_arbol", [":activate" => 1, "id_arbol" => 3, 'id_estructura_arbol' => $model->id_estructura_arbol])
            ->all();
            $lista_estructura_arbol = [];
            if(!$EstructuraArbol){
                $lista_estructura_arbol[0] = Yii::$app->user->identity->empresa;
            }
            foreach ($EstructuraArbol as $key => $value) {
                $lista_estructura_arbol[$value['attributes']['id_estructura_arbol']] = $value['attributes']['nombre'];
            }

            $documento_externos = (new Consultas)->DocumentoExternoParte($id);
            $array_documento_externos = [];
            foreach ($documento_externos as $key => $value) {
                $array_documento_externos[$key] = $value['nombre'];
                if($value['asignado'])
                    $id_documento_asignado = $value['asignado'];
            }

            $politica = Politica::find()
                ->where("activate=:activate", [":activate" => 1])
                ->orderBy(['nombre' => SORT_ASC])
            ->All();
            $array_politica = [];
            foreach ($politica as $key => $value) {
                $array_politica[$value['attributes']['id_politica']] = strtoupper($value['attributes']['nombre']);
            }

            $lugar_almacenamiento = LugarAlmacenamiento::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
        	$array_lugar_almacenamiento = [];
        	foreach ($lugar_almacenamiento as $key => $value) {
            $array_lugar_almacenamiento[$value['id_lugar_almacenamiento']] = $value['nombre'];
        }


            $clasificacion_abc = ClasificacionAbc::find()
            ->where("activate=:activate", [":activate" => 1])
            ->All();
            $array_clasificacion_abc = [];
            foreach ($clasificacion_abc as $key => $value) {
            $array_clasificacion_abc[$value['id_clasificacion_abc']] = $value['nombre'];
        }

 
			// Consultar cantidad inventario.
			// echo "<pre>";print_r(json_decode($this->actionInventario($model->id_parte)));die;
			$array_cantidad_inventario = [];
			if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
				foreach(json_decode($this->actionInventario($model->id_parte)) AS $id_datap => $datap){					
					if($datap == 0){
						$array_cantidad_inventario = '<em class = "text-danger">conexión a infomante no disponible</em>';
					}else{
						$array_cantidad_inventario[$id_datap] = $datap->cantidad_inventario;
					}
				}
			}
			// echo "<pre>";print_r($array_cantidad_inventario);die('---');
 
            return $this->render('update', [
                'id_modulo' => $id_modulo,
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Editar partes',
                'model' => $model,
                'array_modelo' => $array_modelo,
                'array_clase_activo' => $array_clase_activo,
                'array_tipo_embalaje' => $lista_tipo_embalaje,
                'array_disposicion_final' => $lista_disposicion_final,
                'array_requisito_almac' => $lista_requisito_almac,
                'array_material_fabric' => $lista_material_fabric,
                'array_calidad_repuesto' => $lista_calidad_repuesto,
                'array_tipo_fabricacion' => $lista_tipo_fabricacion,
                'array_intervalo_volumen' => $lista_intervalo_volumen,
                'array_intervalo_peso' => $lista_intervalo_peso,
                'array_variable_control' => $lista_variable_control,
                'array_grupoinventario' => $array_grupoinventario,
                // 'array_atributos_creacion' => (new Consultas)->AtributosPartes(1),
                // 'array_atributos_caracterizacion' => (new Consultas)->AtributosPartes(2),
                // 'array_atributos_clasificacion' => (new Consultas)->AtributosPartes(3),
                'SistemasMedida' => (new Consultas)->SistemasMedida(1),
                'array_marcas' => $array_marcas,
                'array_cuenta_contable' => $array_cuenta_contable,
				'array_politica_manto' => $array_politica,
                'lista_localidades' => (new Consultas)->lista_localidades(),
                'lista_proveedores' => $lista_proveedores,
                'MarcaPartes' => (new Consultas)->MarcaPartes($id, 1),
                'array_cantidad_inventario' => $array_cantidad_inventario,
                'array_documento' => $array_documento,
                'lista_estructura_arbol' => $lista_estructura_arbol,
                'id_nodo_padre' => isset($EstructuraArbolPadre['estructura_arbol_padre_id'])?$EstructuraArbolPadre['estructura_arbol_padre_id']:'',
                'array_atributos_creacion' => $lista_atributos_creacion,
                'array_atributos_caracterizacion' => $lista_atributos_caracterizacion,
                'array_atributos_clasificacion' => $lista_atributos_clasificacion,
                'usuario_creador' => (new Consultas)->usuarioCreador($this->findModel($id)['usuario_id']),
                'array_documento_externos' => $array_documento_externos,
                'id_documento_asignado' => isset($id_documento_asignado)?$id_documento_asignado:null,
                'permisos' => $permisos,
                'array_lugar_almacenamiento'=>$array_lugar_almacenamiento,
                'array_clasificacion_abc'=>$array_clasificacion_abc,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo editar la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        } 
    }

    /**
     * Deletes an existing Parte model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $respuesta = $this->verificarAcceso();
        if($respuesta == 1){
            Yii::$app->user->logout();
            return $this->redirect(["site/login"]);
        }

       if($respuesta == 2){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Section not allowed',
            ]);
        }

        //Se consulta id_modulo porque esta en otro controlador
        foreach (Yii::$app->user->identity->menu as $key => $value) {
            if($value['url'] == 'gestiontareas')
                $id_modulo = $key;
        }

        $permisos = $this->consultaPermisos($id_modulo, $respuesta['key']);
        if(!$permisos){
            return $this->render('error', [
                'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                'message' => 'Error creating user form',
            ]);
        }

        $model = Parte::findOne(['id_activo' => $id_activo]);
        $model->activate = ($model->activate == '0')?'1':'0';
        if(!$model->update()){
            echo "error al inactivar registro";
            Yii::error("No se pudo cambiar de estado del proveedor: " . print_r($model->getErrors(), true), "error", "application.controller.ProveedorController");
        }
        return $this->redirect(['index']);
    }

    /**
     * Finds the Parte model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Parte the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Parte::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Se busca el id de parte con base en la estructura del arbol taxonomico
     * @param integer $id_estructura_arbol
     * @return id_parte
     */
    public function actionBusqueda_parte(){
        if(Yii::$app->request->post('id_estructura_arbol')){           
            $id_parte = Parte::find()
                    ->where("id_estructura_arbol=:id_estructura_arbol", [":id_estructura_arbol" => Yii::$app->request->post('id_estructura_arbol')])
                    ->One();
            return $id_parte->id_parte;
        }
        return null;
    }

    public function actionRevisarexistentes(){
        if(Yii::$app->request->post('identificacion') && empty(Yii::$app->request->post('edicion'))){
            $model = Parte::findOne(['referencia_inteligente' => Yii::$app->request->post('identificacion'), 'id_empresa' => Yii::$app->user->identity->id_empresa]);//echo "<pre>";print_r($model);
			if($model){
                return 1;
            }
            return 0;
        }

        // Si el codigo del registro editado cambia se debe validar su existencia
        if(Yii::$app->request->post('edicion')){
            $model = Parte::findOne(['id_parte' => Yii::$app->request->post('edicion')]);
			// si se cambio el codigo se debe validar su existencia
			if($model['attributes']['referencia_inteligente'] != trim(Yii::$app->request->post('identificacion'))){
				$model = Parte::findOne(['referencia_inteligente' => Yii::$app->request->post('identificacion')]);
				if($model){
					return 1;
				}
				return 0;
            }
			return 0;
        }	
    }

    private function crearNodo($data, &$transaction){
        try {
            date_default_timezone_set('America/Bogota');
            $model = new EstructuraArbol();
            $model->nombre = $data['nombre'];
            $model->orden = $data['orden']; 
            $model->estructura_arbol_padre_id = $data['estructura_arbol_padre_id'];
            $model->clase_original_id = $data['clase_original_id'];
            $model->icono = $data['icono'];
            $model->usuario_id = Yii::$app->user->id;
            $model->fecha_creacion = date('Y-m-d H:i:s');
            $model->activate = 1;
            $model->id_arbol = $data['id_arbol'];
            $model->id_estructura_arbol_clon = isset($data['id_estructura_arbol_clon'])?$data['id_estructura_arbol_clon']:null;
            $model->cant_parte = $data['cant_parte'];
            if(!$model->save()){
                Yii::error("No se pudo crear nodo: " . print_r($model->getErrors(), true), "error", "application.controller.ParteController");
                $transaction->rollback();
                echo json_encode(array('success' => 0, 'msg' => 'No se pudo crear el nodo'));exit;
            }

            return $model->id_estructura_arbol;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";;
        }
    }

	private function cachear(){
		try{
			// Se setea variable cache partes para el formulario de planeación
			$Partes = Parte::find()
				->select('id_parte, referencia_inteligente, nombre')
				->where("id_empresa=:id_empresa AND activate=:activate", ["id_empresa" => Yii::$app->user->identity->id_empresa, ":activate" => 1])
			->All();
			$array_general_parte = [];
			$cant_marcas = 0;
			if($Partes){
				foreach ($Partes as $key => $value) {
					foreach ($value->parteMarcas AS $key1 => $parteMarcas) {
						if(parteMarcas){
							if($parteMarcas->activate == 1){
								$array_general_parte['PM-'.$parteMarcas->id_parte_marca] = trim($value->referencia_inteligente).' - '.trim($value->nombre).' ('.trim($parteMarcas->referencia_alterna).')';
							}
							$cant_marcas++;
						}else{
							$array_general_parte['P-'.$value->id_parte] = trim($value->referencia_inteligente).' - '.trim($value->nombre);
						}
					}
				}

				if($cant_marcas == 0){
					$array_general_parte['P-'.$value->id_parte] = trim($value->referencia_inteligente).' - '.trim($value->nombre);
				}
			}
			Yii::$app->cache->set('actionInformaciongeneralpartes'.Yii::$app->request->baseUrl, $array_general_parte, 172800);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
	}

	/**
	** Consulta inventario en infomante mediante WS, para una parte como sus respectivas extensiones
	**/
    public function actionInventario($id_parte = null){
		try{
			// echo "<pre>";print_r(Yii::$app->request->post()); die;
			$array_partes = [];

			if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
				// Validar disponibilidad WS infomante
				$objetos = new FuncionesController();
				$resp = json_decode($objetos->disponibilidadWS());
				// echo "<pre>";print_r($resp);
				if($resp->success == 0){
					Yii::error($resp->msg, "error", "application.controller.VehiculoController");
					$array_partes['success'] = $resp->success;
					$array_partes['msg'] = '<br/><div class="col-md-12 col-xs-12"><div class="col-md-12 col-xs-12 alert alert-danger"><label><b>'.$resp->msg.'</b></label></div></div>';
					return json_encode($array_partes);
					exit();
				}
			}

			if(!$id_parte)
				$id_parte = Yii::$app->request->post('id_parte');

			$array_partes = (new Consultas)->inventarioInfomante($id_parte);

			// echo "<pre>";print_r($array_partes);die;
			return json_encode($array_partes);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
        }
    }
}
