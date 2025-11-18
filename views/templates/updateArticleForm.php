<?php

/** 
 * Template du formulaire d'update/creation d'un article. 
 */
?>

<form action="index.php" method="post" class="foldedCorner">
    <h2><?= $article->getId() == -1 ? "Création d'un article" : "Modification de l'article " ?></h2>
    <div class="formGrid">
        <label for="title">Titre</label>
        <input type="text" name="title" id="title" value="<?= $article->getTitle() ?>" required>
        <label for="content">Contenu</label>
        <textarea name="content" id="content" cols="30" rows="10" required><?= $article->getContent() ?></textarea>
        <input type="hidden" name="action" value="updateArticle">
        <input type="hidden" name="id" value="<?= $article->getId() ?>">
        <button class="submit"><?= $article->getId() == -1 ? "Ajouter" : "Modifier" ?></button>
    </div>
</form>

<h2 class="commentsTitle">Commentaires</h2>
<?php
if (empty($comments)) {
    echo '<p class="info">Aucun commentaire pour cet article.</p>';
} else {
    echo '<ul class="commentList">';
    foreach ($comments as $comment) {
        echo '<li>';
        echo '  <div class="detailComment">';
        echo '      <h3 class="info">Le ' . Utils::convertDateToFrenchFormat($comment->getDateCreation()) . ", " . Utils::format($comment->getPseudo()) . ' a écrit :</h3>';
        echo '      <p class="content">' . Utils::format($comment->getContent()) . '</p>';
        echo '      <div class="deleteComment">';
        echo '          <a class="submit" href="index.php?action=deleteComment&id=' . $comment->getId() . '"' . Utils::askConfirmation("Êtes-vous sûr de vouloir supprimer ce commentaire ?") . '>Supprimer</a>';
        echo '      </div>';
        echo '  </div>';
        echo '</li>';
    }
    echo '</ul>';
}
?>

<script>




</script>