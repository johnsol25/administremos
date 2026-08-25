<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;


/* @var $this yii\web\View */
/* @var $model app\models\Proveedor */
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

$id_aux = rand((int)11111111, (int)99999999);
$existeEmpleado = $model->empleados?'1':'0';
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

    select, li {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    #lista_documentos{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;  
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
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>

                    <?php $form = ActiveForm::begin([
                        'options'=>['id' => 'form', 'enctype'=>'multipart/form-data'] // important
                    ]); ?>
                        <div class= "hide">
                            <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                            <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                            <?= Html::hiddenInput('id_aux', $id_aux, ['id'=> 'id_aux']) ?>
							<?= Html::hiddenInput('is_empleado', null, ['id'=> 'is_empleado']) ?>		
                        </div>

                        <div class = "col-md-12">
                            <div class="col-md-4">
                                <?php
                                    if(empty($model->id_tributaria)){
                                        echo $form->field($model, 'id_tributaria')->textInput(['maxlength' => true]);
                                    }else{
                                        echo '<label>Identificación(NIT)</label><br><label class="form-control">'.strtoupper($model->id_tributaria).'</label>';
                                    }
                                ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-4">
                                <?= $form->field($model, 'codigo')->textInput(['maxlength' => true]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                            <div class="col-md-4">
                                <?=$form->field($model, 'id_ciudad')->widget(Select2::classname(), [
                                        'data' => $lista_ciudades,
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione lugar ...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                        </div>
                        <div class = "col-md-12">
                            <div class="col-md-8">
                                <?= $form->field($model, 'descripcion')->textInput(['maxlength' => true]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'direccion')->textInput(['maxlength' => true]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                        </div>
                        <div class = "col-md-12">
                            <div class="col-md-4">
                                <?= $form->field($model, 'celular')->textInput(['maxlength' => true]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'telefono')->textInput() ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'correo_electronico')->textInput(['maxlength' => true]) ?>
                            </div>
                        </div>
                        <div class = "col-md-12">
                            <div class="col-md-4">
                                <?= $form->field($model, 'fax')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-4">
                                <?= $form->field($model, 'apartado_postal')->textInput(['maxlength' => true]) ?>
                            </div>
                            
                            <div class="col-md-4">
                                <?=$form->field($model, 'tipo')->textInput(['maxlength' => true])?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                        </div>    
                            <!--
                            <div class="col-md-4">
                                <?=$form->field($model, 'calificacion')->textInput()?>
                            </div>
                            -->
                        <div class = "col-md-12">
                            <div class="col-md-4">
                                <?php
                                    $array_tipos = array('Productos' => 'Productos' ,'Servicios' => 'Servicios', 'Productos y Servicios' => 'Productos y Servicios');
                                    echo $form->field($model, 'productos_servicios')->widget(Select2::classname(), [
                                        'data' => $array_tipos,
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione estado ...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                            <div class="col-md-4">
                                <?php
                                    echo $form->field($model, 'is_cliente')->widget(Select2::classname(), [
                                        'data' => ['0' => 'NO', '1' => 'Si'],
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione ...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                            </div>
                            <div class="col-md-4">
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
                        </div>

                        <div class = "col-md-12">
                            <div class = "col-md-12">
                                <div class="col-md-11 col-xs-9" style="left:-14px"><label><b>Contactos</b></label></div>
                                <div id="Ncontacto" class="col-md-1 col-xs-3 btn-default btn btn-sm text-right">
                                    <span class="glyphicon glyphicon-plus" title="Agregar contacto"></span> Agregar
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div id="Divcontactos" class="panel panel-default col-md-12">
                                    <?php
                                    $indice = 1;
                                    if(!isset($contactos) || count($contactos) < 1)$contactos = ['area' => null];
                                    foreach ($contactos as $key => $value) {
                                    ?>
                                    <div class="col-md-12 clearfix"><br/></div>

									<div class=" col-md-12 col-xs-12 alert alert-warning" role="alert">
										<label>Si se desea ingresar un contacto. Los campos que tienen asterisco son obligatorios</label>
									</div>

                                    <div id="<?=$indice?>">
                                        <div class = "col-md-6">
                                            <?= Html::label('Nombre área', 'area') ?>
                                            <?= Html::textInput('area', $value['area'], ['id'=> 'area', 'class' => 'form-control claseArea', 'placeholder' => 'Digite area ...']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>
                                        <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                                        <div class = "col-md-7">
                                            <?= Html::label('Nombre contacto', 'contacto') ?>
                                            <?= Html::textInput('contacto', $value['nombre'], ['id'=> 'contacto', 'class' => 'form-control claseContacto', 'placeholder' => 'Digite contacto ...']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
                                        <div class = "col-md-5">
                                            <?= Html::label('Cargo', 'cargo') ?>
                                            <?= Html::textInput('cargo', $value['cargo'], ['id'=> 'cargo', 'class' => 'form-control claseCargo', 'placeholder' => 'Digite cargo ...']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
                                        <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                                        <div class = "col-md-7">
                                            <?= Html::label('Correo electrónico', 'correo') ?>
                                            <?= Html::textInput('correo', $value['correo_electronico'], ['id'=> 'correo', 'class' => 'form-control claseCorreo', 'placeholder' => 'Digite correo electrónico ...']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
                                        <div class = "col-md-5">
                                            <?= Html::label('Télefonos', 'telefono') ?>
                                            <small class="text-danger"><b>(número1-número2-numero3....)</b></small>
                                            <?= Html::textInput('telefono', $value['telefono'], ['id'=> 'telefono', 'class' => 'form-control claseTelefono', 'placeholder' => 'Digite télefonos ...']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
                                        <div class="col-md-12 clearfix"><hr/></div>
                                    </div>
                                    <?php
                                    $indice++;
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <?php
                            if(isset(Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa])){
                                echo Yii::$app->controller->renderPartial('documentacion', array(
                                    'envio'=> true, 'id_proveedor' => isset($model->id_proveedor)?$model->id_proveedor:$id_aux.Yii::$app->user->id, 'documentos' => isset($documentos)?$documentos:[],
                                ));
                            }
                        ?>

                        <div class = "col-md-12">
                            <div class="col-md-12">
                                <?= $form->field($model, 'observaciones')->textarea(['rows' => 6]) ?>
                            </div>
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
	var titulo = '<label>CREACIÓN PROVEEDOR</label>';
    var elementos = <?=$indice?>;
    $(function() {
        $( "#Ncontacto" ).click(function() {
            data = [];
            var valido = 'S';
            var respuesta = validarCampos();
            if(respuesta){
                valido = 'N';
            } 

            if(valido == 'S'){
                var cadena = '<div id='+elementos+'>';
                cadena+= '<div class="col-md-12 clearfix"><span onclick="QContacto(this)" data-id = "'+elementos+'" class=" btn btn-danger btn-sm glyphicon glyphicon-remove text-danger btn" title="Eliminar marca" aria-hidden="true" style="position: absolute; right: -11px; top: -15px;"></span></div>';
                cadena+= '<div class = "col-md-6">';
                cadena+= '<label>Nombre área</label><input type="text" id="area'+elementos+'" class="form-control claseArea" name="area'+elementos+'" placeholder="Digite area ..." style="form-control claseArea">';
				cadena+= '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				cadena+= '</div>';
                cadena+='<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>';
                cadena+= '<div class = "col-md-7 col-xs-12"><label>Nombre contacto</label><input type="text" id="contacto'+elementos+'" name="contacto'+elementos+'" class="form-control claseContacto" placeholder="Digite contacto ...">';
				cadena+= '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				cadena+= '</div>';
                cadena+= '<div class = "col-md-5 col-xs-12"><label>Cargo</label><input type="text" id="cargo'+elementos+'" name="cargo'+elementos+'" class="form-control claseCargo" placeholder="Digite cargo ...">';
				cadena+= '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				cadena+= '</div>';
                cadena+= '<div class = "col-md-7 col-xs-12"><label>Correo electrónico</label><input type="text" id="correo'+elementos+'" name="correo'+elementos+'" class="form-control claseCorreo" placeholder="Digite correo ...">';
				cadena+= '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				cadena+= '</div>';
                cadena+= '<div class = "col-md-5 col-xs-12"><label for="telefono">Télefonos</label><small class="text-danger"><b>(número1-número2.numero3....)</b></small><input type="text" id="telefono'+elementos+'" name="telefono'+elementos+'" class="form-control claseTelefono" placeholder="Digite teléfonos ...">';
				cadena+= '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				cadena+= '</div>';
                cadena+= '<div class="col-md-12 clearfix"><hr></div>';
                cadena+= '</div>';
                $("#Divcontactos").append(cadena);

                elementos++;
            }else{
                data['msg'] = respuesta;
                lanzaRespuesta(titulo+' <label>- CONTACTOS</label>', data);
            }
        });

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->id_tributaria?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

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
            var data = [];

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
                lanzaRespuesta(titulo, data);return false;
            }

			// Validar codigo verificacion que sea separado por guion
			var regex = /^\d+(-\d+)?$/;
			if ($('#proveedor-id_tributaria').val() && !regex.test($('#proveedor-id_tributaria').val())) {
				event.preventDefault();
				data['success'] = 0;
				data['msg'] = '<label>Si va a ingresar codigo de verificacion. Éste debe estar separado por un guión(-)</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo, data);return false;
			}

            var caract = new RegExp(/^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/);
            if ($('#proveedor-correo_electronico').val() && caract.test($('#proveedor-correo_electronico').val()) == false){
                event.preventDefault();
                data['success'] = 0;
                data['msg'] = '<label>Digite un correo válido</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo, data);return false;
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
                lanzaRespuesta(titulo, data);return false;
            }

            // Validar información contactos
            var total_campos = 0;var digitados = 0;
            $("#Divcontactos div div input").each(function(index){
                if(this.value)
                    digitados++;

                total_campos++;
            });
            if(digitados >0 && digitados <total_campos){
                data['success'] = 0;
                data['msg'] = '<label>Complete la información de los contactos</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo, data);return false;
            }
            if(digitados == total_campos){
                // validar datos contacto
                var respuesta = validarCampos();
                if(respuesta){
                    event.preventDefault();
                    $btn.button('reset');
                    $('#loading').addClass('hide');
                    data['msg'] = respuesta;
                    lanzaRespuesta(titulo+' <label>- CONTACTOS</label>', data);return false;
                }
            }

            //validar que no haya una proveedor con el mismo documento
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=proveedor%2Frevisarexistentes'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'identificacion': $("#proveedor-id_tributaria").val()},
                success: function (resp) {
                    if(resp == 1){
                        data['success'] = 0;
                        data['msg'] = '<label>El proveedor que desea crear ya existe</label>';  
                        event.preventDefault();
                        $btn.button('reset');
                        $('#loading').addClass('hide');
                        lanzaRespuesta(titulo, data);return false;
                    }else{
                        $btn.button('reset');
                        $('#loading').removeClass('hide');
                    }
                }
            });

			// $btn.button('reset');
			$('#loading').addClass('hide');
			if(($('#proveedor-productos_servicios').val() == 'Servicios' || $('#proveedor-productos_servicios').val() == 'Productos y Servicios') && '<?=$existeEmpleado?>' == 0){			
				lanzaConfirmacion('<label>'+titulo+'</label>','<label>¿Desea crear este proveedor como empleado?</label>', "guardarProveedor(1)");
				$("#BtnCerrar").attr('onclick', "guardarProveedor(0)");
				$("#BtnCerrar").html('NO');
				$(".okay-button").html('SI');
			}else{
				guardarProveedor(0)
			}
        });
    });

	function guardarProveedor(crEmp){
		$('#loading').removeClass('hide');
		$('#is_empleado').val(crEmp);
        $('#myModal').modal('hide');
		$('#form').submit();
	}

    function validarCampos(){
        $(".claseArea").each(function(){
            $(this).css('border-color', '');
        });

        $(".claseContacto").each(function(){
            $(this).css('border-color', '');
        });

        $(".claseCargo").each(function(){
            $(this).css('border-color', '');
        });

        $(".claseCorreo").each(function(){
            $(this).css('border-color', '');
        });

        $(".claseTelefono").each(function(){
            $(this).css('border-color', '');
        });

        var msg = '';
        $(".claseArea").each(function(){
            //validacion para caracteres especiales
            var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
            if(!patron.test(this.value)){
                msg = '<label>El area del contacto tiene caracteres no válidos</label>';
                $(this).css('border-color', '#a94442');
            }

            if(this.value == ''){
                msg = '<label>Dígite el área del contacto</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }

        $(".claseContacto").each(function(){
            //validacion para caracteres especiales
            var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
            if(!patron.test(this.value)){
                msg = '<label>El nombre del contacto tiene caracteres no válidos</label>';
                $(this).css('border-color', '#a94442');
            }

            if(this.value == ''){
                msg = '<label>Dígite el nombre del contacto</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }

        $(".claseCargo").each(function(){
            //validacion para caracteres especiales
            var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
            if(!patron.test(this.value)){
                msg = '<label>El nombre del cargo tiene caracteres no válidos</label>';
                $(this).css('border-color', '#a94442');
            }

            if(this.value == ''){
                msg = '<label>Dígite el cargo del contacto</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }

        $(".claseCorreo").each(function(){
            //validacion para caracteres especiales
            var patron = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
            if(!patron.test(this.value)){
                msg = '<label>El correo electrónico es incorrecto</label>';
                $(this).css('border-color', '#a94442');
            }

            if(this.value == ''){
                msg = '<label>Dígite el correo electrónico del contacto</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }

        $(".claseTelefono").each(function(){
            var numeros = this.value.split("-");
            var obj = this;
            $.each(numeros, function( index, value ) {
              if(value){
                var patron =  /^[0-9]{7,10}$/;
                if(!patron.test(value)){
                    msg = '<label>El teléfono son solo números y debe tener entre 7 y 10 dígitos.<br/>En caso de tener más de un número, deben ser separados por <b>- sin espacios</b>.<br/><b><em>Ej. número1-número2</em></b></label>';
                    $(obj).css('border-color', '#a94442');
                }
              }
            });

            if(this.value == ''){
                msg = '<label>Dígite el número de teléfono del contacto</label>';
                $(this).css('border-color', '#a94442');
            }
        });
        if(msg != ''){
            return msg;
        }
    }

    function QContacto(obj){
        console.log(obj);
        id_borrar = $(obj).attr('data-id');
        lanzaConfirmacion('<label>Eliminacion Contacto Proveedor</label>','<label>Realmente desea eliminar este contacto</label>', 'eliminar('+id_borrar+')');
    }

    function eliminar(id_eliminar){
        $("#"+id_eliminar).remove();
        $('#myModal').modal('hide');
    }
</script>