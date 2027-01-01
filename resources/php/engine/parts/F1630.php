<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1630 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l3 = 0;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1))), $l2))) { goto B5; }
$t2 = F1631::run((namespace\__loadI3216U($l4)));
$t4 = F1631::run((namespace\__loadI3216U((($l4 + 2) & 0xFFFFFFFF))));
F1632::run($l0, $t2 | ($t4 << (32 & 63)));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
continue 1;
}
B5:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B20; }
$t7 = F1631::run((namespace\__loadI3216U((($l1 + (((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
F697::run($l0, ($t7 & 0xFFFFFFFF));
B20:
}
}
