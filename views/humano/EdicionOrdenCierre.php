<?php
// header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1 
// header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

/* @var $this yii\web\View */
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\bootstrap\Modal;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use yii\widgets\MaskedInput;
// use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\helpers\Url;


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista CreacionTarea-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;
// echo $proceso;die;

if(isset($permisos[3])){
    $botones_accion.='{edicionOrden}';
}

if(isset($permisos[16])){
    $botones_accion.='{agregarTarea}';
}

$vervalvarproyectada = isset($permisos[68])?'SI':'NO';
// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r($data_ot);die;
// echo "<pre>";print_r(Yii::$app->params['etapas_sistema']);die;
// $datos = base64_decode($datos);
// echo "<pre>";print_r(base64_decode($url));die;
?>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
    }

    label{
        height: auto !important;
    }

	#tareas_orden{
		overflow-y: auto;
		max-height: 400px;
		overflow-x: hidden;
	}

    .divTareas{
        vertical-align: top;
        padding: 5px;
        -webkit-box-shadow:inset 0 0 1px 0 #CE0C22;
        box-shadow:inset 0 0 1px 0 #CE0C22;
		min-height: 350px;
    }

	.estiloTitulo{
		text-decoration: underline;
		
	}
	
	hr.separador {
	  border: 1px solid #CE0C22;
	  border-radius: 5px;
	}

	.nav-tabs > li > a {
		margin-right: 2px !important;
		line-height: 1.42857143 !important;
		border: 1px solid #ddd !important;
		border-radius: 4px 4px 0 0 !important;
	}

	.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
		color: #fff !important;
		cursor: default;
		background-color: #5BC0DE !important;
		border: 1px solid #ddd !important;;
		border-bottom-color: transparent;
	}

	#InformacionOrden span.asterisco_oblig{
		float: right !important;
		right: 0px !important;
		top: 33px !important;
	}

	#arbol_busqueda_tarea{
		overflow: scroll;
		overflow-x: auto;
		overflow-y: hidden;
	}
