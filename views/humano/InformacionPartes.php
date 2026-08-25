<?php
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;

// echo "<pre>array_partes ";print_r($array_partes);die;
// die('proceso = '.$proceso);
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
	<div class = "col-md-12 col-xs-12"><h5><label class ="estiloTitulo">Partes Asignadas</label></h5></div>

	<div class="col-md-12 col-xs-12 text-right">
		<label>
			<?= Html::Button('Borrar seleccionadas', ['id' => 'borrar_parte',  'class' => 'btn btn-danger btn-xs', 'style' => 'min-height: 17px;']) ?>
		</label>
	</div>

	<div class = "col-md-12 col-xs-12">
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['parte']?> text-black"></span></label></div>
		<div class = "col-md-3 col-xs-4"><label><label>Parte aprobada</label></label></span></div>
		<div class = "col-md-1 col-xs-1"><label><span class="<?=Yii::$app->params['iconos'][1]['parte']?> text-primary"></span></label></div>
		<div class = "col-md-3 col-xs-4"><label class = "text-primary"><label>Parte sin aprobar</label></label></span></div>
	</div>
	
	<div class = "col-md-12 col-xs-12">
		<table id = "TbPartes" class="table table-bordered table-striped">
			<thead>
				<tr>
					<th rowspan="2" class = "text-center" style="vertical-align: middle" onclick="sortTable(0)"><label onclick="sortTable(0)">nombre</label></th>
					<th colspan = "6" class = "text-center"><label>cantidades</label></th>
					<th width = "10px" class = "text-center"></th>
				</tr>
				<tr>
					<th width = "60px" title = "CANTIDAD INVENTARIO" class = "text-center"><label>inv</label></th>
					<th width = "60px" title = "CANTIDAD CARACTERIZACIÓN" class = "text-center"><label>car</label></th>
					<th width = "65px" title = "CANTIDAD PLANEACIÓN" class = "text-center"><label>pla</label></th>
					<th width = "65px" title = "CANTIDAD PROGRAMACIÓN" class = "text-center"><label>pro</label></th>
					<th width = "65px" title = "CANTIDAD EJECUCIÓN" class = "text-center"><label>eje</label></th>
					<th width = "65px" title = "CANTIDAD CIERRE" class = "text-center"><label>cie</label></th>
					<th width = "10px" class = "text-center">
						<?php if($proceso != 'ejecucion'){?>
							<input type = 'checkbox' id = "CheckboxAllParte" style = '' data-toggle="tooltip" data-placement="bottom" data-html="true" title="<label>Marcar todas las parte</label>">
						<?php }?>
					</th>
				</tr>
			</thead>
			<tbody>
				<?php 
					if(!is_array($array_partes)){
						echo $array_partes;
					}else{
						foreach($array_partes AS $key => $data){
							$color = "text-black";
							if($data['aprobado'] == '0'){
								$color = "text-primary";
							}
							// $cantidad = (isset($data['cantidad_inventario']) && $data['cantidad_inventario']>=0)?(number_format($data['cantidad_inventario'])):''; // se genera error por dato vacio o cero
							$cantidad = $data['cantidad_inventario'];
							
							$icono = '<span class="'.Yii::$app->params['iconos'][1]['parte'].'"></span>';
							?>
							<tr id = "<?=$key?>">
								<td class = "<?=$color?> text-black" title = "REFERENCIA PRINCIPAL - NOMBRE SEGÚN EMPRESA (EXTENSIÓN)">
									<?=$icono.' <label>'.trim($data['nombre'])?></label>
								</td>
								<td class = "<?=$color?> text-black text-center" title = "">
									<?=Html::label($cantidad, 'cantidad_inventario_'.$key, ['class' => 'form-control']);?>
								</td>
								<td class = "<?=$color?> text-black text-center" title = "">
									<label class = "form-control"><?=$data['cantidad_caracterizacion']?></label>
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
									<?php if($proceso != 'ejecucion'){?>
										<span class="classParte glyphicon glyphicon-remove text-danger" data-toggle="tooltip" data-placement="bottom" data-html="true" title="<label>Eliminar Parte</label>" id = "<?=$key?>"></span>
										<input type = 'checkbox' id = "CheckboxParte-<?=$key?>" class = "CheckboxParte" style = "position: relative;top: -8px;" data-toggle="tooltip" data-placement="bottom" data-html="true" title="<label>Marcar Parte</label>">
									<?php } ?>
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
	var titulo_informacion_parte = '<label>Eliminar Parte Tarea</label>';
	var lista_partes_agregadas = <?php echo json_encode($array_partes); ?>;
    $(document).ready(function(){
		$( ".classParte" ).click(function(e) {
			lanzaConfirmacion(titulo_informacion_parte, '<label>¿Realmente desea eliminar esta parte de la tarea?</label>', 'EliminarParte('+"'"+this.id+"'"+')');
		});

		$('#CheckboxAllParte').change(function (e) {
			$(".CheckboxParte").prop('checked', $(this).prop("checked"));
		});

		// Eliminar las parte seleccionadas por el usuario
        $('#borrar_parte').on('click', function () {

			// Si se carga desde el modulo control activos
			$('#cambioPosicion:last').css('zIndex', 1049);
			$('#myModal:last').css('zIndex', 1051);


			if($("#TbPartes tbody input[type=checkbox]:checked").length == 0){
				data = [];
				data['success'] = 0;
				data['msg'] = '<label>Se debe marcar las partes de la tarea que desea eliminar</label>';
				lanzaRespuesta('<label>Eliminar partes tarea</label>',data);
				return false;
			}

			if($("#TbPartes tbody tr").length > 0)
				lanzaConfirmacion('<label>Eliminar parte tarea</label>','<label>¿Realmente desea eliminar las partes seleccionadas de la tarea?</label>', 'eliminar_all_partes()');
		});
    });

	// Marcar partes no aprobados
	function FbtnParte(obj){
		if($(obj).hasClass('active')){
			$(obj).removeClass('btn-default').addClass('btn-danger');
		}else{
			$(obj).removeClass('btn-danger').addClass('btn-default');
		}
	}
	
	function EliminarParte(id){
		$("#TbPartes tr#"+id).remove();
		$('#myModal').modal('hide');
	}

	function eliminar_all_partes(){
		$(".CheckboxParte").each(function (index) { 
		   if($(this).is(':checked')){
			   $('#TbPartes tr#'+this.id.replace('CheckboxParte-','')).remove();
		   }
		});
		$('#CheckboxAllParte').prop("checked", false);
		$('#myModal').modal('hide');
	}

	function sortTable(n) {
		var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
		table = document.getElementById("TbPartes");
		switching = true;
		// Set the sorting direction to ascending:
		dir = "asc";
		/* Make a loop that will continue until
		no switching has been done: */
		while (switching) {
			// Start by saying: no switching is done:
			switching = false;
			rows = table.rows;
			/* Loop through all table rows (except the
			first, which contains table headers): */
			for (i = 1; i < (rows.length - 1); i++) {
				// Start by saying there should be no switching:
				shouldSwitch = false;
				/* Get the two elements you want to compare,
				one from current row and one from the next: */
				x = rows[i].getElementsByTagName("td")[n];
				y = rows[i + 1].getElementsByTagName("td")[n];
		
				/* Check if the two rows should switch place,
				based on the direction, asc or desc: */
				if (dir == "asc") {
					if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
						// If so, mark as a switch and break the loop:
						shouldSwitch = true;
						break;
					}
				} else if (dir == "desc") {
					if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
						// If so, mark as a switch and break the loop:
						shouldSwitch = true;
						break;
					}
				}
			}

			if (shouldSwitch) {
				/* If a switch has been marked, make the switch
				and mark that a switch has been done: */
				rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
				switching = true;
				// Each time a switch is done, increase this count by 1:
				switchcount ++;
			} else {
				/* If no switching has been done AND the direction is "asc",
				set the direction to "desc" and run the while loop again. */
				if (switchcount == 0 && dir == "asc") {
					dir = "desc";
					switching = true;
				}
			}
		}
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);