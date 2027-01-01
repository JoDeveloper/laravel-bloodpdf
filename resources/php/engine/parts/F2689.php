<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2689 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
if ((!((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
$l0 = ($l0 + (namespace\__mul32((($l1 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l0 + 4294967240) & 0xFFFFFFFF))) !== 5))) { goto B3; }
$l1 = (namespace\__loadI64((($l0 + 4294967256) & 0xFFFFFFFF)));
if ((($l1 === 0))) { goto B3; }
if ((((namespace\__loadI328U((($l0 + 4294967184) & 0xFFFFFFFF))) !== 5))) { goto B3; }
$l2 = (((namespace\__loadI64((($l0 + 4294967200) & 0xFFFFFFFF))) === $l1)) ? $l1 : 0;
B3:
return $l2;
}
}
