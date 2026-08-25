<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use kartik\slider\Slider;
use yii\bootstrap\Modal;


/* @var $this yii\web\View */
/* @var $model app\models\IndicadorPesv */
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
// echo"<pre>";print_r($model);die; 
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

	#div_info{
		position: relative;
		top:2px;
		float:right;
		width:250px;
		height:30px;
		word-wrap:break-word;
		justify-content: center;
		display: flex;
		align-items: center;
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
							<h6>
								<ul class="nav nav-tabs" id="myTabs1" role="tablist">
									<li role="presentation" class="active"><a href="#informacion" id="informacion-tab" role="tab" data-toggle="tab" aria-controls="informacion" aria-expanded="true">Información General</a></li>
									<li role="presentation" class=""><a href="#ubicacion" role="tab" id="ubicacion-tab" data-toggle="tab" aria-controls="ubicacion" aria-expanded="false">Ubicación</a></li>	
								</ul>
							</h6>

							<div class="row tab-content" id="myTabContent1">
								<div class="tab-pane fade active in" role="tabpanel" id="informacion" aria-labelledby="informacion-tab">
									<div class="row col-xs-12"><br/></div>

									<div class = "hide">
										<?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
										<?= $form->field($model, 'id_version_pesv')->hiddenInput(['value' => Yii::$app->user->identity->id_version_pesv]) ?>
										<?= $form->field($model, 'fecha_creacion')->hiddenInput(['value' => date('Y-m-d H:i:s')]) ?>                 
										<?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
									</div>

									<div class = "col-md-12">
										<div class="col-md-3">
											<?php
												if(($model->id_indicador_pesv!=0  || !isset($model->id_indicador_pesv)) && (empty($model->codigo) || isset($permisos[11])) && $model->default_system==0){
												echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);

												}else{
													if($model->default_system==1){
														echo Html::label('Código'.' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="No es posible editar el código de éste indicador"></span>', 'codigo');
														echo Html::label(strtoupper($model->codigo), 'codigo', ['class' => "form-control"]);
													}else{
														echo Html::label('Código'.' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Para editar el código debe tener el permiso y no ser parte del sistema"></span>', 'codigo');
														echo Html::label(strtoupper($model->codigo), 'codigo', ['class' => "form-control"]);
													}
												}
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
										<div class="col-md-9">
											<?php
												if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
												   echo $form->field($model, 'nombre')->textInput(['maxlength' => true]);
												}else{
													echo Html::label('Nombre');
													echo Html::label(strtoupper($model->nombre), 'nombre', ['class' => "form-control"]); 
												}
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
									</div>

									<div class = "col-md-12">
										<div class="col-md-12">
											<?php
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
												echo $form->field($model, 'objetivo')->textarea(['maxlength' => true]);
											}else{
												echo Html::label('Objetivo');
												echo Html::label(strtoupper($model->objetivo), 'objetivo', ['class' => "form-control",'style' =>"min-height: 50px !important; overflow-wrap: break-word"]); 
											}
											?>
										</div>
									</div>

									<div class = "col-md-12">  
										<div class = "col-md-12">  
											<?php
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
											   echo $form->field($model, 'descripcion')->textarea(['maxlength' => true]);

											}else{
												echo Html::label('Descripción');
												echo Html::label(strtoupper($model->descripcion), 'descripcion', ['class' => "form-control",'style' =>"min-height: 50px !important; overflow-wrap: break-word"]); 
											}
											?>
										</div>
									</div>

									<div class = "col-md-12">
										<div class="col-md-12">
											<?php
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
											   echo $form->field($model, 'definicion')->textInput(['maxlength' => true]);
											}else{
												echo Html::label('Definición');
												echo Html::label(strtoupper($model->definicion), 'definicion', ['class' => "form-control",'style' =>"min-height: 50px !important; overflow-wrap: break-word"]); 
											}
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
									</div>

									<div class = "col-md-12">
										<div class="col-md-6">
											<?php
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
											  echo $form->field($model, 'fuente_informacion')->textarea(['maxlength' => true]);
											}else{
												echo Html::label('Fuente Información');
												echo Html::label(strtoupper($model->fuente_informacion), 'fuente_informacion', ['class' => "form-control"]); 
											}
											?>
										</div>
										<div class="col-md-6">
											<?php 
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
											  echo $form->field($model, 'periodo_medicion')->textInput(['maxlength' => true]);
											}else{
												echo Html::label('Periodo Medición');
												echo Html::label(strtoupper($model->periodo_medicion), 'periodo_medicion', ['class' => "form-control"]); 
											}
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
									</div>

									<div class = "col-md-12">
										<div class="col-md-6">
											<?php
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
												echo $form->field($model, 'unidad_medida')->widget(Select2::classname(), [
													'data' => $array_unidad,
													'language' => 'es',
													'options' => ['placeholder' => 'Seleccione unidad de medida ...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											}else{
												echo Html::label('Unidad Medida');
												echo Html::label(strtoupper($array_unidad[$model->unidad_medida]), 'unidad_medida', ['class' => "form-control"]); 
											}
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
										<div class="col-md-2">
											<?php if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){?>
												<label for="nivel_optimo">Nivel Óptimo</label>                                     
												<div class="row">
													<?php
														$niveloptimo  = $model->nivel_optimo;
														$camposoptimo = explode("y", $niveloptimo);
													?>

													<div class="col-md-6"> <input type="text" id="nivel_optimo1" name="nivel_optimo1" value = "<?=$camposoptimo[0]?>" class="form-control" onkeyup="Classoptimo(this)" onchange="Classoptimo(this)" placeholder="Min"></div>
													<div class="col-md-6"> <input type="text" id="nivel_optimo2" name="nivel_optimo2"  value = "<?=$camposoptimo[1]?>" class="form-control" onkeyup="Classoptimo(this)" onchange="Classoptimo(this)" placeholder="Max"></div>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												 </div>
												<?=
												$form->field($model, 'nivel_optimo')->hiddenInput(['style' =>'width:0px !important; height:0px !important;' ]);
											}else{
												echo Html::label('Nivel Óptimo');
												echo Html::label(strtoupper($model->nivel_optimo), 'nivel_optimo', ['class' => "form-control"]); 
											}
											?>
										</div>

										<div class="col-md-2">
											<?php if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){?>
												<label for="nivel_aceptable">Nivel Aceptable</label>                                     
												<div class="row">
													<?php
														$nivelaceptable  = $model->nivel_aceptable;
														$camposaceptable = explode("y", $nivelaceptable);
													?>

													<div class="col-md-6"> <input type="text" id="nivel_aceptable1" name="nivel_aceptable1" value = "<?=$camposaceptable[0]?>" class="form-control" onkeyup="Classaceptable(this)" onchange="Classaceptable(this)" placeholder="Min"></div>
													<div class="col-md-6"> <input type="text" id="nivel_aceptable2" name="nivel_aceptable2"  value = "<?=$camposaceptable[1]?>" class="form-control" onkeyup="Classaceptable(this)" onchange="Classaceptable(this)" placeholder="Max"></div>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												 </div>
												 <?= $form->field($model, 'nivel_aceptable')->hiddenInput(['style' =>'width:0px !important; height:0px !important;' ]);
											}else{
												echo Html::label('Nivel Aceptable');
												echo Html::label(strtoupper($model->nivel_aceptable), 'nivel_aceptable', ['class' => "form-control"]); 
											}
											?>
										</div>

										<div class="col-md-2">
											<?php if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){?>
												<label for="nivel_insuficiente">Nivel Insuficiente</label>                                     
												<div class="row">
													<?php
														$nivelinsuficiente  = $model->nivel_insuficiente;
														$camposinsuficiente = explode(" ", $nivelinsuficiente);
													?>
													<div class="col-md-6"  class="form-control" onkeyup="Classinsuficiente(this)" onchange="Classinsuficiente(this)">
														<?php
															echo Select2::widget([
																'value' => $camposinsuficiente[0],
																'id' => 'nivel_insuficiente1',
																'name' => 'nivel_insuficiente1',
																'data' => Yii::$app->params['signo_indicador'],
																'options' => [
																	'placeholder' => 'signo ...',
																	'multiple' => false
																],
															]);
														?>
													</div>

													<div class="col-md-6"> <input type="text" id="nivel_insuficiente2" name="nivel_insuficiente2"  value = "<?=$camposinsuficiente[1]?>" class="form-control" onkeyup="Classinsuficiente(this)" onchange="Classinsuficiente(this)" placeholder="Val"></div>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												 </div>
												 <?= $form->field($model, 'nivel_insuficiente')->hiddenInput(['style' =>'width:100px !important; height:0px !important;' ]);
											}else{
												echo Html::label('Nivel Insuficiencia');
												echo Html::label(strtoupper($model->nivel_insuficiente), 'nivel_insuficiente', ['class' => "form-control"]); 
											}
											?>
										</div>
									</div>

									<div class = "col-md-12">
										<div class="col-md-4">
											<?php
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
												echo $form->field($model, 'tipo')->widget(Select2::classname(), [
													'data' => Yii::$app->params['tipo_indicador'],
													'language' => 'es',
													'options' => ['placeholder' => 'Seleccione tipo ...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											}else{
												echo Html::label('Tipo');
												echo Html::label(strtoupper(Yii::$app->params['tipo_indicador'][$model->tipo]), 'tipo', ['class' => "form-control"]); 
											}
											?>
										</div>
										<div class="col-md-8">
											<?php
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
												echo $form->field($model, 'link')->textInput(['maxlength' => true]); 
											}else{
												echo Html::label('Link');
												echo Html::label(strtoupper($model->link), 'link', ['class' => "form-control",'style' =>"min-height: 50px !important; overflow-wrap: break-word"]); 
											}
											 ?>
										</div>
									</div>

									<div class = "col-md-12">
										<div class="col-md-4">
											 <?php
												if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
													echo $form->field($model, 'automatico')->widget(Select2::classname(), [
														'data' =>  ['0'=>'Manual', '1' => 'Automático'],
														'language' => 'es',
														'options' => ['placeholder' => 'Seleccione ...'],
														'pluginOptions' => [
															'allowClear' => true
														],
													]);
												}else{
												echo Html::label('Automático');
												echo Html::label(strtoupper(['0'=>'Manual', '1' => 'Automático'][$model->automatico]), 'automatico', ['class' => "form-control"]); 
												}
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
										<div class="col-md-8">
											<?php
												echo Html::label('Perfil').'<br/>';
												echo Select2::widget([
													 'id' => 'id_perfil',
													 'name' => 'id_perfil',
													 'data' => $array_perfil,
													 'value' => isset($array_asociacionperfil)?$array_asociacionperfil:[],
													 'options' => [
														 'multiple' => true, 
														 'placeholder' => 'Seleccione ...',
														 'class' => 'form-control requerido claseNCiudad'
													 ],
													 'pluginOptions' => [
														 'allowClear' => true
													 ],
												 ]);
											?>
										</div>
									</div>

									<div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div>
									<div class="col-md-12 clearfix"></div>

									<div class = "col-md-12">
										<div class="col-md-6">
											<?php
											if($model->id_indicador_pesv!=0 || !isset($model->id_indicador_pesv)){
											echo $form->field($model, 'responsable')->textInput(['maxlength' => true]); 
											}else{
												echo Html::label('responsable');
												echo Html::label(strtoupper($model->responsable), 'responsable', ['class' => "form-control"]); 
											}
											?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>

										 <div class="col-md-3">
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
									</div>
								</div>

								<div class="tab-pane fade" role="tabpanel" id="ubicacion" aria-labelledby="ubicacion-tab">
									<div class="row col-xs-12"><br/></div>

									<div class="row col-xs-12">
										<div class="panel-body" style="min-height: 575px;">

											<div class='col-md-12 col-xs-12'>
												<div class="col-md-10 col-xs-12 text-left">
													<?php
														echo Html::label('Ubicación Actual'.' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="La selección se realiza en el árbol ubicación"></span>', '');
														echo Html::label($array_arbolubicacionindicador[$model->id_elemento],'nombreUbicacionActual',['class'=>'form-control']);
													?>
												</div>
												<div class="col-md-2 col-xs-12 text-right">
													<br/>
													<button type="button" class="btn btn-danger btn-md" onclick="quitarUbicacion()">Quitar Ubicación Actual</button>
												</div>
											</div>

											<div class='col-md-12 col-xs-12'><br/></div>

											<div class="col-md-6 col-xs-12 panel_taxonomia">
												<div class="col-md-12 col-xs-12">
													<h5 id="listado_nodo"><b><em>CREACIÓN UBICACIÓN</em></b></h5>
												</div>

												<div class="table-responsive col-md-12 col-xs-12">
													<div class="col-md-12 col-xs-12"><br/></div>

													<div class="col-md-12 col-xs-12 text-right">
														<?= Html::Button('nueva ubicación', ['id' => 'nuevanodo',  'class' => 'btn btn-default btn-sm']) ?>
													</div>

													<div class="col-md-12 col-xs-12">
														<?php
															echo Html::label('Nombre',"").'<br/>';
															echo Html::textInput('nombre', $value, ['id'=> 'nombre', 'class' => 'form-control', 'placeholder' => 'Digite ...', 'aria-required'=> '']);
														?>
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
													</div>

													<div class="col-md-12 col-xs-12"><br/></div>

													<div class="col-md-12 col-xs-12">
														<?php
															echo Html::label('Ubicación Padre',"").' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="si se deja sin selección. Tomará como padre el nodo raíz del árbol ubicación"></span>';
															echo Select2::widget([
																'id' => 'id_padre',
																'name' => 'id_padre',
																'data' => $array_marca,
																'value' => $array_primera_marca['id_marca'],
																'language' => 'es',
																'size' => Select2::SMALL,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'class' => 'requerido claseCreacion',
																	'data-id' => 'id_padre',
																	'aria-required'=> "",
																	'titulo' => '',
																	'tab' => 'Creación',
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

													<div class="col-md-12 col-xs-12"><br/></div>

													<div class="col-md-12 col-xs-12">
														<?php
															echo Html::label('Estado',"").'<br/>';
															echo Select2::widget([
																'id' => 'estado',
																'name' => 'estado',
																'data' => Yii::$app->params['estado_registro'],
																// 'value' => $array_primera_marca['id_marca'],
																'language' => 'es',
																'size' => Select2::SMALL,
																'options' => [
																	'placeholder' => 'Seleccione ...',
																	'class' => 'requerido claseCreacion',
																	'data-id' => 'estado',
																	'aria-required'=> "",
																	'titulo' => '',
																	'tab' => 'Creación',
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

													<div class="col-md-12 col-xs-12"><br/></div>

													<div class="col-md-12 col-xs-12 hide">
														<?php
															echo Html::label('Id',"").'<br/>';
															echo Html::hiddenInput('id', $value, ['id'=> 'id', 'class' => 'form-control', 'readOnly'=> 'true']);
														?>
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
													</div>

													<?php if(isset($permisos[2]) && isset($permisos[3])){?>
														<div class="col-md-3 col-xs-12 text-right">
															<?= Html::Button('Crear Ubicación', ['id' => 'guardar',  'style' =>'display:block' ,'class' => 'btn btn-primary']) ?>
														</div>
													<?php }?>

													<?php if(isset($permisos[3])){?>
														<div class="col-md-3 col-xs-12 text-right">
															<?= Html::Button('Eliminar Ubicación', ['id' => 'eliminar',  'style' =>'display:block' ,'class' => 'btn btn-xs btn-danger']) ?>
														</div>	
													<?php }?>
													<div class="col-md-12 col-xs-12"><br/></div>
												</div>
											</div>

											<div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 560px !important; min-height: 560px !important;max-width: 100%">
												<div id = "div_info" class="label label-warning">
													Dar doble click en el nodo del árbol<br/>ubicación para editar la ubicación.
												</div>

												<div class="col-md-12 col-xs-12 text-right">
													<h6>
														<div class="col-md-7 col-xs-12"></div>

														<div class="col-md-2 col-xs-12">
															<span class='label' style="background: #cccccc; color:#000000;padding: 4px 4px;">UBICACIÓN NO PERMITIDA</span>
														</div>
														
														<div class="col-md-1 col-xs-12"></div>

														<div class="col-md-2 col-xs-12">
															<span class='label' style="background: #840002; color: #FFFFFF;padding: 4px 4px;">UBICACIÓN INACTIVA</span>
														</div>
													</h6>
												</div>
												<div class='col-md-12 col-xs-12'><br/></div>

												<div class='col-md-12 col-xs-12'>
													<?php
														echo Html::label('Ubicación Seleccionada'.' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="La selección se realiza en el árbol ubicación"></span>', '');
														echo Html::label(null, 'nombreUbicacion',['class'=>'form-control']);
													?>
												</div>

												<div class='col-md-12 col-xs-12'><br/></div>

												<h5><b><em>Ubicación</em></b></h5>
												<div class='row col-md-12 col-xs-12'>
													<div class='col-md-12 col-xs-12'>
														<input type="text" id="w1_q" value="" class="input form-control" placeholder = "DIGITE UBICACIÓN BUSCAR">
													</div>
												</div><br/>

												<div class='col-md-12 col-xs-12'>
													<?php
														// http://yiidreamteam.com/yii2/jstree
														// https://github.com/vakata/jstree#dnd
														// https://www.jstree.com/api/#/?q=.jstree%20Event&f=move_node.jstree
														// https://www.npmjs.com/package/jstree#populating-the-tree-using-ajax-and-lazy-loading-nodes
														// https://gist.github.com/russianlagman/f0a891782010d4a4649d
														echo \yiidreamteam\jstree\JsTree::widget([
															'containerOptions' => [
																'class' => 'data-tree',
																'id' => 'arbol_ubicacion_indicadores'
															],
															'jsOptions' => [
																'core' => [
																	'multiple' => false,
																	'data' => [
																		'url' => Yii::$app->request->baseUrl.'/index.php?r=indicadorpesv%2Fconsultaarbolubicacionindicadores',
																		"dataType" => "json" // needed only if you do not supply JSON headers
																	],
																	'themes' => [
																		"theme" => "default",
																		'dots' => true,
																		'icons' => true,
																	],
																	"check_callback" => false, // Las opciones del menu emergente son deshabilitadas con false
																],
																"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
																"plugins" => [ "state", "search", "json_data"],
															]
														]);
														echo Html::hiddenInput('id_ubicacion', null, ['id'=> 'id_ubicacion', 'class' => 'form-control', 'readOnly'=> 'true']);
													?>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class = "col-md-12 col-xs-12"><hr/></div>
							<div class = "col-md-12 col-xs-12 text-right">
								<?= Html::submitButton('Guardar', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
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
    var titulo_msg = '<label>CREACIÓN INDICADOR</label>';
    var id_select;
    var text_select;
    var padre_select;
    var estado_select;
    var default_system;
    $(function() {
		inactivarCamposUbicacion();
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
        }

        $("label[for='indicadorpesv-nivel_optimo']").remove();
        $("label[for='indicadorpesv-nivel_aceptable']").remove();
        $("label[for='indicadorpesv-nivel_insuficiente']").remove();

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

             //validar que no haya un indicador con el mismo código
            if($("#indicadorpesv-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=indicadorpesv%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#indicadorpesv-codigo").val(), 'edicion': '<?=$model->id_indicador_pesv?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>El indicador que desea crear ya existe</label>';  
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

		$("#nuevanodo").click(function() {
			borrarCamposUbicacion();
			$('#nombre').prop('disabled',false);
			$('#id_padre').prop('disabled',false);
			$('#estado').prop('disabled',false);
			$("#guardar").show();
			$("#eliminar").hide();
			consultaListaUbicaciones();
		});

        // Busqueda en el arbol.
        var to = false;
        $('#w1_q').keyup(function () {
            if(to) { clearTimeout(to); }
            to = setTimeout(function () {
                var v = $('#w1_q').val();
                $('#arbol_ubicacion_indicadores').jstree(true).search(v);
            }, 250);
        });

        $('#arbol_ubicacion_indicadores').bind('select_node.jstree', function (e, data) {
			// console.log('select_node1', e);
			// console.log('select_node2', data);
			id_select = data.selected;
			text_select = data.node.text;
			estado_select = data.node.original.activate;
			default_system = data.node.original.default_system;
			padre_select = data.node.parent;
			// console.log('id_select', id_select);
			// console.log('text_select', text_select);

			// if(data.node.children.length > 0){
                // data['success'] = 0;
                // data['msg'] = '<label>La ubicación del indicador no es válida, ésta debe ser en un último nivel</label>';
                // lanzaRespuesta(titulo_msg, data);return false;
			// }
			
			if(data.node.original.activate == 0){
				$('#nombre').prop('disabled',false);
				$('#id_padre').prop('disabled',false);
				$('#estado').prop('disabled',false);
				consultaListaUbicaciones();

				$('#id').val(id_select).trigger('change');
				$('#nombre').val(text_select).trigger('change');
				$('#id_padre').val(padre_select).trigger('change');
				$('#estado').val(estado_select).trigger('change');
				$("#guardar").show();
				$("#eliminar").show();

                data['success'] = 0;
                data['msg'] = '<label>La ubicación no se puede asociar al indicador por estar inactiva</label>';
                lanzaRespuesta(titulo_msg, data);return false;
			}

			$('#id_ubicacion').val(id_select);	
			$("label[for='nombreUbicacion']").html(text_select);
        });

		$("#ubicacion-tab").click(function() {
			SeleccionaUbicacion('<?=$model->id_elemento?>');
		});

		$("#guardar").click(function() {
			var $btn = $(this).button('loading');
			var data = [];

            if(!$('#nombre').val()){
                data['success'] = 0;
                data['msg'] = '<label>El nombre de la ubicación es obligatorio</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if(!$('#estado').val()){
                data['success'] = 0;
                data['msg'] = '<label>El estado de la ubicación es obligatorio</label>';            
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

			setTimeout(function () {
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=indicadorpesv%2Fguardarubicacionindicador'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {
						'id': $('#id').val()
						,'nombre': $('#nombre').val()
						,'id_padre': $('#id_padre').val()
						,'estado': $('#estado').val()
					},
					success: function (resp) {
						// console.log('resp ',resp);
						$('#guardar').button('reset');
						if(resp['success'] == 0){
							lanzaRespuesta(titulo_msg, resp, false);
						}else{
							lanzaRespuesta(titulo_msg, resp, false);
							$("#BtnCerrar").attr('onclick',  'preguntarAsociacionNuevaUbicacion('+resp['id_arbol_ubicacion_indicador']+')');
							consultaListaUbicaciones(); 
							borrarCamposUbicacion();
							inactivarCamposUbicacion();
							$('#arbol_ubicacion_indicadores').jstree('refresh');
							// $('#arbol_ubicacion_indicadores').jstree('refresh_node', 'id_arbol_ubicacion_indicador');
						}
					}
				});
			}, 20);
		});

		$("#eliminar").click(function() {
			lanzaConfirmacion('<label>Ubicación indicadores</label>','<label>Esta seguro(a) que desea eliminar la la ubicación <u>'+$('#nombre').val()+'</u></label>', 'EliminarNuevaUbicacion()');
		});
	});

    $('#arbol_ubicacion_indicadores').on('open_node.jstree', function (e, data) {
		$('[data-toggle="tooltip"]').tooltip();
		$('[data-toggle="popover"]').popover();
    });

	function preguntarAsociacionNuevaUbicacion(id_arbol_ubicacion_indicador){
		lanzaConfirmacion('<label>Ubicación indicadores</label>','<label>Desea asociar la la ubicación creada a éste indicador</label>', 'AsociarNuevaUbicacion('+id_arbol_ubicacion_indicador+')');
	}

	function AsociarNuevaUbicacion(id_arbol_ubicacion_indicador){
		SeleccionaUbicacion(id_arbol_ubicacion_indicador);
		$('#myModal').modal('hide');
	}

	function EliminarNuevaUbicacion(){
		var $btn = $(this).button('loading');
		var data = [];
		setTimeout(function () {
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=indicadorpesv%2Feliminarubicacionindicador'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {
					'id': $('#id').val()
					,'nombre': $('#nombre').val()
					,'id_padre': $('#id_padre').val()
					,'estado': $('#estado').val()
				},
				success: function (resp) {
					// console.log('resp ',resp);
					$('#eliminar').button('reset');
					if(resp['success'] == 0){
						lanzaRespuesta(titulo_msg, resp, false);
					}else{
						lanzaRespuesta(titulo_msg, resp, false);
						consultaListaUbicaciones(); 
						borrarCamposUbicacion();
						inactivarCamposUbicacion();
						$('#arbol_ubicacion_indicadores').jstree('refresh');
					}
				}
			});
		}, 20);
	}

    function Classoptimo(obj){
        console.log(obj);
        if($.trim($('#nivel_optimo1').val()) && $.trim($('#nivel_optimo2').val())){
            $('#indicadorpesv-nivel_optimo').val($('#nivel_optimo1').val()+' y '+$('#nivel_optimo2').val());
            $('#indicadorpesv-nivel_optimo').focus();
            $('#indicadorpesv-nivel_optimo').blur();
        } else{
            $('#indicadorpesv-nivel_optimo').val('');
            $('#indicadorpesv-nivel_optimo').focus();
            $('#indicadorpesv-nivel_optimo').blur();
        }
        $('#'+obj.id).focus();
    }

    function Classaceptable(obj){
        if($.trim($('#nivel_aceptable1').val()) && $.trim($('#nivel_aceptable2').val())){
            $('#indicadorpesv-nivel_aceptable').val($('#nivel_aceptable1').val()+' y '+$('#nivel_aceptable2').val());
            $('#indicadorpesv-nivel_aceptable').focus();
            $('#indicadorpesv-nivel_aceptable').blur();
        } else{
            $('#indicadorpesv-nivel_aceptable').val('');
            $('#indicadorpesv-nivel_aceptable').focus();
            $('#indicadorpesv-nivel_aceptable').blur();
        }
        $('#'+obj.id).focus();
    }

    function Classinsuficiente(obj){
        if($.trim($('#nivel_insuficiente1').val()) && $.trim($('#nivel_insuficiente2').val())){
            $('#indicadorpesv-nivel_insuficiente').val($('#nivel_insuficiente1').val()+' '+$('#nivel_insuficiente2').val());
            $('#indicadorpesv-nivel_insuficiente').focus();
            $('#indicadorpesv-nivel_insuficiente').blur();
        } else{
            $('#indicadorpesv-nivel_insuficiente').val('');
            $('#indicadorpesv-nivel_insuficiente').focus();
            $('#indicadorpesv-nivel_insuficiente').blur();
        }
        $('#'+obj.id).focus();
    }

	// Se selecciona ubicacion actual del indicador
	function SeleccionaUbicacion(id_elemento){
		const tree = $('#arbol_ubicacion_indicadores').jstree(true); // Obtiene la instancia del árbol
		if (tree) {
			console.log('deselect_all')
			tree.deselect_all(); // Deselecciona todos los nodos

			console.log('select_node')
			tree.select_node(id_elemento); // Selecciona el nodo
		} else {
			console.error('El árbol no está inicializado.');
		}

		// Si no hay nodo seleccionado en el arbol. No se carga el campo a enviar
		if(!id_elemento){
			$('#id_ubicacion').val(null);	
			$("label[for='nombreUbicacion']").html(null);
		}
	}

	// Se quita ubicacion actual del indicador
    function quitarUbicacion(){
		const tree = $('#arbol_ubicacion_indicadores').jstree(true); // Obtiene la instancia del árbol
		if (tree) {
			tree.deselect_all(); // Deselecciona todos los nodos
		}		

		$('#id_ubicacion').val(null);	
		$("label[for='nombreUbicacion']").html(null);
		$("label[for='nombreUbicacionActual']").html(null);
    }

	function inactivarCamposUbicacion(){
		$('#nombre').prop('disabled',true);
		$('#id_padre').prop('disabled',true);
		$('#estado').prop('disabled',true);
		$("#guardar").hide();
		$("#eliminar").hide();
	}

	function borrarCamposUbicacion(){
		$('#id').val(null);	
		$('#nombre').val(null);
		$('#id_padre').val('').trigger('change');
		$('#estado').val('').trigger('change');
	}

	function consultaListaUbicaciones(){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=indicadorpesv%2Fconsultalistaubicacionesindicadores'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {},
			success: function (resp) {
				// console.log('resp ',resp);
				if(resp.success == 0){
					lanzaRespuesta(titulo_msg, resp);
				}else{
					$('#id_padre').find('option').remove().end();
					$.each(resp.data, function( index, value ) {
						let newOption = new Option(value.nombre, value.id_arbol_ubicacion_indicador, false, false);
						$('#id_padre').append(newOption).trigger('change'); // Append and refresh Select2
					});
					$('#id_padre').val(null).trigger('change');
				}
			}
		});
	}

	function cargarFormulario(){
		// alert(id_select);
		// alert(text_select);
		// alert(padre_select);
		// alert(estado_select);
		// alert(default_system);
		var data = [];
		if(default_system == 1){
			data['success'] = 0;
			data['msg'] = '<label>La ubicación del indicador no se puede editar por ser parte del sistema</label>';
			lanzaRespuesta(titulo_msg, data);return false;
		}

		$('#nombre').prop('disabled',false);
		$('#id_padre').prop('disabled',false);
		$('#estado').prop('disabled',false);
		consultaListaUbicaciones();

		$('#id').val(id_select).trigger('change');
		$('#nombre').val(text_select).trigger('change');
		$('#id_padre').val(padre_select).trigger('change');
		$('#estado').val(estado_select).trigger('change');
		$("#guardar").show();
		$("#eliminar").show();
	}
</script>

