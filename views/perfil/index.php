<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use kartik\select2\Select2;
use yii\bootstrap\Button;
use yii\widgets\ActiveForm;
use yii\web\JqueryAsset;
use yii\web\JsExpression;

if(!isset(Yii::$app->user->identity->menu) || !isset($id_modulo)){
    Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista form-humano");
    Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

$array_menu[$id_modulo] = Yii::$app->user->identity->menu[$id_modulo];
$array_modulos = Yii::$app->user->identity->menu;
unset($array_modulos[$id_modulo]);
$this->title = $modulo;

use app\controllers\FuncionesController; 
$objetos = new FuncionesController();

?>

<style type="text/css">
    #MenuPrincipal ul li a{
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        text-align: justify;
        font-stretch: condensed;
    }

    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }
    textarea {
       resize: none;
    }
    img {
        max-width: 100%;
        height: auto;
        width: auto/9; /* Bug de ie8 */
    }

    .popover{
        max-width:700px;
    }
	
	#MenuPrincipal
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus,
	.navbar-inverse .navbar-nav > .open > a, .navbar-inverse .navbar-nav > .open > a:hover, .navbar-inverse .navbar-nav > .open > a:focus,
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus
	{
		color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo']?>;
		background-color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo'];?> !important;
	}
	
	#MenuPrincipal
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus, 
	.navbar-inverse .navbar-nav > .open > a, .navbar-inverse .navbar-nav > .open > a:hover, .navbar-inverse .navbar-nav > .open > a:focus, 
	.navbar-inverse .navbar-nav>.open>a, .navbar-inverse .navbar-nav>.open>a:hover, .navbar-inverse .navbar-nav>.open>a:focus {
		color: #606060 !important;
		background-color: <?=Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_titulo_menu_modulo'];?> !important;
	}
</style>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>

<script src="//rawgithub.com/indrimuska/jquery-editable-select/master/dist/jquery-editable-select.min.js"></script>
<link href="//rawgithub.com/indrimuska/jquery-editable-select/master/dist/jquery-editable-select.min.css" rel="stylesheet">

