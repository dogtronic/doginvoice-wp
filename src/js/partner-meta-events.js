function initPartnerMetaEvents() {
  if (initPartnerMetaEvents.inited) return;
  initPartnerMetaEvents.inited = true;

  // Zdarzenia idą przez dataLayer do GTM (docs/MARKETING_TRACKING.md).
  function pushEvent(event, params) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: event, custom_data: params || {} });
  }

  // Zapisy na webinar z landingów mają własne zdarzenie
  // (Webinar_Registration, src/js/landing-signup.js).
  document.addEventListener("wpcf7mailsent", (event) => {
    if (event.target.closest?.("[data-lp-signup]")) return;
    pushEvent("Lead");
  });

  document.addEventListener("click", (event) => {
    const link = event.target.closest('a[href*="calendar.app.google"]');
    if (link) pushEvent("Schedule");
  });
}

document.addEventListener("DOMContentLoaded", initPartnerMetaEvents);
