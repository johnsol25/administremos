<?php
    if(!isset(Yii::$app->user->identity)){
        Yii::$app->user->logout();
        Yii::$app->urlManager->createUrl(['site/login']);
    }
    if($envio != true){
        Yii::$app->user->logout();
        Yii::$app->urlManager->createUrl(['site/login']);
    }

    use yii\widgets\ActiveForm;
    use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
    use yii\data\ArrayDataProvider;
    use kartik\widgets\DatePicker;
    use yii\helpers\Html;
    use yii\helpers\Url;
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\bootstrap\Modal;
    use app\models\Consultas;
	
	$agregar = '';
	if($permisos[2]){
		$agregar = ['content' =>
			Html::a('<i class="glyphicon glyphicon-file"></i> solicitar', ['formulariotareasrrhh'], 
			[
				'class' => 'btn btn-primary',
				'data-toggle' => 'tooltip',
				'data-placement' => 'top',
				'data-html' => 'true',
				'title' => '<label>Solicitar tarea para un activo</label>',
			])
		];
	}

	$botones = '{ver}&nbsp';
	if($permisos[27]){
		$botones.= '{duplicar}&nbsp';
	}	
	
	if($permisos[3]){
		$botones.= '{edicion}&nbsp';
	}

	if($permisos[22]){
		$botones.= '{descartar}';
	}

	if($permisos[58]){
		$botones.= '{descartarpreventivas}';
	}

	echo Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> <label>Busqueda Tarea</label>', [$metodo], ['class' => 'btn btn-default btn-xs']);

	use app\controllers\FuncionesController; 
	$objetos = new FuncionesController();
	$acceso_valido = $objetos->ValidarAccesoDirecto('formatorrhh');
	if($acceso_valido == 'S'){
		echo '&nbsp';
		echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Solicitud OT</label>', ['formatorrhh'], ['class' => 'btn btn-default btn-xs']);
	}

	$tareas = (new Consultas)->tareas_pendientes($id_tarea=null, $filtro);
	
