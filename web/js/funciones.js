function f(key){
	if($("#formato div#updateModalContent").length == 0){
		$('#formato > div > div').append("<div class='modal-body'><div id='updateModalContent'></div></div>");
	}

    $('#updateModalContent').html('<center><img id="loading_ot" src="img/application/cargando-xs.gif" alt="Loading..." /></center>');
    $('#formato')
        .modal('show')
        .find('#updateModalContent')
        .load($("#"+key).attr('value'));

	$('#formato .modal-header').remove('');
	$('#formato .modal-footer').remove('');        
}

function lanzaRespuesta(titulo = null, resp, reload = true){
	if(!titulo)
		titulo  = 'Registro de información';

    $onclick = '';
	if(resp.success == 1){
		$style = 'background-color: #5cb85c;color:#fff';
        if(reload)
            $onclick = 'onclick="location.reload()"';
    }
	else{
		if(resp.success == 2)
			$style = 'background-color: #f0ad4e;color:#fff';
		else
			$style = 'background-color: #d9534f;color:#fff';
    }

	// if(!resp.success && resp.success != 0){
		// titulo  = '<label>ERROR EN LANZAR RESPUESTA</label>';
		// resp.msg = '<label>Error en La información enviada al modal lanzar respuesta</label>';
		// $style = 'background-color: #000000;color:#fff';
	// }

	$('#myModal .modal-header').attr('style', $style);
    $('#myModal .modal-header').html('<h3 class = "modal-title"><em>'+titulo+'<em></h3>');
    $('#myModal .modal-body').html('<h4>'+resp.msg+'</h4>');
    $('#myModal .modal-footer').html('<button id="BtnCerrar" type="button" class="btn btn-default" data-dismiss="modal" '+$onclick+'>Cerrar</button>');
    // $('#myModal').attr('style', 'z-index: 10000');
    $('#myModal').modal('show');
}

function lanzaConfirmacion(titulo = null, body, funcionLlamada){
	if(!titulo)
		titulo  = 'Confirmacion Evento';
	$('#myModal .modal-header').attr('style', 'background-color: #f0ad4e;color:#fff');
	$('#myModal .modal-header').html('<h3 class = "modal-title"><em>'+titulo+'<em></h3>');
	$('#myModal .modal-body').html('<h4>'+body+'</h4>');
	$('#myModal .modal-footer').html('<button id="BtnCerrar" type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button><button type="button" onclick = "'+funcionLlamada+'" class="okay-button btn btn-primary">Aceptar</button>');
    // $('#myModal').attr('style', 'z-index: 10000');
    $('#myModal').modal('show');
}

