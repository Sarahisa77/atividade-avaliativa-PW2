class Animal {
  constructor(nome, especie) {
    this.nome = nome;
    this.especie = especie;
  }
}

class Cachorro extends Animal {
  constructor(nome, raca) {
    super(nome, "Cachorro");
    this.raca = raca;
  }

  latir() {
    return `${this.nome} está latindo: Au Au!`;
  }
}

class Gato extends Animal {
  constructor(nome) {
    super(nome, "Gato");
  }

  miar() {
    return `${this.nome} está miando: Miau!`;
  }
}

// Testando
const cachorro = new Cachorro("Rex", "Labrador");
const gato = new Gato("Mimi");

console.log(cachorro.latir());
console.log(gato.miar());
