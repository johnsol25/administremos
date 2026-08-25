<?php
	use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;


// echo $idtarea;die;
// echo "<pre>lista_partes ";print_r($lista_partes);
// // die;
?>
<style type="text/css">
</style>
<?php ActiveForm::begin(['id' => 'Frpartes', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><h5><label class ="estiloTitulo">Agregar Partes</label></h5></div>
	<?php
		for($e = 0; $e < Yii::$app->params['partesxtarea']; $e++) {
			?>
				<div id = "div_parte-<?=$e?>" class = "col-md-10"><label>parte <?=($e+1)?></label><br>
					<?php
						$array_data = [];
						if($lista_partes){
							foreach($lista_partes AS $value){
								foreach($value AS $key => $data){
									$array_data[$key] = $data;
								}
							}
						}

						echo Select2::widget([
							'id' => 'id_parte-'.$e,
							'name' => 'id_parte-'.$e,
							'size' => Select2::SMALL,
							'data' => $array_data,
							'language' => 'es',
							'options' => [
								'placeholder' => 'Seleccione parte ...',
								'data-id' => 'id_parte-'.$e,
							],
							'pluginOptions' => ['allowClear' => true],
							'pluginEvents' => [
							   "select2:select" => "function() {
									validarOtrospartes(this.id, this.value);
								}",
							   "select2:unselect" => "function() {
									$(this).val('').trigger('change');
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
				<div id = "div_parte-<?=$e?>" class = "col-md-2"><label>Cantidad</label><br>
					<?php	
						echo Html::textInput('cantidad-'.$e, 0, [
							"id" => "cantidad-".$e,
							"data-id" => "cantidad-".$e,
							"class" => "form-control text-center",
							"onkeyup" => "formato_numero(this);",
							"onchange" => "formato_numero(this);",
							"placeholder" => ""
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
	var titulo_agregar_parte = '<label>Agregar partes tarea</label>';
    $(document).ready(function(){




    });

	function validarOtrospartes(id, valor){
		valido = 'S'
		for (var i = 0; i <= <?=Yii::$app->params['partesxtarea']?>; i++) {	
			if($("#id_parte-"+i).val() == valor && $("#id_parte-"+i).attr('id') != id){
				valido = 'N';
			}
		}
		if(valido == 'N'){
			data = [];
			data['success'] = 0;
			data['msg'] = '<label>La parte seleccionada ya está agregada</label>';
			lanzaRespuesta(titulo_agregar_parte, data, false);
			$("#"+id).val('').trigger('change');

		}
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);