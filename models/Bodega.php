<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bodega".
 *
 * @property int $id_bodega
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_estructura_arbol
 * @property int $id_arbol
 * @property int $id_empresa
 * @property int $es_eje
 * @property int $ubicacion_bodega
 * @property int $cant_max_activos
 * @property int $tipo_pacha
 * @property string $agrupador
 * @property int $operacional
 *
 * @property EstructuraArbol $estructuraArbol
 * @property BodegaActivo[] $bodegaActivos
 * @property BodegaTipoEje[] $bodegaTipoEjes 
 * @property BodegaTipoTransaccion[] $bodegaTipoTransaccions
 */
class Bodega extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bodega';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'ubicacion_bodega', 'cant_max_activos', 'operacional'], 'required'],
            [['descripcion'], 'string'],
            [['usuario_id', 'activate', 'id_estructura_arbol', 'id_arbol', 'id_empresa', 'es_eje', 'ubicacion_bodega', 'cant_max_activos', 'tipo_pacha', 'operacional'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 20],
            [['nombre', 'agrupador'], 'string', 'max' => 255],
            [['id_estructura_arbol', 'id_arbol'], 'exist', 'skipOnError' => true, 'targetClass' => EstructuraArbol::className(), 'targetAttribute' => ['id_estructura_arbol' => 'id_estructura_arbol', 'id_arbol' => 'id_arbol']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_bodega' => 'Id Bodega',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripcion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Estado',
            'id_estructura_arbol' => 'Id Estructura Arbol',
            'id_arbol' => 'Id Arbol',
            'id_empresa' => 'Id Empresa',
            'es_eje' => 'Es Eje',
            'ubicacion_bodega' => 'Ubicacion Bodega',
            'cant_max_activos' => 'Cant Max Activos',
            'tipo_pacha' => 'Tipo Eje',
            'agrupador' => 'Agrupador',
            'operacional' => 'Operacional',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstructuraArbol()
    {
        return $this->hasOne(EstructuraArbol::className(), ['id_estructura_arbol' => 'id_estructura_arbol', 'id_arbol' => 'id_arbol']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBodegaActivos()
    {
        return $this->hasMany(BodegaActivo::className(), ['id_bodega' => 'id_bodega']);
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getBodegaTipoEjes() 
	{ 
		return $this->hasMany(BodegaTipoEje::className(), ['id_bodega' => 'id_bodega']);
	} 

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBodegaTipoTransaccions()
    {
        return $this->hasMany(BodegaTipoTransaccion::className(), ['id_bodega1' => 'id_bodega']);
    }
}
