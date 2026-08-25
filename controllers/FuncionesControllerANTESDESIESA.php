<?php
namespace app\controllers;

use Yii;
use yii\widgets\ActiveForm;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
use kartik\select2\Select2;
use kartik\widgets\FileInput;//https://github.com/kartik-v/yii2-widget-fileinput, http://plugins.krajee.com/file-input-ajax-demo/8, https://www.yiiframework.com/forum/index.php/topic/71991-kartik-vyii2-widget-fileinput-how-to-remove-the-image/, http://demos.krajee.com/widgets#star-rating, http://plugins.krajee.com/file-preview-management-demo#preview-data
use dosamigos\ckeditor\CKEditor;


// https://github.com/morrislaptop/firestore-php
use Morrislaptop\Firestore\Factory;
use Kreait\Firebase\ServiceAccount;
use app\models\Opcion;
use app\models\Alistamiento;
use app\models\ValorVariableActivo;
use app\models\Activo;
use app\models\Users;
use app\models\UsuarioEmpleado;
use app\models\Empleado;
use app\models\EmpleadoActivo;
use app\models\Consultas;

use app\models\VariableControlActivo;
use app\models\SoporteAlistamiento;

class FuncionesController extends Controller
{
	public function __construct(){
		//$this->validatePermisosUrl();
	}

