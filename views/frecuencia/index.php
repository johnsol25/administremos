<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\Pjax;
use yii\web\JsExpression;


/* @var $this yii\web\View */
/* @var $searchModel app\models\FrecuenciaSearch */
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

if(isset($permisos[4])){
    $botones_accion.='{delete}';
}

if(isset($permisos[3])){
    $botones_accion.='{update} ';	
}

Yii::$app->params['sistema_medida'] = $array_sistema_medida;
Yii::$app->params['array_grupo_sistema_medida'] = $array_grupo_sistema_medida;
// echo "<pre>array_frecuencia : ";print_r($array_frecuencia);
// echo "<pre>array_sistema_medida : ";print_r($array_sistema_medida);die;
// echo "<pre>array_unidadmedida : ";print_r($array_unidadmedida);die;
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
        'header'=>'<h4><label>Ponderación frecuencias</label></h4>',
		'footer'=>'
			<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
			<button id ="guardarAsociaciones" type="submit" onclick="GuardarPonderacion()" class="btn btn-primary">Guardar</button>
			',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		?>
        <div id='updateModalContent'>
			<table class="" width="100%">
				<tr>
					<th style = "width: 40%">
						<label>
							Unidad Medida
							<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Seleccione la unidad de medida para mostrar frecuencia mínima y máxima" ></span>
						</label>
						<?= Select2::widget([
								'id' => 'unidad_medida',
								'name' => 'unidad_medida',
								'data' => $array_unidadmedida,
								'language' => 'es',
								'size' => Select2::SMALL,
								'options' => [
									'placeholder' => 'Seleccione ...',
									'data-id' => 'unidad_medida',
									'data-tipo' => '',
									'data-title' => 'Unidad_medida',
									'class' => '',
								],
								'pluginOptions' => ['allowClear' => true],
								'pluginEvents' => [
									"select2:select" => "function() {
									}",
									"select2:unselect" => "function() {
									}",
									"select2:opening" => "function(e){
										$('#formato').removeAttr('tabindex', '-1');
									}",
								]
							]);
						?>
					</th>
					<td>&nbsp;&nbsp;</td>
					<th style = "width: 25%">
						<label>
							Frecuencia mínima
							<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Se debe seleccionar primero la unidad de medida" ></span>
						</label>
						<?php
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}
		var markup =  repo.text+' - <span style="color:#BD251C"><b>'+repo.valor+'</b></span>';
		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

							// Register the formatting script
							$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

							echo Select2::widget([
								'name' => 'frecuencia_min',
								'id' => 'frecuencia_min',
								// 'data' => $array_tareas,
								'language' => 'es',
								'size' => Select2::SMALL,
								'options' => [
									'placeholder' => 'Seleccione ...',
									'class' => 'requerido',
									'data-id' => 'frecuencia_min',
								],
								'pluginOptions' => [
									'allowClear' => true,
									'minimumInputLength' => 3,
									'ajax' => [
										'url' => Yii::$app->request->baseUrl.'/index.php?r=frecuencia%2Fbusquedafrecuenciasajax',
										'dataType' => 'json',
										'delay' => 350,
										'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
										'processResults' => new JsExpression('function(data, params) {
											$("#frecuencia_min").focus();

											// Filtrar la información por la unidad de medida seleccionada
											data = data[$("#unidad_medida").val()];

											if(!data) data = [];

											return {
												results: $.map(data, function (item) {
													return {
														id: item.id_frecuencia,
														text: item.nombre,
														valor: item.valor,
														id_sistema_medida: item.id_sistema_medida,
													}
												})
											};
										}'),
										'cache' => true
									],
									'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
									'templateResult' => new JsExpression('formatRepo'),
								],
								'pluginEvents' => [
								   "select2:select" => "function() {
										$('#formato').removeAttr('tabindex', '-1');
									}",
								   "select2:unselect" => "function() {

									}",
									"select2:opening" => "function(e){
										$('#formato').removeAttr('tabindex', '-1');
									}",
								]
							]);
						?>
					</th>
					<td>&nbsp;&nbsp;</td>
					<th style = "width: 25%">
						<label>
							Frecuencia máxima
							<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Se debe seleccionar primero la unidad de medida" ></span>
						</label>
						<?php
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup =  repo.text+' - <span style="color:#BD251C"><b>'+repo.valor+'</b></span>';

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

							// Register the formatting script
							$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

							echo Select2::widget([
								'name' => 'frecuencia_max',
								'id' => 'frecuencia_max',
								// 'data' => $array_tareas,
								'language' => 'es',
								'size' => Select2::SMALL,
								'options' => [
									'placeholder' => 'Seleccione ...',
									'class' => 'requerido',
									'data-id' => 'frecuencia_max',
								],
								'pluginOptions' => [
									'allowClear' => true,
									'minimumInputLength' => 3,
									'ajax' => [
										'url' => Yii::$app->request->baseUrl.'/index.php?r=frecuencia%2Fbusquedafrecuenciasajax',
										'dataType' => 'json',
										'delay' => 350,
										'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
										'processResults' => new JsExpression('function(data, params) {
											$("#frecuencia_max").focus();

											// Filtrar la información por la unidad de medida seleccionada
											data = data[$("#unidad_medida").val()];

											if(!data) data = [];

											return {
												results: $.map(data, function (item) {
													return {
														id: item.id_frecuencia,
														text: item.nombre,
														valor: item.valor,
													}
												})
											};
										}'),
										'cache' => true
									],
									'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
									'templateResult' => new JsExpression('formatRepo'),
								],
								'pluginEvents' => [
								   "select2:select" => "function() {
										$('#formato').removeAttr('tabindex', '-1');
									}",
								   "select2:unselect" => "function() {

									}",
									"select2:opening" => "function(e){
										$('#formato').removeAttr('tabindex', '-1');
									}",
								]
							]);
						?>
					</th>
					<td>&nbsp;&nbsp;</td>
					<th style = "width: 10%">
						<label>Valor(%)</label>
						<input id = "ponderacion" placeholder = "digite" class = "form-control" onchange="">
					</th>
				</tr>
			</table>
			<br/>
			<div id = 'error' class='alert alert-danger hide'></div>
			<hr/>
            <p>
                <div class=" text-right">
                    <button type="button" id="btnExport" onclick="fnExcelTableDiv('ModalContent', 'Ponderaciones','<?= date("Y-m-d").' '.Html::encode('Ponderaciones frecuencia') ?>');" class="btn btn-default btn-sm">
                      <span class="glyphicon glyphicon glyphicon-export"></span> Exportar Excel
                    </button>
                </div>
            </p>
			<div id='ModalContent' class='text-center'></div>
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear frecuencia', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>

					<div class="text-right col-md-12">
						<button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
						&nbsp;&nbsp;					
						<button type="button" onclick="ponderacion()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Ponderación</button>
					</div>

                    <div class="col-md-12 col-xs-12">
                        <?php
						\yii\widgets\Pjax::begin(['id' => 'tabla_frecuencias', 'enablePushState' => false, 'enableReplaceState' => false, 'timeout' => false]);
							echo GridView::widget([
								'dataProvider' => $dataProvider,
								'filterModel' => $searchModel,
								'options' => ['id'=> 'tabla_frecuencias'],
								'columns' => [
									[
										'attribute'  => 'codigo',
										'headerOptions' => ['style' => 'width:10%;'],
										'hAlign' => 'center',
										'value' => function ($model) {
											return empty($model->codigo) ?  ' - ': ucwords(strtolower(trim($model->codigo)));
										}
									],
									'nombre',
									[
										'attribute'=>'id_sistema_medida',
										'vAlign'=>'middle', 
										'hAlign' => 'center',
										'headerOptions' => ['style' => 'width:20%; white-space: normal;'],
										'filterType'=>GridView::FILTER_SELECT2,
										'filterWidgetOptions'=>[
											'options' => ['placeholder' => 'Buscar unidad medida...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										],
										'filter'=> Yii::$app->params['array_grupo_sistema_medida'],
										'value' => function ($model) {
											return Yii::$app->params['sistema_medida'][$model->id_sistema_medida];
										}
									],
									[
										'attribute'  => 'valor',
										'headerOptions' => ['style' => 'width:10%;'],
										'hAlign' => 'center',
									],
									[
										'attribute'  => 'ponderacion',
										'headerOptions' => ['style' => 'width:10%;'],
										'hAlign' => 'center',
										'value' => function ($model) {
											return $model->ponderacion;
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
											return Yii::$app->params['estado_registro'][$model->activate];
										}
									],
									[
										'class' => 'yii\grid\ActionColumn',
										'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'], 
										'template' => $botones_accion,
									],
								],
								'pjax' => true,
							]);
						\yii\widgets\Pjax::end();
						?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
var title_msj = '<label>Listado Frecuencias</label>';
var array_frecuencia = <?php echo json_encode($array_frecuencia); ?>;
var array_ponderacion = <?php echo json_encode($array_ponderacion); ?>;
$(document).ready(function() {
	$("#unidad_medida").change(function(){
		$('#frecuencia_min').find('option').remove().end();
		$('#frecuencia_max').find('option').remove().end();
	});
});

function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="frecuencia" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}

