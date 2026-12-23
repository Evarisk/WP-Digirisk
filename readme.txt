=== Digirisk ===
Contributors: Evarisk
Tags: document unique, evaluation des risques, risques professionnels, digirisk, evarisk
Donate link: https://evarisk.com/logiciel-document-unique/
Requires at least: 4.7
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 7.7.8
License: AGPLv3
License URI: https://www.gnu.org/licenses/agpl-3.0.html

Avec Digirisk, réalisez de façon simple et intuitive le Document Unique de votre entreprise.

== Description ==

Le plugin Digirisk vous permet de réaliser, de façon simple et intuitive, le Document Unique de votre entreprise. Associé à la puissance de WordPress MU, Digirisk permet de gérer les DUER pour un ensemble de sociétés. Ce point est pratique pour les consultants, les groupes etc...
Digirisk permet aussi la gestion des données liées à la sécurité de votre personnel tel que :
-La gestion des EPIs
-L'historique des causeries sécurité
Digirisk génére automatique :
-Affichage légal
-Impression du DUER

== Installation ==

L'installation du plugin peut se faire de 3 façons :

* Méthode 1 : Vous WordPress (sans acces internet)

1. Téléchargez `digirisk_VX.X.X.zip`
2. Uploader le dossier `digirisk` dans le répertoire `/wp-content/plugins/`
3. Activer le plugin dans le menu `Extensions` de Wordpress

* Méthode 2 : Vous WordPress (avec un acces internet)

1. Rechercher l'extension Digirisk à partir du menu "Extension" de Wordpress
2. Lancer l'installation du plugin

* Méthode 3 : Vous n'avez pas WordPress

1. Vous pouvez télécharger sur notre site une version executable

== Frequently Asked Questions ==

Question 1 : Le logiciel d'évaluation des risques Digirisk est t'il totalement gratuit ?

Oui le logiciel est totalement gratuit, il est publié sous une licence Publique Générale Affero (GNU). Ce programme est libre et gratuit en (Open Source), vous pouvez le redistribuer et/ou le modifier selon les termes de la Licence Publique Générale Affero GNU publiée par la Free Software Foundation.

Question 1.1 : Je suis consultant est ce que je peux utiliser Digirisk

Oui le logiciel est totalement gratuit. Vous pouvez l'utiliser pour vos clients et leur fournir les documents générer par Digirisk ainsi que le logiciel s'il le demande.

Question 2 : La version 5 du logiciel va t'elle continué d'évoluer ?

Non, cette version est stable mais nous ne la ferons plus evoluer. Nous étions trop souvent bloqué sur des principes théoriques c'est la raison pour laquelle nous avons lancé la version 6

Question 3 : Peut t'on importer les informations à partir du logiciel en version 5

Lors de l'installation de l'extension Digirisk si vous aviez déjà installé la version 5 il vous sera proposé de transférer les données existantes vers la nouvelle interface.

== Screenshots ==

1. Installation : nom de la société et données par défaut / Setup: company name and default data
2. Utilisateurs de la société / Company users
3. Interface principale : informations de la société / Main interface: company information
4. Création d'un nouveau risque / New risk creation
5. Risques d'une unité de travail / Risks of a work unit
6. Listing de tous les risques / List of all risks
7. Évaluateurs d'une unité de travail / Risk assessors of a work unit
8. Ajout d'une signalisation / Adding a safety sign
9. Signalisations d'une unité de travail / Safety signs of a work unit
10. Génération et téléchargement des fiches d'unité de travail / Work unit sheets
11. Génération du Document Unique (DUER) / Risk assessment document generation
12. Liste des DUER générés / Generated risk assessment documents
13. Exemple de DUER généré au format ODT / Sample generated document (ODT)
14. Registre des accidents / Accident register
15. Bibliothèque des causeries sécurité / Safety talk library
16. Plan de prévention / Prevention plan

== Changelog ==

* Veillez à bien sauvegarder vos données avant d'effectuer une mise à jour du plugin

= Version 7.7.8 =

