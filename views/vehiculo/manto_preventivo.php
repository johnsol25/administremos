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

use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista manto_preventivo-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '{solicitudTrabajo} ';
$CheckboxColumn = [];$content = '';
if(isset($permisos[3])){
    $botones_accion.='{aprobacionTarea} ';

    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
                                return [
                                    'id'=>"chk_$model[id_tarea]", 
                                    'title' => 'Marcar tarea', 
                                    'onclick'=>"" 
                                ];
                            },
                        ];

    $content = ['content' =>
                Html::button('<i class="glyphicon glyphicon-ok"></i> Aprobar marcadas', ['type' => 'button', 'title' => 'Aprobar tareas seleccionadas', 'class' => 'text-primary btn btn-primary', 'onclick' => 'AprobarAll()'])
               ];
}
// echo "<pre>";print_r($items);die;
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
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);

    echo "<div id='updateModalContent'></div>";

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
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="col-md-2">
                                Buscar por
                            </div>
                            <div class="col-md-4">
                                <?php //echo 'vehiculo_consultado='.$vehiculo_consultado;
                                    $array = [];
                                    foreach ($vehiculos_empresa as $key => $value) {
                                        foreach ($value as $key1 => $value1) {
                                            if($key1 <> 'nombre')
                                              $array[$value['nombre']] = $value1;  
                                        }
                                    }
                                    echo Select2::widget([
                                        'value' => $vehiculo_consultado,
                                        'id' => 'lista_vehiculos',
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
                            <div class="col-md-2">
                                <input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success" onclick ='javascript:$("#loading").addClass("hide");'>
                            </div>
                            <?php if(isset($permisos[3])){?>
                            <div class="col-md-2">
                                <?=Html::a('<i class="glyphicon glyphicon-file"></i> Generar plan', ['planmanto'], ['class' => 'btn btn-danger',  'title' => 'Generar matenimiento', 'onclick' => 'javascript:$("#loading").addClass("hide");']);
                                ?>
                            </div>
                            <?php }?>
                            <div class="col-md-2">
                                <?=Html::a('<i class="glyphicon glyphicon-file"></i> Cronograma', ['cronogramamanto'], ['class' => 'btn btn-info',  'title' => 'Generar matenimiento']);
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- LISTA TAREAS PREVENTIVAS POR APROBAR DE TRABAJO -->
                    <div class="panel panel-default">
                        <div class="panel-heading">TAREAS PREVENTIVAS POR APROBAR</h4></div>
                        <div class="panel-body">
                            <div class="panel panel-default">
                                <div id = "sinAprobar" class="panel-body">
                                    <?php
                                        $campos_no_mostrar = array(
                                            'id_tarea_politica','criticidad_activo','fecha_creacion_sol',
                                            'kilometraje','nombre_activo','codigo_activo','#_Solicitud','fecha_fin_programacion','placa','tarea','id_tarea','prioridad_activo','estado','id_activo','tiempo_ejecucion','incremento_diario','fecha_proximo_mantenimiento'
                                        );
                                        $searchAttributes = [];
                                        $searchModel = [];
                                        $searchColumns = [];

                                        ActiveForm::begin(['action' => 'index.php?r=vehiculo/preventivo', 'id' => 'preventivo', 'method' => 'get',]);
                                            if(isset($items[0])){
                                                foreach ($items[0] as $key => $value) {
                                                    $searchAttributes[]=$key;
                                                }

                                                foreach ($searchAttributes as $searchAttribute) {
                                                    $filterName = $searchAttribute;
                                                    $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                                                    $searchModel[$searchAttribute] = $filterValue;

                                                    $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
                                                    if($searchAttribute == 'fecha_ultimo_mantenimiento' || $searchAttribute == 'fecha_inicio_programacion'){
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

                                        $nombre_archivo = 'TAREAS MANTENIMIENTO POR APROBAR DEL VEHICULO/ACTIVO '.$vehiculo_consultado;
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
                                            'options' => ['style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                                            'columns' => array_merge(
                                                $searchColumns, [
                                                [
                                                    'class' => 'yii\grid\ActionColumn',
                                                    // 'header' => '<span style="color:#fff">_______</span>',
                                                    'headerOptions' => ['style' => 'color:#337ab7'],
                                                    'template' => $botones_accion,
                                                    'buttons' => [
                                                        'solicitudTrabajo' => function ($url, $model, $key) {
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                                                [
                                                                'value'=> Url::to(['vehiculo/solicitudtrabajo', 'model' => base64_encode(json_encode($model))]),
                                                                'id' => $key,
                                                                'class'=>'text-black',
                                                                'onclick' => "f($key)",
                                                                'data-toggle'=>'tooltip',
                                                                'data-placement'=>'bottom',
                                                                'title' => 'Ver solicitud', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },

                                                        'aprobacionTarea' => function ($url, $model, $key) {
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-ok'></span>",
                                                                [
                                                                'id' => $model['id_tarea'],
                                                                'class'=>'text-primary',
                                                                'onclick' => "AprobarAll(this)",
                                                                'title' => 'Aprobar tarea', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },
                                                        /*
                                                        'delete' => function ($url, $model, $key) {
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-trash'></span>",
                                                                [
                                                                'id' => $model['id_tarea'],
                                                                'class'=>'text-danger',
                                                                'onclick' => "AnularAll(this)",
                                                                'title' => 'Anular tarea', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },*/
                                                    ],
                                                ],
                                                $CheckboxColumn,
                                            ]),
                                            'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                            // 'pjax' => true,
                                            'panel' => [
                                                'beforeOptions' => ['class'=>'kv-panel-before'],
                                                'footer' => true,
                                                'heading' => false,
                                            ],
                                            'toolbar' =>  [
                                                $content,
                                                // '{toggleData}',
                                                '{export}',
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
                    </div>

                    <!-- LISTA TAREAS PREVENTIVAS APROBADAS -->
                    <div class="panel panel-default">
                        <div class="panel-heading">TAREAS PREVENTIVAS APROBADAS</h4></div>
                        <div class="panel-body">
                            <div class="panel panel-default">
                                <div class="panel-body">
                                    <?php
                                        $campos_no_mostrar = array(
                                            'id_tarea_politica1','criticidad_activo1','fecha_creacion_sol1',
                                            'kilometraje1','nombre_activo1','codigo_activo1','#_Solicitud1','placa1','tarea1','id_tarea1','variable_control1','frecuencia1','tiempo_ejecucion1','prioridad_activo1','incremento_diario1','fecha_ultimo_mantenimiento1','fecha_proximo_mantenimiento1','frecuencia1'
                                        );
                                        $searchAttributes = [];
                                        $searchModel = [];
                                        $searchColumns = [];
                                        ActiveForm::begin(['action' => 'index.php?r=vehiculo/preventivo', 'id' => 'preventivo', 'method' => 'get',]);
                                            if(isset($items_aprobados[0])){
                                                foreach ($items_aprobados[0] as $key => $value) {
                                                    $searchAttributes[]=$key;
                                                }

                                                foreach ($searchAttributes as $searchAttribute) {
                                                    $filterName = $searchAttribute;
                                                    $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                                                    $searchModel[$searchAttribute] = $filterValue;
                                                    $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
                                                    if($searchAttribute == 'fecha_inicio1' || $searchAttribute == 'fecha_fin1'){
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
                                                        $label = str_replace("_"," ",trim($searchAttribute,1));
                                                        $searchColumns[] = [
                                                            'attribute' => $searchAttribute,
                                                            'label' => ucwords(strtolower($label)),
                                                            'filter' => $filer,
                                                            'value' => $searchAttribute,
                                                            'headerOptions' => ['style' => 'white-space: normal;'],
                                                        ];
                                                    }

                                                    $items_aprobados = array_filter($items_aprobados, function($item) use (&$filterValue, &$searchAttribute) {
                                                        return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                    });
                                                }
                                            }
                                        ActiveForm::end();
                                        $nombre_archivo = 'TAREAS MANTENIMIENTO APROBADAS VEHICULO/ACTIVO '.$vehiculo_consultado;
                                        echo GridView::widget([
                                            'dataProvider' => new ArrayDataProvider([
                                                'allModels' => $items_aprobados,
                                                'sort' => [
                                                    'attributes' => $searchAttributes,
                                                ],
                                                'pagination' => [
                                                    'pageSize' => 10,
                                                ],
                                            ]),
                                            // 'filterModel' => $searchModel,
                                            'options' => ['style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                                            'columns' => array_merge(
                                                $searchColumns, [
                                                [
                                                    'class' => 'yii\grid\ActionColumn',
                                                    // 'header' => 'Acción',
                                                    'headerOptions' => ['style' => 'color:#337ab7'],
                                                    'template' => '{ordenTrabajo}',
                                                    'buttons' => [
                                                        'ordenTrabajo' => function ($url, $model, $key) {
                                                            $key = 'SO'.$key;
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                                                [
                                                                'value'=> Url::to(['vehiculo/ordentrabajo', 'model' => base64_encode(json_encode($model)),]),
                                                                'id' => $key,
                                                                'class'=>'ot-modal-click grid-action text-black',
                                                                'onclick' => "f('$key')",
                                                                'data-toggle'=>'tooltip',
                                                                'data-placement'=>'bottom',
                                                                'title' => 'Ver solicitud/orden', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },
                                                    ],
                                                ]
                                            ]),
                                            'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                            // 'pjax' => true,
                                            'panel' => [
                                                'beforeOptions' => ['class'=>'kv-panel-before'],
                                                'footer' => true,
                                                'heading' => false,
                                            ],
                                            'toolbar' =>  [
                                                // '{toggleData}',
                                                '{export}',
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
                    </div>
                </div>
            </div>
        </div>
   
        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
        </div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
    $(document).ready(function(){
        $('#consultar').click(function () {
            $("#preventivo").submit();
        }); 
    });

    function AprobarAll(obj){
        if(obj){
            lista_aprobar = obj.id;
        }else{
            var data = [];
            var lista_aprobar = '';
            $("#sinAprobar table tbody input:checkbox:checked").each(function (index) {
                lista_aprobar+= $(this).attr('id').replace('chk_','')+';';
            });

            if(lista_aprobar == ''){
                data['success'] = 0;
                data['msg'] = 'Debe elegir por lo menos una tarea';
                lanzaRespuesta('APROBACIÓN TAREAS', data);
                return false;
            }
        }

        lanzaConfirmacion('APROBACIÓN TAREAS', "¿Realmente desea aprobar esta(s) tarea(s)?", "Aprobacion('"+lista_aprobar+"')");
    }

    function Aprobacion(lista_aprobar){
        $("#loading").removeClass("hide");
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Faprobaciontareas'?>',
            type: 'post',
            dataType: "json",
            data: {'id_activo': $('#lista_vehiculos').val(), 'id_tarea': lista_aprobar},
            success: function (data) {console.log(data);
                $('#formato').modal('hide');
                $("#loading").addClass("hide");
                lanzaRespuesta('APROBACIÓN TAREAS', data);                  
                if(data.success == 1){
                    $('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="recargar();">Cerrar</button>');
                }
            }
        });
    }

    function AnularAll(obj){
        if(obj){
            lista_anulacion = obj.id;
        }else{
            var data = [];
            var lista_anulacion = '';
            $("#sinAprobar table tbody input:checkbox:checked").each(function (index) {
                lista_anulacion+= $(this).attr('id').replace('chk_','')+';';
            });

            if(lista_anulacion == ''){
                data['success'] = 0;
                data['msg'] = 'Debe elegir por lo menos una tarea';
                lanzaRespuesta('ANULACIÓN TAREAS', data);
                return false;
            }
        }

        lanzaConfirmacion('ANULACIÓN TAREAS', "¿Realmente desea anular esta(s) tarea(s)?", "Anulacion('"+lista_anulacion+"')");
    }

    function Anulacion(lista_anulacion){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fanulaciontareas'?>',
            type: 'post',
            dataType: "json",
            data: {'id_tarea': lista_anulacion},
            success: function (data) {console.log(data);
                if(data.success == 1){
                    $('#formato').modal('hide');
                    lanzaRespuesta('ANULACIÓN TAREAS', data);  
                    $('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');      
                }
            }
        });
    }

    function recargar(){
        $("#loading").removeClass("hide");
        location.reload();
    }
</script>