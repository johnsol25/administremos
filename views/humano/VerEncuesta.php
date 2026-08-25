<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use app\models\EmpleadoRestriccion;
use yii\widgets\DetailView;
                             

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista _formulario_prueba");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($id_form);die;
if(!isset($permisos[1])){
    exit("Acción no permitida");
}

?>
<style type="text/css">

</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo)?></label></h4></div>
                <div class="panel-body">
                    <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['humano/listapruebas','id_form'=>$id_form], ['class' => 'btn btn-default']) ?>

                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="col-md-12">
                        <?php $form = ActiveForm::begin([
                            'options'=>['id'=>'formulario_prueba','enctype'=>'multipart/form-data'],
                             // important
                        ]); ?>
                            <div class= "hide">
                                <input type="hidden" id="id" name="id" value = "<?=$model->id_prueba?>">
                                <input type="hidden" id="id_tipo_prueba" name="id_tipo_prueba" value = "<?=$id_tipo_prueba?>">
                                <input type = "hidden" id = "id_form" name = "id_form" value = "<?=[$id_form][0]?>">
                            </div>
                            <div class = "col-md-12">
                                <div class="col-lg-12" style="overflow-x:auto;">
                                    <table id="Ttareas" class="table table-bordered">
                                        <tr>
                                          <td width="20%">
                                            <img class = "logoSigman" src="<?=Yii::$app->request->baseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa?>" alt="<?=Yii::$app->user->identity->empresa?>" style = "height: 50px">
                                          </td>
                                          <td colspan="2"><h4>&nbsp;&nbsp;&nbsp;<?=Yii::$app->user->identity->empresa?></h4></td>
                                          
                                        </tr>


                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="col-md-1">
                                    <?php 
                                        echo Html::label($model->getAttributeLabel('codigo')).'<br/>';
                                        echo Html::label($model['codigo'], 'tipo_prueba', ['id' => 'tipo_prueba', 'name' => 'tipo_prueba', 'class' => 'form-control']);
                                    ?>
                                </div>
                                <div class="col-md-11">
                                    <?php 
                                        echo Html::label($model->getAttributeLabel('tipo_prueba')).'<br/>';
                                        echo Html::label($model['tipo_prueba'], 'tipo_prueba', ['id' => 'tipo_prueba', 'name' => 'tipo_prueba', 'class' => 'form-control']);
                                    ?>
                                </div>
                            </div>
                            <div class = "col-md-12"><hr/></div>

                            <div class="col-md-12">
                                <div class="col-md-3">
                                    <?php
                                        $foto = Yii::$app->request->BaseUrl.'/img/application/sinfoto.png';
                                        if(!empty($Evaluado['foto'])){
                                            $foto = Yii::$app->request->BaseUrl.'/uploads/empleados/'.$Evaluado['foto'];
                                        }
                                    ?>
                                    <?= DetailView::widget([
                                        'model' => $Evaluado,
                                        'template' => "<tr><th width='35%'>{label}</th></tr><tr><th id = {label}>{value}</th></tr>",
                                        'attributes' => [
                                            [
                                               'attribute'=>'FOTO',
                                               'value'=> $foto,
                                               'format' => ['image',['height'=>'300px']],
                                            ],
                                        ],
                                    ]) ?>
                                </div>
                                <div class="col-md-9"> 

                                    <div class="col-md-12">
                                        <div class="col-md-12">
                                            <?php
                                                echo Html::label('Nombre persona evaluada').'<br/>';
                                                echo Html::label($Evaluado['nombre'].' '.$Evaluado['apellido'], 'nombre_evaluado', ['id' => 'nombre_evaluado', 'name' => 'nombre_evaluado', 'class' => 'form-control']);
                                            ?>
                                        </div>
                                    </div>
                                    <div class = "col-md-12">
                                        <div class="col-md-6">
                                            <?php
                                                echo Html::label('CC').'<br/>';
                                                echo Html::label($Evaluado['nro_identificacion'], 'identificacion', ['id' => 'identificacion', 'name' => 'identificacion', 'class' => 'form-control']);
                                            ?>
                                        </div>
                                        <div class="col-md-6">
                                            <?php
                                                echo Html::label('Fecha realización de la prueba').'<br/>';
                                                echo Html::label($model['fecha_realizacion'], 'fecha_realizacion', ['id' => 'fecha_realizacion', 'name' => 'fecha_realizacion', 'class' => 'form-control']);
                                            ?>
                                        </div>          
                                    </div>
                                    <div class="col-md-12">   
                                        <div class="col-md-6">
                                            <?php 
                                                echo Html::label('Empresa').'<br/>';
                                                echo Html::label($Evaluado->grupoTrabajo->nombre, 'grupo_trabajo', ['id' => 'grupo_trabajo', 'name' => 'grupo_trabajo', 'class' => 'form-control']);
                                            ?>
                                        </div>    
                                        <div class="col-md-6">
                                            <?php
                                                echo Html::label('Fecha vencimiento').'<br/>';
                                                echo Html::label($Documentos['fecha_vencimiento'], 'fecha_vencimiento_lic', ['id' => 'fecha_vencimiento_lic', 'name' => 'fecha_vencimiento_lic', 'class' => 'form-control']);
                                            ?>
                                        </div> 
                                    </div>
                                    <div class = "col-md-12">
                                        <div class="col-md-6">
                                            <?php
                                                echo Html::label('Categoría licencia').'<br/>';
                                                echo Html::label($Evaluado->categoriaLicencia->nombre, 'categoria', ['id' => 'id_categoria_licencia', 'name' => 'id_categoria_licencia', 'class' => 'form-control']);
                                            ?>
                                        </div> 
                                        <div class="col-md-6">
                                            <?php
                                                echo Html::label('No. licencia').'<br/>';
                                                echo Html::label($Evaluado['nro_identificacion'], 'nolicencia', ['id' => 'nolicencia', 'name' => 'nolicencia', 'class' => 'form-control']);
                                            ?>
                                        </div>               
                                    </div>
                                    <div class = "col-md-12">
                                        <div class="col-md-12">
                                            <?php
                                                echo Html::label('Restricción').'<br/>';
                                                foreach ($array_asociacionrestriccion as $key => $value) {
                                                    echo Html::label($value, 'id_restriccion', ['id' => 'id_restriccion', 'name' => 'id_restriccion', 'class' => 'form-control']);
                                                }
                                            ?>
                                        </div>                                  
                                    </div>
                                </div>
                            </div>

                            <div class = "col-md-12"><hr/></div>
