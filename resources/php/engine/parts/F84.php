<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F84 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l3 = ($l3 + (__mul32((($l5 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
__storeI328((($l3 + 25) & 0xFFFFFFFF), 0);
do {
$t1 = ((__popcnt($l6)) !== 1);
if ($t1) { break 1; }
$l5 = __add64($l2, ((__ctz32($l6))));
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 3; }
$t3 = __loadI32((($l0 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l3, $t3);
return;
} while (false);
__storeI32($l3, 3221225471);
__storeI6432((($l3 + 16) & 0xFFFFFFFF), $l2);
__storeI32((($l3 + 12) & 0xFFFFFFFF), $l6);
return;
} while (false);
F48::run(39508299, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(39508299, 21);
throw new \RuntimeException('wasm trap: unreachable');
}
}
