<template>
  <Navbarcli/>

  <section class="container py-5 legal-page">
    <!-- Choix langue -->
    <div class="d-flex justify-content-end mb-3">
      <button
        class="btn btn-sm btn-outline-success me-2"
        :class="{ active: lang === 'fr' }"
        @click="lang = 'fr'"
      >
        FR
      </button>
      <button
        class="btn btn-sm btn-outline-success"
        :class="{ active: lang === 'en' }"
        @click="lang = 'en'"
      >
        EN
      </button>
    </div>

    <!-- Titre -->
    <div class="mb-5 text-center">
      <h1 class="fw-bold">{{ content.title }}</h1>
      <p class="text-muted mt-3" v-html="content.intro"></p>
      <hr class="w-25 mx-auto">
    </div>

    <!-- Sommaire -->
    <div class="legal-toc mb-5">
      <h5 class="mb-3">{{ content.toc }}</h5>
      <ul>
        <li v-for="(section, index) in content.sections" :key="index">
          <a href="#" @click.prevent="scrollToSection(index)">
            {{ index + 1 }}. {{ section.title }}
          </a>
        </li>
      </ul>
    </div>

    <!-- Sections -->
    <div
      class="legal-card"
      v-for="(section, index) in content.sections"
      :key="index"
      :id="'section-' + index"
    >
      <div class="legal-card-header">
        <span class="legal-number">{{ index + 1 }}</span>
        <h2>{{ section.title }}</h2>
      </div>
      <div class="legal-card-body" v-html="section.content"></div>
    </div>

    <p class="text-muted small text-end mt-4">{{ content.updated }}</p>
  </section>

  <Footercli/>
</template>

<script>
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';

