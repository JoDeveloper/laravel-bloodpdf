<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1661 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l12 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = __loadI64($l4 + 24);
__storeI64($l12 + 32, $t0);
$t1 = __loadI64($l4 + 16);
__storeI64($l12 + 24, $t1);
$t2 = __loadI64($l4 + 8);
__storeI64($l12 + 16, $t2);
$t3 = __loadI64($l4);
__storeI64($l12 + 8, $t3);
$t4 = __loadI64($l5);
__storeI64($l12 + 40, $t4);
$t5 = __loadI64($l5 + 8);
__storeI64($l12 + 48, $t5);
$t6 = __loadI64($l5 + 16);
__storeI64($l12 + 56, $t6);
$t7 = __loadI64($l5 + 24);
__storeI64($l12 + 64, $t7);
$t8 = __loadI64($l6);
__storeI64($l12 + 72, $t8);
$t9 = __loadI64($l6 + 8);
__storeI64($l12 + 80, $t9);
$t10 = __loadI64($l6 + 16);
__storeI64($l12 + 88, $t10);
$t11 = __loadI64($l6 + 24);
__storeI64($l12 + 96, $t11);
$t12 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l12 + 8) & 0xFFFFFFFF);
$l4 = $t12;
__storeI64($l12 + 112, 0);
__storeI64($l12 + 104, 0);
__storeI64($l12 + 136, 0);
__storeI64($l12 + 144, 0);
__storeI64($l12 + 152, 0);
__storeI3216($l12 + 206, 2);
__storeI32($l12 + 196, 4294967295);
__storeI32($l12 + 192, $l4);
__storeI32($l12 + 188, $l3);
__storeI32($l12 + 184, 0);
__storeI64($l12 + 160, -4167731427214848790);
__storeI3216($l12 + 204, $l10);
__storeI32($l12 + 200, $l9);
__storeF64($l12 + 128, $l8);
__storeF64($l12 + 120, $l7);
__storeI64($l12 + 176, -4167731427214848790);
__storeI64($l12 + 168, 0);
do {
do {
$t13 = __loadI64($l1 + 1512);
$t14 = !__ltu64($l2, $t13);
if ($t14) { break 1; }
do {
$t15 = __loadI32($l1 + 1504);
$t16 = __loadI32((($t15 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 20);
$l6 = $t16;
$t17 = ($l6 === 0);
if ($t17) { break 1; }
$l3 = ($l1 + 1632) & 0xFFFFFFFF;
$l13 = $l10 & 65535;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l13 === 0);
if ($t18) { break 2; }
$l5 = ($l9 + $l4) & 0xFFFFFFFF;
$t19 = ($l5 < $l9);
if ($t19) { break 4; }
F225::run($l3, $l5, $l6);
$l13 = __add64($l13, -1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F959::run($l1, ($l12 + 104) & 0xFFFFFFFF, $l2, $l11);
__copy($__bloodpdfEngineM, $l0, ($l12 + 104) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l12 + 208) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1400640070, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1400640070, 41);
throw new \RuntimeException('wasm trap: unreachable');
}
}
