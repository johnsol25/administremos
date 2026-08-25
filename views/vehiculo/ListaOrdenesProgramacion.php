<?php

/* @var $this yii\web\View */


use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use yii\web\JqueryAsset;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\widgets\ActiveForm;
use yii\widgets\MaskedInput; // http://demos.krajee.com/masked-input
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;
use kartik\file\FileInput;
use yii\web\JsExpression;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ListaOrdenesCierre-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '{ordenTrabajo}';
$CheckboxColumn = [];$content = '';

if($permisos[1]){
	$botones_accion.='{ver}';
}

if(isset($permisos[3])){
    $botones_accion.='{edicionOrden}{cambiarEstado}';

    $CheckboxColumn = [
                        'class' => '\kartik\grid\CheckboxColumn',
                        'checkboxOptions'=>function ($model, $key, $index){
                            return [
                                'id'=>"chk_".$model['id_orden_trabajo'], 
                                'title' => '<label>Marcar Orden</label>', 
								'data-toggle'=> 'tooltip',
								'data-placement'=> 'left',
								'data-html' => 'true',
                                'onclick'=>"" 
                            ];
                        },
                      ];
	
    $content =  ['content' => 
                    Html::button('<i class="glyphicon glyphicon-pencil"></i> Planear marcadas', [
						'type' => 'button', 
						'title' => '<label>Programar ordenes de trabajo seleccionadas</label>', 
						'class' => 'text-primary btn btn-success', 
						'data-toggle'=> 'tooltip', 
						'data-placement'=> 'top',
						'data-html' => 'true',
						'onclick' => 'PlanearAll()'
					]).'  '.
                    Html::button('<i class="glyphicon glyphicon-random"></i> Cambiar estado marcadas', [
						'type' => 'button', 
						'title' => '<label>Cambiar estado tareas seleccionadas</label>', 
						'class' => 'text-primary btn btn-info',
						'data-toggle'=> 'tooltip', 
						'data-placement'=> 'top',
						'data-html' => 'true',
						'onclick' => 'CambiarAll()'
					])
                ];
}

$aprobar = 'N';
if($permisos[15]){
	$aprobar = 'S';
}

if(isset($permisos[16])){
    $botones_accion.='{agregarTarea}';
}

// Validar permiso edicion Orden de Compra
$crear_os = 0;
if(Yii::$app->user->identity->menu[180]['opciones'][379]['opciones'][492]['permisos']
){
	$crear_boton_os = 1;
}

if(Yii::$app->params['oc_in_ot'] == '1' && $crear_boton_os == 1 && isset($permisos[3])){
	$botones_accion.='{ordenCompra}';
}

// echo "<pre>";print_r($items);die;
// echo "<pre>";print_r($proceso);die;
// echo "<pre>";print_r($permisos);die;
// echo "<pre>";print_r($presupuesto);
// echo "<pre>";print_r($consulta_permisos_visualizacion_presupuesto);die;
Yii::$app->params['proceso'] = $proceso;
Yii::$app->params['permisos'] = $permisos;

$acceso_valido_ejecucion = $objetos->ValidarAccesoDirecto('ejecucion');
$acceso_valido_cierre = $objetos->ValidarAccesoDirecto('cierre');
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    #cierre .modal-dialog, #edicion .modal-dialog {
        width: auto;
        max-width: 90%;
    }

    .divTareas{
        vertical-align: top;
        padding: 5px;
        -webkit-box-shadow:inset 0 0 1px 0 #CE0C22;
        box-shadow:inset 0 0 1px 0 #CE0C22;
		min-height: 350px;
    }

	#info, #info_edicion{
		position: absolute;
		right: 15px;
		top: 35px;
	}

    .nrotarea{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		position: absolute;
		right: 14px;
		top: 59px;
		cursor: pointer;
    }
	
	.tareafinalizada{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #5cb85c;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareafinalizada label{
		position: relative;
		top: 6px;
	}
	
	.tareasininiciar{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #D9534F;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasininiciar label{
		position: relative;
		top: 6px;
	}
	
	.tareasejecucion{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #F0AD4E;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasejecucion label{
		position: relative;
		top: 6px;
	}
	
	.tareasparadas{
		border: 1px solid transparent;
		border-radius: 0px 0px 0px 4px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #337AB7;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasparadas label{
		position: relative;
		top: 6px;
	}

    span.form-control, label.form-control{
        font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?>) !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        min-height: 28px;
        height: auto !important;
    }
	
	#lista_tareas input[name="radioTareaEdicion"], #lista_tareas_cierre input[name="radioTareaCierre"]{
		top: -6px;
		left: 0px;
		position: absolute;
	}
