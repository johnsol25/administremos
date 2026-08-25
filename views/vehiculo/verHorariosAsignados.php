<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
// use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use yii\widgets\MaskedInput;
// use yii\web\JqueryAsset;
// use yii\web\JsExpression;

use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\grid\GridView;
// use app\models\Consultas;
use kartik\widgets\DatePicker;
use yii\data\ArrayDataProvider;

use yii\widgets\Pjax;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista form-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

$data = json_decode(base64_decode($data),true);

$botones_accion = '{view}';

if(isset($permisos[4]))
	$botones_accion.='{delete}';

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$fondo_dia_domingo = 'background: red;color:white;padding: 2px 5px;';
$fondo_dia_festivo = 'background: #f9a300;color:white;padding: 2px 5px;';

$data_turno_aux = [];
foreach($array_turno AS $keyid => $value){
	$data_turno_aux[$keyid] = $value['nombre'].' - Horario : '.$value['horario'];
}

Yii::$app->params['array_turno'] = $data_turno_aux;
Yii::$app->params['array_subproceso'] = $array_subproceso;
?>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	#vistaAmpliada .modal-dialog {
		width: auto;
		max-width: 95%;
		font-size: 5px;
	}
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="min-height: 500px;">
					<div class="col-md-12 col-xs-12">
						<p>
							<small>
								<?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Nueva Asociación Horario', ['asociacionhorariogactivos'], ['class' => 'btn btn-default']) ?> 
							</small>
						</p>
					</div>
					
					<div class="col-md-12 col-xs-12"><br/></div>

					<div class="row col-xs-12">
						<div class="col-md-1 col-xs-12"><label><b>Turno</b></label></div>
						<div class="col-md-5 col-xs-12">
							<?php
								$data_turno = [];
								foreach($array_turno AS $keyid => $data){
									$data_turno[$keyid] = $data['nombre'].' - Horario : '.$data['horario'];
								}

								echo Select2::widget([
									'value' => null,
									'id' => 'turno',
									'name' => 'turno',
									'size' => Select2::SMALL,
									'data' => $data_turno,
									'language' => 'es',
									'options' => [
										'placeholder' => 'Seleccione ...',
										'class' => 'parametros',
									],
									'pluginOptions' => [
										'allowClear' => true,
									],
									'pluginEvents' => [
									   "select2:select" => "function() {
										   $('#fecha_turno').val(null).trigger('change');
										}",
									   "select2:unselect" => "function() {
										   $('#fecha_turno').val(null).trigger('change');
										}" 
									]
								]);
							?>
						</div>
						<div class="col-md-1 col-xs-12"><label><b>Subproceso</b></label></div>
						<div class="col-md-5 col-xs-12">
							<?php
								echo Select2::widget([
									'value' => null,
									'id' => 'subproceso',
									'name' => 'subproceso',
									'size' => Select2::SMALL,
									'data' => $array_subproceso,
									'language' => 'es',
									'options' => [
										'placeholder' => 'Seleccione ...',
										'class' => 'parametros',
									],
									'pluginOptions' => [
										'allowClear' => true,
									],
									'pluginEvents' => [
									   "select2:select" => "function() {}",
									   "select2:unselect" => "function() {}" 
									]
								]);
							?>
						</div>
						<div class="col-md-1 col-xs-12"><label><b>Fecha Inicio</b></label></div>
						<div class="col-md-2 col-xs-12">
							<small>
							<?php
								echo DatePicker::widget([
									'name' => 'fecha_inicio',
									'id' => 'fecha_inicio',
									'type' => DatePicker::TYPE_INPUT,
									'options' => [
										'class' => 'form-control text-center parametros', 
										'placeholder' => 'Fecha Inicio',
									],
									'language' => 'es',
									'readonly' => true,
									'removeButton' => false,
									'pickerButton' => false,
									// 'pickerButton' => ['icon' => 'time'],
									'pluginOptions' => [
										'format' => 'yyyy-mm-dd',
										'autoclose' => true,
										'todayHighlight' => true,
										'autoWidget' => true,
										// 'startDate' => "0d",
									],
									'pluginEvents' => [
									   'changeDate' => 'function(e) {
										}',
										'hide' => 'function(e) {
										}',
									]
								]);
							?>
							</small>
						</div>
						<div class="col-md-1 col-xs-12"><label><b>Fecha Fin</b></label></div>
						<div class="col-md-2 col-xs-12">
							<small>
							<?php
								echo DatePicker::widget([
									'name' => 'fecha_fin',
									'id' => 'fecha_fin',
									'type' => DatePicker::TYPE_INPUT,
									'options' => [
										'class' => 'form-control text-center parametros', 
										'placeholder' => 'Fecha Fin',
									],
									'language' => 'es',
									'readonly' => true,
									'removeButton' => false,
									'pickerButton' => false,
									// 'pickerButton' => ['icon' => 'time'],
									'pluginOptions' => [
										'format' => 'yyyy-mm-dd',
										'autoclose' => true,
										'todayHighlight' => true,
										'autoWidget' => true,
										// 'startDate' => "0d",
									],
									'pluginEvents' => [
									   'changeDate' => 'function(e) {
										}',
										'hide' => 'function(e) {
										}',
									]
								]);
							?>
							</small>
						</div>
						<div class="col-md-1 col-xs-12"><label><b>Hora Inicio</b></label></div>
						<div class="col-md-2 col-xs-12">
							<small>
							<?php
								echo MaskedInput::widget([
									'id' => 'hora_inicio',
									'name' => 'hora_inicio',
									'mask' => 'h:s',
									'options' => [
										'class' => 'form-control text-center parametros',
										'onchange'=>'
											console.log("ll");
										'
									],
									'clientOptions' => [
										'alias' => 'datetime',
										'placeholder' => 'hh:mm',
										'clearMaskOnLostFocus' => false,
										"separator" => ":"
									],
								]);
							?>
							</small>
						</div>
						<div class="col-md-1 col-xs-12"><label><b>Hora Fin</b></label></div>
						<div class="col-md-2 col-xs-12">
							<small>
							<?php
								echo MaskedInput::widget([
									'id' => 'hora_fin',
									'name' => 'hora_fin',
									'mask' => 'h:s',
									'options' => [
										'class' => 'form-control text-center parametros',
										'onchange'=>'
											console.log("ll");
										'
									],
									'clientOptions' => [
										'alias' => 'datetime',
										'placeholder' => 'hh:mm',
										'clearMaskOnLostFocus' => false,
										"separator" => ":"
									],
								]);
							?>
							</small>
						</div>

						<div class="col-md-12 col-xs-12 clearfix"></div>

						<div class="text-center col-md-12 col-xs-12">
							<label><small><button id="asociarparametros" type="button" class="btn btn-xs btn-primary">Asociar a empleados</button></small></label>
						</div>
					</div>

					<div class="col-md-12 col-xs-12"><hr/></div>

					<div class="text-right col-md-12 col-xs-12">
						<button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
					</div>

					<div class="table-responsive col-md-12 col-xs-12">
						<?php
							echo GridView::widget([
							'dataProvider' => $dataProvider,
							'filterModel' => $searchModel,
							'options' => [
								'id' => 'tabla_empleados',
								'name' => 'tabla_empleados',
								// 'style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']
							],

// 'filterPosition' => GridView::FILTER_POS_HEADER,							
// 'beforeHeader' => [
    // [
        // 'columns' => [
            // ['content' => 'Turnos Asociados', 'options' => ['colspan' => 10, 'class' => 'text-center']],
            // ],
        // ],
    // ],
// 'beforeRow'=>function ($model){
    // $row = "<td>iiii</td>";
    // return $row .= "";
// },
// 'showHeader' => true,
  // 'addingHeaders' => [
      // ['' => 1],
      // ['Prelievi da enel' => 3],
      // ['Delta Prelievi da enel' => 4],
      // ['Produzione impianto' => 3],
      // ['Delta produzione impianto' => 4],
      // ['Immissioni su rete ENEL' => 3],
      // ['Delta immissioni su rete ENEL' => 4],
      // ['Consumi casa' => 3]
    // ],

							
							
							
							'columns' => [
								// ['class' => 'yii\grid\SerialColumn'],
								[
									'attribute'  => 'id_empleado',
									'headerOptions' => ['style' => 'width:200px !important;'],
									'contentOptions' => ['style' => 'width:200px !important;'],
									'vAlign'=>'middle', 
									'hAlign' => 'left',
									'format' => 'raw',
									'value' => function ($model) {
										return 
										empty($model->id_empleado) ?  ' - ': '<label>'.trim($model->empleado->nombre).' '.trim($model->empleado->apellido).'</label>'
										.Html::textInput('id_empleado-'.$model->id_empleado_horario, $model->id_empleado, ['id'=> 'id_empleado-'.$model->id_empleado_horario, 'class' => 'hide'])
										;
									}
								],
								[
									'attribute'=>'id_subproceso',
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									// 'headerOptions' => ['style' => 'width:120px !important;'],
									// 'contentOptions'=>[ 'style'=>'width: 120px !important;; font-size:13px !important;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar Subproceso...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['array_subproceso'],
									'format' => 'raw',
									'value' => function ($model) {
										return Select2::widget([
											'id' => 'id_subproceso-'.$model->id_empleado_horario,
											'name' => 'id_subproceso-'.$model->id_empleado_horario,
											'data' => Yii::$app->params['array_subproceso'],
											'value' => $model->id_subproceso,
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione Subproceso ...',
												'multiple' => false,
												'data-id_registro' => $model->id_empleado_horario,
											],
											'pluginOptions' => [
												'allowClear' => true,
											],
											'pluginEvents' => [
											   "select2:select" => "function() {
											   }",
											   "select2:unselect" => "function() {
											   }" 
											]
										]);
									}
								],
                                [
                                    'attribute'=>'id_turno',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'left',
                                    // 'headerOptions' => ['style' => 'width:100px !important;'],
                                    // 'contentOptions' => ['style' => 'width:100px !important;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar turno...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['array_turno'],
									'format' => 'raw',
                                    'value' => function ($model) {
										return Select2::widget([
											'id' => 'id_turno-'.$model->id_empleado_horario,
											'name' => 'id_turno-'.$model->id_empleado_horario,
											'data' => Yii::$app->params['array_turno'],
											'value' => $model->id_turno,
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione Turno ...',
												'multiple' => false,
												'data-id_registro' => $model->id_empleado_horario,
												// 'style' => 'width: 100px !important'
											],
											'pluginOptions' => [
												'allowClear' => true,
												// 'style' => 'width: 100px !important'
											],
											'pluginEvents' => [
											   "select2:select" => "function() {
													horario(this.value, $model->id_empleado_horario);
											   }",
											   "select2:unselect" => "function() {
												   $('#divHorarioTurno-$model->id_empleado_horario').html('');
											   }" 
											]
										]);
                                    }
                                ],
								[
									'attribute' => 'fecha_inicio',
									'headerOptions' => ['class' => 'text-center', 'style' => 'width:200px!important;'],
									'contentOptions'=> ['class' => 'text-center', 'style'=>'width: 200px !important;'],
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									'format' => 'raw',
                                    'value' => function ($model) {
										return DatePicker::widget([
											'name' => 'fecha_inicio-'.$model->id_empleado_horario,
											'id' => 'fecha_inicio-'.$model->id_empleado_horario,
											'type' => DatePicker::TYPE_INPUT,
											'options' => [
												'class' => 'form-control text-center', 
												'aria-required' => 'true', 
												'data-clase' => 'fecha',
												'placeholder' => 'Fecha Inicio',
												'data-id_registro' => $model->id_empleado_horario,
											],
											'language' => 'es',
											'readonly' => true,
											'value' => $model->fecha_inicio,
											'removeButton' => false,
											'pickerButton' => false,
											// 'pickerButton' => ['icon' => 'time'],
											'pluginOptions' => [
												'format' => 'yyyy-mm-dd',
												'autoclose' => true,
												'todayHighlight' => true,
												'autoWidget' => true,
												// 'startDate' => "0d",
											],
											'pluginEvents' => [
											   'changeDate' => 'function(e) {
													validarFecha('.$model->id_empleado_horario.');
													validarHora('.$model->id_empleado_horario.');
												}',
												'hide' => 'function(e) {
													validarFecha('.$model->id_empleado_horario.');
													validarHora('.$model->id_empleado_horario.');
												}',
											]
										]);
                                    }
								],
								[
									'attribute'  => 'fecha_fin',
									'headerOptions' => ['class' => 'text-center', 'style' => 'width:200px!important;'],
									'contentOptions'=> ['class' => 'text-center', 'style'=>'width: 200px !important;'],
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									'format' => 'raw',
                                    'value' => function ($model) {
										return DatePicker::widget([
											'name' => 'fecha_fin-'.$model->id_empleado_horario,
											'id' => 'fecha_fin-'.$model->id_empleado_horario,
											'type' => DatePicker::TYPE_INPUT,
											'options' => [
												'class' => 'form-control text-center', 
												'aria-required' => 'true',
												'data-clase' => 'fecha',
												'placeholder' => 'Fecha fin',
												'data-id_registro' => $model->id_empleado_horario,
											],
											'language' => 'es',
											'readonly' => true,
											'value' => $model->fecha_fin,
											'removeButton' => false,
											'pickerButton' => false,
											// 'pickerButton' => ['icon' => 'time'],
											'pluginOptions' => [
												'format' => 'yyyy-mm-dd',
												'autoclose' => true,
												'todayHighlight' => true,
												'autoWidget' => true,
												// 'startDate' => "0d",
											],
											'pluginEvents' => [
											   'changeDate' => 'function(e) {
													validarFecha('.$model->id_empleado_horario.');
													validarHora('.$model->id_empleado_horario.');
												}',
												'hide' => 'function(e) {
													validarFecha('.$model->id_empleado_horario.');
													validarHora('.$model->id_empleado_horario.');
												}',
											]
										]);
                                    }
								],
								[
									'attribute' => 'hora_inicio',
									'headerOptions' => ['class' => 'text-center', 'style' => 'width:110px!important;'],
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									'format' => 'raw',
                                    'value' => function ($model) {
										// if(!$model->id_turno){
											return MaskedInput::widget([
												'id' => 'hora_inicio-'.$model->id_empleado_horario,
												'name' => 'hora_inicio-'.$model->id_empleado_horario,
												'mask' => 'h:s',
												'value' => $model->hora_inicio,
												'options' => [
													'data-id_registro' => $model->id_empleado_horario,
													'class' => 'form-control text-center',
													'aria-required' => 'true',
													'data-clase' => 'hora',
													'onchange'=>'
														console.log("ll");
													'
												],
												'clientOptions' => [
													'alias' => 'datetime',
													'placeholder' => 'hh:mm',
													'clearMaskOnLostFocus' => false,
													"separator" => ":"
												],
											]);
										// } else {
											// return Html::tag('span', $model->hora_inicio, ['class' => '']);
										// }
                                    }
								],
								[
									'attribute' => 'hora_fin',
									'headerOptions' => ['class' => 'text-center', 'style' => 'width:110px !important;'],
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									'format' => 'raw',
                                    'value' => function ($model) {
										// if(!$model->id_turno){
											return MaskedInput::widget([
												'id' => 'hora_fin-'.$model->id_empleado_horario,
												'name' => 'hora_fin-'.$model->id_empleado_horario,
												'mask' => 'h:s',
												'value' => $model->hora_fin,
												'options' => [
													'data-id_registro' => $model->id_empleado_horario,
													'class' => 'form-control text-center',
													'aria-required' => 'true',
													'data-clase' => 'hora',
													'onchange'=>'
														validarHora('.$model->id_empleado_horario.');
														validarFecha('.$model->id_empleado_horario.');
													'
												],
												'clientOptions' => [
													'alias' => 'datetime',
													'placeholder' => 'hh:mm',
													'clearMaskOnLostFocus' => false,
													"separator" => ":"
												],
											]);
										// } else {
											// return Html::tag('span', $model->hora_fin, ['class' => '']);
										// }
                                    }
								],
								[
									'label' => 'Horario Turno',
									'headerOptions' => ['class' => 'text-center', 'style' => 'width: 220px !important; text-transform:'.Yii::$app->params['tipo_letra'].'; font-size:'.Yii::$app->params['tamanio_letra_tabla']],
									'contentOptions'=> ['class' => 'text-center', 'style'=>'width: 220px !important;'],
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									'format' => 'raw',
									'encodeLabel' => false,
                                    'value' => function ($model) {
										$cadena = '';$array = [];$array_horas = [];
										foreach($model->empleadoHorarioHoras AS $data){
											if($data->activate == 1){
												// echo "<pre>";print_r($data);

												$cadena.='<li>'.$data->hora_inicio.' - '.$data->hora_fin.'</li>';

												if($model->id_turno){
													$array[] = [
														'hora_inicio' => $data->hora_inicio, 
														'hora_fin' => $data->hora_fin
													];
												}

												$array_horas[] = [
													'hora_inicio' => $data->hora_inicio, 
													'hora_fin' => $data->hora_fin
												];
											}
										}

										echo Html::hiddenInput('horas-'.$model->id_empleado_horario, json_encode($array_horas), ['id'=> 'horas-'.$model->id_empleado_horario]);

										if($model->id_turno){
											return Html::tag('label', $cadena, ['id' => 'divHorarioTurno-'.$model->id_empleado_horario,'class' => ''])
											.Html::hiddenInput('horario-'.$model->id_empleado_horario, json_encode($array), ['id'=> 'horario-'.$model->id_empleado_horario]
											);
										}else{
											// return '<label>'.$cadena.'</label>';
											return Html::tag('label', $cadena, ['class' => '']);
										}
                                    }
								],
								[
									'class' => 'yii\grid\ActionColumn',
									'headerOptions'=>['class' => 'text-center', 'style'=>'width: 1px !important;'],
									'contentOptions'=>['class' => 'text-center', 'style'=>'width: 1px !important; font-size:13px !important;'],
									'template' => $botones_accion,
									'buttons' => [
										'view' => function ($url, $model) {
											return
											Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
												[
												'id' => 'v'.$model['id_empleado_horario'],
												'class'=>'text-primary',
												'onclick' => "cargarHorario(this)",
												'data-accion'=> 'v',
												'data-info'=> base64_encode(json_encode($model->attributes)),
												'data-toggle'=> 'tooltip',
												'data-html'=> 'true',
												'data-placement'=> 'left',
												'title' => '<label>Ver Turno</label>', 
												'style' => 'border:0; background:transparent',
											]);
										},
										'delete' => function ($url, $model) {
											return
											Html::button("<span class='glyphicon glyphicon-trash'></span>",
												[
												'id' => 'd'.$model['id_empleado_horario'],
												'class'=>'text-danger',
												'onclick' => "eliminarHorario(this)",
												'data-accion'=> 'v',
												'data-toggle'=> 'tooltip',
												'data-html'=> 'true',
												'data-placement'=> 'left',
												'title' => '<label>Ver Eliminar</label>', 
												'style' => 'border:0; background:transparent',
											]);
										}
									],
								],
								[
									'class' => '\kartik\grid\CheckboxColumn',
									'headerOptions'=>['style'=>'width: 1px !important;'],
									'contentOptions'=>['style'=>'width: 1px !important; font-size:13px !important;'],
									'checkboxOptions' => function ($model, $key, $index){
										return [
											'id'=>"chk_$model[id_empleado_horario]", 
											'data-model'=> $model['id_empleado_horario'],
											'data-toggle'=> 'tooltip',
											'data-placement'=> 'left',
											'data-html' => 'true',
											'title' => '<label>Marcar Turno</label>', 													
										];
									},
								],
							],
						]); 

						echo Html::hiddenInput('eliminados', null, ['id'=> 'eliminados']);
						echo Html::hiddenInput('id', $id, ['id'=> 'id']);
						?>
					</div>

					<div class="panel-body hide">
						<div class="col-md-12 col-xs-12">
							<?php
								echo Yii::$app->controller->renderPartial('creacionHorarios', array(
									'accion' => $data['accion'],
									'array_turno' => $array_turno,
									'array_diasfestivos' => $array_diasfestivos,
									'permisos' => $permisos,
								));
							?>
						</div>
					</div>

					<div class='col-md-12 col-xs-12 text-right'>
						<small><button id="guardar" type="button" class="btn btn-primary">Guardar Horario Empleados</button></small>
					</div>
				</div>
			</div>
        </div>
    </div>
