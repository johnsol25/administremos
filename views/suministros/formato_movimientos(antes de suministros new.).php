<?php
	use yii\helpers\Html;
	use kartik\date\DatePicker;
	use kartik\select2\Select2;
	use yii\web\JsExpression;
    // use yii\bootstrap\Modal;

	/* @var $this yii\web\View */
	/* @var $model app\models\Activo */
	// echo '$envio';


// echo "<pre>array_documentos = ";print_r($array_documentos[0]['id_detalle_transaccion_parte']);  die;
// echo "<pre>";print_r($array_data_proveedor);die; 
// echo "<pre>";print_r($permisos);die;
// echo "<pre>rot_existente = ";print_r($rot_existente);// die;
// echo "<pre>codigo_documento = ";print_r($codigo_documento);// die;

// echo "<pre>array_documentos = ";print_r($array_documentos[0]);  die;

// Si WS esta habilitado y se edita el documento no se permite borrar items
$permitir_borrado = 'S';
$array_prioridad = [];
$array_costo = [];
// if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa']) && $array_documentos[0]['accion'] == 'editar'){
	// $permitir_borrado = 'N';
// }
?>
<!--link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css"-->
<style type="text/css">
	#myTabContent{
		/*chrome*/
		max-height: calc(100vh - 300px);
		/*firefox*/
	    height:calc(100vh - 300);
	    height:-moz-calc(100vh - 300);
	    height:-webkit-calc(100vh - 300);
		overflow-y: auto;
		overflow-x: hidden;
	}

	.modal-backdrop {
		visibility: hidden !important;
	}

	.modal.in {
		background-color: rgba(0,0,0,0.5);
	}

	.tabla-items th label{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.1em) !important;
	}

	.tabla-items td label{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
	}

	.tabla-items td input{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
	}

	.tabla-items .select2-selection__rendered{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.4em) !important;
	}

	#formato .modal-dialog {
		width: auto;
		max-width: 90%;
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}

	.campoError{
		background-color: #C32E2A !important;
		color: #fff;
	}

	.campoSucces{
		background-color: #5CB85C !important;
		color: #fff;
	}

	#formulario .table-bordered,
	#formulario .table-bordered > tbody > tr > td, 
	#formulario .table-bordered > tbody > tr > th, 
	#formulario .table-bordered > tfoot > tr > td, 
	#formulario .table-bordered > tfoot > tr > th, 
	#formulario .table-bordered > thead > tr > td, 
	#formulario .table-bordered > thead > tr > th {
	    border: 1px solid #6e6e6e !important;
	}
	
