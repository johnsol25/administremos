<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model app\models\Campo */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-Campo");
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

	#DivOpciones .asterisco_oblig{
		position: relative !important;
		float: right;
		top: -18px !important;
		left: 16px !important;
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
                    <div class="col-md-12">

                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>

                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                            </div>

                            <div class = "col-md-12">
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
                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?= $form->field($model, 'label')->textInput(['maxlength' => true])->label('Etiqueta'); ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-12">
									<?= $form->field($model, 'texto_ayuda')->widget(CKEditor::className(), [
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

                            <div class = "col-md-12">
                                <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'tipo_campo')->widget(Select2::classname(), [
                                            'data' => ['checkbox'=>'Seleccionable','title'=>'Titulo'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione ...'],
                                            'pluginOptions' => [
                                                'allowClear' => false
                                            ],
											
											
											
											'pluginEvents' => [
											   "select2:select" => "function() {
													if(this.value == 'title'){
														$('div#SeccionTareasGrupo').addClass('hide');
													}else{
														$('div#SeccionTareasGrupo').removeClass('hide');
													}
												}",
											   "select2:unselect" => "function() {

												}" 
											]
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-3">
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
							<?php
								$mostrar = '';
								if($model->tipo_campo == 'title'){
									$mostrar = 'hide';
								}
							?>
							<div id="SeccionTareasGrupo" class = "<?=$mostrar?> col-md-12 col-xs-12">
								<div class="col-md-10"><label><b>Tareas Grupo</b></label></div>
								<div class="col-md-12">
									<div class="panel panel-default col-md-12">
										<div class="col-md-12"><br/></div>
										<div class="col-md-11"></div>
										<div id="NOpcion" class="col-md-1 btn-default btn btn-sm text-right">
											<span class="glyphicon glyphicon-plus" title="Agregar"></span> Agregar
										</div>
										<div id="DivOpciones" class="panel panel-default col-md-12 col-xs-12"><br>
											<?php
											$count = count($model->campoOpcions ?? []);
											if($count == 0){?>
												<div id="div_opcion-1">
													<div class="col-md-1 col-xs-12"><label>Tarea</label></div>
													<div class="col-md-10 col-xs-10">
														<?php
															echo Select2::widget([
																'id' => 'opcion',
																'name' => 'opcion[]',
																'size' => Select2::SMALL,
																'data' => $array_opcion,
																'value' => null,
																'options' => [
																	'multiple' => false, 
																	'aria-required' => 'false',
																	'placeholder' => 'Seleccione ...',
																	'class' => 'form-control classOpcion',
																	'titulo' => 'Opción',
																	'tab' => 'accidente',
																],
																'pluginOptions' => [
																	'allowClear' => true
																],
															]);
														?>
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
													</div>
													<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
												</div>
											<?php }else{
												foreach($model->campoOpcions AS $key => $data){?>
													<div id="div_opcion-<?=($key+1)?>">
														<div class="col-md-1 col-xs-12"><label>Tarea</label></div>
														<div class="col-md-10 col-xs-10">
															<?php
																echo Select2::widget([
																	'id' => 'opcion'.($key+1),
																	'name' => 'opcion[]',
																	'size' => Select2::SMALL,
																	'data' => $array_opcion,
																	'value' => $data->opcion->id_opcion,
																	'options' => [
																		'multiple' => false, 
																		'aria-required' => 'false',
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control classOpcion',
																		'titulo' => 'Opcion',
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
															<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														</div>
														<?php if($key > 0){?>
															<div class="col-md-1 col-xs-12">
																<div id = "icono_borrado_opcion" class="col-md-12 text-right">
																	<button type = "button" class = "btn btn-xs btn-danger" onclick="QOpcion(this)" data-id = "<?=($key+1)?>">
																	<span class="glyphicon glyphicon-remove" title="Eliminar Opción" aria-hidden="true"></span> Borrar</button>
																</div>
															</div>	
														<?php } ?>
														<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
													</div>
													<?php
												}
											}?>
										</div>
									</div>
								</div>
							</div>

                            <div class = "col-md-12">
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
<script type="text/javascript">
    var titulo_msg = '<label>CREACIÓN GRUPO TAREAS INSPECCIÓN</label>';
	var elementos_opcion = 0;
	var array_opcion = <?php echo json_encode($array_opcion, JSON_FORCE_OBJECT)?>;
	// console.log(array_opcion)
    $(function() {
		var data = [];
		$("#NOpcion").click(function() {
			var valido = 'S';
			var respuesta = validarCamposOpcion();
			if(respuesta){
				valido = 'N';
			} 

			if(valido == 'S'){
				var cadena = '<div id='+'div_opcion-'+elementos_opcion+'>';

				cadena+= '<div class="col-md-1"><label><b>Tareas</b></label></div>';
				cadena+= '<div class="col-md-10"><select id="opcion" class="form-control form-control-sm select2 classOpcion" name="opcion[]" data-id = "opcion'+elementos_opcion+'" aria-required="false">';
				if(array_opcion){
					$.each(array_opcion, function(key, value) {
						cadena+= '<option value = "'+key+'">'+value+'</option>';
					});
				}
				cadena+= '</select><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></div>';
				cadena+= '<div class="col-md-1"><div id = "icono_borrado_opcion" class="col-md-12 text-right"><button type = "button" class = "btn btn-xs btn-danger" onclick="QOpcion(this)" data-id = "'+elementos_opcion+'"><span class="glyphicon glyphicon-remove" title="Eliminar Opción" aria-hidden="true"></span> Borrar</button></div></span></div>';

				cadena+= '<div class="col-md-12 col-xs-12 clearfix"><hr/></div>';
				cadena+= '</div>';
				$("#DivOpciones").append(cadena);

				$("select[data-id='opcion"+elementos_opcion+"']").select2({
					placeholder: "Seleccione ...",
					allowClear: true,
					theme: "krajee",
					// data: array_opcion,
				}).on("select2:select", function(e) {

				}).on("select2:unselect", function(e) {

				});
				$("select[data-id='opcion"+elementos_opcion+"']").val('').trigger('change');

				elementos_opcion++;
			}else{
				data['msg'] = respuesta;
				lanzaRespuesta(titulo_msg, data);
			}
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

			var respuesta = validarCamposOpcion();
			if(respuesta && $('#campo-tipo_campo').val() != 'title'){
                data['success'] = 0;
                data['msg'] = respuesta;
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
			} 

            //validar que no haya un tipo de documento con el mismo código
            if($("#campo-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=campo%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#campo-codigo").val(), 'edicion': '<?=$model->id_campo?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>El campo que desea crear ya existe</label>';  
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

	function validarCamposOpcion(){
		var msg = '';
		var array_opcion_seleccionada = [];
		$(".classOpcion").each(function(){
			if(!$(this).val()){
				msg = '<label>Debe seleccionar la tarea inspección</label>';
			}else{
				array_opcion_seleccionada[array_opcion_seleccionada.length] = $(this).val();
			}
		});

		if(array_opcion_seleccionada.length > 0 && validarDuplicadosArray(array_opcion_seleccionada).length > 0){
			msg = '<label>No se puede seleccionar una tarea inspección más de un vez</label>';
		}

		if(msg != ''){
			return msg;
		}		
	}

	function QOpcion(obj){
		id_borrar = 'div_opcion-'+$(obj).attr('data-id');
		lanzaConfirmacion(titulo_msg,'<label>Realmente desea eliminar ésta tarea inspección</label>', "eliminar('"+id_borrar+"')");
	}

	function eliminar(id_eliminar){
		$("#"+id_eliminar).remove();
		$('#myModal').modal('hide');
	}
</script>
