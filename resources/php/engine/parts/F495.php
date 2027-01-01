<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F495 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l5 = 1.0;
do {
$t0 = ($l4 >= 256);
if ($t0) { break 1; }
$l5 = 1.0;
do {
$t1 = __loadI32($l0 + 92);
$l6 = $t1;
$t2 = ($l6 === 4294967295);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 3088);
$t4 = !__ltu64($l6, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 3080);
$l6 = ($t5 + (__mul32($l6, 696))) & 0xFFFFFFFF;
$t6 = __loadI32($l6 + 660);
$l7 = $t6;
$t7 = ($l7 < 2);
if ($t7) { break 1; }
$t8 = __loadF64($l0);
$t9 = __loadF64($l0 + 16);
$l8 = $t8 + $t9;
$t10 = (((int)(($l8 >= ($l3 + (-0.5))))) === 0);
if ($t10) { break 1; }
$l9 = (float)$l7;
$t11 = __loadF64($l6 + 568);
$l10 = ((\floor(((((($l9 + (-1.0)) * $t11) * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$l11 = ((\floor(((($l2 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$t12 = F152::run(0.0, $l11 - $l10);
$l9 = $l10 + ((((\floor(((((__fdiv($t12, $l9)) * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) * $l9);
$t13 = (((int)(($l9 > ($l11 + (1.0E-6))))) === 0);
if ($t13) { break 1; }
$t14 = F518::run($l0, $l1, $l8 + (-0.5), 0);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
$t16 = F157::run(1.0, __fdiv($l11, $l9));
$l5 = $t16;
} while (false);
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$t17 = __loadI64($l0 + 40);
$l12 = $t17;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l12 === 0);
if ($t18) { break 2; }
$t19 = __loadI32($l0 + 32);
$t20 = F495::run(($t19 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l6);
$l9 = $t20;
$l5 = (($l9 < $l5)) ? $l9 : $l5;
$l12 = __add64($l12, -1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l5;
}
}
