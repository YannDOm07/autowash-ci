<?php $pageTitle = 'Nouveau Véhicule'; ?>
<div style="max-width:600px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
        <a href="javascript:history.back()" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i></a>
        <h2 class="section-heading" style="margin:0">Nouveau <span>Véhicule</span></h2>
    </div>
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-car"></i> Ajouter un véhicule à <span
                    style="color:var(--orange)">
                    <?= htmlspecialchars($client['nom'] . ' ' . ($client['prenom'] ?? '')) ?>
                </span></div>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>vehicules/create">
                <input type="hidden" name="client_id" value="<?= $client['id'] ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Marque <span class="required">*</span></label>
                        <input type="text" name="marque" class="form-control" placeholder="Ex: Toyota, Peugeot..."
                            required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Modèle</label>
                        <input type="text" name="modele" class="form-control" placeholder="Ex: Corolla, 3008...">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Type de véhicule <span class="required">*</span></label>
                        <select name="type_vehicule" class="form-control" required>
                            <option value="berline">Berline 🚗</option>
                            <option value="suv">SUV / 4x4 🚙</option>
                            <option value="citadine" selected>Citadine 🚗</option>
                            <option value="pickup">Pick-up 🛻</option>
                            <option value="moto">Moto 🏍️</option>
                            <option value="camion">Camion 🚛</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Couleur</label>
                        <input type="text" name="couleur" class="form-control" placeholder="Ex: Noir, Blanc...">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Immatriculation</label>
                    <input type="text" name="immatriculation" class="form-control" placeholder="Ex: 1234 AB 01"
                        style="text-transform:uppercase">
                </div>

                <div class="btn-group" style="margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check"></i> Enregistrer le véhicule
                    </button>
                    <a href="<?= BASE_URL ?>clients/show?id=<?= $client['id'] ?>" class="btn btn-ghost">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
