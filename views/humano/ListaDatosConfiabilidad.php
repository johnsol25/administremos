<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\widgets\FileInput;
use kartik\widgets\DatePicker;
use kartik\editable\Editable; //https://github.com/kartik-v/yii2-editable


/* @var $this yii\web\View */
/* @var $searchModel app\models\InstrumentoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ListaDatosconfiabilidad-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;


Yii::$app->params['clasificacion']=$array_clasificacion_confiabilidad;
Yii::$app->params['empleados']=$array_empleados;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();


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
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="overflow-x:auto;">
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

                    <p>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Novedad', ['creardatosconfiabilidad'], ['class' => 'btn btn-default']);
                            }
                        ?>
                        <?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['basedatosconfiabilidad'], ['class' => 'btn btn-default']) ?>
                    </p>

                    <div class="text-right col-md-12">
                             <?= Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'title' => 'Exportar todo', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()', 'data' => 'clasificacion']) ?>

                             <button type="button" id="masiva" class="text-primary btn btn-xs btn-info" title="CARGAR DESDE ARCHIVO EXCEL" onclick="$('#form_masivo').modal('show')"><i class="glyphicon glyphicon-dashboard"></i> Cargue masivo</button>
        
                    </div>

                    <div class="col-md-12">

                         
                        <?= 
                        GridView::widget([                            

                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'columns' => [
                                // 'codigo',
                                [
                                    'attribute' => 'fecha_inicio',
                                    'label' => "Fecha Inicio Novedad",
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'filterType'=>GridView::FILTER_DATE,
                                    'filterWidgetOptions' => [
                                        'type' => DatePicker::TYPE_INPUT,
                                        'language' => 'es',
                                        'pluginOptions'=>[
                                            'format' => 'yyyy-mm-dd',
                                            'autoWidget' => true,
                                            'autoclose' => true,
                                        ],
                                    ],
                                ],

                                [
                                    'attribute' => 'fecha_fin',
                                    'label' => "Fecha Fin Novedad",
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'filterType'=>GridView::FILTER_DATE,
                                    'filterWidgetOptions' => [
                                        'type' => DatePicker::TYPE_INPUT,
                                        'language' => 'es',
                                        'pluginOptions'=>[
                                            'format' => 'yyyy-mm-dd',
                                            'autoWidget' => true,
                                            'autoclose' => true,
                                        ],
                                    ],
                                ],

                                [
                                    'attribute'=>'empleado_id',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:25%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar Empleado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['empleados'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['empleados'][$model['empleado_id']];


                                    }
                                ],
                                 
                                [
                                    'attribute'=>'clas_conf_rrhh_id',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:25%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar clasificacion...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['clasificacion'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['clasificacion'][$model['clas_conf_rrhh_id']];

                                    }
                                ],
                                [
                                    'attribute' => 'valor_desincentivo',
                                    'headerOptions' => ['style' => 'width:13%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return number_format($model['valor_desincentivo'], 2,',','.')."%";
                                    }
                                ],
                                [
                                    'attribute' => 'valor_descontado',
                                    'headerOptions' => ['style' => 'width:13%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return "$".number_format($model['valor_descontado'], 2,',','.');
                                    }
                                ],
                                [
                            'class' => 'yii\grid\ActionColumn',
                            // 'header' => 'Acción',
                            'headerOptions' => ['style' => 'color:#337ab7'],
                            'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
                            'template' => '{vista}',
                            'buttons' => [
                                'vista' => function ($url, $model, $key) {
                                    return 
                                    Html::a('<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>', 
                                        ['verdatosconfiabilidad'], 
                                        [
                                            'title' => 'Vista Datos confiabilidad',
                                            'data-method' => 'POST',
                                            'data-params' => ['id' => $model['id_novedad']],
                                            'data-pjax' => '0',
                                        ],
                                        // ['target'=>'_blank'],
                                        ['class' => 'btn btn-default']);
                                },
                            ], 
                        ],
                        [
                            'class' => 'yii\grid\ActionColumn',
                            // 'header' => 'Acción',
                            'headerOptions' => ['style' => 'color:#337ab7'],
                            'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
                            'template' => '{edicion}',
                            'buttons' => [
                                'edicion' => function ($url, $model, $key) {
                                    return 
                                    Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>', 
                                        ['editardatosconfiabilidad'], 
                                        [
                                            'title' => 'Edición Novedades',
                                            'data-method' => 'POST',
                                            'data-params' => ['id' => $model['id_novedad']],
                                            'data-pjax' => '0',
                                        ],
                                        // ['target'=>'_blank'],
                                        ['class' => 'btn btn-default']);
                                },
                            ], 
                        ]
                            ],
                        ]); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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

    $form = ActiveForm::begin([
        'options'=>['enctype'=>'multipart/form-data'] // important
    ]);
        Modal::begin([
            'header'=>'<h4>CARGA MASIVA</h4>',
            'footer'=>'
                <button type="button" class="btn btn-default" data-dismiss="modal" onclick="Cerrar()">Cerrar</button>
                <button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Realizar Carga</button>
                ',
            'id'=> 'form_masivo',
            'size'=> 'modal-md',
            'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
        ]);
            ?>
                <p class = "text-right">
                    <a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_novedad_empleados.xlsx">
                        <span class="glyphicon glyphicon-floppy-save"></span> Plantilla excel
                    </a>
                </p>
                <p>
                    <label>cargar archivo</label>  <span class="glyphicon glyphicon-asterisk text-danger"></span>
                    <center>
                    <?php
                        echo FileInput::widget([
                            'name' => 'file',
                            'id' => 'file',
                            'options'=>[
                                'enctype' => 'multipart/form-data',
                                'multiple'=>false,
                                'accept' => 'doc/*', 'file/*',
                                'enableLabel' => TRUE,
                            ],
                            'language' => 'es',
                            'pluginOptions' => [
                                'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                'previewClass' => "bg-warning",
                                'showPreview' => false,
                                'showCaption' => true,
                                'showRemove' => false,
                                'showUpload' => false,
                                'browseClass' => 'btn btn-primary btn-block',
                                'browseLabel' =>  'Examinar',
                                'initialPreviewAsData'=> true,      
                                'allowedFileExtensions' => ['xlsx','xls'],
                            ]
                        ]);

        
                    ?>
                    </center>
                    <label class="nota">Solo se permite archivos EXCEL y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                </p>
                <p>
                    <div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>

                </p>
            <?php
        Modal::end();
    ActiveForm::end();

?>


<script type="text/javascript">
var title_msj  = 'ASOCIACIÓN ESTADOS';
    $(document).ready(function() {
        if(<?=count($respuesta_transaccion ?? [])?> > 0){
            var data = []; 
            var mensaje;
            data['success'] = '<?=$respuesta_transaccion['success']?>';
            mensaje = '<?=$respuesta_transaccion['msg']?>'+'<?=$respuesta_transaccion['relaciones']?>';
            data['msg'] = mensaje;

            console.log(mensaje);
            $('#file').val(null).trigger('change');

            $('#loading').addClass('hide');
            lanzaRespuesta(title_msj, data, false);
            // Se recarga de esta forma para resetear el archivo cargado anteriormente.
            $("#BtnCerrar").attr("onclick", "recargarPagina()");
            return false; 
        }
    });
function recargarPagina(){
        window.location.href=window.location.href;
    }
function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="Novedad"/>' +
      '<input type="text" name="datos" value="'+ '<?=base64_encode(json_encode($datos, JSON_FORCE_OBJECT))?>' +'" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>

