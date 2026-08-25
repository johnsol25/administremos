<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "grupo_trabajo".
 *
 * @property int $id_grupo_trabajo
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property Empleado[] $empleados
 */
class GrupoTrabajo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'grupo_trabajo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre','usuario_id','activate','codigo','id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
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
            'id_grupo_trabajo' => 'Id Grupo Trabajo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_grupo_trabajo' => 'id_grupo_trabajo']);
    }
}
