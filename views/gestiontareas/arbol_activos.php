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
                        <h5><b><em>árbol activos</em></b></h5>
						
						<div class='row'>
							<div class='col-md-12 col-xs-12'>
								<input type="text" id="w1_q" value="" class="input form-control" placeholder = "DIGITE ACTIVO A BUSCAR">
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
												'url' => Yii::$app->request->baseUrl.'/index.php?r=gestiontareas%2Farbolactivos',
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
										"plugins" => ["dnd", "contextmenu", "state", "search", "json_data"],
									]
								]);
							?>
						</div>
                    </div>

                    <div class="col-md-6 col-xs-12 panel_taxonomia">
                        <h5><b><em>descripción activo</em></b></h5>
                        <div id="infoActivo" class="col-md-12 col-xs-12"></div>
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
    var id_select;
    var text_select;
    var id_select_ant;
    var title_msj  = 'ACTUALIZACIÓN ACTIVOS';
    var data_arbol = [];
    $(function() {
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

            var respuesta = [];
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=activo%2Fbuscardesdearbol'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'id_estructura_arbol': id_select},
                success: function (resp) {// console.log(resp['success']);
                    if(resp['success'] == 0){
                        $("#infoActivo").html('<h4><label class="text-danger">'+resp['msg'].toUpperCase()+'</label></h4>');
                    }else{
                        $("#infoActivo").html('<br>');var string = '';
                        $.each(resp['msg'], function( index, value ) {
                            string+= '<div class="col-md-12 col-xs-12"><label><b>'+index.toUpperCase()+'</b></label></div><div class="col-md-12 col-xs-12"><label class="form-control">'+value+'</label></div><div class = "col-md-12 col-xs-12 clearfix"></div>';
                        });

                        $("#infoActivo").append(string);
                    }
                }
            });
        });

        $('#w1').bind('delete_node.jstree', function (e, data) {
            // console.log('delete_node2', e);
            // console.log('delete_node2', data);
            data['success'] = 0;
            data['msg'] = '<b class="text-danger"><label>OPCIÓN NO HABILITADA</label></b>';
            lanzaRespuesta('CREACIÓN NODOS', data);
            $("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
        });

        $('#w1').bind('create_node.jstree', function (e, data) {
           // console.log('create_node1', e);
           // console.log('create_node2', data);
            data['success'] = 0;
            data['msg'] = '<b class="text-danger"><label>OPCIÓN NO HABILITADA</label></b>';
            lanzaRespuesta(title_msj, data);
            $("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
        });

        $('#w1').bind('rename_node.jstree', function (e, data) {
           // console.log('rename_node1', e); console.log('rename_node2', data);
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Feditarbol'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'action': e.type, 'data': JSON.stringify(data), 'arbol': 'activos'},
                success: function (resp) {console.log(resp['success']);
                    // if(resp['success'] == 0){
                        lanzaRespuesta(title_msj, resp);
                        creacion = 0;
                    // }
                }
            });
        });

        $('#w1').bind('move_node.jstree', function (e, data) {
           // console.log('move_node1', e);// console.log('move_node2', data);
            // Si padre es activo y nodo movido es bodega
            var respuesta = [];
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Feditarbol'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'action': e.type, 'data': JSON.stringify(data), 'arbol': 'activos'},
                success: function (resp) {console.log(resp['success']);
                    lanzaRespuesta('MOVIMIENTO NODOS', resp);
                    if(resp['success'] == 0){    
                        $("#BtnCerrar").attr('onclick', "location.reload();");
                    }
                }
            });
        });

        $('#w1').bind("paste.jstree", function (e, data) {
            // console.log('paste1', e); console.log('paste2', data);
                data['success'] = 0;
                data['msg'] = '<b class="text-danger"><label>OPCIÓN NO HABILITADA</label></b>';
				lanzaRespuesta('MOVIMIENTO NODOS', data);
				$("#BtnCerrar").attr('onclick', "location.reload();$('#loading').removeClass('hide');");
		});
    });
</script>