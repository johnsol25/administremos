<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Empleado */
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-empleado-comportamiento");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo"<pre>";print_r($array_documento);die;
// echo "<pre>";print_r($permisos);die;
Yii::$app->params['array_documento'] = $array_documento;
// echo"<pre>";print_r(Yii::$app->params['array_documento']);die;

Yii::$app->params['perfil'] = ['usuario' => '-', 'perfil' => '-'];
foreach ($perfiles as $key => $value) {
    if(isset($value['id_usuario'])){
        Yii::$app->params['perfil']['usuario'] = $value['id_usuario'];
        Yii::$app->params['perfil']['perfil'] = $value['nombre'];
    }
}

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

</style>

<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <hr class="colorgraph">
        <div class="col-md-11">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><?= Html::encode($modulo) ?></h4></div>
                <div class="panel-body">
                    <p>
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear empleado', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_empleado], ['class' => 'btn btn-default']);
                            }
                        ?>
                       <?= Html::a('<span class="glyphicon glyphicon-download" aria-hidden="true"></span> Descargar hoja de vida', 
                            ['pdfhojavida'], 
                            [
                                'title' => 'Descargar hoja de vida',
                                'data-method' => 'POST',
                                'data-params' => ['id_empleado' => $model->id_empleado],
                                'data-pjax' => '0',
                                'class' => 'btn btn-default'
                            ]);?>
                    </p>
                    <p>
                    <?= DetailView::widget([
                        'model' => $model,
                        'template' => "<tr><th width='35%'>{label}</th><td>{value}</td></tr>",
                        'attributes' => [
                            [
                               'attribute'=>'Foto',
                               'value'=> Yii::$app->request->baseUrl.'/uploads/empleados/'.$model->foto,
                               'format' => ['image',['height'=>'100px']],
                            ],
                            'codigo',
                            'nro_identificacion',
                            [
                                'attribute'  => 'tipo_identificacion',
                                'value' => Yii::$app->params['array_tipo_documento'][$model->tipo_identificacion],
                            ],
                            'nombre',
                            'apellido',
                            [
                                'attribute'  => 'Cargo',
                                'value' => $cargo,
                            ],
                            [
                                'attribute'  => 'Oficio',
                                'value' => $oficio,
                            ],
                            [
                                'attribute'  => 'id_genero',
                                'value' => $array_genero[$model->id_genero],
                            ],
                            'fecha_nacimiento',
                            'celular',
                            [
                                'attribute'  => 'telefono',
                                'value' => empty($model->telefono)  ?  '': $model->telefono,
                            ],
                            [
                                'attribute'  => 'direccion',
                                'value' => empty($model->direccion) ?  ' - ': $model->direccion,
                            ],
                            [
                                'attribute'  => 'correo_electronico',
                                'value' => empty($model->correo_electronico) ?  ' - ': $model->correo_electronico,
                            ],
                            [
                                'attribute'  => 'id_tipo_contrato',
                                'value' => $array_tipo_contrato[$model->id_tipo_contrato],
                            ],
                            [
                                'attribute'  => 'id_grupo_trabajo',
                                'value' => $array_grupo_trabajo[$model->id_grupo_trabajo],
                            ],
                            [
                                'attribute'  => 'fecha_ingreso',
                                'value' => empty($model->fecha_ingreso) ?  ' - ': $model->fecha_ingreso,
                            ],
                            [
                                'attribute'  => 'fecha_retiro',
                                'value' => empty($model->fecha_retiro) ?  ' - ': $model->fecha_retiro,
                            ],
                            [
                                'attribute'  => 'anios_experiencia_conduccion',
                                'value' => empty($model->anios_experiencia_conduccion)  ?  '': $model->anios_experiencia_conduccion,
                            ],
                            [
                                'attribute'  => 'activate',
                                'value' => $model->activate === 1  ?  'Activo': 'Inactivo',
                            ],
                            [
                                'attribute'  => 'id_categoria_licencia',
                                'value' => isset($array_categoria_licencia[$model->id_categoria_licencia])?$array_categoria_licencia[$model->id_categoria_licencia]:'-',
                            ],
                            [
                                'label'  => 'Licencia conducción',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(isset(Yii::$app->params['array_documento'][1][0]['nombre'])){
                                        return '<table width="100%" id="" class= "table-condensed table-hover">
                                            <tr><th width="30%">Soporte</th>
                                            <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(1)"></span>
                                            </th></tr>
                                            <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][1][0]['fecha_vencimiento'].'</td></tr>
                                        </table>';
                                    }else{
                                        return ' - ';
                                    }  
                                },       
                            ],
                            [
                                'label'  => 'Exámen téorico ingreso',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(isset(Yii::$app->params['array_documento'][2][0]['nombre'])){
                                        return '<table width="100%" id="" class= "table-condensed table-hover">
                                            <tr><th width="30%">Soporte</th>
                                            <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(2)"></span>
                                            </th></tr>
                                            <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][2][0]['fecha_vencimiento'].'</td></tr>
                                        </table>';
                                    }else{
                                        return ' - ';
                                    }
                                },       
                            ],
                            [
                                'label'  => 'Exámen práctico ingreso',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(isset(Yii::$app->params['array_documento'][3][0]['nombre'])){
                                        return '<table width="100%" id="" class= "table-condensed table-hover">
                                            <tr><th width="30%">Soporte</th>
                                            <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(3)"></span>
                                            </th></tr>
                                            <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][3][0]['fecha_vencimiento'].'</td></tr>
                                        </table>';
                                    }else{
                                        return ' - ';
                                    } 
                                },       
                            ],
                            [
                                'label'  => 'Exámenes médicos ingreso',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(isset(Yii::$app->params['array_documento'][4][0]['nombre'])){
                                        return '<table width="100%" id="" class= "table-condensed table-hover">
                                            <tr><th width="30%">Soporte</th>
                                            <th class = "text-right"><span id="btn-licencia" class="glyphicon glyphicon-eye-open" aria-hidden="true" title="Ver archivo" onclick="verdocumento(4)"></span>
                                            </th></tr>
                                            <tr><th width="30%">Fecha vencimiento</th><td class = "text-right">'.Yii::$app->params['array_documento'][4][0]['fecha_vencimiento'].'</td></tr>
                                        </table>';
                                    }else{
                                        return ' - ';
                                    }  
                                },       
                            ],	
                            [
                                'attribute'  => 'acciones_seguridad_vial',
                                'value' => empty($model->acciones_seguridad_vial) ?  ' - ': $model->acciones_seguridad_vial,
                            ],
                            [
                                'label'  => 'Capacitaciones',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return '<table width="100%" id="lista_capacitaciones" class= "table-condensed table-hover"><tr><th>Descripción</th><th width="5%"></th></tr></table>'; 
                                }
                            ],
                            [
                                'label'  => 'Sanciones',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return '<table width="100%" id="lista_sanciones" class= "table-condensed table-hover"><tr><th>Descripción</th><th width="5%"></th></tr></table>'; 
                                }
                            ],
                            [
                                'label'  => 'Otros Documentos',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return '<table width="100%" id="lista_documentos" class= "table-condensed table-hover"><tr><th>Descripción</th><th width="5%"></th></tr></table>'; 
                                }
                            ],
                            [
                                'label'  => 'Hoja de vida',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(isset(Yii::$app->params['array_documento'][7][0]['nombre'])){
                                        return '<img src ="'.Yii::$app->request->baseUrl.'/img/application/pdf.png'.'" style="width:40px;height:50px;cursor:pointer" title="Dar click para ver" onclick="verdocumento(7)">';   
                                    }else{
                                        return ' - ';
                                    }
                                },       
                            ],
                            [
                                'label'  => 'Usuario',
                                'format' => 'raw',
                                'value' => function ($model) {
   
                                        return Yii::$app->params['perfil']['usuario'];

                                },       
                            ],
                            [
                                'label'  => 'Perfil',
                                'format' => 'raw',
                                'value' => function ($model) {
   
                                        return Yii::$app->params['perfil']['perfil'];

                                },       
                            ],
















                        ],
                    ]) ?>

                </div>
            </div>
        </div>
   
        <div class="col-md-1 text-center">
            <?= $objetos->MenuModulos($array_modulos);?>
        </div>
    </div>
