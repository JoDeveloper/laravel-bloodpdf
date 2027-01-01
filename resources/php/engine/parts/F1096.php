<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1096 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 3392) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l1 + 2560);
$l4 = $t0;
$t1 = !__ltu64($l2, $l4);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 2552);
$l5 = $t2;
$l6 = ($l2 & 0xFFFFFFFF);
$l7 = ($l5 + (__mul32($l6, 584))) & 0xFFFFFFFF;
$t3 = __loadI328U($l7 + 573);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI328U($l7);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = __loadI64($l7 + 88);
$l8 = $t7;
$t8 = ($l8 === 0);
if ($t8) { break 1; }
$t9 = __loadI64($l7 + 136);
$l9 = $t9;
$t10 = ($l9 === 0);
if ($t10) { break 1; }
$l10 = 0;
do {
$t11 = __loadI64($l1 + 2568);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l3 + 3384, 0);
__storeI64($l3 + 3376, $l4);
__storeI32($l3 + 3372, 0);
__storeI32($l3 + 3368, $l5);
F905::run(($l3 + 3368) & 0xFFFFFFFF, $l4, $l4, 1336536979);
$t13 = __loadI32($l3 + 3368);
$l5 = $t13;
$t14 = __loadI64($l3 + 3376);
$l4 = $t14;
$t15 = __loadI64($l3 + 3384);
$l11 = $t15;
__storeI64($l1 + 2568, $l11);
__storeI64($l1 + 2560, $l4);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l5);
$l10 = (int)(($l11 === 0));
} while (false);
$l12 = ($l5 + (__mul32($l6, 584))) & 0xFFFFFFFF;
$l7 = ($l12 + 80) & 0xFFFFFFFF;
$t16 = __loadI64($l7);
$l11 = $t16;
__storeI64($l7, 0);
$l7 = ($l12 + 88) & 0xFFFFFFFF;
$t17 = __loadI64($l7);
$l13 = $t17;
__storeI64($l7, 0);
$l7 = ($l12 + 96) & 0xFFFFFFFF;
$t18 = __loadI64($l7);
$l14 = $t18;
__storeI64($l7, 0);
__storeI64($l3 + 3360, $l14);
__storeI64($l3 + 3352, $l13);
__storeI64($l3 + 3344, $l11);
$t19 = !__ltu64($l2, $l4);
if ($t19) { break 2; }
do {
do {
$t20 = __loadI64($l0 + 264);
$l11 = $t20;
$t21 = __loadI32((($l12 + 560) & 0xFFFFFFFF));
$l7 = $t21;
$t22 = !__ltu64($l7, $l11);
if ($t22) { break 1; }
$t23 = __loadI32($l0 + 256);
$l7 = ($t23 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
break 2;
} while (false);
$t24 = ($l11 === 0);
if ($t24) { break 4; }
$t25 = __loadI32($l0 + 256);
$l7 = $t25;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 216) & 0xFFFFFFFF, $l7, 3128);
F135::run(($l3 + 216) & 0xFFFFFFFF);
$t26 = __loadI32((($l12 + 564) & 0xFFFFFFFF));
$l15 = $t26;
F75::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 40, 1336536979);
$t27 = __loadI64($l3 + 32);
$l11 = $t27;
$t28 = __loadI32($l3 + 24);
$l7 = $t28;
$t29 = __loadI64($l3 + 3360);
__storeI64($l7 + 16, $t29);
$t30 = __loadI64($l3 + 3352);
__storeI64($l7 + 8, $t30);
$t31 = __loadI64($l3 + 3344);
__storeI64($l7, $t31);
__storeI3216($l7 + 36, 8);
__storeI32($l7 + 32, $l15);
__storeI6432($l7 + 25, 0);
__storeI328($l7 + 24, 0);
__storeI648((($l7 + 31) & 0xFFFFFFFF), 0);
__storeI6416((($l7 + 29) & 0xFFFFFFFF), 0);
$t32 = __loadI32((($l12 + 272) & 0xFFFFFFFF));
$t33 = __loadI64((($l12 + 280) & 0xFFFFFFFF));
$l13 = $t33;
$t34 = __loadI32((($l12 + 296) & 0xFFFFFFFF));
$t35 = __loadI64((($l12 + 304) & 0xFFFFFFFF));
$l14 = $t35;
$t36 = __loadI328U((($l12 + 577) & 0xFFFFFFFF));
F890::run(($l3 + 144) & 0xFFFFFFFF, $l0, $l7, 1, (($l13 === 0)) ? 1298368 : $t32, $l13, (($l14 === 0)) ? 1298368 : $t34, $l14, ($l3 + 216) & 0xFFFFFFFF, $l9, $l8, $t36);
F805::run(($l3 + 216) & 0xFFFFFFFF);
$t37 = __loadI64($l7);
$l13 = $t37;
__storeI64($l7, 0);
$t38 = __loadI64($l7 + 8);
$l14 = $t38;
__storeI64($l7 + 8, 0);
$t39 = __loadI64($l7 + 16);
$l16 = $t39;
__storeI64($l7 + 16, 0);
__storeI64($l3 + 136, $l16);
__storeI64($l3 + 128, $l14);
__storeI64($l3 + 120, $l13);
F900::run($l7, 1, $l11);
do {
$t40 = ($l10 === 0);
if ($t40) { break 1; }
__storeI64($l3 + 3384, 0);
__storeI64($l3 + 3376, $l4);
__storeI32($l3 + 3372, 0);
__storeI32($l3 + 3368, $l5);
F905::run(($l3 + 3368) & 0xFFFFFFFF, $l4, $l4, 1336536979);
$t41 = __loadI32($l3 + 3368);
$l5 = $t41;
$t42 = __loadI64($l3 + 3376);
$l4 = $t42;
$t43 = __loadI64($l3 + 3384);
__storeI64($l1 + 2568, $t43);
__storeI64($l1 + 2560, $l4);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l5);
} while (false);
$l7 = __mul32($l6, 584);
$l0 = ($l5 + $l7) & 0xFFFFFFFF;
$l5 = ($l0 + 80) & 0xFFFFFFFF;
$t44 = __loadI32($l5);
$l12 = ($l0 + 88) & 0xFFFFFFFF;
$t45 = __loadI64($l12);
$l0 = ($l0 + 96) & 0xFFFFFFFF;
$t46 = __loadI64($l0);
F1108::run($t44, $t45, $t46);
$t47 = __loadI64($l3 + 136);
__storeI64($l0, $t47);
$t48 = __loadI64($l3 + 128);
__storeI64($l12, $t48);
$t49 = __loadI64($l3 + 120);
__storeI64($l5, $t49);
do {
$t50 = __loadI32($l1 + 2552);
$l12 = $t50;
$l5 = ($l12 + $l7) & 0xFFFFFFFF;
$t51 = __loadI328U($l5 + 578);
$t52 = ($t51 !== 1);
if ($t52) { break 1; }
$t53 = __loadI64((($l5 + 352) & 0xFFFFFFFF));
$l11 = $t53;
$l4 = (__ltu64($l11, $l9)) ? $l11 : $l9;
$t54 = __loadI32($l5 + 344);
$l0 = (($l11 === 0)) ? 1298368 : $t54;
$t55 = __loadI32($l3 + 144);
$l7 = $t55;
$t56 = __loadI64($l3 + 152);
$l11 = $t56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l4 === 0);
if ($t57) { break 2; }
$t58 = ($l11 === 0);
if ($t58) { break 6; }
F1109::run($l7, $l0, 0);
$l4 = __add64($l4, -1);
$l11 = __add64($l11, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t59 = __loadI64($l1 + 2560);
$l13 = $t59;
$t60 = !__ltu64($l2, $l13);
if ($t60) { break 5; }
do {
$t61 = __loadI328U($l5 + 579);
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
F20::run($l3, $l8, 0, $l9, 0);
$t63 = __loadI64($l3 + 8);
$t64 = ($t63 !== 0);
if ($t64) { break 8; }
$t65 = __loadI64((($l5 + 376) & 0xFFFFFFFF));
$l4 = $t65;
$l2 = (__ltu64($l4, $l9)) ? $l4 : $l9;
$t66 = __loadI32($l5 + 368);
$l0 = (($l4 === 0)) ? 1298368 : $t66;
$t67 = __loadI32($l3 + 144);
$t68 = __loadI64($l3);
$l4 = $t68;
$l7 = ($t67 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t69 = __loadI64($l3 + 152);
$l11 = $t69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l2 === 0);
if ($t70) { break 2; }
$t71 = !__ltu64($l4, $l11);
if ($t71) { break 8; }
F1109::run($l7, $l0, 0);
$l2 = __add64($l2, -1);
$l4 = __add64($l4, 1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, 72);
do {
$t72 = __loadI64($l1 + 2568);
$t73 = ($t72 !== 0);
if ($t73) { break 1; }
__storeI64($l3 + 3384, 0);
__storeI64($l3 + 3376, $l13);
__storeI32($l3 + 3372, 0);
__storeI32($l3 + 3368, $l12);
F905::run(($l3 + 3368) & 0xFFFFFFFF, $l13, $l13, 1336536979);
$t74 = __loadI32($l3 + 3368);
$l12 = $t74;
$t75 = __loadI64($l3 + 3376);
$l2 = $t75;
$t76 = __loadI64($l3 + 3384);
__storeI64($l1 + 2568, $t76);
__storeI64($l1 + 2560, $l2);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l12);
} while (false);
do {
$l1 = ($l12 + (__mul32($l6, 584))) & 0xFFFFFFFF;
$t77 = __loadI328U($l1);
$t78 = ($t77 !== 1);
if ($t78) { break 1; }
F899::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l3 + 41) & 0xFFFFFFFF, 79);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 3392) & 0xFFFFFFFF;
return;
} while (false);
F48::run(668268489, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(668268489, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(668268489, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(668268489, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(668268489, 195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668268489, 188);
throw new \RuntimeException('wasm trap: unreachable');
}
}
