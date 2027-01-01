<?php

namespace Dashifen\Collection;

use Traversable;

/**
 * You can use this collection immediately in your project.  Or, you can
 * extend it, especially if your IDE can type-hint the information that you
 * are collecting in the $collection property.
 */
class Collection implements CollectionInterface
{
  protected(set) array $collection = [];
  
  /**
   * Resets the entire collection.
   *
   * @return void
   */
  public function reset(): void
  {
    $this->collection = [];
  }
  
  /**
   * Yields the values within the array, which avoids using more memory, e.g.
   * with an ArrayIterator object.
   *
   * @return Traversable
   */
  public function getIterator(): Traversable
  {
    foreach ($this->collection as $key => $value) {
      yield $key => $value;
    }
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
    return isset($this->collection[$offset]);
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
    return $this->collection[$offset] ?? null;
  }
  
  /**
   * Adds the value to the collection at the specified index.
   *
   * @param mixed $offset
   * @param mixed $value
   *
   * @return void
   */
  public function offsetSet(mixed $offset, mixed $value): void
  {
    if (!is_null($offset)) {
      $this->collection[$offset] = $value;
    } else {
      $this->collection[] = $value;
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
    unset($this->collection[$offset]);
  }
}
