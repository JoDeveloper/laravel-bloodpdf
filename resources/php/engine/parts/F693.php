<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F693 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 88) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l3 + 152, $l4);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 144, $t1);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 136, $t2);
F670::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 136) & 0xFFFFFFFF);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l3 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l3 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
do {
$t7 = ($l4 < 1);
if ($t7) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 232, $l5);
__storeI64($l3 + 224, $l6);
__storeI32($l3 + 220, $l7);
__storeI32($l3 + 216, $l8);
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
$t8 = F63::run(1228264, ($l3 + 216) & 0xFFFFFFFF);
$t9 = $t8;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 3; } elseif ($t9 === 3) { break 4; } elseif ($t9 === 4) { break 5; } elseif ($t9 === 5) { break 6; } elseif ($t9 === 6) { break 7; } elseif ($t9 === 7) { break 8; } elseif ($t9 === 8) { break 9; } elseif ($t9 === 9) { break 10; } else { break 11; }
} while (false);
$l4 = 1;
$l6 = 4619285842798575616;
$t10 = ($l5 < 1);
if ($t10) { break 11; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
break 11;
} while (false);
$l4 = 1;
$l6 = 4620130267728707584;
$t11 = ($l5 < 1);
if ($t11) { break 10; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
break 10;
} while (false);
$l4 = 1;
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($t13) ? 4621256167635550208 : 4621678380100616192;
break 9;
} while (false);
$l4 = 1;
do {
$t14 = ($l5 < 1);
if ($t14) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($t15) ? 4621678380100616192 : 4622945017495814144;
break 8;
} while (false);
$l4 = 1;
do {
$t16 = ($l5 < 1);
if ($t16) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($t17) ? 4622945017495814144 : 4623789442425946112;
break 7;
} while (false);
$l4 = 1;
do {
$t18 = ($l5 < 1);
if ($t18) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($t19) ? 4624633867356078080 : 4625759767262920704;
break 6;
} while (false);
$l4 = 1;
do {
$t20 = ($l5 < 1);
if ($t20) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($t21) ? 4626181979727986688 : 4627448617123184640;
break 5;
} while (false);
$l4 = 1;
do {
$t22 = ($l5 < 1);
if ($t22) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($t23) ? 4628926360750915584 : 4630263366890291200;
break 4;
} while (false);
$l4 = 1;
do {
$t24 = ($l5 < 1);
if ($t24) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = \unpack('q', \pack('e', ($t25 * (1.2))))[1];
break 3;
} while (false);
$l4 = 1;
do {
$t26 = ($l5 < 1);
if ($t26) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = \unpack('q', \pack('e', (__fdiv($t27, (1.2)))))[1];
break 2;
} while (false);
do {
do {
do {
do {
do {
$t28 = F887::run(($l3 + 216) & 0xFFFFFFFF, 1228240);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 1; }
$t30 = F887::run(($l3 + 216) & 0xFFFFFFFF, 1228288);
$t31 = $t30 & 1;
if ($t31) { break 3; }
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
$l4 = (\is_int($v64 = $l6 + -2) ? $v64 : __add64($l6, -2));
$t32 = (($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t32) { break 2; }
F67::run(($l3 + 40) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, 0, $l4);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t33;
__storeI64($l3 + 128, $l6);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 120, $t34);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 112, $t35);
do {
$t36 = ($l5 < 1);
if ($t36) { break 1; }
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
F65::run(($l3 + 16) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t37;
__storeI64($l3 + 208, $l5);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 200, $t38);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 192, $t39);
do {
$t40 = ($l6 < 1);
if ($t40) { break 1; }
F64::run(($l3 + 112) & 0xFFFFFFFF);
} while (false);
F889::run($l3, ($l3 + 192) & 0xFFFFFFFF);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t41;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t42;
do {
$t43 = ($l5 < 1);
if ($t43) { break 1; }
F64::run(($l3 + 192) & 0xFFFFFFFF);
} while (false);
$t44 = ($l6 !== 1);
if ($t44) { break 5; }
$l6 = 0;
$l4 = 1;
$l10 = \unpack('e', \pack('q', $l9))[1];
$t45 = ($l10 <= (0.0));
if ($t45) { break 6; }
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = \unpack('q', \pack('e', (((__f32((__f32($l10)) * (__f32(($t46 * (1.3333333333333333))))))) * (0.75))))[1];
break 6;
} while (false);
$t47 = ($l5 < 1);
if ($t47) { break 4; }
break 3;
} while (false);
F45::run(1229008210, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t48 = ($l5 < 1);
if ($t48) { break 2; }
} while (false);
F64::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t49;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1235::run(($l3 + 160) & 0xFFFFFFFF, $l1, $l10, $t50, $t51, $t52, $t53, $t54, $t55, $t56, $t57, 0.0, 0.0);
$l4 = 0;
$l6 = 0;
if (($addr = $l3 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$t59 = ($t58 !== 1);
if ($t59) { break 1; }
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t60;
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t61;
$l4 = 0;
$l6 = 0;
do {
do {
do {
if (($addr = $l3 + 184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$t63 = ($t62 + 4294967295) & 0xFFFFFFFF;
if ($t63 === 0) { break 1; } elseif ($t63 === 1) { break 2; } elseif ($t63 === 2) { break 3; } else { break 4; }
} while (false);
$l6 = (($l12 < (0.0))) ? 0 : (\unpack('q', \pack('e', $l12))[1]);
$l4 = 1;
break 3;
} while (false);
$l6 = \unpack('q', \pack('e', (__fdiv(($l10 * $l11), (100.0)))))[1];
$l4 = 1;
break 2;
} while (false);
$l10 = $l12 + (__fdiv(($l10 * $l11), (100.0)));
$l6 = (($l10 < (0.0))) ? 0 : (\unpack('q', \pack('e', $l10))[1]);
$l4 = 1;
} while (false);
__storeI64($l0, $l4);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
