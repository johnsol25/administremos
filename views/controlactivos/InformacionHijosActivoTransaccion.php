<?php
	use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\helpers\Url;

// echo "<pre>permisos ";print_r($permisos);
// echo "<pre>array_data ";print_r($array_data);die;
?>
<style type="text/css">
	#informacionactivoshijos span.icono-search {
		color: #555;
		float: right !important;
		top: -18px !important;
		right: 0px !important;
	}

	#informacionactivoshijos thead input {
		width: 90% !important;
	}

	#informacionactivoshijos span.asterisco_oblig {
		position: relative !important;
		float: right !important;
		right: 0px !important;
		top: 7px !important;
	}

    table#informacionactivoshijos, table#informacionhistoricaactivo {
        font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?>) !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

	select2-selection select2-selection--single, .select2-container--krajee{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.3em) !important;
	}
</style>
<?php

?>
<?php ActiveForm::begin(['id' => 'Frcomplementaria', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">


	<div class="row"><br/></div>

	<div class="rows text-right">
		<?php
			echo Html::button('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> <label>Crear tareas</label>',
				[
				'id' => 'creatar',
				'class' => 'btn btn-xs btn-primary',
				'onclick' => "CreacionTareas();",
				'data-toggle'=>'tooltip',
				'data-html'=> 'true',
				'data-placement'=>'bottom',
				'title' => '<label>Crear tareas seleccionadas</label>', 
				// 'style' => 'border:0; background:transparent',
			]);
		?>
		&nbsp;
		<?=Html::button('<span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span> <label>Agregar Información</label>',
				[
				'id' => 'Agregar',
				'class' => 'btn btn-xs btn-success',
				'onclick' => "asociarDatos();",
				'data-toggle'=>'tooltip',
				'data-html'=> 'true',
				'data-placement'=>'bottom',
				'title' => '<label>Agregar tarea seleccionada</label>', 
				// 'style' => 'border:0; background:transparent',
			]);
		?>
	</div>

	<div class="row"><br/></div>

	<div class="row">
		<small>
			<div class = "col-md-2 col-xs-4 text-left">
				<label><span class="glyphicon glyphicon-search icono-search"></span> Buscar información</label>
			</div>
			<div class = "col-md-2 col-xs-4  text-left">
				<label><span class="glyphicon glyphicon-download-alt icono-search"></span> Agregar información</label>
			</div>
			<div class = "col-md-6 col-xs-4 text-left">
				<label><span class="glyphicon glyphicon-asterisk text-danger"></span> Campo obligatorio</label>
			</div>
			<div class = "col-md-2 col-xs-12 text-right">
				<label class="label label-default">
					Total tareas filtradas <em id = "tareas_filtradas"><?=count($tiempos_tarea[$value['id']] ?? [])?></em>
				</label>
			</div>
		</small>
	</div>

	<table id = "informacionactivoshijos" class="table table-bordered table-striped">
		<?php
			if($informacion_hijos){
				if($informacion_hijos['lista_tareas_manto']){
					$opciones_lista_tareas_manto = '';
					foreach($informacion_hijos['lista_tareas_manto'] AS $id_tarea_politica => $nombre_tarea){
						$nombre_tarea1 = str_replace('||','',$nombre_tarea);
						$opciones_lista_tareas_manto.= "<option value = '$id_tarea_politica' data-html='$nombre_tarea'>$nombre_tarea1</option>";
					}
				}

				if($informacion_hijos['lista_tareas_zonas']){
					$opciones_lista_tareas_zonas = '';
					foreach($informacion_hijos['lista_tareas_zonas'] AS $id_zona=> $nombre_zona){
						$opciones_lista_tareas_zonas.= "<option value = '$id_zona'>$nombre_zona</option>";
					}
				}

				$tbody = '';
				if($informacion_hijos['activos']){
					foreach($informacion_hijos['activos'] AS $id_informacion_hijos => $data_informacion_hijos){
						// echo "<pre>";print_r($data_informacion_hijos);die;

						$thead = '';
						$thead_filter = '';
						$thead_listas = '';
						$tbody.='<tr>';
						$tbody.="<td><input type = 'checkbox' id = 'CheckboxTarea-$data_informacion_hijos[activo]' class = 'CheckboxTarea' style = ''></td>";
						$col = 1;

						foreach($data_informacion_hijos AS $id_data => $data){
							if('zona_maquina' != $id_data){
								if('posicion absoluta' == $id_data){
									$posicion_absoluta = $data;
								}

								if('tarea manto' == $id_data){
									$opciones = '';
									foreach($data_informacion_hijos['tarea manto'] AS $id_tarea_politica => $nombre_tarea){
										$nombre_tarea1 = str_replace('||','',$nombre_tarea);
										$opciones.= "<option value = '$id_tarea_politica' data-html='$nombre_tarea'><label>$nombre_tarea1</label></option>";
									}

									$thead_listas.= '
										<td style = "width : 40% !important">
											<select id="lista_tareas_activo" class = "lista_tareas_activo" style = "width: 410px important">'.$opciones_lista_tareas_manto.'<select>
											<span class="glyphicon glyphicon-download-alt icono-search"></span>
										</td>';
									$tbody.= '
										<td>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											<select id="lista_tareas_activo_'.$data_informacion_hijos['activo'].'" class = "lista_tareas_activo" style = "width: 410px important">'.$opciones.'<select>
										</td>';
								}else{
									if('zona maquina' == $id_data){
										$opciones = '';
										foreach($data_informacion_hijos['zona maquina'] AS $id_zona => $nombre_zona){
											$selected = '';
											if($data_informacion_hijos['zona_maquina'] == $id_zona){
												$selected = 'selected = "selected"';
											}

											$opciones.= "<option value = '$id_zona' $selected>$nombre_zona</option>";
										}

										$thead_listas.= '
											<td style = "width : 20% !important">
												<select id="lista_tareas_zonas" class = "lista_tareas_zonas" style = "width: 90% important">'.$opciones_lista_tareas_zonas.'<select>
												<span class="glyphicon glyphicon-download-alt icono-search"></span>
											</td>';
										$tbody.= '
											<td>
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<select id="lista_tareas_zonas_'.$data_informacion_hijos['activo'].'" class = "lista_tareas_zonas" style = "width: 90% important">'.$opciones.'<select>
											</td>';
									}else{
										$thead_listas.= '<td></td>';
										$tbody.='<td id = "filter_'.$col.'" class = "text-center">'.$data.'</td>';
									}
								}

								$width = "width: 10px";
								if('posicion absoluta' == $id_data || 'activo' == $id_data || 'codigo activo' == $id_data){
									$width = 'width: 80px !important;';
								}
								if('zona maquina' == $id_data ){
									$width = 'width: max-content;';
								}

								if('tarea manto' == $id_data){
									$width = 'width: max-content;';
								}

								$thead.= "<th class = 'text-center' style = '".$width."'><label>$id_data</label></th>";
								$thead_filter.= '
									<td>
										<input type="text" id="filter_'.$id_data.'" class="buscar form-control text-center" name="filter_'.$id_data.'" value="" data-id="filter_'.$col.'" data-tipo="" style="font-size: 0.7em !important" placeholder="Buscar">
										<span class="glyphicon glyphicon-search icono-search"></span>
									</td>
								';
								$col++;
							}
						}
						$tbody.='<td>
							<span onclick = "consultarHistorico('.$data_informacion_hijos['activo'].','."'".$data_informacion_hijos['codigo activo']."'".')" class="glyphicon glyphicon-list-alt" style = "cursor:pointer; font-size:1.3em !important" data-html="true" data-title="<label>Ver historial activo</label></div>" data-toggle="tooltip" data-placement="left"></span>
							<span onclick = "CreacionTareas('."'".$key."'".');" class="glyphicon glyphicon-file text-primary" style = "cursor:pointer; font-size:1.3em !important" data-html="true" data-title="<label>Crear Tareas</label></div>" data-toggle="tooltip" data-placement="left"></span>
						</td>';
						$tbody.='</tr>';
					}
				}
			}
		?>
		<thead>
			<tr>
				<th rowspan= "3" width = "10px" class = "text-center"><input type = "checkbox" id = "CheckboxAllTarea" style = ""></th>
				<?=$thead?>
				<th rowspan= "3" style = 'width: 10px;'></th>
			</tr>
			<tr>
				<?=$thead_filter?>
			</tr>
			<tr>
				<?=$thead_listas?>
			</tr>
		</thead>

		<tbody><?=$tbody?></tbody>
	</table>

	<div class="row">
		<div class = "col-md-2 text-left">
			<h5><span class="label label-default">Total tareas <em><?=count($informacion_hijos['activos'] ?? [])?></em></span></h5>
		</div>
	</div>
</div>
<?php ActiveForm::end();?>
<script type="text/javascript">
	$(function() {
		$('#informacionactivoshijos .lista_tareas_activo').each(function(e) {
			// console.log('e ',$(this).context.children);

			var lista = $(this).context.id;	
			var opciones = [];var indice = 0;
			$.each($(this).context.children, function( iddata, data) {
				// console.log('value ', data.text);
				// console.log('html ', data.attributes["data-html"].value);

				var texto = data.attributes["data-html"].value.split('||');
				opciones[indice++] = {
					id : data.attributes.value.value,
					text: data.text,
					html: '<b>'+texto[0]+' )</b> '+texto[1]+texto[2]+'<span style="color:#00000F"><b>'+texto[3]+'</b></span>',
				}
			});

			$("#"+lista).find('option').remove().end();
			$("#"+lista).select2({
				'placeholder': 'Seleccione ...',
				'allowClear': true,
				'theme': "krajee",
				'size' : 'Select2::SMALL',
				'data': opciones,
				'templateResult' : template,
				'dropdownCssClass' : "myFont",
				escapeMarkup: function(m) {
					return m;
				}
			});

			$("#"+lista).val('').trigger('change');
		});

		$("#informacionactivoshijos .lista_tareas_activo").val('').trigger('change');

		$("#informacionactivoshijos .lista_tareas_zonas").select2({
			'placeholder': 'Seleccione ...',
			'allowClear': true,
			'theme': "krajee",
			'size' : 'Select2::SMALL',
		});

		$("#informacionactivoshijos .lista_tareas_zonas").val('').trigger('change');

		// Seleccionar opciones listas
		$('#informacionactivoshijos tbody .lista_tareas_zonas').each(function(e) {
			var id_select = $(this).context.attributes.id.value;
			$.each($(this).context, function( key, value) {
				if(value.attributes.selected){
					 $("#"+id_select).val(value.attributes.value.value).trigger('change');
				}
			})
		});

		$('#CheckboxAllTarea').change(function (e) {
			$(".CheckboxTarea").prop('checked', $(this).prop("checked"));
		});

		$('.CheckboxTarea').change(function(){
			//uncheck "select all", if one of the listed checkbox item is unchecked
			if(false == $(this).prop("checked")){ //if this item is unchecked
				$("#CheckboxAllTarea").prop('checked', false); //change "select all" checked status to false
			}
			//check "select all" if all checkbox items are checked
			if ($('.CheckboxTarea:checked').length == $('.CheckboxTarea').length ){
				$("#CheckboxAllTarea").prop('checked', true);
			}
		});

		// FILTRO PARA TABLA INPUTS
		$('.buscar').keyup(function(){
			var buscar_= this.value.toLowerCase();
			var col = $(this).attr('data-id');

			console.log(col, buscar_);

			total_tareas = 0;
			document.querySelectorAll('#informacionactivoshijos.table tbody tr ').forEach(function(e){
				var encontro_ =false;
				e.querySelectorAll('td#'+col).forEach(function(e){
					if (e.innerHTML.toLowerCase().indexOf(buscar_)>=0){
						encontro_=true;
					}
				});

				if (encontro_){
					e.style.display = '';
					// $('table.tabla_empleados tr').css('display', '');
					// $('table.tabla_partes tr').css('display', '');
					// $('table.tabla_herramientas tr').css('display', '');
					total_tareas++;
				}else{
					e.style.display = 'none';
				}
			});

			$('#tareas_filtradas').html(total_tareas);
		});
	})

	function CreacionTareas(key){
		var data = [];
		var msg = '<label>Seleccione la(s) tarea(s) que desea crear.</label>';
		var validacion = 'N';
		var cadenatareasactivos = {};
		$("#informacionactivoshijos tbody .lista_tareas_activo").each(function() {
			if($(this).val()){
				validacion = 'S';
				// console.log($(this).attr('id'), $(this).val());
				cadenatareasactivos[$(this).attr('id')] = $(this).val();
			}
		});
		if(validacion == 'N'){
			data['success'] = 0;
			data['msg'] = msg;
			lanzaRespuesta(titulo, data);return false;
		}

		var validacion = 'N';
		var msg = '<label>Seleccione la(s) zona(s) de máquina de la(s) tarea(s) que desea crear.</label>';
		var cadenatareaszonas = {};
		$("#informacionactivoshijos tbody .lista_tareas_zonas").each(function() {
			if($(this).val()){
				validacion = 'S';
				// console.log($(this).attr('id'), $(this).val());
				cadenatareaszonas[$(this).attr('id')] = $(this).val();
			}
		});

		if(validacion == 'N'){
			data['success'] = 0;
			data['msg'] = msg;
			lanzaRespuesta(titulo, data);return false;
		}

		window.location = 'index.php?r=controlactivos/creartareasactivos&cadenatareasactivos=' + Base64.encode(JSON.stringify(cadenatareasactivos)) +'&cadenatareaszonas='+ Base64.encode(JSON.stringify(cadenatareaszonas)) +'&lista_vehiculos=<?=base64_encode($vehiculo_consultado)?>&lista_bodegas=<?=base64_encode($lista_bodegas)?>';
	}

	function asociarDatos(){
		var data = [];
		if($("#informacionactivoshijos .CheckboxTarea:checked").length == 0){
			data['success'] = 0;
			data['msg'] = '<label>Marque por lo menos un activo para agregar la información seleccionada.</label>';
			lanzaRespuesta(titulo, data);return false;
		}

		var validacion = 'N';var msg = '<label>Digite información para agregar a la selección.</label>';
		$("#informacionactivoshijos thead select").each(function() {
			if($(this).val() && $(this).attr('type') != 'button'){
				validacion = 'S';
			}
		});

		if(validacion == 'N'){
			data['success'] = 0;
			data['msg'] = msg;
			lanzaRespuesta(titulo, data);return false;
		}

		// Capturar información
		$("#informacionactivoshijos .CheckboxTarea:checked").each(function() {
			id_tarea = $(this).attr('id').replace('CheckboxTarea-', '');

			if($('#lista_tareas_activo').val()){
				// console.log($('#informacionactivoshijos .lista_tareas_activo').val());
				$('#lista_tareas_activo_'+id_tarea).val($('#lista_tareas_activo').val()).trigger('change');
			}

			if($('#lista_tareas_zonas').val()){
				// console.log($('#informacionactivoshijos .lista_tareas_zonas').val());
				$('#lista_tareas_zonas_'+id_tarea).val($('#lista_tareas_zonas').val()).trigger('change');
			}
		});

		$('#lista_tareas_activo').val('').trigger('change');
		$('#lista_tareas_zonas').val('').trigger('change');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);