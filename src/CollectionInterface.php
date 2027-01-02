<?php

namespace Dashifen\Collection;

use Countable;
use ArrayAccess;
use IteratorAggregate;

interface CollectionInterface extends ArrayAccess, Countable, IteratorAggregate
{
  /**
   * Returns true if $item is collectable.  For example, if this collection
   * stores DateTime objects, this method would make sure that $item is one.
   *
   * @param mixed $item
   *
   * @return void
   */
  public function checkCollectability(mixed $item): void;
  
  /**
   * Resets the entire collection.
   *
   * @return void
   */
  public function reset(): void;
}
