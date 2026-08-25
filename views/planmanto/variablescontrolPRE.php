<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;
use kartik\widgets\FileInput;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\models\TareaTeoricaSearch */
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
$CheckboxColumn = [
					'class' => '\kartik\grid\ActionColumn',
					'header' => '<span style="color:#fff">___</span>',
					'headerOptions' => ['style' => 'width: 1px; color:#337ab7; width:1%'],
					'template' => '',
				];
$content = '';
if(isset($permisos[2])){
    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
							'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7; font-size: 0.8em !important;'],
                            'checkboxOptions'=>function ($model, $key, $index){
								return [
									'id'=> "chk_".base64_encode(json_encode($model)), 
									'title' => 'Marcar actividad', 
								];
                            },
                        ];
    $content =  ['content' => 
					Html::button('<i class="glyphicon glyphicon-dashboard"></i> actualización masiva', [
						'id' => 'masiva', 
						'type' => 'button', 
						'title' => 'ACTUALIZAR DESDE ARCHIVO EXCEL', 
						'class' => 'text-primary btn btn-info',
						'onclick' => "$('#form_masivo').modal('show')"
						
					]).
					// Para dar espacio entre botones
					Html::button('', [
						'type' => 'button', 
						'class' => 'btn btn-xs btn-default',
						'style' => 'border: none;',
						'disabled' => true,
						
					]).
					Html::button('<i class="glyphicon glyphicon-dashboard"></i> actualización individual', [
						'id' => 'individual', 
						'type' => 'button', 
						'title' => 'ACTUALIZACIÓN UNA SOLA VARIABLE', 
						'class' => 'text-primary btn btn-primary',
						'onclick' => "$('#form_individual').modal('show')"
					]),
            ];
}

$ColumnVarCtrl = [
					'attribute' => 'valor_variable',
					'hAlign' => 'center',
					'vAlign'=>'middle',
					'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7;'],
					'format' => 'raw',
					'value' => function ($model) {
						return number_format($model->valor_variable);
					},
				 ];

if(isset($permisos[3])){
	$ColumnVarCtrl = [
		'attribute' => 'valor_variable',
		'hAlign' => 'center',
		'vAlign' => 'middle',
		'headerOptions' => ['style' => 'width: 10%; white-space: normal;'], 
		'class' => 'kartik\grid\EditableColumn',
		'editableOptions' => function ($model, $key, $index){
			// echo "<pre>";print_r($model->valor_variable);
			return [
				'header' => 'valor variable control', 
				'name' => 'valor_variable',
				// 'asPopover' => true,
				// 'submitOnEnter' => false,
				// 'refreshGrid' => true,
				// 'readonly' => false,
				'format' => 'raw',
				'id' => 'valor_variable_'.$model->id_valor_variable_activo_pre,
				'value' => $model->valor_variable,
				'size' => 'xs',
				'placement' => 'left',
				'inputType' => \kartik\editable\Editable::INPUT_TEXT,
				'afterInput' => function ($form, $widget) use ($model, $index) {},
				'formOptions' => [
					'method' => 'post',
					'action' => ['/planmanto/editarvarctrlpre', 
						'editableKey' => $model->id_valor_variable_activo_pre, 
						'valor_variable' => $model->valor_variable
					],
				],
				'pluginEvents' => [
					"editableSuccess" => 'function(event, val, form, data) {
						lanzaRespuesta("<Label>VARIABLES CONTROL</label>", data);
					}',
					"editableBeforeSubmit" => "function(event, jqXHR) {}",
					"editableSubmit"=>"function(event, val, form, jqXHR) {}",
				],
			];
		},
	];
}

