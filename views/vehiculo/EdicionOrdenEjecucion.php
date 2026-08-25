<?php
// header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1 
// header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

/* @var $this yii\web\View */
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\bootstrap\Modal;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use yii\widgets\MaskedInput;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\helpers\Url;
use kartik\spinner\Spinner;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista CreacionTarea-vehiculo");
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

$acceso_valido_programacion = $objetos->ValidarAccesoDirecto('programacion');
$acceso_valido_ejecucion = $objetos->ValidarAccesoDirecto('ejecucion');
$acceso_valido_cierre = $objetos->ValidarAccesoDirecto('cierre');

// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r($data_ultimoestado_ot);die;
// echo "<pre>";print_r($informaciontarea);die;
// echo "<pre>";print_r($array_info_auditoria_ot);die;
// echo "<pre>";print_r($data_ot);die;
// echo "<pre>";print_r(Yii::$app->params['etapas_sistema']);die;
// $datos = base64_decode($datos);
// echo $id_tarea;

	$modo_consulta = ($modo == 'consulta') ? 'S' : ((isset($permisos[2]) || isset($permisos[3])) ? 'N' : 'S');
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

	/*Eliminar la X que cierra el ModalCargando*/
	.no-close-button .close {
		display: none; /* Oculta el botón de cierre */
	}
</style>
<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent' class='text-center'></div>";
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
								'vehiculo/creartareaplaneacion', 
								// 'id_parte' => $model['id_parte'], 
								// 'nombre' => $model['nombre'],
							]),
							[
								// 'target' => '_blank', 
								'data-toggle'=> 'tooltip',
								'data-placement'=> 'bottom',
								'data-html'=> 'true',
								'title' => '<label>AGREGAR TAREA A LA ORDEN</label>',
								'class'=>'text-primary AgregaTareaOT',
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
								'onclick' => "$('#loading').removeClass('hide');",
							]);
						?>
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
                            'class'=>'text-success AgregaTareaOT',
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

    Modal::begin([
        'header'=>'<h4><label>Procesos en ejecución</label></h4>',
        'footer'=>'',
        'id'=>'ModalCargando',
        'size'=>'modal-md',
		'options' => ['class' => 'no-close-button'], // Agrega una clase CSS personalizada al modal
        'clientOptions' => [
			'backdrop' => 'static',
			'keyboard' => false,
			'closeButton' => true, // Aquí se desactiva el botón de cierre
		],
    ]);
		echo "<div id='updateModalContent' class='text-left'>";
			echo '';
			echo Spinner::widget(['preset' => 'small', 'align' => 'left', 'caption' => '<label><h5>Inciando Procesos …</h5></label>']);
			echo '';
			echo '<div class="clearfix"></div>';
		echo "</div>";

		echo '<br/>';
		// Large spinner aligned left with inherited color from parent container (inside a div element)
		echo '<div class="" style = "font-size:2em; color:grey;">';
			echo Spinner::widget([
				'preset' => 'medium', 
				'align' => 'left', 
				'color' => 'grey', 
				'caption' => '<label>Procesando</label>', 
				'options' => ['style' => 'display: flex;justify-content: center;float: none;'],
			]);
			echo '<div class="clearfix"></div>';
		echo '</div>';		
    Modal::end();

    Modal::begin([
        'header'=>'<h4><label>Ejecución Tarea</label></h4>',
        'footer'=>'',
        'id'=>'RegistroAccion',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		?>
			<label id = "label_tarea_ejecucion"></label>
			<p></p>
			<table width = '100%'><tr>
			<td width = '100%'>
				<?php
					echo Select2::widget([
						'id' => 'id_causa_parada',
						'name' => 'id_causa_parada',
						'data' => $array_causa_parada,
						'value' => '', // value to initialize
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione motivo ...',
							'class' => 'requerido',
							'data-id' => 'id_causa_parada',
						],
						'pluginOptions' => ['allowClear' => true],
						'pluginEvents' => [
						   "select2:select" => "function() {
							   $('#error').addClass('hide');
							}",
							"select2:unselect" => "function() {
								$('#error').removeClass('hide');
							}",
							"select2:opening" => "function() {
								$('#RegistroAccion').removeAttr('tabindex', '-1');
							}",
							"select2:close" => "function() {
								$('#RegistroAccion').attr('tabindex', '-1');
							}",
						]
					]);
				?>
			</td></tr>
			</table>
			<div id = 'error' class='alert alert-danger hide'>
				<label style = 'font-size: 0.6em !important'><em>error! se debe elegir un motivo por el cual descarta la tarea.</em></label>
			</div>
		<?php
    Modal::end();