/**
* Se crea menú en el primer nivel.
**/
function menuN1(array_menu, id_modulo, id_elemento, ImagenError, BaseUrl, localizacion){
	// console.log('id_modulo ',id_modulo);
	// console.log('id_elemento ',id_elemento);
	// console.log('array_menu ', array_menu);
	// console.log('BaseUrl ', BaseUrl);
	// console.log('localizacion ', localizacion);

	array_menu_modulos = {};
	$.each(array_menu, function(key, value) {
		array_menu_modulos[value.orden] = value;
		array_menu_modulos[value.orden]['key'] = key;
	});

	var nombre_modulo = array_menu[id_modulo].nombre;
	var imagen_modulo = array_menu[id_modulo].imagen;
	var url_modulo = array_menu[id_modulo].url;
	var img = '<img class="icono_modulo" src="'+BaseUrl+'/img/application/'+imagen_modulo+'">';

	// console.log('id : ',id_modulo);
	// console.log('nombre : ',nombre_modulo);
	// console.log('imagen : ',imagen_modulo);
	// console.log('url : ',url_modulo);
	// console.log('opciones : ',array_menu[id_modulo].opciones);
	// console.log('array_menu_modulos ',array_menu_modulos)
	// console.log('====================================');

	var body = '';
	if(array_menu[id_modulo].opciones){
		$ele = 1;

		body+= '<div class="text-left">';
		body+= '<label class="label_modulo">Módulo '+nombre_modulo+'</label>';
		body+= '<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>';
		body+= '</div><br/>';

		// Construir menú de módulos
		var modulos = '<div class="row clearfix">&nbsp;</div>';
		$.each(array_menu_modulos, function(key, value) {
			var id = value.key;
			// console.log(id_modulo, ' : ', value.key);
			if(id_modulo !== value.key){
				// console.log('menu : ',key, value);
				var urlmodulos = value.url;
				var imagenmodulos = value.imagen?value.imagen:ImagenError;
// console.log('value.opciones : ',value.opciones);

				var idelementoopciones = '';var urlopciones = '';var primero = 'S';
				if(value.opciones){
					$.each(value.opciones, function(key1, value1) {
						// console.log('opciones : ',value1.url);
						if(value1.opciones){
							var opciones_n2 = {};
							$.each(value1.opciones, function(key2, value2) {
								// console.log('value.opciones menu modulos: ',key2, value2);
								value2['id_elemento'] = key2;
								opciones_n2[String(value2.orden)] = value2;
							});

							$.each(opciones_n2, function(key3, value3) {
								if(primero == 'S'){
									if(value3.opciones){
										// console.log('value3.opciones opciones_n2 modulos: ',key3, value3);
										$.each(value3.opciones, function(key4, value4) {
											// console.log('value4.opciones opciones_n2 modulos: ',key4, value4);
											if(primero == 'S'){
												id = key1;
												idelementoopciones = key4;
												urlopciones = value4.url;
												primero = 'N';
											}
										});	
									}else{
										id = key1;
										idelementoopciones = value3.id_elemento;
										urlopciones = value3.url;
										primero = 'N';
									}
								}
							});
						} else {
							if(primero == 'S'){
								// id = key1;
								idelementoopciones = key1;
								urlopciones = value1.url;
								primero = 'N';
							}
						}
					});
				}else{
					// id = 478;
					// idelementoopciones = 478;
					// urlopciones = value1.url;
				}

				modulos+= '<div class="row">';
				modulos+= '	<a class="opciones text-left" href="'+BaseUrl+'/index.php?r='+urlmodulos+'%2F'+urlopciones+'&id='+id+'&idelemento='+idelementoopciones+'">';
				modulos+= '		<div class="col-md-2 col-xs-1 text-left"><img class="img-fluid" src="'+BaseUrl+'/img/application/'+(imagenmodulos)+'" style="width: 20px !important; size:10px; border:none"></div>';
				modulos+= '		<div class="col-md-10 col-xs-11 text-left">'+value.nombre+'</div>';
				modulos+= '	</a>';
				modulos+= '</div>';
				modulos+= '<div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div><div class="col-md-12 col-xs-12 clearfix"></div>';
			}
		});

		// // Link menú principal
		// modulos+= '<div class="row">';
		// modulos+= '	<a class="opciones text-left" href="'+BaseUrl+'/index.php?r=site%2Fmenu">';
		// modulos+= '		<div class="col-md-2 col-xs-1 text-left"><img class="img-fluid" src="'+BaseUrl+'/img/application/sigmansas.png" style="width: 30px; position: absolute; top: -9px; left: 10px; border:none"></div>';
		// modulos+= '		<div class="col-md-10 col-xs-11 text-left">Menú Principal</div>';
		// modulos+= '	</a>';
		// modulos+= '</div>';

		// if(localizacion == 'menuprincipal'){
			// modulos = '';
		// }

		body+='<div class="col-md-2 col-xs-4"><div class="row text-center"><label><u><em>Menú Módulos</em></u></label></div><br/><div class= "row">'+img+'</div><div class= "row">'+modulos+'</div></div>';
		body+='<div class="panel panel-default col-md-10 col-xs-8"><div class="row text-left"><label>&nbsp;&nbsp;&nbsp;&nbsp;<u><em>Menú Del Módulo</em></u></label></div><div id="menu-modulos" class="panel-body" style = "height:660px !important;">';

		$.each(array_menu[id_modulo].opciones, function(key, value) {
			// // console.log('each opciones : ',key,value);
			// console.log('nombre opciones : ',value.nombre);
			// console.log('imagen opciones : ',value.imagen);
			// console.log('url opciones : ',value.url);
			// console.log('opciones opciones : ',value.opciones);

			var disabled = '';var style_disabled = '';
			// if(id_elemento == key){
				// disabled = "pointer-events: none;";
				// style_disabled ="background:#eeeeee";
			// }

			var opciones_n2 = {};
			if(value.opciones){
				$.each(value.opciones, function(key1, value1) {
					// console.log('value.opciones meno modulo: ',key1, value1.orden);
					value1['id_elemento'] = key1;
					opciones_n2[String(value1.orden)] = value1;
				});
			}
			// console.log('opciones_n2 : ',opciones_n2);

			var idelemento = key;
			var url = value.url;
			var primero = 'S';
			$.each(opciones_n2, function(key1, value1) {
				if(value1.opciones){
					var opciones_n3 = {};
					$.each(value1.opciones, function(key2, value2) {
						// console.log('value.opciones meno modulo: ',key1, value1.orden);
						value2['id_elemento'] = key2;
						opciones_n3[String(value2.orden)] = value2;
					});

					$.each(opciones_n3, function(key3, value3) {
						if(primero == 'S'){
							idelemento = value3.id_elemento;
							url = value3.url;
							primero = 'N';
						}
					});
				} else {
					
					if(primero == 'S'){
						idelemento = value1.id_elemento;
						url = value1.url;
						primero = 'N';
					}
				}
			});
			// console.log('====================================');

			var imagen = value.imagen?value.imagen:imagen_modulo?imagen_modulo:ImagenError;
			if(url){
				body+='<div class="col-md-3 col-xs-6">';
				body+='	<div id="'+key+'" class="thumbnail" style="'+style_disabled+'">';
				body+='		<a href="'+BaseUrl+'/index.php?r='+url_modulo+'%2F'+url+'&id='+key+'&idelemento='+idelemento+'" data-method="post" style="'+disabled+'">';
				body+='			<img class="img-fluid" src="'+BaseUrl+'/img/application/'+imagen+'" alt="'+value.nombre+'">';
				body+='		</a>';
				body+='		<div class="caption card-title">';
				body+='			<label>';
				// body+='			<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>';
				body+='				<a href="'+BaseUrl+'/index.php?r='+url_modulo+'%2F'+url+'&id='+key+'&idelemento='+key+'" data-method="post" style="text-decoration:none !important; '+disabled+'">'+value.nombre+'</a>';
				body+='			</label>';
				body+='		</div>';
				body+='	</div>';
				body+='</div>';

				if($ele == 4){
					body+='<div class="col-md-12 col-xs-12 clearfix"></div>';
					$ele = 0;
				}

				$ele++;
			}
		});

		// if(localizacion !== 'menuprincipal'){
			body+='<div class="col-md-3 col-xs-6">';
			body+='	<div id="menu" class="thumbnail">';
			body+='		<a href="'+BaseUrl+'/index.php?r=site%2Fmenu">';
			body+= '			<img class="img-fluid" src="'+BaseUrl+'/img/application/LogoSimple.png" style="width: 90px; size:10px; border:none">';
			body+='		</a>';
			body+='		<div class="caption card-title">';
			body+='			<label>';
			body+='				<a href="'+BaseUrl+'/index.php?r=site%2Fmenu" style="text-decoration:none !important;">Menú principal</a>';
			body+='			</label>';
			body+='		</div>';
			body+='	</div>';
			body+='</div>';
		// }

		body+= '</div></div>';
		// console.log('body ',body);
		return body;
	}

}


