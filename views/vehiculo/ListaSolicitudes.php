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
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ListaSolicitudes-vehiculo");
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
                                    'id'=>"chk_$model[id_solicitud_trabajo]", 
									'data-toggle'=>'tooltip',
									'data-placement'=>'bottom',
									'data-html'=>'true',
                                    'title' => '<label>Marcar tarea</label>', 
                                    'onclick'=>"" 
                                ];
                            },
                        ];

    $content =  ['content' => 
                    Html::button('<i class="glyphicon glyphicon-ok"></i> Aprobar marcadas', ['type' => 'button','data-toggle'=>'tooltip','data-placement'=>'bottom','data-html'=>'true','title' => '<label>Aprobar tareas seleccionadas</label>', 'class' => 'text-primary btn btn-primary', 'onclick' => 'AprobarAll()'])
                ];
}
Yii::$app->params['permisos'] = $permisos;

$acceso_valido_planeacion = $objetos->ValidarAccesoDirecto('planeacion');
$acceso_valido_cierre = $objetos->ValidarAccesoDirecto('cierre');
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
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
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
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body"> 
                    <!-- LISTA SOLICITUDES POR APROBAR DE TRABAJO -->
                    <div class="panel panel-default">
                        <!-- <div class="panel-heading">LISTA SOLICITUDES POR APROBAR</h4></div> -->
                        <div class="panel-body">
                            <div class="panel panel-default">
                                <div id = "sinAprobar" class="panel-body">
                                <?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda Solicitud', ['formato'], ['class' => 'btn btn-default']) ?>

								<?php if($acceso_valido_planeacion == 'S'){
									echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Planeacion OT', ['planeacion'], ['class' => 'btn btn-default']);
								}?>

								<?php if($acceso_valido_cierre == 'S'){
									echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Cierre OT', ['cierre'], ['class' => 'btn btn-default']);
								}?>

								<?php if(Yii::$app->request->get('lista_vehiculos')){
									echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Volver a transacciones', ['controlactivos/formulariollantas'], 
									[
										'class' => 'btn btn-sm btn-default',
										'data'=> [
											'method' => 'post',
											'params' => [
												'lista_bodegas'=> base64_decode(Yii::$app->request->get('lista_bodegas')), 
												'lista_vehiculos' => base64_decode(Yii::$app->request->get('lista_vehiculos')),
											],
										],
									]);
								}?>

								<br/>
                                    <?php
                                        $campos_no_mostrar = array();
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
                                                    if($searchAttribute == 'fecha_creacion' || $searchAttribute == 'fecha_entrega'){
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
                                                            'headerOptions' => ['style' => 'white-space: normal;'],
                                                        ];
                                                    }
                                                    
                                                    $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                                        return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                    });
                                                }
                                            }
                                        ActiveForm::end();

                                        $nombre_archivo = date('Y-m-d').'-LISTA SOLICTUDES POR APROBAR';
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
                                                [
                                                    'class' => 'yii\grid\ActionColumn',
                                                    'header' => '<span style="color:#fff">_______</span>',
                                                    'headerOptions' => ['style' => 'color:#337ab7'],
													'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                                    'template' => $botones_accion,
                                                    'buttons' => [
                                                        'solicitudTrabajo' => function ($url, $model, $key) {
                                                            $model['permisos'] = Yii::$app->params['permisos'];
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                                                [
                                                                'value'=> Url::to(['vehiculo/solicitudtrabajo', 'model' => base64_encode(json_encode($model)),]),
                                                                'id' => $model['id_solicitud_trabajo'],
                                                                'class'=>'text-black',
                                                                'onclick' => "f(".$model['id_solicitud_trabajo'].")",
                                                                'data-toggle'=>'tooltip',
                                                                'data-placement'=>'bottom',
                                                                'data-html'=>'true',
                                                                'title' => '<label>Ver solicitud</label>',
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },

                                                        'aprobacionTarea' => function ($url, $model, $key) {
                                                            return 
                                                            Html::button("<span class='glyphicon glyphicon-ok'></span>",
                                                                [
                                                                'id' => $model['id_solicitud_trabajo'],
                                                                'class'=>'text-primary',
                                                                'onclick' => "AprobarAll(this)",
                                                                'data-toggle'=>'tooltip',
                                                                'data-placement'=>'bottom',
                                                                'data-html'=>'true',
                                                                'title' => '<label>Aprobar tarea</label>', 
                                                                'style' => 'border:0; background:transparent',
                                                            ]);
                                                        },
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
                </div>
            </div>
        </div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
var title_msj = '<label>APROBACIÓN SOLICITUDES</label>';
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
		lista_aprobar = lista_aprobar.replace(/;$/, '');

        if(lista_aprobar == ''){
            data['success'] = 0;
            data['msg'] = '<label>Debe elegir por lo menos una Solicitud</label>';
            lanzaRespuesta(title_msj, data);
            return false;
        }
    }

    lanzaConfirmacion(title_msj, "<label>¿Realmente desea aprobar esta(s) solicitud(es)?</label>", "Aprobacion('"+lista_aprobar+"')");
}

function Aprobacion(lista_aprobar){
    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Faprobacionsolicitudes'?>',
        type: 'post',
        dataType: "json",
        data: {'id_solicitud_trabajo': lista_aprobar},
        success: function (data) {
            if(data.success == 1){
                $('#formato').modal('hide');
                lanzaRespuesta(title_msj, data);
					$('#myModal .modal-footer').html('');
					if('<?=$acceso_valido_planeacion?>' == 'S'){
						$('#myModal .modal-footer').append('<a class="btn btn-primary" href="<?php echo Yii::$app->request->baseUrl?>/index.php?r=vehiculo/listadordenestrabajo&id_orden_trabajo='+lista_aprobar+'"> Planeación OT</a>');
					}

					if('<?=$acceso_valido_cierre?>' == 'S'){
						$('#myModal .modal-footer').append('<a class="btn btn-primary" href="<?php echo Yii::$app->request->baseUrl?>/index.php?r=vehiculo/listadordenestrabajocierre&id_orden_trabajo='+lista_aprobar+'"> Cierre OT</a>');
					}

					$('#myModal .modal-footer').append('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');
            }else{
                $('#formato').modal('hide');
                lanzaRespuesta(title_msj, data, false);
			}
        }
    });
}
</script>