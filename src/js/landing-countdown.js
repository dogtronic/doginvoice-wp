// Odliczanie na karcie webinaru w hero landingu
// (template-parts/landing/event-card.php). Pierwszy stan wypisuje serwer,
// skrypt odświeża go co sekundę i przełącza kartę na „Trwa teraz”
// oraz „Webinar już się odbył”. Strona może pochodzić z cache, więc stan
// liczony jest zawsze od nowa z data-start i data-end.
function initLandingCountdown() {
  initLandingCountdown.cleanup?.();
  initLandingCountdown.cleanup = null;

  const cards = document.querySelectorAll("[data-lp-countdown]");
  if (!cards.length) return;

  const pad = (value) => String(value).padStart(2, "0");

  const update = () => {
    const now = Date.now();

    cards.forEach((card) => {
      const start = Date.parse(card.dataset.start);
      const end = Date.parse(card.dataset.end);
      if (Number.isNaN(start) || Number.isNaN(end)) return;

      const state = now < start ? "upcoming" : now < end ? "live" : "ended";
      card.classList.toggle("lp-ticket--upcoming", state === "upcoming");
      card.classList.toggle("lp-ticket--live", state === "live");
      card.classList.toggle("lp-ticket--ended", state === "ended");

      const label = card.querySelector("[data-lp-countdown-label]");
      if (label) {
        label.textContent = state === "live" ? "Trwa teraz" : "Webinar na żywo";
      }

      if (state !== "upcoming") return;

      const left = Math.floor((start - now) / 1000);
      const values = {
        days: Math.floor(left / 86400),
        hours: Math.floor((left % 86400) / 3600),
        minutes: Math.floor((left % 3600) / 60),
        seconds: left % 60,
      };

      Object.entries(values).forEach(([unit, value]) => {
        const el = card.querySelector(`[data-lp-countdown-${unit}]`);
        if (el && el.textContent !== pad(value)) el.textContent = pad(value);
      });
    });
  };

  update();
  const timer = window.setInterval(update, 1000);

  initLandingCountdown.cleanup = () => window.clearInterval(timer);
}

document.addEventListener("DOMContentLoaded", initLandingCountdown);
