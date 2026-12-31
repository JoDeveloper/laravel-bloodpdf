<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F140 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l4 = 0;
$l5 = 0;
do {
$t0 = ($l3 < 8);
if ($t0) { break 1; }
$l3 = $l3 >> (3 & 31);
$l4 = ($l3 << (5 & 31)) & 0xFFFFFFFF;
$l5 = __mul32($l3, 56);
$t1 = F140::run($l0, ($l0 + $l4) & 0xFFFFFFFF, ($l0 + $l5) & 0xFFFFFFFF, $l3);
$l0 = $t1;
$t2 = F140::run($l1, ($l1 + $l4) & 0xFFFFFFFF, ($l1 + $l5) & 0xFFFFFFFF, $l3);
$l1 = $t2;
$t3 = F140::run($l2, ($l2 + $l4) & 0xFFFFFFFF, ($l2 + $l5) & 0xFFFFFFFF, $l3);
$l2 = $t3;
} while (false);
do {
do {
$t4 = __loadI32($l0);
$l3 = $t4;
$l4 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$t5 = __loadI32($l1);
$l3 = $t5;
$l3 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l3 = (((int)(($l4 > $l3))) - ((int)(($l4 < $l3)))) & 0xFFFFFFFF;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$l4 = $l3 >> (31 & 31);
break 2;
} while (false);
$t7 = __loadI32($l0 + 4);
$t8 = __loadI32($l1 + 4);
$l4 = (int)(($t7 < $t8));
} while (false);
do {
do {
$t9 = __loadI32($l0);
$l3 = $t9;
$l5 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$t10 = __loadI32($l2);
$l3 = $t10;
$l3 = ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31)));
$l3 = (((int)(($l5 > $l3))) - ((int)(($l5 < $l3)))) & 0xFFFFFFFF;
$t11 = ($l3 === 0);
if ($t11) { break 1; }
$l3 = $l3 >> (31 & 31);
break 2;
} while (false);
$t12 = __loadI32($l0 + 4);
$t13 = __loadI32($l2 + 4);
$l3 = (int)(($t12 < $t13));
} while (false);
do {
$t14 = ($l4 !== $l3);
if ($t14) { break 1; }
do {
do {
$t15 = __loadI32($l1);
$l0 = $t15;
$l3 = ((($l0 ^ (__rotl32($l0, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l0, 32 - (8 & 31)));
$t16 = __loadI32($l2);
$l0 = $t16;
$l0 = ((($l0 ^ (__rotl32($l0, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l0, 32 - (8 & 31)));
$l0 = (((int)(($l3 > $l0))) - ((int)(($l3 < $l0)))) & 0xFFFFFFFF;
$t17 = ($l0 === 0);
if ($t17) { break 1; }
$l0 = $l0 >> (31 & 31);
break 2;
} while (false);
$t18 = __loadI32($l1 + 4);
$t19 = __loadI32($l2 + 4);
$l0 = (int)(($t18 < $t19));
} while (false);
$l0 = ($l4 ^ $l0) ? $l2 : $l1;
} while (false);
return $l0;
}
}