</style>

<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();

    Modal::begin([
        'header'=>'<h4>CAMBIO ESTADO ORDENES</h4>',
        'footer'=>'<button id="guardarEstado" name="guardarEstado" onclick ="fcambioEstado()" class="btn btn-primary">Cambiar Estado</button>',
        'id'=>'cambioEstado',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
        echo '<label id="listaOrdenes"></label>';
        echo '<br><label>Estados</label>';
        echo Select2::widget([
            'id' => 'id_estado',
            'name' => 'id_estado',
            'data' => $array_estado,
            'language' => 'es',
            'options' => [
                'placeholder' => 'Seleccione estado ...',
                'class' => 'requerido',
                'data-id' => 'Estado',
            ],
            'pluginOptions' => ['allowClear' => true],
            'pluginEvents' => [
               "select2:select" => "function() {
                    $('#errortareas').addClass('hide');
                    $('#guardarEstado').attr('disabled', false);
                }",
               "select2:unselect" => "function() {
                    $('#errortareas').removeClass('hide');
                    $('#guardarEstado').attr('disabled', true);
                }"
            ]
        ]);
        echo '<div id = "errortareas" class="alert alert-danger hide" role="alert"><b>Error!</b> Seleccione un estado</div>';
    Modal::end();

    Modal::begin([
        'header'=>'<h4><label>Agregar Tarea Orden Trabajo</label></h4>',
        'footer'=>'',
        'id'=>'NuevaTareaOT',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?><center>
            <table width="50%" class="text-center">
                <tr>
                    <td>
                        <div id = 'btn_nueva_tarea' name = 'btn_nueva_tarea'></div>
                    </td>
                    <td>
                        <?=Html::a('<h1><button style= "border:0; background:transparent"><span class="glyphicon glyphicon-th-list text-success" aria-hidden="true"></span></button></h1><label>LISTA TAREAS</label>', 
                        Url::toRoute([
                            'vehiculo/formulariocreacionsoltar', 
                            // 'id_parte' => $model['id_parte'], 
                            // 'nombre' => $model['nombre'],
                        ]),
                        [
                            // 'target' => '_blank',
                            'id' => 'btn_agregar_tarea',
                            'data-toggle'=> 'tooltip',
                            'data-placement'=> 'bottom',
                            'data-html'=> 'true',
                            'title' => '<label>AGREGAR TAREA EXISTENTE</label>',
                            'class'=>'text-success',
                            'style' => 'border:0; background:transparent',
                            'data' => [
                                'method' => 'post',
                                'params' => [
                                    'id_orden_trabajo' => '',
                                    'url' => base64_encode($_SERVER['REQUEST_URI']),
                                    'proceso' => Yii::$app->params['proceso'], 
                                ],
                            ],
                            'onclick' => "$('#loading').removeClass('hide')",
                        ]);
                        ?>
                    </td>
                </tr>
            </table>
        </center><?php
    Modal::end();

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
    Modal::end();
?>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body"> 
                    <!-- LISTA ORDENES DE TRABAJO EN EJECUCIÓN-->
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>LISTA ORDENES TRABAJO</label></div>
                        <div class="panel-body">
                            <div class="panel panel-default">
                                <div id = "sinAprobar" class="panel-body">
									<div class="row">
										<div class="col-md-10 col-xs-12">
											<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['planeacion'], ['class' => 'btn btn-default']) ?>

											<?php if($acceso_valido_ejecucion == 'S'){
												echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Ejecución OT', ['ejecucion'], ['class' => 'btn btn-default']);
											}?>

											<?php if($acceso_valido_cierre == 'S'){
												echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Cierre OT', ['cierre'], ['class' => 'btn btn-default']);
											}?>
										</div>
										<?php if($consulta_permisos_visualizacion_presupuesto && $presupuesto){
											// echo "<pre>";print_r($presupuesto);

											$array_data_presupuesto = [];
											foreach($presupuesto AS $datapresupuesto){
												$array_data_presupuesto[$datapresupuesto['lapso']][$datapresupuesto['valor_presupuestado']][$datapresupuesto['cierre_definitivo']] = $datapresupuesto;
											}
											// echo "<pre>";print_r($array_data_presupuesto);die;

											$mensaje = "<label>Valores actuales:<div class='text-left'>";
											foreach($array_data_presupuesto AS $keypresupuesto => $datapresupuesto){
												$mensaje.= '<li>Periodo: '.$keypresupuesto.'</li>';

												foreach($datapresupuesto AS $key1 => $data1){
													$mensaje.= '<li>presupuesto: '.number_format($key1).'</li>';
													// echo "<pre>";print_r($data1);
													$costo_total = 0;
													foreach($data1 AS $key2 => $data2){
														if($key2  == -1){
															$mensaje.= '<li>costo ordenes ejecucion: '.number_format($data2['valor_ejecutado']).'</li>';
															$costo_total+=$data2['valor_ejecutado'];
														}
														if($key2  == 0){
															$mensaje.= '<li>costo ordenes cerradas: '.number_format($data2['valor_ejecutado']).'</li>';
															$costo_total+=$data2['valor_ejecutado'];
														}
														if($key2  == 1){
															$mensaje.= '<li>costo ordenes cierre definitivo: '.number_format($data2['valor_ejecutado']).'</li>';
															$costo_total+=$data2['valor_ejecutado'];
														}
													}
													$mensaje.= '<li>costo total ordenes: '.number_format($costo_total).'</li>';
												}
											}

											$mensaje.='</div></label>';
										?>
											<div class="col-md-2 col-xs-12 text-right">
												<span class="text-info" title="" data-toggle="tooltip" data-placement="bottom" data-html="true" style="border:0; background:transparent; white-space: nowrap; max-width: 300px;" data-original-title="<?=$mensaje?>">
													<label>Ver ejecucion presupuestal</label>
												</span>
											</div>
										<?php }?>
									</div>
									<?php
                                        $campos_no_mostrar = array('id_politica','fecha_creacion','id_estado','id_empleados', 'documentos','repuestos','orden_compra');

										if(!isset($permisos[68])) {
											$campos_no_mostrar[] = 'valor_variable';
										}

                                        $searchAttributes = [];
                                        $searchModel = [];
                                        $searchColumns = [];

                                        ActiveForm::begin(['action' => 'index.php?r=vehiculo/preventivo', 'id' => 'preventivo', 'method' => 'get',]);
                                            if(isset($items[0])){
                                                foreach ($items[0] as $key => $value) {
                                                    $searchAttributes[]=$key;
                                                }

                                                foreach ($searchAttributes as $searchAttribute) {
                                                    $filterName = $searchAttribute;
                                                    $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                                                    $searchModel[$searchAttribute] = $filterValue;

													// Si se aprueban las de una ot. Para botones que redireccionan entre etapas del proceso de gestión de tareas
													if($searchAttribute == 'id_orden_trabajo'){
														$filterValue = explode(';',$filterValue)[0];
													}

                                                    $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
                                                    if($searchAttribute == 'fecha_inicio' || $searchAttribute == 'fecha_fin'){
                                                        $filer = DatePicker::widget([
                                                                'name' => $searchAttribute,
                                                                'type' => DatePicker::TYPE_INPUT,
                                                                'options' => ['placeholder' => 'Seleccione fecha ...'],
                                                                'value' => $filterValue,
                                                                'language' => 'es',
                                                                'pluginOptions' => [
                                                                    'format' => 'yyyy-mm-dd',
                                                                    'autoclose' => true,
                                                                    'todayHighlight' => true,
                                                                    'autoWidget' => true,
                                                                ],
                                                                'pluginEvents' => [
                                                                   "changeDate" => "function(e) {
                                                                        // location.reload();
                                                                    }",
                                                                   "clearDate" => "function(e) {
                                                                        // location.reload();
                                                                    }",
                                                                ]
                                                            ]);
                                                    } 

                                                    if(!in_array($searchAttribute, $campos_no_mostrar)){
                                                        $searchColumns[] = [
                                                            'attribute' => $searchAttribute,
                                                            'filter' => $filer,
                                                            'value' => $searchAttribute,
                                                            'headerOptions' => ['style' => 'white-space: normal;'],
                                                        ];
                                                    }
                                                    
                                                    $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                                        return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                    });
                                                }
                                            }
                                        ActiveForm::end();

                                        $nombre_archivo = date('Y-m-d').'-LISTA ORDENES DE TRABAJO PLANEACIÓN';
                                        echo GridView::widget([
                                            'dataProvider' => new ArrayDataProvider([
                                                'allModels' => $items,
                                                'sort' => [
                                                    'attributes' => $searchAttributes,
                                                ],
                                                'pagination' => [
                                                    'pageSize' => 10,
                                                ],
                                            ]),
                                            'filterModel' => $searchModel,
                                            'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                            'columns' => array_merge(
                                                $searchColumns, [
                                                [
                                                    'class' => 'yii\grid\ActionColumn',
                                                    'header' => '',
                                                    'headerOptions' => ['style' => 'color:#337ab7; width:5%'],
													'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                                    'template' => $botones_accion,
                                                    'buttons' => [
                                                        'ordenTrabajo' => function ($url, $model, $key) {
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                                                [
                                                                'value'=> Url::to(['vehiculo/ordentrabajo', 'model' => base64_encode(json_encode($model)), 'permisos' => base64_encode(json_encode(Yii::$app->params['permisos'])), 'modulo' => 'planeacion']),
                                                                'id' => $key,
                                                                'class'=>'text-black',
                                                                'onclick' => "f($key)",
                                                                'data-toggle'=>'tooltip',
                                                                'data-placement'=>'bottom',
                                                                'data-html'=> 'true',
                                                                'title' => '<label>Ver Orden</label>', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },
														'ver' => function ($url, $model, $key) {
															$url = 'vehiculo/editarordenprogramacion';
															$icono = 'glyphicon glyphicon-eye-open';
															$title = '<label>Editar Orden <br/>'.$model['estado'].'</label>';
															$url = Url::toRoute([$url]);
															$params = [
																'model' => base64_encode(json_encode($model)),
																'url' => base64_encode($_SERVER['REQUEST_URI']),
																'modo' => 'consulta'
															];

															// Si el direccionamiento viene desde un boton del formulario de edicion de una ot
															if($_GET['modulo_origen'] != 'modulos'){
																if(Yii::$app->params['estado_planeacion'] == $model['id_estado'] || Yii::$app->params['estado_abierto'] == $model['id_estado']){
																	$url = ['listadordenestrabajo', 'modulo_origen' => 'programacion', 'id_solicitud_trabajo' => $model['id_orden_trabajo'], 'modo' => 'consulta'];
																	$icono = 'glyphicon glyphicon-eye-open';
																	$title = '<label>Editar Orden <br/>'.$model['estado'].'</label>';
																	$params = [];

																	$objetos = new FuncionesController();
																	$acceso_valido_programacion = $objetos->ValidarAccesoDirecto('planeacion', 1);
																	// echo "<pre>acceso_valido_programacion ";print_r($acceso_valido_programacion);
																	if($acceso_valido_programacion != 'S'){
																		$url = null;
																	}
																}

																if(Yii::$app->params['estado_ejecucion'] == $model['id_estado']){
																	$url = ['listadordenestrabajoejecucion', 'modulo_origen' => 'planeacion', 'id_solicitud_trabajo' => $model['id_orden_trabajo'], 'modo' => 'consulta'];
																	$icono = 'glyphicon glyphicon-eye-open';
																	$title = '<label>Registrar Orden <br/>'.$model['estado'].'</label>';
																	$params = [];

																	$objetos = new FuncionesController();
																	$acceso_valido_ejecucion = $objetos->ValidarAccesoDirecto('ejecucion', 1);
																	// echo "<pre>acceso_valido_ejecucion ";print_r($acceso_valido_ejecucion);
																	if($acceso_valido_ejecucion != 'S'){
																		$url = null;
																	}
																}
															}

															if($url){
																return
																Html::a('&nbsp<button style= "border:0; background:transparent"><span class="'.$icono.'" aria-hidden="true"></span></button>', 
																$url,
																[
																	'data-toggle'=> 'tooltip',
																	'id' => 'VIEW_OT-'.$model['id_orden_trabajo'],
																	'data-placement'=> 'bottom',
																	'data-html'=> 'true',
																	'title' => $title,
																	'data-model' => base64_encode(json_encode($model)),
																	'data-url' => base64_encode($_SERVER['REQUEST_URI']),
																	'class'=>'text-success',
																	'style' => 'border:0; background:transparent',
																	'data' => [
																		'method' => 'post',
																		'params' => $params,
																	],
																	'onclick' => "$('#loading').removeClass('hide')",
																]);
															}
                                                        },
														'edicionOrden' => function ($url, $model, $key) {
															$url = 'vehiculo/editarordenprogramacion';
															$icono = 'glyphicon glyphicon-pencil';
															$title = '<label>Editar Orden <br/>'.$model['estado'].'</label>';
															$url = Url::toRoute([$url]);
															$params = [
																'model' => base64_encode(json_encode($model)),
																'url' => base64_encode($_SERVER['REQUEST_URI']),
															];

															// Si el direccionamiento viene desde un boton del formulario de edicion de una ot
															if($_GET['modulo_origen'] != 'modulos'){
																if(Yii::$app->params['estado_planeacion'] == $model['id_estado'] || Yii::$app->params['estado_abierto'] == $model['id_estado']){
																	$url = ['listadordenestrabajo', 'modulo_origen' => 'programacion', 'id_solicitud_trabajo' => $model['id_orden_trabajo']];
																	$icono = 'glyphicon glyphicon-pencil';
																	$title = '<label>Editar Orden <br/>'.$model['estado'].'</label>';
																	$params = [];

																	$objetos = new FuncionesController();
																	$acceso_valido_programacion = $objetos->ValidarAccesoDirecto('planeacion', 3);
																	// echo "<pre>acceso_valido_programacion ";print_r($acceso_valido_programacion);
																	if($acceso_valido_programacion != 'S'){
																		$url = null;
																	}
																}

																if(Yii::$app->params['estado_ejecucion'] == $model['id_estado']){
																	$url = ['listadordenestrabajoejecucion', 'modulo_origen' => 'planeacion', 'id_solicitud_trabajo' => $model['id_orden_trabajo']];
																	$icono = 'glyphicon glyphicon-dashboard';
																	$title = '<label>Registrar Orden <br/>'.$model['estado'].'</label>';
																	$params = [];

																	$objetos = new FuncionesController();
																	$acceso_valido_ejecucion = $objetos->ValidarAccesoDirecto('ejecucion', 3);
																	// echo "<pre>acceso_valido_ejecucion ";print_r($acceso_valido_ejecucion);
																	if($acceso_valido_ejecucion != 'S'){
																		$url = null;
																	}
																}
															}

															if($url){
																return
																Html::a('&nbsp<button style= "border:0; background:transparent"><span class="'.$icono.'" aria-hidden="true"></span></button>', 
																$url,
																[
																	'data-toggle'=> 'tooltip',
																	'id' => 'OT-'.$model['id_orden_trabajo'],
																	'data-placement'=> 'bottom',
																	'data-html'=> 'true',
																	'title' => $title,
																	'data-model' => base64_encode(json_encode($model)),
																	'data-url' => base64_encode($_SERVER['REQUEST_URI']),
																	'class'=>'text-success',
																	'style' => 'border:0; background:transparent',
																	'data' => [
																		'method' => 'post',
																		'params' => $params,
																	],
																	'onclick' => "$('#loading').removeClass('hide')",
																]);
															}
                                                        },
                                                        'cambiarEstado' => function ($url, $model, $key) {
                                                            return
                                                            Html::button("<span class='glyphicon glyphicon-random'></span>",
                                                                [
                                                                'id' => $model['id_orden_trabajo'],
                                                                'class'=>'text-info',
                                                                'onclick' => "CambiarAll(this)",
                                                                'name' => $model['id_estado'],
																'data-toggle'=> 'tooltip',
																'data-placement'=> 'bottom',
																'data-html'=> 'true',
                                                                'title' => '<label>Cambiar Estado</label>', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },
														'agregarTarea' => function ($url, $model, $key) {
															$btn = Html::a('<button style= "border:0; background:transparent"><span class="glyphicon glyphicon-file text-primary" aria-hidden="true"></span></button>', 
															Url::toRoute([
																'vehiculo/creartareaplaneacion', 
																// 'id_parte' => $model['id_parte'], 
																// 'nombre' => $model['nombre'],
															]),
															[
																// 'target' => '_blank', 
																'data-toggle'=> 'tooltip',
																'data-placement'=> 'bottom',
																'data-html'=> 'true',
																'title' => '<label>Agregar Tarea a la Orden</label>',
																'class'=>'text-primary',
																'style' => 'border:0; background:transparent',
																// 'onclick' => "EditarOT(this)",
																'data' => [
																	'method' => 'post',
																	'params' => [
																		'model' => json_encode($model),
																		'url' => base64_encode($_SERVER['REQUEST_URI']),
                                                                        'proceso' => Yii::$app->params['proceso'],
																	],
																],
																'onclick' => "$('#loading').removeClass('hide')",
															]);

                                                            $btn = base64_encode($btn);

															if(Yii::$app->params['estado_programacion'] == $model['id_estado']){
																$objetos = new FuncionesController();
																$acceso_valido_programacion = $objetos->ValidarAccesoDirecto('programacion', 16);
																// echo "<pre>acceso_valido_programacion ";print_r($acceso_valido_programacion);
																if($acceso_valido_programacion != 'S'){
																	$btn = null;
																}
															}

															if(Yii::$app->params['estado_ejecucion'] == $model['id_estado']){
																$objetos = new FuncionesController();
																$acceso_valido_ejecucion = $objetos->ValidarAccesoDirecto('ejecucion', 16);
																// echo "<pre>acceso_valido_ejecucion ";print_r($acceso_valido_ejecucion);
																if($acceso_valido_ejecucion != 'S'){
																	$btn = null;
																}
															}

															if($btn){
																return
																Html::button("<span class='glyphicon glyphicon-file text-primary'></span>",
																	[
																	'id' => $model['id_orden_trabajo'],
																	'class'=>'text-primary',
																	'onclick' => "AgregarTarea(this, '$btn')",
																	'data-toggle'=> 'tooltip',
																	'data-html'=> 'true',
																	'data-model'=> json_encode($model),
																	'data-url'=> base64_encode($_SERVER['REQUEST_URI']),
																	'data-proceso' => Yii::$app->params['proceso'],
																	'data-placement'=> 'bottom',
																	'title' => '<label>AGREGAR TAREA A LA ORDEN</label>', 
																	'style' => 'border:0; background:transparent',
																]);
															}
                                                        },
														'ordenCompra' => function ($url, $model, $key) {
															// echo "<pre>";print_r($model);
															$key = "10$key";
															return Html::button('<span class="glyphicon glyphicon-usd" aria-hidden="true"></span>',
																[
																'value'=> Url::to(['vehiculo/ordencompra', 'model' => base64_encode(json_encode($model)), 'permisos' => base64_encode(json_encode(Yii::$app->params['permisos'])), 'modulo' => 'planeacion']),
																'id' => $key,
																'class'=>'text-black',
																'onclick' => "f($key)",
																'data-toggle'=>'tooltip',
																'data-placement'=>'bottom',
																'data-html'=> 'true',
																'title' => '<label>Ver Orden Compra</label>',
																'style' => 'border:0; background:transparent',
															]);
                                                        },
                                                    ],
                                                ],
                                                $CheckboxColumn,
                                            ]),
                                            'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                            // 'pjax' => true,
                                            'panel' => [
                                                'beforeOptions' => ['class'=>'kv-panel-before'],
                                                'footer' => true,
                                                'heading' => false,
                                            ],
                                            'toolbar' =>  [
                                                $content,
                                                // '{toggleData}',
                                                '{export}',
                                            ],
                                            'panelBeforeTemplate' => '
                                                <div class="pull-left" style="padding-top: 10px">
                                                    {summary}    
                                                 </div>
                                                 <div class="pull-right">
                                                     <div class="btn-toolbar kv-grid-toolbar" role="toolbar">
                                                         {toolbar}
                                                     </div>    
                                                 </div>
                                                 {before}
                                                 <div class="clearfix"></div>',
                                            'panelTemplate' => '{panelBefore}{items}{pager}',
                                            'exportContainer' => ['class' => 'btn-group-sm'],
                                            'exportConfig' => [
                                                GridView::HTML => ['label' => 'HTML', 'filename' => $nombre_archivo],
                                                GridView::TEXT  => ['label' => 'Text', 'filename' => $nombre_archivo],
                                                GridView::EXCEL => ['label' => 'Excel','filename' => $nombre_archivo
                                                ],
                                                // GridView::PDF => ['label' => 'PDF'],
                                            ],
                                            'export' => [
                                                'showConfirmAlert' => false,
                                                'label' => 'Exportar',
                                                'fontAwesome' => false
                                            ],
                                            'condensed' => true,
                                            'bordered' => true,
                                            'striped' => true,
                                            'responsive'=>true,
                                            // 'floatHeader'=>true,
                                            'persistResize' => false,
                                            'responsiveWrap' => false,
                                        ]);
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="id_ordenes" name="id_ordenes">
<script type="text/javascript">
	var titulo = '<label>PLANEACIÓN ORDENES TRABAJO</label>';
	const modulo_origen = '<?=$_GET['modulo_origen']?>';
	const modo = '<?=$_GET['modo']?>';
    $(document).ready(function(){
		$('[data-toggle="tooltip"]').tooltip();

		if(modulo_origen == 'planeacion' || modulo_origen == 'modulos'){
			if(modo == 'consulta'){
				var link = $('#VIEW_OT-<?= $_GET['id_solicitud_trabajo']?>');
			}else{
				var link = $('#OT-<?= $_GET['id_solicitud_trabajo']?>');
			}

			if (link.length) {
				console.log('link ', link.attr('href'));
				var form = $('<form>', {
					'method': 'POST',
					'action': link.attr('href')
				});

				var params = link.data('params');

				$.each(params, function (key, value) {
					form.append($('<input>', {
						type: 'hidden',
						name: key,
						value: value
					}));
				});

				// CSRF TOKEN (OBLIGATORIO EN YII2)
				form.append($('<input>', {
					type: 'hidden',
					name: yii.getCsrfParam(),
					value: yii.getCsrfToken()
				}));

				$('body').append(form);
				form.submit();
			}
		}
	});

    function AgregarTarea(obj, btn){ 
        // Decodificar cadena javascript
        var decodedString = Base64.decode(btn);
        $('#btn_nueva_tarea').html('<h1>'+decodedString+'</h1><label class="text-primary">NUEVA TAREA</label>');
        var params = {};
        params['id_orden_trabajo'] = $(obj).attr('id');
        params['url'] = $(obj).attr('data-url');
        params['proceso'] = '<?=$proceso?>';
        // console.log('params', params);
        $("#btn_agregar_tarea").attr('data-params', JSON.stringify(params));

        $("#NuevaTareaOT").modal('show');
		$('[data-toggle="tooltip"]').tooltip();
    }

	function CambiarAll(obj){// console.log(obj);
		if(obj){
			lista_aprobar = obj.id;
			$("#id_estado").val(obj.name).trigger('change.select2');
		}else{
			var data = [];
			var lista_aprobar = '';
			$("#sinAprobar table tbody input:checkbox:checked").each(function (index) {
				lista_aprobar+= $(this).attr('id').replace('chk_','')+',';
			});

			if(lista_aprobar == ''){
				data['success'] = 0;
				data['msg'] = 'Debe elegir por lo menos una Orden';
				lanzaRespuesta(titulo, data);
				return false;
			}
		}

		$("#listaOrdenes").html('<label><h5> LISTA DE ORDENES PARA CAMBIO ESTADO: <b>'+lista_aprobar+'</b></h5></label>');
		$("#id_ordenes").val(lista_aprobar);
		$("#cambioEstado").modal('show');
	}
	
	function fcambioEstado(){
		$('#guardarEstado').button('loading');

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcambioestadorden'?>',
			type: 'post',
			dataType: "json",
			data: {'ordenes' : $("#id_ordenes").val(), 'id_estado': $("#id_estado").val()},
			success: function (data) {
				lanzaRespuesta(titulo, data);
				$('#cambioEstado').modal('hide');
				if(data.success == 1){
					$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');  
				}
			}
		});
	}	

	function PlanearAll(obj){
		$('#loading').removeClass('hide');

		//Verificar cuantos registros estan marcados.
		var marcados = 0;
		var lista_ordenes = [];
		if(!obj){
			$("#sinAprobar table tbody input:checkbox:checked").each(function (index) {
				marcados++;
				id = $(this).attr('id').replace('chk_','');
				lista_ordenes[lista_ordenes.length] = $(this).attr('id').replace('chk_','')
			});
		}

		var data = [];
        if(marcados == 0){
            data['success'] = 0;
            data['msg'] = '<label>Debe elegir por lo menos una Orden</label>';
			$('#loading').addClass('hide');
            lanzaRespuesta(titulo, data);
            return false;
        }

		//Cuando se realiza planeacion individual
		if(obj || marcados == 1){		
			var redirect = '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Feditarordenplaneacion'?>';
			$.redirectPost(redirect, {model: $("a#OT-"+id).attr("data-model"), url: $("a#OT-"+id).attr("data-url")});
		}else{
			var redirect = '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Feditarordenplaneacionmasiva'?>';
			$.redirectPost(redirect, {lista_ordenes: lista_ordenes, url: $("a#OT-"+id).attr("data-url")});
		}
	}
	
	// jquery extend function
	$.extend(
	{
		redirectPost: function(location, args)
		{
			var form = $('<form></form>');
			form.attr("method", "post");
			form.attr("action", location);

			$.each( args, function( key, value ) {
				var field = $('<input></input>');

				field.attr("type", "hidden");
				field.attr("name", key);
				field.attr("value", value);

				form.append(field);
			});
			$(form).appendTo('body').submit();
		}
	});
</script>