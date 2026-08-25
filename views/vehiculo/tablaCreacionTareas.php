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
	use yii\bootstrap\ButtonDropdown;
	use kartik\widgets\FileInput;
    use app\models\Consultas;

	$agregar = '';
	if($permisos[2]){
		$agregar = ['content' =>
			Html::a('<i class="glyphicon glyphicon-file"></i> solicitar', ['formulariotareas', 'filtro' => $filtro], 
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

	$btn_descarte_masivo = '';
	if($permisos[22]){
		$botones.= '{descartar}';
		
		$btn_descarte_masivo =  ['content' =>
			ButtonDropdown::widget([
				'label' => '<span class="glyphicon glyphicon-remove-circle" aria-hidden="true"></span> Descarte masivo tareas', // Texto del botón principal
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
						'title' => '<label>Información para descarte masiva tareas</label>', 
					],
			   ],
			])
		];
	}

	if($permisos[58]){
		$botones.= '{descartarpreventivas}';
	}

	$botones.='{novedad}';

	echo Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> <label>Busqueda avanzada</label>', ['busquedatareas'/*$metodo*/], ['class' => 'btn btn-default btn-xs']);

	use app\controllers\FuncionesController; 
	$objetos = new FuncionesController();
	$acceso_valido = $objetos->ValidarAccesoDirecto('formato');
	if($acceso_valido == 'S'){
		echo '&nbsp';
		echo Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> <label>Solicitud OT</label>', ['formato'], ['class' => 'btn btn-default btn-xs']);
	}

	$tareas = (new Consultas)->tareas_pendientes($id_tarea=null, $filtro);
    $campos_no_mostrar = array('id_solicitud_trabajo', 'id_tarea_politica', 'id_tarea','id_activo','accion','complemento','id_prioridad','id_subproceso','id_sintoma','sintoma','id_causa_basica', 'causa_basica', 'id_politica', 'id_responsable','id_zona_maquina','oficio','activo','fecha_creacion','modo_deteccion','id_alistamiento');

	if(!isset($permisos[68])) {
		$campos_no_mostrar[] = 'valor_variable';
	}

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
                            'value'=> Url::to(['vehiculo/detalletarea', 'model' => $model,]),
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
						if($model['generacion_plan_manto']){
							return false;
						}else{
							$data = json_encode($model);
							return
							Html::a(
								'<span class="glyphicon glyphicon-pencil"></span>',
								['formulariotareas'],
								[
									'data-pjax' => '0',
									'data-method' => 'post',
									'data-params' => $data,
									'data-toggle' => 'tooltip',
									'data-placement' => 'bottom',
									'data-html' => 'true',
									'title' => '<label>Editar tarea</label>',
							]);
						}
                    },
					'duplicar' => function ($url, $model, $key) {
                        $data = json_encode($model);
                        return
                        Html::a(
                            '<span class="glyphicon glyphicon-plus-sign"></span>',
                            ['formularioduplicartarea'],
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
					'novedad' => function ($url, $model, $key) {
						// echo "<pre>";print_r($model);
						$model['fuente'] = 'solicitudtareas';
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
            $btn_descarte_masivo,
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
			<th width = "20%"><label><b>causa descarte</b></label></th>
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
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fanulartarea'?>',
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

function descargaParaEdicionMasiva(){
	// alert($("#tabla_partes-container > table > tbody > tr").length);
	var lista_filtros = '';
	$("#tabla_partes-filters input, #tabla_partes-filters select").each(function(){
		// console.log(this);
		if(this.value)
			lista_filtros+=this.name+' = '+this.value+"&";
	});

	// Si no hay registro en la tabla debe exportar nada por lo cual se asigna una consulta que devuelva vacio
	if($("#tabla_partes-container > table > tbody > tr").length < 1){
		lista_filtros+="codigo = ''"
	}

	var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
	var form = $('<form class="hide" action="' + url + '" method="post">' +
	  '<input type="text" name="modulo" value="descartemasivatareas" />' +
	  '<input type="text" name="permisos" value="<?=base64_encode(json_encode($permisos))?>" />' +	  
	  '<input type="text" name="condicion_bavanzada" value="<?=base64_encode(json_encode($filtro))?>" />' +
	  '<input type="text" name="filtros" value="'+lista_filtros+'" />' +
	  '</form>');
	$('body').append(form);
	$(form).submit();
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
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardadescartemasivotareas'?>',
				type: 'POST',
				dataType: "json",
				processData: false,
				contentType: false,
				async: false,
				data: formData,
				success: function(response) {
					console.log('¡Archivo enviado correctamente! ', response);
					$('#loading').addClass('hide');
					var data = [];
					data['success'] = response.success;

					if(response.success == 0){
						var msg = '<label>A continuación se describen los errores presentados al intentar subir el archivo</label>';
						// console.log('¡Archivo enviado correctamente! ', response.msg);
						$.each(response.msg, function( index, value ) {
							msg+= '<label class="text-danger"><li><small>'+value+'</small></li></label>';
						});
						data['msg'] = msg;
					} else {
						data['msg'] = '<label>'+response.msg+'</label>';
					}

					$('#ModalImportacion').modal('hide');

					lanzaRespuesta('<label>Descarte masivo tareas</label>', data);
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

function descargaExcelDescartadas(){
	var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
	var form = $('<form class="hide" action="' + url + '" method="post">' +
	  '<input type="text" name="modulo" value="tareasdescartadas" />' +
	  '</form>');
	$('body').append(form);
	$(form).submit();
}
</script>