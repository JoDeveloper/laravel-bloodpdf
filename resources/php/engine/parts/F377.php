<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F377 {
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
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 528) & 0xFFFFFFFF, 0, 128);
do {
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 8);
$l5 = $t1;
$t2 = F378::run((($l5 === 0)) ? 1298624 : $t0, $l5);
$l6 = ($t2 + 1) & 0xFFFFFFFF;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$l7 = ($l4 + 256) & 0xFFFFFFFF;
$l8 = ($l4 + 248) & 0xFFFFFFFF;
$l9 = ($l4 + 9) & 0xFFFFFFFF;
$t4 = __loadI64($l0 + 32);
$l10 = $t4;
$l5 = $l10;
$l11 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l11 === $l10);
if ($t5) { break 5; }
$t6 = !__ltu64($l11, $l5);
if ($t6) { break 4; }
$l12 = __add64($l11, 1);
$t7 = __loadI32($l0 + 24);
$l13 = $t7;
$l14 = __mul32((($l11 & 0xFFFFFFFF)), 920);
$t8 = __loadI64((((($l13 + $l14) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF));
$l15 = $t8;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = ($l16 !== $l15);
if ($t9) { break 1; }
$l11 = $l12;
continue 3;
} while (false);
$t10 = !__ltu64($l11, $l5);
if ($t10) { break 4; }
$t11 = __loadI64((((($l13 + $l14) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF));
$l17 = $t11;
$t12 = !__ltu64($l16, $l17);
if ($t12) { break 3; }
do {
$t13 = __loadI64($l0 + 40);
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, $l5);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l13);
F379::run($l4, $l5, $l5);
$t15 = __loadI32($l4);
$l13 = $t15;
$t16 = __loadI64($l4 + 8);
$l5 = $t16;
$t17 = __loadI64($l4 + 16);
__storeI64($l0 + 40, $t17);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l13);
$t18 = __loadI64((((($l13 + $l14) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF));
$l17 = $t18;
} while (false);
do {
$t19 = !__ltu64($l16, $l17);
if ($t19) { break 1; }
$l18 = ($l13 + $l14) & 0xFFFFFFFF;
$l19 = ($l18 + 640) & 0xFFFFFFFF;
$t20 = __loadI32($l19);
$l13 = $t20;
do {
$l20 = ($l18 + 656) & 0xFFFFFFFF;
$t21 = __loadI64($l20);
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, $l17);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l13);
F380::run($l4, $l17, $l17, 3257869369);
$t23 = __loadI32($l4);
$l13 = $t23;
$t24 = __loadI64($l4 + 8);
$l5 = $t24;
$t25 = __loadI64($l4 + 16);
__storeI64($l20, $t25);
__storeI64((($l18 + 648) & 0xFFFFFFFF), $l5);
__storeI32((($l18 + 644) & 0xFFFFFFFF), 0);
__storeI32($l19, $l13);
} while (false);
$l21 = __add64($l16, 1);
$l22 = __mul32((($l16 & 0xFFFFFFFF)), 608);
$l13 = ($l13 + $l22) & 0xFFFFFFFF;
$t26 = __loadI32((($l13 + 300) & 0xFFFFFFFF));
$l23 = $t26;
$l18 = ($l13 + 296) & 0xFFFFFFFF;
$t27 = __loadI32($l18);
$l20 = $t27;
$l17 = 0;
__storeI64($l18, 0);
$l18 = ($l13 + 304) & 0xFFFFFFFF;
$t28 = __loadI64($l18);
$l24 = $t28;
__storeI64($l18, 0);
$l13 = ($l13 + 312) & 0xFFFFFFFF;
$t29 = __loadI64($l13);
$l25 = $t29;
__storeI64($l13, 0);
$l26 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l17 & 0xFFFFFFFF);
$l13 = ((($l20 + (__mul32($l18, 472))) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t30 = ($l24 === $l17);
if ($t30) { break 1; }
$t31 = __loadI64($l13 + 16);
$l5 = $t31;
__storeI64($l4 + 136, $l5);
$t32 = __loadI64($l13 + 8);
__storeI64($l4 + 128, $t32);
$t33 = __loadI64($l13);
__storeI64($l4 + 120, $t33);
do {
do {
$t34 = ($l5 > 0);
if ($t34) { break 1; }
$t35 = ($l5 !== -5764607523034234880);
if ($t35) { break 2; }
} while (false);
F73::run(($l4 + 120) & 0xFFFFFFFF);
$t36 = __loadI64($l4 + 136);
$l5 = $t36;
} while (false);
$t37 = __loadI64($l4 + 136);
__storeI64($l4 + 520, $t37);
$t38 = __loadI64($l4 + 128);
$l27 = $t38;
__storeI64($l4 + 512, $l27);
$t39 = __loadI64($l4 + 120);
__storeI64($l4 + 504, $t39);
do {
$t40 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l27) !== 0);
if ($t40) { break 1; }
$t41 = __loadI64($l4 + 520);
$t42 = ($t41 < 1);
if ($t42) { break 7; }
F64::run(($l4 + 504) & 0xFFFFFFFF);
break 7;
} while (false);
$l5 = __add64($l17, 1);
$t43 = F381::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF);
$l27 = $t43;
$t44 = (($l27 & 255) === 1);
if ($t44) { break 8; }
F299::run($l4, $l2, $l6, ($l4 + 504) & 0xFFFFFFFF);
do {
$t45 = __loadI328U($l4);
$t46 = ($t45 === 0);
if ($t46) { break 1; }
$t47 = __loadI64($l4 + 24);
__storeI64($l4 + 496, $t47);
$t48 = __loadI64($l4 + 16);
__storeI64($l4 + 488, $t48);
$t49 = __loadI64($l4 + 8);
__storeI64($l4 + 480, $t49);
__storeI64($l4 + 472, 0);
__storeI64($l4 + 464, 28);
__storeI32($l4 + 460, 0);
__storeI32($l4 + 456, 1093551);
F193::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 456) & 0xFFFFFFFF);
do {
$t50 = __loadI64($l4 + 496);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F64::run(($l4 + 480) & 0xFFFFFFFF);
} while (false);
$t52 = F74::run($l3, 24, 3257869369);
$l19 = $t52;
$t53 = __loadI64($l4 + 472);
__storeI64($l19 + 16, $t53);
$t54 = __loadI64($l4 + 464);
__storeI64($l19 + 8, $t54);
$t55 = __loadI64($l4 + 456);
__storeI64($l19, $t55);
break 6;
} while (false);
$t56 = __loadI328U($l4 + 8);
$l19 = $t56;
__copy($__bloodpdfEngineM, ($l4 + 241) & 0xFFFFFFFF, $l9, 111);
$t57 = ($l19 !== 1);
if ($t57) { break 5; }
__copy($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, $l8, 104);
F382::run(($l4 + 352) & 0xFFFFFFFF, 1217112, $l3);
__copy($__bloodpdfEngineM, $l4, $l8, 104);
do {
$t58 = __loadI328U($l4);
$t59 = $t58;
if ($t59) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 144) & 0xFFFFFFFF, $l7, 96);
do {
$t60 = (((int)(($l25 === 0))) === 0);
if ($t60) { break 1; }
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, $l26);
$l23 = 0;
__storeI32($l4 + 4, 0);
__storeI32($l4, $l20);
F383::run($l4, $l26, $l26, 3257869369);
$t61 = __loadI64($l4 + 16);
$l25 = $t61;
$t62 = __loadI64($l4 + 8);
$l26 = $t62;
$t63 = __loadI32($l4);
$l20 = $t63;
} while (false);
$l13 = ($l20 + (__mul32($l18, 472))) & 0xFFFFFFFF;
__storeI32((($l13 + 468) & 0xFFFFFFFF), $l6);
__storeI328((($l13 + 467) & 0xFFFFFFFF), 0);
__storeI3216((($l13 + 465) & 0xFFFFFFFF), 0);
__storeI328((($l13 + 464) & 0xFFFFFFFF), 1);
$t64 = __loadI32($l4 + 504);
$t65 = __loadI32($l4 + 508);
$t66 = __loadI64($l4 + 512);
$t67 = __loadI64($l4 + 520);
F384::run(($l4 + 528) & 0xFFFFFFFF, $t64, $t65, $t66, $t67, $l6);
$t68 = F68::run($l1, 96, 3257869369);
__copy($__bloodpdfEngineM, $t68, ($l4 + 144) & 0xFFFFFFFF, 96);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t69 = ($l6 === 0);
if ($t69) { break 3; }
break 10;
} while (false);
F289::run($l4);
$t70 = __loadI64($l4 + 520);
$t71 = ($t70 < 1);
if ($t71) { break 6; }
F64::run(($l4 + 504) & 0xFFFFFFFF);
break 6;
} while (false);
$t72 = __loadI64($l0 + 32);
$l5 = $t72;
$t73 = !__ltu64($l11, $l5);
if ($t73) { break 2; }
$t74 = __loadI32($l0 + 24);
$l13 = $t74;
do {
$t75 = __loadI64($l0 + 40);
$t76 = ($t75 !== 0);
if ($t76) { break 1; }
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, $l5);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l13);
F379::run($l4, $l5, $l5);
$t77 = __loadI32($l4);
$l13 = $t77;
$t78 = __loadI64($l4 + 8);
$l5 = $t78;
$t79 = __loadI64($l4 + 16);
__storeI64($l0 + 40, $t79);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l13);
} while (false);
$l18 = ($l13 + $l14) & 0xFFFFFFFF;
$l28 = ($l18 + 648) & 0xFFFFFFFF;
$t80 = __loadI64($l28);
$l17 = $t80;
$t81 = !__ltu64($l16, $l17);
if ($t81) { break 3; }
$l29 = ($l18 + 640) & 0xFFFFFFFF;
$t82 = __loadI32($l29);
$l19 = $t82;
do {
$l30 = ($l18 + 656) & 0xFFFFFFFF;
$t83 = __loadI64($l30);
$t84 = ($t83 !== 0);
if ($t84) { break 1; }
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, $l17);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l19);
F380::run($l4, $l17, $l17, 3257869369);
$t85 = __loadI32($l4);
$l19 = $t85;
$t86 = __loadI64($l4 + 8);
$l17 = $t86;
$t87 = __loadI64($l4 + 16);
__storeI64($l30, $t87);
__storeI64($l28, $l17);
__storeI32((($l18 + 644) & 0xFFFFFFFF), 0);
__storeI32($l29, $l19);
} while (false);
$l18 = ($l19 + $l22) & 0xFFFFFFFF;
$l19 = ($l18 + 296) & 0xFFFFFFFF;
$t88 = __loadI32($l19);
$l22 = ($l18 + 304) & 0xFFFFFFFF;
$t89 = __loadI64($l22);
$l28 = ($l18 + 312) & 0xFFFFFFFF;
$t90 = __loadI64($l28);
F385::run($t88, $t89, $t90);
__storeI64($l28, $l25);
__storeI64($l22, $l26);
__storeI32((($l18 + 300) & 0xFFFFFFFF), $l23);
__storeI32($l19, $l20);
$l16 = $l21;
continue 11;
} while (false);
F45::run(1628934684, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1628934684, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1628934684, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t91 = __loadI64($l4 + 520);
$t92 = ($t91 < 1);
if ($t92) { break 1; }
F64::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
$l17 = __add64($l17, 1);
$l13 = ($l13 + 472) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t93 = __loadI64($l4 + 520);
$t94 = ($t93 < 1);
if ($t94) { break 1; }
F64::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
$l19 = ((__shru64($l27, 32)) & 0xFFFFFFFF);
do {
$t95 = (((int)(($l25 === 0))) === 0);
if ($t95) { break 1; }
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, $l26);
$l23 = 0;
__storeI32($l4 + 4, 0);
__storeI32($l4, $l20);
F383::run($l4, $l26, $l26, 3257869369);
$t96 = __loadI64($l4 + 16);
$l25 = $t96;
$t97 = __loadI64($l4 + 8);
$l26 = $t97;
$t98 = __loadI32($l4);
$l20 = $t98;
} while (false);
$l13 = ($l20 + (__mul32($l18, 472))) & 0xFFFFFFFF;
__storeI328((($l13 + 467) & 0xFFFFFFFF), 0);
__storeI3216((($l13 + 465) & 0xFFFFFFFF), 0);
__storeI32((($l13 + 468) & 0xFFFFFFFF), $l19);
__storeI328((($l13 + 464) & 0xFFFFFFFF), 1);
} while (false);
$l17 = $l5;
continue 1;
}
} while (false);
break;
}
break;
}
F48::run(1628934684, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1628934684, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1628934684, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1628934684, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F319::run(($l4 + 528) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1628934684, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
