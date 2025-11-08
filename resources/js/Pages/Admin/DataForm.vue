<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';

// 1. Terima props 'dataEdit'. Akan 'null' jika ini form 'create'
const props = defineProps({
    dataEdit: {
        type: Object,
        default: null
    }
});

// 2. Membuat object 'form'
// Isi formnya berdasarkan 'dataEdit' jika ada, atau kosongkan jika tidak
const form = useForm({
    judul: props.dataEdit ? props.dataEdit.judul : '',
    kategori: props.dataEdit ? props.dataEdit.kategori : '',
    deskripsi: props.dataEdit ? props.dataEdit.deskripsi : '',
    nilai: props.dataEdit ? props.dataEdit.nilai : 0,
});

// 3. Fungsi yang dijalankan saat form di-submit
const submitData = () => {
    // 4. Cek apakah ini mode 'edit' atau 'create'
    if (props.dataEdit) {
        // Mode EDIT: Kirim sebagai PUT request ke rute 'update'
        form.put(`/admin/data/${props.dataEdit.id}/update`);
    } else {
        // Mode CREATE: Kirim sebagai POST request ke rute 'store'
        form.post('/admin/data/store', {
            onSuccess: () => form.reset(), // Jika sukses, kosongkan form
        });
    }
};
</script>

<template>
  <div>
    <Link href="/admin/dashboard" class="back-link">&laquo; Kembali ke Dashboard</Link>

    <!-- 5. Judul halaman dinamis -->
    <h1 style="margin-top: 15px;">
      {{ dataEdit ? 'Edit Data: ' + dataEdit.judul : 'Tambah Data Baru' }}
    </h1>

    <!-- 6. Ikat form dengan fungsi submitData -->
    <form @submit.prevent="submitData">
      <div class="form-group">
        <label>Judul:</label>
        <input v-model="form.judul" type="text" />
        <div v-if="form.errors.judul" class="error-message">
            {{ form.errors.judul }}
        </div>
      </div>

      <div class="form-group">
        <label>Kategori:</label>
        <select v-model="form.kategori">
          <option value="">Pilih Kategori</option>
          <option value="Pendidikan">Pendidikan</option>
          <option value="Kesehatan">Kesehatan</option>
          <option value="Ekonomi">Ekonomi</option>
        </select>
        <div v-if="form.errors.kategori" class="error-message">
            {{ form.errors.kategori }}
        </div>
      </div>

       <div class="form-group">
        <label>Deskripsi:</label>
        <textarea v-model="form.deskripsi"></textarea>
      </div>

      <div class="form-group">
        <label>Nilai:</label>
        <input v-model.number="form.nilai" type="number" />
        <div v-if="form.errors.nilai" class="error-message">
            {{ form.errors.nilai }}
        </div>
      </div>

      <!-- 7. Teks tombol dinamis -->
      <button type="submit" :disabled="form.processing">
        {{ form.processing ? 'Menyimpan...' : (dataEdit ? 'Update Data' : 'Simpan Data') }}
      </button>
    </form>
  </div>
</template>

<style scoped>
.back-link {
  color: #007bff;
  text-decoration: none;
}
.form-group {
  margin-bottom: 15px;
}
.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}
.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 8px;
  box-sizing: border-box; /* Agar padding tidak merusak layout */
  border: 1px solid #ccc;
  border-radius: 4px;
}
.error-message {
  color: red;
  font-size: 0.9em;
  margin-top: 5px;
}
</style>