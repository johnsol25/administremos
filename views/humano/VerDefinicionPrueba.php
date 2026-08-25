<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\widgets\DetailView;
use kartik\widgets\DateTimePicker;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _formulario_prueba");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

if(!isset($permisos[1])){
    exit("Acción no permitida");
}
// echo "<pre>";print_r($array_seccion);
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
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo).' - '.$model['nombre'] ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['listadefinicionprueba','id_elemento' => $id_elemento], ['class' => 'btn btn-default']) ?>
                    <?php
                        if(isset($permisos[3])){
                            echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['editardefinicionprueba', 'id' => $model->id_definicion_prueba, 'id_elemento' => $id_elemento], ['class' => 'btn btn-default']);
                        }
                    ?>
                    <div class="col-md-12 col-xs-12 clearfix"><br/></div>
                    <div class="col-md-12 col-xs-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['id'=>'formulario_prueba','enctype'=>'multipart/form-data'],
                             // important
                        ]); ?>

                            <div class= "hide">
                            </div>   

                            <div class ="row">
                                <div class = "col-md-12 col-xs-12">
                                    <div class="col-md-3 col-xs-12">
                                        <?php
                                            echo '<label>Código</label><br><label class="form-control">'.strtoupper($model->codigo).'</label>';
                                        ?>
                                    </div>

                                    <div class="col-md-7 col-xs-12">
                                        <?php
                                            echo '<label>'.$model->getAttributeLabel('nombre').'</label><br><label class="form-control">'.strtoupper($model->nombre).'</label>';
                                        ?>
                                    </div>

                                    <div class="col-md-2 col-xs-12">
                                        <?php
                                            echo '<label>'.$model->getAttributeLabel('activate').'</label><br><label class="form-control">'.strtoupper(Yii::$app->params['estado_registro'][$model->activate]).'</label>';
                                        ?>
                                    </div>
                                </div>
                                <div class = "col-md-12 col-xs-12">
                                    <div class="col-md-5 col-xs-12">
                                        <?php
                                            echo '<label>'.$model->getAttributeLabel('id_tipo_prueba').'</label><br><label class="form-control">'.strtoupper($array_tipo_prueba[$model->id_tipo_prueba]).'</label>';
                                        ?>                                 
                                    </div> 
                                    <div class="col-md-5 col-xs-12">
                                        <?php
                                            echo '<label>Cargos que realizan la prueba</label><br><label class="form-control">'.strtoupper($cargos).'</label>';
                                        ?>  
                                    </div> 
                                    <div class="col-md-2 col-xs-12">
                                        <?php
                                            echo '<label>'.$model->getAttributeLabel('calificacion_minima').'</label><br><label class="form-control">'.$model->calificacion_minima.'</label>';
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-12 clearfix"></br></div>

                                <!-- Estado de checkbox -->
								<?php 
									if($model['encuesta']==1) $checked_encuesta='checked="true"';
									else $checked_evaluación='checked="true"';
								?>

								<div class = "col-md-12 col-xs-12">
									<div class="col-md-5 col-xs-12">
										<label>Clase prueba</label><br/>
										<div class ="row">
											<div class = "col-md-6 col-xs-6">
												<div class="input-group">
													<span class="input-group-addon">
														<input style="top:1px; position:absolute; left:8px" type="radio" <?=$checked_encuesta?> name = "encuesta[]" id = "encuesta" data-id="encuesta" onclick="javascript: return false;">
													</span>
													<label class="form-control" aria-label="Encuesta">Encuesta</label>
												</div>
											</div>
											<div class = "col-md-6 col-xs-6">
												<div class="input-group">
													<span class="input-group-addon">
														<input style="top:1px; position:absolute; left:8px" type="radio" <?=$checked_evaluación?> name = "encuesta[]" id = "evaluacion" data-id="evaluacion" onclick="javascript: return false;">
													</span>
													<label class="form-control" aria-label="Evaluación">Evaluación</label>
												</div>
											</div>
										</div>
									</div>

									<!-- Estado de checkbox -->
									<?php 
										if($model['admision']==1) $checked_admision='checked="true"';
									?>

									<div class="col-md-3 col-xs-12">
										<label>Prueba de admisión</label>
										<div class="input-group">
											<span class="input-group-addon">
												<input style="top:1px; position:absolute; left:8px" type="checkbox" <?=$checked_admision?> name = "admision" id = "admision" onclick="javascript: return false;">
											</span>

											<label class="form-control" aria-label="Prueba de admisión">
												Compartir
												<span class="glyphicon glyphicon-question-sign text-info" style="font-size: 12px !important;float: right;top:2px;left:6px" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Prueba que sera compartida con moduló pruebas. <b><em>Si se marca será compartida</em></b>" data-original-title="" title=""></span>
											</label>
										</div>
									</div>
								</div>
                            </div>  

                            <div class="col-md-12 col-xs-12 clearfix"> <hr/>                   
                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane active " id="home"><br>
                                        <div class="col-md-12 col-xs-12 clearfix"><br/></div>                                    
                                        <?php
                                        $cantidad_preguntas=0;
                                            foreach ($array_seccion as $key => $value) {
                                                ?>
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading" role="tab" id="heading<?=$i?>">
															<h4 class="panel-title">
																<span >
																<?php
																	if($model['encuesta'] == 1)
																		echo '<label><b>TEMÁTICA: '.$value['nombre'].'</b></label>';
																	else
																		echo '<label><b>TEMÁTICA: '.$value['nombre'].'<span class="text-info" style="font-size: smaller"></br>  PESO: '.$value['peso_tematica'].'%</span></b></label>';
																?>
																</span>
															</h4>
                                                        </div>
														<div class="panel-body">
															<?php
																if(isset($value['campos'])){
																	$index = 1;
																	foreach ($value['campos'] AS $key1 => $value1) {
																		// echo "<prE>";print_r($value1);
																		
																		$cantidad_preguntas = $cantidad_preguntas+1;
																		$cell_bootstrap = $value1['cell_bootstrap_campo'];
																		?>
																		<div class="col-md-<?=$cell_bootstrap?> col-xs-12">
																			<div class="panel panel-success opciones-item"> 
																				<div class="panel-heading col-md-12 col-xs-12">
																					<div class="form-check">
																						<u><em><b><?=$index++?>.</b></em></u>
																					
																						<?php
																							if($model['encuesta'] == 1)
																								$texto = '<b>PREGUNTA: </b>'.$value1['texto_campo'];
																							else
																								$texto = '<b>PREGUNTA: </b>'.$value1['texto_campo'].'<span class="text-info"></br> PESO: '.$value1['peso_opcion'].'%</span>';
																						?>
																					
																						<label class="" for="Check<?=$key1?>"><h6><?=$texto?></h6></label>
																					</div>
																				</div>

																				<?php
																					if($value1['imagen_campo']){
																						?>
																						<div class = "col-md-12 col-xs-12"><br/>
																							<button type ="button" class="btn btn-default" style ="width:100%" title="Ver archivo" onclick="verimagen('<?= $value1['imagen_campo'] ?>')">
																								<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> <label>       VER IMAGEN </label>
																							</button>
																						</div>
																						<?php
																					}
																				?>

																				<div class="panel-body">
																					<div class="col-md-12 col-xs-12">
																						<?php
																							switch ($value1['tipo_campo_campo']) {
																								case 'select':
																									echo "<label>Seleccione una opción</label><br/>";
																									if($value1['opciones']){
																										echo '<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>';
																										foreach ($value1['opciones'] as $key2 => $value2) {
																											echo '<h4><li><label>'.$value2['texto_opcion'].'</label></li></h4>';
																										}
																									}
																									break;
																								case 'textarea':
																									?>
																										<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
																										<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
																										<div class="row">
																											<div class="col-md-12 col-xs-12">
																											<label>Digite la respuesta</label>
																											<?php
																												echo "<textarea class='form-control' readonly></textarea>";
																											?>
																											</div>
																										</div>
																									<?php
																									break;
																								case 'radio':
																									echo "<label>Seleccione una opción</label><br/>";
																									if($value1['opciones']){
																										foreach ($value1['opciones'] as $key2 => $value2) {
																											if ($value2['opcion_correcta']==0) {
																												echo '<label><input id="'.$key2.'" type="checkbox" onclick="javascript: return false;">'."&nbsp;&nbsp;".$value2['texto_opcion'].'</label><br/>';
																											}else{
																												echo '<label><input id="'.$key2.'" type="checkbox" checked="checked" onclick="javascript: return false;"> '."&nbsp;&nbsp;".$value2['texto_opcion'].'</label><br/>';
																											}
																										}
																									}
																									break;
																								case 'checkbox':
																									echo "<label>Seleccione una o mas opciones</label><br/>";
																									if($value1['opciones']){
																										foreach ($value1['opciones'] as $key2 => $value2) {
																											if ($value2['opcion_correcta']==0) {
																												echo '<label><input id="'.$key2.'" type="checkbox" onclick="javascript: return false;">'."&nbsp;&nbsp;".$value2['texto_opcion'].'</label><br/>';
																											}else{
																												echo '<label><input id="'.$key2.'" type="checkbox" checked="checked" onclick="javascript: return false;"> '."&nbsp;&nbsp;".$value2['texto_opcion'].'</label><br/>';
																											}
																										}
																									}
																									break;
																								case 'tablabasica':
																									echo "<label>Tabla básica</label><br/>";
																									echo "<label class='form-control'>$value1[tabla_basica]</label><br/>";
																									break;
																								case 'datetime':
																									echo "<label>Seleccione </label><br/>";
																									echo DateTimePicker::widget([
																										'name' => $value1['texto_campo'], 
																										'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
																										'options' => ['placeholder' => 'Seleccione ...','readOnly' => true, 'disabled' => 'disabled'],
																										'pluginOptions' => [
																											'autoclose' => true,
																											'format' => 'yyyy-mm-dd hh:ii',
																											'autoWidget' => true,
																											'todayHighlight' => true,
																										],
																										'pluginEvents' => [
																										   "show" => "function(e) {

																											}"
																										]
																									]);
																									break;
																							}
																						?>
																					</div>
																				</div>

																				<?php if($value1['tipo_campo_campo'] !== 'textarea' && $value1['tipo_campo_campo'] !== 'select'){?>
																					<div class = "col-md-6 col-xs-12"><br/>
																						<button disabled="disabled" type ="button" class="btn btn-xs btn-info " style = ";width:100%" title="Ver archivo">
																							<span class="glyphicon glyphicon-ok-circle" aria-hidden="true"></span> <label> LAS OPCIONES MARCADAS SON LAS OPCIONES CORRECTAS DE LA PREGUNTA </label>
																						</button>
																					</div>
																				<?php }?>

																				<?php
																					if($value1['obligatorio_campo']==1){
																						?>
																						<div class = "col-md-6 col-xs-12"><br/>
																							<button disabled="disabled" type ="button" class="btn btn-xs btn-warning " style = ";width:100%" title="Ver archivo">
																								<span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span> <label>ÉSTA PREGUNTA ES OBLIGATORIA </label>
																							</button>
																						</div>
																						<?php
																					}
																				?>
																			</div>
																		</div>
																		<?php

																		if($value1['salto_campo'])
																			echo '<div id="div_salto_campo_'.$key1.'" class="col-md-12 col-xs-12 clearfix"><hr/></div>';
																	}
																}
															?>
														</div>
													</div>
                                                <?php
                                            }
                                            
                                            if(!$array_seccion){
                                                ?>
                                                    <div class="col-md-12 col-xs-12 label-danger" style='min-height: 125px'>
                                                        <h3 class="text-center"><span class="label label-danger">Error en la configuración. <br><em>Se debe cargar items a revisar</em></span></h3>
                                                    </div>
                                                <?php
                                            }
                                        ?>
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

    Modal::begin([
        'header'=>'<h4><label>IMÁGEN GUÍA PREGUNTA</label></h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            ',
        'id'=> 'visor_archivo',
        'size'=> 'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
    <?php
    Modal::end();
?>

<script type="text/javascript">    
    //Funciones para el contenido de los modales de imagen 
    function verimagen(imagen){
        var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/instrumentoevaluacion/'+imagen;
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
</script>