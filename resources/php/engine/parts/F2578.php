<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2578 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = __loadI64(0 + 1297440);
$l1 = $t0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = (($l1 ^ \PHP_INT_MIN) < (-2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$t2 = __loadI64(0 + 1297440);
$l3 = $t2;
__storeI64(0 + 1297440, (($l3 === $l1)) ? $l2 : $l3);
do {
$t3 = ($l3 !== $l1);
if ($t3) { break 1; }
__storeI64((((($l0 & 0xFFFFFFFF)) + 376) & 0xFFFFFFFF), $l2);
$s0 = $l2;
return $s0;
} while (false);
$l1 = $l3;
continue 1;
}
return $s0;
}
}
