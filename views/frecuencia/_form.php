<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Frecuencia */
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

	.select2-container--krajee .select2-selection--single .select2-selection__rendered{
		font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}
		
		
	.select2-container--krajee .select2-results__option{
			font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
			text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}
		
		
	.select2-container--krajee .select2-selection{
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
                                <?= $form->field($model, 'id_sistema_medida')->hiddenInput() ?>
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
                                </div>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-4">
                                    <?php
                                        echo $form->field($model, 'id_variable_control')->widget(Select2::classname(), [
                                            'data' => $array_variable_control,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
											'pluginEvents' => [
											   "select2:select" => "function() {
													$('#frecuencia-id_sistema_medida').val(array_variable_control_unidad_medida[this.value]).trigger('change');
													$('#unidadmedida').html(array_sistema_medida[array_variable_control_unidad_medida[this.value]]);
												}",
											   "select2:unselect" => "function() {
													$('#unidadmedida').html('-');
												}" 
											]
                                        ]);
                                    ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-2">
                                    <?= Html::label($model->getAttributeLabel('id_sistema_medida')) ?>
									<br/>
                                    <?= Html::label($model->sistemaMedida->nombre, 'unidadmedida', ['id' => 'unidadmedida', 'class' => 'form-control']) ?>
                                </div>

                                <div class="col-md-2">
                                    <?= $form->field($model, 'valor')->textInput(['maxlength' => true]) ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>

                                <div class="col-md-2">
                                    <?= $form->field($model, 'ponderacion')->textInput(['maxlength' => true]) ?>
                                </div>

                                <div class="col-md-2">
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
	var titulo = '<label>CREACIÓN FRECUENCIA</label>';
    var array_variable_control_unidad_medida = <?php echo json_encode($array_variable_control_unidad_medida)?>;
    var array_sistema_medida = <?php echo json_encode($array_sistema_medida)?>;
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
                data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';          
                event.preventDefault();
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

            //validar que no haya una persona con el mismo documento
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=frecuencia%2Frevisarexistentes'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'identificacion': $("#frecuencia-codigo").val(), 'edicion': '<?=$model->id_frecuencia?>'},
                success: function (resp) {
                    if(resp == 1){
                        data['success'] = 0;
                        data['msg'] = '<label>La frecuencia que desea crear ya existe</label>';  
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
            $btn.button('reset');
        });
    });
</script>