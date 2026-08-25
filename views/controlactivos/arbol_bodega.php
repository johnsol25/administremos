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
                        <label><h5><b><em>ÁRBOL BODEGA</em></b></h5></label>
                        <div class="col-md-12 col-xs-12 conveciones text-center">
                            <h6>
                                <div class="col-md-2 col-xs-12 text-left">
                                    <label>iconos</label>
                                </div>

                                <div class="col-md-5 col-xs-12">
                                    <label><span class='<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];?>'></span>&nbsp;bodega</label>
                                </div>
                                <div class="col-md-5 col-xs-12">
                                    <label><span class='<?=Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'];?>'></span>&nbsp;&nbsp;activo</label>
                                </div>

                                <div class="col-md-12 col-xs-12 clearfix" style="background: #000"></div>

                                <div class="col-md-2 col-xs-12 text-left"><br/>
                                    <label>estados</label>
                                </div>

                                <div class="col-md-3 col-xs-12"><br/>
                                    <span class='label label-danger'>SIN PARAMETRIZAR</span>
                                </div>

                                <div class="col-md-3 col-xs-12"><br/>
                                    <span class='label' style=" background: #000">PARAMETRIZADO</span>
                                </div>

                                <div class="col-md-2 col-xs-12"><br/>
                                    <span class='label label-primary'>UBICACIÓN</span>
                                </div>

                                <div class="col-md-2 col-xs-12"><br/>
                                    <span class='label' style="background: #840002; color: #FFFFFF">INACTIVO</span>
                                </div>
                            </h6>
                        </div>

                        <div class='col-md-12 col-xs-12 clearfix'></div>
                        <div class='col-md-12 col-xs-12 clearfix'></div>
                        <div class='col-md-12 col-xs-12 clearfix'></div>

						<div class='row'>
							<div class='col-md-12 col-xs-12'>
								<input type="text" id="w1_q" value="" class="input form-control" placeholder = "DIGITE BODEGA A BUSCAR">
							</div>
						</div><br/>		

						<div class='row'>
							<?php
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
												'url' => Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Farbolbodegas&f=b&mod=cr',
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
										"plugins" => ["dnd", "contextmenu", "state", "search"],
									]
								]);
							?>
						</div>
                    </div>

                    <div class="col-md-6 col-xs-12 panel_taxonomia">
                        <div class="col-md-12 col-xs-12">
                            <h5 id="listado_nodo"><b><em>PARAMETRIZACIÓN BODEGA</em></b></h5>
                        </div>

                        <div class= "hide">
                            <?= $form->field($model_bodega, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                            <?= $form->field($model_bodega, 'id_bodega')->hiddenInput() ?>
                            <?= $form->field($model_bodega, 'id_estructura_arbol')->hiddenInput() ?>
                        </div>

                        <div class="table-responsive col-md-12 col-xs-12">
                            <div class="col-md-12 col-xs-12">
                                <?= $form->field($model_bodega, 'codigo')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <?= $form->field($model_bodega, 'nombre')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <?= $form->field($model_bodega, 'descripcion')->textarea(['rows' => 3]) ?>
                            </div>
                            <div class="col-md-6 col-xs-12">                    
                                <?= $form->field($model_bodega, 'cant_max_activos')->textInput(['maxlength' => true]) ?>
                            </div>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                    echo $form->field($model_bodega, 'es_eje')->widget(Select2::classname(), [
                                        'data' => ['0' => 'NO','1' => 'SI'],
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Es eje ...'],
                                        'pluginOptions' => [
                                            'allowClear' => false
                                        ],
                                        'pluginEvents' => [
                                           "select2:select" => "function() {
                                                if(this.value == 0){
                                                    $('.clasePacha').addClass('hide');
                                                    $('#bodega-tipo_pacha').val('').trigger('change');
                                                }else{
                                                    $('.clasePacha').removeClass('hide');
                                                }
                                            }",
                                           "select2:unselect" => "function() {
                                                $('#clasePacha').hide();
                                            }"
                                        ]
                                    ]);
                                ?>
                            </div>
                            <div class="col-md-12 col-xs-12 clasePacha hide">
                                <?php
                                    echo $form->field($model_bodega, 'tipo_pacha')->widget(Select2::classname(), [
                                        'data' => Yii::$app->params['tipo_pacha'],
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'tipo pacha ...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                            </div>
                            <div class="col-md-6 col-xs-12">
                                <?php
                                    echo $form->field($model_bodega, 'ubicacion_bodega')->widget(Select2::classname(), [
                                        'data' => ['0' => 'NO','1' => 'SI'],
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Es ubicación ...'],
                                        'pluginOptions' => [
                                            'allowClear' => false
                                        ],
                                    ]);
                                ?>
                            </div>

                            <div class="col-md-6 col-xs-12">
                                <?php
                                    echo $form->field($model_bodega, 'activate')->widget(Select2::classname(), [
                                        'data' => Yii::$app->params['estado_registro'],
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Seleccione estado ...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
                            </div>
                            <div class="form-group col-md-12 text-right">
                                <?= Html::submitButton('Guardar', ['id' => 'guardar',  'class' => 'btn btn-primary']) ?>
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
        'size'=>'modal-xs',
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
	var formulario = 'arbol_bodega';
    var id_select;
    var text_select;
    var lista_bodegas = <?php echo json_encode($lista_bodegas)?>;
    var id_select_ant;
    var title_msj  = '<label>CREAR BODEGAS</label>';
    var data_arbol = [];
    $(function() {
        //Recorre campos buscando validaciones modelo
        $("#guardar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
            });
            $(this).focus();
        });

        $('#guardar').on('click', function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
            $(".panel-body input, select").each(function() {
                if($(this).attr('aria-required') == 'true' && !$(this).val()){
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>FALTA CAMPOS POR LLENAR QUE SON OBLIGATORIOS</label>';       
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            if($('#bodega-es_eje').val() == 1 && !$('#bodega-tipo_pacha').val()){
                data['success'] = 0;
                data['msg'] = '<label>ELIJA EL TIPO DE PACHA PARA EL EJE</label>';       
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }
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
		   
		   $('#loading').removeClass('hide');

            // console.log(lista_bodegas);
            var existe = 'N';
            $.each(lista_bodegas, function(key, value) {
                $.each(value, function(key1, value1) {
                    if(key1 == id_select){
                        $('#bodega-id_bodega').val(key);
                        $('#bodega-id_estructura_arbol').val(key1);
                        $('#bodega-codigo').val(value1['codigo']);
                        $('#bodega-nombre').val(value1['nombre']);
                        $('#bodega-descripcion').val(value1['descripcion']);
                        $('#bodega-cant_max_activos').val(value1['cant_max_activos']);
                        $('#bodega-activate').val(value1['estado']).trigger('change');
                        $('#bodega-es_eje').val(value1['es_eje']).trigger('change');
                        $('#bodega-tipo_pacha').val(value1['tipo_pacha']).trigger('change');

                        if($('#bodega-tipo_pacha').val())
                            $('.clasePacha').removeClass('hide');
                        else
                            $('.clasePacha').addClass('hide');

                        $('#bodega-ubicacion_bodega').val(value1['ubicacion_bodega']).trigger('change');
                        existe = 'S';
                    }
                });
            });

            if(existe == 'N'){
                $('#bodega-id_bodega').val('');
                $('#bodega-codigo').val('');
                $('#bodega-nombre').val(text_select);
                $('#bodega-id_estructura_arbol').val(id_select);
                $('#bodega-descripcion').val('');
                $('#bodega-activate').val('').trigger('change');
                $('#bodega-es_eje').val('0').trigger('change');
                $('.clasePacha').addClass('hide');
                $('#bodega-tipo_pacha').val('').trigger('change');
                $('#bodega-ubicacion_bodega').val('0').trigger('change');
            }
			
			$('#loading').addClass('hide');
        });

        $('#w1').bind('delete_node.jstree', function (e, data) {
            // console.log('delete_node2', e);
            // console.log('delete_node2', data);

		    if(data.node.id == <?=Yii::$app->params['bodega_transito_taller']['id_estructura_arbol']?> || 
			  data.node.id == <?=Yii::$app->params['bodega_desecho']['id_estructura_arbol']?>
		    ){
                data['success'] = 0;
                data['msg'] = '<label>No se puede realizar cambios a esta bodega.<br><em class="text-danger">Hace parte del sistema</em></label>';
                lanzaRespuesta(title_msj, data);
				data.instance.refresh();
                $("#BtnCerrar").attr('onclick', "$('#loading').addClass('hide');");
				return false;
		    }
			
			$('#loading').removeClass('hide');
			
            if(data.instance._model.data[data.node.id].original.es_activo == 1){
                data['success'] = 0;
                data['msg'] = '<label><b class="text-danger">No se puede eliminar un activo</b></label>';
                lanzaRespuesta(title_msj, data);
                $("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
				$('#loading').addClass('hide');
            }else{
				if(data.node.children.length > 0){
					data['success'] = 0;
					data['msg'] = '<label><b class="text-danger">No se puede eliminar nodos que tengan hijos</b></label>';
					lanzaRespuesta(title_msj, data);
					$("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
					$('#loading').addClass('hide');
					return false;
				}		
				
                if(confirm("Realmente desea eliminar "+data.node.text+"?")) {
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
                    // data.instance.refresh();
                    return false; 
                }else{
                    location.reload();$('#loading').removeClass('hide');
                }
            }
        });

        $('#w1').bind('create_node.jstree', function (e, data) {
           // console.log('create_node1', e);
           // console.log('create_node2', data.node.parent);

		    if(data.node.parent == <?=Yii::$app->params['bodega_transito_taller']['id_estructura_arbol']?> || 
			  data.node.parent == <?=Yii::$app->params['bodega_desecho']['id_estructura_arbol']?>
		    ){
                data['success'] = 0;
                data['msg'] = '<label>No se puede realizar cambios a esta bodega.<br><em class="text-danger">Hace parte del sistema</em></label>';
                lanzaRespuesta(title_msj, data);
				data.instance.refresh();
                $("#BtnCerrar").attr('onclick', "$('#loading').addClass('hide');");
				return false;
		    }

            if(data.instance._model.data[data.parent].original.es_activo == 1){
                data['success'] = 0;
                data['msg'] = '<label><b class="text-danger">No se puede crear una bodega a un activo</b></label>';
                lanzaRespuesta(title_msj, data);
                $("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
            }else{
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
            }
		});

        $('#w1').bind('rename_node.jstree', function (e, data) {
           // console.log('rename_node1', e); console.log('rename_node2', data);
		    if(data.node.id == <?=Yii::$app->params['bodega_transito_taller']['id_estructura_arbol']?> || 
			  data.node.id == <?=Yii::$app->params['bodega_desecho']['id_estructura_arbol']?>
		    ){
                data['success'] = 0;
                data['msg'] = '<label>No se puede realizar cambios a esta bodega.<br><em class="text-danger">Hace parte del sistema</em></label>';
                lanzaRespuesta(title_msj, data);
				data.instance.refresh();
                $("#BtnCerrar").attr('onclick', "$('#loading').addClass('hide');");
				return false;
		    }
		   
		   $('#loading').removeClass('hide');
            if(data.instance._model.data[data.node.id].original.es_activo == 1){
                data['success'] = 0;
                data['msg'] = '<label><b class="text-danger">No se puede renombrar un activo.</b><br><b> Esta operación se debe realizar desde el formulario para la creación de activos</b></label>';
                lanzaRespuesta(title_msj, data);
				$('#loading').addClass('hide');
                $("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
            }else{
                // Si el padre no es activo se permite renombrar nodo
               if(data.instance._model.data[data.node.parent].original.es_activo == 0){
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
                        success: function (resp) {// console.log(resp['success']);
                            // if(resp['success'] == 0){
                                lanzaRespuesta(title_msj, resp);
                                creacion = 0;
                            // }
							
							$('#loading').addClass('hide');	
                        }
                    });
                }
            }
        });

        $('#w1').bind('move_node.jstree', function (e, data) {
           // console.log('move_node1', e);console.log('move_node2', data);
		    if(data.node.id == <?=Yii::$app->params['bodega_transito_taller']['id_estructura_arbol']?> || 
			  data.node.id == <?=Yii::$app->params['bodega_desecho']['id_estructura_arbol']?>
		    ){
                data['success'] = 0;
                data['msg'] = '<label>No se puede realizar cambios a esta bodega.<br><em class="text-danger">Hace parte del sistema</em></label>';
                lanzaRespuesta(title_msj, data);
				data.instance.refresh();
                $("#BtnCerrar").attr('onclick', "$('#loading').addClass('hide');");
				return false;
		    }
		   
            // Si padre es activo y nodo movido es bodega
		    if(data.instance._model.data[data.parent].original.es_activo == 1 && data.instance._model.data[data.node.id].original.es_activo == 0){
                data['success'] = 0;
                data['msg'] = '<label><b class="text-danger"><label>no se puede mover una bodega a un activo</label></b></label>';
				lanzaRespuesta(title_msj, data);
				$("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
		    }else{
                // Si el nodo es movido a una padre sin parametrizar
                if(data.instance._model.data[data.parent].original.bodega_fisica == 0){
                    data['success'] = 0;
                    data['msg'] = '<b class="text-danger"><label>No se puede mover a una bodega sin parametrizar</label></b>';
                    lanzaRespuesta(title_msj, data);
                    $("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");return false;
                }

				// console.log('data', data);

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
					// processData: false,
                    data: {
						'formulario': formulario,
						'action': e.type, 
						// 'data_instance': JSON.stringify(data.instance), 
						'data_node': JSON.stringify(data.node),
						'data_parent': data.parent,
						'data_old_parent': data.old_parent,
					},
                    success: function (resp) { // console.log(resp['success']);
                        lanzaRespuesta(title_msj, resp);
                        if(resp['success'] == 0){    
                            $("#BtnCerrar").attr('onclick', "location.reload();");
                        }
                    }
                });            
            }
        });

        $('#w1').bind("paste.jstree", function (e, data) {
            // console.log('paste1', e); console.log('paste2', data);
		    if(data.node[0].id == <?=Yii::$app->params['bodega_transito_taller']['id_estructura_arbol']?> || 
			  data.node[0].id == <?=Yii::$app->params['bodega_desecho']['id_estructura_arbol']?>
		    ){
                data['success'] = 0;
                data['msg'] = '<label>No se puede realizar cambios a esta bodega.<br><em class="text-danger">Hace parte del sistema</em></label>';
                lanzaRespuesta(title_msj, data);
				data.instance.refresh();
                $("#BtnCerrar").attr('onclick', "$('#loading').addClass('hide');");
				return false;
		    }	
			
		    if(data.instance._model.data[data.parent].original.es_activo == 1){
                data['success'] = 0;
                data['msg'] = '<b class="text-danger"><label>No se puede copiar en un activo</label></b>';
				lanzaRespuesta(title_msj, data);
				$("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
		    }else{
                // data_arbol =  JSON.stringify(data);
                data_arbol = data;
                lanzaConfirmacion(title_msj,'Opciones Copiado', "copiar('"+data.node["0"].text+"', 1)");
                $("#BtnCerrar").attr('onclick', 'location.reload()');
                $(".okay-button").html('Copiar y Clonar');
                $(".modal-footer").append('<button type="button" onclick="copiar('+"'"+data.node["0"].text+"'"+', 0)" class="btn btn-info">Copiar</button>');                
            }
		});
    });

    function copiar(text_select, clonado){
        // console.log(text_select, data_arbol.parent);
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
				// 'data_instance': JSON.stringify(data_arbol.instance), 
				'data_node': JSON.stringify(data_arbol.node),
				'data_parent': data_arbol.parent,
				'data_old_parent': data_arbol.old_parent,
			},
            success: function (resp) {console.log(resp['success']);
                // if(resp['success'] == 0){
                    lanzaRespuesta(title_msj, resp);
                // }
            }
        });
    }
</script>