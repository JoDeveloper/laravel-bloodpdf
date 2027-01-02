<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1580 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
if ((((namespace\__loadI328U($l0 + 1320)) === 0))) { goto B6; }
$l3 = (namespace\__loadI32($l0 + 4940));
$t3 = namespace\__loadI32($l0 + 4900);
$l4 = ($l3 + $t3) & 0xFFFFFFFF;
if ((($l4 < $l3))) { goto B5; }
if ((($l4 >= 6))) { goto B6; }
$l2 = (F1911::run($l0, $l1, 0));
B6:
$s0 = $l2;
return $s0;
B5:
namespace\f45(1948236719, 8);
namespace\__trap();
}
}
