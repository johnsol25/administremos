<?php

/* @var $this yii\web\View */


use yii\helpers\Html;
use yii\bootstrap\Button;
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    textarea {
        resize: none;
    }

    #updateModalContent label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;

    }
</style>

<div class = "container" id="container_panel">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading"><label>Detalle tarea</label></div>
            <div class="panel-body">
                <div class="col-md-3"><label>Fecha creación</label></div>  
                <div class="col-md-3"><label class="form-control text-left"><?=$datos['fecha_creacion']?></label></div>

                <br/><br/>
                <div class="col-md-3"><label>Fecha inicio</label></div>  
                <div class="col-md-3"><label class="form-control text-left"><?=$datos['fecha_inicio']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Activo/vehículo</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['codigo'].' - '.$datos['activo']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Tarea</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['tarea']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Prioridad</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['prioridad']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Síntoma</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['sintoma']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Causa básica</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['causa_basica']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Zona máquina</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['zona_maquina']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Responsable</label></div>
                <div class="col-md-9 "><label class="form-control text-left"><?=$datos['responsable']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Posible responsable daño</label></div>
                <div class="col-md-9 "><label class="form-control text-left"><?=$datos['posible_responsable_daño']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Observaciones Tarea</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['observacion']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Nro novedad</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$id_alistamiento?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Observaciones Usuarios</label></div>
                <div class="col-md-9"><label class="form-control text-left">
                <?php
                    if($array_historial){
                        foreach($array_historial AS $data){
                            ?>
                                <li><?=$data['fecha_creacion'].'  -  '.$data['usuario'].'  -  <em>'.$data['observacion'].'</em>'?></li>
                            <?php
                        }
                    }
                ?>
                </label></div>

                <?php
                    $c=0;
                    if(isset($documentos)){
                        ?><div class="col-md-12"><hr><h5><label>imagenes soportes</label></h5>
                            <div class="col-md-12 text-center">
                            <?php
                            foreach ($documentos as $data_soporte1) {
                                foreach ($data_soporte1 as  $soporte1) {
                                    if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/alistamiento/'.$soporte1)){
                                        echo '<img width="300" height="300" style="padding: 5px;" src="'.Yii::$app->request->BaseUrl.'/uploads/alistamiento/'.$soporte1.'"> ';
                                    }
                                    if($c == 3){$c=0;echo "<br>";}
                                    $c++;
                                }
                            }
                            ?>
                            </div>
                        </div ><?php
                    }
                ?>

            </div>
        </div>
        <div class="text-right row">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        </div>
    </div>

</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
$(document).ready(function(){

 
});
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);