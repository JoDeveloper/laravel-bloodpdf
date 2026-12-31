<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1800 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = F1851::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 424);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U($l0 + 176);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI328U($l0 + 888);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 2922);
$t9 = ($t8 === 3);
if ($t9) { break 1; }
$t10 = __loadI64($l0 + 2432);
$l1 = __add64($t10, 1);
$l2 = 240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = __add64($l1, -1);
$t11 = (((int)(($l1 === 0))) === 0);
if ($t11) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t12 = __loadI32($l0 + 2424);
$l3 = ($t12 + $l2) & 0xFFFFFFFF;
$t13 = __loadI328U((($l3 + 4294967216) & 0xFFFFFFFF));
$t14 = $t13;
if ($t14) { break 2; }
$t15 = __loadI328U((($l3 + 4294967056) & 0xFFFFFFFF));
$t16 = $t15;
if ($t16) { break 2; }
$l2 = ($l2 + 440) & 0xFFFFFFFF;
$t17 = __loadI328U($l3);
$t18 = ($t17 === 0);
if ($t18) { continue 1; }
break;
}
} while (false);
return 1;
}
}
