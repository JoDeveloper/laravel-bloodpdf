<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1972 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 1;
do {
$t0 = F1976::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 600);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U($l0 + 176);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI328U($l0 + 1016);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 680);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = __loadI328U($l0 + 3109);
$t11 = ($t10 === 3);
if ($t11) { break 1; }
do {
$t12 = F1379::run(($l0 + 760) & 0xFFFFFFFF);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = __loadI328U($l0 + 3027);
$t15 = (((($t14 + 4294967295) & 0xFFFFFFFF) & 255) > 253);
if ($t15) { break 1; }
$t16 = __loadF64($l0 + 2696);
$t17 = (((int)(($t16 > (0.0)))) === 0);
if ($t17) { break 1; }
$t18 = __loadI328U($l0 + 2707);
$t19 = (((($t18 + 4294967295) & 0xFFFFFFFF) & 255) >= 254);
if ($t19) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t20 = __loadI64($l0 + 2536);
$l2 = __add64($t20, 1);
$l3 = 240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = __add64($l2, -1);
$t21 = (((int)(($l2 === 0))) === 0);
if ($t21) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = 1;
$t22 = __loadI32($l0 + 2528);
$l4 = ($t22 + $l3) & 0xFFFFFFFF;
$t23 = __loadI328U((($l4 + 4294967216) & 0xFFFFFFFF));
$t24 = $t23;
if ($t24) { break 2; }
$t25 = __loadI328U((($l4 + 4294967056) & 0xFFFFFFFF));
$t26 = $t25;
if ($t26) { break 2; }
$l3 = ($l3 + 440) & 0xFFFFFFFF;
$t27 = __loadI328U($l4);
$t28 = ($t27 === 0);
if ($t28) { continue 1; }
break;
}
} while (false);
return $l1;
}
}
