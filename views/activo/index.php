<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;
// use yii\grid\GridView;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid, 
use yii\helpers\Url;
use yii\widgets\Pjax;
use kartik\sortable\Sortable;
use yii\bootstrap\Modal;
use kartik\widgets\FileInput;


/* @var $this yii\web\View */
/* @var $searchModel app\models\ActivoSearch */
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
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Activo', ['create'], ['class' => 'btn btn-default']);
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
										'title' => '<label>Cargar activos desde archivo excel</label>', 
										'class' => 'text-primary btn btn-info',
										'onclick' => "$('#form_masivo').modal('show')",
										'data-placement' => 'bottom',
										'data-toggle' => 'tooltip',
										'data-html' => 'true',
									]);
									?>
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>
									<?php
										if(isset($permisos[3])){
											echo Html::button('<i class="glyphicon glyphicon-dashboard"></i> cargue masivo empleados', [
												'id' => 'masivaempleados', 
												'type' => 'button', 
												'title' => '<label>Cargar personas autorizadas al uso temporal desde archivo excel</label>', 
												'class' => 'text-primary btn btn-info',
												'onclick' => "$('#form_masivo_empleados').modal('show')",
												'data-placement' => 'bottom',
												'data-toggle' => 'tooltip',
												'data-html' => 'true',
											]);
										}
									?>
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
								<td>
									<button type="button" onclick="ExportaData()" class="btn btn-default btn-sm dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Exportar Todo</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
								</td>
							</tr>
						</table>
                    </div>
                    <div class="col-md-12 col-xs-12">
						<?php \yii\widgets\Pjax::begin();?>
						<?= GridView::widget([
							'dataProvider' => $dataProvider,
							'filterModel' => $searchModel,
							'options' => ['id' => 'lista_tareas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
							'columns' => [
								// ['class' => 'yii\grid\SerialColumn'],
								[
									'attribute'  => 'id_activo',
									'headerOptions' => ['style' => 'width:5%;'],
									'hAlign' => 'center',
									'value' => function ($model) {
										return empty($model->id_activo) ?  ' - ': ucwords(strtolower(trim($model->id_activo)));
									}
								],
								[
									'attribute'  => 'codigo',
									'headerOptions' => ['style' => 'width:10%;'],
									'hAlign' => 'center',
									'value' => function ($model) {
										return empty($model->codigo) ?  ' - ': ucwords(strtolower(trim($model->codigo)));
									}
								],
								[
									'attribute' => 'codigo_alterno',
									'headerOptions' => ['style' => 'width:10%;'],
									'format' => 'raw',
									'value' => function ($model) {
					
										return empty($model->codigo_alterno)?'':$model->codigo_alterno;
									}
								],
								[
									'attribute'  => 'placa',
									'headerOptions' => ['style' => 'width:10%;'],
									'hAlign' => 'center',
									'value' => function ($model) {
										return empty($model->placa) ?  ' - ': ucwords(strtolower(trim($model->placa)));
									}
								],

								// 'foto',
								'nombre',
								//'Serie_VIN',
								//'marca',
								//'valor_variable_horas',
								//'valor_variable_kms',
								//'fecha_inicio_operacion',
								//'potencia',
								//'capacidad',
								//'color',
								//'cilindrada',
								//'identificacion_propietario',
								//'nombre_propietario',
								//'identificacion_empresa_afilliacion',
								//'nombre_empresa_afilliacion',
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
								//'modelo',
								//'id_variable_control',
								//'id_criticidad',
								//'id_tipo_servicio',
								//'id_version_pesv',
								//'id_prioridad',
								//'id_tipo_activo',
								//'linea1',
								//'linea2',
								//'linea3',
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
												'title' => '<label>Ver activo</label>', 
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
												'title' => '<label>Editar activo</label>', 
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
						<?php \yii\widgets\Pjax::end();?>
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
        foreach (Yii::$app->params['array_campos_activo'] as $key => $value) {
           $items[] = ['content'=>$key];
        }
    ?>
    <table width="100%" style="font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>">
        <tr><th><h5><label>Digite ID Activo Administremos</label></h5> <input type="text" id="id_activo_buscado" class="form-control"><br></th></tr>

        <tr><th colspan="3"><hr style="border: 1px solid #eee; margin: 3px; padding: 0px;"></th></tr>

        <tr>
			<td style="vertical-align: top; width: 49%">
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

			<td width="2%" style="text-align: center; vertical-align: middle;">
				<div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%;">
					<button id="destino" class="btn btn-info btn-sm" style="margin: 5px;">>></button>
					<button id="origen" class="btn btn-info btn-sm" style="margin: 5px;"><<</button>
				</div>
			</td>

			<td style="vertical-align: top; width: 49%">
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
        <tr>
			<td colspan="3"><br>
				<div id = "errortareas" class="alert alert-danger hide" role="alert"><b>Error!</b> Seleccione campo(s) a exportar</div>
				<div id = "erroridparte" class="alert alert-danger hide" role="alert"><b>Error!</b> El id de activo debe ser un número</div>
			</td>
		</tr>
    </table>
    <?php
    Modal::end();

	$form = ActiveForm::begin([
		'options'=>['enctype'=>'multipart/form-data'] // important
	]);
		Modal::begin([
			'header'=>'<h4>CARGUE MASIVO</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Cargar activos</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_activos.xlsx">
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
						<small>En la plantilla descargada, las hojas "activos" y "variables control" deben tener información. Además las columnas con titulo en color rojo son obligatorias</small>
					</label>
				</p>

				<p>
					<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
				</p>
			<?php
		Modal::end();
	ActiveForm::end();

	$form = ActiveForm::begin([
		'options'=>['enctype'=>'multipart/form-data'] // important
	]);
		Modal::begin([
			'header'=>'<h4>CARGUE MASIVO EMPLEADOS USO TEMPORAL</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button type="submit" onclick="AgregarMasivoEmpleados(this)" class="btn btn-primary">Cargar empleados</button>
				',
			'id'=> 'form_masivo_empleados',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-default btn-xs" target ="_blank" onclick="descargarAsociacionEmpleados(this)">
						<span class="glyphicon glyphicon-floppy-save"></span> Descargar asociaciones
					</a>

					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_personas_uso_temporal.xlsx">
						<span class="glyphicon glyphicon-floppy-save"></span> Plantilla excel
					</a>
				</p>

				<p>
					<label>cargar archivo</label>  <span class="glyphicon glyphicon-asterisk text-danger"></span>
					<center>
					<?php
						echo FileInput::widget([
							'name' => 'file_empleado',
							'id' => 'file_empleado',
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
						<small>En la plantilla descargada, las hojas "empleados" debe tener información. Además las columnas con titulo en color rojo son obligatorias</small>
					</label>
				</p>

				<p>
					<div id = "errormasivoempleado" class="alert alert-danger hide" role="alert"></div>
				</p>
			<?php
		Modal::end();
	ActiveForm::end();
?>
<script type="text/javascript">
    var items = <?php echo json_encode($items, JSON_FORCE_OBJECT)?>;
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

    $(document).on('pjax:complete', function() {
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

        if (!/^([0-9])*$/.test($('#id_activo_buscado').val())){
            $('#erroridparte').removeClass('hide');
            return false;
        }

        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="activos" />' +
          '<input type="text" name="id_activo_busc" value = "'+$('#id_activo_buscado').val()+'" />' +
          '<input type="text" name="campos" value="'+lista_campos+'" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

    $(function() {
		$('[data-toggle="tooltip"]').tooltip();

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

    function AgregarMasivoEmpleados(btn){
		var $btn = $(btn).button('loading');
		$('#loading').removeClass('hide');
		$('#errormasivoempleado').addClass('hide');

		if(!$("#file_empleado").val()){
            $('#errormasivoempleado').html('<label><b>Error!</b> Se debe selecionar el archivo con información de los empleados.</label>');
            $('#errormasivoempleado').removeClass('hide');
			$btn.button('reset');
			$('#loading').addClass('hide');
			event.preventDefault();
		}
	}

    function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#loading').removeClass('hide');
		$('#errormasivo').addClass('hide');

		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información de los activos.</label>');
            $('#errormasivo').removeClass('hide');
			$btn.button('reset');
			$('#loading').addClass('hide');
			event.preventDefault();
		}
	}

	function descargarAsociacionEmpleados(obj){
		var $btn = $(obj).button('loading');
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="modulo" value="asociacionempleadosactivos" />' +
          '<input type="text" name="modo" value = "all" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
		var $btn = $(obj).button('reset');
	}
</script>