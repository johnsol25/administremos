<?php

use yii\helpers\Html;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use kartik\file\FileInput;
use app\models\ElementoMenu;

/* @var $this yii\web\View */
/* @var $model app\models\Alistamiento */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista formularioRevision-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu_inicial[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}
// echo "<pre>";print_r($variables_vehiculos_empresa);die;
// echo "<pre>";print_r($array_seccion);die;
// echo "<pre>";print_r($definicion_formulario);die;
if($id_activo && $variables_vehiculos_empresa){
	foreach($variables_vehiculos_empresa[$id_activo] AS $key => $data){
		if(is_array($data) && $data['num_variable'] == 1){
			$titulo_variable = $data['nombre_variable'];
			$id_variable_control = $key;
			$valor_minimo = $data['ValorMin'];
			$valor_maximo = $data['ValorMax'];
			$valor_variable = $data['valor_var'];
		}
	}
}
?>
<style type="text/css">
    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
		color: #606060;
    }

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }
    img {
        max-width: 100%;
        height: auto;
        width: auto/9; /* Bug de ie8 */
    }

    .popover{
        max-width:700px;
    }
	
	#MenuPrincipal
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus,
	.navbar-inverse .navbar-nav > .open > a, .navbar-inverse .navbar-nav > .open > a:hover, .navbar-inverse .navbar-nav > .open > a:focus,
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus
	{
		color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo']?>;
		background-color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo'];?> !important;
	}
	
	#MenuPrincipal
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus, 
	.navbar-inverse .navbar-nav > .open > a, .navbar-inverse .navbar-nav > .open > a:hover, .navbar-inverse .navbar-nav > .open > a:focus, 
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus {
		color: #606060 !important;
		background-color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo'];?> !important;
	}

	#MenuPrincipal .icono_menu1 {
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.1em) !important;
		position: absolute;
		top: 18px;
		right: 15px;
	}

	#MenuPrincipal .icono_menu2 {
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.1em) !important;
		position: relative;
		top: -20px;
		right: 15px;
	}

	.field-alistamiento-fecha_reporte{
		height: 10px !important;
	}

	.contenedor-imagen {
		max-width: 600px;  /* Ancho del contenedor */
		max-height: 400px; /* Altura del contenedor */
		overflow: hidden; /* Ocultar partes de la imagen que se salen del contenedor */
	}

	.imagen-redimensionada {
		width: 100%;
		height: 100%;
		object-fit: cover; /* Puede ser cover, contain, etc. */
	}
</style>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>

<!-- Plugin Editable Select -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-editable-select@2.2.5/dist/jquery-editable-select.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery-editable-select@2.2.5/dist/jquery-editable-select.min.js"></script>


<div class = "container" id="container_panel">
    <div class="container">
        <nav id="MenuPrincipal" class="navbar navbar-inverse sidebar" role="navigation" style="position: absolute;height: auto;top: 72px;left: 4px;z-index: 1000;">
            <div class="container-fluid">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#">Menú Módulo</a>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1">
                    <ul class="nav navbar-nav">
						<div class = "col-md-12 col-xs-12" style="background-color:<?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_menu'];?>">
							<input type = "text" id="buscarformuario" name="buscarformuario" class = "form-control" placeholder= "Buscar">
						</div>
                        <?php
							$idsubmenu = Yii::$app->request->get('id');
							if(!$idsubmenu){
								$idsubmenu=ElementoMenu::findOne(Yii::$app->params['menu_seleccionado'])->elemento_padre_id;
							}
