<?php
require_once 'modelo/auto.php';
require_once 'modelo/motor.php';

$m = new Motor();
$m->Combustible = 'Gas';
$m->Tipo = '1.0';
$m->Potencia = '140 HP';

$a = new Auto();
$a->Marca = 'Ford';
$a->Modelo = 'Focus';
$a->Color = 'Gris';
$a->Motor = $m;

$a->MostrarAuto();
