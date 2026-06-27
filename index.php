<?php
// CLASE Y ATRIBUTOS
class Libro {
    public $titulo;
    public $autor;
    public $anio;
    public $disponible;

    // CONSTRUCTOR
    public function __construct($titulo, $autor, $anio) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anio = $anio;
        $this->disponible = true;
    }

    // MÉTODOS
    public function mostrarInformacion() {
        echo "<strong>Título:</strong> " . $this->titulo . "<br>";
        echo "<strong>Autor:</strong> " . $this->autor . "<br>";
        echo "<strong>Año:</strong> " . $this->anio . "<br>";
        echo "<strong>Estado:</strong> " . ($this->disponible ? "Disponible" : "Prestado") . "<br><br>";
    }

    public function prestarLibro() {
        $this->disponible = false;
        echo "<i>Has pedido prestado el libro: " . $this->titulo . "</i><br><br>";
    }
}

// INSTANCIACIÓN DE OBJETOS
echo "<h2>--- Gestión de Libros de la Biblioteca ---</h2>";

$libro1 = new Libro("Cien años de soledad", "Gabriel García Márquez", 1967);
$libro2 = new Libro("Don Quijote de la Mancha", "Miguel de Cervantes", 1605);

// PRUEBA DE MÉTODOS
$libro1->mostrarInformacion();
$libro2->mostrarInformacion();

$libro1->prestarLibro();
$libro1->mostrarInformacion();
?>