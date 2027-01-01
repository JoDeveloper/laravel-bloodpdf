<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1063 {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__bloodpdfEngineG0 - 1136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l0 + 3256);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 3184);
$l5 = $t2;
$t3 = __loadI64($l0 + 3208);
$t4 = (($l5 | $t3) === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 3248);
$l6 = $t5;
$l7 = ($l0 + 3248) & 0xFFFFFFFF;
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
$t6 = __loadI64($l0 + 3264);
$l8 = $t6;
__storeI64($l7 + 16, 0);
$t7 = __loadI32($l0 + 3176);
$l9 = $t7;
$l10 = ($l0 + 3176) & 0xFFFFFFFF;
__storeI64($l10 + 8, 0);
$t8 = __loadI64($l0 + 3192);
$l11 = $t8;
__storeI64($l10 + 16, 0);
__storeI64($l10, 0);
__storeI64($l3 + 1112, 0);
__storeI64($l3 + 1120, 0);
__storeI64($l3 + 1128, 0);
$l12 = __add64($l4, 1);
$l13 = ($l6 + 4294967248) & 0xFFFFFFFF;
$l14 = ($l3 + 1040) & 0xFFFFFFFF;
$l15 = ((($l3 + 976) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t9 = ($l16 === $l5);
if ($t9) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 840) & 0xFFFFFFFF, ($l9 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
do {
$t10 = ($l11 !== 0);
if ($t10) { break 1; }
F490::run(($l3 + 840) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, 1);
__copy($__bloodpdfEngineM, ($l3 + 976) & 0xFFFFFFFF, ($l3 + 840) & 0xFFFFFFFF, 136);
$t11 = __loadI32($l3 + 1104);
$l17 = $t11;
$t12 = ($l17 === 0);
if ($t12) { break 3; }
$l18 = $l12;
$l7 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = __add64($l18, -1);
$t13 = ($l18 === 0);
if ($t13) { break 4; }
$l19 = ($l7 + 48) & 0xFFFFFFFF;
$l20 = ($l7 + 48) & 0xFFFFFFFF;
$l7 = $l20;
$t14 = __loadI32($l19);
$t15 = ($t14 !== $l17);
if ($t15) { continue 1; }
break;
}
$t16 = __loadI64($l20 + 32);
__storeI64($l3 + 832, $t16);
$t17 = __loadI64($l20 + 24);
__storeI64($l3 + 824, $t17);
$t18 = __loadI64($l20 + 16);
__storeI64($l3 + 816, $t18);
$t19 = __loadI64($l20 + 8);
__storeI64($l3 + 808, $t19);
$t20 = __loadI328U((($l20 + 40) & 0xFFFFFFFF));
$l19 = $t20;
$t21 = __loadI32($l3 + 1096);
$l7 = $t21;
do {
do {
$t22 = __loadI328U($l3 + 1108);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$t24 = __loadI64($l0 + 1624);
$t25 = !__ltu64($l7, $t24);
if ($t25) { break 4; }
$t26 = __loadI32($l3 + 1100);
$t27 = __loadI32($l0 + 1616);
$t28 = __loadI32((((($t27 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t29 = __loadI328U($l3 + 1109);
$t30 = __loadF64($l3 + 1064);
$t31 = __loadF64($l3 + 1072);
$t32 = __loadF64($l3 + 1080);
$t33 = __loadF64($l3 + 1088);
F1064::run(($l3 + 704) & 0xFFFFFFFF, $l0, $l1, $t26, $t28, $l14, ($l3 + 808) & 0xFFFFFFFF, $l15, $l19, $t29, $t30, $t31, $t32, $t33);
break 2;
} while (false);
$t34 = __loadI32($l2);
$t35 = __loadI64($l2 + 8);
$l18 = $t35;
$t36 = __loadI328U($l3 + 1109);
$t37 = __loadF64($l3 + 1064);
$t38 = __loadF64($l3 + 1072);
$t39 = __loadF64($l3 + 1080);
$t40 = __loadF64($l3 + 1088);
F1065::run(($l3 + 704) & 0xFFFFFFFF, $l0, $l1, $l7, ($l3 + 808) & 0xFFFFFFFF, $l15, (($l18 === 0)) ? 1298368 : $t34, $l18, $l19, $t36, $t37, $t38, $t39, $t40);
} while (false);
F173::run(($l3 + 976) & 0xFFFFFFFF);
F114::run($l2, ($l3 + 704) & 0xFFFFFFFF);
continue 4;
} while (false);
$t41 = __loadI64(0 + 1298136);
$l18 = $t41;
$l16 = $l18 & 4294967295;
__storeI64(0 + 1298136, ((($l16 === 4294967295)) ? 4294967295 : (__add64($l16, 1))) | ($l18 & -4294967296));
F323::run($l9, ($l9) ? ((($l11 === 0)) ? $l5 : 0) : $l5, $l11);
__storeI6432(0 + 1298136, $l18);
$t42 = __loadI64($l3 + 1128);
$l16 = $t42;
$t43 = __loadI64($l3 + 1120);
$l5 = $t43;
$l18 = $l5;
$t44 = __loadI32($l3 + 1112);
$l19 = $t44;
$l7 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l18 === 0);
if ($t45) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 568) & 0xFFFFFFFF, $l7, 136);
F488::run($l10, ($l3 + 568) & 0xFFFFFFFF);
$l18 = __add64($l18, -1);
$l7 = ($l7 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t46 = __loadI64(0 + 1298136);
$l18 = $t46;
$l11 = $l18 & 4294967295;
__storeI64(0 + 1298136, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l18 & -4294967296));
F323::run($l19, ($l19) ? ((($l16 === 0)) ? $l5 : 0) : $l5, $l16);
__storeI6432(0 + 1298136, $l18);
$t47 = __loadI32($l0 + 3200);
$l20 = $t47;
__storeI64($l0 + 3200, 0);
$t48 = __loadI64($l0 + 3208);
$l5 = $t48;
__storeI64($l0 + 3208, 0);
$t49 = __loadI64($l0 + 3216);
$l11 = $t49;
__storeI64($l0 + 3216, 0);
__storeI64($l3 + 544, 0);
__storeI64($l3 + 552, 0);
__storeI64($l3 + 560, 0);
$l17 = ($l0 + 3200) & 0xFFFFFFFF;
$l9 = ($l3 + 472) & 0xFFFFFFFF;
$l10 = ((($l3 + 408) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t50 = ($l16 === $l5);
if ($t50) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 272) & 0xFFFFFFFF, ($l20 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
do {
$t51 = ($l11 !== 0);
if ($t51) { break 1; }
F490::run(($l3 + 272) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, 1);
__copy($__bloodpdfEngineM, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 272) & 0xFFFFFFFF, 136);
$l18 = $l4;
$l7 = $l6;
$t52 = __loadI32($l3 + 536);
$l19 = $t52;
$t53 = ($l19 === 0);
if ($t53) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l18 === 0);
if ($t54) { break 3; }
do {
$t55 = __loadI32($l7);
$t56 = ($t55 !== $l19);
if ($t56) { break 1; }
$t57 = __loadI328U((($l7 + 41) & 0xFFFFFFFF));
$t58 = $t57;
if ($t58) { break 5; }
} while (false);
$l18 = __add64($l18, -1);
$l7 = ($l7 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t59 = ($l8 === 0);
if ($t59) { break 1; }
F85::run($l6);
} while (false);
$t60 = __loadI64(0 + 1298136);
$l18 = $t60;
$l16 = $l18 & 4294967295;
__storeI64(0 + 1298136, ((($l16 === 4294967295)) ? 4294967295 : (__add64($l16, 1))) | ($l18 & -4294967296));
F323::run($l20, ($l20) ? ((($l11 === 0)) ? $l5 : 0) : $l5, $l11);
__storeI6432(0 + 1298136, $l18);
$t61 = __loadI64($l3 + 560);
$l16 = $t61;
$t62 = __loadI64($l3 + 552);
$l5 = $t62;
$l18 = $l5;
$t63 = __loadI32($l3 + 544);
$l19 = $t63;
$l7 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l18 === 0);
if ($t64) { break 4; }
__copy($__bloodpdfEngineM, $l3, $l7, 136);
F488::run($l17, $l3);
$l18 = __add64($l18, -1);
$l7 = ($l7 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F488::run(($l3 + 544) & 0xFFFFFFFF, ($l3 + 272) & 0xFFFFFFFF);
continue 5;
} while (false);
$t65 = __loadI64($l7 + 32);
__storeI64($l3 + 264, $t65);
$t66 = __loadI64($l7 + 24);
__storeI64($l3 + 256, $t66);
$t67 = __loadI64($l7 + 16);
__storeI64($l3 + 248, $t67);
$t68 = __loadI64($l7 + 8);
__storeI64($l3 + 240, $t68);
$t69 = __loadI328U((($l7 + 40) & 0xFFFFFFFF));
$l19 = $t69;
$t70 = __loadI32($l3 + 528);
$l7 = $t70;
$t71 = __loadI328U($l3 + 540);
$t72 = $t71;
if ($t72) { break 2; }
$t73 = __loadI32($l2);
$t74 = __loadI64($l2 + 8);
$l18 = $t74;
$t75 = __loadI328U($l3 + 541);
$t76 = __loadF64($l3 + 496);
$t77 = __loadF64($l3 + 504);
$t78 = __loadF64($l3 + 512);
$t79 = __loadF64($l3 + 520);
F1065::run(($l3 + 136) & 0xFFFFFFFF, $l0, $l1, $l7, ($l3 + 240) & 0xFFFFFFFF, $l10, (($l18 === 0)) ? 1298368 : $t73, $l18, $l19, $t75, $t76, $t77, $t78, $t79);
break 3;
} while (false);
$t80 = __loadI64(0 + 1298136);
$l18 = $t80;
$l4 = $l18 & 4294967295;
__storeI64(0 + 1298136, ((($l4 === 4294967295)) ? 4294967295 : (__add64($l4, 1))) | ($l18 & -4294967296));
F323::run($l19, ($l19) ? ((($l16 === 0)) ? $l5 : 0) : $l5, $l16);
__storeI6432(0 + 1298136, $l18);
break 9;
} while (false);
$t81 = __loadI64($l0 + 1624);
$t82 = !__ltu64($l7, $t81);
if ($t82) { break 3; }
$t83 = __loadI32($l3 + 532);
$t84 = __loadI32($l0 + 1616);
$t85 = __loadI32((((($t84 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t86 = __loadI328U($l3 + 541);
$t87 = __loadF64($l3 + 496);
$t88 = __loadF64($l3 + 504);
$t89 = __loadF64($l3 + 512);
$t90 = __loadF64($l3 + 520);
F1064::run(($l3 + 136) & 0xFFFFFFFF, $l0, $l1, $t83, $t85, $l9, ($l3 + 240) & 0xFFFFFFFF, $l10, $l19, $t86, $t87, $t88, $t89, $t90);
} while (false);
F173::run(($l3 + 408) & 0xFFFFFFFF);
F114::run($l2, ($l3 + 136) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F48::run(285795719, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(285795719, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F488::run(($l3 + 1112) & 0xFFFFFFFF, ($l3 + 840) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI64($l0 + 3256, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 1136) & 0xFFFFFFFF;
}
}
