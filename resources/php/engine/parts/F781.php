<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F781 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l2 = (namespace\__loadI64($l1 + 40));
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l4 = ((namespace\__mul32((($l2 & 0xFFFFFFFF)), 104)) + 4294967276) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 1))) { goto B10; }
$s0 = 0;
return $s0;
B10:
$t2 = namespace\__loadI64($l0 + 1568);
$l5 = (namespace\__loadI32((((namespace\__loadI32($l1 + 32)) + $l4) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = ($l4 + 4294967192) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) === 2))) { continue 1; }
break;
}
$s0 = $l3;
return $s0;
B7:
namespace\f48(1600813224, 12);
namespace\__trap();
}
}
