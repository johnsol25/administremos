<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "resultado_prueba_campo".
 *
 * @property int $id_resultado_prueba_campo
 * @property int $id_prueba
 * @property string $tematica
 * @property int $peso_tematica
 * @property string $campo
 * @property int $peso_campo
 * @property string $valor
 * @property int $id_definicion_prueba
 * @property int $id_empresa
 * @property string $grupo_trabajo
 * @property int $calificacion
 * @property string $observacion
 * @property int $campo_obligatorio
 */
class ResultadoPruebaCampo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resultado_prueba_campo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_prueba', 'tematica', 'peso_tematica', 'campo', 'peso_campo', 'valor', 'id_definicion_prueba', 'id_empresa', 'grupo_trabajo', 'calificacion', 'campo_obligatorio'], 'required'],
            [['id_prueba', 'peso_tematica', 'peso_campo', 'id_definicion_prueba', 'id_empresa', 'calificacion', 'campo_obligatorio'], 'integer'],
            [['observacion'], 'string'],
            [['tematica', 'valor', 'grupo_trabajo'], 'string', 'max' => 255],
            [['campo'], 'string', 'max' => 1000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_resultado_prueba_campo' => 'Id Resultado Prueba Campo',
            'id_prueba' => 'Id Prueba',
            'tematica' => 'Tematica',
            'peso_tematica' => 'Peso Tematica',
            'campo' => 'Campo',
            'peso_campo' => 'Peso Campo',
            'valor' => 'Valor',
            'id_definicion_prueba' => 'Id Definicion Prueba',
            'id_empresa' => 'Id Empresa',
            'grupo_trabajo' => 'Grupo Trabajo',
            'calificacion' => 'Calificacion',
            'observacion' => 'Observacion',
            'campo_obligatorio' => 'Campo Obligatorio',
        ];
    }
}
