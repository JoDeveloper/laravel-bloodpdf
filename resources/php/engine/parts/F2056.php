<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2056 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
$l7 = __add64($l4, 342);
$t1 = __ltu64($l7, 651);
if ($t1) { break 1; }
$l5 = (($l4 < -342)) ? $l5 : ($l5 | 9218868437227405312);
break 2;
} while (false);
$t2 = __loadI64((((((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 422448) & 0xFFFFFFFF));
$l8 = __clz64($l3);
$l9 = $l3 << ($l8 & 63);
F19::run(($l6 + 48) & 0xFFFFFFFF, $t2, 0, $l9, 0);
$t3 = __loadI64($l6 + 48);
$l10 = $t3;
do {
$t4 = __loadI64($l6 + 56);
$l3 = $t4;
$t5 = (($l3 & 511) !== 511);
if ($t5) { break 1; }
$t6 = F2185::run($l9, $l7);
$l7 = $t6;
$l10 = __add64($l7, $l10);
$l3 = __add64((((int)(__ltu64($l10, $l7)))), $l3);
$t7 = ($l10 !== -1);
if ($t7) { break 1; }
$t8 = (($l3 & 511) !== 511);
if ($t8) { break 1; }
F2182::run($l6, $l1, $l2);
$t9 = __loadI64($l6 + 8);
$l5 = $t9;
$t10 = __loadI64($l6);
$l3 = $t10;
break 3;
} while (false);
do {
$l7 = __shru64($l3, 63);
$l8 = __add64((__sub64(((__add64((__mul64($l4, 217706)), 71106560)) >> (16 & 63)), $l8)), $l7);
$t11 = __ltu64($l8, 2046);
if ($t11) { break 1; }
F2181::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l10, $l8, $l5);
$t12 = __loadI64($l6 + 24);
$l5 = $t12;
$t13 = __loadI64($l6 + 16);
$l3 = $t13;
break 3;
} while (false);
$l4 = __shru64($l3, (__add64($l7, 9)));
do {
$t14 = ($l10 !== 0);
if ($t14) { break 1; }
$t15 = (($l4 & 3) !== 1);
if ($t15) { break 1; }
$t16 = (((__add64((512 << ($l7 & 63)), -1)) & $l3) !== 0);
if ($t16) { break 1; }
F2182::run(($l6 + 32) & 0xFFFFFFFF, $l1, $l2);
$t17 = __loadI64($l6 + 40);
$l5 = $t17;
$t18 = __loadI64($l6 + 32);
$l3 = $t18;
break 3;
} while (false);
$l5 = (__add64((__shru64((__add64($l4, 1)), 1)), ($l8 << (52 & 63)))) | $l5;
} while (false);
$l3 = 0;
} while (false);
__storeI64($l0, $l3);
__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
