<?php
require_once 'modelo/cliente.php';
require_once 'modelo/direccion.php';

$d = new Direccion();
$d->Calle = $_POST['Calle'];
$d->Numero = $_POST['Numero'];

$c = new Cliente();
$c->Id = $_POST['Id'];
$c->Nombre = $_POST['Nombre'];
$c->Apellido = $_POST['Apellido'];
$c->Direccion = $d;

$c->MostrarDatos();