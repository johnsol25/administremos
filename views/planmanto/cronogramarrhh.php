<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;
use yii\widgets\Pjax;
use yii\bootstrap\Modal;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ReporteDocumentos-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}


$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '';
$CheckboxColumn = [];
if(isset($permisos[3])){
    $botones_accion.='{aprobacionTarea} ';
    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
                               // if(trim($model['fec_real_ejec']) != '-'){
                               //      return [
                               //          'id'=> "chk_".base64_encode(json_encode($model)), 
                               //          'title' => 'Marcar actividad', 
                               //          'style'=>'display:none',
                               //      ];
                               // }else{
                                    return [
                                        'id'=> "chk_".base64_encode(json_encode($model)), 
                                        'title' => 'Marcar actividad', 
                                    ];
                               //  }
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
</style>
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
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?=Html::a('<i class="glyphicon glyphicon-file"></i> Plan mantenimiento', ['preventivo'], ['class' => 'btn btn-default',  'title' => 'Plan matenimiento']);
                    ?><br><br>

                    <!-- FILTRO PARA BUSQUEDA -->
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="filtros col-md-12">
								<?php ActiveForm::begin(['action' => '', 'id' => 'formulario', 'method' => 'post',]);?>
									<div class="col-md-1 text-left">
										<label><b>Lista Empleados</b></label>
									</div>
									
									<div class="col-md-4 text-left">
										<?php //echo 'vehiculo_consultado='.$vehiculo_consultado;
											$array = [];
											foreach ($vehiculos_empresa as $key => $value) {
												foreach ($value as $key1 => $value1) {
													if($key1 <> 'nombre')
													  $array[$value['nombre']] = $value1;  
												}
											}
											$array['Todos']['%'] = 'Todos los empleados';
											echo Select2::widget([
												'value' => $vehiculo_consultado,
												'id' => 'lista_vehiculos',
												'name' => 'lista_vehiculos',
												'size' => Select2::SMALL,
												'data' => $array,
												'language' => 'es',
												'options' => [
													'placeholder' => 'Seleccione ...',
												],
												'pluginOptions' => ['allowClear' => true],
												'pluginEvents' => [
												   "select2:select" => "function() {
														$('#vehiculo').val(this.value);
													}",
												   "select2:unselect" => "function() {
														$('#vehiculo').val('');
													}" 
												]
											]);
										?>
									</div>

									<div class="col-md-1 text-left">
										<label><b>Fecha Propuesta</b></label>
									</div>	
										
									<div class="col-md-2">
										<?php
											echo DatePicker::widget([
												'name' => 'fecha_inicio',
												'id' => 'fecha_inicio',
												'value' => $fecha_inicio,
												// 'type' => DatePicker::TYPE_INPUT,
												'pickerButton' => false,
												'options' => ['placeholder' => 'Fecha inicio'],
												'language' => 'es',
												'readonly' => true,
												'pluginOptions' => [
													'format' => 'yyyy-mm-dd',
													'autoclose' => true,
													'todayHighlight' => true,
													'autoWidget' => true,
												],
												'pluginEvents' => [
												   "changeDate" => "function(e) {
														$('#fecha_final').val('');
														fecha = $('#fecha_inicio').val();
														$('#fecha_final').parent().kvDatepicker('setStartDate', fecha);
														var anios_plan = 10;
														f = $('#fecha_inicio').val();
														vec = f.split('-'); // Parsea y pasa a un vector
														var fecha = new Date(vec[0], vec[1], vec[2]); // crea el Date
														fecha.setFullYear(fecha.getFullYear()+parseInt(anios_plan)); // Hace el cálculo
														res = fecha.getFullYear()+'-'+fecha.getMonth()+'-'+fecha.getDate(); // carga el resultado
														$('#fecha_final').parent().kvDatepicker('setEndDate', res);
													}"
												]
											]);
										?>
									</div>

									<div class="col-md-2">
										<?php
											echo DatePicker::widget([
												'name' => 'fecha_final',
												'id' => 'fecha_final',
												'value' => $fecha_final,
												// 'type' => DatePicker::TYPE_INPUT,
												'pickerButton' => false,
												'options' => ['placeholder' => 'Fecha final'],
												'language' => 'es',
												'readonly' => true,
												'pluginOptions' => [
													'format' => 'yyyy-mm-dd',
													'autoclose' => true,
													'todayHighlight' => true,
													'autoWidget' => true,
													'startDate' => $fecha_inicio,
												],
												'pluginEvents' => [
												   "changeDate" => "function(e) {
													}"
												]
											]);
										?>
									</div>

									<div class="col-md-1 text-right">
										<input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
									</div>
								<?php ActiveForm::end();?>
							</div>
                        </div>
                    </div>

                    <div id = "sinAprobar" class="panel-body" style="overflow-x:auto;">
						<?php
							// echo "<pre>";print_r($items);die;
							if($items){
								$campos_no_mostrar = array('id_actividad', 'placa', 'id_plan_trabajo');
								$searchAttributes = [];
								$searchModel = [];
								$searchColumns = [];

								ActiveForm::begin(['action' => 'index.php?r=planmanto/cronogramaprograma', 'id' => '', 'method' => 'post',]);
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

											if(!in_array($searchAttribute, $campos_no_mostrar)){
												if($searchAttribute == 'codigo_activo'){
													$searchColumns[] = [
														'label' => 'codigo',
														'attribute' => ($searchAttribute),
														'filter' => ($filer),
														'value' => ($searchAttribute),
														'headerOptions' => ['class' => 'text-primary text-center', 'style' => 'white-space: normal; text-transform: uppercase; font-size: 10px'],
													];
												}else{
													if($searchAttribute == 'nombre_activo'){
														$searchColumns[] = [
															'label' => 'nombre empleado',
															'attribute' => ($searchAttribute),
															'filter' => ($filer),
															'value' => ($searchAttribute),
															'headerOptions' => ['class' => 'text-primary text-center', 'style' => 'white-space: normal; text-transform: uppercase; font-size: 10px'],
														];
													}else{
														$searchColumns[] = [
															'attribute' => ($searchAttribute),
															'filter' => ($filer),
															'value' => ($searchAttribute),
															'headerOptions' => ['class' => 'text-primary text-center', 'style' => 'white-space: normal; text-transform: uppercase; font-size: 10px'],
														];
													}
												}
											}
											
											$items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
												return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
											});
										}
									}
								ActiveForm::end();

								$nombre_archivo = 'PLAN MANTENIMIENTO';
								\yii\widgets\Pjax::begin(['id' => 'table-tareas']);
								echo GridView::widget([
									'moduleId' => 'gridviewKrajee' ,
									'dataProvider' => new ArrayDataProvider([
										'allModels' => $items,
										'sort' => [
											// 'attributes' => $searchAttributes,
										],
										'pagination' => [
											'pageSize' => 1000,
										],
									]),
									'options' => ['style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
									// 'filterModel' => $searchModel,
									'columns' => array_merge(
										$searchColumns, [
									]),
									'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
									'panel' => [
										'beforeOptions' => ['class'=>'kv-panel-before text-primary'],
										'footer' => true,
										'heading' => false,
									],
									'toolbar' =>  [
										// '{toggleData}',
										'{export}',
										['content' => Html::button('<i class="glyphicon glyphicon-export"></i> Exportar todo', ['type' => 'button', 'data-placement'=>"bottom", 'data-toggle'=> "tooltip", 'data-html'=>"true", 'title' => '<label>Exportar todos los datos</label>', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'onclick' => 'descargaExcel()'])]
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
									'containerOptions' => ['style'=>'overflow: auto'], // only set when $responsive = false
									// 'pjax'=>true,
									// 'condensed' => true,
									'bordered' => true,
									'striped' => true,
									'responsive'=>false,
									// 'floatHeader'=>true,
									'persistResize'=>false,
									'responsiveWrap' => false,
									'hover'=>true,
								]);
								\yii\widgets\Pjax::end();
							}else{
								echo '<table class="kv-grid-table table table-hover table-bordered table-striped table-condensed"><thead><tr><th><label>Sin resultados</label></th></tr></thead></table>';
							}
						?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$('#consultar').click(function () {
			var $btn = $(this).button('loading');
			var data = [];

			var validar = 'S';
			$(".filtros").find(':input').each(function() {
				if(!$(this).val())validar = 'N';
			});

			if(validar == 'N'){
				data['msg'] = '<label>Digite todos los datos del filtro</label>';
				lanzaRespuesta('<label>CRONOGRAMA DE MANTENIMIENTO</label>', data);
				$btn.button('reset');
				return false;
			}

			$("#formulario").submit();
		});
	});

    function descargaExcel(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post" target="_blank">' +
          '<input type="text" name="modulo" value="cronogramaplanmanto" />' +
          '<input type="text" name="activo" value="<?=$vehiculo_consultado?>" />' +
          '<input type="text" name="finicio" value="<?=$fecha_inicio?>" />' +
          '<input type="text" name="ffin" value="<?=$fecha_final?>" />' +
          '</form>');
		$('body').append(form);
		$(form).submit();
    }
</script>