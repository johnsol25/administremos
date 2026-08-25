<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\widgets\DetailView;
use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
use yii\web\JsExpression;
use yii\bootstrap\Modal;

/* @var $this yii\web\View */
/* @var $model app\models\TareaTeorica */
// echo "<pre>";print_r($datos);die;
if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del usuario ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista view-proveedor");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;
$this->params['breadcrumbs'][] = $this->title;

use app\controllers\FuncionesController;
$objetos = new FuncionesController();
// echo "<pre>permisos: ";print_r($permisos);die;
// echo "<pre>items: ";print_r($items);die;
// unset($permisos[2]);
// unset($permisos[3]);
?>
<style type="text/css">
    .wrapper {
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

	table {
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.1em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		vertical-align: middle;
	}

	.table-responsive {
		position: relative;
		max-height: 600px; /* ajusta el alto según tu necesidad */
		overflow-y: auto;
		overflow-x: auto;
	}

	/* Encabezado y pie fijos */
	.table thead th {
		position: sticky;
		top: 0;
		background: #f8f9fa; /* color del fondo del encabezado */
		z-index: 2; /* asegura que quede sobre las celdas */
	}

	/* Pie fijo */
	.table tfoot th {
		position: sticky;
		bottom: 0;
		background: #f8f9fa; /* color del fondo del pie */
		z-index: 1;
	}

	/* Opcional: mejora visual del scroll */
	.table-responsive::-webkit-scrollbar {
		height: 8px;
		width: 8px;
	}
	.table-responsive::-webkit-scrollbar-thumb {
		background: #ccc;
		border-radius: 4px;
	}

	/* Estilo cuando hay scroll */
	.table-responsive.scrolled thead th {
		box-shadow: 0 -3px 5px rgba(0, 0, 0, 0.2);
		background: #e9ecef;
	}

	.table-responsive.scrolled tfoot th {
		box-shadow: 0 -3px 5px rgba(0, 0, 0, 0.2);
		background: #e9ecef;
	}
</style>
<div class = "container" id="container_panel">
	<div class="container">
		<?= $objetos->MenuPrincipal($array_menu);?>
	</div>

	<div class="wrapper">
		<div class="col-md-12">
			<div class="panel panel-default">
				<div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
				<div class="panel-body" style="overflow-x:auto;">
					<?php
						$productos = [];
						$item_aux = $items;
						$items = [];
						$productos = [];
						$lista_clientes = [];
						$lista_productos = [];
						$lista_cantidades_pedidas = [];
						foreach ($item_aux as $prod) {
							// clave compuesta para agrupar
							$key = $prod['id_detalle_transaccion_parte'] . '-' . $prod['id_cliente'];

							// si no existe el grupo, se crea
							if (!isset($items[$key])) {
								$items[$key] = [
									'fecha_transaccion' => $prod['fecha_transaccion'],	
									'hora_transaccion' => $prod['hora_transaccion'],	
									'id_detalle_transaccion_parte' => $prod['id_detalle_transaccion_parte'],
									'codigo_doc' => $prod['codigo_doc'],
									'id_cliente' => $prod['id_cliente'],
									'cliente' => $prod['cliente'],
									'ubicacion_sucursal' => $prod['ubicacion_sucursal'],
									'observacion_transaccion' => $prod['observacion_transaccion'],
									'productos' => [] // ← aquí se agrupan los productos
								];
							}

							// agregamos el producto al grupo existente
							$items[$key]['productos'][$prod['id_parte_marca']] = [
								'id_parte_marca' => $prod['id_parte_marca'],
								'producto' => $prod['producto'],
								'cantidad_requerida' => $prod['cantidad_requerida'],
								'color' => $prod['color'],
								'comentario' => $prod['comentario'],
								'id_usuario' => $prod['id_usuario'],
								
							];

							$productos[$prod['id_parte_marca']] = [
								'id_parte_marca' => $prod['id_parte_marca'],
								'nombre' => $prod['producto']
							];

							$lista_productos[$prod['id_parte_marca']] = $prod['producto'];
							$lista_clientes[$prod['id_cliente']] = $prod['cliente'];
							$clientes[$prod['id_cliente']] = $prod['cliente'];

							$lista_cantidades_pedidas[$prod['cantidad_requerida']] = $prod['cantidad_requerida'];
						}

						// si quieres reindexar por número
						$items = array_values($items);

						uasort($productos, function($a, $b) {
							preg_match('/\((\d+)\)/', $a['nombre'], $ma);
							preg_match('/\((\d+)\)/', $b['nombre'], $mb);
							return ($ma[1] ?? 0) <=> ($mb[1] ?? 0);
						});

						$sumxproducto = [];
					?>

					<?= Html::a('<span class="glyphicon glyphicon-search" aria-hidden="true"></span> Busqueda avanzada', ['requisicionmateriales'], ['class' => 'btn btn-default']) ?>
					<?= Html::a('<span class="glyphicon glyphicon-list" aria-hidden="true"></span> Lista requisiciones', ['listarequisiciones'], ['class' => 'btn btn-default']) ?>

					<div class = "row"><br/></div>

					<div class="row col-xs-12">
						<div class="panel panel-default">
							<div class="panel-body">
								<?php ActiveForm::begin(['action' => '', 'id' => 'filstos', 'method' => 'post',]);?>
									<div class="col-md-4 col-xs-12">
										<div class="col-md-12 col-xs-12">
											<label><b>Clientes</b></label><br>
											<?php
												echo Select2::widget([
													'id' => 'id_cliente',
													'name' => 'id_cliente',
													'data' => $lista_clientes,
													'value' => $filtros['id_cliente'],
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione cliente ...',
														'class' => 'requerido',
														'data-id' => 'Cliente',
													],
													'pluginOptions' => [
														'allowClear' => true, 
														'multiple' => true
													],
													'pluginEvents' => [
														"select2:select" => "function() {

														}",
														"select2:unselect" => "function() {

														}" 
													]
												]);
											?>
										</div>
									</div>
									<div class="col-md-4 col-xs-12">
										<div class="col-md-12 col-xs-12">
											<label><b>Productos</b></label><br/>
											<?php
												echo Select2::widget([
													'id' => 'id_parte_marca',
													'name' => 'id_parte_marca',
													'data' => $lista_productos,
													'value' => $filtros['id_parte_marca'],
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione producto ...',
														'class' => 'requerido',
														'data-id' => 'Producto',
														'multiple' => true,
													],
													'pluginOptions' => [
														'allowClear' => true, 
														'templateSelection' => new JsExpression('function (data) {
															return data.text + "\n"; // salto de línea
														}'),
													],
													'pluginEvents' => [
														"select2:select" => "function() {

														}",
														"select2:unselect" => "function() {

														}" 
													]
												]);
											?>
										</div>
									</div>
									<div class="col-md-4 col-xs-12">
										<div class="col-md-12 col-xs-12">
											<label><b>Cantidades Pedidas</b></label><br/>
											<?php
												echo Select2::widget([
													'id' => 'cantidad_requerida',
													'name' => 'cantidad_requerida',
													'data' => $lista_cantidades_pedidas,
													'value' => $filtros['cantidad_requerida'],
													'language' => 'es',
													'options' => [
														'placeholder' => 'Seleccione Cantidad ...',
														'class' => 'requerido',
														'data-id' => 'Cantidades',
														'multiple' => true,
													],
													'pluginOptions' => [
														'allowClear' => true, 
														'templateSelection' => new JsExpression('function (data) {
															return data.text + "\n"; // salto de línea
														}'),
													],
													'pluginEvents' => [
														"select2:select" => "function() {

														}",
														"select2:unselect" => "function() {

														}" 
													]
												]);
											?>
										</div>
									</div>
									<div class="col-md-4 col-xs-12"><br/></div>
									<div class="col-md-12 col-xs-12 text-center">
										<button type="submit" class="btn btn-xs btn-primary">Filtrar</button>
										<button type="button" id="reset" class="btn btn-xs btn-danger">Borrar Filtros</button>
									</div>
								<?php ActiveForm::end();?>
							</div>
						</div>
					</div>

					<div class="row col-xs-12"><br/></div>

					<div class="row col-xs-12">
						<?php
							$comentarios = [
								'transparent' => 'SIN COMENTARIO',
								'#c4262e' => 'PRIORIDAD',
								'#0EED3E' => 'CUMPLIDO',
								'#1ABDFF' => 'CUMPLIDO PARCIAL',
							];
						?>

						<table style="border:1px solid black">
							<tr>
								<?php foreach($comentarios AS $keyCom => $valCom){?>
									<td style="padding:10px; background-color:<?=$keyCom?>; color:<?=(($keyCom=='#c4262e')?'white':'black')?> "><label><?=$valCom?></label></td>
								<?php }?>
							</tr>
						</table>

						<div id="tablaScroll" class="table-responsive position-relative" style="overflow: auto;">
							<table class="table table-bordered table-hover mb-0">
								<thead class="">
									<tr>
										<th class="text-center;" style="vertical-align: middle;"><label>Fecha Transacción</label></th>
										<th class="text-center" style="vertical-align: middle;"><label>Código RQ</label></th>
										<th class="text-center"style="vertical-align: middle;"><label>Cliente</label></th>
										<th class="text-center" style="vertical-align: middle;"><label>Sucursal</label></th>
										<?php foreach ($productos as $p){ ?>
											<th class="text-center" style="vertical-align: middle;"><label><?= htmlspecialchars($p['nombre']) ?></label></th>
										<?php } ?>
										<th class="text-center" style="vertical-align: middle;"><label>Observación</label></th>
									</tr>
								</thead>
								<tbody>
									<?php
										foreach ($items AS $it){ ?>
											<tr>
												<td class="" style="vertical-align: middle;"><?= explode(" ",$it['fecha_transaccion'])[0] ?></td>
												<td class=""><?= htmlspecialchars($it['codigo_doc']) ?></td>
												<td class=""><?= htmlspecialchars($it['cliente']) ?></td>
												<td class=""><?= htmlspecialchars($it['ubicacion_sucursal']) ?></td>
												<?php
													if($productos){
														foreach($productos AS $key => $val){
															$sumxproducto[$key][] = $it['productos'][$key]['cantidad_requerida'];
															$font_color = 'black';
															if($it['productos'][$key]['color'] == '#c4262e'){
																$font_color = 'white';
															}

															?><td
																id="<?= $it['id_detalle_transaccion_parte'].'-'.$key.'-'.$it['id_cliente'] ?>"
																class="<?=($it['productos'][$key]['cantidad_requerida'])?'celda-editable':null?>"
																style="
																	text-align: center;
																	font-weight: bold;
																	background-color: <?=($it['productos'][$key]['color'])?$it['productos'][$key]['color']:'transparent'?>;
																	color: <?=$font_color?>;
																	cursor: <?=($it['productos'][$key]['cantidad_requerida'])?'pointer':'default'?>;
																	transition: 0.3s;
																	vertical-align: middle;
																"
																data-detatrans="<?= $it['id_detalle_transaccion_parte'] ?>" 
																data-producto="<?= $key?>"
																data-cliente="<?= $it['id_cliente']?>"
																title="<?=($it['productos'][$key]['id_usuario'])?$it['productos'][$key]['comentario'].' - '.$it['productos'][$key]['id_usuario']:null?>"
																data-comentario="<?= $it['productos'][$key]['comentario']?>"
																data-color="<?= $it['productos'][$key]['color']?>"
															>
																<span style="font-size:13px;">
																	<?=($it['productos'][$key]['cantidad_requerida']?number_format($it['productos'][$key]['cantidad_requerida'],0):null)?>
																</span>
															</td><?php
														}
													}
												?>
												<td class=""><?= htmlspecialchars($it['observacion_transaccion']) ?></td>
											</tr>
										<?php }
									?>
								</tbody>
								<tfoot>
									<tr>
										<th colspan="4" class="">TOTALES</th>
										<?php foreach ($productos AS $key => $val){ ?>
											<th style="text-align: center;"><?= $sumxproducto[$key] ? array_sum($sumxproducto[$key]) : 0 ?></th>
										<?php } ?>
										<th class=""></th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
    Modal::begin([
        'header'=>'<h5><b>Agregar Comentario </b></h5>',
        'footer'=>'
				<button onclick="crearComentario()" class="btn btn-xs btn-primary">Aceptar</button>
				<button id="Cancelar" name="Cancelar" class="btn btn-xs btn-default" class="close" data-dismiss="modal">Cancelar</button>
			',
        'id'=>'panel_comentario',
        'size'=>'modal-sm',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		echo '<div id="modalContent">';
			echo "
			<div class='row'>
				<div class='col-md-12 col-xs-12'><br/></div>
				<div class='col-md-12 col-xs-12'>
					<label>Comentario</label>";

					echo Select2::widget([
						'id' => 'color',
						'name' => 'color',
						'size' => Select2::SMALL,
						'data' => $comentarios,
						'value' => null,
						'language' => 'es',
						'options' => [
							'placeholder' => 'Seleccione ...',
						],
						'pluginOptions' => [
							'allowClear' => false,
							'templateResult' => new \yii\web\JsExpression('function(data) {
								if (!data.id) return data.text;

								$("#comentario").val(data.text);

								if (data.id == "transparent") {
									return $("<div style=\'padding:4px;border-radius:4px;text-align:center;\'>" + data.text + "</div>");
								}

								if (data.id == "#c4262e") {
									return $("<div style=\'background:"+data.id+";color:white;padding:4px;border-radius:4px;text-align:center;\'>" + data.text + "</div>");
								}

								if (data.id == "#0EED3E") {
									return $("<div style=\'background:"+data.id+";color:white;padding:4px;border-radius:4px;text-align:center;\'>" + data.text + "</div>");
								}

								if (data.id == "#1ABDFF") {
									return $("<div style=\'background:"+data.id+";color:black;padding:4px;border-radius:4px;text-align:center;\'>" + data.text + "</div>");
								}

								return data.text;
							}'),
							'templateSelection' => new \yii\web\JsExpression('function (data) {
								if (!data.id) return data.text;

								$("#comentario").val(data.text);

								if (data.id == "transparent") {
									return $("<div style=\'padding:4px;border-radius:4px;text-align:center;\'>" + data.text + "</div>");
								}

								if (data.id == "#c4262e") {
									return $("<div style=\'background:"+data.id+";color:white;padding:4px;border-radius:4px;text-align:center;width:100%;\'>" + data.text + "</div>");
								}
								if (data.id == "#0EED3E") {
									return $("<div style=\'background:"+data.id+";color:white;padding:4px;border-radius:4px;text-align:center;width:100%;\'>" + data.text + "</div>");
								}

								if (data.id == "#1ABDFF") {
									return $("<div style=\'background:"+data.id+";color:black;padding:4px;border-radius:4px;text-align:center;\'>" + data.text + "</div>");
								}

								return data.text;
							}'),
						],
					]);

					echo "<br/>";

					echo Html::textarea('comentario', null, ['id' => 'comentario','class' => 'form-control', 'rows' => 3, 'readOnly' => false]);

					echo Html::hiddenInput('celdaSeleccionada', null, ['id'=> 'celdaSeleccionada', 'class' => 'form-control']);
			echo "</div></div>";
		echo '</div>';
    Modal::end();
?>
<script type="text/javascript">
	var titulo = '<label>Seguimiento alistamiento pedidos</label>';
	$(function(){
		$(".celda-editable").on("click", function(){
		});

		<?php if((isset($permisos['2'])?'2':'0') == '2' || (isset($permisos['3'])?'3':'0') == '3'){?>
			$("#reset").on("click", function(){
				$('select').val(null).trigger('change');
				$('form').submit();
			});

			$(".celda-editable").on("dblclick", function(){
				let celda = $(this);
				$('#color').val(celda.context.attributes['data-color'].value).trigger('change');
				$('#comentario').val(celda.context.attributes['data-comentario'].value)
				$('#celdaSeleccionada').val(celda.context.attributes.id.value);			
				
				$("#panel_comentario").modal('show');
			});
		<?php } ?>
	});

	$('#tablaScroll').on('scroll', function() {
		const $this = $(this);
		if ($this.scrollTop() > 0) {
			$this.addClass('scrolled');
		} else {
			$this.removeClass('scrolled');
		}
	});

	function crearComentario(){
		if($('#color').val()){
			$("#loading").removeClass("hide");
			setTimeout(function(){
				$.ajax({
					url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=suministros%2Fcrear_seguimiento_alistamiento_pedido'?>',
					type: 'post',
					dataType: "json",
					data: {
						'celda': $('#celdaSeleccionada').val(),
						'cantidad': $('#'+$('#celdaSeleccionada').val()+' span').html(),
						'color': $('#color').val(), 
						'comentario': $('#comentario').val(),
					},
					success: function (data) {console.log(data);
						$('#' + $('#celdaSeleccionada').val()).css('background-color', $('#color').val()).css('color', 'black');
						$('#' + $('#celdaSeleccionada').val()).attr('title', $('#comentario').val());
						$("#loading").addClass("hide");
						$("#panel_comentario").modal('hide');

						lanzaRespuesta(titulo, data);
					}
				});
			}, 10);
		}
	}
</script>

