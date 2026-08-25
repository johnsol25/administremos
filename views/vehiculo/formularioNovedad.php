<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\file\FileInput;
use app\models\ElementoMenu;
use yii\web\JsExpression;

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
// echo "<pre>->";print_r($variables_vehiculos_empresa);die;
?>
<style type="text/css">
    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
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
	
	#MenuPrincipal ul li a{
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		text-align: justify;
		font-stretch: condensed;
		color: #606060;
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
</style>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>


<!-- http://indrimuska.github.io/jquery-editable-select/ -->
<script src="//code.jquery.com/jquery-1.12.4.min.js"></script>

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

					<?php if($array_data_inspeccion['fecha_inspeccion']){?>
						<div class="text-left col-md-12">
							<p>
								<?= Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> listado inspecciones', ['controlactivos/inspecciones'], ['class' => 'btn btn-default']) ?>
							</p>
						</div>	
					<?php }else{?>
						<?php if($permisos[64]){?>
							<div class="text-right col-md-12">
								<p>
									<?=Html::button('<i class="glyphicon glyphicon-dashboard"></i> cargue masivo', [
										'id' => 'masiva', 
										'type' => 'button', 
										'title' => '<label>Cargar novedades desde archivo excel</label>', 
										'class' => 'text-primary btn btn-xs btn-info',
										'onclick' => "$('#form_masivo').modal('show')",
										'data-placement' => 'bottom',
										'data-toggle' => 'tooltip',
										'data-html' => 'true',
									]);
									?>
								</p>
							</div>
						<?php }?>
					<?php }?>

					<div class="col-md-12 clearfix"><br/></div>

					<?php $form = ActiveForm::begin([
						// 'action' => '', 
						'id' => 'form-revision', 
						'method' => 'post',
						'enableClientValidation' => true,
						'options'=>['enctype'=>'multipart/form-data'] // important
					]); ?>

						<div class = "hide">
							<?= $form->field($model, 'id_variable_control')->hiddenInput(['value' => '']) ?>
							<?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
							<!-- NO modificar fecha reporte porque se utiliza para capturar el momento cuando se inicia el alistamiento-->
							<?= 1;/*$form->field($model, 'fecha_reporte')->hiddenInput(['value' => date('Y-m-d H:i:s')])*/ ?>
							<?= $form->field($model, 'id_pregunta')->hiddenInput(['value' => '']) ?>
							<?= $form->field($model, 'novedad')->hiddenInput(['value' => '']) ?>
							<?= $form->field($model, 'instruccion_recibida')->hiddenInput(['value' => '']) ?>
							<input type = "hidden" id = "id_pregunta" name = "id_pregunta">
							<input type = "hidden" id = "id_inspeccion_activo" name = "id_inspeccion_activo" value = "<?=$array_data_inspeccion['id_inspeccion_activo']?>">							
							<input type = "hidden" id = "fecha_inspeccion" name = "fecha_inspeccion" value = "<?=$array_data_inspeccion['fecha_inspeccion']?>">							
							<input type = "hidden" id = "valor_variable_control" name = "valor_variable_control" value = "<?=$array_data_inspeccion['valor_variable_control']?>">							
							<input type = "hidden" id = "id_activo" name = "id_activo" value = "<?=$array_data_inspeccion['id_activo']?>">							
						</div>

						<!--div class="col-md-2"><label><b>Fecha reporte</b></label><label class="form-control text-center"><?=date('Y-m-d')?></label></div-->
						<div class="col-md-3">
							<?=$form->field($model, 'fecha_reporte')->widget(DatePicker::classname(), [
								'options' => ['placeholder' => 'Seleccione'],
								'readonly' => true,
								'language' => 'es',
								'value' => date('Y-m-d'),
								'pluginOptions' => [
									'format' => 'yyyy-mm-dd',
									'todayHighlight' => true,
									'autoclose' => true,
									'endDate' => 'now',
								],
								'pluginEvents' => [
								   "changeDate" => "function(e) {
										$.each(variables_vehiculos_empresa[$('#alistamiento-id_activo').val()],function (i,v) {
											if(v.num_variable == 1){	
	// console.log(v);
												id_variable_capturada = i;
												titulo_variable = v.nombre_variable;
												valor_minimo = v.ValorMin;
												valor_maximo = v.ValorMax;
												valor_variable = v.valor_var;
												fecha_inferior = v.fecha_inferior.split(' ')[0].split('-');
												iedKms = v.iedKms
											}
										});

										var aFecha1 = fecha_inferior;
										var aFecha2 = $('#alistamiento-fecha_reporte').val().split('-');
										var fFecha1 = Date.UTC(aFecha1[0],aFecha1[1]-1,aFecha1[2]);
										var fFecha2 = Date.UTC(aFecha2[0],aFecha2[1]-1,aFecha2[2]);
										var dif = fFecha2 - fFecha1;
										var dias = Math.floor(dif / (1000 * 60 * 60 * 24));
										// console.log(dias);
										valor_maximo = parseFloat(valor_variable)+((dias*parseFloat(iedKms))+parseFloat(iedKms));

										$('#alistamiento-valor_variable').val(valor_maximo);
									}"
								]
							]);
							?>
							<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
						</div>
		
						<div class="col-md-4">
							<?= $form->field($model, 'id_activo')->hiddenInput(['style' => 'height: 12px;']) ?>
							<?php
								$array = [];
								foreach ($vehiculos_empresa as $key => $value) {
									foreach ($value as $key1 => $value1) {
										if($key1 <> 'nombre')
										  $array[$value['nombre']] = $value1;  
									}
								}
							?>
							<div style="position: relative;top: -13px;">
								<?=Select2::widget([
										'name' => 'vehiculo',
										'data' => $array,
										'language' => 'es',
										'options' => [
											'placeholder' => 'Seleccione vehículo ...',
										],
										'pluginOptions' => ['allowClear' => true],
										'pluginEvents' => [
										   "select2:select" => "function() {
											   $('#alistamiento-id_activo').val(this.value);
											   variablesControl(this.value);
											}",
										   "select2:unselect" => "function() {
												$('#alistamiento-id_activo').val(null);
												$('#alistamiento-id_variable_control').val(0);
												$('label[for=alistamiento-valor_variable]').html('VALOR VARIABLE');
												$('#alistamiento-valor_variable').val(0);
												$('#alistamiento-combustible').val(0);
												$('#kmsAct').html('-');
												$('#alistamiento-novedad').val('');
											}" 
										]
									]);
									// echo "<pre>";print_r($variables_vehiculos_empresa);
								?>
							</div>
							<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
						</div>

						<div class="col-md-3"><?= $form->field($model, 'valor_variable')->TextInput(['placeholder' => 'Valor Actual']) ?>
							<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							<label id="kmsAct" class="text-info"></label>
						</div>

						<div class="col-md-2">
							<?= $form->field($model, 'combustible')->TextInput(['placeholder' => 'Galones Actuales', 'value' => 0]) ?>
						</div>

						<div class="col-md-6">
							<label><b>modo detección</b></label><br>
							<?php
								foreach(Yii::$app->params['modo_deteccion_descartados'] AS $value){
									unset($array_data[$value]);
								}

								echo Select2::widget([
									'name' => 'id_modo_deteccion',
									'id' => 'id_modo_deteccion',
									'language' => 'es',
									'size' => Select2::SMALL,
									'data' =>  $array_mododeteccion,
									'options' => [
										'placeholder' => 'Seleccione modo detección...',
										'class' => 'requerido',
										'data-id' => 'tipo_orden',
									],
									'pluginOptions' => ['allowClear' => false],
									'pluginEvents' => [
									   "select2:select" => "function() {

										}",
									   "select2:unselect" => "function() {

										}"
									]
								]);
							?>
							<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
						</div>

						<div class="col-md-6">
							<label><b>Posible Responsable Daño</b></label><br>
							<?php
								// foreach(Yii::$app->params['modo_deteccion_descartados'] AS $value){
									// unset($array_data[$value]);
								// }

								echo Select2::widget([
									'name' => 'id_empleado_responsable',
									'id' => 'id_empleado_responsable',
									'language' => 'es',
									'size' => Select2::SMALL,
									'data' =>  $array_empleados,
									'options' => [
										'placeholder' => 'Seleccione responsable...',
										'class' => 'requerido',
										'data-id' => 'tipo_orden',
									],
									'pluginOptions' => ['allowClear' => false],
									'pluginEvents' => [
									   "select2:select" => "function() {

										}",
									   "select2:unselect" => "function() {

										}"
									]
								]);
							?>
							<!--span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span-->
						</div>

						<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
						<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
						<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
						<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

						<div class="col-md-4">
							<label><b>Lugar Operación</b></label><br>
							<?php
								echo Select2::widget([
									'name' => 'id_lugar_operacion',
									'id' => 'id_lugar_operacion',
									'language' => 'es',
									'size' => Select2::SMALL,
									'data' =>  $array_lugaroperacion,
									'options' => [
										'placeholder' => 'Seleccione lugar operación...',
										'class' => 'requerido',
										'data-id' => 'tipo_orden',
									],
									'pluginOptions' => ['allowClear' => false],
									'pluginEvents' => [
									   "select2:select" => "function() {

										}",
									   "select2:unselect" => "function() {

										}"
									]
								]);
							?>
							<!--span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span-->
						</div>

						<div class="col-md-4">
							<?php
								echo $form->field($model, 'id_subproceso')->widget(Select2::classname(), [
									'data' => $array_subproceso,
									'language' => 'es',
									'options' => ['placeholder' => 'Seleccione Subproceso ...'],
									'size' => Select2::SMALL,
									'pluginOptions' => [
										'allowClear' => true
									],
								]);
							?>
							<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
						</div>

						<div class="col-md-4">
							<?=$form->field($model, 'id_causa_devolucion_patio')->widget(Select2::classname(), [
									'data' => $array_causa_devolucion,
									'language' => 'es',
									'options' => ['placeholder' => 'Seleccione Causa ...'],
									'size' => Select2::SMALL,
									'pluginOptions' => [
										'allowClear' => true
									],
								]);
							?>
						</div>

						<div class="col-md-12 clearfix"></div>

						<div class="col-md-5">
							<?php
// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup = '<span style="color:#00000F"><b>('+repo.codigo+')</b></span> - ' + repo.text;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

							$label_empleado_atiende_novedad = $model->getAttributeLabel('id_empleado_atiende_novedad');
							if(Yii::$app->params['cargos_atiende_novedades'][Yii::$app->user->identity->id_empresa]){
								$label_empleado_atiende_novedad.=' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-html="true" data-trigger="hover" data-content="Solo se puede agregar empleados con cargos de código <b><em>'.implode(', ',Yii::$app->params['cargos_atiende_novedades'][Yii::$app->user->identity->id_empresa]).'</em></b>"></span>';
							}

							// Register the formatting script
							$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

							echo $form->field($model, 'id_empleado_atiende_novedad')->widget(Select2::classname(), [
								'language' => 'es',
								'size' => Select2::SMALL,
								'options' => [
									'placeholder' => 'Seleccione Empleado ...',
									'data-id' => 'id_empleado_atiende_novedad',
								],
								'pluginOptions' => [
									'allowClear' => true,
									'minimumInputLength' => 3,
									'ajax' => [
										'url' => Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fbusquedaempleadosajax',
										'dataType' => 'json',
										'delay' => 350,
										'data' => new JsExpression("function(params) {
											return {
												q:params.term
												, filtro_cargo: '".json_encode(Yii::$app->params['cargos_atiende_novedades'][Yii::$app->user->identity->id_empresa])."'
												, page: params.page}; 
											}
										"),
										'processResults' => new JsExpression('function(data, params) {
											$("#id_empleado_atiende_novedad").focus();
											return {
												results: $.map(data, function (item) {
													return {
														id: item.id_empleado,
														text: item.nombre,
														nro_identificacion: item.nro_identificacion,
														codigo: item.codigo,
													}
												})
											};
										}'),
										'cache' => true
									],
									'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
									'templateResult' => new JsExpression('formatRepo'),
								],
								'pluginEvents' => [
									"select2:select" => "function() {}",
									"select2:unselect" => "function() {}"
								]
							])->label($label_empleado_atiende_novedad);
							?>
						</div>

						<div class="col-md-5">
							<?php
								echo $form->field($model, 'id_solucion_novedad')->widget(Select2::classname(), [
									'data' => $array_solucion_novedad,
									'language' => 'es',
									'options' => ['placeholder' => 'Seleccione solución ...'],
									'size' => Select2::SMALL,
									'pluginOptions' => [
										'allowClear' => true
									],
								]);
							?>
						</div>

						<div class="col-md-2">
							<?= $form->field($model, 'id_sistema_operaciones')->TextInput(['placeholder' => '', 'value' => '']) ?>
							<!--span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span-->
						</div>

						<div class="col-md-12 clearfix"><hr/></div>

						<div class="col-md-6"><label><b>Novedad</b></label>
							<select id="Cnovedad" name="Cnovedad" class="col-md-12 form-control">
								<?php 
									foreach ($array_sintoma as $key => $value) {
										?><option value="<?=$key?>"><?=$value?></option><?php
									}
								?>
							</select>
							<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
						</div>

						<div class="col-md-6"><label><b>Observaciones</b></label><textarea id ="instruccion" class="col-md-12 form-control" rows="1"></textarea></div>
						
						<div class="col-md-12 clearfix"><br/></div>

						<div class="col-md-12 text-center"><button type="button" id ="btn-novedad" class="btn btn-xs btn-primary">Agregar novedad</button></div>

						<div class="col-md-12 clearfix"><hr/></div>

						<div class="col-md-12 table-responsive" style="overflow-x:auto;">
							<table id="lista_novedades" name="lista_novedades" class="table table-bordered table-condensed table-striped table-hover">
							  <thead>
								<tr>
								  <th style="width: 40%" scope="col"><label>Novedad</label></th>
								  <th style="width: 40%" sscope="col"><label>Observaciones</label></th>
								  <th scope="col"><label>Evidencias</label></th>
								  <th style="width: 5%" scope="col" class="text-center"></th>
								</tr>
							  </thead>
							  <tbody>

							  </tbody>
							</table>
						</div>

						<div class="col-md-12 text-right">
							<?= Html::Button('Guardar', ['id' => 'Guardar', 'name' => 'Guardar', 'class' => 'btn btn-primary']) ?>
						</div>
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