$(function() {
    // alert( "ready!" );
});

$( window).on( "load", function() { //alert( "window load" );
	// $(this).append('<div class="preloader"><p>Cargando</p></div>');
});

// EXPORTAR TABLA A EXCEL
function fnExcelTableDiv(obj, nombre_hoja, nombre_archivo){
    var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }

    var table = obj;
    var name = nombre_hoja;


    if (!table.nodeType) table = document.getElementById(table)

    var contenido = table.innerHTML;
    contenido = contenido.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
    contenido = contenido.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
    contenido = contenido.replace(/<input[^>]*>|<\/input>/gi, ""); // removes input params


    var ctx = { worksheet: name || 'Worksheet', table: contenido }

    var link = document.createElement("a");
    link.download = nombre_archivo+".xls";
    link.href = uri + base64(format(template, ctx));
    link.click();
}

function formato_numero(input){
    var num = input.value.replace(/\,/g,'');
    if(!isNaN(num)){
        num = num.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1,');
        num = num.split('').reverse().join('').replace(/^[\,]/,'');
        input.value = num;
    }else{
        input.value = input.value.replace(/[^\d\.]*/g, '');
    }
}

function formato_cadena_numero(valor){
    var num = valor.toString().replace(/\,/g,'');
    if(!isNaN(num)){
        num = num.toString().split('').reverse().join('').replace(/(?=\d*\.?)(\d{3})/g,'$1,');
        num = num.split('').reverse().join('').replace(/^[\,]/,'');
        return num;
    }else{
        return valor.replace(/[^\d\.]*/g, '');
    }
}

function formato_hora24H(valor){
	var Hora24HrsValida=valor;

	//Expresión Regular Horario 24 hrs.
	var ExpRegHora24Hrs=/^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/;
	if(Hora24HrsValida.match(ExpRegHora24Hrs)==null){
		return '0';
	}
	return '1';
}

function validarNumero(input){
    var num = input.value;
	//validacion para caracteres especiales
    var patronNumero = /^[0-9]+$/;
    if(!patronNumero.test(num)){
		input.value = input.value.replace(/[^\d\.]*/g, '');
    }
}

function validarSinCaracteresEspeciales(valor) {
	var msg = '';
    var patron = /^[A-Za-z0-9_-\s]*$/i;
    if(!patron.test(valor)){
        msg = 'Solo se permite letras y numeros';
    }
	return msg;
}

function validarPlaca(valor){
	var msg = '';
	// var patronPlaca = /^([A-Z]{3}\d{3,4})$/; XXX000
	//validacion para caracteres especiales
    var patronPlaca = /^[0-9a-zA-ZáéíóúàèìòùÀÈÌÒÙÁÉÍÓÚñÑüÜ_\s]+$/;
    if(!patronPlaca.test(valor)){
        msg = 'La placa vehículo tiene caracteres no válidos';
    }

    //validacion para combinacion letras y numeros
    var patronPlaca = /^([a-z]+[0-9]+)|([0-9]+[a-z]+)/i; //VALIDA QUE TENGO COMBINACION DE LETRAS Y NUMEROS
    if(!patronPlaca.test(valor)){
        msg = '<label>La placa vehículo debe tener letras y números</label>';
    }

	//validacion para longitud de cadena
    if(valor.length != 6){
        msg = '<label>La placa vehículo debe tener 6 caracteres</label>';
    }
    return msg;
}

function validarTelefono(valor){
	var msg = '';
	//validacion para caracteres especiales
    var patronTelefono = /^[0-9]+$/;;
    if(!patronTelefono.test(valor)){
        msg = '<label>El teléfono tiene caracteres no válidos</label>';
    }

	//validacion para longitud de cadena
    if(valor.length < 6 || valor.length > 10){
        msg = '<label>El teléfono debe tener 7 a 10 caracteres</label>';
    }
    return msg;
}

