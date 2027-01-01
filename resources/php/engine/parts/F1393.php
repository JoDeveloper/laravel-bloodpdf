<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1393 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l1 = 0;
$l2 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
if (((($l2 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN)))) { goto B4; }
$t3 = namespace\__loadI32($l0);
$l0 = ($l3) ? $l0 : $t3;
$l2 = (\is_int($v64 = $l2 + -3) ? $v64 : namespace\__add64($l2, -3));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B4; }
if (((((namespace\__loadI328U($l0)) & 223) !== 86))) { goto B19; }
if (((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) & 223) !== 65))) { goto B19; }
if (((((namespace\__loadI328U((($l0 + 2) & 0xFFFFFFFF))) & 223) !== 82))) { goto B19; }
if (((((namespace\__loadI328U((($l0 + 3) & 0xFFFFFFFF))) & 255) !== 40))) { goto B19; }
$l1 = 1;
goto B4;
B19:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
B4:
return $l1;
}
}
