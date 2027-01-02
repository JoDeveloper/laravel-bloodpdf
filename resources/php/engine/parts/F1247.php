<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1247 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F155::run(($l2 + 16) & 0xFFFFFFFF, $l0, $l1);
$t0 = namespace\__loadI64($l2 + 24);
$l3 = (\is_int($v64 = $l1 + $t0) ? $v64 : namespace\__add64($l1, $t0));
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B10; }
$l1 = (namespace\__loadI64($l0 + 16));
$t3 = namespace\__loadI64($l0 + 8);
$l4 = (($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l3;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B19; }
F155::run($l2, $l0, $l1);
$l5 = (namespace\__loadI32($l2));
$l6 = (F75::run($l5));
if (((($l5 & 4294967280) === 65024))) { goto B30; }
if (($l6 & 1)) { goto B30; }
if (((($l5 & 4294967294) !== 8204))) { goto B19; }
B30:
$t10 = namespace\__loadI64($l2 + 8);
$l3 = (\is_int($v64 = $l1 + $t10) ? $v64 : namespace\__add64($l1, $t10));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f45(478307772, 45);
namespace\__trap();
B19:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
B10:
namespace\f45(478307772, 5);
namespace\__trap();
}
}
