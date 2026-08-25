<?php
    use yii\helpers\Url;
    use yii\helpers\Html;
    use yii\widgets\ActiveForm;
    use yii\bootstrap\Button;
    use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
    use yii\widgets\MaskedInput;
	use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
    use yii\bootstrap\Modal;

    if(isset($datos) && !empty($datos)){
        $data = ($datos);
		// echo "<pre>";print_r($data);die;
    }

    if(isset($data['tiempo_ejecucion'])){
        $tiempo=$data['tiempo_ejecucion'];
    }else{
        $tiempo = $data['tiempo_solicitud'];
    }

	if(isset($data['id_activo'])){
		$id_activo = $data['id_activo'];
	}

// echo "<pre>";print_r($id_activo);die;
// echo "<pre>";print_r($soportes);die;
// echo "<pre>";print_r($array_mododeteccion);die;
?>
<!--script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script-->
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
		'header'=>'<h5><label>Lista tareas</label></h5>',
		'footer'=>'',
		'id'=>'HistorialTareas',
		'size'=>'modal-lg',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		?>
			<div id='updateModalContent'>
				<table id ="TablaHistorial" class="table table-bordered table-striped table-hover">
					<thead>
						<th class = "text-center"><label style ="width: 300px !important">tarea</label></th>
						<th class = "text-center"><label style ="width: 80px !important">estado</label></th>
						<th class = "text-center"><label style ="width: 80px !important">aprobada</label></th>
						<th class = "text-center"><label style ="width: 155px !important">ubicación Tarea</label></th>
						<th class = "text-center"><label style ="width: 150px !important">fecha inicio</label></th>
						<th class = "text-center"><label style ="width: 150px !important">fecha fin</label></th>
						<th class = "text-center"><label style ="width: 150px !important">valor control</label></th>
						<th class = "text-center"><label style ="width: 150px !important">valor variable control</label></th>
						<th class = "text-center"><label style ="width: 80px !important">duración</label></th>
						<th class = "text-center"><label style ="width: 140px !important">id solicitud trabajo</label></th>
						<th class = "text-center"><label style ="width: 140px !important">id orden trabajo</label></th>
						<th class = "text-center"><label style ="width: 300px !important">empleados</label></th>
					</thead>
				</table>
			</div>
		<?php
	Modal::end();
?>
<style type="text/css">
	#solicitud .asterisco_oblig{
		position: absolute;
		right: 1px;
		top: 10px;
	}

	.label_sin_tareas{
		float: right;
		font-size:0.78em;
	}
	
	.label_sin_tareas span{
		top:3px;
	}
	
	#activo_elegido{
		width: auto;
		float: right;
		top: 5px;
		position: absolute;
		right: 63px;
	}

    textarea {
        resize: none;
    }
	
	#updateModalContent{
		/*max-width: 100%;
		overflow: scroll;
		overflow-x: auto;
		overflow-y: hidden;*/
	}
	
	#HistorialTareas .modal-dialog {
		width: auto;
		max-width: 90%;
	}
	
    #HistorialTareas .modal-body #updateModalContent {
        /*chrome*/
        max-height: calc(100vh - 200px);
        /*firefox*/
        height:calc(100vh - 200px);
        height:-moz-calc(100vh - 200px);
        height:-webkit-calc(100vh - 200px);
        overflow-y: auto;
    }
</style>

<?php ActiveForm::begin(['id' => 'solicitud', 'method' => 'post',]);?>

<!-- Se envia orden de trabajo cuando se crea una tarea desde el modulo de ejecución -->
<?php if($datos['id_orden_trabajo']){?>
	<input type = "hidden" id = "id_orden_trabajo" name = "id_orden_trabajo" value = "<?=$datos['id_orden_trabajo']?>">
<?php }?>

<?php
	if(isset($novedad)){
		echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Listado reporte novedades', ['repnovedadesrrhh'], ['class' => 'btn btn-default', 'onclick' => 'redireccionar()']);
		echo '<br/><br/>';
	}
