<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "formulario".
 *
 * @property int $id_formulario
 * @property string $codigo
 * @property string $nombre
 * @property string $texto_ayuda
 * @property string $imagen
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $id_elemento
 * @property int $elemento_padre_id
 *
 * @property CampoFormulario[] $campoFormularios
 * @property ElementoMenu $elementoPadre
 * @property ElementoMenu $elemento
 * @property Empresa $empresa
 */
class Formulario extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'formulario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'id_elemento', 'elemento_padre_id'], 'required'],
            [['texto_ayuda'], 'string'],
            [['usuario_id', 'activate', 'id_empresa', 'id_elemento', 'elemento_padre_id'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'imagen'], 'string', 'max' => 255],
			['nombre', 'match', 'pattern' => '/^[a-z_\s]+$/i','message'=>Yii::t('app','No se admiten números ni caracteres especiales (tildes,*,ñ,etc.).')],
            [['elemento_padre_id'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenu::className(), 'targetAttribute' => ['elemento_padre_id' => 'id_elemento']],
            [['id_elemento'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenu::className(), 'targetAttribute' => ['id_elemento' => 'id_elemento']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_formulario' => 'Id Formulario',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'texto_ayuda' => 'Texto Ayuda',
            'imagen' => 'Imagen',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'id_elemento' => 'Menu',
            'elemento_padre_id' => 'Menu Padre',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoFormularios()
    {
        return $this->hasMany(CampoFormulario::className(), ['id_formulario' => 'id_formulario']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElementoPadre()
    {
        return $this->hasOne(ElementoMenu::className(), ['id_elemento' => 'elemento_padre_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElemento()
    {
        return $this->hasOne(ElementoMenu::className(), ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }
}