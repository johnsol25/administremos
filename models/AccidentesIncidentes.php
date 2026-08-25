<?php

namespace app\models;

use Yii;
use yii\db\Query;

/**
 * This is the model class for table "accidentes_incidentes".
 *
 * @property int $id_accidentes_incidentes
 * @property string $fecha_reporte
 * @property string $lugar
 * @property string $coordenadas
 * @property int $tipo_reporte 1- Accidente 2- Incidente
 * @property int $id_empleado
 * @property int $id_activo
 * @property int $danos_activo
 * @property int $cotizacion_reparacion
 * @property string $valor_cotizacion
 * @property int $activo_reparado
 * @property string $franja_horario
 * @property int $id_lugar_operacion
 * @property int $id_sintoma
 * @property string $nro_informe_policial
 * @property string $id_bitacora_operacional
 * @property int $id_accion
 * @property int $id_area
 * @property int $id_subproceso
 * @property int $id_cargo
 * @property int $id_procedimiento_aplicado_accidente
 * @property int $atencion_juridica
 * @property string $area_trabajo
 * @property int $id_empleado_reporta
 * @property int $id_empleado_promotor_vial
 * @property int $id_empleado_auxiliar_integracion
 * @property int $operador_habitual_ruta
 * @property string $descripcion
 * @property string $notas_empleado
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $gravedad_accidente
 * @property int $gravedad_accidente_empleado
 * @property int $tiempo_incapacidad
 * @property string $nro_ipat
 * @property string $key_firebase
 *
 * @property Activo $activo
 * @property Empleado $empleado
 * @property ProcedimientoAplicadoAccidentesIncidentes $procedimientoAplicadoAccidente
 * @property AccionAccidentesIncidentes[] $accionAccidentesIncidentes
 * @property ActorVialAccidenteIncidente[] $actorVialAccidenteIncidentes
 * @property AfecSerOpeAccIncAccInc[] $afecSerOpeAccIncAccIncs
 * @property AseguradoraAccidenteIncidente[] $aseguradoraAccidenteIncidentes
 * @property CauBasAccInc[] $cauBasAccIncs
 * @property CauInmAccInc[] $cauInmAccIncs
 * @property CierreAccidenteIncidente[] $cierreAccidenteIncidentes
 * @property ClaseActivoAccidentesIncidentes[] $claseActivoAccidentesIncidentes
 * @property EfeAccIncAccInc[] $efeAccIncAccIncs
 * @property IntervencionAccidenteIncidenteAccidenteIncidente[] $intervencionAccidenteIncidenteAccidenteIncidentes
 * @property InvestigacionAccidenteIncidente[] $investigacionAccidenteIncidentes
 * @property JuridicaAccidenteIncidente[] $juridicaAccidenteIncidentes
 * @property LesionOperadorAccidenteIncidente[] $lesionOperadorAccidenteIncidentes
 * @property LesionadoAccidenteIncidente[] $lesionadoAccidenteIncidentes
 * @property ProcAplAccIncAccInc[] $procAplAccIncAccIncs
 * @property SoporteAccidentesIncidentes[] $soporteAccidentesIncidentes
 * @property TerceroAccidentesIncidentes[] $terceroAccidentesIncidentes
 * @property TestigoAccidentesIncidentes[] $testigoAccidentesIncidentes
 * @property VehiculoTercero[] $vehiculoTerceros
 */
