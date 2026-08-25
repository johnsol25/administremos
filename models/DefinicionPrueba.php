<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "definicion_prueba".
 *
 * @property int $id_definicion_prueba
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_tipo_prueba
 * @property int $admision 0-SI pertenece a admisión, 1-NO pertenece a admision
 * @property int $encuesta 0-SI pertenece a encuesta, 1- NO pertenece a encuesta
 * @property string $calificacion_minima 
 *
 * @property ClaseDocumento $tipoPrueba
 * @property DefinicionPruebaCargo[] $definicionPruebaCargos
 * @property DefinicionPruebaTematica[] $definicionPruebaTematicas
 * @property EleMenCamDefPru[] $eleMenCamDefPrus
 * @property Prueba[] $pruebas
 */
class DefinicionPrueba extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'definicion_prueba';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_tipo_prueba','calificacion_minima'], 'required'],
            [['usuario_id', 'activate', 'id_tipo_prueba', 'admision', 'encuesta'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['calificacion_minima'], 'number'], 
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_tipo_prueba'], 'exist', 'skipOnError' => true, 'targetClass' => ClaseDocumento::className(), 'targetAttribute' => ['id_tipo_prueba' => 'id_clase_documento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_definicion_prueba' => 'Id Definicion Prueba',
            'codigo' => 'Código',
            'nombre' => 'Nombre Prueba',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_tipo_prueba' => 'Tipo Prueba',
            'admision' => '0-SI pertenece a admisión, 1-NO pertenece a admision',
            'encuesta' => '0-SI pertenece a encuesta, 1- NO pertenece a encuesta',
            'calificacion_minima' => 'Calificación Mínima', 
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoPrueba()
    {
        return $this->hasOne(ClaseDocumento::className(), ['id_clase_documento' => 'id_tipo_prueba']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefinicionPruebaCargos()
    {
        return $this->hasMany(DefinicionPruebaCargo::className(), ['id_definicion_prueba' => 'id_definicion_prueba']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefinicionPruebaTematicas()
    {
        return $this->hasMany(DefinicionPruebaTematica::className(), ['id_definicion_prueba' => 'id_definicion_prueba']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEleMenCamDefPrus()
    {
        return $this->hasMany(EleMenCamDefPru::className(), ['id_definicion_prueba' => 'id_definicion_prueba']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPruebas()
    {
        return $this->hasMany(Prueba::className(), ['id_definicion_prueba' => 'id_definicion_prueba']);
    }
}
