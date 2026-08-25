<?php
    use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	// use yii\bootstrap\Modal;

// echo "<pre>array_complementaria ";print_r($array_complementaria);
// echo "<pre>permisos ";print_r($permisos);
// echo "<pre>idtarea = ";print_r($idtarea);
// die;
?>
<style type="text/css">

</style>
<?php
    // Modal::begin([
    //     'header'=>'',
    //     'footer'=>'',
    //     'id'=>'myModal',
    //     'size'=>'modal-xs',
    //     'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    // ]);
    // Modal::end();
?>
<?php ActiveForm::begin(['id' => 'FrcomplementariaOT', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><br/></div>
	
	<div class = "col-md-1">
		<label>Estado</label>
	</div>
	<div class = "col-md-4">
		<?= Html::label($array_complementaria['estado'], 'estado_ot', ['id'=>'estado_ot', 'class' => 'form-control']) ?>
	</div>
	<div class = "col-md-12 clearfix"></div>	
	
	<?php if($array_complementaria['ot_infomante']){?>
		<div class = "col-md-1">
			<label>Ot infomante</label>
		</div>
		<div class = "col-md-4">
			<?= Html::label($array_complementaria['ot_infomante'], 'ot_infomante', ['id'=>'ot_infomante', 'class' => 'form-control']) ?>
		</div>
		<div class = "col-md-12 clearfix"></div>
	<?php }?>
	
	<div class = "col-md-1">
		<label>Observación</label>
	</div>
	<div class = "col-md-11">
		<?= Html::textarea('observacion_ot', $array_complementaria['observacion'], ['id'=>'observacion_ot', 'rows'=>6, 'cols'=>5, 'class' => 'form-control', 'placeholder' => 'Observaciones']) ?>
	</div>

	<?php if($proceso == 'cierre' && $array_complementaria['id_estado'] == Yii::$app->params['estado_cierre']){?>
		<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
		<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
		<div class = "col-md-12 clearfix"></div><div class = "col-md-12 clearfix"></div>
		<div class = "col-md-1">
			<label>Datos cierre</label>
		</div>

		<div class = "col-md-6">
			<label class="form-control">
				<div class="row">
					<div class="col-md-4">FECHA CIERRE:</div><div class="col-md-8"><?=$data_usuario_cierre['fecha_cierre']?></div>
				</div>
				<div class="row">
					<div class="col-md-4">USUARIO CIERRE:</div><div class="col-md-8"><?=$data_usuario_cierre['usuario'].' - '.$data_usuario_cierre['nombre']?></div>
				</div>
			</label>
		</div>
	<?php }?>
</div>
<?php ActiveForm::end();?>
<script type="text/javascript">
    $(document).ready(function(){
		$('#divBtnOT').html('<label><button type = "button" id = "btnGuardarOT" name = "btnGuardarOT" class="btn btn-primary btn-xs" onclick = "cargarInfoOT()">Cerrar Orden Trabajo</button></label>');
		if(("<?=$array_complementaria['id_estado']?>" == "<?=Yii::$app->params['estado_cierre']?>" &&
			"<?=isset($permisos[29])?$permisos[29]:''?>" == '') ||
			"<?=$idtarea?>" == ''
		){
			// Condicional para cierre definitivo y permiso para editar ot cerrada definitivamente
			if("<?=isset($permisos[30])?$permisos[30]:''?>" == '' && "<?=isset($permisos[69])?$permisos[69]:''?>" == ''){
				$('#divBtnOT').html('');
			}
		}
    });
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);