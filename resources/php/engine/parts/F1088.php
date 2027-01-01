<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1088 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l0 + 216);
$l3 = $t0;
$l4 = __shru64($l3, 9);
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
$t2 = __ltu64($l4, $l5);
if ($t2) { break 1; }
F285::run(($l2 + 8) & 0xFFFFFFFF, 32, (($l5 === 0)) ? 64 : 512, 1528487195);
$t3 = __loadI64($l2 + 8);
$l5 = $t3;
$t4 = __loadI64($l2 + 16);
$l6 = $t4;
$t5 = F74::run($l0, 24, 1528487195);
$l7 = $t5;
__storeI64($l7 + 16, $l6);
__storeI64($l7 + 8, 0);
__storeI32($l7 + 4, 0);
__storeI6432($l7, $l5);
$t6 = __loadI64($l0 + 8);
$l5 = $t6;
} while (false);
do {
do {
$t7 = !__ltu64($l4, $l5);
if ($t7) { break 1; }
$t8 = __loadI32($l0);
$l7 = $t8;
$l8 = ($l4 & 0xFFFFFFFF);
do {
$t9 = __loadI64($l0 + 16);
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l5);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, $l7);
F107::run(($l2 + 24) & 0xFFFFFFFF, $l5, $l5, 1528487195);
$t11 = __loadI32($l2 + 24);
$l7 = $t11;
$t12 = __loadI64($l2 + 32);
$l4 = $t12;
$t13 = __loadI64($l2 + 40);
__storeI64($l0 + 16, $t13);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
} while (false);
$t14 = F68::run(($l7 + (__mul32($l8, 24))) & 0xFFFFFFFF, 32, 2263002861);
$l7 = $t14;
$t15 = __loadI64($l1 + 24);
__storeI64($l7 + 24, $t15);
$t16 = __loadI64($l1 + 16);
__storeI64($l7 + 16, $t16);
$t17 = __loadI64($l1 + 8);
__storeI64($l7 + 8, $t17);
$t18 = __loadI64($l1);
__storeI64($l7, $t18);
$t19 = __loadI64($l0 + 216);
$l4 = __add64($t19, 1);
$t20 = ($l4 === 0);
if ($t20) { break 2; }
__storeI64($l0 + 216, $l4);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
$s0 = ($l3 & 0xFFFFFFFF);
return $s0;
} while (false);
F48::run(764243597, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(764243597, 38);
throw new \RuntimeException('wasm trap: unreachable');
}
}
