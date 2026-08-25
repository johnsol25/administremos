<?php

namespace app\models;
use app\controllers\FuncionesController; 

use Yii;

/**
 * This is the model class for table "indicador_desempeno".
 *
 * @property int $id_indicador_desempeno
 * @property int $id_empleado
 * @property int $id_variable_control
 * @property string $valor_var_programacion
 * @property string $valor_var_ejecucion
 * @property string $fecha_programacion
 * @property string $fecha_fin_programacion
 * @property string $fecha_ejecucion
 * @property string $fecha_fin_ejecucion
 * @property int $usuario_id
 * @property int $activate
 * @property string $fecha_creacion
 *
 * @property Empleado $empleado
 * @property VariableControl $variableControl
 */
class IndicadorDesempeno extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'indicador_desempeno';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado', 'id_variable_control', 'valor_var_programacion', 'valor_var_ejecucion', 'fecha_programacion','fecha_fin_programacion', 'fecha_ejecucion','fecha_fin_ejecucion', 'usuario_id', 'activate', 'fecha_creacion'], 'required'],
            [['id_empleado', 'id_variable_control', 'usuario_id', 'activate'], 'integer'],
            [['valor_var_programacion'], 'number'], 
            [['valor_var_ejecucion'], 'number'], 
            [['fecha_programacion', 'fecha_ejecucion', 'fecha_creacion'], 'safe'],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_variable_control'], 'exist', 'skipOnError' => true, 'targetClass' => VariableControl::className(), 'targetAttribute' => ['id_variable_control' => 'id_variable_control']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_indicador_desempeno' => 'Id Indicador Desempeño',
            'id_empleado' => 'Empleado',
            'id_variable_control' => 'Variable de Control',
            'valor_var_programacion' => 'Valor Var. Programación',
            'valor_var_ejecucion' => 'Valor Var. Ejecución',
            'fecha_programacion' => 'Fecha Programación',
            'fecha_fin_programacion' => 'Fecha Fin de programacion',
            'fecha_ejecucion' => 'Fecha Ejecución',
            'fecha_fin_ejecucion' => 'Fecha Fin de ejecución',
            'usuario_id' => 'Usuario Creador',
            'activate' => 'Estado',
            'fecha_creacion' => 'Fecha Creación',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVariableControl()
    {
        return $this->hasOne(VariableControl::className(), ['id_variable_control' => 'id_variable_control']);
    }

    
    /*
    ** Este metodo para consultar la información del empleado respecto a su indicador de desempeno
    ** Retorna array con info empleado
    */
    public function datos_empleado($id_empleado,$periodo_anual=null,$mes=null){
        if(!$id_empleado)
            return [];
        // echo "<pre>";print_r($id_empleado);die;
        //Consulta para obtener los datos del empleado
        $query = "
            SELECT
              *
            FROM temp_indicador_desempeno
            WHERE id_empleado_evaluar = ".$id_empleado." AND ano_programacion = $periodo_anual AND mes_programacion = $mes
		";
		// echo"<pre>".$query;die;
        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_datos = [];

        $array_datos['empleado']['foto'] = $result[0]['foto_empleado'];
        $array_datos['empleado']['nombre'] = $result[0]['nombre_empleado'];
        $array_datos['empleado']['codigo'] = $result[0]['codigo_empleado'];
        $array_datos['empleado']['cedula'] = $result[0]['cedula_empleado'];
        $array_datos['empleado']['contratado'] = $result[0]['contratado_empleado'];
        $array_datos['empleado']['fecha_ingreso'] = $result[0]['fecha_ingreso_empleado'];
        $array_datos['empleado']['fecha_retiro'] = $result[0]['fecha_retiro_empleado'];
        $array_datos['empleado']['antiguedad'] = $result[0]['antiguedad_empleado'];
        $array_datos['empleado']['fecha_nacimiento'] = $result[0]['fecha_nacimiento'];
        $array_datos['empleado']['edad'] = $result[0]['edad_empleado'];
        $array_datos['empleado']['cargo'] = $result[0]['cargo_empleado'];
        $array_datos['empleado']['bono_activo'] = $result[0]['bono_activo_empleado'];
        $array_datos['empleado']['valor_atributo'] = $result[0]['valor_atributo_empleado'];

        foreach ($result as $value) {
            //Datos referentes a la variable de control que se programa y ejecuta
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['prog-ejec']['variable_control'] = $value['variable_control'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['prog-ejec']['valor_prog_final'] = $value['valor_prog_final'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['prog-ejec']['valor_ejec_final'] = $value['valor_ejec_final'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['prog-ejec']['porc_var_total'] = $value['porc_var_total'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['prog-ejec']['clasificacion_var'] = $value['clasificacion_var'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['prog-ejec']['color_clasificacion_var'] = $value['color_clasificacion_var'];

            //Datos referentes al bono
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['Bono']['bono_inicial'] = $value['bono_inicial'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['Bono']['bono_final'] = $value['bono_final'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['Bono']['porc_bono'] = $value['porc_bono'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['Bono']['porc_bono_nov_excluidas'] = $value['porc_bono_nov_excluidas'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['Bono']['clasificacion_bono'] = $value['clasificacion_bono'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['Bono']['color_clasificacion_bono'] = $value['color_clasificacion_bono'];

            //Datos referentes a la calificación final y posición de la persona
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['calificacion'] = $value['calificacion'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['clasificacion_calificacion'] = $value['clasificacion_calificacion'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['color_clasificacion_calificacion'] = $value['color_clasificacion_calificacion'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['posicion_global'] = $value['posicion_global'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['posicion_grupal'] = $value['posicion_grupal'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['prom_padrino'] = $value['prom_padrino'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['grupo_padrino'] = $value['grupo_padrino'];
            $array_datos['resultado_mensual'][$value['ano_programacion']][$value['mes_programacion']]['nombre_padrino'] = $value['nombre_padrino'];

        }

        return $array_datos;      
    }

    /*
    ** Este metodo para consultar la información del empleado respecto a su indicador de desempeno
    ** Retorna array con info empleado
    */
    public function datos_ahijados($id_padrino,$periodo_anual,$mes){
        if(!$id_padrino)
            return [];

        //Consulta para obtener los datos del empleado
        $query = "
             SELECT
                empleado.id_empleado
				, (
					SELECT COUNT(id_empleado_evaluar)
					FROM temp_indicador_desempeno
					WHERE id_empleado_evaluar = empleado.id_empleado 
					AND ano_programacion = $periodo_anual 
					AND mes_programacion = $mes
					AND temp_indicador_desempeno.id_empleado_evaluar = padrino.id_empleado
					AND temp_indicador_desempeno.grupo_padrino = padrino.grupo_padrino
				) AS asociaciones
            FROM(
                SELECT
                    historial_padrino_empleado.id_empleado AS id_empleado, 
                    historial_padrino_empleado.id_padrino AS grupo_padrino, 
                    historial_padrino_empleado.fecha_creacion as fecha_creacion,
                    CASE WHEN fecha_inactivacion
                        THEN (date_add(fecha_inactivacion, INTERVAL -1 DAY))
                        ELSE CURRENT_DATE
                    END as fecha_inactivacion
                FROM historial_padrino_empleado 
                INNER JOIN empleado AS padrino ON padrino.id_empleado = historial_padrino_empleado.id_padrino
				WHERE historial_padrino_empleado.activate = 1
                GROUP BY id_historial_padrino_empleado, historial_padrino_empleado.id_empleado, historial_padrino_empleado.id_padrino
            ) AS padrino 
            INNER JOIN empleado ON padrino.id_empleado = empleado.id_empleado 
            WHERE padrino.grupo_padrino= ".$id_padrino." 
			AND CAST('$periodo_anual-$mes-28' AS date) BETWEEN CAST(padrino.fecha_creacion AS date) AND CAST(padrino.fecha_inactivacion AS date)
			";
        // echo"<pre>".$query;die;
        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_datos = [];
        foreach($result as $value){
			if($value['asociaciones']>0){
				$array_datos[$value['id_empleado']]=(new IndicadorDesempeno)->datos_empleado($value['id_empleado'],$periodo_anual,$mes);
			}
		}

		// Validar que usuario este asignado como padrino
		$query = "SELECT count(id_empleado) AS asociaciones FROM empleado WHERE id_padrino = ".Yii::$app->user->identity->empleado_id;
		$padrino = Yii::$app->db->createCommand($query)->queryOne();
		if($padrino['asociaciones']>0 && count($array_datos)==0){
			$array_datos[0] = null;
		}

        // echo "<pre>";print_r($array_datos);die;
        return $array_datos;
    }

    /*
    ** Este metodo para consultar el detalle de programacion y ejecucion de empleado
    */
    public function detalle_mensual_desempeno($id_empleado,$fecha_inicio,$fecha_fin){
        if(!$fecha_inicio || !$fecha_fin || !$id_empleado)
            return [];
        //Consulta para obtener los datos del empleado
        $query = "
            SELECT
                variable_control,
                SUM(valor_var_programacion) AS programacion,
                SUM(valor_var_ejecucion) AS ejecucion,
                TRUNCATE(SUM(valor_var_ejecucion)*100/SUM(valor_var_programacion),2) AS porc_cump
            from detalle_indicador_desempeno
            where id_empleado_evaluar=".$id_empleado." 
            AND cast(fecha_programacion as date) between ".$fecha_inicio." AND ".$fecha_fin;
        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_datos = [];
        foreach ($result as $value) {
            $array_datos['programacion'] = $value['programacion'];
            $array_datos['ejecucion'] = $value['ejecucion'];
            $array_datos['porc_cump'] = $value['porc_cump'];
        }
        return $array_datos;      
    }

    /*
    ** Este metodo para consultar el total de novedades diarias y mensuales de empleado en un periodo de tiempo
    */
    public function total_novedades($id_empleado,$periodo_anual){
        if(!$id_empleado)
            return [];
        $query = "
            SELECT
                ano_programacion,
                mes_programacion,
                dia_programacion,
                count(id_novedad) AS nov_dia
                -- sum(count(id_novedad))
            FROM
            detalle_indicador_desempeno
            where id_empleado_evaluar=".$id_empleado." 
            and id_novedad IS NOT NULL 
            and ano_programacion=".$periodo_anual." 
            group by mes_programacion,ano_programacion,dia_programacion"
        ; //echo"<pre>".$query;

        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_datos = [];
        foreach ($result as $value) {
            $array_datos['TOTALES'][$value['ano_programacion']][$value['mes_programacion']][$value['dia_programacion']] = $value['nov_dia'];
        }

        $query = "
            SELECT
                conteo_diario.ano_programacion AS ano_programacion,
                conteo_diario.mes_programacion AS mes_programacion,
                sum(conteo_diario.nov_dia) AS nov_mes
            FROM(
                SELECT
                    ano_programacion,
                    mes_programacion,
                    dia_programacion,
                    count(id_novedad) AS nov_dia
                    -- sum(count(id_novedad))
                FROM
                detalle_indicador_desempeno
                where id_empleado_evaluar=".$id_empleado." 
                and id_novedad IS NOT NULL 
                and ano_programacion=".$periodo_anual."
                group by mes_programacion,ano_programacion,dia_programacion
            )AS conteo_diario
            group by conteo_diario.ano_programacion, conteo_diario.mes_programacion"
            ; //echo"<pre>".$query;
        
        $result = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($result as $value) {
            $array_datos['TOTALES'][$value['ano_programacion']][$value['mes_programacion']]['cant_nov'] = $value['nov_mes'];
        }

        $query="
            SELECT
            conteo_diario.ano_programacion AS ano_programacion,
                conteo_diario.dia_programacion AS dia_programacion,
                sum(conteo_diario.nov_dia) AS nov_dia
            FROM(
                SELECT
                  ano_programacion,
                  mes_programacion,
                  dia_programacion,
                  count(id_novedad) AS nov_dia
                  -- sum(count(id_novedad))
                FROM
                detalle_indicador_desempeno
                where id_empleado_evaluar=".$id_empleado." 
                and id_novedad IS NOT NULL 
                and ano_programacion=".$periodo_anual."
                group by mes_programacion,ano_programacion,dia_programacion
            )AS conteo_diario
            group by conteo_diario.ano_programacion, conteo_diario.dia_programacion"
        ; //echo"<pre>".$query;

        $result = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($result as $value) {
            $array_datos['TOTALES'][$value['ano_programacion']]['dia'][$value['dia_programacion']]= $value['nov_dia'];
        }
        // echo "<pre>";print_r($array_datos);die;
        return $array_datos; 
    }

    /*
    ** Este metodo para consultar el detalle de novedades de empleado en un periodo de tiempo
    */
    public function detalle_novedades($id_empleado,$periodo_anual,$mes_novedad=null,$id_novedad=null){
        if(!$id_empleado)
            return [];

        $cond='';
        if($mes_novedad){
            $cond="AND mes_programacion= ".$mes_novedad;
        }
        if($id_novedad){
            $cond="AND id_tipo_novedad= ".$id_novedad;
        }

        $query = "
        SELECT
            id_novedad,
            nombre_empleado,
            novedad,
            def_novedad,
            explicacion_novedad_empleado,
            fecha_inicio_novedad,
            fecha_fin_novedad,
            valor_desincentivo,
            valor_descontado
        FROM detalle_indicador_desempeno
        WHERE id_empleado_evaluar=".$id_empleado."  
        AND id_novedad IS NOT NULL 
        AND ano_programacion=".$periodo_anual." ".$cond." group by id_novedad"; 

        // echo"<pre>";print_r($cond);die;
        // echo"<pre>".$query;die;

        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_datos = [];
        foreach ($result as $value) {
            $array_datos[$value['id_novedad']]['id_novedad'] = $value['id_novedad'];
            $array_datos[$value['id_novedad']]['nombre_empleado'] = $value['nombre_empleado'];
            $array_datos[$value['id_novedad']]['novedad'] = $value['novedad'];
            $array_datos[$value['id_novedad']]['def_novedad'] = $value['def_novedad'];
            $array_datos[$value['id_novedad']]['explicacion_novedad_empleado'] = $value['explicacion_novedad_empleado'];
            $array_datos[$value['id_novedad']]['fecha_inicio_novedad'] = $value['fecha_inicio_novedad'];
            $array_datos[$value['id_novedad']]['fecha_fin_novedad'] = $value['fecha_fin_novedad'];
            $array_datos[$value['id_novedad']]['valor_desincentivo'] = $value['valor_desincentivo']."%";
            $array_datos[$value['id_novedad']]['valor_descontado'] = '$'.$value['valor_descontado'];
        }

        
        // echo "<pre>";print_r($array_datos);die;
        return $array_datos; 
    }

    /*
    ** Este metodo es para saber la calificacion total de la persona 
    */
    public function calificacion_total($id_empleado, $periodo_anual){
        //Consulta para obtener la calificacion total
        $consulta = "
			SELECT AVG(calificacion) as calificacion
			FROM temp_indicador_desempeno
			WHERE id_empleado_evaluar = $id_empleado AND ano_programacion = $periodo_anual
        "; // echo"<pre>".$consulta;die;

        $result = Yii::$app->db->createCommand($consulta)->queryAll();

        //Consulta para obtener la clasificacion de la calificacion
        $consulta_1 = "
			SELECT nombre as clasificacion,codigo_color FROM clasificacion_desempeno 
			where ".$result[0]['calificacion']." between val_minimo and val_maximo and clasificacion='Bono'
        "; 

        $result_1 = Yii::$app->db->createCommand($consulta_1)->queryAll();
        $array_datos = [];
        $array_datos['calificacion_total'] = round($result[0]['calificacion'],2)."%";
        $array_datos['clasificacion_total'] = $result_1[0]['clasificacion'];
        $array_datos['color_clasificacion_total'] = $result_1[0]['codigo_color'];

        return $array_datos;      
    }

    /*
    ** Este metodo es para saber los meses y años que hay en los registros de indicador desempeno
    */
    public function periodos($id_empleado=NULL){
        //Consulta para obtener los meses y años
        $cond='';
        if($id_empleado){
            // $cond='where grupo_padrino='.$id_empleado;
        }
        $query = "
        SELECT
          mes_programacion AS meses,
          ano_programacion AS periodos_anuales
        FROM temp_indicador_desempeno
        $cond
        GROUP BY meses, periodos_anuales

        "; // echo"<pre>".$query;die;
        $objetos= new FuncionesController();
        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_datos = [];
        foreach ($result as $value) {
            $array_datos['meses'][$value['meses']] = $objetos->nombreMes($value['meses']);
            $array_datos['periodos_anuales'][$value['periodos_anuales']] = $value['periodos_anuales'];
        }

        // echo "<pre>";print_r($array_datos);die;
        return $array_datos;      
    }

    /*
    ** Este metodo es para saber los meses y años que hay disponibles para una persona
    */
    public function periodos_empleado($id_empleado){
        //Consulta para obtener los meses y años
        $query = "
			SELECT ano_programacion, mes_programacion 
			FROM temp_indicador_desempeno
			WHERE id_empleado_evaluar=$id_empleado
        "; 
        $objetos= new FuncionesController();
        $result = Yii::$app->db->createCommand($query)->queryAll();

        $array_datos = [];
        foreach ($result as $value) {
            $array_datos[$value['ano_programacion']][$value['mes_programacion']] = $objetos->nombreMes($value['mes_programacion']);
        }

        // echo "<pre>";print_r($array_datos);die;
        return $array_datos;      
    }
}
