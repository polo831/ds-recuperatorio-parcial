<?php
Class Cliente{
    public $Id;
    public $Nombre;
    public $Apellido;
    public $Direccion;
    
    public function MostrarDatos(){
        echo 'Cliente <br>';
        echo '--------- <br>';
        echo 'Nombre:' . $this-> Nombre . '<br>';
        echo 'Apellido:' . $this-> Apellido . '<br>';
        echo 'Direccion:' . $this-> Direccion ->Calle . '<br>';
        echo 'Numero:' . $this-> Direccion-> Numero . '<br>';

        if ($this->Id >=100){
            echo 'el Id deber ser menor a 100';

        }
        echo 'Id del Cliente:'. $this->Id . '<br>';
        

        
         }

}
