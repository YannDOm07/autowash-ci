<?php $pageTitle = 'Nouvelle Commande'; ?>
<div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
    <a href="<?= BASE_URL ?>commandes" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i></a>
    <h2 class="section-heading" style="margin:0">Nouveau <span>Lavage</span></h2>
</div>

<form method="POST" action="<?= BASE_URL ?>commandes/create" id="commandeForm">
    <div style="display:grid;grid-template-columns:1fr 340px;gap:20px">

        <!-- LEFT -->
        <div>
            <!-- Étape 1: Client -->
            <div class="card" style="margin-bottom:16px">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-user"></i> 1. Sélectionner le client</div>
                </div>
                <div class="card-body">
                    <!-- Recherche rapide -->
                    <div class="search-bar" style="margin-bottom:14px;position:relative">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="clientSearch" placeholder="Rechercher par nom ou téléphone…"
                            autocomplete="off">
                    </div>
                    <div id="clientResults"
                        style="display:none;background:var(--dark-3);border-radius:10px;margin-bottom:10px;max-height:200px;overflow-y:auto">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Client <span class="required">*</span></label>
                            <select name="client_id" id="clientSelect" class="form-control" required
                                onchange="loadVehicules(this.value)">
                                <option value="">-- Sélectionner ou rechercher --</option>
                                <?php foreach ($clients as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (isset($clientId) && $clientId == $c['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['nom'] . ' ' . ($c['prenom'] ?? '')) ?> —
                                        <?= htmlspecialchars($c['telephone']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ou créer un nouveau client</label>
                            <a href="<?= BASE_URL ?>clients/create" class="btn btn-ghost"
                                style="width:100%;justify-content:center">
                                <i class="fa-solid fa-user-plus"></i> Nouveau client
                            </a>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Véhicule <span class="required">*</span></label>
                        <select name="vehicule_id" id="vehiculeSelect" class="form-control" required>
                            <option value="">-- Choisir d'abord un client --</option>
                            <?php if (!empty($vehicules)):
                                foreach ($vehicules as $v): ?>
                                    <option value="<?= $v['id'] ?>">
                                        <?= htmlspecialchars($v['marque'] . ' ' . ($v['modele'] ?? '') . ' — ' . ($v['immatriculation'] ?? 'Sans plaque')) ?>
                                    </option>
                                <?php endforeach; endif; ?>
                        </select>
                        <div id="addVehiculeLink" style="margin-top:6px;display:<?= $clientId ? 'block' : 'none' ?>">
                            <a href="<?= BASE_URL ?>vehicules/create?client_id=<?= $clientId ?? 0 ?>"
                                id="addVehiculeHref" style="font-size:0.8rem;color:var(--orange)">
                                <i class="fa-solid fa-plus"></i> Ajouter un véhicule
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Étape 2: Type de commande -->
            <div class="card" style="margin-bottom:16px">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-tag"></i> 2. Type de commande</div>
                </div>
                <div class="card-body">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
                        <label style="cursor:pointer">
                            <input type="radio" name="type_commande" value="urgent" checked style="display:none"
                                onchange="toggleDateRdv(false)">
                            <div class="type-btn" id="type-urgent"
                                style="padding:16px;border-radius:12px;border:2px solid var(--orange);background:rgba(255,107,0,0.08);text-align:center">
                                <div style="font-size:1.5rem">⚡</div>
                                <div style="font-weight:700;color:var(--white)">Urgent</div>
                                <div style="font-size:0.75rem;color:var(--text-muted)">Client déjà sur place</div>
                            </div>
                        </label>
                        <label style="cursor:pointer">
                            <input type="radio" name="type_commande" value="rdv" style="display:none"
                                onchange="toggleDateRdv(true)">
                            <div class="type-btn" id="type-rdv"
                                style="padding:16px;border-radius:12px;border:2px solid var(--border);text-align:center;transition:var(--transition)">
                                <div style="font-size:1.5rem">📅</div>
                                <div style="font-weight:700;color:var(--white)">Rendez-vous</div>
                                <div style="font-size:0.75rem;color:var(--text-muted)">Planifier à une date</div>
                            </div>
                        </label>
                    </div>
                    <div id="dateRdvGroup" style="display:none" class="form-group">
                        <label class="form-label">Date & heure du RDV</label>
                        <input type="datetime-local" name="date_rdv" class="form-control"
                            min="<?= date('Y-m-d\TH:i') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Notes <small
                                style="color:var(--text-muted)">(optionnel)</small></label>
                        <textarea name="notes" class="form-control" rows="2"
                            placeholder="Remarques particulières…"></textarea>
                    </div>
                </div>
            </div>

            <!-- Étape 3: Services -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-spray-can-sparkles"></i> 3. Services</div>
                </div>
                <div class="card-body">
                    <?php foreach ($services as $cat => $items): ?>
                        <div style="margin-bottom:20px">
                            <div
                                style="font-size:0.72rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-bottom:10px">
                                <?= ucfirst($cat) ?>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                                <?php foreach ($items as $s): ?>
                                    <label style="cursor:pointer" class="service-checkbox">
                                        <input type="checkbox" name="services[]" value="<?= $s['id'] ?>"
                                            data-prix="<?= $s['prix'] ?>" data-nom="<?= htmlspecialchars($s['nom']) ?>"
                                            class="srv-check" style="display:none" onchange="updateTotal()">
                                        <div class="service-select-card"
                                            style="padding:12px;border-radius:10px;border:1.5px solid var(--border);transition:var(--transition);background:var(--dark-3)">
                                            <div style="display:flex;justify-content:space-between;align-items:start">
                                                <span style="font-size:0.875rem;font-weight:600;color:var(--white)">
                                                    <?= htmlspecialchars($s['nom']) ?>
                                                </span>
                                                <span class="check-icon" style="color:var(--orange);display:none"><i
                                                        class="fa-solid fa-check-circle"></i></span>
                                            </div>
                                            <div style="font-size:0.72rem;color:var(--text-muted);margin-top:3px">
                                                <?= $s['duree_minutes'] ?> min
                                            </div>
                                            <div style="font-weight:700;color:var(--orange);margin-top:6px">
                                                <?= number_format($s['prix'], 0, ',', ' ') ?> FCFA
                                            </div>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- RIGHT - Récap commande -->
        <div>
            <div class="card" style="position:sticky;top:80px">
                <div class="card-header">
                    <div class="card-title"><i class="fa-solid fa-receipt"></i> Récapitulatif</div>
                </div>
                <div class="card-body">
                    <div id="selectedServices" style="min-height:80px;margin-bottom:16px">
                        <p id="noServiceMsg"
                            style="color:var(--text-muted);font-size:0.85rem;text-align:center;padding:20px 0">
                            <i class="fa-solid fa-hand-pointer"
                                style="display:block;font-size:1.5rem;margin-bottom:8px"></i>
                            Sélectionnez des services
                        </p>
                    </div>
                    <hr style="border-color:var(--border);margin-bottom:16px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span style="color:var(--text-muted)">Sous-total</span>
                        <span id="subtotal" style="font-weight:700">0 FCFA</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:16px">
                        <span style="color:var(--gold)"><i class="fa-solid fa-star"></i> Points à gagner</span>
                        <span id="pointsDisplay" style="font-weight:700;color:var(--gold)">0 pts</span>
                    </div>
                    <div
                        style="background:var(--dark-3);border-radius:12px;padding:16px;text-align:center;margin-bottom:20px">
                        <div style="font-size:0.8rem;color:var(--text-muted)">TOTAL À PAYER</div>
                        <div id="totalDisplay"
                            style="font-family:'Outfit',sans-serif;font-size:2rem;font-weight:800;color:var(--orange)">0
                            FCFA</div>
                    </div>
                    <button type="submit" class="btn btn-primary"
                        style="width:100%;justify-content:center;padding:14px;font-size:1rem" id="submitBtn" disabled>
                        <i class="fa-solid fa-arrow-right"></i> Procéder au paiement
                    </button>
                    <p style="text-align:center;font-size:0.75rem;color:var(--text-muted);margin-top:10px">
                        Le paiement est l'étape suivante
                    </p>
                </div>
            </div>
        </div>

    </div>
</form>

<style>
    .srv-check:checked+.service-select-card {
        border-color: var(--orange) !important;
        background: rgba(255, 107, 0, 0.08) !important;
    }

    .srv-check:checked+.service-select-card .check-icon {
        display: inline !important;
    }
</style>

<script>
    let total = 0;
    let selectedItems = {};

// Init si client déjà sélectionné
<?php if ($clientId): ?>
            window.addEventListener('DOMContentLoaded', () => loadVehicules(<?= $clientId ?>));
<?php endif; ?>

        // Recherche client en temps réel
        let searchTimeout;
    document.getElementById('clientSearch').addEventListener('input', function () {
        clearTimeout(searchTimeout);
        const q = this.value.trim();
        if (q.length < 2) { document.getElementById('clientResults').style.display = 'none'; return; }
        searchTimeout = setTimeout(() => {
            fetch('<?= BASE_URL ?>api/clients/search?q=' + encodeURIComponent(q))
                .then(r => r.json())
                .then(data => {
                    const box = document.getElementById('clientResults');
                    if (!data.clients || data.clients.length === 0) { box.style.display = 'none'; return; }
                    box.innerHTML = data.clients.map(c =>
                        `<div onclick="selectClient(${c.id},'${c.nom} ${c.prenom || ''}')" style="padding:10px 14px;cursor:pointer;border-bottom:1px solid var(--border);font-size:0.875rem;transition:var(--transition)" onmouseover="this.style.background='rgba(255,107,0,0.08)'" onmouseout="this.style.background='transparent'">
            <strong>${c.nom} ${c.prenom || ''}</strong> — <span style="color:var(--text-muted)">${c.telephone}</span>
            <span class="badge badge-${c.niveau_fidelite}" style="margin-left:8px">${c.points} pts</span>
          </div>`
                    ).join('');
                    box.style.display = 'block';
                });
        }, 300);
    });

    function selectClient(id, name) {
        document.getElementById('clientSelect').value = id;
        document.getElementById('clientSearch').value = name;
        document.getElementById('clientResults').style.display = 'none';
        loadVehicules(id);
    }

    function loadVehicules(clientId) {
        if (!clientId) return;
        fetch('<?= BASE_URL ?>api/vehicules/by-client?client_id=' + clientId)
            .then(r => r.json())
            .then(data => {
                const sel = document.getElementById('vehiculeSelect');
                sel.innerHTML = '<option value="">-- Choisir un véhicule --</option>';
                if (data.vehicules.length === 0) {
                    sel.innerHTML += '<option value="" disabled>Aucun véhicule — veuillez en ajouter un</option>';
                } else {
                    data.vehicules.forEach(v => {
                        sel.innerHTML += `<option value="${v.id}">${v.marque} ${v.modele || ''} — ${v.immatriculation || 'Sans plaque'} (${v.couleur || ''})</option>`;
                    });
                }
                document.getElementById('addVehiculeLink').style.display = 'block';
                document.getElementById('addVehiculeHref').href = '<?= BASE_URL ?>vehicules/create?client_id=' + clientId;
            });
    }

    function updateTotal() {
        total = 0; selectedItems = {};
        document.querySelectorAll('.srv-check:checked').forEach(cb => {
            total += parseInt(cb.dataset.prix);
            selectedItems[cb.value] = { nom: cb.dataset.nom, prix: parseInt(cb.dataset.prix) };
        });
        document.getElementById('subtotal').textContent = total.toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('totalDisplay').textContent = total.toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('pointsDisplay').textContent = Math.floor(total / 1000) + ' pts';

        // update selected services list
        const box = document.getElementById('selectedServices');
        if (Object.keys(selectedItems).length === 0) {
            box.innerHTML = '<p id="noServiceMsg" style="color:var(--text-muted);font-size:0.85rem;text-align:center;padding:20px 0"><i class="fa-solid fa-hand-pointer" style="display:block;font-size:1.5rem;margin-bottom:8px"></i>Sélectionnez des services</p>';
        } else {
            box.innerHTML = Object.values(selectedItems).map(s =>
                `<div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border);font-size:0.85rem">
        <span>${s.nom}</span><span style="font-weight:700;color:var(--orange)">${s.prix.toLocaleString('fr-FR')} F</span>
      </div>`
            ).join('');
        }
        document.getElementById('submitBtn').disabled = total === 0;
    }

    // Type commande toggle
    function toggleDateRdv(show) {
        document.getElementById('dateRdvGroup').style.display = show ? 'block' : 'none';
        document.getElementById('type-urgent').style.borderColor = show ? 'var(--border)' : 'var(--orange)';
        document.getElementById('type-urgent').style.background = show ? 'transparent' : 'rgba(255,107,0,0.08)';
        document.getElementById('type-rdv').style.borderColor = show ? 'var(--orange)' : 'var(--border)';
        document.getElementById('type-rdv').style.background = show ? 'rgba(255,107,0,0.08)' : 'transparent';
    }

    // Labels radio
    document.querySelectorAll('[name=type_commande]').forEach(r => {
        r.closest('label').addEventListener('click', function () {
            document.querySelectorAll('[name=type_commande]').forEach(other => {
                const div = other.closest('label').querySelector('.type-btn');
                div.style.borderColor = 'var(--border)';
                div.style.background = 'transparent';
            });
            const div = this.querySelector('.type-btn');
            div.style.borderColor = 'var(--orange)';
            div.style.background = 'rgba(255,107,0,0.08)';
        });
    });
</script>
