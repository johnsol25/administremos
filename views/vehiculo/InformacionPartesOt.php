<?php
	use yii\helpers\Html;
	// use yii\bootstrap\Modal;
	// use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	// use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	// use yii\widgets\MaskedInput;
	// use yii\helpers\Url;
	// use kartik\file\FileInput;

// echo "<pre>array_partes ";print_r($array_partes);die;
?>
<style type="text/css">
</style>
<?php
    // Modal::begin([
    //     'header'=>'',
    //     'footer'=>'',
    //     'id'=>'myModal',
    //     'size'=>'modal-xs',
    //     'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    // ]);
    // Modal::end();
?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 col-xs-12"><h5><label class ="estiloTitulo">Partes Asignadas</label></h5></div>
	
	<div class = "col-md-12 col-xs-12">
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['parte']?> text-black"></span></label></div>
		<div class = "col-md-3 col-xs-4"><label><label>Parte aprobada</label></label></span></div>
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['parte']?> text-primary"></span></label></div>
		<div class = "col-md-3 col-xs-4"><label class = "text-primary"><label>Parte sin aprobar</label></label></span></div>
	</div>
	
	<div class = "col-md-12 col-xs-12">
		<table id = "TbPartesOT" class = "table table-bordered table-striped">
			<thead>
				<tr>
					<td rowspan="2" class = "text-center" style="vertical-align: middle"><label>nombre</label></td>
					<td colspan = "5" class = "text-center"><label>cantidades</label></td>
					<th width = "10px" class = "text-center"></th>
				</tr>
				<tr>
					<td width = "60px" title = "CANTIDAD INVENTARIO" class = "text-center"><label>inv</label></td>
					<td width = "65px" title = "CANTIDAD PLANEACIÓN" class = "text-center"><label>pla</label></td>
					<td width = "65px" title = "CANTIDAD PROGRAMACIÓN" class = "text-center"><label>pro</label></td>
					<td width = "65px" title = "CANTIDAD EJECUCIÓN" class = "text-center"><label>eje</label></td>
					<td width = "65px" title = "CANTIDAD CIERRE" class = "text-center"><label>cie</label></td>
					<th width = "10px" class = "text-center"></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($array_partes AS $key => $data){
					$color = "text-black";
					if($data['aprobado'] == '0'){
						$color = "text-primary";
					}
					
					$icono = '<span class="'.Yii::$app->params['iconos'][1]['parte'].'"></span>';
					?>
					<tr id = "<?=$key?>">
						<td class = "<?=$color?> text-black" title = "REFERENCIA INTELIGENTE - NOMBRE SEGÚN EMPRESA (EXTENSIÓN)">
							<?=$icono.'  <label>'.trim($data['nombre'])?></label>
						</td>
						<td>
							<?=Html::label(number_format($data['cantidad_inventario'],1), 'cantidad_inventario_ot_'.$key, ['class' => 'form-control text-center']);?>
						</td>
						<td class = "<?=$color?> text-center">
							<?php 
								if($proceso == 'planeacion'){
									echo Html::textInput('cantidad_planeacion_ot_'.$key, number_format($data['cantidad_planeacion'],1), [
										"id" => "cantidad_planeacion_ot_".$key,
										"class" => "form-control text-center",
										"onkeyup" => "formato_numero(this);",
										"onchange" => "formato_numero(this);",
										"placeholder" => ""
									]);
								}else{
									echo Html::label(number_format($data['cantidad_planeacion'],1), 'cantidad_planeacion_ot', ['class' => 'form-control text-center']);
								}
							?>
						</td>
						<td class = "<?=$color?> text-center">
							<?php 
								if($proceso == 'programacion'){
									echo Html::textInput('cantidad_programacion_'.$key, number_format($data['cantidad_programacion'],1), [
										"id" => "cantidad_programacion_ot_".$key,
										"class" => "form-control text-center",
										"onkeyup" => "formato_numero(this);",
										"onchange" => "formato_numero(this);",
										"placeholder" => ""
									]);
								}else{
									echo Html::label(number_format($data['cantidad_programacion'],1), 'cantidad_programacion_ot', ['class' => 'form-control text-center']);
								}
							?>
						</td>
						<td class = "<?=$color?> text-center">
							<?php 
								if($proceso == 'ejecucion'){
									echo Html::textInput('cantidad_ejecucion_'.$key, number_format($data['cantidad_ejecucion'],1), [
										"id" => "cantidad_ejecucion_ot_".$key,
										"class" => "form-control text-center",
										"onkeyup" => "formato_numero(this);",
										"onchange" => "formato_numero(this);",
										"placeholder" => ""
									]);
								}else{
									echo Html::label(number_format($data['cantidad_ejecucion'],1), 'cantidad_ejecucion_ot', ['class' => 'form-control text-center']);
								}
							?>
						</td>
						<td class = "<?=$color?> text-center">
							<?php 
								if($proceso == 'cierre'){
									echo Html::textInput('cantidad_cierre_'.$key, number_format($data['cantidad_cierre'],1), [
										"id" => "cantidad_cierre_ot_".$key,
										"class" => "form-control text-center",
										"onkeyup" => "formato_numero(this);",
										"onchange" => "formato_numero(this);",
										"placeholder" => ""
									]);
								}else{
									echo Html::label(number_format($data['cantidad_cierre'],1), 'cantidad_cierre_ot', ['class' => 'form-control text-center']);
								}
							?>
						</td>
						<td class = "<?=$color?> text-center">
							<?php if($proceso <> 'ejecucion'){?>
								<span class="classParteOT glyphicon glyphicon-remove text-danger" data-toggle="tooltip" data-placement="bottom" data-html="true" title="ELIMINAR PARTE" id = "<?=$key?>"></span>
							<?php }?>
						</td>
					</tr>
					<?php
				}
				?>
			</tbody>
		</table>
	</div>
</div>
<script type="text/javascript">
	var titulo_informacion_parte_ot = '<label>Eliminar Parte Orden Trabajo</label>';
	var lista_partes_agregadas_ot = <?php echo json_encode($array_partes); ?>;
    $(document).ready(function(){
		$( ".classParteOT" ).click(function(e) {
			lanzaConfirmacion(titulo_informacion_parte_ot, '<label>¿Realmente desea eliminar esta parte de la orden de trabajo?</label>', 'EliminarParteOt('+"'"+this.id+"'"+')');
		});
    });

	// Marcar partes no aprobados
	function FbtnParteOt(obj){
		if($(obj).hasClass('active')){
			$(obj).removeClass('btn-default').addClass('btn-danger');
		}else{
			$(obj).removeClass('btn-danger').addClass('btn-default');
		}
	}
	
	function EliminarParteOt(id){
		$("#TbPartesOT tr#"+id).remove();
		$('#myModal').modal('hide');
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);