</style>
<div class = "col-md-12">
	<?php
		// VER = Viene del módulo suministros, CREACION = Viene del módulo activos seguro 
		if($array_documentos[0]['accion'] != 'ver' || $array_documentos[0]['accion'] == 'creacion'){
			// Hay salidas de almacen creada para este ot
			if($rot == 'S'){
				?>
					<!--
					<button type="button" class="btn btn-xs btn-success" title="" data-toggle="tooltip" data-html="true" data-placement="bottom" style="background-color: #96D196; border: #E6908D" data-original-title="<label>Ya se realizó la respectiva salida de almacén</label>">
						<span class="glyphicon glyphicon-ok text-default"></span> Guardar
					</button>
				
					<button type="button" class="btn btn-xs btn-success" title="" data-toggle="tooltip" data-html="true" data-placement="bottom" style="background-color: #96D196; border: #E6908D" data-original-title="<label>Ya se realizó la respectiva salida de almacén</label>">
						<span class="glyphicon glyphicon-ok text-default"></span> Aprobar
					</button>
					-->
				<?php
			}else{
				// Se crea boton si viene de modulo suministros o desde planeación siempre que no existe documento creado en sistema financiero
				if(($array_documentos[0]['accion'] == 'creacion' && $rot_existente == 'N') || ($array_documentos[0]['accion'] != 'creacion'&& $rot_existente == 'S') || !$array_documentos[0]['accion']){
					?><a href="javascript:guardarTransaccion(0)" id="guardar" class="btn btn-primary btn-sm" role = "button" data-pjax="0" data-method="post" data-toggle="tooltip" data-html="true" data-placement="bottom" data-original-title="<label>Guardar documento</label>"><span class='glyphicon glyphicon-ok'></span> Guardar</a>&nbsp;<?php 
				}

				// Debe estar en un estado diferente a 1(aprobada) para que se agregue el boton, permiso 32 aprobar documento
				// if(isset($permisos[32]) && $rot == 'N'){
				if(isset($permisos[32]) && isset(Yii::$app->params['consumo_ws_siesa'])){
					?><a href="javascript:guardarTransaccion(1)" id="aprobar" class="btn btn-success btn-sm" role = "button" data-pjax="0" data-method="post" data-toggle="tooltip" data-html="true" data-placement="bottom" data-original-title="<label>Crear documento sistema financiero</label>"><span class='glyphicon glyphicon-ok'></span> Aprobar</a><?php 
				}
			}
		}
	?>

	<?php
		if($error_administremos){
			?>
			<div class = "col-md-12">
				<p id ="" class="help-block help-block-error has-error">
					<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> 
					<?=$error_administremos?>
				</p>
			</div>

				<script>$('#myModal:first').css('zIndex',1051);</script>
			<?php
		}

		if($error_siesa == 'S'){
			?>
				<p id ="" class="help-block help-block-error has-error text-left">
					<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span> 
					Error al conectar con siesa. Haga click en cancelar y reintente nuevamente.<br/>
					Si el problema persiste, contacte al administrador del sistema
				</p>

				<script>$('#myModal:first').css('zIndex',1051);</script>
			<?php
		}else{
			?><!--button type="button" onclick="imprimir()" class="btn btn-info btn-sm"><span class='glyphicon glyphicon-print'></span> Imprimir</button--><?php
		}
	?>

	<button type="button" onclick="imprimir()" class="btn btn-info btn-sm"><span class='glyphicon glyphicon-print'></span> Imprimir</button>
	<button type="button" id="CancelarDocumento" onclick="javascript:$('#divImpresion').remove();" class="btn btn-default btn-sm" data-dismiss="modal" aria-hidden="true"><span class='glyphicon glyphicon-exit'></span> Cancelar</button>
	<div class = "text-left"><h4 id="titulo_formato_documentos"><label>Documento transacción</label></h4><hr/></div>
	<ul class="nav nav-tabs" id="myTabs" role="tablist">
	<?php
		foreach ($array_documentos as $key => $value) {
			$class = '';
			if($key == 0)$class = 'active';
			$id_tipo_doc = $value['id_tipo_transaccion'];
			$nombre_doc = $value['nombre_transaccion'];
			?>
				<li role="presentation" class="<?=$class?>"><a href="#tab<?=$value['id_tipo_transaccion']?>" id="tab<?=$value['id_tipo_transaccion']?>-tab" role="tab" data-toggle="tab" aria-controls="tab<?=$value['id_tipo_transaccion']?>" aria-expanded="true"><b><u><?=$nombre_doc?></u></b></a></li> 		    
			<?php
		}
	?>
	</ul>
	<form method="post" id="formulario">
		<div class="tab-content text-left" id="myTabContent"> 
			<input type="hidden" name="id_tipo_transaccion" value="<?=$value['id_tipo_transaccion']?>">
			<input type="hidden" name="partes_iniciales" id="partes_iniciales">
			<input type="hidden" name="partes_solicitadas" id="partes_solicitadas">
			<input type="hidden" name="aprobacion" id="aprobacion">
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

										// echo "<br>\n".$campo['nombre_campo'].' '.$campo['valor_campo'];
										if($campo['nombre_campo'] == 'prioridad_id'){
											$array_prioridad = $campo['opciones'];
										}

										if($campo['nombre_campo'] == 'centro_costo'){
											$array_centro_costo = $campo['opciones'];
										}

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

										$documento_asociado = '';								    
										if(isset($campo['documento_asociado']) && !empty($campo['documento_asociado'])){
											$documento_asociado = $campo['documento_asociado'];
										}

										switch ($campo['tipo_campo_campo']) {
									        case 'field':
												if(!empty($modal))$modal = 'S';
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
										        	echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo'], ['class' => 'titulo']);
													echo $img_requerido;
													echo Html::textInput($campo['nombre_campo'], $campo['valor_campo'], ['id' => $key, 'class' => "form-control validacion_field $requerido", 'data-title' =>  $campo['texto_campo'], "placeholder" => $campo['placeholder'], 'data-modal'=> $modal, 'data-nmodal' => $campo['nombre_modal']]);

													echo '<p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
													<span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
													Campo no puede ser vacio</p>';
									        	echo '</div>';
									        break;
									        case 'hidden':
													echo Html::hiddenInput($campo['nombre_campo'], $campo['valor_campo'], ['id' => $key, 'class' => "form-control validacion_field"]);
									        break;
									        case 'date':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
									        		echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo'], ['class' => 'titulo']);

													echo $img_requerido;

													echo DatePicker::widget([
														'id' => $key,
														'name' => $campo['nombre_campo'], 
														'value' => $campo['valor_campo'],
														'removeButton' => false,
														'options' => ['placeholder' => 'Seleccione...', 'class' => "form-control validacion_field $requerido", 'title' => $campo['texto_campo'],'data-title' => $campo['texto_campo'],],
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
									            echo '<div id="div_campo_'.$key.'" name = "div_'.$campo['texto_campo'].'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
									            	echo Html::label($campo['texto_campo'].'  '.$ayuda, $campo['nombre_campo'], ['class' => 'titulo']);
									                if(!isset($campo['opciones'])){
									                	echo '<p><label class ="text-danger"><em>error! </em>Campo sin información.</label><p>';
									                }else{
														$array = [];

														echo $img_requerido;

														foreach ($campo['opciones'] as $key => $value) {
															$array[$value['value_opcion']] = $value['texto_opcion'];
														}

// echo "<pre>$campo[nombre_campo]] = $campo[valor_campo]";print_r($array);

														if($campo['ajax']){
															echo Select2::widget([
																'name' => $campo['nombre_campo'],
																'id' => $campo['nombre_campo'],
																'data' => $array,
																'value' => $campo['valor_campo'],
																'language' => 'es',
																'size' => Select2::SMALL,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'data-id' => $campo['nombre_campo'],
																	'data-title' => $campo['texto_campo'],
																	'class' => "form-control validacion_field $requerido",
																	'data-docasoc' => $documento_asociado,
																],
																'pluginOptions' => [
																	'allowClear' => true,
																	'minimumInputLength' => 3,
																	'ajax' => [
																		'url' => Yii::$app->request->baseUrl.'/index.php?r='.$campo['ajax'],
																		'dataType' => 'json',
																		'delay' => 350,
																		'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
																		'processResults' => new JsExpression('function(data, params) {
																			$("#id_tarea_politica").focus();
																			return {
																				results: $.map(data, function (item) {
																					return {
																						text: item.texto_opcion,
																						id: item.value_opcion
																					}
																				})
																			};
																		}'),
																		'cache' => true
																	],
																],
																'pluginEvents' => [
																   "select2:select" => "function(e) {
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
														}else{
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

																		if(this.id == 'lista_orden_compra'){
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
													}
									            echo '</div>';
									        break;
								            case 'radio': case 'checkbox':
												echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
													echo '<label class = "titulo">'.$campo['texto_campo'].'   '.$ayuda.'</label>';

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
													echo '<p><label class = "titulo">'.$campo['texto_campo'].'   '.$ayuda.'</label></p>';
													echo $img_requerido;
													echo '<p><textarea id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "form-control" '.$requerido.' data-title="'.$campo['texto_campo'].'" style="resize:none">'.$campo['valor_campo'].'</textarea></p>';
								                echo '</div>';
								            break;
									        case 'label':
									        	echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
													echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo'], ['class' => 'titulo']);
													echo Html::label($campo['valor_campo'], $campo['nombre_campo'], ['id' => $campo['nombre_campo'], 'class' => "form-control validacion_field $requerido", "style" => "background: #F2F2F2"]);
									        	echo '</div>';
									        break;
									        case 'table':
												echo '<div id="div_campo_'.$key.'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
													echo Html::label($campo['texto_campo'].'   '.$ayuda, $campo['nombre_campo'], ['class' => 'titulo']);

													if($campo['accion'] != 'ver'){
														echo '<div class = "col-md-12 col-xs-12 text-right">';
															foreach($campo['columnas']['acciones'] AS $data){
																if($permitir_borrado == 'S'){
																	if($data == 'marcar')
																		echo '<label><button type = "button" id = "CheckboxAllItem" class ="btn btn-primary btn-xs">Marcar todo</button></label>';
																	if($data == 'eliminar')
																		echo '&nbsp;<label><button type = "button" id = "borrar_parte" class ="btn btn-danger btn-xs">Borrar marcadas</button></label>';
																}
															}
														echo '</div>';
													}
												
													// Cargar matriz con datos para pintar cuerpo tabla apartir de los datos de la bd
													$matriz_body = [];
													if($campo['data_columnas_table']){
														foreach($campo['columnas']['cols'] AS $id_col => $Cols){
															foreach($campo['data_columnas_table'] AS $id_fila => $dataCols){		
																$matriz_body[$id_fila][$id_col] = $dataCols[$Cols['id_campo_data']];
															}
														}
													}
													// echo "<pre>";print_r($matriz_body);
													// echo "<pre>";print_r($array_documentos);
													?>
													<div class = "col-md-12 col-xs-12" style="overflow-x:auto;width: 100%">
														<table id = "tbl_<?=$campo['nombre_campo']?>" class = 'table table-bordered table-striped tabla-items' style = "width: <?=$campo['width_table']?>">
															<thead>
																<tr>
																	<?php foreach($campo['titulos_columnas'] AS $titulo){ ?>
																		<th class = "text-center"><label style = ""><?=$titulo?></label></th>
																	<?php }?>
																</tr>
															</thead>
															<tbody>
																<?php
																	if($matriz_body && $campo['accion'] == 'ver'){
																		foreach($matriz_body AS $key => $data){
																			?><tr id ="Fila1"><?php
																			foreach($data AS $id_campo => $datacampo){
																				if($campo['columnas']['cols'][$id_campo]['type'] != 'hidden'){
																					if($campo['columnas']['cols'][$id_campo]['type'] == 'select'){
																						?>
																							<th style = "width: max-content; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																								<label style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																								<?php
																									if(isset($campo['columnas']['cols'][$id_campo]['opciones'][$datacampo]['texto_opcion'])){
																										echo $campo['columnas']['cols'][$id_campo]['opciones'][$datacampo]['texto_opcion'];
																									}else{
																										if(isset($campo['columnas']['cols'][$id_campo]['opciones'][$datacampo]['nombre'])){
																											echo $campo['columnas']['cols'][$id_campo]['opciones'][$datacampo]['nombre'];
																										}else{
																											$is_array = null;
																											foreach($campo['columnas']['cols'][$id_campo]['opciones'] AS $val){
																												$is_array = is_array($val)?1:0;
																											}

																											if($is_array == 0)
																												echo $campo['columnas']['cols'][$id_campo]['opciones'][$datacampo];
																											else{
																												foreach($campo['columnas']['cols'][$id_campo]['opciones'] AS $val){
																													echo $val[$datacampo];
																												}
																											}
																										}
																									}
																								?>
																								</label>
																							</th>
																						<?php
																					}else{
																						?>
																							<th style = "width: max-content; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																								<label style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>"><?=$datacampo?></label>
																							</th>
																						<?php
																					}	
																				}
																			}
																			// Se pone celda de opciones
																			?><th style = "width: max-content"></th><?php
																			?></tr><?php
																		}
																	} else {
																		foreach($matriz_body AS $key => $data){
																			?><tr id ="Fila<?=($data['id_parte_marca']).(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>"><?php
																				foreach($data AS $id_campo => $datacampo){

																					$class_cantidad = '';
																					if($campo['columnas']['cols'][$id_campo]['id_campo_data'] == 'cantidad_inventario'){
																						$cantidad_inventario = $datacampo;
																					}

																					if($campo['columnas']['cols'][$id_campo]['id_campo_data'] == 'cantidad'){
																						if($cantidad_inventario < $datacampo || $cantidad_inventario == 0){
																							$class_cantidad = 'campoError';
																						}else{
																							$class_cantidad = 'campoSucces';
																						}
																					}

																					if($campo['columnas']['cols'][$id_campo]['type'] != 'hidden'){
																						?>
																							<td style="display:none; width:1px">
																								<input type="hidden" id="identificador_<?=$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>" name="identificador_<?=$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>" value="<?=$data['id_parte_marca']?>" class="form-control ">
																							</td>
																						<?php
																						
																						if($campo['columnas']['cols'][$id_campo]['type'] == 'label'){
																							?>
																								<td style = "width: <?=$campo['columnas']['cols'][$id_campo]['width'];?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																									<label id="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca']?>" class = "<?=$campo['columnas']['cols'][$id_campo]['class']?>" style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>"><?=$datacampo?></label>
																								</td>
																							<?php
																						}
																						if($campo['columnas']['cols'][$id_campo]['type'] == 'text'){
																							?>
																								<td style = "width: <?=$campo['columnas']['cols'][$id_campo]['width'];?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																									<input type="text" id="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca']?>" class="form-control validacion_field text-center <?=$campo['columnas']['cols'][$id_campo]['class']?> <?=$class_cantidad?>" name="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca']?>" value="<?=number_format($datacampo)?>" style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>" readonly>
																								</td>
																							<?php
																						}

																						if($campo['columnas']['cols'][$id_campo]['type'] == 'number'){
																							$funcion = '';
																							if($campo['columnas']['cols'][$id_campo]['id_campo_data'] == 'cantidad'){
																								$funcion = 'validarCantidades(this)';
																							}
																							
																							?>
																								<td style = "width: <?=$campo['columnas']['cols'][$id_campo]['width'];?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																									<input type="text" id="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>" data-idparte='<?=$data['id_parte_marca']?>' class="form-control validacion_field text-center <?=$campo['columnas']['cols'][$id_campo]['class']?> <?=$class_cantidad?>" name="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>" value="<?=number_format($datacampo)?>" style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>" onkeyup='formato_numero(this); <?=$funcion?>;' onchange='formato_numero(this); <?=$funcion?>;'>
																								</td>
																							<?php
																						}

																						if($campo['columnas']['cols'][$id_campo]['type'] == 'select'){
																							?>
																								<td style = "width: <?=$campo['columnas']['cols'][$id_campo]['width'];?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																									<div style = "width: <?=$campo['columnas']['cols'][$id_campo]['width'];?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																										<?php
																											$array_data_select = $campo['columnas']['cols'][$id_campo]['opciones'];
																											if($id_campo == 'activo_id'){
																												$array_data_select = [];
																												foreach($campo['columnas']['cols'][$id_campo]['opciones'] AS $dataarray){
																													$array_data_select[$dataarray['value_opcion']] = $dataarray['texto_opcion'];
																												}
																											}

																											if($id_campo == 'bodega'){
																												// echo "<pre>";print_r($campo['columnas']['cols'][$id_campo]['opciones']);
																												$array_data_select = [];
																												foreach($campo['columnas']['cols'][$id_campo]['opciones'] AS $key_bodega => $dataarray){
																													$array_data_select[$key_bodega] = $dataarray['nombre'];
																												}
																											}

																											if($id_campo == 'ubicacion'){
	// echo $id_campo;
																												// echo "<pre>";print_r($campo['columnas']['cols'][$id_campo]['opciones']);
																												$array_data_select = [];
																												foreach($campo['columnas']['cols'][$id_campo]['opciones'] AS $keyarray => $dataarray){
																													// echo "<pre>$keyarray";print_r($dataarray);
																													foreach($dataarray AS $key_bodega => $nom_bodega){
																														// echo "<pre>$key_bodega = ".$nom_bodega;
																														$array_data_select[$key_bodega] = $nom_bodega;
																													}
																												}
	// echo "<pre>";print_r($array_data_select);
																											}
																											// echo "<pre>$id_campo = $datacampo => ";print_r($campo['columnas']['cols'][$id_campo]['opciones']);
																											echo Select2::widget([
																												'id' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'],
																												'name' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'],
																												'data' => $array_data_select,
																												'language' => 'es',
																												'size' => Select2::SMALL,
																												'value' => $datacampo,
																												'options' => [
																													'placeholder' => 'Seleccione ...',
																													'data-id' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'],
																													// 'data-title' => $campo['texto_campo'],
																													'class' => " validacion_field $requerido",
																													'data-name' => $campo['columnas']['cols'][$id_campo]['id_campo_data'],
																													'data-value' => $datacampo,
																												],
																												'pluginOptions' => ['style' => "width: ".$campo['columnas']['cols'][$id_campo]['width'] ,'allowClear' => true],
																												'pluginEvents' => [
																												   "select2:select" => "function(e) {
																														if(this.id == 'proveedor_id'){
																															completar_datos_proveedor(this.value)
																														}

																														if(this.id == 'detalle_transaccion_parte_padre_id'){
																															completar_datos_doc_asociado(this)
																														}

																														if(this.id == 'lista_orden_compra'){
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
																										?>
																									</div>
																								</td>
																							<?php
																						}

																						if($campo['columnas']['cols'][$id_campo]['type'] == 'date'){
																							?>
																								<td style = "width: <?=$campo['columnas']['cols'][$id_campo]['width'];?>; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																									<?php
																										echo DatePicker::widget([
																											'id' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'],
																											'name' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'], 
																											'value' => $datacampo,
																											'removeButton' => false,
																											'type' => DatePicker::TYPE_INPUT,
																											'options' => ['style' => "width: ".$campo['columnas']['cols'][$id_campo]['width'], 'placeholder' => 'Seleccione...', 'class' => "form-control validacion_field $requerido text-center", 'title' => $campo['texto_campo'],'data-title' => $campo['texto_campo'],],
																											'pluginOptions' => [
																												'format' => 'yyyy-mm-dd',
																												'todayHighlight' => true,
																												// 'endDate' => 'now',
																												'startDate' => 'now',
																												'autoclose' => true,
																											]
																										]);
																									?>
																								</td>
																							<?php
																						}
																					}
																				}

																				// Se pone celda de opciones
																				?><th style = "width: max-content"><?php
																					foreach($campo['columnas']['acciones'] AS $key => $permiso){
																						if($permiso == 'marcar'){
																							?>
																								<input type = 'checkbox' id = 'CheckboxItem-<?=$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>' name = 'CheckboxItem-<?=$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>' value = '<?=$data['id_parte_marca']?>' class = 'CheckboxItem' style = '' onclick = 'marcado(this)'>
																							<?php
																						}
																						if($permiso == 'eliminar'){
																							?>
																								<span id = 'P-<?=$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>' class='glyphicon glyphicon-remove text-danger' data-toggle='tooltip' data-placement='bottom' data-html='true' title='ELIMINAR PARTE' onclick = 'BorrarParte("<?=$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>")'></span>
																							<?php
																						}
																					}
																				?></th><?php
																			?></tr><?php	
																		}
																	}
																?>
															</tbody> 
														</table>
													</div>

													<?php
														if($campo['accion'] != 'ver' && $campo['accion'] != 'creacion'){
															echo '<div class="row col-xs-12"><hr/></div>';
															echo '<div class="row col-xs-12">';
																echo '<div class="col-md-11 col-xs-12 text-left">';
																	echo Select2::widget([
																		'id' => 'select_'.$campo['nombre_campo'],
																		'name' => 'select_'.$campo['nombre_campo'],
																		'language' => 'es',
																		'size' => Select2::SMALL,
																		'options' => [
																			'placeholder' => 'Seleccione parte ...',
																			'data-id' => 'select_'.$campo['nombre_campo'],
																		],
																		'pluginOptions' => [
																			'allowClear' => true,
																			'minimumInputLength' => 3,
																			'ajax' => [
																				'url' => Yii::$app->request->baseUrl.'/index.php?r='.$campo['ajax'],
																				'dataType' => 'json',
																				'delay' => 350,
																				'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
																				'processResults' => new JsExpression('function(data, params) {
																					array_parte_marca_buscado = data;
																					$("#select_'.$campo['nombre_campo'].'").focus();
																					return {
																						results: $.map(data, function (item) {
																							return {
																								text: item.nombre,
																								id: item.id_parte_marca
																							}
																						})
																					};
																				}'),
																				'cache' => true
																			],
																		],
																		'pluginEvents' => [
																		   "select2:select" => "function() {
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
																echo '</div>';

																echo '<div class="col-md-1 col-xs-12 text-left">';
																	echo Html::Button('Agregar', ['id' => 'agregar_data_table', 'name' => 'agregar_data_table', 'data-id' => $campo['nombre_campo'], 'data-cols' => base64_encode(json_encode($campo['columnas'])), 'data-info'=> '', 'class' => 'btn btn-success btn-xs', 'style' => 'min-height: 20px;']);
																echo '</div>';
															echo '</div>';
														}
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
									            echo '<div class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12 alert alert-danger">';
													echo "<b>ERROR</b> al crear el campo <em><b>".$campo['texto_campo']. '</b></em>. Por favor comuniquese con el administrador del sistema';
									            echo '</div>';
									        break;
									 	}

						                if(isset($campo['salto_campo']) && $campo['salto_campo']  == 'S'){
						                    echo '<div id="div_salto_campo_'.$key.'" class="col-md-12 col-xs-12 clearfix"><hr/></div>';
						                    $cant_celdas = 0;
						                }

						                if($cant_celdas == 12 && $campo['salto_campo']  != 'S'){
						                	$cant_celdas = 0;
						                	for($s=0;$s<6;$s++){
							                	echo '<div class="col-md-12 col-xs-12 clearfix"></div>';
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
		<div id="errordocumento" class="alert alert-danger hide text-left" role="alert"><b>Error!</b> Debe digitar toda la información.</div>
	</form>
</div>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.es.min.js" charset="UTF-8"></script>
<script type="text/javascript">
	var array_documentos = <?php echo json_encode($array_documentos, JSON_FORCE_OBJECT)?>;
	var array_data_proveedor = <?php echo json_encode($array_data_proveedor, JSON_FORCE_OBJECT)?>;
	var array_data_prioridad = <?php echo json_encode($array_prioridad, JSON_FORCE_OBJECT)?>;
	var array_data_centro_costo = <?php echo json_encode($array_centro_costo, JSON_FORCE_OBJECT)?>;
	// var data_columnas_table = <?php echo json_encode($data_columnas_table, JSON_FORCE_OBJECT)?>;
	var nombre_modal;
	var id_campo_origen;
	var array_parte_marca_asignadas = [];
	var array_parte_marca_buscado = [];
	var titulo_msj = '<label>Creación documento</label>';
	$(function () {
		$('#myModal:first').css('zIndex',1051);
		data = [];
		$('#errordocumento').addClass('hide');
		$('#errordocumento').html('');

		$('input[type=text]').click(function () {
			if($("#"+$(this).attr('name')) && $(this).attr('data-modal') == 'S'){	
				$("#"+$(this).attr('data-nmodal')).modal('show');
				$("#Cancelar").attr("onclick", "cerrarOts('"+$(this).attr('data-nmodal')+"')");
				nombre_modal = $(this).attr('data-nmodal');
				id_campo_origen = $(this).attr('id');
			}
		});
		
		$('#CheckboxAllItem').click(function (e) {
			$(".CheckboxItem").prop('checked', true);
		});

		// Eliminar las parte seleccionadas por el usuario
        $('#borrar_parte').on('click', function () {
			lanzaConfirmacion('<label>Eliminar items</label>','<label>Realmente desea eliminar los items marcados</label>', 'eliminar_all_partes()');
		});

		// Agregar data a la tabla
        $('#agregar_data_table').on('click', function () {
			var columnas = Base64.decode($(this).attr('data-cols'));
			agregarCamposTabla($(this).attr('data-id'), columnas);
		});

		if(array_documentos[0]['accion'] == 'editar'){
			$.each(array_documentos[0]['campos'], function( index, dataCampos ) {
				if(dataCampos['tipo_campo_campo'] == 'table'){
					var nombre_campo = $('#agregar_data_table').attr('data-id');
					var columnas = $('#agregar_data_table').attr('data-cols');
					var data_select = array_parte_marca_buscado;
					// console.log(dataCampos['data_columnas_table'])
					// Si es edición viene datos para la tabla
					if(dataCampos['data_columnas_table']){
						$.each(dataCampos['data_columnas_table'], function( index2, value2 ) {		
							// console.log(value2)
							// Guardar partes asociadas incialmente
							array_parte_marca_asignadas[array_parte_marca_asignadas.length] = 'Fila'+value2.identificador;
						});
					}
				}
			});
		}

		$('select').on('change', function(e) {
			var data = [];
			// console.log('e', e.target.attributes.id.value, this.value);
			if(e.target.attributes.id.value == 'motivo_salida'){
				// console.log(array_data_centro_costo);

				// Si es una requisición orden de trabajo
				if(this.value == 1){
					$('div[name=div_activo]').show();
					$('#activo').addClass('requerido');

					$("table#tbl_items_requisicion tbody tr").each(function() {
						id = this.id.replace('Fila','id_centro_costo_');
						var valor = $('select#'+id).val();
						$('select#'+id).empty();
						$('select#'+id).append($('<option>', {
							value: valor,
							text: array_data_centro_costo[valor],
						}));
					});
				}else{
					$('div[name=div_activo]').hide();
					$('#activo').removeClass('requerido');

					$("table#tbl_items_requisicion tbody tr").each(function() {
						id = this.id.replace('Fila','id_centro_costo_');
						if($('select#'+id).length){
							var valor = $('select#'+id).val();
							$('select#'+id).empty();
							$.each(array_data_centro_costo, function( index, value ) {
								$('select#'+id).append($('<option>', {
									value: index,
									text: value,
								}));
							});
							$('select#'+id).val(valor).trigger('change');
						}
					});
				}
			}

			// Si se elige una prioridad se calcula fecha requerida
			if(e.target.attributes.id.value == 'prioridad_id'){
				$("input[name=fecha_requerido]").kvDatepicker({ 
					'format' : 'yyyy-mm-dd',
					'autoclose' : true,
					'startDate' : hoy(),
					'language' : 'es',
				});

				$("input[name=fecha_requerido]").kvDatepicker("update", sumarDias(hoy(), array_data_prioridad[this.value]['plazo']));
			}			

			if(e.target.attributes.id.value == 'activo'){
				asociar_centrocosto_partes();

				// Asignar centro de costo a la partes agregadas
				$("table#tbl_items_requisicion tbody tr").each(function() {
					id = this.id.replace('Fila','id_centro_costo_');
					$('select#'+id+' option:not(:selected)').prop('disabled', true);
				});
			}
		});
	});

	function agregarCamposTabla(nombre_campo, columnas){
		data_select = array_parte_marca_buscado;
		// console.log('data_select', array_parte_marca_buscado);
		// console.log('columnas', jQuery.parseJSON(columnas).cols);
		// console.log('array_documentos', array_documentos);

		var data = [];
		if(!$('#select_'+nombre_campo).val()){
			data['success'] = 0;
			data['msg'] = '<label>Seleccione el item que desea agregar.</label>';
			lanzaRespuesta(titulo_msj, data);
			$('#select_'+nombre_campo).val('').trigger('change');
			return false;
		}	

		if(validarPartes(nombre_campo) == 'N'){
			data['success'] = 0;
			data['msg'] = '<label>El item ya esta asignado o la cantidad digitada no válida.</label>';
			lanzaRespuesta(titulo_msj, data);
			$('#select_'+nombre_campo).val('').trigger('change');
			return false;
		}

		if(!$('#motivo_salida').val()){
			data['success'] = 0;
			data['msg'] = '<label>Seleccione el concepto</label>';
			$('#detalle_transaccion_parte_padre_id').val('').trigger('change');
			$('#lista_orden_compra').val('').trigger('change');
			$('#select_items_requisicion').val('').trigger('change');
			lanzaRespuesta(titulo_msj, data);
			return false;
		}

		if($('#motivo_salida').val() == 1 && !$('#activo').val()){
			data['success'] = 0;
			data['msg'] = '<label>Seleccione el activo</label>';
			lanzaRespuesta(titulo_msj, data);
			return false;
		}

		// Obtener columnas de la tabla
		var cadena_data = "";array_fecha = [];array_select = [];var cadena_attr_fila = '';var identificador = null;
		$.each(jQuery.parseJSON(columnas).cols, function( index, value ) {
			var valor = data_select[$('#select_'+nombre_campo).val()][value.id_campo_data]?data_select[$('#select_'+nombre_campo).val()][value.id_campo_data]:'';

			if(value.id_campo_data == 'identificador'){
				identificador = valor;
			}

			// Si valor es numero se agrega separadores
			if($.isNumeric(valor)){
				valor = valor.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1,');
				valor = valor.split('').reverse().join('').replace(/^[\,]/,'');
			}

			var requerido = '';
			if(value.id_campo_data == 'fecha_caducidad' && data_select[$('#select_'+nombre_campo).val()]['caducidad'] == 1)
				requerido = 'requerido';

			var obligatorio = '';
			if(value.obligatorio_campo == 1){
				obligatorio = '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger" style = "position: relative;top: -18px;right: -8px;"></span>';
				requerido = 'requerido';
			}

			// Si el campo es valor inventario se consulta el inventario
			if(value.id_campo_data == 'cantidad_inventario'){
				var campo = value.id_campo_data+'_'+$('#select_'+nombre_campo).val();
				valor = consultarInventarioParte(campo, data_select[$('#select_'+nombre_campo).val()].id_parte, $('#select_'+nombre_campo).val());
			}
			if(value.type == 'label'){
				cadena_data+= "<td style = 'width:"+value.width+"; text-align:"+value.text_align+"'><label id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' class = '"+value.class+"' style = 'width:"+value.width+"; text-align:"+value.text_align+"'>"+valor+"</label></td>";
			}
			if(value.type == 'hidden'){
				cadena_data+= "<td style = 'display:none; width:"+value.width+"'><input type = 'hidden' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' class = 'form-control "+requerido+"'></td>";
			}
			if(value.type == 'text'){
				cadena_data+= "<td style = 'width:"+value.width+"; text-align:"+value.text_align+"'><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' style = 'width:"+value.width+"; text-align:"+value.text_align+"' value = '"+valor+"' class = 'form-control "+requerido+"'>"+obligatorio+"</td>";
			}
			if(value.type == 'number'){
				var funcion = '';
				if(value.id_campo_data == 'cantidad'){
					funcion = 'validarCantidades(this)';
				}
				cadena_data+= "<td style = 'width:"+value.width+"; text-align:"+value.text_align+"'><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' style = 'width:"+value.width+"; text-align:"+value.text_align+"' data-idparte='"+$('#select_'+nombre_campo).val()+"' class = 'form-control text-center "+requerido+"' onkeyup='formato_numero(this);"+funcion+";' onchange='formato_numero(this);"+funcion+";'>"+obligatorio+"</td>";
			}
			if(value.type == 'date'){
				cadena_data+= "<td style = 'width:"+value.width+"; text-align:"+value.text_align+"'><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' placeholder = 'seleccione' class = 'form-control date_in_table text-center "+requerido+"' style = 'width:"+value.width+"'>"+obligatorio+"</td>";
				array_fecha[array_fecha.length] = value.id_campo_data+'_'+$('#select_'+nombre_campo).val();
			}
			if(value.type == 'select'){
				var cadena_select = '';
				$.each(value.opciones, function( index_select, value_select ) {
					// if($.isNumeric(valor)){
						valor = valor.replace(',','');
					// }

					if(value_select.length != undefined){
						var selected = '';

						if(valor == index_select){
							selected = 'selected = "selected"';
						}
						cadena_select+='<option value='+index_select+' '+selected+'>'+value_select+'</option>';
					}else{
						if(value.data_name == 'bodega'){
							cadena_select+='<option value='+index_select+'>'+value_select.nombre+'</option>';
						}else{
							if(value.data_name == 'activo_id'){
								valor = valor.replace(',','');

								var selected = '';
								if(valor == index_select){								
									selected = 'selected = "selected"';
								}

								cadena_select+='<option value='+value_select.value_opcion+' '+selected+'>'+value_select.texto_opcion+'</option>';
							}else{
								if(value.data_name == 'ubicacion'){
									$.each(value_select, function( index_select2, value_select2 ) {
										var selected = '';
										if(valor == index_select2){
											selected = 'selected = "selected"';
										}
										cadena_select+='<option value='+index_select2+' '+selected+'>'+value_select2+'</option>';
									});
								}else{
									opciones = '';
									$.each(value_select, function( id_opcion, nom_opcion ){
										var selected = '';
										if(valor == id_opcion){
											selected = 'selected = "selected"';
										}
										opciones+= '<option value='+id_opcion+' '+selected+'>'+nom_opcion+'</option>';
									});
									cadena_select+='<optgroup label="'+index_select+'">'+opciones+'</optgroup>';
								}
							}
						}
					}
				});

				var data_value = ''
				if(value.id_campo_data == 'nro_orden_compra'){
					data_value = $('#lista_orden_compra').val();			
				}

				// Si es una salida se deben listar solo las bodegas donde exista la parte
				if(value.data_name == 'bodega' && '<?=$codigo_documento?>' == 'SA'){	
					// console.log('=> ',identificador);
					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fbusqueda_bodegasparte'?>',
						type: 'post',
						dataType: "json",
						async: false,
						data: {'identificador' : identificador}, 
						success: function (data) {
							// console.log(data)
							cadena_select = '';
							$.each(data, function( index_select2, value_select2 ) {
								var selected = '';
								// if(valor == index_select2){
									// selected = 'selected = "selected"';
								// }
								cadena_select+='<option value='+index_select2+' '+selected+'>'+value_select2+'</option>';
							});
						}
					});
				}

				// Si es una orden de compra se agrega este atributo para distinguir las listas
				// Cuando se agrega una orden de compra en el documento entrada de almacen
				if(!$('#lista_orden_compra').val() && '<?=$codigo_documento?>' == 'EA' && value.data_name == 'nro_orden_compra'){
					cadena_data+= "<td style = 'width:"+value.width+"; text-align:"+value.text_align+"'></td>";
				}else{
					cadena_data+= "<td style = 'width:"+value.width+"; text-align:"+value.text_align+"'><select id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' data-name = '"+(value.data_name?value.data_name:'')+"' data-id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' data-value = '"+data_value+"' class = 'form-control listas_in_table "+requerido+"' style = 'width:"+value.width+"'>"+cadena_select+"</select>"+obligatorio+"</td>";
				}
				var array_aux = [];
				array_aux['nombre'] = value.id_campo_data+'_'+$('#select_'+nombre_campo).val();
				array_aux['valor'] = valor;
				array_aux['data_name'] = value.data_name;
				array_select[array_select.length] = array_aux;
			}
		});

		var cadena_acciones = "<td class = 'text-center' style = 'width:10px'>";
		if('<?=$permitir_borrado?>' == 'S'){
			$.each(jQuery.parseJSON(columnas).acciones, function( index, value ) {
				// console.log('indexs', index,' : ', value);
				cadena_acciones+= "";
				if(value == 'eliminar')
					cadena_acciones+= "<span id = 'P-"+$('#select_'+nombre_campo).val()+"' class='glyphicon glyphicon-remove text-danger' data-toggle='tooltip' data-placement='bottom' data-html='true' title='ELIMINAR PARTE' onclick = 'BorrarParte("+$('#select_'+nombre_campo).val()+")'></span>";

				if(value == 'marcar')
					cadena_acciones+= "<input type = 'checkbox' id = 'CheckboxItem-"+$('#select_'+nombre_campo).val()+"' name = 'CheckboxItem-"+$('#select_'+nombre_campo).val()+"' value = '"+$('#select_'+nombre_campo).val()+"' class = 'CheckboxItem' style = '' onclick = 'marcado(this)'>";

				if(value == 'editar'){
				}
			});
		}

		cadena_acciones+= "</td>";

		var cadena = "<tr id='Fila"+($('#select_'+nombre_campo).val())+"'>";
		cadena+=cadena_data;
		cadena+=cadena_acciones;
		cadena+= "</tr>";
		$('#tbl_'+nombre_campo).append(cadena);

		$('.listas_in_table').select2({
			'placeholder': 'Seleccione',
			'allowClear': true,
			'theme': "krajee",
			'language': 'es',
			'size': 'Select2::SMALL',
			'style': 'width: 100%'
		}).on("select2:select", function(e) {
			if($(this).context.attributes["data-name"].value == 'bodega'){
				// console.log(this.value);
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fbusqueda_ubicacionesbodega'?>',
					type: 'post',
					dataType: "json",
					async: false,
					data: {'id_bodega' : this.value},
					success: function (data) {
						// console.log(data)
						$('select[data-name=ubicacion]').empty();
						$.each(data, function( index_select2, value_select2 ) {
							$('select[data-name=ubicacion]').append($('<option>', {
								value: index_select2,
								text: value_select2,
							}));
						});
						$('select[data-name=ubicacion]').val('').trigger('change');
					}
				});
			}
		}).on("select2:unselect", function(e) {

		});

		// asignar valor por defecto a las listas
		$.each(array_select, function( index_select, value_select ) {
			if(value_select.data_name != 'nro_orden_compra')
				$('#'+value_select.nombre).val(value_select.valor).trigger('change');
		});

		$(".date_in_table").datepicker({
			// 'removeButton': false,
			format: 'yyyy-mm-dd',
			startDate: '0d'
		});

		if(asociar_centrocosto_partes() == null && $('#motivo_salida').val() == 1){
			$('#Fila'+$('#select_'+nombre_campo).val()).remove();
			data['success'] = 0;
			data['msg'] = '<label>El centro de costo no es válido.<br/>Revise el centro de costo asociado al activo</label>';
			lanzaRespuesta(titulo_msj, data);
		}

		$('#select_'+nombre_campo).val('').trigger('change');
		$('#select_'+nombre_campo).get(0).focus();
		// $('#select_items_requisicion').focus();
		// // $('#select_items_requisicion').select();
		// $('#select_items_requisicion').dblclick();
		
		// Inactivar campos centro de costo cuando el concepto es requisición de orden de trabajo
		if($('#motivo_salida').val() == 1){
			$("table#tbl_items_requisicion tbody tr").each(function() {
				id = this.id.replace('Fila','id_centro_costo_');
				var valor = $('select#'+id).val();
				$('select#'+id).empty();
				$('select#'+id).append($('<option>', {
					value: valor,
					text: array_data_centro_costo[valor],
				}));
			});

			return false;
		}
	}

	function asociar_centrocosto_partes(){
		var data = [];		
		var centrocosto = null;
		if($('#motivo_salida').val() == 1 && !$('#activo').val()){
			// $("#motivo_salida option:selected").removeAttr("selected");
			data['success'] = 0;
			data['msg'] = '<label>Seleccione el activo</label>';
			lanzaRespuesta(titulo_msj, data);
			return centrocosto;
		}

		// Buscar centro costo del activo seleccionado
		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=activo%2Fcentrocostoactivo'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_activo' : $("#activo").val()}, 
			success: function (data) {
				$('#loading').addClass('hide');
				$.each(data, function( index, value ) {
					if(value['id_activo'] == $("#activo").val()){
						centrocosto = value['id_ubicacion'];
						// Asignar centro de costo a la partes agregadas
						$("table#tbl_items_requisicion tbody tr").each(function() {
							id = this.id.replace('Fila','id_centro_costo_');
							$("select#"+id).val(centrocosto).trigger('change');
						});
					}
				});
			}
		});

		return centrocosto;
	}

/*
	$(function () {
		$('input[type=text]').click(function () {
			if($("#"+$(this).attr('name')) && $(this).attr('data-modal') == 'S'){	
				$("#"+$(this).attr('data-nmodal')).modal('show');
				$("#Cancelar").attr("onclick", "cerrarOts('"+$(this).attr('data-nmodal')+"')");
				nombre_modal = $(this).attr('data-nmodal');
				id_campo_origen = $(this).attr('id');
			}
		});

		// Agregar data a la tabla
        $('#agregar_data_table').on('click', function () {
			var nombre_campo = $(this).attr('data-id');
			var columnas = $(this).attr('data-cols');
			var data_select = jQuery.parseJSON(Base64.decode($(this).attr('data-info')));

			agregarCamposTabla(nombre_campo, columnas, data_select);
		});
		

		if(array_documentos[0]['accion'] == 'editar'){
			$.each(array_documentos[0]['campos'], function( index, dataCampos ) {
				if(dataCampos['tipo_campo_campo'] == 'table'){
					var nombre_campo = $('#agregar_data_table').attr('data-id');
					var columnas = $('#agregar_data_table').attr('data-cols');
					var data_select = jQuery.parseJSON(Base64.decode($('#agregar_data_table').attr('data-info')));
					// console.log(dataCampos['data_columnas_table'])
					// Si es edición viene datos para la tabla
					if(dataCampos['data_columnas_table']){
						$.each(dataCampos['data_columnas_table'], function( index2, value2 ) {		
							$('#select_items_requisicion').val(value2.identificador).trigger('change');
							
							// console.log(value2)
							// Guardar partes asociadas incialmente
							array_parte_marca_asignadas[array_parte_marca_asignadas.length] = 'Fila'+value2.identificador;
							
							agregarCamposTabla(nombre_campo, columnas, data_select, value2);
						});
					}
				}
			});
		}
	
	});

	function agregarCamposTabla(nombre_campo, columnas, data_select, data_parte_guardada){	
		// console.log('data_select', data_select);
		// console.log('data_parte_guardada', data_parte_guardada);
		// console.log('columnas', jQuery.parseJSON(columnas).cols);
		// console.log('array_documentos', array_documentos);

		if(!$('#select_'+nombre_campo).val()){
			data['success'] = 0;
			data['msg'] = '<label>Seleccione el item que desea agregar.</label>';
			lanzaRespuesta(titulo_msj, data);
			$('#select_'+nombre_campo).val('').trigger('change');
			return false;
		}

		if(validarPartes(nombre_campo) == 'N'){
			data['success'] = 0;
			data['msg'] = '<label>El item ya esta asignado o la cantidad digitada no válida.</label>';
			lanzaRespuesta(titulo_msj, data);
			$('#select_'+nombre_campo).val('').trigger('change');
			return false;
		}

		// console.log('data_select', $('#select_'+nombre_campo).val(), data_select[$('#select_'+nombre_campo).val()]);

		// Obtener columnas de la tabla
		var cadena_data = "";var cadena_attr_fila = '';array_fecha = [];array_select = [];array_cantidad_inventario = {};
		$.each(jQuery.parseJSON(columnas).cols, function( index, value ) {
			var valor = data_select[$('#select_'+nombre_campo).val()][value.id_campo_data]?data_select[$('#select_'+nombre_campo).val()][value.id_campo_data]:'';

			// Si valor es numero se agrega separadores
			if($.isNumeric(valor)){
				valor = valor.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1,');
				valor = valor.split('').reverse().join('').replace(/^[\,]/,'');
			}

			var requerido = '';
			if(value.id_campo_data == 'fecha_caducidad' && data_select[$('#select_'+nombre_campo).val()]['caducidad'] == 1)
				requerido = 'requerido';

			// Obtener valores si es edición
			if(array_documentos[0]['accion'] == 'editar' && data_parte_guardada !== undefined){
				var valor = '';

				if(data_parte_guardada[value.id_campo_data]){
					// console.log(value.id_campo_data,'=',data_parte_guardada);
					valor = data_parte_guardada[value.id_campo_data];
				}
			}else{
				// Si el campo es valor inventario se consulta el inventario
				if(value.id_campo_data == 'cantidad_inventario'){
					var campo = value.id_campo_data+'_'+$('#select_'+nombre_campo).val();
					consultarInventarioParte(campo, data_select[$('#select_'+nombre_campo).val()].id_parte, $('#select_'+nombre_campo).val());
				}
			}

			if(value.type == 'label'){
				cadena_data+= "<td style = 'width:"+value.width+"; text-align:"+value.text_align+"'><label id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' class = '"+value.class+"'>"+valor+"</label></td>";
			}
			if(value.type == 'hidden'){
				cadena_data+= "<td style = 'display:none; width:"+value.width+"'><input type = 'hidden' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' class = 'form-control "+requerido+"'></td>";
			}
			if(value.type == 'text'){
				cadena_data+= "<td style = 'width:"+value.width+"'><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' class = 'form-control "+requerido+"'></td>";
			}
			if(value.type == 'number'){
				var funcion = '';
				if(value.id_campo_data == 'cantidad'){
					funcion = 'validarCantidades(this)';
				}
				cadena_data+= "<td style = 'width:"+value.width+"'><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' data-idparte='"+$('#select_'+nombre_campo).val()+"' class = 'form-control text-center "+requerido+"' onkeyup='formato_numero(this);"+funcion+";' onchange='formato_numero(this);"+funcion+";'></td>";
			}
			if(value.type == 'date'){
				cadena_data+= "<td style = 'width:"+value.width+"'><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' class = 'form-control text-center "+requerido+"'></td>";
				array_fecha[array_fecha.length] = value.id_campo_data+'_'+$('#select_'+nombre_campo).val();
			}
			if(value.type == 'select'){
				var cadena_select = '';
				$.each(value.opciones, function( index_select, value_select ) {
					if(value_select.length !=  undefined){
						var selected = '';
						if(valor == index_select){
							selected = 'selected = "selected"';
						}
						cadena_select+='<option value='+index_select+' '+selected+'>'+value_select+'</option>';
					}else{
						if(value.data_name == 'bodega'){
							cadena_select+='<option value='+index_select+'>'+value_select.nombre+'</option>';
						}else{
							if(value.data_name == 'activo_id'){
								cadena_select+='<option value='+value_select.value_opcion+'>'+value_select.texto_opcion+'</option>';
							}else{
								if(value.data_name == 'ubicacion'){
									$.each(value_select, function( index_select2, value_select2 ) {
										var selected = '';
										if(valor == index_select2){
											selected = 'selected = "selected"';
										}
										cadena_select+='<option value='+index_select2+' '+selected+'>'+value_select2+'</option>';
									});
								}else{
									opciones = '';
									$.each(value_select, function( id_opcion, nom_opcion ){
										var selected = '';
										if(valor == id_opcion){
											selected = 'selected = "selected"';
										}
										opciones+= '<option value='+id_opcion+' '+selected+'>'+nom_opcion+'</option>';
									});
									cadena_select+='<optgroup label="'+index_select+'">'+opciones+'</optgroup>';
								}
							}
						}
					}
				});

				cadena_data+= "<td style = 'width:"+value.width+"'><select id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' data-name = '"+(value.data_name?value.data_name:'')+"' class = 'form-control'>"+cadena_select+"</select></td>";
				array_select[array_select.length] = value.id_campo_data+'_'+$('#select_'+nombre_campo).val();
			}
		});

		var cadena_acciones = "<td class = 'text-center' style = 'width:10px'>";
		if('<?=$permitir_borrado?>' == 'S'){
			$.each(jQuery.parseJSON(columnas).acciones, function( index, value ) {
				// console.log('indexs', index,' : ', value);
				cadena_acciones+= "";
				if(value == 'eliminar')
					cadena_acciones+= "<span id = 'P-"+$('#select_'+nombre_campo).val()+"' class='glyphicon glyphicon-remove text-danger' data-toggle='tooltip' data-placement='bottom' data-html='true' title='ELIMINAR PARTE' onclick = 'BorrarParte("+$('#select_'+nombre_campo).val()+")'></span>";

				if(value == 'marcar')
					cadena_acciones+= "<input type = 'checkbox' id = 'CheckboxItem-"+$('#select_'+nombre_campo).val()+"' name = 'CheckboxItem-"+$('#select_'+nombre_campo).val()+"' value = '"+$('#select_'+nombre_campo).val()+"' class = 'CheckboxItem' style = '' onclick = 'marcado(this)'>";

				if(value == 'editar'){
				}
			});
		}

		cadena_acciones+= "</td>";

		var cadena = "<tr id='Fila"+($('#select_'+nombre_campo).val())+"'>";
		cadena+=cadena_data;
		cadena+=cadena_acciones;
		cadena+= "</tr>";
		$('#tbl_'+nombre_campo).append(cadena);

		// Cargar inventario consultado en la parte seleccionada
		$.each(array_cantidad_inventario, function( index, valor ) {
			$('#'+index).html(valor);
		});

		$('#select_'+nombre_campo).val('').trigger('change');
		$('#select_'+nombre_campo).get(0).focus();

		setTimeout(function(){ inicializar(array_documentos, array_select, array_fecha) }, 1);
	}

	function inicializar(array_documentos, array_select, array_fecha){
		// console.log('array_select', array_select);
		$.each(array_select, function( index, nombre ) {
			$("#"+nombre).select2({
				placeholder: "Seleccione ...",
				allowClear: true,
				theme: "krajee",
				width: '100%',
			}).on("select2:opening", function(e) {
				$('#formato').removeAttr('tabindex', '-1');
			}).on("select2:close", function(e) {
				$('#formato').removeAttr('tabindex', '-1');
			}).on("select2:select", function(e) {
			}).on("select2:unselect", function(e) {
			});

			if(array_documentos[0]['accion'] != 'editar'){
				$("#"+nombre).val(null).trigger('change');
			}
		});

		// console.log('array_fecha', array_fecha);
		$.each(array_fecha, function( index, nombre ) {
			// Documentacion https://bootstrap-datepicker.readthedocs.io/en/latest/
			$('#'+nombre).datepicker({
				dateFormat: "yyyy-m-d",
				altFormat: "yyyy-m-d",
				format: "yyyy-mm-dd",
				autoclose: true,
				language: "es",
			});
		});
	}
*/
	function completar_datos_doc_asociado(obj){
		$('#loading').removeClass('hide');
		$('#errordocumento').addClass('hide');

		// Cuando se agrega una orden de compra en el documento entrada de almacen
		if($('#lista_orden_compra')){
			var valido = 'S';
			$("table#tbl_items_requisicion tbody tr select").each(function(e) {
				if($(this).context.attributes["data-name"].value == 'nro_orden_compra'){
					if($('#lista_orden_compra').val() == $(this).context.attributes["data-value"].value){
						valido = 'N';
					}
				}
			});

			if(valido == 'N'){			
				data = [];
				data['success'] = 0;
				data['msg'] = '<label>La orden de compra seleccionada ya fue elegida.</label>';
				lanzaRespuesta(titulo_msj, data);
				$('#lista_orden_compra').val('').trigger('change');
				$('#loading').addClass('hide');
				return false;
			}
		}else{
			$('#tbl_items_requisicion tbody tr').remove();
		}

		if(!$('#motivo_salida').val()){
			data = [];
			data['success'] = 0;
			data['msg'] = '<label>Seleccione el concepto</label>';
			$('#detalle_transaccion_parte_padre_id').val('').trigger('change');
			$('#lista_orden_compra').val('').trigger('change');
			$('#select_items_requisicion').val('').trigger('change');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo_msj, data);
			return false;
		}

		valido = 'S';
		$('table#tbl_items_requisicion tbody').find("tr").each(function() {
			if(this.id.replace('Fila','')){
				if($('#cantidad_parte'+this.id.replace('Fila','')).val() == 0 || $('#cantidad_'+this.id.replace('Fila','')).val() == 0){
					valido = 'N';
				}
			}
		});

		if(valido == 'N'){
			var msg = '<label>La cantidad digitada en las partes no válida.</label>';
            $('#errordocumento').removeClass('hide');
			$('#errordocumento').html(msg);	
			$('#select_items_requisicion').val('').trigger('change');
			$('#lista_orden_compra').val('').trigger('change');
			$('#loading').addClass('hide');
			return false;
		}

		var lista_orden_compra = $('#lista_orden_compra').val();
		var lista_orden_compra_text = $('#lista_orden_compra option:selected').text();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fdocumento_asociado'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_detalle_transaccion_parte' : $(obj).val(), 'doc_asoc' : $(obj).attr('data-docasoc')}, 
			success: function (data) {
				$('#loading').addClass('hide');
				// console.log('data', data);
				$.each(data.ContenidoTransaccionParte, function( index, value ) {
					// array_parte_marca_buscado = value;
					// console.log('value', value);

					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros/busqueda_partemarca'?>',
						type: 'get',
						async: false, 
						dataType: "json",
						data: {'q': value.referencia_inteligente},
						success: function (resp) {
							array_parte_marca_buscado = resp;

// console.log('resp', array_parte_marca_buscado);

							$.each(resp, function( index, data2 ) {
								// Se hace esta validacion puesto que la consulta trae todas las marcas asociadas a la referencia inteligente
								if(value.identificador == data2.id_parte_marca){
// console.log('array_parte_marca_buscado', value);
									array_parte_marca_buscado[value.identificador]['activo_id'] = value.activo_id;
									array_parte_marca_buscado[value.identificador]['bodega'] = value.bodega;
									array_parte_marca_buscado[value.identificador]['fecha_fin_garantia'] = value.fecha_fin_garantia;
									array_parte_marca_buscado[value.identificador]['cantidad'] = value.cantidad;
									array_parte_marca_buscado[value.identificador]['descuento'] = value.descuento;
									array_parte_marca_buscado[value.identificador]['unidad_medida_garantia'] = value.unidad_medida_garantia;
									array_parte_marca_buscado[value.identificador]['valor_garantia'] = value.valor_garantia;

									array_parte_marca_buscado[value.identificador]['valor_unitario'] = value.precio_unitario_promedio;
									array_parte_marca_buscado[value.identificador]['precio_unitario_promedio_con_iva'] = value.precio_unitario_promedio_con_iva;
									array_parte_marca_buscado[value.identificador]['valor_total_con_iva'] = value.precio_unitario_promedio_con_iva*value.cantidad;

// console.log('array_parte_marca_buscado', array_parte_marca_buscado);

									$('#select_items_requisicion').append('<option value='+data2.id_parte_marca+'>'+data2.nombre+'</option>');
									$('#select_items_requisicion').val(data2.id_parte_marca).trigger('change');
									$('#agregar_data_table').click();

									if(value.cantidad_requerida)
										$('#cantidad_requerida_'+value.identificador).html(value.cantidad_requerida);
									
									if(value.cantidad_cotizada)
										$('#cantidad_cotizada_'+value.identificador).html(value.cantidad_cotizada);

									if(value.cantidad_ordencompra){
										$('#cantidad_ordencompra_'+value.identificador).html(value.cantidad_ordencompra);
									}

									// Asignar orden de compra en la parte asociada en la tabla
									// Cuando se agrega una orden de compra en el documento entrada de almacen
									$('select[data-value='+lista_orden_compra+']').empty();
									$('select[data-value='+lista_orden_compra+']').append($('<option>', {
										value: lista_orden_compra,
										text: lista_orden_compra_text,
									}));
									$('select[data-value='+lista_orden_compra+']').val(lista_orden_compra).trigger('change');
									$('#lista_orden_compra').val('').trigger('change');


									// Cuando el documento asociado tiene una centro de costo
									if(value.id_centro_costo){
										$("select[id='id_centro_costo_"+value.identificador+"']").empty();

										$("select[id='id_centro_costo_"+value.identificador+"']").append($('<option>', {
											value: value.id_centro_costo,
											text: value.centro_costo,
										}));

										array_parte_marca_buscado[value.identificador]['id_centro_costo'] = value.id_centro_costo;
									}

									if(value.cantidad_remision)
										$('#cantidad_remision_'+value.identificador).html(value.cantidad_remision);

									if(value.cantidad_factura)
										$('#cantidad_factura_'+value.identificador).html(value.cantidad_factura);

									if(value.cantidad_entradaalmacen)
										$('#cantidad_entradaalmacen_'+value.identificador).html(value.cantidad_entradaalmacen);

									if(value.cantidad_listasuministro)
										$('#cantidad_listasuministro_'+value.identificador).html(value.cantidad_listasuministro);

									if(value.cantidad_salidaalmacen)
										$('#cantidad_salidaalmacen_'+value.identificador).html(value.cantidad_salidaalmacen);
								}
							});
						}
					});
				});

				// Cuando se agrega una orden de compra en el documento entrada de almacen
				if($(obj).attr('name') == 'lista_orden_compra'){
					data = [];
					data['success'] = 1;
					data['msg'] = '<label>La orden de compra <em>'+lista_orden_compra_text+'</em> fue agregada al documento.</label>';
					lanzaRespuesta(titulo_msj, data, false);
				}
			}
		});
	}

	function completar_datos_proveedor(id){
		$('#nit_proveedor').html(array_data_proveedor[id].nit);
		$('#ciudad_proveedor').html(array_data_proveedor[id].ciudad);
		$('#telefono_proveedor').html(array_data_proveedor[id].telefono);
		$('#direccion_proveedor').html(array_data_proveedor[id].direccion);
	}

/*
	function consultarInventarioParte(campo, id_parte, identificador){
		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fconsultainventarioparte'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_parte' : id_parte, 'id_parte_marca' : identificador}, 
			success: function (data) {
				$('#loading').addClass('hide');
				// console.log('data', data);
				if(data.success == 0){
					$('#errordocumento').html('<label>'+data.msg+'</label>');
					$('#errordocumento').removeClass('hide');
				}else{
					array_cantidad_inventario[campo] = data.valor;
				}
			}
		});
	}

	function validarPartes(nombre_campo){
		var array_partes = [];valido = 'S';
		$('table#tbl_'+nombre_campo).find("tr").each(function() {
			if(this.id.replace('Fila','')){
				if($.inArray($('#select_'+nombre_campo).val(), array_partes)  != -1 || $('#cantidad_parte'+this.id.replace('Fila','')).val() == 0){
					valido = 'N';
				}
				array_partes[array_partes.length] = this.id.replace('Fila','');
			}
		});
		return valido;
	}

	function guardarTransaccion(aprobar){
		$('#errordocumento').addClass('hide');
		$('#errordocumento').html('');

		var valido = 'S';msg = '';campos_obligatorios = '';
        $("#"+$(".tab-pane.active").attr("id")+" .requerido").each(function(){
			if(!$(this).val()){
				msg = '<label>el campo '+$(this).attr('data-title')+' es obligatorio</label>';
				valido = 'N';
			}
        });

		if($('table#tbl_items_requisicion tbody tr').length == 0){
			msg = '<label>Se debe agregar partes a la transacción.</label>';
			valido = 'N';
		}

		$("table#tbl_items_requisicion tbody tr td label").each(function() {
			$(this).removeClass('campoError');
		});

		$("table#tbl_items_requisicion").find(':input').each(function() {
			$(this).removeClass('campoError');
			// if($(this)[0].attributes.type.value == 'text' || $(this)[0].attributes.type.value == 'select'){
			if($(this).prop('tagName') == 'INPUT' || $(this).prop('tagName') == 'input' || $(this).prop('tagName') == 'SELECT' || $(this).prop('tagName') == 'select'){
				if(!$(this).val()){
					valido = 'N';
					msg = '<label>Se debe digitar toda la información de la(s) parte(s)</label>';
				}
			}
		});

		if(valido == 'N'){
            $('#errordocumento').removeClass('hide');
			$('#errordocumento').html(msg);
			return false;
		}

		if(array_documentos[0]['accion']){
			$('#accion').remove();
			$('#formulario').append('<input type = "hidden" id = "id_detalle_transaccion_parte" name = "id_detalle_transaccion_parte" value = "'+array_documentos[0]['id_detalle_transaccion_parte']+'">');
			$('#formulario').append('<input type = "hidden" id = "accion" name = "accion" value = "'+array_documentos[0]['accion']+'">');
			$('#formulario').append('<input type = "hidden" id = "id_orden_trabajo" name = "id_orden_trabajo" value = "'+array_documentos[0]['id_orden_trabajo']+'">');
			$('#formulario').append('<input type = "hidden" id = "proceso" name = "proceso" value = "'+array_documentos[0]['proceso']+'">');
		}

		// Capturar partes cargadas cuando se carga el formulario
		$('#partes_iniciales').val(array_parte_marca_asignadas);

		// Capturar partes solicitadas por el usuario
		var array_data = [];
		$("table#tbl_items_requisicion tbody tr").each(function() {
			array_data[array_data.length] = this.id;
		});
		$('#partes_solicitadas').val(array_data);

		$('#aprobacion').val(aprobar);

		if('<?=$rot_existente?>' == 'S' && aprobar == 1){
			lanzaConfirmacion(titulo_msj, "<label>La orden de trabajo ya tiene un documento <em><?=$nombre_doc?></em> creado.<br><span class = 'text-danger'>¿Desea crear otro?</span></label>", 'guardar_documento()');
		}else{
			guardar_documento();
		}
	}

	function guardar_documento(){
		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fcrear_documento_transaccion'?>',
			type: 'post',
			dataType: "json",
			data: $("#formulario").serialize(), 
			success: function (data) {
				if(data.success == 0){
					$('#errordocumento').html(data.msg);
					$('#errordocumento').removeClass('hide');

					$('#loading').addClass('hide');
					// Marcar cajas con errores
					$.each(data.campos_comparados, function( index, value ) {
						$('#'+value).addClass('campoError');
					});
				}else{
					$('#formato').modal('hide');
					$("#cambioPosicion").modal('hide');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);
				}
			}
		});
	}
*/

	function validarPartes(nombre_campo){
		var array_partes = [];valido = 'S';
		$('table#tbl_'+nombre_campo+' tbody').find("tr").each(function() {
			if(this.id.replace('Fila','')){
				if($.inArray($('#select_'+nombre_campo).val(), array_partes)  != -1 || $('#cantidad_parte'+this.id.replace('Fila','')).val() == 0 || $('#cantidad_'+this.id.replace('Fila','')).val() == 0){
					valido = 'N';
				}
				array_partes[array_partes.length] = this.id.replace('Fila','');
			}
		});

		return valido;
	}

	function validarCantidades(obj){
		$('#cantidad_inventario_'+$(obj).attr('data-idparte')).removeClass('campoSucces').removeClass('campoError');
		$(obj).removeClass('campoSucces').removeClass('campoError');

		if(!$.isNumeric($('#cantidad_inventario_'+$(obj).attr('data-idparte')).html())){
			$('#cantidad_inventario_'+$(obj).attr('data-idparte')).addClass('campoError');
			return false;
		}

		if(!$.isNumeric($(obj).val()) || parseFloat($(obj).val()) <= parseFloat(0)){
			$(obj).addClass('campoError');
			return false;
		}

		if(parseFloat($('#cantidad_inventario_'+$(obj).attr('data-idparte')).html()) < parseFloat($(obj).val())){
			$('#cantidad_inventario_'+$(obj).attr('data-idparte')).addClass('campoError');
			$(obj).addClass('campoError');
			return false;
		}else{
			$('#cantidad_inventario_'+$(obj).attr('data-idparte')).addClass('campoSucces');
			$(obj).addClass('campoSucces');
			return true;
		}
	}

	function consultarInventarioParte(campo, id_parte, identificador){
		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fconsultainventarioparte'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_parte' : id_parte, 'id_parte_marca' : identificador}, 
			success: function (data) {
				$('#loading').addClass('hide');
				console.log('data', data);
				if(data.success == 0){
					$('#errordocumento').html('<label>'+data.msg+'</label>');
					$('#errordocumento').removeClass('hide');
				}else{
					valor = data.valor;
				}
			}
		});
		return valor;
	}

	function BorrarParte(idparte){
		lanzaConfirmacion('<label>Eliminar Item</label>','<label>Realmente desea eliminar éste item</label>', "eliminar_parte('"+idparte+"')");
	}

	function eliminar_parte(idparte){
		$('#Fila'+idparte).remove();
		$('#myModal').modal('hide');
	}

	function eliminar_all_partes(){
		$(".CheckboxItem").each(function (index) { 
		   if($(this).is(':checked')){
			   $('#Fila'+this.id.replace('CheckboxItem-','')).remove();
		   }
		});
		$('#CheckboxAllItem').prop("checked", false);
		$('#myModal').modal('hide');
	}

	// poner dato elegida de la ventana lista ot
	function ponerDato(obj){
		$('#'+id_campo_origen).val(obj.id.replace('chk_',''));
		$("#"+nombre_modal).modal('hide');
	}

	function cerrarOts(modal){
		$("#"+modal).modal('hide');
	}

	function guardarTransaccion(aprobar){
		$('#errordocumento').addClass('hide');
		$('#errordocumento').html('');

		var valido = 'S';msg = '';campos_obligatorios = '';
        $("#"+$(".tab-pane.active").attr("id")+" .requerido").each(function(){

			if(!$(this).val()){
				msg = '<label>El campo '+$(this).attr('data-title')+' es obligatorio</label>';
				valido = 'N';
			}
        });

		if($('table#tbl_items_requisicion tbody tr').length == 0){
			msg = '<label>Se debe agregar partes a la transacción.</label>';
			valido = 'N';
		}

		$("table#tbl_items_requisicion tbody tr td label").each(function() {
			$(this).removeClass('campoError');
		});

		$("table#tbl_items_requisicion").find(':input').each(function() {
			$(this).removeClass('campoError');
			if($(this).prop('tagName') == 'INPUT' || $(this).prop('tagName') == 'input' || $(this).prop('tagName') == 'SELECT' || $(this).prop('tagName') == 'select'){
				if(!$(this).val() && $(this).context.attributes.class.value.indexOf('requerido') >= 0){
					valido = 'N';
					msg = '<label>Se debe digitar toda la información de la(s) parte(s)</label>';
				}
			}
		});

		if(valido == 'N'){
            $('#errordocumento').removeClass('hide');
			$('#errordocumento').html(msg);
			return false;
		}

		if(array_documentos[0]['accion']){
			$('#accion').remove();
			$('#formulario').append('<input type = "hidden" id = "id_detalle_transaccion_parte" name = "id_detalle_transaccion_parte" value = "'+array_documentos[0]['id_detalle_transaccion_parte']+'">');
			$('#formulario').append('<input type = "hidden" id = "accion" name = "accion" value = "'+array_documentos[0]['accion']+'">');
			$('#formulario').append('<input type = "hidden" id = "id_orden_trabajo" name = "id_orden_trabajo" value = "'+array_documentos[0]['id_orden_trabajo']+'">');
			$('#formulario').append('<input type = "hidden" id = "proceso" name = "proceso" value = "'+array_documentos[0]['proceso']+'">');
		}

		// Capturar partes cargadas cuando se carga el formulario
		$('#partes_iniciales').val(array_parte_marca_asignadas);

		// Capturar partes solicitadas por el usuario
		var array_data = [];
		$("table#tbl_items_requisicion tbody tr").each(function() {
			array_data[array_data.length] = this.id;
		});
		$('#partes_solicitadas').val(array_data);

		$('#aprobacion').val(aprobar);

		if('<?=$rot_existente?>' == 'S' && aprobar == 1){
			lanzaConfirmacion(titulo_msj, "<label>La orden de trabajo ya tiene un documento <em><?=$nombre_doc?></em> creado.<br><span class = 'text-danger'>¿Desea crear otro?</span></label>", 'guardar_documento()');
		}else{
			guardar_documento();
		}
	}

	function guardar_documento(){
		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fcrear_documento_transaccion'?>',
			type: 'post',
			dataType: "json",
			data: $("#formulario").serialize(),
			success: function (data) {
				if(data.success == 0){
					$('#errordocumento').html(data.msg);
					$('#errordocumento').removeClass('hide');

					$('#loading').addClass('hide');
					// Marcar cajas con errores
					$.each(data.campos_comparados, function( index, value ) {
						$('#'+value).addClass('campoError');
					});
				}else{
					$('#formato').modal('hide');
					$("#cambioPosicion").modal('hide');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);
				}
			}
		});
	}

	function imprimir(){
		var data = '';
        $.each(array_documentos, function( index, value ) {
        	// console.log(value);
			data+='<center><h4>'+value.nombre_transaccion+'</h4></center>';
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
		
		
		// ventimp.document.write('<link rel="stylesheet" href="https://netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" type="text/css" media="print"/>');
		// ventimp.document.write('<link rel="stylesheet" href="http://www.cornotare.com.co/new/components/com_fss/assets/css/bootstrap/forms.less" type="text/css" media="print"/>');
        
		
		
		ventimp.document.write('<style type="text/css">body{ margin:0px; font-size: <?=Yii::$app->params["tamanio_letra_tabla"]?>}');
		ventimp.document.write('table, th, td{border:1px solid #ddd;border-collapse: collapse;}');
		// ventimp.document.write('@media print {.col-md-1,.col-md-2,.col-md-3,.col-md-4,.col-md-5,.col-md-6,.col-md-7,.col-md-8, .col-md-9,.col-md-10,.col-md-11,.col-md-12 {float: left;}');
		// ventimp.document.write('.form-control {border: 1px solid #000;border-radius: 4px;padding: 6px 12px;min-height: 28px;height: auto !important;}');
		ventimp.document.write('.form-control{text-decoration: underline black;text-transform: uppercase !important;}');
		ventimp.document.write('.titulo, #tbl_items_requisicion {text-transform: uppercase !important;font-weight: bold;}');
		// ventimp.document.write('.col-md-1 {width: 8%;}');
		ventimp.document.write('.col-md-12 {width: 100%;}');
		ventimp.document.write('</style>');
		ventimp.document.write('</head><body>');
		ventimp.document.write(contenido);
		ventimp.document.write('</body></html>');
		ventimp.document.close();
		ventimp.print();
		ventimp.close();
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);