<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CiudadSearch */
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


Yii::$app->params['departamento'] = $array_departamento;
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

	.asterisco_oblig{
		top: 10px !important;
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
        'header'=>'<h4 class="modal-title"><label>Importar Información</label></h4>',
        'footer'=>'
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
			<button id="importarCiudad" name="importarCiudad" onclick ="importarDatos()" class="btn btn-primary">Importar</button>
		',
        'id'=>'ModalImportacion',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
    ?>
		<div class="modal-body">
			<div class = "row">
				<div class = "col-md-3 col-xs-12">
					<label>Código Ciudad</label>
				</div>
				<div class = "col-md-9 col-xs-12">
					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					<input type="text" id="codigo_ciudad" class="form-control ImportarRequerido">
				</div>
			</div>
			<div class = "row text-right">
				<label><h5><span class="label label-warning">Para importar todos las ciudades digite %</span></h5></label>
			</div>
			<div class = "row"><div id = "error" class="alert alert-danger hide" role="alert"></div></div>
		</div>
    <?php
    Modal::end();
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Ciudad', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <div class="text-right col-md-12">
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
						&nbsp;
						<button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
                    </div>
                    <div class="col-md-12 col-xs-12">
                        <?php
                            Yii::$app->params['capital'] = ['0'=>'NO', '1' => 'SI'];
                            echo GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'columns' => [
                                // 'id_ciudad',
                                [
                                    'label'  => 'CÓDIGO DEPARTAMENTO',
                                    'headerOptions' => ['style' => 'width:10%;color:##337ab7 !important;font-size:10px'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return empty($model->departamento->codigo) ?  ' - ': ucwords(strtolower(trim($model->departamento->codigo)));
                                    }
                                ],
                                [
                                    'attribute'  => 'codigo',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
										$codigo_ciudad  = substr($model->codigo, strlen($model->departamento->codigo), strlen($model->codigo));
										return empty($codigo_ciudad) ?  ' - ': ucwords(strtolower(trim($codigo_ciudad)));
                                    }
                                ],
                                [
                                    'attribute'  => 'indicativo',
                                    'headerOptions' => ['style' => 'width:10%;'],
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return empty($model->indicativo) ?  ' - ': ucwords(strtolower(trim($model->indicativo)));
                                    }
                                ],
                                'nombre',
                                [
                                    'attribute'=>'capital',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['capital'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['capital'][$model->capital];
                                    }
                                ],
                                //'usuario_id',
                                //'fecha_creacion',
                                [
                                    'attribute'=>'id_departamento',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:15%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar departamento...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['departamento'],
                                    'value' => function ($model) {
                                        $array = Yii::$app->params['departamento'];
                                        return $array[$model->id_departamento];
                                    }
                                ],
                                [
                                    'attribute'=>'activate',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:15%; white-space: normal;'],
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
function abrirImportacion(){
	$('#ModalImportacion').modal('show');
	$('#panelorigen').css('min-height', '200px');
	$('#paneldestino').css('min-height', '200px');
}

function importarDatos(){
	var $btn = $('#importarCiudad').button('loading');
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
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=ciudad%2Fimportarinfo'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {'codigo_ciudad': $("#codigo_ciudad").val()},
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
							lanzaRespuesta('<label>Importar Cargo</label>', resp);
						}
					}
				}
			});
		}, 20);
	}
}

function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="ciudad" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>
