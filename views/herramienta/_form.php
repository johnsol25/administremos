<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\Herramienta */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-activo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($array_equipos);die;
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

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
    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    input {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }


</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>
                            <div class= "col-md-12 hide">
                                <?php 
									echo $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]);
                                    echo $form->field($model, 'codigo')->hiddenInput(['value' => $model->codigo, 'maxlength' => true]);
                                    echo $form->field($model, 'nombre')->hiddenInput(['value' => $model->nombre,'maxlength' => true]);
								?>
							</div>
                            <div class = "col-md-12">
								<div class="col-md-4">
									<?=Html::label('Subgrupo inventario  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Al elegir el grupo de inventario se carga las partes asociadas a él."></span>');?>
									<?php
										echo Select2::widget([
											'id' => 'grupo_inventario',
											'name' => 'grupo_inventario',
											'data' => $array_grupoinventario,
											'value' => $model->parte->grupoInventario->attributes['id_grupo_inventario'],
											'options' => [
												'multiple' => false, 
												'placeholder' => 'Seleccione ...',
												'class' => 'form-control requerido',
												'aria-invalid' => 'true',
											],
											'pluginOptions' => [
												'allowClear' => true
											],
											'pluginEvents' => [
											   "select2:select" => "function() {
												   $('#herramienta-id_parte').find('option').remove().end();
												   CargarPartes();
												}",
											   "select2:unselect" => "function() {
													$('#herramienta-id_parte').find('option').remove().end();
													$('#herramienta-codigo').val('');
													$('#herramienta-nombre').val('');
												}",
											]
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
								
								<div class="col-md-8">
                                    <?php
                                        echo $form->field($model, 'id_parte')->widget(Select2::classname(), [
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione parte ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
											'pluginEvents' => [
											   "select2:select" => "function() {
													$('#herramienta-codigo').val(this.value);
													$('#herramienta-nombre').val($('#herramienta-id_parte').find('option:selected').text());
												}",
											   "select2:unselect" => "function() {
													$('#herramienta-codigo').val('');
													$('#herramienta-nombre').val('');
												}",
											]
                                        ])->label($model->getAttributeLabel('id_parte').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Para que esta lista tenga opciones se debe elegir un grupo de inventario."></span>');
                                    ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
							</div>
							<div class = "col-md-12">
                                <div class="col-md-3">
									<?php
										echo Html::label('Cantidad Inventario');
										echo Html::label('', 'cantidad_inventario', ['id' => 'cantidad_inventario', 'class' => 'form-control']);
									?>
                                </div>

                                <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'activate')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['estado_registro'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione estado ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="form-group col-md-12 text-right">
                                    <?= Html::submitButton('Guardar', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
                                </div>
                            </div>
                        <?php ActiveForm::end(); ?>
                    </div>    
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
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
var title_msj = 'CREACIÓN HERRAMIENTA';
$(function() {
	//Si es edicion se recorre los campos para disparar las validaciones del modelo 
	if('<?=$model->codigo?>'){
		$(window).load(function() {
			$(".panel-body input, select").each(function() {
				if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
					$(this).select();$(this).blur();$(this).focus();
				}
			});
			$(window).scrollTop(0);
		});
		CargarPartes();
		$('#herramienta-id_parte').val('<?=$model->id_parte?>').trigger('change');

		// Consultar inventario
		CargarInventario(<?=$model->id_parte?>);
	}

	//Recorre campos buscando validaciones modelo
	$("#enviar").hover(function() {
		$(".panel-body input, select").each(function() {
			$("#"+this.id).select();
			$("#"+this.id).blur();
		});
		$(this).focus();
	});

	$("#enviar").click(function() {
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
			data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';
			event.preventDefault();
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(title_msj, data);return false;
		}

		//validar que se no haya errores en datos digitados segun modelo
		var datos_completos = 'S';
		$(".help-block").each(function() {
			if($(this).html()){
				datos_completos = 'N';
			}
		});
		if(datos_completos == 'N'){
			data['success'] = 0;
			data['msg'] = '<label>La información digitada es incorrecta</label>';
			event.preventDefault();
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(title_msj, data);return false;
		}

		//validar que no haya una herramienta con el mismo código
		if($("#herramienta-codigo").val()){
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=herramienta%2Frevisarexistentes'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {'identificacion': $("#herramienta-codigo").val(), 'edicion': '<?=$model->id_herramienta?>'},
				success: function (resp) {
					if(resp == 1){
						data['success'] = 0;
						data['msg'] = '<label>La herramienta que desea crear ya existe</label>';  
						event.preventDefault();
						$btn.button('reset');
						$('#loading').addClass('hide');
						lanzaRespuesta(title_msj, data);return false;
					}else{
						$btn.button('reset');
						$('#loading').removeClass('hide');
					}
				}
			});
		}

		$btn.button('reset');
	});
});

var array_partes_grupoinventario = [];
function CargarPartes(){
	$('#loading').addClass('hide');
	array_partes_grupoinventario = [];
	$.ajax({
		url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=herramienta%2Fpartesgrupoinventario'?>',
		type: 'post',
		async: false, 
		dataType: "json",
		data: {'grupo_inventario': $("#grupo_inventario").val()},
		success: function (resp) {
			// console.log('resp', resp)
			
			$('#herramienta-id_parte').find('option').remove().end();	
			if(resp.success == 0){
				lanzaRespuesta(title_msj, resp);return false;
			}else{
				$.each(resp.msg, function( index, value ) {
					array_partes_grupoinventario[index] = value.codigo;
					$("#herramienta-id_parte").append(new Option(value.nombre, index));
				});
				$("#herramienta-id_parte").val('').trigger('change');
				$('#loading').addClass('hide');	
			}
			// console.log(array_partes_grupoinventario)
		}
	});
}

function CargarInventario(id_parte){
	$.ajax({
		url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=herramienta%2Finventario'?>',
		type: 'post',
		dataType: "json",
		async: false,
		data: {
			'id_parte' : id_parte
		},
		success: function (data) {
			console.log(data);
			var inventario = null;
			if(data.success == 0){
				inventario = data.msg;
			}else{
				$.each(data, function( index, value ) {
					$('#cantidad_inventario').html(value.cantidad_inventario);
				});
			}
		}
	});
}
</script>
