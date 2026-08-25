<?php

namespace app\models;

use Yii;
use yii\db\Query;

/**
 * This is the model class for table "orden_trabajo".
 *
 * @property int $id_orden_trabajo
 * @property string $codigo
 * @property string $nombre
 * @property string $costo
 * @property string $observacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $cierre_definitivo
 * @property int $id_area
 *
 * @property AuditoriaTarea[] $auditoriaTareas
 * @property Documento[] $documentos
 * @property Area $area
 * @property OrdenTrabajoEmpleado[] $ordenTrabajoEmpleados
 * @property OrdenTrabajoEstado[] $ordenTrabajoEstados
 * @property OrdenTrabajoHerramienta[] $ordenTrabajoHerramientas
 * @property OrdenTrabajoParte[] $ordenTrabajoPartes
 * @property Tarea[] $tareas
 * @property Repuesto[] $repuestos
 */
class OrdenTrabajo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orden_trabajo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_orden_trabajo', 'usuario_id', 'id_area'], 'required'],
            [['id_orden_trabajo', 'usuario_id', 'activate', 'cierre_definitivo', 'id_area'], 'integer'],
            [['costo'], 'number'],
            [['observacion'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
            [['id_orden_trabajo'], 'unique'],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_orden_trabajo' => 'Id Orden Trabajo',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'costo' => 'Costo',
            'observacion' => 'Observacion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'cierre_definitivo' => 'Cierre Definitivo',
            'id_area' => 'Id Area',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAuditoriaTareas()
    {
        return $this->hasMany(AuditoriaTarea::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasMany(Documento::className(), ['id_orden' => 'id_orden_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArea()
    {
        return $this->hasOne(Area::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajoEmpleados()
    {
        return $this->hasMany(OrdenTrabajoEmpleado::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajoEstados()
    {
        return $this->hasMany(OrdenTrabajoEstado::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajoHerramientas()
    {
        return $this->hasMany(OrdenTrabajoHerramienta::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajoPartes()
    {
        return $this->hasMany(OrdenTrabajoParte::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRepuestos()
    {
        return $this->hasMany(Repuesto::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }
}