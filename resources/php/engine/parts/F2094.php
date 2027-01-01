<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2094 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
$t0 = ($l1 > 32);
if ($t0) { break 1; }
$l2 = ($l1 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l4 !== $l3);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t3 + (((($l4 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ($l1 + 104) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$l4 = 0;
$l8 = ($l1 + 96) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = ($l4 !== $l7);
if ($t5) { break 1; }
$l4 = $l5;
continue 3;
} while (false);
do {
do {
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = !(($l4 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l9 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
do {
do {
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t8 + (__mul32((($l4 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t9;
$t10 = ($l1 + 4294967274) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 1; } elseif ($t10 === 3) { break 7; } else { break 2; }
} while (false);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $t11 + 1) ? $v64 : __add64($t11, 1));
$l1 = 4294967216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l1 + 80) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t12 = ($l4 === 0);
if ($t12) { break 4; }
$l11 = 1;
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = F2094::run(($t13 + $l1) & 0xFFFFFFFF, $l2);
$t15 = $t14 & 1;
if ($t15) { break 8; }
continue 1;
}
} while (false);
$l4 = $l9;
$t16 = ((($l1 + 4294967290) & 0xFFFFFFFF) >= 2);
if ($t16) { continue 3; }
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $t17 + 1) ? $v64 : __add64($t17, 1));
$l1 = 4294967216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l1 + 80) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t18 = ($l4 === 0);
if ($t18) { break 3; }
$l11 = 1;
if (($addr = $l10 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t20 = F2094::run(($t19 + $l1) & 0xFFFFFFFF, $l2);
$t21 = $t20 & 1;
if ($t21) { break 7; }
continue 1;
}
} while (false);
F48::run(1040800566, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l9;
continue 1;
}
break;
}
} while (false);
$l11 = 1;
} while (false);
return $l11;
}
}
