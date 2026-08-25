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
    use app\models\Consultas;

	echo Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> <label>Busqueda Tarea</label>', [$metodo], ['class' => 'btn btn-default btn-xs']);
    $tareas = (new Consultas)->tareas_pendientes($id_tarea=null, $filtro);
    $campos_no_mostrar = array('id_tarea','id_activo','accion','complemento','id_prioridad','nombre_dia','id_politica','tiempo_caracterizacion','parte','id_subproceso','id_sintoma','sintoma','id_causa_basica', 'causa_basica', 'id_responsable','id_zona_maquina','oficio','activo','fecha_creacion','modo_deteccion','id_alistamiento');
    $searchAttributes = [];
    $searchModel = [];
    $searchColumns = [];
    ActiveForm::begin(['action' => 'index.php?r=vehiculo/preventivo', 'id' => 'preventivo', 'method' => 'get',]);
        if(isset($tareas[0])){
            foreach ($tareas[0] as $key => $value) {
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
                        // 'value' => $searchAttribute,
						'format' => 'html', // Añadir esto si se espera contenido HTML
						'value' => function($model) use ($searchAttribute) {
							return $model[$searchAttribute]; // Devuelve el valor correspondiente del modelo
						},
                        'headerOptions' => ['style' => 'white-space: normal;'],
                    ];
                }
                
                $tareas = array_filter($tareas, function($item) use (&$filterValue, &$searchAttribute) {
                    return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                });
            }
        }
    ActiveForm::end();

	$botones = '{ver}{edicion}{Agregarsolicitud}{novedad}';
	?>

	<?php
		$nombre_archivo = 'TAREAS MANTENIMIENTO PENDIENTES';
		
		\yii\widgets\Pjax::begin(['id' => 'table_parte', 'enablePushState' => true, 'enableReplaceState' => false, 'timeout' => false]);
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
				'contentOptions'=>[ 'style'=>'width: 1%;font-size:13px !important;'], 
                'template' => $botones,
                'buttons' => [
                    'ver' => function ($url, $model, $key) {
                        return 
                        Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                        [
                            'value'=> Url::to(['vehiculo/detalletarea', 'model' => $model,]),
                            'id' => $key,
                            'class'=>'text-black',
                            'onclick' => "f($key)",
                            'data-placement'=>'bottom',
							'data-toggle' => 'tooltip',
							'data-html' => 'true',
                            'title' => '<label>Ver tarea</label>', 
                            'style' => 'border:0; background:transparent',
                        ]);
                    },
                    'Agregarsolicitud' => function ($url, $model, $key) {
                        $data = json_encode($model);
                        return 
                        Html::button("<span class='glyphicon glyphicon-check'></span>",
                            [
                            'id' => $model['id_tarea'],
                            'class'=>'text-success',
                            'onclick' => "AgregaSolicitud($data)",
							'data-toggle' => 'tooltip',
							'data-placement' => 'bottom',
							'data-html' => 'true',
                            'title' => '<label>Agregar a solicitud</label>', 
                            'style' => 'border:0; background:transparent',
                        ]);
                    },
					'novedad' => function ($url, $model, $key) {
						// echo "<pre>";print_r($model);
						$model['fuente'] = ' solicitudot';
						if($model['id_estado'] != Yii::$app->params['estado_cierre']){
							$key = '2'.$key;
							return 
							Html::button("<span class='glyphicon glyphicon-book'></span>",
								[
								'value'=> Url::to(['vehiculo/novedadtarea', 'model' => $model]),
								'id' => $key,
								'class'=>'text-black',
								'onclick' => "f($key)",
								'data-toggle'=>'tooltip',
								'data-html' => 'true',
								'data-placement'=>'bottom',
								'title' => '<label>Agregar novedad</label>', 
								'style' => 'border:0; background:transparent',
								'data-value' => 'btnnovedad-'.$model['id_tarea'],
							]);
						}
					},
                ],
            ],
            [
                'class' => '\kartik\grid\CheckboxColumn',
                'checkboxOptions'=>function ($model, $key, $index){
                    return [
                        'id'=>"chk_$model[id_tarea]",
						'data-toggle' => 'tooltip',
						'data-placement' => 'bottom',
						'data-html' => 'true',
                        'title' => '<label>Marcar tarea</label>', 
                        'data-model'=> $model,
                    ];
                },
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
            ['content' =>
                Html::button('<i class="glyphicon glyphicon-check"></i> Agregar marcadas', ['type' => 'button', 'title' => 'Agregar tareas seleccionadas', 'class' => 'text-primary btn btn-success', 'onclick' => 'AgregarAll()']),
            ],
            // '{toggleData}',
            '{export}',
            ['content' =>
                Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'title' => 'Exportar todo', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()']),
            ],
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
	\yii\widgets\Pjax::end();
?>
<script>
	function descargaExcel(){
		// alert($("#tabla_tareas-container > table > tbody > tr").length);
		
		var lista_filtros = '';
        $("#tabla_partes-filters input, select").each(function(){
            // console.log(this);
			if(this.value)
				lista_filtros+=this.name+' = '+this.value+"&";
        });
		
		// Si no hay registro en la tabla debe exportar nada por lo cual se asigna una consulta que devuelva vacio
		if($("#tabla_partes-container > table > tbody > tr").length == 1){
			lista_filtros+="codigo = ''"
		}

		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="tareaspendientes" />' +
		  '<input type="text" name="filtros" value="'+lista_filtros+'" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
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