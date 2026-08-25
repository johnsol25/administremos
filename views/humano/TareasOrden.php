<?php
    use yii\widgets\ActiveForm;
	use yii\helpers\Html;
	use yii\bootstrap\Modal;
	use kartik\widgets\DateTimePicker; //http://demos.krajee.com/widget-details/datetimepicker
	use kartik\select2\Select2; //http://demos.krajee.com/widget-details/select2
	use yii\widgets\MaskedInput;
	use yii\helpers\Url;
	use kartik\file\FileInput;
// echo "<pre>";print_r($model);
// echo "<pre>";print_r($permisos);
// echo "<pre>";print_r($array_estado);
// echo 'proceso'. $proceso;
// die;
?>
<style type="text/css">
	input[name="radioTarea"]{
		top: -6px;
		left: 0px;
		position: absolute;
	}
	
	#info{
		position: absolute;
		top: -29px;
		left: -19px;
		width: 600px;
	}
	
	div.tooltip {
		max-width: 500px !important;
	}
	
	.estadotarea{
		border: 1px solid #ccc !important;
		border-radius: 4px 4px 4px 4px !important;
		padding: 0px 10px;
		margin-right: 5px;
	}
	
	.tarea{
		border: 1px solid #ccc;
		padding: 0px 5px;
		border-radius: 4px 4px 4px 4px !important;
	}

	#formato .modal-dialog {
		width: auto;
		max-width: 90%;
	}
	
	span.descartar{
		position: relative;
		left: -15px;
	}
	#InformacionTareas .tooltip{
		width: 200px;
	}
</style>

<?php
    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'formato',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
        echo "<div id='updateModalContent'></div>";
    Modal::end();

ActiveForm::begin(['id' => 'tareasorden', 'method' => 'post',]);
if($proceso == 'ejecucion' || $proceso == 'cierre'){
	?>
		<div id="info" class="col-md-12 col-xs-12"></div>
	<?php
}?>
<div class = "col-md-12 col-xs-12" style = "position: relative; top: -20px; left: -1px;">
	<div class="col-md-12 clearfix"><br></div>
	<div class="col-md-12 col-xs-12 label label-default">
		<h6 class="text-center"><label>tareas de la orden</label></h6>
	</div>
	<div class="row text-center">
		<label>
		<?php
			foreach($array_estado AS $key => $value){
				?><label class="estadotarea text-black" title="<?=$value['nombre']?>" data-toggle="tooltip" data-placement="top" style="background-color:<?=$value['color']?>"><?=$value['codigo']?></label><?php
			}
		?>
		</label>
	</div>
	<div class="col-md-12 clearfix"></div>
	<div id="tareas_orden" class="col-md-12"></div><br>
	<?php
	// echo "<pre>";print_r($id_estado_ot);
	if($proceso == 'cierre' && $id_estado_ot <> Yii::$app->params["estado_cierre"] && isset($permisos[60])){
		echo '<div class="col-md-12 text-center"><label>';
			echo Html::button('CERRAR TODAS LAS TAREAS',
				[
				'value'=> Url::to(['humano/listatareasotrrhh', 'model' => base64_encode($id_orden_trabajo), 'permisos' => ($permisos), 'modulo' => $proceso]),
				'id' => $key,
				'class'=>'text-black btn btn-primary',
				'onclick' => "f($key)",
				'data-toggle'=>'tooltip',
				'data-placement'=>'bottom',
				'data-html'=>'true',
				'title' => '<label>Cerrar tareas orden trabajo</label>',
				// 'style' => 'border:0; background:transparent',
			]);
		echo '</div>';
	}
	
	if($proceso == 'planeacion' && $id_estado_ot <> Yii::$app->params["estado_cierre"] && isset($permisos[20])){
		echo '<div class="col-md-12 text-center"><label>';
			echo
			Html::a('<button class = "btn btn-xs btn-primary">PLANEAR TODAS LAS TAREAS</button>',
			Url::toRoute([
				'humano/editartareaplaneacionmasivarrhh',
			]),
			[
				'id' => '',
				'data-toggle'=> 'tooltip',
				'data-placement'=> 'bottom',
				'data-html' => 'true',
				'title' => '<label>Planear tareas orden trabajo</label>',
				// 'data-url' => base64_encode($_SERVER['REQUEST_URI']),
				// 'style' => 'border:0; background:transparent',
				'data' => [
					'method' => 'post',
					'params' => [
						'model' => $model,
						'id_orden_trabajo' => base64_encode($id_orden_trabajo),
						'modulo' => $proceso,
						'url' => base64_encode($_SERVER['REQUEST_URI']),
						'url_listado' => $url_listado,
					],
				],
				'onclick' => "$('#loading').removeClass('hide')",
			]);

			// echo Html::button('PLANEAR TODAS LAS TAREAS',
				// [
				// 'value'=> Url::to(['humano/listatareasot', 'model' => base64_encode($id_orden_trabajo), 'permisos' => ($permisos), 'modulo' => $proceso]),
				// 'id' => $key,
				// 'class'=>'text-black btn btn-primary',
				// 'onclick' => "f($key)",
				// 'data-toggle'=>'tooltip',
				// 'data-placement'=>'bottom',
				// 'title' => 'Lista tareas orden trabajo',
				// // 'style' => 'border:0; background:transparent',
			// ]);
		echo '</div>';
	}
	?>
