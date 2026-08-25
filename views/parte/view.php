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
if(!isset($permisos[1])){
    exit("Acción no permitida");
}

$array_atributos = [];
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
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
				
					<?php if($errores_integracion_siesa){?>
						<div class="col-md-12 alert alert-success" role="alert">
							<h4><label>La parte no fue creada correctamente en siesa por las siguientes razones:</label></h4>
							<?php
								foreach(json_decode(base64_decode($errores_integracion_siesa)) AS $errors){
									echo $errors;
								}
							?>
							<span class="label label-info"><label>Solucione los problemas anteriores. Luego edite y guarde la parte para que se realice correctamente la creación ó edición en siesa</label></span>
						</div>
					<?php } ?>

                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
					<?php 
						if(isset($permisos[2])){
							echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Parte', ['create'], ['class' => 'btn btn-default']);
						}
					?>  
					<?php
						if(isset($permisos[3])){
							echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_parte], ['class' => 'btn btn-default']);
						}
					?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <?php $form = ActiveForm::begin([
                        'options'=>['enctype'=>'multipart/form-data'] // important
                    ]); ?>
                        <div class= "hide">
                            <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                            <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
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
                                                            'browseClass' => 'btn btn-primary btn-block hide',
                                                            'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                                            'browseLabel' =>  'Seleccione Icono',
                                                            'initialPreviewAsData'=> true,
                                                            'allowedFileExtensions' => ["jpg", "png","jpeg"],
                                                        ],
                                                    ]);
                                                ?>
                                            </div>

                                            <div class="clearfix col-md-8">
                                                <div class="col-md-4">
                                                    <label>Consecutivo Administremos</label><br><label class="form-control"><?=strtoupper($model->id_parte)?></label>
                                                </div>
                                                <div class="col-md-12 clearfix"></div>

                                                <div class="col-md-6">
                                                    <label><?=$model->getAttributeLabel('nombre_fabricante')?></label><br>
                                                    <label class="form-control"><?=strtoupper($model->nombre_fabricante)?></label>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

                                                <div class="col-md-6">
                                                    <label><?=$model->getAttributeLabel('nombre')?></label><br>
                                                    <label class="form-control"><?=strtoupper($model->nombre)?></label>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>
                                                <div class="col-md-12 clearfix"></div>

                                                <div class="col-md-6">
                                                    <?php
                                                        echo '<label>'.$model->getAttributeLabel('referencia_principal').'</label><br><label class="form-control">'.strtoupper($model->referencia_principal).'</label>';
                                                    ?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

                                                <div class="col-md-6">
                                                    <?php
                                                        echo '<label>'.$model->getAttributeLabel('referencia_inteligente').'</label><br><label class="form-control">'.strtoupper($model->referencia_inteligente).'</label>';
													?>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

                                                <div class="clearfix col-md-12"></div>

                                                <div class="col-md-6">
												   <?php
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

                                                    <?=Html::label('Grupo Inventario');?><br>
                                                    <label class="form-control"><?=strtoupper($array_grupoinventario[$id_grupo_seleccionado])?></label>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

                                                <div class="col-md-6">
                                                    <label><?=$model->getAttributeLabel('grupo_inventario_id')?></label><br>
                                                    <label class="form-control"><?=strtoupper($model->grupoInventario->nombre)?></label>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>

												<div class="clearfix col-md-12"></div>

                                                <div class="col-md-6">
                                                    <label><?=$model->getAttributeLabel('id_cuenta_contable')?></label><br>
                                                    <label class="form-control"><?=strtoupper($model->cuentaContable->codigo.' - '.$model->cuentaContable->nombre)?></label>
                                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                </div>	

                                                <div class="col-md-6">
                                                    <label><?=$model->getAttributeLabel('id_tipo_inventario')?></label><br>
                                                    <label class="form-control"><?=strtoupper($model->tipoInventario->nombre)?></label>
                                                </div>

												<div class="clearfix col-md-12"></div>

                                                <div class="col-md-6">
                                                    <label><?=$model->getAttributeLabel('tipo_repuesto_inventario')?></label><br>
                                                    <label class="form-control"><?=strtoupper($model->tipoRepuestoInventario->nombre)?></label>
                                                </div>

                                                <div class="col-md-6">
                                                    <label><?=$model->getAttributeLabel('id_politica_mantenimiento')?></label><br>
                                                    <label class="form-control"><?=$array_politica_manto[$model->id_politica_mantenimiento]?></label>
                                                </div>
                                            </div>

                                            <div class = "col-md-3 hide">
                                                <?= $form->field($model, 'parte_id')->textInput(['maxlength' => true, 'value' => 1, 'class' => 'hide']) ?>
                                            </div>

                                            <div class="col-md-12 clearfix"><hr/><h5><b>Unidad medida inventario</b></h5></div>
                                            <div id="" class="panel panel-default col-md-12"><br>
                                                <div class="col-md-6">
                                                    <?php
                                                        $unidad_medida_compra_id = '';
                                                        foreach ($SistemasMedida as $key => $data) {
                                                            foreach ($data as $key => $value) {
                                                                if($model->unidad_medida_compra_id == $key)
                                                                    $unidad_medida_compra_id = $value;
                                                            }
                                                        }
                                                    ?>

													<?=Html::label($model->getAttributeLabel('unidad_medida_compra_id').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Unidad de medida  de compra de la parte"></span>','');?>
                                                    <br>
                                                    <label class="form-control"><?=strtoupper($unidad_medida_compra_id)?></label>
                                                </div>

                                                <div class = "col-md-3">
													<?=Html::label($model->getAttributeLabel('cantidad_medida_compra').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad lote economico"></span>','');?>
													<label class="form-control"><?=strtoupper($model->cantidad_medida_compra)?></label>
												</div>

                                                <div class = "col-md-3">
													<?=Html::label($model->getAttributeLabel('periodo_cubrimiento_lote_economico').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Periodo de cubrimiento del lote economico en días"></span>','');?>
													<label class="form-control"><?=strtoupper($model->periodo_cubrimiento_lote_economico)?></label>											
												</div>
                                            </div>

                                            <div class="clearfix col-md-12"></br></div>

                                            <div class="col-md-12 clearfix"><hr/><h5><b>Unidad medida adicional</b></h5></div>
                                            <div id="" class="panel panel-default col-md-12"><br>
                                                <div class="col-md-6">
                                                    <?php
                                                        $unidad_medida_adicional_id = '';
                                                        foreach ($SistemasMedida as $key => $data) {
                                                            foreach ($data as $key => $value) {
                                                                if($model->unidad_medida_adicional_id == $key)
                                                                    $unidad_medida_adicional_id = $value;
                                                            }
                                                        }
                                                    ?>
													<?=Html::label($model->getAttributeLabel('unidad_medida_adicional_id').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Unidad de medida adicional de compra de la parte"></span>','');?>
													<br>
                                                    <label class="form-control"><?=strtoupper($unidad_medida_adicional_id)?></label>
												</div>

                                                <div class = "col-md-3">                                                    
													<?=Html::label($model->getAttributeLabel('cantidad_medida_adicional').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad lote economico"></span>','');?>
													<label class="form-control"><?=strtoupper($model->cantidad_medida_adicional)?></label>												
												</div>
                                            </div>

                                            <div class="col-md-12 clearfix"><br></div>

                                            <div class = "col-md-3">
                                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                <?php $array = ['0'=> 'NO','1'=> 'SI'];?>
												<?=Html::label($model->getAttributeLabel('is_activo').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="¿Parte comporta como activo?"></span>','');?>
                                                <label class="form-control"><?=$array[$model->is_activo]?></label>											
                                            </div>

                                            <div class = "col-md-3">
                                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
												<?=Html::label($model->getAttributeLabel('id_serial').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="¿Parte tiene serial?"></span>','');?>
                                                <label class="form-control"><?=$model->serial->nombre?></label>											
                                            </div>

                                            <div class="col-md-6">
                                                <?php
                                                    foreach ($lista_estructura_arbol as $key => $data) {
                                                        if($model->id_estructura_arbol == $key)
                                                            $id_nodo_padre = $lista_estructura_arbol[$model->id_estructura_arbol];
                                                    }
                                                ?>

												<?=Html::label($model->getAttributeLabel('id_estructura_arbol').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Parte padre"></span>','');?>
												<label class="form-control"><?=strtoupper($lista_estructura_arbol[$id_nodo_padre])?></label>
                                            </div>

											<div class="col-md-12 clearfix"></div>

                                            <div class = "col-md-3">
												<?=Html::label($model->getAttributeLabel('cantidad_en_activo_mayor').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Cantidad de esta parte que trae el activo mayor (vehículo)"></span>','');?>
												<label class="form-control"><?=$model->cantidad_en_activo_mayor?></label>	
											</div>

                                            <div class = "col-md-2">
                                                <?php
													$array = ['1'=> 'Si'];
                                                ?>
												<?=Html::label($model->getAttributeLabel('alerta_consumo').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Enviar alerta cuando la parte es consumida en una tarea solicitada"></span>','');?>
												<label class="form-control"><?=$array[$model->alerta_consumo]?></label>
                                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                            </div>

                                            <div class = "col-md-3">
                                                <?php
                                                    foreach (Yii::$app->params['estado_parte'] as $key => $data) {
                                                        if($key == $model->activate)$activate = $data;
                                                    }
                                                ?>
												
												<?=Html::label($model->getAttributeLabel('activate').'  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Estado de la parte"></span>','');?>
												<label class="form-control"><?=$activate?></label>
                                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                            </div>

											<!--                  
											<div class="col-md-3">
                                                <br><br>
                                                <?=Html::textInput('nombre_nodo', '', ['id'=> 'nombre_nodo', 'class' => 'form-control hide', 'placeholder' => 'Digite Nombre nodo padre']);?>
                                            </div> 
											-->

                                            <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                                            <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>

                                            <div class="col-md-12">
                                                <?=Html::label('Lista documentos externos');?>
                                                <br>
                                                <label class="form-control"><?=strtoupper(isset($array_documento_externos[$id_documento_asignado])?$array_documento_externos[$id_documento_asignado]:'')?></label>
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
												<?=Html::label($model->getAttributeLabel('ubicacion'),'');?>
												<label class="form-control"><?=$model->ubicacion?></label>
											</div>

											<div class="col-md-4">
												<?=Html::label($model->getAttributeLabel('id_lugar_almacenamiento'),'');?>
												<label class="form-control"><?=$array_lugar_almacenamiento[$model->id_lugar_almacenamiento]?></label>
											</div>

											<div class="col-md-4">
												<label><?=$model->getAttributeLabel('id_grupo_impositivo')?></label><br>
												<label class="form-control"><?=strtoupper($model->grupoImpositivo->nombre)?></label>
											</div>

											<div class="col-md-12 clearfix"><hr>
												<h5>
													<b>Más Atributos</b>
													<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Atributos dinámicos"></span>
												</h5>
											</div>
											<div id="DivAtributosCre" class="panel panel-default col-md-12">
                                                <br>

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
                                                                        echo Html::label($valor, '', ['class' => 'form-control']);
                                                                    }
                                                                    if($value['tipo'] == 'select'){
                                                                        $array_opciones = [];
                                                                        if(isset($value['opciones'])){
                                                                            foreach ($value['opciones'] as $key1 => $data_opcion) {
                                                                               $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
                                                                            }
                                                                        }

                                                                        $dato = isset(($value['valor']))?($value['valor']):'';
                                                                        ?><label class="form-control"><?=strtoupper(isset($array_opciones[$dato])?$array_opciones[$dato]:'')?></label><?php  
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
													<textarea id="text_explosion" name="text_explosion" class = "form-control" placeholder="Digite descripición.." style="resize:none" rows="14" readonly="readonly"><?=$descripcion?></textarea>                                                </div>
                                                <div class="col-md-5">
													<?= Html::label('ARCHIVOS PLANO EXPLOSIÓN', 'file_planoexplosion') ?>
                                                    <?php
                                                        echo FileInput::widget([
                                                            'name' => 'explosion',
                                                            'options'=>[
                                                                'enctype' => 'multipart/form-data',
                                                                'multiple'=> false,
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
                                                                'browseClass' => 'btn btn-primary btn-block hide',
                                                                'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
                                                                'browseLabel' =>  'Seleccione archivo',
                                                                'initialPreviewAsData'=> true,
                                                                'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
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
														// "state" => ["key" => "state_demo"], // Guarda esta del arbol de la ultima vez con plugin "state"
														// "plugins" => ["state"],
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
                                    <li class="hide"><a href="#" class="add-marca"><label class="text-danger">Crear Nueva Marca</label></a>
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
                                                    $data[0]['id_tipo_inventario_extension'] = '';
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
                                                        foreach ($MarcaPartes AS $key => $value) {
                                                            foreach ($value AS $key1 => $value2) {
                                                                if($veces  == 0){
																	$inventario = (is_array($array_cantidad_inventario))?$array_cantidad_inventario[$key1]:$array_cantidad_inventario;																	
																	$data[$veces]['id_parte_marca'] = $key1;
                                                                    $data[$veces]['id_marca'] = $key;
                                                                    $data[$veces]['referencia_alterna'] = $value2['parte_marca']['referencia_alterna'];
                                                                    $data[$veces]['descripcion_extension'] = $value2['parte_marca']['descripcion_extension'];
                                                                    $data[$veces]['id_tipo_inventario_extension'] = $value2['parte_marca']['id_tipo_inventario_extension'];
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
														<div class = "col-md-2 col-xs-12 text-right">
															<?= Html::label('Código Barras', 'codigo_barras') ?>
														</div>
														<div class = "col-md-2 col-xs-12 text-center">
															<center>
																<?php

																// echo "<pre>";print_r($data[0]['codigo_barras']);
																
																	if($data[0]['codigo_barras']){
																		$texto = urlencode($data[0]['codigo_barras']);
																		$url = "https://bwipjs-api.metafloor.com/?bcid=code128&text=$texto&scale=1&height=10&includetext";
																		echo '<img src="' . $url . '" />';
																	}else{
																		echo Html::label('-', null,['class' => 'form-control']);
																	}
																?>
															</center>
														</div>
													</div>

                                                    <div class = "col-md-4">
                                                        <?= Html::label('Nombre Marca', 'marca') ?>
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <label class="form-control"><?=strtoupper($array_marcas[$data[0]['id_marca']])?></label>
                                                    </div>
                                                    <div class = "col-md-4">
                                                        <?= Html::label('Extensión de la parte', 'referencia_alterna') ?>
														<label class="form-control"><?=strtoupper($data[0]['referencia_alterna'])?></label>
													</div>

                                                    <div class = "col-md-4">
                                                        <?= Html::label('Descripción Extensión', 'descripcion_extension') ?>
                                                        <label class="form-control"><?=strtoupper($data[0]['descripcion_extension'])?></label>
                                                    </div>												

													<div class="col-md-12 clearfix"><br></div>

                                                    <div class = "col-md-5">
                                                        <?= Html::label('Tipo Embalaje', 'tipo_embalaje') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <label class="form-control"><?=strtoupper($array_tipo_embalaje[$data[0]['id_tipo_embalaje']])?></label>
                                                    </div>

                                                    <div class = "col-md-4">
                                                        <?= Html::label('Disposición Final', 'dispo_final') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <label class="form-control"><?=strtoupper($array_disposicion_final[$data[0]['id_disposicion_final']])?></label>
                                                    </div>

                                                    <div class = "col-md-3">
														<?php $array = ['0'=> 'NO','1'=> 'SI'];?>
                                                        <?= Html::label('Es contaminante') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														<label class="form-control"><?=strtoupper($array[$data[0]['contaminante']])?></label>
                                                    </div>

													<div class="col-md-12 clearfix"><br></div>

                                                    <div class = "col-md-6">
                                                        <?= Html::label('Requisito Almacenamiento', 'requ_alma') ?>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_requ_alma',
                                                                'name' => 'marca_1_requ_alma',
                                                                'data' => $array_requisito_almac,
                                                                'value' => $data[0]['id_requisito_almacenamiento'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'multiple' => true,
																	'disabled' => true,
                                                                    'placeholder' => 'Seleccione Requisito Almacenamiento ...',
                                                                    'class' => 'requerido claseNReqAlma',
                                                                    'data-id' => 'marca_1_requ_alma',
                                                                ],
                                                            ]);
                                                        ?>
                                                    </div>

                                                    <div class = "col-md-6">
                                                        <?= Html::label('Lugar Fabricación', 'luga_fabr') ?>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_luga_fabr',
                                                                'name' => 'marca_1_luga_fabr',
                                                                'data' => $lista_localidades,
                                                                'value' => $data[0]['lugar_fabricacion'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'multiple' => true,
																	'disabled' => true,
                                                                    'placeholder' => 'Seleccione Lugares Fabricación ...',
                                                                    'class' => 'requerido claseNLugaFabr',
                                                                    'data-id' => 'marca_1_luga_fabr',
                                                                ],
                                                            ]);
                                                        ?>
                                                    </div>

													<div class="col-md-12 clearfix"><br></div>

                                                    <div class = "col-md-6">
                                                        <?= Html::label('Material Fabricación', 'mate_fabr') ?>
                                                        <?=Select2::widget([
                                                                'id' => 'marca_1_mate_fabr',
                                                                'name' => 'marca_1_mate_fabr',
                                                                'data' => $array_material_fabric,
                                                                'value' => $data[0]['id_material_fabricacion'],
                                                                'language' => 'es',
                                                                'options' => [
                                                                    'multiple' => true,
																	'disabled' => true,
                                                                    'placeholder' => 'Seleccione Materiales Fabricación ...',
                                                                    'class' => 'requerido claseNMateFabr',
                                                                    'data-id' => 'marca_1_mate_fabr',
                                                                ],
                                                            ]);
                                                        ?>
                                                    </div>
													
                                                    <div class = "col-md-6">
                                                        <div id="marca_1_cantidades_material">
                                                            <?php
                                                            if($data[0]['id_material_fabricacion']){
                                                                foreach ($data[0]['id_material_fabricacion'] as $key => $value) {
                                                                    if($key){
                                                                        ?>
                                                                            <div id='<?=$key?>' class="col-md-2"><label><?=$array_material_fabric[$key]?>(%)</label>
                                                                            <label class="form-control text-center"><?=$array_porcentaje_material_fabricacion[$data[0]['id_parte_marca']][$key]?></label></div>
                                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class="col-md-12"><h5><b>Consecución de la parte:</b></h5></div>
                                                    <div class="col-md-12 clearfix">
                                                       <div class="panel panel-default col-md-12"><br>
                                                            <div class = "col-md-6">
                                                                <?= Html::label('Localidad Proveedor', 'id_localidad') ?>
                                                                <?=Select2::widget([
                                                                        'id' => 'marca_1_id_localidad',
                                                                        'name' => 'marca_1_id_localidad',
                                                                        'data' => $lista_localidades,
                                                                        'value' => $data[0]['consecucion']['localidad_id'],
                                                                        'language' => 'es',
                                                                        'options' => [
                                                                            'multiple' => true,
																			'disabled' => true,
                                                                            'placeholder' => 'Seleccione Lugares Fabricación ...',
                                                                            'class' => 'requerido claseNLugaFabr',
                                                                            'data-id' => 'marca_1_id_localidad',
                                                                        ],
                                                                    ]);
                                                                ?>
                                                            </div>

                                                            <div class = "col-md-6">
                                                                <?php
                                                                    echo Html::label('Proveedor', 'marca_1_id_proveedor');
                                                                    echo Select2::widget([
                                                                        'id' => 'marca_1_id_proveedor',
                                                                        'name' => 'marca_1_id_proveedor',
                                                                        'data' => $lista_proveedores,
                                                                        'value' => $data[0]['consecucion']['id_proveedor'],
                                                                        'options' => [
                                                                            'multiple' => true,
																			'disabled' => true,
                                                                            'placeholder' => 'Seleccione proveedor ...',
                                                                            'class' => 'form-control requerido claseProveedor'
                                                                        ],
                                                                    ]);
                                                                ?>
                                                            </div>

                                                            <div class="col-md-12 clearfix"><br></div>

                                                            <div class = "col-md-6">
                                                                <?= Html::label('Lugar consecución', 'marca_1_lugar_consecucion') ?>
																<label class="form-control"><?=strtoupper($data[0]['consecucion']['lugar_consecucion'])?></label>
															</div>

                                                            <div class = "col-md-3">
                                                                <?= Html::label('Tiempo respuesta (días)', 'marca_1_tiempo_respuesta') ?>
                                                                <label class="form-control"><?=strtoupper($data[0]['consecucion']['tiempo_respuesta'])?></label>
                                                            </div>

                                                            <div class="col-md-12 clearfix"><br></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class="col-md-12"><h5><b>Condiciones de uso fabricante</b></h5></div>
                                                    <div class="col-md-12 clearfix">
                                                        <div class="panel panel-default col-md-12"><br>
                                                            <div class = "col-md-8">
                                                                <?php
                                                                    $unidad_medida_compra_id = '';
                                                                    foreach ($SistemasMedida as $key => $data0) {
                                                                        foreach ($data0 as $key => $value) {
                                                                            if($data[0]['unidad_medida_fabr'] == $key)
                                                                                $unidad_medida_compra_id = $value;
                                                                        }
                                                                    }
                                                                ?>
                                                                <?= Html::label('Unidad de medida', 'marca_1_unid_medi') ?>
                                                                <br>
                                                                <label class="form-control"><?=strtoupper($unidad_medida_compra_id)?></label>
                                                            </div>

                                                            <div class = "col-md-2">
                                                                <?= Html::label('Vlr nuevo de uso  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor de la pieza estimado para su uso por primera vez"></span>', 'marca_1_valor_nuevo') ?>
																<label class="form-control"><?=strtoupper($data[0]['valor_nuevo'])?></label>
															</div>

                                                            <div class = "col-md-2">
                                                                <?= Html::label('Vlr límite de uso  <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Valor de la pieza estimado para su uso por última vez"></span>', 'marca_1_valor_limite') ?>
																<label class="form-control"><?=strtoupper($data[0]['valor_limite'])?></label>
															</div>

                                                            <div class="col-md-12 clearfix"><br></div>
															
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
																						<?php
																							$sistema_medida_recomendada  = '';
																							foreach($SistemasMedida AS $datasismed){
																								if($datasismed[$array_presiones_recomendadas[$id_tipo_eje]]){
																									$sistema_medida_recomendada = $datasismed[$array_presiones_recomendadas[$id_tipo_eje]];
																								}
																							}

																							echo Html::label($sistema_medida_recomendada, 'marca_1_tipo_eje'.$id_tipo_eje, ['id'=> 'marca_1_tipo_eje'.$id_tipo_eje, 'class' => 'form-control']);
																						?>
																					</div>

																					<div class = "col-md-2">
																						<?= Html::label($data[0]['medidas_recomendadas'][$id_tipo_eje]['valor'], 'marca_1_presion_uso_llanta'.$id_tipo_eje, ['id'=> 'marca_1_presion_uso_llanta'.$id_tipo_eje, 'class' => 'form-control']);?>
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
                                                                <?php
                                                                    $unidad_medida = '';
                                                                    foreach ($SistemasMedida as $key => $data0) {
                                                                        foreach ($data0 as $key => $value) {
                                                                            if($data[0]['unidad_medida_garantia'] == $key)
                                                                                $unidad_medida = $value;
                                                                        }
                                                                    }
                                                                ?>
                                                                <br>
                                                                <label class="form-control"><?=strtoupper($unidad_medida)?></label>
                                                            </div>

                                                            <div class = "col-md-4">
                                                                <?= Html::label('Valor de garantía', 'valor_garantia') ?>
																<label class="form-control"><?=strtoupper($data[0]['valor_garantia'])?></label>
                                                            </div>
                                                            <div class="col-md-12 clearfix"><br></div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class = "col-md-5">
                                                        <?= Html::label('Calidad de repuesto', 'cal_rep') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <label class="form-control"><?=strtoupper($array_calidad_repuesto[$data[0]['id_calidad_repuesto']])?></label>
                                                    </div>
                                                    <div class = "col-md-5">
                                                        <?= Html::label('Tipo de fabricación', 'tip_fab') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <label class="form-control"><?=strtoupper($array_tipo_fabricacion[$data[0]['id_tipo_fabricacion']])?></label>
                                                    </div>
                                                    <div class = "col-md-2">
                                                        <?= Html::label('¿Tiene caducidad?') ?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <label class="form-control"><?=strtoupper($array[$data[0]['caducidad']])?></label>
                                                    </div>

                                                    <div class="col-md-12 clearfix"><br></div>

                                                    <div class = "col-md-3">
                                                        <?=Html::label('Intervalo de volumen', 'int_vol');?>
														<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
														<label class="form-control"><?=strtoupper($array_intervalo_volumen[$data[0]['id_intervalo_volumen']])?></label>
                                                    </div>
                                                    <div class = "col-md-3">
                                                        <?=Html::label('Intervalo de peso', 'int_pes');?>
                                                        <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                                        <label class="form-control"><?=strtoupper($array_intervalo_peso[$data[0]['id_intervalo_peso']])?></label>
                                                    </div>

                                                    <div class = "col-md-3">
                                                        <?=Html::label('Clase parte', 'cla_par');?>
														<label class="form-control"><?=isset($array_clase_activo[$data[0]['id_clase_activo']])?strtoupper($array_clase_activo[$data[0]['id_clase_activo']]):' '?></label>
                                                    </div>

                                                    <div class = "col-md-3">
                                                        <?=Html::label('modelo', 'modelo');?>
														<label class="form-control"><?=isset($array_modelo[$data[0]['id_modelo']])?strtoupper($array_modelo[$data[0]['id_modelo']]):' '?></label>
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
                                                                                <?=Html::label($value['nombre'].' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'.$value['texto_ayuda'].'"></span>');?>
                                                                                <?php
                                                                                    if($value['tipo'] == 'field'){
                                                                                        echo Html::label($valor, '', ['class' => 'form-control']);
                                                                                    }
                                                                                    if($value['tipo'] == 'select'){
                                                                                        $array_opciones = [];
                                                                                        if(isset($value['opciones'])){
                                                                                            foreach ($value['opciones'] as $key1 => $data_opcion) {
                                                                                               $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
                                                                                            }
                                                                                        }                                                                               
                                                                                        $dato = isset(($value['valor']))?($value['valor']):'';
                                                                                        ?><label class="form-control"><?=strtoupper(isset($array_opciones[$dato])?$array_opciones[$dato]:'')?></label><?php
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
                                                        <textarea id="marca_1_text_apariencia" name="marca_1_text_apariencia" class = "form-control" placeholder="Digite descripción.." style="resize:none" rows="14" readonly="readonly"><?=$descripcion?></textarea>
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
                                                                    'browseClass' => 'btn btn-primary btn-block hide',
                                                                    'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
                                                                    'browseLabel' =>  'Seleccione archivo',
                                                                    'initialPreviewAsData'=> true,
                                                                    'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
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
                                                        <textarea id="marca_1_text_plano" name="marca_1_text_plano" class = "form-control" placeholder="Digite descripción.." style="resize:none" rows="14" readonly="readonly"><?=$descripcion?></textarea>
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
                                                                    'browseClass' => 'btn btn-primary btn-block hide',
                                                                    'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
                                                                    'browseLabel' =>  'Seleccione archivo',
                                                                    'initialPreviewAsData'=> true,
                                                                    'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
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
                                                        <textarea id="marca_1_text_especificaciones" name="marca_1_text_especificaciones" class = "form-control" placeholder="Digite descripción.." style="resize:none" rows="14" readonly="readonly"><?=$descripcion?></textarea>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <?= Html::label('ARCHIVOS ESPECIFICACIONES TÉCNICAS', 'especificaciones') ?>
                                                        <?php
                                                            echo FileInput::widget([
                                                                'name' => 'marca_1_file_especificaciones',
                                                                'options'=>[
                                                                    'enctype' => 'multipart/form-data',
                                                                ],
                                                                'language' => 'es',
                                                                'pluginOptions' => [
                                                                    'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                                                    'previewClass' => "bg-warning",
                                                                    'initialPreview' => $array_imagenes,
                                                                    'initialPreviewConfig' => $array_archivos,
                                                                    'overwriteInitial' => true,
                                                                    'minFileCount' => 0,
                                                                    'maxFileCount' => 2,
                                                                    'showCaption' => false,
                                                                    'showUpload' => false,
                                                                    'showRemove' => false,
                                                                    'showDelete' => false,
                                                                    'browseClass' => 'btn btn-primary btn- hide',
                                                                    'browseIcon' => '<i class="glyphicon glyphicon-folder-open"></i> ',
                                                                    'browseLabel' =>  'Seleccione archivo',
                                                                    'initialPreviewAsData'=> true,
                                                                    'allowedFileExtensions' => ["jpg" ,"jpeg", "png", "tiff", "pdf"],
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
										<?=Html::label($model->getAttributeLabel('id_clasificacion_abc'),'');?>
										<label class="form-control"><?=$array_clasificacion_abc[$model->id_clasificacion_abc]?></label>
									</div>
								
                                    <div class="col-md-3">
										<?=Html::label($model->getAttributeLabel('cantidad_reorden'),'');?>
										<label class="form-control"><?=$model['cantidad_reorden']?></label>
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
														<?=Html::label($value['nombre'].' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'.$value['texto_ayuda'].'"></span>');?>
														<?php
															if($value['tipo'] == 'field'){
																echo Html::label($valor, '', ['class' => 'form-control']);
															}
															if($value['tipo'] == 'select'){
																$array_opciones = [];
																if(isset($value['opciones'])){
																	foreach ($value['opciones'] as $key1 => $data_opcion) {
																	   $array_opciones[$data_opcion['id_opcion']] = $data_opcion['nombre_opcion'];
																	}
																}

																$dato = isset(($value['valor']))?($value['valor']):'';
																?><label class="form-control"><?=strtoupper(isset($array_opciones[$dato])?$array_opciones[$dato]:'')?></label><?php  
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
        'footer'=>'',
        'id'=>'ModalMarcasInactivas',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]); 
		echo "<div id='updateModalContent'></div>";
	Modal::end();

$indice = '';
?>
<script type="text/javascript">
    var atrib_creacion = 1;
    var titulo_msj = '<label>CREACIÓN PARTE</label>';
    var array_marcas = <?php echo json_encode($array_marcas, JSON_FORCE_OBJECT)?>;
    var array_porcentaje_material_fabricacion = <?php echo json_encode($array_porcentaje_material_fabricacion, JSON_FORCE_OBJECT)?>;
    var array_tipo_embalaje = <?php echo json_encode($array_tipo_embalaje, JSON_FORCE_OBJECT)?>;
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

        /*
        $("#NAtributoCre").click(function() {
            var valido = 'S';
            // var respuesta = validarCamposAtributo();
            // if(respuesta){
            //     valido = 'N';
            // } 

            if(valido == 'S'){
                var cadena = "<div id='"+atrib_creacion+"'>";
                cadena+= '<div class="col-md-1">Atributo</div><div class="col-md-7"><select id="id_atrib_cre'+(atrib_creacion)+'" name="id_atrib_cre[]" class="form-control" style="width:100%""></select></div>';
                cadena+= '<div class="col-md-1">Valor</div><div class="col-md-2"><input type="text" id="val_atrib_cre'+(atrib_creacion)+'" name="val_atrib_cre[]" class="form-control placaVehiculo" maxlength="6"></div>';
                cadena+= '<div class="col-md-1"><span onclick="QAtrib_cre(this)" data-id = "'+atrib_creacion+'" class="glyphicon glyphicon-remove text-danger btn" title="Eliminar Atributo" aria-hidden="true"></span></div>';
                cadena+= '<div class="col-md-12 clearfix"><br/></div>';
                cadena+= '</div>';
                $("#DivAtributosCre").append(cadena);

                $("#id_atrib_cre"+(atrib_creacion)).select2({
                    placeholder: "Seleccione atributo...",
                    allowClear: true,
                    theme: "krajee",
                }).on("select2:select", function(e) {
                    $("#valor"+(atrib_creacion)).val('1').trigger('change');
                }).on("select2:unselect", function(e) {
                    $("#valor"+(atrib_creacion)).val('').trigger('change');
                });

                atrib_creacion++;
            }else{
                data['msg'] = respuesta;
                lanzaRespuesta(titulo_msj, data);
            }
        });

        $("#NAtributoCar").click(function() {
            var valido = 'S';
            // var respuesta = validarCamposAtributo();
            // if(respuesta){
            //     valido = 'N';
            // } 

            if(valido == 'S'){
                var cadena = "<div id='"+atrib_creacion+"'>";
                cadena+= '<div class="col-md-1">Atributo</div><div class="col-md-7"><select id="id_atrib_cre'+(atrib_creacion)+'" name="id_atrib_cre[]" class="form-control" style="width:100%""></select></div>';
                cadena+= '<div class="col-md-1">Valor</div><div class="col-md-2"><input type="text" id="val_atrib_cre'+(atrib_creacion)+'" name="val_atrib_cre[]" class="form-control placaVehiculo" maxlength="6"></div>';
                cadena+= '<div class="col-md-1"><span onclick="QAtrib_car(this)" data-id = "'+atrib_creacion+'" class="glyphicon glyphicon-remove text-danger btn" title="Eliminar Atributo" aria-hidden="true"></span></div>';
                cadena+= '<div class="col-md-12 clearfix"><br/></div>';
                cadena+= '</div>';
                $("#DivAtributosCar").append(cadena);

                $("#id_atrib_cre"+(atrib_creacion)).select2({
                    placeholder: "Seleccione atributo...",
                    allowClear: true,
                    theme: "krajee",
                }).on("select2:select", function(e) {
                    $("#valor"+(atrib_creacion)).val('1').trigger('change');
                }).on("select2:unselect", function(e) {
                    $("#valor"+(atrib_creacion)).val('').trigger('change');
                });

                atrib_creacion++;
            }else{
                data['msg'] = respuesta;
                lanzaRespuesta(titulo_msj, data);
            }
        });  
        */
        $(".myMarcas").on("click", "a", function (e) {
                e.preventDefault();
                if (!$(this).hasClass('add-contact')) {
                    $(this).tab('show');
                }
            })
            .on("click", "span", function () {
                var anchor = $(this).siblings('a');
                $(anchor.attr('href')).remove();
                $(this).parent().remove();
                $(".myMarcas li").children('a').first().click();
            });

        $('.add-marca').click(function (e) {
            e.preventDefault();
            var id = $(".myMarcas").children().length; //think about it ;)
            var tabId = 'marca_' + id;
            $(this).closest('li').before('<li><a href="#marca_' + id + '"><label>Marca '+id+'</a> <span> x </span></label></li>');
            $('.tab-content').append('<div class="tab-pane" id="' + tabId + '"></div>');
            camposMarca(tabId, id);
            cargarMarcas(tabId);
           $('.myMarcas li:nth-child(' + id + ') a').click();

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
                    $('.tab-content').append('<div class="tab-pane addmarcas" id="' + tabId + '"></div>');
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

		$('#myMarcas a:first').tab('show') // Select first tab
		$("#Marcas .addmarcas").find("input, textarea, select").attr("disabled", "disabled");
		$("#Marcas .kv-file-remove").remove();
		$("#Marcas .btn-file").remove();
	});

    //Quitar duplicados array
    Array.prototype.unique=function(a){
      return function(){return this.filter(a)}}(function(a,b,c){return c.indexOf(a,b+1)<0
    });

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
            'Extensión de la parte': {'tipo': 'field', 'nombre': 'referencia_alterna', 'cell': 4, 'class': 'requeridoMarca'+id, 'requerido': '1', 'valores': '', 'texto_ayuda' : '', 'dato':''},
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
        cadena = '<div class="col-md-12 clearfix"><br/></div><div class="col-md-11"><h5><b>Consecución de la parte:</b></h5></div><div id="'+id_div+'" class="panel panel-default col-md-12"><br></div>';
        $('#'+id_div_marca).append(cadena);
        var array_campos = {
            'Localidad Proveedor': {'tipo': 'select', 'nombre': 'id_localidad', 'cell': 6, 'class': '', 'requerido': '0', 'valores': lista_localidades, 'multiple': 'multiple'},
            'Proveedor': {'tipo': 'select', 'nombre': 'id_proveedor', 'cell': 6, 'class': '', 'requerido': '0', 'valores': lista_proveedores, 'multiple': 'multiple'},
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

// console.log('length', $('#marca_1_inventario').val());
		// if($('#marca_1_inventario').length > 0){

			// $array_campos['Cantidad inventario'] = {
				// 'tipo': 'label', 'nombre': 'inventario', 'cell': 4, 'class': '', 'requerido': '0', 'valores': '', 'texto_ayuda' : '', 'dato':''
			// };
		// }
// console.log(array_campos);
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
            $('#'+tabId+'_tipo_inventario_extension').val(data.parte_marca.id_tipo_inventario_extension).trigger('change');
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
					cadena+='<thead><tr><th width = "40%"><label>Marca</label></th><th width = "20%"><label>Extensión</label></th><th width = "40%" class="text-center"><label>Descripcion extensión</label></th></tr></thead>';
					$.each(data, function( index, value ) {
						cadena+='<tbody>';
						cadena+='<tr>';
						cadena+='<td>'+value.marca+'</td><td>'+value.referencia_alterna+'</td><td>'+value.descripcion_extension+'</td>';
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