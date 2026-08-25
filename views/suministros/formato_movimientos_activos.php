<?php
	use yii\helpers\Html;
	use kartik\date\DatePicker;
	use kartik\select2\Select2;
    // use yii\bootstrap\Modal;

	/* @var $this yii\web\View */
	/* @var $model app\models\Activo */
	// echo '$envio';

// echo "<pre>";print_r($array_documentos);die;
?>
<style type="text/css">
	#myTabContent{
		/*chrome*/
		max-height: calc(100vh - 250px);
		/*firefox*/
	    height:calc(100vh - 250);
	    height:-moz-calc(100vh - 250);
	    height:-webkit-calc(100vh - 250);
		overflow-y: auto;
	}

	.modal-backdrop {
		visibility: hidden !important;
	}
	.modal.in {
		background-color: rgba(0,0,0,0.5);
	}
</style>
<div class = "col-md-12">
	<?php if($accion == 'editar'){?>
		<a href="javascript:guardarTransaccion()" id="guardar" class="btn btn-primary btn-sm" role = "button" title="Guardar documentos" aria-label="Guardar documentos" data-pjax="0" data-method="post"><span class='glyphicon glyphicon-ok'></span> Guardar</a>
	<?php }?>
	<button type="button" onclick="imprimir()" class="btn btn-info btn-sm"><span class='glyphicon glyphicon-print'></span> Imprimir</button>
	<button type="button" id="CancelarDocumento" onclick="javascript:$('#divImpresion').remove();" class="btn btn-default btn-sm" data-dismiss="modal" aria-hidden="true"><span class='glyphicon glyphicon-exit'></span> Cancelar</button>

	<div class = "text-left"><h5 id="titulo_formato_documentos"></h5></div>

	<ul class="nav nav-tabs" id="myTabs" role="tablist">
	<?php
		foreach ($array_documentos as $key => $value) {
			$class = '';
			if($key == 0)$class = 'active';
			?>
				<li role="presentation" class="<?=$class?>"><a href="#tab<?=$value['id_tipo_transaccion']?>" id="tab<?=$value['id_tipo_transaccion']?>-tab" role="tab" data-toggle="tab" aria-controls="tab<?=$value['id_tipo_transaccion']?>" aria-expanded="true"><?=$value['nombre_transaccion']?></a></li>
			<?php
		}
	?>
	</ul>
	<form method="post" id="formulario">
		<div class="tab-content text-left" id="myTabContent"> 
			<input type="hidden" name="id_tipo_transaccion" value="<?=$value['id_tipo_transaccion']?>">
			<?php
				foreach ($array_documentos as $key => $value) {
					$class = '';
					if($key == 0)$class = 'active in';
					?>
				        <div class="tab-pane fade <?=$class?>" role="tabpanel" id="tab<?=$value['id_tipo_transaccion']?>" aria-labelledby="tab<?=$value['id_tipo_transaccion']?>-tab"> 
							<div class="col-md-12 clearfix"><br/></div>
							<?php 
								if(isset($value['campos']) && !empty($value['campos'])){
									// echo "<pre>";print_r($value);
									// echo "<pre>";print_r($value['campos']);die;

									$cant_celdas = 0;
									foreach ($value['campos'] as $key => $campo) { 
										// echo "<pre>";print_r($campo);die;
										$cant_celdas+= $campo['cell_bootstrap_campo'];
										$ayuda = '';

										$requerido = '';$img_requerido = '';
										if(isset($campo['obligatorio_campo']) && $campo['obligatorio_campo']){
											$requerido = 'requerido';
											$img_requerido = '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
										}

									    if(isset($campo['texto_ayuda_campo']) && !empty($campo['texto_ayuda_campo']))
									        $ayuda = '<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="true" data-placement="top" data-trigger="hover" data-content="<label>'.$campo['texto_ayuda_campo'].'</label>"></span>';

										$modal = '';								    
										if(isset($campo['modal']) && !empty($campo['modal'])){
											$modal = $campo['modal'];
										}

										switch ($campo['tipo_campo_campo']) {
									        case 'field':
												if(!empty($modal))$modal = 'S';
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
										        	echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo']);
													echo $img_requerido;
													echo Html::textInput($campo['nombre_campo'], $campo['valor_campo'], ['id' => $key, 'class' => "form-control validacion_field $requerido", 'data-title' =>  $campo['texto_campo'], "placeholder" => $campo['placeholder'], 'data-modal'=> $modal]);

													echo '<p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
													<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
													Campo no puede ser vacio</p>';
									        	echo '</div>';
									        break;
									        case 'hidden':
													echo Html::hiddenInput($campo['nombre_campo'], $campo['valor_campo'], ['id' => $key, 'class' => "form-control validacion_field"]);
													// echo Html::textInput($campo['nombre_campo'], $campo['valor_campo'], ['id' => $key, 'class' => "form-control validacion_field"]);
									        break;
									        case 'date':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
									        		echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo']);
													// echo '<div class="input-group date" data-provide="">
													    // <input type="text" id="'.$key.'" name="'.$campo['nombre_campo'].'" value="'.$campo['valor_campo'].'" data-title="'.$campo['texto_campo'].'" class="datepicker form-control validacion_field '.$requerido.'">
													    // <div class="input-group-addon">
													        // <span class="glyphicon glyphicon-calendar"></span>
													    // </div>
													// </div>';

													echo $img_requerido;

													echo DatePicker::widget([
														'id' => $key,
														'name' => $campo['nombre_campo'], 
														'value' => $campo['valor_campo'],
														'removeButton' => false,
														'options' => ['placeholder' => 'Seleccione...', 'class' => "form-control validacion_field $requerido", 'title' => $campo['texto_campo']],
														'pluginOptions' => [
															'format' => 'yyyy-mm-dd',
															'todayHighlight' => true,
															'endDate' => 'now',
															'autoclose' => true,
														]
													]);

													echo '<p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
													<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
													Campo no puede ser vacio</p>
													';
										        echo '</div>';
									        break;
									        case 'select':
									            echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
									            	echo Html::label($campo['texto_campo'].'  '.$ayuda, $campo['nombre_campo'], ['class' => 'titulo']);
									                if(!isset($campo['opciones'])){
									                	echo '<p><label class ="text-danger"><em>error! </em>Campo sin información.</label><p>';
									                }else{
														$array = [];

														echo $img_requerido;

														foreach ($campo['opciones'] as $key => $value) {
															$array[$value['value_opcion']] = $value['texto_opcion'];
														}

														echo Select2::widget([
															'id' => $campo['nombre_campo'],
															'name' => $campo['nombre_campo'],
															'data' => $array,
															'language' => 'es',
															'size' => Select2::SMALL,
															'value' => $campo['valor_campo'],
															'options' => [
																'placeholder' => 'Seleccione ...',
																'data-id' => $campo['nombre_campo'],
																'data-title' => $campo['texto_campo'],
																'class' => "form-control validacion_field $requerido",
																'data-docasoc' => $documento_asociado,
															],
															'pluginOptions' => ['allowClear' => true],
															'pluginEvents' => [
															   "select2:select" => "function(e) {
																	if(this.id == 'proveedor_id'){
																		completar_datos_proveedor(this.value)
																	}

																	if(this.id == 'detalle_transaccion_parte_padre_id'){
																		completar_datos_doc_asociado(this)
																	}
																}",
															   "select2:unselect" => "function() {
																	$(this).val('').trigger('change');
																}",
																"select2:opening" => "function() {
																	$('#formato').removeAttr('tabindex', '-1');
																}",
																"select2:close" => "function() {
																	$('#formato').removeAttr('tabindex', '-1');
																}",
															]
														]);
													}
									            echo '</div>';
									        break;
								            case 'radio': case 'checkbox':
												echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
													echo '<label>'.$campo['texto_campo'].'   '.$ayuda.'</label>
													';
													// <input type="text" id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "hide validacion_field '.$requerido.'">
													// if($campo['tipo_campo_campo'] == 'radio')
													//     echo '<p><span class="label_seleccion">Seleccione una opción</span></p>';
													// else
													//     echo '<p><span class="label_seleccion">Seleccione una o mas opciones</span></p>';
													
													echo '<div class="col-md-12 btn-group btn-group-toggle" data-toggle="buttons">';
									                if(!isset($campo['items'])){
									                	echo '<p><label class ="text-danger"><em>error! </em>Campo sin información.</label><p>';
									                }else{
														$nombre_campo = "'".str_replace('-', '', $campo['nombre_campo'])."'";
														foreach ($campo['items'] as $key1 => $value) {
															echo '<label class="text-justify col-md-6 btn btn-default">
																	<input type="'.$campo['tipo_campo'].'" data-title="'.$campo['texto_campo'].'" value ="'.$key1.'">'.$value.'
																  </label>
															';
														}
													}
													echo '</div>';
													echo $img_requerido;
													echo '
														<p id ="div-error_radio-'.$campo['nombre_campo'].'" class="help-block help-block-error hide">
															<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
															Seleccione opcion(es)
														</p>
													';
												echo '</div>';
											break;
								          	case 'textarea':
								                echo '<div id="div_campo_'.$key.'" class="col-md-'.(isset($campo['cell_bootstrap_campo'])?$campo['cell_bootstrap_campo']:6).' col-xs-12">';
													echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label></p>';
													echo $img_requerido;
													echo '<p><textarea id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "form-control" '.$requerido.' data-title="'.$campo['texto_campo'].'" style="resize:none">'.$campo['valor_campo'].'</textarea></p>';
								                echo '</div>';
								            break;
									        case 'label':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
													echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo']);
													echo Html::label($campo['valor_campo'], $campo['nombre_campo'], ['id' => $key, 'class' => "form-control validacion_field $requerido", "style" => "background: #F2F2F2"]);
									        	echo '</div>';
									        break;
									        case 'firma':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
													echo Html::label($campo['valor_campo'], $campo['nombre_campo'], ['id' => $key, 'class' => "form-control", 'style' => 'height: 100px; background: #F2F2F2']);
													echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo'], ['class' => "form-control", 'style' => 'font-size: 0.9em; border: 0; font-style: oblique;']);
									        	echo '</div>';
									        break;
									        break;
									        case 'vacio':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
									        	echo '</div>';
									        break;
									        default:
									            echo '<div class="col-md-'.$campo['cell_bootstrap_campo'].' alert alert-danger">';
													echo "<b>ERROR</b> al crear el campo <em><b>".$campo['texto_campo']. '</b></em>. Por favor comuniquese con el administrador del sistema';
									            echo '</div>';
									        break;
									 	}

						                if(isset($campo['salto_campo']) && $campo['salto_campo']  == 'S'){
						                    echo '<div id="div_salto_campo_'.$key.'" class="col-md-12 clearfix"><hr/></div>';
						                    $cant_celdas = 0;
						                }

						                if($cant_celdas == 12 && $campo['salto_campo']  != 'S'){
						                	$cant_celdas = 0;
						                	for($s=0;$s<6;$s++){
							                	echo '<div class="col-md-12 clearfix"></div>';
						                	}
						                }
									}

								}else{
									?>
	                                    <div class="col-md-12 col-xs-12 label-danger" style='min-height: 125px'>
	                                        <h2 class="text-center"><span class="label label-danger">Error en la configuración del documento.</h2>
	                                    </div>
	                                 <?php
								}
							?>
				        </div>
					<?php
				}
			?>
		</div>
		<div id="" class="row clearfix"></div>
		<div id="errordocumento" class="alert alert-danger hide" role="alert"><b>Error!</b> Debe digitar toda la información.</div>
	</form>
