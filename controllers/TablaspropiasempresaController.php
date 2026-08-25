<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\widgets\ActiveForm;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\User;
use app\models\Users;
use app\models\Consultas;
use app\models\Elemento_menu;
use app\models\Formulario;
use app\models\OpcionFormularioAtributo;
use app\models\CampoFormulario;

class TablaspropiasempresaController extends Controller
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

    public function actionTablaspropias(){
        try {
			ini_set('memory_limit','2048M');
			ini_set('max_execution_time', 3600);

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

            // Se obtiene el id del elmento padre del modulo
            $id_modulo = elemento_menu::find()
				->where("url=:url AND id_version_pesv=:id_version_pesv", [":url" => Yii::$app->controller->module->requestedAction->controller->id, "id_version_pesv" => Yii::$app->user->identity->id_version_pesv])
			->One();

            // $permisos = $this->consultaPermisos($id_modulo['id_elemento'], $respuesta['key']);
            $permisos = $this->consultaPermisos($id_modulo['id_elemento'], Yii::$app->request->get('idelemento'));
            if(!$permisos){
                return $this->render('error', [
                    'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
                    'message' => Yii::$app->params['errores_sistema']['permiso_acceso'],
                ]);
            }

			$objetos = new FuncionesController();
			$Formulario = Formulario::findOne(['id_elemento' => Yii::$app->request->get('idelemento')]);

			if($_FILES){
// echo "<pre>";print_r(Yii::$app->request->post());// die;
				ini_set('memory_limit', '-1');
				$transaction = Yii::$app->db->beginTransaction();
				$extensiones = ['xls','xlsx'];
				$array_errores_archivo = [];
				// echo "<pre>";print_r($_FILES);die;

				if(!in_array(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION),$extensiones)){
					return $this->render('error-cargue_archivo', [
						'name' => 'The Link '.Yii::$app->controller->module->requestedAction->id,
						'message' => "TIPO DE ARCHIVO NO PERMITIDO",
					]);
				}

				// https://github.com/moonlandsoft/yii2-phpexcel
				$config = [];
				$info = \moonland\phpexcel\Excel::import($_FILES['file']['tmp_name'], $config); // $config is an optional
				// echo "<pre>info : ";print_r($info);
				// echo 'count '.count($info);
				// die;

				//-------------------------- SE VALIDA INFORMACIÓN ARCHIVO
				// echo "<pre>";print_r($info[0][0]);die;
				if(!isset($info[0])) {
					$array_errores_archivo[] = "EN EL ARCHIVO DEBE TENER INFORMACIÓN";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo información',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// Se valida que la última fila no este en blanco
				$celdas_vacias = 0;
				foreach($info[count($info)-1] AS $data){
					if(!$data){
						$celdas_vacias++;
					}
				}

				if($celdas_vacias==count($info[count($info)-1])) {
					$array_errores_archivo[] = "EN EL ARCHIVO NO DEBE HABER FILAS EN BLANCO AL FINAL";
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo información',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				// -------------------------- SE CARGA HOJA.
				// echo "<pre>";print_r($info);die;
				// Se cambia nombre indices por numeros. El array hasta aca tiene como indice el titulo de la columna del archivo
				$array_data = [];$cantidad_columnas_validas_hoja = count($info[0]);
				foreach($info AS $key => $data){
					$i=0;
					foreach($data AS $valores){
						if($i < $cantidad_columnas_validas_hoja){
							if(trim($valores) || $valores == 0)
								$array_data[$key][$i] = trim($valores);
							else
								$array_data[$key][$i] = null;
						}
						$i++;
					}
				}

				$array_campos = json_decode(base64_decode(Yii::$app->request->post('campos')));
				// echo "<pre>";print_r($array_campos);

				$camposFormulario = CampoFormulario::find()
					->Where(['=', 'id_formulario', Yii::$app->request->post('formulario')])
					->andWhere(['IN', 'nombre_campo', $array_campos])
					->orderBy('orden')
				->All();
				$data_campos = [];$index = 0;
				foreach($camposFormulario AS $datacampo){
					if($datacampo->formularioAtributo->nombre_tabladb){
						$campo = 'id_'.$datacampo->formularioAtributo->nombre_tabladb;
					}else{
						if($datacampo->formularioAtributo->tipo == 'select'){
							$campo = 'id_'.$datacampo->nombre_campo;
						}else{
							$campo = $datacampo->nombre_campo;
						}
					}

					$data_campos[$index] = [
						// 'id_campo_formulario' => $datacampo->id_campo_formulario,
						'tipo' => $datacampo->formularioAtributo->tipo?$datacampo->formularioAtributo->tipo:'field',
						'id_formulario_atributo' => $datacampo->id_formulario_atributo,
						'tabladb' => $datacampo->formularioAtributo->nombre_tabladb,
						'nombre_campo' => $datacampo->nombre,
						'campo' => $campo,
					];

					// Se obtiene opciones del campo
					if($datacampo->formularioAtributo->tipo == 'select' && !$datacampo->formularioAtributo->nombre_tabladb){
						$opciones = [];
						$OpcionFormularioAtributo = OpcionFormularioAtributo::find()
							->select('id_opcion_formulario_atributo, nombre')
							->Where(['=', 'id_formulario_atributo', $datacampo->id_formulario_atributo])
							->andWhere(['=', 'activate', 1])
						->All();
						foreach($OpcionFormularioAtributo AS $dataopcion){
							$opciones[TRIM(strtoupper($dataopcion->nombre))] = $dataopcion->id_opcion_formulario_atributo;
						}

						$data_campos[$index]['opciones'] = $opciones;
					}

					if($datacampo->formularioAtributo->tipo == 'tablabasica' && $datacampo->formularioAtributo->nombre_tabladb){
						$opciones = [];
						foreach((new Consultas)->consultarTabla($datacampo->formularioAtributo->nombre_tabladb, 'id_'.$datacampo->formularioAtributo->nombre_tabladb.',codigo', null) AS $dataopcion){							
							$opciones[strtoupper($dataopcion['codigo'])] = $dataopcion['id_'.$datacampo->formularioAtributo->nombre_tabladb];
						}
						$data_campos[$index]['opciones'] = $opciones;
					}

					if($datacampo->formularioAtributo->tipo == 'tablaempresa' && $datacampo->formularioAtributo->nombre_tabladb){
						$opciones = [];
						foreach((new Consultas)->consultarTabla($datacampo->formularioAtributo->nombre_tabladb, 'id_'.$datacampo->formularioAtributo->nombre_tabladb.','.$datacampo->formularioAtributo->campo_tabladb, null) AS $dataopcion){
							$opciones[$dataopcion['id_'.$datacampo->formularioAtributo->nombre_tabladb]] = $dataopcion['id_'.$datacampo->formularioAtributo->nombre_tabladb];
						}
						$data_campos[$index]['opciones'] = $opciones;
					}

					$index++;
				}

				$array_errores_archivo = [];
				$cadena_campos = '';
				$cadena_values = '';
				foreach($array_data AS $keyfila => $fila){
					$cadcampos = '';
					$cadvalues = '';
					foreach($fila AS $keycolumna => $columna){
// echo "<pre>columna = $keycolumna : ";print_r($columna);
// echo "<pre>data_campos = ";print_r($data_campos[$keycolumna]['opciones']);

						if(!$columna && $keycolumna == 0){
							$array_errores_archivo[] = 'La columna '.$data_campos[$keycolumna]['nombre_campo'].' no puede ser tener posiciones vacías.';
						}

						switch ($data_campos[$keycolumna]['tipo']) {
							case 'field':
								// echo "field";
								if($columna || $columna == 0){
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\n".'"'.str_replace('"',"'",$columna).'",	-- '.$data_campos[$keycolumna]['campo'];
								}else{
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\nnull,	-- ".$data_campos[$keycolumna]['campo'];
								}
								break;
							case 'datetime':
								// echo "datetime";
								$partes_fecha = explode('-', $columna);
								if($columna && (count($partes_fecha ?? []) <> 3 || !@checkdate((int)$partes_fecha[1], (int)$partes_fecha[2], (int)$partes_fecha[0]))){
									$array_errores_archivo[] = $data_campos[$keycolumna]['nombre_campo'].' <em class = "text-danger"><u>'.$columna.'</u></em> debe tener el formato (YYYY-MM-DD).';
								}

								if($columna){
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\n'".$columna."',	-- ".$data_campos[$keycolumna]['campo'];
								}else{
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\nnull,	-- ".$data_campos[$keycolumna]['campo'];
								}
								break;
							case 'tablabasica':
								// echo "tablabasica";
								if($columna && !$data_campos[$keycolumna]['opciones'][strtoupper($columna)]){
									$array_errores_archivo[] = 'el código '.$data_campos[$keycolumna]['nombre_campo'].' <em class = "text-danger"><u>'.$columna.'</u></em> no es válido.';
								}

								if($columna){
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\n'".$data_campos[$keycolumna]['opciones'][strtoupper($columna)]."',	-- ".$data_campos[$keycolumna]['campo'];
								}else{
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\n'".$data_campos[$keycolumna]['opciones'][$columna]."',	-- ".$data_campos[$keycolumna]['campo'];
								}
								break;
							case 'tablaempresa':
								// echo "tablaempresa";
								if($columna && !$data_campos[$keycolumna]['opciones'][$columna]){
									$array_errores_archivo[] = 'el código '.$data_campos[$keycolumna]['nombre_campo'].' <em class = "text-danger"><u>'.$columna.'</u></em> no es válido.';
								}
								if($columna){
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\n'".$data_campos[$keycolumna]['opciones'][$columna]."',	-- ".$data_campos[$keycolumna]['campo'];
								}else{
									// Si el campo esta vacio
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\nnull,	-- ".$data_campos[$keycolumna]['campo'];
								}
								break;
							case 'select':
								// echo "select";
								if($columna && !$data_campos[$keycolumna]['opciones'][strtoupper($columna)]){
									$array_errores_archivo[] = 'el código '.$data_campos[$keycolumna]['nombre_campo'].' <em class = "text-danger"><u>'.$columna.'</u></em> no es válido.';
								}

								if($columna && $data_campos[$keycolumna]['opciones'][strtoupper($columna)]){
									$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
									$cadvalues.= "\n'".$data_campos[$keycolumna]['opciones'][strtoupper($columna)]."',	-- ".$data_campos[$keycolumna]['campo'];
								}else{
									// Si el campo no esta vacio, pero el dato no fue encontrado
									if($columna && !$data_campos[$keycolumna]['opciones'][strtoupper($columna)]){
										$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
										$cadvalues.= "\nnull,	-- ".$data_campos[$keycolumna]['campo'];
										$array_errores_archivo[] = 'el '.$data_campos[$keycolumna]['nombre_campo'].' <em class = "text-danger"><u>'.$columna.'</u></em> no es válido.';
									}else{
										// Si el campo esta vacio
										$cadcampos.= "\n".$data_campos[$keycolumna]['campo'].',';
										$cadvalues.= "\nnull,	-- ".$data_campos[$keycolumna]['campo'];
									}
								}
								break;
						}

						if(Yii::$app->params['tipo_letra'] == 'none')
							$cadvalues = $cadvalues;
						if(Yii::$app->params['tipo_letra'] == 'uppercase')
							$cadvalues = mb_strtoupper($cadvalues);
						if(Yii::$app->params['tipo_letra'] == 'lowercase')
							$cadvalues = mb_strtolower($cadvalues);
						if(Yii::$app->params['tipo_letra'] == 'capitalize')
							$cadvalues = ucwords(mb_strtolower($cadvalues));
					}
					
					if($keyfila == 0){
						$cadena_campos = TRIM($cadcampos,',');
					}
					$cadena_values.= '('.$cadvalues."\n".Yii::$app->user->identity->id_empresa.", --  id_empresa \n'".date('Y-m-d H:i:s')."',	-- fecha_creacion \n".Yii::$app->user->id."	-- usuario_id \n ,1	-- activate \n),";
				}

				// echo "<pre>array_errores_archivo : ";print_r($array_errores_archivo); die;
				// SI EXISTE ERRORES DE MUESTRAN AL USUARIO.
				$count = count($array_errores_archivo ?? []);
				if($count > 0){
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo información',
						'message' => json_encode($array_errores_archivo),
					]);
					$transaction->rollback();
					die;
				}

				try {
					$insert = "
						INSERT INTO ".Yii::$app->request->post('tabla')."(
							$cadena_campos
							,id_empresa
							,fecha_creacion
							,usuario_id
							,activate
						) 
						VALUES ".TRIM($cadena_values,',')
					;
					// die('<pre>'.$insert );
					if(!Yii::$app->db->createCommand($insert)->execute()){
						$array_errores_archivo[] = 'No se pudo cargar información. Hay errores en la información del archivo.';
						$transaction->rollback();
						return $this->render('error-cargue_archivo', [
							'id_modulo' => $id_modulo['id_elemento'],
							'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo información',
							'message' => json_encode($array_errores_archivo),
						]);
						die;
					}
				}catch(\yii\db\Exception $e){
					// echo "<pre>insert = ";print_r($insert);die;
					// echo "<pre>";print_r($e);die;
					Yii::error("No se pudo insertar registro cargue masivo tabla básica ".print_r($e->errorInfo, true), "error", "application.controller.ControlactivosController");
					// $array_errores_archivo[] = 'No se pudo cargar información. Hay errores en la información del archivo.';

					$error = strtolower($e->errorInfo[2]);
					$error = str_replace('incorrect string value', 'valor incorrecto en dato', $error);
					$error = str_replace('for column', 'para columna', $error);
					$error = str_replace('at row', 'en fila siguiente a la', $error);
					$array_errores_archivo[] = $error;
					$transaction->rollback();
					return $this->render('error-cargue_archivo', [
						'id_modulo' => $id_modulo['id_elemento'],
						'modulo' => (new Users)->armarNombreModulo($respuesta['key']).' - Cargue masivo Información',
						'message' => json_encode($array_errores_archivo),
					]);
					die;
				}

				$transaction->commit();
				return $this->refresh();
			}

			$items = [];
			if($Formulario){
				$tabla = 'propia_'.strtolower(str_replace(' ', '_', $Formulario->nombre));
				$items = (new consultas)->consultaTablasPropias($tabla, Yii::$app->request->post(), $cond=null, $idelemento = Yii::$app->request->get('idelemento'));

				// Información de los campos que conforman el formulario
				$array_data_formulario = [];
				foreach($Formulario->campoFormularios AS $campo){
					if($campo->activate == 1){
						$array_data_formulario['columnas'][$campo->orden]['id'] = $campo->nombre_campo;
						$array_data_formulario['columnas'][$campo->orden]['nombre'] = $campo->nombre;
						$array_data_formulario['columnas'][$campo->orden]['campo'] = $campo->formularioAtributo->nombre;
						$array_data_formulario['columnas'][$campo->orden]['tipo_campo'] = $campo->formularioAtributo->tipo?$campo->formularioAtributo->tipo:$campo->tipo_campo;
						// $array_data_formulario['columnas'][$campo->orden]['id_campo_formulario'] = $campo->id_campo_formulario;
						$array_data_formulario['columnas'][$campo->orden]['tablabd'] = $campo->formularioAtributo->nombre_tabladb;
						$array_data_formulario['columnas'][$campo->orden]['campos_tablabd'] = $campo->formularioAtributo->campo_tabladb;
						$array_data_formulario['columnas'][$campo->orden]['texto_ayuda'] = $campo->formularioAtributo->texto_ayuda;
						$array_data_formulario['columnas'][$campo->orden]['formula'] = $campo->formula;

						if($campo->formularioAtributo->opcionFormularioAtributos){
							foreach($campo->formularioAtributo->opcionFormularioAtributos AS $opcion){
								if($opcion->activate == 1)
									$array_data_formulario['columnas'][$campo->orden]['opcion'][$opcion->id_opcion_formulario_atributo] =  $opcion->nombre;
							}
						}

						if($campo->formularioAtributo->nombre_tabladb){
							if($campo->formularioAtributo->tipo == 'tablaempresa'){
								$tbl = (new consultas)->consultarTabla($campo->formularioAtributo->nombre_tabladb, "id_".$campo->formularioAtributo->nombre_tabladb.",".$campo->formularioAtributo->campo_tabladb, null);
								$arrayopciones = [];
								foreach($tbl AS $keytbl => $valuetbl){
									$value = '';
									foreach(explode(',',$campo->formularioAtributo->campo_tabladb) AS $data1){
										$value.="<b><em>".$data1." :</em></b> ".$valuetbl[$data1].' - ';
									}
									$arrayopciones[$valuetbl["id_".$campo->formularioAtributo->nombre_tabladb]] = TRIM($value,' - ');
								}

								$array_data_formulario['columnas'][$campo->orden]['opcion'] = $arrayopciones;
							}else{
								// // echo "<pre>";print_r($campo->formularioAtributo->nombre);
								// // echo "<pre>";print_r($items);
								// // echo "<pre>";print_r($items[0][$campo->formularioAtributo->nombre]);
								// // echo "<pre>";print_r($items[0]['id_campo_formulario_'.$campo->formularioAtributo->nombre]);
								// $array_data_formulario['columnas'][$campo->orden]['opcion'][$items[0][$campo->formularioAtributo->nombre]] = $items[0]['id_campo_formulario_'.$campo->formularioAtributo->nombre];
							}
						}

						// agregar campo estado
						$array_data_formulario['columnas'][1000000000]['id'] = 'activate';
						$array_data_formulario['columnas'][1000000000]['nombre'] = 'Estado';
						$array_data_formulario['columnas'][1000000000]['campo'] = $campo->activate;
						$array_data_formulario['columnas'][1000000000]['tipo_campo'] = 'select';
						$array_data_formulario['columnas'][1000000000]['opcion'] = Yii::$app->params['estado_registro'];
						// $array_data_formulario['columnas'][1000000000]['id_campo_formulario'] = null;
						$array_data_formulario['columnas'][1000000000]['tablabd'] = null;
						$array_data_formulario['columnas'][1000000000]['campos_tablabd'] = null;
						$array_data_formulario['columnas'][1000000000]['formula'] = null;
					}
				}
			}
			if($array_data_formulario['columnas'])
				ksort($array_data_formulario['columnas']);

// echo "<pre>";print_r($items);die;
// echo "<pre>";print_r($array_data_formulario);die;

			$respuesta['key'] = Yii::$app->request->get('idelemento');
            return $this->render('form', [   
                'id_modulo' => $id_modulo['id_elemento'],
                //Se arma el nombre del modulo al que se esta accediendo. Se envia indice del metodo dentro de array menu.
                'modulo' => (new Users)->armarNombreModulo($respuesta['key']),
                'id_formulario' => $respuesta['key'],
                'controller' => Yii::$app->controller->id, 
                'permisos' => $permisos,
                'Formulario' => $Formulario,
				'array_data_formulario' => $array_data_formulario,
				'tabla' => $tabla,
				'items' => $items,
            ]);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function actionCargartablabasica(){
        try {
			\Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;//restituisco json

            if (!Yii::$app->user->identity) {
                return $this->redirect(["site/logout"]);
            }

			// echo "<pre>";print_r(Yii::$app->request->get());die;
			if(Yii::$app->request->get('tablabd')){
				$tabla = Yii::$app->request->get('tablabd');

				$campos = "id_$tabla,".Yii::$app->request->get('campos_tablabd');

				// $condicion = "WHERE codigo like '%".Yii::$app->request->get('q')."%' or nombre like '%".Yii::$app->request->get('q')."%'";
				$condicion = "WHERE ";
				foreach(explode(',', Yii::$app->request->get('campos_tablabd')) AS $filtro){
					$condicion.= "$filtro like '%".Yii::$app->request->get('q')."%' OR ";
				}
				$condicion = trim($condicion,' OR ');

				$array_data = [];
				foreach((new Consultas)->consultarTabla($tabla, $campos, $condicion, Yii::$app->request->get('idelemento')) AS $data){
					$value = '';
					foreach(explode(',',Yii::$app->request->get('campos_tablabd')) AS $data1){
						$value.="<b><em>".$data1." :</em></b> ".$data[$data1].' - ';
					}

					$array_data[$data["id_$tabla"]] = [
						'id' => $data["id_$tabla"],
						'nombre' => TRIM($value,' - '),
					];
				}

				return $tareas['results'] = $array_data;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	public function actionGuardaregistro(){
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

			if(json_decode(base64_decode(Yii::$app->request->post('permisos')),true)[2]){
				$campos_insert = "";$values_insert = "";$findme   = 'id_campo_formulario_';
				// echo "<pre>";print_r(Yii::$app->request->post()); // die;

				// SE CREA EL REGISTRO SIN TOMAR EN CUENTA LOS CAMPOS NO FORMULADOS
				foreach(Yii::$app->request->post() AS $idcampo => $datacampo){
					$mystring = $idcampo;
					
					$findmeformulacion = '$formulacion-';
					if( strpos($mystring, $findmeformulacion) === false){
						$findme   = 'id_field-';
						if( strpos($mystring, $findme) === false){
							if($idcampo != 'permisos' && $idcampo != 'tabla' && $idcampo != 'id_registro_editado'){
								if(Yii::$app->request->post($findme.$mystring)){
									$idcampo = Yii::$app->request->post($findme.$mystring);
								}

								$campos_insert.= $idcampo.", ";

								if(Yii::$app->params['tipo_letra'] == 'none')
									$values_insert.=  "'$datacampo',";
								if(Yii::$app->params['tipo_letra'] == 'uppercase')
									$values_insert.= "'".mb_strtoupper($datacampo)."',";
								if(Yii::$app->params['tipo_letra'] == 'lowercase')
									$values_insert.= "'".mb_strtolower($datacampo)."',";
								if(Yii::$app->params['tipo_letra'] == 'capitalize')
									$values_insert.= "'".ucwords(mb_strtolower($datacampo))."',";
							}
						}
					}	
				}
		
				$campos_insert.="fecha_creacion, usuario_id, id_empresa";
				$values_insert.= "'".date('Y-m-d H:i:s')."',".Yii::$app->user->id.",".Yii::$app->user->identity->id_empresa;

				$insert = "
					INSERT INTO ".strtolower(Yii::$app->request->post('tabla'))." (".$campos_insert.") 
					VALUES (".$values_insert.")
				";
				// echo '<pre>'.$insert;die;
				Yii::$app->db->createCommand($insert)->query();

				// // SE ACTUALIZA LOS CAMPOS QUE SON FORMULADOS. DESPUES DE HABER INSERTADO LA INFORMACIÓN EN LOS CAMPOS INVOLUCRADOS EN LA FORMULA
				// $campos_update = "";
				// foreach(Yii::$app->request->post() AS $idcampo => $datacampo){
					// $mystring = $idcampo;

					// $findmeformulacion = '$formulacion-';
					// if( strpos($mystring, $findmeformulacion) !== false){
						// $idcampo = str_replace($findmeformulacion,'',$mystring);
						// try {
							// $select = "
								// SELECT $datacampo AS $idcampo FROM ".Yii::$app->request->post('tabla')."
								// WHERE id_".strtolower(Yii::$app->request->post('tabla'))." = (
									// SELECT MAX(id_".strtolower(Yii::$app->request->post('tabla')).")
									// FROM ".Yii::$app->request->post('tabla')."
									// WHERE usuario_id = ".Yii::$app->user->id." AND activate = 1
								// )
							// ";
							// // echo "\n<pre>".$select;
							// // print_r(Yii::$app->db->createCommand($select)->queryOne()['data']);
							// $datacampo = Yii::$app->db->createCommand($select)->queryOne()[$idcampo];

							// if(Yii::$app->params['tipo_letra'] == 'none')
								// $campos_update.=  "$idcampo = '$datacampo',";
							// if(Yii::$app->params['tipo_letra'] == 'uppercase')
								// $campos_update.= "$idcampo = '".mb_strtoupper($datacampo)."',";
							// if(Yii::$app->params['tipo_letra'] == 'lowercase')
								// $campos_update.= "$idcampo = '".mb_strtolower($datacampo)."',";
							// if(Yii::$app->params['tipo_letra'] == 'capitalize')
								// $campos_update.= "$idcampo = '".ucwords(mb_strtolower($datacampo))."',";
						// } catch (\Exception $sp) {
							// Yii::error("Error formula ".  $datacampo, "error", "application.controller.TablaspropiasempresaController");
						// }
					// }
				// }
				
				// $campos_update.="fecha_creacion = '".date('Y-m-d H:i:s')."', usuario_id = ".Yii::$app->user->id.", id_empresa = ".Yii::$app->user->identity->id_empresa;
				// $update = "
					// UPDATE ".strtolower(Yii::$app->request->post('tabla'))." SET ".$campos_update."
					// WHERE id_".strtolower(Yii::$app->request->post('tabla'))." = (
						// SELECT MAX(id_".strtolower(Yii::$app->request->post('tabla')).")
						// FROM ".Yii::$app->request->post('tabla')."
						// WHERE usuario_id = ".Yii::$app->user->id." AND activate = 1
					// )
				// ";
				// // echo '<pre>'.$update;
				// // die;
				// Yii::$app->db->createCommand($update)->query();

				return json_encode(array('success' => 1, 'msg' => '<label>Se creó registro correctamente</label>'));
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>Permiso de crear o editar no ha sido asignado</label>'));
				
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	public function actionBorraregistro(){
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

			if(Yii::$app->request->post('id')){
				$delete = "DELETE FROM  ".strtolower(Yii::$app->request->post('tabla'))." WHERE id_".strtolower(Yii::$app->request->post('tabla'))." = ".Yii::$app->request->post('id');
				Yii::$app->db->createCommand($delete)->query();
				return json_encode(array('success' => 1, 'msg' => '<label>Se eliminó el registro correctamente</label>'));
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió información para eliminar</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	public function actionEditaregistro(){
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
			// echo "<pre>";print_r(Yii::$app->request->post()); // die;
			if(json_decode(base64_decode(Yii::$app->request->post('permisos')),true)[3]){
				// Se actualiza los campos no formulados
				$campos_update = "";
				foreach(Yii::$app->request->post() AS $idcampo => $datacampo){
					$mystring = $idcampo;

					$findmeformulacion = '$formulacion-';
					if( strpos($mystring, $findmeformulacion) === false){
						$findme   = 'id_field-';
						if( strpos($mystring, $findme) === false){
							if($idcampo != 'permisos' && $idcampo != 'tabla' && $idcampo != 'id_registro_editado'){
								if(Yii::$app->request->post($findme.$mystring)){
									$idcampo = Yii::$app->request->post($findme.$mystring);
								} 

								if(Yii::$app->params['tipo_letra'] == 'none')
									$campos_update.=  "$idcampo = '$datacampo',";
								if(Yii::$app->params['tipo_letra'] == 'uppercase')
									$campos_update.= "$idcampo = '".mb_strtoupper($datacampo)."',";
								if(Yii::$app->params['tipo_letra'] == 'lowercase')
									$campos_update.= "$idcampo = '".mb_strtolower($datacampo)."',";
								if(Yii::$app->params['tipo_letra'] == 'capitalize')
									$campos_update.= "$idcampo = '".ucwords(mb_strtolower($datacampo))."',";
							}
						}
					}
				}

				$campos_update.="fecha_creacion = '".date('Y-m-d H:i:s')."', usuario_id = ".Yii::$app->user->id.", id_empresa = ".Yii::$app->user->identity->id_empresa;
				$update = "
					UPDATE ".strtolower(Yii::$app->request->post('tabla'))." SET ".$campos_update."
					WHERE id_".strtolower(Yii::$app->request->post('tabla'))." = ".Yii::$app->request->post('id_registro_editado');
				// echo '<pre>'.$update;
				// die;
				Yii::$app->db->createCommand($update)->query();

				// // Se actualiza los campos formulados despues de haber actualizados los campos involucrados en la formula
				// $campos_update = "";
				// foreach(Yii::$app->request->post() AS $idcampo => $datacampo){
					// $mystring = $idcampo;

					// $findmeformulacion = '$formulacion-';
					// if( strpos($mystring, $findmeformulacion) !== false){
						// $idcampo = str_replace($findmeformulacion,'',$mystring);

						// try {
							// $select = "
								// SELECT $datacampo AS $idcampo FROM ".Yii::$app->request->post('tabla')."
								// WHERE id_".strtolower(Yii::$app->request->post('tabla'))." = ".Yii::$app->request->post('id_registro_editado');
							// // echo "\n<pre>".$select;
							// // print_r(Yii::$app->db->createCommand($select)->queryOne()['data']);
							// $datacampo = Yii::$app->db->createCommand($select)->queryOne()[$idcampo];
							// if($datacampo){
								// if(Yii::$app->params['tipo_letra'] == 'none')
									// $campos_update.=  "$idcampo = '$datacampo',";
								// if(Yii::$app->params['tipo_letra'] == 'uppercase')
									// $campos_update.= "$idcampo = '".mb_strtoupper($datacampo)."',";
								// if(Yii::$app->params['tipo_letra'] == 'lowercase')
									// $campos_update.= "$idcampo = '".mb_strtolower($datacampo)."',";
								// if(Yii::$app->params['tipo_letra'] == 'capitalize')
									// $campos_update.= "$idcampo = '".ucwords(mb_strtolower($datacampo))."',";
							// }
						// } catch (\Exception $sp) {
							// Yii::error("Error formula ".  $datacampo, "error", "application.controller.TablaspropiasempresaController");
						// }
					// }
				// }
				// $campos_update.="fecha_creacion = '".date('Y-m-d H:i:s')."', usuario_id = ".Yii::$app->user->id.", id_empresa = ".Yii::$app->user->identity->id_empresa;
				// $update = "
					// UPDATE ".strtolower(Yii::$app->request->post('tabla'))." SET ".$campos_update."
					// WHERE id_".strtolower(Yii::$app->request->post('tabla'))." = ".Yii::$app->request->post('id_registro_editado');
				// // echo '<pre>'.$update;
				// // die;
				// Yii::$app->db->createCommand($update)->query();

				return json_encode(array('success' => 1, 'msg' => '<label>Se editó el registro correctamente</label>'));
			}else{
				return json_encode(array('success' => 0, 'msg' => '<label>No se envió información para eliminar</label>'));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}
}
