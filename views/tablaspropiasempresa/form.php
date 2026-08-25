<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use yii\bootstrap\Button;
use kartik\select2\Select2;
use yii\widgets\ActiveForm;
use yii\web\JqueryAsset;
use kartik\grid\GridView; //https://github.com/kartik-v/yii2-grid, http://demos.krajee.com/grid-demo, http://demos.krajee.com/
use yii\data\ArrayDataProvider;
use kartik\widgets\DatePicker; //http://demos.krajee.com/widget-details/datetimepicker
use yii\web\JsExpression;
use kartik\widgets\DateTimePicker;
use kartik\widgets\FileInput;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista form-infraestructura");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

$modulo = explode(' - ',$modulo);
$modulo[count($modulo)-1] = $Formulario->nombre;
$modulo = implode(' - ',$modulo);
Yii::$app->params['tabla'] = $tabla;

// echo '<prE>Formulario = ';print_r($Formulario);
// die();

$masivo = '';
if(isset($permisos[2])){
	$masivo = Html::button('<i class="glyphicon glyphicon-dashboard"></i> cargue masivo', [
		'id' => 'masiva', 
		'type' => 'button', 
		'title' => '<label>Cargar información desde archivo excel</label>', 
		'class' => 'text-primary btn btn-info',
		'onclick' => "$('#form_masivo').modal('show')",
		'data-placement' => 'bottom',
		'data-toggle' => 'tooltip',
		'data-html' => 'true',
	]);
}

$Template = '';
if(isset($permisos[3])){
	$Template.= '{edit}';
}

if(isset($permisos[4])){
	$Template.= '{delete}';
}

