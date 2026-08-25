<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use yii\web\JqueryAsset;
use yii\web\JsExpression;
use miloschuman\highcharts\Highcharts;
use kartik\slider\Slider;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2

use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/grid,
use kartik\widgets\DatePicker;
use yii\data\ArrayDataProvider;
use yii\widgets\Pjax;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista indicadores-fortalecimiento");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

$array_respuesta = [];
$array_respuesta['validacion'] = 1;
$array_respuesta['key'] = $id_modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

?>

<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    table th, td{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }
    a.thumbnail {
        text-align: left;
        color: black;
        text-decoration: none;
        font-size: x-small;
    }
    .thumbnail {
        padding: inherit;
        height: 300px !important;
    }
    .tarjeta {
        text-align: -webkit-center;
        padding: 15px;
        border-radius: 14px;
        margin-bottom: 5px;
        border: 1px solid;
        border-color: silver;
        background-color: white;
        border-bottom: outset;
    }
    .tarjeta p{
        margin: 0 0 0px;
        font-size: x-large;
        text-transform: uppercase !important;
        font-weight: bold;
    }

    .tarjeta label{
        text-transform: uppercase !important;
        height: auto !important;
    }
</style>
<div class = "container" id="container_panel">
	<br/>
	<div class="col-md-12 col-xs-12">
		<div class="col-md-9 col-xs-6"></div>
		<?php
		if(!Yii::$app->user->isGuest){ ?>
			<div class="col-md-3 col-xs-6 text-center">
				<div class = "col-md-6 col-xs-6" style="color: <?=$color_texto_encabezado?>;">
					<small style= "top: 5px; position: relative; color: #4DB748;" class = "text-center"><span class="glyphicon glyphicon-user", aria-hidden="true"></span>  <?= Yii::$app->user->identity->id_usuario?></small>
				</div>

				<div class = "col-md-6 col-xs-6" style="color: <?=$color_texto_encabezado?>;">
					<?= Html::a('Cerrar Sesión', ['/site/logoutweb'], ['class' => 'btn bth-xs btn-danger', 'data-method'=>'post']);?>
				</div>
			</div>
		<?php } else{ ?>
			<div class="col-md-3 col-xs-12"></div>
		<?php } ?>
	</div>

	<div class="col-md-12 col-xs-12"><hr/></div>

    <div class="wrapper">
		<div class="panel-group col-md-12 col-xs-12" id="accordion" role="tablist" aria-multiselectable="true">
			<?php                         
			$i = 0;$expanded = '';//se debe colocar la palabra in en la variable para expandir el panel
			if(isset($indicadores)){
				foreach ($indicadores as $key => $value) {
					if($i==$id_elemento_seleccionado){
						$expanded = 'in';
					}
					?>
					<div class="panel panel-default">
						<div class="panel-heading" role="tab" id="heading<?=$i?>">
							<h4 class="panel-title">
								<?php
								if($value['nombre']){
									?><a role="button" data-toggle="collapse" data-parent="#accordion"  onclick = "enviarformulario('<?=$i?>','<?=$value['codigo']?>')" >
										<span class="glyphicon glyphicon-stats text-danger" aria-hidden="true"></span> <?=$value['nombre']?><?php
								}else{
									?>
									  <span aria-hidden="true"><em>No hay indicadores.</em></span>
									<?php
								}?>
								</a>
							</h4>
						</div>
						<div id="collapse<?=$i?>" class="panel-collapse collapse <?=$expanded?>" role="tabpanel" aria-labelledby="heading<?=$i?>">
							<div class="panel-body">
								<div class="col-md-12 col-xs-12" style="overflow-x:auto;">
									<?php
											$token=Yii::$app->params['token_power_bi'];
											$n=md5($token.$value['id_indicador_pesv']);
											// echo"<pre>";print_r($resultado_padrino); 
											$codigo="'".$value['codigo']."'";
											switch ($value['codigo']) {
												case 'INDDES':
                                                    if(!$registros_existentes){
                                                        ?>
                                                        <div class="col-md-12 col-xs-12">
                                                            <label class="nota alert-warning" style="padding: 5px;">
                                                                <small>No tiene registros de programación y ejecución disponibles, por tanto no puede visualizar este indicador.</small>
                                                            </label>
                                                        </div>
                                                        <?php
                                                    }else{
                                                        ?>
                                                        <div class="col-md-12 col-xs-12">
                                                            <div class="row col-xs-12">
																<h4>
																	<span class="label label-info">
																		<label class="glyphicon glyphicon-dashboard" aria-hidden="true"></label>
																		<label>Este indicador se actualiza diariamente a las 6AM y 12PM.</label>
																	</span>
																</h4>
															</div>

                                                            <!-- Filtros aplicados -->
                                                            <div class="filtros row col-xs-12">
                                                                <div class="thumbnail col-md-4 col-xs-6" style="text-align: center; height: 200px !important;">
                                                                    </br>
                                                                    <b>SELECCIONE AÑO</b></br>
                                                                    </br><?php
                                                                    $vale_periodo_anual=[];
                                                                    // echo "<pre>";print_r($codigo);
                                                                    foreach ($periodos_empleado as $ano => $meses) {
                                                                        $vale_periodo_anual[$ano]=$ano;
                                                                    }

                                                                    echo Select2::widget([
                                                                        'id' => 'periodo_anual',
                                                                        'name' => 'periodo_anual',
                                                                        'value' => $periodo_anual,
                                                                        'data' => $vale_periodo_anual,
                                                                        'options' => [
                                                                            'placeholder' => 'Seleccione el año ...',
                                                                            'options' => [
                                                                            ]
                                                                        ],
                                                                        'pluginOptions' => ['allowClear' => true],
                                                                        'pluginEvents' => [
                                                                           "select2:select" => "function() {
                                                                                filtrar($i,$codigo);
                                                                            }",
                                                                           "select2:unselect" => "function() {

                                                                            }" 
                                                                        ]
                                                                    ]);
                                                                    ?>
                                                                </div>

																<div class="thumbnail col-md-8 col-xs-6" style="text-align: center; height: 200px !important;">
																	<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																	<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>
																	<h4><label>Desempeño acumulado</label></h4>

                                                                    <div class="tarjeta col-md-6 col-xs-12" style="background: <?=$calificacion_total['color_clasificacion_total']?> !important; text-align: center;">
                                                                        <p class="text-center"><?=$calificacion_total['clasificacion_total']?></p>
                                                                        <label>Clasificación acumulado</label>
                                                                    </div>

                                                                    <div class="text-center tarjeta col-md-6 col-xs-12">
                                                                        <p class="text-center"><?=$calificacion_total['calificacion_total']?></p>
                                                                        <label class="text-center">Cumplimiento acumulado</label>
                                                                    </div>
																</div>

                                                                <div class="thumbnail col-md-4 col-xs-6" style="text-align: center; height: 200px !important;">
                                                                    </br>
                                                                    <b>SELECCIONE MES</b></br>
                                                                    </br><?php
                                                                    $val_mes=[];

                                                                    foreach ($periodos_empleado as $dperiodo_anual => $meses) {
                                                                        foreach ($meses as $key1 => $value1) {
                                                                            $val_mes[$key1]=$value1;             
                                                                        }
                                                                    }                                                           

                                                                    echo Select2::widget([
                                                                        'id' => 'mes',
                                                                        'name' => 'mes',
                                                                        'value' => $mes,
                                                                        'data' => array_unique($val_mes),
                                                                        'options' => [
                                                                            'placeholder' => 'Seleccione el mes...',
                                                                            'options' => [
                                                                            ]
                                                                        ],
                                                                        'pluginOptions' => ['allowClear' => true],
                                                                        'pluginEvents' => [
                                                                           "select2:select" => "function() {
                                                                                filtrar($i,$codigo);
                                                                            }",
                                                                           "select2:unselect" => "function() {

                                                                            }" 
                                                                        ]
                                                                    ]);
                                                                    ?>
                                                                </div>
                                                                
																<div class="thumbnail col-md-8 col-xs-12" style="text-align: center; height: 200px !important;">
                                                                    </br><b>SELECCIONE RANGO DE DÍAS</b></br>
                                                                    <div class="col-md-12 col-xs-12">
                                                                        <?php
                                                                            echo '<b class="badge">1</b> ' . Slider::widget([
                                                                                'id'=>'dias',
                                                                                'name'=>'dias',
                                                                                'value'=>(isset($dia_inicio)?$dia_inicio:1).','.(isset($dia_fin)?$dia_fin:date('t',strtotime($fecha))),
                                                                                // 'value'=>'1,3',
                                                                                'sliderColor'=>Slider::TYPE_GREY,
                                                                                'pluginOptions'=>[
                                                                                    'min'=>1,
                                                                                    'max'=>(int)date('t',strtotime($fecha)),
                                                                                    'step'=>1,
                                                                                    'range'=>true
                                                                                ],
                                                                            ]) . '<b class="badge">'.date('t',strtotime($fecha)).'</b>';
                                                                        ?>
                                                                    </div>
                                                                    <div class="col-md-12 col-xs-12">
                                                                        <button type="button" class="btn btn-default" onclick="filtrar('<?=$i?>',<?=$codigo?>)">FILTRAR DIAS</button>
                                                                    </div>
																	<br/><br/><br/><h4><span class="label label-danger"><label>En proceso de implementación</label></span></h4>
                                                                </div>
                                                                <!-- Datos filtrados
                                                                <div class="col-md-4 text-center col-xs-12">
                                                                    <div class=" tarjeta col-md-12 col-xs-12">
                                                                        <p><?=$detalle_mensual['porc_cump'].'%'?></p>
                                                                        <label>Cumplimiento rango de Fechas</label>
                                                                    </div>                                                                            
                                                                    <div class=" tarjeta col-md-6 col-xs-6">                                                                                
                                                                        <p><?=number_format($detalle_mensual['programacion'],0,'.',',')?></p>
                                                                        <label><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['variable_control']?> Prog. Fechas</label>
                                                                    </div>   
                                                                    <div class=" tarjeta col-md-6 col-xs-6">
                                                                        <p><?=number_format($detalle_mensual['ejecucion'],0,'.',',')?></p>
                                                                        <label><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['variable_control']?> Ejec. Fechas</label>
                                                                    </div>
                                                                </div>
																 -->
                                                            </div>

                                                            <!-- Calificacion total -->
                                                            <div class="col-md-12 col-xs-12">
                                                                <div class="panel-body">
                                                                    <div class="tarjeta col-md-4 col-xs-12" >
                                                                        <p>Periodo: <?= $objetos->nombreMes($mes).' - '.$periodo_anual?></p>
                                                                    </div>
                                                                    <div class="col-md-8 col-xs-12"></div>
                                                                </div> 
                                                            </div>

                                                            <!-- Datos del empleado -->
                                                            <div class="col-md-12 col-xs-12">
                                                                <div class="col-md-2 col-xs-5">
                                                                    <a id="foto" class="thumbnail" >
                                                                        <?php
                                                                        if($resultado_operador['empleado']['foto']){ ?>
                                                                            <img style= "padding-top: 60px;" src="<?=Yii::$app->request->baseUrl.$resultado_operador['empleado']['foto']?>" alt="FOTO DEL EMPLEADO" width="165px">
                                                                        <?php }else{?>
                                                                            <img style= "padding-top: 60px;" src="<?=Yii::$app->request->baseUrl.'/uploads/empleados/sinfoto.jpeg'?>" width="165px">
                                                                        <?php } ?>
                                                                    </a>
                                                                </div>
                                                                <div class="col-md-2 col-xs-7">
                                                                    <a  class="thumbnail">
                                                                      </br> <b>NOMBRE</b> </br>
                                                                      <?= $resultado_operador['empleado']['nombre']?></br></br>
                                                                      <b>CÓDIGO</b> </br>
                                                                      <?=$resultado_operador['empleado']['codigo']?></br></br>
                                                                      <b>CÉDULA</b> </br>
                                                                      <?=$resultado_operador['empleado']['cedula']?></br></br>
																	  <!--
                                                                      <b>GRUPO PADRINO</b> </br>
                                                                      <?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['grupo_padrino']?></br></br>
																	  -->
                                                                      <b>NOMBRE PADRINO</b> </br>
                                                                      <?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['nombre_padrino']?></br></br>
                                                                    </a>
                                                                </div>
                                                                <div class="col-md-2 col-xs-7">
                                                                    <a  class="thumbnail">
                                                                      </br> <b>CONTRATADO</b> </br>
                                                                      <?=$resultado_operador['empleado']['contratado']?></br></br>
                                                                      <b>FECHA DE INGRESO</b> </br>
                                                                      <?=$resultado_operador['empleado']['fecha_ingreso']?></br></br>
                                                                      <b>FECHA DE RETIRO</b> </br>
                                                                      <?=$resultado_operador['empleado']['fecha_retiro']?></br></br>
                                                                      <b>ANTIGÜEDAD (AÑOS)</b> </br>
                                                                      <?=$resultado_operador['empleado']['antiguedad']?></br></br>
                                                                      <b>PROM GRUPO PADRINO</b> </br>
                                                                      <?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prom_padrino'].'%'?>
                                                                    </a>
                                                                </div>
                                                                <div class="col-md-2 col-xs-5">
                                                                    <a  class="thumbnail">
                                                                      </br> <b>FECHA DE NACIMIENTO</b> </br>
                                                                      <?=$resultado_operador['empleado']['fecha_nacimiento']?></br></br>
                                                                      <b>EDAD (AÑO-MES)</b> </br>
                                                                      <?=$resultado_operador['empleado']['edad']?></br></br>
                                                                      <b>CARGO</b> </br>
                                                                      <?=$resultado_operador['empleado']['cargo']?></br></br>
                                                                      <b>ZONA OPERACIÓN</b> </br>
                                                                      <?=$resultado_operador['empleado']['valor_atributo']?></br></br>
                                                                      <b>BONO ACTUAL</b> </br>
                                                                      $<?=number_format($resultado_operador['empleado']['bono_activo'],0)?></br></br>
                                                                    </a>
                                                                </div>
                                                                <div class="col-md-4 col-xs-12">
                                                                    <div class="panel panel-default">
                                                                        <div class="panel-heading text-center">
                                                                            <h5>INDICADOR DE DESEMPEÑO</h5>
                                                                        </div>

                                                                        <div class="panel-body">
                                                                            <div class=" tarjeta col-md-6 col-xs-6">
                                                                                <p><?=isset($resultado_operador['resultado_mensual'][$periodo_anual][$mes]['posicion_global'])?$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['posicion_global']:'#'?></p>
                                                                                <label>Posición global</label>
                                                                            </div>
                                                                            <div class="tarjeta col-md-6 col-xs-6" style="background: #DAD5D5;text-align: center;">
                                                                                <p><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['calificacion'].'%'?></p>
                                                                                <label>Calificación total</label>
                                                                            </div>
                                                                            <div class="row clearfix">
                                                                            </div>
                                                                            <!--
																			<div class="tarjeta col-md-6 col-xs-6">
                                                                                <p><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['posicion_grupal']?></p>
                                                                                <label>Posición Grupal</label>
                                                                            </div>
                                                                            -->
																			<div class="tarjeta col-md-12 col-xs-12" style="background: <?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['color_clasificacion_calificacion']?> !important; text-align: center;">
                                                                                <p style="font-size: 15px;"><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['clasificacion_calificacion']?></p>
                                                                                <label>Clasificación final</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            </br>
                                                            <!-- Resultados mensuales -->
                                                            <div class="row col-xs-12 filtros" style=" padding: 15px;">
                                                                <div class="col-md-12 col-xs-12" style="background: #F5F5F5; padding: 15px; border: 1px #ddd solid;">
                                                                    <!--
																	<div class=" tarjeta col-md-2 col-xs-12" style=" height: 200px; background: <?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['color_clasificacion_var']?>; text-align: center;">
                                                                        
																		<p><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['clasificacion_var']?></p>
                                                                        <label>Clasificación <?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['variable_control']?></label>
																	</div>
																	-->
																	<div class=" tarjeta col-md-2 col-xs-12" style=" height: 200px; background: #DAD5D5; text-align: center;">
																		<h4>
																			<b>KILOMETROS</b>
																			<h3><span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span></h3>
																		</h4>
																	</div>
                                                                    <div class="col-md-4 col-xs-12">
                                                                        <div class=" tarjeta col-md-12 col-xs-12">
                                                                            <p><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['porc_var_total'].'%'?></p>
                                                                            <label>Cumplimiento <?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['variable_control']?></label>
                                                                        </div>
                                                                        <div class=" tarjeta col-md-6 col-xs-12">                                                                                
                                                                            <p><?=number_format($resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['valor_prog_final'],2,'.',',')?></p>
                                                                            <label><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['variable_control']?> Programados</label>
                                                                        </div>   
                                                                        <div class=" tarjeta col-md-6 col-xs-12">
                                                                            <p><?=number_format($resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['valor_ejec_final'],2,'.',',')?></p>
                                                                            <label><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['prog-ejec']['variable_control']?> ejecutados</label>
                                                                        </div>
                                                                    </div>
																	<!--
                                                                    <div class=" tarjeta col-md-2 col-xs-12" style=" height: 200px; background: <?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['Bono']['color_clasificacion_bono']?>; text-align: center;">
                                                                        <p><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['Bono']['clasificacion_bono']?></p>
                                                                        <label>Clasificación Bono</label>
                                                                    </div>
																	-->
																	<div class=" tarjeta col-md-2 col-xs-12" style=" height: 200px; background: #DAD5D5; text-align: center;">
																		<h4>
																			<b>BONO</b>
																			<h3><span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span></h3>
																		</h4>
																	</div>
                                                                    <div class="col-md-4 col-xs-12">
																		<!--
                                                                        <div class=" tarjeta col-md-12 col-xs-12">
                                                                            <p><?=$resultado_operador['resultado_mensual'][$periodo_anual][$mes]['Bono']['porc_bono_nov_excluidas'].'%'?></p>
                                                                            <label>Cumplimiento Bono</label>
                                                                        </div>
																		-->
                                                                        <div class=" tarjeta col-md-12 col-xs-12">                                                                                
                                                                            <p>$<?=number_format($resultado_operador['resultado_mensual'][$periodo_anual][$mes]['Bono']['bono_inicial'],0,'.',',')?></p>
                                                                            <label>Valor bono inicial</label>
                                                                        </div>   
                                                                        <div class=" tarjeta col-md-12 col-xs-12">
                                                                            <p>$<?=number_format($resultado_operador['resultado_mensual'][$periodo_anual][$mes]['Bono']['bono_final'],0,'.',',')?></p>
                                                                            <label>bono final</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
														</div>
                                                        <?php
                                                    }
                                                break;
											}
									?>
								</div>
							</div>
						</div>
					</div>
					<?php
					$i++;
					$expanded = '';
				}
			}else{
				?>
					<br/><br/><br/><br/>
					<div class="alert alert-danger text-center" role="alert">
						<h1><span class="glyphicon glyphicon-stats text-danger" aria-hidden="true"></span></h1>
						<h5><label>Hay un error en la configuración de éste indicador. Por favor revise lo siguiente:
						<li class="text-left">Los perfiles asociados</li>
						
						</label></h5>
					</div>
				<?php
			}
			?>
		</div>
    </div>
