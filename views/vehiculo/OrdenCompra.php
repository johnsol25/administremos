<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Activo */

// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r($datos['permisos']);die;
// echo "<pre>";print_r($datos['productos']);die;

$fecha_cierre =  isset($datos['fecha_cierre'])?'EL DÍA '.explode(' ', $datos['fecha_cierre'])[0]:NULL;

if(isset($datos['data_estados'])){
	foreach ($datos['data_estados'] as $key => $value) {
		if($value['id_estado'] == Yii::$app->params['estado_planeacion']){
			$planeador = !empty($value['firma'])?$value['firma']:null;
			$empleado_planeador = $value['empleado'];
		}

		if($value['id_estado'] == Yii::$app->params['estado_ejecucion'] && $value['aprobada']){
			$aprobador = !empty($value['firma'])?$value['firma']:null;
			$empleado_aprobador = $value['empleado'];
		}

		if($value['id_estado'] == Yii::$app->params['estado_cierre'] && $value['aprobada']){
			$cerrador = !empty($value['firma'])?$value['firma']:null;
			$empleado_cerrador = $value['empleado'];
		}
	}
}
?>
<style type="text/css">
	#formatoSolicitud {
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.3em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}

	.editable{
		background-color: #F9F9F9;
		font-style: italic;
		width: 100%;
		line-height: 1.42857143;
		border: 1px solid #ccc;
		border-radius: 4px;
		background-image: none;
		padding: 3px 3px;
		color: #555;
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.35em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}

	.titulo_proceso{
		border-top: 1px solid #ccc;
	}

	.imagen{
		max-width: 150px;
		max-height: 100px;
	}

	.contenedor-imagen {
		width: 150px;  /* Ancho del contenedor */
		height: 50px; /* Altura del contenedor */
		overflow: hidden; /* Ocultar partes de la imagen que se salen del contenedor */
	}

	.imagen-redimensionada {
		width: 100%;
		height: 100%;
		object-fit: cover; /* Puede ser cover, contain, etc. */
	}
</style>
<body>
<div class="text-right">
	<button type="button" onclick="imprimir()" class="btn btn-info"><span class='glyphicon glyphicon-print'></span> Imprimir</button>
	<?php if(isset($datos['permisos'][2]) || isset($datos['permisos'][3])){?>
		<?php if($datos['productos'] /*&& $datos['orden_trabajo']['id_estado'] == 4*/){ ?>
			<button type="button" onclick="guardar_oc()" class="btn btn-primary"><span class='glyphicon glyphicon-floppy-saved'></span> Guardar / Cerrar</button>
		<?php }else{?>
			<button type="button" data-dismiss="modal" class="btn btn-primary"><span class=''></span>Cerrar</button>
		<?php }?>
	<?php }else{?>
		<button type="button" onclick="javascript:$('#divImpresion').remove();" class="btn btn-default" data-dismiss="modal" aria-hidden="true"><span class='glyphicon glyphicon-exit'></span> Cerrar</button>
	<?php }?>
</div><br>
<div id = "errorplaneacion" class="alert alert-danger hide" role="alert"></div>

