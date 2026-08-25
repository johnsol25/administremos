<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_politica".
 *
 * @property int $id_tarea_politica
 * @property string $codigo
 * @property int $ejecuciones
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_tarea_teorica
 * @property int $id_politica
 * @property int $id_tipo_politica
 * @property int $tarea_politica_padre_id
 * @property int $id_variable_control
 *
 * @property CausaBasicaTareaPolitica[] $causaBasicaTareaPoliticas
 * @property CausaInmediataTareaPolitica[] $causaInmediataTareaPoliticas
 * @property HerramientaMetrologica[] $herramientaMetrologicas
 * @property PermisoTrabajoTareaPolitica[] $permisoTrabajoTareaPoliticas
 * @property SintomaTareaPolitica[] $sintomaTareaPoliticas
 * @property TareaPoliticaMonitoreoCondicion[] $tareaPoliticaMonitoreoCondicions 
 * @property Tarea[] $tareas
 * @property Politica $politica
 * @property TareaPolitica $tareaPoliticaPadre
 * @property TareaPolitica[] $tareaPoliticas
 * @property TareaTeorica $tareaTeorica
 * @property TipoPolitica $tipoPolitica
 * @property VariableControl $variableControl
 * @property TareaPoliticaFrecuencia[] $tareaPoliticaFrecuencias
 * @property Tiempo[] $tiempos
 * @property ZonaMaquinaTareaPolitica[] $zonaMaquinaTareaPoliticas
 */
class TareaPolitica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_politica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ejecuciones', 'usuario_id', 'activate', 'id_tarea_teorica', 'id_politica', 'id_tipo_politica', 'tarea_politica_padre_id', 'id_variable_control'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tarea_teorica', 'id_politica'], 'required'],
            [['codigo'], 'string', 'max' => 50],
            [['id_politica'], 'exist', 'skipOnError' => true, 'targetClass' => Politica::className(), 'targetAttribute' => ['id_politica' => 'id_politica']],
            [['tarea_politica_padre_id'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['tarea_politica_padre_id' => 'id_tarea_politica']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
			[['id_tipo_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TipoPolitica::className(), 'targetAttribute' => ['id_tipo_politica' => 'id_tipo_politica']],
			[['id_variable_control'], 'exist', 'skipOnError' => true, 'targetClass' => VariableControl::className(), 'targetAttribute' => ['id_variable_control' => 'id_variable_control']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_politica' => 'Id Tarea Politica',
            'codigo' => 'Codigo',
            'ejecuciones' => 'Ejecuciones',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Activate',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'id_politica' => 'Id Politica',
            'id_tipo_politica' => 'Id Tipo Politica',
            'tarea_politica_padre_id' => 'Tarea Politica Padre ID',
			'id_variable_control' => 'Id Variable Control',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaBasicaTareaPoliticas()
    {
        return $this->hasMany(CausaBasicaTareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaInmediataTareaPoliticas()
    {
        return $this->hasMany(CausaInmediataTareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHerramientaMetrologicas()
    {
        return $this->hasMany(HerramientaMetrologica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPermisoTrabajoTareaPoliticas()
    {
        return $this->hasMany(PermisoTrabajoTareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSintomaTareaPoliticas()
    {
        return $this->hasMany(SintomaTareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getTareaPoliticaMonitoreoCondicions() 
	{ 
		return $this->hasMany(TareaPoliticaMonitoreoCondicion::className(), ['id_tarea_politica' => 'id_tarea_politica']); 
	} 
	
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPolitica()
    {
        return $this->hasOne(Politica::className(), ['id_politica' => 'id_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticaPadre()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'tarea_politica_padre_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticas()
    {
        return $this->hasMany(TareaPolitica::className(), ['tarea_politica_padre_id' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
	
	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getTipoPolitica() 
	{ 
	   return $this->hasOne(TipoPolitica::className(), ['id_tipo_politica' => 'id_tipo_politica']); 
	} 

    /**
    * @return \yii\db\ActiveQuery
    */
    public function getVariableControl()
    {
        return $this->hasOne(VariableControl::className(), ['id_variable_control' => 'id_variable_control']);
    }


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticaFrecuencias()
    {
        return $this->hasMany(TareaPoliticaFrecuencia::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTiempos()
    {
        return $this->hasMany(Tiempo::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getZonaMaquinaTareaPoliticas()
    {
        return $this->hasMany(ZonaMaquinaTareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }
}
