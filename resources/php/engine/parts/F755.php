<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F755 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$l8 = __shru64($l5, 4);
$t0 = ($l8 !== 0);
if ($t0) { break 1; }
do {
$t1 = __loadI64($l0 + 16);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI6432U($l0);
F70::run($t3);
} while (false);
$l5 = 0;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
do {
$t4 = __loadI64($l1 + 16);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadI6432U($l1);
F70::run($t6);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
break 2;
} while (false);
do {
$l9 = $l5 & -16;
$t7 = !__ltu64($l6, $l9);
if ($t7) { break 1; }
$t8 = __ltu64($l6, $l4);
if ($t8) { break 1; }
do {
$t9 = __loadI64($l0 + 8);
$l5 = $t9;
$l10 = $l8 << (1 & 63);
$t10 = ($l5 === $l10);
if ($t10) { break 1; }
$t11 = F720::run($l10, 8, 1194070857);
$l11 = ($t11 & 0xFFFFFFFF);
do {
$l12 = ((($l8 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$t12 = ($l12 === 0);
if ($t12) { break 1; }
__fill($__bloodpdfEngineM, $l11, 128, $l12);
} while (false);
do {
$t13 = __loadI64($l0 + 16);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l0);
F70::run($t15);
} while (false);
__storeI64($l0 + 16, $l10);
__storeI64($l0 + 8, $l10);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
do {
$t16 = __loadI64($l1 + 8);
$t17 = ($t16 === $l9);
if ($t17) { break 1; }
$t18 = F721::run($l9, 4, 1194070857);
$l11 = ($t18 & 0xFFFFFFFF);
do {
$t19 = __loadI64($l1 + 16);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = __loadI6432U($l1);
F70::run($t21);
} while (false);
__storeI64($l1 + 16, $l9);
__storeI64($l1 + 8, $l9);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l11);
} while (false);
$t22 = __loadI32($l0);
$l11 = $t22;
do {
$t23 = __loadI64($l0 + 16);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l7 + 24, 0);
__storeI64($l7 + 40, 0);
__storeI64($l7 + 32, $l10);
__storeI32($l7 + 24, $l11);
F529::run(($l7 + 24) & 0xFFFFFFFF, $l10, $l10, 1194070857);
$t25 = __loadI32($l7 + 24);
$l11 = $t25;
__storeI32($l0, $l11);
$t26 = __loadI64($l7 + 32);
__storeI64($l0 + 8, $t26);
$t27 = __loadI64($l7 + 40);
__storeI64($l0 + 16, $t27);
} while (false);
do {
$t28 = ($l5 !== $l10);
if ($t28) { break 1; }
$l5 = $l10;
$l0 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l5 === 0);
if ($t29) { break 2; }
__storeI64($l0, -9187201950435737472);
$l5 = __add64($l5, -1);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l0 = (int)(($l4 === 0));
$l8 = 0;
$t30 = __loadI32($l1);
$l12 = $t30;
do {
$t31 = __loadI64($l1 + 16);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l7, 0);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, $l9);
__storeI32($l7, $l12);
F169::run($l7, $l9, $l9, 1194070857);
$t33 = __loadI32($l7);
$l12 = $t33;
__storeI32($l1, $l12);
$t34 = __loadI64($l7 + 8);
__storeI64($l1 + 8, $t34);
$t35 = __loadI64($l7 + 16);
__storeI64($l1 + 16, $t35);
} while (false);
$l3 = ($l0) ? 437376 : $l3;
$l13 = __add64($l9, 4294967295);
$l9 = __add64($l10, -1);
$l14 = __add64($l10, -2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t36 = ($l8 === $l4);
if ($t36) { break 1; }
$l1 = ($l8 & 0xFFFFFFFF);
$t37 = __loadI6432U((($l3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t37;
$l15 = __shru64($l10, 25);
do {
$l5 = $l9 & $l10;
$l0 = ($l11 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t38 = __loadI64($l0);
$l16 = $t38;
$l17 = $l16 & -9187201950435737472;
$t39 = ($l17 === 0);
if ($t39) { break 1; }
$l10 = __ctz64($l17);
__storeI64($l0, (($l15 | 128) << (($l10 & 56) & 63)) ^ $l16);
break 3;
} while (false);
do {
$l5 = ($l10 ^ 1) & $l9;
$l0 = ($l11 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t40 = __loadI64($l0);
$l16 = $t40;
$l17 = $l16 & -9187201950435737472;
$t41 = ($l17 === 0);
if ($t41) { break 1; }
$l10 = __ctz64($l17);
__storeI64($l0, (($l15 | 128) << (($l10 & 56) & 63)) ^ $l16);
break 3;
} while (false);
$l5 = __add64(($l14 & $l10), 2);
$l10 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l5 = $l5 & $l14;
$l0 = ($l11 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t42 = __loadI64($l0);
$l16 = $t42;
$l17 = $l16 & -9187201950435737472;
$t43 = ($l17 === 0);
if ($t43) { break 1; }
$l10 = __ctz64($l17);
__storeI64($l0, (($l15 | 128) << (($l10 & 56) & 63)) ^ $l16);
break 4;
} while (false);
do {
$l16 = ($l5 | 1) & $l9;
$l0 = ($l11 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t44 = __loadI64($l0);
$l17 = $t44;
$l18 = $l17 & -9187201950435737472;
$t45 = ($l18 === 0);
if ($t45) { break 1; }
$l10 = __ctz64($l18);
__storeI64($l0, (($l15 | 128) << (($l10 & 56) & 63)) ^ $l17);
$l5 = $l16;
break 4;
} while (false);
$l5 = __add64($l10, $l5);
$l10 = __add64($l10, 2);
continue 1;
}
} while (false);
$l5 = __sub64($l6, $l4);
break 4;
} while (false);
$l8 = __add64($l8, 1);
__storeI32((($l12 + (((((((__shru64($l10, 3)) | ($l5 << (3 & 63))) & $l13) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
continue 1;
}
} while (false);
F45::run(597035428, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2, $l5);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
}
}
