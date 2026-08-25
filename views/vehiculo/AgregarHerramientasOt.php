<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\web\JsExpression;

// echo $idtarea;die;
// echo "<pre>lista_herramientas ";print_r($lista_herramientas);
// // die;
?>
<style type="text/css">
</style>
<?php ActiveForm::begin(['id' => 'FrherramientasOT', 'method' => 'post',]);?>
<div id="divAgregarHerramientasOT" class = "col-md-12 col-xs-12">
	<div class = "col-md-11 col-xs-8 clearfix"><h5><label class ="estiloTitulo">Nuevas Herramientas</label></h5></div>

	<div id="" class="col-md-1 col-xs-4 btn-default btn btn-xs text-right" onclick="BntAgregarHerramientaOT()">
		<span class="glyphicon glyphicon-plus" title="Agregar"></span> <label>Agregar</label>
	</div>

	<?php
		$e = 0;
		// for($e = 0; $e < Yii::$app->params['herramientasxtarea']; $e++) {
			?>
				<div id = "div_herramienta_ot-<?=$e?>" data-id="<?=$e?>" class = "div_herramienta_ot col-md-10 col-xs-12"><label>herramienta <?=($e+1)?></label><br>
					<?php

// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		// console.log('formatRepo ',repo);

		if (repo.loading) {
			return repo.text;
		}

		if(repo.referencia_inteligente){
			var markup = repo.text+' - '+repo.referencia_inteligente;
		}else{
			var markup = repo.text;
		}

		return '<div style="overflow:hidden;">' + markup + '</div>'
	};
JS;
						// Register the formatting script
						$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

						echo Select2::widget([
							'id' => 'id_herramienta_ot-'.$e,
							'name' => 'id_herramienta_ot-'.$e,
							'language' => 'es',
							'size' => Select2::SMALL,
							'options' => [
								'placeholder' => 'Seleccione Herramienta...',
								'data-id' => 'id_herramienta_ot-'.$e,
							],
							'pluginOptions' => [
								'allowClear' => true,
								'minimumInputLength' => 3,
								'ajax' => [
									'url' => Yii::$app->request->baseUrl.'/index.php?r=herramienta%2Fbusquedaherramientaajax',
									'dataType' => 'json',
									'delay' => 350,
									'data' => new JsExpression('function(params) { return {q:params.term, page: params.page, llamado_desde:"formato_ot"}; }'),
									'processResults' => new JsExpression('function(data, params) {
										$("#id_parte").focus();
										return {
											results: $.map(data, function (item) {
												return {
													id: item.id_herramienta,
													text: item.nombre,
													referencia_inteligente: item.referencia_inteligente,
												}
											})
										};
									}'),
									'cache' => true
								],
								'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
								'templateResult' => new JsExpression('formatRepo'),
								'templateSelection' => new JsExpression('formatRepo'),
							],
							'pluginEvents' => [
								"select2:select" => "function() {

								}",
								"select2:unselect" => "function() {

								}"
							]
						]);

					?>
				</div>
				<div id = "div_cantidad_herramienta_ot-<?=$e?>" class = "col-md-2 col-xs-12"><label>Cantidad</label><br>
					<?php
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
			<?php
		// }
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

	function BntAgregarHerramientaOT(){
		var data = [];
		var id_select = '';
		var error = '';

		// Validar que la información este completa al agregar herramientas
		$('div.div_herramienta_ot').each(function() {
			// console.log($(this).context.attributes["data-id"].value);
			id_select = parseInt($(this).context.attributes["data-id"].value) + 1;
			if(!$('#'+'id_herramienta_ot-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Seleccione el herramienta asociar a la OT</label>';
			}

			if(!$('#'+'cantidadH_ot-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Digite la cantidad herramienta asociar a la OT</label>';
			}
		});
		if(error){
			data['success'] = 0;
			data['msg'] = error;
			lanzaRespuesta(titulo_agregar_herramienta_ot, data, false);
			return false;
		}

		// Validar que maximo se puede agregar 3 herramientas
		if($('div.div_herramienta_ot').length == <?=Yii::$app->params['herramientasxtarea']?>){
			data['success'] = 0;
			data['msg'] = '<label>Sólo se puede agregar maximo <?=Yii::$app->params['herramientasxtarea']?> herramientas a la OT</label>';
			lanzaRespuesta(titulo_agregar_herramienta_ot, data, false);
			return false;
		}

		// Clonar los elementos utilizando jQuery
		var selectClonado = $('#id_herramienta_ot-'+<?=$e?>).clone();
		var maskedInputClonado = $('#cantidadH_ot-'+<?=$e?>).clone();

		// Asignar  nuevos ID a elementos clonados (opcional)
		selectClonado.attr('id', 'id_herramienta_ot-'+id_select).attr('name', 'id_herramienta_ot-'+id_select).attr('data-id', 'id_herramienta_ot-'+id_select).attr('class', 'form-control');
		maskedInputClonado.attr('id', 'cantidadH_ot-'+id_select).attr('name', 'cantidadH_ot-'+id_select).attr('data-id', 'cantidadH_ot-'+id_select).attr('class', 'form-control text-center');

		// Agregar nuevas capas para los elementos en el formulario
		$('#divAgregarHerramientasOT').append('<div class="col-md-12 col-xs-12" style="padding-bottom: 5px;padding-top: 5px;"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></div>');
		$('#divAgregarHerramientasOT').append('<div id="div_herramienta_ot-'+id_select+'" data-id="'+id_select+'" class="div_herramienta_ot col-md-10 col-xs-12"><label>herramienta '+(id_select +1)+'</label><br/></div>');
		$('#divAgregarHerramientasOT').append('<div id="div_cantidad_herramienta_ot-'+id_select+'" class = "col-md-2 col-xs-12"><label>Cantidad</label><br/></div>');

		// Agregar nuevos elementos al formulario
		$('#divAgregarHerramientasOT #div_herramienta_ot-'+id_select).append(selectClonado);
		$('#divAgregarHerramientasOT #div_cantidad_herramienta_ot-'+id_select).append(maskedInputClonado);

		$('#id_herramienta_ot-'+id_select).select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Herramienta ...',
			data: { id: 'id_herramienta_ot-'+id_select },
			allowClear: true,
			minimumInputLength: 3,
			ajax: {
				url: '<?php echo Yii::$app->request->baseUrl; ?>/index.php?r=herramienta%2Fbusquedaherramientaajax',
				dataType: 'json',
				delay: 350,
				data: function(params) {
					return { q: params.term, page: params.page };
				},
				processResults: function(data, params) {
					$('#id_herramienta_ot-'+id_select).focus();
					return {
						results: $.map(data, function(item) {
							return {
								id: item.id_herramienta,
								text: item.nombre,
								referencia_inteligente: item.referencia_inteligente,
							};
						})
					};
				},
				cache: true
			},
			escapeMarkup: function(markup) { return markup; },
			templateResult: formatRepo
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		});

		// Aplicar estilo small
		$('#div_herramienta_ot-'+id_select+' span.select2-container').addClass("input-sm").attr('style', 'width:100%;');
	}

</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);