<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bodega_tipo_transaccion".
 *
 * @property int $id_bodega1
 * @property int $id_bodega2
 * @property int $id_tipo_transaccion
 * @property int $id_empleado
 * @property string $documento_soporte
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Bodega $bodega1
 * @property TipoTransaccion $tipoTransaccion
 */
class BodegaTipoTransaccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bodega_tipo_transaccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_bodega1', 'id_bodega2', 'id_tipo_transaccion', 'id_empleado', 'documento_soporte', 'usuario_id', 'activate'], 'required'],
            [['id_bodega1', 'id_bodega2', 'id_tipo_transaccion', 'id_empleado', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['documento_soporte'], 'string', 'max' => 255],
            [['id_bodega1', 'id_bodega2', 'id_tipo_transaccion', 'id_empleado', 'documento_soporte'], 'unique', 'targetAttribute' => ['id_bodega1', 'id_bodega2', 'id_tipo_transaccion', 'id_empleado', 'documento_soporte']],
            [['id_bodega1'], 'exist', 'skipOnError' => true, 'targetClass' => Bodega::className(), 'targetAttribute' => ['id_bodega1' => 'id_bodega']],
            [['id_tipo_transaccion'], 'exist', 'skipOnError' => true, 'targetClass' => TipoTransaccion::className(), 'targetAttribute' => ['id_tipo_transaccion' => 'id_tipo_transaccion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_bodega1' => 'Id Bodega1',
            'id_bodega2' => 'Id Bodega2',
            'id_tipo_transaccion' => 'Id Tipo Transaccion',
            'id_empleado' => 'Id Empleado',
            'documento_soporte' => 'Documento Soporte',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBodega1()
    {
        return $this->hasOne(Bodega::className(), ['id_bodega' => 'id_bodega1']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoTransaccion()
    {
        return $this->hasOne(TipoTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion']);
    }
}
