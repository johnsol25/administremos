<?php
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1 
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use yii\widgets\MaskedInput; // http://demos.krajee.com/masked-input
use kartik\file\FileInput;

/* @var $this yii\web\View */
/* @var $model app\models\Parte */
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
// echo"<pre>";print_r($MarcaPartes);die;
// echo"<pre>array_cantidad_inventario ";print_r($array_cantidad_inventario);die;
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}

$array_atributos = [];

$integracion = (isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])) || (isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa']));
?>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    .krajee-default.file-preview-frame .kv-file-content {
        width: auto;
        height: 160px;
    }

    .text-info{
        /*float: right;*/
    }

    .nav-tabs > li > span {
        display:none;
        cursor:pointer;
        position:absolute;
        right: 6px;
        top: 8px;
        color: red;
    }
    .nav-tabs > li:hover > span {
        display: inline-block;
    }
	
	/*Quitar alineacion de las fotos en los campos fileinput*/
	.krajee-default.file-preview-frame{
		float: none !important;
	}

	.nav-tabs > li > a {
		margin-right: 2px !important;
		line-height: 1.42857143 !important;
		border: 1px solid #ddd !important;
		border-radius: 4px 4px 0 0 !important;
	}

	.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus {
		color: #fff !important;
		cursor: default;
		background-color: #5BC0DE !important;
		border: 1px solid #ddd !important;;
		border-bottom-color: transparent;
	}
</style>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
                    <div class="col-md-12 clearfix"><br/></div>
                    <?php $form = ActiveForm::begin([
                        'options'=>['id' => 'FormPartes', 'enctype'=>'multipart/form-data'] // important
                    ]); ?>
                        <div class= "hide">
                            <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                            <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
							<input type = "hidden" id = "guardadoexterno" name = "guardadoexterno">
                        </div>

                        <ul class="nav nav-tabs" id="myTabs" role="tablist">
                            <li role="presentation" class="active"><a href="#home" id="home-tab" role="tab" data-toggle="tab" aria-controls="home" aria-expanded="true">Creación</a></li> 
                            <li role="presentation" class=""><a href="#profile" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile" aria-expanded="false">Caracterización</a></li>
                            <li role="presentation" class=""><a href="#clasi" role="tab" id="clasi-tab" data-toggle="tab" aria-controls="clasi" aria-expanded="false">Clasificación</a></li>
                        </ul>
                        <div class="tab-content" id="myTabContent"> 
                            <div class="tab-pane fade active in" role="tabpanel" id="home" aria-labelledby="home-tab">
                                <br/>
                                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                  <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="headingOne">
                                      <h4 class="panel-title">
                                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
											<label>Datos básicos</label>
                                        </a>
                                      </h4>
                                    </div>
                                    <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                        <div class="panel-body">
                                            <div class="clearfix col-md-4">
                                                <?php
                                                    echo $form->field($model, 'icono')->hiddenInput();
                                                    $array_archivos = [];$array_imagenes=[];
                                                    if(isset($model->icono) && !empty($model->icono)){
                                                        $array_archivos[] = array(
                                                            'caption' => trim('ICONO PARTE'),
                                                            // 'width' => '120px',
                                                            'showDelete' => true,
                                                            'showRemove' => false,
                                                        );
                                                        // $array_imagenes[] = Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.$model->icono;
                                                        $array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/partes/iconos/'.$model->icono;
													} 

                                                    echo FileInput::widget([
                                                        'name' => 'icono',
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
                                                            'browseLabel' =>  'Seleccione Icono',
                                                            'initialPreviewAsData'=> true,
                                                            'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                        ],
                                                        'pluginEvents'=>[
                                                           "fileloaded" => "function(event, file, previewId, index, reader) {
                                                            console.log(file.name);
                                                                $('#guardar').removeAttr('disabled');
                                                                $('#parte-icono').val(file.name);
                                                            }",
                                                           'fileerror'=>'function(event, data, msg) {
                                                                $("#guardar").attr("disabled","disabled");
                                                                $("#parte-icono").val("");
                                                            }',
                                                           'fileclear'=>'function(event, data, msg) {
                                                                $("#parte-icono").val("");
                                                            }'
                                                        ],
                                                    ]);
                                                ?>
                                            </div>

                                            <div class="clearfix col-md-8">
                                                <div class="col-md-4">
                                                    <label>Consecutivo Administremos</label><br><label class="form-control"><?=strtoupper($model->id_parte)?></label>
                                                </div>

                                                <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                                                <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
                                                <div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>

                                                <div class="col-md-6">
                                                    <?= $form->field($model, 'nombre_fabricante')->textInput([
														'maxlength' => true,
														'titulo' => $model->getAttributeLabel('nombre_fabricante'),
														'tab' => 'Creación',
													]) ?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

                                                <div class="col-md-6">
                                                    <?= $form->field($model, 'nombre')->textInput([
														'maxlength' => true,
														'titulo' => $model->getAttributeLabel('nombre'),
														'tab' => 'Creación',
													]) ?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>
                                                <div class="col-md-12 clearfix"></div>

                                                <div class="col-md-6">
                                                    <?php
                                                        if(empty($model->referencia_principal) || isset($permisos[11])){
                                                            echo $form->field($model, 'referencia_principal')->textInput([
																'maxlength' => true,
																'titulo' => $model->getAttributeLabel('referencia_principal'),
																'tab' => 'Creación',
															]);
                                                        }else{
                                                            echo '<label>'.$model->getAttributeLabel('referencia_principal').'</label><br><label class="form-control">'.strtoupper($model->referencia_principal).'</label>';
                                                        }
                                                    ?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

                                                <div class="col-md-6">
                                                    <?php
                                                        if(empty($model->referencia_inteligente) || isset($permisos[11])){
                                                            echo $form->field($model, 'referencia_inteligente')->textInput([
																'maxlength' => true,
																'titulo' => $model->getAttributeLabel('referencia_inteligente'),
																'tab' => 'Creación',
															]);
                                                        }else{
                                                            echo '<label>'.$model->getAttributeLabel('referencia_inteligente').'</label><br><label class="form-control">'.strtoupper($model->referencia_inteligente).'</label>';
                                                        }
                                                    ?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

                                                <div class="clearfix col-md-12"></div>
     
                                                <div class="col-md-6">
												   <?php
													   // echo $model->grupo_inventario_id;
													   // echo "<pre>";print_r($array_subgrupoinventario);
													   $id_grupo = null;
													   foreach($array_subgrupoinventario AS $keygrupo => $subgrupos){
														   $id_grupo = $keygrupo;
														   foreach($subgrupos AS $idsubgrupo => $nosubgrupo){
																if($idsubgrupo == $model->grupo_inventario_id){
																	$id_grupo_seleccionado = $id_grupo;
																}
														   }
													   }
												   ?>
													<?php
														echo Html::label('Grupo Inventario');
														echo Select2::widget([
															'id' => 'grupo_inventario',
															'name' => 'grupo_inventario',
															'data' => $array_grupoinventario,
															'value' => $id_grupo_seleccionado,
															'options' => [
																'multiple' => false, 
																'placeholder' => 'Grupo Inventario...',
																'class' => 'form-control requerido claseNCiudad',
																'titulo' => 'Grupo Inventario',
																'tab' => 'Creación',
															],
															'pluginOptions' => [
																'allowClear' => true
															],
															'pluginEvents' => [
																"change" => "function() {
																	completarsubgrupoinventario(this.value);
																}",
																"select2:select" => "function() {
																	completarsubgrupoinventario(this.value);
																}",
																"select2:unselect" => "function() {
																	$('#parte-grupo_inventario_id').find('option').remove().end();
																}"
															],										
														]);
													?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

                                               <div class="col-md-6">
                                                    <?=$form->field($model, 'grupo_inventario_id')->widget(Select2::classname(), [
                                                            'data' => $array_subgrupoinventario[$id_grupo_seleccionado],
                                                            'language' => 'es',
                                                            'options' => [
																'placeholder' => 'Grupo de inventario ...',
																'titulo' => $model->getAttributeLabel('grupo_inventario_id'),
																'tab' => 'Creación',
															],
                                                            'pluginOptions' => [
                                                                'allowClear' => true
                                                            ],
                                                        ])->label($model->getAttributeLabel('grupo_inventario_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Debe elegir primero el grupo inventario"></span>');;
                                                    ?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

												<div class="clearfix col-md-12"></div>

                                                <div class="col-md-6">
                                                    <?=$form->field($model, 'id_cuenta_contable')->widget(Select2::classname(), [
                                                            'data' => $array_cuenta_contable,
                                                            'language' => 'es',
                                                            'options' => [
																'placeholder' => 'Cuenta contable ...',
																'titulo' => $model->getAttributeLabel('id_cuenta_contable'),
																'tab' => 'Creación',
															],
                                                            'pluginOptions' => [
                                                                'allowClear' => true
                                                            ],
                                                        ]);
                                                    ?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>	

                                                <div class="col-md-6">
                                                    <?=$form->field($model, 'id_tipo_inventario')->widget(Select2::classname(), [
                                                            'data' => $array_tipo_inventario,
                                                            'language' => 'es',
                                                            'options' => ['placeholder' => 'Tipo inventario ...'],
                                                            'pluginOptions' => [
                                                                'allowClear' => true
                                                            ],
                                                        ]);
                                                    ?>
                                                </div>

												<div class="clearfix col-md-12"></div>

                                                <div class="col-md-6">
                                                    <?=$form->field($model, 'id_tipo_repuesto_inventario')->widget(Select2::classname(), [
                                                            'data' => $array_tipo_repuesto_inventario,
                                                            'language' => 'es',
                                                            'options' => ['placeholder' => 'Tipo repuesto inventario ...'],
                                                            'pluginOptions' => [
                                                                'allowClear' => true
                                                            ],
                                                        ]);
                                                    ?>
                                                </div>

                                                <div class="col-md-6">
                                                    <?=$form->field($model, 'id_politica_mantenimiento')->widget(Select2::classname(), [
                                                            'data' => $array_politica_manto,
                                                            'language' => 'es',
                                                            'options' => ['placeholder' => 'politica mantenimiento ...'],
                                                            'pluginOptions' => [
                                                                'allowClear' => true
                                                            ],
                                                        ]);
                                                    ?>
                                                </div>

                                            </div>

                                            <div class = "col-md-3 hide">
                                                <?= $form->field($model, 'parte_id')->textInput(['maxlength' => true, 'value' => 1, 'class' => 'hide']) ?>
                                            </div>

                                            <div class="col-md-12 clearfix"><hr/><h5><b>Unidad medida inventario</b></h5></div>
                                            <div id="" class="panel panel-default col-md-12"><br>
                                                <div class="col-md-6">
                                                    <?php
                                                        echo $form->field($model, 'unidad_medida_compra_id')->widget(Select2::classname(), [
                                                            'data' => $SistemasMedida,
                                                            'language' => 'es',
                                                            'options' => ['placeholder' => 'Seleccione ...'],
                                                            'pluginOptions' => [
                                                                'allowClear' => true
                                                            ],
                                                        ])->label($model->getAttributeLabel('unidad_medida_compra_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Unidad de medida  de compra de la parte"></span>');
                                                    ?>
                                                </div>

                                                <div class = "col-md-3">
                                                    <?= $form->field($model, 'cantidad_medida_compra')->textInput(['maxlength' => true])->label($model->getAttributeLabel('cantidad_medida_compra').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad lote económico"></span>'); ?>
                                                </div>

                                                <div class = "col-md-3">
                                                    <?= $form->field($model, 'periodo_cubrimiento_lote_economico')->textInput(['maxlength' => true])->label($model->getAttributeLabel('periodo_cubrimiento_lote_economico').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Periodo de cubrimiento del lote económico en días"></span>'); ?>
                                                </div>
                                            </div>

                                            <div class="clearfix col-md-12"></br></div>

                                            <div class="col-md-12 clearfix"><hr/><h5><b>Unidad medida adicional</b></h5></div>
                                            <div id="" class="panel panel-default col-md-12"><br>
                                                <div class="col-md-6">
                                                    <?php
                                                        echo $form->field($model, 'unidad_medida_adicional_id')->widget(Select2::classname(), [
                                                            'data' => $SistemasMedida,
                                                            'language' => 'es',
                                                            'options' => ['placeholder' => 'Seleccione ...'],
                                                            'pluginOptions' => [
                                                                'allowClear' => true
                                                            ],
                                                        ])->label($model->getAttributeLabel('unidad_medida_adicional_id').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Unidad de medida adicional de compra de la parte"></span>');
                                                    ?>
                                                </div>

                                                <div class = "col-md-3">
                                                    <?= $form->field($model, 'cantidad_medida_adicional')->textInput(['maxlength' => true])->label($model->getAttributeLabel('cantidad_medida_adicional').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad lote económico"></span>'); ?>
                                                </div>
                                            </div>

                                            <div class="col-md-12 clearfix"><br></div>

                                            <div class = "col-md-3">
                                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                <?=$form->field($model, 'is_activo')->widget(Select2::classname(), [
                                                        'data' => ['0'=> 'NO','1'=> 'SI'],
                                                        'language' => 'es',
                                                        'options' => [
															'placeholder' => 'Seleccione ...',
															'titulo' => $model->getAttributeLabel('is_activo'),
															'tab' => 'Creación',
														],
                                                        'pluginOptions' => [
                                                            'allowClear' => true
                                                        ],
                                                    ])->label($model->getAttributeLabel('is_activo').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="¿Parte comporta como activo?"></span>');
                                                ?>
                                            </div>

                                            <div class = "col-md-3">
                                                <?=$form->field($model, 'id_serial')->widget(Select2::classname(), [
                                                        'data' => $array_seriales,
                                                        'language' => 'es',
                                                        'options' => [
															'placeholder' => 'Seleccione ...',
															'titulo' => $model->getAttributeLabel('id_serial'),
															'tab' => 'Creación',
														],
                                                        'pluginOptions' => [
                                                            'allowClear' => true
                                                        ],
                                                    ])->label($model->getAttributeLabel('id_serial').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="¿Parte tiene serial?"></span>');
                                                ?>
                                            </div>

                                            <div class="col-md-6">
                                                <?php $id_nodo_padre = isset($id_nodo_padre)?$id_nodo_padre:'';
                                                    echo $form->field($model, 'id_estructura_arbol')->widget(Select2::classname(), [
                                                        'data' => $lista_estructura_arbol,
                                                        'language' => 'es',
                                                        'options' => ['placeholder' => 'Seleccione ...'],
                                                        'pluginOptions' => [
                                                            'allowClear' => true
                                                        ],
                                                        'pluginOptions' => ['allowClear' => true],
                                                        'pluginEvents' => [
                                                           "select2:select" => "function() {
                                                                $('#nombre_nodo').val('');
                                                            }",
                                                           "select2:unselect" => "function() {

                                                            }" 
                                                        ]
                                                    ])->label($model->getAttributeLabel('id_estructura_arbol').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Elija el activo padre de la lista"></span>');
                                                ?>
                                            </div>

											<div class="col-md-12 clearfix"></div>

                                            <div class = "col-md-3">
                                                <?=$form->field($model, 'cantidad_en_activo_mayor')->textInput(['maxlength' => true])->label($model->getAttributeLabel('cantidad_en_activo_mayor').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad de esta parte que trae el activo mayor (vehículo)"></span>');?>
                                            </div>

											<div class="col-md-2">
                                                <?php
													$array = ['1'=> 'Enviar'];
													echo $form->field($model, 'alerta_consumo')->widget(Select2::classname(), [
                                                        'data' => $array,
                                                        'language' => 'es',
                                                        'options' => [
															'placeholder' => 'Seleccione ...',
															'titulo' => $model->getAttributeLabel('is_activo'),
															'tab' => 'Creación',
														],
                                                        'pluginOptions' => [
                                                            'allowClear' => true
                                                        ],
                                                    ])->label($model->getAttributeLabel('alerta_consumo').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Enviar alerta cuando la parte es consumida en una tarea solicitada"></span>');
                                                ?>
                                            </div>

                                            <div class = "col-md-3">
                                                <?php
													if($Hijos){
														echo '<label>'.$model->getAttributeLabel('activate').'</label>';
														echo '&nbsp<label><span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Para inactivar una parte es necesario que no tenga hijos en el árbol toxonómico."></span></label>';
														echo '<label class = "form-control">'.Yii::$app->params['estado_parte'][$model->activate].'</label>';
														echo '<br/>';
													}else{
														echo $form->field($model, 'activate')->widget(Select2::classname(), [
															'data' => Yii::$app->params['estado_parte'],
															'language' => 'es',
															'options' => [
																'placeholder' => 'seleccione ...',
																'titulo' => $model->getAttributeLabel('activate'),
																'tab' => 'Creación',
															],
															'pluginOptions' => [
																'allowClear' => true
															],
														]);
													}
                                                ?>
                                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                            </div>

											<!--                  
											<div class="col-md-3">
                                                <br><br>
                                                <?=Html::textInput('nombre_nodo', '', ['id'=> 'nombre_nodo', 'class' => 'form-control hide', 'placeholder' => 'Digite Nombre nodo padre']);?>
                                            </div> 
											-->

                                            <div class="col-md-12 clearfix"></div>

                                            <div class="col-md-12">
                                                <?=Html::label('Lista documentos externos');?>
                                                <?php
                                                    echo Select2::widget([
                                                        'id' => 'documentos_externos',
                                                        'name' => 'documentos_externos',
                                                        'data' => $array_documento_externos,
                                                        'value' => isset($id_documento_asignado)?$id_documento_asignado:[],
                                                        'options' => [
                                                            'multiple' => false, 
                                                            'placeholder' => 'Seleccione ...',
                                                            'class' => 'form-control requerido claseNCiudad'
                                                        ],
                                                        'pluginOptions' => [
                                                            'allowClear' => true
                                                        ],
                                                    ]);

                                                ?>
                                            </div>

                                            <div class="col-md-12 clearfix"><br></div>

                                            <div class="col-md-6">
                                                <label>Usuario Creador</label><br><label class="form-control"><?=strtoupper($usuario_creador['usuario'])?></label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Fecha Creación</label><br><label class="form-control"><?=strtoupper($model->fecha_creacion)?></label>
                                            </div>

                                            <div class="col-md-12 clearfix"><br/></div>

											<div class="clearfix col-md-4">
												<?php
													echo $form->field($model, 'ubicacion')->textInput(['maxlength' => true, 'class' => 'form-control']);
												?>
											</div>

											<div class="col-md-4">
												<?php
													echo $form->field($model, 'id_lugar_almacenamiento')->widget(Select2::classname(), [
														'data' => $array_lugar_almacenamiento,
														'language' => 'es',
														'options' => ['placeholder' => 'Seleccione lugar de Almacenamiento...'],
														'pluginOptions' => [
															'allowClear' => true
															
														],
													]);
												?>
											</div>

											<div class="col-md-4">
												<?=$form->field($model, 'id_grupo_impositivo')->widget(Select2::classname(), [
														'data' => $array_grupo_impositivo,
														'language' => 'es',
														'options' => ['placeholder' => 'Grupo Impositivo ...'],
														'pluginOptions' => [
															'allowClear' => true
														],
													]);
												?>
											</div>

											<div class="col-md-12 clearfix"><hr>
												<h5>
													<b>Más Atributos</b>
													<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span>
												</h5>
											</div>
                                            <div id="DivAtributosCre" class="panel panel-default col-md-12">
												<div class="col-md-12 clearfix"><br></div>
                                                <?php
                                                    // echo "<pre>";print_r($array_atributos_creacion);
                                                    $array_data = [];$i=0;
                                                    foreach ($array_atributos_creacion as $key => $value) {
                                                        $valor = isset($value['valor'])?$value['valor']:'';
                                                        ?>
                                                            <div class="col-md-4">
																<?=Html::label($value['nombre'].'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'.$value['texto_ayuda'].'"></span>','');?>
                                                                <?php
                                                                    if($value['tipo'] == 'field'){
                                                                        echo Html::textInput('parte_attr'.$key, $valor, ['id'=> 'parte_attr'.$key, 'class' => 'form-control', 'placeholder' => 'Digite ...',]);
                                                                    }
                                                                    if($value['tipo'] == 'select'){
                                                                        $array_opciones = [];
                                                                        if(isset($value['opciones'])){
                                                                            foreach ($value['opciones'] as $key1 => $data_opcion) {
                                                                               $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
                                                                            }
                                                                        }
                                                                        echo Select2::widget([
                                                                            'id' => 'parte_attr'.$key,
                                                                            'name' => 'parte_attr'.$key,
                                                                            'data' => $array_opciones,
                                                                            'value' => $value['valor'],
                                                                            'options' => [
                                                                                'multiple' => false, 
                                                                                'placeholder' => 'Seleccione ...',
                                                                                'class' => 'form-control requerido claseNCiudad'
                                                                            ],
                                                                            'pluginOptions' => [
                                                                                'allowClear' => true
                                                                            ],
                                                                        ]);
                                                                    }
                                                                ?>
                                                            </div>
                                                        <?php
                                                        $i++;
                                                        if($i == 3){
                                                            ?><div class="col-md-12 clearfix"><br/></div><?php
                                                            $i=0;
                                                        }
                                                    }
                                                ?>
                                                <div class="col-md-12 clearfix"><br/></div>
                                            </div>

                                            <div class = "col-md-12 clearfix"><br></div>
                                        </div>
                                    </div>
                                  </div>
                                  <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="headingTwo">
                                      <h4 class="panel-title">
                                        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
											<label>Documentación</label>
                                        </a>
                                      </h4>
                                    </div>
                                    <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                      <div class="panel-body">
                                        <input type="hidden" id="archivo_explosion" name ="archivo_explosion">
                                            <?php
                                                // echo "<pre>";print_r($array_documento);
                                                $array_archivos = [];$array_imagenes=[];$descripcion = '';
                                                if(isset($array_documento)){
                                                    foreach ($array_documento as $key => $value) {
                                                       if($key == 50){
                                                            // echo "<pre>";print_r($value); 
                                                            foreach ($value as $key1 => $value1) {
                                                                // echo "<pre>";print_r($value1);
                                                                if($key1 == 0){
                                                                    $type = 'image';
                                                                    if(pathinfo($value1['nombre'], PATHINFO_EXTENSION)=='pdf')
                                                                        $type = 'pdf';

                                                                    $array_archivos[] = array(
                                                                        'caption' => trim($value1['nombre']),
                                                                        'width' => '120px',
                                                                        'showDelete' => true,
                                                                        'showRemove' => false,
                                                                        'type' => $type,
                                                                    );
                                                                    $array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/partes/'.$value1['nombre'];
                                                                    $descripcion = $value1['descripcion'];
                                                                    ?><script type="text/javascript">$('#archivo_explosion').val('1');</script><?php
                                                                }
                                                            }
                                                       }
                                                    }                                                    
                                                }
                                            ?>

                                            <div class="col-md-12">
                                                <div class="col-md-7">
													<?= Html::label('PLANO EXPLOSIÓN', 'explosion') ?>
                                                    <textarea id="text_explosion" name="text_explosion" class = "form-control" placeholder="Digite descripición.." style="resize:none" rows="14"><?=$descripcion?></textarea>
                                                </div>
                                                <div class="col-md-5">
													<?= Html::label('ARCHIVOS PLANO EXPLOSIÓN', 'file_planoexplosion') ?>
                                                    <?php
                                                        echo FileInput::widget([
                                                            'name' => 'explosion',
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
                                                                'browseClass' => 'btn btn-primary btn-block',
                                                                'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
                                                                'browseLabel' =>  'Seleccione archivo',
                                                                'initialPreviewAsData'=> true,
                                                                'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
                                                            ],
                                                            'pluginEvents'=>[
                                                               "fileloaded" => "function(event, file, previewId, index, reader) {
                                                                    // console.log(file);
                                                                    $('#enviar').removeAttr('disabled');
                                                                    $('#archivo_explosion').val('1');
                                                                }",
                                                               'fileerror'=>'function(event, data, msg) {
                                                                    $("#enviar").attr("disabled","disabled");
                                                                }',
                                                               'fileclear'=>'function(event) {
                                                                    $("#archivo_explosion").val("0");
                                                                }',
                                                            ],
                                                        ]);
                                                    ?>
													<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                                </div>
                                            </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="panel panel-default">
                                    <div class="panel-heading" role="tab" id="headingThree">
                                      <h4 class="panel-title">
                                        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
											<label>Taxonomía</label>
                                        </a>
                                      </h4>
                                    </div>
                                    <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                      <div class="panel-body">
                                           <div class="col-md-12 panel_taxonomia" style="overflow: auto; max-height: 100px !important; min-height: 100px;">
												<?=\yiidreamteam\jstree\JsTree::widget([
													'containerOptions' => [
														'class' => 'data-tree',
													],
													'jsOptions' => [
														'core' => [
															'multiple' => false,
															'data' => [
																'url' => Yii::$app->request->baseUrl.'/index.php?r=gestiontareas%2Farboltaxomonia',
																"dataType" => "json" // needed only if you do not supply JSON headers
															],
															'themes' => [
																// "theme" => "default",
																'dots' => true,
																'icons' => true,
															],
															"check_callback" => true, // Las opciones del menu emergente son deshabilitadas con false
															// "check_callback" => function ($operation, $node, $parent, $position, $more) {
															//     
															// },
														],
														 "state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
														"plugins" => ["state"],
													]
												]);
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                  </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" role="tabpanel" id="profile" aria-labelledby="profile-tab">
                                <div class="row clearfix"><br></div>

								<div class="row text-right">
									<div class="col-md-12 col-xs-12 text-right">
										<?php
											echo Html::button("<span class='glyphicon glyphicon-eye-open text-default'></span> Ver Marcas Inactivadas",
												[
												'class'=>'btn btn-xs btn-info',
												'onclick' => "vermarcasinactivadas()",
												'data-toggle'=>'tooltip',
												'data-html'=>'true',
												'data-placement'=>'left',
												'title' => '<label>Ver / Inactivar Marcas Inactivas</label>', 
												// 'style' => 'border:0; background:transparent',
											]);
										?>
									</div>
								</div>

                                <ul class="nav nav-tabs myMarcas" id="myMarcas" role="tablist">
                                    <li role="presentation" class="active"><a href="#marca1" id="marca1-tab" role="tab" data-toggle="tab" aria-controls="marca1" aria-expanded="true"><label>Marca Original</label></a></li>
                                    <li class=""><a href="#" class="add-marca"><label class="text-danger">Crear Nueva Marca</label></a>
                                    </li>
                                </ul>

                                <div class="tab-content" id="Marcas">
                                    <div class="tab-pane active" role="tabpanel" id="marca1" aria-labelledby="marca1-tab">
                                        <br/>
                                        <div class="panel-group" id="accordion2" role="tablist" aria-multiselectable="true">
                                          <div class="panel panel-default">
                                            <div class="panel-heading" role="tab" id="headingOne">
                                              <h4 class="panel-title">
                                                <a role="button" data-toggle="collapse" data-parent="#accordion2" href="#BasicosCaracterizacion" aria-expanded="true" aria-controls="BasicosCaracterizacion">
                                                  <label>Datos básicos Marca Original</label>
                                                </a>
                                              </h4>
                                            </div>
                                            <div id="BasicosCaracterizacion" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                                <div class="panel-body">
                                                    <?php
													$array_porcentaje_material_fabricacion = [];
													foreach($model->parteMarcas AS $datapartemarca){
														foreach($datapartemarca->parteMarcaMaterialFabricacions AS $datamaterialfabricacion){
															if($datamaterialfabricacion->activate == 1){
																$array_porcentaje_material_fabricacion[$datamaterialfabricacion->id_parte_marca][$datamaterialfabricacion->id_material_fabricacion] = $datamaterialfabricacion->valor_porcentaje;
															}
														}
													}

                                                    $data = [];
                                                    $data[0]['id_parte_marca'] = '';
                                                    $data[0]['id_marca'] = '';
                                                    $data[0]['referencia_alterna'] = '';
                                                    $data[0]['descripcion_extension'] = '';
                                                    $data[0]['id_tipo_embalaje'] = '';
                                                    $data[0]['id_disposicion_final'] = '';
                                                    $data[0]['contaminante'] = '';
                                                    $data[0]['id_requisito_almacenamiento'] ='';
                                                    $data[0]['id_material_fabricacion'] = '';
                                                    $data[0]['lugar_fabricacion'] = '';
                                                    $data[0]['unidad_medida_fabr'] = '';
                                                    $data[0]['valor_nuevo'] = '';
                                                    $data[0]['valor_limite'] = '';
                                                    $data[0]['unidad_medida_garantia'] = '';
                                                    $data[0]['valor_garantia'] = '';
                                                    $data[0]['original'] = '';
                                                    $data[0]['inventario'] = '';
                                                    $data[0]['id_calidad_repuesto'] = '';
                                                    $data[0]['id_tipo_fabricacion'] = '';
                                                    $data[0]['id_intervalo_volumen'] = '';
                                                    $data[0]['id_intervalo_peso'] = '';
                                                    $data[0]['id_clase_activo'] = '';
                                                    $data[0]['id_modelo'] = '';
                                                    $data[0]['caducidad'] = '';
													$data[0]['codigo_barras'] = '';
                                                    $data[0]['consecucion']['localidad_id'] = '';
                                                    $data[0]['consecucion']['id_proveedor'] = '';
                                                    $data[0]['consecucion']['lugar_consecucion'] = '';
                                                    $data[0]['consecucion']['tiempo_respuesta'] = '';
                                                    $data[0]['existencia'] = '';
                                                    $veces = 0;
                                                    $id_marca_original = '';
                                                    if(isset($MarcaPartes)){
                                                        foreach ($MarcaPartes as $key => $value) {
                                                            foreach ($value as $key1 => $value2) {
                                                                if($veces  == 0){
																	// $inventario = (is_array($array_cantidad_inventario))?$array_cantidad_inventario[$key1]:$array_cantidad_inventario;																	
																	$data[$veces]['id_parte_marca'] = $key1;
                                                                    $data[$veces]['id_marca'] = $key;
                                                                    $data[$veces]['referencia_alterna'] = $value2['parte_marca']['referencia_alterna'];
                                                                    $data[$veces]['descripcion_extension'] = $value2['parte_marca']['descripcion_extension'];
                                                                    $data[$veces]['id_tipo_embalaje'] = $value2['parte_marca']['id_tipo_embalaje'];
                                                                    $data[$veces]['id_disposicion_final'] = $value2['parte_marca']['id_disposicion_final'];
                                                                    $data[$veces]['contaminante'] = $value2['parte_marca']['contaminante'];
                                                                    $data[$veces]['id_requisito_almacenamiento'] = isset($value2['id_requisito_almacenamiento'])?$value2['id_requisito_almacenamiento']:null;
                                                                    $data[$veces]['id_material_fabricacion'] = isset($value2['id_material_fabricacion'])?$value2['id_material_fabricacion']:null;
                                                                    $data[$veces]['lugar_fabricacion'] = isset($value2['lugar_fabricacion'])?$value2['lugar_fabricacion']:null;
                                                                    $data[$veces]['unidad_medida_fabr'] = $value2['parte_marca']['unidad_medida_fabr'];
                                                                    $data[$veces]['valor_nuevo'] = $value2['parte_marca']['valor_nuevo'];
                                                                    $data[$veces]['valor_limite'] = $value2['parte_marca']['valor_limite'];
                                                                    $data[$veces]['unidad_medida_garantia'] = $value2['parte_marca']['unidad_medida_garantia'];
                                                                    $data[$veces]['valor_garantia'] =  $value2['parte_marca']['valor_garantia'];
                                                                    $data[$veces]['id_calidad_repuesto'] = $value2['parte_marca']['id_calidad_repuesto'];
                                                                    $data[$veces]['original'] = $value2['parte_marca']['original'];
                                                                    $data[$veces]['inventario'] = (is_array($array_cantidad_inventario))?$array_cantidad_inventario[$key1]:$array_cantidad_inventario;
                                                                    $data[$veces]['id_tipo_fabricacion'] = $value2['parte_marca']['id_tipo_fabricacion'];
                                                                    $data[$veces]['id_intervalo_volumen'] = $value2['parte_marca']['id_intervalo_volumen'];
                                                                    $data[$veces]['id_intervalo_peso'] = $value2['parte_marca']['id_intervalo_peso'];
                                                                    $data[$veces]['id_clase_activo'] = $value2['parte_marca']['id_clase_activo'];
                                                                    $data[$veces]['id_modelo'] = $value2['parte_marca']['id_modelo'];
                                                                    $data[$veces]['caducidad'] = $value2['parte_marca']['caducidad'];
                                                                    $data[$veces]['consecucion'] = isset($value2['consecucion'])?$value2['consecucion']:null;
																	$data[$veces]['medidas_recomendadas'] = $value2['medidas_recomendadas'];
																	$data[$veces]['codigo_barras'] =  $value2['parte_marca']['codigo_barra_id'];
																}
                                                                $veces++;

                                                                if($value2['parte_marca']['original'] == 1)
                                                                    $id_marca_original = $key1;
                                                            }
                                                        }
                                                    }
													// echo "<pre>data = ";print_r($data);
                                                    ?>

                                                    <div class = "col-md-12">
                                                        <?= Html::hiddenInput('marca_1_id_parte_marca', $data[0]['id_parte_marca'], ['id'=> 'marca_1_id_parte_marca', 'readOnly' => true, ]) ?>
                                                    </div>

													<div class="col-md-12 col-xs-12">
														<!-- id item y id tem extension-->
														<div class = "col-md-8 col-xs-12"></div>
														<div class = "col-md-2 col-xs-12 text-center">
															<?= Html::label('Código Barras', 'codigo_barras') ?>
														</div>
														<div class = "col-md-2 col-xs-12 text-center">
															<center>
																<?php
																	if($data[0]['codigo_barras']){
																		$codigo_barras = $data[0]['codigo_barras'];
																		$texto = urlencode($data[0]['codigo_barras']);
																		$url = "https://bwipjs-api.metafloor.com/?bcid=code128&text=$texto&scale=1&height=10&includetext";

																		echo '<img src="' . $url . '" />';
																	}else{
																		echo Html::label('-', null,['class' => 'form-control']);
																		$codigo_barras = $model->id_parte.$data[0]['id_parte_marca'];;
																	}

																	echo Html::textInput('marca_1_codigo_barras', $codigo_barras, [
																		'id'=> 'marca_1_codigo_barras', 
																		'class' => 'form-control text-center', 
																		'placeholder' => 'Digite Código Barras ...',
																		'titulo' => 'Código Barras De La Parte Marca Original',
																		'tab' => 'Caracterización',
																		'style' => 'width: 125px !important; height: 25px !important; font-size: 9px !important;;',
																		'onclick' => 'this.select();',
																	]);	
																?>
															</center>
														</div>
													</div>

                                                    <div class = "col-md-4 col-xs-12">
                                                        <h3 style="position: absolute;left: -10px;top: 7px;">1.</h3> 
                                                        <?= Html::label('Nombre Marca', 'marca') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_marca',
                                                                'name' => 'marca_1_marca',
                                                                'data' => $array_marcas,
                                                                'value' => $data[0]['id_marca'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'placeholder' => 'Seleccione marca ...',
                                                                    'class' => 'requeridoMarca1',
                                                                    'data-id' => 'Cargo',
																	'titulo' => 'Nombre Marca Original',
																	'tab' => 'Caracterización',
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

													<div class = "col-md-4 col-xs-12">
                                                        <?= Html::label('Extensión de la parte', 'referencia_alterna') ?>
                                                        <!--<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>-->
                                                        <?= Html::textInput('marca_1_referencia_alterna', $data[0]['referencia_alterna'], [
															'id'=> 'marca_1_referencia_alterna', 
															// 'class' => 'form-control requeridoMarca1', 
															'class' => 'form-control', 
															'placeholder' => 'Digite referencia ...',
															'titulo' => 'Extensión De La Parte Marca Original',
															'tab' => 'Caracterización',
														]) ?>
                                                    </div>

                                                    <div class = "col-md-4 col-xs-12">
                                                        <?= Html::label('Descripción Extensión', 'descripcion_extension') ?>
                                                        <!--<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>-->
                                                        <?= Html::textInput('marca_1_descripcion_extension', $data[0]['descripcion_extension'], [
															'id'=> 'marca_1_descripcion_extension', 
															'class' => 'form-control', 
															'placeholder' => 'Digite descripción ...',
														]) ?>
                                                    </div>												

													<div class="col-md-12 col-xs-12 clearfix"><br></div>

                                                    <div class = "col-md-5 col-xs-12">
                                                        <?= Html::label('Tipo Embalaje', 'tipo_embalaje') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_tipo_embalaje',
                                                                'name' => 'marca_1_tipo_embalaje',
                                                                'data' => $array_tipo_embalaje,
                                                                'value' => $data[0]['id_tipo_embalaje'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'placeholder' => 'Seleccione Tipo Embalaje ...',
                                                                    'class' => 'requeridoMarca1',
                                                                    'data-id' => 'marca_1_tipo_embalaje',
																	'titulo' => 'Tipo Embalaje Marca Original',
																	'tab' => 'Caracterización',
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

                                                    <div class = "col-md-4 col-xs-12">
                                                        <?= Html::label('Disposición Final', 'dispo_final') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_dispo_final',
                                                                'name' => 'marca_1_dispo_final',
                                                                'data' => $array_disposicion_final,
                                                                'value' => $data[0]['id_disposicion_final'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'placeholder' => 'Seleccione Disposición Final ...',
                                                                    'class' => 'requeridoMarca1',
                                                                    'data-id' => 'marca_1_dispo_final',
																	'titulo' => 'Disposición Final Marca Original',
																	'tab' => 'Caracterización',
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

                                                    <div class = "col-md-3 col-xs-12">
                                                        <?= Html::label('Es contaminante') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <?=Select2::widget([
                                                            'id' => 'marca_1_contaminante',
                                                            'name' => 'marca_1_contaminante',
                                                            'data' => ['0'=> 'NO','1'=> 'SI'],
                                                            'value' => $data[0]['contaminante'],
                                                            'language' => 'es',
                                                            'options' => [
                                                                'placeholder' => 'Seleccione  ...',
                                                                'class' => 'requeridoMarca1',
                                                                'data-id' => 'marca_1_contaminante',
																'titulo' => 'Es Contaminante Marca Original',
																'tab' => 'Caracterización',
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

													<div class="col-md-12 col-xs-12 clearfix"><br></div>

                                                    <div class = "col-md-6 col-xs-12">
                                                        <?= Html::label('Requisito Almacenamiento', 'requ_alma') ?>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_requ_alma',
                                                                'name' => 'marca_1_requ_alma',
                                                                'data' => $array_requisito_almac,
                                                                'value' => $data[0]['id_requisito_almacenamiento'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'multiple' => true,
                                                                    'placeholder' => 'Seleccione Requisito Almacenamiento ...',
                                                                    'class' => 'requerido claseNReqAlma',
                                                                    'data-id' => 'marca_1_requ_alma',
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

                                                    <div class = "col-md-6 col-xs-12">
                                                        <?= Html::label('Lugar Fabricación', 'luga_fabr') ?>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_luga_fabr',
                                                                'name' => 'marca_1_luga_fabr',
                                                                'data' => $lista_localidades,
                                                                'value' => $data[0]['lugar_fabricacion'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'multiple' => true, 
                                                                    'placeholder' => 'Seleccione Lugares Fabricación ...',
                                                                    'class' => 'requerido claseNLugaFabr',
                                                                    'data-id' => 'marca_1_luga_fabr',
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

													<div class="col-md-12 col-xs-12 clearfix"><br></div>

                                                    <div class = "col-md-6 col-xs-12">
                                                        <?= Html::label('Material Fabricación', 'mate_fabr') ?>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_mate_fabr',
                                                                'name' => 'marca_1_mate_fabr',
                                                                'data' => $array_material_fabric,
                                                                'value' => $data[0]['id_material_fabricacion'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'multiple' => true,
                                                                    'placeholder' => 'Seleccione Materiales Fabricación ...',
                                                                    'class' => 'requerido claseNMateFabr',
                                                                    'data-id' => 'marca_1_mate_fabr',
                                                                ],
                                                                'pluginOptions' => ['allowClear' => true],
                                                                'pluginEvents' => [
                                                                   "select2:select" => "function(e) {
                                                                        cantidadesmaterial('agrega', e, 'marca_1_mate_fabr_valor', 'marca_1');
                                                                    }",
                                                                   "select2:unselect" => "function(e) {
                                                                        cantidadesmaterial('quita', e, 'marca_1_mate_fabr_valor', 'marca_1');
                                                                    }" 
                                                                ]
                                                            ]);
                                                        ?>
                                                    </div>
													
                                                    <div class = "col-md-6 col-xs-12">
                                                        <div id="marca_1_cantidades_material">
                                                            <?php
                                                            if($data[0]['id_material_fabricacion']){
                                                                foreach ($data[0]['id_material_fabricacion'] as $key => $value) {
                                                                    if($key){
                                                                        ?>
                                                                            <div id='<?=$key?>' class="col-md-2"><label><?=$array_material_fabric[$key]?>(%)</label>
                                                                            <input type="text" maxlength="3" name="marca_1_mate_fabr_valor-<?=$key?>" class="form-control ClassPorcentaje" style="width:50px" value='<?=$array_porcentaje_material_fabricacion[$data[0]['id_parte_marca']][$key]?>'></div>
                                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class="col-md-12"><h5><b>Consecución de la parte:</b></h5></div>
                                                    <div class="col-md-12 clearfix classConsecucionParte">
                                                       <div class="panel panel-default col-md-12"><br>
															<div class="alert alert-warning" role="alert">
																<label>Si se desea ingresar de Consecución de la parte, los campos que tienen asterisco son obligatorios</label>
															</div>
                                                            <div class = "col-md-6">
                                                                <?= Html::label('Localidad Proveedor', 'id_localidad') ?>
																<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                                <?=Select2::widget([
                                                                        'id' => 'marca_1_id_localidad',
                                                                        'name' => 'marca_1_id_localidad',
                                                                        'data' => $lista_localidades,
                                                                        'value' => $data[0]['consecucion']['localidad_id'],
                                                                        'language' => 'es',
                                                                        'options' => [
                                                                            'multiple' => true, 
                                                                            'placeholder' => 'Seleccione Lugares Fabricación ...',
                                                                            'class' => 'requerido claseNLugaFabr',
                                                                            'data-id' => 'marca_1_id_localidad',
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

                                                            <div class = "col-md-6">
                                                                <?php
                                                                    echo Html::label('Proveedor', 'marca_1_id_proveedor');
																	?><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span><?
                                                                    echo Select2::widget([
                                                                        'id' => 'marca_1_id_proveedor',
                                                                        'name' => 'marca_1_id_proveedor',
                                                                        'data' => $lista_proveedores,
                                                                        'value' => $data[0]['consecucion']['id_proveedor'],
                                                                        'options' => [
                                                                            'multiple' => true, 
                                                                            'placeholder' => 'Seleccione proveedor ...',
                                                                            'class' => 'form-control requerido claseProveedor'
                                                                        ],
                                                                        'pluginOptions' => [
                                                                            'allowClear' => true
                                                                        ],
                                                                    ]);
                                                                ?>
                                                            </div>

                                                            <div class="col-md-12 clearfix"><br></div>

                                                            <div class = "col-md-6">
                                                                <?= Html::label('Lugar consecución', 'marca_1_lugar_consecucion') ?>
                                                                <?= Html::textInput('marca_1_lugar_consecucion', $data[0]['consecucion']['lugar_consecucion'], ['id'=> 'marca_1_lugar_consecucion', 'class' => 'form-control', 'placeholder' => 'Digite lugar consecución ...']) ?>
                                                            </div>

                                                            <div class = "col-md-3">
                                                                <?= Html::label('Tiempo respuesta (días)', 'marca_1_tiempo_respuesta') ?>
                                                                <?= Html::textInput('marca_1_tiempo_respuesta', $data[0]['consecucion']['tiempo_respuesta'], ['id'=> 'marca_1_tiempo_respuesta', 'class' => 'form-control', 'placeholder' => 'Digite ...']) ?>
                                                            </div>

                                                            <div class="col-md-12 clearfix"><br></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class="col-md-12"><h5><b>Condiciones de uso fabricante</b></h5></div>
                                                    <div class="col-md-12 clearfix">
                                                        <div class="panel panel-default col-md-12"><br>
                                                            <div class = "col-md-8">
                                                                <?= Html::label('Unidad de medida', 'marca_1_unid_medi') ?>
                                                                <?=Select2::widget([
                                                                        'id' => 'marca_1_unid_medi',
                                                                        'name' => 'marca_1_unid_medi',
                                                                        'data' => $SistemasMedida,
                                                                        'value' => $data[0]['unidad_medida_fabr'],
                                                                        'language' => 'es',
                                                                        'options' => [
                                                                            'placeholder' => 'Seleccione unidad medida ...',
                                                                            'class' => 'requerido claseUMedida',
                                                                            'data-id' => 'marca_1_unid_medi',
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

                                                            <div class = "col-md-2">
                                                                <?= Html::label('Vlr nuevo de uso', 'marca_1_valor_nuevo') ?>
                                                                <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor de la pieza estimado para su uso por primera vez"></span>
                                                                <?= Html::textInput('marca_1_valor_nuevo', $data[0]['valor_nuevo'], ['id'=> 'marca_1_valor_nuevo', 'class' => 'form-control claseValor', 'placeholder' => 'Digite valor ...']) ?>
                                                            </div>

                                                            <div class = "col-md-2">
                                                                <?= Html::label('Vlr límite de uso', 'marca_1_valor_limite') ?>
                                                                <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor de la pieza estimado para su uso por última vez"></span>
                                                                <?= Html::textInput('marca_1_valor_limite', $data[0]['valor_limite'], ['id'=> 'marca_1_valor_limite', 'class' => 'form-control claseValor', 'placeholder' => 'Digite valor ...']) ?>
                                                            </div>

															<div class="col-md-12 clearfix"><hr></div>

															<div class="col-md-12 col-xs-12">
																<?=Html::label('Presiones recomendadas <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Información usada para control activos (llantas)"></span>');?>
															</div>
															<div class="col-md-12 clearfix">
																<div class="panel panel-default col-md-12" style = "border-color: #BBB; border-style: dotted;">
																	<div class="col-md-12 clearfix"><br/></div>
																	<?php
																		$array_presiones_recomendadas = [];
																		if($data[0]['medidas_recomendadas']){
																			foreach($data[0]['medidas_recomendadas'] AS $key_prerec => $data_prerec){
																				$array_presiones_recomendadas[$key_prerec] = $data_prerec['id_sistema_medida'];
																			}
																		}

																		if($array_tipo_eje){
																			foreach($array_tipo_eje AS $id_tipo_eje => $data_tipo_eje){																		
																				?>
																					<div class = "col-md-2">
																						<?= Html::label('EJE '.$data_tipo_eje, 'marca_1_tipo_eje'.$id_tipo_eje, ['id'=> 'marca_1_tipo_eje'.$id_tipo_eje, 'class' => 'form-control']) ?>
																					</div>
																				
																					<div class = "col-md-8">
																						<?=Select2::widget([
																								'id' => 'marca_1_cond_uso_llanta'.$id_tipo_eje,
																								'name' => 'marca_1_cond_uso_llanta'.$id_tipo_eje,
																								'data' => $SistemasMedida,
																								'value' => $array_presiones_recomendadas[$id_tipo_eje],
																								'language' => 'es',
																								'options' => [
																									'placeholder' => 'Seleccione unidad medida ...',
																									'class' => 'requerido claseUMedida',
																									'data-id' => 'marca_1_cond_uso_llanta'.$id_tipo_eje,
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
																					
																					<div class = "col-md-2">
																						<?= Html::textInput('marca_1_presion_uso_llanta'.$id_tipo_eje, $data[0]['medidas_recomendadas'][$id_tipo_eje]['valor'], ['id'=> 'marca_1_presion_uso_llanta'.$id_tipo_eje, 'class' => 'form-control claseValor', 'placeholder' => 'Digite valor ...']) ?>
																					</div>

																					<div class="col-md-12 clearfix"><br></div>
																				<?php
																			}
																		}
																	?>
																</div>
															</div>
                                                            <div class="col-md-12 clearfix"><br></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class="col-md-12"><h5><b>Garantía</b></h5></div>
                                                    <div class="col-md-12 clearfix">
                                                        <div class="panel panel-default col-md-12"><br>
                                                            <div class = "col-md-8">
                                                                <?= Html::label('Unidad de medida', 'unidad_medi_gar') ?>
                                                                <?=Select2::widget([
                                                                        'id' => 'marca_1_unid_medi_gar',
                                                                        'name' => 'marca_1_unid_medi_gar',
                                                                        'data' => $SistemasMedida,
                                                                        'value' => $data[0]['unidad_medida_garantia'],
                                                                        'language' => 'es',
                                                                        'options' => [
                                                                            'placeholder' => 'Seleccione unidad medida ...',
                                                                            'class' => 'requerido claseUMedida',
                                                                            'data-id' => 'marca_1_unidad_medi_gar',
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

                                                            <div class = "col-md-4">
                                                                <?= Html::label('Valor de garantía', 'valor_garantia') ?>
                                                                <?= Html::textInput('marca_1_valor_garantia', $data[0]['valor_garantia'], ['id'=> 'valor_garantia', 'class' => 'form-control', 'placeholder' => 'Digite valor ...']) ?>
                                                            </div>
                                                            <div class="col-md-12 clearfix"><br></div>
                                                        </div>
                                                        
                                                    </div>

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class = "col-md-5">
                                                        <?= Html::label('Calidad de repuesto', 'cal_rep') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_calidad_repuesto',
                                                                'name' => 'marca_1_calidad_repuesto',
                                                                'data' => $array_calidad_repuesto,
                                                                'value' => $data[0]['id_calidad_repuesto'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'placeholder' => 'Seleccione ...',
                                                                    'class' => 'requeridoMarca1',
                                                                    'data-id' => 'marca_1_calidad_repuesto',
																	'titulo' => 'Calidad De Repuesto Marca Original',
																	'tab' => 'Caracterización',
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
                                                    <div class = "col-md-5">
                                                        <?= Html::label('Tipo de fabricación', 'tip_fab') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_tipo_fabricacion',
                                                                'name' => 'marca_1_tipo_fabricacion',
                                                                'data' => $array_tipo_fabricacion,
                                                                'value' => $data[0]['id_tipo_fabricacion'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'placeholder' => 'Seleccione ...',
                                                                    'class' => 'requeridoMarca1',
                                                                    'data-id' => 'marca_1_tipo_fabricacion',
																	'titulo' => 'Tipo De Fabricación Marca Original',
																	'tab' => 'Caracterización',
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
                                                    <div class = "col-md-2">
                                                        <?= Html::label('¿Tiene caducidad?') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <?=Select2::widget([
                                                            'id' => 'marca_1_caducidad',
                                                            'name' => 'marca_1_caducidad',
                                                            'data' => ['0'=> 'NO','1'=> 'SI'],
                                                            'value' => $data[0]['caducidad'],
                                                            'language' => 'es',
                                                            'options' => [
                                                                'placeholder' => 'Seleccione  ...',
                                                                'class' => 'requeridoMarca1',
                                                                'data-id' => 'marca_1_caducidad',
																'titulo' => '¿Tiene caducidad Marca Original?',
																'tab' => 'Caracterización',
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

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class = "col-md-3">
                                                        <?php
                                                            echo Html::label('Intervalo de volumen', 'int_vol');
                                                            ?><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span><?php
                                                            echo Select2::widget([
                                                                'id' => 'marca_1_intervalo_volumen',
                                                                'name' => 'marca_1_intervalo_volumen',
                                                                'data' => $array_intervalo_volumen,
                                                                'value' => $data[0]['id_intervalo_volumen'],
                                                                'options' => [
                                                                    'multiple' => false, 
                                                                    'placeholder' => 'Seleccione ...',
                                                                    'class' => 'form-control requeridoMarca1',
																	'titulo' => 'Intervalo De Volumen Marca Original',
																	'tab' => 'Caracterización',
                                                                ],
                                                                'pluginOptions' => [
                                                                    'allowClear' => true
                                                                ],
                                                            ]);
                                                        ?>
                                                    </div>
                                                    <div class = "col-md-3">
                                                        <?php
                                                            echo Html::label('Intervalo de peso', 'int_pes');
                                                            ?><span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span><?php
                                                            echo Select2::widget([
                                                                'id' => 'marca_1_intervalo_peso',
                                                                'name' => 'marca_1_intervalo_peso',
                                                                'data' => $array_intervalo_peso,
                                                                'value' => $data[0]['id_intervalo_peso'],
                                                                'options' => [
                                                                    'multiple' => false, 
                                                                    'placeholder' => 'Seleccione ...',
                                                                    'class' => 'form-control requeridoMarca1',
																	'titulo' => 'Intervalo De Peso Marca Original',
																	'tab' => 'Caracterización',
                                                                ],
                                                                'pluginOptions' => [
                                                                    'allowClear' => true
                                                                ],
                                                            ]);
                                                        ?>
                                                    </div>

                                                    <div class = "col-md-3">
                                                        <?php
                                                            echo Html::label('Clase parte', 'cla_par');
                                                            echo Select2::widget([
                                                                'id' => 'marca_1_clase_activo',
                                                                'name' => 'marca_1_clase_activo',
                                                                'data' => $array_clase_activo,
                                                                'value' => $data[0]['id_clase_activo'],
                                                                'options' => [
                                                                    'multiple' => false, 
                                                                    'placeholder' => 'Seleccione ...',
                                                                    'class' => 'form-control'
                                                                ],
                                                                'pluginOptions' => [
                                                                    'allowClear' => true
                                                                ],
                                                            ]);
                                                        ?>
                                                    </div>

                                                    <div class = "col-md-3">
                                                        <?php
                                                            echo Html::label('modelo', 'modelo');
                                                            echo Select2::widget([
                                                                'id' => 'marca_1_modelo',
                                                                'name' => 'marca_1_modelo',
                                                                'data' => $array_modelo,
                                                                'value' => $data[0]['id_modelo'],
                                                                'options' => [
                                                                    'multiple' => false, 
                                                                    'placeholder' => 'Seleccione ...',
                                                                    'class' => 'form-control'
                                                                ],
                                                                'pluginOptions' => [
                                                                    'allowClear' => true
                                                                ],
                                                            ]);
                                                        ?>
                                                    </div>

													<div class="col-md-12 clearfix"><br></div>
													<div class = "col-md-3">
														<?php
															echo Html::label('cantidad inventario', '').'<br/>';
															echo Html::label($data[0]['inventario'], 'marca_1_inventario', ['class' => 'form-control']);
														?>
													</div>

													<div class="col-md-12 clearfix"><hr>
														<h5>
															<b>Más Atributos</b>
															<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span>
														</h5>
													</div>
                                                    <div id="DivAtributosCar" class="panel panel-default col-md-12"><br>
                                                        <?php
                                                            // echo '->'.$id_marca_original;
                                                            // echo "<pre>";print_r($array_atributos_caracterizacion);die;
                                                            $array_data = [];$i=0;$original = 'N';
                                                            foreach ($array_atributos_caracterizacion as $key0 => $data_marca) {
                                                                foreach ($data_marca as $key => $value) {
                                                                    if($key0 == $id_marca_original || !$model->id_parte){
                                                                        $valor = isset($value['valor'])?$value['valor']:'';
                                                                        ?>
                                                                            <div class="col-md-4">
                                                                                <?=Html::label($value['nombre']);?>
                                                                                <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<?=$value['texto_ayuda']?>"></span>
                                                                                <?php
                                                                                    if($value['tipo'] == 'field'){
                                                                                        echo Html::textInput('parte_attr'.$key, $valor, ['id'=> 'parte_attr'.$key, 'class' => 'form-control', 'placeholder' => 'Digite ...']);
                                                                                    }
                                                                                    if($value['tipo'] == 'select'){
                                                                                        $array_opciones = [];
                                                                                        if(isset($value['opciones'])){
                                                                                            foreach ($value['opciones'] as $key1 => $data_opcion) {
                                                                                               $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
                                                                                            }
                                                                                        }                                                                               
                                                                                        echo Select2::widget([
                                                                                            'id' => 'parte_attr'.$key,
                                                                                            'name' => 'parte_attr'.$key,
                                                                                            'data' => $array_opciones,
                                                                                            'value' => $value['valor'],
                                                                                            'options' => [
                                                                                                'multiple' => false, 
                                                                                                'placeholder' => 'Seleccione ...',
                                                                                                'class' => 'form-control requerido claseNCiudad'
                                                                                            ],
                                                                                            'pluginOptions' => [
                                                                                                'allowClear' => true
                                                                                            ],
                                                                                        ]);
                                                                                    }
                                                                                ?>
                                                                            </div>
                                                                        <?php
                                                                        $i++;
                                                                        if($i == 3){
                                                                            ?><div class="col-md-12 clearfix"><br/></div><?php
                                                                            $i=0;
                                                                        }
                                                                    }

                                                                }
                                                            }
                                                        ?>
                                                        <div class="col-md-12 clearfix"><br/></div>
                                                    </div>
                                                </div>
                                            </div>
                                          </div>
                                          <div class="panel panel-default">
                                            <div class="panel-heading" role="tab" id="headingTwo">
                                              <h4 class="panel-title">
                                                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion2" href="#documentacionCaracterizacion" aria-expanded="false" aria-controls="documentacionCaracterizacion">
													<label>Documentación</label>
                                                </a>
                                              </h4>
                                            </div>
                                            <div id="documentacionCaracterizacion" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                                <div class="panel-body">
                                                    <input type="hidden" id="archivo_apariencia_1" name ="archivo_apariencia_1">
                                                    <?php
                                                        // echo "<pre>";print_r($array_documento);die;
                                                        $array_archivos = [];$array_imagenes=[];$descripcion = '';
                                                        if(isset($array_documento)){
                                                            foreach ($array_documento as $key => $value) {
                                                               if($key == 51){
                                                                    // echo "<pre>";print_r($value); 
                                                                    foreach ($value as $key1 => $value1) {
                                                                        // echo "<pre>";print_r($value1);
																		if(!(strpos($value1['nombre'], '_1.') === false)){
																			if($key1 == 0){
																				$type = 'image';
																				if(pathinfo($value1['nombre'], PATHINFO_EXTENSION)=='pdf')
																					$type = 'pdf';

																				$array_archivos[] = array(
																					'caption' => trim($value1['nombre']),
																					// 'width' => '120px',
																					'showDelete' => true,
																					'showRemove' => false,
																					'type' => $type,
																				);
																				$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/partes/'.$value1['nombre'];
																				$descripcion = $value1['descripcion'];
																				?><script type="text/javascript">$('#archivo_apariencia_1').val('1');</script><?php
																			}
																		}
                                                                    }
                                                               }
                                                            }
                                                        }
                                                    ?>
                                                    <div class="col-md-7">
                                                        <?= Html::label('DESCRIPCIÓN APARIENCIA FÍSICA', 'apariencia') ?>
                                                        <textarea id="marca_1_text_apariencia" name="marca_1_text_apariencia" class = "form-control" placeholder="Digite descripción.." style="resize:none" rows="14"><?=$descripcion?></textarea>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <?= Html::label('ARCHIVOS APARIENCIA FÍSICA', 'marca_1_file_apariencia') ?>
                                                        <?php
                                                            echo FileInput::widget([
                                                                'name' => 'marca_1_file_apariencia',
                                                                'options'=>[
                                                                    'enctype' => 'multipart/form-data',
                                                                    'multiple' => true,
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
                                                                    'browseClass' => 'btn btn-primary btn-block',
                                                                    'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
                                                                    'browseLabel' =>  'Seleccione archivo',
                                                                    'initialPreviewAsData'=> true,
                                                                    'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
                                                                ],
                                                                'pluginEvents'=>[
                                                                   "fileloaded" => "function(event, file, previewId, index, reader) {
                                                                        // console.log(file);
                                                                        $('#enviar').removeAttr('disabled');
                                                                        $('#archivo_apariencia_1').val('1');

                                                                    }",
                                                                   'fileerror'=>'function(event, data, msg) {
                                                                        $("#enviar").attr("disabled","disabled");
                                                                    }',
                                                                   'fileclear'=>'function(event) {
                                                                        $("#archivo_apariencia_1").val("0");
                                                                    }',
                                                                ],
                                                            ]);
                                                        ?>
														<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><hr/></div>
             
                                                    <div class="col-md-7">
                                                        <input type="hidden" id="archivo_plano_1" name ="archivo_plano_1">
                                                        <?php
                                                            // echo "<pre>";print_r($array_documento);die;
                                                        $array_archivos = [];$array_imagenes=[];$descripcion = '';
                                                        if(isset($array_documento)){
                                                            foreach ($array_documento as $key => $value) {
                                                               if($key == 53){
                                                                    // echo "<pre>";print_r($value);
                                                                    foreach ($value as $key1 => $value1) {
                                                                        // echo "<pre>";print_r($value1); 
																		if(!(strpos($value1['nombre'], '_1.') === false)){
																			if($key1 == 0){
																				$type = 'image';
																				if(pathinfo($value1['nombre'], PATHINFO_EXTENSION)=='pdf')
																					$type = 'pdf';

																				$array_archivos[] = array(
																					'caption' => trim($value1['nombre']),
																					// 'width' => '120px',
																					'showDelete' => true,
																					'showRemove' => false,
																					'type' => $type,
																				);
																				$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/partes/'.$value1['nombre'];
																				$descripcion = $value1['descripcion'];
																				?><script type="text/javascript">$('#archivo_plano_1').val('1');</script><?php
																			}
																		}
                                                                    }
                                                               }
                                                            }
                                                        }
                                                        ?>
                                                        <?= Html::label('DESCRIPCIÓN PLANO PARTE', 'plano') ?>
                                                        <textarea id="marca_1_text_plano" name="marca_1_text_plano" class = "form-control" placeholder="Digite descripción.." style="resize:none" rows="14"><?=$descripcion?></textarea>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <?= Html::label('ARCHIVOS PLANO PARTE', 'plano') ?>
                                                        <?php
                                                            echo FileInput::widget([
                                                                'name' => 'marca_1_file_plano',
                                                                'options'=>[
                                                                    'enctype' => 'multipart/form-data',
                                                                    'multiple' => true,
                                                                ],
                                                                'language' => 'es',
                                                                'pluginOptions' => [
                                                                    'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                                                    'previewClass' => "bg-warning",
                                                                    'initialPreview' => $array_imagenes,
                                                                    'initialPreviewConfig' => $array_archivos,
                                                                    'overwriteInitial'=>true,
                                                                    'minFileCount' => 0,
                                                                    'maxFileCount' => 2,
                                                                    'showCaption' => false,
                                                                    'showUpload' => false,
                                                                    'showRemove' => false,
                                                                    'showDelete' => false,
                                                                    'browseClass' => 'btn btn-primary btn-block',
                                                                    'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
                                                                    'browseLabel' =>  'Seleccione archivo',
                                                                    'initialPreviewAsData'=> true,
                                                                    'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
                                                                ],
                                                                'pluginEvents'=>[
                                                                   "fileloaded" => "function(event, file, previewId, index, reader) {
                                                                        // console.log(file);
                                                                        $('#enviar').removeAttr('disabled');
                                                                        $('#archivo_plano_1').val('1');

                                                                    }",
                                                                   'fileerror'=>'function(event, data, msg) {
                                                                        $("#enviar").attr("disabled","disabled");
                                                                    }',
                                                                   'fileclear'=>'function(event) {
                                                                        $("#archivo_plano_1").val("0");
                                                                    }',
                                                                ],
                                                            ]);
                                                        ?>
														<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><hr/></div>

                                                    <div class="col-md-7">
                                                    <input type="hidden" id="archivo_especificaciones_1" name ="archivo_especificaciones_1" >
                                                    <?php
                                                        $array_archivos = [];$array_imagenes=[];$descripcion = '';
                                                        if(isset($array_documento)){
                                                            foreach ($array_documento as $key => $value) {
                                                               if($key == 52){
                                                                    // echo "<pre>";print_r($value); 
                                                                    foreach ($value as $key1 => $value1) {
                                                                        // echo "<pre>";print_r($value1);
																		if(!(strpos($value1['nombre'], '_1.') === false)){
																			if($key1 == 0){
																				$type = 'image';
																				if(pathinfo($value1['nombre'], PATHINFO_EXTENSION)=='pdf')
																					$type = 'pdf';

																				$array_archivos[] = array(
																					'caption' => trim($value1['nombre']),
																					// 'width' => '120px',
																					'showDelete' => true,
																					'showRemove' => false,
																					'type' => $type,
																				);
																				$array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/partes/'.$value1['nombre'];
																				$descripcion = $value1['descripcion'];
																				?><script type="text/javascript">$('#archivo_especificaciones_1').val('1');</script><?php
																			}
																		}
                                                                    }
                                                               }
                                                            }
                                                        }
                                                        ?>
                                                        <?= Html::label('DESCRIPCIÓN ESPECIFICACIONES TÉCNICAS', 'especificaciones') ?>
                                                        <textarea id="marca_1_text_especificaciones" name="marca_1_text_especificaciones" class = "form-control" placeholder="Digite descripción.." style="resize:none" rows="14"><?=$descripcion?></textarea>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <?= Html::label('ARCHIVOS ESPECIFICACIONES TÉCNICAS', 'especificaciones') ?>
                                                        <?php
                                                            echo FileInput::widget([
                                                                'name' => 'marca_1_file_especificaciones',
                                                                'options'=>[
                                                                    'enctype' => 'multipart/form-data',
                                                                    'multiple' => true,
                                                                ],
                                                                'language' => 'es',
                                                                'pluginOptions' => [
                                                                    'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                                                    'previewClass' => "bg-warning",
                                                                    'initialPreview' => $array_imagenes,
                                                                    'initialPreviewConfig' => $array_archivos,
                                                                    'overwriteInitial'=>true,
                                                                    'minFileCount' => 0,
                                                                    'maxFileCount' => 2,
                                                                    'showCaption' => false,
                                                                    'showUpload' => false,
                                                                    'showRemove' => false,
                                                                    'showDelete' => false,
                                                                    'browseClass' => 'btn btn-primary btn-block',
                                                                    'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
                                                                    'browseLabel' =>  'Seleccione archivo',
                                                                    'initialPreviewAsData'=> true,
                                                                    'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
                                                                ],
                                                                'pluginEvents'=>[
                                                                   "fileloaded" => "function(event, file, previewId, index, reader) {
                                                                        // console.log(file);
                                                                        $('#enviar').removeAttr('disabled');
                                                                        $('#archivo_especificaciones_1').val('1');

                                                                    }",
                                                                   'fileerror'=>'function(event, data, msg) {
                                                                        $("#enviar").attr("disabled","disabled");
                                                                    }',
                                                                   'fileclear'=>'function(event) {
                                                                        $("#archivo_especificaciones_1").val("0");
                                                                    }',
                                                                ],
                                                            ]);
                                                        ?>
														<label class="nota">Solo se permite archivos tipo IMAGEN, PDF y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
                                                    </div>
                                               </div>
                                            </div>
                                          </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" role="tabpanel" id="clasi" aria-labelledby="clasi-tab">
                                <div class="col-md-12 clearfix"><br></div>
                                
								<div class="col-md-12 col-xs-12">
                                     <div class="col-md-5">
										<?php
											echo $form->field($model, 'id_clasificacion_abc')->widget(Select2::classname(), [
												'data' => $array_clasificacion_abc,
												'language' => 'es',
												'options' => ['placeholder' => 'Seleccione Clasificación...'],
												'pluginOptions' => [
													'allowClear' => true
												],
											]);
										?>
									</div>

                                    <div class="col-md-3">
                                        <?= $form->field($model, 'cantidad_reorden')->textInput(['maxlength' => true]) ?>
                                        <!-- <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span> -->

                                    </div>
								</div>

								<div class="col-md-12 clearfix"><hr>
									<h5>
										<b>Más Atributos</b>
										<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span>
									</h5>
								</div>
								<div>
									<div class="col-md-12 col-xs-12">
										<div id="DivAtributosCar" class="panel panel-default col-md-12"><br>
											<?php
												$array_data = [];$i=0;
												// echo "<pre>";print_r($array_atributos_clasificacion);
												foreach ($array_atributos_clasificacion as $key => $value) {
													$valor = isset($value['valor'])?$value['valor']:'';
													?>
													<div class="col-md-4">
														<?=Html::label($value['nombre']);?>
														<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="<?=$value['texto_ayuda']?>"></span>
														<?php
															if($value['tipo'] == 'field'){
																echo Html::textInput('parte_attr'.$key, $valor, ['id'=> 'parte_attr'.$key, 'class' => 'form-control', 'placeholder' => 'Digite ...']);
															}
															if($value['tipo'] == 'select'){
																$array_opciones = [];
																if(isset($value['opciones'])){
																	foreach ($value['opciones'] as $key1 => $data_opcion) {
																	   $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
																	}
																}

																echo Select2::widget([
																	'id' => 'parte_attr'.$key,
																	'name' => 'parte_attr'.$key,
																	'data' =>  $array_opciones,
																	'value' => $value['valor'],
																	'options' => [
																		'multiple' => false, 
																		'placeholder' => 'Seleccione ...',
																		'class' => 'form-control requerido claseNCiudad'
																	],
																	'pluginOptions' => [
																		'allowClear' => true
																	],
																]);
															}
														?>
													</div>
													<?php
													$i++;
													if($i == 3){
														?><div class="col-md-12 clearfix"><br/></div><?php
														$i=0;
													}
												}
											?>
											<div class="col-md-12 clearfix"><br/></div>
										</div>
									</div>
                                </div>

                                <div class = "col-md-12 clearfix"><br></div>
                            </div>
                        </div>

                        <div class="col-md-12 clearfix"><hr></div>
                        <div class = "col-md-12">
                            <div class="form-group col-md-12 text-right">
                                <?= Html::Button('guardar', ['id' => 'guardar',  'class' => 'btn btn-primary']) ?>
                            </div>
                        </div>
                    <?php ActiveForm::end(); ?>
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
        'header'=>'<h4>MARCAS INACTIVAS</h4>',
        'footer'=>'<button id="guardarEstado" name="guardarEstado" onclick ="guardarEstado()" class="btn btn-primary">Guardar</button>',
        'id'=>'ModalMarcasInactivas',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
		echo "<div id='updateModalContent'></div>";
	Modal::end();
?>
<script type="text/javascript">
    var atrib_creacion = 1;
    var titulo_msj = '<label>CREACIÓN PARTE</label>';
    var array_marcas = <?php echo json_encode($array_marcas, JSON_FORCE_OBJECT)?>;
    var array_porcentaje_material_fabricacion = <?php echo json_encode($array_porcentaje_material_fabricacion, JSON_FORCE_OBJECT)?>;
    var array_tipo_embalaje = <?php echo json_encode($array_tipo_embalaje, JSON_FORCE_OBJECT)?>;

    var array_subgrupoinventario = <?php echo json_encode($array_subgrupoinventario, JSON_FORCE_OBJECT)?>;

    var array_disposicion_final = <?php echo json_encode($array_disposicion_final, JSON_FORCE_OBJECT)?>;
    var array_requisito_almac = <?php echo json_encode($array_requisito_almac, JSON_FORCE_OBJECT)?>;
    var array_material_fabric = <?php echo json_encode($array_material_fabric, JSON_FORCE_OBJECT)?>;
    var array_calidad_repuesto = <?php echo json_encode($array_calidad_repuesto, JSON_FORCE_OBJECT)?>;
    var array_tipo_fabricacion = <?php echo json_encode($array_tipo_fabricacion, JSON_FORCE_OBJECT)?>;
    var array_intervalo_volumen = <?php echo json_encode($array_intervalo_volumen, JSON_FORCE_OBJECT)?>;
    var array_intervalo_peso = <?php echo json_encode($array_intervalo_peso, JSON_FORCE_OBJECT)?>;
    var array_grupoinventario = <?php echo json_encode($array_grupoinventario, JSON_FORCE_OBJECT)?>;
    var array_atributos_creacion = <?php echo json_encode($array_atributos_creacion, JSON_FORCE_OBJECT)?>;
    var array_atributos_caracterizacion = <?php echo json_encode($array_atributos_caracterizacion, JSON_FORCE_OBJECT)?>;
    var array_clase_activo = <?php echo json_encode($array_clase_activo, JSON_FORCE_OBJECT)?>;
    var array_modelo = <?php echo json_encode($array_modelo, JSON_FORCE_OBJECT)?>;
    var SistemasMedida = <?php echo json_encode($SistemasMedida, JSON_FORCE_OBJECT)?>;
    var lista_localidades = <?php echo json_encode($lista_localidades, JSON_FORCE_OBJECT)?>;
    var lista_proveedores = <?php echo json_encode($lista_proveedores, JSON_FORCE_OBJECT)?>;
    var MarcaPartes = <?php echo json_encode((isset($MarcaPartes)?$MarcaPartes:''), JSON_FORCE_OBJECT)?>;
    var array_tipo_inventario_extension = <?php echo json_encode($array_tipo_inventario_extension, JSON_FORCE_OBJECT)?>;
    var array_cantidad_inventario = <?php echo json_encode((isset($array_cantidad_inventario)?$array_cantidad_inventario:''), JSON_FORCE_OBJECT)?>;
    var array_documento = <?php echo json_encode((isset($array_documento)?$array_documento:''), JSON_FORCE_OBJECT)?>;
    var array_atributos_caracterizacion = <?php echo json_encode((isset($array_atributos_caracterizacion)?$array_atributos_caracterizacion:''), JSON_FORCE_OBJECT)?>;
    var tipo_eje = <?php echo json_encode($array_tipo_eje, JSON_FORCE_OBJECT)?>;
    $(function() {
        var data = [];
        $('#parte-id_estructura_arbol').val('<?=$id_nodo_padre?>').trigger('change');

        $(".myMarcas").on("click", "a", function (e) {
			e.preventDefault();
			if (!$(this).hasClass('add-contact')) {
				$(this).tab('show');
			}
		}).on("click", "span", function () {
			var anchor = $(this).siblings('a');
			var id_tab = anchor.attr('href').replace('#marca_', '');
			var obj = this;

			// Se valida que la marca guardada no este incluida en una tarea solicitada
			if($('#marca_'+id_tab+'_id_parte_marca').val()){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Fconsultatareassolicitadas'?>',
					type: 'post',
					async: false, 
					dataType: "json",
					data: {'identificacion': $('#marca_'+id_tab+'_id_parte_marca').val()},
					success: function (resp) {
						console.log(resp);
						if(resp.success == 0){ 
							lanzaRespuesta(titulo_msj, resp);
							return false;
						}else{
							// Se valida que la marca guardada tenga existencia en el inventario
							if(array_cantidad_inventario[$('#marca_'+id_tab+'_id_parte_marca').val()] > 0){
								data = [];
								data['success'] = 0;
								data['msg'] = '<label>No se puede eliminar esta marca por existir existencia en el inventario</label>';
								lanzaRespuesta(titulo_msj, data);return false;
							}else{
								$(anchor.attr('href')).remove();
								$(obj).parent().remove();
								$(".myMarcas li").children('a').first().click();
							}
						}
					}
				});
			}else{
				// Se valida que la marca guardada tenga existencia en el inventario
				if(array_cantidad_inventario[$('#marca_'+id_tab+'_id_parte_marca').val()] > 0){
					data = [];
					data['success'] = 0;
					data['msg'] = '<label>No se puede eliminar esta marca por existir existencia en el inventario</label>';
					lanzaRespuesta(titulo_msj, data);return false;
				}else{
					$(anchor.attr('href')).remove();
					$(obj).parent().remove();
					$(".myMarcas li").children('a').first().click();
				}
			}
		});

		// Poner primera marca
        $('.add-marca').click(function (e) {
            e.preventDefault();
            var id = $(".myMarcas").children().length; //think about it ;)
            var tabId = 'marca_' + id;

            $(this).closest('li').before('<li><a href="#marca_' + id + '"><label>Marca '+id+'&nbsp;&nbsp;</a> <span data-toggle="popover" data-placement="top" data-trigger="hover" data-html="true" data-content="<label>Inactivar esta marca</label>" class = "glyphicon glyphicon-remove" style = "display: block;top:14px"></span></label></li>');
            $('.tab-content').append('<div class="tab-pane" id="' + tabId + '"></div>');
            camposMarca(tabId, id);
            cargarMarcas(tabId);
            $('.myMarcas li:nth-child(' + id + ') a').click();

			$('#myMarcas a:last').tab('show') // Select last tab
			$('#myMarcas a:last').attr('class','active') // Select last tab

            // $.each(array_atributos_caracterizacion, function( index0, data_atrib_marca ) {
            //     $.each(data_atrib_marca, function( index, value ) {
            //         array_campos[value.nombre] = {tipo: value.tipo, nombre: 'parte_attr'+index, cell: 4, class: '', requerido: '0', valores: '', dato: value.valor};
            //     });
            // });
        });

        //Crear demas marcas de la parte
        // console.log(MarcaPartes);
        $.each(MarcaPartes, function( index, value ) {
            $.each(value, function( index1, data ) {
                if(data.parte_marca.original == 0 || index1 != $('#marca_1_id_parte_marca').val()){
                    var id = $(".myMarcas").children().length; //think about it ;)
                    var tabId = 'marca_' + id;
                    $(this).closest('li').before('<li><a href="#marca_' + id + '"><label>Marca '+id+'</a> <span> x </span></label></li>');
                    $('.tab-content').append('<div class="tab-pane" id="' + tabId + '"></div>');
                    $('.myMarcas li:nth-child(' + id + ') a').click();
                    cargarMarcas(tabId, data, id, index1);
                }
            });
        });

// $('#myMarcas a:last').tab('show')
// $('#myMarcas a').click(function (e) {
//   e.preventDefault()
//   $(this).tab('show')
// })
// $('#marca1-tab').click();
// $('#myMarcas li:nth-child(0) a').click();
// $('#myMarcas li:eq(0) a').tab('show') // Select third tab (0-indexed)
// $('.myMarcas a:last').tab('show')

        //Recorre campos buscando validaciones modelo
        $("#guardar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
                // $(".datepicker").datepicker("hide");
            });
            $(this).focus();
        });

        $("#nombre_nodo").keydown(function() {
            if($(this).val()){
                $('#parte-id_estructura_arbol').val('').trigger('change');
            }
        });

        $('#guardar').on('click', function () {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');

            //validar que se no haya errores en datos digitados segun modelo
            var datos_completos = 'S';
            $(".help-block").each(function() {
                if($(this).html()){
                    datos_completos = 'N';
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>La información digitada es incorrecta</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
			var campos_por_diligenciar = '';			
            $(".panel-body input, select").each(function() {
                if(($(this).attr('aria-required') == 'true' && !$(this).val()) || $(this).attr('aria-invalid') == 'true'){
					campos_por_diligenciar+= '<li><label>El campo '+$(this).context.attributes.titulo.value+' en la pestaña '+$(this).context.attributes.tab.value+'</label></li>';
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta campos por llenar que son obligatorios en la pestaña <b><em>CREACIÓN</em></b></label>';
				data['msg']+= '<br/><div class="alert alert-danger" role="alert"><label><label>'+campos_por_diligenciar+'</label></label></div>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }
/*
			if('<?=$integracion?$integracion:'0';?>' == '1'){
				var array_campos_letras_numeros = {
					'parte-nombre_fabricante': 'Nombre segun fabricante',
					'parte-nombre': 'Nombre segun la empresa',
					'parte-referencia_principal': 'Referencia según fabricante(OEM)',
					'parte-referencia_inteligente': 'Referencia inteligente',
				};

				$("#Marcas .tab-pane > div > div > div.in > div > div > input").each(function() {
					if($(this).context.attributes.type.value == 'text'){
						// console.log(this);
						array_campos_letras_numeros[$(this).context.attributes.id.value] = $(this).context.attributes.id.value.replaceAll('_',' ');
					}
				});

				var datos_validos = 'S';var msg_errores = '';
				$.each(array_campos_letras_numeros, function( index, value ) {
					var validacion = validarSinCaracteresEspeciales($("#"+index).val());
					if(validacion){
						datos_validos = 'N';
						msg_errores+= '<li><label><em><u>En '+value+'</u></em> '+validacion+'</label></li>';
					}
				});

				if(datos_validos == 'N'){
					data['success'] = 0;
					data['msg'] = '<label>Información invalida en la pestaña <b><em>CREACIÓN</em></b></label>';
					data['msg']+= '<div class="alert alert-danger" role="alert"><label>'+msg_errores+'</label></div>';
					event.preventDefault();
					$btn.button('reset');
					$('#loading').addClass('hide');
					lanzaRespuesta(titulo_msj, data);return false;
				}
			}
*/
            //validar campos obligatorios de las marcas
            var lista_marcas = [];lista_ref_marcas = [];
            for (var i = 1; i < $(".myMarcas").children().length; i++) {
				if($('#marca_'+i+'_marca').val() === undefined){
					continue;
				}

                lista_marcas[lista_marcas.length] = $('#marca_'+i+'_marca').val();
                lista_ref_marcas[lista_ref_marcas.length] = $('#marca_'+i+'_marca').val()+'-'+$.trim($('#marca_'+i+'_referencia_alterna').val())+'-'+$.trim($('#marca_'+i+'_descripcion_extension').val());
                var datos_completos = 'S';
                $(".requeridoMarca"+i).each(function() {
                    if(!$(this).val()){
                        datos_completos = 'N';
                    }
                });
                if(datos_completos == 'N'){
                    data['success'] = 0;
                    if(i == 1)
                        data['msg'] = '<label>Falta campos por llenar que son obligatorios en la pestaña <b><em>CARACTERIZACIÓN MARCA ORIGINAL</em></b></label>';
                    else       
                        data['msg'] = '<label>Falta campos por llenar que son obligatorios en la pestaña <b><em>CARACTERIZACIÓN MARCA '+i+'</em></b></label>';
                    event.preventDefault();
                    $btn.button('reset');
                    $('#loading').addClass('hide');
                    i = $(".myMarcas").children().length + 1;
                    lanzaRespuesta(titulo_msj, data);return false;
                }

				// Si se digito informacion en el bloque consecución del parte, se valida que se haya digitado la información obligatoria
				if(i == 1){
					$marca = "div#marca"+i+" div.classConsecucionParte";
					data['msg'] = '<label>Falta campos por llenar que son obligatorios del proveedor en la pestaña <b><em>CARACTERIZACIÓN MARCA ORIGINAL</em></b></label>';
				}else{
					$marca = "div#marca_"+i+" div.classConsecucionParte";
					data['msg'] = '<label>Falta campos por llenar que son obligatorios del proveedor en la pestaña <b><em>CARACTERIZACIÓN MARCA '+i+'</em></b></label>';
				}

				var digitados_consecucion_parte = 0;
				$($marca+" select").each(function() {
					// console.log('select ', this, $(this).val());
					if($(this).val()){
						digitados_consecucion_parte++;
					}
				});

				$($marca+" input").each(function() {
					// console.log('input', this, $(this).val());
					if($(this).val()){
						digitados_consecucion_parte++;
					}
				});

				if(digitados_consecucion_parte > 0){
					if(!$("#marca_"+i+"_id_localidad").val() || !$("#marca_"+i+"_id_proveedor").val()){
						data['success'] = 0;
						$btn.button('reset');
						event.preventDefault();
						$('#loading').addClass('hide');
						// i = $(".myMarcas").children().length + 1;
						lanzaRespuesta(titulo_msj, data);return false;
					}
				}
			}

            // Validar que no se agrega una marca con la misma referencia alterna o extensión mas de una vez
            if(lista_ref_marcas.length != lista_ref_marcas.unique().length){
                data['msg'] = '<label>No se puede agregar una marca con la misma extensión de parte mas de una vez.<BR> REVISE LA PESTAÑA <b><em>CARACTERIZACIÓN</em></b></label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }

            var datos_completos = 'S';
            $(".ClassPorcentaje").each(function() {
                if(!this.value){
                    datos_completos = 'N';
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta porcentajes en los materiales de fabricación en la pestaña <b><em>CARACTERIZACIÓN</em></b></label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msj, data);return false;
            }

            //validar que no haya repetida
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Frevisarexistentes'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'identificacion': $("#parte-referencia_inteligente").val(), 'edicion': '<?=$model->id_parte?>'},
                success: function (resp) {
                    if(resp == 1){
                        data['success'] = 0;
                        data['msg'] = '<label>La referencia inteligente que desea crear ya existe</label>';  
                        event.preventDefault();
                        $btn.button('reset');
                        $('#loading').addClass('hide');
                        lanzaRespuesta(titulo_msj, data);return false;
                    }else{
                        $btn.button('reset');
                        $('#loading').removeClass('hide');
						$('#FormPartes').submit();
                    }
                }
            });
        });
    
		$('#myMarcas a:first').tab('show') // Select first tab
	});

    //Quitar duplicados array
    Array.prototype.unique=function(a){
      return function(){return this.filter(a)}}(function(a,b,c){return c.indexOf(a,b+1)<0
    });

	function completarsubgrupoinventario(valor){
		$('#parte-grupo_inventario_id').find('option').remove().end();
		$.each(array_subgrupoinventario[valor], function( index, value ) {
			$('#parte-grupo_inventario_id').append(new Option(value, index, true, true));
		});
		$("#parte-grupo_inventario_id").val('').trigger('change');
	}

    function QAtrib_cre(obj){
        id_borrar = $(obj).attr('data-id');
        lanzaConfirmacion('<label>ELIMINACIÓN ATRIBUTOS CREACIÓN','REALMENTE DESEA ELIMINAR ESTE ATRIBUTO</label>', 'eliminar('+id_borrar+')');
    }

    function eliminar(id_eliminar){
        $("#"+id_eliminar).remove();
        $('#myModal').modal('hide');
    }

    function QAtrib_car(obj){
        id_borrar = $(obj).attr('data-id');
        lanzaConfirmacion('<label>ELIMINACIÓN ATRIBUTOS CREACIÓN','REALMENTE DESEA ELIMINAR ESTE ATRIBUTO</label>', 'eliminar('+id_borrar+')');
    }

    function camposMarca(tabId, id){
        var accordion = '<div class="tab-pane fade active in" role="tabpanel" id="marca_'+tabId+'" aria-labelledby="marca_'+tabId+'-tab"><br/><div class="panel-group" id="accordion_'+tabId+'" role="tablist" aria-multiselectable="true"><div class="panel panel-default"><div class="panel-heading" role="tab" id="headingOne_'+tabId+'"><h4 class="panel-title"><a role="button" data-toggle="collapse" data-parent="#accordion_'+tabId+'" href="#BasicosCaracterizacion_'+tabId+'" aria-expanded="true" aria-controls="BasicosCaracterizacion_'+tabId+'"><label>Datos básicos Marca '+id+'</label></a></h4></div><div id="BasicosCaracterizacion_'+tabId+'" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne_'+tabId+'"><div class="panel-body"></div></div></div><div class="panel panel-default"><div class="panel-heading" role="tab" id="headingTwo_'+tabId+'"><h4 class="panel-title"><a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion_'+tabId+'" href="#documentacionCaracterizacion_'+tabId+'" aria-expanded="false" aria-controls="documentacionCaracterizacion_'+tabId+'"><label>Documentación</label></a></h4></div><div id="documentacionCaracterizacion_'+tabId+'" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo_'+tabId+'"><div class="panel-body"></div></div></div></div></div>';
        $('#'+tabId).append(accordion);

        var id_div_marca = 'BasicosCaracterizacion_'+tabId+' .panel-body';
        var array_campos = {
            'Id parte marca': {'tipo': 'hidden', 'nombre': 'id_parte_marca', 'cell': 0, 'class': '', 'requerido': '1', 'valores': '', 'texto_ayuda' : '', 'dato':''},
            'Nombre': {'tipo': 'select', 'nombre': 'marca', 'cell': 4, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': array_marcas, 'texto_ayuda' : ''},
            'Extensión de la parte': {'tipo': 'field', 'nombre': 'referencia_alterna', 'cell': 4, /*'class': 'requeridoMarca'+id, 'requerido': '1',*/ 'valores': '', 'texto_ayuda' : '', 'dato':''},
			'Descripción Extensión': {'tipo': 'field', 'nombre': 'descripcion_extension', 'cell': 4, 'class': '', 'requerido': '0', 'valores': '', 'texto_ayuda' : '', 'dato':''},
			'-': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
            'Tipo Embalaje': {'tipo': 'select', 'nombre': 'tipo_embalaje', 'cell': 5, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': array_tipo_embalaje, 'texto_ayuda' : ''},
            'Disposición Final': {'tipo': 'select', 'nombre': 'dispo_final', 'cell': 4, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': array_disposicion_final, 'texto_ayuda' : ''},
            'Es contaminante': {'nombre': 'contaminante', 'tipo': 'select', 'cell': 3, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': {'0':'NO', '1':'SI'}, 'texto_ayuda' : ''},
			'--': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
			'Requisito Almacenamiento': {'tipo': 'select', 'nombre': 'requ_alma', 'cell': 6, 'class': 'ClaseReAl', 'requerido': '0', 'valores': array_requisito_almac, 'texto_ayuda' : '', 'multiple': 'multiple'},
			'Lugar Fabricación': {'tipo': 'select', 'nombre': 'luga_fabr', 'cell': 6, 'class': 'ClaseLuFa', 'requerido': '0', 'valores': lista_localidades, 'texto_ayuda' : '', 'multiple': 'multiple'},
			'---': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
            'Material Fabricación': {'tipo': 'select', 'nombre': 'mate_fabr', 'cell': 6, 'class': 'ClaseMafa', 'requerido': '0', 'valores': array_material_fabric, 'texto_ayuda' : '', 'multiple': 'multiple'},
            '': {'tipo': 'div', 'nombre': 'cantidades_material', 'cell': 6, 'class': '', 'valores': ''},
        };

        // console.log(array_campos);
        $.each(array_campos, function( index, value ) {
            crearCampo(tabId, index, value, id_div_marca);
        });

        var id_div = "div_"+tabId+'_DivConsecucion';
        cadena = '<div class="col-md-12 clearfix"><br/></div><div class="col-md-11"><h5><b>Consecución de la parte:</b></h5></div><div id="'+id_div+'" class="panel panel-default col-md-12 classConsecucionParte"><br/><div class="alert alert-warning" role="alert"><label>Si se desea ingresar de Consecución de la parte, los campos que tienen asterisco son obligatorios</label></div></div>';
        $('#'+id_div_marca).append(cadena);
        var array_campos = {
            'Localidad Proveedor': {'tipo': 'select', 'nombre': 'id_localidad', 'cell': 6, 'class': '', 'requerido': '1', 'valores': lista_localidades, 'multiple': 'multiple'},
            'Proveedor': {'tipo': 'select', 'nombre': 'id_proveedor', 'cell': 6, 'class': '', 'requerido': '1', 'valores': lista_proveedores, 'multiple': 'multiple'},
            '-': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
            'Lugar consecución': {'tipo': 'field', 'nombre': 'lugar_consecucion', 'cell': 6, 'class': '', 'requerido': '0', 'valores': '', 'dato':''},
            'Tiempo respuesta (días)': {'tipo': 'field', 'nombre': 'tiempo_respuesta', 'cell': 3, 'class': 'claseRefe', 'requerido': '0', 'valores': '', 'texto_ayuda' : '', 'dato':''},
            '--': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
        }
        $.each(array_campos, function( index, value ) {
            crearCampo(tabId, index, value, id_div);
        });

        var id_div = "div_"+tabId+'_DivCondicionesUso';
        cadena = '<div class="col-md-12 clearfix"><br/></div><div class="col-md-11"><h5><b>Condiciones de uso fabricante:</b></h5></div><div id="'+id_div+'" class="panel panel-default col-md-12"><br></div>';
        $('#'+id_div_marca).append(cadena);
        var array_campos = {
            'Unidad Medida': {'tipo': 'select', 'nombre': 'unid_medi', 'cell': 8, 'class': '', 'requerido': '0', 'valores': SistemasMedida},
            'Vlr nuevo de uso': {'tipo': 'field', 'nombre': 'valor_nuevo', 'cell': 2, 'class': '', 'requerido': '0', 'valores': '', 'texto_ayuda' : 'Valor de la pieza estimado para su uso por primera vez', 'dato':''},
            'Vlr límite de uso': {'tipo': 'field', 'nombre': 'valor_limite', 'cell': 2, 'class': '', 'requerido': '0', 'valores': '', 'texto_ayuda' : 'Valor de la pieza estimado para su uso por última vez', 'dato':''},
            // '-': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
        }

        $.each(array_campos, function( index, value ) {
            crearCampo(tabId, index, value, id_div);
        });

		// Pintar bloques presiones recomendadas 
        $('#'+id_div).append('<div class="col-md-12 clearfix"><hr></div><div class="col-md-12 col-xs-12"><label for="'+tabId+'_cond_uso_llanta">Presiones recomendadas</label></div>');
		$('#'+id_div).append('<div class="col-md-12"><div id = "data_presiones_'+tabId+'" class="panel panel-default col-md-12" style="border-color: #BBB; border-style: dotted;"></div></div>');

		$.each(tipo_eje, function( index, value ) {
			var array_campos = {
				'<label class="hide">tipo_eje</label>': {'tipo': 'label', 'nombre': 'tipo_eje'+index, 'cell': 2, 'class': '', 'dato': 'EJE '+value},				
				'<label class="hide">cond_uso_llanta</label>': {'tipo': 'select', 'nombre': 'cond_uso_llanta'+index, 'cell': 8, 'class': '', 'requerido': '0', 'valores': SistemasMedida},
				'<label class="hide">presion_uso_llanta</label>': {'tipo': 'field', 'nombre': 'presion_uso_llanta'+index, 'cell': 2, 'class': '', 'valores': '', 'dato':''},
				'---': {'tipo': 'div', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
			}

			$.each(array_campos, function( index, value ) {
				crearCampo(tabId, index, value, "data_presiones_"+tabId);
			});
		});

		$('#data_presiones_'+tabId).append('<div class="col-md-12 clearfix"><br/></div>');
		$('#'+id_div).append('<div class="col-md-12 clearfix"><br/></div>');

        var id_div = "div_"+tabId+'_DivGarantia';
        cadena = '<div class="col-md-12 clearfix"><br/></div><div class="col-md-11"><h5><b>Garantía</b></h5></div><div id="'+id_div+'" class="panel panel-default col-md-12"><br></div>';
        $('#'+id_div_marca).append(cadena);
        var array_campos = {
            'Unidad Medida': {'tipo': 'select', 'nombre': 'unid_medi_gar', 'cell': 8, 'class': '', 'requerido': '0', 'valores': SistemasMedida},
            'Valor de garantía': {'tipo': 'field', 'nombre': 'valor_garantia', 'cell': 2, 'class': '', 'requerido': '0', 'valores': '', 'texto_ayuda' : '', 'dato':''},
            '-': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
        }

        $.each(array_campos, function( index, value ) {
            crearCampo(tabId, index, value, id_div);
        });

        var array_campos = {
            '-': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
            'Calidad de repuesto': {'tipo': 'select', 'nombre': 'calidad_repuesto', 'cell': 5, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': array_calidad_repuesto},
            'Tipo Fabricación': {'tipo': 'select', 'nombre': 'tipo_fabricacion', 'cell': 5, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': array_tipo_fabricacion},
            '¿Tiene caducidad?': {'nombre': 'caducidad', 'tipo': 'select', 'cell': 2, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': {'0':'NO', '1':'SI'}, 'texto_ayuda' : ''},
            '--': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
            'Intervalo de volumen': {'tipo': 'select', 'nombre': 'intervalo_volumen', 'cell': 3, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': array_intervalo_volumen},
            'Intervalo de peso': {'tipo': 'select', 'nombre': 'intervalo_peso', 'cell': 3, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': array_intervalo_peso},
            'clase parte': {'tipo': 'select', 'nombre': 'clase_activo', 'cell': 3, 'class': '', 'requerido': '0', 'valores': array_clase_activo},
            'modelo': {'tipo': 'select', 'nombre': 'modelo', 'cell': 3, 'class': '', 'requerido': '0', 'valores': array_modelo},
			'---': {'tipo': 'br', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
            'Cantidad inventario': {'tipo': 'label', 'nombre': 'inventario', 'cell': 4, 'class': '', 'requerido': '0', 'valores': '', 'texto_ayuda' : '', 'dato':''},
		};

        $.each(array_campos, function( index, value ) {
			crearCampo(tabId, index, value, id_div_marca);
        });

        var id_div = "div_"+tabId+'_DivAtributos';
        cadena = '<div class="col-md-12 clearfix"><br/></div><div class="col-md-12"><hr/><h5><b>Más Atributos</b> <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span></h5></div><div id="'+id_div+'" class="panel panel-default col-md-12"><br></div>';	

        $('#'+id_div_marca).append(cadena);
        array_campos = [];
        $.each(array_atributos_caracterizacion, function( index0, data_atrib_marca ) {
            $.each(data_atrib_marca, function( index, value ) {
                array_campos[value.nombre] = {tipo: value.tipo, nombre: 'parte_attr'+index, cell: 4, class: '', requerido: '0', valores: '', dato: ''};
            });
        });
        array_campos['--'] = {tipo: 'br', nombre: '', cell: 12, class: '', valores: ''};

        array_campos = Object.assign({}, array_campos);
        $.each(array_campos, function( index, value ) {
            crearCampo(tabId, index, value, id_div);
        });


        id_capa = id;
        id = tabId.replace('marca_', '') - 1;
        text_apariencia='';text_especificaciones='';text_plano='';
        data_apariencia = [];data_especificaciones=[];data_plano=[];
        $.each(array_documento, function( tipo_doc, data_doc ) {
            if(tipo_doc == 51){
                $.each(data_doc, function( ind, doc ) {
					if(doc.nombre.indexOf("_"+id_capa+".") !== -1){
                        // console.log('camposMarca: '+tipo_doc, doc)
                        data_apariencia = doc;
                        text_apariencia = doc.descripcion;
                    }
                });
            }
            if(tipo_doc == 52){
                $.each(data_doc, function( ind, doc ) {
                    if(doc.nombre.indexOf("_"+id_capa+".") !== -1){
                        data_especificaciones = doc;
                        text_especificaciones = doc.descripcion;
                    }
                });
            }
            if(tipo_doc == 53){
                $.each(data_doc, function( ind, doc ) {
                    if(doc.nombre.indexOf("_"+id_capa+".") !== -1){
                        data_plano = doc;
                        text_plano = doc.descripcion;
                    }
                });
            }
        });

        var id_div_marca = 'documentacionCaracterizacion_'+tabId+' .panel-body';
        var array_campos = {
            'DESCRIPCIÓN APARIENCIA FÍSICA': {'tipo': 'textarea', 'nombre': 'text_apariencia', 'cell': 7, 'class': '', 'requerido': '', 'dato': text_apariencia, 'rows': 14 },
            'ARCHIVOS APARIENCIA FÍSICA': {'tipo': 'FileInput', 'nombre': 'file_apariencia', 'cell': 5, 'class': '', 'requerido': '', 'valores': data_apariencia, 'multiple': 'multiple', 'baseUrl': '<?=Yii::$app->request->baseUrl?>', 'id_capa': id_capa},
            '-': {'tipo': 'hr', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
            'DESCRIPCIÓN PLANO PARTE': {'tipo': 'textarea', 'nombre': 'text_plano', 'cell': 7, 'class': '', 'requerido': '', 'dato': text_plano, 'rows': 14 },
            'ARCHIVOS PLANO PARTE': {'tipo': 'FileInput', 'nombre': 'file_plano', 'cell': 5, 'class': '', 'requerido': '', 'valores': data_plano, 'multiple': 'multiple', 'baseUrl': '<?=Yii::$app->request->baseUrl?>', 'id_capa': id_capa},
            '--': {'tipo': 'hr', 'nombre': '', 'cell': 12, 'class': '', 'valores': ''},
            'DESCRIPCIÓN ESPECIFICACIONES TÉCNICAS': {'tipo': 'textarea', 'nombre': 'text_especificaciones', 'cell': 7, 'class': '', 'requerido': '', 'dato': text_especificaciones, 'rows': 14 },
            'ARCHIVOS ESPECIFICACIONES TÉCNICAS': {'tipo': 'FileInput', 'nombre': 'file_especificaciones', 'cell': 5, 'class': '', 'requerido': '', 'valores': data_especificaciones, 'multiple': 'multiple', 'baseUrl': '<?=Yii::$app->request->baseUrl?>', 'id_capa': id_capa},
        }
        $.each(array_campos, function( index, value ) {
            crearCampo(tabId, index, value, id_div_marca);
        });
    }

    function cargarMarcas(tabId, data, id, id_parte_marca){
		if(id == undefined){
			return false;
		}

        // console.log('------------------------------------------------------------------');
        // console.log('id',id);
        // console.log('tabId',tabId);
        // console.log('data cargar marcas', data);
        if(data != undefined){
            $('#'+tabId+'_id_parte_marca').val(id_parte_marca);
            $('#'+tabId+'_valor_limite').val(data.parte_marca.valor_limite);
            $('#'+tabId+'_valor_nuevo').val(data.parte_marca.valor_nuevo);
            $('#'+tabId+'_valor_garantia').val(data.parte_marca.valor_garantia);

            $('#'+tabId+'_unid_medi_gar').val(data.parte_marca.unidad_medida_garantia).trigger('change');
            $('#'+tabId+'_unid_medi').val(data.parte_marca.unidad_medida_fabr).trigger('change');

            $('#'+tabId+'_caducidad').val(data.parte_marca.caducidad).trigger('change');
            $('#'+tabId+'_referencia_alterna').val(data.parte_marca.referencia_alterna).trigger('change');
            $('#'+tabId+'_descripcion_extension').val(data.parte_marca.descripcion_extension).trigger('change');
            $('#'+tabId+'_tipo_embalaje').val(data.parte_marca.id_tipo_embalaje).trigger('change');
            $('#'+tabId+'_dispo_final').val(data.parte_marca.id_disposicion_final).trigger('change');
            $('#'+tabId+'_dispo_final').val(data.parte_marca.id_disposicion_final).trigger('change');
            $('#'+tabId+'_contaminante').val(data.parte_marca.contaminante).trigger('change');
            $('#'+tabId+'_marca').val(data.parte_marca.id_marca).trigger('change');
            if(data.id_requisito_almacenamiento)
                $('#'+tabId+'_requ_alma').val(Object.values(data.id_requisito_almacenamiento)).trigger('change');


            if(data.id_material_fabricacion){
                $('#'+tabId+'_mate_fabr').val(Object.values(data.id_material_fabricacion)).trigger('change');

				$.each(data.id_material_fabricacion, function( index, data_mat_fab ) { 
					if(array_porcentaje_material_fabricacion[id_parte_marca]){
						console.log('data_material_fabricacion', array_porcentaje_material_fabricacion[id_parte_marca][index]);
						console.log('data_material_fabricacion', array_porcentaje_material_fabricacion[id_parte_marca][index]);
						nombre = tabId+'_mate_fabr_valor';

						$("#"+tabId+"_cantidades_material").append('<div id='+index+' class="col-md-2"><label>'+array_material_fabric[index]+'(%)</label><input type="text" maxlength="3" name="'+nombre+'-'+index+'" data-marca = "'+tabId+'" value = "'+array_porcentaje_material_fabricacion[id_parte_marca][index]+'" class="form-control ClassPorcentaje" style="width:50px"></div>');
					}
				});
			}

            if(data.lugar_fabricacion)
                $('#'+tabId+'_luga_fabr').val(Object.values(data.lugar_fabricacion)).trigger('change');

            $('#'+tabId+'_calidad_repuesto').val(data.parte_marca.id_calidad_repuesto).trigger('change');
            $('#'+tabId+'_tipo_fabricacion').val(data.parte_marca.id_tipo_fabricacion).trigger('change');
            $('#'+tabId+'_intervalo_volumen').val(data.parte_marca.id_intervalo_volumen).trigger('change');
            $('#'+tabId+'_intervalo_peso').val(data.parte_marca.id_intervalo_peso).trigger('change');
            $('#'+tabId+'_clase_activo').val(data.parte_marca.id_clase_activo).trigger('change');
            $('#'+tabId+'_modelo').val(data.parte_marca.id_modelo).trigger('change');
			$('#'+tabId+'_inventario').html(array_cantidad_inventario[id_parte_marca]);

            if(data.consecucion.localidad_id)
                $('#'+tabId+'_id_localidad').val(data.consecucion.localidad_id).trigger('change');
            if(data.consecucion.id_proveedor)
                $('#'+tabId+'_id_proveedor').val(data.consecucion.id_proveedor).trigger('change');
            if(data.consecucion.lugar_consecucion)
                $('#'+tabId+'_lugar_consecucion').val(data.consecucion.lugar_consecucion).trigger('change');
            if(data.consecucion.tiempo_respuesta)
                $('#'+tabId+'_tiempo_respuesta').val(data.consecucion.tiempo_respuesta).trigger('change');

            $.each(array_atributos_caracterizacion, function( index0, data_atrib_marca ) { 
                $.each(data_atrib_marca, function( index, value ) { 
                    if(data.parte_marca.id_parte_marca == value.id_parte_marca){
                        $("#"+tabId+"_parte_attr"+index).val(value.valor);
                    }
                });
            });

			$.each(tipo_eje, function( index, value ) {
				// if(typeof data.medidas_recomendadas[index] === undefined){
				if(data.medidas_recomendadas[index] !== undefined){	
					$('#'+tabId+'_cond_uso_llanta'+index).val(data.medidas_recomendadas[index]['id_sistema_medida']).trigger('change');
					$('#'+tabId+'_presion_uso_llanta'+index).val(data.medidas_recomendadas[index]['valor']).trigger('change');
				}else{
					$('#'+tabId+'_cond_uso_llanta'+index).val('').trigger('change');
					$('#'+tabId+'_presion_uso_llanta'+index).val('').trigger('change');
				}
			})
        }else{
            $('#'+tabId+'_marca').val('').trigger('change');
            $('#'+tabId+'_caducidad').val('').trigger('change');
            $('#'+tabId+'_tipo_embalaje').val('').trigger('change');
            $('#'+tabId+'_dispo_final').val('').trigger('change');
            $('#'+tabId+'_contaminante').val('').trigger('change');
            $('#'+tabId+'_unid_medi').val('').trigger('change');
            $('#'+tabId+'_unid_medi_gar').val('').trigger('change');
            $('#'+tabId+'_calidad_repuesto').val('').trigger('change');
            $('#'+tabId+'_tipo_fabricacion').val('').trigger('change');
            $('#'+tabId+'_intervalo_volumen').val('').trigger('change');
            $('#'+tabId+'_intervalo_peso').val('').trigger('change');
            $('#'+tabId+'_clase_activo').val('').trigger('change');
            $('#'+tabId+'_modelo').val('').trigger('change');
			$('#'+tabId+'_inventario').html('');

            $("#div_"+tabId+"_DivAtributos input").each(function() {
                $(this).val("");
            });

			$.each(tipo_eje, function( index, value ) {
				$('#'+tabId+'_cond_uso_llanta'+index).val('').trigger('change');
				$('#'+tabId+'presion_uso_llanta'+index).val('').trigger('change');
			});
        }
    }

    function cantidadesmaterial(ev, val, nombre, capa){
        // console.log(ev);
        // console.log(capa);
        // console.log(val.params.data.id)
        // console.log(val.params.data.text)
        // console.log(val.params.data.value)
        if(ev=='agrega'){
            $("#"+capa+"_cantidades_material").append('<div id='+val.params.data.id+' class="col-md-2"><label>'+val.params.data.text+'(%)</label><input type="text" maxlength="3" name="'+nombre+'-'+val.params.data.id+'" data-marca = "'+capa+'" class="form-control ClassPorcentaje" style="width:50px"></div>');
        }else{
            $('#'+val.params.data.id).remove();
        }
    }

	function vermarcasinactivadas(){
		$('#loading').removeClass('hide');
		setTimeout(function(){ CargarMarcasInactivas() }, 30);
	}

	function CargarMarcasInactivas(){
		$('#ModalMarcasInactivas').modal('show');
		$('#ModalMarcasInactivas #guardarEstado').removeClass('hide');
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Fbusqueda_marcas_inactivas'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {
				'id_parte' : '<?=$model->id_parte?>'
			},
			success: function (data) {
				// console.log('data ',data);
				if(data.length == 0){
					var cadena = '<div class="alert alert-info text-center" role="alert"><h5><label>Esta parte no tiene marcas inactivas</label></h5></div>';
					$('#ModalMarcasInactivas #guardarEstado').addClass('hide');
				}else{
					var cadena = '<table width = "100%" class="table table-bordered">';
					cadena+='<thead><tr><th width = "40%"><label>Marca</label></th><th width = "20%"><label>Extensión</label></th><th width = "40%" class="text-center"><label>Descripcion extensión</label></th><th><label>Activar</label></th></tr></thead>';
					$.each(data, function( index, value ) {
						cadena+='<tbody>';
						cadena+='<tr>';
						cadena+='<td>'+value.marca+'</td><td>'+value.referencia_alterna+'</td><td>'+value.descripcion_extension+'</td>';
						cadena+='<td class="text-center"><input type="checkbox" id="'+value.id_parte_marca+'"></td>';
						cadena+= '</tr>';
						cadena+= '</tbody>';
					});

					cadena+= '</table>';
				}

				$('#ModalMarcasInactivas #updateModalContent').html(cadena);
				$('#loading').addClass('hide');
			}
		});
	}

	function guardarEstado(){
		$('#loading').removeClass('hide');
		var errores = '';
		var activaciones = '';
		$('#ModalMarcasInactivas table input').each(function() {
			console.log($(this).context.attributes.id.value, $(this).context.checked);
			if($(this).context.checked){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parte%2Factivacion_marcas'?>',
					type: 'post',
					dataType: "json",
					async: false,
					data: {
						'id_parte' : '<?=$model->id_parte?>',
						'id_parte_marca' : $(this).context.attributes.id.value
					},
					success: function (data) {
						console.log('data ',data);
						if(data.success == 0){
							errores+='<li>'+data.msg+'</li>';
						}else{
							activaciones+='<li>'+data.msg+'</li>';
						}
					}
				});
			}
		});
		$('#loading').addClass('hide');
		$('#ModalMarcasInactivas').modal('hide');
		var resp = [];
		if(errores){
			// alert(errores);
			resp['success'] = 0;
			resp['msg'] = '<ul><small>'+errores+'</small></ul>';
		}else{
			resp['success'] = 1;
			resp['msg'] = '<ul><small>'+activaciones+'</small></ul>';
		}
		lanzaRespuesta(titulo_msj, resp);
	}
</script>