?>
<input type = "hidden" id = "proceso" name = "proceso" value = "<?=$proceso?>">
<div class="panel panel-default">
	<div class="panel-heading"><label>FORMULARIO SOLICITUD TAREA</label></div>
    <div class="panel-body">
        <?php
			if(isset($novedad)){
				?><div class="col-md-12"><h5><em><b>Novedad: <?=$novedad?></b></em></h4></div><?php
				?><div class="col-md-12"><h5><em><b>Observaciones: <?=$observaciones?></b></em></h4></div><?php
			}
		 ?>
		<p>
			<div class="col-md-2"><label><b>Empleado</b></label></div>
			<div class="col-md-10">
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
						'value' => isset($id_activo)?$id_activo:'', // value to initialize
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione empleado ...',
							'class' => 'requerido',
							'data-id' => 'empleado',
						],
						'pluginOptions' => ['allowClear' => true],
						'pluginEvents' => [
						   "select2:select" => "function() {
							   CargaInformacion(this.value)
							}",
							"select2:unselect" => "function() {
								$('#id_tarea').find('option').remove().end();
								borrarCampos();
								$('#activo_elegido').hide();
							}",
						]
					]);
				?>

				<!--label para mostrar garantia del activo elegido-->
				<div id = "activo_elegido" class="label label-success"></div>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
			</div>
		</p>

		<div class="col-md-12 clearfix"><br></div>
		
        <div class="col-md-12 panel panel-default" style="overflow: auto; max-height: 480px !important; min-height: 480px;">
			<h5><label>información tarea</label></h5>
			
            <div class="col-md-3 col-xs-12"><label><b>fecha creación</b></label></div>
            <div class="col-md-3 col-xs-12">
				<?php
					if(!$data['fecha_creacion']){
						echo DatePicker::widget([
							'name' => 'fecha_creacion',
							'id' => 'fecha_creacion',
							// 'type' => DatePicker::TYPE_INPUT,
							'value' => date('Y-m-d'),
							'options' => ['placeholder' => 'Seleccione', 'style' => 'width:100px', 'class' => 'form-control requerido',],
							'language' => 'es',
							'readonly' => true,
							'pluginOptions' => [
								'format' => 'yyyy-mm-dd',
								'autoclose' => true,
								'todayHighlight' => true,
								'autoWidget' => true,
								// 'startDate' => "0d",
								'endDate' => "now",
							],
							'pluginEvents' => [
							   "changeDate" => "function(e) {
								}"
							]
						]);
					}else{
						echo "<label class='form-control text-center' style = 'width:65%'>".explode(' ',$data['fecha_creacion'])[0]."</label>";
					}
				?>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger" style="position: relative;right: 66px;top: -19px;float: right;"></span>
			</div>

			<div class="col-md-12 col-xs-12 clearfix"></div>

			<?php if($data['fecha_requerida']){?>
				<div class="col-md-3 col-xs-12"><label><b>fecha requer.</b></label></div>
				<div class="col-md-3 col-xs-12">
					<?php
						if(!$data['fecha_requerida']){
							echo DatePicker::widget([
								'name' => 'fecha_requerida',
								'id' => 'fecha_requerida',
								// 'type' => DatePicker::TYPE_INPUT,
								// 'value' => explode(' ',$data['fecha_requerida'])[0],
								'value' => date('Y-m-d'),
								'options' => ['placeholder' => 'Seleccione', 'style' => 'width:100px', 'class' => 'form-control requerido',],
								'language' => 'es',
								'readonly' => true,
								'pluginOptions' => [
									'format' => 'yyyy-mm-dd',
									'autoclose' => true,
									'todayHighlight' => true,
									'autoWidget' => true,
									'startDate' => "now",
									// 'endDate' => "now",
								],
								'pluginEvents' => [
								   "changeDate" => "function(e) {
									}"
								]
							]);

						}else if($data['id_politica']==3){
							echo DatePicker::widget([
								'name' => 'fecha_requerida',
								'id' => 'fecha_requerida',
								// 'type' => DatePicker::TYPE_INPUT
								'value' => explode(' ',$data['fecha_requerida'])[0],
								'options' => ['placeholder' => 'Seleccione', 'style' => 'width:100px', 'class' => 'form-control requerido',],
								'language' => 'es',
								'readonly' => true,
								'pluginOptions' => [
									'format' => 'yyyy-mm-dd',
									'autoclose' => true,
									'todayHighlight' => true,
									'autoWidget' => true,
									'startDate' => "now",
								],
								'pluginEvents' => [
								   "changeDate" => "function(e) {
									}"
								]
							]);
						}else if($data['fecha_requerida'] && ($data['id_politica']==2 || $data['id_politica']==1)){
							 echo "<label class='form-control text-center' style = 'width:65%'>".explode(' ',$data['fecha_requerida'])[0]."</label>";
						}
					?>
					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger" style="position: relative;right: 71px;top: -19px;float: right;"></span>
				</div>
			<?php }?>

			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

			<div class="col-md-3 col-xs-12"><label><b>Variables proyectadas</b></label></div>
            <div id = "variables_proyectadas" class="col-md-9 col-xs-12"><label class = "form-control"></label></div>

			<div class="col-md-12 col-xs-12 clearfix"></div>
			
            <div class="col-md-3 col-xs-12">
				<label>
					<b>tarea</b>
					<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Tareas asociadas al empleado<small><li>Si se toman la tareas por taxonomia. Éstas aparecen cuando se elija un nodo en el árbol</li><li>Si se toman la tareas por complemento. Éstas aparecen inmediatamente se haya elegido ésta opción</li></small>"></span>
				</label>
			</div>
            <div id = "divtarea" class="col-md-9 col-xs-12">
                <?php
                    if(isset($data['complemento'])){
                        echo "<label class='form-control'>".$data['tarea']."</label>";
                        echo '<input type="hidden" id="id_edicion" name="id_edicion" value="'.$data['id_tarea'].'">';
						echo '<input type = "hidden" id = "id_tarea" name = "id_tarea" value = "'.$datos['id_tarea_politica'].'">';
                    }else{
                    }
                ?>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
			</div>

			<div class="col-md-3 col-xs-12"></div>
            <div class="col-md-9 col-xs-12">
				<div class="col-md-6 col-xs-12 text-center">
					<button type = "button" class = "btn btn-warning btn-xs" onclick = "tareas_pendientes()"><label>Tareas pendientes</label></button>
				</div>
				<div class="col-md-6 col-xs-12 text-center">
					<button type = "button" class = "btn btn-success btn-xs" onclick = "tareas_cerradas()"><label>Tareas Ejecutadas</label></button>
				</div>
            </div>

			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			
			<div class="col-md-3 col-xs-12">
				<label>
					<b>Politica mantenimiento</b>
					<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Politica asociada a la tarea seleccionada"></span>
				</label>
			</div>  
            <div id= "politica_mantenimiento" class="col-md-9 col-xs-12">
				<label class="form-control"><?=$data['politica']?></label>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
			</div>

			<div class="col-md-12 col-xs-12 clearfix"></div>
			
			<div class="col-md-3 col-xs-12"><label><b>modo detección</b></label></div>  
            <div class="col-md-9 col-xs-12">
                <?php
					$mododeteccion = (isset($data['modo_deteccion']))?$data['modo_deteccion']:'';
					if(isset($novedad)){
						$mododeteccion = (isset($data['id_modo_deteccion']))?$data['id_modo_deteccion']:'';
						$array_mododeteccion = [];
						$array_mododeteccion[$data['id_modo_deteccion']] = $data['modo_deteccion'];
					}

					echo Select2::widget([
						'name' => 'modo_deteccion',
						'id' => 'modo_deteccion',
						'language' => 'es',
						'size' => Select2::SMALL,
						'data' =>  $array_mododeteccion,
						'value' => $mododeteccion,
						'options' => [
							'placeholder' => 'Seleccione modo detección...',
							'class' => 'requerido',
							'data-id' => 'modo deteccion',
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

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

			<div class="col-md-3 col-xs-12"><label><b>Subproceso</b></label></div>  
            <div class="col-md-9 col-xs-12">
                <?php				
					echo Select2::widget([
						'name' => 'id_subproceso',
						'id' => 'id_subproceso',
						'language' => 'es',
						'size' => Select2::SMALL,
						'data' =>  $array_subproceso,
						'value' => $data['id_subproceso'],
						'options' => [
							'placeholder' => 'Seleccione subproceso...',
							'class' => 'requerido',
							'data-id' => 'id_subproceso',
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

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>prioridad</b></label></div>
            <div class="col-md-9 col-xs-12">
                <?php
                    echo Select2::widget([
                        'id' => 'id_prioridad',
                        'name' => 'id_prioridad',
                        'data' => $array_prioridad,
                        'value' => (isset($data['id_prioridad']))?$data['id_prioridad']:'',
                        'language' => 'es',
						'size' => Select2::SMALL,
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
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
            </div>

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>síntoma</b></label></div>
            <div class="col-md-9 col-xs-12">
                <?php
                    echo Select2::widget([
                        'id' => 'id_sintoma',
                        'name' => 'id_sintoma',
                        'data' => $array_sintoma,
                        'value' => (isset($data['id_sintoma']))?$data['id_sintoma']:'',
                        'language' => 'es',
						'size' => Select2::SMALL,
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
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
            </div>

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>causa básica</b></label></div>
            <div class="col-md-9 col-xs-12">
                <?php
                    echo Select2::widget([
                        'id' => 'id_causa_basica',
                        'name' => 'id_causa_basica',
                        'data' => $array_causabasica,
                        'value' => (isset($data['id_causa_basica']))?$data['id_causa_basica']:'',
                        'language' => 'es',
						'size' => Select2::SMALL,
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
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
            </div>
			
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>zona máquina</b></label></div>
            <div class="col-md-9 col-xs-12">
                <?php
                    echo Select2::widget([
                        'id' => 'id_zona_maquina',
                        'name' => 'id_zona_maquina',
                        'data' => $array_zonamaquina,
                        'value' => (isset($data['id_zona_maquina']))?$data['id_zona_maquina']:'',
                        'language' => 'es',
						'size' => Select2::SMALL,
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
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
            </div>
	
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

			<?php if($datos['id_orden_trabajo']){	
				for($e=0;$e<Yii::$app->params['empleadosxtarea'];$e++){
				?>
					<div class="col-md-3 col-xs-12"><label><b>empleado <?=($e+1)?></b></label></div>
					<div class="col-md-9 col-xs-12">
						<?php
							echo Select2::widget([
								'id' => 'id_empleado-'.$e,
								'name' => 'id_empleado-'.$e,
								'data' => $array_empleados,
								'value' => (isset($data['id_responsable']))?$data['id_responsable']:'',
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
			<?php 
				}
			}?>

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>responsable</b></label></div>
            <div class="col-md-9 col-xs-12">
                <?php
                    echo Select2::widget([
                        'id' => 'id_responsable',
                        'name' => 'id_responsable',
                        'data' => $array_responsables,
                        'value' => (isset($data['id_responsable']))?$data['id_responsable']:'',
                        'language' => 'es',
						'size' => Select2::SMALL,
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
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
            </div>
	
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>tiempo</b></label></div>
            <div class="col-md-2 col-xs-12">
                <?php
                    echo MaskedInput::widget([
                        'id' => 'tiempo',
                        'name' => 'tiempo',
                        'mask' => '99:99',
                        'value' => $tiempo,
                        'options' => ['data-id' => 'Tiempo ejecución', 'class' => 'form-control requerido'],
                        'clientOptions' => [
                            'placeholder' => 'hh:mm',
                            'clearMaskOnLostFocus' => false
                        ],
                    ]);
                ?>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
            </div>

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12">
				<label>
					<b>Reportes nov</b>
					<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Lista novedades reportadas<small><li>Aparecen una vez se haya elegido el activo</li><li>Se listan de la siguiente forma <br><em>Nro revisión ) novedad</em></li></small>"></span>
				</label>
			</div>
            <div class="col-md-9 col-xs-12">
                <?php
					echo Select2::widget([
						'name' => 'id_novedad',
						'id' => 'id_novedad',
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione novedad ...',
							'class' => '',
							'data-id' => 'id_novedad',
						],
						'pluginOptions' => ['allowClear' => true],
						'pluginEvents' => [
						   "select2:select" => "function() {
							}",
						   "select2:unselect" => "function() {
							}" ,
						   "select2:change" => "function() {
							}"
						]
					]);
                ?>
            </div>

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>Observaciones</b></label></div>
            <div class="col-md-9 col-xs-12">
                <textarea id = "observacion" name = "observacion" class="form-control"><?=(isset($data['observacion']))?$data['observacion']:''?></textarea>  
            </div>
			<div class="col-md-12 col-xs-12 clearfix"><br></div>
		</div>	
		
		<?php
			$c=0;
			if(isset($documentos)){
				?><div class="col-md-12"><hr><h5><label>imagenes soportes</label></h5><?php
				foreach ($documentos as $data_soporte1) {
					foreach ($data_soporte1 as  $soporte1) {
						if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/alistamiento/'.$soporte1)){
							echo '<img width="300" height="300" style="padding: 5px;" src="'.Yii::$app->request->BaseUrl.'/uploads/alistamiento/'.$soporte1.'"> ';
						}
						if($c == 3){$c=0;echo "<br>";}
						$c++;
					}
				}
				?></div ><?php
			}

			if(isset($soportes) && !empty($soportes)){
				?><div class="col-md-12"><hr><h5><label>imagenes soportes</label></h5><?php
				foreach ($soportes as $data_soporte2) {
					foreach ($data_soporte2 as  $soporte2) {
						// echo $soporte2;
						?>
							<img src="<?=$soporte2?>" class="imagen">
						<?php
						if($c == 3){$c=0;echo "<br>";}
						$c++;
					}
				}
				?></div ><?php
			}
		?>
	</div>
</div>
<input type="hidden" name="id_alistamiento" value="<?=(isset($id_alistamiento))?$id_alistamiento:''?>">
<div class="text-right">
    <button type="button" id="BtCrear" class="btn btn-primary">Guardar</button>
</div><br>
<?php ActiveForm::end();?>

<?php
	use app\controllers\FuncionesController; 
	$objetos = new FuncionesController();
	$permiso_crear_solicitud = $objetos->ValidarAccesoDirecto('formatorrhh', '2');
?>

<script type="text/javascript">
	var titulo_msj = '<label>Creación de tareas</label>';
	var id_tarea = <?php echo (isset($data['id_tarea'])?$data['id_tarea']:'null')?>;
	var lista_sintoma = <?php echo json_encode($array_sintoma); ?>;
	var lista_causa = <?php echo json_encode($array_causabasica); ?>;
	var lista_zona = <?php echo json_encode($array_zonamaquina); ?>;
	var lista_empleados = <?php echo json_encode($array_empleados); ?>;
	var data_tareas = [];
	var id_select_activo = '';
	var id_tarea_seleccionada = '';
    $(document).ready(function(){
		if('<?=isset($novedad)?>'){
			cargarTareas('<?=$id_activo?>')
		}

		if($('#modo_deteccion').find('option').length == 2){
			$('#modo_deteccion').val($('#modo_deteccion option:eq(1)').val()).trigger('change');
		}

		if($('#id_subproceso').find('option').length == 2){
			$('#id_subproceso').val($('#id_subproceso option:eq(1)').val()).trigger('change');
		}

		if($('#id_prioridad').find('option').length == 2){
			$('#id_prioridad').val($('#id_prioridad option:eq(1)').val()).trigger('change');
		}

		if($('#id_responsable').find('option').length == 2){
			$('#id_responsable').val($('#id_responsable option:eq(1)').val()).trigger('change');
		}

		if('<?=$id_activo?>' != ''){
			Variablesproyectadas('<?=$id_activo?>');
			CargarNovedadesReportadas('<?=$id_activo?>');
		}

        $('#BtCrear').click(function () {
            var $btn = $(this).button('loading');
			$('#loading').removeClass('hide');

            var validacion = 'S';data = [];
            $("form input:text, textarea, select").each(function(e){
                if($(this).hasClass("requerido") && !$(this).val()){
					data.success = 0;
                    data.msg = '<label>Por favor elija '+$(this).attr('data-id')+'</label>';
                    lanzaRespuesta(titulo_msj, data);
                    validacion = 'N';
                }
            });
            if(validacion == 'N'){
                $btn.button('reset');
				$('#loading').addClass('hide');
                return false;
            }

			for(var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {	
				if(validarOtrosEmpleados($('#id_empleado-'+e).attr('id'), $('#id_empleado-'+e).val()) == 'N'){
					data.success = 0;
					data.msg = '<label>La persona que desea asignar como empleado '+(e+1)+' ya esta asignado</label>';
                    lanzaRespuesta(titulo_msj, data);
					$btn.button('reset');
					$('#loading').addClass('hide');
					return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				}
			}

			// $('#id_tarea').find('option').remove().end().append('<option value="'+id_tarea_seleccionada+'">text</option>').val(id_tarea_seleccionada).trigger('change');

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcreaciontarearrhh'?>',
                type: 'post',
                dataType: "json",
                data: $( "#solicitud" ).serialize(),
                success: function (data) {
					$('#loading').addClass('hide');
                    lanzaRespuesta(titulo_msj, data);
                    if(data.success == 1){
						$('#myModal .modal-footer').html('');
						if('<?=$permiso_crear_solicitud?>' == 'S'){
							$('#myModal .modal-footer').append('<button type="button" class="btn btn-xs btn-primary" onclick="crearOT('+data.id_tarea+')">Crear Orden trabajo</button>');
						}

                        if(id_tarea){
							if(data.accion == 'crear'){
								$('#myModal .modal-footer').append('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');
							}else{
								$('#myModal .modal-footer').append('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="listadotareas()">Aceptar</button>'); 
							} 
					    }else{
							$('#myModal .modal-footer').append('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>'); 
							$('#formato').remove();
                        }
                    }
                    $btn.button('reset');
                }
            });
        });
	});

	function CargaInformacion(valor){
		borrarCampos();
		cargarTareas(valor);
		// BuscarGarantia();
		Variablesproyectadas(valor);
		CargarNovedadesReportadas(valor);
	}

	function cargarTareas(id_activo){
		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Ftareasasociadasrrhh'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_activo': id_activo},
			success: function (resp) {
				cargarTareasNodo(resp)
				$('#loading').addClass('hide');
			}
		});
	}

	function cargarTareasNodo(data){
		var cadena = '';
		cadena+='<select id="id_tarea" name="id_tarea" data-id="tarea" class="requerido form-control select2-hidden-accessible" style="width:100% !important" >';

		data1 = [];indice=0
		$.each(data, function( id_opcion, nom_opcion ){
			data_tareas[id_opcion] = nom_opcion;
			// console.log(id_opcion)
			// console.log(nom_opcion)

			if(nom_opcion.referencia_inteligente==undefined){
				data1[indice++] = {
					id : id_opcion,
					text: nom_opcion.id_tarea_teorica+') '+nom_opcion.nombre,
					html: '<b>'+nom_opcion.id_tarea_teorica+')</b> '+nom_opcion.nombre,
				}
			}else{
				var cadena_taxonomia = '';
				if(nom_opcion.taxonomia){
					var taxonomia = nom_opcion.taxonomia.split('|');
					var longitud = taxonomia.length
					$.each(taxonomia, function (i,v) {
						cadena_taxonomia= v.trim()+' / '+cadena_taxonomia;
					});
				}

				data1[indice++] = {
					id : id_opcion,
					text: nom_opcion.id_tarea_teorica+') '+nom_opcion.nombre+' - '+nom_opcion.referencia_inteligente+' - '+cadena_taxonomia,
					html: '<b>'+nom_opcion.id_tarea_teorica+')</b> '+nom_opcion.nombre+' - '+nom_opcion.referencia_inteligente+' - <span style="color:#00000F"><b>'+cadena_taxonomia+'</b></span>',
				}
			}
		});
		cadena+='</select>';
		$('#divtarea').html(cadena+'<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>');

		$("#id_tarea").select2({
			placeholder: "Seleccione tarea...",
			allowClear: true,
			theme: "krajee",
			data: data1,
			templateResult: template,
			escapeMarkup: function(m) {
				return m;
			}
		}).on("select2:select", function(e) {
			completarTarea(this.value);
			tareas_pendientes();
		}).on("select2:unselect", function(e) {
			borrarCampos();
		});
		$("#id_tarea").val('').trigger('change');
	}

	function template(data) {
		return data.html;
	}	

	function BuscarGarantia(){
		$('#activo_elegido').hide();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fgarantiaactivo'?>',
			type: 'post',
			dataType: "json",
			async: true,
			data: {'id_activo': $("#id_activo").val()},
			success: function (data) {
				$.each(data, function (i,v) {
					if(v.garantia == 'SI'){
						$('#activo_elegido').html('<span class="glyphicon glyphicon-ok"></span> <label>garantía</label>');
						$('#activo_elegido').show();
					}
				});
			}
		});
	}

	function Variablesproyectadas(id_activo){
		$('#activo_elegido').hide();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
			type: 'post',
			dataType: "json",
			async: true,
			data: {'id_activo': id_activo},
			success: function (data) {
				// console.log(data); 
				var cad_variable = '<label class = "form-control">';
				$.each(data, function( index, data ) {
					$.each(data, function( index, value ) {
						// console.log(value.nombre_variable);
						// console.log(value.ValorMax);
						if(value.nombre_variable != undefined)
							cad_variable+='<li><label>Valor Max: '+value.nombre_variable+'    <em>'+(parseInt(value.ValorMax).toLocaleString("en-US"))+'</em></label></li>';
					});
				});
				cad_variable+= '</label>';
				$('#variables_proyectadas').html(cad_variable);
				$('#loading').addClass('hide');
			}
		});
	}

	function CargarNovedadesReportadas(id_activo){
		$('#activo_elegido').hide();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Flistadoreportesnovedades'?>',
			type: 'post',
			dataType: "json",
			async: true,
			data: {'id_activo': id_activo},
			success: function (data) {
				// console.log(data);
				if('<?=(isset($id_alistamiento))?$id_alistamiento:"-1"?>' != '-1'){
					$.each(data, function (i,v) {
						// if('<?=$id_alistamiento?>' == v.id_alistamiento){
							$("#id_novedad").append(new Option(v.id_alistamiento+') '+v.novedad, v.id_alistamiento));
						// }
					});
					$("#id_novedad").val('<?=$id_alistamiento?>').trigger('change');
				}else{
					$.each(data, function (i,v) {
						$("#id_novedad").append(new Option(v.id_alistamiento+') '+v.novedad, v.id_alistamiento));
					});
				}
			}
		});
	}

	function listadotareas(){
		window.location.replace("index.php?r=humano%2Flistareasrrhh");
	}

	function redireccionar(){
		window.location.replace("index.php?r=humano/repnovedades");
	}

	function completarTarea(valor){
		borrarCampos();
		if(data_tareas[valor]['sintoma']){
			$.each(data_tareas[valor]['sintoma'], function (i,v) {
				if(lista_sintoma[v]){
					$("#id_sintoma").append(new Option(lista_sintoma[v], v));
				}
			});
		}else{
			$.each(lista_sintoma, function (i,v) {
				$("#id_sintoma").append(new Option(v, i));
			});
		}
		if($("#id_sintoma").find('option').length > 1)
			$("#id_sintoma").val('').trigger('change');

		if(data_tareas[valor]['causa_basica']){
			$.each(data_tareas[valor]['causa_basica'], function (i,v) {
				if(lista_causa[v]){
					$("#id_causa_basica").append(new Option(lista_causa[v], v));
				}
			});
		}else{
			$.each(lista_causa, function (i,v) {
				$("#id_causa_basica").append(new Option(v, i));
			});	
		}
		if($("#id_causa_basica").find('option').length > 1)
			$("#id_causa_basica").val('').trigger('change');

		if(data_tareas[valor]['zona_maquina']){
			$.each(data_tareas[valor]['zona_maquina'], function (i,v) {
				if(lista_zona[v]){
					$("#id_zona_maquina").append(new Option(lista_zona[v], v));
				}
			});
		}else{
			$.each(lista_zona, function (i,v) {
				$("#id_zona_maquina").append(new Option(v, i));
			});	
		}
		if($("#id_zona_maquina").find('option').length > 1)
			$("#id_zona_maquina").val('').trigger('change');

		if($("#id_orden_trabajo").length){
			for(var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {
				if(data_tareas[valor]['cargo']){
					var existe_empleados_asignados = 'N';
					$.each(data_tareas[valor]['cargo'], function (i,v) {
						$.each(lista_empleados, function (i1,v1) {
							if(v.toUpperCase() == i1.toUpperCase()){
								$("#id_empleado-"+e).append('<optgroup id="" label="'+i1.toUpperCase()+'"></optgroup>');
								$.each(v1, function(id_emp, no_emp) {
									existe_empleados_asignados = 'S';
									$("#id_empleado-"+e).append(new Option(no_emp, id_emp));
								});
							}
						});
					});
					

					
					// Si se asigno cargo a la tarea, pero no hay empleados en el cargo
					if(existe_empleados_asignados == 'N'){
						$.each(lista_empleados, function (i,v) {
							$("#id_empleado-"+e).append('<optgroup id="" label="'+i.toUpperCase()+'"></optgroup>');
							$.each(v, function(id_emp, no_emp) {
								$("#id_empleado-"+e).append(new Option(no_emp, id_emp));
							});	
						});
					}
				}else{
					$.each(lista_empleados, function (i,v) {
						$("#id_empleado-"+e).append('<optgroup id="" label="'+i.toUpperCase()+'"></optgroup>');
						$.each(v, function(id_emp, no_emp) {
							$("#id_empleado-"+e).append(new Option(no_emp, id_emp));
						});	
					});	
				}
				$("#id_empleado-"+e).val('').trigger('change');
			}
		}

		$('#tiempo').val(data_tareas[valor]['tiempo_ejecucion']).trigger('change');
		
		// console.log('politica_manto', data_tareas[valor]['politica_manto']);
		if(data_tareas[valor]['politica_manto'])
			$('#politica_mantenimiento').html('<label class = "form-control">'+data_tareas[valor]['politica_manto']+'</label>');

		id_tarea_seleccionada = data_tareas[valor]['id_tarea_politica'];
	}

	function tareas_pendientes(){
		data = [];
		if(!$('#id_tarea').val()){
			data['success'] = 0;
			data['msg'] = '<label>No hay tarea seleccionada para consultar las ejecuciones pendientes.</label>';
			lanzaRespuesta(titulo_msj, data, false);
			return false;
		}

		$('#HistorialTareas  tbody').html('');
		id_estado =  '<?=Yii::$app->params["estado_abierto"]?>, <?=Yii::$app->params["estado_ejecucion"]?>, <?=Yii::$app->params["estado_planeacion"]?>, <?=Yii::$app->params["estado_programacion"]?>';
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fhistorialtarea'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_tarea_politica': $('#id_tarea').val(), 'id_activo': $('#id_activo').val(), 'estado' :id_estado},
			success: function (data) {
				// console.log('data',data);
				$('#HistorialTareas .modal-header h5').html('<label>LISTA TAREAS PENDIENTES</label>');				
				$('#HistorialTareas').modal('show');

				var filas = '<tbody>';
				$.each(data, function (i,v) {
					$.each(v, function (i1,v1) {
						// console.log(v1.empleados);
						filas+='<tr>';
						filas+='<td class = "text-center">'+$( "#id_tarea option:selected" ).text();+'</td>';
						filas+='<td class = "text-center">'+v1.estado+'</td>';
						filas+='<td class = "text-center">'+v1.aprobada+'</td>';
						filas+='<td class = "text-center">'+v1.ubicacion_tarea+'</td>';
						filas+='<td class = "text-center">'+v1.fecha_inicio+'</td>';
						filas+='<td class = "text-center">'+v1.fecha_fin+'</td>';
						// filas+='<td class = "text-center">'+v1.zona_maquina+'</td>';
						filas+='<td class = "text-center">'+v1.valor_control+'</td>';
						filas+='<td class = "text-center">'+v1.valor_variable_control+'</td>';
						filas+='<td class = "text-center">'+v1.duracion+'</td>';
						filas+='<td class = "text-center">'+v1.id_solicitud_trabajo+'</td>';
						filas+='<td class = "text-center">'+v1.id_orden_trabajo+'</td>';
						var data_empleado = '';
						$.each(v1.empleados, function (emp, tie) {
							data_empleado+='<li>'+emp+'   <b>'+tie+'</b></li>';
						});
						filas+='<td class = "text-center">'+data_empleado+'</td>';
						filas+='</tr>';
					});
				});
				filas+= '</tbody>';
				$('#TablaHistorial').append(filas);
			}
		});
	}
	
	function tareas_cerradas(){
		data = [];
		if(!$('#id_tarea').val()){
			data['success'] = 0;
			data['msg'] = '<label>No hay tarea seleccionada para consultar las ejecuciones realizadas.</label>';
			lanzaRespuesta(titulo_msj, data, false);
			return false;
		}
		
		$('#HistorialTareas  tbody').html('')
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fhistorialtarea'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_tarea_politica': $('#id_tarea').val(), 'id_activo': $('#id_activo').val(), 'estado' : '<?=Yii::$app->params["estado_cierre"]?>'},
			success: function (data) {
				// console.log('data',data);
				$('#HistorialTareas .modal-header h5').html('LISTA TAREAS CERRADAS');	
				$('#HistorialTareas').modal('show');
				var filas = '<tbody>';
				$.each(data, function (i,v) {
					$.each(v, function (i1,v1) {
						// console.log(v1.empleados);
						filas+='<tr>';
						filas+='<td class = "text-center">'+$( "#id_tarea option:selected" ).text();+'</td>';
						filas+='<td class = "text-center">'+v1.estado+'</td>';
						filas+='<td class = "text-center">'+v1.aprobada+'</td>';
						filas+='<td class = "text-center">'+v1.ubicacion_tarea+'</td>';
						filas+='<td class = "text-center">'+v1.fecha_inicio+'</td>';
						filas+='<td class = "text-center">'+v1.fecha_fin+'</td>';
						// filas+='<td class = "text-center">'+v1.zona_maquina+'</td>';
						filas+='<td class = "text-center">'+v1.valor_control+'</td>';
						filas+='<td class = "text-center">'+v1.valor_variable_control+'</td>';
						filas+='<td class = "text-center">'+v1.duracion+'</td>';
						filas+='<td class = "text-center">'+v1.id_solicitud_trabajo+'</td>';
						filas+='<td class = "text-center">'+v1.id_orden_trabajo+'</td>';
						var data_empleado = '';
						$.each(v1.empleados, function (emp, tie) {
							data_empleado+='<li>'+emp+'   <b>'+tie+'</b></li>';
						});
						filas+='<td class = "text-center">'+data_empleado+'</td>';
						filas+='</tr>';
					});
				});
				filas+= '</tbody>';
				$('#TablaHistorial').append(filas);
			}
		});
	}

	function borrarCampos(){
		$("#modo_deteccion").val('').trigger('change');
		$("#id_subproceso").val('').trigger('change');
		$("#id_prioridad").val('').trigger('change');
		$('#id_sintoma').find('option').remove().end();
		$('#id_causa_basica').find('option').remove().end();
		$('#id_zona_maquina').find('option').remove().end();
		
		for(var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {
			$('#id_empleado-'+e).find('option').remove().end();
			$('#id_empleado-'+e).find('optgroup').remove().end();
		}
		
		$("#id_responsable").val('').trigger('change');
		$('#tiempo').val('');
	}

	function validarOtrosEmpleados(id, valor){
		valido = 'S'
		for (var i = 0; i <= <?=Yii::$app->params['empleadosxtarea']?>; i++) {	
			if($("#id_empleado-"+i).val() && $("#id_empleado-"+i).val() == valor && $("#id_empleado-"+i).attr('id') != id){
				valido = 'N';
			}
		}
		return valido;
	}

	function crearOT(idtarea){
		var validacion = 'S';
		
		// Validar que no haya tareas preventivas anteriores que esten pendientes
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvalidarincluirtareapreventiva'?>',
			type: 'post',
			async: false,
			dataType: "json",
			data: {'id_tarea' : idtarea},
			success: function (data) {
				console.log(data.nro_tareas);
				if(data.success == 0 || data.nro_tareas > 0){
					lanzaRespuesta(titulo_msj, data, false);
					validacion = 'N';
				}
			}
		});	
		if(validacion == 'N'){
			return false;
		}

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcreacionsolicitudtrabajorrhh'?>',
			type: 'post',
			dataType: "json",
			data: {'tareas' : idtarea, 'observacion': '', array_empleado: []},
			success: function (data) {
				lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
				if(data.success == 1){
					$('#myModal .modal-footer').html('');
					if('<?=$acceso_valido_solicitudes?>' == 'S'){
						$('#myModal .modal-footer').append('<a class="btn btn-xs btn-primary" href="<?php echo Yii::$app->request->baseUrl?>/index.php?r=humano/listadosolicitudtrabajorrhh&id_solicitud_trabajo='+data.id_solicitud_trabajo+'"> Aprobación OT</a>');
					}

					$('#myModal .modal-footer').append('<button type="button" class="btn btn-xs btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>'); 
				}else{
					alert('Error la crear la orden de trabajo')
				}
			}
		});
	}
</script>