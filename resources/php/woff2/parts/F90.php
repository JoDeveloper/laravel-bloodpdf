<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F90 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = __loadI32($l0 + 8);
$l2 = $t0;
do {
do {
$t1 = ($l1 >= 128);
if ($t1) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t2 = ($l1 >= 2048);
if ($t2) { break 1; }
$l3 = 2;
break 2;
} while (false);
$l3 = (($l1 < 65536)) ? 3 : 4;
} while (false);
do {
$t3 = __loadI32($l0);
$t4 = ($l3 <= (($t3 - $l2) & 0xFFFFFFFF));
if ($t4) { break 1; }
F85::run($l0, $l2, $l3);
} while (false);
$t5 = __loadI32($l0 + 4);
$l4 = ($t5 + $l2) & 0xFFFFFFFF;
do {
do {
$t6 = ($l1 < 128);
if ($t6) { break 1; }
$l5 = ($l1 & 63) | 4294967168;
$l6 = $l1 >> (6 & 31);
do {
$t7 = ($l1 >= 2048);
if ($t7) { break 1; }
__storeI328($l4 + 1, $l5);
__storeI328($l4, $l6 | 192);
break 3;
} while (false);
$l7 = $l1 >> (12 & 31);
$l6 = ($l6 & 63) | 4294967168;
do {
$t8 = ($l1 > 65535);
if ($t8) { break 1; }
__storeI328($l4 + 2, $l5);
__storeI328($l4 + 1, $l6);
__storeI328($l4, $l7 | 224);
break 3;
} while (false);
__storeI328($l4 + 3, $l5);
__storeI328($l4 + 2, $l6);
__storeI328($l4 + 1, ($l7 & 63) | 4294967168);
__storeI328($l4, ($l1 >> (18 & 31)) | 4294967280);
break 2;
} while (false);
__storeI328($l4, $l1);
} while (false);
__storeI32($l0 + 8, ($l3 + $l2) & 0xFFFFFFFF);
return 0;
}
}
