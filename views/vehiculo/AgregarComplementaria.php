<?php
	use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;
// echo $proceso;die;
// echo $idtarea;die;
// echo "<pre>permisos ";print_r($permisos);
// echo "<pre>array_complementaria ";print_r($array_complementaria);
// echo "<pre>array_data_reporte_novedades ";print_r($array_data_reporte_novedades);
// echo "<pre>array_data_tarea ";print_r($array_data_tarea[$idtarea]['id_estado']);
?>
<style type="text/css">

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
        'header'=>'<h4>VER DOCUMENTO</h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo_complementaria',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor_complementaria" name="visor_complementaria" style="height: 100%; width: 100%">
            <embed id="visor_pdf_complementaria" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();
?>
<?php ActiveForm::begin(['id' => 'Frcomplementaria', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 col-xs-12 clearfix"><br/></div>

	<div class = "col-md-2 col-xs-12">
		<label>Tipo Seguridad Componente</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?= Html::label($array_data_tarea[$idtarea]['tiposeguridadcomponente'], '', ['id' => 'complementaria_tiposeguridadcomponente', 'class' => 'form-control']) ?>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Estado</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?= Html::label($array_data_tarea[$idtarea]['estado'], '', ['id' => 'complementaria_estado', 'class' => 'form-control']) ?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Politica Mantenimiento</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?= Html::label($array_complementaria['politica_manto'], '', ['id' => 'complementaria_politica_manto', 'class' => 'form-control']) ?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Tiempo desplazamiento</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<?php
		if($proceso == 'cierre'){
			echo MaskedInput::widget([
				'id' => 'tiempo_desplazamiento',
				'name' => 'tiempo_desplazamiento',
				'mask' => '99:99',
				'options' => ['data-id' => 'Tiempo', 'class' => 'form-control requeridoComplementaria text-center'],
				'clientOptions' => [
					'placeholder' => 'hh:mm',
					'clearMaskOnLostFocus' => false
				],
			]);
		}else{
			echo Html::label($array_complementaria['tiempo_desplazamiento'], '', ['id' => 'complementaria_tiempo_desplazamiento', 'class' => 'form-control text-center']);
		}
		?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Tiempo paro</label>
	</div>
	<div class = "col-md-2 col-xs-12">
		<?php
		if($proceso == 'cierre'){
			echo MaskedInput::widget([
				'id' => 'tiempo_paro',
				'name' => 'tiempo_paro',
				'mask' => '99:99',
				'options' => ['data-id' => 'Tiempo', 'class' => 'form-control requeridoComplementaria text-center'],
				'clientOptions' => [
					'placeholder' => 'hh:mm',
					'clearMaskOnLostFocus' => false
				],
			]);
			echo '<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>';
			echo '<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>';
		}else{
			echo Html::label($array_complementaria['tiempo_paro'], '', ['id' => 'complementaria_tiempo_paro', 'class' => 'form-control text-center']);
		}
		?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Tipo política</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?= Html::label($array_complementaria['tipo_politica'], '', ['id' => 'complementaria_tipo_politica', 'class' => 'form-control']) ?>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Prioridad</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?= Html::label(explode('=>',$array_data_tarea[$idtarea]['prioridad'])[1], '', ['id' => 'complementaria_prioridad', 'class' => 'form-control']) ?>
	</div>		

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Agrupación tarea</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?= Html::label($array_complementaria['agrupacion_tarea'], '', ['id' => 'complementaria_agrupacion_tarea', 'class' => 'form-control']) ?>
	</div>
	
	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Sintomas</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?= Html::label(explode('=>', $array_data_tarea[$idtarea]["sintoma"])[1], '', ['id' => 'complementaria_sintoma', 'class' => 'form-control']) ?>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Frecuencia</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?= Html::label($array_complementaria['frecuencia'], '', ['id' => 'complementaria_frecuencia', 'class' => 'form-control']) ?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>

	<div class = "col-md-2 col-xs-12">
		<label>Causa inmediata</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?php
			if($proceso == 'ejecucion0'){
				echo "<label id = 'complementaria_id_causa_inmediata' class = 'form-control'>".explode('=>', $array_data_tarea[$idtarea]["causa_inmediata"])[1]."</label>";
			}else{
				if($proceso == 'cierre'){
					echo '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
					$requerido = 'requeridoComplementaria';
				}
				echo Select2::widget([
					'id' => 'id_causa_inmediata',
					'name' => 'id_causa_inmediata',
					'data' => $array_complementaria['caus_inme'],
					'value' => explode('=>',$array_data_tarea[$idtarea]["causa_inmediata"])[0],
					'language' => 'es',
					'size' => Select2::SMALL,
					'options' => [
						'placeholder' => 'Seleccione ...',
						'data-id' => 'id_causa_inmediata',
						'style' => 'width: 100%',
						'class' => $requerido,
					],
					'pluginOptions' => ['allowClear' => true],
					'pluginEvents' => [
						"select2:select" => "function() {
						}",
						"select2:unselect" => "function() {
						}",
						"select2:opening" => "function() {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion').removeAttr('tabindex', '-1');
							$('#cambioPosicion:last').css('zIndex', 1049);
							$('#myModal:last').css('zIndex', 1051);
						}",
						"select2:close" => "function() {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion').removeAttr('tabindex', '-1');
						}",
					]
				]);
			}
		?>
	</div>	
	
	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Causa básica</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?php
			if($proceso == 'ejecucion0'){
				echo "<label id = 'complementaria_id_causa_basica' class = 'form-control'>".explode('=>', $array_data_tarea[$idtarea]["causa_basica"])[1]."</label>";
			}else{
				echo '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				echo Select2::widget([
					'id' => 'id_causa_basica',
					'name' => 'id_causa_basica',
					'data' => $array_complementaria['caus_basi'],
					'value' => explode('=>',$array_data_tarea[$idtarea]["causa_basica"])[0],
					'language' => 'es',
					'size' => Select2::SMALL,
					'options' => [
						'placeholder' => 'Seleccione ...',
						'data-id' => 'id_causa_basica',
						'style' => 'width: 100%',
						'class' => 'requeridoComplementaria',
					],
					'pluginOptions' => ['allowClear' => true],
					'pluginEvents' => [
					    "select2:select" => "function() {
						}",
					    "select2:unselect" => "function() {
						}",
						"select2:opening" => "function() {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion').removeAttr('tabindex', '-1');
							$('#cambioPosicion:last').css('zIndex', 1049);
							$('#myModal:last').css('zIndex', 1051);
						}",
						"select2:close" => "function() {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion').removeAttr('tabindex', '-1');
						}",
					]
				]);
			}
		?>
	</div>		

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Zona máquina</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?php
			if($proceso == 'ejecucion0'){
				echo "<label id = 'complementaria_id_zona_maquina' class = 'form-control'>".explode('=>', $array_data_tarea[$idtarea]["zona_maquina"])[1]."</label>";
			}else{
				echo '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				echo Select2::widget([
					'id' => 'id_zona_maquina',
					'name' => 'id_zona_maquina',
					'data' => $array_complementaria['zona_maqu'],
					'value' => explode('=>',$array_data_tarea[$idtarea]["zona_maquina"])[0],
					'language' => 'es',
					'size' => Select2::SMALL,
					'options' => [
						'placeholder' => 'Seleccione ...',
						'data-id' => 'id_zona_maquina',
						'style' => 'width: 100%',
						'class' => 'requeridoComplementaria', 
					],
					// 'pluginOptions' => ['allowClear' => true],
					'pluginEvents' => [
						"select2:select" => "function() {
						}",
						"select2:unselect" => "function() {
						}",
						"select2:opening" => "function() {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion').removeAttr('tabindex', '-1');
							$('#cambioPosicion:last').css('zIndex', 1049);
							$('#myModal:last').css('zIndex', 1051);
						}",
						"select2:close" => "function() {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion').removeAttr('tabindex', '-1');
						}",
					]
				]);
			}
		?>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Responsable</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?php
			if($proceso == 'ejecucion0'){
				echo "<label id = 'complementaria_id_zona_maquina' class = 'form-control'>".explode('=>', $array_data_tarea[$idtarea]["responsable"])[1]."</label>";
			}else{
				echo '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				echo Select2::widget([
					'id' => 'id_responsable',
					'name' => 'id_responsable',
					'data' => $array_complementaria['responsable'],
					'value' => explode('=>',$array_data_tarea[$idtarea]["responsable"])[0],
					'language' => 'es',
					'size' => Select2::SMALL,
					'options' => [
						'placeholder' => 'Seleccione ...',
						'data-id' => 'id_responsable',
						'style' => 'width: 100%',
						'class' => 'requeridoComplementaria', 
					],
					// 'pluginOptions' => ['allowClear' => true],
					'pluginEvents' => [
						"select2:select" => "function() {
						}",
						"select2:unselect" => "function() {
						}",
						"select2:opening" => "function() {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion').removeAttr('tabindex', '-1');
							$('#cambioPosicion:last').css('zIndex', 1049);
							$('#myModal:last').css('zIndex', 1051);
						}",
						"select2:close" => "function() {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion').removeAttr('tabindex', '-1');
						}",
					]
				]);
			}
		?>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>
			<b>Tarea <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Lista tareas asociadas<small><li>Se listan de la siguiente forma <br><em>Id Tarea solicitada ) Id tarea caracterizada - Tarea</em></li></small>"></span>
			<br/>asociada</b>
		</label>
	</div>

	<div class="col-md-10 col-xs-12">
		<?php
			// echo ">".explode('=>',$array_data_tarea[$idtarea]["id_tarea_asociada"])[0]."<";
			// echo "<pre>";print_r($array_tareas_asociadas);
			$data = explode(' ) ', explode('=>',$array_data_tarea[$idtarea]["id_tarea_asociada"])[0]);
			// echo "<pre>";print_r($data[0]);

			if($proceso == 'ejecucion0'){
				echo "<label id = 'complementaria_id_tarea_asociada' class = 'form-control'>".$array_tareas_asociadas[$data[0]]."</label>";
			}else{
				if($data[0]){
					if($array_tareas_asociadas[$data[0]]){
						echo Select2::widget([
							'name' => 'id_tarea_asociada',
							'id' => 'id_tarea_asociada',
							'language' => 'es',
							'data' => $array_tareas_asociadas,
							'value' => $data[0],
							'size' => Select2::SMALL,
							'options' => [
								'placeholder' => 'Seleccione novedad ...',
								'class' => '',
								'data-id' => 'id_alistamiento',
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
					}else{
						echo "<label id = 'complementaria_id_tarea_asociada' class = 'form-control'>".$array_tareas_asociadas[$data[0]]."</label>";
					}
				}else{
					echo Select2::widget([
						'name' => 'id_tarea_asociada',
						'id' => 'id_tarea_asociada',
						'language' => 'es',
						'data' => $array_tareas_asociadas,
						'value' => $data[0],
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione novedad ...',
							'class' => '',
							'data-id' => 'id_alistamiento',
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
				}
			}
		?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>
			<b>Reportes <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Lista novedades reportadas<small><li>Se listan de la siguiente forma <br><em>Nro revisión ) novedad</em></li></small>"></span>
			novedad</b>
		</label>
	</div>
	
	<div class="col-md-10 col-xs-12">
		<?php
			if($proceso == 'ejecucion0'){
				echo "<label id = 'complementaria_id_alistamiento' class = 'form-control'>".explode('=>', $array_data_tarea[$idtarea]["reportenov"])[1]."</label>";
			}else{
				echo Select2::widget([
					'name' => 'id_alistamiento',
					'id' => 'id_alistamiento',
					'language' => 'es',
					'data' => $array_data_reporte_novedades,
					'value' => explode('=>',$array_data_tarea[$idtarea]["reportenov"])[0],
					'size' => Select2::SMALL,
					'options' => [
						'placeholder' => 'Seleccione novedad ...',
						'class' => '',
						'data-id' => 'id_alistamiento',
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
			}
		?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Permiso trabajo</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?php
			$cadena = '';
			foreach ((array)$array_complementaria['perm_trab'] as $key => &$valor) {
				$cadena.= "<li>".$valor['nombre']."</li>";
			}
			echo Html::label($cadena, '', ['id' => 'complementaria_perm_trab', 'class' => 'form-control']);
		?>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Plan trabajo</label>
	</div>
	<div id = "complementaria_plan_trab" class = "col-md-10 col-xs-12">
		<?php
		foreach ((array)$array_complementaria['plan_trab'] as $key => &$valor) {
			$extension = pathinfo($valor['archivo'], PATHINFO_EXTENSION);
			?>
			<div class = "col-md-12">
				<button type ="button" class="btn btn-default" style ="width:100%" title="Ver archivo" onclick="verdocumento_complementaria('<?=$valor['archivo']?>','<?=$extension?>')">
					<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> <label><?=$valor['nombre']?></label>
				</button>
			</div>
			<?php 
		}
		if(!(array)$array_complementaria['plan_trab']){
			echo Html::label('no hay plan de trabajo', '', ['class' => 'form-control text-center']);
		}
		?>
	</div>	

	<div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Observación</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?php
		if($proceso == 'ejecucion0'){
			echo "<label id = 'complementaria_observacion' class = 'form-control' style = 'height:115px !important'>".$array_data_tarea[$idtarea]["observacion"]."</label>";
		}else{
			echo Html::textarea('observacion', $array_data_tarea[$idtarea]['observacion'],['id'=>'observacion', 'rows'=>6, 'cols'=>5, 'class' => 'form-control', 'placeholder' => 'Observaciones']);
		}
		?>
	</div>

	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
	<div class = "col-md-2 col-xs-12">
		<label>Soportes tarea</label>
	</div>
	<div class = "col-md-10 col-xs-12">
		<?php
			if(isset($array_data_tarea)){
				foreach($array_data_tarea[$idtarea]['array_evidencias'] AS $key => $data){
					$extension = pathinfo($data['nombre'], PATHINFO_EXTENSION);
					?>
					<div class = "col-md-6">
						<button type ="button" class="btn btn-default" style ="width:100%" title="Ver archivo" onclick="verdocumento_complementaria('<?=$data['nombre']?>','<?=$extension?>')">
							<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> <label>Ver soporte</label>
						</button>
					</div>
					<?php
				}
				if(!$array_data_tarea[$idtarea]['array_evidencias']){
					echo Html::label('no hay evidencias', '', ['class' => 'form-control text-center']);
				}
			}
		?>
	</div>

	<?php if(isset($permisos[68]) || $array_data_tarea[$idtarea]['id_estado'] == Yii::$app->params["estado_cierre"]){?>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"></div>
		<div class = "col-md-2 col-xs-12">
			<label>Última ejecución</label>
		</div>
		<div class = "col-md-10 col-xs-12">
			<label class="form-control">
				<div class="row">
					<div class="col-md-7">FECHA EJECUCIÓN ÚLTIMA TAREA:</div><div class="col-md-5"><?=$array_data_tarea[$idtarea]['array_ultima_ejecucion']['fecha_fin']?></div>
				</div>
				<div class="row">
					<div class="col-md-7">VALOR VARIABLE EJECUCIÓN ÚLTIMA TAREA:</div><div class="col-md-5"><?=$array_data_tarea[$idtarea]['array_ultima_ejecucion']['valor_variable']?></div>
				</div>
			</label>
		</div>

		<?php if($array_data_tarea[$idtarea]['array_valores_variables']){?>
			<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"><hr/></div>
			<div class = "col-md-2 col-xs-12">
				<label>Valores variables control</label>
			</div>
			<div class = "col-md-10 col-xs-12">
				<label class="form-control">
					<?php	
						// echo "<pre>array_data_tarea ";print_r($array_data_tarea[$idtarea]['array_valores_variables']);
						foreach($array_data_tarea[$idtarea]['array_valores_variables'] AS $key => $data){
							?>
								<div class="row">
									<div class="col-md-7"><?=$key?>:</div><div class="col-md-5"><?=$data?></div>
								</div>
							<?php
						}
					?>
				</label>
			</div>
		<?php }?>
	<?php }?>

	<?php if($array_data_tarea[$idtarea]['array_data_activo_mayor_padre']['variable control']){?>
		<div class = "col-md-12 col-xs-12 clearfix"></div><div class = "col-md-12 col-xs-12 clearfix"><hr/></div>
		<div class = "col-md-2 col-xs-12">
			<label>Información activo mayor</label>
		</div>
		<div class = "col-md-10 col-xs-12">
			<label class="form-control">
				<?php	
					// echo "<pre>array_data_tarea ";print_r($array_data_tarea[$idtarea]['array_data_activo_mayor_padre']);
					foreach($array_data_tarea[$idtarea]['array_data_activo_mayor_padre'] AS $key => $data){
						?>
							<div class="row">
								<div class="col-md-3"><?=$key?>:</div><div class="col-md-9"><?=$data?></div>
							</div>
						<?php
					}
				?>
			</label>
		</div>
	<?php }?>
</div>
<?php ActiveForm::end();?>
<script type="text/javascript">
	var fecha_ultima_ejecucion = '<?=$array_data_tarea[$idtarea]["array_ultima_ejecucion"]["fecha_fin"]?>';
	var valor_ultima_ejecucion = '<?=$array_data_tarea[$idtarea]["array_ultima_ejecucion"]["valor_variable"]?>';
	var frecuencia_tarea = '<?=$array_data_tarea[$idtarea]["array_ultima_ejecucion"]["frecuencia_tarea"]?>';
    $(document).ready(function(){
		if($('#id_causa_inmediata').find('option').length == 2){
			$('#id_causa_inmediata').val($('#id_causa_inmediata option:eq(1)').val()).trigger('change');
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

		var label = 'Guardar tarea';
		if("<?=$proceso?>" == "cierre")
			label = 'Cerrar tarea';

		$('#divBtnTarea').html('<label><button type = "button" id = "btnGuardarTarea" name = "btnGuardarTarea" class="btn btn-primary btn-xs" onclick = "guardarTarea()">'+label+'</button></label></p>');
		if(("<?=$array_data_tarea[$idtarea]['id_estado']?>" == "<?=Yii::$app->params['estado_cierre']?>" &&
			"<?=isset($permisos[29])?$permisos[29]:''?>" == '') ||
			"<?=isset($idtarea)?$idtarea:''?>" == ''
		){
			// Condicional para cierre definitivo y permiso para editar ot cerrada definitivamente
			if("<?=isset($permisos[30])?$permisos[30]:''?>" == '' && "<?=isset($permisos[69])?$permisos[69]:''?>" == ''){
				$('#divBtnTarea').html('');
			}
		}

		$('#tiempo_desplazamiento').val('<?=$array_complementaria["tiempo_desplazamiento"]?>');
		$('#tiempo_paro').val('<?=$array_complementaria["tiempo_paro"]?>');
    });
	
	function verdocumento_complementaria(nombre, extension){
		var src ='<?=Yii::$app->request->baseUrl?>'+nombre;
		if(extension == 'pdf'){
		   $("#visor_complementaria").hide();
		   $("#visor_pdf_complementaria").show();
		   $("#visor_pdf_complementaria").attr("src",src);
		}else{
			$("#visor_pdf_complementaria").hide();
			$("#visor_pdf_complementaria").show();
			$("#visor_complementaria").attr("src",src);
		}
		$("#visor_archivo_complementaria").modal('show');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);