<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

// echo "<pre>";print_r(Yii::$app->user->identity);die;
if(!isset(Yii::$app->user->identity->menu)){
	Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista menu principal");
	Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

// echo "<pre>";print_r(Yii::$app->user->identity->menu);die;
$this->title = 'Menu principal';
$this->params['breadcrumbs'][] = $this->title;
?>
<style type="text/css">
.wrapper {    
    margin-top: 50px;
    margin-bottom: 20px;
}

.thumbnail{
	border: 1px solid #dfe0e1;
	max-height: 300px;
	max-width: 250px;
	min-height: 200px;
	min-width: 150px;

	-webkit-border-radius: 15px 15px 15px 1px;
	border-radius: 10px 10px 10px 10px;

	-webkit-box-shadow: 10px 10px 5px 5px #dfe0e1;
	box-shadow: 5px 5px 5px 5px #dfe0e1;
}

.thumbnail:hover{
	background: #f5f5f5;
	border: 1px solid #ddd !important;
	color: #606060;
}

span a{
	font-size: 0.7em !important;
}

</style>
<div class = "container">
	<div class="wrapper text-center">

		<div class="dropdown hide">
			<a id="dLabel" data-target="#" href="http://example.com" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><span class="caret"></span></a>
			<ul class="dropdown-menu" aria-labelledby="dLabel"></ul>
		</div>

		<?php
			$i=0;
			foreach (Yii::$app->user->identity->menu as $key => $opciones_menu) {
				if(isset($opciones_menu['nombre'])){
					//Obtener link del controlador
					$link = '';
					if(isset($opciones_menu['url']) && !empty($opciones_menu['url']))
						$link = $opciones_menu['url'];

					//Obtener link de primer menu para direccionar por defecto a este.
					$link_aux = '';
					if(isset($opciones_menu['opciones']) && !empty($opciones_menu['opciones'])){
						//busca link en primer nivel
						$id_elemento_menu = null;$id_elemento_menu_nivel = null;
						foreach ($opciones_menu['opciones'] as $id_elemento => $value) {
						 	if(empty($link_aux) && isset($value['opciones'])){
						 		//busca link en segundo nivel
						 		foreach ($value['opciones'] as $key1 => $value1){
						 			if(empty($link_aux)){
						 				$link_aux = $value1['url'];
										$id_elemento_menu = $id_elemento;
										$id_elemento_menu_nivel = $key1;
						 			}
						 		}
						 	}else{
						 		if(empty($link_aux)){
						 			$link_aux = $value['url'];
									$id_elemento_menu = $id_elemento;
									$id_elemento_menu_nivel = $id_elemento;
								}
						 	}
						}
					}

					$link = $link .'/'.$link_aux;
					if(empty($link_aux) || empty($link))
						$link = '';

					if(isset($opciones_menu['imagen']) && !empty($opciones_menu['imagen']))
						$imagen = \Yii::$app->request->BaseUrl.'/img/application/'.$opciones_menu['imagen'];
					else
						$imagen = \Yii::$app->request->BaseUrl.'/img/application/'.Yii::$app->params['ImagenError'];
					?>
					<div class="card col-md-3 col-xs-12">
						<center>
							<div id="<?=$key?>" class="thumbnail">
								<?= Html::a("<img class='img-fluid' src='".$imagen."' alt='".$opciones_menu['nombre']."'>", [$link, 'id' => $id_elemento_menu, 'idelemento' => $id_elemento_menu_nivel], ['class'=>'', 'data-method'=>'post']); ?>
								<div class="caption">
									<h4 class="card-title text-warning">
										<label>
											<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
											<?= Html::a($opciones_menu['nombre'], [$link, 'id' => $id_elemento_menu, 'idelemento' => $id_elemento_menu_nivel], ['class'=>'', 'data-method'=>'post', 'style' => 'font-size: 0.8em !important;text-decoration:none;']); ?>
										</label>
									</h4>
									<?php
										if(isset($opciones_menu['agrupacion'])){
											?><div class="btn-group" role="group" aria-label="..."><?php
											foreach ($opciones_menu['agrupacion'] as $key => $value) {
												?>
												  <div class="btn-group" role="group">
													<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?= trim($key);?>
													  <span class="caret"></span>
													</button>
													<ul class="dropdown-menu">
														<?php //print_r($value);die;
															foreach ($value as $data) {
																echo '<li>'.Html::a($data['nombre'], [$data['link'], 'id' => $id_elemento_menu, 'idelemento' => $id_elemento_menu_nivel], ['class'=>'', 'style' => '']).'</li>';
															}
														?>
													</ul>
												  </div>
												<?php
											}
											?></div><?php
										}
									?>
								</div>
							</div>
						</center>
					</div>
					<?php
					$i++;
					if($i==4){
						echo "<div class='col-md-12 col-xs-12 clearfix'></div>";
						$i=0;
					}
				}
			}
		?>
	</div>
</div>
<script type="text/javascript">
$(function() {
// console.log(array_menu)
	$('.thumbnail').on('click', function (e) {
		body = menuN1(array_menu, $(this)[0].attributes.id.value, null, '<?=Yii::$app->params['ImagenError']?>', '<?=Yii::$app->request->BaseUrl?>', 'menuprincipal');
		$('#menuOpciones1 .modal-header').hide();
		$('#menuOpciones1 .modal-body').hide();
		$('#menuOpciones1 .modal-footer').html('');
		$("#menuOpciones1 .modal-footer").append('<div class="col-md-12 col-xs-12 text-center">'+body+'</div>');
		$('#menuOpciones1').modal('show');

		return false;
	});
});
</script>