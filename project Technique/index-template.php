
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bouchra | Junior Web Developer</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- En-tête -->
    <header class="entete">
        <div class="conteneur">
            <a href="#accueil" class="logo">Bouchra</a>

            <nav class="menu">
                <a href="#accueil">Accueil</a>
                <a href="#competences">Compétences</a>
                <a href="#projets">Projets</a>
                <a href="#contact">Contact</a>
            </nav>
        </div>
    </header>

    <main>

        <!-- Accueil -->
        <section class="accueil" id="accueil">
            <div class="conteneur">
                <h1>Hi, I'm Bouchra</h1>

                <h2>Junior Web Developer</h2>

                <p>
                    Je suis une développeuse web débutante,
                    actuellement en formation en développement web.
                </p>

                <a href="#projets" class="bouton">Voir mes projets</a>
                <a href="#contact" class="bouton">Me contacter</a>
            </div>
        </section>

     

        <!-- Compétences -->
        <section class="competences" id="competences">
            <div class="conteneur">
                <h2>Mes compétences</h2>

                <div class="competences-grille">

                    <div class="carte-competence">
                        <h3>HTML</h3>
                        <p>Structure des pages web</p>
                    </div>

                    <div class="carte-competence">
                        <h3>CSS</h3>
                        <p>Design et mise en page</p>
                    </div>

                    <div class="carte-competence">
                        <h3>PHP</h3>
                        <p>Développement dynamique</p>
                    </div>

                    <div class="carte-competence">
                        <h3>Git & GitHub</h3>
                        <p>Gestion des versions</p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Projets -->
        <section class="projets" id="projets">
            <div class="conteneur">

                <h2>Mes projets</h2>

                <p>Quelques projets réalisés pendant ma formation.</p>

                <?php if (empty($projects)): ?>

                    <p>Aucun projet disponible pour le moment.</p>

                <?php else: ?>

                    <div class="projets-grille">

                        <?php foreach ($projects as $project): ?>

                            <article class="carte-projet">

                                <h3>
                                    <?= htmlspecialchars($project['titre']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($project['description']) ?>
                                </p>

                                <p>
                                    Date :
                                    <?= htmlspecialchars($project['date']) ?>
                                </p>

                                <p>
                                    Couleur :
                                    <?= htmlspecialchars($project['couleur']) ?>
                                </p>

                                <?php if ($project['featured']): ?>
                                    <span>Projet vedette</span>
                                <?php endif; ?>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>
        </section>

        <!-- Contact -->
        <section class="contact" id="contact">
            <div class="conteneur">

                <h2>Me contacter</h2>

                <p>
                    Merci de visiter mon portfolio.
                    N'hésitez pas à me contacter.
                </p>

            </div>
        </section>

    </main>

    <!-- Pied de page -->
    <footer class="pied">
        <div class="conteneur">
            <p>
                &copy; <?= date('Y') ?> Bouchra.
                Portfolio réalisé avec HTML, CSS et PHP.
            </p>
        </div>
    </footer>

</body>
</html>
