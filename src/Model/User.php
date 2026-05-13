<?php
namespace App\Model;
class User {
    /**
     * @var int
     */
     private $idPers;

     /**
      * @var string
      */
      private $password;

      
      public function getPassword():string
      {
            return $this->password;
      }
      public function setPassword(string $password)
      {
            $this->password = $password;

            return $this;
      }


     public function getIdPers()
     {
          return $this->idPers;
     }

     public function setIdPers(int $idPers)
     {
          $this->idPers = $idPers;

          return $this;
     }
}