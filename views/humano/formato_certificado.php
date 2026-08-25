<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use kartik\select2\Select2;
use yii\bootstrap\Modal;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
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

    table#contenido{
        border-top: 2px solid #CCC; 
        border-left: 2px solid #CCC;
        border-right: 2px solid #CCC;
        border-bottom: 2px solid #CCC;
        padding: 5px;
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
<body>

        <h2 width="100%" style="text-align: center;">
            <br/><br/><br/><br/>
            <br/><br/><br/>
            <b>CERTIFICA</b>
        </h2>
        <h3 width="100%" style="text-align: center;">
            <br/><br/><br/><br/>
            <b>QUE <?=$model['nombre_evaluado'].' '.$model['apellido_evaluado']?> </b>
        </h3>
        <h3 width="100%" style="text-align: center;">
            <b>IDENTIFICADO (A) CON CC <?=$model['identificacion_evaluado']?> </b>
        </h3>
        <h2 width="100%" style="text-align: center;">
            <br/><br/><br/><br/>
            <b>REALIZÓ Y APROBÓ EL CURSO DE </b>
        </h2>
        <h1 width="100%" style="text-align: center;">
            <b>MANEJO DEFENSIVO </b>
        </h1>
        <h1 width="100%" style="text-align: center;">
            <b>VEHÍCULO LIVIANO </b>
        </h1>

        <h5 width="100%" style="text-align: center;">
            <br/><br/><br/><br/>
            <b>BAJO ESTÁNDARES DE SEGURIDAD VIAL Y CALIDAD VÁLIDO POR 1 AÑO(S)</b>
        </h5>

        <h6 width="100%" style="text-align: center;">
            <br/><br/><br/><br/>
            <b>Se expide en Bogotá D.C. a los <?=date('d')?> días del mes <?=date('m')?> de <?=date('Y')?></b>
        </h6>
        
  
</body>

<?php
// exit;
?>
