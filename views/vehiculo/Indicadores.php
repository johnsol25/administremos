<?php
use yii\helpers\Html;
use kartik\file\FileInput;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Recorridos-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
?>
<!DOCTYPE html>
<html>
<head>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    #export_content{
        display: none  !important;
    }

    iframe{
        height: 600px;
        width: 100%;
        border: 2px solid #ccc;
    }

    #text_boton{
        font-size: 0.7em;
        font-weight: bold;
    }
</style>
</head>
<body>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><?= Html::encode($modulo);?></h4></div>
                <div class="panel-body">
                    <div class="col-md-12 clearfix"></div>






                    <div class="panel-group" id="accordion">







                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse0">Costos de mantenimiento</a>
                                </h4>
                            </div>
                            <div id="collapse0" class="panel-collapse collapse in">
                                <div class="panel-body">
                                --
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse1">Cumplimiento de ordenes de trabajo</a>
                                </h4>
                            </div>
                            <div id="collapse1" class="panel-collapse collapse">
                                <div class="panel-body">
                           


                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Periodo</th>
                                                <th>Solicitadas</th>
                                                <th>Ejecutadas</th>
                                                <th>Ejecutadas en otro periodo</th>
                                                <th>Pendientes</th>
                                                <th>Backlog</th>
                                                <th>Indicador de ejecución</th>
                                                <th>Indicador cierre OT</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">1</th>
                                                <td>Mark</td>
                                                <td>Otto</td>
                                                <td>@mdo</td>
                                            </tr> 
                                            <tr> 
                                                <th scope="row">2</th>
                                                <td>Jacob</td>
                                                <td>Thornton</td>
                                                <td>@fat</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">3</th>
                                                <td>Larry</td>
                                                <td>the Bird</td>
                                                <td>@twitter</td>
                                            </tr>
                                        </tbody>
                                    </table>


                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse2">Uso mano de obra</a>
                                </h4>
                            </div>
                            <div id="collapse2" class="panel-collapse collapse">
                                <div class="panel-body">
                                --
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapse3">Oportunidad de prestación de servicio</a>
                                </h4>
                            </div>
                            <div id="collapse3" class="panel-collapse collapse">
                                <div class="panel-body">
                                --
                                </div>
                            </div>
                        </div>






                    </div>







                </div>
            </div>
        </div>

        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
        </div>      
    </div>
</div>
</body>
</html>
<script type="text/javascript">

$(document).ready(function() {

// $('[data-toggle="collapse"]').click(function(e) {
//   //   console.log(e.target.dataset.parent);
//   // $('#collapse2').collapse()
// });

     
});

</script>