// Si no hay registros se quita botones permisos
if(isset($items[0]['_lista_lubricantes'])){
	$Template = '';
}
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

	.asterisco_oblig{
		position: relative;
		right: -15px;
		top: -19px;
		float: right;
	}

	/* Alinear a la izquierda el texto de las opciones del filtro de Select2*/
	.select2-results{
		text-align: left;
	}

	/* Estilo para imitar Select2::SMALL */
	.select2-container--small .select2-selection {
		height: 30px !important; /* Ajusta el tamaño según sea necesario */
		font-size: 12px; /* Reduce el tamaño del texto */
		padding: 2px 6px;
	}

	/* Ajuste del dropdown */
	.select2-container--small .select2-dropdown {
		font-size: 12px; /* Tamaño de fuente reducido */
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
                <div class="panel-body">
                    <p>
                        <?php 
                            if(isset($permisos[2])){
								?>
									<button type="button" onclick="agregarRegistro()" class="btn btn-xs btn-default" title="Agregar">
										<i class="glyphicon glyphicon-file"></i> Crear registro
									</button>
								<?php
							}
                        ?>
                    </p>

					<?php
						if($items){
							$campos_no_mostrar = array("id_empresa", "activate");
							$searchAttributes = [];
							$searchModel = [];
							$searchColumns = [];

							ActiveForm::begin(['action' => 'index.php?r=tablaspropiasempresa/tablaspropias', 'id' => 'tablaspropias', 'method' => 'get',]);
								if(isset($items[0])){
									foreach ($items[0] as $key => $value) {
										$findme   = 'id_2';
										if (strpos($key, $findme) !== false) {
											$campos_no_mostrar[] = str_replace($findme,'',$key);
											$searchAttributes[]= $key;
										}
										else{
											$searchAttributes[]= $key;
										}
									}

									foreach ($searchAttributes as $searchAttribute) {
										$filterName = $searchAttribute;
										$filterValue = Yii::$app->request->getQueryParam($filterName, '');
										$searchModel[$searchAttribute] = $filterValue;

										$filer =  '<input class="form-control" name="' . $filterName . '" value="' . $filterValue . '" type="text">';
										if($searchAttribute == 'fecha_creacion'){
											$filer = DatePicker::widget([
													'name' => $searchAttribute,
													'type' => DatePicker::TYPE_INPUT,
													'options' => ['placeholder' => 'Seleccione fecha ...'],
													'value' => $filterValue,
													'language' => 'es',
													'pluginOptions' => [
														'format' => 'yyyy-mm-dd',
														'autoclose' => true,
														'todayHighlight' => true,
														'autoWidget' => true,
													],
													'pluginEvents' => [
													   "changeDate" => "function(e) {
															// location.reload();
														}",
													   "clearDate" => "function(e) {
															// location.reload();
														}",
													]
												]);
										} 

										// Ocultar columnas ids registros data
										if (strpos($searchAttribute, $tabla) === false) {
											$pos = strpos($searchAttribute, 'id_');
											if ($pos !== false && $pos == 0) {
												$campos_no_mostrar[] = $searchAttribute;
											}
										}

										if(!in_array($searchAttribute, $campos_no_mostrar)){
											$searchColumns[] = [
												// 'label' => str_replace('_',' ',str_replace($findme,'',$searchAttribute)),
												'label' => str_replace('_',' ',$searchAttribute),
												'attribute' => ($searchAttribute),
												'filter' => ($filer),
												'value' => ($searchAttribute),
												'format' => 'html',
												'headerOptions' => ['class' => 'text-primary text-center', 'style' => 'white-space: normal;'],
												'contentOptions' => ['class' => 'text-center'],
											];
										}
										
										$items = array_filter($items, function($item) use (&$filterValue, &$searchAttribute) {
											return strlen($filterValue) > 0 ? stripos('/^' . strtolower($item[$searchAttribute]) . '/', strtolower($filterValue)) : true;
										});
									}
								}
							ActiveForm::end();

							$nombre_archivo = 'LISTA REGISTROS '.$tabla;
							echo GridView::widget([
								'dataProvider' => new ArrayDataProvider([
									'allModels' => $items,
									'sort' => [
										'attributes' => $searchAttributes,
									],
									'pagination' => [
										'pageSize' => 10,
									],
								]),
								'filterModel' => $searchModel,
								'options' => ['style' => 'font-size:'.Yii::$app->params['tamanio_letra_tabla']],
								'columns' => array_merge(
									$searchColumns, [
									[
										'class' => 'yii\grid\ActionColumn',
										'header' => '<span style="color:#fff">___</span>',
										'headerOptions' => ['class' => 'text-center','style' => 'color:#337ab7; width:6%'],
										'contentOptions'=>[ 'style'=>'width: 1%;font-size:12px !important;'], 
										'template' => $Template,
										'buttons' => [
											'edit' => function ($url, $model, $key) {
												return 
												Html::button("<span class='glyphicon glyphicon-pencil'></span>",
												[
													'value'=> null,
													'id' => $key,
													'class'=>'text-primary',
													'onclick' => "editaRegistro($key)",
													'data-toggle'=>'tooltip',
													'data-placement'=>'bottom',
													'data-html'=>'true',
													'title' => '<label>Editar registro</label>', 
													'style' => 'border:0; background:transparent',
												]);
											},
											'delete' => function ($url, $model, $key) {
												// echo "<pre>";print_r($model);
												$key = $model['id_'.Yii::$app->params['tabla']];
												return 
												Html::button("<span class='glyphicon glyphicon-remove'></span>",
												[
													'value'=> null,
													'id' => $key,
													'class'=>'text-danger',
													'onclick' => "eliminarRegistro($key)",
													'data-toggle'=>'tooltip',
													'data-placement'=>'bottom',
													'data-html'=>'true',
													'title' => '<label>Eliminar registro</label>', 
													'style' => 'border:0; background:transparent',
												]);
											},
										],
									],
								]),
								'formatter' => ['class' => 'yii\i18n\Formatter','nullDisplay' => ''],
								'panel' => [
									'beforeOptions' => ['class'=>'kv-panel-before text-primary'],
									'footer' => true,
									'heading' => false,
								],
								'toolbar' =>  [
									['content' => $masivo],
									// '{toggleData}',
									'{export}',
									['content' => Html::button('<i class="glyphicon glyphicon-export"></i> Exportar todo', ['type' => 'button', 'data-placement'=>"bottom", 'data-toggle'=> "tooltip", 'data-html'=>"true", 'title' => '<label>Exportar todos los datos</label>', 'class' => 'btn btn-default btn-sm dropdown-toggle', 'onclick' => 'descargaExcel()'])],
								],
								'panelBeforeTemplate' => '
									<div class="pull-left" style="padding-top: 10px">
										{summary}    
									 </div>
									 <div class="pull-right">
										 <div class="btn-toolbar kv-grid-toolbar" role="toolbar">
											 {toolbar}
										 </div>    
									 </div>
									 {before}
									 <div class="clearfix"></div>',
								'panelTemplate' => '{panelBefore}{items}{pager}',
								'exportContainer' => ['class' => 'btn-group-sm'],
								'exportConfig' => [
									GridView::HTML => ['label' => 'HTML', 'filename' => $nombre_archivo],
									GridView::TEXT  => ['label' => 'Text', 'filename' => $nombre_archivo],
									GridView::EXCEL => ['label' => 'Excel','filename' => $nombre_archivo
									],
									// GridView::PDF => ['label' => 'PDF'],
								],
								'export' => [
									'showConfirmAlert' => false,
									'label' => 'Exportar',
									'fontAwesome' => false
								],
								'containerOptions' => ['style'=>'overflow: auto'], // only set when $responsive = false
								// 'pjax'=>true,
								// 'condensed' => true,
								'bordered' => true,
								'striped' => true,
								'responsive'=>false,
								// 'floatHeader'=>true,
								'persistResize'=>false,
								'responsiveWrap' => false,
								'hover'=>true,
							]);
						}
					?>
                </div>
            </div>
        </div>
    </div>

	<table id="Tbl_plantilla" name="Tbl_plantilla" class="hide" cellpadding="0" cellspacing="0" border="0">
		<thead><tr>
		<?php
			// echo "<pre>";print_r($array_data_formulario['columnas']);
			if($array_data_formulario['columnas']){
				ksort($array_data_formulario['columnas'], SORT_NUMERIC );
				$index = 1;
				foreach($array_data_formulario['columnas'] AS $key => $data){
					if($data['nombre'] && $data['id'] != 'activate'){
						$titulo = $data['nombre'];
						if($data['tipo_campo'] == 'tablabasica'){
							$data['nombre'] = 'código '.str_replace('_',' ',$data['nombre']);
						}

						if($data['tipo_campo'] == 'tablaempresa'){
							$data['nombre'] = 'id '.str_replace('_',' ',$data['nombre']);
						}

						if($data['tipo_campo'] == 'datetime' || $data['tipo_campo'] == 'date'){
							$data['nombre'] = $data['nombre'].' (AAAA-MM-DD)';
						}

						if($data['tipo_campo'] == 'select'){
							$data['nombre'] = 'nombre '.$data['nombre'];
						}

						if(Yii::$app->params['tipo_letra'] == 'none')
							$data['nombre'] = $data['nombre'];
						if(Yii::$app->params['tipo_letra'] == 'uppercase')
							$data['nombre'] = mb_strtoupper($data['nombre']);
						if(Yii::$app->params['tipo_letra'] == 'lowercase')
							$data['nombre'] = mb_strtolower($data['nombre']);
						if(Yii::$app->params['tipo_letra'] == 'capitalize')
							$data['nombre'] = ucwords(mb_strtolower($data['nombre']));

						if($key == 1){
							// https://codepen.io/rohithb/pen/YdjVbb
							?><th data-f-color="FFFFFFFF" data-fill-color="FFFF0000" data-a-h="center" data-a-v="middle"><?=$data['nombre']?></th><?php
						}else{
							?><th><?=$data['nombre']?></th><?php
						}
					}
				}
			}
		?>
		</tr></thead>
	</table>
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

    Modal::begin([
        'id' => 'formato',
        'header' => '<h4 class="modal-title"><label>Agregar registro</label></h4>',
        'footer' => '
			<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
			<button id="guardarRegistro" name="guardarRegistro" onclick ="" class="btn btn-primary">Guardar</button>
		',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
		$form = ActiveForm::begin([
			'options'=>['id' => 'camposRegistro','enctype'=>'multipart/form-data'] // important
		]);
		?>
			<div class="modal-body" id="updateModalContent">
				<?php
					// echo "<pre>";print_r($array_data_formulario['columnas']);
					if($array_data_formulario['columnas']){
						ksort($array_data_formulario['columnas'], SORT_NUMERIC );
						$index = 1;
						foreach($array_data_formulario['columnas'] AS $key => $data){
							$hide = '';
							if($data['id'] == 'activate'){
								$hide = 'hide';
							}
							$requerido = '';$asterisk = '';
							if($index == 1){
								$requerido = 'requerido';
								$asterisk = '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';
							}

							echo "<div class = '$hide'>";
								if($data['texto_ayuda']){
									echo "<label>".str_replace('_',' ',$data['nombre'])." <span class='glyphicon glyphicon-question-sign text-info' data-container='body' data-toggle='popover' data-placement='top' data-trigger='hover' data-content='$data[texto_ayuda]'></span></label>";
								}else{
									echo "<label>".str_replace('_',' ',$data['nombre'])."</label>";
								}
								switch ($data['tipo_campo']) {
									case 'select':
										echo Select2::widget([
											'id' => $data['id'],
											'name' => $data['id'],
											'data' => $data['opcion'],
											'value' => $value,
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione ...',
												'class' => "selectLista $requerido",
												'data-id' => $data['id'],
												'aria-required'=> "true",
												'titulo' => $data['nombre'],
											],
											'pluginOptions' => [
												'allowClear' => true,												
											],
											'pluginEvents' => [
											    "select2:select" => "function() {
												   $('#formato').removeAttr('tabindex', '-1');
												}",
											    "select2:unselect" => "function() {
												}",
												"select2:opening" => "function(e){
													$('#formato').removeAttr('tabindex', '-1');
												}",
											]
										]);
										echo $asterisk;
										if($data['id'] !== 'activate'){
											echo Html::hiddenInput('id_field-'.$data['id'], 'id_'.$data['id']);
										}
										// if ($data['id_campo_formulario']){
											// echo Html::hiddenInput($data['id'], $data['id_campo_formulario'], 
												// [
													// 'id'=> 'id_campo_formulario_'.$data['id'], 
													// 'titulo' => 'id_campo_formulario_'.$data['id'],
												// ]
											// );
										// }
										break;
									case 'tablaempresa':
// Templating example of formatting each list element
$format = <<< SCRIPT
function format(state) {
    if (!state.id) return state.text; // optgroup
    return state.text;
}
SCRIPT;
$escape = new JsExpression("function(m) { return m; }");
$this->registerJs($format, \yii\web\View::POS_HEAD);
									
										echo Select2::widget([
											'id' => $data['id'],
											'name' => $data['id'],
											'data' => $data['opcion'],
											'value' => $value,
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione ...',
												'class' => "selectTablaEmpresa $requerido",
												'data-id' => $data['id'],
												'aria-required'=> "true",
												'titulo' => $data['nombre'],
											],
											'pluginOptions' => [
												'templateResult' => new JsExpression('format'),
												'templateSelection' => new JsExpression('format'),
												'escapeMarkup' => $escape,
												'allowClear' => true
											],
											'pluginEvents' => [
											   "select2:select" => "function() {
													$('#formato').removeAttr('tabindex', '-1');
												}",
											   "select2:unselect" => "function() {

												}",
												"select2:opening" => "function(e){
													$('#formato').removeAttr('tabindex', '-1');
												}",
											]
										]);
										echo $asterisk;
										echo Html::hiddenInput('id_field-'.$data['id'], 'id_'.$data['tablabd']);
										break;
									case 'tablabasica':
