<?php
	use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;
	use yii\web\JsExpression;


// echo 'proceso = '.$proceso;
// echo 'idtarea = '.$idtarea;
// echo 'idordentrabajo = '.$idordentrabajo;
// echo "<pre>permisos ";print_r($permisos);
// echo "<pre>data_pnc ";print_r($data_pnc->soportePncTareas);
?>
<style type="text/css">
	#divAuditoriaTarea span.asterisco_oblig{
		float: right !important;
		right: 0px !important;
		top: 33px !important;
	}
</style>
<?php ActiveForm::begin(['id' => 'Frauditoria', 'method' => 'post',]);?>
<div id="divPncTarea" class = "col-md-12 col-xs-12">
	<?php if($fuera_garantia ==1){?>
		<br/>
		<div class="alert alert-warning" role="alert">
			<label><b>Advertencia!</b> <em>La parte ya se encuentra fuera de garantía.</em></label>
		</div>
	<?php }?>

	<?php if($fuera_garantia == -1){?>
		<br/>
		<div class="alert alert-warning" role="alert">
			<label><b>Advertencia!</b> <em>La parte no tiene de garantía definida.</em></label>
		</div>
	<?php }?>

	<?php if($generar_pnc !=1){?>
		<br/>
		<div class="alert alert-warning" role="alert">
			<label><b>Advertencia!</b> <em>La acción de la tarea está configurada como no genera pnc</em></label>
		</div>
	<?php }else{?>
		<div class = "col-md-12 col-xs-12"><br/></div>
		<div class = "col-md-12 col-xs-12">
			<label>Descripción de la no conformidad del producto</label>
			<?=Html::textarea('observacion_no_conformidad', $data_pnc->observacion_no_conformidad,['id'=>'observacion_no_conformidad', 'rows'=>6, 'cols'=>5, 'class' => 'form-control requeridoPnc', 'placeholder' => 'Observaciones']);?>
			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
		</div>

		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>

		<div class = "col-md-12 col-xs-12">
			<label>Empleado que reporta PNC</label>
			<?php
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup = '<span style="color:#00000F"><b>('+repo.nro_identificacion+')</b></span> - ' + repo.text;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

				$array_empleados[$data_pnc->id_empleado] = TRIM($data_pnc->empleado->nombre).' '.TRIM($data_pnc->empleado->apellido);

				// Register the formatting script
				$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

				echo Select2::widget([
					'name' => 'id_empleado_pnc',
					'id' => 'id_empleado_pnc',
					'data' => $array_empleados,
					'value' => $data_pnc->id_empleado,
					'language' => 'es',
					'options' => [
						'placeholder' => 'Seleccione usuario ...',
						'class' => 'requeridoPnc',
						'data-id' => 'id_empleado_pnc',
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
								$("#id_empleado_ot").focus();
								return {
									results: $.map(data, function (item) {
										return {
											id: item.id_empleado,
											text: item.nombre,
											nro_identificacion: item.nro_identificacion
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
			<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
		</div>

		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12">
			<label>Soportes</label>
			<?php
				$disabled = false;
				$showRemove = false;
				$showUpload = true;
				if(isset($permisos[3])){
					$disabled = false;
					$showRemove = true;
					$showUpload = true;
				}

				$array_archivos = [];$array_imagenes = [];
				foreach($array_evidencias AS $key => $data){
					$array_archivos[] = array(
						'caption' => str_replace($data_pnc->id_pnc_tarea.'_pnc_','',trim($data)),
						'width' => '120px',
						'showDelete' => $showRemove,
						'showRemove' => $showRemove,
						'showUpload' => $showUpload,
						'key' => $key,
						'url' => Url::to(['/suministros/eliminacionarchivospnc', 'tab'=>'Gestion Tareas']),
					);

					if(strtolower(pathinfo($data, PATHINFO_EXTENSION)) <> 'jpg' && 
						strtolower(pathinfo($data, PATHINFO_EXTENSION)) <> 'jpeg' &&
						strtolower(pathinfo($data, PATHINFO_EXTENSION)) <> 'png' &&
						strtolower(pathinfo($data, PATHINFO_EXTENSION)) <> 'tiff'
					){
						$array_archivos[count($array_archivos) - 1]['type'] = strtolower(pathinfo($data, PATHINFO_EXTENSION));		
					}

					$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/pnc/'.trim($data);	
				}

				echo FileInput::widget([
					'id' => 'soporte_pnc',
					'name' => 'soporte_pnc',
					'disabled' => $disabled,
					'options'=>[
						'enctype' => 'multipart/form-data',
						'multiple '=> true,
					],
					'language' => 'es',
					'pluginOptions' => [
						'maxFileSize'=> Yii::$app->params['maxFileSize'],
						'uploadUrl' => Url::to(['/suministros/guardadoarchivospnc']),
						'minFileCount' => 0,
						'maxFileCount' => 2,
						'overwriteInitial'=> false,
						'initialPreview' => $array_imagenes,
						'initialPreviewDownloadUrl' => 'uploads/soportesot/tarea_'.$idtarea.'-'.$proceso.'-{filename}',
						'initialPreviewConfig' => $array_archivos,
						'purifyHtml' => true,
						'uploadExtraData' => [
							'nombre_modulo' => 'pnc',
							'proceso' => $proceso,
							'id' => $idtarea,
							'id_orden_trabajo' => $idordentrabajo,
							'formulario' => 'tarea',
							'tab' => 'Gestion Tareas',
						],
						'initialPreviewAsData'=> true,
						'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
						'resizePreference' => 'width',
						'showCaption' => false,
						'showUpload' => $showUpload,
						'showRemove' => $showRemove,
						'browseClass' => 'btn btn-primary btn-block',
						'previewClass' => "bg-warning",
						'browseLabel' =>  'Seleccione archivo',
					],
					'pluginEvents'=>[
						"fileloaded" => "function(event, file, previewId, index, reader) {
						}",
						'fileerror'=>'function(event, data, msg) {
						}',
						'fileclear'=>'function(event) {
						}',
						'filebatchselected'=>'function(event) {
							console.log("filebatchselected");
							validarExistenciaArchivo();
							validarCamposObligatoriosPNC();
						}',
						"fileuploaded" => "function(event, file, previewId, index, reader) {
							// CargaInformacionPnc(".$idtarea.");
						}",
					],
					// 'pluginOptions' => [
						// // 'showDelete' => false,
						// // 'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
					// ],
				]);
			?>
			<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
		</div>

		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>

		<div class = "col-md-12 col-xs-12">
			<label>Usuario Creador</label>
			<label class="form-control"><?=TRIM($data_pnc->usuario->empleados[0]->nombre).' '.TRIM($data_pnc->usuario->empleados[0]->apellido)?></label>
		</div>

		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>

		<div class = "col-md-12 col-xs-12">
			<label>Fecha creación</label>
			<label class="form-control"><?=$data_pnc->fecha_creacion?></label>
		</div>
	<?php }?>

	<div class = "col-md-12 col-xs-12 clearfix"><br/></div>
</div>
<?php ActiveForm::end();?>
<script type="text/javascript">
	var valor_garantia = '<?=$valor_garantia?>';
	var fecha_anterior_ejecucion_tarea = '<?=$fecha_anterior_ejecucion_tarea?>';
	var fuera_garantia = '<?=$fuera_garantia?>';
	var generar_pnc = '<?=$generar_pnc?>';
    $(document).ready(function(){

    });

	function validarExistenciaArchivo(){
		var data = [];var msg = '';var array_archivos = [];
		$("div#InformacionPnc div.file-preview-thumbnails div.kv-preview-thumb").each(function(){
			var id = $(this).context.attributes.id.value;
			var nombre = $('#'+id+' div.file-thumbnail-footer div.file-caption-info').html();
			// console.log('id ',id, 'nombre ',nombre);
			array_archivos[array_archivos.length] = nombre;
		});

		if(validarDuplicadosArray(array_archivos).length > 0){
			data['success'] = 0;
			msg = '<label>El archivo ya fue agregado</label>';
			data['msg'] = msg;
			lanzaRespuesta(titulo, data);
			setTimeout(function(){
				$('#soporte_pnc').fileinput('clear');
			}, 1);
		}

		if(msg){
			return msg;
		}
	}

	function validarCamposObligatoriosPNC(){
		var data = [];
		$("#InformacionPnc .requeridoPnc").each(function(){
			// console.log('pnc tarea ', this, $(this).val());
			if(!$(this).val()){
				data['success'] = 0;
				data['msg'] = '<label>Complete la información del PNC para la tarea</label>';
				lanzaRespuesta(titulo, data);
				$('#soporte_pnc').fileinput('clear');
				return false;
			}
		});
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);