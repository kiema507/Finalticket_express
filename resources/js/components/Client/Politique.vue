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
  name: 'PolitiqueConfidentialite',
  components: { Navbarcli, Footercli },
  data() {
    return {
      lang: 'fr',
      texts: {
        fr: {
          title: 'Politique de confidentialité',
          intro: `La présente politique de confidentialité explique comment <strong>TICKET EXPRESS</strong> collecte, utilise et protège vos données personnelles lors de l’utilisation de notre site web et de notre application mobile.`,
          toc: 'Sommaire',
          updated: 'Dernière mise à jour : Juin 2025',
          sections: [
            {
              title: 'Collecte des données',
              content: `<p>Nous collectons des informations personnelles telles que le nom, le numéro de téléphone, l’adresse e-mail et les informations de réservation lorsque vous utilisez nos services.</p>`
            },
            {
              title: 'Utilisation des données',
              content: `<p>Les données collectées sont utilisées pour :</p>
                        <ul>
                          <li>gérer les réservations et la billetterie</li>
                          <li>améliorer la qualité de nos services</li>
                          <li>communiquer avec les clients</li>
                        </ul>`
            },
            {
              title: 'Partage des données',
              content: `<p>TICKET EXPRESS ne vend ni ne loue vos données personnelles. Elles peuvent être partagées uniquement avec des partenaires impliqués dans la fourniture du service.</p>`
            },
            {
              title: 'Sécurité des données',
              content: `<p>Nous mettons en place des mesures techniques et organisationnelles afin de protéger vos données contre tout accès non autorisé.</p>`
            },
            {
              title: 'Durée de conservation',
              content: `<p>Les données personnelles sont conservées uniquement pendant la durée nécessaire à la fourniture des services ou conformément aux obligations légales.</p>`
            },
            {
              title: 'Droits des utilisateurs',
              content: `<p>Vous disposez d’un droit d’accès, de rectification et de suppression de vos données personnelles, sous réserve des obligations légales.</p>`
            },
            {
              title: 'Cookies et traceurs',
              content: `<p>Notre site peut utiliser des cookies afin d’améliorer l’expérience utilisateur et analyser le trafic.</p>`
            },
            {
              title: 'Modification de la politique',
              content: `<p>TICKET EXPRESS se réserve le droit de modifier la présente politique de confidentialité à tout moment.</p>`
            },
            {
              title: 'Contact',
              content: `<p>Pour toute question relative à cette politique, vous pouvez nous contacter via nos canaux officiels.</p>`
            }
          ]
        },
        en: {
          title: 'Privacy Policy',
          intro: `This privacy policy explains how <strong>TICKET EXPRESS</strong> collects, uses, and protects your personal data when using our website and mobile app.`,
          toc: 'Table of Contents',
          updated: 'Last updated: June 2025',
          sections: [
            {
              title: 'Data Collection',
              content: `<p>We collect personal information such as name, phone number, email, and booking information when you use our services.</p>`
            },
            {
              title: 'Use of Data',
              content: `<p>Collected data is used for:</p>
                        <ul>
                          <li>managing bookings and ticketing</li>
                          <li>improving service quality</li>
                          <li>communicating with customers</li>
                        </ul>`
            },
            {
              title: 'Data Sharing',
              content: `<p>TICKET EXPRESS does not sell or rent your personal data. Data may only be shared with partners involved in service delivery.</p>`
            },
            {
              title: 'Data Security',
              content: `<p>We implement technical and organizational measures to protect your data from unauthorized access.</p>`
            },
            {
              title: 'Retention Period',
              content: `<p>Personal data is retained only for as long as necessary to provide services or as required by law.</p>`
            },
            {
              title: 'User Rights',
              content: `<p>You have the right to access, correct, and delete your personal data, subject to legal obligations.</p>`
            },
            {
              title: 'Cookies and Trackers',
              content: `<p>Our website may use cookies to improve user experience and analyze traffic.</p>`
            },
            {
              title: 'Policy Changes',
              content: `<p>TICKET EXPRESS reserves the right to modify this privacy policy at any time.</p>`
            },
            {
              title: 'Contact',
              content: `<p>For any questions regarding this policy, you can contact us through our official channels.</p>`
            }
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
      if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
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
