<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "novedad".
 *
 * @property int $id_novedad
 * @property string $codigo
 * @property string $fecha_inicio
 * @property string $fecha_fin
 * @property int $empleado_id
 * @property int $clas_conf_rrhh_id
 * @property string $observaciones
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property string $valor_desincentivo
 * @property string $valor_descontado
 *
 * @property ClasificacionConfiabilidadRrhh $clasConfRrhh
 * @property Empleado $empleado
 */
class Novedad extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'novedad';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'fecha_inicio', 'fecha_fin', 'empleado_id', 'clas_conf_rrhh_id', 'observaciones', 'usuario_id'], 'required'],
            [['observaciones'], 'string'],
            [['fecha_inicio', 'fecha_fin', 'fecha_creacion'], 'safe'],
			[['empleado_id', 'clas_conf_rrhh_id', 'usuario_id','activate'], 'integer'], 
            [['codigo'], 'string', 'max' => 6],
            [['valor_desincentivo'], 'number','min' => 0, 'max' => 10000000], 
            [['valor_descontado'], 'number','min' => 0, 'max' => 10000000], 
            [['clas_conf_rrhh_id'], 'exist', 'skipOnError' => true, 'targetClass' => ClasificacionConfiabilidadRrhh::className(), 'targetAttribute' => ['clas_conf_rrhh_id' => 'id_clas_conf_rrhh']],
            [['empleado_id'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['empleado_id' => 'id_empleado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_novedad' => 'Id Novedad',
            'codigo' => 'Código',
            'fecha_inicio' => 'Fecha Inicio novedad',
            'fecha_fin' => 'Fecha Fin novedad',
            'empleado_id' => 'Código - Nombre y apellido Funcionario',
            'clas_conf_rrhh_id' => 'Factor Calificación confiabilidad humana',
            'observaciones' => 'Observaciones',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'valor_desincentivo' => 'Valor Desincentivo por novedad (%)',
            'valor_descontado' => 'valor descontado del bono ($)',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasConfRrhh()
    {
        return $this->hasOne(ClasificacionConfiabilidadRrhh::className(), ['id_clas_conf_rrhh' => 'clas_conf_rrhh_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'empleado_id']);
    }
}
