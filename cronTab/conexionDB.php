<?php 
class MySQL {
  private $conexion; 
  private $total_consultas = 0;

  public function __construct() { // Cambia MySQL() por __construct() para usar un constructor en PHP 7 y 8
    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);

    $conexionConfig = include(realpath(dirname(__FILE__)) . '/../config/db.php');
    $data = explode(";", $conexionConfig['dsn']);
    $host = str_replace('mysql:host=', '', $data[0]);
    $nombreBD = str_replace('dbname=', '', $data[1]);

    if (!isset($this->conexion)) {
      $this->conexion = mysqli_connect($host, $conexionConfig['username'], $conexionConfig['password'], $nombreBD);
      if (!$this->conexion) {
        echo "<h3>No se ha podido conectar PHP - MySQL, verifique sus datos.</h3><hr><br>";
      } else {
        echo "<h3>Conexion Exitosa PHP - MySQL</h3><hr><br>";
      }
    }
  }

  public function connexion() {
    return $this->conexion;
  }

  public function consulta($consulta) { 
    $this->total_consultas++; 
    $resultado = mysqli_query($this->conexion, $consulta); // Asegúrate de que $this->conexion esté inicializado
    if (!$resultado) { 
      echo 'MySQL Error: Al generar consulta';
      exit;
    }
    return $resultado;
  }

  public function fetch_array($consulta) {
    return mysqli_fetch_array($consulta);
  }

  public function num_rows($consulta) {
    return mysqli_num_rows($consulta);
  }

  public function getTotalConsultas() {
    return $this->total_consultas; 
  }

  public function desconectar() {
    return mysqli_close($this->conexion); // Corregido: $this->conexion
  }
}

$salida = new MySQL();
