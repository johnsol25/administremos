<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "matriz_polivalencia_empleado".
 *
 * @property int $id_matriz_polivalencia_empleado
 * @property int $id_tarea_teorica
 * @property int $id_empleado
 * @property int $valor_competencia
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property Empleado $empleado
 * @property Empresa $empresa
 * @property TareaTeorica $tareaTeorica
 * @property MatrizPolivalenciaEmpleadoDocumento[] $matrizPolivalenciaEmpleadoDocumentos
 */
class MatrizPolivalenciaEmpleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'matriz_polivalencia_empleado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_teorica', 'id_empleado', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['id_tarea_teorica', 'id_empleado', 'valor_competencia', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_matriz_polivalencia_empleado' => 'Id Matriz Polivalencia Empleado',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'id_empleado' => 'Id Empleado',
            'valor_competencia' => 'Valor Competencia',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado']);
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
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMatrizPolivalenciaEmpleadoDocumentos()
    {
        return $this->hasMany(MatrizPolivalenciaEmpleadoDocumento::className(), ['id_matriz_polivalencia_empleado' => 'id_matriz_polivalencia_empleado']);
    }
}
