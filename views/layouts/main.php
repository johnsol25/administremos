<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\widgets\Alert;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use yii\helpers\Url;
use yii\bootstrap\Modal;
use app\assets\AppAsset;


AppAsset::register($this);

$logo_administremos = \Yii::$app->request->BaseUrl.'/img/application/administremos.png';

if(isset(Yii::$app->user->identity->logo_empresa))
    $logo_sigmansas = \Yii::$app->request->BaseUrl.'/img/imagen_cliente/'.Yii::$app->user->identity->empresa.'/'.Yii::$app->user->identity->logo_empresa;
else
    $logo_sigmansas = \Yii::$app->request->BaseUrl.'/img/application/sigmansas.png';
// echo "<pre>";print_r(Yii::$app->user->identity->logo_empresa);die;
// $logo_sigmansas = \Yii::$app->request->BaseUrl.'/img/'.Yii::$app->user->identity->logo_empresa;

$color_texto_encabezado = '';$fondo = '';$style = '';$background_color_nav = '';$border_encabezado = '';$background_footer = '';$color_fondo_logo = '';$color_texto_pie_pagina = '';
if(isset(Yii::$app->user->identity->empresa) && isset(Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa])){
    $fondo = Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['fondo'];
    $style = 'style="background-color: '.$fondo.'"';
    $background_color_nav = 'background-color: '.Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['fondo_cabecera'].'';
    $border_encabezado = Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['border_encabezado'];
    $background_footer = 'style="background-color: '.Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['pie_pagina'].'"';
    $color_texto_encabezado = Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_texto_encabezado'];
    $color_fondo_logo = isset(Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_fondo_logo'])?Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_fondo_logo']:'#FFF';
	$color_texto_pie_pagina = Yii::$app->params['personalizacion_cliente'][Yii::$app->user->identity->id_empresa]['color_texto_pie_pagina'];
}
$border_encabezado = empty($border_encabezado)?$border_encabezado='#FDF101':$border_encabezado;
$color_texto_encabezado = empty($color_texto_encabezado)?$color_texto_encabezado='#FFF':$color_texto_encabezado;
$color_texto_pie_pagina = empty($color_texto_pie_pagina)?$color_texto_pie_pagina='#FFF':$color_texto_pie_pagina;
$color_fondo_logo = empty($color_fondo_logo)?$color_fondo_logo='#FFF':$color_fondo_logo;

// echo "<pre>";print_r(Yii::$app->session);die;


$user_agent = $_SERVER['HTTP_USER_AGENT'];

function getBrowser($user_agent){
    if(strpos($user_agent, 'MSIE') !== FALSE)
       return $navegador = 'Internet explorer';
     elseif(strpos($user_agent, 'Edge') !== FALSE) //Microsoft Edge
       return $navegador = 'Microsoft Edge';
     elseif(strpos($user_agent, 'Trident') !== FALSE) //IE 11
        return $navegador = 'Internet explorer';
     elseif(strpos($user_agent, 'Opera Mini') !== FALSE)
       return $navegador = '';//"Opera Mini";
     elseif(strpos($user_agent, 'Opera') || strpos($user_agent, 'OPR') !== FALSE)
       return $navegador = '';//"Opera";
     elseif(strpos($user_agent, 'Firefox') !== FALSE)
       return $navegador = '';//'Mozilla Firefox';
     elseif(strpos($user_agent, 'Chrome') !== FALSE)
       return $navegador = '';//'Google Chrome';
     elseif(strpos($user_agent, 'Safari') !== FALSE)
       return $navegador = '';//"Safari";
     else
       return $navegador = 'No hemos podido detectar su navegador';
}

$navegador = getBrowser($user_agent);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<link rel="shortcut icon" href="<?php echo Yii::$app->request->baseUrl; ?>/img/application/sigmansas.png" type="image/x-icon" />

<link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>

