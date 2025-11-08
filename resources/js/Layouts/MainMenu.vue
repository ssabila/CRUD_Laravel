<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
  <nav>
    <!-- Link biasa (seperti <a> tapi SPA) -->
    <Link href="/dashboard">Dashboard</Link>
    <Link href="/admin/dashboard">Admin</Link>
    
    <!-- Link dengan data (method POST) -->
    <Link 
      href="/logout" 
      method="post" 
      as="button"
    >
      Logout
    </Link>
    
    <!-- Link dengan confirm -->
    <Link 
      href="/data/delete/123" 
      method="delete"
      as="button"
      @before="() => confirm('Yakin hapus?')"
    >
      Hapus
    </Link>
  </nav>
</template>