<?php

/***
 *      ____                _____                  _
 *     |  _ \              |  __ \                | |
 *     | |_) | _____      _| |__) |   _ _ __   ___| |__
 *     |  _ < / _ \ \ /\ / /  ___/ | | | '_ \ / __| '_ \
 *     | |_) | (_) \ V  V /| |   | |_| | | | | (__| | | |
 *     |____/ \___/ \_/\_/ |_|    \__,_|_| |_|\___|_| |_|
 *
 *
 */

namespace Ayzrix\BowPunch\Utils;

use Ayzrix\BowPunch\Main;

class Utils {

    public static function getIntoConfig(string $text) {
        return Main::getInstance()->getConfig()->get($text);
    }
}