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
// print_r($array_respuesta['key']);die;


use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$fecha_inicio_plan = Yii::$app->user->identity->fecha_inicio;
//Si la fecha de inicio del plan es menor a hoy - 3 meses se inicia la tabla apartir del hoy - 3 meses sino de la fecha de inicio del plan
$datetime1 = new DateTime(date("Y-m-d",strtotime(date('Y-m-d')." -".Yii::$app->params['cantidad_periodos_indicador']." month")));
$datetime2 = new DateTime($fecha_inicio_plan);
// print_r($datetime1);print_r($datetime2);die;
if($datetime1 > $datetime2){
    $mes_inicio = date("Y-m",strtotime(date('Y-m-d')." -".(Yii::$app->params['cantidad_periodos_indicador']-1)." month"));
}else{
    $mes_inicio = date("Y-m",strtotime($fecha_inicio_plan));
    $diferencia = $datetime1->diff($datetime2);
    $meses = ($diferencia->y * Yii::$app->params['cantidad_periodos_indicador']) + $diferencia->m;
}

// echo "<pre>";print_r($respuesta);die;
$nivel_optimo="#5cb85c";
$nivel_aceptable="#FEF201";
$nivel_insuficiente="#CE0C22";
?>
<!-- <script src="dist/sweetalert.min.js"></script>
<link rel="stylesheet" type="text/css" href="dist/sweetalert.css"> -->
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

