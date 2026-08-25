<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Inicio Sesión';
$this->params['breadcrumbs'][] = $this->title;

?>
<script>
	$('#encabezado').remove();
	$('hr').remove();	
</script>
<style type="text/css">
	html, body, footer{
		background-color: transparent !important;
		border-bottom: transparent !important;
		border: #fff !important;
	}

    .wrapper {    
        margin-top: 80px;
        margin-bottom: 20px;
		border: #fff !important;
    }

	#login-form .btnsalir{
		border: 1px solid #4DB748 !important;
		
		padding: 5px 12px 8px 10px !important;
		width: 70% !important;
		background-color: #4DB748;
		color: #fff !important;
		cursor: pointer;
	}	
	
	#login-form .btnencuestas{
		border: 1px solid #96999C !important;
		border-radius: 15px !important;
		padding: 5px 12px 8px 10px !important;
		width: 100% !important;
		background-color: #96999C;
		color: #fff !important;
		cursor: pointer;
		text-decoration: none;
		font-size: 10px;
	}

</style>
<html>
<div class = "row">
	<div class="col-md-12 col-xs-12 text-center" style="">
		<div class = "cold-md-1 col-xs-3 formlogin"></div>
		<div class = "cold-md-10 col-xs-6 formlogin">
			<?php $form = ActiveForm::begin([
				'id' => 'login-form',
				'options' => [
					'class' => 'form-signin',
					'style' => 'position: relative; top:100px',
				]
			]); ?>
				<div class = "text-left">
					<h3 class="form-signin-heading" style = "color: #4DB748">Bienvenido</h3>
				</div>

				<div class = "text-center row">
					<?= $form
					  ->field($model, 'username')
					  ->label(false)
					  ->textInput(['placeholder' => $model->getAttributeLabel('username')]) ?>

					<?= $form
					  ->field($model, 'password')
					  ->label(false)
					  ->passwordInput(['placeholder' => $model->getAttributeLabel('password')]) ?> 
				</div>

				<div class = "text-center row">
					<?= Html::submitButton('Inicie Sesión', ['class' => 'btnsalir', 'name' => 'login-button', 'onclick' => "$('#loading').removeClass('hide')"]) ?>
				</div>

				<div class = "row"><br/></div>
			<?php ActiveForm::end(); ?>
		</div>
		<div class = "cold-md-1 col-xs-3 formlogin"></div>
   </div>
</div>
</html>