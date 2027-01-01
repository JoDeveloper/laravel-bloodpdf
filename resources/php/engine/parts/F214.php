<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F214 {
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
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l4 = ($__bloodpdfEngineG0 - 4304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F182::run(($l4 + 3072) & 0xFFFFFFFF, $l1, 1232344);
F182::run(($l4 + 3016) & 0xFFFFFFFF, $l1, 1247208);
if (($addr = $l4 + 3016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t0;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l4 + 3072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t1;
$t2 = ($l6 !== 5);
if ($t2) { break 1; }
$t3 = (($l5 & 255) !== 4);
if ($t3) { break 1; }
$t4 = F184::run(($l4 + 3016) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
F193::run(($l4 + 2960) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, 0);
F182::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247472);
__storeI64($l4 + 4152, 0);
__storeI64($l4 + 4144, 0);
__storeI64($l4 + 4136, 0);
do {
do {
do {
if (($addr = $l4 + 4248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t6;
$t7 = ($l5 !== 4);
if ($t7) { break 1; }
$t8 = F184::run(($l4 + 4248) & 0xFFFFFFFF);
$l7 = $t8;
$t9 = ($l7 === 0);
if ($t9) { break 2; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t10 = ($l7 !== $l8);
if ($t10) { break 1; }
$l5 = ($l4 + 4248) & 0xFFFFFFFF;
break 9;
} while (false);
F193::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, $l8);
F189::run(($l4 + 896) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l4 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
if (($addr = $l4 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
if (($addr = $l4 + 900) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
if (($addr = $l4 + 896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t14;
do {
if (($addr = $l4 + 4192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 < 2);
if ($t16) { break 1; }
F178::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
$t17 = F74::run(($l4 + 4136) & 0xFFFFFFFF, 24, 3790437133);
$l5 = $t17;
__storeI64($l5 + 16, $l9);
__storeI64($l5 + 8, $l10);
__storeI32($l5 + 4, $l6);
__storeI32($l5, $l11);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$t18 = ($l5 < 2);
if ($t18) { break 2; }
} while (false);
F178::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
F2233::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 2960) & 0xFFFFFFFF);
$l5 = (($l4 + 3128) & 0xFFFFFFFF) | 4;
$t19 = F184::run(($l4 + 4192) & 0xFFFFFFFF);
$l9 = $t19;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l9 === $l8);
if ($t20) { break 2; }
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI32($l5 + 16, 0);
__storeI32($l4 + 3128, 1097352);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
F185::run(($l4 + 3128) & 0xFFFFFFFF, $l8);
$t21 = F74::run(($l4 + 4136) & 0xFFFFFFFF, 24, 3790437133);
$l6 = $t21;
if (($addr = $l4 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t22);
if (($addr = $l4 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t23);
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t24);
continue 1;
}
} while (false);
if (($addr = $l4 + 4192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = ($t25 <= 1);
if ($t26) { break 5; }
$l5 = ($l4 + 4192) & 0xFFFFFFFF;
break 4;
} while (false);
$t27 = (($l5 & 255) < 2);
if ($t27) { break 2; }
} while (false);
F178::run(($l4 + 3016) & 0xFFFFFFFF);
} while (false);
$t28 = ($l6 < 2);
if ($t28) { break 4; }
break 3;
} while (false);
F178::run($l5);
} while (false);
if (($addr = $l4 + 4152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t29;
if (($addr = $l4 + 4136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t30;
do {
if (($addr = $l4 + 4144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t31;
$t32 = ($l10 !== 0);
if ($t32) { break 1; }
F344::run($l13, 0, $l12);
do {
if (($addr = $l4 + 2960) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ($t33 < 2);
if ($t34) { break 1; }
F178::run(($l4 + 2960) & 0xFFFFFFFF);
} while (false);
F178::run(($l4 + 3016) & 0xFFFFFFFF);
break 2;
} while (false);
F199::run(($l4 + 4248) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l4 + 4248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t35;
if (($addr = $l4 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t36;
if (($addr = $l4 + 4264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t37;
if (($addr = $l4 + 4272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t38;
$t39 = F197::run($l16, $l17);
$t40 = F196::run(1.0, $t39 * (0.38));
$l18 = $t40;
F182::run(($l4 + 2112) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1232776);
$t41 = F195::run(($l4 + 2112) & 0xFFFFFFFF, 0.0);
$l19 = $t41;
do {
if (($addr = $l4 + 2112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = ($t42 < 2);
if ($t43) { break 1; }
F178::run(($l4 + 2112) & 0xFFFFFFFF);
} while (false);
$l17 = $l17 * (0.5);
$l16 = $l16 * (0.5);
F182::run(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1244784);
if (($addr = $l4 + 4144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 4136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t45;
$l6 = (($l5 === 1)) ? $t44 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
$l19 = ($l19 + (-90.0)) * (3.141592653589793);
do {
$t46 = ($l5 < 2);
if ($t46) { break 1; }
F178::run(($l4 + 4136) & 0xFFFFFFFF);
} while (false);
$l20 = $l15 + $l17;
$l21 = $l14 + $l16;
$l19 = __fdiv($l19, (180.0));
$l6 = $l6 ^ 1;
$l22 = 0;
$t47 = F184::run(($l4 + 3016) & 0xFFFFFFFF);
$l23 = $t47;
$l15 = 0.0;
$l16 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l22 === $l23);
if ($t48) { break 2; }
F193::run(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, $l22);
F2233::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 4080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = ($t49 < 2);
if ($t50) { break 1; }
F178::run(($l4 + 4080) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3968) & 0xFFFFFFFF, 56);
$l8 = 0;
$t51 = F184::run(($l4 + 4248) & 0xFFFFFFFF);
$l7 = $t51;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l8;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l9 === $l8);
if ($t52) { break 2; }
F193::run(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, $l8);
F217::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4024) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 4024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 < 2);
if ($t54) { break 1; }
F178::run(($l4 + 4024) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3968) & 0xFFFFFFFF, 56);
if (($addr = $l4 + 4192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t55;
$t56 = $l5;
if ($t56) { break 3; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 4248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = ($t57 < 2);
if ($t58) { break 1; }
F178::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
continue 3;
} while (false);
$t59 = F195::run(($l4 + 4192) & 0xFFFFFFFF, 0.0);
$l14 = $t59;
do {
$t60 = ($l5 === 1);
if ($t60) { break 1; }
F178::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l5 = $l6 & 1;
$l6 = 0;
$t61 = F197::run(($l5) ? $l14 : $l16, $l14);
$l16 = $t61;
$t62 = F196::run(($l5) ? $l14 : $l15, $l14);
$l15 = $t62;
continue 1;
}
break;
}
} while (false);
F198::run(($l4 + 872) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, $l16, $l15);
if (($addr = $l4 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t63;
if (($addr = $l4 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t64;
if (($addr = $l4 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t65;
F182::run(($l4 + 2056) & 0xFFFFFFFF, ($l4 + 2960) & 0xFFFFFFFF, 1246128);
do {
if (($addr = $l4 + 2960) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$t67 = ($t66 < 2);
if ($t67) { break 1; }
F178::run(($l4 + 2960) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
F189::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 2056) & 0xFFFFFFFF, 1054010, 0, 5, 0);
if (($addr = $l4 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t68;
if (($addr = $l4 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t69;
if (($addr = $l4 + 852) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t70;
if (($addr = $l4 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t71;
do {
if (($addr = $l4 + 2056) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F178::run(($l4 + 2056) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2940, $l11);
__storeI32($l4 + 2936, $l5);
__storeI64($l4 + 2952, $l8);
__storeI64($l4 + 2944, $l9);
do {
$l11 = (int)(($l8 < -6917529027641081856));
$t74 = ((($l11) ? (((($l8 >> 56) & 255)) & 31) : $l9) !== 5);
if ($t74) { break 1; }
$t75 = F21::run(($l11) ? (($l4 + 2936) & 0xFFFFFFFF) : $l5, 1054010, 5);
$l6 = (int)(($t75 === 0));
} while (false);
do {
$t76 = ($l8 < 1);
if ($t76) { break 1; }
F64::run(($l4 + 2936) & 0xFFFFFFFF);
} while (false);
do {
do {
$l27 = (int)(($l25 <= $l26));
$t77 = ($l27 === 0);
if ($t77) { break 1; }
$l16 = __u64tof($l10);
break 2;
} while (false);
F182::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247376);
F182::run(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 4032) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 4024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t79;
$l11 = (($l5 === 1)) ? $t78 : 2;
$l28 = ((int)((($l11 & 255) === 2))) | $l11;
do {
$t80 = ($l5 < 2);
if ($t80) { break 1; }
F178::run(($l4 + 4024) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
do {
$t81 = (($l28 & 1) === 0);
if ($t81) { break 1; }
F182::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3976) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t83 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t83;
$l11 = (($l5 === 1)) ? $t82 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
$t84 = ($l5 < 2);
if ($t84) { break 1; }
F178::run(($l4 + 3968) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3864) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1232968);
if (($addr = $l4 + 3872) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t85;
do {
if (($addr = $l4 + 3864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t86;
$t87 = ($l28 < 2);
if ($t87) { break 1; }
F178::run(($l4 + 3864) & 0xFFFFFFFF);
} while (false);
$l28 = (int)(($l28 === 1));
F182::run(($l4 + 3808) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246344);
F182::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF, 1245264);
do {
if (($addr = $l4 + 3808) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$t89 = ($t88 < 2);
if ($t89) { break 1; }
F178::run(($l4 + 3808) & 0xFFFFFFFF);
} while (false);
$l5 = ($l28) ? $l5 : 2;
F189::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF, 1059994, 0, 7, 0);
if (($addr = $l4 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3960, $t90);
if (($addr = $l4 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3952, $t91);
if (($addr = $l4 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3944, $t92);
do {
if (($addr = $l4 + 4192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
$t94 = ($t93 < 2);
if ($t94) { break 1; }
F178::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
$l28 = $l5 & 255;
F182::run(($l4 + 3752) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246344);
do {
if (($addr = $l4 + 4248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = ($t95 < 2);
if ($t96) { break 1; }
F178::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
$l29 = $l6 ^ 1;
$l28 = (int)(($l28 === 2));
F182::run(($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3752) & 0xFFFFFFFF, 1246992);
do {
if (($addr = $l4 + 3752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = ($t97 < 2);
if ($t98) { break 1; }
F178::run(($l4 + 3752) & 0xFFFFFFFF);
} while (false);
$l5 = ($l28) ? $l29 : $l5;
$t99 = F195::run(($l4 + 3696) & 0xFFFFFFFF, 1.0);
$l30 = $t99;
do {
if (($addr = $l4 + 3696) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$t101 = ($t100 < 2);
if ($t101) { break 1; }
F178::run(($l4 + 3696) & 0xFFFFFFFF);
} while (false);
$l17 = $l25 + ($l24 * (0.01));
$l31 = $l25 - $l26;
$t102 = F196::run(1.0, \ceil((__fdiv($l31, $l24))));
$l22 = __sat_u64($t102);
$l16 = __u64tof($l10);
$l28 = $l11 ^ 4294967295;
$l29 = $l5 & 1;
$l7 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t103 = (($l22 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t103) { break 2; }
do {
$l14 = $l26 + ($l24 * (__u64tof($l7)));
$t104 = (((int)(($l14 > $l17))) === 0);
if ($t104) { break 1; }
if (($addr = $l4 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t106 = ($t105 >= 1);
if ($t106) { break 4; }
break 5;
} while (false);
F182::run(($l4 + 3640) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245336);
if (($addr = $l4 + 3640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t107;
if (($addr = $l4 + 3648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$l11 = ((int)(($l5 === 1))) & $t108;
do {
$t109 = ($l5 < 2);
if ($t109) { break 1; }
F178::run(($l4 + 3640) & 0xFFFFFFFF);
} while (false);
do {
$l14 = __fdiv((($l11) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
$l15 = $l18 * ((($l14 < (0.0))) ? (0.0) : ((($l14 > (1.0))) ? (1.0) : $l14));
$t110 = ($l28 | (((int)(($l15 > (0.0)))) ^ 4294967295)) & 1;
if ($t110) { break 1; }
do {
do {
$t111 = ($l29 === 0);
if ($t111) { break 1; }
F187::run($l0, 1232728);
F208::run(($l4 + 640) & 0xFFFFFFFF, $l21);
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t112;
__storeI64($l4 + 3632, $l8);
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3624, $t113);
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3616, $t114);
F187::run($l0, ($l4 + 3616) & 0xFFFFFFFF);
do {
$t115 = ($l8 < 1);
if ($t115) { break 1; }
F64::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232416);
F208::run(($l4 + 616) & 0xFFFFFFFF, $l20);
if (($addr = $l4 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t116;
__storeI64($l4 + 3608, $l8);
if (($addr = $l4 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3600, $t117);
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3592, $t118);
F187::run($l0, ($l4 + 3592) & 0xFFFFFFFF);
do {
$t119 = ($l8 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 3592) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232440);
F208::run(($l4 + 592) & 0xFFFFFFFF, $l15);
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t120;
__storeI64($l4 + 3584, $l8);
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3576, $t121);
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3568, $t122);
F187::run($l0, ($l4 + 3568) & 0xFFFFFFFF);
do {
$t123 = ($l8 < 1);
if ($t123) { break 1; }
F64::run(($l4 + 3568) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232536);
F190::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t124;
__storeI64($l4 + 3560, $l8);
if (($addr = $l4 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3552, $t125);
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3544, $t126);
F187::run($l0, ($l4 + 3544) & 0xFFFFFFFF);
do {
$t127 = ($l8 < 1);
if ($t127) { break 1; }
F64::run(($l4 + 3544) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232752);
F208::run(($l4 + 544) & 0xFFFFFFFF, $l30);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t128;
__storeI64($l4 + 3536, $l8);
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3528, $t129);
if (($addr = $l4 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3520, $t130);
F187::run($l0, ($l4 + 3520) & 0xFFFFFFFF);
$t131 = ($l8 < 1);
if ($t131) { break 2; }
F64::run(($l4 + 3520) & 0xFFFFFFFF);
break 2;
} while (false);
F187::run($l0, 1232656);
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t132 = ($l10 === $l8);
if ($t132) { break 2; }
F2234::run(($l4 + 808) & 0xFFFFFFFF, $l21, $l20, $l15, $l19 + (__fdiv(((__u64tof($l8)) * (6.283185307179586)), $l16)));
if (($addr = $l4 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t133;
if (($addr = $l4 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F208::run(($l4 + 784) & 0xFFFFFFFF, $t134);
if (($addr = $l4 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t135;
__storeI64($l4 + 4152, $l9);
if (($addr = $l4 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 4144, $t136);
if (($addr = $l4 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 4136, $t137);
F187::run($l0, ($l4 + 4136) & 0xFFFFFFFF);
do {
$t138 = ($l9 < 1);
if ($t138) { break 1; }
F64::run(($l4 + 4136) & 0xFFFFFFFF);
} while (false);
F99::run($l0, 44);
F208::run(($l4 + 760) & 0xFFFFFFFF, $l14);
if (($addr = $l4 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t139;
__storeI64($l4 + 4096, $l9);
if (($addr = $l4 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 4088, $t140);
if (($addr = $l4 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 4080, $t141);
F187::run($l0, ($l4 + 4080) & 0xFFFFFFFF);
do {
$t142 = ($l9 < 1);
if ($t142) { break 1; }
F64::run(($l4 + 4080) & 0xFFFFFFFF);
} while (false);
F99::run($l0, 32);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
F187::run($l0, 1232824);
F190::run(($l4 + 736) & 0xFFFFFFFF, 1232632);
if (($addr = $l4 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t143;
__storeI64($l4 + 3480, $l8);
if (($addr = $l4 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3472, $t144);
if (($addr = $l4 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3464, $t145);
F187::run($l0, ($l4 + 3464) & 0xFFFFFFFF);
do {
$t146 = ($l8 < 1);
if ($t146) { break 1; }
F64::run(($l4 + 3464) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232872);
F208::run(($l4 + 712) & 0xFFFFFFFF, 0.0);
if (($addr = $l4 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t147;
__storeI64($l4 + 3424, $l8);
if (($addr = $l4 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3416, $t148);
if (($addr = $l4 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3408, $t149);
F187::run($l0, ($l4 + 3408) & 0xFFFFFFFF);
do {
$t150 = ($l8 < 1);
if ($t150) { break 1; }
F64::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232488);
F190::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
if (($addr = $l4 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t151;
__storeI64($l4 + 3368, $l8);
if (($addr = $l4 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3360, $t152);
if (($addr = $l4 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3352, $t153);
F187::run($l0, ($l4 + 3352) & 0xFFFFFFFF);
do {
$t154 = ($l8 < 1);
if ($t154) { break 1; }
F64::run(($l4 + 3352) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232752);
F208::run(($l4 + 664) & 0xFFFFFFFF, $l30);
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t155;
__storeI64($l4 + 3312, $l8);
if (($addr = $l4 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3304, $t156);
if (($addr = $l4 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3296, $t157);
F187::run($l0, ($l4 + 3296) & 0xFFFFFFFF);
$t158 = ($l8 < 1);
if ($t158) { break 1; }
F64::run(($l4 + 3296) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232704);
} while (false);
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t160 = (($t159 ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN));
if ($t160) { break 1; }
if (($addr = $l4 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t162 = ($t161 < 1);
if ($t162) { break 6; }
F64::run(($l4 + 3944) & 0xFFFFFFFF);
break 6;
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t163 = ($l7 !== 0);
if ($t163) { continue 1; }
break;
}
F45::run(903746784, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = ($t164 < 1);
if ($t165) { break 2; }
} while (false);
F64::run(($l4 + 3944) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245984);
F182::run(($l4 + 3464) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3472) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t166 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t167 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t167;
$l11 = (($l5 === 1)) ? $t166 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
do {
$t168 = ($l5 < 2);
if ($t168) { break 1; }
F178::run(($l4 + 3464) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t169 = (($l11 & 1) === 0);
if ($t169) { break 1; }
F182::run(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 4136) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 3416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t171 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t171;
$l11 = (($l5 === 1)) ? $t170 : 2;
$l11 = ((($l11 & 255) === 2)) ? $l6 : $l11;
do {
$t172 = ($l5 < 2);
if ($t172) { break 1; }
F178::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
$t173 = (($l11 & 1) === 0);
if ($t173) { break 2; }
F182::run(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 4136) & 0xFFFFFFFF, 1246344);
do {
if (($addr = $l4 + 4136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
$t175 = ($t174 < 2);
if ($t175) { break 1; }
F178::run(($l4 + 4136) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3352) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, 1245264);
F189::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 3352) & 0xFFFFFFFF, 1088011, 0, 7, 0);
if (($addr = $l4 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3936, $t176);
if (($addr = $l4 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3928, $t177);
if (($addr = $l4 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3920, $t178);
do {
if (($addr = $l4 + 3352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t179 = \ord($__bloodpdfEngineM[$addr]);
$t180 = ($t179 < 2);
if ($t180) { break 1; }
F178::run(($l4 + 3352) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 3296) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, 1246992);
do {
if (($addr = $l4 + 4080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t181 = \ord($__bloodpdfEngineM[$addr]);
$t182 = ($t181 < 2);
if ($t182) { break 1; }
F178::run(($l4 + 4080) & 0xFFFFFFFF);
} while (false);
$t183 = F195::run(($l4 + 3296) & 0xFFFFFFFF, 1.0);
$l17 = $t183;
do {
if (($addr = $l4 + 3296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t184 = \ord($__bloodpdfEngineM[$addr]);
$t185 = ($t184 < 2);
if ($t185) { break 1; }
F178::run(($l4 + 3296) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t186 = ($l10 === $l8);
if ($t186) { break 4; }
F2234::run(($l4 + 504) & 0xFFFFFFFF, $l21, $l20, $l18, $l19 + (__fdiv(((__u64tof($l8)) * (6.283185307179586)), $l16)));
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t187;
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t188;
F187::run($l0, 1232944);
F208::run(($l4 + 480) & 0xFFFFFFFF, $l21);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t189;
__storeI64($l4 + 3288, $l9);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3280, $t190);
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3272, $t191);
F187::run($l0, ($l4 + 3272) & 0xFFFFFFFF);
do {
$t192 = ($l9 < 1);
if ($t192) { break 1; }
F64::run(($l4 + 3272) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232464);
F208::run(($l4 + 456) & 0xFFFFFFFF, $l20);
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t193;
__storeI64($l4 + 3264, $l9);
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3256, $t194);
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3248, $t195);
F187::run($l0, ($l4 + 3248) & 0xFFFFFFFF);
do {
$t196 = ($l9 < 1);
if ($t196) { break 1; }
F64::run(($l4 + 3248) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232848);
F208::run(($l4 + 432) & 0xFFFFFFFF, $l15);
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t197;
__storeI64($l4 + 3240, $l9);
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3232, $t198);
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3224, $t199);
F187::run($l0, ($l4 + 3224) & 0xFFFFFFFF);
do {
$t200 = ($l9 < 1);
if ($t200) { break 1; }
F64::run(($l4 + 3224) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232512);
F208::run(($l4 + 408) & 0xFFFFFFFF, $l14);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t201;
__storeI64($l4 + 3216, $l9);
if (($addr = $l4 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3208, $t202);
if (($addr = $l4 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3200, $t203);
F187::run($l0, ($l4 + 3200) & 0xFFFFFFFF);
do {
$t204 = ($l9 < 1);
if ($t204) { break 1; }
F64::run(($l4 + 3200) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232488);
F190::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 3920) & 0xFFFFFFFF);
if (($addr = $l4 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t205;
__storeI64($l4 + 3192, $l9);
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3184, $t206);
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3176, $t207);
F187::run($l0, ($l4 + 3176) & 0xFFFFFFFF);
do {
$t208 = ($l9 < 1);
if ($t208) { break 1; }
F64::run(($l4 + 3176) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232752);
F208::run(($l4 + 360) & 0xFFFFFFFF, $l17);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t209;
__storeI64($l4 + 3168, $l9);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3160, $t210);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3152, $t211);
F187::run($l0, ($l4 + 3152) & 0xFFFFFFFF);
do {
$t212 = ($l9 < 1);
if ($t212) { break 1; }
F64::run(($l4 + 3152) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232704);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 4136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t213 = \ord($__bloodpdfEngineM[$addr]);
$t214 = ($t213 < 2);
if ($t214) { break 3; }
F178::run(($l4 + 4136) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l4 + 4136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t215 = \ord($__bloodpdfEngineM[$addr]);
$t216 = ($t215 < 2);
if ($t216) { break 2; }
F178::run(($l4 + 4136) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l4 + 3936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t218 = ($t217 < 1);
if ($t218) { break 1; }
F64::run(($l4 + 3920) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 2880) & 0xFFFFFFFF, $l1, 1245480);
F182::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1232800);
F182::run(($l4 + 2000) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 2008) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 2000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t220 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t220;
$l11 = (($l5 === 1)) ? $t219 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
do {
$t221 = ($l5 < 2);
if ($t221) { break 1; }
F178::run(($l4 + 2000) & 0xFFFFFFFF);
} while (false);
$l17 = __fdiv((6.283185307179586), $l16);
do {
do {
do {
do {
$t222 = (($l11 & 1) === 0);
if ($t222) { break 1; }
F182::run(($l4 + 1944) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 1952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t223 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 1944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t224 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t224;
$l11 = (($l5 === 1)) ? $t223 : 2;
$l11 = ((($l11 & 255) === 2)) ? $l6 : $l11;
do {
$t225 = ($l5 < 2);
if ($t225) { break 1; }
F178::run(($l4 + 1944) & 0xFFFFFFFF);
} while (false);
$t226 = (($l11 & 1) === 0);
if ($t226) { break 2; }
F182::run(($l4 + 1888) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1245144);
$t227 = F195::run(($l4 + 1888) & 0xFFFFFFFF, 10.0);
$l14 = $t227;
do {
if (($addr = $l4 + 1888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t228 = \ord($__bloodpdfEngineM[$addr]);
$t229 = ($t228 < 2);
if ($t229) { break 1; }
F178::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
$l32 = $l18 + $l14;
$l5 = $l13;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t230 = ($l10 === $l8);
if ($t230) { break 2; }
$l31 = $l19 + ($l17 * (__u64tof($l8)));
F2234::run(($l4 + 344) & 0xFFFFFFFF, $l21, $l20, $l32, $l31);
do {
$t231 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l9 = $t231;
$t232 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$t233 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t232) === 0);
if ($t233) { break 1; }
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t234;
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t235;
F182::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1245840);
F182::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, 1245840);
$t236 = F195::run(($l4 + 4248) & 0xFFFFFFFF, 11.0);
$l14 = $t236;
do {
if (($addr = $l4 + 4248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t237 = \ord($__bloodpdfEngineM[$addr]);
$t238 = ($t237 < 2);
if ($t238) { break 1; }
F178::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
$t239 = F195::run(($l4 + 4192) & 0xFFFFFFFF, $l14);
$l14 = $t239;
do {
if (($addr = $l4 + 4192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t240 = \ord($__bloodpdfEngineM[$addr]);
$t241 = ($t240 < 2);
if ($t241) { break 1; }
F178::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
$l30 = $l3 + ($l14 * (-0.35));
$l15 = (($l15 < $l14)) ? $l14 : ((($l15 > $l30)) ? $l30 : $l15);
$l30 = $l14 * (0.5);
$l33 = $l30 + (2.0);
$l30 = ($l2 - $l30) + (-2.0);
$l16 = (($l16 < $l33)) ? $l33 : ((($l16 > $l30)) ? $l30 : $l16);
do {
do {
$t242 = F218::run($l31);
$t243 = (((int)(($t242 > (0.25)))) === 0);
if ($t243) { break 1; }
$l9 = 5;
$l11 = 1050812;
break 2;
} while (false);
$t244 = F218::run($l31);
$l11 = (int)(($t244 < (-0.25)));
$l9 = ($l11) ? 3 : 6;
$l11 = ($l11) ? 1059339 : 1058519;
} while (false);
__storeI64($l4 + 4152, 0);
__storeI64($l4 + 4144, $l9);
__storeI32($l4 + 4140, 0);
__storeI32($l4 + 4136, $l11);
F204::run($l0, $l5, $l16, $l15, ($l4 + 4136) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, $l14, 1247520);
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 2824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t245 = \ord($__bloodpdfEngineM[$addr]);
$t246 = ($t245 < 2);
if ($t246) { break 4; }
break 3;
} while (false);
if (($addr = $l4 + 2824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$t248 = ($t247 >= 2);
if ($t248) { break 2; }
break 3;
} while (false);
if (($addr = $l4 + 2824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t249 = \ord($__bloodpdfEngineM[$addr]);
$t250 = ($t249 < 2);
if ($t250) { break 2; }
} while (false);
F178::run(($l4 + 2824) & 0xFFFFFFFF);
} while (false);
F344::run($l13, $l10, $l12);
F182::run(($l4 + 1832) & 0xFFFFFFFF, $l1, 1244712);
F192::run($l0, ($l4 + 1832) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t251 = \ord($__bloodpdfEngineM[$addr]);
$t252 = ($t251 < 2);
if ($t252) { break 1; }
F178::run(($l4 + 1832) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1776) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245336);
if (($addr = $l4 + 1776) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t253 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t253;
$l11 = (int)(($l5 === 1));
if (($addr = $l4 + 1784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t254 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t254;
do {
$t255 = ($l5 < 2);
if ($t255) { break 1; }
F178::run(($l4 + 1776) & 0xFFFFFFFF);
} while (false);
$l11 = $l11 & $l28;
$l34 = $l17 * (0.5);
$l31 = $l25 - $l26;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t256 = F184::run(($l4 + 3016) & 0xFFFFFFFF);
$t257 = !(($l23 ^ \PHP_INT_MIN) < ($t256 ^ \PHP_INT_MIN));
if ($t257) { break 2; }
F193::run(($l4 + 2768) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, $l23);
F2233::run(($l4 + 2712) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF);
F182::run(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245360);
F182::run(($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246344);
F182::run(($l4 + 2544) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1244496);
F182::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, 1245264);
F182::run(($l4 + 1720) & 0xFFFFFFFF, ($l4 + 2600) & 0xFFFFFFFF, 1245264);
F207::run(($l4 + 160) & 0xFFFFFFFF, $l1, $l23);
if (($addr = $l4 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 164) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F189::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF, $t258, $t259, $t260, $t261);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t262;
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t263;
if (($addr = $l4 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t264;
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t265;
do {
if (($addr = $l4 + 1720) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t266 = \ord($__bloodpdfEngineM[$addr]);
$t267 = ($t266 < 2);
if ($t267) { break 1; }
F178::run(($l4 + 1720) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1664) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
F189::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 1664) & 0xFFFFFFFF, $l28, $l5, $l9, $l8);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t268;
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t269;
if (($addr = $l4 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t270;
if (($addr = $l4 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t271;
do {
if (($addr = $l4 + 1664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t272 = \ord($__bloodpdfEngineM[$addr]);
$t273 = ($t272 < 2);
if ($t273) { break 1; }
F178::run(($l4 + 1664) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2536, $l12);
__storeI64($l4 + 2528, $l8);
__storeI32($l4 + 2524, $l5);
__storeI32($l4 + 2520, $l28);
F182::run(($l4 + 1608) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246080);
F189::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 1058526, 0, 6, 0);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t274;
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t275;
if (($addr = $l4 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t276;
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t277;
do {
if (($addr = $l4 + 1608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t278 = \ord($__bloodpdfEngineM[$addr]);
$t279 = ($t278 < 2);
if ($t279) { break 1; }
F178::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2512, $l35);
__storeI64($l4 + 2504, $l8);
__storeI32($l4 + 2500, $l5);
__storeI32($l4 + 2496, $l28);
F182::run(($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245816);
$t280 = F195::run(($l4 + 1552) & 0xFFFFFFFF, 6.0);
$l30 = $t280;
do {
if (($addr = $l4 + 1552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t281 = \ord($__bloodpdfEngineM[$addr]);
$t282 = ($t281 < 2);
if ($t282) { break 1; }
F178::run(($l4 + 1552) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1496) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1244568);
$t283 = F195::run(($l4 + 1496) & 0xFFFFFFFF, 0.0);
$l33 = $t283;
do {
if (($addr = $l4 + 1496) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t284 = \ord($__bloodpdfEngineM[$addr]);
$t285 = ($t284 < 2);
if ($t285) { break 1; }
F178::run(($l4 + 1496) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1440) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246968);
if (($addr = $l4 + 1448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t286 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 1440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t287 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t287;
$l5 = (($l28 === 1)) ? $t286 : 2;
do {
$t288 = ($l28 < 2);
if ($t288) { break 1; }
F178::run(($l4 + 1440) & 0xFFFFFFFF);
} while (false);
$l28 = $l5 & 255;
F182::run(($l4 + 1384) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1244856);
if (($addr = $l4 + 1384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t289 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t289;
$l29 = (int)(($l13 === 1));
if (($addr = $l4 + 1392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t290 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t290;
do {
$t291 = ($l13 < 2);
if ($t291) { break 1; }
F178::run(($l4 + 1384) & 0xFFFFFFFF);
} while (false);
$l28 = (int)(($l28 === 2));
$l13 = $l29 & $l36;
F182::run(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246848);
if (($addr = $l4 + 2448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t292 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 2440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t293 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t293;
$t294 = F195::run(($l4 + 2440) & 0xFFFFFFFF, (($l29 === 1)) ? (($t292 & 1) ? (0.5) : (0.0)) : (0.0));
$l32 = $t294;
do {
$t295 = ($l29 < 2);
if ($t295) { break 1; }
F178::run(($l4 + 2440) & 0xFFFFFFFF);
} while (false);
$l29 = $l28 | $l5;
$l8 = 0;
__storeI64($l4 + 2432, 0);
__storeI64($l4 + 2424, 0);
__storeI64($l4 + 2416, 0);
F182::run(($l4 + 2360) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1234632);
__storeI64($l4 + 2352, 0);
__storeI64($l4 + 2344, 0);
__storeI64($l4 + 2336, 0);
$l9 = 0;
do {
$l28 = $l13 ^ 1;
$t296 = (($l6 & $l28) !== 1);
if ($t296) { break 1; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t297 = ($l10 !== $l9);
if ($t297) { break 1; }
$l9 = 0;
break 3;
} while (false);
F193::run(($l4 + 1328) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF, $l9);
F217::run(($l4 + 1272) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1328) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t298 = \ord($__bloodpdfEngineM[$addr]);
$t299 = ($t298 < 2);
if ($t299) { break 1; }
F178::run(($l4 + 1328) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t300 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t300;
$t301 = ($l5 < 2);
if ($t301) { break 1; }
F178::run(($l4 + 1272) & 0xFFFFFFFF);
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t302 = $l5;
if ($t302) { continue 1; }
break;
}
} while (false);
$l28 = ($l6 & $l29) & $l28;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t303 = ($l10 === $l8);
if ($t303) { break 1; }
$l7 = __remu64(((\is_int($v64 = $l9 + $l8) ? $v64 : __add64($l9, $l8))), $l10);
F193::run(($l4 + 2280) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF, $l7);
F217::run(($l4 + 2224) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF);
if (($addr = $l4 + 2224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t304 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t304;
$t305 = $l5;
if ($t305) { break 2; }
do {
if (($addr = $l4 + 2280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t306 = \ord($__bloodpdfEngineM[$addr]);
$t307 = ($t306 < 2);
if ($t307) { break 1; }
F178::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
$t308 = ($l28 === 0);
if ($t308) { break 3; }
if (($addr = $l4 + 2336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t310;
F2235::run($l0, $t309, $l7, 0, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2544) & 0xFFFFFFFF, $l32);
$t311 = ($l7 === 0);
if ($t311) { break 3; }
__storeI64($l4 + 2344, 0);
break 3;
} while (false);
do {
if (($addr = $l4 + 2360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t312 = \ord($__bloodpdfEngineM[$addr]);
$t313 = ($t312 < 2);
if ($t313) { break 1; }
F178::run(($l4 + 2360) & 0xFFFFFFFF);
} while (false);
do {
$t314 = ($l35 < 1);
if ($t314) { break 1; }
F64::run(($l4 + 2496) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t315 = \ord($__bloodpdfEngineM[$addr]);
$t316 = ($t315 < 2);
if ($t316) { break 1; }
F178::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t317 = \ord($__bloodpdfEngineM[$addr]);
$t318 = ($t317 < 2);
if ($t318) { break 1; }
F178::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t319 = \ord($__bloodpdfEngineM[$addr]);
$t320 = ($t319 >= 2);
if ($t320) { break 5; }
break 6;
} while (false);
$t321 = F195::run(($l4 + 2224) & 0xFFFFFFFF, 0.0);
$l14 = $t321;
do {
$t322 = ($l5 === 1);
if ($t322) { break 1; }
F178::run(($l4 + 2224) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1245360);
$l14 = __fdiv((($l11) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
$l15 = (($l14 > (1.0))) ? (1.0) : $l14;
$l5 = (int)(($l14 < (0.0)));
$l16 = $l17 * (__u64tof($l7));
F210::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t323 = \ord($__bloodpdfEngineM[$addr]);
$t324 = ($t323 < 2);
if ($t324) { break 1; }
F178::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
$l14 = ($l5) ? (0.0) : $l15;
$l15 = $l19 + $l16;
__copy($__bloodpdfEngineM, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
do {
do {
do {
do {
do {
do {
$t325 = ($l6 === 0);
if ($t325) { break 1; }
$l2 = $l18 * $l14;
F2234::run(($l4 + 24) & 0xFFFFFFFF, $l21, $l20, $l2, $l15);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t326;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t327;
F182::run(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1245816);
$t328 = F195::run(($l4 + 1160) & 0xFFFFFFFF, $l30);
$l3 = $t328;
do {
if (($addr = $l4 + 1160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t329 = \ord($__bloodpdfEngineM[$addr]);
$t330 = ($t329 < 2);
if ($t330) { break 1; }
F178::run(($l4 + 1160) & 0xFFFFFFFF);
} while (false);
F211::run(($l4 + 2416) & 0xFFFFFFFF, $l16, $l14, $l3, ($l4 + 2496) & 0xFFFFFFFF, $l33, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t331 = \ord($__bloodpdfEngineM[$addr]);
$t332 = ($t331 < 2);
if ($t332) { break 1; }
F178::run(($l4 + 2168) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t333 = \ord($__bloodpdfEngineM[$addr]);
$t334 = ($t333 !== 4);
if ($t334) { break 2; }
$t335 = F184::run(($l4 + 2360) & 0xFFFFFFFF);
$t336 = !(($l7 ^ \PHP_INT_MIN) < ($t335 ^ \PHP_INT_MIN));
if ($t336) { break 3; }
F182::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1245816);
do {
if (($addr = $l4 + 2280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t337 = \ord($__bloodpdfEngineM[$addr]);
$t338 = ($t337 < 2);
if ($t338) { break 1; }
F178::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1104) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
$t339 = F195::run(($l4 + 1104) & 0xFFFFFFFF, $l30);
$l3 = $t339;
do {
if (($addr = $l4 + 1104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t340 = \ord($__bloodpdfEngineM[$addr]);
$t341 = ($t340 < 2);
if ($t341) { break 1; }
F178::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F193::run(($l4 + 1048) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, $l7);
F189::run($l4, ($l4 + 1048) & 0xFFFFFFFF, 1097352, 0, 0, 0);
$l3 = $l3 * (0.5);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t342;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t343;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t344;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t345;
do {
if (($addr = $l4 + 1048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t346 = \ord($__bloodpdfEngineM[$addr]);
$t347 = ($t346 < 2);
if ($t347) { break 1; }
F178::run(($l4 + 1048) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1040, $l7);
__storeI64($l4 + 1032, $l22);
__storeI32($l4 + 1028, $l5);
__storeI32($l4 + 1024, $l13);
F226::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, ($l4 + 1024) & 0xFFFFFFFF, $l21, $l20, $l15, $l2 - $l3, $l2 + $l3, ($l4 + 2880) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
if (($addr = $l4 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t349 = ($t348 < 1);
if ($t349) { break 4; }
F64::run(($l4 + 1024) & 0xFFFFFFFF);
break 4;
} while (false);
do {
if (($addr = $l4 + 2280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t350 = \ord($__bloodpdfEngineM[$addr]);
$t351 = ($t350 < 2);
if ($t351) { break 1; }
F178::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
$t352 = (((int)(($l14 > (0.0)))) === 0);
if ($t352) { break 4; }
F187::run($l0, 1234824);
$l14 = $l18 * $l14;
F220::run($l0, $l21, $l20, 0.0, $l14, $l15, $l17 + $l15, 1);
F187::run($l0, 1235208);
F207::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l7);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t353;
__storeI64($l4 + 1016, $l22);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1008, $t354);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1000, $t355);
F2231::run($l0, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 1000) & 0xFFFFFFFF);
do {
$t356 = ($l22 < 1);
if ($t356) { break 1; }
F64::run(($l4 + 1000) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t357 = \ord($__bloodpdfEngineM[$addr]);
$t358 = ($t357 < 2);
if ($t358) { break 1; }
F178::run(($l4 + 2168) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t359 = \ord($__bloodpdfEngineM[$addr]);
$t360 = ($t359 !== 4);
if ($t360) { break 5; }
$t361 = F184::run(($l4 + 2360) & 0xFFFFFFFF);
$t362 = !(($l7 ^ \PHP_INT_MIN) < ($t361 ^ \PHP_INT_MIN));
if ($t362) { break 5; }
F193::run(($l4 + 944) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, $l7);
F189::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 944) & 0xFFFFFFFF, 1097352, 0, 0, 0);
$l15 = $l34 + $l15;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t363;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t364;
if (($addr = $l4 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t365;
if (($addr = $l4 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t366;
do {
if (($addr = $l4 + 944) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t367 = \ord($__bloodpdfEngineM[$addr]);
$t368 = ($t367 < 2);
if ($t368) { break 1; }
F178::run(($l4 + 944) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 936, $l7);
__storeI64($l4 + 928, $l22);
__storeI32($l4 + 924, $l5);
__storeI32($l4 + 920, $l13);
F226::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, ($l4 + 920) & 0xFFFFFFFF, $l21, $l20, $l15, 0.0, $l14, ($l4 + 2880) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
if (($addr = $l4 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t370 = ($t369 < 1);
if ($t370) { break 5; }
F64::run(($l4 + 920) & 0xFFFFFFFF);
break 5;
} while (false);
if (($addr = $l4 + 2280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t371 = \ord($__bloodpdfEngineM[$addr]);
$t372 = ($t371 < 2);
if ($t372) { break 2; }
F178::run(($l4 + 2280) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l4 + 2280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t373 = \ord($__bloodpdfEngineM[$addr]);
$t374 = ($t373 < 2);
if ($t374) { break 1; }
F178::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
$t375 = F74::run(($l4 + 2336) & 0xFFFFFFFF, 16, 1394500163);
$l5 = $t375;
__storeF64($l5 + 8, $l14);
__storeF64($l5, $l16);
break 2;
} while (false);
if (($addr = $l4 + 2168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t376 = \ord($__bloodpdfEngineM[$addr]);
$t377 = ($t376 < 2);
if ($t377) { break 1; }
F178::run(($l4 + 2168) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t380 = __ltu64(16777216, ((\is_int($v64 = $t378 + $t379) ? $v64 : __add64($t378, $t379))));
if ($t380) { break 3; }
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 2360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t381 = \ord($__bloodpdfEngineM[$addr]);
$t382 = ($t381 < 2);
if ($t382) { break 1; }
F178::run(($l4 + 2360) & 0xFFFFFFFF);
} while (false);
do {
$t383 = ($l35 < 1);
if ($t383) { break 1; }
F64::run(($l4 + 2496) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t384 = \ord($__bloodpdfEngineM[$addr]);
$t385 = ($t384 < 2);
if ($t385) { break 1; }
F178::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2712) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t386 = \ord($__bloodpdfEngineM[$addr]);
$t387 = ($t386 < 2);
if ($t387) { break 1; }
F178::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2768) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t388 = \ord($__bloodpdfEngineM[$addr]);
$t389 = ($t388 < 2);
if ($t389) { break 2; }
} while (false);
F178::run(($l4 + 2768) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t390 = ($l6 === 0);
if ($t390) { break 1; }
$t391 = (($l29 & 1) === 0);
if ($t391) { break 2; }
$t392 = (((int)(($l9 === 0))) === 0);
if ($t392) { break 3; }
if (($addr = $l4 + 2336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t393;
if (($addr = $l4 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2235::run($l0, $l5, $t394, 1, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2544) & 0xFFFFFFFF, $l32);
do {
if (($addr = $l4 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t396 = ($t395 === 0);
if ($t396) { break 1; }
F85::run($l5);
} while (false);
do {
$t397 = ($l12 < 1);
if ($t397) { break 1; }
F64::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t398 = \ord($__bloodpdfEngineM[$addr]);
$t399 = ($t398 < 2);
if ($t399) { break 1; }
F178::run(($l4 + 2544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t400 = \ord($__bloodpdfEngineM[$addr]);
$t401 = ($t400 >= 2);
if ($t401) { break 4; }
break 5;
} while (false);
do {
if (($addr = $l4 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t403 = ($t402 === 0);
if ($t403) { break 1; }
$t404 = __loadI6432U($l4 + 2336);
F85::run($t404);
} while (false);
do {
$t405 = ($l12 < 1);
if ($t405) { break 1; }
F64::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t406 = \ord($__bloodpdfEngineM[$addr]);
$t407 = ($t406 < 2);
if ($t407) { break 1; }
F178::run(($l4 + 2544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t408 = \ord($__bloodpdfEngineM[$addr]);
$t409 = ($t408 >= 2);
if ($t409) { break 3; }
break 4;
} while (false);
do {
if (($addr = $l4 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t411 = ($t410 === 0);
if ($t411) { break 1; }
$t412 = __loadI6432U($l4 + 2336);
F85::run($t412);
} while (false);
do {
$t413 = ($l12 < 1);
if ($t413) { break 1; }
F64::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t414 = \ord($__bloodpdfEngineM[$addr]);
$t415 = ($t414 < 2);
if ($t415) { break 1; }
F178::run(($l4 + 2544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t416 = \ord($__bloodpdfEngineM[$addr]);
$t417 = ($t416 >= 2);
if ($t417) { break 2; }
break 3;
} while (false);
do {
if (($addr = $l4 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t419 = ($t418 === 0);
if ($t419) { break 1; }
$t420 = __loadI6432U($l4 + 2336);
F85::run($t420);
} while (false);
do {
$t421 = ($l12 < 1);
if ($t421) { break 1; }
F64::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t422 = \ord($__bloodpdfEngineM[$addr]);
$t423 = ($t422 < 2);
if ($t423) { break 1; }
F178::run(($l4 + 2544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t424 = \ord($__bloodpdfEngineM[$addr]);
$t425 = ($t424 < 2);
if ($t425) { break 2; }
} while (false);
F178::run(($l4 + 2600) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t426;
if (($addr = $l4 + 2424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t427;
F212::run($l0, (($l8 === 0)) ? 1298688 : $l5, $l8);
do {
if (($addr = $l4 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t429 = ($t428 === 0);
if ($t429) { break 1; }
F85::run($l5);
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t431 = (($t430 ^ \PHP_INT_MIN) < (16777217 ^ \PHP_INT_MIN));
if ($t431) { continue 1; }
break;
}
do {
if (($addr = $l4 + 2880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t432 = \ord($__bloodpdfEngineM[$addr]);
$t433 = ($t432 < 2);
if ($t433) { break 1; }
F178::run(($l4 + 2880) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 3016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t434 = \ord($__bloodpdfEngineM[$addr]);
$t435 = ($t434 < 2);
if ($t435) { break 1; }
F178::run(($l4 + 3016) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 3072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t436 = \ord($__bloodpdfEngineM[$addr]);
$t437 = ($t436 >= 2);
if ($t437) { break 2; }
break 3;
} while (false);
do {
if (($addr = $l4 + 3016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t438 = \ord($__bloodpdfEngineM[$addr]);
$t439 = ($t438 < 2);
if ($t439) { break 1; }
F178::run(($l4 + 3016) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 4200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t440 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 4192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t441 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t441;
$l6 = (($l5 === 1)) ? $t440 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
do {
$t442 = ($l5 < 2);
if ($t442) { break 1; }
F178::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
do {
$t443 = (($l6 & 1) === 0);
if ($t443) { break 1; }
F182::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247304);
F182::run(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246248);
if (($addr = $l4 + 4144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t444 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 4136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t445 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t445;
$l6 = (($l5 === 1)) ? $t444 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
do {
$t446 = ($l5 < 2);
if ($t446) { break 1; }
F178::run(($l4 + 4136) & 0xFFFFFFFF);
} while (false);
do {
do {
$t447 = $l6 & 1;
if ($t447) { break 1; }
if (($addr = $l4 + 4248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t448 = \ord($__bloodpdfEngineM[$addr]);
$t449 = ($t448 < 2);
if ($t449) { break 3; }
break 2;
} while (false);
do {
do {
do {
$t450 = $l27;
if ($t450) { break 1; }
$t451 = ($l24 <= (0.0));
if ($t451) { break 1; }
$l3 = $l25 + ($l24 * (0.01));
$t452 = F196::run(1.0, \ceil((__fdiv($l31, $l24))));
$l22 = __sat_u64($t452);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t453 = (($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t453) { break 3; }
do {
$l14 = $l26 + ($l24 * (__u64tof($l8)));
$t454 = (((int)(($l14 > $l3))) === 0);
if ($t454) { break 1; }
if (($addr = $l4 + 4248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t455 = \ord($__bloodpdfEngineM[$addr]);
$t456 = ($t455 >= 2);
if ($t456) { break 6; }
break 7;
} while (false);
F182::run(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245336);
if (($addr = $l4 + 4080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t457 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t457;
if (($addr = $l4 + 4088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t458 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ((int)(($l5 === 1))) & $t458;
do {
$t459 = ($l5 < 2);
if ($t459) { break 1; }
F178::run(($l4 + 4080) & 0xFFFFFFFF);
} while (false);
$l15 = __fdiv((($l6) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
F2234::run(($l4 + 328) & 0xFFFFFFFF, $l21, $l20, $l18 * ((($l15 < (0.0))) ? (0.0) : ((($l15 > (1.0))) ? (1.0) : $l15)), $l19);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t460;
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t461;
F182::run(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246320);
F208::run(($l4 + 304) & 0xFFFFFFFF, $l14);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t462;
__storeI64($l4 + 3768, $l9);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3760, $t463);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3752, $t464);
F223::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 4024) & 0xFFFFFFFF, 1244976, 1244976, ($l4 + 3752) & 0xFFFFFFFF, 1244976);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t465;
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t466;
if (($addr = $l4 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t467;
if (($addr = $l4 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t468;
do {
if (($addr = $l4 + 4024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t469 = \ord($__bloodpdfEngineM[$addr]);
$t470 = ($t469 < 2);
if ($t470) { break 1; }
F178::run(($l4 + 4024) & 0xFFFFFFFF);
} while (false);
do {
$t471 = ($l9 < 1);
if ($t471) { break 1; }
F64::run(($l4 + 3752) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3880, $l10);
__storeI64($l4 + 3872, $l7);
__storeI32($l4 + 3868, $l5);
__storeI32($l4 + 3864, $l6);
F182::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1245840);
$t472 = F195::run(($l4 + 3968) & 0xFFFFFFFF, 10.0);
$l14 = $t472;
do {
if (($addr = $l4 + 3968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t473 = \ord($__bloodpdfEngineM[$addr]);
$t474 = ($t473 < 2);
if ($t474) { break 1; }
F178::run(($l4 + 3968) & 0xFFFFFFFF);
} while (false);
$t475 = F225::run(($l4 + 3864) & 0xFFFFFFFF);
$l9 = $t475;
__storeI64($l4 + 3824, 0);
__storeI64($l4 + 3816, 9);
__storeI32($l4 + 3812, 0);
__storeI32($l4 + 3808, 1090359);
$l17 = (($l14 * (__u64tof($l9))) * (0.6)) + (4.0);
F208::run(($l4 + 256) & 0xFFFFFFFF, $l16 + ($l17 * (-0.5)));
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3712, $t476);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3704, $t477);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3696, $t478);
F191::run(($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t480 = ($t479 < 1);
if ($t480) { break 1; }
F64::run(($l4 + 3696) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3808) & 0xFFFFFFFF, 1090275, 5, 421802997);
F208::run(($l4 + 232) & 0xFFFFFFFF, $l15 + ($l14 * (-0.6)));
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3656, $t481);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3648, $t482);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3640, $t483);
F191::run(($l4 + 3640) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t485 = ($t484 < 1);
if ($t485) { break 1; }
F64::run(($l4 + 3640) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3808) & 0xFFFFFFFF, 1090698, 9, 421802997);
F208::run(($l4 + 208) & 0xFFFFFFFF, $l17);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3480, $t486);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3472, $t487);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3464, $t488);
F191::run(($l4 + 3464) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t490 = ($t489 < 1);
if ($t490) { break 1; }
F64::run(($l4 + 3464) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3808) & 0xFFFFFFFF, 1090385, 10, 421802997);
F208::run(($l4 + 184) & 0xFFFFFFFF, $l14 * (1.2));
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3424, $t491);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3416, $t492);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3408, $t493);
F191::run(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t495 = ($t494 < 1);
if ($t495) { break 1; }
F64::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3808) & 0xFFFFFFFF, 1068128, 37, 421802997);
F187::run($l0, ($l4 + 3808) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t497 = ($t496 < 1);
if ($t497) { break 1; }
F64::run(($l4 + 3808) & 0xFFFFFFFF);
} while (false);
F204::run($l0, ($l4 + 3864) & 0xFFFFFFFF, $l16, $l15, 1247160, ($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, $l14, 1247520);
do {
if (($addr = $l4 + 3880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t499 = ($t498 < 1);
if ($t499) { break 1; }
F64::run(($l4 + 3864) & 0xFFFFFFFF);
} while (false);
$t500 = ($l8 === -1);
if ($t500) { break 4; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 4248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t501 = \ord($__bloodpdfEngineM[$addr]);
$t502 = ($t501 >= 2);
if ($t502) { break 3; }
break 4;
} while (false);
if (($addr = $l4 + 4248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t503 = \ord($__bloodpdfEngineM[$addr]);
$t504 = ($t503 >= 2);
if ($t504) { break 2; }
break 3;
} while (false);
F45::run(210901498, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F178::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t505 = \ord($__bloodpdfEngineM[$addr]);
$t506 = ($t505 < 2);
if ($t506) { break 1; }
F178::run(($l4 + 2880) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 3072) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t507 = \ord($__bloodpdfEngineM[$addr]);
$t508 = ($t507 < 2);
if ($t508) { break 2; }
} while (false);
F178::run(($l4 + 3072) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4304) & 0xFFFFFFFF;
}
}
