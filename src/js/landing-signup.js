// Formularz zapisu na webinar w landingu (template-parts/landing/signup.php).
// Po udanym zapisie (CF7: wpcf7mailsent) zdarzenie Webinar_Registration
// idzie przez dataLayer do GTM (jak pozostałe zdarzenia Meta, por.
// src/js/front-meta-events.js), a formularz ustępuje podziękowaniu.
//
// Nie CompleteRegistration: tę nazwę wysyła aplikacja przy założeniu konta,
// a w GTM odpala ona konwersję Google Ads „Rejestracja” (wyzwalacz
// „CE - CompleteRegistration” bez filtra domeny). Nowe zdarzenie wymaga
// wiersza w zmiennej GTM „LT - Website Events”.
// Nasłuch jest na document, więc działa też po przejściu Barby.
function initLandingSignup() {
  if (initLandingSignup.inited) return;
  initLandingSignup.inited = true;

  document.addEventListener("wpcf7mailsent", (event) => {
    const signup = event.target.closest?.("[data-lp-signup]");
    if (!signup) return;

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: "Webinar_Registration",
      custom_data: {
        content_name: signup.dataset.landingTitle || document.title,
        landing: window.location.pathname,
      },
    });

    const form = signup.querySelector("[data-lp-signup-form]");
    const success = signup.querySelector("[data-lp-signup-success]");
    if (!form || !success) return;

    form.hidden = true;
    success.hidden = false;
    success.focus({ preventScroll: true });
  });
}

document.addEventListener("DOMContentLoaded", initLandingSignup);
