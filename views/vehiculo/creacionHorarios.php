<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\widgets\DatePicker;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\grid\GridView;

if(!isset(Yii::$app->user->identity->menu)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista form-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

$botones_accion = '{view} ';
if(isset($permisos[3]))
	$botones_accion.='{update} ';

if(isset($permisos[4]))
	$botones_accion.='{delete}';

$fondo_dia_domingo = 'background: red;color:white;padding: 2px 5px;';
$fondo_dia_festivo = 'background: #f9a300;color:white;padding: 2px 5px;';
?>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	#vistaAmpliada .modal-dialog {
		width: auto;
		max-width: 95%;
		font-size: 5px;
	}
</style>

<div class="row">
	<div class = "row">
		<div class = "col-md-12 col-xs-12 classCalendario">
			<label><b>Calendario</b></label>
			<div class="panel panel-default">
				<div class="panel-body">
					<div class = "row col-xs-12">
						<div class="col-md-2 col-xs-12">
							<label><b>Fecha Inicio</b></label>
						</div>
						<div class="col-md-3 col-xs-12">
							<?php
								echo DatePicker::widget([
									'name' => 'fecha_inicio',
									'id' => 'fecha_inicio',
									// 'type' => DatePicker::TYPE_INPUT,
									'options' => ['placeholder' => 'Fecha inicio'],
									'language' => 'es',
									'readonly' => true,
									'pickerButton' => false,
									'pluginOptions' => [
										'format' => 'yyyy-mm-dd',
										'autoclose' => true,
										'todayHighlight' => true,
										'autoWidget' => true,
									],
									'pluginEvents' => [
									   "changeDate" => "function(e) {
											$('#fecha_fin').val('');
											$('#fecha_fin').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
										}"
									]
								]);
							?>
						</div>
						<div class="col-md-2 col-xs-12">
							<label><b>Fecha Fin</b></label>
						</div>
						<div class="col-md-3 col-xs-12">
							<?php
								echo DatePicker::widget([
									'name' => 'fecha_fin',
									'id' => 'fecha_fin',
									// 'type' => DatePicker::TYPE_INPUT,
									'options' => ['placeholder' => 'Fecha final'],
									'language' => 'es',
									'readonly' => true,
									'pickerButton' => false,
									'pluginOptions' => [
										'format' => 'yyyy-mm-dd',
										'autoclose' => true,
										'todayHighlight' => true,
										'autoWidget' => true,
									],
									'pluginEvents' => [
									   "changeDate" => "function(e) {
										}"
									]
								]);
							?>
						</div>
						<div class="col-md-2 col-xs-12 text-right">
							<label><small><button id="crearcalendario" type="button" class="btn btn-xs btn-primary">Crear Calendario</button></small></label>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class = "col-md-12 col-xs-12 classCalendario">
			<label><b>Turno</b></label>
			<div class="panel panel-default">
				<div class="panel-body">
					<div class = "row col-xs-12">
						<div class = "row col-xs-12">
							<div class="col-md-1 col-xs-12">
								<label><b>Turno</b></label>
							</div>
							<div class="col-md-4 col-xs-12">
								<?php
									$data_turno = [];
									foreach($array_turno AS $keyid => $data){
										$data_turno[$keyid] = $data['nombre'].' - Horario : '.$data['horario'];
									}

									echo Select2::widget([
										'value' => null,
										'id' => 'turno',
										'name' => 'turno',
										'size' => Select2::SMALL,
										'data' => $data_turno,
										'language' => 'es',
										'options' => [
											'placeholder' => 'Seleccione ...',
										],
										'pluginOptions' => [
											'allowClear' => true,
										],
										'pluginEvents' => [
										   "select2:select" => "function() {
											   $('#fecha_turno').val(null).trigger('change');
											}",
										   "select2:unselect" => "function() {
											   $('#fecha_turno').val(null).trigger('change');
											}" 
										]
									]);
								?>
							</div>
							<div class="col-md-1 col-xs-12">
								<label>
									<b>Fecha</b>
									<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Campo dependiente del calendario"></span>
								</label>
							</div>
							<div class="col-md-5 col-xs-12">
								<?php
									echo Select2::widget([
										'value' => null,
										'id' => 'fecha_turno',
										'name' => 'fecha_turno',
										'size' => Select2::SMALL,
										'language' => 'es',
										'options' => [
											'placeholder' => 'Seleccione ...',
										],
										'pluginOptions' => [
											'allowClear' => true,
											'multiple' => true,
										],
										'pluginEvents' => [
											"select2:select" => "function() {}",
											"select2:unselect" => "function() {}",
											"select2:opening" => "function() {
												var data = [];
												if($(this).context.length == 0){
													data['success'] = 0;
													data['msg'] = '<label>Se debe crear primero el calendario</label>';
													lanzaRespuesta(title_msj, data);
													return false;
												}
											}",
										]
									]);
								?>
							</div>
							<div class="col-md-1 col-xs-12 text-right">
								<label><small><button id="agregarturno" type="button" class="btn btn-xs btn-primary">Agregar turno</button></small></label>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class='col-md-12 col-xs-12 text-center classCalendario'>
			<small>
				<div class='col-md-6 col-xs-12 text-center'>
					<p>
						<div class="alert alert-info" role="alert" style = "font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important; text-transform: <?=Yii::$app->params['tipo_letra']?> !important;">
							<span class="glyphicon glyphicon-bell"></span><b> Para asociar el turno a todas la fechas del calendario no seleccione fecha.</b>
						</div>
					</p>
				</div>
				<div class='col-md-6 col-xs-12 text-center'>
					<p>
						<div class="alert alert-info" role="alert" style = "font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important; text-transform: <?=Yii::$app->params['tipo_letra']?> !important;">
							<span class="glyphicon glyphicon-bell"></span><b> Para quitar horas del calendario seleccionelas con click derecho sostenido.</b>
						</div>
					</p>
				</div>	
			</small>
		</div>

		<div class='col-md-12 col-xs-12 clearfix'></div><div class='col-md-12 col-xs-12 clearfix'></div>
		<div class='col-md-12 col-xs-12 clearfix'></div><div class='col-md-12 col-xs-12 clearfix'></div>

		<div class = "col-md-12 col-xs-12">
			<div class="panel panel-default">
				<div class="panel-body">
					<div id="ErrorCalendario" class="col-md-12 col-xs-12 classCalendario">
						<b>
							<div class="col-md-12 col-xs-12 alert alert-danger" role="alert" style = "text-transform: <?=Yii::$app->params['tipo_letra']?> !important;">
								<div class="col-md-1 col-xs-12">
									<span class="glyphicon glyphicon-remove-sign" style = "font-size: 6em !important;"></span>
								</div>
								<div class = "col-md-11 col-xs-12">
									<p> No se ha creado calendario. Para crearlo siga los siguientes pasos:</p>
									<ul>
										<li>Elija fecha inicio</li>
										<li>Fecha fin luego</li>
										<li>Dar click en boton crear calendario</li>
									</ul>
								</div>
							</div>
						</b>
					</div>

					<div id="toolsCalendario" class = "row hide">
						<div class="col-xs-6 col-md-1 text-center" style="<?=$fondo_dia_domingo?>"><label>Domingo</label></div>
						<div class="col-xs-6 col-md-1 text-center" style="<?=$fondo_dia_festivo?>"><label>Festivo</label></div>
						<div class="col-xs-12 col-md-9 text-center"></div>
						<div class="col-xs-12 col-md-1 text-center">
							<small>
								<button class="btn btn-xs btn-default" onclick="vistaCalendario()">
									<span class="glyphicon glyphicon-resize-full"></span> Ampliar
								</button>
							</small>
						</div>
					</div>
					<div class='col-md-12 col-xs-12 clearfix'></div><div class='col-md-12 col-xs-12 clearfix'></div>
					<div class='col-md-12 col-xs-12 clearfix'></div><div class='col-md-12 col-xs-12 clearfix'></div>
					<div class = "row text-center" style="overflow: auto; max-height: 480px;">
						<div id= "divCalendario" class = "col-md-12 col-xs-12 table-responsive">
							<center>
								<table id= "Tcalendario" class="table table-condensed/*table-bordered table-striped*/">
								  <thead></thead>
								  <tbody id="J_timedSheet"></tbody>
								</table>
							</center>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
    Modal::begin([
        'id' => 'myModal',
        'header' => '',
        'footer' => '',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();
?>
<!-- https://www.jqueryscript.net/time-clock/Table-Based-jQuery-Calendar-Schedule-Plugin-TimeSheet.html-->
<link rel="stylesheet" href="../plugins/Table-Based-jQuery-Calendar-Schedule-Plugin-TimeSheet/css/TimeSheet.css">
<script src="../plugins/Table-Based-jQuery-Calendar-Schedule-Plugin-TimeSheet/js/TimeSheet.js"></script>
<script type="text/javascript">
    var title_msj  = '<label>ASIGNACIÓN CREACIÓN HORARIO</label>';
	var division_hora = '';
	var array_turno = <?php echo json_encode($array_turno, JSON_FORCE_OBJECT)?>;
	var array_diasfestivos = <?php echo json_encode($array_diasfestivos, JSON_FORCE_OBJECT)?>;
	var array_fechas_calendario = [];
	var dimensions = null;
	var dayList = {};
	var hourList = [];
	var cronograma = [];
	var horario_final = {};
	var turnos_asociados = {};
	var accion = '<?=$accion?>';
    $(document).ready(function() {
		$('#crearcalendario').click(function () {
			if(accion == 'c'){
				if($('#J_timedSheet').html()){
					lanzaConfirmacion(title_msj,"<label>Va a reiniciar el calendario y se perderá todas los turnos asignados</em>.<br>¿Desea continuar?</label>", "fcronograma()");
				}else{
					fcronograma();
				}
			}else{
				fcronograma();
			}
		});

		$('#agregarturno').click(function () {
			$("#loading").removeClass("hide")
			setTimeout(function(){
				// console.log('array_fechas_calendario ',array_fechas_calendario);
				// console.log('division_hora ', division_hora)
				// console.log('hourList ', hourList);
				// console.log('fecha_turno ',$('#fecha_turno').val());
				// console.log('turno ',$('#turno').val());
				// console.log(array_turno[$('#turno').val()]);
				// console.log('horario turno : ',array_turno[$('#turno').val()].horario);

				var data = [];
				if(!$('#fecha_inicio').val()){
					data['success'] = 0;
					data['msg'] = '<label>Digite la fecha inicio para el calendario</label>';
					lanzaRespuesta(title_msj, data);
					$('#loading').addClass('hide');
					return false;
				}

				if(!$('#fecha_fin').val()){
					data['success'] = 0;
					data['msg'] = '<label>Digite la fecha fin para el calendario</label>';
					lanzaRespuesta(title_msj, data);
					$('#loading').addClass('hide');
					return false;
				}

				if(!$('#turno').val()){
					data['success'] = 0;
					data['msg'] = '<label>Elija el turno que desea agregar al calendario</label>';
					lanzaRespuesta(title_msj, data);
					$('#loading').addClass('hide');
					return false;
				}

				if(!$('#J_timedSheet').html()){
					$('#crearcalendario').click();
				}

				var hrs = array_turno[$('#turno').val()].horario.split('-');
				var hi = parseFloat(hrs[0].split(':')[0]);
				var hf = parseFloat(hrs[1].split(':')[0]);
				var sheetData = [];
				if(!$('#fecha_turno').val()){
					for(f=0;f<array_fechas_calendario.length;f++){
						var marcados = [];
						// Marcar horario turno seleccionado
						$.each(hourList,function (i1,v1) {
							var fecha =	v1.name.split(':');
							f_desc = (parseFloat(fecha[0]) + (parseFloat(fecha[1])/60))*division_hora;

							var fi_partes =	hrs[0].split(':');
							fi_desc = (parseFloat(fi_partes[0]) + (parseFloat(fi_partes[1])/60))*division_hora;

							var ff_partes =	hrs[1].split(':');
							ff_desc = ((parseFloat(ff_partes[0]) + (parseFloat(ff_partes[1])/60))*division_hora);

							marcados[i1] = 0;
							// Si la hora inicio esta en el mismo dia
							if(hi <= hf){
								if(fi_desc<=f_desc && f_desc<ff_desc){
									marcados[i1] = 1;
								}
							} else {
								// Si la hora inicio esta en otro día

								// Se marca resto del dia
								if(f_desc>=fi_desc){
									marcados[i1] = 1;
								}

								// Se marca horas del nuevo dia
								if(f_desc<ff_desc){
									marcados[i1] = 1;
								}
							}
						});

						sheetData[f] = marcados;
						turnos_asociados[dayList[f].value] = $('#turno').val();
						horario_final[dayList[f].value] = marcados;
					}
				} else {
					$.each(array_fechas_calendario,function (i,v) {
						var marcados = [];
						if(jQuery.inArray(v, $('#fecha_turno').val()) >= 0){
							$.each(hourList,function (i1,v1) {
								var fecha =	v1.name.split(':');
								f_desc = (parseFloat(fecha[0]) + (parseFloat(fecha[1])/60))*division_hora;

								var fi_partes =	hrs[0].split(':');
								fi_desc = (parseFloat(fi_partes[0]) + (parseFloat(fi_partes[1])/60))*division_hora;

								var ff_partes =	hrs[1].split(':');
								ff_desc = ((parseFloat(ff_partes[0]) + (parseFloat(ff_partes[1])/60))*division_hora);

								// Si la hora inicio esta en el mismo dia
								if(hi <= hf){
									if(fi_desc<=f_desc && f_desc<ff_desc){
										marcados[i1] = 1;
									}else{
										marcados[i1] = 0;
									}
								} else {
									// Si la hora inicio esta en otro día
									marcados[i1] = 0;

									// Se marca resto del dia
									if(f_desc>=fi_desc){
										marcados[i1] = 1;
									}

									// Se marca horas del nuevo dia
									if(f_desc<ff_desc){
										marcados[i1] = 1;
									}
								}
							});

							sheetData[i] = marcados;
							turnos_asociados[dayList[i].value] = $('#turno').val();
							horario_final[dayList[i].value] = marcados;
						} else{
							// console.log('data actual ', i, v);
							sheetData[i] = cronograma[i];
						}
					});
				}

				cronograma = sheetData;
				
				// console.log('horario_final ',horario_final);
				// console.log('cronograma ', cronograma);
				// console.log('sheetData ',sheetData);
				var sheet = $("#J_timedSheet").TimeSheet({
					data: {
						dimensions : dimensions,
						colHead : hourList,
						rowHead : dayList,
						sheetHead : {name:"<div style='width:120px'>Tiempo \\ Fecha</div>"},
						sheetData : sheetData
					},
					remarks : {
						title : "Descripción",
						default : "N/A"
					},
					end : function(ev,selectedArea){
						if(ev.button == 0)
							agregarHorario(selectedArea);

						updateRemark(sheet);
					}
				});

				updateRemark(sheet);

				// Quitar horario descansos
				var dias_marcados = [];
				$.each(array_fechas_calendario,function (i,v) {
					if(jQuery.inArray(v, $('#fecha_turno').val()) >= 0){
						dias_marcados[dias_marcados.length] = i
					}
				});

				$.each(array_turno[$('#turno').val()].descansos,function (i,v) {
					var hrs = v.horario.split('-');
					hi = hrs[0].trim();
					hf = hrs[1].trim();

					var fi_partes =	hi.trim().split(':');
					fi_desc = (parseFloat(fi_partes[0]) + (parseFloat(fi_partes[1])/60))*division_hora;

					var ff_partes =	hf.split(':');
					ff_desc = ((parseFloat(ff_partes[0]) + (parseFloat(ff_partes[1])/60))*division_hora);

			// console.log('fi_desc ',fi_desc)
			// console.log('ff_desc ',ff_desc)

					$.each(hourList,function (i1,v1) {
						var fecha =	v1.name.split(':');
						f_desc = (parseFloat(fecha[0]) + (parseFloat(fecha[1])/60))*division_hora;
						
						if(f_desc>=fi_desc && f_desc<ff_desc){
							// Si se seleccionaron fecha turno
							if(dias_marcados.length){
								$.each(dias_marcados,function (i2,v2) {
									selectedArea = {};
									topLeft = [];
									topLeft[0] = v2;
									topLeft[1] = (i1);
									bottomRight = [];
									bottomRight[0] = v2;
									bottomRight[1] = (i1);
									selectedArea['topLeft'] = topLeft;
									selectedArea['bottomRight'] = bottomRight;
									// console.log('quitarHorario selectedArea ', selectedArea);
									quitarHorario(selectedArea);
								});
							}else{
								selectedArea = {};
								topLeft = [];
								topLeft[0] = 0;
								topLeft[1] = (i1);
								bottomRight = [];
								bottomRight[0] = dimensions[0];
								bottomRight[1] = (i1);
								selectedArea['topLeft'] = topLeft;
								selectedArea['bottomRight'] = bottomRight;
								// console.log('quitarHorario selectedArea ', selectedArea);
								quitarHorario(selectedArea);
							}
						}
					});
				});

				$('#loading').addClass('hide');
				var data = [];
				data['success'] = 1;
				data['msg'] = '<label>Se agrega turno seleccionado al calendario</label>';
				lanzaRespuesta(title_msj, data, false);
			}, 3);
		});
    });

    // Se marcan opciones al realizar eventos sobre la tabla
    $(document).on('ready pjax:end', function(event) {

    })

	function fcronograma(){
		// Se obtiene horario para calendario
		var i=0;
		var hora = 3600;
		var horaInicio = 0 * 60 * 60; // horaEnSegundos
		var horaFin = 24 * 60 * 60 // horaEnSegundos;
		var progresion = (60/<?=Yii::$app->params['nro_divisiones_hora_calendario']?>) * 60; // minutosEnSegundos
		var hora_anterior = '00:00';
		while(horaInicio < horaFin){
			horaInicio = horaInicio + progresion;
			var hora = parseInt( horaInicio / 3600 ) % 24;
			var minutos = parseInt( horaInicio / 60 ) % 60;
			var segundos = horaInicio % 60;
			var hora_actual = (hora < 10 ? "0" + hora : hora) + ":" + (minutos < 10 ? "0" + minutos : minutos);
			hourList[i++] = {name:hora_anterior, title:hora_anterior+"-"+hora_actual};
			hora_anterior = hora_actual;
		}
		division_hora = i;
		cronograma = [];
		turnos_asociados = {};
		horario_final = {};		

		var data = [];
		if(!$('#fecha_inicio').val()){
			data['success'] = 0;
			data['msg'] = '<label>Digite la fecha inicio para el calendario</label>';
			lanzaRespuesta(title_msj, data);
			return false;
		}

		if(!$('#fecha_fin').val()){
			data['success'] = 0;
			data['msg'] = '<label>Digite la fecha fin para el calendario</label>';
			lanzaRespuesta(title_msj, data);
			return false;
		}

		var fechainicio = $('#fecha_inicio').val();
		var i=0;
		do {
			array_fechas_calendario[i] = fechainicio;

			// Dia 6 es el dia domingo
			if(new Date(fechainicio).getDay()==6){
				// console.log('domingo');
				titulo_fecha = '<span style="<?=$fondo_dia_domingo?>">'+fechainicio+' <em><b>'+nombreDiaFecha(fechainicio, 'es')+'</b></em></span>';
			}else{
				// console.log('array_diasfestivos ', array_diasfestivos[fechainicio]);
				// Es festivo
				if(array_diasfestivos[fechainicio]){
					titulo_fecha = '<span style="<?=$fondo_dia_festivo?>">'+fechainicio+' <em><b>'+nombreDiaFecha(fechainicio, 'es')+'</b></em></span>';
				}else{
					titulo_fecha = fechainicio+' <em><b>'+nombreDiaFecha(fechainicio, 'es')+'</b></em>';
				}
			}

			dayList[i++] = {name: titulo_fecha, value: fechainicio};
			fechainicio = sumarDias(fechainicio, 1);
			var diff = diasEntreFechas(fechainicio, $('#fecha_fin').val());
		} while (diff >= 0);

		dimensions = [i, division_hora];
		// console.log('dayList ',dayList);

		var sheetData = [];
		var sheet = $("#J_timedSheet").TimeSheet({
			data: {
				dimensions : dimensions,
				colHead : hourList,
				rowHead : dayList,
				sheetHead : {name:"<div style='width:120px'>Tiempo \\ Fecha</div>"},
				sheetData : sheetData
			},
			remarks : {
				title : "Descripción",
				default : "-"
			},
			end : function(ev,selectedArea){
				agregarHorario(selectedArea);
				updateRemark(sheet);
			}
		});

		$('#fecha_turno').find('option').remove().end()
		$.each(fechasEntreRango($('#fecha_inicio').val(), $('#fecha_fin').val()), function(index, value ) {
			$('#fecha_turno').append(new Option(value+' '+nombreDiaFecha(value, 'es'), value))
		});

		$('#turno').val(null).trigger('change');
		$('#fecha_turno').val(null).trigger('change');
		$("#ErrorCalendario").html('');
		$('#myModal').modal('hide');
		$('#toolsCalendario').removeClass('hide');
	}

	// Capturar horario dado manualmente por el usuario
	function agregarHorario(selectedArea){
		// Capturar dias seleccionados
		var sheetData = [];
		for(f=0;f<=Object.keys(dayList).length;f++){
			// Capturar horas seleccionadas
			var array_aux = cronograma[f];
			if(f>=selectedArea.topLeft[0] && f<=selectedArea.bottomRight[0]){
				var marcados = [];
				for(c=0;c<=Object.keys(hourList).length;c++){
					if(c>=selectedArea.topLeft[1] && c<=selectedArea.bottomRight[1]){
						marcados[c] = 1;
					}else{
						if(array_aux){
							if(array_aux[c] == 1){
								marcados[c] = 1;
							}else{
								marcados[c] = 0;
							}
						}else{
							marcados[c] = 0;
						}
					}
				}
				sheetData[f] = marcados;
			} else {
				// Capturar horas seleccionadas anteriormente
				var marcados = [];
				for(c=0;c<=Object.keys(hourList).length;c++){
					if(array_aux){
						if(array_aux[c] == 1){
							marcados[c] = 1;
						}else{
							marcados[c] = 0;
						}
					}else{
						marcados[c] = 0;
					}
				}
				sheetData[f] = marcados;
			}

			if(dayList[f]){
				horario_final[dayList[f].value] = marcados;
			}
		}

		cronograma = sheetData;
		// console.log('horario_final ',horario_final);
		// console.log('cronograma ', cronograma);
		// console.log('sheetData ',sheetData);
		var sheet = $("#J_timedSheet").TimeSheet({
			data: {
				dimensions : dimensions,
				colHead : hourList,
				rowHead : dayList,
				sheetHead : {name:"<div style='width:120px'>Tiempo \\ Fecha</div>"},
				sheetData : sheetData
			},
			remarks : {
				title : "Descripción",
				default : "N/A"
			},
			end : function(ev,selectedArea){
				// console.log(ev)
				if(ev.button == 0)
					agregarHorario(selectedArea);
				if(ev.button == 2)
					quitarHorario(selectedArea);

				updateRemark(sheet);
			}
		});

		updateRemark(sheet);
	}

	// Quitar horario dado manualmente por el usuario
	function quitarHorario(selectedArea){
		// Capturar dias seleccionados
		var sheetData = [];
		for(f=0;f<=Object.keys(dayList).length;f++){
			// Capturar horas seleccionadas
			var array_aux = cronograma[f];
			if(f>=selectedArea.topLeft[0] && f<=selectedArea.bottomRight[0]){
				var marcados = [];
				for(c=0;c<=Object.keys(hourList).length;c++){
					if(c>=selectedArea.topLeft[1] && c<=selectedArea.bottomRight[1]){
						marcados[c] = 0;
					}else{
						if(array_aux){
							if(array_aux[c] == 1){
								marcados[c] = 1;
							}else{
								marcados[c] = 0;
							}
						}else{
							marcados[c] = 0;
						}
					}
				}
				sheetData[f] = marcados;
			} else {
				// Capturar horas seleccionadas anteriormente
				var marcados = [];
				for(c=0;c<=Object.keys(hourList).length;c++){
					if(array_aux){
						if(array_aux[c] == 1){
							marcados[c] = 1;
						}else{
							marcados[c] = 0;
						}
					}else{
						marcados[c] = 0;
					}
				}
				sheetData[f] = marcados;
			}

			if(dayList[f]){
				horario_final[dayList[f].value] = marcados;
			}
		}

		cronograma = sheetData;
		// console.log('horario_final ',horario_final);
		// console.log('cronograma ', cronograma);
		// console.log('sheetData ',sheetData);
		var sheet = $("#J_timedSheet").TimeSheet({
			data: {
				dimensions : dimensions,
				colHead : hourList,
				rowHead : dayList,
				sheetHead : {name:"<div style='width:120px'>Tiempo \\ Fecha</div>"},
				sheetData : sheetData
			},
			remarks : {
				title : "Descripción",
				default : "N/A"
			},
			end : function(ev,selectedArea){
				// console.log(ev)
				if(ev.button == 0)
					agregarHorario(selectedArea);
				if(ev.button == 2)
					quitarHorario(selectedArea);

				updateRemark(sheet);
			}
		});

		updateRemark(sheet);
	}

	// Se agregar descripcion columna tabla calendario
	function updateRemark(sheet){
		// var sheetStates = sheet.getSheetStates();
		// var rowsCount = dimensions[0];
		// var colsCount = dimensions[1];
		// var rowRemark = [];
		// var rowRemarkLen = 0;
		// var remarkHTML = '';

// // console.log('updateRemark');
// // console.log('rowsCount ', rowsCount);
// // console.log('colsCount ', colsCount);

		// for(var row= 0, rowStates=[]; row<rowsCount; ++row){
			// rowRemark = [];
			// rowStates = sheetStates[row];
			// for(var col=0; col<colsCount; ++col){
				// if(rowStates[col]===0 && rowStates[col-1]===1){
					// rowRemark[rowRemarkLen-1] += (col<=10?'0':'')+col+':00';
				// }else if(rowStates[col]===1 && (rowStates[col-1]===0 || rowStates[col-1]===undefined)){
					// rowRemarkLen = rowRemark.push((col<=10?'0':'')+col+':00-');
				// }
				// if(rowStates[col]===1 && col===colsCount-1){
					// rowRemark[rowRemarkLen-1] += '00:00';
				// }
			// }
			// remarkHTML = rowRemark.join("，");
			// sheet.setRemark(row,remarkHTML==='' ? sheet.getDefaultRemark() : remarkHTML);
		// }
	}

	function vistaCalendario() {
		$('#vistaAmpliada').modal('show').find('#ModalContent').html($('#divCalendario').html());
	}
</script>