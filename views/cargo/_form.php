<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\widgets\DateTimePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Cargo */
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
// echo"<pre>";print_r($array_equipos);die;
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
	
	.panel_taxonomia {
		border: 1px solid #DDDDDD;
		overflow: auto;
		min-height: 100px !important;
		max-height: 400px !important;
	}
	
	.panel_taxonomia a.jstree-anchor, .panel_taxonomia li.jstree-node,  .panel_taxonomia li.jstree-leaf, .panel_taxonomia li.jstree-last{
        font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.15em) !important;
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
					<div class="col-md-12 col-xs-12">
						<?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
					</div>

                    <div class="col-md-12 clearfix"><br/></div>

                    <div class="col-md-12 col-xs-12">
						<?php $form = ActiveForm::begin([
							'options'=>['id' => 'form','enctype'=>'multipart/form-data'] // important
						]); ?>
							<div class= "hide">
								<?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
								<?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
							</div>

							<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingOne">
										<h4 class="panel-title">
											<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
												<label>IDENTIFICACIÓN Y UBICACIÓN EN LA ORGANIZACIÓN</label>
											</a>
										</h4>
									</div>
									<div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
										<div class="panel-body">
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-3 col-xs-12">
													<?php
														if(empty($model->codigo) || isset($permisos[11])){
															echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);
														}else{
															echo '<label>Código</label><br><label class="form-control">'.strtoupper($model->codigo).'</label>';
														}
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>

												<div class="col-md-9 col-xs-12">
													<?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
											</div>

											<div class = "col-md-12 col-xs-12">
												<div class="col-md-6 col-xs-12">
													<?php
														echo $form->field($model, 'id_area')->widget(Select2::classname(), [
															'data' => $array_area,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione area ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														echo $form->field($model, 'responsable_ejecucion')->widget(Select2::classname(), [
															'data' => ['0' => 'NO', '1' => 'SI'],
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione responsable...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
					
												<div class="col-md-3 col-xs-12">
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

											<div class = "col-md-12 col-xs-12">
												<div class="col-md-2 col-xs-12">
													<?= $form->field($model, 'valor_bono')->textInput(['maxlength' => true]) ?>
												</div>											

												<div class="col-md-4 col-xs-12">
													<?php
														// echo "<pre>fecha_ultima_novedad = ";print_r($fecha_ultima_novedad);
														// echo "<pre>fecha_vigencia = ";print_r($fecha_vigencia);
														if(!$model->id_cargo){
															$startDate = null;	
															$endDate = date('Y-m-d H:i:s');
														}else{
															// Se permite fecha mayores a la ultima novedad registrada. Caso tambiem aplica si no existe novedades en el empleado
															$startDate = $fecha_ultima_novedad;
															$endDate = null;
														}

														echo Html::label('Fecha Inicial Vigencia Bono <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Ésta es la fecha desde la cual comenzará a regir el '.$model->getAttributeLabel('valor_bono').'"></span>');
														echo DateTimePicker::widget([
															'id' => 'fecha_vigencia', 
															'name' => 'fecha_vigencia', 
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
													?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?php
														echo $form->field($model, 'nivel_proceso')->widget(Select2::classname(), [
															'data' => Yii::$app->params['nivel_cargo_en_proceso'],
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>
											</div>

											<div class="col-md-12 col-xs-12">
												<div class="col-md-4 col-xs-12">
													<?= $form->field($model, 'cargo_padre_id')->widget(Select2::classname(), [
														'data' => $array_cargos,
														'language' => 'es',
														'options' => ['class' => 'claseCreacion', 'placeholder' => 'Seleccione padre ...', 'disabled' => $disabled],
														'pluginOptions' => [
															'allowClear' => true
														],
														'pluginOptions' => ['allowClear' => true],
														'pluginEvents' => [
															"select2:select" => "function() {
																$('#nombre_nodo').val('');
															}",
															"select2:unselect" => "function() {
															}" 
														]
													])->label($model->getAttributeLabel('cargo_padre_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="si se deja sin selección. Tomará como padre el nodo raíz del árbol"></span>');
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														echo '<label>cargos directos que le reportan <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad de cargos hijos" data-original-title="" title=""></span></label>';
														echo '<br><label class="form-control">'.$cantidad_cargos_reportan.'</label>';
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														echo '<label>Nro personas cargos que le reportan <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad de personas pertenecientes a los cargos hijos" data-original-title="" title=""></span></label></label>';
														echo '<br><label class="form-control">'.$cantidad_personas_cargos_reportan.'</label>';
													?>
												</div>

												<div class="col-md-2 col-xs-12">
													<?= $form->field($model, 'ponderacion')->textInput(['maxlength' => true]) ?>
												</div>
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

											<div class = "col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12">
													<?= $form->field($model, 'mision')->textarea(['rows' => 3]) ?>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingTwo">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												<label>GENERALIDADES DEL CARGO</label>
											</a>
										</h4>
									</div>
									<div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
										<div class="panel-body">
											<div class="col-md-12 col-xs-12">
												<?= $form->field($model, 'generalidades')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-12 col-xs-12">
												<?= $form->field($model, 'activos_a_cargo')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'informacion_confidencial')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'valores_entregados')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'focos_atencion')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'informes_entregados')->textarea(['rows' => 3]) ?>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingThree">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
												<label>FORMACIÓN E INSTRUCCIÓN</label>
											</a>
										</h4>
									</div>
									<div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
										<div class="panel-body">
											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'estudios_basicos')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'estudios_postgrado')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'otros_conocimientos')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'experiencia')->textarea(['rows' => 3]) ?>
											</div>

											<div class="col-md-6 col-xs-12">
												<?= $form->field($model, 'documentos_requeridos')->textarea(['rows' => 3]) ?>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingFour">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
												<label>Competencia del cargo</label>
											</a>
										</h4>
									</div>
									<div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
										<div class="panel-body">
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_actitud')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_valores')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

    											<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_trabajo_equipo')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

    											<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_responsabilidad')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>
											</div>
											
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_orientacion')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_comunicacion')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>
											
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_liderazgo')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>
											
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_autodirigido')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>
											</div>
											
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_automotivado')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_autocontrolado')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_autoformacion')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
														echo $form->field($model, 'competencia_cargo_serviciocliente')->widget(Select2::classname(), [
															'data' => $array_opciones,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingFive">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapsefive">
												<label>Contactos y relaciones internas</label>
											</a>
										</h4>
									</div>
									<div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
										<div class="panel-body">
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12">
													<?= $form->field($model, 'contactos_relaciones_internas_contactos')->textarea(['rows' => 3]) ?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?= $form->field($model, 'contactos_relaciones_internas_con_quien')->textarea(['rows' => 3]) ?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?= $form->field($model, 'contactos_relaciones_internas_para_que')->textarea(['rows' => 3, 'maxlength' => true]) ?>
												</div>
												<div class="col-md-12 col-xs-12">
                                                    <?= $form->field($model, 'contactos_relaciones_internas_frecuencia')->textarea(['rows' => 3, 'maxlength' => true]); ?>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingSix">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="false" aria-controls="collapsefive">
												<label>Contactos y relaciones externas</label>
											</a>
										</h4>
									</div>
									<div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix">
										<div class="panel-body">
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12">
													<?= $form->field($model, 'contactos_relaciones_externas_contactos')->textarea(['rows' => 3]) ?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?= $form->field($model, 'contactos_relaciones_externas_con_quien')->textarea(['rows' => 3]) ?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?= $form->field($model, 'contactos_relaciones_externas_para_que')->textarea(['rows' => 3, 'maxlength' => true]) ?>
												</div>
												<div class="col-md-12 col-xs-12">
                                                    <?= $form->field($model, 'contactos_relaciones_externas_frecuencia')->textarea(['rows' => 3, 'maxlength' => true]); ?>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingSeven">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSeven" aria-expanded="false" aria-controls="collapseThree">
												<label>Condiciones de trabajo</label>
											</a>
										</h4>
									</div>
									<div id="collapseSeven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSeven">
										<div class="panel-body">
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12">
													<?= $form->field($model, 'condiciones_trabajo_condiciones_ambientales')->textarea(['rows' => 3]) ?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?= $form->field($model, 'condiciones_trabajo_nivel_riesgo_ocupacional')->textarea(['rows' => 3]) ?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?= $form->field($model, 'condiciones_trabajo_riesgos')->textarea(['rows' => 3]) ?>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingEight">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseEight" aria-expanded="false" aria-controls="collapseThree">
												<label>Responsabilidades SGI</label>
											</a>
										</h4>
									</div>
									<div id="collapseEight" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingEight">
										<div class="panel-body">
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-12 col-xs-12">
													<?= $form->field($model, 'responsabilidades_sgi')->textarea(['rows' => 3]) ?>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingNine">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseNine" aria-expanded="false" aria-controls="collapseThree">
												<label>Aprobación del documento</label>
											</a>
										</h4>
									</div>
									<div id="collapseNine" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingNine">
										<div class="panel-body">
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-4 col-xs-12">
													<?php
														echo $form->field($model, 'id_cargo_elaboracion')->widget(Select2::classname(), [
															'data' => $lista_general_cargos,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

												<div class="col-md-4 col-xs-12">
													<?php
														echo $form->field($model, 'id_cargo_revision')->widget(Select2::classname(), [
															'data' => $lista_general_cargos,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>

												<div class="col-md-4 col-xs-12">
													<?php
														echo $form->field($model, 'id_cargo_aprobacion')->widget(Select2::classname(), [
															'data' => $lista_general_cargos,
															'language' => 'es',
															'options' => ['placeholder' => 'Seleccione ...'],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													?>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="panel panel-default">
									<div class="panel-heading" role="tab" id="headingTen">
										<h4 class="panel-title">
											<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTen" aria-expanded="false" aria-controls="collapseThree">
												<label>Árbol cargos</label>
											</a>
										</h4>
									</div>
									<div id="collapseTen" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTen">
										<div class="panel-body">
											<div class="col-md-12 panel_taxonomia">
												<?php
													// http://yiidreamteam.com/yii2/jstree
													// https://github.com/vakata/jstree#dnd
													// https://www.jstree.com/api/#/?q=.jstree%20Event&f=move_node.jstree
													// https://www.npmjs.com/package/jstree#populating-the-tree-using-ajax-and-lazy-loading-nodes
													// https://gist.github.com/russianlagman/f0a891782010d4a4649d
													echo \yiidreamteam\jstree\JsTree::widget([
														'containerOptions' => [
															'class' => 'data-tree',
														],
														'jsOptions' => [
															'core' => [
																'multiple' => false,
																'data' => [
																	'url' => Yii::$app->request->baseUrl.'/index.php?r=cargo%2Farbolcargos',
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
												?>
                                            </div>
										</div>
									</div>
								</div>
							</div>

							<div class = "row">
								<div class="form-group text-right col-md-12">
									<?= Html::Button('Guardar', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
								</div>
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
    var titulo_msg = '<label>CREACIÓN CARGO</label>';
    $(function() {
        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){
						// console.log($(this).attr('id'))
						if($(this).attr('id') !== 'fecha_vigencia'){
							$(this).select();$(this).blur();$(this).focus();
						}
                    }
                });
                $(window).scrollTop(0);
            });
        }

        //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body input, select").each(function() {
				if($(this).attr('id') !== 'fecha_vigencia'){
					$("#"+this.id).select();
					$("#"+this.id).blur();
				}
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
					if($(this).attr('id') !== 'fecha_vigencia'){
						$(this).select();$(this).focus();$(this).blur();
					}
				}
			});

			if(datos_completos == 'N'){
				data['success'] = 0;
				data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';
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
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msg, data);return false;
			}

			if(($('#cargo-valor_bono').val() && !$('#fecha_vigencia').val())
				 || (!$('#cargo-valor_bono').val() && $('#fecha_vigencia').val())
			){
				data['success'] = 0;
				data['msg'] = '<label>La información digitada sobre el bono no esta completa</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msg, data);return false;
			}

			//validar que no haya una persona con el mismo documento
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=cargo%2Frevisarexistentes'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {'identificacion': $("#cargo-codigo").val(), 'edicion': '<?=$model->id_cargo?>'},
				success: function (resp) {
					if(resp == 1){
						data['success'] = 0;
						data['msg'] = '<label>El cargo que desea crear ya existe</label>';  
						event.preventDefault();
						$btn.button('reset');
						$('#loading').addClass('hide');
						lanzaRespuesta(titulo_msg, data);return false;
					}else{
						$btn.button('reset');
						$('#loading').removeClass('hide');

						// Validar que el cargo no tenga hijos para poderlo inactivar y no se dañe el arbol
						if($("#cargo-activate").val() == 0){
							$.ajax({
								url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=cargo%2Frevisarhijos'?>',
								type: 'post',
								async: false, 
								dataType: "json",
								data: {'id_cargo': '<?=$model->id_cargo?>'},
								success: function (resp) {
									if(resp == 1){
										data['success'] = 0;
										data['msg'] = '<label>El cargo que desea inactivar tiene hijos.<br><em><small class="text-danger">Para poder inactivarlo debe primero retirarlos</small></em></label>';  
										$btn.button('reset');
										$('#loading').addClass('hide');
										lanzaRespuesta(titulo_msg, data);
										return false;
									}else{
										$('#loading').addClass('hide');
										lanzaConfirmacion(titulo_msg,'<label><span class="text-danger">Tenga cuidado al realizar cambios en el cargo, porque puede afectar la configuración del sistema.</span><br/><br/>¿Desea continuar?</label>', 'Fguardar()');
									}
								}
							});
						}else{						
							if('<?=$model->codigo?>'){
								$('#loading').addClass('hide');
								lanzaConfirmacion(titulo_msg,'<label><span class="text-danger">Tenga cuidado al realizar cambios en el cargo, porque puede afectar la configuración del sistema.</span><br/><br/>¿Desea continuar?</label>', 'Fguardar()');
							}else{
								Fguardar();
							}
						}
					}
				}
			});
        });
    });

	function Fguardar(){
		$('#loading').removeClass('hide');
		$('.okay-button').button('loading');
		$('#form').submit();
	}
</script>
