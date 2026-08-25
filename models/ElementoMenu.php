<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "elemento_menu".
 *
 * @property int $id_elemento
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $elemento_padre_id
 * @property string $url
 * @property string $imagen
 * @property int $menu
 *
 * @property CronogramaImplementacionPesv[] $cronogramaImplementacionPesvs
 * @property ElementoMenu $elementoPadre
 * @property ElementoMenu[] $elementoMenus
 * @property ElementoMenuAgrupacion[] $elementoMenuAgrupacions
 * @property Agrupacion[] $agrupacions
 * @property ElementoMenuCampo[] $elementoMenuCampos
 * @property Campo[] $campos
 * @property ElementoMenuPermiso[] $elementoMenuPermisos
 * @property Permiso[] $permisos
 * @property PerfilElementoMenu[] $perfilElementoMenus
 * @property Perfil[] $perfils
 */
class ElementoMenu extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elemento_menu';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id'], 'required'],
            [['usuario_id', 'activate', 'elemento_padre_id', 'menu'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
            [['url', 'imagen'], 'string', 'max' => 30],
            [['elemento_padre_id'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenu::className(), 'targetAttribute' => ['elemento_padre_id' => 'id_elemento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_elemento' => 'Id Elemento',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'elemento_padre_id' => 'Elemento Padre ID',
            'url' => 'Url',
            'imagen' => 'Imagen',
            'menu' => 'Menu',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaImplementacionPesvs()
    {
        return $this->hasMany(CronogramaImplementacionPesv::className(), ['id_elemento' => 'id_elemento']);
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
    public function getElementoMenus()
    {
        return $this->hasMany(ElementoMenu::className(), ['elemento_padre_id' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElementoMenuAgrupacions()
    {
        return $this->hasMany(ElementoMenuAgrupacion::className(), ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAgrupacions()
    {
        return $this->hasMany(Agrupacion::className(), ['id_agrupacion' => 'id_agrupacion'])->viaTable('elemento_menu_agrupacion', ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElementoMenuCampos()
    {
        return $this->hasMany(ElementoMenuCampo::className(), ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampos()
    {
        return $this->hasMany(Campo::className(), ['id_campo' => 'id_campo'])->viaTable('elemento_menu_campo', ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElementoMenuPermisos()
    {
        return $this->hasMany(ElementoMenuPermiso::className(), ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPermisos()
    {
        return $this->hasMany(Permiso::className(), ['id_permiso' => 'id_permiso'])->viaTable('elemento_menu_permiso', ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerfilElementoMenus()
    {
        return $this->hasMany(PerfilElementoMenu::className(), ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerfils()
    {
        return $this->hasMany(Perfil::className(), ['id_perfil' => 'id_perfil'])->viaTable('perfil_elemento_menu', ['id_elemento' => 'id_elemento']);
    }
}
