<?php


/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

//echo "<pre>";print_r($model);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

$tipo_usuario = 'user';
if(Yii::$app->user->identity->id==1)$tipo_usuario = 'admin';

?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
    }
    .thumbnail{
        width: 70px;
    }
</style>
<script type="text/javascript">
$(document).ready(function(){
    $('#Encuestas').on('click', function () {
        var $btn = $(this).button('loading');
        $("#exp").val('E');
        $btn.button('reset');
    });

    $('#Consolidado').on('click', function () {
        var $btn = $(this).button('loading');
        $("#exp").val('C');
        $btn.button('reset');
    });
});
</script>


<div class = "container">

    <div class="container">
        <nav class="navbar navbar-inverse sidebar" role="navigation" style="position: absolute;height: auto;top: 72px;left: 4px;z-index: 1000;">
            <div class="container-fluid">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#">Menú Módulo</a>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1">
                    <ul class="nav navbar-nav">
                        <?php
                        $a=0;
                        foreach (Yii::$app->params['datos_sesion_usuario'][Yii::$app->user->identity->role]['permisos']['menu']['Fortalecimiento de la gestión institucional']['opciones'] as $key => $value) {
                            if(is_array($value)){
                                ?>
                                    <li class="dropdown" style="font-size:0.9em">
                                        <a href="#" class="dropdown-toggle" data-toggle="dropdown"><?= $key?><span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-cog"></span></a>
                                        <ul class="dropdown-menu forAnimate" role="menu">
                                       <?php
                                            foreach ($value as $key => $value) {
                                                echo "<li style='font-size:0.9em'>".Html::a("$value".'<span style="font-size:16px;" class="pull-right hidden-xs showopacity"></span>', [Yii::$app->params['opciones_menu'][$value]['link']], ['style'=>'font-size:0.9em'])."</li>";
                                            }
                                       ?>
                                        </ul>
                                    </li>
                                <?php
                            }else{
                                echo "<li style='font-size:0.9em'>".Html::a("$value".'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', [Yii::$app->params['opciones_menu'][$value]['link']], ['style'=>'font-size:0.9em'])."</li>";
                            }
                        }
                        ?>
                        <li><?= Html::a('Menú principal <span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', ['/site/'.$tipo_usuario], ['style'=>'font-size:0.9em']);?></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
              <div class="panel-heading"><h4><?= Html::encode($this->title) ?></h4></div>
              <div class="panel-body">
                <?php $form = ActiveForm::begin(['id' => 'gridencuesta-form']); ?>
                    <div class="site-about text-right">
                        <button type="submit" id="Encuestas" data-loading-text="Loading..." class="btn btn-info btn-sm">Descargar Encuestas</button> 
                        <button type="submit" id="Consolidado" data-loading-text="Loading..." class="btn btn-info btn-sm">Descargar Consolidado</button>  
                        <input type="hidden" name="exp" id="exp">
                    </div>
                <?php ActiveForm::end();?>
                <?php
                use miloschuman\highcharts\Highcharts;
                use yii\web\JsExpression;
                echo Highcharts::widget([
                    'scripts' => [
                        'modules/exporting',
                        'themes/grid-light',
                    ],
                    'options' => [
                        'title' => [
                            'text' => 'Realización encuestas',
                        ],
                        'xAxis' => [
                            'categories' => ['Encuestas'],
                        ],
                        'labels' => [
                            'items' => [
                                [
                                    'html' => 'Realización encuestas',
                                    'style' => [
                                        'left' => '50px',
                                        'top' => '18px',
                                        'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
                                    ],
                                ],
                            ],
                        ],
                        'series' => [
                            [
                                'type' => 'column',
                                'name' => 'Realizadas',
                                'data' => [(isset($datos_graficar[0]['realizadas']))?(int)$datos_graficar[0]['realizadas']:0],
                                'dataLabels' => ['enabled' => true],
                            ],
                            [
                                'type' => 'column',
                                'name' => 'Total encuestas',
                                'data' => [(isset($datos_graficar[0]['cantidad_encuestas']))?(int)$datos_graficar[0]['cantidad_encuestas']:0],
                                'dataLabels' => ['enabled' => true],
                            ],
                        ],
                    ]
                ]);
                ?>
              </div>
            </div>
        </div>
    </div>


    <div class="col-md-1">
        <?php
            foreach (Yii::$app->params['datos_sesion_usuario'][Yii::$app->user->identity->role]['permisos']['menu'] as $key => $opciones_menu) {
                $link = '/site/'.$tipo_usuario;
                if(isset($opciones_menu['opciones'][0]) && !empty($opciones_menu['opciones'][0])){
                    $link  = Yii::$app->params['opciones_menu'][$opciones_menu['opciones'][0]]['link'];
                }

                if(isset($opciones_menu['imagen']) && !empty($opciones_menu['imagen']))
                    $imagen = \Yii::$app->request->BaseUrl.'/img/application/'.$opciones_menu['imagen'];
                else
                    $imagen = \Yii::$app->request->BaseUrl.'/img/application/no-disponible.png';
                ?>
                <div class="card col-sm-6 col-md-12 text-center">
                    <div class="thumbnail">
                        <?= Html::a('<img class="img-fluid" src="'.$imagen.'" alt="">', [$link], ['class'=>'', 'data-method'=>'post']);?>

                    </div>
                </div>
                <?php
            }
        ?>
    </div>

</div>