<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "subproceso_clasificacion".
 *
 * @property int $id_subproceso_clasificacion
 * @property int $id_subproceso
 * @property int $clasificacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Subproceso $subproceso
 */
class SubprocesoClasificacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subproceso_clasificacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_subproceso', 'clasificacion', 'usuario_id', 'activate'], 'required'],
            [['id_subproceso', 'clasificacion', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_subproceso'], 'exist', 'skipOnError' => true, 'targetClass' => Subproceso::className(), 'targetAttribute' => ['id_subproceso' => 'id_subproceso']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_subproceso_clasificacion' => 'Id Subproceso Clasificacion',
            'id_subproceso' => 'Id Subproceso',
            'clasificacion' => 'Clasificacion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubproceso()
    {
        return $this->hasOne(Subproceso::className(), ['id_subproceso' => 'id_subproceso']);
    }
}
