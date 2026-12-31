<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F47 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l8 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l8;
$l9 = 1;
do {
$t0 = $l1 & 1;
if ($t0) { break 1; }
$l2 = 0;
__storeI32($l8 + 12, 0);
$t1 = __loadI32($l5);
$l10 = $t1;
do {
do {
do {
$t2 = __loadI32($l5 + 4);
$l1 = $t2;
$t3 = ($l1 <= 14);
if ($t3) { break 1; }
$l6 = $l1;
break 2;
} while (false);
$t4 = __loadI32($l5 + 12);
$l11 = $t4;
$l12 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t5 = __loadI32($l5 + 8);
$l13 = $t5;
$l14 = ($l6 + $l13) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t6 = ($l11 === $l9);
if ($t6) { break 3; }
$l15 = ($l13 + $l9) & 0xFFFFFFFF;
$t7 = ($l15 >= $l7);
if ($t7) { break 3; }
__storeI32($l5 + 12, $l12);
$l6 = ($l1 + 8) & 0xFFFFFFFF;
__storeI32($l5 + 4, $l6);
__storeI32($l5 + 8, ($l15 + 1) & 0xFFFFFFFF);
$t8 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$l10 = (($t8 << ($l1 & 31)) & 0xFFFFFFFF) | $l10;
__storeI32($l5, $l10);
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l15 = (int)(($l1 < 7));
$l1 = $l6;
$t9 = $l15;
if ($t9) { continue 1; }
break;
}
} while (false);
do {
do {
$l1 = $l10 & 255;
$t10 = ($l1 < $l4);
if ($t10) { break 1; }
$l9 = 0;
break 2;
} while (false);
$t11 = __loadI32((($l3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t11;
$l2 = $l9 >> (16 & 31);
$t12 = (($l9 & 255) < 9);
if ($t12) { break 1; }
$l12 = ($l9 + 24) & 0xFFFFFFFF;
$l9 = 0;
do {
$l10 = $l10 >> (8 & 31);
$l1 = ((($l2 + $l1) & 0xFFFFFFFF) + (($l10 & (((4294967295 << ($l12 & 31)) & 0xFFFFFFFF) ^ 4294967295)) & 127)) & 0xFFFFFFFF;
$t13 = ($l1 >= $l4);
if ($t13) { break 1; }
$t14 = __loadI32((($l3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t14;
} while (false);
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l2 = $l9 >> (16 & 31);
} while (false);
__storeI32($l5, $l10 >> ($l9 & 31));
__storeI32($l5 + 4, ($l6 - ($l9 & 255)) & 0xFFFFFFFF);
$l9 = 1;
break 2;
} while (false);
$t15 = F46::run($l3, $l4, $l5, ($l8 + 12) & 0xFFFFFFFF);
$l9 = $t15;
$t16 = __loadI32($l8 + 12);
$l2 = ($l9) ? $t16 : 0;
} while (false);
__storeI32($l0 + 4, $l2);
__storeI328($l0, $l9);
$__bloodpdfWoff2G0 = ($l8 + 16) & 0xFFFFFFFF;
}
}
