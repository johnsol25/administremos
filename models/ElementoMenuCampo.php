<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "elemento_menu_campo".
 *
 * @property int $id_campo
 * @property int $id_elemento
 * @property int $obligatorio
 * @property int $cell_bootstrap
 * @property string $salto
 * @property int $visible
 * @property int $orden
 * @property int $id_version_pesv
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_definicion_prueba
 * @property int $usuario_id
 *
 * @property EleMenCamDefPru[] $eleMenCamDefPrus
 * @property DefinicionPrueba[] $definicionPruebas
 * @property Campo $campo
 * @property ElementoMenu $elemento
 */
class ElementoMenuCampo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elemento_menu_campo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_campo', 'id_elemento', 'visible', 'orden', 'id_version_pesv', 'fecha_creacion', 'activate', 'usuario_id'], 'required'],
            [['id_campo', 'id_elemento', 'obligatorio', 'cell_bootstrap', 'visible', 'orden', 'id_version_pesv', 'activate', 'id_definicion_prueba', 'usuario_id'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['salto'], 'string', 'max' => 1],
            [['id_campo', 'id_elemento', 'id_version_pesv', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_campo', 'id_elemento', 'id_version_pesv', 'fecha_creacion', 'activate']],
            [['id_campo'], 'exist', 'skipOnError' => true, 'targetClass' => Campo::className(), 'targetAttribute' => ['id_campo' => 'id_campo']],
            [['id_elemento'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenu::className(), 'targetAttribute' => ['id_elemento' => 'id_elemento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_campo' => 'Id Campo',
            'id_elemento' => 'Id Elemento',
            'obligatorio' => 'Obligatorio',
            'cell_bootstrap' => 'Cell Bootstrap',
            'salto' => 'Salto',
            'visible' => 'Visible',
            'orden' => 'Orden',
            'id_version_pesv' => 'Id Version Pesv',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_definicion_prueba' => 'Id Definicion Prueba',
            'usuario_id' => 'Usuario creador',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEleMenCamDefPrus()
    {
        return $this->hasMany(EleMenCamDefPru::className(), ['id_version_pesv' => 'id_version_pesv', 'id_elemento' => 'id_elemento', 'id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefinicionPruebas()
    {
        return $this->hasMany(DefinicionPrueba::className(), ['id_definicion_prueba' => 'id_definicion_prueba'])->viaTable('ele_men_cam_def_pru', ['id_version_pesv' => 'id_version_pesv', 'id_elemento' => 'id_elemento', 'id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampo()
    {
        return $this->hasOne(Campo::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElemento()
    {
        return $this->hasOne(ElementoMenu::className(), ['id_elemento' => 'id_elemento']);
    }
}
