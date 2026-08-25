<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clasificacion_resultado_esperado".
 *
 * @property int $id_clas_resu_espe
 * @property string $codigo
 * @property string $descripcion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ClasificacionConfiabilidadRrhh[] $clasificacionConfiabilidadRrhhs
 */
class ClasificacionResultadoEsperado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clasificacion_resultado_esperado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'descripcion', 'usuario_id','activate'], 'required'],
            [['descripcion'], 'string'],
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_clas_resu_espe' => 'Id Clasificación Resultado',
            'codigo' => 'Código',
            'descripcion' => 'Descripción',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasificacionConfiabilidadRrhhs()
    {
        return $this->hasMany(ClasificacionConfiabilidadRrhh::className(), ['clas_resu_espe_id' => 'id_clas_resu_espe']);
    }
}
