<?php
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;
// echo $tar_pol;die;

?>
<style type="text/css">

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
?>
<div class = "col-md-12 col-xs-12">
	<div class="col-md-12 col-xs-12 label-info text-center"><label>taxonomía tarea seleccionada</label></div>
	<div class="col-md-12 clearfix"></div>
	<div class="col-md-12">
		<?=\yiidreamteam\jstree\JsTree::widget([
			'containerOptions' => [
				'class' => 'data-tree',
				'id' => 'arbol_busqueda_tarea',
				'style' => 'font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important',
			],
			'jsOptions' => [
				'core' => [
					'multiple' => false,
					'data' => [
						'url' => Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Ftaxonomia_tarea&id_orden_trabajo=0&tar_pol='.$tar_pol,
						"dataType" => "json", // needed only if you do not supply JSON headers
					],
					// 'data' => $data,
					'themes' => [
						// "theme" => "default",
						'dots' => true,
						'icons' => true,
					],
					"check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
				],
				 "state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
				"plugins" => ["state", "search", "json_data"],
			]
		]);
		?>
	</div>
</div>
<script type="text/javascript">

</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);