<?php

require_once __DIR__ . "/../models/PersonaModel.php";

class personaController 
{
    public function index() 
    {
        // 1. Crea la instancia del Modelo
        $personaModel = new personaM();
        
        // 2. Solicita y guarda la información obtenida
        $personas = $personaModel->listar();
        
        // 3. Carga la Vista para mostrar los datos
        require_once __DIR__ . "/../views/personas/index.php";
    }
}