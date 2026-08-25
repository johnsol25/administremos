<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "activo_activo_atributo".
 *
 * @property int $id_activo_atributo
 * @property string $valor
 * @property int $creador 1-sistema 2-usuario
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_activo
 *
 * @property ActivoAtributo $activoAtributo
 * @property Activo $activo
 */
class ActivoActivoAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'activo_activo_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_activo_atributo', 'usuario_id', 'id_activo'], 'required'],
            [['id_activo_atributo', 'creador', 'usuario_id', 'activate', 'id_activo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['valor'], 'string', 'max' => 20],
            [['id_activo_atributo', 'id_activo'], 'unique', 'targetAttribute' => ['id_activo_atributo', 'id_activo']],
            [['id_activo_atributo'], 'exist', 'skipOnError' => true, 'targetClass' => ActivoAtributo::className(), 'targetAttribute' => ['id_activo_atributo' => 'id_activo_atributo']],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_activo_atributo' => 'Id Activo Atributo',
            'valor' => 'Valor',
            'creador' => '1-sistema
2-usuario',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_activo' => 'Id Activo',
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
    public function getActivoAtributo()
    {
        return $this->hasOne(ActivoAtributo::className(), ['id_activo_atributo' => 'id_activo_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo']);
    }
}
