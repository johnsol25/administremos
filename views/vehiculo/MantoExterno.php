<?php

/* @var $this yii\web\View */
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\ActiveForm;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\data\ArrayDataProvider;
use kartik\file\FileInput;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker;
use yii\widgets\MaskedInput;    // http://demos.krajee.com/masked-input
use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista MantoExterno-activo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();


// print_r($vehiculos_empresa);die;
$array_vehiculos = [];
foreach ($vehiculos_empresa as $key => $value) {
    foreach ($value as $key1 => $value1) {
        if($key1 <> 'nombre')
          $array_vehiculos[$value['nombre']] = $value1;  
    }
}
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

    #ultimo_km{
        position: relative;
        top: -12px;
        font-size: 0.8em;  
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

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-md',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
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
                    <div class="col-md-12">
                        <ul class="nav nav-tabs" id="myTabs" role="tablist">
                            <li role="presentation" class="active"><a href="#home" id="home-tab" role="tab" data-toggle="tab" aria-controls="home" aria-expanded="true">Listado</a></li> 
                            <li role="presentation" class=""><a href="#profile" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile" aria-expanded="false">Registrar</a></li>
                        </ul>
                        <div class="tab-content" id="myTabContent"> 
                            <div class="tab-pane fade active in" role="tabpanel" id="home" aria-labelledby="home-tab">
                                <div class="col-md-12 clearfix"><br></div>
                                <div class="text-right col-md-12">
									<button type="button" onclick="descargaExcel()" class="btn btn-default btn-sm dropdown-toggle" title="Exportar" style="float: right"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
								</div>
                                <!-- TABLA DATOS -->
                                <div class="col-md-12"></div>
                                <div class="col-md-12 col-xs-12" style="overflow-x:auto;">
                                    <?= GridView::widget([
                                        'dataProvider' => $dataProvider,
                                        'filterModel' => $searchModel,
                                        'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
                                        'columns' => [
                                            // 'id_manto_externo',
                                            [
                                                'attribute' => 'id_solicitud_trabajo',
                                                'vAlign'=>'middle',
                                                'hAlign' => 'center',
												'headerOptions' => ['style' => 'width: 100px !important'],
												'contentOptions'=>[ 'style' => 'width: 100px !important'],
                                                'value' => function ($model) {
                                                    return empty($model->id_solicitud_trabajo)?'-':$model->id_solicitud_trabajo; 
                                                },
                                            ],
                                            [
                                                'attribute' => 'codigo',
                                                'vAlign'=>'middle',
												'hAlign' => 'center',
												'headerOptions' => ['style' => 'width: 100px !important'],
												'contentOptions'=>[ 'style' => 'width: 100px !important'],
                                            ],
                                            [
                                                'label' => 'Vlr Variable Control',
                                                'attribute' => 'kilometraje',
                                                'vAlign'=>'middle',
                                                'hAlign' => 'center',
												'headerOptions' => ['style' => 'width: 150px !important'],
												'contentOptions'=>[ 'style' => 'width: 150px !important'],
                                            ],
                                            'observaciones',
                                            [
                                                'attribute' => 'fecha_creacion',
                                                'vAlign'=>'middle',
                                                'hAlign' => 'center',
												'headerOptions' => ['style' => 'width: 150px !important'],
												'contentOptions'=>[ 'style' => 'width: 150px !important'],
                                            ],
                                            [
                                                'class' => 'yii\grid\ActionColumn',
                                                // 'header' => 'Acción',
												'headerOptions' => ['style' => 'width:1%font-size:12px !important;'],
												'contentOptions'=>[ 'style'=>'width: 1%;font-size:12px !important;'],
                                                'template' => '{reporte}',
                                                'buttons' => [
                                                    'reporte' => function ($url, $model, $key) {
                                                        return 
                                                        Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span>', 
                                                            ['pdfreportemanto'], 
                                                            [
                                                                'title' => 'Descargar mantenimiento',
                                                                'data-method' => 'POST',
                                                                'data-params' => ['id_manto_externo' => $model->id_manto_externo],
                                                                'data-pjax' => '0',
                                                            ],
                                                            ['class' => 'btn btn-default']);	
                                                    },
                                                ],
                                            ]
                                        ],
                                    ]); ?>
                                </div>
                            </div>
                            <?php if(isset($permisos[2])){?>
                            <div class="tab-pane fade" role="tabpanel" id="profile" aria-labelledby="profile-tab">
                            <?php $form = ActiveForm::begin(['id' => 'MantoExterno', 'method' => 'post']); ?>
                                <div class="col-md-12 clearfix"><br/></div>
                                <div class="col-md-5">
                                    <?= $form->field($model, 'id_activo')->widget(Select2::classname(), [
                                            'data' => $array_vehiculos,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione ...', ],
                                            'pluginOptions' => ['allowClear' => true],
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
                                <div class="col-md-2">
                                    <?= $form->field($model, 'kilometraje')->textInput(['maxlength' => true]) ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                    <label class="text-primary" id="ultimo_km"></label>
                                </div>

                                <div class="col-md-3">
                                    <?= $form->field($model, 'id_solicitud_trabajo')->widget(Select2::classname(), [
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione la solicitud ...', ],
                                            'pluginOptions' => ['allowClear' => true],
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

                                <div class="col-md-2">
                                    <?= $form->field($model, 'costo')->widget(\yii\widgets\MaskedInput::className(), [
                                            'clientOptions' => [
                                                'placeholder' => '$',
                                                'alias' =>  'decimal',
                                                'groupSeparator' => ',',
                                                'autoGroup' => true,
                                                // 'clearMaskOnLostFocus' => false
                                            ],
                                        ]);
                                    ?>
                                </div>

								<div class="col-md-12 clearfix"></div>

								<div class = "col-md-3 col-xs-12">
									<label>Fecha Inicio Ejecución</label>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<br/>
									<?=DateTimePicker::widget([
											'id' => 'fecha_inicio_ot',
											'name' => 'fecha_inicio_ot',
											'value' => $data_ultimoestado_ot['fecha_inicio'],
											// 'removeButton' => false,
											// 'pickerButton' => false,
											// 'pickerButton' => ['icon' => 'time'],
											'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
											'options' => ['placeholder' => 'Seleccione ...'],
											'pluginOptions' => [
												'autoclose' => true,
												'format' => 'yyyy-mm-dd hh:ii',
												'autoWidget' => true,
												'todayHighlight' => true,
											],
											'pluginEvents' => [
											   "show" => "function(e) {

												}"
											]
										]);
									?>
								</div>

								<div class = "col-md-3 col-xs-12">
									<label>Fecha Fin Ejecución</label>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<br/>
									<?=DateTimePicker::widget([
											'id' => 'fecha_final_ot',
											'name' => 'fecha_final_ot',
											'value' => $data_ultimoestado_ot['fecha_fin'],
											// 'removeButton' => false,
											// 'pickerButton' => false,
											// 'pickerButton' => ['icon' => 'time'],
											'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
											'options' => ['placeholder' => 'Seleccione ...'],
											'pluginOptions' => [
												'autoclose' => true,
												'format' => 'yyyy-mm-dd hh:ii',
												'autoWidget' => true,
												'todayHighlight' => true,
											],
											'pluginEvents' => [
											   "show" => "function(e) {

												}"
											]
										]);
									?>
								</div>

                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="col-md-12">
                                    <?= $form->field($model, 'observaciones')->textarea(['rows' => 6]) ?>
                                </div>
                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="col-md-12"><label>Soportes</label><br>
                                    <?php
                                        echo FileInput::widget([
                                            'name' => 'Evidencias',
                                            'options'=>[
                                                'enctype' => 'multipart/form-data',
                                                'multiple'=>true,
                                            ],
                                            'language' => 'es',
                                            'pluginOptions' => [
                                                'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                                'previewClass' => "bg-warning",
                                                'overwriteInitial'=>true,
                                                'minFileCount' => 0,
                                                'maxFileCount' => 6,
                                                // 'showCaption' => false,
                                                'uploadUrl' => Url::to(['/vehiculo/guardadosoportemantoexterno']),
                                                'showUpload' => false,
                                                'showRemove' => false,
                                                // 'showDelete' => false,
                                                'browseClass' => 'btn btn-primary btn-block',
                                                'initialPreviewAsData'=> true,
                                                'allowedFileExtensions' => ["jpg", "png","jpeg","pdf"],
                                                'purifyHtml' => true,
                                                'uploadExtraData' => [
                                                    'nombre_modulo' => 'manto_externo',
                                                ],
                                            ],
                                            'pluginEvents'=>[
                                               "fileloaded" => "function(event, file, previewId, index, reader) {
                                                    $('#Guardar').removeAttr('disabled');
                                                }",
                                               "fileerror"=>"function(event, data, msg) {
                                                    $('#Guardar').attr('disabled','disabled');
                                                }",
                                            ],
                                        ]);
                                    ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                </div>

                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="col-md-12 text-right">
                                    <?= Html::Button('Guardar registro', ['id' => 'Guardar', 'name' => 'Guardar', 'class' => 'btn btn-primary']) ?>
                                </div>
                                <input type="hidden" name="archivos" id="archivos">
                            <?php ActiveForm::end(); ?>
                            </div>
                            <?php } ?>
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
?>
<script type="text/javascript">
var titulo_msg = '<label>Registro Mantenimiento</label>';var ultimo_km = '';
$(function() {
    var data = [];
    $("#mantoexterno-id_activo").change(function() {
		variablesControl(this.value);
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fsolicitudesactivo'?>',
            type: 'post',
            dataType: "json",
            async: false,
            data: {'id_activo' : this.value},
            success: function (data) {
                if(data.success == 1){
                    $('#mantoexterno-id_solicitud_trabajo').find('option').remove().end();
                    $("#mantoexterno-id_solicitud_trabajo").append(new Option('', ''));
                    $.each(data.msg,function (i1,v1) {
                        $("#mantoexterno-id_solicitud_trabajo").append(new Option(v1, i1));
                    });
                }
            }
        });
    });

	//Recorre campos buscando validaciones modelo
	$("#Guardar").hover(function() {
		$(".panel-body input, select").each(function() {
			$("#"+this.id).select();
			$("#"+this.id).blur();
			$(".datepicker").datepicker("hide");
		});
		$(this).focus();
	});

    $("#Guardar").click(function() {
        var data = [];
        var $btn = $(this).button('loading');

		//validar que se haya diligenciado todos los datos obligatorios segun el modelo
		var datos_completos = 'S';var pestana = '';
		$(".panel-body input, select").each(function() {
			if(($(this).attr('aria-required') == 'true' && !$(this).val()) || $(this).attr('aria-invalid') == 'true'){
				pestana = '<label>Falta campos por llenar que son obligatorios</label>';
				datos_completos = 'N';
				$(this).select();$(this).focus();$(this).blur();
			}
		});
		if(datos_completos == 'N'){
			data['success'] = 0;
			data['msg'] = pestana;
			event.preventDefault();
			$btn.button('reset');
			$('#loading').addClass('hide');
			lanzaRespuesta(titulo_msg, data);return false;
		}

       if(!$('#mantoexterno-id_activo').val()){
            data['success'] = 0;
            data['msg'] = '<label>Elija el activo al cual pertenece la orden de trabajo</label>';
            lanzaRespuesta(titulo_msg, data);
            $btn.button('reset');
            return false;
        }

        if(!$('#mantoexterno-kilometraje').val()){
            data['success'] = 0;
            data['msg'] = '<label>Digite el vlr variable de control del activo</label>';
            lanzaRespuesta(titulo_msg, data);
            $btn.button('reset');
            return false;
        }

        if($('#mantoexterno-kilometraje').val() <= ultimo_km){
            data['success'] = 0;
            data['msg'] = 'Valor de la variable de control del activo no válido';
            lanzaRespuesta(titulo_msg, data);
            $btn.button('reset');
            return false;
        }

        if (!/^([0-9])*$/.test($('#mantoexterno-kilometraje').val())){
            data['success'] = 0;
            data['msg'] = 'Valor de la variable de control no válido';
            lanzaRespuesta(titulo_msg, data);
            $btn.button('reset');
            return false;
        }

		// fecha inicio no puede ser menor a la fecha final
		if(!$('#fecha_inicio_ot').val() || !$('#fecha_final_ot').val()){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>Seleccione la fecha inicio y fecha fin de ejecución.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo_msg, data);
			$btn.button('reset');
			return false;
		}

		// fecha inicio no puede ser menor a la fecha final
		if(diasEntreFechas($('#fecha_inicio_ot').val(), $('#fecha_final_ot').val())<0){
			$("#loading").addClass("hide");
			data['success'] = 0;
			data['msg'] = '<label>La fecha fin <em>'+$('#fecha_final_ot').val()+'</em>, es menor a la fecha inicio <em>('+$('#fecha_inicio_ot').val()+')</em>.</label>';
			$btn.button('reset');
			lanzaRespuesta(titulo_msg, data);
			$btn.button('reset');
			return false;
		}

        if($(".kv-preview-thumb").length == 0){
            data['msg'] = '<label>Debe agregar el soporte de la realización de la orden de trabajo</label>';
            lanzaRespuesta(titulo_msg, data);
            $btn.button('reset');
            return false;
        }

        msg = validarFileInput();
        if(msg !=''){
            data['msg'] = msg;
            lanzaRespuesta(titulo_msg, data);
            $btn.button('reset');
            return false;
        }

        array_archivos = [];
        $(".file-caption-info").each(function(){
            array_archivos[array_archivos.length] = $(this).html();
        });

        $('#archivos').val(array_archivos);
        $("#MantoExterno").submit();
        // $btn.button('reset');
    });
});

