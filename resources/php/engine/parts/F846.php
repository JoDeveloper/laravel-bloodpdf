<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F846 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = ((($l4 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN))) ? $l4 : 32;
$l4 = $l4 ^ $l0;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l3) ? $l1 : $t2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = (\is_int($v64 = $l4 * 1099511628211) ? $v64 : __mul64($l4, 1099511628211));
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t4 = __loadI648U($l1);
$l4 = $l4 ^ $t4;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l4;
}
}
