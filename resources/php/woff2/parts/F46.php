<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F46 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l2 + 4);
$l4 = $t0;
$t1 = $l4;
if ($t1) { break 1; }
$t2 = $l1;
if ($t2) { break 2; }
$l2 = 0;
break 3;
} while (false);
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t3 = __loadI32($l2);
$l8 = $t3;
$l9 = $l8 & 255;
$t4 = ($l9 >= $l1);
if ($t4) { break 3; }
$t5 = __loadI32((($l0 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t5;
$l6 = $l7 >> (16 & 31);
$t6 = (($l7 & 255) < 9);
if ($t6) { break 3; }
$t7 = ($l4 < 9);
if ($t7) { break 5; }
$l10 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l5 = 0;
$l11 = 0;
do {
$l7 = ((($l6 + $l9) & 0xFFFFFFFF) + (($l8 & (((4294967295 << ($l7 & 31)) & 0xFFFFFFFF) ^ 4294967295)) >> (8 & 31))) & 0xFFFFFFFF;
$t8 = ($l7 >= $l1);
if ($t8) { break 1; }
$t9 = __loadI32((($l0 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t9;
} while (false);
$l1 = $l11 & 255;
$t10 = ($l10 < $l1);
if ($t10) { break 5; }
$l5 = ($l1 + 8) & 0xFFFFFFFF;
__storeI32($l2 + 4, ($l4 - $l5) & 0xFFFFFFFF);
__storeI32($l2, $l8 >> ($l5 & 31));
$l6 = $l11 >> (16 & 31);
break 4;
} while (false);
$l5 = 0;
$t11 = __loadI32($l0);
$l2 = $t11;
$t12 = $l2 & 255;
if ($t12) { break 4; }
} while (false);
$l6 = $l2 >> (16 & 31);
break 2;
} while (false);
$l1 = $l7 & 15;
$t13 = ($l4 < $l1);
if ($t13) { break 2; }
__storeI32($l2 + 4, ($l4 - $l1) & 0xFFFFFFFF);
__storeI32($l2, $l8 >> ($l1 & 31));
} while (false);
__storeI32($l3, $l6);
$l5 = 1;
} while (false);
return $l5;
}
}
