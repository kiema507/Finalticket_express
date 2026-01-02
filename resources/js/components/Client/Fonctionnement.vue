<template >
  <div>
      <Navbarcli/>
         <section class="how-it-works">
  <span class="badge">Simple & Rapide</span>

  <h2>Comment ça marche ?</h2>
  <p class="subtitle">
    Réservez votre billet en 4 étapes simples, depuis votre téléphone ou ordinateur.
  </p>

  <div class="steps">

    <div class="step">
      <div class="icon search">🔍</div>
      <span class="step-number">1</span>
      <h4>Recherchez</h4>
      <p>Choisissez votre ville de départ, destination et date de voyage.</p>
    </div>

    <div class="line"></div>

    <div class="step">
      <div class="icon pay">💳</div>
      <span class="step-number">2</span>
      <h4>Payez</h4>
      <p>Payez en ligne via Mobile Money, carte bancaire ou en agence.</p>
    </div>

    <div class="line"></div>

    <div class="step">
      <div class="icon ticket">🎫</div>
      <span class="step-number">3</span>
      <h4>Recevez votre billet</h4>
      <p>Recevez votre billet électronique par SMS et email instantanément.</p>
    </div>

    <div class="line"></div>

    <div class="step">
      <div class="icon travel">🚌</div>
      <span class="step-number">4</span>
      <h4>Voyagez</h4>
      <p>Présentez-vous à la gare avec votre billet et profitez du voyage.</p>
    </div>

  </div>
</section>

      <Footercli/> 
      </div>
</template>
<script>
import Navbarcli from './templatecli/Navbarcli.vue';
import Footercli from './templatecli/Footercli.vue';

export default {
   components:{
    Navbarcli,
    Footercli
   },
 
}
</script>

<style>


* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Segoe UI", sans-serif;
}

body {
  background: #faf8f6;
}

/* Section */
.how-it-works {
  padding: 60px 20px;
  text-align: center;
  max-width: 1200px;
  margin: auto;
}

.badge {
  display: inline-block;
  background: #e5ffdb;
  color: 28a745;
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 14px;
  margin-bottom: 15px;
}

.how-it-works h2 {
  font-size: 32px;
  margin-bottom: 10px;
}

.subtitle {
  color: #777;
  margin-bottom: 50px;
}

/* Steps */
.steps {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
}

.step {
  width: 220px;
  text-align: center;
  position: relative;
}

.icon {
  width: 80px;
  height: 80px;
  margin: auto;
  border-radius: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  margin-bottom: 15px;
}

/* Couleurs des icônes */
.search { background: #fde9e3; color: #ff6b2c; }
.pay { background: #e9f0ec; color: #1f7a4f; }
.ticket { background: #fff2d9; color: #f0a500; }
.travel { background: #fde9e3; color: #ff6b2c; }

.step-number {
  position: absolute;
  top: -10px;
  right: 30px;
  background: #eee;
  width: 24px;
  height: 24px;
  border-radius: 50%;
  font-size: 13px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.step h4 {
  margin-bottom: 10px;
}

.step p {
  font-size: 14px;
  color: #666;
}

/* Ligne entre les étapes */
.line {
  flex: 1;
  height: 2px;
  background: #e5e5e5;
  margin: 0 10px;
}

/* Responsive */
@media (max-width: 992px) {
  .steps {
    flex-direction: column;
  }

  .line {
    width: 2px;
    height: 40px;
    margin: 10px auto;
  }

  .step {
    margin-bottom: 20px;
  }

  .step-number {
    right: calc(50% - 12px);
  }
}



</style>
