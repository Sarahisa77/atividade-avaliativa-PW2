class Musica {
  constructor(titulo, artista) {
    this.titulo = titulo;
    this.artista = artista;
  }
}

class MusicaNacional extends Musica {
  constructor(titulo, artista, estadoDeOrigem) {
    super(titulo, artista);
    this.estadoDeOrigem = estadoDeOrigem;
  }
}

class MusicaInternacional extends Musica {
  constructor(titulo, artista, paisDeOrigem) {
    super(titulo, artista);
    this.paisDeOrigem = paisDeOrigem;
  }
}

class Playlist {
  constructor() {
    this.musicas = [];
  }

  adicionarMusica(musica) {
    this.musicas.push(musica);
  }

  exibirPlaylist() {
    console.log("🎶 Playlist:");
    this.musicas.forEach((musica) => {
      console.log(`${musica.titulo} - ${musica.artista}`);
    });
  }
}

// Testando
const m1 = new MusicaNacional("Evidências", "Chitãozinho & Xororó", "SP");
const m2 = new MusicaInternacional("Shape of You", "Ed Sheeran", "UK");

const playlist = new Playlist();
playlist.adicionarMusica(m1);
playlist.adicionarMusica(m2);

playlist.exibirPlaylist();
