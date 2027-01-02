<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F807 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l2 = (namespace\__loadI64($l1 + 40));
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l4 = ((namespace\__mul32((($l2 & 0xFFFFFFFF)), 112)) + 4294967268) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 1))) { goto B10; }
$s0 = 0;
return $s0;
B10:
$t2 = namespace\__loadI64($l0 + 1592);
$l5 = (namespace\__loadI32((((namespace\__loadI32($l1 + 32)) + $l4) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = ($l4 + 4294967184) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) === 2))) { continue 1; }
break;
}
$s0 = $l3;
return $s0;
B7:
namespace\f48(1600813224, 12);
namespace\__trap();
}
}
