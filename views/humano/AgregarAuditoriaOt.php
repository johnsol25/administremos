<?php
	use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;
// echo 'proceso = '.$proceso;die;
// echo $idtarea;die;
// echo "<pre>array_info_auditoria ";print_r($array_info_auditoria);
// die;
?>
<style type="text/css">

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
<?php ActiveForm::begin(['id' => 'Frauditoriaot', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 col-xs-12"><br/></div>
	<div class = "col-md-12 col-xs-12">
		<label>Resultado</label>
		<?=Select2::widget([
			'id' => 'id_resultado_ot',
			'name' => 'id_resultado_ot',
			'data' => Yii::$app->params['resultado_auditoria'],
			'value' => $array_info_auditoria['id_resultado'],
			'language' => 'es',
			'size' => Select2::SMALL,
			'options' => [
				'placeholder' => 'Seleccione ...',
				'data-id' => 'id_resultado_ot',
				'style' => 'width: 100%',
				'class' => $requerido,
			],
			'pluginOptions' => ['allowClear' => true],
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
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Observaciones</label>
		<?=Html::textarea('observacion_ot', $array_info_auditoria['observacion'],['id'=>'observacion_ot', 'rows'=>6, 'cols'=>5, 'class' => 'form-control', 'placeholder' => 'Observaciones']);?>
	</div>
	
	<div class = "col-md-12 col-xs-12">
		<label>Usuario Creador</label>
		<label class="form-control"><?=$array_info_auditoria['usuario_creador']?></label>
	</div>
	
	<div class = "col-md-12 col-xs-12">
		<label>Fecha creación</label>
		<label class="form-control"><?=$array_info_auditoria['fecha_creacion']?></label>
	</div>
</div>
<?php ActiveForm::end();?>
<script type="text/javascript">
	var fecha_actualizacion = '<?=$array_monitoreo['fecha_actualizacion']?>';
	var valor_actualizacion = '<?=$array_monitoreo[$valor_actualizacion]?>';
	calcular_desgaste();
    $(document).ready(function(){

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