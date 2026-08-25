<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "activo_atributo".
 *
 * @property int $id_activo_atributo
 * @property string $nombre
 * @property string $tipo
 * @property string $texto_ayuda
 * @property int $proceso 1-Creacion 2-Caracterización 3-Clasificación
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $orden
 *
 * @property ActivoActivoAtributo $activoActivoAtributo
 * @property OpcionesActivoAtributo[] $opcionesActivoAtributos
 */
class ActivoAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'activo_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'tipo', 'proceso', 'usuario_id', 'activate', 'id_empresa', 'orden'], 'required'],
            [['proceso', 'usuario_id', 'activate', 'id_empresa', 'orden'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre', 'texto_ayuda'], 'string', 'max' => 255],
            [['tipo'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_activo_atributo' => 'Id Activo Atributo',
            'nombre' => 'Nombre',
            'tipo' => 'Tipo',
            'texto_ayuda' => 'Texto Ayuda',
            'proceso' => 'Etapa',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivoActivoAtributo()
    {
        return $this->hasOne(ActivoActivoAtributo::className(), ['id_activo_atributo' => 'id_activo_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOpcionesActivoAtributos()
    {
        return $this->hasMany(OpcionesActivoAtributo::className(), ['id_activo_atributo' => 'id_activo_atributo']);
    }
}
