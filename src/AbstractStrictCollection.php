<?php

namespace Dashifen\Collection;

abstract class AbstractStrictCollection extends AbstractCollection
{
  /**
   * If this constructor receives an array of items, it'll throw an exception
   * if any of them aren't collectable.  If you want one that doesn't do so,
   * use the more flexible AbstractCollection in this namespace.
   *
   * @param array $items
   *
   * @throws CollectionException
   */
  public function __construct(array $items = [])
  {
    foreach ($items as $item) {
      $this->checkCollectability($item);
    }
    
    parent::__construct($items);
  }
}
