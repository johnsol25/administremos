<?php
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

	use yii\helpers\Html;
	use yii\helpers\Url;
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
	$botones_accion = '{view_pnc} ';
	if(isset($permisos[3]))
		$botones_accion.='{update_pnc} ';

	$botones_accion.='{reporte_pnc} ';

	Yii::$app->params['estadocontrolactivos'] = $array_estadocontrolactivos;
	Yii::$app->params['array_motivo'] = $array_motivo;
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
						<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['pnc'], ['class' => 'btn btn-default btn-sm']) ?>
					
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Pnc', ['create_pnc'], ['class' => 'btn btn-default']);
                            }
                        ?>
					</p>

                    <div class="text-right col-md-12">
                        <table align="right" class="text-right">
							<tr>
								<td>
									<button type="button" onclick = 'descargaExcel()' class="btn btn-default btn-sm dropdown-toggle" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Exportar datos</label>" style="float: right"><i class="glyphicon glyphicon-export"></i> Exportar datos</button>
								</td>
							</tr>
						</table>
                    </div>

					<div class="row"></div>

                    <div class="col-md-12">
                        <?php
							echo GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
							'options' => ['id' => 'lista_pnc','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                            'columns' => [
                               [
                                    'attribute' => 'id_pnc_tarea',
                                    'vAlign' => 'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal; width: 80px; !important;'],
									'contentOptions' => ['style'=>'width: 80px; !important;'], 
                                ],
                                [
                                    'attribute' => 'fecha_pnc',
                                    'vAlign' => 'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal; width: 100px; !important;'],
									'contentOptions' => ['style'=>'width: 100px; !important;'], 
                                ],
                                [
                                    'attribute' => 'id_tarea',
                                    'vAlign' => 'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal; width: 100px; !important;'],
									'contentOptions' => ['style'=>'width: 100px; !important;'],
                                    'value' => function ($model) {
                                        return $model->id_tarea?$model->id_tarea:'';
                                    }
                                ],
                                [
                                    'attribute' => 'id_orden_trabajo',
                                    'vAlign' => 'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal; width: 100px; !important;'],
									'contentOptions' => ['style'=>'width: 100px; !important;'],
                                    'value' => function ($model) {
                                        return $model->id_orden_trabajo?$model->id_orden_trabajo:'';
                                    }
                                ],
                                [
                                    'attribute' => 'id_tarea_montaje',
                                    'vAlign' => 'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal; width: 100px; !important;'],
									'contentOptions' => ['style'=>'width: 100px; !important;'],
                                    'value' => function ($model) {
                                        return $model->id_tarea_montaje?$model->id_tarea_montaje:'';
                                    }
                                ],
                                [
                                    'attribute' => 'id_orden_trabajo_montaje',
                                    'vAlign' => 'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal; width: 100px; !important;'],
									'contentOptions' => ['style'=>'width: 100px; !important;'],
                                    'value' => function ($model) {
                                        return $model->id_orden_trabajo_montaje?$model->id_orden_trabajo_montaje:'';
                                    }
                                ],
                                [
                                    'attribute'=>'id_empleado',
                                    'label'=>'Empleado',
                                    'vAlign'=>'middle',
                                    'hAlign' => 'left',
                                    'value' => function ($model) {
                                        return TRIM($model->empleado->nombre).' '.TRIM($model->empleado->apellido);
                                    }
                                ],
                                [
                                    'label'=>'referencia Inteligente',
									'attribute' => 'id_parte',
                                    'vAlign'=>'middle',
                                    'hAlign' => 'left',
									'format' => 'raw',
                                    'value' => function ($model) {
                                        return TRIM($model->parte->referencia_inteligente);
                                    }
                                ],
                                [
									'attribute' => 'observacion_no_conformidad',
                                    'vAlign'=>'middle',
                                    'hAlign' => 'left',
                                ],
								[
									'attribute'=>'estado_evento',
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									'headerOptions' => ['style' => 'white-space: normal;font-size: '.Yii::$app->params['tamanio_letra_tabla'].';text-transform: '.Yii::$app->params['tipo_letra']],
									'filterType'=>GridView::FILTER_SELECT2,
									'filterWidgetOptions'=>[
										'options' => ['placeholder' => 'Buscar estado...'],
										'pluginOptions' => [
											'allowClear' => true
										],
									],
									'filter'=> Yii::$app->params['estado_evento'],
									'value' => function ($model) {
										return $model->cierrePncs[0]->id_estado_evento?Yii::$app->params['estado_evento'][$model->cierrePncs[0]->id_estado_evento]:'-';
									}
								],
								[
									'attribute'=>'pestañas_diligenciadas',
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									'headerOptions' => ['style' => 'white-space: normal;font-size: '.Yii::$app->params['tamanio_letra_tabla'].';text-transform: '.Yii::$app->params['tipo_letra']],
									'contentOptions' => ['style'=>'width: 100px !important; text-align: left;'],
									'filterType'=>GridView::FILTER_SELECT2,
									'filterWidgetOptions'=>[
										'options' => ['placeholder' => 'Buscar estado...'],
										'pluginOptions' => [
											'allowClear' => true
										],
									],
									'filter'=> Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa],
									'format' => 'raw',
									'value' => function ($model) {
										$pestanas[] = 1;
										if($model->envioGarantiaPncs[0]->id_envio_garantia_pnc){
											$pestanas[] = 2;
										}
										if($model->proveedorPncs[0]->id_proveedor_pnc){
											$pestanas[] = 3;
										}
										if($model->cierrePncs[0]->id_cierre_pnc){
											$pestanas[] = 4;
										}
										foreach($pestanas AS $values){
											$lista_pestanas.= "<br/>- ".Yii::$app->params['pestana_formulario_pnc'][Yii::$app->user->identity->id_empresa][$values];
										}
										return $lista_pestanas;
									}
								],
								// 'proceso',
								// 'activate',
								// 'fecha_creacion',
								// 'usuario_id',
                                [
                                    'class' => 'yii\grid\ActionColumn',
									'headerOptions' => ['style' => 'width: 50px; !important;'],
                                    'contentOptions'=>[ 'style'=>'width: 50px !important; font-size:14px !important;'], 
                                    'template' => $botones_accion,
                                    'buttons' => [
                                        'view_pnc' => function ($url, $model) {
                                            $url = explode('&id=',$url);
                                            $url = $url[0].'&id='.$model['id_pnc_tarea'];
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', $url, 
											[
												'data-toggle' => 'tooltip',
												'data-placement' => 'left',
												'data-html' => 'true',
												'title' => '<label>Ver Pnc</label>', 
												'style' => 'border:0; background:transparent',
											]);
                                        },
                                        'update_pnc' => function ($url, $model) {
                                            $url = explode('&id=',$url);
                                            $url = $url[0].'&id='.$model['id_pnc_tarea'];
                                            return Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, 
											[
												'data-toggle' => 'tooltip',
												'data-placement' => 'left',
												'data-html' => 'true',
												'title' => '<label>Editar Pnc</label>', 
												'style' => 'border:0; background:transparent',
                                            ]);
                                        },
										'reporte_pnc' => function ($url, $model, $key) {
											return 
											Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span>', 
												['pdfpnc'], 
												[
													'title' => '<label>Descargar formato pnc</label>',
													'data-toggle'=> 'tooltip',
													'data-html' => 'true',
													'data-method' => 'POST',
													'data-params' => ['id_pnc_tarea' => $model->id_pnc_tarea],
													'data-pjax' => '0',
												],
												['class' => 'btn btn-default']);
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


?>
<script type="text/javascript">
	var titulo_msj = '<label>Documento PNC</label>';
	var documento = <?php echo json_encode($documento_transaccion, JSON_FORCE_OBJECT)?>;
    $(function() {
		$('body').tooltip({selector: '[data-toggle="tooltip"]'});
    });

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="listadocumentospnc" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>