import './bootstrap';
import { createApp } from 'vue';
import Commande from './Service/Commande.js';
import VueSweetalert2 from 'vue-sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
import App from './components/App.vue';
import 'datatables.net-bs5';
import 'vue3-toastify/dist/index.css';
import Vue3Toasity, { toast } from 'vue3-toastify';

async function initApp() {
  let router;
  const path = window.location.pathname;

  if (path.startsWith('/administrateurs')) {
    const module = await import('./router/admin.js');
    router = module.default;
  } else if (path.startsWith('/auths')) {
    const module = await import('./router/login.js');
    router = module.default;
  } else {
    const module = await import('./router/client.js');
    router = module.default;
  }

  const app = createApp(App);
  app.use(router);
  app.use(VueSweetalert2);
app.use(Vue3Toasity, {
  autoClose: 3000,
  position: 'top-right'
});
  app.mixin(Commande);
  app.mount('#app');
}
initApp();
