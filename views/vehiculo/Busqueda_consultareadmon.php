<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\web\JsExpression;
use yii\helpers\Url;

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
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA TAREAS SOLICITADAS</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=vehiculo%2Fconsultareadmon', 'id' => 'filtros', 'method' => 'post',]); ?>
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
<!--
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
-->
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

                                <div class="col-md-3"><label><b>Politica</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'name' => 'id_politica',
                                            'id' => 'id_politica',
                                            'data' => $array_politica,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione politica ...',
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

                                <div class="col-md-3"><label><b>Tarea</b></label></div>
                                <div class="col-md-9">
                                    <?php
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
                                            'name' => 'id_tarea_politica',
                                            'id' => 'id_tarea_politica',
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

                                                }",
                                               "select2:unselect" => "function() {

                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Empleado</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        // echo Select2::widget([
                                            // 'id' => 'id_empleado',
                                            // 'name' => 'id_empleado',
                                            // 'data' => $array_empleados,
                                            // 'language' => 'es',
                                            // 'options' => [
                                                // 'placeholder' => 'Seleccione Empleado ...',
                                                // 'class' => 'requerido ',
                                                // 'data-id' => 'Empleado',
                                            // ],
                                            // 'pluginOptions' => ['allowClear' => true],
                                            // 'pluginEvents' => [
                                               // "select2:select" => "function() {

                                                // }",
                                               // "select2:unselect" => "function() {

                                                // }" 
                                            // ]
                                        // ]);
										
										
										
										
										
										
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup =  '<span style="color:#00000F"><b>'+repo.text+'</b></span> - '+repo.cargo;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

										// Register the formatting script
										$this->registerJs($formatJs, \yii\web\View::POS_HEAD);
 
                                        echo Select2::widget([
                                            'name' => 'id_empleado',
                                            'id' => 'id_empleado',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Empleado ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Empleado',
                                            ],
                                            'pluginOptions' => [
												'allowClear' => true,
												'minimumInputLength' => 4,
												'ajax' => [
													'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
													'dataType' => 'json',
													'delay' => 350,
													'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
													'processResults' => new JsExpression('function(data, params) {
														$("#id_empleado").focus();
														return {
															results: $.map(data, function (item) {
																return {
																	id: item.id_empleado,
																	cargo: item.cargo,
																	text: item.nombre,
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

                                                }",
                                               "select2:unselect" => "function() {

                                                }"
                                            ]
                                        ]);
                                     ?>
								</div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Modo detección</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'name' => 'modo_deteccion',
                                            'id' => 'modo_deteccion',
                                            'data' => $array_mododeteccion,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Modo Detección ...',
                                                'class' => 'requerido',
                                                'data-id' => 'modo_deteccion',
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
                                <div class="col-md-3"><label><b>Origen tarea</b></label></div>
                                <div class="col-md-4">
                                    <select id="origen" name="origen" class="form-control">
                                        <option selected="selected">Todos los origenes</option>
                                        <option value="1">Generada desde formulario tareas</option>
                                        <option value="2">Generada desde novedad</option>
                                    </select>
                                </div>
								-->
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
			if(this.value){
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