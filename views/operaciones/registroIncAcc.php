<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\ActiveForm;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\file\FileInput;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\widgets\DatePicker;
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
use miloschuman\highcharts\Highcharts;
use yii\web\JsExpression;


/* @var $searchModel app\models\AccidentesIncidentesSearch */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista registroIncAcc-victimas");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

Yii::$app->params['permisos'] = $permisos;


/*
$array_vehiculos = [];
foreach ($vehiculos_empresa as $key => $value) {
    foreach ($value as $key1 => $value1) {
        if($key1 <> 'nombre')
          $array_vehiculos[$value['nombre']] = $value1;  
    }
}

// Se traen todos los conductores porque se deben mostrar todos los registros inc/acc reportados asi el conductor este inactivo.
// Clasificar los conductores activos para realizar nuevos registros.
$lista_empleados = [];$empleados_activos = [];
foreach ($empleados as $key => $value) {
	$lista_conductores[$key] = $value['nombre'];
    if($value['estado'] == 1)
        $empleados_activos[$key] = $value['nombre'];
}

Yii::$app->params['empleados'] = $lista_empleados;

$array_aux_activo = [];
foreach ($array_vehiculos as $key => $value) {
	foreach ($value as $key1 => $value1) {
		$array_aux_activo[$key1] = $value1;
	}
}
Yii::$app->params['vehiculos'] = $array_aux_activo;
Yii::$app->params['causas'] = $causas;
*/

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '{view} ';
if(isset($permisos[3]))
    $botones_accion.='{update} ';

