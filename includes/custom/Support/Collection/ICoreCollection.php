<?php

if( ! class_exists('ICoreCollection') ) {

    class ICoreCollection implements ICoreEnumerable
    {
        use ICoreEnumeratesValues;

        /**
         * The items contained in the collection.
         *
         * @var array<TKey, TValue>
         */
        protected $items = [];

        /**
         * Create a new collection.
         *
         * @param iterable<TKey, TValue>|null  $items
         * @return void
         */
        public function __construct($items = [])
        {
            $this->items = $this->getArrayableItems($items);
        }

        /**
         * Create a collection with the given range.
         *
         * @param  int  $from
         * @param  int  $to
         * @return static<int, int>
         */
        public static function range($from, $to)
        {
            return new static(range($from, $to));
        }

        /**
         * Get all of the items in the collection.
         *
         * @return array<TKey, TValue>
         */
        public function all(): array
        {
            return $this->items;
        }

        /**
         * Determine if an item exists in the collection.
         *
         * @param  (callable(TValue, TKey): bool)|TValue|string  $key
         * @param  mixed  $operator
         * @param  mixed  $value
         * @return bool
         */
        public function contains($key, $operator = null, $value = null)
        {
            if (func_num_args() === 1) {
                if ($this->useAsCallable($key)) {
                    $placeholder = new stdClass;

                    return $this->first($key, $placeholder) !== $placeholder;
                }

                return in_array($key, $this->items);
            }

            return $this->contains($this->operatorForWhere(...func_get_args()));
        }

        /**
         * Determine if an item is not contained in the collection.
         *
         * @param  mixed  $key
         * @param  mixed  $operator
         * @param  mixed  $value
         * @return bool
         */
        public function doesntContain($key, $operator = null, $value = null)
        {
            return ! $this->contains(...func_get_args());
        }

        /**
         * Get all items except for those with the specified keys.
         *
         * @param  \Illuminate\Support\Enumerable<array-key, TKey>|array<array-key, TKey>|string  $keys
         * @return static
         */
        public function except($keys)
        {
            if (is_null($keys)) {
                return new static($this->items);
            }

            if ($keys instanceof ICoreEnumerable) {
                $keys = $keys->all();
            } elseif (! is_array($keys)) {
                $keys = func_get_args();
            }

            return new static(ICoreArr::except($this->items, $keys));
        }

        /**
         * Run a filter over each of the items.
         *
         * @param  (callable(TValue, TKey): bool)|null  $callback
         * @return static
         */
        public function filter(?callable $callback = null)
        {
            if ($callback) {
                return new static(ICoreArr::where($this->items, $callback));
            }

            return new static(array_filter($this->items));
        }

        /**
         * Get the first item from the collection passing the given truth test.
         *
         * @template TFirstDefault
         *
         * @param  (callable(TValue, TKey): bool)|null  $callback
         * @param  TFirstDefault|(\Closure(): TFirstDefault)  $default
         * @return TValue|TFirstDefault
         */
        public function first(?callable $callback = null, $default = null)
        {
            return ICoreArr::first($this->items, $callback, $default);
        }

        /**
         * Get a flattened array of the items in the collection.
         *
         * @param  int  $depth
         * @return static<int, mixed>
         */
        public function flatten($depth = INF)
        {
            return new static(ICoreArr::flatten($this->items, $depth));
        }

        /**
         * Flip the items in the collection.
         *
         * @return static<TValue, TKey>
         */
        public function flip()
        {
            return new static(array_flip($this->items));
        }

        /**
         * Remove an item from the collection by key.
         *
         * \Illuminate\Contracts\Support\Arrayable<array-key, TValue>|iterable<array-key, TKey>|TKey  $keys
         *
         * @return $this
         */
        public function forget($keys)
        {
            foreach ($this->getArrayableItems($keys) as $key) {
                $this->offsetUnset($key);
            }

            return $this;
        }

        /**
         * Get an item from the collection by key.
         *
         * @template TGetDefault
         *
         * @param  TKey  $key
         * @param  TGetDefault|(\Closure(): TGetDefault)  $default
         * @return TValue|TGetDefault
         */
        public function get($key, $default = null)
        {
            if (array_key_exists($key, $this->items)) {
                return $this->items[$key];
            }

            return value($default);
        }

        /**
         * Get an item from the collection by key or add it to collection if it does not exist.
         *
         * @template TGetOrPutValue
         *
         * @param  mixed  $key
         * @param  TGetOrPutValue|(\Closure(): TGetOrPutValue)  $value
         * @return TValue|TGetOrPutValue
         */
        public function getOrPut($key, $value)
        {
            if (array_key_exists($key, $this->items)) {
                return $this->items[$key];
            }

            $this->offsetSet($key, $value = value($value));

            return $value;
        }

        /**
         * Put an item in the collection by key.
         *
         * @param  TKey  $key
         * @param  TValue  $value
         * @return $this
         */
        public function put($key, $value)
        {
            $this->offsetSet($key, $value);

            return $this;
        }

        /**
         * Key an associative array by a field or using a callback.
         *
         * @template TNewKey of array-key
         *
         * @param  (callable(TValue, TKey): TNewKey)|array|string  $keyBy
         * @return static<($keyBy is string ? array-key : ($keyBy is array ? array-key : TNewKey)), TValue>
         */
        public function keyBy($keyBy)
        {
            $keyBy = $this->valueRetriever($keyBy);

            $results = [];

            foreach ($this->items as $key => $item) {
                $resolvedKey = $keyBy($item, $key);

                if (is_object($resolvedKey)) {
                    $resolvedKey = (string) $resolvedKey;
                }

                $results[$resolvedKey] = $item;
            }

            return new static($results);
        }

        /**
         * Determine if an item exists in the collection by key.
         *
         * @param  TKey|array<array-key, TKey>  $key
         * @return bool
         */
        public function has($key)
        {
            $keys = is_array($key) ? $key : func_get_args();

            foreach ($keys as $value) {
                if (! array_key_exists($value, $this->items)) {
                    return false;
                }
            }

            return true;
        }

        /**
         * Determine if any of the keys exist in the collection.
         *
         * @param  mixed  $key
         * @return bool
         */
        public function hasAny($key)
        {
            if ($this->isEmpty()) {
                return false;
            }

            $keys = is_array($key) ? $key : func_get_args();

            foreach ($keys as $value) {
                if ($this->has($value)) {
                    return true;
                }
            }

            return false;
        }

        /**
         * Concatenate values of a given key as a string.
         *
         * @param  (callable(TValue, TKey): mixed)|string|null  $value
         * @param  string|null  $glue
         * @return string
         */
        public function implode($value, $glue = null)
        {
            if ($this->useAsCallable($value)) {
                return implode($glue ?? '', $this->map($value)->all());
            }

            $first = $this->first();

            if (is_array($first) || (is_object($first) && ! $first instanceof Stringable)) {
                return implode($glue ?? '', $this->pluck($value)->all());
            }

            return implode($value ?? '', $this->items);
        }

        /**
         * Determine if the collection is empty or not.
         *
         * @phpstan-assert-if-true null $this->first()
         * @phpstan-assert-if-true null $this->last()
         *
         * @phpstan-assert-if-false TValue $this->first()
         * @phpstan-assert-if-false TValue $this->last()
         *
         * @return bool
         */
        public function isEmpty()
        {
            return empty($this->items);
        }

        /**
         * Join all items from the collection using a string. The final items can use a separate glue string.
         *
         * @param  string  $glue
         * @param  string  $finalGlue
         * @return string
         */
        public function join($glue, $finalGlue = '')
        {
            if ($finalGlue === '') {
                return $this->implode($glue);
            }

            $count = $this->count();

            if ($count === 0) {
                return '';
            }

            if ($count === 1) {
                return $this->last();
            }

            $collection = new static($this->items);

            $finalItem = $collection->pop();

            return $collection->implode($glue).$finalGlue.$finalItem;
        }

        /**
         * Get the keys of the collection items.
         *
         * @return static<int, TKey>
         */
        public function keys()
        {
            return new static(array_keys($this->items));
        }

        /**
         * Get and remove the last N items from the collection.
         *
         * @param  int  $count
         * @return static<int, TValue>|TValue|null
         */
        public function pop($count = 1)
        {
            if ($count === 1) {
                return array_pop($this->items);
            }

            if ($this->isEmpty()) {
                return new static;
            }

            $results = [];

            $collectionCount = $this->count();

            foreach (range(1, min($count, $collectionCount)) as $item) {
                array_push($results, array_pop($this->items));
            }

            return new static($results);
        }

        /**
         * Push an item onto the beginning of the collection.
         *
         * @param  TValue  $value
         * @param  TKey  $key
         * @return $this
         */
        public function prepend($value, $key = null)
        {
            $this->items = ICoreArr::prepend($this->items, ...func_get_args());

            return $this;
        }

        /**
         * Push one or more items onto the end of the collection.
         *
         * @param  TValue  ...$values
         * @return $this
         */
        public function push(...$values)
        {
            foreach ($values as $value) {
                $this->items[] = $value;
            }

            return $this;
        }

        /**
         * Get the last item from the collection.
         *
         * @template TLastDefault
         *
         * @param  (callable(TValue, TKey): bool)|null  $callback
         * @param  TLastDefault|(\Closure(): TLastDefault)  $default
         * @return TValue|TLastDefault
         */
        public function last(?callable $callback = null, $default = null)
        {
            return ICoreArr::last($this->items, $callback, $default);
        }

        /**
         * Get the values of a given key.
         *
         * @param  string|int|array<array-key, string>|null  $value
         * @param  string|null  $key
         * @return static<array-key, mixed>
         */
        public function pluck($value, $key = null)
        {
            return new static(ICoreArr::pluck($this->items, $value, $key));
        }

        /**
         * Run a map over each of the items.
         *
         * @template TMapValue
         *
         * @param  callable(TValue, TKey): TMapValue  $callback
         * @return static<TKey, TMapValue>
         */
        public function map(callable $callback)
        {
            return new static(ICoreArr::map($this->items, $callback));
        }

        /**
         * Merge the collection with the given items.
         *
         * @param Arrayable<TKey, TValue>|iterable<TKey, TValue>  $items
         * @return static
         */
        public function merge($items)
        {
            return new static(array_merge($this->items, $this->getArrayableItems($items)));
        }

        /**
         * Recursively merge the collection with the given items.
         *
         * @template TMergeRecursiveValue
         *
         * @param Arrayable<TKey, TMergeRecursiveValue>|iterable<TKey, TMergeRecursiveValue>  $items
         * @return static<TKey, TValue|TMergeRecursiveValue>
         */
        public function mergeRecursive($items)
        {
            return new static(array_merge_recursive($this->items, $this->getArrayableItems($items)));
        }

        /**
         * Multiply the items in the collection by the multiplier.
         *
         * @param  int  $multiplier
         * @return static
         */
        public function multiply(int $multiplier)
        {
            $new = new static;

            for ($i = 0; $i < $multiplier; $i++) {
                $new->push(...$this->items);
            }

            return $new;
        }

        /**
         * Create a collection by using this collection for keys and another for its values.
         *
         * @template TCombineValue
         *
         * @param  \Illuminate\Contracts\Support\Arrayable<array-key, TCombineValue>|iterable<array-key, TCombineValue>  $values
         * @return static<TValue, TCombineValue>
         */
        public function combine($values)
        {
            return new static(array_combine($this->all(), $this->getArrayableItems($values)));
        }

        /**
         * Union the collection with the given items.
         *
         * @param  \Illuminate\Contracts\Support\Arrayable<TKey, TValue>|iterable<TKey, TValue>  $items
         * @return static
         */
        public function union($items)
        {
            return new static($this->items + $this->getArrayableItems($items));
        }

        /**
         * Create a new collection consisting of every n-th element.
         *
         * @param  int  $step
         * @param  int  $offset
         * @return static
         */
        public function nth($step, $offset = 0)
        {
            $new = [];

            $position = 0;

            foreach ($this->slice($offset)->items as $item) {
                if ($position % $step === 0) {
                    $new[] = $item;
                }

                $position++;
            }

            return new static($new);
        }

        /**
         * Shuffle the items in the collection.
         *
         * @return static
         */
        public function shuffle()
        {
            return new static(ICoreArr::shuffle($this->items));
        }

        /**
         * Skip the first {$count} items.
         *
         * @param  int  $count
         * @return static
         */
        public function skip($count)
        {
            return $this->slice($count);
        }

        /**
         * Take the first or last {$limit} items.
         *
         * @param  int  $limit
         * @return static
         */
        public function take($limit)
        {
            if ($limit < 0) {
                return $this->slice($limit, abs($limit));
            }

            return $this->slice(0, $limit);
        }

        /**
         * Get the item before the given item.
         *
         * @param  TValue|(callable(TValue,TKey): bool)  $value
         * @param  bool  $strict
         * @return TValue|null
         */
        public function before($value, $strict = false)
        {
            $key = $this->search($value, $strict);

            if ($key === false) {
                return null;
            }

            $position = ($keys = $this->keys())->search($key);

            if ($position === 0) {
                return null;
            }

            return $this->get($keys->get($position - 1));
        }

        /**
         * Get the item after the given item.
         *
         * @param  TValue|(callable(TValue,TKey): bool)  $value
         * @param  bool  $strict
         * @return TValue|null
         */
        public function after($value, $strict = false)
        {
            $key = $this->search($value, $strict);

            if ($key === false) {
                return null;
            }

            $position = ($keys = $this->keys())->search($key);

            if ($position === $keys->count() - 1) {
                return null;
            }

            return $this->get($keys->get($position + 1));
        }

        /**
         * Search the collection for a given value and return the corresponding key if successful.
         *
         * @param  TValue|(callable(TValue,TKey): bool)  $value
         * @param  bool  $strict
         * @return TKey|false
         */
        public function search($value, $strict = false)
        {
            if (! $this->useAsCallable($value)) {
                return array_search($value, $this->items, $strict);
            }

            foreach ($this->items as $key => $item) {
                if ($value($item, $key)) {
                    return $key;
                }
            }

            return false;
        }

        /**
         * Sort through each item with a callback.
         *
         * @param  (callable(TValue, TValue): int)|null|int  $callback
         * @return static
         */
        public function sort($callback = null)
        {
            $items = $this->items;

            $callback && is_callable($callback)
                ? uasort($items, $callback)
                : asort($items, $callback ?? SORT_REGULAR);

            return new static($items);
        }

        /**
         * Sort items in descending order.
         *
         * @param  int  $options
         * @return static
         */
        public function sortDesc($options = SORT_REGULAR)
        {
            $items = $this->items;

            arsort($items, $options);

            return new static($items);
        }

        /**
         * Sort the collection using the given callback.
         *
         * @param  array<array-key, (callable(TValue, TValue): mixed)|(callable(TValue, TKey): mixed)|string|array{string, string}>|(callable(TValue, TKey): mixed)|string  $callback
         * @param  int  $options
         * @param  bool  $descending
         * @return static
         */
        public function sortBy($callback, $options = SORT_REGULAR, $descending = false)
        {
            if (is_array($callback) && ! is_callable($callback)) {
                return $this->sortByMany($callback, $options);
            }

            $results = [];

            $callback = $this->valueRetriever($callback);

            // First we will loop through the items and get the comparator from a callback
            // function which we were given. Then, we will sort the returned values and
            // grab all the corresponding values for the sorted keys from this array.
            foreach ($this->items as $key => $value) {
                $results[$key] = $callback($value, $key);
            }

            $descending ? arsort($results, $options)
                : asort($results, $options);

            // Once we have sorted all of the keys in the array, we will loop through them
            // and grab the corresponding model so we can set the underlying items list
            // to the sorted version. Then we'll just return the collection instance.
            foreach (array_keys($results) as $key) {
                $results[$key] = $this->items[$key];
            }

            return new static($results);
        }

        /**
         * Sort the collection using multiple comparisons.
         *
         * @param  array<array-key, (callable(TValue, TValue): mixed)|(callable(TValue, TKey): mixed)|string|array{string, string}>  $comparisons
         * @param  int  $options
         * @return static
         */
        protected function sortByMany(array $comparisons = [], int $options = SORT_REGULAR)
        {
            $items = $this->items;

            uasort($items, function ($a, $b) use ($comparisons, $options) {
                foreach ($comparisons as $comparison) {
                    $comparison = ICoreArr::wrap($comparison);

                    $prop = $comparison[0];

                    $ascending = ICoreArr::get($comparison, 1, true) === true ||
                                 ICoreArr::get($comparison, 1, true) === 'asc';

                    if (! is_string($prop) && is_callable($prop)) {
                        $result = $prop($a, $b);
                    } else {
                        $values = [data_get($a, $prop), data_get($b, $prop)];

                        if (! $ascending) {
                            $values = array_reverse($values);
                        }

                        if (($options & SORT_FLAG_CASE) === SORT_FLAG_CASE) {
                            if (($options & SORT_NATURAL) === SORT_NATURAL) {
                                $result = strnatcasecmp($values[0], $values[1]);
                            } else {
                                $result = strcasecmp($values[0], $values[1]);
                            }
                        } else {
                            $result = match ($options) {
                                SORT_NUMERIC => intval($values[0]) <=> intval($values[1]),
                                SORT_STRING => strcmp($values[0], $values[1]),
                                SORT_NATURAL => strnatcmp((string) $values[0], (string) $values[1]),
                                SORT_LOCALE_STRING => strcoll($values[0], $values[1]),
                                default => $values[0] <=> $values[1],
                            };
                        }
                    }

                    if ($result === 0) {
                        continue;
                    }

                    return $result;
                }
            });

            return new static($items);
        }

        /**
         * Sort the collection in descending order using the given callback.
         *
         * @param  array<array-key, (callable(TValue, TValue): mixed)|(callable(TValue, TKey): mixed)|string|array{string, string}>|(callable(TValue, TKey): mixed)|string  $callback
         * @param  int  $options
         * @return static
         */
        public function sortByDesc($callback, $options = SORT_REGULAR)
        {
            if (is_array($callback) && ! is_callable($callback)) {
                foreach ($callback as $index => $key) {
                    $comparison = ICoreArr::wrap($key);

                    $comparison[1] = 'desc';

                    $callback[$index] = $comparison;
                }
            }

            return $this->sortBy($callback, $options, true);
        }

        /**
         * Slice the underlying collection array.
         *
         * @param  int  $offset
         * @param  int|null  $length
         * @return static
         */
        public function slice($offset, $length = null)
        {
            return new static(array_slice($this->items, $offset, $length, true));
        }

        /**
         * Get the items with the specified keys.
         *
         * @param  ICoreEnumerable<array-key, TKey>|array<array-key, TKey>|string|null  $keys
         * @return static
         */
        public function only($keys)
        {
            if (is_null($keys)) {
                return new static($this->items);
            }

            if ($keys instanceof ICoreEnumerable) {
                $keys = $keys->all();
            }

            $keys = is_array($keys) ? $keys : func_get_args();

            return new static(ICoreArr::only($this->items, $keys));
        }

        /**
         * Count the number of items in the collection.
         *
         * @return int
         */
        public function count(): int
        {
            return count($this->items);
        }

        /**
         * Reset the keys on the underlying array.
         *
         * @return static<int, TValue>
         */
        public function values()
        {
            return new static(array_values($this->items));
        }

        /**
         * Zip the collection together with one or more arrays.
         *
         * e.g. new Collection([1, 2, 3])->zip([4, 5, 6]);
         *      => [[1, 4], [2, 5], [3, 6]]
         *
         * @template TZipValue
         *
         * @param  \Illuminate\Contracts\Support\Arrayable<array-key, TZipValue>|iterable<array-key, TZipValue>  ...$items
         * @return static<int, static<int, TValue|TZipValue>>
         */
        public function zip($items)
        {
            $arrayableItems = array_map(fn ($items) => $this->getArrayableItems($items), func_get_args());

            $params = array_merge([fn () => new static(func_get_args()), $this->items], $arrayableItems);

            return new static(array_map(...$params));
        }

        /**
         * Get an iterator for the items.
         *
         * @return \ArrayIterator<TKey, TValue>
         */
        public function getIterator(): Traversable
        {
            return new ArrayIterator($this->items);
        }

        /**
         * Add an item to the collection.
         *
         * @param  TValue  $item
         * @return $this
         */
        public function add($item)
        {
            $this->items[] = $item;

            return $this;
        }

        /**
         * Get a base Support collection instance from this collection.
         *
         * @return ICoreCollection<TKey, TValue>
         */
        public function toBase()
        {
            return new self($this);
        }

        /**
         * Determine if an item exists at an offset.
         *
         * @param  TKey  $key
         * @return bool
         */
        public function offsetExists($key): bool
        {
            return isset($this->items[$key]);
        }

        /**
         * Get an item at a given offset.
         *
         * @param  TKey  $key
         * @return TValue
         */
        public function offsetGet($key): mixed
        {
            return $this->items[$key];
        }

        /**
         * Set the item at a given offset.
         *
         * @param  TKey|null  $key
         * @param  TValue  $value
         * @return void
         */
        public function offsetSet($key, $value): void
        {
            if (is_null($key)) {
                $this->items[] = $value;
            } else {
                $this->items[$key] = $value;
            }
        }

        /**
         * Unset the item at a given offset.
         *
         * @param  TKey  $key
         * @return void
         */
        public function offsetUnset($key): void
        {
            unset($this->items[$key]);
        }

        /**
         * Results array of items from Collection or Arrayable.
         *
         * @param  mixed  $items
         * @return array<TKey, TValue>
         */
        protected function getArrayableItems($items): array
        {
            if (is_array($items)) {
                return $items;
            }

            switch (true) {
                case $items instanceof Traversable:
                    return iterator_to_array($items);
                case $items instanceof JsonSerializable:
                    return (array) $items->jsonSerialize();
                case $items instanceof IcoreCollection:
                    return $items->all();
                default:
                    return (array) $items;
            }
        }
    }

}