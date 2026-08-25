<?php

/* @var $this yii\web\View */


use yii\helpers\Html;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use kartik\editable\Editable; //https://github.com/kartik-v/yii2-editable
use kartik\widgets\DatePicker;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\ActiveForm;
use yii\data\ArrayDataProvider;





if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista manto_preventivo-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$readonly_variable = true;
$CheckboxColumn = [];
if(isset($permisos[3])){
    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
                                return [
                                    'id'=>"chk_$model[id_plan_trabajo]", 
                                    'onclick'=>"",
                                     'data-toggle'=>'tooltip',
                                     'data-placement'=>'bottom',
                                     'data-html'=>'true',
                                     'title' => '<label>Marcar tarea</label>',
                                ];
                            },
                        ];
	$readonly_variable = false;
}

Yii::$app->params['politica_manto'] = $info_var_ctrl;
?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    #export_content{
        display: none !important;
    }
	
    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
	
	.krajee-datepicker{
		font-size: 0.92em !important;
		color: #428bca !important;
		background: none !important;
		border: none !important;
		margin: 0 !important;
		padding: 2px 1px !important;
		text-decoration: none !important;
		cursor: pointer !important;
		border-bottom: 1px dashed !important;
		width: auto !important;
	}

	#myModal .select2{
		width: 100% !important;
	}
</style>

