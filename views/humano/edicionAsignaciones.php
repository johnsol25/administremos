<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\grid\GridView;

/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista edicionAsignacion");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
Yii::$app->params['politica_manto'] = $array_politica_manto;
// Yii::$app->params['tareas'] = $array_tareas;

// echo "<pre>";print_r($searchModelActivo);
// echo "<pre>";print_r($dataProviderActivo);
// echo "<pre>";print_r($array_politica_manto);die;

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }
    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    input {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    select option, #selecciones li {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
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
                    <?= Html::a(
						'<span class="glyphicon glyphicon-file" aria-hidden="true"></span> NUEVA ASOCIACION EMPLEADOS - TAREAS', 
						['asociaciontareatecnico'],
						[
							'class' => 'btn btn-default',
							'data' => [
								'method' => 'post',
								'params' => [
									'id_cargo' => $id_cargo,
								],
							],
						]
					) ?>
                    <div class="col-md-12 clearfix"><br/></div>
					<?php if(isset($id_tarea) && !empty($id_tarea)){?>
						<p><label>tarea <em>"<?=$nombre?>"</em></label></p>
						<div class="col-md-12 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
							<label><h5><b>lista empleados</b></h5></label>
							<?php
								\yii\widgets\Pjax::begin([
									'id' => 'table_activo', 
									'enablePushState' => false, 
									'enableReplaceState' => false, 
									'timeout' => false,
								]);
								
								echo GridView::widget([
									'dataProvider' => $dataProviderActivo,
									'filterModel' => $searchModelActivo,
									'options' => ['id'=> 'tabla_activos', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
									'columns' => [
										[
											'attribute' => 'codigo',
											'contentOptions'=>[ 'style'=>'width: 10%;'],
									    ],
										'nombre',
										'apellido',
										[
											'class' => '\kartik\grid\CheckboxColumn',
											'options' => ['class'=> '' , 'style' =>''],
											'checkboxOptions'=>function ($model, $key, $index){
												return [
													'id'=>"chk_".$model['id_empleado'], 
													'data-label'=> TRIM($model['nombre']).' '.TRIM($model['apellido']),
													'onclick' => 'FmarcarActivo(this)',
													'data-toggle'=>'tooltip',
													'data-placement'=>'left',
													'data-html'=>'true',
													'title' => '<label>MARCAR EMPLEADO</label>',
												];
											},
										],
									],
								]);
								\yii\widgets\Pjax::end();
							?>
						</div>
					<?php }?>
					<?php if(isset($id_activo) && !empty($id_activo)){?>
						<p><label>empleado <em>"<?=$nombre?>"</em></label></p>
						<div class="col-md-12 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
							<label><h5><b>lista tareas</b></h5></label>
							<?php
								\yii\widgets\Pjax::begin([
									'id' => 'table_tarea', 
									'enablePushState' => false, 
									'enableReplaceState' => false, 
									'timeout' => false,
								]);

								echo GridView::widget([
									'dataProvider' => $dataProviderTarea,
									'filterModel' => $searchModelTarea,
									'options' => ['id'=> 'tabla_tareas', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
									'columns' => [
                                        [
                                            'label'=>'id tarea', 
                                            'attribute'=>'id_tarea_teorica',
                                            'vAlign'=>'middle',
                                            'contentOptions'=>['class' => 'text-center', 'style'=>'width: 5%;'],
                                        ],
                                        [
                                            'label'=>'tarea', 
                                            'attribute'=>'complemento',
                                            'vAlign'=>'middle',
                                            'contentOptions'=>[ 'style'=>'width: 55%;'],
                                        ],
                                        [
                                            'attribute'=>'agrupador_tareas',
                                            'vAlign'=>'middle',
                                            'contentOptions'=>[ 'style'=>'width: 30%;'],
                                        ],
										[
											'class' => '\kartik\grid\CheckboxColumn',
											'options' => ['class'=> '' , 'style' =>'width: 1%;'],
											'checkboxOptions'=>function ($model, $key, $index){
												return [
													'id'=>"chk_".$model['id_tarea_teorica'], 
													'data-label' => $model['complemento'],
													'onclick' => 'FmarcarTarea(this)',
													'data-toggle'=>'tooltip',
													'data-placement'=>'left',
													'data-html'=>'true',
													'title' => '<label>MARCAR TAREA</label>',
												];
											},
										],
									],
								]);
								\yii\widgets\Pjax::end();
							?>
						</div>
					<?php }
					
					if(isset($id_tarea)){
						$cols_tarea = 'col-md-12 col-xs-12 clearfix';
						$cols_activo = 'col-md-6 col-xs-12 clearfix';
						$width_tarea = 'col-md-6 col-xs-12 clearfix';
						$width_activo = 'col-md-6 col-xs-12 clearfix';
					}
					
					if(isset($id_activo)){
						$cols_tarea = 'col-md-6 col-xs-12 clearfix';
						$cols_activo = 'col-md-12 col-xs-12 clearfix';
						$width_tarea = 'col-md-8 col-xs-12 clearfix';
						$width_activo = 'col-md-4 col-xs-12 clearfix';
					}
					?>
					
                    <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                    <div class="col-md-12 col-xs-12 alert alert-info">
                        <h4><span class="label label-primary" style="display: block;position: relative;top: -13px;">RESUMEN SELECCIÓN</span></h4>
                        <div id = "selecciones" style="position: relative; top: -15px;">
                            <div class="<?=$width_tarea?>">
                                <label id="labelTaxonomia" style="color:#000">TAREAS</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-tarea" style="font-size:0.8em">
									<?php if(isset($id_tarea)){?>
										<div id='Selec-chk_<?=$id_tarea?>' name='Selec-chk_<?=$id_tarea?>' class="<?=$cols_tarea?>">
											<li class="list-group-item"><?=$nombre?></li>
										</div>
									<?php }?>
								</ul>
                            </div>						
                            <div class="<?=$width_activo?>">
                                <label id="labelTaxonomia" style="color:#000">EMPLEADOS</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-activo" style="font-size:0.8em">
									<?php if(isset($id_activo)){?>
										<div id="Selec-chk_<?=$id_activo?>" name="Selec-chk_<?=$id_activo?>" class="<?=$cols_activo?>">
											<li class="list-group-item"><?=$nombre?></li>
										</div>
									<?php }?>
								</ul> 
                            </div>
                        </div>
                        <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                        <div class="col-md-12 col-xs-12 text-right">
                            <button type="button" class="btn btn-danger" onclick="borrar()">Eliminar Asignaciones</button> <button id="guardar" type="button" class="btn btn-primary">Guardar</button>
                        </div>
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
?>
<script type="text/javascript">
    var title_msj  = '<label>EDICIÓN ASOCIACIONES</label>';
    $(document).ready(function() {
		if('<?=$id_tarea?>')
			marcarActivos('chk_<?=$id_tarea?>');

		if('<?=$id_activo?>')
			marcarTareas('chk_<?=$id_activo?>')
		
        $('#guardar').click(function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            if(!$('#selecciones ul.list-group-activo li').html()){
                $('#loading').addClass('hide');
				lanzaConfirmacion(title_msj,'<label>Se va a borrar los todos empleados asociados a la tarea.<br>¿Desea continuar?</label>', 'guardar()');
				$("#BtnCerrar").attr('onclick', 'recargar()');
            }

            if(!$('#selecciones ul.list-group-tarea li').html()){
                $('#loading').addClass('hide');
				lanzaConfirmacion(title_msj,'<label>Se va a borrar todas las tareas asociados al empleado.<br>¿Desea continuar?</label>', 'guardar()');
				$("#BtnCerrar").attr('onclick', 'recargar()');
            }
			
			guardar($btn);
        });
    });

	function guardar($btn){
		array_activos = [];
		$("#selecciones ul.list-group-activo div").each(function (index) {
			array_activos[array_activos.length] = this.id.replace('Selec-chk_','');
		});

		array_tareas = [];
		$("#selecciones ul.list-group-tarea div").each(function (index) {
			array_tareas[array_tareas.length] = this.id.replace('Selec-chk_','');
		});

		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcreacionasociacionempltare'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'fuente': 'edicion', 'tareas': JSON.stringify(array_tareas), 'activos': JSON.stringify(array_activos), 'id_cargo': '<?=$id_cargo?>'},
			success: function (resp) {
			console.log(resp['success']);
				$('#loading').addClass('hide');
				$btn.button('reset');
				lanzaRespuesta(title_msj, resp, true);
			}
		});
	}

    $(document).on('pjax:send', function() {
        $('#loading').removeClass('hide');
    })

    $(document).on('pjax:complete', function() {
        $('#loading').addClass('hide');
    })

    $(document).on('ready pjax:end', function(event) {
        // Se marcan opciones al realizar eventos sobre la tabla activos
        $("div#tabla_activos-container input[name='selection_all']").attr('onclick', 'FTodosActivos()');
        $("#selecciones ul.list-group-activo div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("div#tabla_activos-container #"+id).prop('checked', true);
            $('#tabla_activos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });

        // Se marcan opciones al realizar eventos sobre la tabla tareas
        $("div#tabla_tareas-container input[name='selection_all']").attr('onclick', 'FTodosTareas()');
        $("#selecciones ul div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("div#tabla_tareas-container #"+id).prop('checked', true);
            $('#tabla_tareas-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });
    })

    function marcarActivos(id){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fconsulta_empleado_tarea'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id': id.replace('chk_','')},
            success: function (resp) {
                $.each(resp, function( index, value ) {
					console.log('value ',value);
                    $('.list-group-activo').append('<div id="Selec-chk_'+value.id_empleado+'" name="Selec-chk_'+value.id_empleado+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'chk_"+value.id_empleado+"'"+', 1)"></span> '+value.empleado+'</li></div>');
                    $("div#tabla_activos-container input[id='chk_"+value.id_empleado+"']").prop('checked',true);
                    $("div#tabla_activos-container tr[data-key='"+ $("div#tabla_activos-container input[id='chk_"+value.id_empleado+"']").val()+"']").addClass('danger');
                });
            }
        });
    }

    var id_borrar = '';
    function borrarActivo(obj, valor){
        if(!$('#selecciones ul.list-group-activo').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar éste empleado</label>', 'eliminarActivo(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar activo</label>','<label>Realmente desea eliminar éste empleado</label>', 'eliminarActivo(2)');
            $(obj).prop('checked', true);
			$("#BtnCerrar").attr('onclick', 'MarcadasIniciales()');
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

    function FmarcarActivo(obj) {
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-activo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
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
                    $('.list-group-activo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarActivo('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarActivo(this, 2);
        }
    }	

    function marcarTareas(id){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fconsulta_tareas_empleado'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id': id.replace('chk_','')},
            success: function (resp) {
                $.each(resp, function( index, value ) {
                    $('.list-group-tarea').append('<div id="Selec-chk_'+value.id_tarea+'" name="Selec-chk_'+value.id_tarea+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTarea('+"'chk_"+value.id_tarea+"'"+', 1)"></span> '+value.tarea+'</li></div>');
                    $("div#tabla_tareas-container input[id='chk_"+value.id_tarea+"']").prop('checked',true);
                    $("div#tabla_tareas-container tr[data-key='"+ $("div#tabla_tareas-container input[id='chk_"+value.id_tarea+"']").val()+"']").addClass('danger');
                });
            }
        });
    }
	
    var id_borrar = '';
    function borrarTarea(obj, valor){
        if(!$('#selecciones ul.list-group-tarea').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar tarea</label>','<label>Realmente desea eliminar ésta tarea</label>', 'eliminarTarea(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar tarea</label>','<label>Realmente desea eliminar ésta tarea</label>', 'eliminarTarea(2)');
            $(obj).prop('checked', true);
			$("#BtnCerrar").attr('onclick', 'MarcadasIniciales()');
        }
    }
	
    function eliminarTarea(valor){
        if(valor == 1){
            $('#tabla_tareas-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id_borrar).val()){
                    $(this).removeClass('danger');
                }
            });

            $('#'+id_borrar).prop('checked', false);
            $('#Selec-'+id_borrar).remove();

            id_borrar = '';
            $('#myModal').modal('hide');
        }
        if(valor == 2){
            $("#tabla_tareas-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_tareas-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_tareas-container input[name=selection_all]").prop('checked', false);
    }
	
    function FmarcarTarea(obj) {
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-tarea').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTarea('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
        }else {
            borrarTarea(id, 1);
        }
    }
	
    function FTodosTareas(){
        if($("div#tabla_tareas-container input[name='selection_all']").prop('checked')) {
            $("#tabla_tareas-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-tarea').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTarea('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarTarea(this, 2);
        }
    }

	function MarcadasIniciales(obj){
		if('<?=$id_tarea?>'){
			$(".list-group-activo").html('');
			marcarActivos('chk_<?=$id_tarea?>');
			$('#tabla_activos-container table tbody tr').removeClass('danger');
		}

		if('<?=$id_activo?>'){
			$(".list-group-tarea").html('');
			marcarTareas('chk_<?=$id_activo?>');
			$('#tabla_tareas-container table tbody tr').removeClass('danger');
		}
	}

	// Confirmar el borrado de todas las asignaciones
    function borrar(){
        if(!$('#selecciones ul').html())return false;
        lanzaConfirmacion('<label>Quitar selección</label>','<label>Realmente desea eliminar todas la selecciones</label>', 'eliminar()');
    }
	
	// Realizar borrado de todas las asignaciones
    function eliminar(){
		if('<?=$id_tarea?>'){
			$("#tabla_activos-container table tbody input:checkbox").each(function (index) {
				var id = $(this).attr('id');		
				$(this).prop('checked', false);
				$('#Selec-'+id).remove();
			});

			$('#tabla_activos-container table tbody tr').removeClass('danger');
			$(".list-group-activo").html('');
			
		}
	
		if('<?=$id_activo?>'){
			$("#tabla_tareas-container table tbody input:checkbox").each(function (index) {
				var id = $(this).attr('id');
				$(this).prop('checked', false);
				$('#Selec-'+id).remove();
			});

			$('#tabla_tareas-container table tbody tr').removeClass('danger');
			$(".list-group-tarea").html('');
		}

        $('#myModal').modal('hide');
    }

	function recargar(){
		$('#loading').removeClass('hide');
		location.reload(true);
	}

</script>