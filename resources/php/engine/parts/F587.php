<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F587 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0;
$l6 = 0;
$l4 = (namespace\__loadI32($l0 + 84));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l5 = 7;
$l4 = (namespace\__loadI328U((((($l1 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF)));
if ((($l4 === 7))) { goto B3; }
$l5 = (namespace\__loadI328U($l0 + 102));
if ((($l5 === 3))) { goto B4; }
if ((($l3 > 31))) { goto B4; }
$l6 = (namespace\__loadI64($l0 + 40));
if ((($l6 === 0))) { goto B4; }
if (($l5)) { goto B4; }
$l0 = ((namespace\__loadI32($l0 + 32)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l0 + 4294967294) & 0xFFFFFFFF))) === 3))) { goto B4; }
$l5 = 7;
if (((((F587::run(($l0 + 4294967192) & 0xFFFFFFFF, $l1, $l2, ($l3 + 1) & 0xFFFFFFFF)) & 255) !== 7))) { goto B4; }
goto B3;
B5:
namespace\f48(1800271632, 1);
namespace\__trap();
B4:
$l5 = $l4;
B3:
return $l5;
}
}
