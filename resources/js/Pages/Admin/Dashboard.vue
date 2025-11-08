<script setup>
import { computed } from 'vue';
import { defineProps } from 'vue';
import { Link, usePage } from '@inertiajs/vue3'; // <-- Import Link & usePage

// 1. Menangkap props 'dataList' yang dikirim dari AdminController@index
const props = defineProps({
    dataList: Array
});

// 2. Mengambil "flash message" global (Bagian 4.6)
const page = usePage();
const flashSuccess = computed(() => page.props.flash.success);

// 3. Fungsi konfirmasi untuk hapus data
const confirmDelete = () => {
    return confirm('Apakah Anda yakin ingin menghapus data ini?');
};
</script>

<template>
  <div>
    <!-- Menampilkan notifikasi (Flash Message) -->
    <div v-if="flashSuccess" class="alert-success">
      {{ flashSuccess }}
    </div>

    <h1>Admin Dashboard Diseminasi</h1>

    <!-- Link navigasi (Bagian 4.4) -->
    <Link href="/admin/data/create" class="button-create">
      + Tambah Data Baru
    </Link>

    <!-- Menampilkan data (Bagian 4.3) -->
    <table class="data-table">
      <thead>
        <tr>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Nilai</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="data in props.dataList" :key="data.id">
          <td>{{ data.judul }}</td>
          <td>{{ data.kategori }}</td>
          <td>{{ data.nilai }}</td>
          <td class="action-buttons">
            <!-- TOMBOL EDIT BARU -->
            <Link 
              :href="`/admin/data/${data.id}/edit`"
              as="button"
              class="button-edit"
            >
              Edit
            </Link>

            <!-- Tombol Hapus (Bagian 4.4 & 4.7) -->
            <Link 
              :href="`/admin/data/${data.id}`"
              method="delete"
              as="button"
              @before="confirmDelete"
              class="button-delete"
            >
              Hapus
            </Link>
          </td>
        </tr>
        <tr v-if="props.dataList.length === 0">
          <td colspan="4" style="text-align: center;">Belum ada data.</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
.alert-success {
  background-color: #d4edda;
  color: #155724;
  padding: 10px;
  border: 1px solid #c3e6cb;
  border-radius: 4px;
  margin-bottom: 20px;
}
.button-create {
  display: inline-block;
  padding: 8px 12px;
  background-color: #007bff;
  color: white;
  text-decoration: none;
  border-radius: 4px;
  margin-bottom: 20px;
}
.data-table {
  width: 100%;
  border-collapse: collapse;
}
.data-table th, .data-table td {
  border: 1px solid #ddd;
  padding: 8px;
}
.data-table th {
  background-color: #f2f2f2;
}
.action-buttons {
  display: flex;
  gap: 5px;
}
.button-edit, .button-delete {
  padding: 5px 10px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  color: white;
}
.button-edit {
  background-color: #ffc107; /* Kuning */
  color: #212529;
}
.button-delete {
  background-color: #dc3545; /* Merah */
}
</style>