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
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

$style_tabla="border: 1px solid #ddd; width: 100%; max-width: 100%; margin-bottom: 20px; border-spacing: 0;
		border-collapse: collapse;";
$style_th="text-align: CENTER;
        padding: 5px;
        font-size:".Yii::$app->params['tamanio_letra_tabla']." !important;
        text-transform:".Yii::$app->params['tipo_letra']." !important; border: 1px solid #ddd;";
$style_td="padding: 5px;
        font-size:".Yii::$app->params['tamanio_letra_tabla']." !important;
        text-transform:".Yii::$app->params['tipo_letra']." !important; border: 1px solid #ddd;";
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

    .tabla_contenido{
        width: 100%;
    }

    label.form-control {    
        background: transparent;
    }

    th {
        text-align: CENTER;
    }

    table td,th {
        padding: 5px;
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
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
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo)?></label></h4></div>
                <div class="panel-body">
                    <p>
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['fuec/lista'], ['class' => 'btn btn-default']) ?>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Fuec', ['create'], ['class' => 'btn btn-default']);
								echo "&nbsp;";
							}
                            if(isset($permisos[3])){
								echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_fuec], ['class' => 'btn btn-default']);
                                echo "&nbsp;";                           
							}

							echo Html::button('<span class="glyphicon glyphicon-print" aria-hidden="true"></span> Imprimir',
								[
								'id' => 'btnImprimir',
								// 'class'=>'text-black',
								'class' => 'btn btn-md btn-info',
								'onclick' => "imprimir()",
								'data-toggle'=>'tooltip',
								'data-html'=> 'true',
								'data-placement'=>'bottom',
								'title' => '<label>Imprimir FUEC</label>',
							]);

							echo "&nbsp;";                            
							if(isset($permisos[34])){
								echo Html::a('<span class="glyphicon glyphicon-envelope" aria-hidden="true"></span> Enviar correo', 
								['enviarcorreo', 'id' => $model->id_fuec], 
								[
									'id' => 'btnCorreo',
									'class' => 'btn btn-info',
									'data-toggle'=>'tooltip',
									'data-html'=> 'true',
									'data-placement'=>'bottom',
									'title' => '<label>Se envia correo a conductores y responsable contratante del FUEC </label>',
								]);
							}
                        ?>
                    </p>
                    <div class="col-md-12 clearfix"><br/></div>
                    <div id="formatoFuec" class="col-md-12 col-xs-12">
                        <?php
                        if($codigo_html_fuec){
                            echo $codigo_html_fuec;
                        }else{
                            $form = ActiveForm::begin([
                                'options'=>['id'=>'formulario_prueba','enctype'=>'multipart/form-data'],
                                 // important
                            ]); ?>
                                <div class = "col-md-12">
                                    <div class="col-lg-12" style="overflow-x:auto;">
                                        <table id="titulo" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
                                            <tr>
                                                <th style="<?=$style_th?>" width="25%">
                                                    <img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/logo_mintransporte.png'?>" alt="MINTRANSPORTE" style = "height: 50px">
                                                </th>
                                                <th style="<?=$style_th?>" width="10%">
                                                    <img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/SuperTransporte.jpeg'?>" alt="SUPERTRANSPORTE" style = "height: 50px">
                                                </th>
                                                <th style="<?=$style_th?>" width="40%"></th>
                                                <th style="<?=$style_th?>" width="25%">
                                                    <img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="LOGO EMPRESA" style = "height: 50px">
                                                </th>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?> text-align: center;" colspan="4" > FORMATO ÚNICO DE EXTRACTO DE CONTRATO DEL SERVICIO PÚBLICO </br> DE TRANSPORTE TERRESTE AUTOMOTOR ESPECIAL </br>No. <?=Yii::$app->params['direccion_territorial'].' '.substr(str_repeat(0, 4).Yii::$app->user->identity->nro_resolucion_habilitacion_empresa, - 4).' '.date("y",strtotime(Yii::$app->user->identity->fecha_habilitacion_empresa)).' '.date("Y").' '.substr(strval($model->contrato->nro_contrato),-4,4).' '.substr(strval($model->codigo),-4,4) ?></td>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?>" colspan="3"><b> RAZÓN SOCIAL: </b><?=Yii::$app->user->identity->empresa?></td>
                                                <td style="<?=$style_td?>" colspan="1"><b> NIT:</b><?=Yii::$app->user->identity->identificacion_empresa?></td>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?>" colspan="4"> 
                                                    <b>CONTRATO NO.:</b> <?=$model->contrato->nro_contrato ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?>" colspan="3"> <b>CONTRATANTE:</b> <?=$model->contrato->contratante->descripcion ?></td>
                                                <td style="<?=$style_td?>" colspan="1"> <b>NIT:</b> <?=$model->contrato->contratante->id_tributaria ?></td>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?>" colspan="4">
                                                    <b>OBJETO DEL CONTRATO: </b> <?=$model->contrato->objeto ?> 
                                                </td>
                                            </tr>
                                        </table>
                                        <table id="destinos" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
                                            <tr>
                                                <th style="<?=$style_th?>" width="50%">ORIGEN</th>
                                                <th style="<?=$style_th?>" width="50%">DESTINO</th>
                                            </tr>
                                            <?php
                                                foreach ($array_asociacionrutas as $key => $value) {
                                                    ?><tr><?php
                                                    foreach ($value as $dato => $valor_dato) {
                                                        ?><td style="<?=$style_td?>" > <?=$valor_dato?> </td><?php
                                                    }
                                                    ?></tr><?php
                                                }
                                            ?>
                                            <tr>
                                                <td style="<?=$style_td?>" colspan="2">
                                                    <b>CONVENIO:</b>  <?=$model->convenio->codigo.' - '.$model->convenio->nombre ?>
                                                </td>
                                            </tr>
										</table>
                                        <table id="contenido_2" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
                                            <tr>
                                                <th style="<?=$style_th?>" colspan="4"style="text-align: center;"> VIGENCIA DEL CONTRATO</th>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?>" width="25%"><b> FECHA INICIAL</b></td>
                                                <td style="<?=$style_td?>" width="25%"> <b>DIA:</b> <?=date("d",strtotime($model->fecha_inicio_fuec))?></td>
                                                <td style="<?=$style_td?>" width="25%"> <b>MES:</b> <?=date("m",strtotime($model->fecha_inicio_fuec))?></td>
                                                <td style="<?=$style_td?>" width="25%"> <b>AÑO:</b> <?=date("Y",strtotime($model->fecha_inicio_fuec))?></td>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?>" colspan="1"> <b>FECHA VENCIMIENTO</b></td>
                                                <td style="<?=$style_td?>" colspan="1"> <b>DIA:</b> <?=date("d",strtotime($model->fecha_fin_fuec))?></td>
                                                <td style="<?=$style_td?>" colspan="1"> <b>MES:</b> <?=date("m",strtotime($model->fecha_fin_fuec))?></td>
                                                <td style="<?=$style_td?>" colspan="1"> <b>AÑO:</b> <?=date("Y",strtotime($model->fecha_fin_fuec))?></td>
                                            </tr>
                                            <tr>
                                                <th style="<?=$style_th?>" colspan="4"style="text-align: center;"> CARACTERÍSTICAS DEL VEHÍCULO</th>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?>" colspan="1"> <b>PLACA</b></td>
                                                <td style="<?=$style_td?>" colspan="1"> <b>MODELO</b></td>
                                                <td style="<?=$style_td?>" colspan="1"> <b>MARCA</b></td>
                                                <td style="<?=$style_td?>" colspan="1"> <b>CLASE</b></td>
                                            </tr>
                                            <tr>
                                                <td style="<?=$style_td?>" colspan="1"> <?=$model->activo->placa?></td>
                                                <td style="<?=$style_td?>" colspan="1"> <?=$model->activo->id_modelo?></td>  
                                                <td style="<?=$style_td?>" colspan="1"> <?=$marca_activo?></td>
                                                <!-- <td colspan="1"> <?=$model->activo->marcaActivos->marca->nombre?></td> -->
                                                <td style="<?=$style_td?>" colspan="1"> <?=$tipo_vehiculo?></td>
                                            </tr>
                                            <tr>
                                                <th style="<?=$style_th?>" colspan="2"style="text-align: center;"> NÚMERO INTERNO</th>
                                                <th style="<?=$style_th?>" colspan="2"style="text-align: center;"> NÚMERO TARJETA DE OPERACIÓN</th>
                                            </tr>
                                            <tr>
                                                <th style="<?=$style_th?>" colspan="2"style="text-align: center;"> <?=$model->activo->codigo?></th>
                                                <th style="<?=$style_th?>" colspan="2"style="text-align: center;"> <?=$tarjeta_operacion?></th>
                                            </tr>
                                        </table>
                                        <!-- <?php if($documentos_activo){?>
                                            <table id="documentos_activo" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
                                                <tr>
                                                    <td style="<?=$style_td?> text-align: center;" colspan="2" > LISTA DE DOCUMENTOS QUE VENCEN DENTRO DE LA VIGENCIA DEL FUEC</td>
                                                </tr>
                                                <tr>
                                                    <th style="<?=$style_th?>" width="50%">DOCUMENTO</th>
                                                    <th style="<?=$style_th?>" width="50%">FECHA DE VENCIMIENTO</th>
                                                </tr>
                                                <?php
                                                    foreach ($documentos_activo as $key => $value) {
                                                        if($value['documento']){
                                                            $documento=$value['documento'];
                                                        }else{
                                                            $documento=$value['descripcion'];
                                                        } 
                                                        ?><tr>
                                                            <td style="<?=$style_td?>">  <?=$documento?> </td>
                                                            <td style="<?=$style_td?>">  <?=$value['fecha_vencimiento']?> </td>
                                                        </tr> <?php
                                                    }
                                                ?>
                                            </table>
                                        <?php } ?> -->
                                        <table id="conductores" class="table table-bordered tabla_contenido" style="<?=$style_tabla?>">
											<?php
												$contador=1;
												foreach ($array_asociacionconductores as $key => $value) {
													if($value['vigencia']){
														$nro_licencia=$value['cedula'];
													}else{
														$nro_licencia='-';
													}
													?><tr>
														<td style="<?=$style_td?>" ><b> DATOS DEL CONDUCTOR <?=$contador?> </b></td>
														<td style="<?=$style_td?>" ><b> NOMBRE Y APELLIDOS </b></br> <?=strtoupper($value['nombre'])?> </td>
														<td style="<?=$style_td?>" ><b> Nro CÉDULA </b></br> <?=$value['cedula']?> </td>
														<td style="<?=$style_td?>" ><b> NRO LICENCIA CONDUCCIÓN </b></br> <?=$nro_licencia?> </td>
														<td style="<?=$style_td?>" ><b> VIGENCIA </b></br> <?=$value['vigencia']?> </td>
														<?php $contador++?>
													</tr><?php
												}

												foreach ($array_asociacion_empleadoscontratante as $key => $value) {
													?><tr>
														<td style="<?=$style_td?>" ><b> RESPONSABLE CONTRATANTE</b></td>
														<td style="<?=$style_td?>" ><b> NOMBRE Y APELLIDOS </b></br> <?=strtoupper($value['nombre'])?> </td>
														<td style="<?=$style_td?>" ><b> Nro CÉDULA </b></br> <?=$value['nro_documento']?> </td>
														<td style="<?=$style_td?>" ><b> TELÉFONO </b></br> <?=$value['telefono']?> </td>
														<td style="<?=$style_td?>" ><b> DIRECCIÓN </b></br> <?=$value['direccion']?> </td>
													</tr><?php
												}
											?>
                                            <tr>
                                                <td style="<?=$style_td?>; text-align: center;" colspan="5">
													<br/>
													<?php if($model->responsable->firma){ ?>
														<img id = "Imgfirma" src="data:image/png;base64,<?=$model->responsable->firma?>" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA">
													<?php } ?>
													<center>
													<p style = "width: 60%; color: #000;height: 1px;">________________________________________________________________________________________________</p>
													</center>
													<br/><b><?=strtoupper($model->responsable->nro_identificacion.' - '.$model->responsable->nombre.' '.$model->responsable->apellido)?> </br><?=' DIRECCIÓN: '.$model->empresa->direccion.' - TELEÉFONO: '.$model->empresa->telefono.'-'.$model->empresa->celular?></b>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

									<div style="text-align: right;"><small><em>Software: Administremos - Sigmansas. Proveedor plataforma tecnológica.</em></small></div>
                                </div>
                            <?php ActiveForm::end(); 
                        }?>
                    </div>    
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

    Modal::begin([
        'id' => 'menuModulos',
        'header' => '',
        'footer' => '',
        'size'=>'modal-sm',
    ]);
        echo $objetos->MenuModulosNew($array_modulos);
    Modal::end();

    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4>VER DOCUMENTO</h4>',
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

