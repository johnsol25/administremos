<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_alistamiento".
 *
 * @property int $id_tipo_alistamiento
 * @property string $codigo
 * @property string $nombre
 * @property string $encabezado_formato
 * @property string $imagen1
 * @property string $imagen2
 * @property int $id_marca
 * @property string $clase
 * @property string $estandar
 * @property int $items_marcados
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Alistamiento[] $alistamientos
 * @property DefinicionAlistamiento[] $definicionAlistamientos
 * @property Revision[] $revisions
 * @property TipoAlistamientoActivo[] $tipoAlistamientoActivos
 * @property TipoAlistamientoCampo[] $tipoAlistamientoCampos
 * @property Campo[] $campos
 */
class TipoAlistamiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_alistamiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'id_marca', 'clase', 'items_marcados', 'usuario_id', 'activate'], 'required'],
            [['encabezado_formato', 'clase', 'estandar'], 'string'],
            [['id_marca', 'items_marcados', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'imagen1', 'imagen2'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_alistamiento' => 'Id Tipo Inspección',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'encabezado_formato' => 'Encabezado Formato',
            'imagen1' => 'Imagen 1',
            'imagen2' => 'Imagen 2',
            'id_marca' => 'Id Marca',
            'clase' => 'Clase',
            'estandar' => 'Estandar',
            'items_marcados' => 'Tareas Marcadas',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlistamientos()
    {
        return $this->hasMany(Alistamiento::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefinicionAlistamientos()
    {
        return $this->hasMany(DefinicionAlistamiento::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRevisions()
    {
        return $this->hasMany(Revision::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAlistamientoActivos()
    {
        return $this->hasMany(TipoAlistamientoActivo::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAlistamientoCampos()
    {
        return $this->hasMany(TipoAlistamientoCampo::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampos()
    {
        return $this->hasMany(Campo::className(), ['id_campo' => 'id_campo'])->viaTable('tipo_alistamiento_campo', ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }
}
