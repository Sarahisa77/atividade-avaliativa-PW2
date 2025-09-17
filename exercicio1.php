<?php
class Pessoa {
    public $nome;
    public $CPF;
    public $dt_nasc;

    public function __construct($nome, $CPF, $dt_nasc) {
        $this->nome = $nome;
        $this->CPF = $CPF;
        $this->dt_nasc = $dt_nasc;
    }

    public function exibirInfo() {
        return "Nome: $this->nome | CPF: $this->CPF | Nascimento: $this->dt_nasc";
    }
}

class Professor extends Pessoa {
    public $RF;
    public $disciplina;

    public function __construct($nome, $CPF, $dt_nasc, $RF, $disciplina) {
        parent::__construct($nome, $CPF, $dt_nasc);
        $this->RF = $RF;
        $this->disciplina = $disciplina;
    }

    public function exibirInfo() {
        return parent::exibirInfo() . " | RF: $this->RF | Disciplina: $this->disciplina";
    }
}

class Aluno extends Pessoa {
    public $RA;
    public $curso;

    public function __construct($nome, $CPF, $dt_nasc, $RA, $curso) {
        parent::__construct($nome, $CPF, $dt_nasc);
        $this->RA = $RA;
        $this->curso = $curso;
    }

    public function exibirInfo() {
        return parent::exibirInfo() . " | RA: $this->RA | Curso: $this->curso";
    }
}

class Funcionario extends Pessoa {
    public $RGM;
    public $cargo;

    public function __construct($nome, $CPF, $dt_nasc, $RGM, $cargo) {
        parent::__construct($nome, $CPF, $dt_nasc);
        $this->RGM = $RGM;
        $this->cargo = $cargo;
    }

    public function exibirInfo() {
        return parent::exibirInfo() . " | RGM: $this->RGM | Cargo: $this->cargo";
    }
}

// Testando
$p1 = new Professor("Carlos", "123456789", "1980-01-01", 101, "Matemática");
$a1 = new Aluno("Ana", "987654321", "2000-05-05", 2023, "Contabilidade");
$f1 = new Funcionario("João", "456123789", "1990-09-09", 303, "Secretário");

echo $p1->exibirInfo() . PHP_EOL;
echo $a1->exibirInfo() . PHP_EOL;
echo $f1->exibirInfo() . PHP_EOL;
?>