<script type="text/javascript">
	var conexion_internet = null;
	var titulo_conexion_internet = '<label>CONEXIÓN INTERNET</label>';
    function htmlbodyHeightUpdate(){
        var height3 = $( window ).height()
        var height1 = $('.nav').height()+50
        height2 = $('.main').height()
        if(height2 > height3){
            $('html').height(Math.max(height1,height3,height2)+10);
            $('body').height(Math.max(height1,height3,height2)+10);
        }
        else
        {
            $('html').height(Math.max(height1,height3,height2));
            $('body').height(Math.max(height1,height3,height2));
        }
    }

    $(document).ready(function () {
		$('.text-info').popover();
		$('[data-toggle="tooltip"]').tooltip();
		$('[data-toggle="popover"]').popover();

        htmlbodyHeightUpdate()
        $( window ).resize(function() {
            htmlbodyHeightUpdate()
        });
        $( window ).scroll(function() {
            height2 = $('.main').height()
            htmlbodyHeightUpdate()
        });

        //validar session periodicamente
        if('<?=isset(Yii::$app->user->identity->logo_empresa)?>'){
            setInterval('verificarsesion()',90000);
        }

        //validar session cada vez que gane el foco la ventana
        $(window).focus(function(){
            try {
                if('<?=isset(Yii::$app->user->identity->logo_empresa)?>'){
                    // verificarsesion();
                }
            }
            catch(err) {
                console.log(err);
                location.reload();
            }
			validateOnLine();
        });

       //validar conexion a internet periodicamente
        if('<?=isset(Yii::$app->user->identity->logo_empresa)?>'){
            setInterval('validateOnLine();',1000);
        }
    });

	window.onload=function() {
        $('#loading').addClass('hide');
    }

    function verificarsesion(){
        $.ajax({
            url: 'index.php?r=site%2Fsesion',
            type: 'post',
            // timeout: 4000,
            async: true,
            success: function (response) {
                if(response == 1){
                    data = [];
					data['success'] = 0; 
                    data['msg'] = '<label>Su sesión caducó. Debe volver a iniciar sesión</label>';
                    lanzaRespuesta(titulo = '<label>ACTIVIDAD SESIÓN</label>', data);
                    $('#myModal .modal-footer').html('<button type="button" class="btn btn-default" onclick="login()">Cerrar</button>'); 
                    if(!$('#myModal').is(":visible")){
                        $('#myModal').attr('style', 'z-index: 1000000');
                    }
                }
            }
        });
    }

	function validateOnLine() {
		var data = [];
		if(navigator.onLine) {
			if(conexion_internet == '0'){
				data['success'] = 1; 
				data['msg'] = '<span class="glyphicon glyphicon-signal text-success" style="font-size:5em" aria-hidden="true"></span> <label>Su equipo ya tiene conexión a internet</label>';
				lanzaRespuesta(titulo_conexion_internet, data);
				$('#myModal').modal("show");
				if(!$('#myModal').is(":visible")){
					$('#myModal').attr('style', 'z-index: 1000000');
				}
			}

			conexion_internet = '1';
		} else {
			data['success'] = 0; 
			data['msg'] = '<span class="glyphicon glyphicon-warning-sign text-danger" style="font-size:5em" aria-hidden="true"></span> <label class="text-danger">Su equipo no tiene conexión a internet.</label>';
			data['msg']+= '<br/><label><small><b>por favor revisela para poder continuar</b></small>.</label>';
			lanzaRespuesta(titulo_conexion_internet, data);
			$('#myModal').modal("show");
			if(!$('#myModal').is(":visible")){
				$('#myModal').attr('style', 'z-index: 1000000');
			}

			// $('#myModal').modal({backdrop: 'static', keyboard: false});
			$('#myModal .modal-footer #BtnCerrar').hide();

			conexion_internet = '0';
		}
	}

    function login(){
        window.location.href = 'index.php?r=site%2Flogout';
    }
</script>

