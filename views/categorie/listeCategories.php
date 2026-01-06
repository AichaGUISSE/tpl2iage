<?php
session_start();
require_once("../../config/config.php");
require_once("../../controller/traitementCategorie.php");

if(!isset($_SESSION['user_id'])) {
    header("location:../../index.php");
    exit();
}

$categories = listerCategories();
?>



<div class="header">
    <h1> Liste des Catégories</h1>
    <a href="ajouterCategorie.php" class="btn btn-success">Ajouter une catégorie</a>
    <a href="../acceuil.php" class="btn btn-success">Acceuil</a>
</div>

 <table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>

   <tbody>
    <?php foreach ($categories as $categorie): ?>
        <tr>
            <td><?= $categorie['id']; ?></td>

            <td>
                <strong><?= htmlspecialchars($categorie['name']); ?></strong>
            </td>

            <td>
                <?= htmlspecialchars($categorie['description'] ?? 'Aucune description'); ?>
            </td>

            <td>
                <a href="modifierCategorie.php?id=<?= $categorie['id']; ?>">
                    Modifier
                </a>
                |
                <a href="../../controller/traitementCategorie.php?supprimerCategorie=<?= $categorie['id']; ?>"
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                    Supprimer
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>

</table>
