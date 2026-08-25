<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "responsabilidad_autoridad".
 *
 * @property int $id_responsabilidad_autoridad
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ResponsabilidadAutoridadTareaTeorica[] $responsabilidadAutoridadTareaTeoricas
 * @property TareaTeorica[] $tareaTeoricas
 */
class ResponsabilidadAutoridad extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'responsabilidad_autoridad';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate'], 'required'],
            [['usuario_id', 'activate'], 'integer'],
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
            'id_responsabilidad_autoridad' => 'Id Responsabilidad Autoridad',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResponsabilidadAutoridadTareaTeoricas()
    {
        return $this->hasMany(ResponsabilidadAutoridadTareaTeorica::className(), ['id_responsabilidad_autoridad' => 'id_responsabilidad_autoridad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricas()
    {
        return $this->hasMany(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica'])->viaTable('responsabilidad_autoridad_tarea_teorica', ['id_responsabilidad_autoridad' => 'id_responsabilidad_autoridad']);
    }
}