// Validar extensiones y tamaño de un archivo cargado 
function validateFile(nombre, extensiones, maxSize) {
console.log('params ',nombre, extensiones, maxSize);
	const fileInput = document.getElementById(nombre);
	const filePath = fileInput.value;
	var tamanoFile = fileInput.files[0].size;

	// Convertir la cadena de extensiones en un array y limpiar los espacios
	let extensionesArray = extensiones.split(',').map(ext => ext.trim());

	// Crear una expresión regular a partir del array de extensiones
	let regexString = extensionesArray.map(ext => '\\' + ext).join('|');
	const allowedExtensions = new RegExp(`(${regexString})$`, 'i');

	if (!allowedExtensions.exec(filePath)) {
		alert('Por favor, sube un archivo con una de las siguientes extensiones: '+extensiones);
		fileInput.value = '';
		return false;
	}else{
		if(maxSize){
			var unidad = 'MB';
			if (maxSize.indexOf(unidad) != -1) {
				var bytes = maxSize.replace(unidad, '');
				var tamanoMax = bytes * 1024 * 1024;

				// console.log('tamanoMax ', tamanoMax);
				// console.log('tamanoFile', tamanoFile)
				// console.log('tamanoFile > tamanoMax', tamanoFile ,'>', tamanoMax)

				if(tamanoFile > tamanoMax){
					alert('Por favor, sube un archivo que no supere el tamaño máximo : '+maxSize);
					return false;
				}
			}else{
				alert('No se envio maxSize');
			}
		}
	}
}

function validarFileInput(){
    var msg = '';

    //Validar que no haya error en los archivos subidos
    if($(".file-error-message").html() != '' || ($(".file-upload-indicator .glyphicon-exclamation-sign").length > 0 && $(".kv-preview-thumb").length > 0)){
    // if($(".file-error-message").html() != '' || $(".glyphicon-exclamation-sign").length > 0){
        msg = '<label>Error en los archivos que desea agregar</label>';
        msg+= ' <span class="glyphicon glyphicon-exclamation-sign text-danger" aria-hidden="true"></span>';
    }else{

        //Contar archivos subidos correctamente
        var subidos = ($("i.glyphicon-move").length/2) + $("i.glyphicon-ok-sign").length;

        //La cantidad de archivos ya existentes + los que se suben actualemente debe ser igual al total de archivos
        if(subidos !=  $(".kv-preview-thumb").length){
            msg = '<label>Se debe subir los archivos agregados, dando click en el icono</label>';
            msg+= ' <span class="glyphicon glyphicon-upload" aria-hidden="false"></span>'; 
			msg+= ' <label>que se encuentra en todos los archivos agregados</label>';
        }

        //validar que se haya subido todos los archivos agregados
        if($(".kv-preview-thumb").length > 0 && $(".file-error-message").html() != ''){
            msg = '<label>Se debe subir los archivos agregados, dando click en el icono</label>';
            msg+= ' <span class="text-danger glyphicon glyphicon-upload" aria-hidden="false"></span>';
			msg+= ' <label>que se encuentra en todos los archivos agregados</label>';
        }
    }

    return msg;
}

function isValidTimeFormat(input) {
	// Expresión regular para validar el formato HH:mm
	const regex = /^(?:[01]\d|2[0-3]):[0-5]\d$/;
	return regex.test(input);
}

// MOSTRARÁ LOS ELEMENTOS DUPLICADOS
function validarDuplicadosArray(array){
	var duplicados = [];
	jQuery.each(array, function(index, value) {
		if (array.indexOf(value, index + 1) > -1 && duplicados.indexOf(value) === -1) {
			duplicados.push(value);
		}
	});

	return duplicados;
}

function remove_accent(str) {
    var map={'À':'A','Á':'A','Â':'A','Ã':'A','Ä':'A','Å':'A','Æ':'AE','Ç':'C','È':'E','É':'E','Ê':'E','Ë':'E','Ì':'I','Í':'I','Î':'I','Ï':'I','Ð':'D','Ñ':'N','Ò':'O','Ó':'O','Ô':'O','Õ':'O','Ö':'O','Ø':'O','Ù':'U','Ú':'U','Û':'U','Ü':'U','Ý':'Y','ß':'s','à':'a','á':'a','â':'a','ã':'a','ä':'a','å':'a','æ':'ae','ç':'c','è':'e','é':'e','ê':'e','ë':'e','ì':'i','í':'i','î':'i','ï':'i','ñ':'n','ò':'o','ó':'o','ô':'o','õ':'o','ö':'o','ø':'o','ù':'u','ú':'u','û':'u','ü':'u','ý':'y','ÿ':'y','Ā':'A','ā':'a','Ă':'A','ă':'a','Ą':'A','ą':'a','Ć':'C','ć':'c','Ĉ':'C','ĉ':'c','Ċ':'C','ċ':'c','Č':'C','č':'c','Ď':'D','ď':'d','Đ':'D','đ':'d','Ē':'E','ē':'e','Ĕ':'E','ĕ':'e','Ė':'E','ė':'e','Ę':'E','ę':'e','Ě':'E','ě':'e','Ĝ':'G','ĝ':'g','Ğ':'G','ğ':'g','Ġ':'G','ġ':'g','Ģ':'G','ģ':'g','Ĥ':'H','ĥ':'h','Ħ':'H','ħ':'h','Ĩ':'I','ĩ':'i','Ī':'I','ī':'i','Ĭ':'I','ĭ':'i','Į':'I','į':'i','İ':'I','ı':'i','Ĳ':'IJ','ĳ':'ij','Ĵ':'J','ĵ':'j','Ķ':'K','ķ':'k','Ĺ':'L','ĺ':'l','Ļ':'L','ļ':'l','Ľ':'L','ľ':'l','Ŀ':'L','ŀ':'l','Ł':'L','ł':'l','Ń':'N','ń':'n','Ņ':'N','ņ':'n','Ň':'N','ň':'n','ŉ':'n','Ō':'O','ō':'o','Ŏ':'O','ŏ':'o','Ő':'O','ő':'o','Œ':'OE','œ':'oe','Ŕ':'R','ŕ':'r','Ŗ':'R','ŗ':'r','Ř':'R','ř':'r','Ś':'S','ś':'s','Ŝ':'S','ŝ':'s','Ş':'S','ş':'s','Š':'S','š':'s','Ţ':'T','ţ':'t','Ť':'T','ť':'t','Ŧ':'T','ŧ':'t','Ũ':'U','ũ':'u','Ū':'U','ū':'u','Ŭ':'U','ŭ':'u','Ů':'U','ů':'u','Ű':'U','ű':'u','Ų':'U','ų':'u','Ŵ':'W','ŵ':'w','Ŷ':'Y','ŷ':'y','Ÿ':'Y','Ź':'Z','ź':'z','Ż':'Z','ż':'z','Ž':'Z','ž':'z','ſ':'s','ƒ':'f','Ơ':'O','ơ':'o','Ư':'U','ư':'u','Ǎ':'A','ǎ':'a','Ǐ':'I','ǐ':'i','Ǒ':'O','ǒ':'o','Ǔ':'U','ǔ':'u','Ǖ':'U','ǖ':'u','Ǘ':'U','ǘ':'u','Ǚ':'U','ǚ':'u','Ǜ':'U','ǜ':'u','Ǻ':'A','ǻ':'a','Ǽ':'AE','ǽ':'ae','Ǿ':'O','ǿ':'o'
    };
    var res='';
    for (var i=0;i<str.length;i++){c=str.charAt(i);res+=map[c]||c;}return res;
} 

