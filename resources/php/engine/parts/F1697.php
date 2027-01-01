<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1697 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
F822::run(($l5 + 32) & 0xFFFFFFFF, $l1, $l3);
$t1 = __loadI64($l5 + 32);
$l6 = $t1;
break 2;
} while (false);
F823::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l3);
$t2 = __loadI64($l5 + 48);
$l6 = $t2;
} while (false);
do {
do {
$t3 = (($l6 & 255) !== 1);
if ($t3) { break 1; }
do {
$l6 = __shru64($l6, 32);
$t4 = __loadI64($l1 + 264);
$t5 = __ltu64($l6, $t4);
if ($t5) { break 1; }
F48::run(1889243560, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = __loadI32($l1 + 256);
$l4 = ($t6 + (__mul32((($l6 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t7 = __loadI328U($l4 + 3086);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI328U((($l4 + 3035) & 0xFFFFFFFF));
$t10 = ($t9 === 20);
if ($t10) { break 1; }
$t11 = __loadI328U($l4 + 3036);
$t12 = ($t11 === 2);
if ($t12) { break 1; }
$t13 = __loadI32($l4 + 2144);
$t14 = __loadI64($l4 + 2152);
$l6 = $t14;
F821::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l4, (($l6 === 0)) ? 1298368 : $t13, $l6, $l3);
$t15 = __loadI64($l5 + 24);
__storeI64($l5 + 216, $t15);
$t16 = __loadI64($l5 + 16);
__storeI64($l5 + 208, $t16);
$t17 = __loadI64($l5 + 8);
__storeI64($l5 + 200, $t17);
do {
do {
do {
$t18 = __loadI328U((($l4 + 3035) & 0xFFFFFFFF));
$l1 = $t18;
$t19 = ($l1 > 7);
if ($t19) { break 1; }
$t20 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 168;
if ($t20) { break 2; }
} while (false);
$t21 = F1162::run($l1);
$t22 = $t21 & 1;
if ($t22) { break 1; }
$t23 = __loadI328U($l4 + 3087);
$t24 = ($t23 === 0);
if ($t24) { break 2; }
} while (false);
F1578::run($l0, $l2, $l4, ($l5 + 200) & 0xFFFFFFFF);
$t25 = __loadI64($l5 + 216);
$t26 = ($t25 < 1);
if ($t26) { break 3; }
F64::run(($l5 + 200) & 0xFFFFFFFF);
break 3;
} while (false);
F1501::run(($l5 + 160) & 0xFFFFFFFF, $l2, ($l5 + 200) & 0xFFFFFFFF, $l4);
$t27 = __loadI64($l5 + 216);
$l6 = $t27;
$t28 = __loadI64($l5 + 208);
$l7 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t28;
do {
$t29 = ($l6 < 1);
if ($t29) { break 1; }
F64::run(($l5 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t30 = ($l7 !== 0);
if ($t30) { break 1; }
__copy($__bloodpdfEngineM, $l0, ($l5 + 160) & 0xFFFFFFFF, 40);
break 3;
} while (false);
F142::run(($l5 + 128) & 0xFFFFFFFF, $l4, 0.0);
F143::run(($l5 + 96) & 0xFFFFFFFF, $l4);
F510::run(($l5 + 64) & 0xFFFFFFFF, $l4, 0.0);
$t31 = __loadF64($l5 + 152);
$t32 = __loadF64($l5 + 136);
$t33 = __loadF64($l5 + 120);
$t34 = __loadF64($l5 + 104);
$t35 = __loadF64($l5 + 88);
$t36 = __loadF64($l5 + 72);
$l8 = (((($t31 + $t32) + $t33) + $t34) + $t35) + $t36;
$t37 = __loadF64($l5 + 160);
$t38 = F152::run(0.0, $l8 + $t37);
$l9 = $t38;
$t39 = __loadF64($l5 + 168);
$l10 = $t39;
__storeI64($l0 + 16, 0);
$t40 = F152::run(0.0, $l8 + $l10);
__storeF64($l0 + 8, $t40);
__storeF64($l0, $l9);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
break 2;
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 40);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 224) & 0xFFFFFFFF;
}
}
