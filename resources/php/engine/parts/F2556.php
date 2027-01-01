<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2556 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ((16 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = F15::run((((2147483647 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 4294967295 : (($l0 & 0xFFFFFFFF)));
$l1 = $t1;
break 2;
} while (false);
__storeI64($l2 + 8, 0);
$t2 = F17::run(($l2 + 8) & 0xFFFFFFFF, (((2147483647 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? 4294967295 : (($l1 & 0xFFFFFFFF)), (((2147483647 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 4294967295 : (($l0 & 0xFFFFFFFF)));
$l3 = $t2;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l3) ? 0 : $t3;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
