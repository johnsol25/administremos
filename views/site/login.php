<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\bootstrap\Modal;

$this->title = 'Inicio Sesión';
$this->params['breadcrumbs'][] = $this->title;
?>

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

	.form-control{
		border-radius: 15px !important;
		border-color: #96999C !important;
		background-color: #fff !important;
	}

	#login-form .btnsalir{
		border: 1px solid #FAE12B !important;
		border-radius: 15px !important;
		padding: 5px 12px 8px 10px !important;
		width: 70% !important;
		background-color: #FAE12B;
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
	
	
	
	.classParte{
		/*
		display: -ms-flexbox;
		display: -webkit-flex;
		display: flex;
		-ms-flex-align: center;
		-webkit-align-items: center;
		-webkit-box-align: center;
		align-items: center;
		*/
		max-height: 600px;
	}

	.formlogin{
		
		
	}

	.imagenLogin{
		width:100%;
		height:100%;
		background-size: 100% 100%;
		background-repeat:no-repeat;
		background-size: cover;
		position: relative;
		top: 0px;
		left: -15px;

	}
	.imagenLogin img{
		width: 100%;
	}
	@media all and (min-width: 500px) and (max-width: 1000px)
	{  
		.imagenLogin{
			width:100%;
			height:100%;
			background-size: 100% 100%;
			background-repeat:no-repeat;
			background-size: cover;
			position: initial;
		}

		.classParte {
			max-height: max-content;
		}
	}
	.imagenLogin img{
	   width:100%;
	}

	#loginform-username, #loginform-password {
		font-size: 0.8em !important;
		text-transform: none !important;
		min-height: 28px;
		height: auto !important;
	}

    .password-container {
        position: relative;
        align-items: center;
    }

    #toggle-password {
        position: absolute;
        right: 10px;
        top: 9px;
        cursor: pointer;
    }
</style>
<script>
	$('#encabezado').remove();
	$('hr').remove();

	$(document).ready(function () {
		$('#login-form').on('beforeSubmit', function () {
			$('.btnsalir')
				.prop('disabled', true)
				.text('Ingresando... Espere por favor');

			return true; // MUY importante
		});
	});

	$(document).on('click', '#recuperacontrasena-button', function() {
		$("#modal_recuperacioncontrasena").modal('show');
	});

	$(document).on('click', '#enviarCorreoRecuperacion', function() {
		$('#error').addClass('hide');
		if(!$('#email').val().trim() || !$('#identificacion').val().trim()){
			$('#error').removeClass('hide');
			$('#error').html('<label><b>Error!</b> DIGITE LOS CAMPOS OBLIGATORIOS MARCADOS CON <span class="glyphicon glyphicon-asterisk  text-danger"></span></label>');
		}else{
			var $btn = $('#enviarCorreoRecuperacion').button('loading');
			setTimeout(function () {
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=site%2Frecuperarcontrasena'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {'identificacion': $('#identificacion').val().trim(), 'email': $('#email').val().trim()},
					success: function (resp) {
						$('#error').addClass('hide');
						$btn.button('reset');
						if(resp.success == '0'){
							$('#error').removeClass('hide');
							$('#error').html(resp.msg);
							return false;
						}else{
							if(resp.success == 1){
								$('#modal_recuperacioncontrasena').modal('hide');
								$btn.button('reset');
								lanzaRespuesta('<label>Recuperación contraseña.</label>', resp);
							}
						}
					}
				});
			}, 20);
		}
	});

	$(document).on('click', '#toggle-password', function() {		
        var input = $("#loginform-password");
        var icon = $(this);

        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("glyphicon-eye-close").addClass("glyphicon-eye-open");
        } else {
            input.attr("type", "password");
            icon.removeClass("glyphicon-eye-open").addClass("glyphicon-eye-close");
        }
	});
</script>
<html>
<div class = "row">
	<div class="col-md-6 col-xs-12 text-center classParte" style=";">
		<?php $logo_sigmansas = \Yii::$app->request->BaseUrl.'/img/application/ImagenLogin.jpg';?>
		<img class = "imagenLogin" src="<?= $logo_sigmansas;?>" style= "" alt="<?= Yii::$app->name;?>">
	</div>
	<div class="col-md-6 col-xs-12 text-center classParte" style="">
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
					<h3 class="form-signin-heading" style = "color: #FAE12B">Bienvenido</h3>
				</div>

				<div class = "text-center row">
					<?= $form
					  ->field($model, 'username')
					  ->label(false)
					  ->textInput(['placeholder' => $model->getAttributeLabel('username')]) ?>

					<div class="password-container">
						<span id="toggle-password" class="glyphicon glyphicon-eye-close text-primary" aria-hidden="true"></span>
						<?= $form
						  ->field($model, 'password')
						  ->label(false)
						  ->passwordInput(['placeholder' => $model->getAttributeLabel('password')]) ?>
					</div>

					<?= $form->field($model, 'rememberMe')->checkbox([
					  'template' => "<div class=\"col-lg-offset-1 col-lg-12\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
					]) ?>
				</div>

				<div class = "text-center row">
					<?= Html::submitButton('Inicie Sesión', ['class' => 'btnsalir', 'name' => 'login-button']) ?>
				</div>

				<div class = "text-center row">
					<?= Html::Button('Recuperar Contraseña', ['name' => 'recuperacontrasena-button', 'id' => 'recuperacontrasena-button', 'class' => 'text-primary', 'style' => 'background-color: transparent;border: 0px;font-weight: bold;']) ?>
				</div>

				<div class = "row"><br/></div>

				<div class = "text-center row">
					<a href="https://sigmansas.co/Appesv/" class="btnencuestas" role="button"><span class="glyphicon glyphicon-tasks" aria-hidden="true"></span> Módulo encuestas Tipo 1</a>
					<br><br>
					<a href="https://sigmansas.co/Encuesta2/" class="btnencuestas" role="button"><span class="glyphicon glyphicon-tasks" aria-hidden="true"></span> Módulo encuestas Tipo 2</a>
					<br><br>
					<a href="<?=Yii::$app->request->baseUrl?>/../../modulo_prueba/" class="btnencuestas" role="button"><span class="glyphicon glyphicon-tasks" aria-hidden="true"></span> Módulo pruebas</a>
				</div>
			<?php ActiveForm::end(); ?>
		</div>
		<div class = "cold-md-1 col-xs-3 formlogin"></div>
   </div>
</div>
</html>
<?php
    Modal::begin([
        'header'=>'<h4>RECUPERACIÓN CONTRASEÑA</h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button><button type="button" id="enviarCorreoRecuperacion" class="btn btn-primary">Recuperar contraseña</button> ',
        'id'=>'modal_recuperacioncontrasena',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
			<label for="email">Digite número identificacion: <span class="glyphicon glyphicon-asterisk  text-danger"></span></label>
			<input type="email" id="identificacion" name="identificacion" class="form-control" placeholder="Número identificación">

			<p><br/></p>

			<label for="email">Digite correo electrónico: <span class="glyphicon glyphicon-asterisk  text-danger"></span></label>
			<input type="email" id="email" name="email" class="form-control" placeholder="correo electrónico">
			<p><div id = "error" class="alert alert-danger hide" role="alert"></div></p>
        <?php
    Modal::end();
?>