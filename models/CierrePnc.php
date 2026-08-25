<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cierre_pnc".
 *
 * @property int $id_cierre_pnc
 * @property int $id_pnc_tarea
 * @property string $fecha_cierre_garantia
 * @property int $id_disposicion_final_no_garantia
 * @property int $id_estado_evento
 * @property string $motivo_cierre_garantia
 * @property int $id_empleado_cierra_garantia
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $usuario_id_actualizacion
 * @property string $fecha_actualizacion
 * @property int $activate
 *
 * @property Empleado $empleadoCierraGarantia
 * @property PncTarea $pncTarea
 * @property Usuario $usuarioIdActualizacion
 * @property Usuario $usuario
 * @property SoporteCierrePnc[] $soporteCierrePncs
 */
class CierrePnc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cierre_pnc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pnc_tarea', 'usuario_id', 'activate'], 'required'],
            [['id_pnc_tarea', 'id_disposicion_final_no_garantia', 'id_estado_evento', 'id_empleado_cierra_garantia', 'usuario_id', 'usuario_id_actualizacion', 'activate'], 'integer'],
            [['fecha_cierre_garantia', 'fecha_creacion', 'fecha_actualizacion'], 'safe'],
            [['motivo_cierre_garantia'], 'string'],
            [['id_empleado_cierra_garantia'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado_cierra_garantia' => 'id_empleado']],
            [['id_pnc_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => PncTarea::className(), 'targetAttribute' => ['id_pnc_tarea' => 'id_pnc_tarea']],
            [['usuario_id_actualizacion'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::className(), 'targetAttribute' => ['usuario_id_actualizacion' => 'id']],
            [['usuario_id'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::className(), 'targetAttribute' => ['usuario_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cierre_pnc' => 'Id Cierre Pnc',
            'id_pnc_tarea' => 'Id Pnc Tarea',
            'fecha_cierre_garantia' => 'Fecha Cierre Garantía',
            'id_disposicion_final_no_garantia' => 'Disposición final producto sin garantía',
            'id_estado_evento' => 'Estado Evento',
            'motivo_cierre_garantia' => 'Motivo Cierre Garantía',
            'id_empleado_cierra_garantia' => 'Empleado Cierra Garantía',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'usuario_id_actualizacion' => 'Usuario Id Actualización',
            'fecha_actualizacion' => 'Fecha Actualización',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoCierraGarantia()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado_cierra_garantia']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPncTarea()
    {
        return $this->hasOne(PncTarea::className(), ['id_pnc_tarea' => 'id_pnc_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsuarioIdActualizacion()
    {
        return $this->hasOne(Usuario::className(), ['id' => 'usuario_id_actualizacion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Usuario::className(), ['id' => 'usuario_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSoporteCierrePncs()
    {
        return $this->hasMany(SoporteCierrePnc::className(), ['id_cierre_pnc' => 'id_cierre_pnc']);
    }
}
