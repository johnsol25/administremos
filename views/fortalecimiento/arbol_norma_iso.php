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

	.asterisco_oblig{
		top: 10px !important;
	}

	#div_info{
		position: relative;
		top:2px;
		float:right;
		width:250px;
		height:30px;
		word-wrap:break-word;
		justify-content: center;
		display: flex;
		align-items: center;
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
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
				<div class="row col-xs-12 clearfix"></br></div>

				<div class="text-right col-md-12 col-xs-12">
					<div class="col-md-8 col-xs-12"></div>
					<div class="text-right col-md-4 col-xs-12">
						<button type="button" onclick="descargaExcel()" class="btn btn-default btn-xs dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
					</div>
				</div>

				<div class="row col-xs-12 clearfix"></br></div>

                <div class="panel-body" style="min-height: 500px;">
                    <div class="col-md-6 col-xs-12 panel_taxonomia">
                        <div class="col-md-12 col-xs-12">
                            <h5 id="listado_nodo"><b><em>CREACIÓN NODO ÁRBOL NORMA</em></b></h5>
                        </div>
						<?php 
							$disabled = 'true';
							if(isset($permisos[2]) || isset($permisos[3])){
								$disabled = 'false';
							}
						?>

						<div class= "hide">
							<?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
							<?= $form->field($model, 'id_arbol_norma_iso')->hiddenInput() ?>
							<?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
						</div>

						<div class="table-responsive col-md-12 col-xs-12">
							<?php if(isset($permisos[2])){?>
								<div class="form-group col-md-12 col-xs-12 text-right">
									<?= Html::Button('nuevo Nodo', ['id' => 'nuevanodo',  'class' => 'btn btn-default btn-sm']) ?>
								</div>
							<?php } ?>
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model, 'codigo')->textInput(['maxlength' => true, 'disabled' => $disabled]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model, 'nombre')->textInput(['maxlength' => true, 'disabled' => $disabled]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model, 'arbol_norma_iso_padre_id')->widget(Select2::classname(), [
									'data' => $array_arbol,
									'language' => 'es',
									'options' => ['class' => '', 'placeholder' => 'Seleccione padre ...', 'disabled' => $disabled],
									'pluginOptions' => [
										'allowClear' => true
									],
									'pluginOptions' => ['allowClear' => true],
									'pluginEvents' => [
									    "select2:select" => "function() {
											$('#nombre_nodo').val('');
										}",
									    "select2:unselect" => "function() {

										}" 
									]
								])->label($model->getAttributeLabel('arbol_norma_iso_padre_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="si se deja sin selección. Tomará como padre el nodo raíz del árbol"></span>');
								?>
							</div>
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model, 'descripcion')->textarea(['rows' => 3, 'disabled' => $disabled]) ?>
							</div>
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model, 'link')->widget(Select2::classname(), [
									'data' => $array_modulos_menu,
									'language' => 'es',
									'options' => ['class' => 'claseCreacion', 'placeholder' => 'Seleccione link ...', 'disabled' => $disabled],
									'pluginOptions' => [
										'allowClear' => true
									],
									'pluginOptions' => ['allowClear' => true],
									'pluginEvents' => [
									    "select2:select" => "function() {
											$('#nombre_nodo').val('');
										}",
									    "select2:unselect" => "function() {

										}" 
									]
								])->label($model->getAttributeLabel('link').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Lugar en administremos donde se quiere ir al elegir este nodo"></span>');
								?>
							</div>
							<div class="col-md-12 col-xs-12">
								<?=$form->field($model, 'activate')->widget(Select2::classname(), [
										'data' => Yii::$app->params['estado_registro'],
										'language' => 'es',
										'options' => ['placeholder' => 'Seleccione estado ...', 'disabled' => $disabled],
										'pluginOptions' => [
											'allowClear' => true
										],
									]);
								?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>

							<?php if(isset($permisos[2]) || isset($permisos[3])){?>
								<div class="form-group col-md-12 col-xs-12 text-right">
									<?= Html::submitButton('Guardar', ['id' => 'guardar',  'style' =>'display:none' ,'class' => 'btn btn-primary']) ?>
								</div>
							<?php } ?>
						</div>
 					</div>

                    <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 575px !important; min-height: 575px !important;max-width: 100%">
						<div id = "div_info" class="label label-warning">
							Dar doble click en el nodo del árbol<br/> para mostrar el formulario
						</div>

						<h5><b><em>árbol norma ISO</em></b></h5>
						<div class='row col-md-12 col-xs-12'>
							<div class='col-md-12 col-xs-12'>
								<input type="text" id="w1_q" value="" class="input form-control" placeholder = "DIGITE NODO A BUSCAR">
							</div>
						</div><br>

						<div class='col-md-12 col-xs-12'>
							<?php
								// http://yiidreamteam.com/yii2/jstree
								// https://github.com/vakata/jstree#dnd
								// https://www.jstree.com/api/#/?q=.jstree%20Event&f=move_node.jstree
								// https://www.npmjs.com/package/jstree#populating-the-tree-using-ajax-and-lazy-loading-nodes
								// https://gist.github.com/russianlagman/f0a891782010d4a4649d
								echo \yiidreamteam\jstree\JsTree::widget([
									'containerOptions' => [
										'class' => 'data-tree',
                                        'id' => 'arbol_norma_iso'
									],
									'jsOptions' => [
										'core' => [
											'multiple' => false,
											'data' => [
												'url' => Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento%2Fconsultaarbolnormaiso',
												"dataType" => "json" // needed only if you do not supply JSON headers
											],
											'themes' => [
												"theme" => "default",
												'dots' => true,
												'icons' => true,
											],
											"check_callback" => false, // Las opciones del menu emergente son deshabilitadas con false
										],
										"state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
										"plugins" => [ "state", "search", "json_data"],
									]
								]);
							?>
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

    Modal::begin([
        'header'=>'<h4><label>'.Html::encode($modulo).'</label></h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent' class='text-center'></div>";
    Modal::end();

	//Modal para ver documentos
    Modal::begin([
        'header'=>'<h4><label>VER DOCUMENTO</label></h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();
?>
<script type="text/javascript">
    var id_select;
    var text_select;
    var id_select_ant;
    var title_msj  = '<label>ACTUALIZACIÓN ÁRBOL NORMA ISO</label>';
    var data_arbol = [];
    $(function() {
		$("#nuevanodo").click(function() {
			borrarCampos();
			$('#arbolnormaiso-codigo').prop('disabled',false);
			$('#arbolnormaiso-nombre').prop('disabled',false);
			$('#arbolnormaiso-arbol_norma_iso_padre_id').prop('disabled',false);
			$('#arbolnormaiso-link').prop('disabled',false);
			$('#arbolnormaiso-descripcion').prop('disabled',false);
			$('#arbolnormaiso-activate').prop('disabled',false);
			$("#guardar").show();
		});

        // Busqueda en el arbol.
        var to = false;
        $('#w1_q').keyup(function () {
            if(to) { clearTimeout(to); }
            to = setTimeout(function () {
                var v = $('#w1_q').val();
                $('#arbol_norma_iso').jstree(true).search(v);
            }, 250);
        });

        $('#arbol_norma_iso').bind('select_node.jstree', function (e, data) {
			// console.log('select_node1', e);
			// console.log('select_node2', data);
			id_select = data.selected;
			text_select = data.node.text;
			borrarCampos();
            var respuesta = [];
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento%2Fbuscardesdearbolnormaiso'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'id_arbol_norma_iso': id_select},
                success: function (resp) {
                    if(resp['success'] == 0){
						lanzaRespuesta('<label>CREACIÓN NODO ARBOL NORMA</label>', resp);
					}
					else{
                        $.each(resp['msg'], function( index, value ) {
							// Se edita campos si tiene el permiso de edición
							if('<?=isset($permisos[3])?'SE':'NE'?>' == 'SE'){
								// Se edita en código si tiene el permiso de campos especiales
								if(index=='codigo' && '<?=isset($permisos[11])?'SE':'NE'?>' == 'NE'){
									$('#arbolnormaiso-'+index).val(value).trigger('change').prop('disabled', true);
								}else{
									$('#arbolnormaiso-'+index).val(value).trigger('change').prop('disabled', false);
								}

								// Si el nodo esta inactivo se inactivan los campos de formulario excepto estado
								if(resp['msg']['activate'] == 0){console.log(index, value)
									if(index === 'link' || index == 'arbol_norma_iso_padre_id'){
										$('#arbolnormaiso-'+index).prop('disabled', true);
									}else{
										if(index !='activate'){
											$('#arbolnormaiso-'+index).prop('readOnly', true);
										}
									}
								}

								$("#guardar").show();
							}else{
								$('#arbolnormaiso-'+index).val(value).trigger('change').prop('disabled',true);
								$("#guardar").hide();
							}

							// Se inactiva campo codigo si el registro tiene el campo default_system = 1
							if(index == 'default_system' && value == 1){
								$('#arbolnormaiso-codigo').prop('disabled', true);
							}
                        });
                    }
                }
            });
		});

        $("#guardar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

			// Obtener numero de hijos del nodo seleccionado para permitir inactivar
			var tree = $('#arbol_norma_iso').jstree(true);
			var nodo = tree.get_node(id_select);
			var hijos = nodo.children;
			console.log(hijos);
			if(hijos.length > 0 && $('#arbolnormaiso-activate').val() == 0){
				data['success'] = 0;
				data['msg'] = '<label>Para inactivar el nodo primero retire los hijos</label>';
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(title_msj, data);return false;
			}

            //validar que el nodo no sea padre e hijo al mismo tiempo.
            if($('#arbolnormaiso-id_arbol_norma_iso').val() == $('#arbolnormaiso-arbol_norma_iso_padre_id').val()){
                data['success'] = 0;
                data['msg'] = '<label>El nodo editado no puede tener como padre el mismo nodo</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

			// Se activa estas campo para que se envie su campos porque si no la información se pierde
			$('#arbolnormaiso-link').prop('disabled', false);
			$('#arbolnormaiso-arbol_norma_iso_padre_id').prop('disabled', false);
		});
	});

	function cargarFormulario(url){
		if(url){
			if(url.includes('&id_documento_norma_iso=')){
				id_documento_norma_iso = url.split('&id_documento_norma_iso=')[1];
				// console.log(id_documento_norma_iso);

				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento%2Fbuscardocumentonormaiso'?>',
					type: 'post',
					async: false, 
					// dataType: "json",
					data: {'id_documento_norma_iso': id_documento_norma_iso},
					success: function (resp) {
						// console.log('resp ',resp);
						// f('key');
						// $('#updateModalContent').html('<center><img id="loading_ot" src="img/application/cargando-xs.gif" alt="Loading..." /></center>');
						$('#formato')
							.modal('show')
							.find('#updateModalContent')
							.load($("#key").attr('value'));

						// $('#formato .modal-header').html();
						// $('#formato .modal-footer').remove(''); 

						$('#formato #updateModalContent').html(resp);
					}
				});
			}else{
				var src ='<?=Yii::$app->request->hostInfo.Yii::$app->request->scriptUrl.'?r='?>'+url;
				$('#w0 #a-redireccionar').remove();
				$('#w0').append('<a id = "a-redireccionar" name = "a-redireccionar" href="'+src+'" target="_blank" class="hide">-</a>');
				$('#w0 #a-redireccionar')[0].click();
			}
		}
	}

	function borrarCampos(){
		$('#arbolnormaiso-id_arbol_norma_iso').val('').trigger('change');
		$('#arbolnormaiso-codigo').val('').trigger('change');
		$('#arbolnormaiso-nombre').val('').trigger('change');
		$('#arbolnormaiso-arbol_norma_iso_padre_id').val('').trigger('change');
		$('#arbolnormaiso-link').val('').trigger('change');
		$('#arbolnormaiso-orden').val('').trigger('change');
		$('#arbolnormaiso-descripcion').val('').trigger('change');
		$('#arbolnormaiso-activate').val('').trigger('change');
	}

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="arbolnormaiso" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>