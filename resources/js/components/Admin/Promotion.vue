<template>
  <div class="container-fluid">
    <div class="row flex-nowrap">
      <!-- Sidebar -->
      <Navbaradm />

      <!-- Main content -->
      <div class="col p-0">
        <Headeradm />

        <!-- Contenu principal -->
        <div class="p-4">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h2 class="fw-bold mb-0">Page Promotions</h2>
              <p class="text-muted mb-0">Gérez vos promotions et appliquez-les à tous les utilisateurs</p>
            </div>
            <button class="btn btn-lg btn-success shadow " data-bs-toggle="modal" data-bs-target="#modalNouvellePromo">
              <i class="fas fa-plus"></i> Nouveau
            </button>
          </div>

          <div class="mb-3"></div>

          <!-- Liste des promotions -->
          <div v-if="promotions.length > 0">
            <div class="card">
              <div class="card-body d-flex justify-content-between align-items-center" @click="toggleListe" style="cursor: pointer;">
                <h4 class="mb-0 textes fw-bold d-flex align-items-center">
                  <i class="fas fa-tags me-2"></i> Liste des Promotions
                </h4>
                <i :class="['fas', listeVisible ? 'fa-chevron-down' : 'fa-chevron-right', 'text-muted']"></i>
              </div>
            </div>

            <div v-if="listeVisible" class="mt-3">
              <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                  <h3 class="mb-0">Historique des promotions</h3>
                </div>
                <div class="card-body table-responsive">
                  <table class="table table-hover table-bordered text-center align-middle" id="dataTable">
                    <thead class="table-success bg-success text-white">
                      <tr>
                        <th>#</th>
                        <th>Compagnie</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Type_remise</th>
                        <th>Remise</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Statut</th> <!-- ✅ ajout -->
                        <th>Actions</th>
                      </tr>
                    </thead>
                   <tbody>
  <tr v-for="(promo, index) in promotions" :key="promo.id_prom">
    <td>{{ index + 1 }}</td>
    <td>{{ promo.compagnie.nom_comp }}</td>
    <td>{{ promo.titre }}</td>
    <td>{{ promo.description }}</td>
    <td>{{ promo.type_remise }}</td>
    <td>
      {{ promo.remise }}
      <span v-if="promo.type_remise === 'pourcentage'">%</span>
      <span v-else>FCFA</span>
    </td>
    <td>{{ moment(promo.date_debut).format('DD/MM/YYYY') }}</td>
    <td>{{ moment(promo.date_fin).format('DD/MM/YYYY') }}</td>

    <!-- ✅ Colonne statut -->
    <td>
      <span :class="statutPromo(promo).class">
        {{ statutPromo(promo).label }}
      </span>
    </td>

    <td>
      <button class="btn btn-sm btn-outline-info me-2" @click="voirDetails(promo)">
        <i class="fas fa-eye"></i>
      </button>
    </td>
  </tr>
</tbody>

                  </table>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

