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
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _form-activo-vehiculos");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($searchModelAccion);
// echo "<pre>";print_r($dataProviderAccion);
// echo $id_accion;
// die;

Yii::$app->params['array_area'] = $array_areas;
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
                    <?= Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> creación tareas', ['create'], ['class' => 'btn btn-default']) ?>
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> lista tareas', ['index'], ['class' => 'btn btn-default']) ?>
                    <div class="col-md-12 clearfix"><br/></div>
					<?php if(isset($id_parte) && !empty($id_parte)){?>
						<p><label>parte <em>"<?=$nombre?>"</em></label></p>
						<div class="col-md-12 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
							<label><h5><b>lista acciones</b></h5></label>
							<?php
								\yii\widgets\Pjax::begin([
									'id' => 'table_accion', 
									'enablePushState' => false, 
									'enableReplaceState' => false, 
									'timeout' => false,
								]);
								
								echo GridView::widget([
									'dataProvider' => $dataProviderAccion,
									'filterModel' => $searchModelAccion,
									'options' => ['id'=> 'tabla_acciones', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
									'columns' => [
										[
											'attribute' => 'codigo',
											'contentOptions'=>[ 'style'=>'width: 15%;'],
									    ],
										'nombre',
										[
											'label'=>'Proceso',
											'attribute'=>'id_area',
											// 'vAlign'=>'middle', 
											'hAlign' => 'center',
											'headerOptions' => [
												'style' => '
													width:10%; 
													white-space: normal; 
													text-transform: '.Yii::$app->params['tipo_letra'].' !important;
													font-size: '.Yii::$app->params['tamanio_letra_tabla'].' !important;
												',
											],
											'filterType'=>GridView::FILTER_SELECT2,
											'filterWidgetOptions'=>[
												'options' => ['placeholder' => 'Buscar proceso...'],
												'pluginOptions' => [
													'allowClear' => true
												],
											],
											'filter'=> Yii::$app->params['array_area'],
											'format' => 'raw',
											'value' => function ($model) {
												// echo "<pre>";print_r($model->accionAreas);

												$string = '';
												foreach($model->accionAreas AS $data){
													if($data->activate == 1){
														$string.= '<li>'.$data->area->nombre.'</li>';
													}
												}
												return $string;
											}
										],
										[
											'class' => '\kartik\grid\CheckboxColumn',
											'options' => ['class'=> '' , 'style' =>''],
											'checkboxOptions'=>function ($model, $key, $index){
												return [
													'id'=>"chk_".$model['id_accion'], 
													'data-label'=> $model['nombre'],
													'onclick' => 'FmarcarAccion(this)',
													'data-toggle'=>'tooltip',
													'data-placement'=>'left',
													'data-html'=>'true',
													'title' => '<label>MARCAR ACCIÓN</label>',
												];
											},
										],
									],
								]);
								\yii\widgets\Pjax::end();
							?>
						</div>
					<?php }?>
					<?php if(isset($id_accion) && !empty($id_accion)){?>
						<p><label>acción <em>"<?=$nombre?>"</em></label></p>
						<div class="col-md-12 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
							<label><h5><b>lista partes / complementos</b></h5></label>
							<?php
								\yii\widgets\Pjax::begin([
									'id' => 'table_parte', 
									'enablePushState' => false, 
									'enableReplaceState' => false, 
									'timeout' => false,
								]);

								echo GridView::widget([
									'dataProvider' => $dataProviderParte,
									'filterModel' => $searchModelParte,
									'options' => ['id'=> 'tabla_partes', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
									'columns' => [
										[
											'attribute' => 'referencia_inteligente',
											'contentOptions'=>[ 'style'=>'width: 15%;'],
									    ],
										'nombre',
										[
											'class' => '\kartik\grid\CheckboxColumn',
											'options' => ['class'=> '' , 'style' =>''],
											'checkboxOptions'=>function ($model, $key, $index){
												if(strpos($model['id_parte'], "C-") !== false)
													$title = '<label>MARCAR COMPLEMENTO</label>';
												else
													$title = '<label>MARCAR PARTE</label>';
												
												return [
													'id'=>"chk_".$model['id_parte'], 
													'data-label'=> $model['nombre'],
													'onclick' => 'FmarcarParte(this)',
													'data-toggle'=>'tooltip',
													'data-placement'=>'bottom',
													'title' => $title,
												];
											},
										],
									],
								]);
								\yii\widgets\Pjax::end();
							?>
						</div>
					<?php }
					
					if(isset($id_parte)){
						$cols_parte = 'col-md-12 col-xs-12 clearfix';
						$cols_accion = 'col-md-6 col-xs-12 clearfix';
						$width_parte = 'col-md-6 col-xs-12 clearfix';
						$width_accion = 'col-md-6 col-xs-12 clearfix';
					}
					
					if(isset($id_accion)){
						$cols_parte = 'col-md-6 col-xs-12 clearfix';
						$cols_accion = 'col-md-12 col-xs-12 clearfix';
						$width_parte = 'col-md-8 col-xs-12 clearfix';
						$width_accion = 'col-md-4 col-xs-12 clearfix';
					}
					?>
					
                    <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                    <div class="col-md-12 col-xs-12 alert alert-info">
                        <h4><span class="label label-primary" style="display: block;position: relative;top: -13px;">RESUMEN SELECCIÓN</span></h4>
                        <div id = "selecciones" style="position: relative; top: -15px;">
                            <div class="<?=$width_parte?>">
                                <label id="labelTaxonomia" style="color:#000">PARTES</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-parte" style="font-size:0.8em">
									<?php if(isset($id_parte)){?>
										<div id='Selec-chk_<?=$id_parte?>' name='Selec-chk_<?=$id_parte?>' class="<?=$cols_parte?>">
											<li class="list-group-item"><?=$nombre?></li>
										</div>
									<?php }?>
								</ul>
                            </div>						
                            <div class="<?=$width_accion?>">
                                <label id="labelTaxonomia" style="color:#000">ACCIONES</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-accion" style="font-size:0.8em">
									<?php if(isset($id_accion)){?>
										<div id="Selec-chk_<?=$id_accion?>" name="Selec-chk_<?=$id_accion?>" class="<?=$cols_accion?>">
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
		if('<?=$id_parte?>')
			marcarAcciones('chk_<?=$id_parte?>');

		if('<?=$id_accion?>')
			marcarPartes('chk_<?=$id_accion?>')
		
        $('#guardar').click(function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            if(!$('#selecciones ul.list-group-accion li').html()){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar acciones para crear tareas</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            array_acciones = [];
            $("#selecciones ul.list-group-accion div").each(function (index) {
                array_acciones[array_acciones.length] = this.id.replace('Selec-chk_','');
            });

            if(!$('#selecciones ul.list-group-parte li').html()){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar partes para crear tareas</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            array_partes = [];
            $("#selecciones ul.list-group-parte div").each(function (index) {
                array_partes[array_partes.length] = this.id.replace('Selec-chk_','');
            });

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tareateorica%2Fcreacion_tareas'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'fuente': 'edicion', 'editar': '<?=isset($id_parte)?>'?'parte':'accion','partes': JSON.stringify(array_partes), 'acciones': JSON.stringify(array_acciones)},
                success: function (resp) {
                console.log(resp['success']);
                    $('#loading').addClass('hide');
                    $btn.button('reset');
                    lanzaRespuesta(title_msj, resp, true);
                }
            });
        });
    });

    $(document).on('pjax:send', function() {
        $('#loading').removeClass('hide');
    })

    $(document).on('pjax:complete', function() {
        $('#loading').addClass('hide');
    })

    $(document).on('ready pjax:end', function(event) {
        // Se marcan opciones al realizar eventos sobre la tabla acciones
        $("div#tabla_acciones-container input[name='selection_all']").attr('onclick', 'FTodosAcciones()');
        $("#selecciones ul.list-group-accion div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("div#tabla_acciones-container #"+id).prop('checked', true);
            $('#tabla_acciones-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });

        // Se marcan opciones al realizar eventos sobre la tabla partes
        $("div#tabla_partes-container input[name='selection_all']").attr('onclick', 'FTodosPartes()');
        $("#selecciones ul div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("div#tabla_partes-container #"+id).prop('checked', true);
            $('#tabla_partes-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });
    })

    function marcarAcciones(id){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tareateorica%2Fconsulta_acciones_parte'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id': id.replace('chk_','')},
            success: function (resp) {
                $.each(resp, function( index, value ) {
                    $('.list-group-accion').append('<div id="Selec-chk_'+value.id_accion+'" name="Selec-chk_'+value.id_accion+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarAccion('+"'chk_"+value.id_accion+"'"+', 1)"></span> '+value.accion+'</li></div>');
                    $("div#tabla_acciones-container input[id='chk_"+value.id_accion+"']").prop('checked',true);
                    $("div#tabla_acciones-container tr[data-key='"+ $("div#tabla_acciones-container input[id='chk_"+value.id_accion+"']").val()+"']").addClass('danger');
                });
            }
        });
    }

    var id_borrar = '';
    function borrarAccion(obj, valor){
        if(!$('#selecciones ul.list-group-accion').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar acción</label>','<label>Realmente desea eliminar ésta acción</label>', 'eliminarAccion(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar acción</label>','<label>Realmente desea eliminar ésta acción</label>', 'eliminarAccion(2)');
            $(obj).prop('checked', true);
			$("#BtnCerrar").attr('onclick', 'MarcadasIniciales()');
        }
    }

    function eliminarAccion(valor){
		// Descargar desde checkbox unitario
        if(valor == 1){
            $('#tabla_acciones-container table tbody tr').each(function() {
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
            $("#tabla_acciones-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_acciones-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_acciones-container input[name=selection_all]").prop('checked', false);
    }

    function FmarcarAccion(obj) {		
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-accion').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarAccion('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
            // marcarPartes(id);
        }else {
            borrarAccion(id, 1);
        }
    }

    function FTodosAcciones(){
        if($("div#tabla_acciones-container input[name='selection_all']").prop('checked')) {
            $("#tabla_acciones-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-accion').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarAccion('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarAccion(this, 2);
        }
    }	

    function marcarPartes(id){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tareateorica%2Fconsulta_partes_accion'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id': id.replace('chk_','')},
            success: function (resp) {
                $.each(resp, function( index, value ) {
                    $('.list-group-parte').append('<div id="Selec-chk_'+value.id_parte+'" name="Selec-chk_'+value.id_parte+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarParte('+"'chk_"+value.id_parte+"'"+', 1)"></span> '+value.parte+'</li></div>');
                    $("div#tabla_partes-container input[id='chk_"+value.id_parte+"']").prop('checked',true);
                    $("div#tabla_partes-container tr[data-key='"+ $("div#tabla_partes-container input[id='chk_"+value.id_parte+"']").val()+"']").addClass('danger');
                });
            }
        });
    }
	
    var id_borrar = '';
    function borrarParte(obj, valor){
        if(!$('#selecciones ul.list-group-parte').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar parte</label>','<label>Realmente desea eliminar ésta parte</label>', 'eliminarParte(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar parte</label>','<label>Realmente desea eliminar ésta parte</label>', 'eliminarParte(2)');
            $(obj).prop('checked', true);
			$("#BtnCerrar").attr('onclick', 'MarcadasIniciales()');
        }
    }
	
    function eliminarParte(valor){
        if(valor == 1){
            $('#tabla_partes-container table tbody tr').each(function() {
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
            $("#tabla_partes-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_partes-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_partes-container input[name=selection_all]").prop('checked', false);
    }
	
    function FmarcarParte(obj) {
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-parte').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarParte('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
            // marcarAcciones(id);
        }else {
            borrarParte(id, 1);
        }
    }
	
    function FTodosPartes(){
        if($("div#tabla_partes-container input[name='selection_all']").prop('checked')) {
            $("#tabla_partes-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-parte').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarParte('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarParte(this, 2);
        }
    }

	function MarcadasIniciales(obj){
		if('<?=$id_parte?>'){
			$(".list-group-accion").html('');
			marcarAcciones('chk_<?=$id_parte?>');
			$('#tabla_acciones-container table tbody tr').removeClass('danger');
		}

		if('<?=$id_accion?>'){
			$(".list-group-parte").html('');
			marcarPartes('chk_<?=$id_accion?>');
			$('#tabla_partes-container table tbody tr').removeClass('danger');
		}
	}

	// Confirmar el borrado de todas las asignaciones
    function borrar(){
        if(!$('#selecciones ul').html())return false;
        lanzaConfirmacion('<label>Quitar selección</label>','<label>Realmente desea eliminar todas la selecciones</label>', 'eliminar()');
    }
	
	// Realizar borrado de todas las asignaciones
    function eliminar(){		
		if('<?=$id_parte?>'){
			$("#tabla_acciones-container table tbody input:checkbox").each(function (index) {
				var id = $(this).attr('id');		
				$(this).prop('checked', false);
				$('#Selec-'+id).remove();
			});

			$('#tabla_acciones-container table tbody tr').removeClass('danger');
			$(".list-group-accion").html('');
		}
	
		if('<?=$id_accion?>'){
			$("#tabla_partes-container table tbody input:checkbox").each(function (index) {
				var id = $(this).attr('id');
				$(this).prop('checked', false);
				$('#Selec-'+id).remove();
			});

			$('#tabla_partes-container table tbody tr').removeClass('danger');
			$(".list-group-parte").html('');
		}

        $('#myModal').modal('hide');
    }
</script>