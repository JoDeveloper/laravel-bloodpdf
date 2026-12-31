<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F116 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l1);
$l8 = $t1;
do {
do {
do {
$t2 = __loadI32($l1 + 4);
$l9 = $t2;
$l10 = (($l4 << (2 & 31)) & 0xFFFFFFFF) & 124;
$t3 = __loadI328U($l10 + 1188462);
$l11 = $t3;
$t4 = ($l9 < $l11);
if ($t4) { break 1; }
$l12 = $l9;
break 2;
} while (false);
$t5 = __loadI32($l1 + 12);
$l7 = ($t5 + 4294967295) & 0xFFFFFFFF;
$t6 = __loadI32($l1 + 8);
$l3 = $t6;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t7 = ($l7 === 4294967295);
if ($t7) { break 2; }
$t8 = ($l3 >= $l6);
if ($t8) { break 2; }
__storeI32($l1 + 12, $l7);
$l12 = ($l9 + 8) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l12);
$l13 = ($l3 + 1) & 0xFFFFFFFF;
__storeI32($l1 + 8, $l13);
$t9 = __loadI328U((($l5 + $l3) & 0xFFFFFFFF));
$l8 = (($t9 << ($l9 & 31)) & 0xFFFFFFFF) | $l8;
__storeI32($l1, $l8);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l3 = $l13;
$l9 = $l12;
$t10 = ($l12 >= $l11);
if ($t10) { break 3; }
continue 1;
}
} while (false);
__storeI32($l0 + 28, $l4);
$l7 = 0;
$l1 = 1;
break 2;
} while (false);
__storeI32($l1 + 4, ($l12 - $l11) & 0xFFFFFFFF);
__storeI32($l1, $l8 >> ($l11 & 31));
$t11 = __loadI3216U((($l10 + 1188460) & 0xFFFFFFFF));
__storeI32($l2, (($l8 & (((4294967295 << ($l11 & 31)) & 0xFFFFFFFF) ^ 4294967295)) + $t11) & 0xFFFFFFFF);
$l7 = 1;
$l1 = 0;
} while (false);
__storeI328($l0 + 68, $l1);
} while (false);
return $l7;
}
}
