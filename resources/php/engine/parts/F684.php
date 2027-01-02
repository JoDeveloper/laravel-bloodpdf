<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F684 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l6 = 0;
$l7 = 0.0;
$l4 = 0;
$l5 = (namespace\__loadI32($l3 + 92));
if ((($l5 === 4294967295))) { goto B7; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
$l5 = ($l1 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 336)) === 0))) { goto B7; }
$l6 = (namespace\__loadI32($l5 + 344));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l1 = ($l1 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 312)) === 0))) { goto B7; }
$l7 = (namespace\__loadF64($l5 + 352));
namespace\__storeI32($l0 + 8, (namespace\__loadI32($l1 + 320)));
$t11 = namespace\__loadF64($l1 + 328);
$t12 = namespace\__loadF64($l3 + 8);
namespace\__storeF64($l0 + 16, ($l7 + $t11) - $t12);
$l4 = 1;
B7:
namespace\__storeI328($l0, $l4);
return;
B6:
namespace\f48(542717709, 8);
namespace\__trap();
B5:
namespace\f48(542717709, 17);
namespace\__trap();
}
}
