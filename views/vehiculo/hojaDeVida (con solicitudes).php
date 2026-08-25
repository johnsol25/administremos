<?php

/* @var $this yii\web\View */


use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use yii\web\JqueryAsset;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\widgets\ActiveForm;

use yii\widgets\DetailView;

use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;

// use kartik\widgets\DateRangePicker;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    exit("Se presento un error al crear el menu. Contacte con administrador");
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

Yii::$app->params['array_documento'] = $array_documento;
// echo"<pre>";print_r($model);die;
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    #export_content{
        display: none  !important;
    }
</style>

<?php
    Modal::begin([
        'header'=>'<h4>Orden de trabajo</h4>',
        'id'=>'update-modal',
        'size'=>'modal-lg'
    ]);

    echo "<div id='updateModalContent'></div>";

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

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><?= Html::encode($modulo) ?></h4></div>
                <div class="panel-body">
                    <!-- FILTRO PARA BUSQUEDA -->
                    <?php ActiveForm::begin(['action' => 'index.php?r=vehiculo/documentacion', 'id' => 'documentacion', 'method' => 'get',]);?>
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="col-md-4">
                                <?php
                                    $array = [];
                                    foreach ($vehiculos_empresa as $key => $value) {
                                        foreach ($value as $key1 => $value1) {
                                            if($key1 <> 'nombre')
                                              $array[$value['nombre']] = $value1;  
                                        }
                                    }
                                    echo Select2::widget([
                                        'value' => $vehiculo_consultado,
                                        'name' => 'lista_vehiculos',
                                        'data' => $array,
                                        'language' => 'es',
                                        'options' => [
                                            'placeholder' => 'Seleccione vehículo a consultar ...',
                                        ],
                                        'pluginOptions' => ['allowClear' => true],
                                        'pluginEvents' => [
                                           "select2:select" => "function() {
                                                $('#vehiculo').val(this.value);
                                            }",
                                           "select2:unselect" => "function() {
                                                $('#vehiculo').val('');
                                            }" 
                                        ]
                                    ]);
                                ?>
                            </div>

                            <div class="col-md-1">
                                <input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
                            </div>
                        </div>
                    </div>

                        <div class="col-md-12 clearfix"><br/></div>
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs" id="myTabs" role="tablist">
                            <li role="presentation" class="active nav-item"><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Ficha técnica</a></li>
                            <li role="presentation" id="divNovedades"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">Mantenimiento</a></li>
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active " id="home"><br>
                                <div class="col-md-12 clearfix"><br/></div>                        
                                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                    <?php
                                        if(isset($model)){
                                            echo DetailView::widget([
                                            'model' => $model,
                                            'template' => "<tr><th width='35%'>{label}</th><td>{value}</td></tr>",
                                            'attributes' => [
                                                // 'id_activo',
                                                [
                                                   'attribute'=>'Foto',
                                                   'value'=> Yii::$app->request->baseUrl.'/uploads/vehiculos/'.$model->foto,
                                                   'format' => ['image',['height'=>'100px']],
                                                ],
                                                'codigo',
                                                'codigo_alterno',
                                                'placa',
                                                'nombre',
                                                'Serie_VIN',
                                                'fecha_inicio_operacion',
                                                [
                                                    'attribute'  => 'id_tipo_activo',
                                                    'value' => $array_tipo_activo[$model->id_tipo_activo],
                                                ],
                                                [
                                                    'attribute'  => 'id_tipo_servicio',
                                                    'value' => $array_tipo_servicio[$model->id_tipo_servicio],
                                                ],
                                                [
                                                    'attribute'  => 'id_variable_control',
                                                    'value' => $array_variable_control[$model->id_variable_control],
                                                ],
                                                'valor_variable_kms',
                                                [
                                                    'attribute'  => 'id_criticidad',
                                                    'value' => $array_criticidad[$model->id_criticidad],
                                                ],
                                                [
                                                    'attribute'  => 'id_prioridad',
                                                    'value' => $array_prioridad[$model->id_prioridad],
                                                ],
                                                'modelo',
                                                'marca',
                                                [
                                                    'attribute'  => 'linea1',
                                                    'value' => empty($model->linea1)  ?  '-': $model->linea1,
                                                ],
                                                [
                                                    'attribute'  => 'linea2',
                                                    'value' => empty($model->linea2)  ?  '-': $model->linea2,
                                                ],
                                                [
                                                    'attribute'  => 'linea3',
                                                    'value' => empty($model->linea3)  ?  '-': $model->linea3,
                                                ],
                                                'potencia',
                                                'cilindrada',
                                                'capacidad',
                                                'color',
                                                [
                                                    'attribute'  => 'activate',
                                                    'value' => $model->activate === 1  ?  'Activo': 'Inactivo',
                                                ],
                                                'identificacion_propietario',
                                                'nombre_propietario',
                                                [
                                                    'attribute'  => 'identificacion_empresa_afilliacion',
                                                    'value' => empty($model->identificacion_empresa_afilliacion)  ?  '-': $model->identificacion_empresa_afilliacion,
                                                ],
                                                [
                                                    'attribute'  => 'nombre_empresa_afilliacion',
                                                    'value' => empty($model->nombre_empresa_afilliacion)  ?  '-': $model->nombre_empresa_afilliacion,
                                                ],
                                                [
                                                    'label'  => 'Tarjeta propiedad',
                                                    'format' => 'raw',
                                                    'value' => function ($model) {
                                                        if(isset(Yii::$app->params['array_documento'][1][0]['nombre'])){
                                                            return '<table width="100%" id="" class= "table-condensed table-hover">
                                                                <tr><th width="30%">Soporte</th>
                                                                <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(1)"></span>
                                                                </th></tr>
                                                            </table>';
                                                        }else{
                                                            return ' - ';
                                                        }
                                                    },       
                                                ],
                                                [
                                                    'label'  => 'Tarjeta operación',
                                                    'format' => 'raw',
                                                    'value' => function ($model) {
                                                        if(isset(Yii::$app->params['array_documento'][2][0]['nombre'])){
                                                            return '<table width="100%" id="" class= "table-condensed table-hover">
                                                                <tr><th width="30%">Soporte</th>
                                                                <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(2)"></span>
                                                                </th></tr>
                                                                <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][2][0]['fecha_vencimiento'].'</td></tr>
                                                            </table>';
                                                        }else{
                                                            return ' - ';
                                                        }
                                                    },       
                                                ],
                                                [
                                                    'label'  => 'Revisión Técnomecanica',
                                                    'format' => 'raw',
                                                    'value' => function ($model) {
                                                        if(isset(Yii::$app->params['array_documento'][3][0]['nombre'])){
                                                            return '<table width="100%" id="" class= "table-condensed table-hover">
                                                                <tr><th width="30%">Soporte</th>
                                                                <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(3)"></span>
                                                                </th></tr>
                                                                <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][3][0]['fecha_vencimiento'].'</td></tr>
                                                            </table>';
                                                        }else{
                                                            return ' - ';
                                                        }
                                                    },       
                                                ],
                                                [
                                                    'label'  => 'Seguro Obligatorio Accidentes de Tránsito(SOAT)',
                                                    'format' => 'raw',
                                                    'value' => function ($model) {
                                                        if(isset(Yii::$app->params['array_documento'][4][0]['nombre'])){
                                                            return '<table width="100%" id="" class= "table-condensed table-hover">
                                                                <tr><th width="30%">Soporte</th>
                                                                <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(4)"></span>
                                                                </th></tr>
                                                                <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][4][0]['fecha_vencimiento'].'</td></tr>
                                                            </table>';
                                                        }else{
                                                            return ' - ';
                                                        }
                                                    },       
                                                ],
                                                [
                                                    'label'  => 'Seguro Todo Riesgo',
                                                    'format' => 'raw',
                                                    'value' => function ($model) {
                                                        if(isset(Yii::$app->params['array_documento'][5][0]['nombre'])){
                                                            return '<table width="100%" id="" class= "table-condensed table-hover">
                                                                <tr><th width="30%">Soporte</th>
                                                                <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(5)"></span>
                                                                </th></tr>
                                                                <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][5][0]['fecha_vencimiento'].'</td></tr>
                                                            </table>';
                                                        }else{
                                                            return ' - ';
                                                        }  
                                                    },
                                                ],
                                                [
                                                    'label'  => 'Seguro Contractual',
                                                    'format' => 'raw',
                                                    'value' => function ($model) {
                                                        if(isset(Yii::$app->params['array_documento'][6][0]['nombre'])){
                                                            return '<table width="100%" id="" class= "table-condensed table-hover">
                                                                <tr><th width="30%">Soporte</th>
                                                                <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(6)"></span>
                                                                </th></tr>
                                                                <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][6][0]['fecha_vencimiento'].'</td></tr>
                                                            </table>';
                                                        }else{
                                                            return ' - ';
                                                        }
                                                    },       
                                                ],
                                                [
                                                    'label'  => 'Seguro Extracontractual',
                                                    'format' => 'raw',
                                                    'value' => function ($model) {
                                                        if(isset(Yii::$app->params['array_documento'][7][0]['nombre'])){
                                                            return '<table width="100%" id="" class= "table-condensed table-hover">
                                                                <tr><th width="30%">Soporte</th>
                                                                <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(7)"></span>
                                                                </th></tr>
                                                                <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][7][0]['fecha_vencimiento'].'</td></tr>
                                                            </table>';
                                                        }else{
                                                            return ' - ';
                                                        }
                                                    },   
                                                ],
                                            ],
                                            ]);
                                        }
                                    ?>
                                </div>
                            </div>
                            <div role="tabpanel" class="tab-pane" id="profile">
                                <br>
                                    <!-- LISTA ORDENES DE TRABAJO -->
                                    <div class="panel panel-default">
                                        <div class="panel-heading">ORDENES DE TRABAJO</h4></div>
                                        <div class="panel-body">
                                            <?php
                                                $campos_no_mostrar = array(
                                                    'id_tarea_politica','criticidad_activo','fecha_creacion_sol','fecha_ultimo_mantenimiento',
                                                    'fecha_proximo_mantenimiento','kilometraje','nombre_activo','codigo_activo','id_tarea','id_activo'
                                                );
                                                $searchAttributes = [];
                                                $searchModel = [];
                                                $searchColumns = [];

                                                ActiveForm::begin(['action' => 'index.php?r=vehiculo/documentacion', 'id' => 'documentacion', 'method' => 'get',]);
                                                    if(isset($items[0])){
                                                        foreach ($items[0] as $key => $value) {
                                                            $searchAttributes[]=$key;
                                                        }

                                                        foreach ($searchAttributes as $searchAttribute) {
                                                            $filterName = $searchAttribute;
                                                            $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                                                            $searchModel[$searchAttribute] = $filterValue;
                                                            $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
                                                            if($searchAttribute == 'fecha_ultimo_manto' || $searchAttribute == 'fecha_proximo_manto' || $searchAttribute == 'fecha_inicio_programacion' || $searchAttribute == 'fecha_fin_programacion'){
                                                                $filer = DatePicker::widget([
                                                                        'name' => $searchAttribute,
                                                                        'type' => DatePicker::TYPE_INPUT,
                                                                        'options' => ['placeholder' => 'Seleccione fecha ...'],
                                                                        'value' => $filterValue,
                                                                        'language' => 'es',
                                                                        'pluginOptions' => [
                                                                            'format' => 'yyyy-mm-dd',
                                                                            'autoclose' => true,
                                                                            'todayHighlight' => true,
                                                                            'autoWidget' => true,
                                                                        ]
                                                                    ]);
                                                            } 

                                                            if(!in_array($searchAttribute, $campos_no_mostrar)){
                                                                $searchColumns[] = [
                                                                    'attribute' => $searchAttribute,
                                                                    'filter' => $filer,
                                                                    'value' => $searchAttribute,
                                                                    'headerOptions' => ['style' => 'white-space: normal;'],
                                                                ];
                                                            }

                                                            $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                                                return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                            });
                                                        }
                                                    }
                                                    echo '<input id="vehiculo" name="vehiculo" value="'. $vehiculo_consultado.'" type="hidden">';
                                                ActiveForm::end();

                                                $nombre_archivo = 'LISTA ORDENES DE MANTENIMIENTO VEHICULO/ACTIVO '.$vehiculo_consultado;
                                                echo GridView::widget([
                                                    'dataProvider' => new ArrayDataProvider([
                                                        'allModels' => $items,
                                                        'sort' => [
                                                            'attributes' => $searchAttributes,
                                                        ],
                                                        'pagination' => [
                                                            'pageSize' => 10,
                                                        ],
                                                    ]),
                                                    'filterModel' => $searchModel,
                                                    'columns' => array_merge(
                                                        $searchColumns, [
                                                        // [
                                                        //     'class' => 'yii\grid\ActionColumn',
                                                        //     // 'header' => 'Acción',
                                                        //     'headerOptions' => ['style' => 'color:#337ab7'],
                                                        //     'template' => '{ordenTrabajo}',
                                                        //     'buttons' => [
                                                        //         'ordenTrabajo' => function ($url, $model, $key) {
                                                        //             $key = 'O'.$key;
                                                        //             return 
                                                        //             Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                                        //                 [
                                                        //                 'value'=> Url::to(['vehiculo/ordentrabajo', 'model' => $model,]),
                                                        //                 'id' => $key,
                                                        //                 'class'=>'ot-modal-click grid-action text-primary',
                                                        //                 'onclick' => "f('".$key."')",
                                                        //                 'data-toggle'=>'tooltip',
                                                        //                 'data-placement'=>'bottom',
                                                        //                 'title' => 'Ver orden', 
                                                        //                 'style' => 'border:0; background:transparent',
                                                        //             ]);
                                                        //         },
                                                        //     ],
                                                        // ]
                                                    ]),
                                                    'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                                    'pjax' => true,
                                                    'panel' => [
                                                        'beforeOptions' => ['class'=>'kv-panel-before'],
                                                        'footer' => true,
                                                        'heading' => false,
                                                    ],
                                                    'toolbar' =>  [
                                                        // '{toggleData}',
                                                        // '{export}',
                                                    ],
                                                    'panelBeforeTemplate' => '
                                                        <div class="pull-left" style="padding-top: 10px">
                                                            {summary}    
                                                         </div>
                                                         <div class="pull-right">
                                                             <div class="btn-toolbar kv-grid-toolbar" role="toolbar">
                                                                 {toolbar}
                                                             </div>    
                                                         </div>
                                                         {before}
                                                         <div class="clearfix"></div>',
                                                    'panelTemplate' => '{panelBefore}{items}{pager}',
                                                    'exportContainer' => ['class' => 'btn-group-sm'],
                                                    'exportConfig' => [
                                                        GridView::HTML => ['label' => 'HTML', 'filename' => $nombre_archivo],
                                                        GridView::TEXT  => ['label' => 'Text', 'filename' => $nombre_archivo],
                                                        GridView::EXCEL => ['label' => 'Excel','filename' => $nombre_archivo
                                                        ],
                                                        // GridView::PDF => ['label' => 'PDF'],
                                                    ],
                                                    'export' => [
                                                        'showConfirmAlert' => false,
                                                        'label' => 'Exportar',
                                                        'fontAwesome' => false
                                                    ],
                                                    'condensed' => true,
                                                    'bordered' => true,
                                                    'striped' => true,
                                                    'responsive'=>true,
                                                    // 'floatHeader'=>true,
                                                    'persistResize'=>false,
                                                    'responsiveWrap' => false,
                                                ]);
                                            ?>
                                        </div>
                                    </div>

                                    <!-- LISTA SOLICITUDES DE TRABAJO -->
                                    <div class="panel panel-default">
                                        <div class="panel-heading">SOLICITUDES DE TRABAJO</h4></div>
                                        <div class="panel-body">
                                            <?php
                                                $campos_no_mostrar = array(
                                                    'id_tarea_politica','criticidad_activo','fecha_creacion_sol','fecha_ultimo_mantenimiento',
                                                    'fecha_proximo_mantenimiento','kilometraje','nombre_activo','codigo_activo','id_tarea','id_activo'
                                                );
                                                $searchAttributes = [];
                                                $searchModel = [];
                                                $searchColumns = [];

                                                ActiveForm::begin(['action' => 'index.php?r=vehiculo/documentacion', 'id' => 'preventivo', 'method' => 'get',]);
                                                    if(isset($items[0])){
                                                        foreach ($items[0] as $key => $value) {
                                                            $searchAttributes[]=$key;
                                                        }

                                                        foreach ($searchAttributes as $searchAttribute) {
                                                            $filterName = $searchAttribute;
                                                            $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                                                            $searchModel[$searchAttribute] = $filterValue;
                                                            $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
                                                            if($searchAttribute == 'fecha_ultimo_manto' || $searchAttribute == 'fecha_proximo_manto' || $searchAttribute == 'fecha_inicio_programacion' || $searchAttribute == 'fecha_fin_programacion'){
                                                                $filer = DatePicker::widget([
                                                                        'name' => $searchAttribute,
                                                                        'type' => DatePicker::TYPE_INPUT,
                                                                        'options' => ['placeholder' => 'Seleccione fecha ...'],
                                                                        'value' => $filterValue,
                                                                        'language' => 'es',
                                                                        'pluginOptions' => [
                                                                            'format' => 'yyyy-mm-dd',
                                                                            'autoclose' => true,
                                                                            'todayHighlight' => true,
                                                                            'autoWidget' => true,
                                                                        ]
                                                                    ]);
                                                            } 

                                                            if(!in_array($searchAttribute, $campos_no_mostrar)){
                                                                $searchColumns[] = [
                                                                    'attribute' => $searchAttribute,
                                                                    'filter' => $filer,
                                                                    'value' => $searchAttribute,
                                                                    'headerOptions' => ['style' => 'white-space: normal;'],
                                                                ];
                                                            }

                                                            $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                                                return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                            });
                                                        }
                                                    }
                                                    echo '<input id="vehiculo" name="vehiculo" value="'. $vehiculo_consultado.'" type="hidden">';
                                                ActiveForm::end();

                                                $nombre_archivo = 'LISTA SOLICITUDES MANTENIMIENTO VEHICULO/ACTIVO '.$vehiculo_consultado;
                                                echo GridView::widget([
                                                    'dataProvider' => new ArrayDataProvider([
                                                        'allModels' => $items,
                                                        'sort' => [
                                                            'attributes' => $searchAttributes,
                                                        ],
                                                        'pagination' => [
                                                            'pageSize' => 10,
                                                        ],
                                                    ]),
                                                    'filterModel' => $searchModel,
                                                    'columns' => array_merge(
                                                        $searchColumns, [
                                                        // [
                                                        //     'class' => 'yii\grid\ActionColumn',
                                                        //     // 'header' => 'Acción',
                                                        //     'headerOptions' => ['style' => 'color:#337ab7'],
                                                        //     'template' => '{solicitudTrabajo}',
                                                        //     'buttons' => [
                                                        //         'solicitudTrabajo' => function ($url, $model, $key) {
                                                        //             $key = 'S'.$key;
                                                        //             return 
                                                        //             Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                                        //                 [
                                                        //                 'value'=> Url::to(['vehiculo/solicitudtrabajo', 'model' => $model,]),
                                                        //                 'id' => $key,
                                                        //                 'class'=>'ot-modal-click grid-action text-primary',
                                                        //                 'onclick' => "f('".$key."')",
                                                        //                 'data-toggle'=>'tooltip',
                                                        //                 'data-placement'=>'bottom',
                                                        //                 'title' => 'Ver solicitud', 
                                                        //                 'style' => 'border:0; background:transparent',
                                                        //             ]);
                                                        //         },
                                                        //     ],
                                                        // ]
                                                    ]),
                                                    'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                                    'pjax' => true,
                                                    'panel' => [
                                                        'beforeOptions' => ['class'=>'kv-panel-before'],
                                                        'footer' => true,
                                                        'heading' => false,
                                                    ],
                                                    'toolbar' =>  [
                                                        // '{toggleData}',
                                                        // '{export}',
                                                    ],
                                                    'panelBeforeTemplate' => '
                                                        <div class="pull-left" style="padding-top: 10px">
                                                            {summary}    
                                                         </div>
                                                         <div class="pull-right">
                                                             <div class="btn-toolbar kv-grid-toolbar" role="toolbar">
                                                                 {toolbar}
                                                             </div>    
                                                         </div>
                                                         {before}
                                                         <div class="clearfix"></div>',
                                                    'panelTemplate' => '{panelBefore}{items}{pager}',
                                                    'exportContainer' => ['class' => 'btn-group-sm'],
                                                    'exportConfig' => [
                                                        GridView::HTML => ['label' => 'HTML', 'filename' => $nombre_archivo],
                                                        GridView::TEXT  => ['label' => 'Text', 'filename' => $nombre_archivo],
                                                        GridView::EXCEL => ['label' => 'Excel','filename' => $nombre_archivo
                                                        ],
                                                        // GridView::PDF => ['label' => 'PDF'],
                                                    ],
                                                    'export' => [
                                                        'showConfirmAlert' => false,
                                                        'label' => 'Exportar',
                                                        'fontAwesome' => false
                                                    ],
                                                    'condensed' => true,
                                                    'bordered' => true,
                                                    'striped' => true,
                                                    'responsive'=>true,
                                                    // 'floatHeader'=>true,
                                                    'persistResize'=>false,
                                                    'responsiveWrap' => false,
                                                ]);
                                            ?>
                                        </div>
                                    </div>
                            </div>
                            <div class="col-md-12 clearfix"><hr/></div>
                        </div>
                    <?php ActiveForm::end();?>                        
                </div>
            </div>
        </div>
   
        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
        </div>
    </div>
</div>
<script type="text/javascript">
    // $('textarea[name=export_content]').hide()
$(document).ready(function(){
    $('#consultar').click(function () {
        $("#preventivo").submit();
    });  
});

var array_documentos = <?php echo json_encode($array_documento)?>;
//recibe tipo de documento
function verdocumento(id){
    var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/vehiculos/'+array_documentos[id][0]['nombre'];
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