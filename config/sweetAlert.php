<?php
    function notification($icon, $title, $message) {
        return $_SESSION["alert-status"] = json_encode([
                "icon" => $icon,
                "title" => $title,
                "message" => $message
        ]);
    }
?>