function _x(STR_XPATH) {
    var xresult = document.evaluate(STR_XPATH, document, null, XPathResult.ANY_TYPE, null);
    var xnodes = [];
    var xres;
    while (xres = xresult.iterateNext()) {
        xnodes.push(xres);
    }
    return xnodes;
}

function clonarSelectGroupOption(id, $array, $placeholder){
    $(id).select2({
        'placeholder': $placeholder,
        'allowClear': true,
        'theme': "krajee",
    }).on("select2:select", function(e) {

    }).on("select2:unselect", function(e) {

    }); 

    $(id).append('<option value="">'+$placeholder+'</option>');

    $.each($array, function( index, value ) {
        opciones = '';
        $.each(value, function( id, opcion ){
            opciones+= '<option value='+id+'>'+opcion+'</option>';
        });
        $(id).append('<optgroup label="'+index+'">'+opciones+'</optgroup>');
    });
}

function crearCampo(tabId, index, campo, contenedor){
    // console.log(tabId, index, campo);
    var cadena = '<div class="col-md-'+campo.cell+'">';
	var requerido = '';
    if(campo.requerido == '1')
        requerido = '<span class="glyphicon glyphicon-asterisk asterisco_oblig text-danger"></span>';

    if(campo.texto_ayuda){
        cadena+= '<span class="glyphicon glyphicon-question-sign text-info" data-container="body" data-toggle="popover" data-placement="top" data-trigger="hover" data-content="'+campo.texto_ayuda+'" style="float: right;"></span>';
    }

    switch(campo.tipo) {
      case 'div':
        cadena+= '<div id="'+(tabId+'_'+campo.nombre)+'" name="'+(tabId+'_'+campo.nombre)+'"></div>';
        break;
      case 'field':
        cadena+= '<label for="'+(tabId+'_'+campo.nombre)+'">'+index+'</label><br>';
		cadena+=requerido;
        cadena+= '<input type="text" id="'+(tabId+'_'+campo.nombre)+'" name="'+(tabId+'_'+campo.nombre)+'" class="form-control '+campo.class+'" placeholder="Digite ..." value ='+campo.dato+'>';
        break;
      case 'select':
        if(campo.multiple){
            name = (tabId+'_'+campo.nombre)+'[]';
        }
        else{
            name = (tabId+'_'+campo.nombre);
        }

        cadena+= '<label for="'+(tabId+'_'+campo.nombre)+'">'+index+'</label><br>';
		cadena+=requerido;
        cadena+='<select id="'+(tabId+'_'+campo.nombre)+'" name="'+name+'" class="form-control '+campo.class+'" style="width:100% !important" '+campo.multiple+'>';
        $.each(campo.valores, function( index, value ) {
            if(value.length !=  undefined)
                cadena+='<option value='+index+'>'+value+'</option>';
            else{            
                opciones = '';
                $.each(value, function( id_opcion, nom_opcion ){
                    opciones+= '<option value='+id_opcion+'>'+nom_opcion+'</option>';
                });
                cadena+='<optgroup label="'+index+'">'+opciones+'</optgroup>';
            }
         });
        cadena+='</select>';
        var id_select = tabId+'_'+campo.nombre;
        break;
      case 'radio':
        cadena+= '<label for="'+(tabId+'_'+campo.nombre)+'">'+index+'</label><br>';
		cadena+=requerido;
        cadena+= '<div class="col-md-12 btn-group btn-group-toggle" data-toggle="buttons">';
            $.each(campo.valores, function( index_radio, value_radio ) {
                cadena+='<label class="text-justify col-md-6 btn btn-default">';
                cadena+='<input type="radio" value="'+index_radio+'">'+value_radio;
                cadena+='</label>';
             });
        cadena+= '</div>';
        break;
      case 'br':
        cadena+='<div class="col-md-12 clearfix"><br/></div>';
        break;
      case 'hr':
        cadena+='<div class="col-md-12 clearfix"><hr></div>';
        break;
      case 'label':
        cadena+= '<label for="'+(tabId+'_'+campo.nombre)+'">'+index+'</label><br>';
        cadena+= '<label id="'+(tabId+'_'+campo.nombre)+'" name="'+(tabId+'_'+campo.nombre)+'" class="form-control '+campo.class+'">'+campo.dato+'</label>';
        cadena+= '<div id="nota_'+(tabId+'_'+campo.nombre)+'"></div>';
	   break;
      case 'span':
        cadena+= '<label for="'+(tabId+'_'+campo.nombre)+'">'+index+'</label><br>';
        cadena+= '<span id="'+(tabId+'_'+campo.nombre)+'" name="'+(tabId+'_'+campo.nombre)+'" class="'+campo.class+'">'+campo.dato+'</span>';
        break;		
      case 'mask':
        cadena+= '<label for="'+(tabId+'_'+campo.nombre)+'">'+index+'</label><br>';
		cadena+=requerido;
        cadena+= '<input type="text" id="'+(tabId+'_'+campo.nombre)+'" name="'+(tabId+'_'+campo.nombre)+'" class="form-control '+campo.class+'" maxlength="6">';
        var id_mask= tabId+'_'+campo.nombre;
        break;
      case 'FileInput': // http://plugins.krajee.com/file-input
        var nombre = campo.nombre.replace('file', 'archivo');
		// alert(nombre);alert(tabId);alert(campo.id_capa);alert('campo.valores.nombre: '+campo.valores.nombre) 
        if( campo.valores.nombre == undefined)
            cadena+= '<input type="hidden" id="'+(nombre+'_'+campo.id_capa)+'" name="'+(nombre+'_'+campo.id_capa)+'" value = "">';
        else
            cadena+= '<input type="hidden" id="'+(nombre+'_'+campo.id_capa)+'" name="'+(nombre+'_'+campo.id_capa)+'" value = "1">';

        cadena+= '<label for="'+(tabId+'_'+campo.nombre)+'">'+index+'</label><br>';
		cadena+=requerido;
        cadena+= '<input type="file" id="'+(tabId+'_'+campo.nombre)+'" name="'+(tabId+'_'+campo.nombre)+'" class="file" data-preview-file-type="text '+campo.class+'" '+campo.multiple+'>';
		
		var id_fileinput = tabId+'_'+campo.nombre;
        break;
      case 'textarea':
      // console.log('campo', campo.valores);
        cadena+= '<label for="'+(tabId+'_'+campo.nombre)+'">'+index+'</label><br>';
		cadena+=requerido;
        cadena+= '<textarea id="'+(tabId+'_'+campo.nombre)+'" name="'+(tabId+'_'+campo.nombre)+'" class="form-control '+campo.class+'" rows="'+campo.rows+'" placeholder="Digite ...">'+campo.dato+'</textarea>';
        var id_fileinput = tabId+'_'+campo.nombre;
        break;
      case 'hidden':
        cadena+= '<input type="text" id="'+(tabId+'_'+campo.nombre)+'" name="'+(tabId+'_'+campo.nombre)+'" class="hide '+campo.class+'" value ='+campo.dato+'>';
        break;
      default:
        cadena+='Error al crear campo';
        break;
    }
    cadena+= '</div>';

    $('#'+contenedor).append(cadena);
    if(campo.tipo == 'select'){
        $("#"+id_select).select2({
            placeholder: "Seleccione ...",
            allowClear: true,
            theme: "krajee",
        }).on("select2:select", function(e) {
            if(campo.nombre == 'mate_fabr'){
                cantidadesmaterial('agrega', e, tabId+'_'+campo.nombre+'_valor', tabId);
            }
        }).on("select2:unselect", function(e) {
            if(campo.nombre == 'mate_fabr'){
                cantidadesmaterial('quita', e, tabId+'_'+campo.nombre+'_valor', tabId);   
            }
        });
		$("#"+id_select).val('').trigger('change');
    }
    if(campo.tipo == 'mask'){
        $('#'+id_mask).inputmask('999');
    }
    if(campo.tipo == 'FileInput'){
        $array_archivos = [];$array_imagenes=[];$descripcion = '';
        if(campo.valores.nombre != undefined){
            var ext = campo.valores.nombre.split('.').pop();
            if(campo.valores.nombre.split('.').pop() == 'pdf')
                type = 'pdf';
            else
                type = 'image';

            $array_imagenes[0] = campo.baseUrl+'/uploads/partes/'+campo.valores.nombre;
            $array_archivos[0] = {
                caption: campo.valores.nombre,
                type: type,
            }
        }

        $("#"+id_fileinput).fileinput({
            maxFileCount: 1,
            initialPreviewAsData: true, // identify if you are sending preview data only and not the raw markup
            // initialPreviewFileType: ['image'], // image is the default and can be overridden in config below
            initialPreview: $array_imagenes,
            initialPreviewConfig: $array_archivos,
            overwriteInitial: true,
            showCaption: false,
            showUpload: false,
            showRemove: false,
            showDelete: false,
            allowedFileExtensions: ["jpg" ,"jpeg", "png", "tiff", "pdf"],
            maxFileSize: 3000,
            previewClass: "bg-warning",
            browseClass: 'btn btn-primary btn-block',
            browseIcon: '<i class="glyphicon glyphicon-folder-open"></i> ',
            browseLabel:  ' Seleccione archivo',
            language: 'es',
        });

        $("#"+id_fileinput).on('fileloaded', function(event) {
            $('#'+nombre+'_'+campo.id_capa).val('1');
        });

        $("#"+id_fileinput).on('fileclear', function(event) {
            $('#'+nombre+'_'+campo.id_capa).val('0');
        });
    }

    $('[data-toggle="popover"]').popover({});
}

