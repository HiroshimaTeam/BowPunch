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

namespace Ayzrix\BowPunch;

use Ayzrix\BowPunch\Events\Listeners\EntityListener;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;

class Main extends PluginBase {
    use SingletonTrait;

    public function onLoad() {
        self::setInstance($this);
    }

    public function onEnable(): void {
        $this->saveDefaultConfig();
        $this->getServer()->getPluginManager()->registerEvents(new EntityListener(), $this);
    }
}