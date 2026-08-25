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
// echo "<pre>lista_herramientas ";print_r($lista_herramientas);
// // die;
?>
<style type="text/css">
</style>
<?php ActiveForm::begin(['id' => 'Frherramientas', 'method' => 'post',]);?>
<div id="divAgregarHerramientas" class = "col-md-12 col-xs-12">
	<div class = "col-md-10 col-xs-8 clearfix"><h5><label class ="estiloTitulo">Nuevas Herramientas</label></h5></div>

	<div id="" class="col-md-2 col-xs-4 btn-default btn btn-xs text-right" onclick="BntAgregarHerramienta()">
		<span class="glyphicon glyphicon-plus" title="Agregar"></span> <label>Agregar</label>
	</div>

	<?php
		$e = 0;
		// for($e = 0; $e < Yii::$app->params['herramientasxtarea']; $e++) {
			?>
				<div id = "div_herramienta-<?=$e?>" data-id="<?=$e?>" class = "div_herramienta col-md-10 col-xs-12"><label>herramienta <?=($e+1)?></label><br>
					<?php 
						$array_data = [];
						foreach($lista_herramientas AS $value){
							foreach($value AS $key => $data){
								$array_data[$key] = $data;
							}
						}
					
						echo Select2::widget([
							'id' => 'id_herramienta-'.$e,
							'name' => 'id_herramienta-'.$e,
							'data' => $array_data,
							'language' => 'es',
							'size' => Select2::SMALL,
							'options' => [
								'placeholder' => 'Seleccione herramienta ...',
								'data-id' => 'id_herramienta-'.$e,
							],
							'pluginOptions' => ['allowClear' => true],
							'pluginEvents' => [
							   "select2:select" => "function() {
									validarOtrosherramientas(this.id, this.value);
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
				<div id = "div_cantidad_herramienta-<?=$e?>" class = "col-md-2 col-xs-12"><label>Cantidad</label><br>
					<?php
						// echo Select2::widget([
							// 'id' => 'cantidadH-'.$e,
							// 'name' => 'cantidadH-'.$e,
							// 'data' => [1=>1,2=>2,3=>3,4=>4,5=>5,6=>6,7=>7,8=>8,9=>9,10=>10,11=>11,12=>12,13=>13,14=>14,15=>15,16=>16,17=>17,18=>18,19=>19,20=>20],
							// 'value' => 1,
							// 'language' => 'es',
							// 'options' => [
								// 'placeholder' => ' ...',
								// 'data-id' => 'cantidadH-'.$e,
								// 'class' => 'text-center',
							// ],
							// 'pluginOptions' => ['allowClear' => false],
							// 'pluginEvents' => [
							   // "select2:select" => "function() {
									// validarOtrosherramientas(this.id, this.value);
								// }",
							   // "select2:unselect" => "function() {
									// $(this).val('').trigger('change');
								// }"
							// ]
						// ]);
						echo Html::textInput('cantidadH-'.$e, 0, [
							"id" => "cantidadH-".$e,
							"data-id" => "cantidadH-".$e,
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
	var titulo_agregar_herramienta = '<label>Agregar herramientas tarea</label>';
    $(document).ready(function(){

    });

	function validarOtrosherramientas(id, valor){
		valido = 'S'
		for (var i = 0; i <= <?=Yii::$app->params['herramientasxtarea']?>; i++) {	
			if($("#id_herramienta-"+i).val() == valor && $("#id_herramienta-"+i).attr('id') != id){
				valido = 'N';
			}
		}
		if(valido == 'N'){
			data = [];
			data['success'] = 0;
			data['msg'] = '<label>La herramienta seleccionada ya está agregada</label>';
			lanzaRespuesta(titulo_agregar_herramienta, data, false);
			$("#"+id).val('').trigger('change');
		}
	}

	function BntAgregarHerramienta(){
		var data = [];
		var id_select = '';
		var error = '';

		// Validar que la información este completa al agregar herramientas
		$('div.div_herramienta').each(function() {
			// console.log($(this).context.attributes["data-id"].value);
			id_select = parseInt($(this).context.attributes["data-id"].value) + 1;
			if(!$('#'+'id_herramienta-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Seleccione el herramienta asociar a la tarea</label>';
			}

			if(!$('#'+'cantidadH-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Digite la cantidad herramienta asociar a la tarea</label>';
			}
		});
		if(error){
			data['success'] = 0;
			data['msg'] = error;
			lanzaRespuesta(titulo_agregar_herramienta, data, false);
			return false;
		}

		// Validar que maximo se puede agregar 3 herramientas
		if($('div.div_herramienta').length == <?=Yii::$app->params['herramientasxtarea']?>){
			data['success'] = 0;
			data['msg'] = '<label>Sólo se puede agregar maximo <?=Yii::$app->params['herramientasxtarea']?> herramientas a la tarea</label>';
			lanzaRespuesta(titulo_agregar_herramienta, data, false);
			return false;
		}

		// Clonar los elementos utilizando jQuery
		var selectClonado = $('#id_herramienta-'+<?=$e?>).clone();
		var maskedInputClonado = $('#cantidadH-'+<?=$e?>).clone();

		// Asignar  nuevos ID a elementos clonados (opcional)
		selectClonado.attr('id', 'id_herramienta-'+id_select).attr('name', 'id_herramienta-'+id_select).attr('data-id', 'id_herramienta-'+id_select).attr('class', 'form-control');
		maskedInputClonado.attr('id', 'cantidadH-'+id_select).attr('name', 'cantidadH-'+id_select).attr('data-id', 'cantidadH-'+id_select).attr('class', 'form-control text-center');

		// Agregar nuevas capas para los elementos en el formulario
		$('#divAgregarHerramientas').append('<div class="col-md-12 col-xs-12" style="padding-bottom: 5px;padding-top: 5px;"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></div>');
		$('#divAgregarHerramientas').append('<div id="div_herramienta-'+id_select+'" data-id="'+id_select+'" class="div_herramienta col-md-10 col-xs-12"><label>herramienta '+(id_select +1)+'</label><br/></div>');
		$('#divAgregarHerramientas').append('<div id="div_cantidad_herramienta-'+id_select+'" class = "col-md-2 col-xs-12"><label>Cantidad</label><br/></div>');

		// Agregar nuevos elementos al formulario
		$('#divAgregarHerramientas #div_herramienta-'+id_select).append(selectClonado);
		$('#divAgregarHerramientas #div_cantidad_herramienta-'+id_select).append(maskedInputClonado);

		$('#id_herramienta-'+id_select).select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Herramienta ...',
			data: { id: 'id_herramienta-'+id_select },
			allowClear: true,
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		});

		// Aplicar estilo small
		$('#div_herramienta-'+id_select+' span.select2-container').addClass("input-sm").attr('style', 'width:100%;');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);