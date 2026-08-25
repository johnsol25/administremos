<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\widgets\FileInput;

//exit("FIN");
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Buscador fuec");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}
$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];


$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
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

    label{
         height: auto !important;
    }
</style>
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
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>
    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">

                    <p>
                        <?php
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear FUEC', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>

                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA DE FUEC</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=fuec%2Flista']); ?>
                                <br/>
                                    <input type="text" id="id_form" name="id_form" class="hidden" value=<?=$id_form?>>
                                 
                                <div class="col-md-3"><label><b>Contratante</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_contratante',
                                            'name' => 'id_contratante',
                                            'data' => $array_contratante,
                                            'value' => (isset($data['id_contratante']))?$data['id_contratante']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione contratante...',
                                                'class' => 'requerido ',
                                                'data-id' => 'evaluado',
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

                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-3"><label><b>Placa</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_activo',
                                            'name' => 'id_activo',
                                            'data' => $array_vehiculo,
                                            'value' => (isset($data['id_activo']))?$data['id_activo']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione vehículo...',
                                                'class' => 'requerido ',
                                                'data-id' => 'evaluador',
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


                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-3"><label><b>Responsable del fuec</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_responsable',
                                            'name' => 'id_responsable',
                                            'data' => $array_responsable_fuec,
                                            'value' => (isset($data['id_responsable']))?$data['id_responsable']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione responsable...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Grupo trabajo',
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

                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-3"><label><b>Nro. Contrato</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_contrato',
                                            'name' => 'id_contrato',
                                            'data' => $array_contrato,
                                            'value' => (isset($data['id_contrato']))?$data['id_contrato']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione contrato...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Tipo prueba',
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

                                <div class="col-md-12 clearfix"><hr/></div>
                                <div class="text-right col-md-12">
                                    <button id="Enviar" type="submit" class="btn btn-primary">Realizar busqueda</button>
                                </div><br/>
                            <?php ActiveForm::end();?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">

</script>