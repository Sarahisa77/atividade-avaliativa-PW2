<?php
class Produto {
    public $nome;
    public $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }
}

class ProdutoImportado extends Produto {
    public $taxaImportacao;

    public function __construct($nome, $preco, $taxaImportacao) {
        parent::__construct($nome, $preco);
        $this->taxaImportacao = $taxaImportacao;
    }

    public function calcularPrecoFinal() {
        return $this->preco + ($this->preco * $this->taxaImportacao / 100);
    }
}

class ProdutoNacional extends Produto {
    public $descontoEspecial;

    public function __construct($nome, $preco, $descontoEspecial) {
        parent::__construct($nome, $preco);
        $this->descontoEspecial = $descontoEspecial;
    }

    public function calcularPrecoFinal() {
        return $this->preco - ($this->preco * $this->descontoEspecial / 100);
    }
}

// Testando
$p1 = new ProdutoImportado("Notebook", 3000, 20);
$p2 = new ProdutoNacional("Cadeira", 500, 10);

echo "Preço Final Importado: " . $p1->calcularPrecoFinal() . PHP_EOL;
echo "Preço Final Nacional: " . $p2->calcularPrecoFinal() . PHP_EOL;
?>