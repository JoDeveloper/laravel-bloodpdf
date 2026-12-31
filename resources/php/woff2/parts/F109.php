<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F109 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
do {
do {
$t0 = ($l3 < $l4);
if ($t0) { break 1; }
$t1 = ((($l3 - $l4) & 0xFFFFFFFF) > 3);
if ($t1) { break 2; }
} while (false);
$t2 = __loadI64(0 + 1065040);
__storeI64($l0 + 8, $t2);
$t3 = __loadI64(0 + 1065032);
__storeI64($l0, $t3);
return;
} while (false);
$l2 = ($l2 + $l4) & 0xFFFFFFFF;
$t4 = __loadI328U($l2 + 1);
$l4 = $t4;
$t5 = __loadI32($l1 + 12);
$l5 = $t5;
$t6 = __loadI32($l1 + 8);
$l6 = $t6;
$t7 = __loadI32($l1);
$l7 = $t7;
$l3 = 1192548;
do {
$t8 = __loadI32($l1 + 4);
$l8 = $t8;
$t9 = __loadI328U($l2);
$l9 = $t9;
$t10 = ($l8 <= $l9);
if ($t10) { break 1; }
$t11 = __loadI32((($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t11;
$l3 = (($l5 < $l1)) ? 1192548 : ((((($l5 - $l1) & 0xFFFFFFFF) < 256)) ? 1192548 : (($l6 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
} while (false);
$t12 = __loadI328U($l2 + 2);
$l10 = $t12;
$l1 = $l3;
do {
$t13 = ($l4 === $l9);
if ($t13) { break 1; }
$l1 = 1192548;
$t14 = ($l8 <= $l4);
if ($t14) { break 1; }
$t15 = __loadI32((($l7 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t15;
$l1 = (($l5 < $l1)) ? 1192548 : ((((($l5 - $l1) & 0xFFFFFFFF) < 256)) ? 1192548 : (($l6 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
} while (false);
$t16 = __loadI328U($l2 + 3);
$l11 = $t16;
$l2 = $l1;
do {
$t17 = ($l10 === $l4);
if ($t17) { break 1; }
$l2 = $l3;
$t18 = ($l10 === $l9);
if ($t18) { break 1; }
$l2 = 1192548;
$t19 = ($l8 <= $l10);
if ($t19) { break 1; }
$t20 = __loadI32((($l7 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t20;
$l2 = (($l5 < $l2)) ? 1192548 : ((((($l5 - $l2) & 0xFFFFFFFF) < 256)) ? 1192548 : (($l6 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
} while (false);
$l12 = $l2;
do {
$t21 = ($l11 === $l10);
if ($t21) { break 1; }
$l12 = $l1;
$t22 = ($l11 === $l4);
if ($t22) { break 1; }
$l12 = $l3;
$t23 = ($l11 === $l9);
if ($t23) { break 1; }
$l12 = 1192548;
$t24 = ($l8 <= $l11);
if ($t24) { break 1; }
$t25 = __loadI32((($l7 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t25;
$l12 = (($l5 < $l4)) ? 1192548 : ((((($l5 - $l4) & 0xFFFFFFFF) < 256)) ? 1192548 : (($l6 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
} while (false);
__storeI32($l0 + 12, $l12);
__storeI32($l0 + 8, $l2);
__storeI32($l0 + 4, $l1);
__storeI32($l0, $l3);
}
}
