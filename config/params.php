<?php
date_default_timezone_set('America/Bogota');
return [
    'adminEmail' => 'jjsolano@sigmansas.co',
    'ImagenError' => 'no-disponible.png',
    'PrefijoEmpresa' => '',
	'tamanio_letra_tabla' => '0.8em', /*Se debe tomar 0.8 - 0.9 para que no se descuadre el diseño*/
	// 'tipo_letra' => 'Mayuscula', //;['Mayuscula', 'Minuscula'. 'PMayuscula'],
	'tipo_letra' => 'uppercase', //;['uppercase', 'lowercase', 'capitalize', 'none'],
	'errores_sistema' => [
		'formulario_no_encontrado' => 'Section not allowed',	
		'error_seccion' => 'Error creating user form',	
		'permiso_acceso' => 'You do not have permissions for the form',
		'permiso_edicion' => 'You do not have permissions for editing',
	],
	// https://es.stackoverflow.com/questions/4300/expresiones-regulares-para-contrase%C3%B1a-en-base-a-una-politica
	'politica_password' => [
		// 'validacion' => '/^/', // La contraseña no tiene restricciones
		'validacion' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])([A-Za-z\d$@$!%*?&]|[^ ]){8,15}$/',
		'politica' => '<li>Mínimo 8 caracteres.</li><li>Máximo 15 caracteres.</li><li>Al menos una letra mayúscula.</li><li>Al menos una letra minúscula.</li><li>Al menos un dígito.</li><li>No espacios en blanco.</li><li>Al menos 1 caracter especial.</li>'
	],
	'cambiar_sucursal' => ['adminSao6'], // Lista de usuario que pueden cambiar de sucursal la info
	'json_service_firestore' => '/administremosapp-4dd7144cd3f8.json',
	'bucket_firestore' => 'administremosapp.appspot.com',
	'array_tipo_documento' => array('CC','CE','NIT'),
	'maxFileSize' => 3000000,
	'maxFileSizeISO' => 40000000,
	'misionalidad' => [
		'1' => 'm1',
		'2' => 'm2',
	],
	'tamano_organizacion' => [
		'1' => 'GRANDE',	
		'2' => 'MEDIANA',
		'3' => 'MICRO',
		'4' => 'PEQUEÑA',
	],
	'severidad_accinc' => [
		'GRAVISIMA' => 'GRAVISIMA',	
		'GRAVE' => 'GRAVE',	
		'LEVE' => 'LEVE',
	],
	// Estados etapas del sistema(software)
	// aprobacion_recursos => Al insertar un recurso en la etapa (0=no aprobado, 1=aprobado)
	'etapas_sistema' => [
		'solicitud' => [
			'aprobacion_recursos' => 0, // Al insertar un recurso en la etapa (0=no aprobado, 1=aprobado)
		], 
		'planeacion' => [
			'aprobacion_recursos' => 1,
		], 
		'Programacion' => [
			'aprobacion_recursos' => 1,
		], 
		'ejecucion' => [
			'aprobacion_recursos' => 1, // Si tiene el permiso de aprobacion queda aprobado es decir 1
		],
		'cierre' => [
			'aprobacion_recursos' => 1,
		], 
	],
	'id_area_gestion_activos' => 2,	//debe coincidir con la tabla area 
	'id_area_gestion_rrhh' => 3,	//debe coincidir con la tabla area 
	'id_area_gestion_operaciones' => 4,	//debe coincidir con la tabla area	
	'token_power_bi' => '1;~9gyld[#3VJF2!!.&+SRby.-;J67c*st#G', //
	'elemento_padre_indicadores' => 457,
	'creacion_abreviada_empleados' => 0, // 0 = NO, 1= SI
	'creacion_abreviada_activos' => 0, // 0 = NO, 1= SI
	'id_variable_dias_transcurridos' => 14,
	'tematica_desempeno' => [
		[
			'id_tematica_desempeno' => '1',
			'codigo' => 'BONO',
			'nombre' => 'BONO',
		],
		[
			'id_tematica_desempeno' => '2',
			'codigo' => 'MADI',
			'nombre' => 'Manejo disciplinario'
		],
		[
			'id_tematica_desempeno' => '3',
			'codigo' => 'BONMAN',
			'nombre' => 'Bono - Manejo disciplinario'
		],
	],
	'empleadosxtarea' => 3,
	'partesxtarea' => 3,
	'herramientasxtarea' => 3,
	'iva' => 19,
	// parametrizacion atributos
	'tipo_campo_atributo' => [
		'field' => 'Campo',
		'datetime' => 'Fecha - Tiempo',
		'select' => 'Lista',
		'tablabasica' => 'Tabla Básica',
		'tablaempresa' => 'Tabla Empresa',
	],
	// parametrizacion atributos formulario
	'tipo_campo_formulario' => [
		'numeric' => 'Campo número',
		'field' => 'Campo texto',
		'select' => 'Lista atributos',
		'operacion' => 'Campo Formula',
	],
	// Se incluye nombre modelos para tablas básicas
	'idelemento_tablabasica' => [
		31 => 'activo', 
		44 => 'empleado'
	],
	'tipo_agrupador_tareas' => [
		'1' => 'Actividad Estandar',
		'2' => 'Especialidad Técnica',
		'3' => 'Formación',
		'4' => 'Tarea simultanea',
	],
	'multiples_agrupadores_tarea' => 1, // SI = 1 ó NO = 0
	// Cantidad de campos de la tabla que se muestran el campo atributo
	'cantidad_campos_atributo_formulario' => 3,
	//Desarrollo Indicador desempeño
	// Para unidad de medida días
	'id_unidad_medida' => 46,
	'cantidad_dias_mes' => 30,
	// Para unidad de medida porcentaje
	'id_unidad_medida_porcentaje' => 69,
	'nro_seguimientos_cronograma' => 6,
	'uso_tematicas' => [
		'1' => 'Instrumentos de evaluación',
		'2' => 'Factor clasificación RRHH',
	],
	//Desarrollo Pruebas Teóricas - Prácticas
	'array_tabla_calificaciones'=>[
		'DEFICIENTE'=>[
			'0' => '0',
			'1' => '69'
		],
		'ACEPTABLE'=>[
			'0' => '70',
			'1' => '80'
		],
		'BUENO'=>[
			'0' => '81',
			'1' => '90'
		],
		'EXCELENTE'=>[
			'0' => '91',
			'1' => '100'
		],
	],
	'calificacion_limite'=> 81,
	'tipo_instrumento' => [
		'1' => 'BÁSICA',
		'2' => 'GENÉRICA',
		'3' => 'ESPECÍFICA',
	],
	'tipo_cumplimiento' => [
		'1' => 'CONTRACTUAL',
		'2' => 'LEGAL',
	],
	'tipo_campo' => [
		'textarea' => 'Campo de texto',
		'datetime' => 'Fecha - Tiempo',
		'select' =>'Lista de opciones',
		'checkbox' => 'Selección múltiple con más de una opción',
		'radio' => 'Selección múltiple solo una opción',
		'tablabasica' => 'Tabla básica',
	],
	// parametrizacion parte
	'proceso_in_parte' => [
		'1' => 'Creación',
		'2' => 'Caracterización',
		'3' => 'Clasificación / Atributos',
	],
	'proceso_in_empleado' => [
		'3' => 'Clasificación',
	],
	//FUEC
	'clase_empleado_contratante' => [
		'1' => 'RESPONSABLE', 
		'0' => 'NO RESPONSABLE', 
	],
	// Campos requeridos para el FUEC
	'direccion_territorial' => 425, //Cundinamarca
	'id_tarjeta_operacion' => 5, //Atributo empleado
	//Campo en formulario de Factor calificación RRHH
	'categoria_novedad' => [
		'1' => 'Tiempo no laborados',
		'2' => 'Seguridad operacional',
		'3' => 'Operacional',
		'4' => 'SSTA',
		'5' => 'Productividad',
		'6' => 'Cumplimiento de normas',
		'7' => 'Conocimiento en su trabajo',
		'8' => 'Confiabilidad',
	],
	'estados_cronograma_implementacion' => [
		'EN PROCESO DE EJECUCIÓN' => 'En proceso de ejecución', 
		'NO INICIADAS' => 'No iniciadas', 
		'SI (EJECUTADAS)' => 'Si (ejecutadas)'
	],
	'tipo_indicador' => [
		'Actividad' => 'ACTIVIDAD', 
		'Resultado' => 'RESULTADO'
	],
	'signo_indicador' => [
		'>' => '>', 
		'<' => '<',
		'=' => '='
	],
	'uso_restriccion' => [
		'0' => 'CONDUCCIÓN', 
	],
	'uso_estado_control_activos' => [
		'1' => 'PARTE',
		'2' => 'ACTIVO',
	],	
	'uso_clase_documento' => [
		'1' => 'EMPLEADO',
		'2' => 'ACTIVO',
		'3' => 'PROVEEDOR',
		'4' => 'PRUEBAS',
	],
	'pestana_formulario_empleado' => [
		// uso_clase_documento 1=empleado
		'1' => [ 
			'1' => '17-OTROS',
			'2' => '5-DOCUMENTOS_SELECCIÓN',
			'3' => '6-DOCUMENTOS_CONTRATACIÓN',
			'4' => '7-DOCUMENTOS_SST',
			'5' => '8-DOCUMENTOS_SEGURIDAD_SOCIAL',
			'6' => '9-DOCUMENTOS_DOTACIÓN',
			'7' => '10-DOCUMENTOS_PRESTACIONES_SOCIALES',
			'8' => '11-DOCUMENTOS_INCAPACIDADES',
			'9' => '12-DOCUMENTOS_PROCESO_DE_FORMACIÓN',
			'10' => '13-DOCUMENTOS_DESARROLLO_PERSONAL',
			'11' => '14-DOCUMENTOS_COMPARENDOS',
			'12' => '15-DOCUMENTOS_PROCESO_DISCIPLINARIO',
			'13' => '16-DOCUMENTOS_DESVINCULACIÓN',
		]
	],
	'valor_competencia_empleado' => [
		'0' => 'Tan solo se ha seleccionado para hacer esta tarea',
		'1' => 'Realiza con ayuda',
		'2' => 'Realiza solo - autónomo',
		'3' => 'Realiza solo - autónomo - CERTIFICADO',
		'4' => 'Realiza solo, autónomo y multiplica a otros',
	],
	'grupo_sanguineo' => [
		'1' => 'O +',
		'2' => 'O -',
		'3' => 'A +',
		'4' => 'A -',
		'5' => 'B +',
		'6' => 'B -',
		'7' => 'AB +',
		'8' => 'AB -',
	],
	'uso_causa_basica' => [
		'1' => 'NOVEDAD',
		'3' => 'REGISTRO INCIDENTES/ACCIDENTES',
		'4' => 'TAREA',
	],
	'uso_sintoma' => [
		'1' => 'NOVEDAD',
		'2' => 'TAREA',
	],
	'uso_causaparadatarea' => [
		'1' => 'EJECUCIÓN TAREA',
		'2' => 'DESCARTE TAREA',
	],
	'uso_opcion' => [
		'1' => 'REGISTRO INCIDENTES/ACCIDENTES',
		'2' => 'INSPECCIÓN',
		// '3' => 'INSTRUMENTOS EVALUACION',
	],
	'clase_alistamiento' => [
		'INSPECCIÓN PERIODICA' => 'INSPECCIÓN PERIODICA',
		'REVISION PREOPERACIONAL' => 'REVISIÓN PREOPERACIONAL',
		'REVISION RUTAS' => 'REVISIÓN RUTAS',
		'INSPECCION PARA PERSONAL' => 'INSPECCIÓN PARA PERSONAL',
	],
	'codigo_cargos_revision_preoperacional' => ['5042'],	// Si esta en null toma todos los cargos. Si se hace un cambio aca se debe hace en el archivo configuracion del app (conexion_db_sitios_administremos.php)
	'administremos_captura_informacion' => 0, // SI=1, NO=0. Formulario carga información SISI PESV
	'opciones_respuesta_verificacion_pesv' => [
		'CUMPLE' => 'CUMPLE',
		'CUMPLE PARCIALMENTE' => 'CUMPLE PARCIALMENTE',
		'NO CUMPLE' => 'NO CUMPLE',
		'NO APLICA' => 'NO APLICA',
	],
	'estado_registro' => [
		'1' => 'ACTIVO', 
		'0' => 'INACTIVO', 
	],
	'uso_motivotransaccion' => [
		'1' => 'ACTIVO', 
		'0' => 'PARTE', 
	],
	'nivel_cargo_en_proceso' => [
		'1' => 'ESTRATÉGICO', 
		'2' => 'OPERATIVO', 
		'3' => 'TÁCTICO', 
		'4' => 'GESTIÓN', 
	],
	'estado_parte' => [
		'0' => 'INACTIVO',
		'1' => 'ACTIVO',
		'3' => 'OBSOLETA',
		'2' => 'PRUEBA',
	],
	// Reporte novedades
	'estado_novedad' => [
		'Sin gestionar' => 'Sin gestionar', 
		'Gestionadas' => 'Gestionadas', 
		'Solucionadas' => 'Solucionadas', 
		'Descartadas' => 'Descartadas'
	],
    'array_campos_parte' => [
        'ID PARTE ADMINISTREMOS' => ['campo'=>'parte.id_parte AS id_parte'],
        'NOMBRE SEGÚN FABRICANTE' => ['campo'=>'nombre_fabricante'],
		'NOMBRE SEGÚN EMPRESA' => ['campo'=>'parte.nombre AS nombre'],
        'REFERENCIA SEGÚN FABRICANTE(OEM)' => ['campo'=>'referencia_principal'],
        'REFERENCIA INTELIGENTE' => ['campo'=>'referencia_inteligente'],
        'POLITICA MANTENIMIENTO' => ['campo'=>'politica.nombre AS politica_mantenimiento',
        						   'relacion' => 'LEFT JOIN politica ON politica.id_politica = parte.id_politica_mantenimiento'
		],
        'GRUPO INVENTARIO' => ['campo'=>'grupo_inventario.nombre AS grupo_inventario'],
        'UNIDAD DE MEDIDA PARA LA COMPRA' => ['campo'=>'unidad_medida_compra.nombre AS unidad_medida',
        								      'relacion' => 'LEFT JOIN sistema_medida AS unidad_medida_compra ON unidad_medida_compra.id_sistema_medida = parte.unidad_medida_compra_id'
    	],
        'CANTIDAD DE MEDIDA PARA LA COMPRA' => ['campo'=>'cantidad_medida_compra'],
        'PERIODO CUBRIMIENTO LOTE ECONÓMICO' => ['campo'=>'periodo_cubrimiento_lote_economico'],
        'UNIDAD DE MEDIDA ADICIONAL PARA LA COMPRA' => ['campo'=>'unidad_medida_adicional_compra.nombre AS unidad_medida_adicional',
        'relacion' => 'LEFT JOIN sistema_medida AS unidad_medida_adicional_compra ON unidad_medida_adicional_compra.id_sistema_medida = parte.unidad_medida_adicional_id'
    	],
        'CANTIDAD DE MEDIDA ADICIONAL PARA LA COMPRA' => ['campo'=>'cantidad_medida_adicional'],
		'SE COMPORTA COMO ACTIVO' => ['campo'=>"CASE WHEN is_activo = 0 THEN 'NO' ELSE 'SI' END AS is_activo"],
		'PADRE' => ['campo'=>'padre.nombre AS padre', 
					'relacion' => 'INNER JOIN estructura_arbol AS nodo ON parte.id_estructura_arbol = nodo.id_estructura_arbol INNER JOIN estructura_arbol AS padre ON nodo.estructura_arbol_padre_id = padre.id_estructura_arbol
		'],
		'DOCUMENTO EXTERNO' => ['campo'=>'documento_externo.nombre AS documento_externo', 
								'relacion' => 'LEFT JOIN documento_externo_parte ON parte.id_parte = documento_externo_parte.id_parte LEFT JOIN documento_externo ON documento_externo_parte.id_documento_externo = documento_externo.id_documento_externo
		'],
		// 'USUARIO CREADOR' => ['campo'=>'parte.usuario_id AS usuario_id'],
        'ESTADO' => ['campo' => "CASE WHEN parte.activate = 1 THEN 'ACTIVO' ELSE 'INACTIVO' END AS activate"],
        'NOMBRE MARCA' => ['campo'=>'marca.nombre AS marca'],
        'EXTENSIÓN' => ['campo'=>'referencia_alterna'],
        'DESCRIPCIÓN EXTENSIÓN' => ['campo'=>'descripcion_extension'],
        'TIPO EMBALAJE' => ['campo'=>'tipo_embalaje.nombre AS tipo_embalaje'],
		'DISPOSICIÓN FINAL' => ['campo'=>'disposicion_final.nombre AS disposicion_final'],
		'CONTAMINANTE' => ['campo'=>"CASE WHEN parte_marca.contaminante_id = 0 THEN 'NO' ELSE 'SI' END AS contaminante_id"],
		'REQUISITO ALMACENAMIENTO' => ['campo'=>'requisito_almacenamiento.nombre AS requisito_almacenamiento',
									   'relacion' => 'LEFT JOIN parte_marca_requisito_almacenamiento ON parte_marca_requisito_almacenamiento.id_parte_marca = parte_marca.id_parte_marca LEFT JOIN requisito_almacenamiento ON requisito_almacenamiento.id_requisito_almacenamiento = parte_marca_requisito_almacenamiento.id_requisito_almacenamiento'
		],
        'LUGAR FABRICACIÓN' => ['campo'=>'loc_fabricacion.loc_fabricacion AS loc_fabricacion', 
        						'relacion' => 'LEFT JOIN lugar_fabricacion_parte ON lugar_fabricacion_parte.id_parte_marca = parte_marca.id_parte_marca LEFT JOIN loc_fabricacion ON lugar_fabricacion_parte.id_localidad =  loc_fabricacion.id_localidad'],
        'MATERIAL FABRICACIÓN' => ['campo'=>'material_fabricacion.nombre AS material_fabricacion',
        						   'relacion' => 'LEFT JOIN parte_marca_material_fabricacion ON parte_marca_material_fabricacion.id_parte_marca = parte_marca.id_parte_marca LEFT JOIN material_fabricacion ON material_fabricacion.id_material_fabricacion = parte_marca_material_fabricacion.id_material_fabricacion'
    	],
        '% MATERIAL FABRICACIÓN' => ['campo'=>'parte_marca_material_fabricacion.valor_porcentaje AS valor_porcentaje',
        						     'relacion' => 'LEFT JOIN parte_marca_material_fabricacion ON parte_marca_material_fabricacion.id_parte_marca = parte_marca.id_parte_marca LEFT JOIN material_fabricacion ON material_fabricacion.id_material_fabricacion = parte_marca_material_fabricacion.id_material_fabricacion'
		],
        'LOCALIDAD PROVEEDOR' => ['campo'=>'pa_ma_ub.loc_proveedor AS loc_proveedor',
        						  'relacion' => 'LEFT JOIN temp_parte_marca_ubicacion AS pa_ma_ub ON pa_ma_ub.parte_marca_id = parte_marca.id_parte_marca'
        ],
        'NOMBRE PROVEEDOR' => ['campo'=>'pa_ma_ub.descripcion AS nombr_proveedor',
        					   'relacion' => 'LEFT JOIN temp_parte_marca_ubicacion AS pa_ma_ub ON pa_ma_ub.parte_marca_id = parte_marca.id_parte_marca'
    	],
     //    'NOMBRE COMERCIAL' => ['campo'=>'pa_ma_ub.tipo AS nombre_comercial',
     //    					   'relacion' => 'LEFT JOIN temp_parte_marca_ubicacion AS pa_ma_ub ON pa_ma_ub.parte_marca_id = parte_marca.id_parte_marca'
    	// ],
        'LUGAR CONSECUCIÓN' => ['campo'=>'pa_ma_ub.lugar_consecucion AS lugar_consecucion',
        						'relacion' => 'LEFT JOIN temp_parte_marca_ubicacion AS pa_ma_ub ON pa_ma_ub.parte_marca_id = parte_marca.id_parte_marca'
    	],
        'TIEMPO RESPUESTA' => ['campo'=>'pa_ma_ub.tiempo_respuesta AS tiempo_respuesta',
        					   'relacion' => 'LEFT JOIN temp_parte_marca_ubicacion AS pa_ma_ub ON pa_ma_ub.parte_marca_id = parte_marca.id_parte_marca' 
    	],
		'UNIDAD DE MEDIDA USO FABRICANTE' => ['campo'=>'unidad_medida_fabricante.nombre AS unidad_medida_fabricante',
											  'relacion' => 'LEFT JOIN sistema_medida AS unidad_medida_fabricante ON unidad_medida_fabricante.id_sistema_medida = parte_marca.unidad_medida_id'
		],
		'VALOR NUEVO DE USO' => ['campo'=>'parte_marca.valor_nuevo AS valor_nuevo'],
		'VALOR LIMITE DE USO' => ['campo'=>'parte_marca.valor_limite AS valor_limite'],
        'UNIDAD DE MEDIDA GARANTÍA' => ['campo'=>'unidad_medida_garantia.nombre AS unidad_medida_garantia',
        								'relacion' => 'LEFT JOIN sistema_medida AS unidad_medida_garantia ON unidad_medida_garantia.id_sistema_medida = parte_marca.unidad_medida_garantia'
    	],
        'VALOR GARANTÍA' => ['campo'=>'parte_marca.valor_garantia AS valor_garantia'],
        'CLASE PARTE' => ['campo'=>'clase_activo.nombre AS clase_parte',
        				  'relacion' => 'LEFT JOIN clase_activo ON clase_activo.id_clase_activo = parte_marca.id_clase_activo'
    	],
        'MODELO' => ['campo'=>'modelo.nombre AS modelo',
        			 'relacion' => 'LEFT JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo'
    	],
        'CALIDAD REPUESTO' => ['campo'=>'calidad_repuesto.nombre AS calidad_repuesto'],
        'TIPO FABRICACIÓN' => ['campo'=>'tipo_fabricacion.nombre AS tipo_fabricacion'],
        'CADUCIDAD' => ['campo'=>"CASE WHEN parte_marca_relacion_tmaestra.caducidad = 0 THEN 'NO' ELSE 'SI' END AS caducidad"],
        'INTERVALO VOLUMEN' => ['campo'=>'intervalo_volumen.nombre AS intervalo_volumen'],
        'INTERVALO PESO' => ['campo'=>'intervalo_peso.nombre AS intervalo_peso'],
        // 'ETAPA' => ['campo'=>'atributos.etapa AS etapa',
        			// 'relacion' => 'LEFT JOIN atributos ON (CASE WHEN atributos.id_parte_marca <> 0 THEN atributos.id_parte_marca = parte_marca.id_parte_marca ELSE atributos.id_parte_marca = 0 END) AND parte_marca.parte_id = atributos.id_parte'
    	// ],
        // 'ATRIBUTO' => ['campo'=>'atributos.nombre AS atributo',
        			   // 'relacion' => 'LEFT JOIN atributos ON (CASE WHEN atributos.id_parte_marca <> 0 THEN atributos.id_parte_marca = parte_marca.id_parte_marca ELSE atributos.id_parte_marca = 0 END) AND parte_marca.parte_id = atributos.id_parte'
    	// ],
        // 'VALOR' => ['campo'=>'atributos.valor AS valor',
        			// 'relacion' => 'LEFT JOIN atributos ON (CASE WHEN atributos.id_parte_marca <> 0 THEN atributos.id_parte_marca = parte_marca.id_parte_marca ELSE atributos.id_parte_marca = 0 END) AND parte_marca.parte_id = atributos.id_parte'
    	// ],
    ],
    'array_campos_activo' => [
        'ID ACTIVO ADMINISTREMOS' => ['campo' => 'activo.id_activo AS id_activo'],
        'ID PARTE ADMINISTREMOS' => ['campo' => 'activo.id_parte AS id_parte'],
        'CÓDIGO' => ['campo' => 'activo.codigo AS codigo'],
        'CÓDIGO ALTERNO' => ['campo' => 'activo.codigo_alterno AS codigo_alterno'],
        'NOMBRE' => ['campo' => 'activo.nombre AS nombre_activo'],
		'CENTRO COSTO' => ['campo'=>'ubicacion.nombre AS centro_costo', 
					    'relacion' => 'LEFT JOIN ubicacion ON activo.id_ubicacion = ubicacion.id_ubicacion'
					  ],
		'UBICACION' => ['campo'=>'bodega.nombre AS ubicacion', 
					'relacion' => '
							LEFT JOIN bodega_activo ON bodega_activo.id_activo = activo.id_activo AND bodega_activo.activate = 1
							LEFT JOIN bodega on bodega.id_bodega = bodega_activo.id_bodega
						'
					  ],
        'SERIE VIN' => ['campo' => 'activo.Serie_VIN AS Serie_VIN'],
        'CRITICIDAD' => ['campo' => 'criticidad.nombre AS criticidad',
					'relacion' => 'LEFT JOIN criticidad ON activo.id_criticidad = criticidad.id_criticidad'
					  ],
        'TIPO ACTIVO' => ['campo' => 'tipo_activo.nombre AS tipo_activo',
					'relacion' => 'LEFT JOIN tipo_activo ON tipo_activo.id_tipo_activo = activo.id_tipo_activo'
					  ],
        'TIPO SERVICIO' => ['campo' => 'tipo_servicio.nombre AS tipo_servicio',
					'relacion' => 'LEFT JOIN tipo_servicio ON tipo_servicio.id_tipo_servicio = activo.id_tipo_servicio'
					  ],
        // activo.rotacion,
        'MODO OPERACIONAL' => ['campo' => 'modo_operacional.nombre AS modo_operacional',
					'relacion' => 'LEFT JOIN modo_operacional on modo_operacional.id_modo_operacional = activo.id_modo_operacional'
					  ],
		'PADRE' => ['campo'=>'padre.nombre AS padre', 
					'relacion' => 'INNER JOIN estructura_arbol AS nodo ON activo.id_estructura_arbol = nodo.id_estructura_arbol INNER JOIN estructura_arbol AS padre ON nodo.estructura_arbol_padre_id = padre.id_estructura_arbol
					'],
		'UNIDADES DE MEDIDA' => ['campo' => 'unidad_medida_medida.unidad_medida AS unidad_medida',
							   'relacion' => 'LEFT JOIN unidad_medida_medida ON unidad_medida_medida.id_sistema_medida = activo.unidad_medida_medida_id' 
							  ],
		'ANCHO' => ['campo' => 'activo.ancho AS ancho'],
		'LARGO' => ['campo' => 'activo.largo AS largo'],
		'ALTO' => ['campo' => 'activo.alto AS alto'],
		'UNIDAD MEDIDA PESO' => ['campo' => 'unidad_medida_peso.unidad_medida AS unidad_medida_peso',
							   'relacion' => 'LEFT JOIN unidad_medida_peso ON unidad_medida_peso.id_sistema_medida = activo.unidad_medida_peso_id' 
							  ],
		'PESO' => ['campo' => 'activo.valor_peso AS valor_peso'],
		'FRONTERAS' => ['campo' => 'activo.fronteras AS fronteras'],
		'INTERFACES' => ['campo' => 'activo.interfaces AS interfaces'],
		'NUMERO ORDEN COMPRA' => ['campo' => 'activo.numero_orden_compra AS numero_orden_compra'],
		'VALOR COMPRA' => ['campo' => 'activo.valor_compra AS valor_compra'],
		'FECHA PEDIDO' => ['campo' => 'activo.fecha_solicitud AS fecha_solicitud'],
		'FECHA LLEGADA' => ['campo' => 'activo.fecha_llegada AS fecha_llegada'],
		'FECHA DESINCORPORACIÓN' => ['campo' => 'activo.fecha_desincorporacion AS fecha_desincorporacion'],
		'RESPONSABLE DESINCORPORACIÓN' => ['campo' => 'activo.responsable_desincorporacion AS responsable_desincorporacion'],
		'MOTIVO DESINCORPORACIÓN' => ['campo' => 'motivo_desincorporacion.nombre AS motivo_desincorporacion',
							   'relacion' => 'LEFT JOIN motivo_desincorporacion ON motivo_desincorporacion.id_motivo_desincorporacion = activo.id_motivo_desincorporacion'		
								],
		'MANERA DESINCORPORACIÓN' => ['campo' => 'activo.manera_desincorporacion AS manera_desincorporacion'],
		'FECHA INICIO OPERACIÓN' => ['campo' => 'activo.fecha_inicio_operacion AS fecha_inicio_operacion'],
		'FECHA ACTUALIZACIÓN' => ['campo' => 'activo.fecha_valor_actual AS fecha_valor_actual'],
		'VALOR ACTUAL' => ['campo' => 'activo.valor_actual AS valor_actual'],
		'UNIDAD MEDIDA CAPACIDAD PRODUCTIVA' => ['campo' => 'unidad_medida_capacidad.unidad_medida AS unidad_medida_capacidad',
							   'relacion' => 'LEFT JOIN unidad_medida_capacidad ON unidad_medida_capacidad.id_sistema_medida = activo.unidad_medida_capacidad_id' 
							  ],
		'VALOR CAPACIDAD' => ['campo' => 'activo.valor_capacidad AS valor_capacidad'],
		'NÚMERO VARIABLE CONTROL' => ['campo' => "CASE WHEN variable_control_activo.num_variable = 1 THEN 'VARIABLE 1' WHEN variable_control_activo.num_variable = 2 THEN 'VARIABLE 2' END AS numero_variable_control",
							   'relacion' => '
										LEFT JOIN variable_control_activo ON activo.id_activo = variable_control_activo.id_activo
								'
								],
		'VARIABLE CONTROL' => ['campo' => 'variable_control.nombre AS variable_control',
							   'relacion' => '
										LEFT JOIN variable_control_activo ON activo.id_activo = variable_control_activo.id_activo
										LEFT JOIN variable_control ON variable_control.id_variable_control = variable_control_activo.id_variable_control
								' 
							  ],
		'VALOR VARIABLE CONTROL' => ['campo' => ' variable_control_activo.valor_variable AS valor_variable',
							   'relacion' => 'LEFT JOIN variable_control_activo ON activo.id_activo = variable_control_activo.id_activo' 
							  ],
		'VALOR IED VARIABLE CONTROL' => ['campo' => 'variable_control_activo.ied_estimado_diario AS ied_estimado_diario',
							   'relacion' => '
										LEFT JOIN variable_control_activo ON activo.id_activo = variable_control_activo.id_activo
								' 
							  ],
 		'COLOR' => ['campo' => 'activo.color AS color'],
 		'PLACA' => ['campo' => 'activo.placa AS placa'],
 		'POTENCIA' => ['campo' => 'activo.potencia AS potencia'],
 		'CILINDRADA' => ['campo' => 'activo.cilindrada AS cilindrada'],
 		'MARCA' => ['campo' => 'activo.marca AS marca'],
 		'FECHA_GARANTÍA' => ['campo' => "'' AS fecha_garantia"],
 		'POTENCIA' => ['campo' => 'activo.potencia AS potencia'],
 		'VALOR FINANCIERO' => ['campo' => "CASE WHEN activo.tiene_valor_financiero = 1 THEN 'CON VALOR' ELSE 'SIN VALOR' END AS tiene_valor_financiero"],
 		'VALOR VIDA ÚTIL SEGÚN EMPRESA(AÑOS)' => ['campo' => 'activo.valor_vida_util AS valor_vida_util'],
 		'NRO. PLAQUETA IDENTIFICACIÓN' => ['campo' => 'activo.plaqueta_identificacion AS plaqueta_identificacion'],
 		'IDENTIFICACIÓN PROPIETARIO' => ['campo' => 'activo.identificacion_propietario AS identificacion_propietario'],
 		'NOMBRE PROPIETARIO' => ['campo' => 'activo.nombre_propietario AS nombre_propietario'],
 		'IDENTIFICACIÓN EMPRESA AFILIACIÓN' => ['campo' => 'activo.identificacion_empresa_afilliacion AS identificacion_empresa_afilliacion'],
		'NOMBRE EMPRESA AFILIACIÓN' => ['campo' => 'activo.nombre_empresa_afilliacion AS nombre_empresa_afilliacion'],
		'FECHA VENCIMIENTO TARJETA OPERACIÓN' => ['campo' => 'CASE WHEN documento.tipo = 2 THEN documento.fecha_vencimiento END AS fecha_vencimiento',
					   'relacion' => 'LEFT JOIN documento ON activo.id_activo = documento.id_activo',
					  ],
		'FECHA VENCIMIENTO TÉCNICO MECÁNICA' => ['campo' => 'CASE WHEN documento.tipo = 3 THEN documento.fecha_vencimiento END AS fecha_vencimiento',
					   'relacion' => 'LEFT JOIN documento ON activo.id_activo = documento.id_activo',
					  ],
		'FECHA VENCIMIENTO SOAT' => ['campo' => 'CASE WHEN documento.tipo = 4 THEN documento.fecha_vencimiento END AS fecha_vencimiento',
					   'relacion' => 'LEFT JOIN documento ON activo.id_activo = documento.id_activo',
					  ],
		'FECHA VENCIMIENTO TODO RIESGO' => ['campo' => 'CASE WHEN documento.tipo = 5 THEN documento.fecha_vencimiento END AS fecha_vencimiento',
					   'relacion' => 'LEFT JOIN documento ON activo.id_activo = documento.id_activo',
					  ],
		'FECHA VENCIMIENTO SEGURO CONTRACTUAL' => ['campo' => 'CASE WHEN documento.tipo = 6 THEN documento.fecha_vencimiento END AS fecha_vencimiento',
					   'relacion' => 'LEFT JOIN documento ON activo.id_activo = documento.id_activo',
					  ],
		'FECHA VENCIMIENTO SEGURO EXTRA CONTRACTUAL' => ['campo' => 'CASE WHEN documento.tipo = 7 THEN documento.fecha_vencimiento END AS fecha_vencimiento',
					   'relacion' => 'LEFT JOIN documento ON activo.id_activo = documento.id_activo',
					  ],
		'ROL EMPLEADO' => ['campo' => "  CASE WHEN empleado_activo.actividad = 1 THEN 'PERSONA RESPONSABLE' WHEN empleado_activo.actividad = 2 THEN 'PERSONA RESPONSABLE DEL CUIDADO DIRECTO' WHEN empleado_activo.actividad = 3 THEN 'ERSONAS AUTORIZADAS AL USO TEMPORAL' END AS rol_empleado",
					   'relacion' => '
							LEFT JOIN empleado_activo ON empleado_activo.id_activo = activo.id_activo
						'],
		'EMPLEADO' => ['campo' => "CONCAT(TRIM(empleado.nombre),' ', TRIM(empleado.apellido)) AS nombre_empleado",
					   'relacion' => '
							LEFT JOIN empleado_activo ON empleado_activo.id_activo = activo.id_activo
							LEFT JOIN empleado ON empleado.id_empleado = empleado_activo.id_empleado
						',
					  ],
		'FUNCIÓN ACTIVO' => ['campo' => " CASE WHEN funcion_activo.id_funcion = 1 THEN 'FUNCION PRIMARIA' WHEN funcion_activo.id_funcion = 2 THEN 'FUNCION SECUNDARIA' END AS funcion_activo",
					   'relacion' => 'LEFT JOIN funcion_activo ON activo.id_activo = funcion_activo.id_activo',
					  ],
		'DESCRIPCIÓN FUNCIÓN' => ['campo' => 'funcion_activo.descripcion AS descripcion_funcion_activo',
					   'relacion' => 'LEFT JOIN funcion_activo ON activo.id_activo = funcion_activo.id_activo',
					  ],
		'ETAPA ATRIBUTO' => ['campo' => 'atributos.etapa AS etapa', 
					   'relacion' => 'LEFT JOIN atributos ON activo.id_activo = atributos.id_activo'
					  ],		
		'NOMBRE ATRIBUTO' => ['campo' => 'atributos.nombre AS nombre_atributo', 
					   'relacion' => 'LEFT JOIN atributos ON activo.id_activo = atributos.id_activo'
					  ],
		'VALOR ATRIBUTO' => ['campo' => 'atributos.valor AS valor', 
							 'relacion' => 'LEFT JOIN atributos ON activo.id_activo = atributos.id_activo'
						],
		'ESTADO' => ['campo' => "CASE WHEN activo.activate = 1 THEN 'ACTIVO' ELSE 'INACTIVO' END AS activate"],
    ],
	'array_clase_propietario' => [
		'1' => 'Propio',
		'2' => 'Contratista',
		'3' => 'Tercerizado',
	],	
	'array_tipo_activo_valor_financiero' => [
		'1' => 'con valor',
		'0' => 'sin valor',
	],
	// parametrizacion parte
	'clasificacion_activo' => [
		'EQUIPO' => 'EQUIPO',
		'INFRAESTRUCTURA' => 'INFRAESTRUCTURA',
	],
	'opciones_listas_auditoria' => [
		'1' => ['nombre' => 'Insuficiente', 'value' => 1],
		'2' => ['nombre' => 'Regular', 'value' => 2],
		'3' => ['nombre' => 'Bueno', 'value' => 3],
		'4' => ['nombre' => 'Sobresaliente', 'value' => 4],
		'5' => ['nombre' => 'Excelente', 'value' => 5],
	],
	'fuente_actualizacion_varcontrol' => [
		'SYSIS' => 'INSPECCIÓN SUPERFICIAL',
		'SYSIB' => 'INSPECCIÓN BIMENSUAL',
		'SYSRP' => 'REVISIÓN PREOPERACIONAL',
		'SYSSN' => 'SOLICITUD NOVEDAD',
		'SYSCO' => 'CIERRE OT',
		'SYSFA' => 'ACUALIZACIÓN VAR CONTROL',
		'SYSMA' => 'MOVIMIENTO ACTIVOS',
		'SYSIDF' => 'ACTUALIZACIÓN VAR CONTROL IDF'
	],
	'fuente_actualizacion_varcontrol_activa' => ['SYSFA'],
	'fuente_actualizacion_varcontrol_preliminar' => [
		'PATIOS'=> '(PATIOS) - VARIABLE PATIOS',
		'SAE'=> '(SAE) - VARIABLES SAE',		
		'TANQUEO '=> '(TANQUEO) - VARIABLE TANQUEO',
	],
	'cantidad_periodos_indicador' => 12,
	// Bodega que hace el papel de la bodega transito taller (Transito llantas): DATOS DADOS POR LA BD
	'bodega_transito_taller' => [
		'id_estructura_arbol' => 6,
		'id_bodega' => 0, // Garantizar que sea 0 para que no afecte la funcionalidad con las posiciones de llanta
	],
	// Bodega desecho definida para la empresa: DATOS DADOS POR LA BD
	'bodega_desecho' => [
		'id_estructura_arbol' => 572,
		'id_bodega' => 97, 
	],
	// Si se genera un documento por el usuario automaticamente se deben generar los estipulados en el array
	'tipo_transaccion_automatica' => [
		'5' => [6], // 'ENTRADA DE ALMACEN'
		'6' => [5], // 'SALIDA DE ALMACEN'
	],
	'id_tipo_transaccion_requisicion_parte_ot' => 1,
	'cod_concepto_transaccion_requisicion_parte_ot' => 'ROT',
	'id_tipo_transaccion_salida_almacen' => 10,
	'id_tipo_transaccion_entrada_almacen' => 12,
	'id_tipo_transaccion_translado' => 13,
	'estados_generacion_rot' => [2,3,4],	// Estado en los que se permite generar ROT
	'concepto_movimiento' => [
		// 'ACTIVO' => [
			// '1'=>'CONSUMO INTERNO.',
			// '2'=>'CAMBIO PRECIO',
			// '3'=>'DEVOLUCIÓN',
			// '4'=>'DESECHO',
			// '5'=>'GARANTÍA',
			// '6'=>'REENCAUCHE',
			// '7'=>'REPARACIÓN', 
		// ],
		'PARTE' => [
			'1'=>'CONSUMO INTERNO',
			'2'=>'CAMBIO PRECIO',
			'3'=>'DEVOLUCIÓN',
			'4'=>'DESECHO',
			'5'=>'GARANTÍA',
			'8'=>'ORDEN TRABAJO MANTENIMIENTO',
		],
	],
	'conceptos_salida' => [
		'conceptos' => [1,2,3,4,5,6,7],
		'defecto' => 1
	],
	'conceptos_entrada' => [
		'conceptos' => [1,2,4,5,7],
		'defecto' => 1
	],
	'condiciones_operacion' => [
		'condiciones' => [
			[
				'texto_opcion' => 'ES PELIGROSO OPERAR ESTE ACTIVO',
				'value_opcion' => 'ES PELIGROSO OPERAR ESTE ACTIVO',
			],
			[
				'texto_opcion' => 'NO ES PELIGROSO OPERAR ESTE ACTIVO',
				'value_opcion' => 'NO ES PELIGROSO OPERAR ESTE ACTIVO',
			]
		],
		'defecto' => null
	],
	'id_tipo_equipamento' => 12,
	'id_causa_infraestructura' => 316,
	'tipo_reporte_acc_inc' => ['1' => 'ACCIDENTE', '2' => 'INCIDENTE'],
	'gravedad_accidente' => [
		'1' => [
			'1' => 'Grave',
			'2' => 'Leve',
			'3' => 'Muerte',
		],
	],
	'correo_envio_cron' => [
		'Servidor' => "mail.sao6.com.co",
		'Puerto' => "465", 
		'Usuario' => "administremos@sao6.com.co",
		'Password' => "Sao6/2024*",
	],
	'bot_envio_telegram' => [
		'Servidor' => "ftp.administremos.sigmansas.co",
		'Usuario' => "sao6@administremos.sigmansas.co",
		'Password' => "BL@1K)5wo31*kpTgz^",
	],
	'estado_descartados_proceso' =>[
		'Solicitud' => null,
		'Planeacion' => [6,7],
		'Programacion' => [6,7],
		'Cierre' => [7]
	],
	// Cambiar por tabla basica
	'politica_manto' => [
		'1' => 'CORRECTIVO',
		'2' => 'FIJO',
		'3' => 'VARIABLE',
		'4' => 'NO APLICA',
	],
	// Motivo descarte tareas solicitadas que se encuentran en la nube
	'motivo_descarte_tarea' => [
		'ACTIVO BUEN ESTADO' => 'ACTIVO BUEN ESTADO',
		'DEPURACIÓN POR BASURA DEL SISTEMA' => 'DEPURACIÓN POR BASURA DEL SISTEMA',
		'ERROR DIGITACIÓN' => 'ERROR DIGITACIÓN',
		'ERROR PLAN MANTENIMIENTO' => 'ERROR PLAN MANTENIMIENTO',
	],
	// Motivo descarte reporte novedad
	'motivo_descarte' => [
		[
			'motivo' => [
				'id' => 'DEPURACIÓN ENTE GESTOR',
				'value' => 'DEPURACIÓN ENTE GESTOR',
				'titulo_notas' => 'DEPURACIÓN ENTE GESTOR',				
			],
		],
		[
			'motivo' => [
				'id' => 'DEPURACION POR BASURA DEL SISTEMA',
				'value' => 'DEPURACION POR BASURA DEL SISTEMA',
				'titulo_notas' => 'DESCRIPCIÓN',				
			],
		],
		[
			'motivo' => [
				'id' => 'ERROR HUMANO EN DIGITACIÓN',
				'value' => 'ERROR HUMANO EN DIGITACIÓN',
				'titulo_notas' => 'OBSERVACIÓN ERROR',
			],
		],	
		[
			'motivo' => [
				'id' => 'FALSO REPORTE',
				'value' => 'FALSO REPORTE',
				'titulo_notas' => 'DESCRIPCIÓN',
			],
		],	
		[
			'motivo' => [
				'id' => 'REPORTE DE NOVEDAD EXISTENTE O TRABAJO REALIZADO',
				'value' => 'REPORTE DE NOVEDAD EXISTENTE O TRABAJO REALIZADO',
				'titulo_notas' => 'NRO NOVEDAD',				
			],
		],	
		[
			'motivo' => [
				'id' => 'TAREA EXISTENTE EN ADMINISTREMOS',
				'value' => 'TAREA EXISTENTE EN ADMINISTREMOS',
				'titulo_notas' => 'ID TAREA GENERADA',				
			],
		],
	],
	// Motivo descarte reporte novedad rhh
	'motivo_descarte_rrhh' => [
		[
			'motivo' => [
				'id' => 'ERROR HUMANO EN DIGITACIÓN',
				'value' => 'ERROR HUMANO EN DIGITACIÓN',
				'titulo_notas' => 'OBSERVACIÓN ERROR',
			],
		],	
		// [
			// 'motivo' => [
				// 'id' => 'FALSO REPORTE',
				// 'value' => 'FALSO REPORTE',
				// 'titulo_notas' => 'DESCRIPCIÓN',
			// ],
		// ],	
		// [
			// 'motivo' => [
				// 'id' => 'REPORTE DE NOVEDAD EXISTENTE O TRABAJO REALIZADO',
				// 'value' => 'REPORTE DE NOVEDAD EXISTENTE O TRABAJO REALIZADO',
				// 'titulo_notas' => 'NRO NOVEDAD',				
			// ],
		// ],	
		// [
			// 'motivo' => [
				// 'id' => 'TAREA EXISTENTE EN ADMINISTREMOS',
				// 'value' => 'TAREA EXISTENTE EN ADMINISTREMOS',
				// 'titulo_notas' => 'ID TAREA GENERADA',				
			// ],
		// ],
	],
	'modo_deteccion_descartados' => [],	// Descartados en el formulario solicitud
	'uso_modo_deteccion' => [
		'REPORTE NOVEDAD' => '1',
		'CREACIÓN TAREA' => '2',
		'BITÁCORA' => '3',
	],
	'clasificacion_subproceso' => [
		'TAREA' => '1',
		'BITÁCORA' => '2',
		'REPORTE NOVEDAD' => 3,
	],
	'id_clasificacion_documento' => [
		'EXTERNO' => '1',
		'INTERNO' => '2',
	],
	'causa_parada_tarea_inicializada' => 1,
	'causa_parada_tarea_finalizada' => 2,
	'id_variable_control' => [
		'id_kms' => 3
	],
	// Debe coincidir con la tabla de base de datos
	'politicas_manto' =>[
		'MPFV' => 1,
		'MPFF' => 2,
		'MCO' => 3
	],
	// tipo tiempo tabla básica
	'tipo_tiempo' => [
		'caracterización' => 'caracterización',
		'desplazamiento' => 'desplazamiento',
	],
	/*DATOS WS INFOMANTE*/
	// 'consumo_ws_infomante' => 'http://181.143.106.66:89/WSInfomante/infomante/wsdl',
	// 'consumo_ws_infomante' => 'http://190.144.1.2:89/WSInfomante/infomante/wsdl',
	'id_empresa_infomante' => '01',
	'auth' => [
				'UserName' => 'ADMON',
				'Password' => '4DM0NS1gMaN+',
				'key' => '5406',
				'token' => '71a7577945bd596a77c3139f72599ac1'
			],
	'estado' => [
		'abierta' => 'ABI',
		'planeacion' => 'PLA',
		'programacion' => 'PRO',
		'ejecucion' => 'EJE',
		'cierre' => 'CER',
	],
	/*FIN DATOS WS INFOMANTE*/
	/*DATOS API BITACORA*/
	'consumo_api_bitacora' => [
		'urlLogin' => 'https://adbordo.valliu.co:8443/api/login/user',	// Pruebas
		'urlStatus' => 'https://adbordo.valliu.co:8443/api/status/vehicle',	// Pruebas
		'username' => 'NSANCHEZ',
		'password' => '1234',
	],
	/*FIN DATOS API BITACORA*/
	// 'bodegas_busqueda_repuestos' => ['BA002','BP001'],
	'bodegas_busqueda_repuestos' => ['BP001'],
	// 'bodegas_busqueda_herramientas' => ['BPH99','BCT'],
	'bodegas_busqueda_herramientas' => ['BPH99'],
	'bodegas_busqueda_herramientas_patio' => ['BPH98'], // Bodega entrada transferencias herramienta

	/*DATOS WS SIESA*/
	'consumo_ws_siesa' => [
		// 'Ip' => 'http://192.168.90.76/WSUNOEE/WSUNOEE.asmx?wsdl',	// Pruebas
		// 'NombreConexion' => 'PRUEBAS',	// Pruebas
		'Ip' => 'http://192.168.90.70/WSUNOEE/WSUNOEE.asmx?wsdl',	// Producción
		'NombreConexion' => 'ADMON',
		'IdCia' => '4',
		'IdProveedor' => 'ADMINISTREMOS',
		'Usuario' => 'administremos',
		'Clave' => 'admon2020*',
	],
	'plan_cuentas_contables' => 'PUC',
	'centro_operacion_siesa' => '001',
	'unidad_negocio_movimiento' => 'Transporte',
	'id_concepto_siesa' => 602,
	'id_clase_documento_siesa' => 74,
	'id_concepto_requisicion_translado_siesa' => 607,
	'id_clase_requisicion_translado_documento_siesa' => 75,	
	'id_codigo_sa_siesa' => 62, // Salida almacen Consumo
	'id_codigo_ead_siesa' => 61, // Entrada almacen devolucion
	'id_motivo_requisicion_siesa' => [
		'1' => '52', 	//  1 = POLÍTICA PREVENTIVO-FRECUENCIA VARIABLE SEGÚN ADMINISTREMOS
		'2' => '52', 	//  2 = POLÍTICA PREVENTIVO-FRECUENCIA FIJA SEGÚN ADMINISTREMOS
		'3' => '51',	// 	3 = POLÍTICA CORRECTIVO SEGÚN ADMINISTREMOS
	],
	'id_motivo_requisicion_translado_siesa' => '01',
	// Pueden ser // consumo_ws_infomante, consumo_ws_siesa y demas que se agreguen
	'sistema_integrado' => [
		'consumo_ws_infomante' => 'Sistema integrado infomante', 
		'consumo_ws_siesa' => 'Sistema integrado siesa', 
	],
	'lista_criterios' => [
		'1' => [
			'CRITERIO' => 'EN SIESA ES LINEA Y ADMINISTREMOS CLASE ACTIVO',
			'SIESA' => '001',
			'ADMINISTREMOS' => 'marca_1_clase_activo',
			'LISTA_ADMINISTREMOS' => [
				'tabla' => 'clase_activo',
				'campos' => 'id_clase_activo,codigo',
				'condicion' => 'WHERE activate = 1',
			],
		],
		'2' => [
			'CRITERIO' => 'EN SIESA ES SUBLINEA Y ADMINISTREMOS GRUPO INVENTARIO',
			'SIESA' => '002',
			'ADMINISTREMOS' => 'grupo_inventario',
			'LISTA_ADMINISTREMOS' => [
				'tabla' => 'grupo_inventario',
				'campos' => 'id_grupo_inventario,codigo',
				'condicion' => 'WHERE grupo_inventario_padre_id IS NULL AND activate = 1 AND id_empresa = 1',
			],
		],
		'3' => [
			'CRITERIO' => 'EN SIESA ES GRUPO Y ADMINISTREMOS SUBGRUPO INVENTARIO',
			'SIESA' => '003',
			'ADMINISTREMOS' => 'Parte->grupo_inventario_id',
			'LISTA_ADMINISTREMOS' => [
				'tabla' => 'grupo_inventario',
				'campos' => 'id_grupo_inventario,codigo',
				'condicion' => 'WHERE grupo_inventario_padre_id IS NOT NULL AND activate = 1 AND id_empresa = 1',
			],
		],
		'4' => [
			'CRITERIO' => 'EN SIESA ES POLITICA DE MTTO Y ADMINISTREMOS POLITICA MANTENIMIENTO',
			'SIESA' => '004',
			'ADMINISTREMOS' => 'Parte->id_politica_mantenimiento',
			'LISTA_ADMINISTREMOS' => [
				'tabla' => 'politica',
				'campos' => 'id_politica,codigo',
				'condicion' => 'WHERE activate = 1',
			],
		],
		'5' => [
			'CRITERIO' => 'EN SIESA ES MARCA Y ADMINISTREMOS ES MARCA',
			'SIESA' => '005',
			'ADMINISTREMOS' => 'marca_1_marca',
			'LISTA_ADMINISTREMOS' => [
				'tabla' => 'marca',
				'campos' => 'id_marca,codigo',
				'condicion' => 'WHERE activate = 1 AND id_empresa = 1',
			],
		],
		'6' => [
			'CRITERIO' => 'EN SIESA ES ORIGEN Y ADMINISTREMOS ES LUGAR CONSECUCIÓN',
			'SIESA' => '006',
			'ADMINISTREMOS' => 'marca_1_lugar_consecucion',
			'LISTA_ADMINISTREMOS' => [],
		],
	],
	/*FIN DATOS WS SIESA*/
	
	// DOCUMENTOS TRANSACCIÓN PARTES MODULO SUMINISTROS
	'estado_documento_transaccion_parte' => [
		'1' => 'APROBADA',
		'2' => 'CONTABILIZADA',
		'3' => 'CUMPLIDA',
		'4' => 'ELABORACIÓN',
		'5' => 'FACTURADA',
		'6' => 'PARCIAL',
	],
	// clasificacion_concepto_transaccion suministros
	'clasificacion_concepto_transaccion' => [
		'1' => 'Compra',
		'2' => 'Remanofactura',
		'3' => 'Venta',
	],
	'respuesta_garantia_proveedor' => [
		'ACEPTA GARANTÍA' => 'ACEPTA GARANTÍA',
		'RECHAZA GARANTÍA' => 'RECHAZA GARANTÍA',
	],
	'disposicion_final_no_garantia' => [
		'1' => 'DESECHO',
		'2' => 'DEVOLUCIÓN AL PROVEEDOR',
		'3' => 'REUSO',
	],
	'estado_evento' => [
		'1' => 'CERRADO',
		'2' => 'EN TRÁMITE',
	],
	'centros_costo_rq_productos_servicios' => ['151-43'],
	'centros_costo_rq_ot-rrhh' => ['121-3'],
	// filtrar partes mostradas en orden de trabajo en las recursos de la orden de trabajo tomando en cuenta su tipo de inventario.
	// si el array se deja vacio tomará todas las partes 
	'tipoinventario_partes_mostradas_formato_ot' => ['INI553505'],
	'cod_grupo_inventario' => [],
	'clasificacion_concepto_transaccion_empresa' => 1,

	'bodegas_salida_requisicion_translado' => ['bodrep'], 
	'bodegas_entrada_requisicion_translado' => ['remanu'], 

	'estado_abierto' => 1, //Estado orden de trabajo, tarea
	'estado_ejecucion' => 2, //Estado orden de trabajo, tarea
	'estado_planeacion' => 3, //Estado orden de trabajo, tarea
	'estado_programacion' => 4, //Estado orden de trabajo, tarea
	'estado_anulada' => 6, //Estado orden de trabajo, tarea
	'estado_cierre' => 7, //Estado orden de trabajo, tarea
	'estados_no_solicitud_tarea' => [1,2,3,4], // Si existe tareas en estos estado en un activo, no se puede solicitar una nueva
	'url_simit' => 'https://consulta.simit.org.co/Simit/indexA.jsp',
	'url_sdm' => 'https://consultas.transitobogota.gov.co:8010/publico/index3.php',
	'patron_placas' =>[
		'1' => 'AAA999',
		'2' => 'AAA999',
		'3' => 'AAA999',
		'4' => 'AAA99A',
		'7' => 'AAA999',
		'8' => '999AAA',
		'9' => 'AA'
	],
	'limite_anios_generar_planmanto' => 1, //Se limita a cinco años la generación de plan de mantenimiento
	//cantidad de datos para calculo incremento estimado diario
	'datos_historicos_ied' => [
		'1' => 4,
	],
	//cantidad de datos consulta historico en solictud de tarea
	'datos_historial_tareas' => [
		'1' => 10,
	],
	'link_gps_empresa' => [
		// nombre de la empresa debe ser como esta en la base de datos
		// Si existe la posición documentos, es hay campo para la subida de archivos. 
		'1' => [
				['texto' => 'Portal<br/>colaborador', 'icono' => 'externoGPS.png', 'link' => 'https://sao6.com.co/portal-del-colaborador-2/'],
				['texto' => 'Bitacora<br/>Preoperacional', 'icono' => 'internoGPS.png', 'link' => 'https://app.dashfleet.com/admin/dashboard', 'documentos' => 'N'],
				['texto' => 'Información<br/>Rutas', 'icono' => 'externoGPS.png', 'link' => '', 'documentos' => 'N'],
			],
	],
	'nro_divisiones_hora_calendario' => 12, 
	'creacion_usuario' => ['jjsolano'],
	'personalizacion_cliente' => [
		'1' => [
			// 'fondo' => '#2E2E2E', 
			// 'fondo_cabecera' => '#fff', 
			// 'border_encabezado' => '', 
			// 'pie_pagina'=>'',
			// 'color_texto_encabezado' => '',
			// 'color_fondo_logo' => '#fff',
			// 'color_texto_pie_pagina' => '',

			// 'color_menu' => '',
			// 'color_titulo_menu_modulo' => '',
			// 'color_texto_titulo_menu_modulo' => '',
			// 'color_texto_opciones_menu_modulo' => '',
			

			'fondo' => '#ffffff', 
			'fondo_cabecera' => '#ffffff', 
			'border_encabezado' => '#EACB10',
			'pie_pagina'=>'#d5d6d7',
			'color_texto_encabezado' => '#606060',
			'color_fondo_logo' => '#fff',
			'color_texto_pie_pagina' => '#606060',

			'color_menu' => '#fff',
			'color_titulo_menu_modulo' => '#d5d6d7',
			'color_texto_titulo_menu_modulo' => '#000',
			'color_texto_opciones_menu_modulo' => '#fff',
		],
	],
	'formatos_documentos_cliente' => [
		'1' => 
			[
				'hoja_vida_activo' => ['codigo' => 'FOR-MT-06', 'version' => '#', 'fecha' => 'DICIEMBRE 01 DE 2024', 'pagina' => '1 DE 1'],
				'hoja_vida_empleado' => ['codigo' => '', 'version' => '#', 'fecha' => '', 'pagina' => '1  DE 1'],
				'reporte_inci-acci' => ['codigo' => '', 'version' => '#', 'fecha' => '', 'pagina' => ''],
			],
	],
	'iconos' => [
		'1' => [
			'sin_parametrizar' => 'glyphicon glyphicon-folder-open', 
			'inactividad_activo' => 'glyphicon glyphicon-ban-circle', 
			'bodega' => 'glyphicon glyphicon-home', 
			'ubicacion' => 'glyphicon glyphicon-unchecked', 
			'taxonomia'=>'glyphicon glyphicon-list jstree-themeicon-custom',
			'llanta' => 'icono_llanta.png',
			'activo' => 'glyphicon glyphicon-stop',
			'centrocosto' => 'glyphicon glyphicon-unchecked',
			'cuentacontable' => 'glyphicon glyphicon-book',
			'tarea' => 'glyphicon glyphicon-list-alt',
			'empleado' => 'glyphicon glyphicon-user',
			'parte' => 'glyphicon glyphicon-briefcase',
			'herramienta' => 'glyphicon glyphicon-wrench',
			'cargo' => 'glyphicon glyphicon-pawn',
			'normaiso' => 'glyphicon glyphicon-blackboard',
		],
	],
	'impresion_formatos' => [
		'1' => [
			'revision_preoperacional' => [
				// 'mode' => 'utf-8',
				// 'margin_footer' => 9,
				// 'margin_header' => 9,
				// 'margin_bottom' => 16,
				// 'margin_top' => 0,
				// 'margin_left' => 30,
				// 'margin_right' => 10,
				'mirrorMargins' => true,
				'format' => 'Legal',
				'orientation' => 'L',
				// 'default_font_size' => 0,
				// 'default_font' => '',
			],
			'inspeccion_periodica' => [
				// 'mode' => 'utf-8',
				// 'margin_footer' => 9,
				// 'margin_header' => 9,
				// 'margin_bottom' => 16,
				// 'margin_top' => 0,
				// 'margin_left' => 30,
				// 'margin_right' => 10,
				'mirrorMargins' => true,
				'format' => 'Legal',
				'orientation' => 'P',
				// 'default_font_size' => 0,
				// 'default_font' => '',
			],
			'revision_rutas' => [
				// 'mode' => 'utf-8',
				// 'margin_footer' => 9,
				// 'margin_header' => 9,
				// 'margin_bottom' => 16,
				// 'margin_top' => 0,
				// 'margin_left' => 30,
				// 'margin_right' => 10,
				'mirrorMargins' => true,
				'format' => 'Legal',
				'orientation' => 'L',
				// 'default_font_size' => 0,
				// 'default_font' => '',
			],
		]
	],
	'profundidadMax_llanta_cliente' => [
		'1' => 50,
	],
	'max_bodegas_llantas' => 3, // Cantidad bodegas a mostrar en el nodulo de llantas
	'agrupador_ejes' => [
		'1' => ['nombre' => 'SIMPLE 1', 'valor' => 2],
		'2' => ['nombre' => 'SIMPLE 2', 'valor' => 2],
		'3' => ['nombre' => 'DUAL 1', 'valor' => 4],
		'4' => ['nombre' => 'DUAL 2', 'valor' => 4],
		'5' => ['nombre' => 'TANDEM 1', 'valor' => 4],
		'6' => ['nombre' => 'TANDEM 2', 'valor' => 4],
		'7' => ['nombre' => 'TRIDEM 1', 'valor' => 4],
		'8' => ['nombre' => 'TRIDEM 2', 'valor' => 4],
	],
	// Documento soporte en el documento de la transacción del activo
	'documento_soporte_transaccion' => [
		'novedad'=>'Nro Novedad',
		'ot'=>'Nro Orden Trabajo'
	],
	'cantidad_caracteres_campo_tabla_propia' => 900,
	'cantidad_tolerancia_planeacion_masiva_tareas' => 10,	//Se usa en cargue informacion TAREAS SOLICITADAS A LOS ACTIVOS
	'cantidad_tolerancia_planeacion_tarea' => 5,	//Se usa en planeacion OT
	'oc_in_ot' => 0,	// 1 = SI, 0 = NO
	'obligatoriedad_novedad_tarea_manto' => 1,	// 1 = SI, 0 = NO. Se usa en solicitud tareas
	'estado_orden_compra_aprobada' => [2,7],
	'dias_anticipacion_fecha_inicio_tarea' => 8,
	'pestana_formulario_pnc' => [
		'1' => [ 
			'1' => 'INFORMACIÓN GENERAL',
			'2' => 'ENVÍO A GARANTÍA',
			'3' => 'PROVEEDOR',
			'4' => 'CIERRE',
		]
	],
	'criterio_calculo_defecto' => 1,
	'cargos_atiende_novedades' => [
		'1' => [],
	],
	'informacion_productos_formulario_pedidos' => [
		// 'Ref. Inteligente' => 'referencia_inteligente',
		'Nombre' => 'text',
		'Extensión' => 'extension',
		// 'Proveedor' => 'data_proveedor',
		'Código Barras' => 'codigo_barras'
	]
];