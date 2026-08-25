<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "fuec".
 *
 * @property int $id_fuec
 * @property string $codigo
 * @property int $id_empresa
 * @property int $id_contrato
 * @property int $id_activo
 * @property int $id_responsable
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_convenio
 * @property string $fecha_inicio_fuec
 * @property string $fecha_fin_fuec
 *
 * @property Activo $activo
 * @property Contrato $contrato
 * @property Convenio $convenio
 * @property Empresa $empresa
 * @property Empleado $responsable
 * @property FuecConductor[] $fuecConductors
 * @property FuecRuta[] $fuecRutas
 * @property HistorialFuec[] $historialFuecs
 */
class Fuec extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fuec';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empresa', 'id_contrato', 'id_activo', 'id_responsable', 'usuario_id', 'activate', 'id_convenio', 'fecha_inicio_fuec', 'fecha_fin_fuec'], 'required'],
            [['id_empresa', 'id_contrato', 'id_activo', 'id_responsable', 'usuario_id', 'activate', 'id_convenio'], 'integer'],
            [['fecha_creacion', 'fecha_inicio_fuec', 'fecha_fin_fuec'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
            [['id_contrato'], 'exist', 'skipOnError' => true, 'targetClass' => Contrato::className(), 'targetAttribute' => ['id_contrato' => 'id_contrato']],
            [['id_convenio'], 'exist', 'skipOnError' => true, 'targetClass' => Convenio::className(), 'targetAttribute' => ['id_convenio' => 'id_convenio']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['id_responsable'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_responsable' => 'id_empleado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_fuec' => 'Id Fuec',
            'codigo' => 'Consecutivo',
            'id_empresa' => 'Empresa',
            'id_contrato' => 'Contrato',
            'id_activo' => 'Vehículo',
            'id_responsable' => 'Responsable del FUEC',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_convenio' => 'Convenio',
            'fecha_inicio_fuec' => 'Fecha Inicio Fuec',
            'fecha_fin_fuec' => 'Fecha Fin Fuec',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContrato()
    {
        return $this->hasOne(Contrato::className(), ['id_contrato' => 'id_contrato']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getConvenio()
    {
        return $this->hasOne(Convenio::className(), ['id_convenio' => 'id_convenio']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResponsable()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_responsable']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuecConductors()
    {
        return $this->hasMany(FuecConductor::className(), ['id_fuec' => 'id_fuec']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuecRutas()
    {
        return $this->hasMany(FuecRuta::className(), ['id_fuec' => 'id_fuec']);
    }

	/**
    * @return \yii\db\ActiveQuery
    */
    public function getHistorialFuecs()
    {
       return $this->hasMany(HistorialFuec::className(), ['id_fuec' => 'id_fuec']);
    }

    /*
    ** Este metodo es para saber los documentos vencidos del activo del fuec
    */
    public function vencimiento_docs($id_activo,$fecha_inicial=null,$fecha_final){
        $cond='';
        if($fecha_inicial){
            $cond="AND doc.fecha_vencimiento BETWEEN CAST('$fecha_inicial' AS DATE) and CAST('$fecha_final' AS DATE)";
        }else{
            $cond="AND doc.fecha_vencimiento <= CURDATE()";
        }

        $query = "
        SELECT 
            `act`.`codigo` AS 'codigo_documento',
            UPPER(CONCAT(act.nombre)) AS `nombre`, 
                UPPER((CASE WHEN tipo = 2 THEN 'Tarjeta Operación' WHEN tipo = 3 THEN 'Revisión Tecnomécanica' WHEN tipo = 4 THEN 'Soat' WHEN tipo = 5 THEN 'Seguro Todo Riesgo' WHEN tipo = 6 THEN 'Seguro Contractual' WHEN tipo = 7 THEN 'Seguro Extracontractual' WHEN tipo = 9 THEN doc.descripcion
            END)) AS `documento`, 
            `doc`.`descripcion` AS `descripcion`, 
            `doc`.`fecha_vencimiento` AS `fecha_vencimiento`
        FROM `activo` `act` 
        INNER JOIN `documento` `doc` ON doc.id_activo = act.id_activo AND doc.activate = 1 AND doc.fecha_vencimiento IS NOT NULL AND tipo IN (1,2,3,4,5,6,7,9,0) $cond
        WHERE (`act`.`activate` = 1) AND (`act`.`id_version_pesv` = ".Yii::$app->user->identity->id_version_pesv.") AND act.id_activo=$id_activo
        ORDER BY `doc`.`fecha_vencimiento`
        LIMIT 1
        "; 
        $result = Yii::$app->db->createCommand($query)->queryAll();

        $array_datos = [];
        // foreach ($result as $value) {
        //     $array_datos[$value['documento']]['documento'] = $value['documento'];
        //     $array_datos[$value['documento']]['descripcion'] = $value['descripcion'];
        //     $array_datos[$value['documento']]['fecha_vencimiento'] = $value['fecha_vencimiento'];
        // }

        foreach ($result as $value) {
            $array_datos['documento'] = $value['documento'];
            $array_datos['fecha_vencimiento'] = $value['fecha_vencimiento'];
        }
        // echo "<pre>";print_r($query);die;

        return $array_datos;      
    }


    /*
    ** Este metodo es para saber si ya existe un fuec para ese activo con el mismo contrato y las mismas rutas
    */
    public function fuec_existente($fuec, $rutas){

        $query = "
        SELECT 
            *
        FROM fuec
        INNER JOIN fuec_ruta on fuec_ruta.id_fuec=fuec.id_fuec and fuec_ruta.activate=1
        WHERE fuec.id_activo=$fuec->id_activo AND fuec.id_contrato=$fuec->id_contrato AND fuec.id_responsable=$fuec->id_responsable AND fuec.id_convenio=$fuec->id_convenio AND fuec.id_fuec<> $fuec->id_fuec -- Esta última sentencia es para que no se tenga en cuenta el mismo
        ORDER BY fuec.fecha_creacion DESC
        "; 
        $result = Yii::$app->db->createCommand($query)->queryAll();

        //Validar si el fuec encontrado tiene las mismas rutas del fuec actual
        
        $array_rutas_existentes = [];
        $fechas_finales = [];
        foreach ($result as $value) {
            $fechas_finales[][$value['id_fuec']]=date("d-m-Y",strtotime($value['fecha_fin_fuec']. "+ 1 days"));
            $array_rutas_existentes[$value['id_fuec']][$value['id_fuec_ruta']]['id_ciudad_origen'] = $value['id_ciudad_origen'];
            $array_rutas_existentes[$value['id_fuec']][$value['id_fuec_ruta']]['id_ciudad_destino'] = $value['id_ciudad_destino'];
        }

        $cant_rutas_fuec_existente=0;
        $cant_rutas_fuec_nuevo=0;

        $cant_rutas_coincidentes=0;

        foreach ($rutas as $key1 => $value1) {
            $cant_rutas_fuec_nuevo++;
            //validar que las rutas del fuec 
            foreach ($array_rutas_existentes as $key => $value) {
                $cant_rutas_fuec_existente++;

                foreach ($value as $id_ruta => $datos_ruta) {
                    if($datos_ruta['id_ciudad_origen']==$value1['origen'] && $datos_ruta['id_ciudad_destino']==$value1['destino']){
                        $cant_rutas_coincidentes++;
                    }
                }
            }
        }

        if($cant_rutas_fuec_existente==$cant_rutas_fuec_nuevo && $cant_rutas_fuec_nuevo==$cant_rutas_coincidentes){
            return $fechas_finales;
        }else{
            return '';
        }   
    }
}