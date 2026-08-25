<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_empresa".
 *
 * @property int $id_tipo_empresa
 * @property string $codigo
 * @property string $nombre
 * @property string $razon_encuesta
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Empresa[] $empresas
 */
class TipoEmpresa extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_empresa';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tipo_empresa', 'usuario_id'], 'required'],
            [['id_tipo_empresa', 'usuario_id', 'activate'], 'integer'],
            [['razon_encuesta'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
            [['id_tipo_empresa'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_empresa' => 'Id Tipo Empresa',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'razon_encuesta' => 'Razon Encuesta',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresas()
    {
        return $this->hasMany(Empresa::className(), ['id_tipo_empresa' => 'id_tipo_empresa']);
    }
}
