

<?php $__env->startSection('menu'); ?>
<div id="menuGauche">
    <div id="infosUtil"></div>
    <ul id="menuList">
        <li>
            <strong>Bonjour <?php echo e(htmlspecialchars($Gestionnaire['nom'] . ' ' . $Gestionnaire['prenom'], ENT_QUOTES, 'UTF-8')); ?></strong>
        </li>
        <li class="smenu">
            <a href="<?php echo e(route('chemin_productionEtats')); ?>" title="Produire etats de frais">Produire etats de frais</a>
        </li>
    </ul>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenu1'); ?>
<div id="contenu">
    <h2>Gestionnaire - Etats de frais</h2>

    <?php if($message): ?>
        <p><?php echo e(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')); ?></p>
    <?php endif; ?>

    <?php if($erreurs && count($erreurs) > 0): ?>
        <ul>
            <?php $__currentLoopData = $erreurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $erreur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e(htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8')); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>

    <h3>1) Tous les frais par visiteur pour une annee</h3>
    <form action="<?php echo e(route('chemin_productionEtats_recherche')); ?>" method="post">
        <?php echo e(csrf_field()); ?>

        <input type="hidden" name="action" value="visiteur_annee" />
        <div class="corpsForm">
            <p>
                <label for="idVisiteur">Visiteur :</label>
                <select id="idVisiteur" name="idVisiteur">
                    <?php $__currentLoopData = $visiteurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visiteur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(htmlspecialchars($visiteur['id'], ENT_QUOTES, 'UTF-8')); ?>" <?php if(($selection['idVisiteur'] ?? '') == $visiteur['id'] && $typeRecherche == 'visiteur_annee'): ?> selected <?php endif; ?>>
                            <?php echo e(htmlspecialchars($visiteur['nom'] . ' ' . $visiteur['prenom'], ENT_QUOTES, 'UTF-8')); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </p>
            <p>
                <label for="annee">Annee :</label>
                <select id="annee" name="annee">
                    <?php $__currentLoopData = $annees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $annee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(htmlspecialchars($annee['annee'], ENT_QUOTES, 'UTF-8')); ?>" <?php if(($selection['annee'] ?? '') == $annee['annee'] && $typeRecherche == 'visiteur_annee'): ?> selected <?php endif; ?>>
                            <?php echo e(htmlspecialchars($annee['annee'], ENT_QUOTES, 'UTF-8')); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </p>
        </div>
        <div class="piedForm">
            <p>
                <input type="submit" value="Rechercher" />
                <button type="submit" name="export" value="xml">Exporter XML</button>
            </p>
        </div>
    </form>

    <h3>2) Frais par mois pour un visiteur</h3>
    <form action="<?php echo e(route('chemin_productionEtats_recherche')); ?>" method="post">
        <?php echo e(csrf_field()); ?>

        <input type="hidden" name="action" value="visiteur_mois" />
        <div class="corpsForm">
            <p>
                <label for="idVisiteurMois">Visiteur :</label>
                <select id="idVisiteurMois" name="idVisiteurMois">
                    <?php $__currentLoopData = $visiteurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visiteur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(htmlspecialchars($visiteur['id'], ENT_QUOTES, 'UTF-8')); ?>" <?php if(($selection['idVisiteurMois'] ?? '') == $visiteur['id'] && $typeRecherche == 'visiteur_mois'): ?> selected <?php endif; ?>>
                            <?php echo e(htmlspecialchars($visiteur['nom'] . ' ' . $visiteur['prenom'], ENT_QUOTES, 'UTF-8')); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </p>
            <p>
                <label for="mois">Mois :</label>
                <select id="mois" name="mois">
                    <?php $__currentLoopData = $lesMois; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mois): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(htmlspecialchars($mois['mois'], ENT_QUOTES, 'UTF-8')); ?>" <?php if(($selection['mois'] ?? '') == $mois['mois'] && $typeRecherche == 'visiteur_mois'): ?> selected <?php endif; ?>>
                            <?php echo e(htmlspecialchars($mois['numMois'] . '/' . $mois['numAnnee'], ENT_QUOTES, 'UTF-8')); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </p>
        </div>
        <div class="piedForm">
            <p>
                <input type="submit" value="Rechercher" />
                <button type="submit" name="export" value="xml">Exporter XML</button>
            </p>
        </div>
    </form>

    <h3>3) Montants par mois et visiteur pour un type de frais</h3>
    <form action="<?php echo e(route('chemin_productionEtats_recherche')); ?>" method="post">
        <?php echo e(csrf_field()); ?>

        <input type="hidden" name="action" value="type_frais" />
        <div class="corpsForm">
            <p>
                <label for="idFraisForfait">Type de frais :</label>
                <select id="idFraisForfait" name="idFraisForfait">
                    <?php $__currentLoopData = $typesFrais; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(htmlspecialchars($type['id'], ENT_QUOTES, 'UTF-8')); ?>" <?php if(($selection['idFraisForfait'] ?? '') == $type['id'] && $typeRecherche == 'type_frais'): ?> selected <?php endif; ?>>
                            <?php echo e(htmlspecialchars($type['id'] . ' - ' . $type['libelle'], ENT_QUOTES, 'UTF-8')); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </p>
        </div>
        <div class="piedForm">
            <p>
                <input type="submit" value="Rechercher" />
                <button type="submit" name="export" value="xml">Exporter XML</button>
            </p>
        </div>
    </form>

    <?php if($typeRecherche === 'visiteur_annee'): ?>
        <h3>Resultats - Frais par visiteur et annee</h3>
        <?php if(count($resultats) == 0): ?>
            <p>Aucun resultat.</p>
        <?php else: ?>
            <table class="listeLegere">
                <tr>
                    <th>Mois</th>
                    <th>Etat</th>
                    <th>Montant valide</th>
                    <th>Justificatifs</th>
                    <th>Date modif</th>
                </tr>
                <?php $__currentLoopData = $resultats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e(htmlspecialchars(substr($ligne['mois'], 4, 2) . '/' . substr($ligne['mois'], 0, 4), ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['libEtat'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['montantValide'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['nbJustificatifs'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['dateModif'], ENT_QUOTES, 'UTF-8')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <?php if($typeRecherche === 'visiteur_mois'): ?>
        <h3>Resultats - Frais par mois</h3>
        <?php if(count($resultats) == 0): ?>
            <p>Aucun resultat.</p>
        <?php else: ?>
            <table class="listeLegere">
                <tr>
                    <th>Id</th>
                    <th>Libelle</th>
                    <th>Quantite</th>
                    <th>Montant</th>
                    <th>Total</th>
                </tr>
                <?php $__currentLoopData = $resultats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e(htmlspecialchars($ligne['idFrais'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['libelle'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['quantite'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['montant'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['total'], ENT_QUOTES, 'UTF-8')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <?php if($typeRecherche === 'type_frais'): ?>
        <h3>Resultats - Montants par mois et visiteur</h3>
        <?php if(count($resultats) == 0): ?>
            <p>Aucun resultat.</p>
        <?php else: ?>
            <table class="listeLegere">
                <tr>
                    <th>Mois</th>
                    <th>Visiteur</th>
                    <th>Quantite</th>
                    <th>Montant</th>
                    <th>Total</th>
                </tr>
                <?php $__currentLoopData = $resultats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e(htmlspecialchars(substr($ligne['mois'], 4, 2) . '/' . substr($ligne['mois'], 0, 4), ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['nom'] . ' ' . $ligne['prenom'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['quantite'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['montant'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo e(htmlspecialchars($ligne['total'], ENT_QUOTES, 'UTF-8')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <?php if($xml): ?>
        <h3>Export XML</h3>
        <textarea rows="10" cols="80" readonly><?php echo e(htmlspecialchars($xml, ENT_QUOTES, 'UTF-8')); ?></textarea>
    <?php endif; ?>

    <h3>Gestion des visiteurs</h3>

    <h4>Ajouter un visiteur</h4>
    <form action="<?php echo e(route('chemin_productionEtats_recherche')); ?>" method="post">
        <?php echo e(csrf_field()); ?>

        <input type="hidden" name="action" value="visiteur_ajout" />
        <div class="corpsForm">
            <p><label for="id">Id :</label><input id="id" name="id" type="text" maxlength="4" required /></p>
            <p><label for="nom">Nom :</label><input id="nom" name="nom" type="text" maxlength="30" required /></p>
            <p><label for="prenom">Prenom :</label><input id="prenom" name="prenom" type="text" maxlength="30" required /></p>
            <p><label for="login">Login :</label><input id="login" name="login" type="text" maxlength="20" required /></p>
            <p><label for="mdp">Mot de passe :</label><input id="mdp" name="mdp" type="text" maxlength="20" required /></p>
            <p><label for="adresse">Adresse :</label><input id="adresse" name="adresse" type="text" maxlength="30" required /></p>
            <p><label for="cp">CP :</label><input id="cp" name="cp" type="text" maxlength="5" required /></p>
            <p><label for="ville">Ville :</label><input id="ville" name="ville" type="text" maxlength="30" required /></p>
            <p><label for="dateEmbauche">Date embauche :</label><input id="dateEmbauche" name="dateEmbauche" type="date" required /></p>
        </div>
        <div class="piedForm">
            <p><input type="submit" value="Ajouter" /></p>
        </div>
    </form>

    <h4>Modifier un visiteur</h4>
    <form action="<?php echo e(route('chemin_productionEtats_recherche')); ?>" method="post">
        <?php echo e(csrf_field()); ?>

        <input type="hidden" name="action" value="visiteur_modif" />
        <div class="corpsForm">
            <p>
                <label for="idVisiteurModif">Visiteur :</label>
                <select id="idVisiteurModif" name="idVisiteurModif">
                    <?php $__currentLoopData = $visiteurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visiteur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(htmlspecialchars($visiteur['id'], ENT_QUOTES, 'UTF-8')); ?>">
                            <?php echo e(htmlspecialchars($visiteur['nom'] . ' ' . $visiteur['prenom'], ENT_QUOTES, 'UTF-8')); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </p>
            <p><label for="nomModif">Nom :</label><input id="nomModif" name="nom" type="text" maxlength="30" required /></p>
            <p><label for="prenomModif">Prenom :</label><input id="prenomModif" name="prenom" type="text" maxlength="30" required /></p>
            <p><label for="loginModif">Login :</label><input id="loginModif" name="login" type="text" maxlength="20" required /></p>
            <p><label for="mdpModif">Mot de passe :</label><input id="mdpModif" name="mdp" type="text" maxlength="20" required /></p>
            <p><label for="adresseModif">Adresse :</label><input id="adresseModif" name="adresse" type="text" maxlength="30" required /></p>
            <p><label for="cpModif">CP :</label><input id="cpModif" name="cp" type="text" maxlength="5" required /></p>
            <p><label for="villeModif">Ville :</label><input id="villeModif" name="ville" type="text" maxlength="30" required /></p>
            <p><label for="dateEmbaucheModif">Date embauche :</label><input id="dateEmbaucheModif" name="dateEmbauche" type="date" required /></p>
        </div>
        <div class="piedForm">
            <p><input type="submit" value="Modifier" /></p>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('modeles/visiteur', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\Laragon_portable\www\gsbLaravel\resources\views/etatFraisGestion.blade.php ENDPATH**/ ?>