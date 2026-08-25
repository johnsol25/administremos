<?php
	header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
	header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

    /* @var $this yii\web\View */

    use yii\helpers\Html;
    use yii\bootstrap\Modal;
    use yii\widgets\ActiveForm;
    use kartik\select2\Select2;
    use kartik\sortable\Sortable; //https://www.yiiframework.com/extension/yii2-sortable#demo  http://oss.infoscience.co.jp/jquery/UI/API/1.7.2/Sortable.html
    use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
    use yii\widgets\MaskedInput;
	use yii\helpers\Url;

    if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
        Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista form-humano");
        Yii::$app->response->redirect(Url::to(['site/logout'], true));
    }

    $array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
    $array_modulos = Yii::$app->user->identity->menu;
    unset($array_modulos[$id_modulo]);
    $this->title = $modulo;

    use app\controllers\FuncionesController; 
    $objetos = new FuncionesController();

	// echo "<pre>offset ";print_r($offset);
	// echo "<pre>limit ";print_r($limit); die;
	// echo "<pre>";print_r($configuracion); die;
	// echo "<pre>actualizacion_bitacora ";print_r($actualizacion_bitacora); die;
    $array_ejes = [];
    $fig_eje = 'glyphicon glyphicon-minus';
    $error_configuracion = null;

    $celdasxfila = 5;
    $eje_simple =  ['2'=>0,'4'=>1];
    $eje_dual = ['1'=>0,'2'=>1,'4'=>2,'5'=>3];

	$agrupador = null;

    if(isset($configuracion['ejes'])){
        foreach ($configuracion['ejes'] as $key => $data_eje) {
            // echo "EJE: ".$data_eje['text']." = ".$data_eje['tipo_pacha']."<br>";

			// echo "<pre>";print_r($data_eje['agrupador']);

            $eje = [];
            $data_llantas = [];
            if(isset($data_eje['children']) && is_array($data_eje['children'])){
                $data_llantas = $data_eje['children'];
            }

            for ($i=1, $i<>3; $i<=$celdasxfila; $i++) {
                if($i==3){ //Posicion EJE
                    $eje[$i] = $data_eje; 
					unset($eje[3]['children']); //Posición eje
                }else{
                    if($data_eje['tipo_pacha'] == 1){// Eje simple
                        if(isset($eje_simple[$i])){
                            $eje[$i] = isset($data_llantas[$eje_simple[$i]])?$data_llantas[$eje_simple[$i]]:null;
                        }else{
                            $eje[$i] = null;
                        }
                    }else{
                        if(isset($eje_dual[$i])){
                            $eje[$i] = isset($data_llantas[$eje_dual[$i]])?$data_llantas[$eje_dual[$i]]:null;
                        }else{
                            $eje[$i] = null;
                        }
                    }
                }
            }

			if($agrupador && $agrupador != $data_eje['agrupador']){
				$array_ejes[] = 'id_agrupador-'.$data_eje['agrupador'];
			}
			$agrupador = $data_eje['agrupador'];

			$array_ejes[] = $eje;   
        }
    }else{
        $error_configuracion = 'No se han creado ejes al activo';
    }

    $icono_llanta = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['llanta'];
	// echo "<pre>";print_r($ordenes_vehiculo_consultado);die;
	// echo "<pre>";print_r($array_ejes);die;
	// echo "<pre>";print_r($permisos);die;
	// echo "<pre>";print_r($lista_bodegas);die;
	// echo "<pre>";print_r($lista_activos_bodegas);die;
	// echo "<pre>";print_r($variables_vehiculos_empresa);die;
	// echo "<pre>";print_r($informacion_hijos);die;
	// echo "<pre>";print_r($vehiculos_empresa);die;
	// echo "<pre>";print_r($id_estructura_vehiculo_consultado);die;
	// echo "<pre>";print_r($array_data_activos_bodegas);die;
	// echo "<pre>";print_r($configuracion['hijos']);
	// die('----------------------------------');
	$array_activos_posiciones = [];
	$proceso = 'cierre';
	$cantidad_activos_mostrados_inicialmente = 300;
	$limite_registros_histotial_mostrar = 15;
?>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	#arbolGeneral{
		overflow: auto;
		max-height: 670px !important;
	}

	.modal-backdrop {
		visibility: hidden !important;
	}
	.modal.in {
		background-color: rgba(0,0,0,0.5);
	}

    .eje{
        font-size: 400% !important; 
        background: inherit;
    }

    ul:empty::after {
        content: attr(placeholder);
        font-size: 0.6em;
        text-align: center;
        margin-left: -40px;
        margin-top: 10px;
		width: 10%;
    }

	.classcargabodega {
		position: absolute;
		top: 35%;
		left: 50%;
		transform: translate(-50%, -50%);
		z-index: 10;
		border-radius: 50%;
		padding: 0px;
		width: 3%;
		background-color: #FFFFFF;
		opacity: 0.9;
	}

    .posicion_componente {
        display:flex;
        justify-content: center;
        border: 1px solid gray;
        list-style-type: none;
        padding: 5px;
        min-height: 60px;
        max-height: 140px;
        overflow: auto;
    }

    .posicion_componente li{
        background-color: #C6C7C9;
        border: 1px solid #808080; 
        height: 61px;
        font-size: 220%;
        margin-top: -2px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        padding: 5px;
        float: left; 
        list-style: none;
        margin-right: 0.4rem;
        font-weight: 700;
    }

    .posicion_componente li:hover{
        color: #337AB7;
    }

    .label-componente{
        display: block;
        position: relative;
        top: -3px;
        width: 50px !important;
        color: #2E2E2E;
        font-size: 0.6em;
        width: 40px;
    }

    .posicion {
        border: 1px dashed gray;
        height: 60px;
        width: 50px;
        list-style-type: none;
        display:flex;
        justify-content: center;
    }

    .posicion li{
        background-color: #C6C7C9;
        border: 1px solid #808080; 
        height: 61px;
        font-size: 220%;
        margin-top: -2px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        padding: 5px;
        float: left; 
        list-style: none;
        margin-right: 4rem;
    }

    .posicion li:hover{
        color: #337AB7;
    }

    .label-posicion{
        font-size: 0.6em;
        top: -16px;
        position: relative;
        width: 60px;
    }

    .bodega {
        border: 1px solid gray;
        list-style-type: none;
        padding: 5px;
        min-height: 60px;
        max-height: 200px;
        overflow: auto;
    }

    .bodega li {
        border: 1px solid #808080;
        color: #2E2E2E;
        max-height: 60px;
        margin-top: 2px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        font-size: 250%;
        padding: 5px;
		top: -4px;
    }

    .llanta:hover {
        color: #337AB7;
        cursor: pointer;
        border: 1px groove #CE0C22;
        background-color:#FDF101;
        outline:none;
        transition: all 0.35s ease-in-out;
        -webkit-transition: all 0.35s ease-in-out;
        -moz-transition: all 0.35s ease-in-out;
    }

    .icono_llanta{
        width: 30px;
        height: 30px;
        top: -4px;
        position: relative;
    }

    .label-llanta{
        display: block;
        position: relative;
        top: -3px;
        width: 50px;
        color: #2E2E2E;
        font-size: 0.75em;
        font-weight: 700;
    }

    .bodega_activo{
        border: 1px dashed gray;
        list-style-type: none;
        display: table;
        padding: 5px;
        min-height: 150px;    
        min-width: 350px;
    }

	#div_bodegas .activopeligroso{
		position: absolute;
		top: 5px;
		left: 5px;
		font-size: 20px !important;
		color: #840002;
		background-color: white;
		width: 15px;
	}

    .caja_busqueda {
        border-left: 1px solid gray;
        border-right: 1px solid gray;
        border-top: 1px solid gray;
    }

    .titulo_bodega{
        height: 31px;
        border-left: 1px solid gray;
        border-top: 1px solid gray;
        background-color: #F7F5FA;
    }

    .label_cant_activos{
        top: -10px;
        background-color: #F7F5FA;
        color: #000;
        text-align: right;
        border-left: 1px solid gray;
        border-right: 1px solid gray;
        border-bottom: 1px solid gray;
        font-style: oblique;
        font-size: 0.9em;
    }

    .entransito{
        background-color: #000;
        border-radius: 4px;
        background-image: linear-gradient(#fff, #ccc);
    }

    #titulo_formato_documentos, #titulo_cambio_posicion{
        background-color: #FCF8E3;
        border: 1px solid #FAEBCC;
        color: #3c763d;
        padding: 5px 10px;
        border-radius: 4px;
    }

    #modal_bodegas .modal-body,  #ubicacion_activo .modal-body {
        /*chrome*/
        max-height: calc(100vh - 200px);
        /*firefox*/
        height:calc(100vh - 200px);
        height:-moz-calc(100vh - 200px);
        height:-webkit-calc(100vh - 200px);
        overflow-y: auto;
    }

    #msg_modal_bodega{
        float: left;
        color: #a94442;
        background-color: #f2dede;
        padding: 5px;
        margin-bottom: 20px;
        border: 1px solid #ebccd1;
        border-radius: 4px;
        position: absolute;
        display: block;
    }

    #formato_transacciones .modal-footer{
        min-height: calc(100vh - 50px);
        max-height: calc(100vh - 50px);
        overflow-y: auto;
    }

	/*Clases para tabla ots activos*/
	#Tdata {
		font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		width: 100%;
		border-collapse: collapse;
	}

	#Tdata thead {
		display: table;
		width: 100%;
		table-layout: fixed;
	}

	#Tdata tbody {
		display: block;
		max-height: 150px;
		overflow-y: auto;
		width: 100%;
	}

	#Tdata tbody tr {
		display: table;
		width: 100%;
		table-layout: fixed;
	}

	#Tdata th:nth-child(1),
	#Tdata td:nth-child(1) {
		width: 10%; /* Primera columna */
		text-align: center;
		vertical-align: middle;
	}

	#Tdata th:nth-child(2),
	#Tdata td:nth-child(2) {
		width: 5%; /* Segunda columna */
		text-align: center;
		vertical-align: middle;
	}

	#Tdata th:nth-child(3),
	#Tdata td:nth-child(3),
	#Tdata th:nth-child(4),
	#Tdata td:nth-child(4)
	{
		width: auto;
		text-align: left;
		vertical-align: middle;
	}

	#Tdata th:nth-child(5),
	#Tdata td:nth-child(5) {
		width: 3%;
		text-align: center;
		vertical-align: middle;
	}

	/* Alineación del radio button y el texto */
	.Clasetareas {
		display: flex;
		align-items: center; /* Alinea verticalmente */
		gap: 8px; /* Espaciado entre el radio y el texto */
	}

    /*Clases para activos seleccionados*/
    ul.nav a { cursor: pointer; }
    li.active { 
        color:#fff;
        font-weight:bolder;
        background: #4CB748 !important; 
    }

	#formato .modal-dialog, 
	#formato_transacciones .modal-dialog, 
	#cambioPosicion .modal-dialog , 
	#historial_movimientos_activos .modal-dialog, 
	#historial_novedades_activos .modal-dialog
	{
		width: auto;
		max-width: 90%;
	}

	#cambioPosicion #InformacionTarea,
	#cambioPosicion .tab-content,
	#cambioPosicion .nav-tabs 
	{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
	}

	.nav-tabs > li > a {
		margin-right: 2px !important;
		line-height: 1.42857143 !important;
		border: 1px solid #ddd !important;
		border-radius: 4px 4px 0 0 !important;
	}

	.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
		color: #000 !important;
		cursor: default;
		background-color: #5BC0DE !important;
		border: 1px solid #ddd !important;;
		border-bottom-color: transparent;
	}

	#tableinformacionhistoricaactivo{
		overflow-y: auto;
		height: 400px;
	}

	select2-selection select2-selection--single, .select2-container--krajee{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.3em) !important;
	}

    .resaltado {
        background-color: yellow;
        font-weight: bold;
    }

    .actual {
        background-color: gold !important;
    }

	#menuCapa{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.1em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}

	.dropdown-menu .divider {
		height: 1px;
		margin: 3px 0;
		overflow: hidden;
	}

	/* Estilos para dropdown-submenu */
	.dropdown-submenu {
		position: relative;
	}

	.dropdown-submenu > .dropdown-menu {
		top: 0;
		left: 100%;
		margin-top: -6px;
		margin-left: -1px;
		border-radius: 0 6px 6px 6px;
		display: none;
		position: absolute;
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}

	.dropdown-submenu:hover > .dropdown-menu {
		display: block;
	}

	.dropdown-submenu > a:after {
		content: "▶";
		float: right;
		margin-top: 5px;
		margin-right: -10px;
		font-size: 12px;
	}
