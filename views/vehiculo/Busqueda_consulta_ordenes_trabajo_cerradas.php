<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_ordenes_trabajo_cierre-vehiculo");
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
                        <div class="panel-heading"><label>Busqueda avanzada ordenes cerradas</label></div>
                        <div class="panel-body filtros">
                            <?php ActiveForm::begin(['action' =>'index.php?r=vehiculo%2Flistaotscerradas', 'id' => '', 'method' => 'post',]); ?>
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
											'value' => Yii::$app->params['estado_cierre'],
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione estado ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Estado',
                                            ],
                                            'pluginOptions' => ['allowClear' => false],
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

                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="text-right col-md-12">
                                    <button id="Enviar" type="submit" class="btn btn-primary">Realizar busqueda</button>
                                </div><br>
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
$(document).ready(function(){
    $('#Enviar').click(function () {
        var $btn = $(this).button('loading');
		$('#loading').removeClass('hide');
        data = [];

		valor_filtro = 'N';
		$("div.filtros input").each(function(e, val) {
			// console.log(val.attributes.id.value, this.value);
			if(this.value)
				valor_filtro = 'S';
		});

		$("div.filtros select").each(function(e, val) {
			if(val.attributes.id.value != 'id_estado'){
				// console.log(val.attributes.id.value, this.value);
				if(this.value)
					valor_filtro = 'S';
			}
		});

		if(valor_filtro == 'N'){
			data['msg'] = '<label>Digite el valor que desea buscar</label>';
			lanzaRespuesta('<label>BUSQUEDA ORDENES DE TRABAJO CERRADA</label>', data);
            $btn.button('reset');
            event.preventDefault();
			$('#loading').addClass('hide');
			return false;
		}

        if($("#id_solicitud_trabajo").val() && !/^([0-9])*$/.test($("#id_solicitud_trabajo").val())){
            data['msg'] = '<label>El número de orden de trabajo no es válido</label>';
            lanzaRespuesta('<label>BUSQUEDA ORDENES DE TRABAJO CERRADA</label>', data);
            $("#id_solicitud_trabajo").val('');
			$('#loading').addClass('hide');
            $btn.button('reset');
            event.preventDefault();
        }  
    }); 
});
</script>