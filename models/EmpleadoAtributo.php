<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado_atributo".
 *
 * @property int $id_empleado_atributo
 * @property string $nombre
 * @property string $tipo
 * @property string $texto_ayuda
 * @property int $proceso 1-Creacion 2-Caracterización 3-Clasificación
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $orden
 * @property string $codigo
 *
 * @property Empresa $empresa
 * @property EmpleadoEmpleadoAtributo[] $empleadoEmpleadoAtributos
 * @property Empleado[] $empleados
 * @property OpcionesEmpleadoAtributo[] $opcionesEmpleadoAtributos
 */
class EmpleadoAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'tipo', 'usuario_id', 'activate', 'id_empresa', 'orden','proceso'], 'required'],
            [['proceso', 'usuario_id', 'activate', 'id_empresa', 'orden'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre', 'texto_ayuda'], 'string', 'max' => 255],
            [['tipo'], 'string', 'max' => 20],
            [['codigo'], 'string', 'max' => 6],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado_atributo' => 'Id Empleado Atributo',
            'nombre' => 'Nombre',
            'tipo' => 'Tipo',
            'texto_ayuda' => 'Texto Ayuda',
            'proceso' => 'Etapa',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'orden' => 'Orden',
        ];
    }

	public function beforeSave($argumento=null)
	{
		// Tipo letra configuracion sistema
		if(Yii::$app->params['tipo_letra'] == 'none'){
		}
		// if(Yii::$app->params['tipo_letra'] == 'uppercase'){
			// $this->attributes = array_map('strtoupper',$this->attributes);
		// }
		// if(Yii::$app->params['tipo_letra'] == 'lowercase'){
			// $this->attributes = array_map('strtolower',$this->attributes);
		// }
		// if(Yii::$app->params['tipo_letra'] == 'capitalize'){
			// $this->attributes = array_map('ucwords',$this->attributes);
		// }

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
    public function getEmpleadoEmpleadoAtributos()
    {
        return $this->hasMany(EmpleadoEmpleadoAtributo::className(), ['id_empleado_atributo' => 'id_empleado_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_empleado' => 'id_empleado'])->viaTable('empleado_empleado_atributo', ['id_empleado_atributo' => 'id_empleado_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOpcionesEmpleadoAtributos()
    {
        return $this->hasMany(OpcionesEmpleadoAtributo::className(), ['id_empleado_atributo' => 'id_empleado_atributo']);
    }
}
