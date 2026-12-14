<?php
namespace XBlog\Core;

class Header {
    public static function header($page) {
        switch ($page) {
            case "API":
                header('Content-Type: application/json; charset=utf-8');
                break;
        }
    }
}