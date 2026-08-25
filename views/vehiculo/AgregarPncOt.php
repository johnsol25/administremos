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

// echo "<pre>array_evidencias";print_r($array_evidencias);die;
?>
<style type="text/css">
</style>
<?php
/*
    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4>VER DOCUMENTO</h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();
*/
?>
<div id="divPncOt" class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><br/></div>

	<div class = "col-md-12 col-xs-12">
		<label>Descripción de la no conformidad del producto</label>
		<?=Html::textarea('observacion_no_conformidad_ot', $data_pnc->observacion_no_conformidad,['id'=>'observacion_no_conformidad_ot', 'rows'=>6, 'cols'=>5, 'class' => 'form-control requeridoPncOt', 'placeholder' => 'Observaciones']);?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-12 col-xs-12">
		<label>Soportes</label>
		<?php
			$disabled = true;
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
					'caption' => str_replace('ot_'.$id_orden_trabajo.'-'.$proceso.'-','',trim($data)),
					'width' => '120px',
					'showDelete' => $showRemove,
					'showRemove' => $showRemove,
					'showUpload' => $showUpload,
					'key' => $key,
					'url' => Url::to(['/vehiculo/eliminacionarchivos']),
				);

				if(strtolower(pathinfo($data, PATHINFO_EXTENSION)) <> 'jpg' && 
					strtolower(pathinfo($data, PATHINFO_EXTENSION)) <> 'jpeg' &&
					strtolower(pathinfo($data, PATHINFO_EXTENSION)) <> 'png' &&
					strtolower(pathinfo($data, PATHINFO_EXTENSION)) <> 'tiff'
				){
					$array_archivos[count($array_archivos) - 1]['type'] = strtolower(pathinfo($data, PATHINFO_EXTENSION));		
				}

				$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/soportesot/'.trim($data);	
			}		

			echo FileInput::widget([
				'id' => 'soporte_pnc_ot',
				'name' => 'soporte_pnc_ot',
				'disabled' => $disabled,
				'options'=>[
					'enctype' => 'multipart/form-data',
					'multiple '=> true,
				],
				'language' => 'es',
				'pluginOptions' => [
					'maxFileSize'=> Yii::$app->params['maxFileSize'],
					'uploadUrl' => Url::to(['/vehiculo/guardadoarchivos']),
					'minFileCount' => 0,
					'maxFileCount' => 4,
					'overwriteInitial'=> false,
					'initialPreview' => $array_imagenes,
                    'initialPreviewDownloadUrl' => 'uploads/soportesot/{filename}',
					'initialPreviewConfig' => $array_archivos,
					'purifyHtml' => true,
					'uploadExtraData' => [
						'nombre_modulo' => $proceso,
						'id' => $id_orden_trabajo,
						'formulario' => 'ot',
						'tipo' => 22,
					],
					'initialPreviewAsData'=> true,
					'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
					'resizePreference' => 'width',
					'showCaption' => false,
					'showRemove' => $showRemove,
                    'showUpload' => $showUpload,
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
						validarCamposObligatoriosPNCOt();
					}',
				    "fileuploaded" => "function(event, file, previewId, index, reader) {
						// CargaInformacionPncOt(".$id_orden_trabajo.");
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
				'name' => 'id_empleado_pnc_ot',
				'id' => 'id_empleado_pnc_ot',
				'data' => $array_empleados,
				'value' => $data_pnc->id_empleado,
				'language' => 'es',
				'options' => [
					'placeholder' => 'Seleccione usuario ...',
					'class' => 'requeridoPncOt',
					'data-id' => 'id_empleado_pnc_ot',
				],
				'pluginOptions' => [
					'allowClear' => false,
					'minimumInputLength' => 3,
					'ajax' => [
						'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
						'dataType' => 'json',
						'delay' => 350,
						'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
						'processResults' => new JsExpression('function(data, params) {
							$("#id_empleado_pnc_ot").focus();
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
	
	<div class = "col-md-12 col-xs-12 clearfix"><br/></div>
</div>
<script type="text/javascript">
	var id_tarea = '<?=$id_tarea?>';
    $(document).ready(function(){

    });

	function validarCamposObligatoriosPNCOt(){
		var data = [];
		$("#InformacionPncOt .requeridoPncOt").each(function(){
			// console.log('pnc ot ', this, $(this).val());
			if(!$(this).val()){
				data['success'] = 0;
				data['msg'] = '<label>Complete la información del PNC para la orden de trabajo</label>';
				lanzaRespuesta(titulo, data);
				$('#soporte_pnc_ot').fileinput('clear');
				return false;
			}
		});
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);