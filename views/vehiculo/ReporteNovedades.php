<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid, 
// use kartik\editable\Editable; //https://github.com/kartik-v/yii2-editable
// use kartik\widgets\DateRangePicker;
use kartik\date\DatePicker;
use yii\widgets\ActiveForm;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\widgets\SwitchInput;	// https://packagist.org/packages/kartik-v/yii2-widgets

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ReporteNovedades-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '';
if($objetos->ValidarAccesoDirecto('busquedatareas', '2') == 'S'){
	$botones_accion.= '{tarea} ';
}

if(isset($permisos[3]))
	$botones_accion.='{update}';

if(isset($permisos[4]))
	$botones_accion.='{delete}';

if(isset($permisos[76]))
	$botones_accion.= '{descartar}';

if(isset($permisos[77]))
	$botones_accion.= '{cumplida}';

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	#info_nro_revision {
		float: right;
		left: -6px;
	}

	.asterisco_oblig{
		position: relative;
		right: -13px;
		top: -22px;
		float: right;
	}

	select{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		height: auto !important;
	}

	#scroll-button-left{
		position: fixed;
		float: left;
		top:calc(100vh - 120px);
		padding: 8px !important;
		left: 50px;
		border-style: double;
		background-color: #F1F1F1;
		border-color: #F1F1F1;
		color: #000;
		z-index: 1;
		cursor: pointer;
	}

	#scroll-button-right{
		position: fixed;
		float: right;
		top: calc(100vh - 120px);
		padding: 8px !important;
		right: 50px;
		border-style: double;
		background-color: #F1F1F1;
		border-color: #F1F1F1;
		color: #000;
		z-index: 1;
		cursor: pointer;
	}

	#scroll-button-left:hover, #scroll-button-right:hover {
		border-style: double;
		background-color: #C1C1C1;
		border-color: #C1C1C1;
		color: #F1F1F1;
		opacity: 0.9;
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

    Modal::begin([
        'header'=>'',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            <button type="button" onclick="RealizarEdicion()" class="btn btn-primary">Guardar</button>
            ',
        'id'=>'formato',
        'size'=>'modal-md',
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
                    <!-- LISTA NOVEDADES REPORTADAS -->
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>LISTA NOVEDADES REPORTADAS EN REVISIONES OPERACIONALES</label></div>
                        <div class="panel-body">
                            <?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['repnovedades'], ['class' => 'btn btn-default']) ?>

							<div class = "row"><br/></div>

							<?php foreach($resp_importacion_api_firebase AS $resp){
								$class_alert = 'alert-success';
								if(json_decode($resp)->success == 0){
									$class_alert = 'alert-danger';
								}

								if(json_decode($resp)->success == 2){
									$class_alert = 'alert-warning';
								}
								?>
									<div class="alert <?=$class_alert?>" role="alert"><label>
										<span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
										<?=json_decode($resp)->msg?></label>
									</div>
								<?php
							}?>

                            <div class="panel panel-default">
                                <div id = "sinAprobar" class="panel-body">

									<span id="scroll-button-left" class="img-thumbnail glyphicon glyphicon-triangle-left" data-toggle="tooltip" data-placement="right" data-html="true" title="<label><small>Haga click para desplazarse a la izquierda</small></label>" aria-hidden="true"></span>
									<span id="scroll-button-right" class="img-thumbnail glyphicon glyphicon-triangle-right" data-toggle="tooltip" data-placement="left" data-html="true" title="<label><small>Haga click para desplazarse a la derecha</small></label>"  aria-hidden="true"></span>

                                    <?php
                                        $campos_no_mostrar = array('id_pregunta','Kilometraje','combustible','id_activo', 'id_alistamiento', 'id_subproceso', 'fuente','id_modo_deteccion','descartada','motivo_descarte','id_causa_devolucion_patio','id_empleado_atiende_novedad','id_solucion_novedad','solucionada','ids_ordenes_trabajo','tipo','firma_empleado_reporta');
                                        $searchAttributes = [];
                                        $searchModel = [];
                                        $searchColumns = [];
                                        ActiveForm::begin(['action' => 'index.php?r=vehiculo/repnovedades', 'id' => 'novedades', 'method' => 'get',]);
                                            if(isset($items[0])){
                                                foreach ($items[0] as $key => $value) {
                                                    $searchAttributes[]=$key;
                                                }

                                                foreach ($searchAttributes as $searchAttribute) {
                                                    $filterName = $searchAttribute;
                                                    $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                                                    $searchModel[$searchAttribute] = $filterValue;
                                                    $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
                                                    if($searchAttribute == 'fecha_creacion'){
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
                                                                        location.reload();
                                                                    }",
                                                                   "clearDate" => "function(e) {
                                                                        location.reload();
                                                                    }",
                                                                ]
                                                            ]);
                                                    } 

                                                    if(!in_array($searchAttribute, $campos_no_mostrar)){
														$width = '20px';
														if($searchAttribute == 'observaciones' || $searchAttribute == 'novedad' || $searchAttribute == 'empleado_reporta' ){
															$width = '200px';
														}

														$searchColumns[] = [
															'attribute' => $searchAttribute,
															'filter' => $filer,
															'value' => $searchAttribute,
															'headerOptions' => ['style' => 'width: '.$width.' !important; white-space: normal;'],
														];
                                                    }

                                                    $items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
														return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                                    });
                                                }
                                            }
                                        ActiveForm::end();

                                        $nombre_archivo = 'LISTADO NOVEDADES REGISTRADAS'.date('Y-m-d');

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
											'options' => ['id'=> 'tabla_reportes', 'style' => 'overflow-x: hidden !important; font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                            'columns' => array_merge(
                                                $searchColumns, [
                                                    [
                                                        'class' => 'yii\grid\ActionColumn',
                                                        'header' => '<label>Tarea</label>',
                                                        'headerOptions' => ['style' => 'color:#337ab7;'],
														'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                                        'template' => $botones_accion,
                                                        'buttons' => [
															'tarea' => function ($url, $model, $key) {
																if($model['solucionada'] != 1 && $model['descartada'] != 1){
																	return
																	Html::a('&nbsp<span class="glyphicon glyphicon-file text-primary" aria-hidden="true"></span>', 
																	Url::toRoute([
																		'vehiculo/creartareanovedad', 
																		// 'id_parte' => $model['id_parte'], 
																		// 'nombre' => $model['nombre'],
																	]),
																	[
																		// 'target' => '_blank', 
																		'data-toggle'=> 'tooltip',
																		'data-placement'=> 'bottom',
																		'data-html' => 'true',
																		'title' => '<label>crear tarea</label>',
																		'style' => 'border:0; background:transparent',
																		'data' => [
																			'method' => 'post',
																			'params' => [
																				'model' => json_encode($model),
																			],
																		],
																	]);
																}
															},
                                                            'descartar' => function ($url, $model, $key) {
																if($model['solucionada'] != 1 && $model['descartada'] != 1 && $model['estado_novedad'] != 'gestionada'){
																	return 
																	Html::button("<span class='glyphicon glyphicon-remove-circle text-danger'></span>",
																		[
																		// 'value'=> Url::to(['vehiculo/creartareanovedad', 'model' => $model]),
																		'id' => $key,
																		'class'=>'text-black',
																		'onclick' => "descartarNovedad($model[id_alistamiento])",
																		'data-toggle'=>'tooltip',
																		'data-placement'=>'bottom',
																		'data-html' => 'true',
																		'title' => '<label>Descartar novedad</label>', 
																		'style' => 'border:0; background:transparent',
																	]);
																}
                                                            },
                                                            'update' => function ($url, $model, $key) {
																if($model['tipo'] != 'SYSRP'){
																	// echo "<pre> ";print_r($model);
																	$data = [
																		'id_alistamiento' => $model['id_alistamiento']
																		, 'novedad' => TRIM($model['novedad'])
																		, 'observaciones' => TRIM($model['observaciones'])
																		, 'id_sistema_gestor' => TRIM($model['id_sistema_gestor'])
																		, 'id_subproceso' => $model['id_subproceso']
																		, 'id_empleado_atiende_novedad' => $model['id_empleado_atiende_novedad']
																		, 'empleado_atiende_novedad' => $model['empleado_atiende_novedad']
																		, 'id_causa_devolucion_patio' => $model['id_causa_devolucion_patio']
																		, 'id_solucion_novedad' => $model['id_solucion_novedad']
																	];
																	return 
																	Html::button("<span class='glyphicon glyphicon-pencil text-danger'></span>",
																		[
																		// 'value'=> Url::to(['vehiculo/creartareanovedad', 'model' => $model]),
																		'id' => $key,
																		'class'=>'text-black',
																		'onclick' => "editarNovedad('".base64_encode(json_encode($data))."', 'editar')",
																		'data-toggle'=>'tooltip',
																		'data-placement'=>'bottom',
																		'data-html' => 'true',
																		'title' => '<label>Editar novedad</label>', 
																		'style' => 'border:0; background:transparent;',
																	]);
																}
                                                            },
															'cumplida' => function ($url, $model, $key) {
																if($model['solucionada'] != 1 && $model['descartada'] != 1){
																	// $data = ['id_alistamiento' => $model['id_alistamiento']];

																	// echo "<pre> ";print_r($model);
																	$data = [
																		'id_alistamiento' => $model['id_alistamiento']
																		, 'novedad' => TRIM($model['novedad'])
																		, 'observaciones' => TRIM($model['observaciones'])
																		, 'id_sistema_gestor' => TRIM($model['id_sistema_gestor'])
																		, 'id_subproceso' => $model['id_subproceso']
																		, 'id_empleado_atiende_novedad' => $model['id_empleado_atiende_novedad']
																		, 'empleado_atiende_novedad' => $model['empleado_atiende_novedad']
																		, 'id_causa_devolucion_patio' => $model['id_causa_devolucion_patio']
																		, 'id_solucion_novedad' => $model['id_solucion_novedad']
																	];

																	return 
																	Html::button("<span class='glyphicon glyphicon-ok text-success'></span>",
																		[
																		// 'value'=> Url::to(['vehiculo/creartareanovedad', 'model' => $model]),
																		'id' => $key,
																		'class'=>'text-black',
																		// 'onclick' => "gestionarNovedad('".base64_encode(json_encode($data))."')",
																		'onclick' => "editarNovedad('".base64_encode(json_encode($data))."', 'solucionar')",
																		'data-toggle'=>'tooltip',
																		'data-placement'=>'bottom',
																		'data-html' => 'true',
																		'title' => '<label>Novedad gestionada</label>', 
																		'style' => 'border:0; background:transparent;',
																	]);
																}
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
                                                // '{toggleData}',
                                                '{export}',
                                                ['content' => Html::button('<i class="glyphicon glyphicon-export"></i> Exportar Datos', ['type' => 'button', 'data-toggle' => 'tooltip', 'data-placement'=>'bottom', 'data-html' => 'true', 'title' => '<label>Novedades encontradas en la consulta realizada</label>', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'onclick' => 'descargaExcel()'])
                                                ],
                                                // ['content' => Html::button('<i class="glyphicon glyphicon-export"></i> Exportar descartadas', ['type' => 'button', 'data-toggle' => 'tooltip', 'data-placement'=>'bottom', 'data-html' => 'true', 'title' => '<label>Novedades descartadas en el rango de fechas consultado</label>', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'onclick' => 'descargaExcelDescartadas()'])
                                                // ],
                                                // ['content' => Html::button('<i class="glyphicon glyphicon-export"></i> Exportar todas', ['type' => 'button', 'data-toggle' => 'tooltip', 'data-placement'=>'bottom', 'data-html' => 'true', 'title' => '<label>Novedades: <li>Pendientes</li><li>Gestionadas</li><li>Descartadas</li>en el rango de fechas consultado</label>', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'onclick' => 'descargaExcelTodas()'])
                                                // ]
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

<?php
// SE AGREGA PARA INICIALIZAR EL CAMPO PARA JAVASCRIPT
// No se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup = '<span style="color:#00000F"><b>('+repo.codigo+')</b></span> - ' + repo.text;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;
// Register the formatting script
$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

Select2::widget([
	'id' => 'modal_id_empleado_atiende_novedad0',
	'name' => 'modal_id_empleado_atiende_novedad0',
	'size' => Select2::SMALL,
    'options' => ['class' => 'hide'],
    'pluginOptions' => [
        'containerCssClass' => 'hide', // Agrega una clase CSS al contenedor del widget
    ],
]);
?>

<!-- http://indrimuska.github.io/jquery-editable-select/ -->
<script src="//code.jquery.com/jquery-1.12.4.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-editable-select@2.2.5/dist/jquery-editable-select.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery-editable-select@2.2.5/dist/jquery-editable-select.min.js"></script>
<script type="text/javascript">
    var msj_desc = '<label>DESCARTAR NOVEDAD</label>';
	var msj_edit = '';
	var accion_ejecutar = '';
	var motivo_descarte = <?php echo json_encode(Yii::$app->params['motivo_descarte'], JSON_FORCE_OBJECT)?>;
	var array_sintoma = <?=json_encode($array_sintoma, true)?>;
	var array_solucion_novedad = <?=json_encode($array_solucion_novedad, true)?>;
	var array_subproceso = <?=json_encode($array_subproceso, true)?>;
	var array_causa_devolucion = <?=json_encode($array_causa_devolucion, true)?>;
	var scrollInterval;
	$(function () {
		var icono_ayuda = '<span id = "info_nro_revision" class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Puede ser el identiticador de: <small><li>revision preoperacional</li><li>inspección superficial</li><li>inspección bimensual</li><li>solicitud novedad</li></small>"></span>';
		$('thead  [data-col-seq="0"]').html(icono_ayuda+$('thead  [data-col-seq="0"]').html());

		$('[data-toggle="tooltip"]').tooltip();		
		$('[data-toggle="popover"]').popover();	

        // Evento cuando se presiona el botón de scroll hacia izquierda
        $('#scroll-button-left').mousedown(function() {
            scrollInterval = setInterval(FscrollLeft, 50);
        });

        // Evento cuando se suelta el botón de scroll hacia derecha
        $('#scroll-button-left').mouseup(function() {
            clearInterval(scrollInterval);
        });

		// Oculta el tooltip después de 2 segundos, despues que se ponga el puntero encima del boton
		$("#scroll-button-left").hover(function() {
			setTimeout(function(){
				$("#scroll-button-left").tooltip('hide'); 
			}, 1500);
		});

        // Evento cuando se presiona el botón de scroll
        $('#scroll-button-right').mousedown(function() {
            scrollInterval = setInterval(FscrollRight, 50);
        });

        // Evento cuando se suelta el botón de scroll
        $('#scroll-button-right').mouseup(function() {
            clearInterval(scrollInterval);
        });

		// Oculta el tooltip después de 2 segundos, despues que se ponga el puntero encima del boton
		$("#scroll-button-right").hover(function() {
			setTimeout(function(){
				$("#scroll-button-right").tooltip('hide'); 
			}, 1500);
		});
	})

	// Función para hacer scroll hacia arriba
	function FscrollLeft() {
		$('#tabla_reportes-container').animate({ scrollLeft: '-=30' }, 10);
		// $("#tabla_reportes-container").scrollLeft($("#tabla_reportes-container").scrollLeft() - 50); // Cambia 50 a la cantidad que desees
	}

	// Función para hacer scroll hacia abajo
	function FscrollRight() {
		$('#tabla_reportes-container').animate({ scrollLeft: '+=30' }, 50);
		// $("#tabla_reportes-container").scrollLeft($("#tabla_reportes-container").scrollLeft() + 50); // Cambia 50 a la cantidad que desees
	}

	function descartarNovedad(id_alistamiento){
		var cadena_campo = "<table width = '100%'><tr><th width = '10%'><label>Motivo </label></th>";

		var cadena_select = '';
		cadena_select+='<select id="motivo" name="motivo" onclick = "cambiarTitulo(this.value)" class="requerido form-control select2-hidden-accessible" style="width:100% !important" >';
		$.each(motivo_descarte, function( id, data ){
			$.each(data, function( index, value ){
				if(index == 'motivo'){
					cadena_select+= "<option value='"+value.id+"'>"+value.value+"</option>";
				}
			});
		});
		cadena_select+='</select>';	

		cadena_campo+= "<td width = '80%'>"+cadena_select+"</td></tr>";
		cadena_campo+= "<tr colspan = '2'><td><br></td></tr>";
		cadena_campo+= "<tr><th width = '10%'><label id = 'titulo_observacion_descarte'>Observación</label></th><td width = '80%'><textarea id = 'notas_descarte' name = 'notas_descarte' class = 'form-control'></textarea></text></tr>";
		cadena_campo+= "<tr colspan = '2'><td><br></td></tr>";
		cadena_campo+= "</table>";
		cadena_campo+= "<label class = 'text-danger' style = 'font-size: 0.5em !important'><b><em>Seleccione el motivo por el cual descarta la novedad.</em></b></label>";
		cadena_campo+= "<div id = 'error' class='alert alert-danger hide'><label style = 'font-size: 0.6em !important'><em>error! se debe elegir el motivo por el cual descarta esta novedad</em></label></div>";
		
		lanzaConfirmacion(msj_desc, cadena_campo, "Descartar('"+id_alistamiento+"')");
		setTimeout(function(){
			// sleep(100);
			// $("#motivo").select2({
				// placeholder: "Seleccione motivo...",
				// allowClear: true,
				// theme: "krajee",
				// // data: data_tareas,
			// }).on("select2:select", function(e) {
			// }).on("select2:unselect", function(e) {
			// });
			// $("#motivo").val('').trigger('change');
		}, 100);

		$('#motivo').select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Solucións ...',
			data: { id: 'modal_solucion_novedad' },
			allowClear: true,
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		}).on("select2:opening", function(){
			$("#myModal").removeAttr("tabindex", "-1");
		}).on("select2:close", function(){ 
			$("#myModal").attr("tabindex", "-1");
		});
		$("#motivo").val(null).trigger('change');

		cambiarTitulo($('#motivo').val());
    }

	function editarNovedad(data, accion){
		accion_ejecutar = accion;
		var data = JSON.parse(Base64.decode(data));

		msj_edit = '<label>EDITAR NOVEDAD</label>';
		if(accion == 'solucionar'){
			msj_edit = '<label>SOLUCIONAR NOVEDAD</label>';
		}

		$('#formato').modal('show').find('#updateModalContent').html('');
		$('#formato > div > div > div.modal-header #titulo').remove();
		$('#formato > div > div > div.modal-header').append('<label id ="titulo" style = "font-size: 1.1em !important">'+msj_edit+'</label>');	
		// var string = '<p><label>Novedad</label><textarea id="modal_novedad" class = "form-control">'+data.novedad+'</textarea><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></p><br/>';

		var options = '';
		$.each(array_sintoma, function(key, value) {
			options+="<option value = '"+value+"'>"+value+"</option>";
		});

		var string = '<p><label>Novedad</label><select id="modal_novedad" name="modal_novedad" class = "form-control">'+options+'</select><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span></p>';
		string+= '<p><label>Observaciones</label><textarea id="modal_observaciones" class = "form-control">'+data.observaciones+'</textarea></p>';

		var options = '';
		$.each(array_subproceso, function(key, value) {
			options+="<option value = '"+key+"'>"+value+"</option>";
		});
		string+= '<p><label>Subproceso</label><select id = "modal_subproceso" name = "modal_subproceso" style="width:100%" class = "form-control">'+options+'</select></p>';

		var options = '';
		if(data.id_empleado_atiende_novedad){
			options+="<option value = '"+data.id_empleado_atiende_novedad+"'>"+data.empleado_atiende_novedad+"</option>";
		}
		string+= '<p><label>Empleado Atiende Novedad</label><select id = "modal_id_empleado_atiende_novedad" name = "modal_id_empleado_atiende_novedad" style="width:100%" class = "form-control">'+options+'</select></p>';

		var options = '';
		$.each(array_causa_devolucion, function(key, value) {
			options+="<option value = '"+key+"'>"+value+"</option>";
		});
		string+= '<p><label>Causa Devolución Patio</label><select id = "modal_id_causa_devolucion_patio" name = "modal_id_causa_devolucion_patio" style="width:100%" class = "form-control">'+options+'</select></p>';

		if('<?=$permisos[77]?$permisos[77]:0?>' != 0){
			var options = '';
			$.each(array_solucion_novedad, function(key, value) {
				options+="<option value = '"+key+"'>"+value+"</option>";
			});

			let asterisco_oblig = '';
			if(accion_ejecutar == 'solucionar'){
				asterisco_oblig = '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
			}
			string+= '<p><label>Solución novedad</label><select id = "modal_solucion_novedad" name = "modal_solucion_novedad" style="width:100%" class = "form-control">'+options+'</select>'+asterisco_oblig+'</p>';
		}
		string+= '<p><label>Id sistema gestor</label><input id="modal_id_sistema_gestor" name="modal_id_sistema_gestor" value="'+data.id_sistema_gestor+'" class = "form-control"></p>';

		string+= "<div id = 'error_edicion_novedad' class='alert alert-danger hide'><label style = 'font-size: 0.7em !important'></label></div>";
		string+= '<input type="hidden" id="modal_id_alistamiento" value="'+data.id_alistamiento+'">';
		$('#formato').find('#updateModalContent').append(string);
		// $('#formato > div > div > div.modal-footer').remove();

		$('#modal_novedad').editableSelect({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Subproceso ...',
			data: { id: 'modal_subproceso' },
			allowClear: true,
		});
		$('#modal_novedad').val(data.novedad).trigger('change');

		$('#modal_subproceso').select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Subproceso ...',
			data: { id: 'modal_subproceso' },
			allowClear: true,
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		}).on("select2:opening", function(){
			$("#formato").removeAttr("tabindex", "-1");
		}).on("select2:close", function(){ 
			$("#formato").attr("tabindex", "-1");
		});
		$('#modal_subproceso').val(data.id_subproceso).trigger('change');

		$('#modal_id_empleado_atiende_novedad').select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Empleado ...',
			data: { id: 'modal_id_empleado_atiende_novedad' },
			allowClear: true,
			minimumInputLength: 3,
			ajax: {
				url: '<?php echo Yii::$app->request->baseUrl; ?>/index.php?r=empleado%2Fbusquedaempleadosajax',
				dataType: 'json',
				delay: 350,
				data: function(params) {
					return { 
						q: params.term
						, filtro_cargo: '<?=json_encode(Yii::$app->params['cargos_atiende_novedades'][Yii::$app->user->identity->id_empresa])?>'
						, page: params.page
					};
				},
				processResults: function(data, params) {
					$('#id_empleado_atiende_novedad').focus();
					return {
						results: $.map(data, function(item) {
							return {
								id: item.id_empleado,
								text: item.nombre,
								nro_identificacion: item.nro_identificacion,
								codigo: item.codigo
							};
						})
					};
				},
				cache: true
			},
			escapeMarkup: function(markup) { return markup; },
			templateResult: formatRepo
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		}).on("select2:opening", function(){
			$("#formato").removeAttr("tabindex", "-1");
		}).on("select2:close", function(){ 
			$("#formato").attr("tabindex", "-1");
		});

		$('#modal_id_causa_devolucion_patio').select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Causa ...',
			data: { id: 'modal_id_causa_devolucion_patio' },
			allowClear: true,
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		}).on("select2:opening", function(){
			$("#formato").removeAttr("tabindex", "-1");
		}).on("select2:close", function(){ 
			$("#formato").attr("tabindex", "-1");
		});
		$('#modal_id_causa_devolucion_patio').val(data.id_causa_devolucion_patio).trigger('change');

		$('#modal_solucion_novedad').select2({
			language: 'es',
			size: 'small',
			theme: "krajee",
			placeholder: 'Seleccione Solucións ...',
			data: { id: 'modal_solucion_novedad' },
			allowClear: true,
		}).on('select2:select', function() {
			// Acción cuando se selecciona un elemento
		}).on('select2:unselect', function() {
			// Acción cuando se deselecciona un elemento
		}).on("select2:opening", function(){
			$("#formato").removeAttr("tabindex", "-1");
		}).on("select2:close", function(){ 
			$("#formato").attr("tabindex", "-1");
		});
		$("#modal_solucion_novedad").val(data.id_solucion_novedad).trigger('change');
	}

	function RealizarEdicion(){
		if(!$('#formato #updateModalContent #modal_novedad').val()){
			$('#error_edicion_novedad label').html('<em>error! se debe digitar la novedad</em>');
			$('#error_edicion_novedad').removeClass('hide');
			$('#loading').addClass('hide');
			return false;
		}

		if(accion_ejecutar == 'solucionar'){
			if(!$('#formato #updateModalContent #modal_solucion_novedad').val()){
				$('#error_edicion_novedad label').html('<em>error! se debe seleccionar la solución novedad</em>');
				$('#error_edicion_novedad').removeClass('hide');
				$('#loading').addClass('hide');
				return false;
			}
		}

        $("#loading").removeClass("hide");
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fedicionnovedad'?>',
            type: 'post',
            dataType: "json",
            data: {
				'id_alistamiento': $('#formato #updateModalContent #modal_id_alistamiento').val(), 
				'novedad': $('#formato #updateModalContent #modal_novedad').val(),
				'observaciones': $('#formato #updateModalContent #modal_observaciones').val(),
				'id_subproceso': $('#formato #updateModalContent #modal_subproceso').val(),
				'solucion_novedad': $('#formato #updateModalContent #modal_solucion_novedad').val(),
				'id_sistema_gestor': $('#formato #updateModalContent #modal_id_sistema_gestor').val(),
				'id_empleado_atiende_novedad': $('#formato #updateModalContent #modal_id_empleado_atiende_novedad').val(),
				'id_causa_devolucion_patio': $('#formato #updateModalContent #modal_id_causa_devolucion_patio').val(),
				'accion': accion_ejecutar,
			},
            success: function (data) {console.log(data);
				$("#loading").addClass("hide");
                if(data.success == 1){
                    lanzaRespuesta(msj_desc, data);
					$('#formato').modal('hide');
                }else{
					$('#error_edicion_novedad label').html(data.msg);
					$('#error_edicion_novedad').removeClass('hide');
				}
            }
        });
	}

	// function gestionarNovedad(data){
		// var data = JSON.parse(Base64.decode(data));
 
        // $("#loading").removeClass("hide");
        // $.ajax({
            // url: '<?php // echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fsolucionarnovedad'?>',
            // type: 'post',
            // dataType: "json",
            // data: {
				// 'id_alistamiento': data.id_alistamiento, 
			// },
            // success: function (data) {console.log(data);
                // lanzaRespuesta(msj_desc, data);
				// $("#loading").addClass("hide");
				// $("#BtnCerrar").attr('onclick', "recargar()");
            // }
        // });
	// }

	function recargar(){
		$("#loading").removeClass("hide");
		location.reload(true);
	}

	function cambiarTitulo(obj){
		$.each(motivo_descarte, function( id, data ){
			$.each(data, function( index, value ){
				if(index == 'motivo' && value.id == obj){
					$('#titulo_observacion_descarte').html(value.titulo_notas);
				}
			});
		});
	}

    function Descartar(id_alistamiento){
		if(!$("#motivo").val()){
			$('#error').removeClass('hide');
			$('#loading').addClass('hide');
			return false;
		}	
		
        $("#loading").removeClass("hide");
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fdescartarnovedad'?>',
            type: 'post',
            dataType: "json",
            data: {
				'id_alistamiento': id_alistamiento, 
				'motivo': $('#motivo').val(),
				'notas_descarte': $('#notas_descarte').val(),
			},
            success: function (data) {console.log(data);
                if(data.success == 1){
                    $("#loading").addClass("hide");
                    lanzaRespuesta(msj_desc, data);
                }
            }
        });
    }

	function descargaExcel(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="revision" />' +
          '<input type="text" name="fuente" value="manto" />' +
          '<input type="text" name="id_area" value="<?=Yii::$app->params['id_area_gestion_activos']?>" />' +
          '<input type="text" name="parametros_busqueda" value="<?=base64_encode($parametros_busqueda);?>" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

    function descargaExcelDescartadas(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="novedadesdescartadas" />' +
          '<input type="text" name="id_area" value="<?=Yii::$app->params['id_area_gestion_activos']?>" />' +
		  '<input type="text" name="parametros_busqueda" value="<?=base64_encode($parametros_busqueda);?>" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

    function descargaExcelTodas(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="todasnovedades" />' +
          '<input type="text" name="id_area" value="<?=Yii::$app->params['id_area_gestion_activos']?>" />' +
		  '<input type="text" name="parametros_busqueda" value="<?=base64_encode($parametros_busqueda);?>" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }
</script>