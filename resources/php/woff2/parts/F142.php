<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F142 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
do {
do {
do {
$t0 = __loadI32($l1);
$l3 = $t0;
$l4 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l5 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t1 = __loadI32($l5);
$l3 = $t1;
$l3 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l3 = (((int)(($l4 > $l3))) - ((int)(($l4 < $l3)))) & 0xFFFFFFFF;
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = (__s32($l3) < __s32(0));
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = __loadI32($l1 + 4);
$t5 = __loadI32((($l1 + 4294967292) & 0xFFFFFFFF));
$t6 = ($t4 >= $t5);
if ($t6) { break 2; }
} while (false);
$t7 = __loadI64($l1);
$l6 = $t7;
$t8 = __loadI64($l5);
__storeI64($l1, $t8);
__storeI64($l2 + 8, $l6);
do {
$t9 = ($l5 === $l0);
if ($t9) { break 1; }
$l7 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$l1 = ($l1 + 4294967280) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t10 = __loadI32($l2 + 8);
$l3 = $t10;
$l4 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$t11 = __loadI32($l1);
$l3 = $t11;
$l3 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l3 = (((int)(($l4 > $l3))) - ((int)(($l4 < $l3)))) & 0xFFFFFFFF;
$t12 = ($l3 === 0);
if ($t12) { break 1; }
$t13 = (__s32($l3) < __s32(0));
if ($t13) { break 2; }
break 5;
} while (false);
$t14 = __loadI32((($l1 + 4) & 0xFFFFFFFF));
$t15 = ($t14 <= $l7);
if ($t15) { break 3; }
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t16 = __loadI64($l1);
__storeI64((($l1 + 8) & 0xFFFFFFFF), $t16);
$l3 = (int)(($l1 !== $l0));
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$t17 = $l3;
if ($t17) { continue 1; }
break;
}
$l5 = ($l4 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$l5 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
__storeI64($l5, $l6);
return;
} while (false);
}
}
