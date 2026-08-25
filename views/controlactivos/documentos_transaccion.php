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
							<div class='col-md-12 col-xs-12'>
								<input type="text" id="w1_q" value="" class="input form-control" placeholder ="DIGITE BODEGA A BUSCAR">
							</div>
						</div><br>	
						
						<div class = "row">
							<?php
								echo \yiidreamteam\jstree\JsTree::widget([
									'containerOptions' => [
										'class' => 'data-tree',
									],
									'jsOptions' => [
										'core' => [
											'multiple' => false,
											'data' => [
												'url' => Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Farbolbodegas&f=d&mod=cr',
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
							<div class='col-md-12 col-xs-12'>
								<input type="text" id="w2_q" value="" class="input form-control" placeholder ="DIGITE BODEGA A BUSCAR">
							</div>
						</div><br>	
						
						<div class = "row">
							<?php
								echo \yiidreamteam\jstree\JsTree::widget([
									'containerOptions' => [
										'class' => 'data-tree',
									],
									'jsOptions' => [
										'core' => [
											'multiple' => false,
											'data' => [
												'url' => Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Farbolbodegas&f=d&mod=cr',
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

                    <div class="col-md-4 col-xs-12 panel_taxonomia">
						<h5><b><em>Documento</em></b></h5>
                        <div class="row col-xs-12" style="overflow: auto; max-height: 200px !important; min-height: 200px !important">
                            <?php
                                echo Select2::widget([
                                    'name' => 'id_documento',
                                    'id' => 'id_documento',
                                    'data' => $array_transacciones,
                                    'options' => [
                                        'multiple' => false, 
                                        'placeholder' => 'Seleccione Documento ...'
                                    ],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                    'pluginEvents' => [
                                       "change" => "function() { 
											console.log($(this).val()) 
											consulta();
										}",
                                    ],
                                ]);
                            ?>
                        </div>
                        <hr class="row col-xs-12 clearfix">
                        <!--h5><b><em>Empleados</em></b></h5-->
                        <h5><b><em>Cargos</em></b></h5>
                        <div class="row col-xs-12" style="overflow: auto; max-height: 200px !important; min-height: 200px !important">
                            <?php
                                // echo Select2::widget([
                                    // 'name' => 'id_empleado',
                                    // 'id' => 'id_empleado',
                                    // 'data' => $lista_empleados,
                                    // 'options' => [
                                        // 'multiple' => true, 
                                        // 'placeholder' => 'Seleccione Empleado ...'
                                    // ],
                                    // 'pluginOptions' => [
                                        // 'allowClear' => true
                                    // ],
                                // ]);
                                echo Select2::widget([
                                    'name' => 'id_cargo',
                                    'id' => 'id_cargo',
                                    'data' => $lista_cargos,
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
                    </div>

                    <hr class="row col-xs-12 clearfix">
                    <div class="form-group col-md-12 text-right">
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
<script type="text/javascript">
    var lista_bodegas = <?php echo json_encode($lista_bodegas)?>;
    var title = 'MOVIMIENTOS ENTRE BODEGAS';
    $(function() {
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
			
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fguardardocutrans'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                // data: {'arbol1': $("#arbol1").val(),'arbol2': $("#arbol2").val(), 'id_documento' : $("#id_documento").val(), 'id_empleado' : $("#id_empleado").val()},
                data: {'arbol1': $("#arbol1").val(),'arbol2': $("#arbol2").val(), 'id_documento' : $("#id_documento").val(), 'id_cargo' : $("#id_cargo").val()},
                success: function (resp) {
                    $btn.button('reset');
                    $('#loading').addClass('hide');
                    lanzaRespuesta(title, resp, false);
                }
            });
        });

		// Busqueda en el arbol 1.
		var to = false;
		$('#w1_q').keyup(function () {
			if(to) { clearTimeout(to); }
			to = setTimeout(function () {
				var v = $('#w1_q').val();
				$('#w1').jstree(true).search(v);
			}, 250);
		});
		
		
		// Busqueda en el arbol 2.
		var to = false;
		$('#w2_q').keyup(function () {
			if(to) { clearTimeout(to); }
			to = setTimeout(function () {
				var v = $('#w2_q').val();
				$('#w2').jstree(true).search(v);
			}, 250);
		});
		
        $('#w1').bind('select_node.jstree', function (e, data) {
           $('#arbol1').val(data.selected);
		   $("#id_documento").val('').trigger('change');
		   // $("#id_empleado").val('').trigger('change');
		   $("#id_cargo").val('').trigger('change');
        });

        $('#w2').bind('select_node.jstree', function (e, data) {
           $('#arbol2').val(data.selected);
		   $("#id_documento").val('').trigger('change');
		   // $("#id_empleado").val('').trigger('change');
		   $("#id_cargo").val('').trigger('change');
        });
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
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fconsultadocutrans'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id_tipo_transaccion': $('#id_documento').val(),'arbol1': $("#arbol1").val(),'arbol2': $("#arbol2").val()},
            success: function (resp) {
                // console.log(resp);
                // $("#id_documento").val(resp['array_documentos']).trigger('change');
                // $("#id_empleado").val(resp['array_empleados']).trigger('change');
                $("#id_cargo").val(resp['array_cargos']).trigger('change');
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