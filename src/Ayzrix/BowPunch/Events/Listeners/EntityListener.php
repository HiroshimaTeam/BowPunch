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

namespace Ayzrix\BowPunch\Events\Listeners;

use Ayzrix\BowPunch\Utils\Utils;
use pocketmine\math\Vector3;
use pocketmine\entity\Effect;
use pocketmine\event\entity\EntityShootBowEvent;
use pocketmine\event\Listener;
use pocketmine\item\enchantment\Enchantment;
use pocketmine\Player;

class EntityListener implements Listener {

    public static $cooldown = [];

    public function onEntityBowShoot(EntityShootBowEvent $event) {
        $entity = $event->getEntity();

        if ($entity instanceof Player) {
            if (Utils::getIntoConfig("require_speed")) {
                if (!$entity->hasEffect(Effect::SPEED)) return;
            }

            if ($event->getForce() <= 0.9) {
                $cooldown = Utils::getIntoConfig("cooldown");
                if (!isset(self::$cooldown[$entity->getName()]) or self::$cooldown[$entity->getName()] <= time()) {
                    if ($event->getBow()->getEnchantmentLevel(Enchantment::PUNCH) >= 2) {
                        $force = Utils::getIntoConfig("punch_2");
                        $entity->setMotion(new Vector3($entity->getDirectionVector()->getX(), $force, $entity->getDirectionVector()->getZ()));
                        self::$cooldown[$entity->getName()] = time() + $cooldown;
                    } elseif ($event->getBow()->getEnchantmentLevel(Enchantment::PUNCH) >= 1) {
                        $force = Utils::getIntoConfig("punch_1");
                        $entity->setMotion(new Vector3($entity->getDirectionVector()->getX(), $force, $entity->getDirectionVector()->getZ()));
                        self::$cooldown[$entity->getName()] = time() + $cooldown;
                    }
                }
            }
        }
    }
}