
    <?php $__env->startSection('menu'); ?>
<div id="menuGauche">
            <div id="infosUtil">
             </div>  
               <ul id="menuList">
                   <li >
                    <strong>Bonjour <?php echo e($Gestionnaire['nom'] . ' ' . $Gestionnaire['prenom']); ?></strong>
                      </li>
                  <li class="smenu">
                     <a href="<?php echo e(route('chemin_productionEtats')); ?>" title="Produire états de frais ">Saisie fiche de frais</a>
                  </li>
                  <li class="smenu">
                    <a href="<?php echo e(route('chemin_deconnexion')); ?>" title="Se déconnecter">Déconnexion</a>
                  </li>
                </ul>
        </div>
    <?php $__env->stopSection(); ?> 
 
<?php echo $__env->make('modeles/visiteur', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Laragon_portable\www\gsbLaravel\resources\views/sommairegestionnaire.blade.php ENDPATH**/ ?>