class AccidentesIncidentes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'accidentes_incidentes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_reporte', 'lugar', 'tipo_reporte', 'id_empleado', 'id_activo', 'descripcion', 'usuario_id'], 'required'],
            [['fecha_reporte', 'fecha_creacion'], 'safe'],
            [['lugar', 'descripcion', 'notas_empleado'], 'string'],
            [['tipo_reporte', 'id_empleado', 'id_activo', 'danos_activo', 'cotizacion_reparacion', 'activo_reparado', 'id_lugar_operacion', 'id_sintoma', 'id_accion', 'id_area', 'id_subproceso', 'id_cargo', 'id_procedimiento_aplicado_accidente', 'atencion_juridica', 'id_empleado_reporta', 'id_empleado_promotor_vial', 'id_empleado_auxiliar_integracion', 'operador_habitual_ruta', 'usuario_id', 'activate', 'gravedad_accidente', 'gravedad_accidente_empleado', 'tiempo_incapacidad'], 'integer'],
            [['valor_cotizacion'], 'number'],
            [['coordenadas', 'franja_horario'], 'string', 'max' => 255],
            [['nro_informe_policial', 'id_bitacora_operacional', 'nro_ipat'], 'string', 'max' => 50],
            [['area_trabajo'], 'string', 'max' => 755],
            [['key_firebase'], 'string', 'max' => 30],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_procedimiento_aplicado_accidente'], 'exist', 'skipOnError' => true, 'targetClass' => ProcedimientoAplicadoAccidentesIncidentes::className(), 'targetAttribute' => ['id_procedimiento_aplicado_accidente' => 'id_procedimiento_aplicado_accidentes_incidentes']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_accidentes_incidentes' => 'Id Reporte',
            'fecha_reporte' => 'Fecha Reporte',
            'lugar' => 'Lugar',
            'coordenadas' => 'Coordenadas',
            'tipo_reporte' => 'Tipo Reporte',
            'id_activo' => 'Activo',
            'danos_activo' => 'Daños Activo',
            'cotizacion_reparacion' => 'Cotización Reparación',
            'valor_cotizacion' => 'Valor Cotización',
            'activo_reparado' => 'Activo Reparado',
            'franja_horario' => 'Franja Horario',
            'id_lugar_operacion' => 'Ruta Evento',
            'id_sintoma' => 'Tipo Incidente',
            'nro_informe_policial' => 'Nro Informe Policial',
            'id_bitacora_operacional' => 'Id Bitacora Operacional',
            'id_accion' => 'Id Accion',
            'id_area' => 'Proceso Responsable',
            'id_subproceso' => 'Subproceso Responsable',
            'id_cargo' => 'Cargo Responsable',
            'id_procedimiento_aplicado_accidente' => 'Procedimiento Aplicado Accidente',
            'atencion_juridica' => 'Atencion Juridica',
            'area_trabajo' => 'Area Trabajo',
            'id_empleado_reporta' => 'Empleado Reporta',
            'id_empleado_promotor_vial' => 'Empleado Promotor Vial',
            'id_empleado_auxiliar_integracion' => 'Empleado Auxiliar Integracion',
            'operador_habitual_ruta' => 'Operador Habitual Ruta',
            'descripcion' => 'Descripción evento',
            'notas_empleado' => 'Notas Empleado',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Estado',
            'gravedad_accidente' => 'Gravedad Accidente',
            'gravedad_accidente_empleado' => 'Gravedad Accidente Empleado',
            'tiempo_incapacidad' => 'Tiempo Incapacidad',
            'nro_ipat' => 'Número código ente Gestor',
            'id_empleado' => 'Operador',
            'key_firebase' => 'Key Firebase',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProcedimientoAplicadoAccidente()
    {
        return $this->hasOne(ProcedimientoAplicadoAccidentesIncidentes::className(), ['id_procedimiento_aplicado_accidentes_incidentes' => 'id_procedimiento_aplicado_accidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccionAccidentesIncidentes()
    {
        return $this->hasMany(AccionAccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActorVialAccidenteIncidentes()
    {
        return $this->hasMany(ActorVialAccidenteIncidente::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAfecSerOpeAccIncAccIncs()
    {
        return $this->hasMany(AfecSerOpeAccIncAccInc::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAseguradoraAccidenteIncidentes()
    {
        return $this->hasMany(AseguradoraAccidenteIncidente::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCauBasAccIncs()
    {
        return $this->hasMany(CauBasAccInc::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCauInmAccIncs()
    {
        return $this->hasMany(CauInmAccInc::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCierreAccidenteIncidentes()
    {
        return $this->hasMany(CierreAccidenteIncidente::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClaseActivoAccidentesIncidentes()
    {
        return $this->hasMany(ClaseActivoAccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEfeAccIncAccIncs()
    {
        return $this->hasMany(EfeAccIncAccInc::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIntervencionAccidenteIncidenteAccidenteIncidentes()
    {
        return $this->hasMany(IntervencionAccidenteIncidenteAccidenteIncidente::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInvestigacionAccidenteIncidentes()
    {
        return $this->hasMany(InvestigacionAccidenteIncidente::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getJuridicaAccidenteIncidentes()
    {
        return $this->hasMany(JuridicaAccidenteIncidente::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLesionOperadorAccidenteIncidentes()
    {
        return $this->hasMany(LesionOperadorAccidenteIncidente::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLesionadoAccidenteIncidentes()
    {
        return $this->hasMany(LesionadoAccidenteIncidente::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProcAplAccIncAccIncs()
    {
        return $this->hasMany(ProcAplAccIncAccInc::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSoporteAccidentesIncidentes()
    {
        return $this->hasMany(SoporteAccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTerceroAccidentesIncidentes()
    {
        return $this->hasMany(TerceroAccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTestigoAccidentesIncidentes()
    {
        return $this->hasMany(TestigoAccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVehiculoTerceros()
    {
        return $this->hasMany(VehiculoTercero::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    public function lista_InciAcci($fuente = null, $id = null){
        $campo = '';
        if($fuente == 'empleado') $campo = 'acin.id_empleado';
        if($fuente == 'activo') $campo = 'activo.id_activo';

        $query = (new Query())
            ->select([
                'nro_reporte' => 'acin.id_accidentes_incidentes',
                'fecha_reporte' => 'CAST(acin.fecha_reporte AS date)',
                'hora_reporte' => 'CAST(acin.fecha_reporte AS time)',
                'lugar' => "acin.lugar",
                'tipo_reporte' => 'acin.tipo_reporte',
                'descripcion' => 'acin.descripcion',
                // 'identificacion_agente' => "acin.activate", // 'acin.ident_agente',
                // 'nombre_agente' => 'acin.activate', // 'acin.nom_agente',
                // 'informe_agente' => 'acin.activate',// "(CASE WHEN acin.ident_agente <> '' THEN (CASE WHEN acin.informe_agente = 1 THEN 'SI' ELSE 'NO' END) ELSE '' END)",
                // 'ambulancia' => 'acin.activate',// "(CASE WHEN acin.ident_agente <> '' THEN (CASE WHEN acin.ambulancia = 1 THEN 'SI' ELSE 'NO' END) ELSE '' END)",
				// 'dias_patios' => 'acin.activate',// 'acin.dias_patios',
                // 'valor_daño_vehiculo_propio' => 'acin.activate',// 'acin.costo',
                // 'valor_grua' => 'acin.activate',// 'acin.valor_grua',
                // 'valor_patios' => 'acin.activate',// 'acin.valor_patios',
                // 'valor_producido' => 'acin.activate',// 'acin.valor_producido',
                // 'valor_rodamiento' => 'acin.activate',// 'acin.valor_rodamiento',
                'placa' => "upper(activo.placa)",
                'codigo' => "activo.codigo",
                'tipo_activo' => 'tipo_activo.nombre',
                'nro_identificacion' => "empleado.nro_identificacion",
                'empleado' => "CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido))",
                'nombre' => "TRIM(empleado.nombre)",
                'apellido' => "TRIM(empleado.apellido)",
                'edad' => "TIMESTAMPDIFF(YEAR, fecha_nacimiento, now())",
                'antiguedad' => "TIMESTAMPDIFF(YEAR, empleado.fecha_creacion, now())",
                'causa' => 'acin.activate', //'opcion.nombre',
                // 'clase_accidente' => 'acin.activate', //'acin.clase_accidente',
                'gravedad_accidente' => 'acin.gravedad_accidente',
				// 'favorabilidad' => 'acin.activate', //'acin.favorabilidad',
				'nro_ipat' => 'acin.nro_ipat',
                'nombre_tercero' => "UPPER(vite.nombre)",
                'identificacion_tercero' => "UPPER(vite.identificacion)",
                'telefono_tercero' => "UPPER(vite.telefono)",
                'marca_tercero' => "UPPER(marter.nombre)",
                'placa_tercero' => "UPPER(vite.placa)",
                'id_tipo_activo' => "UPPER(tiacter.nombre)",
                'nombre_aseguradora' => "UPPER(proveedor.descripcion)",
                // 'fecha_pago' => "UPPER(vite.fecha_pago)",
                // 'valor_pagado' => "UPPER(vite.costo)",
                'testigo' => "UPPER(testigo_accidentes_incidentes.nombre)",
                'testigo_telefono' => "testigo_accidentes_incidentes.telefono",
                'testigo_direccion' => "testigo_accidentes_incidentes.direccion",
                'documento' => "doc.nombre",
                'tiempo_horas_conduccion' => "(
                    SELECT TIMESTAMPDIFF(HOUR, max(fecha_reporte), now())
                    FROM alistamiento where id_activo = activo.id_activo AND tipo IS NULL
                )"
            ])
            ->from('accidentes_incidentes AS acin')
            ->join('INNER JOIN', 'activo', 'activo.id_activo = acin.id_activo AND activo.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
            ->join('LEFT JOIN', 'tipo_activo', 'activo.id_tipo_activo = tipo_activo.id_tipo_activo')
            ->join('INNER JOIN', 'empleado', 'empleado.id_empleado = acin.id_empleado AND empleado.id_empresa = '.Yii::$app->user->identity->id_empresa)
            // ->join('INNER JOIN', 'opcion', 'acin.id_causa = opcion.id_opcion')
            ->join('LEFT JOIN', 'tercero_accidentes_incidentes AS vite', 'vite.id_accidentes_incidentes = acin.id_accidentes_incidentes')
			->join('LEFT JOIN', 'tipo_activo AS tiacter', 'vite.id_tipo_activo = tiacter.id_tipo_activo')
			->join('LEFT JOIN', 'marca AS marter', 'vite.id_marca = marter.id_marca')
			->join('LEFT JOIN', 'proveedor', 'proveedor.id_proveedor = vite.id_proveedor')
			->join('LEFT JOIN', 'testigo_accidentes_incidentes', 'testigo_accidentes_incidentes.id_accidentes_incidentes = acin.id_accidentes_incidentes')
            ->join('LEFT JOIN', 'soporte_accidentes_incidentes AS doc', 'doc.id_accidentes_incidentes = acin.id_accidentes_incidentes AND doc.activate = 1')
            ->andFilterWhere(['=', 'acin.activate', 1])
            ->andFilterWhere(['=', $campo, $id]);

        if($fuente == 'registrosIA'){
			// echo "<pre>";print_r($query->all());die;
			// return $query->all()
			$array_data = [];
			foreach ($query->all() as $key => $value) {
				$array_data[$value['nro_reporte'].$value['placa_tercero'].$value['testigo']] = [
					'nro_reporte' => $value['nro_reporte'],
					'fecha_reporte' => $value['fecha_reporte'],
					'hora_reporte' => $value['hora_reporte'],
					'lugar' => $value['lugar'],
					'tipo_reporte' => $value['tipo_reporte'],
					'descripcion' => $value['descripcion'],
					'identificacion_agente' => $value['identificacion_agente'],
					'nombre_agente' => $value['nombre_agente'],
					'informe_agente' => $value['informe_agente'],				
					'ambulancia' => $value['ambulancia'],
					'dias_patios' => $value['dias_patios'],
					'valor_daño_vehiculo_propio' => $value['valor_daño_vehiculo_propio'],
					'valor_grua' => $value['valor_grua'],
					'valor_patios' => $value['valor_patios'],
					'valor_producido' => $value['valor_producido'],
					'valor_rodamiento' => $value['valor_rodamiento'],
					'costo' => $value['valor_grua']+$value['valor_patios']+$value['valor_producido']+$value['valor_rodamiento']+$value['valor_vehiculo_propio'],
					'placa' => $value['placa'],
					'codigo' => $value['codigo'],
					'tipo_activo' => $value['tipo_activo'],
					'nro_identificacion' => $value['nro_identificacion'],
					'empleado' => $value['empleado'],
					'nombre' => $value['nombre'],
					'apellido' => $value['apellido'],
					'edad' => $value['edad'],
					'antiguedad' => $value['antiguedad'],
					'causa' => $value['causa'],
					'clase_accidente' => $value['clase_accidente'],
					'gravedad_accidente' => $value['gravedad_accidente'],
					'favorabilidad' => $value['favorabilidad'],
					'nro_ipat' => $value['nro_ipat'],
					'nombre_tercero' => $value['nombre_tercero'],
					'identificacion_tercero' => $value['identificacion_tercero'],
					'telefono_tercero' => $value['telefono_tercero'],
					'marca_tercero' => $value['marca_tercero'],
					'placa_tercero' => $value['placa_tercero'],
					'id_tipo_activo' => $value['id_tipo_activo'],
					'nombre_aseguradora' => $value['nombre_aseguradora'],
					'fecha_pago' => $value['fecha_pago'],
					'valor_pagado' => $value['valor_pagado'],
					'testigo' => $value['testigo'],
					'testigo_telefono' => $value['testigo_telefono'],
					'testigo_direccion' => $value['testigo_direccion'],
					'tiempo_horas_conduccion' => $value['tiempo_horas_conduccion'],
				];
			}
			// echo "<pre>";print_r($array_data);die;		
			return $array_data;
			exit();
		}

        $array_data = [];
        foreach ($query->all() as $key => $value) {
            foreach ($value as $key1 => $data) {
                if('id_tipo_activo' == $key1 || 'telefono_tercero' == $key1 || 'placa_tercero' == $key1 || 'marca_tercero' == $key1 || 'nombre_aseguradora' == $key1 || 'nombre_tercero' == $key1 ||'identificacion_tercero' == $key1){
                    $array_data[$value['nro_reporte']]['vehiculoTerceros'][$value['nombre_tercero']][$key1] = $value[$key1];
                }else{
                    if('testigo' == $key1 || 'testigo_telefono' == $key1 || 'testigo_direccion' == $key1){
                        $array_data[$value['nro_reporte']]['testigo'][$value['testigo']][$key1] = $value[$key1];
                    }else{
                        if('documento' == $key1){
                            $array_data[$value['nro_reporte']]['documento'][$value['documento']][$key1] = $value[$key1];
                        }else{
                            if('tipo_reporte' == $key1){
                                $array_data[$value['nro_reporte']][$key1] = Yii::$app->params['tipo_reporte_acc_inc'][$value[$key1]];
                            }else{
                               $array_data[$value['nro_reporte']][$key1] = $value[$key1];
                            }
                        }
                    }
                }
            }
        }

        return $array_data;
    }
}
