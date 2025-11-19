<?php

const DS = DIRECTORY_SEPARATOR;

// Import des fichiers source des classes
require_once dirname(__FILE__, 2). DS . 'src' . DS . 'App' . DS . 'IWriterDevice.php';
require_once dirname(__FILE__, 2). DS . 'src' . DS . 'App' . DS . 'Pen.php';
require_once dirname(__FILE__, 2). DS . 'src' . DS . 'App' . DS . 'FeatherPen.php';
require_once dirname(__FILE__, 2). DS . 'src' . DS . 'App' . DS . 'VocalWriter.php';
require_once dirname(__FILE__, 2). DS . 'src' . DS . 'App' . DS . 'ScreenManager.php';

// On déclare que l'on veut utiliser dans ce fichier la classe Pen
// App\Pen est le "nom complètement qualifié" (fully qualified name, en anglais) de la classe
use App\Pen;
use App\FeatherPen;
use App\VocalWriter;
use App\ScreenManager;

// Instantiation de Pen: On crée un objet sur le modèle de la classe Pen
$bic_pas_cher = new Pen('#830');
$bic_bleu = new Pen('#00c');
$bic_noir = new Pen;

$plume_d_oie = new FeatherPen();

//var_dump($bic_pas_cher);
// Appel d'une méthode publique
$bic_pas_cher->write('Hamburger :D');
$bic_bleu->write('J\'AI FAIM AAAAAA');
$bic_pas_cher->write('je crève la dalle');
$bic_noir->write('boule de feu');
echo '<br>';
$plume_d_oie->write('Ceci est une plume YIPPEEEE');
echo '<br>';

// VocalWriter seul
$vocal = new VocalWriter;
$the_message = $vocal->acquireVoiceMessage();
$vocal->sendToScreen($the_message);
echo '<br>';
echo '<br>';

// Utilisation du ScreenManager
ScreenManager::display( $vocal, $the_message );