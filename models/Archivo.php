<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "archivo".
 *
 * @property int $id_archivo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $id_elemento
 * @property int $id_campo
 * @property int $id_actividad_cronograma
 *
 * @property ElementoMenuCampo $elemento
 */
class Archivo extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public $file;
    public static function tableName()
    {
        return 'archivo';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['nombre', 'usuario_id'], 'required'],
            [['usuario_id', 'id_elemento', 'id_campo', 'id_actividad_cronograma'], 'integer'],
            [['nombre'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_elemento', 'id_campo'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenuCampo::className(), 'targetAttribute' => ['id_elemento' => 'id_elemento', 'id_campo' => 'id_campo']],
            [['file'], 'file'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'id_elemento' => 'Id Elemento',
            'id_campo' => 'Id Campo',
            'id_actividad_cronograma' => 'Id Cronograma Actividad'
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
    public function getElemento()
    {
        return $this->hasOne(ElementoMenuCampo::className(), ['id_elemento' => 'id_elemento', 'id_campo' => 'id_campo']);
    }
}
