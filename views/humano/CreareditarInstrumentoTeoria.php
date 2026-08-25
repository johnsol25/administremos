<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\file\FileInput;
use kartik\date\DatePicker;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $model app\models\campoSearch*/
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista creareditarinstrumentoteoria");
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

?>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>

<!-- http://indrimuska.github.io/jquery-editable-select/ -->
<script src="//code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="//rawgithub.com/indrimuska/jquery-editable-select/master/dist/jquery-editable-select.min.js"></script>
<link href="//rawgithub.com/indrimuska/jquery-editable-select/master/dist/jquery-editable-select.min.css" rel="stylesheet">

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

    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
        color: #606060;
    }

    #MenuPrincipal
    .navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus,
    .navbar-inverse .navbar-nav > .open > a, .navbar-inverse .navbar-nav > .open > a:hover, .navbar-inverse .navbar-nav > .open > a:focus,
    .navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus
    {
        color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo']?>;
        background-color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo'];?> !important;
    }

    #MenuPrincipal
    .navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus, 
    .navbar-inverse .navbar-nav > .open > a, .navbar-inverse .navbar-nav > .open > a:hover, .navbar-inverse .navbar-nav > .open > a:focus, 
    .navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus {
        color: #606060 !important;
        background-color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo'];?> !important;
    }
