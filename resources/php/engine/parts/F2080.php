<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2080 {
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
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l4 = ($__bloodpdfEngineG0 - 1568) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 928) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l4 + 888) & 0xFFFFFFFF, 0, 40);
__storeI3216($l4 + 692, 0);
__storeI32($l4 + 688, 0);
__storeI64($l4 + 1244, 0);
__storeI32($l4 + 1240, 1097352);
__storeI64($l4 + 1252, 0);
__storeI32($l4 + 1260, 0);
__storeI64($l4 + 1216, 0);
__storeI64($l4 + 1224, 0);
__storeI64($l4 + 1232, 0);
__storeI64($l4 + 1192, 0);
__storeI64($l4 + 1200, 0);
__storeI64($l4 + 1208, 0);
__storeI64($l4 + 1168, 0);
__storeI64($l4 + 1176, 0);
__storeI64($l4 + 1184, 0);
__storeI64($l4 + 1160, 0);
__storeI64($l4 + 1152, 0);
__storeI64($l4 + 1144, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l5 < -6917529027641081856));
$l5 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l6) ? $l1 : $t2;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ((($l4 + 856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = ((($l4 + 1360) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = (($l4 + 1520) & 0xFFFFFFFF) | 4;
$l13 = ((($l4 + 928) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l14 = ((($l4 + 888) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l15 = ((($l4 + 792) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l16 = (($l4 + 968) & 0xFFFFFFFF) | 4;
$l17 = ((($l4 + 792) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = 1;
$l19 = 0;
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
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t3;
$t4 = !(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
$t5 = __loadI328U((($l7 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = ($l6 > 32);
if ($t6) { break 1; }
$t7 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t7) { break 2; }
} while (false);
do {
do {
do {
do {
do {
do {
$t8 = ($l6 + 4294967261) & 0xFFFFFFFF;
if ($t8 === 0) { break 4; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 2; } elseif ($t8 === 4) { break 2; } elseif ($t8 === 5) { break 2; } elseif ($t8 === 6) { break 2; } elseif ($t8 === 7) { break 3; } elseif ($t8 === 8) { break 7; } elseif ($t8 === 9) { break 7; } elseif ($t8 === 10) { break 2; } elseif ($t8 === 11) { break 5; } else { break 1; }
} while (false);
do {
$t9 = ($l6 + 4294967238) & 0xFFFFFFFF;
if ($t9 === 0) { break 11; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 2; } elseif ($t9 === 3) { break 2; } elseif ($t9 === 4) { break 7; } else { break 1; }
} while (false);
$t10 = ($l6 === 91);
if ($t10) { break 5; }
$t11 = ($l6 === 126);
if ($t11) { break 6; }
} while (false);
$t12 = ((((($l6 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t12) { break 7; }
$t13 = ($l6 + 4294967204) & 0xFFFFFFFF;
if ($t13 === 0) { break 7; } elseif ($t13 === 1) { break 8; } elseif ($t13 === 2) { break 8; } elseif ($t13 === 3) { break 7; } else { break 6; }
} while (false);
__storeI64($l2, (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1)));
$l18 = 0;
continue 17;
} while (false);
__storeI64($l2, (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1)));
F2086::run(($l4 + 56) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t14;
__storeI64($l4 + 1136, $l20);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t15;
__storeI64($l4 + 1128, $l21);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1120, $t16);
do {
$t17 = (((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) === 0);
if ($t17) { break 1; }
$t18 = F74::run(($l4 + 1216) & 0xFFFFFFFF, 24, 3061604525);
$l6 = $t18;
if (($addr = $l4 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t19);
if (($addr = $l4 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t20);
if (($addr = $l4 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t21);
$l18 = 0;
continue 17;
} while (false);
do {
$t22 = ($l20 < 1);
if ($t22) { break 1; }
F64::run(($l4 + 1120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t23, $t24, $t25);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t26, $t27, $t28);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t29, $t30, $t31);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t32, $t33, $t34);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 < 1);
if ($t36) { break 18; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 18;
} while (false);
__storeI64($l2, (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1)));
F2086::run(($l4 + 80) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t37;
__storeI64($l4 + 1112, $l20);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t38;
__storeI64($l4 + 1104, $l21);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1096, $t39);
do {
$t40 = (((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) === 0);
if ($t40) { break 1; }
$t41 = F74::run(($l4 + 1192) & 0xFFFFFFFF, 24, 3061604525);
$l6 = $t41;
if (($addr = $l4 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t42);
if (($addr = $l4 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t43);
if (($addr = $l4 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t44);
$l18 = 0;
continue 16;
} while (false);
do {
$t45 = ($l20 < 1);
if ($t45) { break 1; }
F64::run(($l4 + 1096) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t46, $t47, $t48);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t49, $t50, $t51);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t52, $t53, $t54);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t55, $t56, $t57);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 < 1);
if ($t59) { break 17; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 17;
} while (false);
$l22 = 0;
$l23 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l21 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = $l21;
$l25 = ($l24 & 0xFFFFFFFF);
$l6 = ($l7 + $l25) & 0xFFFFFFFF;
$l26 = $l22 & 255;
$l20 = $l24;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = !(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t60) { break 3; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t61;
$t62 = ($l26 === 0);
if ($t62) { break 2; }
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
do {
$t63 = ($l18 !== 92);
if ($t63) { break 1; }
$t64 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2));
continue 2;
} while (false);
break;
}
$l22 = (($l18 === $l26)) ? 0 : $l22;
continue 3;
} while (false);
$l21 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
do {
do {
$t65 = ($l18 !== 92);
if ($t65) { break 1; }
$t66 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t66) { break 1; }
$l21 = (\is_int($v64 = $l24 + 2) ? $v64 : __add64($l24, 2));
break 2;
} while (false);
$l22 = $l18;
$t67 = ($l18 === 34);
if ($t67) { continue 3; }
$l22 = $l18;
$t68 = ($l18 === 39);
if ($t68) { continue 3; }
$t69 = ($l18 === 93);
if ($t69) { break 4; }
} while (false);
$l22 = 0;
continue 2;
} while (false);
break;
}
__storeI64($l2, $l20);
break 16;
} while (false);
__storeI64($l2, $l24);
$t70 = __loadI328U((($l7 + $l25) & 0xFFFFFFFF));
$t71 = ($t70 !== 93);
if ($t71) { break 15; }
F67::run(($l4 + 296) & 0xFFFFFFFF, $l1, $l23, $l24);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t72;
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t73;
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t74;
__storeI64($l2, $l21);
__storeI64($l4 + 1088, $l23);
__storeI64($l4 + 1080, $l24);
__storeI64($l4 + 1072, $l20);
F65::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 1072) & 0xFFFFFFFF);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t75;
__storeI64($l4 + 1376, $l20);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t76;
__storeI64($l4 + 1368, $l21);
if (($addr = $l4 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 1364, $t77);
if (($addr = $l4 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t78;
__storeI32($l4 + 1360, $l6);
$l18 = (int)(($l20 < -6917529027641081856));
$l24 = ($l18) ? (((($l20 >> 56) & 255)) & 31) : $l21;
$t79 = ($l24 === 0);
if ($t79) { break 11; }
$l18 = ($l18) ? (($l4 + 1360) & 0xFFFFFFFF) : $l6;
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t80 = ($l24 !== $l20);
if ($t80) { break 1; }
$l20 = $l24;
break 3;
} while (false);
do {
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t81;
$t82 = ($l6 > 32);
if ($t82) { break 1; }
$t83 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t83) { break 3; }
} while (false);
do {
$l26 = ($l6 + 4294967260) & 0xFFFFFFFF;
$t84 = ($l26 > 25);
if ($t84) { break 1; }
$t85 = ((1 << ($l26 & 31)) & 0xFFFFFFFF) & 33554497;
if ($t85) { break 3; }
} while (false);
do {
do {
$t86 = ($l6 + 4294967172) & 0xFFFFFFFF;
if ($t86 === 0) { break 4; } elseif ($t86 === 1) { break 2; } elseif ($t86 === 2) { break 4; } else { break 1; }
} while (false);
$t87 = ($l6 === 94);
if ($t87) { break 3; }
} while (false);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 1;
}
} while (false);
F67::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, 0, $l20);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t88;
__storeI64($l4 + 1464, $l21);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1456, $t89);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1448, $t90);
F670::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 1448) & 0xFFFFFFFF);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t91;
__storeI64($l4 + 1560, $l27);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1552, $t92);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1544, $t93);
do {
$t94 = ($l21 < 1);
if ($t94) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
$l21 = ((($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l20;
if (($addr = $l4 + 1360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t96;
$l22 = (($l23 < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t95;
$l6 = ($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t97 = ($l21 === $l20);
if ($t97) { break 2; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t98;
$t99 = ($l18 > 32);
if ($t99) { break 3; }
$t100 = (((((__shru64(4294981120, $l18)) & 0xFFFFFFFF)) & 1) === 0);
if ($t100) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 1;
}
} while (false);
do {
$t101 = ($l23 < 1);
if ($t101) { break 1; }
F64::run(($l4 + 1360) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1064, $t102);
if (($addr = $l4 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1056, $t103);
if (($addr = $l4 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1048, $t104);
__storeI64($l4 + 1024, 0);
__storeI64($l4 + 1032, 0);
$l26 = 0;
__storeI32($l4 + 1040, 0);
$l22 = 1097352;
$l25 = 0;
break 10;
} while (false);
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l26 = 1;
do {
$t105 = ($l18 === 61);
if ($t105) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t106 = !(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t106) { break 1; }
$t107 = __loadI328U((($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t108 = ($t107 !== 61);
if ($t108) { break 3; }
$l26 = 2;
$t109 = ($l18 + 4294967172) & 0xFFFFFFFF;
if ($t109 === 0) { break 8; } elseif ($t109 === 1) { break 7; } elseif ($t109 === 2) { break 9; } else { break 2; }
} while (false);
do {
$t110 = ($l27 < 1);
if ($t110) { break 1; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t111;
} while (false);
$t112 = ($l23 >= 1);
if ($t112) { break 3; }
break 19;
} while (false);
$t113 = ($l18 === 36);
if ($t113) { break 3; }
$t114 = ($l18 === 42);
if ($t114) { break 4; }
$t115 = ($l18 !== 94);
if ($t115) { break 5; }
$l26 = 4;
break 7;
} while (false);
do {
$t116 = ($l27 < 1);
if ($t116) { break 1; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t117;
} while (false);
$t118 = ($l23 < 1);
if ($t118) { break 17; }
} while (false);
F64::run(($l4 + 1360) & 0xFFFFFFFF);
break 16;
} while (false);
$l26 = 5;
break 4;
} while (false);
$l26 = 6;
break 3;
} while (false);
do {
$t119 = ($l27 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t120;
} while (false);
$l6 = 1;
$t121 = ($l23 < 1);
if ($t121) { break 15; }
F64::run(($l4 + 1360) & 0xFFFFFFFF);
break 15;
} while (false);
$l26 = 3;
} while (false);
$l21 = (\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2));
} while (false);
$l23 = ((($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l21;
$l6 = ($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l23 === $l21);
if ($t122) { break 8; }
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t123 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t123;
$t124 = ($l18 > 32);
if ($t124) { break 1; }
$t125 = (((((__shru64(4294981120, $l18)) & 0xFFFFFFFF)) & 1) === 0);
if ($t125) { break 1; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 2;
} while (false);
break;
}
__storeI32($l12 + 16, 0);
__storeI64($l12 + 8, 0);
__storeI64($l12, 0);
$t126 = !(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t126) { break 6; }
do {
$t127 = ($l18 === 39);
if ($t127) { break 1; }
$t128 = ($l18 !== 34);
if ($t128) { break 7; }
} while (false);
__storeI64($l4 + 1512, 0);
__storeI64($l4 + 1504, 0);
__storeI64($l4 + 1496, 0);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = (int)(!(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)));
$t129 = $l25;
if ($t129) { break 2; }
if (($addr = $l4 + 1360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = (($t131 < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t130;
$t132 = __loadI328U((($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t132;
$t133 = ($l6 === $l18);
if ($t133) { break 2; }
$l20 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
do {
do {
$t134 = ($l6 !== 92);
if ($t134) { break 1; }
$t135 = (($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t135) { break 2; }
} while (false);
F99::run(($l4 + 1496) & 0xFFFFFFFF, $l6);
$l21 = $l20;
continue 2;
} while (false);
$t136 = __loadI328U((($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F99::run(($l4 + 1496) & 0xFFFFFFFF, $t136);
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
continue 1;
}
} while (false);
if (($addr = $l4 + 1496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t137;
if (($addr = $l4 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t138;
F639::run(($l4 + 200) & 0xFFFFFFFF, (($l20 === 0)) ? 1298688 : $l28, $l20);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t139;
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t140;
if (($addr = $l4 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t141;
if (($addr = $l4 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t142;
do {
if (($addr = $l4 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = ($t143 === 0);
if ($t144) { break 1; }
F85::run($l28);
} while (false);
__storeI64($l4 + 1536, $l23);
__storeI64($l4 + 1528, $l20);
__storeI32($l4 + 1524, $l6);
__storeI32($l4 + 1520, $l22);
$t145 = $l25;
if ($t145) { break 8; }
if (($addr = $l4 + 1360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = __loadI328U(((((($t147 < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t146) + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l21 = __add64($l21, (((int)(($t148 === $l18)))));
break 8;
} while (false);
$l6 = 1;
do {
$t149 = (($l18 & 1) === 0);
if ($t149) { break 1; }
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t150, $t151, $t152);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t153, $t154, $t155);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t156, $t157, $t158);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t159, $t160, $t161);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 < 1);
if ($t163) { break 16; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 16;
} while (false);
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t164);
if (($addr = $l4 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t165);
if (($addr = $l4 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t166);
if (($addr = $l4 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t167);
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t168);
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t169);
if (($addr = $l4 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 56, $t170);
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t171);
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 72, $t172);
__storeI328($l0 + 128, $l19);
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 96, $t173);
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 88, $t174);
if (($addr = $l4 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 80, $t175);
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 120, $t176);
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 112, $t177);
if (($addr = $l4 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 104, $t178);
break 15;
} while (false);
$t179 = ($l6 !== 45);
if ($t179) { break 2; }
} while (false);
F2086::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t180;
__storeI64($l4 + 784, $l20);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t181;
__storeI64($l4 + 776, $l21);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 768, $t182);
do {
$t183 = (((int)((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) === 0))) === 0);
if ($t183) { break 1; }
do {
$t184 = ($l20 < 1);
if ($t184) { break 1; }
F64::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t185, $t186, $t187);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t188, $t189, $t190);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t191, $t192, $t193);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t194, $t195, $t196);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t198 = ($t197 < 1);
if ($t198) { break 14; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 14;
} while (false);
F670::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t199;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t200;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t201;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t202;
do {
$t203 = ($l20 < 1);
if ($t203) { break 1; }
F64::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t205 = ($t204 < 1);
if ($t205) { break 1; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1256, $l21);
__storeI64($l4 + 1248, $l24);
__storeI32($l4 + 1244, $l6);
__storeI32($l4 + 1240, $l18);
$l18 = 0;
continue 11;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t206, $t207, $t208);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t209, $t210, $t211);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t212, $t213, $t214);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t215, $t216, $t217);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t219 = ($t218 < 1);
if ($t219) { break 12; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 12;
} while (false);
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
__storeI64($l2, $l21);
$l28 = 0;
do {
$t220 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t220) { break 1; }
$t221 = __loadI328U((($l7 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t222 = ($t221 !== 58);
if ($t222) { break 1; }
__storeI64($l2, (\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2)));
$l28 = 1;
} while (false);
F2086::run(($l4 + 664) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t223;
__storeI64($l4 + 760, $l20);
if (($addr = $l4 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 752, $t224);
if (($addr = $l4 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 744, $t225);
F670::run(($l4 + 640) & 0xFFFFFFFF, ($l4 + 744) & 0xFFFFFFFF);
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t226;
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t227;
if (($addr = $l4 + 644) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t228;
if (($addr = $l4 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t229;
do {
$t230 = ($l20 < 1);
if ($t230) { break 1; }
F64::run(($l4 + 744) & 0xFFFFFFFF);
} while (false);
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI32($l16 + 16, 0);
__storeI64($l4 + 1008, $l24);
__storeI64($l4 + 1000, $l21);
__storeI32($l4 + 996, $l6);
__storeI32($l4 + 992, $l18);
__storeI32($l4 + 968, 1097352);
$l18 = 1;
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
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t231;
$t232 = !(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t232) { break 1; }
$t233 = __loadI328U((($l7 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t234 = ($t233 !== 40);
if ($t234) { break 1; }
$l29 = 1;
$l30 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
$l21 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l21;
$l6 = ($l7 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l22 = (int)(!(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
$t235 = ($l22 === 0);
if ($t235) { break 1; }
$l23 = $l20;
break 6;
} while (false);
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t236 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t236;
$l25 = $l26 & 255;
$t237 = ($l25 === 0);
if ($t237) { break 2; }
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
do {
$t238 = ($l18 !== 92);
if ($t238) { break 1; }
$t239 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t239) { break 1; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 2) ? $v64 : __add64($l20, 2));
continue 2;
} while (false);
break;
}
$l26 = (($l18 === $l25)) ? 0 : $l26;
continue 2;
} while (false);
$l21 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
do {
$t240 = ($l18 !== 92);
if ($t240) { break 1; }
$t241 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t241) { break 1; }
$l21 = (\is_int($v64 = $l23 + 2) ? $v64 : __add64($l23, 2));
continue 5;
} while (false);
$l26 = $l18;
do {
$t242 = ($l18 + 4294967262) & 0xFFFFFFFF;
if ($t242 === 0) { continue 2; } elseif ($t242 === 1) { continue 5; } elseif ($t242 === 2) { continue 5; } elseif ($t242 === 3) { continue 5; } elseif ($t242 === 4) { continue 5; } elseif ($t242 === 5) { continue 2; } elseif ($t242 === 6) { break 1; } elseif ($t242 === 7) { break 3; } else { continue 5; }
} while (false);
break;
}
$l6 = ($l29 + 1) & 0xFFFFFFFF;
$t243 = (($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < ($l29 >= 0x80000000 ? $l29 - 0x100000000 : $l29));
if ($t243) { break 5; }
$l29 = $l6;
continue 3;
} while (false);
$l29 = ($l29 + 4294967295) & 0xFFFFFFFF;
$t244 = $l29;
if ($t244) { continue 2; }
} while (false);
break;
}
__storeI64($l2, $l23);
F67::run(($l4 + 616) & 0xFFFFFFFF, $l1, $l30, $l23);
if (($addr = $l4 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t245;
if (($addr = $l4 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t246;
if (($addr = $l4 + 620) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t247;
if (($addr = $l4 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t248;
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t250 = ($t249 < 1);
if ($t250) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 984, $l20);
__storeI64($l4 + 976, $l21);
__storeI32($l4 + 972, $l6);
__storeI32($l4 + 968, $l18);
$l18 = 0;
$t251 = $l22;
if ($t251) { break 1; }
$t252 = __loadI328U((($l7 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t253 = ($t252 !== 41);
if ($t253) { break 1; }
__storeI64($l2, (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1)));
} while (false);
do {
$t254 = F63::run(1229168, ($l4 + 992) & 0xFFFFFFFF);
$l6 = $t254;
$t255 = (($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < __s32(0));
if ($t255) { break 1; }
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t258 = ($l24 < 1);
if ($t258) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
$l19 = 1;
$l18 = 0;
do {
do {
do {
do {
do {
do {
$t259 = $l6;
if ($t259 === 0) { continue 46; } elseif ($t259 === 1) { break 1; } elseif ($t259 === 2) { break 2; } elseif ($t259 === 3) { break 3; } elseif ($t259 === 4) { break 4; } elseif ($t259 === 5) { break 5; } else { break 6; }
} while (false);
$l19 = 2;
continue 45;
} while (false);
$l19 = 3;
continue 44;
} while (false);
$l19 = 4;
continue 43;
} while (false);
$l19 = 5;
continue 42;
} while (false);
$l19 = 6;
continue 41;
} while (false);
$l19 = 7;
continue 40;
} while (false);
$t260 = $l28;
if ($t260) { break 30; }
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
$t261 = F63::run(1229144, ($l4 + 992) & 0xFFFFFFFF);
$t262 = $t261;
if ($t262 === 0) { break 1; } elseif ($t262 === 1) { break 2; } elseif ($t262 === 2) { break 3; } elseif ($t262 === 3) { break 4; } elseif ($t262 === 4) { break 5; } elseif ($t262 === 5) { break 6; } elseif ($t262 === 6) { break 7; } elseif ($t262 === 7) { break 8; } elseif ($t262 === 8) { break 9; } elseif ($t262 === 9) { break 11; } elseif ($t262 === 10) { break 10; } elseif ($t262 === 11) { break 12; } elseif ($t262 === 12) { break 13; } elseif ($t262 === 13) { break 14; } elseif ($t262 === 14) { break 15; } elseif ($t262 === 15) { break 16; } elseif ($t262 === 16) { break 17; } elseif ($t262 === 17) { break 18; } elseif ($t262 === 18) { break 19; } elseif ($t262 === 19) { break 20; } elseif ($t262 === 20) { break 21; } elseif ($t262 === 21) { break 22; } elseif ($t262 === 22) { break 23; } elseif ($t262 === 23) { break 24; } elseif ($t262 === 24) { break 25; } elseif ($t262 === 25) { break 26; } elseif ($t262 === 26) { break 27; } elseif ($t262 === 27) { break 28; } else { break 29; }
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t264 = ($t263 < 1);
if ($t264) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t265 = ($l24 < 1);
if ($t265) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 0);
break 57;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t267 = ($t266 < 1);
if ($t267) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t268 = ($l24 < 1);
if ($t268) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 1);
break 56;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t270 = ($t269 < 1);
if ($t270) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t271 = ($l24 < 1);
if ($t271) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 2);
break 55;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t273 = ($t272 < 1);
if ($t273) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t274 = ($l24 < 1);
if ($t274) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 3);
break 54;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t276 = ($t275 < 1);
if ($t276) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t277 = ($l24 < 1);
if ($t277) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 4);
break 53;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t279 = ($t278 < 1);
if ($t279) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t280 = ($l24 < 1);
if ($t280) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 5);
break 52;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t282 = ($t281 < 1);
if ($t282) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t283 = ($l24 < 1);
if ($t283) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 10);
break 51;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t285 = ($t284 < 1);
if ($t285) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t286 = ($l24 < 1);
if ($t286) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 11);
break 50;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t288 = ($t287 < 1);
if ($t288) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
$t289 = ($l24 >= 1);
if ($t289) { break 47; }
break 48;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t291 = ($t290 < 1);
if ($t291) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
$t292 = ($l24 >= 1);
if ($t292) { break 46; }
break 47;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t294 = ($t293 < 1);
if ($t294) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t295 = ($l24 < 1);
if ($t295) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 26);
break 47;
} while (false);
do {
$t296 = ($l24 < 1);
if ($t296) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2089::run(($l4 + 928) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t298 = ($t297 >= 1);
if ($t298) { break 42; }
break 43;
} while (false);
do {
$t299 = ($l24 < 1);
if ($t299) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2089::run(($l4 + 888) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t301 = ($t300 >= 1);
if ($t301) { break 39; }
break 40;
} while (false);
do {
$t302 = ($l24 < 1);
if ($t302) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2090::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t303;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t304;
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t306 = ($t305 >= 1);
if ($t306) { break 36; }
break 37;
} while (false);
do {
$t307 = ($l24 < 1);
if ($t307) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2090::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t308;
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t309;
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t311 = ($t310 >= 1);
if ($t311) { break 33; }
break 34;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t313 = ($t312 < 1);
if ($t313) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t314 = ($l24 < 1);
if ($t314) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 13);
break 42;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t316 = ($t315 < 1);
if ($t316) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t317 = ($l24 < 1);
if ($t317) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 14);
break 41;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t319 = ($t318 < 1);
if ($t319) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t320 = ($l24 < 1);
if ($t320) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 15);
break 40;
} while (false);
do {
$t321 = ($l24 < 1);
if ($t321) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F703::run(($l4 + 400) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
if (($addr = $l4 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t322;
if (($addr = $l4 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t323;
if (($addr = $l4 + 404) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t324;
if (($addr = $l4 + 400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t325;
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t327 = ($t326 >= 1);
if ($t327) { break 27; }
break 28;
} while (false);
do {
$t328 = ($l24 < 1);
if ($t328) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2091::run(($l4 + 856) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t330 = ($t329 >= 1);
if ($t330) { break 24; }
break 25;
} while (false);
do {
$t331 = ($l24 < 1);
if ($t331) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2092::run($l17, ($l4 + 968) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t333 = ($t332 >= 1);
if ($t333) { break 21; }
break 22;
} while (false);
do {
$t334 = ($l24 < 1);
if ($t334) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2092::run($l17, ($l4 + 968) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t336 = ($t335 >= 1);
if ($t336) { break 18; }
break 19;
} while (false);
do {
$t337 = ($l24 < 1);
if ($t337) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
$l22 = 1;
$t338 = ($l3 > 15);
if ($t338) { break 10; }
F65::run(($l4 + 592) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t339;
__storeI64($l4 + 1560, $l20);
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t340;
__storeI64($l4 + 1552, $l21);
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1544, $t341);
do {
$t342 = (((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) !== 0);
if ($t342) { break 1; }
$t343 = ($l20 < 1);
if ($t343) { break 11; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
break 11;
} while (false);
F688::run(($l4 + 1520) & 0xFFFFFFFF, ($l4 + 1544) & 0xFFFFFFFF, 44);
do {
if (($addr = $l4 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t345 = ($t344 < 1);
if ($t345) { break 1; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
} while (false);
$l27 = 0;
do {
if (($addr = $l4 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t346;
$t347 = ($l31 !== 0);
if ($t347) { break 1; }
if (($addr = $l4 + 1520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t348, 0, $t349);
break 11;
} while (false);
__storeI64($l4 + 1512, 0);
__storeI64($l4 + 1504, 0);
__storeI64($l4 + 1496, 0);
if (($addr = $l4 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t350;
$l24 = $l31;
if (($addr = $l4 + 1520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t351;
$l6 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t352 = ($l24 === 0);
if ($t352) { break 10; }
F65::run(($l4 + 568) & 0xFFFFFFFF, $l6);
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t353;
__storeI64($l4 + 1488, $l20);
if (($addr = $l4 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t354;
__storeI64($l4 + 1480, $l21);
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1472, $t355);
do {
$l30 = ((($l20 >> 56) & 255)) & 31;
$t356 = (((int)((((($l20 < -6917529027641081856)) ? $l30 : $l21) === 0))) === 0);
if ($t356) { break 1; }
do {
$t357 = ($l20 < 1);
if ($t357) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
F344::run($l25, $l31, $l32);
if (($addr = $l4 + 1496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2093::run($t358, $l27, $t359);
break 13;
} while (false);
if (($addr = $l4 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t360;
__storeI64($l4 + 1280, $l23);
if (($addr = $l4 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1272, $t361);
if (($addr = $l4 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1264, $t362);
do {
do {
$t363 = ($l23 > 0);
if ($t363) { break 1; }
$t364 = ($l23 !== -5764607523034234880);
if ($t364) { break 2; }
} while (false);
F73::run(($l4 + 1264) & 0xFFFFFFFF);
if (($addr = $l4 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t365;
$l30 = ((($l20 >> 56) & 255)) & 31;
if (($addr = $l4 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t366;
} while (false);
if (($addr = $l4 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1464, $t367);
if (($addr = $l4 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1456, $t368);
if (($addr = $l4 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1448, $t369);
$l18 = (int)(($l20 < -6917529027641081856));
$l21 = ($l18) ? $l30 : $l21;
$t370 = ($l21 === 0);
if ($t370) { break 11; }
do {
do {
do {
do {
if (($addr = $l4 + 1472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t372 = __loadI328U((($l18) ? (($l4 + 1472) & 0xFFFFFFFF) : $t371));
$l18 = $t372;
$t373 = ($l18 === 43);
if ($t373) { break 1; }
$t374 = ($l18 === 126);
if ($t374) { break 2; }
$t375 = ($l18 !== 62);
if ($t375) { break 3; }
F67::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t376;
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t377;
if (($addr = $l4 + 452) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t378;
if (($addr = $l4 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t379;
do {
if (($addr = $l4 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t381 = ($t380 < 1);
if ($t381) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1352, $l20);
__storeI64($l4 + 1344, $l21);
__storeI32($l4 + 1340, $l18);
__storeI32($l4 + 1336, $l26);
F65::run(($l4 + 424) & 0xFFFFFFFF, ($l4 + 1336) & 0xFFFFFFFF);
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t382;
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t383;
if (($addr = $l4 + 428) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t384;
if (($addr = $l4 + 424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t385;
do {
if (($addr = $l4 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t387 = ($t386 < 1);
if ($t387) { break 1; }
F64::run(($l4 + 1336) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t389 = ($t388 < 1);
if ($t389) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1464, $l20);
__storeI64($l4 + 1456, $l21);
__storeI32($l4 + 1452, $l18);
__storeI32($l4 + 1448, $l26);
$l18 = 1;
break 4;
} while (false);
F67::run(($l4 + 496) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t390;
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t391;
if (($addr = $l4 + 500) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t392;
if (($addr = $l4 + 496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t393;
do {
if (($addr = $l4 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t395 = ($t394 < 1);
if ($t395) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1328, $l20);
__storeI64($l4 + 1320, $l21);
__storeI32($l4 + 1316, $l18);
__storeI32($l4 + 1312, $l26);
F65::run(($l4 + 472) & 0xFFFFFFFF, ($l4 + 1312) & 0xFFFFFFFF);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t396;
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t397;
if (($addr = $l4 + 476) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t398;
if (($addr = $l4 + 472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t399;
do {
if (($addr = $l4 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t401 = ($t400 < 1);
if ($t401) { break 1; }
F64::run(($l4 + 1312) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t403 = ($t402 < 1);
if ($t403) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1464, $l20);
__storeI64($l4 + 1456, $l21);
__storeI32($l4 + 1452, $l18);
__storeI32($l4 + 1448, $l26);
$l18 = 2;
break 3;
} while (false);
F67::run(($l4 + 544) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t404;
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t405;
if (($addr = $l4 + 548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t406;
if (($addr = $l4 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t407;
do {
if (($addr = $l4 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t409 = ($t408 < 1);
if ($t409) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1304, $l20);
__storeI64($l4 + 1296, $l21);
__storeI32($l4 + 1292, $l18);
__storeI32($l4 + 1288, $l26);
F65::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF);
if (($addr = $l4 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t410;
if (($addr = $l4 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t411;
if (($addr = $l4 + 524) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t412;
if (($addr = $l4 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t413;
do {
if (($addr = $l4 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t415 = ($t414 < 1);
if ($t415) { break 1; }
F64::run(($l4 + 1288) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t417 = ($t416 < 1);
if ($t417) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1464, $l20);
__storeI64($l4 + 1456, $l21);
__storeI32($l4 + 1452, $l18);
__storeI32($l4 + 1448, $l26);
$l18 = 3;
break 2;
} while (false);
$l18 = 0;
$t418 = ($l20 < 1);
if ($t418) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
F1765::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1448) & 0xFFFFFFFF, $l8);
do {
if (($addr = $l4 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t420 = ($t419 < 1);
if ($t420) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t421 = \ord($__bloodpdfEngineM[$addr]);
$t422 = ($t421 === 0);
if ($t422) { break 2; }
do {
if (($addr = $l4 + 1444) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t423 = \ord($__bloodpdfEngineM[$addr]);
$t424 = $t423;
if ($t424) { break 1; }
do {
$t425 = F2094::run($l11, 0);
$t426 = (($t425 & 1) === 0);
if ($t426) { break 1; }
F2095::run($l11);
F344::run($l25, $l31, $l32);
if (($addr = $l4 + 1496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2093::run($t427, $l27, $t428);
$l22 = 1;
break 14;
} while (false);
$t429 = F280::run(($l4 + 1496) & 0xFFFFFFFF, 88, 2896454617);
$l26 = $t429;
__copy($__bloodpdfEngineM, $l26, $l11, 80);
__storeI328($l26 + 80, $l18);
if (($addr = $l4 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = (\is_int($v64 = $t430 + 1) ? $v64 : __add64($t430, 1));
__storeI64($l4 + 1504, $l27);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : __add64($l24, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F2095::run($l11);
F344::run($l25, $l31, $l32);
if (($addr = $l4 + 1496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2093::run($t431, $l27, $t432);
break 11;
} while (false);
F344::run($l25, $l31, $l32);
if (($addr = $l4 + 1496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2093::run($t433, $l27, $t434);
break 10;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t436 = ($t435 < 1);
if ($t436) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t437 = ($l24 < 1);
if ($t437) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 16);
break 34;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t439 = ($t438 < 1);
if ($t439) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t440 = ($l24 < 1);
if ($t440) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 17);
break 33;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t442 = ($t441 < 1);
if ($t442) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t443 = ($l24 < 1);
if ($t443) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 18);
break 32;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t445 = ($t444 < 1);
if ($t445) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t446 = ($l24 < 1);
if ($t446) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 19);
break 31;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t448 = ($t447 < 1);
if ($t448) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t449 = ($l24 < 1);
if ($t449) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 20);
break 30;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t451 = ($t450 < 1);
if ($t451) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
$t452 = $l18;
if ($t452) { break 6; }
break 5;
} while (false);
__storeI64($l2, $l23);
F45::run(1530802262, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F344::run($l25, $l31, $l32);
if (($addr = $l4 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 848, $t453);
if (($addr = $l4 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 840, $t454);
if (($addr = $l4 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 832, $t455);
$l22 = 0;
break 2;
} while (false);
F48::run(1448227308, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t457 = ($t456 >= 1);
if ($t457) { break 5; }
break 6;
} while (false);
do {
$t458 = ($l24 < 1);
if ($t458) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t459, $t460, $t461);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t462, $t463, $t464);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t465, $t466, $t467);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t468, $t469, $t470);
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t472 = ($t471 >= 1);
if ($t472) { break 2; }
break 3;
} while (false);
$t473 = F383::run(1229096, ($l4 + 992) & 0xFFFFFFFF);
$l6 = $t473;
do {
$t474 = ($l24 < 1);
if ($t474) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
do {
$t475 = (($l6 & 1) === 0);
if ($t475) { break 1; }
__storeI328($l4 + 792, 26);
break 24;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t476, $t477, $t478);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t479, $t480, $t481);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t482, $t483, $t484);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t485, $t486, $t487);
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t489 = ($t488 < 1);
if ($t489) { break 2; }
} while (false);
F64::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
break 33;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t490 = $l22;
if ($t490) { break 1; }
if (($addr = $l4 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t491);
if (($addr = $l4 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t492);
if (($addr = $l4 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t493);
__storeI328($l4 + 792, 25);
break 20;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t494, $t495, $t496);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t497, $t498, $t499);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t500, $t501, $t502);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t503, $t504, $t505);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t507 = ($t506 < 1);
if ($t507) { break 31; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 31;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 24);
break 17;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 23);
break 15;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t508 = \ord($__bloodpdfEngineM[$addr]);
$t509 = ($t508 === 0);
if ($t509) { break 1; }
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t510);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t511);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t512);
__storeI328($l4 + 792, 22);
break 14;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t513, $t514, $t515);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t516, $t517, $t518);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t519, $t520, $t521);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t522, $t523, $t524);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t526 = ($t525 < 1);
if ($t526) { break 25; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 25;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 736, $l21);
__storeI64($l4 + 728, $l20);
__storeI32($l4 + 724, $l18);
__storeI32($l4 + 720, $l6);
F65::run(($l4 + 376) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF);
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t527;
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t528;
if (($addr = $l4 + 380) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t529;
if (($addr = $l4 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t530;
do {
if (($addr = $l4 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t532 = ($t531 < 1);
if ($t532) { break 1; }
F64::run(($l4 + 720) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 704, $l21);
__storeI32($l4 + 700, $l6);
__storeI32($l4 + 696, $l18);
__storeI64($l4 + 712, $l20);
F670::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 696) & 0xFFFFFFFF);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 816, $t533);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 808, $t534);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 800, $t535);
do {
$t536 = ($l20 < 1);
if ($t536) { break 1; }
F64::run(($l4 + 696) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 21);
break 11;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t537 = (($l20 & 255) !== 1);
if ($t537) { break 1; }
__storeI6432($l4 + 804, $l21);
__storeI328($l4 + 792, 9);
__storeI6432($l4 + 800, (($l20 >> 32) & 4294967295));
break 10;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t538, $t539, $t540);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t541, $t542, $t543);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t544, $t545, $t546);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t547, $t548, $t549);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t551 = ($t550 < 1);
if ($t551) { break 21; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 21;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t552 = (($l20 & 255) !== 1);
if ($t552) { break 1; }
__storeI6432($l4 + 804, $l21);
__storeI328($l4 + 792, 8);
__storeI6432($l4 + 800, (($l20 >> 32) & 4294967295));
break 8;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t553, $t554, $t555);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t556, $t557, $t558);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t559, $t560, $t561);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t562, $t563, $t564);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t566 = ($t565 < 1);
if ($t566) { break 19; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 19;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t567 = \ord($__bloodpdfEngineM[$addr]);
$t568 = ($t567 !== 1);
if ($t568) { break 1; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t569;
__storeI64($l14, 0);
__storeI64($l15, $l20);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t570;
__storeI64($l14 + 8, 0);
__storeI64($l15 + 8, $l20);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t571;
__storeI64($l14 + 16, 0);
__storeI64($l15 + 16, $l20);
if (($addr = $l4 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 800, $t572);
__storeI328($l4 + 792, 7);
break 6;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t573, $t574, $t575);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t576, $t577, $t578);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t579, $t580, $t581);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t582 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t582, $t583, $t584);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t586 = ($t585 < 1);
if ($t586) { break 17; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 17;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t587 = \ord($__bloodpdfEngineM[$addr]);
$t588 = ($t587 !== 1);
if ($t588) { break 1; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t589;
__storeI64($l13, 0);
__storeI64($l15, $l20);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t590;
__storeI64($l13 + 8, 0);
__storeI64($l15 + 8, $l20);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t591;
__storeI64($l13 + 16, 0);
__storeI64($l15 + 16, $l20);
if (($addr = $l4 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 800, $t592);
__storeI328($l4 + 792, 6);
break 4;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t593, $t594, $t595);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t596, $t597, $t598);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t599, $t600, $t601);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t602, $t603, $t604);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t606 = ($t605 < 1);
if ($t606) { break 15; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 15;
} while (false);
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 12);
} while (false);
$t607 = F74::run(($l4 + 1144) & 0xFFFFFFFF, 40, 3061604525);
__copy($__bloodpdfEngineM, $t607, ($l4 + 792) & 0xFFFFFFFF, 40);
$l18 = 0;
continue 10;
} while (false);
do {
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t609 = ($t608 < 1);
if ($t609) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t610 = ($l24 < 1);
if ($t610) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t611, $t612, $t613);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t614, $t615, $t616);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t617, $t618, $t619);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t620, $t621, $t622);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t624 = ($t623 < 1);
if ($t624) { break 11; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 11;
} while (false);
$l23 = $l21;
} while (false);
$l21 = ((($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l23;
$l6 = ($l22 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t625 = ($l21 === $l20);
if ($t625) { break 1; }
$t626 = __loadI648U($l6);
$l30 = $t626;
$t627 = ((32 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t627) { break 2; }
$t628 = (((((__shru64(4294981120, $l30)) & 0xFFFFFFFF)) & 1) === 0);
if ($t628) { break 2; }
$l21 = $l20;
} while (false);
F67::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, $l23, $l21);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t629;
__storeI64($l4 + 1536, $l23);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1528, $t630);
if (($addr = $l4 + 180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 1524, $t631);
if (($addr = $l4 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t632;
__storeI32($l4 + 1520, $l22);
break 3;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 1;
}
} while (false);
F67::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, $l21, $l24);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t633;
__storeI64($l4 + 1352, $l20);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1344, $t634);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1336, $t635);
do {
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t637 = ($t636 < 1);
if ($t637) { break 1; }
F64::run(($l4 + 1360) & 0xFFFFFFFF);
} while (false);
F65::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 1336) & 0xFFFFFFFF);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t638;
__storeI64($l4 + 1328, $l24);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1320, $t639);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1312, $t640);
do {
$t641 = ($l20 < 1);
if ($t641) { break 1; }
F64::run(($l4 + 1336) & 0xFFFFFFFF);
} while (false);
F670::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 1312) & 0xFFFFFFFF);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t642;
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t643 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t643;
if (($addr = $l4 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t644;
if (($addr = $l4 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t645;
do {
$t646 = ($l24 < 1);
if ($t646) { break 1; }
F64::run(($l4 + 1312) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1476, $l18);
__storeI32($l4 + 1472, $l6);
__storeI64($l4 + 1488, $l20);
__storeI64($l4 + 1480, $l21);
do {
do {
do {
do {
do {
do {
$l18 = (int)(($l20 < -6917529027641081856));
$l21 = ($l18) ? (((($l20 >> 56) & 255)) & 31) : $l21;
$t647 = !((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t647) { break 1; }
$l6 = 0;
break 2;
} while (false);
do {
$t648 = ($l21 & 0xFFFFFFFF);
if ($t648 === 0) { break 3; } elseif ($t648 === 1) { break 1; } else { break 3; }
} while (false);
$t649 = __loadI328U((($l18) ? (($l4 + 1472) & 0xFFFFFFFF) : $l6));
$l6 = $t649;
$t650 = ($l6 === 105);
if ($t650) { break 3; }
$l6 = (int)(($l6 === 115));
} while (false);
do {
$t651 = ($l20 < 1);
if ($t651) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
$l25 = 2;
$t652 = $l6;
if ($t652) { break 4; }
do {
$t653 = ($l23 < 1);
if ($t653) { break 1; }
F64::run(($l4 + 1520) & 0xFFFFFFFF);
} while (false);
$l6 = 1;
$t654 = ($l27 < 1);
if ($t654) { break 8; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
break 8;
} while (false);
$l25 = 0;
$t655 = ($l20 < 1);
if ($t655) { break 3; }
break 2;
} while (false);
$l25 = 1;
$t656 = ($l20 < 1);
if ($t656) { break 2; }
} while (false);
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1064, $t657);
if (($addr = $l4 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1056, $t658);
if (($addr = $l4 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1048, $t659);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1024, $t660);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1032, $t661);
if (($addr = $l12 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 1040, $t662);
} while (false);
$l6 = 0;
break 4;
} while (false);
$l6 = 1;
break 2;
} while (false);
$l6 = 1;
$t663 = ($l20 < 1);
if ($t663) { break 1; }
F64::run(($l4 + 1360) & 0xFFFFFFFF);
} while (false);
$l22 = $l33;
$l26 = $l34;
$l25 = $l35;
} while (false);
do {
if (($addr = $l4 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t665 = ($t664 < 1);
if ($t665) { break 1; }
F64::run(($l4 + 1072) & 0xFFFFFFFF);
} while (false);
do {
$t666 = $l6;
if ($t666) { break 1; }
if (($addr = $l4 + 692) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l4 + 1020, $t667);
if (($addr = $l4 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 1016, $t668);
$l18 = 0;
__storeI32($l4 + 688, 0);
__storeI3216($l4 + 692, 0);
$t669 = F74::run(($l4 + 1168) & 0xFFFFFFFF, 56, 3061604525);
$l6 = $t669;
__storeI32($l6 + 24, $l22);
__storeI328($l6 + 49, $l25);
__storeI328($l6 + 48, $l26);
if (($addr = $l4 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t670);
if (($addr = $l4 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t671);
if (($addr = $l4 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t672);
if (($addr = $l4 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 28, $t673);
if (($addr = $l4 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 36, $t674);
if (($addr = $l4 + 1040) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 44, $t675);
if (($addr = $l4 + 1016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 50, $t676);
if (($addr = $l4 + 1020) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l6 + 54, $t677);
$l33 = $l22;
$l34 = $l26;
$l35 = $l25;
continue 2;
} while (false);
break;
}
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t678, $t679, $t680);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t682 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t681, $t682, $t683);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t684 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t684, $t685, $t686);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t687, $t688, $t689);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t691 = ($t690 < 1);
if ($t691) { break 2; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l4 + 1144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2087::run($t692, $t693, $t694);
if (($addr = $l4 + 1168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t696 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2088::run($t695, $t696, $t697);
if (($addr = $l4 + 1192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t698 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t699 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t698, $t699, $t700);
if (($addr = $l4 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t703 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t701, $t702, $t703);
$l6 = 0;
if (($addr = $l4 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t705 = ($t704 < 1);
if ($t705) { break 1; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 1568) & 0xFFFFFFFF;
}
}
