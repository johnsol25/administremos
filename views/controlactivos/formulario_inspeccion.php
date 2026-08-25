<?php

use yii\helpers\Html;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker

/* @var $this yii\web\View */
/* @var $model app\models\InspeccionActivo */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista formularioRevision-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

$icono_estructura = Yii::$app->request->BaseUrl.'/img/application/estructura_activo.png';

$existente = isset($model->id_inspeccion_activo)?$model->id_inspeccion_activo:'N';
// echo "<pre>->";print_r($variables_vehiculos_empresa);
// die;

?>
<style type="text/css">
    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
    }

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    textarea {
       resize: none;
    }

    img {
        max-width: 100%;
        height: auto;
        width: auto/9; /* Bug de ie8 */
    }
	
	#historial_inspecciones_activos .modal-dialog,
	#novedades_inspecciones_activos .modal-dialog
	{
		width: auto;
		max-width: 90%;
	}

	#estructura_activo{
		border: 1px solid #ccc;
		border-radius: 4px;
		text-align: center;
		position: relative;
		top: 0px;
		z-index: 1;
		height:auto;
		width:auto;
		overflow: hidden;
		text-overflow: ellipsis;
		padding: 10px 10px;
	}
 
 
	table#informacionactivoshijos td span.asterisco_oblig{
		position: relative;
		right: -9px;
		top: -20px;
		float: right ;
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
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
					<div class="col-md-12 col-xs-12"></div>
				
					<div class="text-left col-md-12 col-xs-6 clearfix">
						<?php
							echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Ver listado', ['inspecciones'], ['class' => 'btn btn-default']);
							echo "&nbsp;&nbsp;";
							if($existente != 'N'){
								echo Html::button('<i class="glyphicon glyphicon-list-alt"></i> Novedades', [
									'id' => '', 
									'type' => 'button', 
									'title' => '<label>Novedades al activo hijo seleccionado</label>', 
									'class' => 'btn btn-default',
									'onclick' => '$("#novedades_inspecciones_activos").modal("show")',
									'data-placement' => 'bottom',
									'data-toggle' => 'tooltip',
									'data-html' => 'true',
								]);
							}
						?>					
					</div>

					<div class="col-md-12 col-xs-12"><br/></div>

					<div class="col-md-12 col-xs-12">
						<?php $form = ActiveForm::begin([
							// 'action' => '', 
							'id' => 'form-revision', 
							'method' => 'post',
							'enableClientValidation' => true,
							'options'=>['enctype'=>'multipart/form-data'] // important
						]); ?>
							<div class = "hide">
								<?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
								<?= $form->field($model, 'activate')->hiddenInput(['value' => 1]) ?>
								<?= $form->field($model, 'id_variable_control')->hiddenInput() ?>							
							</div>

							<div class="row">
								<div class="col-md-2 col-xs-6">
									<?php
									if($model->fecha_inspeccion)
										$model->fecha_inspeccion = date('Y-m-d', strtotime($model->fecha_inspeccion));
									else
										$model->fecha_inspeccion = date('Y-m-d');

									echo $form->field($model, 'fecha_inspeccion')->widget(DatePicker::classname(), [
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
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>

								<div class="col-md-2 col-xs-6">
									<?= $form->field($model, 'nro_inspeccion')->TextInput(['placeholder' => 'Nro Inspección']) ?>
								</div>
			
								<div class="col-md-8 col-xs-12">
									<?php
										echo Html::label($model->getAttributeLabel('id_activo_padre'));
										$array = [];$array_activos = [];
										foreach ($activos_empresa as $key => $value) {
											foreach ($value as $key1 => $value1) {
												if($key1 <> 'nombre'){							
												  $array[$value['nombre']] = $value1;
												}

												if(is_array($value1)){
													array_push($array_activos, $value1); 
												}
											}
										}
									?>
									<div style="position: relative;top: 0px;z-index: 1">
										<?php 
											if(!$model->id_activo_padre){
												echo Select2::widget([
													'id' => 'activo_padre',
													'name' => 'activo_padre',
													'data' => $array,
													'value' => $model->id_activo_padre,
													'language' => 'es',
													// 'size' => Select2::SMALL,
													'options' => [
														'placeholder' => 'Seleccione Activo ...',
													],
													'pluginOptions' => ['allowClear' => true],
													'pluginEvents' => [
													   "select2:select" => "function(e) {
															$('#inspeccionactivo-id_activo_padre').val(this.value);
															cargarEstructura(e.params.data.id);
															$('#label_activo_elegido').html(e.params.data.text)
															
														}",
													   "select2:unselect" => "function() {
															$('#estructura_activo').html('<img src=$icono_estructura>');
														}"
													]
												]);
											}else{
												foreach($array_activos AS $data){
													if($data[$model->id_activo_padre]){
														$activo_elegido = $data[$model->id_activo_padre];
														echo Html::label($data[$model->id_activo_padre],'',['class' => 'form-control']);
													}
												}
											}
										?>
									</div>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<div style="position: relative; height: 30px; top: -50px;z-index: 0">
										<?= $form->field($model, 'id_activo_padre')->textInput(['style' => 'border: none;'])->label('') ?>
									</div>
								</div>
							</div>

							<div class="clearfix"></div>

							<!-- Nav tabs -->
							<ul class="nav nav-tabs">
								<li class="active"><a href="#unitario" data-toggle="tab"><label>Inspección unitaria</label></a></li>
								<li><a href="#multiple" data-toggle="tab" onclick = ""><label>Inspección multiple</label></a></li>
							</ul>

							<!-- Tab panes -->
							<div class="tab-content">
								<div class="tab-pane active" id="unitario">
									<div class="clearfix"><br/></div>
									<div id = "div_estructura_activo" name = "div_estructura_activo" class="col-md-5 col-xs-12">
										<div style="position: relative;top: 0px;z-index: 1">
											<?=Html::label($model->getAttributeLabel('id_activo').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Debe seleccionar primero el activo"></span>','');?>
										</div>

										<div id = "estructura_activo" name = "estructura_activo">
											<img src='<?=$icono_estructura?>'>
										</div>

										<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										<div style="position: relative; height: 30px; top: -23px;z-index: 0">
											<?= $form->field($model, 'id_activo')->TextInput()->label('');?>
										</div>
									</div>

									<div class="col-md-7 col-xs-12">
										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('Marca nueva <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Campo dependiente del '.$model->getAttributeLabel('id_activo').'"></span>', '');
												echo Html::label('', 'nombre_marca_nueva', ['id'=> 'nombre_marca_nueva', 'class' => 'form-control']);
											?>
										</div>
										<div class="col-md-6 col-xs-12">
											<?php
												echo html::label('Clase activo <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Campo dependiente del '.$model->getAttributeLabel('id_activo').'"></span>', '');
												echo Html::label('', 'dimension_llanta', ['id'=> 'dimension_llanta', 'class' => 'form-control']);
											?>
										</div>

										<?php for($lineas=0;$lineas<8;$lineas++){?>
											<div class="col-md-12 col-xs-12 clearfix"></div>
										<?php }?>

										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('Marca temporal <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Campo dependiente del '.$model->getAttributeLabel('id_activo').'"></span>', '');
												echo Html::label('', 'nombre_marca_temporal', ['id'=> 'nombre_marca_temporal', 'class' => 'form-control']);
											?>
										</div>

										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('Modelo <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Campo dependiente del '.$model->getAttributeLabel('id_activo').'"></span>', '');
												echo Html::label('', 'nombre_modelo', ['id'=> 'nombre_modelo', 'class' => 'form-control']);
											?>
										</div>

										<?php for($lineas=0;$lineas<8;$lineas++){?>
											<div class="col-md-12 col-xs-12 clearfix"></div>
										<?php }?>

										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('Calidad repuesto <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Campo dependiente del '.$model->getAttributeLabel('id_activo').'"></span>', '');
												echo Html::label('', 'calidad_repuesto', ['id'=> 'calidad_repuesto', 'class' => 'form-control']);
											?>
										</div>

										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('Posición absoluta <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Campo dependiente del '.$model->getAttributeLabel('id_activo').'"></span>', '');
												echo Html::label('', 'posicion_absoluta', ['id'=> 'posicion_absoluta', 'class' => 'form-control']);
											?>
										</div>

										<?php for($lineas=0;$lineas<8;$lineas++){?>
											<div class="col-md-12 col-xs-12 clearfix"></div>
										<?php }?>

										<div class="col-md-4 col-xs-12">
											<?php
												echo Html::label('Última profundidad <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Profundidad tomada en la última medición"></span>','');
												echo Html::label('', 'ultima_profundidad', ['id'=> 'ultima_profundidad', 'class' => 'form-control']);
											?>
										</div>
									
										<div class="col-md-4 col-xs-12">
											<?= $form->field($model, 'valor_externo')->TextInput(['class' => 'form-control medicionesTomadas', 'placeholder' => 'Profundidad exterior']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>

										<div class="col-md-4 col-xs-12">
											<?= $form->field($model, 'valor_central')->textinput(['class' => 'form-control medicionesTomadas', 'placeholder' => 'profundidad centro']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>

										<?php for($lineas=0;$lineas<8;$lineas++){?>
											<div class="col-md-12 col-xs-12 clearfix"></div>
										<?php }?>

										<div class="col-md-4 col-xs-12">
											<?= $form->field($model, 'valor_interno')->TextInput(['class' => 'form-control medicionesTomadas', 'placeholder' => 'Profundidad interior']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>

										<div class="col-md-4 col-xs-12">
											<?php
												$data_content = "Valor mínimo valor entre ".$model->getAttributeLabel('valor_externo').", ".$model->getAttributeLabel('valor_central')." y ".$model->getAttributeLabel('valor_interno');
												echo Html::label('Profundidad baja <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'.$data_content.'"></span>','');
												echo Html::label(min($model->valor_externo, $model->valor_central, $model->valor_interno), 'profundidad_baja', ['id'=> 'profundidad_baja', 'class' => 'form-control']);
											?>
										</div>

										<div class="col-md-4 col-xs-12">
											<?php
												$data_content = "Valor promedio entre ".$model->getAttributeLabel('valor_externo').", ".$model->getAttributeLabel('valor_central')." y ".$model->getAttributeLabel('valor_interno');
												$resultado = number_format(((float)$model->valor_externo+(float)$model->valor_central+(float)$model->valor_interno)/3, 1, '.', ',');
												echo Html::label('Profundidad media <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'.$data_content.'"></span>','');
												echo Html::label(!$model->valor_externo?null:$resultado, 'profundidad_media', ['id'=> 'profundidad_media', 'class' => 'form-control']);
											?>
										</div>

										<?php for($lineas=0;$lineas<8;$lineas++){?>
											<div class="col-md-12 col-xs-12 clearfix"></div>
										<?php }?>

										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('Referencia Desgaste <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Referencia de Desgaste"></span>','');
												echo Html::label('0.0', 'referencia_desgaste', ['id'=> 'referencia_desgaste', 'class' => 'form-control']);
											?>
										</div>

										<div class="col-md-6 col-xs-12">
											<?php
												echo Html::label('Variable Control <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="<li>Nombre variable control activo</li><li>Campo dependiente del '.$model->getAttributeLabel('id_activo').'</li>"></span>','');
												echo Html::label('', 'nombre_variable_control', ['id'=> 'nombre_variable_control', 'class' => 'form-control']) 
											?>
										</div>

										<?php for($lineas=0;$lineas<8;$lineas++){?>
											<div class="col-md-12 col-xs-12 clearfix"></div>
										<?php }?>

										<div class="col-md-4 col-xs-12">
											<div style="position: relative;top: 0px;z-index: 1" class = "">
												<?php
													echo Html::label($model->getAttributeLabel('valor_variable_control_actual').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor actual de la variable de control del '.$model->getAttributeLabel('id_activo_padre').'"></span>');
													echo Html::textInput('valor_variable_control_actual_aux', $model->valor_variable_control_actual?number_format($model->valor_variable_control_actual,2,',','.'):'', [
														'id'=> 'valor_variable_control_actual_aux',
														'class' => 'form-control',
														'onkeyup' => 'formato_numero(this);',
														'onchange' => 'formato_numero(this)',
														'placeholder' => 'Valor Actual'
													]);
												?>
											</div>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											<div style="position: relative; height: 30px; top: -49px;z-index: 0">
												<?= $form->field($model, 'valor_variable_control_actual')->TextInput()->label('');?>
											</div>								
											<label id="kmsAct" class="text-info"></label>
										</div>

										<div class="col-md-4 col-xs-12">
											<?php
												echo Html::label('Presión recomendada <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-html="true" data-trigger="hover" data-content="<li>Presión recomendada</li><li>Campo dependiente del '.$model->getAttributeLabel('id_activo').'</li>"></span>','');
												echo Html::label('', 'valor_recomendado', ['id'=> 'valor_recomendado', 'class' => 'form-control']);
											?>
										</div>

										<div class="col-md-4 col-xs-12">
											<?= $form->field($model, 'valor_encontrado')->TextInput(['placeholder' => 'Presión encontrada']) ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>

										<h5 class="text-left" style=""><label>asignación empleados(falta guardar)</label></h5>
										<div class="panel panel-default">
											<div class="panel-body">
												<?php
													for($e=0;$e<Yii::$app->params['empleadosxtarea'];$e++){
														?>
															<div class="col-md-2 col-xs-12"><label><b>empleado <?=($e+1)?></b></label></div>
															<div class="col-md-10 col-xs-12">
																<?php
																	echo Select2::widget([
																		'id' => 'id_empleado-'.$e,
																		'name' => 'id_empleado-'.$e,
																		'data' => $array_empleados,
																		'value' => $model->inspeccionActivoEmpleados[$e]['id_empleado'],
																		'language' => 'es',
																		'size' => Select2::SMALL,
																		'options' => [
																			'placeholder' => 'Seleccione empleado ...',
																			'data-id' => 'Empleado '.($e+1),
																		],
																		'pluginOptions' => ['allowClear' => true],
																		'pluginEvents' => [
																		   "select2:select" => "function() {
																				data = [];
																				data['success'] = 0;
																				if(validarOtrosEmpleados(this.id, this.value) == 'N'){
																					$(this).val('').trigger('change');
																					data['msg'] = '<label>La persona que desea asignar como empleado ".($e+1)." ya esta asignado</label>';
																					lanzaRespuesta('CREACIÓN DE TAREAS', data);
																				}
																			}",
																		   "select2:unselect" => "function() {

																			}" 
																		]
																	]);
																?>
															</div>
															<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
												<?php }?>
											</div>
										</div>

									</div>

									<div class="col-md-12 col-xs-12 clearfix"><br/></div>

									<div class="col-md-12 col-xs-12 text-right">
										<?= Html::submitButton('<label>Crear Inspección</label>', 
											[
												'id' => 'Guardar', 
												'name' => 'Guardar', 
												'class' => 'btn btn-primary btn-xs',
												'data-toggle'=>'tooltip',
												'data-html'=> 'true',
												'data-placement'=>'top',
												'title' => '<label>Crear inspeccion activo seleccionado</label>',
											]) 
										?>
									</div>
								</div>

								<div class="tab-pane" id="multiple">
									<div class="clearfix"><br/></div>
									<div class="col-md-12 col-xs-12">
										<?=Html::label('Activos hijos <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Debe seleccionar primero el activo"></span>','');?>
									</div>

									<div class="col-md-12 col-xs-12 text-center table-responsive" style="">
										<table id = "informacionactivoshijos" class="table table-bordered table-striped">
											<thead>
												<tr>
													<th rowspan= "1" class="text-center" style = 'width: max-content;width:100px;'><label>Código<br/>Activo</label></th>
													<th rowspan= "1" class="text-center" style = 'width: max-content;width:100px;'><label>Profundidad<br/>Exterior</label></th>
													<th rowspan= "1" class="text-center" style = 'width: max-content;width:100px;'><label>Profundidad<br/>Centro</label></th>
													<th rowspan= "1" class="text-center" style = 'width: max-content;width:100px;'><label>Profundidad<br/>Interior</label></th>
													<th rowspan= "1" class="text-center" style = 'width: max-content;width:150px;'><label>nombre<br/>Variable Control</label></th>
													<th rowspan= "1" class="text-center" style = 'width: max-content;width:80px;'><label>Valor Actual<br/>Var. Control</label></th>
													<th rowspan= "1" class="text-center" style = 'width: max-content;width:80px;'><label>Presión<br/>Encontrada</label></th>
												</tr>
											</thead>
											<tbody></tbody>
										</table>

										<div class="row">
											<div class = "col-md-2 text-left">
												<h5><span id ="total_activos" class="label label-default"></em></span></h5>
											</div>
										</div>

										<div class="row"><br/></div>			

										<div class="rows text-right">
											<?php
												echo Html::button('<label>Crear Inspecciones</label>',
													[
													'id' => 'GuardarInspecciones', 
													'name' => 'GuardarInspecciones', 
													'class' => 'btn btn-xs btn-primary',
													'data-toggle'=>'tooltip',
													'data-html'=> 'true',
													'data-placement'=>'top',
													'title' => '<label>Crear inspecciones activos</label>', 
												]);
											?>
										</div>
										<br/>
									</div>
								</div>
							</div>
						<?php ActiveForm::end(); ?>
					</div>
				</div>
            </div>
        </div>
    </div>
</div>

<ul id="menuCapa" class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
	<li role="presentation">
	  <a id = "seleccion" role="menuitem" tabindex="-1" href="#"><label>Seleccionar / Quitar selección(Doble click)</label></a>
	</li>	
	<li role="presentation" class="divider"></li>	
	<li role="presentation">
	  <a id = "historial" role="menuitem" tabindex="-1" href="#"><label>Ver historial</label></a>
	</li>
</ul>

<?php
    Modal::begin([
        'id' => 'myModal',
        'header' => '',
        'footer' => '',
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
	
	//Modal para ver historial inspecciones activos
	Modal::begin([
		'header'=>'<h4><label>Historial inspecciones activo</label></h4>',
		'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
		'id'=>'historial_inspecciones_activos',
		'size'=>'modal-lg',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		echo "<div id='updateModalContent'></div>";
	Modal::end();
	
	//Modal para ver novedades realizadas
	Modal::begin([
		'header'=>'<h4><label>Novedades realizadas</label></h4>',
		'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
		'id'=>'novedades_inspecciones_activos',
		'size'=>'modal-lg',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		?>
			<p class="text-right">
				<?php
				if($existente != 'N'){
					echo Html::button('<i class="glyphicon glyphicon-file"></i> Crear Novedad', [
						'id' => 'btn-novedad', 
						'type' => 'button', 
						'title' => '<label>Crear Novedad al activo hijo seleccionado</label>', 
						'class' => 'btn btn-xs btn-default',
						'onclick' => "",
						'data-placement' => 'bottom',
						'data-toggle' => 'tooltip',
						'data-html' => 'true',
					]);
				}
				?>
			</p>

			<table class="table table-striped table-condensed table-bordered">
				<thead>
					<tr>
						<th><label>Fecha reporte</label></th>
						<th><label>Activo</label></th>
						<th><label>Valor variable</label></th>
						<th><label>Modo detección</label></th>
						<th><label>Lugar operación</label></th>
						<th><label>Novedad</label></th>
						<th><label>Observaciones</label></th>
					</tr>
				</thead>
				<tbody>
					<?php
						// echo "<pre>";print_r($model->alistamientos[0]);
						foreach($model->alistamientos AS $data_novedad){
							?>
								<tr>
									<td><label><?=$data_novedad->attributes['fecha_reporte']?></label></td>
									<td><label><?=$data_novedad->activo->codigo.' - '.$data_novedad->activo->placa.''.$data_novedad->activo->nombre?></label></td>
									<td><label><?=number_format($data_novedad->attributes['valor_variable'])?></label></td>
									<td><label><?=$data_novedad->modoDeteccion->nombre?></label></td>
									<td><label><?=$data_novedad->lugarOperacion->nombre?></label></td>
									<td><label><?=$data_novedad->attributes['novedad']?></label></td>
									<td><label><?=$data_novedad->attributes['instruccion_recibida']?></label></td>
								</tr>
							<?php
						}
					?>
				</tbody>
			</table>
		<?php		
	Modal::end();
?>

<script type="text/javascript">
	var titulo_msg = '<label>Inspecciones Activos</label>';
    var contador_filas = 1000;
    var array_activos = <?=json_encode($array_activos, false)?>;
    var array_id_inspeccion = <?=json_encode($array_id_inspeccion, false)?>;
	// console.log(array_activos);
    $(document).ready(function(){
		$('#inspeccionactivo-id_activo').hide();

		$('[data-toggle="tooltip"]').tooltip();		
		if('<?=$existente;?>' != 'N'){
			cargarEstructura('<?=$model->id_activo_padre?>');
			$('#activo').val('<?=$model->id_activo?>');
			variablesControl('<?=$model->id_activo_padre?>');
			consultaInformacion('<?=$model->id_activo?>');
		}

		// Si se creo una inspección se envia el mensajes de confirmación
		if('<?=$nueva_insercion;?>'=='S'/* || '<?=$edicion;?>'=='S'*/){
			console.log (array_id_inspeccion);
			var id_inspeccion = '';var id_activo = '';
			$.each(array_id_inspeccion, function(key, value) {
				id_inspeccion = key;
				id_activo = value;
			});

			var mensaje = '<label>la inspección <em><u>'+id_inspeccion+'</u></em> para el activo <em><u>'+id_activo+'</u></em> fue creada/actualizada correctamente.<br/>¿Desea crear novedades a ésta inspección?</label>';
			// Se recarga de esta forma para resetear la variable nueva_insercion.
			lanzaConfirmacion(titulo_msg, mensaje, "javascript:$('#btn-novedad').click()");
			$("#BtnCerrar").attr("onclick", "recargarPagina()");
		}

		// Poner fecha actual inicialmente en el campo fecha reporte
		// var d = new Date();
		// var mes = ((d.getMonth().length+1) === 1)? (d.getMonth()+1) : '0' + (d.getMonth()+1);
		// var strDate = d.getFullYear() + "-" + mes + "-" + d.getDate();
		// $('#inspeccionactivo-fecha_inspeccion').val(strDate).trigger('change');

		$(".medicionesTomadas").keyup(function() {			
			var minimo = Math.min(parseFloat($('#inspeccionactivo-valor_interno').val()), parseFloat($('#inspeccionactivo-valor_central').val()), parseFloat($('#inspeccionactivo-valor_externo').val()));
			var promedio = (parseFloat($('#inspeccionactivo-valor_interno').val())+parseFloat($('#inspeccionactivo-valor_central').val())+parseFloat($('#inspeccionactivo-valor_externo').val()))/3;
			$('#profundidad_baja').html(minimo?minimo:'');
			$('#profundidad_media').html(promedio?parseFloat(promedio).toFixed(2):'');
			calcularReferenciaDesgaste();
		});

		$("#valor_variable_control_actual_aux").keyup(function() {
			if(this.value){
				$("#inspeccionactivo-valor_variable_control_actual").val(this.value.replace(/,/g, ''));
			}
		});

        $('#Guardar').on('click', function () {
			$("#loading").removeClass("hide");
            var $btn = $(this).button('loading');
            var data = [];

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
            $(".panel-body input, select").each(function() {
                if(($(this).attr('aria-required') == 'true' && !$(this).val()) || $(this).attr('aria-invalid') == 'true'){
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';
				lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
                $('#loading').addClass('hide');
				event.preventDefault();
				return false;
            }

            //validar que se no haya errores en datos digitados segun modelo
            $(".help-block").each(function() {
                if($(this).html()){
                    datos_completos = 'N';
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>La información digitada es incorrecta</label>';
                lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
                $('#loading').addClass('hide');
				event.preventDefault();
				return false;
            }

            if(!$('#inspeccionactivo-fecha_inspeccion').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija la fecha de reporte para la inspección</label>';
                lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
				$("#loading").addClass("hide");
				event.preventDefault();
                return false;
           }

            if(!$('#inspeccionactivo-id_activo').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija el activo hijo para la inspección</label>';
                lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
				$("#loading").addClass("hide");
				event.preventDefault();
                return false;
            }

            if(!$('#inspeccionactivo-valor_variable_control_actual').val()){
                data['success'] = 0;
                data['msg'] = '<label>Digite el valor de la variable control del vehículo para la inspección</label>';
                lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
				$("#loading").addClass("hide");
				event.preventDefault();
                return false;
            }

            if (!/^[0-9]*(\.?)[0-9]+$/.test($('#inspeccionactivo-valor_variable_control_actual').val().replace(/,/g, ''))){
                data['success'] = 0;
                data['msg'] = '<label>Valor de la variable de control no válido</label>';
                lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
				$("#loading").addClass("hide");
				event.preventDefault();
                return false;
            }

			// Consultar información variable control para realizar validaciones
			valor_minimo = 0;valor_maximo=0;
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'id_activo': $('#inspeccionactivo-id_activo_padre').val()},
                success: function (resp) {
					if(resp){
						$.each(resp, function(key, value) {
							$.each(value, function(key1, value1) {
								if (value1 instanceof Object == true) {
									if(value1.num_variable == 1){
										titulo_variable = value1.nombre_variable;
										valor_minimo = value1.ValorMin;
										valor_maximo = value1.ValorMax;
										valor_variable = value1.valor_var;
										fecha_inferior = value1.fecha_inferior.split(' ')[0].split('-');
										iedKms = value1.iedKms;
									}
								}
							});
						});
					}
                }
            });

			if(parseFloat(valor_minimo) > parseFloat($('#inspeccionactivo-valor_variable_control_actual').val())){
				data['success'] = 0;
				data['msg'] = '<label>Valor de la variable de control actual es menor o igual que el último registrado</label>';
				lanzaRespuesta(titulo_msg, data);
				$btn.button('reset');
				$("#loading").addClass("hide");
				event.preventDefault();
				return false;
			}
 
			if(parseFloat(valor_maximo) < parseFloat($('#inspeccionactivo-valor_variable_control_actual').val())){
				data['success'] = 0;
				//Validar que el ied no sea mayor al maximo definido en el formulario de activo
				if(valor_maximo == -1){
					data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo</label>';
				}else{
					data['msg'] = '<label>Valor de la variable de control actual es mayor al permitido ('+valor_maximo+')</label>';
				}

				lanzaRespuesta(titulo_msg, data);
				$btn.button('reset');
				$("#loading").addClass("hide");
				event.preventDefault();
				return false;
			}
			
			$('#form-revision').submit();
		});

        $('#GuardarInspecciones').on('click', function () {
			$("#loading").removeClass("hide");
            var $btn = $(this).button('loading');
            var data = [];

            if(!$('#inspeccionactivo-fecha_inspeccion').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija la fecha de reporte para la inspección</label>';
                lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
				$("#loading").addClass("hide");
				event.preventDefault();
                return false;
           }

            if(!$('#inspeccionactivo-id_activo_padre').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija el activo para la inspección</label>';
                lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
				$("#loading").addClass("hide");
				event.preventDefault();
                return false;
            }

			var array_data = {};
            var datos_completos = 'S';var id_activo = '';var activo = '';var array = {};
			$('#informacionactivoshijos tbody tr input').each(function(e, v) {
				if($(v).context.attributes.id.value == 'id_activo'){
					id_activo = $(v).context.attributes.value.value;
					activo = $('#codigoactivo_'+id_activo).html();
					array = {};
				}else{
					if(!$('#'+$(v).context.attributes.id.value).val() && $(v).hasClass("requerido")){
						// console.log('SI = ', $(v).context.attributes.id.value)
						if($(v).context.attributes.placeholder){
							data['msg'] = '<label>El campo <em>'+$(v).context.attributes.placeholder.value+'</em> en el activo <u>'+activo+'</u> es obligatorio</label>';
							datos_completos = 'N';
						}
					}else{
						// console.log('SI2 = ', $(v).context.attributes.id.value)

						if(!$('#'+$(v).context.attributes.id.value).val() && $(v).hasClass("requerido") /*&& $(v).context.attributes.placeholder*/){
							data['msg'] = '<label>El valor del campo <em>'+$(v).context.attributes.placeholder.value+'</em> en el activo <u>'+activo+'</u> deber ser un número</label>';
							datos_completos = 'N';
						}

						if($('#'+$(v).context.attributes.id.value).val()){
							// validacion profundidades
							if($(v).hasClass("medicionesTomadas") || $(v).hasClass("classNumero")){
								if (!/^[0-9]*(\.?)[0-9]+$/.test($('#'+$(v).context.attributes.id.value).val())){
									data['msg'] = '<label>El valor del campo <em>'+$(v).context.attributes.placeholder.value+'</em> en el activo <u>'+activo+'</u> deber ser un número</label>';
									datos_completos = 'N';
								}else{
									array[$(v).context.attributes.id.value] =  parseFloat($('#'+$(v).context.attributes.id.value).val().replace(/,/g, ''));
									array_data[id_activo] = array;
								}
							}

							// validacion valor variable control
							if(parseFloat($('#'+$(v).context.attributes.id.value).val().replace(/,/g, '')) && $(v).context.attributes["data-min"]){
								// console.log('data-min  = ',$(v).context.attributes["data-min"].value);
								// console.log('data-max  = ',$(v).context.attributes["data-max"].value);

								if (!/^[0-9]*(\.?)[0-9]+$/.test($('#'+$(v).context.attributes.id.value).val().replace(/,/g, ''))){
									// data['msg'] = '<label>Valor de la variable de control no válido</label>';
									data['msg'] = '<label>El valor del campo <em>'+$(v).context.attributes.placeholder.value+'</em> en el activo <u>'+activo+'</u> deber ser un número</label>';
									datos_completos = 'N';
								}

								if(parseFloat($(v).context.attributes["data-min"].value) > parseFloat($('#'+$(v).context.attributes.id.value).val().replace(/,/g, ''))){
									data['msg'] = '<label>El valor del campo <em>'+$(v).context.attributes.placeholder.value+'</em> en el activo <u>'+activo+'</u> es menor o igual que el último registrado</label>';
									datos_completos = 'N';
								}

								if(parseFloat($(v).context.attributes["data-max"].value) < parseFloat($('#'+$(v).context.attributes.id.value).val().replace(/,/g, ''))){
									//Validar que el ied no sea mayor al maximo definido en el formulario de activo
									if($(v).context.attributes["data-max"].value == -1){
										data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo <u>'+activo+'</u></label>';
									}else{
										data['msg'] = '<label>El valor del campo <em>'+$(v).context.attributes.placeholder.value+'</em> en el activo <u>'+activo+'</u> es mayor al permitido ('+$(v).context.attributes["data-max"].value+')</label>';
									}
									datos_completos = 'N';
								}

								array[$(v).context.attributes.id.value] =  parseFloat($('#'+$(v).context.attributes.id.value).val().replace(/,/g, ''));
								array_data[id_activo] = array;
							}
						}
					}
				}
			});

            if(datos_completos == 'N'){
                data['success'] = 0;
				lanzaRespuesta(titulo_msg, data);
                $btn.button('reset');
                $('#loading').addClass('hide');
				return false;
            }

			// Guardar Inpecciones
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fmasivoinspecciones'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {
					'fecha_inspeccion' : $('#inspeccionactivo-fecha_inspeccion').val(),
					'nro_inspeccion' : $('#inspeccionactivo-nro_inspeccion').val(),
					'id_activo' : $('#activo_padre').val(),
					'data_inspecciones': array_data
				},
                success: function (resp) {
					// console.log(resp.array_id_inspecciones)
					if(resp.success == 0){
						lanzaRespuesta(titulo_msg, resp);
						$('#GuardarInspecciones').button('reset');
					}else{
						var string_ids = '<ul>'
						$.each(resp.array_id_inspecciones, function(key, value) {
							string_ids+='<li><label>Inspección <em><u>#'+key+'</u></em> para el activo <em><u>'+value+'</u></em></label></li>'
						});
						string_ids+='</ul>';

						var mensaje_informativo = '<p><span class="label label-info" style="display: table;"><label>Para crear novedades dirijase al listado de inspecciones busque la inspección deseada <br/>y realice su respectiva edición</label></span></p>';
						var mensaje = [];
						mensaje['success'] = resp.success;
						mensaje['msg'] = '<p>'+resp.msg+'</p><p><small>'+string_ids+'</small></p><p>'+mensaje_informativo+'</p>';

						lanzaRespuesta(titulo_msg, mensaje);
					}
					$("#loading").addClass("hide");
                }
            });
		});

		$('#btn-novedad').click(function (e) {
			var data = [];
            if(!$('#inspeccionactivo-fecha_inspeccion').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija la fecha de inspección para la inspección</label>';
                lanzaRespuesta(titulo_msg, data);
                return false;
            }

            if(!$('#inspeccionactivo-id_activo').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija el activo hijo para la inspección</label>';
                lanzaRespuesta(titulo_msg, data);
                return false;
            }

            if(!$('#inspeccionactivo-valor_variable_control_actual').val()){
                data['success'] = 0;
                data['msg'] = '<label>Digite el valor de la variable control del activo hijo para la inspección</label>';
                lanzaRespuesta(titulo_msg, data);
                return false;
            }

			if (!/^[0-9]*(\.?)[0-9]+$/.test($('#inspeccionactivo-valor_variable_control_actual').val())){
                data['success'] = 0;
                data['msg'] = '<label>Valor de la variable de control no válido</label>';
                lanzaRespuesta(titulo_msg, data);
                return false;
            }		

			var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=vehiculo%2Fsolnovedad';
			var form = $('<form class="hide" action="' + url + '" method="post">' +
				'<input type="text" name="modulo" value="'+<?="'".Html::encode($modulo)."'";?>+'" />' +
				'<input type="text" name="id_inspeccion_activo" value="'+<?=(isset($model->id_inspeccion_activo)?$model->id_inspeccion_activo:'null')?>+'" />' +
				'<input type="text" name="id_activo" value="'+$('#inspeccionactivo-id_activo').val()+'" />' +
				'<input type="text" name="fecha_inspeccion" value="'+$('#inspeccionactivo-fecha_inspeccion').val()+'" />' +
				'<input type="text" name="valor_variable_control" value="'+$('#inspeccionactivo-valor_variable_control_actual').val()+'" />' +
				'</form>');
			$('body').append(form);
			$(form).submit();
		});
	});

	function cargarEstructura(id_activo){
		// Poner imagen cargando
		$('#estructura_activo').html('<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Festructuraactivo'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_activo': id_activo},
			success: function (data) {
				$('#estructura_activo').html(data);
				
				if($('#inspeccionactivo-id_activo').val())
					seleccionarActivo($('#estructura_activo ul li[id="'+$('#inspeccionactivo-id_activo').val()+'"]')[0].attributes.name.value);

				cargarInspeccionMultiple()
			}
		});
	}

	// Agregar clase active al activo seleccionado
	function seleccionarActivo(obj){		
		if(typeof(obj) !== 'object') {
			var id = $('#estructura_activo ul li[name="'+obj+'"]').attr('id');
			var name = obj;
		}else{
			var id = $(obj).context.attributes.id.value;
			var name = $(obj).context.attributes.name.value;
		}
		
		// Se quita las selecciones existentes
		$('#estructura_activo ul li').removeClass('active');
		$('#inspeccionactivo-id_activo').val('');
		
		// console.log('li = ' , 'li[name="'+name+'"][id='+id+']');
		if($('#estructura_activo ul li[name="'+name+'"][id='+id+']').hasClass('active')){
			$('#estructura_activo ul li[name="'+name+'"][id='+id+']').removeClass('active');
		}else{
			$('#estructura_activo ul li[name="'+name+'"][id='+id+']').addClass('active');
			$('#inspeccionactivo-id_activo').val(id);
			$('input[id=inspeccionactivo-id_activo]').val(id);

			variablesControl($('#inspeccionactivo-id_activo_padre').val());
			consultaInformacion(id);
		}
	}

    function variablesControl(id_activo){
		// Consultar información variable control para realizar validaciones
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'id_activo': id_activo},
			success: function (resp) {
				if(resp){
					$.each(resp[id_activo], function (i,v) {
						if(v.num_variable == 1){
							id_variable_capturada = i;
							titulo_variable = v.nombre_variable;
							valor_minimo = v.ValorMin;
							valor_maximo = v.ValorMax;
							valor_variable = v.valor_var;
							fecha_inferior = v.fecha_inferior.split(' ')[0].split('-');
							iedKms = v.iedKms;
						}
					});

					$('#nombre_variable_control').html(titulo_variable);

					var aFecha1 = fecha_inferior;
					var aFecha2 = $('#inspeccionactivo-fecha_inspeccion').val().split(' ')[0].split('-');
					var fFecha1 = Date.UTC(aFecha1[0],aFecha1[1]-1,aFecha1[2]);
					var fFecha2 = Date.UTC(aFecha2[0],aFecha2[1]-1,aFecha2[2]);
					var dif = fFecha2 - fFecha1;
					var dias = Math.floor(dif / (1000 * 60 * 60 * 24));
					
					// console.log(dias);
					valor_maximo = parseFloat(valor_variable)+((dias*parseFloat(iedKms))+parseFloat(iedKms));

					$('#inspeccionactivo-id_variable_control').val(id_variable_capturada);

					if('<?=$edicion?>' != 'S'){
						$('#inspeccionactivo-valor_variable_control_actual').val(valor_maximo);
						$('#valor_variable_control_actual_aux').val(valor_maximo);
					}

					//Validar que el ied no sea mayor al maximo definido en el formulario de activo
					var data = [];
					if(valor_maximo == -1){
						$('#inspeccionactivo-valor_variable_control_actual').val(0);
						$('#valor_variable_control_actual_aux').val(0);
						data['success'] = 0;
						data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo. Revise los incrementos</label>';
						lanzaRespuesta(titulo_msg, data);
					}

					$('#kmsAct').html('Último registro: '+valor_variable);
				}
			}
		});
	}

	function consultaInformacion(id_activo){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fconsultainformacion'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'id_activo': id_activo},
			success: function (resp) {
				if(resp){
					$('#nombre_marca_nueva').html('');
					$('#dimension_llanta').html('');
					$('#nombre_marca_temporal').html('');
					$('#nombre_modelo').html('');
					$('#calidad_repuesto').html('');
					$('#posicion_absoluta').html('');
					$('#ultima_profundidad').html('');
					$('#valor_recomendado').html('');

					$.each(resp, function (i,v) {
						// console.log(v)
						$('#nombre_marca_nueva').html(v.marca_nueva);
						$('#dimension_llanta').html(v.clase_parte);
						$('#nombre_marca_temporal').html(v.marca_temporal);
						$('#nombre_modelo').html(v.modelo);
						$('#calidad_repuesto').html(v.calidad_repuesto);
						$('#posicion_absoluta').html(v.posicion_absoluta);
						$('#ultima_profundidad').html(v.ultima_profundidad);
						$('#valor_recomendado').html(v.presion_recomendada);
					});
					calcularReferenciaDesgaste();
				}
			}
		});
	}

	function calcularReferenciaDesgaste(){
		$('#referencia_desgaste').html('');
		var ultima_profundidad = parseInt($('#ultima_profundidad').html()?$('#ultima_profundidad').html():0);
		var mm_desgaste = ultima_profundidad - parseInt($('#profundidad_baja').html());
		var mm_remanente = ultima_profundidad - mm_desgaste;
		var rodado = (ultima_profundidad - parseInt($('#profundidad_baja').html())) <= 0 ? '' : 100 - (mm_remanente - 2) / ultima_profundidad;

		// console.log('ultima_profundidad = ', ultima_profundidad)
		// console.log('mm_desgaste = ', mm_desgaste)
		// console.log('mm_remanente = ', mm_remanente)
		// console.log('profundidad_baja = ', parseInt($('#profundidad_baja').html()))
		// console.log('rodado = ', rodado)
		// console.log('==============================')

		if (rodado == "") {
			var valor = "Error-revisar datos";
		} else {
			if (rodado > 99) {
				var valor = "Vida consumida del 100%";
			} else {
				if (rodado > 90) {
					var valor = "Vida consumida del 90% - 99%";
				} else {
					if (rodado > 71) {
						var valor = "Vida consumida del 71% - 89%";
					} else {
						if (rodado > 50) {
							var valor = "Vida consumida del 50% - 70%";
						} else {
							if (rodado > 0) {
								var valor = "Vida consumida del 0% - 50%";
							}
						}
					}
				}
			}
		}

		$('#referencia_desgaste').html(valor);
	}

	function recargarPagina(){
		$("#loading").removeClass("hide");
		window.location.replace("index.php?r=controlactivos%2Fcreateinspeccion");
	}

	// Se muestra menu desde estructura ejes. Se usa este funcion porque estos objetos(li se crean mediante javascript)
	function mostrarMenuSecundario(objeto){
		objeto.addEventListener('mouseup', function(e){
			// console.log('e = ', e.button);
			if (e.button == 2){
				$("#menuCapa").css("top", e.pageY - 20);
				$("#menuCapa").css("left", e.pageX - 20);
				$("#menuCapa").show('fast');

				$("a#historial").attr('onclick', 'consultarHistorico("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
				$("a#seleccion").attr('onclick', 'seleccionarActivo("'+$(objeto).context.attributes.name.value+'")');

				// Quitar menú contextual del propio navegador para que no se solapen ambos menús
				window.oncontextmenu = function () {
					return false;
				}
			}
		})
	}

	// Si el puntero sale del menu
	$('#menuCapa').mouseleave(function(e) {
		$("#menuCapa").hide();
		// Poner menú contextual del propio navegador
		window.oncontextmenu = function () {
			return true;
		}
	});

	// Se consulta informacion de activos hijos montados en el activo padre elegido
	function consultarHistorico(idactivo, codactivo){
		// console.log(idactivo, codactivo)
		$('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformacioninspeccionesactivo'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'id_activo_padre' : $('#activo_padre').val(),'id_activo' : idactivo},
            success: function (data) {
				// console.log(data);

				var tabla_movimientos ='<div class = "col-md-12 col-xs-12"><button type="button" onclick="descargaExcel('+idactivo+')" class="btn btn-default btn-xs dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Exportar Todo</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button></div>';
				tabla_movimientos+= '<div class = "text-center"><h4><label>Activo '+codactivo+'</label></h4></div><div id = "tableinformacionhistoricaactivo" class = "text-center table-responsive"><table id = "informacionhistoricaactivo" class="table table-bordered table-striped"><thead></thead><tbody></tbody></table></div>';
				$("#historial_inspecciones_activos div#updateModalContent").html(tabla_movimientos);

				var array_campos_descartados = [
					"bodega_destino",
					"posicion_en_eje",
					"fecha_creacion",
					"marca_inicial",
					"marca_remanofactura",
					"Nombre_del_tecnico",
					"oficio",
					"presion_actual",
					"observacion_tarea_mantto",
					"transaccion",
					"observacion_transaccion",
					"calidad_repuesto_inicial",
					"estado_control_activo",
					"usuario_recibe_id",
					"tipo_transaccion",
					"id_estructura_activo",
					"motivo_id",
					"Duración_total_por_cada_vida_en_km",
					"Duración_total_por_cada_vida_en_días",
					"mm_desecho",
					"costo_desecho",
					"indice_remanofactura",
				];

				if(data.length){
					var cad_head = '';
					$.each(data[0], function(key, data1) {
						// console.log(key, $.inArray(key, array_campos_descartados));
						if($.inArray(key, array_campos_descartados)<0){
							cad_head+='<th><label>'+key.replace(/_/g, ' ')+'</label></th>';
						}
					});
					$('#informacionhistoricaactivo thead').html('<tr>'+cad_head+'</tr>');

					var cad_body = '';limite_mostrar = 15;
					$.each(data, function(key, data1) {
						if(key <= limite_mostrar){
							cad_body+='<tr>';
							$.each(data1, function(key2, data2) {
								if($.inArray(key2, array_campos_descartados)<0){
									cad_body+='<td>'+(data2 == null?'':data2)+'</td>';
								}
							});
							cad_body+='</tr>';
						}
					});
					$('#informacionhistoricaactivo tbody').html(cad_body);
				}else{
					$('#informacionhistoricaactivo tbody').html('<h1 class="text-center"><span class="label label-info" style="color:#000;"><label><em>No hay historial</em></label></span></h1><br/>');
				}

				$("#historial_inspecciones_activos").modal('show');
				$('#loading').addClass('hide');
				$('[data-toggle="tooltip"]').tooltip();
            }
        });
	}

	function cargarInspeccionMultiple(){
		var idactivo = $('#inspeccionactivo-id_activo_padre').val();		
		$('#informacionactivoshijos tbody').html('');
		$('#estructura_activo ul li').each(function(e, v) {
			// Consultar información variable control
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
				type: 'post',
				async: true, 
				dataType: "json",
				data: {'id_activo': $(v).context.attributes.id.value},
				// data: {'id_activo': id_activo},
				success: function (resp) {
					// console.log(resp);
					if(resp){
						$.each(resp[$(v).context.attributes.id.value], function (i,v) {
							if(v.num_variable == 1){
								id_variable_capturada = i;
								titulo_variable = v.nombre_variable;
								valor_minimo = v.ValorMin;
								valor_maximo = v.ValorMax;
								valor_variable = v.valor_var;
								fecha_inferior = v.fecha_inferior.split(' ')[0].split('-');
								iedKms = v.iedKms;
							}
						});

						var body ='<tr>';
						body+='<td class="text-left hide"><input type="hidden" id="id_activo" class="requerido" value = "'+$(v).context.attributes.id.value+'">/td>';
						body+='<td class="text-left"><label id = "codigoactivo_'+$(v).context.attributes.id.value+'">'+$(v).context.attributes.name.value+'</label></td>';
						body+='<td><input type="text" id="valor_externo_'+$(v).context.attributes.id.value+'" class="form-control medicionesTomadas" placeholder="Profundidad exterior"></td>';
						body+='<td><input type="text" id="valor_central_'+$(v).context.attributes.id.value+'" class="form-control medicionesTomadas" placeholder="Profundidad centro"></span></td>';
						body+='<td><input type="text" id="valor_interno_'+$(v).context.attributes.id.value+'" class="form-control medicionesTomadas" placeholder="Profundidad interior"></td>';
						body+='<td class="text-left"><label>'+titulo_variable+'</label></td>';
						body+='<td class="text-left hide"><input type="hidden" id="id_variable_control_'+$(v).context.attributes.id.value+'" class="classNumero requerido" value = "'+id_variable_capturada+'">/td>';
						body+='<td><input type="text" id="valor_variable_control_'+$(v).context.attributes.id.value+'" class="form-control requerido" data-min="'+valor_minimo+'" data-max="'+valor_maximo+'" value="'+valor_maximo+'" onkeyup="formato_numero(this);" onchange="formato_numero(this)" placeholder="Valor Actual"><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></td>';
						body+='<td><input type="text" id="valor_encontrado_'+$(v).context.attributes.id.value+'" class="form-control classNumero" placeholder="Presión encontrada"></td>';
						body+='</tr>';
					}
					$('#informacionactivoshijos tbody').append(body);
				}
			});
		});
		$('#total_activos').html('Total activos hijos <em>'+$('#estructura_activo ul li').length+'</em>');
	}

    function descargaExcel(idactivo){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="Historialinspeccionesactivo" />' +
          '<input type="text" name="id_activo_padre" value = "'+$('#activo_padre').val()+'" />' +
          '<input type="text" name="id_activo" value = "'+idactivo+'" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }
</script>