$botones_accion.= '{reporte}';
// echo "<pre>";print_r($permisos);die;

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
				<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Cargar registros</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<a class="btn btn-info btn-xs" target ="_blank" href="<?=Yii::$app->request->baseUrl?>/plantillas/plantilla_registro_incidente_accidente.xlsx">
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
						<small>En la plantilla descargada, la hoja "accidente" deben tener información. Además las columnas con titulo en color rojo son obligatorias</small>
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

                    <p>
						<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['registroincacc'], ['class' => 'btn btn-default']) ?>

                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Accidentes Incidentes', 
								['createregistroincacc'],
								['class' => 'btn btn-default']
								);
                            }
                        ?>
                    </p>

					<!-- TABLA DATOS -->
					<div class="row col-xs-12 text-right">
						<?=Html::button('<i class="glyphicon glyphicon-dashboard"></i> cargue masivo', [
							'id' => 'masiva', 
							'type' => 'button', 
							'title' => '<label>Cargar partes desde archivo excel</label>', 
							'class' => 'text-primary btn btn-sm btn-info',
							'onclick' => "$('#form_masivo').modal('show')",
							'data-placement' => 'bottom',
							'data-toggle' => 'tooltip',
							'data-html' => 'true',
						]);
						?>
						&nbsp;
						<!--button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button-->
						<button type="button" onclick="descargaCaracterizacion()" class="btn btn-sm btn-default dropdown-toggle hide" title="Caracteización Accidentalidad" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
					</div>

                    <div class="col-md-12 col-xs-12">
						<?= GridView::widget([
							'dataProvider' => $dataProvider,
							'filterModel' => $searchModel,
							'options' => ['id' => 'lista_tareas','style' => "font-size: ".Yii::$app->params['tamanio_letra_tabla']],
							'columns' => [
								'id_accidentes_incidentes',
								[
									'attribute' => 'fecha_reporte',
									'headerOptions' => ['style' => 'white-space: normal;'], 
									'vAlign'=>'middle',
									'hAlign' => 'center',
									'filterType'=>GridView::FILTER_DATE,
									'filterWidgetOptions' => [
										'type' => DatePicker::TYPE_INPUT,
										'language' => 'es',
										'pluginOptions'=>[
											'format' => 'yyyy-mm-dd',
											// 'autoWidget' => true,
											'autoclose' => true,
										],
									],
								],
                                'lugar:ntext',
								[
									'attribute'=>'tipo_reporte',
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
									'filter'=> Yii::$app->params['tipo_reporte_acc_inc'],
									'value' => function ($model) {
										return Yii::$app->params['tipo_reporte_acc_inc'][$model->tipo_reporte];
									}
								],
								[
									'attribute' => 'id_empleado',
									'format' => 'raw',
									'value' => function ($model) {
										$array = Yii::$app->params['empleados'];
										return TRIM($model->empleado->nro_identificacion).' - '.TRIM($model->empleado->codigo).' - '.TRIM($model->empleado->nombre).' '.TRIM($model->empleado->apellido);
									}
								],
								[
									'attribute' => 'id_activo',
									'format' => 'raw',
									'value' => function ($model) {
										return TRIM($model->activo->codigo).' - '.TRIM($model->activo->placa).' - '.TRIM($model->activo->nombre);
									}
								],
                                'descripcion:ntext',
								[
									'class' => 'yii\grid\ActionColumn',
									// 'header' => 'Acción',
									'headerOptions' => ['style' => 'color:#337ab7; font-size:14px; inmportant'],
									'contentOptions'=>[ 'style'=>'width: 1%;font-size:14px !important;'], 
									'template' => $botones_accion,
									'buttons' => [
										'reporte' => function ($url, $model, $key) {
											return 
											Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span>', 
												['pdfreporte'], 
												[
													'title' => '<label>Descargar reporte</label>',
													'data-toggle'=> 'tooltip',
													'data-html' => 'true',
													'data-method' => 'POST',
													'data-params' => ['id_accidentes_incidentes' => $model->id_accidentes_incidentes],
													'data-pjax' => '0',
												],
												['class' => 'btn btn-default']);
										},
										'update' => function ($url, $model, $key) {
											if($model->cierreAccidenteIncidentes[0]->cierre_definitivo !=1 || isset(Yii::$app->params['permisos'][30])){
												return 
												Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>', 
													['updateregistroincacc', 'id' => $model->id_accidentes_incidentes], 
													[
														'title' => '<label>Editar reporte</label>',
														'data-toggle'=> 'tooltip',
														'data-html' => 'true',
														'data-method' => 'POST',
														'data-params' => ['id_accidentes_incidentes' => $model->id_accidentes_incidentes, 'view' => 'update'],
														'data-pjax' => '0',
													],
													['class' => 'btn btn-default']);
											}else{
												return null;
											}
										},
										'view' => function ($url, $model, $key) {
												return 
												Html::a('<span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>', 
													['updateregistroincacc', 'id' => $model->id_accidentes_incidentes], 
													[
														'title' => '<label>Editar reporte</label>',
														'data-toggle'=> 'tooltip',
														'data-html' => 'true',
														'data-method' => 'POST',
														'data-params' => ['id_accidentes_incidentes' => $model->id_accidentes_incidentes, 'view' => 'view'],
														'data-pjax' => '0',
													],
													['class' => 'btn btn-default']);
										},
									],
								]
							],
						]); ?>
					</div>

					<!-- GRAFICA -->
					<div class="col-md-12">
						<?php
							$fecha_inicio_plan = Yii::$app->user->identity->fecha_inicio;
							//Si la fecha de inicio del plan es menor a hoy - 3 meses se inicia la tabla apartir del hoy - 3 meses sino de la fecha de inicio del plan
							$datetime1 = new DateTime(date("Y-m-d",strtotime(date('Y-m-d')." -".Yii::$app->params['cantidad_periodos_indicador']." month")));
							$datetime2 = new DateTime($fecha_inicio_plan);
							// print_r($datetime1);print_r($datetime2);die;
							if($datetime1 > $datetime2){
								$mes_inicio = date("Y-m",strtotime(date('Y-m-d')." -".(Yii::$app->params['cantidad_periodos_indicador']-1)." month"));
							}else{
								$mes_inicio = date("Y-m",strtotime($fecha_inicio_plan));
								$diferencia = $datetime1->diff($datetime2);
								$meses = ($diferencia->y * Yii::$app->params['cantidad_periodos_indicador']) + $diferencia->m;
							}

							if(isset($indicadores)){
								foreach ($indicadores as $key => $value) {//echo "<pre>";print_r($value);die('ff');
									$unidad_medida = 'Numero de accidentes e incidentes';
									$series = [];
									for($j=0;$j<Yii::$app->params['cantidad_periodos_indicador'];$j++){
   
										$periodo = date("Y-m",strtotime($mes_inicio." +$j month"));
										$incidentes = isset($value['periodo'][$periodo]['Incidente'])?$value['periodo'][$periodo]['Incidente']:0;
										$Accidentes = isset($value['periodo'][$periodo]['Accidente'])?$value['periodo'][$periodo]['Accidente']:0;

										$costo = isset($value['periodo'][$periodo]['Costo'])?($value['periodo'][$periodo]['Costo']/10000):0;
									  
										$series[] = [
											'type' => 'column', 
											'name' => isset($periodo)?$periodo:'',
											'data' =>  [floatval($incidentes), floatval($Accidentes), floatval($costo)],
										];
									}

									echo Highcharts::widget([
										'scripts' => [
											'modules/exporting',
											'themes/grid-light',
										],
										'options' => [
											'title' => [
												'text' => "<b>".strtoupper($unidad_medida)."</b>",
											],
											'xAxis' => [
												'categories' => ['# Incidentes', '# Accidentes', 'Costo<br>(Valor * 10.000)'],
												'crosshair' => true,
											],

											'labels' => [
												'items' => [
													[
														'html' => $unidad_medida,
														'style' => [
															'left' => '50px',
															'top' => '18px',
															'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
														],
													],
												],
											],
											'series' => $series,
										]
									]);
								}
							}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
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

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="accidentes" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}

	function descargaCaracterizacion(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="caracterizacion_accidentes" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>