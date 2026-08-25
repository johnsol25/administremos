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
				<div class="row clearfix"></br></div>

				<div class="text-right col-md-12 col-xs-12">
					<div class="col-md-8 col-xs-12"></div>
					<div class="text-right col-md-4 col-xs-12">
						<?php
							if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
								if(isset($permisos[2])){
									echo Html::button('<i class="glyphicon glyphicon-upload"></i> Importar Información', [
										'id' => 'masiva', 
										'type' => 'button', 
										'title' => '<label>Importar desde sistema integrado</label>', 
										'class' => 'text-primary btn btn-xs btn-default',
										'onclick' => "$('#form_importacion').modal('show')",
										'data-placement' => 'bottom',
										'data-toggle' => 'tooltip',
										'data-html' => 'true',
									]);
								}
							}
						?>
						&nbsp;
						<button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
					</div>
		
				</div>
				<div class="row clearfix"></br></div>

                <div class="panel-body" style="min-height: 500px;">
                    <div class="col-md-6 col-xs-12 panel_taxonomia">
                        <div class="col-md-12 col-xs-12">
                            <h5 id="listado_nodo"><b><em>CREACIÓN CUENTA CONTABLE</em></b></h5>
                        </div>

						<?php 
							$disabled = 'true';
							if(isset($permisos[2]) || isset($permisos[3])){
								$disabled = 'false';
							}
						?>
				
						<div class= "hide">
							<?= $form->field($model_cuentacontable, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
							<?= $form->field($model_cuentacontable, 'id_cuenta_contable')->hiddenInput() ?>
							<?= $form->field($model_cuentacontable, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
						</div>		

						<div class="table-responsive col-md-12 col-xs-12">
							<?php if(isset($permisos[2])){?>
								<div class="form-group col-md-12 text-right">
									<?= Html::Button('nueva Cuenta', ['id' => 'nuevacuenta',  'class' => 'btn btn-default btn-sm']) ?>
								</div>
							<?php } ?>
	
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model_cuentacontable, 'codigo')->textInput(['maxlength' => true, 'disabled' => $disabled]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model_cuentacontable, 'nombre')->textInput(['maxlength' => true, 'disabled' => $disabled]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model_cuentacontable, 'cuenta_contable_padre_id')->widget(Select2::classname(), [
									'data' => $array_cuentascontables,
									'language' => 'es',
									'options' => ['class' => 'claseCreacion', 'placeholder' => 'Seleccione padre ...', 'disabled' => $disabled],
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
								])->label($model_cuentacontable->getAttributeLabel('cuenta_contable_padre_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="si se deja sin selección. Tomará como padre el nodo raíz del árbol"></span>');
								?>
							</div>	
							<div class="col-md-12 col-xs-12">
								<?= $form->field($model_cuentacontable, 'descripcion')->textarea(['rows' => 3, 'disabled' => $disabled]) ?>
							</div>
							<div class="col-md-12 col-xs-12">
								<?=$form->field($model_cuentacontable, 'activate')->widget(Select2::classname(), [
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
								<div class="form-group col-md-12 text-right">
									<?= Html::submitButton('Guardar', ['id' => 'guardar',  'class' => 'btn btn-primary']) ?>
								</div>
							<?php } ?>
						</div>
					</div>

					<div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px; max-width: 100%">
                        <h5><b><em>árbol cuenta contable</em></b></h5>
						
						<div class='row'>
							<div class='col-md-12 col-xs-12'>
								<input type="text" id="w1_q" value="" class="input form-control" placeholder = "DIGITE CUENTA A BUSCAR">
							</div>
						</div><br>
						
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
												'url' => Yii::$app->request->baseUrl.'/index.php?r=parametros%2Farbolcuentacontable',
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
        'id' => 'form_importacion',
        'header' => '<h4 class="modal-title"><label>Importar Información</label></h4>',
        'footer' => '
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
			<button id="importarCuentaContable" name="importarCuentaContable" onclick ="importarDatos()" class="btn btn-primary">Importar</button>
		',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
	?>
		<div class="modal-body">
			<div class = "row">
				<div class = "col-md-3 col-xs-12">
					<label>Código Cuenta Contable</label>
				</div>
				<div class = "col-md-9 col-xs-12">
					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					<input type="text" id="identificacion" class="form-control ImportarRequerido">
				</div>
			</div>
			<div class = "row text-right">
				<label><h5><span class="label label-warning">Para importar todas las cuentas contables digite %</span></h5></label>
			</div>
			<div class = "row">
				<div id = "error" class="alert alert-danger hide" role="alert"></div>
			</div>
		</div>
	<?php
    Modal::end();
?>
<script type="text/javascript">
    var id_select;
    var text_select;
    var id_select_ant;
    var title_msj  = '<label>ACTUALIZACIÓN CUENTA CONTABLE</label>';
    var data_arbol = [];
    $(function() {
		$("#nuevacuenta").click(function() {
			borrarCampos();
			$('#cuentacontable-codigo').prop('disabled',false);
			$('#cuentacontable-nombre').prop('disabled',false);
			$('#cuentacontable-cuenta_contable_padre_id').prop('disabled',false);
			$('#cuentacontable-descripcion').prop('disabled',false);
			$('#cuentacontable-activate').prop('disabled',false);
			$("#guardar").show();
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
           id_select = data.selected;
           text_select = data.node.text;
			borrarCampos();
            var respuesta = [];
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Fbuscardesdearbolcuentacontable'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'id_cuenta_contable': id_select},
                success: function (resp) {
                    if(resp['success'] == 0){
						lanzaRespuesta('<label>CREACIÓN CUENTAS CONTABLES</label>', resp);
					}else{	
                        $.each(resp['msg'], function( index, value ) {
							// Se edita campos si tiene el permiso de edición
							if('<?=isset($permisos[3])?'SE':'NE'?>' == 'SE'){
								// Se edita en código si tiene el permiso de campos especiales
								if(index=='codigo' && '<?=isset($permisos[11])?'SE':'NE'?>' == 'NE'){
									$('#cuentacontable-'+index).val(value).trigger('change').prop('disabled', true);
								}else{
									$('#cuentacontable-'+index).val(value).trigger('change').prop('disabled', false);
								}
								$("#guardar").show();
							}else{
								$('#cuentacontable-'+index).val(value).trigger('change').prop('disabled',true);
								$("#guardar").hide();
							}
                        });
                    }
                }
            });
        });
    });
	
	function borrarCampos(){
		$('#cuentacontable-id_cuenta_contable').val('').trigger('change');
		$('#cuentacontable-codigo').val('').trigger('change');
		$('#cuentacontable-nombre').val('').trigger('change');
		$('#cuentacontable-cuenta_contable_padre_id').val('').trigger('change');
		$('#cuentacontable-orden').val('').trigger('change');
		$('#cuentacontable-descripcion').val('').trigger('change');
		$('#cuentacontable-activate').val('').trigger('change');
	}

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="cuentacontable" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}

	function importarDatos(){
		$("#loading").removeClass("hide");
		var $btn = $('#importarCuentaContable').button('loading');
		$('#error').addClass('hide');
		$('#error').html('');
		var valido = 'S';
		$(".ImportarRequerido").each(function() {
			if(!$(this).val()){
				$('#error').removeClass('hide');
				$('#error').html('<label><b>Error!</b> DIGITE LOS CAMPOS OBLIGATORIOS</label>');
				$btn.button('reset');
				$("#loading").addClass("hide");
				valido = 'N';
				return false;
			}
		});

		if(valido == 'S'){
			setTimeout(function(){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Fimportarinfocuentacontable'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {
						'identificacion': $("#identificacion").val(),
						'permisos' : '<?php echo json_encode($permisos, JSON_FORCE_OBJECT)?>'
					},
					success: function (resp) {
						// console.log(resp['msg']);
						$("#loading").addClass("hide");
						if(resp['success'] == 0){
							$btn.button('reset');
							$('#error').removeClass('hide');
							if(jQuery.isArray( resp['msg'])){
								msg = resp['msg'][0];
							}else{
								msg = resp['msg'];
							}

							$('#error').html(msg);
							return false;
						}else{
							$('#form_importacion').modal('hide');
							$btn.button('reset');
							lanzaRespuesta('<label>Importación cuentas contables</label>', resp);
						}
					}
				});
			}, 30)
		}
	}
</script>