<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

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
?>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="min-height: 500px !important;">
					<img id = "img_ayuda" title = "ayuda sobre módulo" src = "<?=Yii::$app->request->baseUrl?>/img/application/ayuda.jpg"/>
                    <!-- FILTRO PARA BUSQUEDA -->
					<?php ActiveForm::begin(['action' => '', 'id' => 'formulario', 'method' => 'post',]);?>
                    <div class="panel panel-default">
                        <div class="panel-body">
							<div class="col-md-1 text-left"><label><b>Activo</b></label></div>
						
                            <div class="col-md-4 col-xs-12">
                                <?php // echo 'vehiculo_consultado='.$vehiculo_consultado;
                                    $array = [];
                                    foreach ($vehiculos_empresa as $key => $value) {
                                        foreach ($value as $key1 => $value1) {
                                            if($key1 <> 'nombre'){
												$array[$value['nombre']] = $value1;
											}
                                        }
                                    }
								
                                    echo Select2::widget([
                                        'id' => 'lista_vehiculos',
                                        'name' => 'lista_vehiculos',
                                        'data' => $array,
										'value' => $vehiculo_consultado,
                                        'language' => 'es',
                                        'options' => [
                                            'placeholder' => 'Seleccione ...',
											'class' => 'filtros',
                                        ],
                                        'pluginOptions' => ['allowClear' => true],
                                        'pluginEvents' => [
                                           "select2:select" => "function() {
												variablesControl(this.value);
                                            }",
                                           "select2:unselect" => "function() {
												variablesControl(this.value);
                                            }" 
                                        ]
                                    ]);
                                ?>
                            </div>

							<div class="col-md-2 col-xs-12"><label><b>variable control</b></label></div>

                            <div class="col-md-3 col-xs-12">
                                <?php
                                    echo Select2::widget([
                                        'id' => 'variable_control',
                                        'name' => 'variable_control',
                                        // 'data' => $array_variable_control,
										// 'value' => $variable_consultada,
                                        'language' => 'es',
                                        'options' => [
                                            'placeholder' => 'Seleccione ...',
											'class' => 'filtros'
                                        ],
                                        'pluginOptions' => ['allowClear' => true],
                                        'pluginEvents' => [
                                           "select2:select" => "function() {
    
                                            }",
                                           "select2:unselect" => "function() {

                                            }" 
                                        ]
                                    ]);
                                ?>
                            </div>						

                            <div class="col-md-2">
                                <input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success" onclick ='javascript:$("#loading").addClass("hide");'>
                            </div>
                        </div>
                    </div>
					<?php ActiveForm::end();?>
                    <?php if(isset($permisos[3])){?>
						<div class="col-md-12 col-xs-12">
							<div class="col-md-2 col-xs-6"><label>valor variable inicial</label></div>
							<div class="col-md-2 col-xs-6">
								<?= Html::textInput('valor_variable_inicial', '',['id' => 'valor_variable_inicial', 'class' => 'form-control',]); ?>
							</div>

							<div class="col-md-1 col-xs-2">
								<button type="button" id="asignarvalor" name="asignar_marcadas" class="btn btn-xs btn-primary kv-editable-submit glyphicon glyphicon-save"  data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Asociar valor variable inicial a las tareas marcadas</label>"  onclick =''><label></label></button>
							</div>
						</div>	
					<?php }?>
					
					<!-- LISTA TAREAS PARA INICIALIZAR -->
					<div class="col-md-12 col-xs-12" id="div_lista_tareas">
						<?php
							$gridColumns = [
								// 'id_plan_trabajo',
								// 'id_activo',
								[
									'label' => 'activo',
									'attribute' => 'codigo',
									'hAlign' => 'center',
									'vAlign' => 'middle',
									'format' => 'raw',
									'headerOptions' => ['style' => 'width: 10%; white-space: normal;'], 
								],
								[
									'label' => 'tarea',
									'attribute' => 'nombre',
									'vAlign' => 'middle',
								],
								[
									'attribute' => 'tipo_politica',
									'vAlign' => 'middle',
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
									'label' => 'VALOR VARIABLE ACTIVO',
									'attribute' => 'variable_activo',
									'hAlign' => 'center',
									'vAlign' => 'middle',
								],
							];
							
							$nombre_archivo = 'INICIALIZACIÓN PLAN DE MANTENIMIENTO';
							echo GridView::widget([
								'dataProvider' => $dataProvider,
								'filterModel' => $searchModel,
								'options' => ['id' => 'tabla_tareas', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
								'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
								// 'columns' => $gridColumns,
								'columns' => array_merge(
									$gridColumns, [
									[
										'attribute'=>'valor_variable',
										'hAlign' => 'center',
										'vAlign'=>'middle',
										'headerOptions' => ['style' => 'width: 10%; white-space: normal;'], 
										'class'=>'kartik\grid\EditableColumn',
										'editableOptions' =>  function ($model, $key, $index){
											// echo "<pre>";print_r($model);
											return [
												'header' => 'valor inicial', 
												'name' => 'valor_variable',
												'format' => 'raw',
												'id' => 'valor_variable_'.$model['id_plan_trabajo'],
												'value' => $model['valor_variable'],
												'size' => 'xs',
												'placement' => 'left',
												'inputType' => \kartik\editable\Editable::INPUT_TEXT,
												'afterInput' => function ($form, $widget) use ($model, $index) {
													return Select2::widget([
														'name' => 'hijas',
														'data' => ['N' => 'NO', 'S' => 'SI'],
														'options' => ['multiple' => false, 'placeholder' => '¿asignar valor a tareas hijas?']
													]);
												},
												'formOptions' => [
													'method' => 'post',
													'action' => ['/planmanto/fechasprograma', 'editableKey' => $model['id_plan_trabajo'], 'valor_variable' => $model['variable_activo']],
												],
												'pluginEvents' => [
													"editableSuccess" => 'function(event, val, form, data) {
														lanzaRespuesta("FECHAS DEL PLAN", data);
													}',
													"editableBeforeSubmit" => "function(event, jqXHR) {}",
													"editableSubmit"=>"function(event, val, form, jqXHR) {}",
												],
											];
										},
									],
									[
										'label' => 'FECHA EJECUCIÓN INICIAL',
										'hAlign' => 'center',
										'vAlign'=>'middle',
										'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7; font-size: 0.8em !important;'],
										'format' => 'raw',
										'value' => function ($model) {
											$ied_estimado_diario = Yii::$app->params['politica_manto']['ied'];

											// echo '<br>valor_variable'.$model['valor_variable'];
											// echo '<br>ultimo_valor_variable'.$model['ultimo_valor_variable'];
											// echo '<br>ultima_fecha_variable'.$model['ultima_fecha_variable'];
											// echo '<br>-------------<br/>';

											$dias = floor(($model['valor_variable'] - $model['ultimo_valor_variable'])/ $ied_estimado_diario);
											if($dias<0)
												$fecha = date("Y-m-d", strtotime($model['ultima_fecha_variable']." $dias days"));
											else
												$fecha = date("Y-m-d", strtotime($model['ultima_fecha_variable']."+ $dias days"));
											
											return DatePicker::widget([
												'name' => 'fecha_inicio_'.$model['id_plan_trabajo'],
												'id' => 'fecha_inicio_'.$model['id_plan_trabajo'],
												'type' => DatePicker::TYPE_INPUT,
												'value' => $fecha,
												'options' => ['placeholder' => 'Fecha vencimiento', 'class' => 'text-center'],
												'language' => 'es',
												'readonly' => true,
												'removeButton' => false,
												'pluginOptions' => [
													'format' => 'yyyy-mm-dd',
													'autoclose' => true,
													'todayHighlight' => true,
													'autoWidget' => true,
													'startDate' => "0d",
												],
												'pluginEvents' => [
												   "changeDate" => "function(e) {
													   // alert('fecha = ' + this.value)
													   // alert('ied_estimado_diario = ' + '$ied_estimado_diario');
													   // alert('ultima_fecha_variable = ' + '$model[ultima_fecha_variable]');
													   // alert('ultimo_valor_variable = ' + '$model[ultimo_valor_variable]');
													   
													   actualizar_planmanto('$model[id_plan_trabajo]', this.value, '$ied_estimado_diario', '$model[ultima_fecha_variable]', '$model[ultimo_valor_variable]');
													}"
												]
											]);
										},
									],
									/*
									[
										'label' => 'FECHA EJECUCIÓN INICIAL',
										'hAlign' => 'center',
										'vAlign'=>'middle',
										'headerOptions' => ['style' => 'width:10%; white-space: normal; color: #337ab7; font-size: 0.8em !important;'],
										'format' => 'raw',
										'value' => function ($model) {
											// if($model['valor_variable'] < $model['ultimo_valor_variable']){
												// $dias = floor($model['valor_variable']/Yii::$app->params['politica_manto']['ied']);
												// return date("Y-m-d", strtotime($model['fecha_inicio_operacion']."+ $dias days"));
											// }else{
												// $ied_estimado_diario = Yii::$app->params['politica_manto']['ied'];
												// $dias = floor(($model['valor_variable'] - $model['ultimo_valor_variable'])/ $ied_estimado_diario);
												// // echo 'ied_estimado_diario: '.$ied_estimado_diario.'<br>';
												// // echo 'valor_variable: '.$model['valor_variable'].'<br>';
												// // echo 'ultimo_valor_variable: '.$model['ultimo_valor_variable'].'<br>';
												// // echo 'ultima_fecha_variable: '.$model['ultima_fecha_variable'].'<br>';
												// // echo 'dias: '.$dias.'<br>';
												// return date("Y-m-d", strtotime($model['ultima_fecha_variable']."+ $dias days"));
											// }
											
											$ied_estimado_diario = Yii::$app->params['politica_manto']['ied'];
											$dias = floor(($model['valor_variable'] - $model['ultimo_valor_variable'])/ $ied_estimado_diario);
											if($dias<0)
												return date("Y-m-d", strtotime($model['ultima_fecha_variable']." $dias days"));
											else
												return date("Y-m-d", strtotime($model['ultima_fecha_variable']."+ $dias days"));
											
										},
									],
									*/
									$CheckboxColumn,
								]),
								'pjax' => true,
								'panel' => [
									'beforeOptions' => ['class'=>'kv-panel-before'],
									'footer' => true,
									'heading' => false,
								],
								'toolbar' =>  [
									// '{toggleData}', // boton todo
									'{export}',
									['content' =>
										Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'title' => 'Exportar todo', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()']),
									],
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
					</div>
				</div>
			</div>
        </div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
var titulo_msj = '<label>FECHAS PLAN</label>';
var array_nota_ayuda = <?php echo json_encode($array_nota_ayuda, JSON_FORCE_OBJECT)?>;
var lista_aprobar = '';
    $(document).ready(function(){
		data = [];

		// Se selecciona variable dada por el usuario al realiza una consulta
		if('<?=$vehiculo_consultado?>'){
			variablesControl(<?=$vehiculo_consultado?>);
			$("#variable_control").val(<?=$variable_consultada?>);
		}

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
		
		// Asignación masiva valor variable inicial
		$('#asignarvalor').click(function () {
			if(!$.isNumeric($('#valor_variable_inicial').val())){
				data['success'] = 0;
				data['msg'] = '<label>Valor variable asignar no es válido.</label>';       
				event.preventDefault();
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			if(parseInt('<?=Yii::$app->params['variable_control']->attributes['valor_variable']?>') > parseInt($('#valor_variable_inicial').val())){
				data['success'] = 0;
				data['msg'] = '<label>El valor asignar no puede ser menor que al valor actual del activo.</label>';       
				event.preventDefault();
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			lista_aprobar = '';
			$("#div_lista_tareas table tbody input:checkbox:checked").each(function (index) {
				lista_aprobar+= $(this).attr('id').replace('chk_','')+';';
			});

			if(lista_aprobar == ''){
				data['success'] = 0;
				data['msg'] = '<label>debe elegir por lo menos una tarea para asignar el valor de la variable inicial</label>';
				lanzaRespuesta(titulo_msj, data);
				return false;
			}
		
			var cadena_campo_hijas = "<table width = '100%'>";
			cadena_campo_hijas+= "<tr>";
			cadena_campo_hijas+= "<th width = '40%'><label>VALOR VARIABLE INICIAL: </label></th>";
			cadena_campo_hijas+= "<td width = '60%'><label class='form-control'>"+ $('#valor_variable_inicial').val()+"</label></td>";
			cadena_campo_hijas+= "</tr>";
			cadena_campo_hijas+= "<tr>";
			cadena_campo_hijas+= "<td colspan = '2' width = '100%'><select id='hijas' name='hijas'><option value='N'>NO</option><option value='S'>SI</option></select></td>";
			cadena_campo_hijas+= "</tr>";
			cadena_campo_hijas+= "</table>";
			cadena_campo_hijas+= "<div id = 'error_hijas' class='alert alert-danger hide'><label style = 'font-size: 0.6em !important'><em>error! se debe decidir si desea incluir las tareas hijas en la asignación de fecha inicial.</em></label></div>";

			lanzaConfirmacion(titulo_msj,cadena_campo_hijas, 'guardarValor()');
			$('.okay-button').addClass('hide');
			$('.kv-popover-active').popoverX('hide');

			$("#hijas").select2({
				'placeholder': '¿Asignar valor a tareas hijas?',
				'allowClear': true,
				'theme': "krajee",
			}).on("select2:select", function(e) {
				$('#error_hijas').addClass('hide');
				$('.okay-button').removeClass('hide');
			}).on("select2:unselect", function(e) {
				$('#error_hijas').removeClass('hide');
				$('.okay-button').addClass('hide');
			}).on("select2:opening", function(){
				$("#myModal").removeAttr("tabindex", "-1");
			}).on("select2:close", function(){ 
				$("#myModal").attr("tabindex", "-1");
			});
			
			$("#hijas").val('').trigger('change');
		});
		
        $('#consultar').click(function () {
			$("#loading").removeClass("hide");
			if($('.kv-popover-active').length)
				$('.kv-popover-active').popoverX('hide');
			
			var datos_completos = 'S';
			$(" input.filtros, select.filtros").each(function() {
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
			
            $("#formulario").submit();
        }); 
    });

	function variablesControl(id_activo){
		$('#variable_control').find('option').remove().end();
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=planmanto%2Fvariableactivo'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_activo':id_activo},
			success: function (data) {
                $.each(data,function (i1,v1) {
                    $("#variable_control").append(new Option(v1, i1));
                });
				$('#variable_control').val('').trigger('change');	
			}
		});
	}
	
	function guardarValor(){
		$("#loading").removeClass("hide");
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=planmanto%2Fasignacionvalorinicial'?>',
			type: 'post',
			dataType: "json",
			data: {'valorvariable': $('#valor_variable_inicial').val(), 'id_plan': lista_aprobar, 'hijas': $('#hijas').val()},
			success: function (data) {console.log(data);
				$('#formato').modal('hide');
				$("#loading").addClass("hide");
				lanzaRespuesta(titulo_msj, data);
			}
		});
	}
	
	function actualizar_planmanto(id_plan_trabajo, fecha, ied_estimado_diario, ultima_fecha_variable, ultimo_valor_variable){
		// alert('fecha = '+fecha)
		// alert('ied_estimado_diario = '+ied_estimado_diario)
		// alert('ultima_fecha_variable = '+ultima_fecha_variable)
		// alert('ultimo_valor_variable = '+ultimo_valor_variable);
		// alert(diasEntreFechas(ultima_fecha_variable, fecha));
		valor_variable_inicial = parseFloat(ultimo_valor_variable)+(parseFloat(ied_estimado_diario)*diasEntreFechas(ultima_fecha_variable, fecha));
		// alert('valor_variable_inicial = '+valor_variable_inicial)
		$('#valor_variable_'+id_plan_trabajo, ).val(valor_variable_inicial).trigger('change');
		$('#valor_variable_'+id_plan_trabajo+'-targ').html(valor_variable_inicial);

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=planmanto%2Factualizarvalorvariable'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'id_plan_trabajo': id_plan_trabajo, 'valor_variable': valor_variable_inicial},
			success: function (data) {
				console.log(data);
				lanzaRespuesta(titulo_msj, data);
			}
		});
	}

	function descargaExcel(){
		data = [];
		if(!$("#lista_vehiculos").val() || !$("#variable_control").val()){
				data['success'] = 0;
				data['msg'] = '<label>Se debe seleccionar el activo y la variables de control.</label>';
				lanzaRespuesta(titulo_msj, data);return false;
		}

		var lista_filtros = '';
        $("#tabla_tareas-filters input, select").each(function(){
            // console.log(this);
			if(this.value){
				valor = this.value;
				if(this.name == 'lista_vehiculos'){
					valor = '<?=$vehiculo_consultado?>';
				}
				if(this.name == 'variable_control'){	
					valor = '<?=$variable_consultada?>';
				}				
				lista_filtros+=this.name+' = '+valor+"&";
			}
        });

		// Si no hay registro en la tabla debe exportar nada por lo cual se asigna una consulta que devuelva vacio
		if($("#tabla_tareas-container > table > tbody > tr > td").length == 1){
			lista_filtros+="codigo = ''"
		}
		
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="inicializar" />' +
		  '<input type="text" name="filtros" value="'+lista_filtros+'" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
	
</script>