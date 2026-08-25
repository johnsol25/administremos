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
	$botones_accion = '{view} ';
	if(isset($permisos[3]))
		$botones_accion.='{update} ';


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
						<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['salidaactivo'], ['class' => 'btn btn-default btn-sm']) ?>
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

                    <div class="col-md-12">
                        <?php
							echo GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
							'options' => ['id' => 'lista_salidas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                            'columns' => [
                                [
                                    'attribute' => 'codigo_documento',
									'headerOptions' => ['style' => 'white-space: normal; width: 80px; !important;'],
									'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return ($model['codigo_documento'])?$model['codigo_documento']:'';
                                    }
                                ],
                                [
									'attribute' => 'fecha_transaccion',
									'label' => 'fecha salida',
									'hAlign' => 'center',
									'headerOptions' => ['style' => 'white-space: normal; width: 110px; !important;'],
								],
                                [
                                    'attribute' => 'activo',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 100px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['activo'])?$model['activo']:'';
                                    }
                                ],
                                [
                                    'attribute' => 'orden_trabajo',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 100px; !important;'],
									'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return ($model['orden_trabajo'])?$model['orden_trabajo']:'';
                                    }
                                ],
								'observacion_transaccion',
                                [
                                    'attribute' => 'estado_control_activos',
                                    'vAlign' => 'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:15%; white-space: normal;'],
                                    'filterType' => GridView::FILTER_SELECT2,
                                    'filterWidgetOptions' => [
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['estadocontrolactivos'],
                                    'value' => function ($model) {
                                        $array = Yii::$app->params['estadocontrolactivos'];
                                        return $model['estado_control_activos']?$array[$model['estado_control_activos']]:'';
                                    }
                                ],
                                [
                                    'attribute' => 'motivo',
                                    'vAlign' => 'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:15%; white-space: normal;'],
                                    'filterType' => GridView::FILTER_SELECT2,
                                    'filterWidgetOptions' => [
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['array_motivo'],
                                    'value' => function ($model) {
                                        $array = Yii::$app->params['array_motivo'];
                                        return $model['motivo']?$array[$model['motivo']]:'';
                                        // return $model['estado_control_activos'];
                                    }
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions'=>[ 'style'=>'width: 70px;font-size:12px !important;'], 
                                    'template' => $botones_accion,
                                    'buttons' => [
                                        'view' => function ($url, $model) {
											return 
											Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
												[
												'id' => $key,
												'class'=>'text-black',
												'onclick' => "verDocumento(".$model['id_detalle_transaccion'].")",
												'data-toggle'=>'tooltip',
												'data-placement'=>'left',
												"data-html" => "true", 
												'title' => '<label> Ver salida activo</label>', 
												'style' => 'border:0; background:transparent',
											]);
										},
                                        'update' => function ($url, $model) {
											return 
											Html::button("<span class='glyphicon glyphicon-pencil'></span>",
												[
												'id' => $key,
												'class'=>'text-primary',
												'onclick' => "editarDocumento(".$model['id_detalle_transaccion'].")",
												'data-toggle'=>'tooltip',
												'data-placement'=>'left',
												"data-html" => "true", 
												'title' => '<label> Editar salida activo</label>', 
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
?>
<script type="text/javascript">
	var titulo_msj = '<label>Salida Activos</label>';
	var documento = <?php echo json_encode($documento_transaccion, JSON_FORCE_OBJECT)?>;
    $(function() {
		$('body').tooltip({selector: '[data-toggle="tooltip"]'});
    });

	function verDocumento(id_detalle_transaccion){
		$('#loading').removeClass('hide');
		setTimeout(function(){ CargarDocumento(id_detalle_transaccion, 'ver') }, 1);
	}

    function editarDocumento(id_detalle_transaccion){
		$('#loading').removeClass('hide');
		setTimeout(function(){ CargarDocumento(id_detalle_transaccion, 'editar') }, 1);
	}

	function CargarDocumento(id_detalle_transaccion, accion){
		$('#formato').modal('show');

		var documentos_transaccion = [];
		documentos_transaccion[0] = documento;
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fformatosactivo'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
                'd' : documentos_transaccion,
				'id_detalle_transaccion': id_detalle_transaccion,
				'accion' : accion, 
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
		  '<input type="text" name="modulo" value="listasalidasactivo" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>