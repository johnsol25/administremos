<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\file\FileInput;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use dosamigos\ckeditor\CKEditor;


/* @var $this yii\web\View */
/* @var $model app\models\DocumentoExterno */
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
 //echo"<pre>";print_r($array_perfil);die;
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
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

	.modal-backdrop {
		visibility: hidden !important;
	}
	.modal.in {
		background-color: rgba(0,0,0,0.5);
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
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12">

                        <?php $form = ActiveForm::begin([
                            'options'=>['enctype'=>'multipart/form-data'] // important
                        ]); ?>
                            <div class= "hide">
                                <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                                <?= $form->field($model, 'id_empresa')->hiddenInput(['value' => Yii::$app->user->identity->id_empresa]) ?>
								<input type="hidden" id="envio_documentos" name="envio_documentos">
							</div>
                            <div class = "col-md-12">
                                <div class="col-md-3">
                                    <?php
                                        if(empty($model->codigo) || isset($permisos[11])){
                                            echo $form->field($model, 'codigo')->textInput(['maxlength' => true]);
                                        }else{
                                            echo '<label>Código</label><br><label class="form-control">'.strtoupper($model->codigo).'</label>';
                                        }
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-9">
                                    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>
                            <div class = "col-md-12">
                                <div class="col-md-1">
                                    <?= $form->field($model, 'edicion')->textInput(['maxlength' => true]) ?>
                                </div>
                                <div class="col-md-2">
                                    <?= $form->field($model, 'fecha_edicion')->widget(DatePicker::classname(), [
                                        'options' => ['placeholder' => 'Seleccione fecha'],
                                        'readonly' => true,
                                        'language' => 'es',
										'pickerButton' => false,
                                        'pluginOptions' => [
                                            'format' => 'yyyy-mm-dd',
                                            'todayHighlight' => true,
                                            'autoclose' => true,
                                            'endDate' => 'now',
                                        ],
                                        'pluginEvents' => [
                                           "changeDate" => "function(e) {

                                            }"
                                        ]
                                    ]);
                                    ?>
                                </div>
                                <div class="col-md-3">
                                    <?php
                                        echo $form->field($model, 'id_tipo_documento_sig')->widget(Select2::classname(), [
                                            'data' => $array_tipo_documento_sig,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione tipo documento ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                                <div class="col-md-6">
                                    <?php
                                        echo $form->field($model, 'id_norma_iso')->widget(Select2::classname(), [
                                            'data' => $array_norma_iso,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione norma ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-3">
                                    <?php
										$array = [];
										foreach(Yii::$app->params['id_clasificacion_documento'] AS $key => $value){
											$array[$value] = $key;
										}

                                        echo $form->field($model, 'id_clasificacion')->widget(Select2::classname(), [
                                            'data' => $array,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione estado ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-3">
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
                                 <div class="col-md-3">
                                    <?php
                                        echo Html::label('Area').'<br/>';
                                        echo Select2::widget([
                                            'id' => 'id_area',
                                            'name' => 'id_area',
                                            'data' => $array_area,
                                            'value' => isset($array_asociacionarea)?$array_asociacionarea:[],
                                            'options' => [
                                                'multiple' => true, 
                                                'placeholder' => 'Seleccione ...',
                                                'class' => 'form-control requerido claseNCiudad'
                                            ],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>

                                <div class="col-md-3">
                                    <?php
                                        echo Html::label('Perfil').'<br/>';
                                        echo Select2::widget([
                                             'id' => 'id_perfil',
                                             'name' => 'id_perfil',
                                             'data' => $array_perfil,
                                             'value' => isset($array_asociacionperfil)?$array_asociacionperfil:[],
                                             'options' => [
                                                 'multiple' => true, 
                                                 'placeholder' => 'Seleccione ...',
                                                 'class' => 'form-control requerido claseNCiudad'
                                             ],
                                             'pluginOptions' => [
                                                 'allowClear' => true
                                             ],
                                         ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="col-md-12 clearfix"><label><?=$model->getAttributeLabel('descripcion')?></label></div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
										<?php
										// echo "<pre>";
										// print_r($model);
										?>
											<?=CKEditor::widget([ 
													'name' => 'descripcion',
													'id' => 'descripcion',
													'value' => $model->descripcion,
													'options'=>[
														'class' => $requerido
													],
													'preset' => 'custom',
													'clientOptions' => [
														'height' => 200, 
														'width' => '100%',
														'resize_enabled' => false,
														'resize_maxHeight' => '600',
														'toolbarGroups' => [
															['name' => 'clipboard', 'groups' => ['clipboard', 'undo' ]],
															['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup' ]],
															['name' => 'paragraph', 'groups' => ['list', 'indent', 'blocks', 'align', 'bidi' ]],
															['name' => 'colors'],
															'/', //es salto de linea
															['name' => 'styles'],
															['name' => 'insert', 'groups' => [ 'Table']],
															['name' => 'links'],
															['name' => 'editing', 'groups' => ['find', 'selection', 'spellchecker' ]],
															['name' => 'tools', 'groups' => [ 'Maximize', 'ShowBlocks']],
															['name' => 'document'],
															['name' => 'others'],
														],
													],
												]);
											?>
										</div>
                                    </div>  
                                </div>
                            </div>

							<div class = "col-md-12 col-xs-12"><br/></div>

                            <div class = "col-md-12">
                                <div class="col-md-12 clearfix">
									<label>Documentos</label>
									<small>
									<button 
										type="button" 
										id="masiva" 
										class="text-primary btn btn-xs btn-default" 
										title="" 
										onclick="crearPDF()" 
										data-placement="top" 
										data-toggle="tooltip" 
										data-html="true" 
										data-original-title="<label>Crear Documento PDF para subir</label>"
										style = "top: -5px;position: absolute;right: 15px;"
										>
										<i class="glyphicon glyphicon-file"></i> Crear Documento PDF
									</button>
									</small>
								</div>
                                <div class = "col-md-12">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                            <div class="col-md-5">
                                                <label><span>Nombre documento</span></label>

                                                <input type="text" id="documento1" name="documento1" placeholder="Nombre" class="form-control">
                                            </div>
                                            <div class="col-md-4"><br/>
                                                <?php
                                                    // Control display of widget elements
                                                    echo FileInput::widget([

                                                        'name' => 'documentos1',
                                                        'id' => 'documentos1',
                                                        'options'=>[
                                                            'enctype' => 'multipart/form-data',
                                                            'multiple'=>false,
                                                        ],
                                                        'language' => 'es',
                                                        'pluginOptions' => [
                                                            'maxFileSize'=> Yii::$app->params['maxFileSizeISO'],
                                                            'previewClass' => "bg-warning",
                                                            'showPreview' => false,
                                                            'showCaption' => true,
                                                            'showRemove' => true,
                                                            'showUpload' => false,
                                                            'cache' => false,
                                                            'browseClass' => 'btn btn-primary btn-block',
                                                            'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                                            'browseLabel' =>  'Examinar',
                                                            'initialPreviewAsData'=> true,
                                                            // // 'allowedFileTypes' => ["imagen"],
                                                            'allowedFileExtensions' => ["jpg", "png","jpeg","pdf","xls","xlsx","doc","docx","ppt","pptx","xlsm"],
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-3"><br/>
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fdocumento1',
                                                        'id' => 'fdocumento1',
                                                        // 'type' => DatePicker::TYPE_INPUT,
                                                        'value' => '',
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-12 clearfix"></div>
                                            <div class="col-md-5">
                                                <input type="text" id="documento2" name="documento2" placeholder="Nombre" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <?php
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'documentos2',
                                                        'id' => 'documentos2',
                                                        'options'=>[
                                                            'enctype' => 'multipart/form-data',
                                                            'multiple'=>false,
                                                        ],
                                                        'language' => 'es',
                                                        'pluginOptions' => [
                                                            'maxFileSize'=> Yii::$app->params['maxFileSizeISO'],
                                                            'previewClass' => "bg-warning",
                                                            'showPreview' => false,
                                                            'showCaption' => true,
                                                            'showRemove' => true,
                                                            'showUpload' => false,
                                                            'cache' => false,
                                                            'browseClass' => 'btn btn-primary btn-block',
                                                            'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                                            'browseLabel' =>  'Examinar',
                                                            'initialPreviewAsData'=> true,
                                                            // // 'allowedFileTypes' => ["imagen"],
                                                            'allowedFileExtensions' => ["jpg", "png","jpeg","pdf","xls","xlsx","doc","docx","ppt","pptx","xlsm"],
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-3">
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fdocumento2',
                                                        'id' => 'fdocumento2',
                                                        // 'type' => DatePicker::TYPE_INPUT,
                                                        'value' => '',
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-12 clearfix"></div>
                                            <div class="col-md-5">
                                                <input type="text" id="documento3" name="documento3" placeholder="Nombre" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <?php
                                                    // Control display of widget elements
                                                    echo FileInput::widget([
                                                        'name' => 'documentos3',
                                                        'id' => 'documentos3',
                                                        'options'=>[
                                                            'enctype' => 'multipart/form-data',
                                                            'multiple'=>false,
                                                        ],
                                                        'language' => 'es',
                                                        'pluginOptions' => [
                                                            'maxFileSize'=> Yii::$app->params['maxFileSizeISO'],
                                                            'previewClass' => "bg-warning",
                                                            'showPreview' => false,
                                                            'showCaption' => true,
                                                            'showRemove' => true,
                                                            'showUpload' => false,
                                                            'cache' => false,
                                                            'browseClass' => 'btn btn-primary btn-block',
                                                            'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ',
                                                            'browseLabel' =>  'Examinar',
                                                            'initialPreviewAsData'=> true,
                                                            // // 'allowedFileTypes' => ["imagen"],
                                                            'allowedFileExtensions' => ["jpg", "png","jpeg","pdf","xls","xlsx","doc","docx","ppt","pptx","xlsm"],
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-3">
                                                <?php
                                                    echo DatePicker::widget([
                                                        'name' => 'fdocumento3',
                                                        'id' => 'fdocumento3',
                                                        // 'type' => DatePicker::TYPE_INPUT,

                                                        'value' => '',
                                                        'options' => ['placeholder' => 'Fecha vencimiento'],
                                                        'language' => 'es',
                                                        'readonly' => true,
                                                        'pluginOptions' => [
                                                            'format' => 'yyyy-mm-dd',
                                                            'autoclose' => true,
                                                            'todayHighlight' => true,
                                                            'autoWidget' => true,
                                                            'startDate' => "0d",
                                                        ],
                                                        'pluginEvents' => [
                                                           "changeDate" => "function(e) {
                                                            }"
                                                        ]
                                                    ]);
                                                ?>
                                            </div>
                                            <div class="col-md-12 clearfix"><br/></div>
                                            <div class="col-md-12 table-responsive" style="overflow-x:auto;">
                                                <table id="lista_documentos" class="table table-bordered table-condensed table-striped table-hover">
                                                  <thead>
                                                    <tr>
                                                      <th scope="col" class="text-center">#</th>
                                                      <th scope="col"><label>Nombre</label></th>
                                                      <th scope="col" class="text-center" width="15%"><label>Fecha vencimiento</label></th>
                                                      <th scope="col" class="text-center" width="10%"></th>
                                                    </tr>
                                                  </thead>
                                                  <tbody>
                                                    <?php
                                                        $i=1;

// echo "<pre>";print_r($array_documento);

                                                        if(isset($array_documento)){
                                                            foreach ($array_documento as $key => $value) {
                                                                ?>
                                                                <tr id = "<?=$value['id_documento']?>">
                                                                    <th class="text-center"><?=$i++?></th>
                                                                    <td><?=$value['descripcion']?></td>
                                                                    <td class="text-center"><?=$value['fecha_vencimiento']?></td>
                                                                    <th class="text-center"><span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-remove text-danger" aria-hidden="true" onclick="quitar_documento(<?=$value['id_documento']?>)"></span> <span id = "<?=$value['id_documento']?>" class="glyphicon glyphicon-eye-open" aria-hidden="true" onclick="verdocumento('<?=$value['nombre']?>')"></span>
                                                                    </th>
                                                                </tr>
                                                                <?php
                                                            }
                                                            //'filterModel' => $searchModel,
                                                        }
                                                    ?>
                                                  </tbody>
                                                </table>
                                            </div>

                                        </div>
                                        <label class="nota">Se permiten archivos con formato de IMAGEN, PDF, EXCEL, WORD y de máximo <?=Yii::$app->params['maxFileSizeISO']?> B</label>
                                    </div>  
                                </div>
                            </div>

                            <div class = "col-md-12">
                                <div class="form-group col-md-12 text-right">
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

    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4>VER DOCUMENTO</h4>',
        'footer'=> '<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>',
        'id'=>'visor_archivo',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        ?>
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center">
        </div>
        <?php
    Modal::end();

	//Modal para crear documento
	Modal::begin([
		'header'=>'<h4><label>Crear archivo</labe></h4>',
		'footer'=> '
			<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
			<button type="button" class="btn btn-primary" onclick="DescargarPDF()" data-placement="top" data-toggle="tooltip" data-html="true" data-original-title="<label>Crear Documento PDF para subir</label>">
				Crear Documento PDF
			</button>
		',
		'id'=>'crearsubir_archivo',
		'size'=>'modal-lg',
		'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
	]);
		echo Html::label('Nombre documento', 'null');
		echo Html::textInput('nombreDocumentoPDF', null, ['id'=> 'nombreDocumentoPDF', 'class' => 'form-control', 'placeholder' => 'Digite nombre']);
		echo '<p></p>';

		echo CKEditor::widget([ 
			'name' => 'DocumentoPDF',
			'id' => 'DocumentoPDF',
			'value' => null,
			'options'=>[
				'class' => ''
			],
			'preset' => 'custom',
			'clientOptions' => [
				'height' => 200, 
				'width' => '100%',
				'resize_enabled' => false,
				'resize_maxHeight' => '600',
				'toolbarGroups' => [
					['name' => 'clipboard', 'groups' => ['clipboard', 'undo' ]],
					['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup' ]],
					['name' => 'paragraph', 'groups' => ['list', 'indent', 'blocks', 'align', 'bidi' ]],
					['name' => 'colors'],
					['name' => 'insert', 'groups' => [ 'Table']],
					'/', //es salto de linea
					['name' => 'styles'],
					['name' => 'links'],
					['name' => 'tools', 'groups' => [ 'Maximize', 'ShowBlocks']],
					['name' => 'editing', 'groups' => ['find', 'selection', 'spellchecker' ]],
					['name' => 'document', 'groups' => ['doctools', 'document']],
					// ['name' => 'others', 'groups' => ['others', 'about']],
				],
				'removeButtons' => 'Save,NewPage',
				// 'removePlugins' => 'elementspath',
			],
		]);
	Modal::end();
?>
<!-- jsPDF library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript">
	var titulo_msg = '<label>CREACIÓN DOCUMENTO EXTERNO</label>';
    $(function() {
        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

        //Recorre campos buscando validaciones modelo
        $("#enviar").hover(function() {
            $(".panel-body input, select").each(function() {
				$(".datepicker").datepicker("hide");
                $("#"+this.id).select();
                $("#"+this.id).blur();
                $(".datepicker").datepicker("hide");
            });
            $(this).focus();
        });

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
                if(!$('#id_area').val()){
                    datos_completos = 'N';
                    $('#id_area').select();$('#id_area').focus();$('#id_area').blur();
                }
                if(!$('#id_perfil').val()){
                    datos_completos = 'N';
                    $('#id_perfil').select();$('#id_perfil').focus();$('#id_perfil').blur();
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
                data['msg'] = '<label>La información digitada es incorrecta</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }


            var campos = ['1','2','3'];
            var datos_completos = 'S';
            $.each(campos, function(key, value) {
                if((!$('#documento'+value).val() && $('#documentos'+value).val()) || ($('#documento'+value).val() && !$('#documentos'+value).val())){
                    datos_completos = 'N';
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>El nombre y el archivo son obligatorios en los documentos que desea subir</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(titulo_msg, data);return false;
            }

            lista = '';
            $("#lista_documentos tbody tr").each(function(e){
                lista+= $(this).attr('id')+',';
            });

            $("#envio_documentos").val(lista);

            //validar que no haya un documento con el mismo documento
            $.ajax({
                url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=documentoexterno%2Frevisarexistentes'?>',
                type: 'post',
                async: false, 
                dataType: "json",
                data: {'identificacion': $("#documentoexterno-codigo").val(), 'edicion': '<?=$model->id_documento_externo?>'},
                success: function (resp) {
                    if(resp == 1){
                        data['success'] = 0;
                        data['msg'] = 'El documento externo que desea crear ya existe';  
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

            $btn.button('reset');

        });
    });

	$(document).on('hidden.bs.modal', function (event) {// alert('hidden 1')
		if ($('.modal:visible').length) {
			$('body').addClass('modal-open');
		}
	});

	$(document).on('show.bs.modal', '.modal', function (event) {// alert('show 1')
		var zIndex = 1040 + (10 * $('.modal:visible').length);
		$(this).css('z-index', zIndex);
		setTimeout(function() {
			$('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
		}, 0);
	});

    //recibe nombre documento
    function verdocumento(nombre){
        var url ='<?=Yii::$app->request->baseUrl?>'+'/uploads/documentossig/'+nombre;
        // $("#visor").remove();
        // $("#visor_pdf").remove();
		$("#bodyvisor_archivo").html('');

		var ext = nombre.split('.');
		// ahora obtenemos el ultimo valor despues el punto
		// obtenemos el length por si el archivo lleva nombre con mas de 2 puntos
		ext = ext[ext.length-1].toLowerCase();

		switch (ext) {
			case 'pdf':
				$("#bodyvisor_archivo").append('<embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>');
				$("#visor_pdf").attr("src", url);
				break;
			case 'png': case 'jpg': case 'gif': case 'tiff':
				$("#bodyvisor_archivo").append('<img id="visor" name="visor" style="height: 100%; width: 100%">');
				$("#visor").attr("src", url);
				break;
			default:
				$("#bodyvisor_archivo").append('<embed id="visor_pdf" type="application/pdf" style="height: 1px; width: 1%"/>');
				$("#bodyvisor_archivo").append('<div class="alert alert-success"><h2><span class="glyphicon glyphicon-download"></span>&nbsp<label>El archivo fue descargado.</label></h2></div>');
				
				$("#bodyvisor_archivo").append('<label><em><u><a href = "'+url+'" class="text-danger">Si el archivo no se descargo dar click acá</a></u></label></em>');
				$("#visor_pdf").attr("src", url);
			break;
		}

        $("#visor_archivo").modal('show');
    }

    var id_borrar = '';
    function quitar_documento(id_fila){
        id_borrar = id_fila;
        lanzaConfirmacion('<label>Eliminación documentos</label>','<label>Realmente desea eliminar este documento</label>', 'eliminar_documento()');
    }

    function eliminar_documento(){
        $("#lista_documentos tbody #"+id_borrar).remove();
        id_borrar = '';
        $('#myModal').modal('hide');
    }

	function crearPDF(){
		$('#crearsubir_archivo').modal('show');
	}

	function DescargarPDF(){
		var data = [];
		if(!$('#nombreDocumentoPDF').val()){
			data['success'] = 0;
			data['msg'] = '<label>Digite el nombre con el cual desea guardar el documento</label>';
			lanzaRespuesta(titulo_msg, data);return false;
		}

		//validacion para solo letras y numeros
		var patronNumero = /^[A-Za-z0-9]+$/;
		if(!patronNumero.test($('#nombreDocumentoPDF').val())){
			data['success'] = 0;
			data['msg'] = '<label>El nombre del documento no debe tener caracteres especiales</label>';
			lanzaRespuesta(titulo_msg, data);return false;
		}

		if(!$('#DocumentoPDF').val().trim()){
			data['success'] = 0;
			data['msg'] = '<label>Digite la información que tendra el documento</label>';
			lanzaRespuesta(titulo_msg, data);return false;
		}

		var nombre_archivo = $('#nombreDocumentoPDF').val()+'.pdf';
		var doc = new jsPDF();
		var elementHTML = $('#DocumentoPDF').val();
		var specialElementHandlers = {
			'#elementH': function (element, renderer) {
				return true;
			}
		};
		doc.fromHTML(elementHTML, 15, 15, {
			'width': 170,
			'elementHandlers': specialElementHandlers
		});

		doc.setFontSize(7);// optional
		doc.text(150,295, 'Creado en ADMINISTREMOS - <?=date('Y-m-d H:i:s')?>');

		// Save the PDF
		doc.save(nombre_archivo);
		$('#nombreDocumentoPDF').val('');
		$('#DocumentoPDF').val('');
	}
</script>
