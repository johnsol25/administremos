<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "variable_control".
 *
 * @property int $id_variable_control
 * @property string $codigo
 * @property string $nombre
 * @property int $id_sistema_medida
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property string $uso
 * @property int $ponderacion
 * @property int $activate
 * @property int $id_empresa

 *
 * @property SistemaMedida $sistemaMedida 
 * @property VariableControlActivo[] $variableControlActivos
 */
class VariableControl extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'variable_control';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'id_sistema_medida'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'id_sistema_medida', 'ponderacion'], 'integer'],
            [['fecha_creacion', 'uso'], 'safe'],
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
            'id_variable_control' => 'Id Variable Control',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'id_sistema_medida' => 'unidad medida',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'uso' => 'Uso',
            'ponderacion' => 'Ponderación(%)',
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
    public function getVariableControlActivos()
    {
        return $this->hasMany(VariableControlActivo::className(), ['id_variable_control' => 'id_variable_control']);
    }
}
