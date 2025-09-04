<?php 
    class Product {
        private $id;
        private $nome;
        private $descrição;
        private $categoria;
        private $preco_custo;
        private $preco_venda;
        private $unidade_medida;
        private $stock_atual;
        private $stock_minimo;
        private $isActive;
        private $data_cadastro;
        
        public function __construct($id, $nome, $descrição, $categoria, $preco_custo, $preco_venda, $unidade_medida, $stock_atual, $stock_minimo, $isActive, $data_cadastro) {
            $this->id = $id;
            $this->nome = $nome;
            $this->descrição = $descrição;
            $this->categoria = $categoria;
            $this->preco_custo = $preco_custo;
            $this->preco_venda = $preco_venda;
            $this->unidade_medida = $unidade_medida;
            $this->stock_atual = $stock_atual;
            $this->stock_minimo = $stock_minimo;
            $this->isActive = $isActive;
            $this->data_cadastro = $data_cadastro;
        }

        public function getId() {
            return $this->id;
        }  
        public function getNome() {
            return $this->nome;
        }
        public function getDescricao() {
            return $this->descrição;
        }
        public function getCategoria() {
            return $this->categoria;
        }
        public function getPrecoCusto() {
            return $this->preco_custo;
        }
        public function getPrecoVenda() {
            return $this->preco_venda;
        }
        public function getUnidadeMedida() {
            return $this->unidade_medida;
        }
        public function getStockAtual() {
            return $this->stock_atual;
        }
        public function getStockMinimo() {
            return $this->stock_minimo;
        }
        public function getIsActive() {
            return $this->isActive;
        }
        public function getDataCadastro() {
            return $this->data_cadastro;
        }

        public function setId($id) {
            $this->id = $id;
        }
        public function setNome($nome) {
            $this->nome = $nome;
        }
        public function setDescricao($descrição) {
            $this->descrição = $descrição;
        }
        public function setCategoria($categoria) {
            $this->categoria = $categoria;
        }
        public function setPrecoCusto($preco_custo) {
            $this->preco_custo = $preco_custo;
        }
        public function setPrecoVenda($preco_venda) {
            $this->preco_venda = $preco_venda;
        }
        public function setUnidadeMedida($unidade_medida) { 
            $this->unidade_medida = $unidade_medida;
        }
        public function setStockAtual($stock_atual) {
            $this->stock_atual = $stock_atual;
        }
        public function setStockMinimo($stock_minimo) {
            $this->stock_minimo = $stock_minimo;
        }
        public function setIsActive($isActive) {
            $this->isActive = $isActive;
        }
        public function setDataCadastro($data_cadastro) {
            $this->data_cadastro = $data_cadastro;
        }
        
    }
?>