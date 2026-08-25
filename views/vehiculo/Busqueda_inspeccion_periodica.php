<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\web\JsExpression;
use yii\helpers\Url;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_reporte_novedades-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($array_clase_alistamiento);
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

    label{
         height: auto !important;
    }

	.asterisco_oblig{
		top: 10px !important;
	}
</style>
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

    Modal::begin([
        'header'=>'<label><h5>Crear Inspección</h5></label>',
        'footer'=>'
			<label><button id="Cancelar" name="Cancelar" class="btn btn-xs btn-default" data-dismiss="modal">Cancelar</button></label>
			<label><button id="Aceptar" name="Cancelar" class="btn btn-xs btn-primary" onclick="CrearInspeccion()">Aceptar</button></label>
		',
        'id'=>'formato',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false, 'class' => 'modal'],
    ]);
		if(count($array_clase_alistamiento)==1){
			foreach($array_clase_alistamiento AS $data){
				$value = $data;
			}
		}

		echo '<div class="row">';
			echo '<div class="col-md-12 col-xs-12">';
				echo '<div class="col-md-2">';
					echo Html::label('Tipo');
				echo '</div>';
				echo '<div class="col-md-10">';
					echo Select2::widget([
						'id' => 'clase_alistamiento_modal',
						'name' => 'clase_alistamiento_modal',
						'data' => $array_clase_alistamiento,
						'value' => $value,
						'language' => 'es',
						'options' => [
							'placeholder' => 'Seleccione Tipo Inspección ...',
							'class' => 'requerido',
							'data-id' => 'Estado Novedad',
						],
						'pluginOptions' => [
							// 'allowClear' => true, 
							'multiple' => false,
						],
						'pluginEvents' => [
							"select2:select" => "function() {

							}",
							"select2:unselect" => "function() {

							}" 
						]
					]);
					echo '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				echo '</div>';

				echo '<div class="col-md-12 clearfix"><br/></div>';

				echo '<div class="col-md-2">';
					echo Html::label('Nombre');
				echo '</div>';
				echo '<div class="col-md-10">';
					echo Select2::widget([
						'id' => 'id_tipo_alistamiento_modal',
						'name' => 'id_tipo_alistamiento_modal',
						'data' => $array_nombre_alistamiento,
						'language' => 'es',
						'options' => [
							'placeholder' => 'Seleccione Nombre Inspección ...',
							'class' => 'requerido',
							'data-id' => 'Estado Novedad',
						],
						'pluginOptions' => [
							// 'allowClear' => true, 
							'multiple' => false,
						],
						'pluginEvents' => [
							"select2:select" => "function() {

							}",
							"select2:unselect" => "function() {

							}" 
						]
					]);
					echo '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
				echo '</div>';

				echo '<div class="col-md-12 clearfix"><br/></div>';

				echo '<div class="col-md-12">';
					echo '<div id = "errorcrearinspeccionmodal" class="alert alert-danger hide" role="alert"><label><b>Error!</b> Seleccione los campos obligatorios <span class="glyphicon glyphicon-asterisk  text-danger"></span></label></div>';
				echo '</div>';
				
			echo '</div>';
		echo '</div>';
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
					<?php
						if(isset($permisos[2])){
							echo '<p><h6>';
							echo Html::button('<i class="glyphicon glyphicon-file"></i> Crear Inspección periodica', [
								'id' => 'masiva', 
								'type' => 'button', 
								'class' => 'text-primary btn btn-primary',
								"data-toggle" => "tooltip", 
								"data-placement" => "top", 
								"data-html" => "true", 
								"data-original-title" => "<label>Crear nueva inspección</label>",
								'onclick' => "crearDocumento()"
							]);
							echo '</h6></p>';
						}
					?>

                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=vehiculo%2Finspeccionperiodica', 'id' => '', 'method' => 'post',]); ?>
								<div class="col-md-3"><label><b>Tipo Inspección</b></label></div>  
								<div class="col-md-9">
									<?php
										if(count($array_clase_alistamiento)==1){
											foreach($array_clase_alistamiento AS $data){
												$value = $data;
											}
										}

										echo Select2::widget([
											'id' => 'clase_alistamiento',
											'name' => 'clase_alistamiento',
											'data' => $array_clase_alistamiento,
											'value' => $value,
											'language' => 'es',
											'options' => [
												'placeholder' => 'Seleccione Tipo Inspección ...',
												'class' => 'requerido',
												'data-id' => 'Estado Novedad',
											],
											'pluginOptions' => [
												'allowClear' => true, 
												'multiple' => false,
											],
											'pluginEvents' => [
											    "select2:select" => "function() {

												}",
											    "select2:unselect" => "function() {

												}" 
											]
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

								<div class="col-md-3"><label><b>Nombre Inspección</b></label></div>  
								<div class="col-md-9">
									<?php
										echo Select2::widget([
											'id' => 'id_tipo_alistamiento',
											'name' => 'id_tipo_alistamiento',
											'data' => $array_nombre_alistamiento,
											'language' => 'es',
											'options' => [
												'placeholder' => 'Seleccione Nombre Inspección ...',
												'class' => 'requerido',
												'data-id' => 'Estado Novedad',
											],
											'pluginOptions' => [
												'allowClear' => true, 
												'multiple' => false,
											],
											'pluginEvents' => [
											    "select2:select" => "function() {

												}",
											    "select2:unselect" => "function() {

												}" 
											]
										]);
									?>
								</div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Fecha Inicio</b></label></div>  
                                <div class="col-md-3">
                                    <?php
                                        echo DatePicker::widget([
                                            'name' => 'fecha_inicio',
                                            'id' => 'fecha_inicio',
                                            // 'type' => DatePicker::TYPE_INPUT,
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
                                                    $('#fecha_final').parent().kvDatepicker('setStartDate',$('#fecha_inicio').val());
                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>
                                <div class="col-md-1 text-center">
                                    <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo DatePicker::widget([
                                            'name' => 'fecha_final',
                                            'id' => 'fecha_final',
                                            // 'type' => DatePicker::TYPE_INPUT,
                                            'options' => ['placeholder' => 'Fecha final'],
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
                                                }"
                                            ]
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                <div class="col-md-3"><label><b>Activo/vehículo</b></label></div>
                                <div class="col-md-9">
                                    <?php
                                        $array = [];
                                        foreach ($vehiculos_empresa as $key => $value) {
                                            foreach ($value as $key1 => $value1) {
                                                if($key1 <> 'nombre')
                                                  $array[$value['nombre']] = $value1;
                                            }
                                        }
                                        echo Select2::widget([
                                            'id' => 'id_activo',
                                            'name' => 'id_activo',
                                            'data' => $array,
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione activo ...',
                                                'class' => 'requerido',
                                                'data-id' => 'Activo/vehículo',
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

                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="text-right col-md-12">
                                    <button id="Enviar" type="submit" class="btn btn-primary">Realizar busqueda</button>
                                </div><br/>

								<div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                            <?php ActiveForm::end();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php //echo "<pre>";print_r($items_aprobados);?>
<script type="text/javascript">
	var titulo_msj = '<label>Busqueda Tareas</label>';
	$(document).ready(function(){
		$('#Enviar').click(function () {
			$('#loading').removeClass('hide');
			var $btn = $(this).button('loading');
			data = [];
			if(!$('#clase_alistamiento').val()){
                data['success'] = 0;
                data['msg'] = '<label>Se debe elegir el tipo de Inspección para realizar la busqueda</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
			}

			if(!$('#fecha_inicio').val() || !$('#fecha_final').val()){
                data['success'] = 0;
                data['msg'] = '<label>Se debe elegir un rango de fechas para realizar la busqueda</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
			}

			if(diasEntreFechas($('#fecha_inicio').val(), $('#fecha_final').val()) > 365){
				data['success'] = 0;
				data['msg'] = '<label>El rango de fechas de reporte no puede ser mayor a un año. <br/><small class="text-danger"><b>Entre la fecha de inicio y fin, no puede haber más de un año</b></small></label>';
				event.preventDefault();
				$btn.button('reset');
				$('#loading').addClass('hide');
				lanzaRespuesta(titulo_msj, data);return false;
			}

			var dato_digitado = 'N';
			$(".panel-body input, select, textarea").each(function() {
				valor = this.value;
				if(this.id == 'origen' || this.id == 'metodo'){
					valor = null;
				}else{
					if(this.value != '')
						dato_digitado = 'S';
				}
			});

            if(dato_digitado == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Se debe elegir por lo menos un parámetro para realizar la busqueda</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }
		}); 
	});

	function crearDocumento(){
		// $('#clase_alistamiento_modal').val(null).trigger('change');
		$('#id_tipo_alistamiento_modal').val(null).trigger('change');
        $("#formato").modal('show');
	}

	function CrearInspeccion(){
		// alert($('#clase_alistamiento_modal').val());
		// alert($('#id_tipo_alistamiento_modal').val());

        $('#errorcrearinspeccionmodal').addClass('hide');
		data = [];
		if($('#clase_alistamiento_modal').val() && $('#id_tipo_alistamiento_modal').val()){
			// Construye la URL con los parámetros
			var url = '<?=Yii::$app->request->baseUrl?>/index.php?r=vehiculo/formularioinspeccionperiodica&c=' + $('#id_tipo_alistamiento_modal').val() + '&cal=' + $('#clase_alistamiento_modal').val();

			// Redirecciona a la nueva URL
			window.location.href = url;
		}else{
            $('#errorcrearinspeccionmodal').removeClass('hide');
            return false;
		}
	}
</script>