// echo '<br/>modulo_seleccionado '.Yii::$app->params['modulo_seleccionado'];
// echo '<br/>id submenu '.$idsubmenu;
// echo '<br/>menu_seleccionado '.Yii::$app->params['menu_seleccionado'];
// echo "<pre>array_menu_inicial : ";print_r($array_menu_inicial[Yii::$app->params['modulo_seleccionado']]);
// die;

							$array_menu =  [];
							$url_modulo = $array_menu_inicial[Yii::$app->params['modulo_seleccionado']]['url'];
							if($array_menu_inicial[Yii::$app->params['modulo_seleccionado']]['opciones'][$idsubmenu]){
// echo "<pre>array_menu_inicial : ";print_r($array_menu_inicial[Yii::$app->params['modulo_seleccionado']]['opciones'][$idsubmenu]['opciones']);
// echo "llega 1";
								if($array_menu_inicial[Yii::$app->params['modulo_seleccionado']]['opciones'][$idsubmenu]['opciones']){
									$array_menu = $array_menu_inicial[Yii::$app->params['modulo_seleccionado']]['opciones'][$idsubmenu]['opciones'];
								}
							}else{
// echo "<pre>array_menu_inicial : ";print_r($array_menu_inicial[Yii::$app->params['modulo_seleccionado']]['opciones']);
// echo "llega 2";
								if($array_menu_inicial[Yii::$app->params['modulo_seleccionado']]['opciones']){
									// Si existe otro nivel
									foreach($array_menu_inicial[Yii::$app->params['modulo_seleccionado']]['opciones'] AS $key => $value){
										if($key == $idsubmenu){
											$array_menu = $value['opciones'];
										}else{
											// echo "<pre>value : ";print_r($value['opciones'][$idsubmenu]);
											if($value['opciones'][$idsubmenu]){
												$array_menu = $value['opciones'];
											}

											// // echo "<pre>value : ";print_r($value['opciones'][$idsubmenu]);
											// if($value['opciones']){
												// // echo "<pre>value : ";print_r($value['opciones']);
												// foreach($value['opciones'] AS $key1 => $value1){
													// if($key1 == $idsubmenu){
														// $array_menu = $value1['opciones'];
													// }else{

													// }
												// }
											// }
										}
									}
								}
							}

