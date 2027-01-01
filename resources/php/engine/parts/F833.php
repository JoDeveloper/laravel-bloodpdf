<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F833 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 112) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 128);
$l3 = $t0;
__storeI64($l2 + 504, $l3);
$t1 = __loadI64($l2 + 120);
$l4 = $t1;
__storeI64($l2 + 496, $l4);
$t2 = __loadI64($l2 + 112);
__storeI64($l2 + 488, $t2);
do {
do {
$t3 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4) !== 0);
if ($t3) { break 1; }
$l1 = 0;
$t4 = ($l3 < 1);
if ($t4) { break 2; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
break 2;
} while (false);
F831::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
$t5 = __loadI64($l2 + 104);
$l3 = $t5;
__storeI64($l2 + 480, $l3);
$t6 = __loadI64($l2 + 96);
$l4 = $t6;
__storeI64($l2 + 472, $l4);
$t7 = __loadI32($l2 + 92);
__storeI32($l2 + 468, $t7);
$t8 = __loadI32($l2 + 88);
$l1 = $t8;
__storeI32($l2 + 464, $l1);
do {
$t9 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4) !== 4);
if ($t9) { break 1; }
$t10 = __loadI32(((($l3 < -6917529027641081856)) ? (($l2 + 464) & 0xFFFFFFFF) : $l1));
$t11 = ($t10 !== 1701736302);
if ($t11) { break 1; }
do {
$t12 = ($l3 < 1);
if ($t12) { break 1; }
F64::run(($l2 + 464) & 0xFFFFFFFF);
} while (false);
do {
$t13 = __loadI64($l2 + 504);
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
$l1 = 1;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t15 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1244280);
$t16 = $t15 & 1;
if ($t16) { break 1; }
$t17 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235344);
$t18 = $t17 & 1;
if ($t18) { break 1; }
$t19 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235248);
$t20 = $t19 & 1;
if ($t20) { break 1; }
$t21 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235824);
$t22 = $t21 & 1;
if ($t22) { break 1; }
$t23 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235176);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$t25 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235536);
$t26 = $t25 & 1;
if ($t26) { break 1; }
$t27 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235728);
$t28 = $t27 & 1;
if ($t28) { break 1; }
$t29 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235488);
$t30 = $t29 & 1;
if ($t30) { break 1; }
$t31 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235440);
$t32 = $t31 & 1;
if ($t32) { break 1; }
$t33 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235776);
$t34 = $t33 & 1;
if ($t34) { break 1; }
$t35 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235152);
$t36 = (($t35 & 1) === 0);
if ($t36) { break 2; }
} while (false);
$t37 = F832::run(($l2 + 464) & 0xFFFFFFFF, 1244304);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 2; }
$t39 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1244280);
$l1 = $t39;
do {
$t40 = ($l3 < 1);
if ($t40) { break 1; }
F64::run(($l2 + 464) & 0xFFFFFFFF);
} while (false);
do {
do {
$t41 = (($l1 & 1) === 0);
if ($t41) { break 1; }
$t42 = __loadI64($l2 + 504);
$l3 = $t42;
$t43 = __loadI64($l2 + 496);
$l3 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t43;
$l4 = __add64($l3, -1);
$t44 = __ltu64($l3, $l4);
if ($t44) { break 5; }
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF, 5, $l4);
$t45 = __loadI64($l2 + 24);
$l3 = $t45;
$t46 = __loadI64($l2 + 16);
$l4 = $t46;
$t47 = __loadI32($l2 + 12);
$l1 = $t47;
$t48 = __loadI32($l2 + 8);
$l5 = $t48;
$t49 = __loadI64($l2 + 504);
$t50 = ($t49 < 1);
if ($t50) { break 2; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
break 2;
} while (false);
$t51 = __loadI64($l2 + 504);
$l3 = $t51;
$t52 = __loadI64($l2 + 496);
$l4 = $t52;
$t53 = __loadI32($l2 + 492);
$l1 = $t53;
$t54 = __loadI32($l2 + 488);
$l5 = $t54;
} while (false);
__storeI64($l2 + 320, $l3);
__storeI64($l2 + 312, $l4);
__storeI32($l2 + 308, $l1);
__storeI32($l2 + 304, $l5);
$l1 = 0;
__storeI328($l2 + 280, 0);
__storeI328($l2 + 192, 0);
__fill($__bloodpdfEngineM, ($l2 + 328) & 0xFFFFFFFF, 0, 40);
__storeI64($l2 + 408, 0);
__storeI64($l2 + 400, 4618441417868443648);
__storeI64($l2 + 392, 4636737291354636288);
__storeI64($l2 + 384, 4636737291354636288);
__storeI64($l2 + 376, 4622945017495814144);
__storeI64($l2 + 368, 4622945017495814144);
__storeI64($l2 + 416, 0);
__storeI64($l2 + 440, 0);
__storeI64($l2 + 432, 4624971637328130867);
__storeI64($l2 + 424, 4624971637328130867);
__storeI64($l2 + 448, 0);
__storeI64($l2 + 453, 0);
F922::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF);
do {
$t55 = __loadI328U($l2 + 160);
$t56 = ($t55 !== 1);
if ($t56) { break 1; }
$t57 = __loadI328U($l2 + 184);
$l5 = $t57;
$t58 = __loadF64($l2 + 176);
$l6 = $t58;
$t59 = __loadF64($l2 + 168);
$l7 = $t59;
F1708::run(($l2 + 192) & 0xFFFFFFFF);
$t60 = __loadI64($l2 + 320);
$l3 = $t60;
$t61 = __loadI64($l2 + 312);
$l4 = $t61;
$t62 = __loadI64($l2 + 360);
$l8 = $t62;
F923::run(($l2 + 192) & 0xFFFFFFFF);
$t63 = ($l8 !== ((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4));
if ($t63) { break 7; }
do {
$t64 = (($l5 & 1) === 0);
if ($t64) { break 1; }
__storeI328($l0 + 16, 0);
__storeF64($l0 + 8, $l7);
$l1 = 1;
break 8;
} while (false);
$t65 = ($l7 != (0.0));
if ($t65) { break 7; }
$l1 = 1;
__storeI328($l0 + 16, 1);
__storeF64($l0 + 8, $l6);
break 7;
} while (false);
F923::run(($l2 + 192) & 0xFFFFFFFF);
break 6;
} while (false);
$t66 = ($l3 < 1);
if ($t66) { break 4; }
break 3;
} while (false);
$t67 = ($l3 >= 1);
if ($t67) { break 2; }
break 3;
} while (false);
F45::run(1997463110, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l2 + 464) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t68 = F832::run(($l2 + 488) & 0xFFFFFFFF, 1246560);
$t69 = (($t68 & 1) === 0);
if ($t69) { break 1; }
$t70 = __loadI64($l2 + 504);
$l3 = $t70;
$t71 = __loadI64($l2 + 496);
$l3 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t71;
$l4 = __add64($l3, -1);
$t72 = __ltu64($l3, $l4);
if ($t72) { break 2; }
F67::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF, 0, $l4);
$t73 = __loadI64($l2 + 64);
$l3 = $t73;
__storeI64($l2 + 152, $l3);
$t74 = __loadI64($l2 + 56);
__storeI64($l2 + 144, $t74);
$t75 = __loadI64($l2 + 48);
__storeI64($l2 + 136, $t75);
do {
$t76 = __loadI64($l2 + 504);
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
F834::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
$t78 = __loadI64($l2 + 40);
$l8 = $t78;
$t79 = __loadI64($l2 + 32);
$l4 = $t79;
do {
$t80 = ($l3 < 1);
if ($t80) { break 1; }
F64::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$t81 = ($l4 !== 1);
if ($t81) { break 3; }
$l1 = 1;
__storeI328($l0 + 16, 1);
__storeI64($l0 + 8, $l8);
break 4;
} while (false);
F834::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
$t82 = __loadI64($l2 + 80);
$l4 = $t82;
$t83 = __loadI64($l2 + 72);
$l3 = $t83;
do {
$t84 = __loadI64($l2 + 504);
$t85 = ($t84 < 1);
if ($t85) { break 1; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
$t86 = ($l3 !== 1);
if ($t86) { break 2; }
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, $l4);
$l1 = 1;
break 3;
} while (false);
F45::run(1997463110, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 512) & 0xFFFFFFFF;
}
}
