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
	
	.clasePacha label{
		color: #3c763d !important;
		font-weight: bold;		
	}

	.clasePacha input,
	.clasePacha .select2-container .select2-selection--single {
		border-color: #a94442 !important;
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
                <div class="panel-body" style="min-height: 500px;">
					<div class="row">
						<div class="text-right col-md-12 col-xs-12">
							<?php
								if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
									if(isset($permisos[2])){
										echo Html::button('<i class="glyphicon glyphicon-download-alt"></i> Importar Información', [
											'id' => 'masiva', 
											'type' => 'button', 
											'title' => '<label>Importar desde sistema integrado</label>', 
											'class' => 'text-primary btn btn-xs btn-default',
											'onclick' => "abrirImportacion()",
											'data-placement' => 'top',
											'data-toggle' => 'tooltip',
											'data-html' => 'true',
										]);
									}
								}
							?>
						</div>
					</div>
					<div class="col-md-12 col-xs-12 clearfix"></div>
					<div class="col-md-12 col-xs-12 clearfix"></div>
					<div class="col-md-12 col-xs-12 clearfix"></div>

                    <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 680px; min-height: 680px !important; max-width: 100%">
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
						<div class='col-md-12 col-xs-12 clearfix'></div>
                        <div class="col-md-12 col-xs-12 alert alert-info" role="alert"><label>Para crear un bodega se debe dar click en la bodega padre de la taxonomía, elegir la opción <em><u>create</u></em> y dar su respectivo nombre, despues parametrizarla en el panel que se encuentra a la derecha</label></div>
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
										"plugins" => ["dnd", "contextmenu", "state", "search"],
									]
								]);
							?>
						</div>
                    </div>

                    <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 680px; min-height: 680px !important; max-width: 100%">
                        <div class="col-md-12 col-xs-12">
                            <h5 id="listado_nodo"><b><em>PARAMETRIZACIÓN BODEGA</em></b></h5>
                        </div>
                        <div class= "hide">
                            <?= $form->field($model_bodega, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                            <?= $form->field($model_bodega, 'id_bodega')->hiddenInput() ?>
                            <?= $form->field($model_bodega, 'id_estructura_arbol')->hiddenInput() ?>
							<?= Html::textInput('lista_total_ejes', '', ['id'=> 'lista_total_ejes']) ?>
                        </div>
						
                        <div class="table-responsive col-md-12 col-xs-12">
                            <div class="col-md-12 col-xs-12">
                                <?= $form->field($model_bodega, 'codigo')->textInput(['maxlength' => true]) ?>
								 <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

							<div class="col-md-12 col-xs-12">
                                <?= $form->field($model_bodega, 'nombre')->textInput(['maxlength' => true]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

							<div class="col-md-12 col-xs-12">
                                <?= $form->field($model_bodega, 'descripcion')->textarea(['rows' => 3]) ?>
                            </div>

							<div class="col-md-6 col-xs-12">
                                <?= $form->field($model_bodega, 'cant_max_activos')->textInput(['maxlength' => true]) ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
							</div>

							<div class="col-md-6 col-xs-12">
                                <?php
                                    echo $form->field($model_bodega, 'es_eje')->widget(Select2::classname(), [
                                        'data' => ['0' => 'NO','1' => 'SI'],
                                        'language' => 'es',
                                        'options' => ['placeholder' => 'Es eje ...'],
										'size' => Select2::SMALL,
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
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

							<div class='col-md-12 col-xs-12 clearfix'></div>

                            <div class="col-md-12 col-xs-12 clasePacha hide">
                                <?php
                                    echo $form->field($model_bodega, 'tipo_pacha')->widget(Select2::classname(), [
                                        'data' => $array_tipo_eje,
                                        'language' => 'es',
										'size' => Select2::SMALL,
                                        'options' => [
											'placeholder' => 'Tipo Eje ...',
										],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
										'pluginEvents' => [
										   "select2:select" => "function() {
												consultarDataEje();
											}",
										   "select2:unselect" => "function() {
											   $(this).val('').trigger('change');
												consultarDataEje();
											}",
										]
                                    ]);
                                ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

							<div class="col-md-12 col-xs-12 ClassPresiones hide">
								<?=Html::label('Presiones recomendadas <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Información usada para control activos (llantas)"></span>');?>
							</div>

							<div class="col-md-12 col-xs-12 clearfix ClassPresiones hide">
								<div class="panel panel-default col-md-12 col-xs-12" style = "">
									<div class="col-md-12 col-xs-12 clearfix"><br/></div>
									<br/><div id="error_presiones" class="alert alert-warning text-center" role="alert"><label>No hay presiones establecidas.<br><small>Para hacerlo vaya al formulario de parte, pestaña caracterización</small></label></div>
									<?php
										foreach($array_tipo_eje AS $id_tipo_eje => $data_tipo_eje){
											?>
												<div class = "col-md-12 col-xs-12">
													<?=Html::label($data_tipo_eje, 'label_tipo_eje'.$id_tipo_eje, ['id' => 'label_tipo_eje'.$id_tipo_eje]);?>	
												</div>

												<div class="col-md-12 col-xs-12 clearfix"></div>

												<div class = "col-md-9 col-xs-12">
													<?=Select2::widget([
															'id' => 'cond_uso_llanta'.$id_tipo_eje,
															'name' => 'cond_uso_llanta'.$id_tipo_eje,
															'data' => $SistemasMedida,
															'value' => $data[0]['medidas_recomendadas'][$id_tipo_eje],
															'language' => 'es',
															'size' => Select2::SMALL,
															'options' => [
																'placeholder' => 'Unidad medida ...',
																'class' => 'ClassPresiones',
																'data-id' => 'cond_uso_llanta'.$id_tipo_eje,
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
												</div>
												
												<div class = "col-md-3 col-xs-12">
													<?= Html::textInput('presion_uso_llanta'.$id_tipo_eje, $data[0]['medidas_recomendadas'][$id_tipo_eje]['valor'], ['id'=> 'presion_uso_llanta'.$id_tipo_eje, 'class' => 'form-control ClassPresiones', 'placeholder' => 'Valor ...']) ?>
												</div>
											<?php
										}
									?>
									<div class="col-md-12 col-xs-12 clearfix"><br/></div>
								</div>
							</div>
							
							<div class='col-md-12 col-xs-12 clearfix'></div>

							<div class="col-md-12 col-xs-12 clasePacha hide">
								<?=Html::label('Agrupación Ejes <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Distribución de los ejes dentro del activo"></span>');?>
							</div>

							<div class="col-md-12 col-xs-12 clearfix clasePacha hide">
								<div class="panel panel-default col-md-12 col-xs-12">

									<div class='col-md-12 col-xs-12 clearfix'><br/></div>

									<div class = "col-md-6 col-xs-12">
										<?=Html::label('Asociaciones', 'asociaciones');?>	
										<?=Select2::widget([
												'id' => 'lista_ejes',
												'name' => 'lista_ejes',
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Ejes ...',
													'data-id' => 'lista_ejes'
												],
												'pluginOptions' => [
													'allowClear' => true,
													'multiple' => true, 
												],
												'pluginEvents' => [
												   "select2:select" => "function(e) {

													}",
												   "select2:unselect" => "function(e) {

													}",
													"select2:unselecting" => "function(e) {
														console.log('e', e.params.args.data.id);
														console.log('id_bodega', $('#bodega-id_estructura_arbol').val());

														if($('#bodega-id_estructura_arbol').val() == e.params.args.data.id){
															data = [];
															data['success'] = 0;
															data['msg'] = '<label>No se puede borrar la asociación del eje que esta editando</label>';
															lanzaRespuesta('<label>Crear bodegas</label>', data);return false;
														}
													}",
												]
											]);
										?>
									</div>

									<div class = "col-md-6 col-xs-12">
										<?php
											$array_agrupadores = [];$array_agrupadores_valor = [];
											foreach(Yii::$app->params['agrupador_ejes'] AS $key_agrupador => $data_agrupador){												
												$array_agrupadores[$key_agrupador] = $data_agrupador['nombre'];
												$array_agrupadores_valor[$key_agrupador] = $data_agrupador['valor'];
											}

											echo $form->field($model_bodega, 'agrupador')->widget(Select2::classname(), [
												'data' => $array_agrupadores,
												'language' => 'es',
												'size' => Select2::SMALL,
												'options' => [
													'placeholder' => 'Tipo Eje ...',
												],
												'pluginOptions' => [
													'allowClear' => true
												],
												'pluginEvents' => [
												    "select2:select" => "function() {
														if($('#bodega-cant_max_activos').val() != agrupador_ejes[this.value].valor){
															data = [];
															data['success'] = 0;
															data['msg'] = '<label>EL valor del campo <em>cant max activos (<u>'+$('#bodega-cant_max_activos').val()+'</u>)</em> no coincide con la cantidad (<u><em>'+agrupador_ejes[this.value].valor+'</em></u>) configurada en el agrupador</label>';
															$(this).val('null').trigger('change');
															lanzaRespuesta('<label>Crear bodegas</label>', data);return false;
														}
													}",
												    "select2:unselect" => "function() {

													}",
												]
											]);
										?>
									</div>

									<div class='col-md-12 col-xs-12 clearfix'><br/></div>
								</div>
							</div>

							<div class='col-md-12 col-xs-12 clearfix'></div>

                            <div class="col-md-6 col-xs-12">
                                <?php
                                    echo $form->field($model_bodega, 'ubicacion_bodega')->widget(Select2::classname(), [
                                        'data' => ['0' => 'NO','1' => 'SI'],
                                        'language' => 'es',
										'size' => Select2::SMALL,
                                        'options' => ['placeholder' => 'Es ubicación ...'],
                                        'pluginOptions' => [
                                            'allowClear' => false
                                        ],
                                    ]);
                                ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
							
                            <div class="col-md-6 col-xs-12">
                                <?php
                                    echo $form->field($model_bodega, 'activate')->widget(Select2::classname(), [
                                        'data' => Yii::$app->params['estado_registro'],
                                        'language' => 'es',
										'size' => Select2::SMALL,
                                        'options' => ['placeholder' => 'Seleccione estado ...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ]);
                                ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="col-md-6 col-xs-12">
                                <?php
                                    echo $form->field($model_bodega, 'operacional')->widget(Select2::classname(), [
                                        'data' => ['0' => 'NO','1' => 'SI'],
                                        'language' => 'es',
										'size' => Select2::SMALL,
                                        'options' => ['placeholder' => 'Es ubicación ...'],
                                        'pluginOptions' => [
                                            'allowClear' => false
                                        ],
                                    ])->label($model_bodega->getAttributeLabel('operacional').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Es una bodega que hace parte de la infraestructura de la empresa"></span>');
                                ?>
								<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>

                            <div class="form-group col-md-12 col-xs-12 text-right">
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

    Modal::begin([
        'header'=>'<h4 class="modal-title"><label>Importar Información</label></h4>',
        'footer'=>'
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
			<button id="importarProveedor" name="importarProveedor" onclick ="importarDatos()" class="btn btn-primary">Importar</button>
		',
        'id'=>'ModalImportacion',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
    ?>
		<div class="modal-body">
			<div class = "row">
				<div class = "col-md-3 col-xs-12">
					<label>Código Bodega</label>
				</div>
				<div class = "col-md-9 col-xs-12">
					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					<input type="text" id="codigo_bodega" class="form-control ImportarRequerido">
				</div>
			</div>
			<div class = "row text-right">
				<label><h5><span class="label label-warning">Para importar todas las bodegas digite %</span></h5></label>
			</div>
			<div class = "row"><div id = "error" class="alert alert-danger hide" role="alert"></div></div>
		</div>
    <?php
    Modal::end();
?>

<script type="text/javascript">
	var formulario = 'arbol_bodega';
    var id_select;
    var text_select;
    var lista_bodegas = <?php echo json_encode($lista_bodegas)?>;
    var array_tipo_eje = <?php echo json_encode($array_tipo_eje)?>;
    var agrupador_ejes = <?php echo json_encode(Yii::$app->params['agrupador_ejes'])?>;
    var id_select_ant;
    var title_msj  = '<label>Crear bodegas</label>';
    var data_arbol = [];
    $(function() {
		$('[data-toggle="tooltip"]').tooltip();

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
                data['msg'] = '<label>Elija el agrupador eje</label>';       
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

			// Los campos de agrupación de ejes todos deben estar llenos
            if((!$('#lista_ejes').val() && $('#bodega-agrupador').val()) ||
				($('#lista_ejes').val() && !$('#bodega-agrupador').val())
			){
                data['success'] = 0;
                data['msg'] = '<label>Todos los campos de agrupación ejes debe estar llenos</label>';       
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
                        $('#bodega-agrupador').val(value1['agrupador']).trigger('change');
                        $('#bodega-operacional').val(value1['operacional']).trigger('change');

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
			
			consultarDataEje();
			consultarDataPresiones();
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

	function consultarDataEje(){
		$('#lista_ejes').empty().trigger('change');
		
		var id_tipo_eje = $('#bodega-tipo_pacha').val();		
 		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fdatosnodoeje'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'id_estructura_arbol' : $('#bodega-id_estructura_arbol').val(), 'id_tipo_eje' : id_tipo_eje, 'id_agrupador_eje' : $('#bodega-agrupador').val()},
			success: function (resp) {
				// console.log('consultarDataEje', resp);

				var cadena ='';
				var array_key_nodos = [];
				$.each(resp.array_nodohermanos, function( index, value ) {
					cadena+='<option value='+index+'>'+value+'</option>';
					array_key_nodos[array_key_nodos.length] = index;
				});

				$('#lista_ejes').append(cadena);
				
				// Agregar asociaciones creadas
				$('#lista_ejes').val(resp.array_agrupacion);

				// Capturar todos los nodos hermanos que tiene el nodo elegido
				$('#lista_total_ejes').val(array_key_nodos);
			}
		});
	}

	function consultarDataPresiones(){
		$('.ClassPresiones').val('').trigger('change');
		$('.ClassPresiones').addClass('hide');
 		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fdatosvaloresrecomendadas'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'id_estructura_arbol' : $('#bodega-id_estructura_arbol').val()},
			success: function (resp) {
				// console.log('consultarDataPresiones', resp);

				$.each(array_tipo_eje, function(key, value) {
					$('#label_tipo_eje'+key).hide();
					$('#cond_uso_llanta'+key).next(".select2-container").hide();
					$('#presion_uso_llanta'+key).hide();
				});

				if(resp.parte_marca_tipo_eje.length == 0){
					$('.ClassPresiones').removeClass('hide');
					$('#error_presiones').show();
				} else {
					$('#error_presiones').hide();
					$.each(resp.parte_marca_tipo_eje, function(key, value) {
						$('.ClassPresiones').removeClass('hide');
						$('#label_tipo_eje'+value.id_tipo_eje).show();
						$('#cond_uso_llanta'+value.id_tipo_eje).next(".select2-container").show();
						$('#presion_uso_llanta'+value.id_tipo_eje).show();

						$('#cond_uso_llanta'+value.id_tipo_eje).val(value.id_sistema_medida).trigger('change');
						$('#presion_uso_llanta'+value.id_tipo_eje).val(value.valor);
					});
				}
			}
		});
	}
	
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

	function abrirImportacion(){
		$('#ModalImportacion').modal('show');
	}

	function importarDatos(){
		var $btn = $('#importarProveedor').button('loading');
		$('#error').addClass('hide');
		$('#loading').removeClass('hide');	
		$('#error').html('');
		var valido = 'S';
		$(".ImportarRequerido").each(function() {
			if(!$(this).val()){
				$('#error').removeClass('hide');
				$('#error').html('<label><b>Error!</b> DIGITE LOS CAMPOS OBLIGATORIOS</label>');
				$btn.button('reset');
				$('#loading').addClass('hide');
				valido = 'N';
			}
		});

		if(valido == 'S'){
			setTimeout(function () {
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fimportarinfobodega'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {'codigo_bodega': $("#codigo_bodega").val()},
					success: function (resp) {
						$('#loading').addClass('hide');	
						$btn.button('reset');
						if(resp['success'] == 0){
							$btn.button('reset');
							$('#error').removeClass('hide');
							$('#error').html(resp['msg']);
							return false;
						}else{
							if(resp['success'] == 1){
								$('#ModalImportacion').modal('hide');
								$btn.button('reset');
								lanzaRespuesta('<label>Importar Bodega</label>', resp);
							}
						}
					}
				});
			}, 20);
		}
	}
</script>