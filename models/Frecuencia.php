<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "frecuencia".
 *
 * @property int $id_frecuencia
 * @property string $codigo
 * @property string $nombre
 * @property int $ponderacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_variable_control
 * @property int $id_sistema_medida
 * @property double $valor
 * @property int $id_empresa
 *
 * @property Empresa $empresa
 * @property SistemaMedida $sistemaMedida
 * @property VariableControl $variableControl
 * @property TareaPoliticaTmaestra[] $tareaPoliticaTmaestras
 * @property TareaPoliticaFrecuencia[] $tareaPoliticaFrecuencias
 * @property TareaPoliticaFrecuenciaActivoWeibull[] $tareaPoliticaFrecuenciaActivoWeibulls
 * @property TareaPoliticaFrecuenciaClaseActivoWeibull[] $tareaPoliticaFrecuenciaClaseActivoWeibulls
 */
class Frecuencia extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'frecuencia';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_variable_control', 'id_sistema_medida', 'id_empresa'], 'required'],
            [['ponderacion', 'usuario_id', 'activate', 'id_variable_control', 'id_sistema_medida', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['valor'], 'number'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['id_sistema_medida'], 'exist', 'skipOnError' => true, 'targetClass' => SistemaMedida::className(), 'targetAttribute' => ['id_sistema_medida' => 'id_sistema_medida']],
            [['id_variable_control'], 'exist', 'skipOnError' => true, 'targetClass' => VariableControl::className(), 'targetAttribute' => ['id_variable_control' => 'id_variable_control']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_frecuencia' => 'Id Frecuencia',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
			'ponderacion' => 'Ponderación(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
			'id_variable_control' => 'Variable Control',
            'id_sistema_medida' => 'Unidad medida',
            'valor' => 'Valor',
            'id_empresa' => 'Id Empresa',
        ];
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
    public function getSistemaMedida()
    {
        return $this->hasOne(SistemaMedida::className(), ['id_sistema_medida' => 'id_sistema_medida']);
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
    public function getTareaPoliticaTmaestras()
    {
        return $this->hasMany(TareaPoliticaTmaestra::className(), ['id_frecuencia' => 'id_frecuencia']);
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticaFrecuencias()
    {
        return $this->hasMany(TareaPoliticaFrecuencia::className(), ['id_frecuencia' => 'id_frecuencia']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticaFrecuenciaActivoWeibulls()
    {
        return $this->hasMany(TareaPoliticaFrecuenciaActivoWeibull::className(), ['id_frecuencia' => 'id_frecuencia']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticaFrecuenciaClaseActivoWeibulls()
    {
        return $this->hasMany(TareaPoliticaFrecuenciaClaseActivoWeibull::className(), ['id_frecuencia' => 'id_frecuencia']);
    }
}
