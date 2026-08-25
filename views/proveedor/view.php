<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Proveedor */


/* @var $this yii\web\View */
/* @var $model app\models\Empleado */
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
$array_ciudades = [];

foreach ($lista_ciudades as $key => $value) {
    $array_ciudades = $value + $array_ciudades;
}
Yii::$app->params['data_contactos'] = $data_contactos;
Yii::$app->params['data_documentos'] = $data_documentos;
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    table#w0 {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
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
                    <p>
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear proveedor', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_proveedor], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>
                    <?= DetailView::widget([
                        'model' => $model,
                        'template' => "<tr><th width='35%'>{label}</th><td>{value}</td></tr>",
                        'attributes' => [
                            // 'id_proveedor',
                            'id_tributaria',
                            'codigo',
                            'descripcion',
                            // 'tipo',
                            // 'calificacion',
                            'celular',
                            [
                                'attribute'  => 'telefono',
                                'value' => empty($model->telefono)  ?  '': $model->telefono,
                            ],
                            [
                                'attribute'  => 'fax',
                                'value' => empty($model->fax) ?  ' - ': $model->fax,
                            ],
                            'apartado_postal',
                            'direccion',
                            'correo_electronico',
                            // 'id_contacto',
                            'productos_servicios',
                            // 'fecha_creacion',
                             'tipo',
                            [
                                'attribute'  => 'is_cliente',
								'value' => function ($model) {
									$array = ['0' => 'NO', '1' => 'Si'];
									return $array[$model->is_cliente];
								}
                            ],
                            [
                                'attribute'  => 'activate',
                                'value' => Yii::$app->params['estado_registro'][$model->activate],
                            ],
                            [
                                'attribute'  => 'id_ciudad',
                                'value' => $array_ciudades[$model->id_ciudad],
                            ],
                            [
                                'label'  => 'Contacto',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $cadena = '<table width="100%" id="" class= "table table-striped table-bordered detail-view">';
                                    $i=1;
                                    foreach (Yii::$app->params['data_contactos'] as $key => $value) {
                                        $cadena.= '<tr><th colspan="4" class="text-center">Contacto #'.$i++.' </th></tr>';
                                        $cadena.= '<tr><th width="auto">Area</th><td>'.$value['area'].'</td><th width="auto">Cargo</th><td>'.$value['cargo'].'</td></tr>';
                                        $cadena.= '<tr><th width="auto">Nombre</th><td colspan="3">'.$value['nombre'].'</td></tr>';

                                        $cadena.= '<tr><th width="auto">Teléfono</th><td>'.$value['telefono'].'</td><th width="auto">Correo</th><td>'.$value['correo_electronico'].'</td></tr>';
                                    }
                                    $cadena.= '</table>';
                                    return $cadena;
                                }
                            ],
                            [
                                'label'  => 'Contacto',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $cadena = '<table width="100%" id="" class= "table table-striped table-bordered detail-view">';
                                    $i=1;
                                    foreach (Yii::$app->params['data_documentos'] as $key => $value) {
                                        $cadena.= '<tr><th colspan="4" class="text-center">Documento #'.$i++.' </th></tr>';
                                        $cadena.= '<tr><th width="auto">Nombre</th><td colspan="3">'.Yii::$app->params['documentacion_proveedores_cliente'][Yii::$app->user->identity->id_empresa][$value['id_documento_proveedor']].'<span id="btn-licencia" class="glyphicon glyphicon-eye-open" title="Ver archivo" onclick="verdocumento('."'".$value['nombre']."'".')" style="font-size: 11px !important; position: relative; float: right;"></td></tr>';
                                        $cadena.= '<tr><th width="auto">Fecha seguimiento</th><td>'.$value['fecha_seguimiento'].'</td><th width="auto">Fecha vencimiento</th><td>'.$value['fecha_vencimiento'].'</td></tr>';
                                    }
                                    $cadena.= '</table>';
                                    return $cadena;
                                }
                            ],
                            'observaciones:ntext',
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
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
    function verdocumento(id){
        var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/proveedores/'+id;
        $("#visor").error(function() {
           $("#visor").hide();
           $("#visor_pdf").show();
           $("#visor_pdf").attr("src",src);
        }).attr("src", src);
        $("#visor").show();
        $("#visor_pdf").hide();
        $("#visor_archivo").modal('show');
    }
</script>