<?php
	use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;
	use yii\web\JsExpression;

// echo 'proceso = '.$proceso;die;
// echo $idtarea;die;
// echo "<pre>array_info_auditoria ";print_r($array_info_auditoria);
// echo "<pre>";print_r(Yii::$app->params['opciones_listas_auditoria']);
// die;

	$array_opciones_listas = [];
	foreach(Yii::$app->params['opciones_listas_auditoria'] AS $key => $data){
		$array_opciones_listas[$key] = $data['value'].' - '.$data['nombre'];
	}
?>
<style type="text/css">
	#divAuditoriaTarea span.asterisco_oblig{
		float: right !important;
		right: 0px !important;
		top: 33px !important;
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
?>
<?php ActiveForm::begin(['id' => 'Frauditoria', 'method' => 'post',]);?>
<div id="divAuditoriaTarea" class = "col-md-12 col-xs-12">
	<div class = "col-md-12 col-xs-12"><br/></div>
	<div class = "col-md-12 col-xs-12">
		<label>Epp Y Seguridad</label>
		<?=Select2::widget([
			'id' => 'id_epp_seguridad',
			'name' => 'id_epp_seguridad',
			'data' => $array_opciones_listas,
			'value' => $array_info_auditoria['id_epp_seguridad'],
			'language' => 'es',
			'size' => Select2::SMALL,
			'options' => [
				'placeholder' => 'Seleccione ...',
				'data-id' => 'id_epp_seguridad',
				'style' => 'width: 100%',
				'class' => "CLista requeridoAuditoria",
			],
			'pluginOptions' => ['allowClear' => false],
			'pluginEvents' => [
				"select2:select" => "function() {
				}",
				"select2:unselect" => "function() {
				}",
				"select2:opening" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
					$('#cambioPosicion:last').css('zIndex', 1049);
					$('#myModal:last').css('zIndex', 1051);
				}",
				"select2:close" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
				}",
			]
		]);
		?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Diligenciamiento</label>
		<?=Select2::widget([
			'id' => 'id_diligenciamiento',
			'name' => 'id_diligenciamiento',
			'data' => $array_opciones_listas,
			'value' => $array_info_auditoria['id_diligenciamiento'],
			'language' => 'es',
			'size' => Select2::SMALL,
			'options' => [
				'placeholder' => 'Seleccione ...',
				'data-id' => 'id_diligenciamiento',
				'style' => 'width: 100%',
				'class' => "CLista requeridoAuditoria",
			],
			'pluginOptions' => ['allowClear' => false],
			'pluginEvents' => [
				"select2:select" => "function() {
				}",
				"select2:unselect" => "function() {
				}",
				"select2:opening" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
					$('#cambioPosicion:last').css('zIndex', 1049);
					$('#myModal:last').css('zIndex', 1051);
				}",
				"select2:close" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
				}",
			]
		]);
		?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Ejecución de la tarea</label>
		<?=Select2::widget([
			'id' => 'id_ejecucion_tarea',
			'name' => 'id_ejecucion_tarea',
			'data' => $array_opciones_listas,
			'value' => $array_info_auditoria['id_ejecucion_tarea'],
			'language' => 'es',
			'size' => Select2::SMALL,
			'options' => [
				'placeholder' => 'Seleccione ...',
				'data-id' => 'id_ejecucion_tarea',
				'style' => 'width: 100%',
				'class' => "CLista requeridoAuditoria",
			],
			'pluginOptions' => ['allowClear' => false],
			'pluginEvents' => [
				"select2:select" => "function() {
				}",
				"select2:unselect" => "function() {
				}",
				"select2:opening" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
					$('#cambioPosicion:last').css('zIndex', 1049);
					$('#myModal:last').css('zIndex', 1051);
				}",
				"select2:close" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
				}",
			]
		]);
		?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Tiempo Ejecución</label>
		<?=Select2::widget([
			'id' => 'id_tiempo_ejecucion',
			'name' => 'id_tiempo_ejecucion',
			'data' => $array_opciones_listas,
			'value' => $array_info_auditoria['id_tiempo_ejecucion'],
			'language' => 'es',
			'size' => Select2::SMALL,
			'options' => [
				'placeholder' => 'Seleccione ...',
				'data-id' => 'id_tiempo_ejecucion',
				'style' => 'width: 100%',
				'class' => "CLista requeridoAuditoria",
			],
			'pluginOptions' => ['allowClear' => false],
			'pluginEvents' => [
				"select2:select" => "function() {
				}",
				"select2:unselect" => "function() {
				}",
				"select2:opening" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
					$('#cambioPosicion:last').css('zIndex', 1049);
					$('#myModal:last').css('zIndex', 1051);
				}",
				"select2:close" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
				}",
			]
		]);
		?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Torques y conocimiento técnico</label>
		<?=Select2::widget([
			'id' => 'id_torques_conocimiento_tecnico',
			'name' => 'id_torques_conocimiento_tecnico',
			'data' => $array_opciones_listas,
			'value' => $array_info_auditoria['id_torques_conocimiento_tecnico'],
			'language' => 'es',
			'size' => Select2::SMALL,
			'options' => [
				'placeholder' => 'Seleccione ...',
				'data-id' => 'id_torques_conocimiento_tecnico',
				'style' => 'width: 100%',
				'class' => "CLista requeridoAuditoria",
			],
			'pluginOptions' => ['allowClear' => false],
			'pluginEvents' => [
				"select2:select" => "function() {
				}",
				"select2:unselect" => "function() {
				}",
				"select2:opening" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
					$('#cambioPosicion:last').css('zIndex', 1049);
					$('#myModal:last').css('zIndex', 1051);
				}",
				"select2:close" => "function() {
					// Si se carga desde el modulo control activos
					$('#cambioPosicion').removeAttr('tabindex', '-1');
				}",
			]
		]);
		?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Resultado</label>
		<label id="resultado" class="form-control"><?=$array_info_auditoria['resultado']?></label>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Observaciones</label>
		<?=Html::textarea('observacion', $array_info_auditoria['observacion'],['id'=>'observacion', 'rows'=>6, 'cols'=>5, 'class' => 'form-control', 'placeholder' => 'Observaciones']);?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Empleado Auditor</label>
        <?php
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup = '<span style="color:#00000F"><b>('+repo.nro_identificacion+')</b></span> - ' + repo.text;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

			$array_auditores[$array_info_auditoria['auditor']['id_empleado']] = $array_info_auditoria['auditor']['nombre'];

			// Register the formatting script
			$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

			echo Select2::widget([
				'name' => 'id_empleado_auditoria',
				'id' => 'id_empleado_auditoria',
				'data' => $array_auditores,
				'value' => $array_info_auditoria['auditor']['id_empleado'],
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione usuario ...',
					'class' => 'requeridoAuditoria',
					'data-id' => 'Complemento',
				],
				'pluginOptions' => [
					'allowClear' => false,
					'minimumInputLength' => 3,
					'ajax' => [
						'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
						'dataType' => 'json',
						'delay' => 350,
						'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
						'processResults' => new JsExpression('function(data, params) {
							$("#id_empleado_auditoria").focus();
							return {
								results: $.map(data, function (item) {
									return {
										id: item.id_empleado,
										text: item.nombre,
										nro_identificacion: item.nro_identificacion
									}
								})
							};
						}'),
						'cache' => true
					],
					'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
					'templateResult' => new JsExpression('formatRepo'),
				],
				'pluginEvents' => [
				    "select2:select" => "function() {

					}",
				    "select2:unselect" => "function() {

					}"
				]
			]);
		?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Usuario Creador</label>
		<label class="form-control"><?=$array_info_auditoria['usuario_creador']?></label>
	</div>
	
	<div class = "col-md-12 col-xs-12">
		<label>Fecha creación</label>
		<label class="form-control"><?=$array_info_auditoria['fecha_creacion']?></label>
	</div>
	
	<div class = "col-md-12 col-xs-12 clearfix"><br/></div>
</div>
<?php ActiveForm::end();?>
<script type="text/javascript">
	var fecha_actualizacion = '<?=$array_monitoreo["fecha_actualizacion"]?>';
	var valor_actualizacion = '<?=$array_monitoreo[$valor_actualizacion]?>';
	calcular_desgaste();
    $(document).ready(function(){
		$('.CLista').change(function() {
			var i=0;
			var valresultado = 0;

			$('#resultado').html('');
			$('.CLista').each(function() {
				if($(this).val()){
					valresultado+= parseFloat($(this).val());
					i++;
				}
			});
			$('#resultado').html(parseInt(valresultado/i));
		});
    });
	
	function calcular_desgaste(){
		var minimo = Math.min(parseFloat($('#valor_interno').val()), parseFloat($('#valor_central').val()), parseFloat($('#valor_externo').val()));
		$('#label_valor_desgaste').html(minimo?minimo:'');
		$('#valor_desgaste').val(minimo?minimo:'');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);