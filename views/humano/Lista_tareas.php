<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Lista_tareas-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($tareas);
// echo "<pre>";print_r($permisos);die;
// echo "<pre>";print_r($parametros);die;

$acceso_valido_planeacion = $objetos->ValidarAccesoDirecto('planeacion');
$acceso_valido_cierre = $objetos->ValidarAccesoDirecto('cierre');
?>

<style type="text/css">
	body{
		overflow-x: hidden;
	}

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    textarea {
        resize: none;
    }
</style>
</div>
<?php
    Modal::begin([
        'id' => 'myModal',
        'header' => '',
        'footer' => '',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);

    echo "<div id='updateModalContent'></div>";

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
                <div class="panel-body">
                    <?php
                    	if(isset($parametros['url'])){
							echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Listado ordenes '.$parametros['proceso'].'</label>', base64_decode($parametros['url']).'&data='.$parametros['model'], ['class' => 'btn btn-default']);
                    	}else{
                     		echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Listado solicitudes</label>', ['listadosolicitudtrabajorrhh'], ['class' => 'btn btn-default']);

							echo '&nbsp';

							if($acceso_valido_planeacion == 'S'){
								echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Planeacion OT</label>', ['planeacionrrhh'], ['class' => 'btn btn-default']);
							}

							if($acceso_valido_cierre == 'S'){
								echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Cierre OT</label>', ['cierrerrhh'], ['class' => 'btn btn-default']);
							}
						}
                    ?><br><br>
                    <div class="panel panel-default">
                      <div class="panel-heading"><label>LISTA TAREAS</label></div>
                      <div id="div_lista_tareas" class="panel-body">                      
                        <?=Yii::$app->controller->renderPartial('tablaTareas', array('envio'=> true, 'metodo' => $metodo, 'filtro' => $filtro, 'permisos' => $permisos));?>
                      </div>
                    </div>

                    <div class="panel panel-default">
						<?php if(isset($parametros['id_orden_trabajo'])){?>
							<div class="panel-heading"><label>EDICIÓN TAREAS ORDEN TRABAJO #<?=$parametros['id_orden_trabajo']?></label></div>
						<?php }else{?>
							<div class="panel-heading"><label>CREACIÓN SOLICITUD TRABAJO</label></div>
						<?php }?>
                      <div class="panel-body">
                        <table id="TareaSolicitud" class="table table-hover table-striped" style="font-size:<?=Yii::$app->params['tamanio_letra_tabla']?>">
                            <thead>
                                <tr>
                                    <th class="text-center"><label>Activo</label></th>
                                    <th class="text-center"><label>Tarea</label></th>
                                    <th class="text-center"><label>Fecha inicio</label></th>
                                    <th class="text-center"><label>Tiempo ejecución</label></th>
									<th class="text-center"><label>Política mantenimiento</label></th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                        <div class="col-md-12 clearfix"><br/></div>

						<?php if($permisos[28]){ ?>
							<label><b>asignación empleados</label></b><br>
							<div class="panel panel-default">
								<div class="panel-body">
									<?php
										for($e=0;$e<Yii::$app->params['empleadosxtarea'];$e++){
											?>
												<div class="col-md-2 col-xs-12"><label><b>empleado <?=($e+1)?></b></label></div>
												<div class="col-md-10 col-xs-12">
													<?php
														echo Select2::widget([
															'id' => 'id_empleado-'.$e,
															'name' => 'id_empleado-'.$e,
															'data' => $array_empleados,
															'language' => 'es',
															'options' => [
																'placeholder' => 'Seleccione empleado ...',
																'data-id' => 'Empleado '.($e+1),
															],
															'pluginOptions' => ['allowClear' => true],
															'pluginEvents' => [
															   "select2:select" => "function() {
																	data = [];
																	data['success'] = 0;
																	if(validarOtrosEmpleados(this.id, this.value) == 'N'){
																		$(this).val('').trigger('change');
																		data['msg'] = '<label>La persona que desea asignar como empleado ".($e+1)." ya esta asignado</label>';
																		lanzaRespuesta('CREACIÓN DE TAREAS', data);
																	}
																}",
															   "select2:unselect" => "function() {

																}" 
															]
														]);
													?>
												</div>
												<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
									<?php }?>
								</div>
							</div>
						<?php }?>

                        <div class="col-md-12 clearfix"><br/></div>
                        <label><b>Observaciones</label></b><br><textarea id = "observacion" name = "observacion" class="form-control"></textarea>
                      </div>
                    </div>
                    <div class="text-right">
						<?php if(isset($parametros['id_orden_trabajo'])){?>
							<button id="BtAgregar" class="btn btn-primary" data-toggle = "tooltip" data-placement = "top" data-html = "true" title = "<label>Agregar tareas seleccionada(s) a la orden de trabajo</label>"><label>Agregar tareas a orden de trabajo</label></button>
						<?php }else{?>
							<? if($permisos[28]){ ?>
								<button id="BtCrearAll" class="btn btn-warning" data-toggle = "tooltip" data-placement = "top" data-html = "true" title = "<label>Crear solicitud por cada tarea seleccionada</label>"><label>Crear solicitud por tareas</label></button>
							<?php }?>
							<button id="BtCrear" class="btn btn-primary" data-toggle = "tooltip" data-placement = "top" data-html = "true" title = "<label>Crear solicitud con todas las tareas seleccionada</label>"><label>Crear solicitud</label></button>
						<?php }?>
                    </div><br>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	var titulo_msj = '<label>Creación Solicitud</label>';
	$(document).ready(function(){
		$('#BtCrear').click(function () {
			var $btn = $('#BtCrear').button('loading');
			var resp = [];
			if( $('#TareaSolicitud tbody tr').length == 0){
				resp['msg'] = '<label>La solicitud debe tener al menos una tarea.</label>'
				lanzaRespuesta('<label>'+titulo_msj+'</label>', resp);
				$btn.button('reset');
				return false;
			}

			var lista_tareas = '';
			$('#TareaSolicitud tbody tr').each(function() {
				lista_tareas+= this.id+";";
			});

			var array_empleados = [];
			for(var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {
				if(validarOtrosEmpleados($('#id_empleado-'+e).attr('id'), $('#id_empleado-'+e).val()) == 'N'){
					data.msg = '<label>La persona que desea asignar como empleado '+(e+1)+' ya esta asignado</label>';
					lanzaRespuesta(titulo_msj, data);
					$btn.button('reset');
					$('#loading').addClass('hide');
					return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				}else{
					array_empleados[array_empleados.length] = $('#id_empleado-'+e).val();
				}
			}

			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcreacionsolicitudtrabajorrhh'?>',
				type: 'post',
				dataType: "json",
				data: {'tareas' : lista_tareas, 'observacion': $('#observacion').val(), array_empleado: array_empleados},
				success: function (data) {
					lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
					$btn.button('reset');
					if(data.success == 1){
						$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');  
					}
				}
			});
		});

		$('#BtCrearAll').click(function () {
			var $btn = $('#BtCrearAll').button('loading');
			var resp = [];
			if( $('#TareaSolicitud tbody tr').length == 0){
				resp['msg'] = '<label>La solicitud debe tener al menos una tarea.</label>'
				lanzaRespuesta('<label>'+titulo_msj+'</label>', resp);
				$btn.button('reset');
				return false;
			}

			var lista_tareas = '';
			$('#TareaSolicitud tbody tr').each(function() {
				lista_tareas+= this.id+";";
			});

			var array_empleados = [];
			for(var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {
				if(validarOtrosEmpleados($('#id_empleado-'+e).attr('id'), $('#id_empleado-'+e).val()) == 'N'){
					data.msg = '<label>La persona que desea asignar como empleado '+(e+1)+' ya esta asignado</label>';
					lanzaRespuesta(titulo_msj, data);
					$btn.button('reset');
					$('#loading').addClass('hide');
					return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				}else{
					array_empleados[array_empleados.length] = $('#id_empleado-'+e).val();
				}
			}

			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcreacionmultiplesolicitudtrabajorrhh'?>',
				type: 'post',
				dataType: "json",
				data: {'tareas' : lista_tareas, 'observacion': $('#observacion').val(), array_empleado: array_empleados},
				success: function (data) {

					// console.log(data);
					if(!Array.isArray(data.msg)){
						lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
						return false;
					}

					var mensaje = '<label>Proceso de creación exitoso.</label><br/>';
					$.each(data.msg, function(key, value) {
						mensaje+= '<label><em>'+value+'</em></label><br/>';
					});
					data['msg'] = mensaje;

					lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
					$btn.button('reset');
					if(data.success == 1){
						$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');  
					}
				}
			});
		});

		$('#BtAgregar').click(function () {
			var $btn = $('#BtAgregar').button('loading');
			var resp = [];
			if( $('#TareaSolicitud tbody tr').length == 0){
				resp['msg'] = '<label>Se debe agregar por lo menos una tarea.</label>'
				lanzaRespuesta('<label>'+titulo_msj+'</label>', resp);
				$btn.button('reset');
				return false;
			}

			var lista_tareas = '';
			$('#TareaSolicitud tbody tr').each(function() {
				lista_tareas+= this.id+";";
			});

			var array_empleados = [];
			for(var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {
				if(validarOtrosEmpleados($('#id_empleado-'+e).attr('id'), $('#id_empleado-'+e).val()) == 'N'){
					data.msg = '<label>La persona que desea asignar como empleado '+(e+1)+' ya esta asignado</label>';
					lanzaRespuesta(titulo_msj, data);
					$btn.button('reset');
					$('#loading').addClass('hide');
					return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				}else{
					array_empleados[array_empleados.length] = $('#id_empleado-'+e).val();
				}
			}

			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fagregartareaotrrhh'?>',
				type: 'post',
				dataType: "json",
				data: {'tareas' : lista_tareas, 'observacion': $('#observacion').val(), array_empleado: array_empleados, 'id_orden_trabajo' : <?=isset($parametros['id_orden_trabajo'])?$parametros['id_orden_trabajo']:'0'?>, 'proceso' : '<?=isset($parametros['proceso'])?$parametros['proceso']:"0"?>'},
				success: function (data) {
					lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
					$btn.button('reset');
					if(data.success == 1){
						$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="redireccionar()">Cerrar</button>');  
					}
				}
			});
		});
	});

	$(document).on('ready pjax:end', function(event) {
		$("#TareaSolicitud tbody tr").each(function (index) {
			$("#chk_"+this.id).hide();
			$("#chk_"+this.id).attr('checked', false);
			$("button#"+this.id).hide();
		});
	})

	function AgregarAll(){
		var data = [];
		var lista_aprobar = '';

		$("#div_lista_tareas table tbody input:checkbox:checked").each(function (index) {
			var datos;var obj = [];

			lista_aprobar+= $(this).attr('id').replace('chk_','')+';';
			// datos = $(this).attr('data-model').replace('{','').split(',');
			datos = $(this).attr('data-model').replace('{','').split('","');
			$.each(datos, function(key, data) {
				// console.log(data);
				campo = data.split(':')[0].replace(/"/g,'');
				valor = data.split(':')[1].replace(/"/g,'');
				if(campo == "id_tarea"){
					id_tarea = valor;
				}
				if(campo == "fecha_inicio"){
					fecha_inicio = valor.split(' ')[0];
				}
				if(campo == "id_activo"){
					id_activo = valor;
				}
				if(campo == "codigo"){
					codigo = valor;
				}
				if(campo == "tarea"){
					tarea = valor;
				}
				if(campo == "tiempo_solicitud"){
					tiempo_solicitud = data.split(':')[1].replace(/"/g,'')+':'+data.split(':')[2].replace(/"/g,'');
				}			
				if(campo == "politica"){
					politica = valor;
				}
			});

			obj.push({
				'id_tarea' : id_tarea,
				'id_activo' : id_activo,
				'codigo' : codigo,
				'tarea' : tarea,
				'fecha_inicio' : fecha_inicio,
				'tiempo_ejecucion' : tiempo_solicitud,
				'politica' : politica,
			});
			obj = obj[0];

			AgregaSolicitud(obj);
		});

		if(lista_aprobar == ''){
			data['success'] = 0;
			data['msg'] = '<label>Debe elegir por lo menos una tarea.</label>';
			lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
			return false;
		}
	}

	function AgregaSolicitud(obj){
		validacion = 'S';
		$('#TareaSolicitud tbody tr').each(function() {
			if(this.id == obj.id_tarea){
				validacion = 'N';
			}

			if($(this).context.attributes["data-id"].value == obj.id_tarea_politica && 
				$(this).context.attributes["data-activo"].value == obj.id_activo &&
				$(this).context.attributes["data-zmq"].value == obj.id_zona_maquina
			){
				validacion = 'N';
			}
		});

		data = [];
		if(validacion == 'N'){
			data['msg'] = '<label>La tarea '+obj.tarea+' ya existe en la solicitud</label>';
			lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
			return false;
		}

		// Validar que no haya tareas preventivas anteriores que esten pendientes
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvalidarincluirtareapreventiva'?>',
			type: 'post',
			async: false,
			dataType: "json",
			data: {'id_tarea' : obj.id_tarea},
			success: function (data) {
				console.log(data.nro_tareas);
				if(data.success == 0 || data.nro_tareas > 0){
					lanzaRespuesta(titulo_msj, data, false);
					validacion = 'N';
				}
			}
		});	
		if(validacion == 'N'){
			return false;
		}

		tiempo_caracterizacion = obj.tiempo_caracterizacion?obj.tiempo_caracterizacion:obj.tiempo_ejecucion;
		var fila = '<tr id = "'+obj.id_tarea+'" data-id = "'+obj.id_tarea_politica+'" data-activo = "'+obj.id_activo+'" data-zmq = "'+obj.id_zona_maquina+'" class="text-center"><th scope="row" class="text-center">'+obj.codigo+'</th><td id = "novedad">'+obj.tarea+'</td><td id = "">'+obj.fecha_inicio.split(' ')[0].replace(/"/g,'')+'</td><td id = "">'+tiempo_caracterizacion+'</td><td id = "">'+obj.politica+'</td><th class="text-center"><span id = "'+obj.id_tarea+'" class="glyphicon glyphicon-remove text-danger" aria-hidden="true" onclick="quitar_tarea(this.id)"></span></th></tr>';
		$('#TareaSolicitud tbody').append(fila);

		$("#chk_"+obj.id_tarea.trim()).hide();
		$("#chk_"+obj.id_tarea.trim()).attr('checked', false);
		$("button#"+obj.id_tarea.trim()).hide();
		$("#tabla_partes tbody tr").removeClass('danger');

		data['success'] = 1;
		data['msg'] = '<label>Tarea(s) agregada(s) a la solicitud correctamente</label>';
		lanzaRespuesta('<label>'+titulo_msj+'</label>', data, false);
		return false;
	}

	var id_borrar = '';
	function quitar_tarea(id_fila){
		id_borrar = id_fila;
		lanzaConfirmacion('<label>'+titulo_msj+'</label>','<label>Realmente desea eliminar ésta tarea.</label>', 'eliminar()');
	}

	function eliminar(){
		$("#chk_"+id_borrar).show();
		$("button#"+id_borrar).show();

		$("#TareaSolicitud tbody #"+id_borrar).remove();
		id_borrar = '';
		$('#myModal').modal('hide');
	}

	function validarOtrosEmpleados(id, valor){
		valido = 'S'
		for (var i = 0; i <= <?=Yii::$app->params['empleadosxtarea']?>; i++) {	
			if($("#id_empleado-"+i).val() && $("#id_empleado-"+i).val() == valor && $("#id_empleado-"+i).attr('id') != id){
				valido = 'N';
			}
		}
		return valido;
	}

	function redireccionar(){
		$('#loading').removeClass('hide');
		window.location.href = "<?=base64_decode($parametros['url']).'&data='.$parametros['model']?>";
	}
</script>