<?php
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;

// echo "<pre>array_partes ";print_r($array_partes);  die;
// die('proceso = '.$proceso);
	$integracion = (isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])) || (isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa']));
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

    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4><label>VER DOCUMENTO</label></h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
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
						<?php if($proceso != 'ejecucion0'){?>
							<input type = 'checkbox' id = "CheckboxAllParte" style = '' data-toggle="tooltip" data-placement="bottom" data-html="true" title="<label>Marcar todas las parte</label>">
						<?php }?>
					</th>
				</tr>
			</thead>
			<tbody>
				<?php 
					$fuente = null;
					if(!is_array($array_partes)){
						echo $array_partes;
					}else{
						// Si viene sin información. Es decir no tiene partes asociadas
						if(isset($array_partes['fuente_datos'])){
							$fuente = $array_partes['fuente_datos'];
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
										<label><?=$icono.' <label for="nombre_parte">'.trim($data['nombre'])?></label>
										<?php
											echo Html::button("<h5><span class='glyphicon glyphicon-eye-open text-primary'></span></h5>",
												[
												'class'=>'btn btn-xs text-black',
												'onclick' => "verdocumento('$data[imagen]')",
												'data-toggle'=>'tooltip',
												'data-html'=>'true',
												'data-placement'=>'right',
												'title' => '<label>Ver Imagen parte</label>', 
												'style' => 'border:0; background:transparent',
											]);
										?>
									</td>
									<td class = "<?=$color?> text-black text-center" title = "">
										<?=Html::label($cantidad, 'cantidad_inventario_'.$key, ['class' => 'form-control']);?>
									</td>
									<td class = "<?=$color?> text-black text-center" title = "">
										<label class = "form-control" for="cantidad_caracterizacion"><?=$data['cantidad_caracterizacion']?></label>
									</td>
									<td class = "<?=$color?> text-center">
										<?php 
											if($proceso == 'planeacion'){
												echo Html::textInput('cantidad_planeacion_'.$key, number_format($data['cantidad_planeacion'],1), [
													"id" => "cantidad_planeacion_".$key,
													"class" => "form-control text-center",
													"onkeyup" => "formato_numero(this);",
													"onchange" => "formato_numero(this);",
													"placeholder" => ""
												]);
											}else{
												echo Html::label(number_format($data['cantidad_planeacion'],1), 'cantidad_planeacion', ['class' => 'form-control']);
											}
										?>
									</td>
									<td class = "<?=$color?> text-center">
										<?php 
											if($proceso == 'programacion'){
												$cantidad_programacion = $data['cantidad_programacion'];
												if($data['proceso'] != $proceso){
													$cantidad_programacion = $data['cantidad_caracterizacion'];
												}

												echo Html::textInput('cantidad_programacion_'.$key, number_format($cantidad_programacion,1), [
													"id" => "cantidad_programacion_".$key,
													"class" => "form-control text-center",
													"onkeyup" => "formato_numero(this);",
													"onchange" => "formato_numero(this);",
													"placeholder" => ""
												]);
											}else{
												echo Html::label(number_format($data['cantidad_programacion'],1), 'cantidad_programacion', ['class' => 'form-control']);
											}
										?>
									</td>
									<td class = "<?=$color?> text-center">
										<?php 
											if($proceso == 'ejecucion'){
												$cantidad_ejecucion = $data['cantidad_ejecucion'];
												// if($data['proceso'] != $proceso){
													// $cantidad_ejecucion = $data['cantidad_caracterizacion'];
												// }

												echo Html::textInput('cantidad_ejecucion_'.$key, number_format($cantidad_ejecucion,1), [
													"id" => "cantidad_ejecucion_".$key,
													"class" => "form-control text-center",
													"onkeyup" => "formato_numero(this);",
													"onchange" => "formato_numero(this);",
													"placeholder" => ""
												]);
											}else{
												echo Html::label(number_format($data['cantidad_ejecucion'],1), 'cantidad_ejecucion', ['class' => 'form-control']);
											}
										?>
									</td>
									<td class = "<?=$color?> text-center">
										<?php 
											if($proceso == 'cierre'){
												echo Html::textInput('cantidad_cierre_'.$key, number_format($data['cantidad_cierre'],1), [
													"id" => "cantidad_cierre_".$key,
													"class" => "form-control text-center",
													"onkeyup" => "formato_numero(this);",
													"onchange" => "formato_numero(this);",
													"placeholder" => ""
												]);
											}else{
												echo Html::label(number_format($data['cantidad_cierre'],1), 'cantidad_cierre', ['class' => 'form-control']);
											}
										?>
									</td>
									<td class = "<?=$color?> text-center">
										<?php if($proceso != 'ejecucion0'){?>
											<span class="classParte glyphicon glyphicon-remove text-danger" data-toggle="tooltip" data-placement="bottom" data-html="true" title="<label>Eliminar Parte</label>" id = "<?=$key?>"></span>
											<input type = 'checkbox' id = "CheckboxParte-<?=$key?>" class = "CheckboxParte" style = "position: relative;top: -8px;" data-toggle="tooltip" data-placement="bottom" data-html="true" title="<label>Marcar Parte</label>">
										<?php } ?>
									</td>
								</tr>
								<?php
								$fuente = $data['fuente_datos'];
							}
						}
					}
				?>
			</tbody>
		</table>
		<?php
			if($array_partes){
				if(($integracion?$integracion:'0') == '1'){
					if($fuente == '0'){
						$nombre_sistema = 'Advertencia. Información consultada de <em>Sistema administremos</em>';
						$class = 'label label-warning';
					}else{
						$nombre_sistema = 'Información consultada de <em>'.Yii::$app->params['sistema_integrado'][$fuente].'</em>';
						$class = 'label label-info';
					}

					echo '<h5><span class="'.$class.'"><label>'.$nombre_sistema.'</label></span></h5>';
				}
			}
		?>
	</div>