function ponderacion(){
	$('#formato').modal('show').find('#ModalContent').html('');
	if(array_ponderacion){
		var string = '<h4><label>Tabla Ponderaciones</label></h4>';
		string+= '<table id ="tabla_data_ponderaciones" class= "table table-response table-bordered table-condensed table-striped">';
		string+= '<thead><tr>';
		string+= '<th class = "text-center"><label>Sistema medida</label></th><th class = "text-center"><label>Frecuencia miníma</label></th><th class = "text-center"><label>Frecuencia máxima</label></th><th class = "text-center"><label>Ponderación</label></th><td></td>';
		string+= '</tr></thead>';
		string+= '<tbody>';
		$.each(array_ponderacion, function( index, value ) {
			string+= '<tr>';
			string+= '<td>'+value.sistema_medida+'</td>';
			string+= '<td>'+value.min+'</td>';
			string+= '<td>'+value.max+'</td>';
			string+= '<td>'+value.ponderacion+'</td>';
			string+= '<td><span onclick = "editponderacion(this)" value="'+index+'" class="text-primary glyphicon glyphicon-pencil"></span></td>';
			string+= '</tr>';
		});
		string+= '<tbody>';
		string+= '</table>';
		$('#formato').modal('show').find('#ModalContent').append(string);
	}
}

