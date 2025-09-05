<?php 
    class ItemVenda {
        private $idIV; //id item venda
        private $venda;
        private $produto;
        private $qtd;
        private $precoUnitario;
        private $descontoItem;
        private $subtotalItem;

        public function __construct($idIV, $venda, $produto, $qtd, $precoUnitario, $descontoItem, $subtotalItem) {
            $this->idIV = $idIV;
            $this->venda = $venda;
            $this->produto = $produto;
            $this->qtd = $qtd;
            $this->precoUnitario = $precoUnitario;
            $this->descontoItem = $descontoItem;
            $this->subtotalItem = $subtotalItem;
        }

        public function getIDIV() { return $this->idIV; } //get id item venda
        public function getVenda() { return $this->venda; }
        public function getProduto() { return $this->produto; }
        public function getQtd() { return $this->qtd; }
        public function getPrecoUnitario() { return $this->precoUnitario; }
        public function getDescontoItem() { return $this->descontoItem; }
        public function getSubtotalItem() { return $this->subtotalItem; }

        public function setIDIV($idIV) { $this->idIV = $idIV; } //set id item venda
        public function setVenda($venda) { $this->venda = $venda; }
        public function setProduto($produto) { $this->produto = $produto; }
        public function setQtd($qtd) { $this->qtd = $qtd; }
        public function setPrecoUnitario($precoUnitario) { $this->precoUnitario = $precoUnitario; }
        public function setDescontoItem($descontoItem) { $this->descontoItem = $descontoItem; }
        public function setSubtotalItem($subtotalItem) { $this->subtotalItem = $subtotalItem; }

        public function calcSubtotal($qtd, $precoUnitario, $descontoItem) {
            return ($qtd * $precoUnitario) - $descontoItem;
        }

        public function calcDesconto($precoUnitario, $qtd, $descontoPercentual) {
            return ($precoUnitario * $qtd) * ($descontoPercentual / 100);
        }
    }
?>