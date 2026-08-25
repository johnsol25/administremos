<?php

use yii\helpers\Html;
use kartik\select2\Select2;
use kartik\date\DatePicker; //http://demos.krajee.com/widget-details/datepicker
use yii\helpers\Url;
use yii\bootstrap\Modal;

// http://techbloghunting.com/2017/05/27/yii2-google-maps-api/
use dosamigos\google\maps\Map;
use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\services\DirectionsWayPoint;
use dosamigos\google\maps\services\TravelMode;
use dosamigos\google\maps\overlays\PolylineOptions;
use dosamigos\google\maps\services\DirectionsRenderer;
use dosamigos\google\maps\services\DirectionsService;
use dosamigos\google\maps\overlays\InfoWindow;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\services\DirectionsRequest;
use dosamigos\google\maps\overlays\Polygon;
use dosamigos\google\maps\layers\BicyclingLayer;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Recorridos-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

date_default_timezone_set('America/Bogota');

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

/*//Consumo WS Gps
$soapURL = "http://200.69.110.111/WSAdministremos/index.php?r=administremos/wsdl";
$date_ini = date('Y-m-d');
$limite_registros = 10;
$headers = @get_headers($soapURL);
sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
$accepted_response = array( 200, 301, 302 );
if( in_array( $httpcode, $accepted_response ) ) {
    $auth = array(
        'UserName' => '1',
        'Password' => 'adminsigm2018+*',
        'key' => '1234TYHU',
        'token' => '3a3190769d0e8add9b95510f47651655'
    );

    $parametros = array('fecha_inicio' => $date_ini.' 00:00:00', 'fecha_fin' => $date_ini.' 23:59:59', 'id_cliente' => 56,'id_vehiculo' => '359231038713242');

    $header = new SoapHeader('http://cmd-it.dk/','Auth', $auth, true);
    $client = new SoapClient($soapURL,array('wsdl_cache' => 0, 'trace' => true));
    $client->__setSoapHeaders($header);

    //Se consume metodo de recorridos
    $result_recorridos = json_decode($client->getRecorridos($parametros));
    // echo "<pre>";print_r($result_recorridos);die;

    if(!isset($result_recorridos->code)){
        echo "Error de conexión servicio GPS";die;
    }else{
        if($result_recorridos->code !== '00'){
            echo "Error al consultar en servicio GPS";die;
        }else{
            if(!isset($result_recorridos->response) || empty($result_recorridos->response)){
                echo "Error en datos consultados en servicio GPS";die;
            }else{
                // echo "<pre>";print_r($result_recorridos->response);die;
                $result_recorridos->response = array_reverse($result_recorridos->response);

                $i=0;
                foreach ($result_recorridos->response as $key => $value) {
                    if($i<$limite_registros){
                        $variables[] = ['fecha'=>$value->fecha_creacion, 'vehiculo' => $value->vehiculo, 'ubicacion' => $value->ubicacion, 'kms'=>$value->kilometraje, 'vel' => $value->velocidad, 'coord' => $value->coordenadas];
                    }
                    $i++;
                }
            }
        }
    }

    //Se consume metodo de eventos
    $result_eventos = json_decode($client->getEventos($parametros));
    // echo "<pre>";print_r($result_eventos);die;

    if(!isset($result_eventos->code)){
        echo "Error de conexión servicio GPS";die;
    }else{
        if($result_eventos->code !== '00'){
            echo "Error al consultar en servicio GPS";die;
        }else{
            if(!isset($result_eventos->response) || empty($result_eventos->response)){
                echo "Error en datos consultados en servicio GPS";die;
            }else{
                // echo "<pre>";print_r($result_eventos->response);
                $result_eventos->response = array_reverse($result_eventos->response);

                $i=0;
                foreach ($result_eventos->response as $key => $value) {
                    if($i<$limite_registros){
                        $variables_eventos[] = ['fecha'=>$value->fecha_creacion, 'vehiculo' => $value->vehiculo, 'ubicacion' => $value->ubicacion, 'evento'=>$value->evento];
                    }
                    $i++;
                }
            }
        }
    }
} else {
    echo "Error de conexión contacte con el administrador";die;
}*/

