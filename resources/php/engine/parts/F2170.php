<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2170 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l2) ? $l0 : $t2;
$l1 = 0;
$l2 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l0 = ($l4 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l3 !== $l1);
if ($t3) { break 1; }
$l1 = $l3;
break 4;
} while (false);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
do {
do {
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t4;
$t5 = ($l5 + 4294967256) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 3; }
} while (false);
$l0 = ($l2 + 1) & 0xFFFFFFFF;
$t6 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < ($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2));
if ($t6) { break 6; }
$l2 = $l0;
continue 4;
} while (false);
$l2 = ($l2 - ((int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > __s32(0))))) & 0xFFFFFFFF;
continue 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t7 = ($l5 !== 44);
if ($t7) { continue 1; }
$t8 = $l2;
if ($t8) { continue 1; }
break;
}
break;
}
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
} while (false);
$s0 = (int)((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
return $s0;
} while (false);
F45::run(1772133022, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
