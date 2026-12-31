<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1633 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = __loadI64($l0 + 8);
$l5 = $t2;
$l6 = ((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t3 = __loadI64($l0 + 16);
$l7 = $t3;
$l3 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = !__ltu64($l3, $l4);
if ($t4) { break 2; }
F273::run(($l2 + 16) & 0xFFFFFFFF, $l1, $l3);
$t5 = __loadI64($l2 + 24);
$l8 = $t5;
$t6 = __loadI32($l2 + 16);
$l9 = $t6;
$t7 = __loadI32($l0);
$l10 = $t7;
do {
$t8 = __ltu64($l5, $l7);
if ($t8) { break 1; }
F68::run($l2, $l10, $l5, $l7, 4, 443831561);
$t9 = __loadI32($l2);
$l10 = $t9;
$t10 = __loadI64($l2 + 8);
$l7 = $t10;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l7);
__storeI32($l0, $l10);
} while (false);
$l5 = __add64($l5, 1);
__storeI64($l0 + 8, $l5);
__storeI32((($l10 + $l6) & 0xFFFFFFFF), $l9);
$l8 = __add64($l3, $l8);
$t11 = __ltu64($l8, $l3);
if ($t11) { break 3; }
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l3 = $l8;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F38::run(221915780, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
