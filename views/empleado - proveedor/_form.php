<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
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
// echo"<pre>";print_r($model->id_empleado);die;
// echo "<pre>";print_r($permisos);die;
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
</style>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><?= Html::encode($modulo) ?></h4></div>
                <div class="panel-body">
					<?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
					<div class="clearfix"><br/></div>
					<?php $form = ActiveForm::begin([
						'options'=>['enctype'=>'multipart/form-data'] // important
					]); ?>
						<div class= "hide">
							<?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
							<?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
							<input type="hidden" id="envio_capacitaciones" name="envio_capacitaciones">
							<input type="hidden" id="envio_sanciones" name="envio_sanciones">
							<input type="hidden" id="envio_documentos" name="envio_documentos">
						</div>
						<div class="col-md-4 text-center">
							<div class="col-md-10">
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
						<div class="col-md-8">
							<div class="col-md-4">
								<?php
									if($model->codigo){
										echo "<b>Código</b>";
										echo "<label id='empleado-codigo' class='form-control'>".$model->codigo."</label>";
									}
									else{
										echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);
									}
								?>
							</div>

							<div class="col-md-4">
								<?php
									if(isset($model->tipo_identificacion)){
										echo "<b>Tipo Identificación</b>";
										echo "<label class='form-control'>".$array_tipo_documento[$model->tipo_identificacion]."</label>";
									}
									else{
										echo $form->field($model, 'tipo_identificacion')->widget(Select2::classname(), [
										'data' => $array_tipo_documento,
										'language' => 'es',
										'options' => ['placeholder' => 'Seleccione tipo identificación ...'],
										'pluginOptions' => [
											'allowClear' => true
										],
										]);
									}
								?>
							</div>

							<div class="col-md-4">
								<?php
								//// validarDocumento()
									if($model->nro_identificacion){
										echo "<b>Nro Identificación</b>";
										echo "<label class='form-control'>".$model->nro_identificacion."</label>";
									}else{
								 		echo $form->field($model, 'nro_identificacion')->textInput(['onblur' => 'validarDocumento();']);
									}
								 	?>
							</div>

							<div class="col-md-6">
								<?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
							</div>
							<div class="col-md-6" id="div-apellido">
								<?= $form->field($model, 'apellido')->textInput(['maxlength' => true]) ?>
							</div>

							<div class="col-md-12 clearfix"></div>

							<div class="col-md-6"><label>Cargo</label><br>
								<?= Select2::widget([
							            'id' => 'id_cargo',
							            'name' => 'id_cargo',
							            'data' => $array_cargo,
							            'value' => isset($cargo)?$cargo:'',
							            'language' => 'es',
							            'options' => [
							                'placeholder' => 'Seleccione cargo ...',
							                'class' => 'requerido',
							                'data-id' => 'Cargo',
							            ],
							            'pluginOptions' => ['allowClear' => true],
							            'pluginEvents' => [
							               "select2:select" => "function() {
							               	console.log(this)
												f_campos_proveedor($('#id_cargo option:selected').text());
							                }",
							               "select2:unselect" => "function() {
							               		f_campos_proveedor(null);
							                }" 
							            ]
							        ]);
								?>
							</div>
							<div class="col-md-6" id="div-id_oficio"><label>Oficio</label><br>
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

							<div class="col-md-12 clearfix"><br></div>

							<div class="col-md-6" id="div-id_genero">
								<?= $form->field($model, 'id_genero')->widget(Select2::classname(), [
										'data' => $array_genero,
										'language' => 'es',
										'options' => ['placeholder' => 'Seleccione genero ...'],
										'pluginOptions' => [
											'allowClear' => true
										],
									]);
								?>
							</div>

							<div class="col-md-6" id="div-fecha_nacimiento">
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

							<div class="col-md-12 clearfix"></div>

							<div class="col-md-3">
								<?= $form->field($model, 'celular')->textInput() ?>
							</div>

							<div class="col-md-3">
								<?= $form->field($model, 'telefono')->textInput() ?>
							</div>

							<div class="col-md-6">
								<?= $form->field($model, 'direccion')->textInput(['maxlength' => true]) ?>
							</div>
						</div>
						<div class="col-md-12 clearfix"><hr/></div>
						<div class="col-md-4">
							<?= $form->field($model, 'correo_electronico')->textInput(['maxlength' => true]) ?>
						</div>
						<div class="col-md-4" id ="div-id_tipo_contrato">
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
						<div class="col-md-4" id="div-id_grupo_trabajo">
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
						<div class="col-md-4">
							<?= $form->field($model, 'fecha_ingreso')->widget(DatePicker::classname(), [
								'options' => ['placeholder' => 'Seleccione fecha ingreso'],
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
						</div>
						<div class="col-md-4">
							<?= $form->field($model, 'fecha_retiro')->widget(DatePicker::classname(), [ 
								'options' => ['placeholder' => 'Seleccione fecha retiro'],
								'readonly' => true,
								'language' => 'es',
								'pluginOptions' => [
									'format' => 'yyyy-mm-dd',
									'todayHighlight' => true,
									'autoclose' => true,
								],
	                            'pluginEvents' => [
	                               "show" => "function(e) {
	                                    $('#empleado-fecha_retiro').parent().kvDatepicker('setStartDate',$('#empleado-fecha_ingreso').val());
	                                }"
	                            ]
							]);
							?>
						</div>
						<div class="col-md-4">
							<?= $form->field($model, 'anios_experiencia_conduccion')->textInput() ?>
						</div>
						<div class="col-md-12 clearfix"></div>
						<div class="col-md-4">
							<?php
								$array_estado = array(''=> null, '0' => 'Inactivo' ,'1' => 'Activo');
								if($model->id_empleado == Yii::$app->user->identity->empleado_id){
									echo '<b>Estado</b><label class="form-control">Activo</label>';
								}else{
									echo $form->field($model, 'activate')->widget(Select2::classname(), [
										'data' => $array_estado,
										'language' => 'es',
										'options' => ['placeholder' => 'Seleccione estado ...'],
										'pluginOptions' => [
											'allowClear' => true
										],
									]);
								}
							?> 
						</div>
						<div class="col-md-12 clearfix" id="titulo-licencia"><label>Licencia conducción</label></div>
						<div class = "col-md-12" id="data-licencia">
							<div class="panel panel-default">
								<div class="panel-body">
									<div class="col-md-3">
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
									<div class="col-md-5">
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
													'allowedFileExtensions' => ["jpg", "png","jpeg"],
												]
											]);
										?>
									</div>
									<div class="col-md-3">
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
									<div class="col-md-1">
										<?php if(isset($array_documento[1][0]['nombre'])){?>
											<br/><span id="btn-licencia" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[1][0]['nombre']?>')"></span>
										<?php }?>
									</div>

								</div>
								<label class="nota">Solo se permite archivos tipo IMAGEN y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
							</div>	
						</div>
						<div class="col-md-12 clearfix" id="titulo-examenes"><label>Exámenes ingreso</label></div>
						<div class = "col-md-12" id="data-examenes">
							<div class="panel panel-default">
							  <div class="panel-body">
								<div class="col-md-1"><label>Téorico</label></div>
								<div class="col-md-7">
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
												'allowedFileExtensions' => ["jpg", "png","jpeg"],
											]
										]);
									?>
								</div>
								<div class="col-md-3">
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
								<div class="col-md-1">
									<?php if(isset($array_documento[2][0]['nombre'])){?>
										<span id="btn-teorico" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[2][0]['nombre']?>')"></span>
									<?php }?>
								</div>
								<div class="col-md-12 clearfix"><hr/></div>
								<div class="col-md-1"><label>Práctico</label></div>
								<div class="col-md-7">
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
												'allowedFileExtensions' => ["jpg", "png","jpeg"],
											]
										]);
									?>
								</div>
								<div class="col-md-3">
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
								<div class="col-md-1">
									<?php if(isset($array_documento[3][0]['nombre'])){?>
										<span id="btn-practico" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[3][0]['nombre']?>')"></span>
									<?php }?>
								</div>
								<div class="col-md-12 clearfix"><hr/></div>
								<div class="col-md-1"><label>Médicos</label></div>
								<div class="col-md-7">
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
												'allowedFileExtensions' => ["jpg", "png","jpeg"],
											]
										]);
									?>
								</div>
								<div class="col-md-3">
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
								<div class="col-md-1">
									<?php if(isset($array_documento[4][0]['nombre'])){?>
										<span id="btn-medicos" class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo" onclick="verdocumento('<?=$array_documento[4][0]['nombre']?>')"></span>
									<?php }?>	
								</div>
							  </div>
							  <label class="nota">Solo se permite archivos tipo IMAGEN y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
							</div>
						</div>
						<div class="col-md-12">
							<?= $form->field($model, 'acciones_seguridad_vial')->textarea(['rows' => 6]) ?>
						</div>

						<div class="col-md-12"><label>Capacitaciones</label></div>
						<div class = "col-md-12">
							<div class="panel panel-default">
								<div class="panel-body">
									<div class="col-md-12">
										<?= $form->field($model, 'capacitaciones')->textarea(['rows' => 6]) ?>
									</div>
									<div class="col-md-12 clearfix"><hr/></div>
									<div class="col-md-5">
										<span>Agregar certificaciones</span>
										<input type="text" id="capacitacion1" name="capacitacion1" placeholder="Descripción" class="form-control">
									</div>
									<div class="col-md-7"><br/>
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'capacitaciones1',
                                                'id' => 'capacitaciones1',
                                                'options'=>[
                                                    'enctype' => 'multipart/form-data',
                                                    'multiple'=>true,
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
									</div>
									<div class="col-md-12 clearfix"></div>
									<div class="col-md-5">
										<input type="text" id="capacitacion2" name="capacitacion2" placeholder="Descripción" class="form-control">
									</div>
									<div class="col-md-7">
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'capacitaciones2',
                                                'id' => 'capacitaciones2',
                                                'options'=>[
                                                    'enctype' => 'multipart/form-data',
                                                    'multiple'=>true,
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
									</div>
									<div class="col-md-12 clearfix"></div>
									<div class="col-md-5">
										<input type="text" id="capacitacion3" name="capacitacion3" placeholder="Descripción" class="form-control">
									</div>
									<div class="col-md-7">
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'capacitaciones3',
                                                'id' => 'capacitaciones3',
                                                'options'=>[
                                                    'enctype' => 'multipart/form-data',
                                                    'multiple'=>true,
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
									</div>
									<div class="col-md-12 clearfix"><br/></div>
		                            <div class="col-md-12 table-responsive" style="overflow-x:auto;">
		                                <table id="lista_capacitaciones" class="table table-bordered table-condensed table-striped table-hover">
		                                  <thead>
		                                    <tr>
		                                      <th scope="col" class="text-center">#</th>
		                                      <th scope="col">Descripción</th>
		                                      <th scope="col" class="text-center" width="10%"></th>
		                                    </tr>
		                                  </thead>
		                                  <tbody>
											<?php
												$i=1;
												if(isset($array_documento[5])){
													foreach ($array_documento[5] as $key => $value) {
														?>
														<tr id = "<?=$value['id_documento']?>">
															<th class="text-center"><?=$i++?></th>
															<td><?=$value['descripcion']?></td>
															<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-remove text-danger" aria-hidden="true" onclick="quitar_capacitacion(<?=$value['id_documento']?>)"></span> <span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span>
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
								<label class="nota">Solo se permite archivos tipo IMAGEN y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
							</div>	
						</div>

						<div class="col-md-12" id="titulo-sanciones"><label>Sanciones y Comparendos</label></div>
						<div class = "col-md-12" id="data-sanciones">
							<div class="panel panel-default">
								<div class="panel-body">
									<div class="col-md-12">
										<?= $form->field($model, 'sanciones')->textarea(['rows' => 6]) ?>
									</div>
									<div class="col-md-12 clearfix"><hr/></div>
									<div class="col-md-5">
										<span>Agregar soportes</span>
										<input type="text" id="sancion1" name="sancion1" placeholder="Descripción" class="form-control">
									</div>
									<div class="col-md-7"><br/>
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'sanciones1',
                                                'id' => 'sanciones1',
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
									</div>
									<div class="col-md-12 clearfix"></div>
									<div class="col-md-5">
										<input type="text" id="sancion2" name="sancion2" placeholder="Descripción" class="form-control">
									</div>
									<div class="col-md-7">
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'sanciones2',
                                                'id' => 'sanciones2',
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
									</div>
									<div class="col-md-12 clearfix"></div>
									<div class="col-md-5">
										<input type="text" id="sancion3" name="sancion3" placeholder="Descripción" class="form-control">
									</div>
									<div class="col-md-7">
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'sanciones3',
                                                'id' => 'sanciones3',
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
									</div>

									<div class="col-md-12 clearfix"><br/></div>
		                            <div class="col-md-12 table-responsive" style="overflow-x:auto;">
		                                <table id="lista_sanciones" class="table table-bordered table-condensed table-striped table-hover">
		                                  <thead>
		                                    <tr>
		                                      <th scope="col" class="text-center">#</th>
		                                      <th scope="col">Descripción</th>
		                                      <th scope="col" class="text-center" width="10%"></th>
		                                    </tr>
		                                  </thead>
		                                  <tbody>
											<?php
												$i=1;
												if(isset($array_documento[6])){
													foreach ($array_documento[6] as $key => $value) {
														?>
														<tr id = "<?=$value['id_documento']?>">
															<th class="text-center"><?=$i++?></th>
															<td><?=$value['descripcion']?></td>
															<th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-remove text-danger" aria-hidden="true" onclick="quitar_sancion(<?=$value['id_documento']?>)"></span> <span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span>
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
								<label class="nota">Solo se permite archivos tipo IMAGEN y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
							</div>	
						</div>

                        <div class="col-md-12 clearfix"><label>Otros documentos</label></div>
                        <div class = "col-md-12">
                            <div class="panel panel-default">
                                <div class="panel-body">
                                    <div class="col-md-5">
                                        <span>Nombre documento</span>
                                        <input type="text" id="documento1" name="documento1" placeholder="Nombre" class="form-control">
                                    </div>
                                    <div class="col-md-7"><br/>
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'documentos1',
                                                'id' => 'documentos1',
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
                                    </div>
                                    <div class="col-md-12 clearfix"></div>
                                    <div class="col-md-5">
                                        <input type="text" id="documento2" name="documento2" placeholder="Nombre" class="form-control">
                                    </div>
                                    <div class="col-md-7">
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'documentos2',
                                                'id' => 'documentos2',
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
                                    </div>
                                    <div class="col-md-12 clearfix"></div>
                                    <div class="col-md-5">
                                        <input type="text" id="documento3" name="documento3" placeholder="Nombre" class="form-control">
                                    </div>
                                    <div class="col-md-7">
                                        <?php
                                            // Control display of widget elements
                                            echo FileInput::widget([
                                                'name' => 'documentos3',
                                                'id' => 'documentos3',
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
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                ]
                                            ]);
                                        ?>
                                    </div>
                                    <div class="col-md-12 clearfix"><br/></div>
                                    <div class="col-md-12 table-responsive" style="overflow-x:auto;">
                                        <table id="lista_documentos" class="table table-bordered table-condensed table-striped table-hover">
                                          <thead>
                                            <tr>
                                              <th scope="col" class="text-center">#</th>
                                              <th scope="col">Nombre</th>
                                              <th scope="col" class="text-center" width="10%"></th>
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
                                                            <td><?=$value['descripcion']?></td>
                                                            <th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-remove text-danger" aria-hidden="true" onclick="quitar_documento(<?=$value['id_documento']?>)"></span> <span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span>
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
                                <label class="nota">Solo se permite archivos tipo IMAGEN y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                            </div>  
                        </div>

                        <div class="col-md-12 clearfix" id="titulo-hv"><label>Hoja de vida</label></div>
                        <div class = "col-md-12" id="data-hv">
                            <div class="panel panel-default">
                                <div class="panel-body">
                                    <div class="col-md-11">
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

                                    <div class="col-md-1">
                                    	<?php if(isset($array_documento[7][0]['nombre'])){?>
                                    		<span class="glyphicon glyphicon-eye-open btn btn-default" aria-hidden="true" title="Ver archivo "onclick="verdocumento('<?=$array_documento[7][0]['nombre']?>')"></span>
                                    	<?php }?>
                                    </div>
                                </div>
                                <label class="nota">Solo se permite archivos PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>                                
                            </div>
                        </div>

						<div class="col-md-12 clearfix"><hr></div>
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
						<div class = "col-md-12">
							<h4>Datos Usuario</h4>
							<div id="panel_usuario" name="panel_usuario" class="col-md-12 alert alert-info"> 
								<?php if($model->id_empleado == Yii::$app->user->identity->empleado_id || !isset($permisos[7])
									&& !in_array(Yii::$app->user->identity->id_usuario, Yii::$app->params['creacion_usuario'])
								){
									$lectura = 'S';
									?>
	                                <div class = "col-md-1"><label>Usuario</label></div>
	                                <div class = "col-md-2">
	                                	<label class="form-control"><?=$nameUser?></label>
	                                </div>
	                                <div class = "col-md-1"><label>Contraseña</label></div>
	                                <div class = "col-md-2">
	                                	<label class="form-control">**********</label>
	                                </div>
	                                <div class = "col-md-1"><label>Perfil</label></div>
	                                <div class = "col-md-5">
	                                	<label class="form-control"><?=isset($data[$valor])?$data[$valor]:null?></label>
	                                </div>

									<div class="col-md-12 clearfix"><br></div>

									<div class = "col-md-1"><label>Aplicación</label></div>
	                                <div class = "col-md-5">
	                                	<label class="form-control"><?=isset($data_app[$app])?$data_app[$app]:$data_app[0];?></label>
	                                </div>

									<div class = "col-md-1"><label>Estado</label></div>
	                                <div class = "col-md-3">
	                                	<label class="form-control"><?=isset($array_estado[$activate])?$array_estado[$activate]:$array_estado[0];?></label>
	                                </div>
                    			<?php }else{
                    				$lectura = 'N';
                    				?>
	                                <div class = "col-md-1"><label>Usuario</label></div>
	                                <div class = "col-md-2">
	                                	<?php
	                                	$class = '';
	                                	if(!empty($nameUser)){
											$lectura = 'S';
	                                		$class = 'hide';
	                                		?><label class="form-control"><?=$nameUser?></label><?php
	                                	}
	                                	?>
	                                	<input type="text" name="nameUser" id="nameUser" class="form-control <?=$class?>" value="<?=$nameUser?>"/>
	                                </div>
	                                <div class = "col-md-1"><label>Contraseña</label></div>
	                                <div class = "col-md-2">
	                                	<input type='text' name="passUser" id="passUser" class="form-control" value="<?=$passUser?>">
	                                </div>
	                                <div class = "col-md-1"><label>Perfil</label></div>
	                                <div class = "col-md-5">
	                                    <?php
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
	                                    ?>
	                                </div>

									<div class="col-md-12 clearfix"><br></div>

									<div class = "col-md-1"><label>Aplicación</label></div>
	                                <div class = "col-md-5">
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
	                                                'allowClear' => false
	                                            ],
	                                        ]);
	                                    ?>
	                                </div>

									<div class = "col-md-1"><label>Estado</label></div>
	                                <div class = "col-md-3">
	                                    <?php
	                                        echo Select2::widget([
	                                            'name' => 'estado_usuario',
	                                            'id' => 'estado_usuario',
	                                            'data' => $array_estado,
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
						<div class="form-group col-md-12 text-right">
							<?= Html::submitButton('Guardar', ['id' => 'enviar', 'name' => 'enviar', 'class' => 'btn btn-primary']) ?>
						</div>
					<?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
   
        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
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

	$array_campos_proveedor = Yii::$app->params['datos_defecto_proveedor'];
	// Se agregan los campos de documentos para inactivarlos son es cargo proveedor
	$array_campos_documentacion = [


		
		// 'titulo-licencia' => null, 
		'data-licencia' => null,
		// 'titulo-examenes' => null,
		'data-examenes' => null,
		// 'titulo-sanciones' =>  null,
		'data-sanciones' => null,
		// 'titulo-hv' => null,
		'data-hv' => null
	];

	$array_campos_proveedor = array_merge($array_campos_proveedor, $array_campos_documentacion);
?>
<script type="text/javascript">
	var campos_proveedor = <?php echo json_encode($array_campos_proveedor)?>;
	$(function() {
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

			if($('#id_cargo option:selected').text() == 'Proveedor'){
				datos_proveedor();
			}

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
	            data['msg'] = 'Falta campos por llenar que son obligatorios';          
	            event.preventDefault();
	            $btn.button('reset');
	            $('#loading').addClass('hide');
	            lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
	        }

			//Se valida que este lleno el campo empleado
			if(!$("#id_cargo").val()){
				event.preventDefault();
	    		data['success'] = 0;
	    		data['msg'] = 'Digite el cargo del empleado';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

			//Se valida que esten lleno el campo oficio
			if(!$("#id_oficio").val()){
				event.preventDefault();
	    		data['success'] = 0;
	    		data['msg'] = 'Digite el oficio del empleado';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

		    var caract = new RegExp(/^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/);
		    if ($('#empleado-correo_electronico').val() && caract.test($('#empleado-correo_electronico').val()) == false){
				event.preventDefault();
	    		data['success'] = 0;
	    		data['msg'] = 'Digite un correo valido';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
		    }

			var patron = /^\d*$/; //Expresión regular para aceptar solo números enteros
			// Este método regresa true si la cadena coincide con el patrón definido en la expresión regular
			if (!patron.test($("#empleado-anios_experiencia_conduccion").val())) {            
				event.preventDefault();
				data['success'] = 0;
				data['msg'] = 'Años de experiencia en conducción es numero entero';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

	    	diligenciados = 0;
	    	var campos = ['empleado-id_categoria_licencia','licencia_conduccion','fecha_vencimiento_licencia'];
	        $.each(campos, function(key, value) {
	        	if($('#'+value).val()){
	        		data['success'] = 0;
	        		data['msg'] = 'Si tiene licencia de conducción. Complete toda la información';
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
	        	lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
	        }

			diligenciados = 0;
			var campos = ['examen_teorico','fecha_vencimiento_teorico'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información del examén teorico';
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
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

			diligenciados = 0;
			var campos = ['examen_practico','fecha_vencimiento_practico'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información del examén práctico';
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
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

			diligenciados = 0;
			var campos = ['examen_medicos','fecha_vencimiento_medicos'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información del examén médico';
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
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

	        diligenciados = 0;
			var campos = ['capacitacion1','capacitaciones1'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información de la primera capacitación que desea agregar';
					diligenciados++;
				}
			});
			//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

	        diligenciados = 0;
			var campos = ['capacitacion2','capacitaciones2'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información de la segunda capacitación que desea agregar';
					diligenciados++;
				}
			});
			//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

	        diligenciados = 0;
			var campos = ['capacitacion3','capacitaciones3'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información de la tercera capacitación que desea agregar';
					diligenciados++;
				}
			});
			//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

	        diligenciados = 0;
			var campos = ['sancion1','sanciones1'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información de la primera sanción que desea agregar';
					diligenciados++;
				}
			});
			//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

	        diligenciados = 0;
			var campos = ['sancion2','sanciones2'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información de la segunda sanción que desea agregar';
					diligenciados++;
				}
			});
			//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

	        diligenciados = 0;
			var campos = ['sancion3','sanciones3'];
			$.each(campos, function(key, value) {
				if($('#'+value).val()){
					data['success'] = 0;
					data['msg'] = 'Complete la información de la tercera sanción que desea agregar';
					diligenciados++;
				}
			});
			//Se valida que esten llenos todos los campos
			if(diligenciados > 0 && campos.length > diligenciados){
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
			}

			lista = '';
	        $("#lista_capacitaciones tbody tr").each(function(e){
	            lista+= $(this).attr('id')+',';
	        });
			$("#envio_capacitaciones").val(lista);

			lista = '';
	        $("#lista_sanciones tbody tr").each(function(e){
	            lista+= $(this).attr('id')+',';
	        });
			$("#envio_sanciones").val(lista);

	        lista = '';
	        $("#lista_documentos tbody tr").each(function(e){
	            lista+= $(this).attr('id')+',';
	        });
	        $("#envio_documentos").val(lista);

	        //validar que se no haya errores en datos digitados segun modelo
	        var datos_completos = 'S';
			$(".help-block").each(function() {
				if($(this).html()){
					datos_completos = 'N';
				}
			});
	        if(datos_completos == 'N'){
	            data['success'] = 0;
	            data['msg'] = 'La información digitada es incorrecta';          
	            event.preventDefault();
	            $btn.button('reset');
	            $('#loading').addClass('hide');
	            lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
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
						data['msg'] = 'El empleado que desea crear ya existe';  
						event.preventDefault();
						$btn.button('reset');
						$('#loading').addClass('hide');
						lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
					}else{
						$btn.button('reset');
						$('#loading').removeClass('hide');	        		
					}
				}
			});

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
		            data['msg'] = 'Complete la información del usuario';          
		            event.preventDefault();
		            $btn.button('reset');
		            $('#loading').addClass('hide');
		            lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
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
					            data['msg'] = 'El usuario que desea crear ya existe';  
					            event.preventDefault();
					            $btn.button('reset');
					            $('#loading').addClass('hide');
					            lanzaRespuesta('CREACIÓN EMPLEADOS', data);return false;
				        	}else{
								$btn.button('reset');
								$('#loading').removeClass('hide');	        		
				        	}
				        }
				    });
				}
			}

			$btn.button('reset');
	    });
	});

	function f_campos_proveedor(text){
		if(text == 'Proveedor'){
			$.each(campos_proveedor, function( index, value ) {
				// $(index).hide();
				var nombre = index.replace("#div-", "");
				if($('#empleado-'+nombre).length){
					$('#empleado-'+nombre).prop('disabled', true);
				}else{
					$('#'+nombre).prop('disabled', true);					
					$('#'+nombre).find("*").prop('disabled', true);					
					$('#'+nombre).find("*").css("background-color", "#eee");
				}
			});
		}else{
			$.each(campos_proveedor, function( index, value ) {
				// $(index).show();
				var nombre = index.replace("#div-", "");
				if($('#empleado-'+nombre).length){
					$('#empleado-'+nombre).prop('disabled', false);
				}else{
					$('#'+nombre).prop('disabled', false);
					$('#'+nombre).find("*").prop('disabled', false);
					$('#'+nombre).find("*").css("background-color", "");
				}
			});
		}
		datos_proveedor(text);
	}

	function datos_proveedor(text){
		$.each(campos_proveedor, function( index, value ) {
			if(value){
				nombre = index.replace("#div-", "");
				if(text == 'Proveedor'){
					if($('#empleado-'+nombre).length){
						$('#empleado-'+nombre).val(value).trigger('change');
					}else{
						$('#'+nombre).val(value).trigger('change');
					}
				}else{
					if($('#empleado-'+nombre).length)
						$('#empleado-'+nombre).val('').trigger('change');
					else
						$('#'+nombre).val('').trigger('change');
				}
			}
			// $(index).show();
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
		            data['msg'] = 'El empleado que desea crear ya existe';
		            lanzaRespuesta('CREACIÓN EMPLEADOS', data);
		            return false;
	        	}else{
					return true;	
	        	}
	        }
	    });
	}

	function verdocumento(nombre){
		var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/empleados/'+nombre;
		$("#visor").error(function() {
		   $("#visor").hide();
		   $("#visor_pdf").show();
		   $("#visor_pdf").attr("src",src);
		}).attr("src", src);
		$("#visor").show();
		$("#visor_pdf").hide();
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
	    lanzaConfirmacion('Eliminación sanciones','Realmente desea eliminar esta sanción', 'eliminar_sancion()');
	}

	function eliminar_sancion(){
	    $("#lista_sanciones tbody #"+id_borrar).remove();
	    id_borrar = '';
	    $('#myModal').modal('hide');
	}

	var id_borrar = '';
	function quitar_documento(id_fila){
	    id_borrar = id_fila;
	    lanzaConfirmacion('Eliminacion documentos','Realmente desea eliminar este documento', 'eliminar_documento()');
	}

	function eliminar_documento(){
	    $("#lista_documentos tbody #"+id_borrar).remove();
	    id_borrar = '';
	    $('#myModal').modal('hide');
	}
</script>