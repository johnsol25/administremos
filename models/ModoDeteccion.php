<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "modo_deteccion".
 *
 * @property int $id_modo_deteccion
 * @property string $codigo
 * @property string $nombre
 * @property string $uso
 * @property int $ponderacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property string $cod_system
 *
 * @property Alistamiento[] $alistamientos
 * @property Empresa $empresa
 * @property ModoDeteccionArea[] $modoDeteccionAreas
 */
class ModoDeteccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'modo_deteccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'uso', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['uso', 'ponderacion', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo', 'cod_system'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_modo_deteccion' => 'Id Modo Detección',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'uso' => 'Uso',
			'ponderacion' => 'Ponderacion(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
			'id_empresa' => 'Id Empresa',
            'cod_system' => 'cod system',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlistamientos()
    {
        return $this->hasMany(Alistamiento::className(), ['id_modo_deteccion' => 'id_modo_deteccion']);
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
    public function getModoDeteccionAreas()
    {
        return $this->hasMany(ModoDeteccionArea::className(), ['id_modo_deteccion' => 'id_modo_deteccion']);
    }
}