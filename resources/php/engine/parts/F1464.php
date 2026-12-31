<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1464 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l16 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l5, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l17 = ($t2 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t3 = F270::run($l17);
$l18 = $t3;
$t4 = __loadI328U($l17 + 2854);
$l19 = $t4;
$t5 = __loadI328U($l17 + 2917);
$l20 = $t5;
do {
do {
do {
$t6 = (($l11 & 1) === 0);
if ($t6) { break 1; }
$t7 = __loadI64($l1 + 2912);
$t8 = __ltu64($l12, $t7);
if ($t8) { break 2; }
} while (false);
$t9 = __loadI64($l1 + 2936);
$t10 = (($l18 & ((int)(__ltu64($l13, $t9)))) !== 1);
if ($t10) { break 2; }
} while (false);
$t11 = __loadF64($l7);
$l21 = $t11;
__storeF64($l16 + 136, $l21);
$t12 = __loadF64($l7 + 24);
$l22 = $t12;
__storeF64($l16 + 128, $l22);
$t13 = __loadF64($l7 + 16);
$l21 = ($l10 - $l21) - $t13;
__storeF64($l16 + 152, (($l21 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807))) ? (0.0) : $l21) : (0.0));
$t14 = __loadF64($l7 + 8);
$l21 = ($l9 - $l22) - $t14;
__storeF64($l16 + 144, (($l21 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807))) ? (0.0) : $l21) : (0.0));
do {
$t15 = (($l11 & 1) === 0);
if ($t15) { break 1; }
$t16 = __loadI64($l1 + 2912);
$l23 = $t16;
$t17 = !__ltu64($l12, $l23);
if ($t17) { break 1; }
__storeI64($l16 + 440, 0);
$l11 = ($l1 + 2904) & 0xFFFFFFFF;
$l24 = ($l16 + 168) & 0xFFFFFFFF;
$l17 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = !__ltu64($l12, $l23);
if ($t18) { break 2; }
F282::run(($l16 + 160) & 0xFFFFFFFF, $l11);
do {
$t19 = __loadI328U($l16 + 160);
$t20 = $t19;
if ($t20) { break 1; }
__copy($__bloodpdfEngineM, ($l16 + 304) & 0xFFFFFFFF, $l24, 136);
do {
$t21 = __ltu64($l27, $l26);
if ($t21) { break 1; }
F68::run($l16, $l17, $l27, $l26, 136, 3576309577);
__storeI64($l16 + 440, 0);
$t22 = __loadI32($l16);
$l17 = $t22;
__storeI32($l16 + 440, $l17);
$t23 = __loadI64($l16 + 8);
$l26 = $t23;
} while (false);
__copy($__bloodpdfEngineM, ($l17 + (__mul32((($l27 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l16 + 304) & 0xFFFFFFFF, 136);
$l25 = __add64($l27, 1);
$l27 = $l25;
} while (false);
$t24 = __loadI64($l1 + 2912);
$l23 = $t24;
continue 1;
}
} while (false);
__storeI64($l16 + 448, $l25);
__storeI64($l16 + 456, $l26);
F975::run($l1, $l2, ($l16 + 440) & 0xFFFFFFFF, ($l16 + 128) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
} while (false);
$t25 = (($l18 & 1) === 0);
if ($t25) { break 1; }
$t26 = __loadI64($l1 + 2936);
$l23 = $t26;
$t27 = !__ltu64($l13, $l23);
if ($t27) { break 1; }
__storeI64($l16 + 440, 0);
$l11 = ($l1 + 2928) & 0xFFFFFFFF;
$l24 = ($l16 + 168) & 0xFFFFFFFF;
$l17 = 0;
$l26 = 0;
$l12 = 0;
$l27 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = !__ltu64($l13, $l23);
if ($t28) { break 2; }
F282::run(($l16 + 160) & 0xFFFFFFFF, $l11);
do {
$t29 = __loadI328U($l16 + 160);
$t30 = $t29;
if ($t30) { break 1; }
__copy($__bloodpdfEngineM, ($l16 + 304) & 0xFFFFFFFF, $l24, 136);
do {
$t31 = __ltu64($l27, $l12);
if ($t31) { break 1; }
F68::run(($l16 + 16) & 0xFFFFFFFF, $l17, $l27, $l12, 136, 2925038615);
__storeI64($l16 + 440, 0);
$t32 = __loadI32($l16 + 16);
$l17 = $t32;
__storeI32($l16 + 440, $l17);
$t33 = __loadI64($l16 + 24);
$l12 = $t33;
} while (false);
__copy($__bloodpdfEngineM, ($l17 + (__mul32((($l27 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l16 + 304) & 0xFFFFFFFF, 136);
$l26 = __add64($l27, 1);
$l27 = $l26;
} while (false);
$t34 = __loadI64($l1 + 2936);
$l23 = $t34;
continue 1;
}
} while (false);
__storeI64($l16 + 448, $l26);
__storeI64($l16 + 456, $l12);
F975::run($l1, $l2, ($l16 + 440) & 0xFFFFFFFF, ($l16 + 128) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
} while (false);
$t35 = __loadI64($l8 + 24);
__storeI64($l16 + 56, $t35);
$t36 = __loadI64($l8 + 16);
__storeI64($l16 + 48, $t36);
$t37 = __loadI64($l8 + 8);
__storeI64($l16 + 40, $t37);
$t38 = __loadI64($l8);
__storeI64($l16 + 32, $t38);
$t39 = __loadI64($l6);
__storeI64($l16 + 64, $t39);
$t40 = __loadI64($l6 + 8);
__storeI64($l16 + 72, $t40);
$t41 = __loadI64($l6 + 16);
__storeI64($l16 + 80, $t41);
$t42 = __loadI64($l6 + 24);
__storeI64($l16 + 88, $t42);
$t43 = __loadI64($l7);
__storeI64($l16 + 96, $t43);
$t44 = __loadI64($l7 + 8);
__storeI64($l16 + 104, $t44);
$t45 = __loadI64($l7 + 16);
__storeI64($l16 + 112, $t45);
$t46 = __loadI64($l7 + 24);
__storeI64($l16 + 120, $t46);
$t47 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l16 + 32) & 0xFFFFFFFF);
$l7 = $t47;
__storeI328($l0 + 103, 0);
__storeI328($l0 + 102, $l3);
__storeI32($l0 + 88, $l7);
__storeI32($l0 + 84, $l5);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 56, -4167731427214848790);
__storeI64($l0, 0);
__storeI64($l0 + 8, 0);
__storeI3216($l0 + 100, 0);
__storeI64($l0 + 92, 4294967295);
__storeF64($l0 + 24, $l10);
__storeF64($l0 + 16, $l9);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
$t48 = __loadI64($l15);
__storeI64($l0 + 32, $t48);
$t49 = __loadI64($l15 + 8);
__storeI64($l0 + 40, $t49);
$t50 = __loadI64($l15 + 16);
__storeI64($l0 + 48, $t50);
F959::run($l1, $l0, $l4, $l14);
F960::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l16 + 464) & 0xFFFFFFFF;
return;
} while (false);
F41::run(530330718, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
