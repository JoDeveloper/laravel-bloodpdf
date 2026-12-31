<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F139 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = (($l1 >> (1 & 31)) + $l1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l3 = (int)(($l2 < $l1));
$t0 = $l3;
if ($t0) { break 1; }
$l4 = ($l2 - $l1) & 0xFFFFFFFF;
break 2;
} while (false);
$t1 = __loadI64($l0);
$l5 = $t1;
$l6 = ($l0 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t2 = __loadI64($l6);
__storeI64($l0, $t2);
__storeI64($l6, $l5);
$l4 = 0;
} while (false);
do {
$l7 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l6 = $l7 | 1;
$l8 = ($l3) ? $l2 : $l1;
$t3 = ($l6 >= $l8);
if ($t3) { break 1; }
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$t4 = ($l7 < $l8);
if ($t4) { break 1; }
$l9 = $l6;
break 2;
} while (false);
do {
do {
$l10 = ($l0 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = __loadI32($l10);
$l3 = $t5;
$l3 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l11 = ($l0 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t6 = __loadI32($l11);
$l7 = $t6;
$l7 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$l7 = (((int)(($l3 > $l7))) - ((int)(($l3 < $l7)))) & 0xFFFFFFFF;
$t7 = ($l7 === 0);
if ($t7) { break 1; }
$l7 = $l7 >> (31 & 31);
break 2;
} while (false);
$t8 = __loadI32($l10 + 4);
$t9 = __loadI32($l11 + 4);
$l7 = (int)(($t8 < $t9));
} while (false);
$l9 = ($l6 + $l7) & 0xFFFFFFFF;
} while (false);
do {
do {
$l10 = ($l0 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t10 = __loadI32($l10);
$l6 = $t10;
$l4 = ((($l6 ^ (__rotl32($l6, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l6, 32 - (8 & 31)));
$l11 = ($l0 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = __loadI32($l11);
$l6 = $t11;
$l6 = ((($l6 ^ (__rotl32($l6, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l6, 32 - (8 & 31)));
$l6 = (((int)(($l4 > $l6))) - ((int)(($l4 < $l6)))) & 0xFFFFFFFF;
$t12 = ($l6 === 0);
if ($t12) { break 1; }
$t13 = (__s32($l6) >= __s32(0));
if ($t13) { break 4; }
break 2;
} while (false);
$t14 = __loadI32($l10 + 4);
$t15 = __loadI32($l11 + 4);
$t16 = ($t14 >= $t15);
if ($t16) { break 3; }
} while (false);
$l6 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l4 = ($l10 + $l6) & 0xFFFFFFFF;
$t17 = __loadI32($l4);
$l7 = $t17;
$l3 = ($l11 + $l6) & 0xFFFFFFFF;
$t18 = __loadI32($l3);
__storeI32($l4, $t18);
__storeI32($l3, $l7);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$t19 = ($l6 !== 8);
if ($t19) { continue 1; }
break;
}
$l4 = $l9;
$l7 = ($l9 << (1 & 31)) & 0xFFFFFFFF;
$l6 = $l7 | 1;
$t20 = ($l6 < $l8);
if ($t20) { continue 1; }
break;
}
} while (false);
$t21 = $l2;
if ($t21) { continue 1; }
break;
}
}
}
