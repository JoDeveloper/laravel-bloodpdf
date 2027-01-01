<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2351 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
if (((namespace\__loadI328U($l5)))) { goto B2; }
namespace\__storeI328($l5, 1);
if (((($l2 & 1) === 0))) { goto B2; }
$l5 = (F152::run($l0, $l1, 1, 0));
namespace\__storeI32($l3, $l5);
$t4 = namespace\__loadI64($l0 + 264);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B1; }
namespace\__storeI328($l4, (F1201::run(((namespace\__loadI32($l0 + 256)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1);
B2:
return;
B1:
namespace\f48(205936578, 19);
namespace\__trap();
}
}
