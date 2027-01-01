<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F515 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l3 >= 256);
if ($t0) { break 1; }
do {
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = (((int)((($t3 + $t4) >= $l2))) === 0);
if ($t5) { break 1; }
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
$t8 = !(($l4 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
$l5 = 1;
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t9 + ((($l4 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 > (0.0));
if ($t11) { break 4; }
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 > (0.0));
if ($t13) { break 4; }
} while (false);
$l4 = ($l3 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t14 + 1) ? $v64 : __add64($t14, 1));
$l3 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t15 = ($l6 === 0);
if ($t15) { break 3; }
$l5 = 1;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t17 = F515::run(($t16 + $l3) & 0xFFFFFFFF, $l1, $l2, $l4);
$t18 = $t17 & 1;
if ($t18) { break 4; }
continue 1;
}
} while (false);
F48::run(1020181338, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
return $l5;
}
}
