<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2409 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
$l4 = 1;
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l0 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l2 !== $l3);
if ($t0) { break 1; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 4; }
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 4; }
$t3 = ($l1 === $l3);
if ($t3) { break 7; }
do {
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = $t4;
if ($t5) { break 1; }
__storeI32($l0, 1);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
} while (false);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
$t6 = ($l1 === $l3);
if ($t6) { break 4; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$t8 = ($l7 === 0);
if ($t8) { continue 1; }
break;
}
$l6 = $l4 & 1;
$l5 = 1;
$l4 = 0;
$t9 = $l6;
if ($t9) { continue 2; }
} while (false);
break;
}
return;
} while (false);
F48::run(686485517, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(686485517, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
