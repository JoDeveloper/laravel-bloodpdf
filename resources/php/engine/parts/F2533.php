<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2533 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if (($addr = $l0 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
do {
do {
do {
do {
do {
do {
$t1 = (($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l1 = 0;
$l3 = 0;
break 2;
} while (false);
$l5 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
F2550::run($l0, $l5);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l6 < -6917529027641081856));
$l6 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t3;
$t4 = (($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l7) ? $l1 : $t5;
$l1 = ($l7 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI328S($l1);
$t7 = (($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6) <= __s32(4294967231));
if ($t7) { break 3; }
do {
$t8 = ($l3 === $l6);
if ($t8) { break 1; }
$t9 = __loadI328S((($l7 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = (($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) <= __s32(4294967231));
if ($t10) { break 5; }
} while (false);
F98::run(($l0 + 368) & 0xFFFFFFFF, $l1, $l5);
if (($addr = $l0 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t11;
$l3 = (\is_int($v64 = $l2 - $l4) ? $v64 : __sub64($l2, $l4));
$l1 = (int)((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
} while (false);
$t12 = $l1 & 1;
if ($t12) { break 4; }
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = F2538::run($l0, 3, 0, (int)(($t13 !== 0)), ($l4 & 0xFFFFFFFF), ($l3 & 0xFFFFFFFF));
return;
} while (false);
F48::run(304055153, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(304055153, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(304055153, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(304055153, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
