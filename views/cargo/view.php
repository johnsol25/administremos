<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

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
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Cargo', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_cargo], ['class' => 'btn btn-default']);
                            }
                        ?>
					</div>

                    <div class="col-md-12 clearfix"><br/></div>

					<?php
						$espacio_entre_lineas = '
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
							<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
						';
					?>

                    <div class="col-md-12 col-xs-12">
						<?php $form = ActiveForm::begin([
							'options'=>['enctype'=>'multipart/form-data'] // important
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
                                                        echo '<label>'.$model->getAttributeLabel('codigo').'</label><br><label class="form-control">'.strtoupper($model->codigo).'</label>';
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>

												<div class="col-md-9 col-xs-12">
													<?php
                                                        echo '<label>'.$model->getAttributeLabel('nombre').'</label><br><label class="form-control">'.strtoupper($model->nombre).'</label>';
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
											</div>

											<div class = "col-md-12 col-xs-12">
												<div class="col-md-6 col-xs-12">
													<?php
                                                        echo '<label>'.$model->getAttributeLabel('id_area').'</label><br><label class="form-control">'.strtoupper($model->area->nombre).'</label>';
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>

												<div class="col-md-3 col-xs-12">													
													<?php
														$array = [0 => 'NO', 1 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('responsable_ejecucion').'</label><br><label class="form-control">'.$array[$model->responsable_ejecucion].'</label>';
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
					
												<div class="col-md-3 col-xs-12">
													<?php
                                                        echo '<label>'.$model->getAttributeLabel('activate').'</label><br><label class="form-control">'.Yii::$app->params['estado_registro'][$model->activate].'</label>';
													?>
													<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												</div>
											</div>
											<?=$espacio_entre_lineas;?>
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-2 col-xs-12">
													<?php
                                                        echo '<label>'.$model->getAttributeLabel('valor_bono').'</label><br><label class="form-control">'.number_format($model->valor_bono).'</label>';
													?>
												</div>

												<div class="col-md-4 col-xs-12">
													<?php
														foreach($model->historialBonoCargos AS $datahistorial){
															// echo "<pre>";print_r($datahistorial);
															if($datahistorial->activate == 1){
																$fecha_vigencia = $datahistorial->fecha_creacion;
															}
														}
														echo Html::label('Fecha Inicial Vigencia Bono <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Ésta es la fecha desde la cual comenzará a regir el '.$model->getAttributeLabel('valor_bono').'"></span>');
														echo Html::label($fecha_vigencia , 'fecha_vigencia', ['class' => 'form-control']);
													?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?php
                                                        echo '<label>'.$model->getAttributeLabel('nivel_proceso').'</label><br><label class="form-control">'.Yii::$app->params['nivel_cargo_en_proceso'][$model->nivel_proceso].'</label>';
													?>
												</div>
											</div>
											<?=$espacio_entre_lineas;?>
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-4 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('cargo_padre_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="si se deja sin selección. Tomará como padre el nodo raíz del árbol" data-original-title="" title=""></span></label>';
														echo '<br><label class="form-control">'.TRIM($model->cargoPadre->nombre).'</label>';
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
														echo '<label>nro personas cargos que le reportan <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad de personas pertenecientes a los cargos hijos" data-original-title="" title=""></span></label></label>';
														echo '<br><label class="form-control">'.$cantidad_personas_cargos_reportan.'</label>';
													?>
												</div>

												<div class="col-md-2 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('ponderacion').'</label>';
														echo '<br><label class="form-control">'.TRIM($model->ponderacion).'</label>';
													?>
												</div>

												<?=$espacio_entre_lineas;?>

												<div class="col-md-12 col-xs-12">
													<?php
                                                        echo '<label>'.$model->getAttributeLabel('mision').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->mision.'</textarea>';
													?>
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
												<div class="col-md-12 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('generalidades').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->generalidades.'</textarea>';
													?>
												</div>
											</div>

											<?=$espacio_entre_lineas;?>

											<div class="col-md-12 col-xs-12">
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('informacion_confidencial').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->informacion_confidencial.'</textarea>';
													?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('valores_entregados').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->valores_entregados.'</textarea>';
													?>
												</div>
											</div>

											<?=$espacio_entre_lineas;?>

											<div class="col-md-12 col-xs-12">
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('focos_atencion').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->focos_atencion.'</textarea>';
													?>
												</div>
												
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('informes_entregados').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->informes_entregados.'</textarea>';
													?>
												</div>												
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
											<div class="col-md-12 col-xs-12">
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('estudios_basicos').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->estudios_basicos.'</textarea>';
													?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('estudios_postgrado').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->estudios_postgrado.'</textarea>';
													?>
												</div>
											</div>

											<?=$espacio_entre_lineas;?>

											<div class="col-md-12 col-xs-12">
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('otros_conocimientos').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->otros_conocimientos.'</textarea>';
													?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('experiencia').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->experiencia.'</textarea>';
													?>
												</div>
											</div>

											<?=$espacio_entre_lineas;?>

											<div class="col-md-12 col-xs-12">
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('documentos_requeridos').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->documentos_requeridos.'</textarea>';
													?>
												</div>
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
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_actitud').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_actitud].'</label>';
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_valores').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_valores].'</label>';
													?>
												</div>

    											<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_trabajo_equipo').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_trabajo_equipo].'</label>';
													?>
												</div>

    											<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_responsabilidad').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_responsabilidad].'</label>';
													?>
												</div>
											</div>
											
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_orientacion').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_orientacion].'</label>';
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_comunicacion').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_comunicacion].'</label>';
													?>
												</div>
											
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_liderazgo').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_liderazgo].'</label>';
													?>
												</div>
											
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_autodirigido').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_autodirigido].'</label>';
													?>
												</div>
											</div>
											
											<div class = "col-md-12 col-xs-12">
												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_automotivado').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_automotivado].'</label>';
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_autocontrolado').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_autocontrolado].'</label>';
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_autoformacion').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_autoformacion].'</label>';
													?>
												</div>

												<div class="col-md-3 col-xs-12">
													<?php
														$array_opciones = [1 => 'NO', 2 => 'SI'];
                                                        echo '<label>'.$model->getAttributeLabel('competencia_cargo_serviciocliente').'</label><br><label class="form-control">'.$array_opciones[$model->competencia_cargo_serviciocliente].'</label>';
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
													<?php
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_internas_contactos').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->contactos_relaciones_internas_contactos.'</textarea>';
													?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_internas_con_quien').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->contactos_relaciones_internas_con_quien.'</textarea>';
													?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_internas_para_que').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->contactos_relaciones_internas_para_que.'</textarea>';
													?>
												</div>
												<div class="col-md-12 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_internas_frecuencia').'</label><br><label class="form-control">'.$model->contactos_relaciones_internas_frecuencia.'</label>';
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_internas_frecuencia').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->contactos_relaciones_internas_frecuencia.'</textarea>';
													?>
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
													<?php
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_externas_contactos').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->contactos_relaciones_externas_contactos.'</textarea>';
													?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_externas_con_quien').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->contactos_relaciones_externas_con_quien.'</textarea>';
													?>
												</div>
												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_externas_para_que').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->contactos_relaciones_externas_para_que.'</textarea>';
													?>
												</div>
												<div class="col-md-12 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('contactos_relaciones_externas_frecuencia').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->contactos_relaciones_externas_frecuencia.'</textarea>';
													?>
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
													<?php
														echo '<label>'.$model->getAttributeLabel('condiciones_trabajo_condiciones_ambientales').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->condiciones_trabajo_condiciones_ambientales.'</textarea>';
													?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('condiciones_trabajo_nivel_riesgo_ocupacional').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->condiciones_trabajo_nivel_riesgo_ocupacional.'</textarea>';
													?>
												</div>

												<div class="col-md-6 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('condiciones_trabajo_riesgos').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->condiciones_trabajo_riesgos.'</textarea>';
													?>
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
													<?php
														echo '<label>'.$model->getAttributeLabel('responsabilidades_sgi').'</label><br><textarea class="form-control" rows="3" disabled>'.$model->responsabilidades_sgi.'</textarea>';
													?>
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
														echo '<label>'.$model->getAttributeLabel('id_cargo_elaboracion').'</label><br><label class="form-control">'.$lista_general_cargos[$model->id_cargo_elaboracion].'</label>';
													?>
												</div>

												<div class="col-md-4 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('id_cargo_revision').'</label><br><label class="form-control">'.$lista_general_cargos[$model->id_cargo_revision].'</label>';
													?>
												</div>

												<div class="col-md-4 col-xs-12">
													<?php
														echo '<label>'.$model->getAttributeLabel('id_cargo_aprobacion').'</label><br><label class="form-control">'.$lista_general_cargos[$model->id_cargo_aprobacion].'</label>';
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

</script>
