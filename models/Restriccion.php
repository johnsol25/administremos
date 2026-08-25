<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "restriccion".
 *
 * @property int $id_restriccion
 * @property string $codigo
 * @property string $nombre
 * @property int $uso
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property string $observacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property EmpleadoRestriccion[] $empleadoRestriccions
 */
class Restriccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'restriccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'uso', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['uso', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['observacion'], 'string'],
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
            'id_restriccion' => 'Id Restricción',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'uso' => 'Uso',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'observacion' => 'Observación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoRestriccions()
    {
        return $this->hasMany(EmpleadoRestriccion::className(), ['id_restriccion' => 'id_restriccion']);
    }
}
