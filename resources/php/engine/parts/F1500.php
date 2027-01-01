<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1500 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __loadI328U($l1 + 40);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
__storeF64($l7 + 648, $l6);
__storeF64($l7 + 640, $l5);
__storeF64($l7 + 632, $l4);
__storeF64($l7 + 624, $l3);
$t2 = __loadI32($l1 + 44);
F1829::run($l0, $t2, ($l7 + 624) & 0xFFFFFFFF);
break 2;
} while (false);
F1515::run($l0);
$t3 = F1546::run($l3);
$l8 = $t3;
$t4 = F1546::run($l4);
$l9 = $t4;
$t5 = __loadF64($l2 + 8);
$t6 = __loadF64($l2 + 24);
$l10 = $t5 + $t6;
do {
do {
$t7 = __loadF64($l2);
$t8 = __loadF64($l2 + 16);
$t9 = $l3 + $l5;
$l3 = $t7 + $t8;
$t10 = (((int)(((\abs(($t9 - $l3))) < (0.01)))) === 0);
if ($t10) { break 1; }
$t11 = F1546::run($l3);
$l3 = $t11 - $l8;
break 2;
} while (false);
$t12 = F1546::run($l5);
$l3 = $t12;
} while (false);
do {
do {
$t13 = (((int)(((\abs((($l4 + $l6) - $l10))) < (0.01)))) === 0);
if ($t13) { break 1; }
$t14 = F1546::run($l10);
$l10 = $t14 - $l9;
break 2;
} while (false);
$t15 = F1546::run($l6);
$l10 = $t15;
} while (false);
$t16 = __loadF64($l1 + 32);
$l11 = $t16;
$t17 = __loadF64($l1 + 24);
$l12 = $t17;
__storeI64($l7 + 664, 0);
__storeI64($l7 + 672, 0);
$l3 = (($l3 > (0.0))) ? (__fdiv($l3, $l5)) : (1.0);
$t18 = F157::run(__fdiv($l5, $l12), __fdiv($l6, $l11));
$l4 = $t18;
__storeF64($l7 + 656, $l3 * $l4);
$l10 = (($l10 > (0.0))) ? (__fdiv($l10, $l6)) : (1.0);
__storeF64($l7 + 680, $l10 * $l4);
__storeF64($l7 + 696, $l9 + ($l10 * (($l6 - ($l11 * $l4)) * (0.5))));
__storeF64($l7 + 688, $l8 + ($l3 * (($l5 - ($l12 * $l4)) * (0.5))));
F1518::run($l0, ($l7 + 656) & 0xFFFFFFFF);
$t19 = __loadI32($l1);
$l2 = $t19;
$t20 = __loadI64($l1 + 8);
$l13 = $t20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l13 === 0);
if ($t21) { break 2; }
__copy($__bloodpdfEngineM, $l7, $l2, 624);
F1830::run($l7);
F60::run($l0, $l7);
$l13 = __add64($l13, -1);
$l2 = ($l2 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1377::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 704) & 0xFFFFFFFF;
}
}
