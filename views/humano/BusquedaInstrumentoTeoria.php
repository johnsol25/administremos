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
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda_Instrumento_Teoría-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}
//echo "<pre>";print_r($id_modulo);die;
$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];


$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($datos);die;
// die;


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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Instrumento', ['crearinstrumentosteoria'], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA DE INSTRUMENTOS</label></div>
                        <div class="panel-body">
                            <?php ActiveForm::begin(['action' =>'index.php?r=humano%2Flistainstrumentosteoria', 'id' => '', 'method' => 'post',]); ?>
                                <br/>

                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>
                                <div class="col-md-3"><label><b>Tarea</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_tarea_teorica',
                                            'name' => 'id_tarea_teorica',
                                            'data' => $array_tarea_teorica,
                                            'value' => (isset($data['id_tarea_teorica']))?$data['id_tarea_teorica']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Tarea ...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Tarea_Teorica',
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
                                <div class="col-md-3"><label><b>Cargo</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_cargo',
                                            'name' => 'id_cargo',
                                            'data' => $array_cargo,
                                            'value' => (isset($data['id_cargo']))?$data['id_cargo']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Cargo ...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Cargo',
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
                                <div class="col-md-3"><label><b>Temática</b></label></div>
                                <div class="col-md-9 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_tematica',
                                            'name' => 'id_tematica',
                                            'data' => $array_tematica,
                                            'value' => (isset($data['id_tematica']))?$data['id_tematica']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Temática ...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Temática',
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
                                <div class="col-md-3"><label><b>Tipo de Campo</b></label></div>
                                <div class="col-md-9">
                                     <?php
                                        echo Select2::widget([
                                            'id' => 'tipo_campo',
                                            'name' => 'tipo_campo',
                                            'data' => Yii::$app->params['tipo_campo'],
                                            'value' => (isset($data['radio']))?$data['radio']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione tipo de Campo ...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Tipo_campo',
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
                                <div class="col-md-3"><label><b>Tipo de Instrumento de evaluación</b></label></div>
                                <div class="col-md-9">
                                     <?php
                                        echo Select2::widget([
                                            'id' => 'tipo_instrumento',
                                            'name' => 'tipo_instrumento',
                                            'data' => Yii::$app->params['tipo_instrumento'],
                                            'value' => (isset($data['1']))?$data['1']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione tipo de instrumento o pregunta ...',
                                                'class' => 'requerido ',
                                                'data-id' => 'Tipo_instrumento',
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