// NO quitar identación porque genera error
$formatJs = <<< 'JS'
	var formatRepo = function (repo) {
		if (repo.loading) {
			return repo.text;
		}

		var markup =  repo.text;
		return '<div style="overflow:hidden;">' + markup + '</div>';
	};
JS;
										// Register the formatting script
										$this->registerJs($formatJs, \yii\web\View::POS_HEAD);

										echo Select2::widget([
											'name' => $data['id'],
											'id' => $data['id'],
											// 'data' => $array_data,
											'language' => 'es',
											'size' => Select2::SMALL,
											'options' => [
												'placeholder' => 'Seleccione ...',
												'class' => "select2-init selectTablaBasica $requerido",
												'data-id' => $data['id'],
												'titulo' => $data['nombre'],
												'data-tablabd' => $data['tablabd'] ?? null,
												'data-campos' => $data['campos_tablabd'] ?? null,
											],
											'pluginOptions' => [
												'allowClear' => true,
												'minimumInputLength' => 3,
												'ajax' => [
													'url' => Yii::$app->request->baseUrl.'/index.php?r=tablaspropiasempresa%2Fcargartablabasica&tablabd='.$data['tablabd'].'&campos_tablabd='.$data['campos_tablabd'],
													'dataType' => 'json',
													'delay' => 350,
													'data' => new JsExpression('function(params) { return {q:params.term, page: params.page}; }'),
													'processResults' => new JsExpression('function(data, params) {
														$("#"+this.$element.context.attributes.id.value).find("option").remove().end();
														return {
															results: $.map(data, function (item) {
																return {
																	id: item.id,
																	text: item.nombre,
																}
															})
														};
													}'),
													'cache' => true
												],
												'escapeMarkup' => new JsExpression('function (markup) { return markup; }'),
												'templateResult' => new JsExpression('formatRepo'),
											],
											'pluginEvents' => [
												"change" => "function(e) { 
												}",
											   "select2:select" => "function() {
													$('#formato').removeAttr('tabindex', '-1');
												}",
											   "select2:unselect" => "function() {
												}",
												"select2:opening" => "function(e){
													$('#formato').removeAttr('tabindex', '-1');
												}",
											]
										]);
										echo $asterisk;
										echo Html::hiddenInput('id_field-'.$data['id'], 'id_'.$data['tablabd']);
										break;
									case 'datetime':
										echo DateTimePicker::widget([
												'id' => $data['id'], 
												'name' => $data['id'], 
												// 'value' => $data_ultimoestado_ot['fecha_inicio'],
												// 'removeButton' => false,
												// 'pickerButton' => false,
												// 'pickerButton' => ['icon' => 'time'],
												'type' => DateTimePicker::TYPE_COMPONENT_PREPEND,
												'options' => [
													'placeholder' => 'Seleccione ...',
													'class' => $requerido,
													'titulo' => $data['nombre'],
												],
												'pluginOptions' => [
													'autoclose' => true,
													'format' => 'yyyy-mm-dd hh:ii',
													'autoWidget' => true,
													'todayHighlight' => true,
												],
												'pluginEvents' => [
												   "show" => "function(e) {

													}"
												]
											]);
										echo $asterisk;
										break;
									case 'numeric':
										echo Html::textInput($data['id'], null, 
										[
											'id'=> $data['id'], 
											'placeholder' => 'Digite ...',
											'class' => "form-control $requerido",
											'onkeyup' => 'validarNumero(this);',
											'onchange' => 'validarNumero(this);',
											'data-id' => $data['id'],
											'aria-required'=> "true",
											'titulo' => $data['nombre'],
											'style' => '',
										]);
										echo $asterisk;
										break;
									case 'operacion':
										echo Html::label('Campo Formulado', null, 
										[
											'id'=> $data['id'], 
											'class' => "form-control",
											'data-id' => $data['id'],
											'titulo' => $data['nombre'],
											'style' => '',
										]);

										echo Html::hiddenInput('$formulacion-'.$data['id'], $data['formula'], 
										[
											'id'=> '$formulacion-'.$data['id'], 
											'data-id' => '$formulacion-'.$data['id'],
											'titulo' => $data['nombre'],
										]);
										break;
									default:
										echo Html::textInput($data['id'], null, 
										[
											'id'=> $data['id'], 
											'class' => 'form-control', 
											'placeholder' => 'Digite ...',
											'class' => "form-control $requerido",
											'data-id' => $data['id'],
											'aria-required'=> "true",
											'titulo' => $data['nombre'],
											'style' => '',
										]);
										echo $asterisk;
										break;
								}

							echo "<br/>";
							echo "</div>";
							$index++;
						}
					}
				?>
				<br>
				<div id = "errorcamposregistro" class="alert alert-danger hide" role="alert"></div>
				<input type="hidden" id="permisos" name="permisos" value="<?=base64_encode(json_encode($permisos))?>">
				<input type="hidden" id="tabla" name="tabla" value="<?=$tabla?>">
			</div>
		<?php
		ActiveForm::end();
    Modal::end();

	$form = ActiveForm::begin([
		'options'=>['enctype'=>'multipart/form-data'] // important
	]);
		Modal::begin([
			'header'=>'<h4>CARGUE MASIVO</h4>',
			'footer'=>'
				<button type="button" class="btn btn-default" data-dismiss="modal" onclick="">Cerrar</button>
				<button type="submit" onclick="AgregarMasivo(this)" class="btn btn-primary">Cargar información</button>
				',
			'id'=> 'form_masivo',
			'size'=> 'modal-md',
			'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
		]);
			?>
				<p class = "text-right">
					<button type="button" class="btn btn-info btn-xs" onclick="CrearPlantilla()">
						<span class="glyphicon glyphicon-floppy-save"></span> Plantilla excel
					</button>
				</p>

				<p>
					<label>cargar archivo</label>  <span class="glyphicon glyphicon-asterisk text-danger"></span>
					<center>
					<?php
						echo FileInput::widget([
							'name' => 'file',
							'id' => 'file',
							'options'=>[
								'enctype' => 'multipart/form-data',
								'multiple'=>false,
								'accept' => 'doc/*', 'file/*',
								'enableLabel' => TRUE,
							],
							'language' => 'es',
							'pluginOptions' => [
								'maxFileSize'=> Yii::$app->params['maxFileSize'],
								'previewClass' => "bg-warning",
								'showPreview' => false,
								'showCaption' => true,
								'showRemove' => false,
								'showUpload' => false,
								'browseClass' => 'btn btn-primary btn-block',
								'browseLabel' =>  'Examinar',
								'initialPreviewAsData'=> true,		
								'allowedFileExtensions' => ['xlsx','xls'],
							]
						]);
					?>
					</center>
					<label class="nota">Solo se permite archivos EXCEL y de máximo <?=Yii::$app->params['maxFileSize']?>B</label>
				</p>

				<p>
					<label class="nota alert-warning" style="padding: 5px;">
						<small>En la plantilla descargada, las hojas deben tener información. Además las columnas con titulo en color rojo son obligatorias</small>
					</label>
				</p>

				<p>
					<div id = "errormasivo" class="alert alert-danger hide" role="alert"></div>
				</p>
				<?php
					// echo "<pre>";print_r($array_data_formulario['columnas']);
					$array_campos = [];
					if($array_data_formulario['columnas']){
						ksort($array_data_formulario['columnas'], SORT_NUMERIC );
						foreach($array_data_formulario['columnas'] AS $key => $data){
							if($data['id'] != 'activate'){
								$array_campos[] = $data['id'];
							}
						}
					}
				?>
				<input type="hidden" id="formulario" name="formulario" value="<?=$Formulario->id_formulario?>">
				<input type="hidden" id="tabla" name="tabla" value="<?=$tabla?>">
				<input type="hidden" id="campos" name="campos" value="<?=base64_encode(json_encode($array_campos))?>">
			<?php
		Modal::end();
	ActiveForm::end();
