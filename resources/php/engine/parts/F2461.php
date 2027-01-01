<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2461 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 312, 0);
__storeI3216($l5 + 494, 0);
__storeI64($l5 + 320, 0);
__storeI64($l5 + 328, 0);
__storeI64($l5 + 336, 0);
__storeI64($l5 + 408, 0);
__storeI64($l5 + 400, 411);
__storeI32($l5 + 396, 0);
__storeI32($l5 + 392, 1073950);
do {
$t0 = F63::run(($l5 + 392) & 0xFFFFFFFF, $l1);
$l6 = $t0;
$t1 = (($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) <= __s32(4294967295));
if ($t1) { break 1; }
do {
if (($addr = $l0 + 491) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = F383::run(1240000, $l1);
$t5 = $t4 & 1;
if ($t5) { break 2; }
} while (false);
do {
if (($addr = $l0 + 478) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = ($l6 > 22);
if ($t8) { break 1; }
$t9 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 6537216;
if ($t9) { break 2; }
} while (false);
F65::run(($l5 + 240) & 0xFFFFFFFF, $l2);
if (($addr = $l5 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 568, $t10);
if (($addr = $l5 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 560, $t11);
if (($addr = $l5 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 552, $t12);
F1744::run(($l5 + 216) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$l2 = 0;
__storeI32($l5 + 532, 0);
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
__storeI64($l5 + 544, $l7);
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
__storeI64($l5 + 536, $l8);
if (($addr = $l5 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
__storeI32($l5 + 528, $l1);
do {
do {
do {
$l9 = (int)(($l7 < -6917529027641081856));
$l8 = __add64((($l9) ? (((($l7 >> 56) & 255)) & 31) : $l8), -4);
$t16 = ((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$l9 = ($l9) ? (($l5 + 528) & 0xFFFFFFFF) : $l1;
$l1 = 0;
$l10 = 0;
do {
do {
do {
$t17 = ($l8 & 0xFFFFFFFF);
if ($t17 === 0) { break 3; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 6; } elseif ($t17 === 3) { break 1; } else { break 3; }
} while (false);
do {
$t18 = F21::run($l9, 1051369, 7);
$t19 = $t18;
if ($t19) { break 1; }
do {
$t20 = ($l7 < 1);
if ($t20) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 < 1);
if ($t22) { break 7; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 7;
} while (false);
$t23 = F21::run($l9, 1055786, 7);
$l1 = (int)(($t23 === 0));
$l10 = $l1;
break 5;
} while (false);
$t24 = F21::run($l9, 1051849, 5);
$l1 = (int)(($t24 === 0));
break 3;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($t25 === 1701736302));
} while (false);
$l1 = 0;
} while (false);
$l10 = 0;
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
$l9 = ($l6 + 4294967270) & 0xFFFFFFFF;
$t26 = ($l9 > 8);
if ($t26) { break 1; }
$t27 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 505;
if ($t27) { break 2; }
} while (false);
$t28 = ((($l6 + 4294967285) & 0xFFFFFFFF) >= 3);
if ($t28) { break 5; }
do {
$t29 = ($l7 < 1);
if ($t29) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t30 = ($l6 !== 11);
if ($t30) { break 3; }
$t31 = ($l1 === 0);
if ($t31) { break 2; }
$l7 = 4607182418800017408;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 56; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 56;
} while (false);
do {
$t34 = ($l7 < 1);
if ($t34) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
$t35 = ((($l1 | $l2) & 1) === 0);
if ($t35) { break 1; }
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 508, 0);
__storeI32($l5 + 504, 1097352);
__storeI64($l5 + 516, 0);
__storeI32($l5 + 524, 0);
break 59;
} while (false);
F2467::run(($l5 + 496) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 > 0);
if ($t39) { break 5; }
break 57;
} while (false);
F2056::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t40;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t41;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 < 1);
if ($t43) { break 2; }
break 52;
} while (false);
$t44 = $l10;
if ($t44) { break 50; }
do {
$t45 = $l1;
if ($t45) { break 1; }
F2056::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t46;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t47;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 >= 1);
if ($t49) { break 52; }
$t50 = ($l8 === 1);
if ($t50) { break 53; }
break 58;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 < 1);
if ($t52) { break 57; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 57;
} while (false);
$t53 = ($l8 !== 1);
if ($t53) { break 56; }
break 52;
} while (false);
$t54 = ((($l6 + 4294967293) & 0xFFFFFFFF) < 2);
if ($t54) { break 47; }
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
do {
do {
do {
do {
do {
$t55 = ((($l6 + 4294967275) & 0xFFFFFFFF) >= 2);
if ($t55) { break 1; }
do {
$t56 = ($l7 < 1);
if ($t56) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t57 = ($l10 === 0);
if ($t57) { break 2; }
$l4 = 0.0;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 < 1);
if ($t59) { break 3; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 3;
} while (false);
$t60 = $l6;
if ($t60 === 0) { break 5; } elseif ($t60 === 1) { break 6; } elseif ($t60 === 2) { break 7; } elseif ($t60 === 3) { break 24; } elseif ($t60 === 4) { break 24; } elseif ($t60 === 5) { break 8; } elseif ($t60 === 6) { break 9; } elseif ($t60 === 7) { break 10; } elseif ($t60 === 8) { break 11; } elseif ($t60 === 9) { break 12; } elseif ($t60 === 10) { break 13; } elseif ($t60 === 11) { break 24; } elseif ($t60 === 12) { break 24; } elseif ($t60 === 13) { break 24; } elseif ($t60 === 14) { break 14; } elseif ($t60 === 15) { break 15; } elseif ($t60 === 16) { break 3; } elseif ($t60 === 17) { break 16; } elseif ($t60 === 18) { break 17; } elseif ($t60 === 19) { break 4; } elseif ($t60 === 20) { break 18; } elseif ($t60 === 21) { break 24; } elseif ($t60 === 22) { break 24; } elseif ($t60 === 23) { break 19; } elseif ($t60 === 24) { break 20; } elseif ($t60 === 25) { break 21; } elseif ($t60 === 26) { break 24; } elseif ($t60 === 27) { break 22; } elseif ($t60 === 28) { break 23; } else { break 24; }
} while (false);
do {
$t61 = ($l1 === 0);
if ($t61) { break 1; }
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 < 1);
if ($t63) { break 79; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 79;
} while (false);
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t64;
F1982::run(($l5 + 104) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $l3, $l4);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t65;
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t66;
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l4 = (($l8 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l7))[1]);
} while (false);
do {
$t69 = ($l6 !== 21);
if ($t69) { break 1; }
__storeF64($l0 + 448, $l4);
break 78;
} while (false);
__storeF64($l0 + 456, $l4);
break 77;
} while (false);
$t70 = $l10;
if ($t70) { break 45; }
do {
do {
do {
do {
do {
do {
do {
$t71 = $l1;
if ($t71) { break 1; }
$t72 = F63::run(1239832, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t72;
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t75 = $l1;
if ($t75 === 0) { break 3; } elseif ($t75 === 1) { break 4; } elseif ($t75 === 2) { break 5; } elseif ($t75 === 3) { break 6; } else { break 2; }
} while (false);
do {
$t76 = ($l7 < 1);
if ($t76) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t78 = ($t77 < 1);
if ($t78) { break 82; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 82;
} while (false);
$t79 = F2043::run(($l5 + 552) & 0xFFFFFFFF, 400.0);
$l4 = $t79;
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t82 = F372::run($l4, 100.0, 900.0);
$l4 = $t82;
$l1 = (($l4 != $l4)) ? 0 : (__sat_u32((__fmin((__fmax($l4, (0.0))), (65535.0)))));
break 5;
} while (false);
$l1 = 700;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = ($t83 < 1);
if ($t84) { break 4; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 4;
} while (false);
$l1 = 700;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = ($t85 < 1);
if ($t86) { break 3; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 3;
} while (false);
$l1 = 400;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 < 1);
if ($t88) { break 2; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = 300;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 472, $l1);
break 76;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t92 = ($t91 < 1);
if ($t92) { break 39; }
break 38;
} while (false);
do {
$t93 = ($l7 < 1);
if ($t93) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 486, ($l1 ^ 1) & $l2);
break 74;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t98 = $l10;
if ($t98) { break 64; }
break 63;
} while (false);
do {
$t99 = ($l7 < 1);
if ($t99) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t100 = $l10;
if ($t100) { break 61; }
break 60;
} while (false);
do {
$t101 = ($l7 < 1);
if ($t101) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t102 = $l10;
if ($t102) { break 58; }
break 57;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = ($t103 < 1);
if ($t104) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t105 = $l10;
if ($t105) { break 55; }
break 54;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t108 = $l10;
if ($t108) { break 52; }
break 51;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t110 = ($t109 < 1);
if ($t110) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t111 = $l10;
if ($t111) { break 49; }
break 48;
} while (false);
do {
$t112 = ($l7 < 1);
if ($t112) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t113 = ($l10 | $l2) & 1;
if ($t113) { break 46; }
$t114 = $l1;
if ($t114) { break 45; }
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2465::run(($l5 + 312) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t115, $l4);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$t119 = $t118;
if ($t119) { break 43; }
$l8 = 0;
$l6 = 0;
$l1 = 0;
$l7 = 0;
break 44;
} while (false);
do {
$t120 = ($l7 < 1);
if ($t120) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t121 = $l10;
if ($t121) { break 41; }
break 40;
} while (false);
do {
$t122 = ($l7 < 1);
if ($t122) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t123 = $l1;
if ($t123) { break 37; }
break 38;
} while (false);
do {
$t124 = ($l7 < 1);
if ($t124) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t125 = $l1;
if ($t125) { break 34; }
break 35;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t127 = ($t126 < 1);
if ($t127) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t128 = $l10;
if ($t128) { break 31; }
break 30;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t130 = ($t129 < 1);
if ($t130) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t131 = $l10;
if ($t131) { break 28; }
break 27;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 >= 1);
if ($t133) { break 24; }
break 25;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t136 = $l1;
if ($t136) { break 19; }
break 20;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t139 = $l1;
if ($t139) { break 14; }
break 15;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t141 = ($t140 < 1);
if ($t141) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t142 = $l10;
if ($t142) { break 12; }
break 11;
} while (false);
do {
$t143 = ($l7 < 1);
if ($t143) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t144 = ($l1 | $l2) & 1;
if ($t144) { break 8; }
break 9;
} while (false);
do {
$t145 = ($l7 < 1);
if ($t145) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
$t146 = $l1;
if ($t146) { break 4; }
break 3;
} while (false);
do {
$t147 = ($l7 < 1);
if ($t147) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t149 = ($t148 < 1);
if ($t149) { break 55; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 55;
} while (false);
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 52;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t150;
__storeI64($l5 + 280, $l7);
if (($addr = $l5 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 272, $t151);
if (($addr = $l5 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 264, $t152);
$t153 = ($l7 > 0);
if ($t153) { break 2; }
$t154 = ($l7 === -5764607523034234880);
if ($t154) { break 2; }
break 3;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = ($t157 < 1);
if ($t158) { break 1; }
F64::run(($l0 + 352) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 356, 0);
__storeI32($l0 + 352, 1097352);
__storeI64($l0 + 364, 0);
__storeI32($l0 + 372, 0);
break 52;
} while (false);
F73::run(($l5 + 264) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t160 = ($t159 < 1);
if ($t160) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 352) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t162 = ($t161 < 1);
if ($t162) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l5 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t163);
if (($addr = $l5 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t164);
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t165);
break 50;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = ($t166 < 1);
if ($t167) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 < 1);
if ($t169) { break 1; }
F64::run(($l0 + 376) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 380, 0);
__storeI32($l0 + 376, 1097352);
__storeI64($l0 + 388, 0);
__storeI32($l0 + 396, 0);
break 49;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t170;
__storeI64($l5 + 304, $l7);
if (($addr = $l5 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 296, $t171);
if (($addr = $l5 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 288, $t172);
do {
do {
$t173 = ($l7 > 0);
if ($t173) { break 1; }
$t174 = ($l7 !== -5764607523034234880);
if ($t174) { break 2; }
} while (false);
F73::run(($l5 + 288) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t176 = ($t175 < 1);
if ($t176) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 376) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t178 = ($t177 < 1);
if ($t178) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l5 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t179);
if (($addr = $l5 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t180);
if (($addr = $l5 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t181);
break 48;
} while (false);
do {
do {
$t182 = $l1;
if ($t182) { break 1; }
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t183;
if (($addr = $l5 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l7 < -6917529027641081856));
$l11 = ($l1) ? (((($l7 >> 56) & 255)) & 31) : $t184;
if (($addr = $l5 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l1) ? (($l5 + 528) & 0xFFFFFFFF) : $t185;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = 0;
$t186 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t186) { break 3; }
$l1 = ($l2 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t187 = ($l11 === $l7);
if ($t187) { break 4; }
do {
do {
$t188 = __loadI648U($l1);
$l8 = $t188;
$t189 = ((32 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t189) { break 1; }
$t190 = (((__shru64(4294981120, $l8)) & 0xFFFFFFFF)) & 1;
if ($t190) { break 2; }
} while (false);
$l12 = ((($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l7;
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t191 = !(($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t191) { break 1; }
$t192 = __loadI648U($l1);
$l13 = $t192;
$t193 = ((32 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t193) { break 2; }
$t194 = (((((__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1) === 0);
if ($t194) { break 2; }
$l12 = $l8;
} while (false);
F521::run(($l5 + 192) & 0xFFFFFFFF, ($l5 + 528) & 0xFFFFFFFF, $l7, $l12, 1, 3829674283);
if (($addr = $l5 + 196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 628, $t195);
if (($addr = $l5 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t196;
__storeI32($l5 + 624, $l9);
if (($addr = $l5 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t197;
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l7 < -6917529027641081856));
$l7 = __add64((($l10) ? (((($l7 >> 56) & 255)) & 31) : $t198), -4);
$l1 = ($l7 & 0xFFFFFFFF);
$t199 = ((2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t199) { continue 5; }
do {
do {
do {
$t200 = $l1;
if ($t200 === 0) { break 2; } elseif ($t200 === 1) { continue 8; } elseif ($t200 === 2) { break 1; } else { break 2; }
} while (false);
$l1 = ($l10) ? (($l5 + 624) & 0xFFFFFFFF) : $l9;
$t201 = F21::run($l1, 1058784, 6);
$t202 = $t201;
if ($t202) { break 2; }
$l6 = 1;
break 9;
} while (false);
$t203 = __loadI32((($l10) ? (($l5 + 624) & 0xFFFFFFFF) : $l9));
$t204 = ($t203 !== 1819044198);
if ($t204) { continue 6; }
break 8;
} while (false);
$t205 = F21::run($l1, 1055763, 6);
$t206 = $t205;
if ($t206) { continue 5; }
break 7;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
break;
}
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t208 = ($t207 < 1);
if ($t208) { break 48; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 48;
} while (false);
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t210 = ($t209 < 1);
if ($t210) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 489, $l6);
break 47;
} while (false);
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t212 = ($t211 < 1);
if ($t212) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 489, 0);
break 46;
} while (false);
$l1 = 0;
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = ($t213 < 1);
if ($t214) { break 3; }
break 2;
} while (false);
$l1 = 0;
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t215;
if (($addr = $l5 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l7 < -6917529027641081856));
$t217 = ((($l6) ? (((($l7 >> 56) & 255)) & 31) : $t216) !== 18);
if ($t217) { break 1; }
if (($addr = $l5 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t219 = F21::run(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t218, 1058772, 18);
$l1 = (int)(($t219 === 0));
} while (false);
$t220 = ($l7 < 1);
if ($t220) { break 2; }
} while (false);
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 488, $l1);
break 42;
} while (false);
$l1 = 0;
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t222 = ($t221 < 1);
if ($t222) { break 3; }
break 2;
} while (false);
$l1 = 0;
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t223;
if (($addr = $l5 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l7 < -6917529027641081856));
$t225 = ((($l6) ? (((($l7 >> 56) & 255)) & 31) : $t224) !== 7);
if ($t225) { break 1; }
if (($addr = $l5 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t227 = F21::run(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t226, 1058541, 7);
$l1 = (int)(($t227 === 0));
} while (false);
$t228 = ($l7 < 1);
if ($t228) { break 2; }
} while (false);
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 487, $l1);
break 38;
} while (false);
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
do {
$t229 = ($l10 === 0);
if ($t229) { break 1; }
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t231 = ($t230 < 1);
if ($t231) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t233 = ($t232 < 1);
if ($t233) { break 1; }
F64::run(($l0 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 200, 0);
__storeI64($l0 + 192, 4);
__storeI32($l0 + 188, 0);
__storeI32($l0 + 184, 1054303);
break 37;
} while (false);
do {
$t234 = $l1;
if ($t234) { break 1; }
$l1 = ($l0 + 184) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t236 = ($t235 < 1);
if ($t236) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t237);
if (($addr = $l5 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t238);
if (($addr = $l5 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t239);
break 37;
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t241 = ($t240 < 1);
if ($t241) { break 36; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 36;
} while (false);
do {
$t242 = $l1;
if ($t242) { break 1; }
$l1 = ($l0 + 160) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t244 = ($t243 < 1);
if ($t244) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t245);
if (($addr = $l5 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t246);
if (($addr = $l5 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t247);
break 36;
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t249 = ($t248 < 1);
if ($t249) { break 35; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 35;
} while (false);
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t251 = ($t250 < 1);
if ($t251) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t253 = ($t252 < 1);
if ($t253) { break 1; }
F64::run(($l0 + 160) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 176, 0);
__storeI64($l0 + 168, 5);
__storeI32($l0 + 164, 0);
__storeI32($l0 + 160, 1050812);
break 34;
} while (false);
do {
$t254 = $l1;
if ($t254) { break 1; }
$t255 = F63::run(1240480, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t255;
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 482, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 34;
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t259 = ($t258 < 1);
if ($t259) { break 33; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 33;
} while (false);
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t261 = ($t260 < 1);
if ($t261) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 482, 0);
break 32;
} while (false);
do {
$t262 = ($l7 < 1);
if ($t262) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t264 = ($t263 < 1);
if ($t264) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 472, 400);
break 31;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t266 = ($t265 < 1);
if ($t266) { break 30; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 30;
} while (false);
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t267;
F1982::run(($l5 + 176) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $l3, $l4);
if (($addr = $l5 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t268;
if (($addr = $l5 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t269;
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t271 = ($t270 < 1);
if ($t271) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t272 = ($l8 !== 1);
if ($t272) { break 29; }
$t273 = (((int)(((\unpack('e', \pack('q', $l7))[1]) > (0.0)))) === 0);
if ($t273) { break 29; }
__storeI64($l0 + 440, $l7);
break 29;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t275 = ($t274 < 1);
if ($t275) { break 28; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 28;
} while (false);
F1236::run(($l5 + 464) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, 44);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t277 = ($t276 < 1);
if ($t277) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 456, 0);
__storeI64($l5 + 448, 0);
__storeI64($l5 + 440, 0);
if (($addr = $l5 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t278;
$l8 = $l13;
if (($addr = $l5 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t279;
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t280 = ($l8 === 0);
if ($t280) { break 2; }
F65::run(($l5 + 152) & 0xFFFFFFFF, $l1);
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t281;
__storeI64($l5 + 432, $l7);
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t282;
__storeI64($l5 + 424, $l11);
if (($addr = $l5 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 416, $t283);
do {
do {
$t284 = (((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l11) === 0);
if ($t284) { break 1; }
$t285 = F74::run(($l5 + 440) & 0xFFFFFFFF, 24, 2743731083);
$l6 = $t285;
if (($addr = $l5 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t286);
if (($addr = $l5 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t287);
if (($addr = $l5 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t288);
break 2;
} while (false);
$t289 = ($l7 < 1);
if ($t289) { break 1; }
F64::run(($l5 + 416) & 0xFFFFFFFF);
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l5 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l2, $l13, $t290);
do {
if (($addr = $l5 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = ($t291 === 0);
if ($t292) { break 1; }
if (($addr = $l0 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t293, $t294, $t295);
if (($addr = $l5 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 152, $t296);
if (($addr = $l5 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 144, $t297);
if (($addr = $l5 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 136, $t298);
break 28;
} while (false);
if (($addr = $l5 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t299, 0, $t300);
break 27;
} while (false);
do {
$t301 = $l1;
if ($t301) { break 1; }
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1982::run(($l5 + 136) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t302, $l4);
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t303;
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t304;
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t306 = ($t305 < 1);
if ($t306) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeF64($l0 + 408, (($l8 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l7))[1]));
break 27;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t308 = ($t307 < 1);
if ($t308) { break 26; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 26;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t310 = ($t309 < 1);
if ($t310) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 408, 0);
break 25;
} while (false);
if (($addr = $l5 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t311;
if (($addr = $l5 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t312;
if (($addr = $l5 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t313;
if (($addr = $l5 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t314;
} while (false);
do {
if (($addr = $l0 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t316 = ($t315 === 0);
if ($t316) { break 1; }
$t317 = __loadI6432U($l0 + 112);
F85::run($t317);
} while (false);
__storeI64($l0 + 128, $l7);
__storeI64($l0 + 120, $l8);
__storeI32($l0 + 116, $l1);
__storeI32($l0 + 112, $l6);
break 23;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t319 = ($t318 < 1);
if ($t319) { break 22; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 22;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t321 = ($t320 < 1);
if ($t321) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l1 = ($l0 + 112) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t323 = ($t322 === 0);
if ($t323) { break 1; }
$t324 = __loadI6432U($l1);
F85::run($t324);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
break 21;
} while (false);
do {
$t325 = $l1;
if ($t325) { break 1; }
$l1 = 0;
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t326;
if (($addr = $l5 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l7 < -6917529027641081856));
$t328 = ((($l6) ? (((($l7 >> 56) & 255)) & 31) : $t327) !== 7);
if ($t328) { break 1; }
if (($addr = $l5 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t330 = F21::run(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t329, 1059842, 7);
$l1 = (int)(($t330 === 0));
} while (false);
do {
$t331 = ($l7 < 1);
if ($t331) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 481, $l1);
break 21;
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t333 = ($t332 < 1);
if ($t333) { break 20; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 20;
} while (false);
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t335 = ($t334 < 1);
if ($t335) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 481, 0);
break 19;
} while (false);
do {
$t336 = $l1;
if ($t336) { break 1; }
$t337 = F63::run(1239928, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t337;
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t339 = ($t338 < 1);
if ($t339) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 480, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 19;
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t341 = ($t340 < 1);
if ($t341) { break 18; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 18;
} while (false);
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t343 = ($t342 < 1);
if ($t343) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 480, 0);
break 17;
} while (false);
do {
$t344 = $l1;
if ($t344) { break 1; }
$t345 = F63::run(1239976, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t345;
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t347 = ($t346 < 1);
if ($t347) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 479, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
break 17;
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t349 = ($t348 < 1);
if ($t349) { break 16; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 16;
} while (false);
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t351 = ($t350 < 1);
if ($t351) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 479, 0);
break 15;
} while (false);
do {
$t352 = $l1;
if ($t352) { break 1; }
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1982::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t353, $l4);
if (($addr = $l5 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t354;
if (($addr = $l5 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t355;
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t357 = ($t356 < 1);
if ($t357) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t358 = ($l7 !== 1);
if ($t358) { break 15; }
$l4 = 0.0;
do {
$l3 = \unpack('e', \pack('q', $l8))[1];
$t359 = (((int)(($l3 >= (0.0)))) === 0);
if ($t359) { break 1; }
$l4 = $l3;
$t360 = ($l3 != (0.0));
if ($t360) { break 1; }
$l4 = 0.0;
} while (false);
__storeF64($l0 + 400, $l4);
break 15;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t362 = ($t361 < 1);
if ($t362) { break 14; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 14;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t364 = ($t363 < 1);
if ($t364) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 400, 4607182418800017408);
break 13;
} while (false);
do {
$t365 = $l1;
if ($t365) { break 1; }
if (($addr = $l0 + 474) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t367 = F2054::run(($l5 + 552) & 0xFFFFFFFF, $t366);
$l7 = $t367;
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t369 = ($t368 < 1);
if ($t369) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t370 = (($l7 & 255) !== 1);
if ($t370) { break 13; }
__storeI6432($l0 + 474, (($l7 >> 8) & 72057594037927935));
break 13;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t372 = ($t371 < 1);
if ($t372) { break 12; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 12;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t374 = ($t373 < 1);
if ($t374) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 474, 4278190080);
break 11;
} while (false);
do {
$t375 = $l1;
if ($t375) { break 1; }
$t376 = F383::run(1239904, ($l5 + 528) & 0xFFFFFFFF);
$l1 = $t376;
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t378 = ($t377 < 1);
if ($t378) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 485, ($l1 ^ 4294967295) & 1);
break 11;
} while (false);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t380 = ($t379 < 1);
if ($t380) { break 10; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
break 10;
} while (false);
do {
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t382 = ($t381 < 1);
if ($t382) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 485, 1);
break 9;
} while (false);
do {
$t383 = ($l7 < 1);
if ($t383) { break 1; }
F64::run(($l5 + 528) & 0xFFFFFFFF);
} while (false);
do {
do {
$t384 = ($l10 === 0);
if ($t384) { break 1; }
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t386 = ($t385 < 1);
if ($t386) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$l10 = (int)(($l6 === 3));
$l1 = ($l10) ? 4278190080 : 0;
$l14 = 1097352;
$l7 = 0;
$l8 = 0;
$l2 = 0;
break 2;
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
$t387 = $l1;
if ($t387) { break 1; }
F65::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t388;
__storeI64($l5 + 696, $l11);
if (($addr = $l5 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t389;
__storeI64($l5 + 688, $l13);
if (($addr = $l5 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 684, $t390);
if (($addr = $l5 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t391;
__storeI32($l5 + 680, $l9);
F1744::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 680) & 0xFFFFFFFF);
__storeI32($l5 + 660, 0);
if (($addr = $l5 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t392;
__storeI64($l5 + 672, $l7);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t393;
__storeI64($l5 + 664, $l8);
if (($addr = $l5 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t394;
__storeI32($l5 + 656, $l1);
do {
do {
do {
$l2 = (int)(($l7 < -6917529027641081856));
$l8 = ($l2) ? (((($l7 >> 56) & 255)) & 31) : $l8;
$t395 = ($l8 !== 4);
if ($t395) { break 1; }
$t396 = __loadI32((($l2) ? (($l5 + 656) & 0xFFFFFFFF) : $l1));
$t397 = ($t396 === 1701736302);
if ($t397) { break 2; }
} while (false);
$l13 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l13;
$t398 = ($l13 !== 0);
if ($t398) { break 2; }
} while (false);
do {
$t399 = ($l7 < 1);
if ($t399) { break 1; }
F64::run(($l5 + 656) & 0xFFFFFFFF);
} while (false);
$l14 = 1097352;
$l8 = 0;
$t400 = ($l11 < 1);
if ($t400) { break 8; }
F64::run(($l5 + 680) & 0xFFFFFFFF);
break 8;
} while (false);
$l2 = 0;
do {
$t401 = ($l8 !== 12);
if ($t401) { break 1; }
$t402 = F21::run((($l7 < -6917529027641081856)) ? (($l5 + 656) & 0xFFFFFFFF) : $l1, 1053324, 12);
$l2 = (int)(($t402 === 0));
} while (false);
do {
$t403 = ($l7 < 1);
if ($t403) { break 1; }
F64::run(($l5 + 656) & 0xFFFFFFFF);
} while (false);
do {
$t404 = ($l2 === 0);
if ($t404) { break 1; }
$l2 = 0;
$l14 = 1097352;
$l9 = 1;
$l8 = 0;
$t405 = ($l11 < 1);
if ($t405) { break 7; }
F64::run(($l5 + 680) & 0xFFFFFFFF);
$l2 = 0;
break 7;
} while (false);
F1075::run(($l5 + 40) & 0xFFFFFFFF, ($l5 + 680) & 0xFFFFFFFF, 1244328);
do {
do {
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t407 = ($t406 !== 0);
if ($t407) { break 1; }
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t408;
break 2;
} while (false);
$l7 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t409 = ($l7 === 0);
if ($t409) { break 2; }
$t410 = (($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t410) { break 3; }
$l1 = (($l11 < -6917529027641081856)) ? (($l5 + 680) & 0xFFFFFFFF) : $l9;
do {
$t411 = ($l7 === $l13);
if ($t411) { break 1; }
$t412 = __loadI328S((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t413 = (($t412 >= 0x80000000 ? $t412 - 0x100000000 : $t412) <= __s32(4294967231));
if ($t413) { break 5; }
} while (false);
__storeI64($l5 + 616, -5764607523034234880);
__storeI32($l5 + 604, 0);
__storeI32($l5 + 600, $l1);
__storeI64($l5 + 608, $l7);
F2467::run(($l5 + 624) & 0xFFFFFFFF, ($l5 + 600) & 0xFFFFFFFF);
if (($addr = $l5 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t414 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t414;
$l7 = ($l14) ? $l7 : 0;
$l1 = ($l7 & 0xFFFFFFFF);
if (($addr = $l5 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t416;
$l9 = (int)(($l8 < -6917529027641081856));
$l2 = ($l9) ? (($l5 + 680) & 0xFFFFFFFF) : $t415;
do {
if (($addr = $l5 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t417;
$t418 = ($l8 === $l7);
if ($t418) { break 1; }
$t419 = __loadI328S((($l2 + $l1) & 0xFFFFFFFF));
$t420 = (($t419 >= 0x80000000 ? $t419 - 0x100000000 : $t419) <= __s32(4294967231));
if ($t420) { break 6; }
} while (false);
__storeI64($l5 + 592, -5764607523034234880);
__storeI32($l5 + 580, 0);
__storeI64($l5 + 584, (\is_int($v64 = $l8 - $l7) ? $v64 : __sub64($l8, $l7)));
__storeI32($l5 + 576, ($l2 + $l1) & 0xFFFFFFFF);
if (($addr = $l0 + 474) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t422 = F2054::run(($l5 + 576) & 0xFFFFFFFF, $t421);
$l7 = $t422;
do {
if (($addr = $l5 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t424 = ($t423 < 1);
if ($t424) { break 1; }
F64::run(($l5 + 680) & 0xFFFFFFFF);
} while (false);
$l8 = $l7 & 255;
$l1 = (((($l7 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
do {
do {
$t425 = $l14;
if ($t425) { break 1; }
$t426 = (((int)(($l8 === 0))) === 0);
if ($t426) { break 2; }
$l15 = 1;
$l1 = 0;
break 11;
} while (false);
$l1 = (($l8 === 0)) ? 0 : $l1;
} while (false);
$l10 = $l14 ^ 1;
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l14) ? $t427 : 0;
if (($addr = $l5 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l14) ? $t428 : 0;
$l9 = 0;
if (($addr = $l5 + 636) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l14) ? $t429 : 0;
if (($addr = $l5 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l14) ? $t430 : 1097352;
break 8;
} while (false);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t432 = ($t431 < 1);
if ($t432) { break 17; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 17;
} while (false);
F45::run(996565143, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(996565143, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(996565143, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(996565143, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$l1 = 0;
$l10 = 1;
break 2;
} while (false);
$l2 = 0;
$l7 = 0;
$l1 = 0;
$l9 = 0;
$l10 = 0;
} while (false);
$l15 = 0;
} while (false);
do {
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t434 = ($t433 < 1);
if ($t434) { break 1; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
} while (false);
$t435 = $l15;
if ($t435) { break 9; }
} while (false);
do {
$t436 = ($l6 !== 3);
if ($t436) { break 1; }
F64::run(($l0 + 48) & 0xFFFFFFFF);
__storeI328($l0 + 77, $l9);
__storeI328($l0 + 76, $l10);
__storeI32($l0 + 72, $l1);
__storeI64($l0 + 64, $l7);
__storeI64($l0 + 56, $l8);
__storeI32($l0 + 52, $l2);
__storeI32($l0 + 48, $l14);
if (($addr = $l5 + 494) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 78, $t437);
break 9;
} while (false);
F64::run(($l0 + 80) & 0xFFFFFFFF);
__storeI328($l0 + 109, $l9);
__storeI328($l0 + 108, $l10);
__storeI32($l0 + 104, $l1);
__storeI64($l0 + 96, $l7);
__storeI64($l0 + 88, $l8);
__storeI32($l0 + 84, $l2);
__storeI32($l0 + 80, $l14);
if (($addr = $l5 + 494) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 110, $t438);
break 8;
} while (false);
$l7 = 4607182418800017408;
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t440 = ($t439 < 1);
if ($t440) { break 2; }
F64::run(($l5 + 552) & 0xFFFFFFFF);
break 2;
} while (false);
F64::run(($l5 + 552) & 0xFFFFFFFF);
$t441 = ($l8 !== 1);
if ($t441) { break 6; }
$t442 = ($l6 === 11);
if ($t442) { break 2; }
} while (false);
$t443 = ($l6 !== 12);
if ($t443) { break 2; }
__storeI64($l0 + 424, $l7);
break 5;
} while (false);
__storeI64($l0 + 416, $l7);
break 4;
} while (false);
__storeI64($l0 + 432, $l7);
break 3;
} while (false);
if (($addr = $l5 + 496) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t444 = \ord($__bloodpdfEngineM[$addr]);
$t445 = ($t444 === 0);
if ($t445) { break 2; }
} while (false);
$l1 = ($l5 + 504) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
$t446 = ($l6 + 4294967270) & 0xFFFFFFFF;
if ($t446 === 0) { break 1; } elseif ($t446 === 1) { break 6; } elseif ($t446 === 2) { break 6; } elseif ($t446 === 3) { break 7; } elseif ($t446 === 4) { break 2; } elseif ($t446 === 5) { break 3; } elseif ($t446 === 6) { break 4; } elseif ($t446 === 7) { break 5; } else { break 6; }
} while (false);
$l6 = ($l0 + 208) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t448 = ($t447 < 1);
if ($t448) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t449);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t450);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t451);
break 7;
} while (false);
$l6 = ($l0 + 280) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t453 = ($t452 < 1);
if ($t453) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t454);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t455);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t456);
break 6;
} while (false);
$l6 = ($l0 + 304) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t458 = ($t457 < 1);
if ($t458) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t459);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t460);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t461);
break 5;
} while (false);
$l6 = ($l0 + 328) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t463 = ($t462 < 1);
if ($t463) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t464);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t465);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t466);
break 4;
} while (false);
$l6 = ($l0 + 232) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t468 = ($t467 < 1);
if ($t468) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t469);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t470);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t471);
break 3;
} while (false);
$l6 = ($l0 + 256) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t473 = ($t472 < 1);
if ($t473) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t474);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t475);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t476);
break 2;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t477;
__storeI64($l5 + 384, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 376, $t478);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 368, $t479);
do {
do {
$t480 = ($l7 > 0);
if ($t480) { break 1; }
$t481 = ($l7 !== -5764607523034234880);
if ($t481) { break 2; }
} while (false);
F73::run(($l5 + 368) & 0xFFFFFFFF);
} while (false);
$l6 = ($l0 + 280) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t483 = ($t482 < 1);
if ($t483) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l5 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t484);
if (($addr = $l5 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t485);
if (($addr = $l5 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t486);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 344, $t487);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 352, $t488);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t489;
__storeI64($l5 + 360, $l7);
do {
do {
$t490 = ($l7 > 0);
if ($t490) { break 1; }
$t491 = ($l7 !== -5764607523034234880);
if ($t491) { break 2; }
} while (false);
F73::run(($l5 + 344) & 0xFFFFFFFF);
} while (false);
$l6 = ($l0 + 304) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t493 = ($t492 < 1);
if ($t493) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l5 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t494);
if (($addr = $l5 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t495);
if (($addr = $l5 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t496);
$l6 = ($l0 + 328) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t498 = ($t497 < 1);
if ($t498) { break 1; }
F64::run($l6);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t499);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t500);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t501);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 704) & 0xFFFFFFFF;
}
}
