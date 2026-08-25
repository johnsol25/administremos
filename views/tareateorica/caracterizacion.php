<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use yii\widgets\MaskedInput;
use kartik\file\FileInput;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */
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
// echo"<pre>";print_r($array_herramienta);die;
// echo "<pre>";print_r($array_data_teorica);die;
// echo "<pre>";print_r($array_data_politica);die;
// echo "<pre>";print_r($array_politica);die;

if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

// echo "<pre>";print_r($array_partes_hijas_defecto);die;
// $array_data_politica['id_politica'] = 3;
// $array_data_politica['id_tipo_politica'] = 3;
?>
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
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

    #politica .asterisco_oblig {
        position: absolute;
        right: 1px;
        top: 10px;
    }

	#label_teorica{
		border: 1px solid #ccc;
		font-weight: bold;
		padding: .2em .6em .3em;
		font-size: 0.7em !important;
		width: 100%;
		border-radius: .25em;
		background-color: #F5F5F5;
	}
	
	#label_teorica span{
		position: absolute;
		top: 10px;
		left: 38px;
	}
	/*
	.asterisco_oblig{
		position: relative !important;
		
		
	}
	*/

	.iconoCargando{
		float: right; 
		position: relative;
		left: 20px;
		top: 5px;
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
                    <p>
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
                    </p>

                    <div class="panel panel-default">
                        <div class="panel-heading"><label>tarea <?=$model->id_tarea_teorica.' - '.$model->accion->nombre.' '.($model->parte->nombre?$model->parte->nombre:$model->complemento0->nombre)?></label></div>
                        <div id="div_lista_tareas" class="panel-body">
                            <?php $form = ActiveForm::begin([
                                'options'=>['enctype'=>'multipart/form-data'] // important
                            ]); ?>

                            <div class="col-md-12 col-xs-12 clearfix"><h5><b>asignación parte</b></h5></div>
                            <div class="col-md-12 col-xs-12">
                                <div class="panel panel-default col-md-12">
                                    <br>
									<?php 
										// echo "<pre>";print_r($array_asignaciones);
										$i=1;
										foreach ($array_asignaciones as $key => $value) {
											$marcado = '';
											if($key == $model->id_tarea_teorica)
												$marcado = 'checked="checked" disabled="disabled"';
											?>
											<div class="panel panel-default col-md-4">
												<label id ="label_teorica"><input id="tarea_teorica<?=$key?>" type="checkbox" class="asignaciones" <?=$marcado?>><span>&nbsp;asignación <?=$i?></span></label>
												<?php
													$nbsp = '';
													foreach($value as $item){
														echo "<label>$nbsp<span class='glyphicon glyphicon-arrow-right'></span>&nbsp;$item</label><br/>";
														$nbsp.='&nbsp;&nbsp;&nbsp;&nbsp;';
													}
												?>
											</div>
											<?php
											$i++;
										}
									?>
                                    <br><br>
                                </div>
                            </div>

                            <div class="col-md-2 col-xs-12">
                                <?= $form->field($model, 'tiempo_ejecucion')->widget(\yii\widgets\MaskedInput::className(), [
                                    'name' => 'tiempo_ejecucion',
                                    'mask' => '99:99',
                                    'options' => ['data-id' => 'tiempo_ejecución', 'class' => 'form-control requerido'],
                                    'clientOptions' => [
                                        'placeholder' => 'hh:mm',
                                        'clearMaskOnLostFocus' => false
                                    ],
                                ]) ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-2 col-xs-12">
                                <?= $form->field($model, 'tiempo_desplazamiento')->widget(\yii\widgets\MaskedInput::className(), [
                                    'name' => 'tiempo_desplazamiento',
                                    'mask' => '99:99',
                                    'options' => ['data-id' => 'tiempo_desplazamiento', 'class' => 'form-control requerido'],
                                    'clientOptions' => [
                                        'placeholder' => 'hh:mm',
                                        'clearMaskOnLostFocus' => false
                                    ],
                                ]) ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-4 col-xs-12">
                                <?=$form->field($model, 'id_tipo_tarea')->widget(Select2::classname(), [
                                        'data' => $array_tipo_tarea,
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione ...', 'class' => 'requerido'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-4 col-xs-12">
                                <?=$form->field($model, 'id_ejecucion')->widget(Select2::classname(), [
                                        'data' => $array_ejecucion,
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione ...', 'class' => 'requerido'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-12 col-xs-12 clearfix"></div>

                            <div class="col-md-5 col-xs-12">
                                <?php
                                    foreach ($model->tareaTeoricaNivelAdmins as $key => $value) {
                                        if($value->attributes['activate'] == 1)
                                            $valor = $value->attributes['id_nivel_administrativo'];
                                    }

                                    echo Html::label('nivel administrativo');
                                    echo Select2::widget([
                                        'id' => 'nivel_administrativo',
                                        'name' => 'nivel_administrativo',
                                        'data' => $array_nivel_administrativo,
                                        'value' => isset($valor)?$valor:null,
                                        'options' => [
                                            'multiple' => false, 
                                            'placeholder' => 'Seleccione ...',
                                            'class' => 'form-control requerido'
                                        ],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-4 col-xs-12">
                                <?php
                                    foreach ($model->responsabilidadAutoridadTareaTeoricas as $key => $value) {
                                        if($value->attributes['activate'] == 1)
                                            $valor = $value->attributes['id_responsabilidad_autoridad'];
                                    }

                                    echo Html::label('responsabilidad/autoridad');
                                    echo Select2::widget([
                                        'id' => 'resp_auto',
                                        'name' => 'resp_auto',
                                        'data' => $array_responsabilidad_autoridad,
                                        'value' => isset($valor)?$valor:null,
                                        'options' => [
                                            'multiple' => false, 
                                            'placeholder' => 'Seleccione ...',
                                            'class' => 'form-control requerido claseNCiudad'
                                        ],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-3 col-xs-12">
                                <?=$form->field($model, 'id_tipo_seguridad_componente')->widget(Select2::classname(), [
                                        'data' => $array_tipo_seguridad_componente,
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione ...', 'class' => ''],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                        'pluginEvents' => [
                                           "select2:select" => "function(e) {
                                            }",
                                           "select2:unselect" => "function(e) {
                                            }" 
                                        ]
                                    ]);
                                ?>
                            </div>

                            <div class="col-md-12 col-xs-12 clearfix"><br></div>

                            <div class="col-md-3 col-xs-12">
                                <?=$form->field($model, 'tipo_cumplimiento')->widget(Select2::classname(), [
                                        'data' => Yii::$app->params['tipo_cumplimiento'],
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione ...', 'class' => ''],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                        'pluginEvents' => [
                                           "select2:select" => "function(e) {
                                            }",
                                           "select2:unselect" => "function(e) {
                                            }" 
                                        ]
                                    ]);
                                ?>
                            </div>

                            <div class="col-md-4 col-xs-12">
                                <?php
									if(Yii::$app->params['multiples_agrupadores_tarea'] == '0'){
										$model->agrupacion_tarea = explode(',',$model->agrupacion_tarea)[0];// Si se hace un campo de varios agrupadores a un solo, se toma el primero
										// echo $form->field($model, 'agrupacion_tarea')->dropDownList($array_agrupacion_tarea, ['value' => $model->agrupacion_tarea, 'placeholder' => 'seleccione...'])->label($model->getAttributeLabel('agrupacion_tarea').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Seleccione o digite la agrupación deseada"></span>');
										echo $form->field($model, 'agrupacion_tarea')->widget(Select2::classname(), [
											'data' => $array_agrupacion_tarea,
											'language' => 'es',
											'options' => ['placeholder' => 'Seleccione ...', 'class' => ''],
											'pluginOptions' => [
												'allowClear' => true
											],
											'pluginEvents' => [
											   "select2:select" => "function(e) {

												}",
											   "select2:unselect" => "function(e) {
												}" 
											]
										]);
									}else{
										$model->agrupacion_tarea = explode(',',$model->agrupacion_tarea);
										echo $form->field($model, 'agrupacion_tarea')->widget(Select2::classname(), [
											'data' => $array_agrupacion_tarea,
											'language' => 'es',
											'options' => ['multiple'=>true, 'placeholder' => 'Seleccione ...', 'class' => ''],
											'pluginOptions' => [
												'allowClear' => true,
												// 'maximumSelectionLength' => 1, // Limita la selección a 2 elementos
											],
											'pluginEvents' => [
											   "select2:select" => "function(e) {

												}",
												"select2:unselect" => "function(e) {
												}",
												"select2:opening" => 'function() {
													// Usar un pequeño delay para asegurarse de que el elemento esté en el DOM
													setTimeout(function() {
														$("span#s2-togall-tareateorica-agrupacion_tarea").remove();
													}, 50); // Ajusta el tiempo según sea necesario
												}',
											]
										]);
									}
								?>
							</div>

                            <div class="col-md-3 col-xs-12">
                                <?=$form->field($model, 'id_clasificacion')->widget(Select2::classname(), [
                                        'data' => $array_clasificacion,
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione ...', 'class' => 'requerido'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                        'pluginEvents' => [
                                           "select2:select" => "function(e) {
                                            }",
                                           "select2:unselect" => "function(e) {
                                            }" 
                                        ]
									])->label($model->getAttributeLabel('id_clasificacion').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Las tareas ya incluidas en una solicitud de trabajo no se pueden cambiar de proceso"></span>');
                                ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div id = "div_nro_ejecuciones" class="col-md-2 col-xs-12 hide">
                                <?= $form->field($model, 'ejecuciones')->textInput() ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div id = "div_btn_nro_ejecuciones" class="col-md-2 col-xs-12">
								<label>Agregar Política</label>
                                <br><?=Html::button('', ['id' => 'btn-clasificacion', 'class' => 'form-control glyphicon glyphicon-list-alt']) ?>
                            </div>

                            <div class="col-md-12 col-xs-12 clearfix"></div>

                            <div class="col-md-12 col-xs-12">
                                <?php
                                    $array_tareas = [];
                                    foreach ($lista_tareas as $key => $value) {
                                        if($array_data_politica['id_tarea_politica'] != $value['id_tarea_politica']){
											// $nombre = '('.$value['id_tarea_teorica'].') '.$value['accion'].' '.(($value['parte'])?$value['parte']:$value['complemento']);
											$nombre = '('.$value['id_tarea_teorica'].') '.$value['complemento'];
                                            $array_tareas[$value['id_tarea_politica']] = $nombre;
										}
                                    }

                                    echo Html::label('tarea padre');
                                    echo Select2::widget([
                                        'name' => 'tarea_politica_padre_id',
                                        'id' => 'tarea_politica_padre_id',
                                        'data' => $array_tareas,
                                        'value' => isset($array_data_politica['tarea_politica_padre_id'])?$array_data_politica['tarea_politica_padre_id']:null,
                                        'options' => [
                                            'multiple' => false, 
                                            'placeholder' => 'Seleccione ...',
                                            'class' => ''
                                        ],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                            </div>
                            <div class="col-md-12 col-xs-12 clearfix"><br></div>

                            <div class="col-md-12 col-xs-12">
                                <?php
                                    $initial = [];
                                    if(isset($array_data_teorica['cargo'])){
                                        foreach ($array_data_teorica['cargo'] as $key => $value) {
                                            $initial[] = $value;
                                        }
                                    }

									$array_cargo_aux = [];
									foreach($initial AS $dataini){
										$array_cargo_aux[$dataini] = $array_cargo[$dataini];
									}

                                    echo Html::label('cargo');
                                    // echo Select2::widget([
                                        // 'name' => 'cargo',
                                        // 'id' => 'cargo',
										// 'maintainOrder' => true,
                                        // 'data' => $array_cargo_aux,
                                        // 'value' => isset($initial)?$initial:null,
                                        // 'options' => [
                                            // 'multiple' => true, 
                                            // 'placeholder' => 'Seleccione ...',
                                            // 'class' => 'requerido'
                                        // ],
                                        // 'pluginOptions' => [
                                            // 'allowClear' => true
                                        // ],
                                    // ]);

// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup =  repo.text;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

									// Register the formatting script
									$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

									echo Select2::widget([
										'name' => 'cargo',
										'id' => 'cargo',
										'data' => $array_cargo_aux,
										'value' => isset($initial)?$initial:null,
										'language' => 'es',
										'options' => [
											'multiple' => true, 
											'placeholder' => 'Seleccione ...',
											'class' => 'requerido'
										],
										'pluginOptions' => [
											'allowClear' => true,
											'minimumInputLength' => 3,
											'ajax' => [
												'url' => Yii::$app->request->baseUrl.'/index.php?r=tareateorica%2Fbusquedacargosajax',
												'dataType' => 'json',
												'delay' => 350,
												'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
												'processResults' => new JsExpression('function(data, params) {
													$("#cargo").focus();
													return {
														results: $.map(data, function (item) {
															return {
																id: item.id_cargo,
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
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-12 col-xs-12 clearfix"><br></div>

                            <div class="col-md-12 col-xs-12">
                                <?php
                                    $array = [];$initial = [];
                                    foreach ($array_herramienta as $key => $value) {
                                        $array[$key] = $value['nombre'];
                                    }

                                    if(isset($array_data_teorica['herramienta'])){
                                        foreach($array_data_teorica['herramienta'] as $key => $value) {
                                            $initial[] = $value;
                                        }
                                    }

                                    echo Html::label('herramientas');
                                    echo Select2::widget([
                                        'name' => 'herramientas',
                                        'id' => 'herramientas',
                                        'data' => $array,
                                        'value' => isset($initial)?$initial:null,
                                        'options' => [
                                            'multiple' => true, 
                                            'placeholder' => 'Seleccione ...'
                                        ],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                            </div>

                            <div class="col-md-12 col-xs-12 clearfix"><br></div>

							<div class="col-md-11 col-xs-12">
								<?=Html::label('plan de trabajo');?><br>
                                <?php
									$valor = null;
									foreach ($model->planTrabajoTareaTareaTeoricas as $key => $value) {
                                        if($value->attributes['activate'] == 1)
                                            $valor = $value->attributes['id_plan_trabajo_tarea'];
									}

									echo Select2::widget([
										'name' => 'lista_plan_trabajo',
										'id' => 'lista_plan_trabajo',
										'data' => $array_plan_trabajo_tarea,
										'value' => $valor,
										'options' => [
											'multiple' => false, 
											'placeholder' => 'Seleccione ...'
										],
										'pluginOptions' => [
											'allowClear' => true
										],
									]);
								?>
                            </div>

							<div class="col-md-1 col-xs-12"><br>
								<?php if(isset($array_data_teorica['archivo'])){?>
									<div class="col-md-1 col-xs-12">
										<span id="" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_data_teorica['archivo']?>')"></span>
									</div>
								<?php } ?>
							</div>

                            <!-- 
                            <div class="col-md-1 col-xs-6">
                                <?php 
									// echo Html::button('', ['id' => 'btn-plan_trabajo', 'class' => 'form-control glyphicon glyphicon-list-alt']) 
								?>
                            </div> 
                            -->

							<div class="col-md-12 col-xs-12 clearfix"><br/></div>
                            <div class="col-md-1 col-xs-5"><?=Html::label('Partes');?></div>
							
                            <div class="col-md-12 col-xs-12">
                                <div class="panel panel-default col-md-12">
									<div class="col-md-12 col-xs-12 clearfix"><br></div>
								
									<div class="col-md-7 col-xs-2"></div>

									<div class="col-md-5 col-xs-4 text-right">
										<?= Html::Button('Restaurar Partes por defecto', ['id' => 'partes_defecto',  'class' => 'btn btn-warning btn-xs', 'style' => 'min-height: 17px;']) ?>
										<?= Html::Button('Borrar seleccionadas', ['id' => 'borrar_parte',  'class' => 'btn btn-danger btn-xs', 'style' => 'min-height: 17px;']) ?>
									</div>

									<div class="col-md-12 col-xs-12 clearfix"></div>

									<div class="col-md-12 col-xs-12 table-responsive">
										<table id = "Tpartes" class="table table-bordered table-striped">
											<thead>
												<th><label>nombre</label></th>
												<th><label>referencia inteligente</label></th>
												<th><label>marca</label></th>
												<th><label>extensión</label></th>
												<th><label>descripción extensión</label></th>
												<th><label>modelo</label></th>
												<th><label>clase activo</label></th>
												<th width = "70px"><label>cantidad planeada</label></th>
												<th width = "10px"></th>
												<th width = "10px"><input type = 'checkbox' id = "CheckboxAllParte" style = ''></th>
											</thead>
											<tbody>
												<?php
													// echo "<pre>";print_r($array_partes_hijas);
													if($array_partes_hijas){
														$icono = '<span class="'.Yii::$app->params['iconos'][1]['parte'].'"></span>';
														foreach($array_partes_hijas as $key => $value) {
															?>
															<tr id ="Fila<?=$key?>" indice='<?=$value['indice']?>'>
																<td><label><?=trim($value['nombre'])?></label></td>
																<td><label><?=trim($value['referencia_inteligente'])?></label></td>
																<td><label><?=trim($value['marca'])?></label></td>
																<td><label><?=trim($value['extension'])?></label></td>
																<td><label><?=trim($value['descripcion_extension'])?></label></td>
																<td><label><?=trim($value['modelo'])?></label></td>
																<td><label><?=trim($value['claseActivo'])?></label></td>
																<td>
																	<div class = "row">
																		<div class = "col-md-11">
																			<?=Html::textInput('cantidad_parte'.$key, $value['cantidad'], ['id' => 'cantidad_parte'.$key, 'class' => "form-control validacion_field requerido text-center"]);?>
																			<span class="glyphicon glyphicon-asterisk text-danger" style = "position: absolute; left: 70px; top: 10px;"></span>
																		</div>
																	</div>
																</td>
																<td class = "text-center">
																	<span id = "P-<?=$key?>" class="glyphicon glyphicon-remove text-danger" data-toggle="tooltip" data-placement="left" data-html="true" title="ELIMINAR PARTE" onclick = "BorrarParte('<?=$key?>')"></span>
																</td>
																<td class = "text-center">
																	<input type = 'checkbox' id = "CheckboxParte-<?=$key?>" class = "CheckboxParte" style = "">
																</td>
															</tr>
															<?php
														}
													}
												?>
											</tbody>
										</table>
									</div>

									<div class="col-md-12 col-xs-12 clearfix"><br></div>

									<div id="divPartes" class="col-md-10 col-xs-12">
										<?php
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		array_parte_aux = [];
		array_parte_aux['identificador'] = repo.id;
		array_parte_aux['indice'] = repo.indice;
		array_parte_aux['nombre'] = repo.text;
		array_parte_aux['referencia_inteligente'] = repo.referencia_inteligente;
		array_parte_aux['marca'] = repo.marca;
		array_parte_aux['extension'] = repo.extension;
		array_parte_aux['descripcion_extension'] = repo.descripcion_extension;
		array_parte_aux['modelo'] = repo.modelo;
		array_parte_aux['claseActivo'] = repo.claseActivo;
		array_parte[repo.id] = array_parte_aux;

		var markup = '<span style="color:#00000F"><b><em>Nombre : </em></b></span>' + repo.text;
		markup+= '&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#00000F"><b><em>Referencia inteligente : </em></b></span>'+repo.referencia_inteligente;
		markup+= '<br/><span style="color:#00000F"><b><em>Marca : </em></b></span>'+(repo.marca?repo.marca:'');
		markup+= '&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#00000F"><b><em>Extensión : </em></b></span>'+(repo.extension?repo.extension:'');
		markup+= '&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#00000F"><b><em>Descripción extensión : </em></b></span>'+(repo.descripcion_extension?repo.descripcion_extension:'');
		markup+= '<br/><span style="color:#00000F"><b><em>Modelo : </em></b></span>'+(repo.modelo?repo.modelo:'');
		markup+= '&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#00000F"><b><em>Clase activo : </em></b></span>'+(repo.claseActivo?repo.claseActivo:'');

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};

	var formatSelection = function (repo) {
		if(repo.indice){
			var markup = '<span style="color:#00000F"><b><em>Nombre : </em></b></span>' + repo.text;
			markup+= '&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#00000F"><b><em>Referencia inteligente : </em></b></span>'+repo.referencia_inteligente;
			markup+= '&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#00000F"><b><em>Extensión : </em></b></span>'+(repo.extension?repo.extension:'');
			markup+= '&nbsp;&nbsp;&nbsp;&nbsp;<span style="color:#00000F"><b><em>Descripción extensión : </em></b></span>'+(repo.descripcion_extension?repo.descripcion_extension:'');
			return markup;
		}else{
			return $('#lista_partes')[0].innerText;
		}
	}
JS;

										// Register the formatting script
										$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

                                        echo Select2::widget([
                                            'name' => 'lista_partes',
                                            'id' => 'lista_partes',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione parte (realice busqueda por nombre, referencia inteligente o extensión) ...',
                                                'class' => '',
                                                'data-id' => 'Complemento',
                                            ],
                                            'pluginOptions' => [
												'allowClear' => true,
												'minimumInputLength' => 3,
												'ajax' => [
													'url' => Yii::$app->request->baseUrl.'/index.php?r=tareateorica%2Finformaciongeneralpartes',
													'dataType' => 'json',
													'delay' => 350,
													'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
													'processResults' => new JsExpression('function(data, params) {
														$("#lista_partes").focus();
														return {
															results: $.map(data, function (item) {
																// console.log(item);
																return {
																	id: item.identificador,
																	text: item.nombre,
																	indice: item.indice,
																	referencia_inteligente: item.referencia_inteligente,
																	marca: item.marca,
																	extension: item.extension,
																	descripcion_extension: item.descripcion_extension,
																	modelo: item.modelo,
																	claseActivo: item.claseActivo,
																}
															})
														};
													}'),
													'cache' => true,
												],
												'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
												'templateResult' => new JsExpression('formatRepo'),
												'templateSelection' => new JsExpression('formatSelection'),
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
									
									<div class="col-md-2 col-xs-12 text-left">
										<?= Html::Button('Agregar parte', ['id' => 'agregar_parte',  'class' => 'btn btn-success btn-xs', 'style' => 'min-height: 20px;']) ?>
									</div>

									<div class="col-md-12 col-xs-12 clearfix"><br></div>

								</div>
							</div>

							<div class="col-md-12 col-xs-12 clearfix"></div>

                            <div class = "col-md-4 col-xs-12">
								<?php
									echo $form->field($model, 'activate')->widget(Select2::classname(), [
										'data' => Yii::$app->params['estado_registro'],
										'language' => 'es',
										'options' => ['placeholder' => 'Seleccione estado ...', 'class' => 'requerido'],
										'pluginOptions' => [
											'allowClear' => true
										],
									]);
								?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-12 col-xs-12 clearfix"><hr/></div>

                            <div class="form-group col-md-12 col-xs-12 text-right">
                                <?= Html::submitButton('Guardar', ['id' => 'guardar',  'class' => 'btn btn-primary']) ?>
                            </div>

                            <?php
                                //Modal para clasificación técnica de la tareas
                                Modal::begin([
                                    'header'=>'<label><h4></h4></label>',
                                    'footer'=>'
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>             
                                        <button type="button" class="btn btn-primary" data-dismiss="modal" id="agregarPolitica">Aceptar</button>             
                                    ',
                                    'id'=>'politica',
                                    'size'=>'modal-lg',
                                    'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
                                ]);
                                    ?>
										<div class="row" style="width: 100%">
											<div class="col-md-2 col-xs-12">
												<label>política manto</label>
											</div>
											<div class="col-md-10 col-xs-12">
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<?php
													echo Select2::widget([
														'id' => 'politica_clasificacion',
														'name' => 'politica_clasificacion',
														'data' => $array_politica,
														'value' => isset($array_data_politica['id_politica'])?$array_data_politica['id_politica']:null,
														'options' => [
															'multiple' => false, 
															'placeholder' => 'Seleccione ...',
															'class' => 'requerido-politica'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
														'pluginEvents' => [
														   "select2:select" => "function(e) {
															}",
															"select2:unselect" => "function(e) {
															}",
															"select2:opening" => "function(e){
																$('#politica').removeAttr('tabindex', '-1');
															}",
															"select2:close" => "function(e){
																$('#politica').attr('tabindex', '-1');
															}",
														]
													]);
												?>
											</div>

											<div class="col-md-12 col-xs-12 div_frecuencia"></div>

											<div class="col-md-2 col-xs-12 div_tipo_politica"><label>tipo política</label></div>
											<div class="col-md-10 col-xs-12 div_tipo_politica">
												<?php
													echo Select2::widget([
														'name' => 'tipo_politica',
														'id' => 'tipo_politica',
														'data' => $array_tipo_politica[$array_data_politica['id_politica']],
														'value' => isset($array_data_politica['id_tipo_politica'])?$array_data_politica['id_tipo_politica']:null,
														'options' => [
															'multiple' => false, 
															'placeholder' => 'Seleccione ...',
															'class' => ''
														],
														'pluginOptions' => [
															'allowClear' => true
														],
														'pluginEvents' => [
														   "select2:select" => "function(e) {
															}",
															"select2:unselect" => "function(e) {
															}",
															"select2:opening" => "function(e){
																$('#politica').removeAttr('tabindex', '-1');
															}",
															"select2:close" => "function(e){
																$('#politica').attr('tabindex', '-1');
															}",
														]
													]);
												?> 
											</div>

											<div class="col-md-12 col-xs-12 div_frecuencia"></div>
											<div class="col-md-2 col-xs-12 div_frecuencia"><label>frecuencia</label></div>
											<div class="col-md-10 col-xs-12 div_frecuencia">
												<img src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando" alt="Loading..." />									
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<?php
													echo Select2::widget([
														'name' => 'frecuencia',
														'id' => 'frecuencia',
														'options' => [
															'multiple' => false, 
															'placeholder' => 'Seleccione ...',
															'class' => 'requerido-politica'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
														'pluginEvents' => [
														   "select2:select" => "function(e) {
															}",
															"select2:unselect" => "function(e) {
															}",
															"select2:opening" => "function(e){
																$('#politica').removeAttr('tabindex', '-1');
															}",
															"select2:close" => "function(e){
																$('#politica').attr('tabindex', '-1');
															}",
														]
													]);
												?> 
											</div>

											<div class="col-md-12 col-xs-12 div_frecuencia_min"></div>
											<div class="col-md-2 col-xs-12 div_frecuencia_min"><label>frecuencia mín.</label></div>
											<div class="col-md-10 col-xs-12 div_frecuencia_min">
												<img src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando" alt="Loading..." />		
												<?php
													echo Select2::widget([
														'name' => 'frecuencia_min',
														'id' => 'frecuencia_min',
														'options' => [
															'multiple' => false, 
															'placeholder' => 'Seleccione ...',
															'class' => ''
														],
														'pluginOptions' => [
															'allowClear' => true
														],
														'pluginEvents' => [
														   "select2:select" => "function(e) {
															}",
															"select2:unselect" => "function(e) {
															}",
															"select2:opening" => "function(e){
																$('#politica').removeAttr('tabindex', '-1');
															}",
															"select2:close" => "function(e){
																$('#politica').attr('tabindex', '-1');
															}",
														]
													]);
												?> 
											</div>

											<div class="col-md-12 col-xs-12 div_frecuencia_max"></div>
											<div class="col-md-2 col-xs-12 div_frecuencia_max"><label>frecuencia máx.</label></div>
											<div class="col-md-10 col-xs-12 div_frecuencia_max">
												<img src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando" alt="Loading..." />		
												<?php
													echo Select2::widget([
														'name' => 'frecuencia_max',
														'id' => 'frecuencia_max',
														'options' => [
															'multiple' => false, 
															'placeholder' => 'Seleccione ...',
															'class' => ''
														],
														'pluginOptions' => [
															'allowClear' => true
														],
														'pluginEvents' => [
														   "select2:select" => "function(e) {
															}",
															"select2:unselect" => "function(e) {
															}",
															"select2:opening" => "function(e){
																$('#politica').removeAttr('tabindex', '-1');
															}",
															"select2:close" => "function(e){
																$('#politica').attr('tabindex', '-1');
															}",
														]
													]);
												?> 
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-2 col-xs-12 div_frecuencia_esp"><label>frecuencia esperada.</label></div>
											<div class="col-md-10 col-xs-12 div_frecuencia_esp">
												<img src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando" alt="Loading..." />		
												<?php
													echo Select2::widget([
														'name' => 'frecuencia_esp',
														'id' => 'frecuencia_esp',
														'options' => [
															'multiple' => false, 
															'placeholder' => 'Seleccione ...',
															'class' => ''
														],
														'pluginOptions' => [
															'allowClear' => true
														],
														'pluginEvents' => [
														   "select2:select" => "function(e) {
															}",
															"select2:unselect" => "function(e) {
															}",
															"select2:opening" => "function(e){
																$('#politica').removeAttr('tabindex', '-1');
															}",
															"select2:close" => "function(e){
																$('#politica').attr('tabindex', '-1');
															}",
														]
													]);
												?> 
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>

											<div class="col-md-2 col-xs-12 div_soportefrecuencia"><label>soporte frec.</label></div>
											<div class="col-md-9 col-xs-12 div_soportefrecuencia">
												<?php
													// Control display of widget elements
													echo FileInput::widget([
														'name' => 'soportefrecuencia',
														// 'id' => 'soportefrecuencia',
														'options'=>[
															'enctype' => 'multipart/form-data',
															'multiple'=>false,
														],
														'language' => 'es',
														'pluginOptions' => [
															'maxFileSize'=> Yii::$app->params['maxFileSize'],
															'previewClass' => "bg-warning",
															'showPreview' => false,
															'showCaption' => true,
															'showRemove' => true,
															'showUpload' => false,
															'browseClass' => 'btn btn-primary btn-block',
															'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
															'browseLabel' =>  'Examinar',
															'initialPreviewAsData'=> true,
															// // 'allowedFileTypes' => ["imagen"],
															'allowedFileExtensions' => ["jpg", "png","jpeg","pdf"],
														]
													]);
												?>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
											<?php if(isset($array_data_politica['archivo'])){?>
												<div class="col-md-1 col-xs-12 div_soportefrecuencia">
													<span id="" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_data_politica['archivo']?>')"></span>
												</div>
											<?php }?>

											<div class="col-md-12 col-xs-12 div_variable_ctrl"></div>
											<div class="col-md-12 col-xs-12 div_variable_ctrl"></div>

											<div class="col-md-2 col-xs-12 div_variable_ctrl"><label>variable ctrl</label></div>
											<div class="col-md-10 col-xs-12 div_variable_ctrl">
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<?php
													echo Select2::widget([
														'name' => 'variable_ctrl',
														'id' => 'variable_ctrl',
														'data' => $array_variable_control,
														'value' => isset($array_data_politica['id_variable_control'])?$array_data_politica['id_variable_control']:null,
														'options' => [
															'multiple' => false, 
															'placeholder' => 'Seleccione ...',
															'class' => 'requerido-politica'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
														'pluginEvents' => [
														   "select2:select" => "function(e) {
															}",
															"select2:unselect" => "function(e) {
															}",
															"select2:opening" => "function(e){
																$('#politica').removeAttr('tabindex', '-1');
															}",
															"select2:close" => "function(e){
																$('#politica').attr('tabindex', '-1');
															}",
														]
													]);
												?> 
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-12 col-xs-12 clearfix"></div>

											<div class="col-md-2 col-xs-12"><label>nro ejecuciones</label></div>
											<div class="col-md-3 col-xs-12">
												<input type="text" id="nro_ejecuciones" name="nro_ejecuciones" class="form-control requerido-politica" value="<?=isset($array_data_politica['ejecuciones'])?$array_data_politica['ejecuciones']:null?>">
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-12 col-xs-12 clearfix"></div>

											<div class="col-md-2 col-xs-12"><label>síntoma</label></div>
											<div class="col-md-10 col-xs-12">
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<?php
													$initial = [];
													if(isset($array_data_politica['sintoma'])){
														foreach ($array_data_politica['sintoma'] as $key => $value) {
															$initial[] = $value;
														}
													}

													echo Select2::widget([
														'name' => 'sintoma',
														'id' => 'sintoma',
														'data' => $array_sintoma,
														'value' => isset($initial)?$initial:null,
														'options' => [
															'multiple' => true, 
															'placeholder' => 'Seleccione ...',
															'class' => 'requerido-politica'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
													]);
												?>
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-12 col-xs-12 clearfix"></div>

											<div class="col-md-2 col-xs-12"><label>causa inmediata</label></div>
											<div class="col-md-10 col-xs-12">
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<?php
													$initial = [];
													if(isset($array_data_politica['caus_inme'])){
														foreach ($array_data_politica['caus_inme'] as $key => $value) {
															$initial[] = $value;
														}
													}

													echo Select2::widget([
														'name' => 'causa_inmed',
														'id' => 'causa_inmed',
														'data' => $array_causa_inmediata,
														'value' => isset($initial)?$initial:null,
														'options' => [
															'multiple' => true, 
															'placeholder' => 'Seleccione ...',
															'class' => 'requerido-politica'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
													]);
												?>
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-12 col-xs-12 clearfix"></div>

											<div class="col-md-2 col-xs-12"><label>causa básica</label></div>
											<div class="col-md-10 col-xs-12">
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<?php
													$initial = [];
													if(isset($array_data_politica['caus_basi'])){
														foreach ($array_data_politica['caus_basi'] as $key => $value) {
															$initial[] = $value;
														}
													}

													echo Select2::widget([
														'name' => 'causa_basica',
														'id' => 'causa_basica',
														'data' => $array_causa_basica,
														'value' => isset($initial)?$initial:null,
														'options' => [
															'multiple' => true, 
															'placeholder' => 'Seleccione ...',
															'class' => 'requerido-politica'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
													]);
												?>
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-12 col-xs-12 clearfix"></div>

											<div class="col-md-2 col-xs-12"><label>zona máquina</label></div>
											<div class="col-md-10 col-xs-12">
												<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<?php
													$initial = [];
													if(isset($array_data_politica['zona_maqu'])){
														foreach ($array_data_politica['zona_maqu'] as $key => $value) {
															$initial[] = $value;
														}
													}

													echo Select2::widget([
														'name' => 'zona_maq',
														'id' => 'zona_maq',
														'data' => $array_zona_maquina,
														'value' => isset($initial)?$initial:null,
														'options' => [
															'multiple' => true, 
															'placeholder' => 'Seleccione ...',
															'class' => 'requerido-politica'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
													]);
												?>
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-12 col-xs-12 clearfix"></div>

											<div class="col-md-2 col-xs-12"><label>permiso trabajo</label></div>
											<div class="col-md-10 col-xs-12">
												<?php
													$initial = [];
													if(isset($array_data_politica['perm_trab'])){
														foreach ($array_data_politica['perm_trab'] as $key => $value) {
															$initial[] = $value;
														}
													}

													echo Select2::widget([
														'name' => 'permiso_trab',
														'id' => 'permiso_trab',
														'data' => $array_permiso_trabajo,
														'value' => isset($initial)?$initial:null,
														'options' => [
															'multiple' => true, 
															'placeholder' => 'Seleccione ...'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
													]);
												?>
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-12 col-xs-12 clearfix"></div>

											<div class="col-md-2 col-xs-12 div_herra_metrolog"><label>MONITOREO DE LA CONDICIÓN</label></div>
											<div class="col-md-10 col-xs-12 div_herra_metrolog">
												<?php
													$array = [];

													$initial = [];
													if(isset($array_data_politica['herr_metr'])){
														foreach ($array_data_politica['herr_metr'] as $key => $value) {
															$initial[] = $value;
														}
													}

													echo Select2::widget([
														'name' => 'herra_metrolog',
														'id' => 'herra_metrolog',
														'data' => $array_monitoreocondicion,
														'value' => isset($initial)?$initial:null,
														'options' => [
															'multiple' => true, 
															'placeholder' => 'Seleccione ...'
														],
														'pluginOptions' => [
															'allowClear' => true
														],
													]);
												?>
											</div>
										</div>

										<div class="row">
											<div class="col-lg-12 col-md-12 col-xs-12">	
												<div id = "errorpolitica" class="alert alert-danger hide" role="alert"></div>
											</div>
										</div>
									<?php
                                Modal::end();
                            ?>

							<input type="hidden" id="tarea_teorica" name="tarea_teorica">
							<input type="hidden" id = "parte" name = "parte"/>
                            <?php ActiveForm::end(); ?>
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

    //Modal para plan de trabajo
    Modal::begin([
        'header'=>'<label><h4></h4></label>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            <button type="button" class="guardarCierre btn btn-primary" onclick="">Aceptar</button>               
        ',
        'id'=>'plan_trabajo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
			<br>
			<div id = "errorplan_trabajo" class="alert alert-danger hide" role="alert"></div>
        <?php
    Modal::end();

    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4>VER DOCUMENTO</h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center" style="min-height:400px;">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-editable-select@2.2.5/dist/jquery-editable-select.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery-editable-select@2.2.5/dist/jquery-editable-select.min.js"></script>
<script type="text/javascript">
	var array_parte = [];
	var array_partes_hijas_defecto = <?php echo json_encode($array_partes_hijas_defecto, JSON_FORCE_OBJECT)?>;
	var array_data_politica = <?php echo json_encode($array_data_politica, JSON_FORCE_OBJECT)?>;
	var array_tipo_politica = <?php echo json_encode($array_tipo_politica, JSON_FORCE_OBJECT)?>;
    var titulo_msj = '<label>caracterización tareas</label>';
    $(function() {
		ConsultaFrecuencias();

		// $('#tareateorica-agrupacion_tarea').editableSelect().on('select.editable-select', function (e, li) {});
		OcultarCamposPolitica($('#politica_clasificacion'));

        $('#btn-clasificacion').click(function (e) {
            OcultarCamposPolitica($('#politica_clasificacion'));
            $("#politica .modal-header h4").html('<label>clasificación técnica <b><em>"<?=$model->accion->nombre." ".($model->id_parte?$model->parte->nombre:$model->complemento0->nombre)?>"</em></b></label>');
            $("#politica").modal('show');
        });

        // $('#btn-plan_trabajo').click(function (e) {
        //     $("#plan_trabajo .modal-header h4").html('plan trabajo <b><?=$model->accion->nombre." ".$model->parte->nombre?></b>');
        //     $("#plan_trabajo").modal('show');
        //     // $('#errorpolitica').html('<b>Error!</b> Seleccione la fecha de inicio');
        // });

        $("#politica_clasificacion").change(function() {
			cargarTiposPoliticasAsociadas($(this));
            OcultarCamposPolitica($(this));
			validarCondicionesExistentes();
        });

        // validar datos modal clasificación tarea
        $('#agregarPolitica').on('click', function () {
            $('#errorpolitica').addClass('hide');
            var patronNumero = /^[0-9]+$/;;
            if(!patronNumero.test($("#nro_ejecuciones").val())){
                $('#errorpolitica').html('<label><b>Error!</b> Número ejecuciones no válido</label>');
                $('#errorpolitica').removeClass('hide');
                $("#nro_ejecuciones").css('border-color','#a94442');
                return false;
            }
        });

		// Agregar una parte por parte de usuario
        $('#agregar_parte').on('click', function () {
			data = [];
			if(!$('#lista_partes').val()){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione la parte que desea agregar.</label>';
				lanzaRespuesta(titulo_msj, data);
				$('#lista_partes').val('').trigger('change');
				return false;
			}

            if(validarPartes() == 'N'){
				data['success'] = 0;
				data['msg'] = '<label>La parte ya esta asignada o la cantidad planeada de partes no es válida.</label>';
				lanzaRespuesta(titulo_msj, data);
				$('#lista_partes').val('').trigger('change');
				return false;
			}

			// console.log('array_parte', array_parte);
			// console.log('array_parte', array_parte[$("#lista_partes").val()]);
			var cadena = "<tr id='Fila"+($("#lista_partes").val())+"' indice='"+array_parte[$("#lista_partes").val()].indice+"'>";
			cadena+= "<td><label>"+(array_parte[$("#lista_partes").val()].nombre)+"</label></td>";
			cadena+= "<td><label>"+(array_parte[$("#lista_partes").val()].referencia_inteligente)+"</label></td>";
			cadena+= "<td><label>"+(array_parte[$("#lista_partes").val()].marca?array_parte[$("#lista_partes").val()].marca:'')+"</label></td>";
			cadena+= "<td><label>"+(array_parte[$("#lista_partes").val()].extension?array_parte[$("#lista_partes").val()].extension:'')+"</label></td>";
			cadena+= "<td><label>"+(array_parte[$("#lista_partes").val()].descripcion_extension?array_parte[$("#lista_partes").val()].descripcion_extension:'')+"</label></td>";
			cadena+= "<td><label>"+(array_parte[$("#lista_partes").val()].modelo?array_parte[$("#lista_partes").val()].modelo:'')+"</label></td>";
			cadena+= "<td><label>"+(array_parte[$("#lista_partes").val()].claseActivo?array_parte[$("#lista_partes").val()].claseActivo:'')+"</label></td>";
			cadena+= "<td><div class = 'row'><div class = 'col-md-11'><input type = 'text' name = 'cantidad_parte"+($("#lista_partes").val())+"' id = 'cantidad_parte"+($("#lista_partes").val())+"' class = 'form-control validacion_field requerido text-center'><span class='glyphicon glyphicon-asterisk text-danger' style = 'position: absolute; left: 70px; top: 10px;'></span></div></div></td>";
			cadena+= "<td class = 'text-center'><span id = 'P-"+$("#lista_partes").val()+"' class='glyphicon glyphicon-remove text-danger' data-toggle='tooltip' data-placement='bottom' data-html='true' title='ELIMINAR PARTE' onclick = 'BorrarParte("+'"'+$("#lista_partes").val()+'"'+")'></span></td>";
			cadena+= "<td class = 'text-center'><input type = 'checkbox' id = 'CheckboxParte-"+$("#lista_partes").val()+"' class = 'CheckboxParte' style = ''></td>";
			cadena+= "</tr>";
			$('#Tpartes').append(cadena);
			$('#lista_partes').val('').trigger('change');
			$('#lista_partes').get(0).focus();
		});

		// Agregar las parte por defectos
        $('#partes_defecto').on('click', function () {
			// console.log('array_partes_hijas_defecto', array_partes_hijas_defecto)
			$('#Tpartes tbody tr').remove();
			$.each(array_partes_hijas_defecto, function(key, value) {
				var cadena = "<tr id='Fila"+key+"' indice='"+value.indice+"'>";
				cadena+= "<td><label>"+value.nombre+"</label></td>";
				cadena+= "<td><label>"+value.referencia_inteligente+"</label></td>";
				cadena+= "<td><label>"+value.marca+"</label></td>";
				cadena+= "<td><label>"+value.extension+"</label></td>";
				cadena+= "<td><label>"+value.descripcion_extension+"</label></td>";
				cadena+= "<td><label>"+value.modelo+"</label></td>";
				cadena+= "<td><label>"+value.claseActivo+"</label></td>";
				cadena+= "<td><div class = 'row'><div class = 'col-md-11'><input type = 'text' name = 'cantidad_parte"+key+"' id = 'cantidad_parte"+key+"' value='"+value.cantidad+"' class = 'form-control validacion_field requerido text-center'><span class='glyphicon glyphicon-asterisk text-danger' style = 'position: absolute; left: 70px; top: 10px;'></span></div></div></td>";
				cadena+= "<td class = 'text-center'><span id = 'P-"+key+"' class='glyphicon glyphicon-remove text-danger' data-toggle='tooltip' data-placement='bottom' data-html='true' title='ELIMINAR PARTE' onclick = 'BorrarParte("+key+")'></span></td>";
				cadena+= "<td class = 'text-center'><input type = 'checkbox' id = 'CheckboxParte-"+key+"' class = 'CheckboxParte' style = ''></td>";
				cadena+= "</tr>";
				$('#Tpartes').append(cadena);
			});
		});

		// Eliminar las parte seleccionadas por el usuario
        $('#borrar_parte').on('click', function () {
			lanzaConfirmacion('<label>Eliminación Partes</label>','<label>¿Realmente desea eliminar las partes seleccionadas?</label>', 'eliminar_all_partes()');
		});

		$('#CheckboxAllParte').change(function (e) {
			$(".CheckboxParte").prop('checked', $(this).prop("checked"));
		});

		//".CheckboxParte" change 
		$('.CheckboxParte').change(function(){
			//uncheck "select all", if one of the listed checkbox item is unchecked
			if(false == $(this).prop("checked")){ //if this item is unchecked
				$("#CheckboxAllParte").prop('checked', false); //change "select all" checked status to false
			}
			//check "select all" if all checkbox items are checked
			if ($('.CheckboxParte:checked').length == $('.CheckboxParte').length ){
				$("#CheckboxAllParte").prop('checked', true);
			}
		});

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->id_tipo_tarea?>'){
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
        $("#guardar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
                // $(".datepicker").datepicker("hide");
            });
            $(this).focus();
        });

        $('#guardar').on('click', function () {
            data = [];
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');

            // Capturar las asignaciones a caracterizar
            var valido = 'S';array_tarea_teorica = [];
            $(".asignaciones").each(function() {
				if(this.checked){
					array_tarea_teorica[array_tarea_teorica.length] = this.id.replace('tarea_teorica','');
				}
            });
			
            if(!array_tarea_teorica.length){
                data['success'] = 0;
                data['msg'] = '<label>Maque las asignaciones que desea caracterizar</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }
			$('#tarea_teorica').val(array_tarea_teorica);
			
            // Se valida informacion basica en la caracterización
            var valido = 'S';
            $(".requerido").each(function() {
                if(!this.value){
                    valido = 'N';
                    $(this).css('border-color','#a94442');
                }
            });

            if(valido == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Complete todos los datos obligatorios</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }

			// Se valida tiempo ejecucion
			if (!isValidTimeFormat($('#tareateorica-tiempo_ejecucion').val())) {
				data['success'] = 0;
				data['msg'] = '<label>Tiempo de ejecución no es válido</label>';
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			// Se valida tiempo desplazamiento
			if (!isValidTimeFormat($('#tareateorica-tiempo_desplazamiento').val())) {
				data['success'] = 0;
				data['msg'] = '<label>Tiempo desplazamiento no es válido</label>';
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

            // Se valida informacion politica en la caracterización
            if($('#tareateorica-id_clasificacion').val()){
                var valido = 'S';
                $(".requerido-politica").each(function() {
                    if(!this.value){
                        valido = 'N';
                        $(this).css('border-color','#a94442');

                        // si hay campos no visibles. No validarlos
                        var obj = $('.div_'+this.id);
                        if (obj.length && obj[1].style.display == 'none') {
                            // console.log('validar');
                            valido = 'S';
                        }
                    }
                });
         
                if(valido == 'N'){
                    data['success'] = 0;
                    data['msg'] = '<label>complete todos los datos obligatorios en la politica de mantenimiento</label>';
                    event.preventDefault();
                    $btn.button('reset');
                    $('#loading').addClass('hide');
                    lanzaRespuesta(titulo_msj, data);return false;
                }
            }

			// Valida partes que no este duplicadas o asignadas dos veces
			data = [];
            if(validarPartes() == 'N'){
				data['success'] = 0;
				data['msg'] = '<label>La parte ya esta asignada o la cantidad planeada de partes no es válida.</label>';
				lanzaRespuesta(titulo_msj, data);
				$('#lista_partes').val('').trigger('change');
				$('#loading').addClass('hide');
				$btn.button('reset');
				return false;
			}

			//Recorrer partes para guardar
			var var_partes = '';
			$('#parte').val('');
			$('table#Tpartes').find("tr").each(function() {
				if(this.id.replace('Fila',''))
					var_partes+= this.id.replace('Fila','')+'=>'+$('#cantidad_parte'+this.id.replace('Fila','')).val()+','+$(this).attr('indice')+';';
			});
			$('#parte').val(var_partes);

			// validar si la tarea tiene hijas par inactivar
			var inactivar = 1;
			if($('#tareateorica-activate').val() == 0){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tareateorica%2Fverificarhijos'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {'id_tarea': <?=$model->id_tarea_teorica?>},
					success: function (data) {
						if(data.success == 0){
							event.preventDefault();
							$btn.button('reset');
							$('#loading').addClass('hide');
							lanzaRespuesta(titulo_msj, data);return false;
						}
					}
				});
			}else{
				$('#loading').removeClass('hide');
			}

			// Si se elige politica diferente de correctiva se elimina los datos que se haya elegido para esta politica (correctiva)
			if($('#politica_clasificacion').val() == 1 || $('#politica_clasificacion').val() == 2){
				$('#variable_ctrl').val('').trigger('change');
			}
			// else{
				// $('#tipo_politica').val('').trigger('change');
			// }

			validarCondicionesExistentes(event, $btn);

// alert($('#parte').val())
// event.preventDefault();
// $btn.button('reset');
// $('#loading').addClass('hide');
// return false;
        });

		setTimeout(function() { $('#tareateorica-tiempo_ejecucion').focus() }, 1000);
	});

	// Se agrega para corregir el error en la falla de los filtros de los select2
	$("#politica").on("shown.bs.modal", function () {
		setTimeout(function () {
			console.log('---->>>');
			$('#politica select').select2({
				dropdownParent: $('#politica'), // Esto asegura que el dropdown se renderice dentro del modal
				// dropdownParent: $('.modal-body').closest('div'),   // Ajusta al contenedor correcto
				placeholder: "Seleccione ...",
				theme: "krajee",
				width: '100%',
				language: 'es',
				allowClear: true,
			}).on("select2:select", function(e) {
			}).on("select2:unselect", function(e) {
			}).on("select2:opening", function(e) {
				console.log('opening')
				$('#politica').removeAttr('tabindex', '-1');
			}).on('select2:open', function() {console.log('open')
				$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
			})
			.next('.select2-container').addClass('select2-container--small')
			; // Agrega la clase personalizada
		 }, 1); // Se da un pequeño retraso para asegurarse de que los elementos existen en el DOM
	});

	function ConsultaFrecuencias(){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tareateorica%2Fconsultafrecuencias'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			success: function (data) {
				$.each(JSON.parse(data), function (i,v) {
					$("#frecuencia").append(new Option(v, i));
					$("#frecuencia_min").append(new Option(v, i));
					$("#frecuencia_max").append(new Option(v, i));
					$("#frecuencia_esp").append(new Option(v, i));
				});

				// console.log('array_data_politica ',array_data_politica);

				$("#frecuencia").val(array_data_politica['frecuencia']).trigger('change');
				$("#frecuencia_min").val(array_data_politica['frecuencia_min']).trigger('change');
				$("#frecuencia_max").val(array_data_politica['frecuencia_max']).trigger('change');
				$("#frecuencia_esp").val(array_data_politica['frecuencia_esp']).trigger('change');
				$('.iconoCargando').remove();
			}
		});
	}

    function OcultarCamposPolitica(obj){
        $(".div_soportefrecuencia").hide();
        // $(".div_tipo_politica").hide();
        $(".div_frecuencia").hide();
        $(".div_frecuencia_min").hide();
        $(".div_frecuencia_max").hide();
        $(".div_frecuencia_esp").hide();
        $(".div_herra_metrolog").hide();
        $(".div_variable_ctrl").hide();

        // PREVENTIVO-FRECUENCIA VARIABLE
        if(obj['0'].value == 1){
            $(".div_soportefrecuencia").show();
            // $(".div_tipo_politica").show();
            $(".div_frecuencia").show();
            $(".div_frecuencia_min").show();
            $(".div_frecuencia_max").show();
            $(".div_frecuencia_esp").show();
            $(".div_herra_metrolog").show();
        }

        if(obj['0'].value == 2){
            $(".div_soportefrecuencia").show();
            $(".div_frecuencia").show();
            $(".div_frecuencia_min").show();
            $(".div_frecuencia_max").show();
            $(".div_frecuencia_esp").show();
			// $(".div_tipo_politica").show();
        }
		
		if(obj['0'].value == 3){
			$(".div_variable_ctrl").show();
		}
    }

	function cargarTiposPoliticasAsociadas(obj){
		$('#tipo_politica').find('option').remove().end();

		if(array_tipo_politica[obj.val()]){
			$.each(array_tipo_politica[obj.val()], function (i,v) {
				$("#tipo_politica").append(new Option(v, i));
			});
		}
		$("#tipo_politica").val('').trigger('change');
	}

	/**
	** Validar que para el cambio de politica correctivo debe no estar en un plan de mantenimiento
	**/
	function validarCondicionesExistentes(event, $btn){
		$('#errorpolitica').addClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tareateorica%2Fverificarplanmanto'?>',
			type: 'post',
			async: false, 
			dataType: "json",		
			data: {'id_tarea_teorica': <?=$model->id_tarea_teorica?>, 'id_tarea_politica': <?=$array_data_politica['id_tarea_politica']?>, 'id_politica' : $('#politica_clasificacion').val()},
			success: function (data) {
				if(data.success == 0){
					if($btn){
						$('#loading').addClass('hide');
						lanzaRespuesta(titulo_msj, data);
						$btn.button('reset');
						event.preventDefault();
						// return false;
					}else{
						$('#errorpolitica').removeClass('hide');
						$('#errorpolitica').html('<label><b>Error!</b> '+data['msg']+'</label>');
					}
				}
			}
		});
	}

    //recibe documento para mostrarlo
    function verdocumento(archivo){
        var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/tareas/'+archivo;
        $("#visor").error(function() {
           $("#visor").hide();
           $("#visor_pdf").show();
           $("#visor_pdf").attr("src",src);
        }).attr("src", src);
        $("#visor").show();
        $("#visor_pdf").hide();
        $("#visor_archivo").modal('show');
    }

	function BorrarParte(idparte){
		lanzaConfirmacion('<label>Eliminación Parte</label>','<label>¿Realmente desea eliminar ésta parte?</label>', 'eliminar_parte('+"'"+idparte+"'"+')');
	}

	function eliminar_parte(idparte){
		$('#Fila'+idparte).remove();
		$('#myModal').modal('hide');
	}

	function eliminar_all_partes(){
		$(".CheckboxParte").each(function (index) { 
		   if($(this).is(':checked')){
			   $('#Fila'+this.id.replace('CheckboxParte-','')).remove();
		   }
		});
		$('#CheckboxAllParte').prop("checked", false);
		$('#myModal').modal('hide');
	}

	function validarPartes(){
		var parte_seleccionada = $('#lista_partes').val().split('-')[1];
		var array_partes = [];valido = 'S';
		$('table#Tpartes').find("tr").each(function() {
			if(this.id.replace('Fila','')){
				array_partes[array_partes.length] = this.id.replace('Fila','');
				// if($.inArray(parte_seleccionada, array_partes)  != -1 /*|| $('#cantidad_parte'+this.id.replace('Fila','')).val() == 0*/){
				if($.inArray(parte_seleccionada, array_partes)  != -1 || !$('#cantidad_parte'+this.id.replace('Fila','')).val() || !$.isNumeric($('#cantidad_parte'+this.id.replace('Fila','')).val())){
					valido = 'N';
				}
			}
		});
		return valido;
	}

	function isValidTimeFormat(input) {
		// Expresión regular para validar el formato HH:mm
		const regex = /^(?:[01]\d|2[0-3]):[0-5]\d$/;
		return regex.test(input);
	}
</script>