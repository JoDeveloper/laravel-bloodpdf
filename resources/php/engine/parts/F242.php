<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F242 {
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
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 224);
$l3 = $t0;
$l4 = 0;
$t1 = __loadI64($l1 + 80);
$l5 = $t1;
$l6 = (__ltu64($l5, 65535)) ? $l5 : 65535;
$l7 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l1 + 72);
$t4 = __loadI3216U((($t3 + $l4) & 0xFFFFFFFF));
F1287::run($l0, $t4);
$l7 = __add64($l7, -1);
$l4 = ($l4 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = ($l6 & 0xFFFFFFFF);
$l9 = ($l3 & 0xFFFFFFFF);
$l4 = 4294967295;
do {
$t5 = ($l5 === 0);
if ($t5) { break 1; }
$t6 = __loadI64((($l1 + 104) & 0xFFFFFFFF));
$l5 = $t6;
$t7 = ($l5 === 0);
if ($t7) { break 1; }
$t8 = __loadI64($l0 + 232);
$l3 = $t8;
$l7 = 0;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l6 === $l7);
if ($t9) { break 2; }
$l10 = 0.0;
do {
$t10 = !__ltu64($l7, $l5);
if ($t10) { break 1; }
$t11 = __loadI32($l1 + 96);
$t12 = __loadF64((($t11 + $l4) & 0xFFFFFFFF));
$l10 = __f32($t12);
} while (false);
F1290::run($l0, $l10);
$l7 = __add64($l7, 1);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l3 & 0xFFFFFFFF);
} while (false);
$t13 = __loadF64($l1 + 168);
$t14 = __loadF64($l1 + 176);
$t15 = F1297::run($l0, $t13, $t14);
$l11 = $t15;
$t16 = __loadF64($l1 + 160);
$t17 = __loadI32($l1 + 208);
$l12 = $t17;
$t18 = __loadI328U($l1 + 226);
$l13 = $t18;
$t19 = __loadI328U($l1 + 225);
$l14 = ((($l13 << (1 & 31)) & 0xFFFFFFFF) | $t19) & 3;
$t20 = __loadI64($l1 + 128);
$l7 = $t20;
$t21 = $l14;
$t22 = $l14 | 4;
$l14 = (int)(($l7 === 0));
$t23 = __loadI328U($l1 + 228);
$t24 = __loadI328U($l1 + 231);
$t25 = __loadF64($l1 + 200);
$t26 = __loadI328U($l1 + 232);
$t27 = F1211::run($l0, __f32($t16), ($l1 + 221) & 0xFFFFFFFF, $l12, $l11, ((($l14) ? $t21 : $t22) | ((($t23 << (3 & 31)) & 0xFFFFFFFF) & 8)) | ((($t24 << (4 & 31)) & 0xFFFFFFFF) & 16), __f32($t25), $t26);
__storeI3216($l2 + 30, $t27);
__storeI3216($l2 + 28, $l8);
__storeI32($l2 + 20, $l4);
__storeI32($l2 + 16, $l9);
$t28 = __loadF64($l1 + 152);
__storeF64($l2, $t28);
$t29 = __loadI32($l1 + 212);
__storeI32($l2 + 24, $t29);
$t30 = __loadF64($l1 + 184);
__storeF32($l2 + 12, __f32($t30));
$t31 = __loadF64($l1 + 144);
__storeF32($l2 + 8, __f32($t31));
$t32 = F1298::run($l0, $l2);
$l4 = $t32;
do {
do {
$t33 = ($l12 < 14);
if ($t33) { break 1; }
$t34 = __loadI328U($l0 + 242);
$t35 = ((($t34 | $l13) & 255) === 0);
if ($t35) { break 2; }
} while (false);
F244::run($l0, $l4, ($l1 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t36 = $l14;
if ($t36) { break 1; }
$t37 = __loadI32($l1 + 120);
F1300::run($l0, $l4, $t37, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l4;
}
}
