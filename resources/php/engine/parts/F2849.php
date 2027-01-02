<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2849 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l3 ^ \PHP_INT_MIN) < (27 ^ \PHP_INT_MIN)))) { goto B2; }
$l3 = (\is_int($v64 = $l3 + -27) ? $v64 : namespace\__add64($l3, -27));
$l2 = (F2852::run($l0, $l1, $l2, 7450580596923828125, 0));
continue 1;
}
B2:
if ((($l3 === 0))) { goto B13; }
$t3 = namespace\__loadI64((((((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1288552) & 0xFFFFFFFF));
$l2 = (F2852::run($l0, $l1, $l2, $t3, 0));
B13:
return $l2;
}
}
