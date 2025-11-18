<?php

/** 
 * Affichage de la partie admin : liste des articles avec un bouton "modifier" pour chacun. 
 * Et un formulaire pour ajouter un article. 
 */
?>

<h2>Tableau de monitoring</h2>



<?php if (!empty($articles_ordered) && is_array($articles_ordered)) : ?>
    <table class="adminMonitoring">
        <thead>
            <tr class="articleLineMonitoring">
                <th class="col articleNumber"><a href="index.php?action=admin&column=id&order=<?php echo $asc_or_desc; ?>">N°Article <?= $column === 'id' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?></a></th>
                <th class="col title"><a href="index.php?action=admin&column=title&order=<?php echo $asc_or_desc; ?>">Titre de l'article <?= $column === 'title' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?></a></th>
                <th class="col viewNumber"><a href="index.php?action=admin&column=view&order=<?php echo $asc_or_desc; ?>">Nombre de vues <?= $column === 'view' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?></a></th>
                <th class="col commentNumber">Nombre de commentaires</th>
                <th class="col creationDate"><a href="index.php?action=admin&column=date_creation&order=<?php echo $asc_or_desc; ?>">Date de création <?= $column === 'date_creation' ? ($sort_order === 'ASC' ? '↑' : '↓') : '' ?></a></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles_ordered as $article): ?>
                <tr class="articleLineMonitoring">
                    <td class="col articleNumber"><?= htmlspecialchars($article->getId()); ?></td>
                    <td class="col title"><?= htmlspecialchars($article->getTitle()); ?></td>
                    <td class="col viewNumber"><?= htmlspecialchars($article->getView()); ?></td>
                    <td class="col commentNumber"><?= htmlspecialchars($countComments[$article->getId()]); ?></td>
                    <td class="col creationDate"><?= htmlspecialchars($article->getDateCreation()->format('Y-m-d H:i:s')); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucun article trouvé.</p>
<?php endif; ?>

<h2>Edition des articles et commentaires</h2>

<div class="adminArticle">
    <?php foreach ($articles as $article) { ?>
        <div class="articleLine">
            <div class="title"><?= $article->getTitle() ?></div>
            <div class="content"><?= $article->getContent(200) ?></div>
            <div><a class="submit" href="index.php?action=showUpdateArticleForm&id=<?= $article->getId() ?>">Modifier</a></div>
            <div><a class="submit" href="index.php?action=deleteArticle&id=<?= $article->getId() ?>" <?= Utils::askConfirmation("Êtes-vous sûr de vouloir supprimer cet article ?") ?>>Supprimer</a></div>
        </div>
    <?php } ?>
</div>

<a class="submit" href="index.php?action=showUpdateArticleForm">Ajouter un article</a>