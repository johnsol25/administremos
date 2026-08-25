<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sintoma".
 *
 * @property int $id_sintoma
 * @property string $codigo
 * @property string $nombre
 * @property int $uso
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property Tarea[] $tareas
 * @property Empresa $empresa
 * @property SintomaArea[] $sintomaAreas
 * @property SintomaTareaPolitica[] $sintomaTareaPoliticas
 */
class Sintoma extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sintoma';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'uso', 'usuario_id', 'activate'], 'required'],
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 7],
            [['nombre'], 'string', 'max' => 255],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_sintoma' => 'Id Sintoma',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'uso' => 'Uso',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_sintoma' => 'id_sintoma']);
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
    public function getSintomaAreas()
    {
        return $this->hasMany(SintomaArea::className(), ['id_sintoma' => 'id_sintoma']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSintomaTareaPoliticas()
    {
        return $this->hasMany(SintomaTareaPolitica::className(), ['id_sintoma' => 'id_sintoma']);
    }
}
