<?php

use yii\helpers\Html;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $model app\models\Alistamiento */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista formularioRevision-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$CheckboxColumnActivo = [
                    'class' => '\kartik\grid\CheckboxColumn',
                    'visible' => isset($permisos[3])?true:false, // Ocultar columna
                    'checkboxOptions'=>function ($model, $key, $index){
                        return [];
                    },
                ];
$content = '';
$botones_accion = '{view}';
if(isset($permisos[2])){
	$botones_accion.= '{edit}';
	
    $CheckboxColumnActivo = [
                        'class' => '\kartik\grid\CheckboxColumn',
                        'options' => ['class'=> '' , 'style' =>''],
                        'checkboxOptions'=>function ($model, $key, $index){
							return [
								'id'=>"chk_".$model['id_activo'], 
								'data-label'=> $model['nombre'],
								'onclick' => 'FmarcarActivo(this)',
								'data-toggle'=>'tooltip',
								'data-placement'=>'bottom',
								'title' => 'MARCAR ACTIVO',
							];
                        },
                    ];
}
?>
<style type="text/css">
    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
		color: #606060;
    }

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }

    .popover{
        max-width:700px;
    }
	
	#MenuPrincipal
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus,
	.navbar-inverse .navbar-nav > .open > a, .navbar-inverse .navbar-nav > .open > a:hover, .navbar-inverse .navbar-nav > .open > a:focus,
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus
	{
		color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo']?>;
		background-color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo'];?> !important;
	}
	
	#MenuPrincipal
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus, 
	.navbar-inverse .navbar-nav > .open > a, .navbar-inverse .navbar-nav > .open > a:hover, .navbar-inverse .navbar-nav > .open > a:focus, 
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus {
		color: #606060 !important;
		background-color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo'];?> !important;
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
                <div class="panel-body">
                <?php $form = ActiveForm::begin([
                    // 'action' => '', 
                    'id' => 'form-revisionactivos', 
                    'method' => 'post',
                    'enableClientValidation' => true,
                    'options'=>['enctype'=>'multipart/form-data'] // important
                ]); ?>
                    <div class= "hide">
                        <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                        <?= $form->field($model, 'fecha_reporte')->hiddenInput(['value' => date('Y-m-d H:i:s')]) ?>
                    </div>

					<div align = "right" class="col-md-12">
						<div class = "col-md-8 col-xs-12"></div>
						<div class = "col-md-4 col-xs-10">
							<h6>
								<button type="button" onclick="ExportaData()" class="btn btn-default btn-sm dropdown-toggle" data-placement="bottom" data-toggle= "tooltip" data-html="true" title="<label>Exportar Todo</label>" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
							</h6>
						</div>
					</div>
					
					<div class="col-md-12 col-xs-12 clearfix"><br/></div>

                    <div class="col-md-12 col-xs-12">
						<div class="col-md-2 col-xs-12"><label>Lista Revisiones</label></div>
						<div class="col-md-10 col-xs-12">
							<?=Select2::widget([
									'id' => 'revision',
									'name' => 'revision',
									'data' => $lista_revisiones,
									'value' => null,
									'language' => 'es',
									'options' => [
										'placeholder' => 'Seleccione ...',
									],
									'pluginOptions' => ['allowClear' => true],
									'pluginEvents' => [
									   "select2:select" => "function() {
										}",
									   "select2:unselect" => "function() {

										}" 
									]
								]);
							?>
						</div>
					</div>
					
					<div class="col-md-12 col-xs-12 clearfix"><hr/></div>
					
                    <div class="col-md-12 col-xs-12">
						<?php
							\yii\widgets\Pjax::begin(['id' => 'table_activo', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
							echo GridView::widget([
								'dataProvider' => $dataProviderActivo,
								'filterModel' => $searchModelActivo,
								'options' => ['id'=> 'tabla_activos', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
								'columns' => [
									[
										'attribute' => 'codigo',
										'contentOptions'=>[ 'style'=>'width: 1%;'],
									],
									'nombre',
									$CheckboxColumnActivo,
									[
										'class' => 'yii\grid\ActionColumn',
										'header' => '<span style="color:#fff">_</span>',
										'headerOptions' => ['style' => 'color:#337ab7; width:1%'],
										'contentOptions'=>[ 'style'=>'width: 1%;font-size:14px !important;'], 
										'template' => $botones_accion,
										'buttons' => [
											'view' => function ($url, $model, $key) {
												$key = $key['id_activo'];
												if(
													isset(Yii::$app->params['asociaciones_activos'][$model['id_activo']]['usos']) &&
													Yii::$app->params['asociaciones_activos'][$model['id_activo']]['usos'] > 0
												){
													return
													Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
														[
														'value'=> Url::to(['planmanto/view', 'id_activo' => $model->attributes['id_activo'], 'nombre' => $model->attributes['nombre']]),
														'id' => $key,
														'class'=>'text-black',
														'onclick' => "f($key)",
														'data-toggle'=>'tooltip',
														'data-placement'=>'bottom',
														'title' => 'VER ASOCIACIONES ACTIVO', 
														'style' => 'border:0; background:transparent',
													]);
												}
											},
											'edit' => function ($url, $model, $key) {
												if(
													isset(Yii::$app->params['asociaciones_activos'][$model['id_activo']]['usos']) &&
													Yii::$app->params['asociaciones_activos'][$model['id_activo']]['usos'] > 0
												){
													return
													Html::a('&nbsp<span class="glyphicon glyphicon-pencil text-primary" aria-hidden="true"></span>', 
													Url::toRoute([
														'planmanto/edicionasignacion', 
														// 'id_activo' => $model['id_activo'], 
														// 'nombre' => $model['nombre'],
													]),
													[
														// 'target' => '_blank', 
														'data-toggle'=> 'tooltip',
														'data-placement'=> 'bottom',
														'title' => 'EDITAR ASIGNACIONES ACTIVO',
														'style' => 'border:0; background:transparent',
														'data' => [
															'method' => 'post',
															'params' => [
																'id_activo' => $model['id_activo'],
																'nombre' => $model['nombre'],
															],
														],
													]);
												}
											},
										],
									],
								],
							]);
							\yii\widgets\Pjax::end();
						?>
                    </div>

					<div class="col-md-12 col-xs-12 alert alert-info">
						<h4><span class="label label-primary" style="display: block;position: relative;top: -13px;">RESUMEN SELECCIÓN</span></h4>
						<div id = "selecciones" style="position: relative; top: -15px;">
							<div class="col-md-6 col-xs-12 clearfix">
								<label id="labelTaxonomia" style="color:#000">REVISIÓN</label>
								<div class="col-md-12 col-xs-12 clearfix"></div>
								<ul class="list-group-tarea" style="font-size:0.8em"></ul> 
							</div>						

							<div class="col-md-6 col-xs-12 clearfix">
								<label id="labelTaxonomia" style="color:#000">ACTIVOS</label>
								<div class="col-md-12 col-xs-12 clearfix"></div>
								<ul class="list-group-activo" style="font-size:0.8em"></ul> 
							</div>
						</div>
						<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
						<div class="col-md-12 col-xs-12 text-right">
							<button type="button" class="btn btn-danger" onclick="borrar()">Eliminar Asignaciones</button> <button id="guardar" type="button" class="btn btn-primary">Guardar</button>
						</div>
					</div>
				<?php ActiveForm::end(); ?>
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
var titulo = '<label>Asociación alistamiento activos</label>';
$(document).ready(function(){
	$('#guardar').click(function () {
		var $btn = $(this).button('loading');
		$('#loading').removeClass('hide');
		var data = [];

        if(!$('#revision').val()){
            data['success'] = 0;
            data['msg'] = '<label>Elija la revisión que va a asociar</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
            lanzaRespuesta(titulo, data);
            return false;
        }

		if(!$('#selecciones ul.list-group-activo li').html() /*&& array_guardados.length == 0*/){
			// data['success'] = 0;
			// data['msg'] = '<label>Debe seleccionar activos para asociar la revisión</label>';
			$btn.button('reset');
			$('#loading').addClass('hide');
			// lanzaRespuesta(titulo, data);return false;
			lanzaConfirmacion(titulo,'<label>Realmente desea eliminar todas a las asociaciones</label>', 'realizarAsociaciones()');
		}else{
			realizarAsociaciones();
		}
	});

	$("#revision").change(function(e) {
		$('.list-group-tarea').html('');
		if($(this).val()){
			id = $(this).val();
			label = $('#revision').find('option:selected').text();
			$('.list-group-tarea').html('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item">'+label+'</li></div>');
		}
	});
});

function realizarAsociaciones(){
	array_activos = [];
	$("#selecciones ul.list-group-activo div").each(function (index) {
		array_activos[array_activos.length] = this.id.replace('Selec-chk_','');
	});

	$.ajax({
		url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fasociacionrevisionactivos'?>',
		type: 'post',
		async: false, 
		dataType: "json",
		data: {'fuente': 'creacion', 'id_revision': $('#revision').val(), 'activos': JSON.stringify(array_activos)},
		success: function (resp) {
		console.log(resp['success']);
			$('#loading').addClass('hide');
			$('#guardar').button('reset');
			lanzaRespuesta(titulo, resp, true);
		}
	});
}

$(document).on('ready pjax:end', function(event) {
	// Se marcan opciones al realizar eventos sobre la tabla activos
	$("div#tabla_activos-container input[name='selection_all']").attr('onclick', 'FTodosActivos()');
	$("#selecciones ul.list-group-activo div").each(function (index) {
		var id = this.id.replace('Selec-', '');
		$("#"+id).prop('checked', true);
		$('#tabla_activos-container table tbody tr').each(function() {
			if($(this).attr('data-key') == $('#'+id).val()){
				$(this).addClass('danger');
			}
		});
	});
})

$(document).on('pjax:send', function() {
	$('#loading').removeClass('hide');
})

$(document).on('pjax:complete', function() {
	$('#loading').addClass('hide');
})

function FmarcarActivo(obj) {
	var id = $(obj).attr('id');
	var label = $(obj).attr('data-label');
	if ($(obj).prop('checked')) {
		$('.list-group-activo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'"+id+"'"+', 1)"></span> <label>'+label+'</label></li></div>');
		// marcarTareas(id);
	}else {
		borrarActivo(id, 1);
	}
}

function FTodosActivos(){
	if($("div#tabla_activos-container input[name='selection_all']").prop('checked')) {
		$("#tabla_activos-container table tbody input:checkbox").each(function (index) {
			var id = $(this).attr('id');
			var label = $(this).attr('data-label');
			if(!$('#Selec-'+id).html() && label){
				$('.list-group-activo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'"+id+"'"+', 1)"></span> <label>'+label+'</label></li></div>');
			}
		});
	}else {
		borrarActivo(this, 2);
	}
}

function marcarTodas(){
	$("#tabla_activos-container table input[type='checkbox']").prop('checked', true);
}

var id_borrar = '';
function borrarActivo(obj, valor){
	if(!$('#selecciones ul.list-group-activo').html())return false;

	if(valor == 1){
		id_borrar = obj;
		lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar éste activo</label>', 'eliminarActivo(1)');
		$('#'+id_borrar).prop('checked', true);
	}
	if(valor == 2){
		lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar éste activo</label>', 'eliminarActivo(2)');
		$(obj).prop('checked', true);
		$("#BtnCerrar").attr('onclick', 'marcarTodas(1)');
	}
}

function eliminarActivo(valor){
	// Descargar desde checkbox unitario
	if(valor == 1){
		$('#tabla_activos-container table tbody tr').each(function() {
			if($(this).attr('data-key') == $('#'+id_borrar).val()){
				$(this).removeClass('danger');
			}
		});

		$('#'+id_borrar).prop('checked', false);
		$('#Selec-'+id_borrar).remove();

		id_borrar = '';
		$('#myModal').modal('hide');
	}
	// Descargar desde checkbox all
	if(valor == 2){
		$("#tabla_activos-container table tbody input:checkbox").each(function (index) {
			var id = $(this).attr('id');
			$('#'+id).prop('checked', false);
			$('#Selec-'+id).remove();
		});

		$('#tabla_activos-container table tbody tr').removeClass('danger');
		$('#myModal').modal('hide');
	}
	$("div#tabla_activos-container input[name=selection_all]").prop('checked', false);
}

function borrar(){
	if(!$('#selecciones ul li').html())return false;
	lanzaConfirmacion('<label>Quitar selección</label>','<label>Realmente desea eliminar todas la selecciones</label>', 'eliminar()');
}

function eliminar(){
	$("input[name=selection_all]").prop('checked', false);
	$("#tabla_activos-container table tbody input:checkbox").each(function (index) {
		var id = $(this).attr('id');
		$(this).prop('checked', false);
		$('#Selec-'+id).remove();
	});

	$('#tabla_activos-container table tbody tr').removeClass('danger');
	$(".list-group-activo").html('');

	$('#myModal').modal('hide');
}

function ExportaData(){
	var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
	var form = $('<form class="hide" action="' + url + '" method="post">' +
	  '<input type="text" name="modulo" value="asociacionesrevisionactivos" />' +
	  '</form>');
	$('body').append(form);
	$(form).submit();
}
</script>