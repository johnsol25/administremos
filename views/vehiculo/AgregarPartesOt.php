<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\web\JsExpression;

// echo $idtarea;die;
// echo "<pre>lista_partes ";print_r($lista_partes);
// // die;
?>
<style type="text/css">
</style>
<?php ActiveForm::begin(['id' => 'FrpartesOT', 'method' => 'post',]);?>
<div id="divAgregarPartesOT" class = "col-md-12 col-xs-12">
	<div class = "col-md-11 col-xs-8"><h5><label class ="estiloTitulo">Nuevas Partes</label></h5></div>

	<div id="" class="col-md-1 col-xs-4 btn-default btn btn-xs text-right" onclick="BntAgregarParteOT()">
		<span class="glyphicon glyphicon-plus" title="Agregar"></span> <label>Agregar</label>
	</div>

	<?php
		$e = 0;
		// for($e = 0; $e < Yii::$app->params['partesxtarea']; $e++) {
			?>
				<div id = "div_parte_ot-<?=$e?>" data-id="<?=$e?>" class = "div_parte_ot col-md-10 col-xs-12"><label>parte <?=($e+1)?></label><br/>
					<?php
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		// console.log('formatRepo ',repo);

		if (repo.loading) {
			return repo.text;
		}

		if(repo.disabled == false){
			if(repo.referencia_inteligente){
				$("#nombre_parte").html(repo.text);
			}

			$("#grupo_inventario").html(repo.grupo_inventario);
			$("#subgrupo_inventario").html(repo.subgrupo_inventario);
			$("#tipo_inventario").html(repo.tipo_inventario);
		}
		if(repo.disabled == undefined){
			$("#nombre_parte").html('');
			$("#grupo_inventario").html('');
			$("#subgrupo_inventario").html('');
			$("#tipo_inventario").html('');
		}

		if(repo.referencia_inteligente){
			var markup = repo.referencia_inteligente+' - '+repo.text+' ('+repo.extension+')';
		}else{
			var markup = repo.text;
		}

		return '<div style="overflow:hidden;">' + markup + '</div>'
	};
