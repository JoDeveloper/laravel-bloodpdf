<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F118 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1315::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1);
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
do {
$t4 = ($l2 <= (0.0));
if ($t4) { break 1; }
$l2 = (__fdiv((\floor((($l2 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$t5 = __loadI3216S($l3 + 24);
$t6 = F1316::run($l2 * (1.3333333333333333), -((float)__s32($t5)), $l4);
$l2 = $t6 * (-0.75);
break 2;
} while (false);
$t7 = __loadI3216S($l3 + 24);
$l2 = $l2 * (__fdiv(((float)__s32($t7)), (1000.0)));
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l2;
}
}
