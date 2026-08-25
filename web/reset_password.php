<html>
<style>
	.imagenLogin{
		width:100%;
		height:100%;
		background-size: 100% 100%;
		background-repeat:no-repeat;
		background-size: cover;
		position: relative;
		top: -15px;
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

	.form-control {
		border-radius: 15px !important;
		width: 50%;
		height: 34px;
		padding: 6px 12px;
		font-size: 14px;
		line-height: 1.42857143;
		color: #555;
		background-color: #fff;
		background-image: none;
		border: 1px solid #ccc;
		border-radius: 4px;
		-webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
		box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075);
		-webkit-transition: border-color ease-in-out .15s, -webkit-box-shadow ease-in-out .15s;
		-o-transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
		transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
	}

	.btnsalir{
		border: 1px solid #FAE12B !important;
		border-radius: 15px !important;
		padding: 5px 12px 8px 10px !important;
		width: 35% !important;
		background-color: #FAE12B;
		color: #fff !important;
		cursor: pointer;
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
	
	.politicas{
		text-align:justify;
		color: #a94442;
		background-color: #f2dede;
		border-color: #ebccd1;
		padding: 15px;
		margin-bottom: 20px;
		border: 1px solid transparent;
		border-radius: 4px;
		width: 50%;
	}
</style>
<body>
<?php
error_reporting(-1);
error_reporting(E_ALL);
ini_set('error_reporting', E_ALL);
$params = include("../config/params.php");


try {
	// echo "db";print_r($_GET);
	echo "<div style='display:none'>";
		date_default_timezone_set('America/Bogota');
		include("../cronTab/conexionDB.php");
		$db = new MySQL;
	echo "</div>";

	if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['token'])) {
		$token = $_GET['token'];

		// Verifica si el token es válido y no ha expirado
		$stmt = "
			SELECT *
			FROM password_resets 
			WHERE activate = 1 AND identificacion = '".base64_decode($_GET['id'])."' AND token = '".$_GET['token']."' AND expiry > NOW()
		";
		// echo"<pre>stmt = ".$stmt;//die;
		$result = $db->consulta($stmt);
		$resultados = $db->fetch_array($result);
		// echo "<pre>->resultados ";print_r($resultados);

		if($resultados){
			$email = $resultados['email'];
			$identificacion = $_GET['id'];
			?>
				<table style="width:100%">
					<tr>
						<th style="width:50%">
							<div class="classParte" style=";">
								<?php $logo_sigmansas = './img/application/ImagenLogin.jpg';?>
								<img class = "imagenLogin" src="<?= $logo_sigmansas;?>" style= "">
							</div>
						</th>
						<th style="width:50%;">
							<div class="classParte" style="">
								<h3 style = "color: #FAE12B">RESTABLECER CONTRASEÑA</h3>

								<form action='reset_password.php' method='POST'>
									<input type='hidden' name='id' value='<?=$identificacion?>'>
									<input type='hidden' name='email' value='<?=$email?>'>
									<input type='hidden' name='token' value='<?=$token?>'>
									<input type='password' id='password' name='password' class='form-control' placeholder="Nueva contraseña"><br/><br/>
									<center>
									<b>La contraseña digitada debe cumplir la siguiente política de seguridad:</b><br/>
									<div class="politicas"><?=$params["politica_password"]["politica"]?></div>
									</center>	

									<h5><button type='submit' class="btnsalir">Aceptar</button></h5>
								</form>
							</div>
						</th>
					</tr>
				</table>
			<?php
		}else{
			echo "El token es inválido o ha expirado.";
		}
	}else{
		// echo "db";print_r($_POST);die;
		if($_SERVER["REQUEST_METHOD"] === "POST") {
// echo "<pre>params = ";print_r($params['politica_password']['validacion']);
			if (preg_match($params['politica_password']['validacion'], $_POST['password'])) {
				$id = base64_decode($_POST['id']);
				$email = $_POST['email'];
				$token = $_POST['token'];
				$password = md5($_POST['password']);

				$update_pass = "
					UPDATE usuario
						INNER JOIN usuario_empleado on usuario_empleado.id = usuario.id
						INNER JOIN empleado on usuario_empleado.id_empleado = empleado.id_empleado AND empleado.correo_electronico = '$email' AND empleado.nro_identificacion = '$id'
						SET password = '$password'
					WHERE empleado.correo_electronico = '$email' AND empleado.nro_identificacion = '$id'
				";
				// // echo "<pre>".$update;
				$edicion = $db->consulta($update_pass);

				$update_resets = "
					UPDATE password_resets
						SET activate = 0
					WHERE token = '$token' AND email = '$email' AND identificacion = '$id' AND activate = 1;
				";
				// // echo "<pre>".$update_resets;
				$edicion = $db->consulta($update_resets);

				?><script>
					alert("La contraseña fue restaurada satisfactoriamente. Se enviará al formulario para que inicie sesión");
					window.location.href = './index.php?r=site%2Flogout';
				</script><?php
				exit();
			} else {
				?><script>
					alert("La contraseña no cumple con la política de seguridad.");
					window.location.href = 'reset_password.php?token='+'<?=$_POST['token']?>'+'&id='+'<?=$_POST['id']?>';
				</script><?php
				exit();
			}
		}else{
			header('Location: ./index.php');
		}
	}
} catch (Exception $e) {
	echo 'Excepción capturada: ',  $e->getMessage(), "\n";
	return json_encode(array('success' => 0, 'msg' => '<label>Error en el proceso de recuperación de contraseña.</label>'));
}
?>
</body>
</html>