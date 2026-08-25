<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use yii\web\JqueryAsset;
use yii\web\JsExpression;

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
?>

<style type="text/css">
	.wrapper {
		margin-top: 50px;
		margin-bottom: 20px;
		min-height: 650px;
	}

	textarea {
		resize: none;
	}

	.asterisco_oblig {
		position: relative;
		right: -15px;
		top: -18px;
		float: right;
	}
	
    .resaltado {
        background-color: yellow;
        font-weight: bold;
    }

    .actual {
        background-color: gold !important;
    }
</style>

<div class = "container" id="container_panel">
<?php $form = ActiveForm::begin(); ?>
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="min-height: 500px;">
					<div class="col-md-4 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
                        <label><h5><b><em>árbol bodegas 1</b></em></h5></label>
                        <div class="col-md-12 col-xs-12 conveciones">
                            <div class="col-md-6 col-xs-6">
                                <label><span class='<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];?>'></span>&nbsp;bodega</label>
                            </div>
                            <div class="col-md-6 col-xs-6">
                                <label><span class='<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'];?>'></span>&nbsp;&nbsp;activo</label>
                            </div>
                            <div class="col-md-6 col-xs-6">
                                <span class='label' style=" background: #858585">NO SELECCIONABLE</span>
                            </div>
                            <div class="col-md-6 col-xs-6">
                                <span class='label' style=" background: #000">SELECCIONABLE</span>
                            </div>
                        </div><br/><br/><br/><br/>

						<div class='row'>
							<div id="divTextoBusquedaArbolbodega1" class='col-md-12 col-xs-12'>
								<!--
								<input type="text" id="w1_q" value="" class="input form-control" placeholder ="DIGITE BODEGA A BUSCAR">
								-->
								<div class='col-md-10 col-xs-12'>
									<input type="text" class="form-control buscarTexto" placeholder="Digite bodega a Buscar">
								</div>
								<div class='col-md-2 col-xs-12'>
									<small><small>
										<button type="button" class="btn btn-xs btn-primary btnBuscar" data-contenedor="divTextoBusquedaArbolbodega1" data-divbusqueda="divArbolbodega1" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" title="<label>Buscar texto digitado</label>" aria-hidden="true">
											<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
										</button>
										<button type="button" class="btn btn-xs btn-primary btnSiguiente" data-contenedor="divTextoBusquedaArbolbodega1" data-divbusqueda="divArbolbodega1" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" title="<label>Siguiente coincidencia</label>" aria-hidden="true">
											<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
										</button>
									</small></small>
								</div>
								<div class='col-md-12 col-xs-12'>
									<label class="NroCoincidencias"><span>0</span> coincidencias encontradas</label>
								</div>
							</div>
						</div><br>

						<div id="divArbolbodega1" class="col-md-12 col-xs-12" style="overflow: auto; max-height: 380px; min-height: 380px">
							<?php
								echo \yiidreamteam\jstree\JsTree::widget([
									'containerOptions' => [
										'class' => 'data-tree',
									],
									'jsOptions' => [
										'core' => [
											'multiple' => false,
											'data' => [
												'url' => Yii::$app->request->baseUrl.'/index.php?r=suministros%2Farbolbodegas&f=d&mod=cr',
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
										"plugins" => ["state", "search"],
									]
								]);
							?>
						</div>
					</div>

					<div class="col-md-4 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
						<label><h5><b><em>árbol bodegas 2</em></b></h5></label>
						<div class="col-md-12 col-xs-12 conveciones">
							<div class="col-md-6 col-xs-6">
								<label><span class='<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];?>'></span>&nbsp;bodega</label>
							</div>
							<div class="col-md-6 col-xs-6">
								<label><span class='<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'];?>'></span>&nbsp;&nbsp;activo</label>
							</div>
							<div class="col-md-6 col-xs-6">
								<span class='label' style=" background: #858585">NO SELECCIONABLE</span>
							</div>
							<div class="col-md-6 col-xs-6">
								<span class='label' style=" background: #000">SELECCIONABLE</span>
							</div>
						</div><br/><br/><br/><br/>

						<div class='row'>
							<div id="divTextoBusquedaArbolbodega2" class='col-md-12 col-xs-12'>
								<!--
								<input type="text" id="w2_q" value="" class="input form-control" placeholder ="DIGITE BODEGA A BUSCAR">
								-->
								<div class='col-md-10 col-xs-12'>
									<input type="text" class="form-control buscarTexto" placeholder="Digite bodega a Buscar">
								</div>
								<div class='col-md-2 col-xs-12'>
									<small><small>
										<button type="button" class="btn btn-xs btn-primary btnBuscar" data-contenedor="divTextoBusquedaArbolbodega2" data-divbusqueda="divArbolbodega2" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" title="<label>Buscar texto digitado</label>" aria-hidden="true">
											<span class="glyphicon glyphicon-search" aria-hidden="true"></span>
										</button>
										<button type="button" class="btn btn-xs btn-primary btnSiguiente" data-contenedor="divTextoBusquedaArbolbodega2" data-divbusqueda="divArbolbodega2" data-toggle="tooltip" data-placement="top" data-container="body" data-html="true" title="<label>Siguiente coincidencia</label>" aria-hidden="true">
											<span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
										</button>
									</small></small>
								</div>
								<div class='col-md-12 col-xs-12'>
									<label class="NroCoincidencias"><span>0</span> coincidencias encontradas</label>
								</div>
							</div>
						</div><br>

						<div id="divArbolbodega2" class="col-md-12 col-xs-12" style="overflow: auto; max-height: 380px; min-height: 380px">
							<?php
								echo \yiidreamteam\jstree\JsTree::widget([
									'containerOptions' => [
										'class' => 'data-tree',
									],
									'jsOptions' => [
										'core' => [
											'multiple' => false,
											'data' => [
												'url' => Yii::$app->request->baseUrl.'/index.php?r=suministros%2Farbolbodegas&f=d&mod=cr',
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
										"plugins" => ["state", "search"],
									]
								]);
							?>
						</div>
					</div>

                    <div class="col-md-4 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
						<h5><b><em>Bodegas Seleccionadas</em></b></h5>
						<div class="row col-xs-12" style="overflow: auto; max-height: 70px !important; min-height: 70px !important">
							<p><label><b>Bodega 1:</b></label> <label id="labelbodegaSeleccionada1"></label></p>
							<p><label><b>Bodega 2:</b></label> <label id="labelbodegaSeleccionada2"></label></p>
						</div>

						<div class="col-md-12 col-xs-12" style="height: 1px;background-color: #eee;"></div>
						<div class="col-md-12 col-xs-12 clearfix"><br/></div>

						<h5><b><em>Documento</em></b></h5>
                        <div class="row col-xs-12" style="overflow: auto; max-height: 45px !important; min-height: 45px !important">
                            <?php
                                echo Select2::widget([
                                    'name' => 'id_documento',
                                    'id' => 'id_documento',
                                    'data' => $array_transacciones,
									'language' => 'es',
									'size' => Select2::SMALL,
                                    'options' => [
                                        'multiple' => false, 
                                        'placeholder' => 'Seleccione Documento ...'
                                    ],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                    'pluginEvents' => [
                                       "change" => "function() { 
											// console.log($(this).val()) 
											consulta();
										}",
                                    ],
                                ]);
                            ?>
							<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                        </div>

						<div class="col-md-12 col-xs-12" style="height: 1px;background-color: #eee;"></div>
						<div class="col-md-12 col-xs-12 clearfix"><br/></div>

                        <h5><b><em>Cargos</em></b></h5>
                        <div class="row col-xs-12" style="overflow: auto; max-height: 220px !important; min-height: 220px !important">
                            <?php
                                echo Select2::widget([
                                    'name' => 'id_cargo',
                                    'id' => 'id_cargo',
                                    'data' => $lista_cargos,
									'language' => 'es',
									'size' => Select2::SMALL,
                                    'options' => [
                                        'multiple' => true, 
                                        'placeholder' => 'Seleccione Cargo ...'
                                    ],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                ]);
                            ?>
                        </div>

						<div class="col-md-12 col-xs-12" style="height: 1px;background-color: #eee;"></div>
						<div class="col-md-12 col-xs-12 clearfix"><br/></div>

                        <h5><b><em>Documento Soporte Transacción</em></b></h5>
						<div class="row col-xs-12" style="overflow: auto; max-height: 45px !important; min-height: 45px !important">
                            <?php
                                echo Select2::widget([
                                    'name' => 'documento_soporte',
                                    'id' => 'documento_soporte',
                                    'data' => Yii::$app->params['documento_soporte_transaccion'],
									'language' => 'es',
									'size' => Select2::SMALL,
                                    'options' => [
                                        'multiple' => true, 
                                        'placeholder' => 'Seleccione Documento ...'
                                    ],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                    'pluginEvents' => [
                                       "change" => "function() { 
											// console.log($(this).val());
										}",
                                    ],
                                ]);
                            ?>
						</div>
					</div>

                    <hr class="row col-xs-12 clearfix">
                    <div class="form-group col-md-12 col-xs-12 text-right">
                        <?= Html::button('Guardar', ['id' => 'guardar',  'class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class= "hide">
        <?= Html::hiddenInput('arbol1', '', ['id' => 'arbol1' ,'class' => 'form-control']) ?>
        <?= Html::hiddenInput('arbol2', '', ['id' => 'arbol2' ,'class' => 'form-control']) ?>
    </div>

<?php ActiveForm::end(); ?>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/mark.js/8.11.1/jquery.mark.min.js"></script>
<script type="text/javascript">
    var lista_bodegas = <?php echo json_encode($lista_bodegas)?>;
    var title = '<label>MOVIMIENTOS ENTRE BODEGAS</label>';
    $(function() {
		$('[data-toggle="tooltip"]').tooltip();

        $('#guardar').on('click', function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            if(!$('#arbol1').val()){
                data['success'] = 0;
                data['msg'] = '<label>Debe elegir la bodega 1</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title, data);return false;
            }

            if(!$('#arbol2').val()){
                data['success'] = 0;
                data['msg'] = '<label>Debe elegir la bodega 2</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title, data);return false;
            }

            if($('#arbol1').val() == $('#arbol2').val()){
                data['success'] = 0;
                data['msg'] = '<label>La bodega origen y destino no puede ser la misma</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title, data);return false;
            }
			
			setTimeout(function(){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fguardardocutrans'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					// data: {'arbol1': $("#arbol1").val(),'arbol2': $("#arbol2").val(), 'id_documento' : $("#id_documento").val(), 'id_empleado' : $("#id_empleado").val()},
					data: {'arbol1': $("#arbol1").val(),'arbol2': $("#arbol2").val(), 'id_documento' : $("#id_documento").val(), 'id_cargo' : $("#id_cargo").val(), 'documento_soporte' : $("#documento_soporte").val()},
					success: function (resp) {
						$btn.button('reset');
						$('#loading').addClass('hide');
						lanzaRespuesta(title, resp, false);
					}
				});
			}, 3);
        });

		// // Busqueda en el arbol 1.
		// var to = false;
		// $('#w1_q').keyup(function () {
			// if(to) { clearTimeout(to); }
			// to = setTimeout(function () {
				// var v = $('#w1_q').val();
				// $('#w1').jstree(true).search(v);
			// }, 250);
		// });

		// // Busqueda en el arbol 2.
		// var to = false;
		// $('#w2_q').keyup(function () {
			// if(to) { clearTimeout(to); }
			// to = setTimeout(function () {
				// var v = $('#w2_q').val();
				// $('#w2').jstree(true).search(v);
			// }, 250);
		// });

        $('#w1').bind('select_node.jstree', function (e, data) {
           $('#arbol1').val(data.selected);
		   $('#labelbodegaSeleccionada1').html(data.node.text)

		   $("#id_documento").val('').trigger('change');
		   // $("#id_empleado").val('').trigger('change');
		   $("#id_cargo").val('').trigger('change');
        });

        $('#w2').bind('select_node.jstree', function (e, data) {
           $('#arbol2').val(data.selected);
		   $('#labelbodegaSeleccionada2').html(data.node.text)
		   $("#id_documento").val('').trigger('change');
		   // $("#id_empleado").val('').trigger('change');
		   $("#id_cargo").val('').trigger('change');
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
	});

    function consulta(){
        $('#loading').removeClass('hide');
        data = [];
        if($('#arbol1').val() == $('#arbol2').val()){
            $('#loading').addClass('hide');
            data['success'] = 0;
            data['msg'] = '<label>La bodega origen y destino no puede ser la misma</label>';
            lanzaRespuesta(title, data);return false;
        }

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fconsultadocutrans'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id_tipo_transaccion': $('#id_documento').val(),'arbol1': $("#arbol1").val(),'arbol2': $("#arbol2").val()},
            success: function (resp) {
                // console.log(resp);
                // $("#id_documento").val(resp['array_documentos']).trigger('change');
                // $("#id_empleado").val(resp['array_empleados']).trigger('change');
                $("#id_cargo").val(resp['array_cargos']).trigger('change');

				$("#documento_soporte").val(resp['documento_soporte']).trigger('change');

                $('#loading').addClass('hide');
            }
        });
    }

// Interceptar 2 array
// $.arrayIntersect = function(a, b){
//     return $.grep(a, function(i)
//     {
//         return $.inArray(i, b) > -1;
//     });
// };
</script>