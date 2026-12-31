<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1088 {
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
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F59::run(($l5 + 80) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l5 + 96);
$l6 = $t0;
__storeI64($l5 + 248, $l6);
$t1 = __loadI64($l5 + 88);
__storeI64($l5 + 240, $t1);
$t2 = __loadI64($l5 + 80);
__storeI64($l5 + 232, $t2);
F60::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
$t3 = __loadI64($l5 + 72);
$l7 = $t3;
__storeI64($l5 + 120, $l7);
$t4 = __loadI64($l5 + 64);
$l8 = $t4;
__storeI64($l5 + 112, $l8);
$t5 = __loadI32($l5 + 60);
__storeI32($l5 + 108, $t5);
$t6 = __loadI32($l5 + 56);
$l9 = $t6;
__storeI32($l5 + 104, $l9);
$l1 = 0;
do {
$l10 = (int)(($l7 < -6917529027641081856));
$t7 = ((($l10) ? ((__shru64($l7, 56)) & 31) : $l8) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l10) ? (($l5 + 104) & 0xFFFFFFFF) : $l9));
$l1 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l7 < 1);
if ($t9) { break 1; }
F61::run(($l5 + 104) & 0xFFFFFFFF);
$t10 = __loadI64($l5 + 248);
$l6 = $t10;
} while (false);
do {
do {
do {
$t11 = $l1;
if ($t11) { break 1; }
$t12 = __loadI64($l5 + 240);
$t13 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t12) !== 0);
if ($t13) { break 2; }
} while (false);
do {
$t14 = ($l6 < 1);
if ($t14) { break 1; }
F61::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F687::run(($l5 + 208) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 44);
do {
$t15 = __loadI64($l5 + 248);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F61::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
$l12 = 0;
$t17 = __loadI64($l5 + 224);
$l13 = $t17;
$t18 = __loadI64($l5 + 216);
$l14 = $t18;
$t19 = __loadI32($l5 + 208);
$l15 = $t19;
$l16 = $l4 & 1;
$l17 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t20 = ($l12 === $l14);
if ($t20) { break 1; }
F64::run(($l5 + 184) & 0xFFFFFFFF, ($l15 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l12 = __add64($l12, 1);
$l19 = 0;
$l7 = 0;
$t21 = __loadI64($l5 + 200);
$l20 = $t21;
$t22 = __loadI64($l5 + 192);
$l21 = $t22;
$t23 = __loadI32($l5 + 184);
$l22 = $t23;
$l23 = 0;
$l24 = $l2;
$l25 = 0;
$l26 = 0;
$l27 = 0;
break 2;
} while (false);
F69::run($l15, $l14, $l13);
__storeI64($l0 + 16, $l18);
__storeI64($l0 + 8, $l17);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
break 3;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l7;
$l1 = ($l22 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t24 = ($l21 === $l6);
if ($t24) { break 1; }
F60::run(($l5 + 32) & 0xFFFFFFFF, $l1);
$t25 = __loadI64($l5 + 48);
$l7 = $t25;
__storeI64($l5 + 176, $l7);
$t26 = __loadI64($l5 + 40);
$l8 = $t26;
__storeI64($l5 + 168, $l8);
$t27 = __loadI32($l5 + 36);
__storeI32($l5 + 164, $t27);
$t28 = __loadI32($l5 + 32);
$l10 = $t28;
__storeI32($l5 + 160, $l10);
$l9 = 0;
do {
$l28 = (int)(($l7 < -6917529027641081856));
$t29 = ((($l28) ? ((__shru64($l7, 56)) & 31) : $l8) !== 5);
if ($t29) { break 1; }
$t30 = F20::run(($l28) ? (($l5 + 160) & 0xFFFFFFFF) : $l10, 264791, 5);
$l9 = (int)(($t30 === 0));
} while (false);
do {
$t31 = ($l7 < 1);
if ($t31) { break 1; }
F61::run(($l5 + 160) & 0xFFFFFFFF);
} while (false);
$l7 = __add64($l6, 1);
$t32 = ($l9 === 0);
if ($t32) { break 2; }
$l23 = 1;
continue 8;
} while (false);
F69::run($l22, $l21, $l20);
$t33 = ($l16 === 0);
if ($t33) { break 3; }
$t34 = ((($l23 | ((int)(__ltu64(3, $l26)))) & 1) === 0);
if ($t34) { break 3; }
do {
$t35 = ($l27 === 0);
if ($t35) { break 1; }
F70::run($l25);
} while (false);
F69::run($l15, $l14, $l13);
do {
$t36 = ($l18 === 0);
if ($t36) { break 1; }
F70::run($l11);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 9;
} while (false);
F82::run(($l5 + 128) & 0xFFFFFFFF, $l1, $l3);
do {
do {
do {
$t37 = __loadI328U($l5 + 128);
$t38 = ($t37 !== 1);
if ($t38) { break 1; }
do {
$t39 = __loadI328U($l5 + 152);
$t40 = (($t39 & 255) !== 1);
if ($t40) { break 1; }
$t41 = __loadF64($l5 + 136);
$l29 = $t41;
do {
$t42 = __ltu64($l26, $l27);
if ($t42) { break 1; }
$t43 = ($l26 === -1);
if ($t43) { break 8; }
F68::run(($l5 + 16) & 0xFFFFFFFF, $l25, $l26, $l27, 8, 2422920717);
$t44 = __loadI32($l5 + 16);
$l25 = $t44;
$t45 = __loadI64($l5 + 24);
$l27 = $t45;
} while (false);
__storeF64((($l25 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l29);
$l26 = __add64($l26, 1);
continue 10;
} while (false);
$t46 = ($l16 === 0);
if ($t46) { break 2; }
F69::run($l22, $l21, $l20);
do {
$t47 = ($l27 === 0);
if ($t47) { break 1; }
F70::run($l25);
} while (false);
F69::run($l15, $l14, $l13);
do {
$t48 = ($l18 === 0);
if ($t48) { break 1; }
F70::run($l11);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 11;
} while (false);
$t49 = F67::run($l1, $l2);
$l8 = $t49;
$t50 = (($l8 & 255) === 1);
if ($t50) { break 7; }
$t51 = $l16;
if ($t51) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F69::run($l22, $l21, $l20);
do {
$t52 = ($l27 === 0);
if ($t52) { break 1; }
F70::run($l25);
} while (false);
F69::run($l15, $l14, $l13);
do {
$t53 = ($l18 === 0);
if ($t53) { break 1; }
F70::run($l11);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 7;
} while (false);
do {
do {
do {
$t54 = __ltu64($l26, 2);
if ($t54) { break 1; }
$l29 = 0.0;
$t55 = ($l26 !== 2);
if ($t55) { break 2; }
$l30 = 0.0;
break 3;
} while (false);
$t56 = ($l27 === 0);
if ($t56) { continue 7; }
F70::run($l25);
continue 7;
} while (false);
$t57 = __loadF64((($l25 + 16) & 0xFFFFFFFF));
$l30 = $t57;
$t58 = __ltu64($l26, 4);
if ($t58) { break 1; }
$t59 = __loadF64((($l25 + 24) & 0xFFFFFFFF));
$l29 = $t59;
} while (false);
$t60 = __loadF64((($l25 + 8) & 0xFFFFFFFF));
$l31 = $t60;
$t61 = __loadF64($l25);
$l32 = $t61;
do {
$t62 = ($l27 === 0);
if ($t62) { break 1; }
F70::run($l25);
} while (false);
do {
$t63 = __ltu64($l17, $l18);
if ($t63) { break 1; }
$t64 = ($l17 === -1);
if ($t64) { break 3; }
F68::run($l5, $l11, $l17, $l18, 40, 2422920717);
$t65 = __loadI32($l5);
$l11 = $t65;
$t66 = __loadI64($l5 + 8);
$l18 = $t66;
} while (false);
$l1 = ($l11 + (__mul32((($l17 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI328($l1 + 36, $l23 & 1);
__storeI32($l1 + 32, $l24);
__storeF64($l1 + 24, $l29);
__storeF64($l1 + 16, $l30);
__storeF64($l1 + 8, $l31);
__storeF64($l1, $l32);
$l17 = __add64($l17, 1);
continue 5;
} while (false);
F44::run(1211460358, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1211460358, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l19 & 1;
$l24 = ((__shru64($l8, 8)) & 0xFFFFFFFF);
$l19 = $l4;
$t67 = ($l1 === 0);
if ($t67) { continue 1; }
break;
}
break;
}
F69::run($l22, $l21, $l20);
do {
$t68 = ($l27 === 0);
if ($t68) { break 1; }
F70::run($l25);
} while (false);
F69::run($l15, $l14, $l13);
do {
$t69 = ($l18 === 0);
if ($t69) { break 1; }
F70::run($l11);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 256) & 0xFFFFFFFF;
}
}
