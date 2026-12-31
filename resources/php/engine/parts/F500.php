<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F500 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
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
$l14 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l1);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$t2 = F413::run((($l4 === 0)) ? 437376 : $l3, $l4);
$l5 = $t2;
$t3 = __loadI32($l0 + 1880);
$l6 = $t3;
__storeI64($l0 + 1880, 0);
$t4 = __loadI64($l0 + 1888);
$l7 = $t4;
__storeI64($l0 + 1888, 0);
$t5 = __loadI64($l0 + 1896);
$l8 = $t5;
__storeI64($l0 + 1896, 0);
$l9 = __mul32((($l4 & 0xFFFFFFFF)), 96);
$t6 = __loadI64($l1 + 16);
$l10 = $t6;
$l0 = 0;
$l11 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l7 === $l11);
if ($t7) { break 2; }
__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, ($l6 + $l0) & 0xFFFFFFFF, 96);
do {
$t8 = ($l8 !== 0);
if ($t8) { break 1; }
F813::run(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t9 = __loadI32($l2 + 88);
$l12 = $t9;
$l13 = ($l12 + $l5) & 0xFFFFFFFF;
$t10 = ($l13 < $l12);
if ($t10) { break 3; }
__storeI32($l2 + 88, $l13);
do {
$l14 = __add64($l4, $l11);
$t11 = __ltu64($l14, $l10);
if ($t11) { break 1; }
F180::run($l2, $l3, $l14, $l10, 96, 3653077281);
$t12 = __loadI32($l2);
$l3 = $t12;
$t13 = __loadI64($l2 + 8);
$l10 = $t13;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l10);
__storeI32($l1, $l3);
} while (false);
__copy($__bloodpdfEngineM, ((($l3 + $l9) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 96);
__storeI64($l1 + 8, __add64($l14, 1));
$l11 = __add64($l11, 1);
$l0 = ($l0 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t14 = __loadI64(0 + 437080);
$l11 = $t14;
$l14 = $l11 & 4294967295;
__storeI64(0 + 437080, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l11 & -4294967296));
F439::run($l6, ($l6) ? ((($l8 === 0)) ? $l7 : 0) : $l7, $l8);
__storeI6432(0 + 437080, $l11);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1826538640, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
