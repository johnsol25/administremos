<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista Lista_tareas-vehiculo");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();
// echo "<pre>";print_r($tareas);
// echo "<pre>";print_r($permisos);die;
?>

<style type="text/css">
	body{
		overflow-x: hidden;
	}

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

    textarea {
        resize: none;
    }

	#scroll-button-left{
		position: fixed;
		float: left;
		top:calc(100vh - 300px);
		padding: 8px !important;
		left: 50px;
		border-style: double;
		background-color: #F1F1F1;
		border-color: #F1F1F1;
		color: #000;
		z-index: 1;
		cursor: pointer;
	}

	#scroll-button-right{
		position: fixed;
		float: right;
		top: calc(100vh - 300px);
		padding: 8px !important;
		right: 50px;
		border-style: double;
		background-color: #F1F1F1;
		border-color: #F1F1F1;
		color: #000;
		z-index: 1;
		cursor: pointer;
	}

	#scroll-button-left:hover, #scroll-button-right:hover {
		border-style: double;
		background-color: #C1C1C1;
		border-color: #C1C1C1;
		color: #F1F1F1;
		opacity: 0.9;
	}
</style>
</div>
<?php
    Modal::begin([
        'id' => 'myModal',
        'header' => '',
        'footer' => '',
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

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);

    echo "<div id='updateModalContent'></div>";

    Modal::end();
?>
<body onload="removeObjGridView()">
	<div class = "container" id="container_panel">
		<div class="container">
			<?= $objetos->MenuPrincipal($array_menu);?>
		</div>
		<div class="wrapper">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
					<div class="panel-body">
						<div class="panel panel-default">
						  <div class="panel-heading"><label>LISTA TAREAS</label></div>
						  <div id="div_lista_tareas" class="panel-body">
							<span id="scroll-button-left" class="img-thumbnail glyphicon glyphicon-triangle-left" data-toggle="tooltip" data-placement="right" data-html="true" title="<label><small>Haga click para desplazarse a la izquierda</small></label>" aria-hidden="true"></span>
							<span id="scroll-button-right" class="img-thumbnail glyphicon glyphicon-triangle-right" data-toggle="tooltip" data-placement="left" data-html="true" title="<label><small>Haga click para desplazarse a la derecha</small></label>"  aria-hidden="true"></span>
							<?=Yii::$app->controller->renderPartial('tablaCreacionTareas', array('envio'=> true, 'permisos' => $permisos, 'metodo' => $metodo, 'filtro' => $filtro));?>
						  </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
<script type="text/javascript">
	var scrollInterval;
	$(document).ready(function(){
		 $('[data-toggle="tooltip"]').tooltip();

        // Evento cuando se presiona el botón de scroll hacia izquierda
        $('#scroll-button-left').mousedown(function() {
            scrollInterval = setInterval(FscrollLeft, 50);
        });

        // Evento cuando se suelta el botón de scroll hacia derecha
        $('#scroll-button-left').mouseup(function() {
            clearInterval(scrollInterval);
        });

		// Oculta el tooltip después de 2 segundos, despues que se ponga el puntero encima del boton
		$("#scroll-button-left").hover(function() {
			setTimeout(function(){
				$("#scroll-button-left").tooltip('hide'); 
			}, 1500);
		});

        // Evento cuando se presiona el botón de scroll
        $('#scroll-button-right').mousedown(function() {
            scrollInterval = setInterval(FscrollRight, 50);
        });

        // Evento cuando se suelta el botón de scroll
        $('#scroll-button-right').mouseup(function() {
            clearInterval(scrollInterval);
        });

		// Oculta el tooltip después de 2 segundos, despues que se ponga el puntero encima del boton
		$("#scroll-button-right").hover(function() {
			setTimeout(function(){
				$("#scroll-button-right").tooltip('hide'); 
			}, 1500);
		});
	});

	// Función para hacer scroll hacia arriba
	function FscrollLeft() {
		$('#tabla_partes-container').animate({ scrollLeft: '-=30' }, 10);
	}

	// Función para hacer scroll hacia abajo
	function FscrollRight() {
		$('#tabla_partes-container').animate({ scrollLeft: '+=30' }, 50);
	}

	/*
	** Se elimina capaa que revienta la vista de la tabla
	*/
	function removeObjGridView(){
		$('#loading').addClass('hide');
		$('div.rc-handle-container').remove();
	}
/*
var titulo_msj = 'CREACIÓN SOLICITUD';
$(document).ready(function(){
    $('#BtCrear').click(function () {
        var $btn = $('#BtCrear').button('loading');
        var resp = [];
        if( $('#TareaSolicitud tbody tr').length == 0){
            resp['msg'] = '<label>La solicitud debe tener al menos una tarea.</label>'
            lanzaRespuesta(titulo_msj, resp);
            $btn.button('reset');
            return false;
        }

        var lista_tareas = '';
        $('#TareaSolicitud tbody tr').each(function() {
            lista_tareas+= this.id+";";
        });

        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fcreacionsolicitudtrabajo'?>',
            type: 'post',
            dataType: "json",
            data: {'tareas' : lista_tareas, 'observacion': $('#observacion').val()},
            success: function (data) {
                lanzaRespuesta('CREACIÓN TAREAS', data);
                $btn.button('reset');
                if(data.success == 1){
                    $('#myModal .modal-footer').html('<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:location.reload()">Cerrar</button>');  
                }
            }
        });
    });
});

function AgregarAll(){
    var data = [];
    var lista_aprobar = '';
    
    $("#div_lista_tareas table tbody input:checkbox:checked").each(function (index) {
        var datos;var obj = [];

        lista_aprobar+= $(this).attr('id').replace('chk_','')+';';
        // datos = $(this).attr('data-model').replace('{','').split(',');
        datos = $(this).attr('data-model').replace('{','').split('","');

        id_tarea = datos[0].split(':');
        id_activo = datos[1].split(':');
        tarea = datos[7].split(':');
        fecha_inicio = datos[8].split(':');

        obj.push({
            'id_tarea' : id_tarea[1].replace(/"/g,''),
            'id_activo' : id_activo[1].replace(/"/g,''),
            'tarea' : tarea[1].replace(/"/g,''),
            'fecha_inicio' : fecha_inicio[1].replace(/"/g,''),
        });
        obj = obj[0];

        AgregaSolicitud(obj);
    });

    if(lista_aprobar == ''){
        data['success'] = 0;
        data['msg'] = '<label>Debe elegir por lo menos una tarea.</label>';
        lanzaRespuesta('APROBACIÓN TAREAS', data);
        return false;
    }
}

function AgregaSolicitud(obj){
    validacion = 'S';
    $('#TareaSolicitud tbody tr').each(function() {
        if(this.id == obj.id_tarea){
            validacion = 'N';
        }
    });

    data = [];
    if(validacion == 'N'){
        data['msg'] = '<label>La tarea '+obj.tarea+' ya existe en la solicitud</label>';
        lanzaRespuesta('AGREGAR TAREA A SOLICITUD', data);
        return false;
    }

    var fila = '<tr id = "'+obj.id_tarea+'"><th scope="row" class="text-center">'+obj.id_activo+'</th><td id = "novedad">'+obj.tarea+'</td><td id = "instruccion_recibida">'+obj.fecha_inicio+'</td><th class="text-center"><span id = "'+obj.id_tarea+'" class="glyphicon glyphicon-remove text-danger" aria-hidden="true" onclick="quitar_tarea(this.id)"></span></th></tr>';
    $('#TareaSolicitud tbody').append(fila);


    data['success'] = 1;
    data['msg'] = '<label>Tarea(s) agregada(s) a la solicitud correctamente</label>';
    lanzaRespuesta('ASIGNACIÓN TAREAS', data, false);
    return false;
}

var id_borrar = '';
function quitar_tarea(id_fila){
    id_borrar = id_fila;
    lanzaConfirmacion('Eliminación taraea','Realmente desea eliminar esta tarea', 'eliminar()');
}

function eliminar(){
    $("#TareaSolicitud tbody #"+id_borrar).remove();
    id_borrar = '';
    $('#myModal').modal('hide');
}
*/
</script>