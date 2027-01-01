<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2745 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
if ((($l6 < $l3))) { goto B0; }
$s0 = (F2747::run($l0, $l1, $l2, $l4, 44, $l5, (\is_int($v64 = $l6 - $l3) ? $v64 : namespace\__sub64($l6, $l3))));
return $s0;
B0:
$t2 = F2747::run($l4, 44, $l5, $l0, $l1, $l2, (\is_int($v64 = $l3 - $l6) ? $v64 : namespace\__sub64($l3, $l6)));
return (0 - $t2) & 0xFFFFFFFF;
}
}
