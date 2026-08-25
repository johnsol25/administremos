<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "juridica_accidente_incidente".
 *
 * @property int $id_juridica_accidente_incidente
 * @property string $fecha_audiencia
 * @property int $mesa_audiencia
 * @property int $cede_poder
 * @property int $id_proveedor
 * @property string $valor_atencion_juridica
 * @property string $valor_recuperado_aseguradora
 * @property int $id_resultado_audiencia
 * @property string $valor_reserva_evento
 * @property string $valor_pagado_operador_terceros
 * @property int $id_resultado_fallo_juridico
 * @property int $id_tipo_acuerdo
 * @property int $id_tipo_afectacion
 * @property string $valor_pagado_empresa_terceros
 * @property string $valor_pagado_recuperado_tercero
 * @property string $valor_pagado_tercero_aseguradoraempresa
 * @property string $valor_servicios_juridicos
 * @property string $nro_dias_patios
 * @property string $valor_rodamiento
 * @property string $valor_grua
 * @property string $valor_patio_transito
 * @property string $valor_no_produccion
 * @property string $observacion_costo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_accidentes_incidentes
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property ResultadoFalloJuridico $resultadoFalloJuridico
 * @property TipoAcuerdo $tipoAcuerdo
 * @property TipoAfectacion $tipoAfectacion
 * @property SoporteJuridicaAccidenteIncidente[] $soporteJuridicaAccidenteIncidentes
 */
class JuridicaAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'juridica_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_audiencia', 'fecha_creacion'], 'safe'],
            [['mesa_audiencia', 'cede_poder', 'id_proveedor', 'id_resultado_audiencia', 'id_resultado_fallo_juridico', 'id_tipo_acuerdo', 'id_tipo_afectacion', 'usuario_id', 'activate', 'id_accidentes_incidentes'], 'integer'],
            [['valor_atencion_juridica', 'valor_recuperado_aseguradora', 'valor_reserva_evento', 'valor_pagado_operador_terceros', 'valor_pagado_empresa_terceros', 'valor_pagado_recuperado_tercero', 'valor_pagado_tercero_aseguradoraempresa', 'valor_servicios_juridicos', 'nro_dias_patios', 'valor_rodamiento', 'valor_grua', 'valor_patio_transito', 'valor_no_produccion'], 'number'],
            [['observacion_costo'], 'string'],
            [['usuario_id', 'activate', 'id_accidentes_incidentes'], 'required'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_resultado_fallo_juridico'], 'exist', 'skipOnError' => true, 'targetClass' => ResultadoFalloJuridico::className(), 'targetAttribute' => ['id_resultado_fallo_juridico' => 'id_resultado_fallo_juridico']],
            [['id_tipo_acuerdo'], 'exist', 'skipOnError' => true, 'targetClass' => TipoAcuerdo::className(), 'targetAttribute' => ['id_tipo_acuerdo' => 'id_tipo_acuerdo']],
            [['id_tipo_afectacion'], 'exist', 'skipOnError' => true, 'targetClass' => TipoAfectacion::className(), 'targetAttribute' => ['id_tipo_afectacion' => 'id_tipo_afectacion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_juridica_accidente_incidente' => 'Id Juridica Accidente Incidente',
            'fecha_audiencia' => 'Fecha Audiencia',
            'mesa_audiencia' => 'Mesa Audiencia',
            'cede_poder' => 'Cede Poder',
            'id_proveedor' => 'Id Proveedor',
            'valor_atencion_juridica' => 'Valor Atencion Juridica',
            'valor_recuperado_aseguradora' => 'Valor Recuperado Aseguradora',
            'id_resultado_audiencia' => 'Id Resultado Audiencia',
            'valor_reserva_evento' => 'Valor Reserva Evento',
            'valor_pagado_operador_terceros' => 'Valor Pagado Operador Terceros',
            'id_resultado_fallo_juridico' => 'Id Resultado Fallo Juridico',
            'id_tipo_acuerdo' => 'Id Tipo Acuerdo',
            'id_tipo_afectacion' => 'Id Tipo Afectacion',
            'valor_pagado_empresa_terceros' => 'Valor Pagado Empresa Terceros',
            'valor_pagado_recuperado_tercero' => 'Valor Pagado Recuperado Tercero',
            'valor_pagado_tercero_aseguradoraempresa' => 'Valor Pagado Tercero Aseguradoraempresa',
            'valor_servicios_juridicos' => 'Valor Servicios Juridicos',
            'nro_dias_patios' => 'Nro Dias Patios',
            'valor_rodamiento' => 'Valor Rodamiento',
            'valor_grua' => 'Valor Grua',
            'valor_patio_transito' => 'Valor Patio Transito',
            'valor_no_produccion' => 'Valor No Produccion',
            'observacion_costo' => 'Observacion Costo',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccidentesIncidentes()
    {
        return $this->hasOne(AccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultadoFalloJuridico()
    {
        return $this->hasOne(ResultadoFalloJuridico::className(), ['id_resultado_fallo_juridico' => 'id_resultado_fallo_juridico']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAcuerdo()
    {
        return $this->hasOne(TipoAcuerdo::className(), ['id_tipo_acuerdo' => 'id_tipo_acuerdo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAfectacion()
    {
        return $this->hasOne(TipoAfectacion::className(), ['id_tipo_afectacion' => 'id_tipo_afectacion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSoporteJuridicaAccidenteIncidentes()
    {
        return $this->hasMany(SoporteJuridicaAccidenteIncidente::className(), ['id_juridica_accidente_incidente' => 'id_juridica_accidente_incidente']);
    }
}
