<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1046 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, 0);
__storeI64($l5 + 248, 0);
F65::run(($l5 + 48) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l5 + 64);
$l6 = $t0;
__storeI64($l5 + 240, $l6);
$t1 = __loadI64($l5 + 56);
__storeI64($l5 + 232, $t1);
$t2 = __loadI64($l5 + 48);
__storeI64($l5 + 224, $t2);
F829::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
$t3 = __loadI64($l5 + 40);
$l7 = $t3;
__storeI64($l5 + 88, $l7);
$t4 = __loadI64($l5 + 32);
$l8 = $t4;
__storeI64($l5 + 80, $l8);
$t5 = __loadI32($l5 + 28);
__storeI32($l5 + 76, $t5);
$t6 = __loadI32($l5 + 24);
$l9 = $t6;
__storeI32($l5 + 72, $l9);
$l1 = 0;
do {
$l10 = (int)(($l7 < -6917529027641081856));
$t7 = ((($l10) ? ((__shru64($l7, 56)) & 31) : $l8) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l10) ? (($l5 + 72) & 0xFFFFFFFF) : $l9));
$l1 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l7 < 1);
if ($t9) { break 1; }
F64::run(($l5 + 72) & 0xFFFFFFFF);
$t10 = __loadI64($l5 + 240);
$l6 = $t10;
} while (false);
do {
do {
do {
$t11 = $l1;
if ($t11) { break 1; }
$t12 = __loadI64($l5 + 232);
$t13 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t12) !== 0);
if ($t13) { break 2; }
} while (false);
do {
$t14 = ($l6 < 1);
if ($t14) { break 1; }
F64::run(($l5 + 224) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F970::run(($l5 + 200) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, 44);
do {
$t15 = __loadI64($l5 + 240);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l5 + 224) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
$t17 = __loadI64($l5 + 216);
$l12 = $t17;
$t18 = __loadI64($l5 + 208);
$l13 = $t18;
$t19 = __loadI32($l5 + 200);
$l14 = $t19;
$l15 = $l4 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t20 = ($l11 === $l13);
if ($t20) { break 1; }
F879::run(($l5 + 176) & 0xFFFFFFFF, ($l14 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l6 = 0;
__storeI64($l5 + 168, 0);
__storeI64($l5 + 160, 0);
__storeI64($l5 + 152, 0);
$l11 = __add64($l11, 1);
$l16 = 0;
$t21 = __loadI64($l5 + 192);
$l17 = $t21;
$t22 = __loadI64($l5 + 184);
$l18 = $t22;
$t23 = __loadI32($l5 + 176);
$l19 = $t23;
$l20 = 0;
$l21 = $l2;
break 2;
} while (false);
F347::run($l14, $l13, $l12);
$t24 = __loadI64($l5 + 264);
__storeI64($l0 + 16, $t24);
$t25 = __loadI64($l5 + 256);
__storeI64($l0 + 8, $t25);
$t26 = __loadI64($l5 + 248);
__storeI64($l0, $t26);
break 3;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l19 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t27 = ($l18 === $l6);
if ($t27) { break 1; }
F829::run($l5, $l1);
$t28 = __loadI64($l5 + 16);
$l7 = $t28;
__storeI64($l5 + 144, $l7);
$t29 = __loadI64($l5 + 8);
$l8 = $t29;
__storeI64($l5 + 136, $l8);
$t30 = __loadI32($l5 + 4);
__storeI32($l5 + 132, $t30);
$t31 = __loadI32($l5);
$l10 = $t31;
__storeI32($l5 + 128, $l10);
$l9 = 0;
do {
$l22 = (int)(($l7 < -6917529027641081856));
$t32 = ((($l22) ? ((__shru64($l7, 56)) & 31) : $l8) !== 5);
if ($t32) { break 1; }
$t33 = F21::run(($l22) ? (($l5 + 128) & 0xFFFFFFFF) : $l10, 1051855, 5);
$l9 = (int)(($t33 === 0));
} while (false);
do {
$t34 = ($l7 < 1);
if ($t34) { break 1; }
F64::run(($l5 + 128) & 0xFFFFFFFF);
} while (false);
$t35 = ($l9 === 0);
if ($t35) { break 2; }
$l6 = __add64($l6, 1);
$l20 = 1;
continue 6;
} while (false);
F347::run($l19, $l18, $l17);
$t36 = __loadI64($l5 + 160);
$l7 = $t36;
$t37 = ($l15 === 0);
if ($t37) { break 3; }
$t38 = ((($l20 | ((int)(__ltu64(3, $l7)))) & 1) === 0);
if ($t38) { break 3; }
do {
$t39 = __loadI64($l5 + 168);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$t41 = __loadI6432U($l5 + 152);
F85::run($t41);
} while (false);
F347::run($l14, $l13, $l12);
do {
$t42 = __loadI64($l5 + 264);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$t44 = __loadI6432U($l5 + 248);
F85::run($t44);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 7;
} while (false);
F834::run(($l5 + 96) & 0xFFFFFFFF, $l1, $l3);
do {
do {
do {
$t45 = __loadI328U($l5 + 96);
$t46 = ($t45 !== 1);
if ($t46) { break 1; }
do {
$t47 = __loadI328U($l5 + 120);
$t48 = ($t47 !== 1);
if ($t48) { break 1; }
$t49 = __loadF64($l5 + 104);
$l23 = $t49;
$t50 = F74::run(($l5 + 152) & 0xFFFFFFFF, 8, 2422920717);
__storeF64($t50, $l23);
break 3;
} while (false);
$t51 = ($l15 === 0);
if ($t51) { break 2; }
F347::run($l19, $l18, $l17);
do {
$t52 = __loadI64($l5 + 168);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
$t54 = __loadI6432U($l5 + 152);
F85::run($t54);
} while (false);
F347::run($l14, $l13, $l12);
do {
$t55 = __loadI64($l5 + 264);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
$t57 = __loadI6432U($l5 + 248);
F85::run($t57);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 9;
} while (false);
$t58 = F1044::run($l1, $l2);
$l7 = $t58;
$t59 = (($l7 & 255) === 1);
if ($t59) { break 5; }
$t60 = $l15;
if ($t60) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F347::run($l19, $l18, $l17);
do {
$t61 = __loadI64($l5 + 168);
$t62 = ($t61 === 0);
if ($t62) { break 1; }
$t63 = __loadI6432U($l5 + 152);
F85::run($t63);
} while (false);
F347::run($l14, $l13, $l12);
do {
$t64 = __loadI64($l5 + 264);
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$t66 = __loadI6432U($l5 + 248);
F85::run($t66);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 5;
} while (false);
do {
do {
do {
$t67 = __ltu64($l7, 2);
if ($t67) { break 1; }
$l23 = 0.0;
$t68 = __loadI32($l5 + 152);
$l1 = $t68;
$t69 = ($l7 !== 2);
if ($t69) { break 2; }
$l24 = 0.0;
break 3;
} while (false);
$t70 = __loadI64($l5 + 168);
$t71 = ($t70 === 0);
if ($t71) { continue 5; }
$t72 = __loadI6432U($l5 + 152);
F85::run($t72);
continue 5;
} while (false);
$t73 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l24 = $t73;
$t74 = __ltu64($l7, 4);
if ($t74) { break 1; }
$t75 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l23 = $t75;
} while (false);
$t76 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l25 = $t76;
$t77 = __loadF64($l1);
$l26 = $t77;
do {
$t78 = __loadI64($l5 + 168);
$t79 = ($t78 === 0);
if ($t79) { break 1; }
F85::run($l1);
} while (false);
$t80 = F74::run(($l5 + 248) & 0xFFFFFFFF, 40, 2422920717);
$l1 = $t80;
__storeI328($l1 + 36, $l20 & 1);
__storeI32($l1 + 32, $l21);
__storeF64($l1 + 24, $l23);
__storeF64($l1 + 16, $l24);
__storeF64($l1 + 8, $l25);
__storeF64($l1, $l26);
continue 3;
} while (false);
$l6 = __add64($l6, 1);
$l1 = $l16 & 1;
$l21 = ((__shru64($l7, 8)) & 0xFFFFFFFF);
$l16 = $l4;
$t81 = ($l1 === 0);
if ($t81) { continue 1; }
break;
}
break;
}
F347::run($l19, $l18, $l17);
do {
$t82 = __loadI64($l5 + 168);
$t83 = ($t82 === 0);
if ($t83) { break 1; }
$t84 = __loadI6432U($l5 + 152);
F85::run($t84);
} while (false);
F347::run($l14, $l13, $l12);
do {
$t85 = __loadI64($l5 + 264);
$t86 = ($t85 === 0);
if ($t86) { break 1; }
$t87 = __loadI6432U($l5 + 248);
F85::run($t87);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 272) & 0xFFFFFFFF;
}
}
