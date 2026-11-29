function initPartnerMetaEvents() {
  if (initPartnerMetaEvents.inited) return;
  initPartnerMetaEvents.inited = true;

  // Zdarzenia idą przez dataLayer do GTM (docs/MARKETING_TRACKING.md).
  function pushEvent(event, params) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: event, custom_data: params || {} });
  }

  document.addEventListener("wpcf7mailsent", () => {
    pushEvent("Lead");
  });

  document.addEventListener("click", (event) => {
    const link = event.target.closest('a[href*="calendar.app.google"]');
    if (link) pushEvent("Schedule");
  });
}

document.addEventListener("DOMContentLoaded", initPartnerMetaEvents);
