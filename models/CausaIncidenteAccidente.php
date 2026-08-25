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
 * @property int $id_empresa
 * @property int $activate
 * @property int $uso 1=REGISTRO INCIDENTES/ACCIDENTES , 2=ALISTAMIENTO REVISIÓN PREOPERACIONAL
 * @property int $default_system
 *
 * @property CampoOpcion[] $campoOpcions
 * @property Campo[] $campos
 */
class CausaIncidenteAccidente extends \yii\db\ActiveRecord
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
            [['usuario_id','codigo','nombre','activate','uso','id_empresa'], 'required'],
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'imagen'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_opcion' => 'ID Opción',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'texto_ayuda' => 'Texto Ayuda',
            'imagen' => 'Imagen',
            'usuario_id' => 'Usuario creador',
            'fecha_creacion' => 'Fecha Creación',
            'id_empresa' => 'Id Empresa',
            'activate' => 'Estado',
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
