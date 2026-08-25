<?php
namespace app\controllers;

use Yii;
use yii\widgets\ActiveForm;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
use kartik\select2\Select2;
use kartik\widgets\FileInput;//https://github.com/kartik-v/yii2-widget-fileinput, http://plugins.krajee.com/file-input-ajax-demo/8, https://www.yiiframework.com/forum/index.php/topic/71991-kartik-vyii2-widget-fileinput-how-to-remove-the-image/, http://demos.krajee.com/widgets#star-rating, http://plugins.krajee.com/file-preview-management-demo#preview-data
use dosamigos\ckeditor\CKEditor; https://ckeditor.com/latest/samples/toolbarconfigurator/#basic
use yii\bootstrap\Modal;

// https://github.com/morrislaptop/firestore-php
use Morrislaptop\Firestore\Factory;
use Kreait\Firebase\ServiceAccount;

use Google\Cloud\Storage\StorageClient;


use app\models\ElementoMenu;
use app\models\PerfilElementoMenuPermiso;
use app\models\Opcion;
use app\models\Alistamiento;
use app\models\ValorVariableActivo;
use app\models\Activo;
use app\models\Users;
use app\models\Usuario;
use app\models\UsuarioEmpleado;
use app\models\Empleado;
use app\models\EmpleadoActivo;
use app\models\Consultas;

use app\models\Tarea;
use app\models\VariableControlActivo;
use app\models\SoporteAlistamiento;
use app\models\AccidentesIncidentes;
use app\models\SoporteAccidentesIncidentes;
use app\models\VehiculoTercero;
use app\models\Testigo;
use app\models\VariableControl;
use app\models\ModoDeteccion;
use app\models\TaxonomiaParte;

class FuncionesController extends Controller
{
	protected $nro_bloques = 50;

	public function __construct(){
		//$this->validatePermisosUrl();
	}
	public function MenuPrincipal($array_menu_inicial){//echo "<pre>";print_r($array_menu_inicial);die;
		?>
		<style type="text/css">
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
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
        <nav id="MenuPrincipal" class="navbar navbar-inverse sidebar" role="navigation" >
            <div class="container-fluid" style="background: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_menu'];?>">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header" style="background: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo']?>">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#" style=" background-color:<?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_menu']?>; color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_texto_titulo_menu_modulo']?>;"><label>Submenús</label></a>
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

							if($idsubmenu == 1){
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
													echo "<li style='font-size".(Yii::$app->params['tamanio_letra_tabla']+'0.15')."em; min-height: 25px !important;max-height: 60px !important;' data-grupo ='$value[nombre]'>";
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
		<script type="text/javascript">
			$("#buscarformuario").keyup(function() {
				var text = remove_accent(this.value.toUpperCase());
				// console.log('text ',text)

				$("#MenuPrincipal ul li a").addClass('hide');
				$("#MenuPrincipal ul li ul li").addClass('hide');

				$("#MenuPrincipal ul li ul li").each(function(){
					if(remove_accent($(this).context.innerText.toUpperCase()).indexOf(text) != -1){
						// console.log('data-grupo  ', $(this).context.attributes["data-grupo"].value);
						$("#MenuPrincipal ul li a[data-grupo = '"+$(this).context.attributes["data-grupo"].value+"']").removeClass('hide');
						$(this).removeClass('hide');
					}
				});

				$("#MenuPrincipal ul li a").each(function(){
					if(remove_accent($(this).context.innerText.toUpperCase()).indexOf(text) != -1){
						// console.log('data-grupo  ', $(this).context.attributes["data-grupo"].value);
						$("#MenuPrincipal ul li a[data-grupo = '"+$(this).context.attributes["data-grupo"].value+"']").removeClass('hide');
						$(this).removeClass('hide');
					}
				});
			});
		</script>
		<?php
	}

	public function MenuModulos($array_modulos){
    	?>
		<style type="text/css">
			.clase_modulos{
				overflow-x: hidden;
				overflow-y: auto;
				overflow-y: overlay;
				height: calc(100vh - 25vh) !important;
				display: block;
				left: -1px;
			}

			.clase_modulos::-webkit-scrollbar {
				width: 8px;     /* Tamaño del scroll en vertical */
				height: 8px;    /* Tamaño del scroll en horizontal */
			}
			 
			.clase_modulos::-webkit-scrollbar-track {
				box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.3);
				background: #fff;
				border-radius: 4px;
			}
			 
			.clase_modulos::-webkit-scrollbar-thumb {
				background-color: darkgrey;
				border-radius: 4px;
			}
		</style>

