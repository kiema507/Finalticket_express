<template>
 <div class="col-auto col-md-2 px-3 bg-white border-end sidebar d-none d-md-block shadow">

        <!-- Logo centré -->
        <div class="text-center my-4">
          <img src="/public/bootstrap/img/logo.jpg" alt="Logo" class="rounded-circle border" width="60" height="60">
        </div>

        <!-- Menu -->
        <ul class="nav flex-column mb-auto gap-2">
          <li class="nav-item">
            <router-link :to="{ name:'admin.index'}" class="nav-link active shadow"  exact-active-class="active">
              <i class="fas fa-home me-2"></i>Accueil
            </router-link>
          </li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <!-- Réservations avec sous-menu -->
          <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center shadow " data-bs-toggle="collapse"
              href="#admin" role="button" aria-expanded="false" aria-controls="admin">
              <span><i class="fas fa-users me-2"></i>Administrateur</span>
              <i class="fa-solid fa-chevron-down small rotate-icon"></i>
            </a>
            <div class="collapse ps-4 shadow" id="admin">
              <ul class="nav flex-column gap-1 mt-1">
                <li><router-link :to="{ name: 'admin.role' }" class="nav-link"  exact-active-class="active">Role</router-link></li>
                <li><router-link :to="{ name:'admin.util'}" class="nav-link"  exact-active-class="active">Utilisateur</router-link></li>
              </ul>
            </div>
          </li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.comp'}" class="nav-link shadow"  exact-active-class="active"><i class="fas fa-car me-2"></i>Compagnies</router-link></li>

          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{  name:'admin.trajet' }" class="nav-link shadow"  exact-active-class="active"><i class="fa-solid fa-route me-2"></i>Trajets</router-link></li>
        

        
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.horaire' }" class="nav-link shadow"  exact-active-class="active"><i class="fa-solid fa-clock me-2"></i>Horaire</router-link></li>
          <hr class="my-1"> <!-- Ligne de séparation -->
         <li class="nav-item">
  <a class="nav-link d-flex justify-content-between align-items-center shadow"
     data-bs-toggle="collapse"
     href="#reservation"
     role="button"
     aria-expanded="false"
     aria-controls="reservation">
    <span><i class="fas fa-car me-2"></i>Reservation</span>
    <i class="fa-solid fa-chevron-down small rotate-icon"></i>
  </a>

  <div class="collapse ps-4 shadow" id="reservation">
    <ul class="nav flex-column gap-1 mt-1">
      <li class="nav-item">
        <router-link :to="{ name:'admin.reser' }" class="nav-link">Reserver</router-link>
      </li>
      <li class="nav-item">
        <router-link :to="{ name:'admin.liste' }" class="nav-link">Liste</router-link>
      </li>
    </ul>
  </div>
</li>

          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.paiement' }" class="nav-link shadow" exact-active-class="active"><i class="fa-solid fa-credit-card me-2"></i>Paiements</router-link></li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.historique' }" class="nav-link shadow" exact-active-class="active"><i class="fa-solid fa-chart-line me-2"></i>Historique</router-link></li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.utilcomp' }" exact-active-class="active" class="nav-link shadow"><i class="fa-solid fa-gear me-2"></i>Util compagnie</router-link></li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.promo',  }" exact-active-class="active" class="nav-link shadow"><i class="fa-solid fa-tags me-2"></i>Promotion</router-link></li>
        </ul>
      </div>


      <!-- Offcanvas Sidebar (Mobile) -->
      <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title">
            <!-- <i class="fa-solid fa-bus text-primary me-2"></i>BusReserv -->
              <img src="/public/bootstrap/img/logo.jpg" alt="Logo" class="rounded-circle border" width="60" height="60">
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="nav flex-column">
            <li class="nav-item">
               <router-link :to="{ name:'admin.index'}" class="nav-link active shadow" exact-active-class="active">
              <i class="fas fa-home me-2"></i>Accueil
            </router-link>
            </li>

              <hr class="my-1"> <!-- Ligne de séparation -->
          <!-- Réservations avec sous-menu -->
          <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center shadow" data-bs-toggle="collapse"
              href="#admin" role="button" aria-expanded="false" aria-controls="admin">
              <span><i class="fas fa-users me-2"></i>Administrateur</span>
              <i class="fa-solid fa-chevron-down small rotate-icon"></i>
            </a>
            <div class="collapse ps-4 shadow" id="admin">
              <ul class="nav flex-column gap-1 mt-1">
                <li><router-link :to="{ name: 'admin.role' }" exact-active-class="active" class="nav-link">Role</router-link></li>
                <li><router-link :to="{ name:'admin.util'}" exact-active-class="active" class="nav-link">Utilisateur</router-link></li>
              </ul>
            </div>
          </li>

           <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.comp'}" exact-active-class="active" class="nav-link shadow"><i class="fas fa-car me-2"></i>Compagnies</router-link></li>

            <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{  name:'admin.trajet' }" exact-active-class="active" class="nav-link shadow"><i class="fa-solid fa-route me-2"></i>Trajets</router-link></li>
        

        
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.horaire' }" class="nav-link shadow" exact-active-class="active"><i class="fa-solid fa-clock me-2"></i>Horaire</router-link></li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center shadow" data-bs-toggle="collapse"
              href="#reservation" role="button" aria-expanded="false" aria-controls="comp">
              <span><i class="fas fa-car me-2"></i>Reservation</span>
              <i class="fa-solid fa-chevron-down small rotate-icon"></i>
            </a>
            <div class="collapse ps-4" id="reservation">
              <ul class="nav flex-column gap-1 mt-1">
                <li><router-link :to="{ name:'admin.reser' }" class="nav-link shadow" exact-active-class="active">Reserver</router-link></li>
                <li><router-link :to="{ name:'admin.liste' }" class="nav-link shadow" exact-active-class="active">Liste</router-link></li>
              </ul>
            </div>
          </li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{  name:'admin.paiement' }" class="nav-link shadow" exact-active-class="active"><i class="fa-solid fa-credit-card me-2"></i>Paiements</router-link></li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.historique' }" class="nav-link shadow" exact-active-class="active"><i class="fa-solid fa-chart-line me-2"></i>Historique</router-link></li>
          <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{ name:'admin.utilcomp' }" class="nav-link shadow" exact-active-class="active"><i class="fa-solid fa-gear me-2"></i>Utilisateur compagnie</router-link></li>
           <hr class="my-1"> <!-- Ligne de séparation -->
          <li><router-link :to="{  name:'admin.promo' }" class="nav-link shadow" exact-active-class="active"><i class="fa-solid fa-tags me-2"></i>Promotion</router-link></li>
        </ul>
        </div>
      </div>
</template>
<script>
export default {
    name:'Navbaradm' 
}
</script>
