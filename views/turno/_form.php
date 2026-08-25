<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\file\FileInput;
use kartik\date\DatePicker;
use kartik\widgets\TimePicker;

use kartik\widgets\SwitchInput;	// https://packagist.org/packages/kartik-v/yii2-widgets


/* @var $this yii\web\View */
/* @var $model app\models\Turno */
/* @var $form yii\widgets\ActiveForm */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-activo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($array_equipos);die;
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

// echo "<pre>array_asociacion_tiedesc = ";print_r($array_asociacion_tiedesc);die;
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }
    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    input {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

	#Thorario.scheduler, #Thorario.scheduler tr, #Thorario.scheduler th, #Thorario.scheduler td {
		border: 1px solid #ddd !important;
		height: 25px;
		line-height: 25px;
	}

	#Thorario td.scheduler-active {
		background-color: #606060 !important;
	}

	a.scheduler-reset{
		color:#ffffff;
		background-color: #d9534f;		
		border-color: #d43f3a;
		border-radius: 4px;
		text-transform: uppercase !important;		
		cursor: pointer;
		text-decoration: none;	
		font-size: 0.75em !important;
		text-align: center;
		min-width: 115px !important;
		width: 115px !important;
		min-height: 20px !important;
		height: 20px !important;
		position: inherit;
		top: 2.6px !important;
	}
	
	.scheduler-tips{
		font-size: 0.75em !important;
		text-transform: uppercase !important;
		padding: 3px 10px;
		font-weight:bold;
	}
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>

                    <div class="row clearfix"><br/></div>
                    <div class="col-md-12 col-xs-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>
                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                                <input type="text" id="tiemposdescanso" name="tiemposdescanso">
                            </div>
                            
							<div class = "col-md-12 col-xs-12">
                                <div class="col-md-3 col-xs-12">
                                    <?php
                                        if(empty($model->codigo) || isset($permisos[11])){
                                            echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);

                                        }else{
                                            echo Html::label('Código'.' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Para editar el código debe tener el permiso y no ser parte del sistema"></span>', 'codigo');
                                            echo Html::label(strtoupper($model->codigo), 'codigo', ['class' => "form-control"]);
                                        }
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-7 col-xs-12">
                                    <?php
                                        echo $form->field($model, 'nombre')->textInput(['maxlength' => true]);                                        
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
								<div class="col-md-2 col-xs-12">
									<?php
										echo $form->field($model, 'activate')->widget(Select2::classname(), [
											'data' => Yii::$app->params['estado_registro'],
											'language' => 'es',
											'options' => ['placeholder' => 'Seleccione estado ...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
								
								
								<div class="col-md-12 col-xs-12"></div>
								
								<div class="col-md-2 col-xs-12">
									<?php
										echo $form->field($model, 'franja_horaria')->widget(SwitchInput::classname(), [
											'type' => SwitchInput::CHECKBOX,
											'pluginOptions'=>[
												'onText'=>'SI',
												'offText'=>'NO',
												'size' => 'mini',
												'onColor' => 'success',
												'offColor' => 'danger',
												'handleWidth'=>60,
											],
										]);
									?>
								</div>
								
                            </div>

                            <div class = "col-md-12 col-xs-12">  
								<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
								<div class="col-md-12 col-xs-12">
									<div class="col-md-11 col-xs-12"><label><b>Tiempo disponible</b></label></div>
									<div class="panel panel-default col-md-12 col-xs-12"><br>
										<div class="col-md-3 col-xs-12">
											<?= $form->field($model, 'hora_inicio')->widget(TimePicker::classname(), [
												'options' => [
													'placeholder' => 'Seleccione fecha',
													'titulo' => $model->getAttributeLabel('hora_inicio'),
													// 'readonly' => true,
												],
												'disabled' => false,
												'language' => 'es',
												'size' => 'xs',
												'pluginOptions' => [
													'showSeconds' => false,
													'showMeridian' => false,
													'minuteStep' => 60/Yii::$app->params['nro_divisiones_hora_calendario'],
													'secondStep' => 60,
													// 'template' => true,
												],
												'pluginEvents' => [
													"show" => "function(e) {  console.log('show') }",
													"hide" => "function(e) {  console.log('hide') }",
													"update" => "function(e) {  console.log('update') }",
													"change" => "function(e) {
														// var data = [];
														// if(diasEntreTiempos($('#turno-hora_fin').val()+':00', $('#turno-hora_inicio').val()+':00')<0){
															// data['success']=0;
															// data['msg']='<label>La hora fin tiempo disponible <em><u>'+$('#turno-hora_fin').val()+'</u></em> no puede ser menor que la hora inicio tiempo disponible <em><u>'+$('#turno-hora_inicio').val()+'</u></em></label>';
															// lanzaRespuesta(titulo_msg, data);return false;
														// }
													}",
												],
											]);
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
										
										<div class="col-md-1 col-xs-12 text-center">
											<br/><span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
										</div>

										<div class="col-md-3 col-xs-12">
											<?= $form->field($model, 'hora_fin')->widget(TimePicker::classname(), [
												'options' => [
													'placeholder' => 'Seleccione fecha',
													'titulo' => $model->getAttributeLabel('hora_fin'),
													// 'readonly' => true,
												],
												'disabled' => false,
												'language' => 'es',
												'size' => 'xs',
												'pluginOptions' => [
													'showSeconds' => false,
													'showMeridian' => false,
													'minuteStep' => 60/Yii::$app->params['nro_divisiones_hora_calendario'],
													'secondStep' => 60,
													// 'template' => true,
												],
												'pluginEvents' => [
													"show" => "function(e) {  console.log('show') }",
													"hide" => "function(e) {  console.log('hide') }",
													"update" => "function(e) {  console.log('update') }",
													"change" => "function(e) {
														// var data = [];
														// if(diasEntreTiempos($('#turno-hora_fin').val()+':00', $('#turno-hora_inicio').val()+':00')<0){
															// data['success']=0;
															// data['msg']='<label>La hora fin tiempo disponible <em><u>'+$('#turno-hora_fin').val()+'</u></em> no puede ser menor que la hora inicio tiempo disponible <em><u>'+$('#turno-hora_inicio').val()+'</u></em></label>';
															// lanzaRespuesta(titulo_msg, data);return false;
														// }
													}",
												],
											]);
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>

										<div class="col-md-5 col-xs-12">
											<div class="alert alert-warning" role="alert">
												<label>
													<span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span> El formato deber ser <em><u>hora militar</u></em>.
													<br/><span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span> Los intervalos de minutos deben ser <em><u>cada <?=60/Yii::$app->params['nro_divisiones_hora_calendario']?>. </u>
													<br/><small>Por ejemplo:</small><br/>
													<?php
														for($h = 0; $h < 60;){
															echo '<li>00:'.($h<10?'0'.$h:$h).'</li>';
															$h=$h+(60/Yii::$app->params['nro_divisiones_hora_calendario']);
														}
													?>
													</em>
													<br/><span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span> Si se desea digitar 24:00 se debe poner 00:00
												</label>
											</div>
										</div>
									</div>
								</div>
                            </div>

							<div class="col-md-12 col-xs-12">
								<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
								<div class="col-md-12 col-xs-12">
									<div class="col-md-11 col-xs-12"><label><b>Tiempos descanso</b></label></div>
									<div id="NTiemDesc" onclick="CrearTiemDesc()" class="col-md-1 col-xs-2 btn-default btn btn-sm text-right">
										<span class="glyphicon glyphicon-plus" title="Agregar Tiempo"></span> <label>Agregar</label>
									</div>
									<div id="DivTiemDesc" class="panel panel-default col-md-12 col-xs-12"><br></div>
								</div>
							</div>

							<div class="col-md-12 col-xs-12">
								<table id="Thorario"></table>
								<div id="log" class="log"></div>
							</div>

							<div class="col-md-12 col-xs-12"><hr></div>

                            <div class = "col-md-12 col-xs-12">
                                <div class="form-group col-md-12 col-xs-12 text-right">
                                    <?= Html::submitButton('Guardar', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
                                </div>
                            </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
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
?>

<script type='text/javascript' src="https://rawgit.com/RobinHerbots/jquery.inputmask/3.x/dist/jquery.inputmask.bundle.js"></script>
<!--https://www.jqueryscript.net/demo/appointment-week-view-scheduler/-->
<link href="../plugins/appointment-week-view-scheduler/src/css/scheduler.css" rel="stylesheet" />
<script src="../plugins/appointment-week-view-scheduler/src/js/scheduler.js"></script>

<script type="text/javascript">
    var titulo_msg = '<label>CREACIÓN TURNO</label>';
	var elementos = 1;
	var array_asociacion_tiedesc = <?php echo json_encode($array_asociacion_tiedesc, JSON_FORCE_OBJECT)?>;
	var data = [];
	var division_hora = <?=Yii::$app->params['nro_divisiones_hora_calendario']?>;
	function log(msg) {
		// $('#log').prepend('<p>' + ++log.line + ': ' + msg + '</p>');
		// console.log($('#Thorario').scheduler('val'));
	}

    $(function() {
		log.line = 0;
		$('#Thorario').scheduler({
			accuracy: division_hora,
			footer: false,
			disabled: true,
			locale: 'es',
			// // Horas seccionadas
			// data: {
				// 2: [0,1,2,3,4,5],
				// 3: [10,11,12,13],
				// 4: [10,11,12,13]
			// },			
			onRender: function () {
			  log('Init');
			},
			onDragStart: function (d) {
			  log('Drag Start');
			},
			onDragMove: function (d) {
			  log('Drag Move');
			},
			onDragEnd: function (d) {
			  log('Drag End');
			},
			onSelect: function (d) {
			  log('Selected');
			}
		});

		$(".scheduler-tips").addClass('alert alert-info');
		$(".scheduler-tips").attr('role','alert');

        // Validar su hay asociaciones
        if(array_asociacion_tiedesc){
            $.each(array_asociacion_tiedesc, function(key, value) {
                CrearTiemDesc(value);
            });
        }else{ CrearTiemDesc(); }

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if(!$(this).attr('data-datepicker-source') && !$(this).attr('data-krajee-datetimepicker') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

        // //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
				// // $(".datepicker").datepicker("hide");
				$(".datetimepicker").hide();
            });
            $(this).focus();
        });

        $("#enviar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');

            respuesta=ValidarTiemDesc();
            if(respuesta){ 
                data['success']=0;
                data['msg']=respuesta;
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
            $(".panel-body input, select").each(function() {
                if($(this).attr('aria-required') == 'true' && !$(this).val()){
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });

            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //validar que se no haya errores en datos digitados segun modelo
            var datos_completos = 'S';
            $(".help-block").each(function() {
                if($(this).html()){
                    datos_completos = 'N';
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>La información digitada es incorrecta</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

			//capturar datos tiemposdescanso
			var datos_tiemposdescanso = ''; var i = 1;
			$("#DivTiemDesc").find(':input').each(function() {
				if($(this).val()){
					datos_tiemposdescanso+= $(this).val()+'||';
				}
				if(i++ == 3){
					i = 1;
					datos_tiemposdescanso = datos_tiemposdescanso.slice(0, -2)+'<|>';
				}
			});
			$('#tiemposdescanso').val(datos_tiemposdescanso);

// event.preventDefault();
// $btn.button('reset');
// $('#loading').addClass('hide');

            //validar que no haya un tipo de documento con el mismo código
            if($("#turno-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=turno%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#turno-codigo").val(), 'edicion': '<?=$model->id_turno?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>Ya existe un turno con el mismo código.</label>';  
                            event.preventDefault();
                            $btn.button('reset');
                            $('#loading').addClass('hide');
                            lanzaRespuesta(titulo_msg, data);return false;
                        }else{
                            $btn.button('reset');
                            $('#loading').removeClass('hide');
                        }
                    }
                });
            }
            $btn.button('reset');
        });

		var intervalos = [];
		for(i=0; i<60; ){
			intervalos[intervalos.length]=i+' - '+(i+60/parseInt(division_hora));
			i=i+60/parseInt(division_hora);
		}

		// $("#turno-hora_inicio").on('changeTime.timepicker', function(e) {
			// // var hours = e.time.hours;
			// // var minutes = e.time.minutes;
			// // console.log(hours,' ',minutes)
			// llenarCalendario();
		// });

		$("#turno-hora_inicio").blur(function() {
			var objhora = this;
			var valorhora = this.value.split(':');
			$.each(intervalos, function(key, value) {
				var lim = value.split(' - ');
				if(valorhora[1]>=lim[0] && valorhora[1]<lim[1]){
				$(objhora).timepicker('setTime', valorhora[0]+':'+lim[0]);
				}
			});
			llenarCalendario();
		});

		$("#turno-hora_fin").blur(function() {
			var objhora = this;
			var valorhora = this.value.split(':');
			$.each(intervalos, function(key, value) {
				var lim = value.split(' - ');
				
				if(valorhora[1]>=lim[0] && valorhora[1]<lim[1]){
				$(objhora).timepicker('setTime', valorhora[0]+':'+lim[0]);
				}
			});
			llenarCalendario();
		});

		$(".finiTieDes").change(function() {
			llenarCalendario();
		});

		$(".ffinTieDes").change(function() {
			llenarCalendario();
		});

		llenarCalendario();
	});

    function CrearTiemDesc(valores=null) {
        var valido = 'S';
        var respuesta = ValidarTiemDesc();
        if(respuesta){
            valido = 'N';
        }

        if(valido == 'S'){
			var nombre='';hora_inicio='';hora_fin='';
			if(valores){
				nombre=valores['nombre'];hora_inicio=valores['hora_inicio'];hora_fin=valores['hora_fin'];
			}

            var cadena = '<div class = "col-md-12 col-xs-12" id='+elementos+'>';
			cadena+= '<div class="col-md-8 col-xs-12"><label>Nombre</label><br/><input type="text" id="nombre" name="nombre[]" value="'+nombre+'" class="form-control nombreTieDes" placeholder = "digite nombre tiempo descanso"></div>';
			cadena+= '<div class="col-md-3 col-xs-12"><label>Horario</label><br/>';
			cadena+= '<div class="col-md-6 col-xs-12"><input type="text" id="fini" name="fini[]" value="'+hora_inicio+'" class="form-control finiTieDes" onchange = "llenarCalendario()" placeholder = "hr inicio"></div>';
			cadena+= '<div class="col-md-6 col-xs-12"><input type="text" id="ffin" name="ffin[]" value="'+hora_fin+'" class="form-control ffinTieDes" onchange = "llenarCalendario()" placeholder = "hr fin"></div>';
			cadena+= '</div>';
            cadena+= '<div class="col-md-1 col-xs-1"><br/><span onclick="QNtiemdesc(this)" data-id = "'+elementos+'" class="glyphicon glyphicon-remove text-danger btn" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Eliminar tiempo descanso</label>" aria-hidden="true"></span></div>';
			cadena+= '<div class="col-md-12 col-xs-12 clearfix"><hr/></div>';
            cadena+= '</div>';
            $("#DivTiemDesc").append(cadena);
            elementos++;
        }else{
			data['success'] = 0;
            data['msg'] = respuesta;
            lanzaRespuesta(titulo_msg, data);
        }

		$('.finiTieDes').inputmask("hh:mm", {
			placeholder: "hh:mm", 
			insertMode: true,
			greedy: false,
			showMaskOnHover: true,
			// hourFormat: 12
			// onBeforePaste: function (pastedValue, opts) {
			  // pastedValue = pastedValue.toLowerCase();
			  // return pastedValue.replace("mailto:", "");
			// },
			// definitions: {
			  // '*': {
				// validator: "[0-9A-Za-z!#$%&'*+/=?^_`{|}~\-]",
				// casing: "lower"
			  // }
			// }
		});
	  
		$('.ffinTieDes').inputmask("hh:mm", {
			placeholder: "hh:mm", 
			insertMode: true,
			greedy: false,
			showMaskOnHover: true,
		});
	  
		$('[data-toggle="tooltip"]').tooltip();
	}

	function ValidarTiemDesc(){
		var msg = '';
		$(".nombreTieDes").each(function(){
			//validacion para caracteres especiales
			var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
			if(!patron.test(this.value)){
				msg = '<label>La nombre tiempo descanso tiene caracteres no válidos</label>';
			}

			if(this.value == '')
				msg = '<label>Dígite el nombre tiempo descanso</label>';
		});
		if(msg != ''){
			return msg;
		}

		var array_fecha_inicio = [];
		$(".finiTieDes").each(function(){
			if(this.value == ''){
				msg = '<label>Dígite la hora inicio tiempo descanso</label>';
			}else{
				var hora_inicio = $('#turno-hora_inicio').val()+':00';
				// console.log(this.value+':00',' ',hora_inicio)
				// console.log(' finiTieDes diasEntreTiempos ', diasEntreTiempos(this.value+':00', hora_inicio));
				if(!diasEntreTiempos(this.value+':00', hora_inicio)){
					msg = '<label>La hora inicio tiempo descanso <em><u>'+this.value+'</u></em> no es válida</label>';
				}
				// if(diasEntreTiempos(this.value+':00', hora_inicio) < 0){
					// msg = '<label>La hora inicio tiempo descanso <em><u>'+this.value+'</u></em> no puede ser menor que la hora fecha inicio <em><u>'+hora_inicio+'</u></em> disponible</label>';
				// } else {
					array_fecha_inicio[array_fecha_inicio.length] = this.value;
				// }
			}
		});
		if(msg != ''){
			return msg;
		}

		var array_fecha_fin = [];
		$(".ffinTieDes").each(function(){
			if(this.value == ''){
				msg = '<label>Dígite la hora fin tiempo descanso</label>';
			}else{
				var hora_fin = $('#turno-hora_fin').val()+':00';
				// console.log(this.value+':00',' ',hora_fin)
				// console.log('ffinTieDes diasEntreTiempos ', diasEntreTiempos(this.value+':00', hora_fin));
				if(!diasEntreTiempos(hora_fin, this.value+':00')){
					msg = '<label>La hora fin tiempo descanso <em><u>'+this.value+'</u></em> no es válida</label>';
				}
				// if(diasEntreTiempos(hora_fin, this.value+':00') < 0){
					// msg = '<label>La hora fin tiempo descanso <em><u>'+this.value+'</u></em> no puede ser mayor que la hora fecha fin disponible <em><u>'+hora_fin+'</u></em></label>';
				// } else {
					array_fecha_fin[array_fecha_fin.length] = this.value;
				// }
			}
		});
		if(msg != ''){
			return msg;
		}

		$.each(array_fecha_inicio, function(key, value) {
			if(diasEntreTiempos(array_fecha_fin[key]+':00', value+':00') < 0){
				msg = '<label>La hora inicio <u><em>'+value+'</em></u> no puede ser mayor a la hora fin <u><em>'+array_fecha_fin[key]+'</em></u></label>';
			}
		});
		if(msg != ''){
			return msg;
		}
	}

	function QNtiemdesc(obj){
		id_borrar = $(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar este tiempo descanso</label>', 'eliminar('+id_borrar+')');
	}

	function eliminar(id_eliminar){
		$("#"+id_eliminar).remove();
		llenarCalendario()
		$('#myModal').modal('hide');
	}

	function llenarCalendario(){
		// Obtener tiempo disponible
		var parteshi =	$('#turno-hora_inicio').val().split(':');
		hi = (parseFloat(parteshi[0]) + (parseFloat(parteshi[1])/60))*division_hora;
		
		var parteshf =	$('#turno-hora_fin').val().split(':');
		hf = ((parseFloat(parteshf[0]) + (parseFloat(parteshf[1])/60))*division_hora);

// console.log('parteshi ', parteshi)
// console.log('hi ',parteshi[0]);
// console.log('mi ',parteshi[1]);
// console.log('hi ', hi)

// console.log('parteshf ', parteshf)
// console.log('hf ',parteshf[0]);
// console.log('mf ',parteshf[1]);
// console.log('hf ', hf)

		var array_disponible = [];
		// Si la hora inicio esta en el mismo dia
		if(hi <= hf){
			for(h=hi; h<hf; h++){
				array_disponible[array_disponible.length] = h;
			}
		}else{
			// Se marca resto del dia
			for(h=hi; h<(24*division_hora); h++){
				array_disponible[array_disponible.length] = h;
			}

			// Se marca horas del nuevo dia
			for(h=0; h<hf; h++){
				array_disponible[array_disponible.length] = h;
			}
		}
		// console.log('array_disponible ',array_disponible)

		// Descartar tiempo descanso
		var array_descanso = [];	
		$("#DivTiemDesc div").each(function() {
			if($(this).context.attributes.id){
				$("div#"+$(this).context.attributes.id.value).find(':input').each(function() {
					if($(this).context.attributes.id.value == 'fini'){
						hi = $(this).val();
					}
					if($(this).context.attributes.id.value == 'ffin'){
						hf = $(this).val();
					}
				});	

				var fi_partes =	hi.split(':');
				fi_desc = (parseFloat(fi_partes[0]) + (parseFloat(fi_partes[1])/60))*division_hora;

				var ff_partes =	hf.split(':');
				ff_desc = ((parseFloat(ff_partes[0]) + (parseFloat(ff_partes[1])/60))*division_hora);

				for(h=fi_desc; h<ff_desc; h++){
					array_descanso[array_descanso.length] = h;
				}
			}
		});
		// console.log('array_descanso ',array_descanso);
		var array_horas = array_disponible.filter(x => array_descanso.indexOf(x) === -1);
		// console.log(array_horas);

		// Seleccionar horas
		$('#Thorario').scheduler('val', {
			1: array_horas,
			// 2: array_horas,
			// 3: array_horas,
			// 4: array_horas,
			// 5: array_horas,
			// 6: array_horas,
			// 7: array_horas,
		});
		
		// Modificar datos cronograma
		$("#Thorario > tbody > tr[data-index='1'] > td[data-day-toggle='1']").html('');
		$("#Thorario > thead > tr > th > div[class='scheduler-week-title']").html('');

		$("#Thorario > tbody > tr[data-index='2']").remove();
		$("#Thorario > tbody > tr[data-index='3']").remove();
		$("#Thorario > tbody > tr[data-index='4']").remove();
		$("#Thorario > tbody > tr[data-index='5']").remove();
		$("#Thorario > tbody > tr[data-index='6']").remove();
		$("#Thorario > tbody > tr[data-index='7']").remove();
	}

</script>