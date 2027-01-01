<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2087 {
public static function run($l0, $l1, $l2) {
$l3 = (namespace\__loadI32($l1));
$l4 = (namespace\__loadI32($l2));
if ((($l3 === $l4))) { goto B2; }
$l2 = (($l3 > $l4)) ? $l1 : $l2;
goto B1;
B2:
$l3 = (namespace\__loadI32($l1 + 4));
$l4 = (namespace\__loadI32($l2 + 4));
if ((($l3 === $l4))) { goto B12; }
$l2 = (($l3 > $l4)) ? $l1 : $l2;
goto B1;
B12:
$t6 = namespace\__loadI32($l1 + 8);
$t7 = namespace\__loadI32($l2 + 8);
$l2 = (($t6 < $t7)) ? $l2 : $l1;
B1:
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
}
}
