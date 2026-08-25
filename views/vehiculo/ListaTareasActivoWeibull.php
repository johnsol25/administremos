<?php

/* @var $this yii\web\View */


use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use yii\web\JqueryAsset;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\widgets\ActiveForm;

use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ListaSolicitudes-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$btn_weibull = '';
$count = count($items ?? []);
if($count>0){
	$btn_weibull = ['content' =>
						Html::button('<i class="glyphicon glyphicon-eye-open"></i> Crear Weibull', ['type' => 'button', 'class' => 'text-primary btn btn-info', 'data-toggle' => 'tooltip', 'data-placement'=> 'top', 'data-html'=> 'true', 'title' => '<label>Correr proceso con Weibull</label>', 'onclick' => "CrearWeibull()"])
					];
}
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

	.asterisco_oblig{
		position: relative;
		right: 7px;
		top: 0px;
		float: right;
	}

    #export_content{
        display: none  !important;
    }

    #Mcalculos .modal-dialog {
        width: auto;
        max-width: 90%;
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
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            <button type="button" onclick="GuardarResultados(this)" class="btn btn-primary">Guardar resultados</button>
        ',
        'id'=>'Mcalculos',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
	?>
            <p>
                <div class=" text-right">
                    <button type="button" id="btnExport" onclick="fnExcelTableDiv('ModalContent', 'Weibull','<?= date("Y-m-d").' '.Html::encode('Resultados Función Weibull') ?>');" class="btn btn-default btn-sm">
                      <span class="glyphicon glyphicon glyphicon-export"></span> Exportar Excel
                    </button>
                </div>
            </p>
	<?php
	
		echo "<div id='ModalContent' class='text-center'></div>";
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
					<div class="col-md-12 col-xs-12">
						<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda Avanzada', ['weibull'], ['class' => 'btn btn-default']) ?>
						<br/>
						<?php
							$campos_no_mostrar = array('id_tarea_teorica','id_tarea_politica','id_activo','id_zona_maquina','id_variable_control','id_clase_activo');
							$searchAttributes = [];
							$searchModel = [];
							$searchColumns = [];

							ActiveForm::begin(['action' => 'index.php?r=vehiculo/consumopartesactivo', 'id' => 'consumopartesactivo', 'method' => 'get',]);
								if(isset($items[0])){
									foreach ($items[0] as $key => $value) {
										$searchAttributes[]=$key;
									}

									foreach ($searchAttributes as $searchAttribute) {
										$filterName = $searchAttribute;
										$filterValue = Yii::$app->request->getQueryParam($filterName, '');
										$searchModel[$searchAttribute] = $filterValue;

										$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
										if($searchAttribute == 'fecha_creacion' || $searchAttribute == 'fecha_entrega'){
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
												'value' => $searchAttribute,
												'headerOptions' => ['style' => 'white-space: normal;'],
											];
										}
										
										$items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
											return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
										});
									}
								}
							ActiveForm::end();

							$nombre_archivo = date('Y-m-d').'-LISTA CONSUMOS GENERADOS A LOS ACTIVOS';
							echo GridView::widget([
								'dataProvider' => new ArrayDataProvider([
									'allModels' => $items,
									'sort' => [
										'attributes' => $searchAttributes,
									],
									'pagination' => [
										'pageSize' => 20,
									],
								]),											
								'filterModel' => $searchModel,
								'options' => ['id' => 'tabla_tareas', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
								'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
								'columns' => array_merge(
									$searchColumns, [
									// [
										// 'class' => 'yii\grid\ActionColumn',
										// 'header' => '<span style="color:#fff">_______</span>',
										// 'headerOptions' => ['style' => 'color:#337ab7'],
										// 'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
										// 'template' => '',
										// 'buttons' => [],
									// ],
								]),
								'pjax' => true,
								'panel' => [
									'beforeOptions' => ['class'=>'kv-panel-before'],
									'footer' => true,
									'heading' => false,
								],
								'toolbar' =>  [
									$btn_weibull,
									// '{toggleData}',
									'{export}',
									['content' =>
										Html::button('<i class="glyphicon glyphicon-export"></i> Exportar Todo', ['type' => 'button', 'class' => 'text-primary btn btn-default', 'data-toggle' => 'tooltip', 'data-placement'=> 'top', 'data-html'=> 'true', 'title' => '<label>Exportar Todo</label>', 'onclick' => 'descargaExcel()'])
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
						?>
					</div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
	var titulo = '<label>Cálculo Weibull</label>';
	var calculos = null;
	$(document).ready(function(){

	});

	function CrearWeibull(){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Frealizarweibull'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'idproceso': <?=$idconsulta?>},
			success: function (data) {
				// console.log('data ',data);

				if(data.success == 1){
					if(data.msg) {
						lanzaRespuesta(titulo, data, false);
						return false;
					}else{
						const resultado = JSON.parse(data.result);
						// console.log('resultado ',resultado);

						// console.log('TMEC :',resultado.TMEC);
						// console.log('array_tabla_data desv :',resultado.array_tabla_data.data_desv);
						// console.log('array_tabla_data cuart :',resultado.array_tabla_data.data_cuart);
						// console.log('data_resultados tbody :',resultado.array_tabla_data.data_resultados.tbody);
						// console.log('data_weibull thead :',resultado.array_tabla_data.data_weibull.thead);
						// console.log('data_weibull tbody :',resultado.array_tabla_data.data_weibull.tbody);
						// console.log('data_weibull tfoot :',resultado.array_tabla_data.data_weibull.tfoot);					

						$('#Mcalculos').modal('show').find('#ModalContent').html('');
						$('#Mcalculos > div > div > div.modal-header #titulo').remove();
						$('#Mcalculos > div > div > div.modal-header').append('<label id ="titulo" style = "font-size: 1.5em !important">'+titulo+'</label>');	

						if(resultado){
							// Tabla data inicial
							if(resultado.array_tabla_data.data_inicial && resultado.array_tabla_data.data_inicial.length){
								var string = '<h4><label>Tabla datos</label></h4>';
								string+= '<h4 class="text-left"><span class="label label-info"><label>Últimos 35 datos después de quitar duraciones negativas, ceros y sin duraciones</label></span></h4>';
								string+= '<table id ="tabla_data" class= "table table-response table-bordered table-condensed table-striped">';
								string+= '<thead><tr><th class = "text-center"><label>Nro</label><th class = "text-center"><label>Fecha Inicio</label></th></th><th class = "text-center"><label>Código</label></th><th class = "text-center"><label>Tarea</label></th><th class = "text-center"><label>Zona máquina</label></th><th class = "text-center"><label>Variable generacion programa mtto</label></th><th class = "text-center"><label>Duración</label></th></tr></thead>';
								string+= '<tbody>';
								$.each(resultado.array_tabla_data.data_inicial, function( index, value ) {
									string+= '<tr>';
									string+= '<td>'+value.nro+'</td>';
									string+= '<td>'+value.fecha_inicio+'</td>';
									string+= '<td>'+value.codigo+'</td>';
									string+= '<td>'+value.tarea+'</td>';
									string+= '<td>'+value.zona_maquina+'</td>';
									string+= '<td>'+value.variable_generacion_programa_mtto+'</td>';
									string+= '<td>'+(value.duracion?value.duracion:'')+'</td>';
									string+= '</tr>';
								});
								string+= '<tbody>';
								string+= '</table>';
								$('#Mcalculos').modal('show').find('#ModalContent').append(string);
							}						

							// Tabla data desviacion
							if(resultado.array_tabla_data.data_desv && resultado.array_tabla_data.data_desv.length){
								var string = '<hr style="border: dashed 1px;"/><h4><label>Tabla datos para weibull</label></h4>';
								string+= '<table id ="tabla_data" class= "table table-response table-bordered table-condensed table-striped">';
								string+= '<thead><tr><th class = "text-center"><label>Nro</label><th class = "text-center"><label>Fecha Inicio</label></th></th><th class = "text-center"><label>Código</label></th><th class = "text-center"><label>Tarea</label></th><th class = "text-center"><label>Zona máquina</label></th><th class = "text-center"><label>Variable generacion programa mtto</label></th><th class = "text-center"><label>Duración</label></th></tr></thead>';
								string+= '<tbody>';
								$.each(resultado.array_tabla_data.data_desv, function( index, value ) {
									string+= '<tr>';
									string+= '<td>'+value.nro+'</td>';
									string+= '<td>'+value.fecha_inicio+'</td>';
									string+= '<td>'+value.codigo+'</td>';
									string+= '<td>'+value.tarea+'</td>';
									string+= '<td>'+value.zona_maquina+'</td>';
									string+= '<td>'+value.variable_generacion_programa_mtto+'</td>';
									string+= '<td>'+value.duracion+'</td>';
									string+= '</tr>';
								});
								string+= '<tbody>';
								string+= '</table>';
								$('#Mcalculos').modal('show').find('#ModalContent').append(string);
							}

							// Tabla data cuartiles
							if(resultado.array_tabla_data.data_cuart && resultado.array_tabla_data.data_cuart.length){
								$.each(resultado.array_tabla_data.data_cuart, function( index, value0 ) {
									var string = '<hr style="border: dashed 1px;"/><h4><label>Tabla datos cuartil '+(index+1)+'</label></h4>';
									string+= '<table id ="tabla_data" class= "table table-response table-bordered table-condensed table-striped">';
									string+= '<thead><tr><th class = "text-center"><label>Nro</label></th><th class = "text-center"><label>Fecha Inicio</label></th><th class = "text-center"><label>Código</label></th><th class = "text-center"><label>Tarea</label></th><th class = "text-center"><label>Zona máquina</label></th><th class = "text-center"><label>Variable generacion programa mtto</label></th><th class = "text-center"><label>Duración</label></th></tr></thead>';
									string+= '<tbody>';
									$.each(value0, function( index, value ) {
										string+= '<tr>';
										string+= '<td>'+value.nro+'</td>';
										string+= '<td>'+value.fecha_inicio+'</td>';
										string+= '<td>'+value.codigo+'</td>';
										string+= '<td>'+value.tarea+'</td>';
										string+= '<td>'+value.zona_maquina+'</td>';
										string+= '<td>'+value.variable_generacion_programa_mtto+'</td>';
										string+= '<td>'+value.duracion+'</td>';
										string+= '</tr>';
									});
									string+= '<tbody>';
									string+= '</table>';
									$('#Mcalculos').modal('show').find('#ModalContent').append(string);
								});
							}

							// Tabla weibull
							if(resultado.array_tabla_data.data_weibull){
								var string = '<hr style="border: dashed 1px;"/><h4><label>Tabla distribución Weibull</label></h4>';
								string+= '<table id ="tabla_weibull" class= "table table-response table-bordered table-condensed table-striped">';
								string+= '<thead><tr>';
								$.each(resultado.array_tabla_data.data_weibull.thead, function( index, value ) {
									string+= '<th>'+value+'</th>';
								});
								string+= '</tr></thead>';

								string+= '<tbody>';
								$.each(resultado.array_tabla_data.data_weibull.tbody, function( index, value ) {
									string+= '<tr>';
									$.each(value, function( index1, value1 ) {
										string+= '<td>'+value1+'</td>';
									});
									string+= '</tr>';
								});
								string+= '<tbody>';

								string+= '<tfoot><tr>';
								$.each(resultado.array_tabla_data.data_weibull.tfoot, function( index, value ) {
									string+= '<th>'+value+'</th>';
								});
								string+= '</tr></tfoot>';

								string+= '</table>';
								$('#Mcalculos').modal('show').find('#ModalContent').append(string);
							}

							// Tabla resultados
							if(resultado.array_tabla_data.data_resultados){
								var string = '<hr style="border: dashed 1px;"/><h4><label>Tabla resultados</label></h4>';
								string+= '<table id ="tabla_resultados_weibull" class= "table table-bordered table-condensed table-striped">';
								$.each(resultado.array_tabla_data.data_resultados.tbody, function( index, value ) {
									string+= '<tr>';
									$.each(value, function( index1, value1 ) {
										string+= '<td>'+value1+'</td>';
									});
									string+= '</tr>';
								});
								string+= '</table>';
								$('#Mcalculos').modal('show').find('#ModalContent').append(string);
							}

							if(resultado.array_tabla_data.pasosproceso){
								var string = '<div class="alert alert-info text-left" role="alert">';
								string+= '<h5 class = "text-center"><label>Descripción proceso</label></h5>';
								string+= '<label><small><small>'+resultado.array_tabla_data.pasosproceso+'</small></small></label>';
								string+= '</div>';
								$('#Mcalculos').modal('show').find('#ModalContent').append(string);
							}

							calculos = resultado.calculos;
						}
					}

				} else {
					lanzaRespuesta(titulo, data, false);
				}
			}
		});
	}

	function GuardarResultados(btn){
		$(btn).button('loading');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Frealizarguardadoweibull'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {'calculos': calculos},
			success: function (data) {
				// console.log('data ',data);
				$('#Mcalculos').modal('hide');
				$(btn).button('reset');
				lanzaRespuesta(titulo, data, false);
			}
		});
	}

	function descargaExcel(){
		// alert($("#tabla_tareas-container > table > tbody > tr").length);
		var lista_filtros = '';
		$("#tabla_tareas-filters input, #tabla_tareas-filters select").each(function(){
			// console.log(this);
			if(this.value)
				lista_filtros+=this.name+'='+this.value+"&";
		});

		// Si no hay registro en la tabla debe exportar nada por lo cual se asigna una consulta que devuelva vacio
		if($("#tabla_tareas-container > table > tbody > tr").length < 1){
			lista_filtros+="codigo = ''"
		}

		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="tareasactivoweibull" />' +
		  '<input type="text" name="filtros" value="'+lista_filtros+'" />' +
		  '<input type="text" name="condicion_bavanzada" value="'+'<?=$condicion_bavanzada?>'+'" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>