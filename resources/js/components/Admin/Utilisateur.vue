<template>
  <div class="container-fluid">
    <div class="row flex-nowrap">
      <!-- Sidebar (desktop) -->
       <Navbaradm/>
      <!-- Main content -->
      <div class="col p-0">
        <!-- Header -->
       <Headeradm/>
        <!-- Dashboard content -->
        <div class="p-4">
          <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-0">Page Utilisateur</h2>
                <p class="text-muted mb-0">Gérez vos utilisateurs en toute quiétude</p>
            </div>
            <button class="btn btn-lg btn-success shadow" data-bs-toggle="modal" data-bs-target="#modalNouveauRole">
            <i class="fas fa-plus"></i> Nouveau
            </button>
            </div>
              <!-- 🟦 ESPACE (entre header et la carte) -->
  <div class="mb-3"></div>
        <div v-if="utilisateurs.length > 0">
<div class="card">
  <div class="card-body d-flex justify-content-between align-items-center" @click="toggleListe" style="cursor: pointer;">
    <h4 class="mb-0 textes fw-bold d-flex align-items-center">
      <i class="fas fa-history me-2"></i> Liste des Utilisateurs
    </h4>
    <div class="d-flex align-items-center gap-3">
      <button v-if="listeVisible" class="btn btn-outline-success btn-sm" @click.stop="imprimer">
        <i class="fas fa-print me-1"></i> Imprimer
      </button>
      <i :class="['fas', listeVisible ? 'fa-chevron-down' : 'fa-chevron-right', 'text-muted']"></i>
    </div>
  </div>
</div>


          <div v-if="listeVisible" class="row g-3 mt-3">
            <div class="col-12">
              <div class="card shadow mb-4">
                <div class="card-header bg-success text-white d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                  <h3 class="mb-0">Historique des utilisateurs</h3>
                </div>
                <div class="card-body ">
                  <div class="table-responsive">
<table
  class="table table-hover table-bordered text-center align-middle table-responsive-sm shadow-sm"
  id="dataTable"
