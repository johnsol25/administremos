<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1 
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
use yii\helpers\Html;
use yii\widgets\ActiveForm;
// use kartik\widgets\FileInput;
use kartik\file\FileInput;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2;
use yii\widgets\MaskedInput;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\widgets\DateTimePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Activo */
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
// echo"<pre>";print_r($permisos);die;
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

	.error_dato_campo{
		position: absolute;
		top: 28px;
		left: 34px;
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

	#dataClonacion .asterisco_oblig {
		position: relative;
		right: -15px;
		top: -18px;
		float: right;
	}

	#ModalDescarga label {
		display: flex;
		align-items: center;
		gap: 8px; /* Espacio entre el input y el texto */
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

                    <?php
                        if(isset($permisos[2])){
                            echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Activo', ['create'], ['class' => 'btn btn-default']);
                        }
                    ?>
                    <?php
                        if(isset($permisos[3])){
                            echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id_activo' => $model->id_activo, 'codigo' => $model->codigo, 'placa' => $model->placa], ['class' => 'btn btn-default']);
                        }
                    ?>

                    <?php if(isset($permisos[8])){?>
                        <button type="button" onclick="Capturardatos()" class="btn btn-danger dropdown-toggle" title="Exportar"><i class="glyphicon glyphicon-tags"></i>  Duplicar</button>
                    <?php }?>

					<?=Html::button('<i class="glyphicon glyphicon-download"></i> Descargar hoja de vida', [
							'id' => 'masiva', 
							'type' => 'button', 
							'title' => '<label>Descargar hoja de vida</label>', 
							'class' => 'text-primary btn btn-xs btn-default',
							'onclick' => "abrirDescarga()",
							'data-placement' => 'top',
							'data-toggle' => 'tooltip',
							'data-html' => 'true',
						]);
					?>

                    <div class="clearfix"><br/></div>

                    <?php $form = ActiveForm::begin([
                        'options'=>['enctype'=>'multipart/form-data'] // important
                    ]); ?>
                        <ul class="nav nav-tabs" id="myTabs" role="tablist">
                            <li role="presentation" class="active"><a href="#home" id="home-tab" role="tab" data-toggle="tab" aria-controls="home" aria-expanded="true">Creación</a></li> 
                            <li role="presentation" class=""><a href="#profile" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile" aria-expanded="false">Caracterización</a></li>
                            <?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
								<li role="presentation" class=""><a href="#clasi" role="tab" id="clasi-tab" data-toggle="tab" aria-controls="clasi" aria-expanded="false">Atributos</a></li>
							<?php }?>
						</ul>

                        <div class="tab-content" id="myTabContent"> 
                            <div class="tab-pane fade active in" role="tabpanel" id="home" aria-labelledby="home-tab">
                                <div class="row clearfix"><br></div>

                                <div class="col-md-3 col-xs-12">
									<?php
                                        echo '<label>Consecutivo administremos</label>';
                                        echo '<label class="form-control">'.$model->id_activo.'</label>';
									?>
                                </div>

                                <div class="col-md-6 col-xs-12">
                                    <?php
                                    if(empty($model->id_parte)){
                                        echo $form->field($model, 'id_parte')->widget(Select2::classname(), [
                                                'data' => $array_parte,
                                                'language' => 'es',
												'size' => Select2::SMALL,
                                                'options' => ['class' => 'claseCreacion', 'placeholder' => 'Seleccione ...'],
                                                'pluginOptions' => [
                                                    'allowClear' => true,
                                                ],
                                                'pluginEvents' => [
                                                   "select2:select" => "function() {

                                                    }",
                                                   "select2:unselect" => "function() {
                                                        // console.log('select2-unselect');

                                                    }" 
                                                ]
                                            ]);
                                    }else{
										if(!$array_parte[$model->id_parte]){
											echo '<label class="error_dato_campo"><span class="label label-danger">Revise la '.$model->getAttributeLabel('id_parte').' puede estar inactiva</span></label>';
										}

                                        echo '<label>'.$model->getAttributeLabel('id_parte').'</label>';

                                        echo '<label class="form-control">'.strtoupper($array_parte[$model->id_parte]).'</label>';
                                    }
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

								<div class="col-md-12 col-xs-12 clearfix"><br/></div>

								<div class="col-md-12 col-xs-12">
									<div class="row col-xs-12">
										<h5>
											<b>Primera marca</b>
											<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Primera marca registrada en el sistema"></span>
										</h5>
									</div>
								</div>
								<div class="col-md-12 col-xs-12">
									<div id="" class="panel panel-default col-md-12 col-xs-12">
										<div class="col-md-12 col-xs-12 clearfix"><br/></div>

										<div class="col-md-6 col-xs-12">
											<?php
												echo '<label>'.$model->getAttributeLabel('marca').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="se debe seleccionar primero la parte"></span></label>';
												echo '<label class="form-control">'.$array_primera_marca['marca'].'</label>';
											?>
										</div>

										<div class="col-md-6 col-xs-12">
											<?php
												echo '<label>'.$model->getAttributeLabel('id_parte_marca').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="se debe seleccionar primero la '.$model->getAttributeLabel('marca').' de la primera marca"></span></label>';
												echo '<label class="form-control">'.$array_primera_marca['referencia_alterna'].'</label>';
											?>
										</div>

										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('clase parte <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Dato dependiente de la '.$model->getAttributeLabel('id_parte_marca').' de la primera marca"></span>');
												echo '<label class="form-control">'.$array_primera_marca['clase_parte'].'</label>';
											?>
										</div>

										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('modelo <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Dato dependiente de la '.$model->getAttributeLabel('id_parte_marca').' de la primera marca"></span>');
												echo '<label class="form-control">'.$array_primera_marca['modelo'].'</label>';
											?>
										</div>
										
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
									</div>
								</div>

								<div class="col-md-12 col-xs-12 clearfix"></div>

								<div class="col-md-12 col-xs-12">
									<div class="row col-xs-12">
										<h5>
											<b>Marca actual</b>
											<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Última marca registrada"></span>
										</h5>
									</div>
								</div>
								<div class="col-md-12 col-xs-12">
									<div id="" class="panel panel-default col-md-12 col-xs-12">
										<div class="col-md-12 col-xs-12 clearfix"><br/></div>
										<div class="col-md-6 col-xs-12">
											<?php
												// Si es edicion se almacena el id_parte que tiene asignado el activo
												$id_parte = -1;
												if(isset($model->id_parte)){$id_parte = $model->id_parte;}
											
												$array_marca = [];
												if(!empty($model->marca)){
													if(!empty($array_marcas_parte[$model->id_parte])){	
														foreach ($array_marcas_parte[$model->id_parte] as $key => $value) {
															$array_marca[$key] = $value;
														}
													}
												}

												echo $form->field($model, 'marca')->widget(Select2::classname(), [
														'data' => $array_marca,
														'language' => 'es',
														'size' => Select2::SMALL,
														'options' => ['class' => 'requerido claseCreacion', 'placeholder' => 'Seleccione ...'],
														'pluginOptions' => [
															'allowClear' => true,
														],
														'pluginEvents' => [
														   "select2:select" => "function() {

															}",
														   "select2:unselect" => "function() {

															}" 
														]
													])->label($model->getAttributeLabel('marca').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="se debe seleccionar primero la parte"></span>');
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>

										<div class="col-md-6 col-xs-12">
											<?php
												$array_marca_ref = [];
												if(!empty($model->id_parte)){
													if(!empty($array_marcas_parte[$model->id_parte]) && !empty($array_marcas_parte[$model->id_parte][$model->marca])){
														foreach ($array_refalt_marcas[$model->id_parte][$model->marca] as $key => $value) {
															$array_marca_ref[$key] = $value['referencia_alterna'];
														}
													}
												}

												$id_parte = isset($model->id_parte)?$model->id_parte:'-1';
												$marca = isset($model->marca)?$model->marca:'-1';

												echo $form->field($model, 'id_parte_marca')->widget(Select2::classname(), [
														'data' => $array_marca_ref,
														'language' => 'es',
														'size' => Select2::SMALL,
														'options' => ['class' => 'requerido claseCreacion', 'placeholder' => 'Seleccione ...'],
														'pluginOptions' => [
															'allowClear' => true,
														],
														'pluginEvents' => [
														   "select2:select" => "function() {
																// console.log(array_refalt_marcas)

															}",
														   "select2:unselect" => "function() {
																// console.log('select2-unselect');

															}" 
														]
													])->label($model->getAttributeLabel('id_parte_marca').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="se debe seleccionar primero la '.$model->getAttributeLabel('marca').'"></span>');
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>

										<div class="row clearfix"><br></div>

										<div class="col-md-6 col-xs-12">
											<?= Html::label('clase parte <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Dato dependiente de la '.$model->getAttributeLabel('id_parte_marca').'"></span>') ?>
											<label id="clase_parte" class="form-control">
											<?php
												if(!empty($model->id_parte_marca)){
													if(isset($array_refalt_marcas[$model->id_parte][$model->marca][$model->id_parte_marca]['clase_parte']))
														echo $array_refalt_marcas[$model->id_parte][$model->marca][$model->id_parte_marca]['clase_parte'];
													else 
														echo '-';
												}else{
													echo '-';
												}
											?>
											</label>
										</div>

										<div class="col-md-6 col-xs-12">
											<?= Html::label('modelo <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Dato dependiente de la '.$model->getAttributeLabel('id_parte_marca').'"></span>') ?>
											<label id="modelo" class="form-control">
											<?php 
												if(!empty($model->id_parte_marca)){
													if(isset($array_refalt_marcas[$model->id_parte][$model->marca][$model->id_parte_marca]['modelo']))
														echo $array_refalt_marcas[$model->id_parte][$model->marca][$model->id_parte_marca]['modelo'];
													else 
														echo '-';
												}else{
													echo '-';
												}
											?>
											</label>
										</div>
									
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
									</div>
								</div>

                                <div class="row clearfix"><br></div>

                                <div class="col-md-6">
                                    <?php
									// if(isset($ultimacalidad)){
                                        // echo '<label>'.$model->getAttributeLabel('id_calidad_repuesto').'</label>';
										// echo' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="despues de haber cambiado su calidad este campo es inmodificable. este cambio se realiza por una transacción entre bodegas."></span>';
                                        // echo '<label class="form-control">'.strtoupper($array_calidad_repuesto[$ultimacalidad]).'</label>';
									// }else{
                                        echo $form->field($model, 'id_calidad_repuesto')->widget(Select2::classname(), [
                                                'data' => $array_calidad_repuesto,
                                                'language' => 'es',
												'size' => Select2::SMALL,
                                                'options' => ['class' => 'claseCreacion', 'placeholder' => 'Seleccione ...'],
                                                'pluginOptions' => [
                                                    'allowClear' => true
                                                ],
                                                'pluginEvents' => [
                                                   "select2:select" => "function() {
                                                        // console.log(this);

                                                    }",
                                                   "select2:unselect" => "function() {
                                                        // console.log('select2-unselect');
                                                    }" 
                                                ]
                                            ]);
                                    // }
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-3">
                                    <?php
                                        if(empty($model->codigo) || isset($permisos[11])){
                                            echo $form->field($model, 'codigo')->textInput(['maxlength' => true, 'class' => 'form-control claseCreacion'])
                                                ->label($model->getAttributeLabel('codigo').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="número interno del activo (código)"></span>');
                                        }else{
                                            echo '<label>'.$model->getAttributeLabel('codigo').'</label> <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="número interno del activo (código)"></span>';
                                            echo '<label class="form-control">'.strtoupper($model->codigo).'</label>';
                                        }
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-3">
								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                    <?= $form->field($model, 'codigo_alterno')->textInput(['maxlength' => true]) ?>
								<?php }?>
                                </div>
                                <div class="row clearfix"><br></div>

                                <div class="col-md-4">
                                    <?= $form->field($model, 'nombre')->textInput(['class' => 'form-control claseCreacion', 'maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-4">
                                    <?php
                                        echo $form->field($model, 'id_ubicacion')->widget(Select2::classname(), [
                                                'data' => $lista_estructura_arbol_cc,
                                                'language' => 'es',
												'size' => Select2::SMALL,
                                                'options' => ['class' => 'claseCreacion', 'placeholder' => 'Seleccione ...'],
                                                'pluginOptions' => [
                                                    'allowClear' => true
                                                ],
                                                'pluginEvents' => [
                                                   "select2:select" => "function() {
                                                        // console.log(this);

                                                    }",
                                                   "select2:unselect" => "function() {
                                                        // console.log('select2-unselect');
                                                    }" 
                                                ]
                                            ]);
                                    ?>
                                </div>
								<?php }?>

                                <div class="col-md-4"><label>Proceso</label><br/>
                                    <?php
										$id_area = null;
										foreach($model->activoAreas AS $key => $asig){
											if($asig->activate == 1)
												$id_area = $asig->id_area;
										}

										echo Select2::widget([
											'id' => 'id_area',
											'name' => 'id_area',
											'data' => $array_area,
											'value' => $id_area,
											'language' => 'es',
											'options' => [
												'placeholder' => 'Seleccione ...',
												'class' => 'requerido claseCreacion',
												'data-id' => 'id_area',
												'aria-required'=> "true"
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
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="row clearfix"><br></div>

                                <div class="col-md-4">
                                    <?= $form->field($model, 'Serie_VIN')->textInput(['class' => 'form-control claseCreacion','maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-4">
                                    <?= $form->field($model, 'numero_serial_motor')->textInput(['class' => 'form-control claseCreacion','maxlength' => true]) ?>
                                </div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-4">
                                    <?= $form->field($model, 'id_criticidad')->widget(Select2::classname(), [
                                            'data' => $array_criticidad,
                                            'language' => 'es',
											'size' => Select2::SMALL,
                                            'options' => ['placeholder' => 'Seleccione ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
								<?php }?>

                                <div class="row clearfix"><br></div>

                                <div class="col-md-4">
                                    <?php
									echo '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
                                    if(empty($model->id_tipo_activo)){
                                        echo $form->field($model, 'id_tipo_activo')->widget(Select2::classname(), [
                                                'data' => $array_tipo_activo,
                                                'language' => 'es',
												'size' => Select2::SMALL,
                                                'options' => ['placeholder' => 'Seleccione tipo ...'],
                                                'pluginOptions' => [
                                                    'allowClear' => true
                                                ],

                                                'pluginEvents' => [
                                                   "select2:select" => "function() {
                                                        // console.log(this);
                                                        aplicarMask(this);
                                                    }",
                                                   "select2:unselect" => "function() {
                                                        // console.log('select2-unselect');
                                                        $('#activo-placa').val('');
                                                    }" 
                                                ]
                                            ]);
                                    }else{
                                        foreach ($array_tipo_activo as $key => $value) {
                                            if(isset($value[$model->id_tipo_activo]))
                                                $tipo_activo = $value[$model->id_tipo_activo];
                                        }
                                        echo '<label>'.$model->getAttributeLabel('id_tipo_activo').'</label>';
                                        echo '<label class="form-control">'.strtoupper($tipo_activo).'</label>';
                                    }
                                    ?>
                                </div>


                                <div class="col-md-4">
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    <?= $form->field($model, 'id_tipo_servicio')->widget(Select2::classname(), [
                                            'data' => $array_tipo_servicio,
                                            'language' => 'es',
											'size' => Select2::SMALL,
                                            'options' => ['placeholder' => 'Seleccione ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class = "col-md-4">
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    <?=$form->field($model, 'rotacion')->widget(Select2::classname(), [
                                            'data' => ['0'=> 'NO','1'=> 'SI'],
                                            'language' => 'es',
											'size' => Select2::SMALL,
                                            'options' => ['class' => 'requerido claseCreacion', 'placeholder' => 'Seleccione ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ])->label($model->getAttributeLabel('rotacion').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="¿ESTE ACTIVO VA A ROTAR ENTRE BODEGAS?"></span>');
                                    ?>
                                </div>
								<?php }else{
									?><div class = "col-md-4 hide"><?
										echo $form->field($model, 'rotacion')->hiddenInput(['value' => 0]) 
									 ?></div><?php
								}?>

                                <div class="row clearfix"><br></div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-4">
                                    <?= $form->field($model, 'id_modo_operacional')->widget(Select2::classname(), [
                                            'data' => $array_modo_operacional,
                                            'language' => 'es',
											'size' => Select2::SMALL,
                                            'options' => ['placeholder' => 'Seleccione ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-8">
                                    <?php
                                        echo '<label>'.$model->getAttributeLabel('id_estructura_arbol').'</label>';
										echo' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-html="true" data-trigger="hover" data-content="
                                            <ul><li>Cuando el activo esta inactivo no se puede modificar su padre.</li>
                                            <li>Si ya se ha hecho movimientos del activo, no se puede cambiar el padre.</li></ul>
                                        "></span>';
                                        echo '<label class="form-control">'.strtoupper($lista_estructura_arbol[$id_nodo_padre]).'</label>';
                                    ?>

                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
								<?php }else{
									?><div class="col-md-7 hide"><?php
										$id_nodo_padre = null;
										foreach($lista_estructura_arbol AS $keypadre => $datapadre){
											if(!$id_nodo_padre){
												$id_nodo_padre = $keypadre;
											}
										}

										echo $form->field($model, 'id_estructura_arbol')->hiddenInput(['value' => $id_nodo_padre, 'class' => 'claseCreacion']);
									?></div><?php
								}?>

                                <div class="row col-md-12"><br></div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-12 clearfix"><h5><b>MEDIDAS DEL ACTIVO</b></h5></div>
                                <div class="col-md-12">
                                    <div id="DivUnidadesMedida" class="panel panel-default col-md-12">
                                        <div class="row clearfix"><br></div>
                                        <div class="col-md-6">
                                            <?php
                                                echo $form->field($model, 'unidad_medida_medida_id')->widget(Select2::classname(), [
                                                    'data' => $SistemasMedida,
                                                    'language' => 'es',
													'size' => Select2::SMALL,
                                                    'options' => ['placeholder' => 'Seleccione ...'],
                                                    'pluginOptions' => [
                                                        'allowClear' => true
                                                    ],
                                                ]);
                                            ?>
                                        </div>

                                        <div class="col-md-2">
                                            <?= $form->field($model, 'ancho')->textInput(['maxlength' => true]) ?>
                                        </div>

                                        <div class="col-md-2">
                                            <?= $form->field($model, 'largo')->textInput(['maxlength' => true]) ?>
                                        </div>

                                        <div class="col-md-2">
                                            <?= $form->field($model, 'alto')->textInput(['maxlength' => true]) ?>
                                        </div>
                                    </div>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-12 clearfix"><h5><b>PESO DEL ACTIVO</b></h5></div>
                                <div class="col-md-12">
                                    <div id="DivUnidadesMedida" class="panel panel-default col-md-12">
                                        <div class="row clearfix"><br></div>
                                        <div class="col-md-6">
                                            <?php
                                                echo $form->field($model, 'unidad_medida_peso_id')->widget(Select2::classname(), [
                                                    'data' => $SistemasMedida,
                                                    'language' => 'es',
													'size' => Select2::SMALL,
                                                    'options' => ['placeholder' => 'Seleccione ...'],
                                                    'pluginOptions' => [
                                                        'allowClear' => true
                                                    ],
                                                ]);
                                            ?>
                                        </div>

                                        <div class="col-md-2">
                                            <?= $form->field($model, 'valor_peso')->textInput(['maxlength' => true]) ?>
                                        </div>
                                    </div>
                                </div>
								<?php }?>

                                <div class="row clearfix"><br></div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'fronteras')->textarea(['rows' => 3]) ?>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'interfaces')->textarea(['rows' => 3]) ?>
                                </div>
								<?php }?>
                                <div class="row clearfix"><br></div>


								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'numero_orden_compra')->textInput(['maxlength' => true]) ?>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'fecha_solicitud')->widget(DatePicker::classname(), [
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

                                            }"
                                        ]
                                    ]);
                                    ?>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'fecha_llegada')->widget(DatePicker::classname(), [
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

                                            }"
                                        ]
                                    ]);
                                    ?>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'valor_compra')->textInput(['maxlength' => true]) ?>
                                </div>
								<?php }?>

                                <div class="row clearfix"><br></div>

                                <div class="col-md-3">
                                    <?php
                                        echo '<label>'.$model->getAttributeLabel('activate').'</label> <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="
                                            <ul><li>Un vez se inactiva, sólo se puede volver activar con un permiso especial</li>
                                            <li>Si el activo tiene hijos se deben retirar para poder inactivarlo</li></ul>
                                        "></span>';
                                        echo '<label class="form-control">'.Yii::$app->params['estado_registro'][$model->activate].'</label>';
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>


								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'fecha_desincorporacion')->widget(DatePicker::classname(), [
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

                                            }"
                                        ]
                                    ])->label($model->getAttributeLabel('fecha_desincorporacion').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Fecha de desincorporación (retirado) del activo"></span>');
                                    ?>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'responsable_desincorporacion')->textInput(['maxlength' => true]); ?>
                                </div>
								<?php }?>

                                <div class="row clearfix"><br></div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-6">
									<?php
										echo $form->field($model, 'id_motivo_desincorporacion')->widget(Select2::classname(), [
											'data' => $array_motivodesincorporacion,
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => ['placeholder' => 'Seleccione ...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
									?>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-6">
                                    <?= $form->field($model, 'manera_desincorporacion')->textarea(['rows' => 3])->label($model->getAttributeLabel('manera_desincorporacion').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="¿De qué manera se desincorporo?"></span>') ?>
                                </div>
								<?php }?>

                                <div class="col-md-12"><br></div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class = "col-md-12">
                                    <div class="col-md-11" style="left:-14px"><h5><b>FUNCIONES PRIMARIAS</b></h5></div>
                                    <div id="NFuncionP" class="col-md-1 btn-default btn btn-sm text-right">
                                        <span class="glyphicon glyphicon-plus" title="Agregar función"></span> Agregar
                                    </div>
                                </div>
                                <div class = "col-md-12">
                                    <div id="DivFuncionesP" class="panel panel-default col-md-12">
                                        <?php
                                        $indicep = 1;
                                        if(!isset($array_funcionactivo[1]) || count($array_funcionactivo[1]) < 1)$array_funcionactivo[1] = ['funcion_secundaria1' => null];
                                        foreach ($array_funcionactivo[1] as $key => $value) {
                                            ?>
                                            <div class="col-md-12 clearfix"><br/></div>
                                            <div id="<?=$indicep?>">
                                                <div class = "col-md-12">
                                                    <h3 style="position: absolute;left: -10px;top: 7px;"><?=$indicep?>.</h3> 
                                                    <?= Html::label('descripción', 'funcion_primaria'.$indicep) ?>
                                                    <?= Html::textInput('funcion_primaria'.$indicep, $value, ['id'=> 'funcion_primaria'.$indicep, 'class' => 'form-control claseFuncionP', 'placeholder' => 'Digite ...']) ?>
                                                </div>
                                                <div class="col-md-12 clearfix"><hr/></div>
                                            </div>
                                            <?php
                                            $indicep++;
                                        }
                                        ?>
                                    </div>
                                </div>                          
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class = "col-md-12">
                                    <div class="col-md-11" style="left:-14px"><h5><b>FUNCIONES SECUNDARIAS</b></h5></div>
                                    <div id="NFuncionS" class="col-md-1 btn-default btn btn-sm text-right">
                                        <span class="glyphicon glyphicon-plus" title="Agregar función"></span> Agregar
                                    </div>
                                </div>
                                <div class = "col-md-12">
                                    <div id="DivFuncionesS" class="panel panel-default col-md-12">
                                        <?php
                                        $indices = 1;
                                        if(!isset($array_funcionactivo[2] ) || count($array_funcionactivo[2] ) < 1)$array_funcionactivo[2]  = ['funcion_secundaria1' => null];
                                        foreach ($array_funcionactivo[2] as $key => $value) {
                                            ?>
                                            <div class="col-md-12 clearfix"><br/></div>
                                            <div id="<?=$indices?>">
                                                <div class = "col-md-12">
                                                    <h3 style="position: absolute;left: -10px;top: 7px;"><?=$indices?>.</h3> 
                                                    <?= Html::label('descripción', 'funcion_secundaria'.$indices) ?>
                                                    <?= Html::textInput('funcion_secundaria'.$indices, $value, ['id'=> 'funcion_secundaria'.$indices, 'class' => 'form-control claseFuncionS', 'placeholder' => 'Digite ...']) ?>
                                                </div>
                                                <div class="col-md-12 clearfix"><hr/></div>
                                            </div>
                                            <?php
                                            $indices++;
                                        }
                                        ?>
                                    </div>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-12 clearfix"><hr>
									<h5>
										<b>Más Atributos</b>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span>
									</h5>
								</div>
                                <div class="col-md-12">
                                    <div id="DivAtributosCre" class="panel panel-default col-md-12">
                                        <br>
                                        <?php
                                            $array_data = [];$i=0;
                                            foreach ($array_atributos_creacion as $key => $value) {
                                                $valor = isset($value['valor'])?$value['valor']:'';
                                                ?>
                                                    <div class="col-md-4">
                                                        <?=Html::label($value['nombre']);?>
                                                        <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<?=$value['texto_ayuda']?>"></span>
                                                        <?php
                                                            if($value['tipo'] == 'field'){
                                                                echo Html::textInput('activo_attr'.$key, $valor, ['id'=> 'activo_attr'.$key, 'class' => 'form-control', 'placeholder' => 'Digite ...',]);
                                                            }
                                                            if($value['tipo'] == 'select'){
                                                                $array_opciones = [];
                                                                if(isset($value['opciones'])){
                                                                    foreach ($value['opciones'] as $key1 => $data_opcion) {
                                                                       $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
                                                                    }
                                                                }
                                                                echo Select2::widget([
                                                                    'id' => 'activo_attr'.$key,
                                                                    'name' => 'activo_attr'.$key,
                                                                    'data' => $array_opciones,
                                                                    'value' => $value['valor'],
                                                                    'options' => [
                                                                        'multiple' => false, 
                                                                        'placeholder' => 'Seleccione ...',
                                                                        'class' => 'form-control requerido'
                                                                    ],
                                                                    'pluginOptions' => [
                                                                        'allowClear' => true
                                                                    ],
                                                                ]);
                                                            }
															if($value['tipo'] == 'datetime'){
																echo DateTimePicker::widget([
																	'id' => 'activo_attr'.$key,
																	'name' => 'activo_attr'.$key, 
																	'value' => $value['valor'],
																	// 'removeButton' => false,
																	// 'pickerButton' => false,
																	// 'pickerButton' => ['icon' => 'time'],
																	'readonly' => true,
																	'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
																	'options' => [
																		'placeholder' => 'Seleccione ...',
																	],
																	'pluginOptions' => [
																		'autoclose' => true,
																		'format' => 'yyyy-mm-dd hh:ii',
																		'autoWidget' => true,
																		'todayHighlight' => true,
																		// 'startDate' => $startDate,
																		// 'endDate' => $endDate,
																	],
																	'pluginEvents' => [
																	   "show" => "function(e) {
																		}"
																	]
																]);
															}
                                                        ?>
                                                    </div>
                                                <?php
                                                $i++;
                                                if($i == 3){
                                                    ?><div class="col-md-12 clearfix"><br/></div><?php
                                                    $i=0;
                                                }
                                            }
                                        ?>
                                        <div class="col-md-12 clearfix"><br/></div>
                                    </div>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-12">
                                   <div class="col-md-12 panel_taxonomia" style="overflow: auto; max-height: 100px !important; min-height: 100px;">
                                            <?=\yiidreamteam\jstree\JsTree::widget([
                                                'containerOptions' => [
                                                    'class' => 'data-tree',
                                                ],
                                                'jsOptions' => [
                                                    'core' => [
                                                        'multiple' => false,
                                                        'data' => [
                                                            'url' => Yii::$app->request->baseUrl.'/index.php?r=gestiontareas%2Farbolactivos',
                                                            "dataType" => "json" // needed only if you do not supply JSON headers
                                                        ],
                                                        'themes' => [
                                                            // "theme" => "default",
                                                            'dots' => true,
                                                            'icons' => true,
                                                        ],
                                                        "check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
                                                        // "check_callback" => function ($operation, $node, $parent, $position, $more) {
                                                        //     
                                                        // },
                                                    ],
                                                     "state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
                                                    "plugins" => ["state"],
                                                ]
                                            ]);
                                        ?>
                                    </div>
                                </div>
								<?php }?>
                            </div>

                            <div class="tab-pane fade" role="tabpanel" id="profile" aria-labelledby="profile-tab">
								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="row clearfix"><br></div>
                                <div class="col-md-4 text-center">
                                    <div class="col-md-10">
                                        <?php
                                            echo $form->field($model, 'foto')->hiddenInput()->label('apariencia física');
                                            $array_archivos = [];$array_imagenes=[];
                                            if(isset($model->foto) && !empty($model->foto)){
                                                $array_archivos[] = array(
                                                    'caption' => trim($model->foto),
                                                    // 'width' => '120px',
                                                    'showDelete' => true,
                                                    'showRemove' => false,
                                                );
                                                $array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/vehiculos/'.$model->foto;
                                            } 

                                            echo FileInput::widget([
                                                'name' => 'foto',
                                                'options'=>[
                                                    'enctype' => 'multipart/form-data',
                                                    'multiple' => false,
                                                ],
                                                'language' => 'es',
                                                'pluginOptions' => [
                                                    'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                                    'previewClass' => "bg-warning",
                                                    'initialPreview' => $array_imagenes,
                                                    'initialPreviewConfig' => $array_archivos,
                                                    'overwriteInitial' => true,
                                                    'minFileCount' => 0,
                                                    'maxFileCount' => 1,
                                                    'showCaption' => false,
                                                    'showUpload' => false,
                                                    'showRemove' => false,
                                                    'showDelete' => false,
                                                    'browseClass' => 'btn btn-primary btn-block',
                                                    'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                                    'browseLabel' =>  'Seleccione foto',
                                                    'initialPreviewAsData' => true,
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ],
                                                'pluginEvents'=>[
                                                   "fileloaded" => "function(event, file, previewId, index, reader) {
                                                    console.log(file);
                                                        $('#enviar').removeAttr('disabled');
                                                        // $('#activo-foto').val(file['name']);
                                                    }",
                                                   'fileerror'=>'function(event, data, msg) {
                                                        $("#enviar").attr("disabled","disabled");
                                                    }'
                                                ],
                                            ]);
                                        ?>
                                    </div>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-8">
                                    <div class="col-md-12">
                                        <div class="col-md-12 clearfix"><h5><b>inicio de operación</b></h5></div>    
                                        <div id="" class="panel panel-default col-md-12">
                                            <div class="col-md-12 clearfix"><br></div>
                                            <div class="col-md-6">
                                                <?= $form->field($model, 'fecha_inicio_operacion')->widget(DatePicker::classname(), [
                                                    'options' => ['placeholder' => 'Seleccione'],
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

                                                        }"
                                                    ]
                                                ]);
                                                ?>
                                            </div>
                                            <div class="col-md-12 clearfix"><br></div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="col-md-12 clearfix"><h5><b>actualización valor activo por avalúo</b></h5></div>
                                        <div id="" class="panel panel-default col-md-12">
                                            <div class="col-md-12 clearfix"><br></div>
                                            <div class="col-md-6">
                                                <?= $form->field($model, 'fecha_valor_actual')->widget(DatePicker::classname(), [
                                                    'options' => ['placeholder' => 'Seleccione'],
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

                                                        }"
                                                    ]
                                                ]);
                                                ?>
                                            </div>

                                            <div class="col-md-6">
                                                <?= $form->field($model, 'valor_actual')->textInput(['maxlength' => true]) ?>
                                            </div>

                                            <div class="col-md-12 clearfix"><br></div>
                                        </div>
                                    </div>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
								<div class="col-md-12 clearfix"><hr></div>

								<div class="col-md-12 clearfix"><h5><b>valor activo en proceso desgaste</b></h5></div>
								<div class="col-md-12 clearfix">
									<div id="" class="panel panel-default col-md-12">
										<?php
											for($indice=0; $indice<count($model->valorMonitoreoCondicionActivos);$indice++){
												// echo"<pre>";print_r($model->valorMonitoreoCondicionActivos[$indice]->attributes);
												if($model->valorMonitoreoCondicionActivos[$indice]->attributes['activate'] == 1){
													$fecha_ultima_actualizacion = $model->valorMonitoreoCondicionActivos[$indice]->attributes['fecha_creacion'];
													$variable_ultima_actualizacion = $model->valorMonitoreoCondicionActivos[$indice]->attributes['valor_desgaste'];

													foreach($SistemasMedida AS $id_sismed => $datasismed){
														foreach($datasismed AS $id_sismed2 => $datasismed2){
															if($id_sismed2 == $model->valorMonitoreoCondicionActivos[$indice]->attributes['id_sistema_medida']){
																$unidad_medida = $datasismed2;
															}
														}
													}
												}
											}

											// echo "<pre>";print_r($array_refalt_marcas[$model->id_parte][$model->marca][$model->id_parte_marca]);
											$divisor = ($array_refalt_marcas[$model->id_parte][$model->marca][$model->id_parte_marca]['valor_nuevo']-$array_refalt_marcas[$model->id_parte][$model->marca][$model->id_parte_marca]['valor_limite']);
											$precio_unidad_medida = $model->valor_actual/($divisor==0?1:$divisor);
											$valor_actual = $precio_unidad_medida*$variable_ultima_actualizacion
										?>

										<div class="col-md-12 clearfix"><br></div>

										<div class="col-md-2">
											<?=Html::label('Fecha última act. <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="fecha último registro desgaste"></span>','');?>
											<?=Html::label($fecha_ultima_actualizacion, 'fecha_ultima_actualizacion',['class' => 'form-control']);?>
										</div>

										<div class="col-md-2">
											<?=Html::label('Valor última act. <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="valor último registro desgaste"></span>','');?>
											<?=Html::label($variable_ultima_actualizacion, 'variable_ultima_actualizacion',['class' => 'form-control']);?>
										</div>

										<div class="col-md-4">
											<?=Html::label('Unidad Medida','');?>
											<?=Html::label($unidad_medida, 'unidad_medida',['class' => 'form-control']);?>
										</div>

										<div class="col-md-2">
											<?=Html::label('Valor actual. <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="valor actual con base en desgaste"></span>','');?>
											<?=Html::label(number_format($valor_actual), 'valor_actual',['class' => 'form-control']);?>
										</div>

										<div class="col-md-2">
											<?=Html::label('Precio unidad medida <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="precio activo con base en unidad de medida"></span>','');?>
											<?=Html::label(number_format($precio_unidad_medida), 'precio_unidad_medida',['class' => 'form-control']);?>
										</div>

										<div class="col-md-12 clearfix"><br></div>
									</div>
								</div>

								<div class="col-md-12 clearfix"><hr></div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
								<div class="col-md-6">
									<h5><b>capacidad productiva</b></h5>
									<div id="" class="panel panel-default col-md-12">
										<div class="col-md-12 clearfix"><br></div>
										<div class="col-md-8">
											<?php
												echo $form->field($model, 'unidad_medida_capacidad_id')->widget(Select2::classname(), [
													'data' => $SistemasMedida,
													'language' => 'es',
													'size' => Select2::SMALL,
													'options' => ['placeholder' => 'Seleccione ...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											?>
										</div>
										<div class="col-md-4">
											<?= $form->field($model, 'valor_capacidad')->textInput() ?>
										</div>
										<div class="col-md-12 clearfix"><br></div>
									</div>
								</div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
								<div class="col-md-6">
									<h5><b>Vida útil activo</b></h5>
									<div id="" class="panel panel-default col-md-12">
										<div class="col-md-12 clearfix"><br></div>
										<div class="col-md-8">
											<?php
												echo $form->field($model, 'unidad_medida_vida_util_activo')->widget(Select2::classname(), [
													'data' => $SistemasMedida,
													'language' => 'es',
													'size' => Select2::SMALL,
													'options' => ['placeholder' => 'Seleccione ...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											?>
										</div>
										<div class="col-md-4">
											<?= $form->field($model, 'valor_vida_util_activo')->textInput() ?>
										</div>
										<div class="col-md-12 clearfix"><br></div>
									</div>
								</div>
								<?php }?>

                                <div class="col-md-12 clearfix"><hr></div>
                                <div class="col-md-12 clearfix"><h5><b>primera variable de control</b></h5></div>
                                <div class="col-md-12">
                                    <div id="" class="panel panel-default col-md-12">
                                        <div class="col-md-12 clearfix"><br></div>
                                        <div class="col-md-4">
                                            <?php
                                                $id_variable = '';$valor_variable = '';$valor_max_variable = '';$ied_variable_control1 = '';$delta_valor_variable_control1 = '';

                                                if(isset($array_valor_variable[1])){
                                                    foreach ($array_valor_variable[1] as $key => $value) {
                                                        $id_variable = $key;
                                                        $valor_variable = $value['valor_variable'];
                                                        $valor_max_variable = $value['valor_max_diario'];
                                                        $ied_variable_control1 = $value['valor_ied_variable'];
														$delta_valor_variable_control1 = $value['delta_valor_variable_control'];
                                                    }
                                                }
                                            ?>
                                            <?=Html::label('variable de control', 'variable_control1') ?>
                                            <?=Select2::widget([
                                                    'id' => 'variable_control1',
                                                    'name' => 'variable_control1',
                                                    'data' => $array_variable_control,
                                                    'value' => $id_variable,
                                                    'language' => 'es',
                                                    'options' => [
                                                        'placeholder' => 'Seleccione ...',
                                                        'class' => 'requerido claseCaracterizacion',
                                                        'aria-required'=> "true"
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
                                            <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('valor acum inicial <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor acumulado inicial"></span>', 'valor_variable_control1') ?>
                                            <?=Html::textInput('valor_variable_control1', $valor_variable, [
												'id'=> 'valor_variable_control1', 
												'class' => 'form-control claseCaracterizacion', 
												'placeholder' => 'Digite', 
												'aria-required'=> "true",
												'titulo' => 'Valor Acum Inicial Primera Variable Control',
												'tab' => 'Caracterización',
											]);?>
                                            <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('máx. valor por día <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Máximo valor por día"></span>', 'valor_max_variable_control1') ?>
                                            <?=Html::textInput('valor_max_variable_control1', $valor_max_variable, [
												'id'=> 'valor_max_variable_control1', 
												'class' => 'form-control claseCaracterizacion', 
												'placeholder' => 'Digite', 
												'aria-required'=> "true",
												'titulo' => 'Máx. Valor Por Día Primera Variable Control',
												'tab' => 'Caracterización',
											]);?>
                                            <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('incr. est. diario <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="incremento estimado diario"></span>', 'ied_variable_control1') ?>
                                            <?=Html::textInput('ied_variable_control1', $ied_variable_control1, [
												'id'=> 'ied_variable_control1', 
												'class' => 'form-control claseCaracterizacion', 
												'placeholder' => 'Digite', 
												'aria-required'=> "true",
												'titulo' => 'Incr. Est. Diario Primera Variable Control',
												'tab' => 'Caracterización',
											]);?>
                                            <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('Delta Variable control <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Se usa cuando el odometro u horometro se daña"></span>', 'delta_valor_variable_control1') ?>
                                            <?=Html::textInput('delta_valor_variable_control1', $delta_valor_variable_control1, [
												'id'=> 'delta_valor_variable_control1', 
												'class' => 'form-control claseCaracterizacion', 
												'placeholder' => 'Digite', 
												'titulo' => 'Delta Variable control Primera Variable Control',
												'tab' => 'Caracterización',
											]);?>
                                        </div>

                                        <div class="col-md-12 clearfix"><br></div>
                                    </div>
                                </div>

                                <div class="row clearfix"><br></div>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-12 clearfix"><h5><b>segunda variable de control</b></h5></div>
                                <div class="col-md-12">
                                    <div id="" class="panel panel-default col-md-12">
                                        <div class="col-md-12 clearfix"><br></div>
                                        <div class="col-md-4">
                                            <?php
                                                $id_variable2 = '';$valor_variable2 = '';$valor_max_variable2 = '';$ied_variable_control2 = '';$delta_valor_variable_control2 = '';
                                                if(isset($array_valor_variable[2])){
                                                    foreach ($array_valor_variable[2] as $key => $value) {
                                                        $id_variable2 = $key;
                                                        $valor_variable2 = $value['valor_variable'];
                                                        $valor_max_variable2 = $value['valor_max_diario'];
                                                        $ied_variable_control2 = $value['valor_ied_variable'];
														$delta_valor_variable_control2 = $value['delta_valor_variable_control'];
                                                    }
                                                }
                                            ?>
                                            <?=Html::label('variable de control', 'variable_control2') ?>
                                            <?=Select2::widget([
                                                    'id' => 'variable_control2',
                                                    'name' => 'variable_control2',
                                                    'data' => $array_variable_control,
                                                    'value' => $id_variable2,
                                                    'language' => 'es',
                                                    'options' => [
                                                        'placeholder' => 'Seleccione ...',
                                                        'class' => 'requerido claseUMedida',
                                                        'data-id' => 'variable_control2',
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

                                        <div class="col-md-2">
                                            <?=Html::label('valor acum inicial <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor acumulado inicial"></span>', 'valor_variable_control2') ?>
                                            <?=Html::textInput('valor_variable_control2', $valor_variable2, ['id'=> 'valor_variable_control2', 'class' => 'form-control claseSegundaVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('máx. valor por día <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Máximo valor por día"></span>', 'valor_max_variable_control2') ?>
                                            <?=Html::textInput('valor_max_variable_control2', $valor_max_variable2, ['id'=> 'valor_max_variable_control2', 'class' => 'form-control claseSegundaVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('incr. est. diario <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="incremento estimado diario"></span>', 'ied_variable_control2') ?>
                                            <?=Html::textInput('ied_variable_control2', $ied_variable_control2, ['id'=> 'ied_variable_control2', 'class' => 'form-control claseSegundaVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('Delta Variable control <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Se usa cuando el odometro u horometro se daña"></span>', 'delta_valor_variable_control2') ?>
                                            <?=Html::textInput('delta_valor_variable_control2', $delta_valor_variable_control2, [
												'id'=> 'delta_valor_variable_control2', 
												'class' => 'form-control claseCaracterizacion', 
												'placeholder' => 'Digite', 
												'titulo' => 'Delta Variable control Segunda Variable Control',
												'tab' => 'Caracterización',
											]);?>
                                        </div>

                                        <div class="col-md-12 clearfix"><br></div>
                                    </div>
                                </div>

                                <div class="row clearfix"><br></div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-12 clearfix"><h5><b>tercera variable de control</b></h5></div>
                                <div class="col-md-12">
                                    <div class="panel panel-default col-md-12 ">
                                        <div class="col-md-12 clearfix"><br></div>
                                        <div class="col-md-4">
                                            <?php
                                                $id_variable3 = '';$valor_variable3 = '';$valor_max_variable3 = '';$ied_variable_control3 = '';$delta_valor_variable_control3 = '';
                                                if(isset($array_valor_variable[3])){
                                                    foreach ($array_valor_variable[3] as $key => $value) {
                                                        $id_variable3 = $key;
                                                        $valor_variable3 = $value['valor_variable'];
                                                        $valor_max_variable3 = $value['valor_max_diario'];
                                                        $ied_variable_control3 = $value['valor_ied_variable'];
														$delta_valor_variable_control3 = $value['delta_valor_variable_control'];
                                                    }
                                                }
                                            ?>
                                            <?=Html::label('variable de control', 'variable_control3') ?>
                                            <?=Select2::widget([
                                                    'id' => 'variable_control3',
                                                    'name' => 'variable_control3',
                                                    'data' => $array_variable_control,
                                                    'value' => $id_variable3,
                                                    'language' => 'es',
                                                    'options' => [
                                                        'placeholder' => 'Seleccione ...',
                                                        'class' => 'claseTerceraVariable',
                                                        'data-id' => 'variable_control3',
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

                                        <div class="col-md-2">
                                            <?=Html::label('valor acum inicial <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor acumulado inicial"></span>', 'valor_variable_control3') ?>
                                            <?=Html::textInput('valor_variable_control3', $valor_variable3, ['id'=> 'valor_variable_control3', 'class' => 'form-control claseTerceraVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('máx. valor por día <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Máximo valor por día"></span>', 'valor_max_variable_control3') ?>
                                            <?=Html::textInput('valor_max_variable_control3', $valor_max_variable3, ['id'=> 'valor_max_variable_control3', 'class' => 'form-control claseTerceraVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('incr. est. diario <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="incremento estimado diario"></span>', 'ied_variable_control3') ?>
                                            <?=Html::textInput('ied_variable_control3', $ied_variable_control3, ['id'=> 'ied_variable_control3', 'class' => 'form-control claseTerceraVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('Delta Variable control <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Se usa cuando el odometro u horometro se daña"></span>', 'delta_valor_variable_control3') ?>
                                            <?=Html::textInput('delta_valor_variable_control3', $delta_valor_variable_control3, [
												'id'=> 'delta_valor_variable_control3', 
												'class' => 'form-control claseCaracterizacion', 
												'placeholder' => 'Digite', 
												'titulo' => 'Delta Variable control Tercera Variable Control',
												'tab' => 'Caracterización',
											]);?>
                                        </div>

                                        <div class="col-md-12 clearfix"><br></div>
                                    </div>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-12 clearfix"><h5><b>Cuarta variable de control</b></h5></div>
                                <div class="col-md-12">
                                    <div class="panel panel-default col-md-12 ">
                                        <div class="col-md-12 clearfix"><br></div>
                                        <div class="col-md-4">
                                            <?php
                                                $id_variable4 = '';$valor_variable4 = '';$valor_max_variable4 = '';$ied_variable_control4 = '';$delta_valor_variable_control4 = '';
                                                if(isset($array_valor_variable[4])){
                                                    foreach ($array_valor_variable[4] as $key => $value) {
                                                        $id_variable4 = $key;
                                                        $valor_variable4 = $value['valor_variable'];
                                                        $valor_max_variable4 = $value['valor_max_diario'];
                                                        $ied_variable_control4 = $value['valor_ied_variable'];
														$delta_valor_variable_control4 = $value['delta_valor_variable_control'];
                                                    }
                                                }
                                            ?>
                                            <?=Html::label('variable de control', 'variable_control4') ?>
                                            <?=Select2::widget([
                                                    'id' => 'variable_control4',
                                                    'name' => 'variable_control4',
                                                    'data' => $array_variable_control,
                                                    'value' => $id_variable4,
                                                    'language' => 'es',
                                                    'options' => [
                                                        'placeholder' => 'Seleccione ...',
                                                        'class' => 'claseCuartaVariable',
                                                        'data-id' => 'variable_control4',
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

                                        <div class="col-md-2">
                                            <?=Html::label('valor acum inicial <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor acumulado inicial"></span>', 'valor_variable_control4') ?>
                                            <?=Html::textInput('valor_variable_control4', $valor_variable4, ['id'=> 'valor_variable_control4', 'class' => 'form-control claseCuartaVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('máx. valor por día <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Máximo valor por día"></span>', 'valor_max_variable_control4') ?>
                                            <?=Html::textInput('valor_max_variable_control4', $valor_max_variable4, ['id'=> 'valor_max_variable_control4', 'class' => 'form-control claseCuartaVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('incr. est. diario <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="incremento estimado diario"></span>', 'ied_variable_control4') ?>
                                            <?=Html::textInput('ied_variable_control4', $ied_variable_control4, ['id'=> 'ied_variable_control4', 'class' => 'form-control claseCuartaVariable', 'placeholder' => 'Digite']);?>
                                        </div>

                                        <div class="col-md-2">
                                            <?=Html::label('Delta Variable control <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Se usa cuando el odometro u horometro se daña"></span>', 'delta_valor_variable_control4') ?>
                                            <?=Html::textInput('delta_valor_variable_control4', $delta_valor_variable_control, [
												'id'=> 'delta_valor_variable_control4', 
												'class' => 'form-control claseCaracterizacion', 
												'placeholder' => 'Digite', 
												'titulo' => 'Delta Variable control Cuarta Variable Control',
												'tab' => 'Caracterización',
											]);?>
                                        </div>

                                        <div class="col-md-12 clearfix"><br></div>
                                    </div>
                                </div>
								<?php }?>

								<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                                <div class="col-md-12 clearfix"><hr>
									<h5>
										<b>Más Atributos</b>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span>
									</h5>
								</div>
                                <div class="col-md-12">
                                    <div id="DivAtributosCar" class="panel panel-default col-md-12"><br>
                                        <?php
                                            // echo "<pre>";print_r($array_atributos_caracterizacion);die;
                                            $array_data = [];$i=0;
                                            foreach ($array_atributos_caracterizacion as $key => $value) {
                                                $valor = isset($value['valor'])?$value['valor']:'';
                                                ?>
                                                    <div class="col-md-4">
                                                        <?=Html::label($value['nombre']);?>
                                                        <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<?=$value['texto_ayuda']?>"></span>
                                                        <?php
                                                            if($value['tipo'] == 'field'){
                                                                echo Html::textInput('activo_attr'.$key, $valor, ['id'=> 'activo_attr'.$key, 'class' => 'form-control', 'placeholder' => 'Digite ...',]);
                                                            }
                                                            if($value['tipo'] == 'select'){
                                                                $array_opciones = [];
                                                                if(isset($value['opciones'])){
                                                                    foreach ($value['opciones'] as $key1 => $data_opcion) {
                                                                       $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
                                                                    }
                                                                }
                                                                echo Select2::widget([
                                                                    'id' => 'activo_attr'.$key,
                                                                    'name' => 'activo_attr'.$key,
                                                                    'data' => $array_opciones,
                                                                    'value' => $value['valor'],
                                                                    'options' => [
                                                                        'multiple' => false, 
                                                                        'placeholder' => 'Seleccione ...',
                                                                        'class' => 'form-control requerido'
                                                                    ],
                                                                    'pluginOptions' => [
                                                                        'allowClear' => true
                                                                    ],
                                                                ]);
                                                            }
															if($value['tipo'] == 'datetime'){
																echo DateTimePicker::widget([
																	'id' => 'activo_attr'.$key,
																	'name' => 'activo_attr'.$key, 
																	'value' => $value['valor'],
																	// 'removeButton' => false,
																	// 'pickerButton' => false,
																	// 'pickerButton' => ['icon' => 'time'],
																	'readonly' => true,
																	'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
																	'options' => [
																		'placeholder' => 'Seleccione ...',
																	],
																	'pluginOptions' => [
																		'autoclose' => true,
																		'format' => 'yyyy-mm-dd hh:ii',
																		'autoWidget' => true,
																		'todayHighlight' => true,
																		// 'startDate' => $startDate,
																		// 'endDate' => $endDate,
																	],
																	'pluginEvents' => [
																	   "show" => "function(e) {
																		}"
																	]
																]);
															}
														?>
                                                    </div>
                                                <?php
                                                $i++;
                                                if($i == 3){
                                                    ?><div class="col-md-12 clearfix"><br/></div><?php
                                                    $i=0;
                                                }
                                            }
                                        ?>

                                        <div class="col-md-12 clearfix"><br/></div>
                                    </div>
                                </div>
								<?php }?>

                                <div class="row clearfix"><br></div>
                            </div>

							<?php if(Yii::$app->params['creacion_abreviada_activos'] == 0){?>
                            <div class="tab-pane fade" role="tabpanel" id="clasi" aria-labelledby="clasi-tab">
                                <div class="row clearfix"><br></div>

                                <div class="col-md-3">
                                    <?= $form->field($model, 'color')->textInput() ?>
                                </div>

                                <div class="col-md-2">
                                    <?php
                                        if(empty($model->placa)){
                                            echo $form->field($model, 'placa')->widget(\yii\widgets\MaskedInput::className(), [
                                                'mask' => 'AAA999',
                                                'name' => 'placa',
                                                'clientOptions' => [
                                                    // 'placeholder' => '',
                                                    'clearMaskOnLostFocus' => true
                                                ],
                                            ]);
                                        }else{
                                            echo '<label>Placa</label>';
                                            echo '<label class="form-control">'.strtoupper($model->placa).'</label>';
                                        }
                                    ?>
                                </div>

                                <div class="col-md-3">
                                    <?= $form->field($model, 'potencia')->textInput() ?>
                                </div>

                                <div class="col-md-4">
                                    <?= $form->field($model, 'cilindrada')->textInput() ?>
                                </div>

								<div class="row clearfix"><br></div>

                                <div class="col-md-3">
                                    <?= $form->field($model, 'linea1')->textInput() ?>
                                </div>

                                <div class="col-md-3">
                                    <?= $form->field($model, 'linea2')->textInput() ?>
                                </div>

                                <div class="col-md-3">
                                    <?= $form->field($model, 'linea3')->textInput() ?>
                                </div>

                                <div class="col-md-3">
                                    <?= $form->field($model, 'id_modelo')->textInput() ?>
                                </div>

								<div class="row clearfix"><br></div>

                                <div class = "col-md-3">
                                    <?= Html::label('fecha fin garantía', 'fecha_fin_garantia') ?>
                                    <?= Html::label('Sin fecha', '', ['id'=> 'fecha_fin_garantia', 'class' => 'form-control']) ?>
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'tiene_valor_financiero')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['array_tipo_activo_valor_financiero'],
                                            'language' => 'es',
											'size' => Select2::SMALL,
                                            'options' => ['placeholder' => 'Seleccione ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>     
                                </div>
                                <div class="col-md-3">
                                    <?= $form->field($model, 'valor_vida_util')->textInput()->label($model->getAttributeLabel('valor_vida_util').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="vida útil estimada del activo según la empresa en años"></span>')
                                    ?>
                                </div>

                                <div class="row clearfix"><br></div>

                                <div class="col-md-3">
                                    <?= $form->field($model, 'plaqueta_identificacion')->textInput()->label($model->getAttributeLabel('plaqueta_identificacion').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="número de plaqueta de identificación del activo"></span>')
                                    ?>
                                </div>

                                <div class="row clearfix"><br></div>

                                <div class="col-md-12 clearfix"><label>equipos hijos</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                           <h5><b>Sin equpos hijos</b></h5>
                                        </div>
                                    </div>  
                                </div>

                                <div class="col-md-12 clearfix"><label>Propietario</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                            <div class="col-md-3">
												<?= $form->field($model, 'id_clase_propietario')->widget(Select2::classname(), [
														'data' => Yii::$app->params['array_clase_propietario'],
														'language' => 'es',
														'size' => Select2::SMALL,
														'options' => ['placeholder' => 'Seleccione ...'],
														'pluginOptions' => [
															'allowClear' => true
														],
													])->label($model->getAttributeLabel('id_clase_propietario').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Tipo de activo según el valor financiero (sin valor y con valor)"></span>');
												?>
											</div>
                                            <div class="col-md-3">
                                               <?= $form->field($model, 'identificacion_propietario')->textInput() ?> 
                                            </div>
                                            <div class="col-md-6">
                                                <?= $form->field($model, 'nombre_propietario')->textInput() ?>
                                            </div>
                                        </div>
                                    </div>  
                                </div>

                                <div class="col-md-12 clearfix"><label>Empresa Afiliadora</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default ClassDocumento">
                                        <div class="panel-body">
                                            <div class="col-md-4">
                                                <?= $form->field($model, 'identificacion_empresa_afilliacion')->textInput() ?>
                                            </div>
                                            <div class="col-md-8">
                                                <?= $form->field($model, 'nombre_empresa_afilliacion')->textInput() ?>
                                            </div>
                                        </div>
                                    </div>  
                                </div>

                                <div class="col-md-12 clearfix"><hr>
									<h5>
										<b>Más Atributos</b>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span>
									</h5>
								</div>
                                <div class="col-md-12">
                                    <div id="DivAtributosCar" class="panel panel-default col-md-12"><br>
                                        <?php
                                            $array_data = [];$i=0;
                                            // echo "<pre>";print_r($array_atributos_clasificacion);
                                            foreach ($array_atributos_clasificacion as $key => $value) {
                                                $valor = isset($value['valor'])?$value['valor']:'';
                                                ?>
                                                <div class="col-md-4">
                                                    <?=Html::label($value['nombre']);?>
                                                    <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<?=$value['texto_ayuda']?>"></span>
                                                    <?php
                                                        if($value['tipo'] == 'field'){
                                                            echo Html::textInput('activo_attr'.$key, $valor, ['id'=> 'activo_attr'.$key, 'class' => 'form-control', 'placeholder' => 'Digite ...']);
                                                        }
                                                        if($value['tipo'] == 'select'){
                                                            $array_opciones = [];
                                                            if(isset($value['opciones'])){
                                                                foreach ($value['opciones'] as $key1 => $data_opcion) {
                                                                   $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
                                                                }
                                                            }

                                                            echo Select2::widget([
                                                                'id' => 'activo_attr'.$key,
                                                                'name' => 'activo_attr'.$key,
                                                                'data' =>  $array_opciones,
                                                                'value' => $value['valor'],
                                                                'options' => [
                                                                    'multiple' => false, 
                                                                    'placeholder' => 'Seleccione ...',
                                                                    'class' => 'form-control requerido claseNCiudad'
                                                                ],
                                                                'pluginOptions' => [
                                                                    'allowClear' => true
                                                                ],
                                                            ]);
                                                        }
                                                        if($value['tipo'] == 'datetime'){
															echo DateTimePicker::widget([
                                                                'id' => 'activo_attr'.$key,
                                                                'name' => 'activo_attr'.$key, 
																'value' => $value['valor'],
																// 'removeButton' => false,
																// 'pickerButton' => false,
																// 'pickerButton' => ['icon' => 'time'],
																'readonly' => true,
																'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																],
																'pluginOptions' => [
																	'autoclose' => true,
																	'format' => 'yyyy-mm-dd hh:ii',
																	'autoWidget' => true,
																	'todayHighlight' => true,
																	// 'startDate' => $startDate,
																	// 'endDate' => $endDate,
																],
																'pluginEvents' => [
																   "show" => "function(e) {
																	}"
																]
															]);
														}
													?>
                                                </div>
                                                <?php
                                                $i++;
                                                if($i == 3){
                                                    ?><div class="col-md-12 clearfix"><br/></div><?php
                                                    $i=0;
                                                }
                                            }
                                        ?>
                                        <div class="col-md-12 clearfix"><br/></div>
                                    </div>
                                </div>

                                <div class="col-md-12 clearfix"><label>Licencia tránsito</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default ClassDocumento">
                                        <div class="panel-body">
                                            <div class="col-md-11">
                                                <?php
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'tarjetapropiedad',
                                                        'id' => 'tarjetapropiedad',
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
                                            </div>
                                            <div class="col-md-1">
                                                <?php if(isset($array_documento[1][0]['nombre'])){?>
                                                    <span id="btn-tarjetapropiedad" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[1][0]['nombre']?>')"></span>
                                                <?php }?>
                                            </div>
                                        </div>
										<label class="nota">Sólo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                    </div>
                                </div>

                                <div class="col-md-12 clearfix"><label>Tarjeta operación</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default ClassDocumento">
                                        <div class="panel-body">
                                            <div class="col-md-7">
                                                <?php               
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'tarjetaoperacion',
                                                        'id' => 'tarjetaoperacion',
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
                                            </div>
                                            <div class="col-md-4">
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fecha_vencimiento_tarjetaoperacion',
                                                        'id' => 'fecha_vencimiento_tarjetaoperacion',
                                                        // 'type' => DatePicker::TYPE_INPUT,
                                                        'value' => isset($array_documento[2][0]['fecha_vencimiento'])?$array_documento[2][0]['fecha_vencimiento']:'',
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-1">
                                                <?php if(isset($array_documento[2][0]['nombre'])){?>
                                                    <span id="btn-tarjetaoperacion" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[2][0]['nombre']?>')"></span>
                                                <?php }?>
                                            </div>
                                        </div>
										<label class="nota">Sólo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                    </div>
                                </div>

                                <div class="col-md-12 clearfix"><label>Revisión Técnomecanica</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default ClassDocumento">
                                        <div class="panel-body">
                                            <div class="col-md-7">
                                                <?php               
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'revisiontecnomecanica',
                                                        'id' => 'revisiontecnomecanica',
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
                                            </div>
                                            <div class="col-md-4">
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fecha_vencimiento_revisiontecnomecanica',
                                                        'id' => 'fecha_vencimiento_revisiontecnomecanica',
                                                        // 'type' => DatePicker::TYPE_INPUT,
                                                        'value' => isset($array_documento[3][0]['fecha_vencimiento'])?$array_documento[3][0]['fecha_vencimiento']:'',
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-1">
                                                <?php if(isset($array_documento[3][0]['nombre'])){?>
                                                    <span id="btn-revisiontecnomecanica" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[3][0]['nombre']?>')"></span>
                                                <?php }?>
                                            </div>
                                        </div>
										<label class="nota">Sólo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                    </div>
                                </div>

                                <div class="col-md-12 clearfix"><label>Seguro Obligatorio Accidentes de Tránsito(SOAT)</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default ClassDocumento">
                                        <div class="panel-body">
                                            <div class="col-md-7">
                                                <?php               
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'soat',
                                                        'id' => 'soat',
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
                                            </div>
                                            <div class="col-md-4">
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fecha_vencimiento_soat',
                                                        'id' => 'fecha_vencimiento_soat',
                                                        // 'type' => DatePicker::TYPE_INPUT,
                                                        'value' => isset($array_documento[4][0]['fecha_vencimiento'])?$array_documento[4][0]['fecha_vencimiento']:'',
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-1">
                                                <?php if(isset($array_documento[4][0]['nombre'])){?>
                                                    <span id="btn-soat" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[4][0]['nombre']?>')"></span>
                                                <?php }?>
                                            </div>
                                        </div>
										<label class="nota">Sólo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                    </div>
                                </div>

                                <div class="col-md-12 clearfix"><label>Seguro Todo Riesgo</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default ClassDocumento">
                                        <div class="panel-body">
                                            <div class="col-md-7">
                                                <?php
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'todoriesgo',
                                                        'id' => 'todoriesgo',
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
                                            </div>
                                            <div class="col-md-4">
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fecha_vencimiento_todoriesgo',
                                                        'id' => 'fecha_vencimiento_todoriesgo',
                                                        // 'type' => DatePicker::TYPE_INPUT,
                                                        'value' => isset($array_documento[5][0]['fecha_vencimiento'])?$array_documento[5][0]['fecha_vencimiento']:'',                                            
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-1">
                                                <?php if(isset($array_documento[5][0]['nombre'])){?>
                                                    <span id="btn-todoriesgo" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[5][0]['nombre']?>')"></span>
                                                <?php }?>
                                            </div>
                                        </div>
                                        <label class="nota">Sólo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                    </div>
                                </div>

                                <div class="col-md-12 clearfix"><label>Seguro Contractual</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default ClassDocumento">
                                        <div class="panel-body">
                                            <div class="col-md-7">
                                                <?php               
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'contractual',
                                                        'id' => 'contractual',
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
                                            </div>
                                            <div class="col-md-4">
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fecha_vencimiento_contractual',
                                                        'id' => 'fecha_vencimiento_contractual',
                                                        // 'type' => DatePicker::TYPE_INPUT,
                                                        'value' => isset($array_documento[6][0]['fecha_vencimiento'])?$array_documento[6][0]['fecha_vencimiento']:'',
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-1">
                                                <?php if(isset($array_documento[6][0]['nombre'])){?>
                                                    <span id="btn-contractual" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[6][0]['nombre']?>')"></span>
                                                <?php }?>
                                            </div>
                                        </div>
										<label class="nota">Sólo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                    </div>
                                </div>

                                <div class="col-md-12 clearfix"><label>Seguro Extracontractual</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default ClassDocumento">
                                        <div class="panel-body">
                                            <div class="col-md-7">
                                                <?php               
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'extracontractual',
                                                        'id' => 'extracontractual',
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
                                            </div>
                                            <div class="col-md-4">
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fecha_vencimiento_extracontractual',
                                                        'id' => 'fecha_vencimiento_extracontractual',
                                                        // 'type' => DatePicker::TYPE_INPUT,
                                                        'value' => isset($array_documento[7][0]['fecha_vencimiento'])?$array_documento[7][0]['fecha_vencimiento']:'',
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-1">
                                                <?php if(isset($array_documento[7][0]['nombre'])){?>
                                                    <span id="btn-extracontractual" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[7][0]['nombre']?>')"></span>
                                                <?php }?>
                                            </div>
                                        </div>
										<label class="nota">Sólo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                    </div>
                                </div>

                                <div class="col-md-12 clearfix"><label>Otros documentos</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                            <div class="col-md-12 table-responsive" style="overflow-x:auto;">
                                                <table id="lista_documentos" class="table table-bordered table-condensed table-striped table-hover">
                                                  <thead>
                                                    <tr>
                                                      <th scope="col" class="text-center">#</th>
                                                      <th scope="col"><label>Clase Documento</label></th>
                                                      <th scope="col"><label>Descripción</label></th>
													  <th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
                                                      <th scope="col" class="text-center" width="5%"></th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                        $i=1;
                                                        if(isset($array_documento[9])){
                                                            foreach ($array_documento[9] as $key => $value) {
                                                                ?>
                                                                <tr id = "<?=$value['id_documento']?>">
                                                                    <th class="text-center"><?=$i++?></th>
                                                                    <td><?=$value['documento']?></td>
                                                                    <td><?=$value['descripcion']?></td>
																	<td class="text-center"><?=$value['fecha_vencimiento']?></td>
                                                                    <th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span>
                                                                    </th>
                                                                </tr>
                                                                <?php
                                                            }
                                                        }
                                                    ?>
                                                  </tbody>
                                                </table>
                                            </div>
                                        </div>
										<label class="nota">Sólo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                    </div>  
                                </div>

                                <div class="col-md-12"><label>Responsables</label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                            <div class="col-md-12">
                                                <label>persona responsable</label>
                                                <?php
                                                    // echo"<pre>";print_r($array_conductor);
                                                    $initial = [];$data= [];
													if($array_empleados){
														foreach ($array_empleados as $key => $value) {
															$data[$key] = $value['nombre'];
															if(isset($value[1])){
																foreach ($value[1] as $key1 => $valor) {
																	$initial[] = $valor;
																} 
															}
														}
													}

                                                    echo Select2::widget([
                                                        'name' => 'id_empleado_responsable',
                                                        'id' => 'id_empleado_responsable',
                                                        'data' => $data,
                                                        'value' => isset($initial)?$initial:null,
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

                                            <div class="col-md-12 clearfix"><br></div>

                                            <div class="col-md-12">
                                                <label>persona responsable del cuidado directo</label>
                                                <?php
                                                    // echo"<pre>";print_r($array_conductor);
                                                    $initial = [];$data= [];
													if($array_empleados){
														foreach ($array_empleados as $key => $value) {
															$data[$key] = $value['nombre'];
															if(isset($value[2])){
																foreach ($value[2] as $key1 => $valor) {
																	$initial[] = $valor;
																} 
															}
														}
													}

                                                    echo Select2::widget([
                                                        'name' => 'id_empleado_cuidado',
                                                        'id' => 'id_empleado_cuidado',
                                                        'data' => $data,
                                                        'value' => isset($initial)?$initial:null,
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

                                            <div class="col-md-12 clearfix"><br></div>

                                            <div class="col-md-12">
                                                <label>personas autorizadas al uso temporal</label>
                                                <?php
                                                    // echo"<pre>";print_r($array_conductor);
                                                    $initial = [];$data= [];
													if($array_empleados){
														foreach ($array_empleados as $key => $value) {
															$data[$key] = $value['nombre'];
															if(isset($value[3])){
																foreach ($value[3] as $key1 => $valor) {
																	$initial[] = $valor;
																} 
															}
														}
													}

                                                    echo Select2::widget([
                                                        'name' => 'id_empleado_temporal',
                                                        'id' => 'id_empleado_temporal',
                                                        'data' => $data,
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

                                            <div class="col-md-12 clearfix"><br></div>
                                        </div>
                                    </div>
                                </div>

								<div class="col-md-12"><label>Revisión pre operacional</label></div>
								<div class="col-md-12">
									<?php
										echo Select2::widget([
											'name' => 'id_revision',
											'id' => 'id_revision',
											'data' => $array_revision,
											'value' => isset($id_revision_asociada)?$id_revision_asociada:null,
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

								<div class="col-md-12 clearfix"><br/></div>

								<div class="col-md-12"><label>Inspecciones Periódicas</label></div>
								<div class = "col-md-12">
									<?php
										$array_values_tipo_transaccion = [];
										if($model->tipoAlistamientoActivos){
											foreach($model->tipoAlistamientoActivos AS $data){
												if($data->activate == 1){
													$array_values_tipo_transaccion[] = $data->tipoAlistamiento->id_tipo_alistamiento;
												}
											}
										}

										echo Select2::widget([
											'name' => 'id_tipo_alistamiento',
											'id' => 'id_tipo_alistamiento',
											'data' => $array_clase_alistamiento,
											'value' => isset($array_values_tipo_transaccion)?$array_values_tipo_transaccion:null,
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
							<?php }?>
                        </div>
                    <?php ActiveForm::end(); ?>

					<!-- iFrame oculto para manejar la descarga -->
					<iframe id="downloadFrame" style="display: none;"></iframe>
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

    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4>VER DOCUMENTO</h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();

    Modal::begin([
        'header'=>'<h4>DUPLICAR ACTIVO</h4>',
        'footer'=>'<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button><button id="realizarClonacion" name="guardarEstado" onclick ="Clonar()" class="btn btn-primary">duplicar activo</button>',
        'id'=>'dataClonacion',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
        $items = [];
        foreach (Yii::$app->params['array_campos_activo'] as $key => $value) {
           $items[] = ['content'=>$key];
        }
    ?>
        <table width="95%">
            <tr><th><label><?=$model->getAttributeLabel('codigo')?></label></th></tr>
            <tr>
                <td align="left"><input type="text" id="codigo" class="form-control ClonarRequerido"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></td>
            </tr>
            <tr><th><label><?=$model->getAttributeLabel('nombre')?></label></th></tr>
            <tr>
				<td><input type="text" id="nombre" class="form-control"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></td>
			</tr>
            <tr><th><label><?=$model->getAttributeLabel('id_calidad_repuesto')?></label></th></tr>
            <tr><td>
                <?=Select2::widget([
					'id' => 'id_calidad_repuesto',
					'name' => 'id_calidad_repuesto',
					'data' => $array_calidad_repuesto,
					'options' => [
						'multiple' => false, 
						'placeholder' => 'Seleccione ...',
						'class' => 'form-control ClonarRequerido',
						'titulo' => $value['id_calidad_repuesto'],
					],
					'pluginOptions' => [
						'allowClear' => false
					],
				]);
				?>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
			</td></tr>
            <tr><th><br><div id = "error" class="alert alert-danger hide" role="alert"></div></th></tr>
        </table>
    <?php
    Modal::end();

    Modal::begin([
        'header'=>'<h4 class="modal-title"><label>Descargar Información</label></h4>',
        'footer'=>'
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
			<button type="button" id="exportaData" name="exportaData" onclick ="descargaExcel()" class="btn btn-primary">Descargar</button>
		',
        'id'=>'ModalDescarga',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
		?>
			<div class="modal-body">
				<div class = "row">
					<div class="col-md-12">
						<h5><label>Marque lo que desea descargar</label></h5>
						<p><label><input type="checkbox" name = "data_descarga1" id = "data_descarga1" value="1" class="data_descarga" checked onclick="return false;"><span>Información</span></label></p>
						<p><label><input type="checkbox" name = "data_descarga2" id = "data_descarga2" value="2" class="data_descarga"><span>Documentación vigente</span></label></p>
						<p><label><input type="checkbox" name = "data_descarga3" id = "data_descarga3" value="3" class="data_descarga"><span>Documentación histórica</span></label></p>
						<p><label><input type="checkbox" name = "data_descarga4" id = "data_descarga4" value="4" class="data_descarga"><span>Tareas Ejecutadas</span></label></p>
						<p><label><input type="checkbox" name = "data_descarga5" id = "data_descarga5" value="5" class="data_descarga"><span>Reportes Incidentes/Accidentes</span></label></p>
					</div>
				</div>
				<div class = "row"><div id = "error" class="alert alert-danger hide" role="alert"></div></div>
			</div>
		<?php
    Modal::end();
?>
<script type="text/javascript">
    var titulo_msj = '<label>CREACIÓN ACTIVO</label>';
    var elementosp = <?=($indicep?$indicep:1)?>;
    var elementoss = <?=($indices?$indices:1)?>;
    var array_tipo_activo = <?php echo json_encode($array_tipo_activo)?>;
    var array_marcas_parte = <?php echo json_encode($array_marcas_parte)?>;
	var array_documentos = <?php echo json_encode($array_documento)?>;
    $(function() {
		$('div.tab-content input').attr('disabled', true);
		$('div.tab-content select').attr('disabled', true);
		$('div.tab-content textarea').attr('disabled', true);

        $('#activo-id_estructura_arbol').val('<?=$id_nodo_padre?>').trigger('change');
        $("#NFuncionP").click(function() {
            data = [];
            var valido = 'S';
            var respuesta = validarCampos('P');
            if(respuesta){
                valido = 'N';
            }

            if(valido == 'S'){
                var cadena = '<div id='+elementosp+'>';
                cadena+= '<div class="col-md-12 clearfix"><span onclick="QFuncion(this)" data-id = "'+elementosp+'" class=" btn btn-danger btn-sm glyphicon glyphicon-remove text-danger btn" title="Eliminar función primaria" aria-hidden="true" style="position: absolute; right: -11px; top: -15px;"></span></div>';
                cadena+= '<div class = "col-md-12"><h3 style="position: absolute;left: -10px;top: 7px;">'+(elementosp)+'.</h3>';
                cadena+= '<label>descripción</label><input type="text" id="funcion_primaria'+elementosp+'" class="form-control claseFuncionP" name="funcion_primaria'+elementosp+'" placeholder="Digite ..." style="form-control claseFuncionP"></div>';
                cadena+= '<div class="col-md-12 clearfix"><hr></div>';
                cadena+= '</div>';
                $("#DivFuncionesP").append(cadena);

                elementosp++;
            }else{
                data['msg'] = respuesta;
                lanzaRespuesta(titulo_msj, data);
            }
        });

        $("#NFuncionS").click(function() {
            data = [];
            var valido = 'S';
            var respuesta = validarCampos('S');
            if(respuesta){
                valido = 'N';
            }

            if(valido == 'S'){
                var cadena = '<div id='+elementoss+'>';
                cadena+= '<div class="col-md-12 clearfix"><span onclick="QFuncion(this)" data-id = "'+elementoss+'" class=" btn btn-danger btn-sm glyphicon glyphicon-remove text-danger btn" title="Eliminar función secundaria" aria-hidden="true" style="position: absolute; right: -11px; top: -15px;"></span></div>';
                cadena+= '<div class = "col-md-12"><h3 style="position: absolute;left: -10px;top: 7px;">'+(elementoss)+'.</h3>';
                cadena+= '<label>descripción</label><input type="text" id="funcion_secundaria'+elementoss+'" class="form-control claseFuncionS" name="funcion_secundaria'+elementoss+'" placeholder="Digite ..." style="form-control claseFuncionS"></div>';
                cadena+= '<div class="col-md-12 clearfix"><hr></div>';
                cadena+= '</div>';
                $("#DivFuncionesS").append(cadena);

                elementoss++;
            }else{
                data['msg'] = respuesta;
                lanzaRespuesta(titulo_msj, data);
            }
        });
    });

    function Capturardatos(){
        $("#dataClonacion input").prop('disabled', false);
        $("textarea").prop('disabled', true);
        $("select").prop('disabled', true);

        $('#dataClonacion').modal('show');
        $('#panelorigen').css('min-height', '200px');
        $('#paneldestino').css('min-height', '200px');

		$("#id_calidad_repuesto").prop('disabled', false);
    }

    function Clonar(){
        var $btn = $('#realizarClonacion').button('loading');
        $('#error').addClass('hide');
        $('#error').html('');
        $(".ClonarRequerido").each(function() {
            if(!$(this).val()){
                $('#error').removeClass('hide');
                $('#error').html('<label><b>Error!</b> DIGITE LOS CAMPOS OBLIGATORIOS</label>');
                $btn.button('reset');
                return false;
            }
        });

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=activo%2Fclonacionactivo'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {
				'id': '<?=$model->id_activo?>', 
				'codigo': $("#codigo").val(), 
				'nombre': $("#nombre").val(), 
				'id_calidad_repuesto': $("#id_calidad_repuesto").val()
			},
            success: function (resp) {
                if(resp == 1){
                    $btn.button('reset');
                    $('#error').removeClass('hide');
                    $('#error').html('<label>EL ACTIVO CON ESE <b>CÓDIGO</b> QUE DESEA DUPLICAR YA EXISTE</label>');
                    return false;
                }else{
                    if(resp == -1){
                        $('#codigo').focus();
                        $('#error').removeClass('hide');
                        $('#error').html('<label>DEBE DIGITAR EL <b>CÓDIGO</b> DEL ACTIVO A DUPLICAR</label>');
                        return false;
                    }else{
						if(resp == 2){
							$('#error').removeClass('hide');
							$('#error').html('<label>REVISE LA INFORMACIÓN DE LA MARCA DEL ACTIVO A DUPLICAR</label>');
						} else {
							$('#error').addClass('hide');
							$('#error').html('');
							$('#dataClonacion').modal('hide');

							data = [];
							data['success'] = 1;
							data['msg'] = '<label>SE DUPLICO CORRECTAMENTE EL ACTIVO. <b><em>SE CREA EL ACTIVO CÓDIGO '+$("#codigo").val()+'</em></b></label>';
							$('#loading').addClass('hide');
							lanzaRespuesta('<label>DUPLICAR ACTIVO</label>', data, false);
							$("#BtnCerrar").attr('onclick', 'verlistado()');
						}
                    }
                }
            }
        });
    }

    function verlistado(){
        $('#loading').removeClass('hide');
        var url = '<?php echo Yii::$app->request->baseUrl.'/index.php?r=activo'?>'
        $(location).attr('href',url);
    }

    function verdocumento(id){
        var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/vehiculos/'+id;
        $("#visor").remove();
        $("#visor_pdf").remove();
        $("#bodyvisor_archivo").append('<img id="visor" name="visor" style="height: 100%; width: 100%">');
        $("#visor").error(function() {
            $("#visor").hide();
            $("#bodyvisor_archivo").append('<embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>');
            $("#visor_pdf").attr("src", src);
        }).attr("src", src);
        $("#visor").attr("src", src);
        $("#visor_archivo").modal('show');
    }

	function abrirDescarga(){
		$('#ModalDescarga').modal('show');
	}

	function descargaExcel(){
		$("#data_descarga1").prop("checked", true); // Asegura que esté seleccionado al cargar
		var $btn = $('#exportaData').button('loading');

		let seleccionados = $(".data_descarga:checked").map(function() {
			return this.value;  // Obtiene el valor del checkbox seleccionado
		}).get();  // Convierte en array

		// console.log(seleccionados); // Muestra en consola los valores seleccionados
		$('#error').addClass('hide');
		if (seleccionados.length === 0) {
			$('#error').removeClass('hide');
			$('#error').html('<label><b>Error!</b> Seleccione el modo de descarga</label>');
			return false;
		}

		$('#loading').removeClass('hide');
		setTimeout(function () {
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl?>/index.php?r=activo%2Fpdfhojavida',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {
					id_activo: "<?=$model->id_activo?>",
					codigo: "<?=$model->codigo?>",
					placa: "<?=$model->placa?>",
					modo_descarga: seleccionados,
				},
				success: function (resp) {
					// console.log('success resp', resp);
					if (resp.status === 'ready') {
						// Descargar el archivo ZIP
						window.location.href = resp.url;

						// Esperar unos segundos antes de eliminar el archivo
						setTimeout(() => {
							$.ajax({
								url: '<?php echo Yii::$app->request->baseUrl?>/index.php?r=activo%2Feliminarchivotemporaldescarga',
								type: 'post',
								dataType: "json",
								data: { archivo_temporal: resp.archivo_temporal, archivo_descargable: resp.archivo_descargable},
								success: function (resp) {
									console.log('Archivo eliminado:', resp);
								}
							});
						}, 1000);
					}
				},
				error: function () {
					$('#error').removeClass('hide');
					$('#error').html('<label><b>Error!</b> No se pudo descarga el archivo</label>');	
				},
				complete: function () {
					// Ocultar el loader después de la descarga
					$('#loading').addClass('hide');
					$btn.button('reset');
				}
			});

			$('#ModalDescarga').modal('hide');
			$btn.button('reset');
		}, 20);
	}
</script>
