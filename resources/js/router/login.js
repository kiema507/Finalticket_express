import { createRouter,createWebHistory } from "vue-router";
import Login from "../components/Auth/Login.vue";
import Oublier from "../components/Auth/Oublier.vue";
import Inscription from "../components/Auth/Inscription.vue";

const routes = [
    {
        path:'/login',
        name:'login.index',
        component:Login
    },

    {
      path:'/oublier',
      name:'oublier.index',
      component:Oublier
    },

    {
      path:'/inscription',
      name:'incription',
      component:Inscription
    }

];


export default createRouter({
  history: createWebHistory('/auths'),
  routes
})