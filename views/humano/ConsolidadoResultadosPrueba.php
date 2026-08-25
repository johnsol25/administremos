<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\widgets\Pjax;
use yii\bootstrap\Modal;
use miloschuman\highcharts\Highcharts;
use yii\web\JsExpression;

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

// echo "<pre>post : ";print_r($permisos);die;
if(!$permisos[65]){
	echo "acción no permitida";die;
}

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

	.asterisco_oblig {
		position: absolute !important;
		right: 0px !important;
		top: 9px !important;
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
					<img id = "img_ayuda" title = "ayuda sobre módulo" src = "<?=Yii::$app->request->baseUrl?>/img/application/ayuda.jpg"/>				
					<p>
						<?=Html::a('<i class="glyphicon glyphicon-file"></i> Listado de pruebas', ['listapruebas'], ['class' => 'btn btn-default',  'title' => 'Ver listado de pruebas']);?>
					</p>
					<div class="col-md-12 col-xs-12 clearfix"></div>
					
					<div class="panel-body">
						<?php ActiveForm::begin(['action' => 'index.php?r=humano/consolidadoresultadospruebas', 'id' => 'formulario', 'method' => 'post',]);?>
							<!-- FILTRO PARA BUSQUEDA -->
							<div class="panel panel-default">
								<div class="panel-body">
									<div class="filtros col-md-12 col-xs-12">
										<div class="col-md-2 text-left">
											<label>Modelo de prueba</label>
										</div>
										<div class="col-md-3 text-left">
											<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
											<?php
												echo Select2::widget([
													'id' => 'id_modelo_prueba',
													'name' => 'id_modelo_prueba',
													'data' => $array_modelo_prueba,
													'value' => $id_modelo_prueba,
													'language' => 'es',
													'size' => Select2::SMALL,
													'options' => [
														'placeholder' => 'Seleccione ...',
														'class' => 'obligatorio', 
													],
													'pluginOptions' => ['allowClear' => true],
													'pluginEvents' => [
													   "select2:select" => "function() {
															cargarpersona();
														}",
													   "select2:unselect" => "function() {
															$('#id_persona_evaluada').empty();
															$('#divresultados').html('');
														}" 
													]
												]);
											?>
										</div>
										
										<div class="col-md-2 text-left">
											<label>Personas evaluadas</label>
											<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Seleccione el modelo de prueba para completar la lista de personas evaluadas."></span>
										</div>
										<div class="col-md-4 text-left">
											<?php
												echo Select2::widget([
													'id' => 'id_persona_evaluada',
													'name' => 'id_persona_evaluada',
													'data' => $array_personas_prueba,
													'value' => $id_persona_evaluada,
													'language' => 'es',
													'size' => Select2::SMALL,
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

										<div class="col-md-1 text-right">
											<input type="button" id="consultar" name="consultar" value="Consultar" class="btn btn-success">
										</div>
									</div>
								</div>
							</div>

							<div id = "divresultados" class="row">
								<div class = "col-md-12 col-xs-12 text-right">
									<?php
										if($resultadopruebaempleado){
											echo Html::button('<i class="glyphicon glyphicon-export"></i> Descargar respuestas',
												[
												'id' => 'id_realizar_prueba',
												'class'=>'btn btn-xs btn-default',
												'onclick' => "descargaResultados('R')",
												'data-toggle'=>'tooltip',
												'data-placement'=>'bottom',
												'data-html' => 'true',
												'title' => '<label>Descargar respuestas</label>',
												'method' => 'post',
											]);
											echo "&nbsp";
											echo Html::button('<i class="glyphicon glyphicon-export"></i> Descargar consolidado',
												[
												'id' => 'id_realizar_prueba',
												'class'=>'btn btn-xs btn-default',
												'onclick' => "descargaResultados('C')",
												'data-toggle'=>'tooltip',
												'data-placement'=>'bottom',
												'data-html' => 'true',
												'title' => '<label>Descargar consolidado respuestas</label>',
												'method' => 'post',
											]);
										}
									?>									
								</div>

								<div class = "col-md-12 col-xs-12"><br/></div>

								<?php if($resultadopruebaempleado){?>
									<div class = "col-md-12 col-xs-12">
										<!-- Nav tabs -->
										<ul class="nav nav-tabs">
											<li class="active"><a href="#consolidadtoprueba" data-toggle="tab"><label>Consolidado prueba</label></a></li>
											<li><a href="#consolidadotematica" data-toggle="tab"><label>Consolidado temáticas</label></a></li>
											<li><a href="#consolidadopregunta" data-toggle="tab"><label>Consolidado Preguntas</label></a></li>
										</ul>

										<?php
											$array_data_tematicas = [];
											$labels_all = [
												'items' => [
													[
														'html' => 'Total respuestas prueba',
														'style' => [
															'left' => '50px',
															'top' => '18px',
															'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
														],
													],
												],
											];

											$labels = [
												'items' => [
													[
														'html' => 'Total respuestas temática',
														'style' => [
															'left' => '50px',
															'top' => '18px',
															'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
														],
													],
												],
											];

											$labels_pregunta = [
												'items' => [
													[
														'html' => 'Total respuestas por pregunta',
														'style' => [
															'left' => '50px',
															'top' => '18px',
															'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
														],
													],
												],
											];

											if($resultadopruebaempleado){
												$series_all = [];$categorias_all = [];
												foreach ($resultadopruebaempleado[$array_modelo_prueba[$id_modelo_prueba]] AS $nombre_tematica => $datatematica) {
													$categorias = [];
													$series = [];
													if(is_array($datatematica)){
														$categorias_all[] = strtoupper($nombre_tematica);
														$categorias[] = strtoupper($nombre_tematica);

														foreach($datatematica AS $nombre_pregunta => $datapreguntas){
															$series_all[] = [
																'type' => 'column',
																'name' => "TEMÁTICA : <em>".strtoupper($nombre_tematica)."</em> - RESPUESTA : <em>".strtoupper($datapreguntas['respuesta'])."</em>",
																'data' => [(int)$datapreguntas['repeticiones']],
															];

															$series[] = [
																'type' => 'column',
																'name' => strtoupper($datapreguntas['respuesta']),
																'data' => [(int)$datapreguntas['repeticiones']],
															];

															$categorias_pregunta[$datapreguntas['id_pregunta']] = $datapreguntas['pregunta'];
															$series_pregunta[$datapreguntas['id_pregunta']][] = [
																'type' => 'column',
																'name' => strtoupper($datapreguntas['respuesta']),
																'data' => [(int)$datapreguntas['repeticiones']],
															];
														}
														// echo "<pre>";print_r($categorias);//die;

														$array_data_tematicas[] = [
															'nombre_tematica' => strtoupper($nombre_tematica),
															'categorias' => $categorias,
															'series' => $series,
														];
													}
												}
											}
										?>

										<!-- Tab panes -->
										<div class="tab-content">
											<div class="tab-pane active" id="consolidadtoprueba">
												<br/><br/>
												<?php
													echo Highcharts::widget([
														'scripts' => [
															'modules/exporting',
															'themes/grid-light',
														],
														'options' => [
															'title' => [
																'text' => 'Consolidado respuestas "'.$array_modelo_prueba[$id_modelo_prueba].'"',
															],
															'xAxis' => [
																'categories' => $categorias_all,
																'crosshair' => true,
																// 'labels' => [
																  // 'rotation' => -25,
																  // 'align' => 'top'
																  // // 'autoRotation' => [-10, -20, -30, -40, -50, -60, -70, -80, -90]
																// ],
																
															],
															'labels' => $labels_all,
															'series' => $series_all,
														]
													]);
												?>
											</div>
											<div class="tab-pane" id="consolidadotematica">
												<br/><br/>
												<?php
													// echo "<pre>categorias : ";print_r($categorias);
													// echo "<pre>series : ";print_r($series);
													// echo "<pre>";print_r($array_data_tematicas);
													$cols = 6;
													$count = count($array_data_tematicas ?? []);
													if($count == 1){
														$cols = 12; 
													}

													foreach($array_data_tematicas AS $data){
														?><div class = "col-md-<?=$cols?> col-xs-12"><?php
															echo Highcharts::widget([
																'scripts' => [
																	'modules/exporting',
																	'themes/grid-light',
																],
																'options' => [
																	'title' => [
																		'text' => 'Respuestas temática "'.strtoupper($data['nombre_tematica']).'"',
																	],
																	'xAxis' => [
																		'categories' => $data['categorias'],
																		'crosshair' => true,
																		// 'labels' => [
																		  // 'rotation' => -25,
																		  // 'align' => 'top'
																		  // // 'autoRotation' => [-10, -20, -30, -40, -50, -60, -70, -80, -90]
																		// ],
																		
																	],
																	'labels' => $labels,
																	'series' => $data['series'],
																]
															]);
														?></div><?php
													}
												?>
											</div>
											<div class="tab-pane" id="consolidadopregunta">
												<br/><br/>
												<?php
													// echo "<pre>categorias : ";print_r($categorias_pregunta);
													// echo "<pre>series : ";print_r($series_pregunta);
													foreach($categorias_pregunta AS $id_pregunta => $nombre_pregunta){
														$categoria[0] = strtoupper($nombre_pregunta);
														$serie = $series_pregunta[$id_pregunta];
														// echo "<pre>categorias : ";print_r($categoria);
														// echo "<pre>series : ";print_r($serie);

														$cols = 6;
														?><div class = "col-md-<?=$cols?> col-xs-12"><?php
															echo Highcharts::widget([
																'scripts' => [
																	'modules/exporting',
																	'themes/grid-light',
																],
																'options' => [
																	'title' => [
																		'text' => 'Respuestas pregunta "'.strtoupper($nombre_pregunta).'"',
																	],
																	'xAxis' => [
																		'categories' => $categoria,
																		'crosshair' => true,
																		// 'labels' => [
																		  // 'rotation' => -25,
																		  // 'align' => 'top'
																		  // // 'autoRotation' => [-10, -20, -30, -40, -50, -60, -70, -80, -90]
																		// ],
																		
																	],
																	'labels' => $labels_pregunta,
																	'series' => $serie,
																]
															]);
														?></div><?php
													}
												?>
											</div>
										</div>
									</div>
								<?php }?>
							</div>
						<?php ActiveForm::end();?>
					</div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
var titulo_msj = '<label>Consolidado resultados prueba</label>';
var array_nota_ayuda = <?php echo json_encode($array_nota_ayuda, JSON_FORCE_OBJECT)?>;
$(document).ready(function(){
	$('#img_ayuda').click(function () {
		var cad_ayuda = '';
		$.each(array_nota_ayuda, function( index, value ) {
			cad_ayuda+= '<div class="alert alert-info"><span class="glyphicon glyphicon-bell"></span> <label style = "display: contents;">'+value+'</label></div>';
		});

		$('#ayuda .modal-body').html(cad_ayuda);

		$('#ayuda').modal('show');
		// Ocultar cajas para editar fechas en cada registro
		$('.kv-popover-active').popoverX('hide');
	});
	
    $('#consultar').click(function () {
        var $btn = $(this).button('loading');
        var data = [];

        var validar = 'S';
        $("select.obligatorio").each(function() {
			console.log(this)
			console.log($(this).val())
			
            if(!$(this).val())validar = 'N';
        });

        if(validar == 'N'){
            data['msg'] = '<label>Digite todos los datos del filtro</label>';
            lanzaRespuesta(titulo_msj, data);
            $btn.button('reset');
            return false;
        }

        $("#formulario").submit();
    });
});

function cargarpersona(){
	$('#loading').removeClass('hide');
    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fpersonasevaluadasxprueba'?>',
        type: 'post',
        dataType: "json",
        async: false,
        data: {
			'id_definicion_prueba':$("#id_modelo_prueba").val(),
			'permiso':'<?=json_encode($permisos)?>'
		},
        success: function (resp) {
			$("#id_persona_evaluada").empty();
            if(resp.success == 1){
                $.each(resp.msg, function( id_opcion, nom_opcion ){
                    $("#id_persona_evaluada").append(new Option(nom_opcion, id_opcion));
                });

                $("#id_persona_evaluada").val('').trigger('change');
            }else{
				$('#divresultados').html('');
				lanzaRespuesta(titulo_msj, resp);
            }

			$('#loading').addClass('hide');
        }
    });
}

function descargaResultados(modo){
	var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
	var form = $('<form class="hide" action="' + url + '" method="post">' +
	  '<input type="text" name="modulo" value="consolidadosresultadospruebas" />' +
	  '<input type="text" name="modo" value="'+modo+'" />' +
	  '<input type="text" name="id_definicion_prueba" value="'+$("#id_modelo_prueba").val()+'" />' +
	  '<input type="text" name="id_persona_evaluada" value="'+$("#id_persona_evaluada").val()+'" />' +
	  '</form>');
	$('body').append(form);
	$(form).submit();
}

</script>