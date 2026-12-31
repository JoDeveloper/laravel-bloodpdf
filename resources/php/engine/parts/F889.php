<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F889 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l5 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l1 = ($l1 + 141) & 0xFFFFFFFF;
$t0 = F359::run($l0);
$t1 = __loadF64($l0 + 5112);
$l6 = ($t0 + $t1) - $l4;
$l7 = ($l5 + 32) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
do {
$t3 = __loadI64((($l1 + 4294967259) & 0xFFFFFFFF));
$t4 = !__ltu64($l3, $t3);
if ($t4) { break 1; }
$l8 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t5 = __loadI328U($l8);
$t6 = $t5;
if ($t6) { break 1; }
do {
$t7 = __loadI64($l0 + 4760);
$l9 = $t7;
$t8 = __loadI32((($l1 + 4294967291) & 0xFFFFFFFF));
$l10 = $t8;
$l11 = $l10;
$t9 = !__ltu64($l11, $l9);
if ($t9) { break 1; }
$t10 = __loadI64((($l1 + 4294967275) & 0xFFFFFFFF));
$l12 = $t10;
$t11 = __loadI32($l0 + 4752);
$l13 = $t11;
$l14 = __mul32($l10, 896);
$l10 = ($l13 + $l14) & 0xFFFFFFFF;
$t12 = __loadI64($l10 + 600);
$l15 = $t12;
$t13 = !__ltu64($l12, $l15);
if ($t13) { break 1; }
$t14 = __loadI64((($l1 + 4294967283) & 0xFFFFFFFF));
$l16 = $t14;
$t15 = __loadI32($l10 + 592);
$l10 = $t15;
$l17 = __mul32((($l12 & 0xFFFFFFFF)), 104);
$l18 = ($l10 + $l17) & 0xFFFFFFFF;
$t16 = __loadI64($l18 + 40);
$t17 = !__ltu64($l16, $t16);
if ($t17) { break 1; }
$t18 = __loadI32($l18 + 32);
$l18 = __mul32((($l16 & 0xFFFFFFFF)), 104);
$t19 = __loadF64((($t18 + $l18) & 0xFFFFFFFF) + 8);
$l4 = $t19;
$t20 = __loadI328U($l1);
$l19 = $t20;
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7 + 16, 0);
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
do {
$t21 = __loadI64($l0 + 4768);
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
__storeI64($l5 + 280, 0);
__storeI64($l5 + 296, 0);
__storeI64($l5 + 288, $l9);
__storeI32($l5 + 280, $l13);
F363::run(($l5 + 280) & 0xFFFFFFFF, $l9, $l9, 39660645);
$t23 = __loadI32($l5 + 280);
$l13 = $t23;
__storeI32($l0 + 4752, $l13);
$t24 = __loadI64($l5 + 288);
__storeI64($l0 + 4760, $t24);
$t25 = __loadI64($l5 + 296);
__storeI64($l0 + 4768, $t25);
$l10 = ($l13 + $l14) & 0xFFFFFFFF;
$t26 = __loadI64($l10 + 600);
$l15 = $t26;
$t27 = __loadI32($l10 + 592);
$l10 = $t27;
} while (false);
$t28 = !__ltu64($l12, $l15);
if ($t28) { break 5; }
do {
$l13 = ($l13 + $l14) & 0xFFFFFFFF;
$t29 = __loadI64($l13 + 608);
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l5 + 256, 0);
__storeI64($l5 + 272, 0);
__storeI64($l5 + 264, $l15);
__storeI32($l5 + 256, $l10);
F353::run(($l5 + 256) & 0xFFFFFFFF, $l15, $l15, 39660645);
$t31 = __loadI32($l5 + 256);
$l10 = $t31;
__storeI32($l13 + 592, $l10);
$t32 = __loadI64($l5 + 264);
__storeI64($l13 + 600, $t32);
$t33 = __loadI64($l5 + 272);
__storeI64($l13 + 608, $t33);
} while (false);
$l10 = ($l10 + $l17) & 0xFFFFFFFF;
$t34 = __loadI64($l10 + 40);
$l9 = $t34;
$t35 = !__ltu64($l16, $l9);
if ($t35) { break 6; }
$l4 = $l6 - $l4;
$l4 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$t36 = __loadI32($l10 + 32);
$l13 = $t36;
do {
$t37 = __loadI64($l10 + 48);
$t38 = ($t37 !== 0);
if ($t38) { break 1; }
__storeI64($l5 + 232, 0);
__storeI64($l5 + 248, 0);
__storeI64($l5 + 240, $l9);
__storeI32($l5 + 232, $l13);
F353::run(($l5 + 232) & 0xFFFFFFFF, $l9, $l9, 39660645);
$t39 = __loadI32($l5 + 232);
$l13 = $t39;
$t40 = __loadI64($l5 + 240);
$l9 = $t40;
$t41 = __loadI64($l5 + 248);
__storeI64($l10 + 48, $t41);
__storeI64($l10 + 40, $l9);
__storeI32($l10 + 32, $l13);
} while (false);
$l10 = ($l13 + $l18) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l5 + 56) & 0xFFFFFFFF, $l10, 104);
__copy($__bloodpdfEngineM, $l10, $l5, 56);
__storeI64($l10 + 96, 3096224743817216);
__storeI64($l10 + 88, -4294967296);
__storeI64($l10 + 80, 0);
__storeI64($l10 + 72, -4167731427214848790);
__storeI64($l10 + 64, 0);
__storeI64($l10 + 56, -4167731427214848790);
F861::run($l0, ($l5 + 56) & 0xFFFFFFFF, $l19, 0, $l4);
$t42 = __loadI64($l0 + 4760);
$l9 = $t42;
$t43 = !__ltu64($l11, $l9);
if ($t43) { break 7; }
$t44 = __loadI32($l0 + 4752);
$l10 = $t44;
$t45 = __loadI64((($l10 + $l14) & 0xFFFFFFFF) + 600);
$l11 = $t45;
$t46 = !__ltu64($l12, $l11);
if ($t46) { break 8; }
do {
$t47 = __loadI64($l0 + 4768);
$t48 = ($t47 !== 0);
if ($t48) { break 1; }
__storeI64($l5 + 208, 0);
__storeI64($l5 + 224, 0);
__storeI64($l5 + 216, $l9);
__storeI32($l5 + 208, $l10);
F363::run(($l5 + 208) & 0xFFFFFFFF, $l9, $l9, 39660645);
$t49 = __loadI32($l5 + 208);
$l10 = $t49;
__storeI32($l0 + 4752, $l10);
$t50 = __loadI64($l5 + 216);
__storeI64($l0 + 4760, $t50);
$t51 = __loadI64($l5 + 224);
__storeI64($l0 + 4768, $t51);
$t52 = __loadI64((($l10 + $l14) & 0xFFFFFFFF) + 600);
$l11 = $t52;
} while (false);
$t53 = !__ltu64($l12, $l11);
if ($t53) { break 9; }
$l10 = ($l10 + $l14) & 0xFFFFFFFF;
$t54 = __loadI32($l10 + 592);
$l14 = $t54;
do {
$t55 = __loadI64($l10 + 608);
$t56 = ($t55 !== 0);
if ($t56) { break 1; }
__storeI64($l5 + 184, 0);
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l11);
__storeI32($l5 + 184, $l14);
F353::run(($l5 + 184) & 0xFFFFFFFF, $l11, $l11, 39660645);
$t57 = __loadI32($l5 + 184);
$l14 = $t57;
__storeI32($l10 + 592, $l14);
$t58 = __loadI64($l5 + 192);
__storeI64($l10 + 600, $t58);
$t59 = __loadI64($l5 + 200);
__storeI64($l10 + 608, $t59);
} while (false);
$l10 = ($l14 + $l17) & 0xFFFFFFFF;
$t60 = __loadI64($l10 + 40);
$l11 = $t60;
$t61 = !__ltu64($l16, $l11);
if ($t61) { break 10; }
$t62 = __loadI32($l10 + 32);
$l14 = $t62;
do {
$t63 = __loadI64($l10 + 48);
$t64 = ($t63 !== 0);
if ($t64) { break 1; }
__storeI64($l5 + 160, 0);
__storeI64($l5 + 176, 0);
__storeI64($l5 + 168, $l11);
__storeI32($l5 + 160, $l14);
F353::run(($l5 + 160) & 0xFFFFFFFF, $l11, $l11, 39660645);
$t65 = __loadI32($l5 + 160);
$l14 = $t65;
__storeI32($l10 + 32, $l14);
$t66 = __loadI64($l5 + 168);
__storeI64($l10 + 40, $t66);
$t67 = __loadI64($l5 + 176);
__storeI64($l10 + 48, $t67);
} while (false);
$l10 = ($l14 + $l18) & 0xFFFFFFFF;
$t68 = __loadI32((($l10 + 32) & 0xFFFFFFFF));
$t69 = __loadI64((($l10 + 40) & 0xFFFFFFFF));
$t70 = __loadI64((($l10 + 48) & 0xFFFFFFFF));
F141::run($t68, $t69, $t70);
__copy($__bloodpdfEngineM, $l10, ($l5 + 56) & 0xFFFFFFFF, 104);
} while (false);
__storeI328($l1, 0);
__storeI328($l8, 1);
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 144) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 304) & 0xFFFFFFFF;
return;
} while (false);
F41::run(19830322, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(19830322, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(19830322, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(19830322, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(19830322, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(19830322, 117);
throw new \RuntimeException('wasm trap: unreachable');
}
}
