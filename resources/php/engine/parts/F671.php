<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F671 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = 0;
$l4 = (namespace\__loadI32($l2 + 92));
if ((($l4 === 4294967295))) { goto B8; }
$l5 = (namespace\__loadI64($l1 + 2624));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B7; }
$l6 = (namespace\__loadI32($l1 + 2616));
$l1 = ($l6 + ((($l4 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 336) & 0xFFFFFFFF))) === 0))) { goto B8; }
$l4 = (namespace\__loadI32((($l1 + 344) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B6; }
$l4 = ($l6 + ((($l4 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l4 + 312) & 0xFFFFFFFF))) === 0))) { goto B8; }
$l7 = (namespace\__loadF64((($l1 + 352) & 0xFFFFFFFF)));
namespace\__storeI32($l0 + 8, (namespace\__loadI32((($l4 + 320) & 0xFFFFFFFF))));
$t13 = namespace\__loadF64((($l4 + 328) & 0xFFFFFFFF));
$t14 = namespace\__loadF64($l2 + 8);
namespace\__storeF64($l0 + 16, ($l7 + $t13) - $t14);
$l3 = 1;
B8:
namespace\__storeI328($l0, $l3);
return;
B7:
namespace\f48(542717709, 8);
namespace\__trap();
B6:
namespace\f48(542717709, 17);
namespace\__trap();
}
}
