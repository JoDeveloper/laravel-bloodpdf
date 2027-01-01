<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1004 {
public static function run($l0, $l1, $l2) {
$l1 = (namespace\f63(1228168, $l1));
if ((($l1 > 18))) { goto B1; }
$t2 = namespace\__loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 1228192);
$l1 = ($l0 + $t2) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l2)));
B1:
}
}
