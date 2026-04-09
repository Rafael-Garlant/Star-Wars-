document.addEventListener('DOMContentLoaded', () => {
  const logList = document.getElementById('log-list');

  if (!logList) {
    console.error("Elemento 'log-list' não encontrado. Não é possível renderizar os logs.");
    return;
  }

  fetch('http://localhost/L5/public/api/logs.php')
    .then(response => {
      if (!response.ok) {
        throw new Error(`Erro HTTP! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success && Array.isArray(data.data)) {
        const logItems = data.data.map(log => {
          const datetime = new Date(log.datetime).toLocaleString('pt-BR');
          return `
            <li>
              <span class="log-datetime">Data/Hora: ${datetime}</span>
              <span class="log-request">Requisição: ${log.request}</span>
            </li>
          `;
        }).join('');

        logList.innerHTML = logItems;
      } else {
        logList.innerHTML = '<li>Nenhum log encontrado.</li>';
      }
    })
    .catch(error => {
      console.error('Erro ao buscar logs:', error);
      logList.innerHTML = `<li class="error-log">Erro ao carregar os logs: ${error.message}</li>`;
    });
});