<style type="text/css">
    body,html{
        height: 100%;
        background: <?=$fondo?> !important;
    }

    #encabezado{
        border-bottom: 7px solid <?=$border_encabezado?>;
        <?=$background_color_nav?>;
    }

    .titulo_app {
        text-decoration: none !important;
        font-family: myFirstFont !important;
        font-size: 1.3em !important;
        color:#fff;
    }

	.separadorLogos{
		position: fixed;
		background-color: #858789;
		width: 2px;
		height: 80%;
		top: 7px;
		border-radius: 15px !important;
	}

    /* remove outer padding */
    .main .row{
        padding: 0px;
        margin: 0px;
    }

    /*Remove rounded coners*/

    nav.sidebar.navbar {
        border-radius: 0px;
    }

    nav.sidebar, .main{
        -webkit-transition: margin 200ms ease-out;
        -moz-transition: margin 200ms ease-out;
        -o-transition: margin 200ms ease-out;
        transition: margin 200ms ease-out;
    }

    /*nav.navbar-inverse {*/
    #MenuPrincipal.navbar, navbar-inverse, .sidebar{
        background-color: <?=$fondo?> !important; 
        border-color: #080808  !important; 
    }

    /* Add gap to nav and right windows.*/
    .main{
        padding: 10px 10px 0 10px;
    }

	/*lg side display*/
    @media (min-width: 1330px) {
        /*Allow main to be next to Nav*/
        .main{
            width: calc(100% - 200px); /*keeps 100% minus nav size*/
            margin-left: 200px;
        }

        /*Show all nav*/
        nav.sidebar{
            /*margin-left: 0px;*/
            float: left;
        }
        /*Show hidden items on nav*/
        nav.sidebar .forAnimate{
            opacity: 1;
        }

        .position_modulos{
              position: fixed;
        }

        /*        
        .thumbnail{
            width: 70px;
        }*/

		.logoSigman{
			width: 250px;
			max-height: 53px;
			background: <?=$color_fondo_logo?>;
			border-radius: 2px;
			position: relative;
			top: 4px;
			padding: 2px 2px;
		}

		.logoCliente{
			/*width: 150px;*/
			max-height: 53px;
			background: <?=$color_fondo_logo?>;
			border-radius: 2px;
			position: relative;
			top: 4px;
			padding: 2px 2px;
		}

		#MenuPrincipal{
			position: absolute;
			height: auto;top: 72px;
			left: 4px;
			z-index: 1000;
		}

		.btnopciones{
			cursor: pointer;
			position: absolute !important; 
			top: 15px;
			right: 1px;
		}
		
		.btnopciones span{
			background-color: #f5f5f5;
			border: 1px solid #ddd !important;
			padding: 7px 7px !important;
			color: #606060;
			
		}

		.eliminararchivo {
			background-color: #d9534f;
			border-color: #d43f3a;
			padding:4px; 
			position: relative; 
			right: 30px; 
			width: 70px;
			border-radius: 3px;
		}
	}

   /*small/medium side display*/
    @media (min-width: 768px) {
		.logoSigman{
			width: 250px;
			max-height: 53px;
			background: <?=$color_fondo_logo?>;
			border-radius: 2px;
			position: relative;
			top: 4px;
			padding: 2px 2px;
		}

		.logoCliente{
			/*width: 150px;*/
			max-height: 53px;
			background: <?=$color_fondo_logo?>;
			border-radius: 2px;
			position: relative;
			top: 4px;
			padding: 2px 2px;
		}

		#MenuPrincipal{
			position: absolute;
			height: auto;top: 72px;
			left: 4px;
			z-index: 1000;
		}

		.btnopciones{
			cursor: pointer;
			position: absolute !important; 
			top: 15px;
			right: 1px;
		}

		.btnopciones span{
			background-color: #f5f5f5;
			border: 1px solid #ddd !important;
			padding: 7px 7px !important;
			color: #606060;
			
		}

        /*Allow main to be next to Nav*/
        .main{
            position: absolute;
            width: calc(100% - 40px); /*keeps 100% minus nav size*/
            margin-left: 40px;
            float: right;
        }

        /*lets nav bar to be showed on mouseover*/
        nav.sidebar:hover + .main{
            margin-left: 200px;
        }

        /*Center Brand*/
        nav.sidebar.navbar.sidebar>.container .navbar-brand, .navbar>.container-fluid .navbar-brand {
            margin-left: 0px;
        }

        /*Center Brand*/
        nav.sidebar .navbar-brand, nav.sidebar .navbar-header{
            text-align: center;
            width: 100%;
            margin-left: 0px;
        }

        /*Center Icons*/
        nav.sidebar a{
            padding-right: 13px;
        }

        /*adds border top to first nav box */
        nav.sidebar .navbar-nav > li:first-child{
            border-top: 1px #e5e5e5 solid;
        }

        /*adds border to bottom nav boxes*/
        nav.sidebar .navbar-nav > li{
            border-bottom: 1px #e5e5e5 solid;
        }

        /* Colors/style dropdown box*/
        nav.sidebar .navbar-nav .open .dropdown-menu {
            position: static;
            float: none;
            width: auto;
            margin-top: 0;
            background-color: transparent;
            border: 0;
            -webkit-box-shadow: none;
            box-shadow: none;
        }

        /*allows nav box to use 100% width*/
        nav.sidebar .navbar-collapse, nav.sidebar .container-fluid{
            padding: 0 0px 0 0px;
        }

        /*colors dropdown box text */
        .navbar-inverse .navbar-nav .open .dropdown-menu>li>a {
            color: #777;
        }

        /*gives sidebar width/height*/
        nav.sidebar{
            width: 200px;
            height: 100%;
            margin-left: -160px;
            float: left;
            z-index: 8000;
            margin-bottom: 0px;
        }

        /*give sidebar 100% width;*/
        nav.sidebar li {
            width: 100%;
        }

        /* Move nav to full on mouse over*/
        nav.sidebar:hover{
            margin-left: -15px;
        }
        /*for hiden things when navbar hidden*/
        .forAnimate{
            opacity: 0;
        }

		.eliminararchivo {
			background-color: #d9534f;
			border-color: #d43f3a;
			padding:4px; 
			position: relative; 
			right: 30px; 
			width: 70px;
			border-radius: 3px;
		}
    }

	/*small side display*/
	@media (max-width: 767px) {






		.kv-table-float{
			position: static !important
		}





		.logoSigman{
			width: 160px;
			min-height: 40px;
			max-height: 53px;
			background: <?=$color_fondo_logo?>;
			border-radius: 2px;
			position: relative;
			top: 4px;
			padding: 2px 2px;
		}

		#menu-modulos{
			display: inline-grid;
		}

		#menuOpciones1 .thumbnail {
			min-width: 100px !important;
			max-width: 100px !important;
		}

		.logoCliente{
			width: 120px;
			min-height: 40px;
			max-height: 53px;
			background: <?=$color_fondo_logo?>;
			border-radius: 2px;
			position: relative;
			top: 4px;
			padding: 2px 2px;
		}
