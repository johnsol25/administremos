<?php
use yii\helpers\Html;
use kartik\file\FileInput;
use yii\helpers\Url;
use yii\bootstrap\Modal;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Recorridos-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
?>
<!DOCTYPE html>
<html>
<head>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    #export_content{
        display: none  !important;
    }

    iframe{
        height: 600px;
        width: 100%;
        border: 2px solid #ccc;
    }

    #text_boton{
        font-size: 0.7em;
        font-weight: bold;
    }
</style>
</head>
<?php
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();
?>
<body>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo);?></label></h4></div>
                <div class="panel-body">
                    <div class="col-md-12 clearfix"></div>
                    <div class="row">
                        <?php
							if(!Yii::$app->params['link_gps_empresa'][Yii::$app->user->identity->id_empresa]){
								?>
									<div class="col-md-12 col-xs-12" style='min-height: 300px'>
										<h2 class="text-center alert-danger">
											<br/><label>Error en la configuración. <br/><em>Contacte al administrador del sistema</em> </label><br/><br/>
										</h2>
									</div>
								<?php
							}else{
								$ilustrativa = realpath(dirname(__FILE__)).'/../../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/externoGPS.png';
								$width = '40px';
								if (file_exists($ilustrativa)){
									?>
										<div class="col-md-1">
											<div class="btn-group" role="group" aria-label="...">
											<?php
												$i=0;	
												foreach (Yii::$app->params['link_gps_empresa'][Yii::$app->user->identity->id_empresa] as $key => $value) {
													$value['texto']= str_replace(' ', '<br>', $value['texto']);
													$doc = isset($value['documentos'])?$value['documentos']:null;
													if($i==0){
														$link = $value['link'];
														$div_doc = $doc;
													}

													?>
													<button id="b<?=$i?>" type="button" class="sitios btn btn-default" onclick="CargarSitio('<?=$value['link']?>', this.id, '<?=$doc?>')" style="width: 83px;">
														<img src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente/<?=Yii::$app->user->identity->empresa?>/<?=$value['icono']?>" style="width: <?=$width?>" onclick="CargarSitio('<?=$value['link']?>', this.id, '<?=$doc?>')"/><br/>
														<label id="text_boton"><?=$value['texto']?></label>
													</button>
													<?php
													$i++;
												}
											?>
											</div>
										</div>

										<div class="col-md-11">
											<div id="div_iframe" class="col-md-12 text-left" style="z-index:2; position: relative;left: -10px">
												<iframe id="sitio" onload='$("#loading").addClass("hide");'></iframe>
											</div>
											<div class="col-md-12 clearfix"></div>
											<div class="col-md-1"></div>
											<div id="div_documentos" class="col-md-12 hide" style="z-index:2; position: relative;left: -19px">
												<div class="col-md-12 clearfix"><hr></div>
												<form>
												<div class="col-md-12">
													<div class="col-md-4">
														<input type="text" id="nombreArchivo" name="nombreArchivo" placeholder="Descripción" class="form-control">
													</div>
													<div class="col-md-6">
														<?php
															// Control display of widget elements
															echo FileInput::widget([
																'name' => 'archivo',
																'id' => 'archivo',
																'options'=>[
																	'enctype' => 'multipart/form-data',
																	'multiple'=>false,
																],
																'language' => 'es',
																'pluginOptions' => [
																	'maxFileSize'=> Yii::$app->params['maxFileSize'],
																	'previewClass' => "bg-warning",
																	'showPreview' => false,
																	'showCaption' => true,
																	'showRemove' => true,
																	'showUpload' => false,
																	'browseClass' => 'btn btn-primary btn-block',
																	// 'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
																	'browseLabel' =>  'Examinar',
																	'initialPreviewAsData'=> true,
																	// // 'allowedFileTypes' => ["imagen"],
																	'allowedFileExtensions' => ["xls","xlsx","pdf"],
																]
															]);
														?>
													</div>
													<div class="col-md-2 text-right"><button type="submit" class="btn btn-sm btn-primary">Subir archivo</button></div>

													<div class="col-md-12 clearfix">
														<label class="nota">Solo se permite archivos excel y de máximo <?=Yii::$app->params['maxFileSize']?>B</label><br/><br/>
													</div>
													<div id="listadocs" class="col-md-12 table-responsive" style="overflow-x:auto;">
														<?=Yii::$app->controller->renderPartial('SoportesExternos');?>
													</div>
												</div>
												</form>
											</div>
										</div>
									<?php
								}else{
									?>
										<div class="col-md-12 col-xs-12" style='min-height: 300px'>
											<h2 class="text-center alert-danger">
												<br/><label>Error en la configuración. <br/><em>Contacte al administrador del sistema</em> </label><br/><br/>
											</h2>
										</div>
									<?php
								}
							}
                        ?>
                    </div>
                </div>
            </div>
        </div>     
    </div>
</div>
</body>
</html>
<script type="text/javascript">
CargarSitio('<?=$link?>', 'b0', '<?=$div_doc?>');
function CargarSitio(link, idboton, doc){
	console.log('link ',link);
	console.log('idboton ',idboton);
	console.log('doc ',doc);

	$('#div_iframe').addClass('hide');
	$('#div_documentos').addClass('hide');
	$('.sitios').addClass('active');
    if(link && doc){
        $("#loading").removeClass("hide");
		$('#div_iframe').removeClass('hide');
        $('.sitios').removeClass('active');
        $('#'+idboton).addClass('active');
        $('#sitio').attr('src', link);
        if(doc == 'S')$('#div_documentos').removeClass('hide');
        // window.open(link, '_blank');
    }
	if(link && !doc){
        $("#loading").removeClass("hide");
		$('#div_iframe').removeClass('hide');
        $('.sitios').removeClass('active');
        $('#'+idboton).addClass('active');
        $('#sitio').attr('src', link);
		// window.open(link, '_blank'); 
	}
	if(!link && doc){
		if(doc == 'N')$('#div_documentos').removeClass('hide');
	}
}

$("form").submit(function(evt){
    valido = 1;
    $("form").find("input:text,file").each(function() {
        if(!$(this).val())
            valido = 0;
    });
    data = [];
    if(valido==0){
        data['success'] = 0;
        data['msg'] = '<label>Digite toda la información del archivo que desea subir</label>';
        evt.preventDefault();
        lanzaRespuesta('<label>CARGA ARCHIVOS SOPORTE</label>', data);
        return false;
    }

    evt.preventDefault();
    var formData = new FormData($(this)[0]);
    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcargarexcel'?>',
        type: 'POST',
        data: formData,
        async: false,
        cache: false,
        contentType: false,
        dataType: "json",
        enctype: 'multipart/form-data',
        processData: false,
        success: function (resp) {
            if(resp.success == 1){
                $("#docs").load(" #docs");
                $("input").val('');
            }
            // data['success'] = resp.success;
            // data['msg'] = resp.msg;            
            // lanzaRespuesta('CARGA ARCHIVOS SOPORTE', data);
            evt.preventDefault();
        }
    });
   return false;
 });
</script>