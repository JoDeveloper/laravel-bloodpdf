<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F576 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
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
$l4 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ((($l4 + 408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = ((($l4 + 296) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l7 = ((($l4 + 112) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l8 = (($l4 + 248) & 0xFFFFFFFF);
$l9 = (($l4 + 272) & 0xFFFFFFFF);
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t0 = ($l3 === $l10);
if ($t0) { break 1; }
do {
$l15 = ($l14 + 80) & 0xFFFFFFFF;
$t1 = __loadI64($l15);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI64((($l14 + 88) & 0xFFFFFFFF));
__storeI64($l4 + 192, $t3);
$t4 = __loadI64($l15);
__storeI64($l4 + 184, $t4);
$t5 = __loadI64((($l14 + 72) & 0xFFFFFFFF));
__storeI64($l4 + 176, $t5);
F663::run(($l4 + 176) & 0xFFFFFFFF);
break 3;
} while (false);
$t6 = __loadI64((($l14 + 40) & 0xFFFFFFFF));
$l16 = $t6;
$t7 = __loadI64((($l14 + 32) & 0xFFFFFFFF));
$t8 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t7) === 0);
if ($t8) { break 3; }
F713::run(($l4 + 296) & 0xFFFFFFFF, 0, ($l14 + 24) & 0xFFFFFFFF, 0);
do {
do {
$t9 = __loadI328U($l4 + 296);
$t10 = $t9;
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 408) & 0xFFFFFFFF, $l6, 104);
do {
do {
do {
do {
$t11 = __loadI328U($l4 + 408);
$t12 = ($t11 + 4294967294) & 0xFFFFFFFF;
if ($t12 === 0) { break 3; } elseif ($t12 === 1) { break 1; } else { break 2; }
} while (false);
$t13 = __loadI64($l4 + 456);
$l16 = $t13;
$t14 = __loadI64($l4 + 448);
$l17 = $t14;
$t15 = __loadI32($l4 + 444);
$l15 = $t15;
$t16 = __loadI32($l4 + 440);
$l18 = $t16;
$t17 = __loadI64($l4 + 432);
$t18 = ($t17 < 1);
if ($t18) { break 3; }
F61::run($l5);
break 3;
} while (false);
F714::run(($l4 + 408) & 0xFFFFFFFF);
$l15 = 272348;
$l18 = 0;
$l16 = 35;
$l17 = 0;
break 4;
} while (false);
$t19 = __loadI64($l4 + 432);
$l16 = $t19;
$t20 = __loadI64($l4 + 424);
$l17 = $t20;
$t21 = __loadI32($l4 + 420);
$l15 = $t21;
$t22 = __loadI32($l4 + 416);
$l18 = $t22;
} while (false);
__storeI64($l4 + 192, $l16);
__storeI64($l4 + 184, $l17);
__storeI32($l4 + 180, $l15);
__storeI32($l4 + 176, $l18);
break 4;
} while (false);
$t23 = __loadI64($l4 + 320);
$l17 = $t23;
$t24 = __loadI64($l4 + 312);
$l16 = $t24;
$t25 = __loadI32($l4 + 308);
$l18 = $t25;
$t26 = __loadI32($l4 + 304);
$l15 = $t26;
} while (false);
__storeI64($l4 + 240, $l17);
__storeI64($l4 + 232, $l16);
__storeI32($l4 + 228, $l18);
__storeI32($l4 + 224, $l15);
__storeI64($l4 + 216, 0);
__storeI64($l4 + 208, 12);
__storeI32($l4 + 204, 0);
__storeI32($l4 + 200, 302819);
F300::run($l14, ($l4 + 200) & 0xFFFFFFFF);
$t27 = __loadI64($l4 + 208);
$l16 = $t27;
do {
do {
$t28 = __loadI64($l4 + 216);
$l17 = $t28;
$t29 = ($l17 < 1);
if ($t29) { break 1; }
$l19 = __add64($l16, 3);
$t30 = __ltu64($l17, $l19);
if ($t30) { break 1; }
$t31 = __loadI32($l4 + 200);
$l14 = ($t31 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t32 = __loadI3216U(0 + 306306);
__storeI3216($l14, $t32);
$t33 = __loadI328U(0 + 306308);
__storeI328($l14 + 2, $t33);
__storeI64($l4 + 208, $l19);
break 2;
} while (false);
__storeI64($l4 + 288, $l17);
__storeI64($l4 + 280, $l16);
$t34 = __loadI64($l4 + 200);
__storeI64($l4 + 272, $t34);
F301::run(($l4 + 16) & 0xFFFFFFFF, $l9, 306306, 3, 2594317933);
$t35 = __loadI64($l4 + 32);
__storeI64($l4 + 216, $t35);
$t36 = __loadI64($l4 + 24);
__storeI64($l4 + 208, $t36);
$t37 = __loadI64($l4 + 16);
__storeI64($l4 + 200, $t37);
} while (false);
F300::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
do {
$t38 = __loadI64($l4 + 240);
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F61::run(($l4 + 224) & 0xFFFFFFFF);
} while (false);
do {
$t40 = !__ltu64($l11, $l12);
if ($t40) { break 1; }
$l14 = ($l4 + 200) & 0xFFFFFFFF;
break 8;
} while (false);
do {
$t41 = ($l11 === -1);
if ($t41) { break 1; }
$l14 = ($l4 + 200) & 0xFFFFFFFF;
break 7;
} while (false);
F44::run(1297158966, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, $l12);
__storeI64($l0 + 8, $l11);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l13);
$__bloodpdfEngineG0 = ($l4 + 512) & 0xFFFFFFFF;
return;
} while (false);
$t42 = __loadI64($l14 + 16);
$l16 = $t42;
__storeI64($l4 + 128, $l16);
$t43 = __loadI64($l14 + 8);
__storeI64($l4 + 120, $t43);
$t44 = __loadI64($l14);
__storeI64($l4 + 112, $t44);
do {
do {
$t45 = ($l16 > 0);
if ($t45) { break 1; }
$t46 = ($l16 !== -5764607523034234880);
if ($t46) { break 2; }
} while (false);
F179::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$t47 = __loadI64($l4 + 176);
__storeI64($l7, $t47);
$t48 = __loadI64($l4 + 184);
__storeI64($l7 + 8, $t48);
$t49 = __loadI64($l4 + 192);
__storeI64($l7 + 16, $t49);
$t50 = __loadI328U((($l14 + 106) & 0xFFFFFFFF));
__storeI328($l4 + 170, $t50);
$t51 = __loadI3216U((($l14 + 104) & 0xFFFFFFFF));
__storeI3216($l4 + 168, $t51);
$t52 = __loadF64((($l14 + 96) & 0xFFFFFFFF));
__storeF64($l4 + 160, $t52);
F715::run(($l4 + 296) & 0xFFFFFFFF, $l1, ($l4 + 112) & 0xFFFFFFFF, 1);
$t53 = __loadI328U($l4 + 296);
$t54 = $t53;
if ($t54) { break 3; }
} while (false);
$l10 = __add64($l10, 1);
$l14 = ($l14 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t55 = __loadI64($l4 + 320);
__storeI64($l4 + 104, $t55);
$t56 = __loadI64($l4 + 312);
__storeI64($l4 + 96, $t56);
$t57 = __loadI64($l4 + 304);
__storeI64($l4 + 88, $t57);
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 12);
__storeI32($l4 + 68, 0);
__storeI32($l4 + 64, 302819);
F300::run($l14, ($l4 + 64) & 0xFFFFFFFF);
$t58 = __loadI64($l4 + 72);
$l16 = $t58;
do {
do {
$t59 = __loadI64($l4 + 80);
$l17 = $t59;
$t60 = ($l17 < 1);
if ($t60) { break 1; }
$l19 = __add64($l16, 3);
$t61 = __ltu64($l17, $l19);
if ($t61) { break 1; }
$t62 = __loadI32($l4 + 64);
$l14 = ($t62 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t63 = __loadI3216U(0 + 306306);
__storeI3216($l14, $t63);
$t64 = __loadI328U(0 + 306308);
__storeI328($l14 + 2, $t64);
__storeI64($l4 + 72, $l19);
break 2;
} while (false);
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l16);
$t65 = __loadI64($l4 + 64);
__storeI64($l4 + 248, $t65);
F301::run(($l4 + 40) & 0xFFFFFFFF, $l8, 306306, 3, 2594317933);
$t66 = __loadI64($l4 + 56);
__storeI64($l4 + 80, $t66);
$t67 = __loadI64($l4 + 48);
__storeI64($l4 + 72, $t67);
$t68 = __loadI64($l4 + 40);
__storeI64($l4 + 64, $t68);
} while (false);
F300::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
do {
$t69 = __loadI64($l4 + 104);
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F61::run(($l4 + 88) & 0xFFFFFFFF);
} while (false);
do {
$t71 = !__ltu64($l11, $l12);
if ($t71) { break 1; }
$l14 = ($l4 + 64) & 0xFFFFFFFF;
break 3;
} while (false);
$t72 = ($l11 === -1);
if ($t72) { break 3; }
$l14 = ($l4 + 64) & 0xFFFFFFFF;
} while (false);
F68::run($l4, $l13, $l11, $l12, 24, 2594317933);
$t73 = __loadI32($l4);
$l13 = $t73;
$t74 = __loadI64($l4 + 8);
$l12 = $t74;
} while (false);
$l10 = __add64($l10, 1);
$l15 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t75 = __loadI64($l14 + 16);
__storeI64($l15 + 16, $t75);
$t76 = __loadI64($l14 + 8);
__storeI64($l15 + 8, $t76);
$t77 = __loadI64($l14);
__storeI64($l15, $t77);
$l11 = __add64($l11, 1);
continue 2;
} while (false);
break;
}
F44::run(1297158966, 70);
throw new \RuntimeException('wasm trap: unreachable');
}
}
