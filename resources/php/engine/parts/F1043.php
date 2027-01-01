<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1043 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l13 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 328, 0);
__storeI64($l13 + 320, 0);
__storeI64($l13 + 312, 0);
__storeI64($l13 + 304, 0);
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$l14 = $t0;
$l15 = $l3;
$t1 = !__ltu64($l15, $l14);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l16 = ($t2 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
F142::run(($l13 + 448) & 0xFFFFFFFF, $l16, $l6);
F143::run(($l13 + 416) & 0xFFFFFFFF, $l16);
F510::run(($l13 + 384) & 0xFFFFFFFF, $l16, $l6);
$t3 = __loadF64($l13 + 464);
$l17 = $t3;
$t4 = __loadF64($l13 + 448);
$l18 = $t4;
$t5 = __loadF64($l13 + 416);
$l19 = $t5;
$t6 = __loadF64($l13 + 432);
$l20 = $t6;
$t7 = __loadF64($l13 + 472);
$l21 = $t7;
$t8 = __loadF64($l13 + 456);
$l22 = $t8;
$t9 = __loadF64($l13 + 440);
$l23 = $t9;
$t10 = __loadF64($l13 + 424);
$l24 = $t10;
$l25 = (($l21 + $l22) + $l23) + $l24;
do {
do {
$t11 = (($l9 & 255) === 0);
if ($t11) { break 1; }
$t12 = F152::run(0.0, $l10 - $l25);
$l6 = $t12;
break 2;
} while (false);
F511::run(($l13 + 16) & 0xFFFFFFFF, ($l16 + 1448) & 0xFFFFFFFF, $l6);
do {
$t13 = __loadI64($l13 + 16);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$t15 = __loadI328U((($l16 + 3037) & 0xFFFFFFFF));
$t16 = __loadI64($l13 + 24);
$t17 = F512::run($t15, \unpack('e', \pack('q', $t16))[1], $l22, $l21, $l24, $l23);
$t18 = F513::run($l16, $t17, $l6, $l22, $l21, $l24, $l23);
$l6 = $t18;
break 2;
} while (false);
$l10 = 0.0;
$t19 = __loadF64($l13 + 408);
$t20 = __loadF64($l13 + 392);
$t21 = F152::run(0.0, (($l6 - $l25) - $t19) - $t20);
$l26 = $t21;
do {
$t22 = __loadI64($l5 + 16);
$l27 = $t22;
$t23 = __loadI64($l5 + 8);
$t24 = (((($l27 < -6917529027641081856)) ? ((__shru64($l27, 56)) & 31) : $t23) === 0);
if ($t24) { break 1; }
F1179::run(($l13 + 32) & 0xFFFFFFFF, $l2, $l5, $l16);
$t25 = __loadF64($l13 + 40);
$l10 = $t25;
} while (false);
$t26 = F157::run($l10, $l26);
$t27 = F513::run($l16, $t26, $l6, $l22, $l21, $l24, $l23);
$l6 = $t27;
} while (false);
__storeI64($l13 + 376, 0);
__storeI64($l13 + 368, 0);
__storeI64($l13 + 360, 0);
do {
do {
$t28 = __loadI64($l5 + 16);
$l27 = $t28;
$t29 = __loadI64($l5 + 8);
$t30 = (((int)((((($l27 < -6917529027641081856)) ? ((__shru64($l27, 56)) & 31) : $t29) === 0))) === 0);
if ($t30) { break 1; }
$l23 = 0.0;
break 2;
} while (false);
__storeI64($l13 + 352, 0);
__storeI64($l13 + 344, 0);
__storeI64($l13 + 336, 0);
F1142::run(($l13 + 336) & 0xFFFFFFFF, $l2, $l5, $l16, $l3, $l4, $l8);
F1143::run(($l13 + 304) & 0xFFFFFFFF, $l1, $l2, ($l13 + 336) & 0xFFFFFFFF, $l23 + $l21, $l19 + $l18, $l6, $l3, 1298624, 0);
$t31 = __loadI64($l13 + 320);
__storeI64($l13 + 376, $t31);
$t32 = __loadI64($l13 + 312);
__storeI64($l13 + 368, $t32);
$t33 = __loadI64($l13 + 304);
__storeI64($l13 + 360, $t33);
$t34 = __loadF64($l13 + 328);
$l23 = $t34;
F154::run(0, 0, 0);
$t35 = __loadI64($l1 + 264);
$l14 = $t35;
} while (false);
$t36 = !__ltu64($l15, $l14);
if ($t36) { break 2; }
$l16 = ($l13 + 168) & 0xFFFFFFFF;
$l5 = ($l13 + 136) & 0xFFFFFFFF;
$l21 = (($l18 + $l17) + $l19) + $l20;
$t37 = __loadI32($l1 + 256);
$l9 = ($t37 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
do {
do {
$t38 = (($l11 & 255) === 0);
if ($t38) { break 1; }
$t39 = F152::run(0.0, $l12 - $l21);
$l18 = $t39;
break 2;
} while (false);
F511::run($l13, ($l9 + 1472) & 0xFFFFFFFF, $l7);
do {
$t40 = __loadI64($l13);
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
$t42 = __loadI328U((($l9 + 3037) & 0xFFFFFFFF));
$t43 = __loadI64($l13 + 8);
$t44 = F1117::run($t42, \unpack('e', \pack('q', $t43))[1], $l18, $l17, $l19, $l20);
$t45 = F1042::run($l9, $t44, $l7, $l18, $l17, $l19, $l20);
$l18 = $t45;
break 2;
} while (false);
do {
do {
$t46 = (((int)(($l6 > (0.0)))) === 0);
if ($t46) { break 1; }
$t47 = __loadF64($l9 + 2928);
$l10 = $t47;
$t48 = ($l10 > (0.001));
if ($t48) { break 2; }
} while (false);
$t49 = F1042::run($l9, $l23, $l7, $l18, $l17, $l19, $l20);
$l18 = $t49;
break 2;
} while (false);
$t50 = F152::run($l23, __fdiv($l6, $l10));
$t51 = F1042::run($l9, $t50, $l7, $l18, $l17, $l19, $l20);
$l18 = $t51;
} while (false);
$t52 = __loadI64($l13 + 472);
__storeI64($l5 + 24, $t52);
$t53 = __loadI64($l13 + 464);
__storeI64($l5 + 16, $t53);
$t54 = __loadI64($l13 + 456);
__storeI64($l5 + 8, $t54);
$t55 = __loadI64($l13 + 448);
__storeI64($l5, $t55);
$t56 = __loadI64($l13 + 416);
__storeI64($l16, $t56);
$t57 = __loadI64($l13 + 424);
__storeI64($l16 + 8, $t57);
$t58 = __loadI64($l13 + 432);
__storeI64($l16 + 16, $t58);
$t59 = __loadI64($l13 + 440);
__storeI64($l16 + 24, $t59);
$t60 = __loadI64($l13 + 384);
__storeI64($l13 + 104, $t60);
$t61 = __loadI64($l13 + 392);
__storeI64($l13 + 112, $t61);
$t62 = __loadI64($l13 + 400);
__storeI64($l13 + 120, $t62);
$t63 = __loadI64($l13 + 408);
__storeI64($l13 + 128, $t63);
$t64 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l13 + 104) & 0xFFFFFFFF);
$l16 = $t64;
__storeI64($l13 + 80, 0);
__storeI64($l13 + 72, 0);
__storeF64($l13 + 96, $l21 + $l18);
__storeF64($l13 + 88, $l25 + $l6);
F145::run(($l13 + 200) & 0xFFFFFFFF, 0, ($l13 + 72) & 0xFFFFFFFF, $l3, $l16, 0, 0, ($l13 + 360) & 0xFFFFFFFF);
do {
$t65 = __loadI328U($l9 + 3036);
$t66 = ($t65 === 0);
if ($t66) { break 1; }
$t67 = __loadI32($l9 + 2984);
$t68 = ($t67 === 2294967296);
if ($t68) { break 1; }
$t69 = F147::run(($l13 + 200) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l14 = $t69;
$t70 = __loadI64($l1 + 3088);
$l15 = $t70;
$t71 = !__ltu64($l14, $l15);
if ($t71) { break 4; }
$t72 = __loadI32($l1 + 3080);
$l3 = $t72;
$t73 = __loadI32($l9 + 2984);
$l16 = $t73;
do {
$t74 = __loadI64($l1 + 3096);
$t75 = ($t74 !== 0);
if ($t75) { break 1; }
__storeI64($l13 + 48, 0);
__storeI64($l13 + 40, $l15);
__storeI32($l13 + 36, 0);
__storeI32($l13 + 32, $l3);
F148::run(($l13 + 32) & 0xFFFFFFFF, $l15, $l15, 2292641235);
$t76 = __loadI32($l13 + 32);
$l3 = $t76;
$t77 = __loadI64($l13 + 40);
$l15 = $t77;
$t78 = __loadI64($l13 + 48);
__storeI64($l1 + 3096, $t78);
__storeI64($l1 + 3088, $l15);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l3);
} while (false);
__storeI32((((($l3 + (__mul32((($l14 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l16);
} while (false);
F908::run($l1, $l2, ($l13 + 200) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l13 + 200) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l13 + 480) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1146320617, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1146320617, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1146320617, 263);
throw new \RuntimeException('wasm trap: unreachable');
}
}
