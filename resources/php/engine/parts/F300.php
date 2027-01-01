<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F300 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l1 < -6917529027641081856));
$l1 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l2) ? $l0 : $t2;
$l3 = -3750763034362895579;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t4 = __loadI648U($l0);
$l3 = __mul64(($l3 ^ $t4), 1099511628211);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l3;
}
}
