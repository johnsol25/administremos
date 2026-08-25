<?php

use yii\helpers\Html;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\widgets\DatePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Activo */
// echo "<pre>";print_r($data_model);die;
// echo "<pre>";print_r($array_prioridades);die;
// echo "<pre>";print_r($array_tematicas_bitacora);die;

$lista_prioridades = [];
foreach($array_prioridades AS $key => $value){
	$lista_prioridades[$key] = $value['nombre'];
}
?>
<style type="text/css">
	.asterisco_oblig{
		position: absolute;
		float: right;
		top: 9px !important;
		right:10px;
	}

	.separador {
		border-color: #ccc;
		border-style: dotted;
		border-width: 0.1px;
	}
</style>
<body>
<?php
$separador = '
	<div class="row col-xs-12 clearfix"><br/></div>
	<div class="row col-xs-12 clearfix"></div><div class="row col-xs-12 clearfix"></div><div class="row col-xs-12 clearfix"></div>
	<div class="row col-xs-12 clearfix separador"></div>
	<div class="row col-xs-12 clearfix"></div><div class="row col-xs-12 clearfix"></div><div class="row col-xs-12 clearfix"></div>
';
?>
<div class = "container divTareas text-left" id="container_panel">
	<div class="row col-xs-12 text-left">
		<button type="button" class="close" style="position:fixed; right:17px" data-dismiss="modal" aria-hidden="true">×</button>
		<h4><label>Actividad Cronograma Bitácora</label></h4>
		<hr/>
	</div>

	<?php if($data_model['id_cronograma_bitacora']){?>
		<input type = 'hidden' id = 'id_cronograma_bitacora' name = 'id_cronograma_bitacora' class='requerido' value = '<?=$data_model['id_cronograma_bitacora'];?>'>
		
		<div class="row col-xs-12">
			<div class="col-md-3 col-xs-12 text-left">
				<label>Id Actividad</label>
			</div>
			<div class="col-md-9 col-xs-12">
				<label class="form-control"><?=$data_model['id_cronograma_bitacora'];?></label>
			</div>
		</div>

		<?=$separador?>
	<?php }?>

	<div class="row col-xs-12">		
		<div class="col-md-3 col-xs-12 text-left">
			<label>Modo detección</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Select2::widget([
				'id' => 'id_modo_deteccion',
				'name' => 'id_modo_deteccion',
				'data' => $array_modo_deteccion,
				'value' => $data_model['id_modo_deteccion'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione ...',
					'class' => 'requerido',
					'data-id' => 'id_modo_deteccion',
				],
				'pluginOptions' => ['allowClear' => true],
				'pluginEvents' => [
					"select2:select" => "function() {
						$('#errorplaneacion').addClass('hide');
					}",
					"select2:unselect" => "function() {
						$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir el modo detección.</label>');
						$('#errorplaneacion').removeClass('hide');
					}",
					'select2:opening' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
					'select2:close' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
				]
			]);?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">		
		<div class="col-md-3 col-xs-12 text-left">
			<label>Proceso</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Select2::widget([
				'id' => 'area',
				'name' => 'area',
				'data' => $array_area,
				'value' => $data_model['id_area'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione ...',
					'class' => 'requerido',
					'data-id' => 'area',
				],
				'pluginOptions' => ['allowClear' => true],
				'pluginEvents' => [
					"select2:select" => "function() {
						$('#errorplaneacion').addClass('hide');
						cargarsubproceso(this.value);
					}",
					"select2:unselect" => "function() {
						$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir el proceso.</label>');
						$('#errorplaneacion').removeClass('hide');
						cargarsubproceso(null);
					}",
					'select2:opening' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
					'select2:close' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
				]
			]);?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Subproceso</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Select2::widget([
				'id' => 'id_subproceso',
				'name' => 'id_subproceso',
				'data' => $array_subprocesos[$data_model['id_area']],
				'value' => $data_model['id_subproceso'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione ...',
					'class' => 'requerido',
					'data-id' => 'id_subproceso',
				],
				'pluginOptions' => ['allowClear' => true],
				'pluginEvents' => [
					"select2:select" => "function() {
						$('#errorplaneacion').addClass('hide');
						cargarN1(this.value);
					}",
					"select2:unselect" => "function() {
						$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir el subproceso.</label>');
						$('#errorplaneacion').removeClass('hide');
						cargarN1(null);
					}",
					'select2:opening' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
					'select2:close' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
				]
			]);?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Actividad</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<textarea id="actividad" class="form-control requerido"><?=$data_model['actividad']?></textarea>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?php for($i=1;$i<=3;$i++){?>
		<?=$separador?>

		<div class="row col-xs-12">
			<div class="col-md-3 col-xs-12 text-left">
				<label>Nivel <?=$i?></label>
			</div>
			<div class="col-md-9 col-xs-12">
				<?=Select2::widget([
						'id' => 'nivel'.$i,
						'name' => 'nivel'.$i,
						'data' => [],
						'language' => 'es',
						'options' => [
							'placeholder' => 'Seleccione ...',
							'class' => 'niveles',
							'data-id' => 'nivel'.$i,
						],
						'pluginOptions' => ['allowClear' => true],
						'pluginEvents' => [
						   "select2:select" => "function() {
								$('#errorplaneacion').addClass('hide');
							}",
						   "select2:unselect" => "function() {
								$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir un nivel.</label>');
								$('#errorplaneacion').removeClass('hide');
							}",
							'select2:opening' => 'function() {
								$("#formato").removeAttr("tabindex", "-1");
							}',
							'select2:close' => 'function() {
								$("#formato").removeAttr("tabindex", "-1");
							}',
						]
					]);
				?>
			</div>
		</div>
	<?php } ?>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Estado</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Select2::widget([
				'id' => 'estado',
				'name' => 'estado',
				'data' => Yii::$app->params['estados_cronograma_implementacion'],
				'value' => $data_model['estado'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione ...',
					'class' => 'requerido',
					'data-id' => 'estado',
				],
				'pluginOptions' => ['allowClear' => true],
				'pluginEvents' => [
				   "select2:select" => "function() {
						$('#errorplaneacion').addClass('hide');
					}",
				   "select2:unselect" => "function() {
						$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir un Estado.</label>');
						$('#errorplaneacion').removeClass('hide');
					}",
					'select2:opening' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
					'select2:close' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
				]
			]);?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Prioridad</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Select2::widget([
				'id' => 'id_prioridad',
				'name' => 'id_prioridad',
				'data' => $lista_prioridades,
				'value' => $data_model['id_prioridad'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione ...',
					'class' => 'requerido',
					'data-id' => 'id_prioridad',
				],
				'pluginOptions' => ['allowClear' => true],
				'pluginEvents' => [
					"select2:select" => "function() {
						$('#errorplaneacion').addClass('hide');
						if($('#fecha_inicio').val()){
							var nuevaFecha = sumarDias($('#fecha_inicio').val(), array_prioridades[$('#id_prioridad').val()].plazo);
							$('#fecha_terminacion').val(nuevaFecha);
							$('#fecha_terminacion').parent().kvDatepicker('setStartDate', nuevaFecha);
						}
					}",
					"select2:unselect" => "function() {
						$('#fecha_terminacion').val('');
						$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir una prioridad.</label>');
						$('#errorplaneacion').removeClass('hide');
					}",
					'select2:opening' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
					'select2:close' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
				]
			]);?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Fecha Inicio</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=DatePicker::widget([
					'name' => 'fecha_inicio',
					'id' => 'fecha_inicio',
					'value' => $data_model['fecha_inicio'],
					// 'type' => DatePicker::TYPE_INPUT,
					'options' => ['placeholder' => 'Fecha inicio', 'style' => 'width:120px', 'class' => 'form-control requerido'],
					'language' => 'es',
					'readonly' => true,
					'pluginOptions' => [
						'format' => 'yyyy-mm-dd',
						'autoclose' => true,
						'todayHighlight' => true,
						'autoWidget' => true,
						// 'startDate' => "0d",
					],
					'pluginEvents' => [
					   "changeDate" => "function(e) {
							if(!$('#id_prioridad').val()){
								$('#fecha_inicio').val('');
								$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir primero la prioridad actividad.</label>');
								$('#errorplaneacion').removeClass('hide');
								return false;
							}

							if($('#fecha_inicio').val()){
							   var nuevaFecha = sumarDias($('#fecha_inicio').val(), array_prioridades[$('#id_prioridad').val()].plazo);
								$('#fecha_terminacion').val(nuevaFecha);
								$('#fecha_terminacion').parent().kvDatepicker('setStartDate', nuevaFecha);
							}else{
							   $('#fecha_terminacion').val('');
							}
						}"
					]
				]);
			?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Fecha Terminación Inicial</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=DatePicker::widget([
					'name' => 'fecha_terminacion',
					'id' => 'fecha_terminacion',
					// 'type' => DatePicker::TYPE_INPUT,
					'value' => $data_model['fecha_terminacion_inicial'],
					'options' => ['placeholder' => 'Fecha terminación', 'style' => 'width:120px', 'class' => 'form-control requerido'],
					'language' => 'es',
					'readonly' => true,
					'pluginOptions' => [
						'format' => 'yyyy-mm-dd',
						'autoclose' => true,
						'todayHighlight' => true,
						'autoWidget' => true,
						'startDate' => "0d",
					],
					'pluginEvents' => [
					   "show" => "function(e) {
						}",
					   "changeDate" => "function(e) {
							if(!$('#id_prioridad').val()){
								$('#fecha_terminacion').val('');
								$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir primero la prioridad actividad.</label>');
								$('#errorplaneacion').removeClass('hide');
								return false;
							}
						}"
					]
				]);
			?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Número criticidad</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Html::textInput('numero_criticidad', $data_model['numero_criticidad'], [
					"id" => "numero_criticidad",
					"data-id" => "numero_criticidad",
					"class" => "form-control text-center requerido",
					"onkeyup" => "formato_numero(this);",
					"onchange" => "formato_numero(this);",
					"placeholder" => "",
					"style" => "width:70px;",
				]);
			?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Responsable Principal</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Select2::widget([
				'id' => 'responsable',
				'name' => 'responsable',
				'data' => $array_empleados,
				'value' => $data_model['responsable_principal'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione ...',
					'class' => 'requerido',
					'data-id' => 'responsable',
				],
				'pluginOptions' => ['allowClear' => true],
				'pluginEvents' => [
				   "select2:select" => "function() {
						$('#errorplaneacion').addClass('hide');
					}",
				   "select2:unselect" => "function() {
						$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir un responsable.</label>');
						$('#errorplaneacion').removeClass('hide');
					}",
					'select2:opening' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
					'select2:close' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
				]
			]);?>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Entregable</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<textarea id="entregable" class="form-control requerido"><?=$data_model['entregable']?></textarea>
		</div>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Observación</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<textarea id="observacion" class="form-control requerido"><?=$data_model['observacion']?></textarea>
		</div>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Actividad padre</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Select2::widget([
				'id' => 'cronograma_bitacora_padre_id',
				'name' => 'cronograma_bitacora_padre_id',
				'data' => $array_actividades_cronograma,
				'value' => $data_model['cronograma_bitacora_padre_id'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione ...',
					'class' => 'requerido',
					'data-id' => 'cronograma_bitacora_padre_id',
				],
				'pluginOptions' => ['allowClear' => true],
				'pluginEvents' => [
					"select2:select" => "function() {
						$('#errorplaneacion').addClass('hide');
					}",
					"select2:unselect" => "function() {

					}",
					'select2:opening' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
					'select2:close' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
				]
			]);?>
		</div>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>Causa básica</label>
		</div>
		<div class="col-md-9 col-xs-12">
			<?=Select2::widget([
				'id' => 'id_causa_basica',
				'name' => 'id_causa_basica',
				'data' => $array_causa_basica,
				'value' => $data_model['id_causa_basica'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione ...',
					'class' => 'requerido',
					'data-id' => 'id_causa_basica',
				],
				'pluginOptions' => ['allowClear' => true],
				'pluginEvents' => [
				   "select2:select" => "function() {
						$('#errorplaneacion').addClass('hide');
					}",
				   "select2:unselect" => "function() {
						$('#errorplaneacion').addClass('hide');
					}",
					'select2:opening' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
					'select2:close' => 'function() {
						$("#formato").removeAttr("tabindex", "-1");
					}',
				]
			]);?>
		</div>
	</div>

	<?=$separador?>

	<div class="row col-xs-12">
		<div class="col-md-3 col-xs-12 text-left">
			<label>
				Seguimiento <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Las fechas de seguimiento se pueden cambiar mientras no se haya creado seguimientos"></span>
			</label>
		</div>
		<div id="div_seguimientos" name="div_seguimientos" class="col-md-9 col-xs-12">
			<?php for($i=1; $i<=Yii::$app->params['nro_seguimientos_cronograma']; $i++){ ?>
				<div class="col-md-6 col-xs-12">
					<div class="nro_seguimiento col-md-2 col-xs-1"><?=$i?>.</div>
					<div class="col-md-10 col-xs-10">
						<?php
							if($array_cronogramabitacorafechaseguimiento[$i-1]['existe_seguimiento'] == 'N'|| !$array_cronogramabitacorafechaseguimiento[$i-1]['existe_seguimiento']){
								echo DatePicker::widget([
									'name' => 'fecha_seguimiento-'.$i,
									'id' => 'fecha_seguimiento-'.$i,
									'value' => $array_cronogramabitacorafechaseguimiento[$i-1]['fecha_seguimiento'],
									'type' => DatePicker::TYPE_COMPONENT_PREPEND,
									'pickerButton' => false,
									// 'removeButton' => false,
									// 'pickerButton' => ['title' => false],
									'options' => ['placeholder' => 'Fecha Seguimiento', 'class' => 'form-control fecha_seguimiento'],
									'language' => 'es',
									'readonly' => true,
									'pluginOptions' => [
										'format' => 'yyyy-mm-dd',
										'autoclose' => true,
										'todayHighlight' => true,
										'autoWidget' => true,
										'startDate' => "0d",
									],
									'pluginEvents' => [
									   "changeDate" => "function(e) {
											$('#errorplaneacion').html('').addClass('hide');

											if(!$('#fecha_inicio').val() || !$('#fecha_terminacion').val()){
												$('#fecha_seguimiento-$i').val('').trigger('change');
												$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir primero las fechas inicio y terminación actividad.</label>');
												$('#errorplaneacion').removeClass('hide');
												return false;
											}

											// fecha seguimiento no puede ser menor a la fecha inicio
											if(diasEntreFechas($('#fecha_inicio').val(), $('#fecha_seguimiento-$i').val())<0){
												$('#fecha_seguimiento-$i').val('').trigger('change');
												$('#errorplaneacion').html('<label><b>Error!</b> La fecha seguimiento no puede ser menor que la fecha inicio actividad.</label>');
												$('#errorplaneacion').removeClass('hide');
												return false;
											}

											// fecha terminacion no puede ser menor a la fecha seguimiento
											if(diasEntreFechas($('#fecha_seguimiento-$i').val(), $('#fecha_terminacion').val())<0){
												$('#fecha_seguimiento-$i').val('').trigger('change');
												$('#errorplaneacion').html('<label><b>Error!</b> La fecha terminación no puede ser menor que fecha seguimiento.</label>');
												$('#errorplaneacion').removeClass('hide');
												return false;
											}
										}"
									]
								]);
							}else{
                                echo Html::label('<span class="glyphicon glyphicon-remove" aria-hidden="true" style = "font-size: 13px !important"></span>&nbsp;&nbsp;&nbsp;&nbsp;'.$array_cronogramabitacorafechaseguimiento[$i-1]['fecha_seguimiento'],null,['class' => 'form-control text-left']);
							}
						?>
					</div>
					<?php
						if($i%2 == 0){
							?><div class="col-md-12 col-xs-12">&nbsp;</div><?php
						}
					?>
				</div>
			<?php }?>
		</div>
	</div>

	<div class="row col-xs-12">
		<div id = "errorplaneacion" class="alert alert-danger hide" role="alert"></div>
	</div>

	<div class="row col-xs-12 clearfix"><hr/></div>

	<div class="text-right">
		<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
		<button id = "btnAgregarActividad" name = "btnAgregarActividad" onclick="AgregarActividad()" class="btn btn-primary">Crear Actividad</button>
	</div>