</div>
<?php
    Modal::begin([
        'id' => 'myModal',
        'header' => '',
        'footer' => '',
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

    Modal::begin([
        'id' => 'vistaAmpliada',
        'header' => '<h4><label>Horario Asignado</label></h4>',
        'footer' => '',
		'size'=>'modal-lg',
    ]);
		echo "<div id='ModalContent' class='text-center' style='overflow: auto; max-height: 480px; min-height: 480px'></div>";
    Modal::end();

    Modal::begin([
        'header'=>'<h4><label>Horario Asignados</label></h4>',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
    Modal::end();
?>
<script type="text/javascript">
    var title_msj  = '<label>ASIGNACIÓN TURNOS - EMPLEADOS</label>';
	var accion = '<?=$data['accion']?>';
	var array_turno = <?php echo json_encode($array_turno, JSON_FORCE_OBJECT)?>;
	// var cronograma = [];
	// var horario_final = {};
	// var turnos_asociados = {};
    $(document).ready(function() {
		$('.classCalendario').addClass('hide');

		$('#asociarparametros').click(function () {
			var data = [];

			var parametro = 'N';
			$(".parametros").each(function (index) {
				if(this.value){
					parametro = 'S';
				}
			});
			if(parametro == 'N'){
				data['succes'] = 0;
				data['msg'] = '<label>Elija por lo menos un parametro para asociar a los empleados seleccionados</label>';
				lanzaRespuesta(title_msj, data);
				return false;
			}

			var marcados = 'N';
			$("#tabla_empleados-container table tbody input:checkbox:checked").each(function (index) {
				marcados = 'S';
			});
			if(marcados == 'N'){
				data['succes'] = 0;
				data['msg'] = '<label>Seleccione por lo menos un empleado para asociar el parametro</label>';
				lanzaRespuesta(title_msj, data);
				return false;
			}

            $("#tabla_empleados-container table tbody input:checkbox:checked").each(function (index) {
				obj = $.parseJSON($(this).attr('data-model'));
				if($('#subproceso').val()){
					$('#id_subproceso-'+obj).val($('#subproceso').val()).trigger('change');
				}

				if($('#turno').val()){
					$('#id_turno-'+obj).val($('#turno').val()).trigger('change');
					horario($('#turno').val(), obj);
				}

				if($('#fecha_inicio').val()){
					$('#fecha_inicio-'+obj).val($('#fecha_inicio').val()).trigger('change');
					validarFecha(obj)
				}
				
				if($('#fecha_fin').val()){
					$('#fecha_fin-'+obj).val($('#fecha_fin').val()).trigger('change');
					validarFecha(obj)
				}

				if($('#hora_inicio').val()){
					$('#hora_inicio-'+obj).val($('#hora_inicio').val()).trigger('change');
					validarHora(obj)
				}
				
				if($('#hora_fin').val()){
					$('#hora_fin-'+obj).val($('#hora_fin').val()).trigger('change');
					validarHora(obj)
				}
            });
		});

        $('#guardar').click(function () {
			$('#loading').removeClass('hide');
			var data = [];
			var $btn = $(this).button('loading');
			var datos_completos = 'S';var datos_validos = 'S';
            $("#tabla_empleados-container table tbody input").each(function (index) {
				// console.log($(this))
				// console.log($(this).context.attributes.type.value)

				if($(this).attr('aria-required') == 'true' && !$(this).val()){
	                datos_completos = 'N';
					$(this).attr('style', 'border-color: #a94442');
				}else{
					if($(this).context.attributes["data-clase"]){
						if($(this).context.attributes["data-clase"].value == 'fecha'){
							validarFecha($(this).context.attributes["data-id_registro"].value);
						}
						if($(this).context.attributes["data-clase"].value == 'hora'){
							validarHora($(this).context.attributes["data-id_registro"].value);
						}
					}
				}

				if($(this).context.attributes["data-invalida"] && $(this).context.attributes["data-invalida"].value === 'true'){
					datos_validos = 'N';
				}
			});

	        if(datos_completos == 'N'){
	            data['success'] = 0;
	            data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';
	            $btn.button('reset');
	            $('#loading').addClass('hide');
	            lanzaRespuesta(title_msj, data);
				return false;
	        }

	        if(datos_validos == 'S'){
				setTimeout(function(){realizarGuardado($btn);}, 1);
	        }
        });
    });

    // Se marcan opciones al realizar eventos sobre la tabla
    $(document).on('ready pjax:end', function(event) {		
		// var $table = $('#tabla_empleados table thead');
		// var html = '<tr class=""> <td>Added</td> </tr>';
		// $table.append(html);




    })

	function validarFecha(id_empleado_horario){
		$("#fecha_fin-"+id_empleado_horario).attr('style', 'border-color: none');
		$("#fecha_fin-"+id_empleado_horario).attr('data-invalida', 'false');

		var data = [];
		if(diasEntreFechas($("#fecha_inicio-"+id_empleado_horario).val(), $("#fecha_fin-"+id_empleado_horario).val()) <0){
			$("#fecha_fin-"+id_empleado_horario).attr('style', 'border-color: #a94442');
			$("#fecha_fin-"+id_empleado_horario).attr('data-invalida', 'true');
			data['succes'] = 0;
			data['msg'] = '<label>La fecha fin no puede ser menor que la fecha inicio el turno seleccionado</label>';
			lanzaRespuesta(title_msj, data);
			$('#loading').addClass('hide');
			$('#guardar').button('reset');
		}
	}
	
	function validarHora(id_empleado_horario){
		$("#hora_fin-"+id_empleado_horario).attr('style', 'border-color: none');
		$("#hora_fin-"+id_empleado_horario).attr('data-invalida', 'false');

		var data = [];
		if(diasEntreFechas($("#fecha_inicio-"+id_empleado_horario).val(), $("#fecha_fin-"+id_empleado_horario).val()) == 0){		
			if(diasEntreTiempos($("#hora_fin-"+id_empleado_horario).val()+':00', $("#hora_inicio-"+id_empleado_horario).val()+':00')<0){
				$("#hora_fin-"+id_empleado_horario).attr('style', 'border-color: #a94442');
				$("#hora_fin-"+id_empleado_horario).attr('data-invalida', 'true');
				data['succes'] = 0;
				data['msg'] = '<label>La hora fin no puede ser menor que la hora inicio el turno seleccionado</label>';
				lanzaRespuesta(title_msj, data);
				$('#loading').addClass('hide');
				$('#guardar').button('reset');
			}
		}
	}

	function cargarHorario(obj){
		var data_horario = JSON.parse(Base64.decode($(obj).context.attributes["data-info"].value));	

		$('.classCalendario').addClass('hide');
		// $('.classCalendario').removeClass('hide');		
		$('#fecha_inicio').val(data_horario.fecha_inicio);
		$('#fecha_fin').val(data_horario.fecha_fin);
		$('#crearcalendario').click();

		// Marcar horarios turno seleccionado
		var info = $('#horas-'+data_horario.id_empleado_horario).val();var sheetData = [];var f = 0;var array_total_marcados = [];
		// console.log('info ',JSON.parse(info));
		$.each(JSON.parse(info) ,function (i,v) {
			// console.log(i, v)
			var hrs = [];
			hrs[0] = v.hora_inicio
			hrs[1] = v.hora_fin
			// console.log('hrs', hrs);
			var marcados = [];
			var hi = parseFloat(hrs[0].split(':')[0]);
			var hf = parseFloat(hrs[1].split(':')[0]);
			$.each(hourList,function (i1,v1) {
				var fecha =	v1.name.split(':');
				f_desc = (parseFloat(fecha[0]) + (parseFloat(fecha[1])/60))*division_hora;

				var fi_partes =	hrs[0].split(':');
				fi_desc = (parseFloat(fi_partes[0]) + (parseFloat(fi_partes[1])/60))*division_hora;

				var ff_partes =	hrs[1].split(':');
				ff_desc = ((parseFloat(ff_partes[0]) + (parseFloat(ff_partes[1])/60))*division_hora);

				marcados[i1] = 0;
				// Si la hora inicio esta en el mismo dia
				if(hi <= hf){
					if(fi_desc<=f_desc && f_desc<ff_desc){
						marcados[i1] = 1;
					}
				} else {
					// Si la hora inicio esta en otro día

					// Se marca resto del dia
					if(f_desc>=fi_desc){
						marcados[i1] = 1;
					}

					// Se marca horas del nuevo dia
					if(f_desc<ff_desc){
						marcados[i1] = 1;
					}
				}
			});

			console.log('marcados ',marcados);
			$.each(marcados,function (i2,v2) {
				if(v2 == 1){
					array_total_marcados[i2] = v2;
				}
				if(!array_total_marcados[i2]){
					array_total_marcados[i2] = v2;
				}
			});			
		});

		sheetData[f] = array_total_marcados;
		console.log('sheetData ',sheetData);
		var sheet = $("#J_timedSheet").TimeSheet({
			data: {
				dimensions : dimensions,
				colHead : hourList,
				rowHead : dayList,
				sheetHead : {name:"<div style='width:120px'>Tiempo \\ Fecha</div>"},
				sheetData : sheetData
			},
			remarks : {
				title : "Descripción",
				default : "N/A"
			},
			end : function(ev,selectedArea){
				if(ev.button == 0)
					agregarHorario(selectedArea);

				updateRemark(sheet);
			}
		});

		updateRemark(sheet);
		
		vistaCalendario();
	}

	function eliminarHorario(obj){
		lanzaConfirmacion(title_msj,'<label>Se va a eliminar el turno.<br>¿Desea continuar?</label>', 'eliminar('+$(obj).context.attributes.id.value.replace('d','')+')');
	}

	function eliminar(id){
		$('#eliminados').val($('#eliminados').val()+id+',');
		$("div#tabla_empleados-container table tbody tr[data-key='"+id+"']").remove();
		$('#myModal').modal('hide');
	}

	function horario(id, idempleado){
		var array_horario = {};
		var hr = array_turno[id]['horario'].split(' - ');

		if(diasEntreTiempos(hr[1].trim()+':00', hr[0].trim()+':00')<0){
			$('#fecha_fin-'+idempleado).val(sumarDias($('#fecha_inicio-'+idempleado).val(), 1)).trigger('change');
		}else{
			$('#fecha_fin-'+idempleado).val($('#fecha_inicio-'+idempleado).val()).trigger('change');
		}

		$('#hora_inicio-'+idempleado).val(hr[0].trim()).trigger('change');
		$('#hora_fin-'+idempleado).val(hr[1].trim()).trigger('change');

		// Obtener cadena horario turno
		$('#divHorarioTurno-'+idempleado).html('');
		var index = 0;var array = {};var string_horario = '';
		array['hora_inicio'] = hr[0].trim()+':00';
		$.each(array_turno[id]['descansos'] ,function (i,v) {
			var h = v.horario.split(' - ');
			array['hora_fin'] = h[0].trim()+':00';
			string_horario = string_horario+','+JSON.stringify(array);

			$('#divHorarioTurno-'+idempleado).append('<li>'+array['hora_inicio']+' '+array['hora_fin']+'</li>');

			array = {};
			array['hora_inicio'] = h[1].trim()+':00';
		});
		array['hora_fin'] = hr[1].trim()+':00';;
		$('#divHorarioTurno-'+idempleado).append('<li>'+array['hora_inicio']+' '+array['hora_fin']+'</li>');
		string_horario = '['+(string_horario.replace(',', ''))+','+JSON.stringify(array)+']';
		$('#horario-'+idempleado).val(string_horario);
	}

	function realizarGuardado($btn){
		var data_file = {};
		$("#tabla_empleados-container table tbody input").each(function (index) {
			data_file[this.id] = this.value;
		});
		$("#tabla_empleados-container table tbody select").each(function (index) {
			data_file[this.id] = this.value;
		});
		data_file['eliminados'] = $('#eliminados').val();

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fedicionasignacionhorario_empleadogactivos'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			// data: {
				// // 'turnos_asociados': JSON.stringify(turnos_asociados), 
				// // 'horario': JSON.stringify(horario_final), 
				// // 'empleados': JSON.stringify(array_empleados),
				// // 'subproceso_empleados': JSON.stringify(array_subproceso_empleados), 
			// },
			data : data_file,
			success: function (resp) {
				console.log('resp', resp['success']);
				lanzaRespuesta(title_msj, resp);
				$("#BtnCerrar").attr('onclick', 'location.reload()');
				$('#loading').addClass('hide');
				$btn.button('reset');
			}
		});
	}

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="horarioasignadosempleado" />' +
		  '<input type="text" name="id_area" value="<?=Yii::$app->params['id_area_gestion_activos']?>" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>