?>
<script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script>
<script type="text/javascript">
	var titulo = '<label><?=$Formulario->nombre?></label>';
	var items = <?php echo json_encode($items, JSON_FORCE_OBJECT)?>;
	var campos = <?php echo json_encode($array_data_formulario['columnas'], JSON_FORCE_OBJECT)?>;
	$(document).ready(function(){
		$('#guardarRegistro').click(function () {
			$('#loading').removeClass('hide');
			var $btn = $(this).button('loading');
			$('#errorcamposregistro').addClass('hide');
			setTimeout(function(){
				var data = [];
				var msg = null;
				$("#formato input.requerido, select.requerido").each(function() {
					if(!$(this).val()){
						msg = '<label>El campo '+$(this).context.attributes.titulo.value+' es obligatorio</label>';
					}
				});

				if(msg){
					$btn.button('reset');
					$('#loading').addClass('hide');
					$('#errorcamposregistro').removeClass('hide');
					$('#errorcamposregistro').html('<label><b>Error!</b> '+msg+'</label>');
					return false;
				}

				var url = '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tablaspropiasempresa%2Fguardaregistro'?>';
				if($('#camposRegistro #id_registro_editado').length == 1)
					url = '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tablaspropiasempresa%2Feditaregistro'?>';

				$.ajax({
					url: url,
					type: 'post',
					async: false, 
					dataType: "json",
					data: $('#camposRegistro').serialize(),
					success: function (data) {
						if(data.success == 0){
							lanzaRespuesta(titulo, data);
							$btn.button('reset');
						}else{
							lanzaRespuesta(titulo, data, true);
						}
						$('#loading').addClass('hide');
						$("#formato").modal("hide");
					}
				});
			}, 3);
		});
	});

	function agregarRegistro(){
		$('#camposRegistro #id_registro_editado').remove();

		// Borrar campos
		$.each(campos, function( index, value ) {
			if(value.id == 'activate'){
				$('#'+value.id).val(1).trigger('change');
			}else{
				$('#'+value.id).val('').trigger('change');
			}
		});

		$("#formato").modal("show");
	}

	// Se agrega para corregir el error en la falla de los filtros de los select2
	$("#formato").on("shown.bs.modal", function () {
		setTimeout(function () {
			console.log('---->>>');
			$('#formato select.selectLista').select2({
				// dropdownParent: $('#formato'), // Esto asegura que el dropdown se renderice dentro del modal
				dropdownParent: $('#updateModalContent').closest('div'),   // Ajusta al contenedor correcto
				// dropdownParent: $('.modal-body').closest('div'),   // Ajusta al contenedor correcto
				placeholder: "Seleccione ...",
				theme: "krajee",
				width: '100%',
				language: 'es',
				allowClear: true,
			}).on("select2:select", function(e) {
			}).on("select2:unselect", function(e) {
			}).on("select2:opening", function(e) {
				console.log('opening')
				$('#formato').removeAttr('tabindex', '-1');
			}).on('select2:open', function() {console.log('open')
				$('.select2-dropdown').css('position', 'absolute'); // Forzar la posición correcta
			})
			.next('.select2-container').addClass('select2-container--small'); // Agrega la clase personalizada	

			$('select.select2-init').each(function () {
				const $select = $(this);
				const tipo = $select.data('type');
				const tablabd = $select.data('tablabd');
				const campos = $select.data('campos');
				const id = $select.attr('id');

				let config = {
					dropdownParent: $('#updateModalContent').closest('div'),
					placeholder: 'Seleccione ...',
					theme: 'krajee',
					width: '100%',
					language: 'es',
					allowClear: true
				};

				// if (tipo === 'basica') {
					config.minimumInputLength = 3;
					config.ajax = {				
						url: `<?=Yii::$app->request->baseUrl?>/index.php?r=tablaspropiasempresa%2Fcargartablabasica&tablabd=${tablabd}&campos_tablabd=${campos}`,
						dataType: 'json',
						delay: 350,
						data: function (params) {
							return {
								q: params.term,
								page: params.page
							};
						},
						processResults: function (data, params) {
							return {
								results: $.map(data, function (item) {
									return {
										id: item.id,
										text: item.nombre
									};
								})
							};
						},
						cache: true
					};
					config.escapeMarkup = function (markup) { return markup; };
					config.templateResult = function (repo) {
						console.log(repo);
						if (repo.loading) return repo.text;
						return '<div style="overflow:hidden;">'+repo.text+'</div>';
					};
				// }

				$select.select2(config)
					.on("select2:select", function () {
						$('#formato').removeAttr('tabindex');
					})
					.on("select2:unselect", function () {})
					.on("select2:opening", function () {
						$('#formato').removeAttr('tabindex');
					})
					.on('select2:open', function () {
						$('.select2-dropdown').css('position', 'absolute');
					})
					.next('.select2-container').addClass('select2-container--small');
			});			
		 }, 20); // Se da un pequeño retraso para asegurarse de que los elementos existen en el DOM
	});

	function editaRegistro(id){
		// Cargar campos con informacion
		$.each(campos, function( index, value ) {
			if(value.tablabd && !value.opcion){
				$("#camposRegistro #"+value.id).append(new Option(items[id][value.id], items[id]['id_'+value.tablabd]));
			}

			var valor = null;
			if(value.tablabd){
				valor = items[id]['id_'+value.tablabd];
			}else{
				if(items[id]['id_'+value.id]){
					valor = items[id]['id_'+value.id];
				} else {
					valor = items[id][value.id];
				}
			}

			$('#'+value.id).val(valor).trigger('change');
		});

		$('#camposRegistro').append('<input type = "hidden" id = "id_registro_editado" name = "id_registro_editado" value = "'+items[id]['id_'+'<?=$tabla?>']+'">');

		$("#formato").modal("show");
	}

	function eliminarRegistro(id){
		$('#camposRegistro #id_registro_editado').remove();
		lanzaConfirmacion(titulo,"<label>¿Seguro(a) que desea eliminar el registros seleccionado?</em>.<br>¿Desea continuar?</label>", "Eliminar("+id+")");
		// $("#BtnCerrar").attr("onclick", "reset()");
	}
	
	function Eliminar(id){
		$('#loading').removeClass('hide');
		setTimeout(function(){
			$.ajax({
				url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=tablaspropiasempresa%2Fborraregistro'?>',
				type: 'post',
				async: false, 
				dataType: "json",
				data: {'tabla': '<?=$tabla?>', 'id':id},
				success: function (data) {
					$('#loading').addClass('hide');
					if(data.success == 0){
						lanzaRespuesta(titulo, data);return false;
					}else{
						lanzaRespuesta(titulo, data, true);return false;
					}
				}
			});
		}, 3);
	}

	function CrearPlantilla() {
		var filename = 'plantilla_<?= strtolower(Html::encode($modulo)) ?>';
		let table = document.querySelector("#Tbl_plantilla");
		TableToExcel.convert(table, { 
			name: filename ? '<?=date("Y-m-d h_i_s")?> '+filename.toUpperCase() + '.xlsx' : 'excel_data.xlsx',
			sheet: {
				name: 'Sheet 1'
			}
		});
	} 

    function AgregarMasivo(btn){
		var $btn = $(btn).button('loading');
		$('#loading').removeClass('hide');
		$('#errormasivo').addClass('hide');

		if(!$("#file").val()){
            $('#errormasivo').html('<label><b>Error!</b> Se debe selecionar el archivo con información.</label>');
            $('#errormasivo').removeClass('hide');
			$btn.button('reset');
			$('#loading').addClass('hide');
			event.preventDefault();
		}
	}

    function descargaExcel(){
        var url = '<?php echo Yii::$app->request->baseUrl?>/index.php?r=site%2Fdescargaexcel';
        var form = $('<form class="hide" action="' + url + '" method="post" target="_blank">' +
          '<input type="text" name="modulo" value="tablaspropiasempresa" />' +
          '<input type="text" name="tabla" value="<?=$tabla?>" />' +
          '<input type="text" name="idelemento" value="<?=Yii::$app->request->get('idelemento')?>" />' +
          '</form>');
		$('body').append(form);
		$(form).submit();
    }
</script>