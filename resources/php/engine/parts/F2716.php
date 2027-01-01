<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2716 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B1; }
$l4 = ((((namespace\__loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967253) & 0xFFFFFFFF) & 253) ? $l4 : ((\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)));
B1:
$l3 = (F2717::run($l1, $l2, $l4));
$l1 = (int)(($l3 === $l4));
namespace\__storeI64($l0 + 8, ($l1) ? 0 : $l3);
namespace\__storeI64($l0, ($l1) ? ((($l3 === $l2)) ? 1 : 2) : 0);
}
}
