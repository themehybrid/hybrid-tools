<?php

namespace Hybrid\Tools\Queue\Concerns;

use Hybrid\Container\Container;
use Hybrid\Queue\QueueRoutes;

trait ResolvesQueueRoutes {

    /**
     * Resolve the default connection name for a given queueable instance.
     *
     * @param object $queueable
     *
     * @return string|null
     */
    public function resolveConnectionFromQueueRoute( $queueable ) {
        return $this->queueRoutes()->getConnection($queueable);
    }

    /**
     * Resolve the default queue name for a given queueable instance.
     *
     * @param object $queueable
     *
     * @return string|null
     */
    public function resolveQueueFromQueueRoute( $queueable ) {
        return $this->queueRoutes()->getQueue($queueable);
    }

    /**
     * Get the queue routes manager instance.
     *
     * @return \Hybrid\Queue\QueueRoutes
     */
    protected function queueRoutes() {
        $container = Container::getInstance();

        return $container->bound('queue.routes')
            ? $container->make('queue.routes')
            : new QueueRoutes;
    }
}
