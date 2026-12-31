<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2146 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = F2051::run($l0, $l1, $l2);
$l7 = $t0;
$t1 = !__ltu64($l7, $l1);
if ($t1) { break 1; }
do {
$t2 = __loadI328U((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t2;
$t3 = ($l8 === 34);
if ($t3) { break 1; }
do {
$t4 = ($l8 === 91);
if ($t4) { break 1; }
$t5 = ($l8 !== 123);
if ($t5) { break 3; }
$t6 = F2148::run($l0, $l1, $l7, $l3, 0, $l4, $l5);
$l1 = $t6;
break 5;
} while (false);
$t7 = F2149::run($l0, $l1, $l7, $l3, $l4, $l5);
$l1 = $t7;
break 4;
} while (false);
$l9 = __add64($l7, 1);
$t8 = F2073::run($l0, $l1, $l9);
$l10 = $t8;
$t9 = !__ltu64($l10, $l1);
if ($t9) { break 1; }
$t10 = __loadI328U((($l0 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t11 = ($t10 !== 34);
if ($t11) { break 1; }
$t12 = !__ltu64($l7, $l10);
if ($t12) { break 2; }
F2132::run(($l6 + 32) & 0xFFFFFFFF, ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l10, $l9), 2471786245);
$t13 = __loadI32($l4);
$l0 = $t13;
$t14 = __loadI64($l6 + 48);
$l7 = $t14;
$t15 = __loadI64($l6 + 40);
$l2 = $t15;
$t16 = __loadI32($l6 + 36);
$l5 = $t16;
$t17 = __loadI32($l6 + 32);
$l8 = $t17;
do {
$t18 = __loadI64($l4 + 8);
$l1 = $t18;
$t19 = __loadI64($l4 + 16);
$l3 = $t19;
$t20 = __ltu64($l1, $l3);
if ($t20) { break 1; }
F68::run(($l6 + 16) & 0xFFFFFFFF, $l0, $l1, $l3, 56, 2471786245);
$t21 = __loadI32($l6 + 16);
$l0 = $t21;
$t22 = __loadI64($l6 + 24);
$l3 = $t22;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l3);
__storeI32($l4, $l0);
} while (false);
__storeI64($l4 + 8, __add64($l1, 1));
$l4 = ($l0 + (__mul32((($l1 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI64($l4 + 24, $l7);
__storeI64($l4 + 16, $l2);
__storeI32($l4 + 12, $l5);
__storeI32($l4 + 8, $l8);
__storeI328($l4, 3);
$l1 = __add64($l10, 1);
break 3;
} while (false);
__storeI64($l6 + 264, $l7);
$t23 = __loadI64($l5 + 16);
F289::run(($l6 + 56) & 0xFFFFFFFF, $l0, $l1, ($l6 + 264) & 0xFFFFFFFF, $l3, $t23);
$l0 = ((($l6 + 56) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
$t24 = __loadI328U($l6 + 56);
$t25 = $t24;
if ($t25) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 136) & 0xFFFFFFFF, $l0, 56);
$t26 = __loadI32($l4);
$l0 = $t26;
do {
$t27 = __loadI64($l4 + 8);
$l1 = $t27;
$t28 = __loadI64($l4 + 16);
$l7 = $t28;
$t29 = __ltu64($l1, $l7);
if ($t29) { break 1; }
F68::run($l6, $l0, $l1, $l7, 56, 2471786245);
$t30 = __loadI32($l6);
$l0 = $t30;
$t31 = __loadI64($l6 + 8);
$l7 = $t31;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4, $l0);
} while (false);
__copy($__bloodpdfEngineM, ($l0 + (__mul32((($l1 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, 56);
__storeI64($l4 + 8, __add64($l1, 1));
$t32 = __loadI64($l6 + 264);
$l1 = $t32;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 192) & 0xFFFFFFFF, $l0, 72);
F295::run(($l6 + 192) & 0xFFFFFFFF);
__storeI328($l5 + 24, 8);
$l1 = 0;
__storeI64($l5 + 8, 0);
__storeI64($l5, $l2);
break 2;
} while (false);
F41::run(1235893122, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
return $l1;
}
}
