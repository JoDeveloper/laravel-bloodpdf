<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2778 {
public static function run($l0, $l1, $l2) {
if (((($l0 & -3) !== 0))) { goto B1; }
$l2 = (F2758::run($l1, $l2));
goto B0;
B1:
$l2 = (F2757::run($l1, $l2));
B0:
return ((($l0 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN))) ? $l2 : (-$l2);
}
}