>
  <thead class="table-success">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nom & Prénom</th>
      <th scope="col" class="d-none d-md-table-cell">Téléphone</th>
      <th scope="col">Email</th>
      <th scope="col">Rôle</th>
      <th scope="col">Compte</th>
      <th scope="col">Détail</th>
      <th scope="col">Réinitialiser</th>
    </tr>
  </thead>

  <tbody>
    <tr v-for="(util, index) in utilisateurs" :key="util.id_util">
      <td>{{ index + 1 }}</td>
      <td class="text-start">
        {{ util.nom_util }} {{ util.prenom_util }}
      </td>
      <td class="d-none d-md-table-cell">
        {{ formatPhone(util.tel_util) }}
      </td>
      <td>{{ util.email_util }}</td>
      <td>
        <span :class="['badge', util.role.role === 'Administrateur' ? 'bg-primary' : 'bg-dark']">
          {{ util.role.role }}
        </span>
      </td>
      <td>
        <button
          :class="['btn btn-sm', util.statut_util == 0 ? 'btn-danger' : 'btn-success']"
          @click="activation(util.id_util)"
        >
          {{ util.statut_util == 0 ? 'Désactivé' : 'Activé' }}
        </button>
      </td>
      <td>
        <button
          class="btn btn-sm btn-outline-info"
          title="Voir détails"
          @click="voirDetails(util)"
        >
          <i class="fas fa-eye"></i>
        </button>
      </td>
      <td>
        <button
          class="btn btn-sm btn-warning rounded-circle"
          title="Réinitialiser"
          @click="renitialiser(util.id_util)"
        >
          <i class="fas fa-sync-alt"></i>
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
        <!-- End dashboard -->
      </div>
    </div>
  </div>



  <div class="modal fade" id="modalNouveauRole" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalNouveauRoleLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      
      <!-- Header -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalNouveauRoleLabel">Créer un nouvel utilisateur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body">
        <!-- Ton formulaire ou contenu ici -->
        <form>
         <div class="row">
                     
          <div class="col-6">
            <label class="form-label">Nom</label>
            <input v-model="ajouterutil.nom_util" @blur="v$.ajouterutil.nom_util.$touch()" type="text" class="form-control form-control-lg" placeholder="Nom de l'utilisateur ici">
            <div v-if="this.v$.ajouterutil.nom_util.$error">
                <span v-if="this.v$.ajouterutil.nom_util.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
             </div>
          </div>

         <div class="col-6">
            <label class="form-label">Telephone</label>
            <input @blur="v$.ajouterutil.tel_util.$touch()" v-model="ajouterutil.tel_util" type="text" class="form-control form-control-lg" placeholder="Telephone utilisateur ici">
            <div v-if="this.v$.ajouterutil.tel_util.$error">
                <span v-if="this.v$.ajouterutil.tel_util.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
             </div>
          </div>

          
         <div class="col-6">
            <label class="form-label">Numero Cnib</label>
            <input maxlength="9" @input="forceCNIBFormat" v-model="ajouterutil.num_cnib" type="text" class="form-control form-control-lg" placeholder="cnib utilisateur ici"  @blur="v$.ajouterutil.num_cnib.$touch()">
              <div v-if="v$.ajouterutil.num_cnib.$error" class="text-danger mt-1">
                <div v-if="v$.ajouterutil.num_cnib.required.$invalid">Ce champ est obligatoire.</div>
                <!-- <div v-if="v$.ajouterutil.num_cnib.cnibFormat.$invalid">Format invalide. Exemple : B1234567</div> -->
              </div>
          </div>

          <div class="col-6">
            <label class="form-label">Prenom de l'utilisateur</label>
            <input @blur="v$.ajouterutil.prenom_util.$touch()" v-model="ajouterutil.prenom_util" type="text" class="form-control form-control-lg" placeholder="Prenom de l'utilisateur ici" />
             <div v-if="this.v$.ajouterutil.prenom_util.$error">
                <span v-if="this.v$.ajouterutil.prenom_util.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
             </div>
          </div>

          <div class="col-6">
            <label class="form-label">Email utilisateur </label>
            <input v-model="ajouterutil.email_util" type="text" @blur="v$.ajouterutil.email_util.$touch()" class="form-control form-control-lg" placeholder="Email de l'utilisateur ici">
            <div v-if="this.v$.ajouterutil.email_util.$error">
                <span v-if="this.v$.ajouterutil.email_util.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
                <span v-if="this.v$.ajouterutil.email_util.email.$invalid" class="text-danger">Ce Champ est invalide</span>
             </div>
          </div>

          <div class="col-6">
            <label class="form-label">Role de l'utilisateur</label>
            <multiselect @blur="v$.ajouterutil.id_role.$touch()" v-model="ajouterutil.id_role"  :options="roles.map(role=> role.id_role)" :custom-label="opt => roles.find(x =>x.id_role == opt).role" :searchable="true" :close-on-select="true" :show-labels="true" placeholder="Selectionner le role ici" aria-label="pick a value"></multiselect>
             <div v-if="this.v$.ajouterutil.id_role.$error">
                <span v-if="this.v$.ajouterutil.id_role.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
             </div>
          </div>


         </div>
          <!-- Ajoute d'autres champs si nécessaire -->
        </form>
      </div>
      
      <!-- Footer -->
      <div class="modal-footer bg-success text-white">
        <button type="button" class="btn btn-lg btn-danger" data-bs-dismiss="modal"> <i class="fas fa-times"></i> Fermer</button>
        <button type="button" class="btn btn-lg btn-primary" @click="enregistrerutil"> <i class="fas fa-download"></i> Enregistrer</button>
      </div>
      
    </div>
  </div>
</div>


  <!-- Modal stylée -->
<!-- Modal stylée -->
<div class="modal fade" id="modalrole" tabindex="-1" aria-labelledby="modalHistoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">
      
      <!-- Header -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalHistoLabel">
          <i class="fas fa-info-circle me-2"></i>Détails de l'utilisateur
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body" v-if="histoSelectionne">
        <ul class="list-group list-group-flush fs-6">

          <!-- Nom et prénom -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-user me-2 text-primary"></i>Nom & Prénom :</strong>
            <span>{{ histoSelectionne.nom_util }} {{ histoSelectionne.prenom_util }}</span>
          </li>

          <!-- Téléphone -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-phone me-2 text-success"></i>Téléphone :</strong>
            <span>{{ formatPhones(histoSelectionne.tel_util) }}</span>
          </li>

          <!-- Carte Cnib -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-id-card me-2 text-success"></i>CNIB :</strong>
            <span>{{ histoSelectionne.num_cnib }}</span>
          </li>

          <!-- Email -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-envelope me-2 text-warning"></i>Email :</strong>
            <span style="max-width: 65%; word-break: break-word;">{{ histoSelectionne.email_util }}</span>
          </li>

          <!-- Rôle -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i :class="['fas', 'fa-user-shield', 'me-2', histoSelectionne.role.role === 'Administrateur' ? 'text-success' : 'text-danger']"></i>Rôle :</strong>
            <span>
              <span :class="['badge', histoSelectionne.role.role === 'Administrateur' ? 'bg-primary' : 'bg-dark']">
                {{ histoSelectionne.role.role }}
              </span>
            </span>
          </li>

