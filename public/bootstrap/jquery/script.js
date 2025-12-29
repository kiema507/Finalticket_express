
document.addEventListener("DOMContentLoaded", function () {
  const navLinks = document.querySelectorAll(".sidebar .nav-link");

  navLinks.forEach((link) => {
    link.addEventListener("click", function () {
      // Supprime toutes les classes "active"
      navLinks.forEach((l) => l.classList.remove("active"));

      // Ajoute "active" au lien cliqué
      this.classList.add("active");
    });
  });
});

