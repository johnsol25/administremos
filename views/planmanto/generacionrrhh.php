<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;


/* @var $this yii\web\View */
/* @var $searchModel app\models\TareaTeoricaSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-humano-empleados");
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
$CheckboxColumn = [];
if(isset($permisos[2])){
    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
								return [
									'id'=> "chk_".base64_encode(json_encode($model)), 
									'data-toggle'=>'tooltip',
									'data-placement'=>'left',
									'data-html' => 'true',
									'title' => '<label>Marcar tarea</label>', 
								];
                            },
                        ];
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

					<div id = "sinAprobar" class="panel-body">
						<?php 
						ActiveForm::begin(['action' => '', 'id' => 'formulario', 'method' => 'post',]);
						?>
						<div class="panel panel-default">
							<div class="panel-body">
								<div class="filtros col-md-6 text-left"><label><b>Empleado</b></label>
									<?php //echo 'vehiculo_consultado='.$vehiculo_consultado;
										$array = [];
										foreach ($vehiculos_empresa as $key => $value) {
											foreach ($value as $key1 => $value1) {
												if($key1 <> 'nombre')
												  $array[$value['nombre']] = $value1;  
											}
										}
										echo Select2::widget([
											'id' => 'lista_vehiculos',
											'name' => 'lista_vehiculos',
											'data' => $array,
											'value' => $vehiculo_consultado,
											'size' => Select2::SMALL,
											'language' => 'es',
											'options' => [
												'placeholder' => 'Seleccione ...',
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

								<div class="filtros col-md-2 col-xs-6"><label><b>fecha fin</b></label>
									<?php
										$hoy = date ('Y-m-d');
										$nuevafecha = strtotime ('+'.Yii::$app->params['limite_anios_generar_planmanto'].' year' , strtotime($hoy)); //Se añade un año mas
										$nuevafecha = date ('Y-m-d',$nuevafecha);
										echo DatePicker::widget([
											'name' => 'fecha_final',
											'id' => 'fecha_final',
											'value' => $fecha_final,
											'pickerButton' => false,
											'options' => ['placeholder' => 'Hasta'],
											'language' => 'es',
											'readonly' => true,
											'pluginOptions' => [
												'format' => 'yyyy-mm-dd',
												'autoclose' => true,
												'todayHighlight' => true,
												'autoWidget' => true,
												// 'startDate' => $hoy,
												'endDate' => $nuevafecha,
											],
											'pluginEvents' => [
											   "changeDate" => "function(e) {
												}"
											]
										]);
									?>
								</div>

								<div class="col-md-2 col-xs-12 text-center">
									<div class="col-md-12 clearfix"><br></div>
									<input type="submit" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
								</div>
							</div>
						</div>

						<?php
							$mensaje_variable_control = '<label>Usted esta generando un plan de mantenimiento anterior a la fecha de hoy.</label>';
							if($items[0]['vlr_var_ejecucion'] < $items[0]['ultimo_valor_variable']){
								?><div class="col-md-12"><h4><span class="label label-warning"><?=$mensaje_variable_control?></span></h4></div><?php
							}

							Yii::$app->params['fecha_final'] = $fecha_final;
							$campos_no_mostrar = array('parte', 'id_plan_trabajo', 'id_tarea_politica', 'id_tarea_teorica', 'id_activo', 'id_variable_control', 'vlr_actual_var', 'max_valor_variable_generado');
							$searchAttributes = [];
							$searchModel = [];
							$searchColumns = [];

							if(isset($items[0])){
								foreach ($items[0] as $key => $value) {
									$searchAttributes[]=$key;
								}

								foreach ($searchAttributes as $searchAttribute) {
									$filterName = $searchAttribute;
									$filterValue = Yii::$app->request->getQueryParam($filterName, '');
									$searchModel[$searchAttribute] = $filterValue;

									$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
									if($searchAttribute == 'fecha_ejecucion'){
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

									if($searchAttribute == 'variable_control'){
										$filer = Select2::widget([
											'name' => $searchAttribute,
											'data' => $lista_variable_control,
											'value' => $filterValue,
											// 'hideSearch' => true,
											'options' => [
												'multiple' => false,
												'placeholder' => 'Seleccione ...',
												'class' => 'form-control'
											],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
									}

									if($searchAttribute == 'tipo_politica'){
										$filer = Select2::widget([
											'name' => $searchAttribute,
											'data' => $lista_tipo_politica,
											'value' => $filterValue,
											// 'hideSearch' => true,
											'options' => [
												'multiple' => false,
												'placeholder' => 'Seleccione ...',
												'class' => 'form-control'
											],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
									}

									if(!in_array($searchAttribute, $campos_no_mostrar)){
										$labelAttribute = $searchAttribute;
										if($searchAttribute == 'activo'){
											$searchColumns[] = [
												'label' => 'Empleado',
												'attribute' => $searchAttribute,
												'filter' => $filer,
												'value' => $searchAttribute,
												// 'contentOptions'=> ['style'=>'width: 10%;'],
												'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;'],
												'hAlign' => 'center',
												'vAlign' => 'middle',
											];
										}else{
											$searchColumns[] = [
												'attribute' => $searchAttribute,
												'filter' => $filer,
												'value' => $searchAttribute,
												// 'contentOptions'=> ['style'=>'width: 10%;'],
												'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;'],
												'hAlign' => 'center',
												'vAlign' => 'middle',
											];
										}
									}
									
									$items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
										return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
									});
								}

								ActiveForm::end();

								$nombre_archivo = 'PLAN MANTENIMIENTO';
								echo GridView::widget([
									'dataProvider' => new ArrayDataProvider([
										'allModels' => $items,
										'sort' => [
											'attributes' => $searchAttributes,
										],
										'pagination' => [
											'pageSize' => 100,
										],
									]),
									'filterUrl' => ['generacionprogramarrhh', 'params' => [
											'lista_vehiculos' => $vehiculo_consultado, 
											'fecha_inicio' => $fecha_inicio, 
											'fecha_final' => $fecha_final
										]
									],	
									'filterModel' => $searchModel,
									'options' => ['id' => 'lista_tareas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
									'columns' => array_merge(
										$searchColumns, [
										[
											'class' => 'yii\grid\ActionColumn',
											'header' => '<span style="color:#fff">___</span>',
											'headerOptions' => ['style' => 'color:#337ab7; width:2%'],
											'contentOptions'=>[ 'style'=>'width: 1%;font-size:12px !important;'], 
											'template' => '{proyeccion}',
											'buttons' => [
												'proyeccion' => function ($url, $model, $key) {
													return 
													Html::button("<span class='glyphicon glyphicon-stats'></span>",
													[
														'value'=> Url::to(['planmanto/planproyectado', 'model' => base64_encode(json_encode($model)), 'fecha_final' => Yii::$app->params['fecha_final'], 'id_area' =>  Yii::$app->params['id_area_gestion_rrhh']]),
														'id' => $key,
														'class'=>'text-black',
														'onclick' => "f($key)",
														'data-toggle'=>'tooltip',
														'data-placement'=>'left',
														'data-html' => 'true',
														'title' => '<label>PROYECCIÓN EJECUCIONES TAREA</label>', 
														'style' => 'border:0; background:transparent',
													]);
												},
											],
										],
										$CheckboxColumn 
									]),
									'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
									// 'pjax' => true,
									'panel' => [
										'beforeOptions' => ['class'=>'kv-panel-before'],
										'footer' => true,
										'heading' => false,
									],
									'toolbar' =>  [
										Html::button('<i class="glyphicon glyphicon-ok"></i> Generar plan', ['id' => 'generacion', 'type' => 'button', 'title' => 'Generar plan', 'class' => 'text-primary btn btn-danger',]),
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
							}else{
								echo '<table class="kv-grid-table table table-hover table-bordered table-striped table-condensed"><thead><tr><th><label>Sin resultados</label></th></tr></thead></table>';
								ActiveForm::end();
							}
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

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
    Modal::end();
	$vlr_var_ejecucion = !empty($items[0]['vlr_var_ejecucion'])?$items[0]['vlr_var_ejecucion']:'-1';
	$ultimo_valor_variable = $items[0]['ultimo_valor_variable']?$items[0]['ultimo_valor_variable']:'-1';
?>
<script type="text/javascript">
	var titulo_msj = '<label>Generación plan mantenimiento</label>';
	var array_prioridad = <?php echo json_encode($array_prioridad, JSON_FORCE_OBJECT)?>;
	var array_subproceso = <?php echo json_encode($array_subproceso, JSON_FORCE_OBJECT)?>;
	var array_nota_ayuda = <?php echo json_encode($array_nota_ayuda, JSON_FORCE_OBJECT)?>;
    $(document).ready(function(){
		data = [];
		if(<?=$vlr_var_ejecucion ?> < <?=$ultimo_valor_variable?>){
			data['success'] = 0;
			data['msg'] = '<label>'+'<?=$mensaje_variable_control?>'+'</label>';
			// // lanzaRespuesta(titulo_msj, data);return false;
			lanzaConfirmacion(titulo_msj, '<label>'+'<?=$mensaje_variable_control?>'+'</label>', "javascript:$('#myModal').modal('hide')");
			$("#BtnCerrar").remove();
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
		
        $('#consultar').click(function () {
			$("#loading").removeClass("hide");
			var datos_completos = 'S';
			$(".filtros").find(':input').each(function() {
				console.log(this);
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
		
		$("#generacion").click(function() {
			$("#loading").removeClass("hide");
			var lista_aprobar = '';
			$("#lista_tareas table tbody input:checkbox:checked").each(function (index) {
				lista_aprobar+= $(this).attr('id').replace('chk_','')+'<||>';
			});

			if(lista_aprobar == ''){
				data['success'] = 0;
				data['msg'] = '<label>Debe elegir por lo menos una tarea</label>';
				lanzaRespuesta(titulo_msj, data);
				$('#loading').addClass('hide');
				return false;
			}

			var cadena_campo_prioridad = "<table width = '100%'><tr><th width = '20%'><label>Prioridad: </label></th>";
			cadena_campo_prioridad+= "<td width = '80%'><select id='prioridad' name='prioridad'></select></td></tr>";
			cadena_campo_prioridad+= "<tr colspan = '2'><td><br></td></tr>";
			cadena_campo_prioridad+= "<tr><th width = '20%'><label>Subproceso: </label></th>";
			cadena_campo_prioridad+= "<td width = '80%'><select id='subproceso' name='subproceso'></select></td></tr>";
			cadena_campo_prioridad+= "</table>";
			cadena_campo_prioridad+= "<br/><label class = 'text-danger' style = 'font-size: 0.5em !important'><b><em>Las tareas toman la prioridad y subproceso elegido.</em></b></label>";
			cadena_campo_prioridad+= "<div id = 'error' class='alert alert-danger hide'><label style = 'font-size: 0.6em !important'><em>error! se debe elegir una prioridad y un subproceso</em></label></div>";
			
			lanzaConfirmacion(titulo_msj, cadena_campo_prioridad, "Creacion('"+lista_aprobar+"')");
			$.each(array_prioridad, function (i,v) {
				$("#prioridad").append(new Option(v, i));
			});
			
			$("#prioridad").select2({
				'placeholder': 'Seleccione ...',
				'allowClear': true,
				'theme': "krajee",
			}).on("select2:select", function(e) {
				$('#error').addClass('hide');
			}).on("select2:unselect", function(e) {
				$('#error').removeClass('hide');
			}).on("select2:opening", function(){
				$("#myModal").removeAttr("tabindex", "-1");
			}).on("select2:close", function(){ 
				$("#myModal").attr("tabindex", "-1");
			});
			
			$("#prioridad").val('').trigger('change');
			
			$.each(array_subproceso, function (i,v) {
				$("#subproceso").append(new Option(v, i));
			});	
			
			$("#subproceso").select2({
				'placeholder': 'Seleccione ...',
				'allowClear': true,
				'theme': "krajee",
			}).on("select2:select", function(e) {
				$('#error').addClass('hide');
			}).on("select2:unselect", function(e) {
				$('#error').removeClass('hide');
			}).on("select2:opening", function(){
				$("#myModal").removeAttr("tabindex", "-1");
			}).on("select2:close", function(){ 
				$("#myModal").attr("tabindex", "-1");
			});
			
			$("#subproceso").val('').trigger('change');

			// Buscar tareas pendientes
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=planmanto%2Ftareaspendientes'?>',
				type: 'post',
				dataType: "json",
				data: {'fecha_final': '<?=$fecha_final?>','data': lista_aprobar, 'prioridad': $('#prioridad').val(), 'subproceso' : $('#subproceso').val()},
				success: function (data) {
					if(data.success == 1){
						cadena = '<hr/><h6><b>LISTA TAREAS ABIERTAS</b></h6><div style = "height:150px;overflow-y: auto;" class= "alert alert-danger">';
						$.each(data.msg, function( index, value ) {
							cadena+= '<li><label>'+value+'</label></li>';
						});
						cadena+='</div>';

						$('#myModal .modal-body').append(cadena);
					}
					$("#loading").addClass("hide");
				}
			});
		});	
    });
	
    function Creacion(lista_aprobar){
		if(!$("#prioridad").val()){
			$('#error').removeClass('hide');
			$('#loading').addClass('hide');
			return false;
		}
		
		if(!$("#subproceso").val()){
			$('#error').removeClass('hide');
			$('#loading').addClass('hide');
			return false;
		}

        $("#loading").removeClass("hide");
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=planmanto%2Fgenerarplantarea'?>',
            type: 'post',
            dataType: "json",
            data: {'fecha_final': '<?=$fecha_final?>','data': lista_aprobar, 'prioridad': $('#prioridad').val(), 'subproceso' : $('#subproceso').val()},
            success: function (data) {
                if(data.success == 1){
                    $("#loading").addClass("hide");
                    lanzaRespuesta('CREACIÓN CRONOGRAMA DE MANTENIMIENTO', data);  
                    $('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="recargar()">Cerrar</button>');
                }
            }
        });
    }
	
	function recargar(){
		$('#consultar').click();
		
	}
</script>
