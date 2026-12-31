<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1912 {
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
$l8 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = __loadI32($l2 + 84);
F365::run(($l8 + 200) & 0xFFFFFFFF, $l1, $t0);
do {
do {
do {
$t1 = __loadI64($l1 + 2016);
$t2 = __loadI32($l2 + 88);
$l9 = $t2;
$t3 = !__ltu64($l9, $t1);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 2008);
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
$t17 = __loadI328U($l8 + 3099);
$t18 = $t17;
if ($t18) { break 2; }
do {
$t19 = $l5 & 1;
if ($t19) { break 1; }
__storeI64($l8 + 2727, 0);
__storeI64($l8 + 2720, 0);
__storeI64($l8 + 704, 0);
__storeI64($l8 + 712, 0);
$l21 = 0.0;
$l17 = 0.0;
$l13 = 0.0;
} while (false);
$t20 = $l6 & 1;
if ($t20) { break 3; }
__storeI64($l8 + 2759, 0);
__storeI64($l8 + 2752, 0);
__storeI64($l8 + 720, 0);
__storeI64($l8 + 728, 0);
$l19 = 0.0;
$l11 = 0.0;
$l15 = 0.0;
break 3;
} while (false);
F41::run(175180376, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = ($l6 & 1) ? $l19 : (0.0);
$l21 = ($l5 & 1) ? $l21 : (0.0);
} while (false);
$t21 = F168::run($l1, ($l8 + 200) & 0xFFFFFFFF);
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
$l6 = ($l1 + 1880) & 0xFFFFFFFF;
$t22 = F252::run($l6, $l8);
$l5 = $t22;
__storeI328($l8 + 199, 0);
__storeI32($l8 + 184, $l5);
__storeI32($l8 + 180, $l9);
__storeI64($l8 + 152, -4167731427214848790);
__storeI3216($l8 + 196, 0);
__storeI64($l8 + 188, 4294967295);
__storeI64($l8 + 168, -4167731427214848790);
__storeI64($l8 + 160, 0);
$t23 = __loadI328U($l2 + 102);
__storeI328($l8 + 198, $t23);
$t24 = __loadI64($l3);
__storeI64($l8 + 96, $t24);
$t25 = __loadI64($l3 + 8);
__storeI64($l8 + 104, $t25);
$t26 = __loadI64($l3 + 16);
__storeI64($l8 + 112, $t26);
$t27 = __loadI64($l3 + 24);
__storeI64($l8 + 120, $t27);
$t28 = __loadI64($l7 + 16);
__storeI64($l8 + 144, $t28);
$t29 = __loadI64($l7 + 8);
__storeI64($l8 + 136, $t29);
$t30 = __loadI64($l7);
__storeI64($l8 + 128, $t30);
$t31 = __loadI32($l2 + 80);
__storeI32($l8 + 176, $t31);
F253::run(($l8 + 96) & 0xFFFFFFFF, $l4, $l6, ($l1 + 2808) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l8 + 96) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l8 + 3136) & 0xFFFFFFFF;
}
}
