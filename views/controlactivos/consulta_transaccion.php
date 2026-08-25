<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\JqueryAsset;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\widgets\ActiveForm;
use yii\bootstrap\Modal;

use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Consulta_transaccion");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}


$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>->";print_r($actividad);print_r($fecha_inicio);die
// echo "<pre>->";print_r($_POST);
$botones_accion = '';
$CheckboxColumn = [];

// echo "<pre>";print_r($permisos);die;
// $botones_accion = '{view} ';

if(isset($permisos[10]))
	$botones_accion.='{delete}';

?>
<style type="text/css">
	body{
		overflow-x: hidden;
	}

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	#scroll-button-left{
		position: fixed;
		float: left;
		top:calc(100vh - 300px);
		padding: 8px !important;
		left: 50px;
		border-style: double;
		background-color: #F1F1F1;
		border-color: #F1F1F1;
		color: #000;
		z-index: 1;
		cursor: pointer;
	}

	#scroll-button-right{
		position: fixed;
		float: right;
		top: calc(100vh - 300px);
		padding: 8px !important;
		right: 50px;
		border-style: double;
		background-color: #F1F1F1;
		border-color: #F1F1F1;
		color: #000;
		z-index: 1;
		cursor: pointer;
	}

	#scroll-button-left:hover, #scroll-button-right:hover {
		border-style: double;
		background-color: #C1C1C1;
		border-color: #C1C1C1;
		color: #F1F1F1;
		opacity: 0.9;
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
?>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <!-- FILTRO PARA BUSQUEDA -->
                    <div class="panel panel-default">
                        <div class="filtros panel-body">
							<div class="col-md-12 col-xs-12">
								<div class="col-md-2 col-xs-6"><label><b>Rango fechas</b></label>
									<?php
										echo DatePicker::widget([
											'name' => 'fecha_inicio',
											'id' => 'fecha_inicio',
											'value' => isset($parametros['aux_fecha_inicio'])?$parametros['aux_fecha_inicio']:null,
											// 'pickerButton' => false,
											'removeButton' => false,
											// 'type' => DatePicker::TYPE_INPUT,
											'options' => ['placeholder' => 'Fecha inicio'],
											'language' => 'es',
											'readonly' => true,
											'pluginOptions' => [
												'format' => 'yyyy-mm-dd',
												'autoclose' => true,
												'startDate' => isset($fecha_inicio)?$fecha_inicio:null,
												'endDate' => isset($fecha_inicio)?$fecha_inicio:null,
											],
											'pluginEvents' => [
											   "changeDate" => "function(e) {
													if($('#fecha_inicio').val())
														$('#aux_fecha_inicio').val($('#fecha_inicio').val());
													else
														$('#aux_fecha_inicio').val('');
												}"
											]
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div> 

								<div class="col-md-2 col-xs-6"><label><br></label>
									<?php
										$hoy = isset($fecha_inicio)?$fecha_inicio:date('Y-m-d');
										$nuevafecha = strtotime ('+'.Yii::$app->params['limite_anios_generar_planmanto'].' year' , strtotime($hoy)); //Se añade un año mas
										$nuevafecha = date ('Y-m-d',$nuevafecha);
										echo DatePicker::widget([
											'name' => 'fecha_final',
											'id' => 'fecha_final',
											'value' => isset($parametros['aux_fecha_final'])?$parametros['aux_fecha_final']:null,
											// 'pickerButton' => false,
											'removeButton' => false,
											'options' => ['placeholder' => 'Fecha final'],
											'language' => 'es',
											'readonly' => true,
											'pluginOptions' => [
												'format' => 'yyyy-mm-dd',
												'autoclose' => true,
												// 'todayHighlight' => true,
												'autoWidget' => true,
												'startDate' => $hoy,
												'endDate' => $nuevafecha,
											],
											'pluginEvents' => [
											   "changeDate" => "function(e) {
													if($('#fecha_final').val())
														$('#aux_fecha_final').val($('#fecha_final').val());
													else
														$('#aux_fecha_final').val('');
												}"
											]
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
      
								<div class="col-md-4 col-xs-12 text-left"><label><b>activo</b></label>
									<?php
										$array = [];
										foreach ($vehiculos_empresa as $key => $value) {
											foreach ($value as $key1 => $value1) {
												if($key1 <> 'nombre')
												  $array[$value['nombre']] = $value1;  
											}
										}
										echo Select2::widget([
											'id' => 'lista_activos',
											'name' => 'lista_activos',
											'data' => $array,
											'value' => isset($parametros['aux_lista_activos'])?$parametros['aux_lista_activos']:null, 
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione ...',
											],
											'pluginOptions' => ['allowClear' => true],
											'pluginEvents' => [
											   "select2:select" => "function() {
													$('#aux_lista_activos').val(this.value);
													consultarActivosHijos(this.value);
												}",
											   "select2:unselect" => "function() {
													$('#aux_lista_activos').val('');
													$('#lista_activos_hijos').empty();
												}" 
											]
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>

								<div class="col-md-4 col-xs-12 text-left">
									<?php
										echo Html::label('Activo Hijo <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Debe seleccionar primero el activo"></span>','');

										echo Select2::widget([
											'id' => 'lista_activos_hijos',
											'name' => 'lista_activos_hijos',
											// 'data' => $array,
											// 'value' => isset($parametros['aux_lista_activos_hijos'])?$parametros['aux_lista_activos_hijos']:null, 
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione ...',
											],
											'pluginOptions' => ['allowClear' => true],
											'pluginEvents' => [
											   "select2:select" => "function() {
													$('#aux_lista_activos_hijos').val(this.value);
												}",
											   "select2:unselect" => "function() {
													$('#aux_lista_activos_hijos').val('');
												}" 
											]
										]);
									?>
								</div>

								<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
								<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

								<div class="col-md-4 col-xs-12 text-left"><label><b>Bodega</b></label>
									<?php
										echo Select2::widget([
											'id' => 'lista_bodegas',
											'name' => 'lista_bodegas',
											'data' => $array_bodegas,
											'value' => isset($parametros['aux_lista_bodegas'])?$parametros['aux_lista_bodegas']:null, 
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione ...',
											],
											'pluginOptions' => ['allowClear' => true],
											'pluginEvents' => [
											   "select2:select" => "function() {
													$('#aux_lista_bodegas').val(this.value);
												}",
											   "select2:unselect" => "function() {
													$('#aux_lista_bodegas').val('');
												}" 
											]
										]);
									?>
								</div>

								<div class="col-md-4 col-xs-12 text-left"><label><b>Criterio Cálculo</b></label>
									<?php
										echo Select2::widget([
											'id' => 'criterio_calculo',
											'name' => 'criterio_calculo',
											'data' => $array_criterios,
											'value' => isset($parametros['aux_criterio_calculo'])?$parametros['aux_criterio_calculo']:null, 
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione ...',
											],
											'pluginOptions' => ['allowClear' => true],
											'pluginEvents' => [
											   "select2:select" => "function() {
													$('#aux_criterio_calculo').val(this.value);
												}",
											   "select2:unselect" => "function() {
													$('#aux_criterio_calculo').val('');
												}" 
											]
										]);
									?>
								</div>

								<div class="col-md-12 col-xs-12 clearfix"><br/></div>
								<div class="col-md-12 col-xs-12 text-center">
									<input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
								</div>
							</div>
                        </div>
                    </div>

					<div class="panel-body" style="overflow:scroll-y">
						<span id="scroll-button-left" class="img-thumbnail glyphicon glyphicon-triangle-left" data-toggle="tooltip" data-placement="right" data-html="true" title="<label><small>Haga click para desplazarse a la izquierda</small></label>" aria-hidden="true"></span>
						<span id="scroll-button-right" class="img-thumbnail glyphicon glyphicon-triangle-right" data-toggle="tooltip" data-placement="left" data-html="true" title="<label><small>Haga click para desplazarse a la derecha</small></label>"  aria-hidden="true"></span>

						<?php
							$campos_no_mostrar = array('id_detalle_transaccion', 'id_estructura_activo', 'marca_inicial','marca_remanofactura','calidad_repuesto_inicial', 'fecha_transaccion');
							$searchAttributes = [];
							$searchModel = [];
							$searchColumns = [];

							ActiveForm::begin(['action' => 'index.php?r=controlactivos/consultas_transaccio', 'id' => 'formulario', 'method' => 'get',]);
								if(isset($items[0])){
									foreach ($items[0] as $key => $value) {
										$searchAttributes[]=$key;
									}

									foreach ($searchAttributes as $searchAttribute) {
										$filterName = $searchAttribute;
										$filterValue = Yii::$app->request->getQueryParam($filterName, '');
										$searchModel[$searchAttribute] = $filterValue;

										$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
										if($searchAttribute == 'fecha_vencimiento'){
											$filer = DatePicker::widget([
													'name' => $searchAttribute,
													'type' => DatePicker::TYPE_INPUT,
													'options' => ['placeholder' => 'Seleccione fecha ...'],
													'value' => $filterValue,
													'language' => 'es',
													'pluginOptions' => [
														'format' => 'yyyy-mm-dd',
														'autoclose' => true,
														'todayHighlight' => true,
														'autoWidget' => true,
													],
													'pluginEvents' => [
													   "changeDate" => "function(e) {
															// location.reload();
														}",
													   "clearDate" => "function(e) {
															// location.reload();
														}",
													]
												]);
										} 

										if(!in_array($searchAttribute, $campos_no_mostrar)){
											if($searchAttribute == 'alerta'){
												$searchColumns[] = [
													'attribute' => $searchAttribute,
													// 'filter' => $filer,
													'format' => 'raw',
													'value' =>  function ($model) {
														$texto = $model['alerta'] == 'red'?'Critica':'Alta';
														return '<div style="background:'.$model['alerta'].'; color:'.$model['alerta'].'">'.$texto.'</div>';
													},
													'headerOptions' => ['style' => 'white-space: normal'],
												];
											}else{
												$searchColumns[] = [
													'attribute' => $searchAttribute,
													'filter' => $filer,
													'value' => $searchAttribute,
													'headerOptions' => ['style' => 'white-space: normal;'],
												];
											}
										}
										
										$items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
											return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
										});
									}
								}

								echo '<input id="aux_lista_activos" name="aux_lista_activos" value="'.(isset($parametros['aux_lista_activos'])?$parametros['aux_lista_activos']:null).'" type="hidden">';
								echo '<input id="aux_lista_activos_hijos" name="aux_lista_activos_hijos" value="'.(isset($parametros['aux_lista_activos_hijos'])?$parametros['aux_lista_activos_hijos']:null).'" type="hidden">';
								echo '<input id="aux_lista_bodegas" name="aux_lista_bodegas" value="'.(isset($parametros['aux_lista_bodegas'])?$parametros['aux_lista_bodegas']:null).'" type="hidden">';
								echo '<input id="aux_fecha_inicio" name="aux_fecha_inicio" value="'.(isset($parametros['aux_fecha_inicio'])?$parametros['aux_fecha_inicio']:null).'" type="hidden">';
								echo '<input id="aux_fecha_final" name="aux_fecha_final" value="'.(isset($parametros['aux_fecha_final'])?$parametros['aux_fecha_final']:null).'" type="hidden">';
								echo '<input id="aux_criterio_calculo" name="aux_criterio_calculo" value="'.(isset($parametros['aux_criterio_calculo'])?$parametros['aux_criterio_calculo']:null).'" type="hidden">';

							ActiveForm::end();

							$nombre_archivo = 'CONSULTA TRANSACCIONES '.date('Y-m-d');
							echo GridView::widget([
								'dataProvider' => new ArrayDataProvider([
									'allModels' => $items,
									'sort' => [
										'attributes' => $searchAttributes,
									],
									'pagination' => [
										'pageSize' => 100,
									],
								]),
								'filterModel' => $searchModel,
								'options' => ['id'=> 'tabla_tareas', 'style' => 'width: 100%;font-size:'.Yii::$app->params['tamanio_letra_tabla']],
								'columns' => array_merge(
									$searchColumns, [
									[
										'class' => 'yii\grid\ActionColumn',
										'contentOptions'=>[ 'style'=>'width: 5%;font-size:14px !important;'],
										'template' => $botones_accion,
										'buttons' => [
											'view' => function ($url, $model) {
												if($model['id_detalle_transaccion']){
													return 
													Html::button("<span class='glyphicon glyphicon-eye-open'></span>",
														[
														'id' => $key,
														'class'=>'text-black',
														'onclick' => "verDocumento(".$model['id_detalle_transaccion'].")",
														'data-toggle'=>'tooltip',
														'data-placement'=>'left',
														"data-html" => "true", 
														'title' => '<label> Ver Transacción</label>', 
														'style' => 'border:0; background:transparent',
													]);
												}else{
													return null;
												}
											},
										]
									],
								]),
								'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
								// 'pjax' => true,
								'panel' => [
									'beforeOptions' => ['class'=>'kv-panel-before'],
									'footer' => true,
									'heading' => false,
								],
								'toolbar' =>  [
									// '{toggleData}',
									'{export}',
									// Html::button('<i class="glyphicon glyphicon-export"></i> EXPORTAR TODO', ['type' => 'button', 'title' => 'exportar todo a excel', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()'])
								],
								'panelBeforeTemplate' => '
									<div class="pull-left" style="padding-top: 10px">
										{summary}    
									 </div>
									 <div class="pull-right">
										 <div class="btn-toolbar kv-grid-toolbar" role="toolbar">
											 {toolbar}
										 </div>    
									 </div>
									 {before}
									 <div class="clearfix"></div>',
								'panelTemplate' => '{panelBefore}{items}{pager}',
								'exportContainer' => ['class' => 'btn-group-sm'],
								'exportConfig' => [
									GridView::HTML => ['label' => 'HTML', 'filename' => $nombre_archivo],
									GridView::TEXT  => ['label' => 'Text', 'filename' => $nombre_archivo],
									GridView::EXCEL => ['label' => 'Excel','filename' => $nombre_archivo
									],
									// GridView::PDF => ['label' => 'PDF'],
								],
								'export' => [
									'showConfirmAlert' => false,
									'label' => 'Exportar',
									'fontAwesome' => false
								],
								'condensed' => true,
								'bordered' => true,
								'striped' => true,
								'responsive'=>true,
								// // 'floatHeader'=>true,
								'persistResize'=>false,
								'responsiveWrap' => false,
							]);
						?>
					</div>
					<br>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var title = '<label>Consulta transacciones</label>';
    $(document).ready(function(){
		// Si hay un consulta cargar la lista activo hijo
		if($('#aux_lista_activos_hijos').val() || $('#lista_activos').val()){
			consultarActivosHijos($('#lista_activos').val());
		}

        $('#consultar').click(function () {
            var $btn = $(this).button('loading');
            var data = [];

            if(!$('#lista_activos').val()){
				data['success'] = 0;
                data['msg'] = '<label>seleccione el activo a buscar</label>';
                lanzaRespuesta(title, data);
                $btn.button('reset');
                return false;
            }


            var validar = 'N';
            $(".krajee-datepicker").each(function() {
                if($(this).val())validar = 'S';
            });

            if(validar == 'N'){
				data['success'] = 0;
                data['msg'] = '<label>Digite la fecha a buscar</label>';
                lanzaRespuesta(title, data);
                $btn.button('reset');
                return false;
            }
            $("#formulario").submit();
        });

        // Evento cuando se presiona el botón de scroll hacia izquierda
        $('#scroll-button-left').mousedown(function() {
            scrollInterval = setInterval(FscrollLeft, 50);
        });

        // Evento cuando se suelta el botón de scroll hacia derecha
        $('#scroll-button-left').mouseup(function() {
            clearInterval(scrollInterval);
        });

		// Oculta el tooltip después de 2 segundos, despues que se ponga el puntero encima del boton
		$("#scroll-button-left").hover(function() {
			setTimeout(function(){
				$("#scroll-button-left").tooltip('hide'); 
			}, 1500);
		});

        // Evento cuando se presiona el botón de scroll
        $('#scroll-button-right').mousedown(function() {
            scrollInterval = setInterval(FscrollRight, 50);
        });

        // Evento cuando se suelta el botón de scroll
        $('#scroll-button-right').mouseup(function() {
            clearInterval(scrollInterval);
        });

		// Oculta el tooltip después de 2 segundos, despues que se ponga el puntero encima del boton
		$("#scroll-button-right").hover(function() {
			setTimeout(function(){
				$("#scroll-button-right").tooltip('hide'); 
			}, 1500);
		});
	});

	// Función para hacer scroll hacia arriba
	function FscrollLeft() {
		$('#tabla_tareas-container').animate({ scrollLeft: '-=30' }, 10);
		// $("#tabla_tareas-container").scrollLeft($("#tabla_tareas-container").scrollLeft() - 50); // Cambia 50 a la cantidad que desees
	}

	// Función para hacer scroll hacia abajo
	function FscrollRight() {
		$('#tabla_tareas-container').animate({ scrollLeft: '+=30' }, 50);
		// $("#tabla_tareas-container").scrollLeft($("#tabla_tareas-container").scrollLeft() + 50); // Cambia 50 a la cantidad que desees
	}

	function consultarActivosHijos(id_activo){
		// Consultar información variable control para realizar validaciones
		valor_minimo = 0;valor_maximo=0;
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=controlactivos%2Fconsultanodoshijos'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'id_activo': id_activo},
			success: function (resp) {			
				// console.log('resp : ', resp);
				$("#lista_activos_hijos").empty();
				if(resp.success == 1){
					// Cargar la lista activo hijo
					$.each(resp.msg, function(key, value) {
						if(value.placa)
							string_option = value.codigo+' - '+value.placa+' - '+value.nombre;
						else
							string_option = value.codigo+' - '+value.nombre;
						
						$("#lista_activos_hijos").append(new Option(string_option, value.id_activo));
					});

					// Poner la selección en la lista activo hijo
					if($('#aux_lista_activos_hijos').val()){
						$("#lista_activos_hijos").val($('#aux_lista_activos_hijos').val()).trigger('change');
					}else{
						$("#lista_activos_hijos").val('').trigger('change');
					}
				} else {
					var data = [];
					data['success'] = 0;
					data['msg'] = '<label>No se puede consultar los activos hijos<br/><small class = "text-danger"><em><b>Consulte con el administrador del sistema</b></em></small></label>';
					lanzaRespuesta(title, data);
				}
			}
		});
	}

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="transacciones" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>