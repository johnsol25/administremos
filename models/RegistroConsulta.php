<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "registro_consulta".
 *
 * @property int $id_registro_consulta
 * @property string $nro_consulta
 * @property int $id_empleado
 * @property string $fuente
 * @property int $usuario_id
 * @property string $fecha_creacion
 *
 * @property Documento[] $documentos
 */
class RegistroConsulta extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'registro_consulta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nro_consulta', 'id_empleado', 'fuente', 'usuario_id'], 'required'],
            [['nro_consulta', 'id_empleado', 'usuario_id'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['fuente'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_registro_consulta' => 'Id Registro Consulta',
            'nro_consulta' => 'Nro Consulta',
            'id_empleado' => 'Empleado',
            'fuente' => 'Fuente',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasMany(Documento::className(), ['id_registro_consulta' => 'id_registro_consulta']);
    }
}
