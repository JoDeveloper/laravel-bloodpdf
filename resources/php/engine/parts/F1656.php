<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1656 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 3328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = __loadI32($l2 + 84);
F500::run(($l8 + 200) & 0xFFFFFFFF, $l1, $t0);
do {
do {
do {
$t1 = __loadI64($l1 + 2136);
$t2 = __loadI32($l2 + 88);
$l9 = $t2;
$t3 = !__ltu64($l9, $t1);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 2128);
$l9 = ($t4 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t5 = __loadF64($l9 + 88);
$l10 = $t5;
$t6 = __loadF64($l9 + 80);
$l11 = $t6;
$t7 = __loadF64($l9 + 72);
$l12 = $t7;
$t8 = __loadF64($l9 + 64);
$l13 = $t8;
$t9 = __loadF64($l9 + 56);
$l14 = $t9;
$t10 = __loadF64($l9 + 48);
$l15 = $t10;
$t11 = __loadF64($l9 + 40);
$l16 = $t11;
$t12 = __loadF64($l9 + 32);
$l17 = $t12;
$t13 = __loadF64($l9 + 24);
$l18 = $t13;
$t14 = __loadF64($l9 + 16);
$l19 = $t14;
$t15 = __loadF64($l9 + 8);
$l20 = $t15;
$t16 = __loadF64($l9);
$l21 = $t16;
$t17 = __loadI328U($l8 + 3285);
$t18 = $t17;
if ($t18) { break 2; }
do {
$t19 = $l5 & 1;
if ($t19) { break 1; }
__storeI64($l8 + 2903, 0);
__storeI64($l8 + 2896, 0);
__storeI64($l8 + 960, 0);
__storeI64($l8 + 968, 0);
$l21 = 0.0;
$l17 = 0.0;
$l13 = 0.0;
} while (false);
$t20 = $l6 & 1;
if ($t20) { break 3; }
__storeI64($l8 + 2935, 0);
__storeI64($l8 + 2928, 0);
__storeI64($l8 + 976, 0);
__storeI64($l8 + 984, 0);
$l19 = 0.0;
$l11 = 0.0;
$l15 = 0.0;
break 3;
} while (false);
F48::run(175180376, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = ($l6 & 1) ? $l19 : (0.0);
$l21 = ($l5 & 1) ? $l21 : (0.0);
} while (false);
$t21 = F139::run($l1, ($l8 + 200) & 0xFFFFFFFF);
$l9 = $t21;
__storeF64($l8 + 88, $l10);
__storeF64($l8 + 80, $l11);
__storeF64($l8 + 72, $l12);
__storeF64($l8 + 64, $l13);
__storeF64($l8 + 56, $l14);
__storeF64($l8 + 48, $l15);
__storeF64($l8 + 40, $l16);
__storeF64($l8 + 32, $l17);
__storeF64($l8 + 24, $l18);
__storeF64($l8 + 16, $l19);
__storeF64($l8 + 8, $l20);
__storeF64($l8, $l21);
$l6 = ($l1 + 2000) & 0xFFFFFFFF;
$t22 = F144::run($l6, $l8);
$l5 = $t22;
$t23 = __loadI328U($l2 + 102);
F145::run(($l8 + 96) & 0xFFFFFFFF, $t23, $l3, $l9, $l5, 0, 0, $l7);
$t24 = __loadI32($l2 + 80);
__storeI32($l8 + 176, $t24);
F146::run(($l8 + 96) & 0xFFFFFFFF, $l4, $l6, ($l1 + 3080) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l8 + 96) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l8 + 3328) & 0xFFFFFFFF;
}
}
