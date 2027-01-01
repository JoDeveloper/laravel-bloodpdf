<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2719 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l3 = 0;
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B3; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2))), 5))) { goto B3; }
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0)) !== 102))) { goto B3; }
$l3 = (int)(((namespace\__loadI32((($l0 + 1) & 0xFFFFFFFF))) === 1702063201));
B3:
return $l3;
}
}
