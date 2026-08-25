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
<div id="divAgregarPartes" class = "col-md-12 col-xs-12">
	<div class = "col-md-10 col-xs-8"><h5><label class ="estiloTitulo">Nuevas Partes</label></h5></div>

	<div id="" class="col-md-2 col-xs-4 btn-default btn btn-xs text-right" onclick="BntAgregarParte()">
		<span class="glyphicon glyphicon-plus" title="Agregar"></span> <label>Agregar</label>
	</div>

	<?php
		$e = 0;
		// for($e = 0; $e < Yii::$app->params['partesxtarea']; $e++) {
			?>
				<div id = "div_parte-<?=$e?>" data-id="<?=$e?>" class = "div_parte col-md-10 col-xs-12"><label>parte <?=($e+1)?></label><br>
					<?php
						$array_data = [];
						foreach($lista_partes AS $value){
							foreach($value AS $key => $data){
								$array_data[$key] = $data;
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
				<div id = "div_cantidad_parte-<?=$e?>" class = "col-md-2 col-xs-12"><label>Cantidad</label><br>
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
			<?php
		// }
	?>
</div>
<div class = "col-md-12 col-xs-12 clearfix"><br/></div>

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

	function BntAgregarParte(){
		var data = [];
		var id_select = '';
		var error = '';

		// Validar que la información este completa al agregar partes
		$('div.div_parte').each(function() {
			// console.log($(this).context.attributes["data-id"].value);
			id_select = parseInt($(this).context.attributes["data-id"].value) + 1;
			if(!$('#'+'id_parte-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Seleccione la parte asociar a la tarea</label>';
			}

			if(!$('#'+'cantidad-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Digite la cantidad la parte asociar a la tarea</label>';
			}
		});
		if(error){
			data['success'] = 0;
			data['msg'] = error;
			lanzaRespuesta(titulo_agregar_parte, data, false);
			return false;
		}

		// Validar que maximo se puede agregar 3 partes
		if($('div.div_parte').length == <?=Yii::$app->params['partesxtarea']?>){
			data['success'] = 0;
			data['msg'] = '<label>Sólo se puede agregar maximo <?=Yii::$app->params['partesxtarea']?> partes a la tarea</label>';
			lanzaRespuesta(titulo_agregar_parte, data, false);
			return false;
		}

		// Clonar los elementos utilizando jQuery
		var selectClonado = $('#id_parte-'+<?=$e?>).clone();
		var maskedInputClonado = $('#cantidad-'+<?=$e?>).clone();

		// Asignar  nuevos ID a elementos clonados (opcional)
		selectClonado.attr('id', 'id_parte-'+id_select).attr('name', 'id_parte-'+id_select).attr('data-id', 'id_parte-'+id_select).attr('class', 'form-control');
		maskedInputClonado.attr('id', 'cantidad-'+id_select).attr('name', 'cantidad-'+id_select).attr('data-id', 'cantidad-'+id_select).attr('class', 'form-control text-center');

		// Agregar nuevas capas para los elementos en el formulario
		$('#divAgregarPartes').append('<div class="col-md-12 col-xs-12" style="padding-bottom: 5px;padding-top: 5px;"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></div>');
		$('#divAgregarPartes').append('<div id="div_parte-'+id_select+'" data-id="'+id_select+'" class="div_parte col-md-10 col-xs-12"><label>parte '+(id_select +1)+'</label><br/></div>');
		$('#divAgregarPartes').append('<div id="div_cantidad_parte-'+id_select+'" class = "col-md-2 col-xs-12"><label>Cantidad</label><br/></div>');

		// Agregar nuevos elementos al formulario
		$('#divAgregarPartes #div_parte-'+id_select).append(selectClonado);
		$('#divAgregarPartes #div_cantidad_parte-'+id_select).append(maskedInputClonado);

		$('#id_parte-'+id_select).select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Parte ...',
			data: { id: 'id_parte-'+id_select },
			allowClear: true,
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		});

		// Aplicar estilo small
		$('#div_parte-'+id_select+' span.select2-container').addClass("input-sm").attr('style', 'width:100%;');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);