<?php
class usuario {

    public function __construct(
        private int $id,
        private string $data, 
        )
    {

    }

    public function getId(){
        return $this->id;
    }
    public function getData(){
        return $this->data;
    }

    public function setId(int $id){
        $this->id = $id ;
    }

     public function setData(string $data){
        $this->data = $data;
    }


}

?>