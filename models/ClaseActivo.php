<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clase_activo".
 *
 * @property int $id_clase_activo
 * @property string $codigo
 * @property string $nombre
 * @property int $ponderacion 
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Activo[] $activos
 * @property Empresa $empresa
 */
class ClaseActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clase_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['ponderacion', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
			[['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']], 
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_clase_activo' => 'Id Clase Activo',
            'codigo' => 'Código',
            'ponderacion' => 'Ponderación(%)',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ICreador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
			'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivos()
    {
        return $this->hasMany(Activo::className(), ['id_clase_activo' => 'id_clase_activo']);
    }

    public function getEmpresa()
    {
		return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }
}
