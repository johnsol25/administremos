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
                <div class="col-md-3"><label>Responsable</label></div>
                <div class="col-md-9 "><label class="form-control text-left"><?=$datos['responsable']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Posible responsable daño</label></div>
                <div class="col-md-9 "><label class="form-control text-left"><?=$datos['posible_responsable_daño']?></label></div>
                <br/><br/>
                <div class="col-md-3"><label>Observaciones Tarea</label></div>
                <div class="col-md-9"><label class="form-control text-left"><?=$datos['observacion']?></label></div>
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