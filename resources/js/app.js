import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
// Helper untuk me-resolve komponen halaman Vue secara dinamis
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

createInertiaApp({
  // Memberi tahu Inertia di mana folder Halaman (Pages) Vue Anda berada
  resolve: (name) => resolvePageComponent(
    `./Pages/${name}.vue`,
    import.meta.glob('./Pages/**/*.vue')
  ),
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      // Fungsi route() dari Laravel agar bisa dipakai di Vue
      // Pastikan Anda sudah mengkonfigurasi Ziggy jika menggunakan `route()`
      // Jika tidak, gunakan URL hardcode seperti '/admin/data/store'
      // .mixin({ methods: { route } }) 
      .mount(el);
  },
});