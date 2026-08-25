<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid, 
use kartik\editable\Editable; //https://github.com/kartik-v/yii2-editable
use kartik\widgets\DatePicker;

use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2

use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\widgets\FileInput;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista cronogramaCapacitacion-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$readonly_fecha_cumplimiento = true;
$disabled = true;
$content = '';
if(isset($permisos[3])){
    $readonly_fecha_cumplimiento = false;
    $disabled = false;
    $content =  ['content' => 
                Html::button('<i class="glyphicon glyphicon-file"></i> Crear Actividad', ['type' => 'button', 'title' => 'Agregar tareas seleccionadas', 'class' => 'btn btn-sm text-primary btn btn-primary', 'onclick' => "$('#actividad').modal('show')"]),
            ];
}

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    /* from */
    .grid-view th {
        white-space: nowrap;
    }

    /* to */
    .action-column {
        white-space: nowrap;
    }

    textarea{
        resize: none;
    }
	
	.asterisco_oblig{
		position: relative;
		float: right;
		top: -20px;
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
                    <?php //echo "<pre>";print_r($searchModel);die;
                        $gridColumns = [
                            // [
                            //     'attribute'=>'codigo',
                            //     'hAlign' => 'center',
                            //     'vAlign' => 'middle',
                            //     'headerOptions' => ['style' => 'white-space: normal;'], 
                            // ],
                            [
                                'attribute'=>'actor_vial',
                                'vAlign'=>'middle',
                                'headerOptions' => ['style' => 'white-space: normal;'], 
                            ],
                            [
                                'attribute'=>'tema',
                                'vAlign'=>'middle',
                                'headerOptions' => ['style' => 'white-space: normal;'], 
                            ],
                            [
                                'attribute'=>'intensidad_horaria',
                                'vAlign'=>'middle',
                                'hAlign' => 'center',
                                'headerOptions' => ['style' => 'max-width: 90px; white-space: normal;'],            
                            ],
                            [
                                'attribute'=>'periodicidad_meses',
                                'vAlign'=>'middle',
                                'hAlign' => 'center',
                                'headerOptions' => ['style' => 'max-width: 90px; white-space: normal;'],
                            ],
                            [
                                'attribute'=>'responsable',
                                'vAlign'=>'middle',
                                'headerOptions' => ['style' => 'white-space: normal;'], 
                            ],
                            [
                                'attribute'=>'entidad_responsable',
                                'vAlign'=>'middle',
                                'headerOptions' => ['style' => 'white-space: normal;'], 
                            ],
                            [
                                'attribute'=>'cantidad_personas_capacitadas_planeacion',
                                'vAlign'=>'middle',
								'hAlign' => 'center',
                                'headerOptions' => ['style' => 'max-width: 120px; white-space: normal;'], 
                            ],
                            [
                                'attribute'=>'cantidad_personas_capacitadas_ejecucion',
                                'vAlign'=>'middle',
								'hAlign' => 'center',
                                'headerOptions' => ['style' => 'max-width: 120px; white-space: normal;'], 
                            ],
                            [
                                'attribute' => 'fecha_inicio_ejecucion',
                                'label' => "Fecha Inicio Ejecución",
                                // 'encodeLabel' => false,
                                'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
                                'vAlign'=>'middle',
                                'hAlign' => 'center',
                                'filterType'=>GridView::FILTER_DATE,
                                'filterWidgetOptions' => [
                                    'type' => DatePicker::TYPE_INPUT,
                                    'language' => 'es',
                                    'pluginOptions'=>[
                                        'format' => 'yyyy-mm-dd',
                                        // 'autoWidget' => true,
                                        'autoclose' => true,
                                    ],
                                ],
                            ],
                            [
                                'attribute' => 'fecha_cumplimiento_inicial',
                                'label' => "Fecha Fin Ejecución",
                                // 'encodeLabel' => false,
                                'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
                                'vAlign'=>'middle',
                                'hAlign' => 'center',
                                'filterType'=>GridView::FILTER_DATE,
                                'filterWidgetOptions' => [
                                    'type' => DatePicker::TYPE_INPUT,
                                    'language' => 'es',
                                    'pluginOptions'=>[
                                        'format' => 'yyyy-mm-dd',
                                        // 'autoWidget' => true,
                                        'autoclose' => true,
                                    ],
                                ],
                            ],
                            [
                                'class' => 'kartik\grid\EditableColumn',
                                'attribute' => 'fecha_cumplimiento',
                                'hAlign' => 'center',
                                'vAlign' => 'middle',
                                'readonly' => $readonly_fecha_cumplimiento,
                                'headerOptions' => ['style' => 'white-space: normal;'], 
                                'filterType' => GridView::FILTER_DATE,
                                'filterWidgetOptions' => [
                                    'type' => DatePicker::TYPE_INPUT,
                                    'language' => 'es',
                                    'pluginOptions'=>[
                                        'format' => 'yyyy-mm-dd',
                                        // 'autoWidget' => true,
                                        'autoclose' => true,
                                    ],
                                    'pluginEvents' => [
                                        "apply.datepicker" => "function() { apply_filter('fecha_cumplimiento') }",
                                    ],
                                ],
                                'editableOptions' => function ($model, $key, $index) {
                                    return [
                                        'header' => 'Fecha cumplimiento', 
                                        'size' => 'sm',
                                        'placement' => 'left',
                                        'inputType' => \kartik\editable\Editable::INPUT_DATE,
                                        'options' => [
                                            'pluginOptions' => [
                                                'language' => 'es',
                                                'format' => 'yyyy-mm-dd',
                                                'autoclose' => true,
                                                'todayBtn' => true,
                                                'class'=>'form-control',
                                                'startDate' => $model->fecha_inicio_ejecucion,
                                            ],
                                        ],
										'afterInput' => function ($form, $widget) use ($model, $index) {
											return Html::textInput('cantidad_personas_capacitadas_ejecucion', '',
												[
												'id' => 'cantidad_personas_capacitadas_ejecucion',
												'name' => 'cantidad_personas_capacitadas_ejecucion',
												'placeholder' => '¿Cuantas personas se capacitaron?',
												'class' => 'form-control',
											]);
										},
                                        'formOptions' => [
                                            'action' => ['/humano/cronograma'],
                                        ],

                                        'pluginEvents' => [
                                            "editableSuccess" => 'function(event, val, form, data) {
                                                console.log(data); 
                                                if(data["success"] == 1){
                                                    data["success"] = 1;
                                                    data["msg"] = "<label>Se asigno correctamente fecha cumplimiento.</label>";
                                                    lanzaRespuesta("CRONOGRAMA DE CAPACITACIÓN", data);                                        
                                                }
                                                else{
                                                    data["success"] = 0;
                                                    data["msg"] = "<label>Error al editar. Los cambios no fueron guardados.</label>";
                                                    lanzaRespuesta("CRONOGRAMA DE CAPACITACIÓN", data);
                                                }
                                            }',
                                        ],


                                    ];
                                },
                            ],
                            [
                                'attribute'=>'recursos',
                                'vAlign'=>'middle',
                                'headerOptions' => ['style' => 'white-space: normal;'], 
                            ],
                            [
                                'attribute'=>'nombre',
                                'label' => 'Modelo evaluación',
                                'hAlign' => 'center',
                                'vAlign'=>'middle',
                                'headerOptions' => ['style' => 'min-width:50px !important;'], 
                            ],
                            [
                                'class' => 'yii\grid\ActionColumn',
                                // 'header' => '<span style="color:#fff">Soporte</span>',
                                'headerOptions' => ['style' => 'color:#337ab7'],
								'contentOptions'=>[ 'style'=>'width: 1%;font-size:12px !important;'],
                                'template' => '{AbrirSoporte}',
                                'buttons' => [
                                    'AbrirSoporte' => function ($url, $model, $key) {
                                        // echo "<pre>";print_r($model['tema']);
										$tema = base64_encode($model['tema']);
                                        return 
                                        Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                            [
                                            // 'value'=> Url::to(['vehiculo/solicitudtrabajo', 'model' => '']),
                                            // 'id' => $model,
                                            'class'=>'text-black',
                                            'onclick' => "subir_soporte($key, '$tema')",
                                            'data-toggle'=>'tooltip',
                                            'data-placement'=>'bottom',
											'data-html' => 'true',
                                            'title' => '<label>Ver soporte</label>', 
                                            'style' => 'border:0; background:transparent',
                                        ]);
                                    },
                                ],
                            ],
                        ];

                        $nombre_archivo = 'PLAN DE CAPACITACIÓN EN SEGURIDAD VIAL';
                        echo GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            // 'options'=>['style' => 'white-space:nowrap;'],
                            // 'tableOptions'=>['style' => 'font-size:0.8em'/*, 'class'=>'table-striped table-bordered table-condensed'*/],
                            'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                            'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                            'columns' => $gridColumns,
                            'pjax' => true,
                            'panel' => [
                                'beforeOptions' => ['class'=>'kv-panel-before'],
                                'footer' => true,
                                'heading' => false,
                            ],
                            'toolbar' =>  [
                                $content,
                                '{toggleData}',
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

                    <hr/>

                    <div class="alert alert-info" role="alert">
                      <h4 class="alert-heading"><label>Cumplimiento actividades cronograma</label></h4>
                      <p><label>El porcentaje de cumplimiento es </label>
                        <?php
                            echo number_format(
                                (isset($datos_graficar['cumplidas'])?$datos_graficar['cumplidas']:0)
                                /
                                (isset($datos_graficar['ejecucion']) && $datos_graficar['ejecucion'] <> 0?$datos_graficar['ejecucion']:1),
                            3) * 100 . "%";
                            echo '<br>';
							if(isset($datos_graficar['momento'])){
								foreach ($datos_graficar['momento'] as $key => $value) {
								  echo '<span class="label label-primary"><b><label>'.$key.' '.$value.'</label></b></span>&nbsp&nbsp';
								}
							}
                        ?>
                      </p>
                    </div>

                    <?php
                        use miloschuman\highcharts\Highcharts;
                        use yii\web\JsExpression;
                        echo Highcharts::widget([
                            'scripts' => [
                                'modules/exporting',
                                'themes/grid-light',
                            ],
                            'options' => [
                                'title' => [
                                    'text' => 'INDICADOR CUMPLIMIENTO ACTIVIDADES',
                                ],
                                'xAxis' => [
                                    'categories' => ['Estado actividades'],
                                ],
                                'labels' => [
                                    'items' => [
                                        [
                                            'html' => 'Cumplimiento actividades cronograma',
                                            'style' => [
                                                'left' => '50px',
                                                'top' => '18px',
                                                'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
                                            ],
                                        ],
                                    ],
                                ],
                                'series' => [
                                    [
                                        'type' => 'column',
                                        'name' => 'Sin iniciar',
                                        'data' => [
                                            ((isset($datos_graficar['ejecucion']))?(int)$datos_graficar['ejecucion']:0)
                                            -
                                            ((isset($datos_graficar['cumplidas']))?(int)$datos_graficar['cumplidas']:0)
                                        ],
                                        'dataLabels' => ['enabled' => true],
                                        'color' => 'yellow',
                                    ],
                                    [
                                        'type' => 'column',
                                        'name' => 'Cumplidas',
                                        'data' => [(isset($datos_graficar['cumplidas']))?(int)$datos_graficar['cumplidas']:0],
                                        'dataLabels' => ['enabled' => true],
                                        'color' => 'green',
                                    ],
                                    [
                                        'type' => 'column',
                                        'name' => 'Total Actividades',
                                        'data' => [
                                            ((isset($datos_graficar['ejecucion']))?(int)$datos_graficar['ejecucion']:0)
                                        ],
                                        'dataLabels' => ['enabled' => true],
                                        'color' => 'purple',
                                    ],
                                ],
                            ]
                        ]);
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    //Modal para soportes
    Modal::begin([
        'header'=>'<h4><label>Soportes actividad</label></h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        ',
        'id'=>'soporte',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='body' name='body'>
            <div><label id="tema" name="tema"></label></div><br>
                <div class="col-md-12 hide">
                    <?php
                        echo FileInput::widget([
                            'id' => 'file0',
                            'name' => 'file0',
                            'options'=>[
                                'enctype' => 'multipart/form-data',
                                'multiple'=>true,
                            ],
                            'language' => 'es',
                            'pluginOptions' => [
                                'overwriteInitial'=>true,
                                'initialPreviewAsData'=> true,
                            ],
                        ]);
                    ?>
                </div>

                <div class="divFile"></div>
        </div>
        <?php
    Modal::end();

    //Modal para creacion nueva actividad
    Modal::begin([
        'header'=>'<h4><label>ACTIVIDAD CRONOGRAMA CAPACITACIÓN</label></h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            <button id = "" name = "" onclick="AgregarActividad()" class="btn btn-primary">Crear Actividad</button>
            ',
        'id'=>'actividad',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyActividad' name='bodyActividad' style="overflow-x:auto;" class="table-responsive">
            <table id="divTareas" id="divTareas" class="table table-condensed">
                <tr>
                    <th width="20%"><label>Persona a quién va dirigido</label></th>
                    <td>
						<div style="width: 97%;">
							<textarea id="persona" class="form-control requerido" title="Persona a quién va dirigido"></textarea>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Tema</label></th>
                    <td>
						<div style="width: 97%;">
							<textarea id="tema" class="form-control requerido" title="Tema"></textarea>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Intensidad horaria</label></th>
                    <td>
						<div style="width: 97%;">
							<input id="Intensidad" class="form-control requerido" style="width:100px" title="Intensidad horaria">
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Periodicidad meses</label></th>
                    <td>
						<div style="width: 97%;">
							<input id="periodicidad" class="form-control requerido" style="width:100px" title="Periodicidad meses">
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Responsable</label></th>
                    <td>
						<div style="width: 97%;">
							<input id="responsable" class="form-control requerido" title="Responsable">
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Entidad responsable</label></th>
                    <td>
						<div style="width: 97%;">
							<textarea id="entidad" class="form-control requerido" title="Entidad responsable"></textarea>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Número aciertos</label></th>
                    <td>
						<div style="width: 97%;">
							<input id="aciertos" class="form-control requerido" title="Número aciertos">
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Cantidad personas planeadas capacitar</label></th>
                    <td>
						<div style="width: 97%;">
							<input id="cantidad_personas_capacitadas_planeacion" class="form-control requerido" title="Cantidad personas planeadas capacitar">
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Cantidad personas capacitadas</label></th>
                    <td>
						<div style="width: 97%;">
							<input id="cantidad_personas_capacitadas_ejecucion" class="form-control" title="Cantidad personas capacitadas">
						</div>
                    </td>
                </tr>

                <tr>
                    <th style='width:30px'><label>Fecha inicio ejecución</label></th>
                    <td>
						<div style="width: 97%;">
							<?=DatePicker::widget([
                                'name' => 'fecha_inicio',
                                'id' => 'fecha_inicio',
                                // 'type' => DatePicker::TYPE_INPUT,
                                'options' => [
									'placeholder' => 'Fecha inicio', 
									'style' => 'width:120px', 
									'class' => 'form-control requerido',
									'title' => 'Fecha inicio ejecución',
									],
                                'language' => 'es',
                                'readonly' => true,
                                'pluginOptions' => [
                                    'format' => 'yyyy-mm-dd',
                                    'autoclose' => true,
                                    'todayHighlight' => true,
                                    'autoWidget' => true,
                                    // 'startDate' => "0d",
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
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					</td>
                </tr>

                <tr>
                    <th style='width:30px'><label>Fecha fin ejecución</label></th>
                    <td>
						<div style="width: 97%;">
							<?=DatePicker::widget([
                                'name' => 'fecha_fin',
                                'id' => 'fecha_fin',
                                // 'type' => DatePicker::TYPE_INPUT,
                                'options' => [
									'placeholder' => 'Fecha fin', 
									'style' => 'width:120px', 
									'class' => 'form-control requerido',
									'title' => 'Fecha fin ejecución',
								],
                                'language' => 'es',
                                'readonly' => true,
                                'pluginOptions' => [
                                    'format' => 'yyyy-mm-dd',
                                    'autoclose' => true,
                                    'todayHighlight' => true,
                                    'autoWidget' => true,
                                    // 'startDate' => "0d",
                                ],
								'pluginEvents' => [
								   "show" => "function(e) {
									}"
								]
                            ]);
                        ?>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					</td>
                </tr>

                <tr>
                    <th><label>Recursos</label></th>
                    <td>
						<div style="width: 97%;">
							<textarea id="recursos" class="form-control requerido" title="Recursos"></textarea>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Modelo evaluación</label></th>
                    <td>
						<div style="width: 97%;">
							<?=Select2::widget([
								'id' => 'modelo',
								'name' => 'modelo',
								'data' => $array_modelo_evaluacion,
								'language' => 'es',
								'options' => [
									'placeholder' => 'Seleccione ...',
									'class' => 'requerido',
									'data-id' => 'modelo',
									'title' => 'Modelo evaluación'
								],
								'pluginOptions' => ['allowClear' => true],
								'pluginEvents' => [
								   "select2:select" => "function() {
										$('#errorplaneacion').addClass('hide');
									}",
								   "select2:unselect" => "function() {
										$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir un Estado</label>');
										$('#errorplaneacion').removeClass('hide');
									}" 
								]
							]);
							?>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

            </table>
            <div id = "errorplaneacion" class="alert alert-danger hide" role="alert"></div>
        </div>
        <?php
    Modal::end();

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
    //Si ya se ingreso la fecha de cumplimiento no se puede editar. se rremplaza editable por texto
    $(function() {
        validaciones();
        $(document).on('pjax:success', function() {
            validaciones();
        });
    });

    $(document).on('pjax:complete', function() {
		$('[data-toggle="tooltip"]').tooltip();
    });

    function validaciones(){
        $("td div").each(function( index ) {
            if(this.id.indexOf('fecha_cumplimiento-cont') >=0 ){console.log($("#"+this.id+ " button").html());
                // if($("#"+this.id+ " button").html() == '<em>(vacío)</em>'){
                //     $("#"+this.id+ " button").html('-');
                // }

                if($("#"+this.id+ " button").html() != '-' && $("#"+this.id+ " button").html() != '<em>(vacío)</em>'){
                    value = $("#"+this.id+ " button").html();
                    $("#"+this.id+ " button").remove();
                    $("#"+this.id).html(value);
                }
            }
        });
    }

    function subir_soporte(id, tema){
        $(".divFile").html('<input id="file" name="file" type="file" multiple>');
        $("#loading").removeClass("hide");
        //Consultar archivos soporte
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=site%2Fconsultasoportecronograma'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {'id_elemento' : '<?=$id_formulario?>', 
                'id_actividad_cronograma': id, 
            },
            success: function (data) {
                $initialPreview = [];$initialPreviewConfig = [];
                if(data.success == 1){
                    console.log(data);
                    $("#loading").addClass("hide");
                    var ext_array = ['jpg', 'png', 'jpeg'];
                    if(data.success){
                        $.each(data.msg, function( index, value ) {
                            datos = value.split('|-|');
                            $caption = datos[1].replace(remove_accent('<?=$modulo?>')+' - ', "");
                            if(jQuery.inArray(datos[1].substr(-3), ext_array) >= 0){
                                $initialPreviewConfig.push({type: "image", caption: $caption, url: "index.php?r=site%2Feliminacionarchivos", key: datos[0]});
                            }

                            if(datos[1].substr(-3) == 'pdf'){
                                $initialPreviewConfig.push({type: "pdf", caption: $caption, url: "index.php?r=site%2Feliminacionarchivos", key: datos[0]});
                            } 
                            $initialPreview.push('<?=Yii::$app->request->baseUrl?>/uploads/'+datos[1]);
                        });
                    }

                    $("#file").fileinput({
                        language: 'es',
                        maxFileSize: '<?=Yii::$app->params["maxFileSize"]?>',
                        uploadUrl: "index.php?r=site%2Fguardadoarchivos",
                        purifyHtml: true,
                        options: {
                            enctype:  'multipart/form-data',
                            multiple: true,
                        },
                        uploadExtraData: {
                            nombre_modulo: '<?=$modulo?>',
                            id_elemento: '<?=$id_formulario?>',
                            id_campo: 'UploadDocument',
                            id_actividad_cronograma: id
                        },
                        previewClass: "bg-warning",
                        overwriteInitial: false,
                        initialPreviewAsData: true,
                        minFileCount: 0,
                        maxFileCount: 3,
                        showCaption: false,
                        showUpload: false,
                        showRemove: false,
                        browseClass: 'btn btn-primary btn-block',
                        allowedFileExtensions: ["jpg", "png","jpeg","pdf"],
                        initialPreview: $initialPreview,
                        initialPreviewDownloadUrl: 'uploads/'+remove_accent('<?=$modulo?>')+' - {filename}',
                        initialPreviewConfig: $initialPreviewConfig,
                        // // maxImageWidth: 100,
                        // // maxImageHeight: 100,
                        resizePreference: 'width',
                    }).on('filesorted', function(e, params) {
                        console.log('File sorted params', params);
                    }).on('fileuploaded', function(e, params) {
                        // console.log('File uploaded params', params);
                    });

                }
            }
        });

        $("#tema").html('TEMA: '+Base64.decode(tema));
        $("#soporte").modal('show');
    }

    function AgregarActividad(){
        var data = [];
        var validar = 'S';
        var informacion = {};
        var error = '';
        $('#errorplaneacion').addClass('hide');
        $("table#divTareas .requerido").each(function (index) {
			var title_campo = $(this).context.attributes.title.value;

            if(!this.value){
                validar = 'N';
                error+= '<li>'+title_campo+' <em>es obligatorio.</em></li>';
            }else{
                if(this.id == 'Intensidad' || this.id == 'periodicidad'|| this.id == 'cantidad_personas_capacitadas_planeacion'|| this.id == 'cantidad_personas_capacitadas_ejecucion'){
                    if(!$.isNumeric(this.value)){
                        validar = 'N';
                        error = '<li>El dato '+this.id+' <em>debe ser número.</em></li>';
                    }
                }
                informacion[this.id] = this.value;
            }
        });

        if(validar == 'N'){
			error = '<label><b>Error!</b> Verifique la siguiente información de la actividad.<br>'+error+'</label>';
            $('#errorplaneacion').html(error);
            $('#errorplaneacion').removeClass('hide');
            return false;
        }

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcrearactividad'?>',
            type: 'post',
            dataType: "json",
            data: informacion,
            success: function (data) {
                $('#actividad').modal('hide');
                lanzaRespuesta('CAMBIO ESTADO ORDENES', data);
            }
        });
    }
</script>