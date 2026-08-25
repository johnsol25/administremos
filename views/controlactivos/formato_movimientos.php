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
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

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

	.select2-container--krajee .select2-selection--single {
		height: 28px !important;
		padding: 0px 0px 0px 0px !important;
	}
	
	
	.select2-container .select2-selection--single .select2-selection__clear {
		position: absolute !important;
	}
	
	.select2-container .select2-selection--single .select2-selection__rendered {
		display: block;
		padding-left: 8px;
		padding-right: 20px;
		padding-top: 5px;
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: nowrap
	}
</style>
<div class = "col-md-12">
	<a href="javascript:guardarTransaccion()" id="guardar" class="btn btn-primary btn-sm" role = "button" title="Guardar documentos" aria-label="Guardar documentos" data-pjax="0" data-method="post"><span class='glyphicon glyphicon-ok'></span> Guardar</a>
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

									    if(isset($campo['texto_ayuda_campo']) && !empty($campo['texto_ayuda_campo'])){
									        $ayuda = '<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="true" data-placement="top" data-trigger="hover" data-content="<label>'.$campo['texto_ayuda_campo'].'</label>"></span>';
										}

										$modal = '';
										if(isset($campo['modal']) && !empty($campo['modal'])){
											$modal = $campo['modal'];
										}

										$padre = '';
										if(isset($campo['padre']) && !empty($campo['padre'])){
											$padre = $campo['padre'];
										}

										$classHide = '';$id_dependencia = '';$campo_disabled = false;
										if(isset($campo['id_dependencia']) && !empty($campo['id_dependencia'])){
											$id_dependencia = $campo['id_dependencia'];
											$classHide = 'hide';
											$campo_disabled = true;
										}

										switch ($campo['tipo_campo_campo']) {
									        case 'field':
												// if(!empty($modal))$modal = 'S';
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' '.$classHide.' col-xs-12">';
										        	echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo']);
													echo $img_requerido;

													$options = [
														'id' => $key,
														'class' => "form-control validacion_field $requerido", 
														'data-title' =>  $campo['texto_campo'], 
														"placeholder" => $campo['placeholder'], 
														'data-modal'=> $modal, 
														'data-id_dependencia'=> $id_dependencia,
													];

													if ($campo_disabled) {
														$options['disabled'] = true;
													}

													echo Html::textInput(
														$campo['nombre_campo'], 
														$campo['valor_campo'], 
														$options
													);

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
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' '.$classHide.' col-xs-12">';
									        		echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo']);
													// echo '<div class="input-group date" data-provide="">
													    // <input type="text" id="'.$key.'" name="'.$campo['nombre_campo'].'" value="'.$campo['valor_campo'].'" data-title="'.$campo['texto_campo'].'" class="datepicker form-control validacion_field '.$requerido.'">
													    // <div class="input-group-addon">
													        // <span class="glyphicon glyphicon-calendar"></span>
													    // </div>
													// </div>';

													echo $img_requerido;

													$options = [
														'placeholder' => 'Seleccione...', 
														'class' => "form-control validacion_field $requerido", 
														'title' => $campo['texto_campo'], 
														'data-id_dependencia'=> $id_dependencia,
													];

													if ($campo_disabled) {
														$options['disabled'] = true;
													}

													echo DatePicker::widget([
														'id' => $key,
														'name' => $campo['nombre_campo'], 
														'value' => $campo['valor_campo'],
														'removeButton' => false,
														'options' => $options,
														'pluginOptions' => [
															'format' => 'yyyy-mm-dd',
															'todayHighlight' => true,
															'endDate' => isset($campo['endDate'])?$campo['endDate']:null,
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
									            echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' '.$classHide.' col-xs-12">';
									            	echo Html::label($campo['texto_campo'].'  '.$ayuda, $campo['nombre_campo'], ['class' => 'titulo']);
									                if(!isset($campo['opciones'])){
									                	echo '<p><label class ="text-danger"><em>error! </em>Campo sin información.</label><p>';
									                }else{
														$array = [];

														echo $img_requerido;

														foreach ($campo['opciones'] as $key => $value) {
															$array[$value['value_opcion']] = $value['texto_opcion'];
														}

														$options = [
															'placeholder' => 'Seleccione ...',
															'data-id' => $campo['nombre_campo'],
															'data-title' => $campo['texto_campo'],
															'class' => "form-control validacion_field $requerido $classHide",
															'data-docasoc' => $documento_asociado,
															'data-padre' => $padre,
															'data-id_dependencia' => $id_dependencia,
														];

														if ($campo_disabled) {
															$options['disabled'] = true;
														}

														echo Select2::widget([
															'id' => $campo['nombre_campo'],
															'name' => $campo['nombre_campo'],
															'data' => $array,
															'language' => 'es',
															'size' => Select2::SMALL,
															'value' => $campo['valor_campo'],
															'options' => $options,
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
																	$('#formato_transacciones').removeAttr('tabindex', '-1');
																}",
																"select2:close" => "function() {
																	$('#formato').removeAttr('tabindex', '-1');
																	$('#formato_transacciones').removeAttr('tabindex', '-1');
																}",
															]
														]);
														$array_data_select[$campo['nombre_campo']] = ['tipo' => 'selectLista','data' => $array,'url' => $campo['ajax']];
													}
									            echo '</div>';
									        break;
								            case 'radio': case 'checkbox':
												echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' '.$classHide.' col-xs-12">';
													echo '<label>'.$campo['texto_campo'].'   '.$ayuda.'</label>
													';
													// <input type="text" id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "hide validacion_field '.$requerido.'">
													// if($campo['tipo_campo_campo'] == 'radio')
													//     echo '<p><span class="label_seleccion">Seleccione una opción</span></p>';
													// else
													//     echo '<p><span class="label_seleccion">Seleccione una o mas opciones</span></p>';

													$disabled = null;
													if ($campo_disabled) {
														$disabled = 'disabled="true"';
													}

													echo '<div class="col-md-12 btn-group btn-group-toggle" data-toggle="buttons">';
									                if(!isset($campo['items'])){
									                	echo '<p><label class ="text-danger"><em>error! </em>Campo sin información.</label><p>';
									                }else{
														$nombre_campo = "'".str_replace('-', '', $campo['nombre_campo'])."'";
														foreach ($campo['items'] as $key1 => $value) {
															echo '<label class="text-justify col-md-6 btn btn-default">
																	<input type="'.$campo['tipo_campo'].'" data-title="'.$campo['texto_campo'].'" data-id_dependencia="'.$id_dependencia.'" '.$disabled.' value ="'.$key1.'">'.$value.'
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
								                echo '<div id="div_campo_'.$key.'" class="col-md-'.(isset($campo['cell_bootstrap_campo'])?$campo['cell_bootstrap_campo']:6).' '.$classHide.' col-xs-12">';
													echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label></p>';
													echo $img_requerido;

													$disabled = null;
													if ($campo_disabled) {
														$disabled = 'disabled="true"';
													}
													
													echo '<p><textarea id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "form-control" '.$requerido.' data-title="'.$campo['texto_campo'].'" data-id_dependencia="'.$id_dependencia.'" '.$disabled.' style="resize:none">'.$campo['valor_campo'].'</textarea></p>';
								                echo '</div>';
								            break;
									        case 'label':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' '.$classHide.' col-xs-12">';
													echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo']);
													echo Html::label($campo['valor_campo'], $campo['nombre_campo'], ['id' => $key, 'class' => "form-control validacion_field $requerido", "style" => "background: #F2F2F2"]);
									        	echo '</div>';
									        break;
									        case 'firma':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' '.$classHide.' col-xs-12">';
													echo Html::label($campo['valor_campo'], $campo['nombre_campo'], ['id' => $key, 'class' => "form-control", 'style' => 'height: 100px; background: #F2F2F2']);
													echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo'], ['class' => "form-control", 'style' => 'font-size: 0.9em; border: 0; font-style: oblique;']);
									        	echo '</div>';
									        break;
									        break;
									        case 'vacio':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' '.$classHide.' col-xs-12">';
									        	echo '</div>';
									        break;
									        default:
									            echo '<div class="col-md-'.$campo['cell_bootstrap_campo'].' '.$classHide.' alert alert-danger">';
													echo "<b>ERROR</b> al crear el campo <em><b>".$campo['texto_campo']. '</b></em>. Por favor comuniquese con el administrador del sistema';
									            echo '</div>';
									        break;
									 	}

						                if(isset($campo['salto_campo']) && $campo['salto_campo']  == 'S'){
						                    echo '<div id="div_salto_campo_'.$key.'" class="col-md-12 clearfix"><hr/></div>';
						                    $cant_celdas = 0;
						                }

						                if($cant_celdas == 12 && $campo['salto_campo']  != 'S' && $classHide = ''){
						                	$cant_celdas = 0;
						                	for($s=0;$s<6;$s++){
							                	echo '<div class="col-md-12 clearfix"></div>';
						                	}
						                }
									}

								}else{
									?>
	                                    <div class="col-md-12 col-xs-12 label-danger" style='min-height: 125px'>
	                                        <h2 class="text-center"><span class="label label-danger">Error en la configuración del documento.</span></h2>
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

<link href="css/select2.min.css" rel="stylesheet" />
<script src="../vendor/kartik-v/yii2-widget-select2/assets/js/select2-krajee.min.js"></script>

<script type="text/javascript">
	var array_documentos = <?php echo json_encode($array_documentos, JSON_FORCE_OBJECT)?>;
	var array_data_select = <?php echo json_encode($array_data_select, JSON_FORCE_OBJECT)?>;
	$(function () {
		$('#errordocumento').addClass('hide');
		$('#errordocumento').html('');

		$('[data-toggle="popover"]').popover({});

		// Documentacion https://select2.org/
		$('.class-select2').select2({
			dropdownParent: $('#formato'),
			placeholder: 'Seleccione',
			allowClear: true
		});

		$('.class-select2').val(null).trigger('change');

	    $("#formulario select ").each(function() {
		   	var obj = this.name;
			$("#formulario select[name="+obj+"] option").each(function() {
				if($(this).attr('selected')){
					$("select[name="+obj+"]").val(this.value).trigger('change');
				}
			});
	    });

		// Documentacion https://bootstrap-datepicker.readthedocs.io/en/latest/
		$('.datepicker').datepicker({
			dateFormat: "yy-mm-dd",
			altFormat: "yy-mm-dd",
		    // startDate: '-3d'
		});
		$.datepicker.regional['es'] = {
			closeText: 'Cerrar',
			prevText: '<Ant',
			nextText: 'Sig>',
			currentText: 'Hoy',
			monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
			dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
			dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Juv', 'Vie', 'Sáb'],
			dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
			weekHeader: 'Sm',
			dateFormat: 'dd/mm/yy',
			firstDay: 1,
			isRTL: false,
			showMonthAfterYear: false,
			yearSuffix: ''
		};
		$.datepicker.setDefaults($.datepicker.regional['es']);

		$('select').on('change', function() {
			if($(this).attr('data-modal') == 'S' && $(this).val()){
				$("#cambioPosicion").modal('show');
				$("#Cancelar").attr('onclick', 'cerrarOtMovimiento()');
			}

			if($("#"+$(this).attr('name')) && $(this).attr('data-padre') == 'S'){
				var obj = this;
				$("#formulario select[name="+obj.name+"] option").each(function() {
					// console.log($(this));
					if(this.value){
						$('input[data-id_dependencia="'+this.value+'"]').closest('div').addClass('hide');
						$('input[data-id_dependencia="'+this.value+'"]').attr('disabled', true);
					}
				});
				$('input[data-id_dependencia="'+obj.value+'"]').closest('div').removeClass('hide');
				$('input[data-id_dependencia="'+obj.value+'"]').attr('disabled', false);
			}
		});

		$('input[type=text]').click(function () {
			$('#formato_transacciones:last').css('zIndex',1048);
			$('#cambioPosicion:last').css('zIndex',1049);
			$('#myModal:last').css('zIndex',1051);

			if($("#"+$(this).attr('name')) && $(this).attr('data-modal') == 'S'){
				// Borrar ot seleccionada en un movimiento
				// TareaElegida(null);

				$("#cambioPosicion").modal('show');

				// console.log('variables_vehiculos_empresa', variables_vehiculos_empresa[array_data_mov['id_activo']]);
				// console.log('array_data_mov', array_data_mov['id_activo']);
				// $.each(variables_vehiculos_empresa[array_data_mov['id_activo']], function (i,v) {
					// if(v.num_variable == 1){
						// $('#variable_control').html(v.nombre_variable);
						// $('#valor_variable').val(v.ValorMax);
					// }
				// });

				$("#Cancelar").attr('onclick', 'cerrarOtMovimiento()');
				$("#titulo_cambio_posicion").html($("#titulo_formato_documentos").html());
				// $(".fcerrarTa").val('documento');
				$('#cambioPosicion').attr("data-form", "documento");

				if($(this).attr('name') == 'nro_novedad'){
$("#nro_novedad-hide").remove();
					filtrar_novedadesxactivo();
					$('#gestionOtTransaccionActivos').hide();// Se usa si para reciclar codigo
				}

				if($(this).attr('name') == 'nro_ot'){
$("#nro_ot-hide").remove();					
					filtrar_otxactivo();
					$('#gestionOtTransaccionActivos').show();// Se usa si para reciclar codigo
				}

				$("#formulario").append('<input type="hidden" id="'+$(this).attr('name')+'-hide" name="'+$(this).attr('name')+'-hide">');
			}
		});
	});

	// Se agrega para corregir el error en la falla de los filtros de los select2
	$("#formato_transacciones").on("shown.bs.modal", function () {
		console.log('array_data_select ',array_data_select);
		setTimeout(function () {
			// console.log('---->>>');
			$.each(array_data_select, function( index, value ) {
				// console.log(index, value);
				if(value.tipo == 'selectLista'){
					$('#formato_transacciones #'+index).select2({
						// dropdownParent: $('#formato_transacciones'), // Esto asegura que el dropdown se renderice dentro del modal
						dropdownParent: $('#myTabContent').closest('div'),   // Ajusta al contenedor correcto
						// dropdownParent: $('.modal-body').closest('div'),   // Ajusta al contenedor correcto
						placeholder: "Seleccione ...",
						theme: "krajee",
						width: '100%',
						language: 'es',
						allowClear: true,
					}).on("select2:select", function(e) {
					}).on("select2:unselect", function(e) {
					}).on("select2:opening", function(e) {
						console.log('opening')
						$('#formato_transacciones').removeAttr('tabindex', '-1');
					}).on('select2:open', function() {console.log('open')
						$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
					})
					.next('.select2-container').addClass('select2-container--small'); // Agrega la clase personalizada
				}else{
					$('#formato_transacciones #'+index).select2({
						dropdownParent: $('#myTabContent').closest('div'),
						placeholder: "Seleccione ...",
						theme: "krajee",
						width: '100%',
						language: 'es',
						allowClear: true,
						minimumInputLength: 3,
						ajax: {
							url: '<?=Yii::$app->request->baseUrl.'/index.php?r='?>'+value.url,
							dataType: 'json',
							delay: 350,
							data: function(params) {
								return { q: params.term, page: params.page };
							},
							processResults: function(data, params) {
								array_parte_marca_buscado = data;
								$("#formato_transacciones #"+index).focus();

								return {
									results: $.map(data, function(item) {
										// console.log('item ',item);
										if(item.id_parte_marca){
											return {
												text: item.nombre,
												id: item.id_parte_marca
											};	
										}else{
											return {
												text: item.texto_opcion,
												id: item.value_opcion
											};
										}
									})
								};
							},
							cache: true
						}
					})
					.next('.select2-container').addClass('select2-container--small'); // Agrega la clase personalizada
				}
			});
		}, 20); // Se da un pequeño retraso para asegurarse de que los elementos existen en el DOM
	});

	function cerrarOtMovimiento(){
		$("#cambioPosicion").modal('hide');
	}

	function guardarTransaccion(){
		// console.log('array_data_mov', array_data_mov);

		$('#errordocumento').addClass('hide');
		$('#errordocumento').html('');

		// Si la transaccion tiene origen el vehiculo o bodega transito se debe ingresar el numero de orden trabajo
		$('#errordocumento').removeClass('requerido');
		if(array_data_mov['zona_origen'] == 'posicion' || array_data_mov['zona_destino'] == 'posicion'){
			$('input[name=nro_ot]').addClass('requerido');
		}

		var valido = 'S';msg = '';campos_obligatorios = '';
        $("#"+$(".tab-pane.active").attr("id")+" .requerido:not(:disabled)").each(function(){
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

		$("#formulario").append('<input type="hidden" id="consultar" name="consultar" value ="'+array_data_mov['consultar']+'">');
		$("#formulario").append('<input type="hidden" id="id_nodo_destino" name="id_nodo_destino" value ="'+array_data_mov['id_nodo_destino']+'">');
		$("#formulario").append('<input type="hidden" id="id_ubicacion" name="id_ubicacion" value ="'+array_data_mov['id_ubicacion']+'">');

		$('#loading').removeClass('hide');
		$('#guardar').addClass('hide');

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fcrear_documento_transaccion'?>',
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
					$('#guardar').removeClass('hide');
				}else{
					array_data_mov = [];
					$('#formato').modal('hide');
					$("#cambioPosicion").modal('hide');
					$('#loading').addClass('hide');
					lanzaRespuesta('<label>Documento Transacción</label>', data);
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