<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use kartik\editable\Editable; //https://github.com/kartik-v/yii2-editable
use kartik\widgets\DatePicker;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\ActiveForm;
use yii\data\ArrayDataProvider;
use yii\widgets\Pjax;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista manto_preventivo-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$readonly_variable = true;
$CheckboxColumn = [];
if(isset($permisos[3])){
    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
                                return [
                                    'id'=>"chk_$model[id_plan_trabajo]", 
                                    'title' => 'Marcar tarea', 
                                    'onclick'=>"" 
                                ];
                            },
                        ];
	$readonly_variable = false;
}
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    #export_content{
        display: none  !important;
    }
	
    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
	
	.krajee-datepicker{
		font-size: 0.92em !important;
		color: #428bca !important;
		background: none !important;
		border: none !important;
		margin: 0 !important;
		padding: 2px 1px !important;
		text-decoration: none !important;
		cursor: pointer !important;
		border-bottom: 1px dashed !important;
		width: auto !important;
	}

	.nav-tabs > li > a {
		margin-right: 2px !important;
		line-height: 1.42857143 !important;
		border: 1px solid #ddd !important;
		border-radius: 4px 4px 0 0 !important;
	}

	.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
		color: #fff !important;
		cursor: default;
		background-color: #5BC0DE !important;
		border: 1px solid #ddd !important;;
		border-bottom-color: transparent;
	}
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

    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4><label>VER DOCUMENTO</label></h4>',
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

	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();
