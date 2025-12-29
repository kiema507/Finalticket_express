import { createRouter, createWebHistory } from "vue-router";
import Accueiladm from "../components/Admin/Accueiladm.vue";
import Roles from "../components/Admin/Roles.vue";
import Utilisateur from "../components/Admin/Utilisateur.vue";
import Compagnies from "../components/Admin/Compagnies.vue";
import Trajet from "../components/Admin/Trajet.vue";
import Horaire from "../components/Admin/Horaire.vue";
import Reservation from "../components/Admin/Reservation.vue";
import Listerreser from "../components/Admin/Listerreser.vue";
import Historique from "../components/Admin/Historique.vue";
import Paiement from "../components/Admin/Paiement.vue";
import Profile from "../components/Admin/Profile.vue";
import Utilisateurcomp from "../components/Admin/Utilisateurcomp.vue";
import Promotion from "../components/Admin/Promotion.vue";

const routes = [ 
    {
        path:'/administrateur',
        name:'admin.index',
        component:Accueiladm
    },

    {
      path:'/role',
      name:'admin.role',
      component:Roles
    },

    {
      path:'/utilisateur',
      name:'admin.util',
      component:Utilisateur
    },

    {
      path:'/compagnies',
      name:'admin.comp',
      component:Compagnies
    },

    {
      path:'/trajet',
      name:'admin.trajet',
      component:Trajet
    },

    {
      path:'/horaire',
      name:'admin.horaire',
      component:Horaire
    },

    {
      path:'/reservationadm',
      name:'admin.reser',
      component:Reservation
    },

    {
      path:'/listesresevation',
      name:'admin.liste',
      component:Listerreser
    },

    {
      path:'/historique',
      name:'admin.historique',
      component:Historique
    },

    {
      path:'/paiement',
      name:'admin.paiement',
      component:Paiement
    },

    {
      path:'/profil',
      name:'admin.profil',
      component:Profile
    },

    {
      path:'/utilcomp',
      name:'admin.utilcomp',
      component:Utilisateurcomp
    },

    {
      path:'/promo',
      name:'admin.promo',
      component:Promotion
    }
];



export default createRouter({
  history: createWebHistory('/administrateurs'),
  routes
})