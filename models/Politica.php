<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "politica".
 *
 * @property int $id_politica
 * @property string $codigo
 * @property string $nombre
 * @property int $ponderacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $default_system
 * @property int $id_empresa
 *
 * @property Tarea[] $tareas 
 * @property TareaPolitica[] $tareaPoliticas
 * @property TipoPolitica[] $tipoPoliticas
 */
class Politica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'politica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
			[['codigo', 'id_empresa'], 'required'],
            [['ponderacion', 'usuario_id', 'activate', 'default_system', 'id_empresa'], 'integer'],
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
            'id_politica' => 'Id Politica',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
			'ponderacion' => 'Ponderación(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
			'default_system' => 'Default System',
			'id_empresa' => 'Id Empresa', 
        ];
    }

	/** 
	* @return \yii\db\ActiveQuery 
	*/ 
	public function getTareas() 
	{ 
		return $this->hasMany(Tarea::className(), ['id_politica' => 'id_politica']); 
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticas()
    {
        return $this->hasMany(TareaPolitica::className(), ['id_politica' => 'id_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoPoliticas()
    {
        return $this->hasMany(TipoPolitica::className(), ['id_politica' => 'id_politica']);
    }
}