</div>

<?php ActiveForm::end();?>
<script type="text/javascript">
	var id_orden_trabajo = <?=$id_orden_trabajo?>;
	var titulo_msj = '<label>TAREAS ORDEN TRABAJO</label>';
	var permiso_descartar = '<?=isset($permisos[17])?$permisos[17]:""?>';
	var array_estado = <?php echo json_encode($array_estado, JSON_FORCE_OBJECT)?>;
	var array_motivo_descarte = <?php echo json_encode($array_motivo_descarte, JSON_FORCE_OBJECT)?>;
	$(function() {
		//Consultar tareas orden
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fvertareasorden'?>',
			type: 'post',
			dataType: "json",
			async: false,
			data: {
				'id_orden' : id_orden_trabajo,
				'proceso' : '<?=$proceso?>', 
				'permisos' : '<?=json_encode($permisos)?>', 
			},
			success: function (data) { // console.log('data', data);
				var i=1;var string_nom_tarea  = '';sin_iniciar = 0;paradas=0;finalizadas=0;ejecucion=0;
				$.each(data, function( index0, data0 ) { // console.log('data0', index0, data0);
					$.each(data0, function( index, value ) { // console.log('value', index, value);
						data = index.split('<||>');

						var codigo_activo = '';
						// Contar tareas por estado en la ejecución
						var actividad = '';var estado = '';
						$.each(value, function(index1, value1) {
							estado = value1.estado_tarea ;
							if(value1.estado_tarea == '<?=Yii::$app->params["estado_cierre"]?>'){
								actividad = 'finalizada';
							}else{
								if(value1.paradas_tarea.id_causa_parada_tarea){
									if(value1.paradas_tarea.id_causa_parada_tarea == '<?=Yii::$app->params["causa_parada_tarea_inicializada"]?>'){
										actividad = 'inicializada';
									}else{
										actividad = 'reiniciar';
									}
								}else{
									actividad = 'sin iniciar';
								}
							}

							codigo_activo = value1.codigo_activo;
						});
						if(actividad == 'finalizada'){
							finalizadas++;
						}
						if(actividad == 'sin iniciar'){
							sin_iniciar++;
						}
						if(actividad == 'inicializada'){
							ejecucion++;
						}
						if(actividad == 'reiniciar'){
							paradas++;
						}

						string_nom_tarea+='<div id = "tarea_'+data[0]+'" class="row tarea" style = "background-color: '+array_estado[estado].color+'">';

						string_nom_tarea+='<div class="col-md-1 col-xs-1"><input type="radio" id ="radioTarea'+data[0]+'" name ="radioTarea" data-tpolitica = "'+data[2]+'">';
						// icono descartar tarea mediante un permiso dado
						if(permiso_descartar && estado != '<?=Yii::$app->params["estado_cierre"]?>'){
							string_nom_tarea+='<br/><span id="icoTarea_'+data[0]+'" class="descartar glyphicon glyphicon-remove text-warning" data-html="true" data-title="DESCARTAR TAREA. <label>SE ENVIA A LISTA DE TAREAS</label></div>" data-toggle="tooltip" data-placement="right"></span>';
							// string_nom_tarea+='<div class="col-md-1 col-xs-1"><span id="icoTarea_'+data[0]+'" class="descartar glyphicon glyphicon-remove text-warning" data-html="true" title=""></span></div>';
						}
						string_nom_tarea+='</div>';

						string_nom_tarea+='<div class="col-md-10 col-xs-10"><label id = "nomTarea_'+data[0]+'" style = "margin-top: 5px;"><label>'+data[1]+' - '+data[3]+' - <em>"Empleado : '+codigo_activo+'"</em></label></label></div>';

						string_nom_tarea+='</div>';
						string_nom_tarea+='<div class="row clearfix"><br></div>';

						i++;
					});
				});
				$('#tareas_orden').html(string_nom_tarea);
				if('<?=$proceso?>' == 'ejecucion' || '<?=$proceso?>' == 'cierre'){
					stringinfo = '<h5><span class="label label-info"><label>total tareas '+(i-1)+'</label></span> <span class="label label-danger"><label>tareas sin iniciar '+sin_iniciar+'</label></span> <span class="label label-warning"><label>tarea en ejecución '+ejecucion+'</label></span> <span class="label label-primary"><label>tareas paradas '+paradas+'</label></span> <span class="label label-success"><label>tareas finalizadas '+finalizadas+'</label></span></h5>'
					$("#info").html(stringinfo);
				}
				
				if(!data.length){
					$('#tareas_orden').html('<div class="alert alert-warning text-center" role="alert"><label>No tiene tareas por ejecutar</label></div>');
				}
			}
		});

		$('span.descartar').click(function() {
			var msg = '<label>¿Realmente desea enviar la tarea <em class="text-danger">"'+$("#nomTarea_"+this.id.replace('icoTarea_','')).html()+'"</em> a la lista de tareas pendientes?</label>';
			msg+= "<p><p/>";
			msg+= "<table width = '100%'><tr><th width = '20%'><label>Motivo: </label></th>";
			msg+= "<td width = '80%'><select id='id_motivo_descarte' name='id_motivo_descarte'></select></td></tr>";
			msg+= "</table>";
			msg+= "<div id = 'error' class='alert alert-danger hide'><label style = 'font-size: 0.6em !important'><em>error! se debe elegir un motivo por el cual descarta la tarea.</em></label></div>";

			lanzaConfirmacion(titulo_msj, msg, 'FDescartar('+this.id.replace('icoTarea_','')+')');

			$.each(array_motivo_descarte, function (i,v) {
				$("#id_motivo_descarte").append(new Option(v, i));
			});
			
			$("#id_motivo_descarte").select2({
				'placeholder': 'Seleccione ...',
				'allowClear': true,
				'theme': "krajee",
			}).on("select2:select", function(e) {
				$('#error').addClass('hide');
			}).on("select2:unselect", function(e) {
				$('#error').removeClass('hide');
			}).on("select2:opening", function(){
				$("#myModal").removeAttr("tabindex", "-1");
			}).on("select2:close", function(){ 
				$("#myModal").attr("tabindex", "-1");
			});
			
			$("#id_motivo_descarte").val('').trigger('change');
		});	
	});
	
	function FDescartar(id_tarea){
		if(!$("#id_motivo_descarte").val()){
			$('#error').removeClass('hide');
			return false;
		}

		// Guardar información
		$.ajax({
			url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=vehiculo%2Fdescartartarea'?>',
			type: 'post',
			async: false,
			dataType: "json",
			// cache: false,
            // contentType: false,
            // processData: false,
			data : {'id_orden_trabajo' : id_orden_trabajo, 'id_tarea' : id_tarea, 'id_motivo_descarte' : $('#id_motivo_descarte').val()},
			beforeSend: function() {
				// sleep(90);
				$('#loading').removeClass('hide');
			},
			success: function (data) {// console.log('respuesta', data)
				$("#loading").addClass("hide");
				lanzaRespuesta(titulo_msj, data, false);

				if(data.success == 1){
					$("div#tarea_"+id_tarea).remove();
				}

				if(data.total_tareas == 0){
					$("#BtnCerrar").attr('onclick', 'redireccionar()');
				}
			}
		});
	}

	function redireccionar(){
		$('#loading').removeClass('hide');
		window.location.href = "<?=base64_decode($url_listado)?>";
	}
</script>
<?php
unset($this->assetBundles['yii\web\YiiAsset']);
unset($this->assetBundles['yii\web\JqueryAsset']);