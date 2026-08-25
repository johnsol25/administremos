<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;
use kartik\widgets\FileInput;


/* @var $this yii\web\View */
/* @var $searchModel app\models\IndicadorDesempenoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista listaKmDesempeno-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;
// echo "<pre>";print_r($datos);die;
// echo "<pre>";print_r($dataProvider);die;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

Yii::$app->params['var_control'] = $array_var_control;
Yii::$app->params['empleados'] = $array_empleados;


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
    th {
        text-align: center;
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

                    <div class="text-right col-md-12">
						<?php
							echo Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', 
							[
								'type' => 'button', 
								'title' => '', 
								'class' => 'text-primary btn btn-default', 
								'data-placement' => "bottom",
								'data-toggle' => "tooltip",
								'data-html' => "true",
								'data-original-title' => "<label>Exportar todo</label>",
								'onclick' => 'descargaExcel()', 
								'data' => 'clasificacion'
							]);
							
                            if(isset($permisos[2])){
                            ?>
								<button type="button" id="masiva" class="text-primary btn btn-xs btn-info" data-placement="bottom" data-toggle="tooltip" data-html="true" data-original-title="<label>Cargar registros desde archivo excel</label>" title="" onclick="$('#form_masivo').modal('show')">
									<i class="glyphicon glyphicon-dashboard"></i> Cargue masivo
								</button>
							<?php
                            }
                        ?>

                        <button type="button" id="eliminar" class="text-secondary btn btn-xs btn-danger"  data-placement="bottom" data-toggle="tooltip" data-html="true" data-original-title="<label>Eliminar archivos excel cargados</label>" title="" onclick="$('#form_eliminar').modal('show')">
							<i class="glyphicon glyphicon-trash"></i> Eliminar registros
						</button>
                    </div>

                    <div class="col-md-12">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'columns' => [
                                [
                                    'attribute'=>'id_empleado',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:30%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar empleado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=>Yii::$app->params['empleados'],
                                    'value' => function ($model) {
                                      // echo "<pre>";print_r($model);
                                        return Yii::$app->params['empleados'][$model['id_empleado']];
                                    }
                                ],
                                [
                                    'attribute'=>'id_variable_control',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:15%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar variable de control...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=>Yii::$app->params['var_control'],
                                    'value' => function ($model) {
                                     //  echo "<pre>";print_r($model);
                                        return Yii::$app->params['var_control'][$model['id_variable_control']];
                                    }
                                ],
                                [
                                    'attribute' => 'fecha_programacion',
                                    'label' => "FECHA INICIO PROGRAMACIÓN",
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
                                    'attribute' => 'fecha_fin_programacion',
                                    'label' => "FECHA FIN PROGRAMACIÓN",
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
                                    'attribute' => 'valor_var_programacion',
                                    'hAlign' => 'center',
                                    'vAlign'=>'middle',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7; '],
                                    'value' => function ($model) {
                                        return round($model['valor_var_programacion']);
                                    },
                                ],
                                [
                                    'attribute' => 'fecha_ejecucion',
                                    'label' => "Fecha  INICIO Ejecucion",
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
                                    'attribute' => 'fecha_fin_ejecucion',
                                    'label' => "FECHA FIN EJECUCIÓN",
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
                                    'attribute' => 'valor_var_ejecucion',
                                    'hAlign' => 'center',
                                    'vAlign'=>'middle',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7; '],
                                    'value' => function ($model) {
                                        return round($model['valor_var_ejecucion']);
                                    },
                                ],
                                [
                                    'attribute'=>'activate',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:13%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['estado_registro'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['estado_registro'][$model['activate']];
                                    }
                                ],
                                [
                            'class' => 'yii\grid\ActionColumn',
                            // 'header' => 'Acción',
                            'headerOptions' => ['style' => 'width: 2px !important; color:#337ab7'],
                            'contentOptions'=>[ 'style'=>'align=center width: 2px !important;font-size:14px !important;'],
                            'template' => '{vista}',
                            'buttons' => [
                                'vista' => function ($url, $model, $key) {
                                    return 
                                    Html::a('<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>', 
                                        ['verkmdesempeno'], 
                                        [
                                            'title' => 'Ver detalle',
                                            'data-method' => 'POST',
                                            'data-params' => ['id' => $model['id_indicador_desempeno']],
                                            'data-pjax' => '0',
                                        ],
                                        // ['target'=>'_blank'],
                                        ['class' => 'btn btn-default']);
                                },
                            ], 
                        ],
                        // [
                        //     'class' => 'yii\grid\ActionColumn',
                        //     // 'header' => 'Acción',
                        //     'headerOptions' => ['style' => 'color:#337ab7'],
                        //     'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
                        //     'template' => '{edicion}',
                        //     'buttons' => [
                        //         'edicion' => function ($url, $model, $key) {
                        //             return 
                        //             Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>', 
                        //                 ['editarkmdesempeno'], 
                        //                 [
                        //                     'title' => 'Edición kilometrajes',
                        //                     'data-method' => 'POST',
                        //                     'data-params' => ['id' => $model['id_indicador_desempeno']],
                        //                     'data-pjax' => '0',
                        //                 ],
                        //                 // ['target'=>'_blank'],
                        //                 ['class' => 'btn btn-default']);
                        //         },
                        //     ], 
                        // ]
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
                <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
                <button type="submit" id="carga" onclick="AgregarMasivo(this)" class="btn btn-primary">Realizar Carga</button>
                ',
            'id'=> 'form_masivo',
            'size'=> 'modal-md',
            'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
        ]);
            ?>
                <p class = "text-right">
                    <a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_programacion_ejecucion_desempeno.xlsx">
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

        Modal::begin([
            'header'=>'<h4><label>ELIMINACIÓN</label></h4>',
            'footer'=>'
                <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
                <button type="button" class="btn btn-danger" id="elimina_archivo" onclick="Eliminar(this)">ELIMINAR</button>
                ',
            'id'=> 'form_eliminar',
            'size'=> 'modal-xs',
            'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
        ]);
            $i=0;
            if($archivos_cargados){
                ?>
                    <p>
                        <label>Archivos cargados.</label>
                    </p>
                    <center>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th colspan="1">FECHA CARGUE DEL ARCHIVO</th>
                                    <th colspan="1">FECHA INICIAL</th>
                                    <th colspan="1">FECHA FINAL</th>
                                    <th colspan="1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($archivos_cargados as $fecha_creacion => $value) {
                                    $i++;
                                    ?>
                                    <tr>
                                        <td align="center"><?=$fecha_creacion?></td>
                                    <?php
                                    foreach ($value as $fechas => $value1) {
                                        if($fechas=='fecha_inicial'){ 
                                            ?><td align="center"><?=$value1?></td><?php
                                        }
                                        if($fechas=='fecha_final'){ 
                                            ?><td align="center"><?=$value1?></td><?php
                                        }
                                    }
                                    if($i==count($archivos_cargados)){
                                        ?><td align="center"><input type="checkbox" id="archivo" value=<?=$fecha_creacion?>></td><?php
                                    }
                                    ?>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </center>   
                <?php                 
            }else{
                ?>
                    <label class="alert alert-warning" style="padding: 5px;">
                        <small>No se han cargado archivos anteriormente.</small>
                    </label>
                <?php
            }
        Modal::end();
    ActiveForm::end();

?>
<script type="text/javascript">
    var titulo_msj = '<label>KILOMETRAJE DE DESEMPEÑO</label>';    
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

        if(!($('#archivo').prop("checked"))){
            $('#elimina_archivo').addClass('hide');
        }

        $('#archivo').click(function() {
            if($('#archivo').prop("checked")){ $('#elimina_archivo').removeClass('hide'); console.log($('#archivo').val()) }
            else{ $('#elimina_archivo').addClass('hide');}
        })
    });

    function Eliminar(){
        var data = [];
        $('#loading').removeClass('hide');
        if($("#archivo").val()){
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Feliminarkmdesempeno'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'fecha_archivo': $("#archivo").val()},
                success: function (resp) {
                $('#form_eliminar'). modal('hide');
                    if(resp == 1){
                        data['success'] = 1;
                        data['msg'] = '<label>Los registros cargados el '+$("#archivo").val()+' fueron eliminados satisfactoriamente.</label>';
                        $('#elimina_archivo').button('reset');
                        $('#loading').addClass('hide');
                        lanzaRespuesta('<label>ELIMINACIÓN ARCHIVO</label>', data);
                        $("#BtnCerrar").attr("onclick", "recargarPagina()");

                    }
                }
            });
        }
    }
    
    function recargarPagina(){
        window.location.href=window.location.href;
    }
    function descargaExcel(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="kmdesempeno" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

    function AgregarMasivo(btn){
        var $btn = $(btn).button('loading');
        $('#errormasivo').addClass('hide');

        if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información de las partes.</label>');
            $('#errormasivo').removeClass('hide');
            $btn.button('reset');
            event.preventDefault();
        }
    }
</script>
