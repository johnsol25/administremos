<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1 
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

/* @var $this yii\web\View */
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\bootstrap\Modal;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use yii\widgets\MaskedInput;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\helpers\Url;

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

$acceso_valido_cierre = $objetos->ValidarAccesoDirecto('cierre');
// echo "<pre>";print_r($permisos);die;

// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r(Yii::$app->params['etapas_sistema']);die;
// $datos = base64_decode($datos);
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
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();
	
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

    Modal::begin([
        'header'=>'<h4><label>EJecución Tarea</label></h4>',
        'footer'=>'',
        'id'=>'RegistroAccion',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		?>
			<label id = "label_tarea_ejecucion"></label>
			<p><p/>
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
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?> - Ejecución</label></h4></div>

				<?php $form = ActiveForm::begin([
					'options'=>['id' => 'form', 'enctype'=>'multipart/form-data', 'action' => 'vehiculo%2Fejecucionorden', 'method' => 'post'] // important
				]); ?>
					<input type="hidden" id="model" name="model" value = "<?=$data_ot?>">
					<input type="hidden" id="url" name="url" value = "<?=$url?>">
					<input type="hidden" id="id_tarea" name="id_tarea" value = "<?=$id_tarea?>">
					<input type="hidden" id="id_tarea_politica" name="id_tarea_politica" value = "<?=$id_tarea_politica?>">

					<div class="panel-body">
						<img id = "img_ayuda" title = "ayuda sobre módulo" src = "<?=Yii::$app->request->baseUrl?>/img/application/ayuda.jpg"/>

						<?php if(!isset($novedad)){?>
							<?= Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Listado ordenes ejecución</label>', base64_decode($url), ['class' => 'btn btn-xs btn-default', 'data-html'=> 'true','data-toggle'=>'tooltip','data-placement'=>'bottom','title' => '<label>Ver listado ordenes</label>']) ?>
						<?php }?>

						<?php
							$key = 1;
							echo Html::button('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> <label>Ver orden</label>',
								[
								'value'=> Url::to(['vehiculo/ordentrabajo', 'model' => base64_encode(json_encode($datos)), 'modulo' => 'planeacion']),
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
						?>

						<?php if($acceso_valido_cierre == 'S'){
							echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Cerrar OT</label>', ['listadordenestrabajocierre', 'id_solicitud_trabajo' => $datos['id_orden_trabajo']], ['class' => 'btn btn-xs btn-default']);
						}?>
						<br><br>
						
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
										'array_motivo_descarte' => $array_motivo_descarte,
										'url_listado' => $url,
									), false);
								?>
							</div>
							<div class="row clearfix"></div>
							<div id = "InformacionTaxonomia" name = "InformacionTaxonomia" class="row">
								<div class="col-md-12">
									<div class="col-md-12 col-xs-12 label-info text-center">
										<label class="">Taxonomía Tarea Seleccionada</label>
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
														'url' => Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftaxonomia_tarea_ejecucion&id_orden_trabajo='.$datos['id_orden_trabajo'].'&tar_pol='.$id_tarea_politica,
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
								</div>

								<div class="tab-pane" id="infocomplementaria">
									<div id = "InformacionComplementaria" name = "InformacionComplementaria" class="row">
										<?php
											echo Yii::$app->controller->renderPartial('AgregarComplementaria', array(
												'idtarea' => $id_tarea,
												'array_complementaria' => $array_complementaria['array_complementaria'],
												'array_data_tarea' => $array_complementaria['array_data_tarea'],
												'proceso' => $proceso,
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
							</div>
						</div>
						<div class="clearfix"></div>
						<div class="col-md-12 col-xs-12 clearfix"><!--hr class= "separador"--><br/></div>
						<div class="col-md-12 col-xs-12 label label-default">
							<h6 class="text-center"><label>RECURSOS ADICIONALES A LA ORDEN DE TRABAJO QUE NO ESTAN INCLUIDAS EN SUS TAREAS</label></h6>
						</div>

						<div class="col-md-12 col-xs-12 clearfix"><br></div>

		
						<div id = "InformacionOrden" name = "InformacionOrden" class="row">
							<div class = "col-md-3">
								<label>Fecha Inicio</label>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								<br/>
								<label id = "fecha_inicio_ot" class = "form-control text-center"><?= $data_ultimoestado_ot['fecha_inicio']?></label>
							</div>

							<div class = "col-md-3">
								<label>Fecha Fin</label>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								<br/>
								<label id = "fecha_final_ot" class = "form-control text-center"><?= $data_ultimoestado_ot['fecha_fin']?></label>
							</div>

							<div class = "col-md-3">
								<label>Activo</label><br/>
								<label class="form-control text-center"><?=$datos['nombre_activo']?></label>
							</div>

							<div class = "col-md-2">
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
								?>
								<label id = "var_ctrl" name = "var_ctrl-<?=$id_variable_ot?>"><?=$nom_variable_ot?></label>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								<br/>
								<label id = "" class = "form-control text-right"><?=number_format($val_variable_ot)?></label>
							</div>
						</div>

						<div class="col-md-12 col-xs-12 clearfix"><br></div>

						<!-- Nav tabs -->
						<ul class="nav nav-tabs">
							<li class="active"><a href="#empleadosot" data-toggle="tab"><label>Empleados</label></a></li>
							<li><a href="#partesot" data-toggle="tab"><label>Partes</label></a></li>
							<li><a href="#herramientasot" data-toggle="tab"><label>Herramientas</label></a></li>
							<li><a href="#infocomplementariaot" data-toggle="tab"><label>Información Complementaria</label></a></li>
							<li><a href="#evidenciasot" data-toggle="tab" class ="hide"><label>Evidencias</label></a></li>
						</ul>

						<!-- Tab panes -->
						<div class="tab-content">
							<div class="tab-pane active" id="empleadosot">
								<div id = "InformacionEmpleadosOt" name = "InformacionEmpleadosOt" class="row"></div>
							</div>
							<div class="tab-pane" id="partesot">
								<div id = "InformacionPartesOt" name = "InformacionPartesOt" class="row"></div>
							</div>
							<div class="tab-pane" id="herramientasot">
								<div id = "InformacionHerramientasOt" name = "InformacionHerramientasOt" class="row"></div>
							</div>
							<div class="tab-pane" id="infocomplementariaot">
								<div id = "InformacionComplementariaOt" name = "InformacionComplementariaOt" class="row"></div>
							</div>
							<div class="tab-pane" id="evidenciasot">
								<div id = "InformacionEvidenciasOt" name = "InformacionEvidenciasOt" class="row"></div>
							</div>
						</div>
					</div>
				<?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
	var titulo = '<label>EJECUCIÓN ORDEN DE TRABAJO</label>';
	var array_nota_ayuda = <?php echo json_encode($array_nota_ayuda, JSON_FORCE_OBJECT)?>;
	var proceso = '<?=$proceso?>';
	var es_ejecutor = '<?=$es_ejecutor?>';
	var id_orden_trabajo = <?=$datos['id_orden_trabajo']?>;
	var array_estado = <?php echo json_encode($array_estado, JSON_FORCE_OBJECT)?>;
	var lista_partes = <?php echo json_encode($lista_partes, JSON_FORCE_OBJECT)?>;
	var lista_empleados = <?php echo json_encode($lista_empleados, JSON_FORCE_OBJECT)?>;
	var lista_herramientas = <?php echo json_encode($lista_herramientas, JSON_FORCE_OBJECT)?>;
	var array_causa_parada = <?php echo json_encode($array_causa_parada, JSON_FORCE_OBJECT)?>;
    var id_select = null;
    var text_select = null;
	$(function() {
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
		});

		$('#valor_variable_ot').val('<?=$val_variable_ot?>');

        $('#arbol_busqueda_tarea').bind('select_node.jstree', function (e, data) {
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

			if(es_ejecutor == 'S')
				crearBtnEjecucion(id_select);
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
	});

	// Elegir la primera tarea y su taxonomia al terminar de cargar la pagina
	window.onload = function() {
		idtarea = <?=$id_tarea?>;
		tar_pol = <?=$id_tarea_politica?>;
		$('#radioTarea'+idtarea).prop("checked", true)

		$("#loading").addClass("hide");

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
	};

	function CargaInformacionEmpleadoOt(id_orden_trabajo){
		// Informacion empleados
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionempleadoot'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_orden_trabajo': id_orden_trabajo, 'proceso' : proceso},
			success: function (data) {
				if(!data){
					data = '<div class = "col-md-12 col-xs-12 text-left"><h5><label>Sin empleados</label></h5></div>';
				}
				$('#InformacionEmpleadosOt').html(data);
			}
		});
	}

	function CargaInformacionPartesOt(id_orden_trabajo){
		// Informacion partes ot
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionpartesot'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : proceso},
			success: function (data) {
				if(!data){
					data = '<div class = "col-md-12 col-xs-12"><h5><label>Sin partes</label></h5></div>';
				}
				$('#InformacionPartesOt').html(data);
			}
		});
	}

	function CargaInformacionHerramientasOt(id_orden_trabajo){
		// Informacion Herramientas ot
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionherramientasot'?>',
			type: 'post',
			// dataType: "html",
			async: false,
			data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : proceso},
			success: function (data) {
				if(!data){
					data = '<div class = "col-md-12 col-xs-12"><h5><label>Sin herramientas</label></h5></div>';
				}
				$('#InformacionHerramientasOt').html(data);
			}
		});
	}

	function CargaInformacionComplementariaOt(id_orden_trabajo){
		// Informacion evidencias
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacioncomplementariaot'?>',
			type: 'post',
			// dataType: "html",
			async: false,
			data: {'id_orden_trabajo':id_orden_trabajo},
			success: function (data) {
				if(!data){
					data = '<div class = "col-md-12 col-xs-12"><h5><label>Sin información complementaria</label></h5></div>';
				}
				$('#InformacionComplementariaOt').html(data);
			}
		});
		
		$("#loading").addClass("hide");
	}	

	function CargaInformacionEvidenciasOt(id_orden_trabajo){
		// Informacion evidencias
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionevidenciasot'?>',
			type: 'post',
			// dataType: "html",
			async: false,
			data: {'id_orden_trabajo':id_orden_trabajo, 'proceso' : '<?=$proceso?>', 'permisos' : '<?=$permisos?>'},
			success: function (data) {
				if(!data){
					data = '<div class = "col-md-12 col-xs-12"><label>Sin evidencias</label></div>';
				}
				$('#InformacionEvidenciasOt').html(data);
			}
		});
		
		$("#loading").addClass("hide");
	}

	function crearBtnEjecucion(id_tarea_politica){
		$("#loading").removeClass("hide");
		// Consultar estado actual ejecución de la tarea seleccionada en el arbol
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Festadoejecuciontarea'?>',
			type: 'post',
			async: true,
			data: {'id_orden_trabajo':id_orden_trabajo ,'id_tarea_politica' : id_tarea_politica},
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
		$('#RegistroAccion .modal-dialog .modal-footer').html('<button type="button" onclick="guardarAccion('+id_causa_parada_tarea+')" class="btn btn-success"><span class="glyphicon glyphicon-ok"></span> Guardar</button>');
	}

	function guardarAccion(id_causa_parada_tarea){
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
				$('#RegistroAccion').modal('hide');
				if(resp['success'] == 0){
					lanzaRespuesta(titulo, resp, false);
				}else{
					lanzaRespuesta(titulo, resp);
				}
				$('#loading').addClass('hide');
			}
		});
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);