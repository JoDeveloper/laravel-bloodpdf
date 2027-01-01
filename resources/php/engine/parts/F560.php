<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F560 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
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
$l45 = 0.0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0;
$l52 = 0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0.0;
$l80 = 0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0;
$l91 = 0.0;
$l92 = 0;
$l93 = 0;
$l94 = 0.0;
$l95 = 0.0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0.0;
$l101 = 0;
$l102 = 0.0;
$l103 = 0.0;
$l104 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 10880) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
__storeI3216($l11 + 568, 0);
__storeI64($l11 + 560, 0);
__storeI64($l11 + 552, 0);
__storeI64($l11 + 544, 0);
__fill($__bloodpdfEngineM, ($l11 + 296) & 0xFFFFFFFF, 0, 144);
__storeI64($l11 + 684, 0);
__storeI32($l11 + 680, 1097352);
__storeI64($l11 + 692, 0);
__storeI32($l11 + 700, 0);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
$l14 = $l13;
$t4 = (($l14 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
F48::run(1903025958, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($t5 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t7 = (($t6 & 6) !== 2);
if ($t7) { break 1; }
$l12 = 0;
F561::run($l0, $l1, $l2, 0, 0.0, $l6, $l7, $l8, $l9, $l10);
break 2;
} while (false);
if (($addr = $l1 + 110) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t8;
$l16 = 0;
$l17 = ($l1 + 8) & 0xFFFFFFFF;
$l18 = ($l0 + 1304) & 0xFFFFFFFF;
$t9 = F562::run($l17, $l18, 0);
$l19 = $t9;
$t10 = F563::run($l17, $l18, 0);
$l20 = $t10;
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = !(($l14 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t13 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l21 + 2996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t14;
$t15 = __loadI32((($l21 + 3000) & 0xFFFFFFFF));
$l23 = $t15;
if (($addr = $l21 + 3085) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t16;
if (($addr = $l21 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t17;
if (($addr = $l21 + 3070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t18;
if (($addr = $l21 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t19;
do {
$t20 = F168::run($l21);
$t21 = $t20 & 1;
if ($t21) { break 1; }
$t22 = __loadI64((($l21 + 1936) & 0xFFFFFFFF));
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
$t24 = F546::run($l21);
$t25 = $t24 & 1;
if ($t25) { break 1; }
$t26 = __loadI328U((($l21 + 3038) & 0xFFFFFFFF));
$t27 = $t26;
if ($t27) { break 1; }
$t28 = __loadF64((($l21 + 2792) & 0xFFFFFFFF));
$t29 = ($t28 < (0.999));
if ($t29) { break 1; }
$l16 = 1;
} while (false);
$l19 = $l19 & 255;
$l28 = $l20 & 255;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t30;
$t31 = F564::run($l21);
$l30 = $t31;
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = ($l0 + 2144) & 0xFFFFFFFF;
$t33 = F565::run($t32, $l31);
$l32 = $t33;
if (($addr = $l0 + 3200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t34;
do {
do {
if (($addr = $l1 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t35;
$t36 = ($l21 === 4294967295);
if ($t36) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = !(($l21 ^ \PHP_INT_MIN) < ($t37 ^ \PHP_INT_MIN));
if ($t38) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t40 = __loadF64((((($t39 + ((($l21 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF));
$l34 = $t40;
$t41 = ($l34 > (0.5));
if ($t41) { break 2; }
} while (false);
$l34 = $l33;
} while (false);
$t42 = F416::run($l19);
$l20 = $t42;
$t43 = F416::run($l28);
$l35 = $t43;
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t44;
$t45 = !(($l14 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t45) { break 2; }
$l37 = 0;
do {
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t46;
$t47 = __loadI328U((((($l38 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$l39 = 1;
break 2;
} while (false);
$l39 = 1;
do {
$t49 = ($l15 + 4294967295) & 0xFFFFFFFF;
if ($t49 === 0) { break 2; } elseif ($t49 === 1) { break 1; } elseif ($t49 === 2) { break 2; } else { break 1; }
} while (false);
$l39 = 1;
$t50 = F566::run($l17, $l18);
$t51 = $t50 & 1;
if ($t51) { break 1; }
$l39 = ($l36 & 0xFFFFFFFF);
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t52;
$l40 = 0;
$l21 = $l17;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l13;
$t53 = ($l12 >= $l39);
if ($t53) { break 8; }
do {
do {
$t54 = ($l40 === 32);
if ($t54) { break 1; }
$t55 = __loadI64((($l21 + 40) & 0xFFFFFFFF));
$l14 = $t55;
$t56 = ($l14 === 0);
if ($t56) { break 1; }
if (($addr = $l21 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t58 = $t57;
if ($t58) { break 1; }
if (($addr = $l21 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l14 === 0);
if ($t60) { break 5; }
$t61 = __loadI32((($l21 + 84) & 0xFFFFFFFF));
$l13 = $t61;
$t62 = ($l13 >= $l39);
if ($t62) { break 12; }
do {
$l37 = ($l38 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l37 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$t64 = (($t63 & 6) === 2);
if ($t64) { break 1; }
if (($addr = $l37 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = $t65;
if ($t66) { break 1; }
$t67 = F566::run($l21, $l18);
$t68 = (($t67 & 1) === 0);
if ($t68) { break 4; }
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l21 = ($l21 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l21 = ($l38 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t69 = __loadI64((($l21 + 2352) & 0xFFFFFFFF));
$l14 = $t69;
__storeI64($l11 + 5128, $l14);
$t70 = __loadI64((($l21 + 2344) & 0xFFFFFFFF));
__storeI64($l11 + 5120, $t70);
$t71 = __loadI64((($l21 + 2336) & 0xFFFFFFFF));
__storeI64($l11 + 5112, $t71);
$l21 = ($l11 + 5112) & 0xFFFFFFFF;
do {
$t72 = ($l14 > 0);
if ($t72) { break 1; }
$t73 = ($l14 !== -5764607523034234880);
if ($t73) { break 6; }
} while (false);
F73::run(($l11 + 5112) & 0xFFFFFFFF);
break 4;
} while (false);
$l40 = ($l40 + 1) & 0xFFFFFFFF;
do {
if (($addr = $l21 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
$t75 = ($t74 + 4294967295) & 0xFFFFFFFF;
if ($t75 === 0) { break 1; } elseif ($t75 === 1) { continue 2; } elseif ($t75 === 2) { break 1; } else { continue 2; }
} while (false);
break;
}
$l21 = ($l38 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t76 = __loadI64((($l21 + 2352) & 0xFFFFFFFF));
$l14 = $t76;
__storeI64($l11 + 5128, $l14);
$t77 = __loadI64((($l21 + 2344) & 0xFFFFFFFF));
__storeI64($l11 + 5120, $t77);
$t78 = __loadI64((($l21 + 2336) & 0xFFFFFFFF));
__storeI64($l11 + 5112, $t78);
$l21 = ($l11 + 5112) & 0xFFFFFFFF;
do {
$t79 = ($l14 > 0);
if ($t79) { break 1; }
$t80 = ($l14 !== -5764607523034234880);
if ($t80) { break 4; }
} while (false);
F73::run(($l11 + 5112) & 0xFFFFFFFF);
break 2;
} while (false);
$l21 = ($l38 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t81 = __loadI64((($l21 + 2352) & 0xFFFFFFFF));
$l14 = $t81;
__storeI64($l11 + 5128, $l14);
$t82 = __loadI64((($l21 + 2344) & 0xFFFFFFFF));
__storeI64($l11 + 5120, $t82);
$t83 = __loadI64((($l21 + 2336) & 0xFFFFFFFF));
__storeI64($l11 + 5112, $t83);
$l21 = ($l11 + 5112) & 0xFFFFFFFF;
do {
$t84 = ($l14 > 0);
if ($t84) { break 1; }
$t85 = ($l14 !== -5764607523034234880);
if ($t85) { break 3; }
} while (false);
F73::run(($l11 + 5112) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 5128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t86;
} while (false);
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 688, $t87);
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 680, $t88);
__storeI64($l11 + 696, $l14);
F567::run($l0, ($l11 + 680) & 0xFFFFFFFF);
$l39 = (int)(($l14 < 1));
$l37 = 1;
} while (false);
F568::run($l0, $l19);
do {
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t90;
$l42 = (($l41 === 0)) ? 1298688 : $t89;
$t91 = F569::run($l0, $l1, $l42, $l41, $l5, $l8, $l9, $l10);
$t92 = (($t91 & 1) === 0);
if ($t92) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
$t94 = (($t93 & 255) === 0);
if ($t94) { break 1; }
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t96;
$t97 = (($l21 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN));
if ($t97) { break 1; }
F48::run(1903025958, 313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t99 = __loadF64((((($t98 + ((($l21 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF));
$l32 = $t99;
do {
do {
if (($addr = $l1 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t100;
$t101 = ($l21 === 4294967295);
if ($t101) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = !(($l21 ^ \PHP_INT_MIN) < ($t102 ^ \PHP_INT_MIN));
if ($t103) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t105 = __loadF64((((($t104 + ((($l21 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF));
$l34 = $t105;
$t106 = ($l34 > (0.5));
if ($t106) { break 2; }
} while (false);
$l34 = $l32;
} while (false);
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t108 = F565::run($t107, $l31);
$l32 = $t108;
} while (false);
$l43 = ($l0 + 2616) & 0xFFFFFFFF;
do {
do {
do {
do {
$t109 = ((($l20 | $l35) & 1) === 0);
if ($t109) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t110;
__storeI328($l1, 0);
$t111 = ($l21 === 0);
if ($t111) { break 3; }
__copy($__bloodpdfEngineM, ($l11 + 576) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
do {
$t112 = (($l20 & 1) === 0);
if ($t112) { break 1; }
F404::run(($l11 + 576) & 0xFFFFFFFF, $l18, 0);
} while (false);
do {
$t113 = (($l35 & 1) === 0);
if ($t113) { break 1; }
F570::run(($l11 + 576) & 0xFFFFFFFF, $l18, 0);
} while (false);
$l21 = ($l1 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l11 + 144) & 0xFFFFFFFF, ($l11 + 576) & 0xFFFFFFFF, 104);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t114 = \ord($__bloodpdfEngineM[$addr]);
$t115 = ($t114 !== 1);
if ($t115) { break 1; }
F571::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l21, ($l11 + 137) & 0xFFFFFFFF, 111);
break 2;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = ($t116 === 0);
if ($t117) { break 2; }
} while (false);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t118;
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t119;
$l44 = $l38;
$t120 = ($l15 === 4);
if ($t120) { break 2; }
break 10;
} while (false);
$l21 = 1;
$l20 = 0;
$t121 = $l39;
if ($t121) { break 8; }
F64::run(($l11 + 680) & 0xFFFFFFFF);
break 8;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t122;
$t123 = !(($l44 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t123) { break 5; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t124;
$t125 = __loadI328U((((($l20 + ((($l38 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3038) & 0xFFFFFFFF));
$t126 = $t125;
if ($t126) { break 8; }
$t127 = (($l26 & 255) < 2);
if ($t127) { break 8; }
if (($addr = $l1 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t128 + 84) & 0xFFFFFFFF;
$l35 = ($l14 & 0xFFFFFFFF);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t129;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t130;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l40 + (__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = $l13;
$t131 = ($l36 === $l14);
if ($t131) { break 10; }
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t132;
$t133 = ($l19 >= $l35);
if ($t133) { break 8; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l13 = ($l21 + 104) & 0xFFFFFFFF;
$t134 = __loadI328U((((($l20 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t135 = ($t134 > 1);
if ($t135) { continue 1; }
break;
}
$l21 = ($l21 + 4294967212) & 0xFFFFFFFF;
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = ($t136 + $t137) - $l45;
$t138 = ($l29 > $l33);
if ($t138) { continue 1; }
$t139 = ($l33 != $l33);
if ($t139) { continue 1; }
$l29 = (($l29 == $l33)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l33))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1]) : $l33;
continue 1;
}
} while (false);
F48::run(1903025958, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 255);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1966535251, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1966535251, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 383);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l40 = 0;
$l12 = 0;
$l46 = 1;
$l19 = 0;
break 2;
} while (false);
$l40 = 0;
$l19 = 0;
do {
do {
do {
do {
do {
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = (int)(($t140 === 0));
$t141 = (($l16 & ($l46 & ((int)(($l15 === 0))))) !== 1);
if ($t141) { break 1; }
$l19 = 1;
if (($addr = $l1 + 108) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t143 = ($t142 === 0);
if ($t143) { break 1; }
$l19 = 0;
if (($addr = $l0 + 3256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t144 = \ord($__bloodpdfEngineM[$addr]);
$t145 = ((($l30 | $t144) & 1) === 0);
if ($t145) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = !(($l44 ^ \PHP_INT_MIN) < ($t146 ^ \PHP_INT_MIN));
if ($t147) { break 2; }
do {
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t148 + ((($l38 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l21 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
$t150 = ($t149 !== 1);
if ($t150) { break 1; }
if (($addr = $l21 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t151 * $t152;
break 2;
} while (false);
if (($addr = $l21 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t153;
} while (false);
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t155;
$t156 = !(($l21 ^ \PHP_INT_MIN) < ($t154 ^ \PHP_INT_MIN));
if ($t156) { break 3; }
$l19 = 0;
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t157 + ((($l21 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l21 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t162 = (((int)(($l29 > (($t158 + ($t159 + ($l33 + ($t160 + $t161)))) + (0.02))))) === 0);
if ($t162) { break 1; }
$l19 = 1;
} while (false);
do {
do {
if (($addr = $l1 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t163;
$t164 = ($l21 !== 4294967295);
if ($t164) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l12 = 0;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t166 = !(($l21 ^ \PHP_INT_MIN) < ($t165 ^ \PHP_INT_MIN));
if ($t166) { break 1; }
$l40 = 1;
do {
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = (($l21 * 696) & 0xFFFFFFFF);
$l13 = ($t167 + $l21) & 0xFFFFFFFF;
$t168 = __loadI64((($l13 + 464) & 0xFFFFFFFF));
$t169 = ($t168 !== 0);
if ($t169) { break 1; }
$t170 = __loadI64((($l13 + 488) & 0xFFFFFFFF));
$l40 = (int)(($t170 !== 0));
} while (false);
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t172 = __loadI32((((($t171 + $l21) & 0xFFFFFFFF) + 660) & 0xFFFFFFFF));
$l12 = $l16 & ((int)(($t172 > 1)));
} while (false);
$t173 = F572::run($l17);
$l20 = $t173;
do {
$t174 = ($l37 === 0);
if ($t174) { break 1; }
if (($addr = $l11 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 264, $t175);
if (($addr = $l11 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 256, $t176);
if (($addr = $l11 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 248, $t177);
break 5;
} while (false);
do {
$t178 = $l39;
if ($t178) { break 1; }
F64::run(($l11 + 680) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t179;
__storeI64($l11 + 264, $l14);
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 256, $t180);
if (($addr = $l0 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 248, $t181);
$t182 = ($l14 > 0);
if ($t182) { break 3; }
$t183 = ($l14 === -5764607523034234880);
if ($t183) { break 3; }
break 4;
} while (false);
F48::run(1903025958, 464);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 473);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l11 + 248) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t184;
$t185 = F573::run($l17, $l18, ($l11 + 248) & 0xFFFFFFFF);
$l21 = $t185;
do {
$t186 = ($l14 < 1);
if ($t186) { break 1; }
F64::run(($l11 + 248) & 0xFFFFFFFF);
} while (false);
$l21 = $l21 ^ 1;
} while (false);
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t187 = \ord($__bloodpdfEngineM[$addr]);
$t188 = ($t187 !== 1);
if ($t188) { break 1; }
if (($addr = $l0 + 3255) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t189 = \ord($__bloodpdfEngineM[$addr]);
$t190 = (($t189 & 1) === 0);
if ($t190) { break 1; }
__storeI328($l0 + 3255, 0);
$t191 = F414::run($l0);
$t192 = (((int)(($l32 <= $t191))) === 0);
if ($t192) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l32 + $t193);
} while (false);
$t194 = F414::run($l0);
$l32 = $t194;
$t195 = F403::run($l0);
$l47 = $t195;
$l35 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t197 = (((int)(($t196 === 0))) === 0);
if ($t197) { break 1; }
$l45 = 0.0;
$l38 = 0;
break 2;
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t199;
$t200 = !(($l13 ^ \PHP_INT_MIN) < ($t198 ^ \PHP_INT_MIN));
if ($t200) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t201 + ((($l13 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F574::run(($l11 + 5112) & 0xFFFFFFFF, $l0, $l1, $t202, $t203, $t204);
if (($addr = $l11 + 5136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t205 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t205;
$l45 = 0.0;
if (($addr = $l11 + 5112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t206 - $t207;
$t208 = (((int)(($l33 >= (0.0)))) === 0);
if ($t208) { break 1; }
$l45 = $l33;
$t209 = ($l33 != (0.0));
if ($t209) { break 1; }
$l45 = 0.0;
} while (false);
$l33 = $l32 + (0.02);
do {
$l13 = $l21 ^ 1;
$t210 = $l13 & 1;
if ($t210) { break 1; }
$t211 = (((int)(($l29 <= $l33))) === 0);
if ($t211) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t212 = \ord($__bloodpdfEngineM[$addr]);
$t213 = (($t212 & 255) === 0);
if ($t213) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t215 = F575::run($l0, $l17, $l32 + $t214);
$l35 = $t215;
} while (false);
$l45 = $l29 + $l45;
do {
$t216 = ($l35 | $l13) & 1;
if ($t216) { break 1; }
$t217 = (((int)(($l45 <= $l33))) === 0);
if ($t217) { break 1; }
F576::run($l0, $l1, $l2);
$t218 = ($l37 === 0);
if ($t218) { break 8; }
__storeI328($l0 + 3253, 1);
break 8;
} while (false);
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t219;
do {
$t220 = ((($l20 & ($l21 & $l38)) & 1) === 0);
if ($t220) { break 1; }
$t221 = $l16 & 1;
if ($t221) { break 1; }
$t222 = (((int)(($l45 <= ($l47 + (0.02))))) === 0);
if ($t222) { break 1; }
F417::run($l0);
F576::run($l0, $l1, $l2);
$t223 = ($l37 === 0);
if ($t223) { break 8; }
__storeI328($l0 + 3253, 1);
break 8;
} while (false);
$t224 = ($l13 | $l16) & 1;
if ($t224) { break 6; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t227 = (((int)(($t225 > ($t226 + (0.02))))) === 0);
if ($t227) { break 6; }
do {
$t228 = ($l29 > $l33);
if ($t228) { break 1; }
$t229 = (($l35 & 1) === 0);
if ($t229) { break 6; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t231;
$t232 = !(($l13 ^ \PHP_INT_MIN) < ($t230 ^ \PHP_INT_MIN));
if ($t232) { break 3; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t234 = __loadI64((((($t233 + ((($l13 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$t235 = (((int)(($t234 === 0))) === 0);
if ($t235) { break 1; }
$l35 = 1;
break 7;
} while (false);
do {
$t236 = (($l27 & 255) === 2);
if ($t236) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t237 = \ord($__bloodpdfEngineM[$addr]);
$t238 = ($t237 === 0);
if ($t238) { break 7; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t240;
$t241 = !(($l13 ^ \PHP_INT_MIN) < ($t239 ^ \PHP_INT_MIN));
if ($t241) { break 4; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t243 = __loadI64((((($t242 + ((($l13 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$t244 = ($t243 === 0);
if ($t244) { break 7; }
$t245 = F577::run($l17, $l32, $l18, $l31, 0);
$t246 = (($t245 & 1) === 0);
if ($t246) { break 7; }
$t247 = F577::run($l17, $l47, $l18, $l31, 0);
$t248 = $t247 & 1;
if ($t248) { break 7; }
} while (false);
F417::run($l0);
do {
$t249 = F569::run($l0, $l1, $l42, $l41, $l5, $l8, $l9, $l10);
$t250 = (($t249 & 1) === 0);
if ($t250) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t251 = \ord($__bloodpdfEngineM[$addr]);
$t252 = (($t251 & 255) === 0);
if ($t252) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t254;
$t255 = !(($l13 ^ \PHP_INT_MIN) < ($t253 ^ \PHP_INT_MIN));
if ($t255) { break 5; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t256;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t258 = __loadF64((((($t257 + ((($l13 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF));
$l34 = $t258;
if (($addr = $l1 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t259;
$t260 = ($l13 === 4294967295);
if ($t260) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t262 = !(($l13 ^ \PHP_INT_MIN) < ($t261 ^ \PHP_INT_MIN));
if ($t262) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t264 = __loadF64((((($t263 + ((($l13 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF));
$l32 = $t264;
$t265 = (((int)(($l32 > (0.5)))) === 0);
if ($t265) { break 1; }
$l34 = $l32;
} while (false);
$t266 = F414::run($l0);
$l32 = $t266;
$t267 = F403::run($l0);
$l47 = $t267;
do {
$l33 = $l32 + (0.02);
$t268 = (((int)(($l29 <= $l33))) === 0);
if ($t268) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t269 = \ord($__bloodpdfEngineM[$addr]);
$t270 = (($t269 & 255) === 0);
if ($t270) { break 1; }
$l35 = 1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t272 = F575::run($l0, $l17, $l32 + $t271);
$t273 = $t272 & 1;
if ($t273) { break 7; }
} while (false);
$t274 = F578::run($l0, $l1);
$t275 = (((int)((($l29 + $t274) <= $l33))) === 0);
if ($t275) { break 5; }
F576::run($l0, $l1, $l2);
$t276 = ($l37 === 0);
if ($t276) { break 7; }
__storeI328($l0 + 3253, 1);
break 7;
} while (false);
F48::run(1903025958, 628);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 777);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 795);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 851);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = 0;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t277 = ($l19 === 0);
if ($t277) { break 1; }
$l33 = $l32 + (0.02);
$t278 = (((int)(($l29 > $l33))) === 0);
if ($t278) { break 1; }
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t279;
$l19 = ($l13 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t280 = ($l19 < $l13);
if ($t280) { break 4; }
$t281 = ($l19 > 255);
if ($t281) { break 1; }
$l45 = $l47 + (0.02);
do {
$t282 = (($l27 & 255) !== 2);
if ($t282) { break 1; }
$t283 = (((int)(($l29 > $l45))) === 0);
if ($t283) { break 2; }
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t284 = \ord($__bloodpdfEngineM[$addr]);
$t285 = ($t284 === 0);
if ($t285) { break 1; }
if (($addr = $l1 + 108) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t287 = (($t286 & 65535) === 0);
if ($t287) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t289;
$t290 = !(($l13 ^ \PHP_INT_MIN) < ($t288 ^ \PHP_INT_MIN));
if ($t290) { break 4; }
do {
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t291 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t292 = \ord($__bloodpdfEngineM[$addr]);
$t293 = ($t292 !== 1);
if ($t293) { break 1; }
if (($addr = $l13 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t294 * $t295;
break 2;
} while (false);
if (($addr = $l13 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t296;
} while (false);
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t298;
$t299 = !(($l13 ^ \PHP_INT_MIN) < ($t297 ^ \PHP_INT_MIN));
if ($t299) { break 3; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t300 + ((($l13 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t303 = (((int)((($l48 + ($t301 + $t302)) > $l33))) === 0);
if ($t303) { break 1; }
$t304 = (((int)(($l29 > $l45))) === 0);
if ($t304) { break 2; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t305 = \ord($__bloodpdfEngineM[$addr]);
$t306 = $t305;
if ($t306) { break 1; }
F417::run($l0);
} while (false);
F579::run($l0, $l1, $l2, $l6, $l7, $l8, $l9, $l10);
__storeI328($l0 + 3253, 1);
break 9;
} while (false);
do {
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t307;
$l19 = ($l13 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t308 = ($l19 < $l13);
if ($t308) { break 1; }
do {
do {
$t309 = ($l19 > 255);
if ($t309) { break 1; }
$t310 = F580::run($l15);
$t311 = ($l46 | $t310) & 1;
if ($t311) { break 1; }
do {
do {
$t312 = ($l21 & ($l35 ^ 4294967295)) & 1;
if ($t312) { break 1; }
$l33 = $l47 + (0.02);
break 2;
} while (false);
$l33 = $l47 + (0.02);
$t313 = (($l27 & 255) !== 2);
if ($t313) { break 1; }
$t314 = ($l29 <= $l33);
if ($t314) { break 2; }
} while (false);
$t315 = (($l40 & ((int)(($l29 <= $l33)))) !== 1);
if ($t315) { break 2; }
} while (false);
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t316 = \ord($__bloodpdfEngineM[$addr]);
$t317 = $t316;
if ($t317) { break 1; }
$t318 = (((int)(($l29 > ($l32 + (0.02))))) === 0);
if ($t318) { break 1; }
F417::run($l0);
$t319 = F569::run($l0, $l1, $l42, $l41, $l5, $l8, $l9, $l10);
} while (false);
F576::run($l0, $l1, $l2);
$t320 = ($l37 === 0);
if ($t320) { break 10; }
__storeI328($l0 + 3253, 1);
break 10;
} while (false);
$t321 = ($l12 === 0);
if ($t321) { break 5; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t322 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t322;
$l12 = 0;
__storeI328($l1, 0);
$t323 = ($l21 === 0);
if ($t323) { break 8; }
__copy($__bloodpdfEngineM, ($l11 + 704) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l11 + 1656) & 0xFFFFFFFF, 0, 111);
__fill($__bloodpdfEngineM, ($l11 + 1544) & 0xFFFFFFFF, 0, 111);
do {
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t324;
if (($addr = $l11 + 796) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t325;
$t326 = !(($l1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t326) { break 1; }
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 788) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t328;
$t329 = (($l13 ^ \PHP_INT_MIN) < ($t327 ^ \PHP_INT_MIN));
if ($t329) { break 1; }
F48::run(592564970, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t331;
$t332 = !(($l19 ^ \PHP_INT_MIN) < ($t330 ^ \PHP_INT_MIN));
if ($t332) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t333;
$l1 = ($l4 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t334 = __loadI32((($l1 + 660) & 0xFFFFFFFF));
$l21 = $t334;
if (($addr = $l1 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t335;
if (($addr = $l1 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t336;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t337 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t338 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t338;
if (($addr = $l1 + 3096) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t339 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t339;
if (($addr = $l1 + 3085) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t340 = \ord($__bloodpdfEngineM[$addr]);
$l51 = $t340;
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t341 + ((($l19 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t342;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t343;
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t344;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t345;
F410::run(($l11 + 8680) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, $l31, $l4, $l14);
if (($addr = $l11 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8672, $t346);
if (($addr = $l11 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t347;
__storeI64($l11 + 8664, $l52);
if (($addr = $l11 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8656, $t348);
__storeI64($l11 + 736, 0);
__storeI64($l11 + 744, 0);
__storeI64($l11 + 752, 0);
F581::run(($l11 + 920) & 0xFFFFFFFF, ($l11 + 8656) & 0xFFFFFFFF);
__storeI328($l11 + 8544, 0);
$l53 = $l45 + $l33;
$l54 = $l32 + $l29;
$l55 = $l49 * (0.5);
$l56 = $l50 + $l49;
$l20 = (($l21 > 1)) ? $l21 : 1;
$l25 = $l20;
$l57 = (\is_int($v64 = $l25 + -1) ? $v64 : __add64($l25, -1));
$l58 = ($l0 + 1896) & 0xFFFFFFFF;
$l16 = ((($l11 + 8544) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l59 = ((($l11 + 5020) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l38 = ((($l11 + 8712) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l21 = ((($l11 + 8712) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l4 = ((($l11 + 8712) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l37 = ((($l11 + 10024) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l1 = ((($l11 + 10024) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l19 = ((($l11 + 10024) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l60 = ((($l11 + 10377) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l61 = ((($l11 + 1112) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l62 = ((($l11 + 10640) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l63 = ((($l11 + 1432) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l64 = ((($l11 + 829) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = ((($l11 + 8712) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l66 = ((($l11 + 9688) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l67 = ((($l11 + 9792) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l68 = ((($l11 + 1768) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l69 = ((($l11 + 1656) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l70 = ((($l11 + 1544) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l71 = (float)$l20;
$l23 = (($l11 + 8544) & 0xFFFFFFFF) | 1;
if (($addr = $l11 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t349;
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t350;
if (($addr = $l11 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t351;
$l74 = $l13 & 1;
$l5 = 0;
$l75 = 0;
$l76 = 1;
$l36 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l77 = $l51 & 1;
$l78 = $l76 & 1;
$l79 = ($l78) ? $l54 : (($l77) ? $l54 : (0.0));
$l80 = (($l75 > 256)) ? $l75 : 256;
$l13 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t352 = (($l36 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN));
if ($t352) { break 1; }
$t353 = (($l13 & 255) === 0);
if ($t353) { break 12; }
} while (false);
$t354 = ($l75 === $l80);
if ($t354) { break 10; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t355;
$t356 = F555::run($l0);
$l29 = $t356;
$t357 = F408::run($l0);
$l32 = $t357;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t358;
$t359 = F414::run($l0);
$l81 = $t359;
__storeI64($l11 + 8520, 0);
__storeI64($l11 + 8528, 0);
__storeI64($l11 + 8536, 0);
__storeI64($l11 + 8496, 0);
__storeI64($l11 + 8504, 0);
__storeI64($l11 + 8512, 0);
$l75 = ($l75 + 1) & 0xFFFFFFFF;
$l82 = $l32 + $l33;
$l83 = $l81 + $l82;
$l84 = $l2 + $l29;
if (($addr = $l11 + 8680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l85 = $l84 + $t360;
$l45 = 0.0;
$l42 = 0;
$l86 = 0;
$l87 = $l79 + $l82;
$l33 = $l87;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l17 = $l5 & 255;
$t361 = ((((int)((($l36 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) | ((int)(($l17 !== 0)))) !== 1);
if ($t361) { break 1; }
$t362 = ($l86 < 512);
if ($t362) { break 2; }
} while (false);
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t363 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t363;
break 3;
} while (false);
$l29 = $l83 - $l33;
$l86 = ($l86 + 1) & 0xFFFFFFFF;
do {
do {
do {
$t364 = !(($l36 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN));
if ($t364) { break 1; }
$t365 = ($l17 === 0);
if ($t365) { break 2; }
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t366;
break 2;
} while (false);
do {
do {
$t367 = !(($l36 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t367) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t368;
$l35 = __mul32((($l36 & 0xFFFFFFFF)), 112);
$l13 = ($l30 + $l35) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t369 = \ord($__bloodpdfEngineM[$addr]);
$t370 = ($t369 === 0);
if ($t370) { break 3; }
if (($addr = $l13 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t371;
$t372 = !(($l20 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t372) { break 2; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t374 = __loadI328U((((($t373 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t375 = ($t374 !== 1);
if ($t375) { break 3; }
__storeI64($l11 + 8488, 0);
__storeI64($l11 + 8480, 0);
__storeI64($l11 + 8472, 0);
__storeI64($l11 + 8464, 0);
do {
do {
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t376 = \ord($__bloodpdfEngineM[$addr]);
$t377 = $t376;
if ($t377) { break 1; }
$l34 = 0.0;
break 2;
} while (false);
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t378;
$t379 = __loadI32((($l13 + 96) & 0xFFFFFFFF));
F110::run(($l11 + 8464) & 0xFFFFFFFF, $t379, $l31);
} while (false);
do {
do {
$t380 = (($l42 & 1) === 0);
if ($t380) { break 1; }
if (($addr = $l11 + 8464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t382 = F582::run($l45, $t381);
$l32 = $t382;
break 2;
} while (false);
$l32 = 0.0;
$t383 = ($l78 === 0);
if ($t383) { break 1; }
do {
if (($addr = $l11 + 8464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t384;
$t385 = (((int)(($l32 >= (0.0)))) === 0);
if ($t385) { break 1; }
$t386 = ($l32 != (0.0));
if ($t386) { break 2; }
} while (false);
$l32 = 0.0;
} while (false);
do {
$t387 = (((int)((($l34 + $l32) > ($l29 + (0.02))))) === 0);
if ($t387) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t388 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t388;
$t389 = ((($l42 | ($l20 ^ 4294967295)) & 1) === 0);
if ($t389) { break 1; }
$l13 = 0;
break 7;
} while (false);
do {
$t390 = ($l72 !== 0);
if ($t390) { break 1; }
__storeI64($l11 + 8728, 0);
__storeI64($l11 + 8720, $l73);
__storeI32($l11 + 8716, 0);
__storeI32($l11 + 8712, $l30);
F583::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
if (($addr = $l11 + 8728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t391;
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t392;
if (($addr = $l11 + 8712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t393;
} while (false);
$l13 = ($l30 + $l35) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t394 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t394;
__copy($__bloodpdfEngineM, ($l11 + 10640) & 0xFFFFFFFF, ($l13 + 1) & 0xFFFFFFFF, 111);
__storeI328($l13, 0);
if (($addr = $l11 + 8544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t395 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t395;
do {
$t396 = ($l20 === 0);
if ($t396) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 8360) & 0xFFFFFFFF, $l62, 104);
if (($addr = $l11 + 8488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l33 + $l32;
if (($addr = $l11 + 8368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l11 + 8360) & 0xFFFFFFFF, ($l85 + $t397) - $t398, $l29 - $t399, $l58, $l43);
F557::run($l0, ($l11 + 8360) & 0xFFFFFFFF, $l24);
$l33 = $l34 + $l29;
if (($addr = $l11 + 8480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t400;
F406::run(($l11 + 8520) & 0xFFFFFFFF, ($l11 + 8360) & 0xFFFFFFFF);
$l42 = 1;
} while (false);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
continue 4;
} while (false);
F48::run(592564970, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(592564970, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l44 = ((($l73 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l73;
$l41 = ((($l52 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l52;
$l15 = __mul32((($l36 & 0xFFFFFFFF)), 112);
$l13 = ($l30 + $l15) & 0xFFFFFFFF;
$l35 = ($l14 & 0xFFFFFFFF);
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t401;
$l14 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
$t402 = ($l41 === $l14);
if ($t402) { break 1; }
$t403 = ($l44 === $l14);
if ($t403) { break 4; }
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t404 = \ord($__bloodpdfEngineM[$addr]);
$t405 = ($t404 === 0);
if ($t405) { break 10; }
$t406 = __loadI32((($l13 + 92) & 0xFFFFFFFF));
$l20 = $t406;
$t407 = ($l20 >= $l35);
if ($t407) { break 2; }
$t408 = __loadI328U((((($l3 + ((($l20 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t409 = ($t408 === 0);
if ($t409) { break 10; }
$l41 = $l14;
} while (false);
do {
do {
$t410 = (($l42 & ((int)(($l45 >= (0.0))))) !== 1);
if ($t410) { break 1; }
$t411 = ($l45 != (0.0));
if ($t411) { break 2; }
} while (false);
$l45 = 0.0;
} while (false);
$l88 = $l29 - $l45;
$t412 = (((int)(($l88 <= (0.5)))) === 0);
if ($t412) { break 2; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t413 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t413;
$t414 = ((($l42 | ($l20 ^ 4294967295)) & 1) === 0);
if ($t414) { break 2; }
break 12;
} while (false);
F48::run(592564970, 342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t415 = ($l17 === 0);
if ($t415) { break 1; }
if (($addr = $l11 + 8576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t416;
$l13 = $l16;
break 2;
} while (false);
$l29 = 0.0;
$l13 = 1;
$t417 = !(($l36 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t417) { break 2; }
$t418 = !(($l36 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t418) { break 4; }
$l20 = ($l30 + $l15) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t419 = \ord($__bloodpdfEngineM[$addr]);
$t420 = ($t419 === 0);
if ($t420) { break 2; }
$l13 = ($l20 + 8) & 0xFFFFFFFF;
if (($addr = $l20 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t421;
} while (false);
$t422 = F584::run($l13, $l18, $l31);
$l13 = $t422 ^ 1;
} while (false);
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t423 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t423;
$t424 = ((($l42 | ($l20 ^ 4294967295)) & 1) === 0);
if ($t424) { break 1; }
$t425 = (($l13 & 1) === 0);
if ($t425) { break 1; }
$t426 = ($l29 > ($l88 + (0.02)));
if ($t426) { break 11; }
} while (false);
do {
do {
$l29 = $l88 - (((($l41 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))) ? (0.0) : (($l77) ? (0.0) : $l53));
$t427 = (((int)(($l29 >= (0.0)))) === 0);
if ($t427) { break 1; }
$t428 = ($l29 != (0.0));
if ($t428) { break 2; }
} while (false);
$l29 = 0.0;
} while (false);
$l20 = (($l73 === 0)) ? 1298688 : $l30;
F585::run(($l11 + 72) & 0xFFFFFFFF, ($l11 + 8544) & 0xFFFFFFFF, $l20, $l73, $l36, $l41, $l18, $l31, $l25, $l29);
$l89 = $l88;
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t430 = (($l25 ^ \PHP_INT_MIN) < ($t429 ^ \PHP_INT_MIN));
if ($t430) { break 6; }
$l89 = $l88;
$t431 = $l74;
if ($t431) { break 6; }
do {
do {
$t432 = $l17;
if ($t432) { break 1; }
$l29 = 0.0;
$l34 = 0.0;
$l32 = 0.0;
break 2;
} while (false);
if (($addr = $l11 + 8640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l11 + 8328) & 0xFFFFFFFF, $t433, $l31);
$l29 = 0.0;
do {
$t434 = F584::run($l16, $l18, $l31);
$t435 = $t434 & 1;
if ($t435) { break 1; }
do {
if (($addr = $l11 + 8576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t436;
$t437 = (((int)(($l29 >= (0.0)))) === 0);
if ($t437) { break 1; }
$t438 = ($l29 != (0.0));
if ($t438) { break 2; }
} while (false);
$l29 = 0.0;
} while (false);
do {
do {
if (($addr = $l11 + 8328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t439;
$t440 = (((int)(($l32 >= (0.0)))) === 0);
if ($t440) { break 1; }
$t441 = ($l32 != (0.0));
if ($t441) { break 2; }
} while (false);
$l32 = 0.0;
} while (false);
if (($addr = $l11 + 8576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = ($l32 + (0.0)) + $t442;
if (($addr = $l11 + 8344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t443;
} while (false);
$l3 = (int)(($l17 === 0));
$l44 = ((($l36 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : $l36;
$l35 = ($l30 + 4294967184) & 0xFFFFFFFF;
$l14 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l90 = ((($l73 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l73;
$l13 = ($l35 + (__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t444 = ($l44 === $l14);
if ($t444) { break 2; }
$t445 = ($l90 === $l14);
if ($t445) { break 6; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l13 = ($l13 + 112) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t446 = \ord($__bloodpdfEngineM[$addr]);
$t447 = ($t446 === 0);
if ($t447) { continue 1; }
break;
}
$t448 = __loadI32((($l13 + 96) & 0xFFFFFFFF));
F110::run(($l11 + 8296) & 0xFFFFFFFF, $t448, $l31);
do {
$t449 = F584::run(($l13 + 8) & 0xFFFFFFFF, $l18, $l31);
$t450 = $t449 & 1;
if ($t450) { break 1; }
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t451;
$t452 = ($l29 > $l47);
if ($t452) { break 1; }
$t453 = ($l47 != $l47);
if ($t453) { break 1; }
do {
$t454 = ($l29 == $l47);
if ($t454) { break 1; }
$l29 = $l47;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
if (($addr = $l11 + 8296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t455;
do {
do {
$t456 = (($l3 & 1) === 0);
if ($t456) { break 1; }
do {
$t457 = (((int)(($l47 >= (0.0)))) === 0);
if ($t457) { break 1; }
$t458 = ($l47 != (0.0));
if ($t458) { break 3; }
} while (false);
$l47 = 0.0;
break 2;
} while (false);
$t459 = F582::run($l34, $l47);
$l47 = $t459;
} while (false);
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = ($l32 + $l47) + $t460;
$l3 = 0;
if (($addr = $l11 + 8312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t461;
continue 2;
} while (false);
break;
}
$l14 = (\is_int($v64 = $l41 - $l36) ? $v64 : __sub64($l41, $l36));
$t462 = __ltu64(((\is_int($v64 = $l14 + 3) ? $v64 : __add64($l14, 3))), $l14);
if ($t462) { break 4; }
do {
$l32 = (__fdiv(((($l34 > (0.0))) ? ($l34 + $l32) : $l32), $l71)) + (0.01);
$t463 = ($l29 > $l32);
if ($t463) { break 1; }
$t464 = ($l32 != $l32);
if ($t464) { break 1; }
do {
$t465 = ($l29 == $l32);
if ($t465) { break 1; }
$l29 = $l32;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
$l14 = (\is_int($v64 = $l36 + -3) ? $v64 : __add64($l36, -3));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t466 = ($l41 === $l14);
if ($t466) { break 2; }
F585::run(($l11 + 56) & 0xFFFFFFFF, ($l11 + 8544) & 0xFFFFFFFF, $l20, $l73, $l36, $l41, $l18, $l31, $l25, $l29);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t468 = !(($l25 ^ \PHP_INT_MIN) < ($t467 ^ \PHP_INT_MIN));
if ($t468) { break 2; }
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t469;
$t470 = ($l32 <= (0.0));
if ($t470) { break 2; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l29 = $l29 + $l32;
continue 1;
}
} while (false);
$t471 = ($l29 < $l88);
if ($t471) { break 5; }
$t472 = ($l88 != $l88);
if ($t472) { break 5; }
$l89 = $l88;
$t473 = ($l29 != $l88);
if ($t473) { break 6; }
$l89 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) | (\unpack('q', \pack('e', $l29))[1]))))[1];
break 6;
} while (false);
F48::run(592564970, 339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(592564970, 418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(592564970, 561);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(592564970, 634);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l89 = $l29;
} while (false);
$l44 = 0;
__storeI64($l11 + 8280, 0);
$l32 = $l33 + $l45;
__storeF64($l11 + 8288, $l32);
__storeI64($l11 + 8272, 0);
$l22 = $l76 & ($l42 ^ 1);
$l40 = 0;
$l45 = 0.0;
$l35 = 0;
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l5 & 255;
$t474 = ((((int)(($l13 !== 0))) | ((int)((($l36 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))))) !== 1);
if ($t474) { break 2; }
$t475 = ($l35 > 1023);
if ($t475) { break 2; }
__storeI64($l11 + 8264, 0);
__storeI64($l11 + 8256, 0);
__storeI64($l11 + 8248, 0);
__storeI64($l11 + 8240, 0);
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
$t476 = ($l13 === 0);
if ($t476) { break 1; }
if (($addr = $l11 + 8576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t477;
if (($addr = $l11 + 8640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l11 + 8240) & 0xFFFFFFFF, $t478, $l31);
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t480;
$t481 = F586::run($l16, (($l14 === 0)) ? 1298688 : $t479, $l14, 0);
$l5 = $t481 & 255;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t483;
$t484 = F587::run($l16, (($l14 === 0)) ? 1298688 : $t482, $l14, 0);
$l26 = $t484 & 255;
$l33 = 0.0;
$t485 = F584::run($l16, $l18, $l31);
$l17 = $t485;
break 2;
} while (false);
$t486 = !(($l36 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t486) { break 2; }
$l5 = ($l30 + (__mul32((($l36 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t487 = \ord($__bloodpdfEngineM[$addr]);
$t488 = ($t487 === 0);
if ($t488) { break 10; }
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t489;
$t490 = __loadI32((($l5 + 96) & 0xFFFFFFFF));
F110::run(($l11 + 8240) & 0xFFFFFFFF, $t490, $l31);
$l3 = ($l5 + 8) & 0xFFFFFFFF;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t492;
$t493 = F586::run($l3, (($l14 === 0)) ? 1298688 : $t491, $l14, 0);
$l5 = $t493 & 255;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t495;
$t496 = F587::run($l3, (($l14 === 0)) ? 1298688 : $t494, $l14, 0);
$l15 = $t496;
$t497 = F584::run($l3, $l18, $l31);
$l17 = $t497;
$l26 = $l15 & 255;
if (($addr = $l11 + 8256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t499 = F588::run($l30, $l73, $l36, $l41, $l26, $t498, $l18, $l31, $l89);
$l33 = $t499;
} while (false);
do {
do {
$l3 = $l20 & 1;
$t500 = ($l3 === 0);
if ($t500) { break 1; }
if (($addr = $l11 + 8240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t502 = F582::run($l45, $t501);
$l29 = $t502;
break 2;
} while (false);
$l29 = 0.0;
$t503 = (($l22 & ((int)(($l44 === 0)))) !== 1);
if ($t503) { break 1; }
do {
if (($addr = $l11 + 8240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t504;
$t505 = (((int)(($l29 >= (0.0)))) === 0);
if ($t505) { break 1; }
$t506 = ($l29 != (0.0));
if ($t506) { break 2; }
} while (false);
$l29 = 0.0;
} while (false);
do {
do {
do {
do {
do {
$t507 = F416::run($l5);
$t508 = (($t507 & 1) === 0);
if ($t508) { break 1; }
$t509 = ($l5 === 7);
if ($t509) { break 2; }
do {
$t510 = ($l42 | $l20) & 1;
if ($t510) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t511 = \ord($__bloodpdfEngineM[$addr]);
$t512 = $t511 & 1;
if ($t512) { break 2; }
} while (false);
__storeI328($l11 + 8544, 0);
do {
$t513 = ($l13 === 0);
if ($t513) { break 1; }
if (($addr = $l11 + 8636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F497::run(($l11 + 5112) & 0xFFFFFFFF, $l18, $t514);
__storeI328($l11 + 8194, 0);
$t515 = F139::run($l18, ($l11 + 5112) & 0xFFFFFFFF);
$l13 = $t515;
__copy($__bloodpdfEngineM, $l65, $l16, 84);
__storeI328($l11 + 8544, 1);
__copy($__bloodpdfEngineM, $l23, ($l11 + 8712) & 0xFFFFFFFF, 91);
__storeI32($l11 + 8636, $l13);
break 26;
} while (false);
$t516 = !(($l36 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN));
if ($t516) { break 25; }
$t517 = !(($l36 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t517) { break 7; }
do {
$t518 = ($l72 !== 0);
if ($t518) { break 1; }
__storeI64($l11 + 8728, 0);
__storeI64($l11 + 8720, $l73);
__storeI32($l11 + 8716, 0);
__storeI32($l11 + 8712, $l30);
F583::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
if (($addr = $l11 + 8728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t519;
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t520;
if (($addr = $l11 + 8712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t521;
} while (false);
$l3 = __mul32((($l36 & 0xFFFFFFFF)), 112);
$l13 = ($l30 + $l3) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t522 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t522;
__copy($__bloodpdfEngineM, ($l11 + 5020) & 0xFFFFFFFF, ($l13 + 1) & 0xFFFFFFFF, 91);
if (($addr = $l13 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t523;
if (($addr = $l13 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 5008, $t524);
if (($addr = $l13 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 5000, $t525);
__storeI328($l13, 0);
$t526 = ($l5 === 0);
if ($t526) { break 25; }
if (($addr = $l11 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 816, $t527);
if (($addr = $l11 + 5000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 808, $t528);
F497::run(($l11 + 1872) & 0xFFFFFFFF, $l18, $l35);
__storeI328($l11 + 4954, 0);
$t529 = F139::run($l18, ($l11 + 1872) & 0xFFFFFFFF);
$l5 = $t529;
__copy($__bloodpdfEngineM, $l64, $l59, 84);
do {
$t530 = !(($l36 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t530) { break 1; }
do {
$t531 = ($l72 !== 0);
if ($t531) { break 1; }
__storeI64($l11 + 8728, 0);
__storeI64($l11 + 8720, $l73);
__storeI32($l11 + 8716, 0);
__storeI32($l11 + 8712, $l30);
F583::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
if (($addr = $l11 + 8728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t532;
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t533;
if (($addr = $l11 + 8712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t534;
} while (false);
do {
$l13 = ($l30 + $l3) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t535 = \ord($__bloodpdfEngineM[$addr]);
$t536 = ($t535 !== 1);
if ($t536) { break 1; }
F571::run($l13);
} while (false);
__storeI328($l13, 1);
__copy($__bloodpdfEngineM, ($l13 + 1) & 0xFFFFFFFF, ($l11 + 829) & 0xFFFFFFFF, 91);
__storeI32($l13 + 92, $l5);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 96, $t537);
if (($addr = $l11 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 104, $t538);
break 26;
} while (false);
F48::run(592564970, 926);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t539 = ($l3 === 0);
if ($t539) { break 3; }
$t540 = ($l5 === 7);
if ($t540) { break 2; }
$t541 = (($l40 & 255) === 7);
if ($t541) { break 2; }
$l20 = 1;
break 4;
} while (false);
$t542 = ($l3 === 0);
if ($t542) { break 2; }
} while (false);
$l44 = (\is_int($v64 = $l44 + 1) ? $v64 : __add64($l44, 1));
$t543 = ($l44 === 0);
if ($t543) { break 5; }
$t544 = !(($l44 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t544) { break 20; }
if (($addr = $l11 + 8288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t545 - $l32;
do {
do {
$t546 = (((int)(($l45 >= (0.0)))) === 0);
if ($t546) { break 1; }
$t547 = ($l45 != (0.0));
if ($t547) { break 2; }
} while (false);
$l45 = 0.0;
} while (false);
do {
if (($addr = $l11 + 8280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t548;
$l29 = $l29 + $l45;
$t549 = ($l47 > $l29);
if ($t549) { break 1; }
$t550 = ($l29 != $l29);
if ($t550) { break 1; }
do {
$t551 = ($l47 == $l29);
if ($t551) { break 1; }
$l47 = $l29;
break 2;
} while (false);
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l47))[1]))))[1];
} while (false);
__storeF64($l11 + 8288, $l32);
__storeF64($l11 + 8280, $l47);
$l45 = 0.0;
$l40 = 0;
do {
if (($addr = $l11 + 8240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t552;
$t553 = ($l29 >= (0.0));
if ($t553) { break 1; }
$l29 = 0.0;
break 2;
} while (false);
$l45 = 0.0;
$l40 = 0;
$t554 = ($l29 != (0.0));
if ($t554) { break 1; }
$l29 = 0.0;
$l45 = 0.0;
} while (false);
$l20 = 0;
} while (false);
$l47 = $l33 + $l34;
if (($addr = $l11 + 8288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t555 - $l32;
$l91 = ($l89 - $l48) - $l29;
$l34 = $l91 + (0.02);
do {
$t556 = (($l17 ^ 4294967295) | (((int)(($l33 <= (0.0)))) ^ 4294967295)) & 1;
if ($t556) { break 1; }
$t557 = (((int)(($l47 > $l34))) === 0);
if ($t557) { break 1; }
do {
$t558 = ($l13 === 0);
if ($t558) { break 1; }
__storeI328($l11 + 8544, 0);
__copy($__bloodpdfEngineM, ($l11 + 1768) & 0xFFFFFFFF, $l16, 104);
break 10;
} while (false);
$t559 = (($l36 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t559) { break 8; }
F48::run(592564970, 1032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t560 = ($l20 ^ 1) | (((int)(($l47 > $l34))) ^ 1);
if ($t560) { break 1; }
$l44 = (\is_int($v64 = $l44 + 1) ? $v64 : __add64($l44, 1));
$t561 = ($l44 === 0);
if ($t561) { break 5; }
$t562 = !(($l44 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t562) { break 19; }
do {
if (($addr = $l11 + 8280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t563;
$t564 = ($l29 > $l48);
if ($t564) { break 1; }
$t565 = ($l48 != $l48);
if ($t565) { break 1; }
do {
$t566 = ($l29 == $l48);
if ($t566) { break 1; }
$l29 = $l48;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
__storeF64($l11 + 8288, $l32);
__storeF64($l11 + 8280, $l29);
$l40 = 0;
$l29 = 0.0;
$l45 = 0.0;
$l20 = 0;
} while (false);
do {
$t567 = ($l13 === 0);
if ($t567) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 1112) & 0xFFFFFFFF, $l23, 111);
__storeI328($l11 + 8544, 0);
break 7;
} while (false);
$t568 = (($l36 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t568) { break 5; }
F48::run(592564970, 1232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(592564970, 769);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(592564970, 907);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(592564970, 952);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(592564970, 1188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t569 = ($l72 !== 0);
if ($t569) { break 1; }
__storeI64($l11 + 8728, 0);
__storeI64($l11 + 8720, $l73);
__storeI32($l11 + 8716, 0);
__storeI32($l11 + 8712, $l30);
F583::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
if (($addr = $l11 + 8728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t570;
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t571;
if (($addr = $l11 + 8712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t572;
} while (false);
$l13 = ($l30 + (__mul32((($l36 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t573 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t573;
__copy($__bloodpdfEngineM, ($l11 + 1112) & 0xFFFFFFFF, ($l13 + 1) & 0xFFFFFFFF, 111);
__storeI328($l13, 0);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
$t574 = ($l5 === 0);
if ($t574) { break 12; }
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1224) & 0xFFFFFFFF, $l61, 104);
if (($addr = $l11 + 8264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F589::run($l0, ($l11 + 1224) & 0xFFFFFFFF, $l29, $t575, (int)((($l27 & 255) !== 0)), $l25, $l44, $l85, $l50, $l49, $l32, $l24, ($l11 + 8288) & 0xFFFFFFFF, ($l11 + 8280) & 0xFFFFFFFF, ($l11 + 8272) & 0xFFFFFFFF, ($l11 + 8520) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t576 = ($l72 !== 0);
if ($t576) { break 1; }
__storeI64($l11 + 8728, 0);
__storeI64($l11 + 8720, $l73);
__storeI32($l11 + 8716, 0);
__storeI32($l11 + 8712, $l30);
F583::run(($l11 + 8712) & 0xFFFFFFFF, $l73, $l73, 1185129941);
if (($addr = $l11 + 8728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t577;
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t578;
if (($addr = $l11 + 8712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t579;
} while (false);
$l13 = ($l30 + (__mul32((($l36 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t580 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t580;
__copy($__bloodpdfEngineM, ($l11 + 10377) & 0xFFFFFFFF, ($l13 + 1) & 0xFFFFFFFF, 111);
__storeI328($l13, 0);
$t581 = ($l5 === 0);
if ($t581) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 1768) & 0xFFFFFFFF, $l60, 104);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
} while (false);
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t582 = \ord($__bloodpdfEngineM[$addr]);
$l46 = ((($l20 | $l42) ^ 4294967295) & $t582) & ((int)(($l44 === 0)));
$t583 = (((int)(($l91 <= (0.5)))) === 0);
if ($t583) { break 2; }
$t584 = $l46;
if ($t584) { break 2; }
__copy($__bloodpdfEngineM, $l70, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 3;
} while (false);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
break 8;
} while (false);
do {
do {
if (($addr = $l11 + 1792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t585;
$t586 = (((int)(($l33 <= $l34))) === 0);
if ($t586) { break 1; }
__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1852) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l92 = $t588;
$t589 = !(($l92 ^ \PHP_INT_MIN) < ($t587 ^ \PHP_INT_MIN));
if ($t589) { break 1; }
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l93 = $t591;
$t592 = !(($l93 ^ \PHP_INT_MIN) < ($t590 ^ \PHP_INT_MIN));
if ($t592) { break 2; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t593;
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l11 + 10280) & 0xFFFFFFFF, ($t594 + ((($l93 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
if (($addr = $l11 + 10312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t595;
if (($addr = $l11 + 10344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t596;
if (($addr = $l11 + 10328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l94 = $t597;
if (($addr = $l11 + 10360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l95 = $t598;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t600;
F410::run(($l11 + 10248) & 0xFFFFFFFF, ($l11 + 1768) & 0xFFFFFFFF, $l31, (($l14 === 0)) ? 1298688 : $t599, $l14);
$l94 = $l95 + $l94;
$l47 = $l48 + $l47;
do {
if (($addr = $l11 + 1870) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t601 = \ord($__bloodpdfEngineM[$addr]);
$t602 = ($t601 !== 6);
if ($t602) { break 1; }
if (($addr = $l11 + 1800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l96 = $t603;
$l14 = 0;
__storeI64($l68, 0);
if (($addr = $l11 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t604;
__storeI64($l68 + 8, 0);
if (($addr = $l11 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t605;
__storeI64($l68 + 16, 0);
__storeI64($l11 + 10224, 0);
__storeI64($l11 + 10232, 0);
__storeI64($l11 + 10240, 0);
__storeI64($l11 + 10200, 0);
__storeI64($l11 + 10208, 0);
__storeI64($l11 + 10216, 0);
__storeI64($l11 + 10176, 0);
__storeI64($l11 + 10184, 0);
__storeI64($l11 + 10192, 0);
__storeI64($l11 + 10168, 0);
__storeI64($l11 + 10160, 0);
__storeI64($l11 + 10152, 0);
__storeI64($l11 + 10144, 0);
__storeI64($l11 + 10136, 0);
__storeI64($l11 + 10128, 0);
$l98 = 4294967295;
$l48 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l96 + (__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t606 = ($l90 === $l14);
if ($t606) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 10024) & 0xFFFFFFFF, $l13, 104);
do {
$t607 = ($l97 !== 0);
if ($t607) { break 1; }
F329::run(($l11 + 10024) & 0xFFFFFFFF);
} while (false);
$l99 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
if (($addr = $l11 + 10127) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t608 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t608;
if (($addr = $l11 + 10116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t609;
if (($addr = $l11 + 10112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t610;
if (($addr = $l11 + 10108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t611;
if (($addr = $l11 + 10048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t612;
do {
do {
do {
do {
do {
do {
if (($addr = $l11 + 10126) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t613 = \ord($__bloodpdfEngineM[$addr]);
$l39 = $t613;
$t614 = ($l39 + 4294967289) & 0xFFFFFFFF;
if ($t614 === 0) { break 1; } elseif ($t614 === 1) { break 3; } elseif ($t614 === 2) { break 2; } elseif ($t614 === 3) { break 4; } else { break 5; }
} while (false);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t615);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t616);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t617);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t618);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t619);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t620);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21 + 24, $t621);
if (($addr = $l11 + 10040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8728, $t622);
if (($addr = $l11 + 10032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8720, $t623);
if (($addr = $l11 + 10024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8712, $t624);
__storeF64($l11 + 8736, $l33);
if (($addr = $l37) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l38, $t625);
if (($addr = $l37 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l38 + 4, $t626);
__storeI32($l11 + 8804, $l3);
__storeI32($l11 + 8800, $l17);
__storeI32($l11 + 8796, $l5);
__storeI328($l11 + 8815, $l15);
__storeI328($l11 + 8814, 7);
$l48 = $l48 + $l33;
F406::run(($l11 + 10176) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
$l14 = $l99;
continue 8;
} while (false);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t627);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t628);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t629);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t630);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t631);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t632);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21 + 24, $t633);
if (($addr = $l11 + 10040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8728, $t634);
if (($addr = $l11 + 10032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8720, $t635);
if (($addr = $l11 + 10024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8712, $t636);
__storeF64($l11 + 8736, $l33);
if (($addr = $l37) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l38, $t637);
if (($addr = $l37 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l38 + 4, $t638);
__storeI32($l11 + 8804, $l3);
__storeI32($l11 + 8800, $l17);
__storeI32($l11 + 8796, $l5);
__storeI328($l11 + 8815, $l15);
__storeI328($l11 + 8814, 9);
F406::run(($l11 + 10152) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
break 4;
} while (false);
F473::run(0, 0, 0);
F590::run(($l11 + 10128) & 0xFFFFFFFF, $l19);
$l98 = (($l98 === 4294967295)) ? $l3 : $l98;
$l14 = $l99;
$l93 = $l17;
$l92 = $l5;
continue 6;
} while (false);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t639);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t640);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t641 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t641);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t642);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t643);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t644);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21 + 24, $t645);
if (($addr = $l11 + 10040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8728, $t646);
if (($addr = $l11 + 10032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8720, $t647);
if (($addr = $l11 + 10024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8712, $t648);
__storeF64($l11 + 8736, $l33);
if (($addr = $l37) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l38, $t649);
if (($addr = $l37 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l38 + 4, $t650);
__storeI32($l11 + 8804, $l3);
__storeI32($l11 + 8800, $l17);
__storeI32($l11 + 8796, $l5);
__storeI328($l11 + 8815, $l15);
__storeI328($l11 + 8814, 10);
F406::run(($l11 + 10128) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t652 = !(($l5 ^ \PHP_INT_MIN) < ($t651 ^ \PHP_INT_MIN));
if ($t652) { break 8; }
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t654 = __loadI328U((((($t653 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF));
$t655 = ($t654 === 0);
if ($t655) { break 1; }
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t656);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t657);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t658);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t659);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t660);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t661);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21 + 24, $t662);
if (($addr = $l11 + 10040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8728, $t663);
if (($addr = $l11 + 10032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8720, $t664);
if (($addr = $l11 + 10024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t665 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8712, $t665);
__storeF64($l11 + 8736, $l33);
if (($addr = $l37) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t666 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l38, $t666);
if (($addr = $l37 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l38 + 4, $t667);
__storeI32($l11 + 8804, $l3);
__storeI32($l11 + 8800, $l17);
__storeI32($l11 + 8796, $l5);
__storeI328($l11 + 8814, $l39);
__storeI328($l11 + 8815, $l15);
F406::run(($l11 + 10200) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t668);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t669);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t670);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t671);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t672);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t673);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l21 + 24, $t674);
if (($addr = $l11 + 10040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8728, $t675);
if (($addr = $l11 + 10032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8720, $t676);
if (($addr = $l11 + 10024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8712, $t677);
__storeF64($l11 + 8736, $l33);
if (($addr = $l37) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l38, $t678);
if (($addr = $l37 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l38 + 4, $t679);
__storeI32($l11 + 8804, $l3);
__storeI32($l11 + 8800, $l17);
__storeI32($l11 + 8796, $l5);
__storeI328($l11 + 8814, $l39);
__storeI328($l11 + 8815, $l15);
F406::run(($l11 + 10224) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l13 = ($l13 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t680 = __loadI64(0 + 1298456);
$l14 = $t680;
$l99 = $l14 & 4294967295;
__storeI64(0 + 1298456, ((($l99 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l99 + 1) ? $v64 : __add64($l99, 1)))) | ($l14 & -4294967296));
F153::run($l96, ($l96) ? ((($l97 === 0)) ? $l90 : 0) : $l90, $l97);
__storeI6432(0 + 1298456, $l14);
do {
if (($addr = $l11 + 10136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t681;
$t682 = ((1 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN));
if ($t682) { break 1; }
F590::run($l68, ($l11 + 10224) & 0xFFFFFFFF);
F590::run($l68, ($l11 + 10176) & 0xFFFFFFFF);
F590::run($l68, ($l11 + 10128) & 0xFFFFFFFF);
F590::run($l68, ($l11 + 10152) & 0xFFFFFFFF);
F590::run($l68, ($l11 + 10200) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 10;
} while (false);
if (($addr = $l11 + 10128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t683;
$l13 = ($l5 + 24) & 0xFFFFFFFF;
$l33 = $l47 + $l48;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t684 = ($l90 !== $l14);
if ($t684) { break 1; }
$l14 = $l90;
break 9;
} while (false);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $l33 + $t685;
$t686 = (((int)(($l33 <= $l34))) === 0);
if ($t686) { break 8; }
$l13 = ($l13 + 104) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
$l13 = ($l13 + ((($l92 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
if (($addr = $l11 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t687;
$t688 = ($l90 !== 0);
if ($t688) { break 1; }
do {
do {
if (($addr = $l11 + 1868) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t689;
$t690 = $l5;
if ($t690) { break 1; }
$l34 = 0.5;
break 2;
} while (false);
do {
if (($addr = $l13 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t691 = \ord($__bloodpdfEngineM[$addr]);
$t692 = ($t691 !== 1);
if ($t692) { break 1; }
if (($addr = $l13 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t693 * $t694;
break 2;
} while (false);
if (($addr = $l13 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t695;
} while (false);
do {
$t696 = (((int)(($l91 < (($l47 + $l34) + (-0.5))))) === 0);
if ($t696) { break 1; }
do {
$t697 = $l46;
if ($t697) { break 1; }
__copy($__bloodpdfEngineM, $l70, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 12;
} while (false);
__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 10;
} while (false);
do {
do {
$l33 = $l33 - $l91;
$t698 = (((int)(($l33 > (0.0)))) === 0);
if ($t698) { break 1; }
$t699 = (((int)(($l33 <= (0.5)))) === 0);
if ($t699) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 10;
} while (false);
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l95 = $t700;
__storeF64($l11 + 9424, $l95);
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t701;
__storeF64($l11 + 9416, $l48);
if (($addr = $l11 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = $t702;
__storeF64($l11 + 9408, $l100);
__storeF64($l11 + 9432, $l91);
do {
do {
$l34 = $l91 - $l47;
$t703 = (((int)(($l34 >= (0.0)))) === 0);
if ($t703) { break 1; }
$t704 = ($l34 != (0.0));
if ($t704) { break 2; }
} while (false);
$l34 = 0.0;
} while (false);
__storeF64($l11 + 9680, $l34);
if (($addr = $l11 + 10264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t705;
__storeF64($l11 + 9672, $l34);
if (($addr = $l11 + 10256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 9664, $t706);
if (($addr = $l11 + 10248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t707;
__storeF64($l11 + 9656, $l47);
__storeI64($l11 + 9936, 0);
__storeI64($l11 + 9928, 0);
__storeI64($l11 + 9920, 0);
F591::run(($l11 + 8712) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 9408) & 0xFFFFFFFF, ($l11 + 9656) & 0xFFFFFFFF, 1, 0, ($l11 + 9920) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
do {
$t708 = ($l5 === 0);
if ($t708) { break 1; }
__storeI3216($l11 + 8812, $l5);
if (($addr = $l11 + 1864) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 8808, $t709);
} while (false);
__storeF64($l11 + 9640, $l95);
__storeF64($l11 + 9632, $l48);
__storeF64($l11 + 9624, $l100);
__storeF64($l11 + 9648, $l33);
do {
do {
$l33 = $l33 - $l94;
$t710 = (((int)(($l33 >= (0.0)))) === 0);
if ($t710) { break 1; }
$t711 = ($l33 != (0.0));
if ($t711) { break 2; }
} while (false);
$l33 = 0.0;
} while (false);
__storeF64($l11 + 9616, $l33);
__storeF64($l11 + 9608, $l34);
__storeF64($l11 + 9600, $l48);
__storeF64($l11 + 9592, $l47);
__storeI64($l11 + 9528, 0);
__storeI64($l11 + 9520, 0);
__storeI64($l11 + 9512, 0);
$l13 = 0;
F591::run(($l11 + 9920) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 9624) & 0xFFFFFFFF, ($l11 + 9592) & 0xFFFFFFFF, 0, 1, ($l11 + 9512) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
if (($addr = $l11 + 1800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t712, 0, $t713);
__copy($__bloodpdfEngineM, $l69, ($l11 + 8712) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l70, ($l11 + 9920) & 0xFFFFFFFF, 104);
break 8;
} while (false);
$l14 = 1;
$l97 = 1;
do {
$t714 = F572::run(($l11 + 1768) & 0xFFFFFFFF);
$t715 = (($t714 & 1) === 0);
if ($t715) { break 1; }
if (($addr = $l13 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t716 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t716;
$l97 = ((($l5 > 1)) ? $l5 : 1);
if (($addr = $l13 + 2996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t717 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t717;
$l14 = ((($l13 > 1)) ? $l13 : 1);
} while (false);
do {
if (($addr = $l11 + 1800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t718;
if (($addr = $l11 + 10256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t719 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t719;
$t720 = F592::run($l5, $l90, $l47, $l94, $l91, 0.02, $l34, 1, $l14, $l97, $l46, 1);
$l97 = $t720;
$t721 = ($l97 > -1);
if ($t721) { break 1; }
__copy($__bloodpdfEngineM, $l70, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 10;
} while (false);
do {
$t722 = (($l97 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN));
if ($t722) { break 1; }
__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 9;
} while (false);
$l14 = 0;
__storeI64($l68, 0);
__storeI64($l68 + 8, 0);
if (($addr = $l11 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l99 = $t723;
__storeI64($l68 + 16, 0);
$l13 = 0;
$l101 = 0;
do {
$t724 = ($l97 === 0);
if ($t724) { break 1; }
F78::run(($l11 + 32) & 0xFFFFFFFF, 0, 0, 0, 104, $l97, 0, 1706283567);
if (($addr = $l11 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t725 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t725;
if (($addr = $l11 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t726 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l101 = $t726;
} while (false);
__storeI64($l11 + 9584, $l101);
__storeI64($l11 + 9576, 0);
__storeI32($l11 + 9572, 0);
__storeI32($l11 + 9568, $l13);
F78::run(($l11 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, (\is_int($v64 = $l90 - $l97) ? $v64 : __sub64($l90, $l97)), 0, 1706283567);
__storeI64($l11 + 9552, 0);
__storeI32($l11 + 9548, 0);
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t727 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9560, $t727);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t728 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l11 + 9544, $t728);
$l13 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t729 = ($l90 === $l14);
if ($t729) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 8712) & 0xFFFFFFFF, $l13, 104);
do {
$t730 = ($l99 !== 0);
if ($t730) { break 1; }
F329::run(($l11 + 8712) & 0xFFFFFFFF);
} while (false);
F406::run(((($l14 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN))) ? (($l11 + 9568) & 0xFFFFFFFF) : (($l11 + 9544) & 0xFFFFFFFF), ($l11 + 8712) & 0xFFFFFFFF);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l13 = ($l13 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t731 = __loadI64(0 + 1298456);
$l14 = $t731;
$l97 = $l14 & 4294967295;
__storeI64(0 + 1298456, ((($l97 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l97 + 1) ? $v64 : __add64($l97, 1)))) | ($l14 & -4294967296));
F153::run($l5, (($l99 === 0)) ? $l90 : 0, $l99);
__storeI6432(0 + 1298456, $l14);
if (($addr = $l11 + 9576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t732 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t732;
$l90 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$t733 = (($l14 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN));
if ($t733) { break 4; }
do {
do {
if (($addr = $l11 + 9568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t734 + (__mul32((($l90 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = ($t735 + $t736) - $l34;
$t737 = (((int)(($l48 >= (0.0)))) === 0);
if ($t737) { break 1; }
$t738 = ($l48 != (0.0));
if ($t738) { break 2; }
} while (false);
$l48 = 0.0;
} while (false);
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t739 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = $t739;
__storeF64($l11 + 9672, $l100);
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t740 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l95 = $t740;
__storeF64($l11 + 9664, $l95);
if (($addr = $l11 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t741;
__storeF64($l11 + 9656, $l102);
if (($addr = $l11 + 10264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t742 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l103 = $t742;
__storeF64($l11 + 9640, $l103);
__storeF64($l11 + 9632, $l34);
if (($addr = $l11 + 10248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l104 = $t743;
__storeF64($l11 + 9624, $l104);
__storeF64($l11 + 9648, $l48);
$l34 = $l47 + $l48;
__storeF64($l11 + 9680, (($l91 > $l34)) ? ((($l91 < $l33)) ? $l91 : $l34) : $l34);
F591::run(($l11 + 9920) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 9656) & 0xFFFFFFFF, ($l11 + 9624) & 0xFFFFFFFF, 1, 0, ($l11 + 9568) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
if (($addr = $l11 + 9552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t744;
$t745 = ($l14 === 0);
if ($t745) { break 5; }
do {
do {
if (($addr = $l11 + 9544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t746 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t746;
$l5 = ($l13 + (__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t747 = __loadF64((($l5 + 4294967200) & 0xFFFFFFFF));
$t748 = __loadF64((($l5 + 4294967216) & 0xFFFFFFFF));
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t749 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t749;
$l34 = ($t747 + $t748) - $l33;
$t750 = (((int)(($l34 >= (0.0)))) === 0);
if ($t750) { break 1; }
$t751 = ($l34 != (0.0));
if ($t751) { break 2; }
} while (false);
$l34 = 0.0;
} while (false);
$l33 = $l95 - $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t752 = ($l14 === 0);
if ($t752) { break 2; }
F556::run($l13, 0.0, $l33, $l58, $l43);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l13 = ($l13 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l11 + 9608, $l100);
__storeF64($l11 + 9600, $l95);
__storeF64($l11 + 9592, $l102);
__storeF64($l11 + 9528, $l103);
__storeF64($l11 + 9520, $l95);
__storeF64($l11 + 9512, $l104);
__storeF64($l11 + 9536, $l34);
__storeF64($l11 + 9616, $l94 + $l34);
$l13 = 0;
F591::run(($l11 + 9408) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 9592) & 0xFFFFFFFF, ($l11 + 9512) & 0xFFFFFFFF, 0, 1, ($l11 + 9544) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
F473::run(0, 0, 0);
__copy($__bloodpdfEngineM, $l69, ($l11 + 9920) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l70, ($l11 + 9408) & 0xFFFFFFFF, 104);
break 7;
} while (false);
F48::run(853141783, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(853141783, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(853141783, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(853141783, 755);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(853141783, 824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l13 = (int)(($l14 !== 0));
$t753 = $l46 | $l13;
if ($t753) { break 1; }
F590::run($l68, ($l11 + 10224) & 0xFFFFFFFF);
F593::run(($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10176) & 0xFFFFFFFF, ($l11 + 10128) & 0xFFFFFFFF, ($l11 + 10152) & 0xFFFFFFFF, $l92, $l93, $l47, $l48);
F590::run($l68, ($l11 + 10200) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l70, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 4;
} while (false);
do {
$l97 = ($l13) ? $l14 : 1;
$t754 = (($l97 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN));
if ($t754) { break 1; }
F590::run($l68, ($l11 + 10224) & 0xFFFFFFFF);
F593::run(($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10176) & 0xFFFFFFFF, ($l11 + 10128) & 0xFFFFFFFF, ($l11 + 10152) & 0xFFFFFFFF, $l92, $l93, $l47, $l48);
F590::run($l68, ($l11 + 10200) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l69, ($l11 + 1768) & 0xFFFFFFFF, 104);
break 3;
} while (false);
$l14 = 0;
__storeI64($l11 + 9672, 0);
__storeI64($l11 + 9664, 0);
__storeI64($l11 + 9656, 0);
__storeI64($l11 + 9624, 0);
__storeI64($l11 + 9632, 0);
__storeI64($l11 + 9640, 0);
if (($addr = $l11 + 10144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t755 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l99 = $t755;
$l13 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t756 = ($l90 === $l14);
if ($t756) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 9920) & 0xFFFFFFFF, $l13, 104);
F406::run(((($l14 ^ \PHP_INT_MIN) < ($l97 ^ \PHP_INT_MIN))) ? (($l11 + 9656) & 0xFFFFFFFF) : (($l11 + 9624) & 0xFFFFFFFF), ($l11 + 9920) & 0xFFFFFFFF);
$l13 = ($l13 + 104) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
$t757 = __loadI64(0 + 1298456);
$l14 = $t757;
$l97 = $l14 & 4294967295;
__storeI64(0 + 1298456, ((($l97 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l97 + 1) ? $v64 : __add64($l97, 1)))) | ($l14 & -4294967296));
F153::run($l5, ($l5) ? ((($l99 === 0)) ? $l90 : 0) : $l90, $l99);
__storeI6432(0 + 1298456, $l14);
__storeI64($l11 + 9896, 0);
__storeI64($l11 + 9904, 0);
__storeI64($l11 + 9912, 0);
if (($addr = $l11 + 10176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t758;
if (($addr = $l11 + 10184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t759;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t760 = ($l14 === 0);
if ($t760) { break 2; }
F109::run(($l11 + 8712) & 0xFFFFFFFF, $l13, $l58, $l43);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l13 = ($l13 + 104) & 0xFFFFFFFF;
F406::run(($l11 + 9896) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF);
continue 1;
}
} while (false);
if (($addr = $l11 + 9672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t761 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9424, $t761);
if (($addr = $l11 + 9664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9416, $t762);
if (($addr = $l11 + 9656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t763 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9408, $t763);
__storeI64($l11 + 8728, 0);
__storeI64($l11 + 8720, 0);
__storeI64($l11 + 8712, 0);
F594::run(($l11 + 9792) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF, ($l11 + 10176) & 0xFFFFFFFF, ($l11 + 9408) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF, $l92, $l93, $l47, 0.0, 1, 0);
do {
$l5 = (int)(($l98 === 4294967295));
$t764 = $l5;
if ($t764) { break 1; }
do {
do {
if (($addr = $l11 + 9832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t765 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t765;
$t766 = (((int)(($l14 === 0))) === 0);
if ($t766) { break 1; }
$l13 = 1298688;
break 2;
} while (false);
if (($addr = $l11 + 9824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t767 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t767;
if (($addr = $l11 + 9840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t768 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t769 = ($t768 !== 0);
if ($t769) { break 1; }
__storeI64($l11 + 9424, 0);
__storeI64($l11 + 9416, $l14);
__storeI32($l11 + 9412, 0);
__storeI32($l11 + 9408, $l13);
F474::run(($l11 + 9408) & 0xFFFFFFFF, $l14, $l14, 1706283567);
__storeI32($l11 + 9828, 0);
if (($addr = $l11 + 9424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t770 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9840, $t770);
if (($addr = $l11 + 9416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9832, $t771);
if (($addr = $l11 + 9408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t772;
__storeI32($l11 + 9824, $l13);
} while (false);
$l13 = ($l13 + 92) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t773 = ($l14 === 0);
if ($t773) { break 2; }
do {
$t774 = __loadI328U((($l13 + 10) & 0xFFFFFFFF));
$t775 = ($t774 !== 8);
if ($t775) { break 1; }
__storeI32($l13, $l98);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l13 = ($l13 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l11 + 10232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t776 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t777 = ($t776 === 0);
if ($t777) { break 1; }
if (($addr = $l67) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t778;
__storeI64($l67, 0);
if (($addr = $l67 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t779 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t779;
__storeI64($l67 + 8, 0);
if (($addr = $l67 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t780 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t780;
__storeI64($l67 + 16, 0);
__storeI64($l11 + 9608, $l97);
__storeI64($l11 + 9600, $l90);
__storeI64($l11 + 9592, $l14);
F590::run($l67, ($l11 + 10224) & 0xFFFFFFFF);
F590::run($l67, ($l11 + 9592) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l11 + 10224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t781 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 10240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t782 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t781, 0, $t782);
} while (false);
if (($addr = $l11 + 9640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t783 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8728, $t783);
if (($addr = $l11 + 9632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t784 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8720, $t784);
if (($addr = $l11 + 9624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t785 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8712, $t785);
F594::run(($l11 + 9688) & 0xFFFFFFFF, $l0, ($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF, ($l11 + 9896) & 0xFFFFFFFF, ($l11 + 8712) & 0xFFFFFFFF, ($l11 + 10152) & 0xFFFFFFFF, $l92, $l93, 0.0, $l94, 0, 1);
if (($addr = $l11 + 1800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t786 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t788 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t786, $t787, $t788);
do {
$t789 = $l5;
if ($t789) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t790 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t790;
$t791 = !(($l98 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN));
if ($t791) { break 1; }
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t792 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l11 + 8712) & 0xFFFFFFFF, ($t792 + ((($l98 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF, 696);
F595::run(($l11 + 8712) & 0xFFFFFFFF);
$t793 = F74::run($l43, 696, 1706283567);
__copy($__bloodpdfEngineM, $t793, ($l11 + 8712) & 0xFFFFFFFF, 696);
do {
do {
if (($addr = $l11 + 9728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t794 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t794;
$t795 = (((int)(($l14 === 0))) === 0);
if ($t795) { break 1; }
$l13 = 1298688;
break 2;
} while (false);
if (($addr = $l11 + 9720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t796 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t796;
if (($addr = $l11 + 9736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t797 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t798 = ($t797 !== 0);
if ($t798) { break 1; }
__storeI64($l11 + 9424, 0);
__storeI64($l11 + 9416, $l14);
__storeI32($l11 + 9412, 0);
__storeI32($l11 + 9408, $l13);
F474::run(($l11 + 9408) & 0xFFFFFFFF, $l14, $l14, 1706283567);
__storeI32($l11 + 9724, 0);
if (($addr = $l11 + 9424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9736, $t799);
if (($addr = $l11 + 9416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t800 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9728, $t800);
if (($addr = $l11 + 9408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t801;
__storeI32($l11 + 9720, $l13);
} while (false);
$l5 = ($l90 & 0xFFFFFFFF);
$l13 = ($l13 + 92) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t802 = ($l14 === 0);
if ($t802) { break 2; }
do {
$t803 = __loadI328U((($l13 + 10) & 0xFFFFFFFF));
$t804 = ($t803 !== 8);
if ($t804) { break 1; }
__storeI32($l13, $l5);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l13 = ($l13 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l11 + 10208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t806 = ($t805 === 0);
if ($t806) { break 1; }
F590::run($l66, ($l11 + 10200) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l11 + 10200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 10216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t807, 0, $t808);
} while (false);
__copy($__bloodpdfEngineM, $l69, ($l11 + 9792) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l70, ($l11 + 9688) & 0xFFFFFFFF, 104);
$l13 = 0;
} while (false);
$l5 = 0;
break 3;
} while (false);
$l5 = 0;
$l13 = 1;
break 2;
} while (false);
$l5 = 1;
$l13 = 0;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 8712) & 0xFFFFFFFF, ($l11 + 1656) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l11 + 1656) & 0xFFFFFFFF, 0, 111);
__copy($__bloodpdfEngineM, ($l11 + 1432) & 0xFFFFFFFF, ($l11 + 1544) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l11 + 1544) & 0xFFFFFFFF, 0, 111);
do {
$t809 = $l5;
if ($t809) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 1328) & 0xFFFFFFFF, $l65, 104);
if (($addr = $l11 + 8264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t810 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F589::run($l0, ($l11 + 1328) & 0xFFFFFFFF, $l29, $t810, (int)((($l27 & 255) !== 0)), $l25, $l44, $l85, $l50, $l49, $l32, $l24, ($l11 + 8288) & 0xFFFFFFFF, ($l11 + 8280) & 0xFFFFFFFF, ($l11 + 8272) & 0xFFFFFFFF, ($l11 + 8520) & 0xFFFFFFFF);
$t811 = $l13;
if ($t811) { break 2; }
__copy($__bloodpdfEngineM, $l65, $l63, 104);
do {
if (($addr = $l11 + 8544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t812 = \ord($__bloodpdfEngineM[$addr]);
$t813 = ($t812 !== 1);
if ($t813) { break 1; }
F571::run(($l11 + 8544) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 8544, 1);
__copy($__bloodpdfEngineM, $l23, ($l11 + 8712) & 0xFFFFFFFF, 111);
$l44 = (\is_int($v64 = $l44 + 1) ? $v64 : __add64($l44, 1));
$t814 = ($l44 === 0);
if ($t814) { break 3; }
$t815 = !(($l44 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t815) { break 9; }
__storeF64($l11 + 8288, $l32);
break 5;
} while (false);
$t816 = $l13;
if ($t816) { break 5; }
__copy($__bloodpdfEngineM, $l65, $l63, 104);
do {
if (($addr = $l11 + 8544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t817 = \ord($__bloodpdfEngineM[$addr]);
$t818 = ($t817 !== 1);
if ($t818) { break 1; }
F571::run(($l11 + 8544) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 8544, 1);
__copy($__bloodpdfEngineM, $l23, ($l11 + 8712) & 0xFFFFFFFF, 111);
$l44 = (\is_int($v64 = $l44 + 1) ? $v64 : __add64($l44, 1));
$t819 = ($l44 === 0);
if ($t819) { break 3; }
$t820 = !(($l44 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t820) { break 8; }
do {
if (($addr = $l11 + 8280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t821 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t821;
if (($addr = $l11 + 8288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t822 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t822 - $l32;
$t823 = ($l33 > $l29);
if ($t823) { break 1; }
$t824 = ($l29 != $l29);
if ($t824) { break 1; }
do {
$t825 = ($l33 == $l29);
if ($t825) { break 1; }
$l33 = $l29;
break 2;
} while (false);
$l33 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l33))[1]))))[1];
} while (false);
__storeF64($l11 + 8288, $l32);
__storeF64($l11 + 8280, $l33);
break 4;
} while (false);
$l20 = 1;
if (($addr = $l11 + 8256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t826 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t826;
$l40 = $l26;
break 4;
} while (false);
F45::run(592564970, 1100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(592564970, 1147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l40 = 0;
$l45 = 0.0;
$l20 = 0;
} while (false);
$l35 = ($l35 + 1) & 0xFFFFFFFF;
if (($addr = $l11 + 8544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t827 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t827;
continue 2;
} while (false);
break;
}
$l20 = 1;
} while (false);
if (($addr = $l11 + 8544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t828 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t828;
$l35 = $l3 | ((int)((($l36 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))));
if (($addr = $l11 + 8280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t829;
do {
$t830 = (($l20 & 1) === 0);
if ($t830) { break 1; }
$t831 = (((int)(($l45 > (0.0)))) === 0);
if ($t831) { break 1; }
$t832 = $l35;
if ($t832) { break 1; }
$l33 = $l88;
do {
if (($addr = $l11 + 8288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t833 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $l45 + ($t833 - $l32);
$t834 = ($l88 < $l45);
if ($t834) { break 1; }
$l33 = $l88;
$t835 = ($l45 != $l45);
if ($t835) { break 1; }
do {
$t836 = ($l88 == $l45);
if ($t836) { break 1; }
$l33 = $l45;
break 2;
} while (false);
$l33 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l88))[1]))))[1];
} while (false);
do {
$t837 = ($l29 > $l33);
if ($t837) { break 1; }
$t838 = ($l33 != $l33);
if ($t838) { break 1; }
do {
$t839 = ($l29 == $l33);
if ($t839) { break 1; }
$l29 = $l33;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l33))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
__storeF64($l11 + 8280, $l29);
} while (false);
$l29 = ($l35) ? ((($l88 > $l29)) ? $l88 : $l29) : $l29;
do {
do {
do {
if (($addr = $l11 + 8272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t840 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t840;
$t841 = ($l41 === 0);
if ($t841) { break 1; }
$t842 = ($l29 > (0.0));
if ($t842) { break 2; }
} while (false);
$l33 = $l32 + $l29;
break 2;
} while (false);
do {
do {
do {
$t843 = $l27 & 255;
if ($t843) { break 1; }
$l14 = 0;
break 2;
} while (false);
$l14 = (\is_int($v64 = $l57 - $l41) ? $v64 : __sub64($l57, $l41));
$t844 = (($l57 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t844) { break 2; }
$l41 = ((($l57 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l57;
} while (false);
$l33 = $l32 + $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t845 = ($l41 === $l14);
if ($t845) { break 3; }
$t846 = F74::run(($l11 + 8496) & 0xFFFFFFFF, 24, 1185129941);
$l13 = $t846;
__storeF64($l13 + 16, $l33);
__storeF64($l13 + 8, $l32);
__storeF64($l13, $l55 + ($l50 + ($l85 + ($l56 * (__u64tof($l14))))));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
F45::run(592564970, 1328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l45 = 0.0;
$l42 = 1;
$l5 = 0;
$t847 = ($l35 === 0);
if ($t847) { continue 3; }
break 6;
} while (false);
$l13 = ($l13 + 112) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
break;
}
} while (false);
$l13 = $l5;
} while (false);
$t848 = ((($l42 | $l20) & 1) === 0);
if ($t848) { break 2; }
$l3 = $l5;
} while (false);
$l20 = ((int)(!(($l36 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) & ((int)((($l3 & 255) === 0)));
$l29 = ($l20) ? $l53 : (($l77) ? $l53 : (0.0));
$l32 = 0.0;
do {
$l33 = $l33 - $l87;
$t849 = (((int)(($l33 >= (0.0)))) === 0);
if ($t849) { break 1; }
$l32 = $l33;
$t850 = ($l33 != (0.0));
if ($t850) { break 1; }
$l32 = 0.0;
} while (false);
if (($addr = $l11 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t851 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1096, $t851);
__storeF64($l11 + 1088, $l82);
if (($addr = $l11 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t852 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1080, $l84 + $t852);
$l32 = ($l79 + $l32) + $l29;
$l32 = ($l20) ? $l32 : ((($l81 > $l32)) ? $l81 : $l32);
__storeF64($l11 + 1104, $l32);
do {
do {
$l29 = ($l32 - $l79) - $l29;
$t853 = (((int)(($l29 >= (0.0)))) === 0);
if ($t853) { break 1; }
$t854 = ($l29 != (0.0));
if ($t854) { break 2; }
} while (false);
$l29 = 0.0;
} while (false);
__storeF64($l11 + 1072, $l29);
if (($addr = $l11 + 8696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t855 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1064, $t855);
__storeF64($l11 + 1056, $l87);
__storeF64($l11 + 1048, $l85);
do {
$t856 = ($l78 === 0);
if ($t856) { break 1; }
F409::run($l0, ($l11 + 704) & 0xFFFFFFFF, $l24, $l82);
} while (false);
F596::run(($l11 + 944) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, ($l11 + 1080) & 0xFFFFFFFF, ($l11 + 1048) & 0xFFFFFFFF, $l76, $l20, ($l11 + 8520) & 0xFFFFFFFF, $l18, $l31, $l43);
$t857 = F147::run(($l11 + 944) & 0xFFFFFFFF, $l43);
$l14 = $t857;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t858 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t858;
$t859 = !(($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t859) { break 2; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t860;
do {
if (($addr = $l0 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t862 = ($t861 !== 0);
if ($t862) { break 1; }
__storeI64($l11 + 8728, 0);
__storeI64($l11 + 8720, $l41);
__storeI32($l11 + 8716, 0);
__storeI32($l11 + 8712, $l13);
F148::run(($l11 + 8712) & 0xFFFFFFFF, $l41, $l41, 1185129941);
if (($addr = $l11 + 8712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t863 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t863;
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t864;
if (($addr = $l11 + 8728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2632, $t865);
__storeI64($l0 + 2624, $l41);
__storeI32($l0 + 2620, 0);
__storeI32($l0 + 2616, $l13);
} while (false);
$l5 = __mul32((($l14 & 0xFFFFFFFF)), 696);
$l35 = ($l13 + $l5) & 0xFFFFFFFF;
$l13 = ($l35 + 456) & 0xFFFFFFFF;
do {
$t866 = __loadI64((($l35 + 472) & 0xFFFFFFFF));
$t867 = ($t866 === 0);
if ($t867) { break 1; }
$t868 = __loadI6432U($l13);
F85::run($t868);
} while (false);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t869 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t869 + $l5) & 0xFFFFFFFF;
$l13 = ($l5 + 480) & 0xFFFFFFFF;
do {
$t870 = __loadI64((($l5 + 496) & 0xFFFFFFFF));
$t871 = ($t870 === 0);
if ($t871) { break 1; }
$t872 = __loadI6432U($l13);
F85::run($t872);
} while (false);
if (($addr = $l11 + 8512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t873 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t873);
if (($addr = $l11 + 8504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t874 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t874);
if (($addr = $l11 + 8496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t875 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t875);
F558::run($l0, $l24, ($l11 + 944) & 0xFFFFFFFF);
$l76 = 0;
__storeI328($l0 + 3254, 0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t876 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l32 + $t876);
$l5 = 0;
$t877 = $l20;
if ($t877) { continue 4; }
F417::run($l0);
$t878 = __loadI6432U($l0 + 3208);
F420::run($l0, $l6, $l7, $l8, $l9, $l10, $t878);
$l5 = $l3;
continue 4;
} while (false);
do {
if (($addr = $l11 + 8512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t879 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t880 = ($t879 === 0);
if ($t880) { break 1; }
$t881 = __loadI6432U($l11 + 8496);
F85::run($t881);
} while (false);
if (($addr = $l11 + 8520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t882 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t883 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t884 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t882, $t883, $t884);
F417::run($l0);
continue 2;
} while (false);
break;
}
break;
}
F48::run(592564970, 1495);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(592564970, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(592564970, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1903025958, 1039);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 969);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 958);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1903025958, 930);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t885 = ($l15 + 4294967291) & 0xFFFFFFFF;
if ($t885 === 0) { break 3; } elseif ($t885 === 1) { break 1; } else { break 2; }
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t886 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t886;
$l12 = 0;
__storeI328($l1, 0);
do {
$t887 = ($l21 === 0);
if ($t887) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 5112) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F597::run($l0, ($l11 + 5112) & 0xFFFFFFFF, $l2, $l6, $l7, $l8, $l9, $l10);
} while (false);
__storeI328($l0 + 3253, 1);
F568::run($l0, $l28);
break 9;
} while (false);
$t888 = ($l15 !== 4);
if ($t888) { break 2; }
$t889 = (($l26 & 255) > 1);
if ($t889) { break 2; }
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t890 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t890;
$l12 = 0;
__storeI328($l1, 0);
$t891 = ($l21 === 0);
if ($t891) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 1432) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
$l37 = ($l0 + 2688) & 0xFFFFFFFF;
$t892 = F573::run(($l11 + 1432) & 0xFFFFFFFF, $l18, $l37);
$l98 = $t892;
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t893 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 10632, $t893);
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t894 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t894;
__storeI64($l11 + 10624, $l44);
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t895 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t895;
__storeI64($l11 + 10616, $l36);
$l14 = 0;
__storeI64($l11 + 1464, 0);
__storeI64($l11 + 1472, 0);
__storeI64($l11 + 1480, 0);
$l13 = ($l36 & 0xFFFFFFFF);
do {
$t896 = ($l44 === 0);
if ($t896) { break 1; }
$l1 = ($l13 + 4294967192) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t897 = ($l44 !== $l14);
if ($t897) { break 1; }
$l14 = $l44;
break 3;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t898 = F598::run($l1, $l18, $l31);
$t899 = (($t898 & 1) === 0);
if ($t899) { continue 1; }
break;
}
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
} while (false);
$l20 = 1;
if (($addr = $l11 + 1516) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t900 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t900;
do {
do {
do {
do {
$t901 = $l35 & 1;
if ($t901) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t902 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l99 = $l4;
$t903 = !(($l99 ^ \PHP_INT_MIN) < ($t902 ^ \PHP_INT_MIN));
if ($t903) { break 4; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t904 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t905 = __loadI328U((((($t904 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3084) & 0xFFFFFFFF));
$l20 = (int)(($t905 !== 2));
break 2;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t906 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l99 = $l4;
$t907 = !(($l99 ^ \PHP_INT_MIN) < ($t906 ^ \PHP_INT_MIN));
if ($t907) { break 2; }
} while (false);
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t908 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t909 = __loadI328U((((($t908 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3073) & 0xFFFFFFFF));
$l40 = $t909;
do {
do {
do {
do {
if (($addr = $l11 + 1534) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t910 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t910;
$t911 = ($l35 | ((int)(($l5 === 5)))) & 1;
if ($t911) { break 1; }
$t912 = F403::run($l0);
$l29 = $t912;
if (($addr = $l11 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t913 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t913;
$t914 = ($l32 > ($l29 + (0.02)));
if ($t914) { break 1; }
do {
$t915 = ((int)(!(($l14 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN)))) | ($l20 ^ 1);
if ($t915) { break 1; }
$t916 = F414::run($l0);
$t917 = ($l32 > ($t916 + (0.02)));
if ($t917) { break 2; }
} while (false);
__storeI64($l11 + 10608, 0);
__storeI64($l11 + 10600, 0);
__storeI64($l11 + 10592, 0);
$l86 = 0;
break 2;
} while (false);
__storeI64($l11 + 10608, 0);
__storeI64($l11 + 10600, 0);
__storeI64($l11 + 10592, 0);
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t918 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t918 + 1) & 0xFFFFFFFF;
$t919 = ($l1 === 0);
if ($t919) { break 3; }
__storeI32($l0 + 3232, $l1);
if (($addr = $l11 + 10632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t920 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t920;
__storeI64($l11 + 10632, 0);
__storeI64($l11 + 10616, 0);
__storeI64($l11 + 10624, 0);
$l14 = $l44;
$l1 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t921 = ($l14 === 0);
if ($t921) { break 2; }
__copy($__bloodpdfEngineM, ($l11 + 1544) & 0xFFFFFFFF, $l1, 104);
do {
$t922 = ($l36 !== 0);
if ($t922) { break 1; }
F329::run(($l11 + 1544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t923 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1628) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t924 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t924;
$t925 = !(($l21 ^ \PHP_INT_MIN) < ($t923 ^ \PHP_INT_MIN));
if ($t925) { break 4; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t926 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t927 = __loadI328U((((($t926 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
F406::run((($t927 === 2)) ? (($l11 + 10592) & 0xFFFFFFFF) : (($l11 + 10616) & 0xFFFFFFFF), ($l11 + 1544) & 0xFFFFFFFF);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t928 = __loadI64(0 + 1298456);
$l14 = $t928;
$l41 = $l14 & 4294967295;
__storeI64(0 + 1298456, ((($l41 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1)))) | ($l14 & -4294967296));
F153::run($l13, ($l13) ? ((($l36 === 0)) ? $l44 : 0) : $l44, $l36);
__storeI6432(0 + 1298456, $l14);
$l86 = 1;
if (($addr = $l11 + 10624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t929 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t929;
} while (false);
$l14 = 0;
$l1 = 0;
$l36 = 0;
do {
$t930 = ($l44 === 0);
if ($t930) { break 1; }
F78::run(($l11 + 88) & 0xFFFFFFFF, 0, 0, 0, 8, $l44, 0, 2668262901);
if (($addr = $l11 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t931 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t931;
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t932 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t932;
} while (false);
__storeI64($l11 + 9704, $l36);
__storeI64($l11 + 9696, 0);
__storeI32($l11 + 9692, 0);
__storeI32($l11 + 9688, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t933 = ($l44 !== $l14);
if ($t933) { break 1; }
if (($addr = $l11 + 9696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t934 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t934;
$l97 = (((1 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : 1;
$l90 = (((1 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN))) ? $l44 : 1;
if (($addr = $l11 + 10616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t935 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t935;
if (($addr = $l11 + 9688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t936 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t936;
$l19 = $l13;
$l14 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
do {
do {
do {
do {
do {
$t937 = ($l14 !== $l90);
if ($t937) { break 1; }
$l14 = (\is_int($v64 = $l90 + -1) ? $v64 : __add64($l90, -1));
$l36 = (\is_int($v64 = $l97 + -1) ? $v64 : __add64($l97, -1));
$l25 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t938 = ($l14 === 0);
if ($t938) { break 3; }
$t939 = ($l41 === 0);
if ($t939) { break 7; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t940 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t940;
$t941 = !(($l73 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t941) { break 6; }
$t942 = ($l36 === 0);
if ($t942) { break 5; }
$l13 = ($l13 + 8) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t943 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t943;
$t944 = !(($l90 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t944) { break 4; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1));
$t945 = __loadF64((((($l21 + (__mul32((($l90 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t946 = __loadF64((((($l21 + (__mul32((($l73 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l25 = __add64($l25, (((int)(($t945 > ($t946 + (0.5)))))));
continue 1;
}
} while (false);
$t947 = ($l14 === $l97);
if ($t947) { break 8; }
$t948 = __loadI64((($l13 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l25 = $t948;
$t949 = !(($l25 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t949) { break 7; }
$l73 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t950 = __loadF64((((($l21 + (__mul32((($l25 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l29 = $t950 + (0.5);
$l1 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t951 = (((int)(($l14 === 0))) === 0);
if ($t951) { break 1; }
$l14 = 0;
break 16;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t952 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t952;
$t953 = !(($l36 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t953) { break 7; }
$t954 = __loadF64((((($l21 + (__mul32((($l36 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t955 = (((int)(($t954 > $l29))) === 0);
if ($t955) { break 15; }
__storeI64((($l1 + 8) & 0xFFFFFFFF), $l36);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l30 = 1;
do {
do {
$t956 = ($l5 !== 5);
if ($t956) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t957 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t958 = !(($l99 ^ \PHP_INT_MIN) < ($t957 ^ \PHP_INT_MIN));
if ($t958) { break 2; }
$l14 = 0;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t959 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t959 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 2080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t960 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t960;
$l30 = 1;
do {
$t961 = __loadI64((($l1 + 2224) & 0xFFFFFFFF));
$l41 = $t961;
$t962 = ($l41 !== 0);
if ($t962) { break 1; }
$t963 = (($l36 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t963) { break 2; }
} while (false);
if (($addr = $l1 + 2216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t964 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t964;
__storeI64($l11 + 5136, $l41);
__storeI32($l11 + 5128, (($l41 === 0)) ? 1298688 : $l21);
if (($addr = $l1 + 2072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t965 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t965;
__storeI64($l11 + 5120, $l36);
__storeI32($l11 + 5112, (($l36 === 0)) ? 1298688 : $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t966 = ($l14 !== 2);
if ($t966) { break 1; }
$l30 = 0;
break 3;
} while (false);
$l36 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l1 = ((($l11 + 5112) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t967 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (\is_int($v64 = $t967 + 1) ? $v64 : __add64($t967, 1));
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t968 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t968 + 54) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = ($l1 + 64) & 0xFFFFFFFF;
do {
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$t969 = (((int)(($l14 === 0))) === 0);
if ($t969) { break 1; }
$l14 = $l36;
continue 3;
} while (false);
$t970 = __loadI328U((($l1 + 4294967290) & 0xFFFFFFFF));
$l13 = $t970;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t971 = \ord($__bloodpdfEngineM[$addr]);
$l19 = ((int)(($l13 === 5))) & ((int)((((($t971 + 4294967295) & 0xFFFFFFFF) & 255) < 3)));
$l1 = $l21;
$t972 = (((($l13 + 4294967295) & 0xFFFFFFFF) & 255) < 3);
if ($t972) { continue 1; }
$l1 = $l21;
$t973 = $l19;
if ($t973) { continue 1; }
break;
}
break;
}
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t974 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t975 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t976 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F409::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $t974, $t975 + $t976);
do {
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t977 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t978 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t978;
$t979 = !(($l1 ^ \PHP_INT_MIN) < ($t977 ^ \PHP_INT_MIN));
if ($t979) { break 1; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t980 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t980 + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t981 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t981;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t982 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t982;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t983 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t984 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l89 = $t983 + $t984;
$l96 = 0;
do {
$t985 = $l86;
if ($t985) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t986 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t987 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t987;
$t988 = F405::run(($l11 + 1432) & 0xFFFFFFFF, $l18, $l31, (($l14 === 0)) ? 1298688 : $t986, $l14);
$l96 = $t988;
} while (false);
do {
$t989 = (((int)(($l89 > (0.0)))) === 0);
if ($t989) { break 1; }
$t990 = F414::run($l0);
$t991 = (((int)(($l89 > $t990))) === 0);
if ($t991) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t992 = \ord($__bloodpdfEngineM[$addr]);
$t993 = $t992 & 1;
if ($t993) { break 1; }
F417::run($l0);
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t994 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l63 = $t994;
__storeI32($l11 + 5020, $l63);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t995 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t995;
__storeF64($l11 + 1224, $l56);
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t996 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t997 = !(($l63 ^ \PHP_INT_MIN) < ($t996 ^ \PHP_INT_MIN));
if ($t997) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t998 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t999 = __loadI64((((($t998 + ((($l63 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
__storeI64($l11 + 704, $t999);
do {
do {
$t1000 = ($l86 === 0);
if ($t1000) { break 1; }
F599::run(($l11 + 9408) & 0xFFFFFFFF, $l0, $l63);
break 2;
} while (false);
__storeI64($l11 + 9424, 0);
__storeI64($l11 + 9416, 0);
__storeI64($l11 + 9408, 0);
} while (false);
__storeI64($l11 + 10280, 0);
__storeI328($l11 + 829, 1);
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1001 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1002 = !(($l99 ^ \PHP_INT_MIN) < ($t1001 ^ \PHP_INT_MIN));
if ($t1002) { break 1; }
$l55 = $l32 + $l29;
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1003 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l88 = $t1003;
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1004 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1005 = __loadI328U((((($t1004 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t1006 = ($t1005 !== 1);
if ($t1006) { break 1; }
__storeF64($l0 + 3160, $l55 + $l88);
} while (false);
$l16 = ($l0 + 3144) & 0xFFFFFFFF;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1007 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l89 + $t1007);
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1008 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1009 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1009;
F410::run(($l11 + 5112) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, $l31, (($l14 === 0)) ? 1298688 : $t1008, $l14);
if (($addr = $l11 + 5120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1010 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1010;
F581::run(($l11 + 1768) & 0xFFFFFFFF, ($l11 + 10616) & 0xFFFFFFFF);
if (($addr = $l0 + 3257) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1011 = \ord($__bloodpdfEngineM[$addr]);
$l69 = $t1011;
__storeI328($l0 + 3257, $l69 | ($l35 & 1));
$l3 = ($l0 + 1616) & 0xFFFFFFFF;
$l17 = ($l0 + 2320) & 0xFFFFFFFF;
$l24 = ($l0 + 1896) & 0xFFFFFFFF;
$l58 = $l20 ^ 1;
$l92 = $l86 & ($l98 ^ 1);
$l42 = ((($l11 + 8712) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l22 = ((($l11 + 10377) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l46 = (($l11 + 1872) & 0xFFFFFFFF) | 1;
$l27 = ((($l11 + 10640) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l90 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t1012 = !(($l90 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t1012) { break 1; }
if (($addr = $l11 + 9696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1013 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1013;
$t1014 = !(($l90 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t1014) { break 7; }
if (($addr = $l11 + 9688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1015 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1015;
$l65 = ((($l90 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l15 = ($l13 + $l65) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1016 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1016;
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1017 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t1017;
$t1018 = !(($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1018) { break 6; }
if (($addr = $l11 + 1768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1019 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1019;
$l1 = ($l5 + (__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1020 = \ord($__bloodpdfEngineM[$addr]);
$t1021 = $t1020;
if ($t1021) { break 2; }
$l47 = 0.0;
$l34 = 0.0;
break 3;
} while (false);
if (($addr = $l11 + 1768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1022 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1023 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1024 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F600::run($t1022, $t1023, $t1024);
do {
if (($addr = $l11 + 9704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1025 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1026 = ($t1025 === 0);
if ($t1026) { break 1; }
$t1027 = __loadI6432U($l11 + 9688);
F85::run($t1027);
} while (false);
__storeF64($l0 + 3160, $l88);
__storeI328($l0 + 3257, $l69);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1028 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $l55 + $t1028;
__storeF64($l0 + 3144, $l32);
$t1029 = ($l86 === 0);
if ($t1029) { break 22; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1030 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1516) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1031 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1031;
$t1032 = !(($l1 ^ \PHP_INT_MIN) < ($t1030 ^ \PHP_INT_MIN));
if ($t1032) { break 4; }
$t1033 = (($l35 & 1) === 0);
if ($t1033) { break 18; }
if (($addr = $l11 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1034 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F601::run($l0, $l63, $l56 + $t1034);
break 19;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1035 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1035;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1036 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $l47 + $t1036;
} while (false);
$l48 = $l47 - $l29;
$l50 = (((int)(($l48 >= (0.0)))) ^ ((int)(($l48 != (0.0))))) ? (0.0) : $l48;
$l52 = (\is_int($v64 = $l90 + -1) ? $v64 : __add64($l90, -1));
if (($addr = $l11 + 1534) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1037 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t1037 & 255;
$l19 = (int)(($l26 !== 5));
$l73 = $l90;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l33 = $l34 + (-1.0);
$l45 = ($l34 + $l50) - $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l36 = $l73;
$l73 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
$l39 = (int)(!(($l73 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN)));
$t1038 = $l39;
if ($t1038) { break 1; }
do {
$t1039 = !(($l73 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN));
if ($t1039) { break 1; }
do {
$l21 = ($l13 + (((($l73 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1040 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1040;
$t1041 = !(($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1041) { break 1; }
do {
do {
$l1 = ($l5 + (__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1042 = \ord($__bloodpdfEngineM[$addr]);
$t1043 = $t1042;
if ($t1043) { break 1; }
$l29 = 0.0;
$l32 = 0.0;
break 2;
} while (false);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1044 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1045 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t1045;
$l29 = $t1044 + $l32;
} while (false);
$t1046 = (((int)(($l32 < $l33))) === 0);
if ($t1046) { break 3; }
$t1047 = $l19;
if ($t1047) { break 4; }
$t1048 = F414::run($l0);
$t1049 = (((int)(($l45 > ($t1048 + (0.02))))) === 0);
if ($t1049) { break 4; }
do {
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1050 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1050;
$t1051 = !(($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1051) { break 1; }
$l1 = ($l5 + (__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1052 = \ord($__bloodpdfEngineM[$addr]);
$t1053 = ($t1052 === 0);
if ($t1053) { break 5; }
do {
do {
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1054 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1054;
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1055 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1055;
$t1056 = !(($l21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1056) { break 1; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1057 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1057;
$l21 = ($l20 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l21 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1058 = \ord($__bloodpdfEngineM[$addr]);
$t1059 = F602::run($l40, $t1058);
$l4 = $t1059;
if (($addr = $l21 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1060 = \ord($__bloodpdfEngineM[$addr]);
$t1061 = $t1060;
if ($t1061) { break 7; }
$t1062 = __loadI328U((($l21 + 1608) & 0xFFFFFFFF));
$t1063 = ($t1062 === 0);
if ($t1063) { break 7; }
$l21 = $l4 & 255;
$t1064 = ($l21 > 4);
if ($t1064) { break 7; }
$t1065 = ($l21 === 3);
if ($t1065) { break 7; }
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1066 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l99 = $t1066;
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1067 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1067;
$t1068 = !(($l21 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN));
if ($t1068) { break 2; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1069 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1070 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t1070;
$t1071 = __loadF64((($l38 + ((($l21 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l32 = $t1069 - $t1071;
$l91 = $l32 + (-1.0);
$l85 = $l32 + (0.5);
$l23 = ($l14 & 0xFFFFFFFF);
$l14 = $l52;
$l21 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1072 = ($l36 === $l14);
if ($t1072) { break 7; }
do {
do {
do {
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1073 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t1073;
$t1074 = !(($l97 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1074) { break 1; }
$l1 = ($l5 + (__mul32((($l97 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1075 = \ord($__bloodpdfEngineM[$addr]);
$t1076 = ($t1075 === 0);
if ($t1076) { break 3; }
do {
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1077 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1077;
$t1078 = !(($l4 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN));
if ($t1078) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1079 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t1079;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1080 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l38 + ((($l4 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1081 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1082 = ((($l32 + $t1080) + $t1081) <= $l85);
if ($t1082) { break 4; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1083 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1084 = (($l32 - $t1083) > $l91);
if ($t1084) { break 12; }
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1085 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1085;
$t1086 = ($l1 >= $l23);
if ($t1086) { break 3; }
$l1 = ($l20 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1087 = \ord($__bloodpdfEngineM[$addr]);
$t1088 = $t1087;
if ($t1088) { break 12; }
if (($addr = $l1 + 588) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1089 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1090 = ($t1089 > 1);
if ($t1090) { break 12; }
if (($addr = $l1 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1091 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1092 = $t1091;
if ($t1092) { break 12; }
$t1093 = __loadI64((($l1 + 552) & 0xFFFFFFFF));
$l97 = $t1093;
$t1094 = __loadI64((($l1 + 544) & 0xFFFFFFFF));
$t1095 = (((($l97 < -6917529027641081856)) ? (((($l97 >> 56) & 255)) & 31) : $t1094) !== 0);
if ($t1095) { break 12; }
$t1096 = __loadI64((($l1 + 2208) & 0xFFFFFFFF));
$l97 = $t1096;
$t1097 = __loadI64((($l1 + 2200) & 0xFFFFFFFF));
$t1098 = (((($l97 < -6917529027641081856)) ? (((($l97 >> 56) & 255)) & 31) : $t1097) !== 0);
if ($t1098) { break 12; }
$t1099 = __loadI328U((($l1 + 1488) & 0xFFFFFFFF));
$t1100 = $t1099;
if ($t1100) { break 12; }
if (($addr = $l1 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1102 = (((int)(($t1101 <= (0.0)))) === 0);
if ($t1102) { break 12; }
if (($addr = $l1 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1103 = \ord($__bloodpdfEngineM[$addr]);
$t1104 = F602::run($l40, $t1103);
$t1105 = (($t1104 & 255) < 2);
if ($t1105) { break 4; }
break 12;
} while (false);
F48::run(2003119852, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2003119852, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(308796871, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(2048776097, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2003119852, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2003119852, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 449);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l33 = 0.0;
do {
$l29 = $l34 - $l47;
$t1106 = (((int)(($l29 >= (0.0)))) === 0);
if ($t1106) { break 1; }
$l33 = $l29;
$t1107 = ($l29 != (0.0));
if ($t1107) { break 1; }
$l33 = 0.0;
} while (false);
$l1 = ((int)(($l90 === 0))) & ((int)(($l26 === 5)));
$l21 = $l1 | (((int)(($l48 >= (0.0)))) ^ 1);
$l1 = ($l21 ^ ($l21 | ((int)(($l48 != (0.0)))))) ^ $l1;
if (($addr = $l11 + 10280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l99 = $t1108;
$l32 = 0.0;
do {
$t1109 = ($l73 !== $l44);
if ($t1109) { break 1; }
$l32 = 0.0;
$t1110 = ($l99 === 0);
if ($t1110) { break 1; }
$t1111 = F603::run(($l11 + 1432) & 0xFFFFFFFF, $l18);
$l21 = $t1111;
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = ($l21 & 1) ? ((($t1112 == $l88)) ? $l55 : (0.0)) : (0.0);
} while (false);
$l29 = ($l1) ? $l48 : (0.0);
$l1 = 0;
$l14 = $l90;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l68 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l13 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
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
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1113 = (($l36 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1113) { break 2; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1114;
$t1115 = !(($l25 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1115) { break 3; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l21 = ($l5 + (__mul32((($l25 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1116 = \ord($__bloodpdfEngineM[$addr]);
$t1117 = ($t1116 === 0);
if ($t1117) { continue 1; }
break;
}
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1119;
$t1120 = (($l1 ^ \PHP_INT_MIN) < ($t1118 ^ \PHP_INT_MIN));
if ($t1120) { break 3; }
F48::run(1334131450, 590);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1121 = F416::run($l4);
$l38 = $t1121;
$l20 = 0;
$l1 = 0;
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1122 = \ord($__bloodpdfEngineM[$addr]);
$t1123 = ($l58 | $t1122) & 1;
if ($t1123) { break 1; }
$l1 = 0;
$t1124 = F414::run($l0);
$t1125 = (((int)((($l33 + $l29) > ($t1124 + (0.02))))) === 0);
if ($t1125) { break 1; }
$l1 = 0;
$t1126 = F414::run($l0);
if (($addr = $l11 + 829) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1127 = \ord($__bloodpdfEngineM[$addr]);
$l48 = $t1126 - ((($l99 !== 0)) ? $l29 : (($t1127 & 1) ? $l29 : (0.0)));
$t1128 = ($l48 <= (1.0));
if ($t1128) { break 1; }
$l52 = (\is_int($v64 = $l90 + -1) ? $v64 : __add64($l90, -1));
$l85 = $l48 + (-0.5);
$l13 = ($l13 + $l65) & 0xFFFFFFFF;
$l1 = 0;
$l25 = 0;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l1;
$l14 = (\is_int($v64 = $l52 + $l25) ? $v64 : __add64($l52, $l25));
$l1 = ($l13 + (((($l25 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1129 = ($l36 === $l14);
if ($t1129) { break 3; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l97 = $t1130;
$t1131 = !(($l97 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1131) { break 7; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
$l21 = ($l5 + (__mul32((($l97 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1132 = \ord($__bloodpdfEngineM[$addr]);
$t1133 = ($t1132 === 0);
if ($t1133) { continue 1; }
break;
}
do {
do {
if (($addr = $l21 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t1134 - $l47;
$t1135 = (((int)(($l45 >= (0.0)))) === 0);
if ($t1135) { break 1; }
$t1136 = ($l45 != (0.0));
if ($t1136) { break 2; }
} while (false);
$l45 = 0.0;
} while (false);
$l1 = 1;
$t1137 = ($l45 >= $l85);
if ($t1137) { continue 1; }
do {
if (($addr = $l21 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1138 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $l48 - $l45;
$l91 = $l50 + (0.02);
$t1139 = (((int)(($t1138 <= $l91))) === 0);
if ($t1139) { break 1; }
$l23 = 1;
$l1 = $l26;
continue 2;
} while (false);
do {
$l21 = ($l21 + 8) & 0xFFFFFFFF;
$t1140 = F598::run($l21, $l18, $l31);
$t1141 = (($t1140 & 1) === 0);
if ($t1141) { break 1; }
$t1142 = F604::run($l21, $l18, $l31, $l50);
$t1143 = ($t1142 > $l91);
if ($t1143) { break 1; }
$l1 = 1;
$t1144 = F577::run($l21, $l50, $l18, $l31, 0);
$t1145 = $t1144 & 1;
if ($t1145) { break 1; }
$l23 = 1;
continue 2;
} while (false);
$l1 = 1;
$t1146 = ($l45 > (0.5));
if ($t1146) { continue 1; }
break;
}
$l1 = 0;
break 2;
} while (false);
$l1 = $l26 & $l23;
} while (false);
$l21 = 0;
$t1147 = ($l86 === 0);
if ($t1147) { break 7; }
$l20 = $l1;
$l21 = $l1;
$t1148 = F403::run($l0);
$t1149 = ($l1 | (((int)(($l33 > ($t1148 + (0.02))))) ^ 4294967295)) & 1;
if ($t1149) { break 7; }
$l20 = 1;
$t1150 = ($l98 | $l19) & 1;
if ($t1150) { break 6; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1151 = \ord($__bloodpdfEngineM[$addr]);
$t1152 = $t1151 & 1;
if ($t1152) { break 6; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1154 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1155 = ($t1153 <= ($t1154 + (0.02)));
if ($t1155) { break 6; }
$l52 = (\is_int($v64 = $l73 - $l90) ? $v64 : __sub64($l73, $l90));
$l97 = __add64(((\is_int($v64 = $l36 - $l90) ? $v64 : __sub64($l36, $l90))), 1);
$t1156 = F414::run($l0);
$l45 = ($l47 - $l29) + $t1156;
$l14 = 0;
$l1 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1157 = ($l97 !== $l14);
if ($t1157) { break 1; }
$l14 = $l52;
break 7;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1158;
$t1159 = !(($l25 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1159) { break 5; }
do {
$l21 = ($l5 + (__mul32((($l25 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1160 = \ord($__bloodpdfEngineM[$addr]);
$t1161 = ($t1160 === 0);
if ($t1161) { break 1; }
if (($addr = $l21 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1162 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1163 = F577::run(($l21 + 8) & 0xFFFFFFFF, $l45 - $t1162, $l18, $l31, 0);
$t1164 = $t1163 & 1;
if ($t1164) { break 7; }
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1334131450, 580);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1165 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t1165 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l21 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1166 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t1166;
if (($addr = $l21 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1167 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t1167;
$t1168 = ($l21 + 4294967295) & 0xFFFFFFFF;
if ($t1168 === 0) { break 6; } elseif ($t1168 === 1) { break 8; } elseif ($t1168 === 2) { break 7; } elseif ($t1168 === 3) { break 7; } elseif ($t1168 === 4) { break 7; } elseif ($t1168 === 5) { break 7; } else { break 8; }
} while (false);
F48::run(1395797795, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1146629169, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = (int)(!(($l14 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)));
break 2;
} while (false);
$l21 = 1;
} while (false);
do {
do {
$t1169 = (($l38 & 1) === 0);
if ($t1169) { break 1; }
do {
$l1 = (int)(($l99 === 0));
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1170 = \ord($__bloodpdfEngineM[$addr]);
$t1171 = (($l1 & $t1170) !== 1);
if ($t1171) { break 1; }
$t1172 = (((($l4 + 4294967289) & 0xFFFFFFFF) & 255) < 252);
if ($t1172) { break 3; }
} while (false);
if (($addr = $l11 + 829) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1173 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t1173;
F605::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $l2, $l96, $l89, $l4, ($l11 + 5020) & 0xFFFFFFFF, ($l11 + 1224) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, ($l11 + 829) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
$t1174 = (($l86 & ($l1 & $l21)) !== 1);
if ($t1174) { break 2; }
if (($addr = $l11 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1175;
if (($addr = $l11 + 5020) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l63 = $t1176;
F599::run(($l11 + 1328) & 0xFFFFFFFF, $l0, $l63);
do {
if (($addr = $l11 + 9424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1178 = ($t1177 === 0);
if ($t1178) { break 1; }
$t1179 = __loadI6432U($l11 + 9408);
F85::run($t1179);
} while (false);
if (($addr = $l11 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9424, $t1180);
if (($addr = $l11 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9416, $t1181);
if (($addr = $l11 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9408, $t1182);
break 2;
} while (false);
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1183 = \ord($__bloodpdfEngineM[$addr]);
$t1184 = ($l21 | $t1183) & 1;
if ($t1184) { break 1; }
do {
$t1185 = F414::run($l0);
$t1186 = ((($l33 + $l29) + $l32) > ($t1185 + (0.02)));
if ($t1186) { break 1; }
$t1187 = ($l92 === 0);
if ($t1187) { break 2; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1188 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1189 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1190 = (((int)(($t1188 > ($t1189 + (0.02))))) === 0);
if ($t1190) { break 2; }
$t1191 = F414::run($l0);
$t1192 = F606::run($l5, $l41, $l15, (\is_int($v64 = $l73 - $l90) ? $v64 : __sub64($l73, $l90)), ($l47 - $l29) + $t1191, 1, $l18);
$t1193 = (($t1192 & 1) === 0);
if ($t1193) { break 2; }
} while (false);
if (($addr = $l11 + 829) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1194 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t1194;
F605::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $l2, $l96, $l89, 0, ($l11 + 5020) & 0xFFFFFFFF, ($l11 + 1224) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, ($l11 + 829) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
$t1195 = (($l86 & ($l1 & ((int)(($l99 === 0))))) !== 1);
if ($t1195) { break 2; }
if (($addr = $l11 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1196 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1196;
if (($addr = $l11 + 5020) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l63 = $t1197;
do {
if (($addr = $l11 + 9424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1199 = ($t1198 === 0);
if ($t1199) { break 1; }
$t1200 = __loadI6432U($l11 + 9408);
F85::run($t1200);
} while (false);
__storeI64($l11 + 9424, 0);
__storeI64($l11 + 9416, 0);
__storeI64($l11 + 9408, 0);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1201;
$l25 = (\is_int($v64 = $l14 - $l63) ? $v64 : __sub64($l14, $l63));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN))) ? 0 : $l25;
$l1 = (((($l63 * 920) & 0xFFFFFFFF)) + 600) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1202 = ($l14 === 0);
if ($t1202) { break 3; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1204 = __loadI64((($t1203 + $l1) & 0xFFFFFFFF));
$l25 = $t1204;
$t1205 = F74::run(($l11 + 9408) & 0xFFFFFFFF, 8, 2668262901);
__storeI64($t1205, $l25);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 829) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1206 = \ord($__bloodpdfEngineM[$addr]);
$t1207 = (((((int)(($l99 !== 0))) | $t1206) & 1) === 0);
if ($t1207) { break 1; }
$t1208 = ($l29 == (0.0));
if ($t1208) { break 1; }
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1209 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l16, $l29 + $t1209);
} while (false);
do {
do {
do {
do {
do {
do {
$t1210 = (($l20 & 1) === 0);
if ($t1210) { break 1; }
$l97 = (\is_int($v64 = $l73 - $l90) ? $v64 : __sub64($l73, $l90));
break 2;
} while (false);
$t1211 = ($l92 === 0);
if ($t1211) { break 2; }
$l97 = (\is_int($v64 = $l73 - $l90) ? $v64 : __sub64($l73, $l90));
$t1212 = F414::run($l0);
$t1213 = F606::run($l5, $l41, $l15, $l97, $l47 + $t1212, 0, $l18);
$t1214 = (($t1213 & 1) === 0);
if ($t1214) { break 2; }
} while (false);
if (($addr = $l0 + 3256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1215 = \ord($__bloodpdfEngineM[$addr]);
$l70 = $t1215;
__storeI328($l0 + 3256, 1);
do {
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t1216 + 1) & 0xFFFFFFFF;
$t1217 = ($l1 === 0);
if ($t1217) { break 1; }
if (($addr = $l0 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1218 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t1218;
if (($addr = $l0 + 3253) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1219 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t1219;
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1220 = \ord($__bloodpdfEngineM[$addr]);
$l65 = $t1220;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1221 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t1221;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1222 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1222;
__storeI32($l0 + 3220, $l1);
$l61 = ($l19 + 128) & 0xFFFFFFFF;
$l26 = (((($l19 * 920) & 0xFFFFFFFF)) + 568) & 0xFFFFFFFF;
$l99 = $l19;
$l25 = 0;
if (($addr = $l11 + 1772) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l93 = $t1223;
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t1224;
$l85 = $l48;
$l38 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
do {
$t1225 = ($l25 === $l97);
if ($t1225) { break 1; }
$t1226 = __loadI64((($l15 + (((($l25 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t1226;
$t1227 = !(($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1227) { break 2; }
$l1 = ($l14 & 0xFFFFFFFF);
do {
$t1228 = ($l90 !== 0);
if ($t1228) { break 1; }
__storeI64($l11 + 1128, 0);
__storeI64($l11 + 1120, $l41);
$l93 = 0;
__storeI32($l11 + 1116, 0);
__storeI32($l11 + 1112, $l5);
F583::run(($l11 + 1112) & 0xFFFFFFFF, $l41, $l41, 164928061);
if (($addr = $l11 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t1229;
if (($addr = $l11 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t1230;
if (($addr = $l11 + 1112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1231;
} while (false);
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
$l1 = ($l5 + ((($l1 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1232 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t1232;
__copy($__bloodpdfEngineM, ($l11 + 8712) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
__storeI328($l1, 0);
$t1233 = ($l21 === 0);
if ($t1233) { continue 12; }
__copy($__bloodpdfEngineM, ($l11 + 1656) & 0xFFFFFFFF, $l42, 104);
if (($addr = $l11 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1234 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t1234;
$l29 = $l48 + ($l45 - $l47);
$l1 = 0;
$l21 = $l26;
$l36 = $l99;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1235;
do {
$t1236 = ($l1 !== 128);
if ($t1236) { break 1; }
$l1 = $l61;
break 3;
} while (false);
$t1237 = !(($l36 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1237) { break 5; }
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1238 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1238;
$l13 = ($l4 + $l21) & 0xFFFFFFFF;
$t1239 = __loadF64((($l13 + 288) & 0xFFFFFFFF));
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1240 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t1239 - $t1240;
$t1241 = (((int)(($l29 < ($l32 + (-0.01))))) === 0);
if ($t1241) { break 1; }
$l1 = ($l36 & 0xFFFFFFFF);
break 3;
} while (false);
do {
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1242 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t1242;
$t1243 = ($l32 <= ($l33 + (0.5)));
if ($t1243) { break 1; }
$t1244 = (($l1 ^ $l19) === 4294967295);
if ($t1244) { break 7; }
$l29 = $l29 - $l32;
do {
$l20 = ((($l19 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t1245 = (($l20 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1245) { break 1; }
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1246;
__storeI64($l11 + 9936, $l14);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9928, $t1247);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 9920, $t1248);
do {
do {
$t1249 = ($l14 > 0);
if ($t1249) { break 1; }
$t1250 = ($l14 !== -5764607523034234880);
if ($t1250) { break 2; }
} while (false);
F73::run(($l11 + 9920) & 0xFFFFFFFF);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1251 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1251;
if (($addr = $l11 + 9936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1252;
} while (false);
if (($addr = $l0 + 3258) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1253 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1254 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F548::run(($l11 + 5112) & 0xFFFFFFFF, $l17, $l3, $l20, ($l11 + 9920) & 0xFFFFFFFF, $t1253, $t1254, 0);
do {
$t1255 = ($l14 < 1);
if ($t1255) { break 1; }
F64::run(($l11 + 9920) & 0xFFFFFFFF);
} while (false);
F549::run($l0, ($l11 + 5112) & 0xFFFFFFFF);
} while (false);
$l29 = $l29 + $l33;
$l21 = ($l21 + 920) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = ($l19 + $l1) & 0xFFFFFFFF;
} while (false);
__storeI32($l0 + 3208, $l1);
$t1256 = !(($l1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1256) { break 5; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1257 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t1257 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1258 = __loadI64((($l21 + 568) & 0xFFFFFFFF));
__storeI64($l11 + 9792, $t1258);
$t1259 = __loadI64((($l21 + 576) & 0xFFFFFFFF));
__storeI64($l11 + 9800, $t1259);
$t1260 = __loadI64((($l21 + 584) & 0xFFFFFFFF));
$l14 = $t1260;
__storeI64($l11 + 9808, $l14);
do {
do {
$t1261 = ($l14 > 0);
if ($t1261) { break 1; }
$t1262 = ($l14 !== -5764607523034234880);
if ($t1262) { break 2; }
} while (false);
F73::run(($l11 + 9792) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1264 = ($t1263 < 1);
if ($t1264) { break 1; }
F64::run($l37);
} while (false);
if (($addr = $l11 + 9808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 16, $t1265);
if (($addr = $l11 + 9800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 8, $t1266);
if (($addr = $l11 + 9792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37, $t1267);
do {
do {
$t1268 = ($l1 !== $l19);
if ($t1268) { break 1; }
$l32 = $l29;
$l1 = $l23;
$l21 = $l65;
break 2;
} while (false);
$l32 = 0.0;
do {
$t1269 = (((int)(($l29 >= (0.0)))) === 0);
if ($t1269) { break 1; }
$l32 = $l29;
$t1270 = ($l29 != (0.0));
if ($t1270) { break 1; }
$l32 = 0.0;
} while (false);
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1271 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = (int)(($l29 <= ($t1271 + (0.5))));
$l1 = 0;
} while (false);
__storeF64($l0 + 3144, $l32);
__storeI328($l0 + 3254, $l21 & 1);
__storeI328($l0 + 3253, $l1 & 1);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1740) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1273;
$t1274 = !(($l1 ^ \PHP_INT_MIN) < ($t1272 ^ \PHP_INT_MIN));
if ($t1274) { break 6; }
$l13 = 0;
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t1275 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1276 = \ord($__bloodpdfEngineM[$addr]);
$t1277 = F602::run($l40, $t1276);
$t1278 = (($t1277 & 255) > 1);
if ($t1278) { break 1; }
$t1279 = __loadI328U((($l1 + 1488) & 0xFFFFFFFF));
$t1280 = $t1279;
if ($t1280) { break 1; }
$t1281 = __loadI328U((($l1 + 1608) & 0xFFFFFFFF));
$t1282 = ($t1281 === 0);
if ($t1282) { break 1; }
$t1283 = __loadI328U((($l1 + 1656) & 0xFFFFFFFF));
$l13 = (int)(($t1283 !== 0));
} while (false);
do {
do {
do {
$t1284 = ($l30 === 0);
if ($t1284) { break 1; }
$t1285 = $l13;
if ($t1285) { break 2; }
$t1286 = __loadI328U((($l1 + 1488) & 0xFFFFFFFF));
$l21 = $t1286;
$t1287 = ($l21 === 2);
if ($t1287) { break 2; }
$t1288 = ($l21 !== 3);
if ($t1288) { break 1; }
$t1289 = __loadF64((($l1 + 1480) & 0xFFFFFFFF));
$t1290 = ($t1289 != (0.0));
if ($t1290) { break 2; }
} while (false);
$t1291 = __loadI328U((($l1 + 3038) & 0xFFFFFFFF));
$t1292 = ($t1291 === 0);
if ($t1292) { break 1; }
if (($addr = $l11 + 1680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1293 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F607::run(($l11 + 1656) & 0xFFFFFFFF, $l45 + $t1293, $l18, 0);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1294 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1295 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t1295;
$l29 = $t1294 + $l33;
if (($addr = $l11 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1296 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t1296;
break 2;
} while (false);
if (($addr = $l11 + 1680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1297 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t1297;
$l29 = $l32 + $l33;
$l1 = 0;
$t1298 = F608::run(($l11 + 1656) & 0xFFFFFFFF, $l18);
$t1299 = (($t1298 & 1) === 0);
if ($t1299) { break 12; }
} while (false);
$l32 = ($l45 + ((($l33 > (0.0))) ? $l33 : (0.0))) + (0.02);
$l14 = 0;
if (($addr = $l11 + 1688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1300 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1300;
if (($addr = $l11 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t1301;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1302 = ($l36 !== $l14);
if ($t1302) { break 1; }
$l14 = $l36;
break 12;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1304 = __loadI32((($l1 + 84) & 0xFFFFFFFF));
$l21 = $t1304;
$t1305 = !(($l21 ^ \PHP_INT_MIN) < ($t1303 ^ \PHP_INT_MIN));
if ($t1305) { break 8; }
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1307 = __loadI328U((((($t1306 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t1308 = (($t1307 & 6) === 2);
if ($t1308) { break 1; }
$t1309 = F609::run($l1, $l18, 0);
$t1310 = ($t1309 > $l32);
if ($t1310) { break 12; }
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l11 + 1784, $l90);
__storeI64($l11 + 1776, $l41);
__storeI32($l11 + 1772, $l93);
__storeI32($l11 + 1768, $l5);
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1311 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1311;
$l21 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1312 = ($l21 > $l1);
if ($t1312) { break 7; }
__storeI328($l0 + 3256, $l70);
__storeI32($l0 + 3220, $l21);
__storeI32($l0 + 3208, $l38);
__storeF64($l0 + 3168, $l50);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1314 = !(($l38 ^ \PHP_INT_MIN) < ($t1313 ^ \PHP_INT_MIN));
if ($t1314) { break 8; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1315 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t1315 + ((($l38 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1316 = __loadI64((($l1 + 568) & 0xFFFFFFFF));
__storeI64($l11 + 1112, $t1316);
$t1317 = __loadI64((($l1 + 576) & 0xFFFFFFFF));
__storeI64($l11 + 1120, $t1317);
$t1318 = __loadI64((($l1 + 584) & 0xFFFFFFFF));
$l14 = $t1318;
__storeI64($l11 + 1128, $l14);
do {
do {
$t1319 = ($l14 > 0);
if ($t1319) { break 1; }
$t1320 = ($l14 !== -5764607523034234880);
if ($t1320) { break 2; }
} while (false);
F73::run(($l11 + 1112) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1322 = ($t1321 < 1);
if ($t1322) { break 1; }
F64::run($l37);
} while (false);
if (($addr = $l11 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 16, $t1323);
if (($addr = $l11 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 8, $t1324);
if (($addr = $l11 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37, $t1325);
__storeI328($l0 + 3253, 1);
__storeF64($l0 + 3144, $l85);
break 14;
} while (false);
F48::run(82464030, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(82464030, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(82464030, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(82464030, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(82464030, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(618886511, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(82464030, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(82464030, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = (int)((($l14 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)));
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1326 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1326;
__copy($__bloodpdfEngineM, $l27, ($l11 + 1656) & 0xFFFFFFFF, 104);
__storeI328($l11 + 1872, 1);
__copy($__bloodpdfEngineM, $l46, ($l11 + 10640) & 0xFFFFFFFF, 111);
F610::run($l0, ($l11 + 1872) & 0xFFFFFFFF, $l2, $l13, $l6, $l7, $l8, $l9, $l10);
do {
if (($addr = $l11 + 1872) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1327 = \ord($__bloodpdfEngineM[$addr]);
$t1328 = ($t1327 !== 1);
if ($t1328) { break 1; }
F571::run(($l11 + 1872) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1329 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1329;
do {
do {
$t1330 = ($l1 === 0);
if ($t1330) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1331;
$l52 = $l21;
$l36 = (\is_int($v64 = $l14 - $l52) ? $v64 : __sub64($l14, $l52));
$l36 = ((($l14 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? 0 : $l36;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1332 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ((($t1332 + ((($l21 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF;
$l4 = (($l13 > $l21)) ? $l13 : $l21;
$l14 = (\is_int($v64 = $l4 - $l52) ? $v64 : __sub64($l4, $l52));
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1333 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t1333;
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1334 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t1334;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1335 = ($l14 === 0);
if ($t1335) { break 2; }
$t1336 = ($l36 === 0);
if ($t1336) { break 5; }
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1337 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t1337 - $l33;
$t1338 = ($l29 <= ($l32 + (0.02)));
if ($t1338) { break 1; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1));
$l1 = ($l1 + 920) & 0xFFFFFFFF;
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l29 = $l45 + ($l29 - $l32);
continue 2;
} while (false);
break;
}
$l4 = $l21;
break 2;
} while (false);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1339 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1340 = (((int)(($l29 < $t1339))) === 0);
if ($t1340) { break 2; }
} while (false);
F601::run($l0, $l4, $l29);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1341 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1341;
} while (false);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1342 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1342;
do {
$t1343 = ($l13 <= $l38);
if ($t1343) { break 1; }
$l85 = $l29;
$l38 = $l13;
continue 3;
} while (false);
$t1344 = ($l13 !== $l38);
if ($t1344) { continue 2; }
$t1345 = (((int)(($l29 > $l85))) === 0);
if ($t1345) { continue 2; }
$l85 = $l29;
continue 2;
} while (false);
break;
}
F48::run(1514833190, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(82464030, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1346;
$t1347 = F555::run($l0);
$l29 = $l2 + $t1347;
$t1348 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1349 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = ($t1348 + $t1349) - $l47;
if (($addr = $l11 + 1772) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1350 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1350;
if (($addr = $l11 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1351;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1352 = (($l36 ^ \PHP_INT_MIN) < ($l90 ^ \PHP_INT_MIN));
if ($t1352) { break 2; }
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1353;
$t1354 = !(($l14 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t1354) { break 4; }
$l1 = ($l14 & 0xFFFFFFFF);
do {
$t1355 = ($l25 !== 0);
if ($t1355) { break 1; }
__storeI64($l11 + 5128, 0);
__storeI64($l11 + 5120, $l41);
$l19 = 0;
__storeI32($l11 + 5116, 0);
__storeI32($l11 + 5112, $l5);
F583::run(($l11 + 5112) & 0xFFFFFFFF, $l41, $l41, 2668262901);
if (($addr = $l11 + 5128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1356;
if (($addr = $l11 + 5120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t1357;
if (($addr = $l11 + 5112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1358;
} while (false);
$l1 = ($l5 + ((($l1 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1359 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t1359;
__copy($__bloodpdfEngineM, ($l11 + 10377) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
__storeI328($l1, 0);
do {
$t1360 = ($l21 === 0);
if ($t1360) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 10488) & 0xFFFFFFFF, $l22, 104);
F556::run(($l11 + 10488) & 0xFFFFFFFF, $l29, $l32, $l24, $l43);
F557::run($l0, ($l11 + 10488) & 0xFFFFFFFF, $l13);
F558::run($l0, $l13, ($l11 + 10488) & 0xFFFFFFFF);
} while (false);
$l90 = (\is_int($v64 = $l90 + 1) ? $v64 : __add64($l90, 1));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1361 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l16, $l33 + $t1361);
__storeI64($l11 + 1784, $l25);
__storeI32($l11 + 1768, $l5);
__storeI64($l11 + 1776, $l41);
__storeI32($l11 + 1772, $l19);
} while (false);
__storeI328($l0 + 3254, 0);
if (($addr = $l11 + 10280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (\is_int($v64 = $t1362 + 1) ? $v64 : __add64($t1362, 1));
$t1363 = ($l14 === 0);
if ($t1363) { break 2; }
__storeI64($l11 + 10280, $l14);
$t1364 = F416::run($l68);
$l1 = $t1364;
$l90 = $l73;
$l29 = $l34;
$t1365 = $l39;
if ($t1365) { continue 11; }
$l90 = $l73;
$l29 = $l34;
$t1366 = (($l1 & 1) === 0);
if ($t1366) { continue 11; }
F605::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $l2, $l96, $l89, $l68, ($l11 + 5020) & 0xFFFFFFFF, ($l11 + 1224) & 0xFFFFFFFF, ($l11 + 704) & 0xFFFFFFFF, ($l11 + 829) & 0xFFFFFFFF, ($l11 + 10280) & 0xFFFFFFFF);
$l90 = $l73;
$l29 = $l34;
continue 11;
} while (false);
F48::run(1334131450, 956);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1334131450, 994);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1367 = $l4 & 255;
if ($t1367) { break 2; }
} while (false);
$l4 = $l21;
} while (false);
do {
$t1368 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ($t1368 === 0) { break 1; } elseif ($t1368 === 1) { continue 2; } elseif ($t1368 === 2) { continue 3; } elseif ($t1368 === 3) { continue 3; } elseif ($t1368 === 4) { continue 3; } elseif ($t1368 === 5) { continue 3; } else { continue 2; }
} while (false);
$t1369 = $l68 & 255;
if ($t1369) { continue 1; }
break;
}
$l1 = 1;
continue 1;
}
} while (false);
$t1370 = ($l34 > $l29);
if ($t1370) { continue 1; }
$t1371 = ($l29 != $l29);
if ($t1371) { continue 1; }
break;
}
$l34 = (($l34 == $l29)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1]) : $l29;
continue 1;
}
break;
}
} while (false);
F48::run(1334131450, 1044);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 407);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 409);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 325);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 265);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 241);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 218);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1372 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1373 = F564::run(($t1372 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t1374 = (($t1373 & 1) === 0);
if ($t1374) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1375;
$l41 = $l63;
$l36 = (\is_int($v64 = $l14 - $l41) ? $v64 : __sub64($l14, $l41));
$l36 = ((($l14 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? 0 : $l36;
if (($addr = $l11 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1376 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l56 + $t1376;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1377 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ((($t1377 + ((($l63 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 832) & 0xFFFFFFFF;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1378 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1378;
$l14 = __sub64((((($l63 > $l21)) ? $l63 : $l21)), $l41);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1379 = ($l14 === 0);
if ($t1379) { break 2; }
$t1380 = ($l36 === 0);
if ($t1380) { break 4; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1381 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l29 - $t1381;
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t1382 = F403::run($l0);
$l33 = $t1382;
$t1383 = ($l29 < $l33);
if ($t1383) { break 1; }
$t1384 = ($l33 != $l33);
if ($t1384) { break 1; }
do {
$t1385 = ($l29 == $l33);
if ($t1385) { break 1; }
$l29 = $l33;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l33))[1]) | (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
do {
$t1386 = ($l32 > $l29);
if ($t1386) { break 1; }
$t1387 = ($l29 != $l29);
if ($t1387) { break 1; }
do {
$t1388 = ($l32 == $l29);
if ($t1388) { break 1; }
$l32 = $l29;
break 2;
} while (false);
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1];
} while (false);
__storeF64($l16, $l32);
} while (false);
if (($addr = $l11 + 9408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1389 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t1389;
if (($addr = $l11 + 9416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1390;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1391 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1392;
F410::run(($l11 + 8712) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, $l31, (($l14 === 0)) ? 1298688 : $t1391, $l14);
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1393 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l85 = $t1393;
F581::run(($l11 + 9920) & 0xFFFFFFFF, ($l11 + 10592) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1394 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t1394 + 1) & 0xFFFFFFFF;
$t1395 = ($l1 === 0);
if ($t1395) { break 1; }
if (($addr = $l11 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1396 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $l85 + $t1396;
$l99 = ((($l63 > $l1)) ? $l63 : $l1);
$l3 = ($l11 + 5119) & 0xFFFFFFFF;
if (($addr = $l11 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1397 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l91 = $t1397;
if (($addr = $l11 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1398 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l89 = $t1398;
if (($addr = $l11 + 9936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t1399;
if (($addr = $l11 + 9928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t1400;
$l90 = $l63;
$l44 = $l90;
$l47 = $l85;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1401 = ($l44 === $l99);
if ($t1401) { break 4; }
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1403 = !(($l44 ^ \PHP_INT_MIN) < ($t1402 ^ \PHP_INT_MIN));
if ($t1403) { break 1; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1404 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = ($l44 & 0xFFFFFFFF);
$l35 = (($l20 * 920) & 0xFFFFFFFF);
$l1 = ($t1404 + $l35) & 0xFFFFFFFF;
if (($addr = $l1 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1405 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1405;
$l21 = ($l1 + 808) & 0xFFFFFFFF;
do {
do {
$t1406 = __loadI6432U($l0 + 3208);
$l4 = (int)(($l44 === $t1406));
$t1407 = __loadF64((($l4) ? $l16 : (($l1 + 832) & 0xFFFFFFFF)));
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1408 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l44 === $l90));
$l33 = ($l5) ? $l56 : $t1408;
$l32 = $t1407 - $l33;
$t1409 = (((int)(($l32 >= (0.0)))) === 0);
if ($t1409) { break 1; }
$t1410 = ($l32 != (0.0));
if ($t1410) { break 2; }
} while (false);
$l32 = 0.0;
} while (false);
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1411 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t1411;
$l45 = $l29 + $l33;
$l14 = 0;
$l36 = 0;
do {
$l25 = (\is_int($v64 = $l44 - $l90) ? $v64 : __sub64($l44, $l90));
$t1412 = !(($l25 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t1412) { break 1; }
$t1413 = __loadI64((($l17 + (((($l25 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l36 = $t1413;
} while (false);
$l97 = (\is_int($v64 = $l44 + 1) ? $v64 : __add64($l44, 1));
$l33 = $l2 + $l34;
F611::run(($l11 + 10856) & 0xFFFFFFFF, $l0, $l20, $l36);
$l48 = $l45 - $l47;
$l47 = $l47 + $l32;
$l29 = $l47 + (-0.001);
if (($addr = $l11 + 9920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1414 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1414;
$l25 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = ((($l14 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN))) ? $l25 : $l14;
$l13 = ($l14 & 0xFFFFFFFF);
$l1 = (($l13 * 112) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1415 = ($l41 === $l14);
if ($t1415) { break 2; }
$t1416 = ($l36 === $l14);
if ($t1416) { break 3; }
$l21 = ($l19 + $l1) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1417 = \ord($__bloodpdfEngineM[$addr]);
$t1418 = ($t1417 === 0);
if ($t1418) { break 5; }
F612::run(($l11 + 9792) & 0xFFFFFFFF, $l0, ($l21 + 8) & 0xFFFFFFFF);
do {
do {
do {
if (($addr = $l11 + 9792) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1419 = \ord($__bloodpdfEngineM[$addr]);
$t1420 = ($t1419 !== 1);
if ($t1420) { break 1; }
$t1421 = __loadI6432U($l11 + 9800);
$t1422 = (($l44 ^ \PHP_INT_MIN) < ($t1421 ^ \PHP_INT_MIN));
if ($t1422) { break 2; }
if (($addr = $l11 + 9808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1423 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t1423;
break 9;
} while (false);
$t1424 = $l4;
if ($t1424) { break 7; }
$t1425 = __loadF64((($l21 + 16) & 0xFFFFFFFF));
$t1426 = (((int)(($t1425 >= $l29))) === 0);
if ($t1426) { break 2; }
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l34 = $l48;
break 6;
} while (false);
__storeF64($l11 + 10656, $l91);
__storeI32($l11 + 9920, $l19);
__storeF64($l11 + 10640, $l33 + $l89);
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1427 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1427;
if (($addr = $l11 + 8736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1428 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t1428;
__storeF64($l11 + 10664, $l32);
__storeF64($l11 + 10648, $l45);
$l48 = ($l5) ? ($l29 - $l85) : (0.0);
$l45 = $l45 + $l48;
if (($addr = $l11 + 8712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1429 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $l33 + $t1429;
do {
do {
$l29 = ($l32 - $l48) - (($l4) ? (($l50 - $l29) - $l34) : (0.0));
$t1430 = (((int)(($l29 >= (0.0)))) === 0);
if ($t1430) { break 1; }
$t1431 = ($l29 != (0.0));
if ($t1431) { break 2; }
} while (false);
$l29 = 0.0;
} while (false);
__storeF64($l11 + 1680, $l29);
if (($addr = $l11 + 8728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1432 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11 + 1672, $t1432);
__storeF64($l11 + 1664, $l45);
__storeF64($l11 + 1656, $l33);
F596::run(($l11 + 1872) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, ($l11 + 10640) & 0xFFFFFFFF, ($l11 + 1656) & 0xFFFFFFFF, $l5, $l4, ($l11 + 10856) & 0xFFFFFFFF, $l18, $l31, $l43);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1433;
$t1434 = !(($l44 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1434) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1435 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1435;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1437 = ($t1436 !== 0);
if ($t1437) { break 1; }
__storeI64($l11 + 1128, 0);
__storeI64($l11 + 1120, $l14);
__storeI32($l11 + 1116, 0);
__storeI32($l11 + 1112, $l1);
F559::run(($l11 + 1112) & 0xFFFFFFFF, $l14, $l14, 3013669345);
if (($addr = $l11 + 1112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1438 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1438;
if (($addr = $l11 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1439;
if (($addr = $l11 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t1440);
__storeI64($l0 + 2648, $l14);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l1);
} while (false);
F406::run(((($l1 + $l35) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l11 + 1872) & 0xFFFFFFFF);
$l44 = $l97;
$l41 = $l25;
continue 8;
} while (false);
F48::run(1506834672, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1506834672, 235);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = $l48;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
} while (false);
do {
$t1441 = ($l73 !== 0);
if ($t1441) { break 1; }
__storeI64($l11 + 1128, 0);
__storeI64($l11 + 1120, $l25);
__storeI32($l11 + 1116, 0);
__storeI32($l11 + 1112, $l19);
F583::run(($l11 + 1112) & 0xFFFFFFFF, $l25, $l25, 3013669345);
if (($addr = $l11 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t1442;
if (($addr = $l11 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t1443;
if (($addr = $l11 + 1112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1444 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1444;
} while (false);
$l1 = ($l19 + ((($l13 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1445 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t1445;
__copy($__bloodpdfEngineM, ($l11 + 5112) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
__storeI328($l1, 0);
$t1446 = ($l21 === 0);
if ($t1446) { continue 1; }
__copy($__bloodpdfEngineM, ($l11 + 10752) & 0xFFFFFFFF, $l3, 104);
F556::run(($l11 + 10752) & 0xFFFFFFFF, $l33, $l34, $l24, $l43);
F557::run($l0, ($l11 + 10752) & 0xFFFFFFFF, $l20);
F406::run(($l11 + 10856) & 0xFFFFFFFF, ($l11 + 10752) & 0xFFFFFFFF);
continue 1;
}
} while (false);
break;
}
F48::run(1506834672, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1506834672, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 1082);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 9920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1447 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F600::run($t1447, $l41, $l73);
do {
if (($addr = $l11 + 9424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1449 = ($t1448 === 0);
if ($t1449) { break 1; }
$t1450 = __loadI6432U($l11 + 9408);
F85::run($t1450);
} while (false);
if (($addr = $l11 + 1464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1451 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t1451, $t1452, $t1453);
do {
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1454 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1454;
$l21 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1455 = ($l21 > $l1);
if ($t1455) { break 1; }
__storeI32($l0 + 3232, $l21);
break 13;
} while (false);
F45::run(1334131450, 1111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l11 + 9424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1457 = ($t1456 === 0);
if ($t1457) { break 1; }
$t1458 = __loadI6432U($l11 + 9408);
F85::run($t1458);
} while (false);
if (($addr = $l11 + 10592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1459 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 10600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 10608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t1459, $t1460, $t1461);
do {
$t1462 = (($l96 & 1) === 0);
if ($t1462) { break 1; }
if (($addr = $l11 + 5020) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1463 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1464 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1465 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 829) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1467 = \ord($__bloodpdfEngineM[$addr]);
F613::run($l0, ($l11 + 1432) & 0xFFFFFFFF, $l2, $t1463, $t1464, $t1465, $t1466, $t1467, 1);
if (($addr = $l11 + 1464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1468 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t1468, $t1469, $t1470);
break 12;
} while (false);
if (($addr = $l11 + 1464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t1471, $t1472, $t1473);
break 11;
} while (false);
__storeI64((($l13 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l25);
$l19 = ($l19 + 8) & 0xFFFFFFFF;
$l14 = $l73;
continue 1;
}
} while (false);
$t1474 = F74::run(($l11 + 9688) & 0xFFFFFFFF, 8, 2668262901);
__storeI64($t1474, $l14);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
F48::run(1334131450, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1334131450, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1334131450, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 10632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($l13, 0, $t1475);
__copy($__bloodpdfEngineM, ($l11 + 5112) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, 104);
F614::run($l0, ($l11 + 5112) & 0xFFFFFFFF, $l2);
break 2;
} while (false);
do {
$t1476 = (($l20 & 1) === 0);
if ($t1476) { break 1; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1477 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1477;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1478 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t1478;
F579::run($l0, $l1, $l2, $l6, $l7, $l8, $l9, $l10);
do {
$t1479 = (($l35 & 1) === 0);
if ($t1479) { break 1; }
F601::run($l0, $l21, $l29 + $l32);
} while (false);
__storeI328($l0 + 3253, 1);
break 6;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1480 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t1480;
$l20 = 0;
__storeI328($l1, 0);
do {
do {
do {
do {
do {
do {
do {
do {
$t1481 = ($l16 === 0);
if ($t1481) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 1872) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1483 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1483;
$t1484 = (($l21 ^ \PHP_INT_MIN) < ($t1482 ^ \PHP_INT_MIN));
if ($t1484) { break 2; }
F48::run(229756985, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI3216($l11 + 568, 0);
__storeI64($l11 + 560, 0);
__storeI64($l11 + 552, 0);
__storeI64($l11 + 544, 0);
$l45 = -1.0;
$l50 = 0.0;
$l33 = 0.0;
$l48 = 0.0;
$l91 = 0.0;
$l89 = 0.0;
$l56 = 0.0;
$l5 = 0;
$l38 = 0;
$l26 = 0;
$l32 = 0.0;
break 2;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1956) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1486 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1486;
$t1487 = !(($l13 ^ \PHP_INT_MIN) < ($t1485 ^ \PHP_INT_MIN));
if ($t1487) { break 2; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1488 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t1488 + ((($l21 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l21 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1489 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t1489;
if (($addr = $l21 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1490 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l91 = $t1490;
if (($addr = $l21 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1491 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l89 = $t1491;
if (($addr = $l21 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1492 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t1492;
if (($addr = $l21 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1493 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l55 = $t1493;
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1494 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l88 = $t1494;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1495 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1495;
if (($addr = $l21 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1496 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t1496;
if (($addr = $l21 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1497 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1497;
if (($addr = $l21 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1498 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t1498;
if (($addr = $l21 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1499 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l85 = $t1499;
$l21 = (($l13 * 3128) & 0xFFFFFFFF);
$l20 = 1;
do {
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1500 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1501 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1501;
$l5 = (($l14 === 0)) ? 1298688 : $t1500;
$t1502 = F615::run(($l11 + 1872) & 0xFFFFFFFF, $l18, $l5, $l14);
$t1503 = $t1502 & 1;
if ($t1503) { break 1; }
$l20 = 0;
if (($addr = $l0 + 3257) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1504 = \ord($__bloodpdfEngineM[$addr]);
$t1505 = ($t1504 !== 1);
if ($t1505) { break 1; }
if (($addr = $l11 + 1975) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1506 = \ord($__bloodpdfEngineM[$addr]);
$l20 = ($t1506 & 64) >> (6 & 31);
} while (false);
$l13 = ($l19 + $l21) & 0xFFFFFFFF;
$t1507 = F405::run(($l11 + 1872) & 0xFFFFFFFF, $l18, $l31, $l5, $l14);
$l38 = $t1507;
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1508 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1508;
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1509 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1509;
$l21 = 0;
do {
if (($addr = $l11 + 1964) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1510 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1510;
$t1511 = ($l5 === 4294967295);
if ($t1511) { break 1; }
$l21 = 0;
$t1512 = !(($l5 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1512) { break 1; }
$t1513 = __loadI64((((($l19 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$l21 = (int)(($t1513 !== 0));
} while (false);
$l39 = $l20 | $l38;
if (($addr = $l13 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1514 = \ord($__bloodpdfEngineM[$addr]);
$l40 = $t1514;
if (($addr = $l11 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1515 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t1515;
if (($addr = $l11 + 1972) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1516 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1516;
F410::run(($l11 + 8712) & 0xFFFFFFFF, ($l11 + 1872) & 0xFFFFFFFF, $l31, (($l14 === 0)) ? 1298688 : $l19, $l14);
$l19 = (int)(($l5 !== 0));
$l45 = -1.0;
do {
$t1517 = __loadI328U((($l13 + 1464) & 0xFFFFFFFF));
$t1518 = $t1517;
if ($t1518) { break 1; }
$l45 = $l88 + ($l55 + ($l56 + ($l89 + ($l91 + $l50))));
} while (false);
$l9 = ($l1 + 1) & 0xFFFFFFFF;
$l33 = $l85 + $l33;
$l32 = $l47 + $l32;
$l5 = $l39 & 1;
$l38 = (int)(($l40 !== 0));
$l12 = $l21 | $l19;
if (($addr = $l11 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1519 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1519;
if (($addr = $l11 + 1904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1520 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ((((__mul32((($l14 & 0xFFFFFFFF)), 104)) + $t1520) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l19 = ($l11 + 1904) & 0xFFFFFFFF;
if (($addr = $l13 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1521 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t1521;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1522 = (((int)(($l14 === 0))) === 0);
if ($t1522) { break 1; }
$l50 = 0.0;
break 3;
} while (false);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1524 = __loadI32((($l21 + 84) & 0xFFFFFFFF));
$l13 = $t1524;
$t1525 = !(($l13 ^ \PHP_INT_MIN) < ($t1523 ^ \PHP_INT_MIN));
if ($t1525) { break 5; }
do {
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1526 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t1526 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1527 = __loadI328U((($l13 + 3036) & 0xFFFFFFFF));
$t1528 = ($t1527 === 2);
if ($t1528) { break 1; }
$t1529 = __loadI328U((($l13 + 3087) & 0xFFFFFFFF));
$t1530 = ($t1529 === 0);
if ($t1530) { break 2; }
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l21 = ($l21 + 4294967192) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t1531 = __loadI32((($l21 + 88) & 0xFFFFFFFF));
F110::run(($l11 + 5112) & 0xFFFFFFFF, $t1531, $l31);
$l50 = 0.0;
if (($addr = $l11 + 5128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1532 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1532;
$t1533 = (((int)(($l47 > (0.0)))) === 0);
if ($t1533) { break 1; }
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1534 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1535 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1536 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l21 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1537 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1538 = F372::run((($t1534 + $t1535) - $t1536) - $t1537, 0.0, $l47);
$l50 = $t1538;
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1539 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1540 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1541 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F409::run($l0, ($l11 + 1872) & 0xFFFFFFFF, $t1539, $t1540 + $t1541);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1542;
__storeI64($l19, 0);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t1543;
__storeI64($l19 + 8, 0);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1544 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t1544;
__storeI64($l19 + 16, 0);
__storeI64($l11 + 10656, $l41);
__storeI64($l11 + 10648, $l36);
__storeI64($l11 + 10640, $l14);
do {
do {
do {
$t1545 = ($l39 | $l12) & 1;
if ($t1545) { break 1; }
$t1546 = ($l40 === 0);
if ($t1546) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 5119) & 0xFFFFFFFF, ($l11 + 1872) & 0xFFFFFFFF, 104);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1547 = \ord($__bloodpdfEngineM[$addr]);
$t1548 = ($t1547 !== 1);
if ($t1548) { break 1; }
F571::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l9, ($l11 + 5112) & 0xFFFFFFFF, 111);
break 2;
} while (false);
F473::run(0, 0, 0);
} while (false);
if (($addr = $l11 + 10640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 546, $t1549);
if (($addr = $l11 + 10648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 554, $t1550);
if (($addr = $l11 + 10656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1551 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 562, $t1551);
if (($addr = $l11 + 8720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1552 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l91 = $t1552;
if (($addr = $l11 + 8736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1553 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $l91 + $t1553;
if (($addr = $l11 + 8712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1554 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l89 = $t1554;
} while (false);
if (($addr = $l11 + 546) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1555;
__storeI64($l11 + 546, 0);
__storeI64($l11 + 520, $l14);
if (($addr = $l11 + 554) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1556 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1556;
__storeI64($l11 + 554, 0);
__storeI64($l11 + 528, $l14);
if (($addr = $l11 + 562) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1557;
__storeI64($l11 + 562, 0);
__storeI64($l11 + 536, $l14);
do {
$t1558 = $l16;
if ($t1558) { break 1; }
if (($addr = $l11 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1559 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1561 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t1559, $t1560, $t1561);
$l12 = 0;
break 12;
} while (false);
do {
$t1562 = (((int)(($l32 > (0.0)))) === 0);
if ($t1562) { break 1; }
$t1563 = F414::run($l0);
$t1564 = (((int)(($l32 > $t1563))) === 0);
if ($t1564) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1565 = \ord($__bloodpdfEngineM[$addr]);
$t1566 = $t1565 & 1;
if ($t1566) { break 1; }
F417::run($l0);
} while (false);
$l19 = 0;
do {
$t1567 = ($l5 === 0);
if ($t1567) { break 1; }
$t1568 = $l38;
if ($t1568) { break 1; }
if (($addr = $l0 + 3259) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1569 = \ord($__bloodpdfEngineM[$addr]);
$t1570 = (($t1569 & 1) === 0);
if ($t1570) { break 1; }
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1571 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1572 = $t1571;
if ($t1572) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1573 = \ord($__bloodpdfEngineM[$addr]);
$t1574 = (($t1573 & 255) === 0);
if ($t1574) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1575 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1576 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1576;
$t1577 = F616::run($l17, $l18, (($l14 === 0)) ? 1298688 : $t1575, $l14);
$l19 = $t1577 ^ 1;
} while (false);
do {
$l9 = ((($l38 | $l5) | $l20) & ($l19 ^ 4294967295)) & 1;
$t1578 = ($l9 === 0);
if ($t1578) { break 1; }
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1579 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t1579 + 1) & 0xFFFFFFFF;
$t1580 = ($l21 === 0);
if ($t1580) { break 4; }
__storeI32($l0 + 3232, $l21);
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1581 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1582 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1582;
$l14 = $l13;
$t1583 = !(($l14 ^ \PHP_INT_MIN) < ($t1581 ^ \PHP_INT_MIN));
if ($t1583) { break 4; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1584 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t1584;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1585 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1586 = __loadI64((((($t1585 + ((($l13 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l41 = $t1586;
do {
do {
$t1587 = ($l5 === 0);
if ($t1587) { break 1; }
F599::run(($l11 + 496) & 0xFFFFFFFF, $l0, $l13);
break 2;
} while (false);
__storeI64($l11 + 512, 0);
__storeI64($l11 + 504, 0);
__storeI64($l11 + 496, 0);
} while (false);
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1588 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l55 = $t1588;
if (($addr = $l0 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1589 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l88 = $t1589;
if (($addr = $l0 + 3216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1590 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1590;
do {
$t1591 = ($l38 === 0);
if ($t1591) { break 1; }
__storeI32($l0 + 3216, $l13);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1592 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1593 = !(($l14 ^ \PHP_INT_MIN) < ($t1592 ^ \PHP_INT_MIN));
if ($t1593) { break 6; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1594 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1595 = __loadF64((((($t1594 + ((($l13 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 816) & 0xFFFFFFFF));
$l85 = $t1595;
__storeF64($l0 + 3184, $l48);
__storeF64($l0 + 3176, $l47 + $l85);
} while (false);
$l21 = 0;
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1596 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t1596;
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1597 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l85 = $t1597;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1598 = \ord($__bloodpdfEngineM[$addr]);
$t1599 = (($l19 & ((int)(($t1598 !== 0)))) === 0);
if ($t1599) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1600 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1601;
F410::run(($l11 + 464) & 0xFFFFFFFF, $l17, $l31, (($l14 === 0)) ? 1298688 : $t1600, $l14);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1602 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t1602;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1603 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l94 = $t1603;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1604 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l95 = $t1604;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1605 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l83 = $t1605;
if (($addr = $l1 + 111) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1606 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t1606;
if (($addr = $l1 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1607 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1607;
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1608 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1608;
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1609 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l39 = $t1609;
if (($addr = $l1 + 110) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1610 = \ord($__bloodpdfEngineM[$addr]);
$l40 = $t1610;
$l36 = 0;
do {
if (($addr = $l11 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1611;
$t1612 = ($l14 === 0);
if ($t1612) { break 1; }
F78::run(($l11 + 112) & 0xFFFFFFFF, 0, 0, 0, 8, $l14, 0, 3806051917);
if (($addr = $l11 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1613 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1613;
if (($addr = $l11 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t1614;
} while (false);
__storeI64($l11 + 456, $l36);
__storeI64($l11 + 448, 0);
__storeI32($l11 + 444, 0);
__storeI32($l11 + 440, $l21);
if (($addr = $l11 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1615 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1615;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1616 = ($l14 === 0);
if ($t1616) { break 2; }
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t1617;
$t1618 = F74::run(($l11 + 440) & 0xFFFFFFFF, 8, 3806051917);
__storeI64($t1618, $l36);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t1619 = F280::run(($l0 + 3000) & 0xFFFFFFFF, 240, 3806051917);
$l21 = $t1619;
__storeF64($l21 + 16, $l94);
__storeF64($l21 + 8, $l95);
__storeF64($l21, $l83);
__storeI64($l21 + 32, 0);
__storeI64($l21 + 40, 0);
__storeI64($l21 + 48, 0);
__storeI328($l21 + 103, $l31);
__storeI328($l21 + 102, $l40);
__storeI3216($l21 + 100, 0);
__storeI32($l21 + 96, 0);
__storeI32($l21 + 92, $l18);
__storeI32($l21 + 88, $l16);
__storeI32($l21 + 84, $l39);
__storeI32($l21 + 80, 0);
__storeI64($l21 + 72, -4167731427214848790);
__storeI64($l21 + 64, 0);
__storeI64($l21 + 56, -4167731427214848790);
__storeF64($l21 + 24, $l49);
if (($addr = $l11 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1620 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 104, $t1620);
if (($addr = $l11 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1621 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 112, $t1621);
if (($addr = $l11 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 120, $t1622);
if (($addr = $l11 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 128, $t1623);
__storeI32($l21 + 224, $l13);
__storeF64($l21 + 160, $l2);
__storeF64($l21 + 168, $l47);
__storeI64($l21 + 176, $l41);
__storeF64($l21 + 184, $l32);
__storeF64($l21 + 192, $l33);
__storeI328($l21 + 233, $l24);
__storeI328($l21 + 232, $l20);
__storeF64($l21 + 200, $l34);
__storeI328($l21 + 234, (int)(($l45 >= (0.0))));
__storeF64($l21 + 208, $l85);
__storeF64($l21 + 216, $l48);
__storeI32($l21 + 228, 0);
if (($addr = $l11 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1624 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 136, $t1624);
if (($addr = $l11 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1625 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 144, $t1625);
if (($addr = $l11 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1626 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 152, $t1626);
if (($addr = $l0 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1627 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3008, (\is_int($v64 = $t1627 + 1) ? $v64 : __add64($t1627, 1)));
} while (false);
$l21 = (int)(($l22 > 1));
$l31 = (int)(($l23 > 1));
do {
$t1628 = (($l24 & 1) === 0);
if ($t1628) { break 1; }
__storeF64($l0 + 3160, $l33 + $l48);
__storeF64($l0 + 3152, $l32 + $l85);
} while (false);
$l12 = ($l21) ? $l22 : 1;
$l42 = ($l31) ? $l23 : 1;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1629 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l32 + $t1629);
do {
$t1630 = (((int)(($l32 > (0.0)))) === 0);
if ($t1630) { break 1; }
__storeI328($l0 + 3254, 0);
$t1631 = ($l37 === 0);
if ($t1631) { break 1; }
__storeI328($l0 + 3253, 1);
} while (false);
$l6 = $l3 & 1;
$l21 = ($l11 + 5416) & 0xFFFFFFFF;
$l31 = ($l11 + 5392) & 0xFFFFFFFF;
$l3 = ($l11 + 5368) & 0xFFFFFFFF;
$l18 = ($l11 + 5344) & 0xFFFFFFFF;
$l16 = ($l11 + 5320) & 0xFFFFFFFF;
$l39 = ($l11 + 5296) & 0xFFFFFFFF;
$l46 = ($l11 + 5224) & 0xFFFFFFFF;
$l40 = ($l11 + 5464) & 0xFFFFFFFF;
$l36 = $l12;
$l44 = $l42;
$l30 = $l30 & 1;
$l19 = $l19 & 1;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1632 = \ord($__bloodpdfEngineM[$addr]);
$t1633 = ($t1632 === 0);
if ($t1633) { break 1; }
$l12 = 0;
do {
if (($addr = $l1 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1634 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t1634;
$t1635 = ($l42 === 4294967295);
if ($t1635) { break 1; }
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1637 = !(($l42 ^ \PHP_INT_MIN) < ($t1636 ^ \PHP_INT_MIN));
if ($t1637) { break 1; }
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1638 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1639 = __loadI64((((($t1638 + ((($l42 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$l12 = (int)(($t1639 !== 0));
} while (false);
do {
$t1640 = $l12;
if ($t1640) { break 1; }
if (($addr = $l1 + 108) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1641 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t1642 = (($t1641 & 65535) === 0);
if ($t1642) { break 2; }
} while (false);
F617::run($l0, $l17, $l2, $l47, $l32);
$t1643 = ($l37 === 0);
if ($t1643) { break 1; }
__storeI328($l0 + 3253, 1);
} while (false);
if (($addr = $l11 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1644 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1645;
F411::run(($l11 + 296) & 0xFFFFFFFF, (($l14 === 0)) ? 1298688 : $t1644, $l14, $l0);
F581::run(($l11 + 272) & 0xFFFFFFFF, ($l11 + 520) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 5112) & 0xFFFFFFFF, $l1, 112);
__storeI328($l1, 0);
__storeI64($l11 + 5512, 0);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1646 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1646;
__storeI32($l11 + 5504, $l1);
__fill($__bloodpdfEngineM, $l46, 0, 48);
__storeI64($l40 + 16, 0);
__storeI64($l40 + 8, 0);
__storeI64($l40, 0);
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39, $t1647);
if (($addr = $l11 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 8, $t1648);
if (($addr = $l11 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 16, $t1649);
if (($addr = $l11 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t1650);
if (($addr = $l11 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t1651);
if (($addr = $l11 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1652 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t1652);
if (($addr = $l11 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t1653);
if (($addr = $l11 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t1654);
if (($addr = $l11 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1655 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t1655);
if (($addr = $l0 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1656 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t1656;
if (($addr = $l11 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1657 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t1657);
if (($addr = $l11 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1658 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t1658);
if (($addr = $l11 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t1659);
if (($addr = $l11 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31, $t1660);
if (($addr = $l11 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31 + 8, $t1661);
if (($addr = $l11 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1662 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31 + 16, $t1662);
if (($addr = $l11 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t1663);
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1664 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t1664);
if (($addr = $l11 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1665 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t1665);
__storeI328($l11 + 5724, $l28);
__storeF64($l11 + 5536, $l2);
$l21 = (int)(($l15 === 4));
__storeI64($l11 + 5496, ($l21) ? $l25 : 0);
__storeI64($l11 + 5488, $l21);
$l12 = 1;
__storeI328($l11 + 5727, $l35 & 1);
__storeF64($l11 + 5544, $l85);
__storeF64($l11 + 5552, $l48);
__storeF64($l11 + 5560, $l32);
__storeF64($l11 + 5568, $l33);
__storeF64($l11 + 5576, $l29);
__storeI328($l11 + 5726, $l6);
__storeI328($l11 + 5725, $l30);
__storeI64($l11 + 5584, $l36);
__storeI64($l11 + 5592, $l44);
__storeI328($l11 + 5731, $l24);
__storeI328($l11 + 5730, $l20);
__storeI328($l11 + 5729, $l38);
__storeI328($l11 + 5728, $l5);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1666 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t1666;
__storeI328($l11 + 5732, $l26);
__storeF64($l11 + 5616, $l45);
__storeF64($l11 + 5608, $l89);
__storeF64($l11 + 5600, $l34);
__storeI328($l11 + 5734, $l19);
__storeI328($l11 + 5733, $l9);
__storeF64($l11 + 5624, $l56);
__storeI32($l11 + 5712, $l13);
__storeI64($l11 + 5640, $l41);
__storeF64($l11 + 5632, $l47);
if (($addr = $l11 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1667 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 5288, $t1667);
if (($addr = $l11 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 5280, $t1668);
if (($addr = $l11 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 5272, $t1669);
__storeI32($l11 + 5716, $l8);
__storeF64($l11 + 5680, $l91);
__storeF64($l11 + 5672, $l49);
__storeF64($l11 + 5664, $l50);
__storeF64($l11 + 5656, $l55);
__storeF64($l11 + 5648, $l88);
__storeI64($l11 + 5528, 0);
__storeI64($l11 + 5520, 0);
if (($addr = $l11 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1670 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 5456, $t1670);
if (($addr = $l11 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 5448, $t1671);
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 5440, $t1672);
__storeI32($l11 + 5720, $l1);
__storeF64($l11 + 5704, $l29);
__storeI64($l11 + 5696, $l14);
__storeI64($l11 + 5688, 0);
F618::run($l4, ($l11 + 5112) & 0xFFFFFFFF);
break 11;
} while (false);
F48::run(229756985, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(229756985, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1903025958, 1315);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 1327);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1903025958, 1364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0 + 3253, 1);
F568::run($l0, $l28);
break 5;
} while (false);
$t1673 = (($l13 & 255) !== 1);
if ($t1673) { break 1; }
F571::run(($l11 + 8544) & 0xFFFFFFFF);
} while (false);
F600::run($l30, $l73, $l72);
if (($addr = $l11 + 736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1674 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1675 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1676 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t1674, $t1675, $t1676);
} while (false);
__storeI328($l0 + 3253, 1);
F568::run($l0, $l28);
break 2;
} while (false);
F568::run($l0, $l28);
$l12 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l11 + 10880) & 0xFFFFFFFF;
return $l12;
}
}
