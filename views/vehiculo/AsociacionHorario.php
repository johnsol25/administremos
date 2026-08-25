<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
// use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
// use yii\web\JqueryAsset;
// use yii\web\JsExpression;

use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\grid\GridView;
// use app\models\Consultas;
use kartik\widgets\DatePicker;
use yii\data\ArrayDataProvider;

use yii\widgets\Pjax;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista form-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

$botones_accion = '{view} ';
if(isset($permisos[3])){
	$botones_accion.='{update} ';
}

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$fondo_dia_domingo = 'background: red;color:white;padding: 2px 5px;';
$fondo_dia_festivo = 'background: #f9a300;color:white;padding: 2px 5px;';

Yii::$app->params['array_subproceso'] = $array_subproceso;
?>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	#vistaAmpliada .modal-dialog {
		width: auto;
		max-width: 95%;
		font-size: 5px;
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
                <div class="panel-body" style="min-height: 500px;">
					<div class='col-md-12 col-xs-12 text-left'>
						<small>
							<?php
								if(isset($permisos[3])){
									echo Html::a('<i class="glyphicon glyphicon-pencil"></i> Edición turnos asignados', ['verhorariosasignadosgactivos', 'id' =>'%'], 
										[
											'class' => 'btn btn-default',
											'data-toggle' => 'tooltip',
											'data-placement' => 'right',
											'data-html' => 'true',
											'title' => '<label>Edición de los turnos asociados a los empleados</label>',
										]);
								}
							?>
						</small>
					</div>
					
					<div class='col-md-12 col-xs-12 clearfix'></div><div class='col-md-12 col-xs-12 clearfix'></div>
					<div class='col-md-12 col-xs-12 clearfix'></div><div class='col-md-12 col-xs-12 clearfix'></div>
					<div class='col-md-12 col-xs-12 clearfix'></div><div class='col-md-12 col-xs-12 clearfix'></div>

					<div class='col-md-12 col-xs-12'>
						<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
							<div class="panel panel-default">
								<div class="panel-heading" role="tab" id="headingOne">
									<h4 class="panel-title">
										<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Horario</a>
									</h4>
								</div>
								<div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
									<div class="panel-body">
										<div class="col-md-12 col-xs-12">
											<?php
												echo Yii::$app->controller->renderPartial('creacionHorarios', array(
													'accion' => 'c',
													'array_turno' => $array_turno,
													'array_diasfestivos' => $array_diasfestivos,
													'permisos' => $permisos,
												));
											?>
										</div>
									</div>
								</div>
							</div>

							<div class="panel panel-default">
								<div class="panel-heading" role="tab" id="headingTwo">
									<h4 class="panel-title">
										<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Empleados</a>
									</h4>
								</div>
								<div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
									<div class="panel-body">
										<div class="row">
											<div class="row col-xs-12">
												<div class="col-md-1 col-xs-12 text-left">
													<label><b>Subproceso</b></label>
												</div>
												<div class="col-md-6 col-xs-12 text-left">
													<?php
														echo Select2::widget([
															'id' => 'subproceso',
															'name' => 'subproceso',
															'size' => Select2::SMALL,
															'language' => 'es',
															'data' => $array_subproceso,
															'value' => null,
															'options' => [
																'placeholder' => 'Seleccione ...',
															],
															'pluginOptions' => [
																'allowClear' => true,
															],
															'pluginEvents' => [
															   "select2:select" => "function() {}",
															   "select2:unselect" => "function() {}" 
															]
														]);
													?>
												</div>
												<div class="col-md-5 col-xs-12 text-left">
													<small><button id="asociarsubproceso" type="button" class="btn btn-xs btn-primary"><label>Asociar a empleados</label></button></small>
												</div>
											</div>

											<div class="col-md-12 col-xs-12"><hr/></div>

											<div class="table-responsive col-md-12 col-xs-12">
												<?php
													$campos_no_mostrar = array('id_empleado');
													$searchAttributes = [];
													$searchModel = [];
													$searchColumns = [];
													// echo "<pre>";print_r($empleados);die;
													ActiveForm::begin(['action' => '', 'id' => 'empleados', 'method' => 'get',]);
														if(isset($empleados[0])){
															foreach ($empleados[0] as $key => $value) {
																$searchAttributes[]=$key;
															}

															foreach ($searchAttributes as $searchAttribute) {
																$filterName = $searchAttribute;
																$filterValue = Yii::$app->request->getQueryParam($filterName, '');
																$searchModel[$searchAttribute] = $filterValue;

																$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';

																if(!in_array($searchAttribute, $campos_no_mostrar)){
																	$searchColumns[] = [
																		'attribute' => $searchAttribute,
																		'filter' => $filer,
																		'value' => $searchAttribute,
																		'headerOptions' => ['style' => 'width: 150px !important;white-space: normal;'],
																		'contentOptions'=>[ 'style'=>'width: 150px !important;'],
																	];
																}
																
																$empleados = array_filter($empleados, function($item) use (&$filterValue, &$searchAttribute) {
																	return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
																});
															}
														}
													ActiveForm::end();
													$nombre_archivo = 'EMPLEADOS CREADOS';

													\yii\widgets\Pjax::begin(['id' => 'table-empleados']);
													echo GridView::widget([
														'dataProvider' => new ArrayDataProvider([
															'allModels' => $empleados,
															'sort' => [
																'attributes' => $searchAttributes,
															],
															'pagination' => [
																'pageSize' => 10,
															],
														]),
														'filterModel' => $searchModel,
														'options' => ['id'=> 'tabla_empleados', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
														'columns' => array_merge(
															$searchColumns, [
															[
																'label'=>'Subproceso',
																'vAlign'=>'middle', 
																'hAlign' => 'center',
																'headerOptions' => ['style' => 'font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important; text-transform: '.Yii::$app->params['tipo_letra'].' !important;width: 50px !important;'],
																'contentOptions'=>[ 'style'=>'width: 50px !important;'], 
																'format' => 'raw',
																'value' => function ($model) {
																	// echo "<pre>";print_r($model);
																	return Select2::widget([
																		'id' => 'id_subproceso-'.$model['id_empleado'],
																		'name' => 'id_subproceso-'.$model['id_empleado'],
																		'data' => Yii::$app->params['array_subproceso'],
																		'options' => [
																			'placeholder' => 'Seleccione Subproceso ...',
																			'multiple' => false,
																			'data-id' => $model['id_empleado'],
																		],
																		'pluginOptions' => [
																			'allowClear' => true,
																		],
																		'pluginEvents' => [
																		   "select2:select" => "function() {
																			   if(!$('#chk_'+$(this).context.attributes['data-id'].value).prop('checked')){
																					var data = [];
																					data['success'] = 0;
																					data['msg'] = '<label>Este empleado no ha sido seleccionado</label>';
																					$(this).val(null).trigger('change');
																					lanzaRespuesta(title_msj, data);return false;
																			   }
																		   }",
																		   "select2:unselect" => "function() {
																		   }" 
																		]
																	]);
																}
															],
															[
																'class' => 'yii\grid\ActionColumn',
																'contentOptions'=>[ 'style'=>'width: 4%;font-size:14px !important;'],
																'template' => $botones_accion,
																'buttons' => [
																	'view' => function ($url, $model) {
																		$url = str_replace('view','verhorariosasignadosgactivos',$url);
																		$url = explode('&id=',$url);
																		$url = $url[0].'&id='.$model['id_empleado'];
																		return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', $url, 
																		[
																			'data-toggle' => 'tooltip',
																			'data-placement' => 'left',
																			'data-html' => 'true',
																			'title' => '<label>Ver Horarios</label>', 
																			'style' => 'border:0; background:transparent',	
																		]);
																	},
																	'update' => function ($url, $model) {
																		$url = str_replace('update','verhorariosasignadosgactivos',$url);
																		$url = explode('&id=',$url);
																		$url = $url[0].'&id='.$model['id_empleado'];
																		return Html::a('<span class="glyphicon glyphicon-pencil"></span>', $url, 
																		[
																			'data-toggle' => 'tooltip',
																			'data-placement' => 'left',
																			'data-html' => 'true',
																			'title' => '<label>Editar Horarios</label>', 
																			'style' => 'border:0; background:transparent',
																		]);
																	},
																],
															],
															[
																'class' => '\kartik\grid\CheckboxColumn',
																'headerOptions'=>[ 'style'=>'width: 10px; !important;'],
																'contentOptions'=>[ 'style'=>'width: 10px; !important;'],
																'checkboxOptions'=>function ($model, $key, $index){
																	return [
																		'id'=>"chk_$model[id_empleado]", 
																		'data-model'=> $model,
																		'data-toggle'=> 'tooltip',
																		'data-placement'=> 'left',
																		'data-html' => 'true',
																		'title' => '<label>Marcar Empleado</label>', 													
																		'onclick' => 'Fmarcar(this)',
																	];
																},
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
															// // '{toggleData}',
															// '{export}',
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
														// 'floatHeader'=>true,
														'persistResize'=>false,
														'responsiveWrap' => false,
													]);
													\yii\widgets\Pjax::end();
												?>
											</div>

											<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
											<div class="col-md-12 col-xs-12 alert alert-info">
												<h4><span class="label label-primary" style="display: block;position: relative;top: -13px;">RESUMEN SELECCIÓN</span></h4>
												<div id = "selecciones" style="position: relative; top: -15px;">
													<label id="labelTaxonomia" style="color:#000"></label>
													<div class="col-md-12 col-xs-12 clearfix"></div>
													<ul class="list-group" style="font-size:0.8em"></ul>
												</div>
												<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
												<div class="col-md-12 col-xs-12 text-right">
													<button type="button" class="btn btn-xs btn-danger" onclick="borrar('selection_all', 2)">Eliminar Asignaciones</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class='col-md-12 col-xs-12 text-right'><br/>
						<small><button id="guardar" type="button" class="btn btn-primary">Guardar Horario Empleados</button></small>
					</div>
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
        'id' => 'vistaAmpliada',
        'header' => '<h4><label>Horario Asignado</label></h4>',
        'footer' => '',
		'size'=>'modal-lg',
    ]);
		echo "<div id='ModalContent' class='text-center' style='overflow: auto; max-height: 480px; min-height: 480px'></div>";
    Modal::end();

    Modal::begin([
        'header'=>'<h4><label>Horario Asignados</label></h4>',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
    Modal::end();
?>
<script type="text/javascript">
    var title_msj  = '<label>ASIGNACIÓN TURNOS - EMPLEADOS</label>';
	var array_proceso = <?php echo json_encode($array_proceso, JSON_FORCE_OBJECT)?>;
	var array_guardados = [];
    $(document).ready(function() {
		$('#asociarsubproceso').click(function () {
			var data = [];
			if(!$('#subproceso').val()){
				data['success'] = 0;
				data['msg'] = '<label>Elija el subproceso para asociar a los empleados seleccionados</label>';
				lanzaRespuesta(title_msj, data);
				return false;
			}

			var marcados = 'N';
			$("#tabla_empleados-container table tbody input:checkbox:checked").each(function (index) {
				marcados = 'S';
			});
			if(marcados == 'N'){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione por lo menos un empleado para asociar el subproceso</label>';
				lanzaRespuesta(title_msj, data);
								   
				return false;
			}

            $("#tabla_empleados-container table tbody input:checkbox").each(function (index) {
                if($(this).prop('checked')){
					obj = $.parseJSON($(this).attr('data-model'));
					$('#id_subproceso-'+obj.id_empleado).val($('#subproceso').val()).trigger('change');
                }
            });
		});

		$('#proceso').change(function () {
			console.log(array_proceso[$(this).val()].subproceso)
			$('#subproceso').find('option').remove().end()
			$.each(array_proceso[$(this).val()].subproceso, function(index, value ) {
				$('#subproceso').append(new Option(value, index))
			});
			$('#subproceso').val(null).trigger('change');
		});

        $('#guardar').click(function () {
			$('#loading').removeClass('hide');
			var $btn = $(this).button('loading');
			var data = [];
			if(!cronograma.length){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione el horario que desea asignar al empleado</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				$('#headingOne a.collapsed').click();
				lanzaRespuesta(title_msj, data);return false;
			}

			if(!$('#selecciones ul li').html() && array_guardados.length == 0){
				data['success'] = 0;
				data['msg'] = '<label>Haga selecciones para guardar</label>';
				$btn.button('reset');
				$('#loading').addClass('hide');
				$('#headingTwo a.collapsed').click();
				lanzaRespuesta(title_msj, data);return false;
			}

			setTimeout(function(){realizarGuardado($btn);}, 1);
        });
    });

    // Se marcan opciones al realizar eventos sobre la tabla
    $(document).on('ready pjax:end', function(event) {
        $("input[name='selection_all']").attr('onclick', 'FTodos()');
        $("#selecciones ul div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#chk_"+id).prop('checked', true);
            $('#tabla_empleados-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#chk_'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });

		$('[data-toggle="tooltip"]').tooltip();
    })

	function realizarGuardado($btn){
		var array_empleados = [];
		$("#selecciones ul div").each(function (index) {
			array_empleados[array_empleados.length] = this.id.replace('Selec-','');
		});

		var array_subproceso_empleados = {};
		$("#tabla_empleados-container table tbody input:checkbox").each(function (index) {
			obj = $.parseJSON($(this).attr('data-model'));
			if($('#id_subproceso-'+obj.id_empleado).val()){
				array_subproceso_empleados[obj.id_empleado] = $('#id_subproceso-'+obj.id_empleado).val();
			}
		});

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fguardadoasignacionhorario_empleadogactivos'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {
				'turnos_asociados': JSON.stringify(turnos_asociados), 
				'horario': JSON.stringify(horario_final), 
				'empleados': JSON.stringify(array_empleados),
				'subproceso_empleados': JSON.stringify(array_subproceso_empleados),
			},
			success: function (resp) {
				console.log('resp', resp['success']);
				if(resp['success'] == 2){
					lanzaRespuesta(title_msj, resp);
					$("#BtnCerrar").attr('onclick', 'location.reload()');
				}
				else{
					lanzaRespuesta(title_msj, resp);
				}
				$('#loading').addClass('hide');
				$btn.button('reset');				
			}
		});
	}

    function FTodos(){
        if($("input[name='selection_all']").prop('checked')) {
            $("#tabla_empleados-container table tbody input:checkbox").each(function (index) {
                obj = $.parseJSON($(this).attr('data-model'));
                if(!$('#Selec-'+obj['id_empleado']).html()){
                    $('.list-group').append('<div id="Selec-'+obj['id_empleado']+'" name="Selec-'+obj['id_empleado']+'" class="col-md-4 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrar('+obj['id_empleado']+', 1)"></span> <label>'+obj['nombre']+' '+obj['apellido']+'</label></li></div>');
                }
            });
        }else {
            borrar(this, 2);
        }
    }

    function Fmarcar(obj) {
        data = $.parseJSON($(obj).attr('data-model'));
        if ($(obj).prop('checked')) {
            $('.list-group').append('<div id="Selec-'+data['id_empleado']+'" name="Selec-'+data['id_empleado']+'" class="col-md-4 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrar('+data['id_empleado']+', 1)"></span> <label>'+data['nombre']+' '+data['apellido']+'</label></li></div>');
        }else {
            borrar(data['id_empleado'], 1);
        }
    }

    function asignaciones(){
        // console.log(array_guardados);
        validar = 1;
        $("#selecciones ul div").each(function (index) {
            if(jQuery.inArray(this.id.replace('Selec-',''), array_guardados) == -1) {
                validar = 0;
            }
        });

        if(validar == 0){
            lanzaConfirmacion('<label>Quitar activo</label>','<label><b>Al cambiar de nodo en el árbol, las asignaciones sin guardar se perderan.</b><em>¿Desea realizar el cambio?</em></label>', "quitar_asignadas()");
            $("#BtnCerrar").attr('onclick', 'fcerrar()');
            $("#BtnCerrar").html('Cancelar');
        }else{
        }
    }

    function fcerrar(){
        $("#arbol").jstree().deselect_all(true);
        $('#arbol').jstree(true).select_node(id_select_ant);
        $('#myModal').modal('hide');
    }

    function quitar_asignadas(){
        borrar('selection_all', 2);
        $('#myModal').modal('hide');
    }

    var id_borrar = '';
    function borrar(obj, valor){
        if(!$('#selecciones ul').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion(title_msj, '<label>Realmente desea eliminar éste empleado</label>', 'eliminar(1)');
            $('#chk_'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar estos empleados</label>', 'eliminar(2)');
            $(obj).prop('checked', true);
            $("#BtnCerrar").attr('onclick', 'marcarTodas()');
        }        
    }

    function eliminar(valor){
        if(valor == 1){
            $('#tabla_empleados-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#chk_'+id_borrar).val()){
                    $(this).removeClass('danger');
                }
            });

            $('#chk_'+id_borrar).prop('checked', false);
            $('#Selec-'+id_borrar).remove();

            id_borrar = '';
            $('#myModal').modal('hide');
        }
        if(valor == 2){
            $("#tabla_empleados-container table tbody input:checkbox").each(function (index) {
                obj = $.parseJSON($(this).attr('data-model'));
                $('#chk_'+obj['id_empleado']).prop('checked', false);
                $('#Selec-'+obj['id_empleado']).remove();
            });

            $('#tabla_empleados-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("input[name=selection_all]").prop('checked', false);
    }

    function marcarTodas(tabla){
        $("input[name='selection_all']").prop('checked', true);
        $("#selecciones ul div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#chk_"+id).prop('checked', true);
            $('#tabla_empleados-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#chk_'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });
    }
</script>