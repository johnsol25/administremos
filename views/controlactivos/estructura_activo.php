<?php

use yii\widgets\ActiveForm;
// use yii\helpers\Html;

// use kartik\grid\GridView;
// use yii\helpers\Url;
// use yii\bootstrap\Modal;
// use kartik\file\FileInput;


// echo "<pre>configuracion ";print_r($configuracion);die;
$array_ejes = [];
$fig_eje = 'glyphicon glyphicon-minus';
$error_configuracion = null;

$celdasxfila = 5;
$eje_simple =  ['2'=>0,'4'=>1];
$eje_dual = ['1'=>0,'2'=>1,'4'=>2,'5'=>3];

$agrupador = null;

if(isset($configuracion['ejes'])){
	foreach ($configuracion['ejes'] as $key => $data_eje) {
		// echo "EJE: ".$data_eje['text']." = ".$data_eje['tipo_pacha']."<br>";

		// echo "<pre>";print_r($data_eje['agrupador']);

		$eje = [];
		$data_llantas = [];
		if(isset($data_eje['children']) && is_array($data_eje['children'])){
			$data_llantas = $data_eje['children'];
		}

		for ($i=1, $i<>3; $i<=$celdasxfila; $i++) {
			if($i==3){ //Posicion EJE
				$eje[$i] = $data_eje; 
				unset($eje[3]['children']); //Posición eje
			}else{
				if($data_eje['tipo_pacha'] == 1){// Eje simple
					if(isset($eje_simple[$i])){
						$eje[$i] = isset($data_llantas[$eje_simple[$i]])?$data_llantas[$eje_simple[$i]]:null;
					}else{
						$eje[$i] = null;
					}
				}else{
					if(isset($eje_dual[$i])){
						$eje[$i] = isset($data_llantas[$eje_dual[$i]])?$data_llantas[$eje_dual[$i]]:null;
					}else{
						$eje[$i] = null;
					}
				}
			}
		}

		if($agrupador && $agrupador != $data_eje['agrupador']){
			$array_ejes[] = 'id_agrupador-'.$data_eje['agrupador'];
		}
		$agrupador = $data_eje['agrupador'];

		$array_ejes[] = $eje;   
	}
}else{
	$error_configuracion = 'No se han creado ejes al activo';
}
// echo "<pre>";print_r($array_ejes);die;
$icono_llanta = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['llanta'];

