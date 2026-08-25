<?php
	use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;

// echo $idtarea;
// echo "<pre>lista_empleados ";print_r($lista_empleados);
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
<?php ActiveForm::begin(['id' => 'Frempleados', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><h5><label class ="estiloTitulo">Agregar Empleados</label></h5></div>
	<?php
		for($e = 0; $e < Yii::$app->params['empleadosxtarea']; $e++) {
			?>
				<div id = "div_empleado-<?=$e?>" class = "col-md-10"><label>empleado <?=($e+1)?></label><br>
				<?php
					$array_data = [];
					foreach($lista_empleados AS $value){
						foreach($value AS $key => $data){
							$array_data[$key] = $data;
						}
					}
				
					echo Select2::widget([
						'id' => 'id_empleado-'.$e,
						'name' => 'id_empleado-'.$e,
						'data' => $array_data,
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione Empleado ...',
							'data-id' => 'id_empleado-'.$e,
						],
						'pluginOptions' => [
							'allowClear' => true,
							'multiple' => false,
							// 'minimumInputLength' => 20,

							// 'ajax' => [
								// 'url' => 'index.php?r=site%2Fglobal-search',
								// 'dataType' => 'json',
								// 'data' => new JsExpression('function(params) { return {q:params.term}; console.log(params);}'),
								// 'processResults' => new JsExpression('function(data,page) { return {results:data.results}; }'),
								// 'cache' => true
							// ],

						],
						'pluginEvents' => [
						    "select2:select" => "function() {
								validarOtrosEmpleados(this.id, this.value);
							}",
						    "select2:unselect" => "function() {
								// $(this).val('').trigger('change');
							}",
						    "select2:opening" => "function() {
								// Si se carga desde el modulo control activos
								$('#cambioPosicion').removeAttr('tabindex', '-1');
							}",
						    "select2:close" => "function() {
								// Si se carga desde el modulo control activos
								$('#cambioPosicion').removeAttr('tabindex', '-1');
							}",
						]
					]);
				?>
				</div>
				<div class = "col-md-2 text-center">
					<label>tiempo</label><br>
					<?php
						echo MaskedInput::widget([
							'id' => 'tiempo-'.$e,
							'name' => 'tiempo-'.$e,
							'mask' => '99:99',
							'options' => ['data-id' => 'Tiempo', 'class' => 'form-control requerido text-center'],
							'clientOptions' => [
								'placeholder' => 'hh:mm',
								'clearMaskOnLostFocus' => false
							],
						]);
					?>
				</div>
				<div class = "col-md-12 clearfix"></div>
			<?php
		}
	?>
	<div class = "col-md-12 clearfix"><br/></div>
</div>

<?php ActiveForm::end();?>
<script type="text/javascript">
	var id_tarea = '<?=$id_tarea?>';
	var titulo_agregar_empleado = '<label>Agregar Empleados Tarea</label>';
    $(document).ready(function(){
		for (var i = 0; i <= <?=Yii::$app->params['empleadosxtarea']?>; i++) {
			$('#tiempo-'+i).val('<?=$tiempo_caracterizacion?>');
		}
    });

	function validarOtrosEmpleados(id, valor){
		valido = 'S'
		for (var i = 0; i <= <?=Yii::$app->params['empleadosxtarea']?>; i++) {	
			if($("#id_empleado-"+i).val() == valor && $("#id_empleado-"+i).attr('id') != id){
				valido = 'N';
			}
		}
		if(valido == 'N'){
			data = [];
			data['success'] = 0;
			data['msg'] = '<label>El empleado seleccionado ya está agregado</label>';
			lanzaRespuesta(titulo_agregar_empleado, data, false);
			$("#"+id).val('').trigger('change');

		}
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);