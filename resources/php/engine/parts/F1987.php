<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1987 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = ($l1 === 0);
if ($t1) { break 3; }
F670::run(($l3 + 56) & 0xFFFFFFFF, $l0);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 144, $t2);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 136, $t3);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 128, $t4);
F704::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 128) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
if (($addr = $l3 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
do {
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
$t10 = (($l6 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$t11 = F341::run($l0, 1228032);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
F344::run($l5, $l6, $l4);
break 5;
} while (false);
$l7 = __add64(((((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 1), -1);
$l8 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l7 === 0);
if ($t13) { break 2; }
$l9 = ($l8 + 24) & 0xFFFFFFFF;
do {
do {
$t14 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l10 = $t14;
$t15 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l10 < -6917529027641081856));
$t16 = ((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t15) !== 2);
if ($t16) { break 1; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI3216U((($l11) ? $l8 : $t17));
$t19 = ($t18 === 28265);
if ($t19) { break 2; }
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = $l9;
continue 2;
} while (false);
break;
}
do {
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (int)(($l7 < -6917529027641081856));
$l10 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $t21;
$t22 = ($l10 === 11);
if ($t22) { break 1; }
$l8 = 0;
$t23 = ($l10 !== 5);
if ($t23) { break 2; }
do {
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l7 < -6917529027641081856)) ? $l9 : $t24;
$t25 = F21::run($l9, 1060026, 5);
$t26 = $t25;
if ($t26) { break 1; }
F344::run($l5, $l6, $l4);
break 6;
} while (false);
$t27 = F21::run($l9, 1056705, 5);
$t28 = $t27;
if ($t28) { break 2; }
F344::run($l5, $l6, $l4);
$l8 = 3;
break 8;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t30 = F21::run(($l8) ? $l9 : $t29, 1053998, 11);
$l8 = (int)(($t30 === 0));
} while (false);
F344::run($l5, $l6, $l4);
break 6;
} while (false);
F344::run($l5, $l6, $l4);
} while (false);
$l7 = (\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2));
$l10 = __add64((((($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? 0 : $l7), 1);
$l8 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$t31 = ($l10 === 0);
if ($t31) { break 4; }
F65::run(($l3 + 32) & 0xFFFFFFFF, $l8);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t32;
__storeI64($l3 + 120, $l2);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 112, $t33);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 104, $t34);
F670::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t35;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t36;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t37;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t38;
do {
$t39 = ($l2 < 1);
if ($t39) { break 1; }
F64::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 168, $l7);
__storeI64($l3 + 160, $l1);
__storeI32($l3 + 156, $l9);
__storeI32($l3 + 152, $l11);
do {
$t40 = F66::run(($l3 + 152) & 0xFFFFFFFF, 1227864);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
$l8 = 2;
$t42 = ($l7 < 1);
if ($t42) { break 6; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t43 = F66::run(($l3 + 152) & 0xFFFFFFFF, 1227936);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
$l8 = 2;
$t45 = ($l7 < 1);
if ($t45) { break 6; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t46 = F66::run(($l3 + 152) & 0xFFFFFFFF, 1227816);
$t47 = (($t46 & 1) === 0);
if ($t47) { break 1; }
$l8 = 2;
$t48 = ($l7 < 1);
if ($t48) { break 6; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t49 = F66::run(($l3 + 152) & 0xFFFFFFFF, 1227912);
$t50 = (($t49 & 1) === 0);
if ($t50) { break 1; }
$l8 = 2;
$t51 = ($l7 < 1);
if ($t51) { break 6; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
break 6;
} while (false);
$t52 = F66::run(($l3 + 152) & 0xFFFFFFFF, 1227960);
$l9 = $t52;
do {
$t53 = ($l7 < 1);
if ($t53) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$t54 = (($l9 & 1) === 0);
if ($t54) { continue 1; }
break;
}
} while (false);
$l8 = 2;
break 3;
} while (false);
F48::run(1224820938, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
return $l8;
}
}