<li class="list-group-item d-flex justify-content-between">
  <strong>
    <i :class="['fas', 'fa-user-shield', 'me-2', histoSelectionne.statut_util === 1 ? 'text-success' : 'text-danger']"></i>
    Compte :
  </strong>
  <span>
    <span :class="['badge', histoSelectionne.statut_util === 1 ? 'bg-success' : 'bg-danger']">
      {{ histoSelectionne.statut_util === 1 ? 'Activé' : 'Désactivé' }}
    </span>
  </span>
</li>

          <!-- Date Enregistrement -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-calendar-plus me-2 text-info"></i>Créé le :</strong>
            <span>{{ moment(histoSelectionne.created_at).format('DD/MM/YYYY à HH:mm:ss') }}</span>
          </li>

          <!-- Date Modification -->
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-calendar-alt me-2 text-info"></i>Modifié le :</strong>
            <span>{{ moment(histoSelectionne.updated_at).format('DD/MM/YYYY à HH:mm:ss') }}</span>
          </li>
        </ul>
      </div>

      <!-- Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger btn-lg" data-bs-dismiss="modal">
          Fermer
        </button>
        <button type="button" class="btn btn-outline-primary btn-lg" @click="exportPDF">
          <i class="fas fa-file-pdf me-1"></i> Imprimer
        </button>
      </div>

    </div>
  </div>
</div>


</template>


<script>
import $ from 'jquery';
import Navbaradm from './Templateadm/Navbaradm.vue';
import Headeradm from './Templateadm/Headeradm.vue';
import { Chart, registerables } from 'chart.js';
import Multiselect from 'vue-multiselect';
import {email, required,helpers }   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import moment from 'moment';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';
const cnibFormat = helpers.regex('cnibFormat', /^B\d{8}$/);


Chart.register(...registerables)

export default {
  name: 'Dashboard', // tu peux changer le nom
  components:{
    Navbaradm,
    Headeradm,
    Multiselect 
  },
  setup(){
    return{v$: useVuelidate()}
  },
   data() {
    return {
      ajouterutil: {
        id_role:'',
        nom_util:'',
        prenom_util:'',
        tel_util:'',
        email_util:'',
        num_cnib:'',
      },
      roles: [],
      utilisateurs:[],
      moment:moment,
      msg:false,
      listeVisible: true,
      histoSelectionne: null, 
    }
  },
  validations(){
    return{
        ajouterutil:{
            id_role:{required},
            nom_util:{required},
            prenom_util:{required},
            tel_util:{required},
            email_util:{required,email},
            num_cnib:{ required}
        }
    }
  },
  methods:{
    tables(){
     this.$nextTick(()=>{$("#dataTable").DataTable();})
    },
    viderformulaire(object){
     Object.keys(object).forEach(function(key,index){object[key]=''})
    },
    toggleListe() {
      this.listeVisible = !this.listeVisible;
    },
    async afficherutilisateur(){
     const response = await this.callapi('get', '/listerutilisateurs');
      if (response.status === 200) {
        this.utilisateurs = response.data;
        this.tables();
      } 
      else {
            this.$swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Impossible de charger la liste des utilisateurs.'
            });
        }
    },

  forceCNIBFormat(e) {
  let val = e.target.value.toUpperCase();

  // Supprimer tout sauf chiffres
  let digits = val.replace(/[^0-9]/g, '').slice(0, 8); // ✅ Limite à 8 chiffres

  // Toujours préfixer par 'B'
  this.ajouterutil.num_cnib = 'B' + digits;
},

      formatPhone(number) {
      if (!number) return '';
      // Supprimer les espaces et autres caractères non numériques
      const cleaned = number.toString().replace(/\D/g, '');

      // S’assurer qu’on a bien 8 chiffres pour le numéro local
      if (cleaned.length === 8) {
        return '+226 ' + cleaned.replace(/(\d{2})(?=\d)/g, '$1 ').trim();
      }

      // Sinon, on retourne tel quel
      return number;
    
  },

   formatPhones(number) {
    if (!number) return '';
    const cleaned = number.toString().replace(/\D/g, '');
    if (cleaned.length === 8) {
      return '+226 ' + cleaned.replace(/(\d{2})(?=\d)/g, '$1 ').trim();
    }
    return number;
  },

