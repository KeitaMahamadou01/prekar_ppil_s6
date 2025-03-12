<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
<<<<<<< HEAD
        '/gestion/offre' => [[['_route' => 'app_gestion_offre', '_controller' => 'App\\Controller\\GestionOffreController::index'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home_page', '_controller' => 'App\\Controller\\HomePageController::index'], null, null, null, false, false, null]],
        '/offre' => [[['_route' => 'app_offre_list', '_controller' => 'App\\Controller\\OffreDeLocationController::index'], null, null, null, false, false, null]],
        '/offre/new' => [[['_route' => 'app_offre_create', '_controller' => 'App\\Controller\\OffreDeLocationController::new'], null, null, null, false, false, null]],
        '/profile' => [[['_route' => 'app_page_profil_utilisateur', '_controller' => 'App\\Controller\\PageProfilUtilisateurController::index'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/verify/email' => [[['_route' => 'app_verify_email', '_controller' => 'App\\Controller\\RegistrationController::verifyUserEmail'], null, null, null, false, false, null]],
        '/reservation' => [[['_route' => 'reservation_index', '_controller' => 'App\\Controller\\ReservationController::index'], null, ['GET' => 0], null, false, false, null]],
        '/reservation/paiement' => [[['_route' => 'reservation_paiement', '_controller' => 'App\\Controller\\ReservationController::paiement'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
=======
        '/' => [[['_route' => 'app_home_page', '_controller' => 'App\\Controller\\HomePageController::index'], null, null, null, false, false, null]],
        '/profile' => [[['_route' => 'app_page_profil_utilisateur', '_controller' => 'App\\Controller\\PageProfilUtilisateurController::index'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/verify/email' => [[['_route' => 'app_verify_email', '_controller' => 'App\\Controller\\RegistrationController::verifyUserEmail'], null, null, null, false, false, null]],
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/session' => [[['_route' => 'app_session', '_controller' => 'App\\Controller\\SessionController::index'], null, null, null, false, false, null]],
        '/set-session' => [[['_route' => 'set_session', '_controller' => 'App\\Controller\\SessionController::incrementSession'], null, null, null, false, false, null]],
        '/get-session' => [[['_route' => 'get_session', '_controller' => 'App\\Controller\\SessionController::getSession'], null, null, null, false, false, null]],
        '/clear-session' => [[['_route' => 'clear_session', '_controller' => 'App\\Controller\\SessionController::clearSession'], null, null, null, false, false, null]],
<<<<<<< HEAD
        '/favoris' => [[['_route' => 'app_session_favoris', '_controller' => 'App\\Controller\\SessionController::afficherFavoris'], null, null, null, false, false, null]],
        '/tableau/de/bord' => [[['_route' => 'app_tableau_de_bord', '_controller' => 'App\\Controller\\TableauDeBordController::index'], null, null, null, false, false, null]],
        '/excluded' => [[['_route' => 'user_excluded', '_controller' => 'App\\Controller\\UserController::excludedPage'], null, null, null, false, false, null]],
        '/voiture' => [[['_route' => 'app_voiture', '_controller' => 'App\\Controller\\VoitureController::index'], null, null, null, false, false, null]],
        '/voiture/ajouter' => [[['_route' => 'voiture_ajouter', '_controller' => 'App\\Controller\\VoitureController::ajouter'], null, null, null, false, false, null]],
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
<<<<<<< HEAD
                .'|/offre/(?'
                    .'|supprimer/([^/]++)(*:70)'
                    .'|([^/]++)/(?'
                        .'|de(?'
                            .'|tails(*:99)'
                            .'|lete(*:110)'
                        .')'
                        .'|edit(*:123)'
                        .'|add\\-to\\-favorites(*:149)'
                    .')'
                .')'
                .'|/re(?'
                    .'|servation/(?'
                        .'|new/([^/]++)(*:190)'
                        .'|delete/([^/]++)(*:213)'
                    .')'
                    .'|move\\-favori/([^/]++)(*:243)'
                .')'
                .'|/add\\-favori/([^/]++)(*:273)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        70 => [[['_route' => 'supprimer_offre', '_controller' => 'App\\Controller\\GestionOffreController::supprimerOffre'], ['id'], ['DELETE' => 0, 'GET' => 1], null, false, true, null]],
        99 => [[['_route' => 'app_offre_details', '_controller' => 'App\\Controller\\OffreDeLocationController::details'], ['id'], null, null, false, false, null]],
        110 => [[['_route' => 'app_offre_delete', '_controller' => 'App\\Controller\\OffreDeLocationController::delete'], ['id'], null, null, false, false, null]],
        123 => [[['_route' => 'app_offre_edit', '_controller' => 'App\\Controller\\OffreDeLocationController::edit'], ['id'], null, null, false, false, null]],
        149 => [[['_route' => 'app_offre_add_to_favorites', '_controller' => 'App\\Controller\\OffreDeLocationController::addToFavorites'], ['id'], null, null, false, false, null]],
        190 => [[['_route' => 'reservation_new', '_controller' => 'App\\Controller\\ReservationController::new'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        213 => [[['_route' => 'reservation_delete', '_controller' => 'App\\Controller\\ReservationController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        243 => [[['_route' => 'remove_favoris', '_controller' => 'App\\Controller\\SessionController::removeFavorite'], ['id'], null, null, false, true, null]],
        273 => [
            [['_route' => 'add_favorite', '_controller' => 'App\\Controller\\SessionController::addToFavorites'], ['id'], null, null, false, true, null],
=======
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [
            [['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null],
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
