<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista creareditarfuec-fuec");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}
// echo "<pre>";print_r($array_fechas_contrato);die;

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

    select option, li {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    .btnQ{
        position: absolute;
        right: -8px;
    }

</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['lista'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>

                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'fecha_creacion')->hiddenInput(['value' => date('Y-m-d H:i:s')]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                                <?= $form->field($model, 'activate')->hiddenInput(['value' => 1]) ?>
                                <input type="hidden" name="id" value=<?=$model->id_fuec?>>
                                <input type="text" name="cant_rutas" id="cant_rutas" value=''>
                            </div>
                            <?php 
                            if($inicializar==1){ ?>
								<div class = "col-md-12">
									<div class="col-md-3">
										<?= $form->field($model, 'codigo')->textInput(['maxlength' => true]) ?>
									</div>
								</div>
                            <?php }else{ ?>
                                <div class= "hide">
                                    <?=$form->field($model, 'codigo')->hiddenInput(['value' => 'codigo'])?>
                                </div>
                            <?php } ?>

                            <div class = "col-md-12">
                               <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'id_contrato')->widget(Select2::classname(), [
                                            'data' => $array_contrato,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'nro de contrato..'],
                                            'pluginOptions' => [
                                                'allowClear' => false 
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    $('#contratante').html(array_contratante[this.value]);

													var fecha_inicio_fuec = array_fechas_contrato[this.value][0].split(' ');
													var fecha_fin_fuec = array_fechas_contrato[this.value][1].split(' ');
													$('#fuec-fecha_inicio_fuec').parent().kvDatepicker('setDate',fecha_inicio_fuec[0]);
													$('#fuec-fecha_fin_fuec').parent().kvDatepicker('setDate',fecha_fin_fuec[0]);

                                                    AgregarRutas(this.value);
                                                }",
                                            ]
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-6">
                                    <?php
                                        echo Html::label('Contratante').'<br/>';
                                        echo Html::label($array_contratante[$model->id_contrato], 'contratante', ['id' => 'contratante', 'name' => 'contratante', 'class' => 'form-control']);
                                    ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'id_activo')->widget(Select2::classname(), [
                                            'data' => $array_vehiculo,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione activo..'],
                                            'pluginOptions' => [
                                                'allowClear' => false 
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {  
                                                    AgregarConductores(this.value);
                                                }",
                                            ]
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12">
								<div class="col-md-3">
									<?= $form->field($model, 'fecha_inicio_fuec')->widget(DatePicker::classname(), [
										'options' => ['placeholder' => 'Seleccione fecha inicio fuec'],
										'readonly' => true,
										'language' => 'es',
										'pluginOptions' => [
											'format' => 'yyyy-mm-dd',
											'todayHighlight' => true,
											'autoclose' => true,
											'endDate' => 'now',
										],
										'pluginEvents' => [
										   "changeDate" => "function(e) {;
											}"
										]
									]);
									?>
								</div>
								<div class="col-md-3">
									<?= $form->field($model, 'fecha_fin_fuec')->widget(DatePicker::classname(), [
										'options' => ['placeholder' => 'Seleccione fecha fin fuec'],
										'readonly' => true,
										'language' => 'es',
										'pluginOptions' => [
											'format' => 'yyyy-mm-dd',
											'todayHighlight' => true,
											'autoclose' => true,
											// 'endDate' => 'now',
										],
										'pluginEvents' => [
										   "changeDate" => "function(e) {;
											}"
										]
									]);
									?>
								</div>
                                <div class="col-md-6">
                                    <?php
                                        echo $form->field($model, 'id_responsable')->widget(Select2::classname(), [
                                            'data' => $array_empleado,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione responsable del FUEC..'],
                                            'pluginOptions' => [
                                                'allowClear' => true 
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() { 
                                                }",
                                                "select2:unselect" => "function() {
                                                }",
                                            ]
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
							</div>

                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?php
                                        echo $form->field($model, 'id_convenio')->widget(Select2::classname(), [
                                            'data' => $array_convenios,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'convenio..'],
                                            'pluginOptions' => [
                                                'allowClear' => true 
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() { 
                                                }",
                                                "select2:unselect" => "function() {
                                                }",
                                            ]
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>
                            <div class="col-md-12 clearfix"><hr/></div>
                            <div class="col-md-11"><label><b>Rutas</b></label></div>

                            <?php if(isset($permisos[35])) { ?>
                                <div id="Nruta" onclick="CrearRuta()" class="col-md-1 btn-default btn btn-xs text-right">
                                    <span class="glyphicon glyphicon-plus" title="Agregar Ruta"></span> <label>Agregar</label>
                                </div>
                            <?php } ?>

                            <div id="DivRutas" class="panel panel-default col-md-12"><br>
                            </div>

                            <div class="col-md-12 clearfix"><hr/></div>

							<div id="" class="col-md-9"><label><b>Conductores</b></label></div>

							<?php if(isset($permisos[36])) { ?>
								<div id="Nruta" onclick="BorrarConductores()" class="col-md-2 btn-danger btn btn-xs text-right">
									<span class="glyphicon glyphicon-remove" title="Agregar Conductor"></span> <label>Borrar Todos</label>
								</div>

								<div id="Nruta" onclick="CrearConductor()" class="col-md-1 btn-default btn btn-xs text-right">
									<span class="glyphicon glyphicon-plus" title="Agregar Conductor"></span> <label>Agregar</label>
								</div>
							<?php } ?>

                            <div id="DivConductores" class="panel panel-default col-md-12"><br>
                            </div>

                            <div class = "col-md-12">
                                <div class="form-group col-md-12 text-right">
                                    <?= Html::Button('Guardar', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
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
<script type="text/javascript">
    var conductores=0;
    var ruta=0;
    var conductor=0;
    var titulo_msg = '<label>CREACIÓN FUEC</label>';
    var array_contratante = <?php echo json_encode($array_contratante); ?>;
    var array_fechas_contrato = <?php echo json_encode($array_fechas_contrato); ?>;
    var array_ciudad = <?php echo json_encode($array_ciudad)?>;
    var array_empleado = <?php echo json_encode($array_empleado)?>;
    var array_asociacion_rutas = <?php echo json_encode($array_asociacion_rutas)?>;
    var array_asociacion_conductores = <?php echo json_encode($array_asociacion_conductores)?>;
    var inicializar = <?php echo $inicializar?>;
    var data = [];

    $(function() {
        // // Esto funciona si se va a editar el FUEC
        // if(array_asociacion_rutas){
        //     $.each(array_asociacion_rutas, function(key, value) {
        //         var parametros = [];
        //         parametros['origen']=value['origen'];
        //         parametros['destino']=value['destino'];
        //         CrearRuta(parametros);
        //     });
        // }else{ CrearRuta(); }

        // if(array_asociacion_conductores){
        //     $.each(array_asociacion_conductores, function(key, value) {
        //         var parametros = [];
        //         parametros['id_conductor']=value['id_conductor'];
        //         CrearConductor(parametros);
        //     });
        // }else{ CrearConductor(array_empleado); }

        //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
				$(".datepicker").datepicker("hide");
            });
            $(this).focus();
        });

        $("#enviar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');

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
                lanzaRespuesta(titulo_msg, data);

				var zIndex = 1170;
				$('#myModal').css('z-index', zIndex);
				$('.modal-backdrop').css('z-index', zIndex - 10);

				return false;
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

            respuesta=ValidarRutas('revision_final');
            if(respuesta){ 
                data['success']=0;
                data['msg']=respuesta;     
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            respuesta=ValidarConductores('validacion_final');
            if(respuesta){ 
                data['success']=0;
                data['msg']=respuesta;     
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            $('#loading').addClass('hide');
            $btn.button('reset');
            Confirmacion_guardado();
        });
    });

    //Confirmación de generar el FUEC al guardarlo
    function Confirmacion_guardado(){
        if(inicializar==0){
            lanzaConfirmacion('<label>Creación FUEC</label>','<label>¿Está seguro que desea guardar el FUEC con la información digitada?</label>',"guardar_form()");
        }else{
            lanzaConfirmacion('<label>Creación FUEC</label>','<label>¿Está seguro que desea guardar el FUEC con la información digitada?</br><small>El consecutivo del FUEC se inicializará con el número #'+$("#fuec-codigo").val()+'</small></label>',"guardar_form()");
        }
    }

    function guardar_form(){
        $('#loading').removeClass('hide');
        $("form").submit();
    }

    function CrearRuta() {
        respuesta=ValidarRutas();
        if(respuesta){ 
            data['success']=0;
            data['msg']=respuesta;     
            event.preventDefault();
            $('#loading').addClass('hide');
            lanzaRespuesta(titulo_msg, data);return false;
        }

        ruta++;
        var cadena= '<div class="col-md-12 col-xs-12 div_rutas" id=ruta_'+ruta+'>'
        cadena+='<div class="col-md-1 col-xs-1"><label>Ciudad Origen</label></div><div class="col-md-5 col-xs-5"><select class="form-control select_origen" name="select_origen_'+ruta+'" data-id="'+ruta+'" id="select_origen_'+ruta+'">';
        
        $.each(array_ciudad, function(key, value) {
            cadena+= '<option value = "'+key+'">'+value+'</option>';
        });

        cadena+= '</select></div>';
        cadena+='<div class="col-md-1 col-xs-1"><label>Ciudad Destino</label></div><div class="col-md-5 col-xs-5"><select class="form-control select_destino" name="select_destino_'+ruta+'" data-id="'+ruta+'" id="select_destino_'+ruta+'">';
        
        $.each(array_ciudad, function(key, value) {
            cadena+= '<option value = "'+key+'">'+value+'</option>';
        });

        cadena+= '</select></div>';
        cadena+= '<span onclick="QRuta(this)" id = "'+ruta+'" class="glyphicon glyphicon-remove text-danger btn btnQ" title="Eliminar Ruta" aria-hidden="true" onclick="QRuta()"></br></br></div>';

        cadena+= '</div>';

        $("#DivRutas").append(cadena);
        $("#select_origen_"+ruta).select2({
            placeholder: "Seleccione origen...",
            allowClear: true,
            theme: "krajee",
        });

        $("#select_destino_"+ruta).select2({
            placeholder: "Seleccione destino...",
            allowClear: true,
            theme: "krajee",
        }).on("select2:select", function(e) {
        }).on("select2:unselect", function(e) {
        });
        
        $("#select_origen_"+ruta).val('').trigger('change');
        $("#select_destino_"+ruta).val('').trigger('change');

        $("#cant_rutas").val(ruta).trigger('change');

    }

    function CrearRutaContrato(parametros) {
        ruta++;
        var cadena= '<div class="col-md-12 col-xs-12 div_rutas" id=ruta_'+ruta+'>'
        cadena+='<div class="col-md-1 col-xs-1"><label>Ciudad Origen</label></div><div class="col-md-5 col-xs-5"><select class="form-control select_origen" name="select_origen_'+ruta+'" data-id="'+ruta+'" id="select_origen_'+ruta+'">';
        cadena+= '<option value = "'+parametros['origen']+'">'+array_ciudad[parametros['origen']]+'</option>';
        cadena+= '</select></div>';
        cadena+='<div class="col-md-1 col-xs-1"><label>Ciudad Destino</label></div><div class="col-md-5 col-xs-5"><select class="form-control select_destino" name="select_destino_'+ruta+'" data-id="'+ruta+'" id="select_destino_'+ruta+'">';
        cadena+= '<option value = "'+parametros['destino']+'">'+array_ciudad[parametros['destino']]+'</option>';
        cadena+= '</select></div>';
        cadena+= '<span onclick="QRuta(this)" id = "'+ruta+'" class="glyphicon glyphicon-remove text-danger btn btnQ" title="Eliminar Ruta" aria-hidden="true" onclick="QRuta()"></br></br></div>';

        cadena+= '</div>';

        $("#DivRutas").append(cadena);
        $("#select_origen_"+ruta).select2({
            placeholder: "Seleccione origen...",
            allowClear: true,
            theme: "krajee",
        });

        $("#select_destino_"+ruta).select2({
            placeholder: "Seleccione destino...",
            allowClear: true,
            theme: "krajee",
        }).on("select2:select", function(e) {
        }).on("select2:unselect", function(e) {
        });

        $("#select_origen_"+ruta).val(parametros['origen']).trigger('change');
        $("#select_destino_"+ruta).val(parametros['destino']).trigger('change');

        $("#cant_rutas").val(ruta).trigger('change');

    }

    function QRuta(obj){
        id_borrar = $(obj).attr('id');
        lanzaConfirmacion('<label>Eliminacion Ruta</label>','<label>¿Realmente desea eliminar ésta ruta?</label>',"EliminarElementos('ruta_"+id_borrar+"')");
    }

    function CrearConductor(parametros=array_empleado) {
        respuesta=ValidarConductores('agregar');
        if(respuesta){ 
            data['success']=0;
            data['msg']=respuesta;     
            event.preventDefault();
            $('#loading').addClass('hide');
            lanzaRespuesta(titulo_msg, data);return false;
        }

        conductor++;
        var cadena= '<div class="col-md-12 col-xs-12 div_conductores" id=conductor_'+conductor+'>'
        cadena+='<div class="col-md-1 col-xs-1"><label>Conductor</label></div><div class="col-md-11 col-xs-11"><select class="form-control select_conductor" name="select_conductor_'+conductor+'" data-id="'+conductor+'" id="select_conductor_'+conductor+'">';
        
        $.each(parametros, function(key, value) {
            cadena+= '<option value = "'+key+'">'+value+'</option>';
        });

        cadena+= '</select></div>';
        cadena+= '<input type="hidden" name="cant_conductores" value="'+conductor+'">';
        cadena+= '<span onclick="QConductor(this)" id = "'+conductor+'" class="glyphicon glyphicon-remove text-danger btn btnQ" title="Eliminar Conductor" aria-hidden="true" onclick="QConductor()"></span>';
        cadena+= '</br></br></div>';

        $("#DivConductores").append(cadena);
        $("#select_conductor_"+conductor).select2({
            placeholder: "Seleccione Conductor...",
            allowClear: true,
            theme: "krajee",
        }).on("select2:select", function(e) {
            respuesta=ValidarConductores('seleccionar',this.id);
            if(respuesta){ 
                data['success']=0;
                data['msg']=respuesta;     
                event.preventDefault();
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }
        }).on("select2:unselect", function(e) {
        });

        if(parametros){
            $("#select_conductor_"+conductor).val(parametros['id_conductor']).trigger('change');

        }else{
            $("#select_conductor_"+conductor).val('').trigger('change');
        }
    }

	function BorrarConductores(){
		if($('#DivConductores .div_conductores').length){	
			lanzaConfirmacion('<label>Eliminación Conductor</label>','<label>¿Realmente desea eliminar todos los conductores?</label>',"EliminarAllElementos()");
		}	
	}

	function EliminarAllElementos(){
		$('#DivConductores .div_conductores').remove();
		$('#myModal').modal('hide');
	}

    function QConductor(obj){
        id_borrar = $(obj).attr('id');
        lanzaConfirmacion('<label>Eliminacion Conductor</label>','<label>¿Realmente desea eliminar éste conductor?</label>',"EliminarElementos('conductor_"+id_borrar+"')");
    }

    function EliminarElementos(id_eliminar){
        $("#"+id_eliminar).remove();
        $('#myModal').modal('hide');
    }

    function ValidarRutas(accion=null){
        var msg = '';
        var cont_rutas=0;
        
        $(".select_origen").each(function(){
            cont_rutas++;
            if(!$(this).val()){
                msg = '<label>Debe seleccionar todos los origenes de las rutas.</label>';
            }
        });

        $(".select_destino").each(function(){
            if(!$(this).val()){
                msg = '<label>Debe seleccionar todos los destinos de las rutas.</label>';
            }
        });

        if(accion=='revision_final'){
            if(cont_rutas==0) {
                msg = '<label>Debe Añadir por lo menos una ruta.</label>';
            }else{
                rutas=[];
                cant_rutas=$("#cant_rutas").val();
                for (var i = 1; i <=cant_rutas;  i+=1) {
                    if($("#select_origen_"+i).val() && $("#select_destino_"+i).val()){
                        ruta_revisar=$("#select_origen_"+i).val()+'-'+$("#select_destino_"+i).val();
                        if(rutas.includes(ruta_revisar)){
                            msg = '<label>Existen rutas duplicadas.</label>';
                        }else{
                            rutas.push(ruta_revisar);
                        }
                    }
                }
            }
        }

        if(msg != ''){
            return msg;
        }
    }

    //Esta validación se realiza al agregar un nuevo conductor por el botón
    function ValidarConductores(accion=null,id_select_conductor=null){
        msg='';
        var cont_conductores=0;
        var empleados=[];

        $(".select_conductor").each(function(){
            switch (accion) {

                case 'seleccionar':
                    empleados.push($(this).val());
                break;

                case 'agregar':
                    if(!$(this).val()){
                        msg = '<label>Debe seleccionar un conductor en los elementos añadidos para poder agregar otro.</label>';
                    }
                break;

                case 'validacion_final':
                    cont_conductores++;

                    if(!$(this).val()){
                        msg = '<label>Debe seleccionar un conductor en todos los elementos añadidos.</label>';
                    }

                    if(empleados.includes($(this).val())){
                        $(this).val('').trigger('change');
                        msg = '<label>No puede elegir el mismo conductor más de una vez.</label>';

                    }else{
                        empleados.push($(this).val());
                    }
                break;
                default:
                break;        
            }
        })

        if((accion=="validacion_final" || accion=="eliminar") && cont_conductores==0){
            msg = '<label>Debe Añadir por lo menos un conductor.</label>';
        }

        //Validar si el elemento está más de una vez en la lista cuando se agrega
        if(accion=="seleccionar" && empleados.includes($("#"+id_select_conductor).val())){
            var indices = [];
            var idx = empleados.indexOf($("#"+id_select_conductor).val());
            while (idx != -1) {
              indices.push(idx);
              idx = empleados.indexOf($("#"+id_select_conductor).val(), idx + 1);
            }
            if(indices.length>1){
                msg = '<label>No puede elegir el mismo conductor más de una vez.</label>';
                $("#"+id_select_conductor).val('').trigger('change');
            }
        }
        
        if(msg != ''){
            return msg;
        } 
    }

    function AgregarConductores(){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fuec%2Fconsultaconductores'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id_activo': $("#fuec-id_activo").val()},
            success: function (resp) {
                $("#mensaje").remove();
                if(resp==1){
                    $("#fuec-id_activo").val('').trigger('change');
                    $(".select_conductor").each(function(){
                        elemento=$(this).attr('id').replace('select_','',);
                        EliminarElementos(elemento);
                    });

                    data['success']=0;
                    data['msg']='<label>El vehículo seleccionado tiene documentos vencidos, no puede ser seleccionado.</label>';     
                    event.preventDefault();
                    lanzaRespuesta(titulo_msg, data);return false;
                }else if(resp==2){
                    $(".select_conductor").each(function(){
                        elemento=$(this).attr('id').replace('select_','',);
                        EliminarElementos(elemento);
                    });
                    var mensaje='<label class="nota alert-warning" id="mensaje" style="padding: 5px;"><small>Él vehículo seleccionado no tiene conductores asociados, dirígase a activos seguros para asignar.</small></label>';

                    $("#DivConductores").append(mensaje);
                }else{
                    //Se eliminan conductores si se elije un vehículo diferente
                    if(conductores>0){
                        $.each(array_conductores, function(key, value) {
                            EliminarElementos('conductor_'+value);
                            // conductor--;
                        })
                    }

                    array_conductores_vehiculo={};
                    //eliminar el conductor que ya existia en tal caso que exista o que haya algun empleado en blanco.
                    $.each(resp, function(key, value) {
                        elemento='';
                        $(".select_conductor").each(function(){
                            elemento=$(this).attr('id').replace('select_','',);
                            if($(this).val()==key || !$(this).val()){
                                EliminarElementos(elemento);
                            }
                        });

                        array_nuevo={};
                        array_nuevo[key]=value;
                        CrearConductor(array_nuevo); 
                        $("#select_conductor_"+conductor).val(key).trigger('change');
                        //Se guarda el id de los elementos creados por el vehículo seleccionado
                        array_conductores_vehiculo[key]=conductor;                    
                    })

                    conductores++;
                    array_conductores={};
                    array_conductores=array_conductores_vehiculo;

                }
            }
        });
    }

    function AgregarRutas(){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fuec%2Fconsultarutas'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id_contrato': $("#fuec-id_contrato").val()},
            success: function (resp) {

                //Se eliminan rutas si se elije un contrato diferente
                if(ruta>0){
                    $.each(array_rutas, function(key, value) {
                        EliminarElementos('ruta_'+value);
                        // ruta--;
                    })
                }
                array_rutas_contrato={};
                if(resp){
                    $.each(resp, function(key, value) {
                        var parametros = [];
                        parametros['id_ruta_contrato']=key;
                        parametros['origen']=value['origen'];
                        parametros['destino']=value['destino'];
                        CrearRutaContrato(parametros);
                        array_rutas_contrato[key]=ruta;

                    });

                    array_rutas={};
                    array_rutas=array_rutas_contrato;
                }
            }
        });
    }

</script>






