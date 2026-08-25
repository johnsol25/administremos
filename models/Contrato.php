<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contrato".
 *
 * @property int $id_contrato
 * @property string $codigo
 * @property string $nro_contrato
 * @property int $id_contratante
 * @property string $fecha_inicio_vigencia
 * @property string $fecha_fin_vigencia
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property string $objeto
 *
 * @property Contratante $contratante
 * @property Fuec[] $fuecs
 */
class Contrato extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contrato';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nro_contrato', 'id_contratante', 'usuario_id', 'activate'], 'required'],
            [['id_contratante', 'usuario_id', 'activate'], 'integer'],
            [['fecha_inicio_vigencia', 'fecha_fin_vigencia', 'fecha_creacion'], 'safe'],
            [['objeto'], 'string'],
            [['codigo'], 'string', 'max' => 6],
			[['nro_contrato'], 'string', 'max' => 50], 
            [['id_contratante'], 'exist', 'skipOnError' => true, 'targetClass' => Contratante::className(), 'targetAttribute' => ['id_contratante' => 'id_contratante']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_contrato' => 'Id Contrato',
            'codigo' => 'Código',
            'nro_contrato' => 'Nro. Contrato',
            'id_contratante' => 'Contratante',
            'fecha_inicio_vigencia' => 'Fecha Inicio Vigencia',
            'fecha_fin_vigencia' => 'Fecha Fin Vigencia',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'objeto' => 'Objeto',
        ];
    }

	public function beforeSave($argumento=null)
	{
		// Tipo letra configuracion sistema
		if(Yii::$app->params['tipo_letra'] == 'none'){
		}
		if(Yii::$app->params['tipo_letra'] == 'uppercase'){
			$this->attributes = array_map('strtoupper',$this->attributes);
		}
		if(Yii::$app->params['tipo_letra'] == 'lowercase'){
			$this->attributes = array_map('strtolower',$this->attributes);
		}
		if(Yii::$app->params['tipo_letra'] == 'capitalize'){
			$this->attributes = array_map('ucwords',$this->attributes);
		}

		return true;
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContratante()
    {
        return $this->hasOne(Contratante::className(), ['id_contratante' => 'id_contratante']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuecs()
    {
        return $this->hasMany(Fuec::className(), ['id_contrato' => 'id_contrato']);
    }
}
