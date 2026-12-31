<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F880 {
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
$l5 = 309776;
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
F881::run(($l3 + 32) & 0xFFFFFFFF, $t4, $l6, ($l2 & 0xFFFFFFFF));
$l7 = 0;
$t5 = __loadI64($l3 + 32);
$l6 = $t5;
$t6 = (($l6 & 255) !== 1);
if ($t6) { break 1; }
$l7 = 0;
$l2 = 0;
$l6 = __shru64($l6, 32);
$t7 = __loadI64($l3 + 40);
$l8 = $t7;
$t8 = __loadI64($l1 + 80);
$l9 = $t8;
$t9 = __ltu64($l9, (__add64($l6, $l8)));
if ($t9) { break 2; }
$t10 = __loadI32($l1 + 72);
F598::run(($l3 + 8) & 0xFFFFFFFF, (((($l9 === 0)) ? 437376 : $t10) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l8);
$t11 = __loadI64($l3 + 24);
$l2 = $t11;
$t12 = __loadI64($l3 + 16);
$l7 = $t12;
$t13 = __loadI32($l3 + 12);
$l4 = $t13;
$t14 = __loadI32($l3 + 8);
$l5 = $t14;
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
