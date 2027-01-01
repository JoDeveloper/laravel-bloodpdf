<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F826 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l2 >= 256);
if ($t0) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t4 + $l2) & 0xFFFFFFFF;
$t5 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = !(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = __loadI328U((((($t7 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t9 = (($t8 & 6) === 2);
if ($t9) { break 1; }
$l6 = 1;
$t10 = __loadI328U((($l5 + 102) & 0xFFFFFFFF));
$t11 = ($t10 === 6);
if ($t11) { break 5; }
$t12 = F826::run($l5, $l1, $l3);
$t13 = $t12 & 1;
if ($t13) { break 5; }
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1839466551, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
} while (false);
return $l6;
}
}
