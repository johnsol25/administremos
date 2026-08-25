<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "prueba".
 *
 * @property int $id_prueba
 * @property int $codigo
 * @property string $tipo_prueba
 * @property int $id_evaluador
 * @property int $identificacion_evaluador
 * @property string $nombre_evaluador
 * @property string $apellido_evaluador
 * @property int $id_evaluado
 * @property int $identificacion_evaluado
 * @property string $lugar_expedicion
 * @property string $id_categoria_licencia
 * @property string $fecha_validez_licencia
 * @property string $nombre_evaluado
 * @property string $apellido_evaluado
 * @property string $genero
 * @property string $fecha_nacimiento
 * @property string $correo_electronico
 * @property string $grupo_trabajo
 * @property int $id_empresa
 * @property int $id_definicion_prueba
 * @property string $fecha_realizacion
 * @property int $calificacion
 * @property string $estado_prueba
 * @property string $firma_evaluado
 * @property string $firma_evaluador
 * @property string $observacion
 * @property int $usuario_id
 * @property int $activate
 * @property string $fecha_creacion
 *
 * @property Empresa $empresa
 * @property Empleado $evaluador
 * @property Empleado $evaluado
 * @property Empleado $usuario
 * @property ResultadoPruebaCampo[] $resultadoPruebaCampos
 */
class Prueba extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'prueba';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'tipo_prueba', 'id_evaluador', 'identificacion_evaluador', 'nombre_evaluador', 'apellido_evaluador', 'id_evaluado', 'identificacion_evaluado', 'lugar_expedicion', 'nombre_evaluado', 'apellido_evaluado', 'genero', 'grupo_trabajo', 'id_empresa', 'id_definicion_prueba', 'fecha_realizacion', 'calificacion', 'estado_prueba', 'usuario_id', 'activate'], 'required'],
            [['codigo', 'id_evaluador', 'identificacion_evaluador', 'id_evaluado', 'identificacion_evaluado', 'id_empresa', 'id_definicion_prueba', 'usuario_id', 'activate','id_tipo_prueba'], 'integer'],
            [['calificacion'], 'integer', 'max' => 100],

            [['fecha_validez_licencia', 'fecha_nacimiento', 'fecha_realizacion', 'fecha_creacion'], 'safe'],
            [[ 'firma_evaluado', 'firma_evaluador', 'observacion'], 'string'],
            [['tipo_prueba', 'nombre_evaluador', 'apellido_evaluador', 'lugar_expedicion', 'id_categoria_licencia', 'nombre_evaluado', 'apellido_evaluado', 'genero', 'correo_electronico', 'grupo_trabajo'], 'string', 'max' => 255],
            [['estado_prueba'], 'string', 'max' => 25],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['id_evaluador'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_evaluador' => 'id_empleado']],
            [['id_evaluado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_evaluado' => 'id_empleado']],
            // [['usuario_id'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['usuario_id' => 'id_empleado']],
            [['id_tipo_prueba'], 'exist', 'skipOnError' => true, 'targetClass' => ClaseDocumento::className(), 'targetAttribute' => ['id_tipo_prueba' => 'id_clase_documento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_prueba' => 'Id Prueba',
            'codigo' => 'Consecutivo',
            'tipo_prueba' => 'Tipo Prueba',
            'id_evaluador' => 'Nombre del evaluador',
            'identificacion_evaluador' => 'Identificación Evaluador',
            'nombre_evaluador' => 'Nombre Evaluador',
            'apellido_evaluador' => 'Apellido Evaluador',
            'id_evaluado' => 'Nombre del evaluado',
            'identificacion_evaluado' => 'Nro identificación',
            'lugar_expedicion' => 'Lugar Expedición',
            'id_categoria_licencia' => 'Categoría de la licencia',
            'fecha_validez_licencia' => 'Fecha Validéz Licencia',
            'nombre_evaluado' => 'Nombre Evaluado',
            'apellido_evaluado' => 'Apellido Evaluado',
            'genero' => 'Género',
            'fecha_nacimiento' => 'Fecha Nacimiento',
            'correo_electronico' => 'Correo Electrónico',
            'grupo_trabajo' => 'Empresa',
            'id_empresa' => 'id_Empresa',
            'id_definicion_prueba' => 'Definición Prueba',
            'fecha_realizacion' => 'Fecha Realización',
            'calificacion' => 'Calificación',
            'estado_prueba' => 'Estado Prueba',
            'firma_evaluado' => 'Firma Evaluado',
            'firma_evaluador' => 'Firma Evaluador',
            'observacion' => 'Observación',
            'usuario_id' => 'Usuario creador',
            'activate' => 'Estado',
            'fecha_creacion' => 'Fecha Creación',
            'id_tipo_prueba' => 'Nombre prueba',
        ];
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
    public function getEvaluador()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_evaluador']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEvaluado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_evaluado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'usuario_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultadoPruebaCampos()
    {
        return $this->hasMany(ResultadoPruebaCampo::className(), ['id_prueba' => 'id_prueba']);
    }
}
