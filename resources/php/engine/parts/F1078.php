<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1078 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __loadF64($l1 + 24);
$t2 = ($t1 <= (0.0));
if ($t2) { break 1; }
$t3 = F147::run($l1, ($l0 + 3080) & 0xFFFFFFFF);
$l5 = $t3;
$t4 = __loadI64($l0 + 3096);
$l6 = $t4;
$t5 = __loadI64($l0 + 3088);
$l7 = $t5;
$t6 = __loadI32($l0 + 3080);
$l8 = $t6;
$t7 = __loadF64($l1 + 24);
$l9 = $t7;
$t8 = __loadF64($l1 + 8);
$l10 = $t8;
$l1 = __mul32((($l5 & 0xFFFFFFFF)), 696);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === 0);
if ($t9) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, $l2, 80);
__storeF64($l4 + 32, $l9);
__storeF64($l4 + 16, $l10);
$t10 = !__ltu64($l5, $l7);
if ($t10) { break 3; }
do {
$t11 = ($l6 !== 0);
if ($t11) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l7);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l8);
F148::run(($l4 + 88) & 0xFFFFFFFF, $l7, $l7, 1267074465);
$t12 = __loadI32($l4 + 88);
$l8 = $t12;
$t13 = __loadI64($l4 + 96);
$l7 = $t13;
$t14 = __loadI64($l4 + 104);
$l6 = $t14;
__storeI64($l0 + 3096, $l6);
__storeI64($l0 + 3088, $l7);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l8);
} while (false);
F758::run(((($l8 + $l1) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(633537232, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
