<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "perfil_elemento_menu".
 *
 * @property int $id_elemento
 * @property int $id_perfil
 *
 * @property ElementoMenu $elemento
 * @property Perfil $perfil
 */
class PerfilElementoMenu extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'perfil_elemento_menu';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_elemento', 'id_perfil'], 'required'],
            [['id_elemento', 'id_perfil'], 'integer'],
            [['id_elemento', 'id_perfil'], 'unique', 'targetAttribute' => ['id_elemento', 'id_perfil']],
            [['id_elemento'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenu::className(), 'targetAttribute' => ['id_elemento' => 'id_elemento']],
            [['id_perfil'], 'exist', 'skipOnError' => true, 'targetClass' => Perfil::className(), 'targetAttribute' => ['id_perfil' => 'id_perfil']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_elemento' => 'Id Elemento',
            'id_perfil' => 'Id Perfil',
        ];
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
    public function getPerfil()
    {
        return $this->hasOne(Perfil::className(), ['id_perfil' => 'id_perfil']);
    }
}
