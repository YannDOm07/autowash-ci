<?php $pageTitle = 'Modifier Véhicule'; ?>
<div style="max-width:600px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
        <a href="javascript:history.back()" class="btn btn-ghost btn-sm"><i class="fa-solid fa-arrow-left"></i></a>
        <h2 class="section-heading" style="margin:0">Modifier <span>Véhicule</span></h2>
    </div>
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-car"></i> Informations du véhicule</div>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>vehicules/edit?id=<?= $vehicule['id'] ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Marque <span class="required">*</span></label>
                        <input type="text" name="marque" class="form-control"
                            value="<?= htmlspecialchars($vehicule['marque']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Modèle</label>
                        <input type="text" name="modele" class="form-control"
                            value="<?= htmlspecialchars($vehicule['modele'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Type de véhicule <span class="required">*</span></label>
                        <select name="type_vehicule" class="form-control" required>
                            <option value="berline" <?= $vehicule['type_vehicule'] == 'berline' ? 'selected' : '' ?>
                                >Berline 🚗</option>
                            <option value="suv" <?= $vehicule['type_vehicule'] == 'suv' ? 'selected' : '' ?>>SUV / 4x4 🚙
                            </option>
                            <option value="citadine" <?= $vehicule['type_vehicule'] == 'citadine' ? 'selected' : '' ?>
                                >Citadine 🚗</option>
                            <option value="pickup" <?= $vehicule['type_vehicule'] == 'pickup' ? 'selected' : '' ?>>Pick-up
                                🛻</option>
                            <option value="moto" <?= $vehicule['type_vehicule'] == 'moto' ? 'selected' : '' ?>>Moto 🏍️
                            </option>
                            <option value="camion" <?= $vehicule['type_vehicule'] == 'camion' ? 'selected' : '' ?>>Camion
                                🚛</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Couleur</label>
                        <input type="text" name="couleur" class="form-control"
                            value="<?= htmlspecialchars($vehicule['couleur'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Immatriculation</label>
                    <input type="text" name="immatriculation" class="form-control"
                        value="<?= htmlspecialchars($vehicule['immatriculation'] ?? '') ?>"
                        style="text-transform:uppercase">
                </div>

                <div class="btn-group" style="margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Enregistrer les modifications
                    </button>
                    <a href="<?= BASE_URL ?>clients/show?id=<?= $vehicule['client_id'] ?>"
                        class="btn btn-ghost">Annuler</a>
                </div>
            </form>

            <form method="POST" action="<?= BASE_URL ?>vehicules/delete"
                style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border)">
                <input type="hidden" name="id" value="<?= $vehicule['id'] ?>">
                <input type="hidden" name="client_id" value="<?= $vehicule['client_id'] ?>">
                <p style="font-size:0.875rem;color:var(--error);margin-bottom:10px">Zone de danger :</p>
                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Supprimer ce véhicule définitivement ?')">
                    <i class="fa-solid fa-trash"></i> Supprimer ce véhicule
                </button>
            </form>
        </div>
    </div>
</div>
