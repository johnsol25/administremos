<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "causa_basica".
 *
 * @property int $id_causa_basica
 * @property string $codigo
 * @property string $nombre
 * @property string $uso
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Alistamiento[] $alistamientos
 * @property Tarea[] $tareas
 * @property CauBasAccInc[] $cauBasAccIncs
 * @property CauBasInvAccInc[] $cauBasInvAccIncs
 * @property CausaBasicaArea[] $causaBasicaAreas
 * @property CausaBasicaTareaPolitica[] $causaBasicaTareaPoliticas
 * @property CronogramaBitacora[] $cronogramaBitacoras
 * @property PncTarea[] $pncTareas
 */
class CausaBasica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'causa_basica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['uso', 'codigo', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_causa_basica' => 'Id Causa Basica',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'uso' => 'Uso',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlistamientos()
    {
        return $this->hasMany(Alistamiento::className(), ['id_causa_devolucion_patio' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_causa_basica' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCauBasAccIncs()
    {
        return $this->hasMany(CauBasAccInc::className(), ['id_causa_basica' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCauBasInvAccIncs()
    {
        return $this->hasMany(CauBasInvAccInc::className(), ['id_causa_basica' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaBasicaAreas()
    {
        return $this->hasMany(CausaBasicaArea::className(), ['id_causa_basica' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaBasicaTareaPoliticas()
    {
        return $this->hasMany(CausaBasicaTareaPolitica::className(), ['id_causa_basica' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacoras()
    {
        return $this->hasMany(CronogramaBitacora::className(), ['id_causa_basica' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPncTareas()
    {
        return $this->hasMany(PncTarea::className(), ['id_causa_basica' => 'id_causa_basica']);
    }
}
