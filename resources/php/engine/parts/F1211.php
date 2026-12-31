<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1211 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l8 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = __loadI32($l0 + 192);
$l9 = $t0;
do {
do {
$t1 = __loadI64($l0 + 200);
$l10 = $t1;
$t2 = __loadI3216U($l0 + 240);
$l11 = $t2;
$t3 = !__ltu64($l11, $l10);
if ($t3) { break 1; }
$l12 = ($l9 + (__mul32($l11, 20))) & 0xFFFFFFFF;
$t4 = __loadI64($l12);
__storeI64($l8 + 40, $t4);
$t5 = __loadI32($l12 + 16);
__storeI32($l8 + 56, $t5);
$t6 = __loadI64($l12 + 8);
$l13 = $t6;
__storeI64($l8 + 48, $l13);
$t7 = (((($l13 & 0xFFFFFFFF)) & 65535) !== ($l3 & 65535));
if ($t7) { break 1; }
$t8 = __loadF32($l8 + 40);
$t9 = ($t8 != $l1);
if ($t9) { break 1; }
$t10 = F277::run(($l8 + 54) & 0xFFFFFFFF, $l2);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$t12 = __loadI3216U($l8 + 50);
$t13 = (($t12 & 65535) !== ($l4 & 65535));
if ($t13) { break 1; }
$t14 = __loadI3216U($l8 + 52);
$t15 = (($t14 & 65535) !== ($l5 & 65535));
if ($t15) { break 1; }
$t16 = __loadF32($l8 + 44);
$t17 = ($t16 != $l6);
if ($t17) { break 1; }
$t18 = __loadI328U($l8 + 58);
$t19 = (($t18 & 255) === ($l7 & 255));
if ($t19) { break 2; }
} while (false);
$l12 = ($l8 + 30) & 0xFFFFFFFF;
$l13 = 0;
$l11 = $l9;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l10 === $l13);
if ($t20) { break 2; }
$t21 = __loadI64($l11);
__storeI64($l8 + 16, $t21);
$t22 = __loadI32($l11 + 16);
__storeI32($l8 + 32, $t22);
$t23 = __loadI64($l11 + 8);
$l14 = $t23;
__storeI64($l8 + 24, $l14);
do {
do {
$t24 = (((($l14 & 0xFFFFFFFF)) & 65535) !== ($l3 & 65535));
if ($t24) { break 1; }
$t25 = __loadF32($l8 + 16);
$t26 = ($t25 != $l1);
if ($t26) { break 1; }
$t27 = F277::run($l12, $l2);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 1; }
$t29 = __loadI3216U($l8 + 26);
$t30 = (($t29 & 65535) !== ($l4 & 65535));
if ($t30) { break 1; }
$t31 = __loadI3216U($l8 + 28);
$t32 = (($t31 & 65535) !== ($l5 & 65535));
if ($t32) { break 1; }
$t33 = __loadF32($l8 + 20);
$t34 = ($t33 != $l6);
if ($t34) { break 1; }
$t35 = __loadI328U($l8 + 34);
$t36 = (($t35 & 255) === ($l7 & 255));
if ($t36) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l11 = ($l11 + 20) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l10 = $l13;
break 2;
} while (false);
$l11 = 0;
$t37 = __ltu64(65534, $l10);
if ($t37) { break 2; }
$t38 = __loadI32($l2);
$l2 = $t38;
do {
$t39 = __loadI64($l0 + 208);
$l13 = $t39;
$t40 = __ltu64($l10, $l13);
if ($t40) { break 1; }
F68::run($l8, $l9, $l10, $l13, 20, 1214218441);
$t41 = __loadI32($l8);
$l9 = $t41;
$t42 = __loadI64($l8 + 8);
$l13 = $t42;
__storeI64($l0 + 192, 0);
__storeI64($l0 + 208, $l13);
__storeI32($l0 + 192, $l9);
} while (false);
__storeI64($l0 + 200, __add64($l10, 1));
$l11 = ($l9 + (__mul32((($l10 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
__storeI328($l11 + 18, $l7);
__storeI32($l11 + 14, $l2);
__storeI3216($l11 + 12, $l5);
__storeI3216($l11 + 10, $l4);
__storeI3216($l11 + 8, $l3);
__storeF32($l11 + 4, $l6);
__storeF32($l11, $l1);
} while (false);
$l11 = ($l10 & 0xFFFFFFFF);
__storeI3216($l0 + 240, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 64) & 0xFFFFFFFF;
return $l11;
}
}