/*
		#menuOpciones1 .modal-footer .img-fluid {
			width: 35px !important;
		}
*/
		#MenuPrincipal{
			position: absolute;
			height: auto;
			top: 64px;
			left: 1px;
			z-index: 1000;
		}

		.btnopciones{
			cursor: pointer;
			position: absolute !important; 
			top: 27px;
			right: 1px;
			z-index:1;
		}

		.btnopciones span{
			background-color: #f5f5f5;
			border: 1px solid #ddd !important;
			padding: 3px !important;
			color: #606060;
			width: 25px !important;
			height: 25px !important;
		}

		.eliminararchivo {
			background-color: #d9534f;
			border-color: #d43f3a;
			padding:4px; 
			position: relative; 
			right: 0px; 
			width: 70px;
			border-radius: 3px;
		}
	}

	.btnopciones span:hover {
		color: #EACB10;
	}

	nav.sidebar .navbar-nav .open .dropdown-menu>li>a:hover, nav.sidebar .navbar-nav .open .dropdown-menu>li>a:focus {
        color: #CCC;
        background-color: transparent;
    }

    nav:hover .forAnimate{
        opacity: 1;
    }

    section{
        padding-left: 15px;
    }

   #loading{
        background-color: black;
        opacity: 0.5;
        width: 100%;
        height: 100%;
        top: 0px;
        left: 0px;
        position: fixed;
        display: block; 
        z-index: 10000;
    }

    #loading-image {
        position: absolute;
        top: 40%;
        left: 45%
    } 

    #loading h2 {
        position: absolute;
        top: 40%;
        left: 40%
    }

    .nota{
        font-size: 0.8em;
        color: red;
        /*text-decoration: underline;*/
        margin-left: 10px;
    }

    #navegador{
        background: red; 
        color: #fff;
        position: fixed;
        top: 80px;
        right: 0px;
        z-index: 1000;
        padding: 0px 5px;
    }

    label{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        height: auto !important;
    }

    h5 {
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    label.form-control, input, textarea, a.btn, button.btn {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        min-height: 28px;
        height: auto !important;
    }

	.file-input .input-group-btn button span, .file-input .input-group-btn button i,
	.file-input .input-group-btn div span, .file-input .input-group-btn div i
	{
		font-size: 11px !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
	}

	.file-input .input-group-btn button.fileinput-remove-button
	{
		min-width: 100px !important;
	}

    textarea {
       resize: none;
    }

    input[type="text"]:disabled, textarea:disabled, select:disabled, label.form-control {
      background: #eee;
      cursor: not-allowed;
    }

    .select2-results__options, .select2-selection, .select2-selection--single, .panel-title a
    {
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        height: auto !important;
    }

    .select2-selection__arrow{
        font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> - 0.2em) !important;
        max-height: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 22px) !important;
    }

    .select2-selection__clear{
        top: 1px !important;
    }

    .select2-container--krajee, .select2-selection--multiple{
        min-height: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 20px) !important;       
    }

    .select2-selection__choice{
        margin: 3px 0 0 2px !important;
        float: left;
        line-height: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 10px) !important;
        vertical-align: middle;
        text-align: center;
        margin: 0;
    }

    /*Select que tambien es editable*/
    input.es-input, ul.es-list li{
       font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
        height: auto !important;
        min-height: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 20px) !important;   
    }

    table tbody tr table tbody th, table tbody td, table thead a{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
    }

    .nav-tabs a, .popover{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;   
    }

    .glyphicon {
        font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.1em) !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;   
    }

    .file-input{
        font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
        text-transform: <?=Yii::$app->params['tipo_letra']?> !important;   
    }

    .asterisco_oblig{
        position: absolute;
        right: 1px;
        top: 35px;
    }

    .panelesExportacion{
        height: 300px;
        position: relative;
        overflow: auto;
    }

	#btnSalir{
		border:1px solid #bd251c !important;
		background-color:#bd251c; 
		color: #ffffff;
	}

	#btnSalir:hover{
		border:1px solid #bd251c !important;
		background-color:#fff; 
		color: #bd251c;
	}

	#menuOpciones1 .icono_modulo{
		width: 100px;
		border:none;
		font-size: 1.3em !important;
	}

	#menuOpciones1 .label_modulo{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.5em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		color: #337ab7;
		font-style: italic;
	}

	#menuOpciones1 .modal-footer .img-fluid{
		width: 60px;
	}

	#menuOpciones1 .thumbnail{
		border: 1px solid #dfe0e1;	
		min-width: 130px;
		max-width: 130px;
		min-height: 110px;
		max-height: 110px;
		-webkit-border-radius: 15px 15px 15px 1px;
		border-radius: 10px 10px 10px 10px;

		-webkit-box-shadow: 10px 10px 5px 5px #dfe0e1;
		box-shadow: 5px 5px 5px 5px #dfe0e1;
	}

	#menuOpciones1 .thumbnail:hover{
		background: #f5f5f5;
		border: 1px solid #ddd !important;
		color: #606060;
	}

	#menuOpciones1 .card-title{
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> - 0em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		text-align: center;
	}

	#menuOpciones1 .opciones{
		display: -webkit-inline-box;
		border: 1px solid #C6C7C9 !important;
		border-radius: 15px !important;
		padding: 5px 12px 8px 10px !important;
		width: 100% !important;
		background-color: #f5f5f5;
		border: 1px solid #ddd !important;
		padding: 7px 7px !important;
		color: #606060;

		cursor: pointer;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> - 0.15em) !important;
		text-decoration: none;
	}

	#menuOpciones1 .opciones:hover{
		display: -webkit-inline-box;
		/*padding: 5px 12px 8px 10px !important;*/
		border-radius: 15px !important;
		border: 1px solid #FAE12B !important;
		background-color: #EACB10;
		color: #fff !important;
		cursor: pointer;
		text-decoration: none;
	}

	.classFileInput::-webkit-file-upload-button {
		font-size: calc(<?=Yii::$app->params['tamanio_letra_tabla']?> + 0.1em) !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		border: 1px solid #999;
		border-radius: 3px;
		padding: 5px 8px;
		background-color: #428bca;
		border-color: #357ebd;
		color: #ffffff;
		font-weight: 700;
		cursor: pointer;
	}

	.classFileInput::-webkit-file-upload-button:hover {
		background-color: #337ab7;
		border-color: #2e6da4;	
	}

	.classFileInput {
		font-size: <?=Yii::$app->params['tamanio_letra_tabla']?> !important;
		text-transform: <?=Yii::$app->params['tipo_letra']?> !important;
		border: 1px solid #999;
		border-radius: 3px;
		padding: 3px 3px;
		text-shadow: 1px 1px #fff;
		font-weight: 700;
		cursor: pointer;
		margin: 2px 0px;
		width: -webkit-fill-available;
	}