</div>
<script type="text/javascript">
    var titulo = '<label>Documento Transacción</label>'
	var array_documentos = <?php echo json_encode($array_documentos, JSON_FORCE_OBJECT)?>;
	$(function () {
		if('<?=$accion?>' == 'ver'){
			$('#formato input, #formato select, #formato textarea').attr('disabled', true);
		}

		$('#errordocumento').addClass('hide');
		$('#errordocumento').html('');
		$('[data-toggle="popover"]').popover({});
	});


	function guardarTransaccion(){
		// console.log('array_data_mov', array_data_mov);
		
		$('#errordocumento').addClass('hide');
		$('#errordocumento').html('');


		var valido = 'S';msg = '';campos_obligatorios = '';
        $("#"+$(".tab-pane.active").attr("id")+" .requerido").each(function(){
			if(!$(this).val()){
				var data_title = $(this).attr('data-title')?$(this).attr('data-title'):$(this).attr('title');
				msg = '<label>el campo '+data_title+' es obligatorio</label>';
				valido = 'N'
			}
        });

		if(valido == 'N'){
            $('#errordocumento').removeClass('hide');
			$('#errordocumento').html(msg);
			return false;
		}

		$('#loading').removeClass('hide');

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fedicion_documento_transaccion'?>',
			type: 'post',
			dataType: "json",
			data: $("#formulario").serialize(), 
			success: function (data) {
				$("#consultar").remove();
				$("#id_nodo_destino").remove();
				
				if(data.success == 0){
					$('#errordocumento').html('<label>'+data.msg+'</label>');
					$('#errordocumento').removeClass('hide');

					$('#loading').addClass('hide');
				}else{
					array_data_mov = [];
					$('#formato').modal('hide');
					$("#cambioPosicion").modal('hide');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo, data);
				}
			}
		});
	}

	function imprimir(){
		var data = '';
        $.each(array_documentos, function( index, value ) {
        	console.log(value);
			data+='<h4>'+value.nombre_transaccion+'</h4>';
			data+=$("#tab"+value.id_tipo_transaccion).html();
        });

		$('body').append('<div id="divImpresion" class = "container">'+data+'</div>');
		var contenido = document.getElementById('divImpresion').innerHTML;
		var ventimp = window.open(' ','popimpr');

		ventimp.document.open();
		ventimp.document.write('<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"');
		ventimp.document.write('"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">');
		ventimp.document.write('<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">');
		ventimp.document.write('<head>');
		ventimp.document.write('<style type="text/css">body{ margin:0px;}');
		ventimp.document.write('table, th, td{border:1px solid #ddd;border-collapse: collapse;} </style>');
		ventimp.document.write('</head><body><center>');
		ventimp.document.write(contenido);
		ventimp.document.write('</center></body></html>');
		ventimp.document.close();
		ventimp.print();
		ventimp.close();
	}

</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);