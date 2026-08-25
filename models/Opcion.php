<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "opcion".
 *
 * @property int $id_opcion
 * @property string $codigo
 * @property string $nombre
 * @property string $texto_ayuda
 * @property string $imagen
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $uso 1=REGISTRO INCIDENTES/ACCIDENTES , 2=ALISTAMIENTO REVISIÓN PREOPERACIONAL, 3=INSTRUMENTOS EVALUACION
 * @property string $valor
 * @property int $default_system
 * @property int $id_empresa
 *
 * @property CampoOpcion[] $campoOpcions
 * @property Campo[] $campos
 */
class Opcion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'opcion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['texto_ayuda'], 'string'],
            [['usuario_id', 'codigo', 'uso', 'id_empresa'], 'required'],
            [['nombre'], 'required', 'message' => 'Tarea es obligatorio.'],
            [['usuario_id', 'activate', 'uso', 'default_system', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 2500],
            [['imagen'], 'string', 'max' => 255],
            [['valor'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_opcion' => 'Id Opcion',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'texto_ayuda' => 'Texto Ayuda',
            'imagen' => 'Imagen',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Estado',
            'uso' => 'Uso',
            'valor' => 'Valor',
            'default_system' => 'Default System',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoOpcions()
    {
        return $this->hasMany(CampoOpcion::className(), ['id_opcion' => 'id_opcion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampos()
    {
        return $this->hasMany(Campo::className(), ['id_campo' => 'id_campo'])->viaTable('campo_opcion', ['id_opcion' => 'id_opcion']);
    }
}