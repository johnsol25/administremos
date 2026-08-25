<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CalidadRepuestoSearch */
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
	
	$form = ActiveForm::begin([
		'options'=>['enctype'=>'multipart/form-data'] // important
	]);
		Modal::begin([
			'header'=>'<h4>CARGUE MASIVO</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Cargar Inspecciones</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_inspeccion_activos.xlsx">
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
						<small>En la plantilla descargada, la hoja "Inspecciones" debe tener información. Además las columnas con titulo en color rojo son obligatorias</small>
					</label>
				</p>
				<p>
					<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
				</p>
			<?php
		Modal::end();
	ActiveForm::end();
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

                    <div class="col-md-12 text-left">
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Inspección', ['createinspeccion'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </div>
					
					<div class="row">
						<div class="col-md-12">
							<div class="text-right col-md-8"></div>
							<div class="text-right col-md-4">
								<?=Html::button('<i class="glyphicon glyphicon-dashboard"></i> cargue masivo', [
									'id' => 'masiva', 
									'type' => 'button', 
									'title' => '<label>Cargar inspecciones desde archivo excel</label>', 
									'class' => 'btn btn-xs btn-info',
									'onclick' => "$('#form_masivo').modal('show')",
									'data-placement' => 'bottom',
									'data-toggle' => 'tooltip',
									'data-html' => 'true',
								]);
								?>
								&nbsp;
								<button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
							</div>
						</div>
					</div>

                    <div class="col-md-12">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
							'options' => ['id'=> 'tabla_reportes', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                            'columns' => [
	                            [
                                    'attribute'  => 'id_inspeccion_activo',
                                    'headerOptions' => ['style' => 'width:10px !important;'],
									'contentOptions'=>[ 'style'=>'width: 1% !important;'], 
                                    'hAlign' => 'center',									
								],
                                // 'id_inspeccion_activo',
	                            [
                                    'attribute'  => 'nro_inspeccion',
                                    'headerOptions' => ['style' => 'width:1% !important;'],
									'contentOptions'=>[ 'style'=>'width: 1% !important;'], 
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return number_format($model->nro_inspeccion,0,'.',',');
                                    }
                                ],
	                            [
                                    'attribute'  => 'fecha_inspeccion',
                                    'headerOptions' => ['style' => 'width:1%;'],
									'contentOptions'=>[ 'style'=>'width: 1%;'], 
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return $model->fecha_inspeccion;
                                    }
                                ],
	                            [
                                    'attribute'  => 'id_activo_padre',
                                    'headerOptions' => ['style' => 'width:1%;'],
									'contentOptions'=>[ 'style'=>'width: 1%;'], 
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return $model->activoPadre->nombre;
                                    }
                                ],
	                            [
                                    'attribute'  => 'id_activo',
                                    'headerOptions' => ['style' => 'width:1%;'],
									'contentOptions'=>[ 'style'=>'width: 1%;'], 
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return $model->activo->nombre;
                                    }
                                ],
	                            // [
                                    // 'attribute'  => 'valor_externo',
                                    // 'headerOptions' => ['style' => 'width:10%;'],
                                    // 'hAlign' => 'center',
                                    // 'value' => function ($model) {
                                        // return number_format($model->valor_externo,2,'.',',');
                                    // }
                                // ],
	                            // [
                                    // 'attribute'  => 'valor_central',
                                    // 'headerOptions' => ['style' => 'width:10%;'],
                                    // 'hAlign' => 'center',
                                    // 'value' => function ($model) {
                                        // return number_format($model->valor_central,2,'.',',');
                                    // }
                                // ],
	                            // [
                                    // 'attribute'  => 'valor_interno',
                                    // 'headerOptions' => ['style' => 'width:10%;'],
                                    // 'hAlign' => 'center',
                                    // 'value' => function ($model) {
                                        // return number_format($model->valor_interno,2,'.',',');
                                    // }
                                // ],
	                            // [
                                    // 'attribute'  => 'valor_encontrado',
                                    // 'headerOptions' => ['style' => 'width:10%;'],
                                    // 'hAlign' => 'center',
                                    // 'value' => function ($model) {
                                        // return number_format($model->valor_encontrado,2,'.',',');
                                    // }
                                // ],
	                            [
                                    'attribute'  => 'id_variable_control',
                                    'headerOptions' => ['style' => 'width:1%;'],
									'contentOptions'=>[ 'style'=>'width: 1%;'], 
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return $model->variableControl->nombre;
                                    }
                                ],
	                            [
                                    'attribute'  => 'valor_variable_control_actual',
                                    'headerOptions' => ['style' => 'width: 1%;'],
									'contentOptions'=>[ 'style'=>'width: 1%;'], 
                                    'hAlign' => 'center',
                                    'value' => function ($model) {
                                        return number_format($model->valor_variable_control_actual,2,'.',',');
                                    }
                                ],
                                // 'usuario_id',
                                // 'fecha_creacion',
                                [
                                    'attribute'=>'activate',
                                    'vAlign'=>'middle', 
                                    'hAlign' => 'center',
                                    'headerOptions' => ['style' => 'width: 1%; white-space: normal;'],
									'contentOptions'=>[ 'style'=>'width: 1%;'], 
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
									'headerOptions' => ['style' => 'width:1%;'],
                                    'contentOptions'=>[ 'style'=>'width: 1%;font-size:14px !important;'], 
                                    'template' => $botones_accion,
									'buttons' => [
										'view' => function ($url, $model, $key) {
											return 
											Html::a('<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>', ['verinspeccion', 'id' =>$model->id_inspeccion_activo],
											[
												'class'=>'text-primary',
												'data-toggle'=>'tooltip',
												'data-placement'=>'left',
												'data-html' => 'true',
												'title' => '<label>Ver inspección</label>',
												'style' => 'border:0; background:transparent',
											
											]);
										},
										'update' => function ($url, $model, $key) {
											return 
											Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>', ['updateinspeccion', 'id' =>$model->id_inspeccion_activo],
											[
												'class'=>'text-primary',
												'data-toggle'=>'tooltip',
												'data-placement'=>'left',
												'data-html' => 'true',
												'title' => '<label>Editar inspección</label>',
												'style' => 'border:0; background:transparent',
											]);
										},
									]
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
	$(function() {
		$('[data-toggle="tooltip"]').tooltip();
	})

	function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#loading').removeClass('hide');
		$('#errormasivo').addClass('hide');

		if(!$("#file").val()){
			$('#errormasivo').html('<label><b>Error!</b> Se debe seleccionar el archivo con información de las novedades.</label>');
			$('#errormasivo').removeClass('hide');
			$btn.button('reset');
			$('#loading').addClass('hide');
			event.preventDefault();
		}
	}

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="listainspecciones" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>
