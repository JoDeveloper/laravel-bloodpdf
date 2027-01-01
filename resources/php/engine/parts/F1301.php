<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1301 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1302::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
do {
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 32);
$t2 = !__ltu64(((($l1 + 4294967282) & 0xFFFFFFFF)), $t1);
if ($t2) { break 1; }
$t3 = __loadI3216U($l3 + 20);
$l1 = $t3;
$l4 = ($l1) ? ((float)$l1) : (1000.0);
$l5 = $l2;
do {
$t4 = ($l2 <= (0.0));
if ($t4) { break 1; }
$l5 = (__fdiv((\floor((($l2 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l5 = $l5 * (1.3333333333333333);
$t5 = __loadI3216S($l3 + 22);
$t6 = F1303::run($l5, (float)__s32($t5), $l4);
$t7 = __loadI3216S($l3 + 24);
$t8 = F1303::run($l5, -((float)__s32($t7)), $l4);
$t9 = __loadI3216S($l3 + 26);
$t10 = F1303::run($l5, (float)__s32($t9), $l4);
$l4 = (($t6 + $t8) + $t10) * (0.75);
$l2 = (($l4 > (0.0))) ? $l4 : ($l2 * (1.2));
break 2;
} while (false);
$t11 = __loadI3216S($l3 + 22);
$t12 = __loadI3216S($l3 + 24);
$t13 = __loadI3216S($l3 + 26);
$t14 = F152::run($l2 * (__fdiv(((((float)__s32($t11)) - ((float)__s32($t12))) + ((float)__s32($t13))), (1000.0))), $l2 * (1.2));
$l2 = $t14;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l2;
}
}
