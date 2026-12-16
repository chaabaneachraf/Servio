<?php

function get_mission() {
    $fichier = __DIR__ .'/data/mission.json';
    
   
    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);
    $mission = json_decode($contenu_json, true);
    return is_array($mission) ? $mission : [];
}

