<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
// use yii\grid\GridView;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use yii\helpers\Url;
use kartik\sortable\Sortable;
use yii\bootstrap\Modal;
use kartik\widgets\FileInput;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ParteSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-activo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($permisos);die;
$botones_accion = '{view} ';
if(isset($permisos[3]))
    $botones_accion.='{update} ';

if(isset($permisos[4]))
    $botones_accion.='{delete}';


// if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){ 
    $botones_accion.='{inventario}';
// }
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	button#destino, button#origen{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.2em) !important;
		width: 90%;
	}

	.asterisco_oblig{
		top: 10px !important;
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
                <div class="panel-body" style="overflow-x:auto;">
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

                    <p>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Parte', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>

                    <div class="text-right col-md-12 col-xs-12">
                        <table align="right" class="text-right">
							<tr>
								<td>
									<?=Html::button('<i class="glyphicon glyphicon-dashboard"></i> cargue masivo', [
										'id' => 'masiva', 
										'type' => 'button', 
										'title' => '<label>Cargar partes desde archivo excel</label>', 
										'class' => 'text-primary btn btn-info',
										'onclick' => "$('#form_masivo').modal('show')",
										'data-placement' => 'bottom',
										'data-toggle' => 'tooltip',
										'data-html' => 'true',
									]);
									?>
								</td>
								<td>&nbsp;</td>
								<td>
									<button type="button" onclick="MostrarArbol()" class="btn btn-default btn-sm dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Busqueda Por Árbol Taxonomico</label>" style="float: right"><i class="glyphicon glyphicon-search"></i>&nbsp;Busqueda Por Taxonomía</button>
								</td>
								<td>&nbsp;</td>
								<td>
									<button type="button" onclick="ExportaData()" class="btn btn-default btn-sm dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Exportar Todo</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
								</td>
							</tr>
						</table>
                    </div>

                    <div class="col-md-12">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
							'options' => ['id' => 'lista_tareas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                            'columns' => [
                                [
                                    'attribute' => 'id_parte',
									'headerOptions' => ['style' => 'white-space: normal; width: 80px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['id_parte'])?$model['id_parte']:'';
                                    }
                                ],
                                // 'codigo',
                                [
                                    'attribute' => 'nombre',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 210px; !important;'],
									'filterInputOptions' => [
										'class'       => 'form-control',
										'placeholder' => 'param1%param2%...'
									 ],
                                    'value' => function ($model) {
                                        return ($model['nombre'])?$model['nombre']:'';
                                    }
                                ],
                                [
                                    'attribute' => 'nombre_fabricante',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 210px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['nombre_fabricante'])?$model['nombre_fabricante']:'';
                                    }
                                ],
                                // 'nombre_empresa',
                                [
                                    'attribute' => 'referencia_inteligente',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 120px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['referencia_inteligente'])?$model['referencia_inteligente']:'';
                                    }
                                ],
                                [
                                    'attribute' => 'referencia_principal',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 180px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['referencia_principal'])?$model['referencia_principal']:'';
                                    }
                                ],
                                //'unidad_medida_compra_id',
                                //'cantidad_medida_compra',
                                //'unidad_medida_adicional_id',
                                //'cantidad_medida_adicional',
                                // 'grupo_inventario_id',
                                //'codigo_barra_id',
                                //'documento_id',
                                [
                                    'attribute'=>'activate',
                                    // 'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'white-space: normal; width: 50px; !important;'],
									'contentOptions'=>[ 'style'=>'width: 50px; !important;'], 
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['estado_parte'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['estado_parte'][$model['activate']];
                                    }
                                ],
                                [
                                    'attribute' => 'titulo',
									'label' => 'nombre archivo explosión',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'],
                                    'value' => function ($model) {
                                        return ($model['titulo'])?$model['titulo']:'';
                                    }
                                ],
                                [
                                    'attribute' => 'nroparte',
									'label' => 'número parte',
									'hAlign' => 'center',
									'headerOptions' => ['class' => 'text-center', 'style' => 'white-space: normal; width: 160px; !important;'], 
                                    'value' => function ($model) {
                                        return ($model['nroparte'])?$model['nroparte']:'';
                                    }
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                    'template' => $botones_accion,
                                    'buttons' => [
                                        'view' => function ($url, $model) {
                                            $url = explode('&id=',$url);
                                            $url = $url[0].'&id='.$model['id_parte'];
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', $url, 
											[
												'data-toggle' => 'tooltip',
												'data-placement' => 'left',
												'data-html' => 'true',
												'title' => '<label>Ver parte</label>', 
												'style' => 'border:0; background:transparent',
											]);
                                        },
                                        'update' => function ($url, $model) {
                                            $url = explode('&id=',$url);
                                            $url = $url[0].'&id='.$model['id_parte'];
                                            return Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, 
											[
												'data-toggle' => 'tooltip',
												'data-placement' => 'left',
												'data-html' => 'true',
												'title' => '<label>Editar parte</label>', 
												'style' => 'border:0; background:transparent',
                                            ]);
                                        },
                                        'inventario' => function ($url, $model) {
                                            return Html::a('<span class="glyphicon glyphicon-book"></span>', 'javascript:verInventario("'.$model['id_parte'].'")', 
											[
												'data-toggle' => 'tooltip',
												'data-placement' => 'left',
												'data-html' => 'true',
												'title' => '<label>Ver inventario</label>', 
												'style' => 'border:0; background:transparent',
                                            ]);
                                        },
                                        // 'delete' => function ($url, $model) {
                                        //     return Html::a('<span class="glyphicon glyphicon-trash"></span>', $url, [
                                        //                 'title' => Yii::t('app', 'lead-delete'),
                                        //     ]);
                                        // }
                                    ],
                                ],
                            ],
                        ]); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
	Modal::begin([
		'id' => 'menuModulos',
		'header' => '',
		'footer' => '',
		'size'=>'modal-sm',
	]);
		echo $objetos->MenuModulosNew($array_modulos);
	Modal::end();

    Modal::begin([
        'header'=>'<h4>CREAR ARCHIVO EXCEL</h4>',
        'footer'=>'<button id="guardarEstado" name="guardarEstado" onclick ="descargaExcel()" class="btn btn-primary">Exportar información</button>',
        'id'=>'filtroPersonalizado',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
        $items = [];
        foreach (Yii::$app->params['array_campos_parte'] as $key => $value) {
           $items[] = ['content'=>$key];
        }
    ?>
    <table width="100%" style="font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>">
        <tr>
			<th><h5><label>Digite ID Parte Administremos</label></h5> <input type="text" id="id_parte_buscada" class="form-control" ><br></th>
		</tr>

		<tr><th colspan="3"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></th></tr>

		<tr>
			<td style="vertical-align: top; width: 48%">
				<h5><label>Campos a consultar</label></h5>
               <?= Html::textInput('campo_buscado_consultar', null, [
					'id'=> 'campo_buscado_consultar', 
					'class' => 'form-control', 
					'placeholder' => 'Digite campo a buscar',
					'style' => "font-size: calc(".Yii::$app->params['tamanio_letra_tabla']." + 0.2em) !important;",
				]) ?>

				<div class="row" style="padding-bottom: 5px;padding-top: 5px;"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></div>

				<div class="panelesExportacion">
					<?php
					   echo Sortable::widget([
							'id' => 'panelorigen',
							'connected'=>true,
							'itemOptions'=>['class'=>'panel'],
							'items'=> $items,
						]);
					?>
				</div>
			</td>

			<td width="4%" style="text-align: center; vertical-align: middle;">
				<div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%;">
					<button id = "destino" class="btn btn-info btn-sm" data-toggle = "tooltip" data-placement = "top" data-html = "true" data-original-title = '<label>Mover todos los campos a <em>"campos consultados"</em></label>'><?=">>"?></button>&nbsp;&nbsp;
					<button id = "origen" class="btn btn-info btn-sm" data-toggle = "tooltip" data-placement = "top" data-html = "true" data-original-title = '<label>Mover todos los campos a <em>"campos a consultar"</em></label>'><?="<<"?></button>&nbsp;&nbsp;
				</div>
			</td>

			<td style="vertical-align: top; width: 48%">
				<h5><label>Campos consultados</label></h5>
				<div class="row" style="padding-bottom: 5px;padding-top: 5px;"><hr style="border: 1px solid #eee; margin-top: 31px; margin-bottom: 3px; padding: 0px;"></div>
				<div class="panelesExportacion">
					<?php
						echo Sortable::widget([
							'id' => 'paneldestino',
							'connected'=>true,
							'itemOptions'=>['class'=>'alert alert-warning panel'],
							'items'=>[
								// ['content'=>'To Item 1'],
							],
							'pluginEvents' => [
							'sortupdate' => 'function(e, ui) {}',
							]
						]);
					?>
				</div>
			</td>
		</tr>
        <tr><td colspan="3"><br>
            <div id = "errortareas" class="alert alert-danger hide" role="alert"><b>Error!</b> Seleccione campo(s) a exportar</div>
            <div id = "erroridparte" class="alert alert-danger hide" role="alert"><b>Error!</b> El id de parte debe ser un número</div>
        </td></tr>
    </table>
    <?php
    Modal::end();

    Modal::begin([
        'header'=>'<h4>ÁRBOL TAXONOMICO</h4>',
        'footer'=>'<button id="guardarEstado" name="guardarEstado" onclick ="Busqueda()" class="btn btn-primary">REALIZAR BUSQUEDA</button>',
        'id'=>'ArbolTaxonomico',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div align="left">
            <table>
                <th><label><h5>DIGITE NOMBRE A BUSCAR</h5></label></th>
                <td>&nbsp;&nbsp;&nbsp;</td>
                <td>
                    <input type="text" id="arbol_busqueda_q" value="" class="input form-control" style="width: 250px">
                </td>
            </table>
        </div><br>
        <?php
        echo \yiidreamteam\jstree\JsTree::widget([
            'containerOptions' => [
                'class' => 'data-tree',
				'id' => 'arbol_busqueda',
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
                    ],
                    "check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
                    // "check_callback" => function ($operation, $node, $parent, $position, $more) {
                    //     
                    // },
                ],
                 "state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
                "plugins" => ["state", "search"],
            ]
        ]);
    Modal::end();

    Modal::begin([
        'header'=>'<h4>CANTIDADES INVENTARIO</h4>',
        'footer'=>'',
        'id'=>'ModalInventario',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
		echo "<div id='updateModalContent'></div>";
	Modal::end();


	$form = ActiveForm::begin([
		'options'=>['enctype'=>'multipart/form-data'] // important
	]);
		Modal::begin([
			'header'=>'<h4>CARGUE MASIVO</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Cargar partes</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_partes.xlsx">
						<span class="glyphicon glyphicon-floppy-save"></span> Plantilla excel
					</a>
				</p>
				<p>
					<label>cargar archivo</label>  <span class="glyphicon glyphicon-asterisk text-danger"></span>
					<center>
					<?php
						echo FileInput::widget([
							'name' => 'file',
							'id' => 'file',
							'options'=>[
								'enctype' => 'multipart/form-data',
								'multiple'=>false,
								'accept' => 'doc/*', 'file/*',
								'enableLabel' => TRUE,
							],
							'language' => 'es',
							'pluginOptions' => [
								'maxFileSize'=> Yii::$app->params['maxFileSize'],
								'previewClass' => "bg-warning",
								'showPreview' => false,
								'showCaption' => true,
								'showRemove' => false,
								'showUpload' => false,
								'browseClass' => 'btn btn-primary btn-block',
								'browseLabel' =>  'Examinar',
								'initialPreviewAsData'=> true,		
								'allowedFileExtensions' => ['xlsx','xls'],
							]
						]);
					?>
					</center>
					<label class="nota">Solo se permite archivos EXCEL y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
				</p>

				<p>
					<label class="nota alert-warning" style="padding: 5px;">
						<small>En la plantilla descargada, las hojas "partes" y "marcas" deben tener información. Además las columnas con titulo en color rojo son obligatorias</small>
					</label>

					<?php if(Yii::$app->params['consumo_ws_siesa']['Usuario']){?>
						<label class="nota alert-warning" style="padding: 5px;">
							<small>Las partes creadas por el cargue masivo se verán reflejadas en el sistema integrado al siguiente día de la creación</small>
						</label>
					<?php }?>
				</p>

				<p>
					<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
				</p>
			<?php
		Modal::end();
	ActiveForm::end();
?>
<script type="text/javascript">
    var items = <?php echo json_encode($items, JSON_FORCE_OBJECT)?>;
    var id_parte = '';
	$(document).ready(function() {
		$('#campo_buscado_consultar').on('input', function() {
			var filtro = quitarTildes($(this).val().toLowerCase());

			$('#panelorigen li').each(function() {
				var texto = quitarTildes($(this).text().toLowerCase());
				if (texto.indexOf(filtro) > -1) {
					$(this).show();
				} else {
					$(this).hide();
				}
			});
		});
	});

	function quitarTildes(texto) {
		return texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
	}

	$(document).ready(function(){
	  $('[data-toggle="tooltip"]').tooltip();
	});	

    function ExportaData(){
        $('#filtroPersonalizado').modal('show');
        $('#panelorigen').css('min-height', '200px');
        $('#paneldestino').css('min-height', '200px');        
    }

    function descargaExcel(){
        lista_campos = '';
        $("#paneldestino li").each(function() {
            lista_campos+=$(this).text()+'||';  
        });

        $('#errortareas').addClass('hide');
        $('#erroridparte').addClass('hide');
        if(lista_campos == ''){
            $('#errortareas').removeClass('hide');
            return false;
        }

        if (!/^([0-9])*$/.test($('#id_parte_buscada').val())){
            $('#erroridparte').removeClass('hide');
            return false;
        }

        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="partes" />' +
          '<input type="text" name="id_parte_busc" value = "'+$('#id_parte_buscada').val()+'" />' +
          '<input type="text" name="campos" value="'+lista_campos+'" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

    function MostrarArbol(){
        $('#ArbolTaxonomico').modal('show');
        $('#ArbolTaxonomico .modal-body').css('overflow-y', 'auto'); 
        $('#ArbolTaxonomico .modal-body').css('max-height', $(window).height() * 0.7);
        $('#ArbolTaxonomico .modal-body').css('min-height', $(window).height() * 0.7);
    }

    $(function() {
        // Busqueda en el arbol.
        var to = false;
        $('#arbol_busqueda_q').keyup(function () {
            if(to) { clearTimeout(to); }
            to = setTimeout(function () {
                var v = $('#arbol_busqueda_q').val();
                $('#arbol_busqueda').jstree(true).search(v);
            }, 250);
        });

        $('#arbol_busqueda').bind('select_node.jstree', function (e, data) {
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Fbusqueda_parte'?>',
                type: 'post',
                dataType: "json",
                async: false,
                data: {
                    'id_estructura_arbol' : data.node.id,
                },
                success: function (data) {
                    id_parte = data;
                }
            });
        });

        $("#destino").click(function() {
            $('#panelorigen li').each(function(){
                var $this = $(this);
                $this.appendTo('#paneldestino');
            });
        });

        $("#origen").click(function() {
            $('#paneldestino li').each(function(){
                var $this = $(this);
                $this.appendTo('#panelorigen');
            });
        });
    });
/*
    function moverItem(){
        $('#panelorigen li').each(function()
        {
            var $this = $(this);

            $this.appendTo('#paneldestino');
            
            $('#paneldestino').sortable('option', 'receive')(null, { item: $this });
        });        
    }
*/

    function verInventario(id_parte){
		$('#loading').removeClass('hide');
		setTimeout(function(){ CargarInventario(id_parte) }, 30);
	}
	
	function CargarInventario(id_parte){
		$('#ModalInventario').modal('show');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Finventario'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {
				'id_parte' : id_parte
			},
			success: function (data) {
				// console.log(data);
				if(data.success == 0){
					cadena = data.msg;
				}else{
					cadena = '<table width = "100%" class="table table-bordered">';
					cadena+='<thead><tr><th width = "80%"><label>Parte</label></th><th width = "20%"><label>Unidad Medida</label></th><th width = "20%"><label>Ubicación</label></th><th width = "20%" class = "text-center"><label>Existencia</label></th><th width = "20%" class = "text-center"><label>Disponibilidad</label></th></tr></thead>';
					cadena+='<tbody>';
					$.each(data, function( index, value ) {
						cadena+='<tr><td>'+value.nombre+'</td><td>'+value.unidad_medida+'</td><td class = "text-center">'+value.ubicacion+'</td><td class = "text-center">'+value.cantidad_existente+'</td><td class = "text-center">'+value.cantidad_inventario+'</td></tr>';
					});
					cadena+='</tbody>';
					cadena+= '</table>';
				}

				$('#ModalInventario #updateModalContent').html(cadena);
				$('#loading').addClass('hide');
			}
		});
	}

    function Busqueda(){
		$('#ArbolTaxonomico').modal('hide');
		$("input[name*='ParteSearch[id_parte]']").val( id_parte );
		$("#lista_tareas").yiiGridView("applyFilter");            
    }

    function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#loading').removeClass('hide');
		$('#errormasivo').addClass('hide');

		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información de las partes.</label>');
            $('#errormasivo').removeClass('hide');
			$btn.button('reset');
			$('#loading').addClass('hide');
			event.preventDefault();
		}
	}
</script>