<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\widgets\Pjax;
use yii\bootstrap\Modal;
use yii\helpers\Url;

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
					<div class="text-right row">
						<div class="col-md-12 col-xs-12">
							<?=Html::a('<span class="glyphicon glyphicon-floppy-save"></span> Descargar Plan mantenimiento', null, 
								['class' => 'btn btn-default',  'title' => 'Plan matenimiento', 'onclick' => 'descargaPlanmanto()']
							);?>
						</div>
					</div><br/>
					
                    <!-- FILTRO PARA BUSQUEDA -->
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="filtros col-md-12 col-xs-12">
								<?php ActiveForm::begin(['action' => '', 'id' => 'formulario', 'method' => 'post',]);?>
									<div class="col-md-4 col-xs-12"><label>activo</label>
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
												'size' => Select2::SMALL,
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

									<div class="col-md-4 col-xs-12"><label>variable control</label>
										<?php
											echo Select2::widget([
												'id' => 'variable_control',
												'name' => 'variable_control',
												'data' => $array_variable_control,
												'value' => $variable_consultada,
												'size' => Select2::SMALL,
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

									<div class="col-md-1 col-xs-12 hide"><label>Fecha propuesta</label>
										<?php
											$fecha_inicial = '1900-01-01';
											echo DatePicker::widget([
												'name' => 'fecha_inicial',
												'id' => 'fecha_inicial',
												'value' => $fecha_inicial,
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
														$('#fecha_fin').val('');
														fecha = $('#fecha_inicial').val();
														$('#fecha_fin').parent().kvDatepicker('setStartDate', fecha);

														f = $('#fecha_inicial').val();
														vec = f.split('-'); // Parsea y pasa a un vector
														var fecha = new Date(vec[0], vec[1], vec[2]); // crea el Date
														fecha.setFullYear(fecha.getFullYear()+parseInt(anios_plan)); // Hace el cálculo
														res = fecha.getFullYear()+'-'+fecha.getMonth()+'-'+fecha.getDate(); // carga el resultado
														$('#fecha_fin').parent().kvDatepicker('setEndDate', res);
													}"
												]
											]);
										?>
									</div>

									<div class="col-md-1 col-xs-12 hide"><label><br/></label>
										<div style = "position: absolute;top: 29px;left: -7px;"><span class="glyphicon glyphicon-minus"></span></div>
										<?php
											$fecha_final = '3000-01-01';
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
													'startDate' => $fecha_inicial,
												],
												'pluginEvents' => [
												   "changeDate" => "function(e) {
													}"
												]
											]);
										?>
									</div>

									<div class="col-md-2 text-right"><br>
										<input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-xs btn-success">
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
									'attribute' => 'valor_variable',
									'hAlign' => 'center',
									'vAlign'=>'middle',
									'headerOptions' => ['style' => 'width: 10%; white-space: normal;'], 
									'class'=>'kartik\grid\EditableColumn',
									'editableOptions' =>  function ($model, $key, $index){
										// echo "<pre>";print_r($model);die;
										$estado = $model['estado'];
										return [
											'header' => 'valor inicial', 
											'name' => 'valor_variable',
											'format' => 'raw',
											'id' => 'valor_variable_'.$model['id_tarea'],
											'value' => $model['valor_variable'],
											'size' => 'xs',
											'placement' => 'left',
											'inputType' => \kartik\editable\Editable::INPUT_TEXT,
											'afterInput' => function ($form, $widget) use ($model, $index) {
												return Select2::widget([
													'name' => 'hijas',
													'data' => ['N' => 'NO', 'S' => 'SI'],
													'options' => ['multiple' => false, 'placeholder' => '¿asignar valor a tareas hijas?']
												]);
											},
											'formOptions' => [
												'method' => 'post',
												'action' => ['/planmanto/reprogramarfecha', 
													'editableKey' => $model['id_tarea'], 
													'valor_variable_actual' => $model['valor_variable'],
													'id_variable_control' => $model['id_variable_control'],
												],
											],
											'pluginEvents' => [
												"editableSuccess" => 'function(event, val, form, data) {
													lanzaRespuesta("FECHAS DEL PLAN", data);
												}',
												"editableBeforeSubmit" => "function(event, jqXHR) {}",
												"editableSubmit"=>"function(event, val, form, jqXHR) {}",
											],
											'options' => [
												'data-idtarea' => $model['id_tarea'],
												'data-idtpolitica' => $model['id_tarea_politica'],
												'data-idactivo' => $model['id_activo'],
												'data-estado' => $estado,
											],
										];
									},
								],
								[
									'attribute' => 'fecha_propuesta',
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
										return '<span class="clase_finicial">'.$model['fecha_propuesta'].'</span>'; 
									},
								],
								[
									'attribute' => 'fecha_inicio',
									'label' => 'Fecha ejecución inicial',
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
									['content' =>
										Html::button('<i class="glyphicon glyphicon-export"></i> Exportar datos', ['type' => 'button', 'title' => 'Exportar todo', 'class' => 'text-primary btn btn-default', 'onclick' => 'descargaExcel()', 'data' => 'clasificacion']),
									],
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
    </div>
</div>
<script type="text/javascript">
var titulo_msj = '<label>reprogramación programa</label>';
$(document).ready(function(){
	establecerfilasedicion();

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

$(document).on('ready pjax:end', function(event) {
	establecerfilasedicion();
	$('#loading').addClass('hide');
})

$(document).on('pjax:send', function() {
	establecerfilasedicion();
	$('#loading').removeClass('hide');
})

$(document).on('pjax:complete', function() {
	establecerfilasedicion();
	$('#loading').addClass('hide');
})

function establecerfilasedicion(){
	var array_activo_tarea = [];
	$("tbody td div div.popover-content div.kv-editable-content form input").each(function( index ) {
		if($(this).context.name == "valor_variable"){
			if($.inArray($(this).context.attributes['data-idtpolitica'].value+'-'+$(this).context.attributes['data-idactivo'].value, array_activo_tarea) != -1) {
				$('#valor_variable_'+$(this).context.attributes['data-idtarea'].value+'-cont').html($(this).context.attributes['value'].value);
			}else{
				array_activo_tarea[array_activo_tarea.length+1] = $(this).context.attributes['data-idtpolitica'].value+'-'+$(this).context.attributes['data-idactivo'].value;
			}

			// console.log($(this));
			// console.log('id_tarea = ', $(this).context.attributes['data-idtarea'].value);
			// console.log('id_activo = ', $(this).context.attributes['data-idactivo'].value);
			// console.log('id_tarea_politica = ', $(this).context.attributes['data-idtpolitica'].value);
			// console.log('estado = ', $(this).context.attributes['data-estado'].value);
			// console.log('value = ', $(this).context.attributes['value'].value);
			// console.log('array_activo_tarea = ', array_activo_tarea);
		}
	});
}

function reiniciar(id){
	$('#valor_variable_'+id).val('');
	$('#hijas_'+id).val('').trigger('change');
}

function descargaPlanmanto(){
	var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
	var form = $('<form class="hide" action="' + url + '" method="post" target="_blank">' +
	  '<input type="text" name="modulo" value="planmantenimiento" />' +
	  '<input type="text" name="activo" value="<?=$vehiculo_consultado?>" />' +
	  '</form>');
	$('body').append(form);
	$(form).submit();
}

function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    console.log('<?=$fecha_inicial?>');
    var fecha_inicial='<?=((isset($fecha_inicial)&&!empty($fecha_inicial))?$fecha_inicial:'null')?>';
    var fecha_final='<?=((isset($fecha_final)&&!empty($fecha_final))?$fecha_final:'null')?>';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="reprogramar" />' +
	  '<input type="text" name="activo" value="'+<?=((isset($vehiculo_consultado)&&!empty($vehiculo_consultado) && $vehiculo_consultado != '%')?$vehiculo_consultado:'null')?>+'" />' +
	  '<input type="text" name="variable_control" value="'+<?=((isset($variable_consultada)&&!empty($variable_consultada))?$variable_consultada:'null')?>+'" />' +
	  '<input type="text" name="fecha_final" value="'+fecha_final+'" />' +
	  '<input type="text" name="fecha_inicial" value="'+fecha_inicial+'" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
</script>