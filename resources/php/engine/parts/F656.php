<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F656 {
public static function run($l0, $l1) {
$l2 = 0;
$l4 = 0;
$l2 = 0;
$t0 = namespace\__loadI64($l1 + 264);
$l3 = (namespace\__loadI32($l0 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B4; }
$l4 = (namespace\__loadI328U($l0 + 102));
if ((($l4 > 14))) { goto B4; }
if ((((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 16433) === 0))) { goto B4; }
$l1 = ((namespace\__loadI32($l1 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1 + 3038)))) { goto B4; }
if (((namespace\__loadI328U($l1 + 3087)))) { goto B4; }
if (((((namespace\__loadI328U($l1 + 3036)) & 6) === 2))) { goto B4; }
if (((F169::run($l1)) & 1)) { goto B4; }
$l2 = (int)(((namespace\__loadI64((($l0 + 40) & 0xFFFFFFFF))) !== 0));
B4:
return $l2;
}
}
