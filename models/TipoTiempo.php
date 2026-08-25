<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_tiempo".
 *
 * @property int $id_tipo_tiempo
 * @property string $codigo
 * @property string $nombre
 * @property string $tipo
 * @property double $ponderacion_min
 * @property double $ponderacion_max
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 */
class TipoTiempo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_tiempo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'tipo', 'usuario_id', 'activate', 'id_empresa'], 'required'],
			[['ponderacion_min', 'ponderacion_max'], 'number'],	
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'tipo'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_tiempo' => 'Id Tipo Tiempo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'tipo' => 'Tipo',
            'ponderacion_min' => 'Ponderación Min(%)',
            'ponderacion_max' => 'Ponderación Max(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }
}