</style>
<div class = "container" id="container_panel">
    <div class="container">
        <nav id="MenuPrincipal" class="navbar navbar-inverse sidebar" role="navigation" style="position: absolute;height: auto;top: 72px;left: 4px;z-index: 1000;">
            <div class="container-fluid" style="background: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_menu'];?>">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header" style="background: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo']?>">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#" style=" background-color:<?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_menu']?>; color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_texto_titulo_menu_modulo']?>;">Menú Módulo</a>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1">
                    <ul class="nav navbar-nav">
                        <?php
                        foreach ($array_menu as $key => $value) {
                            if(isset($value['opciones'])){// echo "<pre>";print_r($value['opciones']);die;
                                foreach ($value['opciones'] as $nombre => $items) {//echo "<pre>";print_r($items);
                                    if(isset($items['opciones'])){
                                         $link = '';
                                        ?>
                                        <li class="dropdown" style="font-size:0.9em">
                                            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><?= $items['nombre']?><span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-th-list"></span></a>
                                            <ul class="dropdown-menu forAnimate" role="menu">
                                            <?php
                                            foreach ($items['opciones'] as $nombre1 => $items1) {
                                                if(isset($items1['opciones'])){
                                                    //Agregar recorrido a nuevo nivel
                                                }else{
                                            
                                                    if(Strlen($items1['nombre'])>28) 
                                                        $items1['nombre'] = substr($items1['nombre'], 0, 28) . "<br>". substr($items1['nombre'] , 28);

                                                    $link = $value['url'].'/'.$items1['url'];
                                                    echo "<li style='font-size:0.9em'>".Html::a($items1['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', [$link, 'id' => $nombre], ['style'=>'font-size:0.9em'])."</li>";
                                                }
                                            }
                                            ?>
                                            </ul>
                                        </li>
                                        <?php
                                    }else{
                                        $link = $value['url'].'/'.$items['url'];
                                        echo "<li style='font-size:0.9em'>".Html::a($items['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-list-alt"></span>', [$link, 'id' => $nombre], ['style'=>'font-size:0.9em'])."</li>";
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
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['listainstrumentosteoria'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 col-xs-12 clearfix"><br/></div>
                    <div class="col-md-12 col-xs-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>
                            <div class= "col-md-12 col-xs-12 hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_campo')->hiddenInput(['value' => $model->id_campo]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
                                <input type="hidden" id = "lista_opciones" name = "lista_opciones"/>
                                <?=Html::hiddenInput('id', $model->id_campo);?>
								<?= $form->field($model, 'campo_tabladb')->textInput(['maxlength' => true, 'class' => ''])?>
                            </div>

                            <div class = "col-md-12 col-xs-12 camposPregunta">
                                <div class="col-md-3 col-xs-12">
                                    <?php
                                        echo $form->field($model, 'tipo_instrumento')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['tipo_instrumento'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione Tipo de instrumento ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-9 col-xs-12">
                                   <?php
                                        echo Html::label('Tarea teórica').'<br/>';
                                        echo Select2::widget([
                                            'id' => 'id_tarea_teorica',
                                            'name' => 'id_tarea_teorica',
                                            'data' => $array_tareas,
                                            'value' => isset($array_asociaciontareateorica)?$array_asociaciontareateorica:[],
                                            'options' => [
                                                'multiple' => true, 
                                                'placeholder' => 'Seleccione Tareas...',
                                                'class' => 'requerido claseNTarea',
                                                // 'aria-required'=> 'true'
                                            ],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
                            </div>

                            <div class = "col-md-12 col-xs-12 camposPregunta">
                                <div class="col-md-4 col-xs-12">
                                    <?php
                                        echo Html::label('Cargo').'<br/>';
                                        echo Select2::widget([
                                            'id' => 'id_cargo',
                                            'name' => 'id_cargo',
                                            'data' => $array_cargos,
                                            'value' => isset($array_asociacioncargo)?$array_asociacioncargo:[],
                                            'options' => [
                                                'multiple' => true, 
                                                'placeholder' => 'Seleccione cargos...',
                                                'class' => 'requerido claseNCargo',
                                                'aria-required'=> 'true'
                                            ],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    <?php
                                        echo $form->field($model, 'id_tematica')->widget(Select2::classname(), [
                                            'data' => $array_tematicas,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione Temática...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    <?php
                                        echo $form->field($model, 'tipo_campo')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['tipo_campo'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione Tipo del campo ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                            'pluginEvents' => [
                                                "select2:select" => "function(e) { 
                                                    // console.log(e.params.data.text);
                                                    // console.log(e.params.data.id);
													if(e.params.data.id == 'radio' || e.params.data.id == 'checkbox'){
														$('#Topciones tbody tr').remove();
														$('#divopciones').removeClass('hide');
													}else{
														if(e.params.data.id == 'select'){
															$('#divopciones').removeClass('hide');
															$('#Topciones tbody tr').remove();
															// $('input[type=radio]').remove();
															// $('input[type=checkbox]').remove();
														}else{
															$('#divopciones').addClass('hide');
															$('#Topciones tbody tr').remove();
														}
													}	
                                                }",
                                                "select2:unselecting" => "function(e) {
													$('#divopciones').addClass('hide');
													$('#Topciones tbody tr').remove();
                                                }"
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

							<?php
								$hide_select = '';
								if($model->tipo_campo <> 'select'){ 
									$hide_select = 'hide';
								}

								$hide_tablabasica = '';
								if($model->tipo_campo <> 'tablabasica' ){ 
									$hide_tablabasica = 'hide';
								}
							?>
							<div class = "col-md-12 col-xs-12 camposPregunta">
								<div class="col-md-5 col-xs-12 classTablasBasicas <?=$hide_tablabasica?>">
									<?= $form->field($model, 'nombre_tabladb')->widget(Select2::classname(), [
											'data' => $array_tablas_basicas,
											'language' => 'es',
											'options' => ['placeholder' => 'Seleccione tabla básica ...'],
											'pluginOptions' => [
												'allowClear' => true
											],
										]);
									?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
								
								<div class="col-md-7 col-xs-12 classTablasBasicas <?=$hide_tablabasica?>">
									<div id = "div_listacampostablabasica" name = "div_listacampostablabasica">
										<?php
											echo '<label>'.$model->getAttributeLabel('campo_tabladb').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="Seleccione los campos que desea visualizar."></span></label>';
											if($model->nombre_tabladb){
												$array_campos = [];
												foreach(explode(',',$model->campo_tabladb) AS $campos){
													$array_campos[$campos] = $campos;
												}

												echo Select2::widget([
													'id' => 'campos',
													'name' => 'campos',
													'data' => $array_campos_tablas_basicas['msg'],
													'value' => $array_campos,
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione ...',
														'class' => 'requerido claseCreacion',
														'data-id' => 'campos',
														// 'aria-required'=> "true",
														'titulo' => 'campos'
													],
													'pluginOptions' => [
														'allowClear' => true, 
														'multiple' => true,
														'tags' => true,
														'maximumSelectionLength' => Yii::$app->params['cantidad_campos_atributo_formulario'],
														'closeOnSelect' => true,
													],
													'showToggleAll' => false,
													'pluginEvents' => [
													   "select2:select" => "function() {
															$('#campo-campo_tabladb').val($(this).select2('val'));
														}",
													   "select2:unselect" => "function() {
															$('#campo-campo_tabladb').val($(this).select2('val'));
														}" 
													]
												]);
											} 
											else 
											{
												echo Select2::widget([
													'id' => 'campos',
													'name' => 'campos',
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione ...',
														'class' => 'requerido',
														'data-id' => 'campos',
														// 'aria-required'=> "true",
														'titulo' => 'campos'
													],
													'pluginOptions' => [
														'allowClear' => true,
														'multiple' => true,
														'tags' => true,
														'maximumSelectionLength' => Yii::$app->params['cantidad_campos_atributo_formulario'],
														'closeOnSelect' => true,
													],
													'showToggleAll' => false,
													'pluginEvents' => [
													   "select2:select" => "function() {
															$('#campo-campo_tabladb').val($(this).select2('val'));
														}",
													   "select2:unselect" => "function() {
															$('#campo-campo_tabladb').val($(this).select2('val'));
														}" 
													]
												]);
											}
										?>
									</div>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
								</div>
							</div>

                            <div class = "col-md-12 col-xs-12 camposPregunta">
                                <div class="col-md-8 col-xs-12">
                                    <?= $form->field($model, 'label')->textInput(['maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    <?php
                                        echo $form->field($model, 'activate')->widget(Select2::classname(), [
                                            'data' => Yii::$app->params['estado_registro'],
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione estado ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12 col-xs-12 camposPregunta">
                                <div class="col-md-12 col-xs-12">
									<?php
										echo Html::label('Instrumento Padre <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Instrumento y ópción, del cual éste es dependiente"></span>');

// NO se puede dar sangria porque se genera un error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		if(repo.opcion)
			var markup =  repo.text+' - <span style="color:#00000F"><b>'+repo.opcion+'</b></span>';
		else
			var markup =  repo.text;

		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;

										// Register the formatting script
										$this->registerJs($formatJs, \yii\web\View::POS_HEAD);
                                        echo Select2::widget([
                                            'name' => 'id_instrumento_padre',
                                            'id' => 'id_instrumento_padre',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione  ...',
                                                'class' => '',
                                                'data-id' => 'id_instrumento_padre',
                                            ],
                                            'pluginOptions' => [
												'allowClear' => true,
												'minimumInputLength' => 3,
												'ajax' => [
													'url' => Yii::$app->request->baseUrl.'/index.php?r=humano%2Fbusquedacamposajax',
													'dataType' => 'json',
													'delay' => 350,
													'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
													'processResults' => new JsExpression('function(data, params) {
														$("#id_instrumento_padre").focus();
														return {
															results: $.map(data, function (item) {
																return {
																	id: item.id,
																	text: item.campo,
																	opcion: item.opcion,
																}
															})
														};
													}'),
													'cache' => true
												],
												'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
												'templateResult' => new JsExpression('formatRepo'),
												'templateSelection' => new JsExpression('formatRepo'),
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
                            </div>

							<div class = "col-md-12 col-xs-12"><br/></div>

							<?php
								$class = ($array_asociacionopcion)?'':'hide';
							?>
                            <div id="divopciones" name="divopciones" class = "col-md-12 <?=$class?>">
                                <div class="col-md-12 col-xs-12">
                                    <?= Html::label('Opciones respuesta').'<br/>';?>
									<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
									<table id = "Topciones" name = "Topciones" class="table table-bordered table-striped table-condensed">
										<thead>
											<th><label>Nombre</label></th>
											<th width = "10px" class="text-center" ><label>Opción<br/>Correcta</label></th>
											<th width = "10px"></th>
										</thead>
										<tbody>
											<?php
												if($array_asociacionopcion){
													foreach($array_asociacionopcion as $key => $value) {
														?>
															<tr id ="Fila<?=base64_encode($array_opciones[$value['id_opcion']])?>" name ="Fila<?=base64_encode($array_opciones[$value['id_opcion']])?>" indice='<?=base64_encode($array_opciones[$value['id_opcion']])?>'>
																<td><label><?=$array_opciones[$value['id_opcion']]?></label></td>
																<td class = "text-center">
																	<?php
																		$checked = ($value['opcion_correcta'] == 1)?'checked':'';
																		if($model->tipo_campo == 'select'){
																			?><label>N/A</label><?php
																		}else{
																			if($model->tipo_campo == 'radio'){
																				?><input type = '<?=$model->tipo_campo?>' id = "CheckboxOpcion-<?=base64_encode($array_opciones[$value['id_opcion']])?>" name = 'radio_opcion' <?=$checked?> class = "CheckboxOpcion" style = ""><?php
																			}
																			if($model->tipo_campo == 'checkbox'){
																				?><input type = '<?=$model->tipo_campo?>' id = "CheckboxOpcion-<?=base64_encode($array_opciones[$value['id_opcion']])?>" name = 'checkbox_opcion' <?=$checked?> class = "CheckboxOpcion" style = ""><?php
																			}
																		}
																	?>
																</td>
																<td class = 'text-center'>
																	<span id = '<?=base64_encode($array_opciones[$value['id_opcion']])?>' class='glyphicon glyphicon-remove text-danger' data-toggle='tooltip' data-placement='bottom' data-html='true' title='<label>ELIMINAR OPCIÓN</label>' onclick = 'BorrarOpcion(this)'></span>
																</td>
															</tr>
														<?php
													}
												}
											?>
										</tbody>
									</table>
									
									<div class="col-md-10 col-xs-12">
										<select id="opciones" name="opciones" class="col-md-12 form-control" >
											<?php 
												foreach ($array_opciones as $key => $value) {
													?><option value="<?=$key?>"><?=$value?></option><?php
												}
											?>
										</select>
									</div>

									<div class="col-md-2 col-xs-12 text-left">
										<?= Html::Button('Agregar opción', ['id' => 'agregar_opcion',  'class' => 'btn btn-success btn-xs', 'style' => 'min-height: 20px;']) ?>
									</div>
                                </div>
                            </div>

                            <div class = "col-md-12 col-xs-12"><br/>
                                <div class="col-md-12 col-xs-12">
                                    <?php
                                        echo $form->field($model, 'imagen')->hiddenInput();
                                        $array_archivos = [];$array_imagenes=[];
                                        if(isset($model->imagen) && !empty($model->imagen)){
                                            $array_archivos[] = array(
                                                'caption' => $model->imagen,
                                                // 'width' => '120px',
                                                'showDelete' => true,
                                                'showRemove' => false,
                                            );
                                            $array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/instrumentoevaluacion/'.$model->imagen;
                                        } 

                                        echo FileInput::widget([
                                            'name' => 'imagen',
                                            'options'=>[
                                                'enctype' => 'multipart/form-data',
                                                'multiple' => false,
                                            ],
                                            'language' => 'es',
                                            'pluginOptions' => [
                                                'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                                'previewClass' => "bg-warning",
                                                'initialPreview' => $array_imagenes,
                                                'initialPreviewConfig' => $array_archivos,
                                                'overwriteInitial'=>true,
                                                'minFileCount' => 0,
                                                'maxFileCount' => 1,
                                                'showCaption' => false,
                                                'showUpload' => false,
                                                'showRemove' => false,
                                                'showDelete' => false,
                                                'cache' => false,
                                                'browseClass' => 'btn btn-primary btn-block',
                                                'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                                'browseLabel' =>  'Seleccione imagen',
                                                'initialPreviewAsData'=> true,
                                                'allowedFileExtensions' => ["jpg", "png","jpeg","pdf"],
                                            ],
                                            'pluginEvents'=>[
											   "fileloaded" => "function(event, file, previewId, index, reader) {
												console.log(file.name);
													$('#guardar').removeAttr('disabled');
													$('#campo-imagen').val(file.name);
												}",
											   'fileerror'=>'function(event, data, msg) {
													$("#guardar").attr("disabled","disabled");
													$("#campo-imagen").val("");
												}',
											   'fileclear'=>'function(event, data, msg) {
													$("#campo-imagen").val("");
												}'
											],
                                        ]);
                                    ?>
                                </div>  
                            </div>
            
                            <div class = "col-md-12 col-xs-12"><br/></div>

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
?>
<script type="text/javascript">
    var titulo_msg = '<label>CREACIÓN INSTRUMENTO</label>';
	var array_campo_padre = <?php echo json_encode($array_campo_padre, JSON_FORCE_OBJECT)?>;
    $(function() {
        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

		// Cargar informacion campo INSTRUMENTO PADRE
		$.each(array_campo_padre, function( index, value ) {
			$("#id_instrumento_padre").append(new Option(value, index));
			$('#id_instrumento_padre').val(index).trigger('change');
		});

        // Muestra caja opciones lista
        $("#campo-tipo_campo").change(function() {
			$('.classOpciones').addClass('hide');
			$('.classTablasBasicas').addClass('hide');
			$('#url').val('').trigger('change');
			$('#opciones').val('').trigger('change');

			$('#campo-nombre_tabladb').val(null).trigger('change');	

            if(this.value == 'select'){
                $('.classOpciones').removeClass('hide');
            }else{
				if(this.value == 'tablabasica'){
					$('.classTablasBasicas').removeClass('hide');
				}else{
					$('.classOpciones').addClass('hide');
					
				}
            }
        });

        // Consultar campos tabla
        $("#campo-nombre_tabladb").change(function() {
			var valor = this.value;
			$("#loading").removeClass("hide");
			if(valor){
				setTimeout(function(){
					$.ajax({
						url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=formularioatributo%2Flistacampostabla'?>',
						type: 'post',
						async: false, 
						dataType: "json",
						data: {'url':valor},
						success: function (resp) {
							$("#loading").addClass("hide");	
							$('#campos').find('option').remove().end();

							if(resp.success == 1){
								$.each(resp.msg, function( i, v ) {
									$("#campos").append(new Option(v, i));
								})
								$('#campos').val('').trigger('change').attr('disabled', false);
							}else{
								$("#campos").append(new Option(resp.msg, null));
								$("#campos").val(["null"]).trigger('change').attr('disabled', true);
							}
						}
					});	
				}, 30);
			}else{
				$("#loading").addClass("hide");	
			}
        });

		$('#opciones').editableSelect();
		// Agregar una opcion por parte de usuario
        $('#agregar_opcion').on('click', function () {
			data = [];
			if(!$('#opciones').val()){
				data['success'] = 0;
				data['msg'] = '<label>Seleccione la opción respuesta que desea agregar.</label>';
				lanzaRespuesta(titulo_msg, data);
				$('#opciones').val('').trigger('change');
				return false;
			}

			// Valida partes que no este duplicadas o asignadas dos veces
			data = [];
            if(validarOpciones() == 'N'){
				data['success'] = 0;
				data['msg'] = '<label>La opción ya esta asignada.</label>';
				lanzaRespuesta(titulo_msg, data);
				$('#opciones').val('').trigger('change');
				return false;
			}

			// console.log('opciones', $("#opciones").val());
			var idopcion = Base64.encode($("#opciones").val());
			var cadena = "<tr id='Fila"+idopcion+"' name='Fila"+idopcion+"' indice='"+idopcion+"'>";
			cadena+= "<td><label>"+$("#opciones").val()+"</label></td>";

			if($('#campo-tipo_campo').val() == 'checkbox')
				cadena+= "<td class = 'text-center'><input type = 'checkbox' id = 'CheckboxOpcion-"+idopcion+"' name = 'checkbox_opcion' class = 'CheckboxOpcion' style = ''></td>";
			
			if($('#campo-tipo_campo').val() == 'radio')
				cadena+= "<td class = 'text-center'><input type = 'radio' id = 'CheckboxOpcion-"+idopcion+"' name = 'radio_opcion' class = 'CheckboxOpcion' style = ''></td>";

			if($('#campo-tipo_campo').val() == 'select')
				cadena+= "<td class = 'text-center'><label>N/A</label></td>";


			cadena+= "<td class = 'text-center'><span id = '"+idopcion+"' class='glyphicon glyphicon-remove text-danger' data-toggle='tooltip' data-placement='bottom' data-html='true' title='ELIMINAR OPCIÓN' onclick = 'BorrarOpcion(this)'></span></td>";

			cadena+= "</tr>";
			$('#Topciones').append(cadena);
			$('#opciones').val('').trigger('change');
			$('#opciones').get(0).focus();
			$('[data-toggle="tooltip"]').tooltip();
		});

        //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body .camposPregunta input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
            });
            $(this).focus();
        });

        $("#enviar").click(function() {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';var pestana = '';
            $(".panel-body .camposPregunta input, select").each(function() {
                if(($(this).attr('aria-required') == 'true' && !$(this).val()) || $(this).attr('aria-invalid') == 'true'){
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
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
                data['msg'] = pestana;
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }
            
			// Valida partes que no este duplicadas o asignadas dos veces
			data = [];
            if(validarOpciones() == 'N'){
				data['success'] = 0;
				data['msg'] = '<label>La opción ya esta asignada.</label>';
				lanzaRespuesta(titulo_msj, data);
				$('#opciones').val('').trigger('change');
				$('#loading').addClass('hide');
				$btn.button('reset');
				return false;
			}

			//Recorrer opciones para guardar
			var var_opciones = '';
			$('#lista_opciones').val('');
			$('table#Topciones').find("tr").each(function() {
				if(this.id.replace('Fila','')){
					var_opciones+= this.id.replace('Fila','');
					if($('input[id="CheckboxOpcion-'+this.id.replace('Fila','')+'"]').prop('checked') == true){
						var_opciones+=':CORRECTA';
					}
					var_opciones+='<||>';
				}
			});
			$('#lista_opciones').val(var_opciones);

            if($("#campo-tipo_campo").val()=='tablabasica' && !$('#campo-campo_tabladb').val()){
                data['success'] = 0;
                data['msg'] = '<label>Seleccione la tabla básica de la lista</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#campo-tipo_campo").val()=='tablabasica' && ($('#campo-campo_tabladb').val() == 'null' || !$('#campo-campo_tabladb').val())){
                data['success'] = 0;
                data['msg'] = '<label>Seleccione el campo de la tabla básica de la lista</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            if($("#campo-tipo_campo").val() != 'tablabasica'){
                $('#campo-campo_tabladb').val('').trigger('change');
            }

            //validar que no haya un instrumento con el mismo código
            if($("#campo-codigo").val()){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=instrumentoteorico%2Frevisarexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#campo-codigo").val(), 'edicion': '<?=$model->id_campo?>'},
                    success: function (resp) {
                        if(resp == 1){
                            data['success'] = 0;
                            data['msg'] = '<label>el instrumento que desea crear ya existe</label>';  
                            event.preventDefault();
                            $btn.button('reset');
                            $('#loading').addClass('hide');
                            lanzaRespuesta(titulo_msg, data);return false;
                        }else{
                            $btn.button('reset');
                            $('#loading').removeClass('hide');
                        }
                    }
                });
            }

            $btn.button('reset');
        });
    });

	function validarOpciones(){
		var array_opciones = [];valido = 'S';
		$('table#Topciones').find("tr").each(function() {
			if(this.id.replace('Fila','')){
				array_opciones[array_opciones.length] = this.id.replace('Fila','');
				if($.inArray(Base64.encode($('#opciones').val()), array_opciones)  != -1){
					valido = 'N';
				}
			}
		});
		return valido;
	}

	function BorrarOpcion(opcion){
		lanzaConfirmacion('<label>Eliminación opción respuesta</label>','<label>¿Realmente desea eliminar la opción <em><u>'+Base64.decode(opcion.id)+'</u></em>?</label>', 'eliminar_opcion('+"'"+opcion.id+"'"+')');
	}

	function eliminar_opcion(opcion){
		$('tr[name="Fila'+opcion+'"]').remove();
		$('#myModal').modal('hide');
	}

</script>