<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "plan_trabajo_tarea".
 *
 * @property int $id_plan_trabajo_tarea
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property Documento[] $documentos
 * @property PlanTrabajoTareaTareaTeorica[] $planTrabajoTareaTareaTeoricas
 */
class PlanTrabajoTarea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'plan_trabajo_tarea';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_plan_trabajo_tarea' => 'Id Plan Trabajo Tarea',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasMany(Documento::className(), ['id_plan_trabajo_tarea' => 'id_plan_trabajo_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlanTrabajoTareaTareaTeoricas()
    {
        return $this->hasMany(PlanTrabajoTareaTareaTeorica::className(), ['id_plan_trabajo_tarea' => 'id_plan_trabajo_tarea']);
    }
}
