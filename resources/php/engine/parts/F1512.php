<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1512 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$t0 = __loadF64($l2 + 24);
$l4 = $t0;
do {
$t1 = __loadF64($l2 + 16);
$l5 = $t1;
$t2 = (((int)(($l5 <= (0.0)))) === 0);
if ($t2) { break 1; }
$t3 = (((int)(($l4 <= (0.0)))) === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t4);
$t5 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t5);
$t6 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t6);
$t7 = __loadI64($l1);
__storeI64($l0, $t7);
return;
} while (false);
do {
$t8 = $l3 & 1;
if ($t8) { break 1; }
$t9 = __loadI64($l2 + 24);
__storeI64($l0 + 24, $t9);
$t10 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t10);
$t11 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l2);
__storeI64($l0, $t12);
return;
} while (false);
$t13 = __loadF64($l1);
$l6 = $t13;
$t14 = __loadF64($l2);
$l7 = $t14;
$t15 = F157::run($l6, $l7);
$l8 = $t15;
$t16 = __loadF64($l1 + 8);
$l9 = $t16;
$t17 = __loadF64($l2 + 8);
$l10 = $t17;
$t18 = F157::run($l9, $l10);
$l11 = $t18;
$t19 = __loadF64($l1 + 24);
$l12 = $t19;
$t20 = __loadF64($l1 + 16);
$t21 = F152::run($l6 + $t20, $l5 + $l7);
__storeF64($l0 + 16, $t21 - $l8);
__storeF64($l0 + 8, $l11);
__storeF64($l0, $l8);
$t22 = F152::run($l9 + $l12, $l4 + $l10);
__storeF64($l0 + 24, $t22 - $l11);
}
}
