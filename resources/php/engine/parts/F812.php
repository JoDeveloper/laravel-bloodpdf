<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F812 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l3 = 0;
if ((($l1 === 0))) { goto B5; }
$l0 = ($l0 + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l1 === 0))) === 0))) { goto B11; }
$l3 = 1;
goto B5;
B11:
$t2 = namespace\__loadI64($l2 + 264);
$l4 = (namespace\__loadI32($l0));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B17; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l2 + 256)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3084) & 0xFFFFFFFF))) !== 2))) { goto B5; }
B17:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
B5:
return $l3;
}
}