async enregistrerutil() {
  // Valider le champ
  this.v$.ajouterutil.$validate();
  if (this.v$.ajouterutil.$error) {
    return;
  }



  const response = await this.callapi('post', '/insererutil', this.ajouterutil);
  if (response.status === 200) {
    if (response.data.existe) {
      this.msg = response.data.existe;
      this.$swal.fire(this.msg, "Cliquer sur OK pour fermer", "warning");
    } else {
      window.$("#modalNouveauRole").modal('hide');
      this.$swal.fire({
        position: 'center',
        icon: 'success',
        title: response.data.message,
        showConfirmButton: false,
        timer: 1000
      });
      this.viderformulaire(this.ajouterutil);
      this.afficherutilisateur();
    }
  } else {
    this.$swal.fire({
      position: 'center',
      icon: 'error',
      title: 'Enregistrement non effectué',
      showConfirmButton: false,
      timer: 2000
    });
    window.$("#modalNouveauRole").modal('hide');
  }
}
,

    async afficherroles(){
     const response = await this.callapi('get', '/listerroles');
      if (response.status === 200) {
        this.roles = response.data;
        this.tables();
      } 
      else {
            this.$swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Impossible de charger les types de cultures.'
            });
        }
    },
    voirDetails(role) {
    this.histoSelectionne = role;
    const modal = new bootstrap.Modal(document.getElementById('modalrole'));
    modal.show();
    },

     async activation(id_util) {
            try {
                const response = await this.callapi('put', `/activicompte/${id_util}`);
                
                if (response.status === 200) {
                    this.utilisateurs = response.data.utilisateurs;
                   
                  this.$swal.fire({
                  position: 'center',
                  icon: response.data.status,
                  title: response.data.message,
                  showConfirmButton: false,
                  timer: 2000
                });
                } else {
                    throw new Error('Réponse non attendue');
                }

            } catch (error) {
                console.error(error);
                this.$swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Échec de l\'opération',
                    text: 'Veuillez réessayer plus tard.',
                    showConfirmButton: false,
                    timer: 2500
                });
            }
        }
,


async renitialiser(id_util) {
    const confirmation = await this.$swal.fire({
        title: 'Voulez-vous vraiment réinitialiser ?',
        text: 'Cliquez sur "Valider" pour confirmer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#75d630',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Valider',
        cancelButtonText: 'Annuler',
        reverseButtons: true
    });

    if (!confirmation.isConfirmed) return;

    try {
        await this.callapi('put', `/renitialiserutil/${id_util}`);
        await this.$swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Réinitialisation effectuée avec succès',
            showConfirmButton: false,
            timer: 1500
        });
        this.afficherutilisateur(); // rafraîchir la liste après succès
    } catch (error) {
        console.error('Erreur lors de la réinitialisation :', error);
        this.$swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Une erreur est survenue lors de la réinitialisation.',
        });
    }
},