- Fix : Compatibilité PHP 8.0 à 8.5. Les pages Réglages, Informations, Permis de feu et Plan de prévention ainsi que les exports vers Digirisk Dolibarr ne s'interrompent plus sur une erreur fatale.
- Fix : Compatibilité WordPress 6.7 et suivants. Les traductions sont chargées au bon moment.
- Fix : Les photos ajoutées à un risque, une unité de travail ou un groupement sont de nouveau associées, et la galerie s'ouvre correctement.
- Fix : La dissociation d'une photo depuis la galerie fonctionne.
- Fix : La photo apparaît dans l'en-tête d'une unité de travail ou d'un groupement et dans le listing de risque.
- Fix : Une signature non renseignée laisse un emplacement vide dans les documents générés.
- Fix : Les accidents, causeries, permis de feu, plans de prévention et évaluateurs restent consultables quand un utilisateur cité a été supprimé.
- Fix : Un document dont le modèle est introuvable n'interrompt plus la page, et les fiches de causerie peuvent être régénérées.
- Fix : L'analyse des risques s'affiche dès l'ouverture de l'onglet Informations.
- Chore : Testé avec WordPress 7.2 et PHP 7.4, 8.0, 8.4 et 8.5. PHP 7.4 est désormais le minimum requis.

= Version 7.7.7 =

- Fix : Compatibilité PHP 8.1+ / 8.3 (`util.helper.php`, `class-society-action.php`, sous-module `eo-framework`).
- Security : Contrôles de droits et listes blanches sur les réglages, import/export, routes REST (`eo_model_check_cap`, `Child_Action`) et `unserialize()`.
- Chore : Testé jusqu'à WordPress 7.2.

= Version 7.7.6 =

- Add : Archive GP/UT sur l'exportation + indexation du tableau pour construire l'export.

= Version 7.7.5 =

- Add : Exportation global de Digirisk WP vers Digirisk Dolibarr.
- Add : Exportation des signalisations de Digirisk WP vers Digirisk Dolibarr.

= Version 7.7.4 =

- fix : Fichier JS manquant pour exécuter l'action de téléchargement des fichiers d'exportation.

= Version 7.7.3 =

- Add : Exportation de l'arborescence et des risques de Digirisk WP vers Digirisk Dolibarr.

= Version 7.7.2 =

- Fix : Erreur duplication d'image pendant la création des nouvelles signalisations.

= Version 7.7.1 =

- Fix : Erreur pendant la création des nouvelles signalisations.

= Version 7.7.0 =

- Add : Ajout des nouvelles signalisations en accord avec l'ed885 de l'INRS.
- Fix : Problème d'affichage lorsque l'on navigué sur la page information d'un GP ou d'un UT.

= Version 7.6.6 =

- Add : Ajout d'un champ description pour un GP ou une UT.

= Version 7.6.5 =

- Fix : Affichage des commentaires de risque dans le listing de risques.

= Version 7.6.4 =

- Fix : Fichier backend.min.js.

= Version 7.6.3 =

- Fix : Correction d'un problème lié au JQuery depuis la mise à jour Wordpress 5.6.

= Version 7.6.2 =

- Listing de risques : Mise à jour en masse fonctionnelle
- Traductions

= Version 7.6.1 =

- Autres : Corrections sur le logo des protections.
- Evaluateur : Corrections sur la date de l'évaluation.
- GP/UT : Corrections sur les photos qui ne s'affichaient plus.

= Version 7.6.0 =

- Autres: Corrections orthographiques, ajout du picto Digirisk au menu de WordPress
- Evaluateur: Changement de l'interface utilisateur 
- Accident: Changement de l'interface utilisateur, correction de l'erreur lors de la suppression d'un commentaire
- Documents: Correction de l'erreur lors de la génération d'un document contenant des images encodées avec un accent 
- Task-manager: Le lien entre Digirisk et Task Manager est rétabli
- Permis de feu: Amélioration de l'interface utilisateur
- Plan de prévention: Amélioration de l'interface utilisateur, ajout d'une limite d'un an aux plan de prévention
- Statistiques: Correction des statistiques affichées, correction de l'erreur lors de la génération des csv liés aux statistiques
- Réglages: Changement de l'interface utilisateur
- Causerie: Changement de l'interface utilisateur, correction de l'erreur lors de la signature d'une causerie empêchant de passer à l'étape suivante
- Documents Générés: Ajout de la date et de l'heure de génération des documents (Fiche GP, UT, listing des risques, etc.)
- GP/UT: Report de la date du dernier accident et du nombre de jours sans accident sur la page d'accueil

= Version 7.5.4 =

Correction de divers bugs sur les Causerie.

= Version 7.5.3 =

