<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "formulario_atributo".
 *
 * @property int $id_formulario_atributo
 * @property string $codigo
 * @property string $nombre
 * @property string $tipo
 * @property string $texto_ayuda
 * @property string $url
 * @property string $nombre_tabladb
 * @property string $campo_tabladb
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $orden
 *
 * @property CampoFormulario[] $campoFormularios
 * @property Empresa $empresa
 * @property OpcionFormularioAtributo[] $opcionFormularioAtributos
 */
class FormularioAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'formulario_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'tipo', 'usuario_id', 'activate', 'id_empresa', 'orden'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'orden'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 64],
            [['texto_ayuda', 'campo_tabladb'], 'string', 'max' => 255],
			['nombre', 'match', 'pattern' => '/^[a-z_\s]+$/i','message'=>Yii::t('app','No se admiten números ni caracteres especiales (tildes,*,ñ,etc.).')],
            [['tipo'], 'string', 'max' => 20],
            [['url', 'nombre_tabladb'], 'string', 'max' => 100],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_formulario_atributo' => 'Id Formulario Atributo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'tipo' => 'Tipo',
            'texto_ayuda' => 'Texto Ayuda',
            'url' => 'Tabla Básica',
            'nombre_tabladb' => 'Nombre Tabla',
            'campo_tabladb' => 'Campo Tabla Básica',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'orden' => 'Orden',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoFormularios()
    {
        return $this->hasMany(CampoFormulario::className(), ['id_formulario_atributo' => 'id_formulario_atributo']);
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
    public function getOpcionFormularioAtributos()
    {
        return $this->hasMany(OpcionFormularioAtributo::className(), ['id_formulario_atributo' => 'id_formulario_atributo']);
    }
}