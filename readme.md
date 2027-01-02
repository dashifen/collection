# Dashifen/Collection

An abstract object from which concrete collections can be built.

## Installation

`composer require dashifen/collection`

## Usage

The `CollectionInterface` extends the following core interfaces:

1. `ArrayAccess` providing access to the interior of the object as if it were an array.
2. `Countable` so that using `sizeof` or `count` on the object works as one would expect.
3. `IteratorAccess` so that you can use them in `foreach` loops.

It also declares the following methods:

1. `checkCollectability` which throws a `CollectionException` if an item isn't collectable within a given collection.  For example, if you're making a collection birthdays, this method could throw an exception if it encounters something other than a `DateTimeImmutable` object.
2. `reset` which simply resets the internal collection to an empty array.

There are also two abstract objects...

### AbstractCollection

The `AbstractCollection` defines all of the methods required by our three core interfaces as well as the `reset` method.  However, it declares `checkCollectability` abstract forcing concrete extensions to determine what is or is not collectable within a given collection.  It also calls this method in `offsetSet`, required by the `ArrayAccess` interface, to be sure that only collectable items are valid.

When constructed, this object can be seeded with an array of items.  The constructor will silently discard any of them that are not collectable.  This makes it ideal if you use the public `checkCollectability` method before instantiation or if you're just not worried about it skipping over uncollectable items.

If you want the object to confirm that all of the items passed to its constructor are collectable, that's where the other object comes in.

### AbstractStrictCollection

The strict collection is the same as the prior object except it will throw a `CollectionException` during instantiation if it encounters an uncollectable item.  

### Checking Collectability

The abstract `checkCollectability` method is all extensions of these abstractions need to define.  It'll likely be something like this:

```php
class StrictBirthdayCollection extends AbstractStrictCollection
{
  public function checkCollectability(mixed $item): void
  {
    if (!is_a($item, DateTimeImmutable::class)) {
      throw new CollectionException('Items must be DateTimeImmutable objects',
        CollectionException::UNCOLLECTABLE);
    }
  }
}
```

In the above example, we extend the strict abstraction so doing something like
this would throw an exception ...

```php
$birthdays = new StrictBirthdayCollection(['2027-01-01']);
```

... as would this ...

```php
$birthdays = new StrictBirthdayCollection();
$birthdays[] = '2027-01-01';
```

... because both the constructor and the `offsetSet` methods confirm the collectability of the items they receive.

But, if you had extended the `AbstractConstructor`, the instantiation above would be fine, it would simply skip the string-based birthday and create an empty collection, but the assignment in the second example would still fail.

It is assumed that the strict object is likely your best bet unless you're working with factories or other patterns that will enforce the collectability requirements.
