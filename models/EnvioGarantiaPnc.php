<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "envio_garantia_pnc".
 *
 * @property int $id_envio_garantia_pnc
 * @property int $id_pnc_tarea
 * @property string $fecha_informe_garantia_proveedor
 * @property string $fecha_orden_compra
 * @property int $numero_orden_compra
 * @property int $cantidad_enviada_garantia
 * @property string $fecha_envio_pnc_proveedor
 * @property int $id_empleado_envia_garantia
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $usuario_id_actualizacion
 * @property string $fecha_actualizacion
 * @property int $activate
 *
 * @property Empleado $empleadoEnviaGarantia
 * @property PncTarea $pncTarea
 * @property Usuario $usuarioIdActualizacion
 * @property Usuario $usuario
 * @property SoporteEnvioGarantiaPnc[] $soporteEnvioGarantiaPncs
 */
class EnvioGarantiaPnc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'envio_garantia_pnc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pnc_tarea', 'usuario_id', 'activate'], 'required'],
            [['id_pnc_tarea', 'numero_orden_compra', 'cantidad_enviada_garantia', 'id_empleado_envia_garantia', 'usuario_id', 'usuario_id_actualizacion', 'activate'], 'integer'],
            [['fecha_informe_garantia_proveedor', 'fecha_orden_compra', 'fecha_envio_pnc_proveedor', 'fecha_creacion', 'fecha_actualizacion'], 'safe'],
            [['id_empleado_envia_garantia'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado_envia_garantia' => 'id_empleado']],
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
            'id_envio_garantia_pnc' => 'Id Envio Garantia Pnc',
            'id_pnc_tarea' => 'Id Pnc Tarea',
            'fecha_informe_garantia_proveedor' => 'Fecha Informe Garantía Proveedor',
            'fecha_orden_compra' => 'Fecha Orden Compra',
            'numero_orden_compra' => 'Numero Orden Compra',
            'cantidad_enviada_garantia' => 'Cantidad Enviada Garantía',
            'fecha_envio_pnc_proveedor' => 'Fecha Envío Pnc Proveedor',
            'id_empleado_envia_garantia' => 'Empleado Envía Garantía',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'usuario_id_actualizacion' => 'Usuario Actualización',
            'fecha_actualizacion' => 'Fecha Actualización',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoEnviaGarantia()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado_envia_garantia']);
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
    public function getSoporteEnvioGarantiaPncs()
    {
        return $this->hasMany(SoporteEnvioGarantiaPnc::className(), ['id_envio_garantia_pnc' => 'id_envio_garantia_pnc']);
    }
}
