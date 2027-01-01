<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2084 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l2 = 0;
if ((($l1 < 14))) { goto B4; }
if ((((namespace\__loadI64((($l0 + 56) & 0xFFFFFFFF))) === 0))) { goto B4; }
$l3 = (\is_int($v64 = $l1 + -14) ? $v64 : namespace\__add64($l1, -14));
$t3 = namespace\__loadI64($l0 + 32);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B4; }
$l2 = 1;
$l1 = ((namespace\__loadI32($l0 + 24)) + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1 + 1608)))) { goto B4; }
$l2 = (namespace\__loadI328U($l1 + 1609));
B4:
return $l2;
}
}
