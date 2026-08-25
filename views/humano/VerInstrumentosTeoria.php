<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model app\models\DInstrumento */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del Proveedor ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-proveedor");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

Yii::$app->params['usuario_creador'] = $usuario_creador['usuario'];
Yii::$app->params['array_asociacioncargo'] = $array_asociacioncargo;
Yii::$app->params['array_asociaciontareateorica'] = $array_asociaciontareateorica;
Yii::$app->params['array_asociacionopcion'] = $array_asociacionopcion;
Yii::$app->params['array_asociacionopcioncorrecta'] = $array_asociacionopcioncorrecta;
Yii::$app->params['array_campo'] = $array_campo;
Yii::$app->params['instrumentopadre'] = $instrumentopadre;

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    table#detalle th, table#detalle td {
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
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <p>
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['listainstrumentosteoria'], ['class' => 'btn btn-default']) ?>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Instrumento', ['crearinstrumentosteoria'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['editarinstrumentosteoria', 'id' => $model->id_campo], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>
                    <?= DetailView::widget([
                        'id' => 'detalle',
                        'model' => $model,
                        'attributes' => [
                            // 'id_campo',
                            'label',
                            [
                                'attribute'  => 'id_tematica',
                                'value' => $model->tematica->nombre?$model->tematica->nombre:'',
                            ],                          
                            [
                                'attribute'  => 'tipo_campo',
                                'value' => Yii::$app->params['tipo_campo'][$model->tipo_campo],
                            ],                        
                            [
                                'attribute'  => 'tipo_instrumento',
                                'value' => Yii::$app->params['tipo_instrumento'][$model->tipo_instrumento],
                            ],
                            [
                                'label' => 'Tareas teóricas',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $cadena = '';
                                    foreach(Yii::$app->params['array_asociaciontareateorica'] AS $data){
                                        $cadena.= '<li>'.(trim($data->tareaTeorica->accion->nombre).' '.(($data->tareaTeorica->parte->nombre)?trim($data->tareaTeorica->parte->nombre):trim($data->tareaTeorica->complemento0->nombre))).'</li>';
                                    }
                                    return $cadena;
                                }
                            ],
                            [
                                'label' => 'Cargos',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $cadena = '';
                                    foreach(Yii::$app->params['array_asociacioncargo'] AS $data){
                                        $cadena.= '<li>'.$data->cargo->nombre.'</li>';
                                    }
                                    return $cadena;
                                }
                            ],
                            [
                                'label' => 'opciones',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $cadena = '';
                                    foreach(Yii::$app->params['array_asociacionopcion'] AS $data){
                                        $cadena.= '<li>'.$data->opcion->nombre.'</li>';
                                    }
                                    return $cadena;
                                }
                            ],
                            [
                                'label' => 'opcion correcta',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $cadena = '';
                                    foreach(Yii::$app->params['array_asociacionopcioncorrecta'] AS $data){
                                        $cadena.= '<li>'.$data->opcion->nombre.'</li>';
                                    }
                                    return $cadena;
                                }
                            ],
							'nombre_tabladb',
							[
								'attribute' => 'campo_tabladb',
								'format' => 'raw',
								'value' => function ($model) {
									$opciones = '';
									if($model->campo_tabladb){
										foreach(explode(',',$model->campo_tabladb) AS $data){
											$opciones.= '<li>'.$data.'</li>';
										}
									}
									return $opciones;
								}
							],
							[
								'label' => 'INSTRUMENTO PADRE',
								'format' => 'raw',
								'value' => function ($model) {
									return Yii::$app->params['instrumentopadre'];
								}
							],
                            [
                                'attribute'  => 'activate',
                                'value' => Yii::$app->params['estado_registro'][$model->activate],
                            ],
                            [
                                'attribute' => 'usuario_id',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return Yii::$app->params['usuario_creador'];
                                }
                            ],
                            'fecha_creacion',
                        ],


                    ]) ?>
                    <div class="col-md-12">

                     <?php
                        $array_archivos = [];$array_imagenes=[];
                        if(isset($model->imagen) && !empty($model->imagen)){
                            $array_archivos[] = array(
                                'label' => 'opciones',
                                'caption' => $model->imagen,
                                // 'width' => '120px',
                                'showDelete' => true,
                                'showRemove' => false,
                            );
                            $array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/instrumentoevaluacion/'.$model->imagen;
                        } 

                        echo FileInput::widget([
                            'name' => 'imagen',
                            'options'=>[
                                'enctype' => 'multipart/form-data',
                                'multiple'=>false,
                            ],
                            'language' => 'es',
                            'pluginOptions' => [
                                'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                'previewClass' => "bg-warning",
                                'initialPreview' => $array_imagenes,
                                'initialPreviewConfig' => $array_archivos,
                                'overwriteInitial'=>true,
                                'minFileCount' => 0,
                                'maxFileCount' => 1,
                                'showCaption' => false,
                                'showUpload' => false,
                                'showRemove' => false,
                                'showDelete' => false,
                                'cache' => false,
                                'browseClass' => 'btn btn-primary btn-block hide',
                                'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                'browseLabel' =>  'Seleccione imagen',
                                'initialPreviewAsData'=> true,
                                'allowedFileExtensions' => ["jpg", "png","jpeg"],
                            ],
                            'pluginEvents'=>[
                               "fileloaded" => "function(event, file, previewId, index, reader) {
                                console.log(file.name);
                                    $('#guardar').removeAttr('disabled');
                                    $('#parte-imagen').val(file.name);
                                }",
                               'fileerror'=>'function(event, data, msg) {
                                    $("#guardar").attr("disabled","disabled");
                                    $("#parte-imagen").val("");
                                }',
                               'fileclear'=>'function(event, data, msg) {
                                    $("#parte-imagen").val("");
                                }'
                            ],
                        ]);
                    ?>
                </div>
                    </p>
                </div>

                <div class = "col-md-12"><br/></div>
            </div>
        </div>
    </div>
</div>
<?php
    //Modal para ver instrumentos
    Modal::begin([
        'header'=>'<h4><label>VER INSTRUMENTO</label></h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
        </div>
        <?php
    Modal::end();

	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();
?>
<script type="text/javascript">
</script>
