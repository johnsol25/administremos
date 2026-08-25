<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2;
use kartik\widgets\DatePicker;
use app\models\PruebaSearch;

/* @var $this yii\web\View */
/* @var $searchModel app\models\PruebaSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Lista pruebas-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;
Yii::$app->params['empleados']=$array_empleado;
Yii::$app->params['grupo_trabajo']=$array_grupo_trabajo;
Yii::$app->params['estado_prueba']=$array_estado_prueba;
Yii::$app->params['id_form']=$creacion_cargue['id'];
Yii::$app->params['permisos']=$permisos;

Yii::$app->params['tipo_prueba']=$array_modelo_prueba_filtro;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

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

	.asterisco_oblig {
		position: relative !important;
		float: right;
		right: -16px !important;
		top: -20px !important;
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
                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
					<div class="row col-xs-12">
						<p>
							<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['busquedaprueba','id_form'=>$creacion_cargue['id']], ['class' => 'btn btn-default']) ?>
							<?php
								if(isset(Yii::$app->params['permisos'][2])){
									if($creacion_cargue['id']==1){
										echo Html::button(' Realizar prueba',
											[
											'id' => 'id_realizar_prueba',
											'class'=>'btn btn btn-secondary',
											'onclick' => 'realizarprueba()',
											'data-toggle'=>'tooltip',
											'data-placement'=>'bottom',
											'data-html' => 'true',
											'title' => '<label>Realizar Prueba</label>',
											'method' => 'post',
										]);
									}
									if($creacion_cargue['id']==2){
										?>
											<?= Html::a('<span class="glyphicon glyphicon-open" aria-hidden="true"></span> Cargar prueba', ['cargaprueba','id_form'=>$creacion_cargue['id']], ['class' => 'btn btn-default']) ?>
										<?php
									}
								}
							?>
						</p>
					</div>
                    <div class="text-right col-md-12 col-xs-12">
						<?php
							if(isset(Yii::$app->params['permisos'][65])){
								echo Html::a('<span class="glyphicon glyphicon-stats"></span> Ver resultados',
								Url::toRoute([
									'humano/consolidadoresultadospruebas',
								]),
								[
									'data-toggle'=> 'tooltip',
									'data-placement'=> 'bottom',
									'data-html'=> 'true',
									'data-original-title'=>"<label>Ver resultados pruebas</label>",
									// 'data-model' => base64_encode(json_encode($model)),
									// 'data-url' => base64_encode($_SERVER['REQUEST_URI']),
									'class'=>' btn btn-info',
									'data' => [
										'method' => 'post',
										'params' => [
											'url' => base64_encode($_SERVER['REQUEST_URI']),
										],
									],
									'onclick' => "$('#loading').removeClass('hide')",
								]);
							}
						?>

                        <?=Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'title' => 'Exportar todo', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()', 'data' => 'clasificacion']) ?>
                    </div>
                    <div class="col-md-12 col-xs-12">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'columns' => [
                                [
                                    'attribute' => 'codigo',
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return $model['codigo'];
                                    }
                                ],
                                [
                                    'attribute'=>'id_evaluado',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:25%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar persona evaluada...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['empleados'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['empleados'][$model['id_evaluado']];
                                    }
                                ],
                                [
                                    'attribute'=>'id_evaluador',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:25%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar evaluador...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['empleados'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['empleados'][$model['id_evaluador']];
                                    }
                                ],
                                [
                                    'attribute'=>'grupo_trabajo',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:20%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar Empresa...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['grupo_trabajo'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['grupo_trabajo'][$model['grupo_trabajo']];
                                    }
                                ],
                                [
                                    'attribute'=>'tipo_prueba',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:25%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar tipo de prueba...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['tipo_prueba'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['tipo_prueba'][$model['tipo_prueba']];
                                    }
                                ],
                                [
                                    'attribute'=>'prueba',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
									'headerOptions' => ['style' => 'width:25%; white-space: normal;'],
								],
                                [
                                    'attribute' => 'fecha_realizacion',
                                    'label' => "Fecha realización prueba",
                                    'headerOptions' => ['style' => 'width:10%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'filterType'=>GridView::FILTER_DATE,
                                    'filterWidgetOptions' => [
                                        'type' => DatePicker::TYPE_INPUT,
                                        'language' => 'es',
                                        'pluginOptions'=>[
                                            'format' => 'yyyy-mm-dd',
                                            'autoWidget' => true,
                                            'autoclose' => true,
                                        ],
                                    ],
                                ],
                                [
                                    'attribute'=>'estado_prueba',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width:20%; white-space: normal;'],
                                    'filterType'=>GridView::FILTER_SELECT2,
                                    'filterWidgetOptions'=>[
                                        'options' => ['placeholder' => 'Buscar estado de la prueba...'],
                                        'pluginOptions' => [
                                            'allowClear' => true
                                        ],
                                    ],
                                    'filter'=> Yii::$app->params['estado_prueba'],
                                    'value' => function ($model) {
                                        return Yii::$app->params['estado_prueba'][$model['estado_prueba']];


                                    }
                                ], 
                                [
                                    'attribute' => 'calificacion',
                                    'headerOptions' => ['style' => 'width:13%; white-space: normal;'], 
                                    'vAlign'=>'middle',
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return $model['calificacion'];
                                    }
                                ],                            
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
                                        return Yii::$app->params['estado_registro'][$model['activate']];
                                    }
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    // 'header' => 'Acción',
                                    'headerOptions' => ['style' => 'color:#337ab7'],
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
                                    'template' => '{vista}',
                                    'buttons' => [
                                        'vista' => function ($url, $model, $key) {
                                            if(isset(Yii::$app->params['permisos'][1])){
                                                return 
                                                Html::a('<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>', 
                                                    ['verprueba'], 
                                                    [
                                                        'title' => 'Vista pruebas',
                                                        'data-method' => 'POST',
                                                        'data-params' => ['id' => $model['id_prueba'], 'id_form' => Yii::$app->params['id_form']],
                                                        'data-pjax' => '0',
                                                    ],
                                                    // ['target'=>'_blank'],
                                                    ['class' => 'btn btn-default']);
                                            }
                                        },
                                    ], 
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    // 'header' => 'Acción',
                                    'headerOptions' => ['style' => 'color:#337ab7'],
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
                                    'template' => '{descarga}',
                                    'buttons' => [
                                        'descarga' => function ($url, $model, $key) {
                                            if(isset(Yii::$app->params['permisos'][33])){
                                                return 
                                                Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span>', 
                                                    ['pdfprueba'], 
                                                    [
                                                        'title' => 'Descargar prueba',
                                                        'data-method' => 'POST',
                                                        'data-params' => ['id' => $model['id_prueba']],
                                                        'data-pjax' => '0',
                                                    ],
                                                    // ['target'=>'_blank'],
                                                    ['class' => 'btn btn-default']);
                                            }
                                        },
                                    ], 
                                ],
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    // 'header' => 'Acción',
                                    'headerOptions' => ['style' => 'color:#337ab7'],
                                    'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
                                    'template' => '{certificado}',
                                    'buttons' => [
                                        'certificado' => function ($url, $model, $key) {
                                            if(isset(Yii::$app->params['permisos'][33])){
                                                if($model['certificado']==1){
                                                    return 
                                                    Html::a('<span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>', 
                                                        ['pdfcertificado'], 
                                                        [
                                                            'title' => 'Descargar certificado',
                                                            'data-method' => 'POST',
                                                            'data-params' => ['id' => $model['id_prueba'],'id_form' => Yii::$app->params['id_form']],
                                                            'data-pjax' => '0',
                                                        ],
                                                        // ['target'=>'_blank'],
                                                        ['class' => 'btn btn-default']);
                                                }
                                            }
                                        },
                                    ], 
                                ]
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

ActiveForm::begin(['action' =>'index.php?r=humano%2Frealizaprueba', 'id' => '', 'method' => 'post']);
    Modal::begin([
        'header'=>'<h4><label>REALIZAR NUEVA PRUEBA</label></h4>',
        'footer'=>'<button type="submit" id="enviar" class="btn btn-primary">Continuar</button>',
        'id'=>'realizarprueba',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
        ]);
        ?>
			<input type = "hidden" id = "id_form" name = "id_form" value = "<?=$creacion_cargue['id']?>">
			<table style=" width: 97%">
				<tr>
					<th style="width:30%">
						<label>Modelo de prueba</label>
					</th>
					<td>
						<?php
							echo Select2::widget([
								//ID de la definicion prueba
								'id' => 'id_tipo_prueba',
								'name' => 'id_tipo_prueba',
								'data' => $array_modelo_prueba,
								'value' => (isset($data['id_definicion_prueba']))?$data['id_definicion_prueba']:'',
								'language' => 'es',
								'options' => [
									'multiple' => false, 
									'placeholder' => 'Seleccione Modelo...',
									'class' => 'requerido ',
									'data-id' => 'Tipo prueba',
								],
								'pluginOptions' => ['allowClear' => true,
									'theme' => "krajee",
								],
								'pluginEvents' => [
								   "select2:select" => "function(e) {
										cargarpersona();
									}",
									"select2:unselect" => "function(e) {

									}",
									"select2:opening" => "function(e){
										$('#realizarprueba').removeAttr('tabindex', '-1');
									}",
									"select2:close" => "function(e){
										$('#realizarprueba').attr('tabindex', '-1');
									}",
								]
							]);
						?>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					</td>
				</tr>
				<tr>
					<th style="width:30%">
						<label>Persona a evaluar</label>
					</th>
					<td>
						<?php
							echo Select2::widget([
								'id' => 'id_persona_evaluada',
								'name' => 'id_persona_evaluada',
								'language' => 'es',
								'options' => [
									'multiple' => false, 
									'placeholder' => 'Seleccione Persona a evaluar...',
									'class' => 'requerido ',
									'data-id' => 'Evaluado',
								],
								'pluginOptions' => [
									'allowClear' => true
								],
								'pluginEvents' => [
								   "select2:select" => "function(e) {
										
									}",
									"select2:unselect" => "function(e) {

									}",
									"select2:opening" => "function(e){
										$('#realizarprueba').removeAttr('tabindex', '-1');
									}",
									"select2:close" => "function(e){
										$('#realizarprueba').attr('tabindex', '-1');
									}",
								]
							]);
						?>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					</td>
				</tr>
			</table>
			<br/>
			<div id = "errorrealizarprueba" class="alert alert-danger text-left hide" role="alert"><label><b>Error!</b> Seleccione la información para realizar la prueba</label></div>
        <?php
    Modal::end();
ActiveForm::end();

Modal::begin([
	'header'=>'',
	'footer'=>'',
	'id'=>'formato',
	'size'=>'modal-lg',
	'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
]);
	echo "<div id='opcionesModalContent'></div>";
Modal::end();
?>
<script type="text/javascript">
$("#enviar").click(function() {
	var $btn = $(this).button('loading');
	$('#loading').removeClass('hide');
	var data = [];

	//validar que se haya diligenciado todos los datos obligatorios segun el modelo
	var datos_completos = 'S';
	if(!$('#id_tipo_prueba').val() || !$('#id_persona_evaluada').val()){
		datos_completos = 'N';
	}

	$('#errorrealizarprueba').addClass('hide');
	if(datos_completos == 'N'){
		$('#errorrealizarprueba').removeClass('hide');
		event.preventDefault();
		$btn.button('reset');
		$('#loading').addClass('hide');
		return false;
	}

	$btn.button('reset');
});
    
function realizarprueba(){
    $("#realizarprueba").modal('show');
}

function cargarpersona(){
    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcargosxprueba'?>',
        type: 'post',
        dataType: "json",
        async: false,
        data: {
			'id_definicion_prueba':$("#id_tipo_prueba").val(),
			'permiso':'<?=$permisos[38]?>'
		},
        success: function (resp) {
            if(resp.success == 1){
                var cadena = '';
                var data_empleados = [];
                var nueva=[];
                $("#id_persona_evaluada").empty();

                $.each(resp.msg, function( id_opcion, nom_opcion ){
                    data_empleados[id_opcion] = nom_opcion;
                    $("#id_persona_evaluada").append(new Option(nom_opcion, id_opcion));
                });

                $("#id_persona_evaluada").val('').trigger('change');

            }else{
            }
        }
    });
}

function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="prueba" />' +
      '<input type="text" name="datos" value="'+ '<?=base64_encode(json_encode($datos, JSON_FORCE_OBJECT))?>' +'" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>

