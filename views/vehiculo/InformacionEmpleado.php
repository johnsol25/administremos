<?php
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;
	
// echo "<pre>lista_empleados ";print_r($lista_empleados);die;
?>
<style type="text/css">
#TbEmpleados{
	border: 1px solid #bbb !important;
	
	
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

<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><h5><label class ="estiloTitulo">Empleados Asignados</label></h5></div>

	<div class = "col-md-12 col-xs-12">
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['empleado']?> text-warning"></span></label></div>
		<div class = "col-md-3 col-xs-4"><label  class = "text-warning"><label>Empleado sesion actual</label></label></span></div>
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['empleado']?> text-black"></span></label></label></div>
		<div class = "col-md-3 col-xs-4"><label><label>Empleado aprobado</label></label></span></div>
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['empleado']?> text-primary"></span></label></label></div>
		<div class = "col-md-3 col-xs-4"><label  class = "text-primary"><label>Empleado sin aprobar</label></span></div>
	</div>

	<div class = "col-md-12 col-xs-12"></div>
	<div class = "col-md-12 col-xs-12">
		<table id = "TbEmpleados" class="table table-bordered table-striped">
			<thead>
				<tr class="kartik-sheet-style">
					<td rowspan="2" class = "text-center" style="vertical-align: middle"><label>nombre</label></td>
					<td colspan = "4" class = "text-center"><label>tiempos</label></td>
					<th width = "10px" class = "text-center"></th>
				</tr>
				<tr>
					<th class = "text-center" title = "TIEMPO PLANEACIÓN" width = "70px"><label>pla</label></th>
					<th class = "text-center" title = "TIEMPO PROGRAMACIÓN" width = "70px"><label>pro</label></th>
					<th class = "text-center" title = "TIEMPO EJECUCIÓN" width = "70px"><label>eje</label></th>
					<th class = "text-center" title = "TIEMPO CIERRE" width = "70px"><label>cie</label></th>
					<th width = "10px" class = "text-center"></th>
				</tr>
			</thead>
			<tbody>
				<?php
					// echo "<pre>";print_r($array_empleados);die;
					if($array_empleados){
						foreach($array_empleados AS $key => $data){
							// tiempo planeacion
							if(isset($data['tiempo_planeacion'])){
								$hora = ((int)$data['tiempo_planeacion']<10)?'0'.(int)$data['tiempo_planeacion']:(int)$data['tiempo_planeacion'];
								$minutos = (($data['tiempo_planeacion'] - $hora)*60) < 10?'0'.round(($data['tiempo_planeacion'] - $hora)*60):round(($data['tiempo_planeacion'] - $hora)*60);
								$tiempo_plan = $hora.':'.$minutos;
							}

							// tiempo programacion
							if(isset($data['tiempo_programacion'])){
								$hora = ((int)$data['tiempo_programacion']<10)?'0'.(int)$data['tiempo_programacion']:(int)$data['tiempo_programacion'];
								$minutos = (($data['tiempo_programacion'] - $hora)*60) < 10?'0'.round(($data['tiempo_programacion'] - $hora)*60):round(($data['tiempo_programacion'] - $hora)*60);
								$tiempo_prog = $hora.':'.$minutos;
							}

							// tiempo ejecucion
							if(isset($data['tiempo_ejecucion'])){
								$hora = ((int)$data['tiempo_ejecucion']<10)?'0'.(int)$data['tiempo_ejecucion']:(int)$data['tiempo_ejecucion'];
								$minutos = (($data['tiempo_ejecucion'] - $hora)*60) < 10?'0'.round(($data['tiempo_ejecucion'] - $hora)*60):round(($data['tiempo_ejecucion'] - $hora)*60);
								$tiempo_ejec = $hora.':'.$minutos;
							}
							
							// tiempo cierre
							if(isset($data['tiempo_cierre'])){
								$hora = ((int)$data['tiempo_cierre']<10)?'0'.(int)$data['tiempo_cierre']:(int)$data['tiempo_cierre'];
								$minutos = (($data['tiempo_cierre'] - $hora)*60) < 10?'0'.round(($data['tiempo_cierre'] - $hora)*60):round(($data['tiempo_cierre'] - $hora)*60);
								$tiempo_cier = $hora.':'.$minutos;
							}

							$icono = '<span class="'.Yii::$app->params['iconos'][1]['empleado'].'"></span>';
							if(Yii::$app->user->identity->empleado_id == $key){
								$icono = '<span class="'.Yii::$app->params['iconos'][1]['empleado'].' text-warning"></span>';
							}
							$color = "text-black";
							if($data['aprobado'] == '0'){
								$color = "text-primary";
							}

							?>
							<tr id = "<?=$key?>">
								<td class = "<?=$color?>"><?=$icono.'  <label>'.trim($data['nombre_empleado'])?></label></td>
								<td class = "<?=$color?> text-center">
									<?php 
										if($proceso == 'planeacion'){
											echo MaskedInput::widget([
												'id' => 'tiempo_planeacion_'.$key,
												'name' => 'tiempo_planeacion_'.$key,
												'mask' => '99:99',
												'value' => $tiempo_plan,
												'options' => [
													'data-id' => 'Tiempo planeacion', 
													'class' => 'form-control requerido tiempo text-center',
												],
												'clientOptions' => [
													'placeholder' => 'hh:mm',
													'clearMaskOnLostFocus' => false
												],
											]);
										}else{
											echo Html::label($tiempo_plan, 'tiempo_planeacion', ['class' => 'form-control']);
										}
									?>
								</td>
								<td class = "<?=$color?> text-center">
									<?php 
										if($proceso == 'programacion'){
											echo MaskedInput::widget([
												'id' => 'tiempo_programacion_'.$key,
												'name' => 'tiempo_programacion_'.$key,
												'mask' => '99:99',
												'value' => $tiempo_prog,
												'options' => ['data-id' => 'Tiempo programacion', 'class' => 'form-control requerido tiempo text-center'],
												'clientOptions' => [
													'placeholder' => 'hh:mm',
													'clearMaskOnLostFocus' => false
												],
											]);
										}else{
											echo Html::label($tiempo_prog, 'tiempo_programacion', ['class' => 'form-control']);
										}
									?>
								</td>
								<td class = "<?=$color?> text-center">
									<?php 
										if($proceso == 'ejecucion'){
											$readonly = false;
											if(!isset($permisos[91])){
												$readonly = true;
											}

											echo MaskedInput::widget([
												'id' => 'tiempo_ejecucion_'.$key,
												'name' => 'tiempo_ejecucion_'.$key,
												'mask' => '99:99',
												'value' => $tiempo_ejec,
												'options' => ['readonly' => $readonly, 'data-id' => 'Tiempo ejecucion', 'class' => 'form-control requerido tiempo text-center', 'style' => ' background-color: #ffffff'],
												'clientOptions' => [
													'placeholder' => 'hh:mm',
													'clearMaskOnLostFocus' => false
												],
											]);
										}else{
											echo Html::label($tiempo_ejec, 'tiempo_ejecucion', ['class' => 'form-control']);
										}
									?>
								</td>
								<td class = "<?=$color?> text-center">
									<?php 
										if($proceso == 'cierre'){
											echo MaskedInput::widget([
												'id' => 'tiempo_cierre_'.$key,
												'name' => 'tiempo_cierre_'.$key,
												'mask' => '99:99',
												'value' => $tiempo_cier,
												'options' => ['data-id' => 'Tiempo cierre', 'class' => 'form-control requerido tiempo text-center'],
												'clientOptions' => [
													'placeholder' => 'hh:mm',
													'clearMaskOnLostFocus' => false
												],
											]);
										}else{
											echo Html::label($tiempo_cier, 'tiempo_cierre', ['class' => 'form-control']);
										}
									?>
								</td>
								<td class = "<?=$color?> text-center">
									<?php if($proceso != 'ejecucion0'){?>
										<span class="classEmpleado glyphicon glyphicon-remove text-danger" data-toggle="tooltip" data-placement="bottom" data-html="true" title="<label>Eliminar Empleado</label>" id = "<?=$key?>"></span>
									<?php }?>
								</td>
							</tr>
							<?php
						}
					}
				?>
			</tbody>
		</table>
	</div>
</div>
<script type="text/javascript">
	var titulo_informacion_empleado = '<label>Eliminar Empleado Tarea</label>';
	var lista_empleados_agregados = <?php echo json_encode($array_empleados); ?>;
    $(document).ready(function(){
		$( ".classEmpleado" ).click(function(e) {
			lanzaConfirmacion(titulo_informacion_empleado, '<label>¿Realmente desea eliminar este empleado de la tarea?</label>', 'EliminarEmpleado('+this.id+')');
		});
    });
	
	function EliminarEmpleado(id){
		$("#TbEmpleados tr#"+id).remove();
		$('#myModal').modal('hide');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);