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
if(!isset($permisos[2]) && !isset($permisos[3])){
    exit("Acción no permitida");
}


?>
<style type="text/css">
    #titulo .logoSigman{
        width: 200px;
        height: 70px;
        background: #FFFFFF;
        border-radius: 2px;
        position: relative;
        top: 4px;
        padding: 1px 1px;
    }


    .image{
        display: block !important;
        position: absolute;
        top: -13px;
    }

    label.form-control {    
        background: transparent;
    }
    /*.form-control{
        border: none;
    }*/

    th {
        text-align: CENTER;
    }
    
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
                                <?= $form->field($model, 'tipo_prueba')->textInput(['value' => $Definicion_prueba]) ?>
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
                                        echo Html::label('Consecutivo').'<br/>';
                                        echo Html::label($model['codigo'], 'tipo_prueba', ['id' => 'tipo_prueba', 'name' => 'tipo_prueba', 'class' => 'form-control']);
                                    ?>
                                </div>
                                <div class="col-md-11">
                                    <?php
                                        echo $form->field($model, 'id_tipo_prueba')->widget(Select2::classname(), [
                                            'data' => $array_pruebas,
                                            'language' => 'es',
                                            'options' => ['placeholder' => 'Seleccione Prueba ...'],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                            'pluginEvents' => [
                                               "select2:select" => "function() {
                                                    Tipoprueba(this.value);                                              
                                                }",
                                               "select2:unselect" => "function() {

                                                }"
                                            ] 
                                        ]);
                                    ?>
                                    <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                                </div>
                            </div>
                            <div class = "col-md-12"><hr/></div>

                            <div class="col-md-12">
                                <div class="col-md-3">
                                    <?php
                                        $foto = Yii::$app->request->BaseUrl.'/uploads/empleados/sinfoto.jpeg';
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
                            <?php  if($tematicas){ ?>
                                <div class="col-md-12"> 
                                    <?php
                                        // $tabla='';
                                        $tabla= '<center><table width= "100%" border=1 cellspacing="0" cellpadding="0">';

                                        foreach ($tematicas as $key => $value) {//echo "<pre>";echo$id_empresa;print_r($value);
                                            $subtotal_peso_factor=0;
                                            $subtotal_evaluacion=0;
                                            $subtotal_calificacion=0;
                                            $tabla.= '<tr>
                                                        <th colspan="6" >'.$value[nombre].'</th>
                                                      </tr>';
                                            $tabla.= '
                                                  <tr>
                                                    <th width="30%" >ITEM A EVALUAR</th>
                                                    <th width="3%">RESPUESTA</th>
                                                    <th width="20%" >OBSERVACIÓN</th>
                                                    <th width="10%">PESO EN EL FACTOR</th>
                                                    <th width="15%">EVALUACIÓN</th>
                                                    <th width="20%">CALIFICACIÓN</th>
                                                  </tr>';
                                            foreach ($campos as $key1 => $campo) {
                                                if($key == $campo['id_tematica']){
                                                     $subtotal_peso_factor= $subtotal_peso_factor+$campo['peso'];
                                                     $subtotal_evaluacion= $subtotal_evaluacion+$campo['calificacion'];
                                                     $porcentaje_respuesta=$value['peso_tematica']*$campo['calificacion']/100;

                                                     // $calificacion_obtenida*100/$calificacion_tematica;;

                                                    $tabla.= '<tr>
                                                                <td>'.$campo['nombre'].'</td>
                                                                <td align="center">'.$campo['valor'].'</td>
                                                                <td>'.$campo['observacion'].'</td>
                                                                <td align="center">'.$campo['peso'].'</td>
                                                                <td align="center">'.$campo['calificacion'].'</td>
                                                                <td align="center">'.$porcentaje_respuesta.'</td>
                                                            </tr>';
                                                }
                                            }
                                            $tabla.= '<tr>
                                                        <th colspan="3" align="center"> SUBTOTAL </th>
                                                        <th align="center">'.$subtotal_peso_factor.'</th>
                                                        <th align="center">'.$subtotal_evaluacion.'</th>
                                                        <th align="center">'.$value['Total_tematica'].'</th>
                                                    </tr>';
                                        }
                                        $tabla.='</table>';
                                        echo $tabla;

                                        ?><div class = "col-md-12"><br/></div><?php
                                        $tabla = '<center><table width= "100%" border=1 cellspacing="0" cellpadding="0">';
                                        $tabla.= '
                                                  <tr>
                                                    <th width="50%" >ASPECTOS DE LA EVALUACIÓN</th>
                                                    <th width="15%">PESO PONDERADO</th>
                                                    <th width="10%">PUNTAJE</th>
                                                  </tr>';

                                        $Total_tematica=0;
                                        foreach ($tematicas as $key => $value){
                                            $Total_tematica=$Total_tematica+$value['Total_tematica'];
                                            $tabla.= '<tr>
                                                <td >'.$value['nombre'].'  </td>
                                                <td align="center" >'.$value['peso_tematica'].' %</td>
                                                <td align="center">'.$value['Total_tematica'].'</td>
                                            </tr>';
                                        }

                                        $tabla.= '<tr>
                                                <th align="center">PUNTAJE TOTAL </th>
                                                <th align="center"> 100 </th>
                                                <th align="center">'.$Total_tematica.'</th>
                                            </tr>';

                                        $tabla.='</table>';
                                        echo $tabla;
                                    ?>
                                </div>
                            <?php }else{ ?>
                                <div class="col-md-12 text-center" >
                                    <div class="col-md-12">
                                        <td >
                                            <?php
                                            echo Html::label('Prueba cargada').'<br/>';

                                            $nombre = $array_documento[100][0]['nombre'];
                                            // echo "<pre>";print_r($nombre);

                                            if(file_exists(realpath(dirname(__FILE__)).'/../../web/uploads/pruebas_desempeno/'.$nombre)){
                                                if(pathinfo($nombre, PATHINFO_EXTENSION) <> 'pdf'){
                                                    echo '<img style="width: 80%; size: 500px" src="'.Yii::$app->request->BaseUrl.'/uploads/pruebas_desempeno/'.$nombre.'"><hr>';
                                                }else{
                                                    echo "<h5><span class='label label-warning'>NOTA: SI VA A IMPRIMIR LA ORDEN. ÉSTE SOPORTE SE DEBE IMPRIMIR DESDE ACA EN EL ICONO <span class='glyphicon glyphicon-download-alt'></span></span></h5>";
                                                    echo '<embed id="visor_pdf" type="application/pdf"  src="'.Yii::$app->request->BaseUrl.'/uploads/pruebas_desempeno/'.$nombre.'" style="height: 450px; width: 100%"/><hr>';
                                                }
                                            }

                                            ?>
                                            
                                            
                                      </td>
                                    </div>
                                </div>

                            <?php } ?>

                            <div class = "col-md-12"><hr/></div>

                            <div class="col-md-12">
                                <div class="col-md-1">
                                    <?php 
                                        echo Html::label('CALIFICACIÓN').'<br/>';
                                        echo Html::label($model['calificacion'], 'calificacion', ['id' => 'calificacion', 'name' => 'calificacion', 'class' => 'form-control']);
                                    ?>
                                </div>
                                <div class="col-md-4">
                                    <?php 
                                        echo Html::label('ESTADO').'<br/>';
                                        echo Html::label($model['estado_prueba'], 'estado_prueba', ['id' => 'estado_prueba', 'name' => 'estado_prueba', 'class' => 'form-control']);
                                    ?>
                                </div>
                                <div class="col-md-7">
                                    <?php
                                        echo Html::label('Nombre evaluador').'<br/>';
                                        echo Html::label($Evaluador['nro_identificacion'].' - '.$Evaluador['nombre'].' '.$Evaluador['apellido'], 'CC - Nombre del evaluador', ['id' => 'nombre_evaluador', 'name' => 'nombre_evaluador', 'class' => 'form-control']);
                                    ?>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="col-md-12">
                                <?php 
                                    echo Html::label('OBSERVACIÓN').'<br/>';
                                    echo Html::label($model['observacion'], 'observacion', ['id' => 'observacion', 'name' => 'observacion', 'class' => 'form-control']);
                                ?>
                                <div class="col-md-12">
                            </div>          


                            <div class = "col-md-12"><hr/></div>
                            <div class="col-md-12">
                                ( El evaluador anotará lo observado en relación con la conducta asumida por el aspirante, frente a las diversas situaciones que se presentan en el tránsito, como impulsibidad, agresividad, serenidad o tolerancia AL IGUAL QUE TODOS LOS ASPECTOS QUE CONSIDERE RELEVANTES EN RELACIÓN CON LA PUNTUACIÓN OBTENIDA) 
                            </div> 




                            <div class = "col-md-12"><hr/></div>
                            <div class="col-md-12">
                                <table width="100%">
                                    <tr>
                                        <td width="50%" style="text-align: center;">
                                            <br/><br/><br/><br/>
                                            <img src="<?=$Evaluador['firma']?>" class="imagen">
                                            <hr id="lineaFirma">
                                            <b>FIRMA EVALUADOR</b>
                                        </td>
                                        <td width="50%" style="text-align: center;">
                                            <br/><br/><br/><br/>
                                            <img src="<?=$Evaluado['firma']?>" class="imagen">
                                            <hr id="lineaFirma">
                                            <b>FIRMA EVALUADO</b>
                                        </td>
                                    </tr>
                                </table>
                            </div>  

                            <div class = "col-md-12">
                                <div class="form-group col-md-12 text-right">
                                    <?= Html::submitButton('Guardar cambios', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>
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
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();
?>

<script type="text/javascript">
var array_pruebas = <?php echo json_encode($array_pruebas); ?>;
var titulo_msg = '<label><?= $Definicion_prueba ?></label>';
$(function() {
    console.log($('#nolicencia').html());
    console.log($('#fecha_vencimiento_lic').html());
    if(!$('#fecha_vencimiento_lic').html()){
        $('#nolicencia').html('');
    }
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
            data['msg'] = 'Falta campos por llenar que son obligatorios';          
            event.preventDefault();
            $btn.button('reset');
            $('#loading').addClass('hide');
            lanzaRespuesta('<label>Edición tipo prueba</label>', data);return false;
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

        $btn.button('reset');
    });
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

function Tipoprueba(obj){
    $('#prueba-tipo_prueba').val(array_pruebas[obj]);
}

</script>