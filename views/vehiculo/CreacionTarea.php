<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Modal;
use yii\helpers\Url;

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

// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r($permisos);die;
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
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
					<?php 
						if(!isset($novedad)){?>
							<?php
								if($filtro){
									echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Listado tareas</label>', ['listareas'], ['class' => 'btn btn-default']);
								}else{
									echo Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> <label>Busqueda avanzada</label>', ['busquedatareas'], ['class' => 'btn btn-default']);
								}
							?>
							<?php							
							$acceso_valido_solicitudes = $objetos->ValidarAccesoDirecto('formato');
							if($acceso_valido_solicitudes == 'S'){
								echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Listado solicitudes</label>', ['listadosolicitudtrabajo'], ['class' => 'btn btn-default']);
							}
							echo '<br><br>';
						}

						$vista = 'camposTarea';
						if($accion == 'duplicar')
							$vista = 'duplicarTarea';

                        echo Yii::$app->controller->renderPartial($vista, array(
                            'envio'=> true,
                            'permisos' => $permisos,
                            'array_tareas' => $array_tareas,
                            'vehiculos_empresa' => $vehiculos_empresa,
                            'array_prioridad' => $array_prioridad,
                            'array_sintoma' => $array_sintoma,
                            'array_causabasica' => $array_causabasica,
                            'array_zonamaquina' => $array_zonamaquina,
                            'array_responsables' => $array_responsables,
							'array_mododeteccion' => $array_mododeteccion,
							'array_subproceso' => $array_subproceso,
                            'datos' => $datos,
							// Campos para tareas desde reporte novedades
							'id_alistamiento' => $id_alistamiento?$id_alistamiento:$datos['id_alistamiento'],
							'novedad' => $novedad,
							'observaciones' => $observaciones,
							'documentos' => $documentos,
							'soportes' => $soportes,
							'id_activo' => $id_activo,
							'id_tarea_teorica' => $id_tarea_teorica,
							'id_tarea_asociada' => $id_tarea_asociada?$id_tarea_asociada:$datos['id_tarea_asociada'],
							'tarea_parte' => $tarea_parte,
							'searchModelActivo' => $searchModelActivo,
							'dataProviderActivo' => $dataProviderActivo,
							'acceso_valido_solicitudes' => $acceso_valido_solicitudes,
                        ));
                    ?>
				</div>
            </div>
        </div>
    </div>
</div>