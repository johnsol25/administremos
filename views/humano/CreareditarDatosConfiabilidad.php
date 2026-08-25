<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use app\models\EmpleadoCargo;
                             

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form datos confiabilidad");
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
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['listadatosconfiabilidad'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>

                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
								<input type="hidden" id="id" name="id" value = "<?=$model->id_novedad?>">
                                <?= $form->field($model, 'codigo')->hiddenInput(['value' => 'codigo']) ?>
                            </div>

                            <div class = "col-md-12">
                                   
                                <div>
                                    <div class="col-md-4">
                                        <?= $form->field($model, 'fecha_inicio')->widget(DatePicker::classname(), [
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
                                               "changeDate" => "function(e) {
													$('#novedad-fecha_fin').val('');
													$('#novedad-fecha_fin').parent().kvDatepicker('setStartDate',$('#novedad-fecha_inicio').val());
												}"
                                            ]
                                        ]);
                                        ?>
                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>

                                    <div class="col-md-4">
                                         <?= $form->field($model, 'fecha_fin')->widget(DatePicker::classname(), [
                                            'options' => ['placeholder' => 'Seleccione fecha'],
                                            'readonly' => true,
                                            'language' => 'es',
                                            'pluginOptions' => [
                                                'format' => 'yyyy-mm-dd',
                                                'todayHighlight' => true,
                                                'autoclose' => true,
                                            ],
                                            'pluginEvents' => [
                                               "changeDate" => "function(e) {
												   if(!$('#novedad-fecha_inicio').val() || !$('#novedad-fecha_fin').val()){
													   valor = '';
												   }
												   else{
													   valor = (diasEntreFechas($('#novedad-fecha_inicio').val(), $('#novedad-fecha_fin').val()))+1;
												   }
												   $('#diferencia_dias').val(valor);
                                                }"
                                            ]
                                        ]);
                                        ?>
                                       
                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>                                    
                                </div>
                               <div class="col-md-4">
                                    <?php
                                        echo $form->field($model, 'clas_conf_rrhh_id')->widget(Select2::classname(), [
                                            'data' => $array_clasificacion_confiabilidad,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione calificación confiabilidad..'],
                                            'pluginOptions' => [
                                                'allowClear' => true 
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {                                                   
                                                   CargaInformacion(this.value)  
                                                }",
                                                "select2:unselect" => "function() {
                                                    LimpiaInformacion() 
                                                }",
                                            ]
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                            </div>
                            <div class = "col-md-12">
                                <div id = "divempleado" class="col-md-6">
                                    <?php
                                        echo $form->field($model, 'empleado_id')->widget(Select2::classname(), [
                                            'data' => $array_empleados,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione empleado..'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                                
                                            ],
                                            'pluginEvents' => [
											   "select2:select" => "function() {
													$('#id_cargo').html(array_asociacioncargo[this.value]);
												}",
											   "select2:unselect" => "function() {
													$('#id_cargo').html('');
												}"
                                            ] 
                                        ])->label($model->getAttributeLabel('empleado_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="DEBE SELECCIONAR PRIMERO UN FACTOR DE CALIFICACIÓN Y DEBE SER PARAMETRIZADO EN LA CREACIÓN DEL FACTOR EN TABLAS MAESTRAS DE RRHH EN GESTIÓN DE PARÁMETROS."></span>');
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-3">
                                    <?php
                                        echo Html::label('Cargo').'<br/>';
                                        echo Html::label($array_asociacioncargo[$model->empleado_id], 'id_cargo', ['id' => 'id_cargo', 'name' => 'id_cargo', 'class' => 'form-control']);
                                    ?>
                                </div>
                                 <div class="col-md-3">
                                    <label><b>Total días novedad</b></label>
                                    <input class="form-control" type='textarea' id="diferencia_dias" name="diferencia_dias" readonly >
                                </div>                                
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-12">
                                    <?= $form->field($model, 'observaciones')->textArea(['maxlength' => true]) ?>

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
    var titulo_msg = '<label>CREACIÓN NOVEDAD</label>';
	var array_asociacioncargo = <?php echo json_encode($array_asociacioncargo); ?>;
    var lista_empleados = <?php echo json_encode($array_empleados); ?>;
    $(function() {
        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
            $(window).load(function() {
                $(".panel-body input, select, textarea").each(function() {
                    if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

        if(!$('#novedad-fecha_inicio').val() || !$('#novedad-fecha_fin').val()){ valor = ''; }
        else{ valor = (diasEntreFechas($('#novedad-fecha_inicio').val(), $('#novedad-fecha_fin').val()))+1; }
        $('#diferencia_dias').val(valor);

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

            $('#diferencia_dias').val((diasEntreFechas($('#novedad-fecha_inicio').val(), $('#novedad-fecha_fin').val()))+1);

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
            $(".panel-body input, select, textarea").each(function() {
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

            $btn.button('reset');
        });
    });

    function CargaInformacion(id_clasificacion){
        $("#novedad-empleado_id").val('').trigger('change');

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fempleadosxclasificacion'?>',
            type: 'post',
            dataType: "json",
            data: {'clasificacion': id_clasificacion},
            success: function (resp) {
                console.log(resp);
                if(resp.success == 1){
                    cargarEmpleados(resp.msg);

                }
            }
        });
    }

    function LimpiaInformacion(){
        $("#novedad-empleado_id").val('').trigger('change');
        $("#novedad-empleado_id").empty();
    }

    function cargarEmpleados(data){
        var cadena = '';
        var data_empleados = [];
        var nueva=[];
        $("#novedad-empleado_id").empty();

        $.each(data, function( id_opcion, nom_opcion ){
            data_empleados[id_opcion] = nom_opcion;
            // console.log("DATa")
            $("#novedad-empleado_id").append(new Option(nom_opcion, id_opcion));
            // console.log(data)
        });
        $("#novedad-empleado_id").val('').trigger('change');
        // nueva=$("#novedad-empleado_id").assign({},data_empleados);
            


        console.log(data_empleados);
    }
</script>






