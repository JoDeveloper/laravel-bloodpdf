<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1371 {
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
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
do {
do {
do {
$t2 = ($l1 > 13);
if ($t2) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l5) ? $l2 : $t3;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t4) { break 3; }
do {
$t5 = __loadI328U((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = ($t5 > 126);
if ($t6) { break 1; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
F119::run($l3, $l2, $l4);
$l8 = 0;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
$t9 = F2323::run($l2, $l5, $l4);
$t10 = $t9 & 1;
if ($t10) { break 4; }
$t11 = ($l5 < 32);
if ($t11) { continue 1; }
$t12 = F82::run($l5);
$t13 = $t12 & 1;
if ($t13) { continue 1; }
$t14 = F1297::run($l0, $l1, $l5);
$t15 = $t14 & 1;
if ($t15) { continue 1; }
break 4;
}
} while (false);
do {
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t17 = !(($l5 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l4 < -6917529027641081856)) ? $l2 : $t18;
$l4 = 0;
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t19 + ((($l5 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ($l1 + 384) & 0xFFFFFFFF;
$l9 = ($l1 + 376) & 0xFFFFFFFF;
$t20 = __loadI328U((($l1 + 783) & 0xFFFFFFFF));
$l10 = $t20 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t21) { break 4; }
do {
do {
do {
do {
$t22 = __loadI328S((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t22;
$t23 = (($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < __s32(0));
if ($t23) { break 1; }
$t24 = ($l5 <= 31);
if ($t24) { break 3; }
$t25 = ($l5 === 127);
if ($t25) { break 2; }
$t26 = $l10;
if ($t26) { break 3; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = !__ltu64(($l5 & 255), $t27);
if ($t28) { break 4; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t30 = __loadI3216U((($t29 + ((($l5 & 255) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t31 = ($t30 === 0);
if ($t31) { break 7; }
break 3;
} while (false);
F119::run(($l3 + 16) & 0xFFFFFFFF, $l2, $l4);
$l8 = 0;
if (($addr = $l3 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t32;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t33;
$t34 = F2323::run($l2, $l5, $l4);
$t35 = $t34 & 1;
if ($t35) { break 8; }
$t36 = F82::run($l5);
$t37 = $t36 & 1;
if ($t37) { continue 4; }
$t38 = F79::run($l1, $l5);
$t39 = (($t38 & 65535) === 0);
if ($t39) { break 8; }
continue 4;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = (($t40 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN));
if ($t41) { break 4; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t43 = __loadI3216U((($t42 + 254) & 0xFFFFFFFF));
$t44 = ($t43 === 0);
if ($t44) { break 5; }
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
break;
}
F48::run(1951087051, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1951087051, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
break 2;
} while (false);
$l8 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l8;
}
}
