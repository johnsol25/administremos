<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "password_resets".
 *
 * @property int $id_password_resets
 * @property string $email
 * @property string $token
 * @property string $identificacion
 * @property string $expiry
 * @property string $fecha_creacion
 * @property int $activate
 */
class PasswordResets extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'password_resets';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email', 'token', 'identificacion', 'expiry', 'activate'], 'required'],
            [['expiry', 'fecha_creacion'], 'safe'],
            [['activate'], 'integer'],
            [['email', 'token'], 'string', 'max' => 255],
            [['identificacion'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_password_resets' => 'Id Password Resets',
            'email' => 'Email',
            'token' => 'Token',
            'identificacion' => 'Identificacion',
            'expiry' => 'Expiry',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }
}
