<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2342 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l13 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 200, 0);
__storeI64($l13 + 192, 0);
__storeI64($l13 + 184, 0);
$t0 = __loadI64($l2 + 8);
$l14 = __add64($t0, 1);
$t1 = __loadI32($l2);
$l15 = ($t1 + 4294967216) & 0xFFFFFFFF;
$l16 = ($l13 + 40) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = __add64($l14, -1);
$t2 = ($l14 === 0);
if ($t2) { break 2; }
$l15 = ($l15 + 80) & 0xFFFFFFFF;
$t3 = F66::run($l15, 1240624);
$t4 = (($t3 & 1) === 0);
if ($t4) { continue 1; }
break;
}
__storeI64($l13 + 232, 0);
__storeI64($l13 + 240, 0);
__storeI64($l13 + 248, 0);
F548::run($l13, $l5, $l4);
$l14 = 1;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$t5 = __loadI64($l13);
$l21 = $t5;
$t6 = (($l21 & 255) !== 1);
if ($t6) { break 3; }
$l21 = __shru64($l21, 32);
$t7 = __loadI64($l5 + 168);
$t8 = __ltu64($l21, $t7);
if ($t8) { break 2; }
F48::run(359610531, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l5 + 256, 1);
$t9 = F1665::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l13 + 184) & 0xFFFFFFFF, 0, $l12);
$t10 = __loadI32($l13 + 184);
$t11 = __loadI64($l13 + 192);
$t12 = __loadI64($l13 + 200);
F326::run($t10, $t11, $t12);
__storeI328($l5 + 256, 0);
break 5;
} while (false);
$t13 = __loadI64($l5 + 192);
$t14 = !__ltu64($l21, $t13);
if ($t14) { break 2; }
$t15 = __loadI32($l5 + 160);
$l22 = ((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t16 = __loadI32((($t15 + $l22) & 0xFFFFFFFF));
$l15 = $t16;
$l18 = $l15;
$l15 = __mul32($l15, 24);
$t17 = __loadI32($l5 + 184);
$t18 = __loadI6432U((($t17 + $l22) & 0xFFFFFFFF));
$l21 = $t18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l21 === 0);
if ($t19) { break 2; }
$t20 = __loadI64($l5 + 216);
$t21 = !__ltu64($l18, $t20);
if ($t21) { break 5; }
$t22 = __loadI32($l5 + 208);
$l22 = ($t22 + $l15) & 0xFFFFFFFF;
$t23 = __loadI64($l22);
__storeI64($l13 + 208, $t23);
$t24 = __loadI64($l22 + 8);
__storeI64($l13 + 216, $t24);
$t25 = __loadI64($l22 + 16);
$l17 = $t25;
__storeI64($l13 + 224, $l17);
do {
do {
$t26 = ($l17 > 0);
if ($t26) { break 1; }
$t27 = ($l17 !== -5764607523034234880);
if ($t27) { break 2; }
} while (false);
F73::run(($l13 + 208) & 0xFFFFFFFF);
} while (false);
$t28 = F74::run(($l13 + 232) & 0xFFFFFFFF, 24, 719221063);
$l22 = $t28;
$t29 = __loadI64($l13 + 224);
__storeI64($l22 + 16, $t29);
$t30 = __loadI64($l13 + 216);
__storeI64($l22 + 8, $t30);
$t31 = __loadI64($l13 + 208);
__storeI64($l22, $t31);
$l21 = __add64($l21, -1);
$l18 = __add64($l18, 1);
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t32 = __loadI64($l13 + 248);
$l17 = $t32;
$t33 = __loadI64($l13 + 240);
$l18 = $t33;
$t34 = __loadI32($l13 + 236);
$l19 = $t34;
$t35 = __loadI32($l13 + 232);
$l20 = $t35;
} while (false);
$l23 = ($l13 + 104) & 0xFFFFFFFF;
$l22 = ((($l13 + 16) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l15 = $l20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = !__ltu64($l14, $l18);
if ($t36) { break 2; }
F1785::run(($l13 + 96) & 0xFFFFFFFF, $l5, $l15);
do {
do {
$t37 = __loadI328U($l13 + 96);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = __loadI328U($l13 + 176);
$l24 = $t39;
F918::run($l23);
$t40 = (($l24 & 1) === 0);
if ($t40) { break 2; }
} while (false);
$t41 = __loadI64($l15 + 16);
$l21 = $t41;
__storeI64($l13 + 32, $l21);
$t42 = __loadI64($l15 + 8);
__storeI64($l13 + 24, $t42);
$t43 = __loadI64($l15);
__storeI64($l13 + 16, $t43);
do {
do {
$t44 = ($l21 > 0);
if ($t44) { break 1; }
$t45 = ($l21 !== -5764607523034234880);
if ($t45) { break 2; }
} while (false);
F73::run(($l13 + 16) & 0xFFFFFFFF);
} while (false);
$t46 = __loadI64((($l15 + 40) & 0xFFFFFFFF));
__storeI64($l16 + 16, $t46);
$t47 = __loadI64((($l15 + 32) & 0xFFFFFFFF));
__storeI64($l16 + 8, $t47);
$t48 = __loadI64((($l15 + 24) & 0xFFFFFFFF));
__storeI64($l16, $t48);
do {
do {
$t49 = __loadI64($l13 + 56);
$l21 = $t49;
$t50 = ($l21 > 0);
if ($t50) { break 1; }
$t51 = ($l21 !== -5764607523034234880);
if ($t51) { break 2; }
} while (false);
F73::run($l16);
} while (false);
__storeI328($l22 + 24, 0);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t52 = F74::run($l2, 80, 3618188365);
__copy($__bloodpdfEngineM, $t52, ($l13 + 16) & 0xFFFFFFFF, 80);
} while (false);
$l14 = __add64($l14, 2);
$l15 = ($l15 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t53 = __loadI328U($l5 + 128);
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
F2346::run(($l5 + 128) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 152, $l17);
__storeI64($l5 + 144, $l18);
__storeI32($l5 + 140, $l19);
__storeI32($l5 + 136, $l20);
__storeI328($l5 + 128, 1);
$t55 = F1665::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l13 + 184) & 0xFFFFFFFF, 0, $l12);
$t56 = __loadI32($l13 + 184);
$t57 = __loadI64($l13 + 192);
$t58 = __loadI64($l13 + 200);
F326::run($t56, $t57, $t58);
$t59 = __loadI328U($l5 + 128);
$l15 = $t59;
__storeI328($l5 + 128, 0);
$t60 = ($l15 === 0);
if ($t60) { break 3; }
$t61 = __loadI64($l5 + 152);
$l21 = $t61;
$t62 = __loadI32($l5 + 136);
$l15 = $t62;
$t63 = __loadI64($l5 + 144);
$l14 = $t63;
F2347::run($l5, $l4, (($l14 === 0)) ? 1298624 : $l15, $l14);
F347::run($l15, $l14, $l21);
break 3;
} while (false);
F48::run(359610531, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(359610531, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l13 + 256) & 0xFFFFFFFF;
}
}
