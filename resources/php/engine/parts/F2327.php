<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2327 {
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
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadI6416U($l1 + 100);
$l7 = $t0;
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$l8 = ($l0 + 568) & 0xFFFFFFFF;
$l9 = ($l0 + 632) & 0xFFFFFFFF;
$l10 = ($l0 + 2808) & 0xFFFFFFFF;
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
$l12 = ($l6 + 320) & 0xFFFFFFFF;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t2;
$t3 = __loadI6432U($l1 + 96);
$l14 = $t3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === 0);
if ($t4) { break 2; }
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = !(($l14 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
F1158::run(($l6 + 968) & 0xFFFFFFFF, $l11, $l14);
if (($addr = $l6 + 998) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F141::run(($l6 + 948) & 0xFFFFFFFF, $l11, $t7);
if (($addr = $l6 + 956) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t8;
do {
do {
do {
do {
do {
if (($addr = $l6 + 960) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$t11 = ($l1 < 14);
if ($t11) { break 1; }
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = !__ltu64((((\is_int($v64 = $l1 + 4294967282) ? $v64 : __add64($l1, 4294967282))) & 4294967295), $t12);
if ($t13) { break 1; }
if (($addr = $l6 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = F1590::run($t14);
$l15 = $t15;
$t16 = __loadF32($l6 + 976);
$l16 = $t16;
break 2;
} while (false);
$t17 = __loadF32($l6 + 976);
$l16 = $t17;
if (($addr = $l6 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t18;
$t19 = ($l1 > 13);
if ($t19) { break 1; }
$t20 = F1378::run($l5, $l16, $l15, $l16, $l15);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 3; }
break 2;
} while (false);
$t22 = __loadF32($l6 + 948);
$l17 = $t22;
$t23 = __loadF32($l6 + 980);
$t24 = F1377::run($l5, $l16 - $l17, $l13, ($l16 + $t23) + $l17, $l13);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 2; }
} while (false);
$t26 = F2073::run($l4, $l1);
$t27 = $t26 & 1;
if ($t27) { break 1; }
do {
if (($addr = $l0 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t28;
$t29 = ($l18 === 0);
if ($t29) { break 1; }
if (($addr = $l0 + 2880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t30;
do {
if (($addr = $l0 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l6 + 1016, 0);
__storeI64($l6 + 1008, $l18);
__storeI32($l6 + 1004, 0);
__storeI32($l6 + 1000, $l1);
F757::run(($l6 + 1000) & 0xFFFFFFFF, $l18, $l18, 2388262963);
if (($addr = $l6 + 1000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t33;
if (($addr = $l6 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t34;
if (($addr = $l6 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2896, $t35);
__storeI64($l0 + 2888, $l18);
__storeI32($l0 + 2884, 0);
__storeI32($l0 + 2880, $l1);
} while (false);
if (($addr = $l0 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t37 = F2224::run($l1, $l9, $l8, $t36, $l11, $l14, $l3, $l15);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 2; }
break 3;
} while (false);
if (($addr = $l0 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t40 = F2224::run($l0, $l9, $l8, $t39, $l11, $l14, $l3, $l15);
$t41 = $t40 & 1;
if ($t41) { break 2; }
} while (false);
F1218::run(($l6 + 632) & 0xFFFFFFFF, $l11, $l14);
__storeF64($l6 + 856, $l15);
F1376::run(($l6 + 312) & 0xFFFFFFFF, ($l6 + 632) & 0xFFFFFFFF, $l5, $l4);
if (($addr = $l6 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
__copy($__bloodpdfEngineM, $l6, $l12, 312);
F1592::run($l4, $l6);
F1408::run($l10, $l6);
F2328::run($l0, $l2, $l3);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 1024) & 0xFFFFFFFF;
}
}