$array = [];
foreach ($vehiculos_empresa as $key => $value) {
	foreach ($value as $key1 => $value1) {
		if($key1 <> 'nombre')
		  $array[$value['nombre']] = $value1;
	}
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
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="overflow-x:auto;min-height: 500px !important;">

					<img id = "img_ayuda" title = "ayuda sobre módulo" src = "<?=Yii::$app->request->baseUrl?>/img/application/ayuda.jpg"/>				
					<div class="clearfix"><br></div>
                    <?php \yii\widgets\Pjax::begin();?>
					<?php
						$nombre_archivo = 'ACTUALIZACIONES VARIABLES DE CONTROL';
						echo GridView::widget([
						'dataProvider' => $dataProvider,
						'filterModel' => $searchModel,
						'options' => ['id' => 'lista_tareas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
						'columns' => [
							// ['class' => 'yii\grid\SerialColumn'],
							[
								'attribute' => 'fecha_lectura',
								'hAlign' => 'center',
								'vAlign'=>'middle',
								'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7; '],
								'format' => 'raw',
								'value' => function ($model) {
									return explode(' ',$model->fecha_lectura)[0];
								},
							],
							[
								'attribute' => 'id_variable_control',
								'vAlign'=>'middle',
								'headerOptions' => ['style' => 'white-space: normal; color: #337ab7;'],
								// 'contentOptions'=> ['style'=>'text-align:left'],
								'format' => 'raw',
								'value' => function ($model) {
									return $model->variableControl->nombre;
								},
							],
							[
								'attribute' => 'id_activo',
								'hAlign' => 'center',
								'vAlign'=>'middle',
								'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7; '],
								'format' => 'raw',
								'value' => function ($model) {
									return $model->activo->codigo;
								},
							],
							$ColumnVarCtrl,
                            [
                                'attribute'=>'activate',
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
                                'filter'=> Yii::$app->params['estado_registro'],
                                'value' => function ($model) {
                                    return Yii::$app->params['estado_registro'][$model->activate];
                                }
                            ],
							[
								'attribute' => 'fecha_creacion',
								'hAlign' => 'center',
								'vAlign'=>'middle',
								'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7; '],
								'format' => 'raw',
								'value' => function ($model) {
									return $model->fecha_creacion;
								},
							],
                            [
                                'attribute'=>'fuente_actualizacion',
                                'vAlign'=>'middle', 
                                'hAlign' => 'center',
                                'headerOptions' => ['style' => 'width:15%; white-space: normal;'],
                                'filterType'=>GridView::FILTER_SELECT2,
                                'filterWidgetOptions'=>[
                                    'options' => ['placeholder' => 'Buscar fuente...'],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                ],
                                'filter'=> Yii::$app->params['fuente_actualizacion_varcontrol_preliminar'],
                                'value' => function ($model) {
                                    return Yii::$app->params['fuente_actualizacion_varcontrol_preliminar'][$model->fuente_actualizacion];
                                }
                            ],
						],
						'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
						'pjax' => true,
						'panel' => [
							'beforeOptions' => ['class'=>'kv-panel-before'],
							'footer' => false,
							'heading' => false,
						],
						'toolbar' =>  [
							$content,
							// '{toggleData}',
							'{export}',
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
							'exportContainer' => [
								'class' => 'btn-group-sm',
							],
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
					]); ?>
                    <?php \yii\widgets\Pjax::end();?>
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

