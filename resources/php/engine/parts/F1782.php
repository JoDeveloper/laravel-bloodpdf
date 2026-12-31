<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1782 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI328U($l3 + 40);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 264);
$t3 = __loadI32($l3 + 36);
$l6 = $t3;
$t4 = !__ltu64($l6, $t2);
if ($t4) { break 6; }
$t5 = __loadI32($l1 + 256);
$l5 = $t5;
$t6 = __loadI32($l3 + 32);
F1225::run(($l7 + 8) & 0xFFFFFFFF, ($l1 + 1360) & 0xFFFFFFFF, $t6);
$t7 = __loadI64($l7 + 24);
$l8 = $t7;
__storeI64($l7 + 112, $l8);
$t8 = __loadI64($l7 + 16);
__storeI64($l7 + 104, $t8);
$t9 = __loadI64($l7 + 8);
__storeI64($l7 + 96, $t9);
F152::run(($l7 + 376) & 0xFFFFFFFF, $l2, ($l7 + 96) & 0xFFFFFFFF, ($l5 + (__mul32($l6, 2936))) & 0xFFFFFFFF);
do {
$t10 = ($l8 < 1);
if ($t10) { break 1; }
F61::run(($l7 + 96) & 0xFFFFFFFF);
} while (false);
$t11 = __loadF64($l7 + 384);
$l4 = $t11;
$t12 = __loadF64($l7 + 376);
$l9 = $t12;
break 2;
} while (false);
$t13 = __loadI328U($l3 + 41);
$t14 = ($t13 !== 1);
if ($t14) { break 3; }
$t15 = __loadI64($l1 + 264);
$t16 = __loadI32($l3 + 36);
$l10 = $t16;
$t17 = !__ltu64($l10, $t15);
if ($t17) { break 6; }
$t18 = __loadI32($l1 + 256);
$l1 = ($t18 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
F148::run(($l7 + 344) & 0xFFFFFFFF, $l1, $l4);
F149::run(($l7 + 312) & 0xFFFFFFFF, $l1);
F150::run(($l7 + 376) & 0xFFFFFFFF, $l1, $l4);
$t19 = __loadF64($l7 + 384);
$l9 = $t19;
$l10 = (int)(__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l9))[1]) & 9223372036854775807)));
$t20 = __loadF64($l7 + 400);
$l11 = $t20;
$l12 = (int)(__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l11))[1]) & 9223372036854775807)));
$t21 = __loadF64($l7 + 368);
$l13 = $t21;
$t22 = __loadF64($l7 + 352);
$l14 = $t22;
$l15 = $l13 + $l14;
$t23 = __loadF64($l7 + 336);
$l16 = $t23;
$t24 = __loadF64($l7 + 320);
$l17 = $t24;
do {
do {
do {
$t25 = __loadI328U($l3 + 42);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
__storeI32($l7 + 124, 0);
$t27 = __loadI64($l5 + 16);
$l18 = $t27;
$l3 = (int)(($l18 === 0));
$l8 = ($l3) ? 0 : -5764607523034234880;
__storeI64($l7 + 136, $l8);
$t28 = __loadI32($l5);
$l6 = (int)(($l18 < -6917529027641081856));
__storeI32($l7 + 120, ($l6) ? $l5 : $t28);
$t29 = __loadI64($l5 + 8);
$l18 = ($l6) ? ((__shru64($l18, 56)) & 31) : $t29;
__storeI64($l7 + 128, $l18);
$t30 = ($l3 === 0);
if ($t30) { break 2; }
break 3;
} while (false);
__storeI32($l7 + 124, 0);
$t31 = __loadI64($l6 + 16);
$l18 = $t31;
$l3 = (int)(($l18 === 0));
$l8 = ($l3) ? 0 : -5764607523034234880;
__storeI64($l7 + 136, $l8);
$t32 = __loadI32($l6);
$l5 = (int)(($l18 < -6917529027641081856));
__storeI32($l7 + 120, ($l5) ? $l6 : $t32);
$t33 = __loadI64($l6 + 8);
$l18 = ($l5) ? ((__shru64($l18, 56)) & 31) : $t33;
__storeI64($l7 + 128, $l18);
$t34 = $l3;
if ($t34) { break 2; }
} while (false);
F179::run(($l7 + 120) & 0xFFFFFFFF);
$t35 = __loadI64($l7 + 136);
$l8 = $t35;
$t36 = __loadI64($l7 + 128);
$l18 = $t36;
} while (false);
$l19 = ($l10) ? (0.0) : $l9;
$l3 = (int)(($l9 > (0.0)));
$l9 = ($l12) ? (0.0) : $l11;
$l6 = (int)(($l11 > (0.0)));
$l11 = $l15 + $l16;
$t37 = __loadI64($l7 + 136);
__storeI64($l7 + 304, $t37);
$t38 = __loadI64($l7 + 128);
__storeI64($l7 + 296, $t38);
$t39 = __loadI64($l7 + 120);
__storeI64($l7 + 288, $t39);
do {
do {
$t40 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l18) === 0);
if ($t40) { break 1; }
F152::run(($l7 + 248) & 0xFFFFFFFF, $l2, ($l7 + 288) & 0xFFFFFFFF, $l1);
$t41 = __loadI64($l7 + 304);
$t42 = ($t41 < 1);
if ($t42) { break 2; }
F61::run(($l7 + 288) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t43 = __loadI64($l7 + 304);
$t44 = ($t43 < 1);
if ($t44) { break 1; }
F61::run(($l7 + 120) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 248) & 0xFFFFFFFF, 0, 33);
} while (false);
$l15 = ($l3) ? $l19 : (0.0);
$l9 = ($l6) ? $l9 : (0.0);
$l11 = $l11 + $l17;
$l3 = ($l1 + 1320) & 0xFFFFFFFF;
F197::run(($l7 + 64) & 0xFFFFFFFF, $l3, $l4);
do {
do {
$t45 = __loadI64($l7 + 64);
$t46 = ($t45 !== 1);
if ($t46) { break 1; }
$t47 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t48 = __loadI64($l7 + 72);
$t49 = F151::run($t47, \unpack('e', \pack('q', $t48))[1], $l14, $l13, $l17, $l16);
$l19 = $t49;
break 2;
} while (false);
$t50 = __loadF64($l7 + 248);
$l19 = $t50;
} while (false);
$l15 = $l9 + $l15;
F197::run(($l7 + 48) & 0xFFFFFFFF, $l3, $l4);
$l9 = $l11 + $l19;
do {
do {
$t51 = __loadI64($l7 + 48);
$t52 = ($t51 !== 1);
if ($t52) { break 1; }
$t53 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t54 = __loadI64($l7 + 56);
$t55 = F151::run($t53, \unpack('e', \pack('q', $t54))[1], $l14, $l13, $l17, $l16);
$l19 = $t55;
break 2;
} while (false);
$t56 = __loadF64($l7 + 256);
$l19 = $t56;
} while (false);
$l9 = $l15 + $l9;
F197::run(($l7 + 32) & 0xFFFFFFFF, ($l1 + 1368) & 0xFFFFFFFF, $l4);
$l4 = $l15 + ($l11 + $l19);
$t57 = __loadI64($l7 + 32);
$t58 = ($t57 === 1);
if ($t58) { break 2; }
} while (false);
$l16 = $l9;
break 3;
} while (false);
$t59 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t60 = __loadI64($l7 + 40);
$t61 = F151::run($t59, \unpack('e', \pack('q', $t60))[1], $l14, $l13, $l17, $l16);
$l16 = $l15 + ($l11 + $t61);
break 2;
} while (false);
$t62 = __loadI32($l3 + 32);
F153::run(($l7 + 208) & 0xFFFFFFFF, $l1, $l2, $t62, 0);
$t63 = __loadI64($l1 + 264);
$t64 = __loadI32($l3 + 36);
$l3 = $t64;
$t65 = !__ltu64($l3, $t63);
if ($t65) { break 4; }
$t66 = __loadI32($l1 + 256);
$l3 = ($t66 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
F148::run(($l7 + 176) & 0xFFFFFFFF, $l3, $l4);
F149::run(($l7 + 144) & 0xFFFFFFFF, $l3);
F150::run(($l7 + 376) & 0xFFFFFFFF, $l3, $l4);
F197::run(($l7 + 80) & 0xFFFFFFFF, ($l3 + 1368) & 0xFFFFFFFF, $l4);
$t67 = __loadF64($l7 + 400);
$l4 = $t67;
$t68 = __loadF64($l7 + 384);
$t69 = (($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0);
$l4 = $t68;
$l4 = $t69 + ((($l4 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807))) ? (0.0) : $l4) : (0.0));
$t70 = __loadF64($l7 + 200);
$l16 = $t70;
$t71 = __loadF64($l7 + 184);
$l17 = $t71;
$t72 = __loadF64($l7 + 168);
$l11 = $t72;
$t73 = __loadF64($l7 + 152);
$l15 = $t73;
$l9 = (($l16 + $l17) + $l11) + $l15;
do {
do {
$t74 = __loadI64($l7 + 80);
$t75 = ($t74 !== 1);
if ($t75) { break 1; }
$t76 = __loadI328U((($l3 + 2853) & 0xFFFFFFFF));
$t77 = __loadI64($l7 + 88);
$t78 = F151::run($t76, \unpack('e', \pack('q', $t77))[1], $l17, $l16, $l15, $l11);
$l16 = $l4 + ($l9 + $t78);
$t79 = __loadF64($l7 + 208);
$l9 = $t79;
break 2;
} while (false);
$t80 = __loadF64($l7 + 208);
$t81 = $l9 + $l4;
$l9 = $t80;
$t82 = __loadI328U($l3 + 2854);
$l16 = ($t82) ? $t81 : $l9;
} while (false);
$t83 = __loadF64($l7 + 216);
$l4 = $t83;
} while (false);
__storeF64($l0 + 16, $l16);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l9);
$__bloodpdfEngineG0 = ($l7 + 416) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1525738678, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1525738678, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1525738678, 169);
throw new \RuntimeException('wasm trap: unreachable');
}
}
