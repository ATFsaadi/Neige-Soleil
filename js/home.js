// === Données & éléments ===
const cardsContainer = document.getElementById('cards');
let apartments = [];

try {
  apartments = JSON.parse(cardsContainer.dataset.apartments || "[]");
} catch (e) {
  console.error("Erreur parsing JSON appartements:", e);
  apartments = [];
}

const modal = document.getElementById('modal');
const modalTitle = document.getElementById('modalTitle');
const modalBody = document.getElementById('modalBody');

let itemsPerPage = 6;
let currentPage = 1;
let filteredApartments = apartments;

// === Fonction sécurisée pour récupérer la première image ===
function getFirstImage(a) {
  if (!a.images || !Array.isArray(a.images) || a.images.length === 0) {
    return 'images/biens/appart-placeholder.jpg';
  }

  const first = a.images[0];

  if (typeof first === 'string' && first.trim() !== '') return first;
  if (typeof first === 'object' && first.url && first.url.trim() !== '') return first.url;

  return 'images/biens/appart-placeholder.jpg';
}

// === Rendu des cartes ===
function renderCards(list) {
  cardsContainer.innerHTML = '';

  if (!list || list.length === 0) {
    cardsContainer.innerHTML = `<p class="muted" style="padding:12px;text-align:center">Aucun appartement trouvé.</p>`;
    return;
  }

  list.forEach(a => {
    const div = document.createElement('article');
    div.className = 'card fade-in';
    div.innerHTML = `
      <img src="${getFirstImage(a)}" alt="${a.designation}" loading="lazy" />
      <div class="card-body">
        <div class="title-row">
          <div>
            <div class="title">${a.designation}</div>
            <div class="meta">${a.adresse} • ${a.surface} m²</div>
          </div>
        </div>
        <div class="card-actions">
          <button class="outline" onclick="openModal(${a.idappart})">Détails</button>
        </div>
      </div>
    `;
    cardsContainer.appendChild(div);
  });
}

// === Initial render ===
renderCards(apartments.slice(0, itemsPerPage));

// === Pagination / Charger plus ===
function loadMore() {
  currentPage++;
  const visible = filteredApartments.slice(0, currentPage * itemsPerPage);
  renderCards(visible);

  const loadBtn = document.querySelector('button[onclick="loadMore()"]');
  if (visible.length >= filteredApartments.length && loadBtn) loadBtn.style.display = 'none';
}

// === Modal ===
function openModal(id) {
  const a = apartments.find(x => x.idappart === id);
  if (!a) return;

  modalTitle.textContent = a.designation;
  modalBody.innerHTML = `
    <img src="${getFirstImage(a)}" alt="${a.designation}" style="width:100%;height:320px;object-fit:cover;border-bottom:1px solid #f1f5f9" />
    <div style="padding:12px 0">
      <p><strong>Adresse :</strong> ${a.adresse}</p>
      <p><strong>Surface :</strong> ${a.surface} m²</p>
      <p><strong>ID Propriétaire :</strong> ${a.idproprio}</p>
    </div>
  `;
  modal.classList.add('open');
  modal.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  modal.classList.remove('open');
  modal.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}

modal.addEventListener('click', (e) => {
  if (e.target === modal) closeModal();
});
window.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
});

// === Filtres ===
function applyFilters() {
  const q = document.getElementById('q').value.trim().toLowerCase();
  const type = document.getElementById('type').value;

  filteredApartments = apartments.filter(a => {
    const text = ((a.designation || '') + ' ' + (a.adresse || '')).toLowerCase();
    const matchQ = !q || text.includes(q);
    const surface = parseFloat(a.surface) || 0;

    let matchType = true;
    if (type === 'studio') matchType = surface <= 30;
    else if (type === '1') matchType = surface > 30 && surface <= 60;
    else if (type === '2') matchType = surface > 60;

    return matchQ && matchType;
  });

  currentPage = 1;
  renderCards(filteredApartments.slice(0, itemsPerPage));

  // Mettre à jour le compteur
  const countSpan = document.querySelector('.home-list-header .muted');
  if (countSpan) countSpan.textContent = `${filteredApartments.length} résultats`;

  const loadBtn = document.querySelector('button[onclick="loadMore()"]');
  if (filteredApartments.length > itemsPerPage && loadBtn) loadBtn.style.display = '';
  else if (loadBtn) loadBtn.style.display = 'none';
}

// === Scroll fluide (optionnel) ===
function scrollToSection(id) {
  document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
