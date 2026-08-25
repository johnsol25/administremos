<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "monitoreo_condicion".
 *
 * @property int $id_monitoreo_condicion
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_sistema_medida
 *
 * @property SistemaMedida $sistemaMedida
 * @property TarePoliMoniCond[] $tarePoliMoniConds
 * @property ValorMonitoreoCondicionActivo[] $valorMonitoreoCondicionActivos
 */
class MonitoreoCondicion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'monitoreo_condicion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_sistema_medida'], 'required'],
            [['usuario_id', 'activate', 'id_sistema_medida'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_sistema_medida'], 'exist', 'skipOnError' => true, 'targetClass' => SistemaMedida::className(), 'targetAttribute' => ['id_sistema_medida' => 'id_sistema_medida']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_monitoreo_condicion' => 'Id Monitoreo Condición',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_sistema_medida' => 'Unidad de Medida',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSistemaMedida()
    {
        return $this->hasOne(SistemaMedida::className(), ['id_sistema_medida' => 'id_sistema_medida']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTarePoliMoniConds()
    {
        return $this->hasMany(TarePoliMoniCond::className(), ['id_monitoreo_condicion' => 'id_monitoreo_condicion']);
    }
	
	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getValorMonitoreoCondicionActivos()
	{
	   return $this->hasMany(ValorMonitoreoCondicionActivo::className(), ['id_monitoreo_condicion' => 'id_monitoreo_condicion']);
	}
}
