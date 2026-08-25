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
// echo "<pre>array_monitoreo ";print_r($array_monitoreo);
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
<?php ActiveForm::begin(['id' => 'Frcomplementaria', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><h5><label class ="estiloTitulo">Variable desgaste</label></h5></div>

	<div class = "col-md-3 col-xs-12">
		<label>Condición monitoreo</label>
	</div>
	<div class = "col-md-9 col-xs-12">
		<?= Html::label($array_monitoreo['nombre_monitoreo'], '', ['id' => 'nombre_monitoreo', 'class' => 'form-control']) ?>
	</div>

	<div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Unidad medida condición</label>
	</div>
	<div class = "col-md-9 col-xs-12">
		<?= Html::label($array_monitoreo['unidad_medida'], '', ['id' => 'unidad_medida', 'class' => 'form-control']) ?>
	</div>

	<div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Valor uso nuevo</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<?= Html::label($array_monitoreo['valor_nuevo'], '', ['class' => 'form-control text-center']) ?>
	</div>	

	<div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Valor uso límite</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<?= Html::label($array_monitoreo['valor_limite'], '', ['class' => 'form-control text-center']) ?>
	</div>	

	<div class = "col-md-12 clearfix"></div>
	<div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Valor interno</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
		<?php if($array_monitoreo['unidad_medida']){?>
			<input type="text" value = "<?=$array_monitoreo['valor_interno']?>" id="valor_interno" name="valor_interno" class="form-control text-center requeridoMonitoreoCondicion" placeholder = '0' value="" onkeyup="formato_numero(this);calcular_desgaste();" onchange="formato_numero(this);calcular_desgaste();">
		<?php }else{ ?>
			<label class= "form-control"></label>
		<?php } ?>
	</div>

	<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
	<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Valor central</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
		<?php if($array_monitoreo['unidad_medida']){?>
			<input type="text" value = "<?=$array_monitoreo['valor_central']?>" id="valor_central" name="valor_central" class="form-control text-center requeridoMonitoreoCondicion" placeholder = '0' value="" onkeyup="formato_numero(this);calcular_desgaste();" onchange="formato_numero(this);calcular_desgaste();">
		<?php }else{ ?>
			<label class= "form-control"></label>
		<?php } ?>
	</div>

	<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
	<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Valor externo</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
		<?php if($array_monitoreo['unidad_medida']){?>
			<input type="text" value = "<?=$array_monitoreo['valor_externo']?>" id="valor_externo" name="valor_externo" class="form-control text-center requeridoMonitoreoCondicion" placeholder = '0' value="" onkeyup="formato_numero(this);calcular_desgaste();" onchange="formato_numero(this);calcular_desgaste();">
		<?php }else{ ?>
			<label class= "form-control"></label>
		<?php } ?>
	</div>

	<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
	<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Valor actual</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<?= Html::label('0', 'label_valor_desgaste', ['id' => 'label_valor_desgaste', 'class' => 'form-control text-center']) ?>
	</div>

	<div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Presión inflado</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
		<?php if($array_monitoreo['unidad_medida']){?>
			<input type="text" value = "<?=$array_monitoreo['presion_inflado']?>" id="presion_inflado" name="presion_inflado" class="form-control text-center requeridoMonitoreoCondicion" placeholder = 'PSI' value="" onkeyup="formato_numero(this);" onchange="formato_numero(this);">
		<?php }else{ ?>
			<label class= "form-control"></label>
		<?php } ?>
	</div>

	<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
	<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
	<div class = "col-md-3 col-xs-12">
		<label>Última actualización</label>
	</div>
	<div class = "col-md-9 col-xs-12">
		<label class="form-control">
			<div class="row">
				<div class="col-md-6">FECHA ACTUALIZACIÓN:</label></div><div class="col-md-6"><?=$array_monitoreo['fecha_actualizacion']?></div>
			</div>
			<div class="row">
				<div class="col-md-6">VALOR VARIABLE ACTUALIZACIÓN:</label></div><div class="col-md-6"><?=$array_monitoreo['valor_actualizacion']?></div>
			</div>
		</label>
	</div>

	<div class = "col-md-12 clearfix"><br/></div>

	<input type="hidden" id="id_monitoreo_condicion" name="id_monitoreo_condicion" value="<?=$array_monitoreo['id_monitoreo_condicion']?>"/>
	<input type="hidden" id="id_sistema_medida" name="id_sistema_medida" value="<?=$array_monitoreo['id_unidad_medida']?>"/>
	<input type="hidden" id="valor_uso_nuevo" name="valor_uso_nuevo" value="<?=$array_monitoreo['valor_nuevo']?>"/>
	<input type="hidden" id="valor_uso_limite" name="valor_uso_limite" value="<?=$array_monitoreo['valor_limite']?>"/>
	<input type="hidden" id="valor_desgaste" name="valor_desgaste"/>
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