// echo "<pre>";print_r($tareas);die('---------');
	
    $campos_no_mostrar = array('id_solicitud_trabajo', 'id_tarea_politica', 'id_tarea','id_activo','clase_activo','accion','complemento','id_prioridad','id_subproceso','zona_maquina','id_sintoma','sintoma','id_causa_basica', 'causa_basica', 'id_politica', 'id_responsable','id_zona_maquina','oficio','fecha_creacion','modo_deteccion','id_alistamiento');
    $searchAttributes = [];
    $searchModel = [];
    $searchColumns = [];
    ActiveForm::begin(['action' => 'index.php?r=humano/preventivo', 'id' => 'preventivo', 'method' => 'get',]);
        if(isset($tareas[0])){
            foreach ($tareas[0] as $key => $value) {
                $searchAttributes[]=$key;
            }

            foreach ($searchAttributes as $searchAttribute) {
                $filterName = $searchAttribute;
                $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                $searchModel[$searchAttribute] = $filterValue;

                $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text"';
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
					if($searchAttribute == 'activo'){
						$searchColumns[] = [
							'label' => 'empleado',
							'attribute' => $searchAttribute,
							'filter' => $filer,
							'value' => $searchAttribute,
							'headerOptions' => ['style' => 'white-space: normal;'],
						];

					}else{
						$searchColumns[] = [
							'attribute' => $searchAttribute,
							'filter' => $filer,
							'value' => $searchAttribute,
							'headerOptions' => ['style' => 'white-space: normal;'],
						];
					}
                }
                
                $tareas = array_filter($tareas, function($item) use (&$filterValue, &$searchAttribute) {
                    return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                });
            }
        }
    ActiveForm::end();
    $nombre_archivo = 'TAREAS MANTENIMIENTO PENDIENTES';
    echo GridView::widget([
        'dataProvider' => new ArrayDataProvider([
            'allModels' => $tareas,
            'sort' => [
                'attributes' => $searchAttributes,
            ],
            'pagination' => [
                'pageSize' => 10,
            ],
        ]),
        'filterModel' => $searchModel,
		'options' => ['id'=> 'tabla_partes', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
        'columns' => array_merge(
            $searchColumns, [
            [
                'class' => 'yii\grid\ActionColumn',
                'header' => '',
                'headerOptions' => ['style' => 'color:#337ab7'],
				'contentOptions'=>[ 'style'=>'width:1%;font-size:13px !important;text-align: center;'], 
                'template' => $botones,
                'buttons' => [
                    'ver' => function ($url, $model, $key) {
                        return 
                        Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                            [
                            'value'=> Url::to(['humano/detalletarearrhh', 'model' => $model,]),
                            'id' => $key,
                            'class'=>'text-black',
                            'onclick' => "f($key)",
                            'data-toggle'=>'tooltip',
                            'data-placement'=>'bottom',
							'data-html' => 'true',
                            'title' => '<label>Ver tarea</label>', 
                            'style' => 'border:0; background:transparent',
                        ]);
                    },
                    'edicion' => function ($url, $model, $key) {
                        $data = json_encode($model);
                        return
                        Html::a(
                            '<span class="glyphicon glyphicon-pencil"></span>',
                            ['formulariotareasrrhh'],
                            [
                                'data-pjax' => '0',
                                'data-method' => 'post',
                                'data-params' => $data,
								'data-toggle' => 'tooltip',
								'data-placement' => 'bottom',
								'data-html' => 'true',
                                'title' => '<label>Editar tarea</label>',
                        ]);
                    },
					'duplicar' => function ($url, $model, $key) {
                        $data = json_encode($model);
                        return
                        Html::a(
                            '<span class="glyphicon glyphicon-plus-sign"></span>',
                            ['formularioduplicartarearrhh'],
                            [
                                'data-pjax' => '0',
                                'data-method' => 'post',
                                'data-params' => $data,
								'data-toggle' => 'tooltip',
								'data-placement' => 'bottom',
								'data-html' => 'true',
                                'title' => '<label>duplicar tarea</label>',
                        ]);
					},
					'descartar' => function ($url, $model, $key) {
						if($model['id_politica'] == 3){
							return 
							Html::button("<span class='glyphicon glyphicon-remove-circle text-danger'></span>",
								[
								'id' => $key,
								'class'=>'text-black',
								'onclick' => "descartarTarea($model[id_tarea])",
								'data-toggle'=>'tooltip',
								'data-placement'=>'bottom',
								'data-html' => 'true',
								'title' => '<label>Descartar tarea</label>', 
								'style' => 'border:0; background:transparent',
							]);
						}
					},
					'descartarpreventivas' => function ($url, $model, $key) {
						if($model['id_politica'] != 3){						
							$key = '11'.$key;
							return 
							Html::button("<span class='glyphicon glyphicon-remove-circle text-danger'></span>",
								[
								'id' => $key,
								'class'=>'text-black',
								'onclick' => "descartarTarea($model[id_tarea])",
								'data-toggle'=>'tooltip',
								'data-placement'=>'bottom',
								'data-html' => 'true',
								'title' => '<label>Descartar tarea</label>', 
								'style' => 'border:0; background:transparent',
							]);
						}
					},
                ],
            ],
            // [
                // 'class' => '\kartik\grid\CheckboxColumn',
                // 'checkboxOptions'=>function ($model, $key, $index){
                    // return [
                        // 'id'=>"chk_$model[id_tarea]",
						// 'data-toggle' => 'tooltip',
						// 'data-placement' => 'bottom',
						// 'data-html' => 'true',
                        // 'title' => '<label>Marcar tarea</label>', 
                        // 'data-model'=> $model,
                    // ];
                // },
            // ],
        ]),
        'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
        // 'pjax' => true,
        'panel' => [
            'beforeOptions' => ['class'=>'kv-panel-before'],
            'footer' => true,
            'heading' => false,
        ],
        'toolbar' =>  [
            $agregar,
            // '{toggleData}',
            '{export}',
			['content' => Html::button('<i class="glyphicon glyphicon-export"></i> Exportar descartadas', ['type' => 'button', 'title' => 'Exportar tareas descartadas', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'onclick' => 'descargaExcelDescartadas()'])
			]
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


	//Modal para lista de causas para la parada de la tarea
    Modal::begin([
        'header'=>'<h4>DESCARTAR TAREA</h4>',
        'footer'=>'<button class="btn btn-default" data-dismiss="modal">Cancelar</button><button class="btn btn-primary fpararTa" value="">Guardar</button>',
        'id'=>'ModalDescartarTarea',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		?>
		<table width = '100%'><tr>
			<th width = "20%"><label><b>causa descarte</b><label></th>
			<td>
				<!--
				<textarea id = "causadescarte" name = "causadescarte" class="form-control"></textarea>
				-->
				<?php
					echo Select2::widget([
						'id' => 'causadescarte',
						'name' => 'causadescarte',
						'data' => Yii::$app->params['motivo_descarte_tarea'],
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione ...',
							'data-id' => 'causadescarte',
							'style' => 'width: 100%',
							'class' => 'requerido',
						],
						'pluginOptions' => ['allowClear' => true],
						'pluginEvents' => [
							"select2:select" => "function() {
							}",
							"select2:unselect" => "function() {
							}",
							"select2:opening" => "function() {
								// Si se carga desde el modulo control activos
								$('#ModalDescartarTarea').removeAttr('tabindex', '-1');
							}",
							"select2:close" => "function() {
								// Si se carga desde el modulo control activos
								$('#ModalDescartarTarea').removeAttr('tabindex', '-1');
							}",
						]
					]);
				?>
			</td>
		</tr>
		<tr><td colspan = "2"><br/><div id = "errorcausadescarte" class="alert alert-danger hide" role="alert"></div></td></tr>
		</table>
		<input type = "hidden" id = "id_tarea" name = "id_tarea">
		<?php
    Modal::end();
?>
<script type="text/javascript">
var title = 'LISTA TAREAS PENDIENTES';
var array_empleados = [];
$(document).ready(function(){
	// DESCARTAR TAREA
	$(".fpararTa").click(function() {
		$('#loading').removeClass('hide');
		var $btn = $('.fpararTa').button('loading');
		
		if(!$('#causadescarte').val()){
			$('#errorcausadescarte').html('<em><b>Error!</b></em> Digite la causa la cual descarta la tarea');
			$('#errorcausadescarte').removeClass('hide');
			$('#loading').addClass('hide');
			$btn.button('reset');
			return false;
		}
		console.log(id_tarea);
		$("#ModalDescartarTarea").modal('hide');
        $("#loading").removeClass("hide");
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fanulartarearrhh'?>',
            type: 'post',
            dataType: "json",
            data: { 'id_tarea': $("#id_tarea").val(), 'causa' : $("#causadescarte").val()},
            success: function (data) {console.log(data);
                if(data.success == 1){
                    $("#loading").addClass("hide");
                    lanzaRespuesta(title, data);
                }
            }
        });
	});
});

function descartarTarea(id_tarea){
	$("#id_tarea").val(id_tarea)
	$("#ModalDescartarTarea").modal('show');
}

function descargaExcelDescartadas(){
	var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
	var form = $('<form class="hide" action="' + url + '" method="post">' +
	  '<input type="text" name="modulo" value="tareasdescartadas" />' +
	  '</form>');
	$('body').append(form);
	$(form).submit();
}
</script>