//-----------------datos demo
    $date_ini = date('Y-m-d');
    $limite_registros = 10;
    $result_recorridos = [
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-95 minute')),'vehiculo'=>'12', 'ubicacion' => 'Teusaquillo', 'kilometraje' => 120345, 'velocidad' => 0, 'coordenadas' =>'-74.0794938|4.6329252'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-85 minute')),'vehiculo'=>'12', 'ubicacion' => 'Teusaquillo', 'kilometraje' => 120356, 'velocidad' => 0, 'coordenadas' =>'-74.111080|4.575832'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-75 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bogota, centro', 'kilometraje' => 120375, 'velocidad' => 30, 'coordenadas' =>'-74.203673|4.638057'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-65 minute')),'vehiculo'=>'12', 'ubicacion' => 'Ciudad jardín', 'kilometraje' => 120425, 'velocidad' => 50, 'coordenadas' =>'-74.1384868|4.5709435'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-55 minute')),'vehiculo'=>'12', 'ubicacion' => 'Tunjuelito', 'kilometraje' => 120445, 'velocidad' => 20, 'coordenadas' =>'-74.1447321|4.5855467'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-45 minute')),'vehiculo'=>'12', 'ubicacion' => 'Avenida Boyacá', 'kilometraje' => 120450, 'velocidad' => 5, 'coordenadas' =>'-74.1566849|4.5909538'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-35 minute')),'vehiculo'=>'12', 'ubicacion' => 'Nuevo Muzu', 'kilometraje' => 120458, 'velocidad' => 0, 'coordenadas' =>'-74.1566849|4.5856303'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-25 minute')),'vehiculo'=>'12', 'ubicacion' => 'Nuevo Muzu', 'kilometraje' => 120463, 'velocidad' => 0, 'coordenadas' =>'-74.1794142|4.6048319'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-15 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bosa', 'kilometraje' => 120470, 'velocidad' => 12, 'coordenadas' =>'-74.0901774|4.624832'],
        ['fecha_creacion' => date('Y-m-d H:i:s',strtotime('-5 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bogota, sur', 'kilometraje' => 120492, 'velocidad' => 7, 'coordenadas' =>'-74.083675|4.602458'],
    ];
    $i=0;

    foreach ($result_recorridos as $key => $value) {//echo "<pre>";print_r($value);die;
        if($i<$limite_registros){
            $variables[] = ['fecha'=>$value['fecha_creacion'], 'vehiculo' => $value['vehiculo'], 'ubicacion' => $value['ubicacion'], 'kms'=>$value['kilometraje'], 'vel' => $value['velocidad'], 'coord' => $value['coordenadas']];
        }
        $i++;
    }

    $result_eventos = [
        ['fecha_creacion' => date('Y-m-d H:i:10',strtotime('-6 hour')),'vehiculo'=>'12', 'ubicacion' => 'Chapinero', 'evento' => 'Encendido vehículo'],
        ['fecha_creacion' => date('Y-m-d H:i:34',strtotime('-290 minute')),'vehiculo'=>'12', 'ubicacion' => 'Teusaquillo', 'evento' => 'Apagado vehículo'],
        ['fecha_creacion' => date('Y-m-d H:i:05',strtotime('-280 minute')),'vehiculo'=>'12', 'ubicacion' => 'Teusaquillo', 'evento' => 'Encendido vehículo'],
        ['fecha_creacion' => date('Y-m-d H:i:47',strtotime('-4 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bogota, sur', 'evento' => 'Apagado vehículo'],
        ['fecha_creacion' => date('Y-m-d H:i:05',strtotime('-1 minute')),'vehiculo'=>'12', 'ubicacion' => 'Bogota, sur', 'evento' => 'Encendido vehículo'],
    ];

    $i=0;
    foreach ($result_eventos as $key => $value) {
        if($i<$limite_registros){
            $variables_eventos[] = ['fecha'=>$value['fecha_creacion'], 'vehiculo' => $value['vehiculo'], 'ubicacion' => $value['ubicacion'], 'evento'=>$value['evento']];
        }
        $i++;
    }
//---------datos demo
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
		.wrapper {
			margin-top: 50px;
			margin-bottom: 20px;
			min-height: 650px;
		}

		#export_content{
			display: none  !important;
		}
	</style>
</head>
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
<body>
<div class = "container" id="container_panel">
    <div class="container">
        <?= $objetos->MenuPrincipal($array_menu);?>
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body">
                    <form action="#" method="post">
                        <div class="col-md-12 clearfix"></div>
                        <div class="col-md-5 text-left">
                            <div class="col-md-12 text-left"><label>Vehículo</label></div>
                            <div class="col-md-12 text-left">
                                <?php
                                    $array = [];
                                    foreach ($vehiculos_empresa as $key => $value) {
                                        foreach ($value as $key1 => $value1) {
                                            if($key1 <> 'nombre')
                                                $array[$value['nombre']] = $value1;
                                        }
                                    }

                                    echo Select2::widget([
                                        'name' => 'vehiculo',
                                        'data' => $array,
                                        'language' => 'es',
                                        'value' => 1, 
                                        'options' => [
                                            'placeholder' => 'Seleccione vehículo ...',
                                        ],
                                        'pluginOptions' => ['allowClear' => true],
                                        'pluginEvents' => [
                                           "select2:select" => "function() {
                                                $('#alistamiento-id_activo').val(this.value);
                                            }",

                                           "select2:unselect" => "function() {
                                                $('#alistamiento-id_activo').val('');
                                            }" 
                                        ]
                                    ]);
                                ?>
                            </div>

                        </div>

                        <div class="col-md-3 text-left">
                            <div class="col-md-12 text-left"><label>Fecha</label></div>
                            <div class="col-md-12 text-left">
                                <?php
                                    echo DatePicker::widget([
                                        'name' => 'fecha_inicial',
                                        'id' => 'fecha_inicial',
                                        // 'type' => DatePicker::TYPE_INPUT,
                                        'options' => ['placeholder' => 'Fecha inicial'],
                                        'value' => $date_ini,
                                        'language' => 'es',
                                        'readonly' => true,
                                        'pluginOptions' => [
                                            'format' => 'yyyy-mm-dd',
                                            'autoclose' => true,
                                            'todayHighlight' => true,
                                            'autoWidget' => true,
                                            'endDate' => date('Y-m-d'),
                                        ],
                                        'pluginEvents' => [
                                           "changeDate" => "function(e) {
                                            }"
                                        ]
                                    ]);
                                ?>
                            </div>
                        </div>

                        <div class="col-md-1 text-left">
                            <div class="col-md-12 text-left"><label><br/></label></div>
                            <div class="col-md-12 text-left">
                                <button id="Enviar" type="submit" class="btn btn-primary">Buscar</button>
                            </div>
                        </div>

                        <div class="col-md-3 text-left">
                            <div class="col-md-12 text-left"><label><br/></label></div>
                            <div class="col-md-12 text-left">
                                <?php 
                                    $array_cargo = array('dia' => 'Hoy', 'semana' => 'Esta semana', 'mensual' => 'Este mes');
                                    echo Select2::widget([
                                        'id' => 'reportes',
                                        'name' => 'reportes',
                                        'data' => $array_cargo,
                                        'language' => 'es',
                                        'options' => [
                                            'placeholder' => 'Descargar Reporte',
                                            'width'=> '200px',
                                            'data-id' => 'Cargo',
                                        ],
                                        'pluginOptions' => ['allowClear' => true],
                                        'pluginEvents' => [
                                           "select2:select" => "function() {
                                                descargaReporte(this.value);
                                            }",
                                           "select2:unselect" => "function() {
                                            }" 
                                        ]
                                    ]);
                                ?>
                            </div>
                        </div>

                        <div class="col-md-12 clearfix"><br></div>

    					<div class="col-md-12" style="overflow-x:auto;">

    						<?php
                                $data = explode("|", $variables[0]['coord']);
                                $centro = new LatLng(['lat' => $data[1], 'lng' => $data[0]]);
    							$map = new Map([
    							    'center' => $centro,
    							    'zoom' => 11,
                                    'width' => '100%',
                                    'height' => '400',
    							]);

                                $coordenada1 = explode('|', $variables[0]['coord']);
                                for($i=0; $i<count($variables);){
                                    $coord_aux = explode('|', $variables[$i]['coord']);
                                    $coord = new LatLng(['lat' => $coord_aux[1], 'lng' => $coord_aux[0]]);
                                    $data = $variables[$i];

                                    // Lets add a marker now
                                    $marker = new Marker([
                                        'position' => $coord,
                                        //icon
                                        'title' => 'Ultima Ubicación vehículo '.$data['vehiculo'],
                                    ]);

                                    $marker->attachInfoWindow(
                                        new InfoWindow([
                                            'content' => '<p><b>ÚLTIMO REPORTE</b></p>
                                                          <p><b>Dirección:</b> '.$data['ubicacion'].'</p>
                                                          <p><b>Vehículo:</b>  '.$data['vehiculo'].'</p>
                                                          <p><b>Kilometraje:</b>  '.$data['kms'].'</p>
                                                          <p><b>Velocidad:</b>  '.$data['vel'].' k/h</p>
                                                          ',
                                        ])
                                    );
                                    $map->addOverlay($marker);
                                    $coordenada2 = explode('|', $variables[$i++]['coord']);
                                    $home = new LatLng(['lat' => $coordenada1[1], 'lng' => $coordenada1[0]]);
                                    $school = new LatLng(['lat' => $coordenada2[1], 'lng' => $coordenada2[0]]);  

                                    // setup just one waypoint (Google allows a max of 8)
                                    $waypoints = [
                                        new DirectionsWayPoint(['location' => $school])
                                    ];

                                    $directionsRequest = new DirectionsRequest([
                                        'origin' => $home,
                                        'destination' => $school,
                                        // 'waypoints' => $waypoints,
                                        'travelMode' => TravelMode::DRIVING
                                    ]);

                                    // Lets configure the polyline that renders the direction
                                    $polylineOptions = new PolylineOptions([
                                        'strokeColor' => '#FFAA00',
                                        'draggable' => false,
                                    ]);

                                    // Now the renderer
                                    $directionsRenderer = new DirectionsRenderer([
                                        'map' => $map->getName(),
                                        'polylineOptions' => $polylineOptions,
                                        'suppressMarkers'=> true,
                                    ]);

                                    // Finally the directions service
                                    $directionsService = new DirectionsService([
                                        'directionsRenderer' => $directionsRenderer,
                                        'directionsRequest' => $directionsRequest
                                    ]);
                                    // Thats it, append the resulting script to the map
                                    // $map->appendScript($directionsService->getJs());
                                    $coordenada1 = $coordenada2;
                                }
    							echo $map->display();
    						?>
    					</div>

                        <div class="col-md-12 clearfix"><br></div>

    					<div class="col-md-12" style="overflow-x:auto;">
                            <h4 class="text-center"><label><b>ÚLTIMOS <?=$limite_registros?> REPORTES REGISTRADOS</b></label></h4>
                            <table class="table text-center" style="font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>">
                                <thead>
                                    <tr>
                                        <th class="text-center"><label>Fecha Reporte</label></th>
                                        <th class="text-center"><label>Vehículo</label></th>
                                        <th class="text-center"><label>Ubicación</label></th>
                                        <th class="text-center"><label>Kilometraje</label></th>
                                        <th class="text-center"><label>Velocidad (k/h)</label></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                        foreach ($variables as $key => $value) {
                                            ?>
                                            <tr>
                                                <td><?=$value['fecha']?></td>
                                                <td><?=$value['vehiculo']?></td>
                                                <td><?=$value['ubicacion']?></td>
                                                <td><?=$value['kms']?></td>
                                                <td><?=$value['vel']?></td>
                                            </tr>
                                            <?php
                                        }
                                    ?>
                                </tbody>
                            </table>
    					</div>

                        <div class="col-md-12" style="overflow-x:auto;">
                            <h4 class="text-center"><label><b>ÚLTIMOS <?=$limite_registros?> EVENTOS REGISTRADOS</b></label></h4>
                            <table class="table text-center" style="font-size: <?=Yii::$app->params['tamanio_letra_tabla']?>">
                                <thead>
                                    <tr>
                                        <th class="text-center"><label>Fecha Reporte</label></th>
                                        <th class="text-center"><label>Vehículo</label></th>
                                        <th class="text-center"><label>Ubicación</label></th>
                                        <th class="text-center"><label>Evento</label></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                        foreach ($variables_eventos as $key => $value) {
                                            ?>
                                            <tr>
                                                <td><?=$value['fecha']?></td>
                                                <td><?=$value['vehiculo']?></td>
                                                <td><?=$value['ubicacion']?></td>
                                                <td><?=$value['evento']?></td>
                                            </tr>
                                            <?php
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
<script type="text/javascript">
	function descargaReporte(id){
		var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=vehiculo%2Freportegps';
		var form = $('<form class="hide" action="' + url + '" method="post">' +
		  '<input type="text" name="lapso" value="' + $('#reportes').val() + '" />' +
		  '</form>');
		$('body').append(form);
		$(form).submit();
		$('#reportes').val('').trigger('change');
	}
</script>