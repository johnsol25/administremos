<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_atributo".
 *
 * @property int $id_parte_atributo
 * @property string $codigo
 * @property string $nombre
 * @property string $tipo
 * @property string $texto_ayuda
 * @property int $proceso 1-Creacion 2-Caracterización 3-Clasificación
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $orden
 * @property int $default_system 
 *
 * @property OpcionesParteAtributo[] $opcionesParteAtributos
 * @property ParteParteAtributo[] $parteParteAtributos
 * @property Parte[] $partes
 */
class ParteAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['proceso', 'usuario_id', 'nombre','activate', 'id_empresa', 'orden', 'tipo'], 'required'],
            [['proceso', 'usuario_id', 'activate', 'id_empresa', 'orden', 'default_system'], 'integer'],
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
            'id_parte_atributo' => 'Id Parte Atributo',
            'nombre' => 'Nombre',
            'tipo' => 'Tipo Campo',
            'texto_ayuda' => 'Texto Ayuda',
            'proceso' => 'Etapa',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'orden' => 'Orden',
			'default_system' => 'Default System',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOpcionesParteAtributos()
    {
        return $this->hasMany(OpcionesParteAtributo::className(), ['id_parte_atributo' => 'id_parte_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteParteAtributos()
    {
        return $this->hasMany(ParteParteAtributo::className(), ['id_parte_atributo' => 'id_parte_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartes()
    {
        return $this->hasMany(Parte::className(), ['id_parte' => 'id_parte'])->viaTable('parte_parte_atributo', ['id_parte_atributo' => 'id_parte_atributo']);
    }
}
