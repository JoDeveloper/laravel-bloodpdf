<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F111 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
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
$l15 = 0;
$l16 = 0;
$t0 = __loadI32($l2);
$l4 = $t0;
$t1 = __loadI32($l2 + 4);
$l5 = $t1;
do {
do {
$t2 = __loadI32((($l1 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 16);
$l6 = $t2;
$t3 = ($l6 >= 2);
if ($t3) { break 1; }
$l7 = 0;
$l1 = 4294967279;
break 2;
} while (false);
do {
do {
do {
$t4 = __loadI32($l1 + 4);
$l7 = $t4;
$l8 = __mul32($l3, 632);
$t5 = ($l7 < $l8);
if ($t5) { break 1; }
$t6 = __loadI32($l2 + 8);
$l9 = $t6;
$l10 = ($l7 - $l8) & 0xFFFFFFFF;
$l11 = 0;
do {
do {
$t7 = __loadI32($l2 + 12);
$l12 = $t7;
$t8 = ($l12 <= 16);
if ($t8) { break 1; }
$l7 = 0;
$l13 = $l12;
break 2;
} while (false);
$l7 = 0;
do {
$t9 = ($l5 < 2);
if ($t9) { break 1; }
$t10 = __loadI3216U($l4);
$l7 = $t10;
} while (false);
$l13 = ($l12 + 16) & 0xFFFFFFFF;
$l9 = (($l7 << ($l12 & 31)) & 0xFFFFFFFF) | $l9;
$l7 = 2;
} while (false);
$l12 = __mul32($l3, 396);
do {
do {
$l14 = $l9 & 255;
$t11 = ($l14 < $l10);
if ($t11) { break 1; }
$l8 = 0;
break 2;
} while (false);
$t12 = __loadI32($l1);
$l15 = ($t12 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t13 = __loadI32((($l15 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t13;
$l11 = $l8 >> (16 & 31);
$t14 = (($l8 & 255) < 9);
if ($t14) { break 1; }
$l16 = ($l8 + 24) & 0xFFFFFFFF;
$l8 = 0;
do {
$l9 = $l9 >> (8 & 31);
$l11 = ((($l11 + $l14) & 0xFFFFFFFF) + ($l9 & (((4294967295 << ($l16 & 31)) & 0xFFFFFFFF) ^ 4294967295))) & 0xFFFFFFFF;
$t15 = ($l11 >= $l10);
if ($t15) { break 1; }
$t16 = __loadI32((($l15 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t16;
} while (false);
$l13 = ($l13 + 4294967288) & 0xFFFFFFFF;
$l11 = $l8 >> (16 & 31);
} while (false);
$t17 = __loadI32($l1 + 12);
$l10 = $t17;
$t18 = ($l10 < $l12);
if ($t18) { break 2; }
$l9 = $l9 >> ($l8 & 31);
$l14 = ($l10 - $l12) & 0xFFFFFFFF;
do {
do {
$l8 = ($l13 - ($l8 & 255)) & 0xFFFFFFFF;
$t19 = ($l8 <= 16);
if ($t19) { break 1; }
$l13 = $l8;
break 2;
} while (false);
$l10 = 0;
do {
$t20 = ($l5 < $l7);
if ($t20) { break 1; }
$t21 = ((($l5 - $l7) & 0xFFFFFFFF) < 2);
if ($t21) { break 1; }
$t22 = __loadI3216U((($l4 + $l7) & 0xFFFFFFFF));
$l10 = $t22;
} while (false);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l13 = ($l8 + 16) & 0xFFFFFFFF;
$l9 = (($l10 << ($l8 & 31)) & 0xFFFFFFFF) | $l9;
} while (false);
$l10 = 0;
do {
do {
$l15 = $l9 & 255;
$t23 = ($l15 < $l14);
if ($t23) { break 1; }
$l8 = 0;
break 2;
} while (false);
$t24 = __loadI32($l1 + 8);
$l12 = ($t24 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t25 = __loadI32((($l12 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t25;
$l10 = $l8 >> (16 & 31);
$t26 = (($l8 & 255) < 9);
if ($t26) { break 1; }
$l16 = ($l8 + 24) & 0xFFFFFFFF;
$l8 = 0;
do {
$l9 = $l9 >> (8 & 31);
$l10 = ((($l10 + $l15) & 0xFFFFFFFF) + ($l9 & (((4294967295 << ($l16 & 31)) & 0xFFFFFFFF) ^ 4294967295))) & 0xFFFFFFFF;
$t27 = ($l10 >= $l14);
if ($t27) { break 1; }
$t28 = __loadI32((($l12 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t28;
} while (false);
$l13 = ($l13 + 4294967288) & 0xFFFFFFFF;
$l10 = $l8 >> (16 & 31);
} while (false);
$l9 = $l9 >> ($l8 & 31);
$l12 = ($l13 - ($l8 & 255)) & 0xFFFFFFFF;
$l10 = $l10 & 31;
$l8 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$t29 = __loadI3216U($l8 + 1188460);
$l13 = $t29;
$t30 = __loadI328U($l8 + 1188462);
$l8 = $t30;
do {
do {
$t31 = ($l10 !== 25);
if ($t31) { break 1; }
do {
do {
$t32 = ($l12 <= 16);
if ($t32) { break 1; }
$l10 = $l12;
break 2;
} while (false);
$l14 = 0;
do {
$t33 = ($l5 < $l7);
if ($t33) { break 1; }
$t34 = ((($l5 - $l7) & 0xFFFFFFFF) < 2);
if ($t34) { break 1; }
$t35 = __loadI3216U((($l4 + $l7) & 0xFFFFFFFF));
$l14 = $t35;
} while (false);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l10 = ($l12 + 16) & 0xFFFFFFFF;
$l9 = (($l14 << ($l12 & 31)) & 0xFFFFFFFF) | $l9;
} while (false);
$l14 = $l9 >> (16 & 31);
$l15 = $l9 & 65535;
do {
do {
$l9 = ($l10 + 4294967280) & 0xFFFFFFFF;
$t36 = ($l9 <= 16);
if ($t36) { break 1; }
$l10 = $l9;
break 2;
} while (false);
$l12 = 0;
do {
$t37 = ($l5 < $l7);
if ($t37) { break 1; }
$t38 = ((($l5 - $l7) & 0xFFFFFFFF) < 2);
if ($t38) { break 1; }
$t39 = __loadI3216U((($l4 + $l7) & 0xFFFFFFFF));
$l12 = $t39;
} while (false);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l14 = (($l12 << ($l9 & 31)) & 0xFFFFFFFF) | $l14;
} while (false);
$l9 = ($l8 + 4294967280) & 0xFFFFFFFF;
$l12 = ($l10 - $l9) & 0xFFFFFFFF;
$l10 = $l14 >> ($l9 & 31);
$l9 = ((($l14 & (((4294967295 << ($l9 & 31)) & 0xFFFFFFFF) ^ 4294967295)) << (16 & 31)) & 0xFFFFFFFF) | $l15;
break 2;
} while (false);
do {
do {
$t40 = ($l12 <= 16);
if ($t40) { break 1; }
$l10 = $l12;
break 2;
} while (false);
$l14 = 0;
do {
$t41 = ($l5 < $l7);
if ($t41) { break 1; }
$t42 = ((($l5 - $l7) & 0xFFFFFFFF) < 2);
if ($t42) { break 1; }
$t43 = __loadI3216U((($l4 + $l7) & 0xFFFFFFFF));
$l14 = $t43;
} while (false);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l10 = ($l12 + 16) & 0xFFFFFFFF;
$l9 = (($l14 << ($l12 & 31)) & 0xFFFFFFFF) | $l9;
} while (false);
$l12 = ($l10 - $l8) & 0xFFFFFFFF;
$l10 = $l9 >> ($l8 & 31);
$l9 = $l9 & (((4294967295 << ($l8 & 31)) & 0xFFFFFFFF) ^ 4294967295);
} while (false);
__storeI32((($l1 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 32, ($l9 + $l13) & 0xFFFFFFFF);
$l1 = ($l1 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l1 + 44) & 0xFFFFFFFF;
$t44 = __loadI32($l1 + 48);
$l9 = $t44;
$t45 = __loadI32($l1 + 44);
$l1 = $t45;
do {
do {
$t46 = $l11;
if ($t46 === 0) { break 5; } elseif ($t46 === 1) { break 1; } else { break 2; }
} while (false);
$l1 = ($l9 + 1) & 0xFFFFFFFF;
break 4;
} while (false);
$l1 = ($l11 + 4294967294) & 0xFFFFFFFF;
break 3;
} while (false);
F23::run($l8, $l7, $l7, 1188232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l12, $l10, $l10, 1188248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l3, $l9);
__storeI32($l2 + 12, $l12);
__storeI32($l2 + 8, $l10);
__storeI32($l3 + 4, ($l1 - ((($l1 < $l6)) ? 0 : $l6)) & 0xFFFFFFFF);
do {
$t47 = ($l7 > $l5);
if ($t47) { break 1; }
$l1 = 1;
break 2;
} while (false);
F23::run($l7, $l5, $l5, 1188652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l2 + 4, ($l5 - $l7) & 0xFFFFFFFF);
__storeI32($l2, ($l4 + $l7) & 0xFFFFFFFF);
__storeI32($l0 + 16, $l1);
$t48 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t48);
$t49 = __loadI64($l2);
__storeI64($l0, $t49);
}
}
