<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2607 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$l4 = \unpack('q', \pack('e', $l2))[1];
$l5 = (__shru64($l4, 52)) & 2047;
$t0 = ($l5 !== 2047);
if ($t0) { break 1; }
do {
do {
do {
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
$t2 = __loadI64($l1);
$l4 = $t2;
$t3 = __ltu64($l5, $l4);
if ($t3) { break 1; }
$t4 = __ltu64(3, (__sub64($l5, $l4)));
if ($t4) { break 2; }
} while (false);
$t5 = F2772::run($l0, $l4);
$l4 = $t5;
break 2;
} while (false);
$t6 = __loadI32($l0);
__storeI32((($t6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1819047278);
$l4 = __add64($l4, 4);
} while (false);
__storeI64($l1, $l4);
break 2;
} while (false);
$l6 = 0;
do {
$l7 = $l4 & 4503599627370495;
$t7 = (($l5 | $l7) !== 0);
if ($t7) { break 1; }
$l8 = (int)(($l4 < 0));
F2773::run($l0, $l1, ($l8) ? 808333357 : 3157552, 0, 0, ($l8) ? 4 : 3);
break 2;
} while (false);
do {
$t8 = F2112::run($l5, $l7);
$l9 = $t8;
$t9 = ($l9 !== 0);
if ($t9) { break 1; }
F2627::run($l3, $l5, $l7);
$t10 = __loadI64($l3 + 8);
$l6 = $t10;
$t11 = __loadI64($l3);
$l9 = $t11;
} while (false);
F2628::run(($l3 + 16) & 0xFFFFFFFF, $l9);
$t12 = __loadI64($l3 + 16);
$t13 = __loadI64($l3 + 24);
$t14 = __loadI64($l3 + 32);
$t15 = __loadI64($l3 + 40);
$l5 = $t15;
F2118::run(($l3 + 16) & 0xFFFFFFFF, $t12, $t13, $t14, $l5, __add64($l5, $l6), 4, 1);
$t16 = __loadI64($l3 + 40);
$l7 = $t16;
$t17 = __loadI64($l3 + 32);
$l9 = $t17;
$t18 = __loadI64($l3 + 24);
$l5 = $t18;
$t19 = __loadI64($l3 + 16);
$l6 = $t19;
do {
$t20 = ($l4 > -1);
if ($t20) { break 1; }
$l9 = ($l9 << (8 & 63)) | (__shru64($l5, 56));
$l5 = ($l5 << (8 & 63)) | (__shru64($l6, 56));
$l7 = __add64($l7, 1);
$l6 = ($l6 << (8 & 63)) | 45;
} while (false);
F2773::run($l0, $l1, $l6, $l5, $l9, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
