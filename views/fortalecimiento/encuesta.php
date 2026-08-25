<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model app\models\ContactForm */

//use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\captcha\Captcha;
use yii\bootstrap\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\Tabs;
use yii\bootstrap\Button;
use yii\jui\DatePicker;
use yii\web\JqueryAsset;
use kartik\select2\Select2;

//echo "<pre>";print_r(Yii::$app->params['reglas_campos_encuesta']);die;
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}
Yii::$app->params['preguntas-encuesta'] = $lista_campos;
$id_formulario = '';

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    .label_seleccion{
        color: blue;

    }
</style>
<div class = "container">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><?= Html::encode($modulo) ?></h4></div>
                <div class="panel-body">
                    <?php 
                    $form = ActiveForm::begin([
                        'id' => $id_formulario = 'encuesta-form',
                        'method' => 'post',
                        'enableClientValidation' => true,
                    ]); 
                    ?>
                    <div class="hide">
                        <?php 
                            // echo $form->field($model, 'id_configuracion_encuesta')->textInput(['value' => Yii::$app->params['id_configuracion_encuesta']]);
                            // echo $form->field($model, 'id_empresa')->textInput(['value' => Yii::$app->user->identity->id_empresa]);
                            // echo $form->field($model, 'preguntas_resueltas')->textInput(['autofocus' => true]); 
                        ?>
                    </div>
                    <hr class="colorgraph">
                    <div class="panel panel-default">
                      <div class="panel-heading"><?= Html::encode($this->title) ?></div>
                      <div class="panel-body">
                        <div class="col-lg-12 text-default">
                            <h4><p><b>Justificación para elaborar la encuesta.</b></p></h4>
                            <h5><p><?= $tipo_empresa->razon_encuesta ?></p></h5>
                        </div>
                        <div class="col-lg-12">
                            <div>
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs" id="myTabs" role="tablist">
                                    <li role="presentation" class="active nav-item"><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Datos personales</a></li>
                                    <li role="presentation"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">Preguntas</a></li>
                                </ul>

                              <!-- Tab panes -->
                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane active " id="home">
                                        <div class="col-md-12 clearfix"><br/></div>
                                        <div class="col-md-2">
                                            <?= $form->field($model, 'identificacion')->textInput(['autofocus' => true]) ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                                echo $form->field($model, 'lugar_expedicion')->widget(Select2::classname(), [
                                                    'data' => $lista_ciudades,
                                                    'language' => 'es',
                                                    'options' => ['placeholder' => 'Seleccione lugar ...'],
                                                    'pluginOptions' => [
                                                        'allowClear' => true
                                                    ],
                                                ]);
                                            ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                                echo $form->field($model, 'genero')->dropdownList($lista_generos,
                                                    ['prompt'=>'Seleccione género']
                                                );
                                            ?>
                                        </div>
                                        <div class="col-md-2">
                                            <?php
                                               echo $form->field($model, 'fecha_nacimiento')->widget( yii\jui\DatePicker::className(),[
                                                    'options' => ['class' => 'form-control text-center','readOnly'=>'readOnly'],
                                                    'clientOptions' => [
                                                                            'changeYear' => true,
                                                                            'changeMonth' => true,
                                                                            'minDate' => "-80Y +0M +0D",
                                                                            'maxDate' => "-10Y +0M +0D",
                                                                            'onSelect' => new \yii\web\JsExpression('function(dateText) { calcularEdad(this, dateText) }'),
                                                                        ],
                                                    'language' => 'es',                   
                                                    'dateFormat' => 'yyyy-MM-dd',
                                                ]); 
                                            ?>
                                        </div>

                                        <div class="col-md-2">
                                            <label>Edad</label>
                                            <label id="edad" name = "edad" class = "form-control text-center"></label>
                                        </div>

                                        <div class="col-md-12 clearfix"></div>
                                        <div class="col-md-6">
                                            <?= $form->field($model, 'primer_nombre') ?>
                                        </div>
                                        <div class="col-md-6">
                                            <?= $form->field($model, 'segundo_nombre') ?>
                                        </div>
                                        <div class="col-md-12 clearfix"></div>
                                        <div class="col-md-6">
                                            <?= $form->field($model, 'primer_apellido') ?>
                                        </div>
                                        <div class="col-md-6">
                                            <?= $form->field($model, 'segundo_apellido') ?>
                                        </div>
                                        <div class="col-md-12 clearfix"></div>
                                        <div class="col-md-6">
                                            <?= $form->field($model, 'correo_electronico') ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                                echo $form->field($model, 'categoria_licencia')->dropdownList($lista_categorias,
                                                    ['prompt'=>'Seleccione categoria']
                                                );
                                            ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php
                                               echo $form->field($model, 'fecha_validez_licencia')->widget( yii\jui\DatePicker::className(),[
                                                    'options' => ['class' => 'form-control text-center','readOnly'=>'readOnly'],
                                                    'clientOptions' => [
                                                                            'changeYear' => true,
                                                                            'changeMonth' => true,
                                                                        ],
                                                    'language' => 'es', 
                                                    'dateFormat' => 'yyyy-MM-dd',
                                                ]); 
                                            ?>
                                        </div>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="profile">
                                        <div class="col-md-12 clearfix"><br/></div>
                                        <?php
                                            if(!Yii::$app->params['preguntas-encuesta']){
                                                echo '<div class="col-md-12 alert alert-danger">';
                                                echo "<b>ERROR</b> Encuesta no configurada. Por favor comuniquese con el administrador del sistema";
                                                echo '</div>';                                   
                                            }
                                            foreach (Yii::$app->params['preguntas-encuesta'] as $campo) {
                                                ($campo['obligatorio']==1)?$requerido = 'requerido':$requerido = '';
                                                ($campo['visible']==1)?$visible = '':$visible = 'hide';

                                                $ayuda = '';
                                                if($campo['texto_ayuda'])
                                                    $ayuda = '<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'.$campo['texto_ayuda'].'"></span>';

                                                switch ($campo['tipo_campo']) {
                                                    case 'field':
                                                        echo '<div id="div_campo_'.$campo['id_campo'].'" class="'.$visible.' col-sm-6 col-md-'.$campo['cell_bootstrap'].'">';//echo '$requerido: '.$requerido;
                                                            echo '
                                                                  <p><label>'.$campo['label'].'   '.$ayuda.'</label></p>
                                                                  <p><input type="text" id="'.$campo['id_campo'].'" name="'.$campo['nombre'].'" class = "form-control validacion_field '.$requerido.'"></p>
                                                                  <p id ="div-error_field-'.$campo['nombre'].'" class="help-block help-block-error has-error hide">
                                                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                                                  Campo no puede ser vacio</p>
                                                                  ';

                                                        echo '</div>';
                                                        break;
                                                    case 'radio': case 'checkbox': 
                                                        echo '<div id="div_campo_'.$campo['id_campo'].'" class="'.$visible.' col-sm-6 col-md-'.$campo['cell_bootstrap'].'">';
                                                            echo '<label>'.$campo['label'].'   '.$ayuda.'</label>
                                                            <input type="text" id="'.$campo['id_campo'].'" name="'.$campo['nombre'].'" class = "hide validacion_field '.$requerido.'">';
                                                            if($campo['tipo_campo'] == 'radio')
                                                                echo '<p><span class="label_seleccion">Seleccione una opción</span></p>';
                                                            else
                                                                echo '<p><span class="label_seleccion">Seleccione una o mas opciones</span></p>';
                                                            
                                                            echo '<div class="col-md-12 btn-group btn-group-toggle" data-toggle="buttons">';
                                                            $nombre_campo = "'".str_replace('-', '', $campo['nombre'])."'";
                                                            foreach ($campo['items'] as $key => $value) {
                                                                echo '<label class="text-justify col-md-6 btn btn-default" onclick="cargar_dato('.$nombre_campo.','.$key.','."'".$campo['tipo_campo']."'".')">
                                                                        <input type="'.$campo['tipo_campo'].'">'.$value.'
                                                                      </label>
                                                                ';
                                                            }
                                                            echo '</div>';
                                                            echo '
                                                                <p id ="div-error_radio-'.$campo['nombre'].'" class="help-block help-block-error hide">
                                                                    <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                                                    Seleccione opcion(es)
                                                                </p>
                                                            ';
                                                        echo '</div>';
                                                        break;
                                                    case 'textarea':
                                                        echo '<div id="div_campo_'.$campo['id_campo'].'" class="col-sm-6 col-md-'.(isset($campo['cell_bootstrap'])?$campo['cell_bootstrap']:6).'">';
                                                        echo '<p><label>'.$campo['label'].'   '.$ayuda.'</label></p>
                                                        <p><textarea id="'.$campo['id_campo'].'" name="'.$campo['nombre'].'" class = "form-control" style="resize:none"></textarea></p>';
                                                        echo '</div>';
                                                        break;
                                                    default:
                                                        echo '<div class="col-md-'.$campo['cell_bootstrap'].' alert alert-danger">';
                                                            echo "<b>ERROR</b> al crear el campo <em><b>".$campo['label']. '</b></em>. Por favor comuniquese con el administrador del sistema';
                                                        echo '</div>';
                                                        break;

                                                }

                                                if($campo['id_campo'] == 7){
                                                    echo '<div id = "div_campos_dependientes" class="col-sm-6 col-md-12"></div>';
                                                }

                                                if($campo['salto'])
                                                    echo '<div id="div_salto_campo_'.$campo['id_campo'].'" class="'.$visible.' col-md-12 clearfix"><hr/></div>';
                                            }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-12 text-justify text-danger">
                                    <ul>
                                        <li><b>La presente información será manejada según lo estipulado en la ley de Habeas Data</b></li>
                                        <li><b>Para finalizar su encuesta se debe dar click en el boton guardar encuesta</b></li>
                                    </ul>
                                </div>
                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="col-md-12 text-center">
                                    <button type="submit" id="myButton" data-loading-text="Loading..." class="btn btn-primary" autocomplete="off">Guardar encuesta</button>
                                </div>
                            </div>
                        </div>
                      </div>
                      
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
   
        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
        </div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
    $('#myTabs a').click(function (e) {
      e.preventDefault()
      $(this).tab('show')
    })

    $('[data-toggle="popover"]').popover({});

    $('#myButton').on('click', function () {
        var $btn = $(this).button('loading');


        /*Se elimina los campos que no se van a guardar porque no estan visibles para el usuario. Al inicio s carga todo por que son necesarios dependiendo las respuestas de algunas preguntas*/
        $("#profile div").each(function(e){
            if($(this).hasClass("hide") && $("input[name='grupo_trabajo']").val()){
                $(this).remove();
            }
        });

        encuestaValida = 1;
        lista_resultados = '';
        $("#profile div, input:text, textarea").each(function(e){
            lista_resultados+= $(this).attr('id')+'=>'+$(this).val()+'<|>';
           //Si tiene clase requerido y esta en blanco para el proceso para que ingrese todos los cambios
            if($(this).hasClass("requerido") && !$(this).val()){
                encuestaValida = 0;
                $("#div-error_field-"+$(this).attr('name')).removeClass( "hide" );
                $("#div-error_radio-"+$(this).attr('name')).removeClass( "hide" );
            }
        });

        if(encuestaValida === 1){
            nombre_campo = "<?php echo '#'.str_replace('-', '', $id_formulario).'-preguntas_resueltas';?>";
            $(nombre_campo).val(lista_resultados);
        }else{
            //$("#profile p").removeClass('hide');
            $('#myTabs a[href="#profile"]').tab('show') // Select tab by name
        }
        $btn.button('reset');
    });

    //validar campo que tenga esta clase para que no sea blanco
    $(".validacion_field" ).blur(function() {
        if(!$("#"+$(this).attr('id')).val())
            $("#div-error_field-"+$(this).attr('name')).removeClass( "hide" );
        else
            $("#div-error_field-"+$(this).attr('name')).addClass('hide');
    });
}); 

