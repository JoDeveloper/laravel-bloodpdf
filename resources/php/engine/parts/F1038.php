<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1038 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l9 = ($__bloodpdfEngineG0 - 3312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F500::run(($l9 + 160) & 0xFFFFFFFF, $l1, $l3);
$l10 = ($l9 + 96) & 0xFFFFFFFF;
do {
do {
$t0 = __loadI328U($l9 + 3187);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadF64($l9 + 2856);
$t3 = ($t2 > (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l9 + 2872);
$t5 = ($t4 > (0.0));
if ($t5) { break 1; }
$t6 = __loadF64($l9 + 2888);
$t7 = ($t6 > (0.0));
if ($t7) { break 1; }
$t8 = __loadF64($l9 + 2904);
$t9 = ($t8 > (0.0));
if ($t9) { break 1; }
F807::run(($l9 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = ($l9 + 2856) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2872) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2888) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 7, 0);
$l3 = ($l9 + 2904) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 7, 0);
__storeI32($l9 + 3184, 0);
$t10 = F139::run($l1, ($l9 + 160) & 0xFFFFFFFF);
$l3 = $t10;
} while (false);
__fill($__bloodpdfEngineM, $l10, 0, 64);
$t11 = __loadI64($l4 + 24);
__storeI64($l9 + 88, $t11);
$t12 = __loadI64($l4 + 16);
__storeI64($l9 + 80, $t12);
$t13 = __loadI64($l4 + 8);
__storeI64($l9 + 72, $t13);
$t14 = __loadI64($l4);
__storeI64($l9 + 64, $t14);
$t15 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l9 + 64) & 0xFFFFFFFF);
$l4 = $t15;
__storeI64($l9 + 40, 0);
__storeI64($l9 + 32, 0);
__storeF64($l9 + 56, $l6);
__storeF64($l9 + 48, $l5);
__storeI64($l9 + 8, 0);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 24, 0);
F145::run($l0, 13, ($l9 + 32) & 0xFFFFFFFF, $l3, $l4, 0, 0, ($l9 + 8) & 0xFFFFFFFF);
do {
$t16 = F147::run($l0, ($l1 + 3080) & 0xFFFFFFFF);
$l11 = $t16;
$t17 = __loadI64($l1 + 3088);
$l12 = $t17;
$t18 = !__ltu64($l11, $l12);
if ($t18) { break 1; }
$t19 = __loadI32($l1 + 3080);
$l4 = $t19;
do {
$t20 = __loadI64($l1 + 3096);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l9 + 3304, 0);
__storeI64($l9 + 3296, $l12);
__storeI32($l9 + 3292, 0);
__storeI32($l9 + 3288, $l4);
F148::run(($l9 + 3288) & 0xFFFFFFFF, $l12, $l12, 2248191925);
$t22 = __loadI32($l9 + 3288);
$l4 = $t22;
$t23 = __loadI64($l9 + 3296);
$l12 = $t23;
$t24 = __loadI64($l9 + 3304);
__storeI64($l1 + 3096, $t24);
__storeI64($l1 + 3088, $l12);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l4);
} while (false);
$l4 = ($l4 + (__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l3 = ($l4 + 240) & 0xFFFFFFFF;
$t25 = __loadI32($l3);
$l10 = ($l4 + 248) & 0xFFFFFFFF;
$t26 = __loadI64($l10);
$l4 = ($l4 + 256) & 0xFFFFFFFF;
$t27 = __loadI64($l4);
F352::run($t25, $t26, $t27);
$t28 = __loadI64($l7 + 16);
__storeI64($l4, $t28);
$t29 = __loadI64($l7 + 8);
__storeI64($l10, $t29);
$t30 = __loadI64($l7);
__storeI64($l3, $t30);
F815::run($l1, $l0, $l2, $l8);
$__bloodpdfEngineG0 = ($l9 + 3312) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1124095962, 92);
throw new \RuntimeException('wasm trap: unreachable');
}
}
