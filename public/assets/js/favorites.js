document.addEventListener('DOMContentLoaded', () => {
  const logList = document.getElementById('favoritos-list');
  const messageContainer = document.getElementById('message-container');

  const favoritosString = localStorage.getItem('filmesFavoritos');
  let favoritosIds = [];
  if (favoritosString) {
    favoritosIds = JSON.parse(favoritosString);
  }

  if (favoritosIds.length === 0) {
    logList.innerHTML = '<p class="empty-message">Nenhum filme favorito adicionado ainda.</p>';
    return;
  }

  favoritosIds.forEach(filmId => {
    fetch(`http://localhost/L5/public/api/film.php?id=${filmId}`)
      .then(response => {
        if (!response.ok) {
          throw new Error(`Erro HTTP! status: ${response.status}`);
        }
        return response.json();
      })
      .then(data => {
        if (data.success && data.data) {
          const film = data.data;
          const filmElement = document.createElement('li');
          filmElement.innerHTML = `
              <a href="film.html?id=${film.episode_id}">
                <span class="film-title-text">${film.title}</span>
                <span class="film-release-date">${film.release_date}</span>
              </a>
          `;
          logList.appendChild(filmElement);
        }
      })
      .catch(error => {
        console.error(`Erro ao carregar filme com ID ${filmId}:`, error);
      });
  });
});