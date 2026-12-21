<?php
declare(strict_types = 1);

namespace Innmind\BlackBox\Set\Provider;

use Innmind\BlackBox\{
    Set,
    Set\Provider,
    Set\Seed,
    Property as Concrete,
    Properties as Ensure,
    Exception\EmptySet,
};

/**
 * @template I of object
 * @implements Provider<Ensure<I>>
 */
final class Properties implements Provider
{
    /**
     * @psalm-mutation-free
     *
     * @param Set<Concrete<I>>|Provider<Concrete<I>> $properties
     */
    private function __construct(private Set|Provider $properties)
    {
    }

    /**
     * @internal
     * @psalm-pure
     * @template A of object
     *
     * @no-named-arguments
     *
     * @param Set<Concrete<A>>|Provider<Concrete<A>> $first
     * @param Set<Concrete<A>>|Provider<Concrete<A>> $properties
     *
     * @return self<A>
     */
    #[\NoDiscard]
    public static function any(Set|Provider $first, Set|Provider ...$properties): self
    {
        if (\count($properties) === 0) {
            return new self($first);
        }

        return new self(Set::either($first, ...$properties));
    }

    /**
     * @psalm-mutation-free
     *
     * @param int<1, max> $max
     *
     * @return Set<Ensure<I>>
     */
    #[\NoDiscard]
    public function atMost(int $max): Set
    {
        return $this->ensure($max);
    }

    /**
     * @psalm-mutation-free
     *
     * @param int<1, max> $size
     *
     * @return Set<Ensure<I>>
     */
    #[\NoDiscard]
    public function take(int $size): Set
    {
        return $this->toSet()->take($size);
    }

    /**
     * @psalm-mutation-free
     *
     * @param callable(Ensure<I>): bool $predicate
     *
     * @return Set<Ensure<I>>
     */
    #[\NoDiscard]
    public function filter(callable $predicate): Set
    {
        return $this->toSet()->filter($predicate);
    }

    /**
     * @psalm-mutation-free
     *
     * @param callable(Ensure<I>): bool $predicate
     *
     * @return Set<Ensure<I>>
     */
    #[\NoDiscard]
    public function exclude(callable $predicate): Set
    {
        return $this->toSet()->exclude($predicate);
    }

    /**
     * @psalm-mutation-free
     *
     * @template V
     *
     * @param callable(Ensure<I>): V $map
     *
     * @return Set<V>
     */
    #[\NoDiscard]
    public function map(callable $map): Set
    {
        return $this->toSet()->map($map);
    }

    /**
     * @psalm-mutation-free
     *
     * @template V
     *
     * @param callable(Seed<Ensure<I>>): (Set<V>|Provider<V>) $map
     *
     * @return Set<V>
     */
    #[\NoDiscard]
    public function flatMap(callable $map): Set
    {
        return $this->toSet()->flatMap($map);
    }

    /**
     * @psalm-mutation-free
     *
     * @template R
     *
     * @param Set<R>|Provider<R> $right
     *
     * @return Set<array{Ensure<I>, R}>
     */
    #[\NoDiscard]
    public function zip(Set|Provider $right): Set
    {
        return $this->toSet()->zip($right);
    }

    /**
     * @psalm-mutation-free
     *
     * @return Set<?Ensure<I>>
     */
    #[\NoDiscard]
    public function nullable(): Set
    {
        return $this->toSet()->nullable();
    }

    /**
     * @psalm-mutation-free
     *
     * @return Set<Ensure<I>>
     */
    #[\NoDiscard]
    public function randomize(): Set
    {
        return $this->toSet()->randomize();
    }

    /**
     * @throws EmptySet When no value can be generated
     *
     * @return iterable<Ensure<I>>
     */
    #[\NoDiscard]
    public function enumerate(): iterable
    {
        return $this->toSet()->enumerate();
    }

    /**
     * @psalm-mutation-free
     *
     * @return Set<Ensure<I>>
     */
    #[\Override]
    #[\NoDiscard]
    public function toSet(): Set
    {
        return $this->ensure(100);
    }

    /**
     * @psalm-mutation-free
     *
     * @param int<1, max> $max
     *
     * @return Set<Ensure<I>>
     */
    private function ensure(int $max): Set
    {
        /** @var Set<non-empty-list<Concrete<I>>> */
        $sequences = Set::sequence($this->properties)->between(1, $max);

        return $sequences->map(
            static fn(array $properties): Ensure => Ensure::of(...$properties),
        );
    }
}
