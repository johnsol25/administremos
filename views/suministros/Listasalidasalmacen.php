<?php
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use yii\widgets\ActiveForm;
	use kartik\select2\Select2;
	
	use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid

	use yii\data\ArrayDataProvider;
	use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker

	// use yii\helpers\Url;
	// use kartik\sortable\Sortable;
	// use kartik\widgets\FileInput;

	/* @var $this yii\web\View */
	/* @var $searchModel app\models\ParteSearch */
	/* @var $dataProvider yii\data\ActiveDataProvider */
	if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
		Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-activo-vehiculos");
		Yii::$app->response->redirect(Url::to(['site/logout'], true));
	}

	$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
	$array_modulos = Yii::$app->user->identity->menu;
	unset($array_modulos[$id_modulo]);
	$this->title = $modulo;
	$this->params['breadcrumbs'][] = $this->title;

	use app\controllers\FuncionesController; 
	$objetos = new FuncionesController();
	// echo "<pre>";print_r($permisos);die;
	$botones_accion = '{view} ';
	if(isset($permisos[3]))
		$botones_accion.='{update} ';




// echo "<pre>";print_r($importaciondocumentos);die;


?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
	
	#form_individual #bodyExistencias input
	{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
	}

	#TblMarcas td{
		vertical-align: middle;
	}
	
	#TblMarcas td input{
		width: 90%;
	}
	
	.asterisco_oblig{
		position: relative;
		float: right;
		top: -20px;
		right: -3px;
	}
	
    #formato .modal-footer{
        min-height: calc(100vh - 50px);
        max-height: calc(100vh - 0px);
        overflow-y: auto;
    }

	#formato .modal-dialog{
		width: auto;
		max-width: 90%;
	}

	#Lista_ots .modal-dialog{
		width: auto;
		max-width: 85%;
		min-height: 400px;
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
						<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['salidaalmacen'], ['class' => 'btn btn-default btn-sm']) ?>
					</p>

                    <div class="text-right col-md-12">
                        <table align="right" class="text-right">
							<tr>
								<td>
									<?php 
										if(isset($permisos[2])){
											echo Html::button('<i class="glyphicon glyphicon-file"></i> Crear Salida almacén', [
												'id' => 'masiva', 
												'type' => 'button', 
												'class' => 'text-primary btn btn-primary',
												"data-toggle" => "tooltip", 
												"data-placement" => "top", 
												"data-html" => "true", 
												"data-original-title" => "<label>Crear nueva salida almacén</label>",
												'onclick' => "$('#loading').removeClass('hide');setTimeout(function(){crearDocumento()}, 3);"
											]);
										}
									?>
								</td>
								<?php if(isset(Yii::$app->params['consumo_ws_siesa'])){?>
									<td>&nbsp;</td>
									<td>
										<form method="post" id="formulario">
											<button type="submit" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Importar información sistema integrado</label>" style="float: right"><i class="glyphicon glyphicon-import"></i> Importar Salidas</button>
										</form>
									</td>
								<?php }?>
								<td>&nbsp;</td>
								<td>
									<button type="button" onclick = 'descargaExcel()' class="btn btn-default btn-sm dropdown-toggle" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Exportar datos</label>" style="float: right"><i class="glyphicon glyphicon-export"></i> Exportar datos</button>
								</td>
							</tr>
						</table>
                    </div>

                    <div class="col-md-12">
                        <?php
							echo GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
							'options' => ['id' => 'lista_salidas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                            'columns' => [
                                [
									// 'label' => 'código documento',
                                    'attribute' => 'codigo_documento',
									'headerOptions' => ['style' => 'white-space: normal; width: 80px; !important;'],
									'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return ($model['codigo_documento'])?$model['codigo_documento']:'';
                                    }
                                ],
                                [
									'attribute' => 'fecha_transaccion',
									'label' => 'fecha solicitud',
									'hAlign' => 'center',
									'headerOptions' => ['style' => 'white-space: normal; width: 110px; !important;'],
								],
                                [
									// 'label' => 'Activo',
                                    'attribute' => 'activo',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 100px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['activo'])?$model['activo']:'';
                                    }
                                ],
                                [
                                    'attribute' => 'orden_trabajo_id',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 100px; !important;'],
									'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return ($model['orden_trabajo_id'])?$model['orden_trabajo_id']:'';
                                    }
                                ],
								'observacion_transaccion',
                                [
                                    'attribute' => 'consecutivo_alterno',
									'headerOptions' => ['style' => 'white-space: normal; width: 80px; !important;'],
									'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return ($model['consecutivo_alterno'])?$model['consecutivo_alterno']:'';
                                    }
                                ],
                                [
                                    'attribute' => 'documento_padre',
									'headerOptions' => ['style' => 'white-space: normal; width: 100px; !important;'],
									'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return ($model['documento_padre'])?$model['documento_padre']:'';
                                    }
                                ],
                                [
                                    'attribute'=> 'aprobacion_documento',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> [1=>'Aprobada', '2' => 'desaprobada'],
                                    'value' => function ($model) {
                                        return ($model['aprobacion_documento'] == 1)?'Aprobada':'Desaprobada';
                                    }
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                    'template' => $botones_accion,
                                    'buttons' => [
                                        'view' => function ($url, $model) {
											return 
											Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
												[
												'id' => $key,
												'class'=>'text-black',
												'onclick' => "verDocumento(".$model['id_detalle_transaccion_parte'].")",
												'data-toggle'=>'tooltip',
												'data-placement'=>'left',
												"data-html" => "true", 
												'title' => '<label> Ver salida almacén</label>', 
												'style' => 'border:0; background:transparent',
											]);
										},
                                        'update' => function ($url, $model) {
											return 
											Html::button("<span class='glyphicon glyphicon-pencil'></span>",
												[
												'id' => $key,
												'class'=>'text-primary',
												'onclick' => "editarDocumento(".$model['id_detalle_transaccion_parte'].")",
												'data-toggle'=>'tooltip',
												'data-placement'=>'left',
												"data-html" => "true", 
												'title' => '<label> Editar salida almacén</label>', 
												'style' => 'border:0; background:transparent',
											]);
										},
                                    ],
                                ],
                            ],
							'pjax' => true,
                        ]); 
						?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();

	// Modal para documentos transaccion
    Modal::begin([
        'header'=>'DOCUMENTO TRANSACCIÓN',
        'footer'=> '',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false, 'class' => 'modal'],
    ]);
    Modal::end();
	
	
    //Modal para lista ots
    Modal::begin([
        'header'=>'<h5><b>LISTA ÓRDENES TRABAJO</b></h5>',
        'footer'=>'<div class="col-md-11"></div><div class="col-md-1 text-right"><label><button id="Cancelar" name="Cancelar" class="btn btn-xs btn-default">Cancelar</button></label></div>',
        'id'=>'Lista_ots',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		$campos_no_mostrar = array('id_politica','fecha_creacion','id_estado','id_empleados', 'documentos','repuestos','orden_compra');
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
					if($searchAttribute == 'fecha_inicio' || $searchAttribute == 'fecha_fin'){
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

		$nombre_archivo = date('Y-m-d').'-LISTA ORDENES DE TRABAJO PLANEACIÓN';
		\yii\widgets\Pjax::begin(['id' => 'table_tarea', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
		echo GridView::widget([
			'dataProvider' => new ArrayDataProvider([
				'allModels' => $items,
				'sort' => [
					'attributes' => $searchAttributes,
				],
				'pagination' => [
					'pageSize' => 5,
				],
			]),
			'filterModel' => $searchModel,
			'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
			'columns' => array_merge(
				$searchColumns, [
				[
					'class' => 'yii\grid\RadioButtonColumn',
					'radioOptions' => function ($model) {
						return [
							'id'=>"chk_".$model['id_orden_trabajo'], 
							'data-toggle'=> 'tooltip',
							'data-html' => 'true',
							'data-placement'=> 'bottom',
							'title' => '<label>Elegir Orden</label>',
							'onclick' => 'ponerDato(this)',
						];
					}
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
				// '{export}',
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
			'persistResize' => false,
			'responsiveWrap' => false,
		]);
		\yii\widgets\Pjax::end();
    Modal::end();

	$importaciondocumentos = !empty($importaciondocumentos)?$importaciondocumentos:"''";
?>
<script type="text/javascript">
	var titulo_msj = '<label>Salida Almacén</label>';
	var documento = <?php echo json_encode($documento_transaccion, JSON_FORCE_OBJECT)?>;
	var importaciondocumentos = <?=$importaciondocumentos?>;
    $(function() {
		$('body').tooltip({selector: '[data-toggle="tooltip"]'});
		
		if(importaciondocumentos)
			lanzaRespuesta(titulo_msj, importaciondocumentos, false);	
    });

	function crearDocumento(){
        $('#myModal').modal('hide');
        $("#formato").modal('show');
		
		var documentos_transaccion = [];
		documentos_transaccion[0] = documento;
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fformatos'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
                'd' : documentos_transaccion,
				'permisos' : <?=json_encode($array_menu[$id_modulo]['opciones'][$id_elemento_menu]['permisos'])?>,
                // 'v' : $("#lista_vehiculos option:selected").text(),
                // 'a' : array_data_mov['nom_activo'],
                // 'bo' : {'id' : array_data_mov['id_origen'], 'nombre': array_data_mov['nom_origen']},
                // 'bd' : {'id' : array_data_mov['id_destino'], 'nombre': array_data_mov['nom_destino']},
				// 'id_v': $("#lista_vehiculos option:selected").val()
            },
            success: function (data) {
				$('#loading').addClass('hide');
                $('#formato > div > div > div.modal-footer').append("<div id='ModalContent'></div>");
                $('#formato').modal('show').find('#ModalContent').html(data);
                $('#formato > div > div > div.modal-body').remove();
                $('#formato > div > div > div.modal-header').remove();
            }
        });
	}

    function verDocumento(id_detalle_transaccion_parte){
		$('#loading').removeClass('hide');
		setTimeout(function(){ CargarDocumento(id_detalle_transaccion_parte, 'ver') }, 1);
	}

    function editarDocumento(id_detalle_transaccion_parte){
		$('#loading').removeClass('hide');
		setTimeout(function(){ CargarDocumento(id_detalle_transaccion_parte, 'editar') }, 1);
	}

	function CargarDocumento(id_detalle_transaccion_parte, accion){
		$('#formato').modal('show');
		
		var documentos_transaccion = [];
		documentos_transaccion[0] = documento;
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fformatos'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
                'd' : documentos_transaccion,
				'id_detalle_transaccion_parte': id_detalle_transaccion_parte,
				'accion' : accion, 
				'permisos' : <?=json_encode($array_menu[$id_modulo]['opciones'][$id_elemento_menu]['permisos'])?>,
            },
            success: function (data) {
				$('#loading').addClass('hide');
				
                $('#formato > div > div > div.modal-footer').append("<div id='ModalContent'></div>");
                $('#formato').modal('show').find('#ModalContent').html(data);
                $('#formato > div > div > div.modal-body').remove();
                $('#formato > div > div > div.modal-header').remove();
            }
        });
	}

	function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="listarequisiciones" />' +
      '<input type="text" name="tipo" value="10" />' +
      '<input type="text" name="datos" value="'+ '<?=base64_encode(json_encode($datos, JSON_FORCE_OBJECT))?>' +'" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>