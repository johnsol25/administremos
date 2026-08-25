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
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Consulta_inspecciones");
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

// echo "<pre>";print_r($permisos);die;
$botones_accion = '{view} ';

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
</style>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?> - Lista Inspecciones</label></h4></div>
                <div class="panel-body">
                    <!-- FILTRO PARA BUSQUEDA -->
                    <div class="panel panel-default">
                        <div class="filtros panel-body">
                            <div class="col-md-12">
								<div class="col-md-2"><label><b>Rango fechas</b></label>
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

								<div class="col-md-2"><label><br></label>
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

                                <div class="col-md-3 text-left"><label><b>Activo</b></label>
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
													$('#lista_activos_hijos').empty();
													$('#aux_lista_activos').val('');
                                                }" 
                                            ]
                                        ]);
                                    ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-3 text-left">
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

								<div class="col-md-2 text-right"><br/>
									<input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
								</div>
							</div>
                        </div>
                    </div>

					<div class="panel-body" style="overflow:scroll-y">
						<?php
							$campos_no_mostrar = array('id_estructura_activo', 'marca_inicial','marca_remanofactura','calidad_repuesto_inicial');
							$searchAttributes = [];
							$searchModel = [];
							$searchColumns = [];

							ActiveForm::begin(['action' => 'index.php?r=controlactivos/consulta_inspecciones', 'id' => 'formulario', 'method' => 'get',]);
								if(isset($items[0])){
									foreach ($items[0] as $key => $value) {
										$searchAttributes[]=$key;
									}

									foreach ($searchAttributes as $searchAttribute) {
										$filterName = $searchAttribute;
										$filterValue = Yii::$app->request->getQueryParam($filterName, '');
										$searchModel[$searchAttribute] = $filterValue;

										$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
										if($searchAttribute == 'fecha_inspeccion'){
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
											$searchColumns[] = [
												'attribute' => $searchAttribute,
												'filter' => $filer,
												'value' => $searchAttribute,
												'headerOptions' => ['style' => 'white-space: normal;'],
											];
										}
										
										$items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
											return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
										});
									}
								}
								
								echo '<input id="aux_lista_activos" name="aux_lista_activos" value="'.(isset($parametros['aux_lista_activos'])?$parametros['aux_lista_activos']:null).'" type="hidden">';
								echo '<input id="aux_lista_activos_hijos" name="aux_lista_activos_hijos" value="'.(isset($parametros['aux_lista_activos_hijos'])?$parametros['aux_lista_activos_hijos']:null).'" type="hidden">';
								echo '<input id="aux_fecha_inicio" name="aux_fecha_inicio" value="'.(isset($parametros['aux_fecha_inicio'])?$parametros['aux_fecha_inicio']:null).'" type="hidden">';
								echo '<input id="aux_fecha_final" name="aux_fecha_final" value="'.(isset($parametros['aux_fecha_final'])?$parametros['aux_fecha_final']:null).'" type="hidden">';
							ActiveForm::end();

							$nombre_archivo = 'CONSULTA INSPECCIONES '.date('Y-m-d');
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
?>
<script type="text/javascript">
    var title = '<label>Consulta Inspecciones</label>';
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
                data['msg'] = '<label>Digite las fecha a buscar</label>';
                lanzaRespuesta(title, data);
                $btn.button('reset');
                return false;
            }
            $("#formulario").submit();
        });
    });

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
			}
		});
	}

	function descargaExcel(){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="modulo" value="inspecciones" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
	}
</script>