<?php
class usuario {

    public function __construct(
        private int $id,
        private string $nome, 
        private string $email,
        private string $senha,
        private string $perfil
        )
    {

    }

    public function getId(){
        return $this->id;
    }

        public function getNome(){
        return $this->nome;
    }

      public function getEmail(){
        return $this->email;
    }

        public function getSenha(){
        return $this->senha;
    }

        public function getPerfil(){
        return $this->perfil;
    }

    public function setId(int $id){
        $this->id = $id ;
    }

     public function setNome(string $nome){
        $this->nome = $nome;
    }

       public function setPreco(string $email){
        $this->email = $email;
    }

       public function setPreco(string $senha){
        $this->senha = $senha;
    }

       public function setPreco(string $perfil){
        $this->perfil = $perfil;
    }

}

?>