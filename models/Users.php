<?php

namespace app\models;
use Yii;
use yii\db\ActiveRecord;
use yii\db\Query;
use yii\web\Session;

class Users extends ActiveRecord{

    public $permitida = false;
    
    public static function getDb()
    {
        return Yii::$app->db;
    }
    
    public static function tableName()
    {
        return 'usuario';
    }

    public function infoUsuario($id_usuario=null){
        $cond = '1=1';
        if($id_usuario)
            $cond = "usu.id_usuario = '$id_usuario'";

        $query = "
            SELECT
                usu.id,
                usu.id_usuario,
                usu.password,
                usu.fecha_creacion,
                usu.activate,
                per_usu.id_perfil,
                per.nombre AS perfil,
                emp.id_empleado As empleado_id,
                emp.codigo,
                tipo_identificacion,
                nro_identificacion,
                CONCAT(emp.nombre,' ',emp.apellido) AS nombre,
                gen.nombre AS genero,
                cat_lic.nombre AS categoria_licencia,
                emp.telefono,
                emp.direccion,
                correo_electronico,
                car.id_cargo AS id_cargo,
                car.nombre AS cargo,
                are.id_area AS id_area,
                are.nombre AS area,
                suc.nombre AS sucursal,
                ciu.nombre AS ciudad,
                empr.id_empresa AS id_empresa,
				empr.codigo AS codigo_empresa,
                empr.nombre AS empresa,
                empr.descripcion AS descripcion_empresa,
                empr.logo AS logo_empresa,
                empr.identificacion AS identificacion_empresa,
                empr.direccion AS direccion_empresa,
                empr.telefono AS telefono_empresa,
                empr.celular AS celular_empresa,
                empr.nro_resolucion_habilitacion AS nro_resolucion_habilitacion_empresa,
                empr.fecha_habilitacion AS fecha_habilitacion_empresa,
                ciu.nombre as ciudad_empresa,
                tip_empr.id_tipo_empresa AS id_tipo_empresa,
                tip_empr.nombre AS tipo_empresa,
                tip_empr.razon_encuesta,
                ver.id_version_pesv,
                ver.fecha_inicio,
                ver.fecha_fin,
                (SELECT id_proveedor FROM proveedor WHERE id_empresa = empr.id_empresa AND SUBSTRING_INDEX(id_tributaria, '-', 1) = nro_identificacion LIMIT 1) AS proveedor,
				emp.id_proveedor
			FROM usuario AS usu
            INNER JOIN perfil_usuario AS per_usu ON usu.id = per_usu.id
            INNER JOIN perfil AS per ON per_usu.id_perfil = per.id_perfil -- AND per.activate = 1
            INNER JOIN usuario_empleado AS usu_emp ON usu.id = usu_emp.id
            INNER JOIN empleado AS emp ON emp.id_empleado = usu_emp.id_empleado AND emp.activate = 1
            INNER JOIN empleado_cargo AS emp_car ON emp_car.id_empleado = emp.id_empleado
            INNER JOIN cargo AS car ON car.id_cargo = emp_car.id_cargo -- AND car.activate = 1
            INNER JOIN area AS are ON are.id_area = car.id_area -- AND are.activate = 1
            INNER JOIN sucursal AS suc ON suc.id_sucursal = are.id_sucursal -- AND suc.activate = 1
            -- INNER JOIN ciudad AS ciu ON ciu.id_ciudad = suc.id_ciudad AND ciu.activate = 1
            INNER JOIN localidad AS loc ON loc.id_localidad = suc.id_localidad -- AND loc.activate = 1
            INNER JOIN ciudad AS ciu ON ciu.id_ciudad = loc.id_ciudad -- AND ciu.activate = 1
            INNER JOIN empresa AS empr ON empr.id_empresa = suc.id_empresa AND emp.activate = 1
            INNER JOIN tipo_empresa AS tip_empr ON tip_empr.id_tipo_empresa = empr.id_tipo_empresa 
                    -- AND tip_empr.activate = 1
            INNER JOIN version_pesv AS ver ON ver.id_empresa = empr.id_empresa AND ver.activate = 1
            INNER JOIN genero AS gen ON gen.id_genero = emp.id_genero -- AND gen.activate = 1
            LEFT JOIN categoria_licencia AS cat_lic ON cat_lic.id_categoria_licencia = emp.id_categoria_licencia -- AND cat_lic.activate = 1
            WHERE $cond AND usu.activate = 1;
        "; // echo "<pre>".$query;die;
        return $result = Yii::$app->db->createCommand($query)->queryAll();
    }

    public function perfilesUsuariosEmpresa($id_empleado=null){
        $cond = 'WHERE usu_emp.id_empleado = -1';
        if($id_empleado){
            $cond = 'WHERE usu_emp.id_empleado = '.$id_empleado;
        }

        $query = (new Query())
            ->select([
                'id_perfil' => 'per.id_perfil',
                'nombre' => 'UPPER(per.nombre)',
                'id_empleado' => 'existe_perfil.id_empleado',
                'id_usuario' => 'existe_perfil.id_usuario',
                'password' => 'existe_perfil.password',
                'activate' => 'existe_perfil.activate',
                'app' => 'existe_perfil.app',
            ])
            ->from('version_pesv AS ver_pes')
            ->join('INNER JOIN', 'elemento_menu AS ele_men', 'ver_pes.id_version_pesv = ele_men.id_version_pesv AND ele_men.activate = 1')
            ->join('INNER JOIN', 'perfil_elemento_menu AS per_ele_menu', 'per_ele_menu.id_elemento = ele_men.id_elemento')
            ->join('INNER JOIN', 'perfil AS per', 'per_ele_menu.id_perfil = per.id_perfil AND per.activate = 1')
            ->join('LEFT JOIN', '(
                SELECT per_usu.id_perfil, usu_emp.id_empleado, usu.id_usuario, usu.password, usu.activate, usu.app
                FROM usuario_empleado AS usu_emp
                INNER JOIN usuario AS usu ON usu_emp.id = usu.id
                INNER JOIN perfil_usuario AS per_usu ON per_usu.id = usu.id
                '.$cond.'
            ) AS existe_perfil ON existe_perfil.id_perfil = per.id_perfil')
            ->andFilterWhere(['=', 'ver_pes.id_empresa', Yii::$app->user->identity->id_empresa])
            ->andFilterWhere(['=', 'ver_pes.activate', 1])
            ->groupBy('per.id_perfil, per.nombre')
            ->orderBy('per.nombre');
        return $query->all();
    }

