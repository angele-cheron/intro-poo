<?php

const DS = DIRECTORY_SEPARATOR;

// Import des fichiers source des classes
require_once dirname(__FILE__, 2). DS . 'src' . DS . 'App' . DS . 'Pen.php';

// On déclare que l'on veut utiliser dans ce fichier la classe Pen
// App\Pen est le "nom complètement qualifié" (fully qualified name, en anglais) de la classe
use App\Pen;

// Instantiation de Pen: On crée un objet sur le modèle de la classe Pen
$bic_pas_cher = new Pen;
// Modification d'une propriété publique
$bic_pas_cher->color = '#002fffff';

$bic_bleu = new Pen;
$bic_bleu->color = '#00c';

//var_dump($bic_pas_cher);
// Appel d'une méthode publique
$bic_pas_cher->write('Hamburger :D');
$bic_bleu->write('J\'AI FAIM AAAAAA');
$bic_pas_cher->write('je crève la dalle');