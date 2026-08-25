<?php
	use yii\helpers\Html;
	use kartik\date\DatePicker;
	use kartik\select2\Select2;
	use yii\web\JsExpression;
    // use yii\bootstrap\Modal;

	/* @var $this yii\web\View */
	/* @var $model app\models\Activo */
	// echo '$envio';


// echo "<pre>array_documentos = ";print_r($array_documentos[0]['aprobacion_documento']);  die;
// echo "<pre>array_documentos = ";print_r($array_documentos[0]['id_detalle_transaccion_parte']); // die;
// echo "<pre>";print_r($array_data_proveedor);die; 
// echo "<pre>rot_existente = ";print_r($rot_existente);// die;
// echo "<pre>clase_rot = ";print_r($clase_rot);// die;


// echo "<pre>permisos : ";print_r($permisos);
// echo "<pre>array_documentos = ";print_r($array_documentos[0]['accion']); // die;

// Si WS esta habilitado y se edita el documento no se permite borrar items
$permitir_borrado = 'S';
// if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa']) && $array_documentos[0]['accion'] == 'editar'){
	// $permitir_borrado = 'N';
// }
?>
<!--link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css"-->
<style type="text/css">
	#myTabContent{
		/*chrome*/
		max-height: calc(100vh - 320px);
		/*firefox*/
	    height:calc(100vh - 320px);
	    height:-moz-calc(100vh - 320px);
	    height:-webkit-calc(100vh - 320px);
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
<div class = "col-md-12 col-xs-12">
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
				if(isset($permisos[32]) /*&& isset(Yii::$app->params['consumo_ws_siesa'])*/){
					// Si esta no cumplida
					if($array_documentos[0]['id_estado_documento_transaccion_parte'] != '3'){
						?><a href="javascript:guardarTransaccion(1)" id="aprobar" class="btn btn-success btn-sm" role = "button" data-pjax="0" data-method="post" data-toggle="tooltip" data-html="true" data-placement="bottom" data-original-title="<label>Crear documento sistema financiero</label>"><span class='glyphicon glyphicon-ok'></span> Aprobar</a><?php
					}
					?>&nbsp;<?php
					// Si esta aprobada y no cumplida
					$fuente_ot = ($origen == 'ot' || $origen == 'ot-rrhh')?'0':'1';
					if($fuente_ot == '1'){
						if($array_documentos[0]['aprobacion_documento'] == 1 && $array_documentos[0]['id_estado_documento_transaccion_parte'] != '3'){
							?><a href="javascript:desaprobarTransaccion(2, '<?=$array_documentos[0]['id_detalle_transaccion_parte']?>')" id="desaprobar" class="btn btn-danger btn-sm" role = "button" data-pjax="0" data-method="post" data-toggle="tooltip" data-html="true" data-placement="bottom" data-original-title="<label>Crear documento sistema financiero</label>"><span class='glyphicon glyphicon-ok'></span> Desaprobar</a><?php
						}
					}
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
			$nombre_doc = $value['nombre_transaccion'];
			?>
				<li role="presentation" class="<?=$class?>"><a href="#tab<?=$value['id_tipo_transaccion']?>" id="tab<?=$value['id_tipo_transaccion']?>-tab" role="tab" data-toggle="tab" aria-controls="tab<?=$value['id_tipo_transaccion']?>" aria-expanded="true"><b><u><?=$nombre_doc?></u></b></a></li> 		    
			<?php
			$id_tipo_transaccion = $value['id_tipo_transaccion'];
		}
	?>
	</ul>
	<form method="post" id="formulario">
		<div class="tab-content text-left" id="myTabContent">
			<input type="hidden" name="id_tipo_transaccion" value="<?=$value['id_tipo_transaccion']?>">
			<input type="hidden" name="partes_iniciales" id="partes_iniciales">
			<input type="hidden" name="partes_solicitadas" id="partes_solicitadas">
			<input type="hidden" name="aprobacion" id="aprobacion">
			<input type="hidden" name="clase_rot" id="clase_rot" value="<?=$clase_rot?>">
			<input type="hidden" name="origen" id="origen" value="<?=$origen?>">
			<?php
				$array_tipo_select = [];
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

										$startDate = 'now';
										if($campo['min_fecha_fin']){
											$startDate = $campo['min_fecha_fin'];
										}

										$endDate = 'now';
										if($campo['max_fecha_fin']){
											$endDate = $campo['max_fecha_fin'];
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
													// echo Html::textInput($campo['nombre_campo'], $campo['valor_campo'], ['id' => $key, 'class' => "form-control validacion_field"]);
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
															'startDate' => $startDate,
															'endDate' => $endDate,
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

														if($campo['ajax']){
															echo Select2::widget([
																'name' => $campo['nombre_campo'],
																'id' => $campo['nombre_campo'],
																'data' => $array,
																'value' => $campo['valor_campo'],
																'language' => 'es',
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'data-id' => $campo['nombre_campo'],
																	'data-title' => $campo['texto_campo'],
																	'class' => "form-control validacion_field $requerido",
																	'data-docasoc' => $documento_asociado,
																],
																'pluginOptions' => [
																	'allowClear' => true,
																	'dropdownParent' => new \yii\web\JsExpression("$('#myTabContent').closest('div')"),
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

															$array_data_select[$campo['nombre_campo']] = ['tipo' => 'selectListaAjax','data' => $array,'url' => $campo['ajax']];	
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
																'pluginOptions' => [
																	'allowClear' => true,
																	'dropdownParent' => new \yii\web\JsExpression("$('#myTabContent').closest('div')")
																],
																'pluginEvents' => [
																   "select2:select" => "function(e) {
																		if(this.id == 'proveedor_id'){
																			completar_datos_proveedor(this.value)
																		}

																		if(this.id == 'detalle_transaccion_parte_padre_id'){
																			completar_datos_doc_asociado(this);
																		}
																	}",
																   "select2:unselect" => "function() {
																		$(this).val('').trigger('change');
																		$('#select_items_transacción').val(null).trigger('change');
																	}",
																	"select2:opening" => "function() {
																		$('#formato').removeAttr('tabindex', '-1');
																	}",
																	"select2:close" => "function() {
																		$('#formato').removeAttr('tabindex', '-1');
																	}",
																]
															]);

															$array_data_select[$campo['nombre_campo']] = ['tipo' => 'selectLista','data' => $array,'url' => $campo['ajax']];															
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
													echo Html::label($campo['valor_campo'], $campo['nombre_campo'], ['id' => $campo['nombre_campo'], 'name' => $campo['nombre_campo'], 'class' => "form-control validacion_field $requerido", "style" => "background: #F2F2F2"]);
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
																		echo '<label><button type = "button" id = "borrar_parte" class ="btn btn-danger btn-xs">Borrar marcadas</button></label>';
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

													<div class="col-md-12 col-xs-12 text-center" style="overflow-x:auto;width: 100%">
														<center>
														<table id = "tbl_<?=$campo['nombre_campo']?>" class = 'table table-bordered table-striped tabla-items' style = "width: auto;min-width: <?=$campo['width_table']?>">
															<thead>
																<tr>
																	<?php foreach($campo['titulos_columnas'] AS $titulo){ ?>
																		<th class = "text-center"><label><?=$titulo?></label></th>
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
																								<label class = "<?=$campo['columnas']['cols'][$id_campo]['class']?>">
																								<?php
																									if(isset($campo['columnas']['cols'][$id_campo]['opciones'][$datacampo]['texto_opcion'])){
																										echo $campo['columnas']['cols'][$id_campo]['opciones'][$datacampo]['texto_opcion'];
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
																								?>
																								</label>
																							</th>
																						<?php
																					}else{
																						?>
																							<th style = "width: max-content; text-align:<?=$campo['columnas']['cols'][$id_campo]['text_align']?>">
																								<label class = "<?=$campo['columnas']['cols'][$id_campo]['class']?>" style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>"><?=$datacampo?></label>
																							</th>
																						<?php
																					}	
																				}
																			}
																			// Se pone celda de opciones
																			?><th style = "width: max-content"></th><?php
																			?></tr><?php
																		}
																	}else{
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

																					$readOnly = '';
																					if($campo['columnas']['cols'][$id_campo]['readonly']){
																						$readOnly = 'readonly';
																					}

																					if($id_campo == 'id_parte_marca'){
																						?>
																							<td style="display:none; width:1px">
																								<input type="hidden" id="identificador_<?=$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>" name="identificador_<?=$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>" value="<?=$data['id_parte_marca']?>" class="form-control ">
																							</td>
																						<?php
																					}

																					if($campo['columnas']['cols'][$id_campo]['type'] != 'hidden'){
																						if($campo['columnas']['cols'][$id_campo]['type'] == 'label'){
																							?>
																								<td style = "width: max-content <?=$campo['columnas']['cols'][$id_campo]['class']?>">
																									<label id="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca']?>" class = "<?=$campo['columnas']['cols'][$id_campo]['class']?>" style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>"><?=$datacampo?></label>
																								</td>
																							<?php
																						}
																						if($campo['columnas']['cols'][$id_campo]['type'] == 'text'){
																								?>
																								<td style = "width: max-content" class = "text-center">
																									<input type="text" <?=$readOnly?> id="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca']?>" class="form-control validacion_field text-center <?=$campo['columnas']['cols'][$id_campo]['class']?> <?=$class_cantidad?>" name="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca']?>" value="<?=(is_numeric($datacampo)?number_format($datacampo):$datacampo)?>" style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>">
																								</td>
																							<?php
																						}

																						if($campo['columnas']['cols'][$id_campo]['type'] == 'number'){
																							$funcion = '';
																							if($campo['columnas']['cols'][$id_campo]['id_campo_data'] == 'cantidad'){
																								$funcion = 'validarCantidades(this)';
																							}

																							?>
																								<td style = "width: max-content" class = "text-center">
																									<input type="text" <?=$readOnly?> id="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>" data-idparte='<?=$data['id_parte_marca']?>' class="form-control validacion_field text-center <?=$campo['columnas']['cols'][$id_campo]['class']?> <?=$class_cantidad?>" name="<?=$campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'].(isset($data['id_tarea'])?('-'.$data['id_tarea']):'')?>" value="<?=number_format($datacampo)?>" style = "width: <?=$campo['columnas']['cols'][$id_campo]['width']?>" onkeyup='formato_numero(this); <?=$funcion?>;' onchange='formato_numero(this); <?=$funcion?>;'>
																								</td>
																							<?php
																						}

																						if($campo['columnas']['cols'][$id_campo]['type'] == 'date'){
																							?>
																								<th style = "width: max-content" class = "text-center">
																									<?=DatePicker::widget([
																										'id' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'],
																										'name' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'], 
																										'value' => $datacampo,
																										'removeButton' => false,
																										'options' => [
																											'placeholder' => 'Seleccione...', 
																											'class' => "form-control validacion_field text-center ".$campo['columnas']['cols'][$id_campo]['class']." ".$class_cantidad, 
																											'title' => $campo['texto_campo'],
																											'data-title' => $campo['texto_campo'],
																											'style' => "width: ".$campo['columnas']['cols'][$id_campo]['width'],
																											'readonly' => $readOnly?true:false,
																										],
																										'pluginOptions' => [
																											'format' => 'yyyy-mm-dd',
																											'todayHighlight' => true,
																											'startDate' => $startDate,
																											'autoclose' => true,
																										]
																									]);
																									?>
																								</th>
																							<?php
																						}

																						if($campo['columnas']['cols'][$id_campo]['type'] == 'select'){
																							?>
																								<th style = "width: max-content">
																									<?php
																										$array3 = [];
																										foreach ($campo['columnas']['cols'][$id_campo]['opciones'] AS $keyopcion => $valueopcion) {
																											// echo "<br/>".$keyopcion;
																											// echo "<pre>";print_r($valueopcion);
																											if(is_array($valueopcion)){
																												if($id_campo == 'bodega'){
																													$array3[$keyopcion] = $valueopcion['nombre'];
																												}else{
																													$array3[$valueopcion['value_opcion']] = $valueopcion['texto_opcion'];
																												}
																											}else{
																												$array3[$keyopcion] = $valueopcion;
																											}
																										}
																										// echo "<pre>"; print_r($array3);die;

																										echo Select2::widget([
																											'id' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'],
																											'name' => $campo['columnas']['cols'][$id_campo]['id_campo_data'].'_'.$data['id_parte_marca'],
																											'data' => $array3,
																											'language' => 'es',
																											'size' => Select2::SMALL,
																											// 'value' => $campo['valor_campo'],
																											'value' => $datacampo,
																											'options' => [
																												'placeholder' => 'Seleccione ...',
																												'data-id' => $campo['nombre_campo'],
																												'data-title' => $campo['texto_campo'],
																												'data-value' => $datacampo,
																												'class' => "form-control validacion_field selectCamposTabla $requerido ".$campo['columnas']['cols'][$id_campo]['class'],
																											],
																											'pluginOptions' => [
																												'allowClear' => true,
																												'dropdownParent' => new \yii\web\JsExpression("$('#myTabContent').closest('div')")
																											],
																											'pluginEvents' => [
																											   "select2:select" => "function(e) {
																													if(this.id == 'proveedor_id'){
																														completar_datos_proveedor(this.value)
																													}

																													if(this.id == 'detalle_transaccion_parte_padre_id'){
																														completar_datos_doc_asociado(this);
																													}
																												}",
																											   "select2:unselect" => "function() {
																													$(this).val('').trigger('change');
																												}",
																												"select2:opening" => "function() {
																													$('#formato').removeAttr('tabindex', '-1');
																												}",
																												"select2:open" => "function() {
																													// console.log('open');
																													$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
																												}",
																												"select2:close" => "function() {
																													$('#formato').removeAttr('tabindex', '-1');
																												}",
																											]
																										]);
																									?>
																								</th>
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
														</center>
													</div>

													<?php
														if($campo['accion'] != 'ver' && $campo['accion'] != 'creacion'){
															echo '<div class="row"><hr/></div>';
															echo '<div class="row">';
																echo '<div class="col-md-11 col-xs-12 text-left">';
																	echo Select2::widget([
																		'id' => 'select_'.$campo['nombre_campo'],
																		'name' => 'select_'.$campo['nombre_campo'],
																		'language' => 'es',
																		'options' => [
																			'placeholder' => 'Seleccione parte ...',
																			'data-id' => 'select_'.$campo['nombre_campo'],
																		],
																		'pluginOptions' => [
																			'allowClear' => true,
																			'dropdownParent' => new \yii\web\JsExpression("$('#myTabContent').closest('div')"),
																			'minimumInputLength' => 3,
																			'ajax' => [
																				'url' => Yii::$app->request->baseUrl.'/index.php?r='.$campo['ajax'],
																				'dataType' => 'json',
																				'delay' => 350,
																				'data' => new JsExpression('function(params) {
																					let id_bodega_origen = null
																					// id_translado = 13
																					// Si se elije el documento translado la busqueda de partes se condiciona a la bodega origen
																					if(id_tipo_transaccion == 13){
																						if(!$("#bodega_origen_id").val()){
																							data = [];
																							data["success"] = 0;
																							data["msg"] = "<label>Seleccione primero la bodega origen.</label>";
																							lanzaRespuesta(titulo_msj, data);
																							return false;
																						}else{
																							id_bodega_origen = $("#bodega_origen_id").val();
																						}
																					}
																					return {q:params.term, page: params.page, bodega_origen_id: id_bodega_origen}; 
																				}'),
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

																// Si se elije el documento translado la busqueda de partes se condiciona a la bodega origen
																if($id_tipo_transaccion == 13){
																	echo '<div class="col-md-12 col-xs-12 text-left"><h5><span class="label label-info">Las partes encontradas pertenecen a las bodega origen seleccionada</span></h5></div>';
																}

															echo '</div>';

															$array_data_select['select_'.$campo['nombre_campo']] = ['tipo' => 'selectListaAjax', 'data' => [], 'url' => $campo['ajax']];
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
									        	echo '<div id="div_campo_'.$key.'" name="'.$campo['nombre_campo'].'" class="col-md-'.$campo['cell_bootstrap_campo'].' col-xs-12">';
									        	echo '</div>';
									        break;
									        default:
									            echo '<div class="col-md-'.$campo['cell_bootstrap_campo'].' alert alert-danger">';
													echo "<b>ERROR</b> al crear el campo <em><b>".$campo['texto_campo']. '</b></em>. Por favor comuniquese con el administrador del sistema';
									            echo '</div>';
									        break;
									 	}

						                if(isset($campo['salto_campo']) && $campo['salto_campo']  == 'S'){
						                    echo '<div id="div_salto_campo_'.$key.'" class="col-md-12  col-xs-12 clearfix"><hr/></div>';
						                    $cant_celdas = 0;
						                }

						                if($cant_celdas == 12 && $campo['salto_campo']  != 'S'){
						                	$cant_celdas = 0;
						                	for($s=0;$s<6;$s++){
							                	echo '<div class="col-md-12  col-xs-12 clearfix"></div>';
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
	var id_tipo_transaccion = <?=$id_tipo_transaccion?>;
	var array_documentos = <?php echo json_encode($array_documentos, JSON_FORCE_OBJECT)?>;
	var array_data_proveedor = <?php echo json_encode($array_data_proveedor, JSON_FORCE_OBJECT)?>;
	var array_prioridad = <?php echo json_encode($array_prioridad, JSON_FORCE_OBJECT)?>;
	var array_data_select = <?php echo json_encode($array_data_select, JSON_FORCE_OBJECT)?>;
	// var data_columnas_table = <?php echo json_encode($data_columnas_table, JSON_FORCE_OBJECT)?>;
	var nombre_modal;
	var id_campo_origen;
	var data_inventario;
	var data_inventario_bodega_lote;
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

		// Si se elige prioridad se calcula la fecha requerida
		$('#prioridad_id').change(function () {
			var nuevaFecha = sumarDias(hoy(), array_prioridad[this.value].plazo);
			$('input[name=fecha_requerido]').val(nuevaFecha);
			$('input[name=fecha_requerido]').parent().kvDatepicker('setStartDate', nuevaFecha);
		});

		$('#motivo_salida').change(function () {
			$('#loading').removeClass('hide');
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fconsultainformacionconceptotransaccion'?>',
				type: 'post',
				dataType: "json",
				async: false,
				data: {'id_concepto_transaccion' : this.value}, 
				success: function (data) {
					console.log(data);
					$('#loading').addClass('hide');
			
					$('div[name="bodegas"]').html('');

					var cad_bodega_salida = '';
					if(data.salida){
						var cadena_select = '';
						$.each(data.salida, function( index_select, value_select ) {
							cadena_select+='<option value='+index_select+'>'+value_select+'</option>';
						});

						cad_bodega_salida+= "<label>Bodega salida</label><br/><select id = 'bodega_origen_id' name = 'bodega_origen_id' data-name = 'bodega_origen_id' class = 'form-control selectCamposBodega' style='font-size:<?=(Yii::$app->params['tamanio_letra_tabla'] + '0.2em')?>em !important;text-transform:<?=Yii::$app->params['tipo_letra']?> !important;'>"+cadena_select+"</select>";
					}

					var cad_bodega_entrada = '';
					if(data.entrada){
						var cadena_select = '';
						$.each(data.entrada, function( index_select, value_select ) {
							cadena_select+='<option value='+index_select+'>'+value_select+'</option>';
						});

						cad_bodega_entrada+= "<label>Bodega entrada</label><br/><select id = 'bodega_destino_id' name = 'bodega_destino_id' data-name = 'bodega_destino_id' class = 'form-control selectCamposBodega' style='font-size:<?=(Yii::$app->params['tamanio_letra_tabla'] + '0.2em')?>em !important;text-transform:<?=Yii::$app->params['tipo_letra']?> !important;'>"+cadena_select+"</select>";
					}

					$('div[name="bodegas"]').html("<br/><div class='row'><div class='col-md-6 col-xs-12'>"+cad_bodega_salida+"</div><div class='col-md-6 col-xs-12'>"+cad_bodega_entrada+"</div><div>");

					setTimeout(function () {
						$('.selectCamposBodega').select2({
							// dropdownParent: $('#formato'), // Esto asegura que el dropdown se renderice dentro del modal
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
							// console.log('opening')
							$('#formato').removeAttr('tabindex', '-1');
						}).on('select2:open', function() {
							// console.log('open')
							$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
						})
						.next('.select2-container').addClass('select2-container--small'); // Agrega la clase personalizada

						$('.datepickerCamposTabla').datepicker({
							format: 'yyyy-mm-dd',
							autoclose: true,
							todayHighlight: true,
							startDate: hoy(),
						});

						totalizarTabla();
					}, 20); // Se da un pequeño retraso para asegurarse de que los elementos existen en el DOM
				}
			});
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

							if(id_tipo_transaccion == '<?=Yii::$app->params['id_tipo_transaccion_translado']?>'){
								if(value2.lote){
									const id_parte_marca = value2.identificador;
									cargarLotesTranslado(value2.identificador, value2.lote);
								}
							}

							// Guardar partes asociadas incialmente
							array_parte_marca_asignadas[array_parte_marca_asignadas.length] = 'Fila'+value2.identificador;
						});
					}
				}
			});
		}
	});

	// 1. Primero declara el evento
	// Antes de registrar el evento, eliminas cualquier anterior. Evitar duplicados usando .off() antes de .on()
	$(document).off('change', '.selectCamposTabla').on('change', '.selectCamposTabla', function () {
		$('#loading').removeClass('hide');
		const campo = $(this).attr('id');
		const data_value = $(this).context.attributes["data-value"]?$(this).context.attributes["data-value"].value:null;
		const valorSeleccionado = $(this).val(); // obtiene el valor del option seleccionado
		const textoSeleccionado = $(this).find('option:selected').text(); // obtiene el texto visible del option
		
		// console.log("this:", $(this));	
		// console.log("campo:", campo);
		// console.log("Valor:", valorSeleccionado);
		// console.log("Texto:", textoSeleccionado);
		// console.log("=======================================================>>>>>>");

		setTimeout(function () {
			if(campo.includes("bodega_")){
				// console.log("=======================================================");
				// console.log("bodega_");
				const id_parte_marca = campo.replace('bodega_','');
				consultarInventarioParte(campo, id_parte = null, id_parte_marca);
				// console.log("Valor:", valorSeleccionado);
				// console.log('data_inventario ',data_inventario);
				var cant_total_invent = 0;
				$.each(data_inventario, function( index, value ) {
					if(valorSeleccionado){
						if(valorSeleccionado && valorSeleccionado == value.cod_bodega){
							cant_total_invent+=parseFloat(value.f_cant_disponible);
						}
					}else{
						cant_total_invent+=parseFloat(value.f_cant_disponible);
					}
				});

				$('#cantidad_inventario_'+id_parte_marca).html(cant_total_invent);

				// Si hay bodega seleccionada se busca inventario por lote
				if(valorSeleccionado){
					// console.log("1.lote_");
					$('#lote_'+id_parte_marca).empty();
					cargarLotesBodega($('#bodega_'+id_parte_marca).val(), id_parte_marca);

					// console.log('1.data_inventario_bodega_lote ',data_inventario_bodega_lote);
					// console.log('1.data_inventario_bodega_lote Cantidad de lotes length ',data_inventario_bodega_lote.length);

					let seleccionado = valorSeleccionado?valorSeleccionado:data_value;
					// Si solo existe un lote lo pone por defecto
					if(data_inventario_bodega_lote.length == 1){
						seleccionado = data_inventario_bodega_lote[0]['f_lote'];
					}

					$('#lote_' + id_parte_marca).empty().append($('<option>', {
						value: '',
						text: 'Seleccione un lote...'
					}));
					$.each(data_inventario_bodega_lote, function( index, value ) {
						// console.log('selected: ', "'"+value.f_lote+"'", " == ", "'"+seleccionado+"'");
						$('#lote_'+id_parte_marca).append($('<option>', {
							value: value.f_lote,
							text: 'Lote: '+value.f_lote+' Cant Existencia: '+value.f_cant_existencia,
							selected: value.f_lote == seleccionado,
						}));

						// Se carga el valor unitario de la parte teniendo encuenta su lote
						$('#precio_unitario_promedio_'+id_parte_marca).html(value.f_costo_prom_uni);
						$('#precio_unitario_promedio_con_iva_'+id_parte_marca).html(value.f_costo_prom_uni);
					});
				}else{
					$('#lote_' + id_parte_marca).empty().append($('<option>', {
						value: '',
						text: 'Seleccione un lote...'
					}));
				}
			}

			if(campo.includes("lote_")){
				// console.log("=======================================================");
				// console.log("2.lote_ ")
				const id_parte_marca = campo.replace('lote_','');
				// console.log('bodega: ', id_parte_marca, $('#bodega_'+id_parte_marca).val());

				if($('#bodega_'+id_parte_marca).val()){
					cargarLotesBodega($('#bodega_'+id_parte_marca).val(), id_parte_marca);

					// console.log('2.data_inventario_bodega_lote ',data_inventario_bodega_lote);
					// console.log("2.lote_ valorSeleccionado ",valorSeleccionado?valorSeleccionado:data_value);
					var cant_total_invent = 0;
					$('#lote_'+id_parte_marca).empty();
					$.each(data_inventario_bodega_lote, function( index, value ) {
						$('#lote_'+id_parte_marca).append($('<option>', {
							value: value.f_lote,
							text: 'Lote: '+value.f_lote+' Cant Existencia: '+value.f_cant_existencia,
							selected: value.f_lote == valorSeleccionado?valorSeleccionado:data_value
						}));
						if(value.f_lote == valorSeleccionado?valorSeleccionado:data_value){
							cant_total_invent+=parseFloat(value.f_cant_disponible);

							// Se carga el valor unitario de la parte teniendo encuenta su lote
							$('#precio_unitario_promedio_'+id_parte_marca).html(value.f_costo_prom_uni);
							$('#precio_unitario_promedio_con_iva_'+id_parte_marca).html(value.f_costo_prom_uni);
						}
					});

					// Se calcula el valor de la parte teniendo encuenta su lote
					$('#cantidad_inventario_'+id_parte_marca).html(cant_total_invent);
					$('#lote_'+id_parte_marca+' .select2-selection__clear').hide();
				}
			}

			$('#loading').addClass('hide');
		}, 1);
	});

	// 2. Luego dispara el cambio sobre los select ya existentes
	$(document).ready(function () {
		$('.selectCamposTabla').trigger('change');
		totalizarTabla();
	});

	function totalizarTabla(){
		if(id_tipo_transaccion == '<?=Yii::$app->params['id_tipo_transaccion_requisicion_parte_ot']?>'){
			// Inicializar totales
			let totalInventario = 0;
			let totalSolicitada = 0;
			let totalRequerida = 0;

			// Recorrer todas las filas del cuerpo de la tabla
			$('#tbl_items_requisicion tbody tr').each(function () {
				// Extraer valores por sus IDs únicos
				const inventario = parseFloat($(this).find('label[id^="cantidad_inventario_"]').text().replace(',', '')) || 0;
				const solicitada = parseFloat($(this).find('label[id^="cantidad_solicitada_"]').text().replace(',', '')) || 0;
				const requerida = parseFloat($(this).find('input[id^="cantidad_"]').val().replace(',', '')) || 0;

				// Sumar valores
				totalInventario += inventario;
				totalSolicitada += solicitada;
				totalRequerida += requerida;
			});

			// Eliminar tfoot anterior si existe
			$('#tbl_items_requisicion tfoot').remove();

			// Crear nueva fila de totales en tfoot
			let tfootHtml = '<tfoot>';
			tfootHtml+= '<tr>';
			tfootHtml+= '<th colspan="6" class="text-right">Totales:</th>';
			tfootHtml+= '<th class="text-center">'+totalInventario.toLocaleString()+'</th>';
			tfootHtml+= '<th class="text-center">'+totalSolicitada.toLocaleString()+'</th>';
			tfootHtml+= '<th class="text-center">'+totalRequerida.toLocaleString()+'</th>';
			tfootHtml+= '<th colspan="3"></th>';
			tfootHtml+= '</tr>';
			tfootHtml+= '</tfoot>';

			// Agregar tfoot al final de la tabla
			$('#tbl_items_requisicion').append(tfootHtml);
		}
	}

	function agregarCamposTabla(nombre_campo, columnas){
		data_select = array_parte_marca_buscado;
		// console.log('data_select', array_parte_marca_buscado);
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

		// Obtener columnas de la tabla
		var cadena_data = "";array_fecha = [];array_select = [];var cadena_attr_fila = '';
		$.each(jQuery.parseJSON(columnas).cols, function( index, value ) {
			var valor = data_select[$('#select_'+nombre_campo).val()][value.id_campo_data]?data_select[$('#select_'+nombre_campo).val()][value.id_campo_data]:'';

			// Si valor es numero se agrega separadores
			if($.isNumeric(valor)){
				valor = valor.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1,');
				valor = valor.split('').reverse().join('').replace(/^[\,]/,'');
			}

			var requerido = '';
			if(value.id_campo_data == 'fecha_caducidad' && data_select[$('#select_'+nombre_campo).val()]['caducidad'] == 1){
				requerido = 'requerido';
			}
			if(value.obligatorio_campo == 1){
				requerido = 'requerido';
			}

			// Si el campo es valor inventario se consulta el inventario
			if(value.id_campo_data == 'cantidad_inventario'){
				var campo = value.id_campo_data+'_'+$('#select_'+nombre_campo).val();
				valor = consultarInventarioParte(campo, data_select[$('#select_'+nombre_campo).val()].id_parte, $('#select_'+nombre_campo).val());
			}

			if(value.type == 'label'){
				cadena_data+= "<td style = 'min-width:"+value.width+"; width:"+value.width+"; text-align:"+value.text_align+"'><label id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' class = '"+value.class+"'>"+valor+"</label></td>";
			}
			if(value.type == 'hidden'){
				cadena_data+= "<td style = 'display:none; min-width:"+value.width+"; width:"+value.width+"'><input type = 'hidden' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' class = 'form-control "+requerido+"'></td>";
			}
			if(value.type == 'text'){
				cadena_data+= "<td style = 'min-width:"+value.width+"; width:"+value.width+"'><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' class = 'form-control "+requerido+" "+value.class+"'></td>";
			}
			if(value.type == 'number'){
				var funcion = '';
				if(value.id_campo_data == 'cantidad' || value.id_campo_data == 'precio_unitario'){
					funcion = 'validarCantidades(this)';
				}
				cadena_data+= "<td style = 'min-width:"+value.width+"; width:"+value.width+"'><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' data-idparte='"+$('#select_'+nombre_campo).val()+"' class = 'form-control text-center "+requerido+" "+value.class+"' onkeyup='formato_numero(this);"+funcion+";' onchange='formato_numero(this);"+funcion+";'></td>";
			}
			if(value.type == 'date'){
				cadena_data+= "<td style = 'min-width:"+value.width+"; width:"+value.width+"'><div id='"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"-kvdate' class='input-group date'><span class='input-group-addon kv-date-calendar' title='Seleccionar fecha'><i class='glyphicon glyphicon-calendar'></i></span><input type = 'text' id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' value = '"+valor+"' class = 'form-control datepickerCamposTabla text-center "+requerido+"'></div></td>";

				array_fecha[array_fecha.length] = value.id_campo_data+'_'+$('#select_'+nombre_campo).val();
			}
			if(value.type == 'select'){
				var cadena_select = '';
				if(value.opciones){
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
				}

				cadena_data+= "<td style = 'min-width:"+value.width+"; width:"+value.width+"'><select id = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' name = '"+value.id_campo_data+'_'+$('#select_'+nombre_campo).val()+"' data-name = '"+(value.data_name?value.data_name:'')+"' class = 'form-control selectCamposTabla "+requerido+" "+value.class+"' style='font-size:<?=(Yii::$app->params['tamanio_letra_tabla'] + '0.2em')?>em !important;text-transform:<?=Yii::$app->params['tipo_letra']?> !important;'>"+cadena_select+"</select></td>";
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

		// Borrar las listas de la parte agregada
		$('#tbl_items_requisicion tbody tr#Fila'+$('#select_'+nombre_campo).val()+" td select").each(function () {
			$(this).val(null).trigger('change');
		});

		// Si es documento translado, se carga los lotes que corresponde a la parte seleccionada en la bodega origen

		// Si es documento translado, se carga los lotes que corresponde a la parte seleccionada en la bodega origen
		if(id_tipo_transaccion == '<?=Yii::$app->params['id_tipo_transaccion_translado']?>'){
			if($('#lote_'+$('#select_'+nombre_campo).val()).length > 0){
				const id_parte_marca = $('#identificador_'+$('#select_'+nombre_campo).val()).val().replace(/,/g, '');
				cargarLotesTranslado(id_parte_marca, null);
			}
		}

		$('#select_'+nombre_campo).val('').trigger('change');
		$('#select_'+nombre_campo).get(0).focus();

		setTimeout(function () {
			$('.selectCamposTabla').select2({
				// dropdownParent: $('#formato'), // Esto asegura que el dropdown se renderice dentro del modal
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
				// console.log('opening')
				$('#formato').removeAttr('tabindex', '-1');
			}).on('select2:open', function() {
				// console.log('open')
				$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
			})
			.next('.select2-container').addClass('select2-container--small'); // Agrega la clase personalizada

			$('.datepickerCamposTabla').datepicker({
				format: 'yyyy-mm-dd',
				autoclose: true,
				todayHighlight: true,
				startDate: hoy(),
			});

			totalizarTabla();
		}, 20); // Se da un pequeño retraso para asegurarse de que los elementos existen en el DOM
	}

	function completar_datos_doc_asociado(obj){
		$('#loading').removeClass('hide');
		$('#tbl_items_requisicion tbody tr').remove();

		setTimeout(function () {
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fdocumento_asociado'?>',
				type: 'post',
				dataType: "json",
				async: false,
				data: {'id_detalle_transaccion_parte' : $(obj).val(), 'doc_asoc' : $(obj).attr('data-docasoc')}, 
				success: function (data) {
					$('#loading').addClass('hide');

					$.each(data.ContenidoTransaccionParte, function( index, value ) {
						// console.log('value', value);
						array_parte_marca_buscado[value.identificador] = value;
						$('#select_items_requisicion').find('option').remove().end();
						$('#select_items_requisicion').append(new Option(value.nombre+' - '+value.referencia_inteligente+' - '+value.marca+' - '+value.extension, value.identificador));
						$('#select_items_requisicion').val(value.identificador).trigger('change');
						$('#agregar_data_table').click();

						if(value.cantidad_requerida)
							$('#cantidad_requerida_'+value.identificador).html(value.cantidad_requerida);

						if(value.cantidad_cotizada)
							$('#cantidad_cotizada_'+value.identificador).html(value.cantidad_cotizada);

						if(value.cantidad_ordencompra)
							$('#cantidad_ordencompra_'+value.identificador).html(value.cantidad_ordencompra);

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
					});
					$('#select_items_requisicion').val(null).trigger('change');
				}
			});
		}, 20);
	}

	function completar_datos_proveedor(id){
		$('#nit_proveedor').html(array_data_proveedor[id].nit);
		$('#ciudad_proveedor').html(array_data_proveedor[id].ciudad);
		$('#telefono_proveedor').html(array_data_proveedor[id].telefono);
		$('#direccion_proveedor').html(array_data_proveedor[id].direccion);
	}

	function cargarLotesTranslado(id_parte_marca, seleccionado){
		// const data_value = $('#lote_'+id_parte_marca).context.attributes["data-value"]?$('#lote_'+id_parte_marca).context.attributes["data-value"].value:null;
		// const seleccionado = $('#lote_'+id_parte_marca).val()?$('#lote_'+id_parte_marca).val():data_value;
		$('#loading').removeClass('hide');
		var seleccionado = $('#lote_'+id_parte_marca).val();

		cargarLotesBodega($('#bodega_origen_id').val(), id_parte_marca);
		// console.log('data_inventario_bodega_lote ',data_inventario_bodega_lote);
		// console.log('data_inventario_bodega_lote Cantidad de lotes length ',data_inventario_bodega_lote.length);

		// Si solo existe un lote lo pone por defecto
		if(data_inventario_bodega_lote.length == 1){
			seleccionado = data_inventario_bodega_lote[0]['f_lote'];
		}

		$('#lote_' + id_parte_marca).empty().append($('<option>', {
			value: '',
			text: 'Seleccione un lote...'
		}));
		$.each(data_inventario_bodega_lote, function( index, value ) {
			// console.log('selected: ', "'"+value.f_lote+"'", " == ", "'"+seleccionado+"'");
			$('#lote_'+id_parte_marca).append($('<option>', {
				value: value.f_lote,
				text: 'Lote: '+value.f_lote+' Cant Existencia: '+value.f_cant_existencia,
				selected: value.f_lote == seleccionado,
			}));
		});
		$('#lote_'+id_parte_marca+' .select2-selection__clear').hide();
		$('#loading').addClass('hide');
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

	function completar_datos_proveedor(id){
		$('#nit_proveedor').html(array_data_proveedor[id].nit);
		$('#ciudad_proveedor').html(array_data_proveedor[id].ciudad);
		$('#telefono_proveedor').html(array_data_proveedor[id].telefono);
		$('#direccion_proveedor').html(array_data_proveedor[id].direccion);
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
		$('table#tbl_'+nombre_campo).find("tr").each(function() {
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
		var precio_unitario_promedio = 0;
		// if($('#precio_unitario_promedio_'+$(obj).attr('data-idparte')).length > 0){
			// const precio_unitario_promedio = $('#precio_unitario_promedio_'+$(obj).attr('data-idparte')).html().replace(/,/g, ''); // Quitar comas;
		// }

		if($('#precio_unitario_'+$(obj).attr('data-idparte')).length > 0){
			precio_unitario_promedio = $('#precio_unitario_'+$(obj).attr('data-idparte')).val().replace(/,/g, ''); // Quitar comas;
		}

		// Se recalcula el valor total de las partes seleccionadas
		if($('#valor_total_con_iva_'+$(obj).attr('data-idparte')).length > 0){
			$('#valor_total_con_iva_'+$(obj).attr('data-idparte')).val(
				parseFloat(precio_unitario_promedio) * parseFloat($('#cantidad_'+$(obj).attr('data-idparte')).val().replace(/,/g, ''))
			)
		}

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
			totalizarTabla()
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
				// console.log('consultarInventarioParte data', data);
				if(data.success == 0){
					$('#errordocumento').html('<label>'+data.msg+'</label>');
					$('#errordocumento').removeClass('hide');
				}else{
					data_inventario = data.datos_inventario;
					valor = data.valor;
				}
			}
		});
		return valor;
	}

	function cargarLotesBodega(idbodega, id_parte_marca){
		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fconsultainventarioparte'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_bodega' : idbodega, 'id_parte_marca' : id_parte_marca}, 
			success: function (data) {
				$('#loading').addClass('hide');
				// console.log('cargarLotesBodega data', data);
				if(data.success == 0){
					$('#errordocumento').html('<label>'+data.msg+'</label>');
					$('#errordocumento').removeClass('hide');
				}else{
					data_inventario_bodega_lote = data.datos_inventario;
				}
			}
		});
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

		if($('#bodega_origen_id').length > 0 && $('#bodega_destino_id').length > 0){
			if($('#bodega_origen_id').val() == $('#bodega_destino_id').val()){
				$('#errordocumento').removeClass('hide');
				$('#errordocumento').html('<label>La bodega Origen y destino no puede ser la misma.</label>');
				return false;
			}
		}

		var valido = 'S';msg = '';campos_obligatorios = '';
        $("#"+$(".tab-pane.active").attr("id")+" .requerido").each(function(){
			// if(this.id == 'activo' && '<?=$origen?>' == 'ot'){
				if(!$(this).val()){
					msg = '<label>el campo '+$(this).attr('data-title')+' es obligatorio</label>';
					valido = 'N';
				}
			// }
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
				if ($(this).prop('id').indexOf("id_tarea") !== -1) {
					// console.log("El string principal contiene el string buscado.");
				} else {
					if(!$(this).val() && $(this).hasClass('requerido')){
						valido = 'N';
						msg = '<label>Se debe digitar toda la información de la(s) parte(s)</label>';
					}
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
			lanzaConfirmacion(titulo_msj, "<label>La orden de trabajo ya tiene un documento <em><?=strtolower($nombre_doc)?></em> creado.<br><span class = 'text-danger'>¿Desea crear otro?</span></label>", 'guardar_documento()');
		}else{
			if(id_tipo_transaccion == '<?=Yii::$app->params['id_tipo_transaccion_salida_almacen']?>'){
				var cumplida = 'S';
				$("table#tbl_items_requisicion tbody tr").each(function() {
					const id = this.id.replace('Fila','')
					if(parseFloat($('#cantidad_requerida_'+id).html()) > parseFloat($('#cantidad_'+id).val())){
						cumplida = 'N';
					}
				});

				if(cumplida == 'S'){
					lanzaConfirmacion(titulo_msj, "<label>EL documento <em><?=strtolower($nombre_doc)?></em> se dará como cumplido por tener todos los partes/productos completos.<br><span class = 'text-danger'>¿Desea continuar?</span></label>", "guardar_documento('"+cumplida+"')");
				}else{
					guardar_documento();
				}
			}else{
				guardar_documento();
			}
		}
	}

	function guardar_documento(cumplida=null){
		$('#loading').removeClass('hide');
		if(cumplida == 'S'){
			$('#id_estado_documento_transaccion').val('3').trigger('change');
		}

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fcrear_documento_transaccion'?>',
			type: 'post',
			dataType: "json",
			data: $("#formulario").serialize(),
			success: function (data) {
				if(data.success == 0){
					$('#errordocumento').html(data.msg);
					$('#errordocumento').removeClass('hide');
					$('#myModal').modal('hide');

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

	function desaprobarTransaccion(desaprobar, id_detalle_transaccion_parte){
		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Faprobar_documento_transaccion'?>',
			type: 'post',
			dataType: "json",
			data: {
				'accion': desaprobar,
				'id_detalle_transaccion_parte': id_detalle_transaccion_parte,
			},
			success: function (data) {
				if(data.success == 0){
					$('#errordocumento').html(data.msg);
					$('#errordocumento').removeClass('hide');
					$('#myModal').modal('hide');

					$('#loading').addClass('hide');
				}else{
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);
				}
			}
		});
	}

	function imprimir(){
		const original = $("#myTabContent");
		const contenido = original.clone();

		// Se elimina objetos que no se necesitan en la impresión
		contenido.find('button, input[type="button"], input[type="submit"], input[type="reset"]').remove();
		contenido.find('input[type="hidden"]').remove();
		contenido.find('span[class="glyphicon glyphicon-question-sign text-info"], span[class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"], span[class="input-group-addon kv-date-calendar"]').remove();
		contenido.find(".file-preview, iframe, embed, object, .kv-preview-frame, .kv-fileinput-caption, .fileinput-upload, .fileinput-remove, .fileinput-upload-button").remove();
		contenido.find('hr').remove();

		// Eliminar el select y sus padres (hasta 3 niveles por seguridad)
		contenido.find('select[name="select_items_requisicion"]').each(function () {
			// Sube hasta 3 niveles buscando contenedores comunes
			let target = $(this);
			for (let i = 0; i < 3; i++) {
				if (target.hasClass('form-group') || target.hasClass('row')) break;
				target = target.parent();
			}
			target.remove();
		});
			
		original.find("label, input, select, textarea").each(function () {
			const name = $(this).attr("name");
			if (!name) return;

			const isCheckbox = $(this).is(":checkbox");
			const isRadio = $(this).is(":radio");
			const isSelect = $(this).is("select");
			const isDateField =
				$(this).is('input[type="date"]') ||
				$(this).hasClass('datepicker') ||
				$(this).hasClass('krajee-datepicker') ||
				$(this).hasClass('hasDatepicker');
			const isTextarea = $(this).is("textarea");

			const clonedField = contenido.find(`[name="${name}"]`);

			let value = $(this).val();
			if(isSelect && value){
				value = $(this).find("option:selected").text();
			}
			if($(this).is("label")){
				value = $(this).html();
			}

			const estaEnTabla = $(this).closest('table').length > 0;
			// Si está en una tabla, simplemente reemplaza con texto plano o label simple
			if (estaEnTabla) {
				const span = $('<label class="text-left" style="font-size: 9px;"></label>').text(value || "\u00A0");
				clonedField.replaceWith(span);
				return;
			}

			if (isCheckbox || isRadio) {
				const checked = $(this).prop("checked");
				clonedField.prop("checked", checked);
				if (!checked) clonedField.removeAttr("checked");
			} else {
				if(!value){
					if(isDateField){
						// console.log('name ', name, this);
						const span = $('<label class="text-left" style="border: 1px solid #cccccc; padding: 3px !important; min-width:200px !important; width:auto !important; height: 20px !important; position: absolute !important;left: 285px !important; top: -25px !important;"></label>').text(value);
						clonedField.replaceWith(span);
					}else{
						if(isTextarea){
							const span = $('<label class="text-left" style="border: 1px solid #cccccc; padding: 3px !important; min-width:500px !important; width:auto !important; height: 30px !important; position: absolute !important;left: 300px !important; top: 1px !important;"></label>').text(value);
							clonedField.replaceWith(span);
						}else{
							const span = $('<label class="text-left" style="border: 1px solid #cccccc; padding: 3px !important; min-width:200px !important; width:auto !important; height: 20px !important; position: absolute !important;left: 300px !important;"></label>').html("&nbsp;");
							clonedField.replaceWith(span);
						}
					}
				}else{
					if(isDateField){
						// console.log('name ', name, this);
						const span = $('<label class="text-left" style="border: 1px solid #cccccc; padding: 3px !important; min-width:200px !important; width:auto !important; position: absolute !important;left: 285px !important; top: -25px !important;"></label>').text(value);
						clonedField.replaceWith(span);
					}else{
						// console.log('name ', name, this);
						if(isTextarea){
							const span = $('<label class="text-left" style="border: 1px solid #cccccc; padding: 3px !important; min-width:500px !important; width:auto !important; min-height: 30px !important; height:auto !important; position: absolute !important;left: 300px !important; top: 1px !important;"></label>').text(value);
							clonedField.replaceWith(span);
						}else{
							const span = $('<label class="text-left" style="border: 1px solid #cccccc; padding: 3px !important; min-width:200px !important; width:auto !important; height: 20px !important; position: absolute !important;left: 300px !important;"></label>').text(value);
							clonedField.replaceWith(span);
						}
					}
				}				
			}
		});

		// Eliminar la última columna de todas las tablas
		contenido.find('table').each(function () {
			$(this).find('tr').each(function () {
				$(this).children().last().remove();
			});
		});

		contenido.find('table').css({
		  'width': '100%',
		  'table-layout': 'fixed',
		  'font-size': '8px',
		  'word-break': 'break-word',
		});

		// Despues de creados los label, se elimina los selects
		contenido.find('select').remove();
		contenido.find('.select2-container').remove();

		// Crear iframe temporal
		const iframe = document.createElement('iframe');
		iframe.style.position = "fixed";
		iframe.style.right = "0";
		iframe.style.bottom = "0";
		iframe.style.width = "0";
		iframe.style.height = "0";
		iframe.style.border = "0";
		document.body.appendChild(iframe);

		const doc = iframe.contentWindow.document;
		doc.open();

		// Copiar estilos
		const styles = Array.from(document.styleSheets).map(sheet => {
			try {
				if (sheet.cssRules) {
					return Array.from(sheet.cssRules).map(rule => rule.cssText).join(' ');
				}
			} catch (e) {
				return '';
			}
			return '';
		}).join(' ');

		// Escribir en el iframe
		doc.write('<html><head><style>'+styles+'</style></head><body><p class="text-center">'+$('#myTabs li.active a u').html()+'</p>'+contenido.html()+'</body><div style="text-align: right;"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div></html>');
		doc.close();

		// Imprimir
		iframe.onload = function () {
			setTimeout(() => {
				iframe.contentWindow.focus();
				iframe.contentWindow.print();
				document.body.removeChild(iframe);
			}, 300);
		};
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);