function calcularEdad(obj,dateText){
    fecha = dateText.split('-');
    fecha_hoy = new Date();
    ahora_ano = fecha_hoy.getYear();
    ahora_mes = fecha_hoy.getMonth();
    ahora_dia = fecha_hoy.getDate();
    edad = (ahora_ano + 1900) - fecha[0];
        
    if ( ahora_mes < (fecha[1] - 1)){
      edad--;
    }
    if (((fecha[1] - 1) == ahora_mes) && (ahora_dia < fecha[2])){ 
      edad--;
    }
    if (edad > 1900){
        edad -= 1900;
    }

    $("#edad").html(edad+" años");
}

function cargar_dato(nombre, id, type){
    if(type == 'checkbox'){
        var datos_elegidos = $("input[name='"+nombre+"']").val();
        if(datos_elegidos && datos_elegidos.indexOf(id) > 0)
            var dato_capturado = datos_elegidos.replace(id+',', '');
        else
            var dato_capturado = datos_elegidos + id + ",";
    }else{
        dato_capturado = id;
    }

    $("input[name='"+nombre+"']").val(dato_capturado);
    $("#div-error_radio-"+nombre).addClass('hide');
    verificar_dependecia_campos();
}

function verificar_dependecia_campos(){
    $regla1 = 0;$regla2 = 0;
    $("#profile input:text, textarea").each(function(e){//alert($(this).attr('id')+'=>'+$(this).val());
        if($(this).attr('id') == 4 && $(this).val() == 70){
            $regla1++;
            $regla2++;
        }
        if($(this).attr('id') == 7 && $(this).val() == 18)
            $regla1++;
        if($(this).attr('id') == 8 && $(this).val() == 18)
            $regla2++;
    });
    $("#div_campo_21").addClass('hide');
    $("#div_salto_campo_21").addClass('hide');
    $("#div_campo_22").addClass('hide');
    $("#div_salto_campo_22").addClass('hide');
    $("#div_campo_23").addClass('hide');
    $("#div_salto_campo_23").addClass('hide');
    if($regla1 == 2){
        $("#div_campo_21").removeClass('hide');
        $("#div_salto_campo_21").removeClass('hide');
        $("#div_campo_22").removeClass('hide');
        $("#div_salto_campo_22").removeClass('hide');
    }

    if($regla2 == 2){
        $("#div_campo_21").removeClass('hide');
        $("#div_salto_campo_21").removeClass('hide');
        $("#div_campo_23").removeClass('hide');
        $("#div_salto_campo_23").removeClass('hide');
    }
}


</script>


