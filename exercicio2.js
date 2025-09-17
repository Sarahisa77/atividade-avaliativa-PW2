class Veiculo {
  constructor(marca, ano) {
    this.marca = marca;
    this.ano = ano;
  }

  exibirInfo() {
    return `Marca: ${this.marca} | Ano: ${this.ano}`;
  }
}

class Carro extends Veiculo {
  constructor(marca, ano, modelo) {
    super(marca, ano);
    this.modelo = modelo;
  }

  exibirInfo() {
    return `${super.exibirInfo()} | Modelo: ${this.modelo}`;
  }
}

class Caminhao extends Veiculo {
  constructor(marca, ano, capacidadeCarga) {
    super(marca, ano);
    this.capacidadeCarga = capacidadeCarga;
  }

  exibirInfo() {
    return `${super.exibirInfo()} | Capacidade de carga: ${this.capacidadeCarga} kg`;
  }
}

// Testando
const carro = new Carro("Fiat", 2021, "Argo");
const caminhao = new Caminhao("Volvo", 2019, 15000);

console.log(carro.exibirInfo());
console.log(caminhao.exibirInfo());
 


