<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1781 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l12 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
$l13 = (__ltu64($l5, 256)) ? $l5 : 256;
$t0 = __loadI64($l0 + 8);
$l5 = $t0;
$t1 = __ltu64($l5, $l13);
if ($t1) { break 1; }
$l13 = $l5;
break 2;
} while (false);
$l14 = ((($l5 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$t2 = __loadI64($l1 + 16);
$l15 = $t2;
$t3 = __loadI64($l0 + 16);
$l16 = $t3;
$t4 = __loadI64($l1 + 8);
$l17 = $t4;
$l18 = ($l17 & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l13 === $l5);
if ($t5) { break 2; }
$l19 = __sub64($l5, $l8);
$t6 = (((int)(($l5 < $l8))) !== ((int)(($l19 < 0))));
if ($t6) { break 3; }
F1780::run(($l12 + 64) & 0xFFFFFFFF, $l19, $l9, $l10, $l11);
$t7 = __loadI32($l0);
$l20 = $t7;
do {
$t8 = __ltu64($l5, $l16);
if ($t8) { break 1; }
F180::run(($l12 + 24) & 0xFFFFFFFF, $l20, $l5, $l16, 64, 3895699521);
$t9 = __loadI32($l12 + 24);
$l20 = $t9;
$t10 = __loadI64($l12 + 32);
$l16 = $t10;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l16);
__storeI32($l0, $l20);
} while (false);
__copy($__bloodpdfEngineM, ($l20 + $l14) & 0xFFFFFFFF, ($l12 + 64) & 0xFFFFFFFF, 64);
$l5 = __add64($l5, 1);
__storeI64($l0 + 8, $l5);
$t11 = __loadI32($l1);
$l20 = $t11;
do {
$t12 = __ltu64($l17, $l15);
if ($t12) { break 1; }
F68::run(($l12 + 8) & 0xFFFFFFFF, $l20, $l17, $l15, 1, 3895699521);
$t13 = __loadI32($l12 + 8);
$l20 = $t13;
$t14 = __loadI64($l12 + 16);
$l15 = $t14;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l15);
__storeI32($l1, $l20);
} while (false);
$l17 = __add64($l17, 1);
__storeI64($l1 + 8, $l17);
__storeI328((($l20 + $l18) & 0xFFFFFFFF), 0);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = 65536;
do {
$l17 = (__ltu64($l6, $l7)) ? $l7 : $l6;
$t15 = __ltu64((__divu64(65536, $l13)), $l17);
if ($t15) { break 1; }
$t16 = ($l17 === 0);
if ($t16) { break 3; }
$l5 = __mul64($l13, $l17);
} while (false);
$t17 = F721::run($l5, 1, 3895699521);
$l17 = $t17;
__storeI64($l12 + 40, 0);
__storeI64($l12 + 56, $l5);
__storeI64($l12 + 48, $l5);
__storeI6432($l12 + 40, $l17);
break 3;
} while (false);
F38::run(1947849760, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l12 + 56, 0);
__storeI64($l12 + 48, 0);
__storeI64($l12 + 40, 0);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l4 === 0);
if ($t18) { break 2; }
$t19 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$t20 = __loadI64($l3);
$t21 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
$t22 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
F1195::run(($l12 + 40) & 0xFFFFFFFF, $l13, $t19, $t20, $t21, $t22);
$l4 = __add64($l4, -1);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t23 = __loadI64($l2 + 16);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = __loadI6432U($l2);
F70::run($t25);
} while (false);
$t26 = __loadI64($l12 + 56);
__storeI64($l2 + 16, $t26);
$t27 = __loadI64($l12 + 48);
__storeI64($l2 + 8, $t27);
$t28 = __loadI64($l12 + 40);
__storeI64($l2, $t28);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 128) & 0xFFFFFFFF;
return $l13;
}
}
