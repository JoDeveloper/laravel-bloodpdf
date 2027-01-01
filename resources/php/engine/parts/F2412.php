<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2412 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0;
$l6 = 0;
$l4 = $l2 & 255;
if ((($l4 === 0))) { goto B4; }
$l5 = (namespace\__divu(8, $l4));
$l6 = namespace\__divu64($l3, $l5);
if ((!(($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
$s0 = ((namespace\__loadI328U((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) >> (((((namespace\__mul32($l2, ((((namespace\__sub64($l3, ((\is_int($v64 = $l6 * $l5) ? $v64 : namespace\__mul64($l6, $l5))))) & 0xFFFFFFFF)) ^ 4294967295))) + 8) & 0xFFFFFFFF) & 255) & 31)) & (((4294967295 << (($l2 & 255) & 31)) & 0xFFFFFFFF) ^ 4294967295);
return $s0;
B4:
F46::run(1403665188, 1);
namespace\__trap();
B3:
namespace\f48(1403665188, 32);
namespace\__trap();
}
}
