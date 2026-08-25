<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "opciones_activo_atributo".
 *
 * @property int $id_opciones_atributo_parte
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_activo_atributo
 *
 * @property ActivoAtributo $activoAtributo
 */
class OpcionesActivoAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'opciones_activo_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate'], 'required'],
            [['usuario_id', 'activate', 'id_activo_atributo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['id_activo_atributo'], 'exist', 'skipOnError' => true, 'targetClass' => ActivoAtributo::className(), 'targetAttribute' => ['id_activo_atributo' => 'id_activo_atributo']],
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
            'id_activo_atributo' => 'Id Activo Atributo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivoAtributo()
    {
        return $this->hasOne(ActivoAtributo::className(), ['id_activo_atributo' => 'id_activo_atributo']);
    }
}
