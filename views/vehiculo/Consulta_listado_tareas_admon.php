<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\ActiveForm;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use yii\data\ArrayDataProvider;
use kartik\widgets\DatePicker;
use yii\bootstrap\ButtonDropdown;
use kartik\widgets\FileInput;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Lista_tareas-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($id_estructura_arbol);
// echo "<pre>";print_r($tareas);
// echo "<pre>";print_r($permisos);
// die;

$CheckboxColumn = [];

$btn_exportar_todo = '';
// if(isset($permisos[21])){
    // $btn_exportar_todo = ['content' =>
							// Html::button('<i class="glyphicon glyphicon-export"></i> Exportar Todo', [
								// 'type' => 'button',
								// 'data-toggle'=>'tooltip',
								// 'data-html' => 'true',
								// 'data-placement'=>'bottom',
								// 'title' => '<label>Exportar datos de todos los activos</label>', 
								// 'class' => 'text-primary btn btn-default', 
								// 'onclick' => 'descargaExcel(0)'
							// ])
						// ];
// }

$btn_planeacion_masiva = '';
if(isset($permisos[83])){
	$btn_planeacion_masiva =  ['content' =>
		ButtonDropdown::widget([
			'label' => '<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Edición masiva tareas', // Texto del botón principal
			'encodeLabel' => false, // Para evitar que se escape el HTML
			// 'split' => true, // Mostrar un botón separado para el menú desplegable
			'dropdown' => [
				'items' => [
					[

						'label' => Html::tag('span', '', ['background'=>'#CCC','class' => 'glyphicon glyphicon-export']) . ' Descargar información',
						'encode' => false,
						'url' => 'javascript:descargaParaEdicionMasiva()',
						'linkOptions' => [
							'class' => '',
							'style' => 'color:#2e6da4;text-transform: '.Yii::$app->params['tipo_letra'].' !important;font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important;',
							'data' => [
								'html' => true, // Establecer el valor para data-html
								'toggle' => 'tooltip',
								'placement' => 'left',
								'title' => '<label>descargar datos para realizar edición masiva</label>', 
							],
						],
					],
					[
						'label' => Html::tag('span', '', ['class' => 'glyphicon glyphicon-import']) . ' Cargar información',
						'encode' => false,
						'url' => 'javascript:cargaParaEdicionMasiva()',
						'linkOptions' => [
							'class' => '',
							'style' => 'color:#4cae4c;text-transform: '.Yii::$app->params['tipo_letra'].' !important;font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important;',
							'data' => [
								'html' => true, // Establecer el valor para data-html
								'toggle' => 'tooltip',
								'placement' => 'left',
								'title' => '<label>Cargar datos para realizar edición masiva</label>', 
							],
						],
					],
				],
			],
			'options' => [
				'class' => 'text-primary btn btn-xs btn-default', // Clases CSS para el botón
			],
		   'containerOptions' => [
				'class' => '', // Clases CSS para el botón
				'data' => [
					'html' => true, // Establecer el valor para data-html
					'toggle' => 'tooltip',
					'placement' => 'top',
					'title' => '<label>Información para edición masiva tareas</label>', 
				],
		   ],
		])
	];
}

Yii::$app->params['estados_tarea'] = $estados_tarea;
?>

