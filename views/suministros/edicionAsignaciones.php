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
// echo "<pre>";print_r($searchModelEstadoTransaccionParte);
// echo "<pre>";print_r($dataProviderEstadoTransaccionParte);
// echo $id_tipo_transaccion;
// echo $id_estado_transaccion_parte;
// die;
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
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Volver asociaciones', ['estadodoctipodoc'], ['class' => 'btn btn-default']) ?>
                    <div class="col-md-12 clearfix"><br/></div>
					<?php if(isset($id_tipo_transaccion) && !empty($id_tipo_transaccion)){?>
						<p><label>tipo <em>"<?=$nombre?>"</em></label></p>
						<div class="col-md-12 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
							<label><h5><b>lista estado transaccion parte</b></h5></label>
							<?php
								\yii\widgets\Pjax::begin([
									'id' => 'table_estado', 
									'enablePushState' => false, 
									'enableReplaceState' => false, 
									'timeout' => false,
								]);
								
								echo GridView::widget([
									'dataProvider' => $dataProviderEstadoTransaccionParte,
									'filterModel' => $searchModelEstadoTransaccionParte,
									'options' => ['id'=> 'tabla_estados', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
									'columns' => [
										[
											'attribute' => 'codigo',
											'contentOptions'=>[ 'style'=>'width: 10%;'],
									    ],
										'nombre',
										[
											'class' => '\kartik\grid\CheckboxColumn',
											'options' => ['class'=> '' , 'style' =>''],
											'checkboxOptions'=>function ($model, $key, $index){
												return [
													'id'=>"chkE_".$model['id_estado_documento_transaccion_parte'], 
													'data-label'=> $model['nombre'],
													'onclick' => 'FmarcarEstado(this)',
													'data-toggle'=>'tooltip',
													'data-placement'=>'left',
													'data-html'=>'true',
													'title' => '<label>MARCAR ESTADO TRANSACCION PARTE</label>',
												];
											},
										],
									],
								]);
								\yii\widgets\Pjax::end();
							?>
						</div>
					<?php }?>
					<?php if(isset($id_estado_transaccion_parte) && !empty($id_estado_transaccion_parte)){?>
						<p><label>estado <em>"<?=$nombre?>"</em></label></p>
						<div class="col-md-12 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 480px; min-height: 480px">
							<label><h5><b>lista tipos transacción</b></h5></label>
							<?php
								\yii\widgets\Pjax::begin([
									'id' => 'table_tipo', 
									'enablePushState' => false, 
									'enableReplaceState' => false, 
									'timeout' => false,
								]);

								echo GridView::widget([
									'dataProvider' => $dataProviderTipo,
									'filterModel' => $searchModelTipo,
									'options' => ['id'=> 'tabla_tipos', 'style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
									'columns' => [
										[
											'attribute' => 'codigo',
											'contentOptions'=>[ 'style'=>'width: 10%;'],
									    ],
										'nombre',
										[
											'class' => '\kartik\grid\CheckboxColumn',
											'options' => ['class'=> '' , 'style' =>''],
											'checkboxOptions'=>function ($model, $key, $index){
												return [
													'id'=>"chkT_".$model['id_tipo_transaccion'], 
													'data-label'=> $model['nombre'],
													'onclick' => 'FmarcarTipo(this)',
													'data-toggle'=>'tooltip',
													'data-placement'=>'bottom',
													'data-html'=>'true',
													'title' => '<label>MARCAR TIPO TRANSACCIÓN</label>',
												];
											},
										],
									],
								]);
								\yii\widgets\Pjax::end();
							?>
						</div>
					<?php }
					
					if(isset($id_tipo_transaccion)){
						$cols_tipo = 'col-md-12 col-xs-12 clearfix';
						$cols_estado = 'col-md-6 col-xs-12 clearfix';
						$width_tipo = 'col-md-6 col-xs-12 clearfix';
						$width_estado = 'col-md-6 col-xs-12 clearfix';
					}

					if(isset($id_estado_transaccion_parte)){
						$cols_tipo = 'col-md-6 col-xs-12 clearfix';
						$cols_estado = 'col-md-12 col-xs-12 clearfix';
						$width_tipo = 'col-md-8 col-xs-12 clearfix';
						$width_estado = 'col-md-4 col-xs-12 clearfix';
					}
					?>

                    <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                    <div class="col-md-12 col-xs-12 alert alert-info">
                        <h4><span class="label label-primary" style="display: block;position: relative;top: -13px;">RESUMEN SELECCIÓN</span></h4>
                        <div id = "selecciones" style="position: relative; top: -15px;">
                            <div class="<?=$width_tipo?>">
                                <label id="labelTaxonomia" style="color:#000">TIPO TRANSACCIÓN</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-tipo" style="font-size:0.8em">
									<?php if(isset($id_tipo_transaccion)){?>
										<div id='Selec-chk_<?=$id_tipo_transaccion?>' name='Selec-chk_<?=$id_tipo_transaccion?>' class="<?=$cols_tipo?>">
											<li class="list-group-item"><?=$nombre?></li>
										</div>
									<?php }?>
								</ul>
                            </div>						
                            <div class="<?=$width_estado?>">
                                <label id="labelTaxonomia" style="color:#000">ESTADO TRANSACCIÓN PARTE</label>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                                <ul class="list-group-estado" style="font-size:0.8em">
									<?php if(isset($id_estado_transaccion_parte)){?>
										<div id="Selec-chk_<?=$id_estado_transaccion_parte?>" name="Selec-chk_<?=$id_estado_transaccion_parte?>" class="<?=$cols_estado?>">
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
		if('<?=$id_tipo_transaccion?>')
			marcarEstados('chk_<?=$id_tipo_transaccion?>');

		if('<?=$id_estado_transaccion_parte?>')
			marcarTipos('chk_<?=$id_estado_transaccion_parte?>')
		
        $('#guardar').click(function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            if(!$('#selecciones ul.list-group-estado li').html()){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar estado para asociar tipo</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            array_estados = [];
            $("#selecciones ul.list-group-estado div").each(function (index) {
                array_estados[array_estados.length] = this.id.replace('Selec-chk_','');
            });

            if(!$('#selecciones ul.list-group-tipo li').html()){
                data['success'] = 0;
                data['msg'] = '<label>Debe seleccionar tipos para asociar estados</label>';
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            array_tipos = [];
            $("#selecciones ul.list-group-tipo div").each(function (index) {
                array_tipos[array_tipos.length] = this.id.replace('Selec-chk_','');
            });

            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fedicion_asociacion_tipos_estado'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'fuente': 'edicion', 'editar': '<?=isset($id_tipo_transaccion)?>'?'tipo':'estado','tipos': JSON.stringify(array_tipos), 'estados': JSON.stringify(array_estados)},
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
        // Se marcan opciones al realizar eventos sobre la tabla estados
        $("div#tabla_estados-container input[name='selection_all']").attr('onclick', 'FTodosEstados()');
        $("#selecciones ul.list-group-estado div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#"+id).prop('checked', true);
            $('#tabla_estados-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });

        // Se marcan opciones al realizar eventos sobre la tabla tipos
        $("div#tabla_tipos-container input[name='selection_all']").attr('onclick', 'FTodosTipos()');
        $("#selecciones ul.list-group-tipo div").each(function (index) {
            var id = this.id.replace('Selec-', '');
            $("#"+id).prop('checked', true);
            $('#tabla_tipos-container table tbody tr').each(function() {
                if($(this).attr('data-key') == $('#'+id).val()){
                    $(this).addClass('danger');
                }
            });
        });

    })

    function marcarEstados(id){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fconsulta_estados_tipo'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id': id.replace('chk_','')},
            success: function (resp) {
                $.each(resp, function( index, value ) {
					$('.list-group-estado').append('<div id="Selec-chkE_'+value.id+'" name="Selec-chkE_'+value.id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borraEstado('+"'chkE_"+value.id+"'"+', 1)"></span> '+value.nombre+'</li></div>');
					$("div#tabla_estados-container input[id='chkE_"+value.id+"']").prop('checked',true);
					$("div#tabla_estados-container tr[data-key='"+ $("div#tabla_estados-container input[id='chkE_"+value.id+"']").val()+"']").addClass('danger');
                });
            }
        });
    }

    var id_borrar = '';
    function borrarEstado(obj, valor){
        if(!$('#selecciones ul.list-group-estado').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar estado</label>','<label>Realmente desea eliminar ésta estado</label>', 'eliminarEstado(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar estado</label>','<label>Realmente desea eliminar ésta estado</label>', 'eliminarEstado(2)');
            $(obj).prop('checked', true);
			$("#BtnCerrar").attr('onclick', 'MarcadasIniciales()');
        }
    }

    function eliminarEstado(valor){
		// Descargar desde checkbox unitario
        if(valor == 1){
            $('#tabla_estados-container table tbody tr').each(function() {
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
            $("#tabla_estados-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_estados-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_estados-container input[name=selection_all]").prop('checked', false);
    }

    function FmarcarEstado(obj) {		
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-estado').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarEstado('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
            // marcarTipos(id);
        }else {
            borrarEstado(id, 1);
        }
    }

    function FTodosEstados(){
        if($("div#tabla_estados-container input[name='selection_all']").prop('checked')) {
            $("#tabla_estados-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-estado').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarEstado('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarEstado(this, 2);
        }
    }	

    function marcarTipos(id){
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fconsulta_tipo_estados'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id': id.replace('chk_','')},
            success: function (resp) {
                $.each(resp, function( index, value ) {
                    $('.list-group-tipo').append('<div id="Selec-chkT_'+value.id+'" name="Selec-chkT_'+value.id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTipo('+"'chkT_"+value.id+"'"+', 1)"></span> '+value.nombre+'</li></div>');
                    $("div#tabla_tipos-container input[id='chkT_"+value.id+"']").prop('checked',true);
                    $("div#tabla_tipos-container tr[data-key='"+ $("div#tabla_tipos-container input[id='chkT_"+value.id+"']").val()+"']").addClass('danger');
                });
            }
        });
    }

    var id_borrar = '';
    function borrarTipo(obj, valor){
        if(!$('#selecciones ul.list-group-tipo').html())return false;

        if(valor == 1){
            id_borrar = obj;
            lanzaConfirmacion('<label>Quitar tipo</label>','<label>Realmente desea eliminar ésta tipo</label>', 'eliminarTipo(1)');
            $('#'+id_borrar).prop('checked', true);
        }
        if(valor == 2){
            lanzaConfirmacion('<label>Quitar tipo</label>','<label>Realmente desea eliminar ésta tipo</label>', 'eliminarTipo(2)');
            $(obj).prop('checked', true);
			$("#BtnCerrar").attr('onclick', 'MarcadasIniciales()');
        }
    }

    function eliminarTipo(valor){
        if(valor == 1){
            $('#tabla_tipos-container table tbody tr').each(function() {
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
            $("#tabla_tipos-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                $('#'+id).prop('checked', false);
                $('#Selec-'+id).remove();
            });

            $('#tabla_tipos-container table tbody tr').removeClass('danger');
            $('#myModal').modal('hide');
        }
        $("div#tabla_tipos-container input[name=selection_all]").prop('checked', false);
    }

    function FmarcarTipo(obj) {
        var id = $(obj).attr('id');
        var label = $(obj).attr('data-label');
        if ($(obj).prop('checked')) {
            $('.list-group-tipo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTipo('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
            // marcarEstados(id);
        }else {
            borrarTipo(id, 1);
        }
    }
	
    function FTodosTipos(){
        if($("div#tabla_tipos-container input[name='selection_all']").prop('checked')) {
            $("#tabla_tipos-container table tbody input:checkbox").each(function (index) {
                var id = $(this).attr('id');
                var label = $(this).attr('data-label');
                if(!$('#Selec-'+id).html() && label){
                    $('.list-group-tipo').append('<div id="Selec-'+id+'" name="Selec-'+id+'" class="col-md-6 col-xs-12 clearfix"><li class="list-group-item"><span class="glyphicon glyphicon-remove text-danger" onclick="borrarTipo('+"'"+id+"'"+', 1)"></span> '+label+'</li></div>');
                }
            });
        }else {
            borrarTipo(this, 2);
        }
    }

	function MarcadasIniciales(){
		if('<?=$id_tipo_transaccion?>'){
			$(".list-group-estado").html('');
			marcarEstados('chk_<?=$id_tipo_transaccion?>');
		}

		if('<?=$id_estado_transaccion_parte?>'){
			$(".list-group-tipo").html('');
			marcarTipos('chk_<?=$id_estado_transaccion_parte?>');
		}
	}

	// Confirmar el borrado de todas las asignaciones
    function borrar(){
        if(!$('#selecciones ul').html())return false;
        lanzaConfirmacion('<label>Quitar selección</label>','<label>Realmente desea eliminar todas la selecciones</label>', 'eliminar()');
    }

	// Realizar borrado de todas las asignaciones
    function eliminar(){		
		if('<?=$id_tipo_transaccion?>'){
			$("#tabla_estados-container table tbody input:checkbox").each(function (index) {
				var id = $(this).attr('id');		
				$(this).prop('checked', false);
				$('#Selec-'+id).remove();
			});

			$('#tabla_estados-container table tbody tr').removeClass('danger');
			$(".list-group-estado").html('');
			
		}

		if('<?=$id_estado_transaccion_parte?>'){
			$("#tabla_tipos-container table tbody input:checkbox").each(function (index) {
				var id = $(this).attr('id');
				$(this).prop('checked', false);
				$('#Selec-'+id).remove();
			});

			$('#tabla_tipos-container table tbody tr').removeClass('danger');
			$(".list-group-tipo").html('');
		}

        $('#myModal').modal('hide');
    }

</script>