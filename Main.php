<?php

declare(strict_types=1);

namespace ExamplePlugin;

use InvalidArgumentException;
use TerrariZ\Event\Listener;
use TerrariZ\Event\Player\PlayerChatEvent;
use TerrariZ\Event\Player\PlayerJoinEvent;
use TerrariZ\Plugin\PluginBase;

final class Main extends PluginBase implements Listener
{
    protected function onEnable(): void
    {
        $this->saveDefaultConfig();
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->getLogger()->info('Configurable chat enabled!');
    }

    public function onChat(PlayerChatEvent $event): void
    {
        $format = $this->getConfig()->get('chat-format', '{username} > {message}');
        if (is_string($format)) {
            try {
                $event->setFormat($format);
            } catch (InvalidArgumentException) {
                // An extra-long message falls back to native chat rather than disconnecting.
                $event->setFormat(null);
            }
        }
    }

    public function onJoin(PlayerJoinEvent $event): void
    {
        $this->getLogger()->info($event->getSafeName() . ' joined.');
    }

    protected function onDisable(): void
    {
        $this->getLogger()->info('ExamplePlugin disabled.');
    }
}
