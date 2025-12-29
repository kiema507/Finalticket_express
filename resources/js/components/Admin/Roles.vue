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
                <h2 class="fw-bold mb-0">Page Role</h2>
                <p class="text-muted mb-0">Gérez vos roles ou droit en toute quiétude</p>
            </div>
            <button class="btn btn-lg btn-success shadow" data-bs-toggle="modal" data-bs-target="#modalNouveauRole">
            <i class="fas fa-plus"></i> Nouveau
            </button>
            </div>
              <!-- 🟦 ESPACE (entre header et la carte) -->
  <div class="mb-3"></div>
        <div v-if="roles.length > 0">
<div class="card">
  <div class="card-body d-flex justify-content-between align-items-center" @click="toggleListe" style="cursor: pointer;">
    <h4 class="mb-0 textes fw-bold d-flex align-items-center">
      <i class="fas fa-history me-2"></i> Liste des Roles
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
                  <h3 class="mb-0">Historique des roles</h3>
                </div>
                <div class="card-body ">
                  <div class="table-responsive">
                    <table class="table table-hover mb-0 table-bordered text-center align-middle" id="dataTable">
                      <thead class="table-success  bg-success">
                        <tr>
                            <th style="min-width: 80px;">Ordre</th>
                            <th style="min-width: 120px;">Droit</th>
                            <th style="min-width: 100px;">Création</th>
                            <th style="min-width: 150px;">Modification</th>
                            <th style="min-width: 120px;">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(rol, index) in roles" :key="rol.id_role">
                          <td>{{ index+1 }}</td>
                          <td>{{ rol.role}}</td>
                          <td class="d-none d-md-table-cell">{{ moment(rol.created_at).format('DD/MM/YYYY à HH:mm:ss') }}</td>
                           <td>  {{ moment(rol.updated_at).format('DD/MM/YYYY à HH:mm:ss') }}</td>
                          <td>
                            
                            <button class="btn btn-sm btn-outline-info me-4" title="Voir" @click="voirDetails(rol)">
                              <i class="fas fa-eye"></i>
                            </button>
                          </td>
                        </tr>
                        <!-- Lignes dynamiques générées -->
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
        <h5 class="modal-title" id="modalNouveauRoleLabel">Créer un nouveau rôle</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body">
        <!-- Ton formulaire ou contenu ici -->
        <form>
          <div class="mb-3">
            <label>Role de l'utilisateur <span class="text-danger">*</span></label>
            <multiselect  v-model="ajouterrole.role" :options="['Administrateur','Utilisateur','Essai','Nouveau','OK']"  :searchable="true" :close-on-select="true" :show-labels="true" @blur="v$.ajouterrole.role.$touch()" placeholder="Choisissez le rôle ici" class="mb-3"/>
             <div v-if="this.v$.ajouterrole.role.$error">
                <span v-if="this.v$.ajouterrole.role.required.$invalid" class="text-danger">Ce Champ est Obligatoire</span>
             </div>
          </div>
          <!-- Ajoute d'autres champs si nécessaire -->
        </form>
      </div>
      
      <!-- Footer -->
      <div class="modal-footer bg-success text-white">
        <button type="button" class="btn btn-lg btn-danger" data-bs-dismiss="modal"> <i class="fas fa-times"></i> Fermer</button>
        <button type="button" class="btn btn-lg btn-primary" @click="enregistrerrole"><i class="fas fa-download"></i> Enregistrer</button>
      </div>
      
    </div>
  </div>
</div>


  <!-- Modal stylée -->
<div class="modal fade" id="modalrole" tabindex="-1" aria-labelledby="modalHistoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalHistoLabel"><i class="fas fa-info-circle me-2"></i>Détails du droit</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body" v-if="histoSelectionne">
        <ul class="list-group list-group-flush fs-6">
         
         
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-file-alt me-2 text-primary"></i>Droit :</strong>
            <span style="max-width: 65%; word-break: break-word;">{{ histoSelectionne.role }}</span>
          </li>
        
          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-calendar-alt me-2 text-info"></i>Date Enregistrement :</strong>
            <span>{{ moment(histoSelectionne.created_at).format('DD/MM/YYYY à HH:mm:ss') }}</span>
          </li>

          <li class="list-group-item d-flex justify-content-between">
            <strong><i class="fas fa-calendar-alt me-2 text-info"></i>Date Modification :</strong>
            <span>{{ moment(histoSelectionne.updated_at).format('DD/MM/YYYY à HH:mm:ss') }}</span>
          </li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger btn-lg" data-bs-dismiss="modal">Fermer</button>
        <button type="button" class="btn btn-outline-primary btn-lg" @click="exportPDF"><i class="fas fa-file-pdf me-1"></i> Imprimer</button>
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
import {required}   from '@vuelidate/validators';
import useVuelidate from '@vuelidate/core';
import moment from 'moment';
import { jsPDF } from 'jspdf'
import { autoTable } from 'jspdf-autotable';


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
      ajouterrole: {
        role:''
      },
      roles:[],
      moment:moment,
      msg:false,
      listeVisible: true,
      histoSelectionne: null, 
    }
  },
  validations(){
    return{
      ajouterrole:{
        role:{required}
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
async enregistrerrole() {
  // Valider le champ
  this.v$.ajouterrole.role.$validate();
  if (this.v$.ajouterrole.role.$error) {
    return;
  }

  const response = await this.callapi('post', '/insererrole', this.ajouterrole);
  if (response.status === 200) {
    if (response.data.existe) {
      this.msg = response.data.existe;
      this.$swal.fire(this.msg, "Cliquer sur OK pour fermer", "warning");
    } else {
      // Masquer la modal
      window.$("#modalNouveauRole").modal('hide');

      // Notification
      this.$swal.fire({
        position: 'center',
        icon: 'success',
        title: response.data.message,
        showConfirmButton: false,
        timer: 1000
      });
      // Rafraîchir la liste des rôles
      await this.afficherroles();  // Assurez-vous que ça recharge depuis l'API
      // Vider le formulaire
      this.viderformulaire(this.ajouterrole);

    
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
    voirDetails(rol) {
    this.histoSelectionne = rol;
    const modal = new bootstrap.Modal(document.getElementById('modalrole'));
    modal.show();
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