// echo "<pre>array_menu : ";print_r($array_menu);
// die('llega');

							if($array_menu['url']){
								// Si solo llega hasta el tercer nivel
								$link = $url_modulo .'/'.$array_menu['url'];
								// if($array_menu['url'])
									// echo "<li style='font-size:0.9em; max-height: 40px !important;' data-grupo ='$array_menu[nombre]'>".Html::a($array_menu['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-list-alt"></span>', null, ['style'=>'font-size:0.9em', 'data-grupo'=>$array_menu['nombre']])."</li>";
							}else{
								if(isset($array_menu)){
									foreach($array_menu AS $key => $value) {
										if($value){
											// echo "<pre>value : ";print_r($value);
											// die;
											if(isset($value['opciones'])){
												// echo "<pre>";print_r($value['opciones']);
												$link = '';
												?>
													<li class="dropdown" style="font-size:0.9em" data-grupo="<?= $value['nombre']?>">
														<a href="#" class="dropdown-toggle" data-grupo="<?= $value['nombre']?>" data-toggle="dropdown"><?= $value['nombre']?><span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-th"></span></a>
														<ul class="dropdown-menu forAnimate" role="menu" data-grupo="<?= $value['nombre']?>">
														<?php
															foreach ($value['opciones'] as $nombre1 => $items1) {
																if(isset($items1['opciones'])){
																	//Agregar recorrido a nuevo nivel
																}else{
																	if(Strlen($items1['nombre'])>28) 
																		$items1['nombre'] = substr($items1['nombre'], 0, 28) . "<br>". substr($items1['nombre'] , 28);

																	$link = $url_modulo.'/'.$items1['url'];
																	echo "<li style='font-size:".(Yii::$app->params['tamanio_letra_tabla']+'0.15')."em; min-height: 25px !important;max-height: 60px !important;' data-grupo ='$value[nombre]'>";
																	echo Html::a($items1['nombre'], [$link, 'id' => $nombre, 'idelemento' => $nombre1], ['style'=>'font-size:'.Yii::$app->params['tamanio_letra_tabla'].'; width: 180px;', 'data-grupo'=>$value['nombre']]);
																	echo '<span class="icono_menu2 pull-right hidden-xs showopacity glyphicon glyphicon-list-alt"></span>';
																	echo "</li>";
																}
															}
														?>
														</ul>
													</li>
												<?php
											} else {
												// Si solo llega hasta el cuarto nivel
												$link = $url_modulo .'/'.$value['url'];
												if($value['url']){
													echo "<li style='font-size:".(Yii::$app->params['tamanio_letra_tabla']+'0.15')."em; min-height: 25px !important;max-height: 60px !important;' data-grupo ='$value[nombre]'>";
													echo Html::a($value['nombre'], [$link, 'id' => $idsubmenu, 'idelemento' => $key], ['style'=>'font-size:'.Yii::$app->params['tamanio_letra_tabla'].'; width: 180px;', 'data-grupo'=>$value['nombre']]);
													echo '<span class="icono_menu1 pull-right hidden-xs showopacity glyphicon glyphicon-list-alt"></span>';
													echo "</li>";
												}
											}
										}
									}
								}
							}
                        ?>
                        <li>
							<?
								echo Html::a('Menú principal', ['/site/menu'], ['style'=>'font-size:0.9em', 'data-grupo'=>'Menú principal']);
								echo '<span class="icono_menu1 pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>';
							?>
						</li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                <?php $form = ActiveForm::begin([
                    // 'action' => '', 
                    'id' => 'form-revision', 
                    'method' => 'post',
                    'enableClientValidation' => true,
                    'options'=>['enctype'=>'multipart/form-data'] // important
                ]); ?>
                    <div class= "hide">
						<?= $form->field($model, 'id_variable_control')->hiddenInput(['value' => $id_variable_control]) ?>
                        <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                        <?= $form->field($model, 'idpregunta')->hiddenInput(['value' => '']) ?>
                        <?= $form->field($model, 'novedad')->hiddenInput(['value' => 'ninguna']) ?>
                        <?= $form->field($model, 'instruccion')->hiddenInput(['value' => '']) ?>
                    </div>

                    <?= Html::a('<span class="glyphicon glyphicon-th-list" aria-hidden="true"></span> Ver listado', ['inspeccionperiodica', 'id_tipo_alistamiento' => $id_tipo_alistamiento, 'clase_alistamiento' => $clase_alistamiento], ['class' => 'btn btn-default']) ?>
					<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['binspeccionperiodica'], ['class' => 'btn btn-default']) ?>

					<div class="col-md-12 clearfix"><hr/></div>
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'id_activo')->hiddenInput(['value' => $id_activo, 'style' => 'height: 12px;']) ?>
                            <div style="position: relative;top: -13px;">
								<?=Select2::widget([
										'name' => 'vehiculo',
										'data' => $vehiculos_empresa,
										'value' => $id_activo,
										'language' => 'es',
										'size' => Select2::SMALL,
										'options' => [
											'placeholder' => 'Seleccione ...',
										],
										'pluginOptions' => [
											// 'allowClear' => true
										],
										'pluginEvents' => [
										   "select2:select" => "function() {
												$('#alistamiento-id_activo').val(this.value);
												$('#alistamiento-id_variable_control').val(0);
												$('#alistamiento-valor_variable').val(0);
												$('#alistamiento-combustible').val(0);
												$('#kmsAct').html('Último Registro: -');
												$('#loading').removeClass('hide');
												$('#alistamiento-novedad').remove();
												$('form').submit();
											}",
										   "select2:unselect" => "function() {
												$('#alistamiento-id_activo').val(0);
												$('#alistamiento-id_variable_control').val(0);
												$('#alistamiento-valor_variable').val(0);
												$('#alistamiento-combustible').val(0);
												$('#kmsAct').html('Último Registro: -');
												$('#loading').removeClass('hide');
												$('#alistamiento-novedad').remove();
												$('form').submit();
											}" 
										]
									]);
								?>
                            </div>
                        </div>
                        <div class="col-md-3">
							<?php
								if($valor_maximo == -1){
									echo $form->field($model, 'valor_variable')->TextInput(['value' => 0,'placeholder' => 'Valor Actual'])->label(isset($titulo_variable)?$titulo_variable:null); 
								}else{
									echo $form->field($model, 'valor_variable')->TextInput(['value' => $valor_maximo,'placeholder' => 'Valor Actual'])->label(isset($titulo_variable)?$titulo_variable:null); 
								}
							?>
                            <label id="kmsAct" class="text-info">Último Registro: <?=$valor_variable?></label>
                        </div>

						<div class="col-md-3">
							<?= $form->field($model, 'fecha_reporte')->hiddenInput(['value' => date('Y-m-d H:i'), 'style' => '']) ?>
							<?= DateTimePicker::widget([
								'id' => 'aux_fecha_reporte',
								'name' => 'aux_fecha_reporte',
								'value' => date('Y-m-d H:i'),
								'removeButton' => false,
								// 'pickerButton' => false,
								// 'pickerButton' => ['icon' => 'time'],
								'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
								'options' => ['placeholder' => 'Seleccione ...'],
								'pluginOptions' => [
									'autoclose' => true,
									'format' => 'yyyy-mm-dd hh:ii',
									'startDate' => date('Y-m-d H:i', strtotime('-1 month')), // Fecha mínima un mes antes
									'endDate' => date('Y-m-d H:i'), // Fecha máxima establecida como la fecha actual
								],
								'pluginEvents' => [
								   "changeDate" => "function(e) {
										var date = $('#aux_fecha_reporte').val();
										$('#alistamiento-fecha_reporte').val(date);
									}",
									"hide" => "function(e) {
										var date = $('#aux_fecha_reporte').val();
										$('#alistamiento-fecha_reporte').val(date);
									}",
								]
							]);
							?>
						</div>

                        <div class="col-md-3 hide"><?= $form->field($model, 'combustible')->TextInput(['value' => 0, 'placeholder' => 'Galones Actuales']) ?>
                        </div>
                    </div>

                    <div class="row">
						<div class="col-md-6 col-xs-12">
							<?=$form->field($model, 'id_empleado_operador')->widget(Select2::classname(), [
									'data' => $array_empleados_activo,
									'language' => 'es',
									'options' => ['placeholder' => 'Seleccione  ...'],
									'size' => Select2::SMALL,
									'pluginOptions' => [
										'allowClear' => true
									],
								]);
							?>
							<?php if(Yii::$app->params['conexion_st_vigia2']['Usuario']){?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							<?php }?>
							<span style ="position: relative;top: -13px;" class="label label-info"><label>Seleccione el operador, si la persona que esta haciendo ésta inspección no es la que va a operar el activo seleccionado</label></span>
						</div>
					</div>

                    <div class="col-md-12 clearfix"><br/></div>

					<?php if(!$id_activo){?>
							<div class="col-md-12 col-xs-12 label-warning" style='min-height: 125px'>
								<h3 class="text-center"><label style="color:#fff">Seleccione el activo al cual desea realizar la inspección</label></h3>
							</div>
					<?php }else{?>
						<?php if(isset($estandar)){?>
							<div class="row" style="overflow-x:auto;">
								<div class="col-md-12 clearfix">
									<?= $estandar;?>
								</div>
							</div>
							<div class="col-md-12 clearfix"><br/></div>
						<?php } ?>

						<!-- Nav tabs -->
						<ul class="nav nav-tabs" id="myTabs" role="tablist">
							<li role="presentation" class="active nav-item"><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Revisión</a></li>
							<li role="presentation" id="divNovedades"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">Novedades</a></li>
						</ul>
						<!-- Tab panes -->
						<div class="tab-content">
							<div role="tabpanel" class="tab-pane active " id="home"><br>
								<div class="col-md-12 clearfix"><br/></div>                        
								<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
									<?php
										$i = 0;$expanded = 'in';//se debe colocar la palabra in en la variable para expandir el panel
										foreach ($array_seccion as $key => $value) {
											?>
											  <div class="panel panel-default">
												<div class="panel-heading" role="tab" id="heading<?=$i?>">
												  <h4 class="panel-title">
													<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse<?=$i?>" aria-expanded="true" aria-controls="collapse<?=$i?>">
													  <?= $value['nombre']?>
													</a>
												  </h4>
												</div>
												<div id="collapse<?=$i?>" class="panel-collapse collapse <?=$expanded?>" role="tabpanel" aria-labelledby="heading<?=$i?>">
												  <div class="panel-body">
													<?php
														if(isset($value['campos'])){
															// echo "<pre>";print_r($value['campos']);
															// [texto_ayuda_opcion]
															foreach ($value['campos'] as $key1 => $value1) {
																$cell_bootstrap = $value1['cell_bootstrap_campo'];
																?>
																<div class="col-md-<?=$cell_bootstrap?>">
																	<div class="panel panel-success"> 
																		<div class="panel-heading col-md-12">
																		  <div class="form-check">
																			<input type="checkbox" id="<?=$key1?>">
																			<label class="" for="Check<?=$key1?>"><h3 class="panel-title"><b><?= $value1['texto_campo']?></b></h3></label>
																			<?php
																				if(trim($value1['texto_ayuda_campo'])){
																					echo " <span class='glyphicon glyphicon-question-sign text-info' data-container='body' data-toggle='popover' data-placement='top' data-trigger='hover' data-html='true' data-content='".$value1['texto_ayuda_campo']."'></span>";
																				}
																			?>
																		  </div>
																		</div>
																		<div class="panel-body">
																			<div class="col-md-12">
																			<?php
																			if($value1['opciones']){
																				foreach ($value1['opciones'] as $key2 => $value2) {
																					if (strlen(stristr($value2['texto_opcion'],'Nota:'))>0) {
																						echo "<label><p>".$value2['texto_opcion'].'</p></label>';
																					}else{
																						echo '<p><label><input id="'.$key2.'" type="checkbox" class="form-check-input grupoCheck'.$key1.'" data-item="'.$value2['texto_opcion'].'" data-name="pregunta">'."&nbsp;&nbsp;".$value2['texto_opcion'].'</label>';
																						if($value2['texto_ayuda_opcion']){
																							echo " <span class='glyphicon glyphicon-question-sign text-info' data-container='body' data-toggle='popover' data-placement='top' data-trigger='hover' data-html='true' data-content='".$value2['texto_ayuda_opcion']."'></span>";
																						}
																						echo '</p>';
																					}
																				}
																			}
																			?>
																			</div>
																		</div>
																	</div>
																</div>
																<?php
																if($value1['salto_campo'])
																	echo '<div id="div_salto_campo_'.$key1.'" class="col-md-12 clearfix"><hr/></div>';
															}
														}
													?>
												  </div>
												</div>
											  </div>
											<?php
											$i++;
											$expanded = '';
										}

										if(!$array_seccion){
											?>
												<div class="col-md-12 col-xs-12 label-danger" style='min-height: 125px'>
													<h3 class="text-center"><span class="label label-danger">Error en la configuración. <br><em>Se debe cargar items a revisar</em></span></h3>
												</div>
											<?php
										}
									?>
								</div>

								<div class="col-md-12 clearfix"></div>

								<?= $form->field($model, 'observaciones')->textarea([
									'rows' => 4,
								]) ?>

								<!-- IMAGENES ILUSTRATIVAS -->
								<?php
									$img1= null;
									$ilustrativa1 = realpath(dirname(__FILE__)).'/../../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$array_images['img1'];
									if (file_exists($ilustrativa1) && $array_images['img1']){
										$img1 = Yii::$app->request->BaseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$array_images['img1'];
									}

									$img2 = null;
									$ilustrativa2 = realpath(dirname(__FILE__)).'/../../web/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$array_images['img2'];
									if (file_exists($ilustrativa2) && $array_images['img2']){
										$img2 = Yii::$app->request->BaseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$array_images['img2'];
									}

									$cols = 12;
									if ($img1 && $img2){
										$cols = 6;
									}

									if ($img1 || $img2){
										?><div class="col-md-12 clearfix"><hr/></div><?php
									
										if ($img1){
											?><div class="contenedor-imagen text-center col-md-<?=$cols?> col-xs-12">
												<img class="imagen-redimensionada" src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente/<?=Yii::$app->user->identity->empresa?>/<?=$array_images['img1']?>">
											</div><?php
										}

										if ($img2){
											?><div class="contenedor-imagen text-center col-md-<?=$cols?> col-xs-12">
												<img class="imagen-redimensionada" src="<?=Yii::$app->request->BaseUrl?>/img/imagen_cliente/<?=Yii::$app->user->identity->empresa?>/<?=$array_images['img2']?>">
											</div><?php
										}
									}
								?>
							</div>
							<div role="tabpanel" class="tab-pane" id="profile">
								<div class="col-md-12 clearfix"><br/></div>

								<input type="hidden" name="idpregunta" id="idpregunta">

								<div class="col-md-2"><b>Fecha reporte</b><label class="form-control text-center"><?=date('Y-m-d')?></label></div>
							
								<div class="col-md-12 clearfix"><br/></div>

								<div class="col-md-6">
									<b>Novedad</b>
									<select id="novedad" name="novedad" class="col-md-12 form-control">
										<?php
											foreach ($array_sintoma as $key => $value) {
												?><option value="<?=$key?>"><?=$value?></option><?php
											}
										?>
									</select>
								</div>

								<div class="col-md-6"><b>Observaciones</b><textarea id ="instruccion" class="col-md-12 form-control" rows="3"></textarea></div>
								
								<div class="col-md-12 clearfix"><br/></div>

								<div class="col-md-12 text-center"><button type="button" id ="btn-novedad" class="btn btn-primary">Agregar novedad</button></div>

								<div class="col-md-12 clearfix"><hr/></div>

								<div class="col-md-12 table-responsive" style="overflow-x:auto;">
									<table id="lista_novedades" name="lista_novedades" class="table table-bordered table-condensed table-striped table-hover">
									  <thead>
										<tr>
										  <th style="width: 40%" scope="col">Novedad</th>
										  <th style="width: 40%" scope="col">Observaciones</th>
										  <th scope="col">Evidencias</th>
										  <th style="width: 5%" scope="col" class="text-center"></th>
										</tr>
									  </thead>
									  <tbody>

									  </tbody>
									</table>
								</div>
							</div>
							<div class="col-md-12 clearfix"><hr/></div>
						</div>

						<div class="col-md-12 text-right">
							<?= Html::Button('Guardar alistamiento', ['id' => 'Guardar', 'name' => 'Guardar', 'class' => 'btn btn-primary']) ?>
						</div>
					<?php }?>
                <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    Modal::begin([
        'id' => 'myModal',
        'header' => '',
        'footer' => '',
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
?>
<script type="text/javascript">
var contador_filas = 1000;
var variables_vehiculos_empresa = <?=json_encode($variables_vehiculos_empresa)?>;
$(document).ready(function(){
	$('[data-toggle="popover"]').popover()

	$('#novedad').editableSelect().on('select.editable-select', function (e, li) {
		// console.log(li.val() + '. ' + li.text());
		$("#novedad").val(li.text());
	});

	//Validar que el ied no sea mayor al maximo definido en el formulario de activo
	if(<?=$valor_maximo?> == -1){
		var data = [];
		data['success'] = 0;
		data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo. Revise los incrementos. Revise los incrementos</label>';
		lanzaRespuesta('<label>Información de novedad</label>', data);
	}
	
    // ELIMINAR LOS BLOQUES QUE NO TIENE CAMPOS NI OPCIONES
    for(t=0;t<50;t++){
    // console.log($("#collapse0 div.panel-body div").html());
        if($("#collapse"+t+" div.panel-body div").html() == undefined){
            $("#heading"+t).remove();
        }
    }

   //Se crea novedad desde el checkbox
    $(":checkbox").change(function(e){
        if($(this).attr('data-name')){
            //Se quita novedad
            if($(this).is(':checked')){
                eliminar($(this).attr('id'));
            }else{//Se agrega novedad
                crearNovedad($(this).attr('id'))
            }
        }else{//Es el checkbox para marcar o desmarcar el grupo
            $('.grupoCheck'+this.id).not(this).prop('checked', this.checked);
            var id = this.id;
            $(".grupoCheck"+id).each(function (index) {
                if($("#"+id).is(':checked')){
                    eliminar(this.id);
                }else{//Se agrega novedad
                    crearNovedad(this.id)
                }
            });
        }
    });

    //Se crea novedad desde el boton agregar novedad
    $('#btn-novedad').click(function (e) {
        var data = [];
        if(!$('#novedad').val()){
            data['msg'] = '<label>Digite la novedad</label>';
            lanzaRespuesta('<label>Información de novedad</label>', data);
            return false;
        }
        crearNovedad($('#idpregunta').val());
    });        

    $('#Guardar').on('click', function () {
        var data = [];

        //verificar que haya marcada alguna opcion
        if($(':checkbox:checked').length == 0){
            data['success'] = 0;
            data['msg'] = '<label>No ha dado respuesta a las preguntas del formulario de la inspección</label>';
            lanzaRespuesta('<label>Información de novedad</label>', data);
            return false;
        }

        //Verificar que por lo menos haya marcada una opcion por panel de cada seccion en la revision
        var marcado_secciones = 1
        $(".form-check :checkbox").each(function(e){
            var bloque = this.id;
            valido = 0
            $(".grupoCheck"+bloque).each(function (index) {
                if($("#"+this.id).is(':checked'))
                    valido = 1
            });
            if(valido == 0)
                marcado_secciones = 0
        });
        if(marcado_secciones == 0){
            data['success'] = 0;
            data['msg'] = '<label>Se debe realizar toda la revisión</label>';
            lanzaRespuesta('<label>Información de novedad</label>', data);

            return false;
        }

        if(!$('#alistamiento-id_activo').val()){
            data['success'] = 0;
            data['msg'] = '<label>Elija el vehículo para la revisión</label>';
            lanzaRespuesta('<label>Información de novedad</label>', data);
            return false;
        }

        if(!$('#alistamiento-valor_variable').val()){
            data['success'] = 0;
            data['msg'] = '<label>Digite el valor actual de la variable del vehículo para la revisión</label>';
            lanzaRespuesta('<label>Información de novedad</label>', data);
            return false;
        }

        if (!/^([0-9])*$/.test($('#alistamiento-valor_variable').val())){
            data['success'] = 0;
            data['msg'] = '<label>Valor de la variable de control no válido</label>';
            lanzaRespuesta('<label>Información de novedad</label>', data);
            return false;
        }

		if(parseFloat(<?=$valor_minimo?>) > parseFloat($('#alistamiento-valor_variable').val())){
			data['success'] = 0;
			data['msg'] = '<label>Valor de la variable es menor o igual que el último registrado</label>';
			lanzaRespuesta('<label>Información de novedad</label>', data);
			return false;
		}

		if(parseFloat(<?=$valor_maximo?>) < parseFloat($('#alistamiento-valor_variable').val())){
			data['success'] = 0;

			//Validar que el ied no sea mayor al maximo definido en el formulario de activo
			if(parseFloat(<?=$valor_maximo?>) == -1){
				data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo. Revise los incrementos</label>';
			}else{
				data['msg'] = '<label>Valor de la variable es mayor al permitido ('+<?=$valor_maximo?>+')</label>';
			}

			lanzaRespuesta('<label>Información de novedad</label>', data);
			return false;
		}

        if(!$('#alistamiento-combustible').val()){
            data['success'] = 0;
            data['msg'] = '<label>Digite el combustible del vehículo para la revisión</label>';
            lanzaRespuesta('Información de novedad', data);
            return false;
        }
        if (!/^([0-9])*$/.test($('#alistamiento-combustible').val())){
            data['success'] = 0;
            data['msg'] = '<label>Valor del combustible no válido</label>';
            lanzaRespuesta('Información de novedad', data);
            return false;
        }
        if($('#alistamiento-combustible').val()<0){
            data['success'] = 0;
            data['msg'] = '<label>El combustible debe ser mayor a cero</label>';
            lanzaRespuesta('Información de novedad', data);
            return false;
        }

        todo_marcado = 1;
        $("#home input:checkbox").each(function(e){
            if(!$(this).is(':checked'))
                todo_marcado = 0;
        });

        if(todo_marcado == 0 && $('#lista_novedades tbody tr').length < 1){
            data['success'] = 0;
            data['msg'] = '<label>Si hay algún problema en su revisión debe existir una novedad</label>';
            lanzaRespuesta('<label>Alistamiento</label>', data);
            return false;
        }else{
            $("#lista_novedades tbody td").each(function(e){
                var name = $(this).attr('name');
                $("#alistamiento-"+name).val('');
                $("#alistamiento-id_pregunta").val('');
            });

            $("#lista_novedades tbody td").each(function(e){
                var name = $(this).attr('name');

                // texto = 'ninguna';
                // if($(this).text())
                    texto = $(this).text();
                    
                lista = $("#alistamiento-"+name).val()+'||'+texto;
                $("#alistamiento-"+name).val(lista);
            });
        }

        lanzaConfirmacion('<label>Confirmación creación revisión</label>','<label><b class = "text-warning">'+'<?=Yii::$app->user->identity->nombre?>'+ '. Acepta que realizó la inspección técnicamente de acuerdo a los parametros impartidos en capacitación y acepta todas las obligaciones legales.</label>', 'enviarFormulario()');
    });

	if(<?=$items_marcados?> == '0'){
		// Se crea todas las novedades inicialmente. Se desmarca los checkbox y se agregan las novedades
		$(":checkbox").each(function (index) {
			if($(this).attr('data-name')){
				crearNovedad($(this).attr('id'))
			}
		});
	}else{
		// Se descartan las novedades. Se marca los checkbox y se quitan las novedades
		$(":checkbox").each(function (index) {
			// console.log(this.id)
			$(this).prop('checked', true);
			eliminar(this.id);
		});
	}
});

function crearNovedad(id_pregunta){
    //validar que novedad no exista
    $("table#lista_novedades tbody tr").each(function (index) {
        if(id_pregunta == this.id)
            return false;
    });

    if(id_pregunta){
        identificador = id_pregunta;
        //Si la novedad se crea desde el formulario con el checkbox
        if($("#"+id_pregunta).attr('data-item'))
            $('#novedad').val($("#"+id_pregunta).attr('data-item'));
    }
    else{
        identificador = contador_filas;
    }

    $('#'+identificador).prop('checked', false);

    var fila = '<tr id = "'+(identificador)+'"><td name="idpregunta" class="hide" id ="'+(identificador)+'">'+(identificador)+'</td><td name = "novedad" id ="'+(identificador)+'">'+$('#novedad').val()+'</td><td name = "instruccion">'+$('#instruccion').val()+'</td>';

    fila+= '<td><input type="file" name ="file-'+(identificador)+'-1" class="classFileInput"><input type="file" name ="file-'+(identificador)+'-2" class="classFileInput"><input type="file" name ="file-'+(identificador)+'-3" class="classFileInput"></td>';

    fila+= '<th name="acciones" class="text-center"><span id = "'+(identificador)+'" class="glyphicon glyphicon-pencil text-primary" aria-hidden="true" onclick="editar(this.id)"></span>  <span id = "'+(identificador)+'" class="glyphicon glyphicon-remove text-primary" aria-hidden="true" onclick="quitar_novedad(this.id)"></span></th></tr>';

    $('#lista_novedades tbody').append(fila); 
    $('#idpregunta').val('');
    $('#novedad').val('');
    $('#instruccion').val('');
    contador_filas++;
	
	// Quitar opcion filtrada para volver a realizar una busqueda
	$('#novedad').val('').editableSelect('filter');
}

function editar(id_fila){
    $("#lista_novedades tbody #"+id_fila+" td").each(function(e){
        $("#"+$(this).attr('name')).val($(this).text());
    });
    eliminar(id_fila);
} 

function quitar_novedad(id_fila){
    id_borrar = id_fila;
    lanzaConfirmacion('Eliminacion novedades','Realmente desea eliminar esta novedad', 'eliminar('+id_fila+')');
}

function eliminar(id_borrar){
    $("#lista_novedades tbody #"+id_borrar).remove();
    $('#myModal').modal('hide');
    $('#'+id_borrar).prop('checked', true);
}

function enviarFormulario(){
	$('#loading').removeClass('hide');
	$('.okay-button').remove();
    $("form").submit();
}
</script>