<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F850 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 3040) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = __loadI64($l4 + 264);
$l7 = $l0;
$t1 = !__ltu64($l7, $t0);
if ($t1) { break 1; }
do {
do {
$t2 = __loadI32($l4 + 256);
$t3 = __loadI328U((($t2 + (__mul32($l0, 2936))) & 0xFFFFFFFF) + 2899);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l7 = ($l1 << (32 & 63)) | $l7;
break 2;
} while (false);
do {
do {
$l8 = $l2 & 1;
$t5 = ($l8 === 0);
if ($t5) { break 1; }
$t6 = $l3 & 1;
if ($t6) { break 2; }
} while (false);
F365::run(($l6 + 104) & 0xFFFFFFFF, $l4, $l0);
do {
$t7 = $l8;
if ($t7) { break 1; }
__storeI64($l6 + 2631, 0);
__storeI64($l6 + 2624, 0);
__storeI64($l6 + 608, 0);
__storeI64($l6 + 616, 0);
} while (false);
do {
$t8 = $l3 & 1;
if ($t8) { break 1; }
__storeI64($l6 + 2663, 0);
__storeI64($l6 + 2656, 0);
__storeI64($l6 + 624, 0);
__storeI64($l6 + 632, 0);
} while (false);
$t9 = F168::run($l4, ($l6 + 104) & 0xFFFFFFFF);
$l0 = $t9;
} while (false);
$t10 = __loadI64($l5 + 136);
$t11 = !__ltu64($l1, $t10);
if ($t11) { break 3; }
__storeI64($l6 + 8, 0);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 32, 0);
$t12 = __loadI32($l5 + 128);
$l4 = ($t12 + (__mul32($l1, 96))) & 0xFFFFFFFF;
$t13 = __loadF64($l4 + 88);
__storeF64($l6 + 96, $t13);
$t14 = __loadF64($l4 + 72);
__storeF64($l6 + 80, $t14);
$t15 = __loadF64($l4 + 56);
__storeF64($l6 + 64, $t15);
$t16 = __loadF64($l4 + 40);
__storeF64($l6 + 48, $t16);
$t17 = __loadF64($l4 + 80);
$l1 = $l3 & 1;
__storeF64($l6 + 88, ($l1) ? $t17 : (0.0));
$t18 = __loadF64($l4 + 64);
$l3 = $l2 & 1;
__storeF64($l6 + 72, ($l3) ? $t18 : (0.0));
$t19 = __loadF64($l4 + 48);
__storeF64($l6 + 56, ($l1) ? $t19 : (0.0));
$t20 = __loadF64($l4 + 32);
__storeF64($l6 + 40, ($l3) ? $t20 : (0.0));
$t21 = F252::run($l5, ($l6 + 8) & 0xFFFFFFFF);
$l7 = ($t21 << (32 & 63)) | $l0;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3040) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F41::run(1605498479, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1605498479, 66);
throw new \RuntimeException('wasm trap: unreachable');
}
}