</style>
<?php
	// echo "<pre>";print_r($datos);die;
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();

    Modal::begin([
        'header'=>'<h4><label>Agregar Tarea Orden Trabajo</label></h4>',
        'footer'=>'',
        'id'=>'NuevaTareaOT',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
        ?><center>
            <table width="50%" class="text-center">
                <tr>
                    <td>
						<?=Html::a('<h1><button style= "border:0; background:transparent"><span class="glyphicon glyphicon-file text-primary" aria-hidden="true"></span></button></h1><label>NUEVA TAREA</label>', 
							Url::toRoute([
								'humano/creartareacierrerrhh', 
								// 'id_parte' => $model['id_parte'], 
								// 'nombre' => $model['nombre'],
							]),
							[
								// 'target' => '_blank', 
								'data-toggle'=> 'tooltip',
								'data-placement'=> 'bottom',
								'data-html'=> 'true',
								'title' => '<label>AGREGAR TAREA A LA ORDEN</label>',
								'class'=>'text-primary',
								'style' => 'border:0; background:transparent',
								// 'onclick' => "EditarOT(this)",
								'data' => [
									'method' => 'post',
									'params' => [
										'model' => json_encode($datos),
										'url' => base64_encode($_SERVER['REQUEST_URI']),
							            'proceso' => $proceso,
									],
								],
								'onclick' => "$('#loading').removeClass('hide')",
							]);
						?>
                    </td>
                    <td>
                        <?=Html::a('<h1><button style= "border:0; background:transparent"><span class="glyphicon glyphicon-th-list text-success" aria-hidden="true"></span></button></h1><label>LISTA TAREAS</label>', 
                        Url::toRoute([
                            'humano/formulariocreacionsoltarrrhh', 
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
                                	'model' => base64_encode(json_encode($datos)),
                                    'id_orden_trabajo' => $datos['id_orden_trabajo'],
                                    'url' => base64_encode($_SERVER['REQUEST_URI']),
                                    'proceso' => $proceso,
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
?>
<div class = "container" id="container_panel">
    <div class="container">
		<?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
				<?php
				if (strpos(base64_decode($url), 'listadordenestrabajocerrada') === false) {
					$modulo = $modulo;
					$modulo_ot_cerrada = 'N';
				}else{
					// Si se carga formulario desde el modulo OT CERRADA
					$modulo = str_replace('Cierre OT', 'Edición ot cerrada', $modulo);
					$modulo_ot_cerrada = 'S';
				}
				?>
				<div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
 
				<?php $form = ActiveForm::begin([
					'options'=>['id' => 'form', 'enctype'=>'multipart/form-data', 'action' => 'humano%2Feditarordenplaneacionrrhh', 'method' => 'post'] // important
				]); ?>
					<input type="hidden" id="model" name="model" value = "<?=$data_ot?>">
					<input type="hidden" id="url" name="url" value = "<?=$url?>">
					<input type="hidden" id="permisos" name="permisos" value = "<?=base64_encode(json_encode($permisos))?>">
					<input type="hidden" id="id_tarea" name="id_tarea" value = "<?=$id_tarea?>">
					<input type="hidden" id="id_tarea_politica" name="id_tarea_politica" value = "<?=$id_tarea_politica?>">

					<div class="panel-body">
						<?php 
							if(!isset($novedad)){
								echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Listado ordenes cierre</label>', base64_decode($url), ['class' => 'btn btn-xs btn-default', 'data-html'=> 'true','data-toggle'=>'tooltip','data-placement'=>'bottom','title' => '<label>Ver listado ordenes</label>']);
							}

							echo '&nbsp';
							$key = 1;
							echo Html::button('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> <label>Ver orden</label>',
								[
								'value'=> Url::to(['humano/ordentrabajorrhh', 'model' => base64_encode(json_encode($datos)), 'modulo' => 'cierre']),
								'id' => $key,
								// 'class'=>'text-black',
								'class' => 'btn btn-xs btn-default',
								'onclick' => "f($key)",
								'data-toggle'=>'tooltip',
								'data-html'=> 'true',
								'data-placement'=>'bottom',
								'title' => '<label>VER ORDEN</label>', 
								// 'style' => 'border:0; background:transparent',
							]);

							if(isset($permisos[16]) && $data_ultimoestado_ot['id_estado'] != Yii::$app->params['estado_cierre']){
								echo '&nbsp';
							    echo Html::button("<span class='glyphicon glyphicon-file text-primary'></span> <label class='text-primary'>Agregar Tarea</label>",
							        [
							        'id' => $datos['id_orden_trabajo'],
							        'class'=>'btn btn-xs btn-default',
							        'onclick' => "AgregarTarea()",
							        'data-toggle'=> 'tooltip',
							        'data-html'=> 'true',
							        'data-placement'=> 'bottom',
							        'title' => '<label>AGREGAR TAREA A LA ORDEN</label>', 
							        // 'style' => 'border:0; background:transparent',
							    ]);
							}

							if(strpos(base64_decode($url), 'listadordenestrabajocerrada') !== false && isset($permisos[30])) {
								echo '&nbsp';
								echo Html::button('<span class="glyphicon glyphicon-floppy-saved text-danger" aria-hidden="true"></span> <label class="text-danger">Cierre definitivo</label>',
									[
									'value'=> Url::to(['']),
									// 'class'=>'text-black',
									'class' => 'btn btn-xs btn-default',
									'onclick' => "cierredefinitivo()",
									'data-toggle'=>'tooltip',
									'data-html'=> 'true',
									'data-placement'=>'bottom',
									'title' => '<label>Cerrar Definitivamente</label>', 
									// 'style' => 'border:0; background:transparent',
								]);
							}else{
								if(strpos(base64_decode($url), 'listadordenestrabajocerrada') !== false && !isset($permisos[30])) {
									echo '&nbsp';
									echo Html::button(' <label class="text-default">Orden Cerrada Definitivamente</label>',
										[
										// 'class'=>'text-black',
										'class' => 'btn btn-xs btn-danger',
										'data-toggle'=>'tooltip',
										'data-html'=> 'true',
										'data-placement'=>'bottom',
										'title' => '<label>Esta Orden no se puede modificar</label>', 
										// 'style' => 'border:0; background:transparent',
									]);
								}
							}
						?>
						<br><br>

						<div><label id="listaOrdenescierre"><h5>ORDEN DE TRABAJO #<b><?=$datos['id_orden_trabajo']?></b></h5></label></div>
						<div class="row clearfix"><br></div>
						<div class="col-md-4 col-xs-12 divTareas">
							<div id = "InformacionTareas" name = "InformacionTareas" class="row">
								<?php
									echo Yii::$app->controller->renderPartial('TareasOrden', array(
										'id_orden_trabajo' => $datos['id_orden_trabajo'],
										'proceso' => $proceso,
										'permisos' => $permisos,
										'array_estado' => $array_estado,
										'model' => $data_ot,
										// 'id_estado_ot' => $datos['id_estado'],
										'id_estado_ot' => $data_ultimoestado_ot['id_estado'],
										'array_motivo_descarte' => $array_motivo_descarte,
										'url_listado' => $url,
									), false);
								?>
							</div>
							<div class="row clearfix"></div>
							<div id = "InformacionTaxonomia" name = "InformacionTaxonomia" class="row">
								<div class="col-md-12">
									<div class="col-md-12 col-xs-12 label-info text-center">
										<label class="">taxonomía tarea seleccionada</label>
										<span class="glyphicon glyphicon-question-sign text-default" data-container="body" data-toggle="popover" data-placement="top" data-html="true" data-trigger="hover" data-content="<label><br/>Se crea en caraterización tareas</label>" data-original-title="<label>Árbol tareas</label>" title=""></span>
									</div>
									<div class="col-md-12 clearfix"></div>
									<div class="col-md-12">
										<?=\yiidreamteam\jstree\JsTree::widget([
											'containerOptions' => [
												'class' => 'data-tree',
												'id' => 'arbol_busqueda_tarea',
												'style' => 'font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important',
											],
											'jsOptions' => [
												'core' => [
													'multiple' => false,
													'data' => [
														'url' => Yii::$app->request->baseUrl.'/index.php?r=humano%2Ftaxonomia_tarearrhh&id_orden_trabajo=0&tar_pol='.$id_tarea_politica,
														"dataType" => "json", // needed only if you do not supply JSON headers
													],
													// 'data' => $data,
													'themes' => [
														// "theme" => "default",
														'dots' => true,
														'icons' => true,
													],
													"check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
												],
												 "state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
												"plugins" => ["state", "search", "json_data"],
											]
										]);
										?>
									</div>
								</div>
							</div>
						</div>
						
						<div id = "Body" name = "Body" class="col-md-8 col-xs-12 divTareas">
							<div class="col-md-12 col-xs-12 label label-default">
								<h6 class="text-center"><label>RECURSOS ASOCIADOS A LA TAREA</label></h6>
							</div>
							<div id = "InformacionTarea" name = "InformacionTarea" class="row">
								<?php
									echo Yii::$app->controller->renderPartial('InformacionTarea', array(
										'proceso' => $proceso,
										'idtarea' => $id_tarea,
										'array_activos' => $informaciontarea['array_activos'],
										'array_tarea' => $informaciontarea['array_tarea'],
										'permisos' => $permisos,
									), false);
								?>
							</div>

							<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
							<!-- Nav tabs -->	
							<ul class="nav nav-tabs">
								<li class="active"><a href="#empleados" data-toggle="tab"><label>Empleados</label></a></li>
								<li><a href="#partes" data-toggle="tab"><label>Partes</label></a></li>
								<li><a href="#herramientas" data-toggle="tab"><label>Herramientas</label></a></li>
								<li><a href="#infocomplementaria" data-toggle="tab"><label>Información Complementaria</label></a></li>
								<li><a href="#evidencias" data-toggle="tab"><label>Evidencias</label></a></li>
								<li><a href="#informacionMonitoreo" data-toggle="tab" class="informacionMonitoreo hide"><label>Monitoreo Condición</label></a></li>
								<?php if(isset($permisos[62])){?>
									<li><a href="#costos" data-toggle="tab"><label>Costos</label></a></li>
								<?php }?>
								<?php if(isset($permisos[63])){?>
									<li><a href="#auditoria" data-toggle="tab"><label>Auditoria</label></a></li>
								<?php }?>
							</ul>
							<!-- Tab panes -->
							<div class="tab-content">
								<div class="tab-pane active" id="empleados">
									<div id = "InformacionEmpleados" name = "InformacionEmpleados" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('InformacionEmpleado', array(
												'idtarea' => $datos['idtarea'],
												'array_empleados' => $array_empleados['array_empleados'],
												'proceso' => $proceso,
											), false);
										?>
									</div>
									<div id = "AgregarEmpleados" name = "AgregarEmpleados" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('AgregarEmpleados', array(
												'idtarea' => $datos['idtarea'],
												'lista_empleados' => $lista_empleados,
												'tiempo_caracterizacion' => $informaciontarea['array_tarea'][$id_tarea]['tiempo_caracterizacion'],
											), false);
										?>
									</div>
								</div>

								<div class="tab-pane" id="partes">
									<div id = "InformacionPartes" name = "InformacionPartes" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('InformacionPartes', array(
												'idtarea' => $id_tarea,
												'array_partes' => isset($array_partes['array_partes'])?$array_partes['array_partes']:[],
												'proceso' => $proceso,
											), true);
										?>
									</div>
									<div id = "AgregarPartes" name = "AgregarPartes" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('AgregarPartes', array(
												'idtarea' => $datos['idtarea'],
												'lista_partes' => $lista_partes,
											), false);
										?>
									</div>
								</div>

								<div class="tab-pane" id="herramientas">
									<div id = "InformacionHerramientas" name = "InformacionHerramientas" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('InformacionHerramientas', array(
												'idtarea' => $id_tarea,
												'array_herramientas' => $array_herramientas['array_herramientas'],
												'proceso' => $proceso,
											), false);
										?>
									</div>
									<div id = "AgregarHerramientas" name = "AgregarHerramientas" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('AgregarHerramientas', array(
												'idtarea' => $datos['idtarea'],
												'lista_herramientas' => $lista_herramientas,
											), false);
										?>
									</div>
								</div>

								<div class="tab-pane" id="infocomplementaria">
									<div id = "InformacionComplementaria" name = "InformacionComplementaria" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('AgregarComplementaria', array(
												'idtarea' => $id_tarea,
												'array_complementaria' => $array_complementaria['array_complementaria'],
												'array_data_tarea' => $array_complementaria['array_data_tarea'],
												'array_data_reporte_novedades' => $array_data_reporte_novedades,
												'proceso' => $proceso,
												'permisos' => $permisos,
											), false);
										?>
									</div>
								</div>
								
								<div class="tab-pane" id="evidencias">
									<div id = "InformacionEvidencias" name = "InformacionEvidencias" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('InformacionEvidencias', array(
												'idtarea' => $id_tarea,
												'array_evidencias' => $array_evidencias['array_evidencias'],
												'proceso' => $proceso,
												'permisos' => $permisos,
											), false);
										?>
									</div>
								</div>

								<div class="tab-pane" id="informacionMonitoreo" id="informacionMonitoreo" class="informacionMonitoreo hide">
									<div id = "AgregarMonitoreo" name = "AgregarMonitoreo" class="row"></div>
								</div>

								<?php if(isset($permisos[62])){?>
									<div class="tab-pane" id="costos">
										<div id = "InformacionCostosOtTar" name = "InformacionCostosOtTar" class="row">
											<center><img id="" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
										</div>
									</div>
								<?php }?>

								<?php if(isset($permisos[63])){?>
									<div class="tab-pane" id="auditoria">
										<div id = "InformacionAuditoria" name = "InformacionAuditoria" class="row">
											<?php
												echo Yii::$app->controller->renderPartial('AgregarAuditoria', array(
													'idtarea' => $id_tarea,
													'array_info_auditoria' => $array_info_auditoria,
													'proceso' => $proceso,
												), true);
											?>
										</div>
									</div>
								<?php }?>

								<div id = "errormonitoreocondicion" class="col-md-12 col-xs-12 clearfix text-right hide"><br/>
									<div class="alert alert-warning" role="alert"><label><b>Advertencia!</b> <em>No hay unidad medida para el monitoreo de condición</em></label></div>
								</div>
							</div>

							<!-- Este boton por tema de funcionalidad puede ser alterado en el archivo AgregarComplementaria.php-->
							<div id = "divBtnTarea" class="modal-footer"></div>
						</div>

						<div class="clearfix"></div>
						<div class="col-md-12 col-xs-12 clearfix"><!--hr class= "separador"--><br/></div>
						<div class="col-md-12 col-xs-12 label label-default">
							<h6 class="text-center"><label>RECURSOS ADICIONALES A LA ORDEN DE TRABAJO QUE NO ESTAN INCLUIDAS EN SUS TAREAS</label></h6>
						</div>

						<div class="col-md-12 col-xs-12 clearfix"><br></div>

						<?php if($proceso == 'planeacion' || $proceso == 'cierre' || $proceso == 'ejecucion'){?>
							<div id = "InformacionOrden" name = "InformacionOrden" class="row">
								<div class = "col-md-3 col-xs-12">
									<label>Fecha Inicio</label>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<br/>
									<?=DateTimePicker::widget([
											'id' => 'fecha_inicio_ot',
											'name' => 'fecha_inicio_ot',
											'value' => $data_ultimoestado_ot['fecha_inicio'],
											// 'removeButton' => false,
											// 'pickerButton' => false,
											// 'pickerButton' => ['icon' => 'time'],
											'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
											'options' => ['placeholder' => 'Seleccione ...'],
											'pluginOptions' => [
												'autoclose' => true,
												'format' => 'yyyy-mm-dd hh:ii',
												'autoWidget' => true,
												'todayHighlight' => true,
											],
											'pluginEvents' => [
											   "show" => "function(e) {

												}"
											]
										]);
									?>
								</div>

								<div class = "col-md-3 col-xs-12">
									<label>Fecha Fin</label>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<br/>
									<?=DateTimePicker::widget([
											'id' => 'fecha_final_ot',
											'name' => 'fecha_final_ot',
											'value' => $data_ultimoestado_ot['fecha_fin'],
											// 'removeButton' => false,
											// 'pickerButton' => false,
											// 'pickerButton' => ['icon' => 'time'],
											'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
											'options' => ['placeholder' => 'Seleccione ...'],
											'pluginOptions' => [
												'autoclose' => true,
												'format' => 'yyyy-mm-dd hh:ii',
												'autoWidget' => true,
												'todayHighlight' => true,
											],
											'pluginEvents' => [
											   "show" => "function(e) {

												}"
											]
										]);
									?>
								</div>

								<div class = "col-md-3 col-xs-12">
									<label>Activo</label><br/>
									<label class="form-control text-center"><?=$datos['activo']?></label>
								</div>

								<div class = "col-md-2 col-xs-12">
									<?php
										if($data_ultimoestado_ot['id_variable_control']){
											$id_variable_ot = $data_ultimoestado_ot['id_variable_control'];
											$nom_variable_ot = $array_variable_control[$data_ultimoestado_ot['id_variable_control']];
											$val_variable_ot = $data_ultimoestado_ot['valor_variable_control'];
										}else{
											if(($informaciontarea['array_activos'])){
												foreach($informaciontarea['array_activos'] AS $vehi){
													foreach($vehi['variables_control'] AS $datavar){
														if($datavar['num_variable'] == 1){
															$id_variable_ot = $datavar['id_variable'];
															$nom_variable_ot = $datavar['nombre_variable'];
															$val_variable_ot = $datavar['valor_var'];
														}
													}
												}
											}
										}
									?>
									<label id = "var_ctrl" name = "var_ctrl-<?=$id_variable_ot?>"><?=$nom_variable_ot?></label>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<br/>
									<?php
										$valor_variable_ot = !empty($data_ultimoestado_ot['valor_variable_control'])?$data_ultimoestado_ot['valor_variable_control']:$datos['valor_variable'];
										echo MaskedInput::widget([
											'name' => 'valor_variable_ot',
											'id' => 'valor_variable_ot',
											'options' => ['data-id' => 'valor_variable_ot', 'class' => 'form-control'],
											'clientOptions' => [
												'placeholder' => '',
												'alias' =>  'decimal',
												'groupSeparator' => ',',
												'autoGroup' => true,
											],
										]);
									?>
								</div>
							</div>

							<div class="col-md-12 col-xs-12 clearfix"><br></div>
						<? }?>

						<!-- Nav tabs -->	
						<ul class="nav nav-tabs">
							<li class="active"><a href="#empleadosot" data-toggle="tab"><label>Empleados</label></a></li>
							<?php if(isset($permisos[67])){?>
								<li><a href="#partesot" data-toggle="tab"><label>Partes</label></a></li>
							<?php }?>
							<li><a href="#herramientasot" data-toggle="tab"><label>Herramientas</label></a></li>
							<li><a href="#infocomplementariaot" data-toggle="tab"><label>Información Complementaria</label></a></li>
							<li><a href="#evidenciasot" data-toggle="tab"><label>Evidencias</label></a></li>
							<?php if(isset($permisos[62])){?>
								<li><a href="#costosot" data-toggle="tab"><label>Costos</label></a></li>
							<?php }?>
							<?php if(isset($permisos[63])){?>
								<li><a href="#auditoriaot" data-toggle="tab"><label>Auditoria</label></a></li>
							<?php }?>
						</ul>
						<!-- Tab panes -->
						<div class="tab-content">
							<div class="tab-pane active" id="empleadosot">
								<div id = "InformacionEmpleadosOt" name = "InformacionEmpleadosOt" class="row"></div>
								<div id = "AgregarEmpleadosOt" name = "AgregarEmpleadosOt" class="row">
									<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
									<?php
										// echo Yii::$app->controller->renderPartial('AgregarEmpleadosOt', array(
											// 'lista_empleados' => $lista_general_empleados,
										// ));
									?>
								</div>
							</div>
							<?php if(isset($permisos[67])){?>
								<div class="tab-pane" id="partesot">
									<div id = "InformacionPartesOt" name = "InformacionPartesOt" class="row"></div>
									<div id = "AgregarPartesOt" name = "AgregarPartesOt" class="row">
										<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
										<?php
											// echo Yii::$app->controller->renderPartial('AgregarPartesOt', array(
												// 'lista_partes' => $lista_general_partes,
											// ), false);
										?>
									</div>
								</div>
							<?php }?>
							<div class="tab-pane" id="herramientasot">
								<div id = "InformacionHerramientasOt" name = "InformacionHerramientasOt" class="row"></div>
								<div id = "AgregarHerramientasOt" name = "AgregarHerramientasOt" class="row">
									<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
									<?php
										// echo Yii::$app->controller->renderPartial('AgregarHerramientasOt', array(
											// 'lista_herramientas' => $lista_general_herramientas,
										// ), false);
									?>
								</div>
							</div>
							<div class="tab-pane" id="infocomplementariaot">
								<div id = "InformacionComplementariaOt" name = "InformacionComplementariaOt" class="row"></div>
							</div>
							<div class="tab-pane" id="evidenciasot">
								<div id = "InformacionEvidenciasOt" name = "InformacionEvidenciasOt" class="row"></div>
							</div>
							<?php if(isset($permisos[62])){?>
								<div class="tab-pane" id="costosot">
									<div id = "InformacionCostosOt" name = "InformacionCostosOt" class="row">
										<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
									</div>
								</div>
							<?php }?>
							<?php if(isset($permisos[63])){?>
								<div class="tab-pane" id="auditoriaot">
									<div id = "InformacionAuditoriaOt" name = "InformacionAuditoriaOt" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('AgregarAuditoriaOt', array(
												'array_info_auditoria' => $array_info_auditoria_ot,
											), true);
										?>
									</div>
								</div>
							<?php }?>
						</div>
					</div>
				<?php ActiveForm::end(); ?>
				<?php if(isset($permisos[61]) || strpos(base64_decode($url), 'listadordenestrabajocerrada') !== false){?>
					<div id = "divBtnOT" class="modal-footer"></div>
				<?php } ?>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	var titulo = '<label>EDICIÓN CIERRE ORDEN DE TRABAJO</label>';
	var proceso = '<?=$proceso?>';
	var id_orden_trabajo = <?=$datos['id_orden_trabajo']?>;
	var array_estado = <?php echo json_encode($array_estado, JSON_FORCE_OBJECT)?>;
	var lista_partes = <?php echo json_encode($lista_partes, JSON_FORCE_OBJECT)?>;
	var lista_empleados = <?php echo json_encode($lista_empleados, JSON_FORCE_OBJECT)?>;
	var lista_herramientas = <?php echo json_encode($lista_herramientas, JSON_FORCE_OBJECT)?>;
	var permisos = <?php echo json_encode($permisos, JSON_FORCE_OBJECT)?>;
	var data_usuario_cierre = <?php echo json_encode($data_usuario_cierre, JSON_FORCE_OBJECT)?>;
	var cant_items_ot = 0;
	$(function() {
		$('input[name=radioTarea]').click(function() {
			obj = $(this).prop("id");
			$(this).prop("checked", true);
			var tar_pol = $(this).attr("data-tpolitica");
			var idtarea = obj.split('radioTarea')[1];
			$('#loading').removeClass('hide');
			setTimeout(function(){ $("#loading").removeClass("hide") }, 30);
			
			$("#id_tarea").val(idtarea);
			$("#id_tarea_politica").val(tar_pol);
			$("#form").submit();
		});

		// Consultar y pintar taxonomia tarea seleccionada en el arbol
		$('#arbol_busqueda_tarea').bind('select_node.jstree', function (e, data) {
			id_nodo_taxonomia = data.selected;
			text_nodo_taxonomia = data.node.text;
		});

		// $('#valor_variable_ot').val(<?=$datos['valor_variable']?>);
		$('#valor_variable_ot').val('<?=$val_variable_ot?>');
	});

	function calculo_valor_limite_varctrl_menor(){
		// console.log('data_valores_variables_ctrl ', data_valores_variables_ctrl)
		var dif_dias =  diasEntreFechas(data_valores_variables_ctrl.fecha_inferior, $('#fecha_inicio_tarea').val());
		valor_limite_varctrl_menor = dif_dias * data_valores_variables_ctrl.iedKms + parseFloat(data_valores_variables_ctrl.ValorActu);

		console.log('fecha_inferior ', data_valores_variables_ctrl.fecha_inferior);
		console.log('fecha_inicio_tarea ', $('#fecha_inicio_tarea').val());	
		console.log('dif_dias ', dif_dias);			
		console.log('ied ', data_valores_variables_ctrl.iedKms)
		console.log('valor_variable ', data_valores_variables_ctrl.ValorActu);
		console.log('valor_limite_varctrl_menor ',valor_limite_varctrl_menor);
	}

	// Elegir la primera tarea y su taxonomia al terminar de cargar la pagina
	window.onload = function() {
		idtarea = <?=isset($id_tarea)?$id_tarea:-1?>;
		tar_pol = <?=isset($id_tarea_politica)?$id_tarea_politica:-1?>;
		$('#radioTarea'+idtarea).prop("checked", true);
		
		$("#loading").addClass("hide");

		// Calcular valor minino de la variable control aceptada según la fecha dada
		calculo_valor_limite_varctrl_menor();

		// CargarAllData(tar_pol, idtarea);

		// // Ésta información se cargará en la vista InformacionTaxonomia
		// ConsultaTaxonomiaTarea(id_orden_trabajo, tar_pol);

		// // Filtrar solo los cargos de la tarea seleccionada
		// ListaInformacionEmpleado(tar_pol);

		// // Filtrar solo las partes de la tarea seleccionada
		// ListaInformacionParte(tar_pol);

		// // Filtrar solo las herramienras de la tarea seleccionada
		// ListaInformacionHerramientas(tar_pol);

		// Ésta información se cargará en la vista InformacionMonitoreo
		CargaInformacionMonitoreo(idtarea, tar_pol);

		// Ésta información se cargará en la vista informacionEmpleado ot
		CargaInformacionEmpleadoOt(id_orden_trabajo);

		// Ésta información se cargará en la vista informacionPartes Ot
		CargaInformacionPartesOt(id_orden_trabajo);

		// Ésta información se cargará en la vista informacionHerramienta Ot
		CargaInformacionHerramientasOt(id_orden_trabajo);

		// Ésta información se cargará en la vista InformacionComplementaria Ot
		CargaInformacionComplementariaOt(id_orden_trabajo);

		// Ésta información se cargará en la vista informacionEvidencias Ot
		CargaInformacionEvidenciasOt(id_orden_trabajo);

		// Ésta información se cargará en la vista informacionCostos Ot
		CargaInformacionCostosOt(id_orden_trabajo);

		ConsultaGeneralEmpleados();
   
		ConsultaGeneralPartes();

		ConsultaGeneralHerramientas();
	};

	function ConsultaTaxonomiaTarea(id_orden_trabajo, tar_pol){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformaciontaxonomiatarearrhh'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_orden_trabajo':id_orden_trabajo ,'tar_pol' : tar_pol},
			success: function (data) {
				$('#InformacionTaxonomia').html(data);
			}
		});
	}

	function CargaInformacionMonitoreo(idtarea, tar_pol){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformacionmonitoreotarearrhh'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'idtarea':idtarea, 'proceso' : proceso},
			success: function (data) {
                if(!data){
                    $('.informacionMonitoreo').addClass('hide');
					$('#errormonitoreocondicion').addClass('hide');
                }else{
                    $('.informacionMonitoreo').removeClass('hide');
                    $('#AgregarMonitoreo').html(data);

					if(!$('#nombre_monitoreo').html())
						$('#errormonitoreocondicion').removeClass('hide');
                }
			}
		});
	}

	function CargaInformacionEmpleadoOt(id_orden_trabajo){
		// Informacion empleados
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformacionempleadootrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_orden_trabajo': id_orden_trabajo, 'proceso' : proceso},
			success: function (data) {
				$('#InformacionEmpleadosOt').html(data);
			}
		});
	}

	function CargaInformacionPartesOt(id_orden_trabajo){
		// Informacion partes ot
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformacionpartesotrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : proceso},
			success: function (data) {
				$('#InformacionPartesOt').html(data);
			}
		});
	}

	function CargaInformacionHerramientasOt(id_orden_trabajo){
		// Informacion Herramientas ot
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformacionherramientasotrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: false,
			data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : proceso},
			success: function (data) {
				$('#InformacionHerramientasOt').html(data);
			}
		});
	}

	function CargaInformacionComplementariaOt(id_orden_trabajo){
		// Informacion evidencias
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformacioncomplementariaotrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: false,
			data: {'id_orden_trabajo':id_orden_trabajo, 'permisos': permisos, 'idtarea' : '<?=$id_tarea?>', 'proceso' : proceso, 'data_usuario_cierre' : data_usuario_cierre},
			success: function (data) {
				$('#InformacionComplementariaOt').html(data);
			}
		});
		
		$("#loading").addClass("hide");
	}	

	function CargaInformacionEvidenciasOt(id_orden_trabajo){
		// Informacion evidencias
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformacionevidenciasotrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: false,
			data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : '<?=$proceso?>', 'permisos' : '<?=$permisos?>'},
			success: function (data) {
				$('#InformacionEvidenciasOt').html(data);
			}
		});
		
		$("#loading").addClass("hide");
	}

	function CargaInformacionCostosOt(id_orden_trabajo){
		// Informacion costos ot
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformacioncostosotrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {
				'id_orden_trabajo':id_orden_trabajo,
				'id_tarea':<?=$id_tarea?>,
				'proceso' : '<?=$proceso?>', 
				'permisos':'<?=json_encode($permisos)?>'
			},
			success: function (data) {
				var data = JSON.parse(data);
				$('#InformacionCostosOt').html(data.ot);
				$('#InformacionCostosOtTar').html(data.tarea);
				cant_items_ot = data.cant_items_consumidos_tarea;
			}
		});

		$("#loading").addClass("hide");
	}

	function ConsultaGeneralEmpleados(){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformaciongeneralempleadosrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			success: function (data) {
				$('#AgregarEmpleadosOt').html(data);
			}
		});
	}

	function ConsultaGeneralPartes(){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformaciongeneralpartesrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			success: function (data) {
				$('#AgregarPartesOt').html(data);
			}
		});
	}

	function ConsultaGeneralHerramientas(){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Finformaciongeneralherramientasrrhh'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			success: function (data) {
				$('#AgregarHerramientasOt').html(data);
			}
		});
	}

	var array_empleados = [];
	var array_partes = [];
	var array_herramientas = [];
	var array_complementaria = [];
	var array_monitoreo = [];
	function guardarTarea(){
		var $btn = $('#btnGuardarTarea').button('loading');
		$('#loading').removeClass('hide');
		// console.log('lista_empleados_agregados', lista_empleados_agregados);
		// console.log('lista_partes_agregadas', lista_partes_agregadas);
		// console.log('lista_herramientas_agregadas', lista_herramientas_agregadas);

		// Capturar empleados que estan en la tabla del bloque tarea
		var data = [];
		array_empleados = [];
        $("#TbEmpleados > tbody > tr").each(function(){
			var array_aux = [];
			array_aux['id_empleado'] = this.id;

			if(proceso == 'planeacion'){
				array_aux['tiempo_planeacion'] = $('#tiempo_planeacion_'+this.id).val();
			}else{
				array_aux['tiempo_planeacion'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['tiempo_planeacion']:0;
			}
			
			if(proceso == 'programacion'){
				array_aux['tiempo_programacion'] = $('#tiempo_programacion_'+this.id).val();
			}else{
				array_aux['tiempo_programacion'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['tiempo_programacion']:0;
			}

			if(proceso == 'ejecucion'){
				array_aux['tiempo_ejecucion'] = $('#tiempo_ejecucion_'+this.id).val();
			}else{
				array_aux['tiempo_ejecucion'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['tiempo_ejecucion']:0;
			}
	
			if(proceso == 'cierre'){
				array_aux['tiempo_cierre'] = $('#tiempo_cierre_'+this.id).val();
			}else{
				array_aux['tiempo_cierre'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['tiempo_cierre']:0;
			}

			array_aux['aprobado'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['proceso']:proceso;
			array_empleados[this.id] = array_aux;
        });

		// Capturar nuevos empleados para asociar a la tarea
		for(var e = 0; e < <?=Yii::$app->params['empleadosxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_empleado-'+e).val()){
				// Verificar que no este incluido en la tabla del bloque tarea
				if(array_empleados[$('#id_empleado-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>El empleado <em class = "text-danger">'+$("#id_empleado-"+e+" option:selected" ).text()+'</em> ya está asignado a la tarea.</label>';
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				} else {
					if(!$('#tiempo-'+e).val()){
						$("#loading").addClass("hide");
						data['success'] = 0;
						data['msg'] = '<label>Se debe digitar los tiempos a los nuevos empleados que desea agregar.</label>';
						$btn.button('reset');
						lanzaRespuesta(titulo, data);return false;
					}

					array_aux['proceso'] = proceso;
					array_aux['tiempo_planeacion'] = (proceso == 'planeacion')?$('#tiempo-'+e).val():'0.00';
					array_aux['tiempo_programacion'] = (proceso == 'programacion')?$('#tiempo-'+e).val():'0.00';
					array_aux['tiempo_ejecucion'] = (proceso == 'ejecucion')?$('#tiempo-'+e).val():'0.00';
					array_aux['tiempo_cierre'] = (proceso == 'cierre')?$('#tiempo-'+e).val():'0.00';

					if(typeof lista_empleados_agregados !== "undefined" && lista_empleados_agregados[$('#id_empleado-'+e).val()]){
						array_aux['aprobado'] = lista_empleados_agregados[$('#id_empleado-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}

					array_empleados[$('#id_empleado-'+e).val()] = array_aux;
				}
			}
		}

		array_partes = [];
        $("#TbPartes > tbody > tr").each(function(){
			var array_aux = [];
			if(proceso == 'planeacion'){
				array_aux['cantidad_planeacion'] = $('#cantidad_planeacion_'+this.id).val();
			}else{
				array_aux['cantidad_planeacion'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['cantidad_planeacion']:0;
			}

			if(proceso == 'programacion'){
				array_aux['cantidad_programacion'] = $('#cantidad_programacion_'+this.id).val();
			}else{
				array_aux['cantidad_programacion'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['cantidad_programacion']:0;
			}
			
			if(proceso == 'ejecucion'){
				array_aux['cantidad_ejecucion'] = $('#cantidad_ejecucion_'+this.id).val();
			}else{
				array_aux['cantidad_ejecucion'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['cantidad_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['cantidad_cierre'] = $('#cantidad_cierre_'+this.id).val();
			}else{
				array_aux['cantidad_cierre'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['cantidad_cierre']:0;
			}

			array_aux['aprobado'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_partes_agregadas[this.id]['proceso']?lista_partes_agregadas[this.id]['proceso']:proceso;
			array_partes[this.id] = array_aux;
        });
		for(var e = 0; e < <?=Yii::$app->params['partesxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_parte-'+e).val()){
				if(array_partes[$('#id_parte-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La parte <em class = "text-danger">'+$("#id_parte-"+e+" option:selected" ).text()+'</em> ya está asignada a la tarea.</label>';          
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['partesxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidad-'+e).val():'0';			

					if(typeof lista_partes_agregadas !== "undefined" && lista_partes_agregadas[$('#id_parte-'+e).val()]){
						array_aux['aprobado'] = lista_partes_agregadas[$('#id_parte-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}

					array_partes[$('#id_parte-'+e).val()] = array_aux;
				}
			}
		}

		array_herramientas = [];
        $("#TbHerramientas > tbody > tr").each(function(){
			var array_aux = [];
			if(proceso == 'planeacion'){
				array_aux['cantidad_planeacion'] = $('#cantidad_planeacion_'+this.id).val();
			}else{
				array_aux['cantidad_planeacion'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['cantidad_planeacion']:0;
			}

			if(proceso == 'programacion'){
				array_aux['cantidad_programacion'] = $('#cantidad_programacion_'+this.id).val();
			}else{
				array_aux['cantidad_programacion'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['cantidad_programacion']:0;
			}
			
			if(proceso == 'ejecucion'){
				array_aux['cantidad_ejecucion'] = $('#cantidad_ejecucion_'+this.id).val();
			}else{
				array_aux['cantidad_ejecucion'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['cantidad_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['cantidad_cierre'] = $('#cantidad_cierre_'+this.id).val();
			}else{
				array_aux['cantidad_cierre'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['cantidad_cierre']:0;
			}		

			array_aux['aprobado'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_herramientas_agregadas[this.id]['proceso']?lista_herramientas_agregadas[this.id]['proceso']:proceso;
			array_herramientas[this.id] = array_aux;
        });
		for(var e = 0; e < <?=Yii::$app->params['herramientasxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_herramienta-'+e).val()){
				if(array_herramientas[$('#id_herramienta-'+e).val()]) {
					// console.log("is in array "+$('#id_parte-'+e).val());
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La herramienta <em class = "text-danger">'+$("#id_herramienta-"+e+" option:selected" ).text()+'</em> ya está asignada a la tarea.</label>';          
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['partesxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidadH-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidadH-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidadH-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidadH-'+e).val():'0';
					
					if(typeof lista_herramientas_agregadas !== "undefined" && lista_herramientas_agregadas[$('#id_herramienta-'+e).val()]){
						array_aux['aprobado'] = lista_herramientas_agregadas[$('#id_herramienta-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}

					array_herramientas[$('#id_herramienta-'+e).val()] = array_aux;
				}
			}
		}

		datos_completos = 'S';
		$(".requeridoComplementaria").each(function() {
			if($(this).context.attributes.id.value == 'tiempo_desplazamiento' || $(this).context.attributes.id.value == 'tiempo_paro'){
				if(formato_hora24H($(this).val()) == '0'){
					datos_completos = 'N';
					data['msg'] = '<label>El '+$(this).context.attributes.id.value.replace('_',' ')+' digitado es inválido</label>';
				}
			}

			if(!$(this).val()){
				datos_completos = 'N';
				data['msg'] = '<label>Complete la información complementaria de la tarea</label>';
			}
		});
		if(datos_completos == 'N'){
			data['success'] = 0;
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}
		array_complementaria = [];
		$("div#InformacionComplementaria").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON')
				array_complementaria[array_complementaria.length] = $(this).attr('id')+' => '+$(this).val();
		});

		$(".requeridoMonitoreoCondicion").each(function() {
			if(!$(this).val()){
				datos_completos = 'N';
			}
		});
		if(datos_completos == 'N'){
			data['success'] = 0;     
			data['msg'] = '<label>Complete la información del monitoreo de la condición</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}
		array_monitoreo = [];
		$("div#AgregarMonitoreo").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON')
				array_monitoreo[array_monitoreo.length] = $(this).attr('id')+' => '+$(this).val();
		});

		var array_data = array_empleados;
		array_empleados = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_empleados[array_empleados.length] = index+';'+value.tiempo_planeacion+';'+value.tiempo_programacion+';'+value.tiempo_ejecucion+';'+value.tiempo_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		var array_data = Object.assign({}, array_partes);
		array_partes = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_partes[array_partes.length] = index+';'+value.cantidad_planeacion+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+(value.cantidad_cierre.replace(/,/g, ''))+';'+value.aprobado+';'+value.proceso;
			}
		});

		var array_data = array_herramientas;
		array_herramientas = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_herramientas[array_herramientas.length] = index+';'+value.cantidad_planeacion+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+value.cantidad_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		// Validar fechas y variable de control tarea
		var valido = 'S';
		$("#InformacionTarea input").each(function(){
			if(!$(this).val()){
				$("#loading").addClass("hide");
				data['success'] = 0;				
				data['msg'] = '<label>Las fechas y valor variable de control para la tarea son datos obligatorios.</label>';
				$btn.button('reset');
				lanzaRespuesta(titulo, data);return false;
			}
		});

		if('<?=$modulo_ot_cerrada?>' == 'N'){
			// fecha digitada no puede ser menor a hoy menos dias_anticipacion dias
			var dias_anticipacion = 8;
			if(diasEntreFechas(sumarDias(ahora(), (dias_anticipacion*-1)), $('#fecha_inicio_tarea').val())<0){
				$("#loading").addClass("hide");
				data['success'] = 0;
				data['msg'] = '<label>La fecha inicio dada <em>'+$('#fecha_inicio_tarea').val()+'</em> para la tarea, es menor a hoy menos '+dias_anticipacion+' días.</label>';
				$btn.button('reset');
				lanzaRespuesta(titulo, data);return false;
			}
		}

		// fecha inicio no puede ser menor a la fecha final
		if(diasEntreFechas($('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin <em>'+$('#fecha_final_tarea').val()+'</em> para la tarea, es menor a la fecha inicio <em>('+$('#fecha_inicio_tarea').val()+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		if(!$('#valor_variable_tarea').length || !($('#valor_variable_tarea').val().trimEnd())){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>la tarea no tiene valor variable tarea.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// Se aplica solo en modulo cierre ot
		if('<?=$modulo_ot_cerrada?>' == 'N'){
			// valor variable no puede ser menor al mínimo permitido
			if(parseFloat(valor_limite_varctrl_menor) > parseFloat($('#valor_variable_tarea').val().replace(/,/g, ''))){
				$("#loading").addClass("hide");
				data['success'] = 0;
				if('<?=$vervalvarproyectada?>' == 'SI'){
					data['msg'] = '<label>El valor dado a <em>'+nombre_variable+'</em> para la tarea, es menor al mínimo permitido <em>('+valor_limite_varctrl_menor+')</em>.</label>';
				}else{
					data['msg'] = '<label>El valor dado a <em>'+nombre_variable+'</em> para la tarea, es menor al mínimo permitido.</label>';
				}

				$btn.button('reset');
				lanzaRespuesta(titulo, data);return false;
			}
		}

		// valor variable no puede ser mayor al maximo permitido
		if(parseFloat(valor_limite_varctrl) < parseFloat($('#valor_variable_tarea').val().replace(/,/g, ''))){
			$("#loading").addClass("hide");
			data['success'] = 0;
			if('<?=$vervalvarproyectada?>' == 'SI'){
				data['msg'] = '<label>El valor dado a <em>'+nombre_variable+'</em> para la tarea, es mayor al máximo permitido <em>('+valor_limite_varctrl+')</em>.</label>';
			}else{
				data['msg'] = '<label>El valor dado a <em>'+nombre_variable+'</em> para la tarea, es mayor al máximo permitido.</label>';
			}
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// fecha digitada no puede ser mayor a hoy
		if(diasEntreFechas($('#fecha_final_tarea').val(), ahora())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin dada <em>'+$('#fecha_final_tarea').val()+'</em> para la tarea, es mayor que hoy.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// fecha digitada no puede ser menor a la última ejecución
		if( (new Date(fecha_ultima_ejecucion).getTime() > new Date($('#fecha_final_tarea').val()).getTime())){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin dada <em>'+$('#fecha_final_tarea').val()+'</em> para la tarea, es menor a la última ejecución <em>('+fecha_ultima_ejecucion+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// fecha digitada no puede ser menor a la última ejecución
		if(diasEntreFechas(fecha_ultima_ejecucion, $('#fecha_final_tarea').val())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin dada <em>'+$('#fecha_final_tarea').val()+'</em> para la tarea, es menor a la última ejecución <em>('+fecha_ultima_ejecucion+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// valor variable digitada no puede ser menor a la última ejecución
		if(parseFloat(valor_ultima_ejecucion) > parseFloat($('#valor_variable_tarea').val().replace(/,/g, ''))){
			$("#loading").addClass("hide");
			data['success'] = 0;
			if('<?=$vervalvarproyectada?>' == 'SI'){
				data['msg'] = '<label>El valor dado a <em>'+nombre_variable+'</em> para la tarea, es menor a la última ejecución <em>('+valor_ultima_ejecucion+')</em>.</label>';
			}else{
				data['msg'] = '<label>El valor dado a <em>'+nombre_variable+'</em> para la tarea, es menor a la última ejecución.</label>';
			}
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// Validar que la tarea tenga empleados
		if(array_empleados.length == 0){
			valido = 'N';
			data['msg'] = '<label>Se debe asignar minímo un empleado a la tarea.</label>';
		}
	
		if(valido == 'N'){
			$("#loading").addClass("hide");
			data['success'] = 0;
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

        //Se valida que se suban los documentos que se han agregado al campo archivos
        var msg = validarFileInput();
        if(msg !=''){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>'+msg+' a la tarea y orden de trabajo.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
        }

		if($('#TbPartes tbody tr').length > 0 && cant_items_ot == 0){
			$("#loading").addClass("hide");
			lanzaConfirmacion(titulo,"<label>Esta cerrando la tarea con partes que no tienen consumo</em>.<br>¿Desea continuar?</label>", "confirmarTarea0()");
			$("#BtnCerrar").attr("onclick", "reset()");
			return false;
		}else{
			confirmarTarea0();
		}
	}

	function confirmarTarea0($btn){
		var $btn = $('#btnGuardarTarea').button('loading');
		// console.log('frecuencia_tarea ',frecuencia_tarea);
		// console.log('valor_ultima_ejecucion ',valor_ultima_ejecucion);
		// console.log('nombre_variable ',nombre_variable);
		// console.log('array_empleados ',array_empleados)
		// console.log('array_partes ',array_partes)
		// console.log('array_herramientas ',array_herramientas)
		// console.log('array_complementaria ',array_complementaria)

		var duracion = parseFloat($('#valor_variable_tarea').val().replace(/,/g, '')) - parseFloat(valor_ultima_ejecucion);
		if(parseFloat(duracion)<parseFloat(frecuencia_tarea)){
			$("#loading").addClass("hide");
			var rendimiento = Math.round((parseFloat(duracion)*100)/parseFloat(frecuencia_tarea))+"%";
			// alert(frecuencia_tarea);alert(duracion); alert(rendimiento);
			lanzaConfirmacion(titulo,'<label>Esta cerrando la tarea con <em>'+duracion+' '+nombre_variable+'</em>. La frecuencia es de <em>'+frecuencia_tarea+'</em>.<br>¿Desea continuar?</label>', 'confirmarTarea()');
			$("#BtnCerrar").attr('onclick', 'reset()');
		}else{
			setTimeout(function(){ guardar($btn, $('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val(), $("div#InformacionTarea div#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_tarea').val(), 'TAREA', array_empleados, array_partes, array_herramientas, array_complementaria, array_monitoreo) }, 3);
		}
	}

	function confirmarTarea(){
		var $btn = $('#btnGuardarTarea').button('loading');
		guardar($btn, $('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val(), $("div#InformacionTarea div#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_tarea').val(), 'TAREA', array_empleados, array_partes, array_herramientas, array_complementaria, array_monitoreo);
		// $('#myModal').modal('hide');
	}
	
	function reset($btn){
		$('#btnGuardarTarea').button('reset');
	}
	
	function guardarOT(){
		var $btn = $('#btnGuardarOT').button('loading');
		$('#loading').removeClass('hide');
		// console.log('lista_empleados_agregados_ot', lista_empleados_agregados_ot);
		// console.log('lista_partes_agregadas_ot', lista_partes_agregadas_ot);
		// console.log('lista_herramientas_agregadas_ot', lista_herramientas_agregadas_ot);
		
		var data = [];
		var array_empleados_ot = [];
        $("#TbEmpleadosOT > tbody > tr").each(function(){
			var array_aux = [];
			if(proceso == 'planeacion'){
				array_aux['tiempo_planeacion'] = $('#tiempo_planeacion_ot_'+this.id).val();
			}else{
				array_aux['tiempo_planeacion'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['tiempo_planeacion']:0;
			}
			
			if(proceso == 'programacion'){
				array_aux['tiempo_programacion'] = $('#tiempo_programacion_ot_'+this.id).val();
			}else{
				array_aux['tiempo_programacion'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['tiempo_programacion']:0;
			}

			if(proceso == 'ejecucion'){
				array_aux['tiempo_ejecucion'] = $('#tiempo_ejecucion_ot_'+this.id).val();
			}else{
				array_aux['tiempo_ejecucion'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['tiempo_ejecucion']:0;
			}
	
			if(proceso == 'cierre'){
				array_aux['tiempo_cierre'] = $('#tiempo_cierre_ot_'+this.id).val();
			}else{
				array_aux['tiempo_cierre'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['tiempo_cierre']:0;
			}
			
			array_aux['aprobado'] = lista_empleados_agregados_ot[this.id]?lista_empleados_agregados_ot[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_empleados_agregados_ot[this.id]['proceso']?lista_empleados_agregados_ot[this.id]['proceso']:proceso;
			array_empleados_ot[this.id] = array_aux;
        });
		// Capturar nuevos empleados para asociar a la tarea
		for(var e = 0; e < <?=Yii::$app->params['empleadosxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_empleado_ot-'+e).val()){
				// Verificar que no este incluido en la tabla del bloque tarea
				if(array_empleados_ot[$('#id_empleado_ot-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>El empleado <em class = "text-danger">'+$("#id_empleado_ot-"+e+" option:selected" ).text()+'</em> ya está asignado a la orden de trabajo.</label>';
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['tiempo_planeacion'] = (proceso == 'planeacion')?$('#tiempo_ot-'+e).val():'0.00';
					array_aux['tiempo_programacion'] = (proceso == 'programacion')?$('#tiempo_ot-'+e).val():'0.00';
					array_aux['tiempo_ejecucion'] = (proceso == 'ejecucion')?$('#tiempo_ot-'+e).val():'0.00';
					array_aux['tiempo_cierre'] = (proceso == 'cierre')?$('#tiempo_ot-'+e).val():'0.00';
	
					if(typeof lista_empleados_agregados_ot !== "undefined" && lista_empleados_agregados_ot[$('#id_empleado_ot-'+e).val()]){
						array_aux['aprobado'] = lista_empleados_agregados_ot[$('#id_empleado_ot-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}

					array_empleados_ot[$('#id_empleado_ot-'+e).val()] = array_aux;
				}
			}
		}

		var array_partes_ot = [];
        $("#TbPartesOT > tbody > tr").each(function(){
			var array_aux = [];
			if(proceso == 'planeacion'){
				array_aux['cantidad_planeacion'] = $('#cantidad_planeacion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_planeacion'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['cantidad_planeacion']:0;
			}

			if(proceso == 'programacion'){
				array_aux['cantidad_programacion'] = $('#cantidad_programacion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_programacion'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['cantidad_programacion']:0;
			}
			
			if(proceso == 'ejecucion'){
				array_aux['cantidad_ejecucion'] = $('#cantidad_ejecucion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_ejecucion'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['cantidad_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['cantidad_cierre'] = $('#cantidad_cierre_ot_'+this.id).val();
			}else{
				array_aux['cantidad_cierre'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['cantidad_cierre']:0;
			}

			array_aux['aprobado'] = lista_partes_agregadas_ot[this.id]?lista_partes_agregadas_ot[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_partes_agregadas_ot[this.id]['proceso']?lista_partes_agregadas_ot[this.id]['proceso']:proceso;
			array_partes_ot[this.id] = array_aux;
        });
		for(var e = 0; e < <?=Yii::$app->params['partesxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_parte_ot-'+e).val()){
				if(array_partes_ot[$('#id_parte_ot-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La parte <em class = "text-danger">'+$("#id_parte_ot-"+e+" option:selected" ).text()+'</em> ya está asignada a la orden de trabajo.</label>';          
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['partesxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidad_ot-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidad_ot-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidad_ot-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidad_ot-'+e).val():'0';	

					if(typeof lista_partes_agregadas_ot !== "undefined" && lista_partes_agregadas_ot[$('#id_empleado_ot-'+e).val()]){
						array_aux['aprobado'] = lista_partes_agregadas_ot[$('#id_empleado_ot-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}

					array_partes_ot[$('#id_parte_ot-'+e).val()] = array_aux;
				}
			}
		}

		var array_herramientas_ot = [];
        $("#TbHerramientasOT > tbody > tr").each(function(){
			var array_aux = [];

			if(proceso == 'planeacion'){
				array_aux['cantidad_planeacion'] = $('#cantidad_planeacion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_planeacion'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['cantidad_planeacion']:0;
			}

			if(proceso == 'programacion'){
				array_aux['cantidad_programacion'] = $('#cantidad_programacion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_programacion'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['cantidad_programacion']:0;
			}
			
			if(proceso == 'ejecucion'){
				array_aux['cantidad_ejecucion'] = $('#cantidad_ejecucion_ot_'+this.id).val();
			}else{
				array_aux['cantidad_ejecucion'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['cantidad_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['cantidad_cierre'] = $('#cantidad_cierre_ot_'+this.id).val();
			}else{
				array_aux['cantidad_cierre'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['cantidad_cierre']:0;
			}

			array_aux['aprobado'] = lista_herramientas_agregadas_ot[this.id]?lista_herramientas_agregadas_ot[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_herramientas_agregadas_ot[this.id]['proceso']?lista_herramientas_agregadas_ot[this.id]['proceso']:proceso;
			array_herramientas_ot[this.id] = array_aux;
        });
		for(var e = 0; e < <?=Yii::$app->params['herramientasxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_herramienta_ot-'+e).val()){
				if(array_herramientas_ot[$('#id_herramienta_ot-'+e).val()]) {
					// console.log("is in array "+$('#id_parte-'+e).val());
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La herramienta <em class = "text-danger">'+$("#id_herramienta_ot-"+e+" option:selected" ).text()+'</em> ya está asignada a la tarea.</label>';          
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['partesxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidadH_ot-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidadH_ot-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidadH_ot-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidadH_ot-'+e).val():'0';	

					if(typeof lista_herramientas_agregadas_ot !== "undefined" && lista_herramientas_agregadas_ot[$('#id_herramienta_ot-'+e).val()]){
						array_aux['aprobado'] = lista_herramientas_agregadas_ot[$('#id_herramienta_ot-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}	

					array_herramientas_ot[$('#id_herramienta_ot-'+e).val()] = array_aux;
				}
			}
		}

		var array_complementaria_ot = [];
		$("div#InformacionComplementariaOt").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON')
				array_complementaria_ot[array_complementaria_ot.length] = $(this).attr('id').replace('_ot','')+' => '+$(this).val();
		});

		var array_data = array_empleados_ot;
		var array_empleados_ot = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_empleados_ot[array_empleados_ot.length] = index+';'+value.tiempo_planeacion+';'+value.tiempo_programacion+';'+value.tiempo_ejecucion+';'+value.tiempo_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		var array_data = Object.assign({}, array_partes_ot);
		var array_partes_ot = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_partes_ot[array_partes_ot.length] = index+';'+value.cantidad_planeacion+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+(value.cantidad_cierre.replace(/,/g, ''))+';'+value.aprobado+';'+value.proceso;
			}
		});

		var array_data = array_herramientas_ot;
		var array_herramientas_ot = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_herramientas_ot[array_herramientas_ot.length] = index+';'+value.cantidad_planeacion+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+value.cantidad_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		// Validar fechas y variable de control tarea
		var valido = 'S';
		$("#InformacionOrden input").each(function(){
			if(!$(this).val()){
				valido = 'N';
				data['msg'] = '<label>Las fechas y valor variable de control para la orden de trabajo son datos obligatorios.</label>';
			}
		});

		if(parseFloat(valor_limite_varctrl_ot) < parseFloat($('#valor_variable_ot').val().replace(/,/g, ''))){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>El valor dado a <em>'+nombre_variable_ot+'</em> para la orden de trabajo, es mayor al máximo permitido <em>('+valor_limite_varctrl_ot+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// fecha inicio no puede ser menor a la fecha final
		if(diasEntreFechas($('#fecha_inicio_ot').val(), $('#fecha_final_ot').val())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin <em>'+$('#fecha_final_ot').val()+'</em> para la orden de trabajo, es menor a la fecha inicio <em>('+$('#fecha_inicio_ot').val()+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		if(array_empleados_ot.length == 0){
			valido = 'N';
			data['msg'] = '<label>Se debe asignar minímo un empleado a la orden de trabajo.</label>';
		}
	
		if(valido == 'N'){
			$("#loading").addClass("hide");
			data['success'] = 0;
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

        //Se valida que se suban los documentos que se han agregado al campo archivos
        var msg = validarFileInput();
        if(msg !=''){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>'+msg+' a la tarea y orden de trabajo.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
        }

		setTimeout(function(){ guardar($btn, $('#fecha_inicio_ot').val(), $('#fecha_final_ot').val(), $("div#InformacionOrden label#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_ot').val(), 'OT', array_empleados_ot, array_partes_ot, array_herramientas_ot, array_complementaria_ot, array_monitoreo = []) }, 3);
	}

	function guardar($btn, fecha_inicio, fecha_final, id_variable, valor_variable, bloque, array_empleados = null, array_partes = null, array_herramientas = null, array_complementaria = null, array_monitoreo = null){
		// console.log('array_empleados', array_empleados);
		// console.log('array_partes', array_partes);
		// console.log('array_herramientas', array_herramientas);
		// console.log('array_complementaria', array_complementaria);
		// console.log('array_monitoreo', array_monitoreo);
		// return false;
		$('#loading').removeClass('hide');
		var obj = null;var tar_pol = null;
		$('input[name=radioTarea]:checked').each(function() {
			obj = $(this).prop("id");
			tar_pol = $(this).attr("data-tpolitica");
		});
		var idtarea = obj.split('radioTarea')[1];

		var data_file = new FormData();
		if(bloque == 'TAREA'){
			if(typeof $('input[type=file][id=evidencia]')[0] !== "undefined"){
				jQuery.each($('input[type=file][id=evidencia]')[0].files, function(i, file) {
					data_file.append('soporte_'+i, file);
				});
			}
		}
		if(bloque == 'OT'){
			if(typeof $('input[type=file][id=evidencia]')[0] !== "undefined"){
				jQuery.each($('input[type=file][id=evidencia_ot]')[0].files, function(i, file) {
					data_file.append('soporte_'+i, file);
				});
			}
		}

		array_auditoria = [];
		$("div#InformacionAuditoria").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON'){
				array_auditoria[array_auditoria.length] = $(this).attr('id')+' => '+$(this).val();
			}
		});

		array_auditoria_ot = [];
		$("div#InformacionAuditoriaOt").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON'){
				array_auditoria_ot[array_auditoria_ot.length] = $(this).attr('id')+' => '+$(this).val();
			}
		});

		data_file.append('proceso', proceso);
		data_file.append('bloque', bloque);
		data_file.append('id_orden_trabajo', id_orden_trabajo);
		data_file.append('idtarea', idtarea);
		data_file.append('fecha_inicio', fecha_inicio);
		data_file.append('fecha_final', fecha_final);
		data_file.append('id_variable', id_variable);
		data_file.append('valor_variable', valor_variable);
		data_file.append('array_empleados', array_empleados);
		data_file.append('array_partes', array_partes);
		data_file.append('array_herramientas', array_herramientas);
		data_file.append('array_complementaria', array_complementaria.join('<||>'));
		data_file.append('array_monitoreo', array_monitoreo.join('<||>'));
		data_file.append('array_auditoria', array_auditoria.join('<||>'));
		data_file.append('array_auditoria_ot', array_auditoria_ot.join('<||>'));

		// Envio correo por falta de consumo
		if($('#TbPartes tbody tr').length > 0 && ($('#TbCostos tbody tr').length == 0 && cant_items_ot == 0)){
			data_file.append('correo_falta_consumo', '1');
		}else{
			data_file.append('correo_falta_consumo', '0');
		}

		// Guardar información
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fguardarinformacionotrrhh'?>',
			type: 'post',
			async: false,
			dataType: "json",
			cache: false,
            contentType: false,
            processData: false,
			data : data_file,
			beforeSend: function() {
				sleep(1);
				// $('#loading').removeClass('hide');
			},
			success: function (data) {
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo, data, true);
				if(data.success == 1){

				}
				$btn.button('reset');
				$("#loading").addClass("hide");
			}
		});
	}

	function cierredefinitivo(){
		lanzaConfirmacion('<label>Cierre definitivo <em>','<label>Va ha cerrar definitivamente la orden #<em>'+id_orden_trabajo+'.</em><br>¿Desea continuar?</label>', 'cerrarTareaDef()');
	}
	
	function cerrarTareaDef(){
		// Cerrar ot
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcierredefinitivootrrhh'?>',
			type: 'post',
			async: false,
			dataType: "json",
			cache: false,
            // contentType: false,
            // processData: false,
			data: {'id_orden_trabajo' : id_orden_trabajo},
			beforeSend: function() {
				// sleep(90);
				// $('#loading').removeClass('hide');
			},
			success: function (data) {
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo, data, true);
				if(data.success == 1){

				}
				$btn.button('reset');
				$("#loading").addClass("hide");
			}
		});
	}

	function AgregarTarea(){
		$('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Festadordenrrhh'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
                'id_orden_trabajo' : id_orden_trabajo,
            },
            success: function (data) {
				$('#loading').addClass('hide');
				console.log(data)
				if(data.success == 0){
					lanzaRespuesta(titulo, data, true);
					$("#BtnCerrar").attr('onclick', 'location.reload()');
				}else{
					if(data.estado == <?=Yii::$app->params['estado_cierre']?>){
						data['success'] = 0;
						data['msg'] = '<label>No se puede agregar tarea porque ésta orden trabajo se encuentra ya cerrada</label>'; 
						lanzaRespuesta(titulo, data, true);
						$("#BtnCerrar").attr('onclick', 'location.reload()');
					}else{
						$("#NuevaTareaOT").modal('show');
					}
				}
            }
        });
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);