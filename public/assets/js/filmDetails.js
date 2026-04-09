document.addEventListener('DOMContentLoaded', () => {
  const filmId = new URLSearchParams(window.location.search).get('id');
  const favoritarBtn = document.getElementById('favoritar-btn');

  if (!filmId) {
    Swal.fire({
      icon: 'error',
      title: 'Erro!',
      text: 'ID do filme não especificado!' 
    });
    window.location.href = 'index.html';
    return;
  }

  fetch(`http://localhost/L5/public/api/film.php?id=${filmId}`)
    .then(response => response.json())
    .then(data => {
      if (data.success && data.data) {
        document.getElementById('film-title').textContent = data.data.title;
        document.getElementById('film-episode').textContent = data.data.episode_id;
        document.getElementById('film-director').textContent = data.data.director;
        document.getElementById('film-release').textContent = data.data.release_date;
        document.getElementById('film-crawl').textContent = data.data.opening_crawl || 'Sinopse não disponível';
        document.getElementById('film-producer').textContent = data.data.producer;
        if (data.data.age) {
          document.getElementById('film-age').textContent = `${data.data.age.years} anos, ${data.data.age.months} meses, ${data.data.age.days} dias`;
        } else {
          document.getElementById('film-age').textContent = 'Idade do filme não disponível.';
        }

        // Personagens
        const charsList = document.getElementById('film-characters');
        charsList.innerHTML = data.data.characters?.map(char => `<li>${char}</li>`).join('') || '<li>Nenhum personagem listado</li>';
      } else {
        throw new Error('Dados do filme não encontrados');
      }
    })
    .catch(error => {
      console.error('Erro:', error);
      Swal.fire({
        icon: 'error',
        title: 'Erro de Carregamento',
        text: 'Erro ao carregar detalhes do filme.'
      });
    });

  //Favoritos
  favoritarBtn.addEventListener('click', () => {
    // console.log('Botão Favoritar clicado para o filme:', filmId);
    let favoritos = JSON.parse(localStorage.getItem('filmesFavoritos')) || [];

    if (!favoritos.includes(filmId)) {
      favoritos.push(filmId);
      localStorage.setItem('filmesFavoritos', JSON.stringify(favoritos));
      Swal.fire({
        icon: 'success',
        title: 'Filme Favoritado!',
        text: 'O filme foi adicionado aos seus favoritos com sucesso.'
      });
    } else {
      Swal.fire({
        icon: 'warning',
        title: 'Atenção!',
        text: 'Este filme já está nos seus favoritos.'
      });
    }
  });
});
