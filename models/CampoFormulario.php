<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campo_formulario".
 *
 * @property int $id_campo_formulario
 * @property int $id_formulario
 * @property int $id_formulario_atributo
 * @property string $tipo_campo
 * @property string $nombre
 * @property string $nombre_campo
 * @property string $formula
 * @property int $orden
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property FormularioAtributo $formularioAtributo
 * @property Formulario $formulario
 */
class CampoFormulario extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'campo_formulario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_formulario', 'nombre', 'nombre_campo', 'orden', 'usuario_id', 'activate'], 'required'],
            [['id_formulario', 'id_formulario_atributo', 'orden', 'usuario_id', 'activate'], 'integer'],
            [['formula'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['tipo_campo'], 'string', 'max' => 20],
            [['nombre', 'nombre_campo'], 'string', 'max' => 64],
            [['id_formulario_atributo'], 'exist', 'skipOnError' => true, 'targetClass' => FormularioAtributo::className(), 'targetAttribute' => ['id_formulario_atributo' => 'id_formulario_atributo']],
            [['id_formulario'], 'exist', 'skipOnError' => true, 'targetClass' => Formulario::className(), 'targetAttribute' => ['id_formulario' => 'id_formulario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_campo_formulario' => 'Id Campo Formulario',
            'id_formulario' => 'Id Formulario',
            'id_formulario_atributo' => 'Id Formulario Atributo',
            'tipo_campo' => 'Tipo Campo',
            'nombre' => 'Nombre',
            'nombre_campo' => 'Nombre Campo',
            'formula' => 'Formula',
            'orden' => 'Orden',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFormularioAtributo()
    {
        return $this->hasOne(FormularioAtributo::className(), ['id_formulario_atributo' => 'id_formulario_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFormulario()
    {
        return $this->hasOne(Formulario::className(), ['id_formulario' => 'id_formulario']);
    }
}