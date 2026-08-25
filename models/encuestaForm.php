<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * ContactForm is the model behind the contact form.
 */
class encuestaForm extends Model
{
    //public $id_configuracion_encuesta;
    //public $id_empresa;
    public $identificacion;
    public $lugar_expedicion;
    public $genero;
    public $fecha_nacimiento;
    public $primer_nombre;
    public $segundo_nombre;
    public $primer_apellido;
    public $segundo_apellido;
    public $correo_electronico;
    public $categoria_licencia;
    public $fecha_validez_licencia;
    public $preguntas_resueltas;

    public function rules()
    {
        return [
            [['identificacion','lugar_expedicion','genero','fecha_nacimiento','primer_nombre','primer_apellido'], 'required', 'message' => 'Campo no puede ser vacio'],
            ['preguntas_resueltas', 'required', 'message' => 'Responda todas la preguntas'],
        ];
    }


    /**
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'identificacion' => 'Nro Identificación',
            'lugar_expedicion' => 'Lugar expedición',
            'primer_nombre' => 'Primer nombre',
            'segundo_nombre' => 'Segundo nombre',
            'primer_apellido' => 'Primer apellido',
            'segundo_nombre' => 'Segundo nombre',
            'fecha_nacimiento' => 'Fecha nacimiento',
            'genero' => 'Género',
            'categoria_licencia' => 'Categoria licencia',
            'fecha_validez_licencia' => 'Fecha validez licencia',
            'correo_electronico' => 'Correo eléctronico',
 
        ];
    }
}
