<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class encuesta extends ActiveRecord{

	public static function getDb(){
		return Yii::$app->db;
	}

	public static function tableName(){
		return 'encuesta';
	}

    public function listaPreguntasEncuesta(){
    	$query = "
			SELECT info_campos.id_campo,
			CASE WHEN info_campos.tipo_campo IN ('radio', 'checkbox') AND info_campos.valor IS NULL THEN 'indefinido'
			ELSE info_campos.tipo_campo  END AS tipo_campo, 
			info_campos.label, info_campos.nombre,
			CASE WHEN info_campos.valor IS NOT NULL THEN GROUP_CONCAT(info_campos.valor,'||',info_campos.texto ORDER BY info_campos.texto SEPARATOR '<|>') 
			ELSE '' END AS items,
			info_campos.obligatorio, info_campos.cell_bootstrap, info_campos.salto, info_campos.texto_ayuda, info_campos.visible, info_campos.texto_ayuda_opcion
			FROM (
			  SELECT 
			  cam.id_campo, cam.tipo_campo, cam.label, cam.nombre, opc.id_opcion AS valor, opc.nombre AS texto, ele_men_cam.obligatorio, ele_men_cam.salto, 
			  coalesce(ele_men_cam.cell_bootstrap,6) AS cell_bootstrap, ele_men_cam.orden, cam.texto_ayuda, ele_men_cam.visible, opc.texto_ayuda AS texto_ayuda_opcion
			  FROM elemento_menu AS ele_menu 
			  INNER JOIN elemento_menu_campo AS ele_men_cam ON ele_menu.id_elemento = ele_men_cam.id_elemento
			  INNER JOIN campo AS cam ON ele_men_cam.id_campo = cam.id_campo AND cam.activate = 1
			  LEFT JOIN campo_opcion AS opc_cam ON opc_cam.id_campo = cam.id_campo
			  LEFT JOIN opcion AS opc ON opc.id_opcion = opc_cam.id_opcion AND opc.activate = 1
			  WHERE ele_menu.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." 
			  	AND ele_menu.id_empresa = ".Yii::$app->user->identity->id_empresa." 
			  	AND ele_menu.id_tipo_empresa = ".Yii::$app->user->identity->id_tipo_empresa." AND ele_menu.url = 'encuesta'
			  ORDER BY ele_men_cam.orden ASC
			) AS info_campos
			GROUP BY 1,2,3,4,6
			ORDER BY info_campos.orden ASC
    	";
    	$array_lista_preguntas = [];$i=0;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		foreach ($result as $key => $value) {
			foreach ($value as $key => $campo) {
				$array_items = [];
				if(strpos($campo, '||') !== false){
					$datos = explode('<|>', $campo);
					foreach ($datos as $value_item) {
						$item = explode("||", $value_item);
						$array_items[$item[0]] = $item[1];
					}
					$dato_campo = $array_items;
				}
				else
					$dato_campo = $campo;

				$array_lista_preguntas[$i][$key] = $dato_campo;
			}
			$i++;
		}
		//echo "<pre>";print_r($array_lista_preguntas);
		return $array_lista_preguntas;
    }

	public function descargaEncuesta(){
    	$datos_columnas = [
	    				'em.nombre AS empresa' => 'Empresa', 
	    				'ce.descripcion AS descripcion' => 'Descripcion encuesta', 
	    				'en.id_encuesta AS id_encuesta' => 'Id encuesta',
						'en.fecha_creacion AS fecha_creacion' => 'Fecha encuesta',
	    				'en.identificacion AS identificacion' => 'identificación',
	    				'en.lugar_expedicion AS lugar_expedicion' => 'Lugar expedicion', 
	    				'ge.nombre AS genero' => 'Genero', 
	    				'en.fecha_nacimiento AS fecha_nacimiento'=>'Fecha nacimiento',
	    				'TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) AS edad' => 'Edad',
						'en.primer_nombre AS primer_nombre'=>'Primer nombre',
	    				'en.segundo_nombre AS segundo_nombre' => 'Segundo nombre', 
	    				'en.primer_apellido AS primer_apellido' => 'Primer apellido', 
	    				'en.segundo_apellido AS segundo_apellido' => 'Segundo apellido', 
	    				'en.correo_electronico AS correo_electronico' => 'Correo electronico', 
	    				'cl.nombre AS id_categoria' => 'categoria licencia', 
	    				'en.fecha_validez_licencia AS fecha_validez_licencia' => 'Fecha validez licencia',
						'ca.label AS campo' => 'Campo', 
	    				'(CASE WHEN op.texto IS NOT NULL THEN op.texto ELSE re.valor END) AS respuesta' => 'Respuesta',
    			   ];

		foreach ($datos_columnas as $key => $value) {
			$columns_query[] =  $key;
			$columns[] = explode(' AS ', $key)[1];
			$headers[explode(' AS ', $key)[1]] =  $value;
		}

    	$query = "
	    	SELECT ".implode(", ", $columns)." FROM (
				SELECT 
					".implode(", ", $columns_query)."
				FROM empresa AS em
				INNER JOIN configuracion_encuesta as ce ON ce.id_empresa = em.id_empresa AND ce.estado = 1
				INNER JOIN encuesta as en ON en.id_empresa = ce.id_empresa AND en.id_configuracion_encuesta = ce.id_configuracion_encuesta AND en.estado = 1
				INNER JOIN categoria_licencia AS cl ON cl.id_categoria_licencia = en.id_categoria_licencia
				INNER JOIN genero AS ge ON ge.id_genero = en.genero
				INNER JOIN resultado_encuesta AS re ON re.id_encuesta = en.id_encuesta
				INNER JOIN campo AS ca ON ca.id_campo = re.id_campo
				LEFT JOIN opcion AS op ON FIND_IN_SET(op.id_opcion,re.valor)
				WHERE em.id_empresa = ".Yii::$app->user->identity->id_empresa." AND em.estado = 1
			) AS A
		";//exit("<pre>".$query);
		$result = Yii::$app->db->createCommand($query)->queryAll();
		return $result = array('datos' => $result, 'headers' => $headers, 'columns' => $columns);
	}    

    public function descargaConsolidado(){

    	$datos_columnas = [
	    				'empresa.nombre AS empresa' => 'Empresa', 
	    				'empresa.descripcion AS descripcion' => 'Descripcion encuesta', 
	    				'respuestas.pregunta AS pregunta' => 'Pregunta',
	    				'respuestas.valor AS respuesta' => 'Respuesta', 
	    				'respuestas.cantidad AS cantidad' => 'Cantidad', 
    			   ];

		foreach ($datos_columnas as $key => $value) {
			$columns_query[] =  $key;
			$columns[] = explode(' AS ', $key)[1];
			$headers[explode(' AS ', $key)[1]] =  $value;
		}

		$query = "
			SELECT ".implode(", ", $columns)." FROM (
				SELECT
					".implode(", ", $columns_query)."
				FROM (
					/*Consolidado del campo edad*/
					SELECT 
					    en.id_empresa, 
					    en.id_configuracion_encuesta, 
					    'text' AS tipo_campo,
					    'edad' AS id_campo,
					    'edad' AS campo,
					    'Edad' AS pregunta,
					    CASE WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 0 AND 17 THEN \"Menor de 18\"
					         WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 18 AND 25 THEN \"18-25\"
					         WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 26 AND 35 THEN \"26-35\"
					         WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 36 AND 45 THEN \"36-45\"
					         WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 46 AND 55 THEN \"46-55\"
					         WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 55 AND 100 THEN \"Mayor de 55\"
					    END AS valor,
					    count(
					      CASE WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 0 AND 17 THEN \"Menor de 18\"
					           WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 18 AND 25 THEN \"18-25\"
					           WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 26 AND 35 THEN \"26-35\"
					           WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 36 AND 45 THEN \"36-45\"
					           WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 46 AND 55 THEN \"46-55\"
					           WHEN TIMESTAMPDIFF(YEAR, en.fecha_nacimiento, CURDATE()) BETWEEN 55 AND 100 THEN \"Mayor de 55\"
					      END 
					    ) AS cantidad      
					FROM encuesta AS en
					WHERE en.id_empresa = ".Yii::$app->user->identity->id_empresa." AND en.estado = 1
					GROUP BY 1,2,3,4,5,6,7
				    UNION
					/*Consolidado del campo licencia de conducción*/
				    SELECT 
				      en.id_empresa, 
				      en.id_configuracion_encuesta, 
				      'text' AS tipo_campo,
				      'categoria_licencia' AS id_campo,
				      'categoria_licencia' AS campo,
				      'Categoria licencia' AS pregunta,
				      cl.nombre AS valor,
				      COUNT(en.id_categoria_licencia) AS cantidad
				    FROM encuesta AS en 
				    INNER JOIN categoria_licencia AS cl ON cl.id_categoria_licencia = en.id_categoria_licencia
				    WHERE en.id_empresa = ".Yii::$app->user->identity->id_empresa." AND en.estado = 1
				    GROUP BY 1,2,3,4,5,6,7
				    UNION
				    /*Consolidado de los campos que no son checkbox*/
				    SELECT 
				      re.id_empresa,
				      re.id_configuracion_encuesta,
				      ca.tipo_campo,
				      re.id_campo,
				      ca.nombre AS campo,
				      ca.label AS pregunta,      
				      CASE WHEN op.texto IS NULL THEN re.valor ELSE op.texto END AS valor,
				      COUNT(re.valor) AS cantidad
				    FROM resultado_encuesta AS re 
				    INNER JOIN encuesta AS en ON en.id_encuesta = re.id_encuesta AND en.estado = 1
				    INNER JOIN campo AS ca ON ca.id_campo = re.id_campo AND ca.tipo_campo <> 'checkbox'
				    LEFT JOIN opcion AS op ON op.id_opcion = re.valor
				    WHERE re.id_empresa = ".Yii::$app->user->identity->id_empresa."
				    GROUP BY 1,2,3,4,5,6,7
				    UNION
				    /*Consolidado de los campos que son checkbox*/
				    SELECT 
				      re.id_empresa,
				      re.id_configuracion_encuesta,
				      ca.tipo_campo,
				      re.id_campo,
				      ca.nombre AS campo,
				      ca.label AS pregunta,   
				      items.texto AS valor,
				      COUNT(re.valor) AS cantidad
				    FROM resultado_encuesta AS re 
				    INNER JOIN encuesta AS en ON en.id_encuesta = re.id_encuesta AND en.estado = 1
				    INNER JOIN campo AS ca ON ca.id_campo = re.id_campo AND ca.tipo_campo = 'checkbox'
				    INNER JOIN (
				     	select valor, texto from opcion 
				    ) AS items ON items.valor IN (re.valor)
				    WHERE re.id_empresa = ".Yii::$app->user->identity->id_empresa."
				    GROUP BY 1,2,3,4,5,6,7
				) AS respuestas
				INNER JOIN
				(
			        SELECT 
			        em.id_empresa, em.nombre, ce.id_configuracion_encuesta, ce.descripcion
			        FROM empresa AS em
			        INNER JOIN configuracion_encuesta as ce ON em.id_empresa = ce.id_empresa AND ce.id_empresa = em.id_empresa AND ce.estado = 1
			        WHERE em.id_empresa = ".Yii::$app->user->identity->id_empresa."
				) AS empresa
				ON respuestas.id_empresa = empresa.id_empresa AND respuestas.id_configuracion_encuesta = empresa.id_configuracion_encuesta
			) AS final
		";//exit("<pre>".$query);
		$result = Yii::$app->db->createCommand($query)->queryAll();//echo "<pre>";print_r($result);die;
		return $result = array('datos' => $result, 'headers' => $headers, 'columns' => $columns);
    }

    public function estadisticasEncuesta(){
	    $query = "
			SELECT cantidad_encuestas, count(en.id_encuesta) AS realizadas 
			FROM configuracion_encuesta AS ce 
			INNER JOIN encuesta AS en ON en.id_empresa = ce.id_empresa AND en.id_configuracion_encuesta = ce.id_configuracion_encuesta AND en.estado = 1
			WHERE ce.id_empresa = ".Yii::$app->user->identity->id_empresa." AND ce.estado = 1
			GROUP BY 1
		";
		return $result = Yii::$app->db->createCommand($query)->queryAll();
    }

    public function ciudades_encuesta(){
		$query = "
			SELECT de.id_departamento, de.nombre AS departamento, ci.id_ciudad, ci.nombre AS ciudad
			FROM departamento AS de
			INNER JOIN ciudad AS ci ON ci.id_departamento = de.id_departamento AND ci.activate = 1
			WHERE de.activate = 1
			ORDER BY 2, 4			
    	";
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_ciudades = [];
		foreach ($result as  $value) {
			$array_ciudades[$value['departamento']][$value['id_ciudad']] = $value['ciudad'];
		}
		return $array_ciudades;
    }
}