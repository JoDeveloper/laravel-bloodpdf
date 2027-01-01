<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2569 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = F2570::run($l1);
$l3 = $t0;
$t1 = (($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
F2557::run($l2);
$l4 = (\is_int($v64 = $l3 + 8) ? $v64 : __add64($l3, 8));
$t2 = F2573::run($l4);
$l1 = $t2;
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$t4 = __loadI64(0 + 1297128);
__storeI64(0 + 1297128, (\is_int($v64 = $t4 + $l4) ? $v64 : __add64($t4, $l4)));
__storeI64((((($l1 & 0xFFFFFFFF)) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l1);
return;
} while (false);
F24::run(7, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
