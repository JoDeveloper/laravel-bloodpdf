<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2889 {
public static function run($l0, $l1) {
$l5 = 0;
$l2 = (namespace\__loadI64($l1 + 8));
$l3 = (namespace\__loadI32($l1));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI64($l0 + 16, (($l4 === 0)) ? 0 : -5764607523034234880);
$l5 = (int)(($l4 < -6917529027641081856));
namespace\__storeI32($l0, ($l5) ? $l1 : $l3);
namespace\__storeI64($l0 + 8, ($l5) ? (((($l4 >> 56) & 255)) & 31) : $l2);
}
}
