<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "subproceso".
 *
 * @property int $id_subproceso
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $clasificacion
 * @property int $ponderacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property CronogramaBitacora[] $cronogramaBitacoras
 * @property Tarea[] $tareas
 * @property Empresa $empresa
 * @property SubprocesoArea[] $subprocesoAreas
 * @property SubprocesoClasificacion[] $subprocesoClasificacions
 */
class Subproceso extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subproceso';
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
            'id_subproceso' => 'Id Subproceso',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
			'ponderacion' => 'Ponderación(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
			'id_empresa' => 'Id Empresa',
			'id_area' => 'Proceso',
        ];
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getCronogramaBitacoras()
	{
		return $this->hasMany(CronogramaBitacora::className(), ['id_subproceso' => 'id_subproceso']);
	}

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getEmpresa()
	{
		return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_subproceso' => 'id_subproceso']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubprocesoAreas()
    {
        return $this->hasMany(SubprocesoArea::className(), ['id_subproceso' => 'id_subproceso']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubprocesoClasificacions()
    {
        return $this->hasMany(SubprocesoClasificacion::className(), ['id_subproceso' => 'id_subproceso']);
    }
}