	public function MenuPrincipal($array_menu){//echo "<pre>";print_r($array_menu);die;
		?>
		<style type="text/css">
			#MenuPrincipal ul li a{
				text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
				text-align: justify;
				font-stretch: condensed;
			}
        </style>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
        <nav id="MenuPrincipal" class="navbar navbar-inverse sidebar" role="navigation" style="position: absolute;height: auto;top: 72px;left: 4px;z-index: 1000;">
            <div class="container-fluid">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#">Menú Módulo</a>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1">
                    <ul class="nav navbar-nav">
                        <?php
                        foreach ($array_menu as $key => $value) {
                            if(isset($value['opciones'])){// echo "<pre>";print_r($value['opciones']);die;
                                foreach ($value['opciones'] as $nombre => $items) {//echo "<pre>";print_r($items);
                                    if(isset($items['opciones'])){
                                         $link = '';
                                        ?>
                                        <li class="dropdown" style="font-size:0.9em">
                                            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><?= $items['nombre']?><span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-th-list"></span></a>
                                            <ul class="dropdown-menu forAnimate" role="menu">
                                            <?php
                                            foreach ($items['opciones'] as $nombre1 => $items1) {
                                                if(isset($items1['opciones'])){
                                                    //Agregar recorrido a nuevo nivel
                                                }else{
                                            
                                                    if(Strlen($items1['nombre'])>28) 
                                                        $items1['nombre'] = substr($items1['nombre'], 0, 28) . "<br>". substr($items1['nombre'] , 28);

                                                    $link = $value['url'].'/'.$items1['url'];
                                                    echo "<li style='font-size:0.9em'>".Html::a($items1['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', [$link, 'id' => $nombre], ['style'=>'font-size:0.9em'])."</li>";
                                                }
                                            }
                                            ?>
                                            </ul>
                                        </li>
                                        <?php
                                    }else{
                                        $link = $value['url'].'/'.$items['url'];
                                        echo "<li style='font-size:0.9em'>".Html::a($items['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-list-alt"></span>', [$link, 'id' => $nombre], ['style'=>'font-size:0.9em'])."</li>";
                                    }
                                }  
                            }
                        }
                        ?>
                        <li><?= Html::a('Menú principal <span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', ['/site/menu'], ['style'=>'font-size:0.9em']);?></li>
                    </ul>
                </div>
            </div>
        </nav>
		<?php
	}

	public function MenuModulos($array_modulos){
    	?>
		<style type="text/css">
			.clase_modulos{
				overflow-x: hidden;
				overflow-y: auto;
				overflow-y: overlay;
				height: calc(100vh - 25vh) !important;
				display: block;
				left: -1px;
			}

			.clase_modulos::-webkit-scrollbar {
				width: 8px;     /* Tamaño del scroll en vertical */
				height: 8px;    /* Tamaño del scroll en horizontal */
			}
			 
			.clase_modulos::-webkit-scrollbar-track {
				box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.3);
				background: #fff;
				border-radius: 4px;
			}
			 
			.clase_modulos::-webkit-scrollbar-thumb {
				background-color: darkgrey;
				border-radius: 4px;
			}
		</style>

        <script type="text/javascript">
             $(function () {
                $('[data-toggle="tooltip"]').tooltip();
                $('[data-toggle="popover"]').popover();
            })           
        </script>
        <div class="position_modulos">
    	<div class = "col-md-12 text-warning text-center"><h5><b style="color: white">MÓDULOS</b></h5></div>
        <div id = "menu_modulos" class = "col-md-12 text-warning text-center clase_modulos">
            <?php
            foreach ($array_modulos as $key => $opciones_menu) {
                if(isset($opciones_menu['url']) && !empty($opciones_menu['url'])){
                    $link = $opciones_menu['url'];
				}

                //Obtener link de primer menu para direccionar por defecto a este.
                $link_aux = '';
                if(isset($opciones_menu['opciones']) && !empty($opciones_menu['opciones'])){
                    //busca link en primer nivel
                    foreach ($opciones_menu['opciones'] as $key1 => $value) {
                        if(empty($link_aux) && isset($value['opciones'])){
                            //busca link en segundo nivel
                            foreach ($value['opciones'] as $key2 => $value1){
                                if(empty($link_aux)){
                                    $link_aux = $value1['url'];
									$id = $key2;
                                }
                            }
                        }else{
                            if(empty($link_aux)){
                                $link_aux = $value['url'];
								$id = $key1;
							}
                        }
                    }
                }

                $link = $link .'/'.$link_aux;

                if(empty($link_aux) || empty($link))
                    $link = 'site/menu';     

                if(isset($opciones_menu['imagen']) && !empty($opciones_menu['imagen']))
                    $imagen = \Yii::$app->request->BaseUrl.'/img/application/'.$opciones_menu['imagen'];
                else
                    $imagen = \Yii::$app->request->BaseUrl.'/img/application/no-disponible.png';
                ?>
                <div class="card col-sm-6 col-md-12 text-center">
                    <div class="thumbnail">
                        <!-- https://getbootstrap.com/docs/4.0/components/popovers/ -->
                        <?= Html::a('<img class="img-fluid" src="'.$imagen.'" alt="", style="size:30px; border:none">', [$link, 'id' => $id], [
                            'class'=>'', 
                            // 'data-method'=>'post', 
                            'data-toggle' => 'popover',
                            'data-trigger' => 'hover',
                            'data-placement' => 'left',
                            'data-content' => $opciones_menu['nombre'],
                            'data-container' => "body",
                        ]);
                        ?>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
        </div><?php
	}

	public function FormularioDinamico($campos, $modulo, $id_formulario, $permisos){
        // echo "<pre>";print_r($permisos);die;
        ?>
        <form id="formularioCampos" action="guardaResultados" method="post">
            <script type="text/javascript">
            $(function() {
                $('[data-toggle="popover"]').popover({});

                $("#enviar").click(function() {
                    var $btn = $(this).button('loading');
                    array_datos = [];
                    var formularioValido = 1; 
                    $("#profile div, input:text, textarea").each(function(e){
                       //Si tiene clase requerido y esta en blanco para el proceso detiene el proceso para que ingrese todos los cambios
                        if($(this).hasClass("requerido") && !$(this).val()){
                            $("#div-error_field-"+$(this).attr('name')).removeClass( "hide" );
                            $("#div-error_radio-"+$(this).attr('name')).removeClass( "hide" );
                            formularioValido = 0;
                            $btn.button('reset');
                        }
                        array_datos.push({"id_campo": $(this).attr('id'), "value": $(this).val()}); 
                    });


                    var data = [];
                    var msg = validarFileInput();
                    if(msg !=''){
                        data['msg'] = msg;
                        lanzaRespuesta(null, data);
                        formularioValido = 0;
                        $btn.button('reset');
                    }

                    if(formularioValido == 1){
                        $.ajax({
                            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=site%2Fguardadogeneral' ?>',
                            type: 'post',
                            dataType: "json",
                            data: {'id_elemento': <?=$id_formulario?>,'data': array_datos},
                            success: function (data) {
                                lanzaRespuesta(null, data);
                                $btn.button('reset');
                            }
                        });
                    }
                });
            });
            </script>
            <?php
			foreach ($campos as $key => $campo) {//echo "<pre>";print_r($campo);//die;
                ($campo['obligatorio_campo']==1)?$requerido = 'requerido':$requerido = '';
                ($campo['visible_campo']==1)?$visible = '':$visible = 'hide';
                $ayuda = '';
                if($campo['texto_ayuda_campo'])
                    $ayuda = '<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'.$campo['texto_ayuda_campo'].'"></span>';
                switch ($campo['tipo_campo_campo']) {
                    case 'field':
                        echo '<div id="div_campo_'.$key.'" class="'.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'">';
                            echo '
                                  <p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label></p>
                                  <p><input type="text" id="'.$key.'" name="'.$campo['nombre_campo'].'" value="'.$campo['valor_campo'].'" class = "form-control validacion_field '.$requerido.'"></p>
                                  <p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                  Campo no puede ser vacio</p>
                                  ';
                        echo '</div>';
                        break;
                    case 'select':
                        echo '<div id="div_campo_'.$key.'" class="'.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'">';
                            echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label></p>';
                            $lista_items = '';
                            foreach ($campo['opciones'] as $key => $value) {
                                $selected = 'selected = ""';
                                if($campo['valor_campo'] == $value['value_opcion'])
                                    $selected = 'selected = "selected"';

                                $lista_items.= '<option value = "'.$value['value_opcion'].'" '.$selected.'>'.$value['texto_opcion'].'</option>';
                            }
                            echo '<p><select id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "form-control validacion_field '.$requerido.'">'.$lista_items.'</select></p>';

                            echo '
                                <p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                  Campo no puede ser vacio</p>
                            ';
                        echo '</div>';
                        break;
                    case 'radio': case 'checkbox': 
                        echo '<div id="div_campo_'.$key.'" class="'.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'">';
                            echo '<label>'.$campo['texto_campo'].'   '.$ayuda.'</label>
                            <input type="text" id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "hide validacion_field '.$requerido.'">';
                            if($campo['tipo_campo_campo'] == 'radio')
                                echo '<p><span class="label_seleccion">Seleccione una opción</span></p>';
                            else
                                echo '<p><span class="label_seleccion">Seleccione una o mas opciones</span></p>';
                            
                            echo '<div class="col-md-12 btn-group btn-group-toggle" data-toggle="buttons">';
                            $nombre_campo = "'".str_replace('-', '', $campo['nombre_campo'])."'";
                            foreach ($campo['items'] as $key1 => $value) {
                                echo '<label class="text-justify col-md-6 btn btn-default" onclick="cargar_dato('.$nombre_campo.','.$key1.','."'".$campo['tipo_campo']."'".')">
                                        <input type="'.$campo['tipo_campo'].'">'.$value.'
                                      </label>
                                ';
                            }
                            echo '</div>';
                            echo '
                                <p id ="div-error_radio-'.$campo['nombre_campo'].'" class="help-block help-block-error hide">
                                    <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                    Seleccione opcion(es)
                                </p>
                            ';
                        echo '</div>';
                        break;
                    case 'textarea':
                        echo '<div id="div_campo_'.$key.'" class="col-sm-12 col-md-'.(isset($campo['cell_bootstrap_campo'])?$campo['cell_bootstrap_campo']:6).'">';
                        echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label></p>
                        <p><textarea id="'.$key.'" name="'.$campo['nombre_campo'].'" class = "form-control" '.$requerido.' style="resize:none">'.$campo['valor_campo'].'</textarea></p>';
                        echo '</div>';
                        break;
                    case 'TextEditor':
                        echo '<div id="div_campo_'.$key.'" class="'.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'" style="z-index:0 !important">';
                            echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label></p>';
                            echo CKEditor::widget([ 
                                    'name' => $campo['nombre_campo'],
                                    'id' => $key,
                                    'value' => $campo['valor_campo'],
                                    'preset' => 'custom',
                                    
                                    'clientOptions' => [
                                        'height' => 200, 
                                        'width' => '100%',
                                        'resize_enabled' => false,
                                        'resize_maxHeight' => '600',
                                        'toolbarGroups' => [
                                            ['name' => 'clipboard', 'groups' => ['clipboard', 'undo' ]],
                                            ['name' => 'basicstyles', 'groups' => ['basicstyles', 'cleanup' ]],
                                            ['name' => 'paragraph', 'groups' => ['list', 'indent', 'blocks', 'align', 'bidi' ]],
                                            ['name' => 'colors'],
                                            '/', //es salto de linea
                                            ['name' => 'styles'],
                                            ['name' => 'insert', 'groups' => [ 'Table']],
                                            ['name' => 'links'],
                                            ['name' => 'editing', 'groups' => ['find', 'selection', 'spellchecker' ]],
                                            ['name' => 'tools', 'groups' => [ 'Maximize', 'ShowBlocks']],
                                            ['name' => 'document'],
                                            ['name' => 'others'],
                                        ],
                                    ],
                                ]);
                            echo '
                                <p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                  Campo no puede ser vacio</p>
                            ';
                        echo '</div>';
                        break;
                    case 'UploadDocument':
                        $array_archivos = [];$array_imagenes=[];
                        if(isset($campo['archivo'])){
                            foreach ($campo['archivo'] as $id_archivo => $nombre) {
                                $array_archivos[] = array(
                                    'caption' => str_replace($this->limpiarCaracteresEspeciales($modulo).' - ', '', trim($nombre)),
                                    'width' => '120px',
                                    'url' => Url::to(['/site/eliminacionarchivos']),
                                    'key' => $id_archivo,
                                );
                                if(pathinfo($nombre, PATHINFO_EXTENSION) <> 'jpg' && pathinfo($nombre, PATHINFO_EXTENSION) <> 'png')
                                    $array_archivos[count($array_archivos) - 1]['type'] = pathinfo($nombre, PATHINFO_EXTENSION);

                                $array_imagenes[] = Yii::$app->request->baseUrl.'/uploads/'.$nombre;
                            }
                        }

                        $disabled = true;
                        $showRemove = true;
                        $showUpload = true;
                        if(isset($permisos[2])){
                            $disabled = false;
                            $showRemove = false;
                            $showUpload = false;
                        }

                        echo '<div id="div_campo_'.$key.'" class="'.$visible.' col-sm-12 col-md-'.$campo['cell_bootstrap_campo'].'">';
                            echo '<p><label>'.$campo['texto_campo'].'   '.$ayuda.'</label></p>';
                            echo FileInput::widget([
                                'name' => 'file',
                                'disabled' => $disabled,
                                'options'=>[
                                    'enctype' => 'multipart/form-data',
                                    'multiple'=>true,
                                ],
                                'language' => 'es',
                                'pluginOptions' => [
                                    'maxFileSize'=> Yii::$app->params['maxFileSize'],
                                    'uploadUrl' => Url::to(['/site/guardadoarchivos']),
                                    'minFileCount' => 1,
                                    // 'maxFileCount' => 4,
                                    'overwriteInitial'=>false,
                                    'initialPreview' => $array_imagenes,
                                    'initialPreviewDownloadUrl' => 'uploads/'.$this->limpiarCaracteresEspeciales($modulo).' - '.'{filename}',
                                    'initialPreviewConfig' => $array_archivos,
                                    'purifyHtml' => true,
                                    'uploadExtraData' => [
                                        'nombre_modulo' => $modulo,
                                        'id_elemento' => $id_formulario,
                                        'id_campo' => $key
                                    ],
                                    'initialPreviewAsData'=> true,
                                    // 'allowedFileTypes' => ["imagen", "pdf"],
                                    'allowedFileExtensions' => ["jpg", "png", "pdf"],
                                    'initialCaption'=>"Seleccione archivo a subir",
                                    // 'actionUpload' => false,
                                    // 'actionDownload' => false,
                                    // 'btnUpload' => false,
                                    // 'initialPreviewShowDelete'=> false,
                                    // 'showUploadedThumbs'=> false,
                                    'showRemove' => $showRemove,
                                    'showUpload' => $showUpload,
                                ],
                                'pluginEvents'=>[
                                   "filebatchselected" => "function(event, files) {
                                        $('#enviar').removeAttr('disabled');
                                    }",
                                   'fileuploaderror'=>'function(event, data, msg) {
                                        $("#enviar").attr("disabled","disabled");
                                    }',

                                   'filepreajax'=>'function(event, data, msg) {
                                        $("#enviar").attr("disabled","disabled");
                                    }',

                                   'fileuploaded'=>'function(event, data, msg) {
                                        $("#enviar").removeAttr("disabled");
                                    }',
                                ],
                            ]);
                            echo '
                                <p id ="div-error_field-'.$campo['nombre_campo'].'" class="help-block help-block-error has-error hide">
                                  <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                  Campo no puede ser vacio</p>
                            ';
                        echo '</div>';
                        break;                                
                    default:
                        echo '<div class="col-md-'.$campo['cell_bootstrap_campo'].' alert alert-danger">';
                            echo "<b>ERROR</b> al crear el campo <em><b>".$campo['texto_campo']. '</b></em>. Por favor comuniquese con el administrador del sistema';
                        echo '</div>';
                        break;
                }
                if($campo['salto_campo'])
                    echo '<div id="div_salto_campo_'.$key.'" class="'.$visible.' col-md-12 clearfix"><hr/></div>';
			}
			?>
            <div class="col-md-12"><br/></div>
            <?php if(isset($permisos[2])){?>
            <div class="col-md-2">
                <button type="button" class="btn btn-success" id="enviar" name="enviar" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Realizando proceso">Guardar</button>
            </div>
            <?php }?>
		</form>
		<?php
	}

    public function actualizar_desde_firestore(){
        try {
            date_default_timezone_set('America/Bogota');
            // https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
            // $serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/sigmansas-7109c-a05b255cf79f.json');
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/administremos2-1aea3df7d800.json');
            $firestore = (new Factory)
                ->withServiceAccount($serviceAccount)
            ->createFirestore();

            $collectionReference = $firestore->collection('messages');
            $snapshot = $collectionReference->documents();

            $transaction = Yii::$app->db->beginTransaction();
            $array_data = [];
            foreach ($snapshot as $value) {
				if(trim($value->get('id_empresa')) == trim(Yii::$app->user->identity->id_empresa)){
					$existentes = Alistamiento::find()
						->where("key_firebase=:key_firebase", [":key_firebase" => $value->get('fecha')])
					->One();

					if(!$existentes){
						$vehiculo = Activo::find()
							->where("upper(codigo)=:codigo AND id_version_pesv=:id_version_pesv", [":codigo" => trim($value->get('vehi')), 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
						->One();

						if($vehiculo){
							foreach($vehiculo->variableControlActivos AS $data_vehiculo){
								if($data_vehiculo->num_variable == 1 && $data_vehiculo->activate == 1){
									$id_variable_control = $data_vehiculo->id_variable_control;
								}
							}

							$usuario = UsuarioEmpleado::find()
								->where("trim(id_empleado)=:id_empleado", [":id_empleado" => $value->get('id')])
							->One();

							$fecha = str_replace('T', ' ', substr($value->get('fecha'), 0 , 19));

							if($value->existencia('kilometraje') && $value->existencia('combustible') && $value->get('fecha') && $value->get('vehi')) {

								$fotos = null;
								if($value->existencia('fotos') && $value->get('fotos')){
									$fotos = $value->get('fotos');
								}

								$array_data[$value->get('fecha')][$value->get('vehi')] = [
									'novedad' => trim(str_replace('undefined', '', $value->get('novedadaRevision'))),
									'id_variable_control' => $id_variable_control,								
									'valor_variable' => $value->get('kilometraje'),
									'combustible' => $value->get('combustible'),
									'fecha_reporte' => $fecha,
									'id_activo' => $vehiculo->id_activo,
									'codigo' => $vehiculo->codigo,
									'placa' => $vehiculo->placa,
									'fecha' => $value->get('fecha'),
									'id' => $usuario['id'],
									'key' => $value->get('key'),
									'fotos' => $fotos,

								];

								if($value->existencia('novedad')) {
									$array_data[$value->get('fecha')][$value->get('vehi').'-novedad'] = [
										'novedad' => $value->get('novedad'),
										'observacion' => $value->get('observacion'),
										'id_variable_control' => $id_variable_control,
										'valor_variable' => $value->get('kilometraje'),
										'combustible' => $value->get('combustible'),
										'fecha_reporte' => $fecha,
										'id_activo' => $vehiculo->id_activo,
										'codigo' => $vehiculo->codigo,
										'placa' => $vehiculo->placa,
										'fecha' => $value->get('fecha'),
										'id' => $usuario['id'],
										'key' => $value->get('key'),
										'fotos' => null,
									];
								}
							}   
						}
					}
				}
			}
            ksort($array_data);//Se ordena por fecha de creacion de la revisión.
			// echo "<pre>";print_r($array_data);die;

            //Se guarda backup de revisiones creadas en la APP
            if(!empty($array_data))
                $backup = $this->archivoBackup($array_data);

			$id_fuente = "SYSRP";

            //Se guarda las opciones que no se marcaron en la lista de chequeo
            foreach ($array_data as $key => $value) {//
				// echo "<pre>";print_r($value);
                $nro_revision = Alistamiento::find()
                    ->innerJoinWith('activo', 'activo.id_activo = Alistamiento.id_activo')
                    ->where("alistamiento.activate=:activate AND activo.activate=:activate AND id_version_pesv=:id_version_pesv", [":activate" => 1, 'id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
                ->max('nro_revision');

                foreach ($value as $vehi => $data) {
                    $array_revisiones = explode('<|>', $data['novedad']);
                    $array_revisiones = array_filter($array_revisiones);
                    foreach ($array_revisiones as $rev) {
                        $pregunta = Opcion::find()
                            ->where("trim(nombre)=:nombre", [":nombre" => trim(str_replace('undefined', '', $rev))])
                        ->One();

						if(Users::findOne([$data['id']])){
							$alistamiento = new Alistamiento();
							$alistamiento->fecha_reporte = $data['fecha_reporte'];
							$alistamiento->fecha_creacion = date("Y-m-d H:i:s");
							$alistamiento->novedad = trim(str_replace('undefined', '', $rev));
							$alistamiento->id_variable_control = $data['id_variable_control'];
							$alistamiento->valor_variable = $data['valor_variable'];

							if(isset($data['observacion']))
								$alistamiento->instruccion_recibida = $data['observacion'];

							$alistamiento->combustible = $data['combustible'];
							$alistamiento->usuario_id = isset($data['id'])?$data['id']:1;
							$alistamiento->activate = 1;
							$alistamiento->id_activo = $data['id_activo'];
							$alistamiento->codigo = $data['codigo'];
							$alistamiento->placa = $data['placa'];
							$alistamiento->id_pregunta = isset($pregunta['id_opcion'])?$pregunta['id_opcion']:null;
							$alistamiento->nro_revision = isset($nro_revision)?($nro_revision+1):1;
							$alistamiento->tipo = $id_fuente;
							$alistamiento->id_modo_deteccion = null;
							$alistamiento->key_firebase = $data['fecha'];
							if(!$alistamiento->save()){
								Yii::error("No se pudo guardar alistamiento desde app: " . print_r($alistamiento->getErrors(), true), "error", "application.controller.VehiculoController");
								$transaction->rollback();
							}else{
								if($data['fotos'] && !empty($data['fotos'])){
									foreach ($data['fotos'] as $data_foto) {
										// echo "<pre>data_foto = ";print_r($data_foto);
										if(trim($rev) == trim($data_foto['item'])){
											$pregunta = Opcion::find()
												->where("trim(nombre)=:nombre", [":nombre" => trim(str_replace('undefined', '', $data_foto['item']))])
											->One();
											// echo "<pre>pregunta = ";print_r($pregunta);

											$SoporteAlistamiento = new SoporteAlistamiento();
											$SoporteAlistamiento->id_alistamiento = $alistamiento->id_alistamiento;
											$SoporteAlistamiento->id_pregunta = isset($pregunta['id_opcion'])?$pregunta['id_opcion']:null;
											$SoporteAlistamiento->nombre = $data_foto['foto'];
											$SoporteAlistamiento->usuario_id = Yii::$app->user->id;
											$SoporteAlistamiento->activate = 1;
											$SoporteAlistamiento->fecha_creacion = date('Y-m-d H:i:s');
											if(!$SoporteAlistamiento->save()){
												Yii::error("No se pudo guardar el soporte del alistamiento: " . print_r($SoporteAlistamiento->getErrors(), true), "error", "application.controller.VehiculoController");
												$transaction->rollback();
												return json_encode(array('success' => 0, 'msg' => 'No se pudo guardar la información'));exit;
											}
										}
									}
								}

								// Actualizar variable de control
								if (in_array($id_fuente, Yii::$app->params['fuente_actualizacion_varcontrol_activa'])) {
									// Se actualiza variable de control
									ValorVariableActivo::updateAll(['activate' => 0], 'id_activo = '.$data['id_activo'].' AND id_variable_control = '.$data['id_variable_control']);
									$ValorVariableActivo = new ValorVariableActivo();
									$ValorVariableActivo->id_variable_control = (string)$data['id_variable_control'];
									$ValorVariableActivo->valor_variable = $data['valor_variable'];
									$ValorVariableActivo->usuario_id = Yii::$app->user->id;
									$ValorVariableActivo->fecha_creacion = date('Y-m-d H:i:s');
									$ValorVariableActivo->activate = 1;
									$ValorVariableActivo->id_activo = (string)$data['id_activo'];
									$ValorVariableActivo->fecha_lectura = $data['fecha_reporte'];
									$ValorVariableActivo->fuente_actualizacion = $id_fuente;
									if(!$ValorVariableActivo->save()){
										Yii::error("No se pudo guardar valor variable en el alistamiento: " . print_r($ValorVariableActivo->getErrors(), true), "error", "application.controller.VehiculoController");
										$transaction->rollback();
									}else{
										if($backup)
											$firestore->collection('messages')->document($data['key'])->delete();
									}
								}else{
									if($backup)
										$firestore->collection('messages')->document($data['key'])->delete();
								}
							}
						}
					}
				}
			}
			$transaction->commit();
        } catch (Exception $e) {
            Yii::error("Excepción capturada en consultar firebase: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

    public function archivoBackup($array_data){
        try {
            date_default_timezone_set('America/Bogota');
            // $nombre_archivo = 'backups/'.date('Y-m-d H.i.s').'_Revisiones_'.Yii::$app->user->identity->empresa.'.txt'; 
            $nombre_archivo = 'backups/'.date('Y-m-d').'_Revisiones_'.Yii::$app->user->identity->empresa.'.txt'; 
            $contenido = date('Y-m-d H:i:s')."\r\n".json_encode($array_data)."\r\n\r\n"; 
            fopen($nombre_archivo, 'a+');

            // Asegurarse primero de que el archivo existe y puede escribirse sobre el. 
            if (is_writable($nombre_archivo)) { 
               // En nuestro ejemplo estamos abriendo $nombre_archivo en modo de adicion. 
               // El apuntador de archivo se encuentra al final del archivo, asi que 
               // alli es donde ira $contenido cuando llamemos fwrite(). 
               if (!$gestor = fopen($nombre_archivo, 'a')) { 
                    Yii::error("No se puede abrir el archivo ($nombre_archivo)");
                    return false;
               } 

               // Escribir $contenido a nuestro archivo abierto. 
               if (fwrite($gestor, $contenido) === FALSE) { 
                   Yii::error("No se puede escribir al archivo ($nombre_archivo)");
                   return false;
               } 
                
               // echo "&Eacute;xito, se escribi&oacute; ($contenido) al archivo ($nombre_archivo)"; 
               fclose($gestor);
               return true;
            } else {
                Yii::error("No se puede escribir sobre el archivo $nombre_archivo");
            }
        } catch (Exception $e) {
            Yii::error("Excepción capturada en consultar firebase: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
            return false;
        }
    }

    public function actualizar_conductor_firestore($responsables, $array_asignaciones_actuales, $id_revision, $activo, &$transaction){
        try {
            date_default_timezone_set('America/Bogota');
            // https://googlecloudplatform.github.io/google-cloud-php/#/docs/cloud-firestore/v0.3.2/firestore/querysnapshot
            // $serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/sigmansas-7109c-a05b255cf79f.json');
			$serviceAccount = ServiceAccount::fromJsonFile(__DIR__.'/administremos2-1aea3df7d800.json'); 			
            $firestore = (new Factory)
                ->withServiceAccount($serviceAccount)
            ->createFirestore();

			// Información empresa
			$collectionReference = $firestore->collection('empresas');
			$snapshot = $collectionReference->documents();
			foreach ($snapshot as $value) {
				if($value->existencia('id_administremos') && $value->existencia('id_administremos') == Yii::$app->user->identity->id_empresa)
					$id_empresa = $value->get('id_empresa');
			}

			// Información variable control activo
			// echo "<pre>";print_r((new consultas)->variablesVehiculosEmpresa(null, null, $activo->id_activo));die;			
			foreach((new consultas)->variablesVehiculosEmpresa(null, null, $activo->id_activo) AS $data){
				foreach($data AS $key => $data1){
					// echo "<pre>";print_r($data1);
					if(is_array($data1) && $data1['num_variable'] == 1){
						$id_variable_control = $key;
						// echo "<pre>";print_r($data1['valor_var']);
						$valor_variable = $data1['valor_var'];
						$valor_ied = $data1['iedKms'];
					}
				}
			}

			$id_activo = isset($activo->codigo) && !empty($activo->codigo)?$activo->codigo:$activo->placa;
			$collection = $firestore->collection('Vehiculos');
            // Se borra las asignaciones creadas
            foreach ($array_asignaciones_actuales as $key => $value) {				
				$name = strtoupper($id_activo).'-'.$value;
                $firestore->collection('Vehiculos')->document($name)->delete();
            }

			if($responsables){
				$usuarios = UsuarioEmpleado::find()
					->where("id_empleado IN (".trim($responsables,',').")")
				->All();
				$lista_responsables = null;
				foreach ($usuarios as $key => $value) {
					$name = $id_activo.'-'.$value['id_empleado'];
					$vehiculo = $collection->document(strtoupper($name));
					if($activo->activate == 1){	
						$vehiculo->set([
							'combustible' => 0,
							'empresa' => '/empresas/empresa'.$id_empresa,
							'id' => $activo->id_activo,
							'id_empleado' => (string)$value['id_empleado'],
							'id_empresa' => $id_empresa,
							'id_revision' => $id_revision?$id_revision:0,
							'ied' => $valor_ied,
							'id_variable_control' => $id_variable_control,
							'kilometraje' => $valor_variable,
							'nombre' => strtoupper($id_activo),
						]);
					}
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
            $transaction->rollback();
        }
    }

	/**
	* Se valida disponibilidad WS Infomante
	**/
	public function disponibilidadWS(){
        try {
			$soapURL = Yii::$app->params['consumo_ws_infomante'];
			$curl = curl_init();
			curl_setopt_array($curl, array(    
				CURLOPT_URL => $soapURL,
				CURLOPT_HEADER => true,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_NOBODY => true)
			);

			$headers = explode("\n", curl_exec($curl));
			curl_close($curl);
			sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
			//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
			$accepted_response = array( 200, 301, 302 );
			// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);die;
			if(in_array($httpcode, $accepted_response)) {
				return json_encode(array('success' => 1, 'msg' => "<label>Conexión a infomante disponible</label>"));
			}else{
				return json_encode(array('success' => 0, 'msg' => "Conexión a infomante no disponible"));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
        }
	}

	public function disponibilidadWSSIESA(){
        try {
			$soapURL = Yii::$app->params['consumo_ws_siesa'];
			$curl = curl_init();
			curl_setopt_array($curl, array(    
				CURLOPT_URL => $soapURL,
				CURLOPT_HEADER => true,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_NOBODY => true)
			);

			$headers = explode("\n", curl_exec($curl));
			curl_close($curl);
			sscanf( $headers[0], 'HTTP/%*d.%*d %d', $httpcode );
			//Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
			$accepted_response = array( 200, 301, 302 );
			// echo "<pre>headers: ";print_r($headers);echo "<pre>httpcode: ";print_r($httpcode);die;
			if(in_array($httpcode, $accepted_response)) {
				return json_encode(array('success' => 1, 'msg' => "<label>Conexión a siesa disponible</label>"));
			}else{
				return json_encode(array('success' => 0, 'msg' => "Conexión a siesa no disponible"));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.ActivoController");
        }
	}	

    function limpiarCaracteresEspeciales($string){
        $string = htmlentities($string);
        $string = preg_replace('/\&(.)[^;]*;/', '\\1', $string);
        return $string;
    }

	public function nombreDia($dia){
		//lo devuelve en numero 0 domingo, 1 lunes,....
		switch ($dia){
			case 0: return "Domingo"; break;
			case 1: return "Lunes"; break;
			case 2: return "Martes"; break;
			case 3: return "Miercoles"; break;
			case 4: return "Jueves"; break;
			case 5: return "Viernes"; break;
			case 6: return "Sabado"; break;
		}
	}

	/**
	* Se envia correos electronicos
	**/
	public function envioCorreos($informacion=null, $id_orden_trabajo=null, $id_tarea=null){
        try {
			if(!$informacion){
				Yii::error("No se envia correo por falta de informacion: ", "error", "application.controller.FuncionesController");
			}

			switch ($informacion) {
				case 'confiabilidad':
					//Recorrer empresas para enviar correos alerta
					foreach ((new consultas)->destinatariosCorreos($codigo = 395) as $id_empresa => $value) {// echo "<pre>";echo$id_empresa;print_r($value);
						$data_cadena = 'N';

						$mensaje = '<h2>ORDEN DE TRABAJO CON PARTE(S) DE BAJA CONFIABILIDAD</h2>';
						$mensaje.= '<p>Buenos días estimado cliente <b><em>'.$value['empresa'].'</em></b>. Se esta planeando una orden de trabajo que tiene parte(s) con una confiabilidad menor al <b>'.$value['tiempo_referencia'].'%</b></p>
						';
						$mensaje.= '<center><table width= "96%" border=1 cellspacing="0" cellpadding="0">
							  <tr>
								<th width="5%">COD ACTIVO</th>
								<th width="65%">TAREA</th>
								<th width="15%">ZONA MÁQUINA</th>
								<th width="15%">VARIABLE CONTROL</th>
								<th width="5%">VALOR VARIABLE CONTROL</th>
								<th width="5%">DURACIÓN</th>
								<th width="5%">FRECUENCIA</th>
								<th width="5%">CONFIABILIDAD</th>
								<th width="10%">ORDEN TRABAJO</th>
							  </tr>';

						foreach((new consultas)->dataConfiabilidad($id_orden_trabajo, $id_tarea, $value['tiempo_referencia']) AS $data){
							$data_cadena = 'S';
							$mensaje.= '<tr>
									<td align="center">'.$data['codigo'].'</td>
									<td align="left">'.$data['tarea'].'</td>
									<td align="center">'.$data['zona_maquina'].'</td>
									<td align="center">'.$data['variable_control'].'</td>
									<td align="center">'.$data['valor_var_actual'].'</td>
									<td align="center">'.$data['duracion_parte'].'</td>
									<td align="center">'.$data['frecuencia'].'</td>
									<td align="center">'.ROUND($data['confiabilidad'], 1).'%</td>
									<td align="center">'.$data['id_orden_trabajo'].'</td>
								</tr>';
						}
						$mensaje.= "</table></center>";

						$mensaje.='<em><br/><hr/>';

						$mensaje.='
						<table style="color:red">
							<tr>
								<td>
									<img src="../web/img/sigman.png" alt="">
								</td>
								<td>
									<em><b>
										ADMINISTREMOS - SIGMANSAS SAS<br/>
										Departamento de Sistemas
									</b></em>
								</td>
							</tr>
						</table>
						';

						if($data_cadena == 'S'){
							$this->sendMail($mensaje, $value);
						}
					}
					
					break;
			}		

        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            Yii::error("Excepción capturada: " . print_r($e->getMessage(), true), "error", "application.controller.FuncionesController");
        }
	}

	/**
	* Disparador correos correos electronicos
	**/
    public function sendMail($miMensaje = null, $array_configuracion){
    	try{
			Yii::$app->mailer->compose()
				->setFrom(['soporte@admon.sao6.com.co' => 'Sigmansas - Administremos'])
				->setTo($array_configuracion['destinatarios'])
				->setSubject($array_configuracion['nombre_alerta'].' Planeación')
				->setHtmlBody($miMensaje,'text/html')// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
				->send();

			// echo "correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo informacion vencimiento documentos activos\n" . "<pre>".print_r($Ste) . "\n";
		}
    }
}
?>