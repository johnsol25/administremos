<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "activo".
 *
 * @property int $id_estructura_arbol
 * @property int $id_activo
 * @property string $codigo
 * @property string $codigo_alterno
 * @property string $placa
 * @property string $foto
 * @property string $nombre
 * @property string $Serie_VIN
 * @property string $marca
 * @property int $valor_variable_horas
 * @property int $valor_variable_kms
 * @property string $fecha_inicio_operacion
 * @property string $potencia
 * @property int $unidad_medida_capacidad_id
 * @property string $color
 * @property int $cilindrada
 * @property string $identificacion_propietario
 * @property string $nombre_propietario
 * @property string $identificacion_empresa_afilliacion
 * @property string $nombre_empresa_afilliacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_modelo
 * @property int $id_criticidad
 * @property int $id_tipo_servicio
 * @property int $id_version_pesv
 * @property int $id_prioridad
 * @property int $id_tipo_activo
 * @property string $linea1
 * @property string $linea2
 * @property string $linea3
 * @property int $id_empleado
 * @property string $ied_variable_horas
 * @property string $ied_variable_kms
 * @property int $activo_padre_id
 * @property string $codigo_padre_id
 * @property string $placa_padre_id
 * @property int $id_ubicacion
 * @property int $id_modo_operacional
 * @property string $fecha_desincorporacion
 * @property int $id_motivo_desincorporacion
 * @property string $responsable_desincorporacion
 * @property string $manera_desincorporacion
 * @property string $fecha_valor_actual
 * @property string $valor_actual
 * @property string $valor_vida_util
 * @property int $tiene_valor_financiero
 * @property string $plaqueta_identificacion
 * @property string $alto
 * @property string $ancho
 * @property string $fecha_llegada
 * @property string $fecha_solicitud
 * @property string $fronteras
 * @property int $id_parte
 * @property string $interfaces
 * @property string $largo
 * @property int $numero_orden_compra
 * @property int $rotacion
 * @property int $unidad_medida_medida_id
 * @property int $unidad_medida_peso_id
 * @property string $valor_capacidad
 * @property string $valor_compra
 * @property string $valor_peso
 * @property int $id_bodega
 * @property int $id_calidad_repuesto
 * @property int $id_parte_marca
 * @property int $unidad_medida_vida_util_activo
 * @property string $valor_vida_util_activo
 *
 * @property ActivoActivoAtributo[] $activoActivoAtributos
 * @property ActivoAtributo[] $activoAtributos
 * @property ActivoArea[] $activoAreas
 * @property Area[] $areas
 * @property Alistamiento[] $alistamientos
 * @property BodegaActivo[] $bodegaActivos
 * @property Documento[] $documentos
 * @property EstructuraArbolActivo[] $estructuraArbolActivos
 * @property InspeccionActivo[] $inspeccionActivoPadre
 * @property InspeccionActivo[] $inspeccionActivosHijo
 * @property MarcaActivo[] $marcaActivos
 * @property PlanTrabajo[] $planTrabajos
 * @property RevisionActivo[] $revisionActivos
 * @property ValorMonitoreoCondicionActivo[] $valorMonitoreoCondicionActivos
 * @property ValorVariableActivo[] $valorVariableActivos
 * @property ValorVariableActivoIdf[] $valorVariableActivoIdfs
 * @property VariableControlActivo[] $variableControlActivos
 */
class ActivoEmpleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_estructura_arbol', 'valor_variable_horas', 'valor_variable_kms', 'unidad_medida_capacidad_id', 'cilindrada', 'usuario_id', 'activate', 'id_modelo', 'id_criticidad', 'id_tipo_servicio', 'id_version_pesv', 'id_prioridad', 'id_tipo_activo', 'id_empleado', 'activo_padre_id', 'id_ubicacion', 'id_modo_operacional', 'tiene_valor_financiero', 'id_parte', 'rotacion', 'unidad_medida_medida_id', 'unidad_medida_peso_id', 'id_bodega', 'id_calidad_repuesto', 'id_parte_marca', 'valor_vida_util_activo'], 'integer'],
            [['codigo', 'nombre', 'Serie_VIN', 'usuario_id', 'id_tipo_activo', 'rotacion', 'activate'], 'required'],
            [['fecha_inicio_operacion', 'fecha_creacion', 'fecha_desincorporacion', 'fecha_valor_actual', 'fecha_llegada', 'fecha_solicitud'], 'safe'],
            [['ied_variable_horas', 'ied_variable_kms', 'valor_actual', 'valor_vida_util', 'alto', 'ancho', 'largo', 'valor_capacidad', 'valor_compra', 'valor_peso'], 'number'],
            [['id_motivo_desincorporacion', 'manera_desincorporacion', 'fronteras', 'interfaces'], 'string'],
            [['codigo', 'codigo_padre_id'], 'string', 'max' => 50],
             [['numero_orden_compra'], 'string', 'max' => 25],
            [['codigo_alterno', 'potencia', 'identificacion_propietario', 'identificacion_empresa_afilliacion', 'plaqueta_identificacion'], 'string', 'max' => 20],
            [['placa', 'placa_padre_id'], 'string', 'max' => 6],
            [['foto', 'nombre', 'Serie_VIN', 'marca', 'nombre_propietario', 'nombre_empresa_afilliacion', 'linea1', 'linea2', 'linea3', 'responsable_desincorporacion'], 'string', 'max' => 255],
            [['color'], 'string', 'max' => 30],
            [['unidad_medida_vida_util_activo'], 'string', 'max' => 11],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_estructura_arbol' => 'Activo Padre',
            'id_activo' => 'Id Activo',
            'codigo' => 'Código',
            'codigo_alterno' => 'Código Alterno',
            'placa' => 'Placa',
            'foto' => 'Foto',
            'nombre' => 'Nombre',
            'Serie_VIN' => 'Serie (VIN)',
			'marca' => 'Marca',
            // 'valor_variable_horas' => 'Valor Variable Horas',
            // 'valor_variable_kms' => 'Valor Variable Kms',
            'fecha_inicio_operacion' => 'Fecha Inicio Operación',
            'potencia' => 'Potencia (HP)',
            'unidad_medida_capacidad_id' => 'Unidad Medida',
			'color' => 'Color',
            'cilindrada' => 'Cilindrad (CC)',
            'identificacion_propietario' => 'Identificación Propietario',
            'nombre_propietario' => 'Nombre Propietario',
            'identificacion_empresa_afilliacion' => 'Identificación Empresa Afiliación',
            'nombre_empresa_afilliacion' => 'Nombre Empresa Afiliación',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
			'id_modelo' => 'año modelo',
            'id_criticidad' => 'Criticidad',
            'id_tipo_servicio' => 'Tipo Servicio',
            'id_version_pesv' => 'Id Version Pesv',
            'id_prioridad' => 'Prioridad',
            'id_tipo_activo' => 'Tipo De Uso Activo',
            // 'linea1' => 'Linea1',
            // 'linea2' => 'Linea2',
            // 'linea3' => 'Linea3',
            // 'id_empleado' => 'Id Empleado',
            // 'ied_variable_horas' => 'Ied Variable Horas',
            // 'ied_variable_kms' => 'Ied Variable Kms',
            'activo_padre_id' => 'Padre ID',
            'codigo_padre_id' => 'Codigo Padre ID',
            'placa_padre_id' => 'Placa Padre ID',
            'id_ubicacion' => 'Centro De Costo',
            'id_modo_operacional' => 'Modo Operacional',
            'fecha_desincorporacion' => 'Fecha Desincorporación',
            'id_motivo_desincorporacion' => 'Motivo Desincorporación',
            'responsable_desincorporacion' => 'Responsable Desincorporación',
            'manera_desincorporacion' => 'Manera Desincorporación',
            'fecha_valor_actual' => 'Fecha Valor Actual',
            'valor_actual' => 'Valor Remanofactura',
            'valor_vida_util' => 'Valor Vida Útil',
            'tiene_valor_financiero' => 'Tiene Valor Financiero',
            'plaqueta_identificacion' => 'Nro Plaqueta Identificación',
            'alto' => 'Alto',
            'ancho' => 'Ancho',
            'fecha_llegada' => 'Fecha Llegada',
            'fecha_solicitud' => 'Fecha Pedido',
            'fronteras' => 'Fronteras',
            'id_parte' => 'Parte',
            'interfaces' => 'Interfaces',
            'largo' => 'Largo',
            'numero_orden_compra' => 'Número Orden Compra',
            'rotacion' => 'Rotación',
            'unidad_medida_medida_id' => 'Unidad Medida',
            'unidad_medida_peso_id' => 'Unidad Medida',
            'valor_capacidad' => 'Cantidad',
            'valor_compra' => 'Valor Compra',
            'valor_peso' => 'Valor Peso',
            'id_bodega' => 'Id Bodega',
            'id_calidad_repuesto' => 'Calidad De Repuesto',
            'id_parte_marca' => 'Extensión De La Parte',
            'unidad_medida_vida_util_activo' => 'Unidad Medida',
            'valor_vida_util_activo' => 'Valor',
        ];
    }

	// public function beforeSave($argumento=null)
	// {
		// // Tipo letra configuracion sistema
		// if(Yii::$app->params['tipo_letra'] == 'none'){
		// }
		// if(Yii::$app->params['tipo_letra'] == 'uppercase'){
			// $this->attributes = array_map('strtoupper',$this->attributes);
		// }
		// if(Yii::$app->params['tipo_letra'] == 'lowercase'){
			// $this->attributes = array_map('strtolower',$this->attributes);
		// }
		// if(Yii::$app->params['tipo_letra'] == 'capitalize'){
			// $this->attributes = array_map('ucwords',$this->attributes);
		// }

		// return true;
	// }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getActivoAreas() 
	{ 
		return $this->hasMany(ActivoArea::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo']); 
	} 

	/** 
	* @return \yii\db\ActiveQuery 
	*/ 
	public function getAreas() 
	{ 
		return $this->hasMany(Area::className(), ['id_area' => 'id_area'])->viaTable('activo_area', ['id_activo' => 'id_activo', 'codigo' => 'codigo']); 
	} 

	/** 
	* @return \yii\db\ActiveQuery
	*/
	public function getMotivoDesincorporacion()
	{
		return $this->hasOne(MotivoDesincorporacion::className(), ['id_motivo_desincorporacion' => 'id_motivo_desincorporacion']);
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivoActivoAtributos()
    {
        return $this->hasMany(ActivoActivoAtributo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivoAtributos()
    {
        return $this->hasMany(ActivoAtributo::className(), ['id_activo_atributo' => 'id_activo_atributo'])->viaTable('activo_activo_atributo', ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlistamientos()
    {
        return $this->hasMany(Alistamiento::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBodegaActivos()
    {
        return $this->hasMany(BodegaActivo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasMany(Documento::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstructuraArbolActivos()
    {
        return $this->hasMany(EstructuraArbolActivo::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo']);
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getInspeccionActivoPadre()
	{
		return $this->hasMany(InspeccionActivo::className(), ['id_activo_padre' => 'id_activo']);
	}
	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getInspeccionActivosHijo()
	{
		return $this->hasMany(InspeccionActivo::className(), ['id_activo' => 'id_activo']);
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMarcaActivos()
    {
        return $this->hasMany(MarcaActivo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlanTrabajos()
    {
        return $this->hasMany(PlanTrabajo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRevisionActivos()
    {
        return $this->hasMany(RevisionActivo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getValorMonitoreoCondicionActivos()
    {
        return $this->hasMany(ValorMonitoreoCondicionActivo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getValorVariableActivos()
    {
        return $this->hasMany(ValorVariableActivo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getValorVariableActivoIdfs()
    {
        return $this->hasMany(ValorVariableActivoIdf::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVariableControlActivos()
    {
        return $this->hasMany(VariableControlActivo::className(), ['id_activo' => 'id_activo']);
    }
}
