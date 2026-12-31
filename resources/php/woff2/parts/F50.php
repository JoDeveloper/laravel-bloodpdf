<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F50 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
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
$l17 = 0;
$l5 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l5;
$l6 = 0;
__storeI32($l5 + 12, 0);
$t0 = __loadI32($l0 + 8);
$l7 = $t0;
$l8 = $l7;
$t1 = __loadI32($l0 + 12);
$l9 = $t1;
$l10 = $l9;
$t2 = __loadI32($l0);
$l11 = $t2;
$l12 = $l11;
$t3 = __loadI32($l0 + 4);
$l13 = $t3;
$l14 = $l13;
do {
do {
do {
$t4 = ($l13 > 15);
if ($t4) { break 1; }
$l15 = ($l3 + $l7) & 0xFFFFFFFF;
$l16 = 4294967295;
$l8 = $l13;
$l12 = $l11;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t5 = ($l9 === $l6);
if ($t5) { break 3; }
$l17 = ($l7 + $l6) & 0xFFFFFFFF;
$t6 = ($l17 >= $l4);
if ($t6) { break 3; }
__storeI32($l0 + 12, ($l9 + $l16) & 0xFFFFFFFF);
__storeI32($l0 + 8, ($l17 + 1) & 0xFFFFFFFF);
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$t7 = __loadI328U((($l15 + $l6) & 0xFFFFFFFF));
$l12 = (($t7 << ($l8 & 31)) & 0xFFFFFFFF) | $l12;
$l17 = (int)(($l8 < 8));
$l10 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l10;
$l14 = ($l8 + 8) & 0xFFFFFFFF;
$l8 = $l14;
$t8 = $l17;
if ($t8) { continue 1; }
break;
}
$l8 = ($l7 + $l10) & 0xFFFFFFFF;
$l10 = ($l9 - $l10) & 0xFFFFFFFF;
} while (false);
$l16 = ($l14 + 4294967280) & 0xFFFFFFFF;
__storeI32($l0 + 4, $l16);
$l17 = $l12 >> (16 & 31);
__storeI32($l0, $l17);
do {
do {
$l15 = ($l1 + 4294967280) & 0xFFFFFFFF;
$t9 = ($l15 > 24);
if ($t9) { break 1; }
do {
$t10 = ($l16 >= $l15);
if ($t10) { break 1; }
$l6 = ($l10 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t11 = ($l6 === 4294967295);
if ($t11) { break 5; }
$t12 = ($l8 >= $l4);
if ($t12) { break 5; }
__storeI32($l0 + 12, $l6);
$l14 = ($l8 + 1) & 0xFFFFFFFF;
__storeI32($l0 + 8, $l14);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t13 = __loadI328U((($l3 + $l8) & 0xFFFFFFFF));
$l17 = (($t13 << ($l16 & 31)) & 0xFFFFFFFF) | $l17;
$l8 = $l14;
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$t14 = ($l16 < $l15);
if ($t14) { continue 1; }
break;
}
} while (false);
__storeI32($l0 + 4, ($l16 - $l15) & 0xFFFFFFFF);
__storeI32($l0, $l17 >> ($l15 & 31));
$l6 = $l17 & (((4294967295 << ($l15 & 31)) & 0xFFFFFFFF) ^ 4294967295);
break 2;
} while (false);
$t15 = F50::run($l0, $l15, ($l5 + 12) & 0xFFFFFFFF, $l3, $l4);
$t16 = ($t15 === 0);
if ($t16) { break 2; }
$t17 = __loadI32($l5 + 12);
$l6 = $t17;
} while (false);
__storeI32($l2, (($l6 << (16 & 31)) & 0xFFFFFFFF) | ($l12 & 65535));
$l6 = 1;
break 2;
} while (false);
__storeI32($l0 + 12, $l9);
__storeI32($l0 + 8, $l7);
__storeI32($l0 + 4, $l13);
__storeI32($l0, $l11);
$l6 = 0;
} while (false);
$__bloodpdfWoff2G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
}
}
