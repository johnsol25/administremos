<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "usuario".
 *
 * @property int $id
 * @property string $id_usuario
 * @property string $password
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $app
 *
 * @property ObservacionTarea[] $observacionTareas
 * @property PerfilUsuario[] $perfilUsuarios
 * @property Perfil[] $perfils
 * @property UsuarioEmpleado[] $usuarioEmpleados
 * @property Empleado[] $empleados
 */
class Usuario extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usuario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_usuario', 'usuario_id'], 'required'],
            [['usuario_id', 'activate', 'app'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_usuario', 'password'], 'string', 'max' => 50],
            [['id_usuario'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_usuario' => 'Id Usuario',
            'password' => 'Password',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'app' => 'App',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getObservacionTareas()
    {
        return $this->hasMany(ObservacionTarea::className(), ['usuario_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerfilUsuarios()
    {
        return $this->hasMany(PerfilUsuario::className(), ['id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerfils()
    {
        return $this->hasMany(Perfil::className(), ['id_perfil' => 'id_perfil'])->viaTable('perfil_usuario', ['id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsuarioEmpleados()
    {
        return $this->hasMany(UsuarioEmpleado::className(), ['id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_empleado' => 'id_empleado'])->viaTable('usuario_empleado', ['id' => 'id']);
    }
}