<div style="overflow-x:hidden;">
	<div id="formatoSolicitud" name="formatoSolicitud">
		<?php if($datos['doc_existente'] == 'N'){?>
			<div class="alert alert-warning text-left" role="alert">
				<label>
					<span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
					<b>Este documento no ha sido generado.</b>
				</label>
			</div>
		<?php }?>

		<table id="" class="table table-bordered" border="1" width="100%">
			<tr>
				<td width="20%">
					<div class="contenedor-imagen">
						<img class="imagen-redimensionada" style="width: 150px;height: 50px;overflow: hidden;" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>">
					</div>
				</td>
				<td align="center">
				  	<table id="dataempresa" width="100%" border="0">
				  		<tr>
				  			<th colspan="2"><h4 align="center"><?=Yii::$app->user->identity->descripcion_empresa?></h4></th>
				  		</tr>
				  		<tr>
				  			<td align="left" width="50%"><b>NIT.</b> <?=Yii::$app->user->identity->identificacion_empresa?></td>
				  			<td align="left"><b><em>ORDEN SERVICIO # <?=$datos['empresa']['orden_compra']?></b></em></td>
				  		</tr>
				  		<tr>
							<td align="left"><b>CIUDAD </b><?=strtoupper(Yii::$app->user->identity->ciudad_empresa)?></td>
							<td align="left"><b>DIR </b><?=Yii::$app->user->identity->direccion_empresa?></td>
				  		</tr>
				  		<tr>
				  			<td align="left" colspan="2"><b>TEL </b><?=Yii::$app->user->identity->telefono_empresa?> - <?=Yii::$app->user->identity->celular_empresa?></td>
				  		</tr>
				  	</table>
				</td>
			</tr>
		</table>
		<table id="" class="table table-bordered" border="1" width="100%">
			<tr>
				<th width="50%"><center>DATOS PROVEEDOR</center></th>
				<th width="50%"><center>DATOS ENTREGA</center></th>
			</tr>
			<tr>
				<td>
					<table width="100%">
						<tr><td align="left"><b>EMPRESA</b></td><td align="left"><?=$datos['proveedor']['empresa']?></td></tr>
						<tr><td align="left"><b>CONTACTO</b></td><td align="left"><?=$datos['proveedor']['contacto']?></td></tr>
						<tr><td align="left"><b>DIRECCIÓN</b></td><td align="left"><?=$datos['proveedor']['direccion']?></td></tr>
						<tr><td align="left"><b>NIT</b></td><td align="left"><?=$datos['proveedor']['nit']?></td></tr>
						<tr><td align="left"><b>TELEFONO</b></td><td align="left"><?=$datos['proveedor']['telefono']?></td></tr>
						<tr><td align="left"><b>CIUDAD</b></td><td align="left"><?=$datos['proveedor']['ciudad']?></td></tr>
						<tr><td align="left"><b>EMAIL</b></td><td align="left"><?=$datos['proveedor']['correo_electronico']?></td></tr>
					</table>
				</td>
				<td>
					<table width="100%">
						<tr><td align="left"><b>FECHA</b></td><td align="left"><?=$datos['datos_entrega']['fecha']?></td></tr>
						<tr><td align="left"><b>CONTACTO</b></td><td align="left"><?=$datos['datos_entrega']['contacto']?></td></tr>
						<tr><td align="left"><b>VEHICULO</b></td><td align="left"><?=$datos['datos_entrega']['vehiculo']?></td></tr>
						<tr><td align="left"><b>DIRECCIÓN</b></td><td align="left"><?=$datos['datos_entrega']['dirección']?></td></tr>
						<tr><td align="left"><b>CIUDAD</b></td><td align="left"><?=$datos['datos_entrega']['ciudad']?></td></tr>
						<tr><td align="left"><b>TELEFONO</b></td><td align="left"><?=$datos['datos_entrega']['telefono']?></td></tr>
					</table>	
				</td>
			</tr>
			<tr>
				<td align="left"><b>FORMA PAGO</b>&nbsp;&nbsp;&nbsp;&nbsp;<?=$datos['proveedor']['forma_pago']?></td>
				<td></td>
			</tr>
			<tr>
				<th colspan="4"><center>DETALLE DEL SERVICIO</center></th>
			</tr>
			<tr>
				<td colspan="4">
					<table id="tablaProductos" class="table table-bordered" width="100%" border="1">
						<tr>
							<td align="center"><b>TAREA GENERADA</b></td>
							<td align="left"><b>DESCRIPCIÓN</b></td>
							<td align="center" width="10%"><b>CANTIDAD</b></td>
							<td align="center" width="15%"><b>PRESENTACIÓN</b></td>
							<td align="center" width="15%"><b>VALOR UNITARIO</b></td>
							<td align="center" width="15%"><b>VALOR TOTAL</b></td>						
						</tr>
						<?php
							$suma = 0;
							if($datos['productos']){
								foreach($datos['productos'] as $key => $value) {
									?>
										<tr>
											<td align="center" width="10px"><?=$value['tarea_generada']?></td>
											<td align="left"><?=$value['parte']?></td>
											<td align="center"><span id="cantidad_parte-<?=$value['id_parte']?>" name="cantidad_parte-<?=$value['id_parte']?>" class="text-center"><?=$value['cantidad'];?></span></td>
											<td><?=$value['sistema_medida']?></td>
											<td align="center">
												<table style="width:auto" class="TblvalorEditable">
													<tr>
														<td>$&nbsp;</td>
														<td>
															<?php if(isset($datos['permisos'][2]) || isset($datos['permisos'][3]) /*&& $datos['orden_trabajo']['id_estado'] == 4*/){?>
																<input type="text" id="valor_parte-<?=$value['id_parte']?>" name="valor_parte-<?=$value['id_parte']?>" data-idpartemarca="<?=$value['id_parte_marca']?>" class="valor_parte text-center editable" style="width:100% !important;" value="<?=number_format($value['valor'])?>" onkeyup="formato_numero(this); calcularTotalParte(<?=$value['id_parte']?>)" onchange="formato_numero(this); calcularTotalParte(<?=$value['id_parte']?>)">
															<?php }else{
																echo number_format($value['valor']);
															}?>
														</td>
														<?php if(isset($datos['permisos'][2]) || isset($datos['permisos'][3])){?>
															<td>
																<span class="btn btn-xs btn-success btn-guardar-precio" onclick="guardarPrecio(<?=$value['id_parte_marca']?>)" data-toggle="tooltip" data-html="true" data-placement="top" data-original-title="<label>Guardar o actualizar valor parte</label>">
																	<span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span>
																</span>
															</td>
														<?php }?>
													</tr>
												</table>
											</td>
											<td align="center">$<span id="total_parte-<?=$value['id_parte']?>" name="total_parte-<?=$value['id_parte']?>" class="total_parte text-center"><?=(number_format($value['valor']*$value['cantidad']))?></span></td>
										</tr>
									<?php
									$suma+= $value['valor']*$value['cantidad'];
								}
								$iva = isset($datos['iva'])?$datos['iva']:0;
								$descuento = isset($datos['descuento'])?$datos['descuento']:0;
								$total = $suma+$iva-$descuento;
								$observaciones = isset($datos['observacion'])?$datos['observacion']:'Sin observaciones';
							}else{
								?>
								<tr>
									<td colspan="5" align="center">
										<div class="alert alert-danger text-center" role="alert">
											<h4><label>
												<span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
												<b>Debe agregar partes o productos.</b>
											</label></h4>
										</div>
									</td>
								</tr>
								<?php
							}
						?> 
						<tr>
							<td colspan="3" rowspan="5">
								<?php if((isset($datos['permisos'][2]) || isset($datos['permisos'][3])) && $datos['orden_trabajo']['id_estado'] == 4){?>
									<textarea id="observaciones" name="observaciones" class="editable" style="width:100% !important; height:140px !important;" placeholder="Observaciones"><?=$observaciones?></textarea>
								<?php }else{
									echo (empty($observaciones))?'Sin observaciones':$observaciones;
								}?>
							</td>
						</tr>
						<tr><td><b>SUBTOTAL</b></td><td align="center"><span id="subtotal" name="total" class="text-center">$<?=number_format($suma)?></span></td></tr>
						<tr>
							<td><b>IVA</b></td>
							<td align="center">
								<table style="width:auto" class="TblvalorEditable">
									<tr>
										<td>$&nbsp;</td>
										<td>
											<?php if(isset($datos['permisos'][2]) || isset($datos['permisos'][3])){?>
												<input type="text" id="IVA" name="IVA" class="text-center editable" style="width:100% !important;" value="<?=number_format($iva)?>" onkeyup="formato_numero(this); calcularTotal()" onchange="formato_numero(this); calcularTotal()">
											<?php }else{
												echo number_format($iva);
											}?>
										</td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td><b>DESCUENTO</b></td>
							<td align="center">
								<table style="width:auto" class="TblvalorEditable">
									<tr>
										<td>$&nbsp;</td>
										<td>
											<?php if((isset($datos['permisos'][2]) || isset($datos['permisos'][3])) /*&& $datos['orden_trabajo']['id_estado'] == 4*/){?>
												<input type="text" id="DESCUENTO" name="DESCUENTO" class="text-center editable" style="width:100% !important;" value="<?=number_format($descuento)?>" onkeyup="formato_numero(this); calcularTotal()" onchange="formato_numero(this); calcularTotal()">
											<?php }else{
												echo number_format($descuento);
											}?>
										</td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td><b>TOTAL</b></td>
							<td align="center"><span id="total" name="total" class="text-center">$<?=number_format($total)?></span>
							</td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan="4">
					<table id = "Tfirmas" width="100%" border="0" style="font-size: 0.9em">
		                <tr class="text-center">
		                    <td width="25%">
								<center>
									<div class="contenedor-imagen">
										<?php if($datos['creador']['firma']){?>
											<img src="data:image/png;base64,<?=$datos['creador']['firma']?>" class="imagen imagen-redimensionada">
										<?php }?>
									</div>
								</center>
		                    </td>
		                    <td width="25%">
								<center>
									<div class="contenedor-imagen">
										<?php if(isset($planeador)){?>
											<img src="data:image/png;base64,<?=$planeador?>" class="imagen imagen-redimensionada">
										<?php }?>
									</div>
								</center>
		                    </td>
		                    <td width="25%">
		                        <!-- http://www.contadordecaracteres.info/codificador-base64-online-para-incrustar-imagenes-html-css -->
								<center>
									<div class="contenedor-imagen">
										<?php if(isset($aprobador)){?>
											<img src="data:image/png;base64,<?=$aprobador?>" class="imagen imagen-redimensionada">
										<?php }?>
									</div>
								</center>
		                	</td>
		                	<td width="25%">
								<center>
									<div class="contenedor-imagen">
										<?php if(isset($cerrador)){?>
											<img src="data:image/png;base64,<?=$cerrador?>" class="imagen imagen-redimensionada">
										<?php }?>
									</div>
								</center>
		                    </td>
		                </tr>
		                <tr class="text-center">
		                    <td class="titulo_proceso" width="25%">
		                    	<b>CREADO POR</b><br>
		                    	<?=$datos['creador']['nombre'];?>
								<p><em><?=$datos['creador']['fecha']?></em></p>
		                    </td>
		                    <td class="titulo_proceso" width="25%">
		                    	<b>PLANEADOR</b><br>
		                    	<?=$empleado_planeador;?>
								<p><em><?=$datos['ultima_planeacion']?></em></p>
		                    </td>
		                    <td class="titulo_proceso" width="25%">
		                    	<b>APROBADO POR</b><br>
		                    	<?=$empleado_aprobador;?>
								<p><em><?=$datos['ultima_ejecucion']?></em></p>
		                	</td>
		                	<td class="titulo_proceso" width="25%">
								<b>RECIBÍ A SATISFACCIÓN. <?=$fecha_cierre?></b><br>
		                    	<?=$empleado_cerrador;?>
								<p><em><?=$datos['primer_cierre']?></em></p>
		                    </td>
		                </tr>
		            </table>
				</td>
			</tr>
		</table>
	</div>
	<div style="text-align: right;"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
