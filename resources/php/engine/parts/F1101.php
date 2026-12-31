<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1101 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l8 = ($t2 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
F148::run(($l7 + 192) & 0xFFFFFFFF, $l8, $l4);
F149::run(($l7 + 160) & 0xFFFFFFFF, $l8);
F150::run(($l7 + 128) & 0xFFFFFFFF, $l8, $l4);
F197::run(($l7 + 16) & 0xFFFFFFFF, ($l8 + 1320) & 0xFFFFFFFF, $l4);
do {
do {
do {
$t3 = __loadI64($l7 + 16);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI328U((($l8 + 2853) & 0xFFFFFFFF));
$t6 = __loadI64($l7 + 24);
$t7 = __loadF64($l7 + 200);
$l9 = $t7;
$t8 = __loadF64($l7 + 216);
$l10 = $t8;
$t9 = __loadF64($l7 + 168);
$l11 = $t9;
$t10 = __loadF64($l7 + 184);
$l12 = $t10;
$t11 = F151::run($t5, \unpack('e', \pack('q', $t6))[1], $l9, $l10, $l11, $l12);
$l13 = $t11;
break 2;
} while (false);
$l13 = 0.0;
$t12 = (($l6 & 1) === 0);
if ($t12) { break 2; }
$l13 = 0.0;
$t13 = __loadF64($l7 + 216);
$l10 = $t13;
$t14 = __loadF64($l7 + 200);
$l9 = $t14;
$t15 = __loadF64($l7 + 184);
$l12 = $t15;
$t16 = __loadF64($l7 + 168);
$l11 = $t16;
$t17 = __loadF64($l7 + 152);
$t18 = __loadF64($l7 + 136);
$l14 = ((((($l4 - $l10) - $l9) - $l12) - $l11) - $t17) - $t18;
$t19 = ($l14 < (0.0));
if ($t19) { break 1; }
$t20 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l14))[1]) & 9223372036854775807));
if ($t20) { break 1; }
$l13 = (($l14 > (0.0))) ? $l14 : (0.0);
} while (false);
$t21 = F945::run($l8, $l13, $l4, $l9, $l10, $l11, $l12);
$l13 = $t21;
} while (false);
F197::run($l7, ($l8 + 1344) & 0xFFFFFFFF, $l5);
do {
do {
do {
$t22 = __loadI64($l7);
$t23 = ($t22 !== 1);
if ($t23) { break 1; }
$t24 = __loadI328U((($l8 + 2853) & 0xFFFFFFFF));
$t25 = __loadI64($l7 + 8);
$t26 = __loadF64($l7 + 192);
$l4 = $t26;
$t27 = __loadF64($l7 + 208);
$l10 = $t27;
$t28 = __loadF64($l7 + 160);
$l9 = $t28;
$t29 = __loadF64($l7 + 176);
$l11 = $t29;
$t30 = F1056::run($t24, \unpack('e', \pack('q', $t25))[1], $l4, $l10, $l9, $l11);
$l12 = $t30;
break 2;
} while (false);
$l10 = 0.0;
$t31 = __loadF64($l7 + 160);
$l9 = $t31;
$t32 = __loadF64($l7 + 192);
$l4 = $t32;
$t33 = (((int)(($l13 > (0.0)))) === 0);
if ($t33) { break 2; }
$t34 = __loadF64($l8 + 2752);
$t35 = (((int)(($t34 > (0.001)))) === 0);
if ($t35) { break 2; }
$t36 = F1102::run($l8, $l13, ($l7 + 192) & 0xFFFFFFFF, ($l7 + 160) & 0xFFFFFFFF);
$l12 = $t36;
$t37 = __loadF64($l7 + 176);
$l11 = $t37;
$t38 = __loadF64($l7 + 208);
$l10 = $t38;
} while (false);
$t39 = F1103::run($l8, $l12, $l5, $l4, $l10, $l9, $l11);
$l10 = $t39;
} while (false);
$t40 = __loadI64($l7 + 192);
__storeI64($l7 + 64, $t40);
$t41 = __loadI64($l7 + 200);
__storeI64($l7 + 72, $t41);
$t42 = __loadI64($l7 + 208);
__storeI64($l7 + 80, $t42);
$t43 = __loadI64($l7 + 216);
__storeI64($l7 + 88, $t43);
$t44 = __loadI64($l7 + 160);
__storeI64($l7 + 96, $t44);
$t45 = __loadI64($l7 + 168);
__storeI64($l7 + 104, $t45);
$t46 = __loadI64($l7 + 176);
__storeI64($l7 + 112, $t46);
$t47 = __loadI64($l7 + 184);
__storeI64($l7 + 120, $t47);
$t48 = __loadF64($l7 + 168);
$l5 = $t48;
$t49 = __loadF64($l7 + 184);
$l11 = $t49;
$t50 = __loadF64($l7 + 200);
$l12 = $t50;
$t51 = __loadF64($l7 + 216);
$l14 = $t51;
$t52 = __loadF64($l7 + 176);
$l15 = $t52;
$t53 = __loadF64($l7 + 208);
$l16 = $t53;
$t54 = __loadI64($l7 + 152);
__storeI64($l7 + 56, $t54);
$t55 = __loadI64($l7 + 144);
__storeI64($l7 + 48, $t55);
$t56 = __loadI64($l7 + 136);
__storeI64($l7 + 40, $t56);
$t57 = __loadI64($l7 + 128);
__storeI64($l7 + 32, $t57);
$t58 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l7 + 32) & 0xFFFFFFFF);
$l8 = $t58;
__storeF64($l0 + 24, $l15 + (($l16 + ($l10 + $l4)) + $l9));
__storeF64($l0 + 16, $l5 + ($l11 + ($l12 + ($l13 + $l14))));
__storeI328($l0 + 103, 0);
__storeI328($l0 + 102, ($l6 & 1) ? 0 : 2);
__storeI32($l0 + 88, $l8);
__storeI32($l0 + 84, $l3);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 56, -4167731427214848790);
__storeI64($l0, 0);
__storeI64($l0 + 8, 0);
__storeI3216($l0 + 100, 0);
__storeI64($l0 + 92, 4294967295);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
F960::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l7 + 224) & 0xFFFFFFFF;
return;
} while (false);
F41::run(939933614, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
