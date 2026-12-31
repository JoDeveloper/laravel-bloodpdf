<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1527 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
$t0 = __loadI64($l2 + 8);
$l11 = $t0;
$t1 = (((int)(($l11 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l2);
$t3 = __loadI64($l2 + 8);
$t4 = __loadI64($l2 + 16);
F142::run($t2, $t3, $t4);
break 2;
} while (false);
$t5 = __loadF64($l1 + 824);
$l12 = $t5;
$t6 = __loadF64($l1 + 840);
$l13 = $t6;
F761::run(($l10 + 424) & 0xFFFFFFFF, $l1, $l12, $l13);
$t7 = __loadF64($l10 + 424);
$t8 = __loadI328U($l10 + 436);
$t9 = F810::run($t7, $t8);
$l14 = $t9;
$t10 = __loadF64($l10 + 440);
$t11 = __loadI328U($l10 + 452);
$t12 = F810::run($t10, $t11);
$l15 = $t12;
$t13 = __loadF64($l10 + 456);
$t14 = __loadI328U($l10 + 468);
$t15 = F810::run($t13, $t14);
$l16 = $t15;
$t16 = __loadF64($l10 + 472);
$t17 = __loadI328U($l10 + 484);
$t18 = F810::run($t16, $t17);
$l17 = $t18;
$t19 = __loadF64($l1 + 808);
$l18 = $t19;
$t20 = __loadF64($l10 + 544);
$l19 = $t20;
$t21 = __loadF64($l10 + 560);
$l20 = $t21;
$t22 = __loadF64($l10 + 512);
$l21 = $t22;
$t23 = __loadF64($l10 + 528);
$l22 = $t23;
$l23 = 0;
$l24 = 0;
F138::run(($l10 + 64) & 0xFFFFFFFF, 0, 0, 0, 16, $l11, 0, 607748155);
$l12 = ($l12 - $l22) - $l21;
$l25 = (($l12 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.0) : $l12) : (0.0);
$l12 = ((($l25 - $l17) - $l15) - $l20) - $l19;
$l26 = (($l12 < (0.0))) ? (0.5) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.5) : (((($l12 > (0.0))) ? $l12 : (0.0)) + (0.5)));
$l27 = $l18 + $l22;
$l28 = $l20 + ($l17 + $l27);
$l29 = (__ltu64($l11, $l4)) ? $l11 : $l4;
$l30 = ($l10 + 472) & 0xFFFFFFFF;
$l31 = ($l10 + 456) & 0xFFFFFFFF;
$l32 = ((($l10 + 424) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$t24 = __loadI32($l2);
$l33 = $t24;
$t25 = __loadI32($l10 + 64);
$l34 = $t25;
$t26 = __loadI64($l10 + 80);
$l35 = $t26;
$l19 = 0.0;
$l36 = 0.0;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l37 = ($l24 & 0xFFFFFFFF);
$l38 = __mul32($l37, 104);
$l39 = ($l37 << (4 & 31)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t27 = ($l11 === $l24);
if ($t27) { break 1; }
$l40 = 0;
do {
$t28 = !__ltu64($l24, $l4);
if ($t28) { break 1; }
$t29 = __loadI328U((($l3 + $l37) & 0xFFFFFFFF));
$l40 = $t29;
} while (false);
$t30 = __loadI64($l6 + 136);
$l41 = $t30;
$l42 = ($l33 + $l38) & 0xFFFFFFFF;
$t31 = __loadI32((($l42 + 88) & 0xFFFFFFFF));
$l43 = $t31;
$t32 = !__ltu64($l43, $l41);
if ($t32) { break 2; }
$l44 = __add64($l24, 1);
$t33 = __loadI32($l6 + 128);
$l45 = $t33;
$l43 = ($l45 + (__mul32($l43, 96))) & 0xFFFFFFFF;
$t34 = __loadF64($l43 + 8);
$l12 = $t34;
$l46 = (($l12 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.0) : $l12) : (0.0);
$t35 = __loadF64($l43 + 24);
$l12 = $t35;
$l12 = (($l12 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.0) : $l12) : (0.0);
$t36 = __loadF64($l43 + 16);
$l22 = $t36;
$l21 = (($l22 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l22))[1]) & 9223372036854775807))) ? (0.0) : $l22) : (0.0);
$t37 = __loadF64($l43);
$l22 = $t37;
$l18 = (($l22 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l22))[1]) & 9223372036854775807))) ? (0.0) : $l22) : (0.0);
$t38 = __loadF64((($l42 + 24) & 0xFFFFFFFF));
$l47 = $t38;
$t39 = __loadF64((($l42 + 16) & 0xFFFFFFFF));
$l22 = $t39;
do {
do {
$t40 = (($l40 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t40 === 0) { break 1; } elseif ($t40 === 1) { break 2; } else { break 11; }
} while (false);
$l46 = ($l46 + ($l12 + $l22)) + (6.0);
break 5;
} while (false);
$t41 = (($l23 & 1) === 0);
if ($t41) { break 3; }
$l48 = $l12 + ($l20 + $l22);
$t42 = (((int)(($l48 <= $l26))) === 0);
if ($t42) { break 3; }
$l46 = ($l46 + ($l12 + $l22)) + (6.0);
break 5;
} while (false);
$t43 = __loadF64($l1 + 816);
$t44 = __loadF64($l10 + 520);
$t45 = __loadF64($l10 + 552);
$t46 = __loadF64($l10 + 536);
$l22 = $t46;
$l20 = $l16 + ($t45 + ((($l23 & 1) ? ($l19 + $l36) : $l36) + ($l14 + $l22)));
$l12 = (($l13 + $t43) - $t44) - $l20;
do {
$t47 = (((int)(($l25 > (0.0)))) === 0);
if ($t47) { break 1; }
$t48 = __loadI328U($l10 + 571);
$t49 = (($t48 & 255) === 0);
if ($t49) { break 1; }
$t50 = (((int)(($l20 > (0.0)))) === 0);
if ($t50) { break 1; }
$t51 = __loadI32($l0);
$l43 = $t51;
$t52 = __loadI32($l10 + 568);
$l42 = $t52;
do {
$t53 = __loadI64($l0 + 8);
$l24 = $t53;
$t54 = __loadI64($l0 + 16);
$l4 = $t54;
$t55 = __ltu64($l24, $l4);
if ($t55) { break 1; }
F68::run($l10, $l43, $l24, $l4, 584, 607748155);
$t56 = __loadI32($l10);
$l43 = $t56;
$t57 = __loadI64($l10 + 8);
$l4 = $t57;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l4);
__storeI32($l0, $l43);
} while (false);
$l43 = ($l43 + (__mul32((($l24 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l43 + 80, -4647714812233515008);
__storeI64($l43 + 72, -4647714812233515008);
__storeI64($l43 + 40, 0);
__storeF64($l43 + 32, $l20);
__storeF64($l43 + 24, $l25);
__storeF64($l43 + 16, $l12);
__storeF64($l43 + 8, $l27);
__storeI328($l43, 15);
__storeI64($l43 + 48, 0);
__storeI64($l43 + 56, 0);
__storeI64($l43 + 64, 0);
__storeI64($l43 + 88, 0);
__storeI64($l43 + 96, 0);
__storeI32($l43 + 104, $l42);
__storeI64($l0 + 8, __add64($l24, 1));
} while (false);
do {
$t58 = (((int)(($l14 > (0.0)))) === 0);
if ($t58) { break 1; }
__storeF64($l10 + 184, $l27);
__storeF64($l10 + 200, $l25);
__storeF64($l10 + 208, $l14);
__storeF64($l10 + 192, $l12);
$l18 = ($l14 * (0.5)) + $l12;
F1526::run($l0, ($l10 + 424) & 0xFFFFFFFF, ($l10 + 184) & 0xFFFFFFFF, $l27, $l18, $l27 + $l25, $l18);
} while (false);
do {
$t59 = (((int)(($l16 > (0.0)))) === 0);
if ($t59) { break 1; }
__storeF64($l10 + 152, $l27);
__storeF64($l10 + 176, $l16);
$l18 = ($l20 + $l12) - $l16;
__storeF64($l10 + 160, $l18);
__storeF64($l10 + 168, $l25);
$l18 = ($l16 * (0.5)) + $l18;
F1526::run($l0, $l31, ($l10 + 152) & 0xFFFFFFFF, $l27, $l18, $l27 + $l25, $l18);
} while (false);
do {
$t60 = (((int)(($l17 > (0.0)))) === 0);
if ($t60) { break 1; }
__storeF64($l10 + 128, $l12);
__storeF64($l10 + 144, $l20);
__storeF64($l10 + 136, $l17);
__storeF64($l10 + 120, $l27);
$l18 = ($l17 * (0.5)) + $l27;
F1526::run($l0, $l30, ($l10 + 120) & 0xFFFFFFFF, $l18, $l12, $l18, $l20 + $l12);
} while (false);
$l18 = $l14 + $l12;
do {
$t61 = (((int)(($l15 > (0.0)))) === 0);
if ($t61) { break 1; }
__storeF64($l10 + 96, $l12);
__storeF64($l10 + 104, $l15);
$l19 = ($l27 + $l25) - $l15;
__storeF64($l10 + 88, $l19);
__storeF64($l10 + 112, $l20);
$l19 = ($l15 * (0.5)) + $l19;
F1526::run($l0, $l32, ($l10 + 88) & 0xFFFFFFFF, $l19, $l12, $l19, $l20 + $l12);
} while (false);
$l12 = $l22 + $l18;
$t62 = __loadI64($l2 + 16);
$l4 = $t62;
$l24 = $l11;
$l42 = $l33;
$l43 = $l34;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = ($l24 === 0);
if ($t63) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 216) & 0xFFFFFFFF, $l42, 104);
do {
$t64 = ($l4 !== 0);
if ($t64) { break 1; }
F140::run(($l10 + 216) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 320) & 0xFFFFFFFF, ($l10 + 216) & 0xFFFFFFFF, 104);
$t65 = __loadF64($l43);
$t66 = __loadF64($l10 + 320);
$t67 = __loadF64((($l43 + 8) & 0xFFFFFFFF));
$t68 = __loadF64($l10 + 328);
F360::run(($l10 + 320) & 0xFFFFFFFF, $t65 - $t66, ($l12 + $t67) - $t68, $l7, $l8);
F992::run($l0, ($l10 + 320) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9);
$l24 = __add64($l24, -1);
$l43 = ($l43 + 16) & 0xFFFFFFFF;
$l42 = ($l42 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t69 = ($l35 === 0);
if ($t69) { break 1; }
F70::run($l34);
} while (false);
$t70 = __loadI64(0 + 437080);
$l24 = $t70;
$l44 = $l24 & 4294967295;
__storeI64(0 + 437080, ((($l44 === 4294967295)) ? 4294967295 : (__add64($l44, 1))) | ($l24 & -4294967296));
F142::run($l33, ($l33) ? ((($l4 === 0)) ? $l11 : 0) : $l11, $l4);
__storeI6432(0 + 437080, $l24);
break 10;
} while (false);
F41::run(303874077, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t71 = !__ltu64($l44, $l29);
if ($t71) { break 6; }
$t72 = __loadI328U((((($l3 + $l37) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF));
$t73 = ($t72 === 0);
if ($t73) { break 6; }
$t74 = __loadI32((($l42 + 192) & 0xFFFFFFFF));
$l43 = $t74;
$t75 = !__ltu64($l43, $l41);
if ($t75) { break 5; }
$l46 = ($l46 + ($l12 + $l22)) + (6.0);
$t76 = __loadF64((($l45 + (__mul32($l43, 96))) & 0xFFFFFFFF) + 24);
$l48 = $t76;
$t77 = __loadF64((($l42 + 120) & 0xFFFFFFFF));
$t78 = (((int)((($l46 + (((($l48 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l48))[1]) & 9223372036854775807))) ? (0.0) : $l48) : (0.0)) + $t77)) <= $l26))) === 0);
if ($t78) { break 6; }
} while (false);
$t79 = (($l23 & 1) === 0);
if ($t79) { break 3; }
$l48 = $l12 + ($l20 + $l22);
} while (false);
do {
$t80 = (((int)(($l48 <= $l26))) === 0);
if ($t80) { break 1; }
$l22 = $l36 + $l18;
$l12 = ($l28 + $l20) + $l12;
do {
$t81 = __ltu64($l24, $l35);
if ($t81) { break 1; }
F68::run(($l10 + 48) & 0xFFFFFFFF, $l34, $l24, $l35, 16, 607748155);
$t82 = __loadI32($l10 + 48);
$l34 = $t82;
$t83 = __loadI64($l10 + 56);
$l35 = $t83;
} while (false);
$l43 = ($l34 + $l39) & 0xFFFFFFFF;
__storeF64($l43, $l12);
__storeF64((($l43 + 8) & 0xFFFFFFFF), $l22);
$l24 = __add64($l24, 1);
$l38 = ($l38 + 104) & 0xFFFFFFFF;
$l39 = ($l39 + 16) & 0xFFFFFFFF;
$l23 = 1;
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l20 = $l20 + $l46;
$t84 = F55::run($l19, $l21 + ($l18 + $l47));
$l19 = $t84;
continue 2;
} while (false);
break;
}
$l36 = $l19 + $l36;
} while (false);
$l20 = $l46;
$l22 = $l18 + $l36;
do {
$t85 = __ltu64($l24, $l35);
if ($t85) { break 1; }
F68::run(($l10 + 32) & 0xFFFFFFFF, $l34, $l24, $l35, 16, 607748155);
$t86 = __loadI32($l10 + 32);
$l34 = $t86;
$t87 = __loadI64($l10 + 40);
$l35 = $t87;
} while (false);
$l43 = ($l34 + (($l37 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l43 + 8, $l22);
__storeF64($l43, $l28 + $l12);
$l19 = $l21 + ($l18 + $l47);
$l23 = 1;
$l24 = $l44;
continue 3;
} while (false);
F41::run(303874077, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l44 = __add64($l24, 1);
$l43 = $l23 & 1;
$l22 = (($l43) ? ($l19 + $l36) : $l36) + $l18;
do {
$t88 = __ltu64($l24, $l35);
if ($t88) { break 1; }
F68::run(($l10 + 16) & 0xFFFFFFFF, $l34, $l24, $l35, 16, 607748155);
$t89 = __loadI32($l10 + 16);
$l34 = $t89;
$t90 = __loadI64($l10 + 24);
$l35 = $t90;
} while (false);
$l20 = ($l43) ? (0.0) : $l20;
$l19 = ($l43) ? (0.0) : $l19;
$l43 = ($l34 + (($l37 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l43 + 8, $l22);
__storeF64($l43, $l28 + $l12);
$l36 = $l21 + ($l22 + $l47);
$l23 = 0;
$l24 = $l44;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l10 + 576) & 0xFFFFFFFF;
}
}
