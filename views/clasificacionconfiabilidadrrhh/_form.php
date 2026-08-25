<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\clasificacionconfiabilidadrrhh */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-clasificacionconfiabilidadrrhh
        ");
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
                                <?= $form->field($model, 'impacto_desempeno')->hiddenInput(['style' =>'width:1000px !important; height:0px !important;' ]) ?>
                            </div>

                            <div class = "col-md-12">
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
                                    <?= $form->field($model, 'descripcion')->textInput(['maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-3">
                                    <?php
                                    $array_tematica=Yii::$app->params['tematica_desempeno'];
                                    foreach ($array_tematica as $key => $value) {
                                                $tematica[$value['id_tematica_desempeno']] = $value['nombre'];
                                            }
                                        echo $form->field($model, 'tematica')->widget(Select2::classname(), [
                                            'data' => $tematica,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione Temática ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'clas_etap_comp_id')->widget(Select2::classname(), [
                                            'data' => $array_clas_etapa,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione Clas. etapa...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                                
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'clas_resu_espe_id')->widget(Select2::classname(), [
                                            'data' => $array_clas_resultado,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione Clas. resultado...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                                
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'sistema_medida_id')->widget(Select2::classname(), [
                                            'data' => $array_unidad_medida,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione unidad medida...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                                
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-2">
                                    <label for="calificacion">Intervalo Calificación</label>  
                                    <div class="row">
                                        <?php
                                            $calificacion  = $model->calificacion;
                                            $camposcalificacion = explode("y", $calificacion);
                                        ?>

                                        <div class="col-md-6"> <input type="text" id="calificacion1" name="calificacion1" value = "<?=$camposcalificacion[0]?>" class="form-control" onkeyup="Classcalificacion(this)" onchange="Classcalificacion(this)" placeholder="Min"></div>
                                        <div class="col-md-6"> <input type="text" id="calificacion2" name="calificacion2"  value = "<?=$camposcalificacion[1]?>" class="form-control" onkeyup="Classcalificacion(this)" onchange="Classcalificacion(this)" placeholder="Max"></div>
                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                     </div>
                                     <?= $form->field($model, 'calificacion')->hiddenInput(['style' =>'width:1000px !important; height:0px !important;' ]) ?>
                                    </div>


                                    <div class="col-md-4">
                                    <?= $form->field($model, 'explicacion_calificacion')->textInput(['maxlength' => true]) ?>
                                </div>
                                <div class="col-md-2">
                                    <?= $form->field($model, 'puntos_perdidos')->textInput(['maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-4">
                                    <?php
                                        echo Html::label('Cargos que reporta').'<br/>';
                                        echo Select2::widget([
                                            'id' => 'lider_servicio',
                                            'name' => 'lider_servicio',
                                            'data' => $array_cargos,
                                            'value' => isset($array_asociacioncargoLider)?$array_asociacioncargoLider:[],
                                            'options' => [
                                                'multiple' => true, 
                                                'placeholder' => 'Seleccione persona que puede generar estas novedades ...',
                                                'class' => 'requerido clasificacionconfiabilidadNCargoLider',
                                                'aria-required'=> 'false'
                                            ],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
                            </div>
                                
                            <div class = "col-md-12">
                                <div class="col-md-4">
                                    <?php
                                        echo $form->field($model, 'id_categoria')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['categoria_novedad'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione categoría ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
                                <div class="col-md-4">
                                    <?= $form->field($model, 'responsable_id')->textInput(['maxlength' => true]) ?>
                                </div>
                                <div class="col-md-4">
                                    <?php
                                        echo Html::label('Cargos que aplica').'<br/>';
                                        echo Select2::widget([
                                            'id' => 'id_cargo',
                                            'name' => 'id_cargo',
                                            'data' => $array_cargos,
                                            'value' => isset($array_asociacioncargoLider)?$array_asociacioncargo:[],
                                            'options' => [
                                                'multiple' => true, 
                                                'placeholder' => 'Seleccione cargos...',
                                                'class' => 'requerido clasificacionconfiabilidadNCargo',
                                                'aria-required'=> 'false'
                                            ],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-4">
                                    <?= $form->field($model, 'fuente_informacion')->textInput(['maxlength' => true]) ?>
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
                                <div class="col-md-4">
                                    <?php
                                        echo $form->field($model, 'id_area')->widget(Select2::classname(), [
                                            'data' => $array_area,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione área ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-12">
                                    <label><input type="checkbox" id="impacto" name="impacto" value="impacto" onclick="Checkbox()">
                                         Éste factor de calificación de confiabilidad no tendrá impacto en el % de calificación final en el indicador de confiabilidad humana.</label>
                                    <br>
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
    var titulo_msg = '<label>CREACIÓN CALIFICACIÓN DE CONFIABILIDAD RRHH</label>';
    $(function() {
        if($('#clasificacionconfiabilidadrrhh-impacto_desempeno').val()==0){
            ($('#impacto').prop("checked",true));
        }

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
        }else{
			Checkbox();
		}

        $("label[for='clasificacionconfiabilidadrrhh-calificacion']").remove();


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

            //validar que no haya una clasificacionconfiabilidadrrhh con el mismo código
            if($("#clasificacionconfiabilidadrrhh-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=clasificacionconfiabilidadrrhh%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#clasificacionconfiabilidadrrhh-codigo").val(), 'edicion': '<?=$model->id_clas_conf_rrhh?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>La calificación de confiabilidad que desea crear ya existe</label>';  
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

    function Checkbox(){
        console.log('entra al check');
        if(($('#impacto').prop("checked"))){
            $('#clasificacionconfiabilidadrrhh-impacto_desempeno').val('0');
        }else{
            $('#clasificacionconfiabilidadrrhh-impacto_desempeno').val('1');
        }
    }


    function Classcalificacion(obj){
        console.log(obj);
        if($.trim($('#calificacion1').val()) && $.trim($('#calificacion2').val())){
            $('#clasificacionconfiabilidadrrhh-calificacion').val($('#calificacion1').val()+' y '+$('#calificacion2').val());
            $('#clasificacionconfiabilidadrrhh-calificacion').focus();
            $('#clasificacionconfiabilidadrrhh-calificacion').blur();
        } else{
            $('#clasificacionconfiabilidadrrhh-calificacion').val('');
            $('#clasificacionconfiabilidadrrhh-calificacion').focus();
            $('#clasificacionconfiabilidadrrhh-calificacion').blur();
        }
        $('#'+obj.id).focus();
    }
</script>
