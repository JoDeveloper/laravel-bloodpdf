<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1744 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
do {
$t0 = ($l6 >= 65);
if ($t0) { break 1; }
F65::run(($l7 + 80) & 0xFFFFFFFF, $l0);
$t1 = __loadI64($l7 + 96);
$l9 = $t1;
__storeI64($l7 + 264, $l9);
$t2 = __loadI64($l7 + 88);
$l10 = $t2;
__storeI64($l7 + 256, $l10);
$t3 = __loadI64($l7 + 80);
__storeI64($l7 + 248, $t3);
do {
$t4 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10) !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l9 < 1);
if ($t5) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$l8 = $l4 ^ 1;
break 2;
} while (false);
F880::run(($l7 + 224) & 0xFFFFFFFF, ($l7 + 248) & 0xFFFFFFFF);
$t6 = __loadI32($l7 + 224);
$l11 = $t6;
do {
$t7 = __loadI64($l7 + 232);
$l10 = $t7;
$t8 = ($l10 !== 0);
if ($t8) { break 1; }
$t9 = __loadI64($l7 + 240);
F347::run($l11, 0, $t9);
do {
$t10 = __loadI64($l7 + 264);
$t11 = ($t10 < 1);
if ($t11) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$l8 = $l4 ^ 1;
break 2;
} while (false);
do {
$t12 = F1745::run($l11, $l10, 1227160, 1, $l1, $l2, $l3, $l4, $l5, $l6);
$l8 = $t12 & 255;
$t13 = ($l8 === 2);
if ($t13) { break 1; }
$t14 = __loadI64($l7 + 240);
F347::run($l11, $l10, $t14);
$t15 = __loadI64($l7 + 264);
$t16 = ($t15 < 1);
if ($t16) { break 2; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t17 = F1745::run($l11, $l10, 1227040, 0, $l1, $l2, $l3, $l4, $l5, $l6);
$l8 = $t17 & 255;
$t18 = ($l8 === 2);
if ($t18) { break 1; }
$t19 = __loadI64($l7 + 240);
F347::run($l11, $l10, $t19);
$t20 = __loadI64($l7 + 264);
$t21 = ($t20 < 1);
if ($t21) { break 2; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
$t22 = F302::run($l11, 1226944);
$l8 = $t22;
do {
$t23 = ($l10 === 1);
if ($t23) { break 1; }
$t24 = (($l8 & 1) === 0);
if ($t24) { break 1; }
do {
$t25 = __loadI64($l7 + 264);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 216, 0);
__storeI64($l7 + 208, 0);
__storeI64($l7 + 200, 0);
$l8 = ($l11 + 24) & 0xFFFFFFFF;
$l9 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l10 === $l9);
if ($t27) { break 2; }
do {
$t28 = !__ltu64(1, $l9);
if ($t28) { break 1; }
F99::run(($l7 + 200) & 0xFFFFFFFF, 32);
} while (false);
$t29 = __loadI32($l8);
$t30 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l12 = $t30;
$l0 = (int)(($l12 < -6917529027641081856));
$t31 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
F98::run(($l7 + 200) & 0xFFFFFFFF, ($l0) ? $l8 : $t29, ($l0) ? ((__shru64($l12, 56)) & 31) : $t31);
$l9 = __add64($l9, 1);
$l8 = ($l8 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t32 = __loadI64($l7 + 240);
F347::run($l11, $l10, $t32);
$t33 = __loadI32($l7 + 200);
$l8 = $t33;
$t34 = __loadI64($l7 + 208);
$l9 = $t34;
F642::run(($l7 + 8) & 0xFFFFFFFF, (($l9 === 0)) ? 1298624 : $l8, $l9);
$t35 = __loadI64($l7 + 24);
$l9 = $t35;
__storeI64($l7 + 144, $l9);
$t36 = __loadI64($l7 + 16);
__storeI64($l7 + 136, $t36);
$t37 = __loadI64($l7 + 8);
__storeI64($l7 + 128, $t37);
do {
$t38 = __loadI64($l7 + 216);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
F85::run($l8);
} while (false);
$t40 = F1744::run(($l7 + 128) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF);
$l8 = $t40;
do {
$t41 = ($l9 < 1);
if ($t41) { break 1; }
F64::run(($l7 + 128) & 0xFFFFFFFF);
} while (false);
$l8 = $l8 ^ 1;
break 2;
} while (false);
$t42 = __loadI64($l7 + 240);
F347::run($l11, $l10, $t42);
do {
$t43 = F66::run(($l7 + 248) & 0xFFFFFFFF, 1235704);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
$t45 = F832::run(($l7 + 248) & 0xFFFFFFFF, 1244304);
$t46 = (($t45 & 1) === 0);
if ($t46) { break 1; }
$t47 = __loadI64($l7 + 264);
$l9 = $t47;
$t48 = __loadI64($l7 + 256);
$l9 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t48;
$l10 = __add64($l9, -1);
$t49 = __ltu64($l9, $l10);
if ($t49) { break 3; }
F67::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 248) & 0xFFFFFFFF, 1, $l10);
$t50 = __loadI64($l7 + 72);
$l9 = $t50;
__storeI64($l7 + 120, $l9);
$t51 = __loadI64($l7 + 64);
__storeI64($l7 + 112, $t51);
$t52 = __loadI64($l7 + 56);
__storeI64($l7 + 104, $t52);
F65::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 104) & 0xFFFFFFFF);
$t53 = __loadI64($l7 + 48);
__storeI64($l7 + 192, $t53);
$t54 = __loadI64($l7 + 40);
__storeI64($l7 + 184, $t54);
$t55 = __loadI64($l7 + 32);
__storeI64($l7 + 176, $t55);
do {
$t56 = ($l9 < 1);
if ($t56) { break 1; }
F64::run(($l7 + 104) & 0xFFFFFFFF);
} while (false);
F880::run(($l7 + 152) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF);
do {
do {
do {
$t57 = F66::run(($l7 + 176) & 0xFFFFFFFF, 1235704);
$t58 = (($t57 & 1) === 0);
if ($t58) { break 1; }
$t59 = __loadI64($l7 + 160);
$l10 = $t59;
$t60 = __loadI32($l7 + 152);
$l0 = $t60;
break 2;
} while (false);
$t61 = __loadI32($l7 + 152);
$l0 = $t61;
$t62 = __loadI64($l7 + 160);
$l10 = $t62;
$t63 = ($l10 === 0);
if ($t63) { break 2; }
$t64 = F302::run($l0, 1226944);
$t65 = (($t64 & 1) === 0);
if ($t65) { break 2; }
} while (false);
$t66 = __loadI64($l7 + 168);
F347::run($l0, $l10, $t66);
do {
$t67 = __loadI64($l7 + 264);
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$t69 = F1744::run(($l7 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF);
$l8 = $t69;
$t70 = __loadI64($l7 + 192);
$t71 = ($t70 < 1);
if ($t71) { break 3; }
F64::run(($l7 + 176) & 0xFFFFFFFF);
break 3;
} while (false);
$l9 = -1;
$t72 = __loadI64($l7 + 168);
$l12 = $t72;
$l8 = $l0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, 1);
$t73 = ($l10 === $l9);
if ($t73) { break 2; }
do {
$t74 = F302::run($l8, 1227040);
$t75 = $t74 & 1;
if ($t75) { break 1; }
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$t76 = F302::run(($l8 + 4294967272) & 0xFFFFFFFF, 1227160);
$t77 = (($t76 & 1) === 0);
if ($t77) { continue 2; }
} while (false);
break;
}
F347::run($l0, $l10, $l12);
do {
$t78 = __loadI64($l7 + 264);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$t80 = F1744::run(($l7 + 176) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l6 + 1) & 0xFFFFFFFF);
$l8 = $t80;
$t81 = __loadI64($l7 + 192);
$t82 = ($t81 < 1);
if ($t82) { break 3; }
F64::run(($l7 + 176) & 0xFFFFFFFF);
break 3;
} while (false);
F347::run($l0, $l10, $l12);
do {
$t83 = __loadI64($l7 + 192);
$t84 = ($t83 < 1);
if ($t84) { break 1; }
F64::run(($l7 + 176) & 0xFFFFFFFF);
} while (false);
$t85 = F1746::run(($l7 + 248) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
$l8 = $t85;
$t86 = __loadI64($l7 + 264);
$t87 = ($t86 < 1);
if ($t87) { break 2; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
$t88 = F1746::run(($l7 + 248) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
$l8 = $t88;
$t89 = __loadI64($l7 + 264);
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F64::run(($l7 + 248) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 272) & 0xFFFFFFFF;
$s0 = $l8;
return $s0;
} while (false);
F45::run(1100380806, 125);
throw new \RuntimeException('wasm trap: unreachable');
}
}
