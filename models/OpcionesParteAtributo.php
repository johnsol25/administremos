<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "opciones_parte_atributo".
 *
 * @property int $id_opciones_atributo_parte
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_parte_atributo
 *
 * @property ParteAtributo $parteAtributo
 */
class OpcionesParteAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'opciones_parte_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_parte_atributo'], 'required'],
            [['usuario_id', 'activate', 'id_parte_atributo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['id_parte_atributo'], 'exist', 'skipOnError' => true, 'targetClass' => ParteAtributo::className(), 'targetAttribute' => ['id_parte_atributo' => 'id_parte_atributo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_opciones_atributo_parte' => 'Id Opciones Atributo Parte',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_parte_atributo' => 'Id Parte Atributo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteAtributo()
    {
        return $this->hasOne(ParteAtributo::className(), ['id_parte_atributo' => 'id_parte_atributo']);
    }
}
