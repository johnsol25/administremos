<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\DocumentoExterno */

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del Proveedor ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-proveedor");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

Yii::$app->params['usuario_creador'] = $usuario_creador['usuario'];
Yii::$app->params['array_documento'] = $array_documento;
Yii::$app->params['array_asociacionperfil'] = $array_asociacionperfil;
Yii::$app->params['array_asociacionarea'] = $array_asociacionarea;

$array = [];
foreach(Yii::$app->params['id_clasificacion_documento'] AS $key => $value){
	$array[$value] = $key;
}
Yii::$app->params['clasificacion_subproceso'] = $array;

?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    table#detalle th, table#detalle td {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
</style>
<?php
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
                        <?= Html::a('<span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span> Ver listado', ['index'], ['class' => 'btn btn-default']) ?>
                        <?php 
                            if(isset($permisos[2])){
                                echo Html::a('<span class="glyphicon glyphicon-file" aria-hidden="true"></span> Crear Documento Externo', ['create'], ['class' => 'btn btn-default']);
                            }
                        ?>  
                        <?php
                            if(isset($permisos[3])){
                                echo Html::a('<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Editar', ['update', 'id' => $model->id_documento_externo], ['class' => 'btn btn-default']);
                            }
                        ?>
                    </p>
                    <p>
                    <?= DetailView::widget([
						'id' => 'detalle',
                        'model' => $model,
                        'attributes' => [
                            // 'id_documento_externo',
                            'codigo',
                            'nombre',
							'edicion',
							'fecha_edicion',
                            [
                                'attribute'  => 'id_tipo_documento_sig',
                                'value' => $model->tipoDocumentoSig->nombre?$model->tipoDocumentoSig->nombre:'',
                            ],							
                            [
                                'attribute'  => 'id_norma_iso',
                                'value' => $model->normaIso->nombre?$model->normaIso->nombre:'',
                            ],							
                            [
                                'attribute'  => 'id_clasificacion',
                                'value' => Yii::$app->params['clasificacion_subproceso'][$model->id_clasificacion],
                            ],
							[
								'attribute'  => 'descripcion',
								'format' => 'raw',
								'value' => function ($model) {
									return $model->descripcion; 
								}
							],
							[
								'label'  => 'Documentos',
								'format' => 'raw',
								'value' => function ($model) {
									return '<table width="100%" id="lista_documentos" class= "table-condensed table-hover"><tr><th>Descripción</th><th width="25%" class="text-center">Fecha vencimiento</th><th width="5%"></th></tr></table>'; 
								}
							],

                            [
                                'label' => 'Perfiles',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $cadena = '';
                                    foreach(Yii::$app->params['array_asociacionperfil'] AS $data){
                                        $cadena.= '<li>'.$data->perfil->nombre.'</li>';
                                    }
                                    return $cadena;
                                }
                            ],
                            [
                                'label' => 'Áreas',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $cadena = '';
                                    foreach(Yii::$app->params['array_asociacionarea'] AS $data){
                                        $cadena.= '<li>'.$data->area->nombre.'</li>';
                                    }
                                    return $cadena;
                                }
                            ],
                            [
                                'attribute'  => 'activate',
                                'value' => Yii::$app->params['estado_registro'][$model->activate],
                            ],
                            [
                                'attribute' => 'usuario_id',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return Yii::$app->params['usuario_creador'];
                                }
                            ],
                            'fecha_creacion',
                        ],
                    ]) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    //Modal para ver documentos
    Modal::begin([
        'header'=>'<h4><label>VER DOCUMENTO</label></h4>',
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
?>
<script type="text/javascript">
var array_documentos = <?php echo json_encode($array_documento)?>;
$(function() {
    //Cargar documentos cargados
    if(array_documentos){
        $.each(array_documentos, function(key, value) {
            var nombre = "'"+value['nombre']+"'";
            cadena = "<td>"+value['descripcion']+"</td>";
            cadena+= "<td class='text-center'>"+((value['fecha_vencimiento'])?value['fecha_vencimiento']:'-')+"</td>";
            cadena+='<th style = "font-size:12px !important"><span class="glyphicon glyphicon-eye-open" onclick="verlistados('+nombre+')"></span></th>';
            $("#lista_documentos").append("<tr>"+cadena+"</tr>");
        });
    }
});

//recibe nombre documento
function verlistados(nombre){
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
</script>
