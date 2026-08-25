<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista creareditardefinicionprueba");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

// echo "<pre>";print_r($model['admision']);
// echo "<pre>";print_r($model['encuesta']);die;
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

    select option, li {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

	.div_preguntas_tematica{
		background-color: #f6f6f6;
		border: 1px solid #c5c5c5;
		margin: 0px 0px 5px 0px;
		border-radius : 3px;
		font-weight: normal;
		cursor: move;
	}

	.div_preguntas_tematica:hover{
		border-color: #858789;
		border-size: 1.98px;
		border-style: outset;
	}
	
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default col-xs-12">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body col-xs-12">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['listadefinicionprueba','id_elemento' => $id_elemento], ['class' => 'btn btn-default']) ?>

                    <div class="row clearfix"><br/></div>
                    <div class="row">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>

                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_definicion_prueba')->hiddenInput(['value' => $model->id_definicion_prueba]) ?>
                                <input type="hidden" name="id_elemento" value=<?=$id_elemento?>>
                                <input type="hidden" id="clase_encuesta" name="clase_encuesta">
                                <input type="hidden" name="id" value=<?=$model->id_definicion_prueba?>>
								<input type="hidden" id="orden" name="orden">
                            </div>

                            <div class = "col-md-12 col-xs-12">
                                <div class="col-md-3 col-xs-3">
                                    <?php
                                        if(empty($model->codigo) || isset($permisos[11])){
                                            echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);
                                        }else{
                                            echo '<label>Código</label><br><label class="form-control">'.strtoupper($model->codigo).'</label>';
                                        }
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-7 col-xs-9">
                                    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-2 col-xs-12">
                                    <?php
                                        echo $form->field($model, 'activate')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['estado_registro'],
                                            'language' => 'es',
                                            'size' => select2::SMALL,
                                            'options' => ['placeholder' => 'Seleccione estado ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>
                            <div class = "col-md-12 col-xs-12">
                                <div class="col-md-5 col-xs-12">
                                    <?php
                                        echo $form->field($model, 'id_tipo_prueba')->widget(Select2::classname(), [
                                            'data' => $array_tipo_prueba,
                                            'language' => 'es',
                                            'size' => select2::SMALL,
                                            'options' => ['placeholder' => 'Seleccione tipo de prueba ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>                                    
                                </div> 
                                <div class="col-md-5 col-xs-12">
                                    <?php
                                        echo Html::label('Cargos que realizan la prueba').'<br/>';
                                        echo Select2::widget([
                                            'id' => 'id_cargo',
                                            'name' => 'id_cargo',
                                            'data' => $array_cargos,
                                            'value' => isset($array_asociacioncargo)?$array_asociacioncargo:[],
                                            'size' => select2::SMALL,
                                             'options' => [
                                                 'multiple' => true, 
                                                 'placeholder' => 'Seleccione cargos...',
                                                 // 'class' => 'form-control requerido'
                                                 'sort' => false,
                                             ],
                                             'pluginOptions' => [
                                                 'allowClear' => true
                                             ],
                                             'pluginEvents' => [
                                               "select2:select" => "function(e) { 
                                                    AgregarCargo(e);
                                                    ValidarObligatorios();
                                                }",
                                                "select2:unselect" => "function() {
                                                    ValidarCargos();
                                                    ActualizarListas();
                                                }",
                                            ]
                                         ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div> 
                                <div class="col-md-2 col-xs-6">
                                    <?= $form->field($model, 'calificacion_minima')->textInput() ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <!-- Estado de checkbox -->
                            <?php 
								if($model['encuesta']==1) $checked_encuesta='checked="true"';
								else $checked_evaluación='checked="true"';
                            ?>

                            <div class = "col-md-12 col-xs-12">
                                <div class="col-md-5 col-xs-12">
									<label>Clase prueba</label><br/>
									<div class ="row">
										<div class = "col-md-6 col-xs-12">
											<div class="input-group">
												<span class="input-group-addon">
													<input style="top:1px; position:absolute; left:8px" type="radio" <?=$checked_encuesta?> name = "encuesta[]" id = "encuesta" data-id="encuesta" onclick="claseprueba(this)">
												</span>
												<label class="form-control" aria-label="Encuesta">Encuesta</label>
											</div>
										</div>
										<div class = "col-md-6 col-xs-12">
											<div class="input-group">
												<span class="input-group-addon">
													<input style="top:1px; position:absolute; left:8px" type="radio" <?=$checked_evaluación?> name = "encuesta[]" id = "evaluacion" data-id="evaluacion" onclick="claseprueba(this)">
												</span>
												<label class="form-control" aria-label="Evaluación">Evaluación</label>
											</div>
										</div>
									</div>
                                </div>

								<!-- Estado de checkbox -->
								<?php 
									if($model['admision']==1) $checked_admision='checked="true"';
								?>

                                <div class="col-md-3 col-xs-12">
									<label>Prueba de admisión</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">
                                            <input style="top:1px; position:absolute; left:8px" type="checkbox" <?=$checked_admision?> name = "admision" id = "admision">
                                        </span>

                                        <label class="form-control" aria-label="Prueba de admisión">
											Compartir
											<span class="glyphicon glyphicon-question-sign text-info" style="font-size: 12px !important;float: right;top:2px;left:6px" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Prueba que sera compartida con moduló pruebas. <b><em>Si se marca será compartida</em></b>" data-original-title="" title=""></span>
										</label>
									</div>
                                </div>
                            </div>

                            <!-- PANEL DE OPCIONES -->
                            <div class= "col-md-12 col-xs-12"><div class="row"><hr/></div>
                                <div class="col-md-2 col-xs-2"><label><b>Temáticas</b></label></div>
                                <div class="col-md-8 col-xs-7"></div>
                                <div id="Ntematica" onclick="CrearTematica()" class="col-md-2 col-xs-3 btn-primary btn btn-xs text-right">
                                    <span class="glyphicon glyphicon-plus" title="Agregar temática"></span> <label> Agregar Temática</label>
                                </div>
                                <div class="col-md-12 col-xs-12 clearfix"></div>
                            </div>
                            <div class= "col-md-12 col-xs-12">
                                <!-- Inicio de Secciones -->
                                <div id="DivTematica" class= "panel panel-default col-md-12 col-xs-12"></br>
                                    <!-- EDICION DE DEFINICION PRUEBA -->                                    
                                </div>
                            </div>

                            <div class = "col-md-12 col-xs-12">
                                <div class="form-group col-md-12 col-xs-12 text-right">
                                    <?= Html::submitButton('Guardar', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
                                </div>
                            </div>
                        <?php ActiveForm::end(); ?>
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

    Modal::begin([
        'header'=>'<h4><label>OPCIONES DE LA PREGUNTA</label></h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            ',
        'id'=> 'form_opciones',
        'size'=> 'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    ?>
        <center>
			<table width= "96%" border=1 cellspacing="0" cellpadding="0">
				<thead>
					<tr>
						<th width="100%">NOMBRE OPCIÓN</th>
					</tr>
				</thead>
				<tbody class="bodyform_opciones">
					
				</tbody>
			</table>
			<br/>
			<p style="background: cyan; border: 0.1px solid #000"><label>Opción correcta</label></p>
		</center>
    <?php
    Modal::end();

    Modal::begin([
        'header'=>'<h4><label>IMÁGEN GUÍA PREGUNTA</label></h4>',
        'footer'=>'
            <button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
            ',
        'id'=> 'visor_archivo',
        'size'=> 'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
    <?php
    Modal::end();

	// Reindexar el array para no perder en orden el jquery al pintar los campos
	if($array_seccion){
		$array_aux = $array_seccion;
		$array_seccion = [];
		$campo = 0;

		foreach($array_aux AS $key => $datarray){
			$campos = [];
			foreach($datarray['campos'] AS $key1 => $datakey){
				$campos[$campo] = $datakey;
				$campo++;
			}

			$datarray['campos'] = $campos;
			$array_seccion[$key] = $datarray;
		}
	}
?>

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script type="text/javascript">
    var titulo_msg = '<label>CREACIÓN DEFINICIÓN PRUEBA</label>';
    var data = [];
    var seccion = 0;
    var array_tematicas = <?php echo json_encode($array_tematicas, JSON_FORCE_OBJECT)?>;
    var array_seccion = <?php echo json_encode($array_seccion, true)?>;
    var contador_pregunta = 0;
    var array_preguntas_eliminadas=[];
    $(function() {
        $('[data-toggle="tooltip"]').tooltip();
        if(array_seccion){
            $.each(array_seccion, function(key, value) {
                var parametros = [];
                parametros['id_tematica']=key;
                parametros['peso_tematica']=value['peso_tematica'];
                parametros['campos']=value['campos'];
                CrearTematica(parametros);
            });
        }

        ValidarObligatorios();

        $(".peso_pregunta ").click(function() {
			$(this).focus()
            // var obj = $(this);
            // // Guardamos en una variable el contenido
            // val = obj.val();
            // // Ponemos el foco, limpiamos el contenido y volvemos a poner
            // // nuevamente el mismo contenido
            // obj.focus().val("").val(val);
            // // Movemos el scroll
            // obj.scrollTop(obj[0].scrollHeight);
		});

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if($(this).attr('type') == 'text'){//alert($(this).attr('id'))
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

        //Recorre campos buscando validaciones modelo
        $("#enviar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
            $(".panel-body input, select").each(function() {
                if($(this).attr('aria-required') == 'true' && !$(this).val()){
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });

            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta campos por llenar que son obligatorios.</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if(!$("#id_cargo").val()){
                data['success'] = 0;
                data['msg'] = '<label>Debe elegir al menos un cargo.</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#definicionprueba-calificacion_minima").val()>100 || $("#definicionprueba-calificacion_minima").val()<0){
                data['success'] = 0;
                data['msg'] = '<label>La calificación mínima debe estar dentro del rango de 0 a 100</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

			if(!$("#cant_tematicas").val()){
                data['success'] = 0;
                data['msg'] = '<label>La prueba definida debe contener al menos una temática.</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //En esta funcion se validan que hayan valores en select y pesos tanto en tematicas como preguntas
            respuesta=ValidarCamposTematica();
            if(respuesta){
                data['success'] = 0;
                data['msg'] = '<label>Valide que todas las tematicas, preguntas y pesos respectivos estén definidos.</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //En esta funcion se valida que no se repitan temáticas
            respuesta=ValidarTematicas();
            if(respuesta){ 
                data['success']=0;
                data['msg']=respuesta;     
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            //En esta funcion se valida que no se repitan preguntas
            respuesta=ValidarPreguntas();
            if(respuesta){         
                data['success']=0;
                data['msg']=respuesta;
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

			// Si es clase encuesta se inhabilitan los campos peso pregunta
			$('#clase_encuesta').val(1);
			if(!$("input[data-id='encuesta']").prop( "checked")){
				$('#clase_encuesta').val(0);
				//En esta funcion se valida que la suma de temáticas sea 100 y la de preguntas por temáticas también.
				Totales=ValidarTotales();

				if(Totales['total_tem_sin_preguntas']>0){
					data['success']=0;
					data['msg']='<label>Todas las temáticas deben tener al menos una pregunta asignada.</label>';
					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msg, data);return false;
				}

				if(Totales['total_tematicas']!=100){
					data['success']=0;
					data['msg']='<label>La suma del peso de todas las tematicas debe ser 100.</label>';
					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msg, data);return false;
				}

				if(Totales['total_preguntas']>0){
					data['success']=0;
					data['msg']='<label>La suma del peso de las preguntas por temáticas debe ser 100.</label>';
					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msg, data);return false;
				}
			}

            //validar que se no haya errores en datos digitados segun modelo
            var datos_completos = 'S';
            $(".help-block").each(function() {
                if($(this).html()){
                    datos_completos = 'N';
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>La información digitada es incorrecta.</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

			// Obtener orden de las preguntas
			$indice = 0;orden_preguntas = [];
			$(".div_preguntas_tematica select.preguntas").each(function() {
				console.log($(this).context.attributes["data-id"].value)
				orden_preguntas[$indice++] = $(this).context.attributes["data-id"].value;
			});

			$('#orden').val(orden_preguntas);
			$('input[name="cant_preguntas"]').val($('.cant_preguntas').length);

            $btn.button('reset');
        });
    });

	// Toma en cuenta los pesos de acuerso a la clase de purba
	function claseprueba(obj){
		if($(obj).context.attributes["data-id"].value == 'encuesta'){
			$('#definicionprueba-calificacion_minima').val(0);
            $("div.div_tematicas").each(function() {
				// console.log('this', this)
				// console.log($(this).context.attributes.id.value);
				var id_peso_tematica = $(this).context.attributes.id.value.replace('seccion_','')
				$('#peso_tematica_'+id_peso_tematica).val(0).attr('readonly', true);

				$("#div_preguntas_seccion_"+id_peso_tematica+" div.div_preguntas_tematica").each(function() {
					var id_peso_pregunta = $(this).context.attributes.id.value.replace('pregunta_','');
					$('#peso_pregunta_'+id_peso_pregunta).val(0).attr('readonly', true);
				});
            });
		}
		
		if($(obj).context.attributes["data-id"].value == 'evaluacion'){
            $("div.div_tematicas").each(function() {
				// console.log('this', this)
				// console.log($(this).context.attributes.id.value);
				var id_peso_tematica = $(this).context.attributes.id.value.replace('seccion_','')
				$('#peso_tematica_'+id_peso_tematica).val(0).attr('readonly', false);

				$("#div_preguntas_seccion_"+id_peso_tematica+" div.div_preguntas_tematica").each(function() {
					var id_peso_pregunta = $(this).context.attributes.id.value.replace('pregunta_','');
					
					// Si esta marcado como obligatorio habilita el campo
					if($('#preg_obligatoria_'+id_peso_pregunta).prop( "checked")){
						$('#peso_pregunta_'+id_peso_pregunta).attr('readonly', false);
					}

				});
            });		
		}
	}

    //Función para eliminar todo el formulario si no hay cargos seleccionados (Llamado desde select de cargos)
    function ValidarCargos(){
        if(!$("#id_cargo").val()){
            $(".div_tematicas").remove();
            data['success'] = 0;
            data['msg'] = '<label>Debe elegir al menos un cargo.</label>';          
            event.preventDefault();
            $('#loading').addClass('hide');
            lanzaRespuesta(titulo_msg, data);return false;
        }
    }

    //Función para actualizar listas (Llamado desde select de cargos)
    function ActualizarListas(){
        $(".select_tematicas").each(function(){
            var seccion=$(this).context.attributes["data-id"].value;
            var id_tematica=$(this).val();
            var cant_preguntas=0;
            array_preguntas_actuales=[];

             $(".preguntas_tematica_"+$(this).val()).each(function(){
                var contador_pregunta=$(this).context.attributes["data-id"].value;
                if($("#preg_obligatoria_"+contador_pregunta).prop("checked")){ var obligatorio=1;
                }else{ var obligatorio=0; }
                let pregunta = {
                    "seccion": seccion,
                    "id_tematica": id_tematica,
                    "pregunta": $("#select2-select_pregunta_"+contador_pregunta+"-container")[0].attributes["title"].value,
                    "id_pregunta": $(this).val(),
                    "peso": $("#peso_pregunta_"+contador_pregunta).val(),
                    "obligatorio": obligatorio
                }

                //Se guarda la infomación de cada pregunta y luego se elimina
                array_preguntas_actuales.push(pregunta);
                EliminarElementos('pregunta_'+contador_pregunta);
                $("#Npregunta_"+seccion).addClass("hidden");
                cant_preguntas++;
            });

            CargaPreguntas(id_tematica,seccion,array_preguntas_actuales);
        });

        // if(array_preguntas_eliminadas[1]){
        //     // alert(array_preguntas_eliminadas);
        //     data['success']=0;
        //     data['msg'] = array_preguntas_eliminadas;
        //     lanzaRespuesta('<label>PREGUNTAS ELIMINADAS</label>', data);
        // }
        array_preguntas_eliminadas=[];
    }

    //Funcion que crea una temática (Llamado desde botón "Agregar temática")
    function CrearTematica(parametros=null){
        //Validar si las tematicas existentes están correctamente diligenciadas antes de crear una nueva temática
        var respuesta = ValidarCamposTematica();
        
        if(!respuesta){
            seccion++;
            var cadena= '<div class="col-md-12 col-xs-12 div_tematicas" id=seccion_'+seccion+'>'
            cadena+='<div class="col-md-1 col-xs-4"><label>Temática</label></div><div class="col-md-6 col-xs-8"><select class="form-control select_tematicas" name="select_tematica_'+seccion+'" data-id="'+seccion+'" id="select_tematica_'+seccion+'">';
            
            $.each(array_tematicas, function(key, value) {
                cadena+= '<option value = "'+key+'">'+value+'</option>';
            });

            cadena+= '</select></div>';

			// Si es clase encuesta se inhabilitan los campos peso pregunta
			var readonly = '';
			if($("input[data-id='encuesta']").prop( "checked")){
				readonly = 'readonly = "readonly"';
			}
			
            cadena+='<div class="col-md-2 col-xs-4"><label>Peso Temática</label></div><div class="col-md-2 col-xs-6"> <input type="text" name="peso_tematica_'+seccion+'" id="peso_tematica_'+seccion+'" class="form-control peso_tematicas" placeholder="peso temática" '+readonly+'></div>'
            cadena+= '<input type="hidden" name="cant_tematicas" id="cant_tematicas" value="'+seccion+'">';
            cadena+= '<div class="col-md-1 col-xs-1"><span onclick="QTematica(this)" id = "'+seccion+'" class="glyphicon glyphicon-remove text-danger btn" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Eliminar temática</label>" aria-hidden="true"></span></div>';
			cadena+= '<div class="col-md-12 col-xs-12"><hr/></div>';

			cadena+= '<div class="col-md-12 col-xs-12 panel panel-default">';
			cadena+= '<div class="row state-disabled" style = "background-color: #FAFAFA;border-top: 4px solid #5f9dd2;color: #039;font-weight: normal;padding: 8px;">';
			cadena+= '<div class="col-md-2 col-xs-3"><label>Preguntas</label></div>';
			cadena+= '<div class="col-md-8 col-xs-4"></div>';
			cadena+= '<div id="Npregunta_'+seccion+'" class="col-md-2 col-xs-5 btn-primary btn btn-xs text-right hidden" onclick="AgregarPregunta('+seccion+')"><span class="glyphicon glyphicon-plus" title="Agregar"></span> <label>Agregar Pregunta</label></div>';
			cadena+= '</div>';
			cadena+= '<br/><div id="notamovimiento" class="col-md-12 alert alert-info state-disabled" role="alert" style="font-size:12px"><span class="glyphicon glyphicon-move" aria-hidden="true"></span> <label>Si desea cambiar de posición una pregunta, arrastrela a la posición deseada</label></div>';
			cadena+= '<div class="col-md-12 col-xs-12 div_preguntas_seccion" id="div_preguntas_seccion_'+seccion+'"><div class="col-md-12 col-xs-12 clearfix"></div></div>';
			cadena+= '<div class="row col-xs-12"><br/></div>';
			cadena+= '</div>';

			cadena+= '<div class="col-md-12 col-xs-12"><hr style = "border-style: solid; border-color: #606060"/></div>';	

            $("#DivTematica").append(cadena);
            // console.log(cadena);

            //Array de temáticas
            $("#select_tematica_"+seccion).select2({
                placeholder: "Seleccione temática...",
                allowClear: true,
                theme: "krajee",
            }).on("select2:selecting", function(e) { 
                var id_tematica= e.params.args.data.id;
                var seccion= e.target.attributes["data-id"].value;

                //Envíar confirmación de cambio de temática si ya hay valor previo
                if($("#select_tematica_"+seccion).val()){
                    CambiarTematica(this.value,id_tematica,seccion);
                }else{ //Acción cuando no hay elemento seleccionado previamente en la lista
                    var respuesta = ValidarTematicas(seccion,id_tematica); //Validar que no haya temáticas repetidas
                    if(respuesta){
                        data['success']=0;
                        data['msg'] = respuesta;
                        lanzaRespuesta('<label>NO SE PUDO SELECCIONAR TEMÁTICA</label>', data);
                        $("#BtnCerrar").attr('onclick', "CambiarValorTematica('"+seccion+"')");
                    }else{
                        //Se selecciona la tematica, se consultan las preguntas por ajax y se crea una nueva pregunta
                        CargaPreguntas(id_tematica,seccion,'C'); 

                    }
                }
            });

            //Limpiar array de temáticas
            CambiarValorTematica(seccion);

            //Cuando se esta editando, se agregan las tematicas existentes y preguntas
            if(parametros){
                CambiarValorTematica(seccion,parametros['id_tematica']);
                $("#peso_tematica_"+seccion).val(parametros['peso_tematica']).trigger('change');
                $.each(parametros['campos'], function(key1, value1){
                    parametros_preguntas=[];
                    parametros_preguntas['id_pregunta']=value1['id_campo'];
                    parametros_preguntas['peso_pregunta']=value1['peso_opcion'];
                    parametros_preguntas['obligatorio']=value1['obligatorio_campo'];
                    CargaPreguntas(parametros['id_tematica'],seccion,null,parametros_preguntas);
                });
            }

        }else{
            data['success']=0;
            data['msg'] = respuesta;
            lanzaRespuesta('<label>NO SE PUDO AÑADIR TEMÁTICA</label>', data); 
        }

		$(".div_preguntas_seccion").sortable({
			cancel: ".state-disabled"
		});

		$('[data-toggle="popover"]').popover();
		$('[data-toggle="tooltip"]').tooltip();
    }

    // Funcion para validar que todas las tematicas estén seleccionadas con su respectivo peso antes de crear una nueva temática
    function ValidarCamposTematica(){
        var msg = '';
        $(".peso_tematicas").each(function(){
            if(!$(this).val()){
                msg = '<label>Debe asignar peso a todas las temáticas que ha creado.</label>';
            }
        });

        $(".select_tematicas").each(function(){
            if(!$(this).val()){
                msg = '<label>Debe seleccionar una temática para las que ha agregado.</label>';
            }else{
                $(".pesos_preguntas_"+$(this).val()).each(function(){
                    if(!$(this).val()){
                        msg = '<label>Debe asignar peso a todas las preguntas que ha creado.</label>';
                    }
                });
                $(".preguntas_tematica_"+$(this).val()).each(function(){
                    if(!$(this).val()){
                        msg = '<label>Debe seleccionar todas las preguntas que ha creado.</label>';
                    }
                });
            }
        });

        if(!$("#id_cargo").val()){ msg = '<label>Debe seleccionar algún cargo para crear una nueva temática.</label>'; }
        if(msg != ''){return msg;}
    }

    function ValidarTematicas(seccion,id_tematica=null){
        var tematicas=[];
        var msg = '';
        
        $(".select_tematicas").each(function(){
            if(tematicas.includes($(this).val())){
                msg = '<label>No puede usar la misma temática más de una vez.</label>';
            }else{
                tematicas.push($(this).val());
            }
        });

        if(id_tematica){
            if(tematicas.includes(id_tematica)){
                msg = '<label>No puede usar ésta temática más de una vez.</label>';
            }
        }

        if(msg != ''){
            $("#select_tematica_"+seccion).val('').trigger('change');
            $(".preguntas_seccion_"+seccion).remove();
            return msg;
        }      
    }

    //Funcion que llama al ajax para traer la información de las preguntas y crea la primer pregunta si trae caso "C"
    function CargaPreguntas(id_tematica,seccion,parametros=null,parametros_edicion=null){
        if(id_tematica){
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=humano%2Fpreguntasxcampoytematica'?>',
                type: 'post',
                dataType: "json",
                async: false,
                data: {'tematica': id_tematica,'cargos': $("#id_cargo").val()},
                success: function (resp) {
                    if(resp.success == 1){
                        if(parametros_edicion){
                            CrearPregunta(id_tematica,seccion,resp.msg,parametros_edicion);
                        }else{
                            //Cuando se debe crear una pregunta llega "C" como parámetro
                            if(parametros=="C"){
                                $('#myModal').modal('hide');
                                CrearPregunta(id_tematica,seccion,resp.msg);
                            }else{
                                //Reescribe lo que existia antes
                                array_preguntas_eliminadas.push("<label>SE ELIMINARON LAS SIGUIENTES PREGUNTAS: </label>");
                                $.each(parametros,function(key,atributo){
                                    if(resp.msg[atributo['id_pregunta']]){
                                        parametros_preguntas=[];
                                        parametros_preguntas['id_pregunta']=atributo['id_pregunta'];
                                        parametros_preguntas['peso_pregunta']=atributo['peso'];
                                        parametros_preguntas['obligatorio']=atributo['obligatorio'];
                                        var contador=CrearPregunta(id_tematica,seccion,resp.msg,parametros_preguntas);
                                    }else{
                                        array_preguntas_eliminadas.push(" * "+$("#select2-select_tematica_"+seccion+"-container")[0].attributes['title'].value+" - '"+atributo['pregunta']+"'");
                                    }
                                });
                            }  
                        }
                    }else{
                        if(parametros=="C" || !parametros){
                            $("#Npregunta_"+seccion).addClass("hidden");
                            lanzaRespuesta('<label>NO SE ENCONTRARON PREGUNTAS</label>', resp);
                            $("#BtnCerrar").attr('onclick', "CambiarValorTematica('"+seccion+"')");
                        }else{
                            EliminarElementos('seccion_'+seccion);
                        }
                    }
                }
            });
        }
    }

    //Funcion para limpiar o cambiar el valor de una temática
    function CambiarValorTematica(seccion,val=null){
        if(val){
            $("#select_tematica_"+seccion).val(val).trigger('change');
        }else{
            $("#select_tematica_"+seccion).val('').trigger('change');
        }
    }

    // Funcion para el momento de cambiar una temática de valor
    function CambiarTematica(id_tematica_anterior,id_tematica,seccion){
        lanzaConfirmacion('<label>Cambio temática</label>','<label>Al cambiar de temática, se eliminarán las preguntas relacionadas a la misma. ¿Desea continuar?</label>', "EliminarClases('"+seccion+"','"+id_tematica+"')");
        $("#BtnCerrar").attr('onclick', "CambiarValorTematica('"+seccion+"','"+id_tematica_anterior+"')");
    } 

    function EliminarClases(seccion,id_tematica=null){
        if(id_tematica){
            var respuesta = ValidarTematicas(seccion);
            if(respuesta){
                data['success']=0;
                data['msg'] = respuesta;
                lanzaRespuesta('<label>NO SE PUDO SELECCIONAR TEMÁTICA</label>', data);

            }else{
                //Se selecciona la tematica, se eliminan las preguntas existentes, se consultan las preguntas por ajax y se crea una nueva pregunta
                $(".preguntas_seccion_"+seccion).remove();
                CargaPreguntas(id_tematica,seccion,'C');
            }

        }else{
            $("."+seccion).remove();
            $('#myModal').modal('hide');
        } 
    }

    //Funcion que crea una pregunta a partir de una temática
    function CrearPregunta(id_tematica,seccion,resultado,parametros=null){
        contador_pregunta++;

        $("#Npregunta_"+seccion).removeClass("hidden");
        var cadena = '<div class= "row preguntas_seccion_'+seccion+' div_preguntas_tematica" id="pregunta_'+contador_pregunta+'"><br/>';
        cadena+= '<div class="col-md-1 col-xs-12"><u><em><b>'+contador_pregunta+'.</b></em></u> <label>Preg.</label></div>';
        cadena+= '<div class="col-md-4 col-xs-12"><select class="form-control preguntas preguntas_tematica_'+id_tematica+'" name="select_pregunta_'+contador_pregunta+'" id = "select_pregunta_'+contador_pregunta+'" data-id='+contador_pregunta+'>';

        $.each(resultado,function(id_pregunta,value){
            if(value['pregunta']){
                cadena+= '<option value = "'+id_pregunta+'">'+value['pregunta']+'</option>';
            }
        });

        cadena+= '</select></div>';
        cadena+= '<div class="col-md-2 col-xs-12 elementos_preg_'+contador_pregunta+' text-center"></div>';
        cadena+= '<div class="col-md-1 col-xs-12"><label>Peso</label></div>';
		cadena+= '<div class="col-md-1 col-xs-12"><input type="text" name="peso_pregunta_'+contador_pregunta+'" id="peso_pregunta_'+contador_pregunta+'" class="form-control peso_pregunta pesos_preguntas_'+id_tematica+'"></div>';
        cadena+= '<input type="hidden" name="cant_preguntas" class="cant_preguntas" value="'+contador_pregunta+'">';
        cadena+='<div class="col-md-2 col-xs-12">';
		cadena+='<div class="input-group">';
		cadena+='<span class="input-group-addon">';
		cadena+='<input class="obligatorio" style="top:1px; position:absolute; left:8px" type="checkbox" checked="true" name = "preg_obligatoria_'+contador_pregunta+'" id = "preg_obligatoria_'+contador_pregunta+'" data-id="'+contador_pregunta+'" onclick="ValidarObligatorios()">';

		cadena+='</span>';
		cadena+='<label class="form-control" aria-label="Marcar obligatoriedad">Obligatorio<span class="glyphicon glyphicon-question-sign text-info" style = "font-size: 12px !important;float: right;top:3px;left:5px" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Campo que el usuario decide si desea digilenciar; porque no cuenta en la calificación de la prueba.<b><em>Si se marca será obligatorio</em></b>"></span></label>';
		cadena+='</div>';
		cadena+='</div>';

        cadena+= '<div class="col-md-1 col-xs-12"><span onclick="QPregunta(this)" id = "'+contador_pregunta+'" class="glyphicon glyphicon-remove text-danger btn" data-toggle="tooltip" data-placement="top" data-html="true" data-original-title="<label>Eliminar Pregunta</label>" aria-hidden="true"></span></div>';
        cadena+= '<div class="col-md-12 col-xs-12 clearfix"><br/></div>';

        cadena+='</div>'
        // console.log(cadena);

        $("#div_preguntas_seccion_"+seccion).append(cadena);
        // //Array de preguntas

        $(".preguntas_tematica_"+id_tematica).select2({
            placeholder: "Seleccione pregunta...",
            allowClear: false,
            theme: "krajee",
            // data: lista_preguntas,
        }).on("select2:select", function(e) {
            var pregunta_nro=e.target.attributes["data-id"].value;
            var id_pregunta=e.params.data.id;
            var respuesta = ValidarPreguntas(pregunta_nro);

            //Validar que la pregunta seleccionada no esté repetida
            if(respuesta){
                data['success'] = 0;
                data['msg'] = respuesta;
                lanzaRespuesta('<label>NO SE PUDO SELECCIONAR PREGUNTA</label>', data);
            }else{
                if(resultado[id_pregunta]['imagen']) {
                    var cadena_img='<div id="imagen_'+pregunta_nro+'" class="col-md-6 col-xs-6 btn-default btn btn-sm text-right glyphicon glyphicon-picture" aria-hidden="true" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Ver Imagen" onclick="verimagen('+"'"+resultado[id_pregunta]['imagen']+"'"+','+pregunta_nro+')"></div>';
                }else{
                    var cadena_img='';
                }

                if(resultado[id_pregunta]['opciones'] && resultado[id_pregunta]['tipo_campo'] != 'textarea'){
                    var cant_opciones_correctas=0;
                    var opciones='';
                    // console.log("PREG ",resultado[id_pregunta]);

                    $.each(resultado[id_pregunta]['opciones'],function(opcion,correcto){
                        if(correcto==1){
                            opciones+= '<tr style="background: cyan"><td><li>'+opcion+'</li></td></tr>';
                            cant_opciones_correctas++;
                        }else{
                            opciones+= '<tr><td><li>'+opcion+'</li></td></tr>';
                        }
                    });

					var cadena_opcion='<div id="opciones_'+pregunta_nro+'" class="col-md-6 col-xs-6 btn-default btn btn-sm text-right glyphicon glyphicon-list" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Ver opciones" onclick="veropciones('+"'"+Base64.encode(opciones)+"'"+','+pregunta_nro+')"></div>';
                    if(cant_opciones_correctas==0 && resultado[id_pregunta]['tipo_campo']!='textarea' && resultado[id_pregunta]['tipo_campo']!='select'){
                        data['success']=0;
                        data['msg'] = '<label>LA PREGUNTA CREADA NO TIENE UNA POSIBLE OPCIÓN CORRECTA, POR TANTO NO PUEDE SER INCLUIDA EN LA PRUEBA.</label>';
                        lanzaRespuesta(titulo_msg, data);
                        $("#pregunta_"+pregunta_nro).remove();
                    }

					if(resultado[id_pregunta]['tipo_campo']=='textarea'){
						 cadena_opcion = '';
					}
                }else{
                    if(resultado[id_pregunta]['tipo_campo']!='textarea' && resultado[id_pregunta]['tipo_campo']!='tablabasica' && resultado[id_pregunta]['tipo_campo']!='datetime'){
                        data['success']=0;
                        data['msg'] = '<label>LA PREGUNTA CREADA NO TIENE OPCIONES DISPONIBLES, POR TANTO NO PUEDE SER INCLUIDA EN LA PRUEBA.</label>';
                        lanzaRespuesta(titulo_msg, data);
                        $("#pregunta_"+pregunta_nro).remove();
                    }else{
                        var cadena_opcion='';
                    }
                }

                var cadena='';
                cadena=cadena_img+' '+cadena_opcion;
                
                $(".elementos_preg_"+pregunta_nro).html(cadena);
            }
        }).on("select2:unselect", function(e) {
        });

        //Limpiar array de preguntas
        $("#select_pregunta_"+contador_pregunta).val('').trigger('change');

		// Si es encuesta no se tiene en cuenta el pesos de preguntas
		if($('input:radio[id=encuesta]:checked').val()){
			$('#encuesta').click(); 
		}

        if(parametros){
            $("#select_pregunta_"+contador_pregunta).val(parametros['id_pregunta']).trigger('change');
            $("#peso_pregunta_"+contador_pregunta).val(parametros['peso_pregunta']).trigger('change');
            if(parametros['obligatorio']==0){
                ($('#preg_obligatoria_'+contador_pregunta).prop("checked",false));
            }

            //LLenar valores de pregunta creada, imagen y opciones
			var cadena_img='';var cadena_opcion='';
			if(resultado[parametros['id_pregunta']] !== undefined){
				if(resultado[parametros['id_pregunta']]['imagen']) {
					cadena_img='<span id="imagen_'+contador_pregunta+'" class="col-md-6 btn-default btn btn-sm text-right glyphicon glyphicon-picture" aria-hidden="true" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Ver Imagen" onclick="verimagen('+"'"+resultado[parametros['id_pregunta']]['imagen']+"'"+','+contador_pregunta+')"></span>';
				}

				if(resultado[parametros['id_pregunta']]['opciones'] && resultado[parametros['id_pregunta']]['tipo_campo'] != 'textarea'){
					var opciones='';
					$.each(resultado[parametros['id_pregunta']]['opciones'],function(opcion,correcto){
						if(correcto==1){
							opciones+= '<tr style="background: cyan"><td style = "padding:5px"><li>'+opcion+'</li></td></tr>';
						}else{
							opciones+= '<tr><td style = "padding:5px"><li>'+opcion+'</li></td></tr>';
						}
					});
					var cadena_opcion='<span id="opciones_'+contador_pregunta+'" class="col-md-6 btn-default btn btn-sm text-right glyphicon glyphicon-list" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Ver opciones" onclick="veropciones('+"'"+Base64.encode(opciones)+"'"+','+contador_pregunta+')"></span>';
				}
			}

            var cadena='';
            cadena=cadena_img+' '+cadena_opcion;
            $(".elementos_preg_"+contador_pregunta).html(cadena);

        }else{
            return contador_pregunta;
        }

        ValidarObligatorios();

		$('[data-toggle="popover"]').popover();
		$('[data-toggle="tooltip"]').tooltip();
    }

    //Funciones para el contenido de los modales de imagen y opciones
    function verimagen(resultado,pregunta){
        var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/instrumentoevaluacion/'+resultado;
        $("#visor").remove();
        $("#visor_pdf").remove();
        $("#bodyvisor_archivo").append('<img id="visor" name="visor" style="height: 100%; width: 100%">');
        $("#visor").error(function() {
            $("#visor").hide();
            $("#bodyvisor_archivo").append('<embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>');
            $("#visor_pdf").attr("src", src);
        }).attr("src", src);
        $("#visor").attr("src", src);
        $("#visor_archivo").modal('show');
    }

    function veropciones(resultado,pregunta){
        resultado=Base64.decode(resultado);
        $(".bodyform_opciones").html(resultado);
        $("#form_opciones").modal('show');
    }

    // Funcion para validar que no se puede elegir una misma pregunta más de una vez
    function ValidarPreguntas(pregunta){
        var preguntas=[];
        var msg = '';

        $(".preguntas").each(function(){
            if(preguntas.includes($(this).val())){
                $("#select_pregunta_"+pregunta).val('').trigger('change');
                msg = '<label>No puede usar la misma pregunta más de una vez.</label>';
            }else{
                preguntas.push($(this).val());
            }
        });  

        if(msg != ''){
            return msg;
        }      
    }

    //Función para validar que las tematicas den 100 y las preguntas dentro de cada tematica también
    function ValidarTotales(){
        var suma_peso_tematicas=0;
        var msg=[];
        var cont_preguntas=0;
        var cont_cant_preguntas=0;
        var min_preguntas=0;

        $(".select_tematicas").each(function(){
            var suma_peso_preguntas=0;
            var cant_preguntas=0;
            $(".pesos_preguntas_"+$(this).val()).each(function(){
                suma_peso_preguntas=suma_peso_preguntas+parseInt($(this).val());
                cant_preguntas++;
            });
            if(suma_peso_preguntas!=100){
                cont_preguntas++;
            }

             $(".preguntas_tematica_"+$(this).val()).each(function(){
                if($(this).val()){
                    min_preguntas=min_preguntas+1;
                }
            });
            if(min_preguntas==0){
                cont_preguntas++;
            }
            if(cant_preguntas==0){
                cont_cant_preguntas++;
            }
        });  

        $(".peso_tematicas").each(function(){
            suma_peso_tematicas=suma_peso_tematicas+parseInt($(this).val());

        });

        msg['total_preguntas']=cont_preguntas;
        msg['total_tematicas']=suma_peso_tematicas;
        msg['total_tem_sin_preguntas']=cont_cant_preguntas;

        return msg;
    } 

    // Funcion para Eliminar una pregunta
    function QPregunta(obj){
        id_borrar = $(obj).attr('id');
        lanzaConfirmacion('<label>Eliminacion Pregunta</label>','<label>¿Realmente desea eliminar ésta pregunta?</label>', "EliminarElementos('pregunta_"+id_borrar+"')");
    }

    // Funcion para Eliminar una temática
    function QTematica(obj){
        id_borrar = $(obj).attr('id');
        lanzaConfirmacion('<label>Eliminacion Temática</label>','<label>¿Realmente desea eliminar ésta temática?</label>',"EliminarElementos('seccion_"+id_borrar+"')");
    }

    //Funcion para eliminar elementos (LLamado para eliminar preguntas)
    function EliminarElementos(id_eliminar){
        $("#"+id_eliminar).remove();
        $('#myModal').modal('hide');
    }

    //Funcion para agregar una pregunta por medio del botón
    function AgregarPregunta(seccion){
        var respuesta=ValidarCamposPregunta($("#select_tematica_"+seccion).val());
        if(respuesta){
            data['success']=0;
            data['msg'] = respuesta;
            lanzaRespuesta('<label>NO SE PUDO AÑADIR PREGUNTA</label>', data);
        }else{
            CargaPreguntas($("#select_tematica_"+seccion).val(),seccion,"C");
        }
		$('[data-toggle="popover"]').popover();

		// Si es encuesta no se tiene en cuenta el pesos de preguntas
		if($('input:radio[id=encuesta]:checked').val()){
			$('#encuesta').click();
		}
    } 

    // Funcion para validar que todas las preguntas estén seleccionadas con su respectivo peso antes de crear una nueva temática o pregunta
    function ValidarCamposPregunta(id_tematica){
        var msg = '';
        $(".pesos_preguntas_"+id_tematica).each(function(){
            if(!$(this).val()){
                msg = '<label>Debe asignar peso a todas las preguntas que ha creado.</label>';
            }
        });

        $(".preguntas_tematica_"+id_tematica).each(function(){
            if(!$(this).val()){
                msg = '<label>Debe seleccionar todas las preguntas que ha creado.</label>';
            }
        });

        if(msg != ''){
            return msg;
        }
    }

    //Funcion para el procedimiento al agregar un cargo
    function AgregarCargo(obj){
        var cant_tematicas=0;
        $(".select_tematicas").each(function(){
            if($(this).val()){
                cant_tematicas++;
            }
        });

        //Si hay más de un cargo seleccionada y una temática seleccionada
        if($("#id_cargo").val().length>1 && cant_tematicas>0){
            lanzaConfirmacion('<label>Agregar cargo</label>','<label>Al agregar un nuevo cargo se eliminarán las preguntas y temáticas que no coincidan con el cargo seleccionado. ¿Desea continuar?</label>',"ActualizarListas()");
            $("#BtnCerrar").attr('onclick', "DeseleccionarCargo('"+obj.params.data.id+"')"); 
        }else{
            ActualizarListas();
        }
    } 

    function DeseleccionarCargo(item){
        var arr=$("#id_cargo").val();
        var i = arr.indexOf( item );
        arr.splice( i, 1 );
        $("#id_cargo").val(arr).trigger('change');
    }

    //Función para validar los chek de obligatoriedad
    function ValidarObligatorios(){
        var suma_peso_tematicas=0;
        var msg=[];
        var cont_preguntas=0;
        var cont_cant_preguntas=0;
        var min_preguntas=0;

        $(".obligatorio").each(function(){
            if(!($(this).prop("checked"))){
                // console.log($(this));
                $("#peso_pregunta_"+$(this).context.attributes["data-id"].value).val(0).trigger('change');
                $("#peso_pregunta_"+$(this).context.attributes["data-id"].value).attr ('readonly', true);
            }else{
				// Si es clase encuesta se inhabilitan los campos peso pregunta
				if($("input[data-id='encuesta']").prop( "checked")){
					$("#peso_pregunta_"+$(this).context.attributes["data-id"].value).attr ('readonly', true);
				}else{
					$("#peso_pregunta_"+$(this).context.attributes["data-id"].value).attr ('readonly', false);
				}
            }
        });  

        return msg;
    }
</script>






