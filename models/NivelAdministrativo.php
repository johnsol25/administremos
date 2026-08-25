<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "nivel_administrativo".
 *
 * @property int $id_nivel_administrativo
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property TareaTeoricaNivelAdmin[] $tareaTeoricaNivelAdmins
 * @property TareaTeorica[] $tareaTeoricas
 */
class NivelAdministrativo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'nivel_administrativo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['activate'], 'required'],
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
            'id_nivel_administrativo' => 'Id Nivel Administrativo',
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
    public function getTareaTeoricaNivelAdmins()
    {
        return $this->hasMany(TareaTeoricaNivelAdmin::className(), ['id_nivel_administrativo' => 'id_nivel_administrativo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricas()
    {
        return $this->hasMany(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica'])->viaTable('tarea_teorica_nivel_admin', ['id_nivel_administrativo' => 'id_nivel_administrativo']);
    }
}
