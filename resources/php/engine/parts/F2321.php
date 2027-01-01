<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2321 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l9 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l10 = ($l9 + 72) & 0xFFFFFFFF;
$l11 = ($l9 + 48) & 0xFFFFFFFF;
$l12 = ($l9 + 24) & 0xFFFFFFFF;
$l13 = ((($l9 + 104) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
__storeI64($l9 + 168, 0);
__storeI64($l9 + 160, 0);
__storeI64($l9 + 152, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l6 !== 0);
if ($t2) { break 1; }
$l14 = ($l0 + 16) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t3;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l14 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l13;
$t4 = ($l1 === $l6);
if ($t4) { break 5; }
$l13 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t5;
$t6 = __loadI64((($l5 + 4294967288) & 0xFFFFFFFF));
$t7 = (((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t6) === 0);
if ($t7) { continue 1; }
break;
}
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
__storeI64($l9 + 16, $l15);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t9);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t10);
do {
do {
$t11 = ($l15 > 0);
if ($t11) { break 1; }
$t12 = ($l15 !== -5764607523034234880);
if ($t12) { break 2; }
} while (false);
F73::run($l9);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t13);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t14);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t15);
F680::run($l12);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t16);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t17);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t18);
do {
do {
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t19;
$t20 = ($l15 > 0);
if ($t20) { break 1; }
$t21 = ($l15 !== -5764607523034234880);
if ($t21) { break 2; }
} while (false);
F73::run($l11);
} while (false);
if (($addr = $l9 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t22);
if (($addr = $l9 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t23);
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t24);
F681::run($l10);
__storeI32($l9 + 100, $l3);
__storeI32($l9 + 96, $l0);
$t25 = F74::run($l7, 104, 2197549717);
__copy($__bloodpdfEngineM, $t25, $l9, 104);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t26 = ($l0 === 0);
if ($t26) { break 6; }
__storeI32($l8, $l0);
continue 1;
}
} while (false);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
__storeI64($l9 + 120, $l15);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 112, $t28);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 104, $t29);
do {
do {
$t30 = ($l15 > 0);
if ($t30) { break 1; }
$t31 = ($l15 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F73::run(($l9 + 104) & 0xFFFFFFFF);
} while (false);
$t32 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
__storeI64($l13 + 16, $t32);
$t33 = __loadI64((($l5 + 32) & 0xFFFFFFFF));
__storeI64($l13 + 8, $t33);
$t34 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
__storeI64($l13, $t34);
do {
do {
if (($addr = $l9 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t35;
$t36 = ($l15 > 0);
if ($t36) { break 1; }
$t37 = ($l15 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run($l13);
} while (false);
$t38 = F74::run(($l9 + 152) & 0xFFFFFFFF, 48, 2197549717);
__copy($__bloodpdfEngineM, $t38, ($l9 + 104) & 0xFFFFFFFF, 48);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l5 = ($l5 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F323::run($t39, $t40, $t41);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 176) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1098774858, 49);
throw new \RuntimeException('wasm trap: unreachable');
}
}
