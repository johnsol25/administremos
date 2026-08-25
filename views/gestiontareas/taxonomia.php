<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use yii\web\JqueryAsset;
use yii\web\JsExpression;

use kartik\grid\GridView;
use app\models\Consultas;
use kartik\widgets\DatePicker;
use yii\data\ArrayDataProvider;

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

// echo "<pre>";print_r($permisos);die;

?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	.jstree-default-contextmenu{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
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
                    <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px; max-width: 100%">
                        <h5><b><em>Árbol Taxonómico</em></b></h5>

                        <div class="col-md-12 col-xs-12 conveciones">
                            <div class="col-md-3 col-xs-6 text-danger">
                                Nodos Clones
                            </div>
                            <div class="col-md-9 col-xs-6 text-danger">
                                <em>Del mismo color son clones y borde punteado es el Original</em>
                            </div> 
                        </div><br/><br/>

						<div class='row'>
							<div class='col-md-12 col-xs-12'>
								<input type="text" id="w1_q" value="" class="input form-control" placeholder = "DIGITE PARTE A BUSCAR">
							</div>
						</div><br/>

						<div class='row'>
							<?php
								$contextmenu = "";
								if($pemisos[3] || $permisos[2]){
									$contextmenu = "contextmenu";
									$dnd = "dnd";
								}

								// http://yiidreamteam.com/yii2/jstree
								// https://github.com/vakata/jstree#dnd
								// https://www.jstree.com/api/#/?q=.jstree%20Event&f=move_node.jstree
								// https://www.npmjs.com/package/jstree#populating-the-tree-using-ajax-and-lazy-loading-nodes
								// https://gist.github.com/russianlagman/f0a891782010d4a4649d
								echo \yiidreamteam\jstree\JsTree::widget([
									'containerOptions' => [
										'class' => 'data-tree',
									],
									'jsOptions' => [
										'core' => [
											'multiple' => false,
											'data' => [
												'url' => Yii::$app->request->baseUrl.'/index.php?r=gestiontareas%2Farboltaxomonia',
												"dataType" => "json" // needed only if you do not supply JSON headers
											],
											'themes' => [
												// "theme" => "default",
												'dots' => true,
												'icons' => true,
											   // "stripes" => true,
											   // "variant" => "large",
											],
											"check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
											// "check_callback" => function ($operation, $node, $parent, $position, $more) {  },
										],
										"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
										"plugins" => [$dnd, $contextmenu, "state", "search", 'wholerow', 'sort'],
										"contextmenu" => [
											"items" => [
												// "create" => [
													// "label" => "Crear",
													// // "title" => "Crear nodo",
													// "icon" => "glyphicon glyphicon-file",
													// "action" => new JsExpression("function (data){
														// var ref = $.jstree.reference(data.reference);
														// sel = ref.get_selected();
														// if(!sel.length) { return false; }
														// sel = sel[0];
														// sel = ref.create_node(sel, {'type':'file'});
														// if(sel) {
															// ref.edit(sel);
														// }
													// }"),
												// ],
												// "rename" => [
													// "label" => "Renombrar",
													// // "title" => "Renombrar",
													// "icon" => "glyphicon glyphicon-pencil",
													// "action" => new JsExpression("function (data){
														// var inst = $.jstree.reference(data.reference);
														// obj = inst.get_node(data.reference);
														// inst.edit(obj);
													// }"),
												// ],
												// "remove" => [
													// "label" => "Borrar",
													// // "title" => "Borrar",
													// "icon" => "glyphicon glyphicon-trash",
													// "action" => new JsExpression("function (data){
														// var ref = $.jstree.reference(data.reference),
														// sel = ref.get_selected();
														// if(!sel.length) { return false; }
														// ref.delete_node(sel);
													// }"),
												// ],
												"edit" => [
													"label" => "Edición",
													// "title" => "Edición",
													"icon" => "glyphicon glyphicon-edit",
													// "type" => "online",
													"submenu" => [                          //Define submenu for creating node types
														[
															"label" => "Cortar",
															// "title" => "Cortar",
															"icon" => "glyphicon glyphicon-warning-sign",
															// "type" => "offline",
															"separator_before" => false,
															"separator_after" => true,
															"action" => new JsExpression("function (data){
																var inst = $.jstree.reference(data.reference);
																obj = inst.get_node(data.reference);
																inst.cut(obj);
															}"),
														],
														[
															"label" => "Copiar",
															// "title" => "Copiar",
															"icon" => "glyphicon glyphicon-copy",
															// "type" => "online",
															"separator_before" => false,
															"separator_after" => true,
															"action" => new JsExpression("function (data){
																var inst = $.jstree.reference(data.reference);
																obj = inst.get_node(data.reference);
																inst.copy(obj);
															}"),
														],
														[
															"label" => "Pegar",
															// "title" => "Pegar",
															"icon" => "glyphicon glyphicon-paste",
															// "type" => "online",
															"separator_before" => false,
															"separator_after" => true,
															"_disabled" => new \yii\web\JsExpression('function(node){return habilitarOpcionMenu(node)}'),
															"action" => new JsExpression("function (data){
																var inst = $.jstree.reference(data.reference);
																obj = inst.get_node(data.reference);
																inst.paste(obj);
															}"),
														],
													]
												],
											]
										],
									]
								]);
							?>
						</div>

                    </div>
                    <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
                        <div class="col-md-12 col-xs-12">
                            <h5 id="listado_nodo" class=""><b><em>FORMULARIO TAXONOMÍA</em><b/></h5>
                        </div>
                        <div class="table-responsive col-md-12 col-xs-12">
                            <div class="col-md-12 col-xs-12">
                                <label class="control-label text-danger"><em>NODO PADRE.</em></label><br>
                                <label id="nombre_taxonomia">-</label>
                            </div>

                            <div class="col-md-12 col-xs-12 clearfix"><hr></div>

                            <div class="col-md-12 col-xs-12">
                                <label class="control-label text-danger"><em>NODO ELEGIDO.</em></label><br>

                                <div class="table-responsive">
                                    <table id = "Thijos" class="table table-bordered">
                                        <thead><tr>
                                            <th width="80%"><label>NOMBRE</label></th>
                                            <th><label>CANT. PARTE QUE TRAE EL ACTIVO MAYOR</label></th>
                                            <th><label>PONDERACIÓN</label></th>
                                        </tr></thead>
                                        <tbody></tbody>
                                    </table>
                                </div>

                                <div class="col-md-12 text-right">
									<?php if($pemisos[3] || $permisos[2]){?>
										<?= Html::Button('Guardar', ['id' => 'guardar',  'class' => 'btn btn-primary']) ?>
									<?php } ?>
                                </div>
								<br/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>
</div>
 
<?php
    Modal::begin([
        'id' => 'myModal',
        'header' => '',
        'footer' => '',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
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
	var formulario = 'taxonomia';
    var id_select;
    var id_select_ant;
    var text_select;
    var title_msj  = '<label>CREAR TAXONOMÍA</label>';
    var data_arbol = [];
    $(document).ready(function() {
        $('#guardar').on('click', function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];
            if(!$('#cant_parte').val() || !$.isNumeric($('#cant_parte').val())){
                data['success'] = 0;
                data['msg'] = '<label>DIGITE LA CANTIDAD DE PARTE QUE TRAE EL ACTIVO MAYOR</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            guardarCantidad();
        });

        // Busqueda en el arbol.
        var to = false;
        $('#w1_q').keyup(function () {
            if(to) { clearTimeout(to); }
            to = setTimeout(function () {
                var v = $('#w1_q').val();
                $('#w1').jstree(true).search(v);
            }, 250);
        });
		
        $('#w1').bind('select_node.jstree', function (e, data) {
            // console.log('select_node1', e);
            // console.log('select_node2', data);
            id_select_ant = id_select;
            id_select = data.selected;
            text_select = data.node.text;
            var $btn = $("#guardar").button('loading');
            var respuesta = [];
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Fconsultapadres'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'data': id_select[0]},
                success: function (resp) {
                    $btn.button('reset');
                    $('#Thijos').find("tbody tr").remove();
                    if(resp['success'] == 1){
                        $.each(resp['msg'], function( index, value ) {
							$("#nombre_taxonomia").html(value['nombre']);

							var string = '<tr>';
							string+='<td>'+text_select+'</td>';
							string+='<td><input type="text" id="cant_parte" name="cant_parte" value="'+value['cant_parte']+'" class="form-control" style="width:10em"></td>';
							string+='<td><input type="text" id="ponderacion" name="ponderacion" value="'+value['ponderacion']+'" class="form-control" style="width:10em"></td>';
							string+='</tr>';
							$('#Thijos > tbody:last-child').append(string);
                        });
                    }else{
                        lanzaRespuesta(title_msj, resp); 
                    }   
                }
            });
        });

        $('#w1').bind('delete_node.jstree', function (e, data) {
            // console.log('delete_node2', e);
            // console.log('delete_node2', data);
            if(confirm("Realmente desea elminar "+data.node.text+"?")) {
			   $('#loading').removeClass('hide');
				setTimeout(function(){
					var respuesta = [];
					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Feditarbol'?>',
						type: 'post',
						async: false, 
						dataType: "json",
						data: {
							'action': e.type, 
							'id_select': id_select, 
							'data_node': JSON.stringify(data.node),
						},
						success: function (resp) {console.log(resp['success']);
							// if(resp['success'] == 0){
								lanzaRespuesta(title_msj, resp);
							// }
							$('#loading').addClass('hide');
						}
					});
					return false;
				}, 3);
            }
            data.instance.refresh();
        });

        $('#w1').bind('create_node.jstree', function (e, data) {
           // console.log('create_node1', e);console.log('create_node2', data);
            var respuesta = [];
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Feditarbol'?>',
                type: 'post',
                async: false, 
                dataType: "json",
				data: {
					'formulario': formulario,
					'action': e.type,
					'data_parent': data.parent,
					'data_node': JSON.stringify(data.node),
					'data_position': data.position,
				},
                success: function (resp) {console.log(resp['success']);
                    // if(resp['success'] == 0){
                        lanzaRespuesta(title_msj, resp);
                    // }
                }
            });
        });

        $('#w1').bind('rename_node.jstree', function (e, data) {
           // console.log('rename_node1', e);console.log('rename_node2', data);
		   $('#loading').removeClass('hide');
			setTimeout(function(){ 
				var respuesta = [];
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Feditarbol'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {
						'formulario': formulario,
						'action': e.type,
						'data_node': JSON.stringify(data.node),
						'data_instance': JSON.stringify(data.instance),
						'data_old': data.old,
						'data_text': data.text,
					},
					success: function (resp) {console.log(resp['success']);
						// if(resp['success'] == 0){
							lanzaRespuesta(title_msj, resp);
						// }
						$('#loading').addClass('hide');
					}
				});
			}, 3);
        });

        $('#w1').bind('move_node.jstree', function (e, data) {
			// console.log('move_node1', e);
			// console.log('move_node2', data);

		   $('#loading').removeClass('hide');
			setTimeout(function(){ 
				// Insertar variable en la tabla de base de datos por ser muy grandes y no pasa por post
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=site%2Fguardarvariable'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {'nom_variable': formulario+'_'+e.type+'_old_instance', 'variable': JSON.stringify(data.old_instance)},
					success: function (resp) { // console.log(resp['success']);
						if(resp['success'] == 0){
							lanzaRespuesta(title_msj, resp);
							return false;
						}
					}
				});  

				// Insertar variable en la tabla de base de datos por ser muy grandes y no pasa por post
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=site%2Fguardarvariable'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {'nom_variable': formulario+'_'+e.type+'_new_instance', 'variable': JSON.stringify(data.new_instance)},
					success: function (resp) { // console.log(resp['success']);
						if(resp['success'] == 0){
							lanzaRespuesta(title_msj, resp);
							return false;
						}
					}
				});
			   
				var respuesta = [];
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Feditarbol'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {
						'formulario': formulario,
						'action': e.type, 
						'data_instance': JSON.stringify(data.instance), 
						'data_node': JSON.stringify(data.node),
						'data_parent': data.parent,
						'data_old_parent': data.old_parent,
					},
					success: function (resp) {console.log(resp['success']);
						// if(resp['success'] == 0){
							lanzaRespuesta(title_msj, resp);
						// }
					}
				});
				$('#loading').addClass('hide');
			}, 3);
		});

        $('#w1').bind('copy.jstree', function (e, data) {
			// console.log('copy1', e);console.log('copy2', data);
        });

        $('#w1').bind("paste.jstree", function (e, data) {
            // console.log('paste1', e);console.log('paste2', data);
            data_arbol =  data;
            var cant_parte = '<label>CANT. PARTE QUE TRAE EL ACTIVO MAYOR</label><br><input type="text" id = "cant_parte_copia" name = "cant_parte_copia" class="form-control" style="width:20em"><br><div id = "errortareas" class="alert alert-danger hide" role="alert"><b>Error!</b> Digite cantidad de parte</div>';
            
			var clonada = Base64.encode(data.node["0"].text);
			
			lanzaConfirmacion(title_msj+' - OPCIONES COPIADO',cant_parte, "copiar('"+clonada+"', 1)");
            $("#BtnCerrar").attr('onclick', 'location.reload()');
            $(".okay-button").html('Copiar y Clonar');
            $(".modal-footer").append('<button type="button" onclick="copiar('+"'"+clonada+"'"+', 0)" class="btn btn-info">Copiar</button>');
        });
	});

	// Se habilita opcion paste del menu contextual
	function habilitarOpcionMenu(node){
		// console.log('node ',node)
		
		// // Obtener el nodo de destino
		// var targetNode = $.jstree.reference(node.reference).get_node(node.reference);
		// // console.log('targetNode ',targetNode)

		// Obtener los nodos copiados o cortados
		var copiedNodes = $.jstree.reference('#w1').get_buffer();
		// console.log('copiedNodes ',copiedNodes);
		if(copiedNodes.mode == 'copy_node' || copiedNodes.mode == "move_node")
			return false;
		else
			return true;

	   // Limpiar el búfer de copiado/corte
		$.jstree.reference('#w1').clear_buffer();
	}

    function guardarCantidad(){
        var respuesta = [];
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Fguardarcantidadparte'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id': id_select[0], 'cantidad': $('#cant_parte').val(), 'ponderacion': $('#ponderacion').val()},
            success: function (resp) {console.log(resp['success']);
                $('#loading').addClass('hide');
                $('#guardar').button('reset');
                lanzaRespuesta(title_msj, resp, false);
            }
        });
    }

    function copiar(text_select, clonado){
		// console.log(e, text_select, data_arbol);
		var text_select = Base64.decode(text_select);
		
		$('#loading').removeClass('hide');
		if(clonado == 1)
			var $btn = $('.okay-button').button('loading');
		else
			var $btn = $('.btn btn-info').button('loading');

		$('#loading').removeClass('hide');
		setTimeout(function(){
			var action = 'paste';
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=site%2Fguardarvariable'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {'nom_variable': formulario+'_'+action+'_instance', 'variable': JSON.stringify(data_arbol.instance)},
				success: function (resp) { // console.log(resp['success']);
					if(resp['success'] == 0){
						lanzaRespuesta(title_msj, resp);
						return false;
					}
				}
			});

			var data = [];
			if(!$('#cant_parte_copia').val() || !$.isNumeric($('#cant_parte_copia').val())){
				$('#errortareas').removeClass('hide');
				$('#loading').addClass('hide');
				$btn.button('reset');
				return false;
			}

			var respuesta = [];
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Feditarbol'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {
					'formulario': formulario,
					'action': action,
					'text_select': text_select,
					'clonar': clonado,
					'cant_parte': $('#cant_parte_copia').val(),
					// 'data_instance': JSON.stringify(data_arbol.instance), 
					'data_node': JSON.stringify(data_arbol.node),
					'data_parent': data_arbol.parent,
					'data_old_parent': data_arbol.old_parent,
				},
				success: function (resp) {
					// if(resp['success'] == 0){
						$('#loading').addClass('hide');
						$btn.button('reset');
						lanzaRespuesta(title_msj, resp);
					// }
				}
			});
		}, 3);
	}
</script>