<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      Project Report
    </h2>
  </x-slot>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-6 px-3 max-w-7xl mx-auto">

    <!-- Grafik 1: Jumlah project per departemen -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
      <canvas id="chart1"></canvas>
    </div>

    <!-- Grafik 2: Progress project (Bar Chart) -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
      <canvas id="chart2"></canvas>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx1 = document.getElementById('chart1').getContext('2d');
    const chart1 = new Chart(ctx1, {
      type: 'bar',
      data: {
        labels: @json($chart1Labels),
        datasets: [{
          label: 'Jumlah Project',
          data: @json($chart1Data),
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true
      }
    });

    const ctx2 = document.getElementById('chart2').getContext('2d');
    const chart2 = new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: @json($chart2LabelsJs),
        datasets: [{
            label: 'In Progress',
            data: @json($chart2Data['in_progress']),
            backgroundColor: 'rgba(255, 206, 86, 0.6)',
            borderColor: 'rgba(255, 206, 86, 1)',
            borderWidth: 1
          },
          {
            label: 'Released',
            data: @json($chart2Data['released']),
            backgroundColor: 'rgba(75, 192, 192, 0.6)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          tooltip: {
            mode: 'index',
            intersect: false
          }
        },
        scales: {
          x: {
            stacked: true
          },
          y: {
            stacked: true,
            beginAtZero: true
          }
        }
      }
    });
  </script>
</x-app-layout>
