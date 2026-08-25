<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\ActiveForm;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\file\FileInput;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\widgets\DatePicker;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use miloschuman\highcharts\Highcharts;
use yii\web\JsExpression;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista registroIncAcc-victimas");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

// REPORTE EXPORTA A PDF
// HOJA DE VIDA DE CONDUCTOR Y VEHICULO 

$array_vehiculos = [];
foreach ($vehiculos_empresa as $key => $value) {
    foreach ($value as $key1 => $value1) {
        if($key1 <> 'nombre')
          $array_vehiculos[$value['nombre']] = $value1;  
    }
}


// Se traen todos los conductores porque se deben mostrar todos los registros inc/acc reportados asi el conductor este inactivo.
// Clasificar los conductores activos para realizar nuevos registros.
$lista_conductores = [];$conductores_activos = [];
foreach ($conductores as $key => $value) {
$lista_conductores[$key] = $value['nombre'];
    if($value['estado'] == 1)
        $conductores_activos[$key] = $value['nombre'];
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

	.nav-tabs > li > a {
		margin-right: 2px !important;
		line-height: 1.42857143 !important;
		border: 1px solid #ddd !important;
		border-radius: 4px 4px 0 0 !important;
	}

	.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
		color: #fff !important;
		cursor: default;
		background-color: #5BC0DE !important;
		border: 1px solid #ddd !important;;
		border-bottom-color: transparent;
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
                    <div class="col-md-12">
                        <ul class="nav nav-tabs" id="myTabs" role="tablist">
                            <li role="presentation" class="active"><a href="#home" id="home-tab" role="tab" data-toggle="tab" aria-controls="home" aria-expanded="true">Listado</a></li> 
                            <li role="presentation" class=""><a href="#profile" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile" aria-expanded="false">Registro</a></li>
                        </ul>
                        <div class="tab-content" id="myTabContent"> 
                            <div class="tab-pane fade active in" role="tabpanel" id="home" aria-labelledby="home-tab"> 
                               <div class="col-md-12 clearfix"><br/><br/></div>                          
                               <?php 
                                    Yii::$app->params['conductores'] = $lista_conductores;

                                    $array_aux_activo = [];
                                    foreach ($array_vehiculos as $key => $value) {
                                        foreach ($value as $key1 => $value1) {
                                            $array_aux_activo[$key1] = $value1;
                                        }
                                    }
                                    Yii::$app->params['vehiculos'] = $array_aux_activo;
                                    Yii::$app->params['causas'] = $causas;
                                ?>

                                <!-- TABLA DATOS -->
                                <div class="col-md-12" style="overflow-x:auto;">
                                    <div class="text-right row">
                                        <!--button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button-->
                                        <button type="button" onclick="descargaCaracterizacion()" class="btn btn-info btn-sm dropdown-toggle" title="Caracteización Accidentalidad" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
                                    </div>

                                    <?= GridView::widget([
                                        'dataProvider' => $dataProvider,
                                        'filterModel' => $searchModel,
                                        'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                        'columns' => [
                                            'id_accidentes_incidentes',
                                            [
                                                'attribute' => 'fecha_reporte',
                                                'headerOptions' => ['style' => 'white-space: normal;'], 
                                                'vAlign'=>'middle',
                                                'hAlign' => 'center',
                                                'filterType'=>GridView::FILTER_DATE,
                                                'filterWidgetOptions' => [
                                                    'type' => DatePicker::TYPE_INPUT,
                                                    'language' => 'es',
                                                    'pluginOptions'=>[
                                                        'format' => 'yyyy-mm-dd',
                                                        // 'autoWidget' => true,
                                                        'autoclose' => true,
                                                    ],
                                                ],
                                            ],
                                            'lugar:ntext',
                                            [
                                                'attribute'=>'tipo_reporte',
                                                'vAlign'=>'middle', 
                                                'hAlign' => 'center',
                                                'headerOptions' => ['style' => 'white-space: normal;'],
                                                'filterType'=>GridView::FILTER_SELECT2,
                                                'filterWidgetOptions'=>[
                                                    'options' => ['placeholder' => 'Buscar estado...'],
                                                    'pluginOptions' => [
                                                        'allowClear' => true
                                                    ],
                                                ],
                                                'filter'=> Yii::$app->params['tipo_reporte_acc_inc'],
                                                'value' => function ($model) {
                                                    return Yii::$app->params['tipo_reporte_acc_inc'][$model->tipo_reporte];
                                                }
                                            ],
                                            [
                                                'attribute' => 'id_empleado',
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    $array = Yii::$app->params['conductores'];
                                                    return $array[$model->id_empleado];
                                                }
                                            ],
                                            [
                                      
                                                'attribute' => 'id_activo',
                                                'vAlign'=>'middle', 
                                                'hAlign' => 'center',
                                                'headerOptions' => ['style' => 'white-space: normal;'],
                                                'filterType'=>GridView::FILTER_SELECT2,
                                                'filterWidgetOptions'=>[
                                                    'options' => ['placeholder' => 'Buscar estado...'],
                                                    'pluginOptions' => [
                                                        'allowClear' => true
                                                    ],
                                                ],
                                                'filter'=> $array_aux_activo,
                                                'value' => function ($model) {
                                                    $array = Yii::$app->params['vehiculos'];
                                                    return $array[$model->id_activo];
                                                }
                                            ],
                                            [
                                                'attribute' => 'id_causa',
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    $array = Yii::$app->params['causas'];
                                                    return $array[$model->id_causa];
                                                }
                                            ],
                                            [
                                                'attribute' => 'costo',
                                                'hAlign' => 'center',
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return "$".number_format($model->valor_grua+$model->valor_patios+$model->valor_producido+$model->valor_rodamiento+$model->costo);
                                                }
                                            ],                                       
                                            'descripcion:ntext',
                                            //'ident_agente',
                                            //'nom_agente',
                                            //'informe_agente',
                                            //'ambulancia',
                                            //'usuario_id',
                                            //'fecha_creacion',
                                            //'activate',
                                            [
                                                'class' => 'yii\grid\ActionColumn',
                                                // 'header' => 'Acción',
                                                'headerOptions' => ['style' => 'color:#337ab7; font-size:14px; inmportant'],
												'contentOptions'=>[ 'style'=>'width: 1%;font-size:14px !important;'], 
                                                'template' => '{reporte}',
                                                'buttons' => [
                                                    'reporte' => function ($url, $model, $key) {
                                                        return 
                                                        Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span>', 
                                                            ['pdfreporte'], 
                                                            [
                                                                'title' => '<label>Descargar reporte</label>',
																'data-toggle'=> 'tooltip',
																'data-html' => 'true',
                                                                'data-method' => 'POST',
                                                                'data-params' => ['id_accidentes_incidentes' => $model->id_accidentes_incidentes],
                                                                'data-pjax' => '0',
                                                            ],
                                                            ['class' => 'btn btn-default']);
                                                    },
                                                ],
                                            ]
                                        ],
                                    ]); ?>
                                </div>
                                <!-- GRAFICA -->
                                <div class="col-md-12">
                                    <?php
                                        $fecha_inicio_plan = Yii::$app->user->identity->fecha_inicio;
                                        //Si la fecha de inicio del plan es menor a hoy - 3 meses se inicia la tabla apartir del hoy - 3 meses sino de la fecha de inicio del plan
                                        $datetime1 = new DateTime(date("Y-m-d",strtotime(date('Y-m-d')." -".Yii::$app->params['cantidad_periodos_indicador']." month")));
                                        $datetime2 = new DateTime($fecha_inicio_plan);
                                        // print_r($datetime1);print_r($datetime2);die;
                                        if($datetime1 > $datetime2){
                                            $mes_inicio = date("Y-m",strtotime(date('Y-m-d')." -".(Yii::$app->params['cantidad_periodos_indicador']-1)." month"));
                                        }else{
                                            $mes_inicio = date("Y-m",strtotime($fecha_inicio_plan));
                                            $diferencia = $datetime1->diff($datetime2);
                                            $meses = ($diferencia->y * Yii::$app->params['cantidad_periodos_indicador']) + $diferencia->m;
                                        }

                                        if(isset($indicadores)){
                                            foreach ($indicadores as $key => $value) {//echo "<pre>";print_r($value);die('ff');
                                                $unidad_medida = 'Numero de accidentes e incidentes';
                                                $series = [];
                                                for($j=0;$j<Yii::$app->params['cantidad_periodos_indicador'];$j++){
               
                                                    $periodo = date("Y-m",strtotime($mes_inicio." +$j month"));
                                                    $incidentes = isset($value['periodo'][$periodo]['Incidente'])?$value['periodo'][$periodo]['Incidente']:0;
                                                    $Accidentes = isset($value['periodo'][$periodo]['Accidente'])?$value['periodo'][$periodo]['Accidente']:0;

                                                    $costo = isset($value['periodo'][$periodo]['Costo'])?($value['periodo'][$periodo]['Costo']/10000):0;
                                                  
                                                    $series[] = [
                                                        'type' => 'column', 
                                                        'name' => isset($periodo)?$periodo:'',
                                                        'data' =>  [floatval($incidentes), floatval($Accidentes), floatval($costo)],
                                                    ];
                                                }

                                                echo Highcharts::widget([
                                                    'scripts' => [
                                                        'modules/exporting',
                                                        'themes/grid-light',
                                                    ],
                                                    'options' => [
                                                        'title' => [
                                                            'text' => "<b>".strtoupper($unidad_medida)."</b>",
                                                        ],
                                                        'xAxis' => [
                                                            'categories' => ['# Incidentes', '# Accidentes', 'Costo<br>(Valor * 10.000)'],
                                                            'crosshair' => true,
                                                        ],

                                                        'labels' => [
                                                            'items' => [
                                                                [
                                                                    'html' => $unidad_medida,
                                                                    'style' => [
                                                                        'left' => '50px',
                                                                        'top' => '18px',
                                                                        'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
                                                                    ],
                                                                ],
                                                            ],
                                                        ],
                                                        'series' => $series,
                                                    ]
                                                ]);
                                            }
                                        }
                                    ?>
                                </div>
                            </div>
                            <?php if(isset($permisos[2])){?>
                            <div class="tab-pane fade" role="tabpanel" id="profile" aria-labelledby="profile-tab">
                                <div class="col-md-12 clearfix"><br/><br/></div>
                                <?php $form = ActiveForm::begin([/*'action' => 'RegistroAccInc',*/'id' => 'RegistroAccInc', 'method' => 'post']);?>
                                    <div class="col-md-4">
                                         <?=$form-> field($model, 'fecha_reporte')->widget(DateTimePicker::classname(), [
                                                'name' => 'fecha_suceso',
                                                'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
                                                'options' => ['placeholder' => 'Seleccione fecha suceso ...'],
                                                'value' => date('Y-m-d H:m:i'),
                                                'readonly' => true,
                                                'language' => 'es',
                                                'pluginOptions' => [
                                                    'autoclose' => true,
                                                    'format' => 'yyyy-mm-dd hh:ii',
                                                ]
                                            ]);
                                        ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>
                                    <div class="col-md-5">
										<?= $form->field($model, 'lugar')->textInput() ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
                                    <div class="col-md-3">
                                        <?= $form->field($model, 'tipo_reporte')->widget(Select2::classname(), [
                                                'name' => 'tipo_reporte',
                                                'data' => Yii::$app->params['tipo_reporte_acc_inc'],
                                                'language' => 'es',
                                                'options' => ['placeholder' => 'Seleccione tipo reporte ...', ],
                                                'pluginOptions' => ['allowClear' => true],
                                                'pluginEvents' => [
                                                   "select2:select" => "function() {
                                                        
                                                    }",
                                                   "select2:unselect" => "function() {
                                                        
                                                    }" 
                                                ]
                                            ]);
                                        ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>
                                    <div class="col-md-12 clearfix"><br/></div>
                                    <div class="col-md-5">
                                        <?= $form->field($model, 'id_empleado')->widget(Select2::classname(), [
                                                'name' => 'id_empleado',
                                                'data' => $conductores_activos,
                                                'language' => 'es',
                                                'options' => ['placeholder' => 'Seleccione conductor ...', ],
                                                'pluginOptions' => ['allowClear' => true],
                                                'pluginEvents' => [
                                                   "select2:select" => "function() {
                                                        
                                                    }",
                                                   "select2:unselect" => "function() {
                                                        
                                                    }" 
                                                ]
                                            ]);
                                        ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>
                                    <div class="col-md-5 text-left">
                                        <?= $form->field($model, 'id_activo')->widget(Select2::classname(), [
                                                'name' => 'id_activo',
                                                'data' => $array_vehiculos,
                                                'language' => 'es',
                                                'options' => ['placeholder' => 'Seleccione vehículo ...', ],
                                                'pluginOptions' => ['allowClear' => true],
                                                'pluginEvents' => [
                                                   "select2:select" => "function() {
                                                        // $('#vehiculo').removeClass('hide');
                                                        // VehiculoElegido(this.value);
                                                    }",
                                                   "select2:unselect" => "function() {
                                                         // $('#vehiculo').addClass('hide');
                                                    }" 
                                                ]
                                            ]);
                                        ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>
                                    <div class="col-md-2"><br>
                                        <?php
                                            $key = "vehiculo";
                                            echo Html::button("<span class='glyphicon glyphicon-eye-open'></span> Ver vehiculo",
                                                [
                                                'value'=> Url::to(['victimas/vervehiculovictimas']),
                                                'id' => $key,
                                                'class'=>'text-black hide',
                                                'onclick' => "f('$key')",
                                                'data-toggle'=>'tooltip',
                                                'data-placement'=>'bottom',
                                                'title' => 'Ver solicitud', 
                                                'style' => 'border:0; background:transparent',
                                            ]);
                                        ?>
                                    </div>
                                    <div class="col-md-12 clearfix"><br/></div>
                                    <div class="col-md-9">
                                        <?= $form->field($model, 'id_causa')->widget(Select2::classname(), [
                                                'name' => 'id_causa',
                                                'data' => $causas,
                                                'language' => 'es',
                                                'options' => ['placeholder' => 'Seleccione causa ...', ],
                                                'pluginOptions' => ['allowClear' => true],
                                                'pluginEvents' => [
                                                   "select2:select" => "function() {
                                                        
                                                    }",
                                                   "select2:unselect" => "function() {
                                                        
                                                    }" 
                                                ]
                                            ]);
                                        ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    </div>
                                    <div class="col-md-3"><?= $form->field($model, 'nro_ipat')->textInput() ?></div>

									<div class="col-md-12 clearfix"></div>
									<div class="col-md-4">
										<?=$form->field($model, 'clase_accidente')->widget(Select2::classname(), [
												'name' => 'clase_accidente',
												'data' => Yii::$app->params['clase_accidente'][Yii::$app->user->identity->id_empresa],
												'language' => 'es',
												'options' => ['placeholder' => 'Seleccione clase ...', ],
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
									<div class="col-md-4">
										<?=$form->field($model, 'gravedad_accidente')->widget(Select2::classname(), [
												'name' => 'gravedad_accidente',
												'data' => Yii::$app->params['gravedad_accidente'][Yii::$app->user->identity->id_empresa],
												'language' => 'es',
												'options' => ['placeholder' => 'Seleccione gravedad ...', ],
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
									<div class="col-md-4">
										<?=$form->field($model, 'favorabilidad')->widget(Select2::classname(), [
												'name' => 'favorabilidad',
												'data' => Yii::$app->params['favorabilidad'][Yii::$app->user->identity->id_empresa],
												'language' => 'es',
												'options' => ['placeholder' => 'Seleccione favorabilidad ...', ],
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
                                    <div class="col-md-12 clearfix"><br/></div>
                                    <div class="col-md-12">
										<?= $form->field($model, 'descripcion')->textarea(['rows' => 3]) ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>

	                                <div class="col-md-3">
										<?= $form->field($model, 'dias_patios')->widget(\yii\widgets\MaskedInput::className(), [
											'clientOptions' => [
												'placeholder' => '',
												'alias' =>  'decimal',
												'groupSeparator' => ',',
												'autoGroup' => true,
											],
										]);?>
									</div>						
									
	                                <div class="col-md-3">
										<?= $form->field($model, 'costo')->widget(\yii\widgets\MaskedInput::className(), [
											'clientOptions' => [
												'placeholder' => '$',
												'alias' =>  'decimal',
												'groupSeparator' => ',',
												'autoGroup' => true,
											],
											'options' => ['class' => 'costos form-control'],
										]);?>
									</div>
									
	                                <div class="col-md-3">
										<?= $form->field($model, 'valor_grua')->widget(\yii\widgets\MaskedInput::className(), [
											'clientOptions' => [
												'placeholder' => '$',
												'alias' =>  'decimal',
												'groupSeparator' => ',',
												'autoGroup' => true,
											],
											'options' => ['class' => 'costos form-control'],
										]);?>
									</div>

	                                <div class="col-md-3">
										<?= $form->field($model, 'valor_patios')->widget(\yii\widgets\MaskedInput::className(), [
											'clientOptions' => [
												'placeholder' => '$',
												'alias' =>  'decimal',
												'groupSeparator' => ',',
												'autoGroup' => true,
											],
											'options' => ['class' => 'costos form-control'],
										]);?>
									</div>

	                                <div class="col-md-3">
										<?= $form->field($model, 'valor_producido')->widget(\yii\widgets\MaskedInput::className(), [
											'clientOptions' => [
												'placeholder' => '$',
												'alias' =>  'decimal',
												'groupSeparator' => ',',
												'autoGroup' => true,
											],
											'options' => ['class' => 'costos form-control'],
										]);?>
									</div>

	                                <div class="col-md-2">
										<?= $form->field($model, 'valor_rodamiento')->widget(\yii\widgets\MaskedInput::className(), [
											'clientOptions' => [
												'placeholder' => '$',
												'alias' =>  'decimal',
												'groupSeparator' => ',',
												'autoGroup' => true,
											],
											'options' => ['class' => 'costos form-control'],
										]);?>
									</div>

									<div class="col-md-3">
										<label><b>Total gastos</b></label><br/>
										<label id = "total_gastos" class = "form-control">$ 0</label>
									</div>

                                    <div class="col-md-12 clearfix"><hr/></div>
                                    <div class="col-md-12"><label><b>Atención Policial</b></label></div>
                                    <div class="panel panel-default col-md-12"><br>
                                        <div class="col-md-3"><?=$form->field($model, 'ident_agente')->textInput(['class' => 'form-control agente', 'maxlength' => true]) ?></div>
                                        <div class="col-md-5"><?=$form->field($model, 'nom_agente')->textInput(['class' => 'form-control agente', 'maxlength' => true]) ?></div>
                                        <div class="col-md-2 text-center"><label><b>Informe</b></label><br><input type="checkbox" id ="informe" name ="informe"></div>
                                        <div class="col-md-2 text-center"><label><b>Ambulancia</b></label><br><input type="checkbox" id ="ambulancia" name ="ambulancia"></div>
                                    </div>
                                    <div class="col-md-12 clearfix"><hr/></div>
                                    <div class="col-md-11"><label><b>Tercero</b></label></div>
                                    <div id="NVtercero" class="col-md-1 btn-default btn btn-sm text-right">
                                        <span class="glyphicon glyphicon-plus" title="Agregar vehículo"></span> Agregar
                                    </div>
                                    <div id="DivVehiculos" class="panel panel-default col-md-12"><br>
                                        <div class="col-md-6">
                                            <label><b>Nombre</b></label><br/>
                                            <input type="text" id="nombre_tercero" name="nombre_tercero[]" class="form-control nombreVehiculo">
                                        </div>

                                        <div class="col-md-3">
                                            <label><b>Nro identificación.</b></label><br/>
                                            <input type="text" id="identificacion_tercero" name="identificacion_tercero[]" class="form-control identificacionVehiculo">
                                        </div>

                                        <div class="col-md-3">
                                            <label><b>Teléfono</b></label><br/>
                                            <input type="text" id="telefono_tercero" name="telefono_tercero[]" class="form-control telefonoVehiculo">
                                        </div>

                                        <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                                        <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                        <div class="col-md-3">
                                            <label><b>Marca</b></label><br/>
                                            <input type="text" id="marca_tercero" name="marca_tercero[]" class="form-control marcaVehiculo">
                                        </div>

                                        <div class="col-md-3">
                                            <label><b>Placa</b></label><br/>
                                            <input type="text" id="placa_tercero"name="placa_tercero[]" class="form-control placaVehiculo" maxlength="6">
                                        </div>

                                        <div class="col-md-3">
                                            <label><b>Tipo vehículo</b></label><br/>
                                            <?php
                                                echo Select2::widget([
                                                    'name' => 'tipo_tercero[]',
                                                    'id' => 'tipo_tercero',
                                                    'data' => $array_tipo_activo,
                                                    'value' => isset($initial)?$initial:null,
                                                    'options' => [
                                                        'multiple' => false, 
                                                        'placeholder' => 'Seleccione ...',
                                                        'class' => 'form-control tipoVehiculo',
                                                    ],
                                                    'pluginOptions' => [
                                                        'allowClear' => true
                                                    ],
                                                ]);
                                            ?>
                                        </div>

                                        <div class="col-md-3">
                                            <label><b>Aseguradora</b></label><br/>
                                            <input type="text" id="aseguradora_tercero" name="aseguradora_tercero[]" class=" form-control aseguradoraVehiculo">
                                        </div>

                                        <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                                        <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                                        <div class="col-md-3">
                                            <label><b>Fecha de pago</b></label><br/>
											<?=DatePicker::widget([
													'name' => 'fecha_pago_tercero[]',
													'id' => 'fecha_pago_tercero',
													// 'type' => DatePicker::TYPE_INPUT,
													'options' => ['placeholder' => 'Fecha pago', 'style' => 'width:100px', 'class' => 'form-control fechaVehiculo',],
													'language' => 'es',
													'readonly' => true,
													'pluginOptions' => [
														'format' => 'yyyy-mm-dd',
														'autoclose' => true,
														'todayHighlight' => true,
														'autoWidget' => true,
														'startDate' => "-365d",
														'endDate' => "0d",
													],
													'pluginEvents' => [
													   "changeDate" => "function(e) {
														}"
													]
												]);
											?>
                                        </div>

                                        <div class="col-md-3">
                                            <label><b>Valor($)</b></label><br/>
                                            <input type="text" id="valor_pagado_tercero" name="valor_pagado_tercero[]" class="form-control valorpagadoVehiculo" placeholder="$" onkeyup="formato_numero(this);" onchange="formato_numero(this);">
                                        </div>

                                        <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                                        <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                        <div class="col-md-12 clearfix"><hr/></div>
                                    </div>
                                    <input type="hidden" id="terceros" name="terceros">
                                    <div class="col-md-12 clearfix"><hr/></div>
                                    <div class="col-md-11"><label><b>Testigos</b></label></div>
                                    <div id="Ntestigo" class="col-md-1 btn-default btn btn-sm text-right">
                                        <span class="glyphicon glyphicon-plus" title="Agregar vehículo"></span> Agregar
                                    </div>
                                    <div id="DivTestigos" class="panel panel-default col-md-12"><br>
                                        <div class="col-md-1"><label>Nombre</label></div><div class="col-md-4"><input type="text" id="nombre" name="nombre[]" class="form-control nombreTestigo"></div>
                                        <div class="col-md-1"><label>Télefono</label></div><div class="col-md-2"><input type="text" id="telefono" name="telefono[]" class="form-control telefonoTestigo" maxlength="10"></div>
                                        <div class="col-md-1"><label>Dirección</label></div><div class="col-md-2"><input type="text" id="direccion" name="direccion[]" class="form-control direccionTestigo"></div>
                                        <div class="col-md-12 clearfix"><br/></div>
                                    </div>
                                    <input type="hidden" id="testigos" name="testigos">
                                    <div class="col-md-12 clearfix"><hr/></div>
                                    <div class="col-md-12"><label><b>Evidencias</b></label><br>
                                        <?php
                                            echo FileInput::widget([
                                                'name' => 'Evidencias',
                                                'options'=>[
                                                    'enctype' => 'multipart/form-data',
                                                    'multiple'=>true,
                                                ],
                                                'language' => 'es',
                                                'pluginOptions' => [
                                                    'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                                    'previewClass' => "bg-warning",
                                                    'overwriteInitial'=>true,
                                                    'minFileCount' => 0,
                                                    'maxFileCount' => 6,
                                                    // 'showCaption' => false,
                                                    'uploadUrl' => Url::to(['/victimas/guardadoarchivosreporte']),
                                                    'showUpload' => false,
                                                    'showRemove' => false,
                                                    // 'showDelete' => false,
                                                    'browseClass' => 'btn btn-primary btn-block',
                                                    'initialPreviewAsData'=> true,
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                    'purifyHtml' => true,
                                                    'uploadExtraData' => [
                                                        'nombre_modulo' => 'registro_inc_acc',
                                                    ],
                                                ],
                                                'pluginEvents'=>[
                                                   "fileloaded" => "function(event, file, previewId, index, reader) {
                                                        $('#Guardar').removeAttr('disabled');
                                                    }",
                                                   "fileerror"=>"function(event, data, msg) {
                                                        $('#Guardar').attr('disabled','disabled');
                                                    }",
                                                ],
                                            ]);
                                        ?>
                                    </div>
                                    <div class="col-md-12 clearfix"><hr/></div>
                                    <div class="col-md-12 text-right"><?= Html::Button('Guardar registro', ['id' => 'Guardar', 'name' => 'Guardar', 'class' => 'btn btn-primary']) ?>
                                    </div>
                                    <input type="hidden" name="archivos" id="archivos">
                                <?php ActiveForm::end();?>
                            </div>
                            <?php } ?>
                        </div>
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
var elementos = 1;
var array_tipo_activo = <?php echo json_encode($array_tipo_activo, JSON_FORCE_OBJECT)?>;
$(function() {
    var data = [];
    $("#NVtercero").click(function() {
        var valido = 'S';
        var respuesta = validarCamposTercero();
        if(respuesta){
            valido = 'N';
        } 

        if(valido == 'S'){
            var cadena = '<div id='+elementos+'>';
            cadena+= '<div id = "icono_borrado_tercero" class="col-md-12 text-right"><button type = "button" class = "btn btn-xs btn-danger" onclick="QVtercero(this)" data-id = "'+elementos+'"><span class="glyphicon glyphicon-remove" title="Eliminar vehículo" aria-hidden="true"></span> Borrar</buton></div>';
            cadena+= '<div class="col-md-6"><label><b>Nombre</b></label><br/><input type="text" id="nombre_tercero" name="nombre_tercero[]" class="form-control nombreVehiculo"></div>';
            cadena+= '<div class="col-md-3"><label><b>Nro identificación</b></label><br/><input type="text" id="identificacion_tercero" name="identificacion_tercero[]" class="form-control identificacionVehiculo"></div>';
            cadena+= '<div class="col-md-3"><label><b>Teléfono</b></label><br/><input type="text" id="telefono_tercero" name="telefono_tercero[]" class="form-control telefonoVehiculo"></div>';
            cadena+= '<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>';
            cadena+= '<div class="col-md-3"><label><b>Marca</b></label><input type="text" id="marca_tercero" name="marca_tercero[]" class="form-control marcaVehiculo"></div>';
            cadena+= '<div class="col-md-3"><label><b>Placa</b></label><br/><input type="text" id="placa_tercero" name="placa_tercero[]" class="form-control placaVehiculo" maxlength="6"></div>';
            cadena+= '<div class="col-md-3"><label><b>Tipo vehículo</b></label><br/><select id="tipo_tercero" class="form-control tipoVehiculo" name="tipo_tercero[]" data-id = "tipoVehiculo'+elementos+'">';

            $.each(array_tipo_activo, function(key, value) {
                cadena+= '<option value = "'+key+'">'+value+'</option>';
            });

            cadena+= '</select></div>';
            cadena+= '<div class="col-md-3"><label><b>Aseguradora</b></label><br/><input type="text" id="aseguradora_tercero" name="aseguradora_tercero[]" class="form-control aseguradoraVehiculo"></div>';
            cadena+= '<div class="col-md-12 clearfix"><hr/></div>';	
            cadena+= '</div>';
            $("#DivVehiculos").append(cadena);
            
            $("select[data-id='tipoVehiculo"+elementos+"']").select2({
                placeholder: "Seleccione ...",
                allowClear: true,
                theme: "krajee",
                data: array_tipo_activo,
            }).on("select2:select", function(e) {

            }).on("select2:unselect", function(e) {

            });

            $("select[data-id='tipoVehiculo"+elementos+"']").val('').trigger('change');

            elementos++;
        }else{
            data['msg'] = respuesta;
            lanzaRespuesta('<label>REGISTRO INCIDENTES/ACCIDENTES</label>', data);
        }
    });  


	// Sumar costos asociados al acc/inci
	$( ".costos" ).keyup(function() {
		var total_gastos = 0;
		$(".costos" ).each(function() {
			if($(this).val())
				total_gastos+= parseFloat($(this).val().split(',').join(''));
		});

		$('#total_gastos').html('$ '+total_gastos);
	});
	

    $( "#Ntestigo" ).click(function() {
        var valido = 'S';
        var respuesta = validarCamposTestigo();
        if(respuesta){
            valido = 'N';
        } 

        if(valido == 'S'){
            var cadena = '<div id='+elementos+'>';
            cadena+= '<div class="col-md-1"><label>Nombre</label></div><div class="col-md-4"><input type="text" id="nombre" name="nombre[]" class="form-control nombreTestigo"></div>';
            cadena+= '<div class="col-md-1"><label>Télefono</label></div><div class="col-md-2"><input type="text" id="telefono" name="telefono[]" class="form-control telefonoTestigo" maxlength="10"></div>';
            cadena+= '<div class="col-md-1"><label>Dirección</label> </div><div class="col-md-2"><input type="text" id="direccion" name="direccion[]" class="form-control direccionTestigo"></div>';
            cadena+= '<div class="col-md-1"><span onclick="QNtestigo(this)" data-id = "'+elementos+'" class="glyphicon glyphicon-remove text-danger btn" title="Eliminar vehículo" aria-hidden="true"></span></div>';
            cadena+= '<div class="col-md-12 clearfix"><br/></div>';
            cadena+= '</div>';
            $("#DivTestigos").append(cadena);
            elementos++;
        }else{
            data['msg'] = respuesta;
            lanzaRespuesta('<label>REGISTRO INCIDENTES/ACCIDENTES</label>', data);
        }
    });

    $("#Guardar").click(function() {
        var data = [];
        var $btn = $(this).button('loading');

        //validar que los datos del agente esta completos si se ha digitado por lo menos uno
        var count = 0;
        $(".agente").each(function(){
            if($(this).val())count++;
        });
        if(count == 1){
            data['msg'] = 'Digite todos los datos del agente';
            lanzaRespuesta('<label>REGISTRO INCIDENTES/ACCIDENTES</label>', data);
            // event.preventDefault();
            $btn.button('reset');
            return false;
        }

        //validar cuando se ingreso los datos de un solo vehiculo tercero
        var digito_datos = 'N';
        if($(".marcaVehiculo").length == 1){
            $("#DivVehiculos").find(':input').each(function() {
                if($(this).val()) digito_datos = 'S';
            });
            if(digito_datos == 'S'){
                var respuesta = validarCamposTercero();
            }            
        }else{
            var respuesta = validarCamposTercero();
        }
        if(respuesta){
            data['msg'] = respuesta;
            lanzaRespuesta('<label>REGISTRO INCIDENTES/ACCIDENTES<(label>', data);
            // event.preventDefault();
            $btn.button('reset');
            return false;
        }

        //capturar datos terceros
        var datos_terceros = ''; var i = 1;
        $("#DivVehiculos").find(':input').each(function() {
            if($(this).val()){
                datos_terceros+= $(this).val()+'||';
            }else{
				datos_terceros+= 'NULL||';
			}
            if(i++ == 9){
                i = 0;
                datos_terceros = datos_terceros.slice(0, -2)+'<|>';
            }
        });
        $('#terceros').val(datos_terceros);

        //validar cuando se ingreso los datos de un solo testigo
        var digito_datos = 'N';var datos_testigo = '';
        if($(".nombreTestigo").length == 1){
            $("#DivTestigos").find(':input').each(function() {
                if($(this).val())
                    digito_datos = 'S';
            });
            if(digito_datos == 'S'){
                var respuesta = validarCamposTestigo();
            }            
        }else{
            var respuesta = validarCamposTestigo();
        }
        if(respuesta){
            data['msg'] = respuesta;
            lanzaRespuesta('<label>REGISTRO INCIDENTES/ACCIDENTES</label>', data);
            // event.preventDefault();
            $btn.button('reset');
            return false;
        }

        //capturar datos testigos
        var datos_testigo = ''; var i = 1;
        $("#DivTestigos").find(':input').each(function() {
            if($(this).val()){
                datos_testigo+= $(this).val()+'||';
            }
            if(i++ == 3){
                i = 1;
                datos_testigo = datos_testigo.slice(0, -2)+'<|>';
            }
        });
        $('#testigos').val(datos_testigo);


        msg = validarFileInput();
        if(msg !=''){
            data['msg'] = msg;
            lanzaRespuesta('<label>REGISTRO INCIDENTES/ACCIDENTES</label>', data);
            // event.preventDefault();
            $btn.button('reset');
            return false;
        }

        array_archivos = [];                              
        $(".file-caption-info").each(function(){
            array_archivos[array_archivos.length] = $(this).html();
        });

        $('#archivos').val(array_archivos);

        $("#RegistroAccInc").submit();
        $btn.button('reset');
    });
});

function VehiculoElegido(id){
    $("#vehiculo").attr('value',$("#vehiculo").attr('value')+'&id_activo='+id);
}

function validarCamposTercero(){
    var msg = '';
    $(".nombreVehiculo").each(function(){
        //validacion para caracteres especiales
        var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
        if(!patron.test(this.value)){
            msg = '<label>La nombre del tercero tiene caracteres no válidos</label>';
        }

        if(this.value == '')
            msg = '<label>Dígite el nombre del tercero</label>';
    });
    if(msg != ''){
        return msg;
    }

    $(".identificacionVehiculo").each(function(){
        //validacion para caracteres especiales
        var patron = /^[0-9]+$/;
        if(!patron.test(this.value)){
            msg = '<label>La identificación del tercero tiene caracteres no válidos</label>';
        }

        if(this.value == '')
            msg = '<label>Dígite la identificación del tercero</label>';
    });
    if(msg != ''){
        return msg;
    }

    $(".telefonoVehiculo").each(function(){
        msg = validarTelefono($(this).val());
    });
    if(msg != ''){
        return msg;
    }

    $(".marcaVehiculo").each(function(){
        //validacion para caracteres especiales
        var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
        if(!patron.test(this.value)){
            msg = '<label>La marca vehículo tiene caracteres no válidos</label>';
        }

        if(this.value == '')
            msg = '<label>Dígite la marca vehículo</label>';
    });
    if(msg != ''){
        return msg;
    }
    
    $(".placaVehiculo").each(function(){
        msg = validarPlaca($(this).val());
    });
    if(msg != ''){
        return msg;
    }

    $(".tipoVehiculo").each(function(){
        if(!$(this).val()){
            msg = '<label>Debe seleccionar el tipo de vehículo</label>';
        }
    });
    if(msg != ''){
        return msg;
    }

    $(".aseguradoraVehiculo").each(function(){
        //validacion para caracteres especiales
        var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
        if(!patron.test(this.value)){
            msg = '<label>La aseguradora vehículo tiene caracteres no válidos</label>';
        }

        if(this.value == '')
            msg = '<label>Digite aseguradora vehículo</label>';
    });
    if(msg != ''){
        return msg;
    }
}

function validarCamposTestigo(){
    var msg = '';
    $(".nombreTestigo").each(function(){
        //validacion para caracteres especiales
        var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
        if(!patron.test(this.value)){
            msg = '<label>El nombre testigo tiene caracteres no válidos</label>';
        }

        if(this.value == '')
            msg = '<label>Dígite nombre testigo</label>';
    });
    if(msg != ''){
        return msg;
    }

    $(".telefonoTestigo").each(function(){
        msg = validarTelefono($(this).val());
    });
    if(msg != ''){
        return msg;
    }

    $(".direccionTestigo").each(function(){
        //validacion para caracteres especiales
        var patron = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
        if(!patron.test(this.value)){
            msg = '<label>La dirección testigo tiene caracteres no válidos</label>';
        }
    });
    if(msg != ''){
        return msg;
    }
}

function QVtercero(obj){
    id_borrar = $(obj).attr('data-id');
    lanzaConfirmacion('<label>Eliminacion Tercero</label>','<label>Realmente desea eliminar este tercero</label>', 'eliminar('+id_borrar+')');
}

function QNtestigo(obj){
    id_borrar = $(obj).attr('data-id');
    lanzaConfirmacion('<label>Eliminacion testigos</label>','<label>Realmente desea eliminar este testigo</label>', 'eliminar('+id_borrar+')');
}

function eliminar(id_eliminar){
    $("#"+id_eliminar).remove();
    $('#myModal').modal('hide');
}

function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="accidentes" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}

function descargaCaracterizacion(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="caracterizacion_accidentes" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>