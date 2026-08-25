<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use app\models\EmpleadoRestriccion;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view fuec");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;

if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

$style_tabla="border: 1px solid #ddd; 
	width: 100%; 
	max-width: 100%; 
	margin-bottom: 0px; 
	border-spacing: 0;
	border-collapse: collapse;
";

$style_th="
	text-align: CENTER;
	padding: 5px;
	font-size:".Yii::$app->params['tamanio_letra_tabla'].";
	text-transform:".Yii::$app->params['tipo_letra']."; 
	border: 1px solid #ddd;
";

$style_td="
	padding: 5px;
	font-size:".Yii::$app->params['tamanio_letra_tabla'].";
	text-transform:".Yii::$app->params['tipo_letra']."; 
	border: 1px solid #ddd;
";
?>
<style type="text/css">
	#formatoFuec{
		width: 95%;
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
	}

    #titulo .logoSigman{
        width: 200px;
        height: 70px;
        background: #FFFFFF;
        border-radius: 2px;
        position: relative;
        top: 4px;
        padding: 1px 1px;
    }
</style>


<center>
	<div id="formatoFuec" class="col-md-12 col-xs-12">
		<div class = "col-md-12">
			<div class="col-lg-12" style="overflow-x:auto;">
				<table id="titulo" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
					<tr>
						<th style="<?=$style_td?>" colspan="3">
							<table width="100%">
								<tr>
									<td style="text-align: left">
										<img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="LOGO EMPRESA" style = "height: 50px">
									</td>
									<td style="text-align: center">
										<h3><em>Reporte de autogestión implementacion PESV año <?=$anio?></em></h3>
									</td>
								</tr>
							</table>
						</th>
					</tr>

					<tr>
						<th style="<?=$style_th?>" colspan="3" style="text-align: center;"><h5><b>DATOS EMPRESA</b></h5></th>
					</tr>

					<tr>
						<td style="<?=$style_td?>" width = "33%"><b> Razón Social: </b><?=$data['empresa']['nombre']?></td>
						<td style="<?=$style_td?>" width = "33%"><b> Nit:</b><?=$data['empresa']['identificacion']?></td>
						<td style="<?=$style_td?>" width = "33%"><b> Dirección: </b><?=$data['empresa']['direccion']?></td>
					</tr>
					
					<tr>
						<td style="<?=$style_td?>" width = "33%"><b> Teléfono:</b><?=$data['empresa']['telefono'].' - '.$data['empresa']['celular']?></td>
						<td style="<?=$style_td?>" width = "33%"><b> Misionalidad:</b><?=$data['empresa']['misionalidad']?></td>
						<td style="<?=$style_td?>" width = "33%"><b> Tamaño organizacion: </b><?=$data['empresa']['tamano_organizacion']?></td>
					</tr>

					<tr>
						<td style="<?=$style_td?>" width = "50%" colspan="3"><b> Representante Legal: </b><?=$data['empresa']['representante_legal']?></td>	
						
					</tr>
				</table>
				<br/>
				<table id="contenido_1" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
					<tr>
						<th style="<?=$style_th?>" colspan="3" style="text-align: center;"><h5><b>NÚMERO DE VEHÍCULOS AUTOMOTORES O NO AUTOMOTORES (FLOTA DE VEHÍCULOS)</b></h5></th>
					</tr>
					<!--
					<tr>
						<th style="<?=$style_td?>" width="25%"><b>Vehículo propios</b></th>
						<th style="<?=$style_td?>" width="25%"><b>Vehículo contratistas</b></th>
						<th style="<?=$style_td?>" width="25%"><b>Vehículo tercerizados</b></th>
					</tr>
					-->
					<tr>
						<td style="<?=$style_td?>" width="25%">
							<table id="" border="0" width="100%" style="<?=$style_tabla?>;">
								<tr>
									<th style="<?=$style_th?>" width="80%">Tipo vehiculos Desplazamiento Laboral</th>
									<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_propios']['tipo_vehiculos_desplazamiento_laboral_propios']?></td>
								</tr>
								<tr>
									<th style="<?=$style_th?>" width="80%">Cantidad Vehiculos</th>
									<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_propios']['cant_vehiculos_desplazamiento_laboral_propios']?></td>
								</tr>
							</table>
						</td>
						<td style="<?=$style_td?>" width="25%">
							<table id="" border="0" width="100%" style="<?=$style_tabla?>;">
								<tr>
									<th style="<?=$style_th?>" width="80%">Tipo Vehiculos Desplazamiento Laboral</th>
									<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_contratistas']['tipo_vehiculos_contratistas']?></td>
								</tr>
								<tr>
									<th style="<?=$style_th?>" width="80%">Cantidad Vehiculos</th>
									<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_contratistas']['cant_vehiculos_contratistas']?></td>
								</tr>
							</table>
						</td>
						<td style="<?=$style_td?>" width="25%">
							<table id="" border="0" width="100%" style="<?=$style_tabla?>;">
								<tr>
									<th style="<?=$style_th?>" width="80%">Tipo Vehiculos Desplazamiento Laboral</th>
									<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_tercerizados']['tipo_vehiculos_tercerizados']?></td>
								</tr>
								<tr>
									<th style="<?=$style_th?>" width="80%">Cantidad Vehiculos</th>
									<td style="<?=$style_td?>; text-align: center;"><?=$data['vehiculo_tercerizados']['cant_vehiculos_tercerizados']?></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				<br/>
				<table id="contenido_2" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
					<tr>
						<th style="<?=$style_th?>" colspan="2" style="text-align: center;"><h5><b>TERCEROS</b></h5></th>
					</tr>
					<?php if($data['tercero']){
						$i=0;
						foreach ($data['tercero'] as $key => $value) {
							if($i==0){
								?><tr><?php
								foreach($value AS $key1 => $value1){
									?><th style="<?=$style_th?>" width="20%"><?=$key1?></th><?php
								}
								?></tr><?php
							}

							?><tr><?php
							if($key){
								foreach($value AS $key1 => $value1){
									?><td style="<?=$style_td?>; text-align: center;" width="20%"><?=$value1?></th><?php
								}
								?></tr><?php
							}else{
								?>
									<tr>
										<td style="<?=$style_td?>; text-align: center;" width="20%">-</td>
										<td style="<?=$style_td?>; text-align: center;" width="20%">0</td>
									</tr>
								<?php
							}
							$i++;
						}
					}?>
				</table>
				<br/>
				<table id="contenido_3" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
					<tr>
						<th style="<?=$style_th?>" colspan="2" style="text-align: center;"><h5><b>ACTORES VIALES</b></h5></th>
					</tr>
					<?php if($data['actor_vial']){
						$i=0;
						foreach ($data['actor_vial'] as $key => $value) {
							if($i==0){
								?><tr><?php
								foreach($value AS $key1 => $value1){
									?><th style="<?=$style_th?>" width="20%"><?=$key1?></th><?php
								}
								?></tr><?php
							}

							?><tr><?php
							if($key){
								foreach($value AS $key1 => $value1){
									?><td style="<?=$style_td?>; text-align: center;" width="20%"><?=$value1?></th><?php
								}
								?></tr><?php
							}else{
								?>
									<tr>
										<td style="<?=$style_td?>; text-align: center;" width="20%">-</td>
										<td style="<?=$style_td?>; text-align: center;" width="20%">0</td>
									</tr>
								<?php
							}
							$i++;
						}
					}?>
				</table>
				<br/>
				<table id="contenido_4" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
					<tr>
						<th style="<?=$style_th?>" colspan="3" style="text-align: center;"><h5><b>INFRACCIONES</b></h5></th>
					</tr>
					<?php if($data['infracciones']){
						$i=0;
						foreach ($data['infracciones'] as $key => $value) {
							if($i==0){
								?><tr><?php
								foreach($value AS $key1 => $value1){
									?><th style="<?=$style_th?>" width="20%"><?=$key1?></th><?php
								}
								?></tr><?php
							}

							?><tr><?php
							if($key){
								foreach($value AS $key1 => $value1){
									?><td style="<?=$style_td?>; text-align: center;" width="20%"><?=$value1?></th><?php
								}
								?></tr><?php
							}else{
								?>
									<tr>
										<td style="<?=$style_td?>; text-align: center;" width="20%">-</td>
										<td style="<?=$style_td?>; text-align: center;" width="20%">-</td>
										<td style="<?=$style_td?>; text-align: center;" width="20%">0</td>
									</tr>
								<?php
							}
							$i++;
						}
					}?>
				</table>
				<br/>
				<table id="contenido_5" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
					<tr>
						<th style="<?=$style_th?>" colspan="2" style="text-align: center;"><h5><b>DOCUMENTOS</b></h5></th>
					</tr>
					<?php if($data['documentacion']){
						?>
							<tr>
								<th style="<?=$style_th?>" width="20%">Nombre documento</th>
								<th style="<?=$style_th?>">Documento</th>
							</tr>
						<?php

						foreach ($data['documentacion'] as $key => $value) {
							?>
								<tr>
									<td style="<?=$style_td?>"><?=$key?></td>
									<td style="<?=$style_td?>;">
										<?php
											if($value){
												echo '<p><b>'.$value.'</b></p>';
												// echo '<hr/>';
											} else {
												echo '';
											}
										?>
									</td>
								</tr>
							<?php
						}
					}?>
					<tr>
						<th style="<?=$style_th?>" colspan="2">
							<span style="color:red">
								<em id="nota_documento_documento_pesv">Archivos incluidos en la misma carpeta donde se encuentra este documento.</em>
							</span>
						</th>
					</tr>
				</table>
				<br/>
				<table id="firmas" class="table" style="width: 100%">
					<tr>
						<td style="text-align: center;">
							<br/>
							<?php if($firma){ ?>
								<img id = "Imgfirma" src="data:image/png;base64,<?=$firma?>" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA">
							<?php } ?>
							<center>
							<p style = "width: 60%; color: #000;height: 1px;">________________________________________________________________________________________________</p>
							</center>
							<br/><b><?=strtoupper(Yii::$app->user->identity->nro_identificacion.' - '.Yii::$app->user->identity->nombre)?> 
							<br/><?=' DIRECCIÓN: '.$data['empresa']['direccion'].' - TELÉFONOS: '.$data['empresa']['telefono'].' - '.$data['empresa']['celular']?></b>
						</td>
					</tr>
				</table>
			</div>

			<div style="text-align: right;"><label><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></label></div>
		</div>
	</div>
</center>
<?php
// exit();
?>