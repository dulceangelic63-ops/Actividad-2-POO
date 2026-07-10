<?php
// --- CLASE BASE ---
class Libro {
    public $titulo;
    public $autor;
    public $anio;
    public $disponible;

    // Constructor: Inicializa las propiedades básicas
    public function __construct($titulo, $autor, $anio) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anio = $anio;
        $this->disponible = true; // Por defecto está disponible
    }

    // Método para mostrar información del libro
    public function mostrarInformacion() {
        echo "<strong>Título:</strong> " . $this->titulo . "<br>";
        echo "<strong>Autor:</strong> " . $this->autor . "<br>";
        echo "<strong>Año:</strong> " . $this->anio . "<br>";
        echo "<strong>Estado:</strong> " . ($this->disponible ? "Disponible" : "Prestado") . "<br>";
    }

    // Método para prestar el libro
    public function prestarLibro() {
        $this->disponible = false;
        echo "<i>Has pedido prestado el libro: " . $this->titulo . "</i><br><br>";
    }
}

// --- CLASE DERIVADA (HERENCIA) ---
// Esta clase hereda de 'Libro' y agrega el atributo '$formato'
class LibroDigital extends Libro {
    public $formato;

    public function __construct($titulo, $autor, $anio, $formato) {
        // Llamamos al constructor del padre para reutilizar lógica
        parent::__construct($titulo, $autor, $anio);
        $this->formato = $formato;
    }

    // Sobrescribimos el método para añadir la información del formato
    public function mostrarInformacion() {
        parent::mostrarInformacion(); // Llama a la información básica del padre
        echo "<strong>Formato:</strong> " . $this->formato . "<br><br>";
    }
}

// --- PRUEBA DEL SISTEMA ---
echo "<h2>--- Gestión de Libros de la Biblioteca (Herencia Aplicada) ---</h2>";

// Instanciación de libros normales (clase base)
$libro1 = new Libro("Cien años de soledad", "Gabriel García Márquez", 1967);
$libro2 = new Libro("Don Quijote de la Mancha", "Miguel de Cervantes", 1605);

// Instanciación de libro digital (clase derivada)
$libroDigital1 = new LibroDigital("El Principito", "Antoine de Saint-Exupéry", 1943, "PDF");

// Llamada a métodos
$libro1->mostrarInformacion();
$libro2->mostrarInformacion();
$libroDigital1->mostrarInformacion();

// Prueba de modificación de estado
$libro1->prestarLibro();
$libro1->mostrarInformacion();
?>