<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2211 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
$t0 = ($l2 > 128);
if ($t0) { break 1; }
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
do {
do {
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l1 = ($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 5; }
} while (false);
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
$t7 = ($l1 === 4294967295);
if ($t7) { break 5; }
$t8 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
do {
do {
$l2 = ($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = F1897::run($l0, $l1);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 2; }
} while (false);
F2211::run($l0, $l1, $l6, $l3);
} while (false);
$l1 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
$t14 = $l2;
if ($t14) { break 2; }
break 3;
} while (false);
F48::run(997170436, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l2;
if (($addr = $l1 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t15;
$l8 = (\is_int($v64 = $l7 + $l1) ? $v64 : __add64($l7, $l1));
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l4 < -6917529027641081856));
$l4 = ($l2) ? (((($l4 >> 56) & 255)) & 31) : $t17;
$t18 = (($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l2) ? (($l0 + 192) & 0xFFFFFFFF) : $t19;
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t20 = __loadI328S($l1);
$t21 = (($t20 >= 0x80000000 ? $t20 - 0x100000000 : $t20) <= __s32(4294967231));
if ($t21) { break 2; }
do {
$t22 = ($l8 === $l4);
if ($t22) { break 1; }
$t23 = __loadI328S((($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t24 = (($t23 >= 0x80000000 ? $t23 - 0x100000000 : $t23) <= __s32(4294967231));
if ($t24) { break 4; }
} while (false);
F98::run($l3, $l1, $l7);
return;
} while (false);
return;
} while (false);
F52::run(997170436, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(997170436, 50);
throw new \RuntimeException('wasm trap: unreachable');
}
}