* 39694 - Correction de divers bugs : Setting, Media, Installation de Digirisk.
* 39934 - Nouvelle fonctionnalité : Création d'un onglet statisques pour visualiser différentes concernant la société.
		- Ajout d'un fichier CSV en lien avec les statisques.
* 38194 - Amélioration du responsive sur divers éléments.

= Version 7.5.2 =

* 38339 - Correction de divers bugs: Plan de prévention, permis de feu, causerie et accident

= Version 7.5.1 =

* 37141 - Document: Correction de la génération du document "permis de feu".
* 37074 - Autres: Correction ortographique de "Orgnisation des UT" vers Organisation des UT. 
* 37075 - Multisite: Navigation entre les différentes instances de DigiRisk améliorée.
* 37076 - Causerie: La bibliothèque des causeries est de nouveau fonctionnel.
* 37077 - DU: Remise en place de l'ordre de l'arbre de navigation.

= Version 7.5.0 =

* 36975 - Arbre de navigation: Chargement différé des groupements et unités de travail.
* 36897 - Plan prévention: Mise à jour du modèle ODT.
* 35843 - Général: Mise en place d'un nouveau menu pour toute l'application DigiRisk.
* 35427 - Outils -> Modèles ODT: Correction d'une erreur fatale empéchant l'affichage de la page.
* 36702 - Permis de feu: Mise en place de l'interface.

= Version 7.4.0 =

* 35381 - Permis de feu: Création de la page / Possibilité de télécharger le pdf.
* 35383 - Plan de prévention: Création de la page / Possibilité de télécharger le pdf.
* 35384 - Causerie Import: Nouvelle interface d'import d'une causerie.
* 35385 - Digirisk Configuration : Nouvelle interface de configuration de Digirisk.
* Ajout d'une petite musique caché *

= Version 7.3.0 =

* 32669 - Causerie: Possibilité de sauter l'étape de la création d'une tâche.
* 31804 - Causerie: Ajout d'une tâche pour les actions de la causerie.
* 31803 - Causerie: Ajout des flèches dans le diaporama pour naviguer.
* 28525 - Causerie: Ajout d'un import de d'un modèle de causerie.
* 25971 - Causerie: Possibilité de revenir à l'étape précédente.
* 24614 - Accident: Enlève la chaine de texte "N/A" dans la colonne "REF".
* 19363 - Causerie: Possibilité de supprimer une causerie en cours.
* 12920 - Informations: Mise à jour des indicateurs.
* 32667 - DigiRisk: Modification de l'icône pour créer un listing de risque.
* 32656 - Frontend: Les commentaires de DigiRisk n'apparaissent plus.

= Version 7.2.0 =

* 31023 - Correction de la taille des champs dans l'interface des accidents.
* 31024 - Correction de l'interface pour déplacer un risque.
* 31025 - Correction des risques présents dans le DUER alors qu'ils étaient attachés à un GP/UT supprimé.
* 31303 - Ajout de l'onglet "Informations".

= Version 7.1.2 =

* 25670 - Correction de l'ordre des risques dans le DUER et le listing des risques.

= Version 7.1.1 =

Corrections

* 25655 - Correction du bouton créer une unité de travail qui ne fonctionnait plus.
* 25658 - Correction de la recherche des évaluateurs.
* 25663 - Correction: Ajout des UT et GP avec une somme de cotation à 0 dans le tableau 3.7.5 du DUER.

= Version 7.1.0 =

Améliorations

* 22464 - Ajout d'une fonctionnalité pour déplacer un risque vers une autre entité (GP ou UT).
* 24101 - La page "Causerie" est de nouveau accessible.
* 24200 - Ajout d'un tableau permettant de visualiser où un utilisateur est affecté. Ce tableau est accessible dans la page "DigiRisk" dans le sous menu "Utilisateur" de WordPress.
* 24452 - La taille des photos dans les documents font maintenant 9 cm.
* 24611 - Les champs "commentaire" s'ajuste en hauteur selon leur contenu.

Corrections