</div>
<link rel="stylesheet" type="text/css" href="../widgets/pivottable-master/dist/pivot.css">
<script type="text/javascript" src="../widgets/pivottable-master/dist/pivot.js"></script>

<script type="text/javascript"> 
    $(function(){
		$('#loading').addClass('hide');
		$('#encabezado').remove();
		$('hr').remove();
		$('footer').remove();

        if($("#output").val()){
          $("#output").pivot(
                [
                    {color: "blue", shape: "circle"},
                    {color: "red", shape: "triangle"}
                ],
                {
                    rows: ["color"],
                    cols: ["shape"]
                }
            );  
        }
    });

    //Funcion para aplicar los filtros en el indicador de desempeno
    function filtrar(id,codigo,id_empleado_evaluar=null){
		$('#loading').removeClass('hide');
        //Enviar los datos del filtro
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=indicadoresgestion%2Findicadoresgeneralesweb';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="periodo_anual" value="' + $("#periodo_anual").val() + '" />' +
          '<input type="text" name="mes" value="' + $("#mes").val() + '" />' +
          '<input type="text" name="dias" value="' + $("#dias").val() + '" />' +
          '<input type="text" name="novedad" value="' + $("#novedad").val() + '" />' +
          '<input type="text" name="id_seleccionado" value="' + id + '" />' +
          '<input type="text" name="codigo_indicador" value="' + codigo + '" />' +
          '<input type="text" name="id_empleado_evaluar" value="' + id_empleado_evaluar + '" />' +
          '<input type="text" name="id" value="<?=$id_elemento_padre?>" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

    //Funcion para filtrar la persona en el indicador desempeno vista lider proceso
    function filtrarempleado(id,codigo){
		$('#loading').removeClass('hide');
        var id_empleado='';
            if ($("#empleado").val()) {
                id_empleado=$("#empleado").val();
            }else {
                id_empleado=$("#ahijado").val();
            }

        var data = [];
        //Enviar los datos del filtro
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=indicadoresgestion%2Findicadoresgeneralesweb';
        var form = $('<form class="hide" action="' + url + '" method="post">' +
          '<input type="text" name="periodo_anual" value="' + $("#periodo_anual").val() + '" />' +
          '<input type="text" name="mes" value="' + $("#mes").val() + '" />' +
          '<input type="text" name="id_seleccionado" value="' + id + '" />' +
          '<input type="text" name="codigo_indicador" value="' + codigo + '" />' +
          '<input type="text" name="id_empleado_evaluar" value="' + id_empleado + '" />' +
          '<input type="text" name="id" value="<?=$id_elemento_padre?>" />' +
          '</form>');
        $('body').append(form);
        $(form).submit();
    }

</script>