<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;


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
// echo "<pre>->";print_r($actividad);print_r($fecha_inicio);die
// echo "<pre>->";print_r($_POST);
$botones_accion = '';
$CheckboxColumn = [];
if(isset($_POST['generado']) && $_POST['generado'] == 'N' && isset($permisos[3])){
    // $botones_accion.='{aprobacionTarea} ';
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
                    ?>
                    <?=Html::a('<i class="glyphicon glyphicon-file"></i> Cronograma', ['cronogramamanto'], ['class' => 'btn btn-info',  'title' => 'Generar matenimiento']);
                    ?><br><br>
                    <!-- FILTRO PARA BUSQUEDA -->
                    <div class="panel panel-default">
                        <?php ActiveForm::begin(['action' => '', 'id' => 'formulario', 'method' => 'post',]);?>
                        <div class="filtros panel-body">
                            <div class="col-md-12">
                                <div class="col-md-4 text-left"><b>Activo</b>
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
                                                    agregarItemsFiltro(this.value);
                                                }",
                                               "select2:unselect" => "function() {
                                                    agregarItemsFiltro();
                                                }" 
                                            ]
                                        ]);
                                    ?>
                                </div>

                                <div class="col-md-3 text-left"><b>Actividad</b>
                                    <?php
                                        echo Select2::widget([
                                            'value' => $actividad,
                                            'id' => 'lista_actividades',
                                            'name' => 'lista_actividades',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Actividad ...',
                                            ],
                                            'pluginOptions' => ['allowClear' => true],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    $('#fecha_inicio').val(array_actividades[this.value]);
                                                    $('#fecha_inicio').parent().kvDatepicker('setStartDate', array_actividades[this.value]);
                                                    $('#fecha_inicio').parent().kvDatepicker('setEndDate', array_actividades[this.value]);
                                                    $('#fecha_final').val(array_actividades[this.value]);

                                                    fecha = array_actividades[this.value];
                                                    $('#fecha_final').parent().kvDatepicker('setStartDate', fecha);

                                                    vec = array_actividades[this.value].split('-'); // Parsea y pasa a un vector

                                                    res = (parseInt(vec[0])+parseInt(anios_plan))+'-'+vec[1]+'-'+vec[2]; // carga el resultado
                                                    $('#fecha_final').parent().kvDatepicker('setEndDate', res);
                                                }",
                                               "select2:unselect" => "function() {
                                                    $('#fecha_inicio').val('');
                                                    $('#fecha_final').val('');
                                                }" 
                                            ]
                                        ]);
                                    ?>
                                </div>

                                <div class="col-md-5 text-left">
                                    <div class="col-md-6"><b>Rango fechas</b><br>
                                         <?php
                                         // $fecha_inicio = '2009-05-15';
                                            echo DatePicker::widget([
                                                'name' => 'fecha_inicio',
                                                'id' => 'fecha_inicio',
                                                'value' => $fecha_inicio,
                                                // 'pickerButton' => false,
                                                'removeButton' => false,
                                                // 'type' => DatePicker::TYPE_INPUT,
                                                'options' => ['placeholder' => 'Fecha inicio'],
                                                'language' => 'es',
                                                'readonly' => true,
                                                'pluginOptions' => [
                                                    'format' => 'yyyy-mm-dd',
                                                    'autoclose' => true,
                                                    'startDate' => $fecha_inicio,
                                                    'endDate' => $fecha_inicio,
                                                ],
                                                'pluginEvents' => [
                                                   "changeDate" => "function(e) {
                                                    }"
                                                ]
                                            ]);
                                        ?>
                                    </div> 

                                    <div class="col-md-6"><br>
                                        <?php
                                            $hoy = isset($fecha_inicio)?$fecha_inicio:date('Y-m-d');
                                            $nuevafecha = strtotime ('+'.Yii::$app->params['limite_anios_generar_planmanto'].' year' , strtotime($hoy)); //Se añade un año mas
                                            $nuevafecha = date ('Y-m-d',$nuevafecha);
                                            echo DatePicker::widget([
                                                'name' => 'fecha_final',
                                                'id' => 'fecha_final',
                                                'value' => $fecha_final,
                                                'pickerButton' => false,
                                                'options' => ['placeholder' => 'Fecha final'],
                                                'language' => 'es',
                                                'readonly' => true,
                                                'pluginOptions' => [
                                                    'format' => 'yyyy-mm-dd',
                                                    'autoclose' => true,
                                                    // 'todayHighlight' => true,
                                                    'autoWidget' => true,
                                                    'startDate' => $hoy,
                                                    'endDate' => $nuevafecha,
                                                ],
                                                'pluginEvents' => [
                                                   "changeDate" => "function(e) {
                                                    }"
                                                ]
                                            ]);
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 clearfix"><br/></div>
                            <div class="col-md-12 text-center">
                                <input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
                            </div>
                        </div>
                        <input type="hidden" id="generado" name="generado" value ="<?=isset($_POST['generado'])?$_POST['generado']:null?>">
                        <?php ActiveForm::end();?>
                    </div>

                    <div class="panel panel-default">
                        <div class="panel-heading">PLAN MANTENIMIENTO</h4></div>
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
                                                                'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;'],
                                                            ];
                                                        }
                                                        
                                                        $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                                            return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                        });
                                                    }
                                                }
                                            ActiveForm::end();

                                            $nombre_archivo = 'PLAN MANTENIMIENTO';
                                            echo GridView::widget([
                                                'dataProvider' => new ArrayDataProvider([
                                                    'allModels' => $items,
                                                    'sort' => [
                                                        // 'attributes' => $searchAttributes,
                                                    ],
                                                    'pagination' => [
                                                        'pageSize' => 1000,
                                                    ],
                                                ]),
                                                // 'filterModel' => $searchModel,
                                                'options' => ['style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                                                'columns' => array_merge(
                                                    $searchColumns, [
                                                      /*                                             [
                                                        'class' => 'yii\grid\ActionColumn',
                                                        'header' => '',
                                                        'headerOptions' => ['style' => 'color:#337ab7'],
                                                        'template' => $botones_accion,
                                                        'buttons' => [
                                                            'aprobacionTarea' => function ($url, $model, $key) {
                                                               if(trim($model['fec_real_ejec']) != '-'){
                                                                    return '';
                                                               }else{
                                                                    return 
                                                                    Html::button("<span class='glyphicon glyphicon-ok'></span>",
                                                                        [
                                                                        'id' => base64_encode(json_encode($model)),
                                                                        'class'=>'text-primary',
                                                                        'onclick' => "AprobarAll(this)",
                                                                        'title' => 'Aprobar actividad', 
                                                                        'style' => 'border:0; background:transparent',
                                                                    ]);
                                                               }
                                                            },
                                                        ],
                                                    ],*/
                                                    $CheckboxColumn 
                                                ]),
                                                'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                                // 'pjax' => true,
                                                'panel' => [
                                                    'beforeOptions' => ['class'=>'kv-panel-before'],
                                                    'footer' => true,
                                                    'heading' => false,
                                                ],
                                                'toolbar' =>  [
                                                    Html::button('<i class="glyphicon glyphicon-ok"></i> Generar plan', ['id' => 'generacion', 'type' => 'button', 'title' => 'Generar plan', 'class' => 'text-primary btn btn-danger', 'onclick' => 'AprobarAll()']),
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
                                        }else{
                                            ?>
                                            <div class="col-md-12 col-xs-12 text-center label-danger">
                                                <h3><b><em>Plan no encontrado</em></b></h3> 
                                            </div>
                                            <div class="col-md-12 col-xs-12 text-left label-danger">
                                                <b><em>Las posibles razones pueden ser:</em></b><br><br>
                                            </div>
                                            <div class="col-md-12 col-xs-12 text-left label-danger">
                                               <label class="label-danger">
                                                <span class="glyphicon glyphicon-arrow-right"></span>
                                                No ha digitado los parametros de busqueda.
                                                </label>
                                            </div>
                                            <div class="col-md-12 col-xs-12 text-left label-danger">
                                               <label class="label-danger">
                                                <span class="glyphicon glyphicon-arrow-right"></span>
                                                Existe un plan generado  muy antiguo que no se ha ejecutado.
                                                </label>
                                            </div>
                                            <div class="col-md-12 col-xs-12 text-left label-danger">
                                                <span class="glyphicon glyphicon-arrow-right"></span>
                                                <label class="label-danger">El valor del incremento estimado diario es muy bajo.</label>
                                            </div>
                                            <div class="col-md-12 col-xs-12 text-left label-danger">&nbsp;</div>
                                            <?php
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
    var anios_plan =  '<?=Yii::$app->params['limite_anios_generar_planmanto'];?>';
    var array_actividades = [];
    $(document).ready(function(){
        agregarItemsFiltro('<?=$vehiculo_consultado?>');

        $('#consultar').click(function () {
            var $btn = $(this).button('loading');
            var data = [];
             $('#generado').val('N');

            var validar = 'S';
            $(".filtros").find(':input').each(function() {
                if(!$(this).val())validar = 'N';
            });

            if(validar == 'N'){
                data['msg'] = 'Digite todos los datos del filtro';
                lanzaRespuesta('GENERAR PLAN DE MANTENIMIENTO', data);
                $btn.button('reset');
                return false;
            }
            $("#formulario").submit();
        });

        if('<?=isset($_POST["generado"])?$_POST["generado"]:"S"?>' == 'S'){
            $("#generacion").html('Plan Generado');
            $("#generacion").removeClass('btn-danger').addClass('btn-success');
        }
    });

    function agregarItemsFiltro(vehi){
        $('#lista_actividades').find('option').remove().end();
        $('#fecha_inicio').val('');
        $('#fecha_final').val('');
        if(vehi){
            $("#loading").removeClass("hide");
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fconsultaplanmantocreado'?>',
                type: 'post',
                dataType: "json",
                data: { 'id_activo': vehi},
                success: function (data) {
                    $("#loading").addClass("hide");
                    if(data.success == 1){
                        $("#lista_actividades").append(new Option('', ''));
                        $.each(data.msg,function (i1,v1) {
                            $("#lista_actividades").append(new Option(i1, i1));
                            array_actividades[i1] = v1;
                        });

                        //Si hace consulta con filtros llenos
                        if(data['msg']['<?=$actividad?>'] == '<?=$fecha_inicio?>'){
                            $('#lista_actividades').val('<?=$actividad?>');
                            $('#fecha_inicio').val('<?=$fecha_inicio?>');
                            $('#fecha_final').val('<?=$fecha_final?>');
                        }else{
                            $('#lista_actividades').val('').trigger('change');
                            $('#fecha_inicio').val('');
                            $('#fecha_final').val('');
                        }
                    }else{
                        data.msg = 'No existe informacion plan matenimiento';
                        lanzaRespuesta('CREACIÓN CRONOGRAMA DE MANTENIMIENTO', data);  
                        $('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>');
                    }
                }
            });            
        }
    }

    function AprobarAll(obj){
        if(obj){
            lista_aprobar = obj.id;
        }else{
            var data = [];
            var lista_aprobar = '';
            $("#sinAprobar table tbody input:checkbox:checked").each(function (index) {
                lista_aprobar+= $(this).attr('id').replace('chk_','')+'<||>';
            });

            if(lista_aprobar == ''){
                data['success'] = 0;
                data['msg'] = 'Debe elegir por lo menos una actividad';
                lanzaRespuesta('CREACIÓN CRONOGRAMA DE MANTENIMIENTO', data);
                return false;
            }
        }

        lanzaConfirmacion('CREACIÓN CRONOGRAMA DE MANTENIMIENTO', "¿Realmente desea crear orden(es) para esta(s) actividad(es)?", "Creacion('"+lista_aprobar+"')");
    }

    function Creacion(lista_aprobar){
        $("#loading").removeClass("hide");
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcreacionsolicitudtrabajo'?>',
            type: 'post',
            dataType: "json",
            data: {'fuente': 'plan_manto', 'id_activo':  $('#lista_vehiculos').val(), 'data': lista_aprobar},
            success: function (data) {
                if(data.success == 1){
                    $("#loading").addClass("hide");
                    lanzaRespuesta('CREACIÓN CRONOGRAMA DE MANTENIMIENTO', data);  
                    $('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="recargar()">Cerrar</button>');      
                }
            }
        });
    }

    function recargar(){
        $('#generado').val('S');
        $("#formulario").submit();
        // $("#loading").removeClass("hide");
        // location.reload();
    }
</script>