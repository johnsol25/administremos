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
<div id="divAgregarEmpleados" class = "col-md-12 col-xs-12">
	<div class = "col-md-10 col-xs-8 text-left"><h5><label class ="estiloTitulo">Nuevos Empleados</label></h5></div>

	<div id="" class="col-md-2 col-xs-4 btn-default btn btn-xs text-right" onclick="BntAgregarEmpleado()">
		<span class="glyphicon glyphicon-plus" title="Agregar"></span> <label>Agregar</label>
	</div>

	<?php
		$e = 0;
		// for($e = 0; $e < Yii::$app->params['empleadosxtarea']; $e++) {
			?>
				<div id = "div_empleado-<?=$e?>" data-id="<?=$e?>" class = "div_empleado col-md-10 col-xs-12"><label>empleado <?=($e+1)?></label><br/>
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
				<div id = "div_tiempo_empleado-<?=$e?>" class = "col-md-2 col-xs-12 text-center">
					<label>tiempo</label><br/>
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
			<?php
		// }
	?>
</div>
<div class = "col-md-12 col-xs-12 clearfix"><br/></div>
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

	function BntAgregarEmpleado(){
		var data = [];
		var id_select = '';
		var error = '';

		// Validar que la información este completa al agregar empleados
		$('div.div_empleado').each(function() {
			console.log($(this).context.attributes["data-id"].value);
			id_select = parseInt($(this).context.attributes["data-id"].value) + 1;
			if(!$('#'+'id_empleado-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Seleccione el empleado asociar a la tarea</label>';
			}

			if(!$('#'+'tiempo-'+$(this).context.attributes["data-id"].value).val()){
				error = '<label>Digite el tiempo del empleado asociar a la tarea</label>';
			}
		});
		if(error){
			data['success'] = 0;
			data['msg'] = error;
			lanzaRespuesta(titulo_agregar_empleado, data, false);
			return false;
		}

		// Validar que maximo se puede agregar 3 empleados
		if($('div.div_empleado').length == <?=Yii::$app->params['empleadosxtarea']?>){
			data['success'] = 0;
			data['msg'] = '<label>Sólo se puede agregar maximo <?=Yii::$app->params['empleadosxtarea']?> empleados a la tarea</label>';
			lanzaRespuesta(titulo_agregar_empleado, data, false);
			return false;
		}

		// Clonar los elementos utilizando jQuery
		var selectClonado = $('#id_empleado-'+<?=$e?>).clone();
		var maskedInputClonado = $('#tiempo-'+<?=$e?>).clone();

		// Asignar  nuevos ID a elementos clonados (opcional)
		selectClonado.attr('id', 'id_empleado-'+id_select).attr('name', 'id_empleado-'+id_select).attr('data-id', 'id_empleado-'+id_select).attr('class', 'form-control');
		maskedInputClonado.attr('id', 'tiempo-'+id_select).attr('name', 'tiempo-'+id_select).attr('data-id', 'Tiempo').attr('class', 'form-control requerido text-center').inputmask('99:99');

		// Agregar nuevas capas para los elementos en el formulario
		$('#divAgregarEmpleados').append('<div class="col-md-12 col-xs-12" style="padding-bottom: 5px;padding-top: 5px;"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></div>');
		$('#divAgregarEmpleados').append('<div id="div_empleado-'+id_select+'" data-id="'+id_select+'" class="div_empleado col-md-10 col-xs-12"><label>empleado '+(id_select +1)+'</label><br/></div>');
		$('#divAgregarEmpleados').append('<div id="div_tiempo_empleado-'+id_select+'" class = "col-md-2 col-xs-12 text-center"><label>tiempo</label><br/></div>');

		// Agregar nuevos elementos al formulario
		$('#divAgregarEmpleados #div_empleado-'+id_select).append(selectClonado);
		$('#divAgregarEmpleados #div_tiempo_empleado-'+id_select).append(maskedInputClonado);

		$('#id_empleado-'+id_select).select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Empleado ...',
			data: { id: 'id_empleado-'+id_select },
			allowClear: true,
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		});

		// Aplicar estilo small
		$('#div_empleado-'+id_select+' span.select2-container').addClass("input-sm").attr('style', 'width:100%;');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);