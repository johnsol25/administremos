<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "area".
 *
 * @property int $id_area
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_sucursal
 * @property int $default_system
 *
 * @property AccionArea[] $accionAreas
 * @property ActivoArea[] $activoAreas
 * @property Alistamiento[] $alistamientos
 * @property Sucursal $sucursal
 * @property Cargo[] $cargos
 * @property Cargo[] $cargos0
 * @property CausaBasicaArea[] $causaBasicaAreas
 * @property CausaInmediataArea[] $causaInmediataAreas
 * @property ClasificacionConfiabilidadRrhh[] $clasificacionConfiabilidadRrhhs
 * @property DocumentoExternoArea[] $documentoExternoAreas
 * @property MantoExterno[] $mantoExternos
 * @property ModoDeteccionArea[] $modoDeteccionAreas
 * @property OrdenTrabajo[] $ordenTrabajos
 * @property SintomaArea[] $sintomaAreas
 * @property SolicitudTrabajo[] $solicitudTrabajos
 * @property SubprocesoArea[] $subprocesoAreas
 */
class Area extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'area';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_sucursal'], 'required'],
            [['usuario_id', 'activate', 'id_sucursal', 'default_system'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_sucursal'], 'exist', 'skipOnError' => true, 'targetClass' => Sucursal::className(), 'targetAttribute' => ['id_sucursal' => 'id_sucursal']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_area' => 'Id Area',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_sucursal' => 'Sucursal',
            'default_system' => 'Default System',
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
    public function getAccionAreas()
    {
        return $this->hasMany(AccionArea::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivoAreas()
    {
        return $this->hasMany(ActivoArea::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlistamientos()
    {
        return $this->hasMany(Alistamiento::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSucursal()
    {
        return $this->hasOne(Sucursal::className(), ['id_sucursal' => 'id_sucursal']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargos()
    {
        return $this->hasMany(Cargo::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargos0()
    {
        return $this->hasMany(Cargo::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaBasicaAreas()
    {
        return $this->hasMany(CausaBasicaArea::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaInmediataAreas()
    {
        return $this->hasMany(CausaInmediataArea::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasificacionConfiabilidadRrhhs()
    {
        return $this->hasMany(ClasificacionConfiabilidadRrhh::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentoExternoAreas()
    {
        return $this->hasMany(DocumentoExternoArea::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMantoExternos()
    {
        return $this->hasMany(MantoExterno::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModoDeteccionAreas()
    {
        return $this->hasMany(ModoDeteccionArea::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajos()
    {
        return $this->hasMany(OrdenTrabajo::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSintomaAreas()
    {
        return $this->hasMany(SintomaArea::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudTrabajos()
    {
        return $this->hasMany(SolicitudTrabajo::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubprocesoAreas()
    {
        return $this->hasMany(SubprocesoArea::className(), ['id_area' => 'id_area']);
    }
}