function formatoDecimalaTiempo(dato){
	var decimalTimeString = dato;
	var n = new Date(0,0);
	n.setSeconds(+decimalTimeString * 60 * 60);
	return n.toTimeString().slice(0, 8);
}

function sleep(milliseconds) {
    let timeStart = new Date().getTime(); 
    while (true) { 
        let elapsedTime = new Date().getTime() - timeStart; 
        if (elapsedTime > milliseconds) { 
            break; 
        } 
    } 
} 

function diasEntreFechas(fechaInicio, fechaFin){
    var fechaInicio = new Date(fechaInicio).getTime();
    var fechaFin    = new Date(fechaFin).getTime();
    var diff = fechaFin - fechaInicio;

	if(diff < 0){
		return -1;
	}

    return Math.round(diff/(1000*60*60*24));
}

function hoy(){
	var d = new Date();
	var month = (d.getMonth() + 1).toString();
	var day = d.getDate().toString();
	var year = d.getFullYear().toString();
	var today = year+ '-' +(month<10?'0':'')+ month + '-' +(day<10?'0':'')+ day;
	return today;
}

function ahora(){
	var d = new Date();
	var month = (d.getMonth() + 1).toString();
	var day = d.getDate().toString();
	var year = d.getFullYear().toString();
	
    var h = d.getHours();
    var m = d.getMinutes();
    var s = d.getSeconds();

	var today = year+ '-' +(month<10?'0':'')+ month + '-' +(day<10?'0':'')+ day + " " + (h<10?'0':'')+ h  + ":" + (m<10?'0':'')+ m;
	return today;
}

