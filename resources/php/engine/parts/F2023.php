<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2023 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI32($l1);
$l5 = $t0;
$t1 = __loadI64($l1 + 8);
$l6 = $t1;
$l7 = $l6;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = ((($l5 + (__mul32($l9, 56))) & 0xFFFFFFFF) + 4294967240) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l6 === $l8);
if ($t2) { break 4; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
do {
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$t3 = __loadI328U($l9);
$t4 = $t3;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 4; } elseif ($t4 === 3) { continue 2; } else { break 1; }
} while (false);
break;
}
$t5 = __loadF64($l9 + 16);
$l11 = $l3 + $t5;
$t6 = __loadF64($l9 + 8);
$l12 = $l2 + $t6;
do {
$t7 = __loadI64($l1 + 16);
$t8 = (((int)(($t7 === 0))) === 0);
if ($t8) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F2027::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
$t9 = __loadI32($l4 + 8);
$l5 = $t9;
$t10 = __loadI64($l4 + 16);
$l7 = $t10;
$t11 = __loadI64($l4 + 24);
__storeI64($l1 + 16, $t11);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
} while (false);
$l9 = ($l5 + (__mul32($l10, 56))) & 0xFFFFFFFF;
__storeF64($l9 + 16, $l11);
__storeF64($l9 + 8, $l12);
__storeI328($l9, 0);
continue 4;
} while (false);
$t12 = __loadF64($l9 + 16);
$l11 = $l3 + $t12;
$t13 = __loadF64($l9 + 8);
$l12 = $l2 + $t13;
do {
$t14 = __loadI64($l1 + 16);
$t15 = (((int)(($t14 === 0))) === 0);
if ($t15) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F2027::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
$t16 = __loadI32($l4 + 8);
$l5 = $t16;
$t17 = __loadI64($l4 + 16);
$l7 = $t17;
$t18 = __loadI64($l4 + 24);
__storeI64($l1 + 16, $t18);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
} while (false);
$l9 = ($l5 + (__mul32($l10, 56))) & 0xFFFFFFFF;
__storeF64($l9 + 16, $l11);
__storeF64($l9 + 8, $l12);
__storeI328($l9, 1);
continue 3;
} while (false);
$t19 = __loadF64($l9 + 48);
$l11 = $l3 + $t19;
$t20 = __loadF64($l9 + 40);
$l12 = $l2 + $t20;
$t21 = __loadF64($l9 + 32);
$l13 = $l3 + $t21;
$t22 = __loadF64($l9 + 24);
$l14 = $l2 + $t22;
$t23 = __loadF64($l9 + 16);
$l15 = $l3 + $t23;
$t24 = __loadF64($l9 + 8);
$l16 = $l2 + $t24;
do {
$t25 = __loadI64($l1 + 16);
$t26 = (((int)(($t25 === 0))) === 0);
if ($t26) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F2027::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
$t27 = __loadI32($l4 + 8);
$l5 = $t27;
$t28 = __loadI64($l4 + 16);
$l7 = $t28;
$t29 = __loadI64($l4 + 24);
__storeI64($l1 + 16, $t29);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
} while (false);
$l9 = ($l5 + (__mul32($l10, 56))) & 0xFFFFFFFF;
__storeF64($l9 + 48, $l11);
__storeF64($l9 + 40, $l12);
__storeF64($l9 + 32, $l13);
__storeF64($l9 + 24, $l14);
__storeF64($l9 + 16, $l15);
__storeF64($l9 + 8, $l16);
__storeI328($l9, 2);
continue 2;
} while (false);
break;
}
$t30 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t30);
$t31 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t31);
$t32 = __loadI64($l1);
__storeI64($l0, $t32);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
