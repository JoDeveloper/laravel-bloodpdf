<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F711 {
public static function run($l0, $l1, $l2, $l3) {
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B2; }
if ((namespace\__ltu64(3, ((\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2)))))) { goto B1; }
B2:
namespace\f48(1237559690, 20);
namespace\__trap();
B1:
namespace\__storeI32((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((($l3 ^ (namespace\__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (namespace\__rotl32($l3, 32 - (8 & 31))));
}
}
