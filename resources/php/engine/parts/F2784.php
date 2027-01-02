<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2784 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if (($l2)) { goto B6; }
if (($l3)) { goto B9; }
$l1 = 0;
goto B5;
B9:
namespace\__storeI32($l0, 1);
$s0 = 1;
return $s0;
B6:
$l4 = $l2;
$l5 = $l3;
$l6 = 0;
$l2 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l6))) { goto B25; }
if ((($l6 === 40))) { goto B24; }
$t4 = namespace\__loadI6432U($l2);
$l5 = namespace\__add64(((\is_int($v64 = $t4 * $l4) ? $v64 : namespace\__mul64($t4, $l4))), $l5);
namespace\__storeI6432($l2, $l5);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = (($l5 >> 32) & 4294967295);
continue 1;
}
B25:
if ((($l5 === 0))) { goto B5; }
if ((!(($l1 ^ \PHP_INT_MIN) < (40 ^ \PHP_INT_MIN)))) { goto B23; }
namespace\__storeI6432((($l0 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
$s0 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
return $s0;
B24:
namespace\f48(1784194324, 31);
namespace\__trap();
B23:
namespace\f48(1784194324, 56);
namespace\__trap();
B5:
return $l1;
}
}
