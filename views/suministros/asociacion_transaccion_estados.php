<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\grid\GridView;


/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-tipo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($array_estado_transaccion_parte);die;
Yii::$app->params['tipos_transaccion'] = $array_tipo_transaccion;
Yii::$app->params['asociaciones_tipos'] = $array_asociaciones_tipo;

Yii::$app->params['estado_documento'] = $array_estado_documento;
Yii::$app->params['asociaciones_estado_transaccion_parte'] = $array_asociaciones_estado_transaccion_parte;

$CheckboxColumnTipo = [
                    'class' => '\kartik\grid\CheckboxColumn',
                    'visible' => isset($permisos[3])?true:false, // Ocultar columna
                    'checkboxOptions'=>function ($model, $key, $index){
                        return [];
                    },
                ];

$CheckboxColumnEstado = [
                    'class' => '\kartik\grid\CheckboxColumn',
                    'visible' => isset($permisos[3])?true:false, // Ocultar columna
                    'checkboxOptions'=>function ($model, $key, $index){
                        return [];
                    },
                ];

$content = '';
$botones_estado = '{view}';
if(isset($permisos[3])){
	$botones_estado.= '{edit}';

    $CheckboxColumnTipo = [
                        'class' => '\kartik\grid\CheckboxColumn',
                        'options' => ['class'=> '' , 'style' =>''],
                        'checkboxOptions'=>function ($model, $key, $index){
                            if(
                             isset(Yii::$app->params['asociaciones_tipos'][$model['id_tipo_transaccion']]['usos']) &&
                             Yii::$app->params['asociaciones_tipos'][$model['id_tipo_transaccion']]['usos'] > 0
                            ){
                             if(Yii::$app->params['tipos_transaccion'][$model['id_tipo_transaccion']]['usos'] > 0){
                                 return [
                                     'disabled' => 'disabled',
                                     'class' => 'hide',
                                 ];
                             }else{
                                 return [
                                     'disabled' => 'disabled',
                                     'class' => 'hide',
                                 ];
                             }
                            }else{
								return [
									'id'=>"chk_".$model['id_tipo_transaccion'],
									'data-label'=> $model['nombre'],
									'onclick' => 'FmarcarTipo(this)',
									'data-toggle'=>'tooltip',
									'data-placement'=>'left',
									'data-html'=>'true',
									'title' => '<label>MARCAR TIPO TRANSACCIÓN</label>',
								];
                            }
                        },
                    ];

    $CheckboxColumnEstado = [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
								if(
									isset(Yii::$app->params['asociaciones_estado_transaccion_parte'][$model['id_estado_documento_transaccion_parte']]['usos']) &&
									Yii::$app->params['asociaciones_estado_transaccion_parte'][$model['id_estado_documento_transaccion_parte']]['usos'] > 0
								){
									return [
										'id'=>"chk_".$model['id_estado_documento_transaccion_parte'],
										'data-label'=> $model['nombre'],
										'onclick' => 'FmarcarEstado(this)',
										'data-toggle'=>'tooltip',
										'data-placement'=>'left',
										'data-html'=>'true',
										'title' => '<label>MARCAR ESTADO TRANSACCION PARTE</label>',
									];
								}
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
    textarea {
       resize: none;
    }
    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    input {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    select option, #selecciones li {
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
                <div class="panel-body">
                    <div class="col-md-12">
                        <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
                            <label><h5><b>lista tipos transacción</b></h5></label>
                            <?php
                                \yii\widgets\Pjax::begin(['id' => 'table_tipo', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
                                echo GridView::widget([
                                    'dataProvider' => $dataProviderTipo,
                                    'filterModel' => $searchModelTipo,
                                    'options' => ['id'=> 'tabla_tipos', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                    'columns' => [
                                        [
                                            'attribute' => 'codigo',
                                            'contentOptions'=>[ 'style'=>'width: 1%;'],
                                        ],
                                        'nombre',
                                        $CheckboxColumnTipo,
                                        [
                                            'class' => 'yii\grid\ActionColumn',
                                            'header' => '<span style="color:#fff">_</span>',
                                            'headerOptions' => ['style' => 'color:#337ab7; width:1%'],
                                            'contentOptions'=>[ 'style'=>'width: 1%;font-size:13px !important;'], 
                                            'template' => $botones_estado,
                                            'buttons' => [
                                                'view' => function ($url, $model, $key) {
                                                    $key = "T$key";
                                                    if(
                                                        isset(Yii::$app->params['asociaciones_tipos'][$model['id_tipo_transaccion']]['usos']) &&
                                                        Yii::$app->params['asociaciones_tipos'][$model['id_tipo_transaccion']]['usos'] > 0
                                                    ){
                                                        return
                                                        Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
                                                            [
                                                            'value'=> Url::to(['suministros/viewasocioaciontipoestado', 'id_tipo_transaccion' => $model->attributes['id_tipo_transaccion'], 'nombre' => $model->attributes['nombre']]),															
															'id' => $key,
                                                            'class'=>'text-black',
                                                            'onclick' => "f('$key')",
                                                            'data-toggle'=>'tooltip',
                                                            'data-placement'=>'left',
															'data-html' => 'true',
                                                            'title' => '<label>Ver Asignación Tipo Transacción</label>', 
                                                            'style' => 'border:0; background:transparent',
                                                        ]);
                                                    }
                                                },
                                                'edit' => function ($url, $model, $key) {
													$key = "E$key"; 
                                                    if(
                                                        isset(Yii::$app->params['asociaciones_tipos'][$model['id_tipo_transaccion']]['usos']) &&
                                                        Yii::$app->params['asociaciones_tipos'][$model['id_tipo_transaccion']]['usos'] > 0
                                                    ){
                                                        return
                                                        Html::a('&nbsp<span class="glyphicon glyphicon-pencil text-primary" aria-hidden="true"></span>', 
                                                        Url::toRoute([
                                                            'suministros/edicionasignacionasocioaciontipoestado', 
                                                            // 'id_tipo_transaccion' => $model['id_tipo_transaccion'], 
                                                            // 'nombre' => $model['nombre'],
                                                        ]),
                                                        [
                                                            // 'target' => '_blank', 
                                                            'data-toggle'=> 'tooltip',
                                                            'data-placement'=> 'left',
															'data-html' => 'true',
                                                            'title' => '<label>Editar Asignación Tipo Transacción</label>',
                                                            'style' => 'border:0; background:transparent',
                                                            'data' => [
                                                                'method' => 'post',
                                                                'params' => [
                                                                    'id_tipo_transaccion' => $model['id_tipo_transaccion'],
                                                                    'nombre' => $model['nombre'],
                                                                ],
                                                            ],
                                                        ]);
                                                    }
                                                },
                                            ],
                                        ],
                                    ],
                                ]);
                                \yii\widgets\Pjax::end();
                            ?>
                        </div>

                        <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
                            <label><h5><b>lista estado transaccion parte</b></h5></label>
                            <?php
                                \yii\widgets\Pjax::begin(['id' => 'table_estado', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
                                echo GridView::widget([
                                    'dataProvider' => $dataProviderEstadoTransaccionParte,
                                    'filterModel' => $searchModelEstadoTransaccionParte,
                                    'options' => ['id'=> 'table_estado', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                    'columns' => [
										// 'id_estado_documento_transaccion_parte',
                                        [
                                            'attribute'=>'codigo',
                                            'vAlign'=>'middle',
                                            'contentOptions'=>[ 'style'=>'width: 15%;'], 
                                        ],
										'nombre',
                                        $CheckboxColumnEstado,
                                        [
                                            'class' => 'yii\grid\ActionColumn',
                                            'header' => '<span style="color:#fff">_</span>',
                                            'headerOptions' => ['style' => 'color:#337ab7; width:1%'],
                                            'contentOptions'=>[ 'style'=>'width: 1%;font-size:14px !important;'], 
                                            'template' => $botones_estado,
                                            'buttons' => [
                                                'view' => function ($url, $model, $key) {
                                                    if(
                                                        isset(Yii::$app->params['asociaciones_estado_transaccion_parte'][$model['id_estado_documento_transaccion_parte']]['usos']) &&
                                                        Yii::$app->params['asociaciones_estado_transaccion_parte'][$model['id_estado_documento_transaccion_parte']]['usos'] > 0
                                                    ){
                                                        return
                                                        Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
                                                            [
                                                            'value'=> Url::to(['suministros/viewasocioaciontipoestado', 'id_estado_documento_transaccion_parte' => $model['id_estado_documento_transaccion_parte'], 'nombre' => $model['nombre']]),
                                                            'id' => $key,
                                                            'class'=>'text-black',
                                                            'onclick' => "f('$key')",
                                                            'data-toggle'=>'tooltip',
                                                            'data-placement'=>'left',
                                                            'data-html'=>'true',
                                                            'title' => '<label>VER ASOCIACIONES ESTADO TRANSACCION PARTE</label>', 
                                                            'style' => 'border:0; background:transparent',
                                                        ]);
                                                    }
                                                },
                                                'edit' => function ($url, $model, $key) {
                                                    if(
                                                        isset(Yii::$app->params['asociaciones_estado_transaccion_parte'][$model['id_estado_documento_transaccion_parte']]['usos']) &&
                                                        Yii::$app->params['asociaciones_estado_transaccion_parte'][$model['id_estado_documento_transaccion_parte']]['usos'] > 0
                                                    ){
                                                        return
														Html::a('&nbsp<span class="glyphicon glyphicon-pencil text-primary" aria-hidden="true"></span>', 
														Url::toRoute([
															'suministros/edicionasignacionasocioaciontipoestado', 
														]),
														[
															// 'target' => '_blank', 
															'data-toggle'=> 'tooltip',
															'data-placement'=> 'left',
															'data-html'=>'true',
															'title' => '<label>EDITAR ASIGNACIONES ESTADO TRANSACCION PARTE</label>',
															'style' => 'border:0; background:transparent',
															'data' => [
																'method' => 'post',
																'params' => [
																	'id_estado_transaccion_parte' => $model['id_estado_documento_transaccion_parte'],
																	'nombre' => $model['nombre'],
																],
															],
														]);
                                                    }
                                                },
                                            ],
                                        ],
                                    ],	
                                ]);
                                 \yii\widgets\Pjax::end();
                            ?>
                        </div>
                    </div>

                    <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                    <div class="col-md-12 col-xs-12 alert alert-info">
                        <h4><span class="label label-primary" style="display: block;position: relative;top: -13px;">RESUMEN SELECCIÓN</span></h4>
                        <div id = "selecciones" style="position: relative; top: -15px;">
                            <div class="col-md-6 col-xs-12 clearfix">
                                <label id="labelTaxonomia" style="color:#000">TIPOS</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-tipo" style="font-size:0.8em"></ul> 
                            </div>

                            <div class="col-md-6 col-xs-12 clearfix">
                                <label id="labelTaxonomia" style="color:#000">ESTADOS TRANSACCION PARTE</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-estado" style="font-size:0.8em"></ul> 
                            </div>
                        </div>
                        <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                        <div class="col-md-12 col-xs-12 text-right">
                            <button type="button" class="btn btn-danger" onclick="borrar()">Eliminar Asignaciones</button> <button id="guardar" type="button" class="btn btn-primary">Guardar</button>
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
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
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
    var title_msj  = '<label>Asociaciones estado transacción - tipos transacción</label>';
    $(document).ready(function() {
        $('#guardar').click(function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            if(!$('#selecciones ul.list-group-estado li').html()/* && array_guardados.length == 0*/){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar estados para asociar tipos</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            array_estados = [];
            $("#selecciones ul.list-group-estado div").each(function (index) {
                array_estados[array_estados.length] = this.id.replace('Selec-chk_','');
            });

            if(!$('#selecciones ul.list-group-tipo li').html()/* && array_guardados.length == 0*/){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar tipos para asociar estados</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            array_tipos = [];
            $("#selecciones ul.list-group-tipo div").each(function (index) {
                array_tipos[array_tipos.length] = this.id.replace('Selec-chk_','');
            });

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fasociacion_tipos_estado'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'fuente': 'creacion', 'estados': JSON.stringify(array_estados), 'tipos': JSON.stringify(array_tipos)},
                success: function (resp) {
                console.log(resp['success']);
                    $('#loading').addClass('hide');
                    $btn.button('reset');
                    lanzaRespuesta(title_msj, resp, true);
					$("#BtnCerrar").attr('onclick', 'recargar()');
                }
            });
        });
    });

    $(document).on('ready pjax:end', function(event) {
        // Se marcan opciones al realizar eventos sobre la tabla estados
        $("div#tabla_estados-container input[name='selection_all']").attr('onclick', 'FTodosEstados()');
        $("#selecciones ul.list-group-estado div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#"+id).prop('checked', true);
            $('#tabla_estados-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });

        // Se marcan opciones al realizar eventos sobre la tabla tipos
        $("div#tabla_tipos-container input[name='selection_all']").attr('onclick', 'FTodosTipos()');
        $("#selecciones ul div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#"+id).prop('checked', true);
            $('#tabla_tipos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });
    })

    $(document).on('pjax:send', function() {
        $('#loading').removeClass('hide');
    })

    $(document).on('pjax:complete', function() {
        $('#loading').addClass('hide');
    })

    function FmarcarTipo(obj) {
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-tipo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTipo('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
            // marcarEstados(id);
        }else {
            borrarTipo(id, 1);
        }
    }
	
    var id_borrar = '';
    function borrarTipo(obj, valor){
        if(!$('#selecciones ul.list-group-tipo').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar tipo</label>','<label>Realmente desea eliminar éste tipo</label>', 'eliminarTipo(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar tipo</label>','<label>Realmente desea eliminar éste tipo</label>', 'eliminarTipo(2)');
            $(obj).prop('checked', true);
            $("#BtnCerrar").attr('onclick', 'marcarTodas(2)');
        }
    }

    function eliminarTipo(valor){
        if(valor == 1){
            $('#tabla_tipos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id_borrar).val()){
                    $(this).removeClass('danger');
                }
            });

            $('#tabla_tipos-container table tbody tr td #'+id_borrar).prop('checked', false);
            $('#Selec-'+id_borrar).remove();

            id_borrar = '';
            $('#myModal').modal('hide');
        }
        if(valor == 2){
            $("#tabla_tipos-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#tabla_tareas-container table tbody tr td #'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_tipos-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_tipos-container input[name=selection_all]").prop('checked', false);
    }
	
    function FTodosTipos(){
        if($("div#tabla_tipos-container input[name='selection_all']").prop('checked')) {
            $("#tabla_tipos-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-tipo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTipo('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarTipo(this, 2);
        }
    }
	
    function FmarcarEstado(obj) {
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-estado').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarEstado('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
            // marcarTipos(id);
        }else {
            borrarEstado(id, 1);
        }
    }
	
    var id_borrar = '';
    function borrarEstado(obj, valor){
        if(!$('#selecciones ul.list-group-estado').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar estado</label>','<label>Realmente desea eliminar éste estado</label>', 'eliminarEstado(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar estado</label>','<label>Realmente desea eliminar ésta estado</label>', 'eliminarEstado(2)');
            $(obj).prop('checked', true);
            $("#BtnCerrar").attr('onclick', 'marcarTodas(1)');
        }
    }

    function eliminarEstado(valor){
		// Descargar desde checkbox unitario
        if(valor == 1){
            $('#tabla_estados-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id_borrar).val()){
                    $(this).removeClass('danger');
                }
            });

            $('#'+id_borrar).prop('checked', false);
            $('#Selec-'+id_borrar).remove();

            id_borrar = '';
            $('#myModal').modal('hide');
        }
		// Descargar desde checkbox all
        if(valor == 2){
            $("#tabla_estados-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_estados-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_estados-container input[name=selection_all]").prop('checked', false);
    }
	
    function FTodosEstados(){
        if($("div#tabla_estados-container input[name='selection_all']").prop('checked')) {
            $("#tabla_estados-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-estado').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarEstado('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarEstado(this, 2);
        }
    }

    function borrar(){
        if(!$('#selecciones ul li').html())return false;
        lanzaConfirmacion('<label>Quitar selección</label>','<label>Realmente desea eliminar todas la selecciones</label>', 'eliminar()');
    }

    function eliminar(){
		$("input[name=selection_all]").prop('checked', false);
        $("#tabla_estados-container table tbody input:checkbox").each(function (index) {
            var id = $(this).attr('id');
			$(this).prop('checked', false);
			$('#Selec-'+id).remove();
        });

        $('#tabla_estados-container table tbody tr').removeClass('danger');
		$(".list-group-estado").html('');

        $("#tabla_tipos-container table tbody input:checkbox").each(function (index) {
            var id = $(this).attr('id');
            $(this).prop('checked', false);
            $('#Selec-'+id).remove();
        });

        $('#tabla_tipos-container table tbody tr').removeClass('danger');
		$(".list-group-tipo").html('');

        $('#myModal').modal('hide');
    }

    function marcarTodas(tabla){
		if(tabla == 2){
			$("#tabla_tipos-container table input[type='checkbox']").prop('checked', true);
		}
		if(tabla == 1){
			$("#tabla_estados-container table input[type='checkbox']").prop('checked', true);
		}
    }

	window.unload = function() {
		$('#loading').removeClass('hide');
	};

	function recargar(){
		 $('#loading').removeClass('hide');
		$.pjax.reload({container:'#table_estado'}); //refresh the grid
		$.pjax.reload({container:'#table_tipo'}); //refresh the grid
	}

</script>