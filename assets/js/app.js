document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));

  document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
      if (!window.confirm(button.dataset.confirm)) {
        event.preventDefault();
      }
    });
  });

  const toast = document.querySelector('.toast');
  if (toast) {
    new bootstrap.Toast(toast).show();
  }

  const vitalsChart = document.getElementById('vitalsChart');
  if (vitalsChart && window.Chart) {
    new Chart(vitalsChart, {
      type: 'line',
      data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [
          { label: 'Heart rate', data: [78, 82, 76, 88, 80, 79, 83], borderColor: '#1A73E8', tension: 0.35 },
          { label: 'O2 saturation', data: [98, 97, 99, 96, 98, 97, 98], borderColor: '#0D9488', tension: 0.35 }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: false } }
      }
    });
  }
});
