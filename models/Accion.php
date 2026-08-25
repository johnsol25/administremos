<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "accion".
 *
 * @property int $id_accion
 * @property string $codigo
 * @property string $nombre
 * @property int $genera_pnc
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property Empresa $empresa
 * @property AccionAccidentesIncidentes[] $accionAccidentesIncidentes
 * @property AccionArea[] $accionAreas
 * @property CriterioCalculo[] $criterioCalculos
 * @property CriterioCalculo[] $criterioCalculos0
 * @property TareaTeorica[] $tareaTeoricas
 */
class Accion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'accion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'genera_pnc', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['genera_pnc', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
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
            'id_accion' => 'Id Acción',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'genera_pnc' => 'Genera Pnc',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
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
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccionAccidentesIncidentes()
    {
        return $this->hasMany(AccionAccidentesIncidentes::className(), ['id_accion' => 'id_accion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccionAreas()
    {
        return $this->hasMany(AccionArea::className(), ['id_accion' => 'id_accion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCriterioCalculos()
    {
        return $this->hasMany(CriterioCalculo::className(), ['id_accion1' => 'id_accion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCriterioCalculos0()
    {
        return $this->hasMany(CriterioCalculo::className(), ['id_accion2' => 'id_accion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricas()
    {
        return $this->hasMany(TareaTeorica::className(), ['id_accion' => 'id_accion']);
    }
}
