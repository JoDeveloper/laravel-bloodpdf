<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2698 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l2 = (\is_int($v64 = $l2 + -8) ? $v64 : __add64($l2, -8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = (\is_int($v64 = $l2 + 8) ? $v64 : __add64($l2, 8));
$l4 = $l1;
$l1 = __rotl64((__mul64($l4, -4078282918271054303)), 56);
$t0 = (($l1 ^ \PHP_INT_MIN) < (184467440738 ^ \PHP_INT_MIN));
if ($t0) { continue 1; }
break;
}
F2697::run($l3, $l4, $l2);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t2);
__storeI64($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
