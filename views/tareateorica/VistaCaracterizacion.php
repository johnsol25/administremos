<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */
// echo "<pre>";print_r($array_asignaciones);die;
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del Proveedor ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-proveedor");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
// echo "<pre>array_tipo_politica ";print_r($array_tipo_politica);
// echo "<pre>array_politica-> ";print_r($array_politica);echo "<pre>array_data_politica-> ";print_r($array_data_politica);die;
?>
<meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8">
<style type="text/css">

</style>
<div class = "" id="">
    <div class="panel panel-default">
        <div class="panel-heading"><h4><label>caracterización tarea <?=$tarea?></label></h4></div>
        <div class="panel-body">
            <p>
                <div class=" text-right">
                    <button type="button" id="btnExport" onclick="fnExcelTableDiv('lista_tareas', 'caracterización','<?= date("Y-m-d")." Caracterización Tarea ".Html::encode($tarea) ?>');" class="btn btn-default btn-sm">
                      <span class="glyphicon glyphicon glyphicon-export"></span> Exportar Excel
                    </button>
                </div>
            </p>

            <div id="lista_tareas" class="table-responsive" style="height: 400px; width: 100%">
                <table class="table table-bordered">
                    <tr>
                        <th width="10%"><label>asignación parte</label></th>
                        <td>
                            <?php 
                                $nbsp = '&nbsp;&nbsp;&nbsp;';
                                foreach ($array_asignaciones as $key => $value) {
                                    echo '<span class="glyphicon glyphicon-arrow-right"></span>&nbsp;'.$value.$nbsp;
                                }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>t. desplazamiento</label></th>
                        <td><?=$model['attributes']['tiempo_desplazamiento'];?></td>
                    </tr>
                    <tr>
                        <th><b><label>t. ejecución</label></b></th>
                        <td><?=$model['attributes']['tiempo_ejecucion'];?></td>
                    </tr>
                    <tr>
                        <th><label>tipo tarea</label></th>
                        <td><?=$array_tipo_tarea[$model['attributes']['id_tipo_tarea']];?></td>
                    </tr>
                    <tr>
                        <th><label>ejecución</label></th>
                        <td><?=$array_ejecucion[$model['attributes']['id_ejecucion']];?></td>
                    </tr>
                    <tr>
                        <th><label>nivel administrativo</label></th>
                        <td>
                            <?php
                            if(isset($array_data_teorica['id_nivel_administrativo'])){
                                echo $array_nivel_administrativo[$array_data_teorica['id_nivel_administrativo']];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>responsabilidad/autoridad</label></th>
                        <td>
                            <?php
                            if(isset($array_data_teorica['resp_auto'])){
                                echo $array_responsabilidad_autoridad[$array_data_teorica['resp_auto']];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Tipo seguridad componente</label></th>
                        <td>
                            <?php
                            if(isset($array_data_teorica['id_tipo_seguridad_componente'])){
								echo $array_data_teorica['id_tipo_seguridad_componente'];
							}else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>legalidad</label></th>
                        <td>
                            <?php
                            if(isset($array_data_teorica['tipo_cumplimiento'])){
								echo $array_data_teorica['tipo_cumplimiento'];
							}else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>agrupación tarea</label></th>
                        <td>
                             <?php
							if(isset($array_data_teorica['agrupacion_tarea'])){
								foreach ($array_data_teorica['agrupacion_tarea'] as $key => $value) {
									echo '<li>'.$value.'</li>';
								}
							}else{
								echo ' - ';
							}
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>Proceso</label></th>
                        <td>
                            <?=$array_clasificacion[$array_data_teorica['clasificacion']];?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>cargo</label></th>
                        <td>
                            <?php
                            if(isset($array_data_teorica['cargo'])){
                                foreach ($array_data_teorica['cargo'] as $key => $value) {
                                    echo '<li>'.$array_cargo[$value].'</li>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>herramientas</label></th>
                        <td>
                            <?php
                            if(isset($array_data_teorica['herramienta'])){
                                foreach ($array_data_teorica['herramienta'] as $key => $value) {
                                    echo '<li>'.$array_herramienta[$value]['nombre'].'</li>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>plan de trabajo</label></th>
                        <td>
                            <?php
							echo '<p><label>'.$array_plan_trabajo_tarea[$model->planTrabajoTareaTareaTeoricas[0]->attributes['id_plan_trabajo_tarea']]."</label></p>";
							
                            if(isset($array_data_teorica['archivo'])){
                                if(isset($array_data_teorica['archivo'])){
                                    if(pathinfo($array_data_teorica['archivo'], PATHINFO_EXTENSION) == 'pdf'){
                                        ?><embed  src="<?=Yii::$app->request->baseUrl?>/uploads/tareas/<?=$array_data_teorica['archivo']?>" type="application/pdf" style="height: 500px; width: 550px"/><?php
                                    }else{
                                        ?><img src="<?=Yii::$app->request->baseUrl?>/uploads/tareas/<?=$array_data_teorica['archivo']?>"><?php
                                    }
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <!-- POLITICA MANTO -->
                    <tr>
                        <th><label>política manto</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['id_politica'])){
                                echo $array_politica[$array_data_politica['id_politica']];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>tipo política</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['tipo_politica'])){
                                echo $array_tipo_politica[$array_data_politica['tipo_politica']];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>frecuencia</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['frecuencia'])){
                                echo $array_frecuencia[$array_data_politica['frecuencia']];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>frecuencia mínima</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['frecuencia_min'])){
                                echo $array_frecuencia[$array_data_politica['frecuencia_min']];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>frecuencia máxima</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['frecuencia_max'])){
                                echo $array_frecuencia[$array_data_politica['frecuencia_max']];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>frecuencia esperada</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['frecuencia_esp'])){
                                echo $array_frecuencia[$array_data_politica['frecuencia_esp']];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>soporte frecuencia</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['archivo'])){
                                if(isset($array_data_politica['archivo'])){
                                    if(pathinfo($array_data_politica['archivo'], PATHINFO_EXTENSION) == 'pdf'){
                                        ?><embed  src="<?=Yii::$app->request->baseUrl?>/uploads/tareas/<?=$array_data_politica['archivo']?>" type="application/pdf" style="height: 300px; width: 100%"/><?php
                                    }else{
                                        ?><img src="<?=Yii::$app->request->baseUrl?>/uploads/tareas/<?=$array_data_politica['archivo']?>"><?php
                                    }
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>nro ejecuciones</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['ejecuciones'])){
                                echo $array_data_politica['ejecuciones'];
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>síntoma</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['sintoma'])){
                                foreach ($array_data_politica['sintoma'] as $key => $value) {
                                    echo '<li>'.$array_sintoma[$value].'</li>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>causa inmediata</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['caus_inme'])){
                                foreach ($array_data_politica['caus_inme'] as $key => $value) {
                                    echo '<li>'.$array_causa_inmediata[$value].'</li>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>causa básica</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['caus_basi'])){
                                foreach ($array_data_politica['caus_basi'] as $key => $value) {
                                    echo '<li>'.$array_causa_basica[$value].'</li>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>zona máquina</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['zona_maqu'])){
                                foreach ($array_data_politica['zona_maqu'] as $key => $value) {
                                    echo '<li>'.$array_zona_maquina[$value].'</li>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>permiso trabajo</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['perm_trab'])){
                                foreach ($array_data_politica['perm_trab'] as $key => $value) {
                                    echo '<li>'.$array_permiso_trabajo[$value].'</li>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>monitoreo de la condición</label></th>
                        <td>
                            <?php
                            if(isset($array_data_politica['herr_metr'])){
                                foreach ($array_data_politica['herr_metr'] as $key => $value) {
                                    echo '<li>'.$value.'</li>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label>partes</label></th>
                        <td>
                            <?php
                            if(isset($array_partes)){
                                foreach ($array_partes as $key => $value) {
									echo '<p><table width = "100%"><th width = "100px">Descripción</th><td>'.$value['nombre'].'</td><th width = "70px">Cantidad</th><td>'.$value['cantidad'].'</td></table></p>';
                                }
                            }else{
                                echo ' - ';
                            }
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class=" text-right"><button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button></div>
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
        <div id='bodyvisor_archivo' name='bodyvisor_archivo' class="text-center" style="min-height:400px;">
            <img id="visor" name="visor" style="height: 100%; width: 100%">
            <embed id="visor_pdf" type="application/pdf" style="height: 500px; width: 100%"/>
        </div>
        <?php
    Modal::end();
?>
<script type="text/javascript">


</script>