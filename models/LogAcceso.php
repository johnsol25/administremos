<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "log_acceso".
 *
 * @property int $id_log_acceso
 * @property int $id_usuario
 * @property string $fecha_inicio_sesion
 * @property string $fecha_fin_sesion
 * @property int $id_perfil
 * @property string $ip
 * @property string $navegador
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 */
class LogAcceso extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_acceso';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_usuario', 'id_perfil', 'ip', 'navegador', 'activate', 'id_empresa'], 'required'],
            [['id_usuario', 'id_perfil', 'activate', 'id_empresa'], 'integer'],
            [['fecha_inicio_sesion', 'fecha_fin_sesion', 'fecha_creacion'], 'safe'],
            [['ip'], 'string', 'max' => 50],
            [['navegador'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_log_acceso' => 'Id Log Acceso',
            'id_usuario' => 'Id Usuario',
            'fecha_inicio_sesion' => 'Fecha Inicio Sesion',
            'fecha_fin_sesion' => 'Fecha Fin Sesion',
            'id_perfil' => 'Id Perfil',
            'ip' => 'Ip',
            'navegador' => 'Navegador',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_empresa' => 'Id Empresa',
        ];
    }
}
