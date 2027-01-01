<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F547 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l3 = 0;
$t0 = namespace\__loadI64($l1 + 152);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B3; }
$l2 = (namespace\__loadI32((((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l3 = (($l2 === 4294967295)) ? 0 : (($l2 << (32 & 63)) | 1);
B3:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, $l3);
}
}