</div>
</body>
<script type="text/javascript">
	var data_model = <?php echo json_encode($data_model, JSON_FORCE_OBJECT)?>;
	var array_subprocesos = <?php echo json_encode($array_subprocesos, JSON_FORCE_OBJECT)?>;
	var array_tematicas_bitacora = <?php echo json_encode($array_tematicas_bitacora, JSON_FORCE_OBJECT)?>;
	$(function() {
		$('[data-toggle="popover"]').popover();

		if(data_model.id_cronograma_bitacora){
			var data = [];
			if(!array_tematicas_bitacora[$('#id_subproceso').val()]){
				$('#formato').modal('hide');
				data['succes'] = 0;
				data['msg'] = '<label>La tematica bitácora nivel 1 no tiene un subproceso asociado, o uno que no corresponde</label>';
				lanzaRespuesta('<label>Actividades Bitácora</label>', data);
				return false;
			}
			
			var data = [];
			if(!array_tematicas_bitacora[$('#id_subproceso').val()][data_model['id_tematica_bitacora_1']]){
				$('#formato').modal('hide');
				data['succes'] = 0;
				data['msg'] = '<label>La tematica bitácora nivel 1 tiene un subproceso que no corresponde al asociado a la actividad</label>';
				lanzaRespuesta('<label>Actividades Bitácora</label>', data);
				return false;
			}

			if(data_model['id_tematica_bitacora_1']){
				$("#nivel1").append('<option value='+data_model['id_tematica_bitacora_1']+'>'+array_tematicas_bitacora[$('#id_subproceso').val()][data_model['id_tematica_bitacora_1']].nombre+'</option>');
				$('#nivel1').val(data_model['id_tematica_bitacora_1']).trigger('change');
			}

			if(data_model['id_tematica_bitacora_2']){
				if(array_tematicas_bitacora[$('#id_subproceso').val()][data_model['id_tematica_bitacora_1']]){
					$.each(array_tematicas_bitacora[$('#id_subproceso').val()][data_model['id_tematica_bitacora_1']], function( index, value ) {
						if (value instanceof Object == true) {
							// console.log( index , ": " , value.nombre );
							$("#nivel2").append('<option value='+index+'>'+value.nombre+'</option>');
						}
					});
					$("#nivel2").val(data_model['id_tematica_bitacora_2']).trigger('change');
				}
			}

			if(data_model['id_tematica_bitacora_3']){
				if(array_tematicas_bitacora[$('#id_subproceso').val()][data_model['id_tematica_bitacora_1']][data_model['id_tematica_bitacora_2']]){
					$.each(array_tematicas_bitacora[$('#id_subproceso').val()][data_model['id_tematica_bitacora_1']][data_model['id_tematica_bitacora_2']], function( index, value ) {
						if (value instanceof Object == true) {
							// console.log( index , ": " , value.nombre );
							$("#nivel3").append('<option value='+index+'>'+value.nombre+'</option>');
						}
					});
					$("#nivel3").val(data_model['id_tematica_bitacora_3']).trigger('change');
				}
			}
		}

		$(".niveles").change(function() {
			if($(this).attr('data-id') == 'nivel1'){
				$('#nivel2').find('option').remove().end();
				$('#nivel3').find('option').remove().end();
				if($(this).val()){
					// console.log("array_tematicas_bitacora_nivel2: ", array_tematicas_bitacora[$('#id_subproceso').val()][$(this).val()]);
					$.each(array_tematicas_bitacora[$('#id_subproceso').val()][$(this).val()], function( index, value ) {
						if (value instanceof Object == true) {
							// console.log( index , ": " , value.nombre );
							$("#nivel2").append('<option value='+index+'>'+value.nombre+'</option>');
						}
					});
					$("#nivel2").val('').trigger('change');
				}
			}

			if($(this).attr('data-id') == 'nivel2'){
				$('#nivel3').find('option').remove().end();
				if($(this).val()){
					$.each(array_tematicas_bitacora[$('#id_subproceso').val()][$("#nivel1").val()][$(this).val()], function( index, value ) {
						if (value instanceof Object == true) {
							$("#nivel3").append('<option value='+index+'>'+value.nombre+'</option>');
						}
					});
					$("#nivel3").val('').trigger('change');
				}
			}
		});
	});

	function cargarN1(val){
		$('#nivel1').find('option').remove().end();
		$('#nivel2').find('option').remove().end();
		$('#nivel3').find('option').remove().end();
		if(array_tematicas_bitacora[val]){
			$.each(array_tematicas_bitacora[val], function( index, value ) {
				if (value instanceof Object == true) {
					// console.log( index , ": " , value.nombre );
					$("#nivel1").append('<option value='+index+'>'+value.nombre+'</option>');
				}
			});
			$("#nivel1").val('').trigger('change');
		}
	}

	function cargarsubproceso(val){
		$('#id_subproceso').find('option').remove().end();

		if(array_subprocesos[val]){
			$.each(array_subprocesos[val], function( index, value ) {
				// console.log( index , ": " , value );
				$("#id_subproceso").append('<option value='+index+'>'+value+'</option>');
			});
			$("#id_subproceso").val('').trigger('change');
		}
	}

    function AgregarActividad(){
		var $btn = $('#btnAgregarActividad').button('loading');
		$('#loading').removeClass('hide');

        var data = [];
        var validar = 'S';
        var informacion = {};
        $('#errorplaneacion').addClass('hide');
        $(".requerido").each(function (index) {
			// console.log(this.id, this.value)
            if(!this.value && this.id != 'observacion' && this.id != 'cronograma_bitacora_padre_id' && this.id != 'id_causa_basica'){
                validar = 'N';
            }else{
                informacion[this.id] = this.value;
            }
        });

		for(niv=1;niv<=3; niv++){
			console.log(niv+' length:',$('#nivel'+niv+' option').length);
			if(niv > 1){
				if($('#nivel'+niv+' option').length > 1 && !$('#nivel'+niv).val()){
					validar = 'N';
				}
			}
			informacion['nivel'+niv] = $('#nivel'+niv).val();	
		}

        if(validar == 'N'){
			$btn.button('reset');
			$('#loading').addClass('hide');

            $('#errorplaneacion').html('<label><b>Error!</b> Se debe completar la información de la actividad.</label>');
            $('#errorplaneacion').removeClass('hide');
            return false;
        }

		for(seg=1;seg<=<?=Yii::$app->params['nro_seguimientos_cronograma']?>; seg++){
			informacion['fecha_seguimiento-'+seg] = $('#fecha_seguimiento-'+seg).val();	
		}

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento%2Fcrearactividadcronogramabitacora'?>',
            type: 'post',
            dataType: "json",
            data: informacion,
            success: function (data) {
                $('#formato').modal('hide');
                lanzaRespuesta('<label>Actividades Bitácora</label>', data);
				$btn.button('reset');
				$('#loading').addClass('hide');
            }
        });
    }
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);