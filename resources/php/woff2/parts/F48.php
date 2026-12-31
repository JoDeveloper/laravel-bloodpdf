<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F48 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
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
$t0 = __loadI32($l1 + 4);
$l3 = $t0;
$t1 = $l3;
if ($t1) { break 1; }
$t2 = __loadI32($l0);
$l1 = $t2;
$t3 = $l1 & 255;
if ($t3) { break 4; }
$l4 = $l1 >> (16 & 31);
break 2;
} while (false);
$t4 = __loadI32($l1);
$l5 = $t4;
$l6 = $l5 & 255;
$t5 = __loadI32((($l0 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t5;
$l4 = $l7 >> (16 & 31);
do {
$t6 = (($l7 & 255) < 9);
if ($t6) { break 1; }
$l8 = 0;
$t7 = ($l3 < 9);
if ($t7) { break 3; }
$l7 = ((($l4 + $l6) & 0xFFFFFFFF) + (($l5 & (((4294967295 << ($l7 & 31)) & 0xFFFFFFFF) ^ 4294967295)) >> (8 & 31))) & 0xFFFFFFFF;
$t8 = __loadI32((($l0 + ((((($l7 < 1079)) ? $l7 : 1079) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l0 = $t8;
$l7 = $l0 & 255;
$t9 = ((($l3 + 4294967288) & 0xFFFFFFFF) < $l7);
if ($t9) { break 3; }
$l7 = ($l7 + 8) & 0xFFFFFFFF;
__storeI32($l1 + 4, ($l3 - $l7) & 0xFFFFFFFF);
__storeI32($l1, $l5 >> ($l7 & 31));
$l4 = $l0 >> (16 & 31);
break 2;
} while (false);
$l0 = $l7 & 15;
$t10 = ($l3 < $l0);
if ($t10) { break 3; }
__storeI32($l1 + 4, ($l3 - $l0) & 0xFFFFFFFF);
__storeI32($l1, $l5 >> ($l0 & 31));
} while (false);
__storeI32($l2, $l4);
$l8 = 1;
} while (false);
$s0 = $l8;
return $s0;
} while (false);
return 0;
}
}
