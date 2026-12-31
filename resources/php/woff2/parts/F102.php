<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F102 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($l0 + 4) & 0xFFFFFFFF;
do {
$l6 = ($l1 + 1) & 0xFFFFFFFF;
$t0 = __loadI3216U($l0 + 94);
$l7 = $t0;
$t1 = ($l6 > $l7);
if ($t1) { break 1; }
$l8 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l9 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
do {
$l10 = ((($l7 - $l1) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$l11 = (int)(($l10 === 0));
$t2 = $l11;
if ($t2) { break 1; }
__copy($__bloodpdfWoff2M, ($l5 + $l9) & 0xFFFFFFFF, ($l5 + $l8) & 0xFFFFFFFF, $l10);
} while (false);
$t3 = $l11;
if ($t3) { break 1; }
$l11 = ($l0 + 48) & 0xFFFFFFFF;
__copy($__bloodpdfWoff2M, ($l11 + $l9) & 0xFFFFFFFF, ($l11 + $l8) & 0xFFFFFFFF, $l10);
} while (false);
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l0 + $l9) & 0xFFFFFFFF) + 48, $l3);
__storeI32((($l5 + $l9) & 0xFFFFFFFF), $l2);
$l5 = ($l0 + 96) & 0xFFFFFFFF;
do {
$l3 = ($l7 + 2) & 0xFFFFFFFF;
$l2 = ($l1 + 2) & 0xFFFFFFFF;
$t4 = ($l3 <= $l2);
if ($t4) { break 1; }
$l9 = ((($l7 - $l1) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t5 = ($l9 === 0);
if ($t5) { break 1; }
__copy($__bloodpdfWoff2M, ($l5 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l5 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9);
} while (false);
__storeI32((($l5 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
__storeI3216($l0 + 94, $l8);
do {
$t6 = ($l6 >= $l3);
if ($t6) { break 1; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = ((((($l1 << (2 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 100) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t7 = __loadI32($l7);
$l6 = $t7;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
__storeI3216($l6 + 92, $l1);
__storeI32($l6, $l0);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t8 = ($l5 !== $l1);
if ($t8) { continue 1; }
break;
}
} while (false);
}
}
