// Scenki w sekcji „Oferta” animuje CSS (src/scss/_offer-scenes.scss).
// Tutaj tylko pauza, gdy scenka jest poza ekranem.
function initOfferScenes() {
  initOfferScenes.cleanup?.();
  initOfferScenes.cleanup = null;

  const scenes = document.querySelectorAll(".offer-scene, .acc-month");
  if (!scenes.length || typeof IntersectionObserver === "undefined") return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        entry.target.classList.toggle("is-paused", !entry.isIntersecting);
      });
    },
    { threshold: 0.2 },
  );

  scenes.forEach((scene) => observer.observe(scene));

  initOfferScenes.cleanup = () => observer.disconnect();
}

document.addEventListener("DOMContentLoaded", initOfferScenes);