export default {
  name: 'ConditionsGenerales',
  components: { Navbarcli, Footercli },
  data() {
    return {
      lang: 'fr',
      texts: {
        fr: {
          title: 'Conditions Générales d’Utilisation',
          intro: `Les présentes conditions générales définissent les règles d’utilisation des services proposés par <strong>TICKET EXPRESS</strong>. Toute utilisation de nos services implique l’acceptation pleine et entière de ces conditions.`,
          toc: 'Sommaire',
          updated: 'Dernière mise à jour : Juin 2025',
          sections: [
            { title: 'Présentation de l’entreprise', content: `<p><strong>TICKET EXPRESS</strong> est un groupe pluridisciplinaire basé au Burkina Faso, réunissant des ingénieurs informatiques, des économistes et des communicants. Nous développons une plateforme de réservation et de billetterie en ligne adaptée aux besoins du marché local et régional.</p>`},
            { title: 'Accès aux services', content: `<p>Les services sont accessibles via le site, l’application mobile ou tout autre canal fourni par l’entreprise. Certains services peuvent nécessiter un compte utilisateur.</p>` },
            { title: 'Réservation et billetterie', content: `<p>Les réservations peuvent être effectuées en ligne ou physiquement. Une fois la réservation confirmée et le paiement effectué, le billet est valide et personnel.</p>` },
            { title: 'Paiement', content: `<p>Les paiements peuvent être réalisés par les moyens proposés (espèces, mobile money, etc.). Toute transaction confirmée est réputée acceptée par le client.</p>` },
            { title: 'Obligations du client', content: `<p>Le client s’engage à fournir des informations exactes, respecter les horaires et suivre les règles de sécurité durant le voyage.</p>` },
            { title: 'Responsabilités', content: `<p><strong>TICKET EXPRESS</strong> s’efforce de fournir des services fiables. Elle ne pourra être tenue responsable des retards ou annulations dus à des circonstances indépendantes de sa volonté.</p>` },
            { title: 'Annulation et remboursement', content: `<p>Les conditions d’annulation et de remboursement varient selon le type de billet et sont précisées lors de la réservation.</p>` },
            { title: 'Données personnelles', content: `<p>Les données collectées sont utilisées uniquement pour gérer les réservations et améliorer les services, conformément à la loi.</p>` },
            { title: 'Modification des conditions', content: `<p><strong>TICKET EXPRESS</strong> se réserve le droit de modifier ces conditions à tout moment. Les nouvelles versions sont applicables dès leur mise en ligne.</p>` },
            { title: 'Droit applicable', content: `<p>Ces conditions sont régies par les lois en vigueur au Burkina Faso.</p>` }
          ]
        },
        en: {
          title: 'Terms of Use',
          intro: `These terms of use define the rules for using the services provided by <strong>TICKET EXPRESS</strong>. Any use of our services implies full acceptance of these terms.`,
          toc: 'Table of Contents',
          updated: 'Last updated: June 2025',
          sections: [
            { title: 'Company Overview',content: `<p><strong>TICKET EXPRESS</strong> is a multidisciplinary group based in Burkina Faso, bringing together software engineers, economists, and communication specialists. We develop an online booking and ticketing platform tailored to the needs of the local and regional markets.</p>`},
            { title: 'Access to Services', content: `<p>Services are accessible via the website, mobile app, or any other channel provided by the company. Some services may require a user account.</p>` },
            { title: 'Booking and Ticketing', content: `<p>Bookings can be made online or physically. Once confirmed and paid, tickets are valid and personal.</p>` },
            { title: 'Payment', content: `<p>Payments can be made through available methods (cash, mobile money, etc.). Any confirmed transaction is considered accepted by the client.</p>` },
            { title: 'Client Obligations', content: `<p>Clients must provide accurate information, respect schedules, and follow safety rules during travel.</p>` },
            { title: 'Liabilities', content: `<p><strong>TICKET EXPRESS</strong> strives to provide reliable services. It cannot be held responsible for delays or cancellations due to circumstances beyond its control.</p>` },
            { title: 'Cancellation and Refund', content: `<p>Cancellation and refund policies vary depending on the ticket type and are provided at the time of booking.</p>` },
            { title: 'Personal Data', content: `<p>Collected data is used only for booking management and service improvement, in accordance with the law.</p>` },
            { title: 'Changes to Terms', content: `<p><strong>TICKET EXPRESS</strong> reserves the right to modify these terms at any time. Updated versions apply immediately upon posting.</p>` },
            { title: 'Governing Law', content: `<p>These terms are governed by the laws of Burkina Faso.</p>` }
          ]
        }
      }
    };
  },
  computed: {
    content() {
      return this.texts[this.lang];
    }
  },
  methods: {
    scrollToSection(index) {
      const element = document.getElementById(`section-${index}`);
      if (element) element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }
};
</script>

<style>
button.active {
  background: #28a745;
  color: #fff;
}
.legal-toc {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 10px;
  border-left: 4px solid #28a745;
  max-width: 600px;
  margin: 0 auto;
}
.legal-toc h5 {
  color: #28a745;
  font-weight: 600;
}
.legal-toc ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.legal-toc li {
  margin-bottom: 8px;
}
.legal-toc a {
  text-decoration: none;
  color: #333;
  font-size: 0.95rem;
  transition: color 0.2s;
}
.legal-toc a:hover {
  color: #28a745;
  text-decoration: underline;
}
.legal-card {
  background: #fff;
  border-radius: 12px;
  padding: 25px;
  margin-bottom: 25px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}
.legal-card-header {
  display: flex;
  align-items: center;
  margin-bottom: 15px;
}
.legal-number {
  background: #28a745;
  color: #fff;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
  margin-right: 15px;
}
.legal-card h2 {
  font-size: 1.15rem;
  margin: 0;
  color: #28a745;
}
.legal-card-body p,
.legal-card-body li {
  font-size: 0.95rem;
  line-height: 1.7;
  color: #333;
}
.legal-card-body ul {
  padding-left: 20px;
}
</style>
