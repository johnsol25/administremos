<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cronograma_implementacion_pesv".
 *
 * @property int $id_cronograma_implementacion_pesv
 * @property string $codigo
 * @property string $actividad
 * @property string $estado
 * @property string $fecha_inicio
 * @property string $fecha_terminacion_inicial
 * @property string $fecha_terminacion
 * @property string $responsable_principal
 * @property string $entregable
 * @property string $observacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_elemento
 * @property int $id_version_pesv
 *
 * @property VersionPesv $versionPesv
 * @property ElementoMenu $elemento
 */
class CronogramaImplementacionPesv extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cronograma_implementacion_pesv';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['actividad', 'estado', 'fecha_inicio', 'responsable_principal', 'entregable', 'usuario_id', 'id_elemento', 'id_version_pesv'], 'required'],
            [['actividad', 'entregable', 'observacion'], 'string'],
            [['fecha_inicio', 'fecha_terminacion', 'fecha_creacion'], 'safe'],
            [['usuario_id', 'activate', 'id_elemento', 'id_version_pesv'], 'integer'],
            [['codigo'], 'string', 'max' => 50],
            [['estado'], 'string', 'max' => 30],
            [['responsable_principal'], 'string', 'max' => 255],
            [['id_version_pesv'], 'exist', 'skipOnError' => true, 'targetClass' => VersionPesv::className(), 'targetAttribute' => ['id_version_pesv' => 'id_version_pesv']],
            [['id_elemento'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenu::className(), 'targetAttribute' => ['id_elemento' => 'id_elemento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cronograma_implementacion_pesv' => 'Id Cronograma Implementacion Pesv',
            'codigo' => 'Codigo',
            'actividad' => 'Actividad',
            'estado' => 'Estado',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_terminacion_inicial' => 'Fecha Terminacion Inicial',
            'fecha_terminacion' => 'Fecha Terminacion',
            'responsable_principal' => 'Responsable Principal',
            'entregable' => 'Entregable',
            'observacion' => 'Observacion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_elemento' => 'Id Elemento',
            'id_version_pesv' => 'Id Version Pesv',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVersionPesv()
    {
        return $this->hasOne(VersionPesv::className(), ['id_version_pesv' => 'id_version_pesv']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElemento()
    {
        return $this->hasOne(ElementoMenu::className(), ['id_elemento' => 'id_elemento']);
    }

    public function getNombre(){
        return $this->elemento->nombre;
    }
}
