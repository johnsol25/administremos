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

use yii\widgets\Pjax;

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
</style>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="min-height: 500px;">
                    <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px; max-width: 100%">
                        <label><h5><b><em>árbol bodegas</em></b></h5></label>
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
                                    <span class='label' style="background: #000">PARAMETRIZADO</span>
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
								<input type="text" id="w1_q" value="" class="input form-control" placeholder ="DIGITE ACTIVO A BUSCAR">
							</div>
						</div><br/>

						<div class = "row">
							<?php
								// http://yiidreamteam.com/yii2/jstree
								// https://github.com/vakata/jstree#dnd
								// https://www.jstree.com/api/#/?q=.jstree%20Event&f=move_node.jstree
								// https://www.npmjs.com/package/jstree#populating-the-tree-using-ajax-and-lazy-loading-nodes
								// https://gist.github.com/russianlagman/f0a891782010d4a4649d
								echo \yiidreamteam\jstree\JsTree::widget([
									'containerOptions' => [
										'class' => 'data-tree',
										'id' => 'arbol' 
									],
									'jsOptions' => [
										'core' => [
											'multiple' => false,
											'data' => [
												'url' => Yii::$app->request->baseUrl.'/index.php?r=suministros%2Farbolbodegas&f=b&mod=ac',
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
										"plugins" => ["state", "search"],
									]
								]);
							?>
						</div>

                    </div>
                    <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
                        <label><h5><b><em>lista activos</em></b></h5></label>
                        <div class="table-responsive col-md-12 col-xs-12">
                            <?php
                                $activos = (new Consultas)->activosAsocio();
                                $campos_no_mostrar = array('id_activo');
                                $searchAttributes = [];
                                $searchModel = [];
                                $searchColumns = [];
                                ActiveForm::begin(['action' => '', 'id' => 'activos', 'method' => 'get',]);
                                    if(isset($activos[0])){
                                        foreach ($activos[0] as $key => $value) {
                                            $searchAttributes[]=$key;
                                        }

                                        foreach ($searchAttributes as $searchAttribute) {
                                            $filterName = $searchAttribute;
                                            $filterValue = Yii::$app->request->getQueryParam($filterName, '');
                                            $searchModel[$searchAttribute] = $filterValue;

                                            $filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';

                                            if(!in_array($searchAttribute, $campos_no_mostrar)){
                                                $searchColumns[] = [
                                                    'attribute' => $searchAttribute,
                                                    'filter' => $filer,
                                                    'value' => $searchAttribute,
                                                    'headerOptions' => ['style' => 'white-space: normal;'],
                                                ];
                                            }
                                            
                                            $activos = array_filter($activos, function($item) use (&$filterValue, &$searchAttribute) {
                                                return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
                                            });
                                        }
                                    }
                                ActiveForm::end();
                                $nombre_archivo = 'ACTIVOS CREADOS';

                                \yii\widgets\Pjax::begin(['id' => 'table-activos']);
                                echo GridView::widget([
                                    'dataProvider' => new ArrayDataProvider([
                                        'allModels' => $activos,
                                        'sort' => [
                                            'attributes' => $searchAttributes,
                                        ],
                                        'pagination' => [
                                            'pageSize' => 10,
                                        ],
                                    ]),
                                    'filterModel' => $searchModel,
                                    'options' => ['id'=> 'tabla_activos', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                    'columns' => array_merge(
                                        $searchColumns, [
                                        [
                                            'class' => '\kartik\grid\CheckboxColumn',
                                            'checkboxOptions'=>function ($model, $key, $index){
                                                return [
                                                    'id'=>"chk_$model[id_activo]", 
                                                    'title' => 'Marcar Activo', 
                                                    'data-model'=> $model,
                                                    'onclick' => 'Fmarcar(this)',
                                                ];
                                            },
                                        ],
                                    ]),
                                    'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
                                    // 'pjax' => true,
                                    'panel' => [
                                        'beforeOptions' => ['class'=>'kv-panel-before'],
                                        'footer' => true,
                                        'heading' => false,
                                    ],
                                    'toolbar' =>  [
                                        // ['content' => 
                                        //     Html::a('<i class="glyphicon glyphicon-file"></i> Crear', ['formulariotareas'], ['class' => 'btn btn-primary btn-sm']),
                                        // ],
                                        // // '{toggleData}',
                                        // '{export}',
                                    ],
                                    'panelBeforeTemplate' => '
                                        <div class="pull-left" style="padding-top: 10px">
                                            {summary}    
                                         </div>
                                         <div class="pull-right">
                                             <div class="btn-toolbar kv-grid-toolbar" role="toolbar">
                                                 {toolbar}
                                             </div>    
                                         </div>
                                         {before}
                                         <div class="clearfix"></div>',
                                    'panelTemplate' => '{panelBefore}{items}{pager}',
                                    'exportContainer' => ['class' => 'btn-group-sm'],
                                    'exportConfig' => [
                                        GridView::HTML => ['label' => 'HTML', 'filename' => $nombre_archivo],
                                        GridView::TEXT  => ['label' => 'Text', 'filename' => $nombre_archivo],
                                        GridView::EXCEL => ['label' => 'Excel','filename' => $nombre_archivo
                                        ],
                                        // GridView::PDF => ['label' => 'PDF'],
                                    ],
                                    'export' => [
                                        'showConfirmAlert' => false,
                                        'label' => 'Exportar',
                                        'fontAwesome' => false
                                    ],
                                    'condensed' => true,
                                    'bordered' => true,
                                    'striped' => true,
                                    'responsive'=>true,
                                    // 'floatHeader'=>true,
                                    'persistResize'=>false,
                                    'responsiveWrap' => false,
                                ]);
                                \yii\widgets\Pjax::end();
                            ?>
                        </div>
                    </div>

                    <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                    <div class="col-md-12 col-xs-12 alert alert-info">
                        <h4><span class="label label-primary" style="display: block;position: relative;top: -13px;">RESUMEN SELECCIÓN</span></h4>
                        <div id = "selecciones" style="position: relative; top: -15px;">
                            <label id="labelTaxonomia" style="color:#000"></label>
                            <div class="col-md-12 col-xs-12 clearfix"></div>
                            <ul class="list-group" style="font-size:0.8em"></ul>
                        </div>
                        <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                        <div class="col-md-12 col-xs-12 text-right">
                            <button type="button" class="btn btn-danger" onclick="borrar('selection_all', 2)">Eliminar Asignaciones</button> <button id="guardar" type="button" class="btn btn-primary">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
    var id_select;
    var id_select_ant;
    var text_select;
    var title_msj  = '<label>ASIGNACIÓN ACTIVOS</label>';

    // Se marcan opciones al realizar eventos sobre la tabla
    $(document).on('ready pjax:end', function(event) {
        $("input[name='selection_all']").attr('onclick', 'FTodos()');
        $("#selecciones ul div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#chk_"+id).prop('checked', true);
            $('#tabla_activos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#chk_'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });
    })

    $(document).ready(function() {
        $('.select-on-check-all').click(function () {
			/*
            if ($(this).prop('checked')) {
                $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
                    obj = $.parseJSON($(this).attr('data-model'));
                    if(!$('#Selec-'+obj['id_activo']).html()){
                        $('.list-group').append('<div id="Selec-'+obj['id_activo']+'" name="Selec-'+obj['id_activo']+'" class="col-md-4 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrar('+obj['id_activo']+', 1)"></span> '+obj['nombre']+'</li></div>');
                    }
                });
            }else {
                borrar(this, 2);
            }
			*/
        });

        // Busqueda en el arbol.
        var to = false;
        $('#w1_q').keyup(function () {
            if(to) { clearTimeout(to); }
            to = setTimeout(function () {
                var v = $('#w1_q').val();
                $('#arbol').jstree(true).search(v);
            }, 250);
        });
		
        $('#arbol').bind('select_node.jstree', function (e, data) {
            // console.log('select_node1', e);
            // console.log('select_node2', data);
            id_select_ant = id_select;
            id_select = data.selected;
            text_select = data.node.text;
            $('#labelTaxonomia').html('Selección árbol: '+text_select);
            asignaciones();
        });

        $('#guardar').click(function () {
			$('#loading').removeClass('hide');
			var $btn = $(this).button('loading');
			var data = [];			
			if(!$('#selecciones ul li').html() && array_guardados.length == 0){
				data['success'] = 0;
				data['msg'] = '<label>Haga selecciones para guardar</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(title_msj, data);return false;
			}

			if(!id_select){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione la taxonomía en el árbol</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(title_msj, data);return false;
			}

			setTimeout(function(){  realizarGuardado($btn);}, 1);
        });
    });

	function realizarGuardado($btn){
		array_activos = [];
		$("#selecciones ul div").each(function (index) {
			array_activos[array_activos.length] = this.id.replace('Selec-','');
		});

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Fasignacionactivo_bodega'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'arbol': id_select, 'activos': JSON.stringify(array_activos)},
			success: function (resp) {
			console.log('resp', resp['success']);
				if(resp['success'] == 2){
					lanzaRespuesta(title_msj, resp);
					$("#BtnCerrar").attr('onclick', 'location.reload()');
				}
				else{
					lanzaRespuesta(title_msj, resp);
				}
				$('#loading').addClass('hide');
				$btn.button('reset');				
			}
		});
	}

    function FTodos(){
        if($("input[name='selection_all']").prop('checked')) {
            $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
                obj = $.parseJSON($(this).attr('data-model'));
                if(!$('#Selec-'+obj['id_activo']).html()){
                    $('.list-group').append('<div id="Selec-'+obj['id_activo']+'" name="Selec-'+obj['id_activo']+'" class="col-md-4 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrar('+obj['id_activo']+', 1)"></span> <label>'+obj['nombre']+'</label></li></div>');
                }
            });
        }else {
            borrar(this, 2);
        }
    }

    function Fmarcar(obj) {
        data = $.parseJSON($(obj).attr('data-model'));
        if ($(obj).prop('checked')) {
            $('.list-group').append('<div id="Selec-'+data['id_activo']+'" name="Selec-'+data['id_activo']+'" class="col-md-4 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrar('+data['id_activo']+', 1)"></span> <label>'+data['nombre']+'</label></li></div>');
        }else {
            borrar(data['id_activo'], 1);
        }
    }

    function asignaciones(){
        // console.log(array_guardados);
        validar = 1;
        $("#selecciones ul div").each(function (index) {
            if(jQuery.inArray(this.id.replace('Selec-',''), array_guardados) == -1) {
                validar = 0;
            }
        });

        if(validar == 0){
            lanzaConfirmacion('<label>Quitar activo</label>','<label><b>Al cambiar de nodo en el árbol, las asignaciones sin guardar se perderan.</b><em>¿Desea realizar el cambio?</em></label>', "quitar_asignadas()");
            $("#BtnCerrar").attr('onclick', 'fcerrar()');
            $("#BtnCerrar").html('Cancelar');
        }else{
            consulta_asignaciones();
        }
    }

    function fcerrar(){
        $("#arbol").jstree().deselect_all(true);
        $('#arbol').jstree(true).select_node(id_select_ant);
        $('#myModal').modal('hide');
    }

    function quitar_asignadas(){
        borrar('selection_all', 2);
        consulta_asignaciones();
        $('#myModal').modal('hide');
    }

    array_guardados = [];
    function consulta_asignaciones(){
        array_guardados = [];
        $('#selecciones ul').html('');
        $('#loading').removeClass('hide');
        $('#tabla_activos input[type="checkbox"]').prop('checked', false);
        $('#tabla_activos-container table tbody tr').removeClass('danger');
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Fconsultasignacionesactivos_bodega'?>',
            type: 'post',
            async: false,
            dataType: "json",
            data: {'arbol': id_select},
            success: function (resp) {
                $.each(resp, function(index, value ) {
                    if(!$('#Selec-'+value['id_activo']).html()){ // Si no existe agregarlo a la lista
                        $('.list-group').append('<div id="Selec-'+value['id_activo']+'" name="Selec-'+value['id_activo']+'" class="col-md-4 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrar('+value['id_activo']+', 1)"></span> <label>'+value['nombre']+'</label></li></div>');

                        $('#tabla_activos-container table tbody tr').each(function() {
                            if($(this).attr('data-key') == $('#chk_'+value['id_activo']).val()){
                                $(this).addClass('danger');
                            }
                        });
                        $('#chk_'+value['id_activo']).prop('checked', true);
                    }
                    array_guardados[array_guardados.length] = String(value['id_activo']);
                });
                $('#loading').addClass('hide');
            }
        });
    }

    var id_borrar = '';
    function borrar(obj, valor){
        if(!$('#selecciones ul').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion(title_msj, '<label>Realmente desea eliminar éste activo</label>', 'eliminar(1)');
            $('#chk_'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar estos activos</label>', 'eliminar(2)');
            $(obj).prop('checked', true);
            $("#BtnCerrar").attr('onclick', 'marcarTodas()');
        }        
    }

    function eliminar(valor){
        if(valor == 1){
            $('#tabla_activos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#chk_'+id_borrar).val()){
                    $(this).removeClass('danger');
                }
            });

            $('#chk_'+id_borrar).prop('checked', false);
            $('#Selec-'+id_borrar).remove();

            id_borrar = '';
            $('#myModal').modal('hide');
        }
        if(valor == 2){
            $("#tabla_activos-container table tbody input:checkbox").each(function (index) {
                obj = $.parseJSON($(this).attr('data-model'));
                $('#chk_'+obj['id_activo']).prop('checked', false);
                $('#Selec-'+obj['id_activo']).remove();
            });

            $('#tabla_activos-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("input[name=selection_all]").prop('checked', false);
    }

    function marcarTodas(tabla){
        $("input[name='selection_all']").prop('checked', true);
        $("#selecciones ul div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#chk_"+id).prop('checked', true);
            $('#tabla_activos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#chk_'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });
    }
</script>