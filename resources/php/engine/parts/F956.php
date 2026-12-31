<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F956 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = F721::run($l2, 8, 2815587653);
$l9 = ($t1 & 0xFFFFFFFF);
$t2 = ($l5 <= (0.001));
if ($t2) { break 1; }
$l10 = 0;
$l11 = 0;
F138::run(($l8 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 2815587653);
$t3 = __loadI32($l8 + 24);
$l12 = $t3;
$t4 = __loadI64($l8 + 40);
$l13 = $t4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l2 === $l11);
if ($t5) { break 2; }
$t6 = __loadF64((($l1 + $l10) & 0xFFFFFFFF));
$l14 = $t6;
do {
$t7 = __ltu64($l11, $l13);
if ($t7) { break 1; }
F68::run(($l8 + 8) & 0xFFFFFFFF, $l12, $l11, $l13, 8, 2815587653);
$t8 = __loadI32($l8 + 8);
$l12 = $t8;
$t9 = __loadI64($l8 + 16);
$l13 = $t9;
} while (false);
__storeF64((($l12 + $l10) & 0xFFFFFFFF), $l14);
$l11 = __add64($l11, 1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t10 = (($l6 & 255) !== 1);
if ($t10) { break 1; }
$t11 = (((int)(($l7 > (0.001)))) === 0);
if ($t11) { break 1; }
$t12 = F721::run($l2, 8, 2815587653);
$l15 = $t12;
$l16 = ($l15 & 0xFFFFFFFF);
$l11 = 0;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l11 & 0xFFFFFFFF);
$l10 = ($l3 + (__mul32($l18, 24))) & 0xFFFFFFFF;
$l1 = ($l12 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l2 === $l11);
if ($t13) { break 2; }
$t14 = ($l4 === $l11);
if ($t14) { break 5; }
do {
do {
$t15 = __loadI328U((($l10 + 17) & 0xFFFFFFFF));
$t16 = $t15;
if ($t16) { break 1; }
$t17 = __loadI328U($l10);
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
$t19 = __loadF64((($l10 + 8) & 0xFFFFFFFF));
$l14 = $t19;
$t20 = (((int)(($l14 > (0.0)))) === 0);
if ($t20) { break 1; }
$t21 = __loadF64($l1);
$l14 = ($l7 * (__fdiv($l14, (100.0)))) - $t21;
$t22 = (((int)(($l14 > (0.001)))) === 0);
if ($t22) { break 1; }
$t23 = __ltu64(((\unpack('q', \pack('e', $l14))[1]) & 9223372036854775807), 9218868437227405313);
if ($t23) { break 2; }
} while (false);
$l11 = __add64($l11, 1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l11 = __add64($l11, 1);
__storeF64((($l16 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
$l17 = $l17 + $l14;
continue 2;
} while (false);
break;
}
do {
$t24 = (((int)(($l17 > (0.001)))) === 0);
if ($t24) { break 1; }
$l10 = 0;
$t25 = F54::run($l17, $l5);
$l7 = $t25;
$l11 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l11 === 0);
if ($t26) { break 2; }
do {
$t27 = __loadF64((($l16 + $l10) & 0xFFFFFFFF));
$l14 = $t27;
$t28 = (((int)(($l14 > (0.001)))) === 0);
if ($t28) { break 1; }
$l1 = ($l9 + $l10) & 0xFFFFFFFF;
$l14 = $l7 * (__fdiv($l14, $l17));
$t29 = __loadF64($l1);
__storeF64($l1, $l14 + $t29);
$l1 = ($l12 + $l10) & 0xFFFFFFFF;
$t30 = __loadF64($l1);
__storeF64($l1, $l14 + $t30);
} while (false);
$l11 = __add64($l11, -1);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F70::run($l15 & 4294967295);
$l5 = $l5 - $l7;
$t31 = (((int)(($l5 <= (0.001)))) === 0);
if ($t31) { break 2; }
$t32 = (((int)(($l13 === 0))) === 0);
if ($t32) { break 9; }
break 10;
} while (false);
F70::run($l15 & 4294967295);
} while (false);
$l11 = 0;
$l19 = __sub64(0, $l2);
$l20 = __sub64(0, $l4);
$l16 = ($l3 + 17) & 0xFFFFFFFF;
$l7 = 0.0;
$l21 = (int)((($l6 & 255) === 0));
$l22 = 0;
$l23 = 0;
$l14 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = __add64($l11, -1);
$l10 = ($l11 & 0xFFFFFFFF);
$l18 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l16 + (__mul32($l10, 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l1;
$l11 = $l15;
$t33 = ((__add64($l19, $l11)) === -1);
if ($t33) { break 2; }
$t34 = ((__add64($l20, $l11)) === -1);
if ($t34) { break 5; }
$l1 = ($l10 + 24) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l15 = __add64($l11, 1);
$t35 = __loadI328U($l10);
$t36 = $t35;
if ($t36) { continue 1; }
break;
}
$l1 = 0;
do {
$l10 = ($l10 + 4294967279) & 0xFFFFFFFF;
$t37 = __loadI328U($l10 + 16);
$t38 = $t37;
if ($t38) { break 1; }
$t39 = __loadI328U($l10);
$l1 = ((int)(($t39 === 0))) | $l21;
} while (false);
$t40 = !__ltu64($l15, $l2);
if ($t40) { break 5; }
$l11 = __add64($l11, 2);
do {
$t41 = __loadF64((($l12 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t41;
$t42 = (((int)(($l17 > (0.001)))) === 0);
if ($t42) { break 1; }
$l14 = ($l1) ? ($l14 + $l17) : $l14;
$l7 = $l7 + $l17;
continue 3;
} while (false);
$l22 = __add64($l22, 1);
$l23 = __add64($l23, $l1);
continue 2;
} while (false);
break;
}
do {
$t43 = (((int)(($l14 > (0.001)))) === 0);
if ($t43) { break 1; }
$l18 = $l6 & 255;
$l11 = $l2;
$l10 = $l12;
$l1 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l11 === 0);
if ($t44) { break 8; }
$t45 = ($l4 === 0);
if ($t45) { break 7; }
do {
$t46 = __loadI328U((($l3 + 17) & 0xFFFFFFFF));
$t47 = $t46;
if ($t47) { break 1; }
$t48 = __loadI328U((($l3 + 16) & 0xFFFFFFFF));
$t49 = $t48;
if ($t49) { break 1; }
do {
$t50 = ($l18 === 0);
if ($t50) { break 1; }
$t51 = __loadI328U($l3);
$t52 = $t51 & 255;
if ($t52) { break 2; }
} while (false);
$t53 = __loadF64($l10);
$l7 = $t53;
$t54 = (((int)(($l7 > (0.001)))) === 0);
if ($t54) { break 1; }
$t55 = __loadF64($l1);
__storeF64($l1, ($l5 * (__fdiv($l7, $l14))) + $t55);
} while (false);
$l11 = __add64($l11, -1);
$l4 = __add64($l4, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t56 = ($l23 === 0);
if ($t56) { break 1; }
$l14 = __fdiv($l5, (__u64tof($l23)));
$l18 = $l6 & 255;
$l11 = $l2;
$l1 = $l12;
$l10 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t57 = ($l11 === 0);
if ($t57) { break 1; }
$t58 = (((int)(($l4 === 0))) === 0);
if ($t58) { break 2; }
F41::run(1407793826, 307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t59 = (((int)(($l13 === 0))) === 0);
if ($t59) { break 10; }
break 11;
} while (false);
do {
$t60 = __loadI328U((($l3 + 17) & 0xFFFFFFFF));
$t61 = $t60;
if ($t61) { break 1; }
$t62 = __loadI328U((($l3 + 16) & 0xFFFFFFFF));
$t63 = $t62;
if ($t63) { break 1; }
do {
$t64 = ($l18 === 0);
if ($t64) { break 1; }
$t65 = __loadI328U($l3);
$t66 = $t65 & 255;
if ($t66) { break 2; }
} while (false);
$t67 = __loadF64($l1);
$t68 = (((int)(($t67 <= (0.001)))) === 0);
if ($t68) { break 1; }
$t69 = __loadF64($l10);
__storeF64($l10, $l14 + $t69);
} while (false);
$l11 = __add64($l11, -1);
$l4 = __add64($l4, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t70 = (((int)(($l7 > (0.001)))) === 0);
if ($t70) { break 1; }
$l10 = ($l3 + 17) & 0xFFFFFFFF;
$l11 = $l2;
$l3 = $l12;
$l1 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t71 = ($l11 === 0);
if ($t71) { break 1; }
$t72 = (((int)(($l4 === 0))) === 0);
if ($t72) { break 2; }
F41::run(1407793826, 359);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t73 = (((int)(($l13 === 0))) === 0);
if ($t73) { break 10; }
break 11;
} while (false);
do {
$t74 = __loadI328U($l10);
$t75 = $t74;
if ($t75) { break 1; }
$t76 = __loadF64($l3);
$l14 = $t76;
$t77 = (((int)(($l14 > (0.001)))) === 0);
if ($t77) { break 1; }
$t78 = __loadF64($l1);
__storeF64($l1, ($l5 * (__fdiv($l14, $l7))) + $t78);
} while (false);
$l11 = __add64($l11, -1);
$l4 = __add64($l4, -1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t79 = ($l22 === 0);
if ($t79) { break 4; }
$l10 = ($l3 + 17) & 0xFFFFFFFF;
$l14 = __fdiv($l5, (__u64tof($l22)));
$l11 = $l2;
$l3 = $l12;
$l1 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t80 = ($l11 === 0);
if ($t80) { break 1; }
$t81 = (((int)(($l4 === 0))) === 0);
if ($t81) { break 2; }
F41::run(1407793826, 405);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t82 = (((int)(($l13 === 0))) === 0);
if ($t82) { break 9; }
break 10;
} while (false);
do {
$t83 = __loadI328U($l10);
$t84 = $t83;
if ($t84) { break 1; }
$t85 = __loadF64($l3);
$t86 = (((int)(($t85 <= (0.001)))) === 0);
if ($t86) { break 1; }
$t87 = __loadF64($l1);
__storeF64($l1, $l14 + $t87);
} while (false);
$l11 = __add64($l11, -1);
$l4 = __add64($l4, -1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1407793826, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1407793826, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1407793826, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t88 = (((int)(($l13 === 0))) === 0);
if ($t88) { break 3; }
break 4;
} while (false);
F41::run(1407793826, 244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t89 = ($l13 === 0);
if ($t89) { break 2; }
} while (false);
F70::run($l12);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
}
}
