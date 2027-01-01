<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1429 {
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
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 0);
$t0 = __loadI32($l1 + 168);
$l5 = $t0;
$t1 = __loadI64($l1 + 176);
$l6 = $t1;
$t2 = F1576::run((($l6 === 0)) ? 1298368 : $l5, $l6);
$l7 = $t2;
do {
do {
do {
do {
do {
do {
do {
$t3 = (($l2 & 1) === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l1 + 152);
$l8 = $t4;
F1560::run(($l4 + 56) & 0xFFFFFFFF, $l1, $l8);
$t5 = __loadI64($l4 + 80);
$l9 = $t5;
$t6 = __loadI64($l4 + 72);
$l10 = $t6;
$t7 = __loadI32($l4 + 64);
$l11 = $t7;
$t8 = __loadI328U($l4 + 56);
$l2 = $t8;
do {
do {
do {
$t9 = __loadI328U($l1 + 300);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = __loadI64((($l1 + 200) & 0xFFFFFFFF));
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l12 = 1;
break 2;
} while (false);
$t13 = $l3 & 1;
if ($t13) { break 2; }
$t14 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$t15 = ($t14 === 0);
if ($t15) { break 2; }
$l12 = 0;
} while (false);
$l13 = 0.0;
do {
$l14 = $l2 & 1;
$t16 = ($l14 === 0);
if ($t16) { break 1; }
$t17 = __loadF64($l1 + 248);
$t18 = __loadF64($l1 + 232);
$l13 = __fdiv(($t17 * (1000.0)), $t18);
} while (false);
$l15 = 0;
$l16 = 0;
$l17 = $l3 & 1;
$l18 = 0;
$l3 = 0;
$l7 = 0;
$l2 = 0;
$l19 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t19 = ($l8 === $l16);
if ($t19) { break 1; }
do {
$t20 = $l17;
if ($t20) { break 1; }
$t21 = __loadI64($l1 + 8);
$t22 = __ltu64($l16, $t21);
if ($t22) { break 3; }
} while (false);
$l20 = 0;
$t23 = $l15 & 1;
if ($t23) { break 3; }
$l15 = 0;
break 4;
} while (false);
do {
$t24 = ($l9 === 0);
if ($t24) { break 1; }
F85::run($l11);
} while (false);
do {
$t25 = (($l2 & 1) === 0);
if ($t25) { break 1; }
F98::run($l0, 1094900, 5);
} while (false);
do {
$t26 = (($l15 & 1) === 0);
if ($t26) { break 1; }
F98::run($l0, 1094012, 5);
} while (false);
$t27 = (((int)(((\abs($l19)) > (0.001)))) === 0);
if ($t27) { break 7; }
F98::run($l0, 1093948, 5);
break 7;
} while (false);
$t28 = __loadI32($l1);
$t29 = __loadI328U((($t28 + $l7) & 0xFFFFFFFF));
$l20 = $t29;
$t30 = (($l15 & 1) === $l20);
if ($t30) { break 2; }
} while (false);
do {
$t31 = (($l2 & 1) === 0);
if ($t31) { break 1; }
F98::run($l0, 1094900, 5);
} while (false);
F98::run($l0, ($l20) ? 1093991 : 1094012, 5);
$l2 = 0;
$l15 = $l20;
} while (false);
$l21 = 0.0;
do {
$t32 = ($l12 === 0);
if ($t32) { break 1; }
$t33 = __loadI64($l1 + 200);
$t34 = !__ltu64($l16, $t33);
if ($t34) { break 1; }
$t35 = __loadF64($l1 + 232);
$t36 = __loadI32($l1 + 192);
$t37 = __loadF32((($t36 + $l18) & 0xFFFFFFFF));
$l21 = __fdiv(($t35 * $t37), (1000.0));
} while (false);
do {
do {
do {
do {
$t38 = (((int)(((\abs(($l21 - $l19))) > (0.001)))) === 0);
if ($t38) { break 1; }
do {
$t39 = (($l2 & 1) === 0);
if ($t39) { break 1; }
F98::run($l0, 1094900, 5);
} while (false);
F668::run($l0, $l21);
F98::run($l0, 1093949, 4);
$l19 = $l21;
break 2;
} while (false);
$t40 = $l2 & 1;
if ($t40) { break 2; }
} while (false);
F98::run($l0, 1068325, 2);
break 2;
} while (false);
F99::run($l0, 60);
} while (false);
$t41 = __loadI32($l1 + 144);
$t42 = __loadI3216U((($t41 + $l3) & 0xFFFFFFFF));
F1589::run($l0, $t42);
F99::run($l0, 62);
do {
$l22 = __add64($l16, 1);
$t43 = !__ltu64($l22, $l8);
if ($t43) { break 1; }
$l23 = 0.0;
$l21 = 0.0;
do {
$t44 = !__ltu64($l16, $l6);
if ($t44) { break 1; }
$t45 = __loadF64($l5);
$l21 = $t45;
} while (false);
do {
$t46 = ($l14 === 0);
if ($t46) { break 1; }
$t47 = !__ltu64($l16, $l10);
if ($t47) { break 7; }
$t48 = __loadI328U((($l11 + $l7) & 0xFFFFFFFF));
$l23 = ($t48) ? $l13 : (0.0);
} while (false);
$l21 = $l21 + $l23;
$t49 = (((int)(((\abs($l21)) > (0.001)))) === 0);
if ($t49) { break 1; }
F99::run($l0, 32);
F668::run($l0, -$l21);
F99::run($l0, 32);
} while (false);
$l18 = ($l18 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 2) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l2 = 1;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l16 = $l22;
continue 1;
}
} while (false);
do {
do {
do {
$t50 = $l7 & 1;
if ($t50) { break 1; }
$t51 = $l2 & 1;
if ($t51) { break 2; }
do {
$t52 = ($l9 === 0);
if ($t52) { break 1; }
F85::run($l11);
} while (false);
F99::run($l0, 60);
$t53 = __loadI32($l1 + 144);
F1586::run($l0, (($l8 === 0)) ? 1298368 : $t53, $l8);
F98::run($l0, 1094136, 5);
break 5;
} while (false);
$l23 = 0.0;
$t54 = (($l2 & 1) === 0);
if ($t54) { break 2; }
} while (false);
$t55 = __loadF64($l1 + 248);
$t56 = __loadF64($l1 + 232);
$l23 = __fdiv(($t55 * (1000.0)), $t56);
} while (false);
F98::run($l0, 1068325, 2);
$l24 = __add64($l8, -1);
$t57 = __ltu64($l8, $l24);
if ($t57) { break 4; }
$l25 = 0;
$l7 = $l2 & 1;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l25 & 0xFFFFFFFF);
$l3 = ($l11 + $l18) & 0xFFFFFFFF;
$l2 = ($l5 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l22;
$t58 = ($l24 === $l16);
if ($t58) { break 2; }
$l19 = 0.0;
$l21 = 0.0;
do {
$t59 = !__ltu64($l16, $l6);
if ($t59) { break 1; }
$t60 = __loadF64($l2);
$l21 = $t60;
} while (false);
do {
$t61 = ($l7 === 0);
if ($t61) { break 1; }
$t62 = !__ltu64($l16, $l10);
if ($t62) { break 9; }
$t63 = __loadI328U($l3);
$l19 = ($t63) ? $l23 : (0.0);
} while (false);
$l22 = __add64($l16, 1);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l21 = $l21 + $l19;
$t64 = (((int)(((\abs($l21)) > (0.001)))) === 0);
if ($t64) { continue 1; }
break;
}
$t65 = !__ltu64($l16, $l8);
if ($t65) { break 8; }
$t66 = __ltu64($l22, $l25);
if ($t66) { break 8; }
$t67 = __loadI32($l1 + 144);
F1586::run($l0, ($t67 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, __sub64($l22, $l25));
F98::run($l0, 1093531, 2);
F668::run($l0, -$l21);
F98::run($l0, 1068456, 2);
$l25 = $l22;
continue 2;
} while (false);
break;
}
do {
$t68 = ($l9 === 0);
if ($t68) { break 1; }
F85::run($l11);
} while (false);
$t69 = __ltu64($l8, $l25);
if ($t69) { break 7; }
$t70 = __loadI32($l1 + 144);
F1586::run($l0, (($l8 === 0)) ? 1298368 : (($t70 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), __sub64($l8, $l25));
F98::run($l0, 1094892, 6);
break 2;
} while (false);
do {
$t71 = $l7 & 1;
if ($t71) { break 1; }
F99::run($l0, 40);
$t72 = __loadI64($l1 + 136);
$l16 = $t72;
$t73 = __loadI64($l1 + 128);
$l5 = (int)(($l16 < -6917529027641081856));
$l8 = ($l5) ? ((__shru64($l16, 56)) & 31) : $t73;
$l16 = $l8;
$t74 = __loadI32($l1 + 120);
$l2 = ($l5) ? (($l1 + 120) & 0xFFFFFFFF) : $t74;
$l5 = $l2;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t75 = ($l16 === 0);
if ($t75) { break 2; }
do {
$t76 = __loadI328U($l5);
$l1 = $t76;
$t77 = (((($l1 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t77) { break 1; }
$l1 = $l1 & 255;
$t78 = ((($l1 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t78) { break 1; }
$l16 = __add64($l16, -1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t79 = ($l1 !== 92);
if ($t79) { continue 2; }
} while (false);
break;
}
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l8);
__storeI32($l4 + 88, $l2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = F658::run(($l4 + 88) & 0xFFFFFFFF);
$l5 = $t80;
$t81 = ($l5 === 1114112);
if ($t81) { break 3; }
F1591::run($l0, $l5);
continue 1;
}
} while (false);
F98::run($l0, $l2, $l8);
} while (false);
F99::run($l0, 41);
F98::run($l0, 1094137, 4);
break 2;
} while (false);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 24, 0);
$t82 = __loadI32($l1 + 120);
$t83 = __loadI64($l1 + 136);
$l16 = $t83;
$l2 = (int)(($l16 < -6917529027641081856));
__storeI32($l4 + 8, ($l2) ? (($l1 + 120) & 0xFFFFFFFF) : $t82);
$t84 = __loadI64($l1 + 128);
__storeI64($l4 + 16, ($l2) ? ((__shru64($l16, 56)) & 31) : $t84);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t85 = F658::run(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t85;
$t86 = ($l1 === 1114112);
if ($t86) { break 2; }
$t87 = F74::run(($l4 + 32) & 0xFFFFFFFF, 4, 1719449387);
__storeI32($t87, $l1);
continue 1;
}
} while (false);
F98::run($l0, 1089978, 2);
$l22 = 0;
$t88 = __loadI64($l4 + 40);
$l10 = $t88;
$l16 = $l10;
$t89 = __loadI32($l4 + 32);
$l2 = $t89;
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l22;
$t90 = ($l16 === 0);
if ($t90) { break 2; }
$t91 = __loadI32($l1);
F1591::run($l0, $t91);
do {
$l22 = __add64($l8, 1);
$t92 = !__ltu64($l22, $l10);
if ($t92) { break 1; }
$t93 = !__ltu64($l8, $l6);
if ($t93) { break 1; }
$t94 = __loadF64($l5);
$l21 = $t94;
$t95 = (((int)(((\abs($l21)) > (0.001)))) === 0);
if ($t95) { break 1; }
F98::run($l0, 1093928, 2);
F668::run($l0, -$l21);
F98::run($l0, 1089993, 2);
} while (false);
$l16 = __add64($l16, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t96 = __loadI64($l4 + 48);
$t97 = ($t96 === 0);
if ($t97) { break 1; }
F85::run($l2);
} while (false);
F98::run($l0, 1094899, 6);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(859724693, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(859724693, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(859724693, 283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(859724693, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(859724693, 325);
throw new \RuntimeException('wasm trap: unreachable');
}
}
