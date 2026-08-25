<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\FormularioAtributo */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-formulario-vehiculos");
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

    select option, form li {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 col-xs-12 clearfix"><br/></div>
                    <div class="col-md-12 col-xs-12">

                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>
                            <div class = "col-md-12 col-xs-12 hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
								<?= $form->field($model, 'campo_tabladb')->hiddenInput(['maxlength' => true, 'class' => ''])?>
                            </div>

							<?php
								$hide_select = '';
								if($model->tipo <> 'select'){ 
									$hide_select = 'hide';
								}

								$hide_tablabasica = '';
								if($model->tipo <> 'tablabasica' ){ 
									$hide_tablabasica = 'hide';
								}
								
								$hide_tablaempresa = '';
								if($model->tipo <> 'tablaempresa' ){ 
									$hide_tablaempresa = 'hide';
								}

								$hide_operacion = '';
								// if($model->tipo <> 'hide_operacion' ){ 
									// $hide_operacion = 'hide';
								// }
							?>

                            <div class = "col-md-12 col-xs-12">
                                <div class="col-md-3 col-xs-12">
                                    <?= $form->field($model, 'tipo')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['tipo_campo_atributo'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione tipo campo ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-5 col-xs-12 classTablasBasicas <?=$hide_tablabasica?>">
                                    <?= $form->field($model, 'url')->widget(Select2::classname(), [
                                            'data' => $array_tablas_basicas,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione tabla básica ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
								<div class="col-md-4 col-xs-12 classTablasBasicas <?=$hide_tablabasica?>">
									<div id = "div_listacampostablabasica" name = "div_listacampostablabasica">
										<?php
											echo '<label>'.$model->getAttributeLabel('campo_tabladb').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Seleccione los campos que desea visualizar."></span></label>';
											if($model->url){
												$array_campos = [];
												foreach(explode(',',$model->campo_tabladb) AS $campos){
													$array_campos[$campos] = $campos;
												}

												echo Select2::widget([
													'id' => 'campos',
													'name' => 'campos',
													'data' => $array_campos_tablas_basicas['msg'],
													'value' => $array_campos,
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione ...',
														'class' => 'requerido claseCreacion',
														'data-id' => 'campos',
														'aria-required'=> "false",
														'titulo' => 'campos'
													],
													'pluginOptions' => [
														'allowClear' => true, 
														'multiple' => true,
														'tags' => true,
														'maximumSelectionLength' => Yii::$app->params['cantidad_campos_atributo_formulario'],
														'closeOnSelect' => true,
													],
													'showToggleAll' => false,
													'pluginEvents' => [
													   "select2:select" => "function() {
															$('#formularioatributo-campo_tabladb').val($(this).select2('val'));
															$('#formularioatributo-nombre').val($(this).select2('val')[0]);
														}",
													   "select2:unselect" => "function() {
															$('#formularioatributo-campo_tabladb').val($(this).select2('val'));
															$('#formularioatributo-nombre').val($(this).select2('val')[0]);
														}" 
													]
												]);
											} else {
												echo Select2::widget([
													'id' => 'campos',
													'name' => 'campos',
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione ...',
														'class' => 'requerido',
														'data-id' => 'campos',
														'aria-required'=> "false",
														'titulo' => 'campos'
													],
													'pluginOptions' => [
														'allowClear' => true,
														'multiple' => true,
														'tags' => true,
														'maximumSelectionLength' => Yii::$app->params['cantidad_campos_atributo_formulario'],
														'closeOnSelect' => true,
													],
													'showToggleAll' => false,
													'pluginEvents' => [
													   "select2:select" => "function() {
															$('#formularioatributo-campo_tabladb').val($(this).select2('val'));
															$('#formularioatributo-nombre').val($(this).select2('val')[0]);
														}",
													    "select2:unselect" => "function() {
															$('#formularioatributo-campo_tabladb').val($(this).select2('val'));
															$('#formularioatributo-nombre').val($(this).select2('val')[0]);
														}" 
													]
												]);
											}
										?>
									</div>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
                                <div class="col-md-9 col-xs-12 classOpciones <?=$hide_select?>">
                                    <label>Lista Opciones (Se deben separar con punto y coma(;) )</label>
                                    <textarea id="opciones" name="opciones" rows="2" class="form-control"><?=isset($opciones)?$opciones:null?></textarea>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
								<div class="col-md-5 col-xs-12 classTablasEmpresa <?=$hide_tablaempresa?>">
									<label>Tabla empresa</label>
									<?php
										echo Select2::widget([
											'id' => 'tablaempresa',
											'name' => 'tablaempresa',
											'data' => $array_tablas_empresa,
											'value' => $model->nombre_tabladb,
											'language' => 'es',
											'options' => [
												'placeholder' => 'Seleccione ...',
												'class' => 'requerido',
												'data-id' => 'tablaempresa',
												'aria-required'=> "false",
												'titulo' => 'tabla empresa'
											],
											'pluginOptions' => [
												'allowClear' => true, 
												'multiple' => false,
												'tags' => true,
												'closeOnSelect' => true,
											],
											'showToggleAll' => false,
											'pluginEvents' => [
											   "select2:select" => "function() {
													$('#formularioatributo-campo_tabladb').val('');
													$('#formularioatributo-nombre').val(null).trigger('change');
												}",
											   "select2:unselect" => "function() {
													$('#formularioatributo-campo_tabladb').val('');
													$('#formularioatributo-nombre').val(null).trigger('change');
												}" 
											]
										]);
									?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
								<div class="col-md-4 col-xs-12 classTablasEmpresa <?=$hide_tablaempresa?>">
									<div id = "div_listacampostablabasica" name = "div_listacampostablabasica">
										<label>Campo tabla empresa</label>
										<?php
											$array_campos = [];
											foreach(explode(',',$model->campo_tabladb) AS $campos){
												$array_campos[$campos] = $campos;
											}

											echo Select2::widget([
												'id' => 'campostablaempresa',
												'name' => 'campostablaempresa',
												'data' => $array_campos_tablas_empresa[$model->nombre_tabladb],
												'value' => $array_campos,
												'language' => 'es',
												'options' => [
													'placeholder' => 'Seleccione ...',
													'class' => 'requerido',
													'data-id' => 'campostablaempresa',
													'aria-required'=> "false",
													'titulo' => 'campos tabla empresa'
												],
												'pluginOptions' => [
													'allowClear' => true, 
													'multiple' => true,
													'tags' => true,
													'closeOnSelect' => true,
												],
												'showToggleAll' => false,
												'pluginEvents' => [
												   "select2:select" => "function() {
														$('#formularioatributo-campo_tabladb').val($(this).select2('val'));
														$('#formularioatributo-nombre').val($(this).select2('val')[0]);
													}",
												   "select2:unselect" => "function() {
														$('#formularioatributo-campo_tabladb').val($(this).select2('val'));
														$('#formularioatributo-nombre').val($(this).select2('val')[0]);
													}" 
												]
											]);
										?>
									</div>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
							</div>

							<div class = "col-md-12 col-xs-12">
                                <div class="col-md-10 col-xs-12">
                                    <?php
										// if($model['nombre_tabladb']){
											// echo $form->field($model, 'nombre')->textInput(['readOnly' => 'readOnly', 'maxlength' => true]);
										// }else{
											echo $form->field($model, 'nombre')->textInput(['maxlength' => true]);
										// }
									?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-2 col-xs-12">
                                    <?= $form->field($model, 'orden')->textInput() ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12 col-xs-12">
                                <div class="col-md-9 col-xs-12">
                                  <?= $form->field($model, 'texto_ayuda')->textInput(['maxlength' => true]) ?>
                                </div>

                                <div class="col-md-3 col-xs-12">
                                    <?php
										if($model->campoFormularios){
											echo '<label>'.$model->getAttributeLabel('activate').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="No se puede inactivar porque esta incluido en un formulario. <br/>Si desea hacerlo se debe retirar primero"></span></label>';
											echo '<label class="form-control">'.Yii::$app->params['estado_registro'][$model->activate].'</label>';
											echo $form->field($model, 'activate')->hiddenInput(['maxlength' => true])->label('');
										}else{
											echo $form->field($model, 'activate')->widget(Select2::classname(), [
												'data' => Yii::$app->params['estado_registro'],
												'language' => 'es',
												'options' => ['placeholder' => 'Seleccione estado ...'],
												'pluginOptions' => [
													'allowClear' => true
												],
											]);
										}
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12 col-xs-12 clearfix"><br></div>

                            <div class = "col-md-12 col-xs-12">
                                <div class="form-group col-md-12 col-xs-12 text-right">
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
    var titulo_msg = '<label>CREACIÓN ATRIBUTO FORMULARIO</label>';
	var array_campos_tablas_empresa = <?php echo json_encode($array_campos_tablas_empresa)?>;
    $(function() {
        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->id_formulario_atributo?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

        // Consultar campos tabla
        $("#formularioatributo-url").change(function() {
			var valor = this.value;

			$("#loading").removeClass("hide");
			if(valor){
				setTimeout(function(){
					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=formularioatributo%2Flistacampostabla'?>',
						type: 'post',
						async: false, 
						dataType: "json",
						data: {'url':valor},
						success: function (resp) {
							// console.log('resp', resp)
							$("#loading").addClass("hide");	
							$('#campos').find('option').remove().end();

							if(resp.success == 1){
								$.each(resp.msg, function( i, v ) {
									if(i != 'id_'+resp.tabla){
										$("#campos").append(new Option(v, i));
									}
								})
								$('#campos').val('').trigger('change').attr('disabled', false);
							}else{
								$("#campos").append(new Option(resp.msg, null));
								$("#campos").val(["null"]).trigger('change').attr('disabled', true);
							}
						}
					});	
				}, 30);
			}else{
				$("#loading").addClass("hide");	
			}
        });

        // Consultar campos tabla empresa
        $("#tablaempresa").change(function() {
			var valor = this.value;
			if(valor){
				$('#campostablaempresa').find('option').remove().end();
				$.each(array_campos_tablas_empresa[valor], function(optionValue, optionText) {
					console.log(optionValue,optionText);
					$('#campostablaempresa').append(new Option(optionText, optionValue));
				});
			}
        });

        //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
                // $(".datepicker").datepicker("hide");
            });
            $(this).focus();
        });

        // Muestra caja opciones lista
        $("#formularioatributo-tipo").change(function() {
			$('.classOpciones').addClass('hide');
			$('.classTablasBasicas').addClass('hide');
			$('.classTablasEmpresa').addClass('hide');
			
			$('#formularioatributo-nombre').val(null).trigger('change');

			$('#formularioatributo-url').val('').trigger('change');
			$('#campos').val('').trigger('change');

			$('#opciones').val('').trigger('change');

			$('#formularioatributo-url').val(null).trigger('change');

			$('#tablaempresa').val('').trigger('change');			
			$('#campostablaempresa').val('').trigger('change');			

            if(this.value == 'select'){
                $('.classOpciones').removeClass('hide');
            }else{
				if(this.value == 'tablabasica'){
					$('.classTablasBasicas').removeClass('hide');
				}else{
					if(this.value == 'tablaempresa'){
						$('.classTablasEmpresa').removeClass('hide');
					}else{
						$('.classOpciones').addClass('hide');
					}
				}
            }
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
                lanzaRespuesta(titulo_msg, data);return false;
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
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#formularioatributo-tipo").val()=='select' && !$('#opciones').val()){
                data['success'] = 0;
                data['msg'] = '<label>Digite las opciones de la lista</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#formularioatributo-tipo").val() != 'select'){
                $('#opciones').val('');
            }

            if($("#formularioatributo-tipo").val()=='tablabasica' && !$('#formularioatributo-url').val()){
                data['success'] = 0;
                data['msg'] = '<label>Seleccione la tabla básica de la lista</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#formularioatributo-tipo").val()=='tablabasica' && ($('#formularioatributo-campo_tabladb').val() == 'null' || !$('#formularioatributo-campo_tabladb').val())){
                data['success'] = 0;
                data['msg'] = '<label>Seleccione el campo de la tabla básica de la lista</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#formularioatributo-tipo").val()=='tablaempresa' && !$('#tablaempresa').val()){
                data['success'] = 0;
                data['msg'] = '<label>Seleccione la tabla empresa de la lista</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#formularioatributo-tipo").val()=='tablaempresa' && ($('#formularioatributo-campo_tabladb').val() == 'null' || !$('#formularioatributo-campo_tabladb').val())){
                data['success'] = 0;
                data['msg'] = '<label>Seleccione el campo de la tabla empresa de la lista</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#formularioatributo-tipo").val() != 'tablabasica' && $("#formularioatributo-tipo").val() != 'tablaempresa'){
                $('#formularioatributo-campo_tabladb').val('').trigger('change');
            }

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=formularioatributo%2Frevisarexistentes'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'identificacion': $("#formularioatributo-nombre").val()},
                success: function (resp) {
                    if(resp == 1){
                        data['success'] = 0;
                        data['msg'] = '<label>El atributo que desea crear ya existe</label>';  
                        event.preventDefault();
                        $btn.button('reset');
                        $('#loading').addClass('hide');
                        lanzaRespuesta(titulo_msg, data);return false;
                    }else{
                        $btn.button('reset');
                        $('#loading').removeClass('hide');
                    }
                }
            });

            $btn.button('reset');
        });
    });
</script>