</div>
<?php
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
var array_documentos = <?php echo json_encode($array_documento)?>;
$(function() {
    //Cargar capacitaciones creadas
    if(array_documentos[5]){
        $.each(array_documentos[5], function(key, value) {
            nombre = "'"+value['nombre']+"'";
            cadena = "<td>"+value['descripcion']+"</td>";
            cadena+='<th><span class="glyphicon glyphicon-eye-open" onclick="verlistados('+nombre+')"></span></th>';
            $("#lista_capacitaciones").append("<tr>"+cadena+"</tr>");
        });
    }

    // //Cargar sanciones creadas
    if(array_documentos[6]){
        $.each(array_documentos[6], function(key, value) {
            nombre = "'"+value['nombre']+"'";
            cadena = "<td>"+value['descripcion']+"</td>";
            cadena+='<th><span class="glyphicon glyphicon-eye-open" onclick="verlistados('+nombre+')"></span></th>';
            $("#lista_sanciones").append("<tr>"+cadena+"</tr>");
        });
    }

    //Cargar documentos cargados
    if(array_documentos[9]){
        $.each(array_documentos[9], function(key, value) {
            nombre = "'"+value['nombre']+"'";
            cadena = "<td>"+value['descripcion']+"</td>";
            cadena+='<th><span class="glyphicon glyphicon-eye-open" onclick="verlistados('+nombre+')"></span></th>';
            $("#lista_documentos").append("<tr>"+cadena+"</tr>");
        });
    }
});

//recibe nombre documento
function verlistados(nombre){
    var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/empleados/'+nombre;
    $("#visor").error(function() {
       $("#visor").hide();
       $("#visor_pdf").show();
       $("#visor_pdf").attr("src",src);
    }).attr("src", src);
    $("#visor").show();
    $("#visor_pdf").hide();
    $("#visor_archivo").modal('show');
}

//recibe tipo de documento
function verdocumento(id){
    var src ='<?=Yii::$app->request->baseUrl?>'+'/uploads/empleados/'+array_documentos[id][0]['nombre'];
    $("#visor").error(function() {
       $("#visor").hide();
       $("#visor_pdf").show();
       $("#visor_pdf").attr("src",src);
    }).attr("src", src);
    $("#visor").show();
    $("#visor_pdf").hide();
    $("#visor_archivo").modal('show');
}
</script>