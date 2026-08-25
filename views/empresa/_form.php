<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\file\FileInput;
use kartik\date\DatePicker; 

/* @var $this yii\web\View */
/* @var $model app\models\Empresa */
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
// echo"<pre>";print_r(Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->logo);die;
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
                                 <input type="text" name="nombre_carpeta_actual" value="<?=$model['nombre']?>"/>
                                 <input type="text" name="nombre_logo_actual" value="<?=$model['logo']?>"/>
                            </div>

                            <div class = "col-md-12"></br>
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

                                <div class="col-md-5">
                                     <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-4">
                                    <?= $form->field($model, 'identificacion')->textInput(['maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>
                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?php
                                        echo $form->field($model, 'descripcion')->textInput(['maxlength' => true]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'direccion')->textInput(['maxlength' => true]) ?>
                                </div>
                            </div>
                             <div class = "col-md-12">
                                <div class="col-md-3">
                                    <?= $form->field($model, 'celular')->textInput(['maxlength' => true]) ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'telefono')->textInput() ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'fecha_habilitacion')->widget(DatePicker::classname(), [
                                        'options' => ['placeholder' => 'Seleccione fecha'],
                                        'readonly' => true,
                                        'language' => 'es',
                                        'pluginOptions' => [
                                            'format' => 'yyyy-mm-dd',
                                            'todayHighlight' => true,
                                            'autoclose' => true,
                                            'endDate' => 'now',
                                        ],
                                        'pluginEvents' => [
                                        ]
                                    ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'nro_resolucion_habilitacion')->textInput(['maxlength' => true]) ?>
                                </div>
                            </div>
                            <div class = "col-md-12">
                                <div class="col-md-6">
                                    <?php
                                        echo $form->field($model, 'id_localidad')->widget(Select2::classname(), [
                                            'data' => $lista_localidades,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione Localidad ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-6">
                                    <?php
                                        echo $form->field($model, 'id_tipo_empresa')->widget(Select2::classname(), [
                                            'data' => $array_tipo_empresas,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione el tipo de empresa ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>
                            <div class = "col-md-12">
                                <div class="col-md-4">
                                    <?php
                                        echo $form->field($model, 'id_empleado_representante_legal')->widget(Select2::classname(), [
                                            'data' => $array_empleados,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione el representante legal ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-4">
                                    <?= $form->field($model, 'id_misionalidad')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['misionalidad'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione el misionalidad ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

								<div class = "col-md-4">
                                    <?= $form->field($model, 'id_tamano_organizacion')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['tamano_organizacion'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione el tamaño ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
								</div>
                            </div>

                            <div class="col-md-12">
                                <div class="col-md-12">
                                    <?php
										echo $form->field($model, 'logo')
											->hiddenInput()
											->label($model->getAttributeLabel('logo').' <span class="btn btn-xs btn-primary" onclick="copiarUrl()"><span class="glyphicon glyphicon-copy" aria-hidden="true"></span> Copy Url</span>');

                                        $array_archivos = [];$array_imagenes=[];
                                        if(isset($model->logo) && !empty($model->logo)){
                                            $array_archivos[] = array(
                                                'caption' => trim($model->logo),
                                                // 'width' => '120px',
                                                'showDelete' => true,
                                                'showRemove' => false,
                                            );
                                            $array_imagenes[] = Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->logo;

                                        } 

                                        echo FileInput::widget([
                                            'name' => 'logo',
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
                                                'browseLabel' =>  'Seleccione logo',
                                                'initialPreviewAsData'=> true,
                                                'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                            ],
                                            'pluginEvents'=>[
                                               "fileloaded" => "function(event, file, previewId, index, reader) {
                                                    $('#enviar').removeAttr('disabled');
                                                }",
                                               'fileerror'=>'function(event, data, msg) {
                                                    $("#enviar").attr("disabled","disabled");
                                                }'
                                            ],
                                        ]);
                                    ?>
                                </div>
                            </div>

							<div class="col-md-12"><hr></div>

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
    var titulo_msg = '<label>CREACIÓN EMPRESA</label>';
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
                $(".datepicker").datepicker("hide");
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

            if(!$("#empresa-fecha_habilitacion").val()){
                datos_completos = 'N';
            }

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
            if($("#empresa-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=empresa%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#empresa-codigo").val(), 'edicion': '<?=$model->id_empresa?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>la empresa que desea crear ya existe</label>';  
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

	function copiarUrl(){
		navigator.clipboard.writeText('<?=Yii::$app->request->hostInfo.'/'.Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->logo?>').then(function() {
			console.log('Texto copiado al portapapeles');
		}).catch(function(err) {
			console.error('Error al copiar el texto: ', err);
		});
	}
</script>







