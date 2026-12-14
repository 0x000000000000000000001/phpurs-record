<?php
declare(strict_types=1);

namespace Record\Builder;

function copyRecord(object|array $rec): object|array
{
    if (\is_object($rec)) {
        return clone $rec;
    }
    return $rec;
}

function unsafeInsert(string $l, mixed $a, object|array $rec): object|array
{
    if (\is_array($rec)) {
        $rec[$l] = $a;
    } else {
        $rec->{$l} = $a;
    }
    return $rec;
}

function unsafeModify(string $l, callable $f, object|array $rec): object|array
{
    if (\is_array($rec)) {
        $rec[$l] = $f($rec[$l]);
    } else {
        $rec->{$l} = $f($rec->{$l});
    }
    return $rec;
}

function unsafeDelete(string $l, object|array $rec): object|array
{
    if (\is_array($rec)) {
        unset($rec[$l]);
    } else {
        unset($rec->{$l});
    }
    return $rec;
}

function unsafeRename(string $l1, string $l2, object|array $rec): object|array
{
    if (\is_array($rec)) {
        $rec[$l2] = $rec[$l1];
        unset($rec[$l1]);
    } else {
        $rec->{$l2} = $rec->{$l1};
        unset($rec->{$l1});
    }
    return $rec;
}
