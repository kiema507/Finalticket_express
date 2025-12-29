<template >
  <div>
      <Navbarcli/>
      <!-- SECTION CONTACT -->
        <section class="py-5 bg-seconadry" style="padding-top: 100px;"> <!-- padding pour navbar -->
          <div class="container">
            <div class="row g-4">

              <!-- INFOS CONTACT -->
              <div class="col-lg-4 text-center">
                <div class="contact-card mb-4">
                  <i class="fa fa-phone icon"></i>
                  <h6>Téléphone</h6>
                  <p>+226 03 27 85 34<br><small>Lun–Dimanche : 24h/24</small></p>
                </div>
                <div class="contact-card mb-4">
                  <i class="fa fa-envelope icon"></i>
                  <h6>Email</h6>
                  <p>ticketexpress226@gmail.com<br><small>Réponse sous 24h</small></p>
                </div>
                <div class="contact-card">
                  <i class="fa fa-location-dot icon"></i>
                  <h6>Adresse</h6>
                  <p>Secteur 15, Avenue de la Révolution<br>Ouagadougou, Burkina Faso</p>
                </div>
              </div>

              <!-- FORMULAIRE -->
              <div class="col-lg-8">
                <div class="form-card">
                  <h4 class="text-orange mb-2">Envoyez-nous un message</h4>
                  <p class="text-muted mb-4">Décrivez votre projet et nous vous recontacterons rapidement.</p>

             
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label for="name" class="form-label">Nom complet *</label>
                        <input type="text" v-model="envoyermail.name" class="form-control" id="name" name="name" placeholder="Votre nom complet" required @blur="v$.envoyermail.name.$touch()">
                        <div v-if="v$.envoyermail.name.$error">
                          <small class="text-danger" v-if="v$.envoyermail.name.required.$invalid">
                            Ce champ est obligatoire
                          </small>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <label for="phone" class="form-label">Téléphone *</label>
                        <input type="tel" v-model="envoyermail.phone" class="form-control" id="phone" name="phone" placeholder="+226 XX XX XX XX" required @blur="v$.envoyermail.phone.$touch()">
                        <div v-if="v$.envoyermail.phone.$error">
                          <small class="text-danger" v-if="v$.envoyermail.phone.required.$invalid">
                            Ce champ est obligatoire
                          </small>
                        </div>
                      </div>
                      <div class="col-12">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" @blur="v$.envoyermail.email.$touch()" v-model="envoyermail.email" class="form-control" id="email" name="email" placeholder="votre.email@exemple.com" required>
                        <div v-if="v$.envoyermail.email.$error">
                          <small class="text-danger" v-if="v$.envoyermail.email.required.$invalid">
                            Ce champ est obligatoire
                          </small>

                          <small class="text-danger" v-else-if="v$.envoyermail.email.email.$invalid">
                            Format de l’email invalide
                          </small>
                        </div>
                      </div>
                      <div class="col-12">
                        <label for="subject" class="form-label">Sujet *</label>
                        <input type="text" @blur="v$.envoyermail.subject.$touch()" v-model="envoyermail.subject" class="form-control" id="subject" name="subject" placeholder="Type de projet ou demande" required>
                        <div v-if="v$.envoyermail.subject.$error">
                          <small class="text-danger" v-if="v$.envoyermail.subject.required.$invalid">
                            Ce champ est obligatoire
                          </small>
                        </div>
                      </div>
                      <div class="col-12">
                        <label for="message" class="form-label">Message *</label>
                        <textarea @blur="v$.envoyermail.message.$touch()" v-model="envoyermail.message" class="form-control" id="message" name="message" rows="4" placeholder="Décrivez votre projet..." required></textarea>
                        <div v-if="v$.envoyermail.message.$error">
                          <small class="text-danger" v-if="v$.envoyermail.message.required.$invalid">
                            Ce champ est obligatoire
                          </small>
                        </div>
                      </div>
                      <div class="col-12">
                        <button type="button" class="btn btn-orange w-100 py-2" @click="sendMessage">Envoyer le message</button>
                      </div>
                    </div>
                

                </div>
              </div>

            </div>
          </div>
        </section>

      <Footercli/> 
      </div>
</template>
<script>
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';
import {required,email}   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import { toast } from 'vue3-toastify';
export default {
   components:{
    Navbarcli,
    Footercli
   },
   setup(){
    return{
      v$: useVuelidate()
    }
   },
   data(){
    return{
      envoyermail:{
        name: '',
        phone: '',
        email: '',
        subject: '',
        message: ''
      },
      loading: false,
      success: null,
      error: null,
     
    }
   },
   validations(){
    return{
      envoyermail:{
        email:{required,email},
        message:{required},
        name: {required},
        phone: {required},
        subject: {required},
      }
    }
   },
   methods:{

async sendMessage() {
  this.loading = true;

  this.v$.$touch();
  if (this.v$.$invalid) {
    this.$swal.fire("Erreur", "Veuillez remplir tous les champs obligatoires.", "warning");
    return;
  }

  try {
    const res = await axios.post("/contact", this.envoyermail);
     toast.success(res.data.message || "Rsuccess!");
   

    // reset
    this.envoyermail = {
      name: '',
      phone: '',
      email: '',
      subject: '',
      message: ''
    };

  } catch (err) {
    this.showSnackbar("Erreur lors de l’envoi du message", 'error');
  } finally {
    this.loading = false;
  }
}
,
  
   },
   mounted(){
    //
   }
}
</script>

<style>

 body {
  padding-top: 90px; /* hauteur du navbar */
}
</style>
