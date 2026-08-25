<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "historial_bono_cargo".
 *
 * @property int $id_historial_bono_cargo
 * @property int $id_cargo
 * @property string $valor_bono
 * @property int $usuario_id
 * @property int $activate
 * @property string $fecha_creacion
 *
 * @property Cargo $cargo
 */
class HistorialBonoCargo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'historial_bono_cargo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cargo', 'usuario_id', 'activate'], 'required'],
            [['id_cargo', 'usuario_id', 'activate'], 'integer'],
            [['valor_bono'], 'number'],
            [['fecha_creacion'], 'safe'],
            [['id_cargo'], 'exist', 'skipOnError' => true, 'targetClass' => Cargo::className(), 'targetAttribute' => ['id_cargo' => 'id_cargo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_historial_bono_cargo' => 'Id Historial Bono Cargo',
            'id_cargo' => 'Id Cargo',
            'valor_bono' => 'Valor Bono',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
            'fecha_creacion' => 'Fecha Creacion',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargo()
    {
        return $this->hasOne(Cargo::className(), ['id_cargo' => 'id_cargo']);
    }
}