$form = ActiveForm::begin([
	'options'=>['enctype'=>'multipart/form-data'] // important
]);
	Modal::begin([
		'header'=>'<h4>CARGUE MASIVO</h4>',
		'footer'=>'
			<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
			<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Cargar novedades</button>
			',
		'id'=> 'form_masivo',
		'size'=> 'modal-md',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		?>
			<p class = "text-right">
				<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_novedad_activos.xlsx">
					<span class="glyphicon glyphicon-floppy-save"></span> Plantilla excel
				</a>
			</p>
			<p>
				<label>cargar archivo</label>  <span class="glyphicon glyphicon-asterisk text-danger"></span>
				<center>
				<?php
					echo FileInput::widget([
						'name' => 'file',
						'id' => 'file',
						'options'=>[
							'enctype' => 'multipart/form-data',
							'multiple'=>false,
							'accept' => 'doc/*', 'file/*',
							'enableLabel' => TRUE,
						],
						'language' => 'es',
						'pluginOptions' => [
							'maxFileSize'=> Yii::$app->params['maxFileSize'],
							'previewClass' => "bg-warning",
							'showPreview' => false,
							'showCaption' => true,
							'showRemove' => false,
							'showUpload' => false,
							'browseClass' => 'btn btn-primary btn-block',
							'browseLabel' =>  'Examinar',
							'initialPreviewAsData'=> true,		
							'allowedFileExtensions' => ['xlsx','xls'],
						]
					]);
				?>
				</center>
				<label class="nota">Solo se permite archivos EXCEL y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
			</p>

			<p>
				<label class="nota alert-warning" style="padding: 5px;">
					<small>En la plantilla descargada las columnas con titulo en color rojo son obligatorias</small>
				</label>
			</p>

			<p>
				<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
			</p>
		<?php
	Modal::end();
ActiveForm::end();
?>
<script type="text/javascript">
	var titulo_msj = '<label>Información de novedad</label>';
    var contador_filas = 1000;
    var variables_vehiculos_empresa = <?=json_encode($variables_vehiculos_empresa, false)?>;
	// console.log(variables_vehiculos_empresa);
    $(document).ready(function(){
		$('[data-toggle="tooltip"]').tooltip();

		// Si se creo una solicitud de novedad se envia el mensajes de confirmación
		if('<?=$nueva_insercion;?>'=='S'){
			var data = [];
			data['success'] = 1;
			data['msg'] = '<label>la(s) solicitud(es) de novedad(es) <em><u><?=$id_alistamiento_creado;?></u></em> fue(ron) creada(s) correctamente</label>';
			lanzaRespuesta('<label>solicitud de novedad</label>', data, false);
			// Se recarga de esta forma para resetear la variable nueva_insercion.
			$("#BtnCerrar").attr("onclick", "recargarPagina()");
		}

		// Poner fecha actual inicialmente en el campo fecha reporte
		var strDate = '<?=$array_data_inspeccion["fecha_inspeccion"]?$array_data_inspeccion["fecha_inspeccion"]:date("Y-m-d")?>'
		$('#alistamiento-fecha_reporte').val(strDate).trigger('change');

		$('#Cnovedad').editableSelect()
		.on('select.editable-select', function (e, li) {
			// console.log(li.val() + '. ' + li.text())
			$("#Cnovedad").val(li.text());
		});

        $('#btn-novedad').click(function (e) {
            var data = [];
            if(!$('#Cnovedad').val()){
                data['msg'] = '<label>Digite la novedad</label>';
                lanzaRespuesta(titulo_msj, data);
                return false;
            }

			// // Validar existencia novedades reportadas
			// $.ajax({
				// url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Frevisarexistencianovedad'?>',
				// type: 'post',
				// async: false, 
				// dataType: "json",
				// data: {
					// 'id_activo': $('#alistamiento-id_activo').val(),
					// 'novedad': $('#Cnovedad').val()
				// },
				// success: function (resp) {
					// if(resp == 'S'){
						// data = [];
						// data['success'] = 0;
						// data['msg'] = '<label>Ya se reportó una novedad igual a la que desea realizar</label>';
						// lanzaRespuesta(titulo_msj, data);
						// return false;
					// }else{
						crearNovedad($('#idpregunta').val());
					// }
				// }
			// });
        }); 

        $('#Guardar').on('click', function () {
            var $btn = $(this).button('loading');
            var data = [];

            if(!$('#alistamiento-fecha_reporte').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija la fecha de reporte para la solicitud de novedad</label>';
                lanzaRespuesta(titulo_msj, data);
                $btn.button('reset');
                return false;
            }

            if(!$('#alistamiento-id_activo').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija el vehículo para la solicitud de novedad</label>';
                lanzaRespuesta(titulo_msj, data);
                $btn.button('reset');
                return false;
            }

            if(!$('#alistamiento-valor_variable').val()){
                data['success'] = 0;
                data['msg'] = '<label>Digite el valor de la variable control del vehículo para la solicitud de novedad</label>';
                lanzaRespuesta(titulo_msj, data);
                $btn.button('reset');
                return false;
            }

            if (!/^([0-9])*$/.test($('#alistamiento-valor_variable').val())){
                data['success'] = 0;
                data['msg'] = '<label>Valor de la variable de control no válido</label>';
                lanzaRespuesta(titulo_msj, data);
                $btn.button('reset');
                return false;
            }		

            $('#alistamiento-combustible').val(0);

			// // Consultar información variable control para realizar validaciones
            // $.ajax({
                // url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
                // type: 'post',
                // async: false, 
                // dataType: "json",
                // data: {'id_activo': $('#alistamiento-id_activo').val()},
                // success: function (resp) {
					// if(resp){
						// $.each(resp, function(key, value) {
							// $.each(value, function(key1, value1) {
								// if (value1 instanceof Object == true) {
									// if(value1.num_variable == 1){
										// titulo_variable = value1.nombre_variable;
										// valor_minimo = value1.ValorMin;
										// valor_maximo = value1.ValorMax;
										// valor_variable = value1.valor_var;
										// fecha_inferior = value1.fecha_inferior.split(' ')[0].split('-');
										// iedKms = value1.iedKms;
									// }
								// }
							// });
						// });
					// }
                // }
            // });

			if(parseFloat(valor_minimo) > parseFloat($('#alistamiento-valor_variable').val())){
				data['success'] = 0;
				data['msg'] = '<label>Valor de la variable de control es menor o igual que el último registrado</label>';
				lanzaRespuesta(titulo_msj, data);
				$btn.button('reset');
				return false;
			}

			if(parseFloat(valor_maximo) < parseFloat($('#alistamiento-valor_variable').val())){
				data['success'] = 0;
				//Validar que el ied no sea mayor al maximo definido en el formulario de activo
				if(valor_maximo == -1){
					data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo</label>';
				}else{
					data['msg'] = '<label>Valor de la variable de control es mayor al permitido ('+valor_maximo+')</label>';
				}

				lanzaRespuesta(titulo_msj, data);
				$btn.button('reset');
				return false;
			}

            if(!$('#alistamiento-combustible').val()){
                data['success'] = 0;
                data['msg'] = '<label>Digite el combustible del vehículo para la revisión</label>';
                lanzaRespuesta(titulo_msj, data);
                return false;
            }
            if (!/^([0-9])*$/.test($('#alistamiento-combustible').val())){
                data['success'] = 0;
                data['msg'] = '<label>Valor del combustible no válido</label>';
                lanzaRespuesta(titulo_msj, data);
                $btn.button('reset');
                return false;
            }	

            // if($('#alistamiento-combustible').val()<=0){
            //     data['success'] = 0;
            //     data['msg'] = '<label>El combustible debe ser mayor a cero</label>';
            //     lanzaRespuesta(titulo_msj, data);
            //     return false;
            // }

			// Validar existencia novedades reportadas
            $("#lista_novedades tbody td").each(function(e){
                var name = $(this).attr('name');
				if(name){
					if(name == 'Cnovedad'){
						// Consultar información novedades para realizar validaciones
						$.ajax({
							url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Frevisarexistencianovedad'?>',
							type: 'post',
							async: false, 
							dataType: "json",
							data: {
								'id_activo': $('#alistamiento-id_activo').val(),
								'novedad': $(this).html()
							},
							success: function (resp) {
								if(resp == 'S'){
									data = [];
									data['success'] = 0;
									data['msg'] = '<label>Ya se reportó una novedad igual a la que desea realizar</label>';
									lanzaRespuesta(titulo_msj, data);
									return false;
								}
							}
						});
					}
				}
            });

            if(!$('#id_modo_deteccion').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija el modo de detección de la novedad</label>';
                lanzaRespuesta(titulo_msj, data);
                $btn.button('reset');
                return false;
            }	


            if(!$('#alistamiento-id_subproceso').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija el subproceso de la novedad</label>';
                lanzaRespuesta(titulo_msj, data);
                $btn.button('reset');
                return false;
            }	

            // if(!$('#alistamiento-id_sistema_operaciones').val()){
                // data['success'] = 0;
                // data['msg'] = '<label>Digite el id sistema gestor para la revisión</label>';
                // lanzaRespuesta(titulo_msj, data);
				// $btn.button('reset');
                // return false;
            // }


            // if(!$('#id_empleado_responsable').val()){
                // data['success'] = 0;
                // data['msg'] = '<label>Elija el empleado responsable</label>';
                // lanzaRespuesta(titulo_msj, data);
                // $btn.button('reset');
                // return false;
            // }

            if($("#lista_novedades tbody tr").length == 0){
                data['success'] = 0;
                data['msg'] = '<label>se debe agregar por lo menos una novedad</label>';
                lanzaRespuesta(titulo_msj, data);
                $btn.button('reset');
                return false;
            }	

			// Vaciar campos digitados
            $("#lista_novedades tbody td").each(function(e){
                var name = $(this).attr('name');
				if(name == 'Cnovedad'){
					name = 'novedad';
				}
				if(name == 'instruccion'){
					name = 'instruccion_recibida';
				}

                $("#alistamiento-"+name).val('');
                $("#alistamiento-id_pregunta").val('');
            });

			// Capturar información a guardar
            $("#lista_novedades tbody td").each(function(e){
                var name = $(this).attr('name');
				if(name){
					if(name == 'id_pregunta'){
						$("#"+name).val($("#"+name).val()+'||'+$(this).html());
					}else{
						if(name == 'Cnovedad'){
							name = 'novedad';
						}
						if(name == 'instruccion'){
							name = 'instruccion_recibida';
						}
						lista = $("#alistamiento-"+name).val()+'||'+$(this).html();
						$("#alistamiento-"+name).val(lista);
					}
				}
            });

            $("#loading").removeClass("hide");
            $("#form-revision").submit();
		});
    });
	
	function recargarPagina(){
		if($('#id_inspeccion_activo').val()){
			window.location.href = '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fupdateinspeccion&id='.$array_data_inspeccion["id_inspeccion_activo"]?>';
		}else{
			window.location.href = window.location.href;
		}
	}

    function crearNovedad(id_pregunta){
        //validar que novedad no exista
		var valido = 1;
        $("table#lista_novedades tbody td").each(function (index) {
			if($(this).attr('name') == 'novedad' && $('#Cnovedad').val() == $(this).html()){
				valido = 0;
			}
        });

		data = [];
		if (valido == 0){
			data['success'] = 0;
			data['msg'] = '<label>La novedad que desea agregar ya existe</label>';
			lanzaRespuesta(titulo_msj, data);
			return false;
		}

        $('#'+contador_filas).prop('checked', false);
        var fila = '<tr id = "'+(contador_filas)+'">';
		fila+= '<td name = "id_pregunta" class="hide" id ="'+(contador_filas)+'">'+(contador_filas)+'</td>';
		fila+= '<td name = "Cnovedad" id ="'+(contador_filas)+'">'+$('#Cnovedad').val()+'</td>';
		fila+= '<td name = "instruccion">'+$('#instruccion').val()+'</td>';
        fila+= '<td><input type="file" name ="file-'+(contador_filas)+'-1"><input type="file" name ="file-'+(contador_filas)+'-2"><input type="file" name ="file-'+(contador_filas)+'-3"></td>';
        fila+= '<th name="acciones" class="text-center"><span id = "'+(contador_filas)+'" class="glyphicon glyphicon-pencil text-primary" aria-hidden="true" onclick="editar(this.id)"></span>  <span id = "'+(contador_filas)+'" class="glyphicon glyphicon-remove text-primary" aria-hidden="true" onclick="quitar_novedad(this.id)"></span></th></tr>';

        $('#lista_novedades tbody').append(fila); 
        $('#idpregunta').val('');

		
		// borrar todas las opciones del menú desplegable
		// $('#editable-select').editableSelect('clear');

		// Eliminar una opción específica
		// $('#editable-select').editableSelect('remove', index);
		
		// Quitar opcion filtrada para volver a realizar una busqueda
		$('#Cnovedad').val('').editableSelect('filter');
		
        $('#instruccion').val('');
        contador_filas++;
    }

    function editar(id_fila){
        $("#lista_novedades tbody #"+id_fila+" td").each(function(e){
            $("#"+$(this).attr('name')).val($(this).text());
        });
        eliminar(id_fila);
    } 

    function quitar_novedad(id_fila){
        id_borrar = id_fila;
        lanzaConfirmacion('<label>Eliminacion novedades</label>','<label>Realmente desea eliminar esta novedad</label>', 'eliminar('+id_fila+')');
    }

    function eliminar(id_borrar){
        $("#lista_novedades tbody #"+id_borrar).remove();
        $('#myModal').modal('hide');
        $('#'+id_borrar).prop('checked', true);
    }

    function variablesControl(id_activo){
		// Consultar información variable control para realizar validaciones
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'id_activo': id_activo},
			success: function (resp) {			
				if(resp){
					$.each(resp[id_activo], function (i,v) {
						if(v.num_variable == 1){
							id_variable_capturada = i;
							titulo_variable = v.nombre_variable;
							valor_minimo = v.ValorMin;
							valor_maximo = v.ValorMax;
							valor_variable = v.valor_var;
							fecha_inferior = v.fecha_inferior.split(' ')[0].split('-');
							iedKms = v.iedKms
						}
					});

					$('#alistamiento-id_variable_control').val(id_variable_capturada);
					$('label[for=alistamiento-valor_variable]').html(titulo_variable);

					var aFecha1 = fecha_inferior;
					var aFecha2 = $('#alistamiento-fecha_reporte').val().split('-');
					var fFecha1 = Date.UTC(aFecha1[0],aFecha1[1]-1,aFecha1[2]);
					var fFecha2 = Date.UTC(aFecha2[0],aFecha2[1]-1,aFecha2[2]);
					var dif = fFecha2 - fFecha1;
					var dias = Math.floor(dif / (1000 * 60 * 60 * 24));
					// console.log(dias);
					valor_maximo = parseFloat(valor_variable)+((dias*parseFloat(iedKms))+parseFloat(iedKms));

					$('#alistamiento-valor_variable').val(valor_maximo);

					//Validar que el ied no sea mayor al maximo definido en el formulario de activo
					var data = [];
					if(valor_maximo == -1){
						$('#alistamiento-valor_variable').val(0);
						data['success'] = 0;
						data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo. Revise los incrementos</label>';
						lanzaRespuesta(titulo_msj, data);
					}
					
					$('#alistamiento-combustible').val(0);
					$('#kmsAct').html('Último registro: '+valor_variable);
					$('#alistamiento-novedad').val('');
				}
			}
		});
	}

    function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#errormasivo').addClass('hide');

		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información de las novedades.</label>');
            $('#errormasivo').removeClass('hide');
			$btn.button('reset');
			event.preventDefault();
		}
	}
</script>