<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use yii\web\JqueryAsset;
use yii\web\JsExpression;
use miloschuman\highcharts\Highcharts;
use kartik\slider\Slider;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2

use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use kartik\widgets\DatePicker;
use yii\data\ArrayDataProvider;
use yii\widgets\Pjax;


if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista indicadores-fortalecimiento");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

// echo "<pre>visualizacion ";print_r($visualizacion);
// echo "<pre>id_modulo ";print_r($id_modulo);
// echo "<pre>id ";print_r($id);
// echo "<pre>id_indicador_pesv ";print_r($id_indicador_pesv);
?>
<style type="text/css">

</style>
<div class="">
	<h5 class="text-center"><label><?= Html::encode($modulo) ?></label></h5>
	<?php if($id_indicador_pesv || $id_indicador_pesv === 0){?>
		<?php if($visualizacion == 1){?>
			<?php
				$token=Yii::$app->params['token_power_bi'];
				$n=md5($token.$id_indicador_pesv);
				$URL=$_SERVER['HTTP_ORIGIN'].Yii::$app->request->baseUrl.'/../views/indicadoresgestion/redireccionamiento/index.php';
			?>
			<iframe id="powerbi" name="powerbi" security="restricted" width="100%" height="600.5" src="<?=$URL?>?n=<?=$n?>&e=<?=Yii::$app->user->identity->empleado_id?>&i=<?=$id_indicador_pesv?>" frameborder="0" allowFullScreen="true"></iframe>
		<?php }else{?>
			<div class="alert alert-warning text-center" role="alert">
				<h1><span class="glyphicon glyphicon-stats text-danger" aria-hidden="true"></span></h1>
				<h5><label>No tiene permiso para visualizar este indicador</label></h5>
			</div>
		<?php }?>
	<?php }else{?>
		<div class="alert alert-warning text-center" role="alert">
			<h1><span class="glyphicon glyphicon-stats text-danger" aria-hidden="true"></span></h1>
			<h5><label>No hay indicador asociado</label></h5>
		</div>
	<?php }?>
</div>
<script type="text/javascript"> 
</script>