</style>
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<?php
    Modal::begin([
        'header'=>'<h4>NOTAS AYUDA</h4>',
        'footer'=>'',
        'id'=>'ayuda',
        'size'=>'modal-lg',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

    Modal::begin([
        'header'=>'',
        'footer'=>'',
        'id'=>'myModal',
        'size'=>'modal-xs',
        'clientOptions' => ['backdrop' => 'static', 'keyboard' => false],
    ]);
    Modal::end();

    Modal::begin([
        'id' => 'menuOpciones1',
        'header' => '',
        'footer' => '',
        'size'=>'modal-lg',
    ]);
    Modal::end();
?>

<div id="loading" class="">
    <h2>Procesando...</h2>
    <img id="loading-image" src="<?php echo Yii::$app->request->baseUrl; ?>/img/application/ajax-loader.gif" alt="Loading..." />
</div>

<body>
<?php $this->beginBody() ?>
<div class="wrap">
    <nav id="encabezado" class="navbar navbar-inverse navbar-fixed-top" role="navigation">
		<div class="navbar-header col-md-5 col-xs-12">
			<div class = "col-md-5 col-xs-5 text-center">
				<a href="<?= Yii::$app->homeUrl;?>">
					<p id ="logo_cliente" class ="titulo_app" style="color: <?=$color_texto_encabezado?>">
						<img class = "logoCliente" src="<?= $logo_sigmansas;?>" alt="<?= Yii::$app->name;?>">  <!-- <?= Yii::$app->name;?> -->
					</p>
				</a>
			</div>
			<div class = "col-md-1 col-xs-2 text-center"><span class = "separadorLogos" style=""></span></div>
			<div class = "col-md-6 col-xs-5 text-left">
				<a href="<?= Yii::$app->homeUrl;?>">
					<p id ="logo_app" class ="titulo_app" style="color: <?=$color_texto_encabezado?>">
						<img class = "logoSigman" src="<?= $logo_administremos;?>" alt="<?= Yii::$app->name;?>">  <!-- <?= Yii::$app->name;?> -->
					</p>
				</a>
			</div>
        </div>

		<div class="col-md-5 col-xs-12"></div>

		<div class="col-md-2 col-xs-12 text-right btnopciones">
			<h4>
				<?php
				// echo "<pre>user ";print_r(Yii::$app->user->identity);die;
				if(isset(Yii::$app->user->identity)){
					$data_usuario = "
						<div class='text-left' style = 'width: 500px;'>
							<h4><label>Datos usuario</label></h4>
							<div><label>Usuario<br/><em>".Yii::$app->user->identity->id_usuario."</em></label></div>
							<div><label>Nombre<br/><em>".Yii::$app->user->identity->nombre."</em></label></div>
							<div><label>Perfil<br/><em>".Yii::$app->user->identity->perfil."</em></label></div>
							<div><label>Código<br/><em>".Yii::$app->user->identity->codigo."</em></label></div>
							<div><label>Proceso<br/><em>".Yii::$app->user->identity->area."</em></label></div>
							<div><label>Sucursal<br/><em>".Yii::$app->user->identity->sucursal."</em></label></div>
						</div>
					";
				}
				?>
				<?php if(Yii::$app->controller->module->requestedAction->id !== 'menu'){?>
					<span class="glyphicon glyphicon-th-large img-circle b" aria-hidden="true" onclick = "abrirMenuModulos()" title = "<label>Menú módulos</label>" data-placement="bottom" data-toggle="tooltip" data-html="true"></span>
				<?php }?>
				<span class="glyphicon glyphicon-user img-rounded" aria-hidden="true" style="cursor:default" title = "<?=$data_usuario?>" data-placement="bottom" data-toggle="tooltip" data-html="true"></span>
				<?= Html::a('<span id="btnSalir" class="glyphicon glyphicon-log-out img-circle text-danger" aria-hidden="true"></span>', ['/site/logout'], ['title'=>'<label>Cerrar Sesión</label>', 'data-placement'=>"bottom",'data-toggle'=>"tooltip",'data-html'=>"true",'data-method'=>'post']);?>
			</h4>
		</div>
	</nav>
    <hr class="">

    <?php if($navegador){ ?>
        <div id="navegador" class="text-danger text-center"><h5>Para el correcto funcionamiento del sitio se debe usar navegadores como <b>CHROME o FIREFOX</b></h5></div>
    <?php }?>

    <div class="container-fluid" <?=$style?>>
        <div id="content">
            <?= Alert::widget() ?>
            <?= $content ?> 
        </div>
    </div>
</div>
<footer class="footer text-link" <?=$background_footer?>>
    <div class="container">
        <a href="http://sigmansas.co/" target="_blank" style="color: <?=$color_texto_pie_pagina?>"><p class="pull-left">ADMINISTREMOS - Sistema Integrado de Gestión de Mantenimiento - SIGMAN SAS - Todos los derechos reservados 2017 - <?= date('Y')?></p></a>
    </div>
</footer>
<?php $this->endBody() ?>
</body>
</html>
<script>
	var array_menu = <?php echo json_encode(Yii::$app->user->identity->menu, JSON_FORCE_OBJECT)?>;
	function abrirMenuModulos(){
		// $('#menuModulos').modal('show');

		body = menuN1(array_menu, '<?=Yii::$app->params['modulo_seleccionado'];?>', '<?=Yii::$app->params['menu_seleccionado']?>','<?=Yii::$app->params['ImagenError']?>', '<?=Yii::$app->request->BaseUrl?>', '');
		$('#menuOpciones1 .modal-header').hide();
		$('#menuOpciones1 .modal-body').hide();
		$('#menuOpciones1 .modal-footer').html('');
		$("#menuOpciones1 .modal-footer").append('<div class="col-md-12 col-xs-12 text-center">'+body+'</div>');
		$('#menuOpciones1').modal('show');
	}
</script>
<?php $this->endPage() ?>