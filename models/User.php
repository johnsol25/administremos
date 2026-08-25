<?php

namespace app\models;

class User extends \yii\base\Object1 implements \yii\web\IdentityInterface
{
    
    public $id;
    public $id_usuario;
    public $password;
    public $usuario_id;
    public $fecha_creacion;
    public $activate;
    public $app;
    public $id_perfil;
    public $perfil;
    public $empleado_id;
    public $codigo;
    public $tipo_identificacion;
    public $nro_identificacion;
    public $nombre;
    public $genero;
    public $categoria_licencia;
    public $telefono;
    public $direccion;
    public $correo_electronico;
    public $id_cargo;
    public $cargo;
    public $id_area;
    public $area;
    public $sucursal;
    public $ciudad;
    public $departamento;
    public $pais;
    public $id_empresa;
    public $codigo_empresa;
    public $empresa;
    public $descripcion_empresa;
    public $logo_empresa;
    public $identificacion_empresa;
    public $direccion_empresa;
    public $telefono_empresa;
    public $celular_empresa;
    public $ciudad_empresa;
    public $nro_resolucion_habilitacion_empresa;
    public $fecha_habilitacion_empresa;
    public $id_tipo_empresa;
    public $tipo_empresa;
    public $id_version_pesv;
    public $fecha_inicio;
    public $fecha_fin;
    public $razon_encuesta;
    public $menu;
    public $proveedor;
    public $id_proveedor;
    public $chat_id_telegram;

    public function init(){
        $users = (new Users)->infoUsuario($this->id_usuario);
        foreach ($users as $user) {
            if (strcasecmp($user['id_usuario'], $this->id_usuario) === 0) { 
                $this->empleado_id = $user['empleado_id'];
                $this->codigo = $user['codigo'];
                $this->tipo_identificacion = $user['tipo_identificacion'];
                $this->nro_identificacion = $user['nro_identificacion']; 
                $this->nombre = $user['nombre']; 
                $this->genero = $user['genero']; 
                $this->categoria_licencia = $user['categoria_licencia']; 
                $this->telefono = $user['telefono']; 
                $this->direccion = $user['direccion']; 
                $this->correo_electronico = $user['correo_electronico']; 
                $this->id_cargo = $user['id_cargo']; 
                $this->cargo = $user['cargo']; 
                $this->id_area = $user['id_area']; 
                $this->area = $user['area']; 
                $this->sucursal = $user['sucursal']; 
                $this->ciudad = $user['ciudad']; 
                $this->id_empresa = $user['id_empresa']; 
                $this->codigo_empresa = $user['codigo_empresa']; 
                $this->empresa = $user['empresa']; 
                $this->descripcion_empresa = $user['descripcion_empresa']; 
                $this->logo_empresa = $user['logo_empresa']; 
                $this->identificacion_empresa = $user['identificacion_empresa'];
                $this->identificacion_empresa = $user['identificacion_empresa'];
                $this->direccion_empresa = $user['direccion_empresa'];
                $this->telefono_empresa = $user['telefono_empresa'];
                $this->celular_empresa = $user['celular_empresa'];
                $this->ciudad_empresa = $user['ciudad_empresa'];
                $this->nro_resolucion_habilitacion_empresa = $user['nro_resolucion_habilitacion_empresa'];
                $this->fecha_habilitacion_empresa = $user['fecha_habilitacion_empresa'];
                $this->id_tipo_empresa = $user['id_tipo_empresa'];
                $this->tipo_empresa = $user['tipo_empresa'];
                $this->id_version_pesv = $user['id_version_pesv']; 
                $this->fecha_inicio = $user['fecha_inicio']; 
                $this->fecha_fin = $user['fecha_fin']; 
                $this->razon_encuesta  = $user['razon_encuesta'];
                $this->id_perfil  = $user['id_perfil'];
                $this->perfil  = $user['perfil'];
                $this->proveedor  = $user['proveedor'];
                $this->id_proveedor  = $user['id_proveedor'];
                $this->menu = (new Users)->armarMenu($user['id_version_pesv'], $user['id_empresa'], $user['id_usuario']);
            }
        }
    }

    /**
     * @inheritdoc
     */
    
    /* busca la identidad del usuario a través de su $id */
    public static function findIdentity($id)
    {
        $user = Users::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andWhere("id=:id", ["id" => $id])
                ->one();
        
        return isset($user) ? new static($user) : null;
    }


    /**
     * @inheritdoc
     */
    
    /* Busca la identidad del usuario a través de su token de acceso */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        $users = Users::find()
                ->where("activate=:activate", [":activate" => 1])
                ->andWhere("accessToken=:accessToken", [":accessToken" => $token])
                ->all();
        
        foreach ($users as $user) {
            if ($user->accessToken === $token) {
                return new static($user);
            }
        }

        return null;
    }

    /**
     * Finds user by username
     *
     * @param  string      $username
     * @return static|null
     */
    
    /* Busca la identidad del usuario a través del username */
    public static function findByUsername($id_usuario){ 
        $users = (new Users)->infoUsuario($id_usuario);
        foreach ($users as $user) {
            if (strcasecmp(trim($user['id_usuario']), trim($id_usuario)) === 0) {
                return new static($user);
            }
        }
        return null;
    } 

    /**
     * @inheritdoc
     */
    
    /* Regresa el id del usuario */
    public function getId()
    {
         return $this->id;
    }

    /**
     * @inheritdoc
     */
    
    /* Regresa la clave de autenticación */
    public function getAuthKey()
    {
        // return $this->authKey;
    }

    /**
     * @inheritdoc
     */
    
    /* Valida la clave de autenticación */
    public function validateAuthKey($authKey)
    {
        // return $this->authKey === $authKey;
    }

    /**
     * Validates password
     *
     * @param  string  $password password to validate
     * @return boolean if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        /* Valida el password */
        if (md5($password) == $this->password)
        {
            return $password === $password;
        }
    }

}