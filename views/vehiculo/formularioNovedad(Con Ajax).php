<?php

use yii\helpers\Html;
use yii\bootstrap\Modal;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\file\FileInput;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model app\models\Alistamiento */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista formularioRevision-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}
// echo "<pre>->";print_r($vehiculos_empresa);die;
// echo "<pre>->";print_r($variables_vehiculos_empresa);die;
?>
<style type="text/css">
    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
    }

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }
    img {
        max-width: 100%;
        height: auto;
        width: auto/9; /* Bug de ie8 */
    }

    .popover{
        max-width:700px;
    }
</style>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>


<!-- http://indrimuska.github.io/jquery-editable-select/ -->
<script src="//code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="//rawgithub.com/indrimuska/jquery-editable-select/master/dist/jquery-editable-select.min.js"></script>
<link href="//rawgithub.com/indrimuska/jquery-editable-select/master/dist/jquery-editable-select.min.css" rel="stylesheet">

<div class = "container" id="container_panel">
    <div class="container">
        <nav id="MenuPrincipal" class="navbar navbar-inverse sidebar" role="navigation" style="position: absolute;height: auto;top: 72px;left: 4px;z-index: 1000;">
            <div class="container-fluid">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#">Menú Módulo</a>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1">
                    <ul class="nav navbar-nav">
                        <?php
                        foreach ($array_menu as $key => $value) {
                            if(isset($value['opciones'])){//echo "<pre>";print_r($value['opciones']);
                                foreach ($value['opciones'] as $nombre => $items) {//echo "<pre>";print_r($items);
                                    if(isset($items['opciones'])){
                                         $link = '';
                                        ?>
                                        <li class="dropdown" style="font-size:0.9em">
                                            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><?= $items['nombre']?><span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-cog"></span></a>
                                            <ul class="dropdown-menu forAnimate" role="menu">
                                            <?php
                                            foreach ($items['opciones'] as $nombre1 => $items1) {
                                                if(isset($items1['opciones'])){
                                                    //Agregar recorrido a nuevo nivel
                                                }else{

                                                    if(Strlen($items1['nombre'])>28) 
                                                        $items1['nombre'] = substr($items1['nombre'], 0, 28) . "<br>". substr($items1['nombre'] , 28);
                                                    
                                                    $link = $value['url'].'/'.$items1['url'];
                                                    echo "<li style='font-size:0.9em'>".Html::a($items1['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', [$link], ['style'=>'font-size:0.9em'])."</li>";
                                                }
                                            }
                                            ?>
                                            </ul>
                                        </li>
                                        <?php
                                    }else{
                                        $link = $value['url'].'/'.$items['url'];
                                        echo "<li style='font-size:0.9em'>".Html::a($items['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', [$link], ['style'=>'font-size:0.9em'])."</li>";
                                    }
                                }  
                            }
                        }
                        ?>
                        <li><?= Html::a('Menú principal <span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', ['/site/menu'], ['style'=>'font-size:0.9em']);?></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><?= Html::encode($modulo) ?></h4></div>
                <div class="panel-body">
                <?php $form = ActiveForm::begin([
                    // 'action' => '', 
                    'id' => 'form-revision', 
                    'method' => 'post',
                    'enableClientValidation' => true,
                    'options'=>['enctype'=>'multipart/form-data'] // important
                ]); ?>

                    <div class = "hide">
						<?= $form->field($model, 'id_variable_control')->hiddenInput(['value' => '']) ?>
						<?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
						<!-- NO modificar fecha reporte porque se utiliza para capturar el momento cuando se inicia el alistamiento-->
                        <?= 1;/*$form->field($model, 'fecha_reporte')->hiddenInput(['value' => date('Y-m-d H:i:s')])*/ ?>
                        <?= $form->field($model, 'id_pregunta')->hiddenInput(['value' => '']) ?>
                        <?= $form->field($model, 'novedad')->hiddenInput(['value' => '']) ?>
                        <?= $form->field($model, 'instruccion_recibida')->hiddenInput(['value' => '']) ?>
						<input type = "hidden" id = "id_pregunta" name = "id_pregunta">
					</div>

                    <!--div class="col-md-2"><label><b>Fecha reporte</b></label><label class="form-control text-center"><?=date('Y-m-d')?></label></div-->
                    <div class="col-md-3">
						<?=$form->field($model, 'fecha_reporte')->widget(DatePicker::classname(), [
							'options' => ['placeholder' => 'Seleccione'],
							'readonly' => true,
							'language' => 'es',
							'value' => date('Y-m-d'),
							'pluginOptions' => [
								'format' => 'yyyy-mm-dd',
								'todayHighlight' => true,
								'autoclose' => true,
								'endDate' => 'now',
							],
							'pluginEvents' => [
							   "changeDate" => "function(e) {
									$.each(variables_vehiculos_empresa[$('#alistamiento-id_activo').val()],function (i,v) {
										if(v.num_variable == 1){	
											// console.log(v);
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
									var aFecha2 = $('#alistamiento-fecha_reporte').val().split('-');
									var fFecha1 = Date.UTC(aFecha1[0],aFecha1[1]-1,aFecha1[2]);
									var fFecha2 = Date.UTC(aFecha2[0],aFecha2[1]-1,aFecha2[2]);
									var dif = fFecha2 - fFecha1;
									var dias = Math.floor(dif / (1000 * 60 * 60 * 24));
									// console.log(dias);
									valor_maximo = parseFloat(valor_variable)+((dias*parseFloat(iedKms))+parseFloat(iedKms));

									$('#alistamiento-valor_variable').val(valor_maximo);
								}"
							]
						]);
						?>
					</div>
	
                    <div class="col-md-4">
							<?=$form->field($model, 'id_activo')->widget(Select2::classname(), [
								'options' => ['id' => 'id_activo', 'multiple'=>false, 'placeholder' => 'Seleccione activo ...'],
								'pluginOptions' => [
									'allowClear' => true,
									'minimumInputLength' => 3,
									'language' => 'es',
									'ajax' => [
										'url' => \yii\helpers\Url::to(['activolist']),
										'dataType' => 'json',
										'data' => new JsExpression('function(params) { return {q:params.term}; }'),	
									],
									'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
									'templateResult' => new JsExpression('function(id_activo) { return id_activo.text; }'),
									'templateSelection' => new JsExpression('function (id_activo) { return id_activo.text; }'),
								],
								'pluginEvents' => [
								   "select2:select" => "function() {
										variablesControl(this.value);
									}",
								   "select2:unselect" => "function() {
										$(this).find('optgroup').remove().end();
										$(this).find('option').remove().end();
										$('#alistamiento-id_activo').val(0);
										$('#alistamiento-id_variable_control').val(0);
										$('label[for=alistamiento-valor_variable]').html('VALOR VARIABLE');
										$('#alistamiento-valor_variable').val(0);
										$('#alistamiento-combustible').val(0);
										$('#kmsAct').html('-');
										$('#alistamiento-novedad').val('');
									}",
								],
							]);
							?>	
                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                    </div>

                    <div class="col-md-3"><?= $form->field($model, 'valor_variable')->TextInput(['placeholder' => 'Valor Actual']) ?>
                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                        <label id="kmsAct" class="text-info"></label>
                    </div>

                    <div class="col-md-2"><?= $form->field($model, 'combustible')->TextInput(['placeholder' => 'Galones Actuales', 'value' => 0]) ?>
                    </div>
					
					<div class="col-md-12 clearfix"></div>

                    <div class="col-md-6">
                        <label><b>modo detección</b></label><br>
                        <?php
                        foreach(Yii::$app->params['modo_deteccion_descartados'] AS $value){
                            unset($array_data[$value]);
                        }

                        echo Select2::widget([
                            'name' => 'id_modo_deteccion',
                            'id' => 'id_modo_deteccion',
                            'language' => 'es',
                            'data' =>  $array_mododeteccion,
                            'options' => [
                                'placeholder' => 'Seleccione modo detección...',
                                'class' => 'requerido',
                                'data-id' => 'tipo_orden',
                            ],
                            'pluginOptions' => ['allowClear' => false],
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

                    <div class="col-md-12 clearfix"><hr/></div>

                    <div class="col-md-6"><label><b>Novedad</b></label>
                        <select id="Cnovedad" name="Cnovedad" class="col-md-12 form-control">
                            <?php 
                                foreach ($array_sintoma as $key => $value) {
                                    ?><option value="<?=$key?>"><?=$value?></option><?php
                                }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6"><label><b>Observaciones</b></label><textarea id ="instruccion" class="col-md-12 form-control" rows="1"></textarea></div>
                    
                    <div class="col-md-12 clearfix"><br/></div>

                    <div class="col-md-12 text-center"><button type="button" id ="btn-novedad" class="btn btn-primary">Agregar novedad</button></div>

                    <div class="col-md-12 clearfix"><hr/></div>

                    <div class="col-md-12 table-responsive" style="overflow-x:auto;">
                        <table id="lista_novedades" name="lista_novedades" class="table table-bordered table-condensed table-striped table-hover">
                          <thead>
                            <tr>
                              <th style="width: 40%" scope="col"><label>Novedad</label></th>
                              <th style="width: 40%" sscope="col"><label>Observaciones</label></th>
                              <th scope="col"><label>Evidencias</label></th>
                              <th style="width: 5%" scope="col" class="text-center"></th>
                            </tr>
                          </thead>
                          <tbody>

                          </tbody>
                        </table>
                    </div>

                    <div class="col-md-12 text-right">
                        <?= Html::Button('Guardar', ['id' => 'Guardar', 'name' => 'Guardar', 'class' => 'btn btn-primary btn-sm']) ?>
                    </div>
                <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
   
        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
        </div>
    </div>
</div>
<?php
    Modal::begin([
        'id' => 'myModal',
        'header' => '',
        'footer' => '',
    ]);
    Modal::end();
?>

<script type="text/javascript">
    var contador_filas = 1000;
    var variables_vehiculos_empresa = <?=json_encode($variables_vehiculos_empresa, false)?>;
	// console.log(variables_vehiculos_empresa);
    $(document).ready(function(){
		// Si se creo una solicitud de novedad se envia el mensajes de confirmación
		if('<?=$nueva_insercion;?>'=='S'){
			var data = [];
			data['success'] = 1;
			data['msg'] = '<label>la solicitud fue creada correctamente</label>';
			lanzaRespuesta('<label>solicitud de novedad</label>', data, false);
			// Se recarga de esta forma para resetear la variable nueva_insercion.
			$("#BtnCerrar").attr("onclick", "recargarPagina()");
		}

		// Poner fecha actual inicialmente en el campo fecha reporte
		var d = new Date();
		var mes = ((d.getMonth().length+1) === 1)? (d.getMonth()+1) : '0' + (d.getMonth()+1);
		var strDate = d.getFullYear() + "-" + mes + "-" + d.getDate();
		$('#alistamiento-fecha_reporte').val(strDate).trigger('change');


        $('#Cnovedad').editableSelect();
	
        $('#btn-novedad').click(function (e) {
            var data = [];
            if(!$('#Cnovedad').val()){
                data['msg'] = '<label>Digite la novedad</label>';
                lanzaRespuesta('<label>Información de novedad</label>', data);
                return false;
            }
            crearNovedad($('#idpregunta').val());
        }); 

        $('#Guardar').on('click', function () {
            var $btn = $(this).button('loading');
            var data = [];

            if(!$('#alistamiento-fecha_reporte').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija la fecha de reporte para la solicitud de novedad</label>';
                lanzaRespuesta('<label>Información de novedad</label>', data);
                $btn.button('reset');
                return false;
            }

            if(!$('#alistamiento-id_activo').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija el vehículo para la solicitud de novedad</label>';
                lanzaRespuesta('<label>Información de novedad</label>', data);
                $btn.button('reset');
                return false;
            }

            if(!$('#alistamiento-valor_variable').val()){
                data['success'] = 0;
                data['msg'] = '<label>Digite el valor de la variable control del vehículo para la solicitud de novedad</label>';
                lanzaRespuesta('<label>Información de novedad</label>', data);
                $btn.button('reset');
                return false;
            }

            if (!/^([0-9])*$/.test($('#alistamiento-valor_variable').val())){
                data['success'] = 0;
                data['msg'] = '<label>Valor de la variable de control no válido</label>';
                lanzaRespuesta('<label>Información de novedad</label>', data);
                $btn.button('reset');
                return false;
            }		

            $('#alistamiento-combustible').val(0);

			// Consultar información variable control para realizar validaciones
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvariablescontrol'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'id_activo': $('#alistamiento-id_activo').val()},
                success: function (resp) {			
					if(resp){
						$.each(resp, function(key, value) {
							$.each(value, function(key1, value1) {
								if (value1 instanceof Object == true) {
									if(value1.num_variable == 1){
										titulo_variable = value1.nombre_variable;
										valor_minimo = value1.ValorMin;
										valor_maximo = value1.ValorMax;
										valor_variable = value1.valor_var;
										fecha_inferior = value1.fecha_inferior.split(' ')[0].split('-');
										iedKms = value1.iedKms;
									}
								}
							});
						});
					}
                }
            });

			if(parseFloat(valor_minimo) > parseFloat($('#alistamiento-valor_variable').val())){
				data['success'] = 0;
				data['msg'] = '<label>Valor de la variable de control es menor o igual que el último registrado</label>';
				lanzaRespuesta('<label>Información de novedad</label>', data);
				$btn.button('reset');
				return false;
			}

			if(parseFloat(valor_maximo) < parseFloat($('#alistamiento-valor_variable').val())){
				data['success'] = 0;
				//Validar que el ied no sea mayor al maximo definido en el formulario de activo
				if(valor_maximo == -1){
					data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo</label>';
				}else{
					data['msg'] = '<label>Valor de la variable de control es mayor al permitido ('+valor_maximo+')</label>';
				}

				lanzaRespuesta('<label>Información de novedad</label>', data);
				$btn.button('reset');
				return false;
			}

            if(!$('#alistamiento-combustible').val()){
                data['success'] = 0;
                data['msg'] = '<label>Digite el combustible del vehículo para la revisión</label>';
                lanzaRespuesta('Información de novedad', data);
                return false;
            }
            if (!/^([0-9])*$/.test($('#alistamiento-combustible').val())){
                data['success'] = 0;
                data['msg'] = '<label>Valor del combustible no válido</label>';
                lanzaRespuesta('Información de novedad', data);
                $btn.button('reset');
                return false;
            }	

            // if($('#alistamiento-combustible').val()<=0){
            //     data['success'] = 0;
            //     data['msg'] = '<label>El combustible debe ser mayor a cero</label>';
            //     lanzaRespuesta('Información de novedad', data);
            //     return false;
            // }

            if(!$('#id_modo_deteccion').val()){
                data['success'] = 0;
                data['msg'] = '<label>Elija el modo de detección de la novedad</label>';
                lanzaRespuesta('<label>Información de novedad</label>', data);
                $btn.button('reset');
                return false;
            }	
			
            if($("#lista_novedades tbody tr").length == 0){
                data['success'] = 0;
                data['msg'] = '<label>se debe agregar por lo menos una novedad</label>';
                lanzaRespuesta('Información de novedad', data);
                $btn.button('reset');
                return false;
            }	
			
            $("#lista_novedades tbody td").each(function(e){
                var name = $(this).attr('name');
                $("#alistamiento-"+name).val('');
                $("#alistamiento-id_pregunta").val('');
            });
			
            $("#lista_novedades tbody td").each(function(e){
                var name = $(this).attr('name');
				if(name){
					if(name == 'id_pregunta'){
						$("#"+name).val($("#"+name).val()+'||'+$(this).html());
					}else{
						lista = $("#alistamiento-"+name).val()+'||'+$(this).html();
						$("#alistamiento-"+name).val(lista);
					}
				}
            });

            $("#loading").removeClass("hide");
            $("form").submit();
		});
    });
	
	function recargarPagina(){
		window.location.href=window.location.href;
	}
	
    function crearNovedad(id_pregunta){
        //validar que novedad no exista
		var valido = 1;
        $("table#lista_novedades tbody td").each(function (index) {
			if($(this).attr('name') == 'novedad' && $('#Cnovedad').val() == $(this).html()){
				valido = 0;
			}
        });

		data = [];
		if (valido == 0){
			data['success'] = 0;
			data['msg'] = '<label>La novedad que desea agregar ya existe</label>';
			lanzaRespuesta('<label>Información de novedad</label>', data);
			return false;
		}

        $('#'+contador_filas).prop('checked', false);
        var fila = '<tr id = "'+(contador_filas)+'">';
		fila+= '<td name = "id_pregunta" class="hide" id ="'+(contador_filas)+'">'+(contador_filas)+'</td>';
		fila+= '<td name = "novedad" id ="'+(contador_filas)+'">'+$('#Cnovedad').val()+'</td>';
		fila+= '<td name = "instruccion_recibida">'+$('#instruccion').val()+'</td>';
        fila+= '<td><input type="file" name ="file-'+(contador_filas)+'-1"><input type="file" name ="file-'+(contador_filas)+'-2"><input type="file" name ="file-'+(contador_filas)+'-3"></td>';
        fila+= '<th name="acciones" class="text-center"><span id = "'+(contador_filas)+'" class="glyphicon glyphicon-pencil text-primary" aria-hidden="true" onclick="editar(this.id)"></span>  <span id = "'+(contador_filas)+'" class="glyphicon glyphicon-remove text-primary" aria-hidden="true" onclick="quitar_novedad(this.id)"></span></th></tr>';

        $('#lista_novedades tbody').append(fila); 
        $('#idpregunta').val('');

		
		// borrar todas las opciones del menú desplegable
		// $('#editable-select').editableSelect('clear');

		// Eliminar una opción específica
		// $('#editable-select').editableSelect('remove', index);
		
		// Quitar opcion filtrada para volver a realizar una busqueda
		$('#Cnovedad').val('').editableSelect('filter');
		
        $('#instruccion').val('');
        contador_filas++;
    }

    function editar(id_fila){
        $("#lista_novedades tbody #"+id_fila+" td").each(function(e){
            $("#"+$(this).attr('name')).val($(this).text());
        });
        eliminar(id_fila);
    } 

    function quitar_novedad(id_fila){
        id_borrar = id_fila;
        lanzaConfirmacion('Eliminacion novedades','Realmente desea eliminar esta novedad', 'eliminar('+id_fila+')');
    }

    function eliminar(id_borrar){
        $("#lista_novedades tbody #"+id_borrar).remove();
        $('#myModal').modal('hide');
        $('#'+id_borrar).prop('checked', true);
    }	

    function variablesControl(id_activo){
		// Consultar información variable control para realizar validaciones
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

					$('#alistamiento-id_variable_control').val(id_variable_capturada);
					$('label[for=alistamiento-valor_variable]').html(titulo_variable);

					var aFecha1 = fecha_inferior;
					var aFecha2 = $('#alistamiento-fecha_reporte').val().split('-');
					var fFecha1 = Date.UTC(aFecha1[0],aFecha1[1]-1,aFecha1[2]);
					var fFecha2 = Date.UTC(aFecha2[0],aFecha2[1]-1,aFecha2[2]);
					var dif = fFecha2 - fFecha1;
					var dias = Math.floor(dif / (1000 * 60 * 60 * 24));
					// console.log(dias);
					valor_maximo = parseFloat(valor_variable)+((dias*parseFloat(iedKms))+parseFloat(iedKms));

					$('#alistamiento-valor_variable').val(valor_maximo);

					//Validar que el ied no sea mayor al maximo definido en el formulario de activo
					var data = [];
					if(valor_maximo == -1){
						$('#alistamiento-valor_variable').val(0);
						data['success'] = 0;
						data['msg'] = '<label>El incremento estimado diario excede el máximo definido en el activo. Revise los incrementos</label>';
						lanzaRespuesta('<label>Información de novedad</label>', data);
					}
					
					$('#alistamiento-combustible').val(0);
					$('#kmsAct').html('Último registro: '+valor_variable);
					$('#alistamiento-novedad').val('');
				}
			}
		});
	}


</script>