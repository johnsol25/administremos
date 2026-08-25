<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CargoSearch */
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

$botones_accion.='{inventario}';
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    table tbody tr table tbody th, table tbody td, table thead a{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>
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
        'header'=>'<h4>CANTIDADES INVENTARIO</h4>',
        'footer'=>'',
        'id'=>'ModalInventario',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
		echo "<div id='updateModalContent'></div>";
	Modal::end();

	$integracion = (isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])) || (isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa']));
?>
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Herramienta', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <div class="text-right col-md-12"><button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
                    </div>
                    <div class="col-md-12 col-xs-12">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
							'options' => ['id' => 'lista_herramientas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
                            'columns' => [
                                // 'id_cargo',
                                [
                                    'attribute'  => 'codigo',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return empty($model->codigo) ?  ' - ': ucwords(strtolower(trim($model->codigo)));
                                    }
                                ],
                                [
                                    'attribute'  => 'id_parte',
									'label' => 'Ref. Inteligente Parte',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return ucwords(strtolower(trim($model->parte->referencia_inteligente)));
                                    }
                                ],
                                'nombre',
                                // 'usuario_id',
                                // 'fecha_creacion',
                                [
                                    'attribute'=>'activate',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['estado_registro'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['estado_registro'][$model->activate];
                                    }
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
                                    'template' => $botones_accion,
                                    'buttons' => [
                                        'view' => function ($url, $model) {
                                            $url = explode('&id=',$url);
                                            $url = $url[0].'&id='.$model->id_herramienta;
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', $url, 
											[
												'data-toggle' => 'tooltip',
												'data-placement' => 'left',
												'data-html' => 'true',
												'title' => '<label>Ver herramienta</label>', 
												'style' => 'border:0; background:transparent',
											]);
                                        },
                                        'update' => function ($url, $model) {
                                            $url = explode('&id=',$url);
                                            $url = $url[0].'&id='.$model->id_herramienta;
                                            return Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, 
											[
												'data-toggle' => 'tooltip',
												'data-placement' => 'left',
												'data-html' => 'true',
												'title' => '<label>Editar herramienta</label>', 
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
<script type="text/javascript">
	var sistema_integrado = <?php echo json_encode(Yii::$app->params['sistema_integrado'], JSON_FORCE_OBJECT)?>;
	$(document).ready(function(){
	  $('[data-toggle="tooltip"]').tooltip();
	});	

    function verInventario(id_parte){
		$('#loading').removeClass('hide');
		setTimeout(function(){ CargarInventario(id_parte) }, 30);
	}
	
	function CargarInventario(id_parte){
		$('#ModalInventario').modal('show');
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
				if(data.success == 0){
					cadena = data.msg;
				}else{
					var fuente = null;
					cadena = '<table width = "100%" class="table table-bordered">';
					cadena+='<thead><tr><th width = "80%"><label>Parte</label></th><th width = "20%"><label>Unidad Medida</label></th><th width = "20%"><label>Ubicación</label></th><th width = "20%" class = "text-center"><label>Existencia</label></th><th width = "20%" class = "text-center"><label>Disponibilidad</label></th></tr></thead>';
					cadena+='<tbody>';
					$.each(data, function( index, value ) {
						cadena+='<tr><td>'+value.nombre+'</td><td>'+value.unidad_medida+'</td><td class = "text-center">'+value.ubicacion+'</td><td class = "text-center">'+value.cantidad_existente+'</td><td class = "text-center">'+value.cantidad_inventario+'</td></tr>';
						fuente = value.fuente_datos
					});
					cadena+='</tbody>';
					cadena+= '</table>';

					if('<?=$integracion?$integracion:'0';?>' == '1'){
						if(fuente == 0){
							nombre_sistema = 'Advertencia. Información consultada de <em>Sistema administremos</em>';
							clase = 'label label-warning';
						}else{
							nombre_sistema = 'Información consultada de <em>'+sistema_integrado[fuente]+'</em>';
							clase = 'label label-info';
						}

						cadena+= '<h5><span class="'+clase+'"><label>'+nombre_sistema+'</label></span></h5>';
					}
				}

				$('#ModalInventario #updateModalContent').html(cadena);
				$('#loading').addClass('hide');
			}
		});
	}

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="herramienta" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>
