<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campo_padre".
 *
 * @property int $id_campo_padre
 * @property int $id_campo
 * @property int $id_opcion
 * @property string $nombre_tabladb_opcion 
 * @property int $campo_padre_id
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Campo $campo
 * @property CampoPadre $campoPadre
 * @property Opcion $opcion
 */
class CampoPadre extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'campo_padre';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_campo', 'id_opcion', 'campo_padre_id', 'usuario_id', 'activate'], 'required'],
            [['id_campo', 'id_opcion', 'campo_padre_id', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
			[['nombre_tabladb_opcion'], 'string', 'max' => 255], 
            [['id_campo'], 'exist', 'skipOnError' => true, 'targetClass' => Campo::className(), 'targetAttribute' => ['id_campo' => 'id_campo']],
            [['campo_padre_id'], 'exist', 'skipOnError' => true, 'targetClass' => Campo::className(), 'targetAttribute' => ['campo_padre_id' => 'id_campo']],
            [['id_opcion'], 'exist', 'skipOnError' => true, 'targetClass' => Opcion::className(), 'targetAttribute' => ['id_opcion' => 'id_opcion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_campo_padre' => 'Id Campo Padre',
            'id_campo' => 'Id Campo',
            'id_opcion' => 'Id Opcion',
			'nombre_tabladb_opcion' => 'Nombre Tabladb Opcion', 
            'campo_padre_id' => 'Campo Padre ID',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampo()
    {
        return $this->hasOne(Campo::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoPadre()
    {
        return $this->hasOne(Campo::className(), ['id_campo' => 'campo_padre_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOpcion()
    {
        return $this->hasOne(Opcion::className(), ['id_opcion' => 'id_opcion']);
    }
}
