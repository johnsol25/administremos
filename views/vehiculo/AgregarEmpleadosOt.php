<?php
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\MaskedInput;
use yii\web\JsExpression;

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
<div id="divAgregarEmpleadosOT" class = "col-md-12 col-xs-12">
	<div class = "col-md-11 col-xs-8"><h5><label class ="estiloTitulo">Nuevos Empleados</label></h5></div>

	<div id="" class="col-md-1 col-xs-4 btn-default btn btn-xs text-right" onclick="BntAgregarEmpleadoOT()">
		<span class="glyphicon glyphicon-plus" title="Agregar"></span> <label>Agregar</label>
	</div>

	<?php
		$e = 0;
		// for($e = 0; $e < Yii::$app->params['empleadosxtarea']; $e++) {
			?>
				<div id = "div_empleado_ot-<?=$e?>" data-id="<?=$e?>" class = "div_empleado_ot col-md-<?=$cols1?> col-xs-12"><label>empleado <?=($e+1)?></label><br/>
					<?php
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup = '<span style="color:#00000F"><b>('+repo.codigo+')</b></span> - ' + repo.text;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;
					// Register the formatting script
					$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

					echo Select2::widget([
						'id' => 'id_empleado_ot-'.$e,
						'name' => 'id_empleado_ot-'.$e,
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione Empleado ...',
							'data-id' => 'id_empleado_ot-'.$e,
						],
						'pluginOptions' => [
							'allowClear' => true,
							'minimumInputLength' => 3,
							'ajax' => [
								'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
								'dataType' => 'json',
								'delay' => 350,
								'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
								'processResults' => new JsExpression('function(data, params) {
									$("#id_empleado_ot-'.$e.'").focus();
									return {
										results: $.map(data, function (item) {
											return {
												id: item.id_empleado,
												text: item.nombre,
												nro_identificacion: item.nro_identificacion,
												codigo: item.codigo,
											}
										})
									};
								}'),
								'cache' => true
							],
							'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
							'templateResult' => new JsExpression('formatRepo'),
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

				<?php if($tiempo <> 'NO'){ ?>
					<div id = "div_tiempo_empleado_ot-<?=$e?>" class = "col-md-1 col-xs-12 text-center">
						<label>tiempo</label><br/>
						<?=MaskedInput::widget([
								'id' => 'tiempo_ot-'.$e,
								'name' => 'tiempo_ot-'.$e,
								'mask' => '99:99',
								'options' => ['data-id' => 'Tiempo', 'class' => 'form-control requerido', 'style' => 'text-align: center;'],
								'clientOptions' => [
									'placeholder' => 'hh:mm',
									'clearMaskOnLostFocus' => false
								],
							]);
						?>
					</div>
				<?php }?>
			<?php
		// }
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

	function BntAgregarEmpleadoOT(){
		var data = [];
		var id_select = '';
		var error = '';

		// Validar que la información este completa al agregar empleados
		$('div.div_empleado_ot').each(function() {
			// console.log($(this).context.attributes["data-id"].value);
			id_select = parseInt($(this).context.attributes["data-id"].value) + 1;
			if(!$('#'+'id_empleado_ot-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Seleccione el empleado asociar a la OT</label>';
			}

			if(!$('#'+'tiempo_ot-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Digite el tiempo del empleado asociar a la OT</label>';
			}
		});
		if(error){
			data['success'] = 0;
			data['msg'] = error;
			lanzaRespuesta(titulo_agregar_empleado_ot, data, false);
			return false;
		}

		// Validar que maximo se puede agregar 3 empleados
		if($('div.div_empleado_ot').length == <?=Yii::$app->params['empleadosxtarea']?>){
			data['success'] = 0;
			data['msg'] = '<label>Sólo se puede agregar maximo <?=Yii::$app->params['empleadosxtarea']?> empleados a la OT</label>';
			lanzaRespuesta(titulo_agregar_empleado_ot, data, false);
			return false;
		}

		// Clonar los elementos utilizando jQuery
		var selectClonado = $('#id_empleado_ot-'+<?=$e?>).clone();
		var maskedInputClonado = $('#tiempo_ot-'+<?=$e?>).clone();

		// Asignar  nuevos ID a elementos clonados (opcional)
		selectClonado.attr('id', 'id_empleado_ot-'+id_select).attr('name', 'id_empleado_ot-'+id_select).attr('data-id', 'id_empleado_ot-'+id_select).attr('class', 'form-control');
		maskedInputClonado.attr('id', 'tiempo_ot-'+id_select).attr('name', 'tiempo_ot-'+id_select).attr('data-id', 'Tiempo').attr('class', 'form-control requerido').inputmask('99:99');

		// Agregar nuevas capas para los elementos en el formulario
		$('#divAgregarEmpleadosOT').append('<div class="col-md-12 col-xs-12" style="padding-bottom: 5px;padding-top: 5px;"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></div>');
		$('#divAgregarEmpleadosOT').append('<div id="div_empleado_ot-'+id_select+'" data-id="'+id_select+'" class="div_empleado_ot col-md-11 col-xs-12"><label>empleado '+(id_select +1)+'</label><br/></div>');
		$('#divAgregarEmpleadosOT').append('<div id="div_tiempo_empleado_ot-'+id_select+'" class = "col-md-1 col-xs-12 text-center"><label>tiempo</label><br/></div>');

		// Agregar nuevos elementos al formulario
		$('#divAgregarEmpleadosOT #div_empleado_ot-'+id_select).append(selectClonado);
		$('#divAgregarEmpleadosOT #div_tiempo_empleado_ot-'+id_select).append(maskedInputClonado);

		$('#id_empleado_ot-'+id_select).select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Empleado ...',
			data: { id: 'id_empleado_ot-'+id_select },
			allowClear: true,
			minimumInputLength: 3,
			ajax: {
				url: '<?php echo Yii::$app->request->baseUrl; ?>/index.php?r=empleado%2Fbusquedaempleadosajax',
				dataType: 'json',
				delay: 350,
				data: function(params) {
					return { q: params.term, page: params.page };
				},
				processResults: function(data, params) {
					$('#id_empleado_ot-'+id_select).focus();
					return {
						results: $.map(data, function(item) {
							return {
								id: item.id_empleado,
								text: item.nombre,
								nro_identificacion: item.nro_identificacion,
								codigo: item.codigo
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
		$('#div_empleado_ot-'+id_select+' span.select2-container').addClass("input-sm").attr('style', 'width:100%;');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);