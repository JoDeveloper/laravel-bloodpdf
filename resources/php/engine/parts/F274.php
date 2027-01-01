<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F274 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = namespace\__divu64($l1, 3);
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B14; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B17; }
$l4 = ((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l1;
$l5 = ((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l6 = (0 - $l5) & 0xFFFFFFFF;
$l7 = $l0;
$l2 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l4))) { goto B27; }
$l8 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l9 = (namespace\__loadI64((($l0 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l10 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B36; }
$l11 = (namespace\__loadI64($l10));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B36; }
$l2 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
namespace\__storeI64((($l10 + $l5) & 0xFFFFFFFF), $l11);
$l10 = ($l10 + $l6) & 0xFFFFFFFF;
continue 1;
}
B36:
namespace\__storeI64((($l0 + (((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l2 = $l8;
continue 1;
}
B27:
$l3 = namespace\__divu64($l3, 3);
continue 1;
}
B17:
return;
B14:
$l3 = namespace\__add64(((\is_int($v64 = $l3 * 3) ? $v64 : namespace\__mul64($l3, 3))), 1);
continue 1;
}
}
}
