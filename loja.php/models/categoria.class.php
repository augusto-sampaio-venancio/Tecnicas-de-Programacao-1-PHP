<?php
class usuario {

    public function __construct(
        private int $id,
        private string $descritivo, 
        )
    {

    }

    public function getId(){
        return $this->id;
    }
    public function getDescritivo(){
        return $this->descritivo;
    }

    public function setId(int $id){
        $this->id = $id ;
    }

     public function setDescritivo(string $descritivo){
        $this->descritivo = $descritivo;
    }


}

?>