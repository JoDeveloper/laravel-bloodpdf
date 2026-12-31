<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F356 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($l0 + 5216) & 0xFFFFFFFF;
$t0 = __loadI32($l0 + 5424);
$t1 = __loadI64($l0 + 5432);
$l7 = $t1;
$t2 = __loadF64($l0 + 5512);
$t3 = __loadF64($l0 + 5520);
$t4 = __loadI328U($l0 + 5633);
$t5 = __loadI32($l0 + 5616);
$t6 = __loadF64($l0 + 5576);
$t7 = __loadI64($l0 + 5584);
$t8 = __loadI328U($l0 + 5635);
$t9 = __loadI32($l0 + 5376);
$t10 = __loadI64($l0 + 5384);
$l8 = $t10;
F366::run($l0, $l6, (($l7 === 0)) ? 437376 : $t0, $l7, $t2, $t3, $l2, $t4, $t5, $t6, $t7, $t8, $l1, (($l8 === 0)) ? 437376 : $t9, $l8, $l4, $l5);
$l1 = ($l0 + 5635) & 0xFFFFFFFF;
$l2 = ($l0 + 5584) & 0xFFFFFFFF;
$l9 = ($l0 + 5576) & 0xFFFFFFFF;
$l10 = ($l0 + 5616) & 0xFFFFFFFF;
$l4 = 0;
do {
$t11 = (($l3 & 1) === 0);
if ($t11) { break 1; }
$t12 = __loadI328U($l0 + 5209);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadI32($l0 + 5192);
$t15 = $t14;
if ($t15) { break 1; }
$t16 = __loadI64($l0 + 5152);
$t17 = __loadI6432U($l0 + 5168);
$t18 = ($t16 !== $t17);
if ($t18) { break 1; }
F351::run(($l0 + 4056) & 0xFFFFFFFF, ($l0 + 5320) & 0xFFFFFFFF);
$t19 = __loadI64($l0 + 5568);
F352::run(($l0 + 4728) & 0xFFFFFFFF, $t19);
$l4 = 1;
} while (false);
$t20 = __loadI32($l0 + 5400);
$t21 = __loadI64($l0 + 5408);
$l5 = $t21;
$t22 = __loadF64($l0 + 5512);
$t23 = __loadF64($l0 + 5520);
$t24 = __loadF64($l0 + 5528);
$t25 = __loadI328U($l0 + 5634);
$t26 = __loadF64($l0 + 5552);
F367::run($l0, $l6, (($l5 === 0)) ? 437376 : $t20, $l5, $t22, $t23, $t24, $t25, $t26, $l10, $l9, $l2, $l1, ($l0 + 5592) & 0xFFFFFFFF);
return $l4;
}
}
