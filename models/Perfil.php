<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "perfil".
 *
 * @property int $id_perfil
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property PerfilElementoMenu[] $perfilElementoMenus
 * @property ElementoMenu[] $elementos
 * @property PerfilUsuario[] $perfilUsuarios
 * @property Usuario[] $ids
 */
class Perfil extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'perfil';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_perfil' => 'Id Perfil',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

	public function beforeSave($argumento=null)
	{
		// Tipo letra configuracion sistema
		if(Yii::$app->params['tipo_letra'] == 'none'){
		}
		if(Yii::$app->params['tipo_letra'] == 'uppercase'){
			$this->attributes = array_map('strtoupper',$this->attributes);
		}
		if(Yii::$app->params['tipo_letra'] == 'lowercase'){
			$this->attributes = array_map('strtolower',$this->attributes);
		}
		if(Yii::$app->params['tipo_letra'] == 'capitalize'){
			$this->attributes = array_map('ucwords',$this->attributes);
		}

		return true;
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerfilElementoMenus()
    {
        return $this->hasMany(PerfilElementoMenu::className(), ['id_perfil' => 'id_perfil']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElementos()
    {
        return $this->hasMany(ElementoMenu::className(), ['id_elemento' => 'id_elemento'])->viaTable('perfil_elemento_menu', ['id_perfil' => 'id_perfil']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerfilUsuarios()
    {
        return $this->hasMany(PerfilUsuario::className(), ['id_perfil' => 'id_perfil']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIds()
    {
        return $this->hasMany(Usuario::className(), ['id' => 'id'])->viaTable('perfil_usuario', ['id_perfil' => 'id_perfil']);
    }
}
