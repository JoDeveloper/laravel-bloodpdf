<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2618 {
public static function run($l0, $l1, $l2) {
$l3 = 1;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B2; }
$l0 = (namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l0 === 44))) { goto B2; }
if ((($l0 === 93))) { goto B2; }
if ((($l0 === 125))) { goto B2; }
$l3 = ((int)(($l0 < 33))) & (((namespace\__shru64(4294977024, $l0)) & 0xFFFFFFFF));
B2:
return $l3;
}
}
