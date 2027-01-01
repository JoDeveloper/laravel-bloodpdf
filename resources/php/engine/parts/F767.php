<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F767 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 5968);
$l4 = $t0;
$t1 = __loadI32($l1 + 88);
$l5 = $t1;
$t2 = !__ltu64($l5, $l4);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 5256);
$t4 = __loadI32($l1 + 84);
$l6 = $t4;
$t5 = !__ltu64($l6, $t3);
if ($t5) { break 2; }
$t6 = __loadI32($l0 + 5960);
$l7 = $t6;
$l5 = ($l7 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t7 = __loadF64($l5 + 48);
$t8 = __loadF64($l5 + 80);
$l8 = $t7 + $t8;
$t9 = __loadF64($l5 + 32);
$t10 = __loadF64($l5 + 64);
$l9 = $t9 + $t10;
$t11 = __loadF64($l1 + 8);
$l10 = $t11;
$l11 = $l9 + $l10;
$t12 = __loadI32($l0 + 5248);
$l12 = ($t12 + (__mul32($l6, 3128))) & 0xFFFFFFFF;
$t13 = __loadI328U((($l12 + 3058) & 0xFFFFFFFF));
$l6 = $t13;
do {
$t14 = __loadI64($l1 + 40);
$l13 = $t14;
$t15 = ($l13 === 0);
if ($t15) { break 1; }
$t16 = __loadI32($l1 + 32);
$l12 = $t16;
$t17 = (($l6 & 255) === 1);
if ($t17) { break 6; }
$t18 = __loadI32($l12 + 88);
$l5 = $t18;
$t19 = !__ltu64($l5, $l4);
if ($t19) { break 4; }
$t20 = __loadF64($l12 + 8);
$t21 = __loadF64((($l7 + (__mul32($l5, 96))) & 0xFFFFFFFF));
$l9 = ($t20 - $t21) - $l11;
$t22 = (((int)(($l9 > (0.01)))) === 0);
if ($t22) { break 6; }
do {
do {
$t23 = __loadI64($l1 + 48);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$l14 = $l13;
break 2;
} while (false);
__storeI64($l3 + 88, 0);
__storeI64($l3 + 80, $l13);
__storeI32($l3 + 76, 0);
__storeI32($l3 + 72, $l12);
F477::run(($l3 + 72) & 0xFFFFFFFF, $l13, $l13, 3358143105);
$t25 = __loadI32($l3 + 72);
$l12 = $t25;
$t26 = __loadI64($l3 + 80);
$l14 = $t26;
$t27 = __loadI64($l3 + 88);
__storeI64($l1 + 48, $t27);
__storeI64($l1 + 40, $l14);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, $l12);
} while (false);
$l2 = ($l0 + 6304) & 0xFFFFFFFF;
$l6 = ($l0 + 5584) & 0xFFFFFFFF;
$l9 = -$l9;
$l5 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l13 === 0);
if ($t28) { break 2; }
F558::run($l5, 0.0, $l9, $l6, $l2);
$l13 = __add64($l13, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = __loadI6416U($l1 + 100);
$l4 = $t29;
$t30 = __loadI6432U($l1 + 96);
$l13 = $t30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l4 === 0);
if ($t31) { break 2; }
F629::run($l6, $l13, 0.0, $l9);
$l4 = __add64($l4, -1);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t32 = __loadI32($l0 + 5960);
$l7 = $t32;
$t33 = __loadI64($l0 + 5968);
$l4 = $t33;
break 7;
} while (false);
$t34 = __loadI6416U($l1 + 100);
$l14 = $t34;
$t35 = ($l14 === 0);
if ($t35) { break 4; }
$l5 = ($l0 + 5584) & 0xFFFFFFFF;
$t36 = __loadI6432U($l1 + 96);
$l4 = $t36;
F1111::run(($l3 + 40) & 0xFFFFFFFF, $l5, $l4);
$t37 = __loadI3216U($l3 + 70);
F141::run(($l3 + 20) & 0xFFFFFFFF, $l5, $t37);
$t38 = __loadF32($l3 + 20);
$l15 = $t38;
$t39 = __loadI3216U($l3 + 28);
$l0 = $t39;
$t40 = F1127::run($l2, $l0, $l12);
$l10 = $t40;
do {
$t41 = (($l6 & 255) === 1);
if ($t41) { break 1; }
$l16 = $l15;
$t42 = F117::run($l2, $l0, $l16);
$l17 = $t42;
$t43 = F118::run($l2, $l0, $l16);
$l16 = -$t43;
$l6 = 0;
do {
$t44 = ($l0 < 14);
if ($t44) { break 1; }
$t45 = __loadI64($l2 + 32);
$l6 = (int)(__ltu64(((($l0 + 4294967282) & 0xFFFFFFFF)), $t45));
} while (false);
F140::run($l3, $l6, $l10, $l17, $l16);
$t46 = __loadF64($l3 + 40);
$t47 = __loadF64($l3);
$l11 = $t46 - (($l11 + $l17) + $t47);
$t48 = (((int)(($l11 > (0.01)))) === 0);
if ($t48) { break 1; }
$l11 = -$l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l14 === 0);
if ($t49) { break 2; }
F629::run($l5, $l4, 0.0, $l11);
$l14 = __add64($l14, -1);
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
$t50 = __loadF64($l1 + 24);
$t51 = F157::run($t50, $l8 + ($l9 + $l10));
__storeF64($l1 + 24, $t51);
break 7;
} while (false);
F48::run(1679071552, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1679071552, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1679071552, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = __loadF64($l1 + 24);
$t53 = F157::run($t52, $l9 + $l8);
__storeF64($l1 + 24, $t53);
break 3;
} while (false);
$l14 = $l13;
} while (false);
$l5 = ($l12 + 88) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l14 === 0);
if ($t54) { break 2; }
$t55 = __loadI32($l5);
$l6 = $t55;
$t56 = !__ltu64($l6, $l4);
if ($t56) { break 4; }
$l0 = ($l5 + 4294967232) & 0xFFFFFFFF;
$l2 = ($l5 + 4294967216) & 0xFFFFFFFF;
$l14 = __add64($l14, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$t57 = __loadF64((((($l7 + (__mul32($l6, 96))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t58 = F152::run(0.0, $t57);
$t59 = __loadF64($l2);
$t60 = __loadF64($l0);
$t61 = F152::run($l11, $t58 + ($t59 + $t60));
$l11 = $t61;
continue 1;
}
} while (false);
$t62 = __loadF64($l1 + 24);
$t63 = F157::run($t62, $l8 + ($l11 - $l10));
__storeF64($l1 + 24, $t63);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1679071552, 121);
throw new \RuntimeException('wasm trap: unreachable');
}
}
