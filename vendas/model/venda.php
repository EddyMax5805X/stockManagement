<?php 
    class Venda {
        private $id;
        private $user;
        private $data;
        private $valorTotal;
        private $descontoTotal;

        public function __construct($id, $user, $data, $valorTotal, $descontoTotal) {
            $this->id = $id;
            $this->user = $user;
            $this->data = $data;
            $this->valorTotal = $valorTotal;
            $this->descontoTotal = $descontoTotal;    
        }

        public function getID() { return $this->id; }
        public function getUser() { return $this->user; }
        public function getData() { return $this->data; }
        public function getValorTotal() { return $this->valorTotal; }
        public function getDescontoTotal() { return $this->descontoTotal; }

        public function setID($id) { $this->id = $id; }
        public function setUser($user) { $this->user = $user; }
        public function setData($data) { $this->data = $data; }
        public function serValorTotal($valorTotal) { $this->valorTotal = $valorTotal; }
        public function setDescontoTotal($descontoTotal) { $this->descontoTotal = $descontoTotal; }
    }
?>