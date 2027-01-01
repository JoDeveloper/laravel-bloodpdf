<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F907 {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 48);
do {
do {
$t0 = __loadI64($l0 + 2136);
$t1 = __loadI32($l2 + 88);
$l4 = $t1;
$t2 = !__ltu64($l4, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 2128);
__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, ($t3 + (__mul32($l4, 96))) & 0xFFFFFFFF, 96);
$t4 = __loadI32($l2 + 84);
$t5 = __loadF64($l2 + 16);
$t6 = __loadF64($l2 + 24);
F497::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $t4, $t5, $t6, ($l3 + 56) & 0xFFFFFFFF);
$t7 = __loadI64($l3 + 48);
$l5 = $t7;
$t8 = __loadI32($l3 + 32);
$l4 = $t8;
$t9 = __loadI64($l3 + 24);
$l6 = $t9;
$t10 = __loadI32($l3 + 8);
$l1 = $t10;
do {
do {
$t11 = __loadI64($l3 + 16);
$l7 = $t11;
$t12 = ($l7 === 0);
if ($t12) { break 1; }
$t13 = __loadI32($l3 + 12);
$l8 = $t13;
$t14 = F147::run($l2, ($l0 + 3080) & 0xFFFFFFFF);
$l9 = $t14;
$t15 = __loadI64($l0 + 3088);
$l10 = $t15;
$t16 = !__ltu64($l9, $l10);
if ($t16) { break 4; }
$t17 = __loadI32($l0 + 3080);
$l11 = $t17;
do {
$t18 = __loadI64($l0 + 3096);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, $l10);
__storeI32($l3 + 156, 0);
__storeI32($l3 + 152, $l11);
F148::run(($l3 + 152) & 0xFFFFFFFF, $l10, $l10, 268249465);
$t20 = __loadI32($l3 + 152);
$l11 = $t20;
$t21 = __loadI64($l3 + 160);
$l10 = $t21;
$t22 = __loadI64($l3 + 168);
__storeI64($l0 + 3096, $t22);
__storeI64($l0 + 3088, $l10);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l11);
} while (false);
$l2 = ($l3 + 36) & 0xFFFFFFFF;
$l0 = ($l11 + (__mul32((($l9 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l11 = ($l0 + 192) & 0xFFFFFFFF;
$t23 = __loadI32($l11);
$l12 = ($l0 + 200) & 0xFFFFFFFF;
$t24 = __loadI64($l12);
$l13 = ($l0 + 208) & 0xFFFFFFFF;
$t25 = __loadI64($l13);
F498::run($t23, $t24, $t25);
__storeI64($l13, $l6);
__storeI64($l12, $l7);
__storeI32((($l0 + 196) & 0xFFFFFFFF), $l8);
__storeI32($l11, $l1);
do {
$l1 = ($l0 + 232) & 0xFFFFFFFF;
$t26 = __loadI64($l1);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI6432U((($l0 + 216) & 0xFFFFFFFF));
F85::run($t28);
} while (false);
__storeI32((($l0 + 216) & 0xFFFFFFFF), $l4);
$t29 = __loadI64($l2);
__storeI64((($l0 + 220) & 0xFFFFFFFF), $t29);
$t30 = __loadI32($l2 + 8);
__storeI32((($l0 + 228) & 0xFFFFFFFF), $t30);
__storeI64($l1, $l5);
break 2;
} while (false);
do {
$t31 = ($l5 === 0);
if ($t31) { break 1; }
F85::run($l4);
} while (false);
F498::run($l1, 0, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
return;
} while (false);
F48::run(134124732, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(134124732, 31);
throw new \RuntimeException('wasm trap: unreachable');
}
}
