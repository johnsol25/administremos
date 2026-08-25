<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "nota_ayuda".
 *
 * @property int $id_nota_ayuda
 * @property int $id_elemento
 * @property string $nota
 * @property int $orden 
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ElementoMenu $elemento
 */
class NotaAyuda extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'nota_ayuda';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_elemento', 'nota', 'usuario_id', 'activate', 'orden'], 'required'],
            [['id_elemento', 'usuario_id', 'activate', 'orden'], 'integer'],
            [['nota'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_elemento'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenu::className(), 'targetAttribute' => ['id_elemento' => 'id_elemento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_nota_ayuda' => 'Id Nota Ayuda',
            'id_elemento' => 'Id Elemento',
            'nota' => 'Nota',
			'orden' => 'orden',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElemento()
    {
        return $this->hasOne(ElementoMenu::className(), ['id_elemento' => 'id_elemento']);
    }
}
