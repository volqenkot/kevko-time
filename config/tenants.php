<?php

/**
 * Hostname → Pfad zur mandantenspezifischen .env (wenn kein TIME_FLOW_ENV_FILE von Nginx gesetzt wird).
 *
 * Beispiel:
 * 'cafe-a.example.com' => '/var/www/timeflow/configs/cafe-a.env',
 */
return [

    'hosts' => [
        // '*.timeflow.local' => base_path('../configs/demo.env'),
    ],

];
