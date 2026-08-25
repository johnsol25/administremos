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
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _formulario_prueba");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($id_form);die;
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

?>
<style type="text/css">

    #titulo .logoSigman{
        width: 200px;
        height: 70px;
        background: #FFFFFF;
        border-radius: 2px;
        position: relative;
        top: 4px;
        padding: 1px 1px;
    }

    .image{
        display: block !important;
        position: absolute;
        top: -13px;
    }

	#foto{
		width:180px;
		height: 180px;
	}

    label.form-control {
        background: transparent;
    }
    /*.form-control{
        border: none;
    }*/

    th {
        text-align: CENTER;
    }

    table#contenido{
        border-top: 2px solid #CCC; 
        border-left: 2px solid #CCC;
        border-right: 2px solid #CCC;
        border-bottom: 2px solid #CCC;
        padding: 5px;
    }
    
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }
    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    input {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    select option, li {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>
<body>
    <table id="titulo" name="titulo" width="100%" border="1" cellspacing="0" cellpadding="0">
        <tr>
            <th width="20%">
                <img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
            </th>
            <th style="width: 20%" bgcolor="#ccc">FORMATO</th>
            <th style="width: 70%" ><h4><center>PRUEBA <?=strtoupper($Evaluado['nombre'])?>  <?=strtoupper($Evaluado['apellido'])?></center></h4></th>
        </tr>
    </table>

     <table id="encabezado" width="100%" class="table table-bordered table-striped">
        <tr>
            <th width="30%" ></th>
            <th width="5%"></th>
            <th width="30%"></th>
            <th width="35%"></th>
        </tr>
        <tr>
            <td><b>Consecutivo</b></td>
            <td><?=$model['codigo']?></td>
            <td><b>Prueba</b></td>
            <td><?=$model['tipo_prueba']?></td>
        </tr>
        <tr>
            <td colspan="4"> <hr/></td>
        </tr>
        <tr>
            <?php
                $foto = Yii::$app->request->BaseUrl.'/img/application/sinfoto.png';
                if(!empty($Evaluado['foto'])){
                    $foto = Yii::$app->request->BaseUrl.'/uploads/empleados/'.$Evaluado['foto'];
                }
            ?>
            <td align="center" rowspan="5"> <br><img id="foto" src="<?=$foto?>" width="20%"> </td>
            <td colspan="3"><b>Nombre persona evaluada</b><br> <?=strtoupper($Evaluado['nombre'].' '.$Evaluado['apellido'])?> </td>
            
        </tr>
        <tr>
            <td colspan="2"><b>CC</b><br> <?=$Evaluado['nro_identificacion']?> </td>
            <td><b>Fecha realización de la prueba</b><br> <?=$model['fecha_realizacion']?> </td>
        </tr>
        <tr>
            <td colspan="2"><b>Empresa</b><br> <?=$Evaluado->grupoTrabajo->nombre?> </td>
            <?php
                if(!$Documentos['fecha_vencimiento']){
                    $fecha_vencimiento="-";
                }else{
                    $fecha_vencimiento=$Documentos['fecha_vencimiento'];
                }
            ?>   
            <td><b>Fecha vencimiento</b><br> <?=$fecha_vencimiento?> </td>
        </tr>
        <tr>
            <?php
                if(!$Evaluado->categoriaLicencia->nombre){
                    $categoria_licencia="-";
                }else{
                    $categoria_licencia=$Evaluado->categoriaLicencia->nombre;
                }
            ?>
            <td colspan="2"><b>Categoría Licencia</b><br> <?=$categoria_licencia?> </td>
            <?php
                if(!$Documentos['fecha_vencimiento']){
                    $nro_licencia="-";
                }else{
                    $nro_licencia=$Evaluado['nro_identificacion'];
                }
            ?>
            <td><b>No. Licencia</b><br> <?=$nro_licencia?> </td>
        </tr>
        <tr>
            <?php
            $restricciones='';
                foreach ($array_asociacionrestriccion as $key => $value) {
                    $restricciones=$restricciones.$value.' ';
                }
            ?>  
            <td colspan="3"><b>Restricciones</b><br> <?=$restricciones?> </td>
        </tr>
    </table>

    <div class = "col-md-12"><hr/></div>
    <span style="background: aliceblue; font-size: small">LAS PREGUNTAS RESALTADAS NO FUERON OBLIGATORIAS, POR TANTO NO TIENE PESO EN LA CALIFICACIÓN.</span>
    <?php  
    if($tematicas){ ?>
        <?php
            foreach ($tematicas as $key => $value) {//echo "<pre>";echo$id_empresa;print_r($value);
                $subtotal_peso_factor=0;
                $subtotal_evaluacion=0;
                $subtotal_calificacion=0;
                ?>
				<table id="contenido" width="100%" border=1 class="table table-bordered table-striped">
					<thead>
						<tr><th class='text-center' colspan="6"><label><?=$value[nombre]?></label></th></tr>
						<tr>
							<th style = "width: 30% !important" class='text-center'><label>ITEM A EVALUAR</label></th>
							<th style = "width: 30% !important" class='text-center'><label>RESPUESTA</label></th>
							<th style = "width: 20% !important" class='text-center'><label>OBSERVACIÓN</label></th>
							<th style = "width: 7% !important" class='text-center'><label>PESO EN EL FACTOR</label></th>
							<th style = "width: 7% !important" class='text-center'><label>EVALUACIÓN</label></th>
							<th style = "width: 7% !important" class='text-center'><label>CALIFICACIÓN</label></th>
						</tr>
					</thead>
					<tbody>
						<?php
						// echo "<pre>";print_r($campos);
						foreach ($campos as $key1 => $campo) {
							if($key == $campo['id_tematica']){
								$subtotal_peso_factor= $subtotal_peso_factor+$campo['peso'];
								$subtotal_evaluacion= $subtotal_evaluacion+$campo['calificacion'];
								$porcentaje_respuesta=$value['peso_tematica']*$campo['calificacion']/100;

								if($campo['obligatorio']==0){
									$campo['peso']="-";
									$campo['calificacion']="-";
									$porcentaje_respuesta="-";
									$clase='style="background: aliceblue"';
								}else{
									$campo['peso']=$campo['peso']."%"; 
									$clase='';
								}

								$respuesta_pregunta = "";
								foreach (explode('||',$campo['valor']) as $cont => $opcion) {
									$respuesta_pregunta=$respuesta_pregunta."<li>".$opcion."</li>";
								}

								// $calificacion_obtenida*100/$calificacion_tematica;;
								echo"<tr ".$clase.">";
								echo "<td class='text-center'>".$campo['nombre']."</td>";
								echo "<td>".$respuesta_pregunta."</td>";
								echo "<td class='text-center'>".$campo['observacion']."</td>";
								echo "<td align='center'>".$campo['peso']."</td>";
								echo "<td align='center'>".$campo['calificacion']."</td>";
								echo "<td align='center' class='text-center'>".$porcentaje_respuesta."</td>";
								echo "</tr>";
							}
						}
						?>
						<tr>
							<th colspan="3" align="center"><label> SUBTOTAL </label></th>
							<th align="center"><?=$subtotal_peso_factor?>%</th>
							<th align="center"><?=$subtotal_evaluacion?></th>
							<th align="center"><?=$value['Total_tematica']?></th>
						</tr>
					</tbody>
				</table>
            <?php
			}
		?>
       
		<div class = "col-md-12"><br/></div>
		<table id="resumen" class="table table-bordered table-striped" border=1>
		   <thead>
				<tr class='text-center'>
					<th style = "width: 30% !important" class='text-center'><label>ASPECTOS DE LA EVALUACIÓN</label></th>
					<th style = "width: 10% !important" class='text-center'><label>PESO PONDERADO</label></th>
					<th style = "width: 30% !important" class='text-center'><label>PUNTAJE</label></th>
				</tr>
			</thead> 
			<tbody style=''>
				<?php
					$Total_tematica=0;
					foreach ($tematicas as $key => $value){
						$Total_tematica=$Total_tematica+$value['Total_tematica'];
						echo"<tr>";
						echo "<td>".$value['nombre']."</td>";
						echo "<td align='center' class='text-center'>".$value['peso_tematica']."%</td>";
						echo "<td align='center' class='text-center'>".$value['Total_tematica']."</td>";
						echo"</tr>";
					}

					echo"<tr>";
					echo"<td class='text-center'> PUNTAJE TOTAL </td>";
					echo"<td align='center' class='text-center'> 100% </td>";
					echo"<td align='center' class='text-center'>".$Total_tematica."</td>";
					echo"</tr>";
					?>
				</tbody>
		</table>
    <?php }else{ ?>
        <div class="col-md-12 text-center" >
            <div class="col-md-12">
                <td>
                    <?php
						echo Html::label('Prueba cargada').'<br/>';

						$nombre = $array_documento[100][0]['nombre'];
						// echo "<pre>";print_r($nombre);

						if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/pruebas_desempeno/'.$nombre)){
							if(pathinfo($nombre, PATHINFO_EXTENSION) <> 'pdf'){
								echo '<img style="width: 80%; size: 500px" src="'.Yii::$app->request->BaseUrl.'/uploads/pruebas_desempeno/'.$nombre.'"><hr>';
							}else{
								echo "<h5><span class='label label-warning'>NOTA: LA PRUEBA FUE CARGADA EN FORMATO PDF Y ESTÁ ADJUNTA EN LA CARPETA DESCARGADA <span class='glyphicon glyphicon-download-alt'></span></span></h5>";
								echo '<embed id="visor_pdf" type="application/pdf"  src="'.Yii::$app->request->BaseUrl.'/uploads/pruebas_desempeno/'.$nombre.'" style="height: 450px; width: 100%"/><hr>';
							}
						}
                    ?>
              </td>
            </div>
        </div>
	<?php }?>

    <div class = "col-md-12"><br/></div>
    <table id="conclusion" name="conclusion" width="100%" border="1" cellspacing="0,5" cellpadding="0,5">
        <tr>
            <th width="10%" ></th>
            <th width="30%"></th>
            <th width="35%"></th>
        </tr>
        <tr>
            <td align="center"><b>CALIFICACIÓN</b><br> <?=$model['calificacion']?> </td>
            <td align="center"><b>ESTADO</b><br> <?=$model['estado_prueba']?> </td>
            <td><b>Nombre evaluador</b><br> <?=$Evaluador['nro_identificacion'].' - '.$Evaluador['nombre'].' '.$Evaluador['apellido']?> </td>
        </tr>
        <tr>
            <td colspan="3"><b>OBSERVACIÓN</b><br> <?=$model['observacion']?> </td>
        </tr>
        <tr>
            <td colspan="3"><span><label class="label label-info"> El valor mínimo para aprobar es de: <?=$calificacion_minima?></label></span></td>   
        </tr>
        <tr>
            <td colspan="3">( El evaluador anotará lo observado en relación con la conducta asumida por el aspirante, frente a las diversas situaciones que se presentan en el tránsito, como impulsibidad, agresividad, serenidad o tolerancia AL IGUAL QUE TODOS LOS ASPECTOS QUE CONSIDERE RELEVANTES EN RELACIÓN CON LA PUNTUACIÓN OBTENIDA) </td>
        </tr>
    </table>
<!--
    <div class = "col-md-12"><hr/></div>
    <div class="col-md-12">
        <table width="100%">
            <tr>
                <td width="50%" style="text-align: center;">
                    <br/><br/><br/><br/>
                    <?php
                    if($Evaluador['firma']){ ?>
						<img src="data:image/png;base64,<?=$Evaluador['firma']?>" class="imagen" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA EVALUADOR">
                    <?php } ?>
                    <hr id="lineaFirma">
                    <b>FIRMA EVALUADOR</b>
                </td>
                <td width="50%" style="text-align: center;">
                    <br/><br/><br/><br/>
                    <?php
                    if($Evaluado['firma']){ ?>
                        <img src="data:image/png;base64,<?=$Evaluado['firma']?>" class="imagen" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA EVALUADO">
                    <?php } ?>
                    <hr id="lineaFirma">
                    <b>FIRMA EVALUADO</b>
                </td>
            </tr>
        </table>
    </div>
-->
</body>
<?php
// exit;
?>
