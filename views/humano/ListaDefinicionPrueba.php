<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use yii\data\ArrayDataProvider;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/


/* @var $this yii\web\View */
/* @var $searchModel app\models\InstrumentoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Listadefinicionpruebas-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

Yii::$app->params['id_elemento']=$id_elemento;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '{view} ';
if(isset($permisos[3]))
    $botones_accion.='{update} ';

if(isset($permisos[4]))
    $botones_accion.='{delete}';

?>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    table tbody tr table tbody th, table tbody td, table thead a{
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
                <div class="panel-body" style="overflow-x:auto;"> 
                    <!-- LISTA DEFINICIÓN DE PRUEBAS-->
                    <p>

                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Definición de prueba', ['creardefinicionprueba','id_elemento' => $id_elemento], ['class' => 'btn btn-default']);
                            }
                        ?>
                        <?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['definicionprueba','id_elemento' => $id_elemento], ['class' => 'btn btn-default']) ?>
                    </p>

                    <div class="text-right col-md-12">
                             <?= Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'title' => 'Exportar todo', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()', 'data' => 'clasificacion']) ?>
        
                    </div>

                    <?php
                        $campos_no_mostrar = array('id_campo','seccion','id_campo','pregunta','peso_campo','tipo_campo','imagen','opción','opcion_correcta','cargo','id_definicion_prueba','id_seccion');
                        $searchAttributes = [];
                        $searchModel = [];
                        $searchColumns = [];

                        ActiveForm::begin([]);
                            if(isset($items[0])){
                                foreach ($items[0] as $key => $value) {
                                    $searchAttributes[]=$key;
                                }
                                foreach ($searchAttributes as $searchAttribute) {
                                    $filterName = $searchAttribute;
                                    $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                                    $searchModel[$searchAttribute] = $filterValue;

                                    $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';

                                    if(!in_array($searchAttribute, $campos_no_mostrar)){
                                        $searchColumns[] = [
                                            'attribute' => $searchAttribute,
                                            'filter' => $filer,
                                            'value' => $searchAttribute,
                                            'headerOptions' => ['style' => 'width: 32%; white-space: normal;'],
                                        ];
                                    }
                                    
                                    $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
                                        return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                    });
                                }
                            }
                        ActiveForm::end();

                        $nombre_archivo = date('Y-m-d').'-LISTA DEFINICION PRUEBAS';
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
                            'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],

							'filterUrl' => ['listadefinicionprueba', 'params' => [
									'id_elemento' => Yii::$app->params['id_elemento'],
								]
							],

                            'columns' => array_merge(
                                $searchColumns, [
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'header' => '',
                                    'headerOptions' => ['style' => 'color:#337ab7; width:7%'],
                                    'contentOptions'=>[ 'style'=>'width: 10px;font-size:14px !important;'], 
                                    'template' => $botones_accion,
                                    'buttons' => [
                                        'view' => function ($url, $model, $key) {
                                            return 
                                            Html::a('<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>', 
                                                ['verdefinicionprueba'], 
                                                [
                                                    'title' => 'Vista definición prueba',
                                                    'data-method' => 'POST',
                                                    'data-params' => ['id' => $model['id_definicion_prueba'],'id_elemento' => Yii::$app->params['id_elemento']],
                                                    'data-pjax' => '0',
                                                ],
                                                // ['target'=>'_blank'],
                                                ['class' => 'btn btn-default']);
                                        },
                                        'update' => function ($url, $model, $key) {
                                            return 
                                            Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>', 
                                                ['editardefinicionprueba'], 
                                                [
                                                    'title' => 'Edición definición prueba',
                                                    'data-method' => 'POST',
                                                    'data-params' => ['id' => $model['id_definicion_prueba'],'id_elemento' => Yii::$app->params['id_elemento']],
                                                    'data-pjax' => '0',
                                                ],
                                                // ['target'=>'_blank'],
                                                ['class' => 'btn btn-default']);
                                        },
                                    ],
                                ],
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
                            'condensed' => true,
                            'bordered' => true,
                            'striped' => true,
                            'responsive'=>true,
                            // 'floatHeader'=>true,
                            'persistResize' => false,
                            'responsiveWrap' => false,
                        ]);
                    ?>
                </div>
            </div>
        </div>
    </div>

</div>
<script type="text/javascript">
function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="definicionpruebas" />' +
      '<input type="text" name="datos" value="'+ '<?=base64_encode(json_encode($datos, JSON_FORCE_OBJECT))?>' +'" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>

