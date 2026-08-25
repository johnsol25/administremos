<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clase_documento".
 *
 * @property int $id_clase_documento
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $uso 1-EMPLEADO,2-ACTIVO,3-PROVEEDOR
 * @property int $pestana_formulario
 *
 * @property Documento[] $documentos
 */
class ClaseDocumento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clase_documento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'uso'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'uso', 'pestana_formulario'], 'integer'],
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
            'id_clase_documento' => 'Id Clase Documento',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'uso' => 'Uso',
            'pestana_formulario' => 'Pestaña Formulario',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasMany(Documento::className(), ['id_clase_documento' => 'id_clase_documento']);
    }
}