</style>
<div class = "container" id="container_panel">
    <?php $form = ActiveForm::begin(); ?> 
        <div class="container">
            <?= $objetos->MenuPrincipal($array_menu);?>
        </div>

        <div class="wrapper">
            <div class="col-md-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>

                    <div id = "FTransacciones" class="panel-body">
						<?php if(isset(Yii::$app->params['consumo_api_bitacora']) && !empty(Yii::$app->params['consumo_api_bitacora'])){?>
							<div class="col-md-12 col-xs-12">
								<?php 
									if($actualizacion_bitacora['success'] == '0'){
										?><div class="alert alert-danger" role="alert"><h5><label>Error al realizar la actualización desde la bitácora.</label> <em><?=$actualizacion_bitacora['msg']?></em></h5></div><?
									}else{
										?>
											<div class="alert alert-success" role="alert">
												<label>
													<h5><?=$actualizacion_bitacora['msg']?>
													<br/><small><u>La posición de los activos en las bodegas esta dada por la bitácora</u></small>
													</h5>
												</label>
											</div>
											<div style="position: relative; float: right; top: -45px; right: 11px;font-weight: bold;">
												<label><small><span id="tiempo_actualizacion">180</span> segundos para actualizar</small></label>
											</div>
										<?php
									}
								?>
							</div>
						<?php }?>

                        <!-- LISTA ACTIVOS -->
                        <div class="col-md-12 col-xs-12">
                            <div class="col-md-3 col-xs-12"><label><b>Lista activos/vehículos</b></label></div>
                            <div class="col-md-5 col-xs-12">
                                <?php
                                    $array = [];
                                    foreach ($vehiculos_empresa as $key => $value) {
                                        foreach ($value as $key1 => $value1) {
                                            if($key1 <> 'nombre'){
												$array[$value['nombre']] = $value1;
												if($value1[$vehiculo_consultado]){
													$activo_elegido = $value1[$vehiculo_consultado];
												}
											}
                                        }
                                    }

                                    echo Select2::widget([
                                        'value' => $vehiculo_consultado,
                                        'id' => 'lista_vehiculos',
                                        'name' => 'lista_vehiculos',
                                        'data' => $array,
                                        'language' => 'es',
										'size' => Select2::SMALL,
                                        'options' => [
                                            'placeholder' => 'Seleccione activo ...',
                                        ],
                                        'pluginOptions' => ['allowClear' => true],
                                        'pluginEvents' => [
                                            "select2:select" => "function() {
												$('#loading').removeClass('hide');
												$('#w0').submit();
                                            }",
                                            "select2:unselect" => "function() {
												$('#loading').removeClass('hide');
												$('#w0').submit();
                                            }" 
                                        ]
                                    ]);
                                ?>
                            </div>

                            <div class="col-md-4 col-xs-12 text-center">
                                <button id="filtro" type="button" class="btn btn-xs btn-primary">
                                    <span class="glyphicon glyphicon-list-alt"></span>&nbsp;Seleccionar Bodegas
                                </button>
                            </div>
                        </div>

                        <div class="col-md-12 col-xs-12 text-center"><hr></div>

                        <!--CONVENCIONES-->
						<?php if($lista_activos_bodegas){?>
							<div class="col-md-12 col-xs-12">
								<div class="col-md-12 col-xs-12 text-center">
									<div class="col-md-6 col-xs-12" style="font-size: 0.8em;"></div>
									<div class="col-md-1 col-xs-12" style="font-size: 0.8em; background: #840002; border:1px solid #840002;">
										<span style="color: #FFFFFF" class="<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['inactividad_activo']?>"></span> <label style="color: #FFFFFF">INACTIVOS</label>
									</div>

									<div class="col-md-1 col-xs-12" style="font-size: 0.8em; border:1px solid #000;">
										<img style="position: relative; top: -1px; width: 11px;height: 11px;" src="<?=Yii::$app->request->BaseUrl.'/uploads/partes/iconos/sin-icono.png'?>"> <label>SIN ICONO</label>
									</div>

									<?php
										$convenciones_estados = "";
										foreach($array_estadocontrolactivos AS $dataestadocontrolactivos){
											$convenciones_estados.= "
												<div class = 'col-md-12 col-xs-12' style='width:600px; !important'>
													<div class = 'col-md-1 col-xs-12' style='width:30px; height: 20px; border: 1px solid #000; background-color:".$dataestadocontrolactivos['color'].";'></div>
													<div class = 'col-md-11 col-xs-12' style = 'text-align: justify'><label><small>".substr($dataestadocontrolactivos['nombre'],0,40).".</small></label></div>
												</div>";
											$convenciones_estados.= "<div class = 'clearfix'></div>";
										}
									?>

									<div class="col-md-2 col-xs-12" style="font-size: 0.8em;border:1px solid #000;" data-toggle="popover" data-placement="bottom" data-trigger="hover" data-html="true">
										<span class="glyphicon glyphicon-alert"></span> <label>Activo Peligroso</label>
									</div>

									<div class="col-md-2 col-xs-12" style="font-size: 0.8em;border:1px solid #000;" data-toggle="popover" data-placement="bottom" data-trigger="hover" data-content="<?=$convenciones_estados?>" data-html="true">
										<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span> <label>Ver Estados Bodega</label>
									</div>
								</div>
							</div>
						<?php } ?>

                        <div class="col-md-12 col-xs-12 clearfix"></div>

						<?php 
						$cols_bodegas=12;
						if($vehiculo_consultado){
							$cols_bodegas=7;
							?>
								<!-- SE PINTA VEHICULO -->
								<div class="col-md-5 col-xs-12 text-center">
									<!-- PINTAR ESTRUCTURA VEHICULO -->
									<div class="row text-center">
										<?php
											foreach ($lista_activos_bodegas as $key => $value) {
												// Se obtiene la bodega activo 
												if(isset($value['vehiculo'])){
													$id_bodega = $value['id'];
													$id_bodega_piso = $value['id'].'P';// Id para la bodega piso que sera bodega de apoyo
												}
											}

											if(isset($configuracion['hijos'])){
												?>
													<!-- TITULO BODEGA VEHICULO -->
													<div class="col-md-12 col-xs-12 text-center titulo_bodega" style = "border-right: 1px solid gray;">
														<h4 class="text-center" style="position: relative; top: -6px;display: inline-block; max-width: 100%; overflow: hidden;  white-space: nowrap;"><span class="glyphicon glyphicon-stop"></span> <label><?=$activo_elegido?></label></h4>       
													</div>
												
													<!-- SE CREA BODEGA PARA OTROS COMPONENTES -->
													<div class="col-md-12 col-xs-12 text-center" style="border: 1px solid gray;">
														<center>
															<label id="labelComponentes" class="text-center" style="top: 5px; position: relative;">OTROS COMPONENTES</label>
															<?php
																$info_pos = '';
																$componente = '';$componente_descartados = '';
																foreach ($configuracion['hijos'] as $key => $value) {
																	// echo "<pre>";print_r($value);// die;
																	// echo "->";$array_componentes[$value['id']];
																	if(isset($value['icono']))
																		$icono_parte = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.$value['icono'];
																	else
																		$icono_parte = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/sin-icono.png';

																	$color_estado_operatividad =  $array_estadocontrolactivos[$value['id_estado_control_activos']]['color'];
																	$img_estado_operatividad = "";
																	if($color_estado_operatividad){
																		$img_estado_operatividad = '<div id = "marcadorestadocontrolactivo" style="background-color: '.$color_estado_operatividad.'"></div>';
																	}

																	$info_pos = "<b>Posición:</b> ".$value['text'];
																	// Si hay activo cargado
																	if($value['codigo'] && $value['rotacion'] == 1){
																		$style = '';$style_label = '';

																		if($color_estado_operatividad){
																			$style = "style = 'background: $color_estado_operatividad;'";
																		}

																		if($value['activate'] == 0){
																			$style = "style = 'background: #840002; color: #FFFFFF;'";
																			$style_label = "style = 'color: #FFFFFF;'";
																		}
																		$componente.= "<li id='".$value['id_activo']."' name='".$value['codigo']."' class='glyphicon llanta' placeholder='".$value['codigo']."' data-nombre ='".$value['text']."' title='información activo' data-toggle='popover' data-placement='top' data-trigger='hover' data-content='<b>NOMBRE</b> ".$value['text']."<br/><b>ROTACIÓN:</b> SI' data-html='true' $style>
																			<img class='icono_llanta' src='".$icono_parte."'>
																			<span class='label-componente' $style_label>".$value['codigo']."</span>
																		</li>";
																	}else{
																		$style = "style = 'background: #ffffff; color: #000;'";
																		$style_label = "style = 'color: #000;'";
																		$componente_descartados.= "
																		<div class='glyphicon' title='información activo' data-toggle='popover' data-placement='top' data-trigger='hover' data-content='<b>NOMBRE:</b> ".$value['text']."<br/><b>ROTACIÓN:</b> NO' data-html='true' $style>
																			$img_estado_operatividad
																			<img class='icono_llanta' src='".$icono_parte."'>
																			<span class='label-componente' $style_label>".$value['codigo']."</span>
																		</div>";
																	}
																}
															?>
															<ul id="<?=$id_bodega?>" data-id="<?=$id_bodega?>" name="OTROS COMPONENTES" class="connectedSortable posicion_componente" data-zona = "posicion_componente"><?=$componente?></ul><?=$componente_descartados?>
														</center>
													</div>
												<?php
											}

											if($error_configuracion){
												if($vehiculo_consultado){
													$icono_parte = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/sin-icono.png';
													if(isset($icono))
														$icono_parte = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.$configuracion['icono'];

													$style = '';$style_label = '';
													if($configuracion['activate'] == 0){
														$style = "style = 'background: #840002; color: #FFFFFF;'";
														$style_label = "style = 'color: #FFFFFF;'";
													}
													
													$data_id = $configuracion['data_bodega_padre']['id_bodega'];
													$data_vehi = null;
													$data_zona = 'posicion_componente';
													$name = 'OTROS COMPONENTES';
													if($configuracion['padre_eje']){
														$data_id = $configuracion['padre_eje']['id_bodega'];
														$data_vehi = 'data-vehi = "'.$configuracion['data_bodega_padre']['id_bodega'].'"';
														$data_zona = 'posicion';
														$name = 'POSICIÓN';
													}

													?>
														<ul id="<?=$configuracion['data_bodega_padre']['id_bodega']?>" data-id="<?=$data_id?>" <?=$data_vehi?> name="<?=$name?>" class="connectedSortable posicion_componente" data-zona = "<?=$data_zona?>">
															<li id='<?=$configuracion['id_activo']?>' name='<?=$configuracion['codigo']?>' class='glyphicon llanta' placeholder='<?=$configuracion['codigo']?>' data-nombre ='<?=$configuracion['text']?>' title='información activo' data-toggle='popover' data-placement='top' data-trigger='hover' data-content='<b>NOMBRE</b> <?=$configuracion['text']?><br/><b>ROTACIÓN:</b> SI' data-html='true' <?=$style?>  onclick ='seleccionarActivo(this)' onmousedown = 'mostrarMenuSecundario(this)'>
																<img class='icono_llanta' src='<?=$icono_parte?>'><span class='label-componente' $style_label><?=$configuracion['codigo']?></span>
															</li>
														</ul>

														<div class="col-md-12 col-xs-12" style='min-height: 125px; background-color: #C6C7C9;color: #ffffff'>
															<span class="text-center" style= "background-color: #C6C7C9">
																<label>
																	<h2><b>Configuración Vehículo.</b></h2>
																	<h4><em><?=$error_configuracion?></em></h4>
																	<p>
																		<h6 class = "">
																			<br/>Para realizar esta configuración vaya a 
																			<br/><em><u><b>Control de activos - Bodegas activos - Crear bodega</b></u></em>
																		</h6>
																	</p>
																</label>
															</span>
														</div>
													<?php                   
												}else{
													?>
														<div class="col-md-12 col-xs-12 label-warning" style='min-height: 125px'>
															<h3 class="text-center"><span class="label label-warning" style="color:#000;">Para cargar configuración <br><em>Seleccione un activo de la lista</em></span></h3>
														</div>
													<?php
												}
											}else{
												// Obtener llantas del arreglo
												$array_llantas = [];
												foreach ($lista_activos_bodegas as $key => $value) {
													if($value['id'] == $id_bodega){ 
														$array_llantas = $value['llantas'];
													}
												}

												// Obtener id de la bodega de cada eje
												$array_bodega_eje = [];$cont=0;
												foreach ($array_ejes as $key => $value) {
													if(is_array($value)){
														foreach ($value as $id_eje => $eje) {
														   if($eje['es_eje']==1)
																$array_bodega_eje[$cont] = $eje['id_bodega'];
														}
														$cont++;
													}
												}

												?>
												<div class="col-md-12 col-xs-12">
													<div class="col-md-12 col-xs-12 text-center" style="border-left: 1px solid; border-right: 1px solid; border-color: gray;">
														<label id="labelComponentes" class="text-center" style="top: 5px; position: relative;">CONFIGURACIÓN EJES</label>
														<div class="col-md-12 col-xs-12 clearfix"></div>
														<div class="col-md-12 col-xs-12 clearfix"></div>

														<table width="100%" border="0">
															<?php
																$pos = 1;$nro_eje = 0;
																foreach($array_ejes as $key => $value) {
																	if(is_array($value)){
																	// echo '<br/>nro_eje = '.$nro_eje;	
																	// echo "<pre>";print_r($value);

																		$id_eje = $array_bodega_eje[$nro_eje];
																		// Obtener llantas asignadas a las posiciones
																		foreach ($configuracion['ejes'][$nro_eje]['activos_hijos'][0]['llantas'] as $id_llanta => $llanta) {
																			$array_activos_posiciones[$nro_eje][$id_llanta] = $llanta;
																			// echo "<pre>->";print_r($llanta['codigo'].' - '.$llanta['activate']);
																		}

																		?><tr><td colspan = "6"></td></tr><?php

																		?><tr><?php
																		$pos_in_eje = 1;
																		foreach ($value as $key1 => $value1) {
																			// echo "<pre>value1 = ";print_r($value1);
																			?>
																			   <td width="20%" align="center">
																					<?php
																						if($value1['es_eje']==0){
																							// Si hay activo para la posicion
																							$llanta = '';
																							if(isset($value1['id'])){
																								// $llanta = "<li id='$value1[id_activo]' name='$value1[text]' class='glyphicon llanta'><img class='icono_llanta' src='$icono_llanta'><span class='label-llanta'>$value1[text]</span></li>";
																							}

																							if($value[3]['tipo_pacha'] == 2 || ($value[3]['tipo_pacha'] == 1 && ($key1 == 2 || $key1 == 4))){
																								?>
																									<ul id="<?=$pos?>" data-id="<?=$id_eje?>" data-vehi="<?=$id_bodega?>" data-eje= "<?=$nro_eje.'-'.$pos_in_eje?>" name="POSICIÓN <?=$pos?>" class="connectedSortable posicion" data-zona = 'posicion' placeholder="" title="información posición" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<b>NOMBRE</b> POSICION <?=$pos?><br/><b>ROTACIÓN:</b> SI" data-html="true"></ul>
																								<?php
																								$pos++;
																								$pos_in_eje++;
																							}
																						}else{
																							?>
																								<span class="glyphicon glyphicon-minus eje" title="información posición" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<b>NOMBRE</b> <?=$value1['text']?>" data-html="true"></span>
																							<?php
																						}
																					?>
																				</td>
																			<?php
																		}
																		?></tr><?php
																		$nro_eje++;	
																	}else{
																		// agrupador
																		?><tr><td colspan = "6"><br/><br/><br/></td></tr><?php
																	}
																}
															?>
														</table>

														<h6 style = "text-align: justify">
															<label class="text-danger" style = "text-align: justify">
																<li>Para seleccionar el activo debe hacer doble click sobre él.</li>
																<li>Dar click derecho para ver opciones.</li>
															</label>
														</h6>
													</div>
												</div>

												<!-- SE CREA BODEGA PISO -->
												<div class="col-md-12 col-xs-12 text-center">
													<center>
													<?php
													if($lista_activos_bodegas){
														foreach ($lista_activos_bodegas as $key => $value) {
															if(isset($value['piso'])){
																?>
																<ul id="<?=$value['id']?>" data-id="<?=$id_bodega?>" name="PISO" class="connectedSortable bodega entransito" data-zona = 'posicion'>
																	<?php
																	// echo"<pre>";print_r($value);die;
																	$cantidad = 0;
																	foreach ($value['llantas'] as $id_llanta => $nom_llanta) {
																		$color_estado_operatividad =  $array_estadocontrolactivos[$nom_llanta['id_estado_control_activos']]['color'];

																		if(isset($nom_llanta['icono']))
																			$icono_items_bodega = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.$nom_llanta['icono'];
																		else
																			$icono_items_bodega = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/sin-icono.png';

																		if($color_estado_operatividad){
																			$style = "style = 'background: $color_estado_operatividad;'";
																		}
																		?>
																			<li id="<?=$id_llanta?>" name="<?=$nom_llanta['codigo']?>" class="glyphicon llanta" <?=$style?>>
																				<img class="icono_llanta" src="<?=$icono_items_bodega?>">
																				<span class='label-llanta'><?=$nom_llanta['codigo']?></span>
																			</li>
																		<?php
																		$cantidad++;
																	}
																	?>
																</ul>
																<?php
															}
														}
													}
													?>
														<label id="bodAux" class="text-center" style="top: -13px; position: relative;">EN TRÁNSITO</label>
													</center>
												</div>
												<?php
											}
										?>

										<!-- LISTA BODEGAS SELECCIONADAS -->
										<?php if(isset($configuracion['hijos'])){?>
										<div class="col-md-12 col-xs-12 thumbnail">
											<h4><span class="label label-default" style="display: block;position: relative;top: -13px;"><label>movimiento de activos</label></span></h4>
											<h6><label class="text-danger">debe seleccionar activo(s) y una bodega de la lista.</label></h6>
											<div class="col-md-12 col-xs-12">
												<?php
													$array_bodegas = [];
													if($lista_activos_bodegas){
														foreach ($lista_activos_bodegas as $key => $value) {
															if(!isset($value['vehiculo'])){
																$array_bodegas[$value['id']] = $value['text'];
															}
														}
													}

													echo Select2::widget([
														'id' => 'bodegas',
														'name' => 'bodegas',
														'data' => $array_bodegas,
														'language' => 'es',
														'size' => Select2::SMALL,
														'options' => [
															'placeholder' => 'Seleccione Bodega...',
															'data-id' => 'bodegas',
														],
														'pluginOptions' => ['allowClear' => true],
														'pluginEvents' => [
														   "select2:select" => "function() {

															}",
														   "select2:unselect" => "function() {
														   
															}" 
														]
													]);
												?>
												<br>
											</div>
											
											<div class="col-md-12 col-xs-12 text-right">
												<button id="mover" type="button" class="btn btn-primary">mover</button>
											</div>
										</div>
									<?php } ?>
									</div>
								</div>
							<?php
						}
						?>

                        <!-- SE PINTAN BODEGAS CON SU RESPECTIVO INVENTARIO -->
                        <div id="div_bodegas" class="col-md-<?=$cols_bodegas?> col-xs-12">
                            <?php							
								// Descartar la bodega que representa el vehiculo/activo elegido
								$lista_activos_bodegas_aux = [];
								foreach ($lista_activos_bodegas as $key => $value) {
									if(!isset($value['vehiculo']) && !isset($value['piso'])){
										$lista_activos_bodegas_aux[] = $value;
										// echo "<pre>";print_r($value);die;
									}
								}
								$lista_activos_bodegas = $lista_activos_bodegas_aux;

								$array_activos_mostrados = [];
								$array_activos_bodegasxbodega = [];
								$array_data_activos_bodegas = [];
								$lista_bodegas_seleccionadas = [];
								if($lista_activos_bodegas){
									foreach ($lista_activos_bodegas as $key => $value) {
										if(!isset($value['vehiculo'])){
											?>
											<center style = "right: -16px !important; display: block; position: relative;">
												<div class="row col-xs-12">
													<div class="col-md-7 col-xs-12 text-left titulo_bodega">
														<h4 class="text-left" style="position: relative; top: -6px; width: 800px;"><span class="<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega']?>"></span> <label><?=$value['text']?></label> </h4>
													</div>
													<div class="col-md-5 col-xs-12 input-group input-group-sm caja_busqueda">
														<span class="input-group-addon"><span class="glyphicon glyphicon-search"></span></span>
														<input type="text" id="myInput<?=$value['id']?>" onkeyup="filtrarInBodega(<?=$value['id']?>)" placeholder="Digite nombre" class="form-control">
													</div>
												</div>

												<div class="row col-xs-12">
													<ul id="<?=$value['id']?>" name="<?=$value['text']?>" data-find="B-<?=$value['id']?>" class="connectedSortable bodega" data-zona = 'bodega'>
														<?php
														// echo"<pre>";print_r($value);die;
														$cantidad = 0;
														foreach ($value['llantas'] as $id_llanta => $data_llanta) {
															$nom_llanta = $data_llanta['codigo'];

															$color_estado_operatividad =  $array_estadocontrolactivos[$data_llanta['id_estado_control_activos']]['color'];

															if(count($array_activos_mostrados[$value['id']]) <= $cantidad_activos_mostrados_inicialmente){
																if($data_llanta['activate'] == 0){
																	?>
																		<li id="<?=$id_llanta?>" name="<?=$nom_llanta?>" class="glyphicon" style="background: #840002; color: #FFFFFF">
																			<label class="<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['inactividad_activo']?>" style="position: relative; top: 1px; font-size: 25px !important;"></label>
																			<span class='label-llanta' style="color: #FFFFFF"><label><?=$nom_llanta?></label></span>
																		</li>
																	<?php
																}else{
																	if(isset($data_llanta['icono']) && !empty($data_llanta['icono']))
																		$icono_items_bodega = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/'.$data_llanta['icono'];
																	else
																		$icono_items_bodega = Yii::$app->request->BaseUrl.'/uploads/partes/iconos/sin-icono.png';

																	$style = "";
																	if($color_estado_operatividad){
																		$style = "style = 'background: $color_estado_operatividad;'";
																	}
																	?>
																		<li id="<?=$id_llanta?>" name="<?=$nom_llanta?>" class="glyphicon llanta" <?=$style?>>
																			<img class="icono_llanta" src="<?=$icono_items_bodega?>">
																			<span class='label-llanta'><?=$nom_llanta?></span>
																		</li>
																	<?php
																}
																$array_activos_mostrados[$value['id']][] = $id_llanta;
															}

															// Cargar el id de todos los activos por bodega
															$array_activos_bodegas[$value['id']][] = $id_llanta;
															// Cargar la información de todos los activos por bodega
															$array_data_activos_bodegas[$value['id']][$id_llanta] = $data_llanta;

															$cantidad++;
														}
														?>
													</ul>

													<div class="col-md-12 col-xs-12">
														<div class="row">
															<div class="col-md-10 col-xs-12 label_cant_activos" style="text-align: left; padding-top: 5px;">
																Total estados <b id="Estadosactivos<?=$value['id']?>"></b>
															</div>

															<div class="col-md-2 col-xs-12 label_cant_activos" style="padding-top: 5px;padding-bottom: 4px;">
																Total activos en bodega <b id="Tactivos<?=$value['id']?>"><?=$cantidad?></b>
															</div>
														</div>
													</div>
												</div>

												<div class="row col-xs-12 clearfix"></div><div class="row col-xs-12 clearfix"></div>
											</center>
											<?php
										}

										$lista_bodegas_seleccionadas[$value['id_estructura_arbol']] = ['id_bodega' => $value['id'],'nombre' => $value['text']];
									}
								}else {
									?>
										<div class="col-md-12 col-xs-12 text-center titulo_bodega" style = "border-right: 1px solid gray;">
											<h4 class="text-center" style="position: relative; top: -6px"><label>Ubicación activo <?=$activo_elegido?></label></h4>       
										</div>

										<div class="col-md-12 col-xs-12 text-left" style="border: 1px solid gray;">
											<div class='row hide'>
												<div class='col-md-12 col-xs-12'>
													<input type="hidden" id="w0_q" value="" class="input form-control" placeholder = "DIGITE ACTIVO A BUSCAR">
												</div>
											</div><br>
											<?php
												if($activo_elegido){
													echo \yiidreamteam\jstree\JsTree::widget([
														'containerOptions' => [
															'class' => 'data-tree',
															'id' => 'arbolGeneral',
														],
														'jsOptions' => [
															'core' => [
																'multiple' => false,
																'data' => [
																	'url' => Yii::$app->request->baseUrl.'/index.php?r=suministros%2Farbolbodegas&f=b&mod=cr',
																	"dataType" => "json" // needed only if you do not supply JSON headers
																],
																'themes' => [
																	"theme" => "default",
																	'dots' => true,
																	'icons' => true,
																],

																"check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
															],
															"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
															"languages" => [ "en", "bg" ],
															"plugins" => ["state", "search"],
														]
													]);
												}
											?>
										</div>
									<?php
								}
                            ?>
                            
                        </div>
                    </div>
					<?php if($vehiculo_consultado){?>
						<div class="panel-body">
							<div class="col-md-12 col-xs-12 text-center titulo_bodega" style = "border-right: 1px solid gray;">
								<?php if($activo_elegido){?>
									<h4 class="text-center" style="position: relative; top: -6px"><label>Activos hijos de <?=$activo_elegido?></label></h4>       
								<?php }else{?>
									<h4 class="text-center" style="position: relative; top: -6px"><label>Activos hijos</label></h4>       
								<?php }?>
							</div>

							<div id = "divinformacionactivos_hijos" name = "divinformacionactivos_hijos" class="col-md-12 col-xs-12 text-center table-responsive" style="border: 1px solid gray;">
								<center><img id="loading_ot" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/cargando-xs.gif" alt="Loading..." /></center>
							</div>
						</div>
					<?php }?>
				</div>
                <input type="hidden" id="lista_bodegas" name="lista_bodegas" value="<?=$lista_bodegas?>">
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>

<ul id="menuCapa" class="dropdown-menu" role="menu" aria-labelledby="dropdownMenu1">
	<li role="presentation">
	  <a id = "tareamanto" role="menuitem" tabindex="-1" href="#"><label>Solicitar tarea manto</label></a>
	</li>
	<li role="presentation" class="divider"></li>
	<li role="presentation">
	  <a id = "seleccion" role="menuitem" tabindex="-1" href="#"><label>Seleccionar / Quitar selección (Doble click)</label></a>
	</li>
	<li role="presentation" class="divider"></li>	
	<li role="presentation">
	  <a id = "operativo" role="menuitem" tabindex="-1" href="#"><label>Cambiar estado en bodega / Fecha Entrega</label></a>
	</li>
	<li role="presentation" class="divider"></li>
	<li role="presentation">
	  <a id = "estadoactivo" role="menuitem" tabindex="-1" href="#"><label>Ver Estado activo</label></a>
	</li>
	<li role="presentation" class="divider"></li>
	<li role="presentation">
	  <a id = "estadobodegaactivo" role="menuitem" tabindex="-1" href="#"><label>Permanencia en bodega</label></a>
	</li>
	<li role="presentation" class="divider"></li>
	<li role="presentation">
	  <a id = "historial" role="menuitem" tabindex="-1" href="#"><label>Ver historial transacciones</label></a>
	</li>
	<li role="presentation" class="divider"></li>
	<li role="presentation">
	  <a id = "ultimasnovedadesregistradas" role="menuitem" tabindex="-1" href="#"><label>Ver novedades registradas</label></a>
	</li>
	<li role="presentation" class="divider"></li>	
	<li role="presentation" class="dropdown-submenu">
	  <a role="menuitem" tabindex="-1" href="#"><label>Ver Tareas Activo</label></a>
	  <ul class="dropdown-menu">
		<li role="presentation">
		  <a id="tareasejecucion" role="menuitem" tabindex="-1" href="#"><label>Tareas sin cerrar</label></a>
		</li>
		<li role="presentation">
		  <a id="tareasejecutadas" role="menuitem" tabindex="-1" href="#"><label>Tareas cerradas</label></a>
		</li>
	  </ul>
	</li>	
	<li role="presentation" class="divider"></li>	
	<li role="presentation">
	  <a id = "novotultimatransaccion" role="menuitem" tabindex="-1" href="#"><label>Novedad u ot de la ultima transacción</label></a>
	</li>
</ul>