<script type="text/javascript">
var titulo_msg = '<label><?= $Definicion_prueba ?></label>';
var fuente = "'<?= $fuente ?>'";
$(function() {
});

$(document).ready(function(){
    // console.log($('form').html());
    //validar que no haya un tipo de documento con el mismo código
    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fuec%2Fview'?>',
        type: 'post',
        async: false, 
        dataType: "json",
        data: {'form': $('form').html(), 'id': '<?=$model->id_fuec?>'},
        success: function (resp) {

        }
    });
});

function imprimir(){
	$('body').append('<div id="divImpresion"><br/><br/>'+$("#formatoFuec").html()+'</div>');

	$("#divImpresion #titulo, #destinos, #contenido_2, #conductores").css('text-transform','<?=Yii::$app->params["tipo_letra"]?>');
	$("#divImpresion #titulo, #destinos, #contenido_2, #conductores").css('font-size','<?=Yii::$app->params["tamanio_letra_tabla"]?>')


	// $("#divImpresion #tareas tbody").css('height','100%').css('overflow-y','hidden');
	// $("#divImpresion #tareas").css('width','100%');

	// $('#divImpresion #tareas thead th').removeAttr("width");
	// $('#divImpresion #tareas tbody td').removeAttr("width");
	// $('#divImpresion #tareas tbody').css('display','');
	// // $('#divImpresion #tareas thead th').attr('width','50%');
	// // $('#divImpresion #tareas tbody td').attr('width','50%');
	// $("#divImpresion #tareas #ejecucion").css('text-align','center');

	var contenido = document.getElementById('divImpresion').innerHTML;
	var ventimp = window.open(' ','popimpr');

	ventimp.document.open();
	ventimp.document.write('<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"');
	ventimp.document.write('"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">');
	ventimp.document.write('<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">');
	ventimp.document.write('<head>');
	ventimp.document.write('<style type="text/css">body{ margin: 0px; position: absolute; width: 100%;}');
	ventimp.document.write('.table-bordered,.table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th, .table-bordered > thead > tr > td, .table-bordered > thead > tr > th {border: 1px solid #000 !important; border-collapse: collapse;}');
	ventimp.document.write('</style>');
	ventimp.document.write('</head><body><center>');
	ventimp.document.write(contenido);
	ventimp.document.write('</center></body></html>');
	ventimp.document.close();
	ventimp.print();
	ventimp.close();
	$('#divImpresion').remove();
}
</script>