?>
<style type="text/css">
    li.active { 
        color:#fff;
        font-weight:bolder;
        background: #4CB748 !important; 
    }

    .titulo_bodega{
        height: 31px;
        border-left: 1px solid gray;
        border-top: 1px solid gray;
        background-color: #F7F5FA;
    }


    .llanta:hover {
        color: #337AB7;
        cursor: pointer;
        border: 1px groove #CE0C22;
        background-color:#FDF101;
        outline:none;
        transition: all 0.35s ease-in-out;
        -webkit-transition: all 0.35s ease-in-out;
        -moz-transition: all 0.35s ease-in-out;
    }

    .label-llanta{
        display: block;
        position: relative;
        top: -3px;
        width: 50px;
        color: #2E2E2E;
        font-size: 0.75em;
        font-weight: 700;
    }

    .icono_llanta{
        width: 30px;
        height: 30px;
        top: -4px;
        position: relative;
    }
	
    .posicion_componente {
        display:flex;
        justify-content: center;
        border: 1px solid gray;
        list-style-type: none;
        padding: 5px;
        min-height: 60px;
        max-height: 140px;
        overflow: auto;
    }

    .posicion_componente li{
        background-color: #C6C7C9;
        border: 1px solid #808080; 
        height: 61px;
        font-size: 220%;
        margin-top: -2px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        padding: 5px;
        float: left; 
        list-style: none;
        margin-right: 0.4rem;
        font-weight: 700;
    }

    .label-componente{
        display: block;
        position: relative;
        top: -3px;
        width: 50px !important;
        color: #2E2E2E;
        font-size: 0.6em;
        width: 40px;
    }
	
    .posicion {
        border: 1px dashed gray;
        height: 60px;
        width: 50px;
        list-style-type: none;
        display:flex;
        justify-content: center;
    }

    .posicion li{
        background-color: #C6C7C9;
        border: 1px solid #808080; 
        height: 61px;
        font-size: 220%;
        margin-top: -2px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        padding: 5px;
        float: left; 
        list-style: none;
        margin-right: 4rem;
    }

    .bodega {
        border: 1px solid gray;
        list-style-type: none;
        padding: 5px;
        min-height: 60px;
        max-height: 200px;
        overflow: auto;
    }

    .bodega li {
        border: 1px solid #808080;
        color: #2E2E2E;
        max-height: 60px;
        margin-top: 2px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        font-size: 250%;
        padding: 5px;
		top: -4px;
    }

    .entransito{
        background-color: #000;
        border-radius: 4px;
        background-image: linear-gradient(#fff, #ccc);
    }

</style>
<div class = "col-md-12 col-xs-12">
	<!-- PINTAR ESTRUCTURA VEHICULO -->
	<div class="row text-center">
		<?php
			foreach ($lista_activos_bodegas as $key => $value) {
				// Se obtiene la bodega activo 
				if(isset($value['vehiculo'])){
					$id_bodega = $value['id'];
					$id_bodega_piso = $value['id'].'P';// Id para la bodega piso que sera bodega de apoyo
				}
			}

			if(isset($configuracion['hijos'])){
				?>
					<!-- TITULO BODEGA VEHICULO -->
					<div class="col-md-12 col-xs-12 text-center titulo_bodega" style = "border-right: 1px solid gray;">
						<h5 class="text-center" style="position: relative; top: -6px"><span class="glyphicon glyphicon-stop"></span> <label><?=$activo_elegido?></label></h5>
					</div>
				
					<!-- SE CREA BODEGA PARA OTROS COMPONENTES -->
					<div class="col-md-12 col-xs-12 text-center" style="border: 1px solid gray;">
						<center>
							<label id="labelComponentes" class="text-center" style="top: 5px; position: relative;">OTROS COMPONENTES</label>
							<?php
								$info_pos = '';
								$componente = '';$componente_descartados = '';
								foreach ($configuracion['hijos'] as $key => $value) {
									// echo "<pre>";print_r($value['id']);die;
									// echo "->";$array_componentes[$value['id']];
									if(isset($value['icono']))
										$icono_parte = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.$value['icono'];
									else
										$icono_parte = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/sin-icono.png';

									$info_pos = "<b>Posición:</b> ".$value['text'];
									// Si hay activo cargado
									if($value['codigo'] && $value['rotacion'] == 1){
										$style = '';$style_label = '';
										if($value['activate'] == 0){
											$style = "style = 'background: #840002; color: #FFFFFF;'";
											$style_label = "style = 'color: #FFFFFF;'";
										}
										$componente.= "<li id='".$value['id_activo']."' name='".$value['codigo']."' class='glyphicon llanta' placeholder='".$value['codigo']."' title='información activo' data-toggle='popover' data-placement='top' data-trigger='hover' data-content='<b>NOMBRE</b> ".$value['text']."' data-html='true' $style onclick ='seleccionarActivo(this)' onmousedown = 'mostrarMenuSecundario(this)'><img class='icono_llanta' src='".$icono_parte."'><span class='label-componente' $style_label>".$value['codigo']."</span></li>";
									}else{
										$style = "style = 'background: #ffffff; color: #000;'";
										$style_label = "style = 'color: #000;'";
										$componente_descartados.= "
										<div class='glyphicon' title='información activo' data-toggle='popover' data-placement='top' data-trigger='hover' data-content='<b>NOMBRE:</b> ".$value['text']."<br/><b>ROTACIÓN:</b> NO' data-html='true' $style>
											<img class='icono_llanta' src='".$icono_parte."'><span class='label-componente' $style_label>".$value['codigo']."</span>
										</div>";
									}
								}
							?>
							<ul id="<?=$id_bodega?>" data-id="<?=$id_bodega?>" name="OTROS COMPONENTES" class="connectedSortable posicion_componente" data-zona = "posicion_componente"><?=$componente?></ul><?=$componente_descartados?>
						</center>
					</div>
				<?php
			}

			if($error_configuracion){
				if($vehiculo_consultado){
					$icono_parte = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/sin-icono.png';
					if(isset($icono))
						$icono_parte = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.$icono;

					$style = '';$style_label = '';
					if($data_activo_elegido->activate == 0){
						$style = "style = 'background: #840002; color: #FFFFFF;'";
						$style_label = "style = 'color: #FFFFFF;'";
					}

					?>
						<ul name="" class="connectedSortable posicion_componente">
							<li id='<?=$vehiculo_consultado?>' name='<?=$cod_activo_elegido?>' class='glyphicon llanta' placeholder='' title='información activo' data-toggle='popover' data-placement='top' data-trigger='hover' data-content='' data-html='true' <?=$style?>  onclick ='seleccionarActivo(this)' onmousedown = 'mostrarMenuSecundario(this)'>
								<img class='icono_llanta' src='<?=$icono_parte?>'><span class='label-componente' $style_label><?=$data_activo_elegido->codigo?></span>
							</li>
						</ul>

						<div class="col-md-12 col-xs-12" style='min-height: 125px; background-color: #C6C7C9;color: #ffffff'>
							<span class="text-center" style= "background-color: #C6C7C9">
								<label>
									<h2><b>Configuración activo.</b></h2>
									<h4><em><?=$error_configuracion?></em></h4>
									<p>
										<h6 class = "">
											<br/>Para realizar esta configuración vaya a 
											<br/><em><u><b>Control de activos - Bodegas activos - Crear bodega</b></u></em>
										</h6>
									</p>
								</label>
							</span>
						</div>
					
						<script type="text/javascript">$('#<?=$vehiculo_consultado?>').click();</script>
					<?php
					
				}else{
					?>
						<div class="col-md-12 col-xs-12 label-warning" style='min-height: 125px'>
							<h3 class="text-center"><span class="label label-warning" style="color:#000;">Para cargar configuración <br><em>Seleccione un activo de la lista</em></span></h3>
						</div>
					<?php
				}
			}else{
				// Obtener llantas del arreglo
				$array_llantas = [];
				foreach ($lista_activos_bodegas as $key => $value) {
				   if($value['id'] == $id_bodega){ 
						$array_llantas = $value['llantas'];
				   }
				}

				// Obtener id de la bodega de cada eje
				$array_bodega_eje = [];$cont=0;
				foreach ($array_ejes as $key => $value) {
					if(is_array($value)){
						foreach ($value as $id_eje => $eje) {
						   if($eje['es_eje']==1)
								$array_bodega_eje[$cont] = $eje['id_bodega'];
						}
						$cont++;
					}
				}
				?>
				<div class="col-md-12 col-xs-12">
					<div class="col-md-12 col-xs-12 text-center" style="border-left: 1px solid; border-right: 1px solid; border-color: gray;">
						<label id="labelComponentes" class="text-center" style="top: 5px; position: relative;">CONFIGURACIÓN EJES</label>
						<div class="col-md-12 col-xs-12 clearfix"></div>
						<div class="col-md-12 col-xs-12 clearfix"></div>
						<table width="100%" border="0">
							<?php
								$pos = 1;$nro_eje = 0;
								foreach($array_ejes as $key => $value) {
									if(is_array($value)){
									// echo '<br/>nro_eje = '.$nro_eje;	
									// echo "<pre>";print_r($value);

										$id_eje = $array_bodega_eje[$nro_eje];
										// Obtener llantas asignadas a las posiciones
										foreach ($configuracion['ejes'][$nro_eje]['activos_hijos'][0]['llantas'] as $id_llanta => $llanta) {
											$array_activos_posiciones[$nro_eje][$id_llanta] = $llanta;
											// echo "<pre>->";print_r($llanta['codigo'].' - '.$llanta['activate']);
										}

										?><tr><td colspan = "6"></td></tr><?php

										?><tr><?php
										$pos_in_eje = 1;
										foreach ($value as $key1 => $value1) {
											// echo "<pre>value1 = ";print_r($value1);
											?>
											   <td width="20%" align="center">
													<?php
														if($value1['es_eje']==0){
															// Si hay activo para la posicion
															$llanta = '';
															if(isset($value1['id'])){
																// $llanta = "<li id='$value1[id_activo]' name='$value1[text]' class='glyphicon llanta'><img class='icono_llanta' src='$icono_llanta'><span class='label-llanta'>$value1[text]</span></li>";
															}

															if($value[3]['tipo_pacha'] == 2 || ($value[3]['tipo_pacha'] == 1 && ($key1 == 2 || $key1 == 4))){
																?>
																	<ul id="<?=$pos?>" data-id="<?=$id_eje?>" data-vehi="<?=$id_bodega?>" data-eje= "<?=$nro_eje.'-'.$pos_in_eje?>" name="POSICIÓN <?=$pos?>" class="connectedSortable posicion" data-zona = 'posicion' placeholder="" title="información posición" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<b>NOMBRE</b> POSICION <?=$pos?>" data-html="true"><?=$llanta?></ul>
																<?php
																$pos++;
																$pos_in_eje++;
															}
														}else{
															?>
																<span class="glyphicon glyphicon-minus eje" title="información posición" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<b>NOMBRE</b> <?=$value1['text']?>" data-html="true"></span>
															<?php
														}
													?>
												</td>
											<?php
										}
										?></tr><?php
										$nro_eje++;	
									}else{
										// agrupador
										?><tr><td colspan = "6"><br/><br/><br/></td></tr><?php
									}
								}
							?>
						</table>

						<h6 style = "text-align: justify">
							<label class="text-danger" style = "text-align: justify">
								<li>Para seleccionar el activo debe hacer doble click sobre él.</li>
								<li>Dar click derecho para ver opciones.</li>
							</label>
						</h6>
					</div>
				</div>

				<!-- SE CREA BODEGA PISO -->
				<div class="col-md-12 col-xs-12 text-center">
					<center>
					<?php
					if($lista_activos_bodegas){
						foreach ($lista_activos_bodegas as $key => $value) {
							if(isset($value['piso'])){
								?>
								<ul id="<?=$value['id']?>" data-id="<?=$id_bodega?>" name="PISO" class="connectedSortable bodega entransito" data-zona = 'posicion'>
									<?php
									// echo"<pre>";print_r($value);die;
									$cantidad = 0;
									foreach ($value['llantas'] as $id_llanta => $nom_llanta) {
										if(isset($nom_llanta['icono']))
											$icono_items_bodega = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.$nom_llanta['icono'];
										else
											$icono_items_bodega = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/sin-icono.png';
										?>
											<li id="<?=$id_llanta?>" name="<?=$nom_llanta['codigo']?>" class="glyphicon llanta">
												<img class="icono_llanta" src="<?=$icono_items_bodega?>">
												<span class='label-llanta'><?=$nom_llanta['codigo']?></span>
											</li>
										<?php
										$cantidad++;
									}
									?>
								</ul>
								<?php
							}
						}
					}
					?>
						<label id="bodAux" class="text-center" style="top: -13px; position: relative;">EN TRÁNSITO</label>
					</center>
				</div>
				<?php
			}
		?>
	</div>
</div>
<script type="text/javascript">
    var array_activos_posiciones = <?php echo json_encode($array_activos_posiciones, JSON_FORCE_OBJECT)?>;
	var url_base = "<?=Yii::$app->request->BaseUrl?>/uploads/partes/iconos/";
	$(function() {
		$('[data-toggle="tooltip"]').tooltip();
		if(array_activos_posiciones){
			$.each(array_activos_posiciones, function( id_eje, eje) {
				$.each(eje, function( id_llanta, llanta) {
					if(id_eje == 0){
						posicion = id_eje+'-'+llanta['posicion'];
					}else{
						posicion = id_eje+'-'+parseInt(llanta['posicion']);
					}

					if(llanta['icono'])
						icono_llanta = url_base+'/'+llanta['icono'];
					else
						icono_llanta = url_base+'/sin-icono.png';

					// Si hay activo en la posicion
					// var datos_consulta = '"'+$value['id_activo']+'","'+$value['codigo']+'"';
					if(llanta['posicion']){
						if(llanta['activate'] == 0){
							$('ul[data-eje="'+posicion+'"]').html("<li id ='"+id_llanta+"' name = '"+llanta['codigo']+"' class='glyphicon llanta' style = 'background: #840002; color: #FFFFFF' onclick ='seleccionarActivo("+id_llanta+", "+'"'+llanta['codigo']+'"'+")' onmousedown = 'mostrarMenuSecundario(this)'><img class='icono_llanta' src='"+icono_llanta+"'><span class='label-llanta' style = 'color: #FFFFFF'>"+llanta['codigo']+"</span></li>");
						}else{
							$('ul[data-eje="'+posicion+'"]').html("<li id ='"+id_llanta+"' name = '"+llanta['codigo']+"' class='glyphicon llanta' onclick ='seleccionarActivo(this)' onmousedown = 'mostrarMenuSecundario(this)'><img class='icono_llanta' src='"+icono_llanta+"'><span class='label-llanta'>"+llanta['codigo']+"</span></li>");
						}
					}
				});
			});
		}
	});
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);