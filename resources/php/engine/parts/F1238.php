<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1238 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l4 = 0;
do {
$t0 = __loadF64($l0);
$l5 = $t0;
$t1 = (((int)(($l5 > (0.0)))) === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 12);
$l6 = $t2;
$t3 = ($l6 < 2);
if ($t3) { break 1; }
$t4 = __loadF64($l1);
$t5 = ($l5 != $t4);
if ($t5) { break 1; }
$t6 = __loadF64($l2);
$t7 = ($l5 != $t6);
if ($t7) { break 1; }
$t8 = __loadF64($l3);
$t9 = ($l5 != $t8);
if ($t9) { break 1; }
$t10 = __loadI328U($l1 + 12);
$t11 = ($l6 !== ($t10 & 255));
if ($t11) { break 1; }
$t12 = __loadI328U($l2 + 12);
$t13 = ($l6 !== ($t12 & 255));
if ($t13) { break 1; }
$t14 = __loadI328U($l3 + 12);
$t15 = ($l6 !== ($t14 & 255));
if ($t15) { break 1; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t16 = F277::run($l0, ($l1 + 8) & 0xFFFFFFFF);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$t18 = F277::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 1; }
$t20 = F277::run($l0, ($l3 + 8) & 0xFFFFFFFF);
$l4 = $t20;
} while (false);
return $l4;
}
}
