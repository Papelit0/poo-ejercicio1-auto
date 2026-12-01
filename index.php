<?php
require __DIR__ . "/vendor/autoload.php";
use Controller\citaController;
use View\VistaCita;


$vista = new VistaCita();
$mostrarController = new citaController($vista);

$mostrarController->mostrarCita();