<?php
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;

// echo "idtarea".$idtarea;
// echo "proceso = ".$proceso;die;
// echo "<pre>array_evidencias";print_r($array_evidencias);
// die;
?>

<style type="text/css">
</style>
<?php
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
?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><br/></div>

	<div id ="#Frevidencias" class = "col-md-12 col-xs-12">
		<input type="hidden" id="archivo_evidencia" name ="archivo_evidencia">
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
			if(isset($array_evidencias)){
				foreach($array_evidencias AS $key => $data){
					$array_archivos[] = array(
						'caption' => str_replace('tarea_'.$idtarea.'-'.$proceso.'-','',trim($data)),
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
					'id' => 'evidencia',
					'name' => 'evidencia',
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
						'maxFileCount' => 2,
						'overwriteInitial'=> false,
						'initialPreview' => $array_imagenes,
						'initialPreviewDownloadUrl' => 'uploads/soportesot/tarea_'.$idtarea.'-'.$proceso.'-{filename}',
						'initialPreviewConfig' => $array_archivos,
						'purifyHtml' => true,
						'uploadExtraData' => [
							'nombre_modulo' => $proceso,
							'id' => $idtarea,
							'formulario' => 'tarea',
							'tipo' => 21,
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
							// console.log(file);
							// $('#enviar').removeAttr('disabled');
							$('#archivo_evidencia').val('1');
						}",
					   'fileerror'=>'function(event, data, msg) {
							// $("#enviar").attr("disabled","disabled");
						}',
					   'fileclear'=>'function(event) {
							$("#archivo_evidencia").val("0");
						}',
					],

					// 'pluginOptions' => [
						// // 'showDelete' => false,
						// // 'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
					// ],
				]);
			}

		?>
	</div>
	<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
</div>
<script type="text/javascript">
var id_tarea = '<?=$id_tarea?>';
$(document).ready(function(){

});
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);