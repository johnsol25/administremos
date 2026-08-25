<?php
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;
// echo "<pre>array_herramientas";print_r($array_herramientas);die;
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
?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 col-xs-12"><h5><label class ="estiloTitulo">Herramientas Asignadas</label></h5></div>
	
	<div class = "col-md-12 col-xs-12">
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['herramienta']?> text-black"></span></label></div>
		<div class = "col-md-3 col-xs-4"><label><label>Herramienta aprobada</label></label></span></div>
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['herramienta']?> text-primary"></span></label></div>
		<div class = "col-md-3 col-xs-4"><label class = "text-primary"><label>Herramienta sin aprobar</label></label></span></div>
	</div>
	
	<div class = "col-md-12 col-xs-12">
		<table id = "TbHerramientas" class="table table-bordered table-striped">
			<thead>
				<tr>
					<td rowspan="2" class = "text-center" style="vertical-align: middle"><label>nombre</label></td>
					<td colspan = "5" class = "text-center"><label>cantidades</label></td>
					<th width = "10px" class = "text-center"></th>
				</tr>
				<tr>
					<th width = "60px" title = "CANTIDAD INVENTARIO" class = "text-center"><label>inv</label></th>
					<td width = "65px" title = "CANTIDAD PLANEACIÓN" class = "text-center"><label>pla</label></td>
					<td width = "65px" title = "CANTIDAD PROGRAMACIÓN" class = "text-center"><label>pro</label></td>
					<td width = "65px" title = "CANTIDAD EJECUCIÓN" class = "text-center"><label>eje</label></td>
					<td width = "65px" title = "CANTIDAD CIERRE" class = "text-center"><label>cie</label></td>
					<th width = "10px" class = "text-center"></th>
				</tr>
			</thead>
			<tbody>
				<?php
					if(isset($array_herramientas)){
						foreach($array_herramientas AS $key => $data){
							$color = "text-black";
							if($data['aprobado'] == '0'){
								$color = "text-primary";
							}

							$icono = '<span class="'.Yii::$app->params['iconos'][1]['herramienta'].'"></span>';
							?>
							<tr id = "<?=$key?>">
								<td class = "<?=$color?>">
									<?=$icono.'  <label>'.trim($data['nombre'])?></label>
								</td>
								<td class = "<?=$color?> text-black text-center" title = "">
									<?=Html::label($data['cantidad_inventario'], 'cantidad_inventario_'.$key, ['class' => 'form-control']);?>
								</td>
								<td class = "<?=$color?> text-center">
									<?php
										if($proceso == 'planeacion'){
											echo Html::textInput('cantidad_planeacion_'.$key, number_format($data['cantidad_planeacion']), [
												"id" => "cantidad_planeacion_".$key,
												"class" => "form-control text-center",
												"onkeyup" => "formato_numero(this);",
												"onchange" => "formato_numero(this);",
												"placeholder" => ""
											]);
										}else{
											echo Html::label(number_format($data['cantidad_planeacion']), 'cantidad_planeacion', ['class' => 'form-control']);
										}
									?>
								</td>
								<td class = "<?=$color?> text-center">
									<?php
										if($proceso == 'programacion'){
											echo Html::textInput('cantidad_programacion_'.$key, number_format($data['cantidad_programacion']), [
												"id" => "cantidad_programacion_".$key,
												"class" => "form-control text-center",
												"onkeyup" => "formato_numero(this);",
												"onchange" => "formato_numero(this);",
												"placeholder" => ""
											]);
										}else{
											echo Html::label(number_format($data['cantidad_programacion']), 'cantidad_programacion', ['class' => 'form-control']);
										}
									?>
								</td>
								<td class = "<?=$color?> text-center">
									<?php
										if($proceso == 'ejecucion'){
											echo Html::textInput('cantidad_ejecucion_'.$key, number_format($data['cantidad_ejecucion']), [
												"id" => "cantidad_ejecucion_".$key,
												"class" => "form-control text-center",
												"onkeyup" => "formato_numero(this);",
												"onchange" => "formato_numero(this);",
												"placeholder" => ""
											]);
										}else{
											echo Html::label(number_format($data['cantidad_ejecucion']), 'cantidad_ejecucion', ['class' => 'form-control']);
										}
									?>
								</td>
								<td class = "<?=$color?> text-center">
									<?php
										if($proceso == 'cierre'){
											echo Html::textInput('cantidad_cierre_'.$key, number_format($data['cantidad_cierre']), [
												"id" => "cantidad_cierre_".$key,
												"class" => "form-control text-center",
												"onkeyup" => "formato_numero(this);",
												"onchange" => "formato_numero(this);",
												"placeholder" => ""
											]);
										}else{
											echo Html::label(number_format($data['cantidad_cierre']), 'cantidad_cierre', ['class' => 'form-control']);
										}
									?>
								</td>
								<td class = "<?=$color?> text-center">
									<span class="classHerramienta glyphicon glyphicon-remove text-danger" data-toggle="tooltip" data-placement="bottom" data-html="true" title="<label>Eliminar Herramienta</label>" id = "<?=$key?>"></span>
								</td>
							</tr>
						<?php 
		   
						}
					}
				?>
			</tbody>
		</table>
	</div>
	
	<div class = "col-md-12 col-xs-12 clearfix"></div>
</div>
<script type="text/javascript">
	var titulo_informacion_herramienta = '<label>Eliminar Herramienta Tarea</label>';
	var lista_herramientas_agregadas = <?php echo json_encode($array_herramientas); ?>;
	// console.log('lista_herramientas_agregadas', lista_herramientas_agregadas);
    $(document).ready(function(){
		$( ".classHerramienta" ).click(function(e) {
			lanzaConfirmacion(titulo_informacion_herramienta, '<label>¿Realmente desea eliminar esta herramienta de la tarea?</label>', 'EliminarHerramienta('+this.id+')');
		});
    });
	
	function EliminarHerramienta(id){
		$("#TbHerramientas tr#"+id).remove();
		$('#myModal').modal('hide');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);