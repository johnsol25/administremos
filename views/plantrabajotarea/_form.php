<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model app\models\PlanTrabajoTarea */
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
                                </div>

                                <div class="col-md-9">
                                    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
                                </div>
                            </div>

							<div class = "col-md-12">
								<div class="col-md-11 col-xs-12">
									<label>Archivo</label><br>
									<?php
										// Control display of widget elements
										echo FileInput::widget([
											'name' => 'archivo',
											// 'id' => 'archivo',
											'options'=>[
												'enctype' => 'multipart/form-data',
												'multiple'=>false,
											],
											'language' => 'es',
											'pluginOptions' => [
												'maxFileSize'=> Yii::$app->params['maxFileSize'],
												'previewClass' => "bg-warning",
												'showPreview' => false,
												'showCaption' => true,
												'showRemove' => true,
												'showUpload' => false,
												'browseClass' => 'btn btn-primary btn-block',
												'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
												'browseLabel' =>  'Examinar',
												'initialPreviewAsData'=> true,
												// // 'allowedFileTypes' => ["imagen"],
												'allowedFileExtensions' => ["jpg", "png","jpeg","pdf"],
											]
										]);
									?>
									<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
								</div>
								<?php
									foreach($model->documentos AS $value){
										if($value->activate == 1){
											$doc = $value->nombre;
										}
									}
									if(isset($model->documentos[0]->attributes['nombre'])){?>
										<div class="col-md-1 col-xs-12"><br>
											<span id="" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$doc?>')"></span>
										</div>
									<?php }
								?>
							</div>

                            <div class = "col-md-12">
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
	
    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4>VER DOCUMENTO</h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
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
                data['msg'] = 'Falta campos por llenar que son obligatorios';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta('CREACIÓN PLAN TRABAJO', data);return false;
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
                data['msg'] = 'La información digitada es incorrecta';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta('CREACIÓN PLAN TRABAJO', data);return false;
            }

            //validar que no haya una plan trabajo con el mismo código
            if($("#plantrabajotarea-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=plantrabajotarea%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#plantrabajotarea-codigo").val(), 'edicion': '<?=$model->id_plan_trabajo_tarea?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = 'El plan trabajo que desea crear ya existe';  
                            event.preventDefault();
                            $btn.button('reset');
                            $('#loading').addClass('hide');
                            lanzaRespuesta('CREACIÓN PLAN TRABAJO', data);return false;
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
	
	//recibe nombre documento
	function verdocumento(documento){
		var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/tareas/'+documento;
		$("#visor").error(function() {
		   $("#visor").hide();
		   $("#visor_pdf").show();
		   $("#visor_pdf").attr("src",src);
		}).attr("src", src);
		$("#visor").show();
		$("#visor_pdf").hide();
		$("#visor_archivo").modal('show');
	}
</script>
