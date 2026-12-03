<?php
function get_project(){
    $fichier=__DIR__."/data/project.json";
    if(!file_exists($fichier)){
        return[];
    }
    $get_content=file_get_contents($fichier);
    $content_json=json_decode($get_content,true);
    return is_array($content_json)?$content_json:[];
} 

