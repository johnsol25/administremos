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

// echo "<pre>";print_r($soportes);die;
// echo "<pre>";print_r($array_mododeteccion);die;
// echo "<pre>permisos : ";print_r($permisos);die;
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
						<th class = "text-center"><label style ="width: 150px !important">Zona máquina</label></th>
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

	.iconoCargando{
		float: right; 
		position: relative;
		right: 20px;
		top: -25px;
		z-index: 1;
	}

	.iconoCargandoTareaAsociada, .iconoCargandoReporteNovedad{
		float: right; 
		position: absolute;
		right: 40px;
		top: 5px;
		z-index: 1;
	}
</style>

<?php ActiveForm::begin(['id' => 'solicitud', 'method' => 'post',]);?>

<!-- Se envia orden de trabajo cuando se crea una tarea desde el modulo de ejecución -->
<?php if($datos['id_orden_trabajo']){?>
	<input type = "hidden" id = "id_orden_trabajo" name = "id_orden_trabajo" value = "<?=$datos['id_orden_trabajo']?>">
<?php }?>

<?php
	if(isset($novedad)){
		echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Listado reporte novedades', [''], ['class' => 'btn btn-default', 'onclick' => 'redireccionar()']);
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
			<?php if(!$data['id_tarea']){ ?>
				<div class="col-md-12 text-right">
					<?php
						// Si es creacion
						if(!$id_activo && !$tarea_parte){
							$activate_taxonomia = 'active focus';
							$activate_complemento = '';
						}else{
							if($tarea_parte || isset($novedad)){
								$activate_taxonomia = 'active focus';
								$activate_complemento = '';
							}else{
								$activate_taxonomia = '';
								$activate_complemento = 'active focus';
							}
						}		
						// echo 'tarea_parte = '.$tarea_parte."<br>";
						// echo 'activate_taxonomia = '.$activate_taxonomia."<br>";
						// echo 'activate_complemento = '.$activate_complemento."<br>";
		
					?>
					<div class="btn-group claseTareas" data-toggle="buttons">
					  <label id="T" class="btn btn-xs btn-success Ttarea <?=$activate_taxonomia?>">
						<input type="radio" name="options"> Tareas Por Taxonomía
					  </label>
					  <label id="C" class="btn btn-xs btn-primary Ttarea <?=$activate_complemento?>">
						<input type="radio" name="options"> Tareas Por Complemento
					  </label>
					</div>
				</div>
			<?php }?>

			<div class="col-md-12 clearfix"><hr/></div>
		
			<div class="col-md-2"><label><b>activo/vehículo</b></label></div>
			<div class="col-md-6">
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
							'placeholder' => 'Seleccione vehículo/activo ...',
							'class' => 'requerido',
							'data-id' => 'Activo/vehículo',
						],
						'pluginOptions' => ['allowClear' => true],
						'pluginEvents' => [
						   "select2:select" => "function() {
							   $('#nodo_elegido').html('');
							   CargaInformacion(this.value);
							}",
							"select2:unselect" => "function() {
								$('#nodo_elegido').html('');
								$('#id_tarea').find('option').remove().end();
								borrarCampos();
								$('#activo_elegido').hide();
								borrarArbol();
							}",
						]
					]);
				?>

				<!--label para mostrar garantia del activo elegido-->
				<div id = "activo_elegido" class="label label-success"></div>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
			</div>
			<?php
				if(!$id_activo && !$datos['id_orden_trabajo']){
					?>
					<div class="col-md-3 col-xs-12">
						<label><button type="button" onclick="MostrarArbol()" class="btn btn-default btn-sm dropdown-toggle" title="Busqueda Por Árbol Activos" style="float: right"><i class="glyphicon glyphicon-search"></i>&nbsp;Busqueda Por Taxonomía Activos</button></label>
					</div>
					<?php
				}
			?>
		</p>

		<div class="col-md-12 clearfix"><br></div>

		<div id="divArbol" class="col-md-5 panel panel-default" style="overflow: auto; max-height: 480px !important; min-height: 480px;">
			<div class="col-md-12 col-xs-12 text-center">
				<div id = "divMsjDblclick" class="alert alert-info" style="padding-bottom: 3px;padding-top: 3px;" role="alert"><span class="glyphicon glyphicon-bell"></span>&nbsp;<label>Dar doble click en la parte del árbol para consultar las tareas</label></div>
			</div>

			<div class="col-md-12 col-xs-12" style="position: inherit; top: -18px;">
				<h5><label>árbol taxonómico Partes</label></h5>

				<p><input type="text" id="arbol_busqueda_activo_q" value="" class="input form-control" placeholder="digite nombre a buscar" style="min-width: 250px;max-width: 400px;"></p>

				<?php
					// Si la tarea fue creada a partir de una tarea. Se borra el árbol
					$activo_aux = '';
					if($tarea_parte || isset($novedad)){
						$activo_aux = $id_activo;
					}
				?>

				<?=\yiidreamteam\jstree\JsTree::widget([
					'containerOptions' => [
						'class' => 'data-tree',
						'id' => 'arbol_busqueda_activo',
						'style' => 'font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important',
					],
					'jsOptions' => [
						'core' => [
							'multiple' => false,
							'data' => [
								'url' => Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftaxonomia_activo&id_activo='.$activo_aux,
								"dataType" => "json", // needed only if you do not supply JSON headers							
							],
							'themes' => [
								// "theme" => "default",
								'dots' => true,
								'icons' => true,
							],
							"check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false	
						],
						 "state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
						"plugins" => ["state", "search", "json_data"],
					],
				]);
				?>
			</div>
		</div>	
		
        <div class="col-md-7 panel panel-default" style="overflow: auto; max-height: 480px !important; min-height: 480px;">
			<h5><label>información tarea</label></h5>
			
            <div class="col-md-3 col-xs-12"><label><b>fecha creación</b></label></div>
            <div class="col-md-4 col-xs-12">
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
						echo "<label class='form-control text-center'>".explode(' ',$data['fecha_creacion'])[0]."</label>";
					}
				?>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
			</div>

			<div class="col-md-12 col-xs-12 clearfix"></div>

			<?php if($data['fecha_requerida']){?>
				<div class="col-md-3 col-xs-12"><label><b>fecha requer.</b></label></div>
				<div class="col-md-4 col-xs-12">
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
							 echo "<label class='form-control text-center'>".explode(' ',$data['fecha_requerida'])[0]."</label>";
						}
					?>
					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
				</div>
			<?php }?>

			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

			<?php if(isset($permisos[68])) {?>
				<div class="col-md-3 col-xs-12"><label><b>Variables proyectadas</b></label></div>
				<div id = "variables_proyectadas" class="col-md-9 col-xs-12"><label class = "form-control"></label></div>
			<?php } ?>

			<div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>nodo elegido</b></label></div>
            <div class="col-md-9 col-xs-12"><label id = "nodo_elegido" class="form-control text-left"></label></div>

			<div class="col-md-12 col-xs-12 clearfix"></div>
			
            <div class="col-md-3 col-xs-12">
				<label>
					<b>tarea</b>
					<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Tareas asociadas al activo<small><li>Si se toman la tareas por taxonomia. Éstas aparecen cuando se elija un nodo en el árbol</li><li>Si se toman la tareas por complemento. Éstas aparecen inmediatamente se haya elegido ésta opción</li></small>"></span>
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
				<label class="form-control label_select_tarea"></label>
				<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
			</div>
			<div class="col-md-12 col-xs-12 text-right">
				<img src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargando hide" alt="Loading..." />
			</div>

			<div class="col-md-3 col-xs-12"></div>
            <div class="col-md-9 col-xs-12">
				<div class="col-md-6 col-xs-12">
					<button type = "button" class = "btn btn-warning btn-xs" onclick = "tareas_pendientes()"><label>Tareas pendientes</label></button>
				</div>
				<div class="col-md-6 col-xs-12 ">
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
					<b>Tarea Asociada</b>
					<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Lista tareas solicitadas abiertas<small><li>Aparecen una vez se haya elegido el activo</li><li>Se listan de la siguiente forma <br><em>id Tarea solicitada ) id_tarea_caracterizada - tarea</em></li></small>"></span>
				</label>
			</div>
            <div class="col-md-9 col-xs-12">
                <?php
					echo Select2::widget([
						'name' => 'id_tarea_asociada',
						'id' => 'id_tarea_asociada',
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione Tarea ...',
							'class' => '',
							'data-id' => 'id_tarea_asociada',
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
				
				<img src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargandoTareaAsociada hide" alt="Loading..." />
            </div>

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12">
				<label>
					<b>Reportes nov</b>
					<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Lista novedades reportadas<small><li>Corresponde al activo seleccionado y su taxonomía.</li><li>Aparecen una vez se haya elegido el activo</li><li>Se listan de la siguiente forma <br><em>Nro novedad ) novedad - fecha reporte - estado reporte</em></li></small>"></span>
				</label>
			</div>
            <div class="col-md-9 col-xs-12">
                <?php
					$requerido = '';
					if(Yii::$app->params['obligatoriedad_novedad_tarea_manto'] == 1){
						$requerido = 'requerido';
						?><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span><?
					}

					echo Select2::widget([
						'name' => 'id_novedad',
						'id' => 'id_novedad',
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione novedad ...',
							'class' => "$requerido",
							'data-id' => 'id_novedad',
						],
						'pluginOptions' => [
							'allowClear' => true,
							// Permitir HTML (no escapar)
							'escapeMarkup' => new \yii\web\JsExpression('function (m) { return m; }'),
							// Plantilla para cada opción en el dropdown
							'templateResult' => new \yii\web\JsExpression('function (item) {
								if (!item.id) { return item.text; } // placeholder o cabeceras

								// Si viene de <option>, Select2 pone los data-* en item.element.dataset
								var d = item.element ? item.element.dataset : {};

								var nro_novedad      = (d.nro_novedad || "").toUpperCase();
								var novedad       = (d.novedad || "").toUpperCase();
								var codigo_activo       = (d.codigo_activo || "").toUpperCase();
								var fecha_reporte   = (d.fecha_reporte || "").toUpperCase();
								var estado_novedad   = (d.estado_novedad || "").toUpperCase();

								var html = `
									<div class="novedad-opcion">
										<div><b>Nro Novedad :</b> ${nro_novedad}</div>
										<div><b>Novedad :</b> ${novedad}</div>
										<div><b>Codigo Activo :</b> ${codigo_activo}</div>
										<div><b>Fecha Reporte :</b> ${fecha_reporte}</div>
										<div><b>Estado Novedad :</b> ${estado_novedad}</div>
									</div>
								`;
								return html;
							}'),
							// Plantilla para el valor ya seleccionado (en el control)
							'templateSelection' => new \yii\web\JsExpression('function (item) {
								if (!item.id) { return item.text; }
								var d = item.element ? item.element.dataset : {};
								// Muestra algo compacto al seleccionar
								var nro_novedad   = (d.nro_novedad || item.text || "").toUpperCase();
								var novedad = (d.novedad || "").toUpperCase();
								var codigo_activo = (d.codigo_activo || "").toUpperCase();
								var fecha_reporte = (d.fecha_reporte || "").toUpperCase();
								var estado_novedad = (d.estado_novedad || "").toUpperCase();
								return `${nro_novedad}) ${novedad} — ${codigo_activo} — ${fecha_reporte} — <span style="color:#337AB7"><b>${estado_novedad}</b></span>`;
							}'),
							// Para mejorar performance con muchas opciones (opcional)
							'width' => '100%',
						],
						'pluginEvents' => [
							"select2:select"   => "function() { }",
							"select2:unselect" => "function() { }",
							"select2:change"   => "function() { }",
						],
					]);

                ?>

				<img src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/icono_cargo_ajax.gif" class="iconoCargandoReporteNovedad hide" alt="Loading..." />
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
    Modal::begin([
        'header'=>'<h4><label>ÁRBOL ACTIVOS</label></h4>',
        'footer'=>'<button id="guardarEstado" name="guardarEstado" onclick ="Busqueda()" class="btn btn-primary">REALIZAR BUSQUEDA</button>',
        'id'=>'ArbolTaxonomico',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		?>
        <div align="left">
            <table>
                <th>DIGITE NOMBRE A BUSCAR</th>
                <td>&nbsp;&nbsp;&nbsp;</td>
                <td>
                    <input type="text" id="arbol_busqueda_q" value="" class="input form-control" style="width: 250px">
                </td>
            </table>
        </div><br>

		<?php
			echo \yiidreamteam\jstree\JsTree::widget([
				'containerOptions' => [
					'class' => 'data-tree',
					'id' => 'arbol_busqueda',
				],
				'jsOptions' => [
					'core' => [
						'multiple' => false,
						'data' => [
							'url' => Yii::$app->request->baseUrl.'/index.php?r=gestiontareas%2Farbolactivos',
							"dataType" => "json" // needed only if you do not supply JSON headers
						],
						'themes' => [
							// "theme" => "default",
							'dots' => true,
							'icons' => true,
						],
						"check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
						// "check_callback" => function ($operation, $node, $parent, $position, $more) {
						//     
						// },
					],
					"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
					"plugins" => ["state", "search"],
				]
			]);
    Modal::end();

	use app\controllers\FuncionesController; 
	$objetos = new FuncionesController();
	$permiso_crear_solicitud = $objetos->ValidarAccesoDirecto('formato', '2');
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
    $(document).ready(function(){
		if($('#modo_deteccion').find('option').length == 2){
			$('#modo_deteccion').val($('#modo_deteccion option:eq(1)').val()).trigger('change');
		}

		if($('#id_subproceso').find('option').length == 2){
			$('#id_subproceso').val($('#id_subproceso option:eq(1)').val()).trigger('change');
		}

		if($('#id_prioridad').find('option').length == 2){
			$('#id_prioridad').val($('#id_prioridad option:eq(1)').val()).trigger('change');
		}

		if($('#id_sintoma').find('option').length == 2){
			$('#id_sintoma').val($('#id_sintoma option:eq(1)').val()).trigger('change');
		}

		if($('#id_causa_basica').find('option').length == 2){
			$('#id_causa_basica').val($('#id_causa_basica option:eq(1)').val()).trigger('change');
		}

		if($('#id_zona_maquina').find('option').length == 2){
			$('#id_zona_maquina').val($('#id_zona_maquina option:eq(1)').val()).trigger('change');
		}

		if($('#id_responsable').find('option').length == 2){
			$('#id_responsable').val($('#id_responsable option:eq(1)').val()).trigger('change');
		}

		if('<?=$id_activo?>' != ''){
			Variablesproyectadas('<?=$id_activo?>');
			CargarTareasSolicitadas('<?=$id_activo?>');
			CargarNovedadesReportadas('<?=$id_activo?>');
		}

		$('.Ttarea').click(function() {		
			// Eliminar seleccion tareas a buscar
			$('.claseTareas label').each(function() {
				$(this).removeClass('active');
			});

			$('#nodo_elegido').html('');
			$('#id_tarea').find('option').remove().end();
			$(this).addClass('active');
			if(this.id == 'C'){
				borrarArbol();
				borrarCampos();
				
				$.each(lista_sintoma, function (i,v) {
					$("#id_sintoma").append(new Option(v, i));
				});
	
				$.each(lista_causa, function (i,v) {
					$("#id_causa_basica").append(new Option(v, i));
				});

				$.each(lista_zona, function (i,v) {
					$("#id_zona_maquina").append(new Option(v, i));
				});
				
				$("#modo_deteccion").val('').trigger('change');
				$("#id_prioridad").val('').trigger('change');
				$("#id_sintoma").val('').trigger('change');
				$("#id_causa_basica").val('').trigger('change');
				$("#id_zona_maquina").val('').trigger('change');
				$("#id_responsable").val('').trigger('change');
				$("#tiempo").val('');
				$("#observacion").val('');
			}

			cargarTareas($("#id_activo").val());
		});

        // Busqueda en el arbol de activos.
        var to = false;
        $('#arbol_busqueda_q').keyup(function () {
            if(to) { clearTimeout(to); }
            to = setTimeout(function () {
                var v = $('#arbol_busqueda_q').val();
                $('#arbol_busqueda').jstree(true).search(v);
            }, 250);
        });
		$('#arbol_busqueda').bind('select_node.jstree', function (e, data) {		
			id_select_activo = data.node.original.id_activo;
		});
		
        // Busqueda en el arbol para encontrar las tareas.
        var to = false;
        $('#arbol_busqueda_activo_q').keyup(function () {
            if(to) { clearTimeout(to); }
            to = setTimeout(function () {
                var v = $('#arbol_busqueda_activo_q').val();
                $('#arbol_busqueda_activo').jstree(true).search(v);
            }, 250);
        });

		data = [];
         // $('#arbol_busqueda_activo').bind('select_node.jstree', function (e, data) {
		 $('#arbol_busqueda_activo').on('dblclick.jstree', '.jstree-anchor', function(e) {
			// Se realiza busqueda de tareas si no es edicion
			if(!id_tarea){
				$('.iconoCargando').removeClass('hide');

				// $('#loading').removeClass('hide');
				// id_select = data.selected;
				// text_select = data.node.text;
				var array = [];
				array[0] = e.currentTarget.attributes.id.value.replace('_anchor','');
				id_select = array;
				text_select = e.currentTarget.innerText;

				// Se da click en el arbol cuando no hay selección.
				if(id_select == 'j1_1'){
					data['success'] = 0;
					data['msg'] = '<label>No hay selección en el árbol</label>';
					lanzaRespuesta(titulo_msj, data);
					// $('#loading').addClass('hide');
				}

				setTimeout(function () {
					// lista de tareas asociadas al nodo elegido en el arbol taxonómico
					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftareasxtaxonomia'?>',
						type: 'post',
						async: false, 
						dataType: "json",
						data: {'id_estructura_arbol': id_select, 'id_activo' : $('#id_activo').val()},
						success: function (resp) {
							$('#id_tarea').find('option').remove().end();
							borrarCampos();
							if(resp.success == 0){
								$('#nodo_elegido').html(text_select+' <div class="label label-danger label_sin_tareas"><span class="glyphicon glyphicon-warning-sign"></span> '+resp.msg+'</div>');
								resp.msg = resp.msg+' <label>para '+text_select+'</label>';
								lanzaRespuesta(titulo_msj, resp);
							}else{
								$('#nodo_elegido').html(text_select);
								$('#id_sintoma').find('option').remove().end();
								$('#id_causa_basica').find('option').remove().end();
								$('#id_zona_maquina').find('option').remove().end();
								$('#tiempo').val('');

								for (var e = 0; e <= <?=Yii::$app->params['empleadosxtarea']?>; e++) {
									$('#id_empleado-'+e).find('option').remove().end();
								}

								cargarTareasNodo(resp.msg);
								// $.each(resp.msg, function( index, value ) {
									// data_tareas[index] = value;
									// $("#id_tarea").append(new Option(value.nombre, index));
								// });
								// // $("#id_tarea").val('').trigger('change');
								// $("#id_tarea").val(null).trigger('change.select2');
								// // $('#id_tarea').select2('refresh');
							}
							// $('#loading').addClass('hide');
							$('.iconoCargando').addClass('hide');
						}
					});
				}, 1);
			}
		});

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

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcreaciontarea'?>',
                type: 'post',
                dataType: "json",
                data: $( "#solicitud" ).serialize(),
                success: function (data) {
					$('#loading').addClass('hide');
                    lanzaRespuesta(titulo_msj, data);
                    if(data.success == 1){
						$('#myModal .modal-footer').html('');
						if('<?=$permiso_crear_solicitud?>' == 'S' && $("#id_orden_trabajo").length == 0){
							$('#myModal .modal-footer').append('<button type="button" class="btn btn-xs btn-primary" onclick="crearOT('+data.id_tarea+')">Crear Orden trabajo</button>');
						}

                        if(id_tarea){
							if(data.accion == 'crear'){
								$('#myModal .modal-footer').append('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');
							}else{
								$('#myModal .modal-footer').append('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="listadotareas()">Aceptar</button>'); 
							} 
					    }else{
							if('<?=$novedad?>'){
								$('#myModal .modal-footer').append('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="redireccionar()">Aceptar</button>'); 
							}else{
								$('#myModal .modal-footer').append('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>'); 
								$('#formato').remove();
							}
                        }
                    }
                    $btn.button('reset');
                }
            });
        });
	});

	function CargaInformacion(valor){
		if('<?=isset($data['id_tarea'])?$data['id_tarea']:''?>' == ''){
			borrarCampos();
			cargarTareas(valor);
		}else{
			buscarTareasTaxonomiaActivo(valor);
		}

		BuscarGarantia();
		Variablesproyectadas(valor);
		CargarTareasSolicitadas(valor);
		CargarNovedadesReportadas(valor);
	}

	function buscarTareasTaxonomiaActivo(id_activo){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftareastaxonomiaactivo'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_activo': id_activo},
			success: function (data) {
				// console.log('data',data);
				var validar_tarea = 'N';
				$.each(data.msg, function( id_opcion, nom_opcion ){
					// console.log(nom_opcion.id_tarea_teorica);
					if(nom_opcion.id_tarea_teorica == '<?=$id_tarea_teorica?>'){
						validar_tarea = 'S';
					}
				});

				if(validar_tarea == 'N'){
					data['success'] = 0;
					data['msg'] = '<label>La tarea editada no aplica al activo seleccionado.</label>';
					lanzaRespuesta(titulo_msj, data, false);
					return false;
				}
			}
		});
	}

	function cargarTareasNodo(data){
		var cadena = '';
		cadena+='<select id="id_tarea" name="id_tarea" class="requerido form-control select2-hidden-accessible" style="width:100% !important" >';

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

	function cargarTareas(id_activo){
		$('#loading').removeClass('hide');
		$('.claseTareas label').each(function() {
			if($(this).hasClass("active")){
				if($(this).attr('id') == 'T'){
					var oTree = $('#arbol_busqueda_activo').jstree(true);
					oTree.settings.core.data = {
						'url' : '<?=Yii::$app->request->baseUrl?>'+'/index.php?r=vehiculo%2Ftaxonomia_activo',
						'dataType' : 'json',
						'data' : function (node) {
							return { id_activo: id_activo };
						}
					};
					oTree.refresh();
					$('#loading').addClass('hide');
				}else{
					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftareascomplemento'?>',
						type: 'post',
						async: false,
						dataType: "json",
						// data: {'arbol': id_select},
						success: function (resp) {
							// $.each(resp, function(index, value ) {
								// data_tareas[index] = value;
								// $("#id_tarea").append(new Option(value.nombre, index));
							// });
							// $("#id_tarea").val('').trigger('change');
							cargarTareasNodo(resp)
							$('#loading').addClass('hide');
						}
					});
				}
			}
		});
	}

	function borrarArbol(){
		var oTree = $('#arbol_busqueda_activo').jstree(true);
		oTree.settings.core.data = {
			'url' : '<?=Yii::$app->request->baseUrl?>'+'/index.php?r=vehiculo%2Ftaxonomia_activo',
			'dataType' : 'json',
			'data' : function (node) {
				return {};
			}
		};
		oTree.refresh();
	}

    function MostrarArbol(){
		id_select_activo = '';
        $('#ArbolTaxonomico').modal('show');
        $('#ArbolTaxonomico .modal-body').css('overflow-y', 'auto'); 
        $('#ArbolTaxonomico .modal-body').css('max-height', $(window).height() * 0.7);
        $('#ArbolTaxonomico .modal-body').css('min-height', $(window).height() * 0.7);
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

	function Variablesproyectadas(id_activo){// alert(id_activo)
		$('#activo_elegido').hide();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
			type: 'post',
			dataType: "json",
			async: true,
			data: {'id_activo': id_activo},
			success: function (data) {
				// console.log(data); 
				var cad_variable = '<label class = "form-control" style="overflow-x:auto">';
				$.each(data, function( index, data ) {
					cad_variable+='<table style="width: max-content;"><tr>';
					$.each(data, function( index, value ) {
						// console.log(value);
						if(value.nombre_variable != undefined){
							cad_variable+='<td style="border-right: 1px solid black;padding-left: 5px;padding-right: 5px;">';							
							// cad_variable+='<li><label>Valor Max: '+value.nombre_variable+'    <em>'+(parseInt(value.ValorMax).toLocaleString("en-US"))+'</em></label></li>';
							cad_variable+='Variable Control:<em style="color: blue"> '+value.nombre_variable+'</em><br/>';
							cad_variable+='Valor Max:<em style="color: blue">'+(parseInt(value.ValorMax).toLocaleString("en-US"))+'</em><br/>';
							cad_variable+='Valor últ. ac. var. hist:<em style="color: blue">'+(parseInt(value.ValorActu).toLocaleString("en-US"))+'</em><br/>';
							cad_variable+='Valor Proyectada a hoy::<em style="color: blue">'+(parseInt(value.ValorProy).toLocaleString("en-US"))+'</em><br/>';
							cad_variable+='</td>';						
						}
					});
					cad_variable+='</tr></table>';
				});
				cad_variable+= '</label>';
				$('#variables_proyectadas').html(cad_variable);
				$('#loading').addClass('hide');
			}
		});
	}

	function CargarTareasSolicitadas(id_activo){
		$('.iconoCargandoTareaAsociada').removeClass('hide');		

		$('#activo_elegido').hide();
		$('#id_tarea_asociada').find('option').remove().end();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Flistadotareassolicitadas'?>',
			type: 'post',
			dataType: "json",
			async: true,
			data: {'id_activo': id_activo},
			success: function (data) {
				// console.log('data ',data);

				// Ordenar descendentemente
				let keysDesc = Object.keys(data)
					.map(Number)           // asegurar numérico
					.sort((a, b) => b - a); // DESC

				if('<?=(isset($id_tarea_asociada))?$id_tarea_asociada:"-1"?>' != '-1'){
					// $.each(data, function (i,v) {
						// // if('<?=$id_tarea_asociada?>' == v.id_tarea_asociada){
							// $("#id_tarea_asociada").append(new Option(i+') '+v, i));
						// // }
					// });

					$.each(keysDesc, function (_, key) {
						$("#id_tarea_asociada")
							.append(new Option(key + ') ' + data[key], key));
					});
					
					$("#id_tarea_asociada").val('<?=$id_tarea_asociada?>').trigger('change');
				}else{
					// $.each(data, function (i,v) {
						// $("#id_tarea_asociada").append(new Option(i+') '+v, i));
					// });

					$.each(keysDesc, function (_, key) {
						$("#id_tarea_asociada")
							.append(new Option(key + ') ' + data[key], key));
					});

					$('#id_tarea_asociada').val(null).trigger('change');
				}
				$('.iconoCargandoTareaAsociada').addClass('hide');
			}
		});
	}

	function CargarNovedadesReportadas(id_activo){
		$('.iconoCargandoReporteNovedad').removeClass('hide');

		$('#activo_elegido').hide();
		var $sel = $('#id_novedad');
		$sel.find('option').remove().end();

		$.ajax({
			url: '<?= Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Flistadoreportesnovedades' ?>',
			type: 'post',
			dataType: "json",
			async: true,
			data: { 'id_activo': id_activo },
			success: function (data) {
				// Placeholder (opcional)
				$sel.append(new Option('', '', false, false));

				if ('<?= (isset($id_alistamiento)) ? $id_alistamiento : "-1" ?>' != '-1') {
					$.each(data, function (i, v) {
						var opt = new Option(
							// texto fallback si no carga template
							v.id_alistamiento + ') ' + v.novedad + ' - ' + v.codigo_activo + ' - ' + v.fecha_reporte + ' - ' + v.estado_novedad,
							v.id_alistamiento,
							false,
							false
						);

						// Atributos de datos para la plantilla
						$(opt).attr({
							'data-nro_novedad': v.novedad,
							'data-novedad': v.novedad,
							'data-codigo_activo': v.codigo_activo,
							'data-fecha_reporte': v.fecha_reporte,
							'data-estado_novedad': v.estado_novedad,
						});

						$sel.append(opt);
					});

					$sel.val('<?= $id_alistamiento ?>').trigger('change');
				} else {
					$.each(data, function (i, v) {
						var opt = new Option(
							v.id_alistamiento + ') ' + v.novedad + ' - ' + v.codigo_activo + ' - ' + v.fecha_reporte + ' - ' + v.estado_novedad,
							v.id_alistamiento,
							false,
							false
						);

						$(opt).attr({
							'data-nro_novedad': v.id_alistamiento,
							'data-novedad': v.novedad,
							'data-codigo_activo': v.codigo_activo,
							'data-fecha_reporte': v.fecha_reporte,
							'data-estado_novedad': v.estado_novedad,
						});

						$sel.append(opt);
					});

					$sel.val(null).trigger('change');
				}

				$('.iconoCargandoReporteNovedad').addClass('hide');
			}
		});
	}

    function Busqueda(){
		$('#ArbolTaxonomico').modal('hide');
		$("#id_activo").val(id_select_activo).trigger('change');

	   $('#nodo_elegido').html('');
	   $('#id_tarea').find('option').remove().end();
	   borrarCampos();
	   BuscarGarantia();

		var oTree = $('#arbol_busqueda_activo').jstree(true);
		var id_activo = id_select_activo;
		oTree.settings.core.data = {
			'url' : '<?=Yii::$app->request->baseUrl?>/index.php?r=vehiculo%2Ftaxonomia_activo',
			'dataType' : 'json',
			'data' : function (node) {
				return { id_activo: id_activo };
			}
		};
		oTree.refresh();
    }	

	function listadotareas(){
		window.location.replace("index.php?r=vehiculo%2Flistareas");
	}

	function redireccionar(){
		window.location.replace("index.php?r=vehiculo/repnovedades");
	}

	function completarTarea(valor){
		borrarCampos();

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
						filas+='<td class = "text-center">'+v1.zona_maquina+'</td>';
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
						filas+='<td class = "text-center">'+v1.zona_maquina+'</td>';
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
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcreacionsolicitudtrabajo'?>',
			type: 'post',
			dataType: "json",
			data: {'tareas' : idtarea, 'observacion': '', array_empleado: []},
			success: function (data) {
				lanzaRespuesta('<label>'+titulo_msj+'</label>', data);
				if(data.success == 1){
					$('#myModal .modal-footer').html('');
					if('<?=$acceso_valido_solicitudes?>' == 'S'){
						$('#myModal .modal-footer').append('<a class="btn btn-xs btn-primary" href="<?php echo Yii::$app->request->baseUrl?>/index.php?r=vehiculo/listadosolicitudtrabajo&id_solicitud_trabajo='+data.id_solicitud_trabajo+'"> Aprobación OT</a>');
					}

					if('<?=$novedad?>'){
						$('#myModal .modal-footer').append('<button type="button" class="btn bts-xs btn-default" data-dismiss="modal" onclick="redireccionar()">Aceptar</button>'); 
					}else{
						$('#myModal .modal-footer').append('<button type="button" class="btn btn-xs btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>'); 
					}

				}else{
					alert('Error la crear la orden de trabajo')
				}
			}
		});
	}
</script>