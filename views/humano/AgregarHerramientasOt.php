<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2


// echo $idtarea;die;
// echo "<pre>lista_herramientas ";print_r($lista_herramientas);
// // die;
?>
<style type="text/css">
</style>
<?php ActiveForm::begin(['id' => 'FrherramientasOT', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><h5><label class ="estiloTitulo">Agregar Herramientas</label></h5></div>
	<?php
		for($e = 0; $e < Yii::$app->params['herramientasxtarea']; $e++) {
			?>
				<div id = "div_herramienta_ot-<?=$e?>" class = "col-md-10"><label>herramienta <?=($e+1)?></label><br>
					<?=Select2::widget([
							'id' => 'id_herramienta_ot-'.$e,
							'name' => 'id_herramienta_ot-'.$e,
							'data' => $lista_herramientas,
							'language' => 'es',
							'size' => Select2::SMALL,
							'options' => [
								'placeholder' => 'Seleccione herramienta ...',
								'data-id' => 'id_herramienta_ot-'.$e,
							],
							'pluginOptions' => ['allowClear' => true],
							'pluginEvents' => [
							   "select2:select" => "function() {
									validarOtrosherramientasot(this.id, this.value);
								}",
							   "select2:unselect" => "function() {
									$(this).val('').trigger('change');
								}"
							]
						]);
					?>
				</div>
				<div id = "div_herramienta_ot-<?=$e?>" class = "col-md-2"><label>Cantidad</label><br>
					<?php
						// echo Select2::widget([
							// 'id' => 'cantidadH_ot-'.$e,
							// 'name' => 'cantidadH_ot-'.$e,
							// 'data' => [1=>1,2=>2,3=>3,4=>4,5=>5,6=>6,7=>7,8=>8,9=>9,10=>10,11=>11,12=>12,13=>13,14=>14,15=>15,16=>16,17=>17,18=>18,19=>19,20=>20],
							// 'value' => 1,
							// 'language' => 'es',
							// 'options' => [
								// 'placeholder' => ' ...',
								// 'data-id' => 'cantidadH_ot-'.$e,
								// 'class' => 'text-center',
							// ],
							// 'pluginOptions' => ['allowClear' => false],
							// 'pluginEvents' => [
							   // "select2:select" => "function() {
									// validarOtrosherramientasot(this.id, this.value);
								// }",
							   // "select2:unselect" => "function() {
									// $(this).val('').trigger('change');
								// }"
							// ]
						// ]);
						
						echo Html::textInput('cantidadH_ot-'.$e, 0, [
							"id" => "cantidadH_ot-".$e,
							"data-id" => "cantidadH_ot-".$e,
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
</div>

<?php ActiveForm::end();?>
<script type="text/javascript">
	var id_tarea = '<?=$id_tarea?>';
	var titulo_agregar_herramienta_ot = '<label>Agregar herramientas Orden Trabajo</label>';
    $(document).ready(function(){




    });

	function validarOtrosherramientasot(id, valor){
		valido = 'S'
		for (var i = 0; i <= <?=Yii::$app->params['herramientasxtarea']?>; i++) {	
			if($("#id_herramienta_ot-"+i).val() == valor && $("#id_herramienta_ot-"+i).attr('id') != id){
				valido = 'N';
			}
		}
		if(valido == 'N'){
			data = [];
			data['success'] = 0;
			data['msg'] = '<label>La herramienta seleccionada ya está agregada</label>';
			lanzaRespuesta(titulo_agregar_herramienta_ot, data, false);
			$("#"+id).val('').trigger('change');
		}
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);