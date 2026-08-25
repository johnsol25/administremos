<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "concepto_transaccion".
 *
 * @property int $id_concepto_transaccion
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property string $uso
 * @property int $default_system
 * @property int $clasificacion
 *
 * @property ConceptoTransaccionTipoTransaccion[] $conceptoTransaccionTipoTransaccions
 * @property TipoTransaccion[] $tipoTransaccions
 * @property DetalleTransaccionParte[] $detalleTransaccionPartes
 */
class ConceptoTransaccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'concepto_transaccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'clasificacion'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'default_system', 'clasificacion'], 'integer'],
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
            'id_concepto_transaccion' => 'Id Concepto Transaccion',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'uso' => 'Uso',
			'default_system' => 'Default System',
			'clasificacion' => 'Clasificación',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getConceptoTransaccionTipoTransaccions()
    {
        return $this->hasMany(ConceptoTransaccionTipoTransaccion::className(), ['id_concepto_transaccion' => 'id_concepto_transaccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoTransaccions()
    {
        return $this->hasMany(TipoTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion'])->viaTable('concepto_transaccion_tipo_transaccion', ['id_concepto_transaccion' => 'id_concepto_transaccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDetalleTransaccionPartes()
    {
        return $this->hasMany(DetalleTransaccionParte::className(), ['motivo_id' => 'id_concepto_transaccion']);
    }
}