function variablesControl(id_activo){
	$('#mantoexterno-kilometraje').val('');
	$('#ultimo_km').html('Último registro: -');

	// Consultar información variable control para realizar validaciones
	if(id_activo){
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
			type: 'post',
			async: false, 
			dataType: "json",
			data: {'id_activo': id_activo},
			success: function (resp) {
				if(resp){
					$.each(resp[id_activo], function (i,v) {
						if(v.num_variable == 1){
							id_variable_capturada = i;
							titulo_variable = v.nombre_variable;
							valor_minimo = v.ValorMin;
							valor_maximo = v.ValorMax;
							valor_variable = v.valor_var;
							fecha_inferior = v.fecha_inferior.split(' ')[0].split('-');
							iedKms = v.iedKms
						}
					});

					var aFecha1 = fecha_inferior;				
					var aFecha2 = hoy().split('-');
					var fFecha1 = Date.UTC(aFecha1[0],aFecha1[1]-1,aFecha1[2]);
					var fFecha2 = Date.UTC(aFecha2[0],aFecha2[1]-1,aFecha2[2]);
					var dif = fFecha2 - fFecha1;
					var dias = Math.floor(dif / (1000 * 60 * 60 * 24));
					// console.log(dias);
					valor_maximo = parseFloat(valor_variable)+((dias*parseFloat(iedKms))+parseFloat(iedKms));

					// $('#alistamiento-id_variable_control').val(id_variable_capturada);
					$('label[for=mantoexterno-kilometraje]').html('valor '+titulo_variable);
					$('#mantoexterno-kilometraje').val(valor_maximo);

					//Validar que el ied no sea mayor al maximo definido en el formulario de activo
					var data = [];
					if(valor_maximo == -1){
						$('#mantoexterno-kilometraje').val(0);
						data['success'] = 0;
						data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo. Revise los incrementos</label>';
						lanzaRespuesta(titulo_msg, data);
					}

					$('#ultimo_km').html('Último registro: '+valor_variable);
					ultimo_km = valor_variable;
				}
			}
		});
	}
}

function descargaExcel(){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="mantoexterno" />' +
      '<input type="text" name="id_area" value="<?= Yii::$app->params['id_area_gestion_activos']?>" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
    }
</script>