</div>
<?php  
	$lista_partes_agregadas = $array_partes;
	if (isset($lista_partes_agregadas['fuente_datos'])) {
		unset($lista_partes_agregadas['fuente_datos']);
	}

	$scheme = isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http';
	$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
?>
<script type="text/javascript">
	var titulo_informacion_parte = '<label>Eliminar Parte Tarea</label>';
	var lista_partes_agregadas = <?php echo json_encode($lista_partes_agregadas); ?>;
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

	//recibe nombre documento
	function verdocumento(nombre){
		if(!nombre){
			data = [];
			data['success'] = 0;
			data['msg'] = '<label>La parte no tiene imagen agregada</label>';
			lanzaRespuesta('<label>Eliminar partes tarea</label>',data);
			return false;
		}

        var url ='<?=Yii::$app->request->baseUrl?>'+'/uploads/partes/iconos/'+nombre;
        // $("#visor").remove();
        // $("#visor_pdf").remove();
		$("#bodyvisor_archivo").html('');

		var ext = nombre.split('.');
		// ahora obtenemos el ultimo valor despues el punto
		// obtenemos el length por si el archivo lleva nombre con mas de 2 puntos
		ext = ext[ext.length-1].toLowerCase();

		switch (ext) {
			case 'pdf':
				if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
					console.log('Esto es un dispositivo móvil');
					$("#bodyvisor_archivo").append('<label><a href="'+url+'" target = "_blank">Si no se muestra la imagen click aca</a></label>');
					var url = '<?= $scheme ?>://<?= $host ?>' + url;
					$("#bodyvisor_archivo").append('<iframe src="https://docs.google.com/gview?url='+url+'&embedded=true" width="100%" height="500" frameborder="0"></iframe>');
				}else{
					$("#bodyvisor_archivo").append('<embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>');
					$("#visor_pdf").attr("src", url);
				}
				break;
			case 'png': case 'jpg': case 'gif': case 'tiff':
				$("#bodyvisor_archivo").append('<img id="visor" name="visor" style="height: 100%; width: 100%">');
				$("#visor").attr("src", url);
				break;
			default:
				$("#bodyvisor_archivo").append('<embed id="visor_pdf" type="application/pdf" style="height: 1px; width: 1%"/>');
				$("#bodyvisor_archivo").append('<div class="alert alert-success"><h2><span class="glyphicon glyphicon-download"></span>&nbsp<label>El archivo fue descargado.</label></h2></div>');
				
				$("#bodyvisor_archivo").append('<label><em><u><a href = "'+url+'" class="text-danger">Si el archivo no se descargo dar click acá</a></u></label></em>');
				$("#visor_pdf").attr("src", url);
			break;
		}

        $("#visor_archivo").modal('show');	
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);