</style>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">                
                <div class="panel-heading"><h4><label><?= Html::encode($modulo).' - '.$tipo?></label></h4></div>
                <div class="panel-body">
                    
                    <div class="col-md-12 clearfix"><br/></div>
                    <div class="panel-group col-md-12" id="accordion" role="tablist" aria-multiselectable="true">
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
                                            <a role="button" data-toggle="collapse" data-parent="#accordion"  onclick = "enviarformulario('<?=$i?>')" >
                                            <span class="glyphicon glyphicon-stats text-danger" aria-hidden="true"></span> <?=$value['nombre']?>
                                            </a>
                                        </h4>
                                    </div>
                                    <div id="collapse<?=$i?>" class="panel-collapse collapse <?=$expanded?>" role="tabpanel" aria-labelledby="heading<?=$i?>">
                                        <div class="panel-body">
                                            <div class="col-md-12" style="overflow-x:auto;">
                                                <!--Se muestra tabla descripción indicador -->
                                                <table class="table table-bordered table-striped table-condensed">
                                                    <thead class="text-primary">
                                                        <tr>
                                                        <th colspan="4" scope="col"><label>ficha técnica del indicador.</label></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th>Código</th>
                                                            <td colspan="3"><?= $value['codigo']?></td>
                                                        </tr>
                                                        <tr colspan="1">
                                                            <th>Nombre</th>
                                                            <td colspan="3"><?= $value['nombre']?></td>
                                                        </tr>
                                                       <tr colspan="1">
                                                            <th>Objetivo</th>
                                                            <td colspan="3"><?= $value['objetivo']?></td>
                                                        <tr colspan="1">
                                                            <th>Descripción</th>
                                                            <td colspan="3"><?= $value['descripcion']?></td>
                                                        </tr>
                                                        <tr colspan="1">
                                                            <th>Definición</th>
                                                            <td colspan="3"><?= $value['definicion']?></td>
                                                        </tr>
                                                        <tr colspan="1">
                                                            <th>Fuente de información</th>
                                                            <td colspan="3"><?= $value['fuente_informacion']?></td>
                                                        </tr>
                                                        <tr colspan="1">
                                                            <th>Periodo medición</th>
                                                            <td colspan="3"><?= $value['periodo_medicion']?></td>
                                                        </tr>
                                                        <tr colspan="1">
                                                            <th>Unidad de medida</th>
                                                            <td colspan="3"><?= $array_unidad[$value['unidad_medida']]?></td>
                                                        </tr>

                                                        <tr>
                                                            <th rowspan="2">Metas</th>
                                                            <th class="text-center">Nivel óptimo</th>
                                                            <th class="text-center">Nivel aceptable</th>
                                                            <th class="text-center">Nivel insuficiente</th>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-center" style="background:<?=$nivel_optimo?>"><?= $value['nivel_optimo']?></td>
                                                            <td class="text-center" style="background: <?=$nivel_aceptable?>"><?= $value['nivel_aceptable']?></td>
                                                            <td class="text-center" style="background: <?=$nivel_insuficiente?>"><?= $value['nivel_insuficiente']?></td>
                                                        </tr>

                                                        <tr colspan="1">
                                                            <th>Tipo</th>
                                                            <td colspan="3"><?= Yii::$app->params['tipo_indicador'][$value['tipo']]?></td>
                                                        </tr>
                                                        <tr colspan="1">
                                                            <th>Responsable</th>
                                                            <td colspan="3"><?= $value['responsable']?></td>
                                                        </tr>
                                                        <tr colspan="1">
                                                            <th>Clase indicador</th>
                                                            <td colspan="3"><?= ['0'=>'Manual', '1' => 'Automático'][$value['automatico']]?></td>
                                                        </tr>
                                                        
                                                    </tbody>
                                                </table>

                                                <hr/>

                                                <div class="text-right"><button type="button" onclick="descargaExcel(<?=$value['id_indicador_pesv']?>)" class="btn btn-default btn-sm dropdown-toggle" title="Exportar"><i class="glyphicon glyphicon-export"></i>Exportar datos</button>
                                                </div>

                                                <!--Se muestra tabla datos indicador -->
                                                <table id ="tabla-indicador-<?=$value['id_indicador_pesv']?>" class="table table-bordered table-condensed">
                                                    <thead>
                                                        <tr>
                                                        <th colspan="2" class="text-primary">definición</th><td colspan="11"><?= $value['definicion']?></td>
                                                        </tr>
                                                        <tr>
                                                        <th colspan="2" class="text-primary">Unidad medida</th><td colspan="11"><?= $array_unidad[$value['unidad_medida']]?></td>
                                                        </tr>
                                                        <tr>
                                                        <th colspan="2" class="text-primary">Meta trimestre</th>
                                                        <th colspan="2" class="text-center" style="background: <?=$nivel_optimo?>"><?= $value['nivel_optimo']?></th>
                                                        <th colspan="3" class="text-primary">Aceptable trimestre</th>
                                                        <th colspan="2" class="text-center" style="background: <?=$nivel_aceptable?>"><?= $value['nivel_aceptable']?></th>
                                                        <th colspan="3" class="text-primary">Insuficiente trimestre</th>
                                                        <th colspan="1" class="text-center" style="background: <?=$nivel_insuficiente?>"><?= $value['nivel_insuficiente']?></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th></th>
                                                            <?php
                                                            for($j=0;$j<Yii::$app->params['cantidad_periodos_indicador'];$j++){
                                                                $periodo = date("Y-m",strtotime($mes_inicio." +$j month"));
                                                                ?>
                                                                <th><?= date("Y-m",strtotime($mes_inicio." +$j month"))?></th>
                                                                <?php
                                                            }
                                                            ?>
                                                        </tr>

                                                        <?php if($value['campo_planeacion'] == 'S'){ ?>
                                                        <tr>
                                                            <th>Planeadas</th>
                                                            <?php
                                                            for($j=0;$j<Yii::$app->params['cantidad_periodos_indicador'];$j++){
                                                                $periodo = date("Y-m",strtotime($mes_inicio." +$j month"));
                                                                $valor = isset($value['periodo'][$periodo]['planeadas'])?$value['periodo'][$periodo]['planeadas']:0;

                                                                $id_resultado_indicador_pesv = isset($value['periodo'][$periodo]['id_resultado_indicador_pesv'])?$value['periodo'][$periodo]['id_resultado_indicador_pesv']:0;

                                                                if(isset($permisos[3]) && !$value['automatico']){
                                                                    // Si no se ha fijado meta se permite editar la  planeacion
                                                                    $disabled = 'disabled = "disabled"';
                                                                    if($valor == 0){
                                                                        $disabled = '';  
                                                                    }

                                                                    ?><td class="text-center">
                                                                        <input type="text" id="<?=$periodo?>" name="planeada" style="max-width:60px;" maxlength="4" class="form-control text-center" value="<?=$valor?>" <?=$disabled?>>
                                                                    </td><?php
                                                                }else{
                                                                    echo '<td class="text-center">'.$valor.'</td>';
                                                                }
                                                            }
                                                            ?>
                                                        </tr>
                                                        <?php }?>
                                                        <tr>
                                                            <?php if($value['campo_planeacion'] == 'S') $texto = 'Ejecutadas';
                                                            else $texto = 'Presentados';
                                                            ?>
                                                            <th><?=$texto?></th>
                                                            <?php
                                                            for($j=0;$j<Yii::$app->params['cantidad_periodos_indicador'];$j++){
                                                                $periodo = date("Y-m",strtotime($mes_inicio." +$j month"));
                                                                $valor = isset($value['periodo'][$periodo]['ejecutadas'])?$value['periodo'][$periodo]['ejecutadas']:0;
                                                                    if(isset($permisos[3]) && !$value['automatico']){
                                                                        ?><td><input type="text" id="<?=$periodo?>" name="ejecutada" style="max-width:60px;" maxlength="4" class="form-control text-center" value="<?=$valor?>"></td><?php
                                                                    }else{
                                                                        echo '<td class="text-center">'.$valor.'</td>';
                                                                    }
                                                            }
                                                            ?>
                                                        </tr>
                                                        <?php if($value['campo_planeacion'] == 'S'){ ?>
                                                        <tr>
                                                            <th>Promedio</th>
                                                            <?php
                                                            $array_resul_periodo = [];
                                                            for($j=0;$j<Yii::$app->params['cantidad_periodos_indicador'];$j++){
                                                                $periodo = date("Y-m",strtotime($mes_inicio." +$j month"));
                                                                if($value['periodo'][$periodo]['planeadas'] == 0 && $value['periodo'][$periodo]['ejecutadas'] == 0){
                                                                    $valor = 0;
                                                                }else{
                                                                    if($value['periodo'][$periodo]['planeadas'] == 0 && $value['periodo'][$periodo]['ejecutadas'] > 0)
                                                                        $valor = 100;
                                                                    else
                                                                        $valor = isset($value['periodo'][$periodo]['porcentaje'])?($value['periodo'][$periodo]['porcentaje']>100)?100:$value['periodo'][$periodo]['porcentaje']:0;// Si el calculo es > 100 se deja como máximo 100
                                                                }

                                                                ?><td class="text-center"><?=$valor?>%</td><?php
                                                                $array_resul_periodo[$periodo.':'.$value['periodo'][$periodo]['trimestre']] = $valor;
                                                            }
                                                            ?>
                                                        </tr>
                                                        <?php }?>
                                                        <tr>
                                                            <th>Tasa trimestral</th>
                                                            <?php

                                                                $letras = ['','A','B','C','D','E','F'];
                                                                $colspan = 0;
                                                                $valor = 0;
                                                                $indice = 0;
                                                                $divisor = 0; //cantidad de datos a dividir
                                                                $array_datos_grafica = [];
                                                                foreach ($array_resul_periodo as $key => $datos) {
                                                                    $trimestre[$indice] = $value['periodo'][explode(":", $key)[0]]['trimestre'];
                                                                    if(isset($trimestre[$indice - 1]) && $trimestre[$indice -1] == $trimestre[$indice]){
                                                                        if($value['campo_planeacion'] == 'S'){
                                                                            $valor+=$datos;
                                                                        }else{

                                                                            $valor+=$value['periodo'][explode(":", $key)[0]]['ejecutadas'];
                                                                        }
                                                                    }else{
                                                                        if(!isset($trimestre[$indice - 1])){
                                                                            if($value['campo_planeacion'] == 'S'){
                                                                                $valor = $datos;
                                                                            }else{
                                                                                $valor = $value['periodo'][explode(":", $key)[0]]['ejecutadas'];
                                                                            }
                                                                        }else{
                                                                            // Si hay campo de planeacion se obtiene promedio
                                                                            if($value['campo_planeacion'] == 'S'){
                                                                                $divisor = ($divisor == 0) ? 1:$divisor;

                                                                                // Si el calculo es > 100 se deja como máximo 100
                                                                                $total = (number_format($valor/$divisor) > 100)?100:number_format($valor/$divisor);
                                                                                ?>
                                                                                    <td class="text-center" colspan="<?=$colspan?>">
                                                                                        <b>trim <?=$letras[$trimestre[$indice - 1]].'<br>'.$total.'%'?></b>
                                                                                    </td>
                                                                                <?php
                                                                                $array_datos_grafica[] = ['periodos' => 'Trimestre '.$letras[$trimestre[$indice - 1]], 'valor' => $total];

                                                                                $valor = $datos;
                                                                            }else{
                                                                                ?>
                                                                                    <td class="text-center" colspan="<?=$colspan?>">
                                                                                        <b>trim <?=$letras[$trimestre[$indice - 1]].'<br>'.$valor?></b>
                                                                                    </td>
                                                                                <?php

                                                                                $array_datos_grafica[] = ['periodos' => 'Trimestre '.$letras[$trimestre[$indice - 1]], 'valor' => $valor];
                                                                                $valor = $value['periodo'][explode(":", $key)[0]]['ejecutadas'];
                                                                            }
                                                                            $colspan = 0;
                                                                            $divisor = 0;
                                                                        }
                                                                    }

                                                                    // Se toma encuenta los datos del mes para el promedio cuando haya planeacion y ejecucion
                                                                    if($value['periodo'][explode(":", $key)[0]]['ejecutadas'] > 0 || $value['periodo'][explode(":", $key)[0]]['planeadas'] > 0)
                                                                        $divisor++;

                                                                    $colspan++;
                                                                    $indice++;
                                                                }
                                                                if($colspan <= 3){
                                                                    $divisor = ($divisor == 0) ? 1:$divisor;
                                                                    // Si hay campo de planeacion se obtiene promedio
                                                                    if($value['campo_planeacion'] == 'S'){                                                    
                                                                        $total = number_format($valor/$divisor);
                                                                        ?>
                                                                            <td class="text-center" colspan="<?=$colspan?>"><b>trim <?=$letras[$trimestre[$indice - 1]].'<br>'.$total.'%'?></b></td>
                                                                        <?php
                                                                        $array_datos_grafica[] = ['periodos' => 'Trimestre '.$letras[$trimestre[$indice - 1]], 'valor' => $total];
                                                                    }
                                                                    else{
                                                                        ?>
                                                                            <td class="text-center" colspan="<?=$colspan?>"><b>trim <?=$letras[$trimestre[$indice - 1]].'<br>'.$valor?></b></td>
                                                                        <?php
                                                                        $array_datos_grafica[] = ['periodos' => 'Trimestre '.$letras[$trimestre[$indice - 1]], 'valor' => $valor];
                                                                    }
                                                                }
                                                            ?>
                                                        </tr>
                                                    </tbody>
                                                    <?php if(!$value['automatico']){ ?>
                                                        <tfoot>
                                                            <tr class="text-center"><td colspan="13"><button class="btn btn-success" onclick="Guardar(<?=$value['id_indicador_pesv']?>)">Guardar</button></td></tr>
                                                        </tfoot>
                                                    <?php } ?>
                                                </table>
                                            </div>
                                            <hr/>
                                            <!--Se muestra grafica indicador -->
                                            <?php   
                                                if($i==$id_elemento_seleccionado){
                                                    $token=Yii::$app->params['token_power_bi'];
                                                    $n=md5($token.$value['id_indicador_pesv']);
                                                     // print_r($n);

                                                    if($value['link']){
                                                        $URL=$_SERVER['SCRIPT_URI'].'../../../views/indicadoresgestion/redireccionamiento/index.php';
                                                        ?>
                                                            <!--publicado desde ctorres power bi pro -->

                                                            <iframe  id="powerbi" name="powerbi" security="restricted" width="100%" height="600.5" src="<?=$URL?>?n=<?=$n?>&i=<?=$value['id_indicador_pesv']?>" frameborder="0" allowFullScreen="true"></iframe>
                                                        <?php 
                                                    }else{
                                                        $series = [];
                                                        foreach ($array_datos_grafica as $key => $data) {
                                                            // if($value['codigo'] == 6 && $data['valor'] == 0)
                                                            //         $data['valor'] = 100;

                                                            $series[] = [
                                                                'type' => 'column', 
                                                                'name' => $data['periodos'],
                                                                'data' =>  [floatval($data['valor'])],
                                                                'dataLabels' => ['enabled' => true],
                                                                'color' => '#2E2E2E',
                                                            ];
                                                        }


                                                        $plotBands = [];
                                                        $nivel_optimo = explode("y", trim(str_replace('%', '', $value['nivel_optimo'])));
                                                        $plotBands[] = [
                                                            'color'=> '#5cb85c', // Color value
                                                            'from'=> isset($nivel_optimo[0])?$nivel_optimo[0]:0, // Start of band
                                                            'to' => isset($nivel_optimo[1])?$nivel_optimo[1]:0,// End of band
                                                        ];

                                                        $nivel_aceptable = explode("y", trim(str_replace('%', '', $value['nivel_aceptable'])));
                                                        $plotBands[] = [
                                                            'color'=> '#FEF201', // Color value
                                                            'from'=> isset($nivel_aceptable[0])?$nivel_aceptable[0]:0, // Start of band
                                                            'to' => isset($nivel_aceptable[1])?$nivel_aceptable[1]:0,// End of band
                                                        ];


                                                        $nivel_insuficiente = explode("<", trim(str_replace('%', '', $value['nivel_insuficiente'])));
                                                        $plotBands[] = [
                                                            'color'=> '#CE0C22', // Color value
                                                            'from'=> isset($nivel_insuficiente[0])?$nivel_insuficiente[0]:0, // Start of band
                                                            'to' => isset($nivel_insuficiente[1])?$nivel_insuficiente[1]:0,// End of band
                                                        ];

                                                        $nivel_insuficiente = explode(">", trim(str_replace('%', '', $value['nivel_insuficiente'])));
                                                        // echo !empty($nivel_insuficiente[0])?$nivel_insuficiente[0]:5;
                                                        $plotBands[] = [
                                                            'color'=> '#CE0C22', // Color value
                                                            'from'=> isset($nivel_insuficiente[1])?$nivel_insuficiente[1]:0, // Start of band
                                                            'to' => !empty($nivel_insuficiente[0])?$nivel_insuficiente[0]:1000,// End of band
                                                        ];

                                                        echo Highcharts::widget([
                                                            'scripts' => [
                                                                'modules/exporting',
                                                                'themes/grid-light',
                                                            ],
                                                            'options' => [
                                                                'title' => [
                                                                    'text' => "<b>".strtoupper($array_unidad[$value['unidad_medida']])."</b>",
                                                                ],
                                                                'xAxis' => [
                                                                    'categories' => [''],
                                                                ],
                                                                'yAxis' => [
                                                                    'plotBands' => $plotBands,
                                                                    'min'=> 0, 
                                                                    //'max'=> 100,
                                                                    'endOnTick'=> false,
                                                                    'tickPixelInterval'=> 30,
                                                                ],
                                                                'labels' => [
                                                                    'items' => [
                                                                        [
                                                                            'html' => $value['unidad_medida'],
                                                                            'style' => [
                                                                                'left' => '50px',
                                                                                'top' => '18px',
                                                                                'color' => new JsExpression('(Highcharts.theme && Highcharts.theme.textColor) || "black"'),
                                                                            ],
                                                                        ],
                                                                    ],
                                                                ],
                                                                'series' => $series,
                                                            ]
                                                        ]);                                            
                                                    }


                                                }  
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                $i++;
                                $expanded = '';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
	Modal::begin([
		'id' => 'myModal',
		'header' => '',
		'footer' => '',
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

<script type="text/javascript">
function Guardar(id){//alert(id)
    var $btn = $("#Guardar").button('loading');
    cad_plan = '';cad_eje='';valido = 1;datos_periodo_planeadas = [];datos_periodo_ejecutadas = [];
    $("#tabla-indicador-"+id +" tbody :input").each(function(){//console.log($(this).attr('id')+' '+$(this).attr('name')+' '+$(this).val());
        if($(this).attr('name')=='planeada'){
            cad_plan+= $(this).attr('id')+'=>'+$(this).val()+",";
            datos_periodo_planeadas[datos_periodo_planeadas.length] = $(this).val();
        }
        if($(this).attr('name')=='ejecutada'){
            cad_eje+= $(this).attr('id')+'=>'+$(this).val()+",";
            datos_periodo_ejecutadas[datos_periodo_ejecutadas.length] = $(this).val();
        }

        if(!$(this).val() || $(this).val()=='' || $(this).val() < 0)
            valido = 0;

        if (!/^([0-9])*$/.test($(this).val()))
            valido = 0;
    });
    var data = [];
    if(valido == 0){
        data['msg'] = '<label>Error en información. Revisela por favor</label>';
        lanzaRespuesta('<label>GUARDAR INDICADOR</label>', data);
        $("#Guardar").button('reset');
        return;
    }

    $.each(datos_periodo_planeadas, function( index, value ) {
        if(parseInt(value) < parseInt(datos_periodo_ejecutadas[index]))
            valido = 0;
    });
    if(valido == 0){
        data['msg'] = "<label>Los datos de <b><em>planeación</em></b> deben ser mayores a los de <b><em>ejecución</em></b></label>";
        lanzaRespuesta('<label>GUARDAR INDICADOR</label>', data)
        $("#Guardar").button('reset');
        return;
    }

    $.ajax({
        url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=fortalecimiento%2Fguardadoindicadores' ?>',
        type: 'post',
        dataType: "json",
        data: {'id_indicador_pesv': id, 'cad_plan': cad_plan, 'cad_eje': cad_eje},
        success: function (data) {
            lanzaRespuesta(null, data);
            $("#Guardar").button('reset');
        }
    });
}
function descargaExcel(id){
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="modulo" value="indicadores" />' +
      '<input type="text" name="tipo" value="<?=$tipo?>" />' +
      '<input type="text" name="id" value="' + id + '" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();
}
function enviarformulario(id){

        
    // console.log($array_respuesta);
    var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=fortalecimiento%2Fresultado';
    var form = $('<form class="hide" action="' + url + '" method="post">' +
      '<input type="text" name="id_seleccionado" value="' + id + '" />' +
      '<input type="text" name="id" value="<?=$id_elemento_padre?>" />' +
      '</form>');
    $('body').append(form);
    $(form).submit();

        // $("#Datos").submit();
    }
</script>