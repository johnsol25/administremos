<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Modal;


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista CreacionTarea-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;
// echo "<pre>";print_r($datos);die;

// echo Html::encode($etapa);die;
// echo "<pre>";print_r($parametros);die;

?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
    }

    label{
        height: auto !important;
    }
</style>
<?php
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();
?>
<div class = "container" id="container_panel">
    <div class="container">
		<?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?> - Agregar tarea</label></h4></div>
                <div class="panel-body">
                    <?php
                        $parametros = json_decode(base64_decode($parametros));                       
                        if($parametros->url){
                            $url = base64_decode($parametros->url).'&data='.base64_encode($parametros->model);
                        }else{
                            $url = base64_decode($url);
                        }
                    ?>

					<?php if(!isset($novedad)){?>
						<?= Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Listado ordenes '.$etapa.'</label>', $url, ['class' => 'btn btn-default']) ?>
						<br><br>
					<?php }?>

					<div><label id="listaOrdenescierre"><h5>ORDEN DE TRABAJO #<b><?=$datos['id_orden_trabajo']?></b></h5></label></div>
	
                    <?php
                        echo Yii::$app->controller->renderPartial('camposTarea', array(
                            'envio'=> true,
                            'array_tareas' => $array_tareas,
                            'vehiculos_empresa' => $vehiculos_empresa,
                            'array_prioridad' => $array_prioridad,
							'array_mododeteccion' => $array_mododeteccion,
                            'array_sintoma' => $array_sintoma,
							'array_subproceso' => $array_subproceso,
                            'array_causabasica' => $array_causabasica,
                            'array_zonamaquina' => $array_zonamaquina,
							'array_empleados' => $array_empleados,
                            'array_responsables' => $array_responsables,
                            'datos' => $datos,
							'modulo' => 'ejecucion',
							'documentos' => $documentos,
							'id_activo' => $id_activo,
							'proceso' => $proceso,
                        ));
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>