<style type="text/css">
	body{
		overflow-x: hidden;
	}

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    textarea {
        resize: none;
    }
	
    #modal_filtro .modal-body #divArbol {
        /*chrome*/
        max-height: calc(100vh - 300px);
        /*firefox*/
        height:calc(100vh - 300px);
        height:-moz-calc(100vh - 300px);
        height:-webkit-calc(100vh - 300px);
        overflow-y: auto;
    }

	#scroll-button-left{
		position: fixed;
		float: left;
		top:calc(100vh - 300px);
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
		top: calc(100vh - 300px);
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
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);

    echo "<div id='updateModalContent'></div>";

    Modal::end();

    // Modal arbol bodegas
    Modal::begin([
        'header'=>'<h5 class="text-success"><b>Taxonomía activos</b></h5>',
        'footer'=> '<button type = "button" id = "filtrar_tareas" class="btn btn-success">Realizar busqueda</button>',
        'id'=>'modal_filtro',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		?>
			<div class='row'>
				<div class='col-md-12 col-xs-12'>
					<div class="col-md-2"><label><b>activo/vehículo</b></label></div>
					<div class="col-md-10">
						<?php
							$array = [];
							foreach ($vehiculos_empresa as $key => $value) {
								foreach ($value as $key1 => $value1) {
									if($key1 <> 'nombre')
										$array[$value['nombre']] = $value1;
								}
							}

							// Si se filtro un activo
							if($id_activo){
								$array1 = $array;
								$array = [];
								foreach ($array1 as $key => $value) {
									$groupoption = $key;
									foreach($value AS $idactivo => $noactivo){
										if($idactivo == $id_activo){
											$array[$groupoption][$idactivo] = $noactivo;
										}
									}
								}
							}

							echo Select2::widget([
								'id' => 'activo',
								'name' => 'activo',
								'data' => $array,
								'language' => 'es',
								'value' => $id_activo,
								'options' => [
									'placeholder' => 'Seleccione vehículo/activo ...',
									'class' => 'requerido',
									'data-id' => 'Activo/vehículo',
								],
								'pluginOptions' => ['allowClear' => true],
								'pluginEvents' => [
								   "select2:select" => "function() {
										cargarArbol(this.value);
										$('#id_activo').val(this.value);
									}",
									"select2:unselect" => "function() {
										$('#id_activo').val('');
									}",
									"select2:opening" => "function() {
										$('#modal_filtro').removeAttr('tabindex', '-1');
									}",									
									"select2:close" => "function() {
										$('#modal_filtro').removeAttr('tabindex', '-1');
									}",
								]
							]);
						?>
					</div>
				</div>
			</div>

			<div class='row'><hr/></div>
		
			<div class='row'>
				<div class='col-md-12 col-xs-12'>
					<div class="col-md-2"><label><b>Digite busqueda</b></label></div>
					<div class='col-md-10 col-xs-12'>
						<input type="text" id="w1_q" value="" class="input form-control" placeholder = "ACTIVO A BUSCAR">
					</div>
				</div>
			</div><br/>
			<div class='row'>
				<div id = "divArbol" class='col-md-12 col-xs-12'>
					<?php
						$activo_aux = '';
						echo \yiidreamteam\jstree\JsTree::widget([
							'containerOptions' => [
								'id' => 'arbolFiltro',
								'class' => 'data-tree',
								'style' => 'font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important',
							],
							'jsOptions' => [
								'core' => [
									'multiple' => false,
									'data' => [
										'url' => Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftaxonomia_activo&id_activo='.$activo_aux,
										"dataType" => "json" // needed only if you do not supply JSON headers
									],
									'themes' => [
										"theme" => "default",
										'dots' => true,
										'icons' => true,
									],
								],
								"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
								// "checkbox" => ["three_state" => false], // Guarda esta del arbol de la ultima vez con plugin "state"
								// "plugins" => ["state", "checkbox", "search" ],
								"plugins" => ["state", "search" ],
							]
						]);
					?>
				</div>
			</div>
		<?php
    Modal::end();

	Modal::begin([
		'header'=>'<h4>CARGUE MASIVO</h4>',
		'footer'=>'
			<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
			<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Cargar Tareas</button>
			',
		'id'=> 'ModalImportacion',
		'size'=> 'modal-md',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		?>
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
			
			<?php if($objetos->ValidarAccesoDirecto('formato') == 'N'){?>
				<p style="">
					<label class="nota alert-danger text-left" style="padding: 5px;width:96% !important">
						<small>No tiene permiso para realizar la creación y aprobación de OTS.</small>
					</label>
				</p>
			<?php }?>

			<p>
				<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
			</p>
		<?php
	Modal::end();
?>
<body onload="removeObjGridView()">
	<div class = "container" id="container_panel">
		<div class="container">
			<?= $objetos->MenuPrincipal($array_menu);?>
		</div>
		<div class="wrapper">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
					<div class="panel-body">
						<div class="panel panel-default">
							<div class="panel-heading"><label>LISTA TAREAS</label></div>
							<div id="div_lista_tareas" class="panel-body">

								<p><?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['bconsultareadmon'], ['class' => 'btn  btn-default']) ?></p>

								<div class="row">
									<div class="col-md-12 hide">
										<?php ActiveForm::begin(['action' => 'index.php?r=vehiculo/consultareadmon', 'id' => 'consultareadmon', 'method' => 'post',]);?>
											<div class="col-md-2"><label>fecha inicio</label></div>
											<div class="col-md-2">
												<?php
													echo DatePicker::widget([
														'name' => 'fecha_inicio',
														'id' => 'fecha_inicio',
														// 'type' => DatePicker::TYPE_INPUT,
														'pickerButton' => false,
														// 'removeButton' => false,
														'options' => ['placeholder' => 'Desde'],
														'language' => 'es',
														'readonly' => true,
														'value' => $fecha_inicio,
														'pluginOptions' => [
															'format' => 'yyyy-mm-dd',
															'autoclose' => true,
															'todayHighlight' => true,
															'autoWidget' => true,
														],
														'pluginEvents' => [
														   "changeDate" => "function(e) {
																$('#fecha_fin').val('');
																$('#fecha_fin').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
															}"
														]
													]);
												?>
											</div>

											<div class="col-md-1 text-center"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span></div>
											<div class="col-md-2">
												<?php
													echo DatePicker::widget([
														'name' => 'fecha_fin',
														'id' => 'fecha_fin',
														// 'type' => DatePicker::TYPE_INPUT,
														'pickerButton' => false,
														// 'removeButton' => true,
														'options' => ['placeholder' => 'Hasta'],
														'language' => 'es',
														'readonly' => true,
														'value' => $fecha_fin,
														'pluginOptions' => [
															'format' => 'yyyy-mm-dd',
															'autoclose' => true,
															'todayHighlight' => true,
															'autoWidget' => true,
														],
														'pluginEvents' => [
														   "changeDate" => "function(e) {
															}"
														]
													]);
												?>
											</div>

											<input type="hidden" id="id_activo" name="id_activo" value="<?=$id_activo?>">
											<input type="hidden" id="id_estructura_arbol" name="id_estructura_arbol" value="<?=$id_estructura_arbol?>">
										<?php ActiveForm::end();?>
									</div>

									<div class="col-md-12 col-xs-12">
										<span id="scroll-button-left" class="img-thumbnail glyphicon glyphicon-triangle-left" data-toggle="tooltip" data-placement="right" data-html="true" title="<label><small>Haga click para desplazarse a la izquierda</small></label>" aria-hidden="true"></span>
										<span id="scroll-button-right" class="img-thumbnail glyphicon glyphicon-triangle-right" data-toggle="tooltip" data-placement="left" data-html="true" title="<label><small>Haga click para desplazarse a la derecha</small></label>"  aria-hidden="true"></span>
										<?php
											$gridColumns = [
												// 'id_tarea',
												// 'id_tarea_politica',
												// 'id_activo',
												'id_solicitud_trabajo',
												[
													'attribute' => 'codigo',
													'hAlign' => 'center',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 5%; white-space: normal;'], 
												],
												[
													'attribute' => 'parte',
													'hAlign' => 'left',
													'vAlign' => 'middle',
													'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'],
													'format' => 'raw',
													'value' => function ($model) {
														return $model['parte'];
													}
												],
												[
													'attribute' => 'tarea',
													'hAlign' => 'left',
													'vAlign' => 'middle',
													'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 200px; !important;'],
													'format' => 'raw',
													'value' => function ($model) {
														return $model['tarea'];
													}
												],												
												[
													'attribute' => 'codigo_extension',
													'hAlign' => 'center',
													'vAlign' => 'middle',
													'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 200px; !important;'],
													'format' => 'raw',
													'value' => function ($model) {
														return $model['codigo_extension'];
													}
												],
												// 'fecha_creacion',
												'fecha_propuesta',
												'fecha_inicio',
												'fecha_requerida',
												'mes_fecha_inicio',
												'dia_fecha_inicio',
												'nombre_dia',
												'modo_deteccion',
												'prioridad',
												'subproceso',
												'zona_maquina',
												[
													'attribute' => 'posible_responsable_daño',
													// 'hAlign' => 'center',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
												],
												[
													'attribute' => 'empleado',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
												],
												'tiempo_caracterizacion',
												[
													'attribute' => 'tiempo_planeacion',
													'hAlign' => 'center',
													'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'], 
													'value' => function ($model) {
														$hora = ((int)$model['tiempo_planeacion']<10)?'0'.(int)$model['tiempo_planeacion']:(int)$model['tiempo_planeacion'];
														$minutos = (($model['tiempo_planeacion'] - $hora)*60) < 10?'0'.round(($model['tiempo_planeacion'] - $hora)*60):round(($model['tiempo_planeacion'] - $hora)*60);
														$tiempo_plan = $hora.':'.$minutos;
														return ($model['tiempo_planeacion'])?$tiempo_plan:' - ';
													}
												],
												[
													'attribute' => 'tiempo_cierre',
													'hAlign' => 'center',
													'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'], 
													'value' => function ($model) {
														// Aunque el campo se llame tiempo ejecucion, esta consultando el tiempo de cierre
														$hora = ((int)$model['tiempo_cierre']<10)?'0'.(int)$model['tiempo_cierre']:(int)$model['tiempo_cierre'];
														$minutos = (($model['tiempo_cierre'] - $hora)*60) < 10?'0'.round(($model['tiempo_cierre'] - $hora)*60):round(($model['tiempo_cierre'] - $hora)*60);
														$tiempo_cier = $hora.':'.$minutos;
														return ($model['tiempo_cierre'])?$tiempo_cier:' - ';
													}
												],
												[
													'attribute' => 'observacion',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
												],
												[
													'attribute' => 'estado',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
													'filterType'=>GridView::FILTER_SELECT2,
													'filterWidgetOptions'=>[
														'options' => ['placeholder' => 'Buscar estado...'],
														'pluginOptions' => [
															'allowClear' => true
														],
													],
													'filter'=> Yii::$app->params['estados_tarea'],
												],
												[
													'attribute' => 'frecuencia',
													'vAlign' => 'middle',
												],
												[
													'attribute' => 'agrupacion_tarea',
													'vAlign' => 'middle',
												],
												[
													'attribute' => 'tipo_politica',
													'vAlign' => 'middle',
												],
												[
													'attribute' => 'politica',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
												],
												'valor_variable',
												'nro_revision',
												'nro_novedad',
												[
													'attribute' => 'novedad',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 30%; white-space: normal;'], 
												],
												[
													'attribute' => 'empleado_reporta_novedad',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 30%; white-space: normal;'], 
												],
												[
													'attribute' => 'observacion_novedad',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 30%; white-space: normal;'], 
												],
												'motivo_causa_parada',
												'solicitud_infomante',
												// 'id_estructura_arbol',
												[
													'attribute' => 'responsable',
													'vAlign' => 'middle',
													'format' => 'raw',
													'headerOptions' => ['style' => 'width: 30%; white-space: normal;'], 
												],
												'duracion',
												'usuario_creador',
												'id_tarea_solicitada',
												'fecha_solicitud_novedad',
												'estado_operatividad',
												[
													'class' => 'yii\grid\ActionColumn',
													'header' => '',
													'headerOptions' => ['style' => 'color:#337ab7'],
													'contentOptions'=>[ 'style'=>'width: 1%;font-size:13px !important;'], 
													'template' => '{ver}{reportar}',
													'buttons' => [
														'ver' => function ($url, $model, $key) {
															return 
															Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
																[
																'value'=> Url::to(['vehiculo/detalletarea', 'model' => $model]),
																'id' => $key,
																'class'=>'text-black',
																'onclick' => "f($key)",
																'data-toggle'=>'tooltip',
																'data-html' => 'true',
																'data-placement'=>'bottom',
																'title' => '<label>Ver tarea</label>', 
																'style' => 'border:0; background:transparent',
															]);
														},
														'reportar' => function ($url, $model, $key) {
															$key = '1'.$key;
															return 
															Html::button("<span class='text-danger glyphicon glyphicon-comment'></span>",
																[
																'value'=> Url::to(['vehiculo/observaciontarea', 'model' => $model]),
																'id' => $key,
																'class'=>'text-black',
																'onclick' => "f($key)",
																'data-toggle'=>'tooltip',
																'data-html' => 'true',
																'data-placement'=>'bottom',
																'title' => '<label>Agregar observación</label>', 
																'style' => 'border:0; background:transparent',
															]);
														},
													],
												],
											];

											$nombre_archivo = date('Y-m-d H.i.s').' -TAREAS SOLICITADAS A LOS ACTIVOS';
											echo GridView::widget([
												'dataProvider' => $dataProvider,
												'filterModel' => $searchModel,
												'options' => ['id' => 'tabla_tareas', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
												'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
												'columns' => $gridColumns,
												'pjax' => true,
												'panel' => [
													'beforeOptions' => ['class'=>'kv-panel-before'],
													'footer' => true,
													'heading' => false,
												],
												'toolbar' =>  [
													// '{toggleData}', // boton todo
													['content' =>
														Html::button('<i class="glyphicon glyphicon-filter"></i> Busqueda por taxonomía', [
															'type' => 'button',
															'data-toggle'=>'tooltip',
															'data-html' => 'true',
															'data-placement'=>'top',
															'title' => '<label>Busqueda por taxonomía</label>', 
															'class' => 'text-primary btn btn-primary', 
															'onclick' => 'Filtrar()'
														])
													],
													'{export}',
													['content' =>
														Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos consulta', [
															'type' => 'button', 
															'data-toggle'=>'tooltip',
															'data-html' => 'true',
															'data-placement'=>'top',
															'title' => '<label>Exportar datos consultados</label>', 
															'class' => 'text-primary btn btn-default', 
															'onclick' => 'descargaExcel(1)'
														])
													],
													$btn_exportar_todo,
													$btn_planeacion_masiva,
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
													'label' => 'Exportar datos página actual',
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
	</div>
</body>
<script type="text/javascript">
	var titulo_msj = '<label>CONSULTA TAREAS</label>';
	var scrollInterval;
	$(document).ready(function(){
		 $('[data-toggle="tooltip"]').tooltip()

		// Se ha realizado una consulta desde el arbol
		// if('<?=$id_estructura_arbol?>' == '')
			// Filtrar();

		$("#filtrar_tareas").click(function() {
			$("#modal_filtro").modal('hide');
			$('#loading').removeClass('hide');
			if($('#id_estructura_arbol').val().split(',').filter(Boolean).length > 0){
				if($('#id_estructura_arbol').val() == 'j1_1'){
					var data = [];
					data['success'] = 0;
					data['msg'] = '<label>Debe hacer una selección en el árbol para filtrar.</label>';
					lanzaRespuesta(titulo_msj, data);
					$('#loading').addClass('hide');
				}else{
					$("form:first").submit();
				}
			}else{
				var data = [];
				data['success'] = 0;
				data['msg'] = '<label>Debe elegir los activos para filtrar.</label>';
				lanzaRespuesta(titulo_msj, data);
				$('#loading').addClass('hide');
			}
		});

		// Busqueda en el arbol.
		var to = false;
		$('#w1_q').keyup(function () {
			if(to) { clearTimeout(to); }
			to = setTimeout(function () {
				var v = $('#w1_q').val();
				$('#arbolFiltro').jstree(true).search(v);
			}, 250);
		});
		
		// Listar bodegas seleccionadas a mostrar
		$('#arbolFiltro').on('changed.jstree', function (e, data) {
			var  r = [];
			// Capturar los id de los nodos activos
			if(data.node && data.node.state.disabled == false){
				r.push(data.selected);
			}

			// Se ha realizado una consulta desde el arbol
			if(r.length > 0)
				$('#id_estructura_arbol').val(r.join(','));
		});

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
	});

	// Función para hacer scroll hacia arriba
	function FscrollLeft() {
		$('#tabla_tareas-container').animate({ scrollLeft: '-=30' }, 10);
		// $("#tabla_tareas-container").scrollLeft($("#tabla_tareas-container").scrollLeft() - 50); // Cambia 50 a la cantidad que desees
	}

	// Función para hacer scroll hacia abajo
	function FscrollRight() {
		$('#tabla_tareas-container').animate({ scrollLeft: '+=30' }, 50);
		// $("#tabla_tareas-container").scrollLeft($("#tabla_tareas-container").scrollLeft() + 50); // Cambia 50 a la cantidad que desees
	}

	/*
	** Se elimina capaa que revienta la vista de la tabla
	*/
	function removeObjGridView(){
		$('#loading').addClass('hide');
		$('div.rc-handle-container').remove();
	}

	function Filtrar() {
		$("#modal_filtro").modal('show');

		// Se ha realizado una consulta desde el arbol
		if('<?=$id_activo?>' != '')
			cargarArbol('<?=$id_activo?>')

	}

	function cargarArbol(id_activo){
		$('#loading').removeClass('hide');
		var oTree = $('#arbolFiltro').jstree(true);
		oTree.settings.core.data = {
			'url' : '<?=Yii::$app->request->baseUrl?>'+'/index.php?r=vehiculo%2Ftaxonomia_activo',
			'dataType' : 'json',
			'data' : function (node) {
				return { id_activo: id_activo };
			}
		};
		oTree.refresh();
		$('#loading').addClass('hide');
	}

	function descargaExcel(modo){
		// alert($("#tabla_tareas-container > table > tbody > tr").length);
		var lista_filtros = '';
		if(modo == 1){
			$("#tabla_tareas-filters input, #tabla_tareas-filters select").each(function(){
				// console.log(this);
				if(this.value)
					lista_filtros+=this.name+' = '+this.value+"&";
			});

			// Si no hay registro en la tabla debe exportar nada por lo cual se asigna una consulta que devuelva vacio
			if($("#tabla_tareas-container > table > tbody > tr").length < 1){
				lista_filtros+="codigo = ''"
			}
		}

		// if('<?=$id_estructura_arbol?>' == '' &&  modo == 1){
			// var data = [];
			// data['success'] = 0;
			// data['msg'] = '<label>Debe elegir el activo para filtrar.</label>';
			// lanzaRespuesta(titulo_msj, data);
			// return false;
		// }

		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="tareassolicitadasactivos" />' +
		  '<input type="text" name="ver_preventivas" value="<?=$permisos[19]?>" />' +
		  '<input type="text" name="ver_cerradas" value="<?=$permisos[25]?>" />' +
		  '<input type="text" name="activo" value="'+$('#id_activo').val()+'" />' +
		  '<input type="text" name="modo" value="'+modo+'" />' +
		  '<input type="text" name="estructura_arbol" value="<?=$id_estructura_arbol?>" />' +
		  '<input type="text" name="fecha_inicial" value="'+$('#fecha_inicio').val()+'" />' +
		  '<input type="text" name="fecha_final" value="'+$('#fecha_fin').val()+'" />' +
		  '<input type="text" name="filtros" value="'+lista_filtros+'" />' +
		  '<input type="text" name="condicion_bavanzada" value="'+'<?=$condicion_bavanzada?>'+'" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}

	function descargaParaEdicionMasiva(){
		// alert($("#tabla_tareas-container > table > tbody > tr").length);
		var lista_filtros = '';
		$("#tabla_tareas-filters input, #tabla_tareas-filters select").each(function(){
			// console.log(this);
			if(this.value)
				lista_filtros+=this.name+' = '+this.value+"&";
		});

		// Si no hay registro en la tabla debe exportar nada por lo cual se asigna una consulta que devuelva vacio
		if($("#tabla_tareas-container > table > tbody > tr").length < 1){
			lista_filtros+="codigo = ''"
		}

		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="tareasedicionmasiva" />' +
		  '<input type="text" name="ver_preventivas" value="<?=$permisos[19]?>" />' +
		  '<input type="text" name="ver_cerradas" value="<?=$permisos[25]?>" />' +
		  '<input type="text" name="activo" value="'+$('#id_activo').val()+'" />' +
		  '<input type="text" name="estructura_arbol" value="<?=$id_estructura_arbol?>" />' +
		  '<input type="text" name="fecha_inicial" value="'+$('#fecha_inicio').val()+'" />' +
		  '<input type="text" name="fecha_final" value="'+$('#fecha_fin').val()+'" />' +
		  '<input type="text" name="filtros" value="'+lista_filtros+'" />' +
		  '<input type="text" name="condicion_bavanzada" value="'+'<?=$condicion_bavanzada?>'+'" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}

	function Descartar(tarea){
		var msg = '<label>¿Realmente desea enviar la tarea <em class="text-danger">"'+tarea.tarea+'"</em> a la lista de tareas pendientes?</label>';
		msg+= "<p><p/>";
		msg+= "<table width = '100%'><tr><th width = '20%'><label>Motivo: </label></th>";
		msg+= "<td width = '80%'><select id='id_motivo_descarte' name='id_motivo_descarte'></select></td></tr>";
		msg+= "</table>";
		msg+= "<div id = 'error' class='alert alert-danger hide'><label style = 'font-size: 0.6em !important'><em>error! se debe elegir un motivo por el cual descarta la tarea.</em></label></div>";

		lanzaConfirmacion(titulo_msj, msg, "FDescartar("+tarea.id_solicitud_trabajo+','+tarea.id_tarea+")");

		$.each(array_motivo_descarte, function (i,v) {
			$("#id_motivo_descarte").append(new Option(v, i));
		});

		$("#id_motivo_descarte").select2({
			'placeholder': 'Seleccione ...',
			'allowClear': true,
			'theme': "krajee",
		}).on("select2:select", function(e) {
			$('#error').addClass('hide');
		}).on("select2:unselect", function(e) {
			$('#error').removeClass('hide');
		}).on("select2:opening", function(){
			$("#myModal").removeAttr("tabindex", "-1");
		}).on("select2:close", function(){ 
			$("#myModal").attr("tabindex", "-1");
		});
		
		$("#id_motivo_descarte").val('').trigger('change');
	}

	function FDescartar(id_orden_trabajo, id_tarea){
		if(!$("#id_motivo_descarte").val()){
			$('#error').removeClass('hide');
			return false;
		}

		$('#loading').removeClass('hide');
		setTimeout(function(){
			// Guardar información
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fdescartartareasolicitadactivos'?>',
				type: 'post',
				async: false,
				dataType: "json",
				// cache: false,
				// contentType: false,
				// processData: false,
				data : {'id_orden_trabajo' : id_orden_trabajo, 'id_tarea' : id_tarea, 'id_motivo_descarte' : $('#id_motivo_descarte').val()},
				beforeSend: function() {
					// sleep(90);
					$('#loading').removeClass('hide');
				},
				success: function (data) { // console.log('respuesta', data)
					$("#loading").addClass("hide");
					lanzaRespuesta(titulo_msj, data, false);

					if(data.success == 1){
						$("#BtnCerrar").attr('onclick', 'location.reload()');
					}
				}
			});
		}, 1);
	}

	function cargaParaEdicionMasiva(){
		$('#ModalImportacion').modal('show');
	}

    function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#loading').addClass('hide');
		$('#errormasivo').addClass('hide');

		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información de las tareas.</label>');
            $('#errormasivo').removeClass('hide');
			$btn.button('reset');
			$('#loading').addClass('hide');
			event.preventDefault();
		}

        var fileInput = document.getElementById('file');
        var file = fileInput.files[0];
        if (file) {
            var formData = new FormData();
            formData.append('file', file);
			$('#loading').removeClass('hide');

			setTimeout(function(){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardaplaneacionmasivatareas'?>',
					type: 'POST',
					dataType: "json",
					processData: false,
					contentType: false,
					async: false,
					data: formData,
					success: function(response) {
						// console.log('¡Archivo enviado correctamente! ', response);
						$('#loading').addClass('hide');
						var data = [];
						data['success'] = response.success;

						if(response.success == 0){
							var msg = '<label>A continuación se describen los errores presentados al intentar subir el archivo</label>';
							console.log('¡Archivo enviado correctamente! ', response.msg);
							$.each(response.msg, function( index, value ) {
								msg+= '<label class="text-danger"><li><small>'+value+'</small></li></label>';
							});
							data['msg'] = msg;
						} else {
							data['msg'] = '<label>'+response.msg+'</label>';
						}

						$('#ModalImportacion').modal('hide');
						
						lanzaRespuesta('<label>Importación edición masiva tareas</label>', data);
						$(btn).button('reset');
						$('#ModalImportacion #file').val(null).trigger('change');
					},
					error: function(xhr, status, error) {
						console.log('Error al enviar el archivo:', error);
						// Maneja el error de alguna manera
					}
				});
			}, 20);
		}
	}
</script>