?>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="min-height: 500px !important;">
					<div class="col-md-12 col-xs-12" id="div_lista_tareas">
						<!-- Nav tabs -->
						<div class="row">
						 		<div  id="divclasificacion" name="divclasificacion" class="btn-group" data-toggle="buttons">
									<?php
										foreach($array_clasificacion AS $key => $clasificacion){
											if($key==$id_clasificacion){
												?>
													<label class="btn btn-primary" data-value = "<?=$key?>" onclick="enviarformulario('divclasificacion', this)">
														<input type="radio" name="clasificacion" id="clasificacion<?=$key?>"> <?=$clasificacion?>
													</label>
												<?php
											}else{
												?>
													<label class="btn btn-default" data-value = "<?=$key?>" onclick="enviarformulario('divclasificacion', this)">
														<input type="radio" name="clasificacion" id="clasificacion<?=$key?>"> <?=$clasificacion?>
													</label>
												<?php
											}
										}
									?>
								</div>

								<div class="row"><br/></div>

								<div>
									<ul id="divarea" name="divarea" class="nav nav-tabs">
										<?php
											foreach($array_areas AS $key => $area){
												if($key == $id_area){
													?><li data-value = "<?=$key?>" class="active"><a><?=$area?></a></li><?php
												}else{
													?><li data-value = "<?=$key?>" onclick = "enviarformulario('divarea', this)" style = "cursor: pointer"><a style = "cursor: pointer"><?=$area?></a></li><?php
												}
											}
										?>
									</ul>
								</div>

								<form name="Datos" id="Datos" action="" method="post" >
									<input type="hidden" id="area" name="area" value="" />
									<input type="hidden" id="clasificacion" name="clasificacion" value="" />
									<input type="hidden" id="tipodocumento" name="tipodocumento" value="" />
								</form>	
							<div class="col-md-12"><br/></div>
						</div>	

						<div class="col-md-12 col-xs-12">	
							<?php
								if($id_area==-1){
									?>
										<div class="col-md-12 col-xs-12 label-danger" style='min-height: 125px'>
											<h3 class="text-center"><span class="label label-danger">Error en la configuración. <br><em>Perfil sin documentos asociados. </em></span></h3>
										</div>
									<?php
								}
							?>
						</div>

						<ul id="divtipodocumento" name="divtipodocumento" class="nav nav-tabs classtipoDocumento">
							<?php
								// echo "<pre>"; print_r($TipoDocumento);
								foreach($TipoDocumento AS $key => $docs){
									if($id_tipodocumento == $docs->id_tipo_documento_sig){
										?><li data-value = "<?=$key?>" class="active"><a><label><?=$docs->nombre?></label></a></li><?php
									} else {
										?><li id="<?=$docs->id_tipo_documento_sig?>" data-value = "<?=$key?>" onclick = "enviarformulario('divtipodocumento', this)"  style = "cursor: pointer"><a href="#<?=$docs->codigo?>" data-toggle="tab"><?=$docs->nombre?></label></a></li><?php
									}
								}
							?>
						</ul>

						<!-- Tab panes -->
						<div class="tab-content">
							<?php
								foreach($TipoDocumento AS $key => $docs){
									if($id_tipodocumento == $docs->id_tipo_documento_sig){
										?>
											<div class="tab-pane active" id="<?=$docs->codigo?>">
												<?php 
													// echo $docs->id_tipo_documento_sig;
													$gridColumns = [
														[
															'attribute' => 'documento',
															'vAlign' => 'middle',
														],
														[
															'attribute' => 'norma_iso',
															'vAlign' => 'middle',
														],
														[
															'attribute' => 'descripcion',
															'vAlign' => 'middle',
														],
														[
															'headerOptions' => ['class' => 'text-center', 'style' => 'width: 5%'],
															'contentOptions' => ['class' => 'text-center'],
															'attribute' => 'edicion',
															'vAlign' => 'middle',
														],
														[
															'headerOptions' => ['class' => 'text-center', 'style' => 'width: 10%'],
															'contentOptions' => ['class' => 'text-center'],
															'attribute' => 'fecha_edicion',
															'vAlign' => 'middle',
														],
														[
															'headerOptions' => ['class' => 'text-center', 'style' => 'width: 10%'],
															'contentOptions' => ['class' => 'text-center'],
															'attribute' => 'fecha_vencimiento',
															'vAlign' => 'middle',
														],
														[
															'class' => 'yii\grid\ActionColumn',
															// 'header' => '<span style="color:#fff">Soporte</span>',
															'headerOptions' => ['class' => 'text-center', 'style' => 'color:#337ab7;width: 6%'],
															'template' => '{VerDocumento}{VerDescripcion}',
															'buttons' => [
																'VerDocumento' => function ($url, $model, $key) {
																	if($model['nombre']){
																		return 
																		Html::button("<h5><span class='glyphicon glyphicon-eye-open text-primary'></span></h5>",
																			[
																			'class'=>'text-black',
																			'onclick' => "verdocumento('$model[nombre]')",
																			'data-toggle'=>'tooltip',
																			'data-html'=>'true',
																			'data-placement'=>'bottom',
																			'title' => '<label>Ver documento</label>', 
																			'style' => 'border:0; background:transparent',
																		]);
																	}
																},
																'VerDescripcion' => function ($url, $model, $key) {
																	// echo "<pre>";print_r($model);
																	if($model['texto_relacionado']){
																		return 
																		Html::button("<h5><span class='glyphicon glyphicon-list-alt'></span></h5>",
																			[
																			'class'=>'text-black',
																			'onclick' => "verdescripcion('".base64_encode($model['texto_relacionado'])."')",
																			'data-toggle'=>'tooltip',
																			'data-html'=>'true',
																			'data-placement'=>'bottom',
																			'title' => '<label>Ver texto documento</label>', 
																			'style' => 'border:0; background:transparent',
																		]);
																	}
																},
															],
														],
													];

													$nombre_archivo = 'DOCUMENTOS SIG';
													// \yii\widgets\Pjax::begin([
														// 'id'=>'table_activo',
														// 'timeout' => false,
														// 'enablePushState' => false,
														// 'enableReplaceState' => false,
														// // 'clientOptions' => [
															// // 'action' => 'fortalecimiento%2Fdocumentosig',
															// // 'method' => 'GET', 
															// // 'data' => [
																// // 'clasificacion' => $id_clasificacion,
																// // 'area' => $id_area,
																// // 'tipodocumento' => $id_tipodocumento,
															// // ]
														// // ],
													// ]);

													echo GridView::widget([
														'dataProvider' => $dataProvider,
														'filterModel' => $searchModel,
														'options' => ['id' => 'tabla_tareas', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
														'filterUrl' => ['documentosig', 'params' => [
																'page' => $page,
																'per-page' => $per_page,
																'clasificacion' => $id_clasificacion,
																'area' => $id_area,
																'tipodocumento' => $id_tipodocumento,
															]
														],
														'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
														// 'columns' => $gridColumns,
														'columns' => array_merge(
															$gridColumns, [
														]),
														'pjax' => false,
														'panel' => [
															'beforeOptions' => ['class'=>'kv-panel-before'],
															'footer' => true,
															'heading' => false,
														],
														'toolbar' =>  [
															// '{toggleData}', // boton todo
															'{export}',
															['content' =>
																Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'title' => 'Exportar todo', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()']),
															],
														],
														'panelTemplate' => '{panelBefore}{items}{pager}',
														'exportContainer' => ['class' => 'btn-group-sm'],
														'exportConfig' => [
															GridView::HTML => ['label' => 'HTML', 'filename' => $nombre_archivo],
															GridView::TEXT  => ['label' => 'Text', 'filename' => $nombre_archivo],
															GridView::EXCEL => ['label' => 'Excel','filename' => $nombre_archivo
															],
															// GridView::PDF => ['label' => 'PDF'],
														],
														'export' => [
															'showConfirmAlert' => false,
															'label' => 'Exportar',
															'fontAwesome' => false
														],
														'condensed' => true,
														'bordered' => true,
														'striped' => true,
														'responsive'=>true,
														// 'floatHeader'=>true,
														'persistResize'=>false,
														'responsiveWrap' => false,
													]);
													// \yii\widgets\Pjax::end();
												?>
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
</div>
<?php
	$scheme = isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http';
	$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
?>
<script type="text/javascript">
	var titulo_msj = '<label>Documentos SIG</label>';
	$(document ).ready(function() {
		// Forzar a cargar información cuando hay un solo tipo documento
		$( "#divarea li" ).each(function( index ) {
		  if($('.classtipoDocumento li').length == 0){
			enviarformulario('divarea', this);
		  }
		});
	});

	// $(document).on('pjax:end', function() {
		// alert('aquii');
	// })

	//recibe nombre documento
	function verdocumento(nombre){
        var url ='<?=Yii::$app->request->baseUrl?>'+'/uploads/documentossig/'+nombre;
        // $("#visor").remove();
        // $("#visor_pdf").remove();
		$("#bodyvisor_archivo").html('');

		var ext = nombre.split('.');
		// ahora obtenemos el ultimo valor despues el punto
		// obtenemos el length por si el archivo lleva nombre con mas de 2 puntos
		ext = ext[ext.length-1].toLowerCase();

		switch (ext) {
			case 'pdf':
				if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
					console.log('Esto es un dispositivo móvil');
					$("#bodyvisor_archivo").append('<label><a href="'+url+'" target = "_blank">Si no se muestra la imagen click aca</a></label>');
					var url = '<?= $scheme ?>://<?= $host ?>' + url;
					$("#bodyvisor_archivo").append('<iframe src="https://docs.google.com/gview?url='+url+'&embedded=true" width="100%" height="500" frameborder="0"></iframe>');
				}else{
					$("#bodyvisor_archivo").append('<embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>');
					$("#visor_pdf").attr("src", url);
				}
				break;
			case 'png': case 'jpg': case 'gif': case 'tiff':
				$("#bodyvisor_archivo").append('<img id="visor" name="visor" style="height: 100%; width: 100%">');
				$("#visor").attr("src", url);
				break;
			default:
				$("#bodyvisor_archivo").append('<embed id="visor_pdf" type="application/pdf" style="height: 1px; width: 1%"/>');
				$("#bodyvisor_archivo").append('<div class="alert alert-success"><h2><span class="glyphicon glyphicon-download"></span>&nbsp<label>El archivo fue descargado.</label></h2></div>');
				
				$("#bodyvisor_archivo").append('<label><em><u><a href = "'+url+'" class="text-danger">Si el archivo no se descargo dar click acá</a></u></label></em>');
				$("#visor_pdf").attr("src", url);
			break;
		}

        $("#visor_archivo").modal('show');	
	}

	function verdescripcion(text){
		$("#bodyvisor_archivo").html(Base64.decode(text));
		$("#visor_archivo").modal('show');	
	}

	function enviarformulario(capa, boton){
		$('#loading').removeClass('hide');
		if(capa == 'divclasificacion'){
			$("#"+capa+" label").removeClass('btn-primary');
			$("#"+capa+" label").addClass('btn-default');
			$(boton).addClass('btn-primary');
		}
		
		if(capa == 'divarea'){
			$("#"+capa+" li").removeClass('active');
			$(boton).addClass('active');
		}

		if(capa == 'divtipodocumento'){
			$("#"+capa+" li").removeClass('active');
			$(boton).addClass('active');
		}


		$("#divclasificacion label.btn-primary").each(function(index) {
			// console.log('clasificacion', $(this).attr('data-value'));
			$("#clasificacion").val($(this).attr('data-value'))
		});

		$("#divarea li.active").each(function(index) {
			// console.log('area', $(this).attr('data-value'));
			$("#area").val($(this).attr('data-value'))
		});

		if(capa == 'divtipodocumento'){
			$("#tipodocumento").val($(boton).context.attributes.id.value)
		}

		$("#Datos").submit();
	}
</script>