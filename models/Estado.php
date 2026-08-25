<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "estado".
 *
 * @property int $id_estado
 * @property string $codigo
 * @property string $nombre
 * @property int $ponderacion 
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $default_system 
 * @property int $id_empresa 
 * @property string $color_identificador 
 *
 * @property EmpleadoEstado[] $empleadoEstados
 * @property Empleado[] $empleados
 * @property OrdenTrabajoEstado[] $ordenTrabajoEstados
 * @property SolicitudTrabajoEstado[] $solicitudTrabajoEstados
 * @property SolicitudTrabajo[] $solicitudTrabajos
 * @property TareaEjecucion[] $tareaEjecucions
 * @property TareaEstado[] $tareaEstados
 */
class Estado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'estado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'id_empresa', 'color_identificador'], 'required'],
            [['ponderacion', 'usuario_id', 'activate', 'default_system', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
			[['color_identificador'], 'string', 'max' => 7], 
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_estado' => 'Id Estado',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
			'ponderacion' => 'Ponderación(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
		    'default_system' => 'Default System', 
			'id_empresa' => 'Id Empresa', 
			'color_identificador' => 'Color Identificador', 
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoEstados()
    {
        return $this->hasMany(EmpleadoEstado::className(), ['id_estado' => 'id_estado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_empleado' => 'id_empleado'])->viaTable('empleado_estado', ['id_estado' => 'id_estado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajoEstados()
    {
        return $this->hasMany(OrdenTrabajoEstado::className(), ['id_estado' => 'id_estado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudTrabajoEstados()
    {
        return $this->hasMany(SolicitudTrabajoEstado::className(), ['id_estado' => 'id_estado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudTrabajos()
    {
        return $this->hasMany(SolicitudTrabajo::className(), ['id_solicitud_trabajo' => 'id_solicitud_trabajo'])->viaTable('solicitud_trabajo_estado', ['id_estado' => 'id_estado']);
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getTareaEjecucions()
	{
		return $this->hasMany(TareaEjecucion::className(), ['id_estado' => 'id_estado']);
	}


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaEstados()
    {
        return $this->hasMany(TareaEstado::className(), ['id_estado' => 'id_estado']);
    }
}
