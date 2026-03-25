<?php
class usuario {

    public function __construct(
        private int $id,
        private int $quantidade,
        private int $precoUnitario
        )
    {

    }

    public function getId(){
        return $this->id;
    }
    public function getQuantidade(){
        return $this->quantidade;
    }
    public function getPrecoUnitario(){
        return $this->precoUnitario;
    }

    public function setId(int $id){
        $this->id = $id ;
    }

     public function setQuantidade(int $quantidade){
        $this->quantidade = $quantidade;
    }

    public function getData(int $precoUnitario){
        $this->precoUnitario = $precoUnitario;
    }


}

?>