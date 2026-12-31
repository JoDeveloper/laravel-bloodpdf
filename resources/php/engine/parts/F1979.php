<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1979 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
$l3 = $l3 & 1;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l0 + 520);
$l5 = ($t1 + 1) & 0xFFFFFFFF;
$t2 = ($l5 === 0);
if ($t2) { break 3; }
__storeI32($l0 + 520, $l5);
break 2;
} while (false);
do {
$l5 = $l2 & 65535;
$t3 = __loadI3216U($l0 + 546);
$t4 = ($l5 !== $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 524);
$l5 = ($t5 + 1) & 0xFFFFFFFF;
$t6 = ($l5 === 0);
if ($t6) { break 4; }
__storeI32($l0 + 524, $l5);
break 2;
} while (false);
$t7 = __loadI3216U($l0 + 548);
$t8 = ($l5 !== $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 528);
$l5 = ($t9 + 1) & 0xFFFFFFFF;
$t10 = ($l5 === 0);
if ($t10) { break 4; }
__storeI32($l0 + 528, $l5);
} while (false);
do {
do {
$t11 = __loadI64($l0 + 456);
$l6 = $t11;
$t12 = !__ltu64($l6, 128);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 448);
$l3 = $t13;
do {
$t14 = __loadI64($l0 + 464);
$l7 = $t14;
$t15 = __ltu64($l6, $l7);
if ($t15) { break 1; }
F68::run($l4, $l3, $l6, $l7, 4, 3396011801);
$t16 = __loadI32($l4);
$l3 = $t16;
$t17 = __loadI64($l4 + 8);
$l7 = $t17;
__storeI64($l0 + 448, 0);
__storeI64($l0 + 464, $l7);
__storeI32($l0 + 448, $l3);
} while (false);
__storeI64($l0 + 456, __add64($l6, 1));
__storeI32((($l3 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
break 2;
} while (false);
$t18 = __loadI32($l0 + 472);
$l1 = $t18;
do {
$t19 = __loadI64($l0 + 480);
$l7 = $t19;
$t20 = __loadI64($l0 + 488);
$l8 = $t20;
$t21 = __ltu64($l7, $l8);
if ($t21) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l7, $l8, 4, 3396011801);
$t22 = __loadI32($l4 + 16);
$l1 = $t22;
$t23 = __loadI64($l4 + 24);
$l8 = $t23;
__storeI64($l0 + 472, 0);
__storeI64($l0 + 488, $l8);
__storeI32($l0 + 472, $l1);
} while (false);
__storeI64($l0 + 480, __add64($l7, 1));
$l0 = ($l1 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l0 + 2, $l3);
__storeI3216($l0, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
$s0 = (int)(__ltu64($l6, 128));
return $s0;
} while (false);
F38::run(1698005900, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1698005900, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1698005900, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
