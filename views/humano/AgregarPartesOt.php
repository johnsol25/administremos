<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2


// echo $idtarea;die;
// echo "<pre>lista_partes ";print_r($lista_partes);
// // die;
?>
<style type="text/css">
</style>
<?php ActiveForm::begin(['id' => 'FrpartesOT', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 col-xs-12"><h5><label class ="estiloTitulo">Agregar Partes</label></h5></div>
	<?php
		for($e = 0; $e < Yii::$app->params['partesxtarea']; $e++) {
			?>
				<div id = "div_parte_ot-<?=$e?>" class = "col-md-10"><label>parte <?=($e+1)?></label><br>
					<?=Select2::widget([
							'id' => 'id_parte_ot-'.$e,
							'name' => 'id_parte_ot-'.$e,
							'data' => $lista_partes,
							'language' => 'es',
							'size' => Select2::SMALL,
							'options' => [
								'placeholder' => 'Seleccione parte ...',
								'data-id' => 'id_parte_ot-'.$e,
							],
							'pluginOptions' => ['allowClear' => true],
							'pluginEvents' => [
							   "select2:select" => "function() {
									validarOtrospartesot(this.id, this.value);
								}",
							   "select2:unselect" => "function() {
									$(this).val('').trigger('change');
								}"
							]
						]);
					?>
				</div>
				<div id = "div_parte_ot-<?=$e?>" class = "col-md-2"><label>Cantidad</label><br>
					<?php
						// echo Select2::widget([
							// 'id' => 'cantidad_ot-'.$e,
							// 'name' => 'cantidad_ot-'.$e,
							// 'data' => [1=>1,2=>2,3=>3,4=>4,5=>5,6=>6,7=>7,8=>8,9=>9,10=>10,11=>11,12=>12,13=>13,14=>14,15=>15,16=>16,17=>17,18=>18,19=>19,20=>20],
							// 'value' => 1,
							// 'language' => 'es',
							// 'options' => [
								// 'placeholder' => ' ...',
								// 'data-id' => 'cantidad_ot-'.$e,
								// 'class' => 'text-center',
							// ],
							// 'pluginOptions' => ['allowClear' => false],
							// 'pluginEvents' => [
							   // "select2:select" => "function() {
									// validarOtrospartesot(this.id, this.value);
								// }",
							   // "select2:unselect" => "function() {
									// $(this).val('').trigger('change');
								// }"
							// ]
						// ]);
						
						echo Html::textInput('cantidad_ot-'.$e, 0, [
							"id" => "cantidad_ot-".$e,
							"data-id" => "cantidad_ot-".$e,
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
	var titulo_agregar_parte_ot = '<label>Agregar partes Orden Trabajo</label>';
    $(document).ready(function(){

    });

	function validarOtrospartesot(id, valor){
		valido = 'S'
		for (var i = 0; i <= <?=Yii::$app->params['partesxtarea']?>; i++) {	
			if($("#id_parte_ot-"+i).val() == valor && $("#id_parte_ot-"+i).attr('id') != id){
				valido = 'N';
			}
		}
		if(valido == 'N'){
			$("#"+id).val('').trigger('change');
			data = [];
			data['success'] = 0;
			data['msg'] = '<label>La parte seleccionada ya está agregada</label>';
			lanzaRespuesta(titulo_agregar_parte_ot, data, false);
		}
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);