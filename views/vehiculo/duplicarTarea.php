<?php
    use yii\helpers\Url;
    use yii\helpers\Html;
    use yii\widgets\ActiveForm;
    use yii\bootstrap\Button;
    use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
    use yii\widgets\MaskedInput;
	use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
    use yii\bootstrap\Modal;
	use kartik\grid\GridView;


    if(isset($datos) && !empty($datos)){
        $data = ($datos);
		// echo "<pre>";print_r($data);die;
    }

    if(isset($data['tiempo_ejecucion'])){
        $tiempo=$data['tiempo_ejecucion'];
    }else{
        $tiempo = '';
    }
	
	
	if(isset($data['id_activo'])){
		$id_activo = $data['id_activo'];
	}

Yii::$app->params['id_activo'] = $vehiculos_empresa->id_activo;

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
?>

<style type="text/css">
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

<div class="panel panel-default">
	<div class="panel-heading"><label>FORMULARIO DUPLICAR TAREA</label></h4></div>
    <div class="panel-body">
		<p>
			<div class="col-md-2"><label><b>activo/vehículo</b></label></div>
			<div class="col-md-6">
				<?= Html::label($vehiculos_empresa->nombre.' - '.$vehiculos_empresa->codigo, '', ['class' => 'form-control']) ?>
				<div id = "activo_elegido" class="label label-success"></div>
			</div>
		</p>
		
		<div class="col-md-12 col-xs-12 clearfix"><br/></div>

		<div class="col-md-6 panel panel-default" style="overflow: auto; max-height: 480px !important; min-height: 480px;">
            <h5><label>Lista activos</label></h5>
			<?php
				\yii\widgets\Pjax::begin(['id' => 'table_activo', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
				echo GridView::widget([
					'dataProvider' => $dataProviderActivo,
					'filterModel' => $searchModelActivo,
					'filterUrl' => ['formularioduplicartarea', 'params' => [
							'activo' => $vehiculos_empresa->id_activo,
						]
					],
					'options' => ['id'=> 'tabla_activos', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
					'pjax' => true,
					'columns' => [
						[
							'attribute' => 'codigo',
							'contentOptions'=>[ 'style'=>'width: 1%;'],
						],
						'nombre',
						[
							'class' => '\kartik\grid\CheckboxColumn',
							'options' => ['class'=> '' , 'style' =>''],
							'checkboxOptions'=>function ($model, $key, $index){
								if($model['id_activo'] == Yii::$app->params['id_activo']){
									return [
										'onclick' => '',
										'class' => 'hide',
										'data-toggle'=>'tooltip',
										'data-placement'=>'bottom',
										'data-html'=>'true',
										'title' => '<label>MARCAR ACTIVO</label>',
									];
								}else{
									return [
										'id'=>"chk_".$model['id_activo'], 
										'data-label'=> $model['nombre'],
										'onclick' => 'FmarcarActivo(this)',
										'data-toggle'=>'tooltip',
										'data-placement'=>'bottom',
										'data-html'=>'true',
										'title' => '<label>MARCAR ACTIVO</label>',
									];
								}
							},
						],
					],
				]);
				\yii\widgets\Pjax::end();
			?>
		</div>


	<?php ActiveForm::begin(['id' => 'solicitud', 'method' => 'post',]);?>
		<input type = "hidden" id = "proceso" name = "proceso" value = "<?=$proceso?>">	
		<input type="hidden" name="id_alistamiento" value="<?=(isset($id_alistamiento))?$id_alistamiento:''?>">
		<input type="hidden" id="activos_seleccionados" name="activos_seleccionados" value="">

        <div class="col-md-6 panel panel-default" style="overflow: auto; max-height: 480px !important; min-height: 480px;">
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
						 echo "<label class='form-control text-center'>".date('Y-m-d')."</label>";
					}
				?>
			</div>

			<div class="col-md-12 col-xs-12 clearfix"></div>

			<?php if($data['fecha_requerida']){?>
				<div class="col-md-3 col-xs-12"><label><b>fecha requer.</b></label></div>
				<div class="col-md-5 col-xs-12">
					<?php
						echo DatePicker::widget([
							'name' => 'fecha_requerida',
							'id' => 'fecha_requerida',
							// 'type' => DatePicker::TYPE_INPUT,
							'value' => explode(' ',$data['fecha_requerida'])[0],
							'options' => ['placeholder' => 'Seleccione', 'style' => 'width:100px', 'class' => 'form-control requerido',],
							'language' => 'es',
							'readonly' => true,
							'pluginOptions' => [
								'format' => 'yyyy-mm-dd',
								'autoclose' => true,
								'todayHighlight' => true,
								'autoWidget' => true,
								// 'startDate' => "0d",
								'startDate' => "now",
							],
							'pluginEvents' => [
							   "changeDate" => "function(e) {
								}"
							]
						]);
					?>
				</div>
			<?php }?>

			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

			<div class="col-md-3 col-xs-12"><label><b>Variables proyectadas</b></label></div>
            <div id = "variables_proyectadas" class="col-md-9 col-xs-12"><label class = "form-control"></label></div>

			<div class="col-md-12 col-xs-12 clearfix"></div>
			
            <div class="col-md-3 col-xs-12"><label><b>tarea</b></label></div>
            <div id = "divtarea" class="col-md-9 col-xs-12">
                <?php
					echo "<label class='form-control'>".$data['complemento']."</label>";
					echo '<input type="hidden" id="id_edicion" name="id_edicion" value="'.$data['id_tarea'].'">';
					echo '<input type = "hidden" id = "id_tarea" name = "id_tarea" value = "'.$datos['id_tarea'].'">';
                ?>
			</div>

			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			
			<div class="col-md-3 col-xs-12"><label><b>Politica mantenimiento</b></label></div>  
            <div id= "politica_mantenimiento" class="col-md-9 col-xs-12"><label class="form-control"><?=$data['politica']?></label></div>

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
							'data-id' => 'modo_deteccion',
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
										if(validarOtrosEmpleados(this.id, this.value) == 'N'){
											$(this).val('').trigger('change');
											data.msg = '<label>La persona que desea asignar como empleado ".($e+1)." ya esta asignado</label>';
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
            </div>

            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
            <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

            <div class="col-md-3 col-xs-12"><label><b>Observaciones</b></label></div>
            <div class="col-md-9 col-xs-12">
                <textarea id = "observacion" name = "observacion" class="form-control"><?=(isset($data['observacion']))?$data['observacion']:''?></textarea>  
            </div>
			<div class="col-md-12 col-xs-12 clearfix"><br></div>
		</div>	

		<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
		<div class="col-md-12 col-xs-12 alert alert-info">
			<h4><span class="label label-primary" style="display: block;position: relative;top: -13px;">RESUMEN SELECCIÓN</span></h4>
			<div id = "selecciones" style="position: relative; top: -15px;">
				<div class="col-md-12 col-xs-12 clearfix">
					<label id="labelTaxonomia" style="color:#000">ACTIVOS</label>
					<div class="col-md-12 col-xs-12 clearfix"></div>
					<ul class="list-group-activo" style="font-size:0.8em"></ul> 
				</div>
			</div>
			<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
			<div class="col-md-12 col-xs-12 text-right">
				<button type="button" class="btn btn-danger" onclick="borrar()">Eliminar Selecciones</button>
			</div>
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
<?php ActiveForm::end();?>
</div>
</div>

<div class="text-right">
    <button type="button" id="BtCrear" class="btn btn-primary">Guardar</button>
</div><br>

<script type="text/javascript">
	var titulo_msj = '<label>CREACIÓN DE TAREAS</label>';
	var id_tarea = <?php echo (isset($data['id_tarea'])?$data['id_tarea']:'null')?>;
	var lista_sintoma = <?php echo json_encode($array_sintoma); ?>;
	var lista_causa = <?php echo json_encode($array_causabasica); ?>;
	var lista_zona = <?php echo json_encode($array_zonamaquina); ?>;
	var lista_empleados = <?php echo json_encode($array_empleados); ?>;
	var data_tareas = [];
	var id_select_activo = '';
    $(document).ready(function(){

		if('<?=$id_activo?>' != ''){
			Variablesproyectadas('<?=$id_activo?>')
		}

        $('#BtCrear').click(function () {
            var $btn = $(this).button('loading');
			$('#loading').removeClass('hide');

            var validacion = 'S';data = [];
            $("form input:text, textarea, select").each(function(e){
                if($(this).hasClass("requerido") && !$(this).val()){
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
					data.msg = '<label>La persona que desea asignar como empleado '+(e+1)+' ya esta asignado</label>';
                    lanzaRespuesta(titulo_msj, data);
					$btn.button('reset');
					$('#loading').addClass('hide');
					return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				}
			}

            if(!$('#selecciones ul.list-group-activo li').html() /*&& array_guardados.length == 0*/){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar activos para asignar la tarea</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }

            array_activos = [];
            $("#selecciones ul.list-group-activo div").each(function (index) {
                array_activos[array_activos.length] = this.id.replace('Selec-chk_','');
            });

			// console.log(JSON.stringify(array_activos));
			$('#activos_seleccionados').val(array_activos);

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fduplicartarea'?>',
                type: 'post',
                dataType: "json",
                data: $( "#solicitud" ).serialize(),
                success: function (data) {
					$('#loading').addClass('hide');
                    lanzaRespuesta(titulo_msj, data);
                    if(data.success == 1){
                        if(id_tarea){
							$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="redireccionar()">Aceptar</button>');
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
				var cad_variable = '<label class = "form-control">';
				$.each(data, function( index, data ) {
					$.each(data, function( index, value ) {
						// console.log(value.nombre_variable);
						// console.log(value.ValorMax);
						if(value.nombre_variable != undefined)
							cad_variable+='<li>'+value.nombre_variable+':    '+value.ValorMax+'</li>';
					});
				});
				cad_variable+= '</label>';
				$('#variables_proyectadas').html(cad_variable);
				$('#loading').addClass('hide');
			}
		});
	}

	function listadotareas(){
		window.location.replace("index.php?r=vehiculo%2Flistareas");
	}


	function borrarCampos(){
		$("#modo_deteccion").val('').trigger('change');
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

	function redireccionar(){
		window.location.replace("index.php?r=vehiculo/listareas");
	}

    $(document).on('ready pjax:end', function(event) {
        // Se marcan opciones al realizar eventos sobre la tabla activos
        $("div#tabla_activos-container input[name='selection_all']").attr('onclick', 'FTodosActivos()');
        $("#selecciones ul.list-group-activo div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#"+id).prop('checked', true);
            $('#tabla_activos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });
    })

    $(document).on('pjax:send', function() {
        $('#loading').removeClass('hide');
    })

    $(document).on('pjax:complete', function() {
        $('#loading').addClass('hide');
    })

    function FTodosActivos(){
        if($("div#tabla_activos-container input[name='selection_all']").prop('checked')) {
            $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-activo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-4 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'"+id+"'"+', 1)"></span> <label>'+label+'</label></li></div>');
                }
            });
        }else {
            borrarActivo(this, 2);
        }
    }

    function FmarcarActivo(obj) {		
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-activo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-4 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'"+id+"'"+', 1)"></span> <label>'+label+'</label></li></div>');
            // marcarTareas(id);
        }else {
            borrarActivo(id, 1);
        }
    }

    var id_borrar = '';
    function borrarActivo(obj, valor){
        if(!$('#selecciones ul.list-group-activo').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar éste activo</label>', 'eliminarActivo(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar éste activo</label>', 'eliminarActivo(2)');
            $(obj).prop('checked', true);
            $("#BtnCerrar").attr('onclick', 'marcarTodas(1)');
        }
    }

    function eliminarActivo(valor){
		// Descargar desde checkbox unitario
        if(valor == 1){
            $('#tabla_activos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id_borrar).val()){
                    $(this).removeClass('danger');
                }
            });

            $('#'+id_borrar).prop('checked', false);
            $('#Selec-'+id_borrar).remove();

            id_borrar = '';
            $('#myModal').modal('hide');
        }
		// Descargar desde checkbox all
        if(valor == 2){
            $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_activos-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_activos-container input[name=selection_all]").prop('checked', false);
    }

    function borrar(){
        if(!$('#selecciones ul').html())return false;
        lanzaConfirmacion('<label>Quitar selección</label>','<label>Realmente desea eliminar todas la selecciones</label>', 'eliminar()');
    }
	
    function eliminar(){
        $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
            var id = $(this).attr('id');		
			$(this).prop('checked', false);
			$('#Selec-'+id).remove();
        });

        $('#tabla_activos-container table tbody tr').removeClass('danger');
		$(".list-group-activo").html('');

        $('#myModal').modal('hide');
    }



</script>