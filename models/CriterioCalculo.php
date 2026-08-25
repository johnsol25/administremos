<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "criterio_calculo".
 *
 * @property int $id_criterio_calculo
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_accion1
 * @property int $id_accion2
 *
 * @property Accion $accion1
 * @property Accion $accion2
 */
class CriterioCalculo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'criterio_calculo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_accion1', 'id_accion2'], 'required'],
            [['usuario_id', 'activate', 'id_accion1', 'id_accion2'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_accion1'], 'exist', 'skipOnError' => true, 'targetClass' => Accion::className(), 'targetAttribute' => ['id_accion1' => 'id_accion']],
            [['id_accion2'], 'exist', 'skipOnError' => true, 'targetClass' => Accion::className(), 'targetAttribute' => ['id_accion2' => 'id_accion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_criterio_calculo' => 'Id Criterio Calculo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_accion1' => 'Inicio de vida',
            'id_accion2' => 'Fin de vida',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccion1()
    {
        return $this->hasOne(Accion::className(), ['id_accion' => 'id_accion1']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccion2()
    {
        return $this->hasOne(Accion::className(), ['id_accion' => 'id_accion2']);
    }
}
