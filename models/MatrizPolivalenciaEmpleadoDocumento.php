<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "matriz_polivalencia_empleado_documento".
 *
 * @property int $id_matriz_polivalencia_empleado_documento
 * @property int $id_matriz_polivalencia_empleado
 * @property string $nombre
 * @property string $archivo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property MatrizPolivalenciaEmpleado $matrizPolivalenciaEmpleado
 */
class MatrizPolivalenciaEmpleadoDocumento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'matriz_polivalencia_empleado_documento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_matriz_polivalencia_empleado', 'nombre', 'archivo', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['id_matriz_polivalencia_empleado', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['nombre', 'archivo'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_matriz_polivalencia_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => MatrizPolivalenciaEmpleado::className(), 'targetAttribute' => ['id_matriz_polivalencia_empleado' => 'id_matriz_polivalencia_empleado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_matriz_polivalencia_empleado_documento' => 'Id Matriz Polivalencia Empleado Documento',
            'id_matriz_polivalencia_empleado' => 'Id Matriz Polivalencia Empleado',
            'nombre' => 'Nombre',
            'archivo' => 'Archivo',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMatrizPolivalenciaEmpleado()
    {
        return $this->hasOne(MatrizPolivalenciaEmpleado::className(), ['id_matriz_polivalencia_empleado' => 'id_matriz_polivalencia_empleado']);
    }
}
