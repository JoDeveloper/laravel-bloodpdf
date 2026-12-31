<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F7 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$t1 = F8::run($l0);
$l1 = $t1;
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l1);
$l2 = $t3;
$l0 = ($l0 + 4294967280) & 0xFFFFFFFF;
__storeI32($l0 + 12, 0);
__storeI32($l0, 0);
__storeI32($l1, 0);
$l0 = $l2 & 4294967280;
do {
$t4 = $l2 & 2;
if ($t4) { break 1; }
$t5 = __loadI32((($l1 + 4294967292) & 0xFFFFFFFF));
$l2 = $t5;
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
F3::run($l1, $l2);
$l0 = ($l2 + $l0) & 0xFFFFFFFF;
} while (false);
do {
$l2 = ($l0 + $l1) & 0xFFFFFFFF;
$t6 = __loadI32(0 + 432836);
$t7 = ($l2 >= $t6);
if ($t7) { break 1; }
$t8 = __loadI32($l2);
$l3 = $t8;
$t9 = $l3 & 1;
if ($t9) { break 1; }
$l3 = $l3 & 4294967280;
F3::run($l2, $l3);
$l0 = ($l3 + $l0) & 0xFFFFFFFF;
} while (false);
F5::run($l1, $l0);
} while (false);
return;
} while (false);
F9::run(309780);
throw new \RuntimeException('wasm trap: unreachable');
}
}
