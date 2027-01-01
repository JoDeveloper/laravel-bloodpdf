<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2509 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
if (($addr = $l0 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = __loadF64((($l0 + (($t0) ? 24 : 16)) & 0xFFFFFFFF));
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
if (($addr = $l0 + 67) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
return __fdiv($t1, (__u64tof((__sub64($l1, ((((int)(((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) & ($t3 ^ 1))))))));
}
}
