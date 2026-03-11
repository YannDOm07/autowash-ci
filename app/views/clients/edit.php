<?php $pageTitle = 'Modifier Client'; ?>
<div style="max-width:600px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
        <a href="<?= BASE_URL ?>clients/show?id=<?= $client['id'] ?>" class="btn btn-ghost btn-sm"><i
                class="fa-solid fa-arrow-left"></i></a>
        <h2 class="section-heading" style="margin:0">Modifier <span>Client</span></h2>
    </div>
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-user-pen"></i> Informations de
                <?= htmlspecialchars($client['nom']) ?>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= BASE_URL ?>clients/edit?id=<?= $client['id'] ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom <span class="required">*</span></label>
                        <input type="text" name="nom" class="form-control"
                            value="<?= htmlspecialchars($client['nom']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control"
                            value="<?= htmlspecialchars($client['prenom'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Téléphone <span class="required">*</span></label>
                        <input type="tel" name="telephone" class="form-control"
                            value="<?= htmlspecialchars($client['telephone']) ?>" required pattern="[0-9\s\+\-]{8,15}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?= htmlspecialchars($client['email'] ?? '') ?>">
                    </div>
                </div>

                <div class="btn-group" style="margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Enregistrer les modifications
                    </button>
                    <a href="<?= BASE_URL ?>clients/show?id=<?= $client['id'] ?>" class="btn btn-ghost">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
