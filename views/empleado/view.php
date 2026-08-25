<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\widgets\DateTimePicker;
use kartik\file\FileInput;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Empleado */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-empleado-comportamiento");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;
if(!isset($permisos[2]) && !isset($permisos[3])){
	exit("Acción no permitida");
}

$nro_soportes = 2;
?>
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Last-Modified" content="0">
<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<meta http-equiv="Pragma" content="no-cache">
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

	#nameUser, #passUser, #label_usuario {
		font-size: 0.8em !important;
		text-transform: none !important;
		min-height: 28px;
		height: auto !important;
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

	.imagen{
		max-width: 450px;
		max-height: 400px;
		border: #ccc dotted 2px !important;
		min-width: 100px;
		min-height: 50px;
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
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <p>
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
                        <?php							
							if(!isset(Yii::$app->params['consumo_ws_siesa']) && empty(Yii::$app->params['consumo_ws_siesa'])){
								if(isset($permisos[2])){
									echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Empleado', ['create'], ['class' => 'btn btn-default']);
								}
							}else{
								echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Empleado', null, [
									'class' => 'btn btn-default',
									// 'disabled' => 'disabled',
									'class' => 'btn btn-default',
									'title' => '<label>No se puede crear un empleado. Ésto se realiza desde el sistema integrado</label>', 
									'data-placement' => 'right',
									'data-toggle' => 'tooltip',
									'data-html' => 'true',
								]);
							}
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_empleado], ['class' => 'btn btn-default']);
                            }
                        ?>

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
                    </p>

					<div class="clearfix"><br/></div>
					<?php
						$class_alert = 'alert-success';
						if(json_decode($resp_importacion_api_firebase)->success == 0){
							$class_alert = 'alert-danger';
						}

						if(json_decode($resp_importacion_api_firebase)->success == 2){
							$class_alert = 'alert-warning';
						}
					?>
					<?php if($resp_importacion_api_firebase){?>
					<div class="alert <?=$class_alert?>" role="alert"><label>
						<span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
						<?=json_decode($resp_importacion_api_firebase)->msg?></label>
					</div>
					<?php }?>

					<?php $form = ActiveForm::begin([
						'options'=>['id' => 'FormActivo', 'enctype'=>'multipart/form-data'] // important
					]); ?>
						<div class= "hide">
							<?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
							<?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
						</div>

						<!-- Nav tabs -->
						<ul class="nav nav-tabs" id="myTabs">
							<li role="presentation" class="active"><a href="#informacionbasica">1. Información Básica</a></li>
							<?php
								if(isset($permisos[41])){
									?><li role="presentation"><a href="#informacionpersonal">2. Informacion personal</a></li><?php
								}
								if(isset($permisos[42])){
									?><li role="presentation"><a href="#licencia">3. Licencia Conducción</a></li><?php
								}
								if(isset($permisos[43]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?><li role="presentation"><a href="#contrato">4. Contrato</a></li><?php
								}
								if(isset($permisos[44]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana2 = 2;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana2];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[45]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana3 = 3;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana3];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[46]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana4 = 4;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana4];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[47]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana5 = 5;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana5];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[48]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana6 = 6;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana6];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[49]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana7 = 7;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana7];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[50]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana8 = 8;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana8];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[51]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana9 = 9;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana9];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[52]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana10 = 10;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana10];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[53]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana11 = 11;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana11];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[54]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana12 = 12;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana12];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[55]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana13 = 13;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana13];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[56]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){
									?>
										<li role="presentation">
											<?php
												$id_pestana1 = 1;
												$name = Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana1];
											?>
											<a href="#<?=$name?>"><?=str_replace('-','. ',str_replace('_',' ',$name))?></a>
										</li>
									<?php
								}
								if(isset($permisos[70])){
									?>
										<li role="presentation">
											<a href="#polivalencia">18. Matriz Polivalencia</a>
										</li>
									<?php
								}
								if(isset($permisos[57])){
									?>
										<li role="presentation">
											<a href="#accesso">19. Alertas y Accesos</a>
										</li>
									<?php
								}
							?>
						</ul>

						<!-- Tab panes -->
						<div class="tab-content">
							<div role="tabpanel" class="tab-pane active" id="informacionbasica">
								<div class="col-md-12 col-xs-12 text-center">
									<h4><span class="label label-info"><label style = "width:100%">1. Información Básica</label></span></h4><br/>
								</div>
								<div class="col-md-4 col-xs-12 text-center">
									<div class="col-md-10 col-xs-12">
										<?php
											echo $form->field($model, 'foto')->hiddenInput();
											$array_archivos = [];$array_imagenes=[];
											if(isset($model->foto) && !empty($model->foto)){
												$array_archivos[] = array(
													'caption' => trim($model->foto),
													// 'width' => '120px',
													'showDelete' => true,
													'showRemove' => false,
												);
												$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/empleados/'.$model->foto;
											} 

											echo FileInput::widget([
												'name' => 'foto',
												'options'=>[
													'enctype' => 'multipart/form-data',
													'multiple'=>false,
												],
												'language' => 'es',
												'pluginOptions' => [
													'maxFileSize'=> Yii::$app->params['maxFileSize'],
													'previewClass' => "bg-warning",
													'initialPreview' => $array_imagenes,
													'initialPreviewConfig' => $array_archivos,
													'overwriteInitial'=>true,
													'minFileCount' => 0,
													'maxFileCount' => 1,
													'showCaption' => false,
													'showUpload' => false,
													'showRemove' => false,
													'showDelete' => false,
													'browseClass' => 'btn btn-primary btn-block',
													'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
													'browseLabel' =>  'Seleccione foto',
													'initialPreviewAsData'=> true,
													'allowedFileExtensions' => ["jpg", "png","jpeg"],
												],
												'pluginEvents'=>[
												   "fileloaded" => "function(event, file, previewId, index, reader) {
														$('#enviar').removeAttr('disabled');
													}",
												   'fileerror'=>'function(event, data, msg) {
														$("#enviar").attr("disabled","disabled");
													}'
												],
											]);
										?>
									</div>
								</div>
								<div class="col-md-8 col-xs-12">
									<div class="col-md-12 col-xs-12"><br/></div>
									<div class="col-md-4 col-xs-12">
										<?php
											if(isset($model->tipo_identificacion)){
												echo "<label><b>Tipo Identificación</b></label>";
												echo "<label class='form-control'>".$array_tipo_documento[$model->tipo_identificacion]."</label>";
											}
											else{
												echo $form->field($model, 'tipo_identificacion')->widget(Select2::classname(), [
													'data' => $array_tipo_documento,
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione tipo identificación ...',
														'titulo' => $model->getAttributeLabel('tipo_identificacion'),
														'tab' => 'información básica',
													],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											}
										?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
									<div class="col-md-4 col-xs-12">
										<?php
										//// validarDocumento()
											if($model->nro_identificacion){
												echo "<label><b>Nro Identificación</b></label>";
												echo "<label class='form-control'>".$model->nro_identificacion."</label>";
											}else{
												echo $form->field($model, 'nro_identificacion')->textInput([
														'onblur' => 'validarDocumento()',
														'maxlength' => true,
														'titulo' => $model->getAttributeLabel('nro_identificacion'),
														'tab' => 'información básica',
													]);
											}
										?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
									<div class="col-md-4 col-xs-12">
										<?php
											if(empty($model->codigo) || isset($permisos[11])){
												echo $form->field($model, 'codigo')->textInput([
													'maxlength' => true,
													'class' => 'form-control',
													'data-id' => 'codigo',
													'titulo' => $model->getAttributeLabel('codigo'),
													'tab' => 'información básica',
													'aria-required' => "true",
													'aria-invalid' => "true",
												]);
											}else{
												echo "<b>Código</b>";
												echo "<label id='empleado-codigo' class='form-control'>".$model->codigo."</label>";
											}
										?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
									<div class="col-md-12 col-xs-12 clearfix"></div>
									<div class="col-md-6 col-xs-12">
										<?= $form->field($model, 'nombre')->textInput([
											'maxlength' => true,
											'titulo' => $model->getAttributeLabel('nombre'),
											'tab' => 'información básica',
										]); ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
									<div class="col-md-6 col-xs-12">
										<?= $form->field($model, 'apellido')->textInput([
											'maxlength' => true,
											'titulo' => $model->getAttributeLabel('apellido'),
											'tab' => 'información básica',
										]); ?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
									<div class="col-md-6 col-xs-12">
										<?= $form->field($model, 'id_genero')->widget(Select2::classname(), [
												'data' => $array_genero,
												'language' => 'es',
												'options' => [
													'placeholder' => 'Seleccione genero ...',
													'titulo' => $model->getAttributeLabel('id_genero'),
													'tab' => 'información básica',
												],
												'pluginOptions' => [
													'allowClear' => true
												],
											]);
										?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
									<div class="col-md-6 col-xs-12">
										<?= $form->field($model, 'fecha_ingreso')->widget(DatePicker::classname(), [
											'options' => [
												'placeholder' => 'Seleccione fecha ingreso',
												'titulo' => $model->getAttributeLabel('fecha_ingreso'),
												'tab' => 'información básica',
											],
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
													$('#empleado-fecha_retiro').val('');
													$('#empleado-fecha_retiro').parent().kvDatepicker('setStartDate',$('#empleado-fecha_ingreso').val());
												}"
											]
										]);
										?>
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
									<div class="col-md-12 col-xs-12 clearfix"></div>
									<div class="col-md-12 col-xs-12 clearfix"></div>
									<div class = "col-md-3">
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										<?=$form->field($model, 'is_funcionario')->widget(Select2::classname(), [
												'data' => ['0'=> 'NO','1'=> 'SI'],
												'language' => 'es',
												'options' => [
													'placeholder' => 'Seleccione ...',
													'titulo' => $model->getAttributeLabel('is_funcionario'),
													'tab' => 'información básica',
													'aria-required' => "true",
													'aria-invalid' => "true",
												],
												'pluginOptions' => [
													'allowClear' => true
												],
											])->label($model->getAttributeLabel('Es funcionario').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="¿Empleado comporta como funcionario?"></span>');
										?>
									</div>
									<div class="col-md-3 col-xs-12">
										<?php
											if($array_ahijados){
												echo '<label>'.$model->getAttributeLabel('activate').'</label>';
												echo '&nbsp<label><span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Este empleado es padrino. Para inactivarlo es necesario que no tenga ahijados."></span></label>';
												echo '<label class = "form-control">'.Yii::$app->params['estado_parte'][$model->activate].'</label>';
												echo '<br/>';
											}else{
												if($model->id_empleado == Yii::$app->user->identity->empleado_id){
													echo '<label>'.$model->getAttributeLabel('activate').'</label>';
													echo '&nbsp<label><span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="No se puede cambiar de estado del empleado de la sessión actual, es decir del empleado de ésta sesión."></span></label>';
													echo '<label class = "form-control">'.Yii::$app->params['estado_parte'][$model->activate].'</label>';
													echo '<br/>';
												}else{
													if(!isset(Yii::$app->params['consumo_ws_siesa']) && empty(Yii::$app->params['consumo_ws_siesa'])){
														echo $form->field($model, 'activate')->widget(Select2::classname(), [
															'data' => Yii::$app->params['estado_registro'],
															'language' => 'es',
															'options' => [
																'placeholder' => 'Seleccione estado ...',
																'titulo' => $model->getAttributeLabel('activate'),
																'tab' => 'informacion básica',
															],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													}else{
														echo '<label>'.$model->getAttributeLabel('activate').'</label>';
														echo '&nbsp<label><span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="El cambio de estado se debe realizar desde el sistema integrado SIESA"></span></label>';
														echo '<label class = "form-control">'.Yii::$app->params['estado_parte'][$model->activate].'</label>';
														echo '<br/>';
													}
												}
											}
										?> 
										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									</div>
								</div>
							</div>

							<?php if(isset($permisos[41])){ ?>
								<div role="tabpanel" class="tab-pane" id="informacionpersonal">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%">2. Información Personal</label></span></h4><br/>
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="col-md-3 col-xs-12">
											<?= $form->field($model, 'fecha_nacimiento')->widget(DatePicker::classname(), [
												'value' => date('Y-m-d'),
												'options' => ['placeholder' => 'Seleccione fecha nacimiento...'],
												'readonly' => true,
												'language' => 'es',
												'pluginOptions' => [
													'autoclose'=>true,
													'format' => 'yyyy-mm-dd',
													'todayHighlight' => true,
													'endDate' => '-18y',
												],
											]);
											?>
										</div>
										<div class="col-md-6 col-xs-12">
											<?php
												echo $form->field($model, 'id_ciudad_nacimiento')->widget(Select2::classname(), [
													'data' => $array_ciudad,
													'language' => 'es',
													'options' => ['class' => 'requerido claseCreacion', 'placeholder' => 'Seleccione ...'],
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
										<div class="col-md-3 col-xs-12">
											<?= $form->field($model, 'direccion')->textInput(['maxlength' => true]) ?>
										</div>
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="col-md-3 col-xs-12">
											<?= $form->field($model, 'celular')->textInput() ?>
										</div>								

										<div class="col-md-3 col-xs-12">
											<?= $form->field($model, 'telefono')->textInput() ?>
										</div>
										<div class="col-md-6 col-xs-12">
											<?= $form->field($model, 'correo_electronico')->textInput(['maxlength' => true]) ?>
										</div>

									</div>
									<div class="col-md-12 col-xs-12">
										<div class="col-md-2 col-xs-12">
											<?php
												echo $form->field($model, 'id_grupo_sanguineo')->widget(Select2::classname(), [
													'data' => $array_grupo_sanguineo,
													'language' => 'es',
													'options' => ['class' => 'requerido claseCreacion', 'placeholder' => 'Seleccione ...'],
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
										<div class="col-md-2 col-xs-12">
											<?php
												echo $form->field($model, 'id_estado_civil')->widget(Select2::classname(), [
													'data' => $array_estado_civil,
													'language' => 'es',
													'options' => ['class' => 'requerido claseCreacion', 'placeholder' => 'Seleccione ...'],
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
										<div class="col-md-4 col-xs-12">
											<?php
												echo $form->field($model, 'id_nivel_educativo')->widget(Select2::classname(), [
													'data' => $array_nivel_educativo,
													'language' => 'es',
													'options' => ['class' => 'requerido claseCreacion', 'placeholder' => 'Seleccione ...'],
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
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="col-md-12 col-xs-12 clearfix"><hr></div>
										<div class="col-md-12 col-xs-12 clearfix">
											<h5>
												<b>Información Tipo Identificación</b>
												<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="Más información sobre el tipo de identificación"></span>
											</h5>
										</div>
										<div class="col-md-12 col-xs-12">
											<div class="panel panel-default col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12"><br/></div>
												<div class="col-md-3 col-xs-12 clearfix">
													<label>Nro identificación</label>
													<?php if($model->nro_identificacion){?>
														<label class = "form-control"><?=$model->nro_identificacion?></label>
													<?php }else{?>
														<label class="form-control">
															<small class="text-warning">
																<small><em>Se digita en la pestaña 1. Información básica</em></small>
															</small>
														</label>
													<?php }?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?= $form->field($model, 'fecha_expedicion')->widget(DatePicker::classname(), [
														'value' => date('Y-m-d'),
														'options' => ['placeholder' => 'Seleccione fecha expedición...'],
														'readonly' => true,
														'language' => 'es',
														'pluginOptions' => [
															'autoclose'=>true,
															'format' => 'yyyy-mm-dd',
															'todayHighlight' => true,
															'endDate' => '0y',
														],
													]);
													?>
												</div>
												<div class="col-md-6 col-xs-12 clearfix">
													<?php
														echo $form->field($model, 'id_ciudad_expedicion')->widget(Select2::classname(), [
															'data' => $array_ciudad,
															'language' => 'es',
															'options' => ['class' => 'requerido claseCreacion', 'placeholder' => 'Seleccione ...'],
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
											</div>
										</div>
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
										<div class="col-md-12 col-xs-12 clearfix">
											<h5>
												<b>Información Contacto</b>
												<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="Información persona a la cual se pueda contactar en caso de emergencia "></span>
											</h5>
										</div>
										<div class="col-md-12 col-xs-12">
											<div class="panel panel-default col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12"><br/></div>
												<div class="col-md-6 col-xs-12 clearfix">
													<?= $form->field($model, 'nombre_contacto')->textInput() ?>
												</div>

												<div class="col-md-6 col-xs-12 clearfix">
													<?= $form->field($model, 'telefono_contacto')->textInput() ?>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="col-md-4 col-xs-12">
											<?= $form->field($model, 'anios_experiencia_conduccion')->textInput()
												->label($model->getAttributeLabel('anios_experiencia_conduccion').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="Cantidad de años de experiencia en conducción"></span>');
											?>
										</div>
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
										<div class="col-md-12 col-xs-12 clearfix">
											<h5>
												<b>Firma digital</b>
												<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-html="html" data-placement="top" data-trigger="hover" data-content="Firma digitalizada"></span>
											</h5>
										</div>
										<div class="panel panel-default col-md-12 col-xs-12 text-center">
											<br/>
											 <!-- http://www.contadordecaracteres.info/codificador-base64-online-para-incrustar-imagenes-html-css -->
											<?php
												if(TRIM($model->firma)){
													?>
														<div class = 'col-md-12 col-xs-12'>
															<img id = "Imgfirma" src="data:image/png;base64,<?=$model->firma?>" class="imagen"><br/>
															<div class = 'col-md-12 col-xs-12 clearfix'></div>
															<button type ="button" id = "BorrarImgfirma" class = "btn btn-xs btn-danger">Quitar Firma</button>
														</div>
													<?php
												}
											?>
											<div class = 'col-md-12 col-xs-12'><?php
												echo $form->field($model, 'firma')->hiddenInput()->label('');
												echo FileInput::widget([
													'name' => 'file_firma',
													'id' => 'file_firma',
													'options'=>[
														'enctype' => 'multipart/form-data',
														'multiple'=>false,
														'accept' => 'doc/*', 'file/*',
														'enableLabel' => TRUE,
													],
													'language' => 'es',
													'pluginOptions' => [
														'maxFileSize'=> Yii::$app->params['maxFileSize'],
														'overwriteInitial'=>true,
														'previewClass' => "bg-warning",
														'minFileCount' => 0,
														'maxFileCount' => 1,
														'showPreview' => false,
														'showCaption' => true,
														'showRemove' => false,
														'showUpload' => false,
														'browseClass' => 'btn btn-primary btn-block',
														'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
														'browseLabel' =>  'Seleccione firma',
														'initialPreviewAsData'=> true,		
														'allowedFileExtensions' => ["jpg", "png","jpeg"],
													]
												]);
											?></div>
											<div class = 'col-md-12 col-xs-12'><br/></div>
										</div>
									</div>
								</div>
							<?php } ?>

							<?php if(isset($permisos[42])){?>
								<div role="tabpanel" class="tab-pane" id="licencia">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%">4. Licencia Conducción</label></span></h4><br/>
									</div>
									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Licencia conducción</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class = "row text-left">
														<div class="col-md-3 col-xs-12">
															<?= $form->field($model, 'id_categoria_licencia')->widget(Select2::classname(), [
																	'data' => $array_categoria_licencia,
																	'language' => 'es',
																	'options' => ['placeholder' => 'Seleccione categoria licencia ...'],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
														</div>
														<div class="col-md-5 col-xs-12">
															<label>Licencia conducción</label>
															<?php
																echo FileInput::widget([
																	'name' => 'licencia_conduccion',
																	'id' => 'licencia_conduccion',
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
																		'showUpload' => false,
																		// 'showRemove' => false,
																		'showDelete' => false,
																		'browseClass' => 'btn btn-primary btn-block',
																		'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
																		'browseLabel' =>  'Examinar',
																		'initialPreviewAsData'=> true,
																		'allowedFileExtensions' => ["jpg", "png","jpeg","pdf"],
																	]
																]);
															?>
														</div>
														<div class="col-md-3 col-xs-12">
															<label>Fecha vencimiento</label>
															<?php
																echo DatePicker::widget([
																	'name' => 'fecha_vencimiento_licencia',
																	'id' => 'fecha_vencimiento_licencia',
																	// 'type' => DatePicker::TYPE_INPUT,
																	'options' => ['placeholder' => 'Fecha vencimiento'],
																	'language' => 'es',
																	'readonly' => true,
																	'value' => isset($array_documento[1][0]['fecha_vencimiento'])?$array_documento[1][0]['fecha_vencimiento']:'',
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
														<div class="col-md-1 col-xs-12">
															<?php if(isset($array_documento[1][0]['nombre'])){?>
																<br/><span id="btn-licencia" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[1][0]['nombre']?>')"></span>
															<?php }?>
														</div>
													</div>
													<div class = "row">
														<div class="col-md-12 col-xs-12 clearfix"><label>Restricciones de conducción</label></div>
														<div class="col-md-12 col-xs-12">
															<?php
																$initial = [];
																if(isset($array_restriccion_empleado)){
																	foreach ($array_restriccion_empleado as $key => $value) {
																		$initial[] = $key;
																	}
																}

																echo Select2::widget([
																	'name' => 'restricciones',
																	'id' => 'restricciones',
																	'data' => $array_restriccion,
																	'value' => isset($initial)?$initial:null,
																	'options' => [
																		'multiple' => true, 
																		'placeholder' => 'Seleccione restriccion ...'
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															?>
														</div> 
													</div>	
													<div class = "row text-left">
														<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
													</div>
												</div>
											</div>	
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[43]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="contrato">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%">3. Contrato</label></span></h4><br/>
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="col-md-3 col-xs-12">
											<?=$form->field($model, 'nro_contrato_actual')->textInput(['maxlength' => true]);?>
										</div>
										<div class="col-md-3 col-xs-12">
											<?= $form->field($model, 'id_tipo_contrato')->widget(Select2::classname(), [
													'data' => $array_tipo_contrato,
													'language' => 'es',
													'options' => ['placeholder' => 'Seleccione tipo contrato ...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											?>
										</div>
										<div class="col-md-6 col-xs-12">
											<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
											<?= $form->field($model, 'id_ubicacion')->widget(Select2::classname(), [
													'data' => $lista_estructura_arbol_cc,
													'language' => 'es',
													'options' => ['placeholder' => 'Seleccione centro costo ...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											?>
											<?php }?>
										</div>
										<div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-12 col-xs-12 clearfix"></div>
										<div class="col-md-4 col-xs-12"><label>Proceso</label><br>
											<?= Select2::widget([
													'id' => 'id_area',
													'name' => 'id_area',
													'data' => $array_area,
													'value' => isset($model->empleadoCargos[0]->cargo->id_area)?$model->empleadoCargos[0]->cargo->id_area:'',
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione Proceso ...',
														'class' => 'requerido',
														'data-id' => 'id_area',
														'titulo' => 'Proceso',
														'tab' => 'Contrato',
														'aria-required' => "true",
														'aria-invalid' => "true",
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
										<div class="col-md-4 col-xs-12">
											<label>Cargo <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="DEBE SELECCIONAR PRIMERO EL ÁREA"></span></label><br>
											<?php
												$array_cargo = [];
												if(isset($model->empleadoCargos[0]->cargo->id_area)){
													$array_cargo = isset($model->empleadoCargos[0]->cargo->id_area)?$array_cargo_area[$model->empleadoCargos[0]->cargo->id_area]:[];
												}

												echo Select2::widget([
													'id' => 'id_cargo',
													'name' => 'id_cargo',
													'data' => isset($cargo)?$array_cargo:[],
													'value' => isset($cargo)?$cargo:'',
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione cargo ...',
														'class' => 'requerido',
														'data-id' => 'Cargo',
														'titulo' => 'Cargo',
														'tab' => 'Contrato',
														'aria-required' => "true",
														'aria-invalid' => "true",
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

										<div class="col-md-4 col-xs-12">
											<?=Html::label($model->getAttributeLabel('id_nivel_cargo'),'',['class' => '']);?>
											<?=Html::label($model->nivelCargo->nombre,'',['class' => 'form-control']);?>
										</div>

										<div class="col-md-12 col-xs-12 clearfix"><br/></div>

										<div class="col-md-4 col-xs-12"><label>Oficio</label>
											<?= Select2::widget([
													'id' => 'id_oficio',
													'name' => 'id_oficio',
													'data' => $array_oficio,
													'value' => isset($oficio)?$oficio:'',
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione oficio ...',
														'class' => 'requerido',
														'data-id' => 'Oficio',
														'titulo' => $model->getAttributeLabel('oficio'),
														'tab' => 'Contrato',
														'aria-required' => "true",
														'aria-invalid' => "true",	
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

										<div class="col-md-4 col-xs-12">
											<?= $form->field($model, 'id_grupo_trabajo')->widget(Select2::classname(), [
													'data' => $array_grupo_trabajo,
													'language' => 'es',
													'options' => ['placeholder' => 'Seleccione grupo trabajo ...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											?>
										</div>

										<div class="col-md-12 col-xs-12 clearfix"><br/></div>

										<div class="col-md-4 col-xs-12">
											<?= $form->field($model, 'id_tipo_nomina')->widget(Select2::classname(), [
													'data' => $array_tipo_nomina,
													'language' => 'es',
													'options' => ['placeholder' => 'Seleccione Tipo Nómina ...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												]);
											?>
										</div>
										<div class="col-md-3 col-xs-12">
											<?= $form->field($model, 'valor_sueldo_basico_actual')->textInput() ?>
										</div>
									</div>
								</div>
							<?php } ?>

							<?php if(isset($permisos[44]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana2]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana2]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana2]));
									?>
									
									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Hoja de vida</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="col-md-11 col-xs-12">
														<?php
															// Control display of widget elements
															echo FileInput::widget([
																'name' => 'hojavida',
																'id' => 'hojavida',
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
																	'allowedFileExtensions' => ["pdf"],
																]
															]);
														?>
													</div>

													<div class="col-md-1 col-xs-12">
														<?php if(isset($array_documento[7][0]['nombre'])){?>
															<span class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo "onclick="verdocumento('<?=$array_documento[7][0]['nombre']?>')"></span>
														<?php }?>
													</div>
												</div>
												<label class="nota">Solo se permite archivos PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>                                
											</div>
										</div>
									<?php }?>
									
									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12"><hr/></div>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana2],
																		'value' => null,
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

															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' =>$array_clase_documento[$id_pestana2],
																		'value' => null,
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

															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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

															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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

															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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

															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana2],
																		'value' => null,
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

															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>

															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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

															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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

															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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

															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana2][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[45]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana3]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana3]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana3]));
									?>
									
									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana3],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana3],
																		'value' => null,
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

															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana3],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana3][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[46]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana4]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana4]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana4]));
									?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Exámenes ingreso</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
											  <div class="panel-body">
												<div class="col-md-1 col-xs-12"><label>Téorico</label></div>
												<div class="col-md-7 col-xs-12">
													<?php
														// Control display of widget elements
														echo FileInput::widget([
															'name' => 'examen_teorico',
															'id' => 'examen_teorico',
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
																// // 'allowedFileTypes' => ["IMAGEN"],
																'allowedFileExtensions' => ["jpg", "png","jpeg", "pdf"],
															]
														]);
													?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?php
														echo DatePicker::widget([
															'name' => 'fecha_vencimiento_teorico',
															'id' => 'fecha_vencimiento_teorico',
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
												<div class="col-md-1 col-xs-12">
													<?php if(isset($array_documento[2][0]['nombre'])){?>
														<span id="btn-teorico" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[2][0]['nombre']?>')"></span>
													<?php }?>
												</div>
												<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
												<div class="col-md-1 col-xs-12"><label>Práctico</label></div>
												<div class="col-md-7 col-xs-12">
													<?php				
														// Control display of widget elements
														echo FileInput::widget([
															'name' => 'examen_practico',
															'id' => 'examen_practico',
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
																'allowedFileExtensions' => ["jpg", "png","jpeg", "pdf"],
															]
														]);
													?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?php
														echo DatePicker::widget([
															'name' => 'fecha_vencimiento_practico',
															'id' => 'fecha_vencimiento_practico',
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
												<div class="col-md-1 col-xs-12">
													<?php if(isset($array_documento[3][0]['nombre'])){?>
														<span id="btn-practico" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[3][0]['nombre']?>')"></span>
													<?php }?>
												</div>
												<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
												<div class="col-md-1 col-xs-12"><label>Médicos</label></div>
												<div class="col-md-7 col-xs-12">
													<?php
														// Control display of widget elements
														echo FileInput::widget([
															'name' => 'examen_medicos',
															'id' => 'examen_medicos',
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
																'allowedFileExtensions' => ["jpg", "png","jpeg", "pdf"],
															]
														]);
													?>
												</div>
												<div class="col-md-3 col-xs-12">
													<?php
														echo DatePicker::widget([
															'name' => 'fecha_vencimiento_medicos',
															'id' => 'fecha_vencimiento_medicos',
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
												<div class="col-md-1 col-xs-12">
													<?php if(isset($array_documento[4][0]['nombre'])){?>
														<span id="btn-medicos" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[4][0]['nombre']?>')"></span>
													<?php }?>	
												</div>
											  </div>
											  <label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><hr/><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana4],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>													
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana4],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana4],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana4][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[47]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana5]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana5]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana5]));
									?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana5],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">							
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana5],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana5],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana5][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[48]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana6]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana6]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana6]));
									?>
									
									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana6],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana6],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana6],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana6][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[49]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana7]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana7]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana7]));
									?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana7],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana7],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana7],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana7][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[50]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana8]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana8]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana8]));
									?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana8],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana8],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana8],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana8][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[51]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana9]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana9]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana9]));
									?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana9],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana9],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana9],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana9][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[52]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana10]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana10]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana10]));
									?>
									
									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana10],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana10],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana10],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana10][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[53]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana11]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana11]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana11]));
									?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana11],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana11],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana11],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana11][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[54]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana12]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana12]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana12]));
									?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana12],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana12],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana12],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana12][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[55]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){ ?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana13]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana13]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana13]));
									?>
									<div class = "col-md-12 col-xs-12">
										<div class="col-md-4 col-xs-12">
											<?= $form->field($model, 'fecha_retiro')->widget(DatePicker::classname(), [ 
												'options' => ['placeholder' => 'Seleccione fecha retiro'],
												'readonly' => true,
												'language' => 'es',
												'pluginOptions' => [
													'format' => 'yyyy-mm-dd',
													'todayHighlight' => true,
													'autoclose' => true,
													'endDate' => date('Y-m-d'),
												],
												'pluginEvents' => [
												   "show" => "function(e) {
														// $('#empleado-fecha_retiro').parent().kvDatepicker('setStartDate',$('#empleado-fecha_ingreso').val());
													}"
												]
											]);
											?>
										</div>

										<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
											<div class="col-md-12 col-xs-12 clearfix"><label>Documentos</label></div>
											<div class = "col-md-12 col-xs-12">
												<div class="panel panel-default">
													<div class="panel-body">
														<div class="panel panel-default">
															<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
															<div class="panel-body">
																<div class="col-md-6 col-xs-12">
																	<label><small>Clase Documento</small></label>
																	<?php
																		echo Select2::widget([
																			'name' => 'c'.$nombre_campo.'1',
																			'id' => 'c'.$nombre_campo.'1',
																			'data' => $array_clase_documento[$id_pestana13],
																			'value' => null,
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
																<div class="col-md-6 col-xs-12">
																	<label><small>Descripción</small></label>
																	<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
																</div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12">
																	<label><small>Archivo</small></label>
																	<?php
																		// Control display of widget elements
																		echo FileInput::widget([
																			'id' => 'd'.$nombre_campo.'1',
																			'name' => 'd'.$nombre_campo.'1',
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
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Inicio</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'fi'.$nombre_campo.'1',
																			'id' => 'fi'.$nombre_campo.'1',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
																			'options' => ['placeholder' => 'Fecha inicio'],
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
																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Fin</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'ff'.$nombre_campo.'1',
																			'id' => 'ff'.$nombre_campo.'1',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
																			'options' => ['placeholder' => 'Fecha fin'],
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
																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Vencimiento</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'fv'.$nombre_campo.'1',
																			'id' => 'fv'.$nombre_campo.'1',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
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
															</div>
														</div>
														
														<div class="panel panel-default">
															<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
															<div class="panel-body">
																<div class="col-md-6 col-xs-12">
																	<label><small>Clase Documento</small></label>
																	<?php
																		echo Select2::widget([
																			'name' => 'c'.$nombre_campo.'2',
																			'id' => 'c'.$nombre_campo.'2',
																			'data' => $array_clase_documento[$id_pestana13],
																			'value' => null,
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
																<div class="col-md-6 col-xs-12">
																	<label><small>Descripción</small></label>
																	<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
																</div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12">
																	<label><small>Archivo</small></label>
																	<?php
																		// Control display of widget elements
																		echo FileInput::widget([
																			'id' => 'd'.$nombre_campo.'2',
																			'name' => 'd'.$nombre_campo.'2',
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
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Inicio</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'fi'.$nombre_campo.'2',
																			'id' => 'fi'.$nombre_campo.'2',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
																			'options' => ['placeholder' => 'Fecha inicio'],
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
																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Fin</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'ff'.$nombre_campo.'2',
																			'id' => 'ff'.$nombre_campo.'2',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
																			'options' => ['placeholder' => 'Fecha fin'],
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
																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Vencimiento</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'fv'.$nombre_campo.'2',
																			'id' => 'fv'.$nombre_campo.'2',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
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
															</div>
														</div>

														<div class="panel panel-default">
															<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
															<div class="panel-body">
																<div class="col-md-6 col-xs-12">
																	<label><small>Clase Documento</small></label>
																	<?php
																		echo Select2::widget([
																			'name' => 'c'.$nombre_campo.'3',
																			'id' => 'c'.$nombre_campo.'3',
																			'data' => $array_clase_documento[$id_pestana13],
																			'value' => null,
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
																<div class="col-md-6 col-xs-12">
																	<label><small>Descripción</small></label>
																	<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
																</div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12">
																	<label><small>Archivo</small></label>
																	<?php
																		// Control display of widget elements
																		echo FileInput::widget([
																			'id' => 'd'.$nombre_campo.'3',
																			'name' => 'd'.$nombre_campo.'3',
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
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Inicio</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'fi'.$nombre_campo.'3',
																			'id' => 'fi'.$nombre_campo.'3',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
																			'options' => ['placeholder' => 'Fecha inicio'],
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
																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Fin</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'ff'.$nombre_campo.'3',
																			'id' => 'ff'.$nombre_campo.'3',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
																			'options' => ['placeholder' => 'Fecha fin'],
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

																<div class="col-md-4 col-xs-12">
																	<label><small>Fecha Vencimiento</small></label>
																	<?php
																		echo DatePicker::widget([
																			'name' => 'fv'.$nombre_campo.'3',
																			'id' => 'fv'.$nombre_campo.'3',
																			// 'type' => DatePicker::TYPE_INPUT,
																			'value' => '',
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
															</div>  
														</div>		

														<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
															<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
															  <thead>
																<tr>
																	<th scope="col" width="1%" class="text-center"><label>#</label></th>
																	<th scope="col" width="30%"><label>Clase Documento</label></th>
																	<th scope="col" width="30%"><label>Descripción</label></th>
																	<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																	<th scope="col" width="5%" class="text-center"></th>
																</tr>
															  </thead>
															  <tbody>
																<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana13][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																			?>
																			<tr id = "<?=$value['id_documento']?>">
																				<th class="text-center"><?=$i++?></th>
																				<td><?=$value['documento']?></td>
																				<td><?=$value['descripcion']?></td>
																				<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																				<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																			</tr>
																			<?php
																		}
																	}
																?>
															  </tbody>
															</table>
														</div>
													</div>
													<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
												</div>
											</div>
										<?php }?>
									</div>
								</div>
							<?php } ?>

							<?php if(isset($permisos[56]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
								<div role="tabpanel" class="tab-pane" id="<?=Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana1]?>">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%"><?=str_replace('-','. ',str_replace('_',' ',Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana1]))?></label></span></h4><br/>
									</div>
									<?php
										$nombre_campo = strtolower($objetos->limpiarCaracteresEspeciales(Yii::$app->params['pestana_formulario_empleado'][1][$id_pestana1]));
									?>

									<div class="col-md-6 col-xs-12">
										<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<?=$form->field($model, 'id_padrino')->widget(Select2::classname(), [
											'data' => $array_padrinos,
											'language' => 'es',
											'options' => ['placeholder' => 'Seleccione padrino ...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
										?>
										<?php }?>
									</div>

									<div class="col-md-3 col-xs-12">
										<?php
											if(Yii::$app->params['creacion_abreviada_empleados'] == 0){
												$fecha_vigencia = date('Y-m-d H:i:s');
												// echo "<pre>";print_r($model->historialPadrinoEmpleados);
												foreach($model->historialPadrinoEmpleados AS $datahistorial){
													// echo "<pre>";print_r($datahistorial);
													if($datahistorial->activate == 1){
														$fecha_vigencia = $datahistorial->fecha_creacion;
													}
												}

												echo Html::label('Fecha Inicial Vigencia Actual <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Ésta es la fecha desde la cual comenzará a regir el '.$model->getAttributeLabel('id_padrino').' seleccionado"></span>');
												echo '<br/>';
												echo Html::label($fecha_vigencia,'',['class' => 'form-control']);
											}
										?>
									</div>

									<div class="col-md-3 col-xs-12">
										<?php
											if(Yii::$app->params['creacion_abreviada_empleados'] == 0){
												// echo "<pre>";print_r($model->novedads);
												$fecha_vigencia1 = date('Y-m-d H:i:s');
												foreach($model->novedads AS $datanovedad){
												// echo "<pre>";print_r($datanovedad);
													if($datanovedad->activate == 1){
														$fecha_ultima_novedad =$datanovedad->fecha_fin;
													}
												}

												// Si no existe padrino asociado, se permite solo fechas menores al momento de la edicion 
												if(!$model->id_padrino){
													$startDate = null;	
													$endDate = date('Y-m-d H:i:s');
												}else{
													// Se permite fecha mayores a la ultima novedad registrada. Caso tambiem aplica si no existe novedades en el empleado
													$startDate = $fecha_ultima_novedad;
													$endDate = null;
												}

												echo Html::label('Fecha Inicial Vigencia Nueva <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Ésta es la fecha desde la cual comenzará a regir el '.$model->getAttributeLabel('id_padrino').' si existe cambio"></span>');
												echo DateTimePicker::widget([
													'id' => 'fecha_nueva_vigencia', 
													'name' => 'fecha_nueva_vigencia', 
													'value' => $fecha_vigencia,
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
														'startDate' => $startDate,
														'endDate' => $endDate,
													],
													'pluginEvents' => [
													   "show" => "function(e) {
														}"
													]
												]);
											}
										?>
									</div>

									<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

									<div class="col-md-4 col-xs-12">
										<?php
											echo Html::label($model->getAttributeLabel('id_proveedor').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Este campo aplica para empleados que fueron creados desde el formulario '.$model->getAttributeLabel('id_proveedor').'"></span>','',['class' => '']);
											echo Html::label($model->proveedor->descripcion,'',['class' => 'form-control']);
										?>
									</div>

									<div class="col-md-4 col-xs-12">
										<?=$form->field($model, 'id_actor_vial')->widget(Select2::classname(), [
											'data' => $array_actor_vial,
											'language' => 'es',
											'options' => ['placeholder' => 'Seleccione actor vial ...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
										?>
									</div>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12">
											<?= $form->field($model, 'acciones_seguridad_vial')->textarea(['rows' => 6]) ?>
										</div>
									<?php }?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><hr>
											<h5>
												<b>Más Atributos</b>
												<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span>
											</h5>
										</div>
										<div class="col-md-12 col-xs-12">
											<div id="DivAtributosCre" class="panel panel-default col-md-12 col-xs-12">
												<br>
												<?php
													$array_data = [];$i=0;
													$count = count($array_atributos_clasificacion ?? []);
													if($count>0){
														foreach ($array_atributos_clasificacion as $key => $value) {
															$valor = isset($value['valor'])?$value['valor']:'';
															?>
																<div class="col-md-4 col-xs-12">
																	<?=Html::label($value['nombre']);?>
																	<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<?=$value['texto_ayuda']?>"></span>
																	<?php
																		if($value['tipo'] == 'field'){
																			echo Html::textInput('empleado_attr'.$key, $valor, ['id'=> 'empleado_attr'.$key, 'class' => 'form-control', 'placeholder' => 'Digite ...',]);
																		}
																		if($value['tipo'] == 'select'){
																			$array_opciones = [];
																			if(isset($value['opciones'])){
																				foreach ($value['opciones'] as $key1 => $data_opcion) {
																				   $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
																				}
																			}
																			echo Select2::widget([
																				'id' => 'empleado_attr'.$key,
																				'name' => 'empleado_attr'.$key,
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
																	?>
																</div>
															<?php
															$i++;
															if($i == 3){
																?><div class="col-md-12 col-xs-12 clearfix"><br/></div><?php
																$i=0;
															}
														}
													}
												?>
												<div class="col-md-12 col-xs-12 clearfix"><br/></div>
											</div>
										</div>
									<?php }?>

									<?php if(Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
										<div class="col-md-12 col-xs-12 clearfix"><hr></div>
										<div class="col-md-12 col-xs-12 clearfix"><label>Otros documentos</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 1</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'1',
																		'id' => 'c'.$nombre_campo.'1',
																		'data' => $array_clase_documento[$id_pestana1],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>1" name="<?=$nombre_campo?>1" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'1',
																		'name' => 'd'.$nombre_campo.'1',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'1',
																		'id' => 'fi'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'1',
																		'id' => 'ff'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'1',
																		'id' => 'fv'.$nombre_campo.'1',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>		

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 2</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'2',
																		'id' => 'c'.$nombre_campo.'2',
																		'data' => $array_clase_documento[$id_pestana1],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>2" name="<?=$nombre_campo?>2" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'2',
																		'name' => 'd'.$nombre_campo.'2',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'2',
																		'id' => 'fi'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'2',
																		'id' => 'ff'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'2',
																		'id' => 'fv'.$nombre_campo.'2',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>
													</div>

													<div class="panel panel-default">
														<label style= "position: relative;top: -7px;"><span class="label label-default">Documento 3</span></label>
														<div class="panel-body">
															<div class="col-md-6 col-xs-12">
																<label><small>Clase Documento</small></label>
																<?php
																	echo Select2::widget([
																		'name' => 'c'.$nombre_campo.'3',
																		'id' => 'c'.$nombre_campo.'3',
																		'data' => $array_clase_documento[$id_pestana1],
																		'value' => null,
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
															<div class="col-md-6 col-xs-12">
																<label><small>Descripción</small></label>
																<input type="text" id="<?=$nombre_campo?>3" name="<?=$nombre_campo?>3" placeholder="Descripción documento" class="form-control">
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12">
																<label><small>Archivo</small></label>
																<?php
																	// Control display of widget elements
																	echo FileInput::widget([
																		'id' => 'd'.$nombre_campo.'3',
																		'name' => 'd'.$nombre_campo.'3',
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
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Inicio</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fi'.$nombre_campo.'3',
																		'id' => 'fi'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha inicio'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Fin</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'ff'.$nombre_campo.'3',
																		'id' => 'ff'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
																		'options' => ['placeholder' => 'Fecha fin'],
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
															<div class="col-md-4 col-xs-12">
																<label><small>Fecha Vencimiento</small></label>
																<?php
																	echo DatePicker::widget([
																		'name' => 'fv'.$nombre_campo.'3',
																		'id' => 'fv'.$nombre_campo.'3',
																		// 'type' => DatePicker::TYPE_INPUT,
																		'value' => '',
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
														</div>  
													</div>

													<div class="col-md-12 col-xs-12 table-responsive" style="overflow-x:auto;">
														<table id="lista_<?=$nombre_campo?>" class="table table-bordered table-condensed table-striped table-hover">
														  <thead>
															<tr>
																<th scope="col" width="1%" class="text-center"><label>#</label></th>
																<th scope="col" width="30%"><label>Clase Documento</label></th>
																<th scope="col" width="30%"><label>Descripción</label></th>
																<th scope="col" width="10%" class="text-center"><label>Fecha vencimiento</label></th>
																<th scope="col" width="5%" class="text-center"></th>
															</tr>
														  </thead>
														  <tbody>
															<?php
																$array_documento_cargados = [];
																if($array_documento[9]){
																	foreach($array_documento[9] AS $datadocumentos){
																		if($array_clase_documento[$id_pestana1][$datadocumentos['id_clase_documento']]){
																			$array_documento_cargados[] = $datadocumentos;
																		}
																	}
																}

																$i=1;
																if(isset($array_documento_cargados)){
																	foreach($array_documento_cargados as $key => $value) {
																		?>
																		<tr id = "<?=$value['id_documento']?>">
																			<th class="text-center"><?=$i++?></th>
																			<td><?=$value['documento']?></td>
																			<td><?=$value['descripcion']?></td>
																			<td class="text-center"><?=$value['fecha_vencimiento']?></td>
																			<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span></th>
																		</tr>
																		<?php
																	}
																}
															?>
														  </tbody>
														</table>
													</div>
												</div>
												<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
											</div>
										</div>
									<?php }?>
								</div>
							<?php } ?>

							<?php if(isset($permisos[70]) && Yii::$app->params['creacion_abreviada_empleados'] == 0){?>
								<div role="tabpanel" class="tab-pane" id="polivalencia">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%">18. Matriz Polivalencia</label></span></h4><br/>
									</div>
									<?php 
										$ocultar = '';
										if(isset($model->id_empleado) && count($array_tareas_asociadas_evaluadas) > 0){
											$ocultar = 'hide';
										}
									?>
									<div id = "errorAsociacionTareas" class="alert alert-warning col-md col-xs-12 text-left <?=$ocultar?>" role="alert">
										<label>
										Para ver la tareas en ésta pestaña, se debe tener encuenta los siguiente:
										<li>1. Se debe crear primero el empleado.</li>
										<li>2. Asociar las tareas al empleado creado <em><u>(gestión rrhh - hoja vida - empleado - asociación tarea - empleado)</u></em>.</li>
										</label>
									</div>

									<div class = "col-md-12 col-xs-12">
										<div class="col-md-2 col-xs-12"><h4><?=Html::label('Tareas Asociadas');?></h4></div>
										<div class="col-md-12 col-xs-12 clearfix"><br/></div>
										<div class="col-md-12 col-xs-12">
											<div class="col-md-2 col-xs-12">
												<?= Html::label('Valor Competencia');?>
											</div>
											<div class="col-md-9 col-xs-12">
												<?=Select2::widget([
													'id' => 'vlr_competencia',
													'name' => 'vlr_competencia',
													'data' => Yii::$app->params['valor_competencia_empleado'],
													'value' => null,
													'size' => Select2::SMALL,
													'options' => [
														'multiple' => false,
														'placeholder' => 'Seleccione Valor Competencia...',
													],
													'pluginOptions' => [
														'allowClear' => true
													],
													'pluginEvents' => [
														"change" => "function() {
														}",
														"select2:select" => "function() {
														}",
														"select2:unselect" => "function() {
														}"
													],
												]);
												?>
											</div>
											<div class="col-md-1 col-xs-12">
												<?= Html::Button('Asociar', ['id' => 'asociar_vrl_competencia',  'class' => 'btn btn-xs btn-primary']) ?>
											</div>
										</div>
										<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
										<div class="col-md-12 col-xs-12 table-responsive">
											<table id = "Ttareas" class="table table-bordered table-striped">
												<thead>
													<th width = "4%" class="text-center"><label>Id Tarea</label></th>
													<th width = "30%" class="text-center"><label>Tarea</label></th>
													<th width = "30%" class="text-center"><label>Valor Competencia</label></th>
													<th width = "35%" class="text-center"><label>Soporte</label></th>
													<th width = "1%" class="text-center""><input type = 'checkbox' id = "CheckboxAllTareas" style = ''></th>
												</thead>
												<tbody>
													<?php 
													// echo "<pre>";print_r($array_tareas_asociadas_evaluadas);
													// echo count($array_tareas_asociadas_evaluadas);
														if($array_tareas_asociadas_evaluadas){
															$listatareasdoc = [];
															foreach($array_tareas_asociadas_evaluadas AS $key => $value){
																?>
																<tr id ="Fila<?=$key?>">
																	<td class="text-center"><label><?=$key?></label></td>		
																	<td><label><?=trim($value['tarea'])?></label></td>
																	<td>
																		<div class = "row">
																			<div class = "col-md-11 col-xs-12">
																				<?=Select2::widget([
																					'id' => 'vlr_competencia_'.$key,
																					'name' => 'vlr_competencia_'.$key,
																					'data' => Yii::$app->params['valor_competencia_empleado'],
																					'value' => $value['vlr_competencia'],
																					'options' => [
																						'multiple' => false,
																						'size' => Select2::SMALL,
																						'placeholder' => 'Seleccione Valor Competencia...',
																					],
																					'pluginOptions' => [
																						'allowClear' => true
																					],
																					'pluginEvents' => [
																						"change" => "function() {
																						}",
																						"select2:select" => "function() {
																						}",
																						"select2:unselect" => "function() {
																						}"
																					],
																				]);
																				?>
																				<span class="glyphicon glyphicon-asterisk text-danger" style = "position: absolute; right: 0px; top: 10px;"></span>
																			</div>
																		</div>
																	</td>
																	<td class = "text-center">
																		<div id ="divSoportes" name ="divSoportes" class="row">
																			<?php
																				for($i=0;$i<$nro_soportes;$i++){
																					?>
																						<div class="col-md-9 col-xs-12 text-center">
																							<input type="file" id="file_<?=$key.'-'.$i?>" name="file_<?=$key.'-'.$i?>" value="upload" class="classFileInput"/>
																						</div>
																						<?php if($value['archivo'][$i]){?>
																							<div class="col-md-1 col-xs-12 text-center">
																								<button type='button' 
																									class="btn btn-xs btn-info glyphicon glyphicon-eye-open" 
																									aria-hidden="true" 
																									onclick="ver_soporte(<?=$key.','.$i?>)" 
																									style="position:relative; right: 20px;"
																									data-container="body" 
																									data-toggle="popover" 
																									data-html="html" 
																									data-placement="top" 
																									data-trigger="hover" 
																									data-content="<label>Ver archivo</label>"
																								>
																								</button>
																							</div>

																							<div class="col-md-2 col-xs-12 text-center">
																								<div 
																									class="text-danger eliminararchivo text-center" 
																									style=""
																									data-container="body" 
																									data-toggle="popover" 
																									data-html="html" 
																									data-placement="top" 
																									data-trigger="hover" 
																									data-content="<label>Eliminar archivo</label>"
																								>
																									<input type="checkbox" name = "archivo_<?=$key.'-'.$i?>" id = "archivo_<?=$key.'-'.$i?>" class="CheckboxTareaEliminar" data-tarea = "<?=$key?>" data-index = "<?=$i?>" data-id = "<?=$value['archivo'][$i]['id_matriz_polivalencia_empleado_documento']?>" style="top:-4px; position:absolute; left:5px">
																									<label style="color:#ffffff;position: relative; left: 8px; top: 2px;">Eliminar</label>
																								</div>
																							</div>
																						<?php }
																				}
																			?>
																		</div>
																	</td>
																	<td class = "text-center">
																		<input type = 'checkbox' id = "CheckboxTarea-<?=$key?>" class = "CheckboxTarea" style = "">
																	</td>
																</tr>
																<?php
// echo "<pre>$key -> archivos ";print_r($value['archivo']);
																// Guardar los documentos cargados actualmente
																foreach($value['archivo'] AS $index => $datarchivo){
																	$listatareasdoc[$key][$index] = $datarchivo['id_matriz_polivalencia_empleado_documento'];
																}
															}
														}
// echo "<pre>listatareasdoc ";print_r($listatareasdoc);
													?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							<?php } ?>

							<?php if(isset($permisos[57])){ ?>
								<div role="tabpanel" class="tab-pane" id="accesso">
									<div class="col-md-12 col-xs-12 text-center">
										<h4><span class="label label-info"><label style = "width:100%">19. Alertas Y Accesos</label></span></h4><br/>
									</div>
									<div class = "col-md-12 col-xs-12">
										<div class="col-md-12 col-xs-12 clearfix"><label>Alertas</label></div>
										<div class = "col-md-12 col-xs-12">
											<div class="panel panel-default">
												<div class="panel-body">
													<div class="col-md-12 col-xs-12">
														<?php
															$initial = [];
															if(isset($array_alerta_empleado)){
																foreach ($array_alerta_empleado as $key => $value) {
																	$initial[] = $key;
																}
															}

															echo Select2::widget([
																'name' => 'alertas',
																'id' => 'alertas',
																'data' => $array_alerta,
																'value' => isset($initial)?$initial:null,
																'options' => [
																	'multiple' => true, 
																	'placeholder' => 'Seleccione alerta ...'
																],
																'pluginOptions' => [
																	'allowClear' => true
																],
															]);
														?>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-12 col-xs-12 clearfix"><hr></div>
										<?php
											$data_app = ['0' => 'Administremos','1' => 'Administremos y App Mobile'];
											$nameUser = '';
											$passUser = '';
											$valor = '';
											$app = '';
											$activate = '';
											foreach ($perfiles as $key => $value) {
												$data[$value['id_perfil']] = $value['nombre'];
												if($value['id_empleado']){
													$valor = $value['id_perfil'];
													$nameUser = $value['id_usuario'];
													$passUser = $value['password'];
													$activate = $value['activate'];
													$app = $value['app'];
												}
											}
										?>
										<div class = "col-md-12 col-xs-12">
											<h5><label>Datos Usuario</label></h5>
											<div id="panel_usuario" name="panel_usuario" class="col-md-12 col-xs-12 alert alert-info">
												<?php if(/*$model->id_empleado == Yii::$app->user->identity->empleado_id ||*/ !isset($permisos[7])
													&& !in_array(Yii::$app->user->identity->id_usuario, Yii::$app->params['creacion_usuario'])
												){
													$lectura = 'S';
													?>
													<div class = "col-md-1 col-xs-12"><label>Usuario</label></div>
													<div class = "col-md-2 col-xs-12">
														<label id = "label_usuario" class="form-control"><?=$nameUser?></label>
													</div>
													<div class = "col-md-1 col-xs-12"><label>Contraseña</label></div>
													<div class = "col-md-2 col-xs-12">
														<label class="form-control">**********</label>
													</div>
													<div class = "col-md-1 col-xs-12"><label>Perfil</label></div>
													<div class = "col-md-5 col-xs-12">
														<label class="form-control"><?=isset($data[$valor])?$data[$valor]:null?></label>
													</div>

													<div class="col-md-12 col-xs-12 clearfix"><br></div>

													<div class = "col-md-1 col-xs-12"><label>Aplicación</label></div>
													<div class = "col-md-5 col-xs-12">
														<label class="form-control"><?=isset($data_app[$app])?$data_app[$app]:$data_app[0];?></label>
													</div>

													<div class = "col-md-1 col-xs-12"><label>Estado</label></div>
													<div class = "col-md-3 col-xs-12">
														<label class="form-control"><?=isset(Yii::$app->params['estado_registro'][$activate])?Yii::$app->params['estado_registro'][$activate]:Yii::$app->params['estado_registro'][0];?></label>
													</div>
												<?php }else{
													$lectura = 'N';
													?>
													<div class = "col-md-1 col-xs-12"><label>Usuario</label></div>
													<div class = "col-md-2 col-xs-12">
														<?php
														$class = '';
														if(!empty($nameUser)){
															$lectura = 'S';
															$class = 'hide';
															?>
																<div class = "row">
																	<div class = "col-md-12 col-xs-12">
																		<label class="form-control" style = ""><?=$nameUser?></label>
																	</div>
																</div>

																<input type="hidden" name="nameUser" id="nameUser" class="form-control <?=$class?>" value="<?=$nameUser?>" maxlength="10" />
															<?php
														}else{
															?>
																<div class = "row">
																	<?php if(Yii::$app->params['PrefijoEmpresa']){?>
																		<div class = "col-md-3 col-xs-12">
																			<label class="form-control" style = "position: absolute; background-color: #fff;"><?=Yii::$app->params['PrefijoEmpresa']?>-</label>
																		</div>
																		<div class = "col-md-9 col-xs-12">
																			<input type="text" name="nameUser" id="nameUser" class="form-control <?=$class?>" value="<?=$nameUser?>" maxlength="10" />
																		</div>
																	<?php }else{?>
																		<div class = "col-md-12 col-xs-12">
																			<input type="text" name="nameUser" id="nameUser" class="form-control" value="<?=$nameUser?>"/>
																		</div>
																	<?php }?>
																</div>
															<?php
														}
														?>
													</div>
													<div class = "col-md-1 col-xs-12"><label>Contraseña</label></div>
													<div class = "col-md-2 col-xs-12">
														<input type='text' name="passUser" id="passUser" class="form-control" value="<?=$passUser?>">
													</div>
													<div class = "col-md-1 col-xs-12"><label>Perfil</label></div>
													<div class = "col-md-5 col-xs-12">
														<?php
															if($model->id_empleado == 1){
																?><label class="form-control"><?=isset($data[$valor])?$data[$valor]:null?></label><?php
															}else{
																echo Select2::widget([
																	'name' => 'perfil',
																	'id' => 'perfil',
																	'data' => isset($data)?$data:null,
																	'value' => isset($valor)?$valor:null,
																	'options' => [
																		'multiple' => false, 
																		'placeholder' => 'Seleccione perfil ...'
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															}
														?>
													</div>

													<div class="col-md-12 col-xs-12 clearfix"><br></div>

													<div class = "col-md-1 col-xs-12"><label>Aplicación</label></div>
													<div class = "col-md-5 col-xs-12">
														<?php
															echo Select2::widget([
																'name' => 'usuario_app',
																'id' => 'usuario_app',
																'data' => $data_app,
																'value' => isset($app)?$app:0,
																'options' => [
																	'multiple' => false, 
																	'placeholder' => 'Seleccione aplicación...'
																],
																'pluginOptions' => [
																	'allowClear' => true
																],
															]);
														?>
													</div>

													<div class = "col-md-1 col-xs-12"><label>Estado</label></div>
													<div class = "col-md-3 col-xs-12">
														<?php
															echo Select2::widget([
																'name' => 'estado_usuario',
																'id' => 'estado_usuario',
																'data' => Yii::$app->params['estado_registro'],
																'value' => isset($activate)?$activate:null,
																'options' => [
																	'multiple' => false, 
																	'placeholder' => 'Seleccione estado ...'
																],
																'pluginOptions' => [
																	'allowClear' => true
																],
															]);
														?>
													</div>
												<?php } ?>
											</div>
										</div>
									</div>
								</div>
							<?php } ?>
						</div>

						<input type="hidden" id = "tareas" name = "tareas"/>
						<input type="hidden" id = "archivos_actuales" name = "archivos_actuales" value="<?=base64_encode(json_encode($listatareasdoc))?>"/>
						<input type="hidden" id = "archivos_borrar" name = "archivos_borrar"/>
						<input type="hidden" id = "nro_soportes" name = "nro_soportes" value="<?=$nro_soportes?>"/>
					<?php ActiveForm::end(); ?>
                </div>
            </div>

			<div class="alert alert-danger col-md col-xs-12 text-right" role="alert">
				<label>La presente información será manejada según lo estipulado en la ley de Habeas Data <b><em>Ley 1581 del 2013 y decreto 1377 de 2013</em></b></label>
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

    //Modal para soportes
    Modal::begin([
        'header'=>'<h4><label>Soportes Matriz Polivalencia</label></h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        ',
        'id'=>'soporte',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='body' name='body'>
			<div><label id="titulo" name="titulo"></label></div><br>
			<div id="divFile" name="divFile"></div>
        </div>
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
	var titulo_msj = '<label>CREACIÓN EMPLEADOS</label>';
	var array_cargo_area = <?php echo json_encode($array_cargo_area, JSON_FORCE_OBJECT)?>;
	var array_tareas_asociadas_evaluadas = <?php echo json_encode($array_tareas_asociadas_evaluadas, JSON_FORCE_OBJECT)?>;
	var valor_competencia_empleado = <?php echo json_encode(Yii::$app->params['valor_competencia_empleado'], JSON_FORCE_OBJECT)?>;
	var pestana_formulario_empleado = <?php echo json_encode(Yii::$app->params['pestana_formulario_empleado'][1], JSON_FORCE_OBJECT)?>;	
	$(function() {
		$('div.tab-content input').attr('disabled', true);
		$('div.tab-content select').attr('disabled', true);
		$('div.tab-content textarea').attr('disabled', true);

		$('#myTabs a').click(function (e) {
			e.preventDefault()
			$(this).tab('show')
		})

		// Marcar todas las tareas
		$('#CheckboxAllTareas').change(function (e) {
			$(".CheckboxTarea").prop('checked', $(this).prop("checked"));
		});

		//".CheckboxTarea" change 
		$('.CheckboxTarea').change(function(){
			//uncheck "select all", if one of the listed checkbox item is unchecked
			if(false == $(this).prop("checked")){ //if this item is unchecked
				$("#CheckboxAllTareas").prop('checked', false); //change "select all" checked status to false
			}
			//check "select all" if all checkbox items are checked
			if ($('.CheckboxTarea:checked').length == $('.CheckboxTarea').length ){
				$("#CheckboxAllTareas").prop('checked', true);
			}
		});

		// Asociar el valor competencia a las tareas marcadas
		$('#asociar_vrl_competencia').on('click', function () {
			var data = [];
			if(!$('#vlr_competencia').val()){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione el valor competencia que desea asociar</label>';
				lanzaRespuesta(titulo_msj, data);
			}

			if(!$(".CheckboxTarea").is(':checked')){
				data['success'] = 0;
				data['msg'] = '<label>Marque por lo menos un tarea asociar el valor competencia seleccionado</label>';
				lanzaRespuesta(titulo_msj, data);
			}

			$(".CheckboxTarea").each(function (index) { 
				if($(this).is(':checked')){
					$('#vlr_competencia_'+this.id.replace('CheckboxTarea-','')).val($('#vlr_competencia').val()).trigger('change');
				}
			});
		});

		// Eliminar las tareas seleccionadas por el usuario
        $('#borrar_tarea').on('click', function () {
			lanzaConfirmacion('<label>Eliminación Tareas</label>','<label>¿Realmente desea eliminar las tareas seleccionadas?</label>', 'eliminar_all_tareas()');
		});

	    $("#BorrarImgfirma").click(function() {
			$('#Imgfirma').html('');
			$('#Imgfirma').val('');
			$('#Imgfirma').attr('src', '');
			$('#file_firma').val('').trigger('change');
		});

		//Si es edicion se recorre los campos para disparar las validaciones del modelo 
		if('<?=$model->tipo_identificacion?>'){
			$(window).load(function() {
			    $(".panel-body input, select").each(function() {
			        if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
			            $(this).select();$(this).blur();$(this).focus();
			        }
			    });
			    $(window).scrollTop(0);
			});
		}

		$("#empleado-codigo").keyup(function(e) {
			var reg = /^[0-9a-zA-Z]+$/;
			if (!reg.test(this.value)) {
				data = [];
				data['success'] = 0;
				data['msg'] = '<label>Código interno no válido. <br/><small><b>No se aceptan caracteres especiales (tildes, eñes, puntos, signos, etc.)</b></small></label>';
				lanzaRespuesta(titulo_msj, data);
				return false;
			}
		});

		$("#id_area").change(function() {
			$('#id_cargo').find('option').remove().end();
			if(array_cargo_area[$("#id_area").val()] == undefined){
				data = [];
				data['success'] = 0;
				data['msg'] = '<label>El área elegida no tiene cargos asociados</label>';
				lanzaRespuesta(titulo_msj, data);
				return false;
			}

			var opciones = ''
			$.each(array_cargo_area[$("#id_area").val()], function( index, value ) {
				opciones+= '<option value='+index+'>'+value+'</option>';
			});
			$('#id_cargo').append(opciones);
			$('#id_cargo').val('').trigger('change');
		});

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

			// Si es creación y no tiene permiso a la pestaña contrato
			if('<?=(isset($permisos[43])?1:0)?>' == 0 && '<?=(isset($model->tipo_identificacion)?1:0)?>' == 0){
				data['success'] = 0;
				data['msg'] = '<label>Para poder crear un empleado debe tener acceso a la pestaña <u><em>contrato</em></u> en la cual existe campos que son obligatorios</label>';
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			//validar que se haya diligenciado todos los datos obligatorios segun el modelo
	        var datos_completos = 'S';
			var campos_por_diligenciar = '';
	        $(".panel-body input, select").each(function() {
	            if($(this).attr('aria-required') == 'true' && !$(this).val()){
					campos_por_diligenciar+= '<li><label>El campo '+$(this).context.attributes.titulo.value+' en la pestaña <u><em>'+$(this).context.attributes.tab.value+'</em></u></label></li>';
	                datos_completos = 'N';
	                $(this).select();
					$(this).focus();
					$(this).blur();
	            }
	        });
	        if(datos_completos == 'N'){
	            data['success'] = 0;
	            data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';
				data['msg']+= '<br/><div class="alert alert-danger" role="alert"><label><label>'+campos_por_diligenciar+'</label></label></div>';
	            event.preventDefault();
	            $btn.button('reset');
	            $('#loading').addClass('hide');
	            lanzaRespuesta(titulo_msj, data);

				var zIndex = 1170;
				$('#myModal').css('z-index', zIndex);
				$('.modal-backdrop').css('z-index', zIndex - 10);

				return false;
	        }

			// Se valida contraseña con politicas establecidas
			var reg = <?=(!empty(Yii::$app->params['politica_password']['validacion'])?Yii::$app->params['politica_password']['validacion']:'"%"')?>;
			if($('#passUser').val() && !reg.test($("#passUser").val()) && '<?=$passUser?>' !== $('#passUser').val()) {
	            data['success'] = 0;
	            data['msg'] = '<label>la contraseña digitada no cumple con las politicas establecidas.</label>';
				data['msg']+= '<br/><div class="alert alert-danger" role="alert"><small><label><?=Yii::$app->params["politica_password"]["politica"]?></label></small></div>';

	            event.preventDefault();
	            $btn.button('reset');
	            $('#loading').addClass('hide');
	            lanzaRespuesta(titulo_msj, data);return false;
			}

			if(!$("#empleado-codigo").val()){
				data['success'] = 0;
				data['msg'] = '<label>El código interno es obligatorio. <br/><small><b>No se aceptan caracteres especiales (tildes, eñes, puntos, signos, etc)</b></small></label>';
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			if($("#empleado-codigo").val()) {
				var reg = /^[0-9a-zA-Z]+$/;
				if (!reg.test($("#empleado-codigo").val())) {
					data = [];
					data['success'] = 0;
					data['msg'] = '<label>Código interno no válido. <br/><small><b>No se aceptan caracteres especiales (tildes, eñes, puntos, signos, etc)</b></small></label>';

					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);return false;
				}
			}

			// Si es creación y tiene permiso a la pestaña contrato
			if('<?=(isset($permisos[43])?1:0)?>' == 1 && '<?=(isset($model->tipo_identificacion)?1:0)?>' == 0){

				//Se valida que este lleno el campo empleado
				if(!$("#id_cargo").val()){
					event.preventDefault();
					data['success'] = 0;
					data['msg'] = '<label>Digite el cargo del empleado</label>';
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);return false;
				}

				//Se valida que esten lleno el campo oficio
				if(!$("#id_oficio").val()){
					event.preventDefault();
					data['success'] = 0;
					data['msg'] = '<label>Digite el oficio del empleado</label>';
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);return false;
				}
			}

		    var caract = new RegExp(/^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/);
		    correo = $.trim($('#empleado-correo_electronico').val());
		    if (correo && caract.test(correo) == false){
				event.preventDefault();
	    		data['success'] = 0;
	    		data['msg'] = '<label>Digite un correo valido</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
		    }
		    $('#empleado-correo_electronico').val(correo);

			var patron = /^\d*$/; //Expresión regular para aceptar solo números enteros
			// Este método regresa true si la cadena coincide con el patrón definido en la expresión regular
			if (!patron.test($("#empleado-anios_experiencia_conduccion").val())) {            
				event.preventDefault();
				data['success'] = 0;
				data['msg'] = '<label>Años de experiencia en conducción es numero entero</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

	    	diligenciados = 0;
	    	var campos = ['empleado-id_categoria_licencia','licencia_conduccion','fecha_vencimiento_licencia'];
	        $.each(campos, function(key, value) {
	        	if($('#'+value).val()){
	        		data['success'] = 0;
	        		data['msg'] = '<label>Si tiene licencia de conducción. Complete toda la información</label>';
	        		diligenciados++;
	        	}
	        });
	        //Si es edicion se crea en boton btn_licencia y cumple estas reglas se valida como correcto
	    	if($('#btn-licencia').length && $('#empleado-id_categoria_licencia').val() && 
	    		!$('#licencia_conduccion').val() && $('#fecha_vencimiento_licencia').val()){
	    		diligenciados = campos.length;
	    	}
	    	//Se valida que esten llenos todos los campos
	        if(diligenciados > 0 && campos.length > diligenciados){
	        	event.preventDefault();
	        	$btn.button('reset');
	        	$('#loading').addClass('hide');
	        	lanzaRespuesta(titulo_msj, data);return false;
	        }

			diligenciados = 0;
			var campos = ['examen_teorico','fecha_vencimiento_teorico'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = '<label>Complete la información del examén teorico</label>';
					diligenciados++;
				}
			});
	        //Si es edicion se crea en boton btn-teorico y cumple estas reglas se valida como correcto
	    	if($('#btn-teorico').length && !$('#examen_teorico').val() && $('#fecha_vencimiento_teorico').val()){
	    		diligenciados = campos.length;
	    	}
	    	//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			diligenciados = 0;
			var campos = ['examen_practico','fecha_vencimiento_practico'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = '<label>Complete la información del examén práctico</label>';
					diligenciados++;
				}
			});
	        //Si es edicion se crea en boton btn-practico y cumple estas reglas se valida como correcto
	    	if($('#btn-practico').length && !$('#examen_practico').val() && $('#fecha_vencimiento_practico').val()){
	    		diligenciados = campos.length;
	    	}
	    	//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			diligenciados = 0;
			var campos = ['examen_medicos','fecha_vencimiento_medicos'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = '<label>Complete la información del examén médico</label>';
					diligenciados++;
				}
			});
	        //Si es edicion se crea en boton btn-medicos y cumple estas reglas se valida como correcto
	    	if($('#btn-medicos').length && !$('#examen_medicos').val() && $('#fecha_vencimiento_medicos').val()){
	    		diligenciados = campos.length;
	    	}
	    	//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			//Se valida que esten llenos todos los campos documentos
			// var index = 1, array_id_campos = ['c','','d','fi','ff','fv'], cant_camposxdocumento = 3;
			var index = 1, array_id_campos = ['c','','d'], cant_camposxdocumento = 3;
			while(index <= Object.keys(pestana_formulario_empleado).length){
				for(cant=1;cant<=cant_camposxdocumento;cant++){
					var campos = [];
					$.each(array_id_campos, function(key, value) {
						campos[campos.length] = value+remove_accent(pestana_formulario_empleado[index]).toLowerCase()+cant;
					});

					diligenciados = 0;
					$.each(campos, function(key, value) {
						if($('#'+value).val()){
							data['success'] = 0;
							data['msg'] = '<label>Complete la informacion del <u><em>documento '+value.substr(-1)+'</em></u> de la <u><em>pestana '+pestana_formulario_empleado[index].replace(/_/g, " ").replace("-", ". ");+'</em></u></label>';
							diligenciados++;
						}
					});

					if(diligenciados > 0 && campos.length > diligenciados){
						event.preventDefault();
						$btn.button('reset');
						$('#loading').addClass('hide');
						lanzaRespuesta(titulo_msj, data);return false;
					}	
				}

				index++;
			}

			// Capturar documento ya cargados previamente
			$.each(pestana_formulario_empleado, function(key, value) {// console.log('cant_camposxdocumento', cant_camposxdocumento)
				lista = '';
				$("#lista_"+remove_accent(value).toLowerCase()+" tbody tr").each(function(e){
					lista+= $(this).attr('id')+',';
				});
				$('#FormActivo').append('<input type="hidden" id="envio_'+remove_accent(value).toLowerCase()+'" name="envio_'+remove_accent(value).toLowerCase()+'" value = "'+lista+'">');
			});

			$('#FormActivo').append('<input type="hidden" id="cant_camposxdocumento" name="cant_camposxdocumento" value = "'+cant_camposxdocumento+'">');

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
	            lanzaRespuesta(titulo_msj, data);return false;
	        }

/*
			if(validarDocumento()){
				$btn.button('reset');
				$('#loading').removeClass('hide');
		        event.preventDefault();
			}else{
				$btn.button('reset');
	            event.preventDefault();
			}
*/

			// validar que este completa la información del usuario
			diligenciados = 0;
			var campos = ['nameUser','passUser','perfil','usuario_app','estado_usuario'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = '<label>Complete la información del usuario</label>';
					diligenciados++;
				}
			});

	    	//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			//validar que no haya una persona con el mismo documento
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=empleado%2Frevisarexistentes'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {'identificacion': $("#empleado-nro_identificacion").val()?$("#empleado-nro_identificacion").val():'-1'},
				success: function (resp) {
					if(resp == 1){
						data['success'] = 0;
						data['msg'] = '<label>El empleado que desea crear ya existe</label>';  
						event.preventDefault();
						$btn.button('reset');
						$('#loading').addClass('hide');
						lanzaRespuesta(titulo_msj, data);return false;
					}else{
						//validar que la información del usuario este completa
						if('<?=$lectura?>' == 'N'){
							diligenciados = 0;
							var datos_completos = 'S';
							var campos = ['nameUser', 'passUser', 'perfil', 'usuario_app', 'estado_usuario'];
							$.each(campos, function(key, value) {
								if(!$('#'+value).val()){
									datos_completos = 'N';
								}else{
									diligenciados++;
								}
							});
							if(datos_completos == 'N' && (diligenciados > 0 && diligenciados < campos.length)){
								data['success'] = 0;
								data['msg'] = '<label>Complete la información del usuario</label>';          
								event.preventDefault();
								$btn.button('reset');
								$('#loading').addClass('hide');
								lanzaRespuesta(titulo_msj, data);return false;
							}

							//validar que no haya una persona con el mismo usuario
							if($("#nameUser").val()){
								$.ajax({
									url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=empleado%2Frevisarusuariosexistentes'?>',
									type: 'post',
									async: false, 
									dataType: "json",
									data: {'nameUser': $("#nameUser").val()},
									success: function (resp) {
										if(resp == 1){
											data['success'] = 0;
											data['msg'] = '<label>El usuario que desea crear ya existe</label>';  
											event.preventDefault();
											$btn.button('reset');
											$('#loading').addClass('hide');
											lanzaRespuesta(titulo_msj, data);return false;
										}else{
											validarCodigo();
										}
									}
								});
							}
						}
					}
				}
			});

			if('<?=$model->id_empleado?>'){
				validarCodigo();
			}

			// // Validar valor competencia matriz polivalencia
			// $('table#Ttareas').find("tr").each(function() {
				// if(this.id.replace('Fila','')){
					// if(parseFloat($('#vlr_competencia_'+this.id.replace('Fila','')).val()) <= 0){
						// data['success'] = 0;
						// data['msg'] = '<label>Los valores de competencia en pestaña <em><u>(18. Matriz polivalencia)</u></em> deben ser mayor a cero</label>';
						// event.preventDefault();
						// $btn.button('reset');
						// $('#loading').addClass('hide');
						// lanzaRespuesta(titulo_msj, data);return false;
					// }
				// }
			// });

			//Recorrer tareas para guardar
			var var_tareas = '';
			$('#tareas').val('');
			$('table#Ttareas').find("tr").each(function() {
				if(this.id.replace('Fila','')){
					// var_tareas+= this.id.replace('Fila','')+'=>'+$('#vlr_competencia_'+this.id.replace('Fila','')).val()+','+$(this).attr('indice')+';';
					var_tareas+= this.id.replace('Fila','')+'=>'+$('#vlr_competencia_'+this.id.replace('Fila','')).val()+';';
				}
			});
			$('#tareas').val(var_tareas);

			//Recorrer tareas para obtener documentos a borrar
			var var_archivos_borrar = '';
			$('table#Ttareas').find("tr input.CheckboxTareaEliminar").each(function(e, val) {
				if(true == $(this).prop("checked")){ //if this item is checked
					// console.log($(this));
					var_archivos_borrar+=$(this).context.attributes["data-tarea"].value+'=>'+$(this).context.attributes["data-index"].value+':'+$(this).context.attributes["data-id"].value+';';
				}
			});
			$('#archivos_borrar').val(var_archivos_borrar);

			$btn.button('reset');
	    });
	});

	function validarCodigo(){
		data = [];
	    $btn = $("#enviar");
		//validar que no haya una persona con el mismo codigo
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=empleado%2Frevisarcodigoexistentes'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'codigo': $("#empleado-codigo").val(), 'edicion': '<?=$model->id_empleado?>'},
			success: function (resp) {
				if(resp == 1){
					data['success'] = 0;
					data['msg'] = '<label>El código que desea crear ya existe</label>';  
					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);return false;
				}else{
					$('#loading').removeClass('hide');
					$btn.button('reset');
				}
			}
		});
	}

	function validarDocumento(){
		var data = [];
        //validar que no haya una persona con el mismo documento
	    $.ajax({
	        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=empleado%2Frevisarexistentes'?>',
	        type: 'post',
	        async: false, 
	        dataType: "json",
	        data: {'identificacion': $("#empleado-nro_identificacion").val()},
	        success: function (resp) {
	        	if(resp == 1){
		            data['success'] = 0;
		            data['msg'] = '<label>El empleado que desea crear ya existe</label>';
		            lanzaRespuesta(titulo_msj, data);
		            return false;
	        	}else{
					return true;
	        	}
	        }
	    });
	}

    function ver_soporte(id, index){
		// console.log(array_tareas_asociadas_evaluadas[id]['archivo'][index]['archivo'])
        $("#soporte #titulo").html('Tarea: '+array_tareas_asociadas_evaluadas[id]['tarea']);
		if(array_tareas_asociadas_evaluadas[id]['archivo'][index]['extension'] == 'pdf'){
			$("#soporte #divFile").html('<embed src="data:application/pdf;base64,'+array_tareas_asociadas_evaluadas[id]['archivo'][index]['archivo']+'" type="application/pdf" width="100%" height="300px" />');
        } else {
			$("#soporte #divFile").html('<img src="data:image/png;base64,'+array_tareas_asociadas_evaluadas[id]['archivo'][index]['archivo']+'" width="100%" height="300px">');
		}
		$("#soporte").modal('show');
    }

	function verdocumento(nombre){
		var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/empleados/'+nombre;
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

	var id_borrar = '';
	function quitar_capacitacion(id_fila){
	    id_borrar = id_fila;
	    lanzaConfirmacion('Eliminacion capacitaciones','Realmente desea eliminar esta capacitacion', 'eliminar_capacitacion()');
	}

	function eliminar_capacitacion(){
	    $("#lista_capacitaciones tbody #"+id_borrar).remove();
	    id_borrar = '';
	    $('#myModal').modal('hide');
	}

	function quitar_sancion(id_fila){
	    id_borrar = id_fila;
	    lanzaConfirmacion('<label>Eliminación sanciones</label>','<label>Realmente desea eliminar esta sanción</label>', 'eliminar_sancion()');
	}

	function eliminar_sancion(){
	    $("#lista_sanciones tbody #"+id_borrar).remove();
	    id_borrar = '';
	    $('#myModal').modal('hide');
	}

	var id_borrar = '';var id_tabla = '';
	function quitar_documento(id_fila, tabla){
	    id_borrar = id_fila;
	    id_tabla = tabla;
	    lanzaConfirmacion('<label>Eliminacion documentos<label>','<label>Realmente desea eliminar este documento</label>', 'eliminar_documento()');
	}

	function eliminar_documento(){
	    $("#lista_"+id_tabla+" tbody #"+id_borrar).remove();
	    id_borrar = '';
	    id_tabla = '';
	    $('#myModal').modal('hide');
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
				url: '<?php echo Yii::$app->request->baseUrl?>/index.php?r=empleado%2Fpdfhojavida',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {
					id_empleado: "<?=$model->id_empleado?>",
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
								url: '<?php echo Yii::$app->request->baseUrl?>/index.php?r=empleado%2Feliminarchivotemporaldescarga',
								type: 'post',
								dataType: "json",
								data: { archivo_temporal: resp.archivo_temporal, archivo_descargable: resp.archivo_descargable},
								success: function (resp) {
									console.log('Archivos eliminados:', resp);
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