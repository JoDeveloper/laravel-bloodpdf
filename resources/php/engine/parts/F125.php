<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F125 {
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
$t1 = __loadI64($l1 + 152);
$l5 = $t1;
$l6 = (__ltu64($l5, 65535)) ? $l5 : 65535;
$l7 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l1 + 144);
$t4 = __loadI3216U((($t3 + $l4) & 0xFFFFFFFF));
F1090::run($l0, $t4);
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
$t6 = __loadI64((($l1 + 176) & 0xFFFFFFFF));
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
$t11 = __loadI32($l1 + 168);
$t12 = __loadF64((($t11 + $l4) & 0xFFFFFFFF));
$l10 = __f32($t12);
} while (false);
F1091::run($l0, $l10);
$l7 = __add64($l7, 1);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l3 & 0xFFFFFFFF);
} while (false);
$t13 = __loadF64($l1 + 240);
$t14 = __loadF64($l1 + 248);
$t15 = F1092::run($l0, $t13, $t14);
$l11 = $t15;
$t16 = __loadF64($l1 + 232);
$t17 = __loadI32($l1 + 280);
$l12 = $t17;
$t18 = __loadI64((($l1 + 200) & 0xFFFFFFFF));
$l7 = $t18;
$l13 = (int)(($l7 === 0));
$t19 = __loadI328U($l1 + 298);
$l14 = $t19;
$t20 = __loadI328U($l1 + 297);
$t21 = __loadI328U($l1 + 300);
$t22 = __loadI328U($l1 + 303);
$t23 = __loadF64($l1 + 272);
$t24 = __loadI328U($l1 + 304);
$t25 = F103::run($l0, __f32($t16), ($l1 + 293) & 0xFFFFFFFF, $l12, $l11, (((($l13) ? 0 : 4) | (((($l14 << (1 & 31)) & 0xFFFFFFFF) | $t20) & 3)) | ((($t21 << (3 & 31)) & 0xFFFFFFFF) & 8)) | ((($t22 << (4 & 31)) & 0xFFFFFFFF) & 16), __f32($t23), $t24);
__storeI3216($l2 + 30, $t25);
__storeI3216($l2 + 28, $l8);
__storeI32($l2 + 20, $l4);
__storeI32($l2 + 16, $l9);
$t26 = __loadF64($l1 + 224);
__storeF64($l2, $t26);
$t27 = __loadI32($l1 + 284);
__storeI32($l2 + 24, $t27);
$t28 = __loadF64($l1 + 256);
__storeF32($l2 + 12, __f32($t28));
$t29 = __loadF64($l1 + 216);
__storeF32($l2 + 8, __f32($t29));
$t30 = F1088::run($l0, $l2);
$l4 = $t30;
do {
do {
$t31 = ($l12 < 14);
if ($t31) { break 1; }
$t32 = __loadI328U($l0 + 242);
$t33 = ((($l14 | $t32) & 255) === 0);
if ($t33) { break 2; }
} while (false);
F105::run($l0, $l4, ($l1 + 120) & 0xFFFFFFFF);
} while (false);
do {
$t34 = $l13;
if ($t34) { break 1; }
$t35 = __loadI32($l1 + 192);
F1093::run($l0, $l4, $t35, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l4;
}
}
