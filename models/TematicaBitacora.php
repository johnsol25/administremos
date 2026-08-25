<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tematica_bitacora".
 *
 * @property int $id_tematica_bitacora
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $nivel
 * @property int $tematica_bitacora_padre_id
 * @property int $id_empresa
 *
 * @property CronogramaBitacoraNivel[] $cronogramaBitacoraNivels
 * @property Empresa $empresa
 * @property TematicaBitacora $tematicaBitacoraPadre
 * @property TematicaBitacora[] $tematicaBitacoras
 * @property TematicaBitacoraSubproceso[] $tematicaBitacoraSubprocesos
 */
class TematicaBitacora extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tematica_bitacora';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'nivel', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'nivel', 'tematica_bitacora_padre_id', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
			['tematica_bitacora_padre_id', 'required', 'when' => function($model) {
				return $model->nivel > 1;
			}],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['tematica_bitacora_padre_id'], 'exist', 'skipOnError' => true, 'targetClass' => TematicaBitacora::className(), 'targetAttribute' => ['tematica_bitacora_padre_id' => 'id_tematica_bitacora']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tematica_bitacora' => 'ID Temática Bitácora',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
			'nivel' => 'Nivel',
			'tematica_bitacora_padre_id' => 'Nivel Superior',
			'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacoraNivels()
    {
        return $this->hasMany(CronogramaBitacoraNivel::className(), ['id_tematica_bitacora' => 'id_tematica_bitacora']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTematicaBitacoraPadre()
    {
        return $this->hasOne(TematicaBitacora::className(), ['id_tematica_bitacora' => 'tematica_bitacora_padre_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTematicaBitacoras()
    {
        return $this->hasMany(TematicaBitacora::className(), ['tematica_bitacora_padre_id' => 'id_tematica_bitacora']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTematicaBitacoraSubprocesos()
    {
        return $this->hasMany(TematicaBitacoraSubproceso::className(), ['id_tematica_bitacora' => 'id_tematica_bitacora']);
    }
}
