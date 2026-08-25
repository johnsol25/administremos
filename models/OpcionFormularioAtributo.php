<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "opcion_formulario_atributo".
 *
 * @property int $id_opcion_formulario_atributo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_formulario_atributo
 *
 * @property FormularioAtributo $formularioAtributo
 */
class OpcionFormularioAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'opcion_formulario_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_formulario_atributo'], 'required'],
            [['usuario_id', 'activate', 'id_formulario_atributo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['id_formulario_atributo'], 'exist', 'skipOnError' => true, 'targetClass' => FormularioAtributo::className(), 'targetAttribute' => ['id_formulario_atributo' => 'id_formulario_atributo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_opcion_formulario_atributo' => 'Id Opcion Formulario Atributo',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_formulario_atributo' => 'Id Formulario Atributo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFormularioAtributo()
    {
        return $this->hasOne(FormularioAtributo::className(), ['id_formulario_atributo' => 'id_formulario_atributo']);
    }
}
