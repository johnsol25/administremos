<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\bootstrap\Modal;
use yii\helpers\Url;
use kartik\widgets\FileInput;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Busqueda-Definicion_prueba-humano");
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
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Definición de prueba', ['creardefinicionprueba','id_elemento' => $id_elemento], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
				
                    <div class="panel panel-default">
                        <div class="panel-heading"><label>BUSQUEDA AVANZADA DE DEFINICIÓN DE PRUEBAS</label></div>
                        <div class="panel-body">

                            <?php ActiveForm::begin(['action' =>'index.php?r=humano%2Flistadefinicionprueba', 'id' => $id_elemento, 'method' => 'post',]); ?>
                                <br/>
                                <input type="hidden" name="id_elemento" id="id_elemento" value="<?=$id_elemento?>">

                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-2"><label><b>Código prueba</b></label></div>
                                <div class="col-md-4 ">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'codigo',
                                            'name' => 'codigo',
                                            'data' => $array_codigo_prueba,
                                            'value' => (isset($data['codigo']))?$data['codigo']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione código de prueba...',
                                                'class' => 'requerido ',
                                                'data-id' => 'codigo_prueba',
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
                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div> 
                                <div class="col-md-2"><label><b>Nombre de prueba</b></label></div>
                                <div class="col-md-10">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'nombre',
                                            'name' => 'nombre',
                                            'data' => $array_nombre_prueba,
                                            'value' => (isset($data['nombre']))?$data['nombre']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Prueba...',
                                                'class' => 'requerido ',
                                                'data-id' => 'nombre_prueba',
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
                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-2"><label><b>Tipo Prueba</b></label></div>
                                <div class="col-md-10">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_clase_documento',
                                            'name' => 'id_clase_documento',
                                            'data' => $array_tipo_prueba,
                                            'value' => (isset($data['id_clase_documento']))?$data['id_clase_documento']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Tipo prueba...',
                                                'class' => 'requerido ',
                                                'data-id' => 'id_clase_documento',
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
                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-2"><label><b>Cargos</b></label></div>
                                <div class="col-md-10">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_cargo',
                                            'name' => 'id_cargo',
                                            'data' => $array_cargo,
                                            'value' => (isset($data['id_cargo']))?$data['id_cargo']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Cargo...',
                                                'class' => 'requerido ',
                                                'data-id' => 'id_cargo',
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
                                <div class="col-md-12 clearfix"></div><div class="col-md-12 clearfix"></div>                  
                                <div class="col-md-2"><label><b>Temática</b></label></div>
                                <div class="col-md-10">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'id_tematica',
                                            'name' => 'id_tematica',
                                            'data' => $array_tematica,
                                            'value' => (isset($data['id_tematica']))?$data['id_tematica']:'',
                                            'language' => 'es',
                                            'options' => [
                                                'placeholder' => 'Seleccione Sección...',
                                                'class' => 'requerido ',
                                                'data-id' => 'id_cargo',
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
                                     <?= Html::submitButton('Realizar búsqueda', ['id' => 'enviar',  'class' => 'btn btn-primary']) ?>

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
    var titulo_msg = '<label>BÚSQUEDA DEFINICIÓN PRUEBAS</label>';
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
            $btn.button('reset');
        });

</script>