</div>
</body>
<script type="text/javascript">
	$(function() {
		$('[data-toggle="tooltip"]').tooltip();
	});

	function guardarPrecio(id_parte_marca){
		// console.log(id_parte_marca)
		// console.log($('input[data-idpartemarca="'+id_parte_marca+'"]').val())

		if($('input[data-idpartemarca="'+id_parte_marca+'"]').val()){
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Fguardarvalorpartesegunfabricante'?>',
				type: 'post',
				dataType: "json",
				async: false,
				data: {
					'id_parte_marca': id_parte_marca,
					'valor': $('input[data-idpartemarca="'+id_parte_marca+'"]').val(),
				},
				success: function (data) {
					// console.log(data);
					alert(data.msg);
				}
			});	
		}else{
			alert('Digite al valor de la parte a guardar');
			$('input[data-idpartemarca="'+id_parte_marca+'"]').focus();
			return false;
		}
	}

	function calcularTotalParte(id_parte){
		var valor_parte = ($('#valor_parte-'+id_parte).val())?parseFloat($('#valor_parte-'+id_parte).val().replace(/,/g, '')):0;
		var cantidad_parte = ($('#cantidad_parte-'+id_parte).html())?parseFloat($('#cantidad_parte-'+id_parte).html().replace(/,/g, '')):0;

		$('#total_parte-'+id_parte).html(cantidad_parte*valor_parte);
		calcularTotal();
	}

	function calcularTotal(){
		$('#errorplaneacion').html();
		$('#errorplaneacion').addClass('hide');

		var suma = 0;
		$('#tablaProductos .total_parte').each(function() {
			suma+=parseFloat($(this).html().replace(/,/g, ''));
		});

		$("#subtotal").html(parseFloat(suma));

		iva = ($("#IVA").val())?parseFloat($("#IVA").val().replace(/,/g, '')):0;
		descuento = ($("#DESCUENTO").val())?parseFloat($("#DESCUENTO").val().replace(/,/g, '')):0;
		$("#total").html(parseFloat(suma)+iva-descuento);
		$("#total").css('background-color','').css('color','').css('font-weight','');
		if(parseFloat(suma)+iva-descuento < 0){
			$("#total").css('background-color','red').css('color','white').css('font-weight','900');
			$('#errorplaneacion').html('<label><b>Error!</b> El valor total de la orden no puede ser negativo</label>');
			$('#errorplaneacion').removeClass('hide');
		}
	}

	function guardar_oc(){
		iva = ($("#IVA").val())?parseFloat($("#IVA").val().replace(/,/g, '')):0;
		descuento = ($("#DESCUENTO").val())?parseFloat($("#DESCUENTO").val().replace(/,/g, '')):0;

		var suma = 0;
		var array_valor_productos = {};
		var p = 0;
		$('#tablaProductos .valor_parte').each(function() {
			suma+=parseFloat($(this).val().replace(/,/g, ''));
			array_valor_productos[p++] = parseFloat($(this).val().replace(/,/g, ''));
		});	

		if(parseFloat(suma)+iva-descuento < 0){
			$('#errorplaneacion').html('<label><b>Error!</b> El valor total de la orden no puede ser negativo</label>');
			$('#errorplaneacion').removeClass('hide');
			return false;
		}

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardaroc'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
				'datos': <?=json_encode($datos)?>,
				'iva' :iva, 
				'descuento':descuento,
				'valor_productos': JSON.stringify(array_valor_productos),
				observaciones: $('#observaciones').val(),
			},
            success: function (data) {// console.log(data);
                $.each(data, function( index, value ) {
                	if(data.success == 1){
		        		$('#formato').modal('hide');
		        		lanzaRespuesta('<label>Orden Servicio</label>', data);	
						$('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>');
					}
                });
            }
        });
	}

	function imprimir(){
		$(".btn-guardar-precio").hide();

		$('body').append('<div id="divImpresion" class = "container">'+$("#formatoSolicitud").html()+'</div>');
		$("#divImpresion #Ttareas").css('font-size','0.7em');
		$("#divImpresion #tareas").css('font-size','1.1em');

		$("#divImpresion #dataempresa").css('border-color','white').css('border-style','hidden');
		$("#divImpresion #dataempresa td").css('border-color','white').css('border-style','hidden');

		$("#divImpresion #tareas tbody").css('height','100%').css('overflow-y','hidden');
		$("#divImpresion #tareas").css('width','100%');
		$('#divImpresion #tareas thead th').removeAttr("width");
		$('#divImpresion #tareas tbody td').removeAttr("width");
		$('#divImpresion #tareas tbody').css('display','');

		$('#divImpresion #tareas thead th').attr('width','50%');
		$('#divImpresion #tareas tbody td').attr('width','50%');
		$("#divImpresion #tareas #ejecucion #Tfirmas").css('text-align','center');

		var contenido = document.getElementById('divImpresion').innerHTML;
		var ventimp = window.open(' ','popimpr');

		ventimp.document.open();
		ventimp.document.write('<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"');
		ventimp.document.write('"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">');
		ventimp.document.write('<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">');
		ventimp.document.write('<head>');
		ventimp.document.write('<style type="text/css">');
		ventimp.document.write('body {margin:0px;text-transform: <?=Yii::$app->params['tipo_letra']?> !important;}');
		ventimp.document.write('table, th, td{border:1px solid #ddd;border-collapse: collapse; font-size:0.95em;}');

		ventimp.document.write('table, th, td .editable{text-align: center;border:0px solid transparent;text-transform: <?=Yii::$app->params['tipo_letra']?> !important;}');
		// ventimp.document.write('table, th, td table.TblvalorEditable{text-align: center;border:0px solid transparent !important}');

		ventimp.document.write('div.contenedor-imagen{width: 150px;height: 50px;overflow: hidden;}');
		ventimp.document.write('img.imagen-redimensionada{height: 100%;width: 100%;object-fit: cover;}');

		ventimp.document.write('</style>');

		ventimp.document.write('</head><body><center>');
		ventimp.document.write(contenido);
		ventimp.document.write('</center></body></html>');

		ventimp.document.close();
		ventimp.print();
		ventimp.close();

		ventimp.onunload = function() {
			$(".btn-guardar-precio").show();
		}
	}
</script>