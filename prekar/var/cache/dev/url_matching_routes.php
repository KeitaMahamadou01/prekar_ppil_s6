<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/gestion/offre' => [[['_route' => 'app_gestion_offre', '_controller' => 'App\\Controller\\GestionOffreController::index'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home_page', '_controller' => 'App\\Controller\\HomePageController::index'], null, null, null, false, false, null]],
        '/modification/profil' => [[['_route' => 'app_modification_profil', '_controller' => 'App\\Controller\\ModificationProfilController::modifierProfil'], null, null, null, false, false, null]],
        '/offre' => [[['_route' => 'app_offre_list', '_controller' => 'App\\Controller\\OffreDeLocationController::index'], null, null, null, false, false, null]],
        '/offre/new' => [[['_route' => 'app_offre_create', '_controller' => 'App\\Controller\\OffreDeLocationController::new'], null, null, null, false, false, null]],
        '/profile' => [[['_route' => 'app_page_profil_utilisateur', '_controller' => 'App\\Controller\\PageProfilUtilisateurController::index'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/verify/email' => [[['_route' => 'app_verify_email', '_controller' => 'App\\Controller\\RegistrationController::verifyUserEmail'], null, null, null, false, false, null]],
        '/reservation' => [[['_route' => 'reservation_index', '_controller' => 'App\\Controller\\ReservationController::index'], null, ['GET' => 0], null, false, false, null]],
        '/reservation/paiement' => [[['_route' => 'reservation_paiement', '_controller' => 'App\\Controller\\ReservationController::paiement'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/session' => [[['_route' => 'app_session', '_controller' => 'App\\Controller\\SessionController::index'], null, null, null, false, false, null]],
        '/set-session' => [[['_route' => 'set_session', '_controller' => 'App\\Controller\\SessionController::incrementSession'], null, null, null, false, false, null]],
        '/get-session' => [[['_route' => 'get_session', '_controller' => 'App\\Controller\\SessionController::getSession'], null, null, null, false, false, null]],
        '/clear-session' => [[['_route' => 'clear_session', '_controller' => 'App\\Controller\\SessionController::clearSession'], null, null, null, false, false, null]],
        '/get-favorites' => [[['_route' => 'get_favorites', '_controller' => 'App\\Controller\\SessionController::getFavorites'], null, null, null, false, false, null]],
        '/clear-favorites' => [[['_route' => 'clear_favorites', '_controller' => 'App\\Controller\\SessionController::clearFavorites'], null, null, null, false, false, null]],
        '/tableau/de/bord' => [[['_route' => 'app_tableau_de_bord', '_controller' => 'App\\Controller\\TableauDeBordController::index'], null, null, null, false, false, null]],
        '/excluded' => [[['_route' => 'user_excluded', '_controller' => 'App\\Controller\\UserController::excludedPage'], null, null, null, false, false, null]],
        '/voiture' => [[['_route' => 'app_voiture', '_controller' => 'App\\Controller\\VoitureController::index'], null, null, null, false, false, null]],
        '/voiture/ajouter' => [[['_route' => 'voiture_ajouter', '_controller' => 'App\\Controller\\VoitureController::ajouter'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/offre/(?'
                    .'|supprimer/([^/]++)(*:70)'
                    .'|([^/]++)/(?'
                        .'|livraison(*:98)'
                        .'|de(?'
                            .'|tails(*:115)'
                            .'|lete(*:127)'
                        .')'
                        .'|edit(*:140)'
                        .'|add\\-to\\-favorites(*:166)'
                    .')'
                .')'
                .'|/re(?'
                    .'|servation/(?'
                        .'|new/([^/]++)(*:207)'
                        .'|delete/([^/]++)(*:230)'
                    .')'
                    .'|move\\-favorite/([^/]++)(*:262)'
                .')'
                .'|/add\\-favorite/([^/]++)(*:294)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        70 => [[['_route' => 'supprimer_offre', '_controller' => 'App\\Controller\\GestionOffreController::supprimerOffre'], ['id'], ['DELETE' => 0, 'GET' => 1], null, false, true, null]],
        98 => [[['_route' => 'offer_livraison', '_controller' => 'App\\Controller\\GestionOffreController::modifierLivraison'], ['id'], null, null, false, false, null]],
        115 => [[['_route' => 'app_offre_details', '_controller' => 'App\\Controller\\OffreDeLocationController::details'], ['id'], null, null, false, false, null]],
        127 => [[['_route' => 'app_offre_delete', '_controller' => 'App\\Controller\\OffreDeLocationController::delete'], ['id'], null, null, false, false, null]],
        140 => [[['_route' => 'app_offre_edit', '_controller' => 'App\\Controller\\OffreDeLocationController::edit'], ['id'], null, null, false, false, null]],
        166 => [[['_route' => 'app_offre_add_to_favorites', '_controller' => 'App\\Controller\\OffreDeLocationController::addToFavorites'], ['id'], null, null, false, false, null]],
        207 => [[['_route' => 'reservation_new', '_controller' => 'App\\Controller\\ReservationController::new'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        230 => [[['_route' => 'reservation_delete', '_controller' => 'App\\Controller\\ReservationController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        262 => [[['_route' => 'remove_favorite', '_controller' => 'App\\Controller\\SessionController::removeFavorite'], ['id'], null, null, false, true, null]],
        294 => [
            [['_route' => 'add_favorite', '_controller' => 'App\\Controller\\SessionController::addFavorite'], ['id'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
