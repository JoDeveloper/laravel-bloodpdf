<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F934 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t0 = ((2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
do {
do {
$t1 = ($l1 & 0xFFFFFFFF);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
return;
} while (false);
__storeI64($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 1);
__storeI64($l0, 0);
return;
} while (false);
__storeI64($l0 + 24, 1);
__storeI64($l0 + 16, 2);
__storeI64($l0 + 8, 1);
__storeI64($l0, 0);
return;
} while (false);
__storeI64($l0 + 24, 3);
__storeI64($l0 + 16, 2);
__storeI64($l0 + 8, 1);
__storeI64($l0, 0);
}
}