    public $array_urls;
    Public $modulo;
    public function verificar_accesos_opciones_user($entrada, $acceso_activos = null){
        $url  = "";
        foreach($entrada as $key => $valor) {//echo $valor['url'];
            $this->modulo = $valor['url'];
            if(isset($valor['opciones'])){
                $this->armarLink($valor['opciones']);
            }
        }

        $ruta_requerida = Yii::$app->controller->module->requestedRoute;

        // die($ruta_requerida.' '.strpos($ruta_requerida, 'proveedor'));

        if (preg_match('~\\bpdfreporteautogestionpesv\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'fortalecimiento/reporteautogestionpesv';
        }

        if (preg_match('~\\blistainstrumentosteoria\\b~i', $ruta_requerida) ||
            preg_match('~\\bverinstrumentosteoria\\b~i', $ruta_requerida) ||
            preg_match('~\\bcrearinstrumentosteoria\\b~i', $ruta_requerida) ||
            preg_match('~\\beditarinstrumentosteoria\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'humano/instrumentoteoria';
        }

        if (preg_match('~\\blistadefinicionprueba\\b~i', $ruta_requerida) ||
            preg_match('~\\bverdefinicionprueba\\b~i', $ruta_requerida) ||
            preg_match('~\\bcreardefinicionprueba\\b~i', $ruta_requerida) ||
            preg_match('~\\beditardefinicionprueba\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'humano/definicionprueba';
        }

        if (preg_match('~\\bbusquedaprueba\\b~i', $ruta_requerida) ||
            preg_match('~\\blistapruebas\\b~i', $ruta_requerida) ||
            preg_match('~\\bverprueba\\b~i', $ruta_requerida) ||
            preg_match('~\\bcargaprueba\\b~i', $ruta_requerida) ||
            preg_match('~\\brealizaprueba\\b~i', $ruta_requerida) ||
            preg_match('~\\bconsolidadoresultadospruebas\\b~i', $ruta_requerida) ||
            preg_match('~\\bpdfprueba\\b~i', $ruta_requerida) ||
            preg_match('~\\bpdfcertificado\\b~i', $ruta_requerida) 
        ) {
            $ruta_requerida_aux = 'humano/realizarprueba';
        }

        if (preg_match('~\\bempleado\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'humano/documentacion';
        }

        if (preg_match('~\\bviewasocemptar\\b~i', $ruta_requerida) ||
			preg_match('~\\bedicionasociacionempltar\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'humano/asociaciontareatecnico';
        }

        if (preg_match('~\\bformularioverificacionpesv\\b~i', $ruta_requerida) ||
			preg_match('~\\bpdfverificacioncumplimientopesv\\b~i', $ruta_requerida) 
		){
            $ruta_requerida_aux = 'fortalecimiento/listaformularioetapas';
        }

        // Acceso desde gestión rrhh
        if (preg_match('~\\blistareasrrhh\\b~i', $ruta_requerida) ||
			preg_match('~\\bformulariotareasrrhh\\b~i', $ruta_requerida) ||
			preg_match('~\\bformularioduplicartarearrhh\\b~i', $ruta_requerida) ||
			preg_match('~\\bcreartareanovedadrrhh\\b~i', $ruta_requerida)
		){
			$ruta_requerida_aux = 'humano/busquedatareasrrhh';
		}

        if (preg_match('~\\blistadosolicitudtrabajorrhh\\b~i', $ruta_requerida) ||
            preg_match('~\\bformulariocreacionsoltarrrhh\\b~i', $ruta_requerida) ||
			preg_match('~\\bbusquedatareacrearsolrrhh\\b~i', $ruta_requerida) ||
			preg_match('~\\bsolicitudtrabajorrhh\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'humano/formatorrhh';
        }

        if (preg_match('~\\blistadordenestrabajorrhh\\b~i', $ruta_requerida) ||
			preg_match('~\\bcreartareaplaneacionrrhh\\b~i', $ruta_requerida) ||
            preg_match('~\\beditarordenplaneacionrrhh\\b~i', $ruta_requerida) ||
            preg_match('~\\beditarordenplaneacionmasivarrhh\\b~i', $ruta_requerida) ||
            preg_match('~\\beditartareaplaneacionmasivarrhh\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'humano/planeacionrrhh';
        }

        if (preg_match('~\\blistadordenestrabajocierrerrhh\\b~i', $ruta_requerida) ||
			preg_match('~\\bcreartareacierrerrhh\\b~i', $ruta_requerida) ||
            preg_match('~\\beditarordencierrerrhh\\b~i', $ruta_requerida) // ||
        ) {
            $ruta_requerida_aux = 'humano/cierrerrhh';
        }

        if (preg_match('~\\blistadordenestrabajocerradarrhh\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'humano/edicionotcerradarrhh';
        }

        if (preg_match('~\\blistarepnovedadesrrhh\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'humano/repnovedadesrrhh';
        }

        if (preg_match('~\\bconsultareadmonrrhh\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'humano/bconsultareadmonrrhh';
        }

        if (preg_match('~\\blistaotscerradasrrhh\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'humano/botscerradasrrhh';
        }

        if (preg_match('~\\bplanmanto/asociaciontareasactrrhh\\b~i', $ruta_requerida)
            || preg_match('~\\bplanmanto/edicionasignacionrrhh\\b~i', $ruta_requerida)
        ) {
			$ruta_requerida_aux = 'humano/asociaciontareasactrrhh';
        }

        if (preg_match('~\\bplanmanto/fechasprogramarrhh\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'humano/fechasprogramarrhh';
        }

        if (preg_match('~\\bplanmanto/programanogeneradorrhh\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'humano/programanogeneradorrhh';
        }

        if (preg_match('~\\bplanmanto/generacionprogramarrhh\\b~i', $ruta_requerida) 
		) {
            $ruta_requerida_aux = 'humano/generacionprogramarrhh';
        }

        if (preg_match('~\\bplanmanto/reprogramacionprogramarrhh\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'humano/reprogramacionprogramarrhh';
        }

        if (preg_match('~\\bplanmanto/cronogramaprogramarrhh\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'humano/cronogramaprogramarrhh';
        }

        if (preg_match('~\\bhumano/guardadoasignacionhorario_empleado\\b~i', $ruta_requerida) ||
			preg_match('~\\bhumano/verhorariosasignados\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'humano/asociacionhorario';
        }



















        // Acceso desde gestión de activos
        if (preg_match('~\\btareateorica\\b~i', $ruta_requerida)) {
			$ruta_requerida_aux = 'vehiculo/creaciontareateorica';
        }

        if (preg_match('~\\bcreaciontareateorica\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/creaciontareateorica';
        }

        if (preg_match('~\\barboltareas\\b~i', $ruta_requerida) && $acceso_activos == 'gestiontareas') {
            $ruta_requerida_aux = 'vehiculo/arboltareas';
        }

        if (preg_match('~\\bplanmanto/asociaciontareasact\\b~i', $ruta_requerida)
			|| preg_match('~\\bplanmanto/view\\b~i', $ruta_requerida)
            || preg_match('~\\bplanmanto/edicionasignacion\\b~i', $ruta_requerida)
        ) {
			$ruta_requerida_aux = 'vehiculo/asociaciontareasact';
        }

        if (preg_match('~\\bplanmanto/fechasprograma\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/fechasprograma';
        }
		
        if (preg_match('~\\bplanmanto/generacionprograma\\b~i', $ruta_requerida) 
			|| preg_match('~\\bplanmanto/planproyectado\\b~i', $ruta_requerida)
			|| preg_match('~\\bplanmanto/generarplantarea\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'vehiculo/generacionprograma';
        }

        if (preg_match('~\\bplanmanto/reprogramacionprograma\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/reprogramacionprograma';
        }

        if (preg_match('~\\bplanmanto/cronogramaprograma\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/cronogramaprograma';
        }

        if (preg_match('~\\bplanmanto/programanogenerado\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/programanogenerado';
        }

        if (preg_match('~\\bplanmanto/actualizavariablecontrol\\b~i', $ruta_requerida)
			|| preg_match('~\\bplanmanto/editarvarctrl\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'vehiculo/actualizavariablecontrol';
        }

        if (preg_match('~\\bplanmanto/actualizavariablecontrolidf\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/actualizavariablecontrolidf';
        }

        if (preg_match('~\\bplanmanto/actualizavariablecontrolpre\\b~i', $ruta_requerida)
			|| preg_match('~\\bplanmanto/editarvarctrlpre\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'vehiculo/actualizavariablecontrolpre';
        }

        if (preg_match('~\\bvehiculo/guardadoasignacionhorario_empleadogactivos\\b~i', $ruta_requerida) ||
			preg_match('~\\bvehiculo/verhorariosasignadosgactivos\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'vehiculo/asociacionhorariogactivos';
        }

        if (preg_match('~\\bformularioalistsuper\\b~i', $ruta_requerida) ||
            preg_match('~\\bpdfrevision\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'vehiculo/alistsuper';
        }

        if (preg_match('~\\bformularioinspeccionbimensual\\b~i', $ruta_requerida) ||
            preg_match('~\\bpdfrevision\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'vehiculo/inspeccionbimensual';
        }


        if (preg_match('~\\binspeccionperiodica\\b~i', $ruta_requerida) ||
			preg_match('~\\bformularioinspeccionperiodica\\b~i', $ruta_requerida) ||
			preg_match('~\\bpdfinspeccionperiodica\\b~i', $ruta_requerida)
			
        ) {
            $ruta_requerida_aux = 'vehiculo/binspeccionperiodica';
        }





        if (preg_match('~\\bcontrolactivos/inspecciones\\b~i', $ruta_requerida)||
			preg_match('~\\bcontrolactivos/createinspeccion\\b~i', $ruta_requerida) ||
			preg_match('~\\bcontrolactivos/verinspeccion\\b~i', $ruta_requerida) ||
			preg_match('~\\bcontrolactivos/updateinspeccion\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'vehiculo/inspecciones';
        }

        if (preg_match('~\\bformulariotareas\\b~i', $ruta_requerida) ||
			preg_match('~\\bformularioduplicartarea\\b~i', $ruta_requerida) ||
			preg_match('~\\bcreartareanovedad\\b~i', $ruta_requerida) ||
			preg_match('~\\blistareas\\b~i', $ruta_requerida) ||
			preg_match('~\\bguardadescartemasivotareas\\b~i', $ruta_requerida)
        ) {
			$ruta_requerida_aux = 'vehiculo/busquedatareas';
		}

        if (preg_match('~\\blistadosolicitudtrabajo\\b~i', $ruta_requerida) ||
            preg_match('~\\bformulariocreacionsoltar\\b~i', $ruta_requerida) ||
			preg_match('~\\bbusquedatareacrearsol\\b~i', $ruta_requerida) ||
			preg_match('~\\bsolicitudtrabajo\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'vehiculo/formato';
        }

        if (preg_match('~\\blistadordenestrabajo\\b~i', $ruta_requerida) ||
			preg_match('~\\bcreartareaplaneacion\\b~i', $ruta_requerida) ||
            preg_match('~\\beditarordenplaneacion\\b~i', $ruta_requerida) ||
            preg_match('~\\beditarordenplaneacionmasiva\\b~i', $ruta_requerida) ||
            preg_match('~\\beditartareaplaneacionmasiva\\b~i', $ruta_requerida) ||
			preg_match('~\\bguardaplaneacionmasivatareas\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'vehiculo/planeacion';
        }

        if (preg_match('~\\blistadordenestrabajoprogramacion\\b~i', $ruta_requerida) ||
			preg_match('~\\beditarordenprogramacion\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'vehiculo/programacion';
        }

        if (preg_match('~\\blistadordenestrabajoejecucion\\b~i', $ruta_requerida) ||
            preg_match('~\\bcreartareaejecucion\\b~i', $ruta_requerida) ||
			preg_match('~\\beditarordenejecucion\\b~i', $ruta_requerida) ||
			preg_match('~\\bejecucionorden\\b~i', $ruta_requerida) 
		){
            $ruta_requerida_aux = 'vehiculo/ejecucion';
        }

        if (preg_match('~\\blistadordenestrabajocierre\\b~i', $ruta_requerida) ||
			preg_match('~\\bcreartareacierre\b~i', $ruta_requerida) ||
            preg_match('~\\beditarordencierre\\b~i', $ruta_requerida) ||
			preg_match('~\\beditartareacierremasiva\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'vehiculo/cierre';
        }

        if (preg_match('~\\blistadordenestrabajocerrada\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'vehiculo/edicionotcerrada';
        }

        if (preg_match('~\\blistarepnovedades\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'vehiculo/repnovedades';
        }

        if (preg_match('~\\bconsultareadmon\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/bconsultareadmon'; 
        }

        if (preg_match('~\\bconsulta_inspecciones\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/consulta_inspecciones';
        }	

        if (preg_match('~\\blistaotscerradas\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/botscerradas';
        }

        if (preg_match('~\\btareasweibull\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'vehiculo/weibull';
        }

        if (preg_match('~\\bregistromuestraslubricante\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/registromuestra';
        }

        if (preg_match('~\\bparte\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'vehiculo/parte'; 
        }

        if (preg_match('~\\bactivo\\b~i', $ruta_requerida) && $acceso_activos == 'vehiculo') {
            $ruta_requerida_aux = 'vehiculo/activo';
        }

        if (preg_match('~\\btaxonomia\\b~i', $ruta_requerida)) {
			$ruta_requerida_aux = 'vehiculo/taxonomia';
        }
		
        if (preg_match('~\\barbolact\\b~i', $ruta_requerida)) {
			$ruta_requerida_aux = 'vehiculo/arbolact';
        }
				
        if (preg_match('~\\barbolacbod\\b~i', $ruta_requerida)) {
			$ruta_requerida_aux = 'suministros/arbolacbod';
        }

        if (preg_match('~\\bfuec\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'operaciones/fuec';
        }

        if (//preg_match('~\\blistainstrumentosteoria\\b~i', $ruta_requerida) ||
			preg_match('~\\bkmdesempeno\\b~i', $ruta_requerida) ||
            preg_match('~\\bverkmdesempeno\\b~i', $ruta_requerida) ||
            preg_match('~\\bcrearkmdesempeno\\b~i', $ruta_requerida) ||
            preg_match('~\\beditarkmdesempeno\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'humano/kmdesempeno';
        }

		if (preg_match('~\\bbasedatosconfiabilidad\\b~i', $ruta_requerida) ||
			preg_match('~\\blistadatosconfiabilidad\\b~i', $ruta_requerida) ||
            preg_match('~\\bverdatosconfiabilidad\\b~i', $ruta_requerida) ||
            preg_match('~\\bcreardatosconfiabilidad\\b~i', $ruta_requerida) ||
            preg_match('~\\beditardatosconfiabilidad\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'humano/basedatosconfiabilidad';
        }

        if (preg_match('~\\bregistrocons\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'operaciones/registrocons';
        }

        if (preg_match('~\\bcreateregistroincacc\\b~i', $ruta_requerida) ||
			preg_match('~\\bupdateregistroincacc\\b~i', $ruta_requerida) ||
			preg_match('~\\blistaregistroincacc\\b~i', $ruta_requerida) ||
			preg_match('~\\bpdfreporte\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'operaciones/registroincacc';
        }

        if (preg_match('~\\bformulariorevision\\b~i', $ruta_requerida) ||
            preg_match('~\\bpdfrevision\\b~i', $ruta_requerida) ||
			preg_match('~\\bauditoriarevision\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'operaciones/revision';
        }

        if (preg_match('~\\bformulariorevisionrutas\\b~i', $ruta_requerida) ||
            preg_match('~\\bpdfrevisionrutas\\b~i', $ruta_requerida) ||
			preg_match('~\\bauditoriarevisionrutas\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'operaciones/revisionrutas';
        }

        if (preg_match('~\\bformulariollantas\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'operaciones/formulariollantas';
        }

        if (preg_match('~\\bconsultas_transaccio\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'operaciones/consultas_transaccio';
        }

        if (preg_match('~\\blistapartesinventario\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/inventario';
        }
    
        if (preg_match('~\\blistarequisiciones\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/requisicionmateriales';
        }

        if (preg_match('~\\blistacotizaciones\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/cotizacion';
        }
    
        if (preg_match('~\\blistasolicitudcompra\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/solicitudcompra';
        }

        if (preg_match('~\\blistaordenescompra\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/ordencompra';
        }

        if (preg_match('~\\blistaremisiones\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/remision';
        }

        if (preg_match('~\\blistaentradasalmacen\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/entradaalmacen';
        }

        if (preg_match('~\\blistalistasuministro\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/listasuministro';
        }

        if (preg_match('~\\blistasalidasalmacen\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/salidaalmacen';
        }

        if (preg_match('~\\blistafacturas\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/factura';
        } 

        if (preg_match('~\\blistasalidasactivo\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'suministros/salidaactivo';
        }

        if (preg_match('~\\bguardaregistro\\b~i', $ruta_requerida) ||
			preg_match('~\\beditaregistro\\b~i', $ruta_requerida) ||
			preg_match('~\\bborraregistro\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'tablaspropiasempresa/tablaspropias';
        }

        if (preg_match('~\\blistadocumentospnc\\b~i', $ruta_requerida) ||
			preg_match('~\\bcreate_pnc\\b~i', $ruta_requerida) ||
			preg_match('~\\bupdate_pnc\\b~i', $ruta_requerida) ||
			preg_match('~\\bview_pnc\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'suministros/pnc';
        }



/*
        if (preg_match('~\\bindicadoresgestion\\b~i', $ruta_requerida)) {
            $ruta_requerida_aux = 'indicadoresgestion/indicadoresgenerales';
        }

        if (preg_match('~\\bformulariorevision\\b~i', $ruta_requerida) ||
            preg_match('~\\bpdfrevision\\b~i', $ruta_requerida) ||
			preg_match('~\\bauditoriarevision\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'vehiculo/revision';
        }

        if (preg_match('~\\bformulariorevisionmultiopcion\\b~i', $ruta_requerida) ||
            preg_match('~\\bpdfrevisionmultiopcion\\b~i', $ruta_requerida) 
            // preg_match('~\\bauditoriarevision\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'vehiculo/revisionmultiopcion';
        }
*/
        if (preg_match('~\\bsuministros/viewasocioaciontipoestado\\b~i', $ruta_requerida)
            || preg_match('~\\bsuministros/edicionAsignacionasocioaciontipoestado\\b~i', $ruta_requerida)
        ) {
            $ruta_requerida_aux = 'parametros/estadodoctipodoc';
        }

		if (preg_match('~\\bcreartareasactivos\\b~i', $ruta_requerida)
		) {
            $ruta_requerida_aux = 'operaciones/formulariollantas';
        }


        $array_parametros = ['agrupacionkit','marca','grupoinventario','subgrupoinventario',
								'tipoembalaje','disposicionfinal','requisitoalmacenamiento','materialfabricacion',
								'calidadrepuesto','tipofabricacion','variablecontrol','intervalovolumen',
								'intervalopeso','continente','pais','departamento','ciudad','sistemamedida','grupoimpositivo',
								'tipoinventario','tipoinventarioextension', 'grupomedida','unidadmedida','proveedor','documentoexterno','parteatributo',
								'tipoactivo','modelo','activoatributo','criticidad','tiposervicio','claseactivo','prioridad',
								'sintoma','causabasica','zonamaquina','permiso','area','cargo','causainmediata','tipopolitica','frecuencia','herramienta',
								'accion','permisotrabajo','oficio','monitoreocondicion','mododeteccion','causaparadatarea','categorialicencia','criteriocalculo',
								'plantrabajotarea', 'complemento', 'subproceso', 'estadocontrolactivos','lugaroperacion', 'normaiso', 'tipodocumentosig',
								'tipotransaccion', 'conceptotransaccion','sucursal','localidad','lugaralmacenamiento','clasificacionabc','empleadoestado',
								'estadodoctipodoc','campo','opcion','tipoalistamiento','tematica','tematicabitacora','indicadorpesv','clasificacionresultadoesperado',
								'clasificacionetapacompetencia','clasificacionconfiabilidadrrhh','grupotrabajo','restriccion','zona','motivotransaccion',
								'motivodesincorporacion','indicadordesempeno','agrupaciontarea','conceptopso','tiporepuestoinventario',
								'clasedocumento','empleadoatributo','contratante','contrato','convenio','empresa', 'causaincidenteaccidente',
								'procedimientoaplicadoaccidentesincidentes','actorvial','intervencionaccidenteincidente','afectacionserviciooperacionaccidenteincidente','accioncorrectiva',
								'accionmejora','resultadofallojuridico','tipoacuerdo','tipoafectacion','especificaciondisciplinaria','fallodisciplinario','efectoaccidenteincidente',
								'rollesionado','lesionaccidenteincidente','estadoevento','nivelcargo',
								'opcionrevision', 'tipoalistamiento', 'politica','agrupadortareas','estado','tiposeguridadcomponente','anio','tipotiempo','clasificacion','turno',
								'formularioatributo','formulario','solucionnovedad','seriales'
							 ];
        foreach ($array_parametros as $key => $value) {
            if (preg_match('~\\b'.$value.'\\b~i', $ruta_requerida)) {
                $ruta_requerida_aux = 'parametros/'.$value;
            }
        }

        $ruta_requerida = isset($ruta_requerida_aux)?$ruta_requerida_aux:$ruta_requerida;
        // echo "<pre>ruta_requerida : ";print_r($ruta_requerida);// die;
        // echo "<pre>ruta_requerida_aux : ";print_r($ruta_requerida_aux);// die;
		// echo "<pre>";print_r($this->array_urls);
        $permitida = null;
		if($this->array_urls ){
			foreach($this->array_urls AS $link => $key){
				// echo "<br>$key => $link = $ruta_requerida";
				if($link == $ruta_requerida){
					// echo "<pre>";print_r(array('validacion' => 1 , 'key' => $key));
					return $permitida = array('validacion' => 1 , 'key' => $key);
				}
			}
		}

        return $permitida;
    }

    /*Consulta de secciones de un formulario junto con sus campos y respectivas opciones pasandole el id del formulario padre*/
    public function seccionesFormulario($index, $campos = null){//exit("->".$index);
        $array_secciones = [];
        //Se arma opciones menu
        $query = "
            SELECT id_elemento AS id, nombre, elemento_padre_id, url,imagen
            FROM elemento_menu WHERE elemento_padre_id =$index AND activate = 1 AND menu = 0
        ";
        $elementos = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($elementos as $key => $value) {
            $array_secciones[$value['id']]['nombre'] = $value['nombre'];
            $array_secciones[$value['id']]['campos'] = $this->camposFormulario($value['id'], $campos);
        }
        return $array_secciones;
    }

    /**
    * Consulta de secciones de un formulario junto con sus campos y respectivas opciones pasandole el id del formulario padre
    * Se usa en inspecciones y revision preoperacional
    **/
    public function seccionesFormulario_new($index, $marca=null, $codigo_alistamiento=null, $id_tipo_alistamiento=null){//exit("->".$index);
        $array_secciones = [];
		$array_campos_secciones = [];

		$cond_alistamiento = '';
		if(isset($id_tipo_alistamiento)){
			$cond_alistamiento = " AND tipo_alistamiento.id_tipo_alistamiento = $id_tipo_alistamiento";
		}

		if(isset($marca)){
			//Se arma opciones menu
			$query = "
				SELECT elemento_menu.id_elemento AS id, tipo_alistamiento_campo.id_campo
				FROM elemento_menu
				INNER JOIN elemento_menu_campo ON elemento_menu_campo.id_elemento = elemento_menu.id_elemento
				INNER JOIN tipo_alistamiento_campo ON elemento_menu_campo.id_campo = tipo_alistamiento_campo.id_campo
					AND tipo_alistamiento_campo.activate = 1
				INNER JOIN tipo_alistamiento ON tipo_alistamiento.id_tipo_alistamiento = tipo_alistamiento_campo.id_tipo_alistamiento 
					AND tipo_alistamiento.id_marca = $marca 
					AND tipo_alistamiento.activate = 1 $cond_alistamiento
				WHERE elemento_padre_id = $index AND elemento_menu.activate = 1 AND menu = 0
			"; 
			// exit('<pre>'.$query);
			$elementos = Yii::$app->db->createCommand($query)->queryAll();
			foreach ($elementos as $key => $value) {
				$array_campos_secciones[$value['id']][] = $value['id_campo'];
			}
        }

        //Se arma opciones menu
        $query = "
            SELECT id_elemento AS id, nombre, elemento_padre_id, url,imagen
            FROM elemento_menu WHERE elemento_padre_id = $index AND activate = 1 AND menu = 0
        ";
        $elementos = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($elementos as $key => $value) {
			if($array_campos_secciones[$value['id']]){
				$array_secciones[$value['id']]['nombre'] = $value['nombre'];
				$campos = implode(',', (array)$array_campos_secciones[$value['id']]);
				$array_secciones[$value['id']]['campos'] = $this->camposFormulario($value['id'], $campos);
			}
			
			if(!isset($marca)){
				$array_secciones[$value['id']]['nombre'] = $value['nombre'];
				$array_secciones[$value['id']]['campos'] = $this->camposFormulario($value['id']);				
			}
        }

		return $array_secciones;
    }	

    /**
    * Consulta de secciones de un alistamiento dado
    * Se usa en inspecciones de rutas
    **/
    public function seccionesAlistamiento($id_tipo_alistamiento=null, $id_elemento = null){//exit("->".$index);
        $array_secciones = [];
		$array_campos_opciones = [];

        //Se arma opciones menu
        $query = "
			SELECT 
				tipo_alistamiento.id_tipo_alistamiento
				, TRIM(tipo_alistamiento.nombre) AS tipo_alistamiento
				, campo.label AS nombre_campo
				, campo.id_campo
				, TRIM(campo.label) AS campo
				, campo.tipo_dato AS tipo_dato_campo
				, campo.validacion AS validacion_campo
				, cell_bootstrap AS cell_bootstrap_campo
				, elemento_menu_campo.obligatorio AS obligatorio_campo
				, elemento_menu_campo.salto AS salto_campo
				, elemento_menu_campo.visible AS visible_campo
				, campo.tipo_campo AS tipo_campo_campo
				, campo.texto_ayuda AS texto_ayuda_campo
				, campo.imagen AS imagen_campo
				, opcion.id_opcion
				, opcion.nombre AS texto_opcion
				, opcion.texto_ayuda AS texto_ayuda_opcion
				, opcion.imagen AS imagen_opcion
				, opcion.valor AS valor_opcion
			FROM tipo_alistamiento
			INNER JOIN tipo_alistamiento_campo ON tipo_alistamiento.id_tipo_alistamiento = tipo_alistamiento_campo.id_tipo_alistamiento and tipo_alistamiento_campo.activate = 1
			INNER JOIN elemento_menu_campo ON elemento_menu_campo.id_campo = tipo_alistamiento_campo.id_campo AND elemento_menu_campo.id_elemento = $id_elemento
			INNER JOIN campo ON campo.id_campo = tipo_alistamiento_campo.id_campo AND campo.activate = 1
			LEFT JOIN campo_opcion ON campo.id_campo = campo_opcion.id_campo
			LEFT JOIN opcion ON opcion.id_opcion = campo_opcion.id_opcion AND opcion.activate = 1
			WHERE tipo_alistamiento.id_tipo_alistamiento = $id_tipo_alistamiento and tipo_alistamiento.activate = 1
        ";
		// echo "<pre>".$query;
        $elementos = Yii::$app->db->createCommand($query)->queryAll();
		
        foreach ($elementos as $key => $value) {
			$array_campos_opciones[$value['id_tipo_alistamiento']][$value['id_campo']][$value['id_opcion']] = [
				'value_opcion' => $value['id_opcion'],
				'texto_opcion' => TRIM($value['texto_opcion']),
				'texto_ayuda_opcion' => $value['texto_ayuda_opcion'],
				'imagen_opcion' => $value['imagen_opcion'],
				'valor_opcion' => $value['valor_opcion'],
			];
			
        }
		
        foreach ($elementos as $key => $value) {
			$array_secciones[$value['id_tipo_alistamiento']]['nombre'] = $value['tipo_alistamiento'];
			$array_secciones[$value['id_tipo_alistamiento']]['campos'][$value['id_campo']] = [
				'texto_campo' => $value['campo'],
				'nombre_campo' => $value['nombre_campo'],
				'obligatorio_campo' => $value['obligatorio_campo'],
				'tipo_dato_campo' => $value['tipo_dato_campo'],
				'validacion_campo' => $value['validacion_campo'],
				'cell_bootstrap_campo' => $value['cell_bootstrap_campo'],
				'salto_campo' => $value['salto_campo'],
				'visible_campo' => $value['visible_campo'],
				'tipo_campo_campo' => $value['tipo_campo_campo'],
				'texto_ayuda_campo' => $value['texto_ayuda_campo'],
				'imagen_campo' => $value['imagen_campo'],
				'valor_campo' => null,
				'opciones' => $array_campos_opciones[$value['id_tipo_alistamiento']][$value['id_campo']]
			];
        }

		return $array_secciones;
    }	

    /**
    * Consulta de secciones de una verificacion requerimiento pesv
    * Se usa en verificación cumplimiento requisitos pesv
    **/
    public function seccionesVerificacionPesv($id_elemento){
        //Se arma secciones formulario
        $query = "
			SELECT
				elemento_menu.nombre AS formulario
				,campo.id_campo
				, TRIM(campo.label) AS campo
				, campo.tipo_dato AS tipo_dato_campo
				, campo.validacion AS validacion_campo
				, cell_bootstrap AS cell_bootstrap_campo
				, elemento_menu_campo.obligatorio AS obligatorio_campo
				, elemento_menu_campo.salto AS salto_campo
				, elemento_menu_campo.visible AS visible_campo
				, campo.tipo_campo AS tipo_campo_campo
				, campo.texto_ayuda AS texto_ayuda_campo
				, campo.imagen AS imagen_campo
				, opcion.id_opcion
				, opcion.nombre AS texto_opcion
				, opcion.texto_ayuda AS texto_ayuda_opcion
				, opcion.imagen AS imagen_opcion
				, opcion.valor AS valor_opcion
			FROM elemento_menu
			INNER JOIN elemento_menu_campo ON elemento_menu_campo.id_elemento = elemento_menu.id_elemento
			INNER JOIN campo ON campo.id_campo = elemento_menu_campo.id_campo AND campo.activate = 1
			LEFT JOIN campo_opcion ON campo.id_campo = campo_opcion.id_campo
			LEFT JOIN opcion ON opcion.id_opcion = campo_opcion.id_opcion AND opcion.activate = 1
			WHERE elemento_menu.id_elemento = $id_elemento
        ";
		// echo "<pre>".$query;
        $elementos = Yii::$app->db->createCommand($query)->queryAll();

        foreach ($elementos as $key => $value) {
			$array_campos_opciones[$value['id_campo']][$value['id_opcion']] = [
				'value_opcion' => $value['id_opcion'],
				'texto_opcion' => TRIM($value['texto_opcion']),
				'texto_ayuda_opcion' => $value['texto_ayuda_opcion'],
				'imagen_opcion' => $value['imagen_opcion'],
				'valor_opcion' => $value['valor_opcion'],
			];
			
        }
		
        foreach ($elementos as $key => $value) {
			$array_secciones['nombre'] = $value['formulario'];
			$array_secciones['campos'][$value['id_campo']] = [
				'texto_campo' => $value['campo'],
				'nombre_campo' => $value['nombre_campo'],
				'obligatorio_campo' => $value['obligatorio_campo'],
				'tipo_dato_campo' => $value['tipo_dato_campo'],
				'validacion_campo' => $value['validacion_campo'],
				'cell_bootstrap_campo' => $value['cell_bootstrap_campo'],
				'salto_campo' => $value['salto_campo'],
				'visible_campo' => $value['visible_campo'],
				'tipo_campo_campo' => $value['tipo_campo_campo'],
				'texto_ayuda_campo' => $value['texto_ayuda_campo'],
				'imagen_campo' => $value['imagen_campo'],
				'valor_campo' => null,
				'opciones' => $array_campos_opciones[$value['id_campo']]
			];
        }

		return $array_secciones;
	}

    public function seccionesPruebasDefinidas($index){//exit("->".$index);
        $array_secciones = [];
        $array_campos_secciones = [];
        //Se arma campos segun id_elemento

		$innerJoin = "";
		// Si se realiza una edición se debe tomar en cuentas solo loa cargos incluidos actualmente.
		if($index){
			$id_definicion_prueba = $index;
			$innerJoin = "
				INNER JOIN campo_cargo ON campo_cargo.id_campo = campo.id_campo AND campo_cargo.activate = 1
				INNER JOIN definicion_prueba_cargo AS def_pru_car ON def_pru_car.id_cargo = campo_cargo.id_cargo 
				AND definicion_prueba.id_definicion_prueba = $index
				AND definicion_prueba.id_definicion_prueba = def_pru_car.id_definicion_prueba
				AND def_pru_car.activate = 1
			";
		}

        //Se agrega campo peso_tematica asumiendo de forma TEMPORAL que el peso de las temáticas es el mismo
		$query = "
		SELECT 
			tematica.id_tematica AS id, ele_men_cam_def_pru.id_campo
		FROM definicion_prueba
		INNER JOIN ele_men_cam_def_pru ON ele_men_cam_def_pru.id_definicion_prueba = definicion_prueba.id_definicion_prueba AND ele_men_cam_def_pru.activate=1
		INNER JOIN campo ON campo.id_campo = ele_men_cam_def_pru.id_campo AND campo.activate=1
		$innerJoin
		INNER JOIN tematica ON campo.id_tematica = tematica.id_tematica AND tematica.activate=1
		INNER JOIN definicion_prueba_tematica ON definicion_prueba_tematica.id_definicion_prueba = definicion_prueba.id_definicion_prueba AND definicion_prueba_tematica.activate=1
		WHERE definicion_prueba.id_definicion_prueba=".$index;
		// exit("<pre>".$query);
        $elementos = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($elementos as $key => $value) {
            //relacion entre temática(id) e item(id_campo)
            $array_campos_secciones[$value['id']][] = $value['id_campo'];
        }

        //Se arma opciones segun campo
        $query = "
			SELECT 
				tematica.id_tematica AS id, tematica.nombre ,definicion_prueba_tematica.peso_tematica AS peso_tematica, definicion_prueba.encuesta
			FROM definicion_prueba
			INNER JOIN definicion_prueba_tematica ON definicion_prueba_tematica.id_definicion_prueba = definicion_prueba.id_definicion_prueba AND definicion_prueba_tematica.activate=1
			INNER JOIN tematica ON tematica.id_tematica = definicion_prueba_tematica.id_tematica AND tematica.activate=1
			WHERE definicion_prueba.id_definicion_prueba=".$index."
			GROUP BY tematica.nombre
        ";
        $elementos = Yii::$app->db->createCommand($query)->queryAll();

        foreach ($elementos as $key => $value) {
            if($array_campos_secciones[$value['id']]){
                $array_secciones[$value['id']]['peso_tematica'] = $value['peso_tematica'];
                $array_secciones[$value['id']]['nombre'] = $value['nombre'];
                $array_secciones[$value['id']]['encuesta'] = $value['encuesta'];

                $campos = implode(',', (array)$array_campos_secciones[$value['id']]);
                $array_secciones[$value['id']]['campos'] = $this->camposFormularioPruebas($index, $campos);
            }
        }

        return $array_secciones;
    } 

    public function camposFormularioPruebas($index, $campos=null){
        $cond_campos = '';
        if($campos){
            $cond_campos = 'AND cam.id_campo IN ('.$campos.')';
        }

        $array_campos = [];
        $query = '
            SELECT 
              tem.id_tematica AS id_tematica,
              cam.id_campo AS id_campo,
              ele_def.peso AS peso_opcion,
              cam.label AS texto_campo, 
              cam.nombre AS nombre_campo,
              ele_cam.obligatorio As obligatorio_campo, 
              cam.tipo_dato AS tipo_dato_campo, 
              cam.validacion AS validacion_campo,
			  cam.nombre_tabladb,
			  cam.campo_tabladb,
              ele_cam.cell_bootstrap AS cell_bootstrap_campo, 
              ele_cam.salto AS salto_campo, 
              ele_cam.visible AS visible_campo, 
              cam.tipo_campo AS tipo_campo_campo, 
              cam.texto_ayuda AS texto_ayuda_campo,
              cam.imagen AS imagen_campo,
			  cam_pad.id_opcion AS opcion_dependencia,
			  cam_pad.id_campo AS campo_dependiente,
			  depend.id_campo AS dependencia,
              opciones.id_opcion AS value_opcion,
              opciones.nombre AS texto_opcion,
              opciones.texto_ayuda AS texto_ayuda_opcion,
              opciones.imagen AS imagen_opcion,
              opciones.opcion_correcta AS opcion_correcta,
              respuestas.valor AS valor_campo,
              archivos.id_archivo,
              archivos.nombre AS nombre_archivo
            FROM elemento_menu AS ele
            INNER JOIN elemento_menu_campo AS ele_cam ON ele.id_elemento = ele_cam.id_elemento AND ele_cam.activate=1 AND ele_cam.id_definicion_prueba='.$index.'
            INNER JOIN ele_men_cam_def_pru AS ele_def ON ele_cam.id_campo=ele_def.id_campo AND ele_cam.id_elemento = ele_def.id_elemento AND ele_cam.id_version_pesv = ele_def.id_version_pesv AND ele_def.activate=1
            INNER JOIN definicion_prueba ON ele_def.id_definicion_prueba = definicion_prueba.id_definicion_prueba AND definicion_prueba.id_definicion_prueba='.$index.'
            INNER JOIN campo AS cam ON ele_cam.id_campo = cam.id_campo AND cam.activate = 1 '.$cond_campos.'
            INNER JOIN tematica AS tem ON cam.id_tematica = tem.id_tematica AND tem.activate=1
			LEFT JOIN campo_padre AS cam_pad ON cam.id_campo = cam_pad.campo_padre_id
			LEFT JOIN campo_padre AS depend ON cam.id_campo = depend.id_campo
            LEFT JOIN (
              select campo_opcion.opcion_correcta,campo.id_campo, opcion.id_opcion, opcion.nombre, opcion.texto_ayuda, opcion.imagen 
              from campo
              inner join campo_opcion ON campo.id_campo = campo_opcion.id_campo
              LEFT join opcion ON campo_opcion.id_opcion = opcion.id_opcion and opcion.activate = 1
              where campo.activate = 1
            ) AS opciones ON opciones.id_campo = cam.id_campo
            LEFT JOIN (
              SELECT * FROM resultado_elemento WHERE activate = 1  AND id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
            ) AS respuestas ON ele_cam.id_elemento = respuestas.id_elemento AND ele_cam.id_campo = respuestas.id_campo
            LEFT JOIN (
              SELECT * FROM archivo where id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
            ) AS archivos ON archivos.id_elemento = ele_cam.id_elemento AND archivos.id_campo = cam.id_campo
            -- ORDER BY ele_cam.orden, archivos.nombre
			ORDER BY ele_cam.orden
        ';  
        // exit("<pre>".$query);
        $elementos = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($elementos as $value){
            if(!isset($array_campos[$value['id_campo']])){
                $array_campos[$value['id_campo']] = array(
                    'id_campo' => $value['id_campo'],
                    'texto_campo' => $value['texto_campo'],
                    'nombre_campo' => $value['nombre_campo'],
                    'obligatorio_campo' => $value['obligatorio_campo'],
                    'tipo_dato_campo' => $value['tipo_dato_campo'],
                    'validacion_campo' => $value['validacion_campo'],
                    'cell_bootstrap_campo' => $value['cell_bootstrap_campo'],
                    'salto_campo' => $value['salto_campo'],
                    'visible_campo' => $value['visible_campo'],
                    'tipo_campo_campo' => $value['tipo_campo_campo'],
                    'texto_ayuda_campo' => $value['texto_ayuda_campo'],
                    'imagen_campo' => $value['imagen_campo'],
                    'valor_campo' => $value['valor_campo'],
                    'peso_opcion' => $value['peso_opcion'],
					'tabla_basica' => $value['nombre_tabladb'],
					'opcion_dependencia' => $value['opcion_dependencia'],
					'campo_dependiente' => $value['campo_dependiente'],
					'dependencia' => $value['dependencia'],
                );

				if($value['tipo_campo_campo'] == 'tablabasica'){
					$campos = 'id_'.$value['nombre_tabladb'].','.$value['campo_tabladb'];
					foreach((new Consultas)->consultarTabla($value['nombre_tabladb'], $campos, $condicion=null) AS $keyoption => $dataopcion){
						$texto_opcion = '';
						foreach(explode(',',$value['campo_tabladb']) AS $nombre_campo){
							$texto_opcion.=$dataopcion[$nombre_campo].' - ';
						}

						$array_campos[$value['id_campo']]['opciones'][$dataopcion['id_'.$value['nombre_tabladb']]] = array (
							'value_opcion' => $dataopcion['id_'.$value['nombre_tabladb']],
							'texto_opcion' => TRIM($texto_opcion, ' - '),
							'texto_ayuda_opcion' => 'texto_ayuda_opcion',
							'imagen_opcion' => 'imagen_opcion',
							'opcion_correcta' => 'opcion_correcta',
						);

						if($value['campo_dependiente'])
							$array_campos[$value['id_campo']]['opciones'][$value['opcion_dependencia']]['campo_dependiente'] = $value['campo_dependiente'];

					}
				}else{
					if($value['value_opcion']){
						$array_campos[$value['id_campo']]['opciones'][$value['value_opcion']] = array (
							'value_opcion' => $value['value_opcion'],
							'texto_opcion' => $value['texto_opcion'],
							'texto_ayuda_opcion' => $value['texto_ayuda_opcion'],
							'imagen_opcion' => $value['imagen_opcion'],
							'opcion_correcta' => $value['opcion_correcta'],
						);
					}

					if($value['campo_dependiente'])
						$array_campos[$value['id_campo']]['opciones'][$value['opcion_dependencia']]['campo_dependiente'] = $value['campo_dependiente'];

				}

                if($value['id_archivo'])
                    $array_campos[$value['id_campo']]['archivo'][$value['id_archivo']] = $value['nombre_archivo'];

			}else{
                //Agrega opciones al array del campo
                if($value['value_opcion']){
                    $array_campos[$value['id_campo']]['opciones'][$value['value_opcion']]  = array (
                        'value_opcion' => $value['value_opcion'],
                        'texto_opcion' => $value['texto_opcion'],
                        'texto_ayuda_opcion' => $value['texto_ayuda_opcion'],
                        'imagen_opcion' => $value['imagen_opcion'],
                        'opcion_correcta' => $value['opcion_correcta'],
                    );

					if($value['campo_dependiente'])
						$array_campos[$value['id_campo']]['opciones'][$value['opcion_dependencia']]['campo_dependiente'] = $value['campo_dependiente'];
                }

                if($value['id_archivo'])
                    $array_campos[$value['id_campo']]['archivo'][$value['id_archivo']] = $value['nombre_archivo'];

            }
        }

        return $array_campos;
    }  

	/**
	* Consulta de campos con sus opciones y resultados, pasandole el id del formulario
	* Variable campos se usa para el formulario de inspecciones.
	**/
    public function camposFormulario($index, $campos=null){
        $cond_campos = '';
        if($campos){
            $cond_campos = 'AND cam.id_campo IN ('.$campos.')';
        }

        $array_campos = [];
        $query = '
            SELECT 
              cam.id_campo AS id_campo,
              cam.label AS texto_campo, 
              cam.nombre AS nombre_campo,
              ele_cam.obligatorio As obligatorio_campo, 
              cam.tipo_dato AS tipo_dato_campo, 
              cam.validacion AS validacion_campo, 
              ele_cam.cell_bootstrap AS cell_bootstrap_campo, 
              ele_cam.salto AS salto_campo, 
              ele_cam.visible AS visible_campo, 
              cam.tipo_campo AS tipo_campo_campo, 
              cam.texto_ayuda AS texto_ayuda_campo,
              cam.imagen AS imagen_campo,
              opciones.id_opcion AS value_opcion,
              opciones.nombre AS texto_opcion,
              opciones.texto_ayuda AS texto_ayuda_opcion,
              opciones.imagen AS imagen_opcion,
              respuestas.valor AS valor_campo,
              archivos.id_archivo,
              archivos.nombre AS nombre_archivo
            FROM elemento_menu AS ele
            INNER JOIN elemento_menu_campo AS ele_cam ON ele.id_elemento = ele_cam.id_elemento
            INNER JOIN campo AS cam ON ele_cam.id_campo = cam.id_campo AND cam.activate = 1 '.$cond_campos.'
            LEFT JOIN (
              select campo.id_campo, opcion.id_opcion, opcion.nombre, opcion.texto_ayuda, opcion.imagen 
              from campo
              inner join campo_opcion ON campo.id_campo = campo_opcion.id_campo
              LEFT join opcion ON campo_opcion.id_opcion = opcion.id_opcion and opcion.activate = 1
              where campo.activate = 1
            ) AS opciones ON opciones.id_campo = cam.id_campo
            LEFT JOIN (
              SELECT * FROM resultado_elemento WHERE activate = 1  AND id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
            ) AS respuestas ON ele_cam.id_elemento = respuestas.id_elemento AND ele_cam.id_campo = respuestas.id_campo
            LEFT JOIN (
              SELECT * FROM archivo where id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
            ) AS archivos ON archivos.id_elemento = ele_cam.id_elemento AND archivos.id_campo = cam.id_campo
            WHERE ele.id_elemento = '.$index.' AND ele.activate = 1
            ORDER BY ele_cam.orden, archivos.nombre
        ';  // exit("<pre>".$query);
        $elementos = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($elementos as $value){
            if(!isset($array_campos[$value['id_campo']])){
                $array_campos[$value['id_campo']] = array(
                    'texto_campo' => $value['texto_campo'],
                    'nombre_campo' => $value['nombre_campo'],
                    'obligatorio_campo' => $value['obligatorio_campo'],
                    'tipo_dato_campo' => $value['tipo_dato_campo'],
                    'validacion_campo' => $value['validacion_campo'],
                    'cell_bootstrap_campo' => $value['cell_bootstrap_campo'],
                    'salto_campo' => $value['salto_campo'],
                    'visible_campo' => $value['visible_campo'],
                    'tipo_campo_campo' => $value['tipo_campo_campo'],
                    'texto_ayuda_campo' => $value['texto_ayuda_campo'],
                    'imagen_campo' => $value['imagen_campo'],
                    'valor_campo' => $value['valor_campo'],
                );

                if($value['value_opcion']){
                    $array_campos[$value['id_campo']]['opciones'][$value['value_opcion']] = array (
                        'value_opcion' => $value['value_opcion'],
                        'texto_opcion' => $value['texto_opcion'],
                        'texto_ayuda_opcion' => $value['texto_ayuda_opcion'],
                        'imagen_opcion' => $value['imagen_opcion'],
                    );
                }


                if($value['id_archivo'])
                    $array_campos[$value['id_campo']]['archivo'][$value['id_archivo']] = $value['nombre_archivo'];

            }else{
                //Agrega opciones al array del campo
                if($value['value_opcion']){
                    $array_campos[$value['id_campo']]['opciones'][$value['value_opcion']]  = array (
                        'value_opcion' => $value['value_opcion'],
                        'texto_opcion' => $value['texto_opcion'],
                        'texto_ayuda_opcion' => $value['texto_ayuda_opcion'],
                        'imagen_opcion' => $value['imagen_opcion'],
                    );
                }

                if($value['id_archivo'])
                    $array_campos[$value['id_campo']]['archivo'][$value['id_archivo']] = $value['nombre_archivo'];

            }
        }
        return $array_campos;
    }

    /*Funciona para 3 niveles incluyendo el modulo*/
    private function armarLink($arrayMenu){
        foreach ($arrayMenu as $key => $value) {
            $url = $value['url'];
            if($value['opciones'] != '')
            {
                if($value['url'] != '')
                {
                    $this->array_urls[$this->modulo."/".$url] = $key;
                    if($value['opciones'] != '')
                    {
                        if($url)$this->array_urls[$this->modulo."/".$url] = $key;
                        $this->armarLink($value['opciones'],$url);
                    }
                }
                else
                {
                    if($url)$this->array_urls[$this->modulo."/".$url] = $key;
                    $this->armarLink($value['opciones'],$url);
                }
            }
            else{
                $this->array_urls[$this->modulo."/".$url] = $key;
            }
        }
    }

    public function armarNombreModulo($index){
        $nombre = null;
        $separador = ' - ';
        $query = "
			select 
				id_elemento, replace(nombre, '<br/>',' ') as nombre, elemento_padre_id
			from elemento_menu 
			where activate = 1
		";
        $elementos = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($elementos as $value){
            if($value['id_elemento'] == $index){
                $nombre.= $value['nombre'];
                $id_padre = $value['elemento_padre_id'];
            }
        }

        while ($id_padre > 1){
            foreach ($elementos as $value){
                if($value['id_elemento'] == $id_padre){
                    $id_padre = $value['elemento_padre_id'];
                    $nombre.= $separador.$value['nombre'];
                }
            }            
        }

        return  $nombre = implode($separador,array_reverse(explode($separador,$nombre)));//Se invierte nombre
    }

    public function armarMenu($id_version_pesv, $id_empresa, $id_usuario){
        //Se arma opciones menu
        $query = "
            SELECT
                ele.id_elemento AS id, ele.nombre, ele.elemento_padre_id, ele.url, ele.imagen, ele.orden
            FROM usuario AS usu
            INNER JOIN perfil_usuario AS usu_per ON usu.id = usu_per.id
            INNER JOIN perfil AS per ON usu_per.id_perfil = per.id_perfil AND per.activate = 1
            INNER JOIN perfil_elemento_menu AS per_ele ON per.id_perfil = per_ele.id_perfil
            INNER JOIN elemento_menu AS ele ON per_ele.id_elemento = ele.id_elemento AND ele.activate = 1 AND ele.menu = 1
				AND ele.id_version_pesv = $id_version_pesv
			LEFT JOIN formulario AS form ON form.id_elemento = ele.id_elemento AND form.activate = 1 
            WHERE usu.id_usuario = '".$id_usuario."' AND usu.activate = 1
			AND (form.id_empresa = $id_empresa OR form.id_empresa IS NULL)
            order by ele.orden;
        ";
        $elementos = Yii::$app->db->createCommand($query)->queryAll();
        $array_elementos = [];
        $array_data_padres = array();$array_data_hijos = array();$data_menu = array();
        foreach ($elementos as $key => $value) {
            $array_elementos[$value['id']] = $value;
            $array_data_padres[$value['elemento_padre_id']] = $value['elemento_padre_id'];
            if($value['elemento_padre_id'] <> '1')$array_data_hijos[] = $value;
        }
        $array_data_padres = array_filter($array_data_padres);
        // echo "<pre>array_data_padres---->";print_r($array_data_padres);die;
        foreach ($elementos as $value){
            if($value["elemento_padre_id"] == '1'){
                $valor = null;
                if(in_array($value["id"], $array_data_padres)){
                    $valor = $this->obtener_hijos($array_data_padres, $array_data_hijos, $value['id'], $id_usuario);
                }
                $data_menu[$value["id"]]['nombre'] = $value["nombre"];
                $data_menu[$value["id"]]['url'] = $value["url"];
                $data_menu[$value["id"]]['imagen'] = $value["imagen"];
                $data_menu[$value["id"]]['opciones'] = $valor;
                $data_menu[$value["id"]]['orden'] = $value["orden"];
            }
        }
        // echo "<pre>data_menu---->";print_r($data_menu);die;

        //Se arma agrupaciones tiene como raiz el modulo del menu
        $query = "
            SELECT agrupacion.nombre AS agrupacion, elemento_menu.id_elemento AS id, elemento_menu.nombre, 
            elemento_menu.url, elemento_menu.elemento_padre_id
            FROM agrupacion 
            INNER JOIN elemento_menu_agrupacion ON agrupacion.id_agrupacion = elemento_menu_agrupacion.id_agrupacion
            INNER JOIN elemento_menu ON elemento_menu.id_elemento = elemento_menu_agrupacion.id_elemento 
				AND elemento_menu.activate=1 AND elemento_menu.menu = 1  
				AND elemento_menu.id_version_pesv = $id_version_pesv
			LEFT JOIN formulario AS form ON form.id_elemento = elemento_menu.id_elemento AND form.activate = 1 
            WHERE agrupacion.activate = 1
			AND (form.id_empresa = $id_empresa OR form.id_empresa IS NULL)
        ";
        $agrupaciones = Yii::$app->db->createCommand($query)->queryAll();
        $array_agrupacion = [];
        foreach ($agrupaciones as $value){
            $link = $value['url']."/";
            $id_padre = $value['elemento_padre_id'];
            while ($id_padre > 1){
                if(isset($array_elementos[$id_padre]) && !empty($array_elementos[$id_padre])){//Si padre esta inactivo
                    $link.= !empty($array_elementos[$id_padre]['url'])?$array_elementos[$id_padre]['url']."/":'';
                    $id_modulo = $array_elementos[$id_padre]['id'];
                    $id_padre = $array_elementos[$id_padre]['elemento_padre_id'];
                }else{
                    $id_padre = 0;
                }
            }
            $link = implode("/",array_reverse(explode("/",$link)));//Se invierte urls de link
            if(isset($id_modulo))
                $array_agrupacion[$id_modulo][$value['agrupacion']][] = array('nombre' => $value['nombre'], 'link' => $link);
        } // echo "<pre>";print_r($array_agrupacion);die;

		// Se arma menu indicadores primer nivel
        $query = "
            SELECT
            ele.id_elemento,
            ele.nombre AS elemento
            FROM usuario AS usu
            INNER JOIN perfil_usuario AS usu_per ON usu.id = usu_per.id
            INNER JOIN perfil AS per ON usu_per.id_perfil = per.id_perfil AND per.activate = 1
            INNER JOIN perfil_elemento_menu AS per_ele ON per.id_perfil = per_ele.id_perfil
            INNER JOIN elemento_menu AS ele ON per_ele.id_elemento = ele.id_elemento AND ele.activate = 1 AND ele.menu = 1
                AND ele.id_version_pesv = $id_version_pesv
			LEFT JOIN formulario AS form ON form.id_elemento = ele.id_elemento AND form.activate = 1 
            WHERE usu.id_usuario = '".$id_usuario."' AND usu.activate = 1
			AND (form.id_empresa = $id_empresa OR form.id_empresa IS NULL)
			ORDER BY ele.orden ASC;
        ";
        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_menu = [];
        foreach ($result as $key => $value) {
            // $array_menu['perfil'] = $value['perfil'];
            if(isset($data_menu[$value['id_elemento']])){
                $array_menu[$value['id_elemento']] = $data_menu[$value['id_elemento']];
                $array_menu[$value['id_elemento']]['agrupacion'] = isset($array_agrupacion[$value['id_elemento']])?$array_agrupacion[$value['id_elemento']]:null;
            }
        }

		$query = "
			SELECT 
				id_arbol_ubicacion_indicador, nombre, imagen, orden 
			FROM arbol_ubicacion_indicador
			WHERE arbol_ubicacion_indicador.arbol_ubicacion_indicador_padre_id is null 
			AND activate = 1 
			AND id_empresa = $id_empresa
			order by orden, nombre
		";
		$result = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($result as $key => $value) {
			$array_menu[457]['opciones'][$value['id_arbol_ubicacion_indicador']] = [
				'nombre' => $value['nombre'],
				'tipo_elemento' => null,
				'url' => 'indicadores',
				'imagen' => $value['imagen'],
				'opciones' => null,
				'permisos' => [
					'1' => 'Ver en pantalla',
				],
				'orden' => $value['orden'],
			];
		}

		// echo "<pre>";print_r($array_menu);die;
        return $array_menu;
    }

    private function obtener_hijos($array_data_padres, $array_data_hijos, $id, $id_usuario){
        foreach ($array_data_hijos as $value){
            if($value['elemento_padre_id'] == $id){
                $valor = null;
                if(in_array($value["id"], $array_data_padres)){
                    $valor = $this->obtener_hijos($array_data_padres, $array_data_hijos, $value['id'], $id_usuario);
                }
                $array_aux[$value["id"]]['nombre'] = $value["nombre"];
                $array_aux[$value["id"]]['tipo_elemento'] = isset($value["tipo_elemento_id"])?$value["tipo_elemento_id"]:null;
                $array_aux[$value["id"]]['url'] = $value["url"];
                $array_aux[$value["id"]]['imagen'] = $value["imagen"];
                $array_aux[$value["id"]]['opciones'] = $valor;
                $array_aux[$value["id"]]['permisos'] = $this->obtener_permisos($value["id"], $id_usuario);
				$array_aux[$value["id"]]['orden'] = $value["orden"];
            }
        }
        // echo "<pre>";print_r($array_aux);
        return ($array_aux);
    }

    private function obtener_permisos($id_elemento, $id_usuario){
        $query = (new Query())
            ->select([
                'id_permiso' => 'ele_menu_per.id_permiso',
                'permiso' => 'per.descripcion',
            ])
            ->from('perfil_elemento_menu_permiso AS ele_menu_per')
            ->join('INNER JOIN', 'permiso AS per', 'per.id_permiso = ele_menu_per.id_permiso')
            ->join('INNER JOIN', 'perfil AS perf', 'ele_menu_per.id_perfil = perf.id_perfil AND perf.activate = 1')
            ->join('INNER JOIN', 'perfil_usuario AS per_usu', 'perf.id_perfil = per_usu.id_perfil')
            ->join('INNER JOIN', 'usuario AS usu', 'per_usu.id = usu.id AND usu.activate = 1')
            ->andFilterWhere(['=', 'ele_menu_per.id_elemento', $id_elemento])
            ->andFilterWhere(['=', 'usu.id_usuario', $id_usuario])
            ->andFilterWhere(['=', 'per.activate', 1]);
        $data = $query->all();
        $array_permisos = [];
        foreach ($data as $key => $value) {
            $array_permisos[$value['id_permiso']] = $value['permiso'];
        }
        return $array_permisos;
    }    
}