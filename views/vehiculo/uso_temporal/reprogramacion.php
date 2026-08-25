<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\widgets\Pjax;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista ReporteDocumentos-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}


$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$botones_accion = '';
$CheckboxColumn = [];
if(isset($permisos[3])){
    $botones_accion.='{aprobacionTarea} ';
    $CheckboxColumn =   [
                            'class' => '\kartik\grid\CheckboxColumn',
                            'checkboxOptions'=>function ($model, $key, $index){
                               // if(trim($model['fec_real_ejec']) != '-'){
                               //      return [
                               //          'id'=> "chk_".base64_encode(json_encode($model)), 
                               //          'title' => 'Marcar actividad', 
                               //          'style'=>'display:none',
                               //      ];
                               // }else{
                                    return [
                                        'id'=> "chk_".base64_encode(json_encode($model)), 
                                        'title' => 'Marcar actividad', 
                                    ];
                               //  }
                            },
                        ];
}

// echo "<pre>";print_r($model->attributes);
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	.clase_vinicial{
		border-bottom: 1px dashed !important;
		cursor: pointer;
	}

	popover-content .select2-container{
		z-index: 3000 !important;
	}

	input, .popover{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><?= Html::encode($modulo) ?></h4></div>
                <div class="panel-body">
                    <?=Html::a('<i class="glyphicon glyphicon-file"></i> Plan mantenimiento', ['preventivo'], ['class' => 'btn btn-default',  'title' => 'Plan matenimiento']);
                    ?><br><br>
					
                    <!-- FILTRO PARA BUSQUEDA -->
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="filtros col-md-12">
								<?php ActiveForm::begin(['action' => '', 'id' => 'formulario', 'method' => 'post',]);?>
									<div class="col-md-3 col-xs-12"><label>activo</label>
										<?php //echo 'vehiculo_consultado='.$vehiculo_consultado;
											$array = [];
											foreach ($vehiculos_empresa as $key => $value) {
												foreach ($value as $key1 => $value1) {
													if($key1 <> 'nombre')
													  $array[$value['nombre']] = $value1;  
												}
											}
											$array['Todos']['%'] = 'Todos los activos';
											echo Select2::widget([
												'value' => $vehiculo_consultado,
												'id' => 'lista_vehiculos',
												'name' => 'lista_vehiculos',
												'data' => $array,
												'language' => 'es',
												'options' => [
													'placeholder' => 'Seleccione ...',
												],
												'pluginOptions' => ['allowClear' => true],
												'pluginEvents' => [
												   "select2:select" => "function() {
														$('#vehiculo').val(this.value);
													}",
												   "select2:unselect" => "function() {
														$('#vehiculo').val('');
													}" 
												]
											]);
										?>
									</div>

									<div class="col-md-3 col-xs-12"><label>variable control</label>
										<?php
											echo Select2::widget([
												'id' => 'variable_control',
												'name' => 'variable_control',
												'data' => $array_variable_control,
												'value' => $variable_consultada,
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

									<div class="col-md-2 col-xs-6"><label>Fecha inicial</label>
										<?php
											echo DatePicker::widget([
												'name' => 'fecha_inicio',
												'id' => 'fecha_inicio',
												'value' => $fecha_inicio,
												// 'type' => DatePicker::TYPE_INPUT,
												'pickerButton' => false,
												'options' => ['placeholder' => 'Fecha inicio'],
												'language' => 'es',
												'readonly' => true,
												'pluginOptions' => [
													'format' => 'yyyy-mm-dd',
													'autoclose' => true,
													'todayHighlight' => true,
													'autoWidget' => true,
												],
												'pluginEvents' => [
												   "changeDate" => "function(e) {
														$('#fecha_final').val('');
														fecha = $('#fecha_inicio').val();
														$('#fecha_final').parent().kvDatepicker('setStartDate', fecha);

														f = $('#fecha_inicio').val();
														vec = f.split('-'); // Parsea y pasa a un vector
														var fecha = new Date(vec[0], vec[1], vec[2]); // crea el Date
														fecha.setFullYear(fecha.getFullYear()+parseInt(anios_plan)); // Hace el cálculo
														res = fecha.getFullYear()+'-'+fecha.getMonth()+'-'+fecha.getDate(); // carga el resultado
														$('#fecha_final').parent().kvDatepicker('setEndDate', res);
													}"
												]
											]);
										?>
									</div>

									<div class="col-md-2 col-xs-6"><label>Fecha final</label>
										<?php
											echo DatePicker::widget([
												'name' => 'fecha_final',
												'id' => 'fecha_final',
												'value' => $fecha_final,
												// 'type' => DatePicker::TYPE_INPUT,
												'pickerButton' => false,
												'options' => ['placeholder' => 'Fecha final'],
												'language' => 'es',
												'readonly' => true,
												'pluginOptions' => [
													'format' => 'yyyy-mm-dd',
													'autoclose' => true,
													'todayHighlight' => true,
													'autoWidget' => true,
													'startDate' => $fecha_inicio,
												],
												'pluginEvents' => [
												   "changeDate" => "function(e) {
													}"
												]
											]);
										?>
									</div>

									<div class="col-md-2 text-right"><br>
										<input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
									</div>
								<?php ActiveForm::end();?>
							</div>
						</div>
                    </div>			

					<div id = "sinAprobar" class="panel-body" style="overflow-x:auto;">
						<?php
							$gridColumns = [
								// 'id_tarea',
								[
									'attribute'=>'activo',
									'hAlign' => 'center',
									'vAlign' => 'middle',
									'contentOptions'=> ['style'=>'width: 80px;'],
									'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;width: 80px;'],
								],
								[
									'attribute'=>'politica',
									'hAlign' => 'center',
									'vAlign' => 'middle',
								],	
								[
									'attribute'=>'tarea',
									'hAlign' => 'center',
									'vAlign' => 'middle',
								],
								[
									'attribute'=>'estado',
									'hAlign' => 'center',
									'vAlign' => 'middle',
									'contentOptions'=> ['style'=>'width: 80px;'],
									'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;width: 80px;'],
								],
								[
									'attribute'=>'variable_control',
									'hAlign' => 'center',
									'vAlign' => 'middle',
								],
								[
									'attribute' => 'fecha_cierre',
									'contentOptions'=> ['style'=>'width: 90px;'],
									'headerOptions' => ['class' => 'text-primary','style' => 'white-space: normal;width: 90px;'],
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
								[
									'attribute' => 'valor_variable',
									'contentOptions'=> ['class' => 'text-primary', 'style'=>'width: 110px;'],
									'headerOptions' => ['class' => 'text-primary', 'style' => 'white-space: normal;width: 110px;'],
									'vAlign'=>'middle',
									'hAlign' => 'center',
									'format' => 'raw',
									'value' => function ($model) {
										if($model['estado'] == 'PENDIENTE'){
											$content = "
												<p><input id='valor_variable_$model[id_tarea]' type='text' class='form-control' value='$model[valor_variable]'></p>
												<p><div id='error' class='text-danger'></div></p>
												<p><select id='hijas_$model[id_tarea]' class='form-control'><option value='N'>NO</option><option value='S'>SI</option></select></p>
											";
											$content.="<div class='text-right'>
												<button type='button' class='btn btn-sm btn-default' title='Reiniciar' onclick='reiniciar($model[id_tarea])'><i class='glyphicon glyphicon-ban-circle'></i></button>
												<button type='button' class='btn btn-sm btn-primary' title='Aplicar' onclick='aplicar($model[id_tarea])'><i class='glyphicon glyphicon-save'></i></button>
											</div>";

											return '<span id='.$model['id_tarea'].' data-variable ='.$model['valor_variable'].' class="clase_vinicial" data-content="'.$content.'">'.$model['valor_variable'].'</span>';
										}else{
											return $model['valor_variable'];
											
										}
									},
								],
								[
									'attribute' => 'fecha_inicio',
									'contentOptions'=> ['class' => '', 'style'=>'width: 90px;'],
									'headerOptions' => ['class' => 'text-primary', 'style' => 'white-space: normal;width: 90px;'],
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
									'format' => 'raw',
									'value' => function ($model) {
										return '<span class="clase_finicial">'.$model['fecha_inicio'].'</span>'; 
									},
								],
							];

							$nombre_archivo = 'REPROGRAMACIÓN PLAN MANTENIMIENTO TAREAS';
							echo GridView::widget([
								'dataProvider' => $dataProvider,
								'filterModel' => $searchModel,
								// 'options'=>['style' => 'white-space:nowrap;'],
								// 'tableOptions'=>['style' => 'font-size:0.8em'/*, 'class'=>'table-striped table-bordered table-condensed'*/],
								// 'options' => ['style' => Yii::$app->params['tamanio_letra_tabla']],
								'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
								'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
								'columns' => $gridColumns,
								'pjax' => true,
								'panel' => [
									'beforeOptions' => ['class'=>'kv-panel-before'],
									'footer' => true,
									'heading' => false,
								],
								'toolbar' =>  [
									$content,
									'{toggleData}',
									'{export}',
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
						?>
					</div>
				</div>
			</div>
        </div>

        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
        </div>
    </div>
</div>
<script type="text/javascript">
var titulo_msj = '<label>reprogramación programa</label>';
$(document).ready(function(){
    $('#consultar').click(function () {
		$('#loading').removeClass('hide');
        var $btn = $(this).button('loading');
        var data = [];

        var validar = 'S';
        $(".filtros").find(':input').each(function() {
            if(!$(this).val())validar = 'N';
        });

        if(validar == 'N'){
            data['msg'] = '<label>Digite todos los datos del filtro</label>';
            lanzaRespuesta(titulo_msj, data);
            $btn.button('reset');
			$('#loading').addClass('hide');
            return false;
        }

        $("#formulario").submit();
    });
	
	$('.clase_vinicial').popover({
		title: "<i class='glyphicon glyphicon-edit'></i> EDITAR VALOR INICIAL  <button type='button' class='close' data-toggle='popover'>×</button>", 
		container: 'body',
		// content: "Blabla", 
		// trigger: "focus",
		trigger: "click",
		html: true, 
		placement: "left",
	}).click(function() {
		// $('.clase_vinicial').popover('hide');
	    // $(this).popover('show');
		$("#hijas_"+this.id).select2({
			'placeholder': '¿asignar valor a tareas hijas?',
			'theme': "krajee",
		}).on("select2:select", function(e) {
			$('#error').html('<label>el valor no puede ser menor que el valor actual del activo.</label>');
			$('#error').addClass('hide');
		}).on("select2:unselect", function(e) {
			$('#error').html('<label>el valor no puede ser menor que el valor actual del activo.</label>');
			$('#error').removeClass('hide');
		}).on("select2:opening", function(){
			// $(".popover").removeAttr("tabindex", "-1");
		}).on("select2:close", function(){ 
			// $(".popover").attr("tabindex", "-1");
		});
		$("#hijas_"+this.id).val('').trigger('change');
	});
	
	var p = $(".clase_vinicial").popover();
	p.on("show.bs.popover", function(e){
		p.data("bs.popover").tip().css({"width": "250px"});
	});
});

function aplicar(id){
	if(!$.isNumeric($('#valor_variable_'+id).val())){
		$('#error').html('<label>el valor de la variable debe ser un número.</label>');
		$('#error').removeClass('hide');
		return false;
	}

	if(parseFloat($('#valor_variable_'+id).val()) <= parseFloat($('#'+id).attr('data-variable'))){
		$('#error').html('<label>el valor debe ser mayor que el valor actual del activo.</label>');
		$('#error').removeClass('hide');
		return false;
	}
	
	if(!$('#hijas_'+id).val()){
		$('#error').html('<label>se debe decidir si desea incluir las tareas hijas en la asignación de fecha inicial.</label>');
		$('#error').removeClass('hide');
		return false;
	}

	// $('.popover').popover('hide');	
	$("#loading").removeClass("hide");
	$.ajax({
		url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=planmanto%2Freprogramarfecha'?>',
		type: 'post',
		dataType: "json",
		data: {'editableKey': id, 'valor_variable': $('#valor_variable_'+id).val(), 'hijas': $('#hijas_'+id).val(),'ied':<?=$ied->attributes['ied_estimado_diario']?$ied->attributes['ied_estimado_diario']:0?>, 'valor_variable_asignado':$('#'+id).attr('data-variable')},
		success: function (data) {
			if(data.success == 1){
				$("#loading").addClass("hide");
				lanzaRespuesta(titulo_msj, data, true);
			}
		}
	});
}

function reiniciar(id){
	$('#valor_variable_'+id).val('');
	$('#hijas_'+id).val('').trigger('change');
}
</script>