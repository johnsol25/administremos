<?php
/* @var $this yii\web\View */
use yii\helpers\Html;

?>
<style type="text/css">
    #formato .wrapper {
        margin-top: 0px;
        margin-bottom: 20px;
        min-height: 650px;
    }
	
    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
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

	#formato .modal-dialog{
		width: auto;
		max-width: 90%;
	}

	.modal-backdrop {
		visibility: hidden !important;
	}
	.modal.in {
		background-color: rgba(0,0,0,0.5);
	}
</style>
<div class = "container" id="container_panel">
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading text-left"><h5><label><?= Html::encode('FORTALECIMIENTO DE LA GESTIÓN INSTITUCIONAL - DOCUMENTOS SIG - DOCUMENTOS - LISTADO DOCUMENTOS') ?></label></h5></div>
                <div class="panel-body" style="min-height: 500px !important;">
					<div class="col-md-12 col-xs-12" id="div_lista_tareas" style = "font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;">
						<!-- Nav tabs -->
						<div class="row">
							<div id="divclasificacion" class="text-left">
								<?php
									if($array_clasificacion){
										foreach($array_clasificacion AS $key => $clasificacion){
											?>
												<label class="btn btn-default" data-value = "<?=$key?>" onclick="">
													<?=$clasificacion?>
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
										if($array_areas){
											foreach($array_areas AS $key => $area){
												?><li data-value = "<?=$key?>" class=""><a><?=$area?></a></li><?php
											}
										}
									?>
								</ul>
							</div>

							<div class="col-md-12"><br/></div>
						</div>

						<ul id="divtipodocumento" name="divtipodocumento" class="nav nav-tabs classtipoDocumento">
							<?php
								// echo "<pre>"; print_r($TipoDocumento);
								if($TipoDocumento){
									foreach($TipoDocumento AS $key => $value){
										?><li data-value = "<?=$key?>" class=""><a><label><?=$value?></label></a></li><?php
									}
								}
							?>
						</ul>

						<!-- Tab panes -->
						<div class="tab-content">
							<br/>
							<table id="listadocumentos" class="table table-bordered table-hover table-condensed fixed_header">
								<thead>
									<th><label>Documento</label></th>
									<th><label>Norma ISO</label></th>
									<th><label>Nombre Documento</label></th>
									<th><label>Edición</label></th>
									<th><label>Fecha Edición</label></th>
									<th><label>Fecha Vencimiento</label></th>
									<th></th>
								</thead>
							<?php
								if($datos){
									// echo "<pre>";print_r($datos); // die;
									// echo "<pre>";print_r($datos['documentos']); die;
									?><tbody><?php
									foreach($datos['documentos'] AS $datadocs){
									?>
										<tr>
											<td><?=$datos['documento']?></td>
											<td><?=$datos['norma_iso']?></td>
											<td><?=$datadocs['nombre_documento']?></td>
											<td><?=$datos['edicion']?></td>
											<td><?=$datos['fecha_edicion']?></td>
											<td><?=$datos['FECHA VENCIMIENTO']?></td>
											<td>
											<?php
												if($datadocs['link']){
													echo Html::button("<h5><span class='glyphicon glyphicon-eye-open text-primary'></span></h5>",
														[
														'class'=>'text-black',
														'onclick' => "verdocumento('$datadocs[link]')",
														'data-toggle'=>'tooltip',
														'data-html'=>'true',
														'data-placement'=>'bottom',
														'title' => '<label>Ver documento</label>', 
														'style' => 'border:0; background:transparent',
													]);
												}
												if($datos['descripcion']){
													echo Html::button("<h5><span class='glyphicon glyphicon-list-alt'></span></h5>",
														[
														'class'=>'text-black',
														'onclick' => "verdescripcion('".base64_encode($datos['descripcion'])."')",
														'data-toggle'=>'tooltip',
														'data-html'=>'true',
														'data-placement'=>'bottom',
														'title' => '<label>Ver texto documento</label>', 
														'style' => 'border:0; background:transparent',
													]);
												}
											?>
											</td>
										</tr>
									<?php
									}
									?></tbody><?php
								}
							?>
							</table>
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
    $(function() {
		$('[data-toggle="tooltip"]').tooltip()
	});

	$(document).on('hidden.bs.modal', function (event) {// alert('hidden 1')
		if ($('.modal:visible').length) {
			$('body').addClass('modal-open');
		}
	});

	$(document).on('show.bs.modal', '.modal', function (event) {// alert('show 1')
		var zIndex = 1040 + (10 * $('.modal:visible').length);
		$(this).css('z-index', zIndex);
		setTimeout(function() {
			$('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
		}, 0);
	});

	function verdescripcion(text){
		$("#bodyvisor_archivo").html(Base64.decode(text));
		$("#visor_archivo").modal('show');	
	}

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
</script>