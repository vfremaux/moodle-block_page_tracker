<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Block Page Tracker Language File
 *
 * @package    block_page_tracker
 * @author     Valery Fremaux (valery.fremaux@gmail.com)
 * @copyright  2016 onwards Valery Fremaux (valery.fremaux@gmail.com)
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

$string['alllevels'] = 'Tous les niveaux';
$string['allowlinks'] = 'Génère des liens';
$string['allowlinks_help'] = 'Les liens ne seront générés que sur des pages déjà vues si cette option est active, car les items pourraient être affichés à des utilisateurs qui n\'en ont pas le droit d\'accès.';
$string['blockname'] = 'Sommaire de cours';
$string['configdefaultallowlinks'] = 'Générer les liens (défaut)';
$string['configdefaultallowlinks_desc'] = 'Valeur par défaut s\'appliquant à toute nouvelle instance';
$string['configdefaultdepth'] = 'Profondeur (défaut)';
$string['configdefaultdepth_desc'] = 'Valeur par défaut s\'appliquant à toute nouvelle instance';
$string['configdefaulthideaccessbullets'] = 'Cacher les marques d\'accès (défaut)';
$string['configdefaulthideaccessbullets_desc'] = 'Valeur par défaut s\'appliquant à toute nouvelle instance';
$string['configdefaulthidedisabledlinks'] = 'Cacher les liens inactifs (défaut)';
$string['configdefaulthidedisabledlinks_desc'] = 'Valeur par défaut s\'appliquant à toute nouvelle instance';
$string['configdefaultstartpage'] = 'Page de démarrage par défaut (positions generiques)';
$string['configdefaultstartpage_desc'] = 'Les choix génériques pour le début de la hiérarchie de pages';
$string['configdefaultusemenulabels'] = 'Utiliser les noms de sommaire (défaut)';
$string['configdefaultusemenulabels_desc'] = 'Valeur par défaut s\'appliquant à toute nouvelle instance';
$string['configdefaultusemenulabels_help'] = 'Si cette option est active, les noms affichés dans le bloc sont les noms préparés  pour les items de sommaire. Sinon, ce sera le nom longs de la page';
$string['configtitle'] = 'Titre du sommaire (laisser vide pour le titre standard).';
$string['depth'] = 'Profondeur';
$string['displayerror'] = 'Une erreur est intervenue lors de la construction du contenu.';
$string['donotmask'] = 'Ne pas masquer';
$string['errorcorruptedtree'] = 'L\'arborescence des pages de ce cours semble corrompue (références de parenté circulaires ou anormalement profondes). Le sommaire ne peut pas être construit. Lancez le contrôle d\'intégrité des données du format page.';
$string['errormissingpage'] = 'La page de départ de ce menu semble avoir été supprimée. Vous devez reconfigurer le sommaire.';
$string['hideaccessbullets'] = 'Cacher les marques d\'accès';
$string['hidedisabledlinks'] = 'Cacher complètement les liens désactivés';
$string['initiallyexpanded'] = 'Niveaux intiallement ouverts';
$string['maskabove'] = 'Masquer au dessus de ce niveau';
$string['page_tracker:accessallpages'] = 'Voit les liens pour vers toutes les pages';
$string['page_tracker:addinstance'] = 'Peut ajouter une instance';
$string['parent'] = '-- La page parente';
$string['pluginname'] = 'Sommaire de cours';
$string['pluginname_help'] = 'Pour afficher un sommaire de cours complet ou partiel dans un cours au format "page".';
$string['root'] = 'Racine du cours';
$string['self'] = '-- La page courante';
$string['selfupper'] = '-- Navigation supérieure et arbre courant';
$string['showanyway'] = 'Toujours montrer';
$string['showanyway_help'] = 'Si activé, toutes les entrées de pages seront visibles dans le sommaire, que l\'utilisateur  y ait accès ou non.';
$string['startpage'] = 'Page de départ';
$string['upgradepagetrackerconfig'] = 'Mise à niveau des configurations des Sommaires de cours';
$string['usemenulabels'] = 'Utiliser les noms de sommaire';
$string['yesonvisited'] = 'Uniquement sur les pages déjà vues';
