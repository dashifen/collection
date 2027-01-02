<?php

namespace Dashifen\Collection;

use Traversable;
use ArrayIterator;

abstract class AbstractCollection implements CollectionInterface
{
  protected(set) array $items;
  
  /**
   * If this constructor receives an array of items, it'll silently remove any
   * items that aren't collectable.  If you want to throw an exception when it
   * encounters uncollectable items, use the strict collection in this
   * namespace.
   *
   * @param array $items
   */
  public function __construct(array $items = [])
  {
    $this->items = array_filter($items, [$this, 'isCollectable']);
  }
  
  /**
   * Returns true if this item is collectable.
   *
   * @param mixed $item
   *
   * @return bool
   */
  protected function isCollectable(mixed $item): bool
  {
    try {
      $this->checkCollectability($item);
      return true;
    } catch (CollectionException) {
      return false;
    }
  }
  
  /**
   * Throws a CollectionException if $item cannot be collected herein.  For
   * example, if this collection stores DateTime objects, this method would
   * make sure that $item is one.
   *
   * @param mixed $item
   *
   * @return void
   * @throws CollectionException
   */
  abstract public function checkCollectability(mixed $item): void;
  
  /**
   * Resets the entire collection.
   *
   * @return void
   */
  public function reset(): void
  {
    $this->items = [];
  }
  
  /**
   * Returns an ArrayIterator object that allows the use of foreach loops to
   * iterate over our collected items and won't crash out if someone tries to
   * rewind it (like a generator would).
   *
   * @return Traversable
   */
  public function getIterator(): Traversable
  {
    return new ArrayIterator($this->items);
  }
  
  /**
   * Returns true if the specified index exists within the collection.
   *
   * @param mixed $offset
   *
   * @return bool
   */
  public function offsetExists(mixed $offset): bool
  {
    return isset($this->items[$offset]);
  }
  
  /**
   * Returns the value at the specified index within the collection.
   *
   * @param mixed $offset
   *
   * @return mixed|null
   */
  public function offsetGet(mixed $offset): mixed
  {
    return $this->items[$offset] ?? null;
  }
  
  /**
   * Adds the value to the collection at the specified index.
   *
   * @param mixed $offset
   * @param mixed $value
   *
   * @return void
   * @throws CollectionException
   */
  public function offsetSet(mixed $offset, mixed $value): void
  {
    $this->checkCollectability($value);
    
    if (!is_null($offset)) {
      $this->items[$offset] = $value;
    } else {
      $this->items[] = $value;
    }
  }
  
  /**
   * Removes the specified index from the collection.
   *
   * @param mixed $offset
   *
   * @return void
   */
  public function offsetUnset(mixed $offset): void
  {
    unset($this->items[$offset]);
  }
  
  /**
   * Returns the number of items in our collection.
   *
   * @return int
   */
  public function count(): int
  {
    return sizeof($this->items);
  }
}