<div class = "container" id="container_panel">
    <div class="container">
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
                            if(isset($value['opciones'])){//echo "<pre>";print_r($value['opciones']);
                                foreach ($value['opciones'] as $nombre => $items) {//echo "<pre>";print_r($items);
                                    if(isset($items['opciones'])){
                                         $link = '';
                                        ?>
                                        <li class="dropdown" style="font-size:0.9em">
                                            <a href="#" class="dropdown-toggle" data-toggle="dropdown"><?= $items['nombre']?><span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-cog"></span></a>
                                            <ul class="dropdown-menu forAnimate" role="menu">
                                            <?php
                                            foreach ($items['opciones'] as $nombre1 => $items1) {
                                                if(isset($items1['opciones'])){
                                                    //Agregar recorrido a nuevo nivel
                                                }else{

                                                    if(Strlen($items1['nombre'])>28) 
                                                        $items1['nombre'] = substr($items1['nombre'], 0, 28) . "<br>". substr($items1['nombre'] , 28);
                                                    
                                                    $link = $value['url'].'/'.$items1['url'];
                                                    echo "<li style='font-size:0.9em'>".Html::a($items1['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', [$link], ['style'=>'font-size:0.9em'])."</li>";
                                                }
                                            }
                                            ?>
                                            </ul>
                                        </li>
                                        <?php
                                    }else{
                                        $link = $value['url'].'/'.$items['url'];
                                        echo "<li style='font-size:0.9em'>".Html::a($items['nombre'].'<span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-home"></span>', [$link], ['style'=>'font-size:0.9em'])."</li>";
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
    </div>

    <div class="wrapper">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading"><h4><label><?= Html::encode($modulo) ?></label></h4></div>
                <div class="panel-body" style="min-height: 500px;">
                    <?php $form = ActiveForm::begin([
                        'options'=>['enctype'=>'multipart/form-data'] // important
                    ]); ?>

                        <div class= "hide">
                            <?= $form->field($model, 'usuario_id')->hiddenInput(['value' => Yii::$app->user->id]) ?>
                            <?= Html::textInput('campo_lista_menu', '', ['id' => 'campo_lista_menu','class' => 'form-control']) ?>
                            <?= Html::textInput('campo_lista_usuarios', '', ['id' => 'campo_lista_usuarios','class' => 'form-control']) ?>
                        </div>

                        <div class="col-md-12 col-xs-12">
                            <div class="col-md-6 col-xs-12">
                                <?=$form->field($model, 'nombre')->dropDownList($array_perfiles, ['placeholder' => 'seleccione perfil'])->label($model->getAttributeLabel('nombre').' <span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="Para editar perfil seleccionelo de la lista. Para crear perfil digitelo"></span>');?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                            <div class="col-md-3 col-xs-12">
                                <?= $form->field($model, 'codigo')->textInput(['maxlength' => true]) ?>
                                <span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>
                            </div>
                            <div class="col-md-3 col-xs-12">
                                <?=$form->field($model, 'activate')->widget(Select2::classname(), [
                                    'data' => Yii::$app->params['estado_registro'],
                                    'language' => 'es',
                                    'options' => ['placeholder' => 'Seleccione estado ...', 'class' => 'requerido claseCreacion'],
                                    'pluginOptions' => [
                                        'allowClear' => true
                                    ],
                                ]);?>
                            </div>
                        </div>

                        <div class="col-md-6 col-xs-12">
                            <label><b>árbol menú</b></label>
                        </div>
                        <div class="col-md-6 col-xs-12">
                            <label><b>asignación usuarios</b></label>
                        </div>

                        <div class="col-md-12 col-xs-12">
                            <div class="col-md-6 col-xs-12 panel_taxonomia" style="overflow: auto; max-height: 380px; min-height: 380px;">
                                <br>
                                <?php
                                    echo \yiidreamteam\jstree\JsTree::widget([
                                        'containerOptions' => [
                                            'class' => 'data-tree',
                                            'id' => 'arbol'
                                        ],
                                        'jsOptions' => [
                                            'core' => [
                                                'multiple' => true,
                                                'data' => [
                                                    'url' => Yii::$app->request->baseUrl.'/index.php?r=parametros%2Farbolmenu',
                                                    "dataType" => "json" // needed only if you do not supply JSON headers
                                                ],
                                                'themes' => [
                                                    "theme" => "default",
                                                    'dots' => true,
                                                    'icons' => true,
                                                ],
                                                "check_callback" => false, // Las opciones del menu emergente son deshabilitadas con false
                                            ],
       
                                            "plugins" => ["dnd", "state", "checkbox" ],
                                        ]
                                    ]);
                                ?>
                            </div>
                            <div class="col-md-6 col-xs-12 panel_taxonomia"><br>
                                <div class="col-md-1 col-xs-12">
                                    <?= Html::label('Lista', 'usuarios') ?>
                                </div>
                                <div class="col-md-9 col-xs-12">
                                    <?php
                                        echo Select2::widget([
                                            'id' => 'usuarios',
                                            'name' => 'usuarios',
                                            'data' => $array_usuarios,
                                            'options' => [
                                                'multiple' => false, 
                                                'placeholder' => 'Seleccione ...',
                                                'class' => 'form-control requerido'
                                            ],
                                            'pluginOptions' => [
                                                'allowClear' => true
                                            ],
                                        ]);
                                    ?>
                                </div>
                                <div class="col-md-2 col-xs-12">
                                    <?= Html::Button('Agregar', ['id' => 'Agregar', 'name' => 'Agregar', 'class' => 'btn btn-primary']) ?>
                                </div>

                                <div class="col-md-12"><hr></div>
                                <div class="col-md-12 col-xs-12">
                                    <table id="lista_usuarios" name="lista_usuarios" class="table table-bordered table-condensed table-striped table-hover">
                                      <thead>
                                        <tr>
                                          <th style="width: 95%" scope="col"><label>usuario</label></th>
                                          <th style="width: 5%" scope="col" class="text-center"></th>
                                        </tr>
                                      </thead>
                                      <tbody>

                                      </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12"><hr></div>
                        <div class="form-group col-md-12 text-right">
                            <?= Html::submitButton('Guardar', ['id' => 'guardar',  'class' => 'btn btn-primary']) ?>
                        </div>
                    <?php ActiveForm::end(); ?>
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
        'size'=>'modal-xs',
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
?>
<script type="text/javascript">
    var id_select;
    var title_msj  = 'CREACIÓN - EDICIÓN PERFIL';
    var data_arbol = [];
    var respuesta = '<?=isset($_GET['msg'])?$_GET['msg']:null?>';
    $(function() {

        // Despues de restaurar el estado se desmarcan todos los nodos. Despues de guardar o recargar la pagina.
        $('#arbol').on('state_ready.jstree', function (e, data) {
            $('#arbol').jstree("deselect_all");
        });

        if(respuesta){
            var data = [];

            if(respuesta == 1){
                data['success'] = 1;
                data['msg'] = '<label>perfil editado y asignado correctamente</label>';
                lanzaRespuesta(title_msj, data);
            }

            if(respuesta == 2){
                data['success'] = 1;
                data['msg'] = '<label>perfil creado y asignado correctamente</label>';
                lanzaRespuesta(title_msj, data);
            }

            if(respuesta == -1){
                data['success'] = 0;
                data['msg'] = '<label>no se pudo realizar la operación deseada</label>';
                lanzaRespuesta(title_msj, data);
            }
        }

        // Recargar formulario cuando se descargar modal con respuesta del edicion o creación
        $('#myModal').on('hide.bs.modal', function () { 
            if(respuesta){
                $('#arbol').jstree("deselect_all");
                var link = window.location.href.split('&msg');
                window.location.href = link[0];
            }
        });  

        $('[data-toggle="popover"]').popover();

        $('#perfil-nombre')
            .editableSelect()
            .on('select.editable-select', function (e, li) {
                consultarperfil(li);
                id_select = li
        });

        $('#Agregar').click(function (e) {
            var data = [];
            if(!$('#usuarios').val()){
                data['msg'] = '<label>Elija el usuario que desea agregar</label>';
                lanzaRespuesta('<label>agregar usuario</label>', data);
                return false;
            }
            agregarUsuario();
        });

        $('#perfil-nombre').keydown(function () {
            $('#perfil-codigo').val('');
            $('#perfil-activate').val('').trigger('change');
            $('#arbol').jstree("deselect_all");
            id_select = null;
        });

        // Listar opciones del arbol menu que estan seleccionados
        var Lista;
        $('#arbol').on('changed.jstree', function (e, data) {
            Lista = data.selected;
        });

        //Si es edicion se recorre los campos para disparar las validaciones del modelo 
        if('<?=$model->codigo?>'){
            $(window).load(function() {
                $(".panel-body input, select").each(function() {
                    if(!$(this).attr('data-datepicker-source') && $(this).attr('type') == 'text'){//alert($(this).attr('id'))
                        $(this).select();$(this).blur();$(this).focus();
                    }
                });
                $(window).scrollTop(0);
            });
        }

        //Recorre campos buscando validaciones modelo
        $("#guardar").hover(function() {
            $(".panel-body input, select").each(function() {
                $("#"+this.id).select();
                $("#"+this.id).blur();
            });
            $(this).focus();
        });

        $('#guardar').on('click', function (event) {
            var $btn = $(this).button('loading');
            $('#loading').removeClass('hide');
            var data = [];

            //validar que se haya diligenciado todos los datos obligatorios segun el modelo
            var datos_completos = 'S';
            $(".panel-body input, select").each(function() {
                if($(this).attr('aria-required') == 'true' && !$(this).val()){
                    datos_completos = 'N';
                    $(this).select();$(this).focus();$(this).blur();
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>Falta campos por llenar que son obligatorios</label>';          
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }

            //validar que se no haya errores en datos digitados segun modelo
            var datos_completos = 'S';
            $(".help-block").each(function() {
                if($(this).html()){
                    datos_completos = 'N';
                }
            });
            if(datos_completos == 'N'){
                data['success'] = 0;
                data['msg'] = '<label>La información digitada es incorrecta</label>';
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }


            if(!Lista || Lista == ''){
                data['success'] = 0;
                data['msg'] = '<label>Se debe elegir por lo menos una opción de menú y permiso</label>'; 
                event.preventDefault();
                $btn.button('reset');
                $('#loading').addClass('hide');
                lanzaRespuesta(title_msj, data);return false;
            }
            array_accesos = [];
            $.each(Lista, function( index, value ) {
                if(value.search("P-") >=0){
                    array_accesos[array_accesos.length] = value;
                }
            });
            $('#campo_lista_menu').val(array_accesos);


            var var_lista_usuarios = '';
            $("#lista_usuarios tbody td").each(function(e){console.log(this.id)
                $('#campo_lista_usuarios').val($('#campo_lista_usuarios').val()+this.id+'||');
            });


            // Si se elegio un opcion de la lista
            if(!id_select){
                $.ajax({
                    url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Frevisarperfilesexistentes'?>',
                    type: 'post',
                    async: false, 
                    dataType: "json",
                    data: {'identificacion': $("#perfil-codigo").val(), 'edicion': '<?=$model->id_perfil?>'},
                    success: function (resp) {
                        if(resp == 1){
                            $('#loading').addClass('hide');
                            data['success'] = 0;
                            data['msg'] = '<label>El perfil con ese código que desea crear ya existe</label>';
                            lanzaRespuesta(title_msj, data);
                            event.preventDefault();
                        }
                    }
                });
            }
            $btn.button('reset');
        });
    });

    function agregarUsuario(){
        var data = [];
        //validar que usuario no exista
        $("table#lista_usuarios tbody tr").each(function (index) {
            if($('#usuarios').val() == this.id){
                data['msg'] = '<label>Usuario elegido ya fue agregado</label>';
            }
        });

        if(data['msg']){
            lanzaRespuesta('<label>agregar usuario</label>', data);
            return false;
        }

        identificador = $('#usuarios').val();
        var fila = '<tr id = "'+(identificador)+'"><td id ="'+(identificador)+'">'+$('#usuarios option:selected').text()+'</td>';
        fila+= '<th name="acciones" class="text-center"><span id = "'+(identificador)+'" class="glyphicon glyphicon-remove text-primary" aria-hidden="true" onclick="quitar_usuario(this.id)"></span></th></tr>';

        $('#lista_usuarios tbody').append(fila); 
        $('#usuarios').val('').trigger('change');
    }

    function quitar_usuario(id_fila){
        id_borrar = id_fila;
        lanzaConfirmacion('<label>asignación usuarios perfil</label>','<label>Realmente desea quitar esta usuario</label>', 'eliminar('+id_fila+')');
    }

    function eliminar(id_borrar){
        $("#lista_usuarios tbody #"+id_borrar).remove();
        $('#myModal').modal('hide');
    }

    function consultarperfil(obj){
        $('#loading').removeClass('hide');
        $('#arbol').jstree("deselect_all");
        var data = [];
        // Consulta accesos a permisos del perfil
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Fconsultarperfil'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id':obj.val()},
            success: function (resp) {
                $('#loading').addClass('hide');
                if(resp['success'] == 1){
                    $('#perfil-codigo').val(resp['msg']);
                    $('#perfil-activate').val(resp['activate']).trigger('change');

                    // Marcar las opciones asignadas al menú
                    $.each(resp['array_accesos'], function( index, value ) {
                        $('#arbol').jstree(true).select_node(value);
                    });

                }else{
                    data['success'] = 0;
                    data['msg'] = '<label>'+resp['msg']+'</label>'; 
                    lanzaRespuesta(title_msj, data);return false;
                }
            }
        });

        // Usuarios asignados al perfil
        $.ajax({
            url: '<?php echo Yii::$app->request->baseUrl.'/index.php?r=parametros%2Fconsultarusuariosperfil'?>',
            type: 'post',
            async: false, 
            dataType: "json",
            data: {'id':obj.val()},
            success: function (resp) {
                $('#loading').addClass('hide');
                $('#lista_usuarios tbody').html('');
                if(resp['success'] == 1){
                    $.each(resp['array_usuarios'], function( index, value ) {
                        var fila = '<tr id = "'+(index)+'"><td id ="'+(index)+'">'+value+'</td>';
                        fila+= '<th name="acciones" class="text-center"><span id = "'+(index)+'" class="glyphicon glyphicon-remove text-primary" aria-hidden="true" onclick="quitar_usuario(this.id)"></span></th></tr>';
                        $('#lista_usuarios tbody').append(fila);
                    });
                }
            }
        });
    }
</script>