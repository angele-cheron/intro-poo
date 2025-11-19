<?php
/**
 * Classe Pen
 */

// Déclaration du namespace pour cette classe
namespace App;

// Déclaration de la classe
class Pen implements IWriterDevice
{
    // Propriété: variable qui est membre d'une classe
    // C'est une caractéristique de l'objet crée
    protected string $color;

    // Méthode constructeur: appelée lorsqu'on instancie la classe
    public function __construct( string $css_color = 'black')
    {
        $this->color = $css_color;
    }

    // Méthode: fonction qui est membre d'une classe
    // C'est une fonctionnalité de l'objet créer
    public function write( string $message ): void
    {
        // $this contient l'instance actuelle (sur laquelle la méthode a été appelée)
        //$result = '<span style="color:'. $this->color .'">'. $message .'</span>';
        // Fonction de formatage de chaîne:
        // - printf(): formate et echo le résultat
        // - sprintf(): formate et retourne le résultat

        //$result = sprintf( 
        //    '<span style="color:%s">%s</span>',
        //     $this->color,
        //     $message 
        //    );
        
        // echo incrémente le corps de la réponse HTTP avec la chaîne donnée
        //echo $result;

        // Affichage direct
        printf(
            '<span style="color:%s">%s</span>',
            $this->color,
            $message
        );
    }
}