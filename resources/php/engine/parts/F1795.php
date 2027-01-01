<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1795 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
do {
do {
$t0 = __loadF64($l1 + 16);
$l3 = $t0;
$t1 = ($l3 >= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 16);
$t3 = F152::run(0.0, $t2);
$l3 = $t3;
$t4 = __loadF64($l2 + 24);
$t5 = F152::run(0.0, $t4);
$l4 = $t5;
$t6 = __loadF64($l2 + 8);
$l5 = $t6;
$t7 = __loadF64($l2);
$l6 = $t7;
break 2;
} while (false);
$t8 = __loadF64($l1);
$l4 = $t8;
$t9 = __loadF64($l2);
$l7 = $t9;
$t10 = F152::run($l4, $l7);
$l6 = $t10;
$t11 = __loadF64($l1 + 8);
$l8 = $t11;
$t12 = __loadF64($l2 + 8);
$l9 = $t12;
$t13 = F152::run($l8, $l9);
$l5 = $t13;
$t14 = __loadF64($l2 + 16);
$t15 = F157::run($l4 + $l3, $l7 + $t14);
$l3 = $t15;
$t16 = __loadF64($l1 + 24);
$t17 = __loadF64($l2 + 24);
$t18 = F157::run($l8 + $t16, $l9 + $t17);
$l4 = $t18;
$t19 = F152::run(0.0, $l3 - $l6);
$l3 = $t19;
$t20 = F152::run(0.0, $l4 - $l5);
$l4 = $t20;
} while (false);
__storeF64($l0 + 24, $l4);
__storeF64($l0 + 16, $l3);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l6);
}
}
