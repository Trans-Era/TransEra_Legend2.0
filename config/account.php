<?php

return [

    /*
    | Espace client (connexion, inscription, tableau de bord).
    | Éteint : /login affiche la page « bientôt disponible ».
    | Ne peut être allumé qu'en local et pendant les tests (voir routes/web.php).
    */
    'enabled' => (bool) env('ACCOUNT_ENABLED', false),

];
