<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2193 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 1097345;
do {
do {
do {
$t0 = __loadI64((($l1 + 104) & 0xFFFFFFFF));
$l6 = $t0;
$t1 = (((int)(($l6 === 0))) === 0);
if ($t1) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$t2 = __loadI64($l1 + 216);
$t3 = !__ltu64($l2, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 96);
F1089::run(($l3 + 36) & 0xFFFFFFFF, $t4, $l6, ($l2 & 0xFFFFFFFF));
$l7 = 0;
$t5 = __loadI328U($l3 + 36);
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
$l7 = 0;
$l2 = 0;
$t7 = __loadI6416U($l3 + 44);
$l6 = $t7;
$t8 = __loadI32($l3 + 40);
$l8 = $t8;
$t9 = __loadI64($l1 + 80);
$l9 = $t9;
$t10 = __ltu64($l9, (__add64($l6, $l8)));
if ($t10) { break 2; }
$t11 = __loadI32($l1 + 72);
F642::run(($l3 + 8) & 0xFFFFFFFF, (((($l9 === 0)) ? 1298624 : $t11) + $l8) & 0xFFFFFFFF, $l6);
$t12 = __loadI64($l3 + 24);
$l2 = $t12;
$t13 = __loadI64($l3 + 16);
$l7 = $t13;
$t14 = __loadI32($l3 + 12);
$l4 = $t14;
$t15 = __loadI32($l3 + 8);
$l5 = $t15;
break 2;
} while (false);
$l2 = 0;
} while (false);
__storeI32($l0, $l5);
__storeI32($l0 + 4, $l4);
__storeI64($l0 + 8, $l7);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