<?php
// echo "<pre>tematicas : ";print_r($tematicas);
// echo "<pre>formulario_respondido : ";print_r($formulario_respondido);
// echo "<pre>campos : ";print_r($campos);
?>
							<div class="col-md-12 col-xs-12"> 
                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane active " id="home"><br>
										<?php if($tematicas){ ?>
											<?php foreach($tematicas AS $id_tematica => $data){?>
													<div class="panel panel-default">
														<div class="panel-heading" role="tab" id="heading<?=$id_tematica?>">
															<h4 class="panel-title">
																<span ><?='<label><b>TEMÁTICA: '.$data['nombre'].'</b></label>';?></span>
															</h4>
														</div>

														<div class="panel-body">
															<?php
																$cell_bootstrap = 6;
																foreach($campos AS $id_datacampos => $datacampos){
																	if($id_tematica == $datacampos['id_tematica']){
																		?>
																			<div class="col-md-<?=$cell_bootstrap?> col-xs-12">
																				<div class="panel panel-success opciones-item">
																					<div class="panel-heading col-md-12 col-xs-12">
																						<div class="form-check">
																							<?='<label class="" for="Check"><h6><b>PREGUNTA: </b>'.$datacampos['nombre'].'</h6></label>';?>
																						</div>
																					</div>

																					<div class="panel-body">
																						<div class="col-md-12 col-xs-12">
																							<?php
																								echo "<br><label>Respuesta: <em> ".str_replace('||', ', ', $campos[$id_datacampos]['valor']).'</em></label>';
																							?>
																						</div>
																					</div>
																				</div>
																				
																			</div>
																		<?php
																	}
																}
															?>
														</div>
													</div>
											<?php } ?>
										<?php } ?>
                                    </div>
                                </div>
							</div>

                            <div class = "col-md-12"><hr/></div>
                            <div class="col-md-12">
                                <table width="100%">
                                    <tr>
                                        <td width="50%" style="text-align: center;">
                                            <br/><br/><br/><br/>
                                            <img src="data:image/png;base64,<?=$Evaluador['firma']?>" class="imagen" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA EVALUADOR">
                                            <hr id="lineaFirma">
                                            <b>FIRMA ENCUESTADOR</b>
                                        </td>
                                        <td width="50%" style="text-align: center;">
                                            <br/><br/><br/><br/>
                                            <img src="data:image/png;base64,<?=$Evaluado['firma']?>" class="imagen" style = "max-width: 450px;max-height: 400px;min-width: 100px;min-height: 50px; border: #ccc dotted 2px !important;" alt="FIRMA EVALUADO">
											<hr id="lineaFirma">
                                            <b>FIRMA ENCUESTADO</b>
                                        </td>
                                    </tr>
                                </table>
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
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();
?>

<script type="text/javascript">
var titulo_msg = '<label><?= $Definicion_prueba ?></label>';
$(function() {
    console.log($('#nolicencia').html());
    console.log($('#fecha_vencimiento_lic').html());
    if(!$('#fecha_vencimiento_lic').html()){
        $('#nolicencia').html('');
    }
});

function verdocumento(nombre){
    console.log(nombre);
    var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/pruebas_desempeno/'+nombre;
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

</script>