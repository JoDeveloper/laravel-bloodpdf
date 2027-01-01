<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1351 {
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
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t1;
$t2 = ($l7 !== 0);
if ($t2) { break 1; }
$l8 = 0;
$l9 = 1097352;
$l7 = 0;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t3 = $l2 & 255;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 2; } elseif ($t3 === 4) { break 3; } else { break 2; }
} while (false);
$l10 = 0;
$l5 = $l7;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l6 < -6917529027641081856)) ? $l1 : $t4;
$l9 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l5 === 0);
if ($t5) { break 2; }
do {
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l2 = ($t6 + 4294967287) & 0xFFFFFFFF;
$t7 = ($l2 <= 23);
if ($t7) { break 1; }
$l10 = 0;
break 2;
} while (false);
do {
$t8 = ($l2 === 23);
if ($t8) { break 1; }
$l10 = 0;
$t9 = ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 27) === 0);
if ($t9) { break 2; }
break 10;
} while (false);
$l2 = $l10 & 1;
$l10 = 1;
$t10 = $l2;
if ($t10) { break 9; }
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
__storeI64($l4 + 88, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t12);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t13);
do {
do {
$t14 = ($l7 > 0);
if ($t14) { break 1; }
$t15 = ($l7 !== -5764607523034234880);
if ($t15) { break 2; }
} while (false);
F73::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
} while (false);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
if (($addr = $l4 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t18;
if (($addr = $l4 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
break 7;
} while (false);
$l5 = $l7;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = (($l6 < -6917529027641081856)) ? $l1 : $t20;
$l8 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l5 === 0);
if ($t21) { break 2; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t22;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t23 = (($l9 & 251) !== 9);
if ($t23) { continue 1; }
break;
}
F97::run(($l4 + 144) & 0xFFFFFFFF, $l7);
$l8 = (1 << (($l2 & 255) & 31)) & 0xFFFFFFFF;
$t24 = $l8 & 44;
if ($t24) { break 2; }
$t25 = (($l8 & 3) === 0);
if ($t25) { break 4; }
break 5;
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t26;
__storeI64($l4 + 64, $l7);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t27);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 48, $t28);
do {
do {
$t29 = ($l7 > 0);
if ($t29) { break 1; }
$t30 = ($l7 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F73::run(($l4 + 48) & 0xFFFFFFFF);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t31;
} while (false);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
if (($addr = $l4 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t33;
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t34;
break 7;
} while (false);
$l11 = 0;
$l5 = 0;
do {
$t35 = ($l3 <= (0.0));
if ($t35) { break 1; }
$t36 = F1251::run($l3);
$l5 = __sat_u64($t36);
} while (false);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, $l7);
__storeI32($l4 + 120, $l10);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t37 = F719::run(($l4 + 120) & 0xFFFFFFFF);
$l9 = $t37;
$t38 = ($l9 + 4294967287) & 0xFFFFFFFF;
if ($t38 === 0) { break 3; } elseif ($t38 === 1) { break 2; } elseif ($t38 === 2) { break 6; } elseif ($t38 === 3) { break 6; } elseif ($t38 === 4) { break 1; } else { break 4; }
} while (false);
F99::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l8 = 1;
$l11 = 0;
continue 6;
} while (false);
$l9 = $l8 & 1;
$l8 = 0;
$t39 = $l9;
if ($t39) { continue 5; }
F99::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l8 = 0;
$l11 = 0;
continue 5;
} while (false);
$l8 = 0;
$t40 = ($l5 === 0);
if ($t40) { continue 4; }
$l6 = __sub64($l5, (__remu64($l11, $l5)));
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t41) { break 2; }
F99::run(($l4 + 144) & 0xFFFFFFFF, 32);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 1;
}
} while (false);
$l7 = (\is_int($v64 = $l11 + $l6) ? $v64 : __add64($l11, $l6));
$t42 = (($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t42) { break 2; }
$l8 = 0;
$l11 = $l7;
continue 4;
} while (false);
$t43 = ($l9 !== 1114112);
if ($t43) { break 2; }
break 6;
} while (false);
F45::run(823519814, 245);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1030::run(($l4 + 144) & 0xFFFFFFFF, $l9);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t44 = ($l11 === 0);
if ($t44) { break 5; }
$l8 = 0;
continue 1;
}
} while (false);
F97::run(($l4 + 144) & 0xFFFFFFFF, $l7);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = (($l6 < -6917529027641081856)) ? $l1 : $t45;
} while (false);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 104, $l7);
__storeI32($l4 + 96, $l10);
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t46 = F719::run(($l4 + 96) & 0xFFFFFFFF);
$l2 = $t46;
$t47 = ($l2 + 4294967287) & 0xFFFFFFFF;
if ($t47 === 0) { break 5; } elseif ($t47 === 1) { break 4; } elseif ($t47 === 2) { break 2; } elseif ($t47 === 3) { break 5; } elseif ($t47 === 4) { break 3; } else { break 1; }
} while (false);
$t48 = ($l2 === 32);
if ($t48) { break 4; }
$t49 = ($l2 === 1114112);
if ($t49) { break 7; }
} while (false);
F1030::run(($l4 + 144) & 0xFFFFFFFF, $l2);
$l9 = 0;
continue 5;
} while (false);
F99::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l9 = 1;
$l8 = 1;
continue 3;
} while (false);
$l8 = 1;
$l2 = $l9 & 1;
$l9 = 0;
$t50 = $l2;
if ($t50) { continue 2; }
F99::run(($l4 + 144) & 0xFFFFFFFF, 10);
$l9 = 0;
continue 2;
} while (false);
$l2 = $l8 & 1;
$l9 = 0;
$l8 = 1;
$t51 = $l2;
if ($t51) { continue 1; }
F99::run(($l4 + 144) & 0xFFFFFFFF, 32);
$l9 = 0;
$l8 = 1;
continue 1;
}
break;
}
} while (false);
F264::run($l4, ($l4 + 144) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t52;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t53;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t54;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t55;
break 3;
} while (false);
F45::run(823519814, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F97::run(($l4 + 168) & 0xFFFFFFFF, $l7);
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t56 = ($l7 === 0);
if ($t56) { break 2; }
$l9 = 0;
do {
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t57;
$l10 = ($l2 + 4294967287) & 0xFFFFFFFF;
$t58 = ($l10 > 23);
if ($t58) { break 1; }
$t59 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t59) { break 1; }
$l9 = 1;
$l2 = 32;
$t60 = $l1 & 1;
if ($t60) { break 2; }
} while (false);
F99::run(($l4 + 168) & 0xFFFFFFFF, $l2);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l1 = $l9;
continue 1;
}
} while (false);
F264::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t61;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t62;
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t63;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t64;
} while (false);
__storeI32($l0, $l9);
__storeI32($l0 + 4, $l8);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}
