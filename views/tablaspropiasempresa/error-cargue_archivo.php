<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;
use yii\bootstrap\Modal;

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

	<div class="wrapper">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading"><h4><label><?=Html::encode($modulo)?></label></h4></div>
				<div class="panel-body">
					<div class="col-md-12">
						<br>
						<p>
							<label>No se puede actualizar las variables de control, porque hay errores en el archivo agregado. <br>A continuacion se describe los errores.</label>
						</p>
					
						<?php foreach(json_decode($message) as $key => $data){?>
							<h6><div class="alert alert-danger">
								<span class="glyphicon glyphicon-remove-circle"></span> <label style = "display: contents;"><?=$data?></label>
							</div></h6>
						<?php }?>
						<p class="text-right">
							<?=Html::a('SUBIR OTRO ARCHIVO', [Yii::$app->controller->module->requestedAction->id, 'id' => Yii::$app->request->get('id'), 'idelemento' => Yii::$app->request->get('idelemento')], ['class' => 'btn btn-primary']);?>
						</p>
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
?>
