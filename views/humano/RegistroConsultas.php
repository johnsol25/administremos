<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\ActiveForm;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\file\FileInput;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\widgets\DatePicker;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use miloschuman\highcharts\Highcharts;
use yii\web\JsExpression;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ReporteConsultas-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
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
                    <div class="col-md-12">
                        <ul class="nav nav-tabs" id="myTabs" role="tablist">
                            <li role="presentation" class="active"><a href="#home" id="home-tab" role="tab" data-toggle="tab" aria-controls="home" aria-expanded="true">Listado</a></li> 
                            <?php if(isset($permisos[2])){?>
							<li role="presentation" class=""><a href="#profile" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile" aria-expanded="false">Registro</a></li>
							<?php } ?>
						</ul>
                        <div class="tab-content" id="myTabContent"> 
                            <div class="tab-pane fade active in" role="tabpanel" id="home" aria-labelledby="home-tab"> 
                               <div class="col-md-12 clearfix"><br/><br/></div>
                               <?php 
                                    Yii::$app->params['conductores'] = $conductores;         
                                ?>
                                <!-- TABLA DATOS -->
                                <div class="col-md-12" style="overflow-x:auto;">
                                    <?= GridView::widget([
                                        'dataProvider' => $dataProvider,
                                        'filterModel' => $searchModel,
                                        'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                        'columns' => [
                                            'nro_consulta',
                                            [
                                                'attribute' => 'id_empleado',
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    $array = Yii::$app->params['conductores'];
                                                    return $array[$model->id_empleado];
                                                }
                                            ],
                                            [
                                                'attribute' => 'fecha_creacion',
                                                'headerOptions' => ['style' => 'white-space: normal;'], 
                                                'vAlign'=>'middle',
                                                'hAlign' => 'center',
                                                'filterType'=>GridView::FILTER_DATE,
                                                'filterWidgetOptions' => [
                                                    'type' => DatePicker::TYPE_INPUT,
                                                    'language' => 'es',
                                                    'pluginOptions'=>[
                                                        'format' => 'yyyy-mm-dd',
                                                        // 'autoWidget' => true,
                                                        'autoclose' => true,
                                                    ],
                                                ],
                                            ],
                                            [
                                                'class' => 'yii\grid\ActionColumn',
                                                // 'header' => 'Acción',
                                                'headerOptions' => ['style' => 'color:#337ab7'],
                                                'template' => '{reporte}',
                                                'buttons' => [
                                                    'reporte' => function ($url, $model, $key) {
                                                        return 
                                                        Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span>', 
                                                            ['pdfreporte'], 
                                                            [
                                                                'title' => 'Descargar registro consulta',
                                                                'data-method' => 'POST',
                                                                'data-params' => ['id_registro_consulta' => $model->id_registro_consulta],
                                                                'data-pjax' => '0',
                                                            ],
                                                            ['class' => 'btn btn-default']);
                                                    },
                                                ],
                                            ]
                                        ],
                                    ]); ?>
                                </div>
                            </div>
                            <?php if(isset($permisos[2])){?>
                            <div class="tab-pane fade" role="tabpanel" id="profile" aria-labelledby="profile-tab">
                                <?php $form = ActiveForm::begin(['id' => 'RegistroConsulta', 'method' => 'post']);?>
                                    <div class="col-md-12 clearfix"><br/></div>
                                    <div class="col-md-5">
                                        <?= $form->field($model, 'id_empleado')->widget(Select2::classname(), [
                                                'name' => 'id_empleado',
                                                'data' => $conductores,
                                                'language' => 'es',
                                                'options' => ['placeholder' => 'Seleccione empleado ...', ],
                                                'pluginOptions' => ['allowClear' => true],
                                                'pluginEvents' => [
                                                   "select2:select" => "function() {
                                                        
                                                    }",
                                                   "select2:unselect" => "function() {
                                                        
                                                    }" 
                                                ]
                                            ]);
                                        ?>
                                    </div>
                                    <div class="col-md-7 text-right">
                                    <br><a href="<?=Yii::$app->params['url_simit']?>" class = "text-primary btn btn-info" target="_blank"><i class="glyphicon glyphicon-eye-open"></i> Consultar SIMIT</a>
                                    <a href="<?=Yii::$app->params['url_sdm']?>" class = "text-primary btn btn-info" target="_blank" title = "Secretaria De Movilidad"><i class="glyphicon glyphicon-eye-open"></i> Consultar SDM</a>
                                    </div>
                                    <div class="col-md-12"><label>Evidencias</label><br>
                                        <?php
                                            echo FileInput::widget([
                                                'name' => 'Evidencias',
                                                'options'=>[
                                                    'enctype' => 'multipart/form-data',
                                                    'multiple'=>true,
                                                ],
                                                'language' => 'es',
                                                'pluginOptions' => [
                                                    'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                                    'previewClass' => "bg-warning",
                                                    'overwriteInitial'=>true,
                                                    'maxFileCount' => 2,
                                                    // 'minFileCount' => 0,
                                                    // 'validateInitialCount' => true,
                                                    // 'required' => true,
                                                    // 'showCaption' => false,
                                                    'uploadUrl' => Url::to(['/humano/guardadoarchivosconsulta']),
                                                    'showUpload' => false,
                                                    'showRemove' => false,
                                                    // 'showDelete' => false,
                                                    'browseClass' => 'btn btn-primary btn-block',
                                                    'initialPreviewAsData'=> true,
                                                    'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                    'purifyHtml' => true,
                                                    'uploadExtraData' => [
                                                        'nombre_modulo' => 'registro_consulta',
                                                    ],
                                                ],
                                                'pluginEvents'=>[
                                                   "fileloaded" => "function(event, file, previewId, index, reader) {
                                                        $('#Guardar').removeAttr('disabled');
                                                    }",
                                                   "fileerror"=>"function(event, data, msg) {
                                                        $('#Guardar').attr('disabled','disabled');
                                                    }",
                                                ],
                                            ]);
                                        ?>
                                    </div>
                                    <div class="col-md-12 clearfix"><hr/></div>
                                    <div class="col-md-12 text-right"><?= Html::Button('Guardar registro', ['id' => 'Guardar', 'name' => 'Guardar', 'class' => 'btn btn-primary']) ?>
                                    </div>
                                    <input type="hidden" name="archivos" id="archivos">
                                <?php ActiveForm::end();?>
                            </div>
                            <?php } ?>
                        </div>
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
?>
<script type="text/javascript">

$(function() {
    var data = [];

    $("#Guardar").click(function() {
        var data = [];
        var $btn = $(this).button('loading');

        if($('.kv-preview-thumb').length==0){
            data['msg'] = 'Debe agregar evidencias de la consulta';
            lanzaRespuesta('REGISTRO CONSULTAS COMPARENDOS', data);
            event.preventDefault();
            $btn.button('reset');
            return false;
        }

        msg = validarFileInput();
        if(msg !=''){
            data['msg'] = msg;
            lanzaRespuesta('REGISTRO CONSULTAS COMPARENDOS', data);
            event.preventDefault();
            $btn.button('reset');
            return false;
        }

        array_archivos = [];                              
        $(".file-caption-info").each(function(){
            array_archivos[array_archivos.length] = $(this).html();
        });

        $('#archivos').val(array_archivos);

        // event.preventDefault();
        $btn.button('reset');
        $("#RegistroConsulta").submit();
    });
});

</script>