        <script type="text/javascript">
             $(function () {
                $('[data-toggle="tooltip"]').tooltip();
                $('[data-toggle="popover"]').popover();
            })           
        </script>
        <div class="position_modulos">
			<div class = "col-md-12 text-warning text-center"><h5><b style="color: white">MÓDULOS</b></h5></div>
			<div id = "menu_modulos" class = "col-md-12 text-warning text-center clase_modulos">
            <?php
				foreach ($array_modulos as $key => $opciones_menu) {
					if(isset($opciones_menu['url']) && !empty($opciones_menu['url'])){
						$link = $opciones_menu['url'];
					}

					//Obtener link de primer menu para direccionar por defecto a este.
					$link_aux = '';
					if(isset($opciones_menu['opciones']) && !empty($opciones_menu['opciones'])){
						//busca link en primer nivel
						foreach ($opciones_menu['opciones'] as $key1 => $value) {
							if(empty($link_aux) && isset($value['opciones'])){
								//busca link en segundo nivel
								foreach ($value['opciones'] as $key2 => $value1){
									if(empty($link_aux)){
										$link_aux = $value1['url'];
										$id = $key2;
									}
								}
							}else{
								if(empty($link_aux)){
									$link_aux = $value['url'];
									$id = $key1;
								}
							}
						}
					}

					$link = $link .'/'.$link_aux;

					if(empty($link_aux) || empty($link))
						$link = 'site/menu';

					if(isset($opciones_menu['imagen']) && !empty($opciones_menu['imagen']))
						$imagen = \Yii::$app->request->BaseUrl.'/img/application/'.$opciones_menu['imagen'];
					else
						$imagen = \Yii::$app->request->BaseUrl.'/img/application/no-disponible.png';
					?>
					<div class="card col-sm-6 col-md-12 text-center">
						<div class="thumbnail">
							<!-- https://getbootstrap.com/docs/4.0/components/popovers/ -->
							<?= Html::a('<img class="img-fluid" src="'.$imagen.'" alt="", style="size:30px; border:none">', [$link, 'id' => $id], [
								'class'=>'', 
								// 'data-method'=>'post', 
								'data-toggle' => 'popover',
								'data-trigger' => 'hover',
								'data-placement' => 'left',
								'data-content' => $opciones_menu['nombre'],
								'data-container' => "body",
							]);
							?>
						</div>
					</div>
					<?php
				}
            ?>
			</div>
        </div><?php
	}

	public function MenuModulosNew($array_modulos){
    	?>
			<style type="text/css">
				.opciones{
					display: -webkit-inline-box;
					border: 1px solid #C6C7C9 !important;
					border-radius: 15px !important;
					padding: 5px 12px 8px 10px !important;
					width: 90% !important;
					background-color: #C6C7C9;
					color: #606060 !important;
					cursor: pointer;
					text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
					font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
				}
				
				.opciones:hover{
					display: -webkit-inline-box;
					border: 1px solid #FAE12B !important;
					border-radius: 15px !important;
					padding: 5px 12px 8px 10px !important;
					width: 90% !important;
					background-color: #EACB10;
					color: #fff !important;
					cursor: pointer;
					text-decoration: none;
				}
			</style>
		<?php
		foreach ($array_modulos as $key => $opciones_menu) {
			if(isset($opciones_menu['url']) && !empty($opciones_menu['url'])){
				$link = $opciones_menu['url'];
			}

			//Obtener link de primer menu para direccionar por defecto a este.
			$link_aux = '';
			if(isset($opciones_menu['opciones']) && !empty($opciones_menu['opciones'])){
				//busca link en primer nivel
				foreach ($opciones_menu['opciones'] as $key1 => $value) {
					if(empty($link_aux) && isset($value['opciones'])){
						//busca link en segundo nivel
						foreach ($value['opciones'] as $key2 => $value1){
							if(empty($link_aux)){
								$link_aux = $value1['url'];
								$id = $key2;
							}
						}
					}else{
						if(empty($link_aux)){
							$link_aux = $value['url'];
							$id = $key1;
						}
					}
				}
			}

			$link = $link .'/'.$link_aux;

			if(empty($link_aux) || empty($link))
				$link = 'site/menu';

			if(isset($opciones_menu['imagen']) && !empty($opciones_menu['imagen']))
				$imagen = \Yii::$app->request->BaseUrl.'/img/application/'.$opciones_menu['imagen'];
			else
				$imagen = \Yii::$app->request->BaseUrl.'/img/application/'.Yii::$app->params['ImagenError'];

			?>
			<center><p>
				<?= Html::a('<img class="img-fluid" src="'.$imagen.'" alt="", style="width: 20px; size:10px; border:none"> '.$opciones_menu['nombre'], [$link, 'id' => $id, 'idelemento' => $id], [
					'class'=>'opciones text-center', 
					// 'data-method'=>'post', 
					'data-toggle' => 'popover',
					'data-trigger' => 'hover',
					'data-placement' => 'right',
					'data-content' => $opciones_menu['nombre'],
					'data-container' => "body",
				]);
				?>
			</p></center>
			<?php
		}
	}

	public function FormularioDinamico($campos, $modulo, $id_formulario, $permisos){
        // echo "<pre>";print_r($permisos);die;
        ?>
		<!-- jsPDF library -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
        <form id="formularioCampos" action="guardaResultados" method="post">
            <script type="text/javascript">
			var titulo_msg = '<label>Creación documento</label>';
            $(function() {
                $('[data-toggle="popover"]').popover({});

                $("#enviar").click(function() {
                    var $btn = $(this).button('loading');
                    array_datos = [];
                    var formularioValido = 1; 

                    $("#profile div, input:text, textarea").each(function(e){
                       //Si tiene clase requerido y esta en blanco para el proceso detiene el proceso para que ingrese todos los cambios
                        if($(this).hasClass("requerido") && !$(this).val()){
                            $("#div-error_field-"+$(this).attr('name')).removeClass( "hide" );
                            $("#div-error_radio-"+$(this).attr('name')).removeClass( "hide" );
                            formularioValido = 0;
                            $btn.button('reset');
                        }
                        array_datos.push({"id_campo": $(this).attr('id'), "value": $(this).val()}); 
                    });

                    var data = [];
                    var msg = validarFileInput();
                    if(msg !=''){
                        data['msg'] = msg;
                        lanzaRespuesta(null, data);
                        formularioValido = 0;
                        $btn.button('reset');
                    }

                    if(formularioValido == 1){
                        $.ajax({
                            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=site%2Fguardadogeneral' ?>',
                            type: 'post',
                            dataType: "json",
                            data: {'id_elemento': <?=$id_formulario?>,'data': array_datos},
                            success: function (data) {
                                lanzaRespuesta(null, data);
                                $btn.button('reset');
                            }
                        });
                    }
                });
            });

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

			function crearPDF(){
				$('#crearsubir_archivo').modal('show');
			}

			function DescargarPDF(){
				var data = [];
				if(!$('#nombreDocumentoPDF').val()){
					data['success'] = 0;
					data['msg'] = '<label>Digite el nombre con el cual desea guardar el documento</label>';
					lanzaRespuesta(titulo_msg, data);return false;
				}

				//validacion para solo letras y numeros
				var patronNumero = /^[A-Za-z0-9]+$/;
				if(!patronNumero.test($('#nombreDocumentoPDF').val())){
					data['success'] = 0;
					data['msg'] = '<label>El nombre del documento no debe tener caracteres especiales</label>';
					lanzaRespuesta(titulo_msg, data);return false;
				}

				if(!$('#DocumentoPDF').val().trim()){
					data['success'] = 0;
					data['msg'] = '<label>Digite la información que tendra el documento</label>';
					lanzaRespuesta(titulo_msg, data);return false;
				}

				var nombre_archivo = $('#nombreDocumentoPDF').val()+'.pdf';
				var doc = new jsPDF();
				var elementHTML = $('#DocumentoPDF').val();
				var specialElementHandlers = {
					'#elementH': function (element, renderer) {
						return true;
					}
				};
				doc.fromHTML(elementHTML, 15, 15, {
					'width': 170,
					'elementHandlers': specialElementHandlers
				});

				doc.setFontSize(7);// optional
				doc.text(150,295, 'Creado en ADMINISTREMOS - <?=date('Y-m-d H:i:s')?>');

				// Save the PDF
				doc.save(nombre_archivo);
				$('#nombreDocumentoPDF').val('');
				$('#DocumentoPDF').val('');
			}

			</script>
            <?php
			foreach ($campos as $key => $campo) {//echo "<pre>";print_r($campo);//die;
                if($campo['obligatorio_campo']==1){
					$requerido = 'requerido';
					$string_asterisco = '<span class="glyphicon glyphicon-asterisk  text-danger"></span>';
				}else{
					$requerido = '';
					$string_asterisco = '';
				}

                ($campo['visible_campo']==1)?$visible = '':$visible = 'hide';
                $ayuda = '';
                if($campo['texto_ayuda_campo'])
                    $ayuda = '<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'.$campo['texto_ayuda_campo'].'"></span>';
                switch ($campo['tipo_campo_campo']) {
                    case 'field':
                        echo '<div id="div_campo_'.$key.'" class="campo '.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'">';
                            echo '
                                  <p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label> '.$string_asterisco.'</p>
                                  <p><input type="text" id="'.$key.'" name="'.$campo['nombre_campo'].'" value="'.$campo['valor_campo'].'" class = "form-control validacion_field '.$requerido.'"></p>
                                  <p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                  Campo no puede ser vacio</p>
                                  ';
                        echo '</div>';
                        break;
                    case 'select':
                        echo '<div id="div_campo_'.$key.'" class="campo '.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'">';
                            echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label> '.$string_asterisco.'</p>';
                            $lista_items = '';
                            foreach ($campo['opciones'] as $key => $value) {
                                $selected = 'selected = ""';
                                if($campo['valor_campo'] == $value['value_opcion'])
                                    $selected = 'selected = "selected"';

                                $lista_items.= '<option value = "'.$value['value_opcion'].'" '.$selected.'>'.$value['texto_opcion'].'</option>';
                            }
                            echo '<p><select id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "form-control validacion_field '.$requerido.'">'.$lista_items.'</select></p>';

                            echo '
                                <p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                  Campo no puede ser vacio</p>
                            ';
                        echo '</div>';
                        break;
                    case 'radio': case 'checkbox': 
                        echo '<div id="div_campo_'.$key.'" class="campo '.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'">';
                            echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label> '.$string_asterisco.'</p>
                            <input type="text" id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "hide validacion_field '.$requerido.'">';
                            if($campo['tipo_campo_campo'] == 'radio')
                                echo '<p><span class="label_seleccion">Seleccione una opción</span></p>';
                            else
                                echo '<p><span class="label_seleccion">Seleccione una o mas opciones</span></p>';
                            
                            echo '<div class="col-md-12 btn-group btn-group-toggle" data-toggle="buttons">';
                            $nombre_campo = "'".str_replace('-', '', $campo['nombre_campo'])."'";
                            foreach ($campo['items'] as $key1 => $value) {
                                echo '<label class="text-justify col-md-6 btn btn-default" onclick="cargar_dato('.$nombre_campo.','.$key1.','."'".$campo['tipo_campo']."'".')">
                                        <input type="'.$campo['tipo_campo'].'">'.$value.'
                                      </label>
                                ';
                            }
                            echo '</div>';
                            echo '
                                <p id ="div-error_radio-'.$campo['nombre_campo'].'" class="help-block help-block-error hide">
                                    <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                    Seleccione opcion(es)
                                </p>
                            ';
                        echo '</div>';
                        break;
                    case 'textarea':
                        echo '<div id="div_campo_'.$key.'" class="campo col-sm-12 col-md-'.(isset($campo['cell_bootstrap_campo'])?$campo['cell_bootstrap_campo']:6).'">';
                        echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label> '.$string_asterisco.'</p>
                        <p><textarea id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "form-control" '.$requerido.' style="resize:none">'.$campo['valor_campo'].'</textarea></p>';
                        echo '</div>';
                        break;
                    case 'TextEditor':
                        echo '<div id="div_campo_'.$key.'" class="campo '.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'" style="z-index:0 !important">';
                            echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label> '.$string_asterisco.'</p>';
                            echo CKEditor::widget([ 
                                    'name' => $campo['nombre_campo'],
                                    'id' => $key,
                                    'value' => $campo['valor_campo'],
									'options'=>[
										'class' => $requerido
									],
                                    'preset' => 'custom',
                                    'clientOptions' => [
                                        'height' => 200, 
                                        'width' => '100%',
                                        'resize_enabled' => false,
                                        'resize_maxHeight' => '600',
                                        'toolbarGroups' => [
                                            ['name' => 'clipboard', 'groups' => ['clipboard', 'undo' ]],
                                            ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup' ]],
                                            ['name' => 'paragraph', 'groups' => ['list', 'indent', 'blocks', 'align', 'bidi' ]],
                                            ['name' => 'colors'],
                                            ['name' => 'insert', 'groups' => [ 'Table']],
                                            '/', //es salto de linea
                                            ['name' => 'styles'],
                                            ['name' => 'links'],
                                            ['name' => 'tools', 'groups' => [ 'Maximize', 'ShowBlocks']],
                                            ['name' => 'editing', 'groups' => ['find', 'selection', 'spellchecker' ]],											
                                            ['name' => 'document', 'groups' => ['doctools', 'document']],
                                            // ['name' => 'others', 'groups' => ['others', 'about']],
                                        ],
										'removeButtons' => 'Save,NewPage',
										// 'removePlugins' => 'elementspath',
                                    ],
                                ]);
                            echo '
                                <p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                  Campo no puede ser vacio</p>
                            ';
                        echo '</div>';
                        break;
                    case 'UploadDocument':
                        $array_archivos = [];$array_imagenes=[];
                        if(isset($campo['archivo'])){
                            foreach ($campo['archivo'] as $id_archivo => $nombre) {
                                $array_archivos[] = array(
                                    'caption' => str_replace($this->limpiarCaracteresEspeciales($modulo).' - ', '', trim($nombre)),
                                    'width' => '120px',
                                    'url' => Url::to(['/site/eliminacionarchivos']),
                                    'key' => $id_archivo,
                                );
                                if(pathinfo($nombre, PATHINFO_EXTENSION) <> 'jpg' && pathinfo($nombre, PATHINFO_EXTENSION) <> 'png')
                                    $array_archivos[count($array_archivos) - 1]['type'] = pathinfo($nombre, PATHINFO_EXTENSION);

                                $array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/'.$nombre;
                            }
                        }

                        $disabled = true;
                        $showRemove = true;
                        $showUpload = true;
                        if(isset($permisos[2])){
                            $disabled = false;
                            $showRemove = false;
                            $showUpload = false;
                        }

                        echo '<div id="div_campo_'.$key.'" class="campo '.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'">';
                            echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label> '.$string_asterisco.'</p>';

							echo '
								<small>
								<button 
									type="button" 
									id="masiva" 
									class="text-primary btn btn-xs btn-default" 
									title="" 
									onclick="crearPDF()" 
									data-placement="top" 
									data-toggle="tooltip" 
									data-html="true" 
									data-original-title="<label>Crear Documento PDF para subir</label>"
									style = "top: 5px;position: absolute;right: 15px;"
									>
									<i class="glyphicon glyphicon-file"></i> Crear Documento PDF
								</button>
								</small>
							';

                            echo FileInput::widget([
                                'name' => 'file',
                                'disabled' => $disabled,
                                'options'=>[
									'id' => $key,
									'class' => $requerido,
                                    'enctype' => 'multipart/form-data',
                                    'multiple'=>true,
                                ],
                                'language' => 'es',
                                'pluginOptions' => [
                                    'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                    'uploadUrl' => Url::to(['/site/guardadoarchivos']),
                                    'minFileCount' => 1,
                                    // 'maxFileCount' => 4,
                                    'overwriteInitial'=>false,
                                    'initialPreview' => $array_imagenes,
                                    'initialPreviewDownloadUrl' => 'uploads/'.$this->limpiarCaracteresEspeciales($modulo).' - '.'{filename}',
                                    'initialPreviewConfig' => $array_archivos,
                                    'purifyHtml' => true,
                                    'uploadExtraData' => [
                                        'nombre_modulo' => $modulo,
                                        'id_elemento' => $id_formulario,
                                        'id_campo' => 'UploadDocument'
                                    ],
                                    'initialPreviewAsData'=> true,
                                    // 'allowedFileTypes' => ["imagen", "pdf"],
                                    'allowedFileExtensions' => ["jpg", "png", "pdf"],
                                    'initialCaption'=>"Seleccione archivo a subir",
                                    // 'actionUpload' => false,
                                    // 'actionDownload' => false,
                                    // 'btnUpload' => false,
                                    // 'initialPreviewShowDelete'=> false,
                                    // 'showUploadedThumbs'=> false,
                                    'showRemove' => $showRemove,
                                    'showUpload' => $showUpload,
                                ],
                                'pluginEvents'=>[
                                   "filebatchselected" => "function(event, files) {
                                        $('#enviar').removeAttr('disabled');
                                    }",
                                   'fileuploaderror'=>'function(event, data, msg) {
                                        $("#enviar").attr("disabled","disabled");
                                    }',

                                   'filepreajax'=>'function(event, data, msg) {
                                        $("#enviar").attr("disabled","disabled");
                                    }',

                                   'fileuploaded'=>'function(event, data, msg) {
                                        $("#enviar").removeAttr("disabled");
                                    }',
                                ],
                            ]);

							//Modal para crear documento
							Modal::begin([
								'header'=>'<h4><label>Crear archivo</labe></h4>',
								'footer'=> '
									<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
									<button type="button" class="btn btn-primary" onclick="DescargarPDF()" data-placement="top" data-toggle="tooltip" data-html="true" data-original-title="<label>Crear Documento PDF para subir</label>">
										Crear Documento PDF
									</button>
								',
								'id'=>'crearsubir_archivo',
								'size'=>'modal-lg',
								'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
							]);
								echo Html::label('Nombre documento', 'null');
								echo Html::textInput('nombreDocumentoPDF', null, ['id'=> 'nombreDocumentoPDF', 'class' => 'form-control', 'placeholder' => 'Digite nombre']);
								echo '<p></p>';

								echo CKEditor::widget([ 
									'name' => 'DocumentoPDF',
									'id' => 'DocumentoPDF',
									'value' => null,
									'options'=>[
										'class' => ''
									],
									'preset' => 'custom',
									'clientOptions' => [
										'height' => 200, 
										'width' => '100%',
										'resize_enabled' => false,
										'resize_maxHeight' => '600',
										'toolbarGroups' => [
											['name' => 'clipboard', 'groups' => ['clipboard', 'undo' ]],
											['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup' ]],
											['name' => 'paragraph', 'groups' => ['list', 'indent', 'blocks', 'align', 'bidi' ]],
											['name' => 'colors'],
											['name' => 'insert', 'groups' => [ 'Table']],
											'/', //es salto de linea
											['name' => 'styles'],
											['name' => 'links'],
											['name' => 'tools', 'groups' => [ 'Maximize', 'ShowBlocks']],
											['name' => 'editing', 'groups' => ['find', 'selection', 'spellchecker' ]],
											['name' => 'document', 'groups' => ['doctools', 'document']],
											// ['name' => 'others', 'groups' => ['others', 'about']],
										],
										'removeButtons' => 'Save,NewPage',
										// 'removePlugins' => 'elementspath',
									],
								]);
							Modal::end();

                            echo '
                                <p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                  Campo no puede ser vacio</p>
                            ';
                        echo '</div>';
                        break;                                
                    default:
                        echo '<div class="col-md-'.$campo['cell_bootstrap_campo'].' alert alert-danger">';
                            echo "<b>ERROR</b> al crear el campo <em><b>".$campo['texto_campo']. '</b></em>. Por favor comuniquese con el administrador del sistema';
                        echo '</div>';
                        break;
                }
                if($campo['salto_campo'])
                    echo '<div id="div_salto_campo_'.$key.'" class="'.$visible.' col-md-12 clearfix"><hr/></div>';
			}
			?>
            <div class="col-md-12"><br/></div>
            <?php if(isset($permisos[2])){?>
            <div class="col-md-2">
                <button type="button" class="btn btn-success" id="enviar" name="enviar" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Realizando proceso">Guardar</button>
            </div>
            <?php }?>
		</form>
		<?php
	}

	/**
	* Se obtiene permisos de un modulo dado
	**/
	public function ValidarAccesoDirecto($formulario=null, $permiso = null){
		$acceso_siguiente_etapa = 'N';
		$cond_permiso = '';
		if($permiso)
			$cond_permiso = " AND perfil_elemento_menu_permiso.id_permiso = $permiso";

		if($formulario){
			$ElementoMenu = PerfilElementoMenuPermiso::find()
				->select('id_permiso')
				->InnerJoin('elemento_menu', 'perfil_elemento_menu_permiso.id_elemento = elemento_menu.id_elemento')
				->Where("url=:url AND id_perfil=:id_perfil $cond_permiso", [':url' => $formulario, ':id_perfil' => Yii::$app->user->identity->id_perfil])
			->One();
			if($ElementoMenu){
				$acceso_siguiente_etapa = 'S';
			}
		}
		return $acceso_siguiente_etapa;
	}

    public function opciones_revisiones_preoperacionales_firestore($opcion){
        try {
			date_default_timezone_set('America/Bogota');
			// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);
			$firestore = (new Factory)
				->withServiceAccount($serviceAccount)
			->createFirestore();

			$collectionReference = $firestore->collection('revisionesvehiculo');
			$snapshot = $collectionReference->documents();
			// echo "<br/>opcion editada = ".$opcion['id_opcion'].' : '.$opcion['nombre'];

			$transaction = Yii::$app->db->beginTransaction();
			$array_data = [];
			foreach ($snapshot AS $value) {
				$array_data = [
					'id_empresa' => $value->get('id_empresa'),
					'id_revision' => $value->get('id_revision'),
					'img' => $value->get('img'),
					'img2' => $value->get('img2'),
				];

				$revision_modificada = false;
				$array_bloques_revision = [];
				for($bloque = 1;$bloque <= $this->nro_bloques;$bloque++){
					$bloque_modificado = null;
					if($value->existencia('bloque'.$bloque)) {
						$array_bloque = [];
						foreach($value->get('bloque'.$bloque) AS $id => $name){
							if($id == $opcion['id_opcion']){
								$array_bloque[$id] = $opcion['nombre'];
								$bloque_modificado = $value->get('key');
							}else{
								$array_bloque[$id] = $name;
							}
						}

						if($bloque_modificado){
							$revision_modificada = true;
							$array_bloques_revision["bloque$bloque"] = $array_bloque;
							$array_bloques_revision["label_bloque$bloque"] = $value->get('label_bloque'.$bloque);
						}else{
							$array_bloques_revision["bloque$bloque"] = $array_bloque;
							$array_bloques_revision["label_bloque$bloque"] = $value->get('label_bloque'.$bloque);
						}
					}
				}

				if($revision_modificada){
					$array_data = array_merge($array_data, $array_bloques_revision);
					$revision = $collectionReference->document($value->get('key'));
					$revision->set($array_data, false);
				}
			}
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar los reportes para activos creados desde la versión móvil'));exit;
		}
	}

    public function campos_revisiones_preoperacionales_firestore($campo){
        try {
			date_default_timezone_set('America/Bogota');
			// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);
			$firestore = (new Factory)
				->withServiceAccount($serviceAccount)
			->createFirestore();

			$collectionReference = $firestore->collection('revisionesvehiculo');
			$snapshot = $collectionReference->documents();
			// echo "<br/>campo editada = ".$campo['id_campo'].' : '.$campo['nombre'];

			$transaction = Yii::$app->db->beginTransaction();
			$array_data = [];
			foreach ($snapshot AS $value) {
				if(in_array(Yii::$app->user->identity->id_empresa, $value->get('id_empresa'))){
					$array_data = [
						'id_empresa' => $value->get('id_empresa'),
						'id_revision' => $value->get('id_revision'),
						'img' => $value->get('img'),
						'img2' => $value->get('img2'),
					];

					$revision_modificada = false;
					$array_bloques_revision = [];
					for($bloque = 1;$bloque <= $this->nro_bloques;$bloque++){
						$bloque_modificado = null;
						if($value->existencia('id_bloque'.$bloque)) {
							// Verificar campo editado en la revision firestore
							if(trim($value->get('id_bloque'.$bloque)) == trim($campo['id_campo'])){
								$campo_opciones = [];
								foreach($campo->campoOpcions AS $dataOpciones){
									$campo_opciones[$dataOpciones->id_opcion] = $dataOpciones->opcion->nombre;
								}

								if ($value->get('bloque'.$bloque) == $campo_opciones) {
									// echo "Los arrays son iguales.";
									$array_bloque = $value->get('bloque'.$bloque);
								} else {
									// echo "Los arrays son diferentes.";
									$bloque_modificado = $value->get('key');
									$array_bloque = $campo_opciones;
								}
							}

							$array_bloques_revision["id_bloque$bloque"] = $value->get('id_bloque'.$bloque);

							if($bloque_modificado){
								$revision_modificada = true;
								$array_bloques_revision["bloque$bloque"] = $array_bloque;
								$array_bloques_revision["label_bloque$bloque"] = trim($campo['label']);
							}else{
								$array_bloques_revision["bloque$bloque"] = $value->get('bloque'.$bloque);
								$array_bloques_revision["label_bloque$bloque"] = $value->get('label_bloque'.$bloque);
							}
						}
					}

					if($revision_modificada){
						$array_data = array_merge($array_data, $array_bloques_revision);
						$revision = $collectionReference->document($value->get('key'));
						$revision->set($array_data, false);
					}
				}
			}
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar los reportes para activos creados desde la versión móvil'));exit;
		}
	}

    public function tipo_alistamiento_firestore($tipoalistamiento, $archivos, $archivosEliminados = null){
       try {
			date_default_timezone_set('America/Bogota');
			// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);
			$firestore = (new Factory)
				->withServiceAccount($serviceAccount)
			->createFirestore();

			// Configurar Google Cloud Storage
			$storage = new StorageClient([
				'keyFile' => json_decode(file_get_contents(__DIR__ . Yii::$app->params['json_service_firestore']), true),
			]);
			$bucket = $storage->bucket(Yii::$app->params['bucket_firestore']);

			$collectionReference = $firestore->collection('revisionesvehiculo');
			$snapshot = $collectionReference->documents();

			// echo "<pre>";print_r($tipoalistamiento);
			$id_alistamiento = $tipoalistamiento->id_tipo_alistamiento;
			if($tipoalistamiento->clase == 'REVISION PREOPERACIONAL'){
				foreach($tipoalistamiento->revisions AS $dataRev){
					if($dataRev->activate == 1){
						$id_alistamiento = $dataRev->id_revision;
					}
				}
			}

			// echo "<br/>tipoalistamiento = ".$id_alistamiento.' : '.$tipoalistamiento->nombre;
			$nombre_revision = $tipoalistamiento->nombre.(Yii::$app->params['PrefijoEmpresa']?(' '.Yii::$app->params['PrefijoEmpresa']):'').' '.Yii::$app->user->identity->id_empresa;

			$transaction = Yii::$app->db->beginTransaction();
			$array_data = [];
			$existencia = 'NO';
			$data_rev_existente = [];
			foreach ($snapshot AS $value) {
				if($value->get('id_revision') == $id_alistamiento && in_array(Yii::$app->user->identity->id_empresa, $value->get('id_empresa'))){
					$existencia = 'SI';
					$data_rev_existente = $value;
				}
			}

			if($existencia == 'NO'){
				$array_id_bloques = [];
				$array_label_bloques = [];
				$array_data_bloques = [];
				foreach($tipoalistamiento->tipoAlistamientoCampos AS $keytipoalistamientocampos => $tipoalistamientocampos){
					if($tipoalistamientocampos->activate == 1){
						$nro = $keytipoalistamientocampos+1;
						$campo_opciones = [];
						foreach($tipoalistamientocampos->campo->campoOpcions AS $dataOpciones){
							$campo_opciones[$dataOpciones->id_opcion] = $dataOpciones->opcion->nombre;
						}

						$array_id_bloques["id_bloque$nro"] = (string)$tipoalistamientocampos->campo->id_campo;
						$array_label_bloques["label_bloque$nro"] = $tipoalistamientocampos->campo->label;
						$array_data_bloques["bloque$nro"] = $campo_opciones;
					}
				}

				$array_data = [
					'id_empresa' => ['0'=> Yii::$app->user->identity->id_empresa],
					'id_revision' => (string)$id_alistamiento,
				];

				if(isset($archivos['imagen1'])){
					$rutaImagen1 = $archivos['imagen1'];
					// Subir archivo a Google Cloud Storage
					$token = uniqid();
					$object = $bucket->upload(
						fopen($rutaImagen1, 'r'),
						[
							'name' => Yii::$app->user->identity->empresa.'/'.$nombre_revision.'/'.basename($rutaImagen1), // Nombre con el que se guardará en el bucket
							'metadata' => [
								'firebaseStorageDownloadTokens' => $token, // Genera un token único
							]
						]
					);

					// Obtener el url storage del archivo subido
					$objectName = $object->name();
					$bucketEncoded = urlencode(Yii::$app->params['bucket_firestore']);
					$fileEncoded = urlencode($objectName);
					$urlPublica = "https://firebasestorage.googleapis.com/v0/b/{$bucketEncoded}/o/{$fileEncoded}?alt=media&token={$token}";
					$array_imagenes['img'] = $urlPublica;
				}

				if(isset($archivos['imagen2'])){
					$rutaImagen2 = $archivos['imagen2'];

					// Subir archivo a Google Cloud Storage
					$token = uniqid();
					$object = $bucket->upload(
						fopen($rutaImagen2, 'r'),
						[
							'name' => Yii::$app->user->identity->empresa.'/'.$nombre_revision.'/'.basename($rutaImagen2), // Nombre con el que se guardará en el bucket
							'metadata' => [
								'firebaseStorageDownloadTokens' => $token, // Genera un token único
							]
						]
					);

					// Obtener el url storage del archivo subido
					$objectName = $object->name();
					$bucketEncoded = urlencode(Yii::$app->params['bucket_firestore']);
					$fileEncoded = urlencode($objectName);
					$urlPublica = "https://firebasestorage.googleapis.com/v0/b/{$bucketEncoded}/o/{$fileEncoded}?alt=media&token={$token}";
					$array_imagenes['img2'] = $urlPublica;
				}

				if($array_imagenes){
					$array_data = array_merge($array_data, $array_imagenes, $array_id_bloques, $array_label_bloques, $array_data_bloques);
				}else{
					$array_data = array_merge($array_data, $array_id_bloques, $array_label_bloques, $array_data_bloques);
				}

				$revision = $collectionReference->document($nombre_revision);
				$revision->set($array_data, true);
			}else{
				$array_data_actual = [
					'id_empresa' => $data_rev_existente['id_empresa'],
					'id_revision' => $data_rev_existente['id_revision'],
					'img' => !empty($data_rev_existente['img'])?$data_rev_existente['img']:'',
					'img2' => !empty($data_rev_existente['img2'])?$data_rev_existente['img2']:'',
				];

				$array_bloques_revision = [];
				for($bloque = 1;$bloque <= $this->nro_bloques;$bloque++){
					$bloque_modificado = null;
					if($data_rev_existente->existencia('id_bloque'.$bloque)) {
						$array_bloques_revision["id_bloque$bloque"] = $data_rev_existente->get('id_bloque'.$bloque);
						$array_bloques_revision["bloque$bloque"] = $data_rev_existente->get('bloque'.$bloque);
						$array_bloques_revision["label_bloque$bloque"] = $data_rev_existente->get('label_bloque'.$bloque);
					}
				}
				$array_data_actual = array_merge($array_data_actual, $array_bloques_revision);

				$array_id_bloques = [];
				$array_label_bloques = [];
				$array_data_bloques = [];
				foreach($tipoalistamiento->tipoAlistamientoCampos AS $keytipoalistamientocampos => $tipoalistamientocampos){
					if($tipoalistamientocampos->activate == 1){
						$nro = $keytipoalistamientocampos+1;
						$campo_opciones = [];
						foreach($tipoalistamientocampos->campo->campoOpcions AS $dataOpciones){
							$campo_opciones[$dataOpciones->id_opcion] = $dataOpciones->opcion->nombre;
						}

						$array_id_bloques["id_bloque$nro"] = (string)$tipoalistamientocampos->campo->id_campo;
						$array_label_bloques["label_bloque$nro"] = $tipoalistamientocampos->campo->label;
						$array_data_bloques["bloque$nro"] = $campo_opciones;
					}
				}

// echo "<pre>archivos = ";print_r($archivos);
// echo "<pre>archivosEliminados = ";print_r($archivosEliminados);die;
// echo "<pre>tipoalistamiento attributes = ";print_r($tipoalistamiento->attributes->imagen2);
// echo "<pre>tipoalistamiento oldAttributes = ";print_r($tipoalistamiento->oldAttributes->imagen2);
// echo "data_rev_existente img ".(!empty($data_rev_existente['img'])?$data_rev_existente['img']:null);
// echo "data_rev_existente img2 ".(!empty($data_rev_existente['img2'])?$data_rev_existente['img2']:null);

				// Si se suben nuevos arhivos
				$img = null;
				if(isset($archivos['imagen1'])){
					$rutaImagen1 = $archivos['imagen1'];
					
					// Subir archivo a Google Cloud Storage
					$token = uniqid();
					$object = $bucket->upload(
						fopen($rutaImagen1, 'r'),
						[
							'name' => Yii::$app->user->identity->empresa.'/'.$nombre_revision.'/'.basename($rutaImagen1), // Nombre con el que se guardará en el bucket
							'metadata' => [
								'firebaseStorageDownloadTokens' => $token, // Genera un token único
							]
						]
					);

					// Obtener el url storage del archivo subido
					$objectName = $object->name();
					$bucketEncoded = urlencode(Yii::$app->params['bucket_firestore']);
					$fileEncoded = urlencode($objectName);
					$urlPublica = "https://firebasestorage.googleapis.com/v0/b/{$bucketEncoded}/o/{$fileEncoded}?alt=media&token={$token}";
					$img = $urlPublica;
				}

				$img2 = null;
				if(isset($archivos['imagen2'])){
					$rutaImagen2 = $archivos['imagen2'];

					// Subir archivo a Google Cloud Storage
					$token = uniqid();
					$object = $bucket->upload(
						fopen($rutaImagen2, 'r'),
						[
							'name' => Yii::$app->user->identity->empresa.'/'.$nombre_revision.'/'.basename($rutaImagen2), // Nombre con el que se guardará en el bucket
							'metadata' => [
								'firebaseStorageDownloadTokens' => $token, // Genera un token único
							]
						]
					);

					// Obtener el url storage del archivo subido
					$objectName = $object->name();
					$bucketEncoded = urlencode(Yii::$app->params['bucket_firestore']);
					$fileEncoded = urlencode($objectName);
					$urlPublica = "https://firebasestorage.googleapis.com/v0/b/{$bucketEncoded}/o/{$fileEncoded}?alt=media&token={$token}";
					$img2 = $urlPublica;
				}

				$img = !empty($img)?$img:(!empty($data_rev_existente['img'])?$data_rev_existente['img']:'');
				$img2 = !empty($img2)?$img2:(!empty($data_rev_existente['img2'])?$data_rev_existente['img2']:'');

				// Si eliminan los arhivos borrados
				if(!$tipoalistamiento->imagen1){
					$objectName1 = Yii::$app->user->identity->empresa.'/'.$nombre_revision.'/'.$archivosEliminados['imagen1']; // El nombre del archivo que subiste
					$object1 = $bucket->object($objectName1); // Obtenemos el objeto del bucket
					if ($object1->exists()) {
						// Eliminar el archivo del bucket
						$object1->delete();
						// echo "<br/>Archivo eliminado exitosamente.";
					} else {
						// echo "<br/>El archivo no existe.";
					}
					
					$img = '';
				}
				if(!$tipoalistamiento->imagen2){
					$objectName2 = Yii::$app->user->identity->empresa.'/'.$nombre_revision.'/'.$archivosEliminados['imagen2']; // El nombre del archivo que subiste
					$object2 = $bucket->object($objectName2); // Obtenemos el objeto del bucket
					if ($object2->exists()) {
						// Eliminar el archivo del bucket
						$object2->delete();
						// echo "<br/>Archivo eliminado exitosamente.";
					} else {
						// echo "<br/>El archivo no existe.";
					}

					$img2 = '';
				}

				$array_data_nueva = [
					'id_empresa' => $data_rev_existente['id_empresa'],
					'id_revision' => $data_rev_existente['id_revision'],
					'img' => $img,
					'img2' => $img2,
				];

				$array_data_nueva = array_merge($array_data_nueva, $array_id_bloques, $array_label_bloques, $array_data_bloques);
// echo "<pre>array_data_actual = ";print_r($array_data_actual);
// echo "<pre>array_data_nueva = ";print_r($array_data_nueva);
// die;
				if($array_data_actual != $array_data_nueva){
					$revision = $collectionReference->document($nombre_revision);
					$revision->set($array_data_nueva, false);
				}
			}
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar los reportes para activos creados desde la versión móvil'));exit;
		}
	}

    public function importar_revisiones_preoperacionales_firestore(){
        try {
			date_default_timezone_set('America/Bogota');
			// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);
			$firestore = (new Factory)
				->withServiceAccount($serviceAccount)
			->createFirestore();

			$collectionReference = $firestore->collection('messages');
			$snapshot = $collectionReference->documents();

			$transaction = Yii::$app->db->beginTransaction();
			$array_data = [];
			foreach ($snapshot AS $value) {
// echo "<pre>",print_r($value->get('fecha'));die;
				// Validar que la revision firestore exista a la empresa
				if(trim($value->get('IdEmpresa')) == trim(Yii::$app->user->identity->id_empresa)){
					$key_firebase = '';

					$existentes = Alistamiento::find()
						->where("key_firebase=:key_firebase", [":key_firebase" => $value->get('fecha')])
					->One();

					// Consultar si la revision existe en administremos
					if(!$existentes){
						$vehiculo = Activo::find()
							->where("upper(id_activo)=:id_activo AND id_version_pesv=:id_version_pesv", [":id_activo" => trim($value->get('IdVehiculo')), 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
						->One();
						// Validar que el vehiculo de la revision firestore exista a la empresa
						if($vehiculo){
							if($value->existencia('ValorVariable') && $value->get('fecha') && $value->get('CodigoActivo')) {
								$fecha = str_replace('T', ' ', substr($value->get('fecha'), 0 , 19));

								$id_empleado = $value->get('IdEmpleado');
								$usuario = UsuarioEmpleado::find()
									->where("trim(id_empleado)=:id_empleado", [":id_empleado" => $id_empleado])
								->One();

								$variable_control = null;
								foreach($vehiculo->variableControlActivos AS $valvca){
									if($valvca->activate == 1 && $valvca->id_variable_control == $value->get('IdVariableControl') ){
										$variable_control = $valvca->variableControl->nombre;
									}
								}

								if(is_array($value->get('novedades'))){
									// Se hace el ciclo por si existe mas de una novedad
									foreach($value->get('novedades') AS $keyNov => $dataNov){
										// echo "<pre>$keyNov ";print_r($dataNov);
										// echo "<pre>Item ";print_r($dataNov['Item']);
										// echo "<pre>Observaciones ";print_r($dataNov['Observaciones']);

										$array_novedades = [];
										if($dataNov['Observaciones']){
											// foreach($dataNov['Observaciones'] AS $keyObs => $dataObs){
												$array_novedades[$dataNov['Item']['Id']] = [
													'Novedad' => $dataNov['Item']['Valor'],
													'Observacion' => $dataNov['Observaciones']['Observacion1']['Texto'],
													'Imagenes' => $dataNov['Observaciones']['Observacion1']['Imagenes'],
												];
											// }
										}else{
											$array_novedades[$dataNov['Item']['Id']] = [
												'Novedad' => $dataNov['Item']['Valor'],
											];
										}

										$array_data[$value->get('fecha')][$value->get('CodigoActivo').'-novedad'][] = [
											'novedad' => $array_novedades,
											'id_variable_control' => $value->get('IdVariableControl'),
											'variable_control' => $variable_control,
											'valor_variable' => $value->get('ValorVariable'),
											'combustible' => $value->get('combustible'),
											'fecha_reporte' => $fecha,
											'id_activo' => $value->get('IdVehiculo'),
											'codigo' => Activo::findOne(['id_activo' => $value->get('IdVehiculo')])->codigo, // $value->get('CodigoActivo'),
											'placa' => $vehiculo->placa,
											'fecha' => $value->get('fecha'),
											'id' => $usuario['id'],
											'id_empleado' => $id_empleado,
											'key' => $value->get('key'),
											'ConexionInternet' => $value->get('ConexionInternet')==1?'true':'false',
											'fotos' => null,
											'ubicacion' => $value->get('coordenadas')['latitude'].','.$value->get('coordenadas')['longitude'],
											'versionApp' => $value->get('versionApp'),
											'creador' => strtoupper($usuario->empleado->nombre).' '.strtoupper($usuario->empleado->apellido),
											'id_empleado_operador' => $value->existencia('IdEmpleadoOperador')?$value->get('IdEmpleadoOperador'):NULL,
										];
									}
								}else{
									$array_data[$value->get('fecha')][$value->get('CodigoActivo')] = [
										'novedad' => trim($value->get('novedades')),
										'id_variable_control' => $value->get('IdVariableControl'),
										'variable_control' => $variable_control,
										'valor_variable' => $value->get('ValorVariable'),
										'combustible' => $value->get('combustible'),
										'fecha_reporte' => $fecha,
										'id_activo' => $value->get('IdVehiculo'),
										'codigo' => Activo::findOne(['id_activo' => $value->get('IdVehiculo')])->codigo, // $value->get('CodigoActivo'),
										'placa' => $vehiculo->placa,
										'fecha' => $value->get('fecha'),
										'id' => $usuario['id'],
										'id_empleado' => $id_empleado,
										'key' => $value->get('key'),
										'ConexionInternet' => $value->get('ConexionInternet')==1?'true':'false',
										'fotos' => null,
										'ubicacion' => $value->get('coordenadas')['latitude'].','.$value->get('coordenadas')['longitude'],
										'versionApp' => $value->get('versionApp'),
										'creador' => strtoupper(trim($usuario->empleado->nombre)).' '.strtoupper(trim($usuario->empleado->apellido)),
										'id_empleado_operador' => $value->existencia('IdEmpleadoOperador')?$value->get('IdEmpleadoOperador'):NULL,
									];
								}
							}
						}
					}
				}
			}
			ksort($array_data);//Se ordena por fecha de creacion de la revisión.

			//Se guarda backup de revisiones creadas en la APP
			if(!empty($array_data)){
				$backup = $this->archivoBackup($array_data);
			}
// echo "<pre>array_data = ";print_r($array_data);die;

			$id_fuente = "SYSRP";
			$id_modo_deteccion = ModoDeteccion::findOne(['cod_system' => $id_fuente])->id_modo_deteccion;
			$array_data_correos = [];
			$array_revisiones_firestore = [];
			// Se recorre todas las revisiones obtenidas de firestore
			foreach ($array_data AS $key => $value) {
// // echo "<pre>===================================================================================>$key = ";  print_r($value);
				// Obtener el numero de revisión para asignar al guardar en admnistremos
				$nro_revision = Alistamiento::find()
					->innerJoinWith('activo', 'activo.id_activo = Alistamiento.id_activo')
					->where("alistamiento.activate=:activate AND activo.activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
				->max('nro_revision');
				// Se recorre cada una de las revisiones obtenidas de firestore. Para obtener las novedades contenidas en dicha revision
				foreach ($value AS $keyRev => $dataRev) {
// echo "<pre>$keyRev = ";print_r($dataRev);
					$lista_novedades_correo = null;
					$lista_observaciones_correo = null;

					// Si existe la posicion novedad es "Revisión Sin Novedad"
					if($dataRev['novedad']){
						$array_revisiones_firestore[$dataRev['key']] = $dataRev['key'];
						$dataRev['id_fuente'] = $id_fuente;
						$dataRev['id_modo_deteccion'] = $id_modo_deteccion;
						if(!$this->insertarNovedad($nro_revision, $dataRev, $transaction)){
							return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar los reportes para activos creados desde la versión móvil'));exit;
						}

						$id_activo = $dataRev['id_activo'];
						$id_variable_control = $dataRev['id_variable_control'];
						$fecha_reporte = $dataRev['fecha_reporte'];
						$valor_variable = $dataRev['valor_variable'];
						
					}else{
						// Para obtener las novedades contenidas en dicha revision
						foreach ($dataRev AS $keyNov => $dataNov) {
							$array_revisiones_firestore[$dataNov['key']] = $dataNov['key'];

							// Se recorre data la novedad
							foreach ($dataNov['novedad'] AS $keyNov2 => $dataNov2) {
								// echo "<pre>id_pregunta = ";print_r($keyNov2);
								$dataNov['id_pregunta'] = $keyNov2;
								$dataNov['novedad'] = $dataNov2['Novedad'];
								$dataNov['observacion'] = $dataNov2['Observacion'];
								$dataNov['imagenes'] = $dataNov2['Imagenes'];
								$dataNov['id_fuente'] = $id_fuente;
								$dataNov['id_modo_deteccion'] = $id_modo_deteccion;

								if(!$this->insertarNovedad($nro_revision, $dataNov, $transaction)){
									return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar los reportes para activos creados desde la versión móvil'));exit;
								}

								$lista_novedades_correo[] = $dataNov2['Novedad'];
								$lista_observaciones_correo[] = $dataNov2['Observacion'];
							}

							$id_activo = $dataNov['id_activo'];
							$id_variable_control = $dataNov['id_variable_control'];
							$fecha_reporte = $dataNov['fecha_reporte'];
							$valor_variable = $dataNov['valor_variable'];
							$id_empleado = $dataNov['id_empleado'];
						}

						// Envio de correo solo cuando haya novedades
						$array_data_correos = [
							'usuario_registrado' => $dataNov['creador'],
							'nro_revision' => isset($nro_revision)?($nro_revision+1):1,
							'fecha_reporte' => $dataNov['fecha_reporte'],
							'codigo' => $dataNov['codigo'],
							'placa' => $dataNov['placa'],
							'variable_control' => $dataNov['variable_control'],
							'valor_variable' => $dataNov['valor_variable'],
							'combustible' => $dataNov['combustible'],
							'novedad' => $lista_novedades_correo,
							'instruccion_recibida' => $lista_observaciones_correo,
						];

						// echo "<pre>array_data_correos = ";print_r($array_data_correos);
						$mensaje=(new consultas)->correoRevisionPreoperacional($array_data_correos);
						// echo "mensaje = ".$mensaje;
						$array_correos_empresa=(new consultas)->consultarDestinatariosCorreos($id_empleado,14);
						// echo "<pre>array_correos_empresa = ";print_r($array_correos_empresa);
						foreach ($array_correos_empresa as $id_empresa => $value) {
							$this->sendMail($mensaje, $value);
						}
					}

					// Almacenar los valores de variable de control por activo
					$array_data_valores_variable_control[$id_activo][$id_variable_control][] = [
						'fecha_reporte' => $fecha_reporte,
						'valor_variable' => $valor_variable
					];
				}
			}

			// Actualizar variable de control
			if(in_array($id_fuente, Yii::$app->params['fuente_actualizacion_varcontrol_activa'])) {
				// echo "<pre>array_data_valores_variable_control = ";print_r($array_data_valores_variable_control);
				foreach($array_data_valores_variable_control AS $idactivo => $data){
					foreach($data AS $idvariablecontrol => $data2){
						ValorVariableActivo::updateAll(['activate' => 0], 'id_activo = '.$idactivo.' AND id_variable_control = '.$idvariablecontrol);
						$ValorVariableActivo = new ValorVariableActivo();
						$ValorVariableActivo->id_variable_control = (string)$idvariablecontrol;
						$ValorVariableActivo->valor_variable = $data2['valor_variable'];
						$ValorVariableActivo->usuario_id = Yii::$app->user->id;
						$ValorVariableActivo->fecha_creacion = date('Y-m-d H:i:s');
						$ValorVariableActivo->activate = 1;
						$ValorVariableActivo->id_activo = (string)$idactivo;
						$ValorVariableActivo->fecha_lectura = $data2['fecha_reporte'];
						$ValorVariableActivo->fuente_actualizacion = $id_fuente;
						if(!$ValorVariableActivo->save()){
							Yii::error("No se pudo guardar valor variable en el alistamiento: " . print_r($ValorVariableActivo->getErrors(), true), "error", "application.controller.VehiculoController");
							$transaction->rollback();
						}
					}
				}
			}

			$transaction->commit();

			// Se eliminan las revisiones en firestore
			// echo "<pre>array_revisiones_firestore = ";print_r($array_revisiones_firestore);die;
			$count = count($array_revisiones_firestore ?? []);
            if($count > 0) {
				foreach($array_revisiones_firestore AS $key => $value){
					$firestore->collection('messages')->document($value)->delete();
				}
			}

			return json_encode(array('success' => 1, 'msg' => 'Se importó correctamente la información de las revisiones, alistamientos e inspecciones desde la versión móvil'));exit;
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar los reportes para activos creados desde la versión móvil'));exit;
		}
	}

	public function importar_solicitud_novedades_firestore(){
       try {
			date_default_timezone_set('America/Bogota');
			// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);
			$firestore = (new Factory)
				->withServiceAccount($serviceAccount)
			->createFirestore();

			$collectionReference = $firestore->collection("solicitudnovedades");
			$snapshot = $collectionReference->documents();
// echo "<pre>snapshot = ";print_r($snapshot);die('--');
			
			$transaction = Yii::$app->db->beginTransaction();
			$array_data = [];
			foreach ($snapshot AS $value) {
// echo "<pre>",print_r($value->get('fecha'));die;
				// Validar que la revision firestore exista a la empresa
				if(trim($value->get('IdEmpresa')) == trim(Yii::$app->user->identity->id_empresa)){
					$key_firebase = '';

					$existentes = Alistamiento::find()
						->where("key_firebase=:key_firebase", [":key_firebase" => $value->get('fecha')])
					->One();

					// Consultar si la revision existe en administremos
					if(!$existentes){
						$vehiculo = Activo::find()
							->where("upper(id_activo)=:id_activo AND id_version_pesv=:id_version_pesv", [":id_activo" => trim($value->get('IdVehiculo')), 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
						->One();
						// Validar que el vehiculo de la revision firestore exista a la empresa
						if($vehiculo){
							
							// echo "<pre>";print_r($vehiculo->codigo);die;
							
							if($value->existencia('ValorVariable') && $value->get('fecha') && $value->get('IdVehiculo')) {
								$fecha = str_replace('T', ' ', substr($value->get('fecha'), 0 , 19));

								$id_empleado = $value->get('IdEmpleado');
								$usuario = UsuarioEmpleado::find()
									->where("trim(id_empleado)=:id_empleado", [":id_empleado" => $id_empleado])
								->One();

								$variable_control = null;$IdVariableControl=null;
								foreach($vehiculo->variableControlActivos AS $valvca){
									if($valvca->activate == 1 &&  $valvca->num_variable == 1){
										$id_variable_control = $valvca->variableControl->id_variable_control;
										$variable_control = $valvca->variableControl->nombre;
									}
								}

								$array_novedades[0] = [
									'Novedad' => $value->get('novedad')['Texto'],
									'Imagenes' => $value->get('novedad')['Imagenes'],
								];

								$array_data[$value->get('fecha')][$value->get('IdVehiculo')] = [
									'novedad' => $array_novedades,
									'id_variable_control' => $id_variable_control,
									'variable_control' => $variable_control,
									'valor_variable' => $value->get('ValorVariable'),
									'combustible' => 0,
									'id_modo_deteccion' => $value->get('idModoDeteccion'),
									'id_subproceso' => $value->get('idSubproceso'),
									'fecha_reporte' => $fecha,
									'id_activo' => $value->get('IdVehiculo'),
									'codigo' => $vehiculo->codigo,
									'placa' => $vehiculo->placa,
									'fecha' => $value->get('fecha'),
									'id' => $usuario['id'],
									'id_empleado' => $id_empleado,
									'key' => $value->get('key'),
									'ubicacion' => $value->get('coordenadas')['latitude'].','.$value->get('coordenadas')['longitude'],
									'versionApp' => $value->get('versionApp'),
									'creador' => strtoupper($usuario->empleado->nombre).' '.strtoupper($usuario->empleado->apellido),
								];
							}
						}
					}
				}
			}
			ksort($array_data);//Se ordena por fecha de creacion de la revisión.

// echo "<pre>array_data = ";print_r($array_data);die;

			$id_fuente = "SYSSN";
			$array_solnavedad_firestore = [];
			// Se recorre todas las solicitudes obtenidas de firestore
			foreach ($array_data AS $key => $value) {
// echo "<pre>===================================================================================>$key = ";  print_r($value);
				// Obtener el numero de revisión para asignar al guardar en admnistremos
				$nro_revision = Alistamiento::find()
					->innerJoinWith('activo', 'activo.id_activo = Alistamiento.id_activo')
					->where("alistamiento.activate=:activate AND activo.activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
				->max('nro_revision');
				// Se recorre cada una de las solicitudes obtenidas de firestore. Para obtener las novedades contenidas en dicha solicitud
				foreach ($value AS $keyNov => $dataNov) {
// echo "<pre>$keyNov = ";print_r($dataNov);

					$array_solnavedad_firestore[$dataNov['key']] = $dataNov['key'];

					// Se recorre data la novedad
					foreach ($dataNov['novedad'] AS $keyNov2 => $dataNov2) {
						$dataNov['id_pregunta'] = null;
						$dataNov['novedad'] = $dataNov2['Novedad'];
						$dataNov['imagenes'] = $dataNov2['Imagenes'];
						$dataNov['id_fuente'] = $id_fuente;

						if(!$this->insertarNovedad($nro_revision, $dataNov, $transaction)){
							return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar los reportes para activos creados desde la versión móvil'));exit;
						}
					}
				}
			}

			$transaction->commit();

			// Se eliminan las revisiones en firestore
			// echo "<pre>array_solnavedad_firestore ";print_r($array_solnavedad_firestore);

			$count = count($array_solnavedad_firestore ?? []);
            if($count > 0) {
				foreach($array_solnavedad_firestore AS $key => $value){
					$firestore->collection('solicitudnovedades')->document($value)->delete();
				}
			}

			return json_encode(array('success' => 1, 'msg' => 'Se importó correctamente la información de las solicitudes de novedades desde la versión móvil'));exit;
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp->getMessage());
			// echo 'Detalles: ', $sp->getTraceAsString();
			// die;
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar novedades para activos creados desde la versión móvil'));exit;
		}
	}

	private function insertarNovedad($nro_revision, $dataRev, $transaction){
		try{
			// echo "<pre>$nro_revision = ";print_r($dataRev);die;
			$alistamiento = new Alistamiento();
			$alistamiento->fecha_reporte = $dataRev['fecha_reporte'];
			$alistamiento->fecha_creacion = date("Y-m-d H:i:s");
			$alistamiento->novedad = $dataRev['novedad'];
			$alistamiento->id_variable_control = $dataRev['id_variable_control'];
			$alistamiento->valor_variable = $dataRev['valor_variable'];
			$alistamiento->instruccion_recibida = $dataRev['Observacion'];
			$alistamiento->combustible = $dataRev['combustible'];
			$alistamiento->usuario_id = isset($dataRev['id'])?$dataRev['id']:1;
			$alistamiento->activate = 1;
			$alistamiento->id_activo = $dataRev['id_activo'];
			$alistamiento->codigo = $dataRev['codigo'];
			$alistamiento->placa = $dataRev['placa'];
			$alistamiento->id_pregunta = $dataRev['id_pregunta'];
			$alistamiento->nro_revision = isset($nro_revision)?($nro_revision+1):1;
			$alistamiento->tipo = $dataRev['id_fuente'];
			$alistamiento->id_modo_deteccion = ($dataRev['id_modo_deteccion'])?$dataRev['id_modo_deteccion']:null;
			$alistamiento->id_subproceso = ($dataRev['id_subproceso'])?$dataRev['id_subproceso']:null;
			$alistamiento->key_firebase = $dataRev['fecha'];
			$alistamiento->id_area = Yii::$app->params['id_area_gestion_activos'];
			$alistamiento->fecha_solucion = '0000-00-00 00:00:00';
			$alistamiento->id_empleado_operador = $dataRev['id_empleado_operador'];
			$alistamiento->ubicacion_app = $dataRev['ubicacion'];
			$alistamiento->condiciones_revision_app = 'key='.$dataRev['key'].';versionApp='.$dataRev['versionApp'].';ConexionInternet='.$dataRev['ConexionInternet'];
			if(!$alistamiento->save()){
				// echo "<pre>"; print_r($alistamiento->getErrors());
				Yii::error("No se pudo guardar alistamiento : " . print_r($alistamiento->getErrors(), true).' : '.$dataRev['codigo'], "error", "application.controller.FuncionesController");
				$transaction->rollback();
				return false;
			}else{
				if($dataRev['imagenes']){
					foreach($dataRev['imagenes'] AS $Img){
						$SoporteAlistamiento = new SoporteAlistamiento();
						$SoporteAlistamiento->id_alistamiento = $alistamiento->id_alistamiento;
						$SoporteAlistamiento->id_pregunta = isset($dataRev['pregunta'])?$dataRev['pregunta']:null;
						$SoporteAlistamiento->nombre = $Img;
						$SoporteAlistamiento->usuario_id = Yii::$app->user->id;
						$SoporteAlistamiento->activate = 1;
						$SoporteAlistamiento->fecha_creacion = date('Y-m-d H:i:s');
						if(!$SoporteAlistamiento->save()){
							Yii::error("No se pudo guardar el soporte del alistamiento: " . print_r($SoporteAlistamiento->getErrors(), true), "error", "application.controller.FuncionesController");
							$transaction->rollback();
							return false;
						}
					}
				}
			}

			return true;
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error al insertar tabla alistamiento".  $sp, "error", "application.controller.ParteController");
		}
	}

    public function archivoBackup($array_data){
        try {
            date_default_timezone_set('America/Bogota');
            // $nombre_archivo = 'backups/'.date('Y-m-d H.i.s').'_Revisiones_'.Yii::$app->user->identity->empresa.'.txt'; 
            $nombre_archivo = 'backups/'.date('Y-m-d').'_Revisiones_'.Yii::$app->user->identity->empresa.'.txt'; 
            $contenido = date('Y-m-d H:i:s')."\r\n".json_encode($array_data)."\r\n\r\n"; 
            fopen($nombre_archivo, 'a+');

            // Asegurarse primero de que el archivo existe y puede escribirse sobre el. 
            if (is_writable($nombre_archivo)) { 
               // En nuestro ejemplo estamos abriendo $nombre_archivo en modo de adicion. 
               // El apuntador de archivo se encuentra al final del archivo, asi que 
               // alli es donde ira $contenido cuando llamemos fwrite(). 
               if (!$gestor = fopen($nombre_archivo, 'a')) { 
                    Yii::error("No se puede abrir el archivo ($nombre_archivo)");
                    return false;
               } 

               // Escribir $contenido a nuestro archivo abierto. 
               if (fwrite($gestor, $contenido) === FALSE) { 
                   Yii::error("No se puede escribir al archivo ($nombre_archivo)");
                   return false;
               } 
                
               // echo "&Eacute;xito, se escribi&oacute; ($contenido) al archivo ($nombre_archivo)"; 
               fclose($gestor);
               return true;
            } else {
                Yii::error("No se puede escribir sobre el archivo $nombre_archivo");
            }
        } catch (Exception $e) {
            Yii::error("Excepción capturada en consultar firebase: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
            return false;
        }
    }

    public function actualizar_conductor_firestore($responsables, $array_asignaciones_actuales, $id_revision, $activo, &$transaction, $model_orig=null){
		try {
			date_default_timezone_set('America/Bogota');
			// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);
			$firestore = (new Factory)
				->withServiceAccount($serviceAccount)
			->createFirestore();

			// Se importa revisiones preoperaciones creadas
            $objetos = new FuncionesController();
            $objetos->importar_revisiones_preoperacionales_firestore();

			// Queda pendiente por error presentado
			// -- vendor\morrislaptop\firestore-php\src\Query.php
			// -- vendor\morrislaptop\firestore-php\src\ApiClient.php
			// -- vendor\morrislaptop\firestore-php\src\ApiException.php
			// // Referencia a la colección
			// $collection = $firestore->collection('empresas');
			// $query = $collection->where("id_empresa", "EQUAL", "1");
			// $snapshot = $query->documents();
			// foreach ($snapshot as $document) {
				// echo $document->id(), PHP_EOL;
				// print_r($document->data());
			// }

			// Información empresa
			$collectionReference = $firestore->collection('empresas');
			$snapshot = $collectionReference->documents();
			foreach ($snapshot as $value) {
				if($value->existencia('id_administremos') && $value->existencia('id_administremos') == Yii::$app->user->identity->id_empresa)
					$id_empresa = $value->get('id_empresa');
				if($value->existencia('id_administremos') == '0' && $value->existencia('id_administremos') === Yii::$app->user->identity->id_empresa)
					$id_empresa = '0';
			}

			// Información variable control activo
			// echo "<pre>";print_r((new consultas)->variablesVehiculosEmpresa(null, null, $activo->id_activo));die;
			foreach((new consultas)->variablesVehiculosEmpresa(null, null, $activo->id_activo) AS $data){
				foreach($data AS $key => $data1){
					// echo "<pre>";print_r($data1);
					if(is_array($data1) && $data1['num_variable'] == 1){
						$id_variable_control = $key;
						// echo "<pre>";print_r($data1['valor_var']);
						$valor_variable = $data1['valor_var'];
						$valor_ied = $data1['iedmax'];
					}
				}
			}

			$id_activo = isset($activo->codigo) && !empty($activo->codigo)?$activo->codigo:$activo->placa;
			$collection = $firestore->collection('Vehiculos');
			// Se borra las asignaciones creadas
			foreach ($array_asignaciones_actuales as $key => $value) {
				$name = strtoupper($id_activo).'-'.$value;
				$firestore->collection('Vehiculos')->document($name)->delete();

				// Por si cambio el codigo, tambien borra las asignaciones con el anterior codigo
				$name = $model_orig['codigo'].'-'.$value;
				$firestore->collection('Vehiculos')->document($name)->delete();
			}

			// Se toma la ultima revision realizada que figure en el sistema
			$alistamiento = Alistamiento::find()
				->select('fecha_reporte, max(valor_variable) as valor_variable')
				->where('id_activo=:id_activo AND activate=:activate',[':id_activo' => $activo->id_activo ,':activate' => 1])
				->groupBy('fecha_reporte')
				->orderBy('fecha_reporte desc')
			->one();
			if($alistamiento->valor_variable){
				$valor_variable = $alistamiento->valor_variable;
			}

			if($responsables){
				$usuarios = UsuarioEmpleado::find()
					->where("id_empleado IN (".trim($responsables,',').")")
				->All();
				$lista_responsables = null;
				foreach ($usuarios as $key => $value) {
					$name = $id_activo.'-'.$value['id_empleado'];
					$vehiculo = $collection->document(strtoupper($name));	
					if($activo->activate == 1){
						$vehiculo->set([
							'combustible' => 0,
							'empresa' => '/empresas/empresa'.$id_empresa,
							'id' => $activo->id_activo,
							'id_empleado' => (string)$value['id_empleado'],
							'id_empresa' => $id_empresa,
							'id_revision' => $id_revision?$id_revision:0,
							'ied' => (string)$valor_ied,
							'id_variable_control' => $id_variable_control,
							'kilometraje' => $valor_variable,
							'nombre' => strtoupper($id_activo),
						]);
					}
				}
			}

			// return json_encode(array('success' => 1, 'msg' => 'Se actualizó la asociación de empleados-activos correctamente la información en la versión móvil'));exit;
		} catch (\Exception $sp) {
			// echo "<pre>Error conexion API firebase ";print_r($sp);
			Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
			return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar las asociaciones de empleados a los activos'));exit;
		}
    }

    public function actualizar_regis_acci_desde_firestore(){
        try {
			try {
				date_default_timezone_set('America/Bogota');
				// https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
				$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.Yii::$app->params['json_service_firestore']);
				$firestore = (new Factory)
					->withServiceAccount($serviceAccount)
				->createFirestore();

				$array_data=[];
				$transaction = Yii::$app->db->beginTransaction();
				$collectionReference = $firestore->collection('accidentes_incidentes');
				$snapshot = $collectionReference->documents();

				foreach ($snapshot as $value) {
					if(trim($value->get('id_empresa')) == trim(Yii::$app->user->identity->id_empresa)){
						$Usuario_registrado = Empleado::findOne(['id_empleado' => $value->get('user')]);
						$empleado = Empleado::findOne(['id_empleado' => $value->get('id_empleado')]);

						$array_data['empresa']= Yii::$app->user->identity->empresa;
						$array_data['usuario_registrado']= strtoupper($Usuario_registrado['nombre']).' '.strtoupper($Usuario_registrado['apellido']);
						$activo=Activo::findOne($value->get('idVehiculo'));
						$causa=Opcion::findOne(['id_opcion' => $value->get('idcausa')]);

						$registro = new AccidentesIncidentes();
						$registro->fecha_reporte = $value->get('fecha');
						$registro->lugar = $value->get('lugar');
						$registro->tipo_reporte = ($value->get('listaTipoAccidentesIncidentes') == 'Accidente')?1:2;

						$registro->id_empleado = $value->get('id_empleado');
						$registro->id_activo = $value->get('idVehiculo');
						$registro->id_causa =  $value->get('idcausa');
						$registro->descripcion = $value->get('descripcion');

						if($value->existencia('idagente') && $value->get('idagente')){
							$registro->ident_agente = $value->get('idagente');
						}

						if($value->existencia('nombreagente') && $value->get('nombreagente')){
							$registro->nom_agente = $value->get('nombreagente');
						}

						$registro->informe_agente = $value->get('informe')?1:0;
						$registro->ambulancia = $value->get('Ambulancia')?1:0;

						if($value->existencia('costo') && $value->get('costo')){
							$registro->costo = $value->get('costo');
						}

						$registro->usuario_id = $Usuario_registrado->usuarioEmpleados[0]->id;
						$registro->fecha_creacion = date('Y-m-d H:i:s');
						$registro->activate = 1;

						// $registro->clase_accidente
						// $registro->gravedad_accidente
						// $registro->favorabilidad
						// $registro->nro_ipat
						// $registro->dias_patios
						// $registro->valor_grua
						// $registro->valor_patios
						// $registro->valor_producido
						// $registro->valor_rodamiento
						$registro->key_firebase = $value->get('fecha_creacion');
						if(!$registro->save()){
							Yii::error("No se pudo guardar alistamiento desde app: " . print_r($registro->getErrors(), true), "error", "application.controller.VehiculoController");
							$transaction->rollback();
						}else{
							$array_data['id_registro']= $registro->id_accidentes_incidentes;
							$array_data['fecha_suceso']= $registro->fecha_reporte;
							$array_data['tipo_reporte']= $value->get('listaTipoAccidentesIncidentes');
							$array_data['lugar_suceso']= $value->get('lugar');
							$array_data['activo']= $activo['codigo'].' - '.$activo['nombre'];
							$array_data['empleado']= $empleado['nombre'].' '.$empleado['apellido'];
							$array_data['causa']= $causa['nombre'];
							$array_data['descripcion']= $registro->descripcion;

							// Importar soportes
							if($value->existencia('fotos') && $value->get('fotos')){
								foreach ($value->get('fotos') as $data_foto) {	
									$SoporteAccidentesIncidentes = new SoporteAccidentesIncidentes();
									$SoporteAccidentesIncidentes->id_accidentes_incidentes = $registro->id_accidentes_incidentes;
									$SoporteAccidentesIncidentes->nombre = $data_foto['url'];
									$SoporteAccidentesIncidentes->usuario_id = Yii::$app->user->id;
									$SoporteAccidentesIncidentes->activate = 1;
									$SoporteAccidentesIncidentes->fecha_creacion = date('Y-m-d H:i:s');
									if(!$SoporteAccidentesIncidentes->save()){
										Yii::error("No se pudo guardar el soporte del registro accidentes_incidentes: " . print_r($SoporteAccidentesIncidentes->getErrors(), true), "error", "application.controller.FuncionesController");
										$transaction->rollback();
										return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar el soporte accidentes_incidentes'));exit;
									}
								}
							}

							// Importar terceros
							$collectionReference = $firestore->collection('terceros_acci_inci');
							$valores = $collectionReference->documents();
							foreach ($valores AS $valor) {
								if($value->get('key') == $valor->get('key')){
									foreach($valor->data() AS $keyfield => $valor1){
										if($keyfield <> 'key'){
											$vehiculoTercero = new VehiculoTercero();
											$vehiculoTercero->marca = $valor1['marca'];
											$vehiculoTercero->placa = $valor1['placa'];
											$vehiculoTercero->nombre_aseguradora = $valor1['aseguradora'];
											$vehiculoTercero->usuario_id = Yii::$app->user->id;
											$vehiculoTercero->fecha_creacion = date('Y-m-d h:i:s');
											$vehiculoTercero->activate = 1;
											$vehiculoTercero->id_accidentes_incidentes = $registro->id_accidentes_incidentes;
											$vehiculoTercero->nombre = '';
											$vehiculoTercero->id_tipo_activo = 0;
											if(!$vehiculoTercero->save()){
												Yii::error("No se pudo guardar el vehiculo tercero para registroIncAcc: " . print_r($vehiculoTercero->getErrors(), true), "error", "application.controller.VictimasController");
												$transaction->rollback();
												echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
											}else{
												$firestore->collection('terceros_acci_inci')->document($valor->get('key'))->delete();
												Yii::error("insercion en terceros_acci_inci: " . $valor->get('key'), "error", "application.controller.VictimasController");
											}
										}
									}
								}
							}

							// Importar testigos
							$collectionReference = $firestore->collection('testigos_acci_inci');
							$valores = $collectionReference->documents();
							foreach ($valores AS $valor) {
								if($value->get('key') == $valor->get('key')){
									foreach($valor->data() AS $keyfield => $valor1){
										if($keyfield <> 'key'){
											$Testigo = new Testigo();
											$Testigo->nombre = $valor1['testigo'];
											$Testigo->telefono = $valor1['telefono'];
											$Testigo->direccion = $valor1['direccion'];
											$Testigo->usuario_id = Yii::$app->user->id;
											$Testigo->fecha_creacion = date('Y-m-d H:i:s');
											$Testigo->activate = 1;
											$Testigo->id_accidentes_incidentes = $registro->id_accidentes_incidentes;
											if(!$Testigo->save()){
												Yii::error("No se pudo gurdar el testigo para registroIncAcc: " . print_r($Testigo->getErrors(), true), "error", "application.controller.VictimasController");
												$transaction->rollback();
												echo json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
											}else{
												$firestore->collection('testigos_acci_inci')->document($valor->get('key'))->delete();
												Yii::error("insercion en testigos_acci_inci: " . $value->get('key'), "error", "application.controller.VictimasController");
											}
										}
									}
								}
							}

							$firestore->collection('accidentes_incidentes')->document($value->get('key'))->delete();
							Yii::error("insercion en accidentes_incidentes: " . $value->get('key'), "error", "application.controller.VictimasController");
						}
					}
				}

				if($array_data['causa']){
					// Generar la estructura del mensaje para el correo
					$mensaje=(new consultas)->correoAccidenteIncidente($array_data);
					// Traer los correos de destino del mensaje
					$array_correos_empresa=(new consultas)->consultarDestinatariosCorreos(null,15);
					foreach ($array_correos_empresa as $id_empresa => $value) {
						$this->sendMail($mensaje, $value);
					}
				}

				$transaction->commit();
				return json_encode(array('success' => 1, 'msg' => 'Se importó correctamente la información desde la versión móvil'));exit;
			} catch (\Exception $sp) {
				// echo "<pre>Error conexion API firebase ";print_r($sp);
				Yii::error("Error conexion API firebase ".  $sp, "error", "application.controller.ParteController");
				return json_encode(array('success' => 2, 'msg' => 'No se pudo guardar importar los reportes accidentes incidentes creados desde la versión móvil'));exit;
			}
        } catch (Exception $e) {
            Yii::error("Excepción capturada en consultar firebase: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Se actualiza la taxonomia de un nodo de una parte dada
	**/
    public function actualizar_taxonomia_parte($id_taxonomia){
        try {
			// echo "<pre>id_taxonomia : ";print_r($id_taxonomia);
			$datataxonomia = (new Consultas)->taxonomiaNodo($id_taxonomia);
			// echo "<pre>";print_r($datataxonomia);
			if(is_array($datataxonomia)){
				$datataxonomia = array_reverse($datataxonomia, $preserve_keys = true);

				// Se borra taxonomia actual
				TaxonomiaParte::deleteAll('id_estructura_arbol=:id_estructura_arbol', [':id_estructura_arbol' => $id_taxonomia]);

				// Se guarda nueva taxonomia
				$TaxonomiaParte = new TaxonomiaParte();
				$TaxonomiaParte->id_estructura_arbol = $id_taxonomia;
				$nivel = 1;
				foreach($datataxonomia AS $idnodo => $valuenodo){
					if($nivel == 1)
						$TaxonomiaParte->id_taxonomia_1 = $idnodo;
					if($nivel == 2)
						$TaxonomiaParte->id_taxonomia_2 = $idnodo;
					if($nivel == 3)
						$TaxonomiaParte->id_taxonomia_3 = $idnodo;
					if($nivel == 4)
						$TaxonomiaParte->id_taxonomia_4 = $idnodo;
					if($nivel == 5)
						$TaxonomiaParte->id_taxonomia_5 = $idnodo;
					if($nivel == 6)
						$TaxonomiaParte->id_taxonomia_6 = $idnodo;
					if($nivel == 7)
						$TaxonomiaParte->id_taxonomia_7 = $idnodo;
					if($nivel == 8)
						$TaxonomiaParte->id_taxonomia_8 = $idnodo;
					if($nivel == 9)
						$TaxonomiaParte->id_taxonomia_9 = $idnodo;
					if($nivel == 10)
						$TaxonomiaParte->id_taxonomia_10 = $idnodo;
					if($nivel == 11)
						$TaxonomiaParte->id_taxonomia_11 = $idnodo;
					if($nivel == 12)
						$TaxonomiaParte->id_taxonomia_12 = $idnodo;
					if($nivel == 13)
						$TaxonomiaParte->id_taxonomia_13 = $idnodo;
					if($nivel == 14)
						$TaxonomiaParte->id_taxonomia_14 = $idnodo;
					if($nivel == 15)
						$TaxonomiaParte->id_taxonomia_15 = $idnodo;
					if($nivel == 16)
						$TaxonomiaParte->id_taxonomia_16 = $idnodo;
					if($nivel == 17)
						$TaxonomiaParte->id_taxonomia_17 = $idnodo;
					if($nivel == 18)
						$TaxonomiaParte->id_taxonomia_18 = $idnodo;
					if($nivel == 19)
						$TaxonomiaParte->id_taxonomia_19 = $idnodo;
					if($nivel == 20)
						$TaxonomiaParte->id_taxonomia_20 = $idnodo;

					$nivel++;
				}

				if(!$TaxonomiaParte->save()){
					Yii::error("actualizacion taxonomia parte: " . print_r($TaxonomiaParte->getErrors(), true), "error", "application.controller.FuncionesController");
					exit('Error al actualizar taxonomia');
				}
			}else{
				echo "<pre>id_taxonomia no encontrada: ".$id_taxonomia;
			}

        } catch (Exception $e) {
            Yii::error("Excepción capturada en consultar firebase: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	/**
	* Se valida disponibilidad WS Infomante
	**/
	public function disponibilidadWS(){
        try {
			$soapURL = Yii::$app->params['consumo_ws_infomante'];
			$curl = curl_init();
			curl_setopt_array($curl, array(    
				CURLOPT_URL => $soapURL,
				CURLOPT_HEADER => true,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_NOBODY => true,
				CURLOPT_TIMEOUT => 10,
				CURLOPT_CONNECTTIMEOUT => 10
				)
			);

			$headers = explode("\n", curl_exec($curl));
			curl_close($curl);
			sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
			//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
			$accepted_response = array( 200, 301, 302 );
			// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);die;
			if(in_array($httpcode, $accepted_response)) {
				return json_encode(array('success' => 1, 'msg' => "<label>Conexión a infomante disponible</label>"));
			}else{
				return json_encode(array('success' => 0, 'msg' => "Error de conexión a infomante"));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
        }
	}

	/**
	* Se valida disponibilidad WS SIESA
	**/
	public function disponibilidadWSSIESA(){
        try {
			// $puerto = 8089;
			// if ($fp=@fsockopen(Yii::$app->params['consumo_ws_siesa']['Ip'],$puerto,$ERROR_NO,$ERROR_STR,(float)0.5)){
				// fclose($fp);
				// echo "<font color='Green'>ONLINE</font>";
			// } else {
				// return json_encode(array('success' => 0, 'msg' => "Conexión a siesa no disponible"));
				// exit();
			// }	

			// Error en conexión
			$curl = curl_init();
			curl_setopt_array($curl, array(
				CURLOPT_URL => Yii::$app->params['consumo_ws_siesa']['Ip'],
				CURLOPT_HEADER => true,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_TIMEOUT => 10,
				CURLOPT_CONNECTTIMEOUT => 10
				)
			);

			$headers = explode("\n", curl_exec($curl));
			curl_close($curl);


			sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
			//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
			$accepted_response = array( 200, 301, 302 );
			// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);die;
			if(in_array($httpcode, $accepted_response)) {
				return json_encode(array('success' => 1, 'msg' => "Conexión a siesa disponible."));
			}else{
				return json_encode(array('success' => 0, 'msg' => "Error en conexión a siesa"));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
        }
	}

	/**
	* Se consulta información sistema bitacora el cual es otro sistema y su conexión se realiza mediante un API
	**/
	public function conexionBitacora(){
		try {
			if(isset(Yii::$app->params['consumo_api_bitacora']) && !empty(Yii::$app->params['consumo_api_bitacora'])){
				ini_set('default_socket_timeout', 10000);

				// Paso 1: Autenticación
				$urlLogin = Yii::$app->params['consumo_api_bitacora']['urlLogin'];
				$data = [
					"username" => Yii::$app->params['consumo_api_bitacora']['username'],  // Reemplazar con tu usuario
					"password" => Yii::$app->params['consumo_api_bitacora']['password']   // Reemplazar con tu contraseña
				];

				$ch = curl_init($urlLogin);

				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_POST, true);
				curl_setopt($ch, CURLOPT_HTTPHEADER, [
					"Content-Type: application/json"
				]);
				curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // solo para pruebas

				$response = curl_exec($ch);
				if (curl_errno($ch)) {
					echo " <br/> Código de error cURL: " . curl_errno($ch) . "\n";
					echo " <br/> Mensaje de error cURL: " . curl_error($ch) . "\n";
					echo " <br/> Respuesta cruda:\n";
					var_dump($response);
					curl_close($ch);
					die();
				}

				$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
				curl_close($ch);

				if ($httpCode != 200 && $httpCode != 201) {
					die("Error en la autenticación. Código HTTP: $httpCode\nRespuesta: $response");
				}

				$responseData = json_decode($response, true);
				$key = $responseData['key'] ?? null;

				if (!$key) {
					die("No se pudo obtener el API Key.");
				}
				// echo "API Key obtenido: $key\n";

				// Paso 2: Consultar estado de Activos
				$urlStatus = Yii::$app->params['consumo_api_bitacora']['urlStatus'];

				$ch2 = curl_init($urlStatus);
				curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch2, CURLOPT_HTTPHEADER, [
					"x-api-key: $key"
				]);

				$response2 = curl_exec($ch2);
				$httpCode2 = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
				curl_close($ch2);

				if ($httpCode2 != 200 && $httpCode != 201) {
					die("Error al consultar estado de Activos. Código HTTP: $httpCode2\nRespuesta: $response2");
				}

				$dataActivos = json_decode($response2, true);
				$array_bodegas = [];
				foreach($dataActivos AS $key => $data){
					$array_bodegas[$data['ubicacion_actual']?$data['ubicacion_actual']:'Activo: '.$data['movil']] = $data['ubicacion_actual']?$data['ubicacion_actual']:'Sin Ubicación';
				}
				// echo "<pre>Bodegas : ";print_r($array_bodegas);
				// echo "<pre>Activos ";print_r($dataActivos);

				return (
					array(
						'success' => 1, 
						'msg' => 'No se pudo guardar importar los reportes para activos creados desde la versión móvil',
						'array_bodegas' => $array_bodegas,
						'dataActivos' => $dataActivos,
					)
				);
			}
		} catch (Exception $e) {
			echo "<pre>❌ Exception:\n";
			echo "🔹 SOAP ERROR: " . $e->getMessage() . "\n\n";
			
			if (isset($client)) {
				// echo "🔹 SOAP REQUEST:\n" . $client->__getLastRequest() . "\n\n";
				echo "🔹 SOAP RESPONSE:\n" . $client->__getLastResponse() . "\n";
			}
		}
	}

    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);

		// Eliminar los diacríticos (acentos)
		$string = preg_replace('/\pM/u', '', $string);

        return $string;
    }

	public function nombreDia($dia){
		//lo devuelve en numero 0 domingo, 1 lunes,....
		switch ($dia){
			case 0: return "Domingo"; break;
			case 1: return "Lunes"; break;
			case 2: return "Martes"; break;
			case 3: return "Miercoles"; break;
			case 4: return "Jueves"; break;
			case 5: return "Viernes"; break;
			case 6: return "Sabado"; break;
		}
	}

	public function nombreMes($mes){
		//lo devuelve en numero 1 Enero, 2 Febrero,....
		switch ($mes){
			case 1: return "Enero"; break;
			case 2: return "Febrero"; break;
			case 3: return "Marzo"; break;
			case 4: return "Abril"; break;
			case 5: return "Mayo"; break;
			case 6: return "Junio"; break;
			case 7: return "Julio"; break;
			case 8: return "Agosto"; break;
			case 9: return "Septiembre"; break;
			case 10: return "Octubre"; break;
			case 11: return "Noviembre"; break;
			case 12: return "Diciembre"; break;
		}
	}

	/**
	** Validar cambio información en un formulario
	** Se usa en pnc
	**/
    public function validarCambiosFormulario($model, $pestana){
		try{
			$cambios = 'N';
			$array_data_old = $model->oldAttributes;
			$array_data_new = $model->attributes;

			foreach($model->attributes AS $key => $data){
				if(TRIM($array_data_new[$key]) !== TRIM($array_data_old[$key])){
					// echo "\n <br/> <em>Dato Cambiado <b>Pestaña: </b>".$pestana.' - <b>Campo: </b>'.$key.'</em> => '.$array_data_new[$key];
					$cambios = 'S';
				}
			}
			return $cambios;
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	// Redondear minutos de una hora dada. 
	// https://www.lawebdelprogramador.com/codigo/PHP/3980-Funcion-para-redondear-los-minutos.html
	public function round_time( $time, $round_to_minutes = 5, $type = 'auto' ) {
		$round = array( 'auto' => 'round', 'up' => 'ceil', 'down' => 'floor' );
		$round = @$round[ $type ] ? $round[ $type ] : 'round';
		$seconds = $round_to_minutes * 60;
		if(substr_count($time,":")==2)
			return date( 'H:i:s', $round( strtotime( $time ) / $seconds ) * $seconds );
		else
			return date( 'H:i', $round( strtotime( $time ) / $seconds ) * $seconds );
	}

	/**
	* Se obtiene nombre tabla bd dado el nombre del controlador
	**/
	public function obtenerNombretabladb($url){
        try {
			// Buscar modelo relacionado en el controlador
			$path = "../controllers/".ucfirst($url)."Controller.php";
			if (!file_exists($path)){
				return null;
			}else{
				$fp = fopen($path, "r");
				$encontrado = 'N';
				$cadena_buscada = str_replace("'","","use app\models\'");
				while (!feof($fp) && $encontrado == 'N'){
					$linea = fgets($fp);
					// echo $linea;
					if(stristr(strtoupper($linea), strtoupper($cadena_buscada.$url)) !== FALSE) {
						$encontrado = TRIM($linea);
					}
				}
				fclose($fp);
				$modelo = TRIM(str_replace($cadena_buscada,'',$encontrado),";");

				if($encontrado == 'N'){
					return null;
				}

				// Buscar tabla relacionado en el modelo
				$fp = fopen("../models/$modelo.php", "r");
				$encontrado = 'N';
				$inicio = null;
				$cadena_buscada = 'public static function tableName()';
				do{
					$linea = fgets($fp);
					// echo $linea;
					if(stristr(strtoupper($linea), strtoupper($cadena_buscada)) !== FALSE) {
						$inicio = 1;;
					}
					if($inicio){
						if(stristr(strtoupper($linea), strtoupper('return')) !== FALSE) {
							$encontrado = TRIM($linea);
						}
					}
				} while (!feof($fp) && $encontrado== 'N');

				$tabla = TRIM(TRIM(str_replace("return","",str_replace("return","",str_replace("'","",$encontrado))),";"));
				
				// echo "tabla : ".$tabla;
				return $tabla;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Se obtiene nombre tabla bd dado el nombre del controlador
	**/
	public function obtenerCamposModelo($url){
        try {
			// Buscar modelo relacionado en el controlador
			$path = "../controllers/".ucfirst($url)."Controller.php";
			if (!file_exists($path)){
				return null;
			}else{
				$fp = fopen($path, "r");
				$encontrado = 'N';
				$cadena_buscada = str_replace("'","","use app\models\'");
				while (!feof($fp) && $encontrado == 'N'){
					$linea = fgets($fp);
					// echo $linea;
					if(stristr(strtoupper($linea), strtoupper($cadena_buscada.$url)) !== FALSE) {
						$encontrado = TRIM($linea);
					}
				}
				fclose($fp);
				$modelo = TRIM(str_replace($cadena_buscada,'',$encontrado),";");

				if($encontrado == 'N'){
					return null;
				}

				// Buscar tabla relacionado en el modelo
				$fp = fopen("../models/$modelo.php", "r");
				$inicio = null;
				$cadena = [];
				$cadena_buscada = 'public function attributeLabels()';
				do{
					$linea = fgets($fp);
					// echo $linea;
					if(stristr(strtoupper($linea), strtoupper($cadena_buscada)) !== FALSE) {
						$inicio = 1;
					}
					if($inicio){
						$string = explode('=>',  TRIM(TRIM($linea),','));
						$cadena[str_replace("'", "",TRIM($string[0]))] = str_replace("'", "",TRIM($string[1]));
						if(stristr(strtoupper($linea), strtoupper('];')) !== FALSE) {
							$inicio = null;
						}
					}
				} while (!feof($fp));
				
				unset($cadena[$cadena_buscada],$cadena['{'],$cadena['return ['],$cadena['];']);
				// echo "<pre>";print_r($cadena);

				return $cadena;
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	/**
	* Se envia correos electronicos
	**/
	public function envioCorreos($informacion=null, $id_orden_trabajo=null, $id_tarea=null, $var_proceso = null){
        try {
			if(!$informacion){
				Yii::error("No se envia correo por falta de informacion: ", "error", "application.controller.FuncionesController");
			}

			switch ($informacion) {
				case 'confiabilidad':
					//Recorrer empresas para enviar correos alerta
					foreach ((new consultas)->destinatariosCorreos($codigo = 395) as $id_empresa => $value) {// echo "<pre>";echo$id_empresa;print_r($value);
						$value['nombre_alerta'] = $value['nombre_alerta'].' '.$var_proceso;

						$proceso = 'editando';
						if($var_proceso == 'planeacion'){
							$proceso = 'planeó';
							
						}
						if($var_proceso == 'cierre'){
							$proceso = 'cerró';
						}

						$data_cadena = 'N';

						$mensaje = '<h2>ORDEN DE TRABAJO CON PARTE(S) DE BAJA CONFIABILIDAD</h2>';
						$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. Se '.$proceso.' una orden de trabajo que tiene parte(s) con una confiabilidad menor al <b>'.$value['tiempo_referencia'].'%</b></p>';
						$mensaje.= '<center><table width= "96%" border=1 cellspacing="0" cellpadding="1" style = "font-size:10px">
							  <tr>
								<th width="5%">COD ACTIVO</th>
								<th width="65%">TAREA</th>
								<th width="20%">CARGO</th>
								<th width="20%">USUARIO</th>
								<th width="15%">ZONA MÁQUINA</th>
								<th width="15%">CAUSA BÁSICA</th>
								<th width="15%">CAUSA INMEDIATA</th>
								<th width="15%">VARIABLE CONTROL</th>
								<th width="5%">VALOR VARIABLE CONTROL</th>
								<th width="5%">DURACIÓN</th>
								<th width="5%">FRECUENCIA</th>
								<th width="5%">CONFIABILIDAD</th>
								<th width="10%">ORDEN TRABAJO</th>
							  </tr>';


						$mensaje_telegram = "ORDEN DE TRABAJO CON PARTE(S) DE BAJA CONFIABILIDAD\n";
						$mensaje_telegram.= 'Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. Se '.$proceso.' una orden de trabajo que tiene parte(s) con una confiabilidad menor al <b>'.$value['tiempo_referencia'].'%</b>';

						foreach((new consultas)->dataConfiabilidad($id_orden_trabajo, $id_tarea, $value['tiempo_referencia']) AS $data){
							$data_cadena = 'S';
							$mensaje.= '<tr>
									<td align="center">'.$data['codigo'].'</td>
									<td align="left">'.$data['tarea'].'</td>
									<td align="left">'.$data['cargo'].'</td>
									<td align="left">'.$data['usuario'].'</td>
									<td align="center">'.$data['zona_maquina'].'</td>
									<td align="center">'.$data['causa_basica'].'</td>
									<td align="center">'.$data['causa_inmediata'].'</td>
									<td align="center">'.$data['variable_control'].'</td>
									<td align="center">'.$data['valor_var_actual'].'</td>
									<td align="center">'.$data['duracion_parte'].'</td>
									<td align="center">'.$data['frecuencia'].'</td>
									<td align="center">'.ROUND($data['confiabilidad'], 1).'%</td>
									<td align="center">'.$data['id_orden_trabajo'].'</td>
								</tr>';
							$separador = "";
							$mensaje_telegram.= "\n\n";
							$mensaje_telegram.= "<em><u>COD ACTIVO : </u></em><b>".$data['codigo']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>TAREA : </u></em><b>".$data['tarea']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>CARGO : </u></em><b>".$data['cargo']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>USUARIO : </u></em><b>".$data['usuario']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>CAUSA BÁSICA : </u></em><b>".$data['causa_basica']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>CAUSA INMEDIATA : </u></em><b>".$data['causa_inmediata']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>ZONA MÁQUINA : </u></em><b>".$data['zona_maquina']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>VARIABLE CONTROL : </u></em><b>".$data['variable_control']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>VALOR VARIABLE CONTROL : </u></em><b>".$data['valor_var_actual']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>DURACIÓN : </u></em><b>".$data['duracion_parte']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>FRECUENCIA : </u></em><b>".$data['frecuencia']."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>CONFIABILIDAD(%) : </u></em><b>".ROUND($data['confiabilidad'], 1)."</b>\n";
							$mensaje_telegram.= $separador;
							$mensaje_telegram.= "<em><u>ORDEN TRABAJO : </u></em><b>".$data['id_orden_trabajo']."</b>\n";
						}

						$mensaje.= "</table></center>";

						$mensaje.='<em><br/><hr/>';

						$mensaje.='
						<table style="color:red">
							<tr>
								<td>
									<img src="../web/img/sigman.png" alt="">
								</td>
								<td>
									<em><b>
										ADMINISTREMOS - SIGMANSAS SAS<br/>
										Departamento de Sistemas
									</b></em>
								</td>
							</tr>
						</table>
						';

						// // Se modifica para sitios dev y desarrollo
						// $value['destinatarios'] = ['jjsolano@sigmansas.co' => 'Super Administrador  Sao6'];
						// $value['telegram'] = ['5379875737' => '5379875737'];

						if($data_cadena == 'S'){
							$this->sendMail($mensaje, $value);
							$this->sendTelegram($mensaje_telegram, $value);
						}
					}

					break;
				case 'alerta_consumo':
					foreach ((new consultas)->consultarDestinatariosCorreos(null, 18) as $id_empresa => $value) {// echo "<pre>";echo$id_empresa;print_r($value);
						$value['nombre_alerta'] = $value['nombre_alerta'].' '.$var_proceso;

						$proceso = 'editando';
						if($var_proceso == 'planeacion'){
							$proceso = 'planeó';
							
						}
						if($var_proceso == 'cierre'){
							$proceso = 'cerró';
						}

						$mensaje = '<h2>ORDEN DE TRABAJO CON PARTE(S) CORRECTIVO</h2>';
						$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. Se '.$proceso.' una orden de trabajo que tiene parte(s) marcadas correctivo</b></p>';
						$mensaje.= '<center><table width= "96%" border=1 cellspacing="0" cellpadding="1" style = "font-size:10px">
							  <tr>
								<th width="5%">COD ACTIVO</th>
								<th width="65%">TAREA</th>
								<th width="20%">CARGO</th>
								<th width="20%">USUARIO</th>
								<th width="15%">ZONA MÁQUINA</th>
								<th width="15%">VARIABLE CONTROL</th>
								<th width="5%">VALOR VARIABLE CONTROL</th>
								<th width="5%">DURACIÓN</th>
								<th width="10%">ORDEN TRABAJO</th>
							  </tr>';


						$Tarea = Tarea::find()
							->where("activate=:activate AND id_tarea=:id_tarea", [":activate" => 1, "id_tarea" => $id_tarea])
						->One();

						$usuario_creador = Usuario::findOne(Yii::$app->user->identity->id);
						$mensaje.= '<tr>
								<td align="center">'.strtoupper($Tarea->activo->codigo).'</td>
								<td align="left">'.strtoupper(TRIM($Tarea->tareaPolitica->tareaTeorica->accion->nombre).' '.TRIM($Tarea->tareaPolitica->tareaTeorica->parte->nombre)).'</td>
								<td align="left">'.strtoupper(TRIM($usuario_creador->usuarioEmpleados[0]->empleado->empleadoCargos[0]->cargo->nombre)).'</td>
								<td align="left">'.strtoupper(TRIM($usuario_creador->id_usuario).' - '.TRIM($usuario_creador->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($usuario_creador->usuarioEmpleados[0]->empleado->apellido)).'</td>
								<td align="center">'.strtoupper($Tarea->zonaMaquina->nombre).'</td>
								<td align="center">'.strtoupper($Tarea->tareaPolitica->variableControl->nombre).'</td>
								<td align="center">'.$Tarea->valor_var_actual.'</td>
								<td align="center">'.$Tarea->duracion_parte.'</td>
								<td align="center">'.$Tarea->id_orden_trabajo.'</td>
							</tr>';

						$mensaje.= "</table></center>";

						$mensaje.='<em><br/><hr/>';

						$mensaje.='
						<table style="color:red">
							<tr>
								<td>
									<img src="../web/img/sigman.png" alt="">
								</td>
								<td>
									<em><b>
										ADMINISTREMOS - SIGMANSAS SAS<br/>
										Departamento de Sistemas
									</b></em>
								</td>
							</tr>
						</table>
						';

						$separador = "";
						$mensaje_telegram = "ORDEN DE TRABAJO CON PARTE(S) CORRECTIVO\n";
						$mensaje_telegram.= 'Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. Se '.$proceso.' una orden de trabajo que tiene parte(s) marcadas por seguimiento de consumo.';
						$mensaje_telegram.= "\n\n";
						$mensaje_telegram.= "<em><u>COD ACTIVO : </u></em><b>".strtoupper($Tarea->activo->codigo)."</b>\n";
						$mensaje_telegram.= $separador;
						$mensaje_telegram.= "<em><u>TAREA : </u></em><b>".strtoupper(TRIM($Tarea->tareaPolitica->tareaTeorica->accion->nombre).' '.TRIM($Tarea->tareaPolitica->tareaTeorica->parte->nombre))."</b>\n";
						$mensaje_telegram.= $separador;
						$mensaje_telegram.= "<em><u>CARGO : </u></em><b>".strtoupper(TRIM($usuario_creador->usuarioEmpleados[0]->empleado->empleadoCargos[0]->cargo->nombre))."</b>\n";
						$mensaje_telegram.= $separador;
						$mensaje_telegram.= "<em><u>USUARIO : </u></em><b>".strtoupper(TRIM($usuario_creador->id_usuario).' - '.TRIM($usuario_creador->usuarioEmpleados[0]->empleado->nombre).' '.TRIM($usuario_creador->usuarioEmpleados[0]->empleado->apellido))."</b>\n";
						$mensaje_telegram.= $separador;
						$mensaje_telegram.= "<em><u>ZONA MÁQUINA : </u></em><b>".strtoupper($Tarea->zonaMaquina->nombre)."</b>\n";
						$mensaje_telegram.= $separador;
						$mensaje_telegram.= "<em><u>VARIABLE CONTROL : </u></em><b>".strtoupper($Tarea->tareaPolitica->variableControl->nombre)."</b>\n";
						$mensaje_telegram.= $separador;
						$mensaje_telegram.= "<em><u>VALOR VARIABLE CONTROL : </u></em><b>".$Tarea->valor_var_actual."</b>\n";
						$mensaje_telegram.= $separador;
						$mensaje_telegram.= "<em><u>DURACIÓN : </u></em><b>".$Tarea->duracion_parte."</b>\n";
						$mensaje_telegram.= $separador;
						$mensaje_telegram.= "<em><u>ORDEN TRABAJO : </u></em><b>".$Tarea->id_orden_trabajo."</b>\n";

						// // Se modifica para sitios dev y desarrollo
						// $value['destinatarios'] = ['jjsolano@sigmansas.co' => 'Super Administrador  Sao6'];
						// $value['telegram'] = ['5379875737' => '5379875737'];

						$this->sendMail($mensaje, $value);
						$this->sendTelegram($mensaje_telegram, $value);
					}

					break;
				case 'alerta_correo_falta_consumo':
					foreach ((new consultas)->consultarDestinatariosCorreos(null, 19) as $id_empresa => $value) {// echo "<pre>";echo$id_empresa;print_r($value);
						$value['nombre_alerta'] = $value['nombre_alerta'].' '.$var_proceso;

						$proceso = 'editando';
						if($var_proceso == 'planeacion'){
							$proceso = 'planeó';
							
						}
						if($var_proceso == 'cierre'){
							$proceso = 'cerró';
						}

						$Tarea = Tarea::find()
							->where("activate=:activate AND id_tarea=:id_tarea", [":activate" => 1, "id_tarea" => $id_tarea])
						->One();

						$mensaje = '<h2>ORDEN DE TRABAJO CON PARTE(S) SIN CONSUMO</h2>';
						$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. Se '.$proceso.' una orden de trabajo que tiene parte(s) asociadas, que no generan consumo</b></p>';
						$mensaje.= "En la orden de trabajo <b>#$id_orden_trabajo</b>. Existe la tarea <b>".strtoupper($Tarea->tareaPolitica->tareaTeorica->accion->nombre.' '.($Tarea->tareaPolitica->tareaTeorica->id_parte?$Tarea->tareaPolitica->tareaTeorica->parte->nombre:$Tarea->tareaPolitica->tareaTeorica->complemento0->nombre))."</b> que tiene parte(s) asociada(s), pero no se generó consumo(s).\n";

						$mensaje_telegram = "ORDEN DE TRABAJO CON PARTE(S) SIN CONSUMO\n";
						$mensaje_telegram.= "\n";
						$mensaje_telegram.= "En la orden de trabajo <b>#$id_orden_trabajo</b>. Existe la tarea <b>".strtoupper($Tarea->tareaPolitica->tareaTeorica->accion->nombre.' '.($Tarea->tareaPolitica->tareaTeorica->id_parte?$Tarea->tareaPolitica->tareaTeorica->parte->nombre:$Tarea->tareaPolitica->tareaTeorica->complemento0->nombre))."</b> que tiene parte(s) asociada(s), pero no se generó consumo(s).\n";

						// // Se modifica para sitios dev y desarrollo
						// $value['destinatarios'] = ['jjsolano@sigmansas.co' => 'Super Administrador  Sao6'];
						// $value['telegram'] = ['5379875737' => '5379875737'];

						$this->sendMail($mensaje, $value);
						$this->sendTelegram($mensaje_telegram, $value);
					}
					break;
			}		

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
        }
	}

	/**
	* Disparador correos correos electronicos
	**/
    public function sendMail($miMensaje = null, $array_configuracion, $pdf_adjunto=null){
    	try{
			Yii::error("sendMail: " . print_r($array_configuracion['destinatarios'], true), "error", "application.controller.FuncionesController");

    		if($pdf_adjunto){
				Yii::$app->mailer->compose()
					->setFrom([Yii::$app->params['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'])// Especificamos el remitente
					->setTo($array_configuracion['destinatarios'])
					->setSubject($array_configuracion['nombre_alerta'])
					->setHtmlBody($miMensaje,'text/html')// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
					->attach($pdf_adjunto['nombre_archivo'], [
				        'fileName'    => $pdf_adjunto['nombre_archivo'],
				        'contentType' => 'application/pdf'
					])
					->send();
    		}else{
				Yii::$app->mailer->compose()
					->setFrom([Yii::$app->params['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'])// Especificamos el remitente
					->setTo($array_configuracion['destinatarios'])
					->setSubject($array_configuracion['nombre_alerta'])
					->setHtmlBody($miMensaje,'text/html')// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
					->send();
    		}
			
			// echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo informacion vencimiento documentos activos\n" . "<pre>".print_r($Ste) . "\n";
		}
    }

	/**
	* Disparador mensajes telegram
	**/
    public function sendTelegram($mensaje, $array_configuracion){
        try {
			Yii::error("sendTelegram: " . print_r($array_configuracion['telegram'], true), "error", "application.controller.FuncionesController");

			// echo "<pre>";
			// echo "<pre>mensaje = ";print_r($mensaje);
			// echo "<pre>array_configuracion = ";print_r($array_configuracion['telegram']);die;
			$url = $_SERVER['DOCUMENT_ROOT'].Yii::$app->request->BaseUrl.'/../cronTab/send_telegram.php';
			$arg1 = base64_encode($mensaje);
			$arg2 = base64_encode(json_encode($array_configuracion['telegram']));
			// $arg2 = escapeshellarg('test2');
			shell_exec('php "'.$url.'" "'.$arg1.'" "'.$arg2.'" > /dev/null 2>/dev/null &');
		}catch (Exception $e) {
			echo "\n Error Consulta informacion vencimiento documentos empleados\n" . $e->errorMessage() . "\n";
		}
	}
}
?>