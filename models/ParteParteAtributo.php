<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_parte_atributo".
 *
 * @property int $id_parte_atributo
 * @property int $id_parte
 * @property int $id_parte_marca
 * @property string $valor
 * @property int $creador 1-sistema
 2-usuario
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ParteAtributo $parteAtributo
 * @property Parte $parte
 */
class ParteParteAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_parte_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte_atributo', 'id_parte', 'id_parte_marca', 'usuario_id'], 'required'],
            [['id_parte_atributo', 'id_parte', 'id_parte_marca', 'creador', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['valor'], 'string', 'max' => 255],
            [['id_parte_atributo', 'id_parte', 'id_parte_marca'], 'unique', 'targetAttribute' => ['id_parte_atributo', 'id_parte', 'id_parte_marca']],
            [['id_parte_atributo'], 'exist', 'skipOnError' => true, 'targetClass' => ParteAtributo::className(), 'targetAttribute' => ['id_parte_atributo' => 'id_parte_atributo']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte_atributo' => 'Id Parte Atributo',
            'id_parte' => 'Id Parte',
            'id_parte_marca' => 'Id Parte Marca',
            'valor' => 'Valor',
            'creador' => '1-sistema
2-usuario',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteAtributo()
    {
        return $this->hasOne(ParteAtributo::className(), ['id_parte_atributo' => 'id_parte_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParte()
    {
        return $this->hasOne(Parte::className(), ['id_parte' => 'id_parte']);
    }
}
