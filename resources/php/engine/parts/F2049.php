<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2049 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l6 = 0;
namespace\__storeI32($l0 + 4940, $l2);
F1579::run($l1, $l0);
if (((($l3 & 255) !== 1))) { goto B7; }
if (((((F1580::run($l0, $l4)) & 1) === 0))) { goto B7; }
$l5 = (namespace\__loadI64($l1 + 8));
$l6 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B6; }
namespace\__storeI328((((namespace\__loadI32($l1)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 216))) & 0xFFFFFFFF) + 212, 1);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B5; }
namespace\__storeI32($l0 + 4940, $l1);
B7:
return;
B6:
namespace\f45(39301480, 20);
namespace\__trap();
B5:
namespace\f45(39301480, 28);
namespace\__trap();
}
}
