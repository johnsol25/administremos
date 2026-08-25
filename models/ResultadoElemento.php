<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "resultado_elemento".
 *
 * @property int $id_resultado
 * @property string $valor
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $id_elemento
 * @property int $id_campo
 *
 * @property ElementoMenuCampo $elemento
 */
class ResultadoElemento extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'resultado_elemento';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['valor', 'id_elemento', 'id_campo'], 'required'],
            [['valor'], 'string'],
            [['usuario_id', 'id_elemento', 'id_campo'], 'integer'],
            [['fecha_creacion'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id_resultado' => 'Id Resultado',
            'valor' => 'Valor',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'id_elemento' => 'Id Elemento',
            'id_campo' => 'Id Campo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElemento()
    {
        return $this->hasOne(ElementoMenuCampo::className(), ['id_elemento' => 'id_elemento', 'id_campo' => 'id_campo']);
    }
}
