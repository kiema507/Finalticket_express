import { createRouter,createWebHistory } from "vue-router";
import Accueiluser from "../components/Client/Accueiluser.vue";
import Reservation from "../components/Client/Reservation.vue";
import Compagnie from "../components/Client/Compagnie.vue";
import Promotions from "../components/Client/Promotions.vue";
import Propos from "../components/Client/Propos.vue";
import Contact from "../components/Client/Contact.vue";
import Login from "../components/Auth/Login.vue";  // Page connexion à créer si pas encore
import Trajetcli from "../components/Client/Trajetcli.vue";
import Condition from "../components/Client/Condition.vue";
import Politique from "../components/Client/Politique.vue";
import Fonctionnement from "../components/Client/Fonctionnement.vue";



const routes = [
    {
        path:'/',
        name:'accueilutil.index',
        component:Accueiluser
    },

    {
      path:'/reservation',
      name:'client.reservation',
      component:Reservation,
      // meta: { requiresAuth: true }
    },

    {
      path:'/compagnie',
      name:'client.compagnie',
      component:Compagnie
    },

    {
      path:'/promotions',
      name:'client.promo',
      component:Promotions
    },

    {
      path:'/contact',
      name:'client.contacte',
      component:Contact
    },

    {
      path:'/propos',
      name:'client.propos',
      component:Propos
    },

    { path: '/login', 
      name: 'login', 
      component: Login 
    },

    {
      path:'/trajet',
      name:'client.trajet',
      component:Trajetcli
    },

    {
      path:'/condition',
      name:'client.condition',
      component:Condition
    },

    {
      path:'/politique',
      name:'client.politique',
      component:Politique
    },

    {
      path:'/fonctionnement',
      name:'client.fonctionnement',
      component:Fonctionnement
    }

   
];






const router = createRouter({
  history: createWebHistory(),
  routes,
});






export default router;



