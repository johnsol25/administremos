<?php
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;

// echo "idtarea".$idtarea;
// echo "proceso = ".$proceso;die;
?>
<div class = "col-md-12 col-xs-12">
	<div class = "col-md-12 clearfix"><h5><label class ="estiloTitulo">Costos asociados</label></h5></div>
	
	<div class = "col-md-12 col-xs-12">
		<table id = "TbCostosTar" class="table table-bordered table-striped">
			<thead>
				<tr class="kartik-sheet-style">
					<th class = "text-center" style="vertical-align: middle"><label>Tipo Doc.</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Nro Doc.</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Fecha Salida</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Tarea</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Parte</label></th>					
					<th class = "text-center" style="vertical-align: middle"><label>Referencia</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Extensión</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Unidad medida</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Cantidad</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Valor Total</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>ROT Administremos</label></th>
					<th class = "text-center" style="vertical-align: middle"><label>Quién genero la ROT</label></th>
				</tr>
			</thead>
			<tbody>
				<?php
					$total_items = 0;$valor_total_items = 0;
					// echo "<pre>";print_r($array_data_partes);// die;
					if($array_data_partes){
						foreach($array_data_partes AS $key => $data){
							?>
								<tr id = "">
									<td class = "text-center"><label><?=trim($data['f350_id_tipo_docto'])?></label></td>								
									<td class = "text-center"><label><?=trim($data['nro_documento'])?></label></td>								
									<td class = "text-center"><label><?=trim($data['f470_id_fecha'])?></label></td>
									<td class = ""><label><?=trim($data['tarea'])?></label></td>
									<td class = ""><label><?=trim($data['f120_descripcion'])?></label></td>
									<td class = ""><label><?=trim($data['f120_referencia'])?></label></td>
									<td class = ""><label><?=trim($data['f121_id_ext1_detalle'])?></label></td>
									<td class = "text-center"><label><?=trim($data['unidad_medida'])?></label></td>
									<td class = "text-center"><label><?=number_format(trim($data['f470_cant_1']))?></label></td>
									<td class = "text-center"><label><?=number_format(trim($data['valor_total']))?></label></td>
									<td class = "text-center"><label><?=trim($data['f350_referencia'])?></label></td>
									<td class = "text-center"><label><?=trim($data['generador_rot'])?></label></td>
								</tr>
							<?php
							$total_items+= $data['f470_cant_1'];
							$valor_total_items+= $data['valor_total'];
						}
					}
				?>
			</tbody>
			<tfoot>
				<tr class = "info">
					<th class = "text-left" colspan = "8"><label>Totales</label></th>
					<th class = "text-center"><label><?=number_format($total_items);?></label></th>
					<th class = "text-center"><label><?=number_format($valor_total_items);?></label></th>
					<th colspan = "2"></th>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
<script type="text/javascript">
var id_tarea = '<?=$id_tarea?>';
$(document).ready(function(){

});
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);