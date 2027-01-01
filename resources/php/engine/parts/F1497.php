<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1497 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F1498::run(($l7 + 14) & 0xFFFFFFFF, $l1);
$t0 = __loadI328U($l7 + 15);
$l8 = $t0;
$t1 = __loadI328U($l7 + 14);
$l1 = $t1;
do {
do {
$t2 = (((int)(($l3 > (0.0)))) === 0);
if ($t2) { break 1; }
$t3 = (((int)(($l5 > (0.0)))) === 0);
if ($t3) { break 1; }
$t4 = (($l1 & 255) !== 2);
if ($t4) { break 1; }
$t5 = F152::run(1.0, \floor(((__fdiv($l3, $l5)) + (0.5))));
$l3 = __fdiv($l3, $t5);
$t6 = (($l8 & 255) === 2);
if ($t6) { break 2; }
$t7 = __loadI328U($l2 + 40);
$t8 = $t7 & 255;
if ($t8) { break 2; }
$t9 = __loadI328U($l2 + 48);
$t10 = (((($t9 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t10) { break 2; }
$l6 = $l6 * (__fdiv($l3, $l5));
break 2;
} while (false);
$l3 = $l5;
} while (false);
do {
do {
$t11 = (((int)(($l6 > (0.0)))) === 0);
if ($t11) { break 1; }
$t12 = (((int)(($l4 > (0.0)))) === 0);
if ($t12) { break 1; }
$t13 = (($l8 & 255) !== 2);
if ($t13) { break 1; }
$t14 = F152::run(1.0, \floor(((__fdiv($l4, $l6)) + (0.5))));
$l5 = __fdiv($l4, $t14);
$t15 = (($l1 & 255) === 2);
if ($t15) { break 2; }
$t16 = __loadI328U($l2 + 16);
$t17 = $t16 & 255;
if ($t17) { break 2; }
$t18 = __loadI328U($l2 + 48);
$t19 = (((($t18 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t19) { break 2; }
$l3 = $l3 * (__fdiv($l5, $l6));
break 2;
} while (false);
$l5 = $l6;
} while (false);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
