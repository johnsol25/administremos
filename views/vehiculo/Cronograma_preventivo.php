<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;
use yii\widgets\Pjax;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ReporteDocumentos-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}


$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '';
$CheckboxColumn = [];
if(isset($permisos[3])){
    $botones_accion.='{aprobacionTarea} ';
    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
                               // if(trim($model['fec_real_ejec']) != '-'){
                               //      return [
                               //          'id'=> "chk_".base64_encode(json_encode($model)), 
                               //          'title' => 'Marcar actividad', 
                               //          'style'=>'display:none',
                               //      ];
                               // }else{
                                    return [
                                        'id'=> "chk_".base64_encode(json_encode($model)), 
                                        'title' => 'Marcar actividad', 
                                    ];
                               //  }
                            },
                        ];
}

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
</style>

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
                    <?=Html::a('<i class="glyphicon glyphicon-file"></i> Plan mantenimiento', ['preventivo'], ['class' => 'btn btn-default',  'title' => 'Plan matenimiento']);
                    ?><br><br>

                    <!-- FILTRO PARA BUSQUEDA -->
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="filtros col-md-12">
                            <?php ActiveForm::begin(['action' => '', 'id' => 'formulario', 'method' => 'post',]);?>
                                <div class="col-md-1 text-left">
                                    <b>Buscar</b>
                                </div>
                                <div class="col-md-4 text-left">
                                    <?php //echo 'vehiculo_consultado='.$vehiculo_consultado;
                                        $array = [];
                                        foreach ($vehiculos_empresa as $key => $value) {
                                            foreach ($value as $key1 => $value1) {
                                                if($key1 <> 'nombre')
                                                  $array[$value['nombre']] = $value1;  
                                            }
                                        }
                                        $array['Todos']['%'] = 'Todos los activos';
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

                                <div class="col-md-6 text-left">
                                    <div class="col-md-2"><b>Fecha</b></div>  
                                    <div class="col-md-5">
                                        <?php
                                            echo DatePicker::widget([
                                                'name' => 'fecha_inicio',
                                                'id' => 'fecha_inicio',
                                                'value' => $fecha_inicio,
                                                // 'type' => DatePicker::TYPE_INPUT,
                                                'pickerButton' => false,
                                                'options' => ['placeholder' => 'Fecha inicio'],
                                                'language' => 'es',
                                                'readonly' => true,
                                                'pluginOptions' => [
                                                    'format' => 'yyyy-mm-dd',
                                                    'autoclose' => true,
                                                    'todayHighlight' => true,
                                                    'autoWidget' => true,
                                                ],
                                                'pluginEvents' => [
                                                   "changeDate" => "function(e) {
                                                        $('#fecha_final').val('');
                                                        fecha = $('#fecha_inicio').val();
                                                        $('#fecha_final').parent().kvDatepicker('setStartDate', fecha);

                                                        f = $('#fecha_inicio').val();
                                                        vec = f.split('-'); // Parsea y pasa a un vector
                                                        var fecha = new Date(vec[0], vec[1], vec[2]); // crea el Date
                                                        fecha.setFullYear(fecha.getFullYear()+parseInt(anios_plan)); // Hace el cálculo
                                                        res = fecha.getFullYear()+'-'+fecha.getMonth()+'-'+fecha.getDate(); // carga el resultado
                                                        $('#fecha_final').parent().kvDatepicker('setEndDate', res);
                                                    }"
                                                ]
                                            ]);
                                        ?>
                                    </div>

                                    <div class="col-md-5">
                                        <?php
                                            echo DatePicker::widget([
                                                'name' => 'fecha_final',
                                                'id' => 'fecha_final',
                                                'value' => $fecha_final,
                                                // 'type' => DatePicker::TYPE_INPUT,
                                                'pickerButton' => false,
                                                'options' => ['placeholder' => 'Fecha final'],
                                                'language' => 'es',
                                                'readonly' => true,
                                                'pluginOptions' => [
                                                    'format' => 'yyyy-mm-dd',
                                                    'autoclose' => true,
                                                    'todayHighlight' => true,
                                                    'autoWidget' => true,
                                                    'startDate' => $fecha_inicio,
                                                ],
                                                'pluginEvents' => [
                                                   "changeDate" => "function(e) {
                                                    }"
                                                ]
                                            ]);
                                        ?>
                                    </div>
                                </div>

                                <div class="col-md-1 text-left">
                                    <input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
                                </div>
                            </div>
                            <?php ActiveForm::end();?>
                        </div>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">CRONOGRAMA DE MANTENIMIENTO</h4></div>
                        <div id = "sinAprobar" class="panel-body">
                            <div class="panel panel-default">
                                <div class="panel-body" style="overflow-x:auto;">
                                    <?php
                                        // print_r($items);die;
                                        if($items){
                                            $campos_no_mostrar = array('id_actividad', 'id_plan_trabajo');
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
                                                        if($searchAttribute == 'fecha_reporte_sistema'){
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
                                                                    ],
                                                                    'pluginEvents' => [
                                                                       "changeDate" => "function(e) {
                                                                            // location.reload();
                                                                        }",
                                                                       "clearDate" => "function(e) {
                                                                            // location.reload();
                                                                        }",
                                                                    ]
                                                                ]);
                                                        } 

                                                        if(!in_array($searchAttribute, $campos_no_mostrar)){
                                                            $searchColumns[] = [
                                                                'attribute' => $searchAttribute,
                                                                'filter' => $filer,
                                                                'value' => $searchAttribute,
                                                                'headerOptions' => ['class' => 'text-primary', 'style' => 'white-space: normal;'],
                                                            ];
                                                        }
                                                        
                                                        $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                                            return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                        });
                                                    }
                                                }
                                            ActiveForm::end();

                                            $nombre_archivo = 'PLAN MANTENIMIENTO';
                                            \yii\widgets\Pjax::begin(['id' => 'table-activos']);
                                            echo GridView::widget([
                                                'moduleId' => 'gridviewKrajee' ,
                                                'dataProvider' => new ArrayDataProvider([
                                                    'allModels' => $items,
                                                    'sort' => [
                                                        // 'attributes' => $searchAttributes,
                                                    ],
                                                    'pagination' => [
                                                        'pageSize' => 1000,
                                                    ],
                                                ]),
                                                'options' => ['style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                                                // 'filterModel' => $searchModel,
                                                'columns' => array_merge(
                                                    $searchColumns, [
                                                ]),
                                                'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                                'panel' => [
                                                    'beforeOptions' => ['class'=>'kv-panel-before text-primary'],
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
                                                'containerOptions' => ['style'=>'overflow: auto'], // only set when $responsive = false
                                                // 'pjax'=>true,
                                                // 'condensed' => true,
                                                'bordered' => true,
                                                'striped' => true,
                                                'responsive'=>false,
                                                // 'floatHeader'=>true,
                                                'persistResize'=>false,
                                                'responsiveWrap' => false,
                                                'hover'=>true,
                                            ]);
                                            \yii\widgets\Pjax::end();
                                        }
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
<script type="text/javascript">
$(document).ready(function(){
    $('#consultar').click(function () {
        var $btn = $(this).button('loading');
        var data = [];

        var validar = 'S';
        $(".filtros").find(':input').each(function() {
            if(!$(this).val())validar = 'N';
        });

        if(validar == 'N'){
            data['msg'] = 'Digite todos los datos del filtro';
            lanzaRespuesta('CRONOGRAMA DE MANTENIMIENTO', data);
            $btn.button('reset');
            return false;
        }

        $("#formulario").submit();
    });
});
</script>