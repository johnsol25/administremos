<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clasificacion".
 *
 * @property int $id_clasificacion
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa 
 * @property int $default_system 
 *
 * @property TareaTeorica[] $tareaTeoricas
 */
class Clasificacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clasificacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'default_system'], 'integer'],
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
            'id_clasificacion' => 'Id Clasificacion',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa', 
            'default_system' => 'Default System', 
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricas()
    {
        return $this->hasMany(TareaTeorica::className(), ['id_clasificacion' => 'id_clasificacion']);
    }
}
