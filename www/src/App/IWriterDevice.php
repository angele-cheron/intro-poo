<?php
namespace App;

/**
 * Interface IWriterDevice
 * Une interface est un espèce de contract qui oblige une classe 
 * a posséder les méthodes de cette interface
 * "a implémenter les méthodes"
 */

interface IWriterDevice
{
    public function write( string $message ): void;
}