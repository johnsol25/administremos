<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_ordenes_trabajo-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($datos);die;
// die;

// echo "<pre>";print_r(Yii::$app->controller->module->requestedAction->id);die;

$metodo_php = null;
if(Yii::$app->controller->module->requestedAction->id == 'planeacion')
	$metodo_php = 'listadordenestrabajo';
if(Yii::$app->controller->module->requestedAction->id == 'programacion')
	$metodo_php = 'listadordenestrabajoprogramacion';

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

    label{
         height: auto !important;
    }
</style>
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
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA ORDENES</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>"index.php?r=vehiculo/$metodo_php", 'id' => 'filtros', 'method' => 'post',]); ?>
                                <br/>
                                <div class="col-md-3"><label><b>Número orden</b></label></div> 
                                <div class="col-md-3">
                                    <input type="text" id="id_solicitud_trabajo" name="id_solicitud_trabajo" class="form-control">
                                </div>
                                <div class="col-md-1"></div>                  
                                <div class="col-md-2"><label><b>Estado</b></label></div>  
                                <div class="col-md-3">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_estado',
                                            'name' => 'id_estado',
                                            'data' => $array_estado,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione estado ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Estado',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    
                                                }",
                                               "select2:unselect" => "function() {
                                                   
                                                }" 
                                            ]
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Fecha inicio</b></label></div>  
                                <div class="col-md-3">
                                    <?php
                                        echo DatePicker::widget([
                                            'name' => 'fecha_inicio',
                                            'id' => 'fecha_inicio',
                                            // 'type' => DatePicker::TYPE_INPUT,
                                            'options' => ['placeholder' => 'Fecha inicio'],
                                            'language' => 'es',
                                            'readonly' => true,
                                            'pluginOptions' => [
                                                'format' => 'yyyy-mm-dd',
                                                'autoclose' => true,
                                                'todayHighlight' => true,
                                                'autoWidget' => true,
                                            ],
                                            'pluginEvents' => [
                                               "changeDate" => "function(e) {
                                                    $('#fecha_final').val('');
                                                    $('#fecha_final').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>
                                <div class="col-md-1 text-center">
                                    <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo DatePicker::widget([
                                            'name' => 'fecha_final',
                                            'id' => 'fecha_final',
                                            // 'type' => DatePicker::TYPE_INPUT,
                                            'options' => ['placeholder' => 'Fecha final'],
                                            'language' => 'es',
                                            'readonly' => true,
                                            'pluginOptions' => [
                                                'format' => 'yyyy-mm-dd',
                                                'autoclose' => true,
                                                'todayHighlight' => true,
                                                'autoWidget' => true,
                                            ],
                                            'pluginEvents' => [
                                               "changeDate" => "function(e) {
                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Tipo activo</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        $array = [];
                                        foreach ($vehiculos_empresa as $key => $value) {
                                            foreach ($value as $key1 => $value1) {
                                                if($key1 == 'nombre')
                                                  $array[$key] = $value1;
                                            }
                                        }
                                        echo Select2::widget([
                                            'id' => 'id_tipo_activo',
                                            'name' => 'id_tipo_activo',
                                            'data' => $array,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione tipo activo ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Activo/vehículo',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    
                                                }",
                                               "select2:unselect" => "function() {
                                                   
                                                }" 
                                            ]
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Activo/vehículo</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        $array = [];
                                        foreach ($vehiculos_empresa as $key => $value) {
                                            foreach ($value as $key1 => $value1) {
                                                if($key1 <> 'nombre')
                                                  $array[$value['nombre']] = $value1;
                                            }
                                        }
                                        echo Select2::widget([
                                            'id' => 'id_activo',
                                            'name' => 'id_activo',
                                            'data' => $array,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione vehículo/activo ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Activo/vehículo',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    
                                                }",
                                               "select2:unselect" => "function() {
                                                   
                                                }" 
                                            ]
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

								<!--
                                <div class="col-md-3"><label><b>Tarea</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'name' => 'id_tarea_politica',
                                            'id' => 'id_tarea_politica',
                                            'data' => $array_tareas,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione tarea ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Complemento',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {

                                                }",
                                               "select2:unselect" => "function() {

                                                }" 
                                            ]
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Prioridad</b></label></div>
                                <div class="col-md-9">
                                    <?php 
                                        echo Select2::widget([
                                            'id' => 'id_prioridad',
                                            'name' => 'id_prioridad',
                                            'data' => $array_prioridad,
                                            'value' => (isset($data['id_prioridad']))?$data['id_prioridad']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione la prioridad ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Prioridad',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    
                                                }",
                                               "select2:unselect" => "function() {
                                                   
                                                }" 
                                            ]
                                        ]);
                                     ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Síntoma</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_sintoma',
                                            'name' => 'id_sintoma',
                                            'data' => $array_sintoma,
                                            'value' => (isset($data['id_sintoma']))?$data['id_sintoma']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione síntoma ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Síntoma',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    
                                                }",
                                               "select2:unselect" => "function() {
                                                    
                                                }" 
                                            ]
                                        ]);
                                     ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Causa básica</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_causa_basica',
                                            'name' => 'id_causa_basica',
                                            'data' => $array_causabasica,
                                            'value' => (isset($data['id_causa_basica']))?$data['id_causa_basica']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione causa básica ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Causa básica',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                   
                                                }",
                                               "select2:unselect" => "function() {
                                                    
                                                }" 
                                            ]
                                        ]);
                                     ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Zona máquina</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_zona_maquina',
                                            'name' => 'id_zona_maquina',
                                            'data' => $array_zonamaquina,
                                            'value' => (isset($data['id_zona_maquina']))?$data['id_zona_maquina']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione zona de máquina ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Zona de máquina',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {

                                                }",
                                               "select2:unselect" => "function() {

                                                }" 
                                            ]
                                        ]);
                                     ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								-->

                                <div class="col-md-3"><label><b>Responsable</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_responsable',
                                            'name' => 'id_responsable',
                                            'data' => $array_responsables,
                                            'value' => (isset($data['id_responsable']))?$data['id_responsable']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Responsable ...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Responsable',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {

                                                }",
                                               "select2:unselect" => "function() {

                                                }" 
                                            ]
                                        ]);
                                     ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

								<!--
                                <div class="col-md-3"><label><b>Observaciones</b></label></div>
                                <div class="col-md-9">
                                    <textarea id = "observacion" name = "observacion" class="form-control"></textarea>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								-->

                                <div class="col-md-3"><label><b>Origen tarea</b></label></div>
                                <div class="col-md-4">
                                    <select id="origen" name="origen" class="form-control">
                                        <option selected="selected">Todos los origenes</option>
                                        <option value="1">Generada desde formulario tareas</option>
                                        <option value="2">Generada desde novedad</option>
                                    </select>
                                </div>
                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="text-right col-md-12">
                                    <button id="Enviar" type="submit" class="btn btn-primary">Realizar busqueda</button>
                                </div><br/>
                            <?php ActiveForm::end();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
