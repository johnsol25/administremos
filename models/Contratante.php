<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contratante".
 *
 * @property int $id_contratante
 * @property string $codigo
 * @property string $descripcion Nombre del contratante
 * @property string $observaciones
 * @property string $nombre_comercial
 * @property string $id_tributaria NIT
 * @property int $calificacion
 * @property int $celular
 * @property int $telefono
 * @property string $fax
 * @property string $apartado_postal
 * @property string $direccion
 * @property string $correo_electronico
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 * @property int $id_empresa
 * @property int $id_ciudad
 *
 * @property Ciudad $ciudad
 * @property Empresa $empresa
 * @property Contrato[] $contratos
 * @property EmpleadoContratante[] $empleadoContratantes
 */
class Contratante extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contratante';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descripcion', 'id_tributaria', 'usuario_id', 'activate', 'id_empresa','codigo', 'id_ciudad'], 'required'],
            [['observaciones'], 'string'],
            [['calificacion', 'celular', 'telefono', 'usuario_id', 'activate', 'id_empresa', 'id_ciudad'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['descripcion', 'correo_electronico'], 'string', 'max' => 255],
            [['nombre_comercial', 'fax', 'apartado_postal', 'direccion'], 'string', 'max' => 50],
            [['id_tributaria'], 'string', 'max' => 20],
            [['id_ciudad'], 'exist', 'skipOnError' => true, 'targetClass' => Ciudad::className(), 'targetAttribute' => ['id_ciudad' => 'id_ciudad']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_contratante' => 'Id Contratante',
            'codigo' => 'Código',
            'descripcion' => 'Nombre del contratante',
            'observaciones' => 'Observaciones',
            'nombre_comercial' => 'Nombre comercial',
            'id_tributaria' => 'NIT',
            'calificacion' => 'Calificacion',
            'celular' => 'Celular',
            'telefono' => 'Teléfono',
            'fax' => 'Fax',
            'apartado_postal' => 'Apartado Postal',
            'direccion' => 'Dirección',
            'correo_electronico' => 'Correo Electrónico',
            'fecha_creacion' => 'Fecha Creación',
            'usuario_id' => 'Usuario Creador',
            'activate' => 'Estado',
            'id_empresa' => 'Empresa',
            'id_ciudad' => 'Ciudad',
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
    public function getCiudad()
    {
        return $this->hasOne(Ciudad::className(), ['id_ciudad' => 'id_ciudad']);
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
    public function getContratos()
    {
        return $this->hasMany(Contrato::className(), ['id_contratante' => 'id_contratante']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoContratantes()
    {
        return $this->hasMany(EmpleadoContratante::className(), ['id_contratante' => 'id_contratante']);
    }
}