JS;
						// Register the formatting script
						$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

						echo Select2::widget([
							'id' => 'id_parte_ot-'.$e,
							'name' => 'id_parte_ot-'.$e,
							'language' => 'es',
							'size' => Select2::SMALL,
							'options' => [
								'placeholder' => 'Seleccione Parte...',
								'data-id' => 'id_parte_ot-'.$e,
							],
							'pluginOptions' => [
								'allowClear' => true,
								'minimumInputLength' => 3,
								'ajax' => [
									'url' => Yii::$app->request->baseUrl.'/index.php?r=parte%2Fbusquedapartesmarcasajax',
									'dataType' => 'json',
									'delay' => 350,
									'data' => new JsExpression('function(params) { return {q:params.term, page: params.page, llamado_desde:"formato_ot"}; }'),
									'processResults' => new JsExpression('function(data, params) {
										$("#id_parte_ot-'.$e.'").focus();
										return {
											results: $.map(data, function (item) {
												return {
													id: item.id_parte_marca,
													text: item.nombre,
													referencia_inteligente: item.referencia_inteligente,
													unidad_medida: item.unidad_medida,
													grupo_inventario: item.grupo_inventario,
													subgrupo_inventario: item.subgrupo_inventario,
													tipo_inventario: item.tipo_inventario,
													extension: item.referencia_alterna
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
				<div id = "div_cantidad_parte_ot-<?=$e?>" class = "col-md-2 col-xs-12"><label>Cantidad</label><br/>
					<?php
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
				<div class = "col-md-12 col-xs-12 clearfix"></div>
			<?php
		// }
	?>
</div>

<?php if(Yii::$app->params['tipoinventario_partes_mostradas_formato_ot']){?>
	<div class = "col-md-12 col-xs-12 clearfix"><br/></div>
	<div class = "col-md-12 col-xs-12">
		<div class="alert alert-info" role="alert" style = "font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important; text-transform: <?=Yii::$app->params['tipo_letra']?> !important;">
			<span class="glyphicon glyphicon-bell"></span>
			<b>Según parametrización del sistema, solo se muestran partes de tipo de inventario <em><?=implode(', ',Yii::$app->params['tipoinventario_partes_mostradas_formato_ot'])?></em></b>
		</div>
	</div>
<?php }?>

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

	function BntAgregarParteOT(){
		var data = [];
		var id_select = '';
		var error = '';

		// Validar que la información este completa al agregar partes
		$('div.div_parte_ot').each(function() {
			// console.log($(this).context.attributes["data-id"].value);
			id_select = parseInt($(this).context.attributes["data-id"].value) + 1;
			if(!$('#'+'id_parte_ot-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Seleccione la parte asociar</label>';
			}

			if(!$('#'+'cantidad_ot-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Digite la cantidad la parte asociar</label>';
			}
		});
		if(error){
			data['success'] = 0;
			data['msg'] = error;
			lanzaRespuesta(titulo_agregar_parte_ot, data, false);
			return false;
		}

		// Validar que maximo se puede agregar 3 partes
		if($('div.div_parte_ot').length == <?=Yii::$app->params['partesxtarea']?>){
			data['success'] = 0;
			data['msg'] = '<label>Sólo se puede agregar maximo <?=Yii::$app->params['partesxtarea']?> partes</label>';
			lanzaRespuesta(titulo_agregar_parte_ot, data, false);
			return false;
		}

		// Clonar los elementos utilizando jQuery
		var selectClonado = $('#id_parte_ot-'+<?=$e?>).clone();
		var maskedInputClonado = $('#cantidad_ot-'+<?=$e?>).clone();

		// Asignar  nuevos ID a elementos clonados (opcional)
		selectClonado.attr('id', 'id_parte_ot-'+id_select).attr('name', 'id_parte_ot-'+id_select).attr('data-id', 'id_parte_ot-'+id_select).attr('class', 'form-control');
		maskedInputClonado.attr('id', 'cantidad_ot-'+id_select).attr('name', 'cantidad_ot-'+id_select).attr('data-id', 'cantidad_ot-'+id_select).attr('class', 'form-control text-center');

		// Agregar nuevas capas para los elementos en el formulario
		$('#divAgregarPartesOT').append('<div class="col-md-12 col-xs-12" style="padding-bottom: 5px;padding-top: 5px;"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></div>');
		$('#divAgregarPartesOT').append('<div id="div_parte_ot-'+id_select+'" data-id="'+id_select+'" class="div_parte_ot col-md-10 col-xs-12"><label>parte '+(id_select +1)+'</label><br/></div>');
		$('#divAgregarPartesOT').append('<div id="div_cantidad_parte_ot-'+id_select+'" class = "col-md-2 col-xs-12"><label>Cantidad</label><br/></div>');

		// Agregar nuevos elementos al formulario
		$('#divAgregarPartesOT #div_parte_ot-'+id_select).append(selectClonado);
		$('#divAgregarPartesOT #div_cantidad_parte_ot-'+id_select).append(maskedInputClonado);

		$('#id_parte_ot-'+id_select).select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Parte ...',
			data: { id: 'id_parte_ot-'+id_select },
			allowClear: true,
			minimumInputLength: 3,
			ajax: {
				url: '<?php echo Yii::$app->request->baseUrl; ?>/index.php?r=parte%2Fbusquedapartesmarcasajax',
				dataType: 'json',
				delay: 350,
				data: function(params) {
					return { q: params.term, page: params.page };
				},
				processResults: function(data, params) {
					$('#id_parte_ot-'+id_select).focus();
					return {
						results: $.map(data, function(item) {
							return {
								id: item.id_parte,
								text: item.nombre,
								referencia_inteligente: item.referencia_inteligente,
								unidad_medida: item.unidad_medida,
								grupo_inventario: item.grupo_inventario,
								subgrupo_inventario: item.subgrupo_inventario,
								tipo_inventario: item.tipo_inventario,
								extension: item.referencia_alterna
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
		$('#div_parte_ot-'+id_select+' span.select2-container').addClass("input-sm").attr('style', 'width:100%;');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);