<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F167 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B2; }
if (((($l0 & 1) === 0))) { goto B6; }
$l4 = (namespace\__loadF64($l3)) - $l2;
namespace\__storeF64($l3, $l2 + ((($l4 <= (0.0))) ? $l4 : ((\ceil((($l4 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875))));
B6:
namespace\__storeI328($l1, 0);
B2:
}
}
