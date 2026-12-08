<?php

$_unsafeUnionFn = function ($r1, $r2) {
    return (object) (((array) $r1) + ((array) $r2));
};

$exports['unsafeUnionFn'] = $_unsafeUnionFn;

return $exports;
