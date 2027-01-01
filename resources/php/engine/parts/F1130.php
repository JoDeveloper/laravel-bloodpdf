<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1130 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 1;
do {
$t0 = F496::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadF64($l0 + 2696);
$t3 = __loadI328U((($l0 + 2708) & 0xFFFFFFFF));
$t4 = F888::run($t2, $t3);
$t5 = ($t4 > (0.0));
if ($t5) { break 1; }
$t6 = __loadF64($l0 + 2712);
$t7 = __loadI328U((($l0 + 2724) & 0xFFFFFFFF));
$t8 = F888::run($t6, $t7);
$t9 = ($t8 > (0.0));
if ($t9) { break 1; }
$t10 = __loadF64($l0 + 2728);
$t11 = __loadI328U((($l0 + 2740) & 0xFFFFFFFF));
$t12 = F888::run($t10, $t11);
$t13 = ($t12 > (0.0));
if ($t13) { break 1; }
$t14 = __loadF64($l0 + 2744);
$t15 = __loadI328U((($l0 + 2756) & 0xFFFFFFFF));
$t16 = F888::run($t14, $t15);
$t17 = ($t16 > (0.0));
if ($t17) { break 1; }
F511::run(($l1 + 16) & 0xFFFFFFFF, ($l0 + 1448) & 0xFFFFFFFF, 0.0);
$t18 = __loadI64($l1 + 16);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
F511::run($l1, ($l0 + 1472) & 0xFFFFFFFF, 0.0);
$t20 = __loadI64($l1);
$l2 = (int)(($t20 !== 0));
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
