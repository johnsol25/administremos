<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "permiso_trabajo".
 *
 * @property int $id_permiso_trabajo
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property TareaPoliticaTmaestra[] $tareaPoliticaTmaestras
 */
class PermisoTrabajo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'permiso_trabajo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'usuario_id', 'activate'], 'required'],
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
            'id_permiso_trabajo' => 'Id Permiso Trabajo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticaTmaestras()
    {
        return $this->hasMany(TareaPoliticaTmaestra::className(), ['id_permiso_trabajo' => 'id_permiso_trabajo']);
    }
}
