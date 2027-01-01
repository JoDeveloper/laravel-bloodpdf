<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F496 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI328U((($l0 + 3027) & 0xFFFFFFFF));
$t1 = $t0;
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
$t8 = __loadI64((($l0 + 2520) & 0xFFFFFFFF));
$l1 = $t8;
$t9 = __loadI64((($l0 + 2512) & 0xFFFFFFFF));
$t10 = (((int)((((($l1 < -6917529027641081856)) ? ((__shru64($l1, 56)) & 31) : $t9) === 0))) === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l0 + 2536);
$l1 = __add64($t11, 1);
$l2 = 240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = __add64($l1, -1);
$t12 = (((int)(($l1 === 0))) === 0);
if ($t12) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t13 = __loadI32($l0 + 2528);
$l3 = ($t13 + $l2) & 0xFFFFFFFF;
$t14 = __loadI64((($l3 + 184) & 0xFFFFFFFF));
$l4 = $t14;
$t15 = __loadI64((($l3 + 176) & 0xFFFFFFFF));
$t16 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t15) !== 0);
if ($t16) { break 2; }
$t17 = __loadI328U((($l3 + 4294967216) & 0xFFFFFFFF));
$t18 = $t17;
if ($t18) { break 2; }
$t19 = __loadI328U((($l3 + 4294967056) & 0xFFFFFFFF));
$t20 = $t19;
if ($t20) { break 2; }
$l2 = ($l2 + 440) & 0xFFFFFFFF;
$t21 = __loadI328U($l3);
$t22 = ($t21 === 0);
if ($t22) { continue 1; }
break;
}
} while (false);
return 1;
}
}
