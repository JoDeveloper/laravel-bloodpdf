<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2721 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = $l2 & 255;
do {
do {
$t0 = __ltu64($l1, 10000000000000000);
if ($t0) { break 1; }
$l5 = __add64((__add64((((int)(__ltu64($l1, -8446744073709551616)))), (((int)(__ltu64($l1, 1000000000000000000)))))), (((int)(__ltu64($l1, 100000000000000000)))));
$l6 = __sub64(20, $l5);
$l7 = ($l5 & 0xFFFFFFFF);
$l8 = ((__divu64($l1, 10000000000000000)) & 0xFFFFFFFF);
break 2;
} while (false);
$l8 = 0;
$t1 = F2613::run($l1);
$l6 = $t1;
$l7 = 0;
} while (false);
F2722::run(($l3 + 24) & 0xFFFFFFFF, $l0, __add64($l6, $l4));
$t2 = __loadI64($l3 + 24);
$l9 = $t2;
do {
$t3 = __loadI64($l3 + 32);
$l10 = $t3;
$t4 = __loadI64($l0 + 8);
$l5 = $t4;
$t5 = !__ltu64($l10, $l5);
if ($t5) { break 1; }
__storeI64($l0 + 8, $l10);
$l5 = $l10;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = (($l2 & 255) === 0);
if ($t6) { break 1; }
$t7 = !__ltu64($l9, $l5);
if ($t7) { break 2; }
$t8 = __loadI32($l0);
$l2 = $t8;
do {
$t9 = __loadI64($l0 + 16);
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t11 = __loadI32($l3 + 56);
$l2 = $t11;
$t12 = __loadI64($l3 + 64);
$l5 = $t12;
$t13 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t13);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI328((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
} while (false);
$l9 = __add64($l9, $l4);
do {
$t14 = __ltu64(99999999, $l1);
if ($t14) { break 1; }
F2625::run(($l3 + 40) & 0xFFFFFFFF, ($l1 & 0xFFFFFFFF), $l6);
$t15 = __loadI64($l3 + 40);
$l1 = $t15;
do {
$t16 = ($l6 !== 8);
if ($t16) { break 1; }
$t17 = __ltu64($l5, 8);
if ($t17) { break 4; }
$t18 = __ltu64((__add64($l5, -8)), $l9);
if ($t18) { break 4; }
$t19 = __loadI32($l0);
$l2 = $t19;
do {
$t20 = __loadI64($l0 + 16);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t22 = __loadI32($l3 + 56);
$l2 = $t22;
$t23 = __loadI64($l3 + 64);
$l5 = $t23;
$t24 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t24);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
break 10;
} while (false);
$t25 = __loadI32($l0);
$l2 = $t25;
$t26 = __ltu64(3, $l6);
if ($t26) { break 7; }
do {
$t27 = __ltu64($l5, 2);
if ($t27) { break 1; }
$t28 = !__ltu64((__add64($l5, -2)), $l9);
if ($t28) { break 9; }
} while (false);
F48::run(1626211662, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = __ltu64($l1, 10000000000000000);
if ($t29) { break 5; }
$t30 = F2673::run($l8);
__storeI32($l3 + 56, $t30);
$l6 = __divu64($l1, 100000000);
$l2 = ((__add64((__mul64($l8, 4194967296)), $l6)) & 0xFFFFFFFF);
$l8 = __divu($l2, 10000);
$t31 = F2673::run($l8);
__storeI32($l3 + 60, $t31);
$t32 = F2673::run(((__mul32($l8, 4294957296)) + $l2) & 0xFFFFFFFF);
__storeI32($l3 + 64, $t32);
$l2 = ((__add64((__mul64($l6, 4194967296)), $l1)) & 0xFFFFFFFF);
$l8 = __divu($l2, 10000);
$t33 = F2673::run($l8);
__storeI32($l3 + 68, $t33);
$t34 = __loadI64((((($l3 + 56) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
$l1 = $t34;
$t35 = __loadI64($l3 + 64);
$l4 = $t35;
$t36 = F2673::run(((__mul32($l8, 4294957296)) + $l2) & 0xFFFFFFFF);
$l7 = $t36;
do {
do {
$t37 = __ltu64($l5, 8);
if ($t37) { break 1; }
$l6 = __add64($l5, -8);
$t38 = !__ltu64($l6, $l9);
if ($t38) { break 2; }
} while (false);
F48::run(1626211662, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = __loadI32($l0);
$l2 = $t39;
$l8 = 0;
do {
$t40 = __loadI64($l0 + 16);
$t41 = ($t40 !== 0);
if ($t41) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t42 = __loadI32($l3 + 56);
$l2 = $t42;
$t43 = __loadI64($l3 + 64);
$l5 = $t43;
$t44 = __loadI64($l3 + 72);
$l11 = $t44;
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
$l6 = __add64($l5, -8);
$l8 = (int)(($l11 === 0));
} while (false);
__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
$t45 = __ltu64($l5, 8);
if ($t45) { break 3; }
$l1 = __add64($l10, -12);
$t46 = __ltu64($l6, $l1);
if ($t46) { break 3; }
do {
$t47 = ($l8 === 0);
if ($t47) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t48 = __loadI32($l3 + 56);
$l2 = $t48;
$t49 = __loadI64($l3 + 64);
$l5 = $t49;
$t50 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t50);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI64((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
$t51 = __loadI64($l0 + 8);
$l1 = $t51;
$t52 = __ltu64($l1, 4);
if ($t52) { break 4; }
$l5 = __add64($l10, -4);
$t53 = __ltu64((__add64($l1, -4)), $l5);
if ($t53) { break 4; }
$t54 = __loadI32($l0);
$l2 = $t54;
do {
$t55 = __loadI64($l0 + 16);
$t56 = ($t55 !== 0);
if ($t56) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l1);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l1, $l1, 3252423325);
$t57 = __loadI32($l3 + 56);
$l2 = $t57;
$t58 = __loadI64($l3 + 64);
$l1 = $t58;
$t59 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t59);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI32((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
break 8;
} while (false);
F48::run(1626211662, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626211662, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626211662, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626211662, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2615::run(($l3 + 8) & 0xFFFFFFFF, $l1);
$t60 = __loadI64($l3 + 16);
$l4 = $t60;
$t61 = __loadI64($l3 + 8);
$l1 = $t61;
do {
$t62 = ($l6 === 16);
if ($t62) { break 1; }
$l6 = $l6 << (3 & 63);
$l1 = (__shru64($l1, (__sub64(0, $l6)))) | ($l4 << ($l6 & 63));
} while (false);
do {
do {
$t63 = __ltu64($l5, 8);
if ($t63) { break 1; }
$l6 = __add64($l5, -8);
$t64 = !__ltu64($l6, $l9);
if ($t64) { break 2; }
} while (false);
F48::run(1626211662, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t65 = __loadI32($l0);
$l2 = $t65;
$l8 = 0;
do {
$t66 = __loadI64($l0 + 16);
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t68 = __loadI32($l3 + 56);
$l2 = $t68;
$t69 = __loadI64($l3 + 64);
$l5 = $t69;
$t70 = __loadI64($l3 + 72);
$l11 = $t70;
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
$l6 = __add64($l5, -8);
$l8 = (int)(($l11 === 0));
} while (false);
__storeI64((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
do {
$t71 = __ltu64($l5, 8);
if ($t71) { break 1; }
$l1 = __add64($l10, -8);
$t72 = __ltu64($l6, $l1);
if ($t72) { break 1; }
do {
$t73 = ($l8 === 0);
if ($t73) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t74 = __loadI32($l3 + 56);
$l2 = $t74;
$t75 = __loadI64($l3 + 64);
$l5 = $t75;
$t76 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t76);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI64((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l4);
break 4;
} while (false);
F48::run(1626211662, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t77 = __ltu64($l5, 4);
if ($t77) { break 1; }
$l6 = __add64($l5, -4);
$t78 = __ltu64($l6, $l9);
if ($t78) { break 1; }
$t79 = __loadI32($l3 + 48);
$l12 = $t79;
$l8 = ($l1 & 0xFFFFFFFF);
$l7 = 0;
do {
$t80 = __loadI64($l0 + 16);
$t81 = ($t80 !== 0);
if ($t81) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t82 = __loadI32($l3 + 56);
$l2 = $t82;
$t83 = __loadI64($l3 + 64);
$l5 = $t83;
$t84 = __loadI64($l3 + 72);
$l1 = $t84;
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
$l6 = __add64($l5, -4);
$l7 = (int)(($l1 === 0));
} while (false);
__storeI32((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
$t85 = __ltu64($l5, 4);
if ($t85) { break 2; }
$l1 = __add64($l10, -4);
$t86 = __ltu64($l6, $l1);
if ($t86) { break 2; }
do {
$t87 = ($l7 === 0);
if ($t87) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t88 = __loadI32($l3 + 56);
$l2 = $t88;
$t89 = __loadI64($l3 + 64);
$l5 = $t89;
$t90 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t90);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI32((($l2 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l12);
break 4;
} while (false);
F48::run(1626211662, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626211662, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l1 & 0xFFFFFFFF);
$l7 = 0;
do {
$t91 = __loadI64($l0 + 16);
$t92 = ($t91 !== 0);
if ($t92) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t93 = __loadI32($l3 + 56);
$l2 = $t93;
$t94 = __loadI64($l3 + 64);
$l5 = $t94;
$t95 = __loadI64($l3 + 72);
$l6 = $t95;
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
$l7 = (int)(($l6 === 0));
} while (false);
__storeI3216((($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
$l6 = __add64($l9, 2);
$t96 = !__ltu64($l6, $l5);
if ($t96) { break 2; }
$l8 = ((__shru64($l1, 16)) & 0xFFFFFFFF);
do {
$t97 = ($l7 === 0);
if ($t97) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l5);
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, $l2);
F1923::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l5, 3252423325);
$t98 = __loadI32($l3 + 56);
$l2 = $t98;
$t99 = __loadI64($l3 + 64);
$l1 = $t99;
$t100 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t100);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI328((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1626211662, 90);
throw new \RuntimeException('wasm trap: unreachable');
}
}
