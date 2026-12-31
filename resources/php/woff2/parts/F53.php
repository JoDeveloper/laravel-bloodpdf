<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F53 {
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
$l5 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l5;
$t0 = __loadI32($l1 + 8);
$l6 = $t0;
$t1 = __loadI32($l1 + 12);
$l7 = $t1;
$t2 = __loadI32($l1 + 4);
$l8 = $t2;
$t3 = __loadI32($l1);
$l9 = $t3;
$t4 = __loadI328U($l0);
$l10 = $t4;
$l11 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t5 = $l10 & 255;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } else { break 1; }
} while (false);
do {
do {
$t6 = ($l8 === 0);
if ($t6) { break 1; }
$l12 = $l9;
break 2;
} while (false);
$l8 = 2;
$t7 = ($l7 === 0);
if ($t7) { break 11; }
$t8 = ($l6 >= $l4);
if ($t8) { break 11; }
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
__storeI32($l1 + 12, $l7);
$l10 = ($l6 + 1) & 0xFFFFFFFF;
__storeI32($l1 + 8, $l10);
$t9 = __loadI328U((($l3 + $l6) & 0xFFFFFFFF));
$l12 = $l9 | $t9;
$l8 = 8;
$l6 = $l10;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l8);
$l11 = 1;
$l9 = $l12 >> (1 & 31);
__storeI32($l1, $l9);
$l10 = 1;
$t10 = $l12 & 1;
if ($t10) { break 5; }
__storeI32($l2, 0);
$l8 = 1;
break 10;
} while (false);
do {
do {
$t11 = ($l8 <= 2);
if ($t11) { break 1; }
$l12 = $l6;
$l10 = $l9;
$l11 = $l8;
break 2;
} while (false);
$t12 = ($l7 === 0);
if ($t12) { break 3; }
$t13 = ($l6 >= $l4);
if ($t13) { break 3; }
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
__storeI32($l1 + 12, $l7);
$l12 = ($l6 + 1) & 0xFFFFFFFF;
__storeI32($l1 + 8, $l12);
$l11 = $l8 | 8;
$t14 = __loadI328U((($l3 + $l6) & 0xFFFFFFFF));
$l10 = (($t14 << ($l8 & 31)) & 0xFFFFFFFF) | $l9;
} while (false);
$l8 = ($l11 + 4294967293) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l8);
$l9 = $l10 >> (3 & 31);
__storeI32($l1, $l9);
$l11 = $l10 & 7;
$t15 = $l11;
if ($t15) { break 3; }
__storeI328($l0, 0);
$l8 = 1;
__storeI32($l2, 1);
break 9;
} while (false);
__storeI32($l5 + 12, $l11);
do {
$t16 = __loadI32($l2);
$l13 = $t16;
$t17 = ($l13 > 24);
if ($t17) { break 1; }
do {
$t18 = ($l8 < $l13);
if ($t18) { break 1; }
$l11 = $l8;
break 8;
} while (false);
$l10 = ($l7 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t19 = ($l10 === 4294967295);
if ($t19) { break 7; }
$t20 = ($l6 >= $l4);
if ($t20) { break 7; }
__storeI32($l1 + 12, $l10);
$l11 = ($l8 + 8) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l11);
$l12 = ($l6 + 1) & 0xFFFFFFFF;
__storeI32($l1 + 8, $l12);
$t21 = __loadI328U((($l3 + $l6) & 0xFFFFFFFF));
$l9 = (($t21 << ($l8 & 31)) & 0xFFFFFFFF) | $l9;
__storeI32($l1, $l9);
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l6 = $l12;
$l8 = $l11;
$t22 = ($l11 >= $l13);
if ($t22) { break 8; }
continue 1;
}
} while (false);
$t23 = F50::run($l1, $l13, ($l5 + 12) & 0xFFFFFFFF, $l3, $l4);
$t24 = ($t23 === 0);
if ($t24) { break 5; }
$t25 = __loadI32($l5 + 12);
$l1 = $t25;
break 7;
} while (false);
__storeI328($l0, 1);
$l8 = 2;
break 7;
} while (false);
__storeI32($l2, $l11);
$l10 = 2;
$l6 = $l12;
} while (false);
__storeI328($l0, $l10);
continue 1;
}
} while (false);
$l8 = 2;
__storeI328($l0, 2);
break 3;
} while (false);
__storeI32($l1 + 4, ($l11 - $l13) & 0xFFFFFFFF);
__storeI32($l1, $l9 >> ($l13 & 31));
$l1 = $l9 & (((4294967295 << ($l13 & 31)) & 0xFFFFFFFF) ^ 4294967295);
} while (false);
__storeI328($l0, 0);
$l8 = 1;
__storeI32($l2, ($l1 + ((1 << ($l13 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
} while (false);
$__bloodpdfWoff2G0 = ($l5 + 16) & 0xFFFFFFFF;
return $l8;
}
}
