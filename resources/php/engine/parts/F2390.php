<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2390 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 96) & 0xFFFFFFFF, $l0);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 216, $l5);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
__storeI64($l4 + 208, $l6);
if (($addr = $l4 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 204, $t2);
if (($addr = $l4 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t3;
__storeI32($l4 + 200, $l0);
F65::run(($l4 + 72) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
__storeI64($l4 + 192, $l7);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
__storeI64($l4 + 184, $l8);
if (($addr = $l4 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 180, $t6);
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
__storeI32($l4 + 176, $l9);
do {
do {
$l1 = (int)(($l5 < -6917529027641081856));
$l6 = ($l1) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$t8 = ($l6 !== 1);
if ($t8) { break 1; }
$t9 = __loadI328U((($l1) ? (($l4 + 200) & 0xFFFFFFFF) : $l0));
$t10 = ($t9 !== 42);
if ($t10) { break 1; }
do {
$t11 = ($l7 < 1);
if ($t11) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = 1;
$t12 = ($l5 < 1);
if ($t12) { break 2; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l10 = ((($l7 >> 56) & 255)) & 31;
$t13 = (((($l7 < -6917529027641081856)) ? $l10 : $l8) !== 0);
if ($t13) { break 1; }
do {
$t14 = ($l7 < 1);
if ($t14) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t15 = ($l5 < 1);
if ($t15) { break 2; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
$l6 = (\is_int($v64 = $l6 + -7) ? $v64 : __add64($l6, -7));
$t16 = ((12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$l0 = (($l5 < -6917529027641081856)) ? (($l4 + 200) & 0xFFFFFFFF) : $l0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t17 = ($l6 & 0xFFFFFFFF);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 6; } elseif ($t17 === 3) { break 10; } elseif ($t17 === 4) { break 10; } elseif ($t17 === 5) { break 3; } elseif ($t17 === 6) { break 10; } elseif ($t17 === 7) { break 9; } elseif ($t17 === 8) { break 10; } elseif ($t17 === 9) { break 10; } elseif ($t17 === 10) { break 10; } elseif ($t17 === 11) { break 10; } elseif ($t17 === 12) { break 4; } else { break 1; }
} while (false);
$t18 = F21::run($l0, 1067491, 7);
$t19 = $t18;
if ($t19) { break 6; }
do {
$t20 = ($l5 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
$t21 = F2402::run(($l4 + 176) & 0xFFFFFFFF);
$l5 = $t21;
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = (int)((($l5 & 255) !== 0));
break 13;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 !== 4496972215512034364);
if ($t25) { break 3; }
do {
$t26 = ($l5 < 1);
if ($t26) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t27;
$l10 = ((($l7 >> 56) & 255)) & 31;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t28;
if (($addr = $l4 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t29;
} while (false);
do {
$l0 = (int)(($l7 < -6917529027641081856));
$l5 = __add64((($l0) ? $l10 : $l8), -1);
$t30 = ((2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
$l0 = ($l0) ? (($l4 + 176) & 0xFFFFFFFF) : $l9;
do {
do {
do {
$t31 = ($l5 & 0xFFFFFFFF);
if ($t31 === 0) { break 3; } elseif ($t31 === 1) { break 1; } elseif ($t31 === 2) { break 2; } else { break 3; }
} while (false);
$t32 = __loadI328U(((((($l7 < -6917529027641081856)) ? (($l4 + 176) & 0xFFFFFFFF) : $l9) + 1) & 0xFFFFFFFF));
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ((((((($t32 << (8 & 31)) & 0xFFFFFFFF) | $t33) + 4294954965) & 0xFFFFFFFF) & 65533) === 0);
if ($t34) { break 14; }
break 3;
} while (false);
$l1 = (($l7 < -6917529027641081856)) ? (($l4 + 176) & 0xFFFFFFFF) : $l9;
$t35 = __loadI648U((($l1 + 1) & 0xFFFFFFFF));
$t36 = __loadI648U($l0);
$t37 = __loadI648U((($l1 + 2) & 0xFFFFFFFF));
$t38 = (((($t35 << (8 & 63)) | $t36) | ($t37 << (16 & 63))) !== 3157552);
if ($t38) { break 2; }
break 13;
} while (false);
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = ($t39 === 48);
if ($t40) { break 12; }
} while (false);
F1079::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = ($t43 !== 1);
if ($t44) { break 1; }
if (($addr = $l4 + 168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$l0 = (int)(($t45 === 1));
break 13;
} while (false);
$l0 = 0;
break 12;
} while (false);
$t46 = F21::run($l0, 1067739, 12);
$t47 = $t46;
if ($t47) { break 7; }
do {
$t48 = ($l5 < 1);
if ($t48) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t49 = F887::run(($l4 + 176) & 0xFFFFFFFF, 1246584);
$t50 = (($t49 & 1) === 0);
if ($t50) { break 1; }
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t51;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t52;
$l7 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t53 = (($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t53) { break 9; }
F67::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 0, $l7);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t54;
__storeI64($l4 + 136, $l5);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 128, $t55);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 120, $t56);
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
F889::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t59;
do {
$t60 = ($l5 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l7 !== 0));
break 12;
} while (false);
$l0 = 0;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 11; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 11;
} while (false);
$t63 = F21::run($l0, 1067752, 19);
$t64 = $t63;
if ($t64) { break 6; }
do {
$t65 = ($l5 < 1);
if ($t65) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
F1079::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 < 1);
if ($t67) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t69;
$l0 = (((int)(($t68 === 1))) & ((int)(($l0 < 4)))) & ((int)(($l0 !== 0)));
break 10;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 !== 4499770451114159676);
if ($t71) { break 3; }
do {
$t72 = ($l5 < 1);
if ($t72) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
F889::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t73;
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = ($t74 < 1);
if ($t75) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l5 !== 0));
break 9;
} while (false);
$t76 = F21::run($l0, 1067499, 9);
$t77 = $t76;
if ($t77) { break 4; }
do {
$t78 = ($l5 < 1);
if ($t78) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
$t79 = F1027::run(($l4 + 176) & 0xFFFFFFFF);
$l5 = $t79;
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = (int)((($l5 & 255) !== 0));
break 8;
} while (false);
do {
$t82 = F21::run($l0, 1067731, 7);
$t83 = $t82;
if ($t83) { break 1; }
do {
$t84 = ($l5 < 1);
if ($t84) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
F886::run($l4, ($l4 + 176) & 0xFFFFFFFF);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t85;
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l5 !== 0));
break 8;
} while (false);
$t88 = F21::run($l0, 1067429, 7);
$t89 = $t88;
if ($t89) { break 3; }
break 5;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 !== 4496684152123585340);
if ($t91) { break 2; }
do {
$t92 = ($l5 < 1);
if ($t92) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t93 = F66::run(($l4 + 176) & 0xFFFFFFFF, 1235208);
$t94 = (($t93 & 1) === 0);
if ($t94) { break 1; }
$t95 = F887::run(($l4 + 176) & 0xFFFFFFFF, 1235208);
$t96 = (($t95 & 1) === 0);
if ($t96) { break 1; }
$l0 = 1;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = ($t97 < 1);
if ($t98) { break 7; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t99 = F66::run(($l4 + 176) & 0xFFFFFFFF, 1235640);
$t100 = (($t99 & 1) === 0);
if ($t100) { break 1; }
$t101 = F887::run(($l4 + 176) & 0xFFFFFFFF, 1235640);
$l0 = $t101;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 < 1);
if ($t103) { break 7; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 7;
} while (false);
$l0 = 0;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 < 1);
if ($t105) { break 6; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 6;
} while (false);
$t106 = F21::run($l0, 1067437, 14);
$t107 = ($t106 === 0);
if ($t107) { break 3; }
} while (false);
do {
$t108 = F66::run(($l4 + 200) & 0xFFFFFFFF, 1247568);
$t109 = $t108 & 1;
if ($t109) { break 1; }
$t110 = F299::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$l0 = $t110;
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = ($t111 < 1);
if ($t112) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t113 = ($l5 < 1);
if ($t113) { break 5; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t114 = ($l7 < 1);
if ($t114) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = 1;
$t115 = ($l5 < 1);
if ($t115) { break 4; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 4;
} while (false);
F45::run(1443520341, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t116 = ($l5 < 1);
if ($t116) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t117;
$l10 = ((($l7 >> 56) & 255)) & 31;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t118;
} while (false);
do {
$t119 = (((($l7 < -6917529027641081856)) ? $l10 : $l8) === 0);
if ($t119) { break 1; }
$t120 = F341::run(($l4 + 176) & 0xFFFFFFFF, 1244232);
$l0 = $t120;
do {
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 < 1);
if ($t122) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = $l0 ^ 1;
break 3;
} while (false);
$l0 = 0;
$t123 = ($l7 < 1);
if ($t123) { break 2; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
$l0 = 1;
$t124 = ($l7 < 1);
if ($t124) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return $l0;
}
}
