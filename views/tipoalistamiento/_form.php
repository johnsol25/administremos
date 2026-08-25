<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\file\FileInput;
use kartik\sortable\Sortable;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model app\models\TipoAlistamiento */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-TipoAlistamiento");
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

// Capturar informacion de los campo con sus respectivas opciones
// echo "<pre>";print_r($model->tipoAlistamientoCampos);die;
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

    select option {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

	/*Quitar alineacion de las fotos en los campos fileinput*/
	.krajee-default.file-preview-frame{
		float: none !important;
	}

	.fila{
		background-color: #f6f6f6;
		border: 1px solid #c5c5c5;
		margin: 0px 0px 5px 0px;
		border-radius : 3px;
		font-weight: normal;
		padding: 10px 0px 15px 10px;
	}
	
	.fila:hover{
		border-color: #858789;
		border-size: 1.98px;
		border-style: outset;
	}

	.classTituloCampo{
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

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12 col-xs-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>

                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                            </div>

                            <div class = "col-md-12 col-xs-12">
                                <div class="col-md-3">
                                    <?php
                                        if(empty($model->codigo) || isset($permisos[11])){
                                            echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);
                                        }else{
                                            echo '<label>Código</label><br><label class="form-control">'.strtoupper($model->codigo).'</label>';
                                        }
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-9">
                                    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

							<div class="col-md-12 clearfix"><br/></div>

							<div class = "col-md-12 col-xs-12">
								<div class="col-md-12 col-xs-12">
									<?= $form->field($model, 'encabezado_formato')->widget(CKEditor::className(), [
											'options' => [
												'rows' => 6, 
												'class' => ''
											],
											'preset' => 'custom',
											'clientOptions' => [
												'height' => 200, 
												'width' => '100%',
												'resize_enabled' => false,
												'resize_maxHeight' => '600',
												'toolbarGroups' => [
													['name' => 'clipboard', 'groups' => ['clipboard', 'undo' ]],
													['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup' ]],
													['name' => 'paragraph', 'groups' => ['list', 'indent', 'blocks', 'align', 'bidi' ]],
													['name' => 'colors'],
													['name' => 'insert', 'groups' => [ 'Table']],
													'/', //es salto de linea
													['name' => 'styles'],
													['name' => 'links'],
													['name' => 'tools', 'groups' => [ 'Maximize', 'ShowBlocks']],
													['name' => 'editing', 'groups' => ['find', 'selection', 'spellchecker' ]],
													['name' => 'document', 'groups' => ['doctools', 'document']],
													// ['name' => 'others', 'groups' => ['others', 'about']],
												],
												'removeButtons' => 'Save,NewPage',
												// 'removePlugins' => 'elementspath',
											],
									]) ?>
								</div>
							</div>

							<div class="col-md-12 clearfix"><br/></div>

							<div class = "col-md-12 col-xs-12">
								<div class="col-md-12 col-xs-12">
									<?= $form->field($model, 'estandar')->widget(CKEditor::className(), [
											'options' => [
												'rows' => 6, 
												'class' => ''
											],
											'preset' => 'custom',
											'clientOptions' => [
												'height' => 200, 
												'width' => '100%',
												'resize_enabled' => false,
												'resize_maxHeight' => '600',
												'toolbarGroups' => [
													['name' => 'clipboard', 'groups' => ['clipboard', 'undo' ]],
													['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup' ]],
													['name' => 'paragraph', 'groups' => ['list', 'indent', 'blocks', 'align', 'bidi' ]],
													['name' => 'colors'],
													['name' => 'insert', 'groups' => [ 'Table']],
													'/', //es salto de linea
													['name' => 'styles'],
													['name' => 'links'],
													['name' => 'tools', 'groups' => [ 'Maximize', 'ShowBlocks']],
													['name' => 'editing', 'groups' => ['find', 'selection', 'spellchecker' ]],
													['name' => 'document', 'groups' => ['doctools', 'document']],
													// ['name' => 'others', 'groups' => ['others', 'about']],
												],
												'removeButtons' => 'Save,NewPage',
												// 'removePlugins' => 'elementspath',
											],
									]) ?>
								</div>
							</div>

							<div class="col-md-12 clearfix"><br/></div>

							<div class = "col-md-12 col-xs-12">
								<div class="col-md-6 col-xs-12">
									<?php
										$array_archivos = [];$array_imagenes=[];
										if(isset($model->imagen1) && !empty($model->imagen1)){
											$array_archivos[] = array(
												'caption' => trim($model->imagen1),
												// 'width' => '120px',
												'showDelete' => true,
												'showRemove' => false,
											);
											$array_imagenes[] = Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->imagen1.'" alt="'.$model->imagen1;
										} 

										echo $form->field($model, 'imagen1')->hiddenInput()->label('Imagen 1');
										echo FileInput::widget([
											'name' => 'imagen1',
											'options'=>[
												'enctype' => 'multipart/form-data',
												'multiple'=>false,
											],
											'language' => 'es',
											'pluginOptions' => [
												'maxFileSize'=> Yii::$app->params['maxFileSize'],
												'previewClass' => "bg-warning",
												'initialPreview' => $array_imagenes,
												'initialPreviewConfig' => $array_archivos,
												'overwriteInitial'=>true,
												'minFileCount' => 0,
												'maxFileCount' => 1,
												'showCaption' => false,
												'showUpload' => false,
												'showRemove' => false,
												'showDelete' => false,
												'browseClass' => 'btn btn-primary btn-block',
												'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
												'browseLabel' =>  'Seleccione imagen 1',
												'initialPreviewAsData'=> true,
												'allowedFileExtensions' => ["jpg", "png","jpeg"],
											],
											'pluginEvents'=>[
											    "fileloaded" => "function(event, file, previewId, index, reader) {
													var idobjeto = this.id;
													var img = new Image();
													img.src = reader.result;
													img.onload = function() {
														console.log('imgwidth ',img.width)
														console.log('imgheight ',img.height)
														if ((img.width < 600 || img.width > 1000) || (img.height < 400 || img.height > 1200)) {
															$('#'+idobjeto).fileinput('cancel');  // Cancela el archivo cargado
															$('#'+idobjeto).fileinput('clear');  // Limpia el input para evitar la subida															

															var data = [];
															data['success'] = 0;
															data['msg'] = '<label>Imagen no permitida. El ancho de la imagen debe estar entre 600 y 1000 píxeles y su alto debe estar entre 400 y 1200 píxeles.</label>';     
															lanzaRespuesta(titulo_msg, data);return false;
														}
													};
													$('#archivo_imagen1').val('1');	
												}",
											    'fileerror'=>'function(event, data, msg) {
												}',
											    'fileclear'=>'function(event) {
													$("#archivo_imagen1").val("0");
												}',
											],
										]);
										$form->field($model, 'imagen1')->hiddenInput();
									?>
									<label class="nota">Solo se permite archivos tipo IMAGEN y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
									<input type="hidden" id="archivo_imagen1" name ="archivo_imagen1">
								</div>
								<div class="col-md-6 col-xs-12">
									<?php
										$array_archivos = [];$array_imagenes=[];
										if(isset($model->imagen2) && !empty($model->imagen2)){
											$array_archivos[] = array(
												'caption' => trim($model->imagen2),
												// 'width' => '120px',
												'showDelete' => true,
												'showRemove' => false,
											);
											$array_imagenes[] = Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->imagen2.'" alt="'.$model->imagen2;
										} 

										echo $form->field($model, 'imagen2')->hiddenInput()->label('Imagen 2');
										echo FileInput::widget([
											'name' => 'imagen2',
											'options'=>[
												'enctype' => 'multipart/form-data',
												'multiple'=>false,
											],
											'language' => 'es',
											'pluginOptions' => [
												'maxFileSize'=> Yii::$app->params['maxFileSize'],
												'previewClass' => "bg-warning",
												'initialPreview' => $array_imagenes,
												'initialPreviewConfig' => $array_archivos,
												'overwriteInitial'=>true,
												'minFileCount' => 0,
												'maxFileCount' => 1,
												'showCaption' => false,
												'showUpload' => false,
												'showRemove' => false,
												'showDelete' => false,
												'browseClass' => 'btn btn-primary btn-block',
												'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
												'browseLabel' =>  'Seleccione imagen 1',
												'initialPreviewAsData'=> true,
												'allowedFileExtensions' => ["jpg", "png","jpeg"],
											],
											'pluginEvents'=>[
											   "fileloaded" => "function(event, file, previewId, index, reader) {
													var idobjeto = this.id;
													var img = new Image();
													img.src = reader.result;
													img.onload = function() {
														console.log('imgwidth ',img.width)
														console.log('imgheight ',img.height)
														if ((img.width < 600 || img.width > 1000) || (img.height < 400 || img.height > 1200)) {
															$('#'+idobjeto).fileinput('cancel');  // Cancela el archivo cargado
															$('#'+idobjeto).fileinput('clear');  // Limpia el input para evitar la subida															
															
															var data = [];
															data['success'] = 0;
															data['msg'] = '<label>Imagen no permitida. El ancho de la imagen debe estar entre 600 y 1000 píxeles y su alto debe estar entre 400 y 1200 píxeles.</label>';      
															lanzaRespuesta(titulo_msg, data);return false;
														}
													};
													$('#archivo_imagen2').val('1');
												}",
											   'fileerror'=>'function(event, data, msg) {
												}',
											    'fileclear'=>'function(event) {
													$("#archivo_imagen2").val("0");
												}',
											],
										]);
									?>
									<label class="nota">Solo se permite archivos tipo IMAGEN y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
									<input type="hidden" id="archivo_imagen2" name ="archivo_imagen2">
								</div>
							</div>
							<div class = "col-md-12 col-xs-12"><br/></div>

							<div class = "col-md-12 col-xs-12">
								<div class="col-md-4 col-xs-12">
									<?php
										echo $form->field($model, 'clase')->widget(Select2::classname(), [
											'data' => $array_clase_alistamiento,
											'language' => 'es',
											'options' => ['placeholder' => 'Seleccione clase ...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>

								<div class="col-md-2 col-xs-12">
									<?php
										echo $form->field($model, 'items_marcados')->widget(Select2::classname(), [
											'data' => ['0' => 'NO', '1' => 'SI'],
											'language' => 'es',
											'options' => ['placeholder' => 'Seleccione clase ...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>

								<div class="col-md-3 col-xs-12">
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

							<div class="col-md-12 clearfix"><br/></div>

							<div class = "col-md-12 col-xs-12">
								<div class="col-md-10"><label><b>Grupo Tareas Inspección</b></label></div>
	
								<div id="NCampo" onclick="CrearCampo()" class="col-md-2 btn-default btn btn-sm text-right">
									<span class="glyphicon glyphicon-plus" title="Agregar Campo"></span> <label>Agregar Grupo</label>
								</div>

								<div id="DivColumna" class="panel panel-default col-md-12">
									<br/>
									<div id="div_campos_tabla" class="col-md-12 col-xs-12" style="overflow: auto; max-height: 480px; min-height: 10px"></div>
								</div>
							</div>

							<div class="col-md-12 clearfix"><hr/></div>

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

	$array_campos_asociados = [];
	foreach($model->tipoAlistamientoCampos AS $data){
		if($data->activate == 1){
			$array_campos_asociados[] = $data->id_campo;
		}
	}
	// echo "<pre>";print_r($array_campos_asociados);
?>
<script type="text/javascript">
    var titulo_msg = '<label>CREACIÓN TIPO INSPECCIÓN</label>';
	var array_campo = <?php echo json_encode($array_campo, JSON_FORCE_OBJECT)?>;
	var array_campos_asociados = <?php echo json_encode($array_campos_asociados, JSON_FORCE_OBJECT)?>;
	var elementos = 1;
    $(function() {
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

		// Se crea campos asociados
		$.each(array_campos_asociados, function(key, value) {
			CrearCampo(value)
		});

        //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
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

            respuesta = ValidarCampos();
            if(respuesta){ 
                data['success']=0;
                data['msg']=respuesta;
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //validar que no haya un tipo de documento con el mismo código
            if($("#tipoalistamiento-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tipoalistamiento%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#tipoalistamiento-codigo").val(), 'edicion': '<?=$model->id_tipo_alistamiento?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>El tipo inspección que desea crear ya existe</label>';  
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
    });

	function CrearCampo(selected_campo=null) {
		var data = [];
        var valido = 'S';
        var respuesta = ValidarCampos();
        if(respuesta){
            valido = 'N';
			data['success'] = 0;
			data['msg'] = respuesta; 
			lanzaRespuesta(titulo_msg, data);return false;
        }

        if(valido == 'S'){
			var options_campo = '';
			$.each(array_campo, function(key, value) {
				options_campo+= '<option value = "'+key+'">'+value+'</option>';
			});

			var cadena = '<div class = "col-md-12 col-x-12 fila" id="divcampo'+elementos+'">';
			cadena+= '<p id = "" class = "classTituloCampo"><span><label>Grupo '+elementos+'</label></span></p><br/>';
			cadena+= '<div class="col-md-12 col-xs-12"><br/>';
			cadena+= '<div class="col-md-1 col-x-12"><label>Grupo</label></div>';
			cadena+= '<div class="col-md-10 col-x-12"><select id="campo'+elementos+'" name="campo[]" data-id="'+elementos+'" class="form-control Campo" placeholder = "Grupo" onchange = "">'+options_campo+'</select></div>';
			cadena+= '<div class="col-md-1 col-x-12 text-left"><span onclick="QNCampo(this)" data-id = "'+elementos+'" class="glyphicon glyphicon-remove text-danger btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Eliminar Grupo</label>" aria-hidden="true"></span></div>';
			cadena+= '</div>';
			cadena+= '<div class="row col-xs-12"><br></div>';

			$("#DivColumna #div_campos_tabla").append(cadena);

			$(".Campo").select2({
				placeholder: "Seleccione ...",
				allowClear: true,
				theme: "krajee",
			}).on("select2:select", function(e){
				validarRepeticionCampo(this);
			}).on("select2:unselect", function(e) {
			});

			$("#campo"+elementos).val(null).trigger('change');

			if(selected_campo){
				$("#campo"+elementos).val(selected_campo).trigger('change');
			}

			elementos++;
		}

		$('[data-toggle="tooltip"]').tooltip();
	}

	function ValidarCampos(){
		var msg = '';
		$(".Campo").each(function(){
			if(this.value == '')
				msg = '<label>Seleccione todos Grupos agregados</label>';
		});
		if(msg != ''){
			return msg;
		}
	}

	function validarRepeticionCampo(obj){
		// console.log('id seleccionado',$(obj).context.attributes.id.value)
		// console.log('val seleccionada ',$(obj).val());
		// console.log('text seleccionada ',$('#'+$(obj).context.attributes.id.value+' option:selected').text());

		var campo_valido = 'S';
		var data = [];
		$(".Campo").each(function(){
			if(!($(this).context.attributes.id.value == $(obj).context.attributes.id.value) && $(this).val() == $(obj).val()){
				console.log('repetido')
				campo_valido = 'N';
			}

		});
		if(campo_valido == 'N'){
			data['success'] = 0;
			data['msg'] = '<label>El Grupo <u><em>'+$('#'+$(obj).context.attributes.id.value+' option:selected').text()+'</em></u> fue ya asociado al alistamiento.</label>';
			$(obj).val(null).trigger('change');
			lanzaRespuesta(titulo_msg, data);return false;
		}
	}

	function QNCampo(obj){
		id_borrar = $(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar éste grupo</label>', 'eliminar('+id_borrar+')');
	}
	
	function eliminar(id_eliminar){
		$("#divcampo"+id_eliminar).remove();
		$('#myModal').modal('hide');
	}
</script>
