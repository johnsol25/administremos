<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "intervalo_volumen".
 *
 * @property int $id_intervalo_volumen
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property ParteMarcaRelacionTmaestra[] $parteMarcaRelacionTmaestras
 */
class IntervaloVolumen extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'intervalo_volumen';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_intervalo_volumen' => 'Id Intervalo Volumen',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaRelacionTmaestras()
    {
        return $this->hasMany(ParteMarcaRelacionTmaestra::className(), ['id_intervalo_volumen' => 'id_intervalo_volumen']);
    }
}
