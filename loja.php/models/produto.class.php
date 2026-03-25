<?php
class usuario {

    public function __construct(
        private int $id,
        private string $nome, 
        private string $descricao,
        private int $estoque,
        private int $preco
        )
    {

    }
    public function Exibir(){
        echo "<h1>$this->nome - $this->preco</h1><br>";

    }

    public function getId(){
        return $this->id;
    }

      public function getNome(){
        return $this->nome;
    }

        public function getDescricao(){
        return $this->descricao;
    }

        public function getEstoque(){
        return $this->estoque;
    }

         public function getPreco(){
        return $this->precol;
    }


    public function setId(int $id){
        $this->id = $id ;
    }

     public function setNome(string $preco){
        $this->preco = $preco;
    }

       public function setDescricao(string $descricao){
        $this->descricao = $descricao;
    }

       public function setPreco(int $estoque){
        $this->estoque = $estoque;
    }

       public function setPreco(string $preco){
        $this->preco = $preco;
    }

}

?>