<?php
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\MaskedInput;


// echo $idtarea;die;
// echo "<pre>lista_empleados ";print_r($lista_empleados);
// die;
?>
<style type="text/css">

</style>
<?php ActiveForm::begin(['id' => 'FrempleadosOT', 'method' => 'post',]);?>
<?php
	$cols1 = 12;
	if($tiempo <> 'NO')
		$cols1 = 11;
?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><h5><label class ="estiloTitulo">Agregar Empleados</label></h5></div>

	<?php
		for($e = 0; $e < Yii::$app->params['empleadosxtarea']; $e++) {
			?>
				<div id = "div_empleado_ot-<?=$e?>" class = "col-md-<?=$cols1?>"><label>empleado <?=($e+1)?></label><br/>
					<?php
						echo Select2::widget([
							'id' => 'id_empleado_ot-'.$e,
							'name' => 'id_empleado_ot-'.$e,
							'data' => $lista_empleados,
							'language' => 'es',
							'size' => Select2::SMALL,
							'options' => [
								'placeholder' => 'Seleccione Empleado ...',
								'data-id' => 'id_empleado_ot-'.$e,
							],
							'pluginOptions' => ['allowClear' => true],
							'pluginEvents' => [
							   "select2:select" => "function() {
									validarOtrosEmpleadosOt(this.id, this.value);
								}",
							   "select2:unselect" => "function() {
									$(this).val('').trigger('change');
								}"
							]
						]);
					?>
				</div>

				<?php if($tiempo <> 'NO'){ ?>
					<div class = "col-md-1 text-center">
						<label>tiempo</label><br>
						<?=MaskedInput::widget([
								'id' => 'tiempo_ot-'.$e,
								'name' => 'tiempo_ot-'.$e,
								'mask' => '99:99',
								'options' => ['data-id' => 'Tiempo', 'class' => 'form-control requerido'],
								'clientOptions' => [
									'placeholder' => 'hh:mm',
									'clearMaskOnLostFocus' => false
								],
							]);
						?>
					</div>
				<?php }?>
				<div class = "col-md-12 clearfix"></div>
			<?php
		}
	?>
</div>

<?php ActiveForm::end();?>
<script type="text/javascript">
	var titulo_agregar_empleado_ot = '<label>Agregar Empleados Orden Trabajo</label>';
    $(document).ready(function(){
		for (var i = 0; i <= <?=Yii::$app->params['empleadosxtarea']?>; i++) {
			$('#tiempo_ot-'+i).val('00:00');
		}
    });

	function validarOtrosEmpleadosOt(id, valor){
		valido = 'S'
		for (var i = 0; i <= <?=Yii::$app->params['empleadosxtarea']?>; i++) {	
			if($("#id_empleado_ot-"+i).val() == valor && $("#id_empleado_ot-"+i).attr('id') != id){
				valido = 'N';
			}
		}
		if(valido == 'N'){
			data = [];
			data['success'] = 0;
			data['msg'] = '<label>El empleado seleccionado ya está agregado</label>';
			lanzaRespuesta(titulo_agregar_empleado_ot, data, false);
			$("#"+id).val('').trigger('change');
		}
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);