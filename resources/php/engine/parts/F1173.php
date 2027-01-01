<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1173 {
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
$l6 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$l8 = (int)(($l7 !== 0));
$l9 = ($l8) ? $t0 : 1298688;
if (($addr = $l0 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $l8 & $t2;
$l11 = $l2;
$l0 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3 = ($l11 === 0);
if ($t3) { break 1; }
F1256::run(($l6 + 72) & 0xFFFFFFFF, $l0);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t4;
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t5;
$t6 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t6) { break 5; }
$t7 = F1257::run($l0, $l13, $l12);
$l8 = $t7;
$t8 = F1345::run($l9, $l7, $l0, $l13, $l12, 0, $l3, $l4, 0, $l5);
$l13 = $t8;
$l12 = $l13 & 255;
do {
$l8 = $l8 & 255;
$t9 = ($l8 === 0);
if ($t9) { break 1; }
do {
$t10 = ($l12 !== 1);
if ($t10) { break 1; }
$l0 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 9;
} while (false);
do {
$t11 = F1345::run($l9, $l7, 1244976, 0, 0, $l8, $l3, $l4, 0, $l5);
$l12 = $t11;
$t12 = (($l12 & 255) !== 1);
if ($t12) { break 1; }
$l0 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 9;
} while (false);
do {
$t13 = ($l8 !== 2);
if ($t13) { break 1; }
$t14 = F1345::run($l9, $l7, 1244976, 0, 0, 3, $l3, $l4, 0, $l5);
$l12 = $t14;
$t15 = (($l12 & 255) !== 1);
if ($t15) { break 1; }
$l0 = (((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 9;
} while (false);
$t16 = $l10;
if ($t16) { break 6; }
F288::run(($l6 + 48) & 0xFFFFFFFF, $l0);
__storeI32($l6 + 92, 0);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t17;
__storeI64($l6 + 104, $l11);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 96, $t18);
if (($addr = $l6 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 88, $t19);
$t20 = F1346::run(($l6 + 88) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t20;
$t21 = ($l11 < 1);
if ($t21) { break 8; }
F64::run(($l6 + 88) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t22 = ($l12 !== 1);
if ($t22) { break 1; }
$l0 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 8;
} while (false);
F288::run(($l6 + 24) & 0xFFFFFFFF, $l0);
__storeI32($l6 + 140, 0);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t23;
__storeI64($l6 + 152, $l12);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t24;
__storeI64($l6 + 144, $l13);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t25;
__storeI32($l6 + 136, $l8);
$l14 = (int)(($l12 < -6917529027641081856));
$l15 = ($l14) ? (((($l12 >> 56) & 255)) & 31) : $l13;
$l13 = (\is_int($v64 = $l15 + -5) ? $v64 : __add64($l15, -5));
$t26 = ((10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t26) { break 3; }
$l8 = ($l14) ? (($l6 + 136) & 0xFFFFFFFF) : $l8;
do {
do {
do {
do {
do {
do {
do {
do {
$t27 = ($l13 & 0xFFFFFFFF);
if ($t27 === 0) { break 1; } elseif ($t27 === 1) { break 5; } elseif ($t27 === 2) { break 4; } elseif ($t27 === 3) { break 11; } elseif ($t27 === 4) { break 7; } elseif ($t27 === 5) { break 11; } elseif ($t27 === 6) { break 2; } elseif ($t27 === 7) { break 6; } elseif ($t27 === 8) { break 11; } elseif ($t27 === 9) { break 11; } elseif ($t27 === 10) { break 3; } else { break 1; }
} while (false);
$t28 = __loadI6432U((($l8 + 1) & 0xFFFFFFFF));
$t29 = __loadI6432U($l8);
$t30 = ((($t28 << (32 & 63)) | $t29) !== 8315172586450151796);
if ($t30) { break 10; }
break 7;
} while (false);
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t31;
$t32 = ($l14 === 99);
if ($t32) { break 1; }
$t33 = ($l14 !== 116);
if ($t33) { break 10; }
$t34 = F21::run($l8, 1054945, 11);
$t35 = $t34;
if ($t35) { break 10; }
break 7;
} while (false);
$t36 = F21::run($l8, 1050413, 11);
$t37 = $t36;
if ($t37) { break 9; }
break 6;
} while (false);
$t38 = F21::run($l8, 1054981, 15);
$t39 = $t38;
if ($t39) { break 8; }
break 5;
} while (false);
$t40 = __loadI6432U((($l8 + 3) & 0xFFFFFFFF));
$t41 = __loadI6432U($l8);
$t42 = ((($t40 << (32 & 63)) | $t41) !== 8243110633239048035);
if ($t42) { break 7; }
break 4;
} while (false);
$t43 = __loadI6432U((($l8 + 2) & 0xFFFFFFFF));
$t44 = __loadI6432U($l8);
$t45 = ((($t43 << (32 & 63)) | $t44) !== 7813572100453398899);
if ($t45) { break 6; }
break 3;
} while (false);
$t46 = F21::run($l8, 1052484, 12);
$t47 = ($t46 === 0);
if ($t47) { break 2; }
break 5;
} while (false);
$t48 = F21::run($l8, 1060188, 9);
$t49 = $t48;
if ($t49) { break 4; }
} while (false);
$l14 = 1;
do {
$t50 = F289::run(($l6 + 136) & 0xFFFFFFFF);
$t51 = $t50 & 1;
if ($t51) { break 1; }
$t52 = F290::run(($l6 + 136) & 0xFFFFFFFF);
$t53 = $t52 & 1;
if ($t53) { break 3; }
$l14 = 3;
do {
$t54 = ($l15 === 12);
if ($t54) { break 1; }
$t55 = ($l15 !== 6);
if ($t55) { break 2; }
$t56 = F21::run($l8, 1055564, 6);
$t57 = $t56;
if ($t57) { break 2; }
break 4;
} while (false);
$t58 = F21::run($l8, 1052484, 12);
$t59 = ($t58 === 0);
if ($t59) { break 3; }
} while (false);
$t60 = F1345::run($l9, $l7, 1244976, 0, 0, $l14, $l3, $l4, 0, $l5);
$l13 = $t60;
$t61 = (($l13 & 255) !== 1);
if ($t61) { break 2; }
$l0 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t62 = ($l12 < 1);
if ($t62) { break 7; }
F64::run(($l6 + 136) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t63 = F1345::run($l9, $l7, 1244976, 0, 0, 3, $l3, $l4, 0, $l5);
$l11 = $t63;
$t64 = (($l11 & 255) !== 1);
if ($t64) { break 1; }
$l0 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t65 = F1345::run($l9, $l7, 1244976, 0, 0, 0, $l3, $l4, 0, $l5);
$l11 = $t65;
$t66 = (($l11 & 255) !== 1);
if ($t66) { break 1; }
$l0 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
$t67 = (((int)(($l2 === 0))) === 0);
if ($t67) { break 1; }
$l11 = 0;
$l12 = 10;
$l0 = 1057012;
break 2;
} while (false);
F288::run($l6, $l1);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t68;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t69;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t70;
} while (false);
__storeI64($l6 + 120, $l12);
__storeI32($l6 + 116, 0);
__storeI32($l6 + 112, $l0);
__storeI64($l6 + 128, $l11);
$t71 = F1346::run(($l6 + 112) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t71;
$t72 = ($l11 < 1);
if ($t72) { break 6; }
F64::run(($l6 + 112) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t73 = $l10;
if ($t73) { break 1; }
$t74 = F1346::run(($l6 + 136) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t74;
$t75 = ($l12 < 1);
if ($t75) { break 6; }
F64::run(($l6 + 136) & 0xFFFFFFFF);
break 6;
} while (false);
$t76 = ($l12 > 0);
if ($t76) { break 2; }
break 3;
} while (false);
$t77 = ($l12 < 1);
if ($t77) { break 2; }
} while (false);
F64::run(($l6 + 136) & 0xFFFFFFFF);
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 160) & 0xFFFFFFFF;
return $l0;
}
}
