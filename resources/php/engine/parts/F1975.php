<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1975 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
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
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = $l3 & 1;
$t0 = __loadI32($l0 + 448);
$t1 = __loadI64($l0 + 456);
$t2 = F1976::run($t0, $t1);
$l8 = $t2;
$t3 = __loadI64($l0 + 312);
$l9 = $t3;
$l10 = ($l9 & 0xFFFFFFFF);
$t4 = __loadI32($l0 + 304);
$l11 = $t4;
do {
do {
$t5 = __loadI64($l0 + 320);
$l12 = $t5;
$t6 = !__ltu64($l9, $l12);
if ($t6) { break 1; }
$l13 = 0;
break 2;
} while (false);
F68::run(($l6 + 40) & 0xFFFFFFFF, $l11, $l9, $l12, 28, 3307835485);
$t7 = __loadI32($l6 + 40);
$l11 = $t7;
$t8 = __loadI64($l6 + 48);
$l12 = $t8;
__storeI64($l0 + 304, 0);
__storeI64($l0 + 320, $l12);
__storeI32($l0 + 304, $l11);
$l13 = (int)(($l12 === 0));
} while (false);
$l14 = $l8;
$l15 = __add64($l9, 1);
__storeI64($l0 + 312, $l15);
$l3 = ($l11 + (__mul32($l10, 28))) & 0xFFFFFFFF;
__storeI328($l3 + 27, $l7);
__storeI328($l3 + 26, $l1);
__storeI3216($l3 + 24, $l2);
__storeI32($l3 + 20, 0);
__storeI32($l3 + 16, $l5);
__storeI32($l3 + 12, $l4);
__storeI64($l3 + 4, -1);
__storeI32($l3, $l8);
$t9 = __loadI32($l0 + 328);
$l5 = $t9;
do {
$t10 = __loadI64($l0 + 336);
$l12 = $t10;
$t11 = __loadI64($l0 + 344);
$l16 = $t11;
$t12 = __ltu64($l12, $l16);
if ($t12) { break 1; }
F68::run(($l6 + 24) & 0xFFFFFFFF, $l5, $l12, $l16, 4, 3307835485);
$t13 = __loadI32($l6 + 24);
$l5 = $t13;
$t14 = __loadI64($l6 + 32);
$l16 = $t14;
__storeI64($l0 + 328, 0);
__storeI64($l0 + 344, $l16);
__storeI32($l0 + 328, $l5);
} while (false);
$l16 = __add64($l12, 1);
__storeI64($l0 + 336, $l16);
__storeI32((($l5 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 4294967295);
do {
do {
do {
$t15 = __ltu64($l12, $l14);
if ($t15) { break 1; }
$t16 = __loadI32((($l5 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t16;
$t17 = __loadI32($l0 + 352);
$l4 = $t17;
do {
$t18 = __loadI64($l0 + 360);
$l12 = $t18;
$t19 = __loadI64($l0 + 368);
$l17 = $t19;
$t20 = __ltu64($l12, $l17);
if ($t20) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l4, $l12, $l17, 4, 3307835485);
$t21 = __loadI32($l6 + 8);
$l4 = $t21;
$t22 = __loadI64($l6 + 16);
$l17 = $t22;
__storeI64($l0 + 352, 0);
__storeI64($l0 + 368, $l17);
__storeI32($l0 + 352, $l4);
} while (false);
__storeI64($l0 + 360, __add64($l12, 1));
__storeI32((($l4 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
do {
do {
$t23 = ($l3 === 4294967295);
if ($t23) { break 1; }
$t24 = __ltu64($l9, $l3);
if ($t24) { break 5; }
do {
$t25 = ($l13 === 0);
if ($t25) { break 1; }
__storeI64($l6 + 104, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l15);
__storeI32($l6 + 104, $l11);
F583::run(($l6 + 104) & 0xFFFFFFFF, $l15, $l15, 3307835485);
$t26 = __loadI32($l6 + 104);
$l11 = $t26;
__storeI32($l0 + 304, $l11);
$t27 = __loadI64($l6 + 112);
__storeI64($l0 + 312, $t27);
$t28 = __loadI64($l6 + 120);
__storeI64($l0 + 320, $t28);
} while (false);
__storeI32((($l11 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 8, $l10);
break 2;
} while (false);
$t29 = __ltu64($l9, $l14);
if ($t29) { break 3; }
do {
$t30 = ($l13 === 0);
if ($t30) { break 1; }
__storeI64($l6 + 80, 0);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 88, $l15);
__storeI32($l6 + 80, $l11);
F583::run(($l6 + 80) & 0xFFFFFFFF, $l15, $l15, 3307835485);
$t31 = __loadI32($l6 + 80);
$l11 = $t31;
__storeI32($l0 + 304, $l11);
$t32 = __loadI64($l6 + 88);
__storeI64($l0 + 312, $t32);
$t33 = __loadI64($l6 + 96);
__storeI64($l0 + 320, $t33);
} while (false);
__storeI32((($l11 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 4, $l10);
} while (false);
do {
$t34 = __loadI64($l0 + 344);
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
__storeI64($l6 + 56, 0);
__storeI64($l6 + 72, 0);
__storeI64($l6 + 64, $l16);
__storeI32($l6 + 56, $l5);
F169::run(($l6 + 56) & 0xFFFFFFFF, $l16, $l16, 3307835485);
$t36 = __loadI32($l6 + 56);
$l5 = $t36;
__storeI32($l0 + 328, $l5);
$t37 = __loadI64($l6 + 64);
__storeI64($l0 + 336, $t37);
$t38 = __loadI64($l6 + 72);
__storeI64($l0 + 344, $t38);
} while (false);
__storeI32((($l5 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
} while (false);
F41::run(1653917742, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1653917742, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1653917742, 49);
throw new \RuntimeException('wasm trap: unreachable');
}
}
