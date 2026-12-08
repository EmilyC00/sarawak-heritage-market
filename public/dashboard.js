document.addEventListener('DOMContentLoaded', () => {
  if (typeof Chart === 'undefined') return;
  document.querySelectorAll('.dashboard-chart').forEach(canvas => {
    const rows = JSON.parse(canvas.dataset.chart);
    const label = canvas.dataset.label;
    const type = label === 'Orders by status' ? 'doughnut' : label === 'Sales by day' ? 'line' : 'bar';
    new Chart(canvas, {type, data: {labels: rows.map(row => row.label), datasets: [{label, data: rows.map(row => Number(row.value)), backgroundColor: ['#963d24','#627057','#d2a669','#4b3b30','#ba765a']}]}, options: {responsive:true}});
  });
});