<!-- MODAL - Nouvelle promotion -->
<div class="modal fade" id="modalNouvellePromo" tabindex="-1" aria-labelledby="modalNouvellePromoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalNouvellePromoLabel">Créer une nouvelle promotion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">

        <!-- Compagnie -->
        <div class="mb-3">
          <label>Compagnie <span class="text-danger">*</span></label>
          <multiselect
            v-model="nouvellePromo.id_comp"
            :options="compagnies"
            label="nom_comp"
            track-by="id_comp"
            placeholder="Sélectionnez une compagnie"
            :searchable="true"
            :close-on-select="true"
            :allow-empty="false"
            class="w-100"
            @blur="v$.nouvellePromo.id_comp.$touch()"
          />
          <div v-if="v$.nouvellePromo.id_comp.$error">
            <span v-if="v$.nouvellePromo.id_comp.required.$invalid" class="text-danger">
              Ce champ est obligatoire
            </span>
          </div>
        </div>

        <!-- Titre -->
        <div class="mb-3">
          <label>Titre de la promotion <span class="text-danger">*</span></label>
          <input
            v-model="nouvellePromo.titre"
            type="text"
            class="form-control form-control-lg"
            placeholder="Le titre de la promotion ici"
            @blur="v$.nouvellePromo.titre.$touch()"
            required
          >
          <div v-if="v$.nouvellePromo.titre.$error">
            <span v-if="v$.nouvellePromo.titre.required.$invalid" class="text-danger">
              Ce champ est obligatoire
            </span>
          </div>
        </div>

        <!-- Description -->
        <div class="mb-3">
          <label>Description</label>
          <textarea
            v-model="nouvellePromo.description"
            class="form-control form-control-lg"
            placeholder="Détails de la promotion"
            @blur="v$.nouvellePromo.description.$touch()"
          ></textarea>
        </div>

        <!-- 🟢 Type de remise -->
        <div class="mb-3">
          <label>Type de remise <span class="text-danger">*</span></label>
          <multiselect
            v-model="nouvellePromo.type_remise"
            :options="['pourcentage', 'montant']"
            :custom-label="opt => opt === 'pourcentage' ? 'Pourcentage (%)' : 'Montant (FCFA)'"
            placeholder="Sélectionnez le type de remise"
            :searchable="false"
            :close-on-select="true"
            :allow-empty="false"
            class="w-100"
            @blur="v$.nouvellePromo.type_remise.$touch()"
          />
          <div v-if="v$.nouvellePromo.type_remise.$error">
            <span v-if="v$.nouvellePromo.type_remise.required.$invalid" class="text-danger">
              Ce champ est obligatoire
            </span>
          </div>
        </div>

        <!-- 🟢 Valeur de la remise -->
        <div class="mb-3">
          <label>
            Valeur de la remise <span class="text-danger">*</span>
            <span v-if="nouvellePromo.type_remise === 'pourcentage'">(en %)</span>
            <span v-else>(en montant)</span>
          </label>

          <!-- Si c’est un pourcentage -->
          <multiselect
            v-if="nouvellePromo.type_remise === 'pourcentage'"
            v-model="nouvellePromo.remise"
            :options="[5,10,15,20,25,30,40,50]"
            :custom-label="opt => opt + ' %'"
            placeholder="Choisissez un pourcentage"
            :searchable="false"
            :close-on-select="true"
            :allow-empty="false"

            @blur="v$.nouvellePromo.remise.$touch()"
          />

          <!-- Si c’est un montant -->
          <input
            v-else
            v-model="nouvellePromo.remise"
            type="number"
            class="form-control form-control-lg mt-2"
            placeholder="Ex: 5000 FCFA"
            min="0"
            @blur="v$.nouvellePromo.remise.$touch()"
            required
          >

          <div v-if="v$.nouvellePromo.remise.$error">
            <span v-if="v$.nouvellePromo.remise.required.$invalid" class="text-danger">
              Ce champ est obligatoire
            </span>
          </div>
        </div>

        <!-- Dates -->
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Date début</label>
            <input
              v-model="nouvellePromo.date_debut"
              type="date"
              class="form-control form-control-lg"
              @blur="v$.nouvellePromo.date_debut.$touch()"
              required
            >
            <div v-if="v$.nouvellePromo.date_debut.$error">
              <span v-if="v$.nouvellePromo.date_debut.required.$invalid" class="text-danger">
                Ce champ est obligatoire
              </span>
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <label>Date fin</label>
            <input
              v-model="nouvellePromo.date_fin"
              type="date"
              class="form-control form-control-lg"
              @blur="v$.nouvellePromo.date_fin.$touch()"
              required
            >
            <div v-if="v$.nouvellePromo.date_fin.$error">
              <span v-if="v$.nouvellePromo.date_fin.required.$invalid" class="text-danger">
                Ce champ est obligatoire
              </span>
            </div>
          </div>
        </div>

      </div>

      <!-- Footer -->
      <div class="modal-footer bg-success text-white">
        <button type="button" class="btn btn-danger btn-lg" data-bs-dismiss="modal">
          <i class="fas fa-times"></i> Fermer
        </button>

        <button type="button" @click="enregistrerPromo" class="btn btn-primary btn-lg">
          <i class="fas fa-download"></i> Enregistrer
        </button>
      </div>

    </div>
  </div>
</div>



