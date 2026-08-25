<?php
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

	// use yii\helpers\Html;
	// use yii\bootstrap\Modal;
	// use yii\widgets\ActiveForm;
	// use kartik\select2\Select2;
	
	use yii\widgets\ActiveForm;
	use yii\data\ArrayDataProvider;
	use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker

	use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid

	use yii\widgets\Pjax;
?>
<style type="text/css">

	
</style>
<div class = "container" id="container_panel">
	<?php
		$campos_no_mostrar = array('id_politica','fecha_creacion','id_estado','id_empleados', 'documentos','repuestos','orden_compra');
		$searchAttributes = [];
		$searchModel = [];
		$searchColumns = [];

		ActiveForm::begin(['action' => 'index.php?r=vehiculo/preventivo', 'id' => 'preventivo', 'method' => 'get',]);
			if(isset($items[0])){
				foreach ($items[0] as $key => $value) {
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

		$nombre_archivo = date('Y-m-d').'-LISTA ORDENES DE TRABAJO PLANEACIÓN';
		\yii\widgets\Pjax::begin(['id' => 'table_tarea', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
		echo GridView::widget([
			'dataProvider' => new ArrayDataProvider([
				'allModels' => $items,
				'sort' => [
					'attributes' => $searchAttributes,
				],
				'pagination' => [
					'pageSize' => 5,
				],
			]),
			'filterModel' => $searchModel,
			'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
			'columns' => array_merge(
				$searchColumns, [
				[
					'class' => 'yii\grid\RadioButtonColumn',
					'radioOptions' => function ($model) {
						return [
							'id'=>"chk_".$model['id_orden_trabajo'], 
							'data-toggle'=> 'tooltip',
							'data-html' => 'true',
							'data-placement'=> 'bottom',
							'title' => '<label>Elegir Orden</label>',
							'onclick' => 'ponerDato(this)',
						];
					}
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
				// '{toggleData}',
				// '{export}',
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
			'persistResize' => false,
			'responsiveWrap' => false,
		]);
		\yii\widgets\Pjax::end();
	?>
</div>
<?php

?>
<script type="text/javascript">
    $(document).on('pjax:send', function() {
        $('#loading').removeClass('hide');
    })

    $(document).on('pjax:complete', function() {
        $('#loading').addClass('hide');
    })
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);