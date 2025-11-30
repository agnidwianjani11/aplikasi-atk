<template>
  <div class="container mt-4">
    <h3>Dashboard</h3>

    <!-- Kotak Statistik -->
    <div class="dashboard-grid">
      <div class="dashboard-card" v-for="(card, index) in cards" :key="index">
        <div class="card text-center shadow p-3" :class="card.bg" style="border-radius: 15px;">
          <div class="card-body">
            <i :class="card.icon" style="font-size: 30px; margin-bottom: 10px;"></i>
            <h5>{{ card.title }}</h5>
            <h4 v-if="card.money">Rp {{ Number(card.value).toLocaleString("id-ID") }}</h4>
            <h4 v-else>{{ card.value }}</h4>
          </div>
        </div>
      </div>
    </div>

    <!-- // grafik bar top produk -->
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card p-3 shadow h-100">
          <h5>Top 5 Produk Terlaris</h5>
          <canvas id="topProductsChart"></canvas>
        </div>
      </div>

      <!-- // grafik tren penjualan bulanan -->
      <div class="col-md-6 mb-4">
        <div class="card p-3 shadow h-100 d-flex justify-content-center align-items-center">
          <h5 class="text-center mb-3">Persentase Stok Produk</h5>
          <div class="chart-container" style="position: relative; height:300px; width:45%; margin:0 auto;">
            <canvas id="stockPercentageChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Grafik Sales Trend -->
    <div class="card p-3 shadow mb-4 text-center">
      <h5>Grafik Tren Penjualan Bulanan</h5>
      <div class="chart-container">
        <canvas id="salesTrendChart"></canvas>
      </div>
    </div>

    <footer class="text-center mt-4 text-muted">© 2025 POS ATK</footer>
  </div>
</template>

<script>
import axios from "axios";
import Chart from "chart.js/auto";

// axios instance
const api = axios.create({
  baseURL: "/api",
});

// interceptor request → tambahkan token jika ada
api.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");
  if (token) {
    // menambahkan Authorization bearer token
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// interceptor response → jika 401 logout otomatis
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response && error.response.status === 401) {
      localStorage.removeItem("token");
      window.location.href = "/login"; // redirect ke login
    }
    return Promise.reject(error);
  }
);

export default {
  name: "Dashboard",

  data() {
    return {
      summary: {}, // menampung data summary dari backend
      cards: [],   // menampung list kartu statistik
      salesChart: null, // menyimpan instance chart untuk destroy
    };
  },

  methods: {
    // format uang ke IDR
    formatCurrency(value) {
      return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
      }).format(value);
    },

    // ambil data summary dashboard
    async fetchSummary() {
      const res = await api.get("/admin/dashboard/summary");
      this.summary = res.data;

      // generate data untuk kartu statistik
      this.cards = [
        { title: "Total Produk", value: this.summary.totalProduk, bg: "bg-primary", icon: "bi bi-box", money: false },
        { title: "Total Supplier", value: this.summary.totalSupplier, bg: "bg-success", icon: "bi bi-people", money: false },
        { title: "Total Penjualan Hari Ini", value: this.summary.totalPenjualanHariIni, bg: "bg-warning", icon: "bi bi-cart-check", money: true },
        { title: "Total Stok Produk", value: this.summary.totalStok, bg: "bg-danger", icon: "bi bi-archive", money: false },
        { title: "Saldo Awal Bulan Ini", value: this.summary.saldoAwal, bg: "bg-purple", icon: "bi bi-wallet2", money: true },
      ];
    },

    // chart top produk
    async renderTopProducts() {
      const res = await api.get("/admin/dashboard/top-products");
      const ctx = document.getElementById("topProductsChart");

      new Chart(ctx, {
        type: "bar",
        data: {
          labels: res.data.map((p) => p.nama),
          datasets: [
            {
              label: "Jumlah",
              data: res.data.map((p) => p.total_terjual),
              backgroundColor: "#2196F3",
              hoverBackgroundColor: "#1976D2",
              borderRadius: 12,
              barThickness: 70,
              maxBarThickness: 70,
              barPercentage: 0.6,
              categoryPercentage: 0.6,
            },
          ],
        },
        options: {
          plugins: {
            tooltip: {
              callbacks: {
                label: (a) => `Jumlah: ${a.raw}`,
              },
            },
          },
        },
      });
    },

    // chart persentase stok
    async renderStockPercentage() {
      const res = await api.get("/admin/dashboard/stock-percentage");
      const ctx = document.getElementById("stockPercentageChart");

      new Chart(ctx, {
        type: "pie",
        data: {
          labels: res.data.map((p) => p.nama),
          datasets: [
            {
              data: res.data.map((p) => p.persentase),
              backgroundColor: ["#FF6384", "#36A2EB", "#FFCE56", "#4BC0C0", "#9966FF", "#FF9F40"],
            },
          ],
        },
      });
    },

    // chart trend penjualan
    async renderSalesTrend() {
      const res = await api.get("/admin/dashboard/sales-trend");
      const ctx = document.getElementById("salesTrendChart");

      // destroy chart jika sudah pernah digambar
      if (this.salesChart) this.salesChart.destroy();

      this.salesChart = new Chart(ctx, {
        type: "line",
        data: {
          labels: res.data.map((b) => b.bulan),
          datasets: [
            {
              label: "Total Penjualan",
              data: res.data.map((b) => b.total),
              borderColor: "rgba(75, 192, 192, 1)",
              fill: false,
              tension: 0.3,
            },
          ],
        },
        options: {
          elements: {
            point: { radius: 6, hitRadius: 15, hoverRadius: 8 },
          },
          plugins: {
            tooltip: {
              callbacks: {
                label: (ctx) => "Total: Rp " + ctx.parsed.y.toLocaleString("id-ID"),
              },
            },
          },
        },
      });
    },
  },

  // load data & grafik setelah halaman siap
  async mounted() {
    await this.fetchSummary();
    this.renderTopProducts();
    this.renderStockPercentage();
    this.renderSalesTrend();
  },
};
</script>

<style>
.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 20px;
}

.dashboard-card .card {
  border-radius: 15px;
  padding: 20px;
  height: 170px;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 25px;
}

footer {
  font-size: 0.9rem;
}

.chart-container {
  width: 100%;
  max-width: 1000px;
  height: 500px;
  margin: 0 auto;
  padding: 10px 0;
}

#salesTrendChart {
  width: 100% !important;
  height: 100% !important;
}

.bg-purple {
  background-color: #a855f7 !important;
}
</style>