<!-- MODAL - Détails & Modification -->
<div class="modal fade" id="modalDetailsPromo" tabindex="-1" aria-labelledby="modalDetailsPromoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <!-- HEADER -->
      <div class="modal-header bg-gradient-success text-white py-3">
        <h5 class="modal-title fw-bold">
          <i class="fas fa-tags me-2"></i>Détails de la promotion
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body bg-light" v-if="promoSelectionnee">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
          <div class="card-body p-4">

            <!-- 🟢 TITRE -->
            <div class="mb-4">
              <label class="text-muted fw-semibold mb-1">Titre</label>
              <div v-if="!editMode" class="fs-5 fw-bold text-dark">
                {{ promoSelectionnee.titre }}
              </div>
              <input
                v-else
                type="text"
                v-model="promoSelectionnee.titre"
                class="form-control form-control-lg shadow-sm"
              />
            </div>

            <!-- 🟢 REMISE -->
            <div class="mb-4">
              <label class="text-muted fw-semibold mb-1">Remise</label>
              <div v-if="!editMode" class="fs-5 fw-bold text-success">
                {{ promoSelectionnee.remise }}
                <span v-if="promoSelectionnee.type_remise === 'pourcentage'">%</span>
                <span v-else>FCFA</span>
              </div>
              <div v-else class="d-flex gap-2">
                <input type="number" v-model="promoSelectionnee.remise" class="form-control shadow-sm" min="0">
                <select v-model="promoSelectionnee.type_remise" class="form-select shadow-sm">
                  <option value="pourcentage">%</option>
                  <option value="montant">FCFA</option>
                </select>
              </div>
            </div>

            <!-- 🟢 PÉRIODE -->
            <div class="mb-4">
              <label class="text-muted fw-semibold mb-1">Période</label>
              <div v-if="!editMode" class="fs-6 text-dark">
                <i class="fas fa-calendar me-1 text-success"></i>
                {{ moment(promoSelectionnee.date_debut).format('DD/MM/YYYY') }}
                <span class="mx-1">→</span>
                {{ moment(promoSelectionnee.date_fin).format('DD/MM/YYYY') }}
              </div>
              <div v-else class="d-flex gap-2">
                <input type="date" v-model="promoSelectionnee.date_debut" class="form-control shadow-sm">
                <input type="date" v-model="promoSelectionnee.date_fin" class="form-control shadow-sm">
              </div>
            </div>

            <!-- 🟢 DESCRIPTION -->
            <div class="mb-4">
              <label class="text-muted fw-semibold mb-1">Description</label>
              <div v-if="!editMode" class="text-secondary">
                {{ promoSelectionnee.description || "Aucune description fournie" }}
              </div>
              <textarea v-else v-model="promoSelectionnee.description" class="form-control shadow-sm" rows="3"></textarea>
            </div>

            <!-- 🟢 COMPAGNIE -->
            <div class="mb-4">
              <label class="text-muted fw-semibold mb-1">Compagnie</label>
              <div v-if="!editMode" class="fw-bold text-primary">
                <i class="fas fa-building me-1"></i>
                <span v-if="promoSelectionnee.compagnie && promoSelectionnee.compagnie.nom_comp">
                  {{ promoSelectionnee.compagnie.nom_comp }}
                </span>
                <span v-else-if="promoSelectionnee.id_comp">
                  {{ getNomCompagnie(promoSelectionnee.id_comp) }}
                </span>
                <span v-else class="text-muted">Aucune compagnie associée</span>
              </div>
              <div v-else>
                <Multiselect
                  v-model="promoSelectionnee.compagnie"
                  :options="compagnies"
                  track-by="id_comp"
                  label="nom_comp"
                  placeholder="Sélectionnez une compagnie"
                  :searchable="true"
                  :close-on-select="true"
                  class="shadow-sm"
                />
              </div>
            </div>

            <!-- 🟢 STATUT -->
            <div class="text-end">
              <span :class="statutPromo(promoSelectionnee).class" class="badge fs-6 px-3 py-2 rounded-pill">
                <i class="fas fa-circle me-1"></i>{{ statutPromo(promoSelectionnee).label }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- FOOTER -->
      <div class="modal-footer border-0 bg-white rounded-bottom-4 d-flex justify-content-between">
        <button type="button" class="btn btn-outline-danger btn-lg px-4" data-bs-dismiss="modal">
          <i class="fas fa-times"></i> Fermer
        </button>

        <button
          v-if="!editMode"
          type="button"
          class="btn btn-warning btn-lg px-4"
          @click="activerModification"
        >
          <i class="fas fa-edit me-1"></i> Modifier
        </button>

        <button
          v-else
          type="button"
          class="btn btn-warning btn-lg "
          @click="modifierPromo"
        >
          <i class="fas fa-sync-alt me-1"></i> Modifier
        </button>
      </div>
    </div>
  </div>
</div>


</template>

<script>
import moment from "moment";
import Navbaradm from "./Templateadm/Navbaradm.vue";
import Headeradm from "./Templateadm/Headeradm.vue";
import Multiselect from "vue-multiselect";
import $ from 'jquery';
import { required}   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';

export default {
    setup(){
        return{
            v$: useVuelidate()
        }
    },
  components: { Navbaradm, Headeradm, Multiselect },
  data() {
    return {
        moment:moment,
      promotions: [],
      listeVisible: true,
      compagnies: [], // 👈 liste des compagnies récupérées depuis ton API
      nouvellePromo: {
        titre: "",
        description: "",
        type_remise: "pourcentage", // valeur par défaut
        remise: null,
        date_debut: "",
        date_fin: "",
        id_comp: null, // 👈 correspondra à l'objet compagnie sélectionné
      },
      promoSelectionnee: null,
      compagnies:[],
      editMode: false, // ← indique si on est en mode édition
    };
  },
  validations(){
    return{
        nouvellePromo:{
            id_comp:{required},
            titre: {required},
            description: {required},
            remise: {required},
            date_debut: {required},
            date_fin: {required},
            type_remise :{required}

        }
    }
  },
  methods: {
   tables(){
     this.$nextTick(()=>{$("#dataTable").DataTable();})
    },
     viderformulaire(object){
     Object.keys(object).forEach(function(key,index){object[key]=''})
    },
    toggleListe() {
      this.listeVisible = !this.listeVisible;
    },
    async affichercompagnie(){
            try {
                const response = await this.callapi('get', '/listercompagnies');
                
                if (response.status === 200 && Array.isArray(response.data)) {
                    this.compagnies = response.data;
                } else {
                    throw new Error('Réponse inattendue du serveur.');
                }
            } catch (error) {
                this.$swal.fire({
                    icon: 'error',
                    title: 'Erreur de chargement',
                    text: error.message || 'Impossible de charger les compagnies. Veuillez réessayer plus tard.'
                });
                console.error('Erreur lors du chargement des compagnies :', error);
            }
    },
    async chargerPromotions() {
      const res =  await this.callapi('get', '/listerpromos');
      this.promotions = res.data;
      this.tables();
    },
async enregistrerPromo() {
  // 1️⃣ Validation locale
  this.v$.nouvellePromo.$validate();
  if (this.v$.nouvellePromo.$error) {
    this.$swal.fire({
      icon: "warning",
      title: "Formulaire incomplet",
      text: "Veuillez remplir tous les champs obligatoires.",
    });
    return;
  }

  try {
    // 2️⃣ Construire l’objet à envoyer
    const promo = {
      titre: this.nouvellePromo.titre,
      description: this.nouvellePromo.description,
      type_remise: this.nouvellePromo.type_remise,
      remise: this.nouvellePromo.remise,
      date_debut: this.nouvellePromo.date_debut,
      date_fin: this.nouvellePromo.date_fin,
      id_comp: this.nouvellePromo.id_comp?.id_comp, // ✅ multiselect
    };

    // 3️⃣ Appel API
    const response = await this.callapi("post", "/insererpromo", promo);

    // 4️⃣ Traitement des statuts
    if (response.status === 201) {
      // ✅ Succès
      window.$("#modalNouvellePromo").modal("hide");

      this.$swal.fire({
        position: "center",
        icon: "success",
        title: response.data.message || "Promotion enregistrée avec succès !",
        showConfirmButton: false,
        timer: 1500,
      });

      this.viderformulaire(this.nouvellePromo);
      this.chargerPromotions();

    } else if (response.status === 409 || response.data.existe) {
      // ⚠️ Promo déjà existante
      this.$swal.fire({
        icon: "warning",
        title: "Promotion existante",
        text: response.data.existe || "Une promotion est déjà active sur cette période.",
      });
    } else {
      throw new Error("Erreur inattendue lors de l’enregistrement.");
    }
  } catch (error) {
    // 5️⃣ Gestion des erreurs
    console.error("Erreur :", error);
    this.$swal.fire({
      icon: "error",
      title: "Erreur serveur",
      text: error.response?.data?.message || error.message || "Impossible d’enregistrer la promotion.",
    });
  }
},


statutPromo(promo) {
    const maintenant = moment();
    const debut = moment(promo.date_debut);
    const fin = moment(promo.date_fin);

    if (maintenant.isBetween(debut, fin, "day", "[]")) {
      return { label: "En cours", class: "text-success fw-bold" };
    } else if (maintenant.isBefore(debut, "day")) {
      return { label: "À venir", class: "text-info fw-bold" };
    } else {
      return { label: "Terminée", class: "text-secondary fw-bold" };
    }
  },


voirDetails(promo) {
  this.promoSelectionnee = { ...promo };

  // ✅ Si pas de "compagnies", on initialise un tableau vide
  if (!this.promoSelectionnee.compagnies) {
    this.promoSelectionnee.compagnies = [];
  }

  // Si la promo n’a qu’un id_comp, on rattache l’objet compagnie correspondant
  if (promo.id_comp && !promo.compagnie) {
    const comp = this.compagnies.find(c => c.id_comp === promo.id_comp);
    if (comp) this.promoSelectionnee.compagnies = [comp]; // ✅ créer un tableau ici
  }

  this.editMode = false;
  const modal = new bootstrap.Modal(document.getElementById('modalDetailsPromo'));
  modal.show();
}
,


  activerModification() {
    this.editMode = true; // passe en mode édition
  },

async modifierPromo() {
  try {
    if (!this.promoSelectionnee.titre || !this.promoSelectionnee.remise) {
      this.$swal.fire("Formulaire incomplet", "Veuillez remplir tous les champs obligatoires", "warning");
      return;
    }

    // Préparer les données à envoyer
    const promoData = {
      ...this.promoSelectionnee,
      compagnies: this.promoSelectionnee.compagnies.map(c => c.id_comp), // ✅ tableau d'ID
    };

    const response = await this.callapi(
      "put",
      `/modifierpromo/${this.promoSelectionnee.id_prom}`,
      promoData
    );

    if (response.status === 200) {
       this.$swal.fire({
        position: "center",
        icon: "success",
        title: "✅ Modifications enregistrées !",
        showConfirmButton: false,
        timer: 1500,
      });


      const index = this.promotions.findIndex(p => p.id_prom === this.promoSelectionnee.id_prom);
      if (index !== -1) this.promotions.splice(index, 1, { ...this.promoSelectionnee });

      this.editMode = false;
      const modal = bootstrap.Modal.getInstance(document.getElementById('modalDetailsPromo'));
      modal.hide();
    }
  } catch (error) {
    console.error(error);
    this.$swal.fire("Erreur", error.message || "Impossible de modifier la promotion", "error");
  }
},


getNomCompagnie(id_comp) {
  const comp = this.compagnies.find(c => c.id_comp === id_comp);
  return comp ? comp.nom_comp : "Inconnue";
},

  


  },
  mounted() {
    this.chargerPromotions();
    this.affichercompagnie();
  },
};
</script>



<style>
.modal-content {
  animation: fadeInUp 0.3s ease;
  border-radius: 1rem !important;
}

.bg-gradient-success {
  background: linear-gradient(90deg, #16a085, #27ae60);
}

.list-group-item {
  border: none !important;
  background-color: transparent !important;
  padding: 0.75rem 0;
}

.form-control,
.form-select {
  border-radius: 0.5rem;
}

@keyframes fadeInUp {
  from {
    transform: translateY(20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}
</style>