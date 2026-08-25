<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Ciudad */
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

foreach($model->rules() AS $key => $data){
	if($data[0][0] == 'codigo'){
		$maxlength_codigo = (int)$data['max'];
	}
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
                                <?=Html::textInput('nombre_localidad', 'Principal', ['id'=> 'nombre_localidad', 'class' => 'form-control']);?>
                                <?=Html::textInput('codigo_localidad', 'Princi', ['id'=> 'codigo_localidad', 'class' => 'form-control']);?>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-3">
                                    <?php
                                        if(empty($model->codigo) || isset($permisos[11])){
											$codigo_ciudad  = substr($model->codigo, strlen($model->departamento->codigo), strlen($model->codigo));
											$maxlength = $maxlength_codigo - strlen($model->departamento->codigo);
											?>
												<div class = "row" style="">
													<div class="col-md-12">
														<?=Html::label($model->getAttributeLabel('codigo').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" 
														data-content="El código de la primera casilla es el departamento y la segunda es la ciudad"></span>');?>
													</div>
													<div class="col-md-3">
														<label id = "codigo_departamento" class="form-control"><?=$model->departamento->codigo?></label>
													</div>
													<div class="col-md-9">
														<?= $form->field($model, 'codigo')->textInput(['value' => $codigo_ciudad, 'maxlength' => $maxlength]); ?>
													</div>
												</div>
											<?php
                                        }else{
                                            echo '<label>Código</label><br/><label class="form-control">'.strtoupper($model->codigo).'</label>';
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
                                <div class="col-md-3">
                                    <?= $form->field($model, 'indicativo')->textInput() ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'capital')->widget(Select2::classname(), [
                                            'data' => ['0'=>'NO', '1' => 'SI'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione si es capital ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
                                <div class="col-md-6">
                                    <?php
                                        echo $form->field($model, 'id_departamento')->widget(Select2::classname(), [
                                            'data' => $array_departamento,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione estado ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
											'pluginEvents' => [
											   "select2:select" => "function() {
													console.log(array_departamento_codigo[this.value]);
													$('#codigo_departamento').html(array_departamento_codigo[this.value]);
													var maxlength = maxlength_codigo - parseInt($('#codigo_departamento').html().length);
													$('#ciudad-codigo').attr('maxlength', maxlength);
												}",
											   "select2:unselect" => "function() {
													$('#codigo_departamento').html('');
												}" 
											]
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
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
    var maxlength_codigo = <?=$maxlength_codigo?>;
    var titulo_msg = '<label>CREACIÓN CIUDAD</label>';
    var array_departamento_codigo = <?php echo json_encode($array_departamento_codigo)?>;
    $(function() {
		$('label[for="ciudad-codigo"]').remove();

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

            //validar que no haya una persona con el mismo documento
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=ciudad%2Frevisarexistentes'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'identificacion': $("#codigo_departamento").html()+''+$("#ciudad-codigo").val(), 'edicion': '<?=$model->id_ciudad?>'},
                success: function (resp) {
                    if(resp == 1){
                        data['success'] = 0;
                        data['msg'] = '<label>La ciudad que desea crear ya existe</label>';  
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

            $btn.button('reset');
        });
    });
</script>