var titulo = '<label>BUSQUEDA ORDENES DE TRABAJO</label>';
$(document).ready(function(){
    $('#Enviar').click(function () {
        var $btn = $(this).button('loading');
		$('#loading').removeClass('hide');
        data = [];
		var valido = 'N';
		$("#filtros input, select").each(function(){
			if(this.id != 'origen' && this.id != 'id_estado' && this.value){
				valido = 'S';
			}
		});
		if(valido == 'N'){
			data['success'] = 0;     
			data['msg'] = '<label>Seleccione por los menos un parametro a filtrar para realizar la busqueda</label>';
			$btn.button('reset');
			event.preventDefault();
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}

        if($("#id_solicitud_trabajo").val() && !/^([0-9])*$/.test($("#id_solicitud_trabajo").val())){
            data['msg'] = '<label>El número de orden de trabajo no es válido</label>';
            lanzaRespuesta(titulo, data);
            $("#id_solicitud_trabajo").val('');
            $btn.button('reset');
            event.preventDefault();
			$('#loading').addClass('hide');
			return false;
        }  
    }); 
});

function cargarTareas(){
    $('#id_tarea').find('option').remove().end();
    $("#id_tarea").append(new Option('', ''));
    $.each(complementos,function (i,v) {
        if(i == $('#id_accion').val()){
            $.each(v,function (i1,v1) {
                $("#id_tarea").append(new Option(v1, i1));
            });
        }
    });
}
</script>