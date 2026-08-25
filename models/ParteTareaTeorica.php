<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_tarea_teorica".
 *
 * @property int $id_parte
 * @property int $id_tarea_teorica
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_parte_marca
 * @property number $cantidad
 *
 * @property Parte $parte
 * @property TareaTeorica $tareaTeorica
 */
class ParteTareaTeorica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_tarea_teorica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte', 'id_tarea_teorica', 'usuario_id', 'fecha_creacion', 'activate', 'cantidad'], 'required'],
            [['id_parte', 'id_tarea_teorica', 'usuario_id', 'activate', 'id_parte_marca'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['cantidad'], 'number'],
            [['id_parte', 'id_tarea_teorica', 'fecha_creacion', 'id_parte_marca'], 'unique', 'targetAttribute' => ['id_parte', 'id_tarea_teorica', 'fecha_creacion', 'id_parte_marca']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte' => 'Id Parte',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_parte_marca' => 'Id Parte Marca',
            'cantidad' => 'Cantidad',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParte()
    {
        return $this->hasOne(Parte::className(), ['id_parte' => 'id_parte']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
