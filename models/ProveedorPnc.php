<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "proveedor_pnc".
 *
 * @property int $id_proveedor_pnc
 * @property int $id_pnc_tarea
 * @property string $fecha_respuesta_proveedor
 * @property string $respuesta_garantia_proveedor
 * @property int $id_tipo_garantia
 * @property string $motivo_aceptacion_rechazo_garantia
 * @property int $id_empleado_tramita_pnc_proveedor
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $usuario_id_actualizacion
 * @property int $activate
 * @property string $fecha_actualizacion
 *
 * @property Empleado $empleadoTramitaPncProveedor
 * @property PncTarea $pncTarea
 * @property TipoGarantia $tipoGarantia
 * @property Usuario $usuarioIdActualizacion
 * @property Usuario $usuario
 * @property SoporteProveedorPnc[] $soporteProveedorPncs
 */
class ProveedorPnc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'proveedor_pnc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pnc_tarea', 'usuario_id', 'activate'], 'required'],
            [['id_pnc_tarea', 'id_tipo_garantia', 'id_empleado_tramita_pnc_proveedor', 'usuario_id', 'usuario_id_actualizacion', 'activate'], 'integer'],
            [['fecha_respuesta_proveedor', 'fecha_creacion', 'fecha_actualizacion'], 'safe'],
            [['motivo_aceptacion_rechazo_garantia'], 'string'],
            [['respuesta_garantia_proveedor'], 'string', 'max' => 100],
            [['id_empleado_tramita_pnc_proveedor'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado_tramita_pnc_proveedor' => 'id_empleado']],
            [['id_pnc_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => PncTarea::className(), 'targetAttribute' => ['id_pnc_tarea' => 'id_pnc_tarea']],
            [['id_tipo_garantia'], 'exist', 'skipOnError' => true, 'targetClass' => TipoGarantia::className(), 'targetAttribute' => ['id_tipo_garantia' => 'id_tipo_garantia']],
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
            'id_proveedor_pnc' => 'Id Proveedor Pnc',
            'id_pnc_tarea' => 'Id Pnc Tarea',
            'fecha_respuesta_proveedor' => 'Fecha Respuesta Proveedor',
            'respuesta_garantia_proveedor' => 'Respuesta Garantía Proveedor',
            'id_tipo_garantia' => 'Tipo Garantía',
            'motivo_aceptacion_rechazo_garantia' => 'Motivo Respuesta Garantía',
            'id_empleado_tramita_pnc_proveedor' => 'Empleado Trámita Pnc Proveedor',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'usuario_id_actualizacion' => 'Usuario Id Actualización',
            'activate' => 'Estado',
            'fecha_actualizacion' => 'Fecha Actualización',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoTramitaPncProveedor()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado_tramita_pnc_proveedor']);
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
    public function getTipoGarantia()
    {
        return $this->hasOne(TipoGarantia::className(), ['id_tipo_garantia' => 'id_tipo_garantia']);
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
    public function getSoporteProveedorPncs()
    {
        return $this->hasMany(SoporteProveedorPnc::className(), ['id_proveedor_pnc' => 'id_proveedor_pnc']);
    }
}