async exportPDF() {
  const { jsPDF } = await import('jspdf');
  const autoTable = (await import('jspdf-autotable')).default;

  const doc = new jsPDF();

  // ------------ Logo ------------

  // Charger le logo
  const image = new Image();
  image.src = '/bootstrap/img/logo.jpg';
  await new Promise((resolve, reject) => {
    image.onload = resolve;
    image.onerror = reject;
  });

  // Coordonnées et taille du logo
  const logoX = 10;
  const logoY = 5;
  const logoW = 30;
  const logoH = 12;

  // Ajouter le logo
  doc.addImage(image, logoX, logoY, logoW, logoH);

  // ------------ Texte à droite du logo ------------

  const pageWidth = doc.internal.pageSize.getWidth();
  const marginRight = 10;

  // Position verticale de départ pour le premier texte
  const marginAfterLogo = 5;  // marge après le bas du logo
  const textStartY = logoY + logoH + marginAfterLogo;

  // Texte “Burkina Faso”
  doc.setFontSize(14);
  doc.setFont('custom', 'bold');  // Assure-toi que la fonte “custom” est bien ajoutée/chargée
  const text1 = "Burkina Faso";
  const text1Width = doc.getTextWidth(text1);
  const x1 = pageWidth - marginRight - text1Width;
  doc.text(text1, x1, textStartY);

  // Texte slogan juste en dessous
  doc.setFontSize(10);
  doc.setFont('custom', 'normal');
  const text2 = "La patrie ou la mort, nous vaincrons";
  const text2Width = doc.getTextWidth(text2);
  const x2 = pageWidth - marginRight - text2Width;
  const text2Y = textStartY + 4;  // ajustement vertical
  doc.text(text2, x2, text2Y);

  // ------------ En‑tête principale ------------

  // Définir une nouvelle marge verticale avant les lignes, titres, etc.
  const headerMarginTop = text2Y + 4;  // un peu de marge supplémentaire
  const lineColor = [200, 200, 200];   // couleur des lignes
  const lineWidth = 1;

  doc.setLineWidth(lineWidth);
  doc.setDrawColor(...lineColor);

  // Définir la largeur utilisable
  const leftMargin = 10;
  const rightMargin = 10;
  const usableWidth = pageWidth - leftMargin - rightMargin;

  // Lignes horizontales / verticales de l’en‑tête selon ta mise en page
  // Voici des exemples, tu peux ajuster les Y

  const lineTopY = headerMarginTop;
  const lineBottomY = lineTopY + 25;  // hauteur de l’en‑tête, à ajuster selon ton contenu

  // Ligne horizontale supérieure
  doc.line(leftMargin, lineTopY, pageWidth - rightMargin, lineTopY);

  // Ligne horizontale inférieure de l’en‑tête
  doc.line(leftMargin, lineBottomY, pageWidth - rightMargin, lineBottomY);

  // Lignes verticales gauche et droite de l’en‑tête
  doc.line(leftMargin, lineTopY, leftMargin, lineBottomY);
  doc.line(pageWidth - rightMargin, lineTopY, pageWidth - rightMargin, lineBottomY);

  // Texte de l’en‑tête à l’intérieur de ce cadre
  // Exemple :

  // “TICKET EXPRESS”
  doc.setFontSize(12);
  doc.setFont('custom', 'bold');
  doc.text("TICKET EXPRESS", leftMargin + 3, lineTopY + 7);

  doc.setFont('custom', 'normal');
  doc.text("Couper un ticket sans deplacement", leftMargin + 3, lineTopY + 13);
  doc.text("Moyens sur", leftMargin + 3, lineTopY + 19);

  doc.text("Vos soucis, nous en faisons notre metier", leftMargin + usableWidth / 2, lineTopY + 7);
  doc.text("Marché de Gounghin(Ouagadougou, secteur Nº:08)", leftMargin + usableWidth / 2, lineTopY + 13);
  doc.text("Tel:(+00226) 72 21 09 09 / 76 61 15 00-BF", leftMargin + usableWidth / 2, lineTopY + 19);

  // Titre principal après l’en‑tête
  const titleY = lineBottomY + 10;
  doc.setFontSize(15);
  // Si “Newsreader” est une fonte personnalisée, vérifie qu’elle est bien chargée
  doc.setFont('Newsreader', 'bold');
  doc.text("Liste de role des utilisateurs", (pageWidth / 2), titleY, { align: 'center' });

  // ------------ Le tableau ------------

  const role = this.histoSelectionne;

  const tableStartY = titleY + 8;  // ajuste selon espace souhaité

  autoTable(doc, {
    startY: tableStartY,
    head: [['Champ', 'Valeur']],
    body: [
      ['Droits', role.role],
      ['Date Enregistrement', this.moment(role.created_at).format('DD/MM/YYYY à HH:mm:ss')],
      ['Date Modification', this.moment(role.updated_at).format('DD/MM/YYYY à HH:mm:ss')],
    ],
    theme: 'grid',

    styles: {
      font: "helvetica",
      fontSize: 11,
      halign: 'left',
      cellPadding: 3,
      lineColor: [220, 220, 220],
      lineWidth: 0.5,
    },
    headStyles: {
      fillColor: [41, 128, 185],
      textColor: 255,
      fontStyle: 'bold',
      fontSize: 12,
      font: 'helvetica',
      halign: 'center',
    },
    bodyStyles: {
      fillColor: [245, 245, 245],
      textColor: 50,
    },
    alternateRowStyles: {
      fillColor: [255, 255, 255],
    },
    columnStyles: {
      0: { cellWidth: 50, halign: 'right' },
      1: { cellWidth: 'auto', halign: 'left' },
    },
    margin: { left: leftMargin, right: rightMargin }
  });

  // ------------ Pied de page (numérotation) ------------

  const pageCount = doc.getNumberOfPages();
  for (let i = 1; i <= pageCount; i++) {
    doc.setPage(i);
    doc.setFontSize(10);
    doc.setTextColor(150);
    const footerText = `Page ${i} / ${pageCount}`;
    doc.text(
      footerText,
      pageWidth - rightMargin, 
      doc.internal.pageSize.getHeight() - 10,
      { align: 'right' }
    );
  }

  // Enregistrer le PDF
  doc.save(`droit_${role.id_role}.pdf`);
},

 async imprimer(){
        const response = await this.callapi('get','/listerroles');
        if(response.status==200){
            this.roles=response.data;
            if (!this.roles || this.roles.length === 0) {
            this.$swal.fire({
                icon: 'warning',
                title: 'Aucun droit à imprimer',
                text: 'La liste des droits est vide.',
                });
                return;
            }
            const doc = new jsPDF();
            var image = new Image()
            image.src = '/bootstrap/img/logo.jpg';
            await new Promise((resolve, reject) => {
                image.onload = resolve;
                image.onerror = reject;
            });

  // Coordonnées et taille du logo
  const logoX = 10;
  const logoY = 5;
  const logoW = 30;
  const logoH = 12;

  // Ajouter le logo
  doc.addImage(image, logoX, logoY, logoW, logoH);

  // ------------ Texte à droite du logo ------------

  const pageWidth = doc.internal.pageSize.getWidth();
  const marginRight = 10;

  // Position verticale de départ pour le premier texte
  const marginAfterLogo = 5;  // marge après le bas du logo
  const textStartY = logoY + logoH + marginAfterLogo;

  // Texte “Burkina Faso”
  doc.setFontSize(14);
  doc.setFont('custom', 'bold');  // Assure-toi que la fonte “custom” est bien ajoutée/chargée
  const text1 = "Burkina Faso";
  const text1Width = doc.getTextWidth(text1);
  const x1 = pageWidth - marginRight - text1Width;
  doc.text(text1, x1, textStartY);

  // Texte slogan juste en dessous
  doc.setFontSize(10);
  doc.setFont('custom', 'normal');
  const text2 = "La patrie ou la mort, nous vaincrons";
  const text2Width = doc.getTextWidth(text2);
  const x2 = pageWidth - marginRight - text2Width;
  const text2Y = textStartY + 4;  // ajustement vertical
  doc.text(text2, x2, text2Y);

  // ------------ En‑tête principale ------------

  // Définir une nouvelle marge verticale avant les lignes, titres, etc.
  const headerMarginTop = text2Y + 4;  // un peu de marge supplémentaire
  const lineColor = [200, 200, 200];   // couleur des lignes
  const lineWidth = 1;

  doc.setLineWidth(lineWidth);
  doc.setDrawColor(...lineColor);

  // Définir la largeur utilisable
  const leftMargin = 10;
  const rightMargin = 10;
  const usableWidth = pageWidth - leftMargin - rightMargin;

  // Lignes horizontales / verticales de l’en‑tête selon ta mise en page
  // Voici des exemples, tu peux ajuster les Y

  const lineTopY = headerMarginTop;
  const lineBottomY = lineTopY + 25;  // hauteur de l’en‑tête, à ajuster selon ton contenu

  // Ligne horizontale supérieure
  doc.line(leftMargin, lineTopY, pageWidth - rightMargin, lineTopY);

  // Ligne horizontale inférieure de l’en‑tête
  doc.line(leftMargin, lineBottomY, pageWidth - rightMargin, lineBottomY);

  // Lignes verticales gauche et droite de l’en‑tête
  doc.line(leftMargin, lineTopY, leftMargin, lineBottomY);
  doc.line(pageWidth - rightMargin, lineTopY, pageWidth - rightMargin, lineBottomY);

  // Texte de l’en‑tête à l’intérieur de ce cadre
  // Exemple :

  // “TICKET EXPRESS”
  doc.setFontSize(12);
  doc.setFont('custom', 'bold');
  doc.text("TICKET EXPRESS", leftMargin + 3, lineTopY + 7);

  doc.setFont('custom', 'normal');
  doc.text("Couper un ticket sans deplacement", leftMargin + 3, lineTopY + 13);
  doc.text("Moyens sur", leftMargin + 3, lineTopY + 19);

  doc.text("Vos soucis, nous en faisons notre metier", leftMargin + usableWidth / 2, lineTopY + 7);
  doc.text("Marché de Gounghin(Ouagadougou, secteur Nº:08)", leftMargin + usableWidth / 2, lineTopY + 13);
  doc.text("Tel:(+00226) 72 21 09 09 / 76 61 15 00-BF", leftMargin + usableWidth / 2, lineTopY + 19);
            doc.setFontSize(15);
            doc.setFont('Newsreader', 'bold')
            doc.text("Liste de role des utilisateurs ",80, 47)
            const itemDetailsHeaders = ['Role','Utilisateur','Date'];
                    
        // Données du tableau
        // const data = this.roles.map((role,index,created_at) => {
        //    // const utilisateurs = role.utilisateurs.map(e => `${e.nom_util}: ${e.prenom_util} FCFA`).join('\n');
        //     // const receptions = an.receptions.map(r => `${r.dest}: ${r.montant_rec} FCFA`).join('\n');
        //     const date = moment(created_at).format("DD/MM/YYYY à HH:mm:ss");
        //     return [index+1,role, date];
        // });

        const data = this.roles.map((item, index) => [
            index + 1,
            item.role,
            moment(item.created_at).format("DD/MM/YYYY à HH:mm:ss"),
            moment(item.updated_at).format("DD/MM/YYYY à HH:mm:ss")
        ]);
                // const columnWidths = [15, 90, 30, 30, 23];
            const headerStyles = {
                    fillColor: [240, 240, 240],
                    textColor: [0],
                    fontFamily: 'Newsreader',
                    fontStyle: 'bold',
            };
            doc.setFont('Newsreader');
            const itemDetailsYStart = 60;
            autoTable(doc,{
                head:[['Ordre', 'Droit', 'Date de création', 'Date de Modification']], // <-- Ajouté 'Ordre'
                body:data,
                theme:"grid",
                startY: itemDetailsYStart,
                  pageBreak: 'auto',
  rowPageBreak: 'auto',
  showHead: 'everyPage',
                headStyles: {
                    fillColor: headerStyles.fillColor,
                    textColor: headerStyles.textColor,
                    fontStyle: headerStyles.fontStyle,
                    fontSize: 12, // Adjust the font size as needed
                    font: 'Newsreader', // Set the font family
                    halign: 'left',
                },
                alternateRowStyles: { fillColor: [255, 255, 255] },
                    bodyStyles: {
                        fontSize: 11, // Adjust the font size for the body
                        font: 'Newsreader', // Set the font family for the body
                        cellPadding: { top: 1, right: 5, bottom: 1, left: 2 }, // Adjust cell padding
                        textColor: [0, 0, 0], // Set text color for the body
                        rowPageBreak: 'avoid', // Avoid row page breaks
                },
                bodyStyles: {
    fontSize: 11,
    font: 'Newsreader',
    cellPadding: { top: 1, right: 5, bottom: 1, left: 2 },
    textColor: [0, 0, 0],
    rowPageBreak: 'auto',
  },
                margin: { top: 10, left: 13 },
            })

            const totalPages = doc.internal.getNumberOfPages();
                for (let i = 1; i <= totalPages; i++) {
                    doc.setLineWidth(1);
                    doc.line(10, 283, 200, 283)
                    doc.setPage(i);
                    doc.setFont('custom', 'bold');
                    doc.setFontSize(10);
                    doc.text(
                        ` ${i}/${totalPages}`,
                        200,290
                    );
                    doc.setFontSize(15);
                    doc.text(
                        "Tout Droit Reservé BC-HOLDINGS BURKINA SARL",
                        13,290
                    );
                }

            doc.save('Droit.pdf');
           
        }
}



  },
  mounted() {
    this.afficherutilisateur();
    this.afficherroles();
  }
}
</script>


<style>
.card-stat {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
  border-radius: 8px;
}

.card-stat:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
}

/* Multiselect style fix */

</style>

<style  src="vue-multiselect/dist/vue-multiselect.css"></style>
