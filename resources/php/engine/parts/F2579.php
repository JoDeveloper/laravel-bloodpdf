<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2579 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
$l3 = 0;
if ((((4096 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN)))) { goto B5; }
if ((!(($l0 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN)))) { goto B11; }
$l0 = 0;
goto B10;
B11:
if ((!(($l0 ^ \PHP_INT_MIN) < (57 ^ \PHP_INT_MIN)))) { goto B17; }
$l0 = 1;
goto B10;
B17:
$l1 = ((((($l0 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) >> (5 & 31)) & 127;
$l2 = (namespace\__loadI328U((($l1 + 1249988) & 0xFFFFFFFF)));
if (($l1)) { goto B9; }
$l0 = $l2;
B10:
$l0 = 32 << ($l0 & 63);
goto B8;
B9:
$l0 = (namespace\__loadI6416U((((($l2 << (1 & 31)) & 0xFFFFFFFF) + 1250116) & 0xFFFFFFFF)));
B8:
$l3 = (\is_int($v64 = $l0 + -8) ? $v64 : namespace\__add64($l0, -8));
if (((($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B4; }
$s0 = $l3;
return $s0;
B5:
$s0 = (((140737488355328 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN))) ? 281474976710655 : (1 << ((namespace\__sub64(64, (namespace\__clz64(((\is_int($v64 = $l0 + -1) ? $v64 : namespace\__add64($l0, -1))))))) & 63));
return $s0;
B4:
namespace\f45(941960023, 10);
namespace\__trap();
}
}