* 24444 - Les sauts à la ligne des commentaires sont maintenant pris en compte dans le DUER. (https://github.com/Evarisk/Digirisk/issues/62)
* 24445 - Le titre dans le bandeau supérieure de l'application n'est plus forcé en majuscule.

= Version 7.0.2 =

Corrections

* 24376 - Correction de la mauvaise couleur pour une cotation supérieure à 80.
* 24377 - Correction du bug empêchant l'affichage du bouton "Mettre à jour le profil" dans la page "Votre profil" de WordPress.

= Version 7.0.1 =

Corrections

* 22924 - Correction du mot clé {reference} dans l'ODT listing de risque.

= Version 7.0.0 =

* 15032 - Mise à jour EO Framework 1.0.0.

Améliorations

= Version 6.4.4 =

Corrections

* 13388 - Remise en place des DUER sous les GP. L'onglet s'appelle "Liste des risques" pour le moment.
* 13286 - Remise en place du trie par cotation dans la page risque.
* 12533 - Remise en place de la fonctionnalité d'exportation/importation.
* 13744 - Remise en place de l'affichage des anciens fichier générés corrompues.

= Version 6.4.3 =

Corrections

* 13305 - Correction génération DUER.

= Version 6.4.2 =

Corrections

* 13300 - Correction création de risque.

= Version 6.4.1 =

Corrections

* 13297 - Prise en compte des sites hors connexion.

= Version 6.4.0 =

Améliorations

* 10067 - Rangement des catégories de risque dans l'ordre du document ED840.
* 11865 - Mise à jour graphique de l'arbre de navigation.
* 11909 - Ajout de la page "Accident" dans le menu DigiRisk.

= Version 6.3.4 =

Corrections

* 12189 - Ajout automatiquement la capacité "manage_digirisk" aux abonnés.

= Version 6.3.3 =

Corrections

* 12032 - Correction des actions correctives.

= Version 6.3.2 =

Corrections

* 11944 - La notification du change log n'apparait plus quand l'utilisateur à fermer la notification.
* 11945 - L'organiseur met à jour correctement selon l'arborescence donnée par l'utilisateur.

= Version 6.3.1 =

Corrections

* 11575 - Trie des évaluateurs par date d'affectation.
* 11623 - Trie de la cotation dans le DUER.
* 11625 - Trie de la cotation dans la page "Risque".
* 11848 - Remise en place des actions correctives.
* 11863 - Correction problème lors de l'affectation d'un évaluateur.

= Version 6.3.0 =

Améliorations

* 11294 - Nouvelle interface navigation.
* 11295 - Ajout de l'entité "Société".
* 11296 - Ajout de nouvelle ODT pour les accidents de travail bénins.
* 11508 - Adaptation mobile.

= Version 6.2.9.1 =

Corrections

* 8975 - Inversion de picto suite -> Correction du module de mise à jour.

= Version 6.2.9.0 =

Améliorations

* 8410 - Réglages: Ajout des risques prédéfinis. (Personnalisable)
* 8417 - Utilisateurs: Renommes l'onglet en "Utilisateurs DigiRisk".
* 8420 - Page installation: Mise à jour des textes lors de l'installation de DigiRisk.
* 8491 - Général: Renommes "Préconisation" en "Signalisation".
* 8577 - Ajout du module de Mise à jour.

Corrections

* 8408 - Document: Mise à jour de la fiche de poste afin d'afficher correctement les signalisations.


= Version 6.2.8.0 =

Améliorations

* 7645 - Application: Ajout de l'identifiant parent dans les tâches des actions correctives.
* 7717 - DUER: Ajout du trie par identifiant dans le tableau du chapitre 3.5.2.
* 7719 - Page risques: La nombre de risque affiché par défaut est passé de 2 à 20.
* 7726 - Page installation: Refonte de la page installation.
* 7792 - Général: Mise à jour des modèles des documents (DUER, fiche de groupement et fiche de poste).

Corrections

* 7633 - Le bouton "+" de l'ajout d'une unité de travail passe en grisé si le texte est vide dans le champ "Nouvelle unité de travail".
* 7710 - Application: Le texte "Cot.." est remplacé par "Cot".
* 7747 - Application: Le bouton pour crée un groupement réagis sur tout la carré ou se trouve le bouton "+".
* 7765 - Application: Une barre déroulante a été ajouté dans la popup détaillant les étapes de la génération du DUER pour les cas ou le texte était plus grand que celle-ci.
* 7766 - Document: La dimension des photos est passée de 2 à 9 centimètres dans la fiche de poste et de groupement.

= Version 6.2.7.0 =

Améliorations

* 4795 - Application: Récupères les dernières informations du dernier DUER pour remplir les champs dans le tableau d'édition.
* 5284 - Page installation: Ajout d'un diaporama lors de l'installation de DigiRisk à l'étape 2 "Composants".
* 7636 - Application: Ajout d'une barre de scrolling dans les tâches correctives.
* 7676 - Page risques: Le champ de saisie des commentaires est désormais plus grand.
* 7678 - Page risques: Le nombre de risque affiché par page est maintenant personnalisable grâce au bouton "Options de l'écran".

Corrections

* 7012 - Application: La version des documents (DUER, Fiche de groupement, Fiche de poste, affichage légal) s'incrémente correctement.
* 7286 - Application: Correction "Quot" en "Cot."
* 7632 - Application: Lors de l'ajout d'une image au format 16:9, celle-ci n'était pas carré. Ce problème est résolu.

= Version 6.2.6.0 =

Améliorations

* 4155 - Page outils: Ajout de l'export au format CSV de tous les risques.
* 4158 - Général: Ajout des changements d'état sur les boutons d'enregistrement.
* 4523 - Page utilisateur: Modification de la couleur des utilisateurs.
* 5840 - Page risques: Ajout de la pagination dans la page des tous les risques.
* 6298 - Application: Affiches le résultat de la méthode d'évaluation Evarisk en temps réel dans la popup.
* 6611 - Général: Compatibilité IE.
* 6817 - Task Manager: Affichages de toutes les tâches correctives dans le tableau de bord de Task Manager.
* 6993 - Application: Rajout de la durée de l'entretien des évaluateurs dans la fiche de groupement.
* 7124 - Application: Rajout du champ "Modalités d'information" dans l'affichage légal.
* 7127 - Document: Mise à jour du modèle de l'affichage légal en fonction du texte de loi avec helvetica.

= Version 6.2.5.2 =

Correction

* Correction d'une erreur lors de l'activation du plugin.

= Version 6.2.5.1 =

Correction

* Suppression de fichier inutile.

= Version 6.2.5.0 =

Améliorations

* 6477 - Mise à jour de l'apparence de l'application
* 6809 - Les tâches correctives complétées sont maintenant affichées correctement.
* 6886 - La date d'embauche a été supprimée.

= Version 6.2.4.0 =

Améliorations

* 6662 - Déplacer un groupement ou une unité de travail

= Version 6.2.3.0 =

Améliorations

* 6205 - Application: ajout de plusieurs requêtes pour générer le DUER.
* 6217 - Page outils: ajout d'un bouton permettant de réintialiser les modèles utilisés lors de la génération d'un document de tout type.
* 6218 - Page outils: ajout de l'historique des modèles.
* 6307 - Page outils: ajout des titres manquants pour la personnalisation des modèles.
* 6308 - Application onglet "document unique": ajout de deux pictos pour la localisation et le destinataire.
* 6309 - Application galerie d'image: ajout de la possibilité de supprimer une image.

= Version 6.2.2.1 =

Corrections

* 6105 - Correction de la méthode évaluation Evarisk: Lors de la deuxième ouverture de la popup, le chargement ne bloque plus la fenêtre
* 6106 - L'association de l'image lors de la création d'un risque est maintenant fonctionnelle
* 6107 - Le champ de texte dans les popups des DUER sont maintenant redimensionnable
* 6112 - Le clique en dehors d'un élement de style "popup" ou "toggle" permet maintenant de fermer l'élement

= Version 6.2.2.0 =

Améliorations

* 5891 - Mise à jour du modèle ODT du document unique en version 17
* 6032 - Ajout de l'onglet "Configuration" dans les unités de travail

Corrections

* 5922 - Le module d'export et d'importation de donnée est à nouveau disponible

= Version 6.2.1.2 =

Corrections

* 5885 - Remise en place de la fonctionnalité pour personnaliser ses modèles ODT

= Version 6.2.1.1 =

Corrections

* 5794 - Page utilisateur: La touche entrée sur la modification du domaine de l'email ne crée plus un utilisateur
* 5811 - Organiseur: On ne peut plus déplacer un groupement dans un groupement contenant des unités de travail
* 5815 - On ne peut plus créer d'unité de travail dans un groupement contenant des groupements enfant

= Version 6.2.1.0 =

Améliorations

* 5680 - Mise à jour du DUER
* 5676 - Mise à jour du ZIP
* 5664 - Mise à jour de l'interface pour afficher les affichages légaux
* 5655 - Mise à jour de l'interface pour générer une fiche d'unité de poste
* 5654 - Mise à jour de l'interface pour générer une fiche de groupement
* 5631 - Migration des documents
* 5519 - Ajout de détail lors de l'installation de DigiRisk

Corrections

* 5591 - Corrections d'un problème d'affichage des commentaires des risques dans la fiche de groupement et la fiche d'unité de travail

= Version 6.2.0.2 =

Corrections

* 5526 - Erreur lors de la création des recommendations par défaut

= Version 6.2.0.1 =

Corrections

* 5523 - Erreur lors de l'affichage des unités de travail

= Version 6.2.0.0 =

Améliorations

* 5472 - Ajout de la page "Organiseur" permettant la possibilité de trier ses groupements

= Version 6.1.9.1 =

Corrections

* 5471 Fixes transfert

= Version 6.1.9.0 =

Améliorations

* 5392 - Refonte de l'interface des documents
* 5410 - L'interface des EPI est devenue une page
* 5424 - Migration des anciens DUER

Corrections

* 5436 - Fix: L'auteur des commentaires lors de la création d'un risque

= Version 6.1.8.1 =

Corrections

* 5379 - Installeur

= Version 6.1.8.0 =

Améliorations

* 5374 - Charge tous les scripts JS et CSS que si nous sommes sur une page "Digirisk"
* 5375 - Ajout de la checkbox dans la page "Tous les risques"

Corrections

* 5378 - DUER: Fix la génération

= Version 6.1.7.0 =

Améliorations

* 5283 - Page risque: Liste tous les risques

Corrections

* 5288 - Pagination des documents

= Version 6.1.6.4 =

Corrections

* Correctif pour debian

= Version 6.1.6.3 =

Corrections

* Fixes le problème lors de l'activation

= Version 6.1.6.2 =

Corrections

* Corrections modèles

= Version 6.1.6.1 =

Corrections

* Erreur lors de l'installation

= Version 6.1.6.0 =

Améliorations

* 4684 - Ajout des EPI dans les unités de travail
* 5047 - Ajout de la regénération des document ODT
* 5049 - La fenêtre de la méthode d'évaluation "Evarisk" peut être fermé en cliquant en dehors
* 5051 - Modification du document unique modèle
* 5053 - Pagination dans la liste des documents
* 5056 - Mise à jour de la bibliothèque des médias
* 5070 - Ajout des numéros de téléphone par défaut dans l'affichage légal

Corrections

* 5071 - Le responsable à prévenir est maintenant affiché dans l'affichage légal

= Version 6.1.5.10 =

Corrections

* 4921 - Général: Correction de la régénération des documents

= Version 6.1.5.9 =

Corrections

* 4910 - Import: Les dangers sont maintenant correctement importés
* 4911 - Import: Les risques ne sont plus dupliqués

Améliorations

* 4902 - Import: Utilisateur dans les commentaires
* 4912 - DUER: Les risques dans le tableau du chapitre 3.7.5 "Les résultats de la hiérarchisation par risque total" sont maintenant triés par ordre de cotation

= Version 6.1.5.8 =

Corrections

* 4899 - Général: Suppression des fichiers inutiles

= Version 6.1.5.7 =

Corrections

* 4897 - Général: Correction de la page blanche

= Version 6.1.5.6 =

Améliorations

* 4716 - Page tansfert: Reprise du transfert des données opérationnelles
* 4725 - Page outils: Ajout de l'exportation d'un modèle/Ajout de l'importation d'un modèle
* 4837 - Page digirisk: La suppression du GP1 est autorisé
* 4838 - Page paramètres: Configuration des préfixes
* 4739 - Général: Mise en place du nouveau moteur de modèle
* 4794 - Général: Traductions supplémentaires

Corrections

* 4815 - Général: Internet explorer est maintenant opérationel
* 4822 - Risque: Ajout d'un commentaire à la date antérieur à aujourd'hui ne rend plus la date erroné
* 4833 - Général: Correction orthographique
* 4836 - Exportation: Correction du lien généré de l'export
* 4840 - Importation: les identifiants sont préservés lors de l'importation d'un modèle

= Version 6.1.5.5 =

Améliorations

* 4701 - Renommes recommendation en recommadation
* 4702 - Renommes le placeholder "Write groupment name or number here" en "Transférer vers un groupement"
* 4703 - Renommes le nom du fichier généré du DUER
* 4704 - Renommes le bouton "Génerer l'affichage légal" en "Générer l'affichage légal A3 et A4"
* 4705 - Modification de la recherche des utilisateurs et des évaluateurs

= Version 6.1.5.4 =

Améliorations

* 4674 - Minify le JavaScript

= Version 6.1.5.3 =

Corrections

* 4665 - Ordre des fichiers JavaScript

= Version 6.1.5.2 =

Corrections

* 4656 - Suppression des fichiers inutiles

= Version 6.1.5.1 =

Corrections

* 4639 - Problème de transfert

= Version 6.1.5.0 =

Améliorations

* 4473 - Général: Le plugin est prêt à la traduction sur wordpress.org
* 4472 - Général: Le JavaScript est séparé
* 4468 - Général: Modification des templates ODT pour l'affichage légal: A3 et A4
* 4467 - Général: Modification de la liste des documents
* 4442 - Affichage légal: Mis à jour du document
* 4441 - Affichage légal: Mis à jour du formulaire
* 4429 - Risque: Upload des images sans passer en mode édition
* 4427 - Général: Ajout d'infobulle pour expliquer certains boutons
* 4424 - Général: Mise à jour des traductions
* 4421 - Risque: La mise en forme des commentaires a été mise à jour
* 4420 - Risque: Envoie des formulaires automatiquement
* 4419 - Général: Modification du bouton + pour ajouter un risque
* 4418 - Risque: L'affichage du danger format image
* 4417 - Risque: La cotation et la date sont obligatoires pour valider le formulaire
* 4416 - Risque: Ajout d'un + sur le bouton pour upload les images

Corrections

* 4459 - Outils: Compilation de la liste des identifiants des risques dans les éléments
* 4422 - Génération des rapports au format ODT compatible avec les caractères spéciaux

= Version 6.1.4.0 =

Améliorations

* 4384 - Groupement : Ajout des évaluateurs sur le groupement

Corrections

* 4398 - Formulaire de génération de l'affichage légal
* 4397 - Sauvegarde de la cotation des risques selon le process utilisé lors de l'évaluation
* 4396 - Affichage sur la version 5.3.3 de php

= Version 6.1.3.0 =

* 4352 - Général : Ajout du modèle de donnée opening_time
* 4351 - Général : Ajout du shortcode pour gérer le formulaire des horaires d'ouverture
* 4350 - Groupement : Génération de l'affichage légal
* 4349 - Général : Ajout du modèle du document affichage_legal.odt
* 4332 - Général : Mise à jour des traductions
* 4330 - Général : Ajout d'un champ pour déplacer un groupement ou une unité de travail.
* 4329 - Groupement : Ajout de l'affichage légal.

= Version 6.1.2.0 =

* 4328 - Groupement : Ajout d'un onglet configuration.
* 4333 - Installeur : Par défaut, seulement le champ "nom de la société" est affiché.
* 4334 - Groupement : On peut ajouter un utilisateur en tant que responsable de celui-ci.

= Version 6.1.1.0 =

* 4315 - Suppression de la vignette vide lors de la modification d'un risque avec la méthode d'évaluation digirisk simple.
* 4314 - Affichage du niveau de la cotation d'un risque sur les vignettes de cotation.
* 4304 - L'auteur d'un commentaire sur un risque est affiché.
* 4303 - Le bouton "supprimer" a été rajouter sur un commentaire d'un risque.
* 4307 - Génération DUER : Les unités de travail directement affectées au groupement sont maintenant générées.
* 4302 - Génération d'une fiche d'unité : Les accolades ne sont plus présent sur le tableau des utilisateurs ayant était affecté à une unité de travail.
* 4297 - La recherche d'utilisateur est maintenant fonctionnelle.
* 4296 - Impossible de créer une unité de travail vide.
* 4295 - Interface rapide : Ajout d'un crayon pour enregistrer le domaine de l'email.
* 4293 - Interface rapide : L'email n'est plus modifié automatiquement.

= Version 6.1.0.0 =

* 4257 - Impression des fiches de groupement / Print group sheet

= Version 6.0.0.0 =

L'intégration à wordpress est plus poussée. Dans la version 6.0.0.0 toutes les données liées à l'extension sont intégrées dans wordpress, il n'y a plus de table créée dans la base de données.


== Upgrade Notice ==

= Version 6.0.0.0 =

Vous devez désactiver l'extension Evarisk 5.X.X.X si celle ci est déjà installée sur votre site

== Contactez l'auteur ==

dev@evarisk.com