<?php
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();

	Modal::begin([
		'id' => 'myModal',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
	Modal::end();

	// Modal para documentos transaccion y creacion tareas
    Modal::begin([
        'header'=>'',
        'footer'=> '',
        'id'=>'formato_transacciones',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

    //Modal para cambio de posicion
    Modal::begin([
        'header'=>'<h4>MOVIMIENTO DEL ACTIVO DENTRO DE LA BODEGA</h4>',
        'footer'=>'<div class="col-md-10"></div><div class="col-md-1 text-right"><label><button id="Cancelar" name="Cancelar" class="btn btn-xs btn-default">Cancelar</button></label></div><div id = "divBtnTarea" class="col-md-1 text-left"></div>',
        'id'=>'cambioPosicion',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    ?><h5 id="titulo_cambio_posicion"></h5><?php
	// FORMULARIO PARA CUANDO NO EXISTE MODULO DE SOLICITUDES
    if(!isset($modulo_manto) ||  $modulo_manto == 0 || empty($modulo_manto)){
		?>
			<table width="100%" border="0">
				<tr>
					<td>
						<div class="col-md-12">
							<div class="col-md-3">
								<b>Orden trabajo</b><br/>
								<input type="text" id="OrdenTrabajo" name="OrdenTrabajo" class="form-control" placeholder="0000">
							</div>

							<div class="col-md-3">
								<b>Kilometraje</b><br/>
								<input type="text" id="kms" name="kms" class="form-control" placeholder="0000">
							</div>

							<div class="col-md-3">
								<b>Horas</b><br/>
								<input type="text" id="horas" name="horas" class="form-control" placeholder="000">
							</div>
						</div>
					</td>
				</tr>
				<tr>
					<td colspan="3" class="clearfix">&nbsp </td>
				</tr>
				<tr>
					<td>
						<div class="col-md-12">
							<div class="col-md-3">
								<b>Presion inflado</b><br/>
								 <div class="input-group">
								  <input type="text" id="presion" name="presion" min="0" class="form-control" placeholder="000" maxlength="3">
								  <span class="input-group-addon">PSI</span>
								</div>
							</div>
							<div class="col-md-3">
								<b>Profundidad interior</b><br/>
								<div class="input-group">
								  <input type="text" id="profundidadInt" name="profundidadInt" min="0" class="form-control profundidad" placeholder="000" maxlength="3" alt="Profundidad Interior">
								  <span class="input-group-addon">mm</span>
								</div>
							</div>
							<div class="col-md-3">
								<b>Profundidad Central</b><br/>
								<div class="input-group">
								  <input type="text" id="profundidadCen" name="profundidadCen" min="0" class="form-control profundidad" placeholder="000" maxlength="3" alt="Profundidad Central">
								  <span class="input-group-addon">mm</span>
								</div>
							</div>
							<div class="col-md-3">
								<b>Profundidad Exterior</b><br/>
								<div class="input-group">
								  <input type="text" id="profundidadExt" name="profundidadExt" min="0" class="form-control profundidad" placeholder="000" maxlength="3" alt="Profundidad Exterior">
								  <span class="input-group-addon">mm</span>
								</div>
							</div>
						</div>
					</td>
				</tr>
				<tr>
					<td colspan="3" class="clearfix">&nbsp </td>
				</tr>
				<tr>
					<td>
						<div class="col-md-12">
							<div class="col-md-12">
								<b>Motivo</b><br/>
								<textarea id="motivo" name="motivo" class = "form-control" style="resize:none" placeholder="Observaciones"></textarea>
							</div>
						</div>
					</td>
				</tr>
			</table>
			<div id = "errorcierre" class="alert alert-danger hide" role="alert"></div>
		<?php
    }else{
        ?>
        <!-- Ordenes Trabajo -->
        <div class="row">
            <div class="col-sm-1 col-xs-6"><b>BUSCAR</b></div>
            <div class="col-sm-4 col-xs-6"><input id='filterOt' type='text' class="form-control"/></div>
        </div>
        <div class="row clearfix">
            <div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div><div class="col-md-12 col-xs-12"></div>
        </div>

        <table id="Tdata" name="Tdata" width="100%" class="table table-striped table-hover table-bordered table-condensed" style="">
            <thead></thead>
            <tbody></tbody>
        </table>
        <hr>
        <table id="gestionOtTransaccionActivos" name="gestionOtTransaccionActivos" width="100%" class="table table-bordered table-condensed" style="">
            <tbody>
				<tr>
					<td width="30%">
						<div id = "InformacionTaxonomia" name = "InformacionTaxonomia" class="row">
							<div class="col-md-12 col-xs-12">
								<div class="col-md-12 col-xs-12 label-info text-center"><label class="">taxonomía tarea seleccionada</label></div>
								<div class="col-md-12 clearfix"></div>
								<div class="col-md-12"></div>
							</div>
						</div>
					</td>
					<td>
						<div class="col-md-12 col-xs-12 label label-default">
							<h6 class="text-center"><label>RECURSOS ASOCIADOS A LA TAREA</label></h6>
						</div>
						<div id = "InformacionTarea" name = "InformacionTarea" class="row"></div>

						<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
						<ul class="nav nav-tabs">
							<li class="active"><a href="#empleados" data-toggle="tab"><label>Empleados</label></a></li>
							<li><a href="#partes" data-toggle="tab"><label>Partes</label></a></li>
							<li><a href="#herramientas" data-toggle="tab"><label>Herramientas</label></a></li>
							<li><a href="#infocomplementaria" data-toggle="tab"><label>Información Complementaria</label></a></li>
							<?php if($proceso == 'cierre'){
								?><li><a href="#evidencias" data-toggle="tab"><label>Evidencias</label></a></li><?php
							}else{
								?><li><a href="#evidencias" data-toggle="tab" class ="hide"><label>Evidencias</label></a></li><?php
							}?>

							<li><a href="#informacionMonitoreo" data-toggle="tab" class="informacionMonitoreo hide"><label>Monitoreo Condición</label></a></li>
						</ul>
						
						<div class="tab-content">
							<div class="tab-pane active" id="empleados">
								<div id = "InformacionEmpleados" name = "InformacionEmpleados" class="row"></div>
								<div id = "AgregarEmpleados" name = "AgregarEmpleados" class="row"></div>
							</div>

							<div class="tab-pane" id="partes">
								<div id = "InformacionPartes" name = "InformacionPartes" class="row"></div>
								<div id = "AgregarPartes" name = "AgregarPartes" class="row"></div>
							</div>
							
							<div class="tab-pane" id="herramientas">
								<div id = "InformacionHerramientas" name = "InformacionHerramientas" class="row"></div>
								<div id = "AgregarHerramientas" name = "AgregarHerramientas" class="row"></div>
							</div>

							<div class="tab-pane" id="infocomplementaria">
								<div id = "InformacionComplementaria" name = "InformacionComplementaria" class="row"></div>
							</div>
							
							<div class="tab-pane" id="evidencias">
								<div id = "InformacionEvidencias" name = "InformacionEvidencias" class="row"></div>
							</div>

							<div class="tab-pane" id="informacionMonitoreo" id="informacionMonitoreo" class="informacionMonitoreo hide">
								<div id = "AgregarMonitoreo" name = "AgregarMonitoreo" class="row"></div>
							</div>
						</div>
						
						<div id = "errormonitoreocondicion" class="col-md-12 col-xs-12 clearfix text-right hide">
							<hr/>
							<div class="alert alert-warning" role="alert"><label><b>Advertencia!</b> <em>No hay unidad medida para el monitoreo de condición</em></label></div>
						</div>
					</td>
				</tr>
            </tbody>
        </table>
        <?php
    }
    Modal::end();

    // Modal arbol bodegas
    Modal::begin([
        'header'=>'<h5 class="text-success"><b>SELECCIÓN BODEGAS</b></h5>',
        'footer'=> '
			<div class="row">
				<div class="col-md-8 col-xs-12">
					<label id="msg_modal_bodega">Se mostrará solo '.Yii::$app->params['max_bodegas_llantas'].' bodegas de la selección</label>
				</div>
				<div class="col-md-2 col-xs-12">
					<button id = "quitar_all_bodegas" class="btn btn-danger">No elegir bodegas</button>
				</div>
				<div class="col-md-2 col-xs-12">
					<button id = "filtrar_bodegas" class="btn btn-success">Elegir bodegas</button>
				</div>
			</div>
		',
        'id'=>'modal_bodegas',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		?>
			<div class='row'>
				<div id="divTextoBusquedaArbolbodega" class='col-md-12 col-xs-12'>
					<div class='col-md-9 col-xs-12'>
						<input type="text" class="form-control buscarTexto" placeholder="Digite bodega a Buscar">
					</div>
					<div class='col-md-3 col-xs-12 text-right'>
						<small><small>
							<button type="button" class="btn btn-xs btn-primary btnBuscar" data-contenedor="divTextoBusquedaArbolbodega" data-divbusqueda="divArbolbodega" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" title="<label>Buscar texto digitado</label>" aria-hidden="true">
								<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Buscar
							</button>
							<button type="button" class="btn btn-xs btn-primary btnSiguiente" data-contenedor="divTextoBusquedaArbolbodega" data-divbusqueda="divArbolbodega" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" title="<label>Siguiente coincidencia</label>" aria-hidden="true">
								<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span> Siguiente
							</button>
						</small></small>
					</div>
					<div class='col-md-12 col-xs-12'>
						<label class="NroCoincidencias"><span>0</span> coincidencias encontradas</label>
					</div>
				</div>

				<div class='col-md-12 col-xs-12'></div>

				<div class='col-md-12 col-xs-12'>
					<div id="divArbolbodega" class="col-md-12 col-xs-12" style="overflow: auto; max-height: 370px; min-height: 370px">
						<?php
							echo \yiidreamteam\jstree\JsTree::widget([
								'containerOptions' => [
									'id' => 'arbolBodega',
									'class' => 'data-tree',
								],
								'jsOptions' => [
									'core' => [
										'multiple' => true,
										'data' => [
											'url' => Yii::$app->request->baseUrl.'/index.php?r=suministros%2Farbolbodegas&f=d&mod=co',
											"dataType" => "json" // needed only if you do not supply JSON headers
										],
										'themes' => [
											"theme" => "default",
											'dots' => true,
											'icons' => true,
										],
									],
									"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
									"checkbox" => ["three_state" => false], // Guarda esta del arbol de la ultima vez con plugin "state"
									"plugins" => ["state", "checkbox", "search" ],
								]
							]);
						?>
					</div>
				</div>

				<div class='col-md-12 col-xs-12'>
					<div class='col-md-12 col-xs-12'>
						<label class="">Bodegas Seleccionadas: <span id="bodegasSeleccionadas" style=""></span></label>
					</div>				
				</div>
			</div>
		<?php
    Modal::end();

	//Modal para ver historial activos
	Modal::begin([
		'header'=>'<h4><label>Historial transacciones activo</label></h4>',
		'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
		'id'=>'historial_movimientos_activos',
		'size'=>'modal-lg',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		?>
		<div id='updateModalContent'>
			<div class = "col-md-2 text-left">
				<h5><label>Criterio Cálculo</label></h5>
			</div>
			<div class = "col-md-5 text-left">
				<?php
					echo Select2::widget([
						'id' => 'criterio_calculo',
						'name' => 'criterio_calculo',
						'data' => $array_criterios,
						'language' => 'es',
						'size' => Select2::SMALL,
						'options' => [
							'placeholder' => 'Seleccione ...',
						],
						'pluginOptions' => ['allowClear' => true],
						'pluginEvents' => [
							"select2:select" => "function(e) {
								consultarHistorico($('#titulo_activo').attr('data-id'), $('#titulo_activo').attr('data-codigo'));
							}",
							"select2:unselect" => "function(e) {
								// console.log($('#titulo_activo').attr('data-codigo'));
								consultarHistorico($('#titulo_activo').attr('data-id'), $('#titulo_activo').attr('data-codigo'));
							}"
						]
					]);
				?>
			</div><br/>
			<div class = "row col-xs-12 text-left">
				<label id="msg_modal_bodega">Se muestran los últimos <?=$limite_registros_histotial_mostrar?> registros</label>
			</div>
		</div>
		<?php
	Modal::end();

	// Modal el arbol ubicacion activo
    Modal::begin([
        'header'=>'<h4><label>Ubicación activo</label></h4>',
        'footer'=> '<button id="Cancelar" name="Cancelar" class="btn btn-xs btn-default" data-dismiss="modal">Cancelar</button>',
        'id'=>'ubicacion_activo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false, 'class' => 'modal'],
    ]);
		?>
			<div class='row hide'>
				<div class='col-md-12 col-xs-12'>
					<input type="hidden" id="w2_q" value="" class="input form-control" placeholder = "DIGITE ACTIVO A BUSCAR">
				</div>
			</div><br/>
		<?php
			echo \yiidreamteam\jstree\JsTree::widget([
				'containerOptions' => [
					'class' => 'data-tree',
					'id' => 'arbolUbicacion',
				],
				'jsOptions' => [
					'core' => [
						'multiple' => false,
						'data' => [
							'url' => Yii::$app->request->baseUrl.'/index.php?r=suministros%2Farbolbodegas&f=b&mod=cr',
							"dataType" => "json" // needed only if you do not supply JSON headers
						],
						'themes' => [
							"theme" => "default",
							'dots' => true,
							'icons' => true,
						],

						"check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
					],
					"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
					"languages" => [ "en", "bg" ],
					"plugins" => ["state", "search"],
				]
			]);
    Modal::end();

	//Modal para ver historial novedades
	Modal::begin([
		'header'=>'',
		'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
		'id'=>'historial_novedades_activos',
		'size'=>'modal-lg',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		?>
		<div id='updateModalContent'>
			<div class = "row col-xs-12 text-left">
				<label id="msg_modal_bodega">Se muestran los últimos <?=$limite_registros_histotial_mostrar?> registros</label>
			</div>
		</div>
		<?php
	Modal::end();

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
    Modal::end();
?>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mark.js/8.11.1/jquery.mark.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker/dist/locales/bootstrap-datepicker.es.min.js"></script>

<script type="text/javascript">
    var activo_movido = {};
    var bodegas_seleccion = [];
    var titulo = '<label>Movimiento activos</label>';
	var proceso = '<?=$proceso?>';
    var array_data_mov = [];
    var array_activos_posiciones = <?=json_encode($array_activos_posiciones, JSON_FORCE_OBJECT)?>;
    var transaccionesbodegas = <?=json_encode($transaccionesbodegas, JSON_FORCE_OBJECT)?>;
    var ordenes_vehiculo_consultado = <?=json_encode($ordenes_vehiculo_consultado, JSON_FORCE_OBJECT)?>;
    var total_empleados = 1;
    var documentos_transaccion = '';
    var url_base = "<?=Yii::$app->request->BaseUrl?>/uploads/partes/iconos/";
    var variables_vehiculos_empresa = <?=json_encode($variables_vehiculos_empresa)?>;

    var array_data_activos_bodegas = <?=json_encode($array_data_activos_bodegas)?>;
    var array_activos_mostrados = <?=json_encode($array_activos_mostrados)?>;
    var array_activos_bodegas = <?=json_encode($array_activos_bodegas)?>;
    var data_arbol_vehiculo = <?=json_encode($data_arbol_vehiculo)?>;
    var array_estadocontrolactivos = <?=json_encode($array_estadocontrolactivos)?>;

    var vehiculo_consultado = <?=isset($vehiculo_consultado)?$vehiculo_consultado:'0'?>;
	var configuracion_hijos = '<?=base64_encode(json_encode($configuracion['hijos']))?>';
	var configuracion_ejes = '<?=base64_encode(json_encode($configuracion['ejes']))?>';
	var lista_bodegas_seleccionadas = '<?=json_encode($lista_bodegas_seleccionadas, JSON_FORCE_OBJECT)?>';
	let array_limits_bodega = [];
	let limit = <?=$limit?>;
	let offset = <?=$offset?>;

	<?php if(isset(Yii::$app->params['consumo_api_bitacora']) && !empty(Yii::$app->params['consumo_api_bitacora'])){?>
		let tiempoInactivo = 0;
		// Cada segundo aumenta el contador
		setInterval(function () {
			tiempoInactivo++;
			// console.log((tiempoInactivo - 180)*-1);
			$('#tiempo_actualizacion').html((tiempoInactivo - 180)*-1);
			// Si pasan 180 segundos (3 min) sin actividad → recarga
			if (tiempoInactivo >= 180) {
				$('#loading').removeClass('hide');
				location.reload(true);
				tiempoInactivo = 0;
			}
		}, 1000);

		// Detectar actividad del usuario y reiniciar contador
		$(document).on("mousemove keydown scroll click", function () {
			tiempoInactivo = 0; // Reiniciar tiempo de inactividad
			$('#tiempo_actualizacion').html((tiempoInactivo - 180)*-1);
		});
	<?php }?>

	$(function() {		
		// console.log('lista_bodegas_seleccionadas ', lista_bodegas_seleccionadas);
		$.each(JSON.parse(lista_bodegas_seleccionadas), function(key, value) {
			// console.log(key, value);
			array_limits_bodega[value.id_bodega] = {'limit':limit, 'offset':offset};
			cargarActivoBodega(key, value.id_bodega, textActivo=null);
		});

		$('[data-toggle="tooltip"]').tooltip();
		$('[data-toggle="popover"]').popover();

		// Cargar div de activos hijos
		setTimeout(function(){
			if(vehiculo_consultado>0){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformacionactivos_hijos'?>',
					type: 'post',
					// dataType: "html",
					async: true,
					data : {
						'id_activo_padre':vehiculo_consultado, 
						'otroscomponente': configuracion_hijos, 
						'ejes': configuracion_ejes
					},
					success: function (data) {
						$('#divinformacionactivos_hijos').html(data);

						$('[data-toggle="tooltip"]').tooltip();
						$('[data-toggle="popover"]').popover();
					}
				});
			}else{
				$('#divinformacionactivos_hijos').html('');
			}
		}, 3);

		$('#tareas_filtradas').html(<?=count($informacion_hijos['activos'] ?? [])?>);	
		
        $.each(array_activos_posiciones, function( id_eje, eje) {
            $.each(eje, function( id_llanta, llanta) {
                if(id_eje == 0){
                    posicion = id_eje+'-'+llanta['posicion'];
                }else{
                    posicion = id_eje+'-'+parseInt(llanta['posicion']);
                }

                if(llanta['icono'])
                    icono_llanta = url_base+'/'+llanta['icono'];
                else
                    icono_llanta = url_base+'/sin-icono.png';

				var img_estado_operatividad = "";var style = "";			
				if(llanta['id_estado_control_activos']){
					var color_estado_operatividad =  array_estadocontrolactivos[llanta['id_estado_control_activos']]['color'];
					if(color_estado_operatividad){
						style = "style = 'background: "+color_estado_operatividad+"'";
					}
				}

                // Si hay activo en la posicion
				// var datos_consulta = '"'+$value['id_activo']+'","'+$value['codigo']+'"';
                if(llanta['posicion']){
                    if(llanta['activate'] == 0){
						icono = '<label class="<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['inactividad_activo']?>" style="position: relative; top: 1px; font-size: 25px !important;"></label>';
						$('ul[data-eje="'+posicion+'"]').html("<li id ='"+id_llanta+"' name = '"+llanta['codigo']+"' class='glyphicon llanta' style = 'background: #840002; color: #FFFFFF' onmousedown = 'mostrarMenuSecundario(this)'>"+icono+"<span class='label-llanta' style = 'color: #FFFFFF'>"+llanta['codigo']+"</span></li>");
                    }else{
                        $('ul[data-eje="'+posicion+'"]').html("<li id ='"+id_llanta+"' name = '"+llanta['codigo']+"' class='glyphicon llanta' "+style+" onmousedown = 'mostrarMenuSecundario(this)'><img class='icono_llanta' src='"+icono_llanta+"'><span class='label-llanta'>"+llanta['codigo']+"</span></li>");
                    }
                }
            });
        });

        // Generar evento para que se inicialize para generar movimientos masivos con el boton
        $("#FTransacciones li").hover(function(){
            $( ".posicion" ).sortable( "option", "distance", 0 );
            $( ".posicion" ).sortable( "option", "dropOnEmpty", true );

            $( ".posicion_componente" ).sortable( "option", "distance", 0 );
            $( ".posicion_componente" ).sortable( "option", "dropOnEmpty", true );

            $( ".bodega" ).sortable( "option", "distance", 0 );
            $( ".bodega" ).sortable( "option", "dropOnEmpty", true );
        });

        // Ocultar popover despues de un tiempo. Se hace porque se queda visible.
        $('[data-toggle="popover"]').on('show.bs.popover', function(){
            var id = this.id;
            setTimeout(function(){$("#"+id).popover('hide')}, 3500);
        });

        $('#modal_bodegas .close').css('display', 'none');
        $('#cambioPosicion .close').css('display', 'none');

        if('<?=$modulo_manto == 0?>'){
            $('#cambioPosicion > div > div > div.modal-footer').append('<button  class="btn btn-primary finalizarMov">Guardar Movimiento</button>');
        }else{
            // $('#cambioPosicion > div > div > div.modal-footer').append('<button class="btn btn-primary fcerrarTa">Finalizar Movimiento</button>');
        }
	
        $(".bodega").sortable({
            connectWith: ".connectedSortable",
            revert: true,
			scroll: false, // ← Esto desactiva el auto-scroll mientras se arrastra
			start: function (event, ui) {
				console.log('sortable start');
			},
			stop: function (event, ui) {
				console.log('sortable stop');
			},
            receive: function( event, ui ) {
                var invalido = 'N';
                // Movimientos de otras bodegas a bodegas PISO no se permiten
                if(ui.sender.context.dataset.zona == 'bodega' && $(this).attr('data-zona') == 'posicion' && $(this).attr('name') == 'PISO'){
                    invalido = 'S';
                }

                array_data_mov['id_origen'] = ui.sender.context.id;
                array_data_mov['id_destino'] = $(this).attr('id');
                array_data_mov['nom_origen'] = ui.sender.context.attributes.name.nodeValue;
                array_data_mov['nom_destino'] =  $(this).attr('name');
                array_data_mov['id_activo'] = ui.item.context.id;
                array_data_mov['nom_activo'] = ui.item.context.attributes.name.nodeValue;
                array_data_mov['zona_origen'] = ui.sender.context.dataset.zona;
                array_data_mov['zona_destino'] = $(this).attr('data-zona');

                activo_movido[0] = $('#'+ui.sender.context.id);

                if(ui.sender.context.dataset.zona == 'posicion_componente' && $(this).attr('data-zona') == 'bodega'){
                    array_data_mov['id_origen'] = ui.sender.context.attributes["data-id"].nodeValue;
                }

                var bandera = 0;
                // Para dejar como origen el activo mayor para moviento de bodega transitoria
                if(ui.sender.context.dataset.zona == 'posicion' && $(this).attr('data-zona') == 'bodega' && array_data_mov['id_origen'] == <?=Yii::$app->params['bodega_transito_taller']['id_bodega']?>){
                    if(ui.sender.context.attributes["data-id"])
                        array_data_mov['id_origen'] = ui.sender.context.attributes["data-id"].nodeValue;

                    bandera = 1;
                    var_id_origen = ui.sender.context.id;
                }

                if(array_data_mov['zona_origen'] == 'posicion' && ui.sender.context.id != <?=Yii::$app->params['bodega_transito_taller']['id_bodega']?>){
                    array_data_mov['id_origen'] = $('ul#'+ui.sender.context.id).attr('data-vehi');
                    bandera = 1;
                    var_id_origen = ui.sender.context.attributes["data-id"].nodeValue;
                }

                // Obtener informacion de la bodega y activo movido
                array_data = [];array_data_aux = [];
                array_data['id_activo'] = ui.item.context.id;
                array_data['no_activo'] = ui.item.context.attributes.name.nodeValue;
				array_data_aux[array_data_aux.length] = array_data;
				var id_bodega = ui.sender.context.attributes["data-vehi"]?ui.sender.context.attributes["data-vehi"].value:ui.sender.context.attributes.id.value;
                bodegas_seleccion[id_bodega] = array_data_aux;

                //Si el movimiento es de Componentes a PISO no se permite.
                // if(array_data_mov['zona_origen'] != 'posicion_componente' && array_data_mov['zona_destino'] == 'posicion'){
                //     invalido = 'S';
                // }

                if(invalido == 'S'){
                    if(array_data_mov['nom_origen'] == 'PISO')
                        array_data_mov['nom_origen'] = $('#bodAux').html();
                    if(array_data_mov['zona_origen'] == 'posicion_componente')
                        array_data_mov['nom_destino'] = $('#bodAux').html();

                    var data = [];
                    data['success'] = 0;
                    data['msg'] = '<label>Transacción <b><em>'+array_data_mov['nom_origen']+ ' - '+array_data_mov['nom_destino']+'</em></b> no permitida.</label>';
                    lanzaRespuesta(titulo, data);
                    if(array_data_mov['zona_origen'] == 'bodega'){
                        $('[data-find=B-'+ui.sender.context.id+']').sortable( "cancel" );
                    }else{
                        $(activo_movido[0]).sortable( "cancel" );
                    }
                    return false;
                }

                // Si hay movimiento a la bodega TRANSITORIA TALLER se debe capturar información
                if(array_data_mov['id_destino'] == <?=Yii::$app->params['bodega_transito_taller']['id_bodega']?>){
                    $("#Cancelar").attr('onclick', 'anular('+id_bodega+')');
                    transaccion_posiciones();
                    return true;
                }

                //Movimientos entre posiciones
                if(array_data_mov['zona_origen']  == 'posicion' && array_data_mov['zona_destino'] == 'posicion'){
                    return true;
                }

                var movimiento = 'N';var documentos = [];
                $.each(transaccionesbodegas, function( index, value ) {
                    // console.log('array_data_mov', array_data_mov);console.log('value', value);
					
					// console.log('---->');
					// console.log(array_data_mov['id_origen']+'=='+value.id_bodega1+'&&'+array_data_mov['id_destino']+'=='+value.id_bodega2);
					// console.log('<----');
                    if(array_data_mov['id_origen'] == value.id_bodega1 && array_data_mov['id_destino'] == value.id_bodega2){
                        // console.log(value.id_tipo_transaccion+': '+value.nombre_transaccion);
                        var trans = {'id_tipo_transaccion' : value.id_tipo_transaccion, 'nombre_transaccion' : value.nombre_transaccion};
                        documentos[value.orden_flujo] = trans;
                        movimiento = 'S';
                    }
                });

				// Dejar como bodega origen, la bodega de la posicion seleccionada. Esto porque se tiene establecido que es el activo 
				if(bandera == 1)
					array_data_mov['id_origen'] = var_id_origen;

				if(array_data_mov['nom_origen'] == 'PISO')
					array_data_mov['nom_origen'] = $('#bodAux').html();

                if(movimiento == 'N'){
                    var data = [];
                    data['success'] = 0;
                    data['msg'] = '<label>Transacción <b><em>'+array_data_mov['nom_origen']+ ' - '+array_data_mov['nom_destino']+'</em></b> no configurada.</label>';
                    lanzaRespuesta(titulo, data);

                    if(array_data_mov['zona_origen'] == 'bodega'){
                        $('[data-find=B-'+ui.sender.context.id+']').sortable( "cancel" );
                    }else{
                        $(activo_movido[0]).sortable( "cancel" );
                    }
                }else{
                    documentos_transaccion = documentos;
                    transaccion_bodegas();
                    $("#CancelarDocumento").attr('onclick', 'anular('+id_bodega+')');
                }
            },
        }).disableSelection();

        $(".posicion_componente").sortable({
            connectWith: ".connectedSortable",
            revert: true,
            receive: function( event, ui ) {
                array_data_mov['id_destino'] = $(this).attr('id');
                array_data_mov['nom_origen'] = ui.sender.context.attributes.name.nodeValue;
                array_data_mov['nom_destino'] =  $(this).attr('name');
                array_data_mov['id_activo'] = ui.item.context.id;
                array_data_mov['nom_activo'] = ui.item.context.attributes.name.nodeValue;
                array_data_mov['zona_origen'] = ui.sender.context.dataset.zona;
                array_data_mov['zona_destino'] = $(this).attr('data-zona');
				array_data_mov['id_origen'] = ui.sender.context.id;
                // console.log(array_data_mov);

				// Obtener informacion de la bodega y activo movido
				array_data = [];array_data_aux = [];
				array_data['id_activo'] = ui.item.context.id;
				array_data['no_activo'] = ui.item.context.attributes.name.nodeValue;
				array_data_aux[array_data_aux.length] = array_data;
				var id_bodega = ui.sender.context.attributes["data-vehi"]?'ui.sender.context.attributes["data-vehi"].value':ui.sender.context.attributes.id.value;
				bodegas_seleccion[id_bodega] = array_data_aux;

                activo_movido[0] = $('#'+ui.sender.context.id);

                if(array_data_mov['nom_origen'] == 'PISO')
                    array_data_mov['nom_origen'] = $('#bodAux').html();

                //Si el movimiento es de Componentes a Posicion no se permite.
                if(array_data_mov['zona_origen'] == 'posicion'){
                    var data = [];
                    data['success'] = 0;
                    data['msg'] = '<label>Transacción <b><em>'+array_data_mov['nom_origen']+ ' - '+array_data_mov['nom_destino']+'</em></b> no permitida.</label>';
                    lanzaRespuesta(titulo, data);

                    if(array_data_mov['zona_origen'] == 'bodega'){
                        $('[data-find=B-'+ui.sender.context.id+']').sortable( "cancel" );
                    }else{
                        $(activo_movido[0]).sortable( "cancel" );
                    }
                    return false;
                }

                var movimiento = 'N';var documentos = [];
                $.each(transaccionesbodegas, function( index, value ) {
                    if(array_data_mov['id_origen'] == value.id_bodega1 && array_data_mov['id_destino'] == value.id_bodega2){
                        // console.log(value.id_tipo_transaccion+': '+value.nombre_transaccion);
                        var trans = {'id_tipo_transaccion' : value.id_tipo_transaccion, 'nombre_transaccion' : value.nombre_transaccion};
                        documentos[documentos.length] = trans;
                        movimiento = 'S';
                    }
                });

                if(movimiento == 'N'){
                    var data = [];
                    data['success'] = 0;
                    data['msg'] = '<label>Transacción <b><em>'+array_data_mov['nom_origen']+ ' - '+array_data_mov['nom_destino']+'</em></b> no configurada.</label>';
                    lanzaRespuesta(titulo, data);

                    if(array_data_mov['zona_origen'] == 'bodega'){
                        $('[data-find=B-'+ui.sender.context.id+']').sortable( "cancel" );
                    }else{
                        $(activo_movido[0]).sortable( "cancel" );
                    }
                }else{
                    documentos_transaccion = documentos;
                    transaccion_bodegas();
					var id_bodega = ui.sender.context.attributes["data-vehi"]?ui.sender.context.attributes["data-vehi"].value:ui.sender.context.attributes.id.value;
					$("#CancelarDocumento").attr('onclick', 'anular('+id_bodega+')');
                }
            },
        }).disableSelection();

        $(".posicion").sortable({
            connectWith: ".connectedSortable",
            revert: true,
            receive: function( event, ui ) {
                array_data_mov['id_origen'] = ui.sender.context.id;
                array_data_mov['nom_origen'] = ui.sender.context.attributes.name.nodeValue;
                array_data_mov['id_destino'] = $(this).attr('data-id');
                array_data_mov['nom_destino'] =  $(this).attr('name');
                array_data_mov['zona_origen'] = ui.sender.context.dataset.zona;
                array_data_mov['zona_destino'] = $(this).attr('data-zona');
                array_data_mov['id_activo'] = ui.item.context.id;
                array_data_mov['nom_activo'] = ui.item.context.attributes.name.nodeValue;
                array_data_mov['id_nodo_destino'] = $(this).attr('id');
                array_data_mov['id_ubicacion'] = $(this).attr('data-eje').split('-')[1];
                // console.log(array_data_mov);
                activo_movido[0] = $('#'+array_data_mov['id_origen']);
                // validar que solo se pueda asignar un activo
                if($("#"+$(this).attr('id')+" li").size()>=2){
                    var data = [];
                    data['success'] = 0;
                    data['msg'] = '<label>La posición <b><em>'+array_data_mov['nom_destino']+'</em></b> solo puede tener un activo.</label>';
                    lanzaRespuesta(titulo, data);

                    if(array_data_mov['zona_origen'] == 'bodega'){
                        $('[data-find=B-'+ui.sender.context.id+']').sortable( "cancel" );
                    }else{
                        $(activo_movido[0]).sortable( "cancel" );
                    }
                    return false;
                }

                // Obtener informacion de la bodega y activo movido
                array_data = [];array_data_aux = [];
                array_data['id_activo'] = ui.item.context.id;
                array_data['no_activo'] = ui.item.context.attributes.name.nodeValue;
				array_data_aux[array_data_aux.length] = array_data;
				var id_bodega = ui.sender.context.attributes["data-vehi"]?ui.sender.context.attributes["data-vehi"].value:ui.sender.context.attributes.id.value;
                bodegas_seleccion[id_bodega] = array_data_aux;

                // Si el movimiento es de PISO a Posicion no se captura informacion
                // if(array_data_mov['id_origen'] == array_data_mov['id_destino']+'P'){
                    // return true;
                // }

                //Si el movimiento es de Componentes a Posicion no se permite.
                if(array_data_mov['zona_origen'] == 'posicion_componente' && array_data_mov['zona_destino'] == 'posicion'){
                    var data = [];
                    data['success'] = 0;
                    data['msg'] = '<label>Transacción <b><em>'+array_data_mov['nom_origen']+ ' - '+array_data_mov['nom_destino']+'</em></b> no permitida.</label>';
                    lanzaRespuesta(titulo, data);

                    if(array_data_mov['zona_origen'] == 'bodega'){
                        $('[data-find=B-'+ui.sender.context.id+']').sortable( "cancel" );
                    }else{
                        $(activo_movido[0]).sortable( "cancel" );
                    }
                }

                if(array_data_mov['zona_origen'] != 'posicion'){

                    // Si el movimiento es de una bodega diferente a transito a una posicion debe tomar la configuracion de transacciones del activo mayor(vehiculo)
                    if(array_data_mov['zona_origen'] == 'bodega' && array_data_mov['zona_destino'] == 'posicion'){
                        array_data_mov['id_destino'] = $(this).attr('data-vehi');
                    }

                    var movimiento = 'N';var documentos = [];
                    $.each(transaccionesbodegas, function( index, value ) {
                        if(array_data_mov['id_origen'] == value.id_bodega1 && array_data_mov['id_destino'] == value.id_bodega2){
                            // console.log(value.id_tipo_transaccion+': '+value.nombre_transaccion);
                            var trans = {'id_tipo_transaccion' : value.id_tipo_transaccion, 'nombre_transaccion' : value.nombre_transaccion};
                            documentos[documentos.length] = trans;
                            movimiento = 'S';
                        }
                    });

                    // Se reestablece el destino original que fue cambiado para validar transacciones en la posicion
                    if(array_data_mov['zona_origen'] == 'bodega' && array_data_mov['zona_destino'] == 'posicion'){
                        array_data_mov['id_destino'] = $(this).attr('data-id');
                    }

                    if(movimiento == 'N'){
                        var data = [];
                        data['success'] = 0;
                        data['msg'] = '<label>Transacción <b><em>'+array_data_mov['nom_origen']+ ' - '+array_data_mov['nom_destino']+'</em></b> no configurada.</label>';
                        lanzaRespuesta(titulo, data);

                        if(array_data_mov['zona_origen'] == 'bodega'){
                            $('[data-find=B-'+ui.sender.context.id+']').sortable( "cancel" );
                        }else{
                            $(activo_movido[0]).sortable( "cancel" );
                        }
                    }else{
                        documentos_transaccion = documentos;
                        transaccion_bodegas();

						var id_bodega = ui.sender.context.attributes["data-vehi"]?ui.sender.context.attributes["data-vehi"].value:ui.sender.context.attributes.id.value;
                        $("#CancelarDocumento").attr('onclick', 'anular('+id_bodega+')');
                    }
                }else{
					// array_data_mov['id_destino'] = $(this).attr('id');
					var id_bodega = ui.sender.context.attributes["data-vehi"]?ui.sender.context.attributes["data-vehi"].value:ui.sender.context.attributes.id.value;
                    $("#Cancelar").attr('onclick', 'anular('+id_bodega+')');
                    transaccion_posiciones();
                }
            },
        }).disableSelection();

		$('#arbolGeneral').bind('loaded.jstree', function(event, data){
			setTimeout(function () {
				$('#arbolGeneral').jstree('close_all');				

				$('#w0_q').val(data_arbol_vehiculo.nombre_vehiculo_consultado);
				var v = $('#w0_q').val();
				// // console.log(v)
				$('#arbolGeneral').jstree(true).search(v);
				$('#arbolGeneral').jstree('select_node', data_arbol_vehiculo.id_estructura_vehiculo_consultado);
				$('#arbolGeneral li#'+data_arbol_vehiculo.id_estructura_vehiculo_consultado+' a#'+data_arbol_vehiculo.id_estructura_vehiculo_consultado+'_anchor').click();

				// Se bloquea arbol porque es solo consulta
				// https://stackoverflow.com/questions/34883409/disable-the-whole-jstree/35057572
				// disable visible nodes
				$('#arbolGeneral li.jstree-node').each(function() {
					$(this).jstree("disable_node", this.id)
				})
				// block open new nodes
				$('#arbolGeneral i.jstree-ocl')
				.off('click.block')
				.on('click.block', function() {
					return false;
				});
			}, 250);
		});
		
        $("#filtro").click(function() {
            $("#modal_bodegas").modal('show');
        });

        $("#filtrar_bodegas").click(function() {
            $("#modal_bodegas").modal('hide');
            $('#loading').removeClass('hide');

            if($('#lista_bodegas').val().split(',').filter(Boolean).length > 0){
                $("form:first").submit();
            }else{
				$('#lista_bodegas').val('');
                var data = [];
                data['success'] = 2;
                data['msg'] = '<label>No se ha marcado las bodegas en el árbol.</label>';
                lanzaRespuesta(titulo, data);
                $('#loading').addClass('hide');
				$("#BtnCerrar").attr('onclick', "$('#loading').removeClass('hide');$('#w0').submit()");
                // if($("#lista_vehiculos").val()){
                    // $('#div_bodegas').html('<center><div class="col-md-12 col-xs-12 text-center label-warning"><h4><label>Ver bodegas.</label></h4></div><div class="col-md-12 col-xs-12 text-left label-warning"><span class="glyphicon glyphicon-arrow-right"></span><label class="label-warning">&nbsp;Dar click en boton&nbsp;</label><label><div class="text-primary text-primary"><span class="glyphicon glyphicon-filter"></span>&nbsp;Seleccionar Bodegas</div></label><label class="label-warning">&nbsp;para seleccionarla(s) en el árbol.</label></div><div class="col-md-12 col-xs-12 text-left label-warning">&nbsp;</div></center>');
                // }
            }
        });

		$('#quitar_all_bodegas').on('click', function () {
			// 1. Limpiar selección en jsTree
			$('#arbolBodega').jstree("deselect_all");

			// 2. Limpiar visualmente el contenedor
			$('#bodegasSeleccionadas').empty();
			
			$("#modal_bodegas").modal('hide');
			$('#loading').removeClass('hide');

			if($('#lista_bodegas').val().split(',').filter(Boolean).length > 0){
				$("form:first").submit();
			}else{
				$('#lista_bodegas').val('');
				var data = [];
				data['success'] = 2;
				data['msg'] = '<label>No se ha marcado las bodegas en el árbol.</label>';
				lanzaRespuesta(titulo, data);
				$('#loading').addClass('hide');
				$("#BtnCerrar").attr('onclick', "$('#loading').removeClass('hide');$('#w0').submit()");
				// if($("#lista_vehiculos").val()){
					// $('#div_bodegas').html('<center><div class="col-md-12 col-xs-12 text-center label-warning"><h4><label>Ver bodegas.</label></h4></div><div class="col-md-12 col-xs-12 text-left label-warning"><span class="glyphicon glyphicon-arrow-right"></span><label class="label-warning">&nbsp;Dar click en boton&nbsp;</label><label><div class="text-primary text-primary"><span class="glyphicon glyphicon-filter"></span>&nbsp;Seleccionar Bodegas</div></label><label class="label-warning">&nbsp;para seleccionarla(s) en el árbol.</label></div><div class="col-md-12 col-xs-12 text-left label-warning">&nbsp;</div></center>');
				// }
			}	
		});

        // Listar bodegas seleccionadas a mostrar
        $('#arbolBodega').on('changed.jstree', function (e, data) {
            var i, j, r = [];
            //data.selected.length total nodos seleccionados
            for(i = 0, j = '<?=Yii::$app->params['max_bodegas_llantas']?>'; i < j; i++) {
                // Capturar los id de los nodos activos
                if(data.node && data.node.state.disabled == false){
                    r.push(data.instance.get_node(data.selected[i]).id);
                }
            }
            $('#lista_bodegas').val(r.join(','));
        });

        // Mostrar bodegas para realizar transacciones
        setTimeout(function(){
            if($('#lista_bodegas').val().split(',').filter(Boolean).length == 0){
                // $("#modal_bodegas").modal('show');
            }
        }, 500);

        // Buscar orden de trabajo en la tabla
        $('#filterOt').bind('keyup', function() {
            var s = new RegExp(this.value.toLowerCase());
            $('#Tdata tr').each(function() {
                if(s.test(this.innerHTML.toLowerCase())) $(this).show();
                else $(this).hide();
            });
        });

        // FINALIZAR MOVIMIENTO CUANDO NO HAY MODULO MANTO
        $(".finalizarMov").click(function() {
            $('#loading').removeClass('hide');
            var $btn = $('.fcerrarTa').button('loading');
            var datos_envio = [];

            var valido = 1, msg = '';
            if(!$('#OrdenTrabajo').val() || parseFloat($('#OrdenTrabajo').val()) <= 0){
                msg = '<b>Error!</b> Número orden de trabajo no es permitido';
                valido = 0;
            }
            if($('#OrdenTrabajo').val() && !$.isNumeric($('#OrdenTrabajo').val())){
                msg = '<b>Error!</b> Número orden de trabajo no es permitido';
                valido = 0;
            }
            if(valido == 0){
                $('#errorcierre').html(msg);
                $('#errorcierre').removeClass('hide');
                $('#loading').addClass('hide');
                $btn.button('reset');
                return false;
            }

            var valido = 1, msg = '';
            if(!$('#kms').val() && !$('#horas').val()){
                msg = '<b>Error!</b> Debe digitar al menos un variable de control (Kilometros y/u Horas)';
                valido = 0;
            }else{
                if(parseFloat($('#kms').val()) < parseFloat($('#kms').attr('data-min'))){
                    msg = '<b>Error!</b> EL kilometraje es menor que el permitido';
                    valido = 0;
                }

                if(parseFloat($('#kms').val()) > parseFloat($('#kms').attr('data-max'))){
                    msg = '<b>Error!</b> El kilometraje es mayor que el permitido';
                    valido = 0;
                }

                if($('#kms').val() && !$.isNumeric($('#kms').val())){
                    msg = '<b>Error!</b> El valor de Kilometros no es permitido';
                    valido = 0;
                }

                if(parseFloat($('#horas').val()) < 0){
                    msg = '<b>Error!</b> El valor de Horas no es permitido';
                    valido = 0;
                }

                if($('#horas').val() && !$.isNumeric($('#horas').val())){
                    msg = '<b>Error!</b> El valor de horas no es permitido';
                    valido = 0;
                }
            }
            if(valido == 0){
                $('#errorcierre').html(msg);
                $('#errorcierre').removeClass('hide');
                $('#loading').addClass('hide');
                $btn.button('reset');
                return false;
            }

            var valido = 1, msg = '';
            if(!$('#presion').val() || parseFloat($('#presion').val()) <= 0){
                msg = '<b>Error!</b> El valor de presión no es permitido';
                valido = 0;
            }
            if($('#presion').val() && !$.isNumeric($('#presion').val())){
                msg = '<b>Error!</b> El valor de presión no es permitido';
                valido = 0;
            }
            if(valido == 0){
                $('#errorcierre').html(msg);
                $('#errorcierre').removeClass('hide');
                $('#loading').addClass('hide');
                $btn.button('reset');
                return false;
            }

            //Recorrer datos profundidades
            var valido = 1, msg = '';
            $(".profundidad").each(function() {
                if(!$(this).val() || !($.isNumeric($(this).val())) || $(this).val() <= 0 || $(this).val() > <?=Yii::$app->params["profundidadMax_llanta_cliente"][Yii::$app->user->identity->id_empresa]?>){
                    msg = '<b>Error!</b> Valor de <em><b>'+$(this).attr('alt')+'</b></em> no valido ó fuera del rango permitido';
                    valido = 0;
                }
            });
            if(valido == 0){
                $('#errorcierre').html(msg);
                $('#errorcierre').removeClass('hide');
                $('#loading').addClass('hide');
                $btn.button('reset');
                return false;
            }

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fcierreorden'?>',
                type: 'post',
                dataType: "json",
                data: {
                    'id_orden' : $('#OrdenTrabajo').val(),
                    'fecha_inicio': <?=date('Y-m-d')?>, 
                    'fecha_final': <?=date('Y-m-d')?>,
                    'kms_activo': $("#kms").val(),
                    'horas_activo': $("#horas").val(),
                    'movimiento':  Object.assign({}, array_data_mov),
                    'presion':  $('#presion').val(),
                    'profundidadInt':  $('#profundidadInt').val(),
                    'profundidadCen':  $('#profundidadCen').val(),
                    'profundidadExt':  $('#profundidadExt').val(),
                    'observacion':  $('#motivo').val()},
                success: function (data) {
                    if(data.success == 0){
                        $('#errorcierre').html(data.msg);
                        $('#errorcierre').removeClass('hide');
                        $('#loading').addClass('hide');
                        $btn.button('reset');
                        return false;
                    }else{
                        array_data_mov = [];
                        $("#cambioPosicion").modal('hide');
                        $('#loading').addClass('hide');
                        lanzaRespuesta('CIERRE ORDEN', data);
                    }
                }
            });
        });

        // Seleccionar activo con la opción doble click
        bodegas_seleccion = [];var zona_seleccionada = '';
        $('ul.ui-sortable').on('dblclick', function(e){
			// console.log('e = ', e);
			// console.log('varid = ', e.target.attributes.id.value);
			// console.log('varnam = ', e.target.attributes.name.value);

			// Agregar clase active al li seleccionado
			if($('li[name='+e.target.attributes.name.value+'][id='+e.target.attributes.id.value+']').hasClass('active')){
				$('li[name='+e.target.attributes.name.value+'][id='+e.target.attributes.id.value+']').removeClass('active');
			}else{
				$('li[name='+e.target.attributes.name.value+'][id='+e.target.attributes.id.value+']').addClass('active');
			}

			// Obtener informacion de la bodega y activo movido
			var array_data = [];var array_data_aux = [];
			array_data['id_activo'] = e.target.attributes.id.value;
			array_data['no_activo'] = e.target.attributes.name.value;

			var obj = $('ul[id='+$(this).context.attributes.id.value+'][class="'+$(this).context.attributes.class.value+'"]').find("li.active");

			// var cant_bodegas_seleccion = 0;
			// $.each(bodegas_seleccion, function( index, value ) {
				// if(value)
					// cant_bodegas_seleccion++;
			// });

			var array_bodegas_seleccionadas = [];
			$('ul.ui-sortable li.active').each(function(index, element) {
				if($(element).context.parentNode.attributes["data-zona"].value == 'bodega'){
					indice = $(element).context.parentNode.attributes["id"].value;
				}else{
					indice = $(element).context.parentNode.attributes["data-id"].value;
				}

				array_bodegas_seleccionadas[indice] = $(element).context.parentNode.attributes["data-zona"].value;
			});	

			var cant_bodegas_seleccion = 0;
			$.each(array_bodegas_seleccionadas, function(index, element) {
				if(element){
					cant_bodegas_seleccion++;
				}
			});

			var id_bodega = $(this).context.attributes["data-vehi"]?$(this).context.attributes["data-vehi"].value:$(this).context.attributes.id.value;

            // Si li esta seleccionado
            // if($('li[name='+e.target.attributes.name.value+'][id='+e.target.attributes.id.value+']')[0].className.indexOf('active') >= 0){
            if(obj.length > 0){
				if(cant_bodegas_seleccion == 1) {
					zona_seleccionada = $(this).context.attributes["data-zona"].value;
					array_data_aux[array_data_aux.length] = array_data;
					bodegas_seleccion[id_bodega] = array_data_aux;
				} else {
					if($(this).context.attributes["data-zona"].value != zona_seleccionada){
						var data = [];
						data['success'] = 0;
						data['msg'] = '<label>No se permite seleccionar activos de diferentes bodegas.</label>';
						lanzaRespuesta(titulo, data);
						$('li[name='+e.target.attributes.name.value+'][id='+e.target.attributes.id.value+']').removeClass('active');
						return false;
					} else {
						if($(this).context.attributes["data-zona"].value == 'bodega'){
							// Seleccion bodegas
							if(!bodegas_seleccion[id_bodega]){
								var data = [];
								data['success'] = 0;
								data['msg'] = '<label>No se permite seleccionar activos de diferentes bodegas..</label>';
								lanzaRespuesta(titulo, data);
								$('li[name='+e.target.attributes.name.value+'][id='+e.target.attributes.id.value+']').removeClass('active');
								return false;
							}else{
								var array_data = [];
								$('ul#'+id_bodega+' li.active').each(function(index, element) {
									if($(element).context.attributes.id != undefined){
										var array_data_aux = [];
										array_data_aux['id_activo'] = $(element).context.attributes.id.value;
										array_data_aux['no_activo'] = $(element).context.attributes.name.value;
										array_data[array_data.length] = array_data_aux;
									}
								});

								bodegas_seleccion[id_bodega] = array_data;
							}
						}else{
							// Seleccion vehiculo
							var array_data = [];
							$('ul#'+id_bodega+' li.active').each(function(index, element) {
								var array_data_aux = [];
								array_data_aux['id_activo'] = $(element).context.attributes.id.value;
								array_data_aux['no_activo'] = $(element).context.attributes.name.value;
								array_data[array_data.length] = array_data_aux;
							});

							$('ul[data-vehi='+id_bodega+'] li.active').each(function(index, element) {
								var array_data_aux = [];
								array_data_aux['id_activo'] = $(element).context.attributes.id.value;
								array_data_aux['no_activo'] = $(element).context.attributes.name.value;
								array_data[array_data.length] = array_data_aux;
							});

							array_data_aux[array_data_aux.length] = array_data;
							bodegas_seleccion[id_bodega] = array_data;
						}
					}
				}
			}
        });

		// $("ul.ui-sortable").mousedown(function(e) {
			// // console.log(e);
			// if (e.button == 0){
				// consultarHistorico(e.target.attributes.id.value, e.target.attributes.name.value);
			// }
		// });

		// Se mueven para activos al tiempo entre bodegas
        $("#mover").click(function() {
            var data = [];
            if(!$('#bodegas').val()){
                data['success'] = 0;
                data['msg'] = '<label>Se debe seleccionar la bodega a la cual se desea realizar el movimiento</label>';
                lanzaRespuesta(titulo, data);return false;
            }

            if($('ul.ui-sortable li.active').length == 0){
                data['success'] = 0;
                data['msg'] = '<label>Se debe seleccionar los activos que se desea mover</label>';
                lanzaRespuesta(titulo, data);return false;
            }

            // Capturar informacion para movimiento
            array_movidos = {};var cant = 0;
			array_id_activo = [];array_nom_activo = [];var ind = 0;
            $('ul.ui-sortable').each(function(index, element) {
                var id_bodega = this.id;
                var obj = $(this).find("li.active");

                // Si li esta seleccionado
                if(obj.length > 0){
                    array_movidos[id_bodega] = obj;
                    activo_movido[cant++] = $("#"+id_bodega);
                    array_data_mov['id_origen'] = ($(this).attr('data-id'))?$(this).attr('data-id'):$(this).attr('id');
                    array_data_mov['nom_origen'] = $(this).attr('name');
                    array_data_mov['zona_origen'] = $(this).attr('data-zona');

					$.each(obj, function( id_li, data_li ) {
						// console.log('data_li = ',$(data_li));
						array_id_activo[ind] = $(data_li).context.attributes.id.value;	
						array_nom_activo[ind] = $(data_li).context.attributes.name.value;
						ind++;
					});
                }
            });

			array_data_mov['id_activo'] = array_id_activo;
			array_data_mov['nom_activo'] = array_nom_activo;
            array_data_mov['id_destino'] = $("#bodegas").val();
            array_data_mov['nom_destino'] =  $("ul#"+$("#bodegas").val()).attr('name');
            array_data_mov['zona_destino'] = $("ul#"+$("#bodegas").val()).attr('data-zona');

            // Realizar movimiento
            veces = 1;
            $.each(array_movidos, function( index, value ) {
                // llanta_movida = $("#"+index);
                // console.log('value', value);

				var id_bodega = value.context.attributes["data-vehi"]?value.context.attributes["data-vehi"].value:value.context.attributes.id.value;
				
                // $("#"+index).sortable( "option", "revert", true );
                $(value).appendTo('#'+$('#bodegas').val());
                $(value).removeClass('active');

                var movimiento = 'N';var documentos = [];
                $.each(transaccionesbodegas, function(index1, value1) {
                    if(<?=isset($id_bodega)?$id_bodega:'null'?> == value1.id_bodega1 && $('#bodegas').val() == value1.id_bodega2){
                        // console.log(value1.id_tipo_transaccion+': '+value1.nombre_transaccion);
                        var trans = {'id_tipo_transaccion' : value1.id_tipo_transaccion, 'nombre_transaccion' : value1.nombre_transaccion};
                        documentos[value1.orden_flujo] = trans;
                        movimiento = 'S';
                    }
                });

                // Se realiza el movimiento cuando se recorre todos los activos que desea mover
                if(veces == cant){
                    if(movimiento == 'N'){
                        var data = [];
                        data['success'] = 0;
                        data['msg'] = '<label>Transacción <b><em>'+array_data_mov['nom_origen']+ ' - '+array_data_mov['nom_destino']+'</em></b> no configurada.</label>';
                        lanzaRespuesta(titulo, data);
                        anular(id_bodega);
                    }else{
                        documentos_transaccion = documentos;
                        transaccion_bodegas();
                        $("#CancelarDocumento").attr('onclick', 'anular('+id_bodega+')');
                    }
                }
                veces++;
            });
        });
	});

	$(document).ready(function() {
		let indiceActual = -1; // Índice de la coincidencia actual
		let coincidencias = []; // Lista de coincidencias
		let contenedorInfo = null;

		$(".btnBuscar").on("click keyup", function(event) {
			// console.log($(this));
			let contenedorBuscador = $(this).context.attributes["data-contenedor"].value;
			contenedorInfo = $(this).context.attributes["data-divbusqueda"].value;
			let texto = $('#'+contenedorBuscador+' .buscarTexto').val().trim();
			var data = [];
			if (!texto) {
                data['success'] = 0;
                data['msg'] = '<label>Digite una bodega para buscar</label>';
                $('#loading').addClass('hide');
                lanzaRespuesta(title, data);return false;
			}

			$('#'+$('#'+contenedorInfo+' div.data-tree').attr('id')).jstree(true).search(texto);

			// Reiniciar búsqueda
			$("#"+contenedorInfo).unmark(); // Eliminar resaltados previos
			coincidencias = [];
			indiceActual = -1;

			$("#"+contenedorInfo).mark(texto, {
				className: "resaltado",
				separateWordSearch: false,
				done: function() {
					coincidencias = $("#"+contenedorInfo+" .resaltado");
					if (coincidencias.length > 0) {
						$('#'+contenedorBuscador+' .NroCoincidencias span').html(coincidencias.length);
						avanzarBusqueda(contenedorInfo); // Ir a la primera coincidencia
					} else {
						$('#'+contenedorBuscador+' .NroCoincidencias span').html('0.');
					}
				}
			});
		});

		$(".btnSiguiente").click(function() {
			let contenedorBuscador = $(this).context.attributes["data-contenedor"].value;
			let contenedorInfo = $(this).context.attributes["data-divbusqueda"].value;
			avanzarBusqueda(contenedorInfo);
		});

		function avanzarBusqueda(contenedorInfo) {
			// console.log('contenedorInfo ',contenedorInfo);
			coincidencias = $("#"+contenedorInfo+" .resaltado");

			if (coincidencias.length > 0) {
				$("#"+contenedorInfo+" mark.actual").removeClass("actual"); // Quitar resaltado anterior

				// Avanzar al siguiente índice
				indiceActual = (indiceActual + 1) % coincidencias.length;

				// Marcar la coincidencia actual
				let elemento = $(coincidencias[indiceActual]);
				elemento.addClass("actual");

				// Mover el scroll para centrar la coincidencia
				let contenedor = $("#"+contenedorInfo);
				let posElemento = elemento.position().top + contenedor.scrollTop();

				contenedor.animate({
					scrollTop: posElemento - contenedor.height() / 2
				}, 300);
			}
		}

        $('#arbolBodega').bind('select_node.jstree', function (e, data) {
			// Agregar el texto del nodo a un span (evita duplicados)
			let textoActual = $('span#bodegasSeleccionadas').text();
			if (!textoActual.includes(data.node.text + ', ')) {
				$('span#bodegasSeleccionadas').append(data.node.text + ', ');
			}
        });

		$('#arbolBodega').bind('deselect_node.jstree', function (e, data) {
			// Eliminar el texto del nodo del span
			let textoActual = $('span#bodegasSeleccionadas').text();
			let nuevoTexto = textoActual.replace(data.node.text + ', ', '');
			$('span#bodegasSeleccionadas').text(nuevoTexto);
		});	

		// Cargar el resto de loa activos cuando son mas de los que se muestran por defecto
		$('.bodega').on("scroll", function() {console.log('scroll');
			let element = this;
			if (element.offsetHeight + element.scrollTop >= element.scrollHeight) {
				// console.log("Llegamos al final del bloque");
				cargarMasInfo(this.id, null);
			}

			// if (element.scrollTop == 0){
				// console.log("Llegamos al inicio del bloque");
				// $.each(array_activos_mostrados, function(key_difference, data_difference) {
				// });
			// }
		});

		// Bloquear la rueda del mouse y el touch
		$('.bodega').on('wheel touchmove', function (e) {console.log('wheel touchmove');
		  e.preventDefault();
		});
	});

	var activeRequests = {};
	function cargarActivoBodega(id_estructura_arbol, id_bodega, textActivo){
		// console.log('textActivo ',textActivo);
		// console.log('id_estructura_arbol ',id_estructura_arbol);
		// console.log('id_bodega ', id_bodega);
		// console.log('array_limits_bodega ', array_limits_bodega[id_bodega]);
		// console.log( '======================================');

		// Cancelar la petición anterior si existe
		if (activeRequests[id_bodega]) {
			activeRequests[id_bodega].abort();
			console.log("Petición anterior cancelada para bodega " + id_bodega);
		}

		var icono = '<?=Yii::$app->request->BaseUrl?>'+"/img/application/icono_cargo_ajax.gif";
		$('ul#'+id_bodega+'.bodega').append('<img id="cargabodega'+id_bodega+'" class="classcargabodega" src="'+icono+'">');

		activeRequests[id_bodega] = $.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fconsultaactivosbodega'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data : {
				'id_estructura_arbol': id_estructura_arbol,
				'textActivo': textActivo,
				'limit':  textActivo?null:array_limits_bodega[id_bodega].limit, 
				'offset': textActivo?null:array_limits_bodega[id_bodega].offset,
			},
			success: function (data) {
				// console.log('data ',JSON.parse(data));
				// $('ul#'+id_bodega+'.bodega').html('');

				$.each(JSON.parse(data), function(key, value) {
					// console.log('llantas ',value);
					var li = '';
					$.each(value.llantas, function(key1, value1) {
						// console.log(key1,value1);

						// Verifica si el li con el mismo id ya existe dentro del ul correspondiente
						if ($('ul#'+id_bodega+'.bodega li#'+key1).length === 0) {
							var icono = '<?=Yii::$app->request->BaseUrl?>'+"/uploads/partes/iconos/sin-icono.png";						
							if(value1.icono)
								icono = '<?=Yii::$app->request->BaseUrl?>'+"/uploads/partes/iconos/"+value1.icono;							

							let color = '';
							if(value1.activate == 0){
								// li+='<li id="'+data_difference+'" name="'+array_data_activos_bodegas[id_bodega][data_difference].codigo+'" class="glyphicon" style="background: #840002; color: #FFFFFF" onmousedown = "mostrarMenuSecundario(this)">';
								li+='<li id="'+key1+'" name="'+value1.codigo+'" class="glyphicon" style="background: #840002; color: #FFFFFF" onmousedown = "">';
								li+='<label class="<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['inactividad_activo']?>" style="position: relative; top: 1px; font-size: 25px !important;"></label>';
								li+='<span class="label-llanta" style="color: #FFFFFF"><label>'+value1.codigo+'</label></span>';
								li+='</li>';
							}else{
								if(array_estadocontrolactivos[value1.id_estado_control_activos]){
									color = array_estadocontrolactivos[value1.id_estado_control_activos].color;
								}

								var icono = '<?=Yii::$app->request->BaseUrl?>'+"/uploads/partes/iconos/sin-icono.png";						
								if(value1.icono)
									icono = '<?=Yii::$app->request->BaseUrl?>'+"/uploads/partes/iconos/"+value1.icono;

								li+='<li id="'+key1+'" name="'+value1.codigo+'" class="glyphicon llanta ui-sortable-handle" style="background: '+color+'" onmousedown = "mostrarMenuSecundario(this)">';
								li+='<img class="icono_llanta" src="'+icono+'">',
								li+='<span class="label-llanta">'+value1.codigo+'</span>';

								if(value1.condicion_operacion == 'ES PELIGROSO OPERAR ESTE ACTIVO'){
									li+='<span class="activopeligroso label-llanta glyphicon glyphicon-alert"></span>';
								}

								li+='</li>';
							}
						}
					});
					$('ul#'+id_bodega+'.bodega').append(li);
					$('#Tactivos'+id_bodega).html(value.cant_activos);

					let lista_estados = '';
					$.each(value.array_suma_estado_activos, function(key, value) {
						// console.log(key, value);
						if(value.color)
							lista_estados+= '<span style="padding: 0px 5px; font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.15em) !important; color: #000; border: 1px solid #000; border-radius: 6px;"><span style="color:'+value.color+'; background-color:'+value.color+';">---</span><label> '+value.estado_control_activos+': '+value.cantidad+'</label></span>  ';
						else
							lista_estados+= '<span style="padding: 0px 5px; font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.15em) !important; color: #000; border: 1px solid #000; border-radius: 6px;"><span style="color:'+value.color+'; background-color:'+value.color+';"></span><label> '+value.estado_control_activos+': '+value.cantidad+'</label></span>  ';
					});
					$('#Estadosactivos'+id_bodega).html(lista_estados);

					if(!textActivo){
						array_limits_bodega[id_bodega] = {
							'limit': array_limits_bodega[id_bodega].limit, 
							'offset': array_limits_bodega[id_bodega].offset+<?=$limit?>
						}
					}

					$('[data-toggle="tooltip"]').tooltip();
					$('[data-toggle="popover"]').popover();
				});
				$('ul img#cargabodega'+id_bodega).remove();
			},
			complete: function () {
				$('ul img#cargabodega'+id_bodega).remove();
				delete activeRequests[id_bodega]; // Limpiar después de terminar
			},
			error: function(xhr, status) {
				if (status !== 'abort') {
					console.error("Error en la carga: ", status);
				}
			}
		});
	}

	function template(data) {
		return data.html;
	}

	// Agregar clase active al activo seleccionado
	function seleccionarActivo(id, nam){
		// console.log('li = ' , 'li[name='+nam+'][id='+id+']');
		if($('li[name='+nam+'][id='+id+']').hasClass('active')){
			$('li[name='+nam+'][id='+id+']').removeClass('active');
		}else{
			$('li[name='+nam+'][id='+id+']').addClass('active');
		}

		var array_bodegas_seleccionadas = [];
		$('ul.ui-sortable li.active').each(function(index, element) {
			if($(element).context.parentNode.attributes["data-zona"].value == 'bodega'){
				indice = $(element).context.parentNode.attributes["id"].value;
			}else{
				indice = $(element).context.parentNode.attributes["data-id"].value;
			}

			array_bodegas_seleccionadas[indice] = $(element).context.parentNode.attributes["data-zona"].value;
		});

		var contador = 0;
		$.each(array_bodegas_seleccionadas, function(index, element) {
			if(element){
				contador++;
			}
		});

		if(contador>1){
			var data = [];
			data['success'] = 0;
			data['msg'] = '<label>No se permite seleccionar activos de diferentes bodegas.</label>';
			lanzaRespuesta(titulo, data);
			$('li[name='+nam+'][id='+id+']').removeClass('active');
			return false;
		}

		var array_data = [];var array_data_aux = [];
		// Si el activo seleccionado esta dentro del vehiculo
		if($('li[name='+nam+'][id='+id+']')[0].parentElement.attributes["data-vehi"]){
			var id_bodega = $('li[name='+nam+'][id='+id+']')[0].parentElement.attributes["data-vehi"].value;
				$('ul[data-vehi='+id_bodega+'][data-zona="posicion"] li.active').each(function(index, element) {
					array_data_aux = [];
					array_data_aux['id_activo'] = $(element).context.attributes.id.value;
					array_data_aux['no_activo'] = $(element).context.attributes.name.value;
					array_data[array_data.length] = array_data_aux;
				});
		}else{
			// Si el activo seleccionado esta dentro una bodega
			var id_bodega = $('li[name='+nam+'][id='+id+']')[0].parentElement.attributes.id.value;
			$('ul[id='+id_bodega+'][data-zona="bodega"] li.active').each(function(index, element) {
				array_data_aux = [];
				array_data_aux['id_activo'] = $(element).context.attributes.id.value;
				array_data_aux['no_activo'] = $(element).context.attributes.name.value;
				array_data[array_data.length] = array_data_aux;
			});
		}

		bodegas_seleccion[id_bodega] = array_data;
	}

	$(document).on('hidden.bs.modal', function (event) {// alert('hidden 1')
		if ($('.modal:visible').length) {
			$('body').addClass('modal-open');
		}
	});

	$(document).on('show.bs.modal', '.modal', function (event) {// alert('show 1')
		var zIndex = 1040 + (10 * $('.modal:visible').length);
		$(this).css('z-index', zIndex);
		setTimeout(function() {
			$('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
		}, 0);
	});

	function CreacionTareaMenuSecundario(id_activo, fuente){
		$('#loading').removeClass('hide');	
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Ftareasxtaxonomia'?>',
			type: 'post',
			dataType: "json",
			data: { 'id_activo' : id_activo},
			success: function (data) {
				$('#loading').addClass('hide');
				if(data.success == 0){
					lanzaRespuesta(titulo, data);
					return false;
				}else{
					if(fuente == 'activo'){
						var idactivo = $('ul li#'+id_activo)[0].attributes.name.value;
					}else{
						
						if($('ul.bodega li[id='+id_activo+']')[0])
							var idactivo = $('ul.bodega li[id='+id_activo+']')[0].attributes.name.value;
						
						// Bodegas otros componentes en el activo
						if($('ul.posicion_componente li[id='+id_activo+']')[0])
							var idactivo = $('ul.posicion_componente li[id='+id_activo+']')[0].attributes.name.value;

					}

					var msg = '<label>Solicitud tarea para el activo <em class="text-danger">"'+idactivo+'"</em></label>';
					msg+= "<p><p/>";
					msg+= "<div class='table-responsive' style = 'width:100%'>";
					msg+= "<table style = 'width: 100%'>";
					msg+= "<tr><td><label>Tarea</label><br/><select id='listatareas' name='listatareas' style='width:500px !important'></select></td><td><span class='glyphicon glyphicon-asterisk text-danger' style = 'position: relative;;top:8px;float:right;'></span></td></tr>";
					msg+= "<tr><td><br/></td></tr>";
					msg+= "<tr><td><label>Zona Máquina</label><br/><select id='listazonasmaquina' name='listazonasmaquina' style='width:500px !important'></select></td><td><span class='glyphicon glyphicon-asterisk text-danger' style = 'position: relative;;top:8px;float:right;'></span></td></tr>";
					msg+= "</table>";
					msg+= "</div>";
					msg+= "<div id = 'error' class='alert alert-danger hide'><label style = 'font-size: 0.6em !important'><em>error! se debe elegir la tarea con su respectiva zona de máquina a solicitar.</em></label></div>";

					lanzaConfirmacion(titulo, msg, 'SolicitarTarea('+id_activo+')');

					$.each(data.msg, function (i,v) {
						$("#listatareas").append(new Option(v, i));
					});

					$("#listatareas").select2({
						'placeholder': 'Seleccione ...',
						'allowClear': true,
						'theme': "krajee",
						'size' : 'Select2::SMALL',
					}).on("select2:select", function(e) {
						$('#listazonasmaquina').find('option').remove().end();

						// console.log('data.zonamaquina', data.zonamaquina[e.params.data.id]);
						$.each(data.zonamaquina[e.params.data.id], function (i,v) {
							$("#listazonasmaquina").append(new Option(v, i));
						});
						$("#listazonasmaquina").val('').trigger('change');

						$('#error').addClass('hide');
					}).on("select2:unselect", function(e) {
						$('#listazonasmaquina').find('option').remove().end();
						$('#error').removeClass('hide');
					}).on("select2:opening", function(){
						$("#myModal").removeAttr("tabindex", "-1");
					}).on("select2:close", function(){ 
						$("#myModal").attr("tabindex", "-1");
					});

					$("#listatareas").val('').trigger('change');

					$("#listazonasmaquina").select2({
						'placeholder': 'Seleccione ...',
						'allowClear': true,
						'theme': "krajee",
						'size' : 'Select2::SMALL',
					}).on("select2:select", function(e) {
						$('#error').addClass('hide');
					}).on("select2:unselect", function(e) {
						$('#error').removeClass('hide');
					}).on("select2:opening", function(){
						$("#myModal").removeAttr("tabindex", "-1");
					}).on("select2:close", function(){ 
						$("#myModal").attr("tabindex", "-1");
					});

					$("#listazonasmaquina").val('').trigger('change');
				}
			}
		});
	}

	function SolicitarTarea(id_activo){
		$('#myModal button.okay-button').button('loading');
		if(!$("#listatareas").val()){
			$('#error').removeClass('hide');
			$('#myModal button.okay-button').button('reset');
			// lanzaRespuesta(titulo, data);
			return false;
		}

		if(!$("#listazonasmaquina").val()){
			$('#error').removeClass('hide');
			$('#myModal button.okay-button').button('reset');
			// lanzaRespuesta(titulo, data);
			return false;
		}

		var cadenatareasactivos = {};
		cadenatareasactivos['lista_tareas_activo_'+id_activo] = $("#listatareas").val();

		var cadenatareaszonas = {};
		cadenatareaszonas['lista_tareas_zonas_'+id_activo] = $("#listazonasmaquina").val();

		window.location = 'index.php?r=controlactivos/creartareasactivos&cadenatareasactivos=' + Base64.encode(JSON.stringify(cadenatareasactivos)) +'&cadenatareaszonas='+ Base64.encode(JSON.stringify(cadenatareaszonas)) +'&lista_vehiculos=<?=base64_encode($vehiculo_consultado)?>&lista_bodegas=<?=base64_encode($lista_bodegas)?>';
	}

	// Se consulta informacion de activos hijos montados en el activo padre elegido
	function consultarHistorico(idactivo, codactivo){
		// console.log(idactivo, codactivo)
		$("#historial_movimientos_activos .modal-body #tableinformacionhistoricaactivo, #historial_movimientos_activos .modal-body label#titulo_activo, #historial_movimientos_activos .modal-body button").remove();
		$('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformacionmovimientosactivo'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'id_activo' : idactivo, 'criterio_calculo' : $('#criterio_calculo').val()},
            success: function (data) {
				// console.log(data);

				var tabla_movimientos ='<div class = "col-md-12 col-xs-12"><button type="button" onclick="descargaExcel('+idactivo+', '+"'HM'"+')" class="btn btn-default btn-xs dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Exportar Todo</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button></div>';
				tabla_movimientos+= '<div class = "text-center"><h4><label id = "titulo_activo" data-id = "'+idactivo+'" data-codigo = "'+codactivo+'">Activo '+codactivo+'</label></h4></div><div id = "tableinformacionhistoricaactivo" class = "text-center table-responsive"><table id = "informacionhistoricaactivo" class="table table-bordered table-striped"><thead></thead><tbody></tbody></table></div>';
				$("#historial_movimientos_activos div#updateModalContent").append(tabla_movimientos);

				var array_campos_descartados = [
					// "bodega_destino",
					// "posicion_en_eje",
					// "fecha_creacion",
					"marca_inicial",
					"marca_remanofactura",
					// "Nombre_del_tecnico",
					// "oficio",
					// "presion_actual",
					// "observacion_tarea_mantto",
					// "transaccion",
					// "observacion_transaccion",
					"calidad_repuesto_inicial",
					// "estado_control_activo",
					// "usuario_recibe_id",
					// "tipo_transaccion",
					"id_estructura_activo",
					"motivo_id",
					// "Duración_total_por_cada_vida_en_km",
					// "Duración_total_por_cada_vida_en_días",
					// "mm_desecho",
					// "costo_desecho",
					// "indice_remanofactura",
					"id_detalle_transaccion",
				];

				if(data[0].activo){
					var cad_head = '';
					$.each(data[0], function(key, data1) {
						// console.log(key, $.inArray(key, array_campos_descartados));
						if($.inArray(key, array_campos_descartados)<0){
							cad_head+='<th><label>'+key.replace(/_/g, ' ')+'</label></th>';
						}
					});
					$('#informacionhistoricaactivo thead').html('<tr>'+cad_head+'</tr>');

					var cad_body = '';limite_mostrar = <?=$limite_registros_histotial_mostrar?>;
					$.each(data, function(key, data1) {
						if(key <= limite_mostrar){
							cad_body+='<tr>';
							$.each(data1, function(key2, data2) {
								if($.inArray(key2, array_campos_descartados)<0){									
									if('diferencia_mm'==key2){
										cad_body+='<td>'+(data2 == null?'':parseFloat(data2).toFixed(1))+'</td>';
									}else{
										cad_body+='<td>'+(data2 == null?'':data2)+'</td>';
									}
								}
							});
							cad_body+='</tr>';
							console.log('===================================================')
						}
					});
					$('#informacionhistoricaactivo tbody').html(cad_body);
				}else{
					$('#informacionhistoricaactivo tbody').html('<h1 class="text-center"><span class="label label-info" style="color:#000;"><label><em>No hay historial</em></label></span></h1><br/>');
				}

				$("#historial_movimientos_activos").modal('show');
				$('#loading').addClass('hide');
				$('[data-toggle="tooltip"]').tooltip();
            }
        });
	}

	// Se pintan los activos que faltan de la bodega dada
	function cargarMasInfo(id_bodega, textActivo){
		const lista = JSON.parse(lista_bodegas_seleccionadas);
		// Asegura que id_bodega sea número para comparación correcta
		const idBodegaNum = typeof id_bodega === 'string' ? parseInt(id_bodega) : id_bodega;
		const id_estructura_arbol = Object.entries(lista).find(([_, val]) => val.id_bodega == idBodegaNum)?.[0];
		// console.log('lista_bodegas_seleccionadas ', JSON.parse(lista_bodegas_seleccionadas));
		// console.log('id_bodega ',id_bodega);
		// console.log('id_estructura_arbol', id_estructura_arbol
		cargarActivoBodega(id_estructura_arbol, id_bodega, textActivo);
	}

	function TareaElegida(obj){
		var id_tarea = null;
		if($(obj).is(':checked')){
			var id_orden_trabajo = $(obj).attr('id').split('-')[0];
			var id_tarea = $(obj).attr('id').split('-')[1];
			var tar_pol = $(obj).attr('data-tar_pol');
			var politica = $(obj).attr('data-politica');
		}else{
			// var id_orden_trabajo = null;
			// var id_tarea = null;
			// var tar_pol = null;
			// var politica = null;
		}

		// Si la accion se ejecuta desde el menu secundario CAMBIAR ESTADO EN BODEGA / FECHA ENTREGA
		if($('#myModal #listaestadoactivo').length > 0 && $('#myModal #nro_ot').length > 0){
			$('#myModal #nro_ot').val(id_orden_trabajo);
			$('#cambioPosicion').modal('hide');
		}else{
			// Si la accion se ejecuta desde una transaccion entre bodegas
			cargar_tarea(tar_pol, id_tarea, id_orden_trabajo, politica);
		}
	}

    function anular(obj){
        $.each(activo_movido, function( index, value ) {
            // console.log('value', value);

            if(array_data_mov['zona_origen'] == 'bodega'){
                $('ul[data-find=B-'+value[0].id+']').sortable( "cancel" );
            }else{
				if(array_data_mov['zona_origen'] == 'posicion'){
					if(value[0].attributes["data-vehi"])
						$('ul[data-vehi='+value[0].attributes["data-vehi"].value+']').sortable( "cancel" );
					else
						$(value).sortable( "cancel" );
				}else{
					$(value).sortable( "cancel" );
				}
            }

            // $(this).sortable( "option", "revert", false );
        });
        // console.log(array_data_mov)

		// Quitar activo devuelto
		bodegas_seleccion.splice( obj , 1 );

        $("#Tactivos"+array_data_mov['id_origen']).html($("#"+array_data_mov['id_origen']+' li').length);
        $("#Tactivos"+array_data_mov['id_destino']).html($("#"+array_data_mov['id_destino']+' li').length);

        $('#cambioPosicion').modal('hide');
        $('#bodegas').val('').trigger('change');
        array_data_mov = [];
    }

    function transaccion_bodegas(){
        // console.log('transaccion_bodegas-bodegas_seleccion', bodegas_seleccion);
        // console.log('transaccion_bodegas-activo_movido', activo_movido);
        // console.log('transaccion_bodegas-array_data_mov', array_data_mov); // return false;

		setTimeout(function(){ $('#loading').removeClass('hide'); }, 1);

        if(array_data_mov['zona_origen'] == 'bodega' && array_data_mov['zona_destino'] == 'posicion')
			array_data_mov['consultar'] = 'estructura';

		// Capturar informacion de los activos movidos
        array_data_activo = {};
        $.each(bodegas_seleccion, function( index_activo, data_activo ) {
			if(data_activo != undefined){
				$.each(data_activo, function( index, data ) {
					// console.log('id_activo = ', data.id_activo, 'no_activo = ', data.no_activo);
					// console.log('no_activo = ', data.no_activo);
					array_data_activo[index]  = {
						// bodega : array_data_mov['nom_activo'],
						idactivo : data.id_activo,
						nomactivo : data.no_activo
					};
				});
			}
        });
		// console.log('array_data_activo = ', array_data_activo);
		array_data_mov['nom_activo'] = array_data_activo;


        $('#myModal').modal('hide');
        $("#formato_transacciones").modal('show');

        $("#Tactivos"+array_data_mov['id_origen']).html($("#"+array_data_mov['id_origen']+' li').length);
        $("#Tactivos"+array_data_mov['id_destino']).html($("#"+array_data_mov['id_destino']+' li').length);

		// Si la bodega destino es el vehiculo
		if(array_data_mov['zona_origen'] == 'posicion'){
			array_data_mov['nom_origen'] = 'Configuración ejes';
		}

        titulo_movimiento = '';
        $.each(array_data_mov.nom_activo, function( index, value ) {
			titulo_movimiento = "<em class='text-danger'>Se moverá <b>"+value['nomactivo']+"</b> de <b>"+array_data_mov['nom_origen']+"</b> a <b>"+array_data_mov['nom_destino']+"</b></em>";
		});

        if(Object.keys(array_data_mov.nom_activo).length > 1){
			titulo_movimiento = "<em class='text-danger'>Se moverá <b>varios activos</b> de <b>"+array_data_mov['nom_origen']+"</b> a <b>"+array_data_mov['nom_destino']+"</b></em>";
		}

		// console.log('array_data_mov = ', array_data_mov);
		// return false;

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fformatos'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {
                'd' : documentos_transaccion,
                'v' : $("#lista_vehiculos option:selected").text(),
                'a' : array_data_mov['nom_activo'],
                'bo' : {'id' : array_data_mov['id_origen'], 'nombre': array_data_mov['nom_origen']},
                'bd' : {'id' : array_data_mov['id_destino'], 'nombre': array_data_mov['nom_destino']},
                'zonas' : {'zo' : array_data_mov['zona_origen'], 'zd': array_data_mov['zona_destino']},
				'id_v': $("#lista_vehiculos option:selected").val()
            },
            success: function (data) {
                $('#formato_transacciones > div > div > div.modal-footer').append("<div id='ModalContent'></div>");
                $('#formato_transacciones').modal('show').find('#ModalContent').html(data);
                $('#formato_transacciones > div > div > div.modal-body').remove();
                $('#formato_transacciones > div > div > div.modal-header').remove();
                $('#titulo_formato_documentos').html(titulo_movimiento);				
				setTimeout(function(){ $('#loading').addClass('hide'); }, 1);
				
            }
        });
    }

    function transaccion_posiciones(){
        // console.log(array_data_mov);
        if(array_data_mov['nom_origen'] == 'PISO')
            array_data_mov['nom_origen'] = $('#bodAux').html();
        if(array_data_mov['nom_destino'] == 'PISO')
            array_data_mov['nom_destino'] = $('#bodAux').html();

        if(array_data_mov['id_origen'] ==  <?=Yii::$app->params['bodega_transito_taller']['id_bodega']?> || 
            (array_data_mov['zona_origen'] == 'posicion' && array_data_mov['zona_destino'] == 'posicion' && array_data_mov['id_destino'] != <?=Yii::$app->params['bodega_transito_taller']['id_bodega']?>)
        )
			array_data_mov['consultar'] = 'estructura';

		filtrar_otxactivo();

		// console.log(array_data_mov);
		// $("#btnGuardarTarea").val('movimiento');
		$('#cambioPosicion').attr("data-form", "movimiento");
		
        $("#cambioPosicion").modal('show');
        $('#titulo_cambio_posicion').html('<em class="text-danger">Se moverá el activo <b>'+array_data_mov['nom_activo']+'</b> de <b>'+array_data_mov['nom_origen']+'</b> a <b>'+array_data_mov['nom_destino']+'</b></em>');

		// console.log('array_data_mov', array_data_mov);
        borrarDatosOT();
	}

    function filtrarInBodega(lista) {
        // Declare variables
        var input, filter, ul, li, a, i, txtValue;
        input = document.getElementById("myInput"+lista);
        filter = input.value.toUpperCase();
        // ul = document.getElementById(lista);
        ul = $('[data-find=B-'+lista+']')[0];
        li = ul.getElementsByTagName('li');

        // Loop through all list items, and hide those who don't match the search query
        for (i = 0; i < li.length; i++) {
            a = li[i].getElementsByTagName("span")[0];
            txtValue = a.textContent || a.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                // li[i].style.display = "";
				$('ul[data-find=B-'+lista+'] li#'+li[i].id).removeClass('hide');
            } else {
                // li[i].style.display = "none";
				$('ul[data-find=B-'+lista+'] li#'+li[i].id).addClass('hide');
            }
        }

		// Si no encuentra en los activos cargador, realiza la busqueda en la bd
		if(/*filter &&*/ $('#'+lista+' li:not(.hide)').length == 0){
			console.log('entra filter');
			cargarMasInfo(lista, filter.trim());
		}
    }

	function filtrar_otxactivo(idactivo=null){
		$("#Tdata thead").html('');
		$("#Tdata tbody").html('');
		
		// console.log('array_data_mov', array_data_mov['id_activo']);

		if(idactivo){
			array_data_mov['id_activo'] = idactivo
		}

        // Informacion taxonomia tarea
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fconsultaots'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'id_activo': array_data_mov['id_activo']},
            success: function (data) {
				
				var string_thead = '';
				string_thead+= '<tr>';
				string_thead+= '<th class="text-center"><label>Orden Trabajo</label></th>';
				string_thead+= '<th class="text-center"><label>Estado</label></th>';
				string_thead+= '<th class="text-center"><label>Tareas</label></th>';
				string_thead+= '</tr>';
				string_thead+= '';
				$("#Tdata thead").append(string_thead);

				var string_orden = '';
				$.each(data, function( id_orden, value ) {
					var string_tarea = '';
					$.each(value['id_tarea'], function( id_tarea, tarea ) {
						string_tarea+= '<input type="radio" name="radioTarea" id="'+id_orden+'-'+id_tarea+'" data-tar_pol = "'+value['id_tarea_politica'][id_tarea]+'" data-politica = "'+value['politica_manto']+'" class="claseTarea" onclick="TareaElegida(this)" value = "'+id_tarea+'"> <span> <b><em>Nombre:</em></b> '+tarea+' <b><em> Activo:</em></b> '+value['codigo_activo']+'</span><br/>';
					});
					string_orden+= '<tr id="Ot-'+id_orden+'" style="">';
					string_orden+= '<td>'+id_orden+'</td>';
					string_orden+= '<td>'+value['estado_orden_trabajo']+'</td>';
					string_orden+= '<td class="Clasetareas">'+string_tarea+'</td>';
					string_orden+= '</tr>';
				});

				if(!string_orden)
					string_orden = '<tr style="font-size: 0.8em"><td>Sin Ordenes Trabajo</td></tr>';

				$("#Tdata tbody").append(string_orden);
            }
        });

        // $.each(ordenes_vehiculo_consultado, function( id_orden, value ) {
			// if(value['id_activo'] == array_data_mov['id_activo']){
				// var string_tarea = '';
				// $.each(value['id_tarea'], function( id_tarea, tarea ) {
					// string_tarea+= '<input type="radio" name="radioTarea" id="'+id_orden+'-'+id_tarea+'" data-tar_pol = "'+value['id_tarea_politica'][id_tarea]+'" data-politica = "'+value['politica_manto']+'" class="claseTarea" onclick="TareaElegida(this)" value = "'+id_tarea+'"> '+tarea+'<br/>';
				// });
				// var string_orden = '<tr><tr id="Ot-'+id_orden+'" style="font-size: 0.8em"><td width="100px" class="text-center" style="vertical-align: middle;">'+id_orden+'</td><td width="1005px" class="Clasetareas">'+string_tarea+'</td></tr>';		
				// $("#Tdata tbody").append(string_orden);
			// }
        // });
	}

	function filtrar_novedadesxactivo(idactivo=null){
		$("#Tdata thead").html('');
		$("#Tdata tbody").html('');
		
		if(idactivo){
			array_data_mov['id_activo'] = idactivo
		}

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fconsultanov'?>',
			type: 'post',
			// dataType: "html",
			dataType: "json",
			async: true,
			data: {'id_activo': array_data_mov['id_activo']},
			success: function (data) {
				var string_thead = '';
				string_thead+= '<tr>';
				string_thead+= '<th class="text-center"><label>Nro Novedad</label></th>';
				string_thead+= '<th class="text-center"><label>Estado</label></th>';
				string_thead+= '<th class="text-center"><label>Novedad</label></th>';
				string_thead+= '<th class="text-center"><label>Tareas solicitadas asociadas</label></th>';

				string_thead+= '<th class="text-center"></th>';

				string_thead+= '</tr>';
				string_thead+= '';
				$("#Tdata thead").append(string_thead);

				var string_novedad = '';
				$.each(data, function( nro_novedad, value ) {
					string_novedad+= '<tr id="Ot-'+nro_novedad+'" style="">';
					string_novedad+= '<td>'+nro_novedad+'</td>';
					string_novedad+= '<td>'+value.estado+'</td>';
					string_novedad+= '<td>'+value.novedad+'</td>';

					string_novedad+= '<td><ul>';
					if(value.tareas){
						console.log(value.tareas);
						$.each(value.tareas, function( idt, valt ) {
							console.log(idt, valt);
							string_novedad+='<li><b>'+idt+'</b> - '+valt+'</li>';
						});
					}
					string_novedad+= '</ul></td>';

					string_novedad+= '<td><input type="radio" name="radioTarea" id="'+nro_novedad+'" data-tar_pol = "" data-politica = "" class="claseTarea" onclick="NovedadElegida(this)" value = "'+nro_novedad+'"></td>';
					string_novedad+= '</tr>';
				});
				if(!string_novedad)
					string_novedad = '<tr style="font-size: 0.8em"><td>Sin Novedades</td></tr>';

				// // Se agrupa la informacion por novedades
				// var groupedData = {};
				// $.each(data, function(key, value) {
					// var nroNovedad = value.nro_novedad ? value.nro_novedad : "SIN_NOVEDAD";
					
					// if (!groupedData[nroNovedad]) {
						// groupedData[nroNovedad] = {
							// tareas: [],
							// novedad: value.novedad,
							// estado: value.estado_orden_trabajo,
							// estado_novedad: value.estado_novedad,
						// };
					// }

					// $.each(value.id_tarea, function(taskId, taskDescription) {
						// groupedData[nroNovedad].tareas.push({
							// tarea_id: taskId,
							// descripcion: taskDescription
						// });
					// });
				// });

	// // console.log(data);
	// // console.log(groupedData);

				// var string_novedad = '';
				// $.each(groupedData, function( nro_novedad, value ) {
					// // console.log(nro_novedad, value['novedad']);
					// if(value['novedad']){
						// var string_tarea = '';
						// $.each(value['tareas'], function( id_tarea, tarea ) {
							// string_tarea+= '<p><span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span> <b><em>tarea solicitada: </em></b><span>'+tarea['tarea_id']+' <b><em>Nombre: </em></b> '+tarea['descripcion']+'</span><p/>';
						// });
						// string_novedad+= '<tr id="Ot-'+nro_novedad+'" style="">';
						// string_novedad+= '<td>'+nro_novedad+'</td>';
						// string_novedad+= '<td>'+value['estado_novedad']+'</td>';
						// string_novedad+= '<td>'+value['novedad']+'</td>';
						// string_novedad+= '<td>'+string_tarea+'</td>';
						// string_novedad+= '<td><input type="radio" name="radioTarea" id="'+nro_novedad+'" data-tar_pol = "" data-politica = "" class="claseTarea" onclick="NovedadElegida(this)" value = "'+nro_novedad+'"></td>';
						// string_novedad+= '</tr>';
					// }
				// });
				// if(!string_novedad)
					// string_novedad = '<tr style="font-size: 0.8em"><td>Sin Novedades</td></tr>';

				$("#Tdata tbody").append(string_novedad);
			}
		});
	}

	function NovedadElegida(obj){
		$("#cambioPosicion").modal('hide');
		$('input[name=nro_novedad]').val(obj.id);
	}

	function cargar_tarea(tar_pol, idtarea, id_orden_trabajo, politica){
		setTimeout(function(){ $("#loading").removeClass("hide") }, 30);

        // Poner modal de confirmación al frente del modal cambioPosicion
        $('#myModal:last').css('zIndex',1051);
        $('#visor_archivo_complementaria:last').css('zIndex',1051);

        // Informacion taxonomia tarea
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformaciontaxonomiatarea'?>',
            type: 'post',
            // dataType: "html",
            async: true,
            data: {'id_orden_trabajo': id_orden_trabajo, 'tar_pol' : tar_pol},
            success: function (data) {
                $('#InformacionTaxonomia').html(data);
            }
        });

		// Informacion tarea
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformaciontarea'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'id_orden_trabajo': id_orden_trabajo, 'id_tarea' : idtarea},
			success: function (data) {
				$('#InformacionTarea').html(data);
			}
		});

        // Informacion empleados
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionempleado'?>',
            type: 'post',
            // dataType: "html",
            async: true,
            data: {'idtarea': idtarea, 'proceso' : proceso},
            success: function (data) {
                $('#InformacionEmpleados').html(data);
            }
        });

        // Lista Empleados
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fagregarempleado'?>',
            type: 'post',
            // dataType: "html",
            async: true,
            data: {'id_orden_trabajo': id_orden_trabajo, 'id_tarea' : idtarea},
            success: function (data) {
                $('#AgregarEmpleados').html(data);
            }
        });

        // Informacion partes
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionpartes'?>',
            type: 'post',
            // dataType: "html",
            async: true,
            data: {'idtarea': idtarea, 'tar_pol' : tar_pol, 'proceso' : proceso},
            success: function (data) {
                $('#InformacionPartes').html(data);
            }
        });

        // Lista partes
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fagregarparte'?>',
            type: 'post',
            // dataType: "html",
            async: true,
            data: {'id_orden_trabajo': id_orden_trabajo, 'id_tarea' : idtarea},
            success: function (data) {
                $('#AgregarPartes').html(data);
            }
        });

        // Informacion herramientas
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionherramientas'?>',
            type: 'post',
            // dataType: "html",
            async: true,
            data: {'idtarea': idtarea, 'tar_pol' : tar_pol, 'proceso' : proceso},
            success: function (data) {
                $('#InformacionHerramientas').html(data);
            }
        });

        // Lista herramientas
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fagregarherramienta'?>',
            type: 'post',
            // dataType: "html",
            async: true,
            data: {'id_orden_trabajo': id_orden_trabajo, 'id_tarea' : idtarea},
            success: function (data) {
                $('#AgregarHerramientas').html(data);
            }
        }); 
        // console.log('array_data_mov', array_data_mov);

		// Informacion complementaria
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacioncomplementaria'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'idtarea': idtarea, 'tar_pol' : tar_pol, 'array_data_mov' : JSON.stringify(Object.assign({}, array_data_mov))},
			success: function (data) {
				$('#InformacionComplementaria').html(data);
				$('#loading').addClass('hide');
			}
		});

		// Informacion evidencias
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionevidencias'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'idtarea' : idtarea, 'proceso' : proceso, 'permisos' : '<?=json_encode($permisos)?>'},
			success: function (data) {
				$('#InformacionEvidencias').html(data);
			}
		});

		// Informacion monitoreo
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Finformacionmonitoreotarea'?>',
			type: 'post',
			// dataType: "html",
			async: true,
			data: {'idtarea':idtarea, 'proceso' : proceso},
			success: function (data) {
                if(!data){
                    $('.informacionMonitoreo').addClass('hide');
                    $('#errormonitoreocondicion').addClass('hide');
                }else{
                    $('.informacionMonitoreo').removeClass('hide');
                    $('#AgregarMonitoreo').html(data);
					
					if(!$('#nombre_monitoreo').html())
						$('#errormonitoreocondicion').removeClass('hide');
                }
			}
		});
	}

    function borrarDatosOT(){
        $("#InformacionTaxonomia").html("");
        $("#InformacionTarea").html("");
        $("#InformacionEmpleados").html("");
        $("#AgregarEmpleados").html("");
        $("#InformacionPartes").html("");
        $("#AgregarPartes").html("");
        $("#InformacionHerramientas").html("");
        $("#AgregarHerramientas").html("");
        $("#InformacionComplementaria").html("");
        $("#InformacionEvidencias").html("");
        $("#AgregarMonitoreo").html("");
    }

	var array_empleados = [];
	var array_partes = [];
	var array_herramientas = [];
	var array_complementaria = [];
	var array_monitoreo = [];
	function guardarTarea(){
		// Si se carga desde el modulo control activos
		$('#cambioPosicion:last').css('zIndex', 1049);
		$('#myModal:last').css('zIndex', 1051);
			
		var $btn = $('#btnGuardarTarea').button('loading');
		$('#loading').removeClass('hide');
		// console.log('lista_empleados_agregados', lista_empleados_agregados);
		// console.log('lista_partes_agregadas', lista_partes_agregadas);
		// console.log('lista_herramientas_agregadas', lista_herramientas_agregadas);

		// Capturar empleados que estan en la tabla del bloque tarea
		var data = [];
		array_empleados = [];
        $("#TbEmpleados > tbody > tr").each(function(){
			var array_aux = [];
			array_aux['id_empleado'] = this.id;

			if(proceso == 'planeacion'){
				array_aux['tiempo_planeacion'] = $('#tiempo_planeacion_'+this.id).val();
			}else{
				array_aux['tiempo_planeacion'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['tiempo_planeacion']:0;
			}
			
			if(proceso == 'programacion'){
				array_aux['tiempo_programacion'] = $('#tiempo_programacion_'+this.id).val();
			}else{
				array_aux['tiempo_programacion'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['tiempo_programacion']:0;
			}

			if(proceso == 'ejecucion'){
				array_aux['tiempo_ejecucion'] = $('#tiempo_ejecucion_'+this.id).val();
			}else{
				array_aux['tiempo_ejecucion'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['tiempo_ejecucion']:0;
			}
	
			if(proceso == 'cierre'){
				array_aux['tiempo_cierre'] = $('#tiempo_cierre_'+this.id).val();
			}else{
				array_aux['tiempo_cierre'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['tiempo_cierre']:0;
			}

			array_aux['aprobado'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_empleados_agregados[this.id]?lista_empleados_agregados[this.id]['proceso']:proceso;
			array_empleados[this.id] = array_aux;
        });

		// Capturar nuevos empleados para asociar a la tarea
		for(var e = 0; e < <?=Yii::$app->params['empleadosxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_empleado-'+e).val()){
				// Verificar que no este incluido en la tabla del bloque tarea
				if(array_empleados[$('#id_empleado-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>El empleado <em class = "text-danger">'+$("#id_empleado-"+e+" option:selected" ).text()+'</em> ya está asignado a la tarea.</label>';
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['empleadosxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['tiempo_planeacion'] = (proceso == 'planeacion')?$('#tiempo-'+e).val():'0.00';
					array_aux['tiempo_programacion'] = (proceso == 'programacion')?$('#tiempo-'+e).val():'0.00';
					array_aux['tiempo_ejecucion'] = (proceso == 'ejecucion')?$('#tiempo-'+e).val():'0.00';
					array_aux['tiempo_cierre'] = (proceso == 'cierre')?$('#tiempo-'+e).val():'0.00';

					if(typeof lista_empleados_agregados !== "undefined" && lista_empleados_agregados[$('#id_empleado-'+e).val()]){
						array_aux['aprobado'] = lista_empleados_agregados[$('#id_empleado-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}

					array_empleados[$('#id_empleado-'+e).val()] = array_aux;
				}
			}
		}

		array_partes = [];
        $("#TbPartes > tbody > tr").each(function(){
			var array_aux = [];
			if(proceso == 'planeacion'){
				array_aux['cantidad_planeacion'] = $('#cantidad_planeacion_'+this.id).val();
			}else{
				array_aux['cantidad_planeacion'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['cantidad_planeacion']:0;
			}

			if(proceso == 'programacion'){
				array_aux['cantidad_programacion'] = $('#cantidad_programacion_'+this.id).val();
			}else{
				array_aux['cantidad_programacion'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['cantidad_programacion']:0;
			}
			
			if(proceso == 'ejecucion'){
				array_aux['cantidad_ejecucion'] = $('#cantidad_ejecucion_'+this.id).val();
			}else{
				array_aux['cantidad_ejecucion'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['cantidad_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['cantidad_cierre'] = $('#cantidad_cierre_'+this.id).val();
			}else{
				array_aux['cantidad_cierre'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['cantidad_cierre']:0;
			}

			array_aux['aprobado'] = lista_partes_agregadas[this.id]?lista_partes_agregadas[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_partes_agregadas[this.id]['proceso']?lista_partes_agregadas[this.id]['proceso']:proceso;
			array_partes[this.id] = array_aux;
        });
		for(var e = 0; e < <?=Yii::$app->params['partesxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_parte-'+e).val()){
				if(array_partes[$('#id_parte-'+e).val()]) {
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La parte <em class = "text-danger">'+$("#id_parte-"+e+" option:selected" ).text()+'</em> ya está asignada a la tarea.</label>';          
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['partesxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidad-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidad-'+e).val():'0';			

					if(typeof lista_partes_agregadas !== "undefined" && lista_partes_agregadas[$('#id_parte-'+e).val()]){
						array_aux['aprobado'] = lista_partes_agregadas[$('#id_parte-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}

					array_partes[$('#id_parte-'+e).val()] = array_aux;
				}
			}
		}

		array_herramientas = [];
        $("#TbHerramientas > tbody > tr").each(function(){
			var array_aux = [];
			if(proceso == 'planeacion'){
				array_aux['cantidad_planeacion'] = $('#cantidad_planeacion_'+this.id).val();
			}else{
				array_aux['cantidad_planeacion'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['cantidad_planeacion']:0;
			}

			if(proceso == 'programacion'){
				array_aux['cantidad_programacion'] = $('#cantidad_programacion_'+this.id).val();
			}else{
				array_aux['cantidad_programacion'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['cantidad_programacion']:0;
			}
			
			if(proceso == 'ejecucion'){
				array_aux['cantidad_ejecucion'] = $('#cantidad_ejecucion_'+this.id).val();
			}else{
				array_aux['cantidad_ejecucion'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['cantidad_ejecucion']:0;
			}

			if(proceso == 'cierre'){
				array_aux['cantidad_cierre'] = $('#cantidad_cierre_'+this.id).val();
			}else{
				array_aux['cantidad_cierre'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['cantidad_cierre']:0;
			}		

			array_aux['aprobado'] = lista_herramientas_agregadas[this.id]?lista_herramientas_agregadas[this.id]['aprobado']:0;
			array_aux['proceso'] = lista_herramientas_agregadas[this.id]['proceso']?lista_herramientas_agregadas[this.id]['proceso']:proceso;
			array_herramientas[this.id] = array_aux;
        });
		for(var e = 0; e < <?=Yii::$app->params['herramientasxtarea']?>; e++) {
			var array_aux = [];
			if($('#id_herramienta-'+e).val()){
				if(array_herramientas[$('#id_herramienta-'+e).val()]) {
					// console.log("is in array "+$('#id_parte-'+e).val());
					$("#loading").addClass("hide");
					data['success'] = 0;
					data['msg'] = '<label>La herramienta <em class = "text-danger">'+$("#id_herramienta-"+e+" option:selected" ).text()+'</em> ya está asignada a la tarea.</label>';          
					event.preventDefault();
					$btn.button('reset');
					lanzaRespuesta(titulo, data);return false;
					e = <?=Yii::$app->params['partesxtarea']?> + 1;
				} else {
					array_aux['proceso'] = proceso;
					array_aux['cantidad_planeacion'] = (proceso == 'planeacion')?$('#cantidadH-'+e).val():'0';
					array_aux['cantidad_programacion'] = (proceso == 'programacion')?$('#cantidadH-'+e).val():'0';
					array_aux['cantidad_ejecucion'] = (proceso == 'ejecucion')?$('#cantidadH-'+e).val():'0';
					array_aux['cantidad_cierre'] = (proceso == 'cierre')?$('#cantidadH-'+e).val():'0';
					
					if(typeof lista_herramientas_agregadas !== "undefined" && lista_herramientas_agregadas[$('#id_herramienta-'+e).val()]){
						array_aux['aprobado'] = lista_herramientas_agregadas[$('#id_herramienta-'+e).val()]['aprobado'];
					}else{
						array_aux['aprobado'] = <?=Yii::$app->params['etapas_sistema']['cierre']['aprobacion_recursos']?>;
					}

					array_herramientas[$('#id_herramienta-'+e).val()] = array_aux;
				}
			}
		}

		datos_completos = 'S';
		$(".requeridoComplementaria").each(function() {
			if(!$(this).val()){
				datos_completos = 'N';
			}
		});
		if(datos_completos == 'N'){
			data['success'] = 0;     
			data['msg'] = '<label>Complete la información complementaria de la tarea</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo, data);return false;
		}
		array_complementaria = [];
		$("div#InformacionComplementaria").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON')
				array_complementaria[array_complementaria.length] = $(this).attr('id')+' => '+$(this).val();
		});

		array_monitoreo = [];
		$("div#AgregarMonitoreo").find(':input').each(function() {
			if($(this).attr('id') && $(this)[0].tagName != 'BUTTON')
				array_monitoreo[array_monitoreo.length] = $(this).attr('id')+' => '+$(this).val();
		});

		var array_data = array_empleados;
		array_empleados = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_empleados[array_empleados.length] = index+';'+value.tiempo_planeacion+';'+value.tiempo_programacion+';'+value.tiempo_ejecucion+';'+value.tiempo_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		var array_data = Object.assign({}, array_partes);
		array_partes = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_partes[array_partes.length] = index+';'+value.cantidad_planeacion+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+value.cantidad_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		var array_data = array_herramientas;
		array_herramientas = [];
		$.each(array_data, function( index, value ) {
			if(value){
				array_herramientas[array_herramientas.length] = index+';'+value.cantidad_planeacion+';'+value.cantidad_programacion+';'+value.cantidad_ejecucion+';'+value.cantidad_cierre+';'+value.aprobado+';'+value.proceso;
			}
		});

		// Validar fechas y variable de control tarea
		var valido = 'S';
		$("#InformacionTarea input").each(function(){
			if(!$(this).val()){
				$('#cambioPosicion:last').css('zIndex',1049);
				$('#myModal:last').css('zIndex',1051);

				$("#loading").addClass("hide");
				data['success'] = 0;				
				data['msg'] = '<label>Las fechas y valor variable de control para la tarea son datos obligatorios.</label>';
				$btn.button('reset');
				lanzaRespuesta(titulo, data);return false;
			}
		});

		// fecha inicio no puede ser menor a la fecha final
		if(diasEntreFechas($('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val())<0){
			$('#cambioPosicion:last').css('zIndex',1049);
			$('#myModal:last').css('zIndex',1051);

			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin <em>'+$('#fecha_final_tarea').val()+'</em> para la tarea, es menor a la fecha inicio <em>('+$('#fecha_inicio_tarea').val()+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		if(!$('#valor_variable_tarea').length){
			$('#cambioPosicion:last').css('zIndex',1049);
			$('#myModal:last').css('zIndex',1051);

			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>la tarea no tiene variable de control asociada.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		if(parseFloat(valor_limite_varctrl) < parseFloat($('#valor_variable_tarea').val().replace(/,/g, ''))){
			$('#cambioPosicion:last').css('zIndex',1049);
			$('#myModal:last').css('zIndex',1051);

			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>El valor dado a <em>'+nombre_variable+'</em> para la tarea, es mayor al máximo permitido <em>('+valor_limite_varctrl+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// fecha digitada no puede ser mayor a hoy
		if(diasEntreFechas($('#fecha_final_tarea').val(), ahora())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin dada <em>'+$('#fecha_final_tarea').val()+'</em> para la tarea, es mayor que hoy.</label>';
			$btn.button('reset');

			$('#cambioPosicion:last').css('zIndex',1049);
			$('#myModal:last').css('zIndex',1051);

			lanzaRespuesta(titulo, data);return false;
		}

		// fecha digitada no puede ser menor a la última ejecución
		if(diasEntreFechas(fecha_ultima_ejecucion, $('#fecha_final_tarea').val())<0){
			$('#cambioPosicion:last').css('zIndex',1049);
			$('#myModal:last').css('zIndex',1051);
			
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin dada <em>'+$('#fecha_final_tarea').val()+'</em> para la tarea, es menor a la última ejecución <em>('+fecha_ultima_ejecucion+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// valor variable digitada no puede ser menor a la última ejecución
		if(parseFloat(valor_ultima_ejecucion) > parseFloat($('#valor_variable_tarea').val().replace(/,/g, ''))){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>El valor dado a <em>'+nombre_variable+'</em> para la tarea, es menor a la última ejecución <em>('+valor_ultima_ejecucion+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

		// Validar que la tarea tenga empleados
		if(array_empleados.length == 0){
			valido = 'N';
			data['msg'] = '<label>Se debe asignar minímo un empleado a la tarea.</label>';
		}
	
		if(valido == 'N'){
			$('#cambioPosicion:last').css('zIndex',1049);
			$('#myModal:last').css('zIndex',1051);

			$("#loading").addClass("hide");
			data['success'] = 0;
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
		}

        //Se valida que se suban los documentos que se han agregado al campo archivos
        var msg = validarFileInput();
        if(msg !=''){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>'+msg+' a la tarea y orden de trabajo.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo, data);return false;
        }

		var duracion = parseFloat($('#valor_variable_tarea').val().replace(/,/g, '')) - parseFloat(valor_ultima_ejecucion);
		if(parseFloat(duracion)<parseFloat(frecuencia_tarea)){
			$('#cambioPosicion:last').css('zIndex',1049);
			$('#myModal:last').css('zIndex',1051);

			$("#loading").addClass("hide");
			var rendimiento = Math.round((parseFloat(duracion)*100)/parseFloat(frecuencia_tarea))+"%";
			// alert(frecuencia_tarea);alert(duracion); alert(rendimiento);
			lanzaConfirmacion(titulo,'<label>Esta cerrando la tarea con <em>'+duracion+' '+nombre_variable+'</em>. La frecuencia es de <em>'+frecuencia_tarea+'</em>.<br>¿Desea continuar?</label>', 'confirmarTarea()');
			$("#BtnCerrar").attr('onclick', 'reset()');
			// $('#myModal:last').css('zIndex',1051);
		}else{
			setTimeout(function(){ guardar($btn, $('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val(), $("div#InformacionTarea div#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_tarea').val(), 'TAREA', array_empleados, array_partes, array_herramientas, array_complementaria, array_monitoreo) }, 3);	
		}
	}

	function confirmarTarea(){
		var $btn = $('#btnGuardarTarea').button('loading');
		guardar($btn, $('#fecha_inicio_tarea').val(), $('#fecha_final_tarea').val(), $("div#InformacionTarea div#var_ctrl").attr('name').replace('var_ctrl-',''), $('#valor_variable_tarea').val(), 'TAREA', array_empleados, array_partes, array_herramientas, array_complementaria, array_monitoreo);
	}

	function guardar($btn, fecha_inicio, fecha_final, id_variable, valor_variable, bloque, array_empleados = null, array_partes = null, array_herramientas = null, array_complementaria = null, array_monitoreo = null){
		// console.log('array_empleados', array_empleados);
		// console.log('array_partes', array_partes);
		// console.log('array_herramientas', array_herramientas);
		// console.log('array_complementaria', array_complementaria);
		// console.log('array_data_mov', array_data_mov);	
		// return false;
		$('#loading').removeClass('hide');

		var tar_pol = null;var id_orden_trabajo = null;
		$('input[name=radioTarea]:checked').each(function() {
			id_orden_trabajo = $(this).attr('id').split('-')[0];
			idtarea = $(this).attr('id').split('-')[1];
			tar_pol = $(this).attr('data-tar_pol')
		});

		var data_file = new FormData();
		if(bloque == 'TAREA'){
			if(typeof $('input[type=file][id=evidencia]')[0] !== "undefined"){
				jQuery.each($('input[type=file][id=evidencia]')[0].files, function(i, file) {
					data_file.append('soporte_'+i, file);
				});
			}
		}

		data_file.append('proceso', proceso);
		data_file.append('bloque', bloque);
		data_file.append('id_orden_trabajo', id_orden_trabajo);
		data_file.append('idtarea', idtarea);
		data_file.append('fecha_inicio', fecha_inicio);
		data_file.append('fecha_final', fecha_final);
		data_file.append('id_variable', id_variable);
		data_file.append('valor_variable', valor_variable);
		data_file.append('array_empleados', array_empleados);
		data_file.append('array_partes', array_partes);
		data_file.append('array_herramientas', array_herramientas);
		data_file.append('array_complementaria', array_complementaria.join('<||>'));
		data_file.append('array_monitoreo', array_monitoreo.join('<||>'));		
		data_file.append('movimiento', JSON.stringify(Object.assign({}, array_data_mov)));

		// Si se diligencia la ot desde el documento de transaccion.
		if($('#cambioPosicion').attr('data-form') == 'documento'){
			$("#nro_ot-hide").val('');
			var array_data_ot = {};
			array_data_ot['proceso'] = proceso;
			array_data_ot['id_orden'] = id_orden_trabajo;
			array_data_ot['bloque'] = bloque;
			array_data_ot['idtarea']=  idtarea;
			array_data_ot['fecha_inicio'] = fecha_inicio;			
			array_data_ot['fecha_final'] = fecha_final;
			array_data_ot['id_variable_control'] = id_variable;
			array_data_ot['valor_variable'] = valor_variable;
			array_data_ot['array_empleados'] = array_empleados.join(',');
			array_data_ot['array_partes'] = array_partes.join(',');
			array_data_ot['array_herramientas'] = array_herramientas.join(',');
			array_data_ot['array_complementaria'] = array_complementaria.join('<||>');
			array_data_ot['array_monitoreo'] = array_monitoreo.join('<||>');
			array_data_ot['movimiento'] = Object.assign({}, array_data_mov);
			$("#nro_ot-hide").val(JSON.stringify(array_data_ot));
			$("input[name='nro_ot']").val(id_orden_trabajo);

			$('#loading').addClass('hide');
			$("#myModal").modal('hide');
			$("#cambioPosicion").modal('hide');
			$btn.button('reset');
			// return false;
		}else{
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fediciontarea'?>',
				type: 'post',
				async: false,
				dataType: "json",
				cache: false,
				contentType: false,
				processData: false,
				data : data_file,
				success: function (data) {
					// console.log('data ', data);
					lanzaRespuesta(titulo, data, true);
					if(data.success == 0){
						$("#BtnCerrar").attr('onclick', 'recargar()');
					}
					$btn.button('reset');
					$("#loading").addClass("hide");
					$("#cambioPosicion").modal('hide');
				}
			});
		}
	}

	function reset(){
		$('#btnGuardarTarea').button('reset');
	}

	function recargar(){
		$('#loading').removeClass('hide');
		location.reload(true);
	}

    function descargaExcel(idactivo, info){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="Historialmovimientosactivo" />' +
          '<input type="text" name="criterio_calculo" value = "'+$('#criterio_calculo').val()+'" />' +
          '<input type="text" name="idactivo" value = "'+idactivo+'" />' +
          '<input type="text" name="info" value = "'+info+'" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

	// Menu contextual. Para la seccion otros activos en la estructura del activo
	$("li.llanta").mousedown(function(e) {
		// console.log(e);
		if (e.button == 2){
			$("#menuCapa").css("top", e.pageY - 20);
			$("#menuCapa").css("left", e.pageX - 20);
			$("#menuCapa").show('fast');

			if($(this).context.attributes["data-nombre"] != undefined)
				name = $(this).context.attributes["data-nombre"].value;
			else
				name = $(this).context.attributes.name.value;

			$("a#historial").attr('onclick', 'consultarHistorico("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
			$("a#seleccion").attr('onclick', 'seleccionarActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
			$("a#ubicacion").attr('onclick', 'ubicacionActivo("'+$(this).context.attributes.id.value+'","'+name+'")');
			$("a#tareamanto").attr('onclick', 'CreacionTareaMenuSecundario("'+$(this).context.attributes.id.value+'", "bodega")');
			$("a#operativo").attr('onclick', 'OperatividadActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');

			$("a#ultimasnovedadesregistradas").attr('onclick', 'UltimasNovedadesRegistradas("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
			$("a#tareasejecucion").attr('onclick', 'UltimasTareasActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'", "<?=Yii::$app->params['estado_planeacion'].','.Yii::$app->params['estado_ejecucion'].','.Yii::$app->params['estado_abierto']?>", '+"'en ejecución'"+')');
			$("a#tareasejecutadas").attr('onclick', 'UltimasTareasActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'", "<?=Yii::$app->params['estado_cierre']?>", '+"'ejecutadas'"+')');
			$("a#estadobodegaactivo").attr('onclick', 'estadobodegaactivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
			$("a#estadoactivo").attr('onclick', 'estadoactivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
			$("a#novotultimatransaccion").attr('onclick', 'NovOtUltimatransaccion("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');

			// Quitar menú contextual del propio navegador para que no se solapen ambos menús
			window.oncontextmenu = function (e) {
				return false;
			}
		}
	});

	// Se consulta informacion de activos hijos montados en el activo padre elegido
	function ubicacionActivo(idactivo, codactivo){
		// console.log(idactivo, codactivo)

		$('#arbolUbicacion').jstree('close_all');				

		$('#w2_q').val(codactivo);
		var v = $('#w2_q').val();
		// console.log(v)
		$('#arbolUbicacion').jstree(true).search(v);
		$('#arbolUbicacion').jstree('select_node', idactivo);

		// Se bloquea arbol porque es solo consulta
		// https://stackoverflow.com/questions/34883409/disable-the-whole-jstree/35057572
		// disable visible nodes
		$('#arbolUbicacion li.jstree-node').each(function() {
			$(this).jstree("disable_node", this.id)
		})
		// block open new nodes
		$('#arbolUbicacion i.jstree-ocl')
		.off('click.block')
		.on('click.block', function() {
			return false;
		});

		$("#ubicacion_activo").modal('show');
		$('[data-toggle="tooltip"]').tooltip();
	}

	function OperatividadActivo(idactivo, noactivo){
		var msg = '<label>Activo <em class="text-danger">"' + noactivo + '"</em></label>';
		msg += "<p><p/>";
		msg += "<div class='table-responsive'>";
		msg += "<table style='width: 100%'>";
		msg += "<tr><td><label>Estado en bodega</label><br/><select id='listaestadoactivo' name='listaestadoactivo' style='width: 100%;'></select></td><td><span class='glyphicon glyphicon-asterisk text-danger' style='position: relative; top:8px; float:right;'></span></td></tr>";
		msg += "<tr><td colspan='2'><br/></td></tr>";
		msg += "<tr><td><label>Condición Operación</label><br/> <select id='condicion_operacion' name='condicion_operacion' style='width: 100%;'></select></td><td><span class='glyphicon glyphicon-asterisk text-danger' style='position: relative; top:8px; float:right;'></span></td></tr>";
		msg += "<tr><td colspan='2'><br/></td></tr>";
		msg += "<tr><td><label>Nro Orden Trabajo</label><br/><input type='text' id='nro_ot' class='form-control' name='nro_ot' onclick='listaDocumentosSoporte(this);' data-idactivo='"+idactivo+"' readOnly='true'></td><td><span class='glyphicon glyphicon-asterisk text-danger' style='position: relative; top:8px; float:right;'></span></td></tr>";
		msg += "<tr><td colspan='2'><br/></td></tr>";
		msg += "<tr><td><label>Fecha Probable Entrega</label><br/><input type='text' id='fecha_probable_entrega' class='form-control validacion_field' name='fecha_probable_entrega' title='Fecha Probable Entrega' placeholder='Seleccione...'></td></tr>";
		msg += "</table></div>";
		msg += "<br/><div id='error' class='alert alert-danger hide'><label style='font-size: 0.6em !important'><em>error! Diligenciar todos los campo obligatorios (Marcados con asterisco).</em></label></div>";

		lanzaConfirmacion(titulo, msg, 'cambiar_estado_operatividad_activo('+idactivo+', '+"'"+noactivo+"'"+')');

		// Esperar a que el modal esté visible antes de aplicar select2
		setTimeout(function () {
			$('#listaestadoactivo').empty();
			$('#listaestadoactivo').append('<option></option>'); // para el placeholder

			$.each(array_estadocontrolactivos, function (i, v) {
				$('#listaestadoactivo').append($('<option>', {
					value: i,
					text: v.nombre
				}));
			});

			let valor_defecto_condicion_operacion = null;
			$.each(<?=json_encode(Yii::$app->params['condiciones_operacion'], JSON_FORCE_OBJECT);?>, function (i, v) {
				if(i == 'condiciones'){
					$.each(v, function (i1, v1) {
						$('#condicion_operacion').append($('<option>', {
							value: v1.value_opcion,
							text: v1.texto_opcion
						}));
					});
				}
				if(i == 'defecto'){
					valor_defecto_condicion_operacion = v;
				}
			});

			// Forzar redibujado de select2 cuando el modal ya esté visible
			$('#myModal').on('shown.bs.modal', function () {
				$('#listaestadoactivo').select2({
					placeholder: 'Seleccione ...',
					allowClear: true,
					theme: 'krajee'
				}).on("select2:opening", function(e) {
					console.log('opening')
					$('#myModal').removeAttr('tabindex', '-1');
				}).on('select2:open', function() {console.log('open')
					$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
				})
				.val('').trigger('change');
				
				$('#condicion_operacion').select2({
					placeholder: 'Seleccione ...',
					allowClear: true,
					theme: 'krajee'
				}).on("select2:opening", function(e) {
					console.log('opening')
					$('#myModal').removeAttr('tabindex', '-1');
				}).on('select2:open', function() {console.log('open')
					$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
				})
				.val(valor_defecto_condicion_operacion).trigger('change'); 

				$('#fecha_probable_entrega').datepicker({
					format: 'yyyy-mm-dd',
					todayHighlight: true,
					autoclose: true,
					language: 'es'
				}).on('show', function() {
					$('.datepicker').css('z-index', 2000); // Más alto que el modal
					$('.datepicker').css('cursor', 'pointer'); // Más alto que el modal
				});
			});
		}, 100); // pequeño delay para asegurar que el DOM se haya renderizado
	}

	function listaDocumentosSoporte(obj){
		// console.log($(obj));
		$("#cambioPosicion").modal('show');
		$('#cambioPosicion').attr("data-form", "documento");
		filtrar_otxactivo($(obj).context.attributes["data-idactivo"].value);
		$('#gestionOtTransaccionActivos').hide();// Se usa si para reciclar codigo
		$("#cambioPosicion #Cancelar").attr('onclick', "$('#cambioPosicion').modal('hide');");
	}

	function cambiar_estado_operatividad_activo(idactivo, noactivo){// alert(idactivo)
		$('#myModal button.okay-button').button('loading');
		if(!$("#listaestadoactivo").val() || !$("#condicion_operacion").val() || !$("#nro_ot").val()){
			$('#error').removeClass('hide');
			$('#myModal button.okay-button').button('reset');
			return false;
		}

		$('#loading').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fedicionoperatividad'?>',
			type: 'post',
			async: false,
			dataType: "json",
			cache: false,
			data : {
					'idactivo' : idactivo, 
					'noactivo' : noactivo, 
					'id_estado_activo' : $('#listaestadoactivo').val(),
					'condicion_operacion' : $('#condicion_operacion').val(),
					'nro_novedad' : $('#nro_novedad').val(),
					'nro_ot' : $('#nro_ot').val(),
					'fecha_probable_entrega' : $('#fecha_probable_entrega').val(),
				},
			success: function (data) {
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo, data);
			}
		});
	}

	function UltimasNovedadesRegistradas(idactivo, codactivo){
		// console.log(idactivo, codactivo)
		$('#historial_novedades_activos .modal-header').html('<h4><label>Historial novedades activo</h4></label>');
		$("#historial_novedades_activos .modal-body #tableinformacionhistoricaactivo, #historial_novedades_activos .modal-body label#titulo_activo, #historial_novedades_activos .modal-body button").remove();
		$('#loading').removeClass('hide');

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformacionovedadesactivo'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'id_activo' : idactivo},
            success: function (data) {
				// console.log(data);

				var tabla_movimientos ='<div class = "col-md-12 col-xs-12"><button type="button" onclick="descargaExcel('+idactivo+', '+"'NR'"+')" class="btn btn-default btn-xs dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Exportar Todo</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button></div>';
				tabla_movimientos+= '<div class = "text-center"><h4><label id = "titulo_activo" data-id = "'+idactivo+'" data-codigo = "'+codactivo+'">Activo '+codactivo+'</label></h4></div><div id = "tableinformacionhistoricaactivo" class = "text-center table-responsive"><table id = "informacionhistoricaactivo" class="table table-bordered table-striped"><thead></thead><tbody></tbody></table></div>';
				$("#historial_novedades_activos div#updateModalContent").append(tabla_movimientos);

				var array_campos_descartados = [
					"Kilometraje",
					"codigo_verificacion",
					"descartada",
					"firma_empleado_reporta",
					"fuente",
					"fecha_creacion",
					"id_activo",
					"id_alistamiento",
					"id_causa_devolucion_patio",
					"id_empleado_atiende_novedad",
					"id_modo_deteccion",
					"id_pregunta",
					"id_solucion_novedad",
					"id_subproceso",
					"tipo",
					"ubicacionApp",
				];

				if(data[0].codigo_activo){
					var cad_head = '';
					$.each(data[0], function(key, data1) {
						// console.log(key, $.inArray(key, array_campos_descartados));
						if($.inArray(key, array_campos_descartados)<0){
							cad_head+='<th><label>'+key.replace(/_/g, ' ')+'</label></th>';
						}
					});
					$('#informacionhistoricaactivo thead').html('<tr>'+cad_head+'</tr>');

					var cad_body = '';limite_mostrar = <?=$limite_registros_histotial_mostrar?>;
					$.each(data, function(key, data1) {
						if(key <= limite_mostrar){
							cad_body+='<tr>';
							$.each(data1, function(key2, data2) {
								if($.inArray(key2, array_campos_descartados)<0){									
									if('diferencia_mm'==key2){
										cad_body+='<td>'+(data2 == null?'':parseFloat(data2).toFixed(1))+'</td>';
									}else{
										cad_body+='<td>'+(data2 == null?'':data2)+'</td>';
									}
								}
							});
							cad_body+='</tr>';
							console.log('===================================================')
						}
					});
					$('#informacionhistoricaactivo tbody').html(cad_body);
				}else{
					$('#informacionhistoricaactivo tbody').html('<h1 class="text-center"><span class="label label-info" style="color:#000;"><label><em>No hay historial</em></label></span></h1><br/>');
				}

				$("#historial_novedades_activos").modal('show');
				$('#loading').addClass('hide');
				$('[data-toggle="tooltip"]').tooltip();
            }
        });
	}

	function UltimasTareasActivo(idactivo, codactivo, estado, nombre_estado){
		// console.log(idactivo, codactivo);
		$('#historial_novedades_activos .modal-header').html('<h4><label>Historial tareas '+nombre_estado+'</h4></label>');
		$("#historial_novedades_activos .modal-body #tableinformacionhistoricaactivo, #historial_novedades_activos .modal-body label#titulo_activo, #historial_novedades_activos .modal-body button").remove();
		
		$('#loading').removeClass('hide');

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformaciontareassolictadasactivo'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'id_activo' : idactivo, 'estado' : estado, 'cantidad_tareas' : <?=$limite_registros_histotial_mostrar?>},
            success: function (data) {
				// console.log(data);
				var tabla_movimientos = '<div class = "text-center"><h4><label id = "titulo_activo" data-id = "'+idactivo+'" data-codigo = "'+codactivo+'">Activo '+codactivo+'</label></h4></div><div id = "tableinformacionhistoricaactivo" class = "text-center table-responsive"><table id = "informacionhistoricaactivo" class="table table-bordered table-striped"><thead></thead><tbody></tbody></table></div>';
				$("#historial_novedades_activos div#updateModalContent").append(tabla_movimientos);

				if(!data){
					$('#informacionhistoricaactivo').html('<div class="alert alert-warning" role="alert"><h4><label>No tiene tareas sin cerrar</label></h4></div>');
					$("#historial_novedades_activos").modal('show');
					$('#loading').addClass('hide');
					$('[data-toggle="tooltip"]').tooltip
					return false;
				}

				var array_campos_descartados = [
					"nro_taxonomias",
					"rn",
					"usuario_creador",
					"id_estructura_arbol",
					"solicitud_infomante",
				];

				let array_taxonomias = [];
				$.each(data, function(key, values) {
					let arraytax = [];
					$.each(values, function(key2, values2) {
						if (key2.startsWith('taxonomia-')) {
							arraytax[arraytax.length] = key2;
						}else{
							array_taxonomias[key] = arraytax;
						}
					});
				});
				// console.log('array_taxonomias ', array_taxonomias);
				
				// Se obtiene el registro con mayor cantidad de taxonomias, para crear titulos de la tabla
				let maxLength = 0;
				let maxIndex = -1;
				let array_titulos_columnas = [];
				array_taxonomias.forEach((subarray, index) => {
					const count = subarray.filter(value => value.startsWith('taxonomia-')).length;
					if (count > maxLength) {
						maxLength = count;
						maxIndex = index;
					}
				});
				// console.log(`El subarray con más elementos 'taxonomia-' está en la posición ${maxIndex} y tiene ${maxLength} elementos.`);

				let cad_head = '';
				$.each(data[maxIndex], function(key, values) {
					if($.inArray(key, array_campos_descartados)<0){
						array_titulos_columnas[array_titulos_columnas.length] = key;
						cad_head+='<th><label>'+key.replace(/_/g, ' ')+'</label></th>';
					}
				});
				// console.log('array_titulos_columnas ',array_titulos_columnas);
				cad_head = '<thead><tr>'+cad_head+'</tr></thead>';

				let cad_body = '';
				$.each(data, function(key, values) {
					cad_body+='<tr>';
					// console.log('registro ',key, values);
					$.each(array_titulos_columnas, function(keyT, valuesT) {
						// console.log('titulo ', valuesT, ' : ', values[valuesT]);
						cad_body+='<td>'+(values[valuesT]?values[valuesT]:'')+'</td>';
					});
					cad_body+='</tr>';
				});
				cad_body = '<tbody>'+cad_body+'</tbody>';

				$('#informacionhistoricaactivo').html(cad_head+cad_body);
				$("#historial_novedades_activos").modal('show');
				$('#loading').addClass('hide');
				$('[data-toggle="tooltip"]').tooltip
            }
        });
	}

	function estadobodegaactivo(idactivo, codactivo){
		$('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformacionestadobodegaactivo'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'id_activo' : idactivo},
            success: function (data) {
				// console.log(data);
				var msg = '<h5><span class="fa fa-caret-square-o-down" aria-hidden="true"></span> <label>Fecha ingreso a bodega: <u><em>'+data.fecha_ingreso+'</em></u></label></h5>';
				msg+= '<h5><span class="fa fa-clock-o" aria-hidden="true"></span> <label>Tiempo en días del activo en bodega: <u><em>'+data.dias_duracion+'</em></u></label></h5>';
				msg+= '<h5><i class="fa fa-caret-square-o-up"></i>  <label>Fecha probable entrega: <u><em>'+data.fecha_probable_entrega+'</em></u></label></h5>';

				$('#loading').addClass('hide');
				lanzaRespuesta(null, [], false);

				$('#myModal .modal-title').html('<label>Estado en bodega del activo <em>"'+codactivo+'"</em></label>');
				$('#myModal .modal-header').attr('style','background-color: transparente;color:#000');
				$('#myModal .modal-body').html(msg);
				$('[data-toggle="tooltip"]').tooltip
            }
        });
	}

	function estadoactivo(idactivo, codactivo){
		$('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformacionestadoactivo'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'id_activo' : idactivo},
            success: function (data) {
				// console.log(data);
				if(data.nombre){
					var msg = '<h5><span style="background-color:'+data.color+'; color:'+data.color+'">....</span> <label>'+data.nombre+'</label></h5>';
					msg+= '<h5><span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> <label>Fecha cambio estado: <u><em>'+data.fecha_cambio_estado+'</em></u></label></h5>';

					msg+= '<h5><span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span> <label>Condicion Operación: <u><em>'+data.condicion_operacion+'</em></u></label></h5>';

					if(data.alistamiento_id)
						msg+= '<h5><span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> <label>Nro Novedad: <u><em>'+data.alistamiento_id+'</em></u></label></h5>';

					if(data.orden_trabajo_id)
						msg+= '<h5><span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> <label>Nro Orden Trabajo: <u><em>'+data.orden_trabajo_id+'</em></u></label></h5>';

					msg+= '<h5><span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> <label>Fecha Probable Entrega: <u><em>'+data.fecha_probable_entrega+'</em></u></label></h5>';
				}else{
					var msg = '<h5><div class="alert alert-info" role="alert"><span class="glyphicon glyphicon-bell" aria-hidden="true"></span> <label>Sin estado asociado</label></div></h5>';
				}

				$('#loading').addClass('hide');
				lanzaRespuesta(null, [], false);

				$('#myModal .modal-title').html('<label>Estado activo <em>"'+codactivo+'"</em></label>');
				$('#myModal .modal-header').attr('style','background-color: transparente;color:#000');
				$('#myModal .modal-body').html(msg);
				$('[data-toggle="tooltip"]').tooltip
            }
        });
	}

	function NovOtUltimatransaccion(idactivo, codactivo){
		$('#loading').removeClass('hide');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformacionultimatransaccion'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'id_activo' : idactivo},
            success: function (data) {
				console.log(data);

				let buttonot = '';
				let buttonnov = '';
				if(data.nro_orden_trabajo){
					const array_data = {};
					array_data['id_orden_trabajo'] = data.nro_orden_trabajo;

					var jsonData = JSON.stringify(array_data); // equivalente a json_encode($data)
					var base64EncodedData = btoa(unescape(encodeURIComponent(jsonData))); // equivalente a base64_encode()
					// console.log(base64EncodedData);
			
					var jsonData = JSON.stringify('<?=$permisos?>'); // equivalente a json_encode($data)
					var base64EncodedPermisos = btoa(unescape(encodeURIComponent(jsonData))); // equivalente a base64_encode()
					// console.log(base64EncodedPermisos);
					buttonot+= '<button type="button" id="0" class="text-black" value="<?=Yii::$app->request->baseUrl?>/index.php?r=vehiculo%2Fordentrabajo&amp;model='+base64EncodedData+'&;permisos='+base64EncodedPermisos+'&;modulo=planeacion" title="" onclick="f(0)" data-toggle="tooltip" data-placement="bottom" data-html="true" style="border:0; background:transparent" data-original-title="<label>Ver Orden</label>"><a>'+data.nro_orden_trabajo+'</a></button>';
				}

				if(data.nro_novedad){
					buttonnov+= '<a href="javascript:verNovedad('+data.nro_novedad+')">'+data.nro_novedad+'</a>';
				}

				if(data.fecha){
					var msg = '<h4><label>La siguiente información, pertenece a la última transacción realiza al activo seleccionado:</label></h4>';
					msg+= '<h5><span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> <label>Fecha transacción <u><em>'+data.fecha+'</em></u></label></h5>';
					msg+= '<h5><span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> <label>Novedad Asociada: '+buttonnov+' </label></h5>';
					msg+= '<h5><span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> <label>Orden Trabajo Asociado: '+(buttonot?buttonot:'-')+'</label></h5>';
				}else{
					var msg = '<h5><div class="alert alert-info" role="alert"><span class="glyphicon glyphicon-bell" aria-hidden="true"></span> <label>Sin información asociada</label></div></h5>';
				}

				$('#loading').addClass('hide');
				lanzaRespuesta(null, [], false);

				$('#myModal .modal-title').html('<label>Novedades / Ordenes Trabajo del activo <em>"'+codactivo+'"</em></label>');
				$('#myModal .modal-header').attr('style','background-color: transparente;color:#000');
				$('#myModal .modal-body').html(msg);				
				$('[data-toggle="tooltip"]').tooltip();
            }
        });
	}

	function verNovedad(id){		
		// console.log(idactivo, codactivo)
		$('#historial_novedades_activos .modal-header').html('<h4><label>Detalle novedad</h4></label>');
		$("#historial_novedades_activos .modal-body #tableinformacionhistoricaactivo, #historial_novedades_activos .modal-body label#titulo_activo, #historial_novedades_activos .modal-body button").remove();
		$('#loading').removeClass('hide');
		
		const array_data = {};
		array_data['id_alistamiento'] = id;

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Finformacionovedadesactivo'?>',
            type: 'post',
            // dataType: "html",
			dataType: "json",
            async: true,
            data: {'filtros' : array_data},
            success: function (data) {
				// console.log(data);

				var tabla_movimientos = '';
				tabla_movimientos+= '<div class = "text-center"><h4><label id = "titulo_activo">Novedad Nro #'+id+'</label></h4></div><div id = "tableinformacionhistoricaactivo" class = "text-center table-responsive"><table id = "informacionhistoricaactivo" class="table table-bordered table-striped"><thead></thead><tbody></tbody></table></div>';
				$("#historial_novedades_activos div#updateModalContent").append(tabla_movimientos);

				var array_campos_descartados = [
					"Kilometraje",
					"codigo_verificacion",
					"descartada",
					"firma_empleado_reporta",
					"fuente",
					"fecha_creacion",
					"id_activo",
					"id_alistamiento",
					"id_causa_devolucion_patio",
					"id_empleado_atiende_novedad",
					"id_modo_deteccion",
					"id_pregunta",
					"id_solucion_novedad",
					"id_subproceso",
					"tipo",
					"ubicacionApp",
				];

				if(data[0].codigo_activo){
					var cad_head = '';
					$.each(data[0], function(key, data1) {
						// console.log(key, $.inArray(key, array_campos_descartados));
						if($.inArray(key, array_campos_descartados)<0){
							cad_head+='<th><label>'+key.replace(/_/g, ' ')+'</label></th>';
						}
					});
					$('#informacionhistoricaactivo thead').html('<tr>'+cad_head+'</tr>');

					var cad_body = '';limite_mostrar = <?=$limite_registros_histotial_mostrar?>;
					$.each(data, function(key, data1) {
						if(key <= limite_mostrar){
							cad_body+='<tr>';
							$.each(data1, function(key2, data2) {
								if($.inArray(key2, array_campos_descartados)<0){									
									if('diferencia_mm'==key2){
										cad_body+='<td>'+(data2 == null?'':parseFloat(data2).toFixed(1))+'</td>';
									}else{
										cad_body+='<td>'+(data2 == null?'':data2)+'</td>';
									}
								}
							});
							cad_body+='</tr>';
							console.log('===================================================')
						}
					});
					$('#informacionhistoricaactivo tbody').html(cad_body);
				}else{
					$('#informacionhistoricaactivo tbody').html('<h1 class="text-center"><span class="label label-info" style="color:#000;"><label><em>No hay historial</em></label></span></h1><br/>');
				}

				$("#historial_novedades_activos").modal('show');
				$('#loading').addClass('hide');
				$('[data-toggle="tooltip"]').tooltip();
            }
        });
	}

	// Se muestra menu desde estructura ejes. Se usa este funcion porque estos objetos(li se crean mediante javascript)
	function mostrarMenuSecundario(objeto){
		objeto.addEventListener('mouseup', function(e){
			// console.log('e = ', e.button);
			if (e.button == 2){
				$("#menuCapa").css("top", e.pageY - 20);
				$("#menuCapa").css("left", e.pageX - 20);
				$("#menuCapa").show('fast');

				$("a#historial").attr('onclick', 'consultarHistorico("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
				$("a#seleccion").attr('onclick', 'seleccionarActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
				$("a#ubicacion").attr('onclick', 'ubicacionActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
				$("a#tareamanto").attr('onclick', 'CreacionTareaMenuSecundario("'+$(this).context.attributes.id.value+'", "activo")');
				$("a#operativo").attr('onclick', 'OperatividadActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
				$("a#ultimasnovedadesregistradas").attr('onclick', 'UltimasNovedadesRegistradas("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
				$("a#tareasejecucion").attr('onclick', 'UltimasTareasActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'", "<?=Yii::$app->params['estado_planeacion'].','.Yii::$app->params['estado_ejecucion'].','.Yii::$app->params['estado_abierto']?>", '+"'en ejecución'"+')');
				$("a#tareasejecutadas").attr('onclick', 'UltimasTareasActivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'", "<?=Yii::$app->params['estado_cierre']?>", '+"'ejecutadas'"+')');
				$("a#estadobodegaactivo").attr('onclick', 'estadobodegaactivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
				$("a#estadoactivo").attr('onclick', 'estadoactivo("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');
				$("a#novotultimatransaccion").attr('onclick', 'NovOtUltimatransaccion("'+$(this).context.attributes.id.value+'","'+ $(this).context.attributes.name.value+'")');

				// Quitar menú contextual del propio navegador para que no se solapen ambos menús
				window.oncontextmenu = function () {
					return false;
				}
			}
		})
	}

	// Si el puntero sale del menu
	$('#menuCapa').mouseleave(function(e) {
		$("#menuCapa").hide();
		// Poner menú contextual del propio navegador
		window.oncontextmenu = function () {
			return true;
		}
	});
</script>