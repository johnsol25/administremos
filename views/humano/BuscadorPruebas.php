<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\widgets\FileInput;

//exit("FIN");
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Buscador Pruebas-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}
$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];


$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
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

ActiveForm::begin(['action' =>'index.php?r=humano%2Frealizaprueba', 'id' => '', 'method' => 'post']);
    Modal::begin([
        'header'=>'<h4><label>REALIZAR NUEVA PRUEBA</label></h4>',
        'footer'=>'<button type="submit" id="enviar" class="btn btn-primary">Continuar</button>',
        'id'=>'realizarprueba',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
        ]);
        ?>
			<input type = "hidden" id = "id_form" name = "id_form" value = "<?=$creacion_cargue['id']?>">
			<table style=" width: 97%">
				<tr>
					<th style="width:30%">
						<label>Modelo de prueba</label>
					</th>
					<td>
						<?php
							echo Select2::widget([
								//ID de la definicion prueba
								'id' => 'id_tipo_prueba',
								'name' => 'id_tipo_prueba',
								'data' => $array_modelo_prueba,
								'value' => (isset($data['id_definicion_prueba']))?$data['id_definicion_prueba']:'',
								'language' => 'es',
								'options' => [
									'multiple' => false, 
									'placeholder' => 'Seleccione Modelo...',
									'class' => 'requerido ',
									'data-id' => 'Tipo prueba',
								],
								'pluginOptions' => ['allowClear' => true,
									'theme' => "krajee",
								],
								'pluginEvents' => [
								   "select2:select" => "function(e) {
										cargarpersona();
									}",
									"select2:unselect" => "function(e) {

									}",
									"select2:opening" => "function(e){
										$('#realizarprueba').removeAttr('tabindex', '-1');
									}",
									"select2:close" => "function(e){
										$('#realizarprueba').attr('tabindex', '-1');
									}",
								]
							]);
						?>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					</td>
				</tr>
				<tr>
					<th style="width:30%">
						<label>Persona a evaluar</label>
					</th>
					<td>
						<?php
							echo Select2::widget([
								'id' => 'id_persona_evaluada',
								'name' => 'id_persona_evaluada',
								'language' => 'es',
								'options' => [
									'multiple' => false, 
									'placeholder' => 'Seleccione Persona a evaluar...',
									'class' => 'requerido ',
									'data-id' => 'Evaluado',
								],
								'pluginOptions' => [
									'allowClear' => true
								],
								'pluginEvents' => [
								   "select2:select" => "function(e) {
										
									}",
									"select2:unselect" => "function(e) {

									}",
									"select2:opening" => "function(e){
										$('#realizarprueba').removeAttr('tabindex', '-1');
									}",
									"select2:close" => "function(e){
										$('#realizarprueba').attr('tabindex', '-1');
									}",
								]
							]);
						?>
						<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
					</td>
				</tr>
			</table>
			<br/>
			<div id = "errorrealizarprueba" class="alert alert-danger text-left hide" role="alert"><label><b>Error!</b> Seleccione la información para realizar la prueba</label></div>
        <?php
    Modal::end();
ActiveForm::end();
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
					<p>
						<?php
							if(isset($permisos[2])){
								echo Html::button(' Realizar prueba',
									[
									'id' => 'id_realizar_prueba',
									'class'=>'btn btn btn-secondary',
									'onclick' => 'realizarprueba()',
									'data-toggle'=>'tooltip',
									'data-placement'=>'bottom',
									'data-html' => 'true',
									'title' => '<label>Realizar Prueba</label>',
									'method' => 'post',
								]);
							}
						?>
					</p>

                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA DE PRUEBAS</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=humano%2Flistapruebas', 'id' => $id_form, 'method' => 'post',]); ?>
                                <br/>
                                    <input type="text" id="id_form" name="id_form" class="hidden" value=<?=$id_form?>>
                                
                                <div class="col-md-3"><label><b>Fecha realización de la prueba</b></label></div>  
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
                                                'endDate' => '+1d',
                                                'datesDisabled' => '+1d', 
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
                                <div class="col-md-3"><label><b>Nombre del evaluado</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_evaluado',
                                            'name' => 'id_evaluado',
                                            'data' => $array_empleado,
                                            'value' => (isset($data['id_empleado']))?$data['id_empleado']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione persona evaluada...',
                                                'class' => 'requerido ',
                                                'data-id' => 'evaluado',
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

                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-3"><label><b>Nombre del evaluador</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_evaluador',
                                            'name' => 'id_evaluador',
                                            'data' => $array_empleado,
                                            'value' => (isset($data['id_empleado']))?$data['id_empleado']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione evaluador...',
                                                'class' => 'requerido ',
                                                'data-id' => 'evaluador',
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


                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-3"><label><b>Empresa</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'grupo_trabajo',
                                            'name' => 'grupo_trabajo',
                                            'data' => $array_grupo_trabajo,
                                            'value' => (isset($data['nombre']))?$data['nombre']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Empresa...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Grupo trabajo',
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

                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-3"><label><b>Tipo de prueba</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'tipo_prueba',
                                            'name' => 'tipo_prueba',
                                            'data' => $array_tipo_prueba,
                                            'value' => (isset($data['tipo_prueba']))?$data['tipo_prueba']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Tipo de Prueba...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Tipo prueba',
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

                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-3"><label><b>Estado prueba</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'estado_prueba',
                                            'name' => 'estado_prueba',
                                            'data' => $array_estado_prueba,
                                            'value' => (isset($data['estado_prueba']))?$data['estado_prueba']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Estado de Prueba...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Grupo trabajo',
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
                            <?php ActiveForm::end();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
function realizarprueba(){
    $("#realizarprueba").modal('show');
}

function cargarpersona(){
    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fcargosxprueba'?>',
        type: 'post',
        dataType: "json",
        async: false,
        data: {
			'id_definicion_prueba':$("#id_tipo_prueba").val(),
			'permiso':'<?=$permisos[38]?>'
		},
        success: function (resp) {
            if(resp.success == 1){
                var cadena = '';
                var data_empleados = [];
                var nueva=[];
                $("#id_persona_evaluada").empty();

                $.each(resp.msg, function( id_opcion, nom_opcion ){
                    data_empleados[id_opcion] = nom_opcion;
                    $("#id_persona_evaluada").append(new Option(nom_opcion, id_opcion));
                });

                $("#id_persona_evaluada").val('').trigger('change');

            }else{
            }
        }
    });
}
</script>