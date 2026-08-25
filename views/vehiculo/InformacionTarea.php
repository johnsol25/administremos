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
// echo "<pre>array_tarea ";print_r($array_tarea);
// echo "<pre>array_activos ";print_r($array_activos);
// echo "<pre>permisos ";print_r($permisos);
// die;
?>
<style type="text/css">
    .nrotarea {
		border: 1px solid transparent;
		border-radius: 5px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		position: absolute;
		right: 15px;
		top: 5px;
		cursor: pointer;
    }
	
	.tareafinalizada{
		border: 1px solid transparent;
		border-radius: 5px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #5cb85c;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareafinalizada label{
		position: relative;
		top: 4px;
	}
	
	.tareasininiciar{
		border: 1px solid transparent;
		border-radius: 5px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #D9534F;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasininiciar label{
		position: relative;
		top: 4px;
	}
	
	.tareasejecucion{
		border: 1px solid transparent;
		border-radius: 5px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #F0AD4E;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasejecucion label{
		position: relative;
		top: 4px;
	}
	
	.tareasparadas{
		border: 1px solid transparent;
		border-radius: 5px;
		min-height: 28px;
		min-width: 100px;
		text-align: center;
		color: #fff;
		background-color: #337AB7;
		position: absolute;
		top: -1px;
		right: 0px;
	}
	.tareasparadas label{
		position: relative;
		top: 4px;
	}
	
	span.asterisco_oblig{
		position: absolute !important;
		top: 9px !important;
		right: 0px !important;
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
?>
<?php ActiveForm::begin(['id' => 'FTarea', 'method' => 'post',]);?>
<div class = "col-md-12 col-xs-12">

	<?php if(!isset($permisos[91])){?>
		<label id="labelbtnEjecucion" class="nrotarea"></label>
	<? }?>

	<h4 class="text-left"><label><span id="nomtarea" class="nomtarea"><?=$array_tarea[$idtarea]['nombre_tarea']?></span></label></h4>

	<div class = "col-md-12 clearfix"></div>

	<div class = "col-md-1">
		<label>Fecha Inicio</label>
	</div>
	<div class = "col-md-4">
		<?php
			$tiempo = $array_tarea[$idtarea]['tiempo_caracterizacion'];
			if(($array_tarea[$idtarea]['estado_tarea'] == Yii::$app->params["estado_cierre"] && !isset($permisos[29]) && !isset($permisos[69])) 
				// || $proceso == 'ejecucion'
			){
				echo '<label id = "fecha_inicio_tarea" class = "form-control text-center">'.$array_tarea[$idtarea]['fecha_inicio'].'</label>';
			}else{
				echo DateTimePicker::widget([
					'id' => 'fecha_inicio_tarea',
					'name' => 'fecha_inicio_tarea',
					'value' => $array_tarea[$idtarea]['fecha_inicio'],
					// 'removeButton' => false,
					// 'pickerButton' => false,
					// 'pickerButton' => ['icon' => 'time'],
					'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
					'options' => ['placeholder' => 'Seleccione ...'],
					'pluginOptions' => [
						'autoclose' => true,
						'format' => 'yyyy-mm-dd hh:ii',
					],
					'pluginEvents' => [
					   "changeDate" => "function(e) {
							var fecha = $('#fecha_inicio_tarea').val();
							var tiempo = '$tiempo';
							var fecha_fin = sumarTiempo(fecha, tiempo);
							$('#fecha_final_tarea').val(fecha_fin).trigger('change');
							


							// Si se carga desde el modulo control activos
							$('#cambioPosicion:last').css('zIndex', 1049);
							$('#myModal:last').css('zIndex', 1051);

							// Calcular valor minino de la variable control aceptada según la fecha dada
							calculo_valor_limite_varctrl_menor();
						}"
					]
				]);
			}
		?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>	
	
	<div class = "col-md-1"></div>
	
	<div class = "col-md-2">
		<label>Fecha Fin</label>
	</div>
	<div class = "col-md-4">
		<?php
			if(($array_tarea[$idtarea]['estado_tarea'] == Yii::$app->params["estado_cierre"] && !isset($permisos[29]) && !isset($permisos[69])) 
				// || $proceso == 'ejecucion'
			){
				echo '<label id = "fecha_final_tarea" class = "form-control text-center">'.$array_tarea[$idtarea]['fecha_final'].'</label>';
			}else{
				echo DateTimePicker::widget([
					'id' => 'fecha_final_tarea',
					'name' => 'fecha_final_tarea',
					'value' => $array_tarea[$idtarea]['fecha_final'],
					// 'removeButton' => false,
					// 'pickerButton' => false,
					// 'pickerButton' => ['icon' => 'time'],
					'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
					// 'type' => DateTimePicker::TYPE_INPUT,
					'options' => ['placeholder' => 'Seleccione ...'],
					'pluginOptions' => [
						'autoclose' => true,
						'format' => 'yyyy-mm-dd hh:ii',
						'autoWidget' => true,
						'todayHighlight' => true,
						// 'startDate' => $array_tarea[$idtarea]['fecha_inicio']?$array_tarea[$idtarea]['fecha_inicio']:date('Y-m-d H:i:s'),		
					],
					'pluginEvents' => [
					   "changeDate" => "function(e) {
							// Si se carga desde el modulo control activos
							$('#cambioPosicion:last').css('zIndex', 1049);
							$('#myModal:last').css('zIndex', 1051);
						}"
					]
				]);
			}
		?>
		<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
	</div>

	<div class = "col-md-12 clearfix"></div>
	<?php
		if($array_activos){
			foreach($array_activos AS $key => $data){
				?>
					<div class = "col-md-2"><label>activo</label></div>
					<div class = "col-md-3"><label id = "activotarea" class="form-control text-center"><?=$data['codigo']?></label></div>
					<div class = "col-md-1"></div>
				<?php
				// echo "<pre>";print_r($data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['ValorMax']);die;
				if($data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]){
					$nombre_variable = ($data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['nombre_variable'])?$data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['nombre_variable']:'';
					$valor_limite = ($data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['ValorMax'])?$data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['ValorMax']:'';
					$data_valores_variables_ctrl = $data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']];
					?>
						<div class = "col-md-4" id = "var_ctrl" name = "var_ctrl-<?=$data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['id_variable']?>">
							<label>
								<?='valor variable tarea<br/> '.$data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['nombre_variable']?>
							</label>
							<?php if($data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['actualizacion'] == 'NO'){
								?><label><span class="label label-danger">No hay actualización variable control</span></label>
							<?php }?>
						</div>
					<?php

					if(($array_tarea[$idtarea]['estado_tarea'] == Yii::$app->params["estado_cierre"] && !isset($permisos[29]) && !isset($permisos[69])) 
						// || $proceso == 'ejecucion'
					){
						?>
							<div class = "col-md-2">
								<label id="valor_variable_tarea" class = "form-control text-center"><?=number_format($array_tarea[$idtarea]['valor_var_actual'])?></label>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>				
							</div>
						<?php
					}else{
						// $valor_variable = number_format($data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]->valor_var);
						$valor_variable = number_format($data['variables_control'][$array_tarea[$idtarea]['codigo_variable_control']]['ValorMax']);
						if($array_tarea[$idtarea]['valor_var_actual']){
							$valor_variable = number_format($array_tarea[$idtarea]['valor_var_actual']);
						}
						if(!isset($permisos[68]) && $array_tarea[$idtarea]['estado_tarea'] != Yii::$app->params["estado_cierre"]){
							$valor_variable = 0;
						}
						?>
							<div class = "col-md-2">
								<input type="text" id="valor_variable_tarea" name="valor_variable_tarea" class="form-control text-center" placeholder = '' value="<?=$valor_variable?>" onkeyup="formato_numero(this);" onchange="formato_numero(this);">
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>				
							</div>
						<?php
					}
				}else{
					$nombre_variable = '';
					$valor_limite = '';
					if($array_tarea[$idtarea]['variable_control']){
						$msg = "<label><em>La variable ".$array_tarea[$idtarea]['variable_control']." de la tarea. No esta asignada al activo.</em></label>";
					}else{
						$msg = "<label><em>La tarea no tiene variable de control asociada.</em></label>";
					}
					?>
						<div class = "col-md-6 text-center">
							<label class = "alert alert-danger"><?=$msg?></label>
						</div>
					<?php
				}

				$nombre_variable_ot = '';
				$valor_limite_varctrl_ot = '';
				$delta_valor_variable_control = '';
				foreach($data['variables_control'] AS $key1 => $data1){
					if($data1->num_variable == 1 || $data1['num_variable']){
						$nombre_variable_ot = $data1->nombre_variable;
						$valor_limite_varctrl_ot = $data1->ValorMax;
						$delta_valor_variable_control = $data1->delta_valor_variable_control?$data1->delta_valor_variable_control:$data1['delta_valor_variable_control'];
					}
				}
			}
		}	
	?>

	<div class = "col-md-12 clearfix"></div>
	<div class = "col-md-2"><label>Tiempo caracterización</label></div>
	<div class = "col-md-3"><label id = "tiempocaracterizacion" class="form-control text-center"><?=$array_tarea[$idtarea]['tiempo_caracterizacion']?></label></div>
	
	<?php if(!empty($delta_valor_variable_control)){?>
		<div class = "col-md-1"></div>
		<div class = "col-md-2"><label>Delta Valor Variable Control</label></div>
		<div class = "col-md-2"></div>
		<div class = "col-md-2"><label class="form-control text-center"><?=$delta_valor_variable_control?></label></div>
	<?php }?>

	<!--
	<div class = "col-md-1"></div>	
	<div class = "col-md-4"><label>Tiempo desplazamiento</label></div>
	<div class = "col-md-1"><label><?=$array_tarea[$idtarea]['tiempo_desplazamiento']?></label></div>
	-->
</div>
<?php ActiveForm::end();?>
<script type="text/javascript">
	var id_tarea = '<?=$id_tarea?>';
	var nombre_variable = '<?=$nombre_variable?>';
	var valor_limite_varctrl = '<?=$valor_limite?>';
	var nombre_variable_ot = '<?=$nombre_variable_ot?>';
	var valor_limite_varctrl_ot = '<?=$valor_limite_varctrl_ot?>';
	var data_valores_variables_ctrl = <?php echo json_encode($data_valores_variables_ctrl, JSON_FORCE_OBJECT)?>;
	var valor_limite_varctrl_menor = 0;
    $(document).ready(function(){
		if($('#valor_variable_tarea').val() != undefined){
			valor_limite_varctrl_menor =  parseFloat($('#valor_variable_tarea').val().replace(/,/g, ''));
		}else{
			valor_limite_varctrl_menor = 0;
		}
    });
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);