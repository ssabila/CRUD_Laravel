<script setup>
import { computed } from 'vue';

// Terima props dari Laravel controller
const props = defineProps({
  statistik: Object,
  recentData: Array
});

// Gunakan data seperti biasa
const totalDataFormat = computed(() => {
  return props.statistik.total_data.toLocaleString('id-ID');
});
</script>

<template>
  <div class="dashboard">
    <h1>Dashboard Diseminasi</h1>
    
    <div class="stats">
      <div class="stat-card">
        <h3>Total Data</h3>
        <p>{{ totalDataFormat }}</p>
      </div>
      <div class="stat-card">
        <h3>Total Views</h3>
        <p>{{ statistik.total_views }}</p>
      </div>
      <div class="stat-card">
        <h3>Data Bulan Ini</h3>
        <p>{{ statistik.data_bulan_ini }}</p>
      </div>
    </div>
    
    <div class="recent-data">
      <h2>Data Terbaru</h2>
      <ul>
        <li v-for="data in recentData" :key="data.id">
          {{ data.judul }} - {{ data.created_at }}
        </li>
      </ul>
    </div>
  </div>
</template>