function editponderacion(obj){
	$("#unidad_medida").val(array_ponderacion[$(obj).context.attributes.value.value]['id_sistema_medida']).trigger('change');
	var frecuenciamin = array_frecuencia[array_ponderacion[$(obj).context.attributes.value.value]['id_sistema_medida']][array_ponderacion[$(obj).context.attributes.value.value]['id_frecuencia_min']];
	var frecuenciamax = array_frecuencia[array_ponderacion[$(obj).context.attributes.value.value]['id_sistema_medida']][array_ponderacion[$(obj).context.attributes.value.value]['id_frecuencia_max']];
	$("#frecuencia_min").append(new Option(frecuenciamin.nombre, frecuenciamin.id_frecuencia));
	$("#frecuencia_max").append(new Option(frecuenciamax.nombre, frecuenciamax.id_frecuencia));
	$("#ponderacion").val(array_ponderacion[$(obj).context.attributes.value.value]['ponderacion']).trigger('change');
}

function GuardarPonderacion(){
	console.log('guardado');

	$('#error').html('');
	$('#error').addClass('hide');

	if(!$('#frecuencia_min').val()){
		$('#error').html("<label><em>error! Se debe seleccionar la frecuencia mínima.</em></label>");
		$('#error').removeClass('hide');
		return false;
	}

	if(!$('#frecuencia_max').val()){
		$('#error').html("<label><em>error! Se debe seleccionar la frecuencia máxima.</em></label>");
		$('#error').removeClass('hide');
		return false;
	}

	if(array_frecuencia[$("#unidad_medida").val()][$('#frecuencia_min').val()].valor > array_frecuencia[$("#unidad_medida").val()][$('#frecuencia_max').val()].valor){
		$('#error').html("<label><em>error! La frecuencia mínima debe ser menor a la frecuencia máxima seleccionada.</em></label>");
		$('#error').removeClass('hide');
		return false;
	}

	if(!$('#ponderacion').val()){
		$('#error').html("<label style = ''><em>error! Se debe digitar el valor de ponderación.</em></label>");
		$('#error').removeClass('hide');
		return false;
	}

	var patron = /^\d*$/; //Expresión regular para aceptar solo números enteros
	// Este método regresa true si la cadena coincide con el patrón definido en la expresión regular
	if (!patron.test($("#ponderacion").val())) {
		$('#error').html("<label style = ''><em>error! El valor de ponderación debe ser un número entero.</em></label>");
		$('#error').removeClass('hide');
		return false;
	}

	$.ajax({
		url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=frecuencia%2Fpoderacionfrecuencia'?>',
		type: 'post',
		async: false, 
		dataType: "json",
		data: {
			'id_sistema_medida' : $("#unidad_medida").val(),
			'valor_frecuencia_min': array_frecuencia[$("#unidad_medida").val()][$('#frecuencia_min').val()].valor,
			'valor_frecuencia_max': array_frecuencia[$("#unidad_medida").val()][$('#frecuencia_max').val()].valor,
			'ponderacion' : $('#ponderacion').val()
		},
		success: function (resp) {
			if(resp == 1){
				lanzaRespuesta(title_msj, resp, true);
			}else{
				lanzaRespuesta(title_msj, resp);
				$("#formato").modal('hide');
			}
		}
	});
}
</script>

