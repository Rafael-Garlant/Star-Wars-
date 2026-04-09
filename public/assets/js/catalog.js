document.addEventListener('DOMContentLoaded', () => {
  fetch('http://localhost/L5/public/api/index.php')
    .then(response => {
    console.log('Status:', response.status);
    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
    return response.json();
  })
    .then(data => {
      console.log('Dados recebidos:', data);

      if (!data.success || !Array.isArray(data.data)) {
        throw new Error('Dados inválidos recebidos da API');
      }

      const filmList = document.getElementById('film-list');
      if (!filmList) throw new Error('Elemento #film-list não encontrado');

      filmList.innerHTML = data.data.map(film => `
        <li class="film-item">
          <a href="film.html?id=${film.episode_id}">
            <span class="film-title">${film.title}</span>
            <span class="film-date">${film.release_date}</span>
          </a>
        </li>
      `).join('');
    })
    .catch(error => {
      console.warn('Erro:', error);
      const errorElement = document.createElement('div');
      errorElement.className = 'error';
      errorElement.textContent = `Erro ao carregar filmes: ${error.message}`;
      document.body.prepend(errorElement);
    });
});