<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\file\FileInput;
use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Formulario */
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

// echo "<pre>array_columnas = ";print_r($array_columnas);die;
// echo "<pre>array_atributos = ";print_r($array_atributos);die;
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

    select option, form li {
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
	
	.classTituloColumna{
		background-color: #5bc0de;
		border-top: 1px solid #c5c5c5;
		border-left: 1px solid #c5c5c5;
		color: #fff;
		display: inline;
		padding: 0px 10px;
		font-size: 85%;		
		font-weight: normal;
		line-height: 2;
		text-align: center;
		white-space: nowrap;
		vertical-align: baseline;
		border-radius: 3px 0px 3px 0px;
		position: absolute;
		top: -1px;
		left: -1px;
	}
	
	.select2-container--krajee .select2-results__option{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.18em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}

	.fila{
		background-color: #f6f6f6;
		border: 1px solid #c5c5c5;
		margin: 0px 0px 5px 0px;
		border-radius : 3px;
		font-weight: normal;
		cursor: move;
		padding: 10px 0px 15px 10px;
	}
	
	.fila:hover{
		border-color: #858789;
		border-size: 1.98px;
		border-style: outset;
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

                    <div class="row clearfix"><br/></div>
                    <div class="col-md-12 col-xs-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>
                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                                <?= $form->field($model, 'id_elemento')->hiddenInput(['value' => $model->id_elemento?$model->id_elemento:0]) ?>
                                <input type="text" id="tipocampo" name="tipocampo">
                            </div>
                            
							<div class = "col-md-12 col-xs-12">
                                <div class="col-md-3">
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
                                <div class="col-md-9">
                                    <?php
                                        echo $form->field($model, 'nombre')->textInput(['maxlength' => true]);                                        
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12 col-xs-12">
								<div class="col-md-5 col-xs-12">
									<?php
										echo $form->field($model, 'elemento_padre_id')->widget(Select2::classname(), [
											'data' => $array_modulos_menu,
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => ['placeholder' => 'Seleccione menú...'],
											'pluginOptions' => [
												'allowClear' => true
											],
											'pluginEvents' => [
											    "select2:select" => "function() {
													$('#nuevo_menu').val(null).trigger('change');
												}",
											    "select2:unselect" => "function() {

												}" 
											]
											
										])->label($model->getAttributeLabel('elemento_padre_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Puede seleccionar un menú existente o crear uno nuevo"></span>');
									?>
								</div>
								<div class="col-md-5 col-xs-12">
									<?= Html::label('Nuevo menu', '', ['class' => ""]);?>
									<?= Html::textInput('nuevo_menu', null, ['id'=> 'nuevo_menu', 'class' => 'form-control', 'placeholder' => 'Digite el nuevo menu que desea crear...']) ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
								<div class="col-md-2 col-xs-12">
									<?php
										echo $form->field($model, 'activate')->widget(Select2::classname(), [
											'data' => Yii::$app->params['estado_registro'],
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => ['placeholder' => 'Seleccione estado ...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
                            </div>

							<div class="col-md-12 col-xs-12">
								<div class="col-md-12 clearfix"><hr/></div>
								<div class="col-md-12">
									<div class="col-md-11"><label><b>Columnas tabla</b></label></div>
									<div id="NTiemDesc" onclick="CrearColumna(null, accion='C')" class="col-md-1 btn-default btn btn-sm text-right">
										<span class="glyphicon glyphicon-plus" title="Agregar Tipo Campo"></span> <label>Agregar</label>
									</div>
									<div id="DivColumna" class="panel panel-default col-md-12">
										<?php
											// Si el formulario esta en uso no se permite eliminar campos del formulario
											if($en_uso === 'S'){
												?><div class="col-md-12 col-xs-12 alert alert-warning" role="alert">
													<h5>
														<span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>
														<label>No se puede eliminar campos que ya existen porque éste formulario esta siendo usado.</label>
													</h5>
												</div>
												<?php
											}
										?>

										<br/>
										<div id="notamovimiento" class="col-md-12 alert alert-info state-disabled" role="alert" style="font-size:12px"><span class="glyphicon glyphicon-move" aria-hidden="true"></span> <label>Si desea cambiar de posición un campo, arrastrelo a la posición deseada</label></div>
										<br/>
										<div id="div_campos_tabla" class="col-md-12 col-xs-12" style="overflow: auto; max-height: 400px; min-height: 10px"></div>
										<div class="row col-xs-12"><br></div>
									</div>
								</div>
							</div>

                            <div class = "col-md-12 col-xs-12">
                                <div class="form-group col-md-12 text-right">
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
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script type="text/javascript">
    var titulo_msg = '<label>CREACIÓN FORMULARIO</label>';
	var elementos = 1;
	var array_tipo_campo = <?php echo json_encode(Yii::$app->params['tipo_campo_formulario'], JSON_FORCE_OBJECT)?>;
	var array_atributos = <?php echo json_encode($array_atributos, JSON_FORCE_OBJECT)?>;
	var array_modulos_menu = <?php echo json_encode($array_modulos_menu, JSON_FORCE_OBJECT)?>;
	var array_columnas = <?php echo json_encode($array_columnas, JSON_FORCE_OBJECT)?>;
	var data = [];
	var flag_campo = '$columna';
    $(function() {
        // Validar su hay asociaciones
        if(array_columnas){
            $.each(array_columnas, function(key, value) {
                CrearColumna(value, accion="E");
            });
        }else{ CrearColumna(null, accion="E"); }

        // $(".nombreColumna").click(function() {
			// $(this).focus()
            // // var obj = $(this);
            // // // Guardamos en una variable el contenido
            // // val = obj.val();
            // // // Ponemos el foco, limpiamos el contenido y volvemos a poner
            // // // nuevamente el mismo contenido
            // // obj.focus().val("").val(val);
            // // // Movemos el scroll
            // // obj.scrollTop(obj[0].scrollHeight);
		// });

		$( ".Operacion" ).mouseup(function(e){
			console.log('e = ', e.button);
			$(this).focus();
		})

        $(".nombreColumna").click(function() {
			// console.log('e = ', e.button);
			$(this).focus();
		});

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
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
				// $(".datepicker").datepicker("hide");
            });
            $(this).focus();
        });

        $("#enviar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');

			var menuvalido = 'S';
            $.each(array_modulos_menu, function(key, value) {
				if(value.toLowerCase().trim() == $('#nuevo_menu').val().toLowerCase().trim()){
					menuvalido = 'N';
				}
            });

			if(menuvalido == 'N'){
                data['success']=0;
                data['msg']="<label>El nuevo menu que desea crear ya existe. Por favor seleccionelo en el campo <u><em>"+'<?=$model->getAttributeLabel("elemento_padre_id")?>'+"</em></u> y borre el campo <u><em>nuevo menu</em></u></label>";
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
			}

			if($('div.fila').length == 0){
                data['success']=0;
                data['msg']='<label>Agregue las columnas del formulario que esta creando</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
			}

            respuesta=ValidarColumna();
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

            //validar que no haya un formulario con el mismo código
            if($("#formulario-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=formulario%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#formulario-codigo").val(), 'edicion': '<?=$model->id_formulario?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>Ya existe un formulario con el mismo código.</label>';  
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

			// Obtener id_formulario atributos de las columnas
			var array_columnas = {};
			$(".classTituloColumna").each(function() {
				id = $(this).context.attributes.id.value.replace(flag_campo, '');
				// console.log($(this).context.attributes.id.value);	
				// console.log('id ',id);
				// console.log('tica ',$('#tica'+id).val());
				// console.log('tipo_campo_campo ',$('#tipo_campo_campo'+id).val());

				if($('#tipo_campo_campo'+id).val()){
					// console.log($(this).context.attributes.id.value,' : ', '$id_atributo_formulario='+$('#tipo_campo_campo'+id).val());
					array_columnas[$(this).context.attributes.id.value] = 'inicio_atributo'+$('#tipo_campo_campo'+id).val()+'fin_atributo';
				}else{
					// console.log($(this).context.attributes.id.value,' : ', $('#nombre'+id).val());
					array_columnas[$(this).context.attributes.id.value] = $('#nombre'+id).val();
				}
			});

			console.log('array_columnas ',array_columnas);

			// Validar campos del formulario
			var array_columnas_aux = [];
			var total_columnas = 0;
			var total_columnas_reales = 0;
			$(".nombreColumna").each(function() {
			console.log('nombreColumna ',$(this).val());
				if(array_columnas_aux[$(this).val().trim().toUpperCase()]){

				}else{
					array_columnas_aux[$(this).val().trim().toUpperCase()] = $(this).val().trim().toUpperCase();
					total_columnas_reales++;
				}

				if($(this).val().length>=64){
					data['success'] = 0;
					data['msg'] = '<label>Hay campos con nombre muy largo en el formulario. En nombre debe tener maximo <em>64 caracteres</em></label>';
					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msg, data);return false;
				}

				total_columnas++;
			});

			console.log('total_columnas ',total_columnas);
			console.log('total_columnas_reales ',total_columnas_reales);
			if(total_columnas > total_columnas_reales){
				data['success'] = 0;
				data['msg'] = '<label>No debe haber campos repetidos en el formulario</label>';
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msg, data);return false;
			}

			// Reemplazar los $columnas los verdaderos campos que estan involucrados en las formulas
			$(".Operacion").each(function() {
				// console.log('this ', this);
				// console.log('id ', this.id);
				// console.log('value ', this.value.toLowerCase());
				var val_textarea = this.value.toLowerCase();
				$.each(array_columnas, function(key, value) {
					console.log('data array_columnas : ', key.toLowerCase(), value.toLowerCase());
					// val_textarea = val_textarea.replace(key, value);
					for(r=1;r<100;r++){
						val_textarea = val_textarea.replace(key, value);
					}
				});
				console.log('val_textarea ', val_textarea);
				$(this).val(val_textarea);
			});

			//capturar datos tipocampo
			var datos_tipocampo = ''; var i = 1;
			$("#DivColumna div").each(function() {
				if($(this).context.attributes.id && $(this).html()){
					var incluido = 'N';
					$("div#"+$(this).context.attributes.id.value+'.fila').find(':input').each(function() {
						if($(this).val()){
							datos_tipocampo+= $(this).val()+'||';
						}
						incluido = 'S';
					});

					if(incluido == 'S'){
						datos_tipocampo = datos_tipocampo.slice(0, -2)+'<|>';
					}
				}
			});

			$('#tipocampo').val(datos_tipocampo);

		   $btn.button('reset');
        });
	});

    function CrearColumna(valores=null, accion=null) {
        var valido = 'S';
        var respuesta = ValidarColumna();
        if(respuesta){
            valido = 'N';
        }

        if(valido == 'S'){
			var nombre='';
			if(valores){
				nombre = valores['nombre'];
				var valor_tipo_campo = valores['tipo_campo'];
			}

			var options = '';var selected = '';
			$.each(array_tipo_campo, function(key, value) {
				options+= '<option value = "'+key+'" '+selected+'>'+value+'</option>';
			});

            var cadena = '<div class = "col-md-12 col-x-12 fila" id='+elementos+'>';

			cadena+= '<p id = "$columna'+elementos+'" class = "classTituloColumna"><span><label>Columna '+elementos+'</label></span></p><br/>';

			cadena+= '<div class="col-md-4 col-x-12">';
			cadena+= '<label>Tipo Campo</label><br/><select id="tica'+elementos+'" name="tica[]" data-id="'+elementos+'" class="form-control Tipo" placeholder = "Tipo campo" onchange = "mostrarCampo(this, '+elementos+')">'+options+'</select>';
			cadena+= '<div id="div_campo_'+elementos+'"></div>';
			cadena+= '</div>';
			cadena+= '<div class="col-md-7 col-x-12"><label>Nombre Columna</label><br/><input type="text" id="nombre'+elementos+'" name="nombre[]" value="'+nombre+'" class="form-control nombreColumna" placeholder = "digite nombre columna"></div>';

			cadena+= '<div id="div_campo_operacion'+elementos+'" class="col-md-7 col-x-12"></div>';

			// Si el formulario esta en uso no se permite eliminar campos del formulario
			if('<?=$en_uso?>' !== 'S' || accion == 'C'){
				cadena+= '<div class="col-md-1 col-x-12"><br/><span onclick="QNColumna(this)" data-id = "'+elementos+'" class="glyphicon glyphicon-remove text-danger btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Eliminar columna</label>" aria-hidden="true"></span></div>';
			}else{
				if(valores.id_campo_formulario){
					cadena+= '<input type="hidden" id="idcampo'+elementos+'" name="nombre[]" idcampo="'+nombre+'" value = "'+valores.id_campo_formulario+'">';
				}
			}

            cadena+= '</div>';

            $("#DivColumna #div_campos_tabla").append(cadena);

			$(".Tipo").select2({
				placeholder: "Seleccione tipo ...",
				allowClear: true,
				theme: "krajee",
			}).on("select2:select", function(e) {
				$("#nombre"+$(this).context.attributes["data-id"].value).attr('readOnly', true);
				if(this.value == 'field' || this.value == 'numeric' || this.value == 'operacion'){
					$("#nombre"+$(this).context.attributes["data-id"].value).attr('readOnly', false).focus();
				}

			}).on("select2:unselect", function(e) {
				$("#nombre"+$(this).context.attributes["data-id"].value).attr('readOnly', false);
			});

			if(valor_tipo_campo){
				$('#tica'+elementos).val(valor_tipo_campo).trigger('change');
				$('#tipo_campo_campo'+elementos).val(valores['id_formulario_atributo']).trigger('change');

				// si el campo de una lista se inactiva el campo nombre
				if(valores['id_formulario_atributo']){
					$("#nombre"+elementos).attr('readOnly', true);
				}
			}else{
				$('#tica'+elementos).val('').trigger('change');
			}

			$('#campo'+elementos).val('').trigger('change');
            elementos++;
        }else{
			data['success'] = 0;
            data['msg'] = respuesta;
            lanzaRespuesta(titulo_msg, data);
        }

		$("#div_campos_tabla").sortable({
			cancel: ".state-disabled"
		});
		
		$('[data-toggle="tooltip"]').tooltip();
	}

	function mostrarCampo(obj, id){
		$("#div_campo_operacion"+id).html('');
		$("#div_campo_"+id).html('');

		if(obj.value == 'select'){
			var options = '';
			$.each(array_atributos, function(key, value) {
				options+= '<option value = "'+key+'">'+value+'</option>';
			});

			var cadena = '<select id="tipo_campo_campo'+id+'" name="tipo_campo_campo[]" data-id="'+id+'" class="form-control Campo" placeholder = "campo">'+options+'</select>';

			$("#div_campo_"+id).html(cadena);

			$(".Campo").select2({
				placeholder: "Seleccione atributo ...",
				allowClear: true,
				theme: "krajee",
			}).on("select2:select", function(e) {
				$("#nombre"+$(this).context.attributes["data-id"].value).val(array_atributos[this.value]).attr('readOnly', true);
			}).on("select2:unselect", function(e) {
			});

			$('#tipo_campo_campo'+id).val('').trigger('change');
		}else{
			if(obj.value == 'operacion'){
				var formula = ''
				if(array_columnas[id])
					formula = array_columnas[id].formula;

				var cadena = '<textarea id="campo_formula'+id+'" name="campo_formula[]" rows = "5" data-id="'+id+'" class="form-control Operacion" placeholder = "digite operación">'+formula+'</textarea>';
				cadena+='<div class="label label-warning" role="alert" style= "padding: 10px;font-size:100%;height: auto !important;display: block;text-align: justify;"><label>Para incluir una columna en la formula tome en cuenta el siguiente ejemplo. <br/><br/> <h6><em class = "text-danger"><b>('+flag_campo+'1*'+flag_campo+'2)</b></em></h6></label></div>';
				$("#div_campo_operacion"+id).html(cadena);
			}
		}
	}

	function ValidarColumna(){
		var msg = '';
		$(".Tipo").each(function(){
			if(this.value == '')
				msg = '<label>Seleccione el tipo de campo</label>';
		});
		if(msg != ''){
			return msg;
		}

		$(".Campo").each(function(){
			if(this.value == '')
				msg = '<label>Seleccione el atributo que va a tener la columna</label>';
		});
		if(msg != ''){
			return msg;
		}

		$(".nombreColumna").each(function(){
			//validacion para caracteres especiales
			var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
			if(!patron.test(this.value)){
				msg = '<label>La nombre de la columna tiene caracteres no válidos</label>';
			}

			if(this.value == '')
				msg = '<label>Dígite el nombre de la columna</label>';
		});
		if(msg != ''){
			return msg;
		}

		$(".Operacion").each(function(){
			if(this.value == '')
				msg = '<label>Seleccione la operación que va a tener la columna</label>';
		});
		if(msg != ''){
			return msg;
		}
	}

	function QNColumna(obj){
		id_borrar = $(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar ésta columna</label>', 'eliminar('+id_borrar+')');
	}

	function eliminar(id_eliminar){
		$("#"+id_eliminar).remove();
		$('#myModal').modal('hide');
	}
</script>