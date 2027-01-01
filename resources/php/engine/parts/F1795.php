<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1795 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 3840) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
F880::run(($l10 + 176) & 0xFFFFFFFF, $l0, $l2);
if (($addr = $l10 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
$t2 = (($l11 & 255) === 1);
if ($t2) { break 2; }
break 3;
} while (false);
F881::run(($l10 + 192) & 0xFFFFFFFF, $l0, $l2);
if (($addr = $l10 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3;
$t4 = (($l11 & 255) !== 1);
if ($t4) { break 2; }
F1199::run($l0, $l2);
} while (false);
do {
do {
do {
do {
do {
$l11 = (($l11 >> 32) & 4294967295);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = !(($l11 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l11 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 712) & 0xFFFFFFFF, ($t7 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l10 + 712) & 0xFFFFFFFF);
do {
do {
if (($addr = $l10 + 3798) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
if (($addr = $l10 + 3747) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = (($t10 & 255) !== 20);
if ($t11) { break 2; }
} while (false);
F865::run(($l10 + 712) & 0xFFFFFFFF);
break 7;
} while (false);
$l13 = ($l10 + 272) & 0xFFFFFFFF;
$l3 = ($l10 + 248) & 0xFFFFFFFF;
if (($addr = $l10 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t13;
F1195::run(($l10 + 152) & 0xFFFFFFFF, $l0, ($l10 + 712) & 0xFFFFFFFF, (($l11 === 0)) ? 1298688 : $t12, $l11, $l2);
if (($addr = $l10 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 704, $t14);
if (($addr = $l10 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 696, $t15);
if (($addr = $l10 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 688, $t16);
do {
do {
do {
if (($addr = $l10 + 3748) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 + 4294967294) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } else { break 3; }
} while (false);
F865::run(($l10 + 712) & 0xFFFFFFFF);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t19);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t20);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t21);
__storeI328($l10 + 208, 0);
do {
do {
if (($addr = $l10 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t22;
$t23 = ($l11 > 0);
if ($t23) { break 1; }
$t24 = ($l11 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run($l3);
} while (false);
if (($addr = $l10 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t25);
if (($addr = $l10 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t26);
if (($addr = $l10 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t27);
__storeI32($l10 + 328, $l2);
__storeI3216($l10 + 340, 1);
__storeI32($l10 + 332, $l12);
__storeI32($l10 + 336, 0);
__storeI64($l10 + 296, 0);
__storeI64($l10 + 304, 0);
__storeI64($l10 + 312, 0);
__storeI64($l10 + 320, 0);
F485::run(($l0 + 3200) & 0xFFFFFFFF, ($l10 + 208) & 0xFFFFFFFF);
break 8;
} while (false);
F865::run(($l10 + 712) & 0xFFFFFFFF);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t28);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t29);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t30);
__storeI328($l10 + 208, 0);
do {
do {
if (($addr = $l10 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t31;
$t32 = ($l11 > 0);
if ($t32) { break 1; }
$t33 = ($l11 !== -5764607523034234880);
if ($t33) { break 2; }
} while (false);
F73::run($l3);
} while (false);
if (($addr = $l10 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t34);
if (($addr = $l10 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t35);
if (($addr = $l10 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t36);
__storeI32($l10 + 328, $l2);
__storeI3216($l10 + 340, 1);
__storeI32($l10 + 332, $l12);
__storeI32($l10 + 336, 0);
__storeI64($l10 + 296, 0);
__storeI64($l10 + 304, 0);
__storeI64($l10 + 312, 0);
__storeI64($l10 + 320, 0);
F485::run(($l0 + 3176) & 0xFFFFFFFF, ($l10 + 208) & 0xFFFFFFFF);
break 7;
} while (false);
if (($addr = $l10 + 3767) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l10 + 128) & 0xFFFFFFFF, ($l10 + 688) & 0xFFFFFFFF, $t37);
if (($addr = $l10 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 680, $t38);
if (($addr = $l10 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 672, $t39);
if (($addr = $l10 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 664, $t40);
do {
if (($addr = $l10 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l10 + 688) & 0xFFFFFFFF);
} while (false);
F142::run(($l10 + 632) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF, $l5);
F143::run(($l10 + 600) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF);
F507::run(($l10 + 568) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF, $l5);
$l3 = $l4 & 1;
$t43 = __loadI328U((((($l10 + 712) & 0xFFFFFFFF) + (($l3) ? 1632 : 1656)) & 0xFFFFFFFF));
$l4 = $t43;
$t44 = __loadF64((($l3) ? (($l10 + 576) & 0xFFFFFFFF) : (($l10 + 584) & 0xFFFFFFFF)));
$l14 = $t44;
$t45 = __loadI328U((((($l10 + 712) & 0xFFFFFFFF) + (($l3) ? 1680 : 1608)) & 0xFFFFFFFF));
$l13 = $t45;
$t46 = __loadF64((($l3) ? (($l10 + 592) & 0xFFFFFFFF) : (($l10 + 568) & 0xFFFFFFFF)));
$l15 = $t46;
do {
$t47 = ($l3 === 0);
if ($t47) { break 1; }
if (($addr = $l10 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t48;
if (($addr = $l10 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t49;
if (($addr = $l10 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t50;
$l19 = ($l16 + $l17) + $l18;
if (($addr = $l10 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t51;
do {
do {
if (($addr = $l10 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t52;
if (($addr = $l10 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t53) === 0);
if ($t54) { break 1; }
F1541::run(($l10 + 528) & 0xFFFFFFFF, $l1, ($l10 + 664) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
__fill($__bloodpdfEngineM, ($l10 + 528) & 0xFFFFFFFF, 0, 40);
} while (false);
$l20 = $l19 + $l6;
F508::run(($l10 + 48) & 0xFFFFFFFF, ($l10 + 2160) & 0xFFFFFFFF, $l5);
do {
do {
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 !== 1);
if ($t56) { break 1; }
if (($addr = $l10 + 3749) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = F509::run($t57, \unpack('e', \pack('q', $t58))[1], $l17, $l16, $l6, $l18);
$l19 = $t59;
break 2;
} while (false);
if (($addr = $l10 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t60;
} while (false);
F508::run(($l10 + 32) & 0xFFFFFFFF, ($l10 + 2736) & 0xFFFFFFFF, $l5);
$l21 = $l20 + $l19;
$l22 = $l21;
do {
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
if (($addr = $l10 + 3749) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = F509::run($t63, \unpack('e', \pack('q', $t64))[1], $l17, $l16, $l6, $l18);
$l22 = $l20 + $t65;
} while (false);
F508::run(($l10 + 16) & 0xFFFFFFFF, ($l10 + 2232) & 0xFFFFFFFF, $l5);
$l19 = 1000000000.0;
do {
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 !== 1);
if ($t67) { break 1; }
if (($addr = $l10 + 3749) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = F509::run($t68, \unpack('e', \pack('q', $t69))[1], $l17, $l16, $l6, $l18);
$l19 = $l20 + $t70;
} while (false);
F508::run($l10, ($l10 + 2208) & 0xFFFFFFFF, $l5);
do {
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
if (($addr = $l10 + 3749) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = F509::run($t73, \unpack('e', \pack('q', $t74))[1], $l17, $l16, $l6, $l18);
$l5 = $l20 + $t75;
break 7;
} while (false);
do {
if (($addr = $l10 + 3750) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$l5 = $l20;
break 7;
} while (false);
if (($addr = $l10 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l20 + $t78;
do {
if (($addr = $l10 + 2176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$t80 = ($t79 === 0);
if ($t80) { break 1; }
$t81 = ($l5 < $l21);
if ($t81) { break 1; }
$t82 = ($l21 != $l21);
if ($t82) { break 1; }
do {
$t83 = ($l5 == $l21);
if ($t83) { break 1; }
$l5 = $l21;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
$t84 = ($l19 < $l5);
if ($t84) { break 5; }
$t85 = ($l5 != $l5);
if ($t85) { break 5; }
$t86 = ($l19 != $l5);
if ($t86) { break 6; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l19))[1]))))[1];
break 6;
} while (false);
if (($addr = $l10 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t87;
if (($addr = $l10 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t88;
if (($addr = $l10 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t89;
if (($addr = $l10 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t90;
$l20 = (($l16 + $l17) + $l18) + $l21;
F508::run(($l10 + 112) & 0xFFFFFFFF, ($l10 + 2736) & 0xFFFFFFFF, $l6);
if (($addr = $l10 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t92 = ($t91 === 1);
if ($t92) { break 2; }
F508::run(($l10 + 96) & 0xFFFFFFFF, ($l10 + 2184) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l10 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = ($t93 !== 1);
if ($t94) { break 1; }
if (($addr = $l10 + 3749) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = F1188::run($t95, \unpack('e', \pack('q', $t96))[1], $l16, $l17, $l18, $l21);
$l22 = $l20 + $t97;
break 4;
} while (false);
if (($addr = $l0 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 520, $t98);
if (($addr = $l0 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 512, $t99);
if (($addr = $l0 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 504, $t100);
if (($addr = $l0 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 496, $t101);
if (($addr = $l0 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 488, $t102);
if (($addr = $l0 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 480, $t103);
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 472, $t104);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t105;
F1532::run(($l10 + 368) & 0xFFFFFFFF, $l0, $l1, $l12, $l2, ($l10 + 664) & 0xFFFFFFFF, $l5, $l6, $l7, 0, 0.0, 0, 0.0);
F457::run(($l0 + 1752) & 0xFFFFFFFF, ($l10 + 472) & 0xFFFFFFFF);
F458::run(($l0 + 3080) & 0xFFFFFFFF, $l11);
if (($addr = $l10 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t106;
if (($addr = $l10 + 400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t107, $t108, $t109);
break 3;
} while (false);
F48::run(576290715, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l10 + 3749) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = F1188::run($t110, \unpack('e', \pack('q', $t111))[1], $l16, $l17, $l18, $l21);
$l22 = $l20 + $t112;
} while (false);
F508::run(($l10 + 80) & 0xFFFFFFFF, ($l10 + 2280) & 0xFFFFFFFF, $l6);
$l19 = 1000000000.0;
do {
if (($addr = $l10 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t114 = ($t113 !== 1);
if ($t114) { break 1; }
if (($addr = $l10 + 3749) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t115 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = F1188::run($t115, \unpack('e', \pack('q', $t116))[1], $l16, $l17, $l18, $l21);
$l19 = $l20 + $t117;
} while (false);
F508::run(($l10 + 64) & 0xFFFFFFFF, ($l10 + 2256) & 0xFFFFFFFF, $l6);
$l5 = 0.0;
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 !== 1);
if ($t119) { break 2; }
if (($addr = $l10 + 3749) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l10 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = F1188::run($t120, \unpack('e', \pack('q', $t121))[1], $l16, $l17, $l18, $l21);
$l5 = $l20 + $t122;
break 2;
} while (false);
$l5 = $l19;
} while (false);
$l6 = $l5;
do {
$t123 = ($l5 > $l19);
if ($t123) { break 1; }
$l6 = $l5;
$t124 = ($l19 != $l19);
if ($t124) { break 1; }
$l6 = $l19;
$t125 = ($l5 != $l19);
if ($t125) { break 1; }
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
$l0 = ($l10 + 232) & 0xFFFFFFFF;
$l16 = ($l4) ? $l14 : (0.0);
$l15 = ($l13) ? $l15 : (0.0);
$l3 = (int)(($l4 === 0));
$l7 = (int)(($l13 === 0));
$l14 = 0.0;
$t126 = F372::run($l22, $l5, $l6);
$l6 = $t126;
do {
$l20 = $l22 - $l20;
$t127 = (((int)(($l20 >= (0.0)))) === 0);
if ($t127) { break 1; }
$l14 = $l20;
$t128 = ($l20 != (0.0));
if ($t128) { break 1; }
$l14 = 0.0;
} while (false);
if (($addr = $l10 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t129);
if (($addr = $l10 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t130);
if (($addr = $l10 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t131);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t132;
if (($addr = $l10 + 3568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t133;
if (($addr = $l10 + 3576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t134;
if (($addr = $l10 + 3704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t135;
F865::run(($l10 + 712) & 0xFFFFFFFF);
__storeI32($l10 + 344, $l2);
__storeI64($l10 + 212, 0);
__storeI32($l10 + 208, 1097352);
__storeI64($l10 + 220, 0);
__storeI32($l10 + 228, 0);
__storeI3216($l10 + 356, 256);
__storeI32($l10 + 352, $l0);
__storeI32($l10 + 348, $l12);
__storeI328($l10 + 359, $l3);
__storeI328($l10 + 358, $l7);
__storeF64($l10 + 312, $l16);
__storeF64($l10 + 304, $l15);
__storeF64($l10 + 296, $l19);
__storeF64($l10 + 288, $l5);
__storeF64($l10 + 280, $l6);
__storeF64($l10 + 272, $l14);
__storeF64($l10 + 264, $l22);
__storeI64($l10 + 256, $l11);
__storeI3216($l10 + 360, 0);
__storeF64($l10 + 328, $l17);
__storeF64($l10 + 320, $l20);
__storeI64($l10 + 336, 0);
F1796::run($l9, ($l10 + 208) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t136 = ($l11 === 0);
if ($t136) { break 2; }
__storeI64($l8, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 3840) & 0xFFFFFFFF;
return;
} while (false);
F45::run(576290715, 429);
throw new \RuntimeException('wasm trap: unreachable');
}
}
