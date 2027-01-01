<?php

namespace Dashifen\Collection;

use ArrayAccess;
use IteratorAggregate;

interface CollectionInterface extends IteratorAggregate, ArrayAccess
{
  /**
   * Resets the entire collection.
   *
   * @return void
   */
  public function reset(): void;
}
