<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\grid\GridView;
use kartik\widgets\FileInput;

/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-tecnico-tarea");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($array_tarea);die;
// echo"<pre>";print_r($array_activo);die;
Yii::$app->params['activos'] = $array_activo;
// Yii::$app->params['tareas'] = $array_tarea;

Yii::$app->params['id_cargo'] = $id_cargo;
Yii::$app->params['asociaciones_activos'] = $array_asociaciones_activo;
Yii::$app->params['asociaciones_tareas'] = $array_asociaciones_tarea;

$CheckboxColumnActivo = [
                    'class' => '\kartik\grid\CheckboxColumn',
                    'visible' => isset($permisos[3])?true:false, // Ocultar columna
                    'checkboxOptions'=>function ($model, $key, $index){
                        return [];
                    },
                ];

$CheckboxColumnTarea = [
                    'class' => '\kartik\grid\CheckboxColumn',
                    'visible' => isset($permisos[3])?true:false, // Ocultar columna
                    'checkboxOptions'=>function ($model, $key, $index){
                        return [];
                    },
                ];

$content = '';
$botones_accion = '{view}';
if(isset($permisos[3])){
	$botones_accion.= '{edit}';

    $CheckboxColumnActivo = [
                        'class' => '\kartik\grid\CheckboxColumn',
                        'options' => ['class'=> '' , 'style' =>''],
                        'checkboxOptions'=>function ($model, $key, $index){
                            if(
                             isset(Yii::$app->params['asociaciones_activos'][$model['id_empleado']]['usos']) &&
                             Yii::$app->params['asociaciones_activos'][$model['id_empleado']]['usos'] > 0
                            ){
                             if(Yii::$app->params['activos'][$model['id_empleado']]['usos'] > 0){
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
                                     'id'=>"chk_".$model['id_empleado'], 
                                     'data-label'=> TRIM($model['nombre']).' '.TRIM($model['apellido']),
                                     'onclick' => 'FmarcarActivo(this)',
                                     'data-toggle'=>'tooltip',
									 'data-html'=> 'true',
                                     'data-placement'=>'bottom',
                                     'title' => '<label>Marcar Empleado</label>',
                                    ];
                            }
                        },
                    ];

    $CheckboxColumnTarea = [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
                                return [
                                    'id'=>"chk_".$model['id_tarea_teorica'],
                                    'data-label'=> $model['complemento'],
                                    'onclick' => 'FmarcarTarea(this)',
                                    'data-toggle'=>'tooltip',
                                    'data-html'=> 'true',
                                    'data-placement'=>'bottom',
                                    'title' => '<label>Marcar Tarea</label>',
                                ];
                            },
                    ];
}
Yii::$app->params['politica_manto'] = $array_politica_manto;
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
					<img id = "img_ayuda" title = "ayuda sobre módulo" src = "<?=Yii::$app->request->baseUrl?>/img/application/ayuda.jpg"/>

					<div align = "right" class="col-md-12">
						<div class = "col-md-8 col-xs-12"></div>
						<div class = "col-md-4 col-xs-10">
							<h6>
								<button type="button" id="masiva" class="text-primary btn btn-xs btn-danger" title="ACTUALIZAR DESDE ARCHIVO EXCEL" onclick="$('#form_masivo').modal('show')"><i class="glyphicon glyphicon-dashboard"></i> asignación masiva</button>
								&nbsp;
								<button type="button" onclick="ExportaData()" class="btn btn-default btn-sm dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Exportar Todo</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
							</h6>
						</div>
					</div>

                    <div class="col-md-12">
						<div class="row col-xs-12">
							<div class="col-md-1 col-xs-3">
								<?=Html::label('cargo');?>
							</div>
							<div class="col-md-11 col-xs-9">
								<?php
									$form = ActiveForm::begin([
										'options'=>['enctype'=>'multipart/form-data'] // important
									]);
										echo Select2::widget([
											'name' => 'id_cargo',
											'id' => 'id_cargo',
											'maintainOrder' => true,
											'data' => $array_cargo,
											'value' => $id_cargo,
											'size' => Select2::SMALL,
											'options' => [
												'multiple' => false, 
												'placeholder' => 'Seleccione ...',
												'class' => 'requerido'
											],
											'pluginOptions' => [
												'allowClear' => true
											],
											'pluginEvents' => [
											   "select2:select" => "function(e) {
												   setTimeout(function(){ $('#loading').removeClass('hide') }, 1);
												   $( 'form' ).first().submit();
												}",
											   "select2:unselect" => "function(e) {
												   setTimeout(function(){ $('#loading').removeClass('hide') }, 1);
												   $( 'form' ).first().submit();
												}" 
											]
										]);
									ActiveForm::end();
								?>
							</div>
							<hr/>
						</div>

                        <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
                            <label><h5><b>lista empleados</b></h5></label>
                            <?php 
                                \yii\widgets\Pjax::begin(['id' => 'table_activo', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
                                echo GridView::widget([
                                    'dataProvider' => $dataProviderActivo,
                                    'filterModel' => $searchModelActivo,
                                    'options' => ['id'=> 'tabla_activos', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                    'columns' => [
                                        [
                                            'attribute' => 'codigo',
                                            'contentOptions'=>['class' => 'text-center', 'style'=>'width: 1%;'],
                                        ],
                                        [
                                            'attribute' => 'nro_identificacion',
                                            'contentOptions'=>[ 'text-center', 'style'=>'width: 1%;'],
                                        ],
                                        'nombre',
                                        'apellido',										
                                        $CheckboxColumnActivo,
                                        [
                                            'class' => 'yii\grid\ActionColumn',
                                            'header' => '<span style="color:#fff">_</span>',
                                            'headerOptions' => ['style' => 'color:#337ab7; width:1%'],
                                            'contentOptions'=>[ 'style'=>'width: 1%;font-size:14px !important;'], 
                                            'template' => $botones_accion,
                                            'buttons' => [
                                                'view' => function ($url, $model, $key) {
                                                    $key = $model['id_empleado'];
                                                    if(
                                                        isset(Yii::$app->params['asociaciones_activos'][$model['id_empleado']]['usos']) &&
                                                        Yii::$app->params['asociaciones_activos'][$model['id_empleado']]['usos'] > 0
                                                    ){
                                                        return
                                                        Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
                                                            [
                                                            'value'=> Url::to(['humano/viewasocemptar', 'id_empleado' => $model->attributes['id_empleado'], 'nombre' => $model->attributes['nombre']]),
                                                            'id' => $key,
                                                            'class'=>'text-black',
                                                            'onclick' => "f($key)",
                                                            'data-toggle'=>'tooltip',
                                                            'data-placement'=>'bottom',
                                                            'data-html'=>'true',
                                                            'title' => '<label>Ver asociaciones empleado</label>', 
                                                            'style' => 'border:0; background:transparent',
                                                        ]);
                                                    }
                                                },
                                                'edit' => function ($url, $model, $key) {
                                                    if(
                                                        isset(Yii::$app->params['asociaciones_activos'][$model['id_empleado']]['usos']) &&
                                                        Yii::$app->params['asociaciones_activos'][$model['id_empleado']]['usos'] > 0
                                                    ){
                                                        return
                                                        Html::a('&nbsp<span class="glyphicon glyphicon-pencil text-primary" aria-hidden="true"></span>', 
                                                        Url::toRoute([
                                                            'humano/edicionasociacionempltar', 
                                                            // 'id_empleado' => $model['id_empleado'], 
                                                            // 'nombre' => $model['nombre'],
															'id_cargo' => Yii::$app->params['id_cargo'],
                                                        ]),
                                                        [
                                                            // 'target' => '_blank', 
                                                            'data-toggle'=> 'tooltip',
                                                            'data-placement'=> 'bottom',
															'data-html'=>'true',
                                                            'title' => '<label>Editar asignaciones empleado</label>',
                                                            'style' => 'border:0; background:transparent',
                                                            'data' => [
                                                                'method' => 'post',
                                                                'params' => [
                                                                    'id_empleado' => $model['id_empleado'],
                                                                    'nombre' => TRIM($model['nombre']).' '.TRIM($model['apellido']),
																	'id_cargo' => Yii::$app->params['id_cargo'],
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
                            <label><h5><b>lista tareas</b></h5></label>
                            <?php
                                \yii\widgets\Pjax::begin([
									'id' => 'table_tarea'
									, 'enablePushState' => false
									, 'enableReplaceState' => false
									, 'timeout' => false
								]); 
								echo GridView::widget([
                                    'dataProvider' => $dataProviderTarea,
                                    'filterModel' => $searchModelTarea,
                                    'options' => ['id'=> 'tabla_tareas', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
									// 'pjax' => true,
                                    'columns' => [
                                        [
                                            'label'=>'id tarea', 
                                            'attribute'=>'id_tarea_teorica',
                                            'vAlign'=>'middle',
                                            'contentOptions'=>['class' => 'text-center', 'style'=>'width: 4%;'],
                                        ],
                                        [
                                            'label'=>'tarea', 
                                            'attribute'=>'complemento',
                                            'vAlign'=>'middle',
                                            'contentOptions'=>[ 'style'=>'width: 55%;'],
                                        ],
                                        [
                                            'attribute'=>'agrupador_tareas',
                                            'vAlign'=>'middle',
                                            'contentOptions'=>[ 'style'=>'width: 30%;'],
                                        ],
                                        $CheckboxColumnTarea,
                                        [
                                            'class' => 'yii\grid\ActionColumn',
                                            'header' => '<span style="color:#fff">_</span>',
                                            'headerOptions' => ['style' => 'color:#337ab7; width:1%'],
                                            'contentOptions'=>[ 'style'=>'width: 1%;font-size:14px !important;'], 
                                            'template' => $botones_accion,
                                            'buttons' => [
                                                'view' => function ($url, $model, $key) {
                                                    $key = 'P'. $key; 
                                                    if(
                                                        isset(Yii::$app->params['asociaciones_tareas'][$model['id_tarea_teorica']]['usos']) &&
                                                        Yii::$app->params['asociaciones_tareas'][$model['id_tarea_teorica']]['usos'] > 0
                                                    ){
                                                        return
                                                        Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
                                                            [
                                                            'value'=> Url::to(['humano/viewasocemptar', 'id_tarea' => $model['id_tarea_teorica'], 'nombre' => $model['tarea']]),
                                                            'id' => $key,
                                                            'class'=>'text-black',
                                                            'onclick' => "f('$key')",
                                                            'data-toggle'=>'tooltip',
                                                            'data-placement'=>'bottom',
															'data-html'=>'true',
                                                            'title' => '<label>Ver asociaciones tarea</label>', 
                                                            'style' => 'border:0; background:transparent',
                                                        ]);
                                                    }
                                                },
                                                'edit' => function ($url, $model, $key) {
                                                    $key = 'E'. $key; 
                                                    if(
                                                        isset(Yii::$app->params['asociaciones_tareas'][$model['id_tarea_teorica']]['usos']) &&
                                                        Yii::$app->params['asociaciones_tareas'][$model['id_tarea_teorica']]['usos'] > 0
                                                    ){
                                                        return
														Html::a('&nbsp<span class="glyphicon glyphicon-pencil text-primary" aria-hidden="true"></span>', 
														Url::toRoute([
															'humano/edicionasociacionempltar', 
															// 'id_tarea_teorica' => $model['id_tarea_teorica'], 
															// 'nombre' => Yii::$app->params['tareas'][$model['id_tarea_teorica']]['nombre'],
															'id_cargo' => Yii::$app->params['id_cargo'],
														]),
														[
															// 'target' => '_blank', 
															'data-toggle'=> 'tooltip',
															'data-placement'=> 'bottom',
															'data-html'=>'true',
															'title' => '<label>Editar asignaciones tarea</label>',
															'style' => 'border:0; background:transparent',
															'data' => [
																'method' => 'post',
																'params' => [
																	'id_tarea_teorica' => $model['id_tarea_teorica'],
																	'nombre' => $model['complemento'],
																	'id_cargo' => Yii::$app->params['id_cargo'],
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
                                <label id="labelTaxonomia" style="color:#000">EMPLEADOS</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-activo" style="font-size:0.8em"></ul> 
                            </div>

                            <div class="col-md-6 col-xs-12 clearfix">
                                <label id="labelTaxonomia" style="color:#000">TAREAS</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-tarea" style="font-size:0.8em"></ul> 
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
			'header'=>'<h4>ASOCIACIÓN MASIVA</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button id ="guardarAsociaciones" type="submit" onclick="AgregarMasivo()" class="btn btn-primary">Realizar asociaciones</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_asociacion_empleado_tareas.xlsx">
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
    var title_msj  = '<label>ASOCIACIÓN TAREA</label>';
	var array_nota_ayuda = <?php echo json_encode($array_nota_ayuda, JSON_FORCE_OBJECT)?>;console.log(array_nota_ayuda)
    $(document).ready(function() {

		$('#img_ayuda').click(function () {
			var cad_ayuda = '';
			$.each(array_nota_ayuda, function( index, value ) {
				cad_ayuda+= '<div class="alert alert-info"><span class="glyphicon glyphicon-bell"></span> <label style = "display: contents;">'+value+'</label></div>';
			});
	
			$('#ayuda .modal-body').html(cad_ayuda);

			$('#ayuda').modal('show');
			// Ocultar cajas para editar fechas en cada registro
			$('.kv-popover-active').popoverX('hide');
		});

        $('#guardar').click(function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            if(!$('#selecciones ul.list-group-activo li').html() /*&& array_guardados.length == 0*/){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar activos para asociar tareas</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            array_activos = [];
            $("#selecciones ul.list-group-activo div").each(function (index) {
                array_activos[array_activos.length] = this.id.replace('Selec-chk_','');
            });

            if(!$('#selecciones ul.list-group-tarea li').html() /*&& array_guardados.length == 0*/){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar tareas para asociar activos</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            array_tareas = [];
            $("#selecciones ul.list-group-tarea div").each(function (index) {
                array_tareas[array_tareas.length] = this.id.replace('Selec-chk_','');
            });

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcreacionasociacionempltare'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'fuente': 'creacion', 'tareas': JSON.stringify(array_tareas), 'activos': JSON.stringify(array_activos)},
                success: function (resp) {
                console.log(resp['success']);
                    $('#loading').addClass('hide');
                    $btn.button('reset');
                    lanzaRespuesta(title_msj, resp, true);
                }
            });
        });
    });

    $(document).on('ready pjax:end', function(event) {
        // Se marcan opciones al realizar eventos sobre la tabla activos
        $("div#tabla_activos-container input[name='selection_all']").attr('onclick', 'FTodosActivos()');
        $("#selecciones ul.list-group-activo div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#"+id).prop('checked', true);
            $('#tabla_activos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });

        // Se marcan opciones al realizar eventos sobre la tabla tareas
        $("div#tabla_tareas-container input[name='selection_all']").attr('onclick', 'FTodosTareas()');
        $("#selecciones ul div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#"+id).prop('checked', true);
            $('#tabla_tareas-container table tbody tr').each(function() {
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

    function FmarcarTarea(obj) {
		console.log(obj);
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-tarea').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTarea('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
            // marcarActivos(id);
        }else {
            borrarTarea(id, 1);
        }
    }
    
    var id_borrar = '';
    function borrarTarea(obj, valor){
        if(!$('#selecciones ul.list-group-tarea').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar tarea</label>','<label>Realmente desea eliminar ésta tarea</label>', 'eliminarTarea(1)');
            $('#tabla_tareas-container table tbody tr td #'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar tarea</label>','<label>Realmente desea eliminar ésta tarea</label>', 'eliminarTarea(2)');
            $(obj).prop('checked', true);
            $("#BtnCerrar").attr('onclick', 'marcarTodas(2)');
        }
    }

    function eliminarTarea(valor){
        if(valor == 1){
            $('#tabla_tareas-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id_borrar).val()){
                    $(this).removeClass('danger');
                }
            });

            $('#tabla_tareas-container table tbody tr td #'+id_borrar).prop('checked', false);
            $('#Selec-'+id_borrar).remove();

            id_borrar = '';
            $('#myModal').modal('hide');
        }
        if(valor == 2){
            $("#tabla_tareas-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#tabla_tareas-container table tbody tr td #'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_tareas-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_tareas-container input[name=selection_all]").prop('checked', false);
    }
    
    function FTodosTareas(){
        if($("div#tabla_tareas-container input[name='selection_all']").prop('checked')) {
            $("#tabla_tareas-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-tarea').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTarea('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarTarea(this, 2);
        }
    }

    function FmarcarActivo(obj) {
		console.log(obj)
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-activo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
            // marcarTareas(id);
        }else {
            borrarActivo(id, 1);
        }
    }

    var id_borrar = '';
    function borrarActivo(obj, valor){
        if(!$('#selecciones ul.list-group-activo').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar éste empleado</label>', 'eliminarActivo(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar éste empleado</label>', 'eliminarActivo(2)');
            $(obj).prop('checked', true);
            $("#BtnCerrar").attr('onclick', 'marcarTodas(1)');
        }
    }

    function eliminarActivo(valor){
		// Descargar desde checkbox unitario
        if(valor == 1){
            $('#tabla_activos-container table tbody tr').each(function() {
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
            $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_activos-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_activos-container input[name=selection_all]").prop('checked', false);
    }

    function FTodosActivos(){
        if($("div#tabla_activos-container input[name='selection_all']").prop('checked')) {
            $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-activo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarActivo(this, 2);
        }
    }

    function borrar(){
        if(!$('#selecciones ul li').html())return false;
        lanzaConfirmacion('<label>Quitar selección</label>','<label>Realmente desea eliminar todas la selecciones</label>', 'eliminar()');
    }

    function eliminar(){
        $("input[name=selection_all]").prop('checked', false);     
        $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
            var id = $(this).attr('id');
			$(this).prop('checked', false);
			$('#Selec-'+id).remove();
        });

        $('#tabla_activos-container table tbody tr').removeClass('danger');
		$(".list-group-activo").html('');

        $("#tabla_tareas-container table tbody input:checkbox").each(function (index) {
            var id = $(this).attr('id');
            $(this).prop('checked', false);
            $('#Selec-'+id).remove();
        });

        $('#tabla_tareas-container table tbody tr').removeClass('danger');
		$(".list-group-tarea").html('');

        $('#myModal').modal('hide');
    }

    function marcarTodas(tabla){
		if(tabla == 1){
			$("#tabla_activos-container table input[type='checkbox']").prop('checked', true);
		}
		if(tabla == 2){
			$("#tabla_tareas-container table input[type='checkbox']").prop('checked', true);
		}
    }

    function AgregarMasivo(){
		var $btn = $('#guardarAsociaciones').button('loading');
		$('#errormasivo').addClass('hide')
		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información de las asociaciones.</label>');
            $('#errormasivo').removeClass('hide');
			$btn.button('reset');
			event.preventDefault();
		}
	}

	function ExportaData(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>