<?php

namespace Dashifen\Collection;

use ArrayAccess;
use IteratorAggregate;

interface CollectionInterface extends IteratorAggregate, ArrayAccess
{
  protected(set) array $collection { get; }
  
  /**
   * Resets the entire collection.
   *
   * @return void
   */
  public function reset(): void;
}
