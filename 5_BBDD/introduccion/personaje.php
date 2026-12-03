<?php

// Clase personaje: el molde con el que crearemos los personajes del juego
// Este fichero define solo la clase y lo usaremos en el siguiente fichero para crear
// los objetos

class Personaje {

    // Propiedades: los datos que tendrá cada personaje
    public string $nombre;
    public int $vida;
    public int $ataque;

    // Constantes de clase: un valor fijo que es igual para TODOS los personajes
    const VIDA_MAX = 100;

    //Constructor: se ejecuta automáticamente al hacer new.
    public function __construct ($nombre, $ataque) {

        //$this es el "objeto que estoy creando"
        $this->nombre = $nombre;
        $this->ataque = $ataque;
        $this->vida = self::VIDA_MAX; // todos empiezan con la misma vida, por eso uso la constante
        // y no paso vida como parámetro al constructor
    }

    // Método que devuelve un valor
    public function estaVivo () : bool {
        return $this->vida > 0;
    }

    // Método que cambia una propiedad del propio objeto
    public function recibirTorta (int $danio){
        $this->vida -= $danio;

        if($this->vida < 0)$this->vida = 0;
    }

    // Método que recibe otro objeto y llama a uno de sus métodos
    public function atacar (object $enemigo ) {
        $danio = rand(1,$this->ataque); // daño aleatorio entre 1 y el ataque del bicho
        $enemigo->recibirTorta($danio);
        return $this->nombre . " tortea a " . $enemigo->nombre . " y le quita " . $danio . " de vida";
    }
}