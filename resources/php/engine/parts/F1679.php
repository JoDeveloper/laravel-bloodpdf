<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1679 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l6 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
__storeI64($l6 + 488, 0);
__storeF64($l6 + 472, $l3);
__storeF64($l6 + 464, $l5);
__storeF64($l6 + 456, $l4);
__storeF64($l6 + 448, $l3);
__storeF64($l6 + 440, $l3);
__storeI64($l6 + 496, 0);
__storeI64($l6 + 520, 0);
__storeI64($l6 + 512, 4624971637328130867);
__storeI64($l6 + 504, 4624971637328130867);
__storeI64($l6 + 528, 0);
$l8 = 0;
__storeI328($l6 + 536, 0);
__storeF64($l6 + 480, $l3 * (0.5));
$l9 = ($l1 + 24) & 0xFFFFFFFF;
$l10 = 255;
$l11 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l9 + (__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l2 !== $l7);
if ($t0) { break 1; }
$l8 = (((($l10 << (24 & 31)) & 0xFFFFFFFF) | ((($l8 & 255) << (16 & 31)) & 0xFFFFFFFF)) | ((($l11 & 255) << (8 & 31)) & 0xFFFFFFFF)) | ($l12 & 255);
$l14 = ($l0 + 185) & 0xFFFFFFFF;
$l15 = ($l0 + 17) & 0xFFFFFFFF;
$l16 = ($l0 + 41) & 0xFFFFFFFF;
$l17 = ($l0 + 65) & 0xFFFFFFFF;
$l18 = ($l0 + 89) & 0xFFFFFFFF;
$l19 = ($l0 + 113) & 0xFFFFFFFF;
$l20 = ($l0 + 137) & 0xFFFFFFFF;
$l21 = ($l0 + 161) & 0xFFFFFFFF;
$l22 = ($l0 + 168) & 0xFFFFFFFF;
$l23 = ($l0 + 24) & 0xFFFFFFFF;
$l24 = ($l0 + 48) & 0xFFFFFFFF;
$l25 = ($l0 + 72) & 0xFFFFFFFF;
$l26 = ($l0 + 96) & 0xFFFFFFFF;
$l27 = ($l0 + 120) & 0xFFFFFFFF;
$l28 = ($l0 + 144) & 0xFFFFFFFF;
$l29 = ($l0 + 192) & 0xFFFFFFFF;
$l9 = ($l0 + 288) & 0xFFFFFFFF;
$l10 = ($l0 + 272) & 0xFFFFFFFF;
$l11 = ($l0 + 256) & 0xFFFFFFFF;
$l12 = ($l0 + 240) & 0xFFFFFFFF;
$l30 = ($l6 + 87) & 0xFFFFFFFF;
$l31 = ($l6 + 329) & 0xFFFFFFFF;
$l32 = ($l6 + 305) & 0xFFFFFFFF;
$l33 = ($l6 + 281) & 0xFFFFFFFF;
$l34 = ($l6 + 257) & 0xFFFFFFFF;
$l35 = ((($l6 + 232) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ($l6 + 312) & 0xFFFFFFFF;
$l37 = ((($l6 + 232) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l38 = ($l6 + 264) & 0xFFFFFFFF;
$l39 = (($l6 + 232) & 0xFFFFFFFF) | 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l2 === 0);
if ($t1) { break 2; }
F2387::run(($l6 + 56) & 0xFFFFFFFF, $l1, 0, 0);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
__storeI64($l6 + 432, $l7);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 424, $t3);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 416, $t4);
$l13 = ($l1 + 24) & 0xFFFFFFFF;
do {
do {
$t5 = F66::run(($l6 + 416) & 0xFFFFFFFF, 1241056);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
$t7 = F1047::run($l12, $l11, $l10, $l9, ($l6 + 416) & 0xFFFFFFFF, $l13, $l8, ($l6 + 440) & 0xFFFFFFFF, 0);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = ($l7 < 1);
if ($t9) { break 2; }
F64::run(($l6 + 416) & 0xFFFFFFFF);
break 2;
} while (false);
$t10 = F1043::run(($l6 + 416) & 0xFFFFFFFF);
$l40 = $t10;
do {
$t11 = ($l7 < 1);
if ($t11) { break 1; }
F64::run(($l6 + 416) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t12 = ($l40 + 4294967278) & 0xFFFFFFFF;
if ($t12 === 0) { break 4; } elseif ($t12 === 1) { break 1; } elseif ($t12 === 2) { break 3; } elseif ($t12 === 3) { break 3; } elseif ($t12 === 4) { break 3; } elseif ($t12 === 5) { break 3; } elseif ($t12 === 6) { break 1; } elseif ($t12 === 7) { break 3; } elseif ($t12 === 8) { break 3; } elseif ($t12 === 9) { break 3; } elseif ($t12 === 10) { break 3; } elseif ($t12 === 11) { break 6; } elseif ($t12 === 12) { break 6; } elseif ($t12 === 13) { break 6; } elseif ($t12 === 14) { break 6; } elseif ($t12 === 15) { break 6; } elseif ($t12 === 16) { break 5; } elseif ($t12 === 17) { break 6; } elseif ($t12 === 18) { break 6; } elseif ($t12 === 19) { break 6; } elseif ($t12 === 20) { break 6; } elseif ($t12 === 21) { break 5; } else { break 2; }
} while (false);
F1053::run(($l6 + 232) & 0xFFFFFFFF, $l13, ($l6 + 440) & 0xFFFFFFFF);
if (($addr = $l39) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 80, $t13);
if (($addr = $l39 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 88, $t14);
if (($addr = $l39 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 95, $t15);
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 408, $t16);
if (($addr = $l34 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 411, $t17);
if (($addr = $l38) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 392, $t18);
if (($addr = $l38 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 400, $t19);
if (($addr = $l33) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 384, $t20);
if (($addr = $l33 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 387, $t21);
if (($addr = $l6 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l41 = $t22;
if (($addr = $l6 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t23;
if (($addr = $l6 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t24;
if (($addr = $l37 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 376, $t25);
if (($addr = $l37) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 368, $t26);
if (($addr = $l32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 360, $t27);
if (($addr = $l32 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 363, $t28);
if (($addr = $l36) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 344, $t29);
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 352, $t30);
if (($addr = $l31) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 336, $t31);
if (($addr = $l31 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 339, $t32);
$t33 = ($l13 !== 1);
if ($t33) { break 5; }
if (($addr = $l6 + 304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t34;
if (($addr = $l6 + 328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l43 = $t35;
do {
$t36 = ($l40 !== 19);
if ($t36) { break 1; }
do {
$t37 = (($l41 & 255) === 0);
if ($t37) { break 1; }
__storeI328($l0 + 16, $l41);
if (($addr = $l6 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l15, $t38);
if (($addr = $l6 + 411) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l15 + 3, $t39);
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t40);
if (($addr = $l30) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t41);
} while (false);
do {
$t42 = (($l42 & 255) === 0);
if ($t42) { break 1; }
if (($addr = $l6 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 8, $t43);
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23, $t44);
__storeI328($l0 + 40, $l42);
if (($addr = $l6 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l16, $t45);
if (($addr = $l6 + 387) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l16 + 3, $t46);
} while (false);
do {
$t47 = (($l13 & 255) === 0);
if ($t47) { break 1; }
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 8, $t48);
if (($addr = $l6 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24, $t49);
__storeI328($l0 + 64, $l13);
if (($addr = $l6 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l17, $t50);
if (($addr = $l6 + 363) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l17 + 3, $t51);
} while (false);
$t52 = (($l43 & 255) === 0);
if ($t52) { break 6; }
if (($addr = $l6 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 8, $t53);
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25, $t54);
__storeI328($l0 + 88, $l43);
if (($addr = $l6 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l18, $t55);
if (($addr = $l6 + 339) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l18 + 3, $t56);
break 6;
} while (false);
do {
$t57 = (($l41 & 255) === 0);
if ($t57) { break 1; }
__storeI328($l0 + 112, $l41);
if (($addr = $l6 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19, $t58);
if (($addr = $l6 + 411) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19 + 3, $t59);
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t60);
if (($addr = $l30) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t61);
} while (false);
do {
$t62 = (($l42 & 255) === 0);
if ($t62) { break 1; }
if (($addr = $l6 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 8, $t63);
if (($addr = $l6 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t64);
__storeI328($l0 + 136, $l42);
if (($addr = $l6 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l20, $t65);
if (($addr = $l6 + 387) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l20 + 3, $t66);
} while (false);
do {
$t67 = (($l13 & 255) === 0);
if ($t67) { break 1; }
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t68);
if (($addr = $l6 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t69);
__storeI328($l0 + 160, $l13);
if (($addr = $l6 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21, $t70);
if (($addr = $l6 + 363) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21 + 3, $t71);
} while (false);
$t72 = (($l43 & 255) === 0);
if ($t72) { break 5; }
if (($addr = $l6 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t73);
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t74);
__storeI328($l0 + 184, $l43);
if (($addr = $l6 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l14, $t75);
if (($addr = $l6 + 339) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l14 + 3, $t76);
break 5;
} while (false);
$l40 = ($l40 + 4294967150) & 0xFFFFFFFF;
$t77 = ($l40 >= 4);
if ($t77) { break 4; }
__storeI328($l6 + 224, 0);
__storeI64($l6 + 216, 0);
__storeI64($l6 + 208, 0);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 192, 0);
__storeI328($l6 + 200, 0);
F2476::run(($l6 + 208) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF, $l13, ($l6 + 440) & 0xFFFFFFFF);
if (($addr = $l6 + 224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t78;
do {
do {
do {
do {
$t79 = $l40;
if ($t79 === 0) { break 1; } elseif ($t79 === 1) { break 2; } elseif ($t79 === 2) { break 3; } else { break 4; }
} while (false);
do {
$t80 = (($l13 & 255) === 0);
if ($t80) { break 1; }
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 16, $t81);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 8, $t82);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25, $t83);
} while (false);
if (($addr = $l6 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = ($t84 === 0);
if ($t85) { break 7; }
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 16, $t86);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 8, $t87);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23, $t88);
break 7;
} while (false);
do {
$t89 = (($l13 & 255) === 0);
if ($t89) { break 1; }
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t90);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t91);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t92);
} while (false);
if (($addr = $l6 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
$t94 = ($t93 === 0);
if ($t94) { break 6; }
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 16, $t95);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 8, $t96);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24, $t97);
break 6;
} while (false);
do {
$t98 = (($l13 & 255) === 0);
if ($t98) { break 1; }
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t99);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t100);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t101);
} while (false);
if (($addr = $l6 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$t103 = ($t102 === 0);
if ($t103) { break 5; }
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 16, $t104);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 8, $t105);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t106);
break 5;
} while (false);
do {
$t107 = (($l13 & 255) === 0);
if ($t107) { break 1; }
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t108);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t109);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t110);
} while (false);
if (($addr = $l6 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
$t112 = ($t111 === 0);
if ($t112) { break 4; }
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t113);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t114);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t115);
break 4;
} while (false);
F891::run(($l6 + 232) & 0xFFFFFFFF, $l13, ($l6 + 440) & 0xFFFFFFFF);
if (($addr = $l6 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = ($t116 !== 1);
if ($t117) { break 3; }
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 176, $t118);
if (($addr = $l34 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 179, $t119);
if (($addr = $l6 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t120;
$t121 = ($l13 === 0);
if ($t121) { break 3; }
if (($addr = $l6 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t122;
if (($addr = $l6 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t123;
do {
do {
do {
do {
do {
do {
do {
do {
$t124 = ($l40 + 4294967276) & 0xFFFFFFFF;
if ($t124 === 0) { break 1; } elseif ($t124 === 1) { break 2; } elseif ($t124 === 2) { break 3; } elseif ($t124 === 3) { break 4; } elseif ($t124 === 4) { break 8; } elseif ($t124 === 5) { break 5; } elseif ($t124 === 6) { break 6; } elseif ($t124 === 7) { break 7; } else { break 8; }
} while (false);
__storeF64($l0, $l5);
__storeI328($l0 + 16, $l13);
if (($addr = $l6 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l15, $t125);
if (($addr = $l6 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l15 + 3, $t126);
__storeF64($l0 + 8, $l3);
break 10;
} while (false);
__storeF64($l0 + 24, $l5);
__storeI328($l0 + 40, $l13);
if (($addr = $l6 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l16, $t127);
if (($addr = $l6 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l16 + 3, $t128);
__storeF64($l0 + 32, $l3);
break 9;
} while (false);
__storeF64($l0 + 48, $l5);
__storeI328($l0 + 64, $l13);
if (($addr = $l6 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l17, $t129);
if (($addr = $l6 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l17 + 3, $t130);
__storeF64($l0 + 56, $l3);
break 8;
} while (false);
__storeF64($l0 + 72, $l5);
__storeI328($l0 + 88, $l13);
if (($addr = $l6 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l18, $t131);
if (($addr = $l6 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l18 + 3, $t132);
__storeF64($l0 + 80, $l3);
break 7;
} while (false);
__storeF64($l0 + 96, $l5);
__storeI328($l0 + 112, $l13);
if (($addr = $l6 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19, $t133);
if (($addr = $l6 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19 + 3, $t134);
__storeF64($l0 + 104, $l3);
break 6;
} while (false);
__storeF64($l0 + 120, $l5);
__storeI328($l0 + 136, $l13);
if (($addr = $l6 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l20, $t135);
if (($addr = $l6 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l20 + 3, $t136);
__storeF64($l0 + 128, $l3);
break 5;
} while (false);
__storeF64($l0 + 144, $l5);
__storeI328($l0 + 160, $l13);
if (($addr = $l6 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21, $t137);
if (($addr = $l6 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21 + 3, $t138);
__storeF64($l0 + 152, $l3);
break 4;
} while (false);
__storeF64($l0 + 168, $l5);
__storeI328($l0 + 184, $l13);
if (($addr = $l6 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l14, $t139);
if (($addr = $l6 + 179) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l14 + 3, $t140);
__storeF64($l0 + 176, $l3);
break 3;
} while (false);
F65::run(($l6 + 32) & 0xFFFFFFFF, $l13);
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t141;
__storeI64($l6 + 120, $l44);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 112, $t142);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 104, $t143);
F670::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t144;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t145;
if (($addr = $l6 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l41 = $t146;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t147;
do {
$t148 = ($l44 < 1);
if ($t148) { break 1; }
F64::run(($l6 + 104) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 156, $l41);
__storeI32($l6 + 152, $l40);
__storeI64($l6 + 168, $l7);
__storeI64($l6 + 160, $l45);
$l41 = 0;
do {
$l42 = (int)(($l7 < -6917529027641081856));
$t149 = ((($l42) ? (((($l7 >> 56) & 255)) & 31) : $l45) !== 4);
if ($t149) { break 1; }
$t150 = __loadI32((($l42) ? (($l6 + 152) & 0xFFFFFFFF) : $l40));
$l41 = (int)(($t150 === 1701736302));
} while (false);
do {
$t151 = ($l7 < 1);
if ($t151) { break 1; }
F64::run(($l6 + 152) & 0xFFFFFFFF);
} while (false);
do {
$t152 = ($l41 === 0);
if ($t152) { break 1; }
__storeI64($l29 + 8, 0);
__storeI64($l29, 0);
__storeI328($l0 + 208, 4);
break 3;
} while (false);
F891::run(($l6 + 232) & 0xFFFFFFFF, $l13, ($l6 + 440) & 0xFFFFFFFF);
if (($addr = $l6 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$t154 = ($t153 !== 1);
if ($t154) { break 2; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t155;
__storeI64($l6 + 144, $l7);
if (($addr = $l35 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t156;
__storeI64($l6 + 136, $l45);
if (($addr = $l35) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t157;
__storeI64($l6 + 128, $l44);
__storeI64($l29 + 16, $l7);
__storeI64($l29 + 8, $l45);
__storeI64($l29, $l44);
break 2;
} while (false);
$t158 = F2402::run($l13);
$l7 = $t158;
$t159 = (($l7 & 255) !== 1);
if ($t159) { break 1; }
__storeI6432($l0 + 304, (($l7 >> 8) & 72057594037927935));
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 544) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
$t160 = __loadI64((($l13 + 4294967288) & 0xFFFFFFFF));
$l45 = $t160;
$t161 = __loadI64((($l13 + 4294967280) & 0xFFFFFFFF));
$l40 = (int)(($l45 < -6917529027641081856));
$t162 = ((($l40) ? (((($l45 >> 56) & 255)) & 31) : $t161) !== 5);
if ($t162) { break 1; }
$l34 = ($l13 + 4294967272) & 0xFFFFFFFF;
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t164 = F21::run(($l40) ? $l34 : $t163, 1053372, 5);
$t165 = $t164;
if ($t165) { break 1; }
$t166 = F2402::run($l13);
$l45 = $t166;
$t167 = (($l45 & 255) === 1);
if ($t167) { break 2; }
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l10 = (((($l45 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l8 = (((($l45 >> 24) & 1099511627775)) & 0xFFFFFFFF);
$l11 = (((($l45 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l12 = (((($l45 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
continue 1;
}
}
}
