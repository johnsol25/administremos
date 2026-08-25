<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_politica".
 *
 * @property int $id_tipo_politica
 * @property string $codigo
 * @property string $nombre
 * @property int $ponderacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $id_politica
 * @property string $tipos_politica_paralelo
 *
 * @property EmpleadoHorario[] $empleadoHorarios
 * @property TareaPolitica[] $tareaPoliticas
 * @property Empresa $empresa
 * @property Politica $politica
 */
class TipoPolitica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_politica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'usuario_id', 'activate', 'id_empresa', 'id_politica'], 'required'],
            [['ponderacion', 'usuario_id', 'activate', 'id_empresa', 'id_politica'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            // [['tipos_politica_paralelo'], 'string', 'max' => 50],	// Se quita porque genera problemas por ser select2 multiple
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['id_politica'], 'exist', 'skipOnError' => true, 'targetClass' => Politica::className(), 'targetAttribute' => ['id_politica' => 'id_politica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_politica' => 'Id Tipo Politica',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
			'ponderacion' => 'Ponderación(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'id_empresa',
            'id_politica' => 'Política',
            'tipos_politica_paralelo' => 'Tipos Política Paralelo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoHorarios()
    {
        return $this->hasMany(EmpleadoHorario::className(), ['id_tipo_politica' => 'id_tipo_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticas()
    {
        return $this->hasMany(TareaPolitica::className(), ['id_tipo_politica' => 'id_tipo_politica']);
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
    public function getPolitica()
    {
        return $this->hasOne(Politica::className(), ['id_politica' => 'id_politica']);
    }
}