?>
<div class = "container" id="container_panel">
    <div class="container">
		<?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?> - Edición</label></h4></div>

				<?php $form = ActiveForm::begin([
					'options'=>['id' => 'form', 'enctype'=>'multipart/form-data', 'action' => 'vehiculo%2Feditarordenplaneacion', 'method' => 'post'] // important
				]); ?>
					<input type="hidden" id="model" name="model" value = "<?=$data_ot?>">
					<input type="hidden" id="url" name="url" value = "<?=$url?>">
					<input type="hidden" id="id_tarea" name="id_tarea" value = "<?=$id_tarea?>">
					<input type="hidden" id="id_tarea_politica" name="id_tarea_politica" value = "<?=$id_tarea_politica?>">

					<div class="panel-body">
						<?php if(!isset($novedad)){?>
							<?php
								// Quitar el origen cuando viene desde planeacion, para que cuando devuelva al listado no se quede en un loop
								$url =  base64_decode($url);
								$url = base64_encode(
									str_replace('modulo_origen=programacion&', '', str_replace('modulo_origen=planeacion&', '', str_replace('modulo_origen=modulos&', '', $url)))
								);

								if($proceso == 'planeacion' || $proceso == 'programacion' || $proceso == 'ejecucion'){
									$btn_titulo = "Listado ordenes $proceso";
								}
							?>

							<?= Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>'.$btn_titulo.'</label>', base64_decode($url), ['class' => 'btn btn-xs btn-default', 'data-html'=> 'true','data-toggle'=>'tooltip','data-placement'=>'bottom','title' => '<label>Ver listado ordenes</label>']) ?>
						<?php }?>

						<?php
							$key = 1;
							echo Html::button('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> <label>Ver orden</label>',
								[
								'value'=> Url::to(['vehiculo/ordentrabajo', 'model' => base64_encode(json_encode($datos)), 'permisos' => base64_encode(json_encode($permisos)), 'modulo' => 'planeacion']),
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

							if(isset($permisos[16])){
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

							// print_r(Yii::$app->params['estados_generacion_rot']);die;
							if(isset($permisos[31])){
								echo '&nbsp';
								// if($rot == 'N'){
									echo Html::button('<span class="glyphicon glyphicon-list-alt text-default" aria-hidden="true"></span> <label>Generar ROT</label>',
										[
										'id' => 'ROT',
										// 'class'=>'text-black',
										'class' => 'btn btn-xs btn-danger',
										'onclick' => "GenerarROT(".$datos['id_orden_trabajo'].")",
										'data-toggle'=>'tooltip',
										'data-html'=> 'true',
										'data-placement'=>'bottom',
										'title' => '<label>Generar Requisición Partes</label>', 
										// 'style' => 'border:0; background:transparent',
									]);
								// }else{
									// echo Html::button('<span class="glyphicon glyphicon-list-alt text-default" title="dfdf" class="text-danger"></span> <label>Generar ROT</label>',
										// [
										// 'id' => 'ROT',
										// // 'class'=>'text-black',
										// 'class' => 'btn btn-xs btn-danger',
										// // 'disabled' => 'true',
										// 'data-toggle'=>'tooltip',
										// 'data-html'=> 'true',
										// 'data-placement'=>'bottom',
										// 'title' => '<label>Requisición ya generada</label>', 
										// 'style' => 'background-color: #E6908D; border: #E6908D',
									// ]);
								// }
							}
						?>

						<?php
						if(isset($permisos[85])){
							echo Html::button('<span class="glyphicon glyphicon-list-alt text-default" aria-hidden="true"></span> <label>Generar ROT Htas</label>',
								[
								'id' => 'ROTHTS',
								// 'class'=>'text-black',
								'class' => 'btn btn-xs btn-danger',
								'onclick' => "GenerarROTHTAS(".$datos['id_orden_trabajo'].")",
								'data-toggle'=>'tooltip',
								'data-html'=> 'true',
								'data-placement'=>'bottom',
								'title' => '<label>Generar Requisición Herramientas</label>', 
								// 'style' => 'border:0; background:transparent',
							]);
						}
						?>

						<?php if($acceso_valido_cierre == 'S'){
							echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Cerrar OT</label>', ['listadordenestrabajocierre', 'modulo_origen' => 'modulos', 'id_solicitud_trabajo' => $datos['id_orden_trabajo']], ['class' => 'btn btn-xs btn-default']);
						}?>

						<?php
							// Validar permiso edicion Orden de Compra
							$crear_os = 0;
							if(Yii::$app->user->identity->menu[180]['opciones'][379]['opciones'][492]['permisos']
							){
								$crear_boton_os = 1;
							}

							if(Yii::$app->params['oc_in_ot'] == '1' && $crear_boton_os == 1){
								$key = 10;
								echo Html::button('<span class="glyphicon glyphicon-usd" aria-hidden="true"></span> <label>Orden Servicio</label>',
									[
									'value'=> Url::to(['vehiculo/ordencompra', 'model' => base64_encode(json_encode($datos)), 'permisos' => base64_encode(json_encode($permisos)), 'modulo' => 'planeacion']),
									'id' => $key,
									// 'class'=>'text-black',
									'class' => 'btn btn-xs btn-danger',
									'onclick' => "f($key)",
									'data-toggle'=>'tooltip',
									'data-html'=> 'true',
									'data-placement'=>'bottom',
									'title' => '<label>VER ORDEN COMPRA</label>',
									// 'style' => 'border:0; background:transparent',
								]);
							}
						?>

						<hr/>

						<div><label id="listaOrdenescierre"><h5>ORDEN DE TRABAJO #<b><?=$datos['id_orden_trabajo']?></b></h5></label></div>
						<div class="row clearfix"><br/></div>
						<div class="col-md-4 col-xs-12 divTareas">
							<div id = "InformacionTareas" name = "ListaTareas" class="row">
								<?php
									// echo "<pre>->";print_r($data_ot);
									echo Yii::$app->controller->renderPartial('TareasOrden', array(
										'id_orden_trabajo' => $datos['id_orden_trabajo'],
										'proceso' => $proceso,
										'permisos' => $permisos,
										'array_estado' => $array_estado,
										'model' => $data_ot,
										'id_estado_ot' => $data_ultimoestado_ot['id_estado'],
										'array_motivo_descarte' => $array_motivo_descarte,
										'url_listado' => $url,
									), false);
								?>
							</div>
							<div class="row clearfix"></div>
							<div id = "InformacionTaxonomia" name = "InformacionTaxonomia" class="row">
								<div class="col-md-12 col-xs-12">
									<div class="col-md-12 col-xs-12 label-info text-center">
										<label class="">taxonomía tarea seleccionada</label>
										<span class="glyphicon glyphicon-question-sign text-default" data-container="body" data-toggle="popover" data-placement="top" data-html="true" data-trigger="hover" data-content="<label><br/>Se crea en caraterización tareas</label>" data-original-title="<label>Árbol tareas</label>" title=""></span>
									</div>
									<div class="col-md-12 col-xs-12 clearfix"></div>
									<div class="col-md-12 col-xs-12">
										<?php
											echo \yiidreamteam\jstree\JsTree::widget([
												'containerOptions' => [
													'class' => 'data-tree',
													'id' => 'arbol_busqueda_tarea',
													'style' => 'font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important',
												],
												'jsOptions' => [
													'core' => [
														'multiple' => false,
														'data' => [
															'url' => Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftaxonomia_tarea&id_orden_trabajo=0&tar_pol='.$id_tarea_politica,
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
									// echo "<pre>";print_r($informaciontarea['array_tarea']);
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
								<li><a href="#infocomplementaria" data-toggle="tab"><label>Info. Complementaria</label></a></li>
								<li><a href="#evidencias" data-toggle="tab"><label>Evidencias</label></a></li>
								<?php if(isset($permisos[62])){?>
									<li>
										<a id="tabcostos" href="#costos" data-toggle="tab">
											<label>Costos</label>
											<img id="iconoCargandoCosto" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
										</a>
									</li>
								<?php }?>
								<?php if(isset($permisos[63])){?>
									<li><a href="#auditoria" data-toggle="tab"><label>Auditoria</label></a></li>
								<?php }?>
								<?php if(isset($permisos[79])){?>
									<li>
										<a href="#pnc" data-toggle="tab">
											<label>Pnc</label>
											<img id="iconoCargandoPnc" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
										</a>
									</li>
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
												'permisos' => $permisos,
												'proceso' => $proceso,
											), false);
										?>
									</div>
									<div class="col-md-12 col-xs-12"><hr/></div>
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
									<div class="col-md-12 col-xs-12"><hr/></div>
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
									<div class="col-md-12 col-xs-12"><hr/></div>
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
												'array_tareas_asociadas' => $array_tareas_asociadas,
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
													'idordentrabajo' => $datos['id_orden_trabajo'],
													'idtarea' => $id_tarea,
													'array_info_auditoria' => $array_info_auditoria,
													'proceso' => $proceso,
												), true);
											?>
										</div>
									</div>
								<?php }?>

								<?php if(isset($permisos[79])){?>
									<div class="tab-pane" id="pnc">
										<div id = "InformacionPnc" name = "InformacionPnc" class="row">
											<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
										</div>
									</div>
								<?php }?>
							</div>
							<?php if($modo_consulta == 'N'){ ?>
								<div id = "divBtnTarea" class="modal-footer">
									<!-- Este boton por tema de funcionalidad puede ser alterado en el archivo AgregarComplementaria.php-->
									<label><button type = "button" id = "btnGuardarTarea" name = "btnGuardarTarea" class="btn btn-primary btn-xs" onclick = "cargarInfoTAREA()">Guardar tarea</button></label></p>
								</div>
							<?php } ?>
						</div>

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
											// 'value' => $datos['fecha_inicio'], //FECHA MIN OBTENIDA DE LA TAREAS DE LA OT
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
											// 'value' => $datos['fecha_fin'],  //FECHA MAX OBTENIDA DE LA TAREAS DE LA OT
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
									<label class="form-control text-center"><?=$datos['nombre_activo']?></label>
								</div>

								<div class = "col-md-2 col-xs-12">
									<?php
									// echo "<pre>";print_r($data_ultimoestado_ot);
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

									// Se valida permiso para ver kilometraje actual de la OT
									if(!isset($permisos[68]) && json_decode(base64_decode($data_ot))->id_estado != Yii::$app->params["estado_cierre"]){
										$val_variable_ot = 0;
									}
									?>
									<label id = "var_ctrl" name = "var_ctrl-<?=$id_variable_ot?>"><?=$nom_variable_ot?></label>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<br/>
									<?php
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
							<li class="active">
								<a href="#empleadosot" data-toggle="tab">
									<label>Empleados</label>
									<img id="iconoCargandoEmpleadoOT" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
								</a>
							</li>
							<?php if(isset($permisos[67])){?>
								<li>
									<a href="#partesot" data-toggle="tab">
										<label>Partes</label>
										<img id="iconoCargandoParteOT" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
									</a>
								</li>
							<?php }?>
							<li>
								<a href="#herramientasot" data-toggle="tab">
									<label>Herramientas</label>
									<img id="iconoCargandoHerramientaOT" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
								</a>
							</li>
							<li>
								<a href="#infocomplementariaot" data-toggle="tab">
									<label>Información Complementaria</label>
									<img id="iconoCargandoComplementariaOT" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
								</a>
							</li>
							<li>
								<a href="#evidenciasot" data-toggle="tab" class ="">
									<label>Evidencias</label>
									<img id="iconoCargandoEvidenciasOT" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
								</a>
							</li>
							<?php if(isset($permisos[62])){?>
								<li>
									<a id="tabcostosot" href="#costosot" data-toggle="tab">
										<label>Costos</label>
										<img id="iconoCargandoCostoOT" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
									</a>
								</li>
							<?php }?>
							<?php if(isset($permisos[63])){?>
								<li><a href="#auditoriaot" data-toggle="tab"><label>Auditoria</label></a></li>
							<?php }?>
							<?php if(isset($permisos[79])){?>
								<li>
									<a href="#pncot" data-toggle="tab" class ="">
										<label>PNC</label>
										<img id="iconoCargandoPncOT" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
									</a>
								</li>
							<?php }?>
						</ul>

						<!-- Tab panes -->
						<div class="tab-content">
							<div class="tab-pane active" id="empleadosot">
								<div id = "InformacionEmpleadosOt" name = "InformacionEmpleadosOt" class="row">
									<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
								</div>
								<div class="col-md-12 col-xs-12"><hr/></div>
								<div id = "AgregarEmpleadosOt" name = "AgregarEmpleadosOt" class="row">
									<?php
										echo Yii::$app->controller->renderPartial('AgregarEmpleadosOt', array(
											// 'lista_empleados' => $lista_general_empleados,
										));
									?>
								</div>
							</div>
							<?php if(isset($permisos[67])){?>
								<div class="tab-pane" id="partesot">
									<div id = "InformacionPartesOt" name = "InformacionPartesOt" class="row">
										<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
									</div>
									<div class="col-md-12 col-xs-12"><hr/></div>
									<div id = "AgregarPartesOt" name = "AgregarPartesOt" class="row">
										<!--center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center-->
										<?php
											// echo Yii::$app->controller->renderPartial('AgregarPartesOt', array(
												// // 'lista_partes' => $lista_general_partes,
											// ), false);
										?>
									</div>
								</div>
							<?php }?>
							<div class="tab-pane" id="herramientasot">
								<div id = "InformacionHerramientasOt" name = "InformacionHerramientasOt" class="row">
									<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
								</div>
								<div class="col-md-12 col-xs-12"><hr/></div>
								<div id = "AgregarHerramientasOt" name = "AgregarHerramientasOt" class="row">
									<!--center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center-->
									<?php
										// echo Yii::$app->controller->renderPartial('AgregarHerramientasOt', array(
											// // 'lista_herramientas' => $lista_general_herramientas,
										// ), false);
									?>
								</div>
							</div>
							<div class="tab-pane" id="infocomplementariaot">
								<div id = "InformacionComplementariaOt" name = "InformacionComplementariaOt" class="row"></div>
							</div>
							<div class="tab-pane" id="evidenciasot">
								<div id = "InformacionEvidenciasOt" name = "InformacionEvidenciasOt" class="row">
									<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
								</div>
							</div>
							<?php if(isset($permisos[62])){?>
								<div class="tab-pane" id="costosot">
									<div id = "InformacionCostosOt" name = "InformacionCostosOt" class="row">
										<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." ></center>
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
							<?php if(isset($permisos[79])){?>
								<div class="tab-pane" id="pncot">
									<div id = "InformacionPncOt" name = "InformacionPncOt" class="row">
										<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
									</div>
								</div>
							<?php }?>
						</div>
					</div>
				<?php ActiveForm::end(); ?>
				
				<?php if($modo_consulta == 'N'){ ?>
					<div class="modal-footer">
						<label><button type = "button" id = "btnGuardarOT" name = "btnGuardarOT" class="btn btn-primary" onclick = "cargarInfoOT()">Guardar Orden Trabajo</button></label>
					</div>
				<?php } ?>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	var titulo = '<label>EDICIÓN PLANEACIÓN ORDEN DE TRABAJO</label>';
	var array_nota_ayuda = <?php echo json_encode($array_nota_ayuda, JSON_FORCE_OBJECT)?>;
	var proceso = '<?=$proceso?>';
	var es_ejecutor = '<?=$es_ejecutor?>';
	var id_orden_trabajo = <?=$datos['id_orden_trabajo']?>;
	var array_estado = <?php echo json_encode($array_estado, JSON_FORCE_OBJECT)?>;
	var array_partes_guardadas = <?php echo json_encode($array_partes, JSON_FORCE_OBJECT)?>;
	var lista_partes = <?php echo json_encode($lista_partes, JSON_FORCE_OBJECT)?>;
	var lista_partes_refintelig = <?php echo json_encode($lista_partes_refintelig, JSON_FORCE_OBJECT)?>;
	var lista_empleados = <?php echo json_encode($lista_empleados, JSON_FORCE_OBJECT)?>;
	var lista_herramientas = <?php echo json_encode($lista_herramientas, JSON_FORCE_OBJECT)?>;
	var documento = <?php echo json_encode($documento_transaccion, JSON_FORCE_OBJECT)?>;
	var array_alertas = [];
	$(function() {
		if('<?=$modo_consulta?>' == 'S'){
			$('#arbol_busqueda_tarea').css('pointer-events', 'none');
			$('#InformacionTarea').find('input, select, textarea, button').prop('disabled', true);

			$('#InformacionEmpleados').find('input, select, textarea, button').prop('disabled', true);
			$('#divAgregarEmpleados').remove();
			$('#InformacionPartes').find('input, select, textarea, button').prop('disabled', true);
			$('#divAgregarPartes').remove();
			$('#InformacionHerramientas').find('input, select, textarea, button').prop('disabled', true);
			$('#divAgregarHerramientas').remove();
			$('#InformacionComplementaria').find('input, select, textarea, button').prop('disabled', true);
			$('#InformacionAuditoria').find('input, select, textarea, button').prop('disabled', true);
			$('#InformacionPnc').find('input, select, textarea, button').prop('disabled', true);

			$('#InformacionEmpleadosOt').find('input, select, textarea, button').prop('disabled', true);
			$('#AgregarEmpleadosOt').remove();
			$('#InformacionPartesOt').find('input, select, textarea, button').prop('disabled', true);
			$('#AgregarPartesOt').remove();
			$('#InformacionHerramientasOt').find('input, select, textarea, button').prop('disabled', true);
			$('#AgregarHerramientasOt').remove();
			$('#InformacionComplementariaOt').find('input, select, textarea, button').prop('disabled', true);
			$('#InformacionAuditoriaOt').find('input, select, textarea, button').prop('disabled', true);
			$('#InformacionPncOt').find('input, select, textarea, button').prop('disabled', true);
		}

		$('#img_ayuda').click(function () {
			var cad_ayuda = '';
			$.each(array_nota_ayuda, function( index, value ) {
				cad_ayuda+= '<div class="alert alert-info"><span class="glyphicon glyphicon-bell"></span> <label style = "display: contents;">'+value+'</label></div>';
			});
	
			$('#ayuda .modal-body').html(cad_ayuda);

			$('#ayuda').modal('show');
			// // Ocultar cajas para editar fechas en cada registro
			// $('.kv-popover-active').popoverX('hide');
		});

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

			id_select = data.selected;
			text_select = data.node.text;
			// console.log('id_select', id_select);
			// console.log('text_select', text_select);

			// Si la tarea elegida en el arbol es diferente incluida en el ot
			if(<?=$id_tarea_politica?> != id_select){
				$("#loading").removeClass("hide");
				// Consultar información caraterización de la tarea seleccionada en el arbol
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finfotareapolitica'?>',
					type: 'post',
					async: true,
					data: {
						'id_orden_trabajo':id_orden_trabajo,
						'id_tarea': '<?=$id_tarea?>',
						'id_tarea_politica' : id_select
					},
					success: function (data) {
						var result = jQuery.parseJSON( data );
						$.each(result, function (i,v) {
							$('#nomtarea').html(v.detalle_tarea.tarea);
							$('#fecha_inicio_tarea').html(v.detalle_tarea.fecha_inicio);
							$('#fecha_final_tarea').html(v.detalle_tarea.fecha_fin);
							$('#activotarea').html(v.detalle_tarea.activo);
							$('#valor_variable_tarea').html(v.detalle_tarea.valor_variable_control);
							$('#tiempocaracterizacion').html(v.detalle_tarea.tiempo_caracterizacion);

							$('#TbEmpleados tbody').html('');
							$('#TbPartes tbody').html('');
							$('#TbHerramientas tbody').html('');

							var icono = '<span class="<?=Yii::$app->params["iconos"][1]["empleado"]?>"></span>';
							var string = '';
							$.each(v.empleados, function (i1,v1) {
								if(<?=Yii::$app->user->identity->empleado_id?> == i1){
									icono = '<span class="<?=Yii::$app->params["iconos"][1]["empleado"]?> text-warning"></span>';
								}
								var color = "text-black";
								if(v1.aprobado == '0'){
									color = "text-primary";
								}

								// tiempo planeacion
								if(v1.tiempo_planeacion){
									var hora = (parseInt(v1.tiempo_planeacion)<10)?'0'+parseInt(v1.tiempo_planeacion):parseInt(v1.tiempo_planeacion);
									var minutos = ((parseInt(v1.tiempo_planeacion) - hora)*60) < 10?'0'+Math.round((parseInt(v1.tiempo_planeacion) - hora)*60):Math.round((parseInt(v1.tiempo_planeacion - hora))*60);
									tiempo_plan = hora+':'+minutos;
								}

								// tiempo programacion
								if(v1.tiempo_programacion){
									hora = (parseInt(v1.tiempo_programacion)<10)?'0'+parseInt(v1.tiempo_programacion):parseInt(v1.tiempo_programacion);
									minutos = ((parseInt(v1.tiempo_programacion) - hora)*60) < 10?'0'+Math.round((parseInt(v1.tiempo_programacion) - hora)*60):Math.round((parseInt(v1.tiempo_programacion) - hora)*60);
									tiempo_prog = hora+':'+minutos;
								}

								// tiempo ejecucion
								tiempo_ejec = v1.tiempo_ejecucion;
								
								// if(v1.tiempo_ejecucion){
									// hora = (parseInt(v1.tiempo_ejecucion)<10)?'0'+parseInt(v1.tiempo_ejecucion):parseInt(v1.tiempo_ejecucion);
									// minutos = ((parseInt(v1.tiempo_ejecucion) - hora)*60) < 10?'0'+Math.round((v1.tiempo_ejecucion - hora)*60):Math.round((parseInt(v1.tiempo_ejecucion) - hora)*60);
									// tiempo_ejec = hora+':'+minutos;
								// }

								// tiempo cierre
								if(v1.tiempo_cierre){
									hora = (parseInt(v1.tiempo_cierre)<10)?'0'+parseInt(v1.tiempo_cierre):parseInt(v1.tiempo_cierre);
									minutos = ((parseInt(v1.tiempo_cierre) - hora)*60) < 10?'0'+Math.round((parseInt(v1.tiempo_cierre) - hora)*60):Math.round((parseInt(v1.tiempo_cierre) - hora)*60);
									tiempo_cier = hora+':'+minutos;
								}

								string+= "<tr id = "+i+">";
								string+= "<td class = '"+color+"'>"+icono+" <label>"+v1.nombre_empleado+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+tiempo_plan+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+tiempo_prog+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control' style='background-color: #ffffff'>"+tiempo_ejec+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+tiempo_cier+"</label></td>";
								string+= "</tr>";
							});
							$("#TbEmpleados tbody").html(string);

							var icono = '<span class="<?=Yii::$app->params["iconos"][1]["parte"]?>"></span>';
							var string = '';
							$.each(v.partes, function (i1,v1) {
								var color = "text-black";
								if(v1.aprobado == '0'){
									color = "text-primary";
								}

								string+= "<tr id = "+i+">";
								string+= "<td class = '"+color+"'>"+icono+" <label>"+v1.nombre+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+v1.cantidad_inventario+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+v1.cantidad_caracterizacion+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+v1.cantidad_planeacion+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+v1.cantidad_programacion+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control' style='background-color: #ffffff'>"+v1.cantidad_ejecucion+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+v1.cantidad_cierre+"</label></td>";
								string+= "</tr>";
							});
							$("#TbPartes tbody").html(string);

							var icono = '<span class="<?=Yii::$app->params["iconos"][1]["herramienta"]?>"></span>';
							var string = '';
							$.each(v.herramientas, function (i1,v1) {
								var color = "text-black";
								if(v1.aprobado == '0'){
									color = "text-primary";
								}

								string+= "<tr id = "+i+">";
								string+= "<td class = '"+color+"'>"+icono+" <label>"+v1.nombre+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+v1.cantidad_planeacion+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+v1.cantidad_programacion+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control' style='background-color: #ffffff'>"+v1.cantidad_ejecucion+"</label></td>";
								string+= "<td class = '"+color+" text-center'><label class = 'form-control'>"+v1.cantidad_cierre+"</label></td>";
								string+= "</tr>";
							});
							$("#TbHerramientas tbody").html(string);

							// $('#complementaria_estado').html(v.informacioncomplementaria.estado);
							$('#complementaria_politica_manto').html(v.detalle_tarea.politica_mantenimiento);
							$('#complementaria_tiempo_desplazamiento').html(v.detalle_tarea.tiempo_desplazamiento);
							$('#complementaria_tipo_politica').html(v.detalle_tarea.tipo_politica);
							// $('#complementaria_prioridad').html(v.informacioncomplementaria.prioridad);
							$('#complementaria_agrupacion_tarea').html(v.detalle_tarea.agrupacion_tarea);
							$('#complementaria_sintoma').html('');
							$('#complementaria_frecuencia').html(v.detalle_tarea.valor_frecuencia+' '+v.detalle_tarea.frecuencia);
							$('#complementaria_id_causa_inmediata').html('');
							$('#complementaria_id_causa_basica').html('');
							$('#complementaria_id_zona_maquina').html('');
							$('#complementaria_perm_trab').html('');
							$('#complementaria_plan_trab').html('<button type ="button" class="btn btn-default" style ="width:100%" title="Ver archivo" onclick="verdocumento_complementaria('+"'"+v.detalle_tarea.archivo_plan_trabajo+"','"+v.detalle_tarea.extension_archivo+"'"+')"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> <label id = "complementaria_plan_trab">'+v.detalle_tarea.plan_trabajo+'</label></button>');
							$('#complementaria_observacion').html('');
						});
						$("#loading").addClass("hide");
					}
				});
			}

			if(es_ejecutor == 'S'){
				if('<?=$modo_consulta?>' != 'S'){
					crearBtnEjecucion(id_select);
				}
			}else{
				let resp = [];
				resp['success'] = 0;
				resp['msg'] = '<label>No puede ejecutar la tarea seleccionada. <br/><small><b class="text-danger">Debe estar asociado(a) a la tarea</b></small></label>';
				lanzaRespuesta(titulo, resp, false);
			}
		});

		// Si da click en el nodo del arbol que corresponde a la tarea incluida en la ot
		$('#arbol_busqueda_tarea').bind('click.jstree', function (e, data) {
			// console.log(e.target.parentNode.attributes.id.value);
			var id_select = e.target.parentNode.attributes.id.value;
			if(<?=$id_tarea_politica?> == id_select){
				$("#id_tarea").val(idtarea);
				$("#id_tarea_politica").val(id_select);
				$("#form").submit();
			}
		});

		$('#valor_variable_ot').val('<?=$val_variable_ot?>');

		// Validar que la ot no se encuentre cerrada
		$('.AgregaTareaOT').click(function(event) {
			data = [];var cerrada = 'N';
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Festadorden'?>',
				type: 'post',
				dataType: "json",
				async: false,
				data: {
					'id_orden_trabajo' : id_orden_trabajo,
				},
				success: function (data) {
					$('#loading').addClass('hide');
					console.log(data)
					if(data.estado == <?=Yii::$app->params['estado_cierre']?>){
						data['success'] = 0;
						data['msg'] = '<label>No se puede agregar tarea porque ésta orden trabajo se encuentra ya cerrada</label>'; 
						lanzaRespuesta(titulo, data, true);
						$("#NuevaTareaOT").modal('hide');
						cerrada = 'S';
					}
				}
			});

			if(cerrada == 'S'){
				$("#BtnCerrar").attr('onclick', 'location.reload()');
				event.preventDefault(); // Evita el comportamiento predeterminado del enlace
				return false;
			}
		});

		// Cargar por demanda la Informacion de la tarea
		$('a[href="#costos"]').click(function(event) {
			if($('#InformacionCostosOtTar #TbCostos').length == 0){
				CargaInformacionCostosOt(id_orden_trabajo);
			}
		});

		$('a[href="#pnc"]').click(function(event) {
			if($('#InformacionPnc #observacion_no_conformidad').length == 0){
				var idtarea = <?=$id_tarea?>;
				CargaInformacionPnc(id_orden_trabajo, idtarea);
			}
		});

		// Cargar por demanda la Informacion de la ot
		$('a[href="#partesot"]').click(function(event) {
			if($('#InformacionPartesOt #TbPartesOT').length == 0){
				CargaInformacionPartesOt(id_orden_trabajo);
			}

			if($('#AgregarPartesOt div.div_parte_ot').length == 0){
				ConsultaGeneralPartes();
			}
		});

		$('a[href="#herramientasot"]').click(function(event) {
			if($('#InformacionHerramientasOt #TbHerramientasOT').length == 0){
				CargaInformacionHerramientasOt(id_orden_trabajo);
			}

			if($('#AgregarHerramientasOt div.div_herramienta_ot').length == 0){
				ConsultaGeneralHerramientas();
			}
		});

		$('a[href="#infocomplementariaot"]').click(function(event) {
			if($('#InformacionComplementariaOt #estado_ot').length == 0){
				CargaInformacionComplementariaOt(id_orden_trabajo);
			}
		});

		$('a[href="#evidenciasot"]').click(function(event) {
			if($('#InformacionEvidenciasOt #archivo_evidencia_ot').length == 0){
				CargaInformacionEvidenciasOt(id_orden_trabajo);
			}
		});

		$('a[href="#costosot"]').click(function(event) {
			if($('#InformacionCostosOt #TbCostosTar').length == 0){
				CargaInformacionCostosOt(id_orden_trabajo);
			}
		});

		$('a[href="#pncot"]').click(function(event) {
			if($('#InformacionPncOt #observacion_no_conformidad_ot').length == 0){
				CargaInformacionPncOt(id_orden_trabajo);
			}
		});
	
		$('#RegistroAccion button.close').on('click', function () {
			const tree = $('#arbol_busqueda_tarea').jstree(true);
			const seleccion = tree ? tree.get_selected() : [];

			crearBtnEjecucion(seleccion);
		});
	});

	function crearBtnEjecucion(id_tarea_politica){
		$("#loading").removeClass("hide");
		// Consultar estado actual ejecución de la tarea seleccionada en el arbol
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Festadoejecuciontarea'?>',
			type: 'post',
			async: true,
			data: {'id_orden_trabajo':id_orden_trabajo ,'id_tarea' : '<?=$id_tarea?>', 'id_tarea_politica' : id_tarea_politica},
			success: function (data) {
				var btn = '';
				if(data == 'finalizada'){
					btn = '<div id ="btnejecuciontarea" class = "tareafinalizada" onclick = "" style="cursor: not-allowed" data-toggle="tooltip" data-html="true" data-placement="bottom" data-original-title="<label>Tarea ya finalizada</label>"><label style ="cursor: not-allowed">tarea finalizada</label></div>';
				}
				if(data == 'sin iniciar'){
					btn = '<div id ="btnejecuciontarea" class="tareasininiciar" onclick = "registrarAccion(<?=$id_causa_parada_tarea?>)" style="cursor: pointer" data-toggle="tooltip" data-html="true" data-placement="bottom" data-original-title="<label>Dar Inicio a tarea</label>"><label style="cursor: pointer">iniciar tarea</label></div>';
				}
				if(data == 'inicializada'){
					btn = '<div id ="btnejecuciontarea" class = "tareasejecucion" onclick = "registrarAccion(<?=$id_causa_parada_tarea?>)" style ="cursor: pointer" data-toggle="tooltip" data-html="true" data-placement="bottom" data-original-title="<label>Parar tarea en ejecución</label>"><label style ="cursor: pointer">parar tarea</label></div>';
				}
				if(data == 'reiniciar'){
					btn = '<div id ="btnejecuciontarea" class = "tareasparadas" onclick = "registrarAccion(<?=$id_causa_parada_tarea?>)" style ="cursor: pointer" data-toggle="tooltip" data-html="true" data-placement="bottom" data-original-title="<label>Reiniciar tarea parada</label>"><label style ="cursor: pointer">reiniciar tarea</label></div>';
				}
				$('#labelbtnEjecucion').html(btn);
				$('[data-toggle="tooltip"]').tooltip();
				$("#loading").addClass("hide");
			}
		});
	}

	function registrarAccion(id_causa_parada_tarea){
		$('#btnejecuciontarea').remove();
		$('#RegistroAccion').modal('show');
		$('#label_tarea_ejecucion').html('<h5><label>Tarea <em>'+text_select+'</em></label></h5>');
		$('#RegistroAccion .modal-dialog .modal-footer').html('<button type="button" id="BtnRegistrarAccion" onclick="guardarAccion('+id_causa_parada_tarea+')" class="btn btn-success"><span class="glyphicon glyphicon-ok"></span> Guardar</button>');
	}

	function guardarAccion(id_causa_parada_tarea){
		var $btn = $('#BtnRegistrarAccion').button('loading');
		setTimeout(function(){
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcrearaccionejecucion'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {
					'id_orden_trabajo': id_orden_trabajo,
					'id_tarea': '<?=$id_tarea?>',
					'id_causa_parada_tarea_actual': id_causa_parada_tarea, 
					'id_causa_parada_tarea_nueva': $('#id_causa_parada').val(), 
					'id_tarea_politica': id_select,
					'empleado_id': '<?=Yii::$app->user->identity->empleado_id?>',
					'proceso' : proceso,
				},
				success: function (resp) {// console.log(resp['success']);
					$btn.button('reset');
					$('#RegistroAccion').modal('hide');
					if(resp['success'] == 0){
						const tree = $('#arbol_busqueda_tarea').jstree(true);
						const seleccion = tree ? tree.get_selected() : [];
						crearBtnEjecucion(seleccion);						

						lanzaRespuesta(titulo, resp, false);
					}else{
						lanzaRespuesta(titulo, resp);

						const $btn = $('#BtnCerrar');
						const old = $btn.attr('onclick') || '';

						const appended = (old.trim().replace(/;?$/, ';') + "$('#loading').removeClass('hide');");
						$btn.attr('onclick', appended);
					}
				}
			});
		}, 30);
	}

	// document.addEventListener("DOMContentLoaded", function() {
		// // Aquí puedes ejecutar las funciones que desees después de que se haya cargado la página
		// console.log("La página ha cargado completamente.");

	// });

	function calculo_valor_limite_varctrl_menor(){
		// console.log('data_valores_variables_ctrl ', data_valores_variables_ctrl);
		var dif_dias =  diasEntreFechas(data_valores_variables_ctrl.fecha_inferior, $('#fecha_inicio_tarea').val());
		// valor_limite_varctrl_menor = dif_dias * data_valores_variables_ctrl.iedKms + parseFloat(data_valores_variables_ctrl.ValorActu);
		valor_limite_varctrl_menor = parseFloat(data_valores_variables_ctrl.ValorActu);

		// console.log('fecha_inferior ', data_valores_variables_ctrl.fecha_inferior);
		// console.log('fecha_inicio_tarea ', $('#fecha_inicio_tarea').val());	
		// console.log('dif_dias ', dif_dias);			
		// console.log('ied ', data_valores_variables_ctrl.iedKms)
		// console.log('valor_variable ', data_valores_variables_ctrl.ValorActu);
		// console.log('valor_limite_varctrl_menor ',valor_limite_varctrl_menor);
	}

	// Elegir la primera tarea y su taxonomia al terminar de cargar la pagina
	window.onload = function() {
		idtarea = <?=$id_tarea?>;
		tar_pol = <?=$id_tarea_politica?>;
		$('#radioTarea'+idtarea).prop("checked", true)
		
		$("#loading").addClass("hide");

		// Validar si la orden ya esta cerrada
		validarEstadoOT(id_orden_trabajo);

		// CargarAllData(tar_pol, idtarea);

		// Calcular valor minino de la variable control aceptada según la fecha dada
		calculo_valor_limite_varctrl_menor();

		// // // Ésta información se cargará en la vista InformacionTaxonomia
		// // ConsultaTaxonomiaTarea(id_orden_trabajo, tar_pol);

		// Ésta información se cargará en la vista informacionPnc
		CargaInformacionPnc(id_orden_trabajo, idtarea);

		// // // Filtrar solo los cargos de la tarea seleccionada
		// // ListaInformacionEmpleado(tar_pol);

		// // // Filtrar solo las partes de la tarea seleccionada
		// // ListaInformacionParte(tar_pol);

		// // // Filtrar solo las herramientas de la tarea seleccionada
		// // ListaInformacionHerramientas(tar_pol);

		// // Ésta información se cargará en la vista informacionEmpleado ot
		// CargaInformacionEmpleadoOt(id_orden_trabajo);

		// // Ésta información se cargará en la vista informacionPartes Ot
		// CargaInformacionPartesOt(id_orden_trabajo);

		// // Ésta información se cargará en la vista informacionHerramienta Ot
		// CargaInformacionHerramientasOt(id_orden_trabajo);

		// // Ésta información se cargará en la vista InformacionComplementaria Ot
		// CargaInformacionComplementariaOt(id_orden_trabajo);

		// // Ésta información se cargará en la vista informacionEvidencias Ot
		// CargaInformacionEvidenciasOt(id_orden_trabajo);

		// // Ésta información se cargará en la vista informacionPnc Ot
		// CargaInformacionPncOt(id_orden_trabajo);

		// Ésta información se cargará en la vista informacionCostos Ot
		CargaInformacionCostosOt(id_orden_trabajo);

		// // ConsultaGeneralEmpleados();

		// // ConsultaGeneralPartes();

		// // ConsultaGeneralHerramientas();

		CargaInformacionEmpleadoOt(id_orden_trabajo);
	};

	function ConsultaTaxonomiaTarea(id_orden_trabajo, tar_pol){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformaciontaxonomiatarea'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_orden_trabajo':id_orden_trabajo ,'tar_pol' : tar_pol},
			success: function (data) {
				$('#InformacionTaxonomia').html(data);
			}
		});
	}

	var nro_peticiones_pnc = 0;
	function CargaInformacionPnc(id_orden_trabajo, idtarea){
		$('#iconoCargandoPnc').removeClass('hide');

		setTimeout(function(){
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionpnc'?>',
				type: 'post',
				// dataType: "html",
				async: true,
				timeout: 2000, // Timeout set to 2 seconds
				data: {
					'idordentrabajo': id_orden_trabajo, 
					'idtarea': idtarea, 
					'proceso' : '<?=$proceso?>', 
					'permisos' : '<?=json_encode($permisos)?>'
				},
				success: function (data) {
					$('#InformacionPnc').html(data);
					$('#iconoCargandoPnc').addClass('hide');
				},
				error: function(xhr, status, error) {
					// console.log('Error en la solicitud:');
					// console.log('XHR:', xhr);
					// console.log('Estado:', status);
					// console.log('Error:', error);
					if(nro_peticiones_pnc <= 2){
						CargaInformacionPnc(id_orden_trabajo, idtarea);
					}else{
						data = [];
						data['success'] = 0;
						data['msg'] = '<label>Problemas de conexión con sistema Integrado(SIESA). No se pudo cargar información PNC Tarea.</label>';
						lanzaRespuesta(titulo, data);return false;
					}
					nro_peticiones_pnc++; 
				}
			});
		}, 0);
	}

	function CargaInformacionEmpleadoOt(id_orden_trabajo){
		$('#iconoCargandoEmpleadoOT').removeClass('hide');

		// Informacion empleados
		setTimeout(function(){
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionempleadoot'?>',
				type: 'post',
				// dataType: "html",
				async: true,
				data: {'id_orden_trabajo': id_orden_trabajo, 'proceso' : proceso},
				success: function (data) {
					$('#InformacionEmpleadosOt').html(data);
					$('#iconoCargandoEmpleadoOT').addClass('hide');
				}
			});
		}, 0);
	}

	function CargaInformacionPartesOt(id_orden_trabajo){
		$('#iconoCargandoParteOT').removeClass('hide');

		// Informacion partes ot
		setTimeout(function(){
			return new Promise(resolve => {
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionpartesot'?>',
					type: 'post',
					// dataType: "html",
					async: false,
					data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : proceso},
					success: function (data) {
						$('#InformacionPartesOt').html(data);
						$('#iconoCargandoParteOT').addClass('hide');
					}
				});

				resolve();
			});
		}, 0);
	}

	function CargaInformacionHerramientasOt(id_orden_trabajo){
		$('#iconoCargandoHerramientaOT').removeClass('hide');		

		// Informacion Herramientas ot
		setTimeout(function(){
			return new Promise(resolve => {
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionherramientasot'?>',
					type: 'post',
					// dataType: "html",
					async: false,
					data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : proceso},
					success: function (data) {
						$('#InformacionHerramientasOt').html(data);
						$('#iconoCargandoHerramientaOT').addClass('hide');
					}
				});

				resolve();
			});
		}, 0);
	}

	function CargaInformacionComplementariaOt(id_orden_trabajo){
		$('#iconoCargandoComplementariaOT').removeClass('hide');

		// Informacion evidencias
		setTimeout(function(){
			return new Promise(resolve => {
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacioncomplementariaot'?>',
					type: 'post',
					// dataType: "html",
					async: false,
					data: {'id_orden_trabajo':id_orden_trabajo},
					success: function (data) {
						$('#InformacionComplementariaOt').html(data);
						$('#iconoCargandoComplementariaOT').addClass('hide');
					}
				});

				resolve();
			});
		}, 0);
	}	

	function CargaInformacionEvidenciasOt(id_orden_trabajo){
		$('#iconoCargandoEvidenciasOT').removeClass('hide');
		
		// Informacion evidencias
		setTimeout(function(){
			return new Promise(resolve => {
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionevidenciasot'?>',
					type: 'post',
					// dataType: "html",
					async: false,
					data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : '<?=$proceso?>', 'permisos' : '<?=$permisos?>'},
					success: function (data) {
						$('#InformacionEvidenciasOt').html(data);
						$('#iconoCargandoEvidenciasOT').addClass('hide');
					}
				});

				resolve();
			});
		}, 0);
	}

	var nro_peticiones_pnc_ot = 0;
	function CargaInformacionPncOt(id_orden_trabajo){
		$('#iconoCargandoPncOT').removeClass('hide');

		setTimeout(function(){
			return new Promise(resolve => {
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionpncot'?>',
					type: 'post',
					// dataType: "html",
					async: false,
					timeout: 2000, // Timeout set to 2 seconds
					data: {'id_orden_trabajo': id_orden_trabajo, 'proceso' : '<?=$proceso?>', 'permisos' : '<?=json_encode($permisos)?>'},
					success: function (data) {
						$('#InformacionPncOt').html(data);
						$('#iconoCargandoPncOT').addClass('hide');
					},
					error: function(xhr, status, error) {
						// console.log('Error en la solicitud:');
						// console.log('XHR:', xhr);
						// console.log('Estado:', status);
						// console.log('Error:', error);
						if(nro_peticiones_pnc_ot <= 2){
							CargaInformacionPncOt(id_orden_trabajo);
						}else{
							data = [];
							data['success'] = 0;
							data['msg'] = '<label>Problemas de conexión con sistema Integrado(SIESA). No se pudo cargar información PNC OT.</label>';
							lanzaRespuesta(titulo, data);return false;
						}
						nro_peticiones_pnc_ot++; 
					}
				});

				resolve();
			});
		}, 0);
	}

	var nro_peticiones_costos = 0;
	function CargaInformacionCostosOt(id_orden_trabajo){
		$('#iconoCargandoCosto').removeClass('hide');
		$('#iconoCargandoCostoOT').removeClass('hide');
		
		setTimeout(function(){
			return new Promise(resolve => {
				var nro_peticiones = 0;
				// Informacion costos ot
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacioncostosot'?>',
					type: 'post',
					// dataType: "html",
					async: true,
					timeout: 4000, // Timeout set to 4 seconds
					data: {
						'id_orden_trabajo':id_orden_trabajo,
						'id_tarea':<?=$id_tarea?>,
						'proceso' : '<?=$proceso?>', 
						'permisos':'<?=json_encode($permisos)?>'
					},
					success: function (data) {
						var data = JSON.parse(data);
						// console.log('costos ',data.ot);
						$('#InformacionCostosOt').html(data.ot);
						$('#InformacionCostosOtTar').html(data.tarea);
						$('#iconoCargandoCosto').addClass('hide');
						$('#iconoCargandoCostoOT').addClass('hide');
					},
					error: function(xhr, status, error) {
						// console.log('Error en la solicitud:');
						// console.log('XHR:', xhr);
						// console.log('Estado:', status);
						// console.log('Error:', error);
						if(nro_peticiones_costos <= 2){
							CargaInformacionCostosOt(id_orden_trabajo);
						}else{
							console.log('<label>Problemas de conexión con sistema Integrado(SIESA).</label>');
							data = [];
							data['success'] = 0;
							data['msg'] = '<label>Problemas de conexión con sistema Integrado (SIESA). No se pudo cargar costos asociados.</label>';
							lanzaRespuesta(titulo, data);return false;
						}
						nro_peticiones_costos++;
					}
				});

				resolve();
			});
		}, 0);
	}

	function ConsultaGeneralEmpleados(){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformaciongeneralempleados'?>',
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
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformaciongeneralpartes'?>',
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
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformaciongeneralherramientas'?>',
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
	function cargarInfoTAREA(){
		const promises = [];
		// if($('#InformacionPartesOt #TbPartesOT').length == 0){
			// promises.push(CargaInformacionPartesOt(id_orden_trabajo));
		// }

		// if($('#InformacionHerramientasOt #TbHerramientasOT').length == 0){
			// promises.push(CargaInformacionHerramientasOt(id_orden_trabajo));
		// }

		// if($('#InformacionComplementariaOt #estado_ot').length == 0){
			// promises.push(CargaInformacionComplementariaOt(id_orden_trabajo));
		// }

		// if($('#InformacionEvidenciasOt #archivo_evidencia_ot').length == 0){
			// promises.push(CargaInformacionEvidenciasOt(id_orden_trabajo));
		// }

		if($('#InformacionCostosOt #TbCostos').length == 0){
			promises.push(CargaInformacionCostosOt(id_orden_trabajo));
		}

		if($('#InformacionPnc #observacion_no_conformidad').length == 0){
			promises.push(CargaInformacionPnc(id_orden_trabajo));
		}

		Promise.all(promises)
		.then(() => {
			// Todas las funciones se han ejecutado correctamente
			guardarTarea();
		})
		.catch(error => {
			// Manejar errores si alguna promesa es rechazada
			console.error('Error:', error);
		});
	}

	function guardarTarea(){
		var $btn = $('#btnGuardarTarea').button('loading');
		$('#loading').removeClass('hide');
		// console.log('lista_empleados_agregados', lista_empleados_agregados);
		// console.log('lista_partes_agregadas', lista_partes_agregadas);
		// console.log('lista_herramientas_agregadas', lista_herramientas_agregadas);

		// Validar que se haya realizado la consulta de la Informacion del PNC
		var data = [];
		if (typeof fuera_garantia !== 'undefined') {
			// La variable fuera_garantia está definida, puedes utilizarla aquí
			console.log("La variable fuera_garantia está definida:", fuera_garantia);
		} else {
			// La variable fuera_garantia no está definida
			console.log("La variable fuera_garantia no está definida");
			if($('#InformacionPnc #observacion_no_conformidad').length == 0){
				data['success'] = 0;
				data['msg'] = '<label>Por favor revise la pestaña PNC de la tarea.</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo, data);return false;
			}
		}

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
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}

					array_empleados[$('#id_empleado-'+e).val()] = array_aux;
				}
			}
		}

		array_partes = [];array_partes_refintelig = [];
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
			array_partes_refintelig[array_partes_refintelig.length] = lista_partes_agregadas[this.id]['referencia_inteligente'];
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
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}

					array_partes[$('#id_parte-'+e).val()] = array_aux;
					array_partes_refintelig[array_partes_refintelig.length] = lista_partes_refintelig[$('#id_parte-'+e).val()];
				}
			}
		}

		if(validarDuplicadosArray(array_partes_refintelig).length > 0){
			data['success'] = 0;
			data['msg'] = '<label>NO SE PUEDE ASOCIAR PARTES IGUALES CON DIFERENTE EXTENSIÓN A LA TAREA.</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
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
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}

					array_herramientas[$('#id_herramienta-'+e).val()] = array_aux;
				}
			}
		}

		var datos_completos = 'S';
		$(".requeridoComplementaria").each(function() {
			if(!$(this).val()){
				datos_completos = 'N';
			}
		});
		if(datos_completos == 'N'){
			data['success'] = 0;     
			data['msg'] = '<label>Complete la información complementaria de la tarea</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}
		array_complementaria = [];
		$("div#InformacionComplementaria").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON')
				array_complementaria[array_complementaria.length] = $(this).attr('id')+' => '+$(this).val();
		});

		var datos_completos = 'S';var campos_diligenciados = 'N';
		$("div#InformacionAuditoria").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON'){
				// console.log('InformacionAuditoria : ',$(this).context.attributes.id.value, 'valor : ',$(this).val(), 'requerido : ',$(this).hasClass("requeridoAuditoria"));
				if($(this).hasClass("requeridoAuditoria") && !$(this).val()){
					datos_completos = 'N';
				}
				
				if($(this).val()){
					campos_diligenciados = 'S';
				}
			}
		});
		if(datos_completos == 'N' && campos_diligenciados == 'S'){
			data['success'] = 0;
			data['msg'] = '<label>Complete la información de la auditoria para la tarea</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}

		// Se valida si por lo menos hay un campo con Información
		var tipovalidacion = 'opcional';
		if(validarPnc(tipovalidacion) == 'N'){
			data['success'] = 0;
			data['msg'] = '<label>Complete la información del PNC para la tarea</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}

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
				array_partes[array_partes.length] = index+';'+String(value.cantidad_planeacion).replace(/,/g, '')+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+value.cantidad_cierre+';'+value.aprobado+';'+value.proceso;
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

		// fecha digitada no puede ser menor a hoy menos dias_anticipacion dias
		var dias_anticipacion = <?=Yii::$app->params['dias_anticipacion_fecha_inicio_tarea']?>;
		if(diasEntreFechas(sumarDias(ahora(), (dias_anticipacion*-1)), $('#fecha_inicio_tarea').val())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha inicio dada <em>'+$('#fecha_inicio_tarea').val()+'</em> para la tarea, es menor a hoy menos '+dias_anticipacion+' días.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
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
		if(parseFloat(valor_ultima_ejecucion) >= parseFloat($('#valor_variable_tarea').val().replace(/,/g, ''))){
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
			data['msg'] = msg+'<label> a la tarea y orden de trabajo.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
        }

		if('<?=$id_politica?>' == '<?=Yii::$app->params['politicas_manto']['MCO']?>'){
			// Para tareas de politica correctiva
			var duracion = Math.floor(diasEntreFechas(fecha_anterior_ejecucion_tarea, $('#fecha_inicio_tarea').val()));
			console.log('if ',parseFloat(duracion),'<',parseFloat(valor_garantia));

			if(parseFloat(duracion)<parseFloat(valor_garantia)){
				var tipovalidacion = 'obligatoria'; 
				if(validarPnc(tipovalidacion) == 'N'){
					data['success'] = 0;
					data['msg'] = '<label>Debe completar la información para la pestaña PNC de la tarea.</label>';
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo, data);return false;
				}
			}
		}else{
			var duracion = Math.floor(diasEntreFechas(fecha_anterior_ejecucion_tarea, $('#fecha_inicio_tarea').val()));
			// console.log('if ',parseFloat(duracion),'<',parseFloat(valor_garantia));
			if(parseFloat(duracion)<parseFloat(valor_garantia)){
				var tipovalidacion = 'obligatoria'; 
				if(validarPnc(tipovalidacion) == 'N'){
					data['success'] = 0;
					data['msg'] = '<label>Debe completar la información para la pestaña PNC de la tarea.</label>';
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo, data);return false;
				}
			}
		}

		var duracion = parseFloat($('#valor_variable_tarea').val().replace(/,/g, '')) - parseFloat(valor_ultima_ejecucion);
		if(parseFloat(duracion)<parseFloat(frecuencia_tarea)){
			$("#loading").addClass("hide");
			var rendimiento = Math.round((parseFloat(duracion)*100)/parseFloat(frecuencia_tarea));
			// alert(frecuencia_tarea);alert(duracion); alert(rendimiento);
			// if(rendimiento < 80){
				lanzaConfirmacion(titulo,'<label>Esta planeando la tarea con <em>'+duracion+' '+nombre_variable+'</em>. La frecuencia es de <em>'+frecuencia_tarea+'</em>.<br>¿Desea continuar?</label>', 'confirmarTarea()');
				$("#BtnCerrar").attr('onclick', 'reset()');
			// }else{
				// setTimeout(function(){ guardar($btn, $('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val(), $("div#InformacionTarea div#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_tarea').val(), 'TAREA', array_empleados, array_partes, array_herramientas, array_complementaria) }, 3);
			// }
		}else{
			setTimeout(function(){ guardar($btn, $('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val(), $("div#InformacionTarea div#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_tarea').val(), 'TAREA', array_empleados, array_partes, array_herramientas, array_complementaria) }, 3);
		}
	}

	function confirmarTarea(){
		var $btn = $('#btnGuardarTarea').button('loading');
		guardar($btn, $('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val(), $("div#InformacionTarea div#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_tarea').val(), 'TAREA', array_empleados, array_partes, array_herramientas, array_complementaria);
		// $('#myModal').modal('hide');
	}
	
	function reset($btn){
		$('#btnGuardarTarea').button('reset');
	}

	function cargarInfoOT(){
		$('#ModalCargando').modal('show');
		$('#ModalCargando #updateModalContent').html('');

		const promises = [];
		ajaxObservable.notifyObservers('<label class="text-warning">Consultado información partes ot <span class="glyphicon glyphicon glyphicon-search" aria-hidden="true"></span></label><br/>');
		setTimeout(function(){
			if($('#InformacionPartesOt #TbPartesOT').length == 0){
				promises.push(CargaInformacionPartesOt(id_orden_trabajo));
			}
			ajaxObservable.notifyObservers('<label class="text-success">Consulta información partes ot realizada <span class="glyphicon glyphicon-ok" aria-hidden="true"></span></label><br/>');
		}, 1);

		ajaxObservable.notifyObservers('<label class="text-warning">Consultado información herramientas ot <span class="glyphicon glyphicon glyphicon-search" aria-hidden="true"></span></label><br/>');
		setTimeout(function(){
			if($('#InformacionHerramientasOt #TbHerramientasOT').length == 0){
				promises.push(CargaInformacionHerramientasOt(id_orden_trabajo));
			}
			ajaxObservable.notifyObservers('<label class="text-success">Consulta información herramientas ot realizada <span class="glyphicon glyphicon-ok" aria-hidden="true"></span></label><br/>');
		}, 1);

		ajaxObservable.notifyObservers('<label class="text-warning">Consultado información complementaria ot <span class="glyphicon glyphicon glyphicon-search" aria-hidden="true"></span></label><br/>');
		setTimeout(function(){
			if($('#InformacionComplementariaOt #estado_ot').length == 0){
				promises.push(CargaInformacionComplementariaOt(id_orden_trabajo));
			}
			ajaxObservable.notifyObservers('<label class="text-warning">Consulta información complementaria ot realizada <span class="glyphicon glyphicon glyphicon-ok" aria-hidden="true"></span></label><br/>');
		}, 1);

		ajaxObservable.notifyObservers('<label class="text-warning">Consultado información evidencias ot <span class="glyphicon glyphicon glyphicon-search" aria-hidden="true"></span></label><br/>');
		setTimeout(function(){
			if($('#InformacionEvidenciasOt #archivo_evidencia_ot').length == 0){
				promises.push(CargaInformacionEvidenciasOt(id_orden_trabajo));
			}
			ajaxObservable.notifyObservers('<label class="text-warning">Consulta información evidencias ot realizada <span class="glyphicon glyphicon glyphicon-ok" aria-hidden="true"></span></label><br/>');
		}, 1);

		ajaxObservable.notifyObservers('<label class="text-warning">Consultado información costos ot realizada <span class="glyphicon glyphicon glyphicon-search" aria-hidden="true"></span></label><br/>');
		setTimeout(function(){
			if($('#InformacionCostosOt #TbCostosTar').length == 0){
				promises.push(CargaInformacionCostosOt(id_orden_trabajo));
			}
			ajaxObservable.notifyObservers('<label class="text-warning">Consulta información costos ot realizada <span class="glyphicon glyphicon glyphicon-ok" aria-hidden="true"></span></label><br/>');
		}, 1);

		ajaxObservable.notifyObservers('<label class="text-warning">Consultado información pnc ot realizada <span class="glyphicon glyphicon glyphicon-search" aria-hidden="true"></span></label><br/>');
		setTimeout(function(){
			if($('#InformacionPncOt #observacion_no_conformidad_ot').length == 0){
				promises.push(CargaInformacionPncOt(id_orden_trabajo));
			}
			ajaxObservable.notifyObservers('<label class="text-warning">Consulta información pnc ot realizada <span class="glyphicon glyphicon glyphicon-ok" aria-hidden="true"></span></label><br/>');
		}, 1);

		setTimeout(function(){
			Promise.all(promises)
			.then(() => {
				// Todas las funciones se han ejecutado correctamente
				$('#ModalCargando').modal('hide');
				guardarOT();
			})
			.catch(error => {
				// Manejar errores si alguna promesa es rechazada
				console.error('Error:', error);
			});
		}, 1);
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
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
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
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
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
					data['msg'] = '<label>La herramienta <em class = "text-danger">'+$("#id_herramienta_ot-"+e+" option:selected" ).text()+'</em> ya está asignada a la orden de trabajo.</label>';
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
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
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

		datos_completos = 'S';
		campos_diligenciados = 'N';
		$("div#InformacionAuditoriaOt").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON'){
				// console.log('InformacionAuditoria : ',$(this).context.attributes.id.value, 'valor : ',$(this).val(), 'requerido : ',$(this).hasClass("requeridoAuditoriaOt"));
				if($(this).hasClass("requeridoAuditoriaOt") && !$(this).val()){
					datos_completos = 'N';
				}
				
				if($(this).val()){
					campos_diligenciados = 'S';
				}
			}
		});

		if(datos_completos == 'N' && campos_diligenciados == 'S'){
			data['success'] = 0;
			data['msg'] = '<label>Complete la información de la auditoria para la orden de trabajo</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}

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
				array_partes_ot[array_partes_ot.length] = index+';'+(value.cantidad_planeacion.replace(/,/g, ''))+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+value.cantidad_cierre+';'+value.aprobado+';'+value.proceso;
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
		
		setTimeout(function(){ guardar($btn, $('#fecha_inicio_ot').val(), $('#fecha_final_ot').val(), $("div#InformacionOrden label#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_ot').val(), 'OT', array_empleados_ot, array_partes_ot, array_herramientas_ot, array_complementaria_ot) }, 3);
	}

	function guardar($btn, fecha_inicio, fecha_final, id_variable, valor_variable, bloque, array_empleados = null, array_partes = null, array_herramientas = null, array_complementaria = null){
		// console.log('array_empleados', array_empleados);
		// console.log('array_partes', array_partes);
		// console.log('array_herramientas', array_herramientas);
		// console.log('array_complementaria', array_complementaria);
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

		// Si la accion esta marcada con no genera pnc. No se realiza validación campos pestaña pnc
		var array_pnc = [];
		var array_pnc_ot = [];
		if(generar_pnc == 1){
			$("div#InformacionPnc").find(':input').each(function() {
				if($(this).attr('id') && $(this)[0].tagName != 'BUTTON'){
					var array_archivos = '';
					if($(this).attr('type') == 'file'){
						// Capturar evidencias PNC
						$("div#divPncTarea div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
							var id = $(this).context.attributes.id.value;
							var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
							// console.log('id ',id, 'nombre ',nombre);
							// Capturar los archivos que se agregaron en la edición que se esta realizando
							$('#'+id+' div.file-thumbnail-footer div.file-upload-indicator').each(function(){
								// console.log('this 2', this);
								array_archivos+= nombre+'=>>)';
							});
						});

						var val = $(this).attr('id')+' => '+array_archivos;
					}else{
						var val = $(this).attr('id')+' => '+$(this).val();
					}

					array_pnc[array_pnc.length] = val;
				}
			});
			
			$("div#InformacionPncOt").find(':input').each(function() {
				if($(this).attr('id') && $(this)[0].tagName != 'BUTTON'){
					array_pnc_ot[array_pnc_ot.length] = $(this).attr('id')+' => '+$(this).val();
				}
			});
		}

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
		data_file.append('array_auditoria', array_auditoria.join('<||>'));
		data_file.append('array_auditoria_ot', array_auditoria_ot.join('<||>'));
		data_file.append('array_pnc', array_pnc.join('<||>'));
		data_file.append('array_pnc_ot', array_pnc_ot.join('<||>'));

		// Guardar información
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardarinformacionot'?>',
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

	function AgregarTarea(){
		$('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Festadorden'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
                'id_orden_trabajo' : id_orden_trabajo,
            },
            success: function (data) {
				$('#loading').addClass('hide');
				// console.log(data)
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

	var nro_peticiones_duraciontarea = 0;
	function GenerarROT(id_ot){
		$('#ModalCargando').modal('show');
		$('#ModalCargando #updateModalContent').html('');
		ajaxObservable.notifyObservers('<label class="text-warning">Consultado duraciones partes orden de trabajo  <span class="glyphicon glyphicon glyphicon-search" aria-hidden="true"></span></label><br/>');

		setTimeout(function(){
			// Consultar duraciones de las tareas ot
			var listatareas = '';
			$('input[name=radioTarea]').each(function() {
				obj = $(this).prop("id").split('radioTarea')[1];
				tar_pol = $(this).attr("data-tpolitica");
				// console.log('radio = ', obj,' ; ',tar_pol);
				nro_peticiones_duraciontarea = 0;
				if($(this).attr("data-estado") != 'finalizada'){
					// Consultarduraciontarea(obj, tar_pol);
					listatareas+=obj+',';
				}
			});
			array_alertas = [];
			if(listatareas){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finfoduracionlistapartetarea'?>',
					type: 'post',
					dataType: "json",
					async: false,
					timeout: 1000, // Timeout set to 1 seconds
					data: {
						'listatareas' : listatareas,
					},
					beforeSend: function() {
						// // Esta función se ejecutará justo antes de enviar la solicitud
						// console.log('Enviando solicitud calculo duracion id_tarea ...',id_tarea);
					},
					success: function (data) {
						// console.log('GenerarROT data ',data);
						$.each(data, function(id, dt) {
							var array = [];
							if(dt.duracion<dt.frecuencia){
								array['duracion'] = dt.duracion;
								array['nombre_tarea'] = dt.nombre_tarea;
								array['nombre_variable'] = dt.variable_control;
								array['frecuencia_tarea'] = dt.frecuencia;
								array_alertas[array_alertas.length] = array;
							}
						});
					},
					error: function(xhr, status, error) {
						// console.log('Error en la solicitud:');
						// console.log('XHR:', xhr);
						// console.log('Estado:', status);
						// console.log('Error:', error);
						if(nro_peticiones_duraciontarea <= 2){
							// Consultarduraciontarea(id_tarea, tar_pol);
						}else{
							console.log('<label>Problemas con la consulta duración tarea.</label>');
							data = [];
							data['success'] = 0;
							data['msg'] = '<label>Problemas con la consulta duración tarea.</label>';
							lanzaRespuesta(titulo, data);return false;
						}
						nro_peticiones_duraciontarea++;
					}
				});
			}

			ajaxObservable.notifyObservers('<label class="text-success">Consulta duraciones partes orden de trabajo realizada <span class="glyphicon glyphicon-ok" aria-hidden="true"></span></label><br/>');
			setTimeout(function(){ CrearDocumentoROT(id_ot) }, 2);
		}, 0);
	}

	function GenerarROTHTAS(id_ot){
		$('#ModalCargando').modal('show');
		$('#ModalCargando #updateModalContent').html('');
		ajaxObservable.notifyObservers('<label class="text-warning">Creando formato documento ROT herramientas <span class="glyphicon glyphicon-file" aria-hidden="true"></span></label><br/>');

		data = [];
		array_htas = [];
		// Herramientas asociadas a la tarea seleccionada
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
			array_htas[this.id] = array_aux;
		});

		for(var e = 0; e < <?=Yii::$app->params['herramientasxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_herramienta-'+e).val()){
				if(array_htas[$('#id_herramienta-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La parte <em class = "text-danger">'+$("#id_herramienta-"+e+" option:selected" ).text()+'</em> ya está asignada a la tarea.</label>';          
					event.preventDefault();
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['herramientasxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidad-'+e).val():'0';			

					if(typeof lista_herramientas_agregadas !== "undefined" && lista_herramientas_agregadas[$('#id_herramienta-'+e).val()]){
						array_aux['aprobado'] = lista_herramientas_agregadas[$('#id_herramienta-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}

					array_htas[$('#id_herramienta-'+e).val()] = array_aux;
				}
			}
		}

		// Herramientas asociadas a la ot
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
			array_htas[this.id] = array_aux;
		});

		for(var e = 0; e < <?=Yii::$app->params['herramientasxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_herramienta_ot-'+e).val()){
				if(array_htas[$('#id_herramienta_ot-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La parte <em class = "text-danger">'+$("#id_herramienta_ot-"+e+" option:selected" ).text()+'</em> ya está asignada a la tarea.</label>';          
					event.preventDefault();
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['herramientasxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidad-'+e).val():'0';			

					if(typeof lista_herramientas_agregadas_ot !== "undefined" && lista_herramientas_agregadas_ot[$('#id_herramienta_ot-'+e).val()]){
						array_aux['aprobado'] = lista_herramientas_agregadas_ot[$('#id_herramienta_ot-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}

					array_htas[$('#id_herramienta_ot-'+e).val()] = array_aux;
				}
			}
		}

		var cantidad_valida = 'S';var msg = '';
		$.each(array_htas, function(idherramienta, dherramienta) {	
			if(typeof dherramienta !== 'undefined'){
				if(dherramienta.proceso == proceso){
					// console.log('proceso ', dherramienta['cantidad_'+proceso]);
					if(dherramienta['cantidad_'+proceso] < 1){
						cantidad_valida = 'N';
						msg = '<label>La cantidad planeada de herramientas debe ser mayor a cero.</label>';
						msg+= '<br/><br/><small><label class="text-danger"><em>Tener en cuenta que la cantidad planeada corresponde a la última planeación guardada</em></label></small>';

					}
				}
			}
		});

		if(cantidad_valida == 'N'){
			data['success'] = 0;
			data['msg'] = msg;
			lanzaRespuesta(titulo, data);
			$('#loading').addClass('hide');
			return false;
		}

		mostrarROT(id_ot, 'herramientas');
	}

	function mostrarROT(id_ot, clase){
		// $('#loading').removeClass('hide');
		 $('#ModalCargando').modal('show');
		// setTimeout(function(){
			$('#myModal').modal('hide');
			setTimeout(function(){ 
				cargarDocumento(id_ot, clase);
				setTimeout(function(){ $('#ModalCargando').modal('hide');}, 10);
			}, 1);
		// }, 0);
	}

	function CrearDocumentoROT(id_ot){
		data = [];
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
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['planeacion']['aprobacion_recursos']?>;
					}

					array_partes[$('#id_parte-'+e).val()] = array_aux;
				}
			}
		}

		// Validar que no se haya asociadas partes iguales incluyendo su extension
		// Validar que el valor de planeacion no sea mayor al de caraterización
		var lista_parte_marca = '';var lista_parte = '';var nro_partes = 0;
		$.each(Object.keys(array_partes), function( idparte, dparte) {
			if(dparte.includes('PM-')){
				lista_parte_marca+=dparte.replace('PM-','')+',';
			}

			if(dparte.includes('P-')){
				lista_parte+=dparte.replace('P-','')+',';
			}

			nro_partes++;
		});

		if(Object.keys(lista_partes_agregadas).length != Object.keys(array_partes).length){
			$('#ModalCargando').modal('hide');
			data['success'] = 0;
			data['msg'] = '<label>Primero guarde las partes asociadas a la tarea y vuelva a intentarlo</label>';
			lanzaRespuesta(titulo, data);
			$('#loading').addClass('hide');	
			return false;
		}

		ajaxObservable.notifyObservers('<label class="text-warning">Creando formato documento ROT <span class="glyphicon glyphicon-file" aria-hidden="true"></span></label><br/>');

		var nombre_parte_planeada = '';
		var cantidad_parte_planeada = 0;
		var cantidad_parte_caracterizada = 0;
		var nro_partes_unicas = 0;
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fdatapartemarca'?>',
			type: 'post',
			// dataType: "html",
			async: false,
			data: {
				'id_tarea_politica': $("#id_tarea_politica").val(),
				'id_parte': lista_parte,
				'id_parte_marca': lista_parte_marca,
			},
			success: function (data) {
				// console.log('data ',data);
				$.each(data, function( idparte, dparte) {
					// console.log('dparte ',dparte)

					// if(parseFloat(dparte.cantidad_caracterizada_tarea) < parseFloat(array_partes[dparte.identificador].cantidad_ejecucion)){ // Cantidad ejecucion en la tabla partes
					if(parseFloat(dparte.cantidad_caracterizada_tarea) < parseFloat(array_partes_guardadas['array_partes'][dparte.identificador].cantidad_ejecucion)){
						cantidad_parte_caracterizada = parseFloat(dparte.cantidad_caracterizada_tarea);
						// cantidad_parte_planeada = parseFloat(array_partes[dparte.identificador].cantidad_ejecucion);// Cantidad ejecución en la tabla partes
						cantidad_parte_planeada = parseFloat(array_partes_guardadas['array_partes'][dparte.identificador].cantidad_ejecucion);
						nombre_parte_planeada = dparte.nombre;
					}
					
					nro_partes_unicas++;
				});
			}
		});

		if(nro_partes_unicas < nro_partes){
			$('#ModalCargando').modal('hide');
			data['success'] = 0;
			data['msg'] = '<label>No se puede asociar partes iguales con diferente extensión a la tarea.</label>';
			lanzaRespuesta(titulo, data);
			$('#loading').addClass('hide');	
			return false;
		}

		if(nombre_parte_planeada){
			$('#ModalCargando').modal('hide');
			data['success'] = 0;
			data['msg'] = '<label>En la parte <em class = "text-danger">'+nombre_parte_planeada+'</em>. La cantidad ejecución <u><em>('+cantidad_parte_planeada+')</em></u> no puede ser mayor a la cantidad caracterizada <u><em>('+cantidad_parte_caracterizada+')</em></u>.</label>';
			data['msg']+= '<br/><br/><small><label class="text-danger"><em>Tener en cuenta que la cantidad ejecución corresponde a la última planeación guardada</em></label></small>';
			lanzaRespuesta(titulo, data);
			$('#loading').addClass('hide');
			return false;
		}

		var clase = "partes";
		if(array_alertas.length){
			$("#loading").addClass("hide");
			setTimeout(function(){ $('#ModalCargando').modal('hide');}, 1);

			var msg = '<label>Para generar las ROT tenga en cuenta lo siguiente:<br/><ul>';
			$.each(array_alertas, function( index, value ) {
				msg+= '<li><small>Esta planeando la tarea <em><b>'+value['nombre_tarea']+'</b></em> con <em><b>'+value['duracion']+' '+value['nombre_variable']+'</b></em>.<br/>La frecuencia es de <em><b>'+value['frecuencia_tarea']+'</b></em></small></li>';
			});
			msg+= '</ul>¿Desea continuar?</label>';

			lanzaConfirmacion(titulo, msg, 'mostrarROT('+id_ot+', '+"'"+clase+"'"+')');
			$("#BtnCerrar").attr('onclick', 'reset()');
		}else{
			mostrarROT(id_ot, "'"+clase+"'");
		}
	}

	function cargarDocumento(id_ot, clase){
		var documentos_transaccion = [];
		documentos_transaccion[0] = documento;
		// console.log('documentos_transaccion', documentos_transaccion);
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fformatos'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
                'd' : documentos_transaccion,
                'id_orden_trabajo' : id_ot,
				'origen' : 'ot',
				// 'ids_partes' : ids_partes,
                'accion' : 'creacion',
				'proceso' : proceso,
				'permisos' : '<?=json_encode($permisos)?>',
				'clase' :  clase,
            },
			beforeSend: function() {
				// Esta función se ejecutará justo antes de enviar la solicitud
				
			},
            success: function (data) {
				$('#loading').addClass('hide');
				if(data.success == 0){
					lanzaRespuesta(titulo, data, false);
				}else{
					ajaxObservable.notifyObservers('<label class="text-success">Documento ROT creado correctamente <span class="text-success glyphicon glyphicon-ok" aria-hidden="true"></span></label><br/>');

					var msj_alert = '';
					if(array_alertas.length){
						var msj = '<label>';
						$.each(array_alertas, function( index, value ) {
							msj+= '<li>Esta planeando la tarea <em><b>'+value['nombre_tarea']+'</b></em> con <em><b>'+value['duracion']+' '+value['nombre_variable']+'</b></em>.<br/>La frecuencia es de <em><b>'+value['frecuencia_tarea']+'</b></em></li>';
						});
						msj+= '</label>';

						msj_alert+= '<div class="alert alert-success text-left" role="alert" style="position: fixed;padding: 5px;z-index: 1;left: 26px;">';
						msj_alert+= ' <span>Existe(n) tarea(s) con baja duración</span>';
						msj_alert+= ' <span class="glyphicon glyphicon-question-sign text-warning" data-container="body" data-toggle="popover" data-html="true" data-placement="bottom" data-trigger="hover" data-content="'+msj+'"></span>';
						msj_alert+= '</div>';
					}

					$("#formato").modal('show');
					// $('#formato > div > div > div.modal-footer').append("<div id='ModalContent'></div>");
					$('#formato > div > div').append("<div class='modal-footer'><div id='ModalContent'></div></div>");

					$('#formato').modal('show').find('#ModalContent').html(msj_alert+data);
					$('#formato > div > div > div.modal-body').remove();
					$('#formato > div > div > div.modal-header').remove();

					$('[data-toggle="tooltip"]').tooltip();
					$('[data-toggle="popover"]').popover();
				}
            }
        });
	}

	function validarEstadoOT(id_orden_trabajo){		
		$('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Festadorden'?>',
            type: 'post',
            dataType: "json",
            async: true,
            data: {
                'id_orden_trabajo' : id_orden_trabajo,
            },
            success: function (data) {
				$('#loading').addClass('hide');
				// console.log(data)
				if(data.success == 1){
					if(data.estado == <?=Yii::$app->params['estado_cierre']?>){
						data['success'] = 0;
						data['msg'] = '<label>La orden ya se encuentra cerrada</label>'; 
						lanzaRespuesta(titulo, data, true);
						$("#BtnCerrar").attr('onclick', "window.location.href = 'index.php?r=vehiculo/planeacion'");
						$('#myModal .modal-footer').append('<a class="btn btn-default" href="<?php echo Yii::$app->request->baseUrl?>/index.php?r=vehiculo/listadordenestrabajocerrada&modulo_origen=modulos&modo=consulta&id_solicitud_trabajo='+id_orden_trabajo+'"><span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> Ver OT Cerrada</a>');
						return false;
					}
				}
            }
        });
	}

	function validarPnc(tipovalidacion){
		var datos_completos = 'S';var campos_diligenciados = 'N';var valido = 'S';
		// Si la parte esta fuera de garatía. No se realiza validación campos pestaña pnc
		if(fuera_garantia == 1){
			return valido;
		}else{
			// Si la accion esta marcada con no genera pnc. No se realiza validación campos pestaña pnc
			if(generar_pnc == 0){
				return valido;
			}
		}

		$("div#InformacionPnc").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON'){
				// console.log('InformacionPnc : ',$(this).context.attributes.id.value, 'valor : ',$(this).val(), 'requerido : ',$(this).hasClass("requeridoPnc"));
				if($(this).hasClass("requeridoPnc") && !$(this).val()){
					datos_completos = 'N';
				}
				
				if($(this).val()){
					campos_diligenciados = 'S';
				}
			}
		});

		if(tipovalidacion == 'opcional'){
			if(datos_completos == 'N' && campos_diligenciados == 'S'){
				valido = 'N';
			}	
		}else{
			if(datos_completos == 'N'){
				valido = 'N';
			}
		}

		return valido;
	}

	function Consultarduraciontarea(id_tarea, tar_pol){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finfoduracionpartetarea'?>',
			type: 'post',
			dataType: "json",
			async: false,
			timeout: 1000, // Timeout set to 1 seconds
			data: {
				'id_tarea' : id_tarea,
			},
			beforeSend: function() {
				// // Esta función se ejecutará justo antes de enviar la solicitud
				// console.log('Enviando solicitud calculo duracion id_tarea ...',id_tarea);
			},
			success: function (data) {
				var array = [];

				if(data.duracion<data.frecuencia){
					array['duracion'] = data.duracion;
					array['nombre_tarea'] = data.nombre_tarea;
					array['nombre_variable'] = data.variable_control;
					array['frecuencia_tarea'] = data.frecuencia;
					array_alertas[array_alertas.length] = array;
				}
			},
			error: function(xhr, status, error) {
				// console.log('Error en la solicitud:');
				// console.log('XHR:', xhr);
				// console.log('Estado:', status);
				// console.log('Error:', error);
				if(nro_peticiones_duraciontarea <= 2){
					// Consultarduraciontarea(id_tarea, tar_pol);
				}else{
					console.log('<label>Problemas con la consulta duración tarea.</label>');
					data = [];
					data['success'] = 0;
					data['msg'] = '<label>Problemas con la consulta duración tarea.</label>';
					lanzaRespuesta(titulo, data);return false;
				}
				nro_peticiones_duraciontarea++;
			}
		});
	}

	// Definición del sujeto observable para manejar peticiones AJAX
	function AjaxObservable() {
	  this.observers = [];
	}

	AjaxObservable.prototype.addObserver = function(observer) {
	  this.observers.push(observer);
	};

	AjaxObservable.prototype.removeObserver = function(observer) {
	  this.observers = this.observers.filter(function(obs) {
		return obs !== observer;
	  });
	};

	AjaxObservable.prototype.notifyObservers = function(data) {
	  this.observers.forEach(function(observer) {
		observer.update(data);
	  });
	};

	// Uso del patrón Observer
	var ajaxObservable = new AjaxObservable();

	// Definición del observador
	function AjaxObserver() {
	  this.update = function(data) {
		// console.log("La petición AJAX ha finalizado con el siguiente resultado:", data);
		$('#ModalCargando #updateModalContent').append(data);
	  };
	}

	var observer1 = new AjaxObserver();
	ajaxObservable.addObserver(observer1);
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);