<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campo".
 *
 * @property int $id_campo
 * @property string $codigo
 * @property string $nombre
 * @property string $tipo_campo
 * @property string $tipo_dato
 * @property string $label
 * @property string $texto_ayuda
 * @property string $validacion
 * @property string $imagen
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $tipo_instrumento
 * @property int $id_tematica
 * @property string $nombre_tabladb
 * @property string $campo_tabladb
 * @property int $id_empresa
 *
 * @property Tematica $tematica
 * @property Empresa $empresa
 * @property CampoCargo[] $campoCargos
 * @property CampoOpcion[] $campoOpcions
 * @property Opcion[] $opcions
 * @property CampoPadre[] $campoPadres
 * @property CampoPadre[] $campoPadres0
 * @property CampoTareaTeorica[] $campoTareaTeoricas
 * @property ElementoMenuCampo[] $elementoMenuCampos
 * @property TipoAlistamientoCampo[] $tipoAlistamientoCampos
 * @property TipoAlistamiento[] $tipoAlistamientos
 */
class Campo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'campo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'usuario_id', 'tipo_instrumento', 'id_tematica','tipo_campo','nombre','label','id_empresa'], 'required'],
            [['texto_ayuda', 'validacion'], 'string'],
            [['usuario_id', 'activate', 'tipo_instrumento', 'id_tematica', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'label', 'imagen'], 'string', 'max' => 1000],
            [['tipo_campo', 'tipo_dato'], 'string', 'max' => 20],
            // [['id_tematica'], 'exist', 'skipOnError' => true, 'targetClass' => Tematica::className(), 'targetAttribute' => ['id_tematica' => 'id_tematica']],
            [['nombre_tabladb', 'campo_tabladb'], 'string', 'max' => 255],
			[['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
		];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_campo' => 'Id Campo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'tipo_campo' => 'Tipo Campo',
            'tipo_dato' => 'Tipo Dato',
            'label' => 'Pregunta',
            'texto_ayuda' => 'Texto Ayuda',
            'validacion' => 'Validación',
            'imagen' => 'Imagen',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'tipo_instrumento' => 'Tipo Instrumento',
            'id_tematica' => 'Temática',
            'nombre_tabladb' => 'Nombre Tabla Básica',
            'campo_tabladb' => 'Campo Tabla Básica',
			'id_empresa' => 'Id Empresa',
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
    public function getTematica()
    {
        return $this->hasOne(Tematica::className(), ['id_tematica' => 'id_tematica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoCargos()
    {
        return $this->hasMany(CampoCargo::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoOpcions()
    {
        return $this->hasMany(CampoOpcion::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoPadres()
    {
        return $this->hasMany(CampoPadre::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoPadres0()
    {
        return $this->hasMany(CampoPadre::className(), ['campo_padre_id' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOpcions()
    {
        return $this->hasMany(Opcion::className(), ['id_opcion' => 'id_opcion'])->viaTable('campo_opcion', ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoTareaTeoricas()
    {
        return $this->hasMany(CampoTareaTeorica::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElementoMenuCampos()
    {
        return $this->hasMany(ElementoMenuCampo::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAlistamientoCampos()
    {
        return $this->hasMany(TipoAlistamientoCampo::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAlistamientos()
    {
        return $this->hasMany(TipoAlistamiento::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento'])->viaTable('tipo_alistamiento_campo', ['id_campo' => 'id_campo']);
    }
}
