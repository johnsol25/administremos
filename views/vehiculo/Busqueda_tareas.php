<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\web\JsExpression;
use yii\helpers\Url;
use kartik\file\FileInput;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_ordenes_trabajo-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($datos);die;
// die;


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

    label{
         height: auto !important;
    }
</style>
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
	
	$form = ActiveForm::begin([
		'options'=>['id' => 'formCargueMasivo', 'enctype'=>'multipart/form-data'] // important
	]);
		Modal::begin([
			'header'=>'<h4>SOLICITUD MASIVA TAREAS</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Crear Solicitud Tareas</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_solicitud_tareas.xlsx">
						<span class="glyphicon glyphicon-floppy-save"></span> Plantilla excel
					</a>
				</p>
				<p>
					<label>cargar archivo</label>  <span class="glyphicon glyphicon-asterisk text-danger"></span>
					<center>
					<?php
						echo FileInput::widget([
							'name' => 'file',
							'id' => 'file',
							'options'=>[
								'enctype' => 'multipart/form-data',
								'multiple'=>false,
								'accept' => 'doc/*', 'file/*',
								'enableLabel' => TRUE,
							],
							'language' => 'es',
							'pluginOptions' => [
								'maxFileSize'=> Yii::$app->params['maxFileSize'],
								'previewClass' => "bg-warning",
								'showPreview' => false,
								'showCaption' => true,
								'showRemove' => false,
								'showUpload' => false,
								'browseClass' => 'btn btn-primary btn-block',
								'browseLabel' =>  'Examinar',
								'initialPreviewAsData'=> true,		
								'allowedFileExtensions' => ['xlsx','xls'],
							]
						]);
					?>
					</center>
					<label class="nota">Solo se permite archivos EXCEL y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
				</p>
				<p>
					<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
				</p>
			<?php
		Modal::end();
	ActiveForm::end();
?>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?> - Tareas</label></h4></div>
                <div class="panel-body">
					<?php
						if($permisos[2]){
							echo '<p><h6>';
							echo Html::a('<i class="glyphicon glyphicon-file"></i> solicitar', 
								['formulariotareas'], 
								[
									'class' => 'btn btn-primary',
									'data-toggle' => 'tooltip',
									'data-placement' => 'top',
									'data-html' => 'true',
									'title' => '<label>Solicitar tarea para un activo</label>',
								]
							);

							echo '&nbsp;';

							echo Html::button('<i class="glyphicon glyphicon-dashboard"></i> Cargue Masivo', [
								'id' => 'masiva', 
								'type' => 'button', 
								'title' => 'ACTUALIZAR DESDE ARCHIVO EXCEL', 
								'class' => 'text-primary btn btn-info',
								'data-toggle' => 'tooltip',
								'data-placement' => 'top',
								'data-html' => 'true',
								'title' => '<label>Solicitar tareas politica correctiva</label>',						
								'onclick' => "$('#form_masivo').modal('show')"
							]);

							echo '</h6></p>';
						}
					?>

                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA TAREAS</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=vehiculo%2Flistareas', 'id' => '', 'method' => 'post',]); ?>
                              
                                <div class="col-md-3"><label><b>Fecha inicio</b></label></div>  
                                <div class="col-md-3">
                                    <?php
                                        echo DatePicker::widget([
                                            'name' => 'fecha_inicio',
                                            'id' => 'fecha_inicio',
                                            // 'type' => DatePicker::TYPE_INPUT,
                                            'options' => ['placeholder' => 'Fecha inicio'],
                                            'language' => 'es',
                                            'readonly' => true,
                                            'pluginOptions' => [
                                                'format' => 'yyyy-mm-dd',
                                                'autoclose' => true,
                                                'todayHighlight' => true,
                                                'autoWidget' => true,
                                            ],
                                            'pluginEvents' => [
                                               "changeDate" => "function(e) {
                                                    $('#fecha_final').val('');
                                                    $('#fecha_final').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>
                                <div class="col-md-1 text-center">
                                    <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo DatePicker::widget([
                                            'name' => 'fecha_final',
                                            'id' => 'fecha_final',
                                            // 'type' => DatePicker::TYPE_INPUT,
                                            'options' => ['placeholder' => 'Fecha final'],
                                            'language' => 'es',
                                            'readonly' => true,
                                            'pluginOptions' => [
                                                'format' => 'yyyy-mm-dd',
                                                'autoclose' => true,
                                                'todayHighlight' => true,
                                                'autoWidget' => true,
                                            ],
                                            'pluginEvents' => [
                                               "changeDate" => "function(e) {
                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>
                                
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

								<!--
									<div class="col-md-3"><label><b>Estado</b></label></div>  
									<div class="col-md-9">
										<?php
											// echo Select2::widget([
												// 'id' => 'id_estado',
												// 'name' => 'id_estado',
												// 'data' => $array_estado,
												// 'language' => 'es',
												// 'options' => [
													// 'placeholder' => 'Seleccione estado ...',
													// 'class' => 'requerido',
													// 'data-id' => 'Estado',
												// ],
												// 'pluginOptions' => ['allowClear' => true],
												// 'pluginEvents' => [
												   // "select2:select" => "function() {
														
													// }",
												   // "select2:unselect" => "function() {
													   
													// }" 
												// ]
											// ]);
										?>
									</div>
								-->

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Tipo activo</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        $array = [];
                                        foreach ($vehiculos_empresa as $key => $value) {
                                            foreach ($value as $key1 => $value1) {
                                                if($key1 == 'nombre')
                                                  $array[$key] = $value1;
                                            }
                                        }
                                        echo Select2::widget([
                                            'id' => 'id_tipo_activo',
                                            'name' => 'id_tipo_activo',
                                            'data' => $array,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione tipo activo ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Activo/vehículo',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Activo/vehículo</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        $array = [];
                                        foreach ($vehiculos_empresa as $key => $value) {
                                            foreach ($value as $key1 => $value1) {
                                                if($key1 <> 'nombre')
                                                  $array[$value['nombre']] = $value1;
                                            }
                                        }
                                        echo Select2::widget([
                                            'id' => 'id_activo',
                                            'name' => 'id_activo',
                                            'data' => $array,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione vehículo/activo ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Activo/vehículo',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Tarea</b></label></div>
                                <div class="col-md-9">
                                    <?php
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup =  repo.text+' - <span style="color:#00000F"><b>'+repo.taxonomia+'</b></span>';

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

										// Register the formatting script
										$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

                                        echo Select2::widget([
                                            'name' => 'id_tarea_politica',
                                            'id' => 'id_tarea_politica',
                                            // 'data' => $array_tareas,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione tarea ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Complemento',
                                            ],
                                            'pluginOptions' => [
												'allowClear' => true,
												'minimumInputLength' => 3,
												'ajax' => [
													'url' => Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fbusquedatareasajax',
													'dataType' => 'json',
													'delay' => 350,
													'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
													'processResults' => new JsExpression('function(data, params) {
														$("#id_tarea_politica").focus();
														return {
															results: $.map(data, function (item) {
																return {
																	id: item.id_tarea_politica,
																	text: item.nombre,
																	taxonomia: item.taxonomia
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
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Subproceso</b></label></div>
                                <div class="col-md-9">
                                    <?php 
                                        echo Select2::widget([
                                            'id' => 'id_subproceso',
                                            'name' => 'id_subproceso',
                                            'data' => $array_subproceso,
                                            'value' => (isset($data['id_subproceso']))?$data['id_subproceso']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione subproceso ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Subproceso',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Política</b></label></div>
                                <div class="col-md-9">
                                    <?php 
                                        echo Select2::widget([
                                            'id' => 'id_politica',
                                            'name' => 'id_politica',
                                            'data' => $array_politica,
                                            'value' => (isset($data['id_politica']))?$data['id_politica']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione política ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Politica',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Tipo Política</b></label></div>
                                <div class="col-md-9">
                                    <?php 
                                        echo Select2::widget([
                                            'id' => 'id_tipo_politica',
                                            'name' => 'id_tipo_politica',
                                            'data' => $array_tipo_politica,
                                            'value' => (isset($data['id_tipo_politica']))?$data['id_tipo_politica']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione tipo política ...',
                                                'class' => 'requerido',
                                                'data-id' => 'id_tipo_politica',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Prioridad</b></label></div>
                                <div class="col-md-9">
                                    <?php 
                                        echo Select2::widget([
                                            'id' => 'id_prioridad',
                                            'name' => 'id_prioridad',
                                            'data' => $array_prioridad,
                                            'value' => (isset($data['id_prioridad']))?$data['id_prioridad']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione la prioridad ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Prioridad',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Síntoma</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_sintoma',
                                            'name' => 'id_sintoma',
                                            'data' => $array_sintoma,
                                            'value' => (isset($data['id_sintoma']))?$data['id_sintoma']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione síntoma ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Síntoma',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Causa básica</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_causa_basica',
                                            'name' => 'id_causa_basica',
                                            'data' => $array_causabasica,
                                            'value' => (isset($data['id_causa_basica']))?$data['id_causa_basica']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione causa básica ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Causa básica',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Zona máquina</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_zona_maquina',
                                            'name' => 'id_zona_maquina',
                                            'data' => $array_zonamaquina,
                                            'value' => (isset($data['id_zona_maquina']))?$data['id_zona_maquina']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione zona de máquina ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Zona de máquina',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Responsable</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_responsable',
                                            'name' => 'id_responsable',
                                            'data' => $array_responsables,
                                            'value' => (isset($data['id_responsable']))?$data['id_responsable']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Responsable ...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Responsable',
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

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Observaciones</b></label></div>
                                <div class="col-md-9">
                                    <textarea id = "observacion" name = "observacion" class="form-control" placeholder="Observaciones..."></textarea>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Origen tarea</b></label></div>
                                <div class="col-md-4">
                                    <select id="origen" name="origen" class="form-control">
                                        <option selected="selected">Todos los origenes</option>
                                        <option value="1">Generada desde formulario tareas</option>
                                        <option value="2">Generada desde novedad</option>
                                    </select>
                                </div>
                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="text-right col-md-12">
                                    <button id="Enviar" type="submit" class="btn btn-primary">Realizar busqueda</button>
                                </div><br/>
								
								<input type = "hidden" id = "metodo" name = "metodo" value = "<?=$metodo?>">
                            <?php ActiveForm::end();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
	var titulo_msj = '<label>Busqueda Tareas</label>';
	$(document).ready(function(){
		$('#Enviar').click(function () {
			$('#loading').removeClass('hide');
			var $btn = $(this).button('loading');
			data = [];
			var dato_digitado = 'N';
			$(".panel-body input, select, textarea").each(function() {
				valor = this.value;
				if(this.id == 'origen' || this.id == 'metodo'){
					valor = null;
				}else{
					if(this.value != '')
						dato_digitado = 'S';
				}
			});

            if(dato_digitado == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Se debe elegir por lo menos un parámetro para realizar la busqueda</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }
		}); 
	});

    function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#loading').removeClass('hide');
		$('#errormasivo').addClass('hide');
		
		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe seleccionar el archivo con información de las tareas.</label>');
            $('#errormasivo').removeClass('hide');
			$btn.button('reset');
			$('#loading').addClass('hide');
			event.preventDefault();
			return false;
		}

		$('#formCargueMasivo').submit();
	}
</script>