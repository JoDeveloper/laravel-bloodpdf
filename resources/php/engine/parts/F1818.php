<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1818 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
$t0 = __loadI64($l0 + 1512);
$l4 = $l1;
$t1 = !__ltu64($l4, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1504);
$t3 = __loadI328U((($t2 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 27);
$l5 = $t3;
F189::run(($l3 + 8) & 0xFFFFFFFF, ($l0 + 1360) & 0xFFFFFFFF, $l1);
$t4 = __loadI64($l3 + 24);
$l6 = $t4;
__storeI64($l3 + 72, $l6);
$t5 = __loadI64($l3 + 16);
__storeI64($l3 + 64, $t5);
$t6 = __loadI64($l3 + 8);
__storeI64($l3 + 56, $t6);
$l7 = 0;
do {
$t7 = __loadI64($l0 + 1344);
$t8 = !__ltu64($l4, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 1336);
$t10 = __loadI32((($t9 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t10;
} while (false);
$t11 = __loadI64($l0 + 264);
$t12 = !__ltu64($l7, $t11);
if ($t12) { break 2; }
$t13 = __loadI32($l0 + 256);
$l8 = $t13;
$t14 = F981::run(($l3 + 56) & 0xFFFFFFFF, $l5);
$l9 = $t14;
do {
$t15 = ($l6 < 1);
if ($t15) { break 1; }
F61::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
$l5 = 1;
$t16 = $l9 & 1;
if ($t16) { break 4; }
$l9 = (($l2 + 4294967295) & 0xFFFFFFFF) & 255;
$t17 = ($l9 >= 9);
if ($t17) { break 3; }
$l5 = 1;
$t18 = (((505 >> ($l9 & 31)) & 1) === 0);
if ($t18) { break 3; }
break 4;
} while (false);
F41::run(581545023, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(581545023, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
$t19 = __loadI328U((($l8 + (__mul32($l7, 2936))) & 0xFFFFFFFF) + 2854);
$t20 = $t19;
if ($t20) { break 1; }
F1502::run(($l3 + 32) & 0xFFFFFFFF, $l0, $l1);
$t21 = __loadI328U($l3 + 32);
$l5 = $t21;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return $l5;
}
}
