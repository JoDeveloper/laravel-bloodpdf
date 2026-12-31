<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F110 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = ($l3 < $l4);
if ($t0) { break 1; }
$t1 = ((($l3 - $l4) & 0xFFFFFFFF) < 64);
if ($t1) { break 1; }
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
$t2 = __loadI32($l1 + 12);
$l6 = $t2;
$t3 = __loadI32($l1 + 8);
$l7 = $t3;
$t4 = __loadI32($l1 + 4);
$l8 = $t4;
$t5 = __loadI32($l1);
$l9 = $t5;
$l4 = 0;
$l2 = 4294967295;
$l3 = 1062504;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t6 = __loadI328U((($l5 + $l4) & 0xFFFFFFFF));
$l1 = $t6;
$t7 = ($l2 === $l1);
if ($t7) { break 1; }
$l3 = 1192548;
do {
$t8 = ($l8 <= $l1);
if ($t8) { break 1; }
$t9 = __loadI32((($l9 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t9;
$l3 = (($l6 < $l3)) ? 1192548 : ((((($l6 - $l3) & 0xFFFFFFFF) < 632)) ? 1192548 : (($l7 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
} while (false);
$l2 = $l1;
} while (false);
__storeI32($l0, $l3);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t10 = ($l4 !== 64);
if ($t10) { continue 1; }
break 3;
}
} while (false);
__copy($__bloodpdfWoff2M, $l0, 1062248, 256);
} while (false);
}
}
