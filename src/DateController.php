<?php 
    function VerificationDate($reservation){
        $arrivee = new DateTime($reservation['arrivee']);
        $depart = new DateTime($reservation['depart']);
        $maintenant = new DateTime();
        if($arrivee < $maintenant){
            return new Exception("La date d'arrivée doit être après la date du jour.");
        }
        if($depart <= $arrivee){
            return new Exception("La date de départ doit être après la date d'arrivée.");
        }
        return null;
    }
?>