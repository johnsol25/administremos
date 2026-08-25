<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_transaccion".
 *
 * @property int $id_tipo_transaccion
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $orden_flujo
 * @property string $uso
 *
 * @property BodegaTipoTransaccion[] $bodegaTipoTransaccions
 * @property ConceptoTransaccionTipoTransaccion[] $conceptoTransaccionTipoTransaccions
 * @property ConceptoTransaccion[] $conceptoTransaccions
 * @property DetalleTransaccion[] $detalleTransaccions
 */
class TipoTransaccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_transaccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'uso'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'orden_flujo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['descripcion'], 'string', 'max' => 50],
            [['uso'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_transaccion' => 'Id Tipo Transaccion',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'orden_flujo' => 'Orden Flujo',
            'uso' => 'Uso',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBodegaTipoTransaccions()
    {
        return $this->hasMany(BodegaTipoTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getConceptoTransaccionTipoTransaccions()
    {
        return $this->hasMany(ConceptoTransaccionTipoTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getConceptoTransaccions()
    {
        return $this->hasMany(ConceptoTransaccion::className(), ['id_concepto_transaccion' => 'id_concepto_transaccion'])->viaTable('concepto_transaccion_tipo_transaccion', ['id_tipo_transaccion' => 'id_tipo_transaccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDetalleTransaccions()
    {
        return $this->hasMany(DetalleTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion']);
    }
}