$form = ActiveForm::begin([
	'options'=>['enctype'=>'multipart/form-data'] // important
]);

    Modal::begin([
        'header'=> '',
        'footer'=> '',
        'id'=> 'formato',
        'size'=> 'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
    Modal::end();
	

    //Modal para creacion actualización individual
    Modal::begin([
        'header'=>'<h4>ACTUALIZACIÓN INDIVIDUAL VARIABLE</h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            <button type="button" onclick="AgregarIndividual(this)" class="btn btn-primary">Crear Actualización</button>
            ',
        'id'=>'form_individual',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyVariableControl' name='bodyVariableControl' style="overflow-x:auto;" class="table-responsive">
            <table id="divTareas" id="divTareas" class="table table-condensed">
                <tr>
                    <th width="30%"><label>activo</label></th>
                    <td>
                        <?=Select2::widget([
                            'id' => 'activo',
                            'name' => 'activo',
                            'data' => $array,
                            'language' => 'es',
                            'options' => [
                                'placeholder' => 'Seleccione ...',
                                'class' => 'requerido',
                                'data-id' => 'activo',
                            ],
                            'pluginOptions' => ['allowClear' => true],
                            'pluginEvents' => [
                               "select2:select" => "function() {
                                    $('#errorindividual').addClass('hide');
    

                                }",
                               "select2:unselect" => "function() {
                                    $('#errorindividual').html('<b>Error!</b> Se debe elegir un activo');
                                    $('#errorindividual').removeClass('hide');
                                }",
								"select2:opening" => "function(e){
									$('#form_individual').removeAttr('tabindex', '-1');
								}",
								"select2:close" => "function(e){
									$('#form_individual').attr('tabindex', '-1');
								}",	
                            ]
                        ]);
                        ?>
                    </td>
					<td>
						<span class="glyphicon glyphicon-asterisk text-danger"></span>
					</td>
                </tr>
			
                <tr>
                    <th><label>variable control</label></th>
                    <td>
                        <?=Select2::widget([
                            'id' => 'variable_control',
                            'name' => 'variable_control',
                            'data' => $array_variable_control,
                            'language' => 'es',
                            'options' => [
                                'placeholder' => 'Seleccione ...',
                                'class' => 'requerido',
                                'data-id' => 'variable_control',
                            ],
                            'pluginOptions' => ['allowClear' => true],
                            'pluginEvents' => [
                               "select2:select" => "function() {
                                    $('#errorindividual').addClass('hide');
                                }",
                               "select2:unselect" => "function() {
                                    $('#errorindividual').html('<b>Error!</b> Se debe elegir una variable de control');
                                    $('#errorindividual').removeClass('hide');
                                }",
								"select2:opening" => "function(e){
									$('#form_individual').removeAttr('tabindex', '-1');
								}",
								"select2:close" => "function(e){
									$('#form_individual').attr('tabindex', '-1');
								}",
                            ]
                        ]);
                        ?>	
                    </td>
					<td>
						<span class="glyphicon glyphicon-asterisk text-danger"></span>
					</td>
                </tr>

                <tr>
                    <th><label>valor variable</label></th>
                    <td>
                        <input type = "text" id="valor_variable" class="form-control requerido" onkeyup="formato_numero(this);" onchange="formato_numero(this);">
                    </td>
					<td>
						<span class="glyphicon glyphicon-asterisk text-danger"></span>
					</td>
                </tr>			

                <tr>
                    <th style='width:30px'><label>fecha lectura</label></th>
                    <td>
                        <?=DatePicker::widget([
                                'name' => 'fecha_lectura',
                                'id' => 'fecha_lectura',
                                // 'type' => DatePicker::TYPE_INPUT,
                                'options' => ['placeholder' => 'Fecha lectura', 'style' => 'width:120px', 'class' => 'form-control requerido'],
                                'language' => 'es',
                                'readonly' => true,
								'value' => date('Y-m-d'),
                                'pluginOptions' => [
                                    'format' => 'yyyy-mm-dd',
                                    'autoclose' => true,
                                    'todayHighlight' => true,
                                    'autoWidget' => true,
                                    'endDate' => "0d",
                                ],
                                'pluginEvents' => [
                                   "changeDate" => "function(e) {
                                    }"
                                ]
                            ]);
                        ?>
                    </td>
					<td>
						<span class="glyphicon glyphicon-asterisk text-danger"></span>
					</td>
                </tr>
                <tr>
                    <th><label>fuente actualización</label></th>
                    <td>
                        <?=Select2::widget([
                            'id' => 'fuente_actualizacion',
                            'name' => 'fuente_actualizacion',
                            'data' => Yii::$app->params['fuente_actualizacion_varcontrol_preliminar'],
                            'language' => 'es',
                            'options' => [
                                'placeholder' => 'Seleccione ...',
                                'class' => 'requerido',
                                'data-id' => 'fuente_actualizacion',
                            ],
                            'pluginOptions' => ['allowClear' => true],
                            'pluginEvents' => [
                               "select2:select" => "function() {
                                    $('#errorindividual').addClass('hide');
                                }",
                               "select2:unselect" => "function() {
                                    $('#errorindividual').html('<b>Error!</b> Se debe elegir una variable de control');
                                    $('#errorindividual').removeClass('hide');
                                }",
								"select2:opening" => "function(e){
									$('#form_individual').removeAttr('tabindex', '-1');
								}",
								"select2:close" => "function(e){
									$('#form_individual').attr('tabindex', '-1');
								}",
                            ]
                        ]);
                        ?>	
                    </td>
					<td>
						<span class="glyphicon glyphicon-asterisk text-danger"></span>
					</td>
                </tr>
            </table>
            <div id = "errorindividual" class="alert alert-danger hide" role="alert"></div>
        </div>
        <?php
    Modal::end();

    Modal::begin([
        'header'=>'<h4>ACTUALIZACIÓN MASIVA VARIABLE</h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            <button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Actualizar variable control</button>
            ',
        'id'=> 'form_masivo',
        'size'=> 'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
			<p class = "text-right">
				<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_actualización_variables_preliminares.xlsx">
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
	var titulo_msj = '<Label>VARIABLES CONTROL</label>';
	var array_prioridad = <?php echo json_encode($array_prioridad, JSON_FORCE_OBJECT)?>;
	var array_nota_ayuda = <?php echo json_encode($array_nota_ayuda, JSON_FORCE_OBJECT)?>;
    $(document).ready(function(){
		data = [];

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
		
        $('#consultar').click(function () {
			$("#loading").removeClass("hide");
			var datos_completos = 'S';
			$(".filtros input, select").each(function() {
				if(!$(this).val()){
					datos_completos = 'N';
					
				}
			});
			if(datos_completos == 'N'){
				data['success'] = 0;
				data['msg'] = '<label>Debe completar todos los datos para consultar</label>';       
				event.preventDefault();
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}
				
			event.preventDefault();
            $("#formulario").submit();
        });
    });
	
    function AgregarIndividual(btn){
		var $btn = $(btn).button('loading');
        var data = [];
        var validar = 'S';
        var informacion = {};
        $('#errorindividual').addClass('hide');
        $("table#divTareas .requerido").each(function (index) {
            if(!this.value && this.id != 'observacion' ){
                validar = 'N';
            }else{
                informacion[this.id] = this.value;
            }
        });

        if(validar == 'N'){
            $('#errorindividual').html('<label><b>Error!</b> Se debe completar la información de la variable.</label>');
            $('#errorindividual').removeClass('hide');
			$btn.button('reset');
            return false;
        }

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=planmanto%2Factualizarvarcontrolpre'?>',
            type: 'post',
            dataType: "json",
            data: informacion,
            success: function (data) {
                $('#form_individual').modal('hide');
                lanzaRespuesta(titulo_msj, data);
				$btn.button('reset');
				if(data.success == 1){
					$("table#divTareas .requerido").each(function (index) {
						$(this).val('').trigger('change');
					});
				}
            }
        });
    }

    function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#loading').addClass('hide');
		$('#errormasivo').addClass('hide');
		
		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información de las variables.</label>');
            $('#errormasivo').removeClass('hide');
			$btn.button('reset');
			$('#loading').removeClass('hide');
			event.preventDefault();
		}
	}
</script>
