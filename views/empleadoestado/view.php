<?php

use yii\helpers\Html;
use yii\widgets\DetailView;


/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */
// echo "<pre>";print_r($datos);die;
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del Proveedor ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-proveedor");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

?>
<meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8">
<style type="text/css">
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

    .fixed_header{
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .fixed_header tbody{
      display:block;
      width: 100%;
      overflow: auto;
      height: 300px;
    }

    .fixed_header thead tr {
       display: block;
    }

    .fixed_header thead {
        /*background: #ccc;
        color:#000;*/
    }

    .fixed_header th, .fixed_header td {
      padding: 5px;
      text-align: left;
      width: 900px;
    }

</style>

<div class = "" id="">
    <div class="panel panel-default">
        <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
        <div class="panel-body">
            <p>
                <div class=" text-right">
                    <button type="button" id="btnExport" onclick="fnExcelTableDiv('lista_estados', 'LISTA ESTADOS','<?= date("Y-m-d").'_'.Html::encode($modulo) ?>');" class="btn btn-default btn-sm">
                      <span class="glyphicon glyphicon glyphicon-export"></span> Exportar Excel
                    </button>
                </div>
            </p>

            <div class="table-responsive">
                <table id="lista_tareas" class="table table-bordered table-hover table-condensed fixed_header" style = "font-size:<?=Yii::$app->params['tamanio_letra_tabla']?>">
                    <thead>
                        <tr><th>LISTA <?=$seccion?></th></tr>
                        <tr><th><input type="text" id="buscar" class="form-control" onkeyup="filtrarInTabla()" placeholder="Digite tarea buscada"></th></tr>
                    </thead>
                    <tbody>
                    <?php
                        foreach ($datos as $key => $value) {
                            ?><tr><td><span class="glyphicon glyphicon-certificate"></span> <?=$value?></td></tr><?php
                        }
                    ?>
                    </tbody>
                    <tfoot>
                        <tr><td style="text-align: right;"><em>TOTAL <?=$seccion?> <b><span id="total"><?=count($datos)?></span></b></em></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class=" text-right"><button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button></div>
</div>
<script type="text/javascript">
    // FILTRO PARA TABLA
    document.getElementById("buscar").onkeyup = function() {
        var buscar_= this.value.toLowerCase();
        total_tareas = 0;
        document.querySelectorAll('#lista_tareas.table tbody tr').forEach(function(e){
            var encontro_ =false;
            e.querySelectorAll('td').forEach(function(e){
            if (e.innerHTML.toLowerCase().indexOf(buscar_)>=0){
                encontro_=true;
            }
            }); 
            if (encontro_){
                e.style.display = '';
                total_tareas++;
            }else{
                e.style.display = 'none';
            }
        });
        $('#total').html(total_tareas)
    }
</script>