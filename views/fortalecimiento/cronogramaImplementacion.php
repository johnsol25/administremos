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
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista cronograma_implementacion-fortalecimiento");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}


// print_r($datos_graficar);die;
$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;

$readonly_estado = true;
$readonly_fecha_terminacion = true;
$readonly_observacion = true;
$content = '';
if(isset($permisos[3])){
    $readonly_estado = false;
    $readonly_fecha_terminacion = false;
    $readonly_observacion = false;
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
                        [
                            'attribute'=>'nombre',
                            'label' => 'Pilar',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
                            'headerOptions' => ['style' => 'min-width:50px !important;'], 
                        ],
                        [
                            'attribute'=>'actividad',
                            'vAlign'=>'middle',
                            'headerOptions' => ['style' => 'white-space: normal;'], 
                        ],
                        [
                            'attribute'=>'estado',
                            'vAlign'=>'middle',
                            'hAlign' => 'center',
                            'readonly' => $readonly_estado,
                            'headerOptions' => ['style' => 'white-space: normal;'],
                            'filterType'=>GridView::FILTER_SELECT2,
                            'filterWidgetOptions'=>[
                                'options' => ['placeholder' => 'Buscar estado...'],
                                'pluginOptions' => [
                                    'allowClear' => true
                                ],
                            ],
                            'filter'=> Yii::$app->params['estados_cronograma_implementacion'],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' => [
                                'header' => 'Estado', 
                                'size' => 'md',
                                'placement' => 'right',
                                'inputType' => Editable::INPUT_DROPDOWN_LIST,
                                'data'=> Yii::$app->params['estados_cronograma_implementacion'],
                                'formOptions' => [
                                    'action' => ['/fortalecimiento/elaboracion'],
                                ],
                                'pluginEvents' => [
                                    "editableSuccess" => 'function(event, val, form, data) {
                                        console.log(data); 
                                        if(data["success"] == 1){
                                            data["success"] = 1;
                                            data["msg"] = "Se asigno completo la tarea correctamente.";
                                            lanzaRespuesta("CRONOGRAMA DE IMPLEMENTACIÓN", data);
                                        }
                                        else{
                                            data["success"] = 0;
                                            data["msg"] = "Error al editar. Los cambios no fueron guardados.";
                                            lanzaRespuesta("CRONOGRAMA DE IMPLEMENTACIÓN", data);
                                        }
                                    }',
                                ],
                            ]
                        ],
                        [
                            'attribute' => 'fecha_inicio',
                            'label' => "Fecha Inicio",
                            'headerOptions' => ['style' => 'min-width: 90px; white-space: normal;'], 
                            'vAlign'=>'middle',
                            'hAlign' => 'center',
                            'filterType'=>GridView::FILTER_DATE,
                            'filterWidgetOptions' => [
                                'type' => DatePicker::TYPE_INPUT,
                                'language' => 'es',
                                'pluginOptions'=>[
                                    'format' => 'yyyy-mm-dd',
                                    'autoWidget' => true,
                                    'autoclose' => true,
                                ],
                            ],
                            // 'value' => function ($model) {
                            //     return $fecha_inicio = $model->fecha_inicio;    
                            // },
                        ],
                        [
                            'attribute' => 'fecha_terminacion_inicial',
                            'label' => "Fecha Terminación Inicial",
                            'headerOptions' => ['style' => 'white-space: normal;'], 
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
                            'attribute' => 'fecha_terminacion',
                            'hAlign' => 'center',
                            'vAlign' => 'middle',
                            'readonly' => $readonly_fecha_terminacion,
                            'headerOptions' => ['style' => 'white-space: normal;'], 
                            'filterType' => GridView::FILTER_DATE,
                            'filterWidgetOptions' => [
                                'type' => DatePicker::TYPE_INPUT,
                                'language' => 'es',
                                'pluginOptions'=>[
                                    'format' => 'yyyy-mm-dd',
                                    'autoWidget' => true,
                                    'autoclose' => true,
                                    'class'=>'form-control',
                                ],
                                'pluginEvents' => [
                                    "apply.datepicker" => "function() { apply_filter('fecha_terminacion') }",
                                ],
                            ],
                            'editableOptions' => function ($model, $key, $index) {
                                return [
                                    'header' => 'Fecha terminación',
                                    'size' => 'sm',
                                    'placement' => 'left',
                                    'inputType' => Editable::INPUT_DATE,
                                    'options' => [
                                        'pluginOptions' => [
                                            'language' => 'es',
                                            'format' => 'yyyy-mm-dd',
                                            'todayBtn' => true,
                                            'class'=>'form-control',
                                            'todayHighlight' => true,
                                            'startDate' => $model->fecha_inicio,
                                        ],
                                        'pluginEvents' => [
                                           "show" => "function(e) {}"
                                        ],
                                    ],
                                    'pluginEvents' => [
                                        'editableSuccess'=>'function(event, val, form, data) { 
                                            // console.log("Successful submission of value " + val); 
                                            if(data["success"] == 1){
                                                data["success"] = 1;
                                                data["msg"] = "Se asigno completo la tarea correctamente.";
                                                lanzaRespuesta("CRONOGRAMA DE IMPLEMENTACIÓN", data);
                                            }
                                            else{
                                                data["success"] = 0;
                                                data["msg"] = "Error al editar. Los cambios no fueron guardados.";
                                                lanzaRespuesta("CRONOGRAMA DE IMPLEMENTACIÓN", data);
                                            }
                                        }',
                                        'editableBeforeSubmit'=>'function(event, jqXHR) {}',
                                    ],
                                    'formOptions' => [
                                        'action' => ['/fortalecimiento/elaboracion'],
                                    ]
                                ];
                            },
                            'format' => 'raw',
                            'value' => function ($model) {
                                return ($model->fecha_terminacion != null)?$model->fecha_terminacion:'-';    
                            },
                        ],
                        [
                            'attribute'=>'responsable_principal',
                            'vAlign'=>'middle',
                            'hAlign' => 'center',
                            'headerOptions' => ['style' => 'max-width: 90px; white-space: normal;'],
                        ],
                        [
                            'attribute'=>'entregable',
                            'vAlign'=>'middle',
                            'hAlign' => 'center',
                            'headerOptions' => ['style' => 'max-width: 90px; white-space: normal;'],
                        ],
                        [
                            'attribute'=>'observacion',
                            'vAlign'=>'middle',
                            'readonly' => $readonly_observacion,
                            'headerOptions' => ['style' => 'white-space: normal;'],
                            'class' => 'kartik\grid\EditableColumn',
                            'editableOptions' => [
                                'header' => 'Fecha terminación', 
                                'size' => 'lg',
                                'placement' => 'left',
                                'inputType' => \kartik\editable\Editable::INPUT_TEXTAREA,                           
                                'formOptions' => [
                                    'action' => ['/fortalecimiento/elaboracion'],
                                ],
                                'pluginEvents' => [
                                    "editableSuccess" => 'function(event, val, form, data) { 
                                        console.log(data); 
                                        if(data["success"] == 1){
                                            location.reload();
                                        }
                                        else{
                                            alert("error al editar. Los cambios no fueron guardados");
                                        }
                                    }',
                                ],
                            ],
                        ],
                        [
                            'class' => 'yii\grid\ActionColumn',
                            // 'header' => '<span style="color:#fff">Soporte</span>',
                            'headerOptions' => ['style' => 'color:#337ab7'],
							'contentOptions'=>[ 'style'=>'width: 1%;font-size:12px !important;'],
                            'template' => '{AbrirSoporte}',
                            'buttons' => [
                                'AbrirSoporte' => function ($url, $model, $key) {
                                    return 
                                    Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
                                        [
                                        // 'value'=> Url::to(['vehiculo/solicitudtrabajo', 'model' => '']),
                                        // 'id' => $model,
                                        'class'=>'text-black',
                                        'onclick' => "subir_soporte($key, '".TRIM($model['actividad'])."')",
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

                    $nombre_archivo = 'CRONOGRAMA DE ACTIVIDADES IMPLEMENTACIÓN PESV';
                    echo GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        // 'options'=>['style' => 'white-space:nowrap;'],
                        // 'tableOptions'=>['style' => 'font-size:0.8em'/*, 'class'=>'table-striped table-bordered table-condensed'*/],
                        // 'options' => ['style' => Yii::$app->params['tamanio_letra_tabla']],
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
                  <h4 class="alert-heading"><label>Cumplimiento tareas ejecutadas</label></h4>
                  <p><label>El porcentaje de cumplimiento es </label>
                    <?php
                    // Se verifica todos los estados de las actividades. Sino existe uno lo agregamos
                    $array_new = [];$ind=0;
                    foreach (Yii::$app->params['estados_cronograma_implementacion'] as $key => $value) {
                        $existe = 0;        
                        foreach ($datos_graficar as $value) {
                            if($value['estado'] == $key){
                                $array_new[$ind] = $value;
                                $existe = 1;
                            }
                        }
                        if($existe == 0){
                            $array_new[$ind]=['estado'=>$key, 'cant'=>0];
                        }
                        $ind++;
                    }
                    $datos_graficar = $array_new;

                    echo 
                   number_format(
                    ((isset($datos_graficar[2]['cant']))?(int)$datos_graficar[2]['cant']:0)
                    /
                    (
                        ((isset($datos_graficar[0]['cant']) && $datos_graficar[0]['cant'] > 0)?(int)$datos_graficar[0]['cant']:1)+((isset($datos_graficar[1]['cant']) && $datos_graficar[0]['cant'] > 0)?(int)$datos_graficar[1]['cant']:1)+((isset($datos_graficar[2]['cant']) && $datos_graficar[0]['cant'] > 0)?(int)$datos_graficar[2]['cant']:1)
                    )
                    ,3) * 100 . "%";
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
                                'text' => 'INDICADOR EJECUCIÓN ACTIVIDADES',
                            ],
                            'xAxis' => [
                                'categories' => ['Estado actividades'],
                            ],
                            'labels' => [
                                'items' => [
                                    [
                                        'html' => 'Ejecución actividades cronograma',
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
                                    'name' => (isset($datos_graficar[0]['estado']))?(string)$datos_graficar[0]['estado']:'',
                                    'data' => [(isset($datos_graficar[0]['cant']))?(int)$datos_graficar[0]['cant']:0],
                                    'dataLabels' => ['enabled' => true],
                                    'color' => 'yellow',
                                ],
                                [
                                    'type' => 'column',
                                    'name' => (isset($datos_graficar[1]['estado']))?(string)$datos_graficar[1]['estado']:'',
                                    'data' => [(isset($datos_graficar[1]['cant']))?(int)$datos_graficar[1]['cant']:0],
                                    'dataLabels' => ['enabled' => true],
                                    'color' => 'red',
                                ],
                                [
                                    'type' => 'column',
                                    'name' => (isset($datos_graficar[2]['estado']))?(string)$datos_graficar[2]['estado']:'',
                                    'data' => [(isset($datos_graficar[2]['cant']))?(int)$datos_graficar[2]['cant']:0],
                                    'dataLabels' => ['enabled' => true],
                                    'color' => 'green',
                                ],
                                [
                                    'type' => 'column',
                                    'name' => 'Total Actividades',
                                    'data' => [
                                        ((isset($datos_graficar[0]['cant']))?(int)$datos_graficar[0]['cant']:0)
                                        +                                    
                                        ((isset($datos_graficar[1]['cant']))?(int)$datos_graficar[1]['cant']:0)
                                        +
                                        ((isset($datos_graficar[2]['cant']))?(int)$datos_graficar[2]['cant']:0)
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
        'header'=>'<h4>Soportes actividad</h4>',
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
        'header'=>'<h4><label>ACTIVIDAD CRONOGRAMA IMPLEMENTACIÓN</label></h4>',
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
                    <th width="20%"><label>Pilar</label></th>
                    <td>
						<div style="width: 97%;">
							<?=Select2::widget([
								'id' => 'pilar',
								'name' => 'pilar',
								'data' => $array_pilares,
								'language' => 'es',
								'options' => [
									'placeholder' => 'Seleccione ...',
									'class' => 'requerido',
									'data-id' => 'pilar',
								],
								'pluginOptions' => ['allowClear' => true],
								'pluginEvents' => [
								   "select2:select" => "function() {
										$('#errorplaneacion').addClass('hide');
									}",
								   "select2:unselect" => "function() {
										$('#errorplaneacion').html('<label><b>Error!</b> Se debe elegir un Pilar</label>');
										$('#errorplaneacion').removeClass('hide');
									}" 
								]
							]);
							?>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Actividad</label></th>
                    <td>
						<div style="width: 97%;">
							<textarea id="actividad" class="form-control requerido"></textarea>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Estado</label></th>
                    <td>
						<div style="width: 97%;">
							<?=Select2::widget([
								'id' => 'estado',
								'name' => 'estado',
								'data' => Yii::$app->params['estados_cronograma_implementacion'],
								'language' => 'es',
								'options' => [
									'placeholder' => 'Seleccione ...',
									'class' => 'requerido',
									'data-id' => 'estado',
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

                <tr>
                    <th style='width:30px'><label>Fecha Inicio</label></th>
                    <td>
						<div style="width: 97%;">
							<?=DatePicker::widget([
									'name' => 'fecha_inicio',
									'id' => 'fecha_inicio',
									// 'type' => DatePicker::TYPE_INPUT,
									'options' => ['placeholder' => 'Fecha inicio', 'style' => 'width:120px', 'class' => 'form-control requerido'],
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
											$('#fecha_terminacion').val('');
											$('#fecha_terminacion').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
										}"
									]
								]);
							?>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th style='width:30px'><label>Fecha Terminación Inicial</label></th>
                    <td>
						<div style="width: 97%;">
							<?=DatePicker::widget([
									'name' => 'fecha_terminacion',
									'id' => 'fecha_terminacion',
									// 'type' => DatePicker::TYPE_INPUT,
									'options' => ['placeholder' => 'Fecha terminación', 'style' => 'width:120px', 'class' => 'form-control requerido'],
									'language' => 'es',
									'readonly' => true,
									'pluginOptions' => [
										'format' => 'yyyy-mm-dd',
										'autoclose' => true,
										'todayHighlight' => true,
										'autoWidget' => true,
										'startDate' => "0d",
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
                    <th><label>Responsable Principal</label></th>
                    <td>
						<div style="width: 97%;">
							<textarea id="responsable" class="form-control requerido"></textarea>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>

                <tr>
                    <th><label>Entregable</label></th>
                    <td>
						<div style="width: 97%;">
							<textarea id="entregable" class="form-control requerido"></textarea>
						</div>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </td>
                </tr>
 
                <tr>
                    <th><label>Observación</label></th>
                    <td>
						<div style="width: 97%;">
							<textarea id="observacion" class="form-control requerido"></textarea>
						</div>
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
    //Si ya se ingreso la fecha de terminacion no se puede editar. se rremplaza editable por texto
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
            if(this.id.indexOf('fecha_terminacion-cont') >=0 ){
                if($("#"+this.id+ " button").html() != '-'){
                    value = $("#"+this.id+ " button").html();
                    $("#"+this.id+ " button").remove();
                    $("#"+this.id).html(value);
                }
            }

            if(this.id.indexOf('estado-cont') >=0 ){
                if($("#"+this.id+ " button").html() == 'SI (EJECUTADAS)'){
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

        $("#tema").html('ACTIVIDAD: '+tema);
        $("#soporte").modal('show');
    }

    function AgregarActividad(){
        var data = [];
        var validar = 'S';
        var informacion = {};
        $('#errorplaneacion').addClass('hide');
        $("table#divTareas .requerido").each(function (index) {
            if(!this.value && this.id != 'observacion' ){
                validar = 'N';
            }else{
                informacion[this.id] = this.value;
            }
        });

        if(validar == 'N'){
            $('#errorplaneacion').html('<label><b>Error!</b> Se debe completar la información de la actividad.</label>');
            $('#errorplaneacion').removeClass('hide');
            return false;
        }

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento%2Fcrearactividad'?>',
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