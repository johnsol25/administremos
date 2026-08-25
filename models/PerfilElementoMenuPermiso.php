<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "perfil_elemento_menu_permiso".
 *
 * @property int $id_elemento
 * @property int $id_permiso
 * @property int $id_perfil
 *
 * @property PerfilElementoMenu $elemento
 * @property Permiso $permiso
 */
class PerfilElementoMenuPermiso extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'perfil_elemento_menu_permiso';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_elemento', 'id_permiso', 'id_perfil'], 'required'],
            [['id_elemento', 'id_permiso', 'id_perfil'], 'integer'],
            [['id_elemento', 'id_permiso', 'id_perfil'], 'unique', 'targetAttribute' => ['id_elemento', 'id_permiso', 'id_perfil']],
            [['id_elemento', 'id_perfil'], 'exist', 'skipOnError' => true, 'targetClass' => PerfilElementoMenu::className(), 'targetAttribute' => ['id_elemento' => 'id_elemento', 'id_perfil' => 'id_perfil']],
            [['id_permiso'], 'exist', 'skipOnError' => true, 'targetClass' => Permiso::className(), 'targetAttribute' => ['id_permiso' => 'id_permiso']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_elemento' => 'Id Elemento',
            'id_permiso' => 'Id Permiso',
            'id_perfil' => 'Id Perfil',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElemento()
    {
        return $this->hasOne(PerfilElementoMenu::className(), ['id_elemento' => 'id_elemento', 'id_perfil' => 'id_perfil']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPermiso()
    {
        return $this->hasOne(Permiso::className(), ['id_permiso' => 'id_permiso']);
    }
}
