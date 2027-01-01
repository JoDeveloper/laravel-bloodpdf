<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F84 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B2; }
$l3 = ($l3 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
namespace\__storeI328((($l3 + 25) & 0xFFFFFFFF), 0);
if ((((namespace\__popcnt($l6)) !== 1))) { goto B7; }
$l5 = namespace\__add64($l2, ((namespace\__ctz32($l6))));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B1; }
namespace\__storeI32($l3, (namespace\__loadI32((($l0 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))));
return;
B7:
namespace\__storeI32($l3, 3221225471);
namespace\__storeI6432((($l3 + 16) & 0xFFFFFFFF), $l2);
namespace\__storeI32((($l3 + 12) & 0xFFFFFFFF), $l6);
return;
B2:
namespace\f48(39508299, 1);
namespace\__trap();
B1:
namespace\f48(39508299, 21);
namespace\__trap();
}
}
