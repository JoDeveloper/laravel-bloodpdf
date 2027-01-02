<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F537 {
public static function run($l0, $l1, $l2) {
$t0 = namespace\__loadI64($l2 + 136);
if (((($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B1; }
namespace\f48(1544714365, 0);
namespace\__trap();
B1:
$l1 = ((namespace\__loadI32($l2 + 128)) + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l1 + 24)));
}
}
