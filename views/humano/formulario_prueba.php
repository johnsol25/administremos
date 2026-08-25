<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use app\models\EmpleadoRestriccion;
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

if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

// echo "<pre>";print_r($array_seccion);die;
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

    p{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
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
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo).' - '.$tipo_prueba['nombre'] ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['humano/listapruebas','id_form'=>[$id_form][0]], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12 col-xs-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['id'=>'formulario_prueba','enctype'=>'multipart/form-data'],
                             // important
                        ]); ?>
                            <div class= "hide">
                                <?= $form->field($model, 'codigo')->textInput(['value' => 0]) ?>
                                <?= $form->field($model, 'tipo_prueba')->textInput(['value' => $tipo_prueba['nombre']]) ?>
                                <?= $form->field($model, 'id_tipo_prueba')->textInput(['value' => $tipo_prueba['id_clase_documento']]) ?>
                                <?= $form->field($model, 'id_definicion_prueba')->textInput(['value' => $id_definicion_prueba]) ?>

                                <?= $form->field($model, 'id_evaluador')->textInput(['value' => $Evaluador['id_empleado']]) ?>
                                <?= $form->field($model, 'identificacion_evaluador')->textInput(['value' => $Evaluador['nro_identificacion']]) ?>
                                <?= $form->field($model, 'nombre_evaluador')->textInput(['value' => $Evaluador['nombre']]) ?>
                                <?= $form->field($model, 'apellido_evaluador')->textInput(['value' => $Evaluador['apellido']]) ?>

                                <?= $form->field($model, 'id_evaluado')->textInput(['value' => $Evaluado['id_empleado']]) ?>
                                <?= $form->field($model, 'identificacion_evaluado')->textInput(['value' => $Evaluado['nro_identificacion']]) ?>
                                <?= $form->field($model, 'lugar_expedicion')->textInput(['value' => '-']) ?>
                                <?= $form->field($model, 'id_categoria_licencia')->textInput(['value' => $Evaluado->categoriaLicencia->nombre]) ?>
                                <?= $form->field($model, 'fecha_validez_licencia')->textInput(['value' => $array_documentos[$Evaluado['id_empleado']]]) ?>
                                <?= $form->field($model, 'nombre_evaluado')->textInput(['value' => $Evaluado['nombre']]) ?>
                                <?= $form->field($model, 'apellido_evaluado')->textInput(['value' => $Evaluado['apellido']]) ?>
                                <?= $form->field($model, 'genero')->textInput(['value' => $Evaluado->genero->nombre]) ?>
                                <?= $form->field($model, 'fecha_nacimiento')->textInput(['value' => $Evaluado['fecha_nacimiento']]) ?>
                                <?= $form->field($model, 'correo_electronico')->textInput(['value' => $Evaluado['correo_electronico']]) ?>
                                <?= $form->field($model, 'grupo_trabajo')->textInput(['value' => $Evaluado->grupoTrabajo->nombre]) ?>
                                <?= $form->field($model, 'id_empresa')->textInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                                <?= $form->field($model, 'fecha_realizacion')->textInput(['value' => date('Y-m-d H:i:s')]) ?>   
								<?= $form->field($model, 'firma_evaluado')->textInput(['value' => $Evaluado['firma']]) ?>
								<?= $form->field($model, 'firma_evaluador')->textInput(['value' => $Evaluador['firma']]) ?>
								<?= $form->field($model, 'calificacion')->textInput(['value' => 0]) ?>
								<?= $form->field($model, 'estado_prueba')->textInput(['value' => 'aprobado']) ?>
                                <?= $form->field($model, 'usuario_id')->textInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'activate')->textInput(['value' => 1]) ?>
                                <?= $form->field($model, 'fecha_creacion')->textInput(['value' => date('Y-m-d H:i:s')]) ?>   
                                <input type="hidden" id="id" name="id" value = "<?=$model->id_prueba?>">
                                <input type="hidden" id="id_tipo_prueba" name="id_tipo_prueba" value = "<?=$id_definicion_prueba?>">
                                <input type = "hidden" id = "id_form" name = "id_form" value = "<?=[$id_form][0]?>">
                                <input id = "checkbox" name = "checkbox">
                            </div>

                            <div class="col-md-12 col-xs-12">
                                <div class="col-md-3 col-xs-12">
                                    <?php
                                        $foto = Yii::$app->request->BaseUrl.'/uploads/empleados/sinfoto.jpeg';
                                        if(!empty($Evaluado['foto'])){
                                            $foto = Yii::$app->request->BaseUrl.'/uploads/empleados/'.$Evaluado['foto'];
                                        }
                                    ?>
                                    <?= DetailView::widget([
                                        'model' => $Evaluado,
                                        'template' => "<tr><td align='center' width='35%'>{label}</td></tr><tr><td align='center' id = {label}>{value}</td></tr>",
                                        'attributes' => [
                                            [
                                               'attribute'=>'FOTO',
                                               'value'=> $foto,
                                               'format' => ['image',['height'=>'300px']],
                                            ],
                                        ],
                                    ]) ?>
                                </div>
                                <div class="col-md-9 col-xs-12"> 
                                    <div class="col-md-12 col-xs-12">
                                        <div class="col-md-12 col-xs-12">
                                            <?php
												echo Html::label($model->getAttributeLabel('grupo_trabajo').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Es el grupo trabajo en el formulario empleado"></span>');
                                                echo Html::label($Evaluado->grupoTrabajo->nombre, 'grupo_trabajo', ['id' => 'grupo_trabajo', 'name' => 'grupo_trabajo', 'class' => 'form-control']);
                                            ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-xs-12">
                                        <div class="col-md-6 col-xs-12">
                                            <?php
                                                echo '<label>'.$model->getAttributeLabel('fecha_realizacion').'</label><br/>';
                                                echo Html::label(date('Y-m-d'), 'fecha_realizacion', ['id' => 'fecha_realizacion', 'name' => 'fecha_realizacion', 'class' => 'form-control']);
                                            ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>
                                        <div class="col-md-6 col-xs-12">
                                            <?php
                                                echo Html::label('Nombre evaluador').'<br/>';
                                                echo Html::label($Evaluador['nro_identificacion'].' - '.$Evaluador['nombre'].' '.$Evaluador['apellido'], 'CC - Nombre del evaluador', ['id' => 'nombre_evaluador', 'name' => 'nombre_evaluador', 'class' => 'form-control']);
                                            ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
										</div>
                                    </div>

                                    <div class = "col-md-12 col-xs-12">
                                        <div class="col-md-6 col-xs-12">
                                            <?php
                                                echo Html::label('Nombre persona evaluada').'<br/>';
                                                echo Html::label($Evaluado['nombre'].' '.$Evaluado['apellido'], 'nombre_evaluado', ['id' => 'nombre_evaluado', 'name' => 'nombre_evaluado', 'class' => 'form-control']);
                                            ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>
                                        <div class="col-md-6 col-xs-12">
                                            <?php
                                                echo '<label>'.$model->getAttributeLabel('identificacion_evaluado').'</label><br/>';
                                                echo Html::label($Evaluado['nro_identificacion'], 'identificacion', ['id' => 'identificacion', 'name' => 'identificacion', 'class' => 'form-control']);
                                            ?>
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                        </div>        
                                    </div>

                                    <div class = "col-md-12 col-xs-12">
                                        <div class="col-md-6 col-xs-12">
                                            <?php
												echo Html::label('Nro licencia').'<br/>';
                                                echo Html::label($Evaluado['nro_identificacion'], 'nolicencia', ['id' => 'nolicencia', 'name' => 'nolicencia', 'class' => 'form-control']);
                                            ?>
                                        </div> 
                                        <div class="col-md-6 col-xs-12">
                                            <?php
												echo '<label>'.$model->getAttributeLabel('fecha_validez_licencia').'</label><br/>';
                                                echo Html::label($array_documentos[$Evaluado['id_empleado']], 'fecha_vencimiento_lic', ['id' => 'fecha_vencimiento_lic', 'name' => 'fecha_vencimiento_lic', 'class' => 'form-control']);
                                            ?>
                                        </div>                
                                    </div>

                                    <div class = "col-md-12 col-xs-12">
                                        <div class="col-md-6 col-xs-12">
                                            <?php
												echo '<label>'.$model->getAttributeLabel('id_categoria_licencia').'</label><br/>';
                                                echo Html::label($Evaluado->categoriaLicencia->nombre, 'categoria', ['id' => 'id_categoria_licencia', 'name' => 'id_categoria_licencia', 'class' => 'form-control']);
                                            ?>
                                        </div>  
                                        <div class="col-md-6 col-xs-12">
                                            <?php
												echo Html::label('Restricción').'<br/>';
												if($array_asociacionrestriccion){
													foreach ($array_asociacionrestriccion as $key => $value) {
														echo Html::label($value, 'id_restriccion', ['id' => 'id_restriccion', 'name' => 'id_restriccion', 'class' => 'form-control']);
													}
												}else{
													echo '<label class="form-control">-</label>';
												}
                                            ?>
                                        </div>                                     
                                    </div>
                                </div>
                            </div>                         

                            <div class="col-md-12 col-xs-12 clearfix">                    
                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane active " id="home"><br>
                                        <div class="col-md-12 clearfix"><br/></div>                        
                                        <!-- <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true"> -->
                                        <?php
											$cantidad_preguntas=0;
                                            foreach ($array_seccion as $key => $value) {
                                                ?>
                                                    <div class="panel panel-default">
                                                        <div class="panel-heading" role="tab" id="heading<?=$i?>">
                                                        <h3 class="panel-title">
                                                            <span >
																<?php
																if($value['encuesta'] == 1)
																	echo '<b><label>TEMÁTICA: '.$value['nombre'].'</label><span class="text-info" style="font-size: smaller"</b>';
																else
																	echo '<b><label>TEMÁTICA: '.$value['nombre'].'</label><span class="text-info" style="font-size: smaller"></br>  PESO: '.$value['peso_tematica'].'%</span></b>';
																?>
															</span>
                                                        </h3>
                                                        </div>
                                                    <div class="panel-body">
                                                    <?php
                                                        if(isset($value['campos'])){
															$nro_pregunta = 1;
                                                            foreach ($value['campos'] as $key1 => $value1) {
																$hide = '';
																if($value1['dependencia']){
																	$hide = 'hide';
																}

                                                                $cantidad_preguntas = $cantidad_preguntas+1;
                                                                $cell_bootstrap = $value1['cell_bootstrap_campo'];
                                                                ?>
                                                                <div id="div_campo_<?=$key1?>" class="col-md-<?=$cell_bootstrap?> col-xs-12 <?=$hide?>">
                                                                    <div class="panel panel-success opciones-item"> 
                                                                        <div class="panel-heading col-md-12 col-xs-12">
                                                                            <div class="form-check">
                                                                                <label class="" for="Check<?=$key1?>"><h4>
																				<?php if($value['encuesta'] == 1)
																					echo '<label><b>'.$nro_pregunta.') PREGUNTA: </b>'.$value1['texto_campo'].'</label>';
																				else
																					echo '<label><b>'.$nro_pregunta.') PREGUNTA: </b>'.$value1['texto_campo'].'<span class="text-info"></br> PESO: '.$value1['peso_opcion'].'%</span></label>';
																				?>
																				</h4></label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="panel-body">
                                                                            <?php if($value1['imagen_campo']){ ?>
																					<div class = "col-md-12 col-xs-12"><br/>
																						<span aria-hidden="true" class="glyphicon glyphicon-eye-open btn btn-default" style ="width:100%" title="Ver archivo" onclick="verimagen('<?= $value1['imagen_campo'] ?>')">&nbsp<label style="font-family: sans-serif">VER IMAGEN</label></span> 
																					</div>
                                                                            <?php }?>

																			<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
																			<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>

                                                                            <div class="col-md-12 col-xs-12">
                                                                                <?php
																					switch ($value1['tipo_campo_campo']) {
																						case 'radio':
																							echo "<label>Seleccione una opción</label>";
																							if($value1['opciones']){
																								foreach ($value1['opciones'] as $key2 => $value2) {
																									echo '<p><input id="'.$key2.'" name="'.$key1.'" type="'.$value1['tipo_campo_campo'].'" class="form-check-input oblig-'.$value1['obligatorio_campo'].' grupoCheck'.$key1.'"data-item="'.$value2['texto_opcion'].'" data-name="pregunta">'."&nbsp;&nbsp;<label>".$value2['texto_opcion'].'</label></p>';
																								}
																							}
																							break;
																						case 'checkbox':
																							echo "<label>Seleccione una o mas opciones</label>";
																							if($value1['opciones']){
																								foreach ($value1['opciones'] as $key2 => $value2) {
																									echo '<p><input id="'.$key2.'" name="'.$key1.'" type="'.$value1['tipo_campo_campo'].'" class="form-check-input oblig-'.$value1['obligatorio_campo'].' grupoCheck'.$key1.'"data-item="'.$value2['texto_opcion'].'" data-name="pregunta">'."&nbsp;&nbsp;<label>".$value2['texto_opcion'].'</label></p>';
																								}
																							}
																							break;
																						case 'select': case 'tablabasica':
																							echo "<label>Seleccione una opción</label>";
																							$array_values = [];
																							if($value1['opciones']){
																								foreach ($value1['opciones'] as $key2 => $value2) {
																									$array_values[$value2['value_opcion']] = $value2['texto_opcion'];
																								}
																							}

																							echo Select2::widget([
																								'id' => $key1,
																								'name' => $key1,
																								'data' => $array_values,
																								'options' => [
																									// 'multiple' => true, 
																									'placeholder' => 'Seleccione...',
																									'class' => 'oblig-'.$value1['obligatorio_campo'],
																									'data-name' => 'pregunta',
																								],
																								'pluginOptions' => [
																									'allowClear' => false
																								],
																							]);

																							break;
																						case 'textarea':
																							?>
																								<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
																								<div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
																								<div class="row">
																									<div class="col-md-12 col-xs-12">
																									<label>Digite la respuesta</label>
																									<?php
																										echo '<p><textarea id="'.$key2.'" name="'.$key1.'" class="form-control oblig-'.$value1['obligatorio_campo'].'"></textarea></p>';
																									?>
																									</div>
																								</div>
																							<?php
																							break;
																							case 'datetime':
																								echo "<label>Seleccione </label><br/>";
																								echo DateTimePicker::widget([
																									'id' => $key2, 
																									'name' => $key1, 
																									'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
																									'options' => ['placeholder' => 'Seleccione ...'],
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
                                                                            <div class = "col-md-12 col-xs-12">
																				<br/>
                                                                                <?php
                                                                                    echo Html::label('Observación Pregunta');
                                                                                    echo '<p><textarea  class = "col-md-12 form-control" id= "observacion-'.$key1.'"  name="observacion-'.$key1.'" data-item="observacion"></textarea></p>';
                                                                                ?>
                                                                            </div> 

                                                                            <?php if($value1['obligatorio_campo']==1){ ?>
																					<div class = "col-md-12 col-xs-12"><br/>
																						<span disabled="disabled" type ="button" style = ";width:100%" title="Ver archivo" class="btn btn-xs btn-warning glyphicon glyphicon-warning-sign" aria-hidden="true"> <label style="font-family: sans-serif">ÉSTA PREGUNTA ES OBLIGATORIA </label></span>
																					 </div>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php

																if($nro_pregunta%2 == 0 && $cell_bootstrap == 6){
																	echo '<div id="div_salto_campo_'.$key1.'" class="col-md-12 col-xs-12 clearfix"><hr/></div>';
																}

																$nro_pregunta++;
                                                                if($value1['salto_campo'] && $value1['campo_oculto_dependencia'])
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

                            <input type="hidden" id="cantidad_preguntas" name="cant_preguntas" value = "<?=$cantidad_preguntas?>">
                            <div class = "col-md-12 col-xs-12">
                                <?php                                    
                                    echo $form->field($model, 'observacion')->textArea(['maxlength' => true]);
                                ?>                 
                            </div>
                            <div class = "col-md-12 col-xs-12">
                                <div class="form-group col-md-12 text-right">
                                    <?php
                                    if($array_seccion){
                                        echo Html::submitButton('Guardar', ['id' => 'enviar', 'name' => 'enviar', 'class' => 'btn btn-primary']);
                                    }
                                    ?>
                                    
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
var titulo_msg = '<label>prueba: <?= $tipo_prueba['nombre'] ?></label>';
var data_campo = <?php echo json_encode($value['campos'], JSON_FORCE_OBJECT)?>;
$(function() {
	$('input[data-name="pregunta"').on('click', function () {
		// console.log('campo', $(this).context.attributes.name.value)
		// console.log('opcion', $(this).context.attributes.id.value)
		// console.log('data_campo ',data_campo[$(this).context.attributes.name.value]['opciones'][$(this).context.attributes.id.value]['campo_dependiente']);
		// console.log('data_campo ',data_campo[$(this).context.attributes.name.value]['campo_dependiente']);

		if(data_campo[$(this).context.attributes.name.value]['campo_dependiente'])
			$('#div_campo_'+data_campo[$(this).context.attributes.name.value]['campo_dependiente']).addClass('hide');

		$('#div_campo_'+data_campo[$(this).context.attributes.name.value]['opciones'][$(this).context.attributes.id.value]['campo_dependiente']).removeClass('hide');
	});

	$('select[data-name="pregunta"').on('change', function () {
		// console.log('campo', $(this).context.attributes.name.value)
		// console.log('opcion ',$(this).val())
		// console.log('data_campo ',data_campo[$(this).context.attributes.name.value]['campo_dependiente']);

		if(data_campo[$(this).context.attributes.name.value]['campo_dependiente'])
			$('#div_campo_'+data_campo[$(this).context.attributes.name.value]['campo_dependiente']).addClass('hide');

		$('#div_campo_'+data_campo[$(this).context.attributes.name.value]['opciones'][$(this).val()]['campo_dependiente']).removeClass('hide');
	});

    if(!$('#fecha_vencimiento_lic').html()){
        $('#nolicencia').html('');
    }
});

$('#enviar').on('click', function () {
	var msg = '';data=[];var cambia = '';
	var $btn = $(this).button('loading');
	$("#loading").removeClass("hide");

    $(".oblig-1").each(function(){
		if(!$('#div_campo_'+$(this).context.attributes.id.value).hasClass('hide')){
			// console.log(this)
			if($(this).context.attributes.type){
				if($(this).context.attributes.type.value == 'radio' || $(this).context.attributes.type.value == 'checkbox'){
					var contador_respuestas_pregunta = 0;
					$(".grupoCheck"+$(this).attr('name')).each(function(){
						if($('#'+$(this).attr('id')).prop("checked")){
							contador_respuestas_pregunta++;
						}
					});

					if(contador_respuestas_pregunta == 0){
						msg = '<label>Por favor responda todas las preguntas obligatorias.</label>';
					}
				}
			}else{
				// Si es diferente a checkbox y radio
				if(!this.value){
					msg = '<label>Por favor responda todas las preguntas obligatorias.</label>';
				}
			}
		}
	});

	if(msg){
		data['success'] = 0;
		data['msg'] = msg;
		event.preventDefault();
		lanzaRespuesta(titulo_msg, data);
		$btn.button('reset');
		$("#loading").addClass("hide");
		return false;
	}

    $(".opciones-item").find(':input').each(function() {
        if($(this).attr('name') != cambia){
            opciones= validar_opciones($(this).attr('name'));

            if(typeof(opciones[$(this).attr('name')]) !== 'undefined'){
                $("#formulario_prueba").append('<input id="id_opcion-'+opciones[$(this).attr('name')]['id_elemento']+'" type="hidden" name="id_opcion-'+opciones[$(this).attr('name')]['id_elemento']+'" value="'+opciones[$(this).attr('name')]['id_opcion']+'">');
                $("#formulario_prueba").append('<input id="texto-'+opciones[$(this).attr('name')]['id_elemento']+'" type="hidden" name="texto-'+opciones[$(this).attr('name')]['id_elemento']+'" value="'+opciones[$(this).attr('name')]['texto']+'">');
                $("#formulario_prueba").append('<input id="elemento-'+opciones[$(this).attr('name')]['id_elemento']+'" type="hidden" name="elemento-'+opciones[$(this).attr('name')]['id_elemento']+'" value="'+opciones[$(this).attr('name')]['id_elemento']+'">');
            }
            cambia = $(this).attr('name');
        }
    });

    var array_checkbox=[];
    $(".opciones-item input[type=\"checkbox\"]").each(function() {
        if($(this).is(":checked")){
            array_checkbox[$(this).attr('id')]=$(this).context.attributes[1].value;
        }
    });

    array_checkbox_codificada= Base64.encode(JSON.stringify(array_checkbox));
    $("#checkbox").val(array_checkbox_codificada).trigger('change');

/*
    var observaciones='N';
    var data = [];
    var campos_llenos='S';
    var cambia = '';
    var data_file = new FormData();
    // panel-body

    var array_checkbox=[];

    $(".opciones-item input[type=\"checkbox\"]").each(function() {
        if($(this).is(":checked")){
            // let respuesta = {
            //     "id_respuesta": $(this).attr('id'),
            //     "id_pregunta": $(this).context.attributes[1].value
            // }

            // array_checkbox.push(respuesta);

            array_checkbox[$(this).attr('id')]=$(this).context.attributes[1].value;
        }
    });

    array_checkbox_codificada= Base64.encode(JSON.stringify(array_checkbox));
    $("#checkbox").val(array_checkbox_codificada).trigger('change');

    var grupo_check="";
    $(".oblig-1").each(function(){
        var respuesta=0;
        if(grupo_check!=$(this).attr('name')){
            grupo_check=$(this).attr('name');
            var contador_respuestas_pregunta=0;
            $(".grupoCheck"+$(this).attr('name')).each(function(){
                if($('#'+$(this).attr('id')).prop("checked")){
                    contador_respuestas_pregunta++;
                };
            });
            if(contador_respuestas_pregunta==0){
                data['success'] = 0;
                data['msg'] = '<label>Por favor responda todas las preguntas obligatorias.</label>';
                event.preventDefault();
                lanzaRespuesta(titulo_msg, data);
                return false;
            }
        }
    });

    $(".opciones-item").find(':input').each(function() {
        if($(this).attr('data-item')=='NO'){
            if(
                 $(this).context.checked==true &&
                 !$('#observacion-'+$(this).attr('name')).val()
                 ){
                observaciones='S';
            }
        }
    });

    if(observaciones=='S'){
        data['success'] = 0;
        data['msg'] = '<label>Se requiere observación en las respuestas "NO".</label>';          
        event.preventDefault();
        lanzaRespuesta(titulo_msg, data);
        return false;
    }

    $(".opciones-item").find(':input').each(function() {
        if($(this).attr('name') != cambia){
            opciones= validar_opciones($(this).attr('name'));

            if(typeof(opciones[$(this).attr('name')]) !== 'undefined'){
                $("#formulario_prueba").append('<input id="id_opcion-'+opciones[$(this).attr('name')]['id_elemento']+'" type="hidden" name="id_opcion-'+opciones[$(this).attr('name')]['id_elemento']+'" value="'+opciones[$(this).attr('name')]['id_opcion']+'">');
                $("#formulario_prueba").append('<input id="texto-'+opciones[$(this).attr('name')]['id_elemento']+'" type="hidden" name="texto-'+opciones[$(this).attr('name')]['id_elemento']+'" value="'+opciones[$(this).attr('name')]['texto']+'">');
                $("#formulario_prueba").append('<input id="elemento-'+opciones[$(this).attr('name')]['id_elemento']+'" type="hidden" name="elemento-'+opciones[$(this).attr('name')]['id_elemento']+'" value="'+opciones[$(this).attr('name')]['id_elemento']+'">');
            }
            cambia = $(this).attr('name');
        }
        if($(this).attr('data-item')=='NO'){
            if(
                 $(this).context.checked==true &&
                 !$('#observacion-'+$(this).attr('name')).val()
                 ){
                observaciones='S';
            }
        }
    });

    if(observaciones=='S'){
        data['success'] = 0;
        data['msg'] = '<label>Se requiere observación en items desaprobados.</label>';          
        event.preventDefault();
        lanzaRespuesta(titulo_msg, data);
        return false;
    }
    
	if(campos_llenos=='N'){
        data['success'] = 0;
        data['msg'] = '<label>Por favor diligencie todos los items de la prueba.</label>';          
        event.preventDefault();
        lanzaRespuesta(titulo_msg, data);
        return false;
    }

*/
});

function validar_opciones(id_elemento){
    console.log("valida opcion id_elemento: ", id_elemento);
    if($('#'+id_elemento).attr('data-item')!="observacion"){
        array_campo=[];
    }
    
    $(".opciones-item").find(':input').each(function() {
        if($(this).attr('name')==id_elemento){
            if($(this).attr('data-item')!="observacion"){
                if($(this).context.checked==true){
                    array_datos=[];
                    array_datos['id_opcion']=$(this).attr('id');
                    array_datos['texto']=$(this).attr('data-item');
                    array_datos['observacion']=$('#observacion-'+$(this).attr('name')).val();
                    array_datos['id_elemento']=id_elemento;
                    array_campo[id_elemento]= array_datos;
                }
            }
        }
    });  
    // console.log(id_elemento, array_campo);
    console.log('--------------------------------');

    return array_campo;
}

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