/* Función que suma o resta días a una fecha, si el parámetro
   días es negativo restará los días*/
function sumarDias(fecha, dias){
	fecha = fecha.replace(/-/g, '/');
	//la fecha
	var TuFecha = new Date(fecha);

	//dias a sumar
	var dias = parseInt(dias);

	//nueva fecha sumada
	TuFecha.setDate(TuFecha.getDate() + dias);
	
	var mes = (TuFecha.getMonth() + 1) < 10 ? ('0'+(TuFecha.getMonth() + 1)) : (TuFecha.getMonth() + 1);
	var dia = TuFecha.getDate() < 10 ? ('0'+ TuFecha.getDate()) : TuFecha.getDate();
	
	//formato de salida para la fecha
	return resultado = TuFecha.getFullYear() + '-' + mes + '-' + dia;
}

/* Función que suma tiempo a una fecha, si el parámetro*/
function sumarTiempo(fecha, tiempo){
	var fecha = new Date(fecha);
	var tiempo = tiempo.split(':');
	fecha.setHours(fecha.getHours()+parseInt(tiempo[0]));
	fecha.setMinutes(fecha.getMinutes()+parseInt(tiempo[1]));

	var anio = fecha.getFullYear();
	var mes = (fecha.getMonth() + 1) < 10 ? ('0'+(fecha.getMonth() + 1)) : (fecha.getMonth() + 1);
	var dia = fecha.getDate() < 10 ? ('0'+ fecha.getDate()) : fecha.getDate();

	var horas = fecha.getHours() < 10 ? ('0'+ fecha.getHours()) : fecha.getHours();
	var minutos = fecha.getMinutes() < 10 ? ('0'+ fecha.getMinutes()) : fecha.getMinutes();
	var segundos = fecha.getSeconds() < 10 ? ('0'+ fecha.getSeconds()) : fecha.getSeconds();
	return fecha_fin = anio+'-'+mes+'-'+dia+' '+horas+':'+minutos+':'+segundos;
}

/* Funcion diferencia entre dos tiempos*/
function diasEntreTiempos(h1, h2){
	var hora1 = (h1).split(":"),
	hora2 = (h2).split(":"),
	
	t1 = new Date(),
	t2 = new Date();

	t1.setHours(hora1[0], hora1[1], hora1[2]);
	t2.setHours(hora2[0], hora2[1], hora2[2]);

	//Aquí hago la resta
	t1.setHours(t1.getHours() - t2.getHours(), t1.getMinutes() - t2.getMinutes(), t1.getSeconds() - t2.getSeconds());

	// console.log('resultado ', (t1.getHours() ? t1.getHours() + (t1.getHours() > 1 ? " horas" : " hora") : "") + (t1.getMinutes() ? ", " + t1.getMinutes() + (t1.getMinutes() > 1 ? " minutos" : " minuto") : "") + (t1.getSeconds() ? (t1.getHours() || t1.getMinutes() ? " y " : "") + t1.getSeconds() + (t1.getSeconds() > 1 ? " segundos" : " segundo") : ""));

	var minutos = parseFloat(t1.getHours()*60) + parseFloat(t1.getMinutes()) + parseFloat(t1.getSeconds()/60);

	if(hora1[0] < hora2[0]){
		minutos = minutos * -1;
	}
	if(hora1[0] == hora2[0] && hora1[1] < hora2[1]){
		minutos = minutos * -1;
	}

	return minutos;
}

/* Funcion obtener fechas dentro de un rango fechas*/
function fechasEntreRango(fi, ff){
	var array_fechas = [];
	var fechaInicio = new Date(fi);
	var fechaFin    = new Date(ff);
	while(fechaFin.getTime() >= fechaInicio.getTime()){
		fechaInicio.setDate(fechaInicio.getDate() + 1);
		array_fechas[array_fechas.length] = fechaInicio.getFullYear() + '-' + ((fechaInicio.getMonth() + 1)>9?(fechaInicio.getMonth() + 1):'0'+(fechaInicio.getMonth() + 1)) + '-' + (fechaInicio.getDate()>9?fechaInicio.getDate():'0'+fechaInicio.getDate());
	}
	// console.log(array_fechas);
	return array_fechas;
}

/* Funcion obtener nombre del dia de una fechas dada*/
function nombreDiaFecha(fecha, idioma){
	const dias = [
	  'lunes',
	  'martes',
	  'miércoles',
	  'jueves',
	  'viernes',
	  'sábado',
	  'domingo',	  
	];
	const numeroDia = new Date(fecha).getDay();
	const nombreDia = dias[numeroDia];
	return nombreDia;
}

var Base64 = { 
    _keyStr: "ABCDEFGHIJKLMNOPQRSTUVWXYZ"+ 
  "abcdefghijklmnopqrstuvwxyz0123456789+/=", 
    encode: function(e) { 
        var t = ""; 
        var n, r, i, s, o, u, a; 
        var f = 0; 
        e = Base64._utf8_encode(e); 
        while (f < e.length) { 
            n = e.charCodeAt(f++); 
            r = e.charCodeAt(f++); 
            i = e.charCodeAt(f++); 
            s = n >> 2; 
            o = (n & 3) << 4 | r >> 4; 
            u = (r & 15) << 2 | i >> 6; 
            a = i & 63; 
            if (isNaN(r)) { 
                u = a = 64 
            } else if (isNaN(i)) { 
                a = 64 
            } 
            t = t + 
              this._keyStr.charAt(s) + 
              this._keyStr.charAt(o) + 
              this._keyStr.charAt(u) + 
              this._keyStr.charAt(a) 
        } 
        return t 
    }, 
    decode: function(e) { 
        var t = ""; 
        var n, r, i; 
        var s, o, u, a; 
        var f = 0; 
        e = e.replace(/[^A-Za-z0-9\+\/\=]/g, ""); 
        while (f < e.length) { 
            s = this._keyStr.indexOf(e.charAt(f++)); 
            o = this._keyStr.indexOf(e.charAt(f++)); 
            u = this._keyStr.indexOf(e.charAt(f++)); 
            a = this._keyStr.indexOf(e.charAt(f++)); 
            n = s << 2 | o >> 4; 
            r = (o & 15) << 4 | u >> 2; 
            i = (u & 3) << 6 | a; 
            t = t + String.fromCharCode(n); 
            if (u != 64) { 
                t = t + String.fromCharCode(r) 
            } 
            if (a != 64) { 
                t = t + String.fromCharCode(i) 
            } 
        } 
        t = Base64._utf8_decode(t); 
        return t 
    }, 
    _utf8_encode: function(e) { 
        e = e.replace(/\r\n/g, "\n"); 
        var t = ""; 
        for (var n = 0; n < e.length; n++) { 
            var r = e.charCodeAt(n); 
            if (r < 128) { 
                t += String.fromCharCode(r) 
            } else if (r > 127 && r < 2048) { 
                t += 
                  String.fromCharCode(r >> 6 | 192); 
                t += 
                  String.fromCharCode(r & 63 | 128) 
            } else { 
                t += 
                  String.fromCharCode(r >> 12 | 224); 
                t += 
                  String.fromCharCode(r >> 6 & 63 | 128); 
                t += 
                  String.fromCharCode(r & 63 | 128) 
            } 
        } 
        return t 
    }, 
    _utf8_decode: function(e) { 
        var t = ""; 
        var n = 0; 
        var r = c1 = c2 = 0; 
        while (n < e.length) { 
            r = e.charCodeAt(n); 
            if (r < 128) { 
                t += String.fromCharCode(r); 
                n++ 
            } else if (r > 191 && r < 224) { 
                c2 = e.charCodeAt(n + 1); 
                t += String.fromCharCode( 
                  (r & 31) << 6 | c2 & 63); 
                
                n += 2 
            } else { 
                c2 = e.charCodeAt(n + 1); 
                c3 = e.charCodeAt(n + 2); 
                t += String.fromCharCode( 
                  (r & 15) << 12 | (c2 & 63) 
                  << 6 | c3 & 63); 
                n += 3 
            } 
        } 
        return t 
    } 
}