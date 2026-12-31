<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F137 {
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
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l0 + 8);
$l2 = $t0;
$l3 = ((($l2 ^ (__rotl32($l2, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l2, 32 - (8 & 31)));
$t1 = __loadI32($l0);
$l2 = $t1;
$l2 = ((($l2 ^ (__rotl32($l2, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l2, 32 - (8 & 31)));
$l2 = (((int)(($l3 > $l2))) - ((int)(($l3 < $l2)))) & 0xFFFFFFFF;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = (__s32($l2) > __s32(4294967295));
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = __loadI32($l0 + 12);
$t5 = __loadI32($l0 + 4);
$t6 = ($t4 < $t5);
if ($t6) { break 2; }
} while (false);
$l4 = ((($l1 << (3 & 31)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l2 = 2;
$l5 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t7 = __loadI32((($l6 + 16) & 0xFFFFFFFF));
$l3 = $t7;
$l7 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$t8 = __loadI32((($l6 + 8) & 0xFFFFFFFF));
$l3 = $t8;
$l3 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l3 = (((int)(($l7 > $l3))) - ((int)(($l7 < $l3)))) & 0xFFFFFFFF;
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$l6 = 0;
$t10 = (__s32($l3) < __s32(0));
if ($t10) { break 5; }
break 2;
} while (false);
$t11 = __loadI32((($l6 + 20) & 0xFFFFFFFF));
$t12 = __loadI32((($l6 + 12) & 0xFFFFFFFF));
$t13 = ($t11 >= $t12);
if ($t13) { break 1; }
$l6 = 0;
break 4;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t14 = ($l4 !== $l5);
if ($t14) { continue 1; }
break 6;
}
} while (false);
$l4 = ((($l1 << (3 & 31)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l2 = 2;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t15 = __loadI32((($l6 + 16) & 0xFFFFFFFF));
$l3 = $t15;
$l7 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$t16 = __loadI32((($l6 + 8) & 0xFFFFFFFF));
$l3 = $t16;
$l3 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l3 = (((int)(($l7 > $l3))) - ((int)(($l7 < $l3)))) & 0xFFFFFFFF;
$t17 = ($l3 === 0);
if ($t17) { break 1; }
$t18 = (__s32($l3) < __s32(0));
if ($t18) { break 2; }
break 4;
} while (false);
$t19 = __loadI32((($l6 + 20) & 0xFFFFFFFF));
$t20 = __loadI32((($l6 + 12) & 0xFFFFFFFF));
$t21 = ($t19 >= $t20);
if ($t21) { break 3; }
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t22 = ($l4 !== $l5);
if ($t22) { continue 1; }
break 4;
}
} while (false);
$l6 = 1;
} while (false);
$t23 = ($l2 !== $l1);
if ($t23) { break 2; }
$t24 = ($l6 === 0);
if ($t24) { break 3; }
} while (false);
$l8 = $l1 >> (1 & 31);
$l7 = ((((($l1 << (3 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l2 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l3 = ($l0 + $l2) & 0xFFFFFFFF;
$t25 = __loadI32($l3);
$l5 = $t25;
$l6 = ($l7 + $l2) & 0xFFFFFFFF;
$t26 = __loadI32($l6);
__storeI32($l3, $t26);
__storeI32($l6, $l5);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t27 = ($l2 !== 8);
if ($t27) { continue 1; }
break;
}
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t28 = ($l4 !== $l8);
if ($t28) { continue 1; }
break 3;
}
} while (false);
F138::run($l0, $l1, 0, (((__clz32(($l1 | 1))) << (1 & 31)) & 0xFFFFFFFF) ^ 62);
} while (false);
}
}
