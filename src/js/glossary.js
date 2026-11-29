// Słowniczek KSeF (archive-ksef_term.php): wyszukiwarka i filtr kategorii.
// Lista haseł jest w HTML; skrypt tylko ukrywa hasła, które nie pasują.
function initGlossary() {
  const root = document.querySelector("[data-glossary]");
  if (!root || root.dataset.inited === "true") return;
  root.dataset.inited = "true";

  const search = root.querySelector("[data-glossary-search]");
  const filters = [...root.querySelectorAll("[data-glossary-filter]")];
  const items = [...document.querySelectorAll("[data-glossary-item]")];
  const groups = [...document.querySelectorAll("[data-glossary-group]")];
  const letterLinks = [...root.querySelectorAll("[data-glossary-letter-link]")];
  const empty = document.querySelector("[data-glossary-empty]");

  let category = "";

  const apply = () => {
    const query = (search?.value || "").trim().toLowerCase();
    let visible = 0;

    items.forEach((item) => {
      const matchesCategory = !category || item.dataset.category === category;
      const matchesQuery = !query || item.dataset.text.includes(query);
      const show = matchesCategory && matchesQuery;
      item.hidden = !show;
      if (show) visible += 1;
    });

    groups.forEach((group) => {
      const hasVisible = group.querySelector("[data-glossary-item]:not([hidden])");
      group.hidden = !hasVisible;
      const link = letterLinks.find(
        (letter) => letter.dataset.glossaryLetterLink === group.dataset.glossaryGroup,
      );
      if (link) link.classList.toggle("is-disabled", !hasVisible);
    });

    if (empty) empty.hidden = visible > 0;
  };

  search?.addEventListener("input", apply);

  filters.forEach((button) => {
    button.addEventListener("click", () => {
      category = button.dataset.glossaryFilter;
      filters.forEach((other) => {
        const active = other === button;
        other.classList.toggle("is-active", active);
        other.setAttribute("aria-pressed", active ? "true" : "false");
      });
      apply();
    });
  });
}

document.addEventListener("DOMContentLoaded", initGlossary);
