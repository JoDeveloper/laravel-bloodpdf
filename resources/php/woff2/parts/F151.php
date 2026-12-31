<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F151 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l5 = __mul32($l1, 12);
$l6 = 0;
$l1 = 255;
$l7 = 0;
$l8 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l10 = $l9;
$l11 = $l1;
$l9 = ($l0 + $l6) & 0xFFFFFFFF;
$t1 = __loadI328U((($l9 + 8) & 0xFFFFFFFF));
$l1 = $t1;
$l1 = ($l2) ? (($l6) ? $l1 : ($l1 | 64)) : $l1;
do {
do {
$l12 = $l8;
$t2 = __loadI32($l9);
$l8 = $t2;
$t3 = ($l12 !== $l8);
if ($t3) { break 1; }
$l1 = $l1 | 16;
break 2;
} while (false);
$l12 = ($l8 - $l12) & 0xFFFFFFFF;
$t4 = ((($l12 + 255) & 0xFFFFFFFF) >= 511);
if ($t4) { break 1; }
$l1 = (((__s32($l12) > __s32(0))) ? 18 : 2) | $l1;
} while (false);
do {
do {
$t5 = __loadI32((($l9 + 4) & 0xFFFFFFFF));
$l9 = $t5;
$t6 = ($l9 !== $l10);
if ($t6) { break 1; }
$l1 = $l1 | 32;
break 2;
} while (false);
$l10 = ($l9 - $l10) & 0xFFFFFFFF;
$t7 = ((($l10 + 255) & 0xFFFFFFFF) >= 511);
if ($t7) { break 1; }
$l1 = (((__s32($l10) > __s32(0))) ? 36 : 4) | $l1;
} while (false);
do {
do {
do {
$l10 = $l11 & 255;
$t8 = (($l1 & 255) !== $l10);
if ($t8) { break 1; }
$t9 = (($l7 & 255) !== 255);
if ($t9) { break 2; }
} while (false);
do {
$t10 = ($l10 === 255);
if ($t10) { break 1; }
do {
$t11 = $l7 & 255;
if ($t11) { break 1; }
do {
$t12 = __loadI32($l3 + 8);
$l7 = $t12;
$t13 = __loadI32($l3);
$t14 = ($l7 !== $t13);
if ($t14) { break 1; }
F34::run($l3);
} while (false);
__storeI32($l3 + 8, ($l7 + 1) & 0xFFFFFFFF);
$t15 = __loadI32($l3 + 4);
__storeI328((($t15 + $l7) & 0xFFFFFFFF), $l11);
break 2;
} while (false);
do {
$t16 = __loadI32($l3 + 8);
$l10 = $t16;
$t17 = __loadI32($l3);
$l13 = $t17;
$t18 = ($l10 !== $l13);
if ($t18) { break 1; }
F34::run($l3);
$t19 = __loadI32($l3);
$l13 = $t19;
} while (false);
$l12 = ($l10 + 1) & 0xFFFFFFFF;
__storeI32($l3 + 8, $l12);
$t20 = __loadI32($l3 + 4);
$l14 = $t20;
__storeI328((($l14 + $l10) & 0xFFFFFFFF), $l11 | 8);
do {
$t21 = ($l12 !== $l13);
if ($t21) { break 1; }
F34::run($l3);
$t22 = __loadI32($l3 + 4);
$l14 = $t22;
} while (false);
__storeI32($l3 + 8, ($l10 + 2) & 0xFFFFFFFF);
__storeI328((($l14 + $l12) & 0xFFFFFFFF), $l7);
} while (false);
$l7 = 0;
break 2;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$l6 = ($l6 + 12) & 0xFFFFFFFF;
$t23 = ($l5 !== $l6);
if ($t23) { continue 1; }
break;
}
do {
do {
$t24 = $l7 & 255;
if ($t24) { break 1; }
do {
$t25 = __loadI32($l3 + 8);
$l6 = $t25;
$t26 = __loadI32($l3);
$t27 = ($l6 !== $t26);
if ($t27) { break 1; }
F34::run($l3);
} while (false);
$t28 = __loadI32($l3 + 4);
__storeI328((($t28 + $l6) & 0xFFFFFFFF), $l1);
$l1 = ($l6 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$l10 = $l1 | 8;
do {
$t29 = __loadI32($l3 + 8);
$l1 = $t29;
$t30 = __loadI32($l3);
$l9 = $t30;
$t31 = ($l1 !== $l9);
if ($t31) { break 1; }
F34::run($l3);
$t32 = __loadI32($l3);
$l9 = $t32;
} while (false);
$l6 = ($l1 + 1) & 0xFFFFFFFF;
__storeI32($l3 + 8, $l6);
$t33 = __loadI32($l3 + 4);
$l8 = $t33;
__storeI328((($l8 + $l1) & 0xFFFFFFFF), $l10);
do {
$t34 = ($l6 !== $l9);
if ($t34) { break 1; }
F34::run($l3);
$t35 = __loadI32($l3 + 4);
$l8 = $t35;
} while (false);
__storeI328((($l8 + $l6) & 0xFFFFFFFF), $l7);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
__storeI32($l3 + 8, $l1);
$l6 = 0;
$l9 = $l5;
$l1 = $l0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$l7 = $l6;
$t36 = __loadI32($l1);
$l6 = $t36;
$t37 = ($l7 === $l6);
if ($t37) { break 1; }
do {
$l7 = ($l6 - $l7) & 0xFFFFFFFF;
$t38 = ((($l7 + 255) & 0xFFFFFFFF) < 511);
if ($t38) { break 1; }
__storeI3216($l4 + 14, (($l7 << (8 & 31)) & 0xFFFFFFFF) | (($l7 & 65280) >> (8 & 31)));
F17::run($l3, ($l4 + 14) & 0xFFFFFFFF, 2);
break 2;
} while (false);
$l8 = (__s32($l7) >> (31 & 31)) & 0xFFFFFFFF;
$l8 = (($l7 ^ $l8) - $l8) & 0xFFFFFFFF;
do {
$t39 = __loadI32($l3 + 8);
$l7 = $t39;
$t40 = __loadI32($l3);
$t41 = ($l7 !== $t40);
if ($t41) { break 1; }
F34::run($l3);
} while (false);
__storeI32($l3 + 8, ($l7 + 1) & 0xFFFFFFFF);
$t42 = __loadI32($l3 + 4);
__storeI328((($t42 + $l7) & 0xFFFFFFFF), $l8);
} while (false);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967284) & 0xFFFFFFFF;
$t43 = $l9;
if ($t43) { continue 1; }
break;
}
$l1 = ($l0 + 4) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$l9 = $l6;
$t44 = __loadI32($l1);
$l6 = $t44;
$t45 = ($l9 === $l6);
if ($t45) { break 1; }
do {
$l9 = ($l6 - $l9) & 0xFFFFFFFF;
$t46 = ((($l9 + 255) & 0xFFFFFFFF) < 511);
if ($t46) { break 1; }
__storeI3216($l4 + 12, (($l9 << (8 & 31)) & 0xFFFFFFFF) | (($l9 & 65280) >> (8 & 31)));
F17::run($l3, ($l4 + 12) & 0xFFFFFFFF, 2);
break 2;
} while (false);
$l7 = (__s32($l9) >> (31 & 31)) & 0xFFFFFFFF;
$l7 = (($l9 ^ $l7) - $l7) & 0xFFFFFFFF;
do {
$t47 = __loadI32($l3 + 8);
$l9 = $t47;
$t48 = __loadI32($l3);
$t49 = ($l9 !== $t48);
if ($t49) { break 1; }
F34::run($l3);
} while (false);
__storeI32($l3 + 8, ($l9 + 1) & 0xFFFFFFFF);
$t50 = __loadI32($l3 + 4);
__storeI328((($t50 + $l9) & 0xFFFFFFFF), $l7);
} while (false);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$t51 = $l5;
if ($t51) { continue 1; }
break;
}
} while (false);
$__bloodpdfWoff2G0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
