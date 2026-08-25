<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\ActiveForm;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use yii\data\ArrayDataProvider;
use kartik\widgets\DatePicker;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Lista_tareas-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($id_estructura_arbol);
// echo "<pre>";print_r($tareas);
// echo "<pre>";print_r($permisos);
// die;

$CheckboxColumn = [];
$btn_exportar_todo = '';
if(isset($permisos[21])){
    $btn_exportar_todo = ['content' =>
							Html::button('<i class="glyphicon glyphicon-export"></i> Exportar Todo', ['type' => 'button', 'title' => 'Exportar datos de todos los empleados', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel(0)'])
						];
}

Yii::$app->params['estados_tarea'] = $estados_tarea;
?>

<style type="text/css">
	body{
		overflow-x: hidden;
	}

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    textarea {
        resize: none;
    }
	
    #modal_filtro .modal-body #divArbol {
        /*chrome*/
        max-height: calc(100vh - 300px);
        /*firefox*/
        height:calc(100vh - 300px);
        height:-moz-calc(100vh - 300px);
        height:-webkit-calc(100vh - 300px);
        overflow-y: auto;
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
                <div class="panel-body">
                    <div class="panel panel-default">
						<div class="panel-heading"><label>LISTA TAREAS</label></div>
						<div id="div_lista_tareas" class="panel-body">

							<p><?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['bconsultareadmonrrhh'], ['class' => 'btn  btn-default']) ?></p>

							<div class="row">
								<div class="col-md-12 hide">
									<?php ActiveForm::begin(['action' => 'index.php?r=humano/consultareadmonrrhh', 'id' => 'consultareadmonrrhh', 'method' => 'post',]);?>
										<div class="col-md-2"><label>fecha inicio</label></div>
										<div class="col-md-2">
											<?php
												echo DatePicker::widget([
													'name' => 'fecha_inicio',
													'id' => 'fecha_inicio',
													// 'type' => DatePicker::TYPE_INPUT,
													'pickerButton' => false,
													// 'removeButton' => false,
													'options' => ['placeholder' => 'Desde'],
													'language' => 'es',
													'readonly' => true,
													'value' => $fecha_inicio,
													'pluginOptions' => [
														'format' => 'yyyy-mm-dd',
														'autoclose' => true,
														'todayHighlight' => true,
														'autoWidget' => true,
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

										<div class="col-md-1 text-center"><span class="glyphicon glyphicon-minus" aria-hidden="true"></span></div>
										<div class="col-md-2">
											<?php
												echo DatePicker::widget([
													'name' => 'fecha_fin',
													'id' => 'fecha_fin',
													// 'type' => DatePicker::TYPE_INPUT,
													'pickerButton' => false,
													// 'removeButton' => true,
													'options' => ['placeholder' => 'Hasta'],
													'language' => 'es',
													'readonly' => true,
													'value' => $fecha_fin,
													'pluginOptions' => [
														'format' => 'yyyy-mm-dd',
														'autoclose' => true,
														'todayHighlight' => true,
														'autoWidget' => true,
													],
													'pluginEvents' => [
													   "changeDate" => "function(e) {
														}"
													]
												]);
											?>
										</div>

										<input type="hidden" id="id_activo" name="id_activo" value="<?=$id_activo?>">
										<input type="hidden" id="id_estructura_arbol" name="id_estructura_arbol" value="<?=$id_estructura_arbol?>">
									<?php ActiveForm::end();?>
								</div>

								<div class="col-md-12 col-xs-12">
									<?php
										$gridColumns = [
											// 'id_tarea',
											// 'id_tarea_politica',
											// 'id_activo',
											'id_solicitud_trabajo',
											[
												'attribute' => 'codigo',
												'hAlign' => 'center',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 5%; white-space: normal;'], 
											],
											[
												'label' => 'Empleado',
												'attribute' => 'activo',
												'vAlign' => 'middle',
												'headerOptions' => ['style' => 'width: 100px; white-space: normal;'], 
											],
											[
												'attribute' => 'tarea',
												'vAlign' => 'middle',
												'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
											],
											// 'fecha_creacion',
											'fecha_propuesta',
											'fecha_inicio',
											'fecha_requerida',
											'mes_fecha_inicio',
											'dia_fecha_inicio',
											'nombre_dia',
											'modo_deteccion',
											'prioridad',
											'subproceso',
											'zona_maquina',
											[
												'attribute' => 'posible_responsable_daño',
												// 'hAlign' => 'center',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
											],
											[
												'attribute' => 'empleado',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
											],
											'tiempo_caracterizacion',
											[
												'attribute' => 'tiempo_planeacion',
												'hAlign' => 'center',
												'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'], 
												'value' => function ($model) {
													$hora = ((int)$model['tiempo_planeacion']<10)?'0'.(int)$model['tiempo_planeacion']:(int)$model['tiempo_planeacion'];
													$minutos = (($model['tiempo_planeacion'] - $hora)*60) < 10?'0'.round(($model['tiempo_planeacion'] - $hora)*60):round(($model['tiempo_planeacion'] - $hora)*60);
													$tiempo_plan = $hora.':'.$minutos;
													return ($model['tiempo_planeacion'])?$tiempo_plan:' - ';
												}
											],
											[
												'attribute' => 'tiempo_cierre',
												'hAlign' => 'center',
												'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'], 
												'value' => function ($model) {
													// Aunque el campo se llame tiempo ejecucion, esta consultando el tiempo de cierre
													$hora = ((int)$model['tiempo_cierre']<10)?'0'.(int)$model['tiempo_cierre']:(int)$model['tiempo_cierre'];
													$minutos = (($model['tiempo_cierre'] - $hora)*60) < 10?'0'.round(($model['tiempo_cierre'] - $hora)*60):round(($model['tiempo_cierre'] - $hora)*60);
													$tiempo_cier = $hora.':'.$minutos;
													return ($model['tiempo_cierre'])?$tiempo_cier:' - ';
												}
											],
											[
												'attribute' => 'observacion',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
											],
											[
												'attribute' => 'estado',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
												'filterType'=>GridView::FILTER_SELECT2,
												'filterWidgetOptions'=>[
													'options' => ['placeholder' => 'Buscar estado...'],
													'pluginOptions' => [
														'allowClear' => true
													],
												],
												'filter'=> Yii::$app->params['estados_tarea'],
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
												'attribute' => 'tipo_politica',
												'vAlign' => 'middle',
											],
											[
												'attribute' => 'politica',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 20%; white-space: normal;'], 
											],
											'valor_variable',
											'nro_revision',
											'nro_novedad',
											[
												'attribute' => 'novedad',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 30%; white-space: normal;'], 
											],
											[
												'attribute' => 'empleado_reporta_novedad',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 30%; white-space: normal;'], 
											],
											[
												'attribute' => 'observacion_novedad',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 30%; white-space: normal;'], 
											],
											'motivo_causa_parada',
											'solicitud_infomante',
											// 'id_estructura_arbol',
											[
												'attribute' => 'responsable',
												'vAlign' => 'middle',
												'format' => 'raw',
												'headerOptions' => ['style' => 'width: 30%; white-space: normal;'], 
											],
											'duracion',
											'usuario_creador',
											'id_tarea_solicitada',
											'fecha_solicitud_novedad',
											'estado_operatividad',
											[
												'class' => 'yii\grid\ActionColumn',
												'header' => '',
												'headerOptions' => ['style' => 'color:#337ab7'],
												'contentOptions'=>[ 'style'=>'width: 1%;font-size:13px !important;'], 
												'template' => '{ver}{reportar}',
												'buttons' => [
													'ver' => function ($url, $model, $key) {
														return 
														Html::button("<span class='glyphicon glyphicon-list-alt'></span>",
															[
															'value'=> Url::to(['humano/detalletarearrhh', 'model' => $model]),
															'id' => $key,
															'class'=>'text-black',
															'onclick' => "f($key)",
															'data-toggle'=>'tooltip',
															'data-html' => 'true',
															'data-placement'=>'bottom',
															'title' => '<label>Ver tarea</label>', 
															'style' => 'border:0; background:transparent',
														]);
													},
													'reportar' => function ($url, $model, $key) {
														$key = '1'.$key;
														return 
														Html::button("<span class='text-danger glyphicon glyphicon-comment'></span>",
															[
															'value'=> Url::to(['humano/observaciontarearrhh', 'model' => $model]),
															'id' => $key,
															'class'=>'text-black',
															'onclick' => "f($key)",
															'data-toggle'=>'tooltip',
															'data-html' => 'true',
															'data-placement'=>'bottom',
															'title' => '<label>Agregar observación</label>', 
															'style' => 'border:0; background:transparent',
														]);
													},
												],
											],	
										];

										$nombre_archivo = date('Y-m-d H.i.s').' -TAREAS SOLICITADAS A LOS EMPLEADOS';
										echo GridView::widget([
											'dataProvider' => $dataProvider,
											'filterModel' => $searchModel,
											'options' => ['id' => 'tabla_tareas', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
											'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
											'columns' => $gridColumns,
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
													Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos tabla', ['type' => 'button', 'title' => 'Exportar datos de la tabla', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel(1)'])
												],
												$btn_exportar_todo,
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
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	var titulo_msj = '<label>CONSULTA TAREAS</label>';
	$(document).ready(function(){
		// Se ha realizado una consulta desde el arbol
		// if('<?=$id_estructura_arbol?>' == '')
			// Filtrar();
	});


	function descargaExcel(modo){
		// alert($("#tabla_tareas-container > table > tbody > tr").length);
		var lista_filtros = '';
		if(modo == 1){
			$("#tabla_tareas-filters input, #tabla_tareas-filters select").each(function(){
				// console.log(this);
				if(this.value)
					lista_filtros+=this.name+' = '+this.value+"&";
			});

			// Si no hay registro en la tabla debe exportar nada por lo cual se asigna una consulta que devuelva vacio
			if($("#tabla_tareas-container > table > tbody > tr").length < 1){
				lista_filtros+="codigo = ''"
			}
		}

		// if('<?=$id_estructura_arbol?>' == '' &&  modo == 1){
			// var data = [];
			// data['success'] = 0;
			// data['msg'] = '<label>Debe elegir el activo para filtrar.</label>';
			// lanzaRespuesta(titulo_msj, data);
			// return false;
		// }

		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="tareassolicitadasactivos" />' +
		  '<input type="text" name="ver_preventivas" value="<?=$permisos[19]?>" />' +
		  '<input type="text" name="ver_cerradas" value="<?=$permisos[25]?>" />' +
		  '<input type="text" name="activo" value="'+$('#id_activo').val()+'" />' +
		  '<input type="text" name="modo" value="'+modo+'" />' +
		  '<input type="text" name="estructura_arbol" value="<?=$id_estructura_arbol?>" />' +
		  '<input type="text" name="fecha_inicial" value="'+$('#fecha_inicio').val()+'" />' +
		  '<input type="text" name="fecha_final" value="'+$('#fecha_fin').val()+'" />' +
		  '<input type="text" name="filtros" value="'+lista_filtros+'" />' +
		  '<input type="text" name="condicion_bavanzada" value="'+'<?=$condicion_bavanzada?>'+'" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>