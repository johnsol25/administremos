<?php

use yii\helpers\Html;
// use yii\grid\GridView;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use yii\helpers\Url;
use yii\widgets\Pjax;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $searchModel app\models\EmpleadoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista index-empleado-comportamiento");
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

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	.asterisco_oblig{
		top: 10px !important;
	}
</style>
<!-- <script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script> -->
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
							if(!isset(Yii::$app->params['consumo_ws_siesa']) && empty(Yii::$app->params['consumo_ws_siesa'])){
								if(isset($permisos[2])){
									echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Empleado', ['create'], ['class' => 'btn btn-default']);
								}
							}else{
								echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Empleado', null, [
									'class' => 'btn btn-default',
									// 'disabled' => 'disabled',
									'class' => 'btn btn-default',
									'title' => '<label>No se puede crear un empleado. Ésto se realiza desde el sistema integrado</label>', 
									'data-placement' => 'right',
									'data-toggle' => 'tooltip',
									'data-html' => 'true',
								]);
							}
                        ?>
                    </p>
          
					<div class="text-right col-md-12 col-xs-12">
						<div class="col-md-8 col-xs-12"></div>
						<div class="text-right col-md-4 col-xs-12">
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
					</div>

					<div class="col-md-12 col-xs-12">
						<?php \yii\widgets\Pjax::begin();?>
						<?= GridView::widget([
							'dataProvider' => $dataProvider,
							'filterModel' => $searchModel,
							'options' => ['id' => 'lista_empleado','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
							'columns' => [
								// ['class' => 'yii\grid\SerialColumn'],
								// 'id_empleado',
								'codigo',
								'nro_identificacion',
								// 'tipo_identificacion',
								// 'foto',
								'nombre',
								'apellido',
								//'telefono',
								//'direccion',
								//'fecha_nacimiento',
								//'correo_electronico',
								//'acciones_seguridad_vial:ntext',
								//'fecha_ingreso',
								//'fecha_retiro',
								//'usuario_id',
								//'fecha_creacion',
								[
									'attribute'=>'activate',
									'vAlign'=>'middle', 
									'hAlign' => 'center',
									'headerOptions' => ['style' => 'white-space: normal;'],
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
								//'id_genero',
								//'id_categoria_licencia',
								//'id_grupo_trabajo',
								//'id_tipo_contrato',
								[
									'attribute'=>'cargo',
									'vAlign'=>'middle', 
									// 'hAlign' => 'center',
									'headerOptions' => ['style' => 'white-space: normal;'],
									'contentOptions'=> ['style'=>'width: 150px;'],
									'value' => function ($model) {
										return $model->empleadoCargos[0]->cargo->nombre;
									}
								],
								[
									'attribute'=>'area',
									'vAlign'=>'middle', 
									// 'hAlign' => 'center',
									'headerOptions' => ['style' => 'white-space: normal;'],
									'contentOptions'=> ['style'=>'width: 150px;'],
									'value' => function ($model) {
										// echo "<pre>";print_r($model->empleadoCargos[0]->cargo->nombre);
										return $model->empleadoCargos[0]->cargo->area->nombre;
									}
								],
								[
									'class' => 'yii\grid\ActionColumn',
									'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
									'template' => $botones_accion,
								],
							],
						]); ?>
						<?php \yii\widgets\Pjax::end();?>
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

    Modal::begin([
        'header'=>'<h4 class="modal-title"><label>Importar Información</label></h4>',
        'footer'=>'
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
			<button id="importarEmpleado" name="importarEmpleado" onclick ="importarDatos()" class="btn btn-primary">Importar</button>
		',
        'id'=>'ModalImportacion',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
    ?>
		<div class="modal-body">
			<div class = "row">
				<div class = "col-md-3 col-xs-12">
					<label>Nro identificación</label>
				</div>
				<div class = "col-md-9 col-xs-12">
					<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					<input type="text" id="identificacion" class="form-control ImportarRequerido">
				</div>
			</div>
			<div class = "row text-right">
				<label><h5><span class="label label-warning">Para importar todos los empleados digite %</span></h5></label>
			</div>
			<div class = "row"><div id = "error" class="alert alert-danger hide" role="alert"></div></div>
		</div>
    <?php
    Modal::end();
?>
<script type="text/javascript">  
function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="empleados" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}

function abrirImportacion(){
	$('#ModalImportacion').modal('show');
	$('#panelorigen').css('min-height', '200px');
	$('#paneldestino').css('min-height', '200px');
	
}

function importarDatos(){
	var $btn = $('#importarEmpleado').button('loading');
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
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=empleado%2Fimportarinfo'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {'identificacion': $("#identificacion").val()},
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
							lanzaRespuesta('<label>Importar Empleado</label>', resp);
						}
					}
				}
			});
		}, 20);
	}
}
</script>
