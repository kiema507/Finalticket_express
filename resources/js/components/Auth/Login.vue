<template>
  <div class="container">
    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
      <div class="text-center mb-3">
        <img src="/public/bootstrap/img/logo.jpg" alt="Logo" class="rounded-circle border mb-2" width="80" height="80">
        <h5 class="fw-bold">Connexion</h5>
      </div>

      <div v-if="error" class="alert alert-danger text-center">
        {{ error }}
      </div>

      <form @submit.prevent="authentifier">
        <div class="mb-3">
          <label for="tel_util" class="form-label">Numéro de téléphone</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-phone primary"></i></span>
            <input
              type="text"
              id="tel_util"
              class="form-control form-control-lg"
              inputmode="numeric"
              autocomplete="tel"
              placeholder="Votre numéro ici"
              v-model="verifier.tel_util"
              @blur="v$.verifier.tel_util.$touch()"
              @keypress="numerique"
              maxlength="8"
            />
          </div>
          <div v-if="v$.verifier.tel_util.$error" class="text-danger small mt-1">
            <span v-if="v$.verifier.tel_util.required.$invalid">Ce champ est obligatoire.</span>
          </div>
        </div>

        <div class="mb-3">
          <label for="mdp_util" class="form-label">Mot de passe</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock primary"></i></span>
            <input
              :type="showPassword ? 'text' : 'password'"
              id="mdp_util"
              class="form-control form-control-lg"
              placeholder="Votre mot de passe"
              v-model="verifier.mdp_util"
              @blur="v$.verifier.mdp_util.$touch()"
            />
            <button class="btn btn-outline-secondary" type="button" @click="togglePassword">
              <i :class="[showPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye' ]"></i>
            </button>
          </div>
          <div v-if="v$.verifier.mdp_util.$error" class="text-danger small mt-1">
            <span v-if="v$.verifier.mdp_util.required.$invalid">Ce champ est obligatoire.</span>
          </div>
        </div>

       <button type="submit" class="btn btn-login w-100">
          <i class="fas fa-sign-in-alt me-2"></i> Se connecter
       </button>

        <div class="d-flex justify-content-between mt-3 ">
          <router-link :to="{ name:'oublier.index' }" class="small forgot-link">Mot de passe oublié ?</router-link>
          <router-link :to="{ name:'incription' }" class="small forgot-link">S'inscrire</router-link>
        </div>
      </form>

      
    </div>
  </div>
</template>

<script>
import { required } from '@vuelidate/validators'
import useVuelidate from '@vuelidate/core'

export default {
  setup() {
    return { v$: useVuelidate() }
  },
  data() {
    return {
      verifier: {
        tel_util: '',
        mdp_util: ''
      },
      showPassword: false,
      error: null
    }
  },
  validations() {
    return {
      verifier: {
        tel_util: { required },
        mdp_util: { required }
      }
    }
  },
  methods: {
    togglePassword() {
      this.showPassword = !this.showPassword
    },
    async authentifier() {
      this.v$.verifier.$touch()
      if (!this.v$.verifier.$error) {
            try {
        const response = await this.callapi('post', '/connexion', this.verifier);

        if (response.status === 200) {
          const { existe, bloc } = response.data;

          if (existe) {
            this.error = existe;
          } else if (bloc) {
            this.$swal.fire(bloc, "Cliquez sur OK pour fermer", "warning");
          } else {
            this.redirigerUtilisateur(response.data);
          }
        } else {
          this.afficherErreurConnexion();
        }
      } catch (error) {
        console.error(error);
        this.afficherErreurConnexion();
      }
      }
    },
     afficherErreurConnexion() {
      this.$swal.fire({
        position: 'center',
        icon: 'error',
        title: 'Connexion non effectuée',
        showConfirmButton: false,
        timer: 2000,
      });
    },
    numerique(event) {
      if (!/[0-9]/.test(event.key)) {
        event.preventDefault();
      }
    },
    // redirigerUtilisateur(role) {
    //   const routes = {
    //     Administrateur: "/administrateurs/administrateur",
    //     Utilisateur: "/",
    //   };

    //   window.location = routes[role] || "/";
    // },
    redirigerUtilisateur(role) {
  const routes = {
    Administrateur: "/administrateurs/administrateur", // <- match avec Accueiladm
    Utilisateur: "/", // Pour un SPA utilisateur, si tu en as un
  };

  window.location.href = routes[role] || "/";
}

  }
}
</script>
