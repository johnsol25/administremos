<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use dosamigos\ckeditor\CKEditor;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model app\models\Opcion */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-Opcion");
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
							</div>

                            <div class="col-md-12">
								<div class="col-md-12">
									<div class="12"><label>Tarea</label> <span class="glyphicon glyphicon-asterisk text-danger"></span></div>
									<div class="panel panel-default">
										<div class="panel-body">
											<div class="col-md-6">
												<?php
													echo Html::label('Seleccione <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Lista de tareas administremos"></span>');

// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup =  repo.text+' - <span style="color:#00000F"><b>'+repo.taxonomia+'</b></span>';

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

													// Register the formatting script
													$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

													echo Select2::widget([
														'name' => 'id_tarea',
														'id' => 'id_tarea',
														// 'data' => $array_tareas,
														'language' => 'es',
														'options' => [
															'placeholder' => 'Seleccione tarea ...',
															'class' => 'requerido',
															'data-id' => 'Complemento',
														],
														'pluginOptions' => [
															'allowClear' => true,
															'minimumInputLength' => 3,
															'ajax' => [
																'url' => Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fbusquedatareasajax',
																'dataType' => 'json',
																'delay' => 350,
																'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
																'processResults' => new JsExpression('function(data, params) {
																	$("#id_tarea_politica").focus();
																	return {
																		results: $.map(data, function (item) {
																			return {
																				id: item.id_tarea_politica,
																				text: item.nombre,
																				taxonomia: item.taxonomia
																			}
																		})
																	};
																}'),
																'cache' => true
															],
															'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
															'templateResult' => new JsExpression('formatRepo'),
														],
														'pluginEvents' => [
														   "select2:select" => "function() {
															   $('#tarea').val('');
																$('#opcion-nombre').val($('#'+$(this).context.id+' option:selected').text())
															}",
														   "select2:unselect" => "function() {
															   $('#opcion-nombre').val('');
															}"
														]
													]);
												?>
											</div>
											<div class="col-md-6">
												<?php
													echo Html::label('Digite <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Digite la tarea si no se encuentra en la lista de tarea administremos"></span>');
													echo Html::textInput('tarea', $model->nombre, ['id'=> 'tarea', 'class' => 'form-control', 'placeholder' => 'Digite ...']);
												?>
											</div>
											<div class = "col-md-12">
												<h5>
													<span class="label label-info">
														<span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
														<label>Seleccione ó digite la tarea deseada</label>
													</span>
												</h5>
											</div>
										</div>
									</div>
								</div>
								<div style="display: block;margin-left: 13px !important;"><?= $form->field($model, 'nombre')->hiddenInput(['maxlength' => true])->label(''); ?></div>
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
                                        echo $form->field($model, 'uso')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['uso_opcion'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione uso ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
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
    var titulo_msg = '<label>CREACIÓN TAREA INSPECCIÓN</label>';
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

		$('#tarea').on('keydown', function() {
			$('#id_tarea').val('').trigger('change');
			$('#opcion-nombre').val($(this).val());
		});

		$('#tarea').on('change', function() {
			$('#id_tarea').val('change');
			$('#opcion-nombre').val($(this).val());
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

            //validar que no haya un tipo de documento con el mismo código
            if($("#opcion-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=opcion%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#opcion-codigo").val(), 'edicion': '<?=$model->id_opcion?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>La tarea inspección que desea crear ya existe</label>';  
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
</script>