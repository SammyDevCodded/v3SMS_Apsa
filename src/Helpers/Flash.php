<?php

namespace App\Helpers;

class Flash {
    public static function set($message, $type = 'success') {
        if (!isset($_SESSION['flash'])) {
            $_SESSION['flash'] = [];
        }
        $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
    }

    public static function get() {
        if (isset($_SESSION['flash'])) {
            $messages = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $messages;
        }
        return [];
    }
    public static function display() {
        $messages = self::get();
        foreach ($messages as $msg) {
            echo '<div class="alert alert-' . $msg['type'] . ' alert-dismissible fade show" role="alert">';
            echo $msg['message'];
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
        }
    }
}
