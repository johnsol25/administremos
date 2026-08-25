<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "indicador_pesv".
 *
 * @property int $id_indicador_pesv
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property string $objetivo
 * @property string $responsable
 * @property string $definicion
 * @property int $unidad_medida
 * @property string $fuente_informacion
 * @property string $nivel_optimo
 * @property string $nivel_aceptable
 * @property string $nivel_insuficiente
 * @property string $periodo_medicion
 * @property string $tipo
 * @property int $automatico
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_version_pesv
 * @property string $link
 * @property int $default_system
 * @property int $id_empresa
 * @property string $observaciones
 *
 * @property Empresa $empresa
 * @property SistemaMedida $unidadMedida
 * @property VersionPesv $versionPesv
 * @property IndicadorPesvElemento[] $indicadorPesvElementos
 * @property IndicadorPesvPerfil[] $indicadorPesvPerfils
 * @property ResultadoIndicadorPesv[] $resultadoIndicadorPesvs
 */
class IndicadorPesv extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'indicador_pesv';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'responsable', 'definicion', 'unidad_medida', 'nivel_optimo', 'nivel_aceptable', 'nivel_insuficiente', 'periodo_medicion', 'usuario_id', 'id_version_pesv', 'id_empresa'], 'required'],
            [['objetivo', 'definicion', 'fuente_informacion', 'link', 'observaciones'], 'string'],
            [['unidad_medida', 'automatico', 'usuario_id', 'activate', 'id_version_pesv', 'default_system', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'descripcion', 'responsable', 'periodo_medicion'], 'string', 'max' => 255],
            [['nivel_optimo', 'nivel_aceptable', 'nivel_insuficiente'], 'string', 'max' => 50],
            [['tipo'], 'string', 'max' => 20],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['unidad_medida'], 'exist', 'skipOnError' => true, 'targetClass' => SistemaMedida::className(), 'targetAttribute' => ['unidad_medida' => 'id_sistema_medida']],
            [['id_version_pesv'], 'exist', 'skipOnError' => true, 'targetClass' => VersionPesv::className(), 'targetAttribute' => ['id_version_pesv' => 'id_version_pesv']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_indicador_pesv' => 'Indicador Pesv',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'objetivo' => 'Objetivo',
            'responsable' => 'Responsable',
            'definicion' => 'Definición',
            'unidad_medida' => 'Unidad Medida',
            'fuente_informacion' => 'Fuente Información',
            'nivel_optimo' => 'Nivel Óptimo',
            'nivel_aceptable' => 'Nivel Aceptable',
            'nivel_insuficiente' => 'Nivel Insuficiente',
            'periodo_medicion' => 'Periodo Medición',
            'tipo' => 'Tipo',
            'automatico' => 'Clase indicador',
            'usuario_id' => 'Usuario',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_version_pesv' => 'Version Pesv',
            'link' => 'Link',
            'default_system' => 'Default System',
            'id_empresa' => 'Id Empresa',
            'observaciones' => 'Observaciones',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUnidadMedida()
    {
        return $this->hasOne(SistemaMedida::className(), ['id_sistema_medida' => 'unidad_medida']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVersionPesv()
    {
        return $this->hasOne(VersionPesv::className(), ['id_version_pesv' => 'id_version_pesv']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndicadorPesvElementos()
    {
        return $this->hasMany(IndicadorPesvElemento::className(), ['id_indicador_pesv' => 'id_indicador_pesv']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndicadorPesvPerfils()
    {
        return $this->hasMany(IndicadorPesvPerfil::className(), ['id_indicador_pesv' => 'id_indicador_pesv']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultadoIndicadorPesvs()
    {
        return $this->hasMany(ResultadoIndicadorPesv::className(), ['id_indicador_pesv' => 'id_indicador_pesv']);
    }

    public function AlimentarIndicador($codigo_indicador, $periodo){
        $query = "
            SELECT indicador_pesv.*, resultado_indicador_pesv.id_resultado_indicador_pesv FROM indicador_pesv 
            LEFT JOIN resultado_indicador_pesv ON resultado_indicador_pesv.id_indicador_pesv = indicador_pesv.id_indicador_pesv
              AND resultado_indicador_pesv.periodo='$periodo'
            WHERE indicador_pesv.activate=1 AND indicador_pesv.codigo=$codigo_indicador 
            AND id_version_pesv = ".Yii::$app->user->identity->id_version_pesv;
        $result = Yii::$app->db->createCommand($query)->queryOne();// echo "<pre>";print_r($result);die;
        if(isset($result) && !empty($result)){
            if(isset($result['id_resultado_indicador_pesv'])){
                $indicador = ResultadoIndicadorPesv::findOne(['id_resultado_indicador_pesv' => $result['id_resultado_indicador_pesv']]);
                $indicador->ejecutadas = $indicador->ejecutadas + 1;
                if(!$indicador->update()){
                    Yii::error("No se pudo actualizar el indicador: " . print_r($indicador->getErrors(), true), "error", "application.controller.VictimasController");
                    return false;
                }
            }else{
                $indicador = new ResultadoIndicadorPesv;
                $indicador->periodo = $periodo;
                $indicador->planeadas = 0;
                $indicador->ejecutadas = $indicador->ejecutadas + 1;
                $indicador->usuario_id = Yii::$app->user->identity->id;
                $indicador->fecha_creacion = date('Y-m-d h:i:s');
                $indicador->activate = 1;
                $indicador->id_indicador_pesv = $result['id_indicador_pesv'];
                if(!$indicador->save()){
                    Yii::error("No se pudo guardar los del indicador: " . print_r($indicador->getErrors(), true), "error", "application.controller.VictimasController");
                    return false;
                }